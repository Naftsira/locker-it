<script lang="ts">
    import { Link, page } from '@inertiajs/svelte';
    import BarChart3 from '@lucide/svelte/icons/bar-chart-3';
    import Box from '@lucide/svelte/icons/box';
    import Building2 from '@lucide/svelte/icons/building-2';
    import CreditCard from '@lucide/svelte/icons/credit-card';
    import LayoutGrid from '@lucide/svelte/icons/layout-grid';
    import Lock from '@lucide/svelte/icons/lock';
    import MapPin from '@lucide/svelte/icons/map-pin';
    import Receipt from '@lucide/svelte/icons/receipt';
    import SlidersHorizontal from '@lucide/svelte/icons/sliders-horizontal';
    import type { Snippet } from 'svelte';
    import AppLogo from '@/components/AppLogo.svelte';
    import NavMain from '@/components/NavMain.svelte';
    import NavUser from '@/components/NavUser.svelte';
    import {
        Sidebar,
        SidebarContent,
        SidebarFooter,
        SidebarHeader,
        SidebarMenu,
        SidebarMenuButton,
        SidebarMenuItem,
    } from '@/components/ui/sidebar';
    import { toUrl } from '@/lib/utils';
    import { dashboard } from '@/routes';
    import type { NavItem } from '@/types';

    let {
        children,
    }: {
        children?: Snippet;
    } = $props();

    const user = $derived(page.props.auth?.user);
    const isAdmin = $derived(user?.role === 'admin');

    const customerNavItems: NavItem[] = [
        {
            title: 'Dashboard',
            href: dashboard(),
            icon: LayoutGrid,
        },
        {
            title: 'Cari Loker',
            href: '/lokasi',
            icon: MapPin,
        },
        {
            title: 'Booking Saya',
            href: '/bookings',
            icon: Receipt,
        },
        {
            title: 'Simulasi 3D',
            href: '/simul',
            icon: Box,
        },
    ];

    const adminNavItems: NavItem[] = [
        {
            title: 'Admin Dashboard',
            href: '/admin',
            icon: LayoutGrid,
        },
        {
            title: 'Verifikasi Bayar',
            href: '/admin/payments',
            icon: CreditCard,
        },
        {
            title: 'Semua Booking',
            href: '/admin/bookings',
            icon: Receipt,
        },
        {
            title: 'Loker',
            href: '/admin/lockers',
            icon: Lock,
        },
        {
            title: 'Lokasi',
            href: '/admin/locations',
            icon: MapPin,
        },
        {
            title: 'Kota',
            href: '/admin/cities',
            icon: Building2,
        },
        {
            title: 'Tarif & Batas Bayar',
            href: '/admin/settings',
            icon: SlidersHorizontal,
        },
        {
            title: 'Laporan',
            href: '/admin/reports',
            icon: BarChart3,
        },
    ];

    const mainNavItems = $derived(isAdmin ? adminNavItems : customerNavItems);
    const homeHref = $derived(isAdmin ? '/admin' : toUrl(dashboard()));
</script>

<Sidebar collapsible="icon" variant="inset" class="border-r border-[#E2E2E2] bg-white">
    <SidebarHeader class="border-b border-[#E2E2E2] py-3">
        <SidebarMenu>
            <SidebarMenuItem>
                <SidebarMenuButton size="lg" asChild>
                    {#snippet children(props)}
                        <Link
                            {...props}
                            href={homeHref}
                            class={props.class}
                        >
                            <AppLogo />
                        </Link>
                    {/snippet}
                </SidebarMenuButton>
            </SidebarMenuItem>
        </SidebarMenu>
    </SidebarHeader>

    <SidebarContent class="py-3">
        <NavMain items={mainNavItems} label={isAdmin ? 'Operasional Admin' : 'Menu Pelanggan'} />
    </SidebarContent>

    <SidebarFooter class="border-t border-[#E2E2E2] py-2">
        <NavUser />
    </SidebarFooter>
</Sidebar>
{@render children?.()}
