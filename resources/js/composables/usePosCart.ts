import { computed, ref } from 'vue';

export type PosProduct = {
    id: number;
    name: string;
    code: string;
    category: string;
    price: number;
    image_url: string | null;
    stock_status: 'ok' | 'low' | 'out';
};

export type PaymentMethod = 'cash' | 'qris' | 'transfer';

export type CartLine = {
    product: PosProduct;
    qty: number;
};

const toAmount = (value: string) => Number(value.replace(/\D/g, '')) || 0;

export function usePosCart() {
    const lines = ref<CartLine[]>([]);
    const paymentMethod = ref<PaymentMethod>('cash');
    const discountInput = ref('');
    const cashInput = ref('');

    const itemCount = computed(() =>
        lines.value.reduce((sum, line) => sum + line.qty, 0),
    );
    const subtotal = computed(() =>
        lines.value.reduce(
            (sum, line) => sum + line.qty * line.product.price,
            0,
        ),
    );
    const discount = computed(() =>
        Math.min(toAmount(discountInput.value), subtotal.value),
    );
    const total = computed(() => subtotal.value - discount.value);
    const cashReceived = computed(() => toAmount(cashInput.value));
    const change = computed(() =>
        Math.max(cashReceived.value - total.value, 0),
    );
    const cashShort = computed(
        () =>
            paymentMethod.value === 'cash' && cashReceived.value < total.value,
    );
    const canSubmit = computed(
        () => lines.value.length > 0 && !cashShort.value,
    );

    function find(productId: number) {
        return lines.value.find((line) => line.product.id === productId);
    }

    function qtyOf(productId: number) {
        return find(productId)?.qty ?? 0;
    }

    function add(product: PosProduct) {
        const line = find(product.id);

        if (line) {
            line.qty++;
        } else {
            lines.value.push({ product, qty: 1 });
        }
    }

    function decrement(productId: number) {
        const line = find(productId);

        if (line && line.qty > 1) {
            line.qty--;
        }
    }

    function remove(productId: number) {
        lines.value = lines.value.filter(
            (line) => line.product.id !== productId,
        );
    }

    function clear() {
        lines.value = [];
        paymentMethod.value = 'cash';
        discountInput.value = '';
        cashInput.value = '';
    }

    return {
        lines,
        paymentMethod,
        discountInput,
        cashInput,
        itemCount,
        subtotal,
        discount,
        total,
        cashReceived,
        change,
        cashShort,
        canSubmit,
        qtyOf,
        add,
        decrement,
        remove,
        clear,
    };
}

export type PosCart = ReturnType<typeof usePosCart>;
