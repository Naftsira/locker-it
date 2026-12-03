<script lang="ts">
    import type { Snippet } from 'svelte';
    import { Link } from '@inertiajs/svelte';
    import { cn } from '@/lib/utils';

    type Variant = 'primary' | 'accent' | 'secondary' | 'ghost' | 'destructive';
    type Size = 'default' | 'compact';

    const variants: Record<Variant, string> = {
        primary: 'bg-black text-white hover:bg-[#1F1F1F] active:scale-[0.99]',
        accent: 'bg-[#FFE500] text-black font-bold hover:bg-[#F0D800] active:scale-[0.99]',
        secondary:
            'bg-[#F6F6F6] text-black border border-[#E2E2E2] hover:bg-[#EEEEEE] active:scale-[0.99]',
        ghost: 'bg-transparent text-black hover:bg-black/5',
        destructive: 'bg-[#E11900] text-white hover:bg-[#C61600] active:scale-[0.99]',
    };

    const sizes: Record<Size, string> = {
        default: 'h-12 px-6 text-sm',
        compact: 'h-10 px-4 text-sm',
    };

    let {
        variant = 'primary',
        size = 'default',
        type = 'button',
        href,
        external = false,
        disabled = false,
        class: className = '',
        onclick,
        children,
        ...rest
    }: {
        variant?: Variant;
        size?: Size;
        type?: 'button' | 'submit' | 'reset';
        href?: string;
        external?: boolean;
        disabled?: boolean;
        class?: string;
        onclick?: (e: MouseEvent) => void;
        children?: Snippet;
        [key: string]: unknown;
    } = $props();

    const classes = $derived(
        cn(
            'inline-flex items-center justify-center gap-2 rounded font-medium transition-colors focus-visible:outline-2 focus-visible:outline-black focus-visible:outline-offset-0 disabled:pointer-events-none disabled:opacity-40 cursor-pointer whitespace-nowrap',
            variants[variant],
            sizes[size],
            className,
        ),
    );
</script>

{#if href}
    {#if external}
        <a {href} target="_blank" rel="noopener noreferrer" class={classes} {...rest}>
            {@render children?.()}
        </a>
    {:else}
        <Link {href} class={classes} {...rest}>
            {@render children?.()}
        </Link>
    {/if}
{:else}
    <button {type} {disabled} {onclick} class={classes} {...rest}>
        {@render children?.()}
    </button>
{/if}
