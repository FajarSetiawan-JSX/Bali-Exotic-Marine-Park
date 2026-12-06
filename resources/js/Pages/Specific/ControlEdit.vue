<script setup>
import { computed, onBeforeUnmount, onMounted, ref } from 'vue';
import { Head } from '@inertiajs/vue3';
import { TextAlignStart, Check, GripVertical, Upload, FileText, X, Siren } from 'lucide-vue-next';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import FullScreenLoading from '@/Components/FullScreenLoading.vue';
import LoadingPrimary from '@/Components/Layout/LoadingPrimary.vue';
import { usePage } from '@inertiajs/vue3';
import { eror, succes } from '@/Helper/Toast';
import axios from 'axios';

const user = usePage().props?.auth;
const props = defineProps(['result', 'sheet']);
const loading = ref(false);
const previewUrls = ref({});
const fileInputVersion = ref({});
const errors = ref({});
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
});

function getAnswer(id) {
    return form.value.sheet.find(item =>
        Number(item.question_id) === Number(id)
    );
}
function errKey(question) {
    return `sheet.${form.value.sheet.indexOf(question)}.answer`;
}
function hasFile(question) {
    return question.answer instanceof File || (question.file && !question.remove_file);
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

    answer.answer = file;
    answer.remove_file = false;

    // Buat preview jika gambar
    previewUrls.value[questionId] = file.type.startsWith('image/')
        ? URL.createObjectURL(file)
        : null;

    delete errors.value[errKey(answer)];
}

