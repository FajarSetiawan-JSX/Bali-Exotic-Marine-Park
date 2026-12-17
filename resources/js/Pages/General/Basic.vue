<script setup>
import SearchAnimation from '@/Components/SearchAnimation.vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';
import { onMounted, ref, watch } from 'vue';
import { ArrowLeft, Search, Plus, FileText, ChevronDown } from 'lucide-vue-next';
import { eror, succes } from '@/Helper/Toast';
import axios from 'axios';
import { usePage } from '@inertiajs/vue3';
import Card from '@/Components/Layout/General/Basics/Card.vue';
import Create from '@/Components/Layout/General/Basics/Create.vue';
import PaginationNumber from '@/Components/PaginationNumber.vue';
import LoadingPrimary from '@/Components/Layout/LoadingPrimary.vue';
import { useCounter } from '@/Helper/counter';
import vSelect from 'vue-select';
import 'vue-select/dist/vue-select.css';

const user = usePage().props?.auth;
const props = defineProps(['templets', 'total']);
const count = useCounter();
const modalcreate = ref(false);
const basics = ref([]);
const loading = ref(false);
const pagination = ref({});
const filterperiod = ref('');
async function get(page = 1) {
    try{
        loading.value = true;
        const response = await axios.get(route('specific.basics.information.daily.personal'), {
            params: {
                page: page,
                filter: filterperiod.value,
            }
        });
        basics.value = response?.data?.data ?? [];
        pagination.value = response?.data?.meta ?? {};
    }catch(error){
        eror(error?.response?.status, error?.response?.statusText);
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
function handlesuccesscreate (data){
    basics.value.unshift(data);
    modalcreate.value = false;
    succes('Success', 'Success create new basic information');
}
watch(() => filterperiod.value, (newfilter) => {
    if(newfilter != ''){
        return get();
    };
    return get();
});
onMounted(()=>{
    count.start(props?.total);
    get()
})
</script>

<template>
    <Head title="Basics Information" />
    <AuthenticatedLayout>
        <template #header>
            <h1 class="font-semibold">Basics Information</h1>
        </template>
        <template #search>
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
        </template>
        <section>
            <div data-aos="fade-up" class="mb-3 rounded-2xl border border-slate-200 bg-white shadow-sm font-second">
                <div class="relative rounded-t-2xl bg-linear-to-br from-[#06263f] via-[#073d5d] to-[#075675] px-5 py-6 sm:px-7 sm:py-7">
                    <div class="pointer-events-none absolute inset-0 overflow-hidden rounded-t-2xl">
                        <div class="absolute -right-16 -top-20 h-48 w-48 rounded-full bg-cyan-400/10 blur-3xl" />
                        <div class="absolute -bottom-24 left-1/3 h-40 w-40 rounded-full bg-blue-400/10 blur-3xl" />
                    </div>

                    <div class="relative flex flex-col gap-6 lg:flex-row lg:items-start lg:justify-between">
                        <div class="min-w-0" data-aos="fade-right" data-aos-delay="100">
                            <div class="mb-3 inline-flex items-center gap-2 rounded-full border border-cyan-300/20 bg-cyan-400/10 px-3 py-1 text-xs font-semibold uppercase tracking-wide text-cyan-300">
                                <span class="h-1.5 w-1.5 rounded-full bg-cyan-300" />
                                Personal Daily Work Sheet
                            </div>
                            <h1 class="text-xl font-bold tracking-tight text-white sm:text-2xl">Basic Information</h1>
                            <p class="mt-1 max-w-xl text-xs leading-5 text-slate-300 sm:text-sm">
                                Your personal daily work sheet to log tasks, field notes, and shift reports in one place.
                            </p>
                        </div>

                        <div class="grid shrink-0 grid-cols-2 gap-2 sm:gap-3">
                            <div v-for="(stat, i) in stats" :key="stat.label" data-aos="zoom-in" :data-aos-delay="200 + i * 100"
                                class="min-w-28 rounded-xl border border-white/10 bg-white/10 px-4 py-3 text-center backdrop-blur-sm">
                                <div class="text-xl font-bold leading-none sm:text-2xl" :class="stat.color">{{ stat.value }}</div>
                                <div class="mt-1.5 text-xs font-semibold uppercase tracking-wider text-slate-300">{{ stat.label }}</div>
                            </div>
                        </div>
                    </div>

                    <div data-aos="fade-up" data-aos-delay="400" class="relative z-20 mt-6 flex items-center justify-end gap-2 border-t border-white/10 pt-5">
                        <span class="text-xs font-semibold text-slate-300">Period:</span>
                        <vSelect v-model="filterperiod" :options="['This Week', 'This Month', '3 Months']" class="division-select" placeholder="Filter Period" />
                    </div>
                </div>

                <div data-aos="fade-up" data-aos-delay="200" class="flex items-center justify-between gap-3 border-t border-slate-100 px-5 py-4 sm:px-7">
                    <div class="flex items-center gap-2">
                        <div class="flex h-7 w-7 items-center justify-center rounded-lg bg-cyan-50 text-cyan-600">
                            <FileText :size="14" />
                        </div>
                        <div class="text-xs font-bold uppercase tracking-wide text-slate-700">My Daily Reports</div>
                    </div>

                    <button type="button" @click="modalcreate = true"
                        class="inline-flex items-center justify-center gap-1.5 rounded-lg bg-[#0b5d73] px-3 py-2 text-xs font-bold text-white shadow-sm transition hover:bg-[#094a5c] active:scale-95 sm:text-sm">
                        <Plus :size="14" />
                        New Basic Report
                    </button>
                </div>
            </div>
        </section>

        <section>
            <template v-if="loading">
                <div class="my-6">
                    <LoadingPrimary />
                </div>
            </template>
            <template v-else>
                <template v-if="basics.length > 0">
                    <div class="flex-col space-y-2">
                        <Card v-for="basic in basics" :key="basic.id" :basic="basic" />
                    </div>
                </template>
                <template v-else>
                    <div class="my-6">
                        <p class="text-sm sm:text-base text-gray-600 leading-relaxed text-center">
                            No basic information found.
                        </p>
                    </div>
                </template>
            </template>
        </section>

        <section class="mt-6">
            <PaginationNumber :pagination="pagination" :name="'Basics Information'" @next="next" @page="page" @prev="prev" />
        </section>

        <Create v-if="modalcreate" @close="modalcreate = false" @success="handlesuccesscreate" :templets="props?.templets" />
    </AuthenticatedLayout>
</template>

<style scoped>
/* Container utama */
:deep(.division-select) {
    width: max-content;
    min-width: 230px;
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
.zoom-enter-active,
.zoom-leave-active{
    transition:.18s;
}

.zoom-enter-from,
.zoom-leave-to{
    opacity:0;
    transform:scale(.9);
}

.zoom-enter-to,
.zoom-leave-from{
    opacity:1;
    transform:scale(1);
}

</style>
