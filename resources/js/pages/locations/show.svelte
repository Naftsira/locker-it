<script lang="ts">
    type Locker = { id: number; number: string; size: 'SMALL' | 'MEDIUM' | 'LARGE'; status: string };

    let {
        location,
        lockers,
        hourlyRate,
    }: {
        location: { id: number; name: string; address: string };
        lockers: Locker[];
        hourlyRate: number | null;
    } = $props();

    const sizes: Locker['size'][] = ['SMALL', 'MEDIUM', 'LARGE'];
    const sizeLabel = { SMALL: 'Kecil', MEDIUM: 'Sedang', LARGE: 'Besar' };

    function badge(status: string) {
        if (status === 'AVAILABLE') return { text: 'Tersedia', cls: 'bg-[#E8F5E9] text-[#0E8345]' };
        if (status === 'MAINTENANCE') return { text: 'Perawatan', cls: 'bg-[#FFF3E0] text-[#E57E00]' };
        return { text: 'Tidak tersedia', cls: 'bg-[#EEEEEE] text-[#1F1F1F]' };
    }
</script>

<div class="mx-auto w-full max-w-[1440px] p-4 lg:p-8">
    <a href="/lokasi" class="text-sm underline">← Kembali ke peta</a>

    <div class="mt-4 rounded border border-[#E2E2E2] bg-white p-6 text-[#1F1F1F] shadow-sm">
        <h1 class="text-2xl font-semibold text-black">{location.name}</h1>
        <p class="mt-1 text-sm text-[#545454]">{location.address}</p>
        {#if hourlyRate !== null}
            <p class="mt-3 font-mono text-[13px]">Rp{hourlyRate.toLocaleString('id-ID')} / jam</p>
        {/if}

        {#each sizes as size}
            {@const group = lockers.filter((l) => l.size === size)}
            {#if group.length}
                <h2 class="mt-8 border-b border-[#E2E2E2] pb-2 text-sm font-semibold uppercase tracking-wide text-[#545454]">
                    {sizeLabel[size]} ({group.length})
                </h2>
                <div
                    class="mt-4"
                    style="display: grid; grid-template-columns: repeat(auto-fill, minmax(140px, 1fr)); gap: 16px;"
                >
                    {#each group as locker (locker.id)}
                        {@const b = badge(locker.status)}
                        <div class="rounded border border-[#E2E2E2] p-3">
                            <p class="font-mono text-[13px] font-medium">{locker.number}</p>
                            <span class={`mt-2 inline-flex h-6 items-center rounded-full px-2 text-xs font-semibold ${b.cls}`}>
                                {b.text}
                            </span>
                        </div>
                    {/each}
                </div>
            {/if}
        {/each}
    </div>
</div>
