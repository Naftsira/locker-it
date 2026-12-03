<script lang="ts">
    import type { Snippet } from 'svelte';
    import { Link } from '@inertiajs/svelte';
    import ArrowLeft from '@lucide/svelte/icons/arrow-left';

    let {
        title,
        subtitle,
        backHref,
        backLabel = 'Kembali',
        actions,
    }: {
        title: string;
        subtitle?: string;
        backHref?: string;
        backLabel?: string;
        actions?: Snippet;
    } = $props();
</script>

<div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
    <div class="space-y-1">
        {#if backHref}
            <Link
                href={backHref}
                class="inline-flex items-center gap-1.5 text-sm font-medium text-[#545454] transition-colors hover:text-black"
            >
                <ArrowLeft class="size-4" />
                <span>{backLabel}</span>
            </Link>
        {/if}
        <div class="border-l-4 border-[#FFE500] pl-3">
            <h1 class="text-2xl font-semibold tracking-[-0.015em] text-black lg:text-[32px] lg:leading-10">
                {title}
            </h1>
            {#if subtitle}
                <p class="mt-0.5 text-sm text-[#545454]">{subtitle}</p>
            {/if}
        </div>
    </div>
    {#if actions}
        <div class="flex flex-wrap items-center gap-2">
            {@render actions()}
        </div>
    {/if}
</div>
