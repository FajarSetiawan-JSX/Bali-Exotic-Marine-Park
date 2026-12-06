<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';
import { onMounted, ref, watch, onBeforeUnmount } from 'vue';
import axios from 'axios';
import { eror, succes } from '@/Helper/Toast';
import SearchAnimation from '@/Components/SearchAnimation.vue';
import { FileText, Check, SquarePen, ArrowLeft, Pen, Eye, EyeOff, ShieldX, Trash, Sheet, LucideSheet, Eraser, ChevronDown, CalendarDays } from 'lucide-vue-next';
import PaginationNumber from '@/Components/PaginationNumber.vue';
import { usePage } from '@inertiajs/vue3';
import 'vue-select/dist/vue-select.css';
import VueSelect from 'vue-select';

const props = defineProps(['months']);
const user = usePage().props?.auth;
const filtermonth = ref('');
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
watch(() => filtermonth.value, (newfilter) => {
    if(newfilter != ''){
        return get();
    };
    return get();
});
</script>

<template>
    <Head title="Effective Schedule" />
    <AuthenticatedLayout>
        <template #header>
            <h1 class="font-semibold">Effective Schedule</h1>
        </template>
        
        <section data-aos="fade-down" data-aos-duration="800" class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-sky-950 via-cyan-900 to-sky-600 p-5 sm:p-8 mb-5">
            <span data-aos="zoom-in" data-aos-delay="300" data-aos-duration="1200" class="pointer-events-none absolute -right-16 -top-20 size-64 rounded-full bg-sky-400/30"></span>
            <span data-aos="zoom-in" data-aos-delay="500" data-aos-duration="1200" class="pointer-events-none absolute -bottom-24 right-1/4 size-56 rounded-full bg-teal-400/20"></span>

            <div class="relative grid items-center gap-6 lg:grid-cols-[1fr_auto]">
                <div class="grid max-w-xl gap-3">
                    <span data-aos="fade-right" data-aos-delay="100" class="inline-flex w-fit items-center gap-2 rounded-full bg-teal-200 px-3 py-1 text-xs font-semibold text-teal-950">
                        <CalendarDays class="size-4" /> Effective Schedule Page
                    </span>
                    <h1 data-aos="fade-up" data-aos-delay="200" class="text-lg font-bold leading-tight text-white sm:text-xl">Monthly Workforce Attendance &amp; Shift Schedule</h1>
                    <p data-aos="fade-up" data-aos-delay="300" class="text-xs text-sky-100 sm:text-sm">Review and update daily attendance checklists and working hours for Bali Exotic Marine Park staff across the selected month.</p>
                </div>

                <div data-aos="fade-left" data-aos-delay="400" class="grid grid-cols-2 gap-3 sm:grid-cols-[auto_auto_auto] sm:items-stretch">
                    <VueSelect v-model="filtermonth" :options="props?.months" label="name" class="division-select" placeholder="Default Month" />
                    <select name="" id="" class="border border-gray-300 bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500 rounded-lg">
                        <option value="">Download</option>
                    </select>
                </div>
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
        
        <PaginationNumber :pagination="pagination" :name="'Effective Schedules'" @next="next" @page="page" @prev="prev" />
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