<script setup>
import { X, Upload, FileText } from 'lucide-vue-next';
import { ref } from 'vue';
import axios from 'axios';
import { eror, succes } from '@/Helper/Toast';
import FullScreenLoading from '@/Components/FullScreenLoading.vue';
import { onMounted } from 'vue';
import LoadingPrimary from '@/Components/Layout/LoadingPrimary.vue';

const emit = defineEmits(['close', 'success']);
const props = defineProps(['order']);
const loading = ref(false);
const form = ref({
    id: props?.order?.id,
    confirm: false,
    note: ''
});
async function create() {
    try {
        loading.value = true;
        const response = await axios.post(route('specific.purchase.order.approve'), form.value);
        emit('success', response?.data?.data);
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
                    Reject Purchase Order
                </h2>
                <button type="button" @click="emit('close')" class="rounded-lg p-1.5 text-slate-400 transition hover:bg-slate-100 hover:text-slate-600">
                    <X :size="18" />
                </button>
            </div>
            <form @submit.prevent="create" class="flex flex-col">
                <div class="space-y-4 px-5 md:px-6 py-5 max-h-80">
                    <p class="text-slate-700 text-sm text-center">Are you sure you want to reject the <span class="text-slate-900">{{ props?.order?.item }}</span> purchase order? The inventory admin may not be able to generate logistics reports.</p>
                    <div class="flex flex-col gap-2">
                        <label for="note" class="text-sm font-medium text-slate-700">Note</label>
                        <textarea id="note" v-model="form.note" class="mt-1 block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm placeholder:text-slate-400 focus:border-sky-500 focus:outline-none focus:ring-1 focus:ring-sky-500" placeholder="Enter note..."></textarea>
                    </div>
                </div>
                <footer class="flex flex-col gap-2 border-t border-slate-200 px-5 md:px-6 py-4">
                    <button type="submit" class="w-full rounded-lg bg-red-500 px-4 py-2.5 text-sm md:text-base font-semibold text-white shadow-md shadow-emerald-500/20 transition hover:bg-red-600">
                        Reject
                    </button>
                </footer>
            </form>
        </div>
    </div>
    <FullScreenLoading v-if="loading">
        <LoadingPrimary />
    </FullScreenLoading>
</template>