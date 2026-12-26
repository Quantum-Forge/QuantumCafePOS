<script setup lang="ts">
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import DataTable, { type DataTableColumn } from '@/components/DataTable.vue';
import InputError from '@/components/InputError.vue';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import {
    AlertDialog,
    AlertDialogCancel,
    AlertDialogContent,
    AlertDialogDescription,
    AlertDialogFooter,
    AlertDialogHeader,
    AlertDialogTitle,
} from '@/components/ui/alert-dialog';

type ManagedOutlet = {
    id: number;
    name: string;
    is_active: boolean;
    users_count: number;
};

defineProps<{
    outlets: ManagedOutlet[];
}>();

const columns: DataTableColumn<ManagedOutlet>[] = [
    {
        id: 'name',
        header: 'Nama',
        accessorKey: 'name',
        cellClass: 'font-medium',
    },
    {
        id: 'is_active',
        header: 'Status',
        accessorFn: (outlet) => (outlet.is_active ? 'Aktif' : 'Nonaktif'),
    },
    {
        id: 'users_count',
        header: 'Pengguna',
        accessorKey: 'users_count',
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

const page = usePage();
const deleteError = computed(() => {
    const error = page.props.errors?.outlet;

    return typeof error === 'string' ? error : undefined;
});

const deleting = ref<ManagedOutlet | null>(null);
let pendingDeleteId: number | null = null;

function askDelete(outlet: ManagedOutlet): void {
    deleting.value = outlet;
    pendingDeleteId = outlet.id;
}

function confirmDelete(): void {
    const id = pendingDeleteId ?? deleting.value?.id;

    if (!id) {
        return;
    }

    pendingDeleteId = null;
    deleting.value = null;
    router.delete(`/settings/outlets/${id}`);
}

defineOptions({
    layout: {
        breadcrumbs: [{ title: 'Outlet', href: '/settings/outlets' }],
    },
});
</script>

<template>
    <Head title="Outlet" />

    <div class="flex flex-col gap-6">
        <div
            class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between"
        >
            <div class="space-y-1">
                <h1
                    class="text-[22px] leading-[30px] font-semibold tracking-tight"
                >
                    Outlet
                </h1>
                <p class="text-sm leading-5 text-muted-foreground">
                    Cabang toko. Outlet aktif muncul di pemilih header.
                </p>
            </div>
            <Button v-permission="'outlet-management.create'" as-child>
                <Link href="/settings/outlets/create">Tambah outlet</Link>
            </Button>
        </div>

        <InputError :message="deleteError" />

        <DataTable
            :data="outlets"
            :columns="columns"
            search-placeholder="Cari nama outlet"
            empty-text="Belum ada outlet. Tambah cabang untuk mulai memakai sistem."
            no-results-text="Tidak ada outlet yang cocok."
            row-label="outlet"
        >
            <template #cell-is_active="{ row }: { row: ManagedOutlet }">
                <Badge :variant="row.is_active ? 'secondary' : 'outline'">
                    {{ row.is_active ? 'Aktif' : 'Nonaktif' }}
                </Badge>
            </template>
            <template #cell-actions="{ row }: { row: ManagedOutlet }">
                <div class="flex justify-end gap-2">
                    <Button
                        v-permission="'outlet-management.edit'"
                        variant="outline"
                        size="sm"
                        as-child
                    >
                        <Link :href="`/settings/outlets/${row.id}/edit`">Ubah</Link>
                    </Button>
                    <Button
                        v-permission="'outlet-management.delete'"
                        variant="destructive"
                        size="sm"
                        @click="askDelete(row)"
                    >
                        Hapus
                    </Button>
                </div>
            </template>
        </DataTable>
    </div>

    <AlertDialog
        :open="Boolean(deleting)"
        @update:open="(open) => !open && (deleting = null)"
    >
        <AlertDialogContent>
            <AlertDialogHeader>
                <AlertDialogTitle>Hapus outlet?</AlertDialogTitle>
                <AlertDialogDescription>
                    Outlet {{ deleting?.name }} akan dihapus. Tindakan ini tidak
                    bisa dibatalkan.
                </AlertDialogDescription>
            </AlertDialogHeader>
            <AlertDialogFooter>
                <AlertDialogCancel>Batal</AlertDialogCancel>
                <Button
                    variant="destructive"
                    @click="confirmDelete"
                >
                    Hapus
                </Button>
            </AlertDialogFooter>
        </AlertDialogContent>
    </AlertDialog>
</template>
