<script setup>
import SearchAnimation from '@/Components/SearchAnimation.vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';
import { ref, watch } from 'vue';
import { onMounted } from 'vue';
import { eror, succes } from '@/Helper/Toast';
import axios from 'axios';
import PaginationNumber from '@/Components/PaginationNumber.vue';
import LoadingPrimary from '@/Components/Layout/LoadingPrimary.vue';
import { useCounter } from '@/Helper/counter';
import Update from '@/Components/Layout/Specific/WorkOrder/Update.vue';
import Delete from '@/Components/Layout/Specific/WorkOrder/Delete.vue';
import Confirm from '@/Components/Layout/Specific/WorkOrder/Confirm.vue';
import Reject from '@/Components/Layout/Specific/WorkOrder/Reject.vue';
import { ChevronDown, Check, Wrench, User, ShieldCheck, TriangleAlert, Info, CircleCheck, Camera, Pencil, Trash2, Quote, CircleDot, ClipboardList, FileText, CheckCheck, X, Funnel, ArrowLeft, RotateCcw, Clock } from 'lucide-vue-next'
import { formatDateTime } from '@/Helper/FormatDateTime';
import { usePage } from '@inertiajs/vue3';
import { formatDate } from '@/Helper/FormatDate';
import vSelect from 'vue-select';
import 'vue-select/dist/vue-select.css';
import FullScreenLoading from '@/Components/FullScreenLoading.vue';

