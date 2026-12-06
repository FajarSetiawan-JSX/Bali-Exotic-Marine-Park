<script setup>
import { X, Upload, FileText } from 'lucide-vue-next';
import { ref } from 'vue';
import axios from 'axios';
import { eror, succes } from '@/Helper/Toast';
import FullScreenLoading from '@/Components/FullScreenLoading.vue';
import { onMounted } from 'vue';
import LoadingPrimary from '@/Components/Layout/LoadingPrimary.vue';

const emit = defineEmits(['close', 'success']);
const props = defineProps(['order', 'facilities']);
const form = ref({
    confirm: true,
    facility: ''
});
const loading = ref(false);
async function create() {
    try {
        loading.value = true;
        const response = await axios.patch(route('specific.work.order.confirm', props?.order), form.value);
        let date = response?.data?.date;
        let facility = response?.data?.facility;
        emit('success', date, facility);
    } catch (error) {
        eror(error?.response?.status, error?.response?.data?.message);
    } finally {
        loading.value = false;
    }
}
onMounted(()=>{
})
</script>

<template>
    <div class="fixed inset-0 z-[9999] flex items-center justify-center bg-gradient-to-br from-indigo-950/95 via-violet-900/85 to-fuchsia-900/90 backdrop-blur-sm p-4">
        <div data-aos="zoom-in" class="w-full max-w-sm md:max-w-md rounded-2xl md:rounded-3xl bg-white shadow-2xl overflow-hidden">
            <div class="flex items-center justify-between border-b border-slate-200 px-5 md:px-6 py-4 md:py-5">
                <h2 class="text-base md:text-lg font-semibold text-slate-900">
                    Confirm Work Order
                </h2>
                <button type="button" @click="emit('close')" class="rounded-lg p-1.5 text-slate-400 transition hover:bg-slate-100 hover:text-slate-600">
                    <X :size="18" />
                </button>
            </div>
            <form @submit.prevent="create" class="flex flex-col">
                <div class="space-y-4 px-5 md:px-6 py-5 max-h-60 overflow-y-auto scroll-area">
                    <h1 class="font-second mb-2">Assign to</h1>
                    <label :for="facility.id" v-for="facility in props.facilities" :key="facility.id" class="p-3 rounded-lg bg-slate-100 border-1 border-slate-200 flex justify-between items-center font-second my-1">
                        <div class="flex items-center justify-start gap-x-2">
                            <div class="relative">
                                <img :src="facility?.profile ? `storage/${facility.profile}` : `https://ui-avatars.com/api/?background=2DD4BF&color=ffff&name=${facility?.name}`" alt="" class="w-10 h-10 rounded-full">
                                <div class="w-2 h-2 bg-emerald-500 rounded-full animate-pulse duration-500 absolute bottom-0 right-0" />
                            </div>
                            <div>
                                <h1 class="text-sm">{{ facility?.name }}</h1>
                                <h2 class="text-xs">{{ facility?.position }}</h2>
                            </div>
                        </div>
                        <input type="radio" name="" :id="facility.id" v-model="form.facility" :value="facility.id">
                    </label>
                </div>
                <footer class="flex flex-col gap-2 border-t border-slate-200 px-5 md:px-6 py-4">
                    <button type="submit" class="w-full rounded-lg bg-emerald-500 px-4 py-2.5 text-sm md:text-base font-semibold text-white shadow-md shadow-emerald-500/20 transition hover:bg-emerald-600">
                        Confirm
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

.scroll-area {
    scrollbar-width: thin;
    scrollbar-color: #cbd5e1 transparent;
}
.scroll-area::-webkit-scrollbar {
    width: 0.25rem;
}
.scroll-area::-webkit-scrollbar-track {
    background: transparent;
}
.scroll-area::-webkit-scrollbar-thumb {
    background: #cbd5e1;
    border-radius: 9999rem;
}
.scroll-area::-webkit-scrollbar-button {
    display: none;
}
</style>