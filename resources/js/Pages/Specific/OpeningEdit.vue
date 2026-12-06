<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';
import { onMounted, ref, watch } from 'vue';
import { eror, succes } from '@/Helper/Toast';
import axios from 'axios';
import { Video, Sun, UserCheck, ListChecks, Layers, GripVertical, TextAlignStart, Check, Upload, Siren, FileText, X } from 'lucide-vue-next'
import { computed } from 'vue';
import { onBeforeUnmount } from 'vue';
import { usePage } from '@inertiajs/vue3';
import FullScreenLoading from '@/Components/FullScreenLoading.vue';
import LoadingPrimary from '@/Components/Layout/LoadingPrimary.vue';

const user = usePage().props?.auth;
const props = defineProps(['result', 'sheet']);
const errors = ref({})
const loading = ref(false);
const previewUrls = ref({});
const fileInputVersion = ref({});
const form = ref({
    sheet: props?.result?.map(item => ({
        id: item?.id,
        question_id: item?.question_id,
        question: item?.question,
        type: item?.type,
        required: Boolean(Number(item?.required)),
        reference: item?.reference,
        answer: item?.type === 'Upload'
            ? null
            : item?.type === 'Checklist'
                ? (item?.answer === true ? 'Normal' : item?.answer === false ? 'Abnormal' : '')
                : (item?.answer ?? ''),
        file: item?.file,
        file_url: item?.file_url,
        remove_file: false
    }))
})
const standardquestion = computed(()=>{
    return form.value?.sheet?.filter(question => {
        return !question?.reference
    }).length
})
const additionalquestion = computed(()=>{
    return form.value?.sheet?.filter(question => {
        return question?.reference
    }).length
})
function getAnswer(id) {
    return form.value.sheet.find(item =>
        item?.question_id === Number(id)
    );
}
const displayedQuestions = computed(() => {
    return form.value?.sheet?.filter(question => {
        if (!question.reference) return true;
        const parent = getAnswer(question.reference);
        return parent?.answer === 'Abnormal';
    });
});
const answered = computed(()=>{
    return form?.value?.sheet?.filter(item => {
        return item?.answer
    }).length
})
const progress = computed(()=>{
    return Math.round((answered.value / (standardquestion.value + additionalquestion.value) * 100))
})
function hasFile(question) {
    return question?.answer instanceof File || (question.file && !question.remove_file);
}
function pickFile(e, questionId) {
    const file = e.target.files?.[0];
    if (!file) return;
    const answer = getAnswer(questionId);
    if (!answer) return;
    // Hapus preview lama jika ada
    if (previewUrls.value[questionId]) {
        URL.revokeObjectURL(previewUrls.value[questionId]);
    }
    // Simpan File ke Pinia
    answer.answer = file;
    // Buat preview jika gambar
    previewUrls.value[questionId] = file.type.startsWith('image/') ? URL.createObjectURL(file) : null;
    delete errors.value[`sheet.${form.value?.findIndex(q => q?.question_id === questionId)}.answer`];
}

