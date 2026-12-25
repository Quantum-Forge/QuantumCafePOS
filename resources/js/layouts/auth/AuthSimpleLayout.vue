<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import { ref } from 'vue';
import AppLogoIcon from '@/components/AppLogoIcon.vue';
import { Toaster } from '@/components/ui/sonner';
import { home } from '@/routes';

defineProps<{
    title?: string;
    description?: string;
}>();

const name = usePage().props.name as string;

const steps = [
    {
        title: 'Catat penjualan',
        headline: 'Catat setiap penjualan dengan cepat',
        text: 'Pilih produk, beri diskon, terima tunai, QRIS, atau transfer, lalu lihat struknya.',
    },
    {
        title: 'Kurangi stok',
        headline: 'Stok bahan berkurang otomatis',
        text: 'Satu cup terjual langsung memotong bahan sesuai resep, tanpa hitung manual.',
    },
    {
        title: 'Pantau laba',
        headline: 'Alokasi dan laba terlihat jelas',
        text: 'Marketing, biaya lainnya, dan fixed cost terbentuk di setiap penjualan.',
    },
];

const current = ref(0);
</script>

<template>
    <div
        class="flex min-h-svh items-center justify-center bg-secondary p-4 md:p-8"
    >
        <div
            class="grid w-full max-w-5xl gap-2 rounded-3xl bg-card p-2 shadow-sm lg:min-h-[640px] lg:grid-cols-2"
        >
            <aside
                class="auth-panel relative hidden flex-col justify-between overflow-hidden rounded-2xl p-8 text-white lg:flex"
            >
                <Link
                    :href="home()"
                    class="flex w-fit items-center gap-2 text-lg font-medium focus-visible:ring-[3px] focus-visible:ring-white/60 focus-visible:outline-none"
                >
                    <AppLogoIcon class="size-7 fill-current text-white" />
                    {{ name }}
                </Link>

                <div class="grid gap-6">
                    <div class="grid min-h-44 content-end gap-3" aria-live="polite">
                        <h2
                            class="text-4xl leading-tight font-medium text-balance"
                        >
                            {{ steps[current].headline }}
                        </h2>
                        <p class="max-w-sm text-base text-white/85">
                            {{ steps[current].text }}
                        </p>
                    </div>

                    <ol class="grid grid-cols-3 gap-3">
                        <li v-for="(step, i) in steps" :key="step.title" class="flex">
                            <button
                                type="button"
                                :aria-pressed="current === i"
                                :class="[
                                    'flex min-h-24 w-full cursor-pointer flex-col justify-between rounded-xl p-3 text-left text-sm transition-colors duration-150 focus-visible:ring-[3px] focus-visible:ring-white/70 focus-visible:outline-none motion-reduce:transition-none',
                                    current === i
                                        ? 'bg-white font-medium text-[var(--auth-deep)]'
                                        : 'bg-white/15 text-white/85 backdrop-blur-sm hover:bg-white/25',
                                ]"
                                @click="current = i"
                            >
                                <span
                                    :class="[
                                        'flex size-6 items-center justify-center rounded-full text-xs',
                                        current === i
                                            ? 'bg-[var(--auth-mid)] text-white'
                                            : 'border border-white/50',
                                    ]"
                                >
                                    {{ i + 1 }}
                                </span>
                                {{ step.title }}
                            </button>
                        </li>
                    </ol>
                </div>
            </aside>

            <main class="flex items-center justify-center px-4 py-10 sm:px-10">
                <div class="grid w-full max-w-sm gap-8">
                    <div class="grid justify-items-center gap-4 text-center">
                        <Link
                            :href="home()"
                            class="lg:hidden"
                            :aria-label="name"
                        >
                            <AppLogoIcon
                                class="size-9 fill-current text-foreground"
                            />
                        </Link>
                        <div class="grid gap-2">
                            <h1
                                class="text-3xl font-medium tracking-tight"
                                v-if="title"
                            >
                                {{ title }}
                            </h1>
                            <p
                                class="text-sm text-muted-foreground"
                                v-if="description"
                            >
                                {{ description }}
                            </p>
                        </div>
                    </div>
                    <div class="grid gap-5">
                        <slot />
                    </div>
                </div>
            </main>
        </div>
        <Toaster />
    </div>
</template>
