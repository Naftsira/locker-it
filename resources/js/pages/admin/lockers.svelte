<script lang="ts">
    import { router } from '@inertiajs/svelte';
    import { onMount } from 'svelte';
    import { listen } from '@/realtime';

    type Locker = {
        id: number;
        number: string;
        size: string;
        status: string;
        door: string;
        location: string;
    };
    type Loc = { id: number; name: string; city: string };

    let {
        lockers,
        locations,
        errors = {},
    }: { lockers: Locker[]; locations: Loc[]; errors?: Record<string, string> } = $props();

    let form = $state({ location_id: locations[0]?.id ?? 0, size: 'SMALL', count: 1 });
    onMount(() => listen('admin', ['.locker.status'], () => router.reload({ only: ['lockers'] })));

    function add(e: Event) {
        e.preventDefault();
        router.post('/admin/lockers', form, { preserveScroll: true });
    }

    function toggle(locker: Locker) {
        router.post(
            `/admin/lockers/${locker.id}/maintenance`,
            { on: locker.status === 'AVAILABLE' },
            { preserveScroll: true },
        );
    }
</script>

<div class="space-y-6 p-8">
    <a href="/admin" class="text-sm underline">← Admin</a>
    <h1 class="text-2xl font-bold">Loker</h1>

    <form onsubmit={add} class="flex max-w-3xl flex-wrap items-end gap-3">
        <label class="block">
            <span class="text-sm">Lokasi</span>
            <select bind:value={form.location_id} class="mt-1 block h-12 rounded border bg-black px-3">
                {#each locations as l (l.id)}<option value={l.id}>{l.city} - {l.name}</option>{/each}
            </select>
        </label>
        <label class="block">
            <span class="text-sm">Ukuran</span>
            <select bind:value={form.size} class="mt-1 block h-12 rounded border bg-black px-3">
                <option value="SMALL">Kecil</option>
                <option value="MEDIUM">Sedang</option>
                <option value="LARGE">Besar</option>
            </select>
        </label>
        <label class="block">
            <span class="text-sm">Jumlah</span>
            <input type="number" min="1" max="50" bind:value={form.count} class="mt-1 block h-12 w-24 rounded border px-3" />
        </label>
        <button type="submit" class="h-12 rounded bg-white px-6 font-medium text-black">Tambah loker</button>
    </form>

    {#each Object.values(errors) as msg}<p class="text-sm text-red-500">{msg}</p>{/each}

    <table class="w-full text-left text-sm">
        <thead>
        <tr class="border-b">
            <th class="py-2">Lokasi</th>
            <th>No.</th>
            <th>Ukuran</th>
            <th>Status</th>
            <th>Pintu</th>
            <th></th>
        </tr>
        </thead>
        <tbody>
        {#each lockers as locker (locker.id)}
            <tr class="border-b">
                <td class="py-2">{locker.location}</td>
                <td class="font-mono">{locker.number}</td>
                <td>{locker.size}</td>
                <td class="font-mono">{locker.status}</td>
                <td class="font-mono">{locker.door}</td>
                <td>
                    {#if locker.status === 'AVAILABLE'}
                        <button class="underline" onclick={() => toggle(locker)}>Set perawatan</button>
                    {:else if locker.status === 'MAINTENANCE'}
                        <button class="underline" onclick={() => toggle(locker)}>Aktifkan lagi</button>
                    {/if}
                </td>
            </tr>
        {/each}
        </tbody>
    </table>
</div>
