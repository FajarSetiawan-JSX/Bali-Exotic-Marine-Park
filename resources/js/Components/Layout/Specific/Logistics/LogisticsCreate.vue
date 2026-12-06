<script setup>
import FormLoading from '@/Components/FormLoading.vue';
import { X, Plus, FileText, Upload } from 'lucide-vue-next';
import { onMounted, ref } from 'vue';
import axios from 'axios';
import { eror } from '@/Helper/Toast';
import FullScreenLoading from '@/Components/FullScreenLoading.vue';
import LoadingPrimary from '../../LoadingPrimary.vue';

const emit = defineEmits(['close', 'success']);
const props = defineProps(['basic', 'order']);
const show = ref(false);
const loading = ref(false);
const fileInput = ref(null);
const fileName = ref('');
const previewUrl = ref('');
const isImage = ref(false);
const form = ref({
    basic: props?.basic?.id,
    supplier: '',
    item: '',
    pcs: '',
    price: '',
    remark: '',
    img: null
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
    if (fileInput.value) fileInput.value.value = '';
}
async function create() {
    try{
        err.value = {};
        loading.value = true;
        const data = new FormData();
        data.append('basic', form.value.basic);
        data.append('supplier', form.value.supplier);
        data.append('item', form.value.item);
        data.append('pcs', form.value.pcs);
        data.append('price', form.value.price);
        data.append('remark', form.value.remark);
        if (form.value.img) {
            data.append('img', form.value.img);
        }
        data.append('_method', 'PATCH');
        const response = await axios.post(route('specific.order.arrived', props?.order?.id), data);
        emit('success', response?.data?.data);
    }catch(error){
        if(error?.response?.status == 422){
            err.value = error?.response?.data?.errors;
        }
        eror(error?.response?.status, error?.response?.data?.message);
    }finally{
        loading.value = false;
    }
}
onMounted(()=>{
    setTimeout(()=>{
        show.value = true;
    },500)
})
</script>

<template>
    <div class="fixed inset-0 z-[9999] flex items-center justify-center bg-gradient-to-br from-indigo-950/95 via-violet-900/85 to-fuchsia-900/90 backdrop-blur-sm p-4">
        <div data-aos="zoom-in" class="flex max-h-max w-full max-w-lg flex-col overflow-hidden rounded-3xl bg-white shadow-2xl">
            <div class="border-b border-slate-200 px-6 py-5 flex-shrink-0">
                <div class="flex items-start justify-between">
                    <div>
                        <h2 class="text-xl font-bold text-slate-900">
                            Create Receiving good
                        </h2>
                        <p class="text-sm text-slate-500">add the <span class="text-slate-800">{{ props?.order?.item }}</span> purchase order for logistics purposes</p>
                    </div>
                    <button type="button" @click="emit('close')" class="rounded-lg p-2 transition hover:bg-slate-100">
                        <X size="20" />
                    </button>
                </div>
            </div>

            <form @submit.prevent="create" class="flex flex-1 flex-col overflow-hidden font-second">
                <div class="flex-1 overflow-y-auto max-h-80 p-6 space-y-2 overflow-y-scroll">
                    <div class="col-span-2 grid grid-cols-1 md:grid-cols-2 gap-2">
                        <div>
                            <label for="supplier" class="block text-sm font-medium text-slate-700">Supplier</label>
                            <input v-model="form.supplier" type="text" name="supplier" id="supplier" placeholder="Supplier name" class="mt-1 block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm placeholder:text-slate-400 focus:border-sky-500 focus:outline-none focus:ring-1 focus:ring-sky-500">
                            <p v-if="err.supplier" class="mt-2 text-red-500 text-xs">{{ err.supplier[0] }}</p>
                        </div>
                        <div>
                            <label for="item" class="block text-sm font-medium text-slate-700">Item</label>
                            <input v-model="form.item" type="text" name="item" id="item" placeholder="Item name" class="mt-1 block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm placeholder:text-slate-400 focus:border-sky-500 focus:outline-none focus:ring-1 focus:ring-sky-500">
                            <p v-if="err.item" class="mt-2 text-red-500 text-xs">{{ err.item[0] }}</p>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-2">
                        <div>
                            <label for="psc" class="block text-sm font-medium text-slate-700">PCS</label>
                            <input v-model="form.pcs" type="number" id="psc" placeholder="1 pcs" class="mt-1 block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm placeholder:text-slate-400 focus:border-sky-500 focus:outline-none focus:ring-1 focus:ring-sky-500">
                            <p v-if="err.pcs" class="mt-2 text-red-500 text-xs">{{ err.pcs[0] }}</p>
                        </div>
                        <div>
                            <label for="price" class="block text-sm font-medium text-slate-700">Price</label>
                            <input v-model="form.price" type="number" id="price" placeholder="98000" class="mt-1 block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm placeholder:text-slate-400 focus:border-sky-500 focus:outline-none focus:ring-1 focus:ring-sky-500">
                            <p v-if="err.price" class="mt-2 text-red-500 text-xs">{{ err.price[0] }}</p>
                        </div>
                    </div>
                    <div class="col-span-2">
                        <label for="remark" class="block text-sm font-medium text-slate-700">Remark</label>
                        <textarea v-model="form.remark" name="remark" id="remark" placeholder="Remark" class="mt-1 block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm placeholder:text-slate-400 focus:border-sky-500 focus:outline-none focus:ring-1 focus:ring-sky-500"></textarea>
                        <p v-if="err.remark" class="mt-2 text-red-500 text-xs">{{ err.remark[0] }}</p>
                    </div>
                    <div>
                        <label class="mb-1.5 block text-xs md:text-sm font-medium text-slate-700">
                            Photo
                        </label>
                        <div v-if="fileName" class="relative rounded-lg border border-slate-300 p-3">
                            <button type="button" @click="removeFile" class="absolute -right-2 -top-2 rounded-full bg-slate-700 p-1 text-white shadow hover:bg-slate-900">
                                <X :size="12" />
                            </button>

                            <img v-if="isImage" :src="previewUrl" class="mx-auto max-h-48 w-full rounded-lg object-contain" />
                            <div v-else class="flex items-center gap-2 py-4 justify-center">
                                <FileText :size="20" class="text-slate-500" />
                                <span class="text-sm md:text-base text-slate-700 truncate max-w-[70%]">{{ fileName }}</span>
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
                <footer class="flex flex-col gap-2 border-t border-slate-200 px-5 md:px-6 py-4">
                    <button type="submit" class="w-full rounded-lg bg-emerald-500 px-4 py-2.5 text-sm md:text-base font-semibold text-white shadow-md shadow-emerald-500/20 transition hover:bg-emerald-600">
                        Submit
                    </button>
                </footer>
            </form>
        </div>
    </div>
    <FullScreenLoading v-if="loading">
        <LoadingPrimary />
    </FullScreenLoading>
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