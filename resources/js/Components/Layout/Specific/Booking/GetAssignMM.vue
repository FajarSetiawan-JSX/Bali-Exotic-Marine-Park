<script setup>
import { onMounted, ref, watch } from 'vue';
import { eror, succes } from '@/Helper/Toast';
import axios from 'axios';
import { usePage } from '@inertiajs/vue3';
import PaginationNumber from '@/Components/PaginationNumber.vue';
import LoadingPrimary from '../../LoadingPrimary.vue';
import { Calendar, Check, ChevronDown, ChevronUp, Globe, Mail, Pencil, Phone, Plus, Ticket, Trash2, User2 } from 'lucide-vue-next';
import { formatRupiah } from '@/Helper/Rupiah';
import { formatDateTime } from '@/Helper/FormatDateTime';
import Sales from './Sales.vue';
import Delete from './Delete.vue';
import EditSales from './EditSales.vue';
import FullScreenLoading from '@/Components/FullScreenLoading.vue';

const user = usePage().props?.auth;
const props = defineProps(['basic', 'officers', 'products']);
const openId = ref(null);
const loading = ref(false);
const pagination = ref({});
const bookings = ref([]);
const search = ref('');
const modalsales = ref(false);
const modaleditsales = ref(false);
const modaldeletesales = ref(false);
const bookingrecord = ref({});
const salesrecord = ref({});
const loadingdone = ref(false);
async function get(page = 1) {
    try{
        loading.value = true;
        const response = await axios.get(route('specific.booking.order.task.mm.index'), {
            params: {
                page: page,
            }
        });
        bookings.value = response?.data?.data ?? [];
        pagination.value = response?.data?.meta ?? {};
        console.log(response?.data?.data);
    }catch(error){
        eror(error?.response?.status, error?.response?.statusText);
    }finally{
        loading.value = false;
    }
}
async function done(id) {
    try{
        loadingdone.value = true;
        const response = await axios.patch(route('specific.booking.order.task.mm.update', id));
        let booking = bookings.value?.find(item => item.id === id?.id);
        if(booking){
            booking.done = true;
        }
        succes('Success', 'Success mark as done.');
    }catch(error){
        eror(error?.response?.status, error?.response?.statusText);
    }finally{
        loadingdone.value = false;
    }
}
const toggle = id => (openId.value = openId.value === id ? null : id);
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
watch(()=>search.value, ($newsearch)=>{
    if($newsearch){
        setTimeout(() => {
            get()
        }, 1000);
    }
},{ immediate: true });
function opensales(booking){
    modalsales.value = true
    bookingrecord.value = booking
}
function closesales(){
    modalsales.value = false
    bookingrecord.value = {}
}
function successsales(data){
    modalsales.value = false
    let booking = bookings.value?.find(item => item.id === bookingrecord.value?.id);
    if(booking){
        booking.sales ??= [];
        booking.sales.push(data);
    }
    succes('Success', `Success added ${data?.product} item to sales.`);
    bookingrecord.value = {}
}
function opendelete(sales, booking){
    modaldeletesales.value = true
    bookingrecord.value = booking;
    salesrecord.value = sales;
}
function closedelete(){
    modaldeletesales.value = false
    bookingrecord.value = {}
    salesrecord.value = {}
}
function successdelete(){
    modaldeletesales.value = false
    let booking = bookings.value?.find(item => item.id === bookingrecord.value?.id);
    if(booking){
        booking.sales = booking.sales?.filter(item => item.id !== salesrecord.value?.id);
    }
    succes('Success', 'Success deleted sales item.');
    bookingrecord.value = {}
}
function openedit(sales, booking){
    modaleditsales.value = true
    bookingrecord.value = booking;
    salesrecord.value = sales;
}
function closeedit(){
    modaleditsales.value = false
    bookingrecord.value = {}
    salesrecord.value = {}
}
function successedit(data){
    modaleditsales.value = false
    let booking = bookings.value?.find(item => item?.id === bookingrecord.value?.id);
    if(booking){
        let sale = booking.sales?.find(item => item?.id == salesrecord.value?.id);
        if(sale){
            Object.assign(sale, data);
        }
    }
    succes('Success', 'Success edit sales item.');
    bookingrecord.value = {}
}
const countsub = (price, qty) => {
    return Number(price) * Number(qty);
}
const counttotal = (booking)=>{
    let total = 0
    booking?.sales?.forEach(i => {
        total += (i?.price * i?.quantity)
    });
    return Number(total)
}
onMounted(()=>{
    console.log(user);
    get();
})
</script>
<template>
    <h4 class="text-2xl font-semibold">Activity Today</h4>
    <p class="text-sm md:text-md text-slate-500">Activity booking today</p>

    <section class="my-5">
        <template v-if="!loading">
            <template v-if="bookings?.length > 0">
                <div class="space-y-4">
                    <div v-for="(booking, index) in bookings" :key="index" class="w-full overflow-hidden rounded-2xl bg-white shadow-lg">
                    <!-- Header -->
                        <div class="grid grid-cols-2 items-center gap-4 p-4 sm:grid-cols-3 lg:grid-cols-[auto_1fr_1fr_1fr_auto] lg:gap-6 lg:p-5">
                            <span class="w-fit rounded-lg bg-emerald-50 px-2 py-1.5 text-xs font-bold text-emerald-600">#{{ (pagination.current_page - 1) * pagination.per_page + index + 1 }}</span>

                            <div class="flex items-center gap-2">
                                <span class="h-6 w-1 rounded-full bg-emerald-600"></span>
                                <div>
                                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">Booking Name</p>
                                    <p class="text-base font-bold text-slate-900">{{ booking?.author }}</p>
                                </div>
                            </div>

                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">Contact</p>
                                <p v-if="booking?.wa" class="flex items-center gap-1.5 text-base font-bold text-slate-900"><Phone class="size-4 text-slate-500" />{{ booking?.wa }}</p>
                                <p v-else class="flex items-center gap-1.5 text-base font-bold text-slate-900"><Mail class="size-4 text-slate-500" />{{ booking?.email }}</p>
                            </div>

                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">Program Name</p>
                                <p class="flex items-center gap-1.5 text-base font-bold text-emerald-700"><Ticket class="size-4" />{{ booking?.program }}</p>
                            </div>

                            <button type="button" @click="toggle(index)" class="col-span-2 flex items-center justify-end gap-1.5 text-sm font-medium text-sky-600 sm:col-span-3 lg:col-span-1">
                                <Globe class="size-4" />{{ booking.methode }}
                                <template v-if="openId === index">
                                    <ChevronUp class="size-4" />
                                </template>
                                <template v-else>
                                    <ChevronDown class="size-4" />
                                </template>
                            </button>
                        </div>

                        <!-- Body -->
                         <Transition enter-active-class="transition-all duration-200 ease-out" enter-from-class="opacity-0 -translate-y-1" enter-to-class="opacity-100 translate-y-0" leave-active-class="transition-all duration-150 ease-in" leave-from-class="opacity-100 translate-y-0" leave-to-class="opacity-0 -translate-y-1">
                            <div v-if="openId === index" class="grid gap-4 border-t border-slate-100 p-4 lg:grid-cols-[14rem_1fr] lg:gap-6 lg:p-5">
                                <!-- Info -->
                                <aside class="grid grid-cols-2 content-start gap-4 lg:grid-cols-1">
                                    <div class="space-y-3">
                                        <p class="text-xs font-bold uppercase tracking-wide text-slate-400">Information</p>
                                        <div>
                                            <p class="text-xs text-slate-500">Category</p>
                                            <p class="text-sm font-semibold text-slate-900">{{ booking?.category }}</p>
                                        </div>
                                        <div>
                                            <p class="text-xs text-slate-500">Session</p>
                                            <p class="text-sm font-semibold text-slate-900">{{ booking?.session }}</p>
                                        </div>
                                    </div>

                                    <div class="space-y-3 lg:border-t lg:border-slate-100 lg:pt-4">
                                        <p class="text-xs font-bold uppercase tracking-wide text-slate-400">Officer &amp; Guide</p>
                                        <div>
                                            <p class="text-xs text-slate-500">Assign By</p>
                                            <p class="text-sm font-bold uppercase text-slate-900">{{ booking?.officer }}</p>
                                            <p class="text-xs uppercase text-slate-500">{{ booking?.officer_position }}</p>
                                        </div>
                                        <div>
                                            <p class="text-xs text-slate-500">Guide</p>
                                            <p v-if="booking?.guide" class="text-sm font-medium text-slate-900">{{ booking?.guide }}</p>
                                        </div>
                                    </div>
                                </aside>

                                <!-- Sales -->
                                <section class="min-w-0 lg:border-l lg:border-slate-100 lg:pl-6">
                                    <div class="mb-3 flex flex-wrap items-center justify-between gap-2">
                                        <div class="flex items-center gap-2">
                                            <h3 class="text-xs font-bold uppercase tracking-wide text-slate-400">Sales</h3>
                                            <span class="rounded-full bg-slate-100 px-2 py-0.5 text-xs text-slate-500">{{ booking?.sales?.length }} Item</span>
                                        </div>
                                        <button type="button" @click="opensales(booking)" :disabled="booking?.done" :class="booking?.done ? 'cursor-not-allowed opacity-50' : 'cursor-pointer opacity-100'" class="flex items-center gap-1.5 rounded-lg bg-emerald-600 px-3 py-1.5 text-sm font-semibold text-white hover:bg-emerald-700">
                                            <Plus class="size-4" />Add Sale
                                        </button>
                                    </div>

                                    <div class="overflow-x-auto rounded-xl border border-slate-100">
                                        <table class="w-full text-left">
                                            <thead class="bg-slate-50 text-xs font-semibold uppercase tracking-wide text-slate-400">
                                                <tr>
                                                    <th class="px-4 py-2.5">Product</th>
                                                    <th class="px-2 py-2.5 text-center">Qty</th>
                                                    <th class="px-2 py-2.5 text-right">Price</th>
                                                    <th class="px-2 py-2.5 text-right">Total</th>
                                                    <th class="px-4 py-2.5 text-center">Action</th>
                                                </tr>
                                            </thead>
                                            <template v-if="booking?.sales?.length > 0">
                                                <tbody class="divide-y divide-slate-100 text-sm">
                                                    <tr v-for="sale in booking?.sales">
                                                        <td class="px-4 py-3 font-semibold text-slate-900"><span class="mr-2 inline-block size-1.5 rounded-full bg-emerald-500"></span>{{ sale?.product }}</td>
                                                        <td class="px-2 text-center text-slate-700">{{ sale?.quantity }}</td>
                                                        <td class="px-2 text-right text-slate-500">{{ formatRupiah(sale?.price) }}</td>
                                                        <td class="px-2 text-right font-bold text-slate-900">{{ formatRupiah(countsub(sale?.price, sale?.quantity)) }}</td>
                                                        <td class="px-4">
                                                            <div class="flex justify-center gap-4 text-slate-300">
                                                                <button type="button" @click="openedit(sale, booking)" :disabled="booking?.done" :class="booking?.done ? 'cursor-not-allowed opacity-50' : 'cursor-pointer opacity-100'" class="max-w-max text-slate-400 hover:text-slate-500 transition-all duration-300">
                                                                    <Pencil class="size-4" />
                                                                </button>
                                                                <button type="button" @click="opendelete(sale, booking)" :disabled="booking?.done" :class="booking?.done ? 'cursor-not-allowed opacity-50' : 'cursor-pointer opacity-100'" class="max-w-max text-red-400 hover:text-red-500 transition-all duration-300">
                                                                    <Trash2 class="size-4" />
                                                                </button>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                                <tfoot class="bg-slate-50">
                                                    <tr>
                                                        <td colspan="3" class="px-2 py-3 text-right text-xs font-semibold uppercase tracking-wide text-slate-400">Total Incremental Sales:</td>
                                                        <td class="px-2 text-right text-sm font-extrabold text-emerald-700">{{ formatRupiah(counttotal(booking)) }}</td>
                                                        <td />
                                                    </tr>
                                                </tfoot>
                                            </template>
                                        </table>
                                    </div>
                                </section>
                            </div>
                         </Transition>
                        <!-- Footer -->
                        <div class="flex flex-wrap items-center justify-between gap-3 bg-amber-50/50 px-4 py-3 lg:px-5">
                            <template v-if="!booking?.done">
                                <button type="button" @click="done(booking)" class="flex items-center gap-1.5 rounded-lg border border-emerald-200 bg-emerald-50 px-3 py-1.5 text-xs font-semibold text-emerald-700">
                                    <Check class="size-4" />Mark as Done
                                </button>
                            </template>
                            <template v-else>
                                <div class="flex items-center gap-1.5 text-xs text-emerald-700">
                                    <Check class="size-4" />Done
                                </div>
                            </template>
                            <span class="flex items-center gap-1.5 text-xs text-slate-500"><Calendar class="size-4" />{{ formatDateTime(booking?.at) }}</span>
                        </div>
                    </div>
                </div>
            </template>
            <template v-else>
                <p class="text-center font-primary tex-md text-red-500">No activity booking today</p>
            </template>
        </template>
        <template v-else>
            <LoadingPrimary />
        </template>
    </section>
    <PaginationNumber :pagination="pagination" :name="'Bookings'" @next="next" @page="page" @prev="prev" />

    <Sales v-if="modalsales" :booking="bookingrecord" :products="props?.products" @close="closesales" @success="successsales" />
    <EditSales v-if="modaleditsales" :sales="salesrecord" :booking="bookingrecord" :products="props?.products" @close="closeedit" @success="successedit" />
    <Delete v-if="modaldeletesales" @close="closedelete" :sales="salesrecord" @success="successdelete" />

    <FullScreenLoading v-if="loadingdone">
        <LoadingPrimary />
    </FullScreenLoading>
</template>