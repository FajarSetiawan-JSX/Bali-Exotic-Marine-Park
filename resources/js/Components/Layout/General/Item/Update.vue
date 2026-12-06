<script setup>
import { X, Upload, FileText, Plus } from 'lucide-vue-next';
import { ref } from 'vue';
import axios from 'axios';
import { eror, succes } from '@/Helper/Toast';
import { onMounted } from 'vue';
import FormLoading from '@/Components/FormLoading.vue';

const emit = defineEmits(['close', 'success']);
const props = defineProps(['item', 'divisions']);
const loading = ref(false);
const show = ref(false);
const fileInput = ref(null);
const fileName = ref('');
const previewUrl = ref('');
const isImage = ref(false);
const oldImg = ref('');
const form = ref({
    category: '',
    division: '',
    name: '',
    total: '',
    img: null,
});
const err = ref({});

function pickFile(e) {
    const file = e.target.files?.[0];
    if (!file) return;
    form.value.img = file;
    fileName.value = file.name;
    isImage.value = file.type.startsWith('image/');
    previewUrl.value = isImage.value ? URL.createObjectURL(file) : '';
}

function removeFile() {
    form.value.img = null;
    fileName.value = '';
    previewUrl.value = '';
    isImage.value = false;
    oldImg.value = '';
    if (fileInput.value) fileInput.value.value = '';
}

async function create() {
    try {
        err.value = {};
        loading.value = true;
        const data = new FormData();
        data.append('category', form?.value?.category);
        data.append('name', form?.value?.name);
        data.append('total', form?.value?.total);
        data.append('division', form?.value?.division);
        if (form.value.img) {
            data.append('img', form?.value?.img);
        }
        data.append('_method', 'PATCH');
        const response = await axios.post(route('specific.item.update', props?.item?.id), data);
        emit('success');
    } catch (error) {
        if (error?.response?.status == 422) {
            err.value = error?.response?.data?.errors;
        }
        eror(error?.response?.status, error?.response?.data?.message);
    } finally {
        loading.value = false;
    }
}
onMounted(async () => {
    form.value.category = props?.item?.category;
    form.value.division = props?.item?.division_id;
    form.value.name = props?.item?.name;
    form.value.total = props?.item?.total;
    oldImg.value = props?.item?.img ? `/storage/${props?.item?.img}` : '';
    if (oldImg.value) {
        const response = await fetch(oldImg.value);
        const blob = await response.blob();
        form.value.img = new File(
            [blob],
            props?.item?.img.split('/').pop(),
            { type: blob.type }
        );
        fileName.value = form.value.img.name;
    }
    setTimeout(() => {
        show.value = true;
    }, 500);
});
</script>

