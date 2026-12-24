<script setup lang="ts">
import { Head } from '@inertiajs/vue3';

defineOptions({
    layout: {
        breadcrumbs: [{ title: 'Inventaris', href: '/inventory' }],
    },
});
</script>

<template>
    <Head title="Inventaris" />
    <div class="p-4">
        <h1 class="text-[22px] leading-[30px] font-semibold">Inventaris</h1>
        <p class="mt-2 text-sm text-muted-foreground">
            Layar inventaris dikerjakan pada tugas berikutnya.
        </p>
    </div>
</template>
