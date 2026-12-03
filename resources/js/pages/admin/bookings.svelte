<script lang="ts">
    import { onMount } from 'svelte';
    import { Link, router } from '@inertiajs/svelte';
    import {
        LockerButton,
        LockerCard,
        LockerTable,
        PageHeader,
        StatusBadge,
    } from '@/components/lockerit';
    import { bookingStatusMeta, formatRp, paymentStatusMeta } from '@/lib/lockerit';
    import { listen } from '@/realtime';

    type B = {
        id: number;
        status: string;
        payment_status: string | null;
        duration_hours: number;
        total_price: number;
        start_at: string | null;
        end_at: string | null;
        customer: string;
        email: string;
        location: string;
        locker: string;
    };

    let {
        bookings,
        status,
        page,
        hasMore,
    }: { bookings: B[]; status: string | null; page: number; hasMore: boolean } = $props();

    const filters = [
        'AWAITING_PAYMENT',
        'AWAITING_VERIFICATION',
        'ACTIVE',
        'COMPLETED',
        'CANCELLED',
        'REJECTED',
    ];

    const url = (p: number, s: string | null) =>
        `/admin/bookings?${new URLSearchParams({ ...(s ? { status: s } : {}), page: String(p) })}`;

    const fmt = (iso: string | null) =>
        iso
            ? new Date(iso).toLocaleString('id-ID', {
                timeZone: 'Asia/Jakarta',
                dateStyle: 'short',
                timeStyle: 'short',
            })
            : '-';

    onMount(() =>
        listen(
            'admin',
            [
                '.payment.submitted',
                '.payment.verified',
                '.payment.rejected',
                '.booking.expired',
                '.booking.completed',
                '.locker.status',
            ],
            () => router.reload({ only: ['bookings', 'hasMore'] }),
        ),
    );
</script>

<div class="mx-auto w-full max-w-[1440px] space-y-6 p-4 lg:p-8">
    <PageHeader
        title="Semua Booking"
        subtitle="Pantau seluruh transaksi penyewaan dan filter berdasarkan status."
        backHref="/admin"
        backLabel="Admin Dashboard"
    />

    <div class="flex flex-wrap gap-2">
        <Link
            href="/admin/bookings"
            class={`rounded border px-3 py-2 text-xs font-semibold transition-colors ${
                status === null
                    ? 'border-black bg-[#FFE500] text-black'
                    : 'border-[#E2E2E2] bg-white text-[#1F1F1F] hover:border-black'
            }`}
        >
            Semua
        </Link>
        {#each filters as f (f)}
            <Link
                href={url(1, f)}
                class={`rounded border px-3 py-2 font-mono text-xs font-semibold transition-colors ${
                    status === f
                        ? 'border-black bg-[#FFE500] text-black'
                        : 'border-[#E2E2E2] bg-white text-[#1F1F1F] hover:border-black'
                }`}
            >
                {f}
            </Link>
        {/each}
    </div>

    {#if bookings.length === 0}
        <LockerCard>
            <p class="text-sm text-[#545454]">Tidak ada booking.</p>
        </LockerCard>
    {:else}
        <LockerTable>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Pelanggan</th>
                    <th>Lokasi</th>
                    <th>Loker</th>
                    <th>Durasi</th>
                    <th>Total</th>
                    <th>Booking</th>
                    <th>Bayar</th>
                    <th>Mulai</th>
                    <th>Berakhir</th>
                </tr>
            </thead>
            <tbody>
                {#each bookings as b (b.id)}
                    {@const bMeta = bookingStatusMeta[b.status]}
                    {@const pMeta = b.payment_status ? paymentStatusMeta[b.payment_status] : null}
                    <tr>
                        <td class="font-mono text-[13px] font-semibold text-black">#{b.id}</td>
                        <td>
                            <div class="font-medium text-black">{b.customer}</div>
                            <div class="text-xs text-[#545454]">{b.email}</div>
                        </td>
                        <td>{b.location}</td>
                        <td class="font-mono text-[13px]">{b.locker}</td>
                        <td class="font-mono text-[13px]">{b.duration_hours} jam</td>
                        <td class="font-mono text-[13px] font-medium text-black">{formatRp(b.total_price)}</td>
                        <td>
                            <StatusBadge
                                variant={bMeta?.variant ?? 'neutral'}
                                label={bMeta?.label ?? b.status}
                            />
                        </td>
                        <td>
                            {#if b.payment_status}
                                <StatusBadge
                                    variant={pMeta?.variant ?? 'neutral'}
                                    label={pMeta?.label ?? b.payment_status}
                                />
                            {:else}
                                <span class="font-mono text-xs text-[#545454]">-</span>
                            {/if}
                        </td>
                        <td class="font-mono text-xs text-[#545454]">{fmt(b.start_at)}</td>
                        <td class="font-mono text-xs text-[#545454]">{fmt(b.end_at)}</td>
                    </tr>
                {/each}
            </tbody>
        </LockerTable>
    {/if}

    <div class="flex items-center justify-between">
        <div class="flex items-center gap-2">
            {#if page > 1}
                <LockerButton variant="secondary" size="compact" href={url(page - 1, status)}>
                    Sebelumnya
                </LockerButton>
            {/if}
            {#if hasMore}
                <LockerButton variant="secondary" size="compact" href={url(page + 1, status)}>
                    Berikutnya
                </LockerButton>
            {/if}
        </div>
        <span class="font-mono text-xs text-[#545454]">Halaman {page}</span>
    </div>
</div>
