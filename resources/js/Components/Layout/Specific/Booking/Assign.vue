<script setup>
import FormLoading from '@/Components/FormLoading.vue';
import { X, Plus } from 'lucide-vue-next';
import { onMounted, ref } from 'vue';
import axios from 'axios';
import { eror } from '@/Helper/Toast';
import { computed } from 'vue';

const emit = defineEmits(['close', 'success']);
const props = defineProps(['officers', 'order']);
const show = ref(false);
const loading = ref(false);
const form = ref({
    user: ''
});
const err = ref({});
async function create() {
    try{
        err.value = {};
        loading.value = true;
        const response = await axios.post(route('specific.booking.today.assign', props?.order?.id), form.value);
        let data = props?.officers?.find(item => item?.id === form.value.user);
        emit('success', data?.name);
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
    console.log(props?.order)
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
                            Assign
                        </h2>
                        <p class="text-sm text-slate-500">{{ props?.order?.program }} Program Assign to</p>
                    </div>
                    <button type="button" @click="emit('close')" class="rounded-lg p-2 transition hover:bg-slate-100">
                        <X size="20" />
                    </button>
                </div>
            </div>

            <form @submit.prevent="create" class="flex flex-1 flex-col overflow-hidden font-second">
                <div class="flex-1 overflow-y-auto max-h-80 p-6 space-y-2">
                    <h1 class="font-second mb-2">Select Officer</h1>
                    <label :for="officer?.id" v-for="officer in props.officers" :key="officer?.id" class="p-3 rounded-lg bg-slate-100 border-1 border-slate-200 flex justify-between items-center font-second my-1">
                        <div class="flex items-center justify-start gap-x-2">
                            <div class="relative">
                                <img :src="officer?.profile ? `storage/${officer?.profile}` : `https://ui-avatars.com/api/?name=${officer?.name}&background=3567FF&color=FFFFFF`" alt="" class="w-10 h-10 rounded-full">
                                <div class="w-2 h-2 bg-emerald-500 rounded-full animate-pulse duration-500 absolute bottom-0 right-0" />
                            </div>
                            <div>
                                <h1 class="text-sm">{{ officer?.name }}</h1>
                                <h2 class="text-xs">{{ officer?.position }}</h2>
                            </div>
                        </div>
                        <input type="radio" name="" :id="officer?.id" v-model="form.user" :value="officer?.id">
                    </label>
                </div>
                <div class="flex-shrink-0 border-t border-slate-200 bg-white px-6 py-4">
                    <Transition name="zoom">
                        <button v-if="show" type="submit" :disabled="loading" class="mt-4 flex w-full items-center justify-center gap-2 rounded-lg bg-emerald-400 py-2 text-white transition hover:bg-emerald-500 disabled:cursor-not-allowed">
                            <template v-if="!loading">
                                <Plus size="20" />
                                <span>Assign</span>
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