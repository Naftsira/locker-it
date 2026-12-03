<script lang="ts">
    import { onMount } from 'svelte';
    import { router } from '@inertiajs/svelte';
    import QRCode from 'qrcode';
    import {
        ErrorBanner,
        LockerButton,
        LockerCard,
        LockerInput,
        PageHeader,
        StatusBadge,
    } from '@/components/lockerit';
    import { bookingStatusMeta, formatRp } from '@/lib/lockerit';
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

<div class="mx-auto w-full max-w-3xl space-y-6 p-4 lg:p-8">
    <PageHeader
        title={`Booking #${booking.id}`}
        subtitle={`${booking.location}, Loker ${booking.locker} (${booking.size})`}
        backHref="/bookings"
        backLabel="Booking saya"
    >
        {#snippet actions()}
            <StatusBadge
                variant={bookingStatusMeta[booking.status]?.variant ?? 'neutral'}
                label={statusText[booking.status] ?? booking.status}
            />
        {/snippet}
    </PageHeader>

    <LockerCard title="Ringkasan Pemesanan">
        <dl class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <div>
                <dt class="text-xs font-semibold uppercase tracking-[0.02em] text-[#545454]">Loker</dt>
                <dd class="mt-1 font-mono text-sm font-medium text-black">
                    {booking.locker} ({booking.size})
                </dd>
            </div>
            <div>
                <dt class="text-xs font-semibold uppercase tracking-[0.02em] text-[#545454]">Durasi</dt>
                <dd class="mt-1 font-mono text-sm font-medium text-black">{booking.duration_hours} jam</dd>
            </div>
            <div>
                <dt class="text-xs font-semibold uppercase tracking-[0.02em] text-[#545454]">Total</dt>
                <dd class="mt-1 font-mono text-sm font-bold text-black">{formatRp(booking.total_price)}</dd>
            </div>
            <div>
                <dt class="text-xs font-semibold uppercase tracking-[0.02em] text-[#545454]">Status</dt>
                <dd class="mt-1 text-sm font-medium text-black">{statusText[booking.status] ?? booking.status}</dd>
            </div>
            {#if booking.start_at}
                <div class="sm:col-span-2">
                    <dt class="text-xs font-semibold uppercase tracking-[0.02em] text-[#545454]">Mulai</dt>
                    <dd class="mt-1 font-mono text-sm text-[#1F1F1F]">{fmt(booking.start_at)}</dd>
                </div>
            {/if}
            {#if booking.end_at}
                <div class="sm:col-span-2">
                    <dt class="text-xs font-semibold uppercase tracking-[0.02em] text-[#545454]">Berakhir</dt>
                    <dd class="mt-1 font-mono text-sm text-[#1F1F1F]">{fmt(booking.end_at)}</dd>
                </div>
            {/if}
        </dl>
    </LockerCard>

    {#if booking.status === 'AWAITING_PAYMENT'}
        <LockerCard accent title="Pembayaran QRIS & Unggah Bukti">
            {#snippet headerRight()}
                <div class="rounded border border-black bg-[#FFE500] px-3 py-1.5 text-right">
                    <span class="block text-[10px] font-semibold uppercase tracking-[0.02em] text-black">
                        Batas bayar
                    </span>
                    <p class="font-mono text-xl font-bold leading-tight text-black">{mmss}</p>
                </div>
            {/snippet}

            <div class="grid gap-6 md:grid-cols-[auto_1fr] md:items-start">
                <div class="space-y-2">
                    {#if qrUrl}
                        <div class="inline-block rounded border border-[#E2E2E2] bg-white p-2">
                            <img src={qrUrl} alt="QR pembayaran" class="h-[320px] w-[320px] max-w-full bg-white" />
                        </div>
                    {/if}
                    <p class="font-mono text-sm font-semibold text-black">
                        Nominal: {formatRp(booking.amount ?? 0)}
                    </p>
                    <p class="text-xs text-[#545454]">QR ini masih demo.</p>
                </div>

                <form onsubmit={submit} class="space-y-4">
                    <label class="block text-sm font-medium text-[#1F1F1F]">
                        <span>Bukti bayar (JPG, PNG, WEBP, atau PDF, maks. 4 MB)</span>
                        <input
                            type="file"
                            accept="image/jpeg,image/png,image/webp,application/pdf"
                            onchange={(e) => (file = e.currentTarget.files?.[0] ?? null)}
                            class="mt-1.5 block w-full rounded border border-[#E2E2E2] bg-white p-2 text-sm text-[#1F1F1F] file:mr-3 file:rounded file:border-0 file:bg-[#F6F6F6] file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-black"
                        />
                    </label>

                    <label class="block text-sm font-medium text-[#1F1F1F]">
                        <span>Nomor referensi (opsional)</span>
                        <LockerInput
                            bind:value={reference}
                            maxlength={100}
                            placeholder="Contoh: REF-123456"
                            class="mt-1.5 font-mono"
                        />
                    </label>

                    <ErrorBanner errors={errors} />

                    <LockerButton
                        type="submit"
                        variant="accent"
                        disabled={!file}
                        class="w-full sm:w-auto"
                    >
                        Kirim bukti bayar
                    </LockerButton>
                </form>
            </div>
        </LockerCard>
    {:else if booking.status === 'AWAITING_VERIFICATION'}
        <LockerCard>
            <div class="flex items-center justify-between gap-4">
                <p class="text-sm text-[#1F1F1F]">
                    Bukti bayar sudah dikirim. Loker tetap dipegang untukmu sampai admin memverifikasi.
                </p>
                <StatusBadge variant="warning" label="Menunggu verifikasi" />
            </div>
        </LockerCard>
    {:else if booking.status === 'REJECTED'}
        <div class="rounded border border-[#E11900] bg-[#FFEBEE] p-4 text-sm text-[#E11900]">
            Pembayaran ditolak.{booking.rejection_reason ? ` Alasan: ${booking.rejection_reason}` : ''}
        </div>
    {/if}
</div>
