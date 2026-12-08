<script lang="ts">
    import AppHead from '@/components/AppHead.svelte';
    import { onMount } from 'svelte';
    import { Link, router } from '@inertiajs/svelte';
    import {
        LockerButton,
        LockerCard,
        PageHeader,
        StatusBadge,
    } from '@/components/lockerit';
    import { bookingStatusMeta, lockerStatusMeta } from '@/lib/lockerit';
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

<AppHead title="Dashboard Admin" />

<div class="mx-auto w-full max-w-[1440px] space-y-8 p-4 lg:p-8">
    <PageHeader
        title="Admin Dashboard"
        subtitle="Ringkasan status loker, transaksi booking, dan antrean verifikasi."
    >
        {#snippet actions()}
            <LockerButton
                variant={stats.pendingPayments > 0 ? 'accent' : 'secondary'}
                size="compact"
                href="/admin/payments"
            >
                Verifikasi pembayaran{stats.pendingPayments > 0 ? ` (${stats.pendingPayments})` : ''}
            </LockerButton>
        {/snippet}
    </PageHeader>

    <section class="space-y-3">
        <h2 class="text-xs font-semibold uppercase tracking-[0.02em] text-[#545454]">Status Loker</h2>
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(176px, 1fr)); gap: 16px;">
            {#each Object.entries(stats.lockers) as [status, n] (status)}
                {@const meta = lockerStatusMeta[status]}
                <Link
                    href="/admin/lockers"
                    class="rounded border border-[#E2E2E2] bg-white p-4 shadow-[0_1px_3px_rgba(0,0,0,0.08)] transition-colors hover:border-black"
                >
                    <div class="flex items-center justify-between gap-2">
                        <StatusBadge
                            variant={meta?.variant ?? 'neutral'}
                            label={lockerLabel[status] ?? status}
                        />
                    </div>
                    <p class="mt-3 font-mono text-3xl font-bold text-black">{n}</p>
                </Link>
            {/each}
        </div>
    </section>

    <section class="space-y-3">
        <h2 class="text-xs font-semibold uppercase tracking-[0.02em] text-[#545454]">Status Booking</h2>
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(176px, 1fr)); gap: 16px;">
            {#each Object.entries(stats.bookings) as [status, n] (status)}
                {@const meta = bookingStatusMeta[status]}
                <Link
                    href={`/admin/bookings?status=${status}`}
                    class="rounded border border-[#E2E2E2] bg-white p-4 shadow-[0_1px_3px_rgba(0,0,0,0.08)] transition-colors hover:border-black"
                >
                    <div class="flex items-center justify-between gap-2">
                        <StatusBadge
                            variant={meta?.variant ?? 'neutral'}
                            label={bookingLabel[status] ?? status}
                        />
                    </div>
                    <p class="mt-3 font-mono text-3xl font-bold text-black">{n}</p>
                </Link>
            {/each}
        </div>
    </section>

    <LockerCard title="Menu Operasional">
        <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
            <Link
                href="/admin/payments"
                class="flex items-center justify-between rounded border border-[#E2E2E2] bg-[#F6F6F6] px-4 py-3 text-sm font-medium text-black transition-colors hover:border-black"
            >
                <span>Verifikasi pembayaran</span>
                {#if stats.pendingPayments > 0}
                    <StatusBadge variant="active" label={String(stats.pendingPayments)} />
                {/if}
            </Link>
            <Link href="/admin/bookings" class="rounded border border-[#E2E2E2] bg-[#F6F6F6] px-4 py-3 text-sm font-medium text-black transition-colors hover:border-black">
                Semua booking
            </Link>
            <Link href="/admin/lockers" class="rounded border border-[#E2E2E2] bg-[#F6F6F6] px-4 py-3 text-sm font-medium text-black transition-colors hover:border-black">
                Loker
            </Link>
            <Link href="/admin/locations" class="rounded border border-[#E2E2E2] bg-[#F6F6F6] px-4 py-3 text-sm font-medium text-black transition-colors hover:border-black">
                Lokasi
            </Link>
            <Link href="/admin/cities" class="rounded border border-[#E2E2E2] bg-[#F6F6F6] px-4 py-3 text-sm font-medium text-black transition-colors hover:border-black">
                Kota
            </Link>
            <Link href="/admin/settings" class="rounded border border-[#E2E2E2] bg-[#F6F6F6] px-4 py-3 text-sm font-medium text-black transition-colors hover:border-black">
                Tarif dan batas bayar
            </Link>
            <Link href="/admin/reports" class="rounded border border-[#E2E2E2] bg-[#F6F6F6] px-4 py-3 text-sm font-medium text-black transition-colors hover:border-black">
                Laporan pendapatan
            </Link>
        </div>
    </LockerCard>
</div>
