<script lang="ts">
    import type { Snippet } from 'svelte';
    import { cn } from '@/lib/utils';

    let {
        class: className = '',
        children,
    }: {
        class?: string;
        children?: Snippet;
    } = $props();
</script>

<div
    class={cn(
        'overflow-x-auto rounded border border-[#E2E2E2] bg-white shadow-[0_1px_3px_rgba(0,0,0,0.08)]',
        className,
    )}
>
    <table
        class="w-full border-collapse text-left text-sm text-[#1F1F1F] [&_tbody_td]:px-4 [&_tbody_td]:py-3 [&_tbody_tr]:h-[52px] [&_tbody_tr]:border-b [&_tbody_tr]:border-[#E2E2E2] [&_tbody_tr]:transition-colors [&_tbody_tr:hover]:bg-[#F6F6F6] [&_tbody_tr:last-child]:border-b-0 [&_thead_th]:px-4 [&_thead_th]:text-xs [&_thead_th]:font-semibold [&_thead_th]:tracking-[0.02em] [&_thead_th]:text-[#545454] [&_thead_th]:uppercase [&_thead_tr]:h-10 [&_thead_tr]:border-b [&_thead_tr]:border-[#E2E2E2] [&_thead_tr]:bg-[#F6F6F6]"
    >
        {@render children?.()}
    </table>
</div>
