<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import {
    Shield,
    ShieldCheck,
    Store,
    UserRound,
    Users,
} from '@lucide/vue';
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

type NavGroup = {
    label: string;
    items: NavItem[];
};

const { can } = useCan();
const { isCurrentOrParentUrl } = useCurrentUrl();

const navGroups = computed<NavGroup[]>(() => {
    const groups: NavGroup[] = [
        {
            label: 'Akun',
            items: [
                {
                    title: 'Profil',
                    href: '/settings/profile',
                    icon: UserRound,
                },
                {
                    title: 'Keamanan',
                    href: '/settings/security',
                    icon: Shield,
                },
            ],
        },
    ];

    const adminItems: NavItem[] = [];

    if (can('outlet-management.access')) {
        adminItems.push({
            title: 'Outlet',
            href: '/settings/outlets',
            icon: Store,
        });
    }

    if (can('user-management.access')) {
        adminItems.push({
            title: 'Pengguna',
            href: '/settings/users',
            icon: Users,
        });
    }

    if (can('role-management.access')) {
        adminItems.push({
            title: 'Role & Permission',
            href: '/settings/roles',
            icon: ShieldCheck,
        });
    }

    if (adminItems.length > 0) {
        groups.push({ label: 'Administrasi', items: adminItems });
    }

    return groups;
});
</script>

<template>
    <div class="space-y-6">
        <Heading
            class="mb-0"
            title="Pengaturan"
            description="Kelola akun, tampilan, dan akses pengguna."
        />

        <div
            class="flex flex-col gap-6 lg:flex-row lg:items-start lg:gap-8"
        >
            <nav
                aria-label="Pengaturan"
                class="sticky top-14 z-20 -mx-4 border-b bg-background px-4 py-3 lg:top-20 lg:z-auto lg:mx-0 lg:w-56 lg:shrink-0 lg:border-b-0 lg:bg-transparent lg:px-0 lg:py-0"
            >
                <div class="flex flex-col gap-4">
                    <div
                        v-for="group in navGroups"
                        :key="group.label"
                        class="space-y-2"
                    >
                        <p
                            class="px-1 text-xs font-medium tracking-wide text-muted-foreground uppercase lg:px-3"
                        >
                            {{ group.label }}
                        </p>
                        <div
                            class="flex flex-wrap gap-2 lg:flex-col lg:gap-1"
                        >
                            <Button
                                v-for="item in group.items"
                                :key="toUrl(item.href)"
                                variant="ghost"
                                class="h-11 justify-start gap-2 px-3 text-muted-foreground aria-[current=page]:bg-accent aria-[current=page]:font-semibold aria-[current=page]:text-accent-foreground lg:w-full"
                                as-child
                            >
                                <Link
                                    :href="item.href"
                                    :aria-current="
                                        isCurrentOrParentUrl(item.href)
                                            ? 'page'
                                            : undefined
                                    "
                                >
                                    <component
                                        :is="item.icon"
                                        class="size-4 shrink-0"
                                        aria-hidden="true"
                                    />
                                    {{ item.title }}
                                </Link>
                            </Button>
                        </div>
                    </div>
                </div>
            </nav>

            <div class="min-w-0 flex-1 max-lg:[&_:focus]:scroll-mt-56">
                <slot />
            </div>
        </div>
    </div>
</template>
