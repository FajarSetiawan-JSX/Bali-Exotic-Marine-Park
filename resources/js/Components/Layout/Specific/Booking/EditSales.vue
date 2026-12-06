<script setup>
import FormLoading from '@/Components/FormLoading.vue';
import { X, Plus, Pencil } from 'lucide-vue-next';
import { onMounted, ref } from 'vue';
import axios from 'axios';
import { eror } from '@/Helper/Toast';
import { computed } from 'vue';

const emit = defineEmits(['close', 'success']);
const props = defineProps(['booking', 'products', 'sales']);
const sales = ref([]);
const show = ref(false);
const loading = ref(false);
const form = ref({
    product: '',
    quantity: '',
});
const availableproduct = computed(()=>{
    return props?.products?.filter(item => {
        return !sales?.value?.some(sale => sale?.product === item?.name);
    }) ?? [];
})
const err = ref({});
async function create() {
    try{
        err.value = {};
        loading.value = true;
        const response = await axios.patch(route('specific.sales.update', props?.sales?.id), form.value);
        emit('Success', response?.data?.data);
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
    sales.value = props?.booking?.sales?.filter(sale => sale?.id !== props?.sales?.id) ?? [];
    form.value.product = props?.sales?.id;
    form.value.quantity = props?.sales?.quantity;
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
                            Edit Sales
                        </h2>
                        <p class="text-sm text-slate-500">Change additional sales.</p>
                    </div>
                    <button type="button" @click="emit('close')" class="rounded-lg p-2 transition hover:bg-slate-100">
                        <X size="20" />
                    </button>
                </div>
            </div>

            <form @submit.prevent="create" class="flex flex-1 flex-col overflow-hidden font-second">
                <div class="flex-1 overflow-y-auto max-h-max p-6 space-y-1.5">
                    <div class="col-span-2">
                        <label for="name" class="block text-sm font-medium text-slate-700">Product</label>
                        <select name="" id="" v-model="form.product" class="mt-1 block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm placeholder:text-slate-400 focus:border-sky-500 focus:outline-none focus:ring-1 focus:ring-sky-500">
                            <option value="" disabled selected>Select Product</option>
                            <option v-for="product in availableproduct" :value="product?.id">{{ product?.name }}</option>
                        </select>
                        <p v-if="err.product" class="mt-2 text-red-500 text-xs">{{ err.product[0] }}</p>
                    </div>
                    <div class="col-span-2">
                        <label for="desc" class="block text-sm font-medium text-slate-700">Quantity</label>
                        <input v-model="form.quantity" type="number" min="1" name="name" id="name" placeholder="Parking Area" class="mt-1 block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm placeholder:text-slate-400 focus:border-sky-500 focus:outline-none focus:ring-1 focus:ring-sky-500" />
                        <p v-if="err.quantity" class="mt-2 text-red-500 text-xs">{{ err.quantity[0] }}</p>
                    </div>
                </div>
                <div class="flex-shrink-0 border-t border-slate-200 bg-white px-6 py-4">
                    <Transition name="zoom">
                        <button v-if="show" type="submit" :disabled="loading" class="mt-4 flex w-full items-center justify-center gap-2 rounded-lg bg-emerald-400 py-2 text-white transition hover:bg-emerald-500 disabled:cursor-not-allowed">
                            <template v-if="!loading">
                                <Pencil size="20" />
                                <span>Edit</span>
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