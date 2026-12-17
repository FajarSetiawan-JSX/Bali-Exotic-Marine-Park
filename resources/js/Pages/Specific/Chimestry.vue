<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';
import { onMounted, ref, watch } from 'vue';
import { eror, succes } from '@/Helper/Toast';
import axios from 'axios';
import { usePage } from '@inertiajs/vue3';
import PaginationNumber from '@/Components/PaginationNumber.vue';
import { FlaskConical, CheckCircle2, BadgeCheck, Pencil, ChevronUp, ChevronDown, Funnel, RotateCcw, Clock, Fish, AlignLeft, ImageIcon } from 'lucide-vue-next'
import LoadingPrimary from '@/Components/Layout/LoadingPrimary.vue';
import { formatDate } from '@/Helper/FormatDate';
import Menu from '@/Components/Menu.vue';
import FullScreenLoading from '@/Components/FullScreenLoading.vue';

const open = ref(true);
const user = usePage().props?.auth;
const props = defineProps(['total', 'incident', 'qurterly']);
const search = ref('');
const chimestry = ref([]);
const pagination = ref({});
const from = ref('');
const to = ref('');
const loading = ref(false);
const loadingdua = ref(false);
async function get(page = 1) {
    try{
        loading.value = true;
        const response = await axios.get(route('specific.chimestries.index'), {
            params: {
                page: page,
                search: search.value,
                from: from.value,
                to: to.value
            }
        });
        chimestry.value = response?.data?.data ?? [];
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
        const response = await axios.post(route('specific.chimestry.approval', id));
        let data = chimestry.value.find(c => c?.id === id);
        if(data){
            Object.assign(data, response?.data?.data);
        }
        succes('Success', 'Successfully approved chimestry report');
    }catch(error){
        eror(error?.response?.status, error?.response?.data?.message);
    }finally{
        loadingdua.value = false;
    }
}
async function acknowledge(chimestry) {
    try{
        loadingdua.value = true;
        const response = await axios.patch(route('specific.chimestry.acknowledged', chimestry?.approval?.acknowledged?.id));
        let data = chimestry.value.find(c => c?.id === chimestry?.id);
        if(data){
            Object.assign(data, response?.data?.data);
        }
        succes('Success', 'Successfully acknowledged chimestry report');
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
    <Head title="Chemistry" />
    <AuthenticatedLayout>
        <template #header>
            <h1 class="font-semibold">Chemistry</h1>
        </template>

        <header data-aos="fade-down" class="relative isolate overflow-hidden rounded-2xl bg-gradient-to-br from-slate-950 via-sky-950 to-sky-700 p-4 text-white sm:rounded-3xl sm:p-6 lg:bg-gradient-to-r lg:p-8">
            <svg class="absolute -right-8 bottom-0 -z-10 h-1/2 w-full opacity-60 sm:h-2/3 md:h-full md:w-2/3 lg:w-1/2" viewBox="0 0 400 200" preserveAspectRatio="none" aria-hidden="true">
                <path d="M0 200 C80 120 160 190 240 110 S360 40 400 60 V200 Z" fill="#0e7490" />
                <path d="M120 200 C200 150 280 200 400 120 V200 Z" fill="#0f766e" opacity="0.7" />
            </svg>

            <div class="grid grid-cols-1 items-center gap-5 md:grid-cols-[1.3fr_1fr] md:gap-6 lg:gap-10">
                <div data-aos="fade-right" data-aos-delay="100" class="space-y-2 sm:space-y-3">
                    <div class="flex flex-wrap items-center gap-x-3 gap-y-1 text-xs">
                        <span class="inline-flex items-center gap-1 rounded-full border border-sky-400/50 bg-sky-400/10 px-2 py-0.5 font-semibold text-sky-300"><FlaskConical class="size-3" />All Chimestry Reports</span>
                    </div>
                    <h1 class="text-xl font-bold sm:text-2xl lg:text-3xl">Chemistry Report</h1>
                    <p class="max-w-md text-xs leading-relaxed text-slate-200 sm:text-sm">Monitoring of blood chemistry panels and the approval status of examinations for marine mammals.</p>
                </div>

                <div class="grid grid-cols-3 divide-x divide-white/30 border-t border-white/20 pt-4 md:border-t-0 md:pt-0">
                    <div data-aos="fade-up" data-aos-delay="200" class="pr-2 sm:px-4 lg:px-6">
                        <p class="truncate text-xs font-semibold">Total</p>
                        <p class="text-2xl font-bold sm:text-3xl lg:text-4xl">{{ props?.total }}</p>
                    </div>
                    <div data-aos="fade-up" data-aos-delay="300" class="px-2 sm:px-4 lg:px-6">
                        <p class="truncate text-xs font-semibold">Incidentil</p>
                        <p class="text-2xl font-bold sm:text-3xl lg:text-4xl">{{ props?.incident }}</p>
                    </div>
                    <div data-aos="fade-up" data-aos-delay="400" class="pl-2 sm:px-4 lg:px-6">
                        <p class="truncate text-xs font-semibold">Quarterly</p>
                        <p class="text-2xl font-bold sm:text-3xl lg:text-4xl">{{ props?.qurterly }}</p>
                    </div>
                </div>
            </div>
        </header>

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
                <article v-for="(c, index) in chimestry" :key="c.id" class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                    <!-- Header -->
                    <div class="grid grid-cols-2 items-center gap-4 bg-slate-50 p-4 sm:grid-cols-3 sm:p-5 lg:grid-cols-[1fr_1fr_1fr_1.2fr_1.2fr_auto]">
                        <div>
                            <p class="text-xs text-slate-500">No</p>
                            <p class="font-mono text-sm font-bold text-slate-800">{{ (pagination.current_page - 1) * pagination.per_page + index + 1 }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-slate-500">Date</p>
                            <p class="text-sm font-semibold text-slate-800">{{ formatDate(c?.date) }}</p>
                        </div>
                        <div>
                            <p class="mb-1 text-xs text-slate-500">Type</p>
                            <template v-if="c?.blood === 'Incidentil'">
                                <span class="rounded-full bg-orange-100 px-3 py-1 text-xs font-semibold text-orange-700">
                                    {{ c?.blood }}
                                </span>
                            </template>
                            <template v-else>
                                <span class="rounded-full bg-sky-100 px-3 py-1 text-xs font-semibold text-sky-700">
                                    {{ c?.blood }}
                                </span>
                            </template>
                        </div>
                        <div>
                            <p class="mb-1 text-xs text-slate-500">Approval Status</p>
                            <span v-if="c?.approval" class="inline-flex items-center gap-1 rounded-full bg-emerald-100 px-3 py-1 text-xs font-semibold text-emerald-700">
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
                            <span v-if="c?.approval?.acknowledged?.acknowledged" class="inline-flex items-center gap-1 rounded-full border border-slate-200 bg-white px-3 py-1 text-xs font-semibold text-indigo-700">
                                <BadgeCheck class="size-4" />
                                Acknowledged
                            </span>
                            <span v-else class="inline-flex items-center gap-1 rounded-full border border-slate-200 bg-white px-3 py-1 text-xs font-semibold text-red-700">
                                <Clock class="size-4" />
                                Unacknowledged
                            </span>
                        </div>
                        <button
                            @click="open = open === c.id ? null : c.id"
                            :aria-expanded="open === c.id"
                            class="ml-auto grid size-10 place-items-center rounded-xl border border-slate-200 bg-white text-slate-600 hover:bg-slate-100"
                        >
                            <component :is="open === c.id ? ChevronUp : ChevronDown" class="size-5" />
                        </button>
                    </div>

                    <!-- Detail -->
                    <Transition name="exp">
                        <div v-if="open === c.id" class="grid grid-rows-[1fr]">
                            <div class="overflow-hidden">
                                <div class="space-y-4 border-t border-slate-200 p-4 sm:p-5">
                                    <div class="flex items-center justify-between gap-2">
                                        <p class="text-sm font-bold text-slate-800">
                                            Chemistry Report Details
                                        </p>
                                        <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-500 flex items-center gap-1">
                                            <Fish class="size-4" />
                                            {{ c?.mamal }}
                                        </span>
                                    </div>

                                    <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6">
                                        <div class="rounded-xl border border-slate-200 bg-slate-50 px-4 py-3">
                                            <p class="text-xs font-semibold text-slate-500">ALB</p>
                                            <p class="font-mono text-lg font-bold text-slate-900">{{ c?.alb ?? '-' }}</p>
                                        </div>
                                        <div class="rounded-xl border border-slate-200 bg-slate-50 px-4 py-3">
                                            <p class="text-xs font-semibold text-slate-500">ALP</p>
                                            <p class="font-mono text-lg font-bold text-slate-900">{{ c?.alp ?? '-' }}</p>
                                        </div>
                                        <div class="rounded-xl border border-slate-200 bg-slate-50 px-4 py-3">
                                            <p class="text-xs font-semibold text-slate-500">ALT</p>
                                            <p class="font-mono text-lg font-bold text-slate-900">{{ c?.alt ?? '-' }}</p>
                                        </div>
                                        <div class="rounded-xl border border-slate-200 bg-slate-50 px-4 py-3">
                                            <p class="text-xs font-semibold text-slate-500">AMY</p>
                                            <p class="font-mono text-lg font-bold text-slate-900">{{ c?.amy ?? '-' }}</p>
                                        </div>
                                        <div class="rounded-xl border border-slate-200 bg-slate-50 px-4 py-3">
                                            <p class="text-xs font-semibold text-slate-500">TBIL</p>
                                            <p class="font-mono text-lg font-bold text-slate-900">{{ c?.tbil ?? '-' }}</p>
                                        </div>
                                        <div class="rounded-xl border border-slate-200 bg-slate-50 px-4 py-3">
                                            <p class="text-xs font-semibold text-slate-500">BUN</p>
                                            <p class="font-mono text-lg font-bold text-slate-900">{{ c?.bun ?? '-' }}</p>
                                        </div>
                                        <div class="rounded-xl border border-slate-200 bg-slate-50 px-4 py-3">
                                            <p class="text-xs font-semibold text-slate-500">CA</p>
                                            <p class="font-mono text-lg font-bold text-slate-900">{{ c?.ca ?? '-' }}</p>
                                        </div>
                                        <div class="rounded-xl border border-slate-200 bg-slate-50 px-4 py-3">
                                            <p class="text-xs font-semibold text-slate-500">PHOS</p>
                                            <p class="font-mono text-lg font-bold text-slate-900">{{ c?.phos ?? '-' }}</p>
                                        </div>
                                        <div class="rounded-xl border border-slate-200 bg-slate-50 px-4 py-3">
                                            <p class="text-xs font-semibold text-slate-500">CRE</p>
                                            <p class="font-mono text-lg font-bold text-slate-900">{{ c?.cre ?? '-' }}</p>
                                        </div>
                                        <div class="rounded-xl border border-slate-200 bg-slate-50 px-4 py-3">
                                            <p class="text-xs font-semibold text-slate-500">GLU</p>
                                            <p class="font-mono text-lg font-bold text-slate-900">{{ c?.glu ?? '-' }}</p>
                                        </div>
                                        <div class="rounded-xl border border-slate-200 bg-slate-50 px-4 py-3">
                                            <p class="text-xs font-semibold text-slate-500">NA+</p>
                                            <p class="font-mono text-lg font-bold text-slate-900">{{ c?.na_plus ?? '-' }}</p>
                                        </div>
                                        <div class="rounded-xl border border-slate-200 bg-slate-50 px-4 py-3">
                                            <p class="text-xs font-semibold text-slate-500">K+</p>
                                            <p class="font-mono text-lg font-bold text-slate-900">{{ c?.k_plus ?? '-' }}</p>
                                        </div>
                                        <div class="rounded-xl border border-slate-200 bg-slate-50 px-4 py-3">
                                            <p class="text-xs font-semibold text-slate-500">TP</p>
                                            <p class="font-mono text-lg font-bold text-slate-900">{{ c?.tp ?? '-' }}</p>
                                        </div>
                                        <div class="rounded-xl border border-slate-200 bg-slate-50 px-4 py-3">
                                            <p class="text-xs font-semibold text-slate-500">GLOB</p>
                                            <p class="font-mono text-lg font-bold text-slate-900">{{ c?.glob ?? '-' }}</p>
                                        </div>
                                        <div class="rounded-xl border border-slate-200 bg-slate-50 px-4 py-3">
                                            <p class="text-xs font-semibold text-slate-500">HEM</p>
                                            <p class="font-mono text-lg font-bold text-slate-900">{{ c?.hem ?? '-' }}</p>
                                        </div>
                                        <div class="rounded-xl border border-slate-200 bg-slate-50 px-4 py-3">
                                            <p class="text-xs font-semibold text-slate-500">LIP</p>
                                            <p class="font-mono text-lg font-bold text-slate-900">{{ c?.lip ?? '-' }}</p>
                                        </div>
                                        <div class="rounded-xl border border-slate-200 bg-slate-50 px-4 py-3">
                                            <p class="text-xs font-semibold text-slate-500">ICT</p>
                                            <p class="font-mono text-lg font-bold text-slate-900">{{ c?.ict ?? '-' }}</p>
                                        </div>
                                    </div>

                                    <div class="grid grid-cols-1 gap-4 md:grid-cols-[1.4fr_1fr]">
                                        <div v-if="c?.note" class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                                            <p class="flex items-center gap-2 text-xs font-semibold text-slate-600">
                                                <AlignLeft class="size-4" />
                                                Note
                                            </p>
                                            <p class="mt-2 text-sm leading-relaxed text-slate-700">
                                                {{ c?.note }}
                                            </p>
                                        </div>
                                        <div v-if="c?.img" class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                                            <div class="mb-2 flex items-center justify-between gap-2">
                                                <p class="flex items-center gap-2 text-xs font-semibold text-slate-600">
                                                    <ImageIcon class="size-4" />
                                                    Lab Result Attachment
                                                </p>
                                            </div>
                                            <img
                                                :src="`/storage/${c.img}`"
                                                :alt="`${c.mamal} chemistry lab result attachment`"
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
                        <div v-if="user?.level == 3 && user?.role != 'Head' && !c?.approval" class="flex gap-2">
                            <Menu :href="route('specific.chimestry.edit', c?.id)" class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                                <Pencil class="size-4" />
                                Edit
                            </Menu>
                        </div>
                        <div class="flex gap-2">
                            <button v-if="user?.level == 2 && c?.approval && !c?.approval?.acknowledged?.acknowledged" type="button" @click="acknowledge(c)" class="inline-flex items-center gap-2 rounded-xl border border-indigo-200 bg-indigo-50 px-4 py-2 text-sm font-semibold text-indigo-700 hover:bg-indigo-100">
                                <BadgeCheck class="size-4" />
                                Acknowledged
                            </button>
                            <button v-if="user?.role == 'Head' && !c?.approval" type="button" @click="approve(c?.id)" class="inline-flex items-center gap-2 rounded-xl bg-emerald-600 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-700">
                                <CheckCircle2 class="size-4" />
                                Approve
                            </button>
                        </div>
                    </div>
                </article>
            </template>
        </section>

        <section class="mt-6">
            <PaginationNumber :pagination="pagination" :name="'Chimestry reports'" @next="next" @page="page" @prev="prev" />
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