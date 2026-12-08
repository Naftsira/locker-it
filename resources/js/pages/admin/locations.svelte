<script lang="ts">
    import AppHead from '@/components/AppHead.svelte';
    import { router } from '@inertiajs/svelte';
    import {
        ErrorBanner,
        LockerButton,
        LockerCard,
        LockerInput,
        LockerSelect,
        LockerTable,
        PageHeader,
        StatusBadge,
    } from '@/components/lockerit';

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

<AppHead title="Manajemen Lokasi" />

<div class="mx-auto w-full max-w-[1440px] space-y-6 p-4 lg:p-8">
    <PageHeader
        title="Manajemen Lokasi"
        subtitle="Tambah atau ubah titik lokasi loker beserta koordinat peta."
        backHref="/admin"
        backLabel="Admin Dashboard"
    />

    <LockerCard accent title={editingId !== null ? 'Ubah Lokasi' : 'Tambah Lokasi'}>
        <form onsubmit={submit} class="grid max-w-3xl gap-4 sm:grid-cols-2">
            <label class="block">
                <span class="text-xs font-semibold uppercase tracking-[0.02em] text-[#545454]">Kota</span>
                <LockerSelect bind:value={form.city_id} class="mt-1">
                    {#each cities as c (c.id)}<option value={c.id}>{c.name}</option>{/each}
                </LockerSelect>
            </label>
            <label class="block">
                <span class="text-xs font-semibold uppercase tracking-[0.02em] text-[#545454]">Nama Lokasi</span>
                <LockerInput bind:value={form.name} placeholder="Nama lokasi" class="mt-1" />
            </label>
            <label class="block sm:col-span-2">
                <span class="text-xs font-semibold uppercase tracking-[0.02em] text-[#545454]">Alamat</span>
                <LockerInput bind:value={form.address} placeholder="Alamat lengkap" class="mt-1" />
            </label>
            <label class="block">
                <span class="text-xs font-semibold uppercase tracking-[0.02em] text-[#545454]">Latitude</span>
                <LockerInput bind:value={form.latitude} type="number" step="any" placeholder="-7.2575" class="mt-1 font-mono" />
            </label>
            <label class="block">
                <span class="text-xs font-semibold uppercase tracking-[0.02em] text-[#545454]">Longitude</span>
                <LockerInput bind:value={form.longitude} type="number" step="any" placeholder="112.7521" class="mt-1 font-mono" />
            </label>

            <div class="sm:col-span-2">
                <ErrorBanner errors={errors} />
            </div>

            <div class="flex flex-wrap gap-3 sm:col-span-2">
                <LockerButton type="submit" variant="accent" class="w-full sm:w-auto">
                    {editingId !== null ? 'Simpan Perubahan' : 'Tambah Lokasi'}
                </LockerButton>
                {#if editingId !== null}
                    <LockerButton type="button" variant="secondary" onclick={reset}>
                        Batal
                    </LockerButton>
                {/if}
            </div>
        </form>
    </LockerCard>

    <LockerTable>
        <thead>
            <tr>
                <th>Kota</th>
                <th>Lokasi</th>
                <th>Koordinat</th>
                <th>Status</th>
                <th class="text-right">Aksi</th>
            </tr>
        </thead>
        <tbody>
            {#each locations as l (l.id)}
                <tr>
                    <td class="font-medium text-black">{l.city}</td>
                    <td>
                        <div class="font-medium text-black">{l.name}</div>
                        <div class="text-xs text-[#545454]">{l.address}</div>
                    </td>
                    <td class="font-mono text-[13px] text-[#545454]">{l.latitude}, {l.longitude}</td>
                    <td>
                        <StatusBadge
                            variant={l.is_active ? 'secure' : 'neutral'}
                            label={l.is_active ? 'Aktif' : 'Nonaktif'}
                        />
                    </td>
                    <td class="text-right">
                        <div class="inline-flex items-center gap-2">
                            <LockerButton variant="secondary" size="compact" onclick={() => edit(l)}>
                                Ubah
                            </LockerButton>
                            <LockerButton variant="ghost" size="compact" onclick={() => toggle(l)}>
                                {l.is_active ? 'Nonaktifkan' : 'Aktifkan'}
                            </LockerButton>
                        </div>
                    </td>
                </tr>
            {/each}
        </tbody>
    </LockerTable>
</div>
