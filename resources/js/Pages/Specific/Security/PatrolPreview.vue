<script setup>
import SearchAnimation from '@/Components/SearchAnimation.vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import { onMounted, ref, watch } from 'vue';
import { User, Clock, X, ArrowLeft, FileDown, MapPin, ChevronDown, Check, CircleCheck, ListChecks, MessageSquare, Image, ShieldCheck, TriangleAlert, ChevronLeft, ChevronRight } from 'lucide-vue-next'
import { eror, succes } from '@/Helper/Toast';
import axios from 'axios';
import { usePage } from '@inertiajs/vue3';
import { onBeforeUnmount } from 'vue';
import PaginationNumber from '@/Components/PaginationNumber.vue';
import LoadingPrimary from '@/Components/Layout/LoadingPrimary.vue';
import { formatTime } from '@/Helper/FormatTime';
import SearchLoad from '@/Components/SearchLoad.vue';
import { computed } from 'vue';
import { formatDateTime } from '@/Helper/FormatDateTime';
import Menu from '@/Components/Menu.vue';
import FullScreenLoading from '@/Components/FullScreenLoading.vue';

const user = usePage().props?.auth;
const persentase = ref(0);
const props = defineProps(['areas', 'result']);
const answer = ref([]);
const loading = ref(false);
const areanow = ref(1);

const selectarea = computed(()=>{
    return props?.areas?.find(item => item?.id == areanow?.value) ?? null
})

const answerarea = computed(()=>{
    return answer?.value?.areas?.find(item => item.area_id == selectarea?.value?.id) ?? null
})

const getanswer = (id)=>{
    const data = answerarea?.value?.answers?.find(item => item.question_id == id) ?? null
    return data?.answer ?? null
}
const getdate = (id)=>{
    const data = answerarea?.value?.answers?.find(item => item.question_id == id) ?? null
    return data?.date ?? null
}

const patrolareaprogres = computed(()=>{
    const total = props?.areas?.length ?? 0
    const done = answer?.value?.areas?.length ?? 0
    return total > 0 ? Math.round((done / total) * 100) : 0
})
async function acknowledged() {
    try{
        loading.value = true;
        const response = await axios.patch(route('specific.patrol.done', props?.result?.id));
        succes('Success', 'Success mark as acknowled');
        props.result.acknowledged = true;
        props.result.acknowledged_at = response?.data?.time;
    }catch(error){
        eror(error?.response?.status, error?.response?.data?.message);
    }finally{
        loading.value = false;
    }
}
async function approve(value) {
    try{
        loading.value = true;
        const response = await axios.patch(route('specific.patrol.done', props?.result?.id),{
            value: value
        });
        succes('Success', `Success mark as ${value ? 'Approve' : 'Reject'}`);
    }catch(error){
        eror(error?.response?.status, error?.response?.data?.message);
    }finally{
        loading.value = false;
    }
}
onMounted(()=>{
    answer.value = props?.result;
    setTimeout(()=>{
        const interval = setInterval(() => {
            persentase.value++;
            if (persentase.value >= patrolareaprogres.value) {
                persentase.value = patrolareaprogres.value;
                clearInterval(interval);
            }
        }, 50);
    },1000)
})
</script>

