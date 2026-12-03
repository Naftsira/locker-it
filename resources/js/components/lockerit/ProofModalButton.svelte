<script lang="ts">
    import X from '@lucide/svelte/icons/x';
    import LockerButton from './LockerButton.svelte';

    let {
        href,
        title = 'Bukti Pembayaran',
        label = 'Lihat bukti',
    }: {
        href: string;
        title?: string;
        label?: string;
    } = $props();

    let open = $state(false);

    function handleKeydown(e: KeyboardEvent) {
        if (e.key === 'Escape') {
            open = false;
        }
    }
</script>

<svelte:window onkeydown={open ? handleKeydown : undefined} />

<button
    type="button"
    onclick={() => (open = true)}
    class="cursor-pointer text-sm font-medium text-black underline underline-offset-4 hover:text-[#545454]"
>
    {label}
</button>

{#if open}
    <div
        class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 p-4"
        role="dialog"
        aria-modal="true"
        aria-label={title}
        tabindex="-1"
        onclick={(e) => {
            if (e.target === e.currentTarget) open = false;
        }}
        onkeydown={handleKeydown}
    >
        <div
            class="flex max-h-[90vh] w-full max-w-3xl flex-col overflow-hidden rounded-lg border border-[#E2E2E2] bg-white text-[#1F1F1F] shadow-[0_12px_32px_rgba(0,0,0,0.18)]"
        >
            <div class="flex items-center justify-between border-b border-[#E2E2E2] px-4 py-3 lg:px-6">
                <h3 class="text-base font-semibold text-black">{title}</h3>
                <button
                    type="button"
                    onclick={() => (open = false)}
                    class="flex size-8 cursor-pointer items-center justify-center rounded text-[#545454] transition-colors hover:bg-[#F6F6F6] hover:text-black"
                    aria-label="Tutup"
                >
                    <X class="size-4" />
                </button>
            </div>

            <div class="flex-1 overflow-auto bg-[#F6F6F6] p-4">
                <iframe
                    src={href}
                    {title}
                    class="h-[65vh] w-full rounded border border-[#E2E2E2] bg-white"
                ></iframe>
            </div>

            <div class="flex items-center justify-end gap-2 border-t border-[#E2E2E2] bg-white px-4 py-3 lg:px-6">
                <LockerButton variant="secondary" size="compact" onclick={() => (open = false)}>
                    Tutup
                </LockerButton>
            </div>
        </div>
    </div>
{/if}
