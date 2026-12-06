<script setup>
import { Check } from 'lucide-vue-next';
import { eror, succes } from '@/Helper/Toast';
import axios from 'axios';
import { onMounted, ref } from 'vue';
import FullScreenLoading from '@/Components/FullScreenLoading.vue';
import LoadingPrimary from '../../LoadingPrimary.vue';

const props = defineProps(['id']);
const emit = defineEmits(['success']);
const loading = ref(false);
async function mark() {
    try{
        loading.value = true;
        const response = await axios.patch(route('specific.incident.report.acknowledged', props?.id));
        emit('success', props?.id);
    }catch(error){
        eror(error?.response?.status, error?.response?.data?.message);
    }finally{
        loading.value = false;
    }
}
</script>

<template>
    <form action="" @submit.prevent="mark">
        <button type="submit" class="w-full font-second rounded-xl text-white flex items-center justify-center gap-x-2 py-1 bg-emerald-500 hover:bg-emerald-600 active:scale-95 transition-all duration-300">
            <Check size="20" />
            Mark as knowledged
        </button>
    </form>
    <FullScreenLoading v-if="loading">
        <LoadingPrimary />
    </FullScreenLoading>
</template>