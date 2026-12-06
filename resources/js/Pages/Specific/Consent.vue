<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';
import { onMounted, ref, watch, onBeforeUnmount } from 'vue';
import axios from 'axios';
import { eror, succes } from '@/Helper/Toast';
import SearchAnimation from '@/Components/SearchAnimation.vue';
import { FileText, Check, SquarePen, ArrowLeft, Pen, Eye, EyeOff, ShieldX, Trash, Sheet, LucideSheet, Key, ChevronUp, CalendarDays, ClipboardCheck, ArrowLeftRight, X, User } from 'lucide-vue-next';
import PaginationNumber from '@/Components/PaginationNumber.vue';
import { usePage } from '@inertiajs/vue3';
import vSelect from 'vue-select';
import 'vue-select/dist/vue-select.css';

const user = usePage().props?.auth;
const props = defineProps(['permissions']);
const filterpermission = ref('');
const search = ref('');
const open = ref(true)
const absences = ref([]);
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
        absences.value = response?.data?.data ?? [];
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
    <Head title="Consents" />
    <AuthenticatedLayout>
        <template #header>
            <h1 class="font-semibold">Consents</h1>
        </template>

        <section data-aos="fade-down" class="flex flex-col gap-4 rounded-2xl bg-gradient-to-r from-slate-900 via-sky-950 to-sky-800 p-6 text-white md:flex-row md:items-center md:justify-between">
            <div class="max-w-xl">
                <p data-aos="fade-right" data-aos-delay="100" class="flex items-center gap-2 text-xs font-semibold text-sky-400"><Key class="size-4" /> Bali Exotic Marine Park • Shift & Schedule</p>
                <h1 data-aos="fade-right" data-aos-delay="200" class="mt-2 text-xl font-bold">Shift Consents</h1>
                <p data-aos="fade-right" data-aos-delay="300" class="mt-1 text-sm text-slate-300">Review officer shift swap requests, compare their proposed schedule against yours, and accept or reject pending consents.</p>
            </div>

            <div data-aos="zoom-in" data-aos-delay="400" class="grid grid-cols-2 gap-4 rounded-xl border border-white/10 bg-white/5 p-4 backdrop-blur md:shrink-0">
                <div>
                    <p class="text-xs text-slate-400">Total Consent</p>
                    <p class="text-md font-bold">6 Requests</p>
                </div>
                <div class="border-l border-white/10 pl-4">
                    <p class="text-xs text-slate-400">Total Need Action</p>
                    <p class="text-md font-bold text-sky-400">4 Pending</p>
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
                <vSelect v-model="filterpermission" :options="props?.permissions" label="name" class="division-select" placeholder="All Permissions" />
            </div>
        </section>

        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <button type="button" @click="open = !open" class="flex w-full flex-wrap items-center justify-between gap-3 p-4 text-left sm:flex-nowrap">
                <div class="flex min-w-0 items-center gap-3">
                    <img src="/images/raka.jpg" alt="Raka Pratama" class="size-12 shrink-0 rounded-full object-cover" />
                    <div class="min-w-0">
                        <p class="flex flex-wrap items-center gap-2 text-md font-semibold text-slate-800">Raka Pratama <span class="rounded-md bg-slate-100 px-2 font-mono text-xs text-slate-500">EMP-014</span></p>
                        <p class="truncate text-xs text-slate-500">Marine Operations • Senior Dolphin Trainer</p>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-3 text-xs text-slate-600">
                    <span class="flex items-center gap-1.5"><CalendarDays class="size-4 text-sky-600" /> 04 Dec 2026</span>
                    <span class="flex items-center gap-1.5 rounded-full border border-amber-200 bg-amber-100 px-2 py-1 font-semibold text-amber-700"><ClipboardCheck class="size-4" /> Need Action</span>
                    <ChevronUp class="size-4 transition-transform duration-300" :class="{ 'rotate-180': !open }" />
                </div>
            </button>

            <Transition enter-active-class="transition duration-300 ease-out" enter-from-class="-translate-y-2 opacity-0" leave-active-class="transition duration-200 ease-in" leave-to-class="-translate-y-2 opacity-0">
            <div v-show="open" class="grid gap-4 border-t border-slate-200 bg-slate-50 p-4">
                <div class="grid gap-4 sm:grid-cols-2">
                    <div class="rounded-xl border border-slate-200 bg-white p-4">
                        <p class="flex items-center gap-1.5 text-xs text-slate-500"><ArrowLeftRight class="size-4 text-sky-600" /> Officer Shift Schedule & Date</p>
                        <p class="mt-1 text-md font-semibold text-slate-800">Friday, 04 Dec 2026</p>
                        <p class="text-sm text-slate-600">Morning Shift (08:00 – 16:00 WITA)</p>
                    </div>
                    <div class="rounded-xl border border-slate-200 bg-white p-4">
                        <p class="flex items-center gap-1.5 text-xs text-slate-500"><User class="size-4 text-sky-600" /> My Shift Schedule</p>
                        <p class="mt-1 text-md font-semibold text-slate-800">Friday, 04 Dec 2026</p>
                        <p class="text-sm text-slate-600">Afternoon Shift (13:00 – 21:00 WITA)</p>
                    </div>
                </div>

                <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                    <p class="text-xs text-slate-500">Accepting will swap your Afternoon Shift with Raka's Morning Shift on 04 Dec 2026.</p>
                    <div class="grid grid-cols-2 gap-3 sm:flex sm:shrink-0">
                        <button type="button" class="flex items-center justify-center gap-1.5 rounded-lg border border-rose-300 bg-white px-4 py-2 text-sm font-semibold text-rose-600 hover:bg-rose-50"><X class="size-4" /> Reject</button>
                        <button type="button" class="flex items-center justify-center gap-1.5 rounded-lg bg-sky-800 px-4 py-2 text-sm font-semibold text-white hover:bg-sky-900"><Check class="size-4" /> Accept</button>
                    </div>
                </div>
            </div>
            </Transition>
        </div>
        
        <PaginationNumber :pagination="pagination" :name="'Consents'" @next="next" @page="page" @prev="prev" />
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