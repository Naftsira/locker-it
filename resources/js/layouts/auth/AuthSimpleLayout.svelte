<script lang="ts">
    import { Link } from '@inertiajs/svelte';
    import type { Snippet } from 'svelte';
    import AppLogoIcon from '@/components/AppLogoIcon.svelte';
    import { home } from '@/routes';

    let {
        title = '',
        description = '',
        children,
    }: {
        title?: string;
        description?: string;
        children?: Snippet;
    } = $props();
</script>

<div
    class="flex min-h-svh flex-col items-center justify-center bg-[#F6F6F6] p-4 text-[#1F1F1F] md:p-8"
>
    <div class="w-full max-w-md rounded border border-[#E2E2E2] border-t-4 border-t-[#FFE500] bg-white p-6 text-[#1F1F1F] shadow-[0_1px_3px_rgba(0,0,0,0.08)] sm:p-8">
        <div class="flex flex-col gap-6">
            <div class="flex flex-col items-center gap-4">
                <Link
                    href={home()}
                    class="flex items-center gap-2.5 font-medium"
                >
                    <div
                        class="flex size-10 items-center justify-center rounded bg-black text-[#FFE500]"
                    >
                        <AppLogoIcon class="size-6" />
                    </div>
                    <span class="text-lg font-bold tracking-tight text-black">LockerIt</span>
                </Link>
                <div class="space-y-1.5 text-center">
                    <h1 class="text-2xl font-semibold tracking-[-0.01em] text-black">{title}</h1>
                    <p class="text-center text-sm text-[#545454]">
                        {description}
                    </p>
                </div>
            </div>
            {@render children?.()}
        </div>
    </div>
</div>
