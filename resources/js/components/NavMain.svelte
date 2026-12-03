<script lang="ts">
    import { Link } from '@inertiajs/svelte';
    import {
        SidebarGroup,
        SidebarGroupLabel,
        SidebarMenu,
        SidebarMenuButton,
        SidebarMenuItem,
    } from '@/components/ui/sidebar';
    import { currentUrlState } from '@/lib/currentUrl.svelte';
    import { toUrl } from '@/lib/utils';
    import type { NavItem } from '@/types';

    let {
        items = [],
        label = 'Menu',
    }: {
        items: NavItem[];
        label?: string;
    } = $props();

    const url = currentUrlState();
</script>

<SidebarGroup class="px-2 py-0">
    <SidebarGroupLabel class="text-[11px] font-semibold uppercase tracking-[0.04em] text-[#545454]">
        {label}
    </SidebarGroupLabel>
    <SidebarMenu class="gap-1">
        {#each items as item (toUrl(item.href))}
            {@const active = url.isCurrentUrl(item.href, url.currentUrl)}
            <SidebarMenuItem>
                <SidebarMenuButton
                    asChild
                    isActive={active}
                    tooltip={item.title}
                >
                    {#snippet children(props)}
                        <Link
                            {...props}
                            href={toUrl(item.href)}
                            class={`${props.class} rounded transition-colors ${
                                active
                                    ? 'bg-[#FFE500] font-semibold text-black hover:bg-[#FFE500] hover:text-black'
                                    : 'text-[#1F1F1F] hover:bg-[#F6F6F6] hover:text-black'
                            }`}
                        >
                            {#if item.icon}
                                <item.icon class="size-4 shrink-0" />
                            {/if}
                            <span>{item.title}</span>
                        </Link>
                    {/snippet}
                </SidebarMenuButton>
            </SidebarMenuItem>
        {/each}
    </SidebarMenu>
</SidebarGroup>
