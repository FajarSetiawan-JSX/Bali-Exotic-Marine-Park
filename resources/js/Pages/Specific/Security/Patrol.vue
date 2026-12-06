<script setup>
import SearchAnimation from '@/Components/SearchAnimation.vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import { onMounted, ref, watch } from 'vue';
import { ArrowLeft, ClipboardList, TriangleAlert, ShieldCheck, Funnel, RotateCcw, Info, Check, X, Pencil, Trash2 } from 'lucide-vue-next';
import { eror, succes } from '@/Helper/Toast';
import axios from 'axios';
import { usePage } from '@inertiajs/vue3';
import { onBeforeUnmount } from 'vue';
import PaginationNumber from '@/Components/PaginationNumber.vue';
import LoadingPrimary from '@/Components/Layout/LoadingPrimary.vue';
import { formatTime } from '@/Helper/FormatTime';
import SearchLoad from '@/Components/SearchLoad.vue';
import { computed } from 'vue';
import { formatDateTime } from '@/Helper/FormatDateTime';

const user = usePage().props?.auth;
const props = defineProps(['patrols', 'area']);
const openMenu = ref(null);
const pagination = ref({});
const answered = ref(0);
const from = ref('');
const to = ref('');
const reports = ref([]);
const record = ref({});
const search = ref('');
const loading = ref(false);
async function get(page = 1) {
    try{
        loading.value = true;
        const response = await axios.get(route('specific.patrol.index'), {
            params: {
                page: page,
                search: search.value,
                from: from.value,
                to: to.value
            }
        });
        reports.value = response?.data?.data ?? [];
        pagination.value = response?.data?.meta ?? {};
    }catch(error){
        eror(error?.response?.status, error?.response?.data?.message);
    }finally{
        loading.value = false;
    }
}
const totalcase = computed(()=>{
    let total = 0;
    let nocase = 0;
    props?.patrols?.forEach(element => {
        element?.patrolarea?.forEach(e => {
            e.answer.forEach(a => {
                if(a.answer_checklist || a.answer_img || a.answer_text){
                    if(a.question.case == 'Case'){
                        total = total + 1
                    }
                }
                nocase = nocase + 1
            })
        });
    });
    answered.value = nocase
    return total
})
const allindex = computed(() => {
    return props?.patrols?.reduce((total, element) =>
        total + (element?.patrolarea?.reduce((sum, area) =>
            sum + (area?.answer?.length ?? 0), 0) ?? 0), 0) ?? 0;
});
const allpatrol= computed(()=>{
    return props?.patrols?.length * props?.area
})
const donepatrol= computed(()=>{
    let done = 0
    props?.patrols?.forEach(element => {
        done = done + element?.patrolarea?.length
    });
    return done
})
const totalindex = computed(()=>{
    const answer = answered?.value ?? 0
    const cases = totalcase?.value ?? 0
    const all = allindex?.value ?? 0
    const hasil = Math.round(((answer - cases) / all) * 100)
    return hasil > 0 ? hasil : 0
})
const qualify =computed(()=>{
    return totalindex.value >= 80 ? 'Good' : totalindex.value < 80 && totalindex.value >= 60 ? 'Fair' : 'Poor'
})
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
function toggleMenu(id) {
    openMenu.value = openMenu.value === id ? null : id;
}
function closeMenu() {
    openMenu.value = null;
}
const handleClickOutside = () => {
    closeMenu()
}
onMounted(()=>{
    get();
    document.addEventListener('click', handleClickOutside)
    console.log(user);
})
onBeforeUnmount(() => {
    document.removeEventListener('click', handleClickOutside)
})
</script>

