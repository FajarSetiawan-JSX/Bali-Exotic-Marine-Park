<script setup>
import { X, Upload, FileText } from 'lucide-vue-next';
import { ref } from 'vue';
import axios from 'axios';
import { eror, succes } from '@/Helper/Toast';
import FullScreenLoading from '@/Components/FullScreenLoading.vue';
import { onMounted } from 'vue';
import LoadingPrimary from '@/Components/Layout/LoadingPrimary.vue';
import { Link, usePage } from "@inertiajs/vue3";

const user = usePage().props?.auth;
const emit = defineEmits(['close', 'success']);
const props = defineProps(['notification', 'positions']);
const loading = ref(false);
const fileInput = ref(null);
const fileName = ref('');
const previewUrl = ref('');
const isImage = ref(false);
const oldImage = ref('');
const imageChanged = ref(false);
const form = ref({
    notification: '',
    positions: [],
    img: null,
});
const err = ref({});

function pickFile(e) {
    const file = e.target.files?.[0];
    if (!file) return;
    form.value.img = file;
    imageChanged.value = true;
    fileName.value = file.name;
    isImage.value = file.type.startsWith('image/');
    previewUrl.value = isImage.value ? URL.createObjectURL(file) : '';
}
function removeFile() {
    form.value.img = null;
    imageChanged.value = true;
    fileName.value = '';
    previewUrl.value = '';
    oldImage.value = '';

    if (fileInput.value) {
        fileInput.value.value = '';
    }
}
async function edit() {
    try {
        err.value = {};
        loading.value = true;
        const data = new FormData();
        data.append('_method', 'PATCH');
        data.append('notification', form.value.notification);
        form.value.positions.forEach(position => {
            data.append('positions[]', position);
        });
        data.append('remove_img', imageChanged.value && !form.value.img ? 1 : 0);
        if (imageChanged.value && form.value.img) {
            data.append('img', form.value.img);
        }
        const response = await axios.post(route('specific.notification.update', props?.notification?.id), data);
        emit('success', response?.data?.data);
    } catch (error) {
        if (error?.response?.status == 422) {
            err.value = error?.response?.data?.errors;
        }
        eror(error?.response?.status, error?.response?.data?.message);
    } finally {
        loading.value = false;
    }
}
onMounted(()=>{
    form.value.notification = props?.notification?.notification;
    if(props?.notification?.target?.length > 0){
        props?.notification?.target.forEach(element => {
            form.value.positions.push(element.division_position_id)
        });
    }
    oldImage.value = props?.notification?.img ? `/storage/${props.notification.img}` : '';
})
</script>