function removeFile(questionId) {
    const answer = getAnswer(questionId);
    if (!answer) return;
    if (previewUrls.value[questionId]) {
        URL.revokeObjectURL(previewUrls.value[questionId]);
    }
    answer.answer = null;
    // Kalau ada file lama di server, tandai untuk dihapus
    if (answer.file) answer.remove_file = true;
    previewUrls.value[questionId] = null;
    fileInputVersion.value[questionId] = (fileInputVersion.value[questionId] || 0) + 1;
}
function clearChildAnswers(questionId) {
    form.value.sheet.filter(question => question.reference == questionId).forEach(child => {
        // Hapus preview gambar
        if (previewUrls.value[child.question_id]) {
            URL.revokeObjectURL(previewUrls.value[child.question_id]);
            previewUrls.value[child.question_id] = null;
        }
        // Kosongkan jawaban
        child.answer = child.type === 'Upload' ? null : '';
        if (child.file) child.remove_file = true;
        // Reset input file
        fileInputVersion.value[child.question_id] = (fileInputVersion.value[child.question_id] || 0) + 1;
    });
}
const displayedQuestions = computed(() => {
    return form.value.sheet.filter(question => {
        if (!question.reference) return true;
        const parent = getAnswer(question.reference);
        return parent?.answer === 'Abnormal';
    });
});
async function update() {
    try {
        loading.value = true;
        errors.value = {};
        const formData = new FormData();
        formData.append('_method', 'PATCH');
        form.value.sheet.forEach((item, index) => {
            formData.append(`sheet[${index}][id]`, item.id);
            formData.append(`sheet[${index}][question_id]`, item.question_id);
            formData.append(`sheet[${index}][type]`, item.type);
            formData.append(`sheet[${index}][required]`, item.required ? 1 : 0);
            formData.append(`sheet[${index}][remove_file]`, item.remove_file ? 1 : 0);
            if (item.answer instanceof File) {
                formData.append(`sheet[${index}][answer]`, item.answer);
            } else {
                formData.append(`sheet[${index}][answer]`, item.answer ?? '');
            }
        });
        await axios.post(route('specific.control.update', props?.sheet), formData);
        succes('Success', 'The Control report has been updated.')
    } catch (error) {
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
    <Head title="Edit Control Report" />

    <AuthenticatedLayout>
        <template #header>
            <h1 class="font-semibold">Edit Control Report</h1>
        </template>

        <section>
            <div data-aos="fade-up" class="flex flex-col gap-4 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-6 md:flex-row md:items-center md:justify-between font-second">
                <div class="grid gap-3 md:col-span-3">
                    <div data-aos="fade-right" data-aos-delay="100" class="flex flex-wrap gap-2 text-xs font-semibold">
                        <span class="flex items-center gap-2 rounded-full bg-sky-50 px-3 py-1 text-sky-600 ring-1 ring-sky-200">
                            <span class="size-2 rounded-full bg-sky-500" />Control Report Form
                        </span>
                    </div>
                    <div data-aos="fade-up" data-aos-delay="200" class="grid gap-1">
                        <h1 class="text-lg font-bold text-slate-800 sm:text-xl">Control Report • {{ user?.division }}</h1>
                        <p class="text-xs text-slate-500 sm:text-sm">Standard daily control form based on questions specific to each division</p>
                    </div>
                </div>

                <div data-aos="zoom-in" data-aos-delay="300" class="flex shrink-0 items-center gap-3 rounded-xl border border-slate-200 bg-slate-50 p-4">
                    <span class="grid size-10 place-items-center rounded-lg bg-black text-lg font-bold text-white">{{ form.sheet.length }}</span>
                    <div class="grid">
                        <span class="text-xs font-bold uppercase tracking-wide text-slate-700">Total Question</span>
                        <span class="text-xs text-slate-500">Text • Checklist • Upload</span>
                    </div>
                </div>
            </div>
        </section>

        <form action="" @submit.prevent="update" class="my-5 space-y-3">
            <div v-for="(question, index) in displayedQuestions" :key="question.question_id" class="grid gap-4 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-6 font-second">
                <div class="flex flex-wrap items-center gap-3">
                    <GripVertical class="size-4 cursor-grab text-slate-400" />
                    <span class="grid size-6 place-items-center rounded-md bg-slate-900 text-xs font-bold text-white">{{ index + 1 }}</span>
                    <template v-if="question.type == 'Text'">
                        <span class="flex items-center gap-1 rounded-lg bg-slate-50 px-2 py-1 text-xs font-semibold text-slate-600 ring-1 ring-slate-200">
                            <TextAlignStart class="size-4" />Text
                        </span>
                        <span v-if="question.reference" class="flex items-center gap-1 rounded-lg bg-red-50 px-2 py-1 text-xs font-semibold text-red-600 ring-1 ring-red-200">
                            <Siren class="size-4" />CASE
                        </span>
                    </template>
                    <template v-else-if="question.type == 'Checklist'">
                        <span class="flex items-center gap-1 rounded-lg bg-emerald-50 px-2 py-1 text-xs font-semibold text-emerald-600 ring-1 ring-emerald-200">
                            <Check class="size-4" />Checklist
                        </span>
                    </template>
                    <template v-else>
                        <span class="flex items-center gap-1 rounded-lg bg-yellow-50 px-2 py-1 text-xs font-semibold text-yellow-600 ring-1 ring-yellow-200">
                            <Upload class="size-4" />Upload
                        </span>
                        <span v-if="question.reference" class="flex items-center gap-1 rounded-lg bg-red-50 px-2 py-1 text-xs font-semibold text-red-600 ring-1 ring-red-200">
                            <Siren class="size-4" />CASE
                        </span>
                    </template>
                    <span v-if="question.required" class="ml-auto flex items-center gap-2 text-xs font-semibold text-slate-600">
                        <span class="grid size-4 place-items-center rounded bg-red-500 text-white"><Check class="size-3" /></span>Required
                    </span>
                </div>
                <div class="grid gap-2">
                    <label class="text-xs font-bold uppercase tracking-wider text-slate-500">Question</label>
                    <span class="w-full rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-medium text-slate-800">{{ question.question }}</span>
                </div>
                <template v-if="question.type == 'Text'">
                    <div>
                        <textarea v-model="getAnswer(question.question_id).answer" placeholder="Something" class="w-full resize-none rounded-lg border border-slate-300 px-3 py-2 text-sm md:text-base text-slate-800 placeholder:text-slate-400 focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500"></textarea>
                        <p v-if="errors[errKey(question)]" class="mt-1 text-xs text-red-500">{{ errors[errKey(question)][0] }}</p>
                    </div>
                </template>
                <template v-else-if="question.type == 'Checklist'">
                    <div class="flex gap-x-5 items-center justify-start">
                        <label for="">
                            <input type="radio" value="Normal" :name="`question-${question.question_id}`" v-model="getAnswer(question.question_id).answer" id="" @change="clearChildAnswers(question.question_id)">
                            Normal
                        </label>
                        <label for="">
                            <input type="radio" value="Abnormal" :name="`question-${question.question_id}`" v-model="getAnswer(question.question_id).answer" id="">
                            Abnormal
                        </label>
                    </div>
                    <p v-if="errors[errKey(question)]" class="text-xs text-red-500">
                        {{ errors[errKey(question)][0] }}
                    </p>
                </template>
                <template v-else>
                    <div class="mt-3">
                        <!-- PREVIEW -->
                        <div v-if="hasFile(question)" class="relative rounded-lg border border-slate-300 p-3" >
                            <button
                                type="button"
                                @click="removeFile(question.question_id)"
                                class="absolute -right-2 -top-2 rounded-full bg-slate-700 p-1 text-white shadow hover:bg-slate-900"
                            >
                                <X :size="12" />
                            </button>

                            <!-- Image baru -->
                            <img v-if="previewUrls[question.question_id]" :src="previewUrls[question.question_id]" class="mx-auto max-h-48 w-full rounded-lg object-contain" />

                            <!-- Image lama dari server -->
                            <img v-else-if="!question.answer && question.file_url?.match(/\.(jpg|jpeg|png|webp)(\?.*)?$/i)" :src="question.file_url" class="mx-auto max-h-48 w-full rounded-lg object-contain" />

                            <!-- PDF / Other file -->
                            <div v-else class="flex items-center justify-center gap-2 py-4">
                                <FileText :size="20" class="text-slate-500" />
                                <span class="max-w-[70%] truncate text-sm text-slate-700">
                                    {{ question.answer instanceof File ? question.answer.name : question.file.split('/').pop() }}
                                </span>
                            </div>
                        </div>

                        <!-- UPLOAD -->
                        <label v-else class="flex cursor-pointer flex-col items-center justify-center gap-1.5 rounded-lg border-2 border-dashed border-slate-300 px-4 py-6 text-center transition hover:border-emerald-400 hover:bg-emerald-50/40" >
                            <input
                                :key="`${question.question_id}-${fileInputVersion[question.question_id] || 0}`"
                                type="file"
                                accept=".jpg,.jpeg,.png,.pdf"
                                class="hidden"
                                @change="pickFile($event, question.question_id)"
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
                        <p v-if="errors[errKey(question)]" class="text-xs text-red-500">
                            {{ errors[errKey(question)][0] }}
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