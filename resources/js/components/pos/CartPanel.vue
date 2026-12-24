<script setup lang="ts">
import {
    Banknote,
    Landmark,
    Minus,
    Plus,
    QrCode,
    ShoppingCart,
    Trash2,
} from '@lucide/vue';
import { computed, useId } from 'vue';
import {
    AlertDialog,
    AlertDialogAction,
    AlertDialogCancel,
    AlertDialogContent,
    AlertDialogDescription,
    AlertDialogFooter,
    AlertDialogHeader,
    AlertDialogTitle,
    AlertDialogTrigger,
} from '@/components/ui/alert-dialog';
import { Button, buttonVariants } from '@/components/ui/button';
import {
    Empty,
    EmptyDescription,
    EmptyHeader,
    EmptyMedia,
    EmptyTitle,
} from '@/components/ui/empty';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Separator } from '@/components/ui/separator';
import { ToggleGroup, ToggleGroupItem } from '@/components/ui/toggle-group';
import type { PaymentMethod, PosCart } from '@/composables/usePosCart';
import { formatRupiah } from '@/lib/utils';

const props = defineProps<{
    cart: PosCart;
}>();

const {
    lines,
    paymentMethod,
    discountInput,
    cashInput,
    itemCount,
    subtotal,
    discount,
    total,
    change,
    cashShort,
    canSubmit,
    add,
    decrement,
    remove,
    clear,
} = props.cart;

const paymentMethods = [
    { value: 'cash', label: 'Tunai', icon: Banknote },
    { value: 'qris', label: 'QRIS', icon: QrCode },
    { value: 'transfer', label: 'Transfer Bank', icon: Landmark },
] as const;

const discountId = useId();
const cashId = useId();
const cashErrorId = useId();

const cashError = computed(() => cashInput.value !== '' && cashShort.value);

const quickCash = computed(() => {
    const amount = total.value;

    if (amount <= 0) {
        return [];
    }

    return [
        ...new Set([
            amount,
            Math.ceil(amount / 50_000) * 50_000,
            Math.ceil(amount / 100_000) * 100_000,
        ]),
    ];
});

function digitsOnly(event: InputEvent) {
    if (event.data && /\D/.test(event.data)) {
        event.preventDefault();
    }
}

function normalizeDiscount() {
    discountInput.value = discount.value ? String(discount.value) : '';
}

function selectPayment(value: unknown) {
    if (value) {
        paymentMethod.value = value as PaymentMethod;
    }
}

function setCash(amount: number) {
    cashInput.value = String(amount);
}
</script>

