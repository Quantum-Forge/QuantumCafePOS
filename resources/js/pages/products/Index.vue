<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { Button } from '@/components/ui/button';

defineOptions({
    layout: {
        breadcrumbs: [{ title: 'Produk dan Resep', href: '/products' }],
    },
});
</script>

<template>
    <Head title="Produk dan Resep" />
    <div class="flex flex-col gap-4 p-4">
        <div class="flex items-start justify-between gap-4">
            <div>
                <h1 class="text-[22px] leading-[30px] font-semibold">
                    Produk dan Resep
                </h1>
                <p class="mt-2 text-sm text-muted-foreground">
                    Master produk dikerjakan pada tugas berikutnya.
                </p>
            </div>
            <div class="flex gap-2">
                <Button v-permission="'products.create'" as-child>
                    <Link href="/products/create">Tambah produk</Link>
                </Button>
                <Button
                    v-permission="'products.edit'"
                    variant="outline"
                    as-child
                >
                    <Link href="/products/edit">Ubah produk</Link>
                </Button>
            </div>
        </div>
    </div>
</template>
