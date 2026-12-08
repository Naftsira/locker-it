<script lang="ts">
    import AppHead from '@/components/AppHead.svelte';
    import { untrack } from 'svelte';
    import { router } from '@inertiajs/svelte';
    import {
        LockerButton,
        LockerCard,
        LockerInput,
        PageHeader,
    } from '@/components/lockerit';

    let {
        settings,
        errors = {},
    }: {
        settings: { hourly_rate: number; payment_window_minutes: number };
        errors?: Record<string, string>;
    } = $props();

    let hourlyRate = $state(untrack(() => settings.hourly_rate));
    let windowMinutes = $state(untrack(() => settings.payment_window_minutes));

    function save(e: Event) {
        e.preventDefault();
        router.put('/admin/settings', {
            hourly_rate: hourlyRate,
            payment_window_minutes: windowMinutes,
        });
    }
</script>

<AppHead title="Tarif dan Batas Bayar" />

<div class="mx-auto w-full max-w-[1440px] space-y-6 p-4 lg:p-8">
    <PageHeader
        title="Tarif & Batas Bayar"
        subtitle="Atur tarif sewa per jam dan durasi batas waktu pembayaran."
        backHref="/admin"
        backLabel="Admin Dashboard"
    />

    <LockerCard title="Konfigurasi Global" class="max-w-lg">
        <form onsubmit={save} class="space-y-4">
            <label class="block">
                <span class="text-xs font-semibold uppercase tracking-[0.02em] text-[#545454]">
                    Tarif per jam (Rp)
                </span>
                <LockerInput
                    type="number"
                    step="1"
                    min="1"
                    bind:value={hourlyRate}
                    error={Boolean(errors.hourly_rate)}
                    class="mt-1 font-mono"
                />
                {#if errors.hourly_rate}
                    <span class="mt-1 block text-xs font-medium text-[#E11900]">{errors.hourly_rate}</span>
                {/if}
            </label>

            <label class="block">
                <span class="text-xs font-semibold uppercase tracking-[0.02em] text-[#545454]">
                    Batas waktu bayar (menit)
                </span>
                <LockerInput
                    type="number"
                    step="1"
                    min="1"
                    max="1440"
                    bind:value={windowMinutes}
                    error={Boolean(errors.payment_window_minutes)}
                    class="mt-1 font-mono"
                />
                {#if errors.payment_window_minutes}
                    <span class="mt-1 block text-xs font-medium text-[#E11900]">{errors.payment_window_minutes}</span>
                {/if}
            </label>

            <LockerButton type="submit" variant="accent" class="w-full sm:w-auto">
                Simpan Pengaturan
            </LockerButton>
        </form>
    </LockerCard>
</div>
