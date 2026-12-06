<script setup>
import PaginationNumber from '@/Components/PaginationNumber.vue';
import LoadingPrimary from '../../LoadingPrimary.vue';
import vSelect from 'vue-select';
import 'vue-select/dist/vue-select.css';
import { onBeforeUnmount, onMounted, ref, watch } from 'vue';
import { eror, succes } from '@/Helper/Toast';
import axios from 'axios';
import { Info, Wrench, Check, Star } from 'lucide-vue-next'
import DetailMaintenance from './DetailMaintenance.vue';
import StartProgress from './StartProgress.vue';
import { formatDate } from '@/Helper/FormatDate.js';
import DoneMaintenance from './DoneMaintenance.vue';

const props = defineProps(['basic']);
const loading = ref(false);
const openMenu = ref(null);
const pagination = ref({});
const maintenances = ref([]);
const modaldetail = ref(false);
const modalstart = ref(false);
const modaldone = ref(false);
const record = ref({});
async function get(page = 1) {
    try{
        loading.value = true;
        const response = await axios.get(route('specific.work.order.assign.maintenance.index', props?.basic?.id), {
            params: {
                page: page,
                division: filterdivision.value?.name ?? '',
            }
        })
        pagination.value = response?.data?.meta ?? {};
        maintenances.value = response?.data?.data ?? [];
        console.log(response?.data?.data);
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
const filterdivision = ref('');
watch(() => filterdivision.value, (newfilter) => {
    if(newfilter != ''){
        return get();
    };
    return get();
});
function openDetail(maintenance){
    record.value = maintenance;
    modaldetail.value = true;
}
function openstart(maintenance){
    record.value = maintenance;
    modalstart.value = true;
}
function openDone(maintenance){
    record.value = maintenance;
    modaldone.value = true;
}
function closeDetail(){
    record.value = {};
    modaldetail.value = false;
}
function closeStart(){
    record.value = {};
    modalstart.value = false;
}
function closeDone(){
    record.value = {};
    modaldone.value = false;
}
function successStart(start, end){
    succes('Maintenance started successfully');
    modalstart.value = false;
    let data = maintenances.value.find(item => item.id === record.value.id);
    if(data){
        data.status = 'process';
        data.start_at = start;
        data.end_at = end;
    }
    record.value = {};
}
function successDone(note){
    succes('Maintenance done successfully');
    modaldone.value = false;
    maintenances.value = maintenances.value?.filter(
        item => item.id !== record.value?.id
    );
    record.value = {};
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
    <section class="my-3.5 relative overflow-visible bg-white">
        <div class="flex items-center justify-between flex-wrap gap-3 bg-white p-3 rounded-t-lg">
            <vSelect v-model="filterdivision" :options="[]" label="nama" class="division-select" placeholder="All Division" />
            <p class="font-second text-sm lg:text-lg font-semibold">Maintenance List</p>
        </div>
        <div class="overflow-x-auto bg-white mb-4">
            <table class="w-full text-sm text-left text-gray-500">
                <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                    <tr>
                        <th scope="col" class="px-4 py-4">No</th>
                        <th scope="col" class="px-4 py-3">Division</th>
                        <th scope="col" class="px-4 py-3">Item</th>
                        <th scope="col" class="px-4 py-3">Quantity</th>
                        <th scope="col" class="px-4 py-3">Status</th>
                        <th scope="col" class="px-4 py-3">Deadline</th>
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
                        <template v-if="maintenances.length > 0">
                            <tr v-for="(maintenance, index) in maintenances" :key="maintenance?.id" class="border-b">
                                <th scope="row" class="px-4 py-3 font-medium text-gray-900 whitespace-nowrap">{{ (pagination.current_page - 1) * pagination.per_page + index + 1 }}</th>
                                <td class="px-4 py-3">{{ maintenance?.workorder?.division }}</td>
                                <td class="px-4 py-3">{{ maintenance?.item?.name }}</td>
                                <td class="px-4 py-3">{{ maintenance?.workorder?.quantity }}</td>
                                <template v-if="maintenance?.status == 'pending'">
                                    <td class="px-4 py-3 text-red-500">{{ maintenance?.status }}</td>
                                </template>
                                <template v-else-if="maintenance?.status == 'process'">
                                    <td class="px-4 py-3">{{ maintenance?.status }}</td>
                                </template>
                                <template v-else>
                                    <td class="px-4 py-3 text-emerald-500">{{ maintenance?.status }}</td>
                                </template>
                                <td class="px-4 py-3">{{ maintenance?.end_at ? formatDate(maintenance?.end_at) : '' }}</td>
                                <td class="px-4 py-3 flex items-center justify-end [anchor-scope:--menu]">
                                    <button @click.stop="toggleMenu(maintenance?.id)" class="[anchor-name:--menu] inline-flex items-center text-sm font-medium hover:bg-gray-100 p-1.5 text-center text-gray-500 hover:text-gray-800 rounded-lg focus:outline-none" type="button">
                                        <svg class="w-5 h-5" aria-hidden="true" fill="currentColor" viewbox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M6 10a2 2 0 11-4 0 2 2 0 014 0zM12 10a2 2 0 11-4 0 2 2 0 014 0zM16 12a2 2 0 100-4 2 2 0 000 4z" />
                                        </svg>
                                    </button>
                                    <div v-if="openMenu === maintenance?.id" @click.stop class="fixed z-50 w-44 bg-white rounded shadow divide-y divide-gray-100 [position-anchor:--menu] [position-area:bottom_span-left] [position-try-fallbacks:flip-block]">
                                        <ul class="py-1 text-sm">
                                            <li>
                                                <button type="button" @click="openDetail(maintenance)" class="flex w-full items-center gap-3 px-4 py-3 text-sm hover:bg-slate-50">
                                                    <Info :size="16"/>
                                                    Detail
                                                </button>
                                            </li>
                                            <template v-if="maintenance?.status != 'done'">
                                                <template v-if="maintenance?.status == 'pending'">
                                                    <li>
                                                        <button type="button" @click="openstart(maintenance)" class="flex w-full items-center gap-3 px-4 py-3 text-sm hover:bg-orange-50 text-orange-500">
                                                            <Wrench :size="16"/>
                                                            Start Maintenance
                                                        </button>
                                                    </li>
                                                </template>
                                                <template v-if="maintenance?.status == 'process'">
                                                    <li>
                                                        <button type="button" @click="openDone(maintenance)" class="flex w-full items-center gap-3 px-4 py-3 text-sm hover:bg-emerald-50 text-emerald-500">
                                                            <Check :size="16"/>
                                                            Done
                                                        </button>
                                                    </li>
                                                </template>
                                            </template>
                                        </ul>
                                    </div>
                                </td>
                            </tr>
                        </template>
                        <template v-else>
                            <tr>
                                <td colspan="7">
                                    <p class="text-center font-primary tex-md text-red-500">No maintenance available.</p>
                                </td>
                            </tr>
                        </template>
                    </template>
                </tbody>
            </table>
        </div>
    </section>

    <section class="mt-6">
        <PaginationNumber :pagination="pagination" :name="'Maintenances'" @next="next" @page="page" @prev="prev" />
    </section>

    <DetailMaintenance v-if="modaldetail" :maintenance="record" @close="closeDetail" />
    <StartProgress v-if="modalstart" :maintenance="record" @close="closeStart" @success="successStart" />
    <DoneMaintenance v-if="modaldone" :maintenance="record" @close="closeDone" @success="successDone" />
</template>

<style scoped>
:deep(.division-select) {
    width: max-content;
    min-width: 230px;
}

/* Tombol select */
:deep(.division-select .vs__dropdown-toggle) {
    background-color: var(--color-primary-admin, #f8fafc);
    border: 1px solid #e5e7eb;
    border-radius: 0.5rem;
    min-height: 42px;

    display: flex;
    align-items: center;

    padding: 0.5rem 1rem;
}

/* Input search */
:deep(.division-select .vs__search) {
    margin: 0;
    padding: 0;
}

/* Hilangkan aneh-aneh */
:deep(.division-select .vs__selected-options) {
    padding: 0;
}

/* Panah */
:deep(.division-select .vs__actions) {
    padding-left: 8px;
}

:deep(.division-select .vs__open-indicator) {
    fill: #6b7280;
}

/* Dropdown */
:deep(.division-select .vs__dropdown-menu) {
    width: 100% !important;
    min-width: 100% !important;

    left: 0;
    margin-top: 6px;

    border-radius: 0.5rem;
    border: 1px solid #e5e7eb;
    box-shadow: 0 10px 15px rgb(0 0 0 / 0.1);
}

/* Item */
:deep(.division-select .vs__dropdown-option) {
    padding: 10px 16px;
}

:deep(.division-select .vs__dropdown-option--highlight) {
    background: #f3f4f6;
    color: #111827;
}
</style>