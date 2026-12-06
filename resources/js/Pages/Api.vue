<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';
import { onMounted, ref, watch } from 'vue';
import { eror } from '@/Helper/Toast';
import axios from 'axios';
import { usePage } from '@inertiajs/vue3';
import { Link2, ShieldCheck, Copy, Check, Unplug } from 'lucide-vue-next';
import Card from '@/Components/Layout/Admin/Api/Card.vue';
import LoadingPrimary from '@/Components/Layout/LoadingPrimary.vue';
import PaginationNumber from '@/Components/PaginationNumber.vue';
import vSelect from 'vue-select';
import 'vue-select/dist/vue-select.css';
 
const baseUrl = 'https://bemp-dev/api'
const copied = ref(false)
 
function copyUrl() {
    navigator.clipboard.writeText(baseUrl)
    copied.value = true
    setTimeout(() => {
        copied.value = false
    }, 1500)
}

const user = usePage().props?.auth;
const props = defineProps(['methodes']);
const scope = ref('');
const metode = ref('');
const apies = ref([]);
const pagination = ref({});
const loading = ref(false);
async function get(page = 1) {
    try{
        loading.value = true;
        const response = await axios.get(route('super.admin.api.index'), {
            params: {
                page: page,
                metode: metode.value?.id ?? '',
                scope: scope.value ?? ''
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
watch(() => scope.value, (filter) => {
    if(filter != ''){
        return get();
    };
    return get();
});
watch(() => metode.value, (filter) => {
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
    <Head title="Access API" />
    <AuthenticatedLayout>
        <template #header>
            <h1 class="font-semibold">Access API</h1>
        </template>

        <section>
            <div class="w-full rounded-xl border border-gray-200 bg-white p-4 sm:p-6 font-second">
                <h2 data-aos="fade-up" class="text-base sm:text-lg font-semibold text-gray-800 mb-2">
                    Available Endpoints API
                </h2>
                <p data-aos="fade-down" class="text-sm sm:text-base text-gray-500 leading-relaxed mb-5">
                    Explore the available API endpoints, grouped by scope. This reference covers every endpoint you have access to, along with required parameters and response structures, to help you integrate our services into your application.
                </p>
        
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div data-aos="fade-left" class="rounded-lg bg-gray-50 border border-gray-200 p-3 sm:p-4">
                        <div class="flex items-center gap-1.5 mb-2">
                            <Link2 class="h-4 w-4 text-gray-400" />
                            <p class="text-xs font-semibold uppercase text-gray-500">Base URL</p>
                        </div>
                        <div class="flex items-center justify-between gap-2 rounded-md bg-slate-900 px-3 py-2 font-primary">
                            <code class="text-xs sm:text-sm text-emerald-300 truncate">
                                {{ baseUrl }}
                            </code>
                            <button type="button"  class="shrink-0 text-gray-400 hover:text-white transition-colors" @click="copyUrl">
                                <Check v-if="copied" class="h-4 w-4 text-emerald-400" />
                                <Copy v-else class="h-4 w-4" />
                            </button>
                        </div>
                    </div>
        
                    <div data-aos="fade-right" class="rounded-lg bg-sky-50 border border-sky-100 p-3 sm:p-4">
                        <div class="flex items-center gap-1.5 mb-2">
                            <ShieldCheck class="h-4 w-4 text-sky-500" />
                            <p class="text-xs font-semibold uppercase text-sky-600">Authentication</p>
                        </div>
                        <p class="text-sm sm:text-base text-gray-600 leading-relaxed">
                            Requires a bearer token in the authorization header.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <section class="space-y-4 my-10">
            <div class="p-3 shadow-sm border-1 border-slate-50 bg-white flex flex-wrap items-center justify-between gap-2">
                <div class="flex items-center justify-start gap-2 flex-wrap">
                    <vSelect
                        v-model="scope"
                        :options="['Super Admin', 'General', 'Specific']"
                        class="division-select"
                        placeholder="All Scope"
                    />
                    <vSelect
                        v-model="metode"
                        :options="props?.methodes"
                        label="methode"
                        class="division-select"
                        placeholder="All Methode"
                    />
                </div>
                <h1 class="text-md md:text-xl font-second font-semibold flex items-center justify-start gap-x-2"><Unplug size="20" class="text-emerald-500" />API lists</h1>
            </div>
        </section>

        <template v-if="!loading">
            <template v-if="apies.length > 0">
                <section class="space-y-2">
                    <Card v-for="api in apies" :key="api.id" :api="api" :baseUrl="baseUrl" />
                </section>
            </template>
            <template v-else>
                <div class="my-6">
                    <p class="text-sm sm:text-base text-gray-600 leading-relaxed text-center">
                        No endpoints found.
                    </p>
                </div>
            </template>
        </template>
        <template v-else>
            <div class="my-6">
                <LoadingPrimary />
            </div>
        </template>

        <section class="mt-6">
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