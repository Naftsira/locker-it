<script lang="ts">
    import { router } from '@inertiajs/svelte';

    type City = { id: number; name: string; slug: string; is_available: boolean };

    let { cities, errors = {} }: { cities: City[]; errors?: Record<string, string> } = $props();
    let name = $state('');

    function add(e: Event) {
        e.preventDefault();
        router.post('/admin/cities', { name }, { preserveScroll: true, onSuccess: () => (name = '') });
    }

    function toggle(c: City) {
        router.post(`/admin/cities/${c.id}/toggle`, {}, { preserveScroll: true });
    }
</script>

<div class="max-w-2xl space-y-6 p-8">
    <a href="/admin" class="text-sm underline">← Admin</a>
    <h1 class="text-2xl font-bold">Kota</h1>

    <form onsubmit={add} class="flex gap-3">
        <input bind:value={name} placeholder="Nama kota baru" class="h-12 flex-1 rounded border px-3" />
        <button type="submit" class="h-12 rounded bg-white px-6 font-medium text-black">Tambah</button>
    </form>
    {#if errors.name || errors.slug}<p class="text-sm text-red-500">{errors.name ?? errors.slug}</p>{/if}

    <table class="w-full text-left text-sm">
        <thead>
        <tr class="border-b"><th class="py-2">Kota</th><th>Slug</th><th>Status</th><th></th></tr>
        </thead>
        <tbody>
        {#each cities as c (c.id)}
            <tr class="border-b">
                <td class="py-2">{c.name}</td>
                <td class="font-mono">{c.slug}</td>
                <td>{c.is_available ? 'Tersedia' : 'Segera hadir'}</td>
                <td>
                    <button class="underline" onclick={() => toggle(c)}>
                        {c.is_available ? 'Nonaktifkan' : 'Aktifkan'}
                    </button>
                </td>
            </tr>
        {/each}
        </tbody>
    </table>
</div>
