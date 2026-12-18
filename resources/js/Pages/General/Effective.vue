<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import { computed, onMounted, ref, watch } from 'vue';
import axios from 'axios';
import 'aos/dist/aos.css';
import { eror, succes } from '@/Helper/Toast';
import { CalendarDays, FileText, FileSpreadsheet, CalendarCheck, Plus, Undo2 } from 'lucide-vue-next';
import vSelect from 'vue-select';
import 'vue-select/dist/vue-select.css';
import LoadingPrimary from '@/Components/Layout/LoadingPrimary.vue';
import FullScreenLoading from '@/Components/FullScreenLoading.vue';
import { formatTime } from '@/Helper/FormatTime';
import { usePage } from '@inertiajs/vue3';
import NavLink from '@/Components/NavLink.vue';
import Absen from '@/Components/Layout/General/Schedule/Absen.vue';

const user = usePage().props?.auth;
const props = defineProps(['months', 'reasons', 'now']);
const filtermonth = ref(props?.now ?? '');
const dates = ref([]);
const month = ref('');
const selectedDateId = ref(null);
const loading = ref(false);
const loadingdownload = ref(false);
const modalabsen = ref(false);
const weekdays = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'];

function parseDate(date) {
    const [year, month, day] = String(date).slice(0, 10).split('-').map(Number);
    return new Date(year, month - 1, day);
}
const today = computed(() => {
    const now = new Date();
    const year = now.getFullYear();
    const month = String(now.getMonth() + 1).padStart(2, '0');
    const day = String(now.getDate()).padStart(2, '0');
    return `${year}-${month}-${day}`;
});
const calendarTitle = computed(() => {
    const [year, monthNumber] = month.value.split('-').map(Number);
    if (!year || !monthNumber) return 'Effective Schedule';
    return new Intl.DateTimeFormat('en-US', { month: 'long', year: 'numeric' })
        .format(new Date(year, monthNumber - 1, 1));
});

const calendarCells = computed(() => {
    const sortedDates = [...dates.value].sort((first, second) =>
        parseDate(first.date) - parseDate(second.date)
    );
    if (!sortedDates.length) return [];

    const mondayOffset = (parseDate(sortedDates[0].date).getDay() + 6) % 7;
    return [...Array(mondayOffset).fill(null), ...sortedDates];
});

const selectedDate = computed(() =>
    dates.value.find((date) => date.id === selectedDateId.value) ?? null
);
const myschedule = computed(() => {
    if (!selectedDate.value) return null;
    return selectedDate.value?.schedule?.find((schedule) => {
        return schedule.templete?.user?.id === user?.user?.id;
    }) ?? null
});
const allowedAbsence = computed(() => {
    if(user?.role == 'Head'){
        return !myschedule.value?.absence?.approve?.acknowledged?.acknowledged ? true : false;
    }else{
        return !myschedule.value?.absence?.approve?.approve ? true : false;
    }
});
const isPastDate = computed(() => {
    return selectedDate.value?.date < today.value;
});
function dayNumber(date) {
    return parseDate(date).getDate();
}

function formatLongDate(date) {
    return new Intl.DateTimeFormat('id-ID', {
        weekday: 'long',
        month: 'long',
        day: 'numeric',
        year: 'numeric',
    }).format(parseDate(date));
}

function offCount(date) {
    return date.schedule?.filter((schedule) => schedule.templete?.name === 'Off Day').length ?? 0;
}

function scheduleName(schedule) {
    return schedule.templete?.user?.name ?? schedule.templete?.name ?? '—';
}
function scheduleDivision(schedule) {
    return schedule.templete?.user?.division ?? '—';
}
function schedulePosition(schedule) {
    return schedule.templete?.user?.position ?? '—';
}

function scheduleTime(schedule) {
    const time = schedule.templete?.time;
    return time ? `${formatTime(time.start)} - ${formatTime(time.end)}` : '—';
}

async function get() {
    try {
        loading.value = true;
        const response = await axios.get(route('general.effective.schedule.index'), { 
            params: {
                month: filtermonth.value?.month ?? null
            } 
        });
        const result = response?.data?.data;
        dates.value = result?.date ?? [];
        selectedDateId.value = dates.value[0]?.id ?? null;
    } catch (error) {
        eror(error?.response?.status, error?.response?.data?.message);
    } finally {
        loading.value = false;
    }
}
async function pdf() {
    if(!filtermonth.value) {
        eror('Error', 'Please select a month first.');
        return;
    }
    try{
        loadingdownload.value = true;
        const response = await axios.post(route('specific.request.download.pdf.schedule.effective'), {
            month: filtermonth.value?.id
        });
        succes('Processing', 'Request download PDF effective schedule has been successfully sent. Please wait for the process to complete.');
        let jobs = JSON.parse(localStorage.getItem('download') || '[]');
        jobs.push(response?.data?.id);
        localStorage.setItem('download', JSON.stringify(jobs));
    }catch(error){
        eror(error?.response?.status, error?.response?.data?.message);
    }finally{
        loadingdownload.value = false;
    }
}
async function xlsx() {
    if(!filtermonth.value) {
        eror('Error', 'Please select a month first.');
        return;
    }
    try{
        loadingdownload.value = true;
        const response = await axios.post(route('specific.request.download.xlsx.schedule.effective'), {
            month: filtermonth.value?.id
        });
        succes('Processing', 'Request download XLSX effective schedule has been successfully sent. Please wait for the process to complete.');
        let jobs = JSON.parse(localStorage.getItem('download') || '[]');
        jobs.push(response?.data?.id);
        localStorage.setItem('download', JSON.stringify(jobs));
    }catch(error){
        eror(error?.response?.status, error?.response?.data?.message);
    }finally{
        loadingdownload.value = false;
    }
}
function handlesuccessabsen(respon){
    if(respon){
        myschedule.value = respon;
    }
    modalabsen.value = false;
}
watch(filtermonth, (selectedMonth) => get());
onMounted(() => {
    get();
});
</script>

