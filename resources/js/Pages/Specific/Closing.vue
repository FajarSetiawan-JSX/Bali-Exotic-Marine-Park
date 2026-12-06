<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import { onMounted, ref, watch } from 'vue';
import { eror, succes } from '@/Helper/Toast';
import axios from 'axios';
import { usePage } from '@inertiajs/vue3';
import { Calendar, CircleCheck, Clock, ChevronDown, CircleDot, SquarePen, Check, Shield, X, Pen, Image, ArrowLeft, Funnel, RotateCcw, Type } from 'lucide-vue-next'
import PaginationNumber from '@/Components/PaginationNumber.vue';
import { useCounter } from '@/Helper/counter';
import LoadingPrimary from '@/Components/Layout/LoadingPrimary.vue';
import vSelect from 'vue-select';
import 'vue-select/dist/vue-select.css';
import SearchAnimation from '@/Components/SearchAnimation.vue';
import { formatDateTime } from '@/Helper/FormatDateTime';
import { computed } from 'vue';
import FullScreenLoading from '@/Components/FullScreenLoading.vue';

const user = usePage().props?.auth;
const props = defineProps(['divisionpositions', 'total', 'acknowledged', 'unacknowledged', 'aproved', 'unaproved']);
const open = ref(true)
const loadingsecond = ref(false);
const filterposition = ref('');
const filteracknowledged = ref('');
const filterapprove = ref('');
const counttotal = useCounter();
const countnormal = useCounter();
const countincident = useCounter();
const reports = ref([]);
const search = ref('');
const openMenu = ref(null);
const pagination = ref({});
const loading = ref(false);
const from = ref('');
const to = ref('');
async function get(page = 1) {
    try{
        loading.value = true;
        const response = await axios.get(route('specific.closing.gear.index'), {
            params: {
                page: page,
                position: filterposition.value?.id ?? '',
                approve: filterapprove.value ?? '',
                acknowledged: filteracknowledged.value ?? '',
                from: from.value,
                to: to.value,
            }
        });
        console.log(response?.data?.data ?? [])
        reports.value = response?.data?.data ?? [];
        pagination.value = response?.data?.meta ?? {};
    }catch(error){
        eror(error?.response?.status, error?.response?.data?.message);
    }finally{
        loading.value = false;
    }
}
async function acknowledged(id) {
    try{
        loadingsecond.value = true;
        const response = await axios.patch(route('specific.closing.gear.acknowledged', id));
        const data = reports?.value?.find((item) => {
            return item?.id == id
        })
        data.acknowledged = true;
        succes('Success', 'Success mark as acknowledged')
    }catch(error){
        eror(error?.response?.status, error?.response?.data?.message);
    }finally{
        loadingsecond.value = false;
    }
}
async function approved(id, value) {
    try{
        loadingsecond.value = true;
        const response = await axios.post(route('specific.closing.gear.approval', id), {
            value: value
        });
        succes('Success', `Success mark as ${value == true ? 'Approve' : 'Reject'}`)
        const data = reports?.value?.find((item) => {
            return item?.id == id
        })
        data.approve = value;
    }catch(error){
        console.log(error?.response?.data);
        eror(error?.response?.status, error?.response?.data?.message);
    }finally{
        loadingsecond.value = false;
    }
}
const progress = (data)=>{
    let total = data?.questions?.length
    let answer = data?.questions?.filter((question)=>question?.answer != null).length
    return Math.round((answer / total)*100)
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
watch(() => filterposition.value, (newfilter) => {
    if(newfilter != ''){
        return get();
    };
    return get();
});
watch(() => filterapprove.value, (filter) => {
    if(filter != ''){
        return get();
    };
    return get();
});
watch(() => filteracknowledged.value, (filter) => {
    if(filter != ''){
        return get();
    };
    return get();
});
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
function toggleMenu(id) {
    openMenu.value = openMenu.value === id ? null : id;
}
onMounted(()=>{
    get()
    counttotal.start(props?.total);
    countnormal.start(props?.normal);
    countincident.start(props?.incident);
})
</script>

<template>
    <Head title="Closing Gear Check" />
    <AuthenticatedLayout>
        <template #header>
            <h1 class="font-semibold">Closing Gear Check</h1>
        </template>

        <section class="w-full mx-auto mb-6">
            <div data-aos="fade-down" class="flex flex-wrap items-start justify-between gap-3">
                <div>
                    <h2 class="text-xl font-extrabold text-slate-900 sm:text-2xl">Daily Closing Gear Check</h2>
                    <p class="mt-1 text-xs text-slate-500 sm:text-sm">Daily equipment inspection log for multimedia requirements following activities.</p>
                </div>
                <span class="flex items-center gap-2 rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 shadow-sm">
                    <i class="size-2 rounded-full bg-emerald-500" />Latest report at
                </span>
            </div>

            <!-- Stats -->
            <div data-aos="fade-up" data-aos-delay="150" class="mt-4 grid grid-cols-2 gap-5 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:grid-cols-3 sm:p-5 lg:grid-cols-5 lg:gap-0 lg:divide-x lg:divide-slate-200">
                <div class="lg:pr-5">
                    <p class="text-xs font-bold uppercase text-slate-500">Total Reports</p>
                    <p class="mt-2 text-2xl font-extrabold text-slate-900 sm:text-3xl">{{ props?.total }} <span class="text-xs font-medium text-slate-400">reports</span></p>
                </div>

                <div class="lg:px-5">
                    <p class="text-xs font-bold uppercase text-slate-500">Acknowledged</p>
                    <p class="mt-2 flex items-center gap-2 text-2xl font-extrabold text-slate-900 sm:text-3xl">{{ props?.acknowledged }} <span class="rounded border border-emerald-200 bg-emerald-50 px-1.5 py-0.5 text-xs font-bold text-emerald-600">64%</span></p>
                </div>

                <div class="lg:px-5">
                    <p class="text-xs font-bold uppercase text-slate-500">Approved</p>
                    <p class="mt-2 flex items-center gap-2 text-2xl font-extrabold text-slate-900 sm:text-3xl">{{ props?.aproved }} <span class="rounded border border-cyan-200 bg-cyan-50 px-1.5 py-0.5 text-xs font-bold text-cyan-600">57%</span></p>
                    <p v-if="user?.supervisor" class="mt-1 text-xs text-slate-400">By {{ user?.supervisor }}</p>
                </div>

                <div class="lg:px-5">
                    <p class="text-xs font-bold uppercase text-slate-500">Waiting Approval</p>
                    <p class="mt-2 flex items-center gap-2 text-2xl font-extrabold text-orange-500 sm:text-3xl">{{props?.unaproved}} <span class="rounded border border-amber-200 bg-amber-50 px-1.5 py-0.5 text-xs font-bold text-amber-600">Pending</span></p>
                    <p class="mt-1 text-xs text-slate-400">Action required</p>
                </div>

                <div class="lg:pl-5">
                    <p class="text-xs font-bold uppercase text-slate-500">Waiting Ack</p>
                    <p class="mt-2 flex items-center gap-2 text-2xl font-extrabold text-purple-600 sm:text-3xl">{{ props?.acknowledged }} <span class="rounded border border-purple-200 bg-purple-50 px-1.5 py-0.5 text-xs font-bold text-purple-600">In Review</span></p>
                    <p class="mt-1 text-xs text-slate-400">Requires check</p>
                </div>
            </div>
        </section>

        <section class="my-3 bg-white p-3 rounded-t-lg space-y-3 font-second">
            <div class="flex items-center justify-between gap-3 flex-wrap">
                <form action="" @submit.prevent="filter" class="flex items-center justify-start gap-3 flex-wrap">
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
                <h1 class="text-xl font-second font-semibold hidden xl:flex items-center justify-start gap-x-2">Report lists</h1>
            </div>
            <template v-if="user?.level == 2">
                <div class="flex items-center justify-between flex-wrap gap-3">
                    <SearchAnimation placeholder="Search officer" v-model="search">
                        <template #search>
                            <svg width="18px" height="18px" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M17 17L22 22M19.5 10.75C19.5 15.5825 15.5825 19.5 10.75 19.5C5.91751 19.5 2 15.5825 2 10.75C2 5.91751 5.91751 2 10.75 2C15.5825 2 19.5 5.91751 19.5 10.75Z" stroke="#000000" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </template>

                        <template #back>
                            <ArrowLeft :size="18"/>
                        </template>
                    </SearchAnimation>
                    <div class="flex items-center justify-start gap-3 flex-wrap">
                        <vSelect v-model="filterposition" :options="props?.divisionpositions" label="name" class="division-select" placeholder="All Position" />
                        <vSelect v-model="filteracknowledged" :options="['acknowledged', 'waiting']" class="division-select" placeholder="Status Acknowledged" />
                    </div>
                </div>
            </template>
            <template v-if="user?.level == 3 && user?.role == 'Head'">
                <div class="flex items-center justify-between flex-wrap gap-3">
                    <SearchAnimation placeholder="Search officer" v-model="search">
                        <template #search>
                            <svg width="18px" height="18px" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M17 17L22 22M19.5 10.75C19.5 15.5825 15.5825 19.5 10.75 19.5C5.91751 19.5 2 15.5825 2 10.75C2 5.91751 5.91751 2 10.75 2C15.5825 2 19.5 5.91751 19.5 10.75Z" stroke="#000000" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </template>

                        <template #back>
                            <ArrowLeft :size="18"/>
                        </template>
                    </SearchAnimation>
                    <div class="flex items-center justify-start gap-3 flex-wrap">
                        <vSelect v-model="filterapprove" :options="['approve', 'reject']" class="division-select" placeholder="Status Approval" />
                    </div>
                </div>
            </template>
            <template v-if="user?.level == 3 && user?.role != 'Head'">
                <div class="flex items-center justify-start flex-wrap gap-3">
                    <vSelect v-model="status" :options="['approve', 'reject', 'waiting']" class="division-select" placeholder="Status Approval" />
                    <vSelect v-model="status" :options="['acknowledged', 'waiting']" class="division-select" placeholder="Status Acknowledged" />
                </div>
            </template>
        </section>

        <section class="space-y-3">
            <template v-if="loading">
                <LoadingPrimary />
            </template>
            <template v-else>
                <template v-if="reports?.length > 0">
                    <section v-for="(incident, index) in reports" :key="index" class="w-full mx-auto overflow-hidden rounded-2xl border border-slate-200 bg-gradient-to-br from-white via-white to-sky-50 shadow-sm">
                        <div class="space-y-0.5 p-4 sm:p-5">
                            <div class="flex items-start justify-between gap-3">
                                <div class="grid gap-2">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="rounded-md border border-slate-200 bg-slate-100 px-2 py-1 font-mono text-xs font-bold text-slate-700">{{ (pagination.current_page - 1) * pagination.per_page + index + 1 }}</span>
                                        <span class="flex items-center gap-1 text-xs text-slate-600">{{ incident?.author?.division }}</span>
                                        <span v-if="incident?.revised" class="flex items-center gap-1 rounded-full border border-slate-100 bg-slate-100 px-2 py-0.5 text-xs font-semibold text-slate-700"><Pen class="size-3.5" />latest revised at {{ formatDateTime(incident?.revised_at) }}</span>
                                        <span v-if="incident?.acknowledged" class="flex items-center gap-1 rounded-full border border-emerald-200 bg-emerald-100 px-2 py-0.5 text-xs font-semibold text-emerald-700"><CircleCheck class="size-3.5" />Acknowledged at {{ formatDateTime(incident?.on) }}</span>
                                        <span v-if="incident?.approve" class="flex items-center gap-1 rounded-full border border-sky-200 bg-sky-100 px-2 py-0.5 text-xs font-semibold text-sky-700"><Clock class="size-3.5" />Approved at {{ formatDateTime(incident?.approve_at) }}</span>
                                    </div>
                                    <p class="flex flex-wrap items-center gap-1.5 text-xs text-slate-500">
                                        Officer 
                                        <b class="text-slate-800">{{ incident?.author?.name }}</b>
                                    </p>
                                </div>
                                <button type="button" class="grid size-9 shrink-0 place-items-center rounded-lg border border-slate-200 bg-white text-slate-600 hover:bg-slate-50" :aria-expanded="openMenu === index" @click="toggleMenu(index)">
                                    <ChevronDown class="size-4 transition-transform duration-300" :class="{ 'rotate-180': openMenu === index }" />
                                </button>
                            </div>
                            <div>
                                <p class="text-right text-slate-500 text-xs">Progress</p>
                                <div class="w-full">
                                    <div :style="{width: `${progress(incident)}%`}" class="h-1 rounded-full bg-sky-400" />
                                </div>
                            </div>
                        </div>
                        <!-- Dropdown -->
                        <Transition enter-active-class="transition-all duration-300 ease-out" leave-active-class="transition-all duration-300 ease-in" enter-from-class="!grid-rows-[0fr] opacity-0" leave-to-class="!grid-rows-[0fr] opacity-0">
                            <div v-if="openMenu === index" class="grid grid-rows-[1fr] opacity-100 transition-all duration-300 ease-in-out">
                                <div class="overflow-hidden">
                                    <div class="border-t border-slate-200 bg-slate-50 p-4 space-y-4">
                                        <template v-if="incident?.questions?.length > 0">
                                            <template v-for="(question, idx) in incident?.questions">
                                                <template v-if="question?.type == 'Checklist'">
                                                    <div class="rounded-2xl border border-slate-200 bg-white p-4">
                                                        <div class="mb-3 flex items-center gap-2 text-xs text-slate-500">
                                                            <span class="flex size-5 items-center justify-center rounded-full bg-slate-900 font-semibold text-teal-400">{{ idx + 1 }}</span>
                                                            <CircleDot class="size-3.5" />{{ question?.question }}
                                                        </div>
                                                        <template v-if="question?.answer != null">
                                                            <template v-if="question?.answer == true">
                                                                <div class="flex flex-wrap gap-2 text-sm">
                                                                    <span class="flex items-center gap-2 rounded-full border border-teal-300 bg-teal-50 px-3 py-1.5 font-semibold text-slate-900"><i class="size-3 rounded-full bg-teal-400" />Normal</span>
                                                                    <span class="flex items-center gap-2 rounded-full border border-slate-200 px-3 py-1.5 text-slate-500"><i class="size-3 rounded-full border border-slate-300" />Abnormal</span>
                                                                </div>
                                                            </template>
                                                            <template v-else>
                                                                <div class="flex flex-wrap gap-2 text-sm">
                                                                    <span class="flex items-center gap-2 rounded-full border border-slate-200 px-3 py-1.5 text-slate-500"><i class="size-3 rounded-full border border-slate-300" />Normal</span>
                                                                    <span class="flex items-center gap-2 rounded-full border border-red-300 bg-red-50 px-3 py-1.5 font-semibold text-slate-900"><i class="size-3 rounded-full bg-red-400" />Abnormal</span>
                                                                </div>
                                                            </template>
                                                        </template>
                                                        <template v-else>
                                                            <div class="flex flex-wrap gap-2 text-sm">
                                                                <span class="flex items-center gap-2 rounded-full border border-slate-200 px-3 py-1.5 text-slate-500"><i class="size-3 rounded-full border border-slate-300" />Normal</span>
                                                                <span class="flex items-center gap-2 rounded-full border border-slate-200 px-3 py-1.5 text-slate-500"><i class="size-3 rounded-full border border-slate-300" />Abnormal</span>
                                                            </div>
                                                        </template>
                                                    </div>
                                                </template>
                                                <template v-else-if="question?.type == 'Text'">
                                                    <div :class="!question.reference ? 'border-slate-200 bg-white' : 'border-red-200 bg-red-50'" class="rounded-2xl border p-4">
                                                        <div class="mb-3 flex items-center gap-2 text-xs text-slate-500">
                                                            <span class="flex size-5 items-center justify-center rounded-full bg-slate-900 font-semibold text-teal-400">{{ idx + 1 }}</span>
                                                            <Type class="size-3.5" />{{ question?.question }}
                                                        </div>
                                                        <p v-if="question?.answer" class="rounded-xl bg-slate-100 p-3 text-sm text-slate-900">{{ question?.answer }}</p>
                                                    </div>
                                                </template>
                                                <template v-else-if="question?.type == 'Upload'">
                                                    <div :class="!question.reference ? 'border-slate-200 bg-white' : 'border-red-200 bg-red-50'" class="rounded-2xl border p-4">
                                                        <div class="mb-3 flex items-center gap-2 text-xs text-slate-500">
                                                            <span class="flex size-5 items-center justify-center rounded-full bg-slate-900 font-semibold text-teal-400">{{ idx + 1 }}</span>
                                                            <Image class="size-3.5" />{{ question?.question }}
                                                        </div>
                                                        <img v-if="question?.answer" :src="`storage/${question?.answer}`" alt="Answer" class="h-28 w-40 rounded-xl object-cover" />
                                                    </div>
                                                </template>
                                                <template v-else />
                                            </template>
                                        </template>
                                        <div class="grid gap-3 border-t border-slate-200 pt-4 lg:grid-cols-[1fr_auto] lg:items-center">
                                            <span class="flex items-center gap-1 text-xs text-slate-600"><Calendar class="size-3.5" />{{ incident?.date }}<span class="text-slate-400">({{ incident?.author?.shift }})</span></span>
                                            <div class="flex flex-wrap items-center gap-2">
                                                <template v-if="user?.level == 2 && !incident?.acknowledged">
                                                    <form action="" @submit.prevent="acknowledged(incident?.id)">
                                                        <button type="submit" class="flex items-center gap-1.5 rounded-lg border border-emerald-300 bg-emerald-50 px-3 py-1.5 text-xs font-semibold text-emerald-700 hover:bg-emerald-100"><Check class="size-3.5" />Acknowledge</button>
                                                    </form>
                                                </template>
                                                <template v-if="user?.level == 3">
                                                    <templete v-if="user?.role == 'Head'">
                                                        <form v-if="!incident?.approve" class="flex items-center justify-start gap-1 flex-wrap">
                                                            <button type="submit" @click="approved(incident?.id, true)" class="flex items-center gap-1.5 rounded-lg bg-cyan-700 px-3 py-1.5 text-xs font-semibold text-white hover:bg-cyan-800"><Shield class="size-3.5" />Approve</button>
                                                            <button type="submit" @click="approved(incident?.id, false)" class="flex items-center gap-1.5 rounded-lg border border-rose-300 bg-rose-50 px-3 py-1.5 text-xs font-semibold text-rose-600 hover:bg-rose-100"><X class="size-3.5" />Reject</button>
                                                        </form>
                                                    </templete>
                                                    <template v-else>
                                                        <Link v-if="!incident?.acknowledged && incident?.approve != true" :href="route('daily.closing.gear.check.edit', incident?.id)" class="flex items-center gap-1.5 rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                                                            <SquarePen class="size-3.5" />Edit
                                                        </Link>
                                                    </template>
                                                </template>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </Transition>
                    </section>
                </template>
                <template v-else>
                    <p class="text-center font-primary tex-md text-red-500">No Report available.</p>
                </template>
            </template>
        </section>

        <section class="mt-6">
            <PaginationNumber :pagination="pagination" :name="'Closing Gear Checks'" @next="next" @page="page" @prev="prev" />
        </section>
        <FullScreenLoading v-if="loadingsecond">
            <LoadingPrimary />
        </FullScreenLoading>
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