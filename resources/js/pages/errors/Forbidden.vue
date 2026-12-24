<script setup lang="ts">
import { Head, Link, usePage } from '@inertiajs/vue3';
import { Button } from '@/components/ui/button';
import {
    Card,
    CardContent,
    CardDescription,
    CardHeader,
    CardTitle,
} from '@/components/ui/card';

const page = usePage();
const home = page.props.auth.home || '/settings/profile';
</script>

<template>
    <Head title="Akses ditolak" />

    <div class="mx-auto mt-16 max-w-md">
        <Card>
            <CardHeader>
                <CardTitle>Akses ditolak</CardTitle>
                <CardDescription>
                    Anda tidak memiliki izin untuk membuka halaman ini.
                </CardDescription>
            </CardHeader>
            <CardContent>
                <Button as-child>
                    <Link :href="home">Kembali</Link>
                </Button>
            </CardContent>
        </Card>
    </div>
</template>
