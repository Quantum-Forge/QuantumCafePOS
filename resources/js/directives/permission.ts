import type { Directive, DirectiveBinding } from 'vue';
import { userCan } from '@/lib/permission';

type PermissionValue = string | string[];

function apply(
    el: HTMLElement,
    binding: DirectiveBinding<PermissionValue>,
): void {
    const allowed = userCan(binding.value);

    if (binding.modifiers.disable) {
        const control = el as HTMLButtonElement;
        control.disabled = !allowed;
        el.classList.toggle('pointer-events-none', !allowed);
        el.classList.toggle('opacity-50', !allowed);
        el.setAttribute('aria-disabled', allowed ? 'false' : 'true');
        return;
    }

    el.style.display = allowed ? '' : 'none';
    el.toggleAttribute('hidden', !allowed);
    el.setAttribute('aria-hidden', allowed ? 'false' : 'true');
}

export const permissionDirective: Directive<HTMLElement, PermissionValue> = {
    mounted: apply,
    updated: apply,
};
