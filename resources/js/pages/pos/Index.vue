<script setup lang="ts">
import { Head } from '@inertiajs/vue3';

defineOptions({
    layout: {
        breadcrumbs: [{ title: 'POS', href: '/pos' }],
    },
});
</script>

<template>
    <Head title="POS" />
    <div class="p-4">
        <h1 class="text-[22px] leading-[30px] font-semibold">POS</h1>
        <p class="mt-2 text-sm text-muted-foreground">
            Layar kasir dikerjakan pada tugas berikutnya.
        </p>
    </div>
</template>