function removeFile(questionId) {
    const answer = getAnswer(questionId);
    if (!answer) return;
    if (previewUrls.value[questionId]) {
        URL.revokeObjectURL(previewUrls.value[questionId]);
    }
    answer.answer = null;
    previewUrls.value[questionId] = null;
    fileInputVersion.value[questionId] = (fileInputVersion.value[questionId] || 0) + 1;
}
function clearChildAnswers(questionId) {
    form.value.sheet.filter(question => question?.reference == questionId).forEach(question => {
        const child = getAnswer(question?.question_id);
        if (!child) return;
        // Hapus preview gambar
        if (previewUrls.value[question?.question_id]) {
            URL.revokeObjectURL(previewUrls.value[question?.question_id]);
            previewUrls.value[question?.question_id] = null;
        }
        // Kosongkan jawaban
        child.answer = question?.type === 'Upload' ? null : '';
        // Reset input file
        fileInputVersion.value[question?.question_id] = (fileInputVersion.value[question?.question_id] || 0) + 1;
    });
}
async function update() {
    try{
        loading.value = true;
        const formData = new FormData();
        form.value?.sheet.forEach((item, index) => {
            formData.append(`sheet[${index}][id]`, item.id);
            formData.append(`sheet[${index}][question_id]`, item.question_id);
            formData.append(`sheet[${index}][type]`, item.type);
            formData.append(`sheet[${index}][required]`, item.required ? 1 : 0);
            if (item.answer instanceof File) {
                formData.append(`sheet[${index}][answer]`, item.answer);
            } else {
                formData.append(`sheet[${index}][answer]`, item.answer ?? '');
            }
        });
        formData.append('_method', 'PATCH');
        const response = await axios.post(route('specific.opening.gear.update', props?.sheet), formData);
        succes('Success', 'The Opening Gear Check report has been updated.')
    }catch(error){
        if (error?.response?.status == 422) {
            errors.value = error?.response?.data?.errors;
        }
        eror(error?.response?.status, error?.response?.data?.message);
    }finally{
        loading.value = false;
    }
}
onBeforeUnmount(() => {
    Object.values(previewUrls.value).forEach(url => {
        if (url) URL.revokeObjectURL(url);
    });
});
</script>