<template>
    <Head title="Patrol Preview" />
    <AuthenticatedLayout>
        <template #header>
            <h1 class="font-semibold">Patrol Preview</h1>
        </template>

        <header data-aos="fade-down" class="grid gap-3 rounded-xl border border-slate-200 bg-white p-4 shadow-sm sm:p-6">
            <div class="flex flex-wrap items-center gap-2">
                <span class="rounded bg-black px-2 py-1 text-xs font-bold text-white">{{ props?.result?.officer?.position }}</span>
                <span v-if="props?.result?.acknowledged" class="flex items-center gap-1 rounded-full border border-emerald-200 bg-emerald-50 px-2 py-1 text-xs font-medium text-emerald-700"><CircleCheck class="size-3" />Acknowledged at {{ formatDateTime(props?.result?.acknowledged_at) }}</span>
                <span class="text-xs text-slate-400">{{ props?.result?.officer?.shift }} ({{ formatTime(props?.result?.officer?.start) }} - {{ formatTime(props?.result?.officer?.end) }})</span>
            </div>
            <div class="grid gap-3 grid-cols-1 lg:grid-cols-2">
                <h1 class="text-lg font-bold text-slate-900 sm:text-xl">Review secuirty patrol results</h1>
                <div class="flex gap-2 md:justify-end">
                    <Menu :href="route('daily.patrols')" class="flex flex-1 items-center justify-center gap-2 rounded-lg border border-slate-200 px-3 py-2 text-xs font-medium hover:bg-slate-50 sm:flex-none"><ArrowLeft class="size-4" />Back to List</Menu>
                    <template v-if="user?.level == 2 && !props?.result?.acknowledged">
                        <form action="" @submit.prevent="acknowledged">
                            <button type="submit" class="flex flex-1 items-center justify-center gap-2 rounded-lg bg-sky-600 px-3 py-2 text-xs font-medium text-white hover:bg-sky-700 sm:flex-none"><Check class="size-4" />Mark as Acknowled</button>
                        </form>
                    </template>
                    <template v-if="user?.level == 3 && user?.role == 'Head'">
                        <form action="" @submit.prevent class="grid gap-2 grid-cols-2">
                            <button type="submit" @click="approve(true)" class="flex flex-1 items-center justify-center gap-2 rounded-lg bg-emerald-500 px-3 py-2 text-xs font-medium text-white hover:bg-emerald-600 sm:flex-none"><Check class="size-4" />Approve</button>
                            <button type="submit" @click="approve(false)" class="flex flex-1 items-center justify-center gap-2 rounded-lg bg-red-500 px-3 py-2 text-xs font-medium text-white hover:bg-red-600 sm:flex-none"><X class="size-4" />Reject</button>
                        </form>
                    </template>
                </div>
            </div>
            <div class="flex flex-wrap gap-x-6 gap-y-1 text-xs text-slate-500">
                <span class="flex items-center gap-1"><User class="size-3" />Officer: {{ props?.result?.officer?.name }}</span>
                <span class="flex items-center gap-1"><Clock class="size-3" />Patrol Start Time: {{ formatDateTime(props?.result?.start) }}</span>
            </div>
        </header>

        <section data-aos="fade-up" class="grid gap-4 rounded-xl border border-slate-200 bg-white p-4 shadow-sm sm:p-6 my-5">
            <div class="grid gap-3 sm:grid-cols-2 sm:items-center">
                <div class="flex items-center gap-3 rounded-lg border border-slate-200 p-2">
                    <span class="grid size-9 place-items-center rounded-lg bg-sky-50 text-sky-600"><MapPin class="size-5" /></span>
                    <div class="w-full space-y-1">
                        <p class="text-xs text-slate-400">Select Area</p>
                        <select name="" id="" v-model="areanow" class="w-full text-sm font-semibold rounded-xl border border-slate-200">
                            <option v-for="area in props?.areas" :value="area?.id">{{ area?.name }}</option>
                        </select>
                    </div>
                </div>
                <div class="flex items-center gap-3 rounded-lg bg-slate-50 px-3 py-2 text-xs text-slate-500">
                    <span class="whitespace-nowrap">Patrol Area Progress:</span>
                    <div class="h-2 flex-1 rounded-full bg-slate-200 overflow-hidden"><div class="h-full rounded-full bg-emerald-500 transition-all duration-300" :style="{width: `${persentase}%`}" /></div>
                    <span class="whitespace-nowrap font-semibold text-slate-700">{{ persentase }}% ({{ answer?.areas?.length }} /{{ props?.areas?.length }} Checked)</span>
                </div>
            </div>
        </section>

        <section v-if="selectarea" class="space-y-3">
            <article v-for="(q, idx) in selectarea?.question" class="grid gap-3 rounded-xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5">
                <div class="grid gap-1 sm:grid-cols-[1fr_auto]">
                    <div class="flex flex-wrap items-center gap-2 text-xs">
                        <template v-if="q?.case === 'Normal'">
                            <span class="rounded bg-sky-100 px-2 py-0.5 text-sky-700">Normal Question</span>
                        </template>
                        <template v-else-if="q?.case === 'Additional'">
                            <span class="rounded bg-slate-100 px-2 py-0.5 text-slate-700">Additional Question</span>
                        </template>
                        <template v-else>
                            <span class="rounded bg-rose-100 px-2 py-0.5 text-rose-700">{{ q?.case }} Question</span>
                        </template>

                        <template v-if="q?.type == 'Checklist'">
                            <span class="flex items-center gap-1 rounded border border-slate-200 px-2 py-0.5"><ListChecks class="size-3" />Checklist Answer</span>
                        </template>
                        <template v-else-if="q?.type == 'Text'">
                            <span class="flex items-center gap-1 rounded border border-slate-200 px-2 py-0.5"><MessageSquare class="size-3" />Text Answer</span>
                        </template>
                        <template v-else>
                            <span class="flex items-center gap-1 rounded border border-slate-200 px-2 py-0.5"><Image class="size-3" />Upload Answer</span>
                        </template>
                    </div>
                    <p v-if="getdate(q?.id)" class="text-xs text-slate-400 sm:text-right">answered at<br /><b class="text-slate-700">{{ formatDateTime(getdate(q?.id)) }}</b></p>
                </div>
                <h2 class="text-sm font-semibold sm:text-base">{{ idx + 1 }}. {{ q?.question }}</h2>
                <template v-if="q?.type == 'Checklist'">
                    <div class="grid gap-2 rounded-lg bg-slate-50 p-3">
                        <p class="text-xs font-semibold text-slate-400">Answer</p>
                        <template v-if="getanswer(q?.id) == true">
                            <div class="grid gap-2 sm:grid-cols-2">
                                <span class="flex items-center justify-center gap-2 rounded-lg border border-emerald-500 bg-emerald-50 px-3 py-2 text-xs font-medium text-emerald-700"><Check class="size-4" />Normal</span>
                                <span class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-center text-xs text-slate-300">Abnormal</span>
                            </div>
                        </template>
                        <template v-else-if="getanswer(q?.id) == false">
                            <div class="grid gap-2 sm:grid-cols-2">
                                <span class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-center text-xs text-slate-300">Normal</span>
                                <span class="flex items-center justify-center gap-2 rounded-lg border border-pink-500 bg-pink-50 px-3 py-2 text-xs font-medium text-pink-700"><Check class="size-4" />Abnormal</span>
                            </div>
                        </template>
                        <template v-else>
                            <div class="grid gap-2 sm:grid-cols-2">
                                <span class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-center text-xs text-slate-300">Normal</span>
                                <span class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-center text-xs text-slate-300">Abnormal</span>
                            </div>
                        </template>
                        <p class="flex items-center gap-2 text-xs text-red-500"><ShieldCheck class="size-3 text-red-600" />Required</p>
                    </div>
                </template>
                <template v-else-if="q?.type == 'Text'">
                    <div class="grid gap-2 rounded-lg bg-slate-50 p-3">
                        <p class="text-xs font-semibold text-slate-400">Answer</p>
                        <p class="rounded-lg border border-slate-200 bg-white p-3 text-sm text-slate-600">"{{ getanswer(q?.id) }}"</p>
                    </div>
                </template>
                <template v-else>
                    <figure v-if="getanswer(q?.id)" class="grid gap-1 rounded-lg border border-slate-200 bg-white p-2">
                        <img :src="`/storage/${getanswer(q?.id)}`" alt="answer" class="aspect-video w-full rounded object-contain" />
                    </figure>
                </template>
            </article>
        </section>

        <FullScreenLoading v-if="loading">
            <LoadingPrimary />
        </FullScreenLoading>
        
    </AuthenticatedLayout>
</template>

