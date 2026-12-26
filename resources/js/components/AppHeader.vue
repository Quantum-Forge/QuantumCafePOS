<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import {
    LayoutGrid,
    Maximize2,
    Menu,
    Minimize2,
    Package,
    Settings,
    ShoppingCart,
    Store,
    Warehouse,
} from '@lucide/vue';
import { useFullscreen, useNow } from '@vueuse/core';
import { computed, ref } from 'vue';
import AppLogoIcon from '@/components/AppLogoIcon.vue';
import { Button } from '@/components/ui/button';
import {
    DropdownMenu,
    DropdownMenuContent,
    DropdownMenuTrigger,
} from '@/components/ui/dropdown-menu';
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select';
import {
    Sheet,
    SheetClose,
    SheetContent,
    SheetHeader,
    SheetTitle,
    SheetTrigger,
} from '@/components/ui/sheet';
import UserMenuContent from '@/components/UserMenuContent.vue';
import { useCan } from '@/composables/useCan';
import { useCurrentUrl } from '@/composables/useCurrentUrl';
import { getInitials } from '@/composables/useInitials';
import { toUrl } from '@/lib/utils';
import type { NavItem } from '@/types';

const page = usePage();
const user = computed(() => page.props.auth.user);
const home = computed(() => page.props.auth.home || '/settings/profile');
const { can } = useCan();
const { currentUrl } = useCurrentUrl();

// ponytail: >6 nav items in Fase 2–4 — slice(0, 6) inline + DropdownMenu "Lainnya" for overflow.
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
                'outlet-management.access',
                'user-management.access',
                'role-management.access',
            ],
        },
    ];

    return items.filter((item) => !item.permissions || can(item.permissions));
});

function isActive(item: NavItem): boolean {
    const segment = `/${toUrl(item.href).split('/')[1]}`;

    return (
        currentUrl.value === segment ||
        currentUrl.value.startsWith(`${segment}/`)
    );
}

const now = useNow({ interval: 30_000 });
const timeFormat = new Intl.DateTimeFormat('id-ID', {
    timeZone: 'Asia/Jakarta',
    hour: '2-digit',
    minute: '2-digit',
    timeZoneName: 'short',
});
const dateFormat = new Intl.DateTimeFormat('id-ID', {
    timeZone: 'Asia/Jakarta',
    dateStyle: 'full',
});

const {
    isSupported: fullscreenSupported,
    isFullscreen,
    toggle: toggleFullscreen,
} = useFullscreen();
const canFullscreen = computed(
    () =>
        fullscreenSupported.value &&
        typeof document !== 'undefined' &&
        document.fullscreenEnabled,
);
const isPos = computed(
    () => currentUrl.value === '/pos' || currentUrl.value.startsWith('/pos/'),
);

const outlets = computed(() => {
    const list = page.props.auth.outlets ?? [];

    if (list.length > 0) {
        return list;
    }

    return page.props.auth.outlet
        ? [page.props.auth.outlet]
        : [{ id: 0, name: 'Outlet utama' }];
});

// ponytail: local outlet pick only. Persist switch + query scope when multi-cabang ships.
const selectedOutletId = ref(
    String(page.props.auth.outlet?.id ?? outlets.value[0]?.id ?? 0),
);

function onOutletChange(value: unknown): void {
    selectedOutletId.value = String(value ?? selectedOutletId.value);
}
</script>

