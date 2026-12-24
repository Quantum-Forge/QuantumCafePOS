import { userCan } from '@/lib/permission';

export function useCan() {
    return { can: userCan };
}
