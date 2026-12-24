<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import Heading from '@/components/Heading.vue';
import { Button } from '@/components/ui/button';
import { Separator } from '@/components/ui/separator';
import { useCan } from '@/composables/useCan';
import { useCurrentUrl } from '@/composables/useCurrentUrl';
import { toUrl } from '@/lib/utils';
import type { NavItem } from '@/types';
import { computed } from 'vue';

const { can } = useCan();

const sidebarNavItems = computed<NavItem[]>(() => {
    const items: NavItem[] = [
        { title: 'Profil', href: '/settings/profile' },
        { title: 'Keamanan', href: '/settings/security' },
        { title: 'Tampilan', href: '/settings/appearance' },
    ];

    if (can('user-management.access')) {
        items.push({ title: 'Pengguna', href: '/settings/users' });
    }

    if (can('role-management.access')) {
        items.push({ title: 'Role & Permission', href: '/settings/roles' });
    }

    return items;
});

const { isCurrentOrParentUrl } = useCurrentUrl();
</script>

<template>
    <div class="mx-auto w-full max-w-[1200px] px-4 py-6">
        <Heading
            title="Pengaturan"
            description="Kelola profil, keamanan, dan akses pengguna."
        />

        <div class="flex flex-col gap-6 lg:flex-row lg:gap-12">
            <aside class="w-full lg:w-48">
                <nav
                    class="flex flex-col gap-1"
                    aria-label="Pengaturan"
                >
                    <Button
                        v-for="item in sidebarNavItems"
                        :key="toUrl(item.href)"
                        variant="ghost"
                        :class="[
                            'h-11 w-full justify-start md:h-10',
                            { 'bg-muted': isCurrentOrParentUrl(item.href) },
                        ]"
                        as-child
                    >
                        <Link :href="item.href">
                            {{ item.title }}
                        </Link>
                    </Button>
                </nav>
            </aside>

            <Separator class="lg:hidden" />

            <div class="min-w-0 flex-1">
                <slot />
            </div>
        </div>
    </div>
</template>
