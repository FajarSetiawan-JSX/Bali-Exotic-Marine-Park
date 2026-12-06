<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';
import { onMounted, ref, watch } from 'vue';
import { Globe } from 'lucide-vue-next';
import { eror } from '@/Helper/Toast';
import axios from 'axios';
import { usePage } from '@inertiajs/vue3';
import Card from '@/Components/Layout/Admin/Web/Card.vue';
import PaginationNumber from '@/Components/PaginationNumber.vue';
import Header from '@/Components/Layout/Admin/Web/Header.vue';
import LoadingPrimary from '@/Components/Layout/LoadingPrimary.vue';
import vSelect from 'vue-select';
import 'vue-select/dist/vue-select.css';

const user = usePage().props?.auth;
const props = defineProps(['pages']);
const scope = ref('');
const pages = ref([]);
const pagination = ref({});
const loading = ref(false);
async function get(page = 1) {
    try{
        loading.value = true;
        const response = await axios.get(route('super.admin.web.index'), {
            params: {
                page: page,
                scope: scope.value ?? ''
            }
        });
        pages.value = response.data.data ?? [];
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

watch(() => scope.value, (filter) => {
    if(filter != ''){
        return get();
    };
    return get();
});

onMounted(()=>{
    get()
})
</script>

<template>
    <Head title="Access web" />
    <AuthenticatedLayout>
        <template #header>
            <h1 class="font-semibold">Access Web</h1>
        </template>
        <section class="font-second">
            <Header :total="props?.pages" />
        </section>

        <section class="space-y-4 my-5">
            <div class="p-3 shadow-sm border-1 border-slate-50 bg-white flex flex-wrap items-center justify-between gap-2">
                <vSelect
                    v-model="scope"
                    :options="['Super Admin', 'General', 'Specific']"
                    class="division-select"
                    placeholder="All Scope"
                />
                <h1 class="text-md md:text-xl font-second font-semibold flex items-center justify-start gap-x-2"><Globe size="20" class="text-emerald-500" />Page lists</h1>
            </div>
        </section>
        <template v-if="!loading">
            <template v-if="pages.length > 0">
                <section class="space-y-2">
                    <Card v-for="page in pages" :key="page.id" :page="page" />
                </section>
            </template>
            <template v-else>
                <div class="my-6">
                    <p class="text-sm sm:text-base text-gray-600 leading-relaxed text-center">
                        No pages found.
                    </p>
                </div>
            </template>
        </template>
        <template v-else>
            <div class="my-6">
                <LoadingPrimary />
            </div>
        </template>
        <section class="my-4">
            <PaginationNumber :pagination="pagination" :name="'Pages'" @next="next" @page="page" @prev="prev" />
        </section>
    </AuthenticatedLayout>
</template>

<style scoped>
/* Container utama */
:deep(.division-select) {
    width: max-content;
    min-width: 200px;
}

/* Tombol select */
:deep(.division-select .vs__dropdown-toggle) {
    background-color: var(--color-primary-admin, #f8fafc);
    border: 1px solid #e5e7eb;
    border-radius: 0.5rem;
    min-height: 42px;

    display: flex;
    align-items: center;

    padding: 0.5rem 1rem;
}

/* Input search */
:deep(.division-select .vs__search) {
    margin: 0;
    padding: 0;
}

/* Hilangkan aneh-aneh */
:deep(.division-select .vs__selected-options) {
    padding: 0;
}

/* Panah */
:deep(.division-select .vs__actions) {
    padding-left: 8px;
}

:deep(.division-select .vs__open-indicator) {
    fill: #6b7280;
}

/* Dropdown */
:deep(.division-select .vs__dropdown-menu) {
    width: 100% !important;
    min-width: 100% !important;

    left: 0;
    margin-top: 6px;

    border-radius: 0.5rem;
    border: 1px solid #e5e7eb;
    box-shadow: 0 10px 15px rgb(0 0 0 / 0.1);
}

/* Item */
:deep(.division-select .vs__dropdown-option) {
    padding: 10px 16px;
}

:deep(.division-select .vs__dropdown-option--highlight) {
    background: #f3f4f6;
    color: #111827;
}
</style>