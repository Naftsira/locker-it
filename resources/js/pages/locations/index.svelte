<script lang="ts">
    import { onMount } from 'svelte';
    import 'leaflet/dist/leaflet.css';

    type Location = {
        id: number;
        name: string;
        address: string;
        latitude: number;
        longitude: number;
        available: number;
        total: number;
    };

    let { locations }: { locations: Location[] } = $props();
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

<div class="mx-auto grid w-full max-w-[1440px] gap-6 p-4 lg:grid-cols-[minmax(0,1fr)_360px] lg:p-8">
    <div bind:this={mapEl} class="h-[60vh] w-full rounded border border-[#E2E2E2] lg:h-[75vh]"></div>

    <aside class="rounded border border-[#E2E2E2] bg-white p-4 text-[#1F1F1F] shadow-sm">
        {#if selected}
            <h2 class="text-xl font-semibold text-black">{selected.name}</h2>
            <p class="mt-1 text-sm text-[#545454]">{selected.address}</p>
            <p class="mt-4 font-mono text-[13px]">
                {selected.available} / {selected.total} loker tersedia
            </p>
            <a
                href={`/lokasi/${selected.id}`}
                class="mt-6 flex h-12 items-center justify-center rounded bg-black font-medium text-white hover:bg-[#1F1F1F]"
            >
                Lihat loker
            </a>
        {:else}
            <p class="text-sm text-[#545454]">Pilih penanda di peta untuk melihat lokasi.</p>
        {/if}
        <a href="/bookings" class="mt-6 block text-sm underline">Booking saya</a>
    </aside>
</div>
