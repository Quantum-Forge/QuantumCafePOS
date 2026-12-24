import { usePage } from '@inertiajs/vue3';

export function useCan() {
    const page = usePage();

    function can(permission: string | string[]): boolean {
        if (page.props.auth.role === 'Pemilik') {
            return true;
        }

        const granted = page.props.auth.permissions ?? [];
        const needed = Array.isArray(permission) ? permission : [permission];

        return needed.some((name) => granted.includes(name));
    }

    return { can };
}
