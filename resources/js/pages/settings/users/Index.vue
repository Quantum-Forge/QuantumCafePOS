<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import DataTable, { type DataTableColumn } from '@/components/DataTable.vue';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';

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

const columns: DataTableColumn<ManagedUser>[] = [
    {
        id: 'name',
        header: 'Nama',
        accessorKey: 'name',
        cellClass: 'font-medium',
    },
    { id: 'email', header: 'Email', accessorKey: 'email' },
    { id: 'role', header: 'Role', accessorKey: 'role' },
    {
        id: 'is_active',
        header: 'Status',
        accessorFn: (user) => (user.is_active ? 'Aktif' : 'Nonaktif'),
    },
    {
        id: 'actions',
        header: 'Aksi',
        sortable: false,
        searchable: false,
        headerClass: 'text-right',
        cellClass: 'text-right',
    },
];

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
            <Button v-permission="'user-management.create'" as-child>
                <Link href="/settings/users/create">Tambah pengguna</Link>
            </Button>
        </div>

        <DataTable
            :data="users"
            :columns="columns"
            search-placeholder="Cari nama, email, atau role"
            empty-text="Belum ada pengguna. Tambah kasir atau staf untuk mulai memakai sistem."
            no-results-text="Tidak ada pengguna yang cocok."
            row-label="pengguna"
        >
            <template #cell-role="{ row }: { row: ManagedUser }">
                <Badge variant="secondary">{{ row.role }}</Badge>
            </template>
            <template #cell-is_active="{ row }: { row: ManagedUser }">
                <Badge :variant="row.is_active ? 'secondary' : 'outline'">
                    {{ row.is_active ? 'Aktif' : 'Nonaktif' }}
                </Badge>
            </template>
            <template #cell-actions="{ row }: { row: ManagedUser }">
                <Button
                    v-permission="'user-management.edit'"
                    variant="outline"
                    size="sm"
                    as-child
                >
                    <Link :href="`/settings/users/${row.id}/edit`">Ubah</Link>
                </Button>
            </template>
        </DataTable>
    </div>
</template>
