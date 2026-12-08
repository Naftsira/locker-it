<script lang="ts">
    import AppHead from '@/components/AppHead.svelte';
    import { Link } from '@inertiajs/svelte';
    import {
        LockerButton,
        LockerCard,
        LockerTable,
        PageHeader,
        StatusBadge,
    } from '@/components/lockerit';
    import { bookingStatusMeta, formatRp } from '@/lib/lockerit';
    type Row = {
        id: number;
        status: string;
        duration_hours: number;
        total_price: number;
        location: string;
        locker: string;
    };

    let { bookings }: { bookings: Row[] } = $props();
</script>

<AppHead title="Booking Saya" />

<div class="mx-auto w-full max-w-[1440px] space-y-6 p-4 lg:p-8">
    <PageHeader title="Booking Saya" subtitle="Daftar seluruh transaksi penyewaan loker Anda.">
        {#snippet actions()}
            <LockerButton variant="accent" size="compact" href="/lokasi">
                Cari loker
            </LockerButton>
        {/snippet}
    </PageHeader>

    {#if bookings.length === 0}
        <LockerCard>
            <p class="text-sm text-[#545454]">Belum ada booking.</p>
            <LockerButton variant="primary" size="compact" href="/lokasi" class="mt-4">
                Cari loker sekarang
            </LockerButton>
        </LockerCard>
    {:else}
        <LockerTable>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Lokasi</th>
                    <th>Loker</th>
                    <th>Durasi</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th class="text-right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                {#each bookings as b (b.id)}
                    {@const meta = bookingStatusMeta[b.status]}
                    <tr>
                        <td class="font-mono text-[13px] font-medium">
                            <Link href={`/bookings/${b.id}`} class="underline hover:text-black">
                                #{b.id}
                            </Link>
                        </td>
                        <td class="font-medium text-black">{b.location}</td>
                        <td class="font-mono text-[13px]">{b.locker}</td>
                        <td class="font-mono text-[13px]">{b.duration_hours} jam</td>
                        <td class="font-mono text-[13px] font-medium text-black">{formatRp(b.total_price)}</td>
                        <td>
                            <StatusBadge
                                variant={meta?.variant ?? 'neutral'}
                                label={meta?.label ?? b.status}
                            />
                        </td>
                        <td class="text-right">
                            <Link
                                href={`/bookings/${b.id}`}
                                class="text-sm font-medium text-black underline underline-offset-4 hover:text-[#545454]"
                            >
                                Detail
                            </Link>
                        </td>
                    </tr>
                {/each}
            </tbody>
        </LockerTable>
    {/if}
</div>
