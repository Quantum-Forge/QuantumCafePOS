<script setup lang="ts">
import {
    ArrowRight,
    Banknote,
    Landmark,
    Minus,
    Percent,
    Plus,
    QrCode,
    Trash2,
    X,
} from '@lucide/vue';
import { ref, useId } from 'vue';
import {
    AlertDialog,
    AlertDialogAction,
    AlertDialogCancel,
    AlertDialogContent,
    AlertDialogDescription,
    AlertDialogFooter,
    AlertDialogHeader,
    AlertDialogTitle,
} from '@/components/ui/alert-dialog';
import { Button, buttonVariants } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Separator } from '@/components/ui/separator';
import { ToggleGroup, ToggleGroupItem } from '@/components/ui/toggle-group';
import { formatRupiah } from '@/lib/utils';

// ponytail: static mockup — wire to props.products + usePosCart (see git history) when layout is approved.
const lines = [
    { id: 1, name: 'Kopi Gula Aren', price: 15_000, qty: 2 },
    { id: 11, name: 'Matcha Latte', price: 25_000, qty: 1 },
    { id: 7, name: 'Teh Tarik', price: 18_000, qty: 1 },
];
const lastAddedId = 1;
const itemCount = 4;
const subtotal = 73_000;
const discount = 5_000;
const total = 68_000;
const change = 32_000;
const quickCash = ['Uang pas', formatRupiah(100_000), formatRupiah(150_000)];

const paymentMethods = [
    { value: 'cash', label: 'Tunai', icon: Banknote },
    { value: 'qris', label: 'QRIS', icon: QrCode },
    { value: 'transfer', label: 'Transfer Bank', icon: Landmark },
] as const;

const cashId = useId();
const clearOpen = ref(false);
let clearOpener: HTMLElement | null = null;

function openClear(event: MouseEvent) {
    clearOpener = event.currentTarget as HTMLElement;
    clearOpen.value = true;
}

function restoreFocus(event: Event) {
    event.preventDefault();
    clearOpener?.focus();
}
</script>

