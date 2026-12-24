<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { Coffee, Search, X } from '@lucide/vue';
import { useEventListener } from '@vueuse/core';
import { computed, ref, useTemplateRef } from 'vue';
import CartPanel from '@/components/pos/CartPanel.vue';
import { Button } from '@/components/ui/button';
import {
    Empty,
    EmptyContent,
    EmptyDescription,
    EmptyHeader,
    EmptyMedia,
    EmptyTitle,
} from '@/components/ui/empty';
import { Input } from '@/components/ui/input';
import {
    Sheet,
    SheetClose,
    SheetContent,
    SheetDescription,
    SheetTitle,
    SheetTrigger,
} from '@/components/ui/sheet';
import { useCan } from '@/composables/useCan';
import { usePosCart } from '@/composables/usePosCart';
import type { PosProduct } from '@/composables/usePosCart';
import { formatRupiah } from '@/lib/utils';
import { index as productsIndex } from '@/routes/products';

defineOptions({
    layout: {
        fullBleed: true,
    },
});

type Props = {
    products?: PosProduct[];
};

const props = withDefaults(defineProps<Props>(), {
    products: () => [],
});

const { can } = useCan();

const cart = usePosCart();
const { itemCount, total, qtyOf, add } = cart;

const search = ref('');
const activeCategory = ref<string | null>(null);
const searchInput = useTemplateRef<{ $el: HTMLInputElement }>('searchInput');

const query = computed(() => search.value.trim().toLowerCase());
const categories = computed(() => [
    ...new Set(props.products.map((product) => product.category)),
]);
const filtered = computed(() =>
    props.products.filter(
        (product) =>
            (activeCategory.value === null ||
                product.category === activeCategory.value) &&
            (query.value === '' ||
                product.name.toLowerCase().includes(query.value) ||
                product.code.toLowerCase().includes(query.value)),
    ),
);
const sections = computed(() =>
    activeCategory.value === null && query.value === ''
        ? categories.value.map((category) => ({
              title: category,
              items: filtered.value.filter(
                  (product) => product.category === category,
              ),
          }))
        : [{ title: null, items: filtered.value }],
);

function productLabel(product: PosProduct) {
    const stock = {
        ok: '',
        low: ', stok menipis',
        out: ', stok habis',
    }[product.stock_status];

    return `Tambah ${product.name}, ${formatRupiah(product.price)}${stock}`;
}

function clearSearch() {
    search.value = '';
    searchInput.value?.$el.focus();
}

