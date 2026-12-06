<script setup>
import { onMounted, ref, watch } from 'vue';
import { eror, succes } from '@/Helper/Toast';
import axios from 'axios';
import { usePage } from '@inertiajs/vue3';
import PaginationNumber from '@/Components/PaginationNumber.vue';
import LoadingPrimary from '../../LoadingPrimary.vue';
import { Calendar, ChevronDown, ChevronUp, Globe, Mail, Phone, User2 } from 'lucide-vue-next';
import { formatRupiah } from '@/Helper/Rupiah';
import { formatDateTime } from '@/Helper/FormatDateTime';
import Assign from './Assign.vue';
import { computed } from 'vue';

const user = usePage().props?.auth;
const props = defineProps(['basic', 'officers', 'newbooking']);
const openId = ref(null);
const loading = ref(false);
const pagination = ref({});
const bookings = ref([]);
const search = ref('');
const modalassign = ref(false);
const orderrecord = ref({});
async function get(page = 1) {
    try{
        loading.value = true;
        const response = await axios.get(route('specific.booking.index'), {
            params: {
                page: page,
                today: true,
                basic: props?.basic?.id,
                search: search.value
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
function handleopenassign(order){
    modalassign.value = true;
    orderrecord.value = order;
}
function handlecloseassign(){
    modalassign.value = false;
}
function handlesuccessassign(name){
    modalassign.value = false;
    let data = {
        division: user?.division,
        officer: name
    }
    let order = bookings.value.find(item =>
        item.order?.some(i => i.id === orderrecord.value?.id)
    )?.order?.find(item => item.id === orderrecord.value?.id);

    order?.assign?.push(data);
    orderrecord.value = {};
}
watch(()=>props?.newbooking, (newbooking)=>{
    if(newbooking){
        bookings.value?.unshift(newbooking);
    }
});
const counttotal = (booking)=>{
    let total = 0
    if(booking?.order?.length > 0){
        booking?.order?.forEach(order => {
            total += order?.price ?? 0
        });
    }
    return total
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
                                                <p class="text-base font-bold">{{ formatRupiah(counttotal(booking)) }}</p>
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
                                        <div class="overflow-x-auto max-h-72 overflow-y-auto rounded-xl border border-gray-200">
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
                                                        <td class="px-4 py-3" v-if="user?.division == 'AWF'">
                                                            <template v-if="order?.assign">
                                                                <p class="flex items-center justify-start gap-1.5 text-xs">
                                                                    <User2 size="15" class="text-slate-500" />
                                                                    {{ order?.assign?.assignto?.name }}
                                                                </p>
                                                            </template>
                                                            <template v-else>
                                                                <p class="text-xs text-center"></p>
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
                <p class="text-center font-primary tex-md text-red-500">No activity booking today</p>
            </template>
        </template>
        <template v-else>
            <LoadingPrimary />
        </template>
    </section>
    <PaginationNumber :pagination="pagination" :name="'Bookings'" @next="next" @page="page" @prev="prev" />
    <Assign v-if="modalassign" @close="handlecloseassign" :officers="props?.officers" :order="orderrecord" @success="handlesuccessassign" />
</template>