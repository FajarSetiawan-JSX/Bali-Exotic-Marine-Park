<script setup>
import FormLoading from '@/Components/FormLoading.vue';
import { X, Plus } from 'lucide-vue-next';
import { onMounted, ref } from 'vue';
import axios from 'axios';
import { eror } from '@/Helper/Toast';
import FullScreenLoading from '@/Components/FullScreenLoading.vue';
import LoadingPrimary from '../../LoadingPrimary.vue';

const emit = defineEmits(['close', 'success']);
const props = defineProps(['diet', 'basic']);
const show = ref(false);
const loading = ref(false);
const form = ref({
    basic: props?.basic?.id,
    approve: null
});
const err = ref({});
async function approve() {
    try{
        err.value = {};
        loading.value = true;
        const response = await axios.patch(route('specific.diet.approve', props?.diet?.id), form.value);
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
                            Approval Base Diet
                        </h2>
                        <p class="text-sm text-slate-500">Approve the base diet so it can be execute.</p>
                    </div>
                    <button type="button" @click="emit('close')" class="rounded-lg p-2 transition hover:bg-slate-100">
                        <X size="20" />
                    </button>
                </div>
            </div>

            <form @submit.prevent="approve"class="flex flex-1 flex-col overflow-hidden font-second">
                <div class="flex-1 overflow-y-auto max-h-80 p-6 space-y-2">
                    <p class="text-sm text-slate-600">Are you sure you want to approve the <span class="text-slate-900">{{ props?.diet?.mamal }}</span> base diet plan? This action cannot be undone.</p>
                </div>
                <div class="grid grid-cols-2 gap-2 px-6 mb-2">
                    <label for="aprove" class="w-full p-3 rounded-lg bg-emerald-50 border-1 border-emerald-100 has-[:checked]:ring-1 has-[:checked]:ring-emerald-500">
                        <input type="radio" name="" id="approve" :value="true" v-model="form.approve">
                        Approve
                    </label>

                    <label for="reject" class="w-full p-3 rounded-lg bg-red-50 border-1 border-red-100 has-[:checked]:ring-1 has-[:checked]:ring-red-500">
                        <input type="radio" name="" id="reject" :value="false" v-model="form.approve">
                        Reject
                    </label>
                </div>
                <footer class="flex flex-col gap-2 border-t border-slate-200 px-5 md:px-6 py-4 space-y-2">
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