function onSearchKeydown(event: KeyboardEvent) {
    if (event.key === 'Escape') {
        event.preventDefault();

        if (search.value) {
            search.value = '';
        } else {
            (event.target as HTMLInputElement).blur();
        }
    } else if (
        event.key === 'Enter' &&
        query.value !== '' &&
        filtered.value.length === 1
    ) {
        event.preventDefault();
        add(filtered.value[0]);
        search.value = '';
    }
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
    <div class="flex min-h-0 flex-1">
        <h1 class="sr-only">Kasir</h1>
        <div class="flex min-w-0 flex-1 flex-col">
            <div
                class="shrink-0 space-y-2 border-b bg-background px-4 pt-3 pb-2"
            >
                <div class="relative w-full lg:max-w-[512px]">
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
                        class="h-11 pr-10 pl-9 md:h-11"
                        @keydown="onSearchKeydown"
                    />
                    <kbd
                        v-if="!search"
                        class="pointer-events-none absolute top-1/2 right-3 hidden -translate-y-1/2 rounded-sm border bg-muted px-1.5 font-sans text-xs text-muted-foreground lg:block"
                    >
                        /
                    </kbd>
                </div>

                <div
                    v-if="categories.length"
                    class="-mx-1 flex [scrollbar-width:none] gap-2 overflow-x-auto p-1"
                >
                    <button
                        v-for="category in [null, ...categories]"
                        :key="category ?? ''"
                        type="button"
                        :aria-pressed="activeCategory === category"
                        class="h-11 shrink-0 rounded-full border px-4 text-sm font-medium outline-none focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50"
                        :class="
                            activeCategory === category
                                ? 'border-primary bg-primary text-primary-foreground'
                                : 'bg-card hover:bg-accent hover:text-accent-foreground'
                        "
                        @click="activeCategory = category"
                    >
                        {{ category ?? 'Semua' }}
                    </button>
                </div>
            </div>

            <div class="flex-1 overflow-y-auto p-4 pb-24 md:pb-4">
                <Empty v-if="products.length === 0" class="h-full">
                    <EmptyHeader>
                        <EmptyMedia variant="icon">
                            <Coffee />
                        </EmptyMedia>
                        <EmptyTitle class="text-base">
                            Belum ada produk aktif
                        </EmptyTitle>
                        <EmptyDescription>
                            Tambahkan produk dan resep agar bisa dijual di
                            kasir.
                        </EmptyDescription>
                    </EmptyHeader>
                    <EmptyContent v-if="can('products.create')">
                        <Button class="h-11 md:h-11" as-child>
                            <Link :href="productsIndex()">Kelola produk</Link>
                        </Button>
                    </EmptyContent>
                </Empty>

                <Empty v-else-if="filtered.length === 0" class="h-full">
                    <EmptyHeader>
                        <EmptyMedia variant="icon">
                            <Search />
                        </EmptyMedia>
                        <EmptyTitle class="text-base">
                            Tidak ada produk untuk "{{ search.trim() }}"
                        </EmptyTitle>
                    </EmptyHeader>
                    <EmptyContent>
                        <Button
                            variant="outline"
                            class="h-11 md:h-11"
                            @click="clearSearch"
                        >
                            Hapus pencarian
                        </Button>
                    </EmptyContent>
                </Empty>

                <template v-else>
                    <p
                        v-if="query"
                        class="mb-3 text-sm text-muted-foreground"
                        aria-live="polite"
                    >
                        {{ filtered.length }} produk ditemukan
                    </p>
                    <section
                        v-for="section in sections"
                        :key="section.title ?? 'hasil'"
                        class="mt-6 first:mt-0"
                    >
                        <h2
                            v-if="section.title"
                            class="mb-3 text-base font-semibold"
                        >
                            {{ section.title }}
                        </h2>
                        <div
                            class="grid grid-cols-[repeat(auto-fill,minmax(9.5rem,1fr))] gap-3"
                        >
                            <button
                                v-for="product in section.items"
                                :key="product.id"
                                type="button"
                                class="relative flex flex-col gap-2 rounded-md border bg-card p-2 text-left transition-transform duration-100 outline-none hover:border-primary focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50 active:scale-[0.98] motion-reduce:transition-none"
                                :aria-label="productLabel(product)"
                                @click="add(product)"
                            >
                                <span
                                    class="relative grid aspect-square place-items-center overflow-hidden rounded-sm bg-muted"
                                >
                                    <img
                                        v-if="product.image_url"
                                        :src="product.image_url"
                                        alt=""
                                        loading="lazy"
                                        class="size-full object-cover"
                                    />
                                    <Coffee
                                        v-else
                                        class="size-8 text-muted-foreground"
                                    />
                                    <span
                                        v-if="product.stock_status === 'low'"
                                        class="absolute bottom-1 left-1 rounded-full bg-warning px-2 py-0.5 text-xs font-medium text-warning-foreground"
                                    >
                                        Stok menipis
                                    </span>
                                    <span
                                        v-else-if="
                                            product.stock_status === 'out'
                                        "
                                        class="absolute bottom-1 left-1 rounded-full bg-destructive px-2 py-0.5 text-xs font-medium text-destructive-foreground"
                                    >
                                        Stok habis
                                    </span>
                                </span>
                                <span
                                    class="line-clamp-2 min-h-10 text-sm font-medium"
                                >
                                    {{ product.name }}
                                </span>
                                <span
                                    class="truncate text-sm text-muted-foreground"
                                >
                                    {{ product.code }}
                                </span>
                                <span
                                    class="text-base font-semibold tabular-nums"
                                >
                                    {{ formatRupiah(product.price) }}
                                </span>
                                <span
                                    v-if="qtyOf(product.id)"
                                    class="absolute top-1 right-1 grid h-6 min-w-6 place-items-center rounded-full bg-primary px-1.5 text-xs font-semibold text-primary-foreground tabular-nums"
                                >
                                    {{ qtyOf(product.id) }}
                                </span>
                            </button>
                        </div>
                    </section>
                </template>
            </div>
        </div>

        <aside
            class="hidden shrink-0 flex-col border-l bg-card md:flex md:w-[340px] lg:w-[400px]"
            aria-label="Keranjang"
        >
            <CartPanel :cart="cart" />
        </aside>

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
                    <Button class="h-11">Lihat keranjang</Button>
                </SheetTrigger>
                <SheetContent
                    side="bottom"
                    class="h-[90dvh] gap-0 bg-card p-0 [&>button:last-child]:hidden"
                >
                    <SheetTitle class="sr-only">Keranjang</SheetTitle>
                    <SheetDescription class="sr-only">
                        Ringkasan pesanan dan pembayaran.
                    </SheetDescription>
                    <CartPanel :cart="cart">
                        <template #close>
                            <SheetClose as-child>
                                <Button
                                    variant="ghost"
                                    size="icon"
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