<template>
    <Head title="Effective Schedule" />
    <AuthenticatedLayout>
        <template #header>
            <h1 class="font-semibold">Effective Schedule</h1>
        </template>

        <!-- SECTION 1: HEADER -->
        <header data-aos="fade-down" class="grid gap-4 rounded-2xl bg-slate-900 p-4 text-white sm:grid-cols-[1fr_auto] sm:items-center sm:p-6">
            <div class="flex items-start gap-3">
                <span data-aos="zoom-in" data-aos-delay="200" class="grid size-10 shrink-0 place-items-center rounded-xl bg-sky-500/20 text-sky-300"><CalendarDays class="size-5" /></span>
                <div>
                    <div class="flex flex-wrap items-center gap-2" data-aos="fade-up" data-aos-delay="300">
                        <h2 class="text-xl font-bold sm:text-2xl">Effective Schedule</h2>
                        <span class="rounded-full bg-sky-500/20 px-2 py-0.5 text-xs text-sky-200">Bali Exotic Marine Park</span>
                    </div>
                    <p data-aos="fade-up" data-aos-delay="400" class="mt-1 max-w-xl text-xs text-slate-300 sm:text-sm">Monitor daily staff off-duty rosters, inspect shift assignments across all 31 days, and manage absences or reschedules in one place.</p>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-2 sm:flex" data-aos="fade-left" data-aos-delay="500">
                <template v-if="user?.web.includes('head.schedule.daily.create')">
                    <NavLink v-if="filtermonth?.id && user?.user?.id" :href="route('head.schedule.daily.create', {user: user?.user?.id, month: filtermonth?.id})" class="inline-flex w-full items-center justify-center gap-2 rounded-lg bg-white/95 px-4 py-2.5 text-sm md:text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-white active:scale-95 sm:w-auto">
                        <Plus class="h-3.5 w-3.5" />
                        Create New Schedule
                    </NavLink>
                    <button v-else type="button" class="inline-flex w-full items-center justify-center gap-2 rounded-lg bg-white/50 px-4 py-2.5 text-sm md:text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-white/65 active:scale-95 sm:w-auto" @click="eror('Error', 'Please select a month first.')">
                        <Plus class="h-3.5 w-3.5" />
                        Create New Schedule
                    </button>
                </template>
                <template v-if="user?.api?.includes('specific.request.download.pdf.schedule.effective') && user?.api?.includes('specific.request.download.xlsx.schedule.effective')">
                    <button type="button" @click="pdf" class="flex items-center justify-center gap-2 rounded-lg bg-white px-3 py-2 text-xs font-semibold text-slate-800 sm:text-sm"><FileText class="size-4 text-red-500" />Download PDF</button>
                    <button type="button" @click="xlsx" class="flex items-center justify-center gap-2 rounded-lg bg-sky-500 px-3 py-2 text-xs font-semibold text-white sm:text-sm"><FileSpreadsheet class="size-4" />Download XLSX</button>
                </template>
            </div>
        </header>

        <!-- SECTION 2: CALENDAR -->
        <section class="rounded-2xl border border-slate-200 bg-white p-3 sm:p-5 my-5">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h2 class="text-lg font-bold sm:text-xl">{{ calendarTitle }}</h2>
                    <p class="text-xs text-slate-500">Days with off-duty staff show a count. Select a date to see shifts and absences.</p>
                </div>
                <div class="flex flex-wrap items-center gap-3 text-xs text-slate-500">
                    <span class="flex items-center gap-1"><i class="size-2 rounded-full bg-orange-400"></i>Staff Off</span>
                    <span class="flex items-center gap-1"><i class="size-2 rounded-full bg-sky-500"></i>Selected Date</span>
                    <div class="relative z-20 flex items-center rounded-lg border border-slate-200">
                        <vSelect v-model="filtermonth" :options="props?.months ?? []" label="month" class="division-select" placeholder="Default Month" />
                    </div>
                </div>
            </div>

            <div class="mt-4 overflow-x-auto">
                <div class="grid min-w-[20rem] grid-cols-7 gap-1 text-center text-xs font-medium text-slate-500">
                    <span v-for="weekday in weekdays" :key="weekday">{{ weekday }}</span>
                </div>
                <template v-if="loading">
                    <div class="my-6">
                        <LoadingPrimary />
                    </div>
                </template>
                <template v-else>
                    <div class="mt-1 grid min-w-[20rem] grid-cols-7 gap-1">
                        <template v-for="(day, index) in calendarCells" :key="day?.id ?? `empty-${index}`">
                            <div v-if="!day" class="min-h-14 rounded-lg border border-transparent sm:min-h-24"></div>
                            <button v-else type="button" @click="selectedDateId = day.id, console.log(day)" :aria-pressed="selectedDateId === day.id" :class="selectedDateId === day.id ? 'border-sky-500 ring-2 ring-sky-200' : 'border-slate-200 hover:border-slate-300'" class="flex min-h-14 min-w-0 flex-col gap-0.5 rounded-lg border p-1 text-left sm:min-h-24 sm:p-2">
                                <p class="flex w-full flex-col items-end text-xs sm:flex-row sm:items-center sm:justify-between">
                                    <b>{{ dayNumber(day.date) }}</b>
                                    <small v-if="offCount(day)" class="font-semibold text-orange-500">{{ offCount(day) }} off</small>
                                </p>
                                <i v-for="schedule in day?.schedule?.filter((schedule) => !schedule.templete?.time)" :key="schedule.id" class="hidden truncate rounded-full bg-slate-100 px-1.5 text-xs not-italic sm:block">{{ scheduleName(schedule) }}</i>
                            </button>
                        </template>
                    </div>
                </template>
            </div>
        </section>

        <!-- SECTION 3: DAILY DETAIL -->
        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-200 p-3 sm:p-5">
                <div class="flex items-center gap-3">
                    <span class="grid size-9 place-items-center rounded-lg bg-sky-100 text-sky-600"><CalendarCheck class="size-5" /></span>
                    <div>
                        <h2 class="text-lg font-bold sm:text-xl">{{ selectedDate ? formatLongDate(selectedDate.date) : 'Select a date' }}</h2>
                        <p class="text-xs text-slate-500">Employee shift roster and attendance actions for this date</p>
                    </div>
                </div>
                <div class="flex gap-2 text-xs font-medium">
                    <template v-if="myschedule && !isPastDate">
                        <button v-if="user?.level == 3" type="button" :disabled="myschedule?.absence" :class="myschedule?.absence ? 'opacity-50 cursor-not-allowed' : 'opacity-100 cursor-pointer active:scale-95 transition-all duration-300'" @click="modalabsen = true" class="flex items-center justify-center px-3 py-1.5 gap-x-2 bg-red-600 hover:bg-red-500 rounded-lg text-white text-xs font-second">
                            <span>Absence submission</span>
                        </button>
                        <Link :href="route('reschedule.create', myschedule.id)" class="flex items-center justify-center px-3 py-1.5 gap-x-2 border border-slate-200 hover:bg-emerald-50 rounded-lg text-slate-700 active:scale-95 transition-all duration-300 text-xs font-second">
                            <Undo2 size="14" />
                            <span>Reschedule</span>
                        </Link>
                    </template>
                    <template v-else>
                        <span class="text-xs text-slate-400">No actions available</span>
                    </template>
                </div>
            </div>

            <div v-if="selectedDate?.schedule?.length" class="grid grid-cols-1 gap-3 p-3 sm:grid-cols-2 lg:grid-cols-3">
                <div v-for="schedule in selectedDate.schedule" :key="schedule.id" class="grid grid-cols-2 items-start gap-3 rounded-xl border border-slate-200 p-3 text-sm">
                    <span class="col-span-2 font-semibold">
                        {{ scheduleName(schedule) }}
                    </span>
                    <span><small class="mb-1 block text-xs text-slate-400">Division</small>{{ scheduleDivision(schedule) }}</span>
                    <span><small class="mb-1 block text-xs text-slate-400">Position</small>{{ schedulePosition(schedule) }}</span>
                    <span><small class="mb-1 block text-xs text-slate-400">Shift</small>{{ schedule.templete?.name ?? '—' }}</span>
                    <span><small class="mb-1 block text-xs text-slate-400">Hours</small>{{ scheduleTime(schedule) }}</span>
                    <span><small class="mb-1 block text-xs text-slate-400">Absence</small><span v-if="schedule?.absence?.show" class="text-red-600 font-semibold">{{ schedule?.absence?.reason }}</span></span>
                </div>
            </div>
            <p v-else class="p-5 text-sm text-slate-500">No schedules for this date.</p>
        </section>

        <FullScreenLoading v-if="loadingdownload">
            <LoadingPrimary />
        </FullScreenLoading>
        
        <Absen v-if="modalabsen" @close="modalabsen = false" @success="handlesuccessabsen" :schedule="myschedule" :reasons="props?.reasons" />
    </AuthenticatedLayout>
</template>

<style scoped>
/* Container utama */
:deep(.division-select) {
    width: max-content;
    min-width: 180px;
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