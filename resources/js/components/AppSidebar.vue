<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import {
    LayoutGrid,
    Package,
    Settings,
    ShoppingCart,
    Warehouse,
} from '@lucide/vue';
import { computed } from 'vue';
import AppLogo from '@/components/AppLogo.vue';
import NavMain from '@/components/NavMain.vue';
import NavUser from '@/components/NavUser.vue';
import {
    Sidebar,
    SidebarContent,
    SidebarFooter,
    SidebarHeader,
    SidebarMenu,
    SidebarMenuButton,
    SidebarMenuItem,
} from '@/components/ui/sidebar';
import { useCan } from '@/composables/useCan';
import type { NavItem } from '@/types';
import { usePage } from '@inertiajs/vue3';

const { can } = useCan();
const page = usePage();

const mainNavItems = computed<NavItem[]>(() => {
    const items: NavItem[] = [
        {
            title: 'Dashboard',
            href: '/dashboard',
            icon: LayoutGrid,
            permissions: ['dashboard.access'],
        },
        {
            title: 'POS',
            href: '/pos',
            icon: ShoppingCart,
            permissions: ['pos.access'],
        },
        {
            title: 'Produk dan Resep',
            href: '/products',
            icon: Package,
            permissions: ['products.access'],
        },
        {
            title: 'Inventaris',
            href: '/inventory',
            icon: Warehouse,
            permissions: ['inventory.access'],
        },
        {
            title: 'Pengaturan',
            href: '/settings/profile',
            icon: Settings,
            permissions: [
                'settings.access',
                'user-management.access',
                'role-management.access',
            ],
        },
    ];

    return items.filter(
        (item) => !item.permissions || can(item.permissions),
    );
});

const home = computed(() => page.props.auth.home || '/settings/profile');
</script>

<template>
    <Sidebar collapsible="icon" variant="inset">
        <SidebarHeader>
            <SidebarMenu>
                <SidebarMenuItem>
                    <SidebarMenuButton size="lg" as-child>
                        <Link :href="home">
                            <AppLogo />
                        </Link>
                    </SidebarMenuButton>
                </SidebarMenuItem>
            </SidebarMenu>
        </SidebarHeader>

        <SidebarContent>
            <NavMain :items="mainNavItems" />
        </SidebarContent>

        <SidebarFooter>
            <NavUser />
        </SidebarFooter>
    </Sidebar>
    <slot />
</template>
