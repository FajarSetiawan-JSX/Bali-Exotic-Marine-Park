<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import { onMounted, ref, watch } from 'vue';
import { eror, succes } from '@/Helper/Toast';
import axios from 'axios';
import { usePage } from '@inertiajs/vue3';
import { ArrowLeft, Clock, FileWarning, User, MapPin, ChevronUp, CircleDot, Type, Image, Pencil, CheckCheck, Funnel, RotateCcw, ShieldCheck } from "lucide-vue-next";
import LoadingPrimary from '@/Components/Layout/LoadingPrimary.vue';
import PaginationNumber from '@/Components/PaginationNumber.vue';
import SearchAnimation from '@/Components/SearchAnimation.vue';
import vSelect from 'vue-select';
import 'vue-select/dist/vue-select.css';
import { formatDateTime } from '@/Helper/FormatDateTime';
import { useCounter } from '@/Helper/counter';
import { computed } from 'vue';
import Acknowledged from '@/Components/Layout/Specific/Incident/Acknowledged.vue';
import Approval from '@/Components/Layout/Specific/Incident/Approval.vue';
import Menu from '@/Components/Menu.vue';

const user = usePage().props?.auth;
const props = defineProps(['total', 'divisions', 'acknowledged', 'last', 'approve']);
const countertotal = useCounter();
const counteracknowledged = useCounter();
const counterapprove = useCounter();
const search = ref('');
const openMenu = ref(null);
const progres = ref(0);
const incidents = ref([]);
const filterdivision = ref('');
const status = ref('');
const pagination = ref({});
const loading = ref(false);
const from = ref('');
const to = ref('');
async function get(page = 1) {
    try{
        loading.value = true;
        const response = await axios.get(route('specific.incident.report.index'), {
            params: {
                page: page,
                search: search.value ?? '',
                from: from.value,
                to: to.value,
                division: filterdivision.value?.name ?? '',
                status: status.value ?? ''
            }
        });
        incidents.value = response?.data?.data ?? [];
        pagination.value = response?.data?.meta ?? {};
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
const persentase = computed(()=>{
    return props?.total > 0 ? Math.round((props?.acknowledged / props?.total) * 100) : 0
})
function toggleMenu(index) {
    openMenu.value = openMenu.value === index ? null : index;
}
watch(()=>search.value, ($newsearch)=>{
    if($newsearch){
        setTimeout(() => {
            get()
        }, 1000);
    }
},{ immediate: true });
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
function successacknowledged(id){
    if(id){
        const data = incidents.value.find(item => item.id === id)
        data.acknowledged = true
        succes('Success', 'Succes mark as acknowledged this incident report');
    }
}
onMounted(()=>{
    get();
    countertotal.start(props?.total)
    counteracknowledged.start(props?.acknowledged)
    counterapprove.start(props?.approve)
    const interval = setInterval(() => {
        progres.value++;
        if (progres.value >= persentase.value) {
            progres.value = persentase.value;
            clearInterval(interval);
        }
    }, 50);
})
</script>

<template>
    <Head title="Incident" />
    <AuthenticatedLayout>
        <template #header>
            <h1 class="font-semibold">Incident</h1>
        </template>

        <section data-aos="fade-up" class="relative overflow-hidden rounded-3xl border border-white/10 bg-slate-900 p-5 text-white shadow-2xl sm:p-8 font-second">
            <div class="pointer-events-none absolute inset-0 bg-[linear-gradient(to_right,rgba(255,255,255,0.04)_1px,transparent_1px),linear-gradient(to_bottom,rgba(255,255,255,0.04)_1px,transparent_1px)] bg-[size:2.5rem_2.5rem]" />
            <div class="pointer-events-none absolute -right-20 -top-24 size-64 rounded-full border border-white/10 sm:size-80" />
            <div class="pointer-events-none absolute -right-8 -top-32 size-48 rounded-full border border-white/10 sm:size-56" />

            <div class="relative">
                <span v-if="user?.level == 3" data-aos="fade-down" data-aos-delay="100" class="inline-flex items-center gap-2 rounded-full border border-white/10 px-3 py-1.5 font-mono text-xs uppercase tracking-widest text-slate-400">
                    <span class="size-1.5 rounded-full bg-orange-500"></span> {{ user?.division }}
                </span>

                <h1 data-aos="fade-up" data-aos-delay="150" class="mt-6 text-xl font-semibold sm:text-xl md:text-xl">Incident Report</h1>
                <p data-aos="fade-up" data-aos-delay="200" class="mt-3 max-w-md text-sm text-slate-400">
                    Incident records from all divisions. Review each report and mark it as "acknowledged" once it has been addressed.
                </p>

                <p v-if="props?.last" data-aos="fade-up" data-aos-delay="250" class="mt-6 flex items-center gap-2 text-xs text-slate-400 sm:text-sm">
                    <Clock class="size-4" /> Last incident report {{ formatDateTime(props?.last) }}
                </p>

                <div data-aos="zoom-in" data-aos-delay="300" :class="user?.level == 3 && user?.role == 'Head' ? 'grid-cols-3' : 'grid-cols-2'" class="mt-8 grid divide-x divide-white/10 rounded-2xl border border-white/10 bg-slate-800/50">
                    <div class="p-4 sm:p-6">
                        <p class="flex items-center gap-2 text-xs text-slate-400 sm:text-sm"><FileWarning class="size-4" /> Total Report</p>
                        <p class="mt-3 font-mono text-xl font-bold sm:text-xl">{{ countertotal.count }}</p>
                    </div>
                    <div class="p-4 sm:p-6">
                        <p class="flex items-center gap-2 text-xs text-slate-400 sm:text-sm"><CheckCheck class="size-4 text-teal-400" /> Acknowledged</p>
                        <p class="mt-3 font-mono text-xl font-bold sm:text-xl">{{ counteracknowledged.count }}</p>
                    </div>
                    <div v-if="user?.level == 3 && user?.role == 'Head'" class="p-4 sm:p-6">
                        <p class="flex items-center gap-2 text-xs text-slate-400 sm:text-sm"><CheckCheck class="size-4 text-orange-400" /> Waiting approve</p>
                        <p class="mt-3 font-mono text-xl font-bold sm:text-xl">{{ counterapprove.count }}</p>
                    </div>
                </div>

                <div class="mt-6 flex items-center justify-between text-xs text-slate-400 sm:text-sm">
                    <span>Acknowledgement rate</span>
                    <span>{{ persentase }}%</span>
                </div>
                <div class="mt-2 h-1.5 overflow-hidden rounded-full bg-slate-800">
                    <div data-aos="fade-right" data-aos-delay="500" data-aos-duration="1200" class="h-full rounded-full bg-teal-400 transition-all duration-300" :style="{width: `${progres}%`}" />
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
                <h1 class="text-xl font-second font-semibold hidden xl:flex items-center justify-start gap-x-2">Incident lists</h1>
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
                    <vSelect v-if="user?.level == 2" v-model="filterdivision" :options="props?.divisions" label="name" class="division-select" placeholder="All Division" />
                    <vSelect v-model="status" :options="['acknowledged', 'unacknowledged']" class="division-select" placeholder="Status Acknowledged" />
                </div>
            </div>
        </section>

        <section class="space-y-3">
            <template v-if="loading">
                <LoadingPrimary />
            </template>
            <template v-else>
                <template v-if="incidents?.length > 0">
                    <div v-for="(incident, index) in incidents" :key="index" class="w-full overflow-hidden rounded-2xl border border-slate-200 bg-white">
                        <div class="flex items-start gap-4 p-4">
                            <div class="flex size-12 shrink-0 items-center justify-center rounded-2xl bg-slate-900 text-teal-400 font-second font-semibold">
                                {{ (pagination.current_page - 1) * pagination.per_page + index + 1 }}
                            </div>
                            <div class="min-w-0 flex-1">
                                <template v-if="user?.level != 3 && !incident?.acknowledged">
                                    <span class="flex items-center gap-1.5 px-2 py-0.5 rounded-full bg-red-500 text-red-200 max-w-max"><span class="size-2 rounded-full bg-red-700" />Unacknowledged</span>
                                </template>
                                <h3 class="mt-1 text-lg font-bold text-slate-900">{{ user?.level === 3 ? incident?.author?.name : incident?.author?.division ?? '' }}</h3>
                                <div class="mt-1 flex flex-wrap gap-x-4 gap-y-1 text-xs text-slate-500">
                                    <span class="flex items-center gap-1.5"><User class="size-3.5" />{{ incident?.author?.name }}</span>
                                    <template v-if="user?.level != 3">
                                        <span class="flex items-center gap-1.5"><MapPin class="size-3.5" />{{ incident?.author?.position ?? '' }}</span>
                                    </template>
                                    <template v-else>
                                        <span v-if="!incident?.acknowledged" class="flex items-center gap-1.5 px-2 py-0.5 rounded-full bg-red-500 text-red-200"><span class="size-2 rounded-full bg-red-700" />Unacknowledged</span>
                                        <span v-else class="flex items-center gap-1.5 px-2 py-0.5 rounded-full bg-emerald-500 text-emerald-200"><span class="size-2 rounded-full bg-emerald-700" />Acknowledged</span>
                                    </template>
                                    <span class="flex items-center gap-1.5"><Clock class="size-3.5" />{{ incident?.date ?? '' }}</span>
                                </div>
                            </div>
                            <button class="text-slate-500" @click="toggleMenu(index)">
                                <ChevronUp class="size-5 transition-transform duration-300" :class="{ 'rotate-180': index != openMenu }" />
                            </button>
                        </div>

                        <div class="grid transition-all duration-300 ease-in-out" :class="openMenu == index ? 'grid-rows-[1fr] opacity-100' : 'grid-rows-[0fr] opacity-0'">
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
                                                <div class="rounded-2xl border border-slate-200 bg-white p-4">
                                                    <div class="mb-3 flex items-center gap-2 text-xs text-slate-500">
                                                        <span class="flex size-5 items-center justify-center rounded-full bg-slate-900 font-semibold text-teal-400">{{ idx + 1 }}</span>
                                                        <Type class="size-3.5" />{{ question?.question }}
                                                    </div>
                                                    <p v-if="question?.answer" class="rounded-xl bg-slate-100 p-3 text-sm text-slate-900">{{ question?.answer }}</p>
                                                </div>
                                            </template>
                                            <template v-else-if="question?.type == 'Upload'">
                                                <div class="rounded-2xl border border-slate-200 bg-white p-4">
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
                                    <template v-if="incident?.acknowledged">
                                        <section class="grid gap-3 rounded-xl border border-emerald-200 bg-emerald-50 p-3 sm:grid-cols-[1fr_auto] sm:items-center sm:p-4">
                                            <div class="flex gap-3">
                                                <div class="grid size-9 shrink-0 place-items-center rounded-lg bg-emerald-500 text-white"><ShieldCheck class="size-5" /></div>
                                                <div class="min-w-0">
                                                    <p class="text-sm font-bold text-slate-800">Report Verified & Acknowledged</p>
                                                    <p class="text-xs text-emerald-700">Acknowledged on {{ formatDateTime(incident?.on) }}</p>
                                                </div>
                                            </div>
                                        </section>
                                    </template>
                                    <template v-else>
                                        <template v-if="user?.level == 2">
                                            <Acknowledged :id="incident?.id" @success="successacknowledged" />
                                        </template>
                                        <template v-else-if="user?.level == 3 && user?.role == 'Head'">
                                            <Approval v-if="incident?.approve != true" :id="incident?.id" @success="successacknowledged" />
                                        </template>
                                        <template v-else-if="user?.level == 3 && user?.role != 'Head'">
                                            <template v-if="incident?.approve != true">
                                                <Link :href="route('incident.edit', incident?.id)" class="flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-900 max-w-max active:scale-95 transition-all duration-300"><Pencil class="size-4" />Edit</Link>
                                            </template>
                                            <template v-else>
                                                <p class=" text-xs font-semibold text-slate-400 font-second">Approved at {{ formatDateTime(incident?.approve_at) }}</p>
                                            </template>
                                        </template>
                                        <template v-else />
                                    </template>
                                </div>
                            </div>
                        </div>
                    </div>
                </template>
                <template v-else>
                    <p class="text-center font-primary tex-md text-red-500">No Incidents Report available.</p>
                </template>
            </template>
        </section>

        <section class="mt-6">
            <PaginationNumber :pagination="pagination" :name="'Incidents'" @next="next" @page="page" @prev="prev" />
        </section>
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