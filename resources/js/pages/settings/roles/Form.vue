<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';
import { computed } from 'vue';
import InputError from '@/components/InputError.vue';
import PermissionTable, {
    type PermissionModule,
} from '@/components/PermissionTable.vue';
import { Alert, AlertDescription } from '@/components/ui/alert';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Spinner } from '@/components/ui/spinner';

type ManagedRole = {
    id: number;
    name: string;
    permissions: string[];
    is_system: boolean;
    locked: boolean;
};

const props = defineProps<{
    modules: PermissionModule[];
    managedRole?: ManagedRole;
}>();

const isEdit = computed(() => Boolean(props.managedRole));
const locked = computed(() => Boolean(props.managedRole?.locked));
const nameLocked = computed(
    () => Boolean(props.managedRole?.is_system) || locked.value,
);

const form = useForm({
    name: props.managedRole?.name ?? '',
    permissions: [...(props.managedRole?.permissions ?? [])],
});

function submit(): void {
    if (locked.value) {
        return;
    }

    if (isEdit.value && props.managedRole) {
        form.put(`/settings/roles/${props.managedRole.id}`);
        return;
    }

    form.post('/settings/roles');
}

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Role & Permission', href: '/settings/roles' },
        ],
    },
});
</script>

<template>
    <Head
        :title="
            locked ? 'Lihat role Super Admin' : isEdit ? 'Ubah role' : 'Tambah role'
        "
    />

    <form class="flex flex-col gap-6" @submit.prevent="submit">
        <div class="space-y-1">
            <h1 class="text-[22px] leading-[30px] font-semibold tracking-tight">
                {{
                    locked
                        ? 'Lihat role Super Admin'
                        : isEdit
                          ? 'Ubah role'
                          : 'Tambah role'
                }}
            </h1>
            <p class="text-sm text-muted-foreground">
                Perubahan template tidak mengubah izin pengguna yang sudah ada.
            </p>
        </div>

        <Alert>
            <AlertDescription>
                Perubahan template berlaku untuk pengguna baru atau saat
                pengguna disimpan ulang. Pengguna yang sudah ada tetap memakai
                izin di akunnya.
            </AlertDescription>
        </Alert>

        <div class="grid max-w-md gap-2">
            <Label for="name">Nama</Label>
            <Input
                id="name"
                v-model="form.name"
                :disabled="nameLocked"
                required
            />
            <InputError :message="form.errors.name" />
        </div>

        <div class="space-y-2">
            <p class="text-sm text-muted-foreground">
                Akses membuka menu. Aksi lain hanya aktif jika Akses menyala.
            </p>
            <PermissionTable
                v-model="form.permissions"
                :modules="modules"
                :disabled="locked"
            />
            <InputError :message="form.errors.permissions" />
        </div>

        <div class="flex flex-wrap gap-2">
            <Button v-if="!locked" type="submit" :disabled="form.processing">
                <Spinner v-if="form.processing" />
                Simpan
            </Button>
            <Button variant="outline" as-child>
                <Link href="/settings/roles">Kembali</Link>
            </Button>
        </div>
    </form>
</template>
