<script lang="ts">
    import AlertCircle from '@lucide/svelte/icons/alert-circle';
    import { cn } from '@/lib/utils';

    let {
        errors = {},
        message,
        class: className = '',
    }: {
        errors?: Record<string, string>;
        message?: string;
        class?: string;
    } = $props();

    const messages = $derived.by(() => {
        const list = Object.values(errors).filter(Boolean);
        if (message) list.unshift(message);
        return list;
    });
</script>

{#if messages.length > 0}
    <div
        role="alert"
        class={cn(
            'flex items-start gap-2.5 rounded border border-[#E11900] bg-[#FFEBEE] px-4 py-3 text-sm text-[#E11900]',
            className,
        )}
    >
        <AlertCircle class="mt-0.5 size-4 shrink-0" />
        <div class="space-y-1">
            {#each messages as msg}
                <p>{msg}</p>
            {/each}
        </div>
    </div>
{/if}
