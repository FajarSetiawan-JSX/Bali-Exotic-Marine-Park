<script setup>
import { X, Plus } from 'lucide-vue-next';
import { onMounted, ref } from 'vue';
import axios from 'axios';
import { eror } from '@/Helper/Toast';
import FullScreenLoading from '@/Components/FullScreenLoading.vue';
import LoadingPrimary from '../../LoadingPrimary.vue';
import { computed } from 'vue';

const emit = defineEmits(['close', 'success']);
const props = defineProps(['basic', 'pools']);
const show = ref(false);
const loading = ref(false);
const form = ref({
    basic: props?.basic?.id,
    pool: '',
    time: '',
    ph: '',
    c: '',
    ppt: '',
    chlorine: '',
    alkalinitas: '',
    orp: '',
    caption: ''
});
const selectpool = computed(()=>{
    return props?.pools?.find(item => {
        return item?.id === form.value.pool;
    })
})
const openalkalinitas = computed(()=>{
    const select = props?.pools?.find(item => {
        return item?.id === Number(form.value.pool)
    })
    if(select?.name === 'Main Pool' || select?.name === 'Quarantine Pool'){
        return true
    }
    return false
})
const err = ref({});
async function create() {
    try{
        err.value = {};
        loading.value = true;
        const response = await axios.post(route('specific.pool.report.store'), form.value);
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
                            Create new Pool Report
                        </h2>
                        <p class="text-sm text-slate-500">Add a new pool report.</p>
                    </div>
                    <button type="button" @click="emit('close')" class="rounded-lg p-2 transition hover:bg-slate-100">
                        <X size="20" />
                    </button>
                </div>
            </div>

            <form @submit.prevent="create" class="flex flex-1 flex-col overflow-hidden font-second">
                <div class="flex-1 overflow-y-auto max-h-80 p-6 space-y-2 overflow-y-scroll">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-2">
                        <div>
                            <label for="pool" class="block text-sm font-medium text-slate-700">Pool</label>
                            <select name="" id="category" v-model="form.pool" class="mt-1 block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm placeholder:text-slate-400 focus:border-sky-500 focus:outline-none focus:ring-1 focus:ring-sky-500">
                                <option selected disabled value="">Select Pool</option>
                                <option :value="pool?.id" v-for="pool in props?.pools">{{ pool?.name }}</option>
                            </select>
                            <p v-if="err.pool" class="mt-2 text-red-500 text-xs">{{ err.pool[0] }}</p>
                        </div>
                        <div>
                            <label for="time" class="block text-sm font-medium text-slate-700">Time</label>
                            <input v-model="form.time" type="time" name="algae" id="time" step="60" class="mt-1 block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm placeholder:text-slate-400 focus:border-sky-500 focus:outline-none focus:ring-1 focus:ring-sky-500">
                            <p v-if="err.time" class="mt-2 text-red-500 text-xs">{{ err.time[0] }}</p>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-2">
                        <div>
                            <label for="ph" class="block text-sm font-medium text-slate-700">PH</label>
                            <input v-model="form.ph" type="number" name="feel" id="ph" step="any" placeholder="-6.3" class="mt-1 block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm placeholder:text-slate-400 focus:border-sky-500 focus:outline-none focus:ring-1 focus:ring-sky-500">
                            <p v-if="err.ph" class="mt-2 text-red-500 text-xs">{{ err.ph[0] }}</p>
                        </div>
                        <div>
                            <label for="ppt" class="block text-sm font-medium text-slate-700">Salinitas (ppt)</label>
                            <input v-model="form.ppt" type="number" name="feel" id="ppt" step="any" placeholder="-6.3" class="mt-1 block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm placeholder:text-slate-400 focus:border-sky-500 focus:outline-none focus:ring-1 focus:ring-sky-500">
                            <p v-if="err.ppt" class="mt-2 text-red-500 text-xs">{{ err.ppt[0] }}</p>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-2">
                        <div>
                            <label for="orp" class="block text-sm font-medium text-slate-700">ORP</label>
                            <input v-model="form.orp" type="number" name="feel" id="orp" step="any" placeholder="123 Mv" class="mt-1 block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm placeholder:text-slate-400 focus:border-sky-500 focus:outline-none focus:ring-1 focus:ring-sky-500">
                            <p v-if="err.orp" class="mt-2 text-red-500 text-xs">{{ err.orp[0] }}</p>
                        </div>
                        <div>
                            <label for="celcius" class="block text-sm font-medium text-slate-700">Suhu (Celcius)</label>
                            <input v-model="form.c" type="number" name="feel" id="celcius" step="any" placeholder="24.5" class="mt-1 block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm placeholder:text-slate-400 focus:border-sky-500 focus:outline-none focus:ring-1 focus:ring-sky-500">
                            <p v-if="err.c" class="mt-2 text-red-500 text-xs">{{ err.c[0] }}</p>
                        </div>
                    </div>
                    <div class="col-span-2">
                        <label for="chlorine" class="block text-sm font-medium text-slate-700">Free chlorine</label>
                        <input v-model="form.chlorine" type="number" name="feel" id="chlorine" step="any" placeholder="-6.3 ppm" class="mt-1 block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm placeholder:text-slate-400 focus:border-sky-500 focus:outline-none focus:ring-1 focus:ring-sky-500">
                        <p v-if="err.chlorine" class="mt-2 text-red-500 text-xs">{{ err.chlorine[0] }}</p>
                    </div>
                    <div v-if="openalkalinitas" class="col-span-2">
                        <label for="alkalinitas" class="block text-sm font-medium text-slate-700">Alkalinitas</label>
                        <input v-model="form.alkalinitas" type="number" name="feel" id="alkalinitas" step="any" placeholder="123 ppm" class="mt-1 block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm placeholder:text-slate-400 focus:border-sky-500 focus:outline-none focus:ring-1 focus:ring-sky-500">
                        <p v-if="err.alkalinitas" class="mt-2 text-red-500 text-xs">{{ err.alkalinitas[0] }}</p>
                    </div>
                    <div class="col-span-2">
                        <label for="caption" class="block text-sm font-medium text-slate-700">Caption</label>
                        <textarea v-model="form.caption" type="text" name="height" id="caption" placeholder="something caption" class="mt-1 block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm placeholder:text-slate-400 focus:border-sky-500 focus:outline-none focus:ring-1 focus:ring-sky-500"></textarea>
                        <p v-if="err.caption" class="mt-2 text-red-500 text-xs">{{ err.caption[0] }}</p>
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