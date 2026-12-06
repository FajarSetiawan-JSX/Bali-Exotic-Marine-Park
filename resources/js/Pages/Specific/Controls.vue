<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import { onMounted, ref, watch } from 'vue';
import { eror, succes } from '@/Helper/Toast';
import axios from 'axios';
import { usePage } from '@inertiajs/vue3';
import { CheckCircle2, Droplets, ChevronUp, CircleCheck, Pencil, Check, Download, ShieldCheck, ArrowLeft, RotateCcw, Funnel, Type, Upload, CheckCheck } from "lucide-vue-next";
import LoadingPrimary from '@/Components/Layout/LoadingPrimary.vue';
import PaginationNumber from '@/Components/PaginationNumber.vue';
import SearchAnimation from '@/Components/SearchAnimation.vue';
import vSelect from 'vue-select';
import 'vue-select/dist/vue-select.css';
import { useCounter } from '@/Helper/counter';
import { computed } from 'vue';
import { formatDateTime } from '@/Helper/FormatDateTime';
import Acknowledged from '@/Components/Layout/Specific/Control/Acknowledged.vue';
import Approval from '@/Components/Layout/Specific/Control/Approval.vue';

const user = usePage().props?.auth;
const props = defineProps(['divisions', 'acknowledged', 'total', 'approve']);
const countertotal = useCounter();
const counteracknowledged = useCounter();
const counterapprove = useCounter();
const progress = ref(0);
const search = ref('');
const openMenu = ref(null);
const controls = ref([]);
const filterdivision = ref('');
const status = ref('');
const pagination = ref({});
const loading = ref(false);
const from = ref('');
const to = ref('');
async function get(page = 1) {
    try{
        loading.value = true;
        const response = await axios.get(route('specific.control.index'), {
            params: {
                page: page,
                search: search.value ?? '',
                from: from.value,
                to: to.value,
                division: filterdivision.value?.name ?? '',
                status: status.value ?? ''
            }
        });
        controls.value = response?.data?.data ?? [];
        pagination.value = response?.data?.meta ?? {};
    }catch(error){
        eror(error?.response?.status, error?.response?.data?.message);
    }finally{
        loading.value = false;
    }
}
const persentase = computed(()=>{
    return props?.total > 0 ? Math.round((props?.acknowledged / props?.total) * 100) : 0
})
const unacknowlodged = computed(()=>{
    return props?.total > 0 ? props?.total - props?.acknowledged : 0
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
watch(()=>search.value, (newsearch)=>{
    if(newsearch){
        setTimeout(() => {
            get()
        }, 1000);
    }
},{ immediate: true });
watch(() => filterdivision.value, (newfilter) => {
    if(newfilter != ''){
        return get();
    };
    return get();
});
watch(() => status.value, (newfilter) => {
    if(newfilter != ''){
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
function successacknowledged(id){
    if(id){
        const data = controls.value.find(item => item.id === id)
        data.acknowledged = true
        succes('Success', 'Succes mark as acknowledged this control report');
    }
}
function toggleMenu(index) {
    openMenu.value = openMenu.value === index ? null : index;
}
onMounted(()=>{
    get();
    countertotal.start(props?.total)
    counteracknowledged.start(props?.acknowledged)
    counterapprove.start(props?.approve)
    const interval = setInterval(() => {
        progress.value++;
        if (progress.value >= persentase.value) {
            progress.value = persentase.value;
            clearInterval(interval);
        }
    }, 50);
})
</script>

<template>
    <Head title="Control Report" />
    <AuthenticatedLayout>
        <template #header>
            <h1 class="font-semibold">Control Report</h1>
        </template>

        <section data-aos="fade-up" class="w-full overflow-hidden rounded-3xl border border-white/10 bg-slate-950 text-white shadow-2xl font-second">
            <div class="p-5 sm:p-8">
                <p data-aos="fade-up" data-aos-delay="100" class="text-xs uppercase tracking-widest text-sky-400">
                    Control Report <span class="mx-2 text-slate-500">—</span> <template v-if="user?.level != 3"><span class="text-slate-400">All Divisions</span></template><template v-else><span class="text-slate-400">{{ user?.division ?? '' }}</span></template>
                </p>
                <h1 data-aos="fade-up" data-aos-delay="150" class="mt-4 text-xl font-semibold leading-snug">
                    Every control report across the park, gathered in one place.
                </h1>
                <p data-aos="fade-up" data-aos-delay="200" class="mt-3 max-w-md text-xs text-slate-400 sm:text-sm">
                    Review submissions from all {{ props?.divisions?.length }} divisions, follow their approval status, and spot what still needs your sign-off.
                </p>

                <div data-aos="zoom-in" data-aos-delay="250" class="mt-6 rounded-2xl border border-white/10 bg-slate-900/70 p-4 sm:p-6">
                    <div :class="user?.level == 3 && user?.role == 'Head' ? 'grid-cols-3' : 'grid-cols-2'" class="grid gap-4 sm:gap-6">
                        <div>
                            <p class="text-xs text-slate-400">Total reports</p>
                            <p class="mt-1 text-xl font-semibold">{{ countertotal.count }}</p>
                        </div>
                        <div class="border-l border-white/10 pl-4 sm:pl-6">
                            <p class="flex items-center gap-1.5 text-xs text-slate-400"><CheckCircle2 class="size-3 text-sky-400" /> Acknowledged</p>
                            <p class="mt-1 text-xl font-semibold">{{ counteracknowledged.count }}</p>
                        </div>
                        <div v-if="user?.level == 3 && user?.role == 'Head'" class="border-l border-white/10 pl-4 sm:pl-6">
                            <p class="flex items-center gap-2 text-xs text-slate-400 sm:text-sm"><CheckCheck class="size-4 text-orange-400" /> Waiting approve</p>
                            <p class="mt-1 font-mono text-xl font-bold sm:text-xl">{{ counterapprove.count }}</p>
                        </div>
                    </div>

                    <div class="mt-6 flex items-center justify-between text-xs text-slate-400">
                        <span>Acknowledged rate</span><span class="font-medium text-sky-400">{{ progress }}%</span>
                    </div>
                    <div class="mt-2 h-1.5 overflow-hidden rounded-full bg-slate-800">
                        <div data-aos="fade-right" data-aos-delay="500" data-aos-duration="1200" class="h-full rounded-full bg-sky-400 transition-all duration-300" :style="{width: `${progress}%`}" />
                    </div>
                    <span class="mt-2 text-xs text-slate-500">{{ unacknowlodged }} awaiting acknowledge</span>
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
                <h1 class="text-xl font-second font-semibold hidden xl:flex items-center justify-start gap-x-2">Control lists</h1>
            </div>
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
                    <vSelect v-model="filterdivision" :options="props?.divisions" label="name" class="division-select" placeholder="All Division" />
                    <vSelect v-model="status" :options="['acknowledged', 'unacknowledged']" class="division-select" placeholder="All Status" />
                </div>
            </div>
        </section>

        <section class="space-y-3">
            <template v-if="loading">
                <LoadingPrimary />
            </template>
            <template v-else>
                <template v-if="controls.length > 0">
                    <div v-for="(control, index) in controls" :key="index" class="mx-auto w-full rounded-2xl border border-slate-200 bg-slate-50 p-3 shadow-sm sm:p-5">
                        <!-- Header -->
                        <div class="flex items-start gap-3">
                            <div class="grid size-10 shrink-0 place-items-center rounded-lg border border-sky-200 bg-sky-50 text-sky-500 sm:size-12"><Droplets class="size-5" /></div>
                            <div class="min-w-0 flex-1">
                                <div class="flex flex-wrap items-center gap-x-2">
                                    <span class="rounded bg-slate-200 px-1.5 text-xs font-bold text-slate-600">{{ (pagination.current_page - 1) * pagination.per_page + index + 1 }}</span>
                                    <h2 class="text-sm font-bold text-slate-800 sm:text-base">{{ control?.author?.division }}</h2>
                                </div>
                                <p class="text-xs text-slate-500"><b class="text-slate-700">{{ control?.author?.name }}</b> · {{ control?.author?.position }} · {{ control?.date }}</p>
                            </div>
                            <span v-if="control?.acknowledged" class="hidden items-center gap-1 rounded-full bg-emerald-100 px-2 py-0.5 text-xs font-semibold text-emerald-700 sm:inline-flex"><CircleCheck class="size-3" />Acknowledged</span>
                            <button @click="toggleMenu(index)" class="grid size-7 place-items-center rounded-full bg-slate-100 text-slate-500 transition hover:bg-slate-200">
                                <ChevronUp class="size-4 transition-transform duration-300" :class="openMenu != index && 'rotate-180'" />
                            </button>
                        </div>

                        <div class="grid transition-all duration-500 ease-in-out" :class="openMenu == index ? 'mt-4 grid-rows-[1fr] opacity-100' : 'grid-rows-[0fr] opacity-0'">
                            <div class="grid min-h-0 gap-3 overflow-hidden">
                                <template v-if="control?.questions?.length > 0">
                                    <template v-for="(question, idx) in control.questions">
                                        <template v-if="question?.type === 'Checklist'">
                                            <section :class="question?.case == 'Case' ? 'border-red-200' : 'border-slate-200'" class="grid gap-2 rounded-xl border bg-white p-3 transition hover:shadow-md sm:p-4">
                                                <div class="flex items-center justify-between gap-2">
                                                    <h3 class="text-sm font-semibold text-slate-800"><span class="mr-2 rounded bg-slate-100 px-1.5 text-xs text-slate-500">Question-{{ idx += 1 }}</span>{{ question?.question }}</h3>
                                                    <span class="inline-flex items-center gap-1 rounded-full bg-emerald-50 px-2 text-xs font-semibold text-emerald-600"><Check class="size-3" /> Checklist</span>
                                                </div>
                                                <template v-if="question?.answer == null">
                                                    <div class="grid gap-2 sm:grid-cols-2">
                                                        <div class="flex items-center gap-2 rounded-lg border border-slate-200 bg-slate-50 p-2.5 text-xs text-slate-400"><span class="size-4 rounded-full border-2 border-slate-300"></span>Normal</div>
                                                        <div class="flex items-center gap-2 rounded-lg border border-slate-200 bg-slate-50 p-2.5 text-xs text-slate-400"><span class="size-4 rounded-full border-2 border-slate-300"></span>Abnormal</div>
                                                    </div>
                                                </template>
                                                <template v-else>
                                                    <template v-if="question?.answer">
                                                        <div class="grid gap-2 sm:grid-cols-2">
                                                            <div class="flex items-center gap-2 rounded-lg border border-emerald-300 bg-emerald-50 p-2.5 text-xs font-semibold text-emerald-700"><span class="grid size-4 place-items-center rounded-full border-2 border-emerald-500"><span class="size-2 rounded-full bg-emerald-500"></span></span>Normal</div>
                                                            <div class="flex items-center gap-2 rounded-lg border border-slate-200 bg-slate-50 p-2.5 text-xs text-slate-400"><span class="size-4 rounded-full border-2 border-slate-300"></span>Abnormal</div>
                                                        </div>
                                                    </template>
                                                    <template v-else>
                                                        <div class="grid gap-2 sm:grid-cols-2">
                                                            <div class="flex items-center gap-2 rounded-lg border border-slate-200 bg-slate-50 p-2.5 text-xs text-slate-400"><span class="size-4 rounded-full border-2 border-slate-300"></span>Normal</div>
                                                            <div class="flex items-center gap-2 rounded-lg border border-red-300 bg-red-50 p-2.5 text-xs font-semibold text-red-700"><span class="grid size-4 place-items-center rounded-full border-2 border-red-500"><span class="size-2 rounded-full bg-red-500"></span></span>Abnormal</div>
                                                        </div>
                                                    </template>
                                                </template>
                                            </section>
                                        </template>
                                        <template v-else-if="question?.type === 'Text'">
                                            <section :class="question?.case == 'Case' ? 'border-red-200' : 'border-slate-200'" class="grid gap-2 rounded-xl border bg-white p-3 transition hover:shadow-md sm:p-4">
                                                <div class="flex items-center justify-between gap-2">
                                                    <h3 class="text-sm font-semibold text-slate-800"><span class="mr-2 rounded bg-slate-100 px-1.5 text-xs text-slate-500">Question-{{ idx += 1 }}</span>{{ question?.question }}</h3>
                                                    <span class="inline-flex items-center gap-1 rounded-full bg-slate-50 px-2 text-xs font-semibold text-slate-600"><Type class="size-3" />Text</span>
                                                </div>
                                                <p v-if="question?.answer" class="rounded-lg border border-slate-200 bg-slate-50 p-3 font-mono text-xs leading-relaxed text-slate-600">{{ question?.answer }}</p>
                                            </section>
                                        </template>
                                        <template v-else-if="question?.type === 'Upload'">
                                            <section :class="question?.case == 'Case' ? 'border-red-200' : 'border-slate-200'" class="grid gap-2 rounded-xl border bg-white p-3 sm:p-4">
                                                <div class="flex items-center justify-between gap-2">
                                                    <h3 class="text-sm font-semibold text-slate-800"><span class="mr-2 rounded bg-slate-100 px-1.5 text-xs text-slate-500">Question-{{ idx += 1 }}</span>{{ question?.question }}</h3>
                                                    <span class="inline-flex items-center gap-1 rounded-full bg-sky-50 px-2 text-xs font-semibold text-sky-600"><Upload class="size-3" />Upload</span>
                                                </div>
                                                <figure v-if="question?.answer" class="group relative aspect-video overflow-hidden rounded-xl">
                                                    <img :src="`storage/${question?.answer}`" alt="anser" class="transition mx-auto duration-500 group-hover:scale-105" />
                                                </figure>
                                            </section>
                                        </template>
                                        <template v-else />
                                    </template>
                                </template>
                                <template v-if="control?.acknowledged">
                                    <section class="grid gap-3 rounded-xl border border-emerald-200 bg-emerald-50 p-3 sm:grid-cols-[1fr_auto] sm:items-center sm:p-4">
                                        <div class="flex gap-3">
                                            <div class="grid size-9 shrink-0 place-items-center rounded-lg bg-emerald-500 text-white"><ShieldCheck class="size-5" /></div>
                                            <div class="min-w-0">
                                                <p class="text-sm font-bold text-slate-800">Report Verified & Acknowledged</p>
                                                <p class="text-xs text-emerald-700">Acknowledged at {{ formatDateTime(control?.on) }}</p>
                                            </div>
                                        </div>
                                    </section>
                                </template>
                                <template v-else>
                                    <template v-if="user?.level == 2">
                                        <div class="border-t border-1 border-slate-200" />
                                        <Acknowledged :id="control?.id" @success="successacknowledged" />
                                    </template>
                                    <template v-else-if="user?.level == 3 && user?.role == 'Head'">
                                            <Approval v-if="incident?.approve != true" :id="control?.id" @success="successacknowledged" />
                                        </template>
                                        <template v-else-if="user?.level == 3 && user?.role != 'Head'">
                                            <template v-if="control?.approve != true">
                                                <Link :href="route('control.edit', control?.id)" class="flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-900 max-w-max active:scale-95 transition-all duration-300"><Pencil class="size-4" />Edit</Link>
                                            </template>
                                            <template v-else>
                                                <p class=" text-xs font-semibold text-slate-400 font-second">Approved at {{ formatDateTime(control?.approve_at) }}</p>
                                            </template>
                                        </template>
                                    <template v-else />
                                </template>
                            </div>
                        </div>
                    </div>
                </template>
                <template v-else>
                    <p class="text-center font-primary tex-md text-red-500">No Control Report available.</p>
                </template>
            </template>
        </section>

        <section class="mt-6">
            <PaginationNumber :pagination="pagination" :name="'Control Report'" @next="next" @page="page" @prev="prev" />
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