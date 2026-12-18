<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';
import { computed, onMounted, ref, watch } from 'vue';
import axios from 'axios';
import { eror, succes } from '@/Helper/Toast';
import SearchAnimation from '@/Components/SearchAnimation.vue';
import { ArrowLeft, CalendarDays, BriefcaseMedical, Check, ChevronUp, UserX, CheckCheck, CircleCheck, Clock, BriefcaseBusiness, FileDown, Sheet } from 'lucide-vue-next';
import PaginationNumber from '@/Components/PaginationNumber.vue';
import vSelect from 'vue-select';
import 'vue-select/dist/vue-select.css';
import { formatTime } from '@/Helper/FormatTime';
import LoadingPrimary from '@/Components/Layout/LoadingPrimary.vue';
import { formatDateTime } from '@/Helper/FormatDateTime';
import { formatDate } from '@/Helper/FormatDate';
import { usePage } from '@inertiajs/vue3';
import FullScreenLoading from '@/Components/FullScreenLoading.vue';

const user = usePage().props?.auth;
const props = defineProps(['months', 'now', 'divisions', 'total', 'approve', 'acknowledged']);
const filterapproval = ref('');
const filteracknowled = ref('');
const filterdivision = ref('');
const filtermonth = ref(props?.now ?? '');
const openAbsenceId = ref(null);
const search = ref('');
const absences = ref([]);
const loading = ref(false);
const loadingdua = ref(false);
const pagination = ref({});
async function get(page = 1) {
    try{
        loading.value = true;
        const response = await axios.get(route('general.absen.index'), {
            params: {
                page: page,
                search: search.value ?? '',
                division: filterdivision.value?.id ?? '',
                month: filtermonth.value?.id ?? '',
                approval: filterapproval.value ?? '',
                acknowledged: filteracknowled.value ?? ''
            }
        });
        absences.value = response?.data?.data ?? [];
        pagination.value = response?.data?.meta ?? {};
        console.log('Absences fetched:', response?.data?.data);
    }catch(error){
        eror(error?.response?.status, error?.response?.data?.message);
    }finally{
        loading.value = false;
    }
}
async function approve(absence) {
    try{
        loadingdua.value = true;
        const response = await axios.patch(route('specific.absen.approval', absence?.approve?.id));
        let data = absences.value?.find(a => a.id === absence.id);
        if(data){
            Object.assign(data, response?.data?.data);
        }
        succes('Success', 'Absence approved successfully.');
    }catch(error){
        eror(error?.response?.status, error?.response?.data?.message);
    }finally{
        loadingdua.value = false;
    }
}
async function acknowledged(absence) {
    try{
        loadingdua.value = true;
        const response = await axios.patch(route('specific.absen.acknowledged', absence?.approve?.acknowledged?.id));
        let data = absences.value?.find(a => a.id === absence.id);
        if(data){
            Object.assign(data, response?.data?.data);
        }
        succes('Success', 'Successfully acknowledged the absence.');
    }catch(error){
        eror(error?.response?.status, error?.response?.data?.message);
    }finally{
        loadingdua.value = false;
    }
}
async function pdf() {
    if(filtermonth.value == ''){
        eror('Failed', 'Please select month first');
        return;
    }
    try{
        loadingdua.value = true;
        const response = await axios.post(route('specific.request.download.pdf.absence',{
            month: filtermonth.value?.id
        }));
        succes('Processing', 'Request download PDF absence has been successfully sent. Please wait for the process to complete.');
        let jobs = JSON.parse(localStorage.getItem('download') || '[]');
        jobs.push(response?.data?.id);
        localStorage.setItem('download', JSON.stringify(jobs));
    }catch(error){
        eror(error?.response?.status, error?.response?.data?.message);
    }finally{
        loadingdua.value = false;
    }
}
async function xlsx() {
    if(filtermonth.value == ''){
        eror('Failed', 'Please select month first');
        return;
    }
    try{
        loadingdua.value = true;
        const response = await axios.post(route('specific.request.download.xlsx.absence',{
            month: filtermonth.value?.id
        }));
        succes('Processing', 'Request download XLSX absence has been successfully sent. Please wait for the process to complete.');
        let jobs = JSON.parse(localStorage.getItem('download') || '[]');
        jobs.push(response?.data?.id);
        localStorage.setItem('download', JSON.stringify(jobs));
    }catch(error){
        eror(error?.response?.status, error?.response?.data?.message);
    }finally{
        loadingdua.value = false;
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
function toggleAbsence(id) {
    openAbsenceId.value = openAbsenceId.value === id ? null : id;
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
onMounted(() => get());
</script>

<template>
    <Head title="Absences" />
    <AuthenticatedLayout>
        <template #header>
            <h1 class="font-semibold">Absences</h1>
        </template>

        <section data-aos="fade-down" class="flex flex-col gap-6 rounded-2xl border border-white/10 bg-gradient-to-r from-slate-900 via-sky-950 to-sky-800 p-6 text-white md:flex-row md:items-center md:justify-between">
            <div class="max-w-xl">
                <p data-aos="fade-right" data-aos-delay="100" class="flex items-center gap-2 text-xs font-semibold text-sky-400"><UserX class="size-4" /> Bali Exotic Marine Park • HR Operations</p>
                <h1 data-aos="fade-right" data-aos-delay="200" class="mt-2 text-xl font-bold">Employee Absences</h1>
                <p data-aos="fade-right" data-aos-delay="300" class="mt-2 text-sm text-slate-300">Review all employee absence records, leave dates, notes, reasons, and supporting photo attachments in one organized view.</p>
            </div>

            <div data-aos="zoom-in" data-aos-delay="400" class="grid gap-3 md:shrink-0">
                <div class="grid grid-cols-3 divide-x divide-white/10 rounded-xl border border-white/20 bg-white/5 backdrop-blur">
                    <div class="p-3">
                        <p class="text-xs text-slate-300">Total Absence</p>
                        <p class="mt-1 text-lg font-bold">{{ props?.total }}</p>
                    </div>
                    <div class="p-3">
                        <p class="text-xs text-slate-300">Total Approved</p>
                        <p class="mt-1 text-lg font-bold text-emerald-300">{{ props?.approve }}</p>
                    </div>
                    <div class="p-3">
                        <p class="text-xs text-slate-300">Total Acknowledged</p>
                        <p class="mt-1 text-lg font-bold text-indigo-300">{{ props?.acknowledged }}</p>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-2 sm:flex sm:justify-end">
                    <button type="button" v-if="user?.api?.includes('specific.request.download.pdf.absence')" @click="pdf" class="flex items-center justify-center gap-2 rounded-lg border border-white/20 bg-white/10 px-4 py-2 text-xs font-semibold hover:bg-white/20">
                        <FileDown class="size-4 text-rose-400" /> Download PDF
                    </button>
                    <button type="button" v-if="user?.api?.includes('specific.request.download.xlsx.absence')" @click="xlsx" class="flex items-center justify-center gap-2 rounded-lg border border-emerald-400/30 bg-emerald-500/20 px-4 py-2 text-xs font-semibold hover:bg-emerald-500/30">
                        <Sheet class="size-4 text-emerald-300" /> Download XLSX
                    </button>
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
                <vSelect v-model="filterapproval" :options="['Approve', 'Waiting']" class="division-select" placeholder="All Approval" />
                <vSelect v-model="filteracknowled" :options="['Acknowledged', 'Waiting']" class="division-select" placeholder="All Acknowledment" />
            </div>
        </section>

        <div v-if="loading" class="my-8">
            <LoadingPrimary />
        </div>
        <div v-else class="my-3 space-y-3">
            <template v-if="absences?.length > 0">
                <article v-for="(absence, i) in absences" :key="absence?.id" class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                    <button type="button" @click="toggleAbsence(absence?.id)" class="flex w-full flex-wrap items-center justify-between gap-3 p-4 text-left lg:flex-nowrap">
                        <div class="flex min-w-0 items-center gap-3">
                            <span class="grid size-8 shrink-0 place-items-center rounded-lg border border-slate-200 bg-slate-50 text-xs font-semibold text-slate-600">{{ (pagination.current_page - 1) * pagination.per_page + i + 1 }}</span>
                            <img :src="absence?.schedule?.templete?.user?.profile ? `/storage/${absence.schedule.templete.user.profile}` : `https://ui-avatars.com/api/?background=2DD4BF&color=fff&name=${absence?.schedule?.templete?.user?.name}`" class="size-11 shrink-0 rounded-full object-cover" />
                            <div class="min-w-0">
                                <p class="truncate text-sm font-semibold text-slate-800">{{ absence?.schedule?.templete?.user?.name ?? 'Unknown employee' }}</p>
                                <p class="truncate text-xs text-slate-500"><span class="font-medium text-slate-800">{{ absence?.schedule?.templete?.user?.division }}</span></p>
                                <p class="truncate text-xs text-slate-500"><span class="font-medium text-slate-800">{{ absence?.schedule?.templete?.user?.position }}</span></p>
                            </div>
                        </div>

                        <div class="flex flex-wrap items-center gap-2 text-xs">
                            
                            <span class="flex items-center gap-1.5 rounded-lg border border-rose-200 bg-rose-50 px-2.5 py-1.5 font-semibold text-rose-600">
                                <BriefcaseBusiness class="size-4" /> {{ absence?.reason?.reason ?? 'No reason' }}
                            </span>
                            <template v-if="absence?.approve?.approve">
                                <span  class="flex items-center gap-1.5 rounded-lg border border-emerald-200 bg-emerald-50 px-2.5 py-1.5 font-semibold text-emerald-700">
                                    <CircleCheck class="size-4" /> Approved
                                </span>
                                <template v-if="absence?.approve?.acknowledged?.acknowledged">
                                    <span class="flex items-center gap-1.5 rounded-lg border border-emerald-200 bg-emerald-50 px-2.5 py-1.5 font-semibold text-emerald-700">
                                        <CheckCheck class="size-4" /> Acknowledged
                                    </span>
                                </template>
                                <template v-else>
                                    <span class="flex items-center gap-1.5 rounded-lg border border-amber-200 bg-amber-50 px-2.5 py-1.5 font-semibold text-amber-700">
                                        <span class="size-1.5 rounded-full bg-amber-500"></span> Waiting acknowledgment
                                    </span>
                                </template>
                            </template>
                            <template v-else>
                                <span class="flex items-center gap-1.5 rounded-lg border border-amber-200 bg-amber-50 px-2.5 py-1.5 font-semibold text-amber-700">
                                    <span class="size-1.5 rounded-full bg-amber-500"></span> Waiting approval
                                </span>
                            </template>
                                
                            <ChevronUp class="size-4 text-slate-500 transition-transform duration-300" :class="{ 'rotate-180': openAbsenceId !== absence?.id }" />
                        </div>
                    </button>

                    <Transition enter-active-class="transition duration-300 ease-out" enter-from-class="-translate-y-2 opacity-0" leave-active-class="transition duration-200 ease-in" leave-to-class="-translate-y-2 opacity-0">
                        <div v-show="openAbsenceId === absence?.id" class="border-t border-slate-200">
                            <div class="grid gap-4 p-4 lg:grid-cols-3">
                                <div class="grid content-start gap-4 sm:grid-cols-2 lg:col-span-2">
                                    <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">Date Information</p>
                                        <p class="mt-2 text-sm font-bold text-slate-900">{{ formatDate(absence?.schedule?.date) }}</p>
                                        <p class="mt-1 text-xs text-slate-500">
                                            <template v-if="absence?.schedule?.templete?.templetetime?.time?.start">
                                                {{ formatTime(absence.schedule.templete.templetetime.time.start) }} – {{ formatTime(absence.schedule.templete.templetetime.time.end) }} WIB
                                            </template>
                                            <template v-else>Shift time unavailable</template>
                                        </p>
                                        <p class="mt-1 text-xs text-slate-500">{{ absence?.schedule?.templete?.name }}</p>
                                    </div>
                                    <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">Reason</p>
                                        <p class="mt-2 text-sm font-bold text-slate-900">{{ absence?.reason?.reason ?? 'No reason provided' }}</p>
                                        <p class="mt-1 text-xs text-slate-500">Submitted at</p>
                                        <p class="mt-1 text-xs text-slate-500 flex items-center justify-start gap-1"><Clock class="size-4 text-sky-600" />{{ formatDateTime(absence?.at) }}</p>
                                    </div>
                                    <div class="rounded-xl border border-slate-200 bg-slate-50 p-4 sm:col-span-2">
                                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">Additional Information</p>
                                        <p class="mt-2 whitespace-pre-line text-sm text-slate-800">{{ absence?.additional ?? 'No additional information provided.' }}</p>
                                    </div>
                                </div>

                                <div class="grid content-start gap-3 rounded-xl border border-slate-200 bg-slate-50 p-4">
                                    <div class="flex items-center justify-between text-xs">
                                        <p class="font-semibold uppercase tracking-wide text-slate-400">Supporting Document</p>
                                        <p v-if="absence?.img" class="flex items-center gap-1 font-semibold text-emerald-600"><Check class="size-4" /> Attached</p>
                                        <p v-else class="text-slate-400">No attachment</p>
                                    </div>
                                    <a v-if="absence?.img" :href="`/storage/${absence?.img}`" target="_blank" rel="noopener noreferrer">
                                        <img :src="`/storage/${absence?.img}`" alt="Absence supporting document" class="aspect-video w-full rounded-lg object-cover" />
                                    </a>
                                    <p v-else class="text-sm text-slate-500">No supporting document was attached.</p>
                                </div>
                            </div>

                            <div class="flex flex-wrap items-center justify-between gap-3 border-t border-slate-200 p-4">
                                <div class="flex flex-wrap items-center gap-x-5 gap-y-1 text-xs text-slate-400">
                                    <span v-if="absence?.approve?.approve" class="flex items-center gap-1.5"><CircleCheck class="size-4 text-emerald-600" /> Approved at: <b class="font-medium">{{ formatDate(absence?.approve?.at) }}</b></span>
                                    <span v-if="absence?.approve?.acknowledged?.acknowledged" class="flex items-center gap-1.5"><CheckCheck class="size-4 text-indigo-600" /> Acknowledged at: <b class="font-medium">{{ formatDate(absence?.approve?.acknowledged?.at) }}</b></span>
                                </div>
                                <div class="grid w-full grid-cols-2 gap-2 sm:flex sm:w-auto">
                                    <button v-if="user?.level == 2 && absence?.approve?.approve && !absence?.approve?.acknowledged?.acknowledged" type="button" @click="acknowledged(absence)" class="flex items-center justify-center gap-2 rounded-lg border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-800 hover:bg-slate-50 active:scale-95 transition-all duration-300">
                                        <CheckCheck class="size-4 text-indigo-600" /> Acknowledged
                                    </button>
                                    <button v-if="user.level == 3 && user?.role == 'Head' && !absence?.approve?.approve" type="button" @click="approve(absence)" class="flex items-center justify-center gap-2 rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-700 active:scale-95 transition-all duration-300">
                                        <CircleCheck class="size-4" /> Approve
                                    </button>
                                </div>
                            </div>
                        </div>
                    </Transition>
                </article>
            </template>
            <template v-else>
                <p class="text-sm text-red-500 text-center font-primary">No absence data available.</p>
            </template>
        </div>

        <FullScreenLoading v-if="loadingdua">
            <LoadingPrimary />
        </FullScreenLoading>
        
        <PaginationNumber :pagination="pagination" :name="'Absences'" @next="next" @page="page" @prev="prev" />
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