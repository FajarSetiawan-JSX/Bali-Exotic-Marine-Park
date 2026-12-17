<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';
import { computed, onMounted, ref } from 'vue';
import axios from 'axios';
import { eror } from '@/Helper/Toast';
import SearchAnimation from '@/Components/SearchAnimation.vue';
import { ArrowLeft, CalendarDays, BriefcaseMedical, Check, ChevronUp, UserX } from 'lucide-vue-next';
import PaginationNumber from '@/Components/PaginationNumber.vue';
import vSelect from 'vue-select';
import 'vue-select/dist/vue-select.css';
import { formatTime } from '@/Helper/FormatTime';

const filterReason = ref('');
const openAbsenceId = ref(null);
const search = ref('');
const absences = ref([]);
const loading = ref(false);
const pagination = ref({});
async function get(page = 1) {
    try{
        loading.value = true;
        const response = await axios.get(route('general.absen.index'), {
            params: {
                page: page,
            }
        });
        absences.value = response?.data?.data ?? [];
        pagination.value = response?.data?.meta ?? {};
    }catch(error){
        eror(error?.response?.status, error?.response?.data?.message);
    }finally{
        loading.value = false;
    }
}
function parseDate(value) {
    const [year, month, day] = String(value ?? '').slice(0, 10).split('-').map(Number);
    if (!year || !month || !day) return null;
    return new Date(year, month - 1, day);
}
function formatAbsenceDate(value, options) {
    const date = parseDate(value);
    return date ? new Intl.DateTimeFormat('id-ID', options).format(date) : 'Date unavailable';
}
function initials(name) {
    return String(name ?? '?')
        .split(/\s+/)
        .filter(Boolean)
        .slice(0, 2)
        .map(part => part[0])
        .join('')
        .toUpperCase() || '?';
}
const reasonOptions = computed(() => [
    ...new Set(absences.value.map(absence => absence?.reason?.reason).filter(Boolean))
]);
const filteredAbsences = computed(() => {
    const query = search.value.trim().toLowerCase();
    return absences.value.filter(absence => {
        const searchableText = [
            absence?.schedule?.templete?.user?.name,
            absence?.reason?.reason,
            absence?.additional,
        ].filter(Boolean).join(' ').toLowerCase();
        return (!query || searchableText.includes(query))
            && (!filterReason.value || absence?.reason?.reason === filterReason.value);
    });
});
const activePeriod = computed(() => {
    const date = absences.value[0]?.schedule?.date;
    return date
        ? formatAbsenceDate(date, { month: 'long', year: 'numeric' })
        : 'No records';
});
const totalRecords = computed(() => pagination.value?.total ?? absences.value.length);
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

        <section data-aos="fade-down" class="flex flex-col gap-4 rounded-2xl bg-gradient-to-r from-slate-900 via-sky-950 to-sky-800 p-6 text-white md:flex-row md:items-center md:justify-between">
            <div class="max-w-xl">
                <p data-aos="fade-right" data-aos-delay="100" class="flex items-center gap-2 text-xs font-semibold text-sky-400"><UserX class="size-4" /> Bali Exotic Marine Park • HR Operations</p>
                <h1 data-aos="fade-right" data-aos-delay="200" class="mt-2 text-xl font-bold">Employee Absences</h1>
                <p data-aos="fade-right" data-aos-delay="300" class="mt-1 text-sm text-slate-300">Review all employee absence records, leave dates, notes, reasons, and supporting photo attachments in one organized view.</p>
            </div>

            <div data-aos="zoom-in" data-aos-delay="400" class="grid grid-cols-2 gap-4 rounded-xl border border-white/10 bg-white/5 p-4 backdrop-blur md:shrink-0">
                <div>
                    <p class="text-xs text-slate-400">Active Period</p>
                    <p class="text-md font-bold">{{ activePeriod }}</p>
                </div>
                <div class="border-l border-white/10 pl-4">
                    <p class="text-xs text-slate-400">Total Records</p>
                    <p class="text-md font-bold text-sky-400">{{ totalRecords }}</p>
                </div>
            </div>
        </section>

        <section class="space-y-4 my-5">
            <div class="flex items-center justify-between flex-wrap bg-white p-3 rounded-t-lg">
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
                <vSelect v-model="filterReason" :options="reasonOptions" class="division-select" placeholder="All Reasons" />
            </div>
        </section>

        <div v-if="loading" class="my-8 rounded-xl bg-white p-6 text-center text-sm text-slate-500">
            Loading absence records...
        </div>
        <div v-else-if="filteredAbsences.length === 0" class="my-8 rounded-xl bg-white p-6 text-center text-sm text-slate-500">
            No absence records found.
        </div>
        <div v-else class="my-3 space-y-3">
            <article v-for="absence in filteredAbsences" :key="absence.id" class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <button type="button" @click="toggleAbsence(absence.id)" class="flex w-full flex-wrap items-center justify-between gap-3 p-4 text-left sm:flex-nowrap">
                    <div class="flex min-w-0 items-center gap-3">
                        <div class="flex size-12 shrink-0 items-center justify-center rounded-full bg-sky-100 font-semibold text-sky-700">
                            {{ initials(absence?.schedule?.templete?.user?.name) }}
                        </div>
                        <div class="min-w-0">
                            <p class="flex flex-wrap items-center gap-2 text-sm font-semibold text-slate-800">
                                {{ absence?.schedule?.templete?.user?.name ?? 'Unknown employee' }}
                                <span class="rounded-md bg-slate-100 px-2 font-mono text-xs text-slate-500">ABS-{{ absence.id }}</span>
                            </p>
                            <p class="truncate text-xs text-slate-500">{{ absence?.schedule?.templete?.name ?? 'Scheduled shift' }}</p>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center gap-3 text-xs text-slate-600">
                        <span class="flex items-center gap-1.5">
                            <CalendarDays class="size-4 text-sky-600" />
                            {{ formatAbsenceDate(absence?.schedule?.date, { day: '2-digit', month: 'short', year: 'numeric' }) }}
                        </span>
                        <span class="flex items-center gap-1.5 rounded-lg border border-rose-200 bg-rose-50 px-2 py-1 font-semibold text-rose-600">
                            <BriefcaseMedical class="size-4" />
                            {{ absence?.reason?.reason ?? 'No reason' }}
                        </span>
                        <span v-if="absence?.approve?.approve" class="flex items-center gap-1 rounded-lg bg-emerald-50 px-2 py-1 font-semibold text-emerald-700">
                            <Check class="size-3.5" /> Approved
                        </span>
                        <span v-else class="rounded-lg bg-amber-50 px-2 py-1 font-semibold text-amber-700">Waiting approval</span>
                        <ChevronUp class="size-4 transition-transform duration-300" :class="{ 'rotate-180': openAbsenceId !== absence.id }" />
                    </div>
                </button>

                <Transition enter-active-class="transition duration-300 ease-out" enter-from-class="-translate-y-2 opacity-0" leave-active-class="transition duration-200 ease-in" leave-to-class="-translate-y-2 opacity-0">
                    <div v-show="openAbsenceId === absence.id" class="grid gap-4 border-t border-slate-200 bg-slate-50 p-4 lg:grid-cols-2">
                        <div class="grid content-start gap-4 sm:grid-cols-2">
                            <div class="rounded-xl border border-slate-200 bg-white p-4">
                                <p class="text-xs text-slate-500">Date Information</p>
                                <p class="mt-1 text-sm font-semibold text-slate-800">
                                    {{ formatAbsenceDate(absence?.schedule?.date, { weekday: 'long', day: '2-digit', month: 'long', year: 'numeric' }) }}
                                </p>
                                <p class="text-xs text-slate-500">
                                    {{ absence?.schedule?.templete?.templetetime?.time?.name ?? 'Shift time unavailable' }}
                                    <template v-if="absence?.schedule?.templete?.templetetime?.time?.start">
                                        ({{ formatTime(absence.schedule.templete.templetetime.time.start) }} – {{ formatTime(absence.schedule.templete.templetetime.time.end) }})
                                    </template>
                                </p>
                            </div>
                            <div class="rounded-xl border border-slate-200 bg-white p-4">
                                <p class="text-xs text-slate-500">Reason</p>
                                <p class="mt-1 text-sm font-semibold text-slate-800">{{ absence?.reason?.reason ?? 'No reason provided' }}</p>
                            </div>
                            <div class="rounded-xl border border-slate-200 bg-white p-4 sm:col-span-2">
                                <p class="text-xs text-slate-500">Additional information</p>
                                <p class="mt-1 whitespace-pre-line text-sm text-slate-800">{{ absence?.additional ?? 'No additional information provided.' }}</p>
                            </div>
                        </div>

                        <div class="grid content-start gap-3 rounded-xl border border-slate-200 bg-white p-4">
                            <div class="flex items-center justify-between text-xs">
                                <p class="text-slate-500">Supporting document</p>
                                <p v-if="absence?.img" class="font-semibold text-emerald-600">Attached</p>
                                <p v-else class="text-slate-400">No attachment</p>
                            </div>
                            <a v-if="absence?.img" :href="`/storage/${absence.img}`" target="_blank" rel="noopener noreferrer">
                                <img :src="`/storage/${absence.img}`" alt="Absence supporting document" class="aspect-video w-full rounded-lg object-cover" />
                            </a>
                            <p v-else class="text-sm text-slate-500">No supporting document was attached.</p>
                        </div>
                    </div>
                </Transition>
            </article>
        </div>
        
        <PaginationNumber :pagination="pagination" :name="'Absences'" @next="next" @page="page" @prev="prev" />
    </AuthenticatedLayout>
</template>

<style scoped>
/* Container utama */
:deep(.division-select) {
    width: auto;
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