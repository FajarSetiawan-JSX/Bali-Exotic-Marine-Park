<script setup>
import FormLoading from '@/Components/FormLoading.vue';
import Loading from '@/Components/Loading.vue';
import { Workflow, Plus } from 'lucide-vue-next';
import { onMounted, ref } from 'vue';
import axios from 'axios';
import { eror } from '@/Helper/Toast';
const emit = defineEmits(['close', 'success']);
const props = defineProps(['division', 'positions', 'data']);
const show = ref(false);
const loading = ref(false);
const form = ref({
    name: '',
    position: ''
});
const err = ref({});
async function update() {
    try{
        err.value = {};
        loading.value = true;
        const response = await axios.patch(route('super.admin.position.update', props?.data?.id), form.value);
        emit('success')
    }catch(error){
        if(error?.response?.status == 422){
            err.value = error?.response?.data?.errors
        }
        eror(error?.response?.status, error?.response?.data?.message);
    }finally{
        loading.value = false;
    }
}
onMounted(()=>{
    form.value.name = props?.data?.name;
    form.value.position = props?.data?.position?.id;
    setTimeout(()=>{
        show.value = true;
    },500)
})
</script>

<template>
    <div @click="emit('close')" class="fixed inset-0 z-[9999] flex justify-center items-center bg-gradient-to-br from-indigo-950/95 via-violet-900/85 to-fuchsia-900/90 backdrop-blur-sm">
        <section @click.stop data-aos="zoom-in" class="p-3 rounded-lg border-2 border-slate-300 bg-black mx-3">
            <Workflow data-aos="zoom-in" data-aos-delay="500" size="40" class="text-emerald-500 mx-auto" />
            <h1 data-aos="fade-up" data-aos-delay="500" class="text-white font-second text-lg text-center">Update Position</h1>
            <p data-aos="fade-down" data-aos-delay="500" class="text-center text-sm text-white/80">Update <span class="text-white">{{ props?.data?.position?.name }}</span> position for the <span class="text-white">{{ props?.division?.name }}</span> division.</p>
            <form action="" @submit.prevent="update" class="font-second text-black my-2">
                <div class="grid grid-cols-2 px-3 gap-2 my-3">
                    <div class="grid grid-cols-1 gap-2 col-span-2">
                        <label data-aos="zoom-in" data-aos-offset="0" for="position" class="text-lg text-white italic">Position</label>
                        <select data-aos="zoom-in" data-aos-offset="0" datadata-aos-delay="100" v-model="form.position" id="position" class="flex gap-x-2 mb-2 w-full rounded-lg border border-cyan-400 bg-white/90 backdrop-blur-sm text-black outline-none transition-all duration-300 focus:border-cyan-400 focus:shadow-[0_0_5px_#22d3ee,0_0_10px_#22d3ee,0_0_20px_#22d3ee]">
                            <option selected disabled value="">Select Position</option>
                            <option v-for="position in props?.positions" :key="position.id" :value="position.id">{{ position?.name }}</option>
                        </select>
                        <p v-if="err?.position" class="text-xs font-second text-red-800">{{ err?.position[0] }}</p>
                    </div>

                    <div class="grid grid-cols-1 gap-2 col-span-2">
                        <label data-aos="zoom-in" data-aos-offset="0" datadata-aos-delay="200" for="name" class="text-lg text-white italic">Name</label>
                        <input data-aos="zoom-in" data-aos-offset="0" datadata-aos-delay="300" type="text" name="" id="name" v-model="form.name" placeholder="Head/Staff of marketing" class="px-4 py-2 rounded-lg border border-cyan-400 bg-white/90 backdrop-blur-sm text-black outline-none transition-all duration-300 focus:border-cyan-400 focus:shadow-[0_0_5px_#22d3ee,0_0_10px_#22d3ee,0_0_20px_#22d3ee] w-full">
                        <p v-if="err?.name" class="text-xs font-second text-red-800">{{ err?.name[0] }}</p>
                    </div>

                </div>
                <Transition name="zoom">
                    <button v-if="show" type="submit" :disabled="loading" :class="loading ? 'cursor-not-allowed' : 'cursor-pointer hover:bg-emerald-600 transition-all duration-500'" class="py-1.5 mt-6 rounded-lg bg-emerald-500 w-full text-white active:scale-95 flex items-center justify-center gap-x-0.5">
                        <template v-if="!loading">
                            <Plus size="20" class="text-white" />
                            <span>Update Position</span>
                        </template>
                        <template v-else>
                            <FormLoading color="bg-white my-3" />
                        </template>
                    </button>
                </Transition>
            </form>
        </section>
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