<template>
    <Head title="Edit Opening Gear Check" />
    <AuthenticatedLayout>
        <template #header>
            <h1 class="font-semibold">Edit Opening Gear Check</h1>
        </template>

        <section class="card-in font-second w-full mx-auto rounded-2xl border border-slate-200 bg-gradient-to-br from-white via-white to-sky-50 p-4 sm:p-6 shadow-sm">
            <!-- Header -->
            <div class="grid gap-4 lg:grid-cols-[1fr_auto] lg:items-start">
                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="rounded-md bg-black px-2 py-1 text-xs font-bold uppercase text-white">Update form</span>
                    </div>
                    <h2 class="mt-3 text-xl font-extrabold text-slate-900 sm:text-2xl lg:text-3xl">Opening Gear Check — Camera Inspection</h2>
                    <p class="mt-1 max-w-2xl text-sm text-slate-600 sm:text-base">Ensure sensor integrity, battery mount reliability, focus calibration, and physical cosmetic standard before outdoor dolphin lagoon documentation.</p>
                </div>

                <div class="grid gap-2 sm:grid-cols-2 lg:grid-cols-1">
                    <div class="chip flex items-center gap-3 rounded-xl border border-slate-200 bg-slate-50/80 px-3 py-2">
                        <Video class="size-4 shrink-0 text-teal-600" />
                        <div class="leading-tight"><p class="text-xs font-semibold uppercase text-slate-400">Division</p><p class="text-sm font-bold text-slate-800">{{ user?.division }}</p></div>
                    </div>
                    <div class="chip flex items-center gap-3 rounded-xl border border-slate-200 bg-slate-50/80 px-3 py-2">
                        <UserCheck class="size-4 shrink-0 text-emerald-600" />
                        <div class="leading-tight"><p class="text-xs font-semibold uppercase text-slate-400">Officer</p><p class="text-sm font-bold text-slate-800">{{ user?.user?.name }}</p></div>
                    </div>
                </div>
            </div>
            <hr class="my-5 border-slate-200" />
            <!-- Stats -->
            <div class="grid gap-3 md:grid-cols-[auto_auto_1fr]">
                <div class="chip flex items-center gap-3 rounded-xl border border-slate-200 bg-slate-50/80 p-3">
                    <span class="grid size-10 place-items-center rounded-lg bg-sky-100 text-sky-600"><ListChecks class="size-5" /></span>
                    <div class="leading-tight"><p class="text-sm text-slate-500">Total Standard Question</p><p class="text-lg font-extrabold text-slate-900">{{ standardquestion }} Questions</p></div>
                </div>
                <div class="chip flex items-center gap-3 rounded-xl border border-slate-200 bg-slate-50/80 p-3">
                    <span class="grid size-10 place-items-center rounded-lg bg-indigo-100 text-indigo-600"><Layers class="size-5" /></span>
                    <div class="leading-tight"><p class="text-sm text-slate-500">Total Case Question</p><p class="text-sm font-bold text-slate-800">{{ additionalquestion }} Question</p></div>
                </div>
                <div class="flex flex-col justify-center gap-2 rounded-xl border border-slate-200 bg-slate-50/80 p-3">
                    <div class="flex items-center justify-between text-sm"><span class="font-semibold text-slate-600">Progress</span><span class="font-bold text-sky-600">{{ answered }} of {{ form?.sheet?.length }} answered</span></div>
                    <div class="h-2.5 overflow-hidden rounded-full bg-slate-200"><div :style="{width: `${progress}%`}" class="bar h-full rounded-full bg-gradient-to-r from-sky-400 to-cyan-500 transition-all duration-300" /></div>
                </div>
            </div>
        </section>

        <form action="" @submit.prevent="update" class="my-5 space-y-3">
            <div v-for="(question, index) in displayedQuestions" :key="index" class="grid gap-4 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-6 font-second">
                <div class="flex flex-wrap items-center gap-3">
                    <GripVertical class="size-4 cursor-grab text-slate-400" />
                    <span class="grid size-6 place-items-center rounded-md bg-slate-900 text-xs font-bold text-white">{{ index + 1 }}</span>
                    <template v-if="question?.type == 'Text'">
                        <span class="flex items-center gap-1 rounded-lg bg-slate-50 px-2 py-1 text-xs font-semibold text-slate-600 ring-1 ring-slate-200">
                            <TextAlignStart class="size-4" />Text
                        </span>
                        <span v-if="question?.reference" class="flex items-center gap-1 rounded-lg bg-red-50 px-2 py-1 text-xs font-semibold text-red-600 ring-1 ring-red-200">
                            <Siren class="size-4" />CASE
                        </span>
                    </template>
                    <template v-else-if="question?.type == 'Checklist'">
                        <span class="flex items-center gap-1 rounded-lg bg-emerald-50 px-2 py-1 text-xs font-semibold text-emerald-600 ring-1 ring-emerald-200">
                            <Check class="size-4" />Checklist
                        </span>
                    </template>
                    <template v-else>
                        <span class="flex items-center gap-1 rounded-lg bg-yellow-50 px-2 py-1 text-xs font-semibold text-yellow-600 ring-1 ring-yellow-200">
                            <Upload class="size-4" />Upload
                        </span>
                        <span v-if="question?.reference" class="flex items-center gap-1 rounded-lg bg-red-50 px-2 py-1 text-xs font-semibold text-red-600 ring-1 ring-red-200">
                            <Siren class="size-4" />CASE
                        </span>
                    </template>
                    <span v-if="question?.required" class="ml-auto flex items-center gap-2 text-xs font-semibold text-slate-600">
                        <span class="grid size-4 place-items-center rounded bg-red-500 text-white"><Check class="size-3" /></span>Required
                    </span>
                </div>

                <div class="grid gap-2">
                    <label class="text-xs font-bold uppercase tracking-wider text-slate-500">Question</label>
                    <span class="w-full rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-medium text-slate-800">{{ question?.question }}</span>
                </div>

                <template v-if="question?.type == 'Text'">
                    <div>
                        <textarea id="owner" v-model="getAnswer(question?.question_id).answer" placeholder="Something" class="w-full resize-none rounded-lg border border-slate-300 px-3 py-2 text-sm md:text-base text-slate-800 placeholder:text-slate-400 focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500"></textarea>
                        <p v-if="errors[`sheet.${index}.answer`]" class="mt-1 text-xs text-red-500">{{ errors[`sheet.${index}.answer`][0] }}</p>
                    </div>
                </template>
                <template v-else-if="question?.type == 'Checklist'">
                    <div class="flex gap-x-5 items-center justify-start">
                        <label for="">
                            <input type="radio" value="Normal" :name="`question-${question?.question_id}`" v-model="getAnswer(question?.question_id).answer" id="" @change="clearChildAnswers(question?.question_id)">
                            Normal
                        </label>
                        <label for="">
                            <input type="radio" value="Abnormal" :name="`question-${question?.question_id}`" v-model="getAnswer(question?.question_id).answer" id="">
                            Abnormal
                        </label>
                    </div>
                    <p v-if="errors[`sheet.${index}.answer`]" class="text-xs text-red-500">
                        {{ errors[`sheet.${index}.answer`][0] }}
                    </p>
                </template>
                <template v-else>
                    <div class="mt-3">
                        <div v-if="hasFile(question)" class="relative rounded-lg border border-slate-300 p-3" >
                            <button
                                type="button"
                                @click="removeFile(question?.question_id)"
                                class="absolute -right-2 -top-2 rounded-full bg-slate-700 p-1 text-white shadow hover:bg-slate-900"
                            >
                                <X :size="12" />
                            </button>

                            <!-- Image baru -->
                            <img v-if="previewUrls[question?.question_id]" :src="previewUrls[question?.question_id]" class="mx-auto max-h-48 w-full rounded-lg object-contain" />

                            <!-- Image lama dari server -->
                            <img v-else-if="!question?.answer && question.file_url?.match(/\.(jpg|jpeg|png|webp)(\?.*)?$/i)" :src="question.file_url" class="mx-auto max-h-48 w-full rounded-lg object-contain" />

                            <!-- PDF / Other file -->
                            <div v-else class="flex items-center justify-center gap-2 py-4">
                                <FileText :size="20" class="text-slate-500" />
                                <span class="max-w-[70%] truncate text-sm text-slate-700">
                                    {{ question?.answer instanceof File ? question?.answer?.name : question?.file.split('/').pop() }}
                                </span>
                            </div>
                        </div>

                        <!-- UPLOAD -->
                        <label v-else class="flex cursor-pointer flex-col items-center justify-center gap-1.5 rounded-lg border-2 border-dashed border-slate-300 px-4 py-6 text-center transition hover:border-emerald-400 hover:bg-emerald-50/40" >
                            <input
                                :key="`${question?.question_id}-${fileInputVersion[question?.question_id] || 0}`"
                                type="file"
                                accept=".jpg,.jpeg,.png,.pdf"
                                class="hidden"
                                @change="pickFile($event, question?.question_id)"
                            />

                            <div class="rounded-lg bg-emerald-500 p-2">
                                <Upload :size="16" class="text-white" />
                            </div>

                            <p class="text-xs text-slate-600 md:text-sm">
                                <span class="font-medium text-emerald-600">Upload</span>
                                or drop photo here.
                            </p>

                            <p class="text-xs text-slate-400">
                                JPG, PNG, or PDF (Max. 2 MB)
                            </p>
                        </label>
                        <p v-if="errors[`sheet.${index}.answer`]" class="text-xs text-red-500">
                            {{ errors[`sheet.${index}.answer`][0] }}
                        </p>
                    </div>
                </template>
            </div>
            <button type="submit" class="w-full text-center my-5 py-2 rounded-lg bg-emerald-500 text-white text-sm font-second hover:bg-emerald-600 active:scale-95 transition-all duration-300">
                Update
            </button>
        </form>
        <FullScreenLoading v-if="loading">
            <LoadingPrimary />
        </FullScreenLoading>
    </AuthenticatedLayout>
</template>

<style scoped>
.card-in { animation: card-in .5s ease-out both }
.chip { transition: transform .2s, box-shadow .2s }
.chip:hover { transform: translateY(-.125rem); box-shadow: 0 .5rem 1rem -.5rem rgb(14 165 233 / .35) }
.bar { transform-origin: left; animation: bar-grow .9s .3s ease-out both, bar-pulse 2s 1.2s ease-in-out infinite }
@keyframes card-in { from { opacity: 0; transform: translateY(.75rem) } }
@keyframes bar-grow { from { transform: scaleX(0) } }
@keyframes bar-pulse { 50% { opacity: .6 } }
@media (prefers-reduced-motion: reduce) { .card-in, .bar, .chip { animation: none; transition: none } }
</style>