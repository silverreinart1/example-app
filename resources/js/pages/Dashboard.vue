<script setup lang="ts">
import Label from '@/components/ui/label/Label.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { dashboard } from '@/routes';
import { type BreadcrumbItem } from '@/types';
import { Head, router } from '@inertiajs/vue3';
import { ref } from 'vue';
 
const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Dashboard',
        href: dashboard().url,
    },
];


 
const tahvelCookie = ref<string>();
 
const saveTahvelCookie = () => {
    router.put(route('save.tahvel-cookie'), {
    tahvel_cookie: tahvelCookie.value,
});

};
</script>
 
<template>
    <Head title="Dashboard" />
 
    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4">
            <div>
                <Label>Tahvel auth tahvel-cookie</Label>
                <Textarea class='' v-model="saveTahvelCookie"></Textarea>
            </div>
            <div>
                <button>Save</button>
            </div>
            <pre>{{ $page.props.auth.user }}</pre>
        </div>
    </AppLayout>
</template>