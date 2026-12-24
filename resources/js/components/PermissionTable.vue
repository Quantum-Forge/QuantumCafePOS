<script setup lang="ts">
import { computed } from 'vue';
import { Switch } from '@/components/ui/switch';
import {
    Table,
    TableBody,
    TableCaption,
    TableCell,
    TableHead,
    TableHeader,
    TableRow,
} from '@/components/ui/table';

export type PermissionModule = {
    key: string;
    label: string;
    permissions: { name: string; action: string; label: string }[];
};

const props = defineProps<{
    modules: PermissionModule[];
    modelValue: string[];
    disabled?: boolean;
}>();

const emit = defineEmits<{
    'update:modelValue': [value: string[]];
}>();

const actionColumns = computed(() => {
    const seen = new Map<string, string>();

    for (const module of props.modules) {
        for (const permission of module.permissions) {
            if (permission.action !== 'access' && !seen.has(permission.action)) {
                seen.set(permission.action, permission.label);
            }
        }
    }

    return [...seen.entries()].map(([action, label]) => ({ action, label }));
});

function has(name: string): boolean {
    return props.modelValue.includes(name);
}

function accessName(module: PermissionModule): string | undefined {
    return module.permissions.find((permission) => permission.action === 'access')
        ?.name;
}

function permissionFor(
    module: PermissionModule,
    action: string,
): { name: string; action: string; label: string } | undefined {
    return module.permissions.find((permission) => permission.action === action);
}

function setPermission(name: string, enabled: boolean): void {
    const next = new Set(props.modelValue);

    if (enabled) {
        next.add(name);
    } else {
        next.delete(name);
    }

    emit('update:modelValue', [...next]);
}

function toggleModule(module: PermissionModule, enabled: boolean): void {
    const next = new Set(props.modelValue);
    const names = module.permissions.map((permission) => permission.name);

    if (enabled) {
        const access = accessName(module);
        if (access) {
            next.add(access);
        }
    } else {
        for (const name of names) {
            next.delete(name);
        }
    }

    emit('update:modelValue', [...next]);
}

function moduleEnabled(module: PermissionModule): boolean {
    const access = accessName(module);

    return access ? has(access) : false;
}
</script>

<template>
    <div
        class="relative max-h-[min(70vh,720px)] w-full overflow-auto rounded-md border border-border bg-card"
    >
        <Table>
            <TableCaption class="sr-only">Izin per modul</TableCaption>
            <TableHeader class="sticky top-0 z-10 bg-card">
                <TableRow class="hover:bg-transparent">
                    <TableHead
                        class="sticky left-0 z-20 min-w-[180px] bg-card"
                    >
                        Modul
                    </TableHead>
                    <TableHead class="text-center">Akses</TableHead>
                    <TableHead
                        v-for="column in actionColumns"
                        :key="column.action"
                        class="text-center"
                    >
                        {{ column.label }}
                    </TableHead>
                </TableRow>
            </TableHeader>
            <TableBody>
                <TableRow v-for="module in modules" :key="module.key">
                    <TableCell
                        class="sticky left-0 z-10 bg-card font-medium"
                    >
                        {{ module.label }}
                    </TableCell>
                    <TableCell>
                        <div
                            class="flex h-11 items-center justify-center md:h-10"
                        >
                            <Switch
                                :model-value="moduleEnabled(module)"
                                :disabled="disabled"
                                :aria-label="`Akses ${module.label}`"
                                @update:model-value="
                                    (value) => toggleModule(module, Boolean(value))
                                "
                            />
                        </div>
                    </TableCell>
                    <TableCell
                        v-for="column in actionColumns"
                        :key="`${module.key}-${column.action}`"
                        :class="{
                            'opacity-50':
                                !moduleEnabled(module) &&
                                permissionFor(module, column.action),
                        }"
                    >
                        <div
                            v-if="permissionFor(module, column.action)"
                            class="flex h-11 items-center justify-center md:h-10"
                        >
                            <Switch
                                :model-value="
                                    has(
                                        permissionFor(module, column.action)!
                                            .name,
                                    )
                                "
                                :disabled="
                                    disabled || !moduleEnabled(module)
                                "
                                :aria-label="`${permissionFor(module, column.action)!.label} ${module.label}`"
                                @update:model-value="
                                    (value) =>
                                        setPermission(
                                            permissionFor(module, column.action)!
                                                .name,
                                            Boolean(value),
                                        )
                                "
                            />
                        </div>
                    </TableCell>
                </TableRow>
            </TableBody>
        </Table>
    </div>
</template>