const user = usePage().props?.auth;
const open = ref(null);
const props = defineProps(['total', 'confirm', 'reject', 'items', 'divisions', 'facilities']);
const counttotal = useCounter();
const countreject = useCounter();
const countconfirm = useCounter();
const search = ref('');
const filterdivision = ref('');
const modalconfirm = ref(false);
const modalreject = ref(false);
const modalupdate = ref(false);
const modaldelete = ref(false);
const modalacknowledge = ref(false);
const loading = ref(false);
const loadingspv = ref(false);
const workorders = ref([]);
const pagination = ref({});
const from = ref('');
const to = ref('');
const record = ref({});
async function get(page = 1) {
    try{
        loading.value = true;
        const response = await axios.get(route('specific.work.order.index'), {
            params: {
                page: page,
                division: filterdivision.value?.name ?? '',
                from: from.value,
                to: to.value,
            }
        })
        pagination.value = response?.data?.meta ?? {};
        workorders.value = response?.data?.data ?? [];
        console.log('workorders', response?.data?.data);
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
watch(() => filterdivision.value, (newfilter) => {
    if(newfilter != ''){
        return get();
    };
    return get();
});
function clear(){
    from.value = '';
    to.value = '';
    get();
}
function toggleMenu(id) {
    open.value = open.value === id ? null : id;
}
function handleopenconfirm(data){
    modalconfirm.value = true;
    record.value = data;
}
function closeconfirm(){
    modalconfirm.value = false;
    record.value = {};
}
function successconfirm(date, facility){
    modalconfirm.value = false;
    let data = workorders?.value?.find((item) => {return item?.id === record.value});
    let officer = {
        id: null,
        status: 'pending',
        officer: {
            name: facility.name,
            profile: null,
            division: 'Facility Care',
            position: 'Facility Care',
        },
        done_at: null,
        start_at: null,
        end_at: null,
    }
    if (data) {
        props.confirm++;
        data.confirm_at = date;
        data.confirm = 'confirmed';
        if(data.status == 'Maintenance' && facility){
            data.assign = officer;
        }
    }
    record.value = {};
    succes('Success', 'Work order has been successfully confirmed.')
}
function handleopenreject(data){
    modalreject.value = true;
    record.value = data;
}
function closereject(){
    modalreject.value = false;
    record.value = {};
}
function successreject(date){
    modalreject.value = false;
    let data = workorders?.value?.find((item) => {return item?.id === record.value});
    if (data) {
        props.reject++;
        data.confirm_at = date;
        data.confirm = 'reject';
    }
    record.value = {};
    succes('Success', 'Work order has been successfully rejected.')
}
function handleopendelete(data){
    modaldelete.value = true;
    record.value = data;
}
function closedelete(){
    modaldelete.value = false;
    record.value = {};
}
function successdelete(){
    modaldelete.value = false;
    record.value = {};
    succes('Success', 'Work order has been successfully delete.')
    get();
}
function handleopenupdate(data){
    modalupdate.value = true;
    record.value = data;
}
function closeupdate(){
    modalupdate.value = false;
    record.value = {};
}
function successupdate(){
    modalupdate.value = false;
    record.value = {};
    succes('Success', 'Work order has been successfully updated.')
    get();
}
async function acknowledge(id){
    try{
        loadingspv.value = true;
        const response = await axios.patch(route('specific.work.order.acknowledge', id));
        succes('Success', 'Work order has been successfully acknowledged.')
        let data = workorders?.value?.find((item) => {return item?.id === id});
        if (data) {
            data.result.done_at = response?.data?.date;
        }
    }catch(error){
        eror(error?.response?.status, error?.response?.statusText);
    }finally{
        loadingspv.value = false;
    }
}
onMounted(()=>{
    get();
    counttotal.start(props?.total);
    countconfirm.start(props?.confirm);
    countreject.start(props?.reject);
})
</script>

<template>
    <Head title="Work Order" />
    <AuthenticatedLayout>
        <template #header>
            <h1 class="font-semibold">Work Order</h1>
        </template>

        <section>
            <div class="flex flex-col gap-5 rounded-xl border border-sky-200 bg-sky-100/70 p-4 sm:p-6 md:flex-row md:items-center md:justify-between lg:px-8 lg:py-7">
                <div class="max-w-md">
                    <p class="flex items-center gap-2 text-xs font-bold uppercase tracking-widest text-sky-500 sm:text-sm">
                        <ClipboardList class="size-4 sm:size-5" /> Workforce Management
                    </p>
                    <h1 class="mt-2 text-2xl font-bold text-slate-800 sm:text-3xl lg:text-4xl">Work Order</h1>
                    <p class="mt-2 text-xs leading-6 text-slate-500 sm:text-sm lg:text-base lg:leading-7">
                        A submission from the Head of Division that has been reviewed and confirmed by the supervisor.
                    </p>
                </div>
                <div class="flex divide-x divide-slate-300/70">
                    <div class="flex-1 pr-3 sm:pr-5 md:flex-none">
                        <p class="flex items-center gap-1.5 whitespace-nowrap text-xs text-slate-500 sm:text-sm"><FileText class="size-3.5 sm:size-4" />Total Work Order</p>
                        <p class="mt-1 text-3xl font-bold text-slate-800 sm:text-4xl lg:text-5xl">{{ counttotal.count }}</p>
                        <p class="text-xs text-slate-500 sm:text-sm">Work order</p>
                    </div>
                    <div class="flex-1 px-3 sm:px-5 md:flex-none">
                        <p class="flex items-center gap-1.5 whitespace-nowrap text-xs text-emerald-600 sm:text-sm"><CheckCheck class="size-3.5 sm:size-4" /> Total Confirmed</p>
                        <p class="mt-1 text-3xl font-bold text-emerald-600 sm:text-4xl lg:text-5xl">{{ countconfirm.count }}</p>
                        <p class="text-xs text-slate-500 sm:text-sm">Confirmed</p>
                    </div>
                    <div class="flex-1 pl-3 sm:pl-5 md:flex-none">
                        <p class="flex items-center gap-1.5 whitespace-nowrap text-xs text-red-500 sm:text-sm"><X class="size-3.5 sm:size-4" /> Total Rejected</p>
                        <p class="mt-1 text-3xl font-bold text-red-500 sm:text-4xl lg:text-5xl">{{ countreject.count }}</p>
                        <p class="text-xs text-slate-500 sm:text-sm">Rejected</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="my-3.5 relative overflow-visible">
            <div class="flex items-center justify-between flex-wrap gap-3 bg-white p-3 rounded-t-lg">
                <div class="flex items-center justify-start gap-x-3">
                    <vSelect v-if="user?.level == 2" v-model="filterdivision" :options="props?.divisions" label="name" class="division-select" placeholder="All Division" />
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
                <template v-if="workorders?.length > 0">
                    <div class="space-y-3">
                        <article v-for="(item, index) in workorders" :key="index" class="mx-auto w-full overflow-hidden rounded-2xl border border-slate-200 bg-white text-slate-800 shadow-sm">
                            <header class="flex items-start justify-between gap-3 p-4 sm:p-6">
                                <div class="min-w-0">
                                    <h2 class="mt-3 text-lg font-bold sm:text-xl">{{ (pagination.current_page - 1) * pagination.per_page + index + 1 }}. {{ item?.officer?.name }} #WO-{{ item?.in }}</h2>
                                    <div class="flex items-center justify-start gap-2 flex-wrap">
                                        <p class="mt-1 text-xs text-slate-500 flex items-center justify-start gap-0.5"><User size="12" /> {{ item?.officer?.position }}</p>
                                        <p class="mt-1 text-xs text-slate-700 p-0.5 bg-slate-200 rounded-sm">{{ item?.officer?.division }}</p>
                                        <template v-if="item?.confirm == 'waiting'">
                                            <p class="mt-1 text-xs text-amber-700 p-0.5 bg-amber-200 rounded-sm">Waiting Approval</p>
                                        </template>
                                        <template v-else-if="item?.confirm == 'approved'">
                                            <p class="mt-1 text-xs text-emerald-700 p-0.5 bg-emerald-200 rounded-sm">Approved</p>
                                        </template>
                                        <template v-else-if="item?.confirm == 'reject'">
                                            <p class="mt-1 text-xs text-red-700 p-0.5 bg-red-200 rounded-sm">Rejected</p>   
                                        </template>
                                        <template v-else-if="item?.confirm == 'approved' && item.response?.done_at">
                                            <p class="mt-1 text-xs text-emerald-700 p-0.5 bg-emerald-200 rounded-sm">Completed</p>
                                        </template>
                                    </div>
                                </div>
                                <button :aria-expanded="open === index" @click="toggleMenu(index)" class="shrink-0 rounded-lg border border-slate-200 p-2 text-slate-600 transition hover:bg-slate-50">
                                    <ChevronDown class="size-4 transition-transform duration-300" :class="{ 'rotate-180': open }" />
                                </button>
                            </header>

                            <Transition name="dd">
                                <div v-if="open === index" class="grid grid-rows-[1fr]">
                                    <div class="overflow-hidden">
                                        <section class="space-y-4 border-t border-slate-200 p-4 sm:p-6">
                                            <h3 class="flex items-center gap-2 text-xs font-bold uppercase tracking-wide text-slate-600"><span class="size-2 rounded-full bg-emerald-500" />Flow Progress Work Order</h3>
                                            <div class="grid grid-cols-1 gap-4 sm:grid-cols-5">
                                                <div>
                                                    <div class="flex items-center"><span class="grid size-8 shrink-0 place-items-center rounded-full bg-emerald-500 text-white"><Check class="size-4" /></span><span class="hidden h-0.5 flex-1 bg-emerald-400 sm:block"></span></div>
                                                    <p class="mt-2 text-xs font-bold">STEP 1</p>
                                                    <p class="text-sm font-semibold">Work Order In</p>
                                                    <p class="text-xs text-slate-400">{{ formatDate(item?.in) }}</p>
                                                </div>
                                                <template v-if="item?.confirm == 'waiting'">
                                                    <div>
                                                        <div class="flex items-center"><span class="grid size-8 shrink-0 place-items-center rounded-full bg-amber-500 text-sm font-bold text-white ring-4 ring-amber-100">2</span><span class="hidden h-0.5 flex-1 bg-slate-200 sm:block"></span></div>
                                                        <p class="mt-2 text-xs font-bold">STEP 2 <span class="rounded bg-orange-100 px-1 text-orange-700">Waiting Approval</span></p>
                                                        <p class="text-sm font-semibold">Approval</p>
                                                    </div>
                                                </template>
                                                <template v-else-if="item?.confirm == 'reject'">
                                                    <div>
                                                        <div class="flex items-center"><span class="grid size-8 shrink-0 place-items-center rounded-full bg-emerald-500 text-white"><Check class="size-4" /></span><span class="hidden h-0.5 flex-1 bg-emerald-400 sm:block"></span></div>
                                                        <p class="mt-2 text-xs font-bold">STEP 2 <span class="rounded bg-emerald-100 px-1 text-emerald-700">Approved</span></p>
                                                        <p class="text-sm font-semibold">Approval</p>
                                                        <p class="text-xs text-slate-400">Approved at</p>
                                                    </div>
                                                    <div>
                                                        <div class="flex items-center"><span class="grid size-8 shrink-0 place-items-center rounded-full bg-emerald-500 text-white"><Check class="size-4" /></span><span class="hidden h-0.5 flex-1 bg-emerald-400 sm:block"></span></div>
                                                        <p class="mt-2 text-xs font-bold">STEP 3 <span class="rounded bg-red-100 px-1 text-red-700">Reject</span></p>
                                                        <p class="text-sm font-semibold">Done</p>
                                                        <p class="text-xs text-slate-400">Reject at {{ formatDateTime(item?.confirm_at) }}</p>
                                                    </div>
                                                </template>
                                                <template v-else>
                                                    <div>
                                                        <div class="flex items-center"><span class="grid size-8 shrink-0 place-items-center rounded-full bg-emerald-500 text-white"><Check class="size-4" /></span><span class="hidden h-0.5 flex-1 bg-emerald-400 sm:block"></span></div>
                                                        <p class="mt-2 text-xs font-bold">STEP 2 <span class="rounded bg-emerald-100 px-1 text-emerald-700">Approved</span></p>
                                                        <p class="text-sm font-semibold">Approval</p>
                                                        <p class="text-xs text-slate-400">Approved at {{ formatDateTime(item?.confirm_at) }}</p>
                                                    </div>
                                                    <template v-if="item.assign.status != 'done'">
                                                        <div>
                                                            <div class="flex items-center"><span class="grid size-8 shrink-0 place-items-center rounded-full bg-amber-500 text-sm font-bold text-white ring-4 ring-amber-100">3</span><span class="hidden h-0.5 flex-1 bg-slate-200 sm:block"></span></div>
                                                            <p class="mt-2 text-xs font-bold">STEP 3 
                                                                <template v-if="item.assign.status == 'pending'">
                                                                    <span class="rounded bg-red-100 px-1 text-red-700">Pending</span>
                                                                </template>
                                                                <template v-if="item.assign.status == 'process'">
                                                                    <span class="rounded bg-amber-100 px-1 text-amber-700">On Process</span>
                                                                </template>
                                                            </p>
                                                            <template v-if="item.assign.status == 'pending'">
                                                                <p class="text-sm font-semibold">In queue</p>
                                                                <p class="text-xs font-semibold text-amber-600">Waiting Facility Action</p>
                                                            </template>
                                                            <template v-if="item.assign.status == 'process'">
                                                                <p class="text-sm font-semibold">On Process</p>
                                                                <p class="text-xs font-semibold text-slate-600">Start: {{ formatDate(item.assign.start_at) }}</p>
                                                                <p class="text-xs font-semibold text-slate-600">End: {{ formatDate(item.assign.end_at) }}</p>
                                                            </template>
                                                        </div>
                                                    </template>
                                                    <template v-else>
                                                        <div>
                                                            <div class="flex items-center"><span class="grid size-8 shrink-0 place-items-center rounded-full bg-emerald-500 text-white"><Check class="size-4" /></span><span class="hidden h-0.5 flex-1 bg-emerald-400 sm:block"></span></div>
                                                            <p class="mt-2 text-xs font-bold">STEP 3 
                                                                <span class="rounded bg-emerald-100 px-1 text-emerald-700">Done</span>
                                                            </p>
                                                            <p class="text-sm font-semibold">Finish Maintenance</p>
                                                            <p class="text-xs font-semibold text-emerald-600">at: {{ formatDateTime(item.assign.done_at) }}</p>
                                                        </div>
                                                        <template v-if="!item?.result?.done_at">
                                                            <div>
                                                                <div class="flex items-center"><span class="grid size-8 shrink-0 place-items-center rounded-full bg-slate-200 text-sm font-bold text-slate-500">4</span><span class="hidden h-0.5 flex-1 bg-slate-200 sm:block"></span></div>
                                                                <p class="mt-2 text-xs font-bold">STEP 4 <span class="rounded bg-slate-100 px-1 text-slate-500">Need action</span></p>
                                                                <p class="text-sm font-semibold">Finish & Acknowledged</p>
                                                            </div>
                                                        </template>
                                                        <template v-else>
                                                            <div>
                                                                <div class="flex items-center"><span class="grid size-8 shrink-0 place-items-center rounded-full bg-emerald-500 text-white"><Check class="size-4" /></span><span class="hidden h-0.5 flex-1 bg-emerald-400 sm:block"></span></div>
                                                                <p class="mt-2 text-xs font-bold">STEP 4 <span class="rounded bg-emerald-100 px-1 text-emerald-700">Acknowledged</span></p>
                                                                <p class="text-sm font-semibold">Finish & Acknowledged</p>
                                                                <p class="text-xs font-semibold text-slate-600">at: {{ formatDateTime(item?.result?.done_at) }}</p>
                                                            </div>
                                                            <div>
                                                                <div class="flex items-center"><span class="grid size-8 shrink-0 place-items-center rounded-full bg-emerald-500 text-white"><Check class="size-4" /></span><span class="hidden h-0.5 flex-1 bg-emerald-400 sm:block"></span></div>
                                                                <p class="mt-2 text-xs font-bold">STEP 5 <span class="rounded bg-emerald-100 px-1 text-emerald-700">Done</span></p>
                                                                <p class="text-sm font-semibold">Work Order Completed</p>
                                                            </div>
                                                        </template>
                                                    </template>
                                                </template>
                                            </div>
                                        </section>

                                        <section class="space-y-3 border-t border-slate-200 p-4 sm:p-6">
                                            <h3 class="flex items-center gap-2 text-xs font-bold uppercase tracking-wide text-slate-600"><span class="size-2 rounded-full bg-sky-500"></span>Involved parties</h3>
                                            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-3">
                                                <div class="rounded-xl border border-slate-200 bg-slate-50 p-3">
                                                    <p class="text-xs text-slate-500">Officer</p>
                                                    <div class="mt-1 flex items-center gap-2">
                                                        <img :src="item?.officer?.profile ?? `https://ui-avatars.com/api/?background=2DD4BF&color=ffff&name=${item?.officer?.name}`" :alt="item?.officer?.name" class="grid size-8 place-items-center rounded-md bg-sky-100 text-xs font-bold text-sky-700">
                                                        <div>
                                                            <p class="text-sm font-bold">{{ item?.officer?.name }}</p>
                                                            <p class="text-xs text-slate-500">{{ item?.officer?.position }}</p>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="rounded-xl border border-slate-200 bg-slate-50 p-3">
                                                    <p class="text-xs text-slate-500">Supervisor</p>
                                                    <div class="mt-1 flex items-center gap-2">
                                                        <img :src="item?.supervisor?.profile ?? `https://ui-avatars.com/api/?background=2DD4BF&color=ffff&name=${item?.supervisor?.name}`" :alt="item?.supervisor?.name" class="grid size-8 place-items-center rounded-md bg-sky-100 text-xs font-bold text-sky-700">
                                                        <div>
                                                            <p class="text-sm font-bold">{{ item?.supervisor?.name }}</p>
                                                            <p class="text-xs text-slate-500">{{ item?.supervisor?.position }}</p>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div v-if="item?.confirm == 'confirmed' && item?.assign" class="rounded-xl border border-slate-200 bg-slate-50 p-3">
                                                    <p class="text-xs text-slate-500">{{ item?.assign?.officer?.division }}</p>
                                                    <div class="mt-1 flex items-center gap-2">
                                                        <template v-if="item?.assign?.officer?.profile">
                                                            <img :src="`storage/${item?.assign?.officer?.profile}`" :alt="item?.assign?.officer?.name" class="grid size-8 place-items-center rounded-md bg-sky-100 text-xs font-bold text-sky-700">
                                                        </template>
                                                        <template v-else>
                                                            <Wrench class="size-5 text-amber-500" />
                                                        </template>
                                                        <div>
                                                            <p class="text-sm font-bold">{{ item?.assign?.officer?.name }}</p>
                                                            <p class="text-xs text-slate-500">{{ item?.assign?.officer?.position }}</p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </section>

                                        <section class="space-y-3 border-t border-slate-200 p-4 sm:p-6">
                                            <h3 class="flex items-center gap-2 text-xs font-bold uppercase tracking-wide text-slate-600"><span class="size-2 rounded-full bg-amber-500"></span>Datail Item</h3>
                                            <div class="grid grid-cols-1 gap-4 lg:grid-cols-3">
                                                <div class="flex max-h-60 flex-col relative justify-between overflow-hidden rounded-xl bg-white z-0">
                                                    <img :src="item?.item?.img ? `storage/${item?.item?.img}` : 'assets/emptycard.jpg'" alt="" class="h-full w-full rounded-lg object-contain object-center z-0" />
                                                    <template v-if="item?.status == 'Ganti'">
                                                        <span class="flex w-fit items-center gap-1 rounded-md bg-rose-600 px-2 py-0.5 text-xs font-semibold absolute top-2 left-2 text-white z-10">
                                                            <TriangleAlert class="size-3" />Ganti
                                                        </span>
                                                    </template>
                                                    <template v-else-if="item?.status == 'Maintenance'">
                                                        <span class="flex w-fit items-center gap-1 rounded-md bg-amber-600 px-2 py-0.5 text-xs font-semibold absolute top-2 left-2 text-white z-10">
                                                            <Wrench class="size-3" />Maintenance
                                                        </span>
                                                    </template>
                                                    <template v-else>
                                                        <span class="flex w-fit items-center gap-1 rounded-md bg-blue-600 px-2 py-0.5 text-xs font-semibold absolute top-2 left-2 text-white z-10">
                                                            <RotateCcw class="size-3" />Penambahan
                                                        </span>
                                                    </template>
                                                </div>

                                                <div class="space-y-3 lg:col-span-2">
                                                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-3">
                                                        <div class="rounded-xl border border-slate-200 p-3">
                                                            <p class="text-xs text-slate-500">Item name</p>
                                                            <p class="mt-1 text-sm font-bold">{{ item?.item?.name }}</p>
                                                        </div>
                                                        <div class="rounded-xl border border-slate-200 p-3">
                                                            <p class="text-xs text-slate-500">Category</p>
                                                            <p class="mt-1 text-sm font-bold">{{ item?.item?.category }}</p>
                                                        </div>
                                                        <div class="rounded-xl border border-slate-200 p-3">
                                                            <p class="text-xs text-slate-500">Quantity</p>
                                                            <p class="mt-1 text-sm font-bold">{{ item?.item?.qty }}</p> Units
                                                        </div>
                                                    </div>
                                                    <div class="rounded-xl border border-amber-200 bg-amber-50 p-3">
                                                        <p class="flex items-center gap-2 text-xs font-bold text-amber-700"><Info class="size-4" />NOTE</p>
                                                        <p class="mt-2 flex gap-2 rounded-lg border border-amber-200 bg-white p-3 text-sm italic">
                                                            <Quote class="size-4 shrink-0 text-amber-400" />{{ item?.remark ?? '' }}
                                                        </p>
                                                    </div>
                                                </div>
                                            </div>
                                        </section>

                                        <section v-if="item?.confirm == 'confirmed'" class="space-y-3 border-t border-slate-200 p-4 sm:p-6">
                                            <h3 class="flex items-center gap-2 text-xs font-bold uppercase tracking-wide text-slate-600"><span class="size-2 rounded-full bg-sky-500"></span>Approval status, maintenance timing & final conclusion</h3>
                                            <div class="grid grid-cols-1 gap-3 md:grid-cols-3">
                                                <div class="rounded-xl border border-emerald-200 bg-emerald-50 p-3">
                                                    <p class="text-xs font-bold text-slate-600">STATUS APPROVAL</p>
                                                    <span class="mt-2 flex w-fit items-center gap-1 rounded-md bg-emerald-600 px-2 py-0.5 text-xs font-semibold text-white"><ShieldCheck class="size-3" />Approved by {{ item?.supervisor?.name }}</span>
                                                    <p class="mt-2 text-xs font-semibold text-emerald-700">Approval Date: {{ formatDateTime(item?.confirm_at) }}</p>
                                                </div>

                                                <div v-if="item?.assign" class="rounded-xl border border-slate-200 bg-slate-50 p-3">
                                                    <p class="text-xs font-bold text-slate-600">MAINTENANCE SCEDULE</p>
                                                    <div class="mt-2 space-y-2 text-xs">
                                                        <template v-if="item?.assign.start_at && item?.assign.end_at">
                                                            <div class="flex items-center justify-between gap-2">
                                                                <span class="flex items-center gap-1 text-slate-600">
                                                                    <CircleDot class="size-3 text-amber-500" />Start Maintenance:
                                                                </span>
                                                                <span class="font-mono font-bold">{{ formatDate(item?.assign.start_at) }}</span>
                                                            </div>
                                                            <div class="flex items-center justify-between gap-2">
                                                                <span class="flex items-center gap-1 text-slate-600">
                                                                    <CircleDot class="size-3 text-emerald-500" />End Maintenance:
                                                                </span>
                                                                <span class="font-mono font-bold">{{ formatDate(item?.assign.end_at) }}</span>
                                                            </div>
                                                        </template>
                                                        <template v-else>
                                                            <p class="text-sm text-slate-500 text-center my-1.5">Maintenance schedule has not been set yet.</p>
                                                        </template>
                                                    </div>
                                                </div>

                                                <div v-if="item?.assign?.status == 'done'" class="rounded-xl border border-sky-200 bg-sky-50 p-3">
                                                    <p class="text-xs font-bold text-slate-600">STATUS ACKNOWLEDGED</p>
                                                    <template v-if="item?.result?.done_at">
                                                        <span class="mt-2 flex w-fit items-center gap-1 rounded-md bg-sky-600 px-2 py-0.5 text-xs font-semibold text-white">
                                                            <Check class="size-3" />Acknowledged by {{ item?.supervisor?.name }}
                                                        </span>
                                                    </template>
                                                    <template v-else>
                                                        <span class="mt-2 flex w-fit items-center gap-1 rounded-md bg-red-600 px-2 py-0.5 text-xs font-semibold text-white">
                                                            <Clock class="size-3" />Waiting Supervisor Acknowledged
                                                        </span>
                                                    </template>
                                                    <p v-if="item?.result?.done_at" class="mt-2 text-xs font-semibold text-sky-700">Acknowledged at {{ formatDate(item?.result?.done_at) }}</p>
                                                </div>
                                            </div>
                                            <div v-if="item?.assign?.status == 'done'" class="rounded-xl border border-slate-200 p-3">
                                                <p class="flex items-center gap-2 text-xs font-bold text-slate-600"><CircleCheck class="size-4 text-emerald-500" />FINAL SUMMARY</p>
                                                <p v-if="item?.result?.note" class="mt-2 rounded-lg border border-slate-200 bg-slate-50 p-3 text-sm">"{{ item?.result?.note ?? '' }}"</p>
                                            </div>
                                        </section>
                                    </div>
                                </div>
                            </Transition>

                            <footer class="flex flex-wrap items-center justify-between gap-3 border-t border-slate-200 bg-slate-50 p-4 sm:px-6">
                                <p class="flex items-center gap-2 text-xs text-slate-500">
                                    <Info class="size-4 text-sky-500" />Work Order date {{ formatDateTime(item?.date) }}
                                </p>
                                <div class="flex flex-wrap gap-2 text-xs font-semibold">
                                    <template v-if="user?.level == 2">
                                        <template v-if="item?.confirm == 'waiting'">
                                            <button type="button" @click="handleopenconfirm(item?.id)" class="flex items-center gap-1 rounded-lg bg-emerald-600 px-3 py-1.5 text-white transition hover:bg-emerald-700"><Check class="size-4" />Approve</button>
                                            <button type="button" @click="handleopenreject(item?.id)" class="flex items-center gap-1 rounded-lg border border-rose-300 bg-white px-3 py-1.5 text-rose-600 transition hover:bg-rose-50"><X class="size-4" />Reject</button>
                                        </template>
                                        <template v-else>
                                            <template v-if="item?.status != 'Maintenance'">
                                                <div class="flex items-center gap-1 rounded-lg bg-emerald-200 px-3 py-1.5 text-emerald-500"><CircleCheck class="size-4" />Done</div>
                                            </template>
                                            <template v-else>
                                                <template v-if="!item?.result?.done_at">
                                                    <button type="button" @click="acknowledge(item?.result?.id)" :disabled="item?.assign?.status != 'done'" :class="item?.assign?.status == 'done' ? 'opacity-100' : 'opacity-50 cursor-not-allowed'" class="flex items-center gap-1 rounded-lg border border-sky-300 bg-white px-3 py-1.5 text-sky-700 transition hover:bg-sky-50"><CircleCheck class="size-4" />Acknowledged</button>
                                                </template>
                                                <template v-else>
                                                    <div class="flex items-center gap-1 rounded-lg bg-emerald-200 px-3 py-1.5 text-emerald-700"><CircleCheck class="size-4" />Acknowledged</div>
                                                </template>
                                            </template>
                                        </template>
                                    </template>
                                    <template v-if="user?.level == 3 && item?.confirm == 'waiting'">
                                        <button type="button" @click="handleopenupdate(item)" class="flex items-center gap-1 rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-slate-700 transition hover:bg-slate-100"><Pencil class="size-4" />Edit</button>
                                    </template>
                                    <!-- <button class="flex items-center gap-1 rounded-lg border border-rose-200 bg-rose-50 px-3 py-1.5 text-rose-600 transition hover:bg-rose-100"><Trash2 class="size-4" />Hapus</button> -->
                                </div>
                            </footer>
                        </article>
                    </div>
                </template>
                <template v-else>
                    <p class="text-center font-primary tex-md text-red-500">No Work Orders available.</p>
                </template>
            </template>
        </section>
        
        <section class="mt-6">
            <PaginationNumber :pagination="pagination" :name="'Work Orders'" @next="next" @page="page" @prev="prev" />
        </section>

        <Update v-if="modalupdate" @close="closeupdate" @success="successupdate" :order="record" :items="props?.items" />
        <Delete v-if="modaldelete" @close="closedelete" @success="successdelete" :order="record" />
        <Confirm v-if="modalconfirm" @close="closeconfirm" @success="successconfirm" :order="record" :facilities="props?.facilities" />
        <Reject v-if="modalreject" @close="closereject" @success="successreject" :order="record" />

        <FullScreenLoading v-if="loadingspv">
            <LoadingPrimary />
        </FullScreenLoading>
    </AuthenticatedLayout>
</template>

<style scoped>
.dd-enter-active, .dd-leave-active { transition: grid-template-rows .4s ease, opacity .4s ease; }
.dd-enter-from, .dd-leave-to { grid-template-rows: 0fr; opacity: 0; }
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
</style>