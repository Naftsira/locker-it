<script lang="ts">
    import AppHead from '@/components/AppHead.svelte';
    import { router } from '@inertiajs/svelte';
    import {
        ErrorBanner,
        LockerButton,
        LockerCard,
        LockerInput,
        LockerTable,
        PageHeader,
        StatusBadge,
    } from '@/components/lockerit';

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

<AppHead title="Manajemen Kota" />

<div class="mx-auto w-full max-w-[1440px] space-y-6 p-4 lg:p-8">
    <PageHeader
        title="Manajemen Kota"
        subtitle="Kelola daftar kota operasional dan ketersediaan layanan."
        backHref="/admin"
        backLabel="Admin Dashboard"
    />

    <LockerCard accent title="Tambah Kota Baru" class="max-w-2xl">
        <form onsubmit={add} class="flex flex-col gap-3 sm:flex-row">
            <LockerInput bind:value={name} placeholder="Nama kota baru" class="flex-1" />
            <LockerButton type="submit" variant="accent" class="w-full sm:w-auto">
                Tambah
            </LockerButton>
        </form>
        {#if errors.name || errors.slug}
            <ErrorBanner message={errors.name ?? errors.slug} class="mt-3" />
        {/if}
    </LockerCard>

    <LockerTable class="max-w-3xl">
        <thead>
            <tr>
                <th>Kota</th>
                <th>Slug</th>
                <th>Status</th>
                <th class="text-right">Aksi</th>
            </tr>
        </thead>
        <tbody>
            {#each cities as c (c.id)}
                <tr>
                    <td class="font-medium text-black">{c.name}</td>
                    <td class="font-mono text-[13px] text-[#545454]">{c.slug}</td>
                    <td>
                        <StatusBadge
                            variant={c.is_available ? 'secure' : 'neutral'}
                            label={c.is_available ? 'Tersedia' : 'Segera hadir'}
                        />
                    </td>
                    <td class="text-right">
                        <LockerButton variant="secondary" size="compact" onclick={() => toggle(c)}>
                            {c.is_available ? 'Nonaktifkan' : 'Aktifkan'}
                        </LockerButton>
                    </td>
                </tr>
            {/each}
        </tbody>
    </LockerTable>
</div>
