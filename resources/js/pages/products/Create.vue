<script setup lang="ts">
import { Head } from '@inertiajs/vue3';

defineOptions({
    layout: {
        breadcrumbs: [{ title: 'Tambah produk', href: '/products/create' }],
    },
});
</script>

<template>
    <Head title="Tambah produk" />
    <div class="p-4">
        <h1 class="text-[22px] leading-[30px] font-semibold">Tambah produk</h1>
        <p class="mt-2 text-sm text-muted-foreground">
            Form produk dikerjakan pada tugas berikutnya.
        </p>
    </div>
</template>
