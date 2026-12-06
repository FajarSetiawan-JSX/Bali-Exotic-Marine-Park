<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';
import { onMounted, ref, watch, onBeforeUnmount } from 'vue';
import axios from 'axios';
import { eror, succes } from '@/Helper/Toast';
import SearchAnimation from '@/Components/SearchAnimation.vue';
import { FileText, Check, SquarePen, ArrowLeft, Pen, Eye, EyeOff, ShieldX, Trash, Sheet, LucideSheet, Fingerprint, CloudUpload } from 'lucide-vue-next';
import PaginationNumber from '@/Components/PaginationNumber.vue';
import { usePage } from '@inertiajs/vue3';
import vSelect from 'vue-select';
import 'vue-select/dist/vue-select.css';

const user = usePage().props?.auth;
const props = defineProps(['permissions']);
const filterpermission = ref('');
const search = ref('');
const presences = ref([]);
const loading = ref(false);
const pagination = ref({});
async function get(page = 1) {
    try{
        loading.value = true;
        const response = await axios.get(route('user.contract.index'),{
            params: {
                page: page,
                search: search.value,
            }
        });
        presences.value = response?.data?.data ?? [];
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
watch(() => filterpermission.value, (filter) => {
    if(filter != ''){
        return get();
    };
    return get();
});
</script>

<template>
    <Head title="Presences" />
    <AuthenticatedLayout>
        <template #header>
            <h1 class="font-semibold">Presences</h1>
        </template>

        <section data-aos="fade-down" class="flex flex-col gap-4 rounded-2xl bg-gradient-to-r from-slate-900 via-sky-950 to-sky-800 p-6 text-white md:flex-row md:items-center md:justify-between">
            <div class="max-w-xl">
                <p data-aos="fade-right" data-aos-delay="100" class="flex items-center gap-2 text-xs font-semibold text-sky-400"><Fingerprint class="size-4" /> Bali Exotic Marine Park • Attendance</p>
                <h1 data-aos="fade-right" data-aos-delay="200" class="mt-2 text-xl font-bold">Employee Presences</h1>
                <p data-aos="fade-right" data-aos-delay="300" class="mt-1 text-sm text-slate-300">Track daily employee check-in times, review scheduled off-days, and upload attendance logs from biometric or CSV exports.</p>
            </div>

            <button data-aos="zoom-in" data-aos-delay="400" type="button" class="flex items-center justify-center gap-2 rounded-lg bg-sky-500 px-5 py-3 text-sm font-semibold text-white hover:bg-sky-400 md:shrink-0"><CloudUpload class="size-4" /> Upload Presences</button>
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
                <vSelect v-model="filterpermission" :options="props?.permissions" label="name" class="division-select" placeholder="Default Month" />
            </div>
        </section>

        <div class="w-full overflow-x-auto rounded-xl border border-gray-200 bg-white">
            <table class="w-full border-separate border-spacing-0 text-xs">
                <thead>
                    <tr>
                        <th class="sticky left-0 z-20 w-40 min-w-40 border-b border-r border-gray-200 bg-white p-3 text-left font-semibold uppercase text-gray-700 sm:w-56 sm:min-w-56">Employee Name</th>
                        <th v-for="n in 31" :key="n" class="min-w-28 border-b border-r border-gray-200 p-2 text-center last:border-r-0" :class="[4, 5].includes((n - 1) % 7) ? 'bg-gray-100' : 'bg-white'">
                            <p class="text-sm font-semibold text-gray-900">{{ n }}</p>
                            <p class="font-medium text-gray-500">{{ ['Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun', 'Mon'][(n - 1) % 7] }}</p>
                        </th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="sticky left-0 z-10 border-b border-r border-gray-200 bg-white p-3">
                            <div class="flex items-center gap-3">
                            <span class="grid size-9 shrink-0 place-items-center rounded-full bg-slate-900 text-xs font-semibold text-white">MW</span>
                            <div class="min-w-0">
                                <p class="truncate text-sm font-semibold text-gray-900">Made Wijaya</p>
                                <p class="truncate text-gray-500">Marine Trainer</p>
                            </div>
                            </div>
                        </td>
                        <td v-for="n in 31" :key="n" class="border-b border-r border-gray-200 p-2 text-center last:border-r-0" :class="n % 7 === 0 ? 'bg-gray-100' : 'bg-white'">
                            <div class="grid justify-items-center gap-1">
                            <span class="grid size-4 place-items-center rounded-sm" :class="n % 7 === 0 ? 'border border-gray-400 bg-white' : 'bg-emerald-500 text-white'">
                                <Check v-if="n % 7 !== 0" class="size-3" :stroke-width="3" />
                            </span>
                            <span class="whitespace-nowrap font-medium text-gray-700">{{ n % 7 === 0 ? 'OFF' : '08:00-17:00' }}</span>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td class="sticky left-0 z-10 border-b border-r border-gray-200 bg-white p-3">
                            <div class="flex items-center gap-3">
                            <span class="grid size-9 shrink-0 place-items-center rounded-full bg-slate-900 text-xs font-semibold text-white">KA</span>
                            <div class="min-w-0">
                                <p class="truncate text-sm font-semibold text-gray-900">Kadek Ayu Lestari</p>
                                <p class="truncate text-gray-500">Guest Relations</p>
                            </div>
                            </div>
                        </td>
                        <td v-for="n in 31" :key="n" class="border-b border-r border-gray-200 p-2 text-center last:border-r-0" :class="n % 7 === 6 ? 'bg-gray-100' : 'bg-white'">
                            <div class="grid justify-items-center gap-1">
                            <span class="grid size-4 place-items-center rounded-sm" :class="n % 7 === 6 ? 'border border-gray-400 bg-white' : 'bg-emerald-500 text-white'">
                                <Check v-if="n % 7 !== 6" class="size-3" :stroke-width="3" />
                            </span>
                            <span class="whitespace-nowrap font-medium text-gray-700">{{ n % 7 === 6 ? 'OFF' : '08:30-17:30' }}</span>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td class="sticky left-0 z-10 border-b border-r border-gray-200 bg-white p-3">
                            <div class="flex items-center gap-3">
                            <span class="grid size-9 shrink-0 place-items-center rounded-full bg-slate-900 text-xs font-semibold text-white">PP</span>
                            <div class="min-w-0">
                                <p class="truncate text-sm font-semibold text-gray-900">Putu Pratama</p>
                                <p class="truncate text-gray-500">Lead Aquarist</p>
                            </div>
                            </div>
                        </td>
                        <td v-for="n in 31" :key="n" class="border-b border-r border-gray-200 p-2 text-center last:border-r-0" :class="n % 7 === 5 ? 'bg-gray-100' : 'bg-white'">
                            <div class="grid justify-items-center gap-1">
                            <span class="grid size-4 place-items-center rounded-sm" :class="n % 7 === 5 ? 'border border-gray-400 bg-white' : 'bg-emerald-500 text-white'">
                                <Check v-if="n % 7 !== 5" class="size-3" :stroke-width="3" />
                            </span>
                            <span class="whitespace-nowrap font-medium text-gray-700">{{ n % 7 === 5 ? 'OFF' : '07:00-16:00' }}</span>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td class="sticky left-0 z-10 border-b border-r border-gray-200 bg-white p-3">
                            <div class="flex items-center gap-3">
                            <span class="grid size-9 shrink-0 place-items-center rounded-full bg-slate-900 text-xs font-semibold text-white">NL</span>
                            <div class="min-w-0">
                                <p class="truncate text-sm font-semibold text-gray-900">Ni Luh Sari Dewi</p>
                                <p class="truncate text-gray-500">Ticketing Staff</p>
                            </div>
                            </div>
                        </td>
                        <td v-for="n in 31" :key="n" class="border-b border-r border-gray-200 p-2 text-center last:border-r-0" :class="n % 7 === 4 ? 'bg-gray-100' : 'bg-white'">
                            <div class="grid justify-items-center gap-1">
                            <span class="grid size-4 place-items-center rounded-sm" :class="n % 7 === 4 ? 'border border-gray-400 bg-white' : 'bg-emerald-500 text-white'">
                                <Check v-if="n % 7 !== 4" class="size-3" :stroke-width="3" />
                            </span>
                            <span class="whitespace-nowrap font-medium text-gray-700">{{ n % 7 === 4 ? 'OFF' : '09:00-18:00' }}</span>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td class="sticky left-0 z-10 border-b border-r border-gray-200 bg-white p-3">
                            <div class="flex items-center gap-3">
                            <span class="grid size-9 shrink-0 place-items-center rounded-full bg-slate-900 text-xs font-semibold text-white">KP</span>
                            <div class="min-w-0">
                                <p class="truncate text-sm font-semibold text-gray-900">Komang Putra</p>
                                <p class="truncate text-gray-500">Safety Lifeguard</p>
                            </div>
                            </div>
                        </td>
                        <td v-for="n in 31" :key="n" class="border-b border-r border-gray-200 p-2 text-center last:border-r-0" :class="n % 7 === 3 ? 'bg-gray-100' : 'bg-white'">
                            <div class="grid justify-items-center gap-1">
                            <span class="grid size-4 place-items-center rounded-sm" :class="n % 7 === 3 ? 'border border-gray-400 bg-white' : 'bg-emerald-500 text-white'">
                                <Check v-if="n % 7 !== 3" class="size-3" :stroke-width="3" />
                            </span>
                            <span class="whitespace-nowrap font-medium text-gray-700">{{ n % 7 === 3 ? 'OFF' : '08:00-17:00' }}</span>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td class="sticky left-0 z-10 border-b border-r border-gray-200 bg-white p-3">
                            <div class="flex items-center gap-3">
                            <span class="grid size-9 shrink-0 place-items-center rounded-full bg-slate-900 text-xs font-semibold text-white">WA</span>
                            <div class="min-w-0">
                                <p class="truncate text-sm font-semibold text-gray-900">Wayan Adi Kusuma</p>
                                <p class="truncate text-gray-500">Veterinary Team</p>
                            </div>
                            </div>
                        </td>
                        <td v-for="n in 31" :key="n" class="border-b border-r border-gray-200 p-2 text-center last:border-r-0" :class="n % 7 === 2 ? 'bg-gray-100' : 'bg-white'">
                            <div class="grid justify-items-center gap-1">
                            <span class="grid size-4 place-items-center rounded-sm" :class="n % 7 === 2 ? 'border border-gray-400 bg-white' : 'bg-emerald-500 text-white'">
                                <Check v-if="n % 7 !== 2" class="size-3" :stroke-width="3" />
                            </span>
                            <span class="whitespace-nowrap font-medium text-gray-700">{{ n % 7 === 2 ? 'OFF' : '07:30-16:30' }}</span>
                            </div>
                        </td>
                    </tr>
                    <tr>
                    <td class="sticky left-0 z-10 border-b border-r border-gray-200 bg-white p-3">
                        <div class="flex items-center gap-3">
                        <span class="grid size-9 shrink-0 place-items-center rounded-full bg-slate-900 text-xs font-semibold text-white">KD</span>
                        <div class="min-w-0">
                            <p class="truncate text-sm font-semibold text-gray-900">Ketut Dewi Anggreni</p>
                            <p class="truncate text-gray-500">Admin HRD</p>
                        </div>
                        </div>
                    </td>
                    <td v-for="n in 31" :key="n" class="border-b border-r border-gray-200 p-2 text-center last:border-r-0" :class="n % 7 === 1 ? 'bg-gray-100' : 'bg-white'">
                        <div class="grid justify-items-center gap-1">
                        <span class="grid size-4 place-items-center rounded-sm" :class="n % 7 === 1 ? 'border border-gray-400 bg-white' : 'bg-emerald-500 text-white'">
                            <Check v-if="n % 7 !== 1" class="size-3" :stroke-width="3" />
                        </span>
                        <span class="whitespace-nowrap font-medium text-gray-700">{{ n % 7 === 1 ? 'OFF' : '08:00-17:00' }}</span>
                        </div>
                    </td>
                    </tr>
                    <tr>
                    <td class="sticky left-0 z-10 border-b border-r border-gray-200 bg-white p-3">
                        <div class="flex items-center gap-3">
                        <span class="grid size-9 shrink-0 place-items-center rounded-full bg-slate-900 text-xs font-semibold text-white">NR</span>
                        <div class="min-w-0">
                            <p class="truncate text-sm font-semibold text-gray-900">Nyoman Raka</p>
                            <p class="truncate text-gray-500">Pool Maintenance</p>
                        </div>
                        </div>
                    </td>
                    <td v-for="n in 31" :key="n" class="border-b border-r border-gray-200 p-2 text-center last:border-r-0" :class="n % 7 === 0 ? 'bg-gray-100' : 'bg-white'">
                        <div class="grid justify-items-center gap-1">
                        <span class="grid size-4 place-items-center rounded-sm" :class="n % 7 === 0 ? 'border border-gray-400 bg-white' : 'bg-emerald-500 text-white'">
                            <Check v-if="n % 7 !== 0" class="size-3" :stroke-width="3" />
                        </span>
                        <span class="whitespace-nowrap font-medium text-gray-700">{{ n % 7 === 0 ? 'OFF' : '06:30-15:30' }}</span>
                        </div>
                    </td>
                    </tr>
                </tbody>
            </table>
        </div>
        
        <PaginationNumber :pagination="pagination" :name="'Presences'" @next="next" @page="page" @prev="prev" />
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