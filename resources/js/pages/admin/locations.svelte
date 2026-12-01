<script lang="ts">
    import { router } from '@inertiajs/svelte';

    type Loc = {
        id: number;
        city_id: number;
        city: string;
        name: string;
        address: string;
        latitude: number;
        longitude: number;
        is_active: boolean;
    };
    type Form = { city_id: number; name: string; address: string; latitude: string; longitude: string };

    let {
        locations,
        cities,
        errors = {},
    }: {
        locations: Loc[];
        cities: { id: number; name: string }[];
        errors?: Record<string, string>;
    } = $props();

    const blank = (): Form => ({ city_id: cities[0]?.id ?? 0, name: '', address: '', latitude: '', longitude: '' });

    let form = $state<Form>(blank());
    let editingId = $state<number | null>(null);

    function edit(l: Loc) {
        editingId = l.id;
        form = {
            city_id: l.city_id,
            name: l.name,
            address: l.address,
            latitude: String(l.latitude),
            longitude: String(l.longitude),
        };
    }

    function reset() {
        editingId = null;
        form = blank();
    }

    function submit(e: Event) {
        e.preventDefault();
        const opts = { preserveScroll: true, onSuccess: reset };
        if (editingId !== null) router.put(`/admin/locations/${editingId}`, form, opts);
        else router.post('/admin/locations', form, opts);
    }

    function toggle(l: Loc) {
        router.post(`/admin/locations/${l.id}/toggle`, {}, { preserveScroll: true });
    }
</script>

<div class="space-y-6 p-8">
    <a href="/admin" class="text-sm underline">← Admin</a>
    <h1 class="text-2xl font-bold">Lokasi</h1>

    <form onsubmit={submit} class="grid max-w-3xl gap-3 sm:grid-cols-2">
        <h2 class="font-semibold sm:col-span-2">{editingId !== null ? 'Ubah lokasi' : 'Tambah lokasi'}</h2>

        <select bind:value={form.city_id} class="h-12 rounded border bg-black px-3">
            {#each cities as c (c.id)}<option value={c.id}>{c.name}</option>{/each}
        </select>
        <input bind:value={form.name} placeholder="Nama lokasi" class="h-12 rounded border px-3" />
        <input bind:value={form.address} placeholder="Alamat" class="h-12 rounded border px-3 sm:col-span-2" />
        <input bind:value={form.latitude} type="number" step="any" placeholder="Latitude" class="h-12 rounded border px-3" />
        <input bind:value={form.longitude} type="number" step="any" placeholder="Longitude" class="h-12 rounded border px-3" />

        {#each Object.values(errors) as msg}<p class="text-sm text-red-500 sm:col-span-2">{msg}</p>{/each}

        <div class="flex gap-3 sm:col-span-2">
            <button type="submit" class="h-12 rounded bg-white px-6 font-medium text-black">
                {editingId !== null ? 'Simpan' : 'Tambah'}
            </button>
            {#if editingId !== null}
                <button type="button" class="h-12 px-4 underline" onclick={reset}>Batal</button>
            {/if}
        </div>
    </form>

    <table class="w-full text-left text-sm">
        <thead>
        <tr class="border-b">
            <th class="py-2">Kota</th><th>Lokasi</th><th>Koordinat</th><th>Status</th><th></th>
        </tr>
        </thead>
        <tbody>
        {#each locations as l (l.id)}
            <tr class="border-b">
                <td class="py-2">{l.city}</td>
                <td>{l.name}</td>
                <td class="font-mono">{l.latitude}, {l.longitude}</td>
                <td>{l.is_active ? 'Aktif' : 'Nonaktif'}</td>
                <td class="space-x-4">
                    <button class="underline" onclick={() => edit(l)}>Ubah</button>
                    <button class="underline" onclick={() => toggle(l)}>
                        {l.is_active ? 'Nonaktifkan' : 'Aktifkan'}
                    </button>
                </td>
            </tr>
        {/each}
        </tbody>
    </table>
</div>
