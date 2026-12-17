<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';
import { onMounted, ref, watch } from 'vue';
import { eror, succes } from '@/Helper/Toast';
import { Microscope, Flame, CalendarDays, ChevronUp, ChevronDown, ChevronLeft, ChevronRight, CheckCircle2, BadgeCheck, Pencil, Trash2, ArrowLeft, Funnel, RotateCcw, ImageIcon, AlignLeft, Clock, Fish } from 'lucide-vue-next';
import axios from 'axios';
import { usePage } from '@inertiajs/vue3';
import PaginationNumber from '@/Components/PaginationNumber.vue';
import SearchAnimation from '@/Components/SearchAnimation.vue';
import LoadingPrimary from '@/Components/Layout/LoadingPrimary.vue';
import { formatDate } from '@/Helper/FormatDate';
import Menu from '@/Components/Menu.vue';
import FullScreenLoading from '@/Components/FullScreenLoading.vue';

const user = usePage().props?.auth;
const props = defineProps(['total', 'incident', 'qurterly']);
const search = ref('');
const cbcs = ref([]);
const pagination = ref({});
const open = ref(null)
const from = ref('');
const to = ref('');
const loading = ref(false);
const loadingdua = ref(false);
async function get(page = 1) {
    try{
        loading.value = true;
        const response = await axios.get(route('specific.cbc.index'), {
            params: {
                page: page,
                search: search.value,
                from: from.value,
                to: to.value
            }
        });
        cbcs.value = response?.data?.data ?? [];
        pagination.value = response?.data?.meta ?? {};
    }catch(error){
        eror(error?.response?.status, error?.response?.data?.message);
    }finally{
        loading.value = false;
    }
}
async function approve(id) {
    try{
        loadingdua.value = true;
        const response = await axios.post(route('specific.cbc.approval', id));
        let data = cbcs.value.find(c => c?.id === id);
        if(data){
            Object.assign(data, response?.data?.data);
        }
        succes('Success', 'Successfully approved cbc report');
    }catch(error){
        eror(error?.response?.status, error?.response?.data?.message);
    }finally{
        loadingdua.value = false;
    }
}
async function acknowledge(cbc) {
    try{
        loadingdua.value = true;
        const response = await axios.patch(route('specific.cbc.acknowledged', cbc?.approval?.acknowledged?.id));
        let data = cbcs.value.find(c => c?.id === cbc?.id);
        if(data){
            Object.assign(data, response?.data?.data);
        }
        succes('Success', 'Successfully acknowledged cbc report');
    }catch(error){
        eror(error?.response?.status, error?.response?.data?.message);
    }finally{
        loadingdua.value = false;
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
onMounted(() => {
    get();
});
</script>

<template>
    <Head title="CBC" />
    <AuthenticatedLayout>
        <template #header>
            <h1 class="font-semibold">CBC</h1>
        </template>

        <!-- Hero cards -->
        <section class="grid grid-cols-1 gap-3 sm:grid-cols-3">
            <div data-aos="fade-up" data-aos-delay="0" class="flex flex-col justify-between gap-6 rounded-2xl bg-slate-900 p-5 text-white">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-semibold">Total CBC Report</p>
                    <span class="grid size-10 place-items-center rounded-xl bg-slate-700/70 text-sky-300"><Microscope class="size-5" /></span>
                </div>
                <div class="flex items-end justify-between gap-2">
                    <p class="text-5xl font-bold">{{ props?.total }}</p>
                </div>
            </div>

            <div data-aos="fade-up" data-aos-delay="100" class="flex flex-col justify-between gap-6 rounded-2xl border border-slate-200 bg-white p-5">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-semibold text-slate-700">Total CBC Incidentil</p>
                    <span class="grid size-10 place-items-center rounded-xl bg-orange-100 text-orange-600"><Flame class="size-5" /></span>
                </div>
                <div class="flex items-end justify-between gap-2">
                    <p class="text-5xl font-bold text-slate-900">{{ props?.incident }}</p>
                    <p class="text-xs text-slate-500">Insidentil</p>
                </div>
            </div>

            <div data-aos="fade-up" data-aos-delay="200" class="flex flex-col justify-between gap-6 rounded-2xl border border-slate-200 bg-white p-5">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-semibold text-slate-700">Total CBC Quarterly</p>
                    <span class="grid size-10 place-items-center rounded-xl bg-sky-100 text-sky-700"><CalendarDays class="size-5" /></span>
                </div>
                <div class="flex items-end justify-between gap-2">
                    <p class="text-5xl font-bold text-slate-900">{{ props?.qurterly }}</p>
                    <p class="text-xs text-slate-500">Quarterly</p>
                </div>
            </div>
        </section>

        <section class="my-3 bg-white p-3 rounded-t-lg space-y-3 font-second">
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
                <h1 class="text-xl font-second font-semibold hidden xl:flex items-center justify-start gap-x-2">Report lists</h1>
            </div>
        </section>

        <section class="space-y-3">
            <template v-if="loading">
                <LoadingPrimary />
            </template>
            <template v-else>
                <article v-for="(cbc, index) in cbcs" :key="cbc.id" class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                    <!-- Header -->
                    <div class="grid grid-cols-2 items-center gap-4 bg-slate-50 p-4 sm:grid-cols-3 sm:p-5 lg:grid-cols-[1fr_1fr_1fr_1.2fr_1.2fr_auto]">
                        <div>
                            <p class="text-xs text-slate-500">No</p>
                            <p class="font-mono text-sm font-bold text-slate-800">{{ (pagination.current_page - 1) * pagination.per_page + index + 1 }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-slate-500">Date</p>
                            <p class="text-sm font-semibold text-slate-800">{{ formatDate(cbc?.date) }}</p>
                        </div>
                        <div>
                            <p class="mb-1 text-xs text-slate-500">Type</p>
                            <template v-if="cbc?.blood === 'Incidentil'">
                                <span class="rounded-full bg-orange-100 px-3 py-1 text-xs font-semibold text-orange-700">
                                    Incidentil
                                </span>
                            </template>
                            <template v-else>
                                <span class="rounded-full bg-sky-100 px-3 py-1 text-xs font-semibold text-sky-700">
                                    Quarterly
                                </span>
                            </template>
                        </div>
                        <div>
                            <p class="mb-1 text-xs text-slate-500">Approval Status</p>
                            <span v-if="cbc?.approval" class="inline-flex items-center gap-1 rounded-full bg-emerald-100 px-3 py-1 text-xs font-semibold text-emerald-700">
                                <CheckCircle2 class="size-4" />
                                Approved
                            </span>
                            <span v-else class="inline-flex items-center gap-1 rounded-full border border-slate-200 bg-white px-3 py-1 text-xs font-semibold text-red-700">
                                <Clock class="size-4" />
                                Unapproved
                            </span>
                        </div>
                        <div>
                            <p class="mb-1 text-xs text-slate-500">Acknowledgment Status</p>
                            <span v-if="cbc?.approval?.acknowledged?.acknowledged" class="inline-flex items-center gap-1 rounded-full border border-slate-200 bg-white px-3 py-1 text-xs font-semibold text-indigo-700">
                                <BadgeCheck class="size-4" />
                                Acknowledged
                            </span>
                            <span v-else class="inline-flex items-center gap-1 rounded-full border border-slate-200 bg-white px-3 py-1 text-xs font-semibold text-red-700">
                                <Clock class="size-4" />
                                Unacknowledged
                            </span>
                        </div>
                        <button
                            @click="open = open === cbc.id ? null : cbc.id"
                            :aria-expanded="open === cbc.id"
                            class="ml-auto grid size-10 place-items-center rounded-xl border border-slate-200 bg-white text-slate-600 hover:bg-slate-100"
                        >
                            <component :is="open === cbc.id ? ChevronUp : ChevronDown" class="size-5" />
                        </button>
                    </div>

                    <!-- Detail -->
                    <Transition name="exp">
                        <div v-if="open === cbc.id" class="grid grid-rows-[1fr]">
                            <div class="overflow-hidden">
                                <div class="space-y-4 border-t border-slate-200 p-4 sm:p-5">
                                    <div class="flex items-center justify-between gap-2">
                                        <p class="text-sm font-bold text-slate-800">
                                            CBC Report Details
                                        </p>
                                        <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-500 flex items-center gap-1">
                                            <Fish class="size-4" />
                                            {{ cbc?.mamal }}
                                        </span>
                                    </div>

                                    <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6">
                                        <div class="rounded-xl border border-slate-200 bg-slate-50 px-4 py-3">
                                            <p class="text-xs font-semibold text-slate-500">RBC</p>
                                            <p class="font-mono text-lg font-bold text-slate-900">{{ cbc?.rbc ?? '-' }}</p>
                                        </div>
                                        <div class="rounded-xl border border-slate-200 bg-slate-50 px-4 py-3">
                                            <p class="text-xs font-semibold text-slate-500">HCT</p>
                                            <p class="font-mono text-lg font-bold text-slate-900">{{ cbc?.hct ?? '-' }}</p>
                                        </div>
                                        <div class="rounded-xl border border-slate-200 bg-slate-50 px-4 py-3">
                                            <p class="text-xs font-semibold text-slate-500">HGB</p>
                                            <p class="font-mono text-lg font-bold text-slate-900">{{ cbc?.hgb ?? '-' }}</p>
                                        </div>
                                        <div class="rounded-xl border border-slate-200 bg-slate-50 px-4 py-3">
                                            <p class="text-xs font-semibold text-slate-500">MCV</p>
                                            <p class="font-mono text-lg font-bold text-slate-900">{{ cbc?.mcv ?? '-' }}</p>
                                        </div>
                                        <div class="rounded-xl border border-slate-200 bg-slate-50 px-4 py-3">
                                            <p class="text-xs font-semibold text-slate-500">MCH</p>
                                            <p class="font-mono text-lg font-bold text-slate-900">{{ cbc?.mch ?? '-' }}</p>
                                        </div>
                                        <div class="rounded-xl border border-slate-200 bg-slate-50 px-4 py-3">
                                            <p class="text-xs font-semibold text-slate-500">MCHC</p>
                                            <p class="font-mono text-lg font-bold text-slate-900">{{ cbc?.mchc ?? '-' }}</p>
                                        </div>
                                        <div class="rounded-xl border border-slate-200 bg-slate-50 px-4 py-3">
                                            <p class="text-xs font-semibold text-slate-500">RDW</p>
                                            <p class="font-mono text-lg font-bold text-slate-900">{{ cbc?.rdw ?? '-' }}</p>
                                        </div>
                                        <div class="rounded-xl border border-slate-200 bg-slate-50 px-4 py-3">
                                            <p class="text-xs font-semibold text-slate-500">RETIC %</p>
                                            <p class="font-mono text-lg font-bold text-slate-900">{{ cbc?.retic_percent ?? '-' }}</p>
                                        </div>
                                        <div class="rounded-xl border border-slate-200 bg-slate-50 px-4 py-3">
                                            <p class="text-xs font-semibold text-slate-500">RETIC</p>
                                            <p class="font-mono text-lg font-bold text-slate-900">{{ cbc?.retic ?? '-' }}</p>
                                        </div>
                                        <div class="rounded-xl border border-slate-200 bg-slate-50 px-4 py-3">
                                            <p class="text-xs font-semibold text-slate-500">WBC</p>
                                            <p class="font-mono text-lg font-bold text-slate-900">{{ cbc?.wbc ?? '-' }}</p>
                                        </div>
                                        <div class="rounded-xl border border-slate-200 bg-slate-50 px-4 py-3">
                                            <p class="text-xs font-semibold text-slate-500">NEU %</p>
                                            <p class="font-mono text-lg font-bold text-slate-900">{{ cbc?.neu_percent ?? '-' }}</p>
                                        </div>
                                        <div class="rounded-xl border border-slate-200 bg-slate-50 px-4 py-3">
                                            <p class="text-xs font-semibold text-slate-500">LYM %</p>
                                            <p class="font-mono text-lg font-bold text-slate-900">{{ cbc?.lym_percent ?? '-' }}</p>
                                        </div>
                                        <div class="rounded-xl border border-slate-200 bg-slate-50 px-4 py-3">
                                            <p class="text-xs font-semibold text-slate-500">MONO %</p>
                                            <p class="font-mono text-lg font-bold text-slate-900">{{ cbc?.mono_percent ?? '-' }}</p>
                                        </div>
                                        <div class="rounded-xl border border-slate-200 bg-slate-50 px-4 py-3">
                                            <p class="text-xs font-semibold text-slate-500">EOS %</p>
                                            <p class="font-mono text-lg font-bold text-slate-900">{{ cbc?.eos_percent ?? '-' }}</p>
                                        </div>
                                        <div class="rounded-xl border border-slate-200 bg-slate-50 px-4 py-3">
                                            <p class="text-xs font-semibold text-slate-500">BASO %</p>
                                            <p class="font-mono text-lg font-bold text-slate-900">{{ cbc?.baso_percent ?? '-' }}</p>
                                        </div>
                                        <div class="rounded-xl border border-slate-200 bg-slate-50 px-4 py-3">
                                            <p class="text-xs font-semibold text-slate-500">NEU</p>
                                            <p class="font-mono text-lg font-bold text-slate-900">{{ cbc?.neu ?? '-' }}</p>
                                        </div>
                                        <div class="rounded-xl border border-slate-200 bg-slate-50 px-4 py-3">
                                            <p class="text-xs font-semibold text-slate-500">LYM</p>
                                            <p class="font-mono text-lg font-bold text-slate-900">{{ cbc?.lym ?? '-' }}</p>
                                        </div>
                                        <div class="rounded-xl border border-slate-200 bg-slate-50 px-4 py-3">
                                            <p class="text-xs font-semibold text-slate-500">MONO</p>
                                            <p class="font-mono text-lg font-bold text-slate-900">{{ cbc?.mono ?? '-' }}</p>
                                        </div>
                                        <div class="rounded-xl border border-slate-200 bg-slate-50 px-4 py-3">
                                            <p class="text-xs font-semibold text-slate-500">EOS</p>
                                            <p class="font-mono text-lg font-bold text-slate-900">{{ cbc?.eos ?? '-' }}</p>
                                        </div>
                                        <div class="rounded-xl border border-slate-200 bg-slate-50 px-4 py-3">
                                            <p class="text-xs font-semibold text-slate-500">BASO</p>
                                            <p class="font-mono text-lg font-bold text-slate-900">{{ cbc?.baso ?? '-' }}</p>
                                        </div>
                                        <div class="rounded-xl border border-slate-200 bg-slate-50 px-4 py-3">
                                            <p class="text-xs font-semibold text-slate-500">PLT</p>
                                            <p class="font-mono text-lg font-bold text-slate-900">{{ cbc?.plt ?? '-' }}</p>
                                        </div>
                                        <div class="rounded-xl border border-slate-200 bg-slate-50 px-4 py-3">
                                            <p class="text-xs font-semibold text-slate-500">MPV</p>
                                            <p class="font-mono text-lg font-bold text-slate-900">{{ cbc?.mpv ?? '-' }}</p>
                                        </div>
                                        <div class="rounded-xl border border-slate-200 bg-slate-50 px-4 py-3">
                                            <p class="text-xs font-semibold text-slate-500">PDW</p>
                                            <p class="font-mono text-lg font-bold text-slate-900">{{ cbc?.pdw ?? '-' }}</p>
                                        </div>
                                        <div class="rounded-xl border border-slate-200 bg-slate-50 px-4 py-3">
                                            <p class="text-xs font-semibold text-slate-500">PCT</p>
                                            <p class="font-mono text-lg font-bold text-slate-900">{{ cbc?.pct ?? '-' }}</p>
                                        </div>
                                    </div>

                                    <div class="grid grid-cols-1 gap-4 md:grid-cols-[1.4fr_1fr]">
                                        <div v-if="cbc?.note" class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                                            <p class="flex items-center gap-2 text-xs font-semibold text-slate-600">
                                                <AlignLeft class="size-4" />
                                                Note
                                            </p>
                                            <p class="mt-2 text-sm leading-relaxed text-slate-700">
                                                {{ cbc?.note }}
                                            </p>
                                        </div>
                                        <div v-if="cbc?.img" class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                                            <div class="mb-2 flex items-center justify-between gap-2">
                                                <p class="flex items-center gap-2 text-xs font-semibold text-slate-600">
                                                    <ImageIcon class="size-4" />
                                                    Lab Result Attachment
                                                </p>
                                            </div>
                                            <img
                                                :src="`/storage/${cbc.img}`"
                                                :alt="`${cbc.mamal} CBC lab result attachment`"
                                                class="aspect-video w-full rounded-xl object-contain bg-no-repeat"
                                            />
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </Transition>

                    <!-- Footer -->
                    <div class="flex flex-wrap items-center justify-between gap-2 border-t border-slate-200 bg-slate-50 p-4 sm:px-5">
                        <div v-if="user?.level == 3 && user?.role != 'Head' && !cbc?.approval" class="flex gap-2">
                            <Menu :href="route('specific.cbc.edit', cbc?.id)" class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                                <Pencil class="size-4" />
                                Edit
                            </Menu>
                        </div>
                        <div class="flex gap-2">
                            <button v-if="user?.level == 2 && cbc?.approval && !cbc?.approval?.acknowledged?.acknowledged" type="button" @click="acknowledge(cbc)" class="inline-flex items-center gap-2 rounded-xl border border-indigo-200 bg-indigo-50 px-4 py-2 text-sm font-semibold text-indigo-700 hover:bg-indigo-100">
                                <BadgeCheck class="size-4" />
                                Acknowledged
                            </button>
                            <button v-if="user?.role == 'Head' && !cbc?.approval" type="button" @click="approve(cbc?.id)" class="inline-flex items-center gap-2 rounded-xl bg-emerald-600 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-700">
                                <CheckCircle2 class="size-4" />
                                Approve
                            </button>
                        </div>
                    </div>
                </article>
            </template>
        </section>

        <section class="mt-6">
            <PaginationNumber :pagination="pagination" :name="'CBC reports'" @next="next" @page="page" @prev="prev" />
        </section>

        <FullScreenLoading v-if="loadingdua">
            <LoadingPrimary />
        </FullScreenLoading>
    </AuthenticatedLayout>
</template>

<style scoped>
.exp-enter-active,
.exp-leave-active { transition: grid-template-rows 0.35s ease, opacity 0.35s ease; }
.exp-enter-from,
.exp-leave-to { grid-template-rows: 0fr; opacity: 0; }
</style>