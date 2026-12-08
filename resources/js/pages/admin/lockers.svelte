<script lang="ts">
    import AppHead from '@/components/AppHead.svelte';
    import { router } from '@inertiajs/svelte';
    import { onMount, untrack } from 'svelte';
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
    import { doorStatusMeta, lockerStatusMeta } from '@/lib/lockerit';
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

    let form = $state({ location_id: untrack(() => locations[0]?.id ?? 0), size: 'SMALL', count: 1 });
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

<AppHead title="Manajemen Loker" />

<div class="mx-auto w-full max-w-[1440px] space-y-6 p-4 lg:p-8">
    <PageHeader
        title="Manajemen Loker"
        subtitle="Tambah unit loker baru dan kelola status perawatan."
        backHref="/admin"
        backLabel="Admin Dashboard"
    />

    <LockerCard accent title="Tambah Loker">
        <form onsubmit={add} class="flex flex-col gap-4 sm:flex-row sm:flex-wrap sm:items-end">
            <label class="block flex-1 sm:min-w-[220px]">
                <span class="text-xs font-semibold uppercase tracking-[0.02em] text-[#545454]">Lokasi</span>
                <LockerSelect bind:value={form.location_id} class="mt-1">
                    {#each locations as l (l.id)}<option value={l.id}>{l.city} - {l.name}</option>{/each}
                </LockerSelect>
            </label>
            <label class="block sm:w-40">
                <span class="text-xs font-semibold uppercase tracking-[0.02em] text-[#545454]">Ukuran</span>
                <LockerSelect bind:value={form.size} class="mt-1">
                    <option value="SMALL">Kecil</option>
                    <option value="MEDIUM">Sedang</option>
                    <option value="LARGE">Besar</option>
                </LockerSelect>
            </label>
            <label class="block sm:w-28">
                <span class="text-xs font-semibold uppercase tracking-[0.02em] text-[#545454]">Jumlah</span>
                <LockerInput type="number" min="1" max="50" bind:value={form.count} class="mt-1 font-mono" />
            </label>
            <LockerButton type="submit" variant="accent" class="w-full sm:w-auto">
                Tambah loker
            </LockerButton>
        </form>
        <ErrorBanner errors={errors} class="mt-4" />
    </LockerCard>

    <LockerTable>
        <thead>
            <tr>
                <th>Lokasi</th>
                <th>No.</th>
                <th>Ukuran</th>
                <th>Status</th>
                <th>Pintu</th>
                <th class="text-right">Aksi</th>
            </tr>
        </thead>
        <tbody>
            {#each lockers as locker (locker.id)}
                {@const sMeta = lockerStatusMeta[locker.status]}
                {@const dMeta = doorStatusMeta[locker.door]}
                <tr>
                    <td class="font-medium text-black">{locker.location}</td>
                    <td class="font-mono text-[13px] font-semibold text-black">{locker.number}</td>
                    <td class="font-mono text-xs">{locker.size}</td>
                    <td>
                        <StatusBadge
                            variant={sMeta?.variant ?? 'neutral'}
                            label={sMeta?.label ?? locker.status}
                        />
                    </td>
                    <td>
                        <StatusBadge
                            variant={dMeta?.variant ?? 'neutral'}
                            label={locker.door}
                        />
                    </td>
                    <td class="text-right">
                        {#if locker.status === 'AVAILABLE'}
                            <LockerButton variant="secondary" size="compact" onclick={() => toggle(locker)}>
                                Set perawatan
                            </LockerButton>
                        {:else if locker.status === 'MAINTENANCE'}
                            <LockerButton variant="accent" size="compact" onclick={() => toggle(locker)}>
                                Aktifkan lagi
                            </LockerButton>
                        {/if}
                    </td>
                </tr>
            {/each}
        </tbody>
    </LockerTable>
</div>
