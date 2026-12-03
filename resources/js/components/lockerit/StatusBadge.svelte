<script lang="ts">
    import type { Snippet } from 'svelte';
    import type { BadgeVariant } from '@/lib/lockerit';
    import { cn } from '@/lib/utils';

    const variants: Record<BadgeVariant, string> = {
        active: 'bg-[#FFE500] text-black',
        secure: 'bg-[#E8F5E9] text-[#0E8345]',
        warning: 'bg-[#FFF3E0] text-[#E57E00]',
        critical: 'bg-[#FFEBEE] text-[#E11900]',
        neutral: 'bg-[#EEEEEE] text-[#1F1F1F]',
    };

    let {
        variant = 'neutral',
        label,
        class: className = '',
        children,
    }: {
        variant?: BadgeVariant;
        label?: string;
        class?: string;
        children?: Snippet;
    } = $props();
</script>

<span
    class={cn(
        'inline-flex h-6 items-center whitespace-nowrap rounded-full px-2.5 text-xs font-semibold tracking-[0.02em]',
        variants[variant],
        className,
    )}
>
    {#if children}
        {@render children()}
    {:else if label}
        {label}
    {/if}
</span>
