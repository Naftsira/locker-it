<script lang="ts">
    import { onMount } from 'svelte';
    import { router } from '@inertiajs/svelte';
    import { listen } from '@/realtime';

    type Current = {
        id: number;
        status: string;
        duration_hours: number;
        total_price: number;
        start_at: string | null;
        end_at: string | null;
        seconds_remaining: number | null;
        locker: string;
        size: string;
        door: 'OPEN' | 'CLOSED';
        location: string;
    };
    type Row = {
        id: number;
        status: string;
        duration_hours: number;
        total_price: number;
        location: string;
        locker: string;
    };

    let {
        current,
        history,
        userId,
        errors = {},
    }: {
        current: Current | null;
        history: Row[];
        userId: number;
        errors?: Record<string, string>;
    } = $props();

    let left = $state<number | null>(null);

    const hms = $derived.by(() => {
        if (left === null) return '';
        const h = Math.floor(left / 3600);
        const m = Math.floor((left % 3600) / 60);
        const s = left % 60;
        return `${h}:${String(m).padStart(2, '0')}:${String(s).padStart(2, '0')}`;
    });

    const statusText: Record<string, string> = {
        AWAITING_PAYMENT: 'Menunggu pembayaran',
        AWAITING_VERIFICATION: 'Menunggu verifikasi admin',
        ACTIVE: 'Sewa aktif',
        COMPLETED: 'Selesai',
        CANCELLED: 'Dibatalkan',
        REJECTED: 'Ditolak',
    };

    const fmt = (iso: string | null) =>
        iso
            ? new Date(iso).toLocaleString('id-ID', {
            timeZone: 'Asia/Jakarta',
            dateStyle: 'medium',
            timeStyle: 'short',
        }) + ' WIB'
            : '';

    // Hitung mundur dimulai ulang tiap data sewa berganti (termasuk lewat event).
    $effect(() => {
        const start = current?.seconds_remaining ?? null;
        left = start;
        if (start === null) return;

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
            [
                '.payment.submitted',
                '.payment.verified',
                '.payment.rejected',
                '.booking.expired',
                '.booking.completed',
                '.locker.command',
            ],
            () => router.reload({ only: ['current', 'history'] }),
        ),
    );

    function send(command: 'OPEN' | 'CLOSE') {
        if (!current) return;
        router.post(`/bookings/${current.id}/command`, { command }, { preserveScroll: true });
    }
</script>

<div class="mx-auto max-w-3xl space-y-8 p-8">
    <h1 class="text-2xl font-bold">Dashboard</h1>

    {#if current}
        <section class="space-y-4 rounded border p-5">
            <div class="flex flex-wrap items-baseline justify-between gap-2">
                <h2 class="text-lg font-semibold">
                    {current.location}, loker <span class="font-mono">{current.locker}</span> ({current.size})
                </h2>
                <span class="font-mono text-sm">{statusText[current.status] ?? current.status}</span>
            </div>

            <p class="text-sm">
                Durasi {current.duration_hours} jam, total
                <span class="font-mono">Rp{current.total_price.toLocaleString('id-ID')}</span>
            </p>

            {#if current.status === 'ACTIVE'}
                <p class="text-sm">Mulai {fmt(current.start_at)}, berakhir {fmt(current.end_at)}</p>
                <div>
                    <p class="text-sm">Sisa waktu</p>
                    <p class="font-mono text-3xl font-bold">{hms}</p>
                </div>

                <p class="text-sm">Pintu: <span class="font-mono font-semibold">{current.door}</span></p>
                <a href="/simul" class="inline-block text-sm underline">Buka simulasi 3D</a>

                {#each Object.values(errors) as msg}<p class="text-sm text-red-500">{msg}</p>{/each}

                <div class="flex gap-3">
                    <button
                        onclick={() => send('OPEN')}
                        disabled={current.door === 'OPEN'}
                        class="h-12 rounded bg-[#FFE500] px-8 font-bold text-black disabled:opacity-40"
                    >
                        OPEN
                    </button>
                    <button
                        onclick={() => send('CLOSE')}
                        disabled={current.door === 'CLOSED'}
                        class="h-12 rounded bg-white px-8 font-bold text-black disabled:opacity-40"
                    >
                        CLOSE
                    </button>
                </div>
            {:else}
                <a href={`/bookings/${current.id}`} class="inline-block underline">Lanjutkan pembayaran / lihat status</a>
            {/if}
        </section>
    {:else}
        <section class="rounded border p-5">
            <p class="text-sm">Tidak ada sewa yang sedang berjalan.</p>
            <a href="/lokasi" class="mt-2 inline-block underline">Cari loker</a>
        </section>
    {/if}

    <section class="space-y-2">
        <div class="flex justify-between">
            <h2 class="text-lg font-semibold">Riwayat terakhir</h2>
            <a href="/bookings" class="text-sm underline">Semua booking</a>
        </div>
        {#if history.length === 0}
            <p class="text-sm opacity-70">Belum ada riwayat.</p>
        {:else}
            <table class="w-full text-left text-sm">
                <thead>
                <tr class="border-b"><th class="py-2">#</th><th>Lokasi</th><th>Loker</th><th>Durasi</th><th>Total</th><th>Status</th></tr>
                </thead>
                <tbody>
                {#each history as b (b.id)}
                    <tr class="border-b">
                        <td class="py-2"><a href={`/bookings/${b.id}`} class="font-mono underline">{b.id}</a></td>
                        <td>{b.location}</td>
                        <td class="font-mono">{b.locker}</td>
                        <td>{b.duration_hours} jam</td>
                        <td class="font-mono">Rp{b.total_price.toLocaleString('id-ID')}</td>
                        <td>{statusText[b.status] ?? b.status}</td>
                    </tr>
                {/each}
                </tbody>
            </table>
        {/if}
    </section>
</div>
