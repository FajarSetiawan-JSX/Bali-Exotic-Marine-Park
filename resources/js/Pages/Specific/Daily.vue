<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import { onMounted, ref, watch } from 'vue';
import { eror, succes } from '@/Helper/Toast';
import axios from 'axios';
import { usePage } from '@inertiajs/vue3';
import PaginationNumber from '@/Components/PaginationNumber.vue';
import vSelect from 'vue-select';
import 'vue-select/dist/vue-select.css';
import { BadgeCheck, CalendarCheck, CameraIcon, CameraOff, Cctv, ChevronUp, CircleCheck, CircleEllipsis, ClipboardClock, ClipboardList, Clock, Hourglass, NotebookText, ShieldCheck, ShoppingCart, SquareCheckBig, TriangleAlert, Truck, UserPen, Users, Wrench } from 'lucide-vue-next';
import LoadingPrimary from '@/Components/Layout/LoadingPrimary.vue';
import FullScreenLoading from '@/Components/FullScreenLoading.vue';
import { formatDate } from '@/Helper/FormatDate';
import { formatDateTime } from '@/Helper/FormatDateTime';
import { formatTime } from '@/Helper/FormatTime';

const user = usePage().props?.auth;
const props = defineProps(['divisions', 'acknowledged', 'total', 'approve']);
const dailies = ref([]);
const filterdivision = ref('');
const statusApprove = ref('');
const statusAcknowledged = ref('');
const pagination = ref({});
const loading = ref(false);
const loadingdua = ref(false);
const open = ref(null);
async function get(page = 1) {
    try{
        loading.value = true;
        const response = await axios.get(route('specific.basics.information.daily.index'), {
            params: {
                page: page,
                division: filterdivision.value?.name ?? '',
                approval: statusApprove.value ?? '',
                acknowledged: statusAcknowledged.value ?? '',
            }
        });
        dailies.value = response?.data?.data ?? [];
        pagination.value = response?.data?.meta ?? {};
        console.log('dailies', response?.data?.data);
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
async function approve(id) {
    try{
        loadingdua.value = true;
        const response = await axios.post(route('specific.basics.information.daily.approve', id));
        let data = dailies.value.find(c => c?.id === id);
        if(data){
            Object.assign(data, response?.data?.data);
        }
        succes('Success', 'Successfully approved daily basic information');
    }catch(error){
        eror(error?.response?.status, error?.response?.data?.message);
    }finally{
        loadingdua.value = false;
    }
}
async function acknowledge(daily) {
    try{
        loadingdua.value = true;
        const response = await axios.post(route('specific.basics.information.daily.acknowledged', daily?.approve?.id));
        let data = dailies.value.find(c => c?.id === daily?.id);
        if(data){
            Object.assign(data, response?.data?.data);
        }
        succes('Success', 'Successfully acknowledged daily basic information');
    }catch(error){
        eror(error?.response?.status, error?.response?.data?.message);
    }finally{
        loadingdua.value = false;
    }
}
watch(() => filterdivision.value, (newfilter) => {
    if(newfilter != ''){
        return get();
    };
    return get();
});
onMounted(()=>{
    get();
})
</script>

<template>
    <Head title="Dailies" />
    <AuthenticatedLayout>
        <template #header>
            <h1 class="font-semibold">Dailies</h1>
        </template>

        <section data-aos="fade-up" class="w-full rounded-2xl bg-gradient-to-br from-[#0b1c33] via-[#0b2440] to-[#00639a] p-4 text-white shadow-lg sm:p-6">
            <header class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <div class="max-w-xl" data-aos="fade-right" data-aos-delay="100">
                    <h1 class="flex items-start gap-2 text-lg font-bold sm:text-xl">
                        <SquareCheckBig class="mt-1 size-5 shrink-0 text-teal-300" /> Action Approve &amp; Acknowledged Daily Task
                    </h1>
                    <p class="mt-1 text-xs text-slate-200 sm:text-sm">Approval and acknowledgment action page for each daily report from the Bali Exotic Marine Park operations team.</p>
                </div>
            </header>

            <div class="mt-4 grid grid-cols-3 gap-x-2 gap-y-4 border-t-[0.0625rem] border-white/10 pt-4 sm:gap-x-4">
                <template v-if="user?.level == 1">
                    <div data-aos="fade-up" data-aos-delay="100" class="flex min-w-0 flex-col">
                        <div class="flex items-start gap-1 text-xs font-semibold"><ClipboardList class="size-4 shrink-0 text-sky-400" /> Total</div>
                        <p class="mt-auto pt-1 text-2xl font-bold sm:text-3xl">{{ props?.total }}</p>
                        <p class="text-xs text-slate-300">All daily tasks</p>
                    </div>
                    <div data-aos="fade-up" data-aos-delay="200" class="flex min-w-0 flex-col border-l-[0.0625rem] border-white/10 pl-2 sm:pl-4">
                        <div class="flex items-start gap-1 text-xs font-semibold"><CircleCheck class="size-4 shrink-0 text-teal-300" /> Total Approved</div>
                        <p class="mt-auto pt-1 text-2xl font-bold text-teal-300 sm:text-3xl">{{ props?.approve }}</p>
                        <p class="text-xs text-slate-300">All approved daily tasks</p>
                    </div>
                    <div data-aos="fade-up" data-aos-delay="300" class="flex min-w-0 flex-col">
                        <div class="flex items-start gap-1 text-xs font-semibold"><BadgeCheck class="size-4 shrink-0 text-sky-400" /> Acknowledged</div>
                        <p class="mt-auto pt-1 text-2xl font-bold sm:text-3xl">{{ props?.acknowledged }}</p>
                        <p class="text-xs text-slate-300">All acknowledged daily tasks</p>
                    </div>
                </template>
                <template v-if="user?.level == 2">
                    <div data-aos="fade-up" data-aos-delay="100" class="flex min-w-0 flex-col">
                        <div class="flex items-start gap-1 text-xs font-semibold"><ClipboardList class="size-4 shrink-0 text-sky-400" /> Total</div>
                        <p class="mt-auto pt-1 text-2xl font-bold sm:text-3xl">{{ props?.total }}</p>
                        <p class="text-xs text-slate-300">All daily tasks</p>
                    </div>
                    <div data-aos="fade-up" data-aos-delay="200" class="flex min-w-0 flex-col">
                        <div class="flex items-start gap-1 text-xs font-semibold"><BadgeCheck class="size-4 shrink-0 text-sky-400" /> Acknowledged</div>
                        <p class="mt-auto pt-1 text-2xl font-bold sm:text-3xl">{{ props?.acknowledged }}</p>
                        <p class="text-xs text-slate-300">All acknowledged daily tasks</p>
                    </div>
                    <div data-aos="fade-up" data-aos-delay="300" class="flex min-w-0 flex-col border-l-[0.0625rem] border-white/10 pl-2 sm:pl-4">
                        <div class="flex items-start gap-1 text-xs font-semibold"><ClipboardClock class="size-4 shrink-0" /> Waiting Acknowledged</div>
                        <p class="mt-auto pt-1 text-2xl font-bold sm:text-3xl">{{ props?.total - props?.acknowledged }}</p>
                        <p class="text-xs text-slate-300">Waiting for acknowledgment</p>
                    </div>
                </template>
                <template v-if="user?.level == 3">
                    <div data-aos="fade-up" data-aos-delay="100" class="flex min-w-0 flex-col">
                        <div class="flex items-start gap-1 text-xs font-semibold"><ClipboardList class="size-4 shrink-0 text-sky-400" /> Total</div>
                        <p class="mt-auto pt-1 text-2xl font-bold sm:text-3xl">{{ props?.total }}</p>
                        <p class="text-xs text-slate-300">All daily tasks</p>
                    </div>
                    <div data-aos="fade-up" data-aos-delay="200" class="flex min-w-0 flex-col border-l-[0.0625rem] border-white/10 pl-2 sm:pl-4">
                        <div class="flex items-start gap-1 text-xs font-semibold"><CircleCheck class="size-4 shrink-0 text-teal-300" /> Total Approved</div>
                        <p class="mt-auto pt-1 text-2xl font-bold text-teal-300 sm:text-3xl">{{ props?.approve }}</p>
                        <p class="text-xs text-slate-300">All approved daily tasks</p>
                    </div>
                    <div data-aos="fade-up" data-aos-delay="300" class="flex min-w-0 flex-col border-l-[0.0625rem] border-white/10 pl-2 sm:pl-4">
                        <div class="flex items-start gap-1 text-xs font-semibold"><Hourglass class="size-4 shrink-0 text-amber-100" /> Waiting Approved</div>
                        <p class="mt-auto pt-1 text-2xl font-bold text-amber-100 sm:text-3xl">{{ props?.total - props?.approve }}</p>
                        <p class="text-xs text-slate-300">Waiting for approval</p>
                    </div>
                </template>
            </div>
        </section>

        <section class="my-3 bg-white p-3 rounded-t-lg space-y-3 font-second">
            <div class="flex items-center justify-between gap-3 flex-wrap">
                <template v-if="user?.level == 1">
                    <div class="flex items-center justify-start flex-wrap gap-3">
                        <vSelect v-model="filterdivision" :options="props?.divisions" label="name" class="division-select" placeholder="All Division" />
                        <vSelect v-model="statusApprove" :options="['approve', 'waiting']" class="division-select" placeholder="Status Approval" />
                        <vSelect v-model="statusAcknowledged" :options="['acknowledged', 'waiting']" class="division-select" placeholder="Status Acknowledged" />
                    </div>
                </template>
                <template v-if="user?.level == 2">
                    <div class="flex items-center justify-start flex-wrap gap-3">
                        <vSelect v-model="filterdivision" :options="props?.divisions" label="name" class="division-select" placeholder="All Division" />
                        <vSelect v-model="statusAcknowledged" :options="['acknowledged', 'waiting']" class="division-select" placeholder="Status Acknowledged" />
                    </div>
                </template>
                <template v-if="user?.level == 3">
                    <div class="flex items-center justify-start flex-wrap gap-3">
                        <vSelect v-model="statusApprove" :options="['approve', 'waiting']" class="division-select" placeholder="Status Approval" />
                    </div>
                </template>
            </div>
        </section>

        <section class="space-y-3">
            <template v-if="loading">
                <LoadingPrimary />
            </template>
            <template v-else>
                <section v-for="(daily, index) in dailies" :key="daily?.id" class="w-full overflow-hidden rounded-xl border-[0.0625rem] border-slate-200 bg-white text-slate-700 shadow-sm">
                    <button type="button" class="flex w-full items-center gap-3 p-4 text-left" :aria-expanded="open === index" @click="open = open === index ? null : index">
                        <div class="grid min-w-0 flex-1 grid-cols-2 items-center gap-3 lg:grid-cols-[2fr_1fr_1.3fr_2fr]">
                            <div class="col-span-2 flex items-center gap-3 lg:col-span-1">
                                <img :src="daily?.profile ? `storage/${daily?.profile}` : `https://ui-avatars.com/api/?background=2DD4BF&color=fff&name=${daily?.name}`" class="size-10 shrink-0 rounded-full bg-slate-200 object-cover" />
                                <div class="min-w-0">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="text-sm font-bold text-slate-900">{{ daily?.name }}</span>
                                        <span class="rounded-full bg-slate-100 px-2 py-1 text-xs font-semibold">{{ daily?.division }}</span>
                                    </div>
                                    <p class="text-xs text-slate-500">{{ daily?.position }}</p>
                                </div>
                            </div>
                            <div>
                                <p class="text-xs font-semibold">Date</p>
                                <p class="font-mono text-xs">{{ formatDate(daily?.date) }}</p>
                            </div>
                            <div>
                                <p class="text-xs font-semibold">Done</p>
                                <p class="font-mono text-xs">{{ formatDateTime(daily?.done_at) }}</p>
                            </div>
                            <div class="col-span-2 lg:col-span-1">
                                <p class="text-xs font-semibold">Work Time</p>
                                <p class="flex items-center gap-1 font-mono text-xs"><Clock class="size-3 shrink-0" /> {{ formatTime(daily?.time?.start) }} – {{ formatTime(daily?.time?.end) }} • {{ daily?.templete }}</p>
                            </div>
                        </div>
                        <ChevronUp class="size-5 shrink-0 transition-transform duration-300" :class="{ 'rotate-180': open !== index }" />
                    </button>

                    <Transition enter-active-class="transition-all duration-300" leave-active-class="transition-all duration-300" enter-from-class="!grid-rows-[0fr] opacity-0" leave-to-class="!grid-rows-[0fr] opacity-0">
                        <div v-show="open === index" class="grid grid-rows-[1fr]">
                            <div class="min-h-0 overflow-hidden">
                                <div class="border-t-[0.0625rem] border-slate-200 bg-slate-50 p-4">
                                    <ul class="max-h-64 space-y-2 overflow-y-auto pr-1 text-sm [&>li]:flex [&>li]:items-center [&>li]:gap-2 [&>li]:rounded-lg [&>li]:border-[0.0625rem] [&>li]:border-slate-200 [&>li]:bg-white [&>li]:px-3 [&>li]:py-2">
                                        <li><TriangleAlert class="size-4 shrink-0 text-amber-600" /> Total Incident <b class="ml-auto text-amber-800">1 Incident</b></li>
                                        <li><ShieldCheck class="size-4 shrink-0 text-teal-600" /> Patrol Progress <b class="ml-auto text-teal-700">96%</b></li>
                                        <li><Cctv class="size-4 shrink-0 text-teal-600" /> Control <b class="ml-auto text-teal-700">96%</b></li>
                                        <li><CalendarCheck class="size-4 shrink-0 text-sky-700" /> Total Booking <b class="ml-auto text-slate-900">42</b></li>
                                        <li><Truck class="size-4 shrink-0 text-sky-700" /> Total Delivery <b class="ml-auto text-slate-900">9</b></li>
                                        <li><Users class="size-4 shrink-0 text-sky-700" /> Total Visitor <b class="ml-auto text-slate-900">318</b></li>
                                        <li><Wrench class="size-4 shrink-0 text-sky-700" /> Total Maintenance <b class="ml-auto text-slate-900">5</b></li>
                                        <li><ShoppingCart class="size-4 shrink-0 text-sky-700" /> Total Purchase Order <b class="ml-auto text-slate-900">3</b></li>
                                        <li><UserPen class="size-4 shrink-0 text-sky-700" /> Total Work Order <b class="ml-auto text-slate-900">7</b></li>
                                        <li><CameraIcon class="size-4 shrink-0 text-sky-700" /> Opening Gear Check <b class="ml-auto text-slate-900">7</b></li>
                                        <li><CameraOff class="size-4 shrink-0 text-sky-700" /> Closing Gear Check <b class="ml-auto text-slate-900">7</b></li>
                                        <li><NotebookText class="size-4 shrink-0 text-sky-700" /> CBC report <b class="ml-auto text-slate-900">7</b></li>
                                        <li><NotebookText class="size-4 shrink-0 text-sky-700" /> Chimestry report <b class="ml-auto text-slate-900">7</b></li>
                                    </ul>

                                    <footer class="mt-4 flex flex-col gap-4 border-t-[0.0625rem] border-slate-200 pt-4 sm:flex-row sm:items-center sm:justify-between">
                                        <div class="grid grid-cols-2 gap-4 text-xs">
                                            <template v-if="daily?.approve?.approved">
                                                <div>
                                                    <span class="inline-flex items-center gap-1 rounded-full bg-teal-100 px-2 py-1 font-semibold text-teal-800"><CircleCheck class="size-3" /> Approved</span>
                                                    <p class="mt-1 text-slate-500">{{ formatDateTime(daily?.approve?.at) }}</p>
                                                </div>
                                            </template>
                                            <template v-else>
                                                <div>
                                                    <span class="inline-flex items-center gap-1 rounded-full bg-amber-100 px-2 py-1 font-semibold text-amber-800"><Clock class="size-3" /> Waiting Approved</span>
                                                    <p class="mt-1 text-slate-500">Waiting for approval</p>
                                                </div>
                                            </template>
                                            <template v-if="daily?.approve?.acknowledged">
                                                <div>
                                                    <span class="inline-flex items-center gap-1 rounded-full bg-sky-100 px-2 py-1 font-semibold text-sky-800"><BadgeCheck class="size-3" /> Acknowledged</span>
                                                    <p class="mt-1 text-slate-500">{{ formatDateTime(daily?.approve?.acknowledged?.at) }}</p>
                                                </div>
                                            </template>
                                            <template v-else>
                                                <div>
                                                    <span class="inline-flex items-center gap-1 rounded-full bg-slate-100 px-2 py-1 font-semibold"><CircleEllipsis class="size-3" /> Waiting Acknowledged</span>
                                                    <p class="mt-1 text-slate-500">Waiting for acknowledgment</p>
                                                </div>
                                            </template>
                                        </div>
                                        <div v-if="user?.level != 1" class="gap-2 text-xs font-bold flex items-center justify-end">
                                            <button type="button" @click="approve(daily?.id)" v-if="user?.level == 3 && user?.role == 'Head' && !daily?.approve" class="flex items-center justify-center gap-1 rounded-full bg-sky-800 px-5 py-2 text-white hover:bg-sky-900 active:scale-95 transition-all duration-300"><CircleCheck class="size-3" /> Approve</button>
                                            <button type="button" @click="acknowledge(daily)" v-if="user?.level == 2 && !daily?.approve?.acknowledged" class="flex items-center justify-center gap-1 rounded-full bg-teal-100 px-5 py-2 text-teal-800 hover:bg-teal-200 active:scale-95 transition-all duration-300"><CircleCheck class="size-3" /> Acknowledged</button>
                                        </div>
                                    </footer>
                                </div>
                            </div>
                        </div>
                    </Transition>
                </section>
            </template>
        </section>

        <section class="mt-6">
            <PaginationNumber :pagination="pagination" :name="'Dailies'" @next="next" @page="page" @prev="prev" />
        </section>

        <FullScreenLoading v-if="loadingdua">
            <LoadingPrimary />
        </FullScreenLoading>
    </AuthenticatedLayout>
</template>

<style scoped>
/* Container utama */
:deep(.division-select) {
    width: max-content;
    min-width: 250px;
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