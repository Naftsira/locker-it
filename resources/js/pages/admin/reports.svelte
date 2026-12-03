<script lang="ts">
    import { router } from '@inertiajs/svelte';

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

<div class="space-y-6 p-8">
    <a href="/admin" class="text-sm underline">← Admin</a>
    <h1 class="text-2xl font-bold">Laporan pendapatan</h1>

    <div class="flex flex-wrap items-center gap-6 text-sm">
        <p>Total keseluruhan: <span class="font-mono font-bold">{rp(grandTotal)}</span></p>
        <p>Data lama terakhir disegarkan: {fmt(refreshedAt)}</p>
        <button class="underline" onclick={refresh}>Segarkan laporan</button>
    </div>

    {#if months.length === 0}
        <p class="text-sm opacity-70">Belum ada pendapatan.</p>
    {/if}

    {#each months as m (m.bulan)}
        <section class="space-y-2">
            <h2 class="flex justify-between border-b pb-1 text-lg font-semibold">
                <span>{monthLabel(m.bulan)}</span>
                <span class="font-mono">{rp(m.total)}</span>
            </h2>
            <table class="w-full text-left text-sm">
                <tbody>
                {#each m.rows as r (r.name)}
                    <tr class="border-b">
                        <td class="py-2">{r.name}</td>
                        <td class="text-right font-mono">{rp(r.pendapatan)}</td>
                    </tr>
                {/each}
                </tbody>
            </table>
        </section>
    {/each}
</div>
