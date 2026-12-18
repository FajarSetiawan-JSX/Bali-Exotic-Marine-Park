<script setup>
import Card from '@/Components/Layout/Specific/Reschedule/Card.vue';
import PaginationNumber from '@/Components/PaginationNumber.vue';
import SearchAnimation from '@/Components/SearchAnimation.vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';
import { ArrowLeft, Mail, MailOpen, RefreshCw } from 'lucide-vue-next'
import { onMounted, ref, watch } from 'vue';
import { eror } from '@/Helper/Toast';
import axios from 'axios';
import LoadingPrimary from '@/Components/Layout/LoadingPrimary.vue';
import vSelect from 'vue-select';
import 'vue-select/dist/vue-select.css';

const loading = ref(false);
const props = defineProps([
    'total',
    'approve',
    'rejected',
    'waiting',
    'acknowledged',
    'waitingAck',
    'divisions',
    'months',
    'now'
]);
const pagination = ref({});
const reschedules = ref([]);
const search = ref('');
const filterapproval = ref('');
const filteracknowled = ref('');
const filterdivision = ref('');
const filtermonth = ref(props?.now ?? '');
async function get(page = 1) {
    try{
        loading.value = true;
        const response = await axios.get(route('general.reschedules'), {
            params: {
                page: page,
                search: search.value,
                filterapproval: filterapproval.value,
                filteracknowled: filteracknowled.value,
                filterdivision: filterdivision.value.id ?? '',
                filtermonth: filtermonth.value.id ?? '',
            }
        });
        reschedules.value = response?.data?.data ?? [];
        pagination.value = response?.data?.meta ?? {};
    }catch(error){
        eror(error?.response?.status, error?.response?.data?.message);
    }finally{
        loading.value = false;
    }
}
function handlesuccessapproval(respon){
    let data = reschedules.value.find(value => value.id == respon?.id);
    if(data){
        data = Object.assign(data, respon);
    }
}
function handlesuccessacknowledged(respon){
    let data = reschedules.value.find(value => value.id == respon?.id);
    if(data){
        data = Object.assign(data, respon);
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
watch(() => filterdivision.value, (newfilter) => {
    if(newfilter != ''){
        return get();
    };
    return get();
});
watch(() => filtermonth.value, (newfilter) => {
    if(newfilter != ''){
        return get();
    };
    return get();
});
watch(() => filterapproval.value, (newfilter) => {
    if(newfilter != ''){
        return get();
    };
    return get();
});
watch(() => filteracknowled.value, (newfilter) => {
    if(newfilter != ''){
        return get();
    };
    return get();
});
watch(search, (val) => {
    setTimeout(()=>{
        get();
    },1000)
});
onMounted(()=>{
    get()
})
</script>

<template>
    <Head title="Reschedule" />

    <AuthenticatedLayout>
        <template #header>
            <h1 class="font-semibold">Reschedule</h1>
        </template>
        
        <section data-aos="fade-down" class="grid gap-6 rounded-2xl border border-white/10 bg-gradient-to-r from-slate-950 via-sky-950 to-sky-800 p-6 text-white lg:grid-cols-2 lg:items-center">
            <div class="max-w-xl">
                <p data-aos="fade-right" data-aos-delay="100" class="flex items-center gap-2 text-xs font-semibold text-sky-400"><RefreshCw class="size-4" /> Reschedule Report</p>
                <h1 data-aos="fade-right" data-aos-delay="200" class="mt-2 text-xl font-bold">Employee Reschedules</h1>
                <p data-aos="fade-right" data-aos-delay="300" class="mt-2 text-sm text-slate-300">Review all employee shift reschedule requests, proposed schedule dates, reasons, and approval statuses in one organized view.</p>
            </div>

            <div data-aos="zoom-in" data-aos-delay="400" class="grid grid-cols-2 divide-x divide-y divide-white/10 overflow-hidden rounded-xl border border-white/20 bg-white/5 backdrop-blur sm:grid-cols-3 lg:justify-self-end">
                <div class="p-3">
                    <p class="text-xs text-slate-300">Total Reschedule</p>
                    <p class="mt-1 flex items-center gap-1.5 text-lg font-bold"><span class="size-1.5 rounded-full bg-sky-400"></span>{{ props?.total }}</p>
                </div>
                <div class="p-3">
                    <p class="text-xs text-slate-300">Approved</p>
                    <p class="mt-1 flex items-center gap-1.5 text-lg font-bold text-emerald-300"><span class="size-1.5 rounded-full bg-emerald-400"></span>{{ props?.approve }}</p>
                </div>
                <div class="p-3">
                    <p class="text-xs text-slate-300">Reject</p>
                    <p class="mt-1 flex items-center gap-1.5 text-lg font-bold text-rose-300"><span class="size-1.5 rounded-full bg-rose-400"></span>{{ props?.rejected }}</p>
                </div>
                <div class="p-3">
                    <p class="text-xs text-slate-300">Waiting Approval</p>
                    <p class="mt-1 flex items-center gap-1.5 text-lg font-bold text-amber-300"><span class="size-1.5 rounded-full bg-amber-400"></span>{{ props?.waiting }}</p>
                </div>
                <div class="p-3">
                    <p class="text-xs text-slate-300">Acknowledged</p>
                    <p class="mt-1 flex items-center gap-1.5 text-lg font-bold text-indigo-300"><span class="size-1.5 rounded-full bg-indigo-400"></span>{{ props?.acknowledged }}</p>
                </div>
                <div class="p-3">
                    <p class="text-xs text-slate-300">Waiting Acknowledged</p>
                    <p class="mt-1 flex items-center gap-1.5 text-lg font-bold text-slate-200"><span class="size-1.5 rounded-full bg-slate-300"></span>{{ props?.waitingAck }}</p>
                </div>
            </div>
        </section>

        <section class="space-y-4 my-5">
            <div class="flex items-center justify-start flex-wrap gap-3 bg-white p-3 rounded-t-lg">
                <SearchAnimation placeholder="Search name" v-model="search">
                    <template #search>
                        <svg width="18px" height="18px" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M17 17L22 22M19.5 10.75C19.5 15.5825 15.5825 19.5 10.75 19.5C5.91751 19.5 2 15.5825 2 10.75C2 5.91751 5.91751 2 10.75 2C15.5825 2 19.5 5.91751 19.5 10.75Z" stroke="#000000" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </template>

                    <template #back>
                        <ArrowLeft :size="18"/>
                    </template>
                </SearchAnimation>
                <vSelect v-model="filterdivision" :options="props?.divisions" label="name" class="division-select" placeholder="All Division" />
                <vSelect v-model="filtermonth" :options="props?.months" label="month" class="division-select" placeholder="Default Month" />
                <vSelect v-model="filterapproval" :options="['Approve', 'Waiting', 'Rejected']" class="division-select" placeholder="All Approval" />
                <vSelect v-model="filteracknowled" :options="['Acknowledged', 'Waiting']" class="division-select" placeholder="All Acknowledment" />
            </div>
        </section>

        <section class="my-5">
            <template v-if="loading">
                <div class="my-10">
                    <LoadingPrimary />
                </div>
            </template>
            <template v-else>
                <template v-if="reschedules.length > 0">
                    <div class="space-y-3 grid grid-cols-1 my-5">
                        <Card v-for="value in reschedules" :key="value.id" :reschedule="value" @successapproval="handlesuccessapproval" @successacknowledged="handlesuccessacknowledged" />
                    </div>
                </template>
                <template v-else>
                    <h1 class="text-red-500 text-center text-sm font-primary my-5">No reschedules available.</h1>
                </template>
            </template>

            <PaginationNumber :pagination="pagination" :name="'Reschedules'" @next="next" @page="page" @prev="prev" />
        </section>
    </AuthenticatedLayout>
</template>
<style scoped>
/* Container utama */
:deep(.division-select) {
    width: auto;
    min-width: 210px;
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