<script lang="ts">
    import type { Snippet } from 'svelte';
    import { cn } from '@/lib/utils';

    type Variant =
        | 'default'
        | 'secondary'
        | 'ghost'
        | 'destructive'
        | 'outline'
        | 'link';
    type Size = 'default' | 'sm' | 'lg' | 'icon';
    type AsChildProps = {
        class?: string;
        onClick?: (event: MouseEvent) => void;
        [key: string]: any;
    };

    const base =
        'inline-flex items-center justify-center gap-2 rounded text-sm font-medium transition-colors focus-visible:outline-2 focus-visible:outline-black focus-visible:outline-offset-0 active:scale-[0.99] disabled:pointer-events-none disabled:opacity-40';

    const variants: Record<Variant, string> = {
        default: 'bg-black text-white hover:bg-[#1F1F1F]',
        secondary:
            'bg-[#F6F6F6] text-black border border-[#E2E2E2] hover:bg-[#EEEEEE]',
        ghost: 'hover:bg-black/5 text-black',
        destructive:
            'bg-[#E11900] text-white hover:bg-[#C61600]',
        outline: 'border border-[#E2E2E2] bg-white text-black hover:bg-[#F6F6F6]',
        link: 'text-black underline-offset-4 hover:underline',
    };

    const sizes: Record<Size, string> = {
        default: 'h-12 px-5 py-2',
        sm: 'h-10 rounded px-3 text-xs',
        lg: 'h-12 rounded px-8',
        icon: 'h-10 w-10',
    };

    let {
        children,
        asChild = false,
        variant = 'default',
        size = 'default',
        class: className = '',
        type = 'button',
        ...rest
    }: {
        children?: Snippet<[AsChildProps]>;
        asChild?: boolean;
        variant?: Variant;
        size?: Size;
        class?: string;
        type?: 'button' | 'submit' | 'reset';
        [key: string]: unknown;
    } = $props();

    const classes = () => cn(base, variants[variant], sizes[size], className);
</script>

{#if asChild}
    {@render children?.({ class: classes(), ...rest })}
{:else}
    <button class={classes()} type={type} {...rest}>
        {@render children?.({})}
    </button>
{/if}
