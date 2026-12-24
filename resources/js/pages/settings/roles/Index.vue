<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { ref } from 'vue';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import {
    Table,
    TableBody,
    TableCell,
    TableEmpty,
    TableHead,
    TableHeader,
    TableRow,
} from '@/components/ui/table';
import {
    AlertDialog,
    AlertDialogAction,
    AlertDialogCancel,
    AlertDialogContent,
    AlertDialogDescription,
    AlertDialogFooter,
    AlertDialogHeader,
    AlertDialogTitle,
} from '@/components/ui/alert-dialog';
import { useCan } from '@/composables/useCan';

type RoleRow = {
    id: number;
    name: string;
    is_system: boolean;
    users_count: number;
};

defineProps<{
    roles: RoleRow[];
}>();

const { can } = useCan();
const deleting = ref<RoleRow | null>(null);

function confirmDelete(): void {
    if (!deleting.value) {
        return;
    }

    router.delete(`/settings/roles/${deleting.value.id}`, {
        onFinish: () => {
            deleting.value = null;
        },
    });
}

defineOptions({
    layout: {
        breadcrumbs: [{ title: 'Role & Permission', href: '/settings/roles' }],
    },
});
</script>

<template>
    <Head title="Role & Permission" />

    <div class="flex flex-col gap-6">
        <div
            class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between"
        >
            <div class="space-y-1">
                <h1
                    class="text-[22px] leading-[30px] font-semibold tracking-tight"
                >
                    Role & Permission
                </h1>
                <p class="text-sm leading-5 text-muted-foreground">
                    Role adalah template izin. Izin yang berlaku ada di akun
                    pengguna.
                </p>
            </div>
            <Button v-if="can('role-management.create')" as-child>
                <Link href="/settings/roles/create">Tambah role</Link>
            </Button>
        </div>

        <div class="overflow-hidden rounded-md border border-border bg-card">
            <Table>
                <TableHeader>
                    <TableRow class="hover:bg-transparent">
                        <TableHead>Nama</TableHead>
                        <TableHead>Jenis</TableHead>
                        <TableHead>Jumlah pengguna</TableHead>
                        <TableHead class="text-right">Aksi</TableHead>
                    </TableRow>
                </TableHeader>
                <TableBody>
                    <TableEmpty v-if="roles.length === 0" :colspan="4">
                        Belum ada role.
                    </TableEmpty>
                    <TableRow v-for="role in roles" :key="role.id">
                        <TableCell class="font-medium">{{ role.name }}</TableCell>
                        <TableCell>
                            <Badge :variant="role.is_system ? 'secondary' : 'outline'">
                                {{ role.is_system ? 'Sistem' : 'Kustom' }}
                            </Badge>
                        </TableCell>
                        <TableCell>{{ role.users_count }}</TableCell>
                        <TableCell class="text-right">
                            <div class="flex justify-end gap-2">
                                <Button
                                    v-if="role.name === 'Pemilik'"
                                    variant="outline"
                                    size="sm"
                                    as-child
                                >
                                    <Link :href="`/settings/roles/${role.id}/edit`">
                                        Lihat
                                    </Link>
                                </Button>
                                <Button
                                    v-else-if="can('role-management.edit')"
                                    variant="outline"
                                    size="sm"
                                    as-child
                                >
                                    <Link :href="`/settings/roles/${role.id}/edit`">
                                        Ubah
                                    </Link>
                                </Button>
                                <Button
                                    v-if="
                                        can('role-management.delete') &&
                                        !role.is_system
                                    "
                                    variant="destructive"
                                    size="sm"
                                    @click="deleting = role"
                                >
                                    Hapus
                                </Button>
                            </div>
                        </TableCell>
                    </TableRow>
                </TableBody>
            </Table>
        </div>
    </div>

    <AlertDialog :open="Boolean(deleting)" @update:open="(open) => !open && (deleting = null)">
        <AlertDialogContent>
            <AlertDialogHeader>
                <AlertDialogTitle>Hapus role?</AlertDialogTitle>
                <AlertDialogDescription>
                    Role {{ deleting?.name }} akan dihapus. Tindakan ini tidak
                    bisa dibatalkan.
                </AlertDialogDescription>
            </AlertDialogHeader>
            <AlertDialogFooter>
                <AlertDialogCancel>Batal</AlertDialogCancel>
                <AlertDialogAction
                    class="bg-destructive text-destructive-foreground hover:bg-destructive/90"
                    @click="confirmDelete"
                >
                    Hapus
                </AlertDialogAction>
            </AlertDialogFooter>
        </AlertDialogContent>
    </AlertDialog>
</template>
