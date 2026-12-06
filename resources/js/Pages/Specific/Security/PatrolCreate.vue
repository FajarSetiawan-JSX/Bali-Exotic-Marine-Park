<script setup>
import { computed, onMounted, ref } from 'vue';
import { Head } from '@inertiajs/vue3';
import { LandPlot, ChevronDown, ShieldAlert, Building, ScanEye, FireExtinguisher, Cctv, FileBox, PackageCheck, ShieldQuestionMark, CheckCircle2, Send, Upload, FileText, X, ClipboardCheck } from 'lucide-vue-next';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import FullScreenLoading from '@/Components/FullScreenLoading.vue';
import LoadingPrimary from '@/Components/Layout/LoadingPrimary.vue';
import { usePatrolForm } from '@/Stores/PatrolForm';
import { onBeforeUnmount } from 'vue';
import { watch } from 'vue';
import axios from 'axios';
import { eror, succes } from '@/Helper/Toast';

const props = defineProps(['areas', 'basic']);
const areas = ref([]);
const form = usePatrolForm();
const loading = ref(false);
const previewUrls = ref({});
const fileInputVersion = ref({});
const errors = ref({});

const availableAreas = computed(() => {
    return areas.value?.filter(item => !item?.done);
});
const selectarea = computed(()=>{
    return areas.value?.find((item)=>{
        return item?.id === form.form.area
    })
})
const answered = computed(()=>{
    return form.form.sheet.filter(item => {
        return item?.answer
    }).length
})
function getAnswer(id) {
    return form.form.sheet.find(item =>
        item.question_id === id
    );
}
watch(selectarea, (area) => {
    if (area) {
        form.setQuestions(area.questions);
    }
});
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
    previewUrls.value[questionId] = file.type.startsWith('image/')
        ? URL.createObjectURL(file)
        : null;

    const index = form.form.sheet.findIndex(item => item?.question_id === questionId);
    delete errors.value[`sheet.${index}.answer`];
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
function restorePreviews() {
    form.form.sheet.forEach(item => {
        if (
            item.answer instanceof File &&
            item.answer.type.startsWith('image/')
        ) {
            previewUrls.value[item.question_id] =
                URL.createObjectURL(item.answer);
        }
    });
}

async function create() {
    try {
        errors.value = {}
        loading.value = true;
        const formData = new FormData();
        formData.append('basic', form.form.basic);
        formData.append('area', form.form.area);
        form.form.sheet.forEach((item, index) => {
            formData.append(`sheet[${index}][question_id]`, item.question_id);
            formData.append(`sheet[${index}][type]`, item.type);
            formData.append(`sheet[${index}][required]`, item.required ? 1 : 0);
            if (item.answer instanceof File) {
                formData.append(`sheet[${index}][answer]`, item.answer);
            } else {
                formData.append(`sheet[${index}][answer]`, item.answer ?? '');
            }
        });
        const response = await axios.post(route('specific.patrol.store'), formData);
        const data = areas?.value?.find(item => item?.id == response?.data?.area)
        if (data) data.done = true;
        form.reset();
        succes('Success', 'The new Patrol report has been created.')
    } catch (error) {
        console.log(error?.response?.data);
        if (error?.response?.status == 422) {
            errors.value = error?.response?.data?.errors;
        }
        eror(error?.response?.status, error?.response?.data?.message);
    }finally{
        loading.value = false;
    }
}
function getError(questionId, field = 'answer') {
    const index = form.form.sheet.findIndex(item => item.question_id === questionId);
    return errors.value?.[`sheet.${index}.${field}`]?.[0] ?? '';
}

onMounted(() => {
    form.form.basic = props?.basic?.id;
    areas.value = props?.areas ?? [];
    restorePreviews();
});
onBeforeUnmount(() => {
    Object.values(previewUrls.value).forEach(url => {
        if (url) URL.revokeObjectURL(url);
    });
});
</script>

