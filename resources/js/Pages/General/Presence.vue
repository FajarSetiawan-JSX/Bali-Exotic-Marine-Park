<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';
import { ref, watch, onBeforeUnmount } from 'vue';
import axios from 'axios';
import { eror, succes } from '@/Helper/Toast';
import SearchAnimation from '@/Components/SearchAnimation.vue';
import { ArrowLeft, Fingerprint, CloudUpload, Download } from 'lucide-vue-next';
import vSelect from 'vue-select';
import 'vue-select/dist/vue-select.css';
import FullScreenLoading from '@/Components/FullScreenLoading.vue';
import LoadingPrimary from '@/Components/Layout/LoadingPrimary.vue';
import Upload from '@/Components/Layout/General/Presence/Upload.vue';

const props = defineProps(['months']);
const today = new Date();
const currentMonth = `${today.getFullYear()}-${String(today.getMonth() + 1).padStart(2, '0')}`;
const filtermonth = ref(props.months?.find((month) => month.month === currentMonth) ?? {
    id: null,
    month: currentMonth,
});
const search = ref('');
const presences = ref([]);
const days = ref([]);
const loading = ref(false);
const loadingdua = ref(false);
const modalupdate = ref(false);
const uploadProcessing = ref(false);
const uploadMonthId = ref(null);
let uploadPolling = null;
let checkingUpload = false;
let uploadPollingErrorShown = false;

async function get(page = 1, monthId = filtermonth.value?.id, isUploadPoll = false) {
    try{
        loading.value = true;
        const response = await axios.get(route('specific.presences.index'),{
            params: {
                page: page,
                search: search.value,
                month: monthId ?? ''
            }
        });
        presences.value = response?.data?.data ?? [];
        days.value = response?.data?.days ?? [];
        uploadPollingErrorShown = false;
        return response?.data;
    }catch(error){
        if (!isUploadPoll || !uploadPollingErrorShown) {
            eror(error?.response?.status, error?.response?.data?.message);
            uploadPollingErrorShown = isUploadPoll;
        }
        return null;
    }finally{
        loading.value = false;
    }
}
async function download() {
    if(!filtermonth.value?.id) return eror('Error', 'Please select month first');
    try{
        loadingdua.value = true;
        const response = await axios.post(route('specific.request.download.xlsx.templete.presence', {
            month: filtermonth.value?.id
        }));
        succes('Processing', 'Request download XLSX templete presence has been successfully sent. Please wait for the process to complete.');
        let jobs = JSON.parse(localStorage.getItem('download') || '[]');
        jobs.push(response?.data?.id);
        localStorage.setItem('download', JSON.stringify(jobs));
    }catch(error){
        eror(error?.response?.status, error?.response?.data?.message);
    }finally{
        loadingdua.value = false;
    }
}

function presenceForDay(employee, day) {
    return employee?.presences?.[day] ?? null;
}

function isOff(employee, day) {
    const presence = presenceForDay(employee, day);
    return !presence || (presence.in === null && presence.out === null);
}

function profileUrl(employee) {
    return employee?.profile
        ? `/storage/${employee.profile}`
        : `https://ui-avatars.com/api/?background=2DD4BF&color=fff&name=${encodeURIComponent(employee?.name ?? '')}`;
}

async function pollUpload() {
    if (uploadMonthId.value === null || checkingUpload) return;
    checkingUpload = true;
    try {
        const response = await get(1, uploadMonthId.value, true);
        if (!response) return;
        if (response.uploading === false) {
            clearInterval(uploadPolling);
            uploadPolling = null;
            uploadMonthId.value = null;
            uploadProcessing.value = false;
            succes('Success', 'Presence upload completed successfully.');
        }
    } finally {
        checkingUpload = false;
    }
}

function handlesuccessupload(monthId) {
    modalupdate.value = false;
    const uploadedMonth = props.months?.find((month) => String(month.id) === String(monthId));
    if (uploadedMonth) {
        filtermonth.value = uploadedMonth;
    }
    uploadMonthId.value = monthId;
    uploadProcessing.value = true;
    succes('Processing', 'Presence upload is processing.');
    pollUpload();
    clearInterval(uploadPolling);
    uploadPolling = setInterval(pollUpload, 5000);
}

watch(() => filtermonth.value?.id, () => get(), { immediate: true });
watch(() => search.value, () => get());

onBeforeUnmount(() => {
    clearInterval(uploadPolling);
});
</script>

