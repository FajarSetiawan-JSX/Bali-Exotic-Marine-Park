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
import FullScreenLoading from '@/Components/FullScreenLoading.vue';
import { reactive } from 'vue';

const user = usePage().props?.auth;
const props = defineProps(['basic', 'officers', 'products']);
const openId = ref(null);
const loading = ref(false);
const pagination = ref({});
const bookings = ref([]);
const loadingdone = ref(false);
const forms = reactive({});
const errors = reactive({});
function getForm(id) {
    if (!forms[id]) {
        forms[id] = {
            normal: '',
            caption: '',
        };
    }
    return forms[id];
}
async function get(page = 1) {
    try{
        loading.value = true;
        const response = await axios.get(route('specific.booking.assigned.index', user?.division), {
            params: {
                page: page,
            }
        });
        bookings.value = response?.data?.data ?? [];
        pagination.value = response?.data?.meta ?? {};
        console.log(response?.data?.data);
    }catch(error){
        console.log(error);
        eror(error?.response?.status, error?.response?.statusText);
    }finally{
        loading.value = false;
    }
}
async function handleAssignAWF(id, booking) {
    try{
        loadingdone.value = true;
        const response = await axios.post(route('specific.booking.order.task.awf.store'), {
            id: id,
            normal: forms[id]?.normal,
            caption: forms[id]?.caption,
        });
        let data = bookings.value?.find(item => item.id === booking);
        if (data) {
            data.assigned_awf.done = true;
            data.assigned_awf.normal = forms[id]?.normal;
            data.assigned_awf.caption = forms[id]?.caption;
        }
        succes(response?.data?.status, response?.data?.message);
    }catch(error){
        if (error?.response?.status === 422) {
            errors[id] = error.response.data.errors;
        } else {
            eror(error?.response?.status, error?.response?.statusText);
        }
    }finally{
        loadingdone.value = false;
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
onMounted(()=>{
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
                                <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">Program</p>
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

                                <section class="min-w-0 lg:border-l lg:border-slate-100 lg:pl-6">
                                    <div class="mb-3 flex flex-wrap items-center justify-between gap-2">
                                        <div class="flex items-center gap-2">
                                            <h3 class="text-xs font-bold uppercase tracking-wide text-slate-400">{{ user?.division == 'AWF' ? 'Handle Form' : 'Assigned to' }}</h3>
                                        </div>
                                    </div>
                                    <div class="overflow-x-auto rounded-xl border border-slate-100 p-2">
                                        <template v-if="user?.division == 'AWF'">
                                            <template v-if="!booking?.assigned_awf?.done">
                                                <form action="" class="space-y-3">
                                                    <div>
                                                        <label class="block text-sm font-medium text-slate-700">Are there any challenges when dealing with guests?</label>
                                                        <div class="flex items-center gap-2">
                                                            <label for="normal">
                                                                <input v-model="getForm(booking?.assigned_awf?.id).normal" type="radio" name="" id="normal" :value="true">
                                                                Normal
                                                            </label>
                                                            <label for="abnormal">
                                                                <input v-model="getForm(booking?.assigned_awf?.id).normal" type="radio" name="" id="abnormal" :value="false">
                                                                Abnormal
                                                            </label>
                                                        </div>
                                                        <p v-if="errors[booking?.assigned_awf?.id]?.normal" class="mt-1 text-xs text-red-500">
                                                            {{ errors[booking?.assigned_awf?.id]?.normal[0] }}
                                                        </p>
                                                    </div>
                                                    <div v-if="getForm(booking?.assigned_awf?.id).normal === false">
                                                        <label class="block text-sm font-medium text-slate-700">please explain</label>
                                                        <textarea v-model="getForm(booking?.assigned_awf?.id).caption" type="text" placeholder="something caption" class="mt-1 block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm placeholder:text-slate-400 focus:border-sky-500 focus:outline-none focus:ring-1 focus:ring-sky-500"></textarea>
                                                        <p v-if="errors[booking?.assigned_awf?.id]?.caption" class="mt-1 text-xs text-red-500">
                                                            {{ errors[booking?.assigned_awf?.id]?.caption[0] }}
                                                        </p>
                                                    </div>
                                                    <button type="button" @click="handleAssignAWF(booking?.assigned_awf?.id, booking?.id)" class="w-full rounded-lg bg-emerald-500 px-4 py-2.5 text-sm md:text-base font-semibold text-white shadow-md shadow-emerald-500/20 transition hover:bg-emerald-600">
                                                        Submit
                                                    </button>
                                                    <!-- <p v-if="err.mamal" class="mt-2 text-red-500 text-xs">{{ err.mamal[0] }}</p> -->
                                                </form>
                                            </template>
                                            <template v-else>
                                                <div class="space-y-3">
                                                    <div>
                                                        <label class="block text-sm font-medium text-slate-700">Are there any challenges when dealing with guests?</label>
                                                        <div v-if="booking?.assigned_awf?.normal === true" class="mt-2 flex items-center justify-start gap-2 p-2 rounded-lg bg-emerald-100 border-1 border-emerald-300 text-emerald-600 w-1/2">
                                                            <div class="rounded-full bg-emerald-600 w-2 h-2" />
                                                            Normal
                                                        </div>
                                                        <div v-else class="mt-2 flex items-center justify-start gap-2 p-2 rounded-lg bg-red-100 border-1 border-red-300 text-red-600 w-1/2">
                                                            <div class="rounded-full bg-red-600 w-2 h-2" />
                                                            Abnormal
                                                        </div>
                                                    </div>
                                                    <div v-if="booking?.assigned_awf?.caption">
                                                        <label class="block text-sm font-medium text-slate-700">please explain</label>
                                                        <p class="mt-1 block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm">{{ booking?.assigned_awf?.caption }}</p>
                                                    </div>
                                                </div>
                                            </template>
                                        </template>
                                        <template v-else>
                                            <template v-if="booking?.assigned_mm">
                                                <div class="flex items-center justify-start gap-2 mt-5">
                                                    <img  :src="booking?.assigned_mm.profile ? `/storage/${booking?.assigned_mm.profile}` : `https://ui-avatars.com/api/?background=2DD4BF&color=fff&name=${booking?.assigned_mm.name}`"  class="h-11 w-11 rounded-full object-cover border-2">
                                                    <div>
                                                        <h4 class="font-semibold text-[#0F2742]">
                                                            {{ booking?.assigned_mm.name }}
                                                        </h4>
                                                        <p class="text-sm text-[#8FA2B6]">
                                                            {{ booking?.assigned_mm.position }}
                                                        </p>
                                                    </div>
                                                </div>
                                            </template>
                                        </template>
                                    </div>
                                </section>
                            </div>
                         </Transition>
                        <!-- Footer -->
                        <div :class="booking?.assigned_awf?.done && user?.division == 'AWF' ? 'justify-between' : 'justify-end'" class="flex flex-wrap items-center gap-3 bg-amber-50/50 px-4 py-3 lg:px-5">
                            <div v-if="booking?.assigned_awf?.done && user?.division == 'AWF'" class="flex items-center justify-start gap-x-2 bg-emerald-200 text-emerald-600 rounded-sm px-1 text-xs">
                                <Check class="size-4 text-emerald-600" />
                                Done
                            </div>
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

    <FullScreenLoading v-if="loadingdone">
        <LoadingPrimary />
    </FullScreenLoading>
</template>