<template>
    <div class="flex min-h-0 flex-1 flex-col overflow-y-auto">
        <div class="flex h-14 shrink-0 items-center gap-2 border-b px-4">
            <h2 class="text-base font-semibold">Pesanan baru</h2>
            <span class="text-sm text-muted-foreground tabular-nums">
                {{ itemCount }} item
            </span>
            <AlertDialog>
                <AlertDialogTrigger as-child>
                    <Button
                        variant="ghost"
                        class="ml-auto h-11 md:h-11"
                        :disabled="lines.length === 0"
                    >
                        Kosongkan
                    </Button>
                </AlertDialogTrigger>
                <AlertDialogContent>
                    <AlertDialogHeader>
                        <AlertDialogTitle
                            >Kosongkan keranjang?</AlertDialogTitle
                        >
                        <AlertDialogDescription>
                            Semua item, diskon, dan uang diterima pada pesanan
                            ini akan dihapus.
                        </AlertDialogDescription>
                    </AlertDialogHeader>
                    <AlertDialogFooter>
                        <AlertDialogCancel>Batal</AlertDialogCancel>
                        <AlertDialogAction
                            :class="buttonVariants({ variant: 'destructive' })"
                            @click="clear"
                        >
                            Kosongkan
                        </AlertDialogAction>
                    </AlertDialogFooter>
                </AlertDialogContent>
            </AlertDialog>
            <slot name="close" />
        </div>

        <Empty v-if="lines.length === 0" class="min-h-32 p-6 md:p-6">
            <EmptyHeader>
                <EmptyMedia variant="icon">
                    <ShoppingCart />
                </EmptyMedia>
                <EmptyTitle class="text-base">Keranjang kosong</EmptyTitle>
                <EmptyDescription>
                    Pilih produk untuk mulai transaksi.
                </EmptyDescription>
            </EmptyHeader>
        </Empty>

        <ul v-else class="min-h-32 flex-1 overflow-y-auto px-4">
            <li
                v-for="line in lines"
                :key="line.product.id"
                class="border-b py-3 last:border-b-0"
            >
                <div class="flex items-start justify-between gap-3">
                    <p class="text-sm font-medium">{{ line.product.name }}</p>
                    <p class="text-sm font-semibold tabular-nums">
                        {{ formatRupiah(line.qty * line.product.price) }}
                    </p>
                </div>
                <p class="text-sm text-muted-foreground tabular-nums">
                    @ {{ formatRupiah(line.product.price) }}
                </p>
                <div class="mt-2 flex items-center gap-2">
                    <Button
                        variant="outline"
                        size="icon"
                        class="md:size-11"
                        :aria-label="`Kurangi jumlah ${line.product.name}`"
                        :disabled="line.qty <= 1"
                        @click="decrement(line.product.id)"
                    >
                        <Minus />
                    </Button>
                    <span
                        class="w-10 text-center text-base font-medium tabular-nums"
                        aria-live="polite"
                    >
                        {{ line.qty }}
                    </span>
                    <Button
                        variant="outline"
                        size="icon"
                        class="md:size-11"
                        :aria-label="`Tambah jumlah ${line.product.name}`"
                        @click="add(line.product)"
                    >
                        <Plus />
                    </Button>
                    <Button
                        variant="ghost"
                        size="icon"
                        class="ml-auto md:size-11"
                        :aria-label="`Hapus ${line.product.name}`"
                        @click="remove(line.product.id)"
                    >
                        <Trash2 />
                    </Button>
                </div>
            </li>
        </ul>

        <div class="mt-auto shrink-0 space-y-3 border-t p-4">
            <div class="flex items-center justify-between gap-3">
                <Label :for="discountId">Diskon transaksi</Label>
                <div class="relative w-40">
                    <span
                        class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-sm text-muted-foreground"
                    >
                        Rp
                    </span>
                    <Input
                        :id="discountId"
                        v-model="discountInput"
                        inputmode="numeric"
                        autocomplete="off"
                        placeholder="0"
                        class="h-11 pl-9 text-right tabular-nums md:h-11"
                        :disabled="lines.length === 0"
                        @beforeinput="digitsOnly"
                        @blur="normalizeDiscount"
                    />
                </div>
            </div>

            <dl
                class="grid grid-cols-[1fr_auto] gap-x-4 gap-y-1 text-sm tabular-nums"
            >
                <dt class="text-muted-foreground">Subtotal</dt>
                <dd class="text-right">{{ formatRupiah(subtotal) }}</dd>
                <dt class="text-muted-foreground">Diskon transaksi</dt>
                <dd class="text-right">&minus;{{ formatRupiah(discount) }}</dd>
            </dl>
            <Separator />
            <dl class="grid grid-cols-[1fr_auto] items-baseline gap-x-4">
                <dt class="text-sm font-medium">Total bayar</dt>
                <dd
                    class="text-right text-[28px] leading-9 font-bold tabular-nums"
                >
                    {{ formatRupiah(total) }}
                </dd>
            </dl>

            <ToggleGroup
                type="single"
                variant="outline"
                :spacing="2"
                :model-value="paymentMethod"
                class="w-full"
                aria-label="Metode pembayaran"
                @update:model-value="selectPayment"
            >
                <ToggleGroupItem
                    v-for="method in paymentMethods"
                    :key="method.value"
                    :value="method.value"
                    class="h-11 flex-auto px-2 data-[state=on]:border-primary data-[state=on]:bg-primary data-[state=on]:text-primary-foreground md:max-lg:[&_svg]:hidden"
                >
                    <component :is="method.icon" />
                    {{ method.label }}
                </ToggleGroupItem>
            </ToggleGroup>

            <div v-if="paymentMethod === 'cash'" class="space-y-2">
                <Label :for="cashId">Uang diterima</Label>
                <div class="relative">
                    <span
                        class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-sm text-muted-foreground"
                    >
                        Rp
                    </span>
                    <Input
                        :id="cashId"
                        v-model="cashInput"
                        inputmode="numeric"
                        autocomplete="off"
                        placeholder="0"
                        class="h-11 pl-9 text-right tabular-nums md:h-11"
                        :disabled="lines.length === 0"
                        :aria-invalid="cashError || undefined"
                        :aria-describedby="cashError ? cashErrorId : undefined"
                        @beforeinput="digitsOnly"
                    />
                </div>
                <p
                    v-if="cashError"
                    :id="cashErrorId"
                    class="text-sm text-destructive"
                >
                    Uang diterima kurang dari total bayar.
                </p>
                <div v-if="quickCash.length" class="flex flex-wrap gap-2">
                    <Button
                        v-for="(amount, index) in quickCash"
                        :key="amount"
                        variant="outline"
                        class="h-11 tabular-nums md:h-11"
                        @click="setCash(amount)"
                    >
                        {{ index === 0 ? 'Uang pas' : formatRupiah(amount) }}
                    </Button>
                </div>
                <dl
                    class="grid grid-cols-[1fr_auto] gap-x-4 text-sm tabular-nums"
                >
                    <dt class="text-muted-foreground">Kembalian</dt>
                    <dd class="text-right font-semibold">
                        {{ formatRupiah(change) }}
                    </dd>
                </dl>
            </div>

            <div
                v-if="$slots.alert"
                role="alert"
                class="text-sm text-destructive"
            >
                <slot name="alert" />
            </div>

            <!-- ponytail: T1.6 adds the POST to the transaction endpoint here (useForm + Spinner, errors into #alert); no handler until that backend exists. -->
            <Button
                type="button"
                class="h-12 w-full justify-between text-base md:h-12"
                :disabled="!canSubmit"
            >
                <span>Selesaikan transaksi</span>
                <span class="tabular-nums">{{ formatRupiah(total) }}</span>
            </Button>
        </div>
    </div>
</template>