<template>
    <div class="fixed inset-0 z-[9999] flex items-center justify-center bg-gradient-to-br from-indigo-950/95 via-violet-900/85 to-fuchsia-900/90 backdrop-blur-sm p-4">
        <div data-aos="zoom-in" class="w-full max-w-sm md:max-w-md rounded-2xl md:rounded-3xl bg-white shadow-2xl overflow-hidden">
            <div class="flex items-center justify-between border-b border-slate-200 px-5 md:px-6 py-4 md:py-5">
                <h2 class="text-base md:text-lg font-semibold text-slate-900">
                    Update item
                </h2>
                <button type="button" @click="emit('close')" class="rounded-lg p-1.5 text-slate-400 transition hover:bg-slate-100 hover:text-slate-600">
                    <X :size="18" />
                </button>
            </div>
            <form @submit.prevent="create" class="flex flex-col">
                <div class="space-y-4 px-5 md:px-6 py-5 max-h-80 overflow-y-scroll">
                    <div>
                        <label for="category" class="mb-1.5 block text-xs md:text-sm font-medium text-slate-700">
                            Category
                        </label>
                        <select name="" id="category" v-model="form.category" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm md:text-base text-slate-800 placeholder:text-slate-400 focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500">
                            <option value="" selected disabled>Select Category</option>
                            <option value="Perlengkapan">Perlengkapan</option>
                            <option value="Persediaan">Persediaan</option>
                            <option value="Peralatan">Peralatan</option>
                        </select>
                        <p v-if="err?.category" class="mt-1 text-xs text-red-500">{{ err.category[0] }}</p>
                    </div>
                    <div>
                        <label for="division" class="mb-1.5 block text-xs md:text-sm font-medium text-slate-700">
                            Division
                        </label>
                        <select name="" id="division" v-model="form.division" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm md:text-base text-slate-800 placeholder:text-slate-400 focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500">
                            <option value="" selected disabled>Select Division</option>
                            <option v-for="value in props.divisions" :key="value.id" :value="value.id">
                                {{ value.name }}
                            </option>
                        </select>
                        <p v-if="err?.division" class="mt-1 text-xs text-red-500">{{ err.division[0] }}</p>
                    </div>
                    <div>
                        <label for="owner" class="mb-1.5 block text-xs md:text-sm font-medium text-slate-700">
                            Name
                        </label>
                        <input type="text" name="" id="owner" v-model="form.name" placeholder="Dolphine" class="w-full resize-none rounded-lg border border-slate-300 px-3 py-2 text-sm md:text-base text-slate-800 placeholder:text-slate-400 focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500">
                        <p v-if="err?.name" class="mt-1 text-xs text-red-500">{{ err.name[0] }}</p>
                    </div>
                    <div>
                        <label for="total" class="mb-1.5 block text-xs md:text-sm font-medium text-slate-700">
                            Total
                        </label>
                        <input type="number" name="" id="total" v-model="form.total" placeholder="1" class="w-full resize-none rounded-lg border border-slate-300 px-3 py-2 text-sm md:text-base text-slate-800 placeholder:text-slate-400 focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500">
                        <p v-if="err?.total" class="mt-1 text-xs text-red-500">{{ err.total[0] }}</p>
                    </div>
                    <div>
                        <label class="mb-1.5 block text-xs md:text-sm font-medium text-slate-700">
                            Photo
                        </label>
                        <div v-if="fileName || oldImg" class="relative rounded-lg border border-slate-300 p-3">
                            <button
                                type="button"
                                @click="removeFile"
                                class="absolute -right-2 -top-2 rounded-full bg-slate-700 p-1 text-white shadow hover:bg-slate-900"
                            >
                                <X :size="12" />
                            </button>

                            <img
                                v-if="previewUrl || oldImg"
                                :src="previewUrl || oldImg"
                                class="mx-auto max-h-48 w-full rounded-lg object-contain"
                            />

                            <div v-else class="flex items-center justify-center gap-2 py-4">
                                <FileText :size="20" class="text-slate-500" />
                                <span class="max-w-[70%] truncate text-sm text-slate-700">
                                    {{ fileName }}
                                </span>
                            </div>
                        </div>
                        <label v-else class="flex flex-col items-center justify-center gap-1.5 rounded-lg border-2 border-dashed border-slate-300 px-4 py-6 text-center cursor-pointer transition hover:border-emerald-400 hover:bg-emerald-50/40">
                            <input ref="fileInput" type="file" accept=".jpg,.jpeg,.png,.pdf" class="hidden" @change="pickFile" />
                            <div class="rounded-lg bg-emerald-500 p-2">
                                <Upload :size="16" class="text-white" />
                            </div>
                            <p class="text-xs md:text-sm text-slate-600">
                                <span class="font-medium text-emerald-600">Upload</span> or drop photo here.
                            </p>
                            <p class="text-[10px] md:text-xs text-slate-400">JPG, PNG, or PDF (Max. 2 MB)</p>
                        </label>
                        <input v-if="fileName" ref="fileInput" type="file" accept=".jpg,.jpeg,.png,.pdf" class="hidden" @change="pickFile" />

                        <p v-if="err?.img" class="mt-1 text-xs text-red-500">{{ err.img[0] }}</p>
                    </div>
                </div>
                <div class="flex-shrink-0 border-t border-slate-200 bg-white px-6 py-4">
                    <Transition name="zoom">
                        <button v-if="show" type="submit" :disabled="loading" class="mt-4 flex w-full items-center justify-center gap-2 rounded-lg bg-emerald-400 py-2 text-white transition hover:bg-emerald-500 disabled:cursor-not-allowed">
                            <template v-if="!loading">
                                <Plus size="20" />
                                <span>Update</span>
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