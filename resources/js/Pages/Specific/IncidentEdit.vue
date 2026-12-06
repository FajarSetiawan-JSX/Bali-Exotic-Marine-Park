
<script setup>
import { computed, onMounted, onBeforeUnmount, ref, watch } from 'vue';
import { Head, usePage } from '@inertiajs/vue3';
import { ShieldAlert, TextAlignStart, Check, GripVertical, Upload, FileText, X } from 'lucide-vue-next';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import FullScreenLoading from '@/Components/FullScreenLoading.vue';
import LoadingPrimary from '@/Components/Layout/LoadingPrimary.vue';
import { eror, succes } from '@/Helper/Toast';
import axios from 'axios';

const user = usePage().props?.auth;
const props = defineProps(['result', 'sheet']);

const form = ref({
    sheet: []
});

const progress = ref(0);
const loading = ref(false);
const previewUrls = ref({});
const fileInputVersion = ref({});
const errors = ref({});

const answered = computed(() => {
    return form.value?.sheet.filter(item => item?.answer || item?.file).length;
});

const requiredquestions = computed(() => {
    return form.value.sheet.filter(item => item?.required).length;
});

watch(answered, (nilai) => {
    const total = form.value?.sheet.length;
    progress.value = total ? Math.round((nilai / total) * 100) : 0;
}, { immediate: true });

function getAnswer(id) {
    return form.value?.sheet.find(item =>
        Number(item?.question_id) === Number(id)
    );
}

function pickFile(e, questionId) {
    const file = e.target.files?.[0];
    if (!file) return;
    const answer = getAnswer(questionId);
    if (!answer) return;
    if (previewUrls.value[questionId]) {
        URL.revokeObjectURL(previewUrls.value[questionId]);
    }
    answer.answer = null;
    answer.file = file;
    answer.remove_file = false;
    previewUrls.value[questionId] = file.type.startsWith('image/')
        ? URL.createObjectURL(file)
        : null;
    const index = form.value.sheet.findIndex(
        item => Number(item.question_id) === Number(questionId)
    );
    delete errors.value[`sheet.${index}.answer`];
}

function removeFile(questionId) {
    const answer = getAnswer(questionId);
    if (!answer) return;
    if (previewUrls.value[questionId]) {
        URL.revokeObjectURL(previewUrls.value[questionId]);
    }
    answer.file = null;
    answer.remove_file = true;
    previewUrls.value[questionId] = null;
    fileInputVersion.value[questionId] =
        (fileInputVersion.value[questionId] || 0) + 1;
}

function restorePreviews() {
    form.value.sheet.forEach(item => {
        if (item.file instanceof File && item.file.type.startsWith('image/')) {
            previewUrls.value[item.question_id] = URL.createObjectURL(item.file);
        }
    });
}

async function update() {
    try {
        loading.value = true;
        const formData = new FormData();
        formData.append('sheet_id', props.sheet);
        form.value.sheet.forEach((item, index) => {
            formData.append(`sheet[${index}][answer_id]`, item.id);
            formData.append(`sheet[${index}][question_id]`, item.question_id);
            formData.append(`sheet[${index}][type]`, item.type);
            formData.append(`sheet[${index}][required]`, item.required ? 1 : 0);
            if (item.type === 'Upload') {
                if (item.file instanceof File) {
                    formData.append(`sheet[${index}][answer]`, item.file);
                }
                formData.append( `sheet[${index}][remove_file]`, item.remove_file ? 1 : 0 );
            } else {
                formData.append( `sheet[${index}][answer]`, item.answer ?? '' );
            }
        });
        formData.append('_method', 'PATCH');
        await axios.post(route('specific.incident.report.update', props?.sheet), formData);
        succes('Success', 'The Incident report has been updated.');
    } catch (error) {
        if (error?.response?.status === 422) {
            errors.value = error.response.data.errors;
        }
        eror(error?.response?.status, error?.response?.data?.message);
    } finally {
        loading.value = false;
    }
}

onMounted(() => {
    form.value.sheet = props?.result?.map(item => ({
        id: item?.id,
        question_id: item?.question_id,
        question: item?.question,
        type: item?.type,
        required: Boolean(item?.required),
        answer: item?.answer ?? '',
        file: item?.file ?? null,
        file_url: item?.file_url,
        remove_file: false
    }));
    restorePreviews();
});

onBeforeUnmount(() => {
    Object.values(previewUrls.value).forEach(url => {
        if (url) URL.revokeObjectURL(url);
    });
});
</script>

