<script setup>
import FormLoading from '@/Components/FormLoading.vue';
import { X, Upload, FileText } from 'lucide-vue-next';
import { onMounted, ref } from 'vue';
import axios from 'axios';
import { eror } from '@/Helper/Toast';

const emit = defineEmits(['close', 'success']);
const props = defineProps(['months']);
const show = ref(false);
const loading = ref(false);
const fileInput = ref(null);
const fileName = ref('');
const form = ref({
    month: '',
    file: null,
});
const err = ref({});

async function upload() {
    err.value = {};
    if (!form.value.month) {
        err.value.month = ['Please select a month.'];
    }
    if (!form.value.file) {
        err.value.file = ['Please select an Excel file.'];
    }
    if (Object.keys(err.value).length) return;

    try {
        loading.value = true;
        const data = new FormData();
        data.append('month', form.value.month);
        data.append('file', form.value.file);
        const response = await axios.post(route('specific.request.upload.presence'), data);
        let jobs = JSON.parse(localStorage.getItem('upload') || '[]');
        jobs.push(response?.data?.id);
        localStorage.setItem('upload', JSON.stringify(jobs));
        emit('success', form.value?.month);
    } catch (error) {
        if (error?.response?.status === 422) {
            err.value = error.response.data.errors ?? {};
        }
        eror(error?.response?.status, error?.response?.data?.message);
    } finally {
        loading.value = false;
    }
}

function pickFile(e) {
    const file = e.target.files?.[0];
    if (!file) return;
    form.value.file = file;
    fileName.value = file.name;
    delete err.value.file;
}

function removeFile() {
    form.value.file = null;
    fileName.value = '';
    delete err.value.file;
    if (fileInput.value) fileInput.value.value = '';
}

function clearMonthError() {
    delete err.value.month;
}

onMounted(() => {
    setTimeout(() => {
        show.value = true;
    }, 500);
});
</script>

<template>
    <div class="fixed inset-0 z-[9999] flex items-center justify-center bg-gradient-to-br from-indigo-950/95 via-violet-900/85 to-fuchsia-900/90 backdrop-blur-sm p-4">
        <div data-aos="zoom-in" class="flex max-h-max w-full max-w-lg flex-col overflow-hidden rounded-3xl bg-white shadow-2xl">
            <div class="border-b border-slate-200 px-6 py-5 flex-shrink-0">
                <div class="flex items-start justify-between">
                    <div>
                        <h2 class="text-lg font-semibold text-slate-900">Upload Presence Excel</h2>
                        <p class="mt-1 text-sm text-slate-500">
                            Select the month and upload the completed presence template.
                        </p>
                    </div>

                    <button type="button" :disabled="loading" @click="emit('close')" :class="loading ? 'opacity-50 cursor-not-allowed' : 'opacity-100 cursor-pointer'" class="rounded-lg p-2 transition hover:bg-slate-100">
                        <X size="20" />
                    </button>
                </div>
            </div>

            <form @submit.prevent="upload" class="flex flex-1 flex-col overflow-hidden font-second">
                <div class="flex-1 overflow-y-auto max-h-max p-6 space-y-3">
                    <div>
                        <label for="month" class="mb-1.5 block text-sm font-medium text-slate-700">Select Month</label>
                        <select id="month" v-model="form.month" @change="clearMonthError" class="w-full rounded-lg border-2 border-slate-400 focus:border-sky-500">
                            <option value="">Select a month</option>
                            <option v-for="month in props.months" :key="month.id" :value="month.id">{{ month.month }}</option>
                        </select>
                        <p v-if="err?.month" class="mt-1.5 text-xs text-red-500">{{ err?.month[0] }}</p>
                    </div>
                    <div>
                        <label for="presence-file" class="mb-1.5 block text-sm font-medium text-slate-700">
                            Excel File
                        </label>
                        <div v-if="fileName" class="relative rounded-lg border border-slate-300 p-3">
                            <button type="button" @click="removeFile" class="absolute -right-2 -top-2 rounded-full bg-slate-700 p-1 text-white shadow hover:bg-slate-900">
                                <X :size="12" />
                            </button>
                            <div class="flex items-center justify-center gap-2 py-4">
                                <FileText :size="20" class="text-slate-500" />
                                <span class="text-sm md:text-base text-slate-700 truncate max-w-[70%]">{{ fileName }}</span>
                            </div>
                        </div>
                        <label v-else class="flex flex-col items-center justify-center gap-1.5 rounded-lg border-2 border-dashed border-slate-300 px-4 py-6 text-center cursor-pointer transition hover:border-emerald-400 hover:bg-emerald-50/40">
                            <input id="presence-file" ref="fileInput" type="file" accept=".xlsx,.xls" class="hidden" @change="pickFile" />
                            <div class="rounded-lg bg-emerald-500 p-2">
                                <Upload :size="16" class="text-white" />
                            </div>
                            <p class="text-xs md:text-sm text-slate-600">
                                <span class="font-medium text-emerald-600">Choose Excel file</span>
                            </p>
                            <p class="text-[10px] md:text-xs text-slate-400">XLSX or XLS (Max. 10 MB)</p>
                        </label>
                        <input v-if="fileName" id="presence-file" ref="fileInput" type="file" accept=".xlsx,.xls" class="hidden" @change="pickFile" />
                        <p v-if="err?.file" class="mt-1 text-xs text-red-500">{{ err.file[0] }}</p>
                    </div>
                </div>
                <div class="flex-shrink-0 border-t border-slate-200 bg-white px-6 py-4">
                    <Transition name="zoom">
                        <button v-if="show" type="submit" :disabled="loading" class="mt-4 flex w-full items-center justify-center gap-2 rounded-lg bg-emerald-400 py-2 text-white transition hover:bg-emerald-500 disabled:cursor-not-allowed">
                            <template v-if="!loading">
                                <Upload size="20" />
                                <span>Upload</span>
                            </template>

                            <template v-else>
                                <FormLoading color="bg-white my-3" />
                            </template>
                        </button>
                    </Transition>
                </div>
            </form>

        </div>
    </div>
</template>

<style scoped>
.zoom-enter-active,
.zoom-leave-active {
    transition: opacity 0.5s ease, transform .35s ease;
}

.zoom-enter-from,
.zoom-leave-to {
    opacity: 0;
    transform: scale(.8);
}

.zoom-enter-to,
.zoom-leave-from {
    opacity: 1;
    transform: scale(1);
}
</style>