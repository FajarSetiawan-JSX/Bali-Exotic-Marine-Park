<script setup>
import LoadingPrimary from '@/Components/Layout/LoadingPrimary.vue';
import PaginationNumber from '@/Components/PaginationNumber.vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';
import { onMounted, ref } from 'vue';
import { watch } from 'vue';
import { eror, succes } from '@/Helper/Toast';
import axios from 'axios';
import SearchAnimation from '@/Components/SearchAnimation.vue';
import { Send, Plus, ArrowLeft, Funnel, RotateCcw, SquarePen, Trash, Eye } from 'lucide-vue-next';
import { formatDateTime } from '@/Helper/FormatDateTime';
import { usePage } from '@inertiajs/vue3';

const user = usePage().props?.auth;
const search = ref('');
const pagination = ref({});
const logs = ref([]);
const from = ref('');
const to = ref('');
const loading = ref(false);
async function get(page = 1) {
    try{
        loading.value = true;
        const response = await axios.get(route('user.show.history', user?.user?.id), {
            params: {
                page: page,
                search: search.value,
                from: from.value,
                to: to.value
            }
        });
        logs.value = response.data.data ?? [];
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
watch(()=>search.value, (newsearch)=>{
    if(newsearch){
        setTimeout(() => {
            get()
        }, 1000);
    }
},{ immediate: true });
onMounted(()=>{
    get();
})
</script>

<template>
    <Head title="History" />
    <AuthenticatedLayout>
        <template #header>
            <h1 class="font-semibold">History</h1>
        </template>

        <h1 class="text-lg md:text-2xl font-second text-slate-900 font-semibold">History of all activities</h1>
        <p class="text-xs sm:text-sm font-second text-slate-500">All activities recorded in the system.</p>

        <section class="my-3.5 relative overflow-visible">
            <div class="flex items-center justify-between flex-wrap gap-3 bg-white p-3 rounded-t-lg">
                <div class="flex items-center justify-start gap-x-3">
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
            <div class="overflow-x-scroll bg-white mb-4">
                <table class="w-full text-sm text-left text-gray-500">
                    <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                        <tr>
                            <th scope="col" class="px-4 py-4">No</th>
                            <th scope="col" class="px-4 py-3">Date</th>
                            <th scope="col" class="px-4 py-3">Activity</th>
                            <th scope="col" class="px-4 py-3"></th>
                            <th scope="col" class="px-4 py-3"></th>
                            <th scope="col" class="px-4 py-3"></th>
                        </tr>
                    </thead>
                    <tbody>
                        <template v-if="loading">
                            <tr>
                                <td colspan="6">
                                    <div class="my-5">
                                        <LoadingPrimary />
                                    </div>
                                </td>
                            </tr>
                        </template>
                        <template v-else>
                            <template v-if="logs.length > 0">
                                <tr v-for="(log, index) in logs" :key="log?.id" class="border-b">
                                    <th scope="row" class="px-4 py-3 font-medium text-gray-900 whitespace-nowrap">{{ (pagination.current_page - 1) * pagination.per_page + index + 1 }}</th>
                                    <td class="px-4 py-3">{{ formatDateTime(log?.date) }}</td>
                                    <td class="px-4 py-3">{{ log?.activity }}</td>
                                </tr>
                            </template>
                            <template v-else>
                                <tr>
                                    <td colspan="6">
                                        <p class="text-center font-primary tex-md text-red-500">No Logs available.</p>
                                    </td>
                                </tr>
                            </template>
                        </template>
                    </tbody>
                </table>
            </div>
        </section>

        <section class="mt-6">
            <PaginationNumber :pagination="pagination" :name="'Logs'" @next="next" @page="page" @prev="prev" />
        </section>
    </AuthenticatedLayout>
</template>