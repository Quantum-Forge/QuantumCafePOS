<script lang="ts">
export type DataTableColumn<TData> = {
    id: string;
    header: string;
    accessorKey?: keyof TData & string;
    accessorFn?: (row: TData) => unknown;
    sortable?: boolean;
    searchable?: boolean;
    headerClass?: string;
    cellClass?: string;
};
</script>

<script setup lang="ts" generic="TData extends object">
import {
    FlexRender,
    columnFilteringFeature,
    createFilteredRowModel,
    createPaginatedRowModel,
    createSortedRowModel,
    filterFn_includesString,
    globalFilteringFeature,
    rowPaginationFeature,
    rowSortingFeature,
    sortFn_alphanumeric,
    sortFn_text,
    tableFeatures,
    useTable,
} from '@tanstack/vue-table';
import type { ColumnDef } from '@tanstack/vue-table';
import { ArrowDown, ArrowUp, ArrowUpDown } from '@lucide/vue';
import { computed } from 'vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import {
    Table,
    TableBody,
    TableCell,
    TableEmpty,
    TableHead,
    TableHeader,
    TableRow,
} from '@/components/ui/table';

const props = withDefaults(
    defineProps<{
        data: TData[];
        columns: DataTableColumn<TData>[];
        searchPlaceholder?: string;
        emptyText?: string;
        noResultsText?: string;
        pageSize?: number;
        rowLabel?: string;
    }>(),
    {
        searchPlaceholder: 'Cari...',
        emptyText: 'Tidak ada data.',
        noResultsText: 'Tidak ada hasil.',
        pageSize: 10,
        rowLabel: 'baris',
    },
);

const features = tableFeatures({
    columnFilteringFeature,
    globalFilteringFeature,
    rowPaginationFeature,
    rowSortingFeature,
    filteredRowModel: createFilteredRowModel(),
    paginatedRowModel: createPaginatedRowModel(),
    sortedRowModel: createSortedRowModel(),
    filterFns: { includesString: filterFn_includesString },
    sortFns: { alphanumeric: sortFn_alphanumeric, text: sortFn_text },
});

const tableColumns: ColumnDef<typeof features, TData>[] = props.columns.map(
    (column) => {
        const accessorFn =
            column.accessorFn ??
            (column.accessorKey
                ? (row: TData) => row[column.accessorKey as keyof TData]
                : undefined);
        const canQuery = Boolean(accessorFn);

        return {
            id: column.id,
            header: column.header,
            ...(accessorFn ? { accessorFn } : {}),
            enableSorting: column.sortable ?? canQuery,
            enableGlobalFilter: column.searchable ?? canQuery,
        };
    },
);

const table = useTable({
    features,
    data: computed(() => props.data),
    columns: tableColumns,
    globalFilterFn: 'includesString',
    initialState: {
        pagination: {
            pageIndex: 0,
            pageSize: props.pageSize,
        },
    },
});

const search = computed({
    get: () => String(table.atoms.globalFilter.get() ?? ''),
    set: (value: string) => table.setGlobalFilter(value),
});

const filteredCount = computed(() => table.getFilteredRowModel().rows.length);
const pageIndex = computed(() => table.atoms.pagination.get().pageIndex);
const pageCount = computed(() => table.getPageCount());
const emptyMessage = computed(() =>
    props.data.length === 0 ? props.emptyText : props.noResultsText,
);

function sortIcon(columnId: string) {
    const column = table.getColumn(columnId);
    const sorted = column?.getIsSorted();

    if (sorted === 'asc') {
        return ArrowUp;
    }

    if (sorted === 'desc') {
        return ArrowDown;
    }

    return ArrowUpDown;
}
</script>

<template>
    <div class="flex flex-col gap-3">
        <Input
            v-model="search"
            class="max-w-sm"
            :placeholder="searchPlaceholder"
            :aria-label="searchPlaceholder"
        />

        <div class="overflow-hidden rounded-md border border-border bg-card">
            <Table>
                <TableHeader class="sticky top-0 z-10 bg-card">
                    <TableRow
                        v-for="headerGroup in table.getHeaderGroups()"
                        :key="headerGroup.id"
                        class="hover:bg-transparent"
                    >
                        <TableHead
                            v-for="header in headerGroup.headers"
                            :key="header.id"
                            :class="
                                columns.find(
                                    (column) => column.id === header.column.id,
                                )?.headerClass
                            "
                            :aria-sort="
                                header.column.getCanSort()
                                    ? header.column.getIsSorted() === 'asc'
                                        ? 'ascending'
                                        : header.column.getIsSorted() === 'desc'
                                          ? 'descending'
                                          : 'none'
                                    : undefined
                            "
                        >
                            <button
                                v-if="
                                    header.column.getCanSort() &&
                                    !header.isPlaceholder
                                "
                                type="button"
                                class="inline-flex items-center gap-1 hover:text-foreground"
                                @click="
                                    header.column.getToggleSortingHandler()?.(
                                        $event,
                                    )
                                "
                            >
                                <FlexRender :header="header" />
                                <component
                                    :is="sortIcon(header.column.id)"
                                    class="size-3.5"
                                />
                            </button>
                            <FlexRender
                                v-else-if="!header.isPlaceholder"
                                :header="header"
                            />
                        </TableHead>
                    </TableRow>
                </TableHeader>
                <TableBody>
                    <TableEmpty
                        v-if="table.getRowModel().rows.length === 0"
                        :colspan="columns.length"
                    >
                        {{ emptyMessage }}
                    </TableEmpty>
                    <TableRow
                        v-for="row in table.getRowModel().rows"
                        :key="row.id"
                    >
                        <TableCell
                            v-for="cell in row.getAllCells()"
                            :key="cell.id"
                            :class="
                                columns.find(
                                    (column) => column.id === cell.column.id,
                                )?.cellClass
                            "
                        >
                            <slot
                                :name="`cell-${cell.column.id}`"
                                :row="row.original"
                                :value="cell.getValue()"
                            >
                                <FlexRender :cell="cell" />
                            </slot>
                        </TableCell>
                    </TableRow>
                </TableBody>
            </Table>
        </div>

        <div
            class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between"
        >
            <p class="text-sm text-muted-foreground">
                {{ filteredCount }} {{ rowLabel }}
            </p>
            <div class="flex items-center gap-2">
                <p class="text-sm text-muted-foreground">
                    Halaman {{ pageCount === 0 ? 1 : pageIndex + 1 }} dari
                    {{ Math.max(pageCount, 1) }}
                </p>
                <Button
                    variant="outline"
                    size="sm"
                    :disabled="!table.getCanPreviousPage()"
                    @click="table.previousPage()"
                >
                    Sebelumnya
                </Button>
                <Button
                    variant="outline"
                    size="sm"
                    :disabled="!table.getCanNextPage()"
                    @click="table.nextPage()"
                >
                    Berikutnya
                </Button>
            </div>
        </div>
    </div>
</template>
