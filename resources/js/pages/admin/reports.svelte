<script lang="ts">
    import { router } from '@inertiajs/svelte';
    import {
        LockerButton,
        LockerCard,
        LockerTable,
        PageHeader,
    } from '@/components/lockerit';

    type Month = { bulan: string; total: number; rows: { name: string; pendapatan: number }[] };

    let {
        months,
        grandTotal,
        refreshedAt,
    }: { months: Month[]; grandTotal: number; refreshedAt: string | null } = $props();

    const rp = (n: number) => `Rp${n.toLocaleString('id-ID')}`;

    const monthLabel = (ym: string) =>
        new Date(`${ym}-01T00:00:00Z`).toLocaleDateString('id-ID', {
            month: 'long',
            year: 'numeric',
            timeZone: 'UTC',
        });

    const fmt = (iso: string | null) =>
        iso
            ? new Date(iso).toLocaleString('id-ID', {
            timeZone: 'Asia/Jakarta',
            dateStyle: 'medium',
            timeStyle: 'short',
        }) + ' WIB'
            : 'belum pernah';

    function refresh() {
        router.post('/admin/reports/refresh', {}, { preserveScroll: true });
    }
</script>

<div class="mx-auto w-full max-w-[1440px] space-y-6 p-4 lg:p-8">
    <PageHeader
        title="Laporan Pendapatan"
        subtitle={`Data lama terakhir disegarkan: ${fmt(refreshedAt)}`}
        backHref="/admin"
        backLabel="Admin Dashboard"
    >
        {#snippet actions()}
            <LockerButton variant="accent" size="compact" onclick={refresh}>
                Segarkan laporan
            </LockerButton>
        {/snippet}
    </PageHeader>

    <LockerCard accent>
        <p class="text-xs font-semibold uppercase tracking-[0.02em] text-[#545454]">Total Keseluruhan</p>
        <p class="mt-1 font-mono text-3xl font-bold text-black">{rp(grandTotal)}</p>
    </LockerCard>

    {#if months.length === 0}
        <LockerCard>
            <p class="text-sm text-[#545454]">Belum ada pendapatan.</p>
        </LockerCard>
    {/if}

    {#each months as m (m.bulan)}
        <section class="space-y-3">
            <div class="flex flex-wrap items-baseline justify-between gap-2">
                <h2 class="text-lg font-semibold text-black">{monthLabel(m.bulan)}</h2>
                <span class="font-mono text-base font-bold text-black">{rp(m.total)}</span>
            </div>
            <LockerTable>
                <thead>
                    <tr>
                        <th>Lokasi</th>
                        <th class="text-right">Pendapatan</th>
                    </tr>
                </thead>
                <tbody>
                    {#each m.rows as r (r.name)}
                        <tr>
                            <td class="font-medium text-black">{r.name}</td>
                            <td class="text-right font-mono text-[13px] font-semibold text-black">{rp(r.pendapatan)}</td>
                        </tr>
                    {/each}
                </tbody>
            </LockerTable>
        </section>
    {/each}
</div>
