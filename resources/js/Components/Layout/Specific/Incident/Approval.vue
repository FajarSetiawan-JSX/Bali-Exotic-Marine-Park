<script setup>
import { Check, X } from 'lucide-vue-next';
import { eror, succes } from '@/Helper/Toast';
import axios from 'axios';
import { onMounted, ref } from 'vue';
import FullScreenLoading from '@/Components/FullScreenLoading.vue';
import LoadingPrimary from '../../LoadingPrimary.vue';

const props = defineProps(['id']);
const emit = defineEmits(['success']);
const loading = ref(false);
async function aprove(value) {
    try{
        loading.value = true;
        const response = await axios.post(route('specific.incident.report.approve', props?.id), { aproval: value });
        emit('success', props?.id);
    }catch(error){
        eror(error?.response?.status, error?.response?.data?.message);
    }finally{
        loading.value = false;
    }
}
</script>

<template>
    <button type="submit" @click="aprove(true)" class="w-full font-second rounded-xl text-white flex items-center justify-center gap-x-2 py-1 bg-emerald-500 hover:bg-emerald-600 active:scale-95 transition-all duration-300">
        <Check size="20" />
        Approve
    </button>
    <button type="submit" @click="aprove(false)" class="w-full font-second rounded-xl text-white flex items-center justify-center gap-x-2 py-1 bg-red-500 hover:bg-red-600 active:scale-95 transition-all duration-300">
        <X size="20" />
        Reject
    </button>
    <FullScreenLoading v-if="loading">
        <LoadingPrimary />
    </FullScreenLoading>
</template>