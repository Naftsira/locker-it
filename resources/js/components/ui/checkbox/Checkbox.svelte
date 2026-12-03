<script lang="ts">
    import { cn } from '@/lib/utils';
    import Check from '@lucide/svelte/icons/check';

    let {
        checked = $bindable(false),
        disabled = false,
        class: className = '',
        id,
        name,
        value,
        ...rest
    }: {
        checked?: boolean;
        disabled?: boolean;
        class?: string;
        id?: string;
        name?: string;
        value?: string;
        [key: string]: unknown;
    } = $props();
</script>

<button
    type="button"
    role="checkbox"
    aria-checked={checked}
    data-state={checked ? 'checked' : 'unchecked'}
    data-slot="checkbox"
    {disabled}
    {id}
    class={cn(
        'peer size-[18px] shrink-0 rounded-[2px] border-[1.5px] border-[#545454] bg-white text-white transition-colors outline-none focus-visible:outline-2 focus-visible:outline-black focus-visible:outline-offset-0 data-[state=checked]:border-black data-[state=checked]:bg-black data-[state=checked]:text-white disabled:cursor-not-allowed disabled:opacity-50',
        className,
    )}
    onclick={() => { if (!disabled) checked = !checked; }}
    {...rest}
>
    {#if checked}
        <div data-slot="checkbox-indicator" class="grid place-content-center text-current transition-none">
            <Check class="size-3.5" />
        </div>
    {/if}
</button>
{#if name}
    <input type="hidden" {name} {value} />
{/if}
