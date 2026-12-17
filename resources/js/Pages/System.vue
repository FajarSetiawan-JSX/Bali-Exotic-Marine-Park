<script setup>
import LoadingPrimary from '@/Components/Layout/LoadingPrimary.vue';
import PaginationNumber from '@/Components/PaginationNumber.vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';
import { CircleAlert, CircleCheck, Clock, ListOrdered, RefreshCw } from 'lucide-vue-next';
import { onMounted, ref, computed } from 'vue';
import axios from 'axios';
import { eror } from '@/Helper/Toast';

const loading = ref(false);
const datas = ref([]);
const pagination = ref({});
const total = computed(() => datas.value?.length);
const pending = computed(() => datas.value?.filter(q => q.status === 'pending').length);
const completed = computed(() => datas.value?.filter(q => q.status === 'completed').length);
const failed = computed(() => datas.value?.filter(q => q.status === 'failed').length);
const persentase = computed(() => {
    if(total.value > 0){
        return Math.round((completed.value / total.value) * 100)
    }else{
        return 0
    }
})
async function get(page = 1){
    try {
        loading.value = true
        const response = await axios.get(route('super.admin.system.index'), {
            params: {
                page: page
            }
        })
        datas.value = response.data.data
        pagination.value = response.data.meta
    } catch (error) {
        console.log(error.response);
        eror(error?.response?.status, error?.response?.data?.message);
    } finally {
        loading.value = false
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
onMounted(()=>{
    get()
})
</script>

<template>
    <Head title="System" />
    <AuthenticatedLayout>
        <template #header>
            <h1 class="font-semibold">System</h1>
        </template>

        <section class="mx-auto w-full space-y-6 bg-slate-50">
            <Transition appear enter-active-class="transition duration-500" enter-from-class="opacity-0 -translate-y-4" enter-to-class="opacity-100 translate-y-0">
                <header class="flex flex-wrap items-start justify-between gap-4">
                    <div class="space-y-1">
                        <div class="flex flex-wrap items-center gap-3">
                            <h1 class="text-xl font-bold text-slate-900">Queue Monitor</h1>
                        </div>
                        <p class="text-sm text-slate-500">Monitor today’s job queues in the running system, as well as worker status and execution logs, in real time.</p>
                    </div>
                    <div class="flex gap-2">
                        <button type="button" @click="get()" class="flex items-center gap-2 rounded-lg bg-blue-950 px-4 py-2 text-sm font-medium text-white hover:bg-blue-900 active:scale-95 transition-all duration-300"><RefreshCw class="size-4" /> Refresh Queue</button>
                    </div>
                </header>
            </Transition>

            <TransitionGroup appear tag="div" class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4" enter-active-class="transition duration-500" enter-from-class="opacity-0 translate-y-4" enter-to-class="opacity-100 translate-y-0">
                <article key="total" class="space-y-3 rounded-xl border border-slate-200 bg-white p-4">
                    <div class="flex items-center justify-between">
                        <span class="text-sm font-semibold text-blue-700">Total</span>
                        <span class="grid size-8 place-items-center rounded-lg bg-blue-100 text-blue-700"><RefreshCw class="size-4" /></span>
                    </div>
                    <div class="flex items-end justify-between gap-2"><span class="text-xl font-bold text-slate-900">{{ total }}</span></div>
                </article>

                <article key="pending" style="transition-delay: 100ms" class="space-y-3 rounded-xl border border-slate-200 bg-white p-4">
                    <div class="flex items-center justify-between">
                        <span class="text-sm font-semibold text-amber-700">Pending</span>
                        <span class="grid size-8 place-items-center rounded-lg bg-amber-100 text-amber-700"><Clock class="size-4" /></span>
                    </div>
                    <div class="flex items-end justify-between gap-2"><span class="text-xl font-bold text-slate-900">{{ pending }}</span></div>
                </article>

                <article key="done" style="transition-delay: 200ms" class="space-y-3 rounded-xl border border-slate-200 bg-white p-4">
                    <div class="flex items-center justify-between">
                        <span class="text-sm font-semibold text-green-700">Done</span>
                        <span class="grid size-8 place-items-center rounded-lg bg-green-100 text-green-700"><CircleCheck class="size-4" /></span>
                    </div>
                    <div class="flex items-end justify-between gap-2"><span class="text-xl font-bold text-slate-900">{{ completed }}</span><span class="text-xs text-slate-500">{{ persentase }}% Success</span></div>
                </article>

                <article key="failed" style="transition-delay: 300ms" class="space-y-3 rounded-xl border border-slate-200 bg-white p-4">
                    <div class="flex items-center justify-between">
                        <span class="text-sm font-semibold text-red-700">Failed</span>
                        <span class="grid size-8 place-items-center rounded-lg bg-red-100 text-red-700"><CircleAlert class="size-4" /></span>
                    </div>
                    <div class="flex items-end justify-between gap-2"><span class="text-xl font-bold text-slate-900">{{ failed }}</span></div>
                </article>
            </TransitionGroup>
        </section>

        <h1 class="text-slate-700 text-md xl:text-2xl font-semibold my-5 flex items-center justify-start gap-1"><ListOrdered />Queue List</h1>

        <div class="overflow-x-auto bg-white mb-4">
            <table class="w-full text-sm text-left text-gray-500">
                <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                    <tr>
                        <th scope="col" class="px-4 py-4">No</th>
                        <th scope="col" class="px-4 py-3">Job ID</th>
                        <th scope="col" class="px-4 py-4">Requester</th>
                        <th scope="col" class="px-4 py-3">Task</th>
                        <th scope="col" class="px-4 py-3">Queue</th>
                        <th scope="col" class="px-4 py-3">Action</th>
                        <th scope="col" class="px-4 py-3">Type</th>
                        <th scope="col" class="px-4 py-3">Status</th>
                        <th scope="col" class="px-4 py-3">Started</th>
                        <th scope="col" class="px-4 py-3">Completed</th>
                    </tr>
                </thead>
                <tbody>
                    <template v-if="loading">
                        <tr>
                            <td colspan="10">
                                <div class="my-5">
                                    <LoadingPrimary />
                                </div>
                            </td>
                        </tr>
                    </template>
                    <template v-else>
                        <template v-if="datas.length > 0">
                            <tr v-for="(q, index) in datas" :key="q.id ?? q.job_id" class="border-b">
                                <th scope="row" class="px-4 py-3 font-medium text-gray-900 whitespace-nowrap">{{ (pagination.current_page - 1) * pagination.per_page + index + 1 }}</th>
                                <td class="px-4 py-3">{{ q?.job_id }}</td>
                                <td class="px-4 py-3">{{ q?.user }}</td>
                                <td class="px-4 py-3">{{ q?.name }}</td>
                                <td class="px-4 py-3">{{ q?.queue }}</td>
                                <td class="px-4 py-3">{{ q?.action }}</td>
                                <td class="px-4 py-3">{{ q?.type }}</td>
                                <td class="px-4 py-3">{{ q.status }}</td>
                                <td class="px-4 py-3">{{ q?.started_at }}</td>
                                <td class="px-4 py-3">{{ q?.completed_at }}</td>
                            </tr>
                        </template>
                        <template v-else>
                            <tr>
                                <td colspan="10">
                                    <p class="text-center font-primary text-md text-red-500 my-3">No queue available.</p>
                                </td>
                            </tr>
                        </template>
                    </template>
                </tbody>
            </table>
        </div>

        <section class="mt-6">
            <PaginationNumber :pagination="pagination" :name="'Queue'" @next="next" @page="page" @prev="prev" />
        </section>
    </AuthenticatedLayout>
</template>