<template>
    <div class="fixed inset-0 z-[9999] flex items-center justify-center bg-gradient-to-br from-indigo-950/95 via-violet-900/85 to-fuchsia-900/90 backdrop-blur-sm p-4">
        <div data-aos="zoom-in" class="w-full max-w-sm md:max-w-md rounded-2xl md:rounded-3xl bg-white shadow-2xl overflow-hidden">
            <div class="flex items-center justify-between border-b border-slate-200 px-5 md:px-6 py-4 md:py-5">
                <h2 class="text-base md:text-lg font-semibold text-slate-900">
                    Update Notification
                </h2>
                <button type="button" @click="emit('close')" class="rounded-lg p-1.5 text-slate-400 transition hover:bg-slate-100 hover:text-slate-600">
                    <X :size="18" />
                </button>
            </div>
            <form @submit.prevent="edit" class="flex flex-col">
                <div class="space-y-4 px-5 md:px-6 py-5 max-h-80 overflow-y-scroll">
                    <div>
                        <label for="notif" class="mb-1.5 block text-xs md:text-sm font-medium text-slate-700">
                            Notification
                        </label>
                        <textarea name="" id="notif" v-model="form.notification" placeholder="Today is a good day" class="w-full resize-none rounded-lg border border-slate-300 px-3 py-2 text-sm md:text-base text-slate-800 placeholder:text-slate-400 focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500"></textarea>
                        <p v-if="err?.notification" class="mt-1 text-xs text-red-500">{{ err.notification[0] }}</p>
                    </div>
                    <div v-if="user?.level != 3 || user?.position == 'Admin HRD'">
                        <label class="mb-1.5 block text-xs md:text-sm font-medium text-slate-700">
                            To
                        </label>
                        <div class="max-h-40 w-full grid grid-cols-1 gap-2 overflow-y-scroll p-2 border border-slate-300 rounded-lg">
                            <label :for="position?.id" v-for="position in props?.positions">
                                <input type="checkbox" name="" :id="position?.id" v-model="form.positions" :value="position?.id" class="border border-slate-300 rounded-lg">
                                {{ position?.name }}
                            </label>
                        </div>
                        <p v-if="err?.positions" class="mt-1 text-xs text-red-500">{{ err.positions[0] }}</p>
                    </div>
                    <div>
                        <label class="mb-1.5 block text-xs md:text-sm font-medium text-slate-700">
                            Photo
                        </label>
                        <div v-if="fileName" class="relative rounded-lg border border-slate-300 p-3">
                            <button type="button" @click="removeFile" class="absolute -right-2 -top-2 rounded-full bg-slate-700 p-1 text-white shadow hover:bg-slate-900">
                                <X :size="12" />
                            </button>
                            <img v-if="isImage" :src="previewUrl" class="mx-auto max-h-48 w-full rounded-lg object-contain"/>
                            <div v-else class="flex items-center justify-center gap-2 py-4">
                                <FileText :size="20" class="text-slate-500"/>
                                <span class="text-sm md:text-base text-slate-700 truncate max-w-[70%]">
                                    {{ fileName }}
                                </span>
                            </div>
                        </div>
                        <div v-else-if="oldImage" class="relative rounded-lg border border-slate-300 p-3">
                            <button type="button" @click="removeFile" class="absolute -right-2 -top-2 rounded-full bg-slate-700 p-1 text-white shadow hover:bg-slate-900">
                                <X :size="12" />
                            </button>
                            <img :src="oldImage" class="mx-auto max-h-48 w-full rounded-lg object-contain"/>
                            <label class="mt-3 flex cursor-pointer items-center justify-center gap-2 rounded-lg border border-dashed border-slate-300 px-3 py-2 text-xs text-slate-600 hover:border-emerald-400 hover:bg-emerald-50">
                                <Upload :size="14" />
                                Change image
                                <input ref="fileInput" type="file" accept=".jpg,.jpeg,.png,.pdf" class="hidden" @change="pickFile"/>
                            </label>
                        </div>

                        <label v-else class="flex flex-col items-center justify-center gap-1.5 rounded-lg border-2 border-dashed border-slate-300 px-4 py-6 text-center cursor-pointer transition hover:border-emerald-400 hover:bg-emerald-50/40">
                            <input ref="fileInput" type="file" accept=".jpg,.jpeg,.png,.pdf" class="hidden" @change="pickFile"/>
                            <div class="rounded-lg bg-emerald-500 p-2">
                                <Upload :size="16" class="text-white" />
                            </div>
                            <p class="text-xs md:text-sm text-slate-600">
                                <span class="font-medium text-emerald-600">Upload</span>
                                or drop photo here.
                            </p>
                            <p class="text-[10px] md:text-xs text-slate-400">
                                JPG, PNG, or PDF (Max. 2 MB)
                            </p>
                        </label>
                        <p v-if="err?.img" class="mt-1 text-xs text-red-500">
                            {{ err.img[0] }}
                        </p>
                    </div>
                </div>
                <footer class="flex flex-col gap-2 border-t border-slate-200 px-5 md:px-6 py-4">
                    <button type="submit" class="w-full rounded-lg bg-emerald-500 px-4 py-2.5 text-sm md:text-base font-semibold text-white shadow-md shadow-emerald-500/20 transition hover:bg-emerald-600">
                        Update
                    </button>
                </footer>
            </form>
        </div>
    </div>
    <FullScreenLoading v-if="loading">
        <LoadingPrimary />
    </FullScreenLoading>
</template>