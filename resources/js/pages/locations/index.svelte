<script lang="ts">
    import AppHead from '@/components/AppHead.svelte';
    import { onMount } from 'svelte';
    import 'leaflet/dist/leaflet.css';
    import { LockerButton, LockerCard, PageHeader, StatusBadge } from '@/components/lockerit';
    import surabayaBoundary from '@/lib/surabaya-boundary.json';

    type Location = {
        id: number;
        name: string;
        address: string;
        latitude: number;
        longitude: number;
        available: number;
        total: number;
    };

    let {
        locations,
        city,
    }: {
        locations: Location[];
        city?: { name: string; slug: string };
    } = $props();
    let mapEl: HTMLDivElement;
    let selected = $state<Location | null>(null);

    onMount(() => {
        let map: import('leaflet').Map;

        (async () => {
            const L = (await import('leaflet')).default;

            map = L.map(mapEl).setView([-7.2575, 112.7521], 12);

            L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; OpenStreetMap contributors',
            }).addTo(map);

            if ((city?.slug ?? 'surabaya') === 'surabaya') {
                const worldRing: [number, number][] = [
                    [-90, -180],
                    [-90, 180],
                    [90, 180],
                    [90, -180],
                ];
                const holes = surabayaBoundary.coordinates.map((poly) =>
                    poly[0].map(([lng, lat]) => [lat, lng] as [number, number]),
                );

                L.polygon([worldRing, ...holes], {
                    stroke: false,
                    fillColor: '#1F1F1F',
                    fillOpacity: 0.45,
                    interactive: false,
                }).addTo(map);

                L.polygon(holes, {
                    color: '#000000',
                    weight: 5,
                    opacity: 0.5,
                    fill: false,
                    interactive: false,
                }).addTo(map);

                L.polygon(holes, {
                    color: '#FFE500',
                    weight: 3,
                    opacity: 1,
                    fill: false,
                    interactive: false,
                }).addTo(map);
            }

            for (const loc of locations) {
                L.circleMarker([loc.latitude, loc.longitude], {
                    radius: 11,
                    weight: 2,
                    color: '#000000',
                    fillColor: loc.available > 0 ? '#FFE500' : '#E2E2E2',
                    fillOpacity: 1,
                })
                    .addTo(map)
                    .on('click', () => (selected = loc));
            }
        })();

        return () => map?.remove();
    });
</script>

<AppHead title={city ? `Lokasi Loker di ${city.name}` : 'Lokasi Loker'} />

<div class="mx-auto w-full max-w-[1440px] space-y-6 p-4 lg:p-8">
    <PageHeader
        title={city ? `Cari Loker - ${city.name}` : 'Cari Loker'}
        subtitle="Pilih titik lokasi di peta untuk melihat ketersediaan loker secara langsung."
        backHref={city ? '/lokasi' : undefined}
        backLabel="Pilih kota"
    >
        {#snippet actions()}
            <div class="flex items-center gap-3 text-xs text-[#545454]">
                <span class="inline-flex items-center gap-1.5">
                    <span class="size-3 rounded-full border-2 border-black bg-[#FFE500]"></span>
                    Tersedia
                </span>
                <span class="inline-flex items-center gap-1.5">
                    <span class="size-3 rounded-full border-2 border-black bg-[#E2E2E2]"></span>
                    Penuh
                </span>
            </div>
            <LockerButton variant="secondary" size="compact" href="/bookings">
                Booking saya
            </LockerButton>
        {/snippet}
    </PageHeader>

    <div class="grid gap-6 lg:grid-cols-[minmax(0,1fr)_360px]">
        <div
            bind:this={mapEl}
            class="h-[55vh] w-full overflow-hidden rounded border-2 border-[#FFE500] bg-white shadow-[0_1px_3px_rgba(0,0,0,0.08)] lg:h-[72vh]"
        ></div>

        <aside class="self-start">
            <LockerCard accent title={selected ? selected.name : 'Detail Lokasi'}>
                {#snippet headerRight()}
                    {#if selected}
                        <StatusBadge
                            variant={selected.available > 0 ? 'secure' : 'neutral'}
                            label={selected.available > 0 ? 'Tersedia' : 'Penuh'}
                        />
                    {/if}
                {/snippet}

                {#if selected}
                    <p class="text-sm text-[#545454]">{selected.address}</p>
                    <div class="mt-4 rounded border border-[#E2E2E2] bg-[#F6F6F6] p-3">
                        <p class="text-xs font-semibold uppercase tracking-[0.02em] text-[#545454]">
                            Ketersediaan
                        </p>
                        <p class="mt-1 font-mono text-lg font-bold text-black">
                            {selected.available} / {selected.total}
                            <span class="font-sans text-sm font-normal text-[#545454]">loker</span>
                        </p>
                    </div>
                    <LockerButton
                        variant="accent"
                        href={`/lokasi/${selected.id}`}
                        class="mt-6 w-full"
                    >
                        Lihat loker
                    </LockerButton>
                {:else}
                    <p class="text-sm text-[#545454]">
                        Pilih penanda di peta untuk melihat detail lokasi dan memilih loker.
                    </p>
                {/if}
            </LockerCard>
        </aside>
    </div>
</div>
