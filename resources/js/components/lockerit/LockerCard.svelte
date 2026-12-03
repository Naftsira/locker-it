<script lang="ts">
    import type { Snippet } from 'svelte';
    import { cn } from '@/lib/utils';

    let {
        title,
        subtitle,
        noPadding = false,
        accent = false,
        class: className = '',
        headerRight,
        children,
    }: {
        title?: string;
        subtitle?: string;
        noPadding?: boolean;
        accent?: boolean;
        class?: string;
        headerRight?: Snippet;
        children?: Snippet;
    } = $props();
</script>

<section
    class={cn(
        'rounded border border-[#E2E2E2] bg-white text-[#1F1F1F] shadow-[0_1px_3px_rgba(0,0,0,0.08)]',
        accent && 'border-t-4 border-t-[#FFE500]',
        className,
    )}
>
    {#if title || headerRight}
        <div
            class="flex flex-wrap items-center justify-between gap-3 border-b border-[#E2E2E2] px-4 py-3 lg:px-6 lg:py-4"
        >
            <div>
                {#if title}
                    <h2 class="text-base font-semibold tracking-[-0.005em] text-black lg:text-lg">
                        {title}
                    </h2>
                {/if}
                {#if subtitle}
                    <p class="mt-0.5 text-sm text-[#545454]">{subtitle}</p>
                {/if}
            </div>
            {#if headerRight}
                <div class="flex items-center gap-2">
                    {@render headerRight()}
                </div>
            {/if}
        </div>
    {/if}
    <div class={noPadding ? '' : 'p-4 lg:p-6'}>
        {@render children?.()}
    </div>
</section>