<template>
    <header
        class="sticky top-0 z-30 flex h-14 shrink-0 items-center gap-2 border-b bg-card px-4"
    >
        <Sheet>
            <SheetTrigger as-child>
                <Button
                    variant="ghost"
                    size="icon"
                    class="size-11 lg:hidden"
                    aria-label="Buka menu"
                >
                    <Menu />
                </Button>
            </SheetTrigger>
            <SheetContent side="left" class="w-72 bg-card p-4">
                <SheetHeader class="text-left">
                    <SheetTitle class="flex items-center gap-2 text-base">
                        <AppLogoIcon class="size-6 shrink-0 text-primary" />
                        <span>{{ page.props.name }}</span>
                    </SheetTitle>
                </SheetHeader>
                <nav aria-label="Menu utama" class="mt-4 flex flex-col gap-1">
                    <SheetClose
                        v-for="item in mainNavItems"
                        :key="toUrl(item.href)"
                        as-child
                    >
                        <Button
                            variant="ghost"
                            class="h-11 w-full justify-start gap-3 aria-[current=page]:bg-accent aria-[current=page]:font-semibold aria-[current=page]:text-accent-foreground"
                            as-child
                        >
                            <Link
                                :href="item.href"
                                :aria-current="
                                    isActive(item) ? 'page' : undefined
                                "
                            >
                                <component
                                    v-if="item.icon"
                                    :is="item.icon"
                                    class="size-5 shrink-0"
                                />
                                <span>{{ item.title }}</span>
                            </Link>
                        </Button>
                    </SheetClose>
                </nav>
            </SheetContent>
        </Sheet>

        <Link
            :href="home"
            :aria-label="page.props.name"
            class="flex h-11 shrink-0 items-center gap-2 rounded-md px-1 outline-none focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50"
        >
            <span
                class="grid size-8 shrink-0 place-items-center rounded-md bg-primary text-primary-foreground"
            >
                <AppLogoIcon class="size-5" />
            </span>
            <span
                class="hidden truncate text-sm font-semibold sm:inline lg:hidden 2xl:inline"
            >
                {{ page.props.name }}
            </span>
        </Link>

        <Select
            :model-value="selectedOutletId"
            @update:model-value="onOutletChange"
        >
            <SelectTrigger
                size="sm"
                class="ml-2 hidden bg-muted md:flex"
                aria-label="Pilih outlet"
            >
                <Store class="size-4 text-muted-foreground" />
                <SelectValue placeholder="Pilih outlet" />
            </SelectTrigger>
            <SelectContent>
                <SelectItem
                    v-for="outlet in outlets"
                    :key="outlet.id"
                    :value="String(outlet.id)"
                >
                    {{ outlet.name }}
                </SelectItem>
            </SelectContent>
        </Select>

        <nav
            aria-label="Menu utama"
            class="ml-2 hidden min-w-0 items-center gap-1 lg:flex"
        >
            <Button
                v-for="item in mainNavItems"
                :key="toUrl(item.href)"
                variant="ghost"
                class="relative h-11 px-3 aria-[current=page]:bg-accent aria-[current=page]:font-semibold aria-[current=page]:text-accent-foreground aria-[current=page]:after:absolute aria-[current=page]:after:inset-x-3 aria-[current=page]:after:-bottom-1.5 aria-[current=page]:after:h-0.5 aria-[current=page]:after:bg-primary"
                as-child
            >
                <Link
                    :href="item.href"
                    :aria-current="isActive(item) ? 'page' : undefined"
                >
                    <component
                        v-if="item.icon"
                        :is="item.icon"
                        class="hidden size-4 shrink-0 xl:block"
                    />
                    <span>{{ item.title }}</span>
                </Link>
            </Button>
        </nav>

        <div class="ml-auto flex items-center gap-2">
            <div
                class="hidden flex-col items-end leading-tight whitespace-nowrap lg:flex"
            >
                <time
                    class="text-sm font-semibold tabular-nums"
                    :datetime="now.toISOString()"
                >
                    {{ timeFormat.format(now) }}
                </time>
                <span class="hidden text-sm text-muted-foreground 2xl:block">
                    {{ dateFormat.format(now) }}
                </span>
            </div>

            <Button
                v-if="canFullscreen && !isPos"
                variant="ghost"
                size="icon"
                class="size-11 md:size-11"
                aria-label="Layar penuh"
                :aria-pressed="isFullscreen"
                @click="toggleFullscreen"
            >
                <Minimize2 v-if="isFullscreen" />
                <Maximize2 v-else />
            </Button>

            <div class="h-8 w-px bg-border" />

            <DropdownMenu v-if="user">
                <DropdownMenuTrigger as-child>
                    <Button
                        variant="ghost"
                        class="h-11 gap-2 px-2 md:h-11"
                        :aria-label="`Menu pengguna ${user.name}`"
                    >
                        <span
                            class="grid size-8 shrink-0 place-items-center rounded-full border border-primary/20 bg-accent text-sm font-semibold text-accent-foreground"
                        >
                            {{ getInitials(user.name) }}
                        </span>
                        <span
                            class="hidden max-w-40 text-left text-sm leading-tight xl:block"
                        >
                            <span class="block truncate font-medium">{{
                                user.name
                            }}</span>
                            <span
                                v-if="page.props.auth.role"
                                class="block truncate font-normal text-muted-foreground"
                            >
                                {{ page.props.auth.role }}
                            </span>
                        </span>
                    </Button>
                </DropdownMenuTrigger>
                <DropdownMenuContent align="end" class="min-w-56">
                    <UserMenuContent :user="user" />
                </DropdownMenuContent>
            </DropdownMenu>
        </div>
    </header>
</template>
