<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';
import { computed } from 'vue';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Switch } from '@/components/ui/switch';
import { Spinner } from '@/components/ui/spinner';

type ManagedOutlet = {
    id: number;
    name: string;
    is_active: boolean;
};

const props = defineProps<{
    managedOutlet?: ManagedOutlet;
}>();

const isEdit = computed(() => Boolean(props.managedOutlet));

const form = useForm({
    name: props.managedOutlet?.name ?? '',
    is_active: props.managedOutlet?.is_active ?? true,
});

function submit(): void {
    if (isEdit.value && props.managedOutlet) {
        form.put(`/settings/outlets/${props.managedOutlet.id}`);
        return;
    }

    form.post('/settings/outlets');
}

defineOptions({
    layout: {
        breadcrumbs: [{ title: 'Outlet', href: '/settings/outlets' }],
    },
});
</script>

<template>
    <Head :title="isEdit ? 'Ubah outlet' : 'Tambah outlet'" />

    <form class="flex flex-col gap-6" @submit.prevent="submit">
        <div class="space-y-1">
            <h1 class="text-[22px] leading-[30px] font-semibold tracking-tight">
                {{ isEdit ? 'Ubah outlet' : 'Tambah outlet' }}
            </h1>
            <p class="text-sm text-muted-foreground">
                Nama cabang tampil di pemilih outlet pada header.
            </p>
        </div>

        <div class="grid max-w-md gap-4">
            <div class="grid gap-2">
                <Label for="name">Nama</Label>
                <Input id="name" v-model="form.name" required />
                <InputError :message="form.errors.name" />
            </div>
            <div class="flex items-center gap-3">
                <Switch
                    id="is_active"
                    :model-value="form.is_active"
                    @update:model-value="(value) => (form.is_active = Boolean(value))"
                />
                <div>
                    <Label for="is_active">Outlet aktif</Label>
                    <p class="text-sm text-muted-foreground">
                        Outlet nonaktif tidak muncul di pemilih header.
                    </p>
                </div>
                <InputError :message="form.errors.is_active" />
            </div>
        </div>

        <div class="flex flex-wrap gap-2">
            <Button type="submit" :disabled="form.processing">
                <Spinner v-if="form.processing" />
                Simpan
            </Button>
            <Button variant="outline" as-child>
                <Link href="/settings/outlets">Batal</Link>
            </Button>
        </div>
    </form>
</template>
