<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import {
    Coffee,
    History,
    Leaf,
    Maximize2,
    Minimize2,
    ReceiptText,
    Search,
    X,
} from '@lucide/vue';
import { useEventListener, useFullscreen } from '@vueuse/core';
import { computed, ref, useTemplateRef } from 'vue';
import CartPanel from '@/components/pos/CartPanel.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import {
    Sheet,
    SheetClose,
    SheetContent,
    SheetDescription,
    SheetTitle,
    SheetTrigger,
} from '@/components/ui/sheet';
import type { PosProduct } from '@/composables/usePosCart';
import { formatRupiah } from '@/lib/utils';

defineOptions({
    layout: {
        fullBleed: true,
    },
});

// ponytail: static mockup — wire to props.products + usePosCart (see git history) when layout is approved.
const products: PosProduct[] = [
    {
        id: 1,
        name: 'Kopi Gula Aren',
        code: 'KGA-01',
        category: 'Kopi',
        price: 15_000,
        image_url: null,
        stock_status: 'ok',
    },
    {
        id: 2,
        name: 'Americano',
        code: 'KOP-01',
        category: 'Kopi',
        price: 18_000,
        image_url: null,
        stock_status: 'ok',
    },
    {
        id: 3,
        name: 'Kopi Susu',
        code: 'KOP-02',
        category: 'Kopi',
        price: 16_000,
        image_url: null,
        stock_status: 'ok',
    },
    {
        id: 4,
        name: 'Cappuccino',
        code: 'KOP-03',
        category: 'Kopi',
        price: 22_000,
        image_url: null,
        stock_status: 'ok',
    },
    {
        id: 5,
        name: 'Caffe Latte',
        code: 'KOP-04',
        category: 'Kopi',
        price: 22_000,
        image_url: null,
        stock_status: 'ok',
    },
    {
        id: 6,
        name: 'Mocha',
        code: 'KOP-05',
        category: 'Kopi',
        price: 25_000,
        image_url: null,
        stock_status: 'ok',
    },
    {
        id: 7,
        name: 'Teh Tarik',
        code: 'TEH-01',
        category: 'Teh',
        price: 18_000,
        image_url: null,
        stock_status: 'ok',
    },
    {
        id: 8,
        name: 'Lemon Tea',
        code: 'TEH-02',
        category: 'Teh',
        price: 12_000,
        image_url: null,
        stock_status: 'ok',
    },
    {
        id: 9,
        name: 'Thai Tea',
        code: 'TEH-03',
        category: 'Teh',
        price: 16_000,
        image_url: null,
        stock_status: 'ok',
    },
    {
        id: 10,
        name: 'Teh Leci',
        code: 'TEH-04',
        category: 'Teh',
        price: 15_000,
        image_url: null,
        stock_status: 'low',
    },
    {
        id: 11,
        name: 'Matcha Latte',
        code: 'MAT-01',
        category: 'Matcha',
        price: 25_000,
        image_url: null,
        stock_status: 'ok',
    },
    {
        id: 12,
        name: 'Dirty Matcha',
        code: 'MAT-02',
        category: 'Matcha',
        price: 28_000,
        image_url: null,
        stock_status: 'ok',
    },
    {
        id: 13,
        name: 'Matcha Gula Aren',
        code: 'MAT-03',
        category: 'Matcha',
        price: 26_000,
        image_url: null,
        stock_status: 'low',
    },
    {
        id: 14,
        name: 'Hojicha Latte',
        code: 'MAT-04',
        category: 'Matcha',
        price: 27_000,
        image_url: null,
        stock_status: 'out',
    },
];
const cartQty: Record<number, number> = { 1: 2, 7: 1, 11: 1 };
const itemCount = 4;
const total = 68_000;
const activeCategory = 'Semua';
const categories = ['Kopi', 'Teh', 'Matcha'];
const categoryIcons = { Kopi: Coffee, Teh: Leaf, Matcha: Leaf } as const;
const sections = categories.map((category) => ({
    title: category,
    icon: categoryIcons[category as keyof typeof categoryIcons],
    items: products.filter((product) => product.category === category),
}));

const search = ref('');
const searchInput = useTemplateRef<{ $el: HTMLInputElement }>('searchInput');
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

