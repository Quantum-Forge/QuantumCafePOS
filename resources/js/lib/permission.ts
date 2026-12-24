import { usePage } from '@inertiajs/vue3';

export const SUPER_ADMIN_ROLE = 'Super Admin';

export function userCan(permission: string | string[]): boolean {
    const auth = usePage().props.auth;

    if (!auth) {
        return false;
    }

    if (auth.role === SUPER_ADMIN_ROLE) {
        return true;
    }

    const granted = auth.permissions ?? [];
    const needed = Array.isArray(permission) ? permission : [permission];

    return needed.some((name) => granted.includes(name));
}
