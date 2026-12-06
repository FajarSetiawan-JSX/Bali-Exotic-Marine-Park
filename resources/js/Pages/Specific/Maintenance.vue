<script setup>
import { eror } from '@/Helper/Toast';
import axios from 'axios';
import { Head, usePage } from '@inertiajs/vue3';
import { ref } from 'vue';
import PaginationNumber from '@/Components/PaginationNumber.vue';
import LoadingPrimary from '@/Components/Layout/LoadingPrimary.vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';

const loading = ref(false);
const maintenances = ref([]);
const pagination = ref({});
async function get(page = 1) {
    try{
        loading.value = true;
        const response = await axios.get(route('super.admin.api.index'), {
            params: {
                page: page,
            }
        });
        apies.value = response.data.data ?? [];
        pagination.value = response.data.meta ?? {};
    }catch(error){
        eror(error?.response?.status, error?.response?.data?.message);
    }finally{
        loading.value = false;
    }
}
function next(page){
    if(page){
        get(page)
    }
}
function page(page){
    if(page){
        get(page)
    }
}
function prev(page){
    if(page){
        get(page)
    }
}
</script>

<template>
    <Head title="Maintenances" />
    <AuthenticatedLayout>
        <template #header>
            <h1 class="font-semibold">Maintenances</h1>
        </template>

        <template v-if="!loading">
        </template>
        <template v-else>
            <div class="my-6">
                <LoadingPrimary />
            </div>
        </template>

        <section class="mt-6">
            <PaginationNumber :pagination="pagination" :name="'Maintenances'" @next="next" @page="page" @prev="prev" />
        </section>
    </AuthenticatedLayout>
</template>