function productLabel(product: PosProduct) {
    const stock = {
        ok: '',
        low: ', stok menipis',
        out: ', stok habis',
    }[product.stock_status];

    return `Tambah ${product.name}, ${formatRupiah(product.price)}${stock}`;
}

useEventListener('keydown', (event: KeyboardEvent) => {
    if (
        event.key !== '/' ||
        event.ctrlKey ||
        event.metaKey ||
        event.altKey ||
        (event.target as HTMLElement | null)?.closest(
            'input, textarea, select, [contenteditable="true"]',
        )
    ) {
        return;
    }

    event.preventDefault();
    searchInput.value?.$el.focus();
});
</script>

<template>
    <Head title="POS" />
    <div class="flex min-h-0 min-w-0 flex-1 flex-col">
        <h1 class="sr-only">Kasir</h1>
        <div class="flex min-h-0 flex-1">
            <div class="flex min-w-0 flex-1 flex-col">
                <div
                    class="shrink-0 space-y-3 border-b bg-card px-4 py-3 lg:px-6"
                >
                    <div class="flex items-center justify-between gap-3">
                        <div class="relative w-full max-w-lg min-w-0 flex-1">
                            <Search
                                class="pointer-events-none absolute top-1/2 left-3 size-4 -translate-y-1/2 text-muted-foreground"
                            />
                            <Input
                                ref="searchInput"
                                v-model="search"
                                type="search"
                                placeholder="Cari nama atau kode produk"
                                aria-label="Cari produk"
                                aria-keyshortcuts="/"
                                autocomplete="off"
                                class="h-11 bg-background pr-10 pl-9 md:h-11"
                            />
                            <kbd
                                v-if="!search"
                                class="pointer-events-none absolute top-1/2 right-3 hidden -translate-y-1/2 rounded-sm border bg-card px-1.5 font-sans text-sm text-muted-foreground lg:block"
                            >
                                /
                            </kbd>
                        </div>
                        <Button
                            v-if="canFullscreen"
                            type="button"
                            variant="outline"
                            class="h-11 shrink-0 cursor-pointer md:h-11"
                            :aria-label="
                                isFullscreen
                                    ? 'Keluar layar penuh'
                                    : 'Layar penuh'
                            "
                            :aria-pressed="isFullscreen"
                            @click="toggleFullscreen"
                        >
                            <Minimize2 v-if="isFullscreen" />
                            <Maximize2 v-else />
                            <span class="hidden sm:inline">
                                {{
                                    isFullscreen
                                        ? 'Keluar layar penuh'
                                        : 'Layar penuh'
                                }}
                            </span>
                        </Button>
                    </div>

                    <div
                        class="-mx-1 flex [scrollbar-width:none] gap-2 overflow-x-auto p-1 [&::-webkit-scrollbar]:hidden"
                    >
                        <button
                            v-for="category in ['Semua', ...categories]"
                            :key="category"
                            type="button"
                            :aria-pressed="activeCategory === category"
                            class="h-11 shrink-0 cursor-pointer rounded-md border px-4 text-sm font-medium whitespace-nowrap transition-colors outline-none focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50 motion-reduce:transition-none"
                            :class="
                                activeCategory === category
                                    ? 'border-primary bg-primary text-primary-foreground'
                                    : 'bg-card hover:bg-accent hover:text-accent-foreground'
                            "
                        >
                            {{ category }}
                        </button>
                    </div>
                </div>

                <div
                    class="flex-1 overflow-y-auto bg-background p-4 pb-24 md:pb-4 lg:p-6"
                >
                    <section
                        v-for="section in sections"
                        :key="section.title"
                        class="mb-8 last:mb-0"
                    >
                        <div class="mb-3 flex items-center gap-3">
                            <h2 class="text-sm font-semibold">
                                {{ section.title }}
                            </h2>
                            <span
                                class="text-sm text-muted-foreground tabular-nums"
                            >
                                {{ section.items.length }} produk
                            </span>
                            <div class="h-px flex-1 bg-border" />
                        </div>
                        <div
                            class="grid grid-cols-[repeat(auto-fill,minmax(10rem,1fr))] gap-3 lg:gap-4"
                        >
                            <button
                                v-for="product in section.items"
                                :key="product.id"
                                type="button"
                                class="relative flex cursor-pointer flex-col rounded-lg border bg-card p-3 text-left transition-transform duration-100 outline-none hover:border-primary/60 focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50 active:scale-[0.98] motion-reduce:transition-none"
                                :aria-label="productLabel(product)"
                            >
                                <span
                                    class="relative grid aspect-square place-items-center overflow-hidden rounded-md bg-muted"
                                >
                                    <component
                                        :is="section.icon"
                                        class="size-8 text-muted-foreground"
                                    />
                                    <span
                                        v-if="product.stock_status === 'low'"
                                        class="absolute top-2 left-2 rounded-full bg-warning px-2 text-sm font-medium text-warning-foreground"
                                    >
                                        Stok menipis
                                    </span>
                                    <span
                                        v-else-if="
                                            product.stock_status === 'out'
                                        "
                                        class="absolute top-2 left-2 rounded-full bg-destructive px-2 text-sm font-medium text-destructive-foreground"
                                    >
                                        Stok habis
                                    </span>
                                    <span
                                        v-if="cartQty[product.id]"
                                        class="absolute top-2 right-2 grid h-6 min-w-6 place-items-center rounded-full bg-primary px-1.5 text-sm font-semibold text-primary-foreground tabular-nums"
                                    >
                                        {{ cartQty[product.id] }}
                                    </span>
                                </span>
                                <span class="mt-3 truncate text-sm font-medium">
                                    {{ product.name }}
                                </span>
                                <span
                                    class="mt-1 flex items-center justify-between gap-2"
                                >
                                    <span
                                        class="truncate text-sm text-muted-foreground"
                                    >
                                        {{ product.code }}
                                    </span>
                                    <span
                                        class="text-sm font-semibold tabular-nums"
                                    >
                                        {{ formatRupiah(product.price) }}
                                    </span>
                                </span>
                            </button>
                        </div>
                    </section>
                </div>
            </div>

            <aside
                class="hidden shrink-0 flex-col border-l bg-card md:flex md:w-[360px] lg:w-[400px]"
                aria-label="Keranjang"
            >
                <CartPanel />
            </aside>
        </div>

        <footer
            class="hidden h-11 shrink-0 items-center justify-between border-t bg-card px-4 text-sm text-muted-foreground md:flex"
        >
            <div class="flex items-center gap-2">
                <Button
                    type="button"
                    variant="ghost"
                    class="h-11 cursor-pointer px-3 font-normal md:h-11"
                >
                    <History />
                    Riwayat penjualan
                </Button>
                <div class="h-5 w-px bg-border" />
                <Button
                    type="button"
                    variant="ghost"
                    class="h-11 cursor-pointer px-3 font-normal md:h-11"
                >
                    <ReceiptText />
                    Struk terakhir
                </Button>
            </div>
            <span>Shift: Kasir 1</span>
        </footer>

        <div
            class="fixed inset-x-0 bottom-0 z-40 flex h-[calc(4rem+env(safe-area-inset-bottom))] items-center justify-between gap-3 border-t bg-card px-4 pb-[env(safe-area-inset-bottom)] md:hidden"
        >
            <div class="flex flex-col leading-tight">
                <span class="text-sm text-muted-foreground tabular-nums">
                    {{ itemCount }} item
                </span>
                <span class="font-semibold tabular-nums">
                    {{ formatRupiah(total) }}
                </span>
            </div>
            <Sheet>
                <SheetTrigger as-child>
                    <Button class="h-11 cursor-pointer">Lihat keranjang</Button>
                </SheetTrigger>
                <SheetContent
                    side="bottom"
                    class="h-[90dvh] gap-0 bg-card p-0 [&>button:last-child]:hidden"
                >
                    <SheetTitle class="sr-only">Keranjang</SheetTitle>
                    <SheetDescription class="sr-only">
                        Ringkasan pesanan dan pembayaran.
                    </SheetDescription>
                    <CartPanel>
                        <template #close>
                            <SheetClose as-child>
                                <Button
                                    variant="ghost"
                                    size="icon"
                                    class="cursor-pointer"
                                    aria-label="Tutup keranjang"
                                >
                                    <X />
                                </Button>
                            </SheetClose>
                        </template>
                    </CartPanel>
                </SheetContent>
            </Sheet>
        </div>
    </div>
</template>
