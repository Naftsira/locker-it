<script lang="ts">
    import AppHead from '@/components/AppHead.svelte';
    import { router } from '@inertiajs/svelte';
    import { onMount } from 'svelte';
    import {
        ErrorBanner,
        LockerButton,
        LockerCard,
        LockerInput,
        PageHeader,
        StatusBadge,
    } from '@/components/lockerit';
    import { formatRp, lockerStatusMeta, sizeLabelMap } from '@/lib/lockerit';
    import { listen } from '@/realtime';

    type Locker = { id: number; number: string; size: 'SMALL' | 'MEDIUM' | 'LARGE'; status: string };

    let {
        location,
        lockers,
        hourlyRate,
        errors = {},
    }: {
        location: { id: number; name: string; address: string; city_slug: string };
        lockers: Locker[];
        hourlyRate: number | null;
        errors?: Record<string, string>;
    } = $props();

    const sizes: Locker['size'][] = ['SMALL', 'MEDIUM', 'LARGE'];

    let selectedId = $state<number | null>(null);
    let hours = $state(1);
    onMount(() =>
        listen(`location.${location.id}`, ['.locker.status'], () => router.reload({ only: ['lockers'] })),
    );

    const selected = $derived(lockers.find((l) => l.id === selectedId && l.status === 'AVAILABLE') ?? null);
    const estimate = $derived(hourlyRate !== null ? hourlyRate * (Number(hours) || 0) : null);
    const groupedLockers = $derived(
        sizes
            .map((size) => ({ size, items: lockers.filter((l) => l.size === size) }))
            .filter((g) => g.items.length > 0),
    );

    function statusLabel(status: string): string {
        if (status === 'AVAILABLE') return 'Tersedia';
        if (status === 'MAINTENANCE') return 'Perawatan';
        return 'Tidak tersedia';
    }

    function order() {
        if (!selected) return;
        router.post('/bookings', { locker_id: selected.id, duration_hours: hours });
    }
</script>

<AppHead title={`Sewa Loker di ${location.name}`} />

<div class="mx-auto w-full max-w-[1440px] space-y-6 p-4 lg:p-8">
    <PageHeader
        title={location.name}
        subtitle={location.address}
        backHref={`/lokasi/kota/${location.city_slug}`}
        backLabel="Kembali ke peta"
    >
        {#snippet actions()}
            {#if hourlyRate !== null}
                <div class="rounded border border-black bg-[#FFE500] px-3 py-2 font-mono text-[13px] font-bold text-black">
                    {formatRp(hourlyRate)} / jam
                </div>
            {/if}
            <LockerButton variant="secondary" size="compact" href="/bookings">
                Booking saya
            </LockerButton>
        {/snippet}
    </PageHeader>

    <ErrorBanner errors={errors} />

    <LockerCard accent title="Konfigurasi Sewa">
        {#if selected}
            <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
                <div class="flex flex-wrap items-end gap-4">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-[0.02em] text-[#545454]">
                            Loker Terpilih
                        </p>
                        <div class="mt-1 flex h-12 items-center gap-2 rounded border border-black bg-[#FFE500] px-4 font-mono text-sm font-bold text-black">
                            <span>{selected.number}</span>
                            <span class="font-sans text-xs font-semibold">({sizeLabelMap[selected.size]})</span>
                        </div>
                    </div>

                    <label class="block text-sm font-medium text-[#1F1F1F]">
                        <span class="text-xs font-semibold uppercase tracking-[0.02em] text-[#545454]">
                            Durasi (jam)
                        </span>
                        <LockerInput
                            type="number"
                            min="1"
                            step="1"
                            bind:value={hours}
                            class="mt-1 w-28 font-mono"
                        />
                    </label>

                    {#if estimate !== null}
                        <div class="pb-1">
                            <p class="text-xs font-semibold uppercase tracking-[0.02em] text-[#545454]">
                                Estimasi Biaya
                            </p>
                            <p class="mt-1 font-mono text-lg font-bold text-black">
                                {formatRp(estimate)}
                            </p>
                            <p class="text-xs text-[#545454]">Total final dihitung server</p>
                        </div>
                    {/if}
                </div>

                <LockerButton
                    type="button"
                    variant="accent"
                    onclick={order}
                    class="w-full sm:w-auto"
                >
                    Pesan Loker
                </LockerButton>
            </div>
        {:else}
            <p class="text-sm text-[#545454]">
                Pilih salah satu loker berstatus <span class="font-semibold text-[#0E8345]">Tersedia</span> di bawah ini untuk memulai pemesanan.
            </p>
        {/if}
    </LockerCard>

    <LockerCard title="Daftar Loker">
        <div class="space-y-8">
            {#each groupedLockers as { size, items: group } (size)}
                    <div>
                        <div class="flex items-center justify-between border-b border-[#E2E2E2] pb-2">
                            <h3 class="text-xs font-semibold uppercase tracking-[0.02em] text-[#545454]">
                                Ukuran {sizeLabelMap[size]}
                            </h3>
                            <span class="font-mono text-xs text-[#545454]">{group.length} unit</span>
                        </div>
                        <div
                            class="mt-4"
                            style="display: grid; grid-template-columns: repeat(auto-fill, minmax(148px, 1fr)); gap: 16px;"
                        >
                            {#each group as locker (locker.id)}
                                {@const label = statusLabel(locker.status)}
                                {@const meta = lockerStatusMeta[locker.status]}
                                {#if locker.status === 'AVAILABLE'}
                                    <button
                                        type="button"
                                        onclick={() => (selectedId = locker.id)}
                                        class={`cursor-pointer rounded border p-3.5 text-left transition-colors ${
                                            selectedId === locker.id
                                                ? 'border-2 border-black bg-[#FFE500]/15'
                                                : 'border-[#E2E2E2] bg-white hover:border-black'
                                        }`}
                                    >
                                        <p class="font-mono text-sm font-semibold text-black">{locker.number}</p>
                                        <div class="mt-2.5">
                                            <StatusBadge
                                                variant={selectedId === locker.id ? 'active' : (meta?.variant ?? 'secure')}
                                                label={selectedId === locker.id ? 'Dipilih' : label}
                                            />
                                        </div>
                                    </button>
                                {:else}
                                    <div class="rounded border border-[#E2E2E2] bg-[#F6F6F6] p-3.5 opacity-65">
                                        <p class="font-mono text-sm font-medium text-[#545454]">{locker.number}</p>
                                        <div class="mt-2.5">
                                            <StatusBadge
                                                variant={meta?.variant ?? 'neutral'}
                                                label={label}
                                            />
                                        </div>
                                    </div>
                                {/if}
                            {/each}
                        </div>
                    </div>
            {/each}
        </div>
    </LockerCard>
</div>
