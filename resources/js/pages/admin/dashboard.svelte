<script lang="ts">
    import { onMount } from 'svelte';
    import { router } from '@inertiajs/svelte';
    import { listen } from '@/realtime';

    type Stats = {
        lockers: Record<string, number>;
        bookings: Record<string, number>;
        pendingPayments: number;
    };

    let { stats }: { stats: Stats } = $props();

    const lockerLabel: Record<string, string> = {
        AVAILABLE: 'Tersedia',
        RESERVED: 'Dipesan',
        PENDING_VERIFICATION: 'Menunggu verifikasi',
        OCCUPIED: 'Terpakai',
        MAINTENANCE: 'Perawatan',
    };

    const bookingLabel: Record<string, string> = {
        AWAITING_PAYMENT: 'Menunggu bayar',
        AWAITING_VERIFICATION: 'Menunggu verifikasi',
        ACTIVE: 'Aktif',
        COMPLETED: 'Selesai',
        CANCELLED: 'Dibatalkan',
        REJECTED: 'Ditolak',
    };

    onMount(() =>
        listen(
            'admin',
            [
                '.locker.status',
                '.payment.submitted',
                '.payment.verified',
                '.payment.rejected',
                '.booking.expired',
                '.booking.completed',
            ],
            () => router.reload({ only: ['stats'] }),
        ),
    );
</script>

<div class="space-y-8 p-8">
    <h1 class="text-2xl font-bold">Admin Dashboard</h1>

    <section class="space-y-3">
        <h2 class="text-sm font-semibold uppercase tracking-wide opacity-70">Loker</h2>
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(160px, 1fr)); gap: 16px;">
            {#each Object.entries(stats.lockers) as [status, n] (status)}
                <a href={`/admin/lockers`} class="rounded border p-4">
                    <p class="font-mono text-3xl font-bold">{n}</p>
                    <p class="text-sm">{lockerLabel[status] ?? status}</p>
                </a>
            {/each}
        </div>
    </section>

    <section class="space-y-3">
        <h2 class="text-sm font-semibold uppercase tracking-wide opacity-70">Booking</h2>
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(160px, 1fr)); gap: 16px;">
            {#each Object.entries(stats.bookings) as [status, n] (status)}
                <a href={`/admin/bookings?status=${status}`} class="rounded border p-4">
                    <p class="font-mono text-3xl font-bold">{n}</p>
                    <p class="text-sm">{bookingLabel[status] ?? status}</p>
                </a>
            {/each}
        </div>
    </section>

    <section class="space-y-2">
        <h2 class="text-sm font-semibold uppercase tracking-wide opacity-70">Menu</h2>
        <ul class="list-disc space-y-1 pl-5 underline">
            <li>
                <a href="/admin/payments">
                    Verifikasi pembayaran{stats.pendingPayments > 0 ? ` (${stats.pendingPayments} menunggu)` : ''}
                </a>
            </li>
            <li><a href="/admin/bookings">Semua booking</a></li>
            <li><a href="/admin/lockers">Loker</a></li>
            <li><a href="/admin/locations">Lokasi</a></li>
            <li><a href="/admin/cities">Kota</a></li>
            <li><a href="/admin/settings">Tarif dan batas bayar</a></li>
            <li><a href="/admin/reports">Laporan pendapatan</a></li>
        </ul>
    </section>
</div>