<template>
    <Head title="Patrols" />
    <AuthenticatedLayout>
        <template #header>
            <h1 class="font-semibold">Patrol</h1>
        </template>

        <section class="grid grid-cols-1 gap-5 md:grid-cols-2 lg:grid-cols-3 font-primary">
            <div class="w-full rounded-xl border border-slate-200 border-t-[3px] border-t-blue-500 bg-white p-4 shadow-sm font-second">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="text-sm font-semibold uppercase tracking-wide text-slate-400">
                            Total Patrol Today
                        </p>

                        <div class="mt-1 flex items-baseline gap-2">
                            <span class="text-xl font-bold text-slate-900">
                                {{ props?.patrols?.length }}
                            </span>

                            <span class="text-sm font-medium text-slate-500">
                                Patrol Routine
                            </span>
                        </div>
                    </div>
                    <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-cyan-50 text-cyan-500">
                        <ClipboardList :size="15" :stroke-width="2" />
                    </div>
                </div>
                <div class="my-3 border-t border-slate-100"/>

                <div class="flex flex-wrap gap-2">
                    <span class="rounded-md border border-emerald-100 bg-emerald-50 px-2 py-1 text-[9px] font-semibold text-emerald-600">
                        ✓ {{ donepatrol }} / {{ allpatrol }} Done
                    </span>

                    <span class="rounded-md border border-blue-100 bg-blue-50 px-2 py-1 text-[9px] font-semibold text-blue-600">
                        {{ allpatrol - donepatrol }} Coming up
                    </span>
                </div>
            </div>

            <div class="w-full rounded-xl border border-slate-200 border-t-[3px] border-t-rose-500 bg-white p-4 shadow-sm font-second">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="text-sm font-semibold uppercase tracking-wide text-slate-400">
                            Total Case Today
                        </p>

                        <div class="mt-1 flex items-baseline gap-2">
                            <span class="text-xl font-bold text-rose-500">
                                {{ totalcase }}
                            </span>
                        </div>
                    </div>

                    <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-rose-50 text-rose-500">
                        <TriangleAlert :size="15" :stroke-width="2" />
                    </div>
                </div>
                <div class="my-3 border-t border-slate-100"/>
            </div>

            <div class="w-full rounded-xl border border-slate-200 border-t-[3px] border-t-teal-400 bg-white p-4 shadow-sm font-second">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="text-sm font-semibold uppercase tracking-wide text-slate-400">
                            Security Index Today
                        </p>

                        <div class="mt-1 flex items-baseline gap-2">
                            <span class="text-xl font-bold text-emerald-600">
                                {{ totalindex }}%
                            </span>

                            <span class="text-sm font-medium text-emerald-600">
                                {{ qualify }}
                            </span>
                        </div>
                    </div>
                    <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-emerald-50 text-emerald-500">
                        <ShieldCheck :size="15" :stroke-width="2" />
                    </div>
                </div>
                <div class="my-3 border-t border-slate-100"/>
            </div>
        </section>

        <section class="my-3.5 relative overflow-visible bg-white">
            <div class="flex items-center justify-between flex-wrap gap-3 bg-white p-3 rounded-t-lg">
                <SearchLoad v-model="search" :placeholder="'Search name'" class="w-sm hidden md:block" />
                <form action="" @submit.prevent="filter" class="flex items-center justify-start gap-x-2 flex-wrap font-second gap-y-2">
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
            <div class="overflow-x-auto bg-white mb-4">
                <table class="w-full text-sm text-left text-gray-500">
                    <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                        <tr>
                            <th scope="col" class="px-4 py-4">No</th>
                            <th scope="col" class="px-4 py-3">Date Shift</th>
                            <th scope="col" class="px-4 py-3">Officer</th>
                            <th scope="col" class="px-4 py-3">Areas Checked</th>
                            <th scope="col" class="px-4 py-3">Total Case</th>
                            <th scope="col" class="px-4 py-3">Acknowledged</th>
                            <th scope="col" class="px-4 py-3">Approval</th>
                            <th scope="col" class="px-4 py-3">
                                <span class="sr-only">Actions</span>
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <template v-if="loading">
                            <tr>
                                <td colspan="7">
                                    <div class="my-5">
                                        <LoadingPrimary />
                                    </div>
                                </td>
                            </tr>
                        </template>
                        <template v-else>
                            <template v-if="reports?.length > 0">
                                <tr v-for="(report, index) in reports" :key="report?.id" class="border-b">
                                    <th scope="row" class="px-4 py-3 font-medium text-gray-900 whitespace-nowrap">{{ (pagination.current_page - 1) * pagination.per_page + index + 1 }}</th>
                                    <td class="px-4 py-3"><span class="block text-slate-800">{{ report?.date }}</span>{{ report?.shift }}</td>
                                    <td class="px-4 py-3">{{ report?.officer }}</td>
                                    <td class="px-4 py-3">{{ report?.checked_total }} / {{ props.area }}</td>
                                    <td class="px-4 py-3">{{ report?.case }}</td>
                                    <td class="px-4 py-3">{{ report?.acknowledged ? formatDateTime(report?.at) : '' }}</td>
                                    <td class="px-4 py-3"></td>
                                    <td class="px-4 py-3 flex items-center justify-end [anchor-scope:--menu]">
                                        <button @click.stop="toggleMenu(report?.id)" class="[anchor-name:--menu] inline-flex items-center text-sm font-medium hover:bg-gray-100 p-1.5 text-center text-gray-500 hover:text-gray-800 rounded-lg focus:outline-none" type="button">
                                            <svg class="w-5 h-5" aria-hidden="true" fill="currentColor" viewbox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M6 10a2 2 0 11-4 0 2 2 0 014 0zM12 10a2 2 0 11-4 0 2 2 0 014 0zM16 12a2 2 0 100-4 2 2 0 000 4z" />
                                            </svg>
                                        </button>
                                        <div v-if="openMenu === report?.id" @click.stop class="fixed z-50 w-44 bg-white rounded shadow divide-y divide-gray-100 [position-anchor:--menu] [position-area:bottom_span-left] [position-try-fallbacks:flip-block]">
                                            <ul class="py-1 text-sm">
                                                <li>
                                                    <Link :href="route('daily.patrol.preview', report?.id)" class="flex w-full items-center gap-3 px-4 py-3 text-sm text-emerald-500 hover:bg-emerald-50">
                                                        <Info :size="16"/>
                                                        Detail
                                                    </Link>
                                                </li>
                                                <template v-if="user?.level == 2">
                                                    <li>
                                                        <button type="button" class="flex w-full items-center gap-3 px-4 py-3 text-sm text-red-500 hover:bg-red-50">
                                                            <Check :size="16"/>
                                                            Acknowledged
                                                        </button>
                                                    </li>
                                                </template>
                                                <template v-if="user?.level == 3 && report?.user_id == user?.user?.id && !report?.acknowledged">
                                                    <li v-if="report?.approval == null || report?.approval == false">
                                                        <Link :href="route('daily.patrol.edit', report?.id)" class="flex w-full items-center gap-3 px-4 py-3 text-sm hover:bg-slate-50">
                                                            <Pencil :size="16"/>
                                                            Edit
                                                        </Link>
                                                    </li>
                                                </template>
                                            </ul>
                                        </div>
                                    </td>
                                </tr>
                            </template>
                            <template v-else>
                                <tr>
                                    <td colspan="7">
                                        <p class="text-center font-primary tex-md text-red-500 py-2">No Patrol report available.</p>
                                    </td>
                                </tr>
                            </template>
                        </template>
                    </tbody>
                </table>
            </div>
        </section>

        <section class="mt-6">
            <PaginationNumber :pagination="pagination" :name="'Patrols'" @next="next" @page="page" @prev="prev" />
        </section>

    </AuthenticatedLayout>
</template>