<template>
    <Head title="Edit Incident Report" />

    <AuthenticatedLayout>
        <template #header>
            <h1 class="font-semibold">Edit Incident Report</h1>
        </template>

        <section data-aos="fade-up" class="overflow-hidden rounded-2xl bg-gradient-to-br from-slate-900 via-cyan-800 to-teal-600 text-white shadow-lg">
            <div class="flex items-stretch justify-between gap-4 p-6 sm:p-8">
                <div data-aos="fade-right" data-aos-delay="150" class="grid gap-2">
                    <p class="flex items-center gap-2 text-sm font-semibold uppercase text-white/70"><ShieldAlert class="size-4" /> {{ user?.division }}</p>
                    <h1 class="text-lg font-bold sm:text-xl">Incident Report</h1>
                    <p class="text-sm text-white/70">An incident report form (official record) to be used when you encounter an issue. The questions presented are based on your division.</p>
                </div>
                <div data-aos="fade-left" data-aos-delay="250" class="grid content-center justify-items-center border-l border-white/20 pl-4 sm:pl-8">
                    <span class="text-xl font-light">{{ props?.result?.length }}</span>
                    <span class="text-xs text-white/70 sm:text-sm">Questions</span>
                </div>
            </div>
            <div data-aos="fade-up" data-aos-delay="350" class="flex items-center justify-between gap-4 border-t border-white/20 px-6 py-3 text-xs text-white/80 sm:px-8 sm:text-sm">
                <span class="font-medium">{{ requiredquestions }} required questions</span>
                <div class="flex items-center gap-3">
                    <span>{{ answered }}/{{ props?.result?.length }} completed</span>
                    <div class="h-1 w-24 rounded-full bg-white/20 sm:w-40"><div class="h-full rounded-full bg-white transition-all duration-300" :style="{width: `${progress}%`}" /></div>
                </div>
            </div>
        </section>

        <form action="" @submit.prevent="update" class="my-5 space-y-3">
            <div v-for="(question, index) in form?.sheet" :key="index" class="grid gap-4 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-6 font-second">
                <div class="flex flex-wrap items-center gap-3">
                    <GripVertical class="size-4 cursor-grab text-slate-400" />
                    <span class="grid size-6 place-items-center rounded-md bg-slate-900 text-xs font-bold text-white">{{ index + 1 }}</span>
                    <template v-if="question.type == 'Text'">
                        <span class="flex items-center gap-1 rounded-lg bg-slate-50 px-2 py-1 text-xs font-semibold text-slate-600 ring-1 ring-slate-200">
                            <TextAlignStart class="size-4" />Text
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
                    </template>
                    <span v-if="question.required_answer" class="ml-auto flex items-center gap-2 text-xs font-semibold text-slate-600">
                        <span class="grid size-4 place-items-center rounded bg-red-500 text-white"><Check class="size-3" /></span>Required
                    </span>
                </div>
                <div class="grid gap-2">
                    <label class="text-xs font-bold uppercase tracking-wider text-slate-500">Question</label>
                    <span class="w-full rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-medium text-slate-800">{{ question?.question }}</span>
                </div>
                <template v-if="question.type == 'Text'">
                    <div>
                        <textarea id="owner" v-model="question.answer" placeholder="Something" class="w-full resize-none rounded-lg border border-slate-300 px-3 py-2 text-sm md:text-base text-slate-800 placeholder:text-slate-400 focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500"></textarea>
                        <p v-if="errors[`sheet.${index}.answer`]" class="mt-1 text-xs text-red-500">{{ errors[`sheet.${index}.answer`][0] }}</p>
                    </div>
                </template>
                <template v-else-if="question.type == 'Checklist'">
                    <div class="flex gap-x-5 items-center justify-start">
                        <label for="">
                            <input type="radio" value="Normal" :name="`question-${question.id}`" v-model="question.answer" id="">
                            Normal
                        </label>
                        <label for="">
                            <input type="radio" value="Abnormal" :name="`question-${question.id}`" v-model="question.answer" id="">
                            Abnormal
                        </label>
                    </div>
                    <p v-if="errors[`sheet.${index}.answer`]" class="text-xs text-red-500">
                        {{ errors[`sheet.${index}.answer`][0] }}
                    </p>
                </template>
                <template v-else>
                    <div class="mt-3">
                        <!-- PREVIEW -->
                        <div v-if="getAnswer(question.id)?.answer" class="relative rounded-lg border border-slate-300 p-3">
                            <button type="button" @click="removeFile(question.id)" class="absolute -right-2 -top-2 rounded-full bg-slate-700 p-1 text-white shadow hover:bg-slate-900">
                                <X :size="12" />
                            </button>

                            <!-- Image -->
                            <img
                                v-if="previewUrls[question.id]"
                                :src="previewUrls[question.id]"
                                class="mx-auto max-h-48 w-full rounded-lg object-contain"
                            />

                            <!-- PDF / Other file -->
                            <div
                                v-else
                                class="flex items-center justify-center gap-2 py-4"
                            >
                                <FileText :size="20" class="text-slate-500" />

                                <span class="max-w-[70%] truncate text-sm text-slate-700">
                                    {{ getAnswer(question.id).answer.name }}
                                </span>
                            </div>
                        </div>

                        <!-- UPLOAD -->
                        <template v-else>
                            <div class="mt-3">
                                <div v-if="question.file" class="relative rounded-lg border border-slate-300 p-3">
                                    <button
                                        type="button"
                                        @click="removeFile(question.question_id)"
                                        class="absolute -right-2 -top-2 rounded-full bg-slate-700 p-1 text-white shadow"
                                    >
                                        <X :size="12" />
                                    </button>

                                    <img
                                        v-if="previewUrls[question.question_id] || question.file_url?.match(/\.(jpg|jpeg|png|webp)(\?.*)?$/i)"
                                        :src="previewUrls[question.question_id] || question.file_url"
                                        class="mx-auto max-h-48 w-full rounded-lg object-contain"
                                    />

                                    <div v-else class="flex items-center justify-center gap-2 py-4">
                                        <FileText :size="20" class="text-slate-500" />
                                        <span class="max-w-[70%] truncate text-sm text-slate-700">
                                            {{ question.file instanceof File ? question.file.name : question.file.split('/').pop() }}
                                        </span>
                                    </div>
                                </div>

                                <label
                                    v-else
                                    class="flex cursor-pointer flex-col items-center justify-center gap-1.5 rounded-lg border-2 border-dashed border-slate-300 px-4 py-6 text-center transition hover:border-emerald-400 hover:bg-emerald-50/40"
                                >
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

                                <p v-if="errors[`sheet.${index}.answer`]" class="text-xs text-red-500">
                                    {{ errors[`sheet.${index}.answer`][0] }}
                                </p>
                            </div>
                        </template>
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