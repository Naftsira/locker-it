<script lang="ts">
    import type { Snippet } from 'svelte';
    import type { HTMLSelectAttributes } from 'svelte/elements';
    import { cn } from '@/lib/utils';

    let {
        value = $bindable(),
        compact = false,
        error = false,
        class: className = '',
        children,
        ...rest
    }: HTMLSelectAttributes & {
        compact?: boolean;
        error?: boolean;
        children?: Snippet;
    } = $props();
</script>

<select
    bind:value
    class={cn(
        'w-full rounded border bg-white px-3 text-sm text-[#1F1F1F] focus:outline-2 focus:outline-black focus:outline-offset-0 disabled:cursor-not-allowed disabled:bg-[#F6F6F6] disabled:opacity-60',
        compact ? 'h-10' : 'h-12',
        error ? 'border-[#E11900]' : 'border-[#E2E2E2]',
        className,
    )}
    {...rest}
>
    {@render children?.()}
</select>
