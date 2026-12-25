import { router } from '@inertiajs/vue3';
import { toast } from 'vue-sonner';
import type { FlashToast } from '@/types/ui';

export function initializeFlashToast(): void {
    router.on('flash', (event) => {
        const flash = (event as CustomEvent).detail?.flash;
        const data = flash?.toast as FlashToast | undefined;

        if (!data) {
            return;
        }

        toast[data.type](data.message);
    });

    // Every server-side validation/auth error surfaces as a snackbar.
    router.on('error', (event) => {
        const errors = (event as CustomEvent).detail?.errors as
            | Record<string, string>
            | undefined;

        for (const message of new Set(Object.values(errors ?? {}))) {
            toast.error(message, { id: message });
        }
    });
}