<template>
    <Head title="New Daily Patrol" />

    <AuthenticatedLayout>
        <template #header>
            <h1 class="font-semibold">New Daily Patrol</h1>
        </template>

        <section>
            <div class="rounded-xl border border-gray-200 bg-white p-4 sm:p-6 mb-3">
                <div class="mb-4 flex items-center gap-2">
                    <LandPlot class="h-5 w-5 text-emerald-600" />
                    <h2 class="text-base font-semibold text-gray-800 sm:text-lg">
                        Available Area
                    </h2>
                </div>
                <label class="mb-2 block text-sm font-medium text-gray-600">
                    Area
                </label>
                <div class="relative">
                    <select v-model="form.form.area" class="w-full appearance-none rounded-lg border border-gray-300 bg-white px-4 py-2.5 pr-10 text-sm text-gray-800 focus:border-sky-400 focus:outline-none focus:ring-2 focus:ring-sky-400 sm:text-sm">
                        <option value="" disabled>Select Area</option>
                        <option v-for="area in availableAreas" :key="area.id" :value="area.id">
                            {{ area.name }}
                        </option>
                    </select>
                    <ChevronDown class="pointer-events-none absolute right-3 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-400"/>
                </div>
            </div>
        </section>
        <template v-if="selectarea">
            <section class="w-full space-y-4">
                <div class="overflow-hidden rounded-xl border border-gray-200 bg-white">
                    <div class="flex items-center gap-3 border-b border-gray-100 px-4 py-4 sm:px-5">
                        <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-sky-50">
                            <ClipboardCheck class="h-4 w-4 text-sky-600" />
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-gray-800 sm:text-base">
                                {{ selectarea?.name }}
                            </p>
                            <p class="text-xs text-gray-400">
                                {{ selectarea?.questions?.length  ?? 0 }} Questions
                            </p>
                        </div>
                    </div>

                    <div class="divide-y divide-gray-100">
                        <div v-for="(q, index) in selectarea?.questions" :key="q.id" class="px-4 py-4 sm:px-5" >
                            <p class="text-sm leading-relaxed text-gray-800 sm:text-base">
                                {{ index + 1 }}. {{ q?.question }} <span v-if="q?.required_answer" class="text-red-500">*</span>
                            </p>
                            <template v-if="q?.type == 'Checklist'">
                                <div class="flex gap-x-5 items-center justify-start">
                                    <label for="">
                                        <input type="radio" value="Normal" :name="`question-${q.id}`" v-model="getAnswer(q.id).answer" id="">
                                        Normal
                                    </label>
                                    <label for="">
                                        <input type="radio" value="Abnormal" :name="`question-${q.id}`" v-model="getAnswer(q.id).answer" id="">
                                        Abnormal
                                    </label>
                                </div>
                                <p v-if="getError(q.id)" class="mt-1 text-xs text-red-500">
                                    {{ getError(q.id) }}
                                </p>
                            </template>
                            
                            <template v-else-if="q?.type == 'Text'">
                                <div class="">
                                    <textarea v-model="getAnswer(q.id).answer" class="mt-1 block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm placeholder:text-slate-400 focus:border-sky-500 focus:outline-none focus:ring-1 focus:ring-sky-500"></textarea>
                                </div>
                                <p v-if="getError(q.id)" class="mt-1 text-xs text-red-500">
                                    {{ getError(q.id) }}
                                </p>
                            </template>

                            <template v-else>
                                <div class="mt-3">
                                    <div
                                        v-if="getAnswer(q.id)?.answer"
                                        class="relative rounded-lg border border-slate-300 p-3"
                                    >
                                        <button
                                            type="button"
                                            @click="removeFile(q.id)"
                                            class="absolute -right-2 -top-2 rounded-full bg-slate-700 p-1 text-white shadow hover:bg-slate-900"
                                        >
                                            <X :size="12" />
                                        </button>
                                        <img
                                            v-if="previewUrls[q.id]"
                                            :src="previewUrls[q.id]"
                                            class="mx-auto max-h-48 w-full rounded-lg object-contain"
                                        />
                                        <div
                                            v-else
                                            class="flex items-center justify-center gap-2 py-4"
                                        >
                                            <FileText :size="20" class="text-slate-500" />

                                            <span class="max-w-[70%] truncate text-sm text-slate-700">
                                                {{ getAnswer(q.id).answer.name }}
                                            </span>
                                        </div>
                                    </div>
                                    <label
                                        v-else
                                        class="flex cursor-pointer flex-col items-center justify-center gap-1.5 rounded-lg border-2 border-dashed border-slate-300 px-4 py-6 text-center transition hover:border-emerald-400 hover:bg-emerald-50/40"
                                    >
                                        <input
                                            :key="`${q.id}-${fileInputVersion[q.id] || 0}`"
                                            type="file"
                                            accept=".jpg,.jpeg,.png,.pdf"
                                            class="hidden"
                                            @change="pickFile($event, q.id)"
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
                                </div>
                                <p v-if="getError(q.id)" class="mt-1 text-xs text-red-500">
                                    {{ getError(q.id) }}
                                </p>
                            </template>
                        </div>
                    </div>
                </div>

                <div class="rounded-xl border border-gray-200 bg-white p-4 sm:p-5">
                    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                        <div class="flex items-center gap-3">
                            <div class="flex h-11 w-11 items-center justify-center rounded-full border-4 border-sky-100 text-xs font-semibold text-sky-600">
                                {{ answered }}/{{ selectarea?.questions?.length }}
                            </div>

                            <div>
                                <p class="text-sm font-semibold text-gray-800">
                                    Status Checklist
                                </p>

                                <p v-if="answered == selectarea?.questions?.length" class="flex items-center gap-1 text-xs text-gray-400">
                                    <CheckCircle2 class="h-3.5 w-3.5 text-emerald-500" />
                                    All questions have been answered.
                                </p>
                            </div>
                        </div>

                        <button type="button" @click="create" class="inline-flex items-center justify-center gap-1.5 rounded-lg bg-teal-600 px-4 py-2.5 text-sm font-medium text-white hover:bg-teal-700">
                            <Send class="h-4 w-4" />
                            Submit
                        </button>
                    </div>
                </div>
            </section>
        </template>
        <template v-else>
            <h1 class="text-center font-second text-slate-500 my-3">Select area first</h1>
        </template>
        <FullScreenLoading v-if="loading">
            <LoadingPrimary />
        </FullScreenLoading>
    </AuthenticatedLayout>
</template>