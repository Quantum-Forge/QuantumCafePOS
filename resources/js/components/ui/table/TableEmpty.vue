<script setup lang="ts">
import type { HTMLAttributes } from 'vue';
import { reactiveOmit } from '@vueuse/core';
import { cn } from '@/lib/utils';
import TableCell from './TableCell.vue';
import TableRow from './TableRow.vue';

const props = withDefaults(
    defineProps<{
        class?: HTMLAttributes['class'];
        colspan?: number;
    }>(),
    {
        colspan: 1,
    },
);

const delegatedProps = reactiveOmit(props, 'class');
</script>

<template>
    <TableRow>
        <TableCell
            :class="
                cn(
                    'p-4 text-center align-middle text-sm whitespace-nowrap text-muted-foreground',
                    props.class,
                )
            "
            v-bind="delegatedProps"
        >
            <slot />
        </TableCell>
    </TableRow>
</template>
