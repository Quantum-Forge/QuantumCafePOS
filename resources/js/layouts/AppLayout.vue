<script setup lang="ts">
import AppHeader from '@/components/AppHeader.vue';
import Breadcrumbs from '@/components/Breadcrumbs.vue';
import { Toaster } from '@/components/ui/sonner';
import type { BreadcrumbItem } from '@/types';

const { breadcrumbs = [], fullBleed = false } = defineProps<{
    breadcrumbs?: BreadcrumbItem[];
    fullBleed?: boolean;
}>();
</script>

<template>
    <div
        class="flex flex-col overflow-x-clip bg-background text-foreground"
        :class="fullBleed ? 'h-dvh overflow-hidden' : 'min-h-dvh'"
    >
        <AppHeader />
        <main
            :class="
                fullBleed
                    ? 'flex min-h-0 flex-1'
                    : 'mx-auto w-full max-w-[1200px] flex-1 px-4 py-6'
            "
        >
            <div v-if="!fullBleed && breadcrumbs.length > 1" class="mb-4">
                <Breadcrumbs :breadcrumbs="breadcrumbs" />
            </div>
            <slot />
        </main>
        <Toaster />
    </div>
</template>
