<script setup>
import SearchAnimation from '@/Components/SearchAnimation.vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';
import { Funnel, ArrowLeft, RotateCcw } from "lucide-vue-next";
import { ref, watch } from 'vue';
import { onMounted } from 'vue';
import { eror, succes } from '@/Helper/Toast';
import axios from 'axios';
import PaginationNumber from '@/Components/PaginationNumber.vue';
import LoadingPrimary from '@/Components/Layout/LoadingPrimary.vue';
import { useCounter } from '@/Helper/counter';
import Card from '@/Components/Layout/Specific/PoolReport/Card.vue';

const props = defineProps(['total']);
const count = useCounter();
const search = ref('');
const loading = ref(false);
const reports = ref([]);
const pagination = ref({});
const from = ref('');
const to = ref('');
const record = ref({});
async function get(page = 1) {
    try{
        loading.value = true;
        const response = await axios.get(route('specific.pool.report.index'), {
            params: {
                page: page,
                search: search.value,
                from: from.value,
                to: to.value
            }
        })
        pagination.value = response?.data?.meta ?? {};
        reports.value = response?.data?.data ?? [];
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
function filter(){
    if(!from.value || !to.value){
        eror('Failed filter', 'field from and to is required!');
        return
    }
    if(from.value > to.value){
        eror('Failed filter', 'Overlap field!');
        return
    }
    get();
}
function clear(){
    from.value = '';
    to.value = '';
    get();
}
watch(search, (val) => {
    setTimeout(()=>{
        get();
    },1000)
},{ immediate: true });
onMounted(()=>{
    get();
    count.start(props?.total)
})
</script>

<template>
    <Head title="Pool Reports" />
    <AuthenticatedLayout>
        <template #header>
            <h1 class="font-semibold">Pool Reports</h1>
        </template>

        <section class="relative w-full overflow-hidden rounded-3xl bg-gradient-to-r from-slate-950 via-blue-950 to-blue-900 p-6 shadow-xl sm:p-8 lg:px-10 lg:py-9 font-second">
            <div class="flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between lg:gap-10">
                <div class="max-w-2xl">
                    <span class="inline-flex items-center gap-2 rounded-full border border-sky-400/30 bg-sky-400/10 px-3 py-1 text-xs font-semibold uppercase tracking-wide text-sky-300">
                    <span class="size-1.5 rounded-full bg-sky-400" />
                    Water Quality Monitoring
                    </span>
            
                    <h1 class="mt-4 text-2xl font-bold text-white sm:text-3xl lg:text-4xl">
                    Pool Reports
                    </h1>
            
                    <p class="mt-3 text-sm leading-relaxed text-slate-300 sm:text-base">
                    Comprehensive operational logs, water chemical balance (salinity, pH,
                    dissolved oxygen), biological filtration status, and sanitation
                    inspection reports across all dolphin habitats.
                    </p>
                </div>
                <div class="flex flex-col items-start lg:items-end">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="text-xs font-semibold uppercase tracking-wide text-sky-200 sm:text-sm">
                            Total Pool Reports
                        </span>
                    </div>
                    <p class="mt-1 text-5xl font-extrabold text-white sm:text-6xl">{{ count?.count }}</p>
                </div>
            </div>
        </section>        

        <section class="my-3.5 relative overflow-visible">
            <div class="flex items-center justify-between flex-wrap gap-3 bg-white p-3 rounded-t-lg">
                <div class="flex items-center justify-start gap-x-3">
                    <!-- <SearchAnimation placeholder="Search name" v-model="search">
                        <template #search>
                            <svg width="18px" height="18px" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M17 17L22 22M19.5 10.75C19.5 15.5825 15.5825 19.5 10.75 19.5C5.91751 19.5 2 15.5825 2 10.75C2 5.91751 5.91751 2 10.75 2C15.5825 2 19.5 5.91751 19.5 10.75Z" stroke="#000000" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </template>

                        <template #back>
                            <ArrowLeft :size="18"/>
                        </template>
                    </SearchAnimation> -->
                </div>
                <form action="" @submit.prevent="filter" class="flex items-center justify-start gap-x-2 flex-wrap font-second">
                    <input type="date" name="" v-model="from" id="" class="rounded-lg border-2 border-slate-300 active:border-sky-500 active:ring-sky-300">
                    <span>-</span>
                    <input type="date" name="" v-model="to" id="" class="rounded-lg border-2 border-slate-300 active:border-sky-500 active:ring-sky-300">
                    <button type="submit" class="flex items-center justify-center gap-2 rounded-xl bg-emerald-400 px-5 py-1 text-white shadow-md transition-all duration-300 active:scale-95">
                        <Funnel size="15" />
                        Filter
                    </button>
                    <button type="button" @click="clear" class="flex items-center justify-center gap-2 rounded-xl bg-slate-500 px-5 py-1 text-white shadow-md transition-all duration-300 active:scale-95">
                        <RotateCcw size="15" />
                        Reset
                    </button>
                </form>
            </div>
        </section>

        <section>
            <template v-if="loading">
                <LoadingPrimary />
            </template>
            <template v-else>
                <template v-if="reports?.length > 0">
                    <div class="space-y-2">
                        <Card v-for="report in reports" :report="report" />
                    </div>
                </template>
                <template v-else>
                    <p class="text-center font-primary tex-md text-red-500">No Pool Report available.</p>
                </template>
            </template>
        </section>
        
        <section class="mt-6">
            <PaginationNumber :pagination="pagination" :name="'Pool Reports'" @next="next" @page="page" @prev="prev" />
        </section>
    </AuthenticatedLayout>
</template>

<style scoped>

</style>