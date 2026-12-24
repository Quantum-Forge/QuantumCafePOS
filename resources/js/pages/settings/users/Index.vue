<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { Button } from '@/components/ui/button';
import { Badge } from '@/components/ui/badge';
import {
    Table,
    TableBody,
    TableCell,
    TableEmpty,
    TableHead,
    TableHeader,
    TableRow,
} from '@/components/ui/table';
import { useCan } from '@/composables/useCan';

type ManagedUser = {
    id: number;
    name: string;
    email: string;
    role: string;
    is_active: boolean;
};

defineProps<{
    users: ManagedUser[];
}>();

const { can } = useCan();

defineOptions({
    layout: {
        breadcrumbs: [{ title: 'Pengguna', href: '/settings/users' }],
    },
});
</script>

<template>
    <Head title="Pengguna" />

    <div class="flex flex-col gap-6">
        <div
            class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between"
        >
            <div class="space-y-1">
                <h1
                    class="text-[22px] leading-[30px] font-semibold tracking-tight"
                >
                    Pengguna
                </h1>
                <p class="text-sm leading-5 text-muted-foreground">
                    Akun dibuat di sini. Registrasi publik dinonaktifkan.
                </p>
            </div>
            <Button v-if="can('user-management.create')" as-child>
                <Link href="/settings/users/create">Tambah pengguna</Link>
            </Button>
        </div>

        <div class="overflow-hidden rounded-md border border-border bg-card">
            <Table>
                <TableHeader>
                    <TableRow class="hover:bg-transparent">
                        <TableHead>Nama</TableHead>
                        <TableHead>Email</TableHead>
                        <TableHead>Role</TableHead>
                        <TableHead>Status</TableHead>
                        <TableHead class="text-right">Aksi</TableHead>
                    </TableRow>
                </TableHeader>
                <TableBody>
                    <TableEmpty v-if="users.length === 0" :colspan="5">
                        Belum ada pengguna. Tambah kasir atau staf untuk mulai
                        memakai sistem.
                    </TableEmpty>
                    <TableRow v-for="user in users" :key="user.id">
                        <TableCell class="font-medium">{{ user.name }}</TableCell>
                        <TableCell>{{ user.email }}</TableCell>
                        <TableCell>
                            <Badge variant="secondary">{{ user.role }}</Badge>
                        </TableCell>
                        <TableCell>
                            <Badge
                                :variant="user.is_active ? 'secondary' : 'outline'"
                            >
                                {{ user.is_active ? 'Aktif' : 'Nonaktif' }}
                            </Badge>
                        </TableCell>
                        <TableCell class="text-right">
                            <Button
                                v-if="can('user-management.edit')"
                                variant="outline"
                                size="sm"
                                as-child
                            >
                                <Link :href="`/settings/users/${user.id}/edit`">
                                    Ubah
                                </Link>
                            </Button>
                        </TableCell>
                    </TableRow>
                </TableBody>
            </Table>
        </div>
    </div>
</template>
