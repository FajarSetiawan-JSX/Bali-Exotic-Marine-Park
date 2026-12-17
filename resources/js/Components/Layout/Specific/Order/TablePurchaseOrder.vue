<script setup>
import PaginationNumber from '@/Components/PaginationNumber.vue';
import LoadingPrimary from '../../LoadingPrimary.vue';
import { onBeforeUnmount, onMounted } from 'vue';
import { ref } from 'vue';
import { eror, succes } from '@/Helper/Toast';
import axios from 'axios';
import { Eye, Package } from 'lucide-vue-next';
import { formatDateTime } from '@/Helper/FormatDateTime.js';
import Preview from './Preview.vue';
import LogisticsCreate from '../Logistics/LogisticsCreate.vue';

const props = defineProps(['basic']);
const emit = defineEmits(['arrive']);
const search = ref('');
const openMenu = ref(null);
const loading = ref(false);
const orders = ref([]);
const pagination = ref({});
const record = ref({});
const modalPreview = ref(false);
const modalcreate = ref(false);
async function get(page = 1) {
    try{
        loading.value = true;
        const response = await axios.get(route('specific.purchase.order.approved.index'), {
            params: {
                page: page,
                search: search.value,
            }
        })
        pagination.value = response?.data?.meta ?? {};
        orders.value = response?.data?.data ?? [];
    }catch(error){
        eror(error?.response?.status, error?.response?.statusText);
    }finally{
        loading.value = false;
    }
}
function next(page){
    if(page){
        get(page)
    }
}
function page(page){
    if(page){
        get(page)
    }
}
function prev(page){
    if(page){
        get(page)
    }
}
function handleopenpreview(order){
    record.value = order;
    modalPreview.value = true;
}
function handleclosepreview(){
    modalPreview.value = false;
    record.value = {};
}
function opencreate(order){
    record.value = order;
    modalcreate.value = true;
}
function closecreate(){
    record.value = {};
    modalcreate.value = false;
}
function successcreate(){
    orders.value = orders.value.filter(item => item?.id !== record.value.id);
    record.value = {};
    modalcreate.value = false;
    succes('Success','Purchase order has been arrived successfully');
}
function toggleMenu(id) {
    openMenu.value = openMenu.value === id ? null : id;
}
function closeMenu() {
    openMenu.value = null;
}
const handleClickOutside = () => {
    closeMenu()
}
onMounted(()=>{
    get();
    document.addEventListener('click', handleClickOutside);
})
onBeforeUnmount(() => {
    document.removeEventListener('click', handleClickOutside);
})
</script>

<template>
    <section class="my-3.5 relative overflow-visible">
        <div class="flex items-center justify-between flex-wrap bg-white p-3 rounded-t-lg">
            <h1 class="text-sm md:text-xl font-second font-semibold">Purchase orders</h1>
            <p class="text-xs md:text-sm font-second text-slate-500">ready to receiving goods</p>
        </div>
        <div class="overflow-x-scroll bg-white mb-4">
            <table class="w-full text-sm text-left text-gray-500">
                <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                    <tr>
                        <th scope="col" class="px-4 py-4">No</th>
                        <th scope="col" class="px-4 py-3">Item</th>
                        <th scope="col" class="px-4 py-3">Status</th>
                        <th scope="col" class="px-4 py-3">Type</th>
                        <th scope="col" class="px-4 py-3">Officer</th>
                        <th scope="col" class="px-4 py-3">Confirm date</th>
                        <th scope="col" class="px-4 py-3">
                            <span class="sr-only">Actions</span>
                        </th>
                    </tr>
                </thead>
                <tbody>
                    <template v-if="loading">
                        <tr>
                            <td colspan="7">
                                <div class="my-5">
                                    <LoadingPrimary />
                                </div>
                            </td>
                        </tr>
                    </template>
                    <template v-else>
                        <template v-if="orders.length > 0">
                            <tr v-for="(order, index) in orders" :key="order?.id" class="border-b">
                                <th scope="row" class="px-4 py-3 font-medium text-gray-900 whitespace-nowrap">{{ (pagination.current_page - 1) * pagination.per_page + index + 1 }}</th>
                                <td class="px-4 py-3">{{ order?.item }}</td>
                                <td class="px-4 py-3">{{ order?.status }}</td>
                                <td class="px-4 py-3" :class="order.type == 'New' ? 'text-sky-500' : 'text-emerald-500'">{{ order?.type }}</td>
                                <td class="px-4 py-3">{{ order?.officer?.name }}</td>
                                <td class="px-4 py-3">{{ formatDateTime(order?.approve?.at) }}</td>
                                <td class="px-4 py-3 flex items-center justify-end relative">
                                    <button @click.stop="toggleMenu(order?.id)" class="inline-flex items-center text-sm font-medium hover:bg-gray-100 p-1.5 text-center text-gray-500 hover:text-gray-800 rounded-lg focus:outline-none" type="button">
                                        <svg class="w-5 h-5" aria-hidden="true" fill="currentColor" viewbox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M6 10a2 2 0 11-4 0 2 2 0 014 0zM12 10a2 2 0 11-4 0 2 2 0 014 0zM16 12a2 2 0 100-4 2 2 0 000 4z" />
                                        </svg>
                                    </button>
                                    <div v-if="openMenu === order?.id" @click.stop class="absolute right-13 bottom-0  z-[99] w-44 bg-white rounded divide-y divide-gray-100 shadow">
                                        <ul class="py-1 text-sm">
                                            <li>
                                                <button @click="handleopenpreview(order)" type="button" class="flex w-full items-center gap-x-2 py-2 px-4 text-gray-500 hover:text-gray-700 hover:bg-slate-50">
                                                    <Eye size="15" class="text-slate-500" />
                                                    Preview
                                                </button>
                                            </li>
                                        </ul>
                                        <ul class="py-1 text-sm">
                                            <li>
                                                <button @click="opencreate(order)" type="button" class="flex w-full items-center gap-x-2 py-2 px-4 text-gray-500 hover:text-gray-700 hover:bg-yellow-50">
                                                    <Package size="15" class="text-yellow-500" />
                                                    Arrive
                                                </button>
                                            </li>
                                        </ul>
                                    </div>
                                </td>
                            </tr>
                        </template>
                        <template v-else>
                            <tr>
                                <td colspan="7">
                                    <p class="text-center font-primary tex-md text-red-500">No Purchase order available</p>
                                </td>
                            </tr>
                        </template>
                    </template>
                </tbody>
            </table>
        </div>
    </section>
    <section class="mt-6">
        <PaginationNumber :pagination="pagination" :name="'Purchase Orders'" @next="next" @page="page" @prev="prev" />
    </section>
    <Preview v-if="modalPreview" :order="record" @close="handleclosepreview" />
    <LogisticsCreate v-if="modalcreate" @close="closecreate" @success="successcreate" :basic="props?.basic" :order="record" />

</template>