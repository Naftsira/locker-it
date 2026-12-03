<script lang="ts">
    import type { HTMLInputAttributes } from 'svelte/elements';
    import { cn } from '@/lib/utils';

    let {
        class: className = '',
        type = 'text',
        value = $bindable(),
        ...rest
    }: HTMLInputAttributes = $props();
</script>

<input
    {type}
    bind:value
    class={cn(
        'flex h-12 w-full rounded border border-[#E2E2E2] bg-white px-3 py-2 text-sm text-[#1F1F1F] transition-colors file:border-0 file:bg-transparent file:text-sm file:font-medium placeholder:text-[#545454]/70 focus-visible:outline-2 focus-visible:outline-black focus-visible:outline-offset-0 disabled:cursor-not-allowed disabled:bg-[#F6F6F6] disabled:opacity-60',
        className,
    )}
    {...rest}
/>
