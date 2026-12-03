<script lang="ts">
    import { router } from '@inertiajs/svelte';
    import { onMount } from 'svelte';
    import { listen } from '@/realtime';

    type Locker = { id: number; number: string; size: 'SMALL' | 'MEDIUM' | 'LARGE'; status: string };

    let {
        location,
        lockers,
        hourlyRate,
        errors = {},
    }: {
        location: { id: number; name: string; address: string };
        lockers: Locker[];
        hourlyRate: number | null;
        errors?: Record<string, string>;
    } = $props();

    const sizes: Locker['size'][] = ['SMALL', 'MEDIUM', 'LARGE'];
    const sizeLabel = { SMALL: 'Kecil', MEDIUM: 'Sedang', LARGE: 'Besar' };

    let selectedId = $state<number | null>(null);
    let hours = $state(1);
    onMount(() =>
        listen(`location.${location.id}`, ['.locker.status'], () => router.reload({ only: ['lockers'] })),
    );

    const selected = $derived(lockers.find((l) => l.id === selectedId && l.status === 'AVAILABLE') ?? null);
    const estimate = $derived(hourlyRate !== null ? hourlyRate * (Number(hours) || 0) : null);

    function badge(status: string) {
        if (status === 'AVAILABLE') return { text: 'Tersedia', cls: 'bg-[#E8F5E9] text-[#0E8345]' };
        if (status === 'MAINTENANCE') return { text: 'Perawatan', cls: 'bg-[#FFF3E0] text-[#E57E00]' };
        return { text: 'Tidak tersedia', cls: 'bg-[#EEEEEE] text-[#1F1F1F]' };
    }

    function order() {
        if (!selected) return;
        router.post('/bookings', { locker_id: selected.id, duration_hours: hours });
    }
</script>

<div class="mx-auto w-full max-w-[1440px] p-4 lg:p-8">
    <div class="flex justify-between text-sm">
        <a href="/lokasi" class="underline">← Kembali ke peta</a>
        <a href="/bookings" class="underline">Booking saya</a>
    </div>

    <div class="mt-4 rounded border border-[#E2E2E2] bg-white p-6 text-[#1F1F1F] shadow-sm">
        <h1 class="text-2xl font-semibold text-black">{location.name}</h1>
        <p class="mt-1 text-sm text-[#545454]">{location.address}</p>
        {#if hourlyRate !== null}
            <p class="mt-3 font-mono text-[13px]">Rp{hourlyRate.toLocaleString('id-ID')} / jam</p>
        {/if}

        {#if errors.db || errors.locker_id || errors.duration_hours}
            <p class="mt-4 rounded bg-[#FFEBEE] p-3 text-sm text-[#E11900]">
                {errors.db ?? errors.locker_id ?? errors.duration_hours}
            </p>
        {/if}

        <div class="mt-6 rounded border border-[#E2E2E2] bg-[#F6F6F6] p-4">
            {#if selected}
                <p class="font-mono text-[13px]">Loker {selected.number} ({sizeLabel[selected.size]})</p>
                <div class="mt-3 flex flex-wrap items-end gap-4">
                    <label class="block text-sm">
                        Durasi (jam)
                        <input
                            type="number"
                            min="1"
                            step="1"
                            bind:value={hours}
                            class="mt-1 block h-12 w-28 rounded border border-[#E2E2E2] bg-white px-3 text-black"
                        />
                    </label>
                    {#if estimate !== null}
                        <p class="pb-3 font-mono text-[13px]">
                            Estimasi Rp{estimate.toLocaleString('id-ID')} (total final dihitung server)
                        </p>
                    {/if}
                    <button
                        type="button"
                        onclick={order}
                        class="h-12 rounded bg-black px-6 font-medium text-white hover:bg-[#1F1F1F]"
                    >
                        Pesan
                    </button>
                </div>
            {:else}
                <p class="text-sm text-[#545454]">Pilih loker yang tersedia untuk memesan.</p>
            {/if}
        </div>

        {#each sizes as size}
            {@const group = lockers.filter((l) => l.size === size)}
            {#if group.length}
                <h2 class="mt-8 border-b border-[#E2E2E2] pb-2 text-sm font-semibold uppercase tracking-wide text-[#545454]">
                    {sizeLabel[size]} ({group.length})
                </h2>
                <div
                    class="mt-4"
                    style="display: grid; grid-template-columns: repeat(auto-fill, minmax(140px, 1fr)); gap: 16px;"
                >
                    {#each group as locker (locker.id)}
                        {@const b = badge(locker.status)}
                        {#if locker.status === 'AVAILABLE'}
                            <button
                                type="button"
                                onclick={() => (selectedId = locker.id)}
                                class={`rounded border p-3 text-left ${selectedId === locker.id ? 'border-2 border-black' : 'border-[#E2E2E2]'}`}
                            >
                                <p class="font-mono text-[13px] font-medium">{locker.number}</p>
                                <span class={`mt-2 inline-flex h-6 items-center rounded-full px-2 text-xs font-semibold ${b.cls}`}>
                                    {b.text}
                                </span>
                            </button>
                        {:else}
                            <div class="rounded border border-[#E2E2E2] p-3 opacity-60">
                                <p class="font-mono text-[13px] font-medium">{locker.number}</p>
                                <span class={`mt-2 inline-flex h-6 items-center rounded-full px-2 text-xs font-semibold ${b.cls}`}>
                                    {b.text}
                                </span>
                            </div>
                        {/if}
                    {/each}
                </div>
            {/if}
        {/each}
    </div>
</div>
