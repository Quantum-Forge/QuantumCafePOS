<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { computed } from 'vue';
import Heading from '@/components/Heading.vue';
import { Button } from '@/components/ui/button';
import { useCan } from '@/composables/useCan';
import { useCurrentUrl } from '@/composables/useCurrentUrl';
import { toUrl } from '@/lib/utils';
import type { NavItem } from '@/types';

defineOptions({
    inheritAttrs: false,
});

const { can } = useCan();
const { isCurrentOrParentUrl } = useCurrentUrl();

const navItems = computed<NavItem[]>(() => {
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
</script>

<template>
    <div class="space-y-6">
        <Heading
            class="!mb-0"
            title="Pengaturan"
            description="Kelola profil, keamanan, dan akses pengguna."
        />

        <nav
            aria-label="Pengaturan"
            class="flex [scrollbar-width:none] gap-1 overflow-x-auto border-b"
        >
            <Button
                v-for="item in navItems"
                :key="toUrl(item.href)"
                variant="ghost"
                class="h-11 shrink-0 rounded-none border-b-2 border-transparent px-3 text-muted-foreground aria-[current=page]:border-primary aria-[current=page]:font-semibold aria-[current=page]:text-foreground lg:h-10"
                as-child
            >
                <Link
                    :href="item.href"
                    :aria-current="
                        isCurrentOrParentUrl(item.href) ? 'page' : undefined
                    "
                >
                    {{ item.title }}
                </Link>
            </Button>
        </nav>

        <div class="min-w-0">
            <slot />
        </div>
    </div>
</template>
