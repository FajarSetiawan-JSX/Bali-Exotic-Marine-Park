<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';
import { onMounted, ref, watch } from 'vue';
import { eror, succes } from '@/Helper/Toast';
import axios from 'axios';
import { usePage } from '@inertiajs/vue3';
import { ArrowLeft, Calendar, ChevronDown, ChevronUp, Funnel, Globe, Mail, Phone, RotateCcw, User2 } from "lucide-vue-next";
import LoadingPrimary from '@/Components/Layout/LoadingPrimary.vue';
import PaginationNumber from '@/Components/PaginationNumber.vue';
import SearchAnimation from '@/Components/SearchAnimation.vue';
import { formatRupiah } from '@/Helper/Rupiah';
import { formatDateTime } from '@/Helper/FormatDateTime';
import { useCounter } from '@/Helper/counter';

const user = usePage().props?.auth;
const countertoday = useCounter();
const countertotal = useCounter();
const props = defineProps(['total', 'today']);
const search = ref('');
const openId = ref(false);
const modalcreate = ref(false);
const modalupdate = ref(false);
const modaldelete = ref(false);
const bookings = ref([]);
const record = ref({});
const pagination = ref({});
const loading = ref(false);
const from = ref('');
const to = ref('');
async function get(page = 1) {
    try{
        loading.value = true;
        const response = await axios.get(route('specific.booking.index'), {
            params: {
                page: page,
                search: search.value,
                from: from.value,
                to: to.value,
            }
        });
        bookings.value = response?.data?.data ?? [];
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
const toggle = id => (openId.value = openId.value === id ? null : id);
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
onMounted(()=>{
    countertoday.start(props?.today)
    countertotal.start(props?.total)
    get();
})
</script>

<template>
    <Head title="Booking" />
    <AuthenticatedLayout>
        <template #header>
            <h1 class="font-semibold">Booking</h1>
        </template>

        <section>
            <div class="w-full rounded-2xl bg-[#0b1120] p-5 sm:p-6 lg:p-8 font-second">
                <span data-aos="flip-up" class="inline-flex items-center gap-2 rounded-full bg-cyan-400/10 px-3 py-1 text-xs font-semibold tracking-wide text-cyan-300">
                    <span class="h-1.5 w-1.5 rounded-full bg-cyan-400"/>
                    Reservation / Cashier Division
                </span>

                <div class="mt-4 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5">
                    <div>
                        <h1 data-aos="zoom-in" class="text-lg sm:text-xl md:text-2xl font-bold text-white">
                            Booking & Reservation Management
                        </h1>
                        <p data-aos="zoom-in" class="mt-2 max-w-md text-sm sm:text-md text-slate-400 leading-relaxed">
                            Manage and monitor all guest visit schedules, dolphin interaction activities, session quotas, and transaction statuses from a centralized location.
                        </p>
                    </div>

                    <div class="flex items-center gap-3">
                        <div class="rounded-xl bg-white/5 px-4 py-2 text-center min-w-24">
                            <p class="text-xs font-medium text-slate-400 uppercase tracking-wide">Total Bookings</p>
                            <h2 class="text-lg sm:text-xl font-bold text-white mt-1">{{ countertotal.count }}</h2>
                        </div>
                        <div class="rounded-xl bg-white/5 px-4 py-2 text-center min-w-24">
                            <p class="text-xs font-medium text-slate-400 uppercase tracking-wide">Today</p>
                            <h2 class="text-lg sm:text-xl font-bold text-cyan-400 mt-1">{{ countertoday.count }}</h2>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section>
            <div class="bg-white p-3 rounded-t-lg my-5 shadow-md space-y-2">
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
                <div class="flex items-center justify-start flex-wrap gap-x-3">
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
                <div>
                    
                </div>
            </div>
        </section>

        <section>
            <template v-if="!loading">
                <template v-if="bookings?.length > 0">
                    <div class="space-y-4">
                        <div v-for="(booking, index) in bookings" :key="booking?.id" class="w-full overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm font-second space-y-2">
                            <button type="button" @click="toggle(index)" class="flex w-full flex-col gap-3 px-4 py-4 text-left sm:px-6 lg:flex-row lg:items-center lg:gap-8">
                                <div class="flex items-center gap-3 lg:w-48">
                                    <span class="h-9 w-1.5 shrink-0 rounded-full bg-emerald-500"/>
                                    <div>
                                        <p class="text-xs text-gray-400">Booking Name</p>
                                        <p class="text-sm font-semibold">{{ booking?.name }}</p>
                                    </div>
                                </div>
                                <div class="grid flex-1 grid-cols-2 gap-3 lg:gap-8">
                                    <div>
                                        <p class="text-xs text-gray-400">Contact Number</p>
                                        <p class="flex items-center gap-1.5 text-sm text-gray-600">
                                            <template v-if="booking?.mail">
                                                <Mail class="size-4" />
                                            </template>
                                            <template v-else>
                                                <Phone class="size-4" />
                                            </template>
                                            {{ booking?.contact }}
                                        </p>
                                    </div>
                                    <div class="col-span-2 lg:col-span-1">
                                        <p class="text-xs text-gray-400">Activity Date</p>
                                        <p class="flex items-center gap-1.5 text-sm text-gray-600"><Calendar class="size-4" />{{ booking?.activity }}</p>
                                    </div>
                                </div>
                                <div class="flex items-center gap-2 text-sm font-medium text-blue-500">
                                    <Globe class="size-4" />{{ booking?.methode }}
                                    <component :is="openId === index ? ChevronUp : ChevronDown" class="size-4 text-gray-400" />
                                </div>
                            </button>

                            <Transition enter-active-class="transition-all duration-200 ease-out" enter-from-class="opacity-0 -translate-y-1" enter-to-class="opacity-100 translate-y-0" leave-active-class="transition-all duration-150 ease-in" leave-from-class="opacity-100 translate-y-0" leave-to-class="opacity-0 -translate-y-1">
                                <div v-if="openId === index" class="border-t border-gray-100">
                                    <div class="grid grid-cols-1 gap-6 px-4 py-5 sm:px-6 lg:grid-cols-[minmax(0,1fr)_2fr]">
                                        <div class="space-y-5 text-sm">
                                            <div class="space-y-3">
                                                <p class="text-xs font-semibold uppercase tracking-wide text-gray-400">Information</p>
                                                <div><p class="text-xs text-gray-400">Contact</p><p>{{ booking?.contact }}</p></div>
                                                <div>
                                                    <p class="text-xs text-gray-400">Payment</p>
                                                    <p>{{ booking?.payment }}</p>
                                                    <p class="text-base font-bold">{{ formatRupiah(booking?.total) }}</p>
                                                </div>
                                            </div>
                                            <div class="space-y-3">
                                                <p class="text-xs font-semibold uppercase tracking-wide text-gray-400">Officer & Guide</p>
                                                <div><p class="text-xs text-gray-400">Officer</p><p>{{ booking?.author }}</p></div>
                                                <div><p class="text-xs font-semibold text-emerald-600">Supervisor</p><p>{{ booking?.spv }}</p></div>
                                                <div><p class="text-xs font-semibold text-indigo-600">Guide</p><p>{{ booking?.guide?.name }}</p></div>
                                            </div>
                                        </div>

                                        <div>
                                            <p class="mb-3 text-xs font-semibold uppercase tracking-wide text-gray-400">Ordered Programs</p>
                                            <div class="overflow-x-auto rounded-xl border border-gray-200">
                                                <table class="w-full min-w-[420px] text-left">
                                                    <thead class="bg-gray-50 text-xs uppercase text-gray-400">
                                                        <tr>
                                                            <th class="px-4 py-3 font-semibold">Program</th>
                                                            <th class="px-4 py-3 font-semibold">Session</th>
                                                            <th class="px-4 py-3 font-semibold">Price</th>
                                                            <th class="px-4 py-3 font-semibold" v-if="user?.division == 'Multimedia' || user?.division == 'AWF'">Officer</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody class="divide-y divide-gray-100 text-sm">
                                                        <tr v-for="order in booking?.order">
                                                            <td class="px-4 py-3 font-semibold">{{ order?.program }}</td>
                                                            <td class="px-4 py-3"><p class="text-xs text-gray-400">{{ order?.session }}</p></td>
                                                            <td class="px-4 py-3"><p class="text-xs text-gray-600">{{ formatRupiah(order?.price) }}</p></td>
                                                            <td class="px-4 py-3" v-if="user?.division == 'Multimedia' || user?.division == 'AWF'">
                                                                <template v-if="user?.role == 'Head'">
                                                                    <button type="button" @click="handleopenassign(order)" class="w-full py-0.5 rounded-xl bg-emerald-400 hover:bg-emerald-500 transition-all duration-150 text-white">Add</button>
                                                                </template>
                                                                <template v-else>
                                                                    <p class="flex items-center justify-start gap-1.5 text-xs"><User2 size="15" class="text-slate-500" /> You</p>
                                                                </template>
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="flex items-center justify-between gap-4 border-t border-gray-100 bg-amber-50/50 px-4 py-3 sm:px-6">
                                        <p class="flex items-start gap-2 text-xs text-amber-700 sm:text-sm">
                                            <!-- <Info class="mt-0.5 size-4 shrink-0" />
                                            <span><b>Catatan Khusus:</b> Tamu butuh life jacket ukuran M & S, tiba 15 menit sebelum briefing.</span> -->
                                        </p>
                                        <p class="flex shrink-0 items-center gap-1.5 text-xs text-gray-500"><Calendar class="size-4" />{{ formatDateTime(booking?.date) }}</p>
                                    </div>
                                </div>
                            </Transition>
                        </div>
                    </div>
                </template>
                <template v-else>
                    <h1 class="text-md text-slate-500 flex items-center justify-center gap-x-2">No bookings available</h1>
                </template>
            </template>
            <template v-else>
                <LoadingPrimary />
            </template>
        </section>

        <section class="mt-6">
            <PaginationNumber :pagination="pagination" :name="'Bookings'" @next="next" @page="page" @prev="prev" />
        </section>
    </AuthenticatedLayout>
</template>