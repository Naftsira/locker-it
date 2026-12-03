<script lang="ts">
    let {
        class: className = '',
        ...rest
    }: {
        class?: string;
        [key: string]: unknown;
    } = $props();
</script>

<svg
    xmlns="http://www.w3.org/2000/svg"
    viewBox="0 0 24 24"
    fill="none"
    stroke="currentColor"
    stroke-width="2"
    stroke-linecap="square"
    stroke-linejoin="miter"
    class={className}
    {...rest}
>
    <rect x="4" y="3" width="16" height="18" rx="1" />
    <line x1="4" y1="10" x2="20" y2="10" />
    <rect x="9" y="13" width="6" height="4" fill="currentColor" stroke="none" />
    <line x1="8" y1="6.5" x2="12" y2="6.5" />
</svg>