<template>
    <Head title="Presences" />
    <AuthenticatedLayout>
        <template #header>
            <h1 class="font-semibold">Presences</h1>
        </template>

        <section data-aos="fade-down" class="flex flex-col gap-4 rounded-2xl bg-gradient-to-r from-slate-900 from-30% via-sky-950 to-sky-900 p-6 text-white md:flex-row md:items-center md:justify-between md:px-9">
            <div class="max-w-2xl">
                <p data-aos="fade-right" data-aos-delay="100" class="flex items-center gap-2 text-sm font-semibold text-sky-500"><Fingerprint class="size-4 shrink-0" /> Bali Exotic Marine Park • Attendance</p>
                <h1 data-aos="fade-right" data-aos-delay="200" class="mt-2 text-xl font-bold">Employee Presences</h1>
                <p data-aos="fade-right" data-aos-delay="300" class="mt-2 text-sm text-slate-300">Track daily employee check-in times, review scheduled off-days, and upload attendance logs from biometric or CSV exports.</p>
            </div>

            <div data-aos="zoom-in" data-aos-delay="400" class="flex flex-col gap-3 sm:flex-row md:shrink-0 md:flex-col">
                <button type="button" @click="modalupdate = true" :disabled="uploadProcessing" class="flex items-center justify-center gap-2 rounded-lg bg-sky-500 px-7 py-3 text-sm font-semibold shadow-lg shadow-sky-500/20 transition hover:bg-sky-400 active:scale-95 disabled:cursor-not-allowed disabled:opacity-60"><CloudUpload class="size-4" /> Upload Presences</button>
                <button type="button" @click="download" :disabled="loadingdua" class="flex items-center justify-center gap-2 rounded-lg border border-white/20 bg-white/10 px-5 py-3 text-sm font-semibold text-slate-200 transition hover:bg-white/20 active:scale-95"><Download class="size-4" /> Download Template</button>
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
                <vSelect v-model="filtermonth" :options="props?.months" label="month" class="division-select" placeholder="Default Month" />
            </div>
        </section>

        <p v-if="uploadProcessing" class="mb-3 text-sm font-medium text-sky-700">
            Upload bulan {{ filtermonth?.month }} sedang diproses. Tabel akan diperbarui otomatis setelah selesai.
        </p>

        <div class="w-full overflow-x-auto rounded-xl border border-gray-200 bg-white">
            <table class="w-full border-separate border-spacing-0 text-center text-xs [&_td]:border-b [&_td]:border-r [&_td]:border-gray-100 [&_td]:p-2 [&_th]:border-b [&_th]:border-r [&_th]:border-gray-100 [&_th]:p-2 [&_tr>:last-child]:border-r-0 [&_tbody_tr:last-child>td]:border-b-0">
                <thead class="text-gray-500">
                    <tr>
                        <th rowspan="2" class="sticky left-0 z-20 hidden w-12 min-w-12 bg-white sm:table-cell">NO</th>
                        <th rowspan="2" class="sticky left-0 z-20 min-w-40 bg-white text-left uppercase sm:left-12 sm:min-w-56">Employee</th>
                        <th v-for="day in days" :key="day.date" colspan="2">
                            <p class="text-sm font-semibold text-gray-900">{{ day.number }}</p>
                            <p class="font-medium">{{ day.weekday }}</p>
                        </th>
                    </tr>
                    <tr class="bg-gray-50">
                        <template v-for="day in days" :key="day.date">
                            <th class="min-w-14 text-emerald-600 [border-right-style:dashed]">IN</th>
                            <th class="min-w-14">OUT</th>
                        </template>
                    </tr>
                </thead>
                <tbody class="font-medium text-gray-700">
                    <tr v-if="loading && presences.length === 0">
                        <td :colspan="2 + days.length * 2" class="py-8 text-gray-500">Loading presences...</td>
                    </tr>
                    <tr v-else-if="presences.length === 0">
                        <td :colspan="2 + days.length * 2" class="py-8 text-gray-500">No presences found for this month.</td>
                    </tr>
                    <tr v-for="(employee, index) in presences" :key="employee.id">
                        <td class="sticky left-0 z-10 hidden bg-white text-gray-500 sm:table-cell">{{ index + 1 }}</td>
                        <td class="sticky left-0 z-10 bg-white text-left sm:left-12">
                            <div class="flex items-center gap-3">
                                <img :src="profileUrl(employee)" :alt="employee.name" class="size-10 shrink-0 rounded-full object-cover">
                                <div class="min-w-0">
                                    <p class="text-sm font-semibold text-gray-900">{{ employee.name }}</p>
                                    <span class="rounded-sm bg-blue-50 px-1.5 text-blue-700">{{ employee.division }}</span>
                                    <p class="mt-1 font-normal text-gray-500">{{ employee.position }}</p>
                                </div>
                            </div>
                        </td>
                        <template v-for="day in days" :key="day.date">
                            <td v-if="isOff(employee, day.number)" colspan="2" class="bg-gray-50 text-gray-500">OFF</td>
                            <template v-else>
                                <td class="[border-right-style:dashed]">{{ presenceForDay(employee, day.number)?.in ?? '-' }}</td>
                                <td>{{ presenceForDay(employee, day.number)?.out ?? '-' }}</td>
                            </template>
                        </template>
                    </tr>
                </tbody>
            </table>
        </div>

        <Upload v-if="modalupdate" @close="modalupdate = false" :months="props?.months" @success="handlesuccessupload" />

        <FullScreenLoading v-if="loadingdua">
            <LoadingPrimary />
        </FullScreenLoading>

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