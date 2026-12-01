<script lang="ts">
    import { router } from '@inertiajs/svelte';

    let {
        settings,
        errors = {},
    }: {
        settings: { hourly_rate: number; payment_window_minutes: number };
        errors?: Record<string, string>;
    } = $props();

    let hourlyRate = $state(settings.hourly_rate);
    let windowMinutes = $state(settings.payment_window_minutes);

    function save(e: Event) {
        e.preventDefault();
        router.put('/admin/settings', {
            hourly_rate: hourlyRate,
            payment_window_minutes: windowMinutes,
        });
    }
</script>

<div class="max-w-md space-y-6 p-8">
    <a href="/admin" class="text-sm underline">← Admin</a>
    <h1 class="text-2xl font-bold">Tarif dan batas bayar</h1>

    <form onsubmit={save} class="space-y-4">
        <label class="block">
            <span class="text-sm">Tarif per jam (Rp)</span>
            <input type="number" step="1" min="1" bind:value={hourlyRate} class="mt-1 block h-12 w-full rounded border px-3" />
            {#if errors.hourly_rate}<span class="text-sm text-red-500">{errors.hourly_rate}</span>{/if}
        </label>

        <label class="block">
            <span class="text-sm">Batas waktu bayar (menit)</span>
            <input type="number" step="1" min="1" max="1440" bind:value={windowMinutes} class="mt-1 block h-12 w-full rounded border px-3" />
            {#if errors.payment_window_minutes}<span class="text-sm text-red-500">{errors.payment_window_minutes}</span>{/if}
        </label>

        <button type="submit" class="h-12 rounded bg-white px-6 font-medium text-black">Simpan</button>
    </form>
</div>