<template>
    <div class="flex min-h-0 flex-1 flex-col overflow-y-auto">
        <div class="flex shrink-0 items-center gap-2 border-b p-4">
            <div class="flex flex-col">
                <span class="text-sm text-muted-foreground">Pesanan</span>
                <span class="text-base font-semibold tabular-nums">
                    #TRX-0042
                </span>
            </div>
            <span
                class="ml-auto inline-flex h-7 items-center rounded-md border bg-muted px-2 text-sm tabular-nums"
            >
                {{ itemCount }} item
            </span>
            <Button
                type="button"
                variant="ghost"
                class="h-11 cursor-pointer px-3 md:h-11"
            >
                <Percent />
                Diskon
            </Button>
            <Button
                type="button"
                variant="ghost"
                size="icon"
                class="cursor-pointer md:size-11"
                aria-label="Kosongkan keranjang"
                @click="openClear"
            >
                <Trash2 />
            </Button>
            <slot name="close" />
        </div>

        <ul class="min-h-32 flex-1 overflow-y-auto p-2">
            <li
                v-for="line in lines"
                :key="line.id"
                class="mb-1 rounded-md border p-3 transition-colors motion-reduce:transition-none"
                :class="
                    line.id === lastAddedId
                        ? 'border-primary/40 bg-primary/10'
                        : 'border-transparent hover:bg-muted/50'
                "
            >
                <div class="flex items-start justify-between gap-3">
                    <p class="text-sm font-medium">{{ line.name }}</p>
                    <p class="text-sm font-semibold tabular-nums">
                        {{ formatRupiah(line.qty * line.price) }}
                    </p>
                </div>
                <div class="mt-2 flex items-center gap-2">
                    <Button
                        type="button"
                        variant="outline"
                        size="icon"
                        class="cursor-pointer md:size-11"
                        :aria-label="`Kurangi jumlah ${line.name}`"
                        :disabled="line.qty <= 1"
                    >
                        <Minus />
                    </Button>
                    <span
                        class="w-10 text-center text-base font-semibold tabular-nums"
                        aria-live="polite"
                    >
                        {{ line.qty }}
                    </span>
                    <Button
                        type="button"
                        variant="outline"
                        size="icon"
                        class="cursor-pointer md:size-11"
                        :aria-label="`Tambah jumlah ${line.name}`"
                    >
                        <Plus />
                    </Button>
                    <span class="text-sm text-muted-foreground tabular-nums">
                        @ {{ formatRupiah(line.price) }}
                    </span>
                    <Button
                        type="button"
                        variant="ghost"
                        size="icon"
                        class="ml-auto cursor-pointer md:size-11"
                        :aria-label="`Hapus ${line.name}`"
                    >
                        <X />
                    </Button>
                </div>
            </li>
        </ul>

        <div class="mt-auto shrink-0 space-y-3 border-t bg-muted/40 p-4">
            <dl
                class="grid grid-cols-[1fr_auto] gap-x-4 gap-y-1 text-sm tabular-nums"
            >
                <dt class="text-muted-foreground">
                    Subtotal ({{ itemCount }} item)
                </dt>
                <dd class="text-right">{{ formatRupiah(subtotal) }}</dd>
                <dt class="text-muted-foreground">Diskon</dt>
                <dd class="text-right">&minus;{{ formatRupiah(discount) }}</dd>
            </dl>
            <Separator />
            <dl class="grid grid-cols-[1fr_auto] items-baseline gap-x-4">
                <dt class="text-sm font-medium">Total bayar</dt>
                <dd
                    class="text-right text-[28px] leading-9 font-bold tabular-nums"
                    aria-live="polite"
                >
                    {{ formatRupiah(total) }}
                </dd>
            </dl>

            <ToggleGroup
                type="single"
                variant="outline"
                :spacing="2"
                model-value="cash"
                class="w-full"
                aria-label="Metode pembayaran"
            >
                <ToggleGroupItem
                    v-for="method in paymentMethods"
                    :key="method.value"
                    :value="method.value"
                    class="h-11 flex-auto cursor-pointer px-2 data-[state=on]:border-primary data-[state=on]:bg-primary data-[state=on]:text-primary-foreground md:max-lg:[&_svg]:hidden"
                >
                    <component :is="method.icon" />
                    {{ method.label }}
                </ToggleGroupItem>
            </ToggleGroup>

            <div class="space-y-2">
                <Label :for="cashId">Uang diterima</Label>
                <div class="relative">
                    <span
                        class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-sm text-muted-foreground"
                    >
                        Rp
                    </span>
                    <Input
                        :id="cashId"
                        model-value="100000"
                        readonly
                        inputmode="numeric"
                        autocomplete="off"
                        class="h-11 bg-card pl-9 text-right tabular-nums md:h-11"
                    />
                </div>
                <div class="grid grid-cols-3 gap-2">
                    <Button
                        v-for="label in quickCash"
                        :key="label"
                        type="button"
                        variant="outline"
                        class="h-11 cursor-pointer px-2 tabular-nums md:h-11"
                    >
                        {{ label }}
                    </Button>
                </div>
                <dl
                    class="grid grid-cols-[1fr_auto] items-baseline gap-x-4 tabular-nums"
                >
                    <dt class="text-sm text-muted-foreground">Kembalian</dt>
                    <dd
                        class="text-right text-lg font-semibold"
                        aria-live="polite"
                    >
                        {{ formatRupiah(change) }}
                    </dd>
                </dl>
            </div>

            <Button
                type="button"
                class="h-12 w-full cursor-pointer justify-between text-base md:h-12"
            >
                <span>Bayar</span>
                <span class="flex items-center gap-2 tabular-nums">
                    {{ formatRupiah(total) }}
                    <ArrowRight />
                </span>
            </Button>
        </div>

        <AlertDialog v-model:open="clearOpen">
            <AlertDialogContent @close-auto-focus="restoreFocus">
                <AlertDialogHeader>
                    <AlertDialogTitle>Kosongkan keranjang?</AlertDialogTitle>
                    <AlertDialogDescription>
                        Semua item, diskon, dan uang diterima pada pesanan ini
                        akan dihapus.
                    </AlertDialogDescription>
                </AlertDialogHeader>
                <AlertDialogFooter>
                    <AlertDialogCancel class="cursor-pointer">
                        Batal
                    </AlertDialogCancel>
                    <AlertDialogAction
                        class="cursor-pointer"
                        :class="buttonVariants({ variant: 'destructive' })"
                    >
                        Kosongkan
                    </AlertDialogAction>
                </AlertDialogFooter>
            </AlertDialogContent>
        </AlertDialog>
    </div>
</template>
