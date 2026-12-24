<script setup lang="ts">
import { Head } from '@inertiajs/vue3';

defineOptions({
    layout: {
        breadcrumbs: [{ title: 'Ubah produk', href: '/products/edit' }],
    },
});
</script>

<template>
    <Head title="Ubah produk" />
    <div class="p-4">
        <h1 class="text-[22px] leading-[30px] font-semibold">Ubah produk</h1>
        <p class="mt-2 text-sm text-muted-foreground">
            Form ubah produk dikerjakan pada tugas berikutnya.
        </p>
    </div>
</template>
