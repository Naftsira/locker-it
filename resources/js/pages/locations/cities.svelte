<script lang="ts">
    import AppHead from '@/components/AppHead.svelte';
    import { LockerButton, PageHeader, StatusBadge } from '@/components/lockerit';

    type City = {
        id: number;
        name: string;
        slug: string;
        is_available: boolean;
        locations: number;
        available: number;
    };

    let { cities }: { cities: City[] } = $props();
</script>

<AppHead title="Pilih Kota" />

<div class="mx-auto w-full max-w-[1440px] space-y-6 p-4 lg:p-8">
    <PageHeader
        title="Pilih Kota"
        subtitle="Pilih kota untuk melihat lokasi loker."
    >
        {#snippet actions()}
            <LockerButton variant="secondary" size="compact" href="/bookings">
                Booking saya
            </LockerButton>
        {/snippet}
    </PageHeader>

    <div
        style="display: grid; grid-template-columns: repeat(auto-fill, minmax(240px, 1fr)); gap: 16px;"
    >
        {#each cities as c (c.id)}
            {#if c.is_available}
                <a
                    href={`/lokasi/kota/${c.slug}`}
                    class="flex flex-col justify-between rounded border border-[#E2E2E2] border-t-4 border-t-[#FFE500] bg-white p-5 text-[#1F1F1F] shadow-[0_1px_3px_rgba(0,0,0,0.08)] transition-colors hover:border-black hover:border-t-[#FFE500]"
                >
                    <div class="flex items-start justify-between gap-3">
                        <p class="text-lg font-semibold text-black">{c.name}</p>
                        <StatusBadge
                            variant={c.available > 0 ? 'active' : 'neutral'}
                            label={c.available > 0 ? 'Tersedia' : 'Penuh'}
                        />
                    </div>
                    <div class="mt-4 space-y-1 border-t border-[#E2E2E2] pt-3 font-mono text-[13px] text-[#545454]">
                        <p>{c.locations} lokasi</p>
                        <p class="font-medium text-black">{c.available} loker tersedia</p>
                    </div>
                </a>
            {:else}
                <div
                    class="flex flex-col justify-between rounded border border-[#E2E2E2] bg-[#F6F6F6] p-5 opacity-65 select-none"
                    aria-disabled="true"
                >
                    <div class="flex items-start justify-between gap-3">
                        <p class="text-lg font-semibold text-[#545454]">{c.name}</p>
                        <StatusBadge variant="neutral" label="Segera hadir" />
                    </div>
                </div>
            {/if}
        {/each}
    </div>
</div>
