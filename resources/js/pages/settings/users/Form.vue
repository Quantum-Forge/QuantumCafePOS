<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';
import { computed, ref, watch } from 'vue';
import InputError from '@/components/InputError.vue';
import PermissionTable, {
    type PermissionModule,
} from '@/components/PermissionTable.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select';
import { Switch } from '@/components/ui/switch';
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
import { Spinner } from '@/components/ui/spinner';
import { SUPER_ADMIN_ROLE } from '@/lib/permission';

type RoleOption = {
    id: number;
    name: string;
    permissions: string[];
    is_system: boolean;
};

type ManagedUser = {
    id: number;
    name: string;
    email: string;
    role: string;
    is_active: boolean;
    permissions: string[];
};

const props = defineProps<{
    roles: RoleOption[];
    modules: PermissionModule[];
    managedUser?: ManagedUser;
}>();

const isEdit = computed(() => Boolean(props.managedUser));
const pendingRole = ref<string | null>(null);
const confirmRoleOpen = ref(false);

const form = useForm({
    name: props.managedUser?.name ?? '',
    email: props.managedUser?.email ?? '',
    password: '',
    password_confirmation: '',
    role: props.managedUser?.role ?? '',
    is_active: props.managedUser?.is_active ?? true,
    permissions: [...(props.managedUser?.permissions ?? [])],
});

const lockedSuperAdmin = computed(() => form.role === SUPER_ADMIN_ROLE);

function permissionsForRole(roleName: string): string[] {
    return [...(props.roles.find((role) => role.name === roleName)?.permissions ?? [])];
}

function applyRole(roleName: string): void {
    form.role = roleName;
    form.permissions = permissionsForRole(roleName);
}

function onRoleChange(value: unknown): void {
    const roleName = String(value ?? '');

    if (!roleName || roleName === form.role) {
        return;
    }

    if (form.role && form.permissions.length > 0) {
        pendingRole.value = roleName;
        confirmRoleOpen.value = true;
        return;
    }

    applyRole(roleName);
}

function confirmRoleChange(): void {
    if (pendingRole.value) {
        applyRole(pendingRole.value);
    }
    pendingRole.value = null;
    confirmRoleOpen.value = false;
}

function cancelRoleChange(): void {
    pendingRole.value = null;
    confirmRoleOpen.value = false;
}

watch(
    () => form.role,
    (role) => {
        if (role === SUPER_ADMIN_ROLE) {
            form.permissions = permissionsForRole(SUPER_ADMIN_ROLE);
        }
    },
);

function submit(): void {
    if (isEdit.value && props.managedUser) {
        form.put(`/settings/users/${props.managedUser.id}`);
        return;
    }

    form.post('/settings/users');
}

defineOptions({
    layout: {
        breadcrumbs: [{ title: 'Pengguna', href: '/settings/users' }],
    },
});
</script>

<template>
    <Head :title="isEdit ? 'Ubah pengguna' : 'Tambah pengguna'" />

    <form class="flex flex-col gap-6" @submit.prevent="submit">
        <div class="space-y-1">
            <h1 class="text-[22px] leading-[30px] font-semibold tracking-tight">
                {{ isEdit ? 'Ubah pengguna' : 'Tambah pengguna' }}
            </h1>
            <p class="text-sm text-muted-foreground">
                Role mengisi izin awal. Centang bisa diubah sebelum disimpan.
            </p>
        </div>

        <div class="grid gap-4 md:grid-cols-2">
            <div class="grid gap-2">
                <Label for="name">Nama</Label>
                <Input id="name" v-model="form.name" required />
                <InputError :message="form.errors.name" />
            </div>
            <div class="grid gap-2">
                <Label for="email">Email</Label>
                <Input id="email" v-model="form.email" type="email" required />
                <InputError :message="form.errors.email" />
            </div>
            <div class="grid gap-2">
                <Label for="password">Kata sandi</Label>
                <Input
                    id="password"
                    v-model="form.password"
                    type="password"
                    :required="!isEdit"
                    autocomplete="new-password"
                />
                <InputError :message="form.errors.password" />
            </div>
            <div class="grid gap-2">
                <Label for="password_confirmation">Konfirmasi kata sandi</Label>
                <Input
                    id="password_confirmation"
                    v-model="form.password_confirmation"
                    type="password"
                    :required="!isEdit"
                    autocomplete="new-password"
                />
            </div>
            <div class="grid gap-2">
                <Label>Role</Label>
                <Select :model-value="form.role" @update:model-value="onRoleChange">
                    <SelectTrigger class="w-full">
                        <SelectValue placeholder="Pilih role" />
                    </SelectTrigger>
                    <SelectContent>
                        <SelectItem
                            v-for="role in roles"
                            :key="role.id"
                            :value="role.name"
                        >
                            {{ role.name }}
                        </SelectItem>
                    </SelectContent>
                </Select>
                <InputError :message="form.errors.role" />
            </div>
            <div class="flex items-center gap-3 pt-6">
                <Switch
                    id="is_active"
                    :model-value="form.is_active"
                    @update:model-value="(value) => (form.is_active = Boolean(value))"
                />
                <div>
                    <Label for="is_active">Akun aktif</Label>
                    <p class="text-sm text-muted-foreground">
                        Akun nonaktif tidak bisa masuk.
                    </p>
                </div>
                <InputError :message="form.errors.is_active" />
            </div>
        </div>

        <div class="space-y-2">
            <p class="text-sm text-muted-foreground">
                Akses membuka menu. Aksi lain hanya aktif jika Akses menyala.
            </p>
            <PermissionTable
                v-model="form.permissions"
                :modules="modules"
                :disabled="lockedSuperAdmin"
            />
            <InputError :message="form.errors.permissions" />
        </div>

        <div class="flex flex-wrap gap-2">
            <Button type="submit" :disabled="form.processing">
                <Spinner v-if="form.processing" />
                Simpan
            </Button>
            <Button variant="outline" as-child>
                <Link href="/settings/users">Batal</Link>
            </Button>
        </div>
    </form>

    <AlertDialog :open="confirmRoleOpen" @update:open="confirmRoleOpen = $event">
        <AlertDialogContent>
            <AlertDialogHeader>
                <AlertDialogTitle>Ganti role?</AlertDialogTitle>
                <AlertDialogDescription>
                    Izin akan diisi ulang dari template role baru.
                </AlertDialogDescription>
            </AlertDialogHeader>
            <AlertDialogFooter>
                <AlertDialogCancel @click="cancelRoleChange">Batal</AlertDialogCancel>
                <AlertDialogAction @click="confirmRoleChange">
                    Ganti role
                </AlertDialogAction>
            </AlertDialogFooter>
        </AlertDialogContent>
    </AlertDialog>
</template>
