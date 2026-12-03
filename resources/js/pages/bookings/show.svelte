<script lang="ts">
    import { onMount } from 'svelte';
    import { router } from '@inertiajs/svelte';
    import QRCode from 'qrcode';
    import { listen } from '@/realtime';

    type Booking = {
        id: number;
        status: string;
        duration_hours: number;
        hourly_rate: number;
        total_price: number;
        seconds_left: number | null;
        start_at: string | null;
        end_at: string | null;
        locker: string;
        size: string;
        location: string;
        payment_status: string | null;
        qr_payload: string | null;
        amount: number | null;
        rejection_reason: string | null;
    };

    let {
        booking,
        userId,
        errors = {},
    }: { booking: Booking; userId: number; errors?: Record<string, string> } = $props();

    let left = $state(booking.seconds_left);
    let qrUrl = $state('');
    let file = $state<File | null>(null);
    let reference = $state('');

    const mmss = $derived(
        left === null
            ? ''
            : `${String(Math.floor(left / 60)).padStart(2, '0')}:${String(left % 60).padStart(2, '0')}`,
    );

    const statusText: Record<string, string> = {
        AWAITING_PAYMENT: 'Menunggu pembayaran',
        AWAITING_VERIFICATION: 'Menunggu verifikasi admin',
        ACTIVE: 'Sewa aktif',
        COMPLETED: 'Selesai',
        CANCELLED: 'Dibatalkan (batas bayar habis)',
        REJECTED: 'Pembayaran ditolak',
    };

    const fmt = (iso: string | null) =>
        iso
            ? new Date(iso).toLocaleString('id-ID', {
            timeZone: 'Asia/Jakarta',
            dateStyle: 'medium',
            timeStyle: 'short',
        }) + ' WIB'
            : '';

    $effect(() => {
        if (booking.status === 'AWAITING_PAYMENT' && booking.qr_payload) {
            QRCode.toDataURL(booking.qr_payload, { width: 320, margin: 2, errorCorrectionLevel: 'M' }).then(
                (u) => (qrUrl = u),
            );
        }
    });

    onMount(() => {
        if (left === null) return;
        const t = setInterval(() => {
            if (left !== null && left > 0) left -= 1;
            if (left === 0) {
                clearInterval(t);
                router.reload({ headers: { 'X-Sweep': 'force' } });
            }
        }, 1000);
        return () => clearInterval(t);
    });
    onMount(() =>
        listen(
            `user.${userId}`,
            ['.payment.verified', '.payment.rejected', '.booking.expired', '.booking.completed'],
            () => router.reload({ only: ['booking'] }),
        ),
    );
    function submit(e: Event) {
        e.preventDefault();
        if (!file) return;
        router.post(
            `/bookings/${booking.id}/payment`,
            { proof: file, reference },
            { forceFormData: true, preserveScroll: true },
        );
    }
</script>

<div class="mx-auto max-w-xl space-y-6 p-8">
    <a href="/bookings" class="text-sm underline">← Booking saya</a>
    <h1 class="text-2xl font-bold">Booking #{booking.id}</h1>

    <div class="space-y-1 text-sm">
        <p>{booking.location}, loker <span class="font-mono">{booking.locker}</span> ({booking.size})</p>
        <p>Durasi {booking.duration_hours} jam, total <span class="font-mono">Rp{booking.total_price.toLocaleString('id-ID')}</span></p>
        <p>Status: <span class="font-mono">{statusText[booking.status] ?? booking.status}</span></p>
        {#if booking.start_at}<p>Mulai: <span class="font-mono">{fmt(booking.start_at)}</span></p>{/if}
        {#if booking.end_at}<p>Berakhir: <span class="font-mono">{fmt(booking.end_at)}</span></p>{/if}
    </div>

    {#if booking.status === 'AWAITING_PAYMENT'}
        <div class="space-y-3 rounded border p-4">
            <p class="text-sm">Batas waktu bayar</p>
            <p class="font-mono text-3xl font-bold">{mmss}</p>
            {#if qrUrl}<img src={qrUrl} alt="QR pembayaran" class="h-[260px] w-[260px] bg-white" />{/if}
            <p class="font-mono text-sm">Nominal: Rp{(booking.amount ?? 0).toLocaleString('id-ID')}</p>
            <p class="text-xs opacity-70">QR ini masih demo.</p>

            <form onsubmit={submit} class="space-y-3 border-t pt-4">
                <label class="block text-sm">
                    Bukti bayar (JPG, PNG, WEBP, atau PDF, maks. 4 MB)
                    <input
                        type="file"
                        accept="image/jpeg,image/png,image/webp,application/pdf"
                        onchange={(e) => (file = e.currentTarget.files?.[0] ?? null)}
                        class="mt-1 block w-full text-sm"
                    />
                </label>
                <label class="block text-sm">
                    Nomor referensi (opsional)
                    <input bind:value={reference} maxlength="100" class="mt-1 block h-12 w-full rounded border px-3" />
                </label>

                {#each Object.values(errors) as msg}<p class="text-sm text-red-500">{msg}</p>{/each}

                <button
                    type="submit"
                    disabled={!file}
                    class="h-12 rounded bg-white px-6 font-medium text-black disabled:opacity-40"
                >
                    Kirim bukti bayar
                </button>
            </form>
        </div>
    {:else if booking.status === 'AWAITING_VERIFICATION'}
        <p class="rounded border p-4 text-sm">
            Bukti bayar sudah dikirim. Loker tetap dipegang untukmu sampai admin memverifikasi.
        </p>
    {:else if booking.status === 'REJECTED'}
        <p class="rounded border p-4 text-sm">
            Pembayaran ditolak.{booking.rejection_reason ? ` Alasan: ${booking.rejection_reason}` : ''}
        </p>
    {/if}
</div>
