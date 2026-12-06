<script setup>
import Baner from '@/Components/Layout/Admin/Division/Baner.vue';
import Card from '@/Components/Layout/Admin/Division/Card.vue';
import Create from '@/Components/Layout/Admin/Division/Create.vue';
import LoadingCard from '@/Components/LoadingCard.vue';
import SearchAnimation from '@/Components/SearchAnimation.vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import { ArrowLeft, Split, Trash, SquarePen, Workflow } from "lucide-vue-next";
import { onBeforeUnmount, ref, watch } from 'vue';
import { onMounted } from 'vue';
import { eror, succes } from '@/Helper/Toast';
import axios from 'axios';
import PaginationNumber from '@/Components/PaginationNumber.vue';
import Update from '@/Components/Layout/Admin/Division/Update.vue';
import Delete from '@/Components/Layout/Admin/Division/Delete.vue';
import { Doughnut } from 'vue-chartjs'
import { Chart as ChartJS, ArcElement, Tooltip, Legend, BarElement, CategoryScale, LinearScale } from 'chart.js'
import Empty from '@/Components/Empty.vue';
import vSelect from 'vue-select';
import 'vue-select/dist/vue-select.css';
import SearchLoad from '@/Components/SearchLoad.vue';
import LoadingPrimary from '@/Components/Layout/LoadingPrimary.vue';

ChartJS.register( BarElement, ArcElement, CategoryScale, LinearScale, Tooltip, Legend)

const units = [4,3];
const colors = [
    "#ef4444", // merah
    "#3b82f6", // biru
    "#22c55e", // hijau
    "#f59e0b", // kuning
    "#8b5cf6", // ungu
    "#06b6d4", // cyan
    "#ec4899", // pink
    "#14b8a6", // teal
    "#f97316", // orange
    "#84cc16", // lime
];
const backgroundColor = Array.from({ length: 12 }, () => {
    return colors[Math.floor(Math.random() * colors.length)];
});
const doughnut = ref({
    labels: ['Front of House', 'Back of House'],
    datasets: [{
        label: "Total Divisions",
        data: [],
        backgroundColor: backgroundColor,
        borderWidth: 2
    }]
})
const Options = {
    responsive: true,
    maintainAspectRatio: false,
    animation: {
        duration: 1500,
        easing: 'easeOutQuart'
    },
    cutout: '70%',
    plugins: {
        legend: {
            position: 'left'
        }
    }
}
const props = defineProps(['units', 'Positions', 'WorkTime', 'time', 'Totaldivisi', 'levels', 'count']);
const search = ref('');
const lv = ref('');
const unt = ref('');
const modalcreate = ref(false);
const modalupdate = ref(false);
const modaldelete = ref(false);
const loading = ref(false);
const openMenu = ref(null);
const divisions = ref([]);
const pagination = ref({});
const division = ref({});
async function get(page = 1) {
    try{
        loading.value = true;
        const response = await axios.get(route('super.admin.division.index'), {
            params: {
                page: page,
                search: search.value,
                level: lv?.value?.id ?? '',
                unit: unt?.value?.id ?? ''
            }
        })
        pagination.value = response?.data?.meta ?? {};
        divisions.value = response?.data?.data ?? [];
    }catch(error){
        eror(error?.response?.status, error?.response?.data?.message);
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
watch(() => lv.value, (newfilter) => {
    setTimeout(() => {
        get();
    }, 500);
}, {immediate:true});
watch(() => unt.value, (newfilter) => {
    setTimeout(() => {
        get();
    }, 500);
}, {immediate:true});
watch(() => search.value, () => {
    setTimeout(() => {
        get();
    }, 500);
}, {immediate:true});

function handleopendelete(data){
    division.value = data;
    modaldelete.value = true;
}
function handlclosedelete(){
    modaldelete.value = false;
    division.value = {};
}

function handleopenupdate(data){
    division.value = data;
    modalupdate.value = true;
}
function handlecloseupdate(){
    division.value = {};
    modalupdate.value = false;
}

function handlesuccesscreate(){
    modalcreate.value = false;
    succes('Success', 'The new division was successfully added.')
    get()
}
function handlesuccessupdate(){
    modalupdate.value = false;
    succes('Success', `The ${division.value.name} division has been successfully updated.`)
    division.value = {}
    get()
}
function handlesuccessdelete(){
    modaldelete.value = false;
    eror('Maintenance', 'Can not delete division');
    //succes('Success', `The ${division.value.name} division has been successfully updated.`)
    division.value = {}
    //get()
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
    setTimeout(() => {
        doughnut.value = {
            ...doughnut.value,
            datasets: [
                {
                    ...doughnut.value.datasets[0],
                    data: props?.count
                }
            ]
        }
    }, 100);
    document.addEventListener('click', handleClickOutside);
})
onBeforeUnmount(() => {
    document.removeEventListener('click', handleClickOutside);
})
</script>

<template>
    <Head title="Division" />

    <AuthenticatedLayout>
        <template #header>
            <h1 class="font-semibold">Divisions</h1>
        </template>

        <header class="flex justify-between mb-5">
            <div class="max-w-max">
                <h3 class="text-slate-400 text-sm font-second">Master <span class="text-thrid-admin">> Management Divisions</span></h3>
                <h4 data-aos="fade-up" class="text-black font-semibold font-second my-1.5 text-xl">Overview</h4>
                <h5 data-aos="fade-down" class="text-slate-500 text-sm font-second">Manage organizational units and member distribution.</h5>
            </div>
            <div class="max-w-max">
                <button type="button" @click="modalcreate = true" class="flex items-center justify-center text-white bg-thrid-admin hover:bg-primary-800 focus:ring-4 focus:ring-primary-300 font-medium rounded-lg text-sm px-4 py-2 gap-x-1.5 active:scale-95 transition-all duration-100">
                    <svg width="18px" height="18px" viewBox="0 0 24 24" id="plus" data-name="Flat Color" xmlns="http://www.w3.org/2000/svg" class="icon flat-color fill-current"><path id="primary" d="M12,20a1,1,0,0,1-1-1V13H5a1,1,0,0,1,0-2h6V5a1,1,0,0,1,2,0v6h6a1,1,0,0,1,0,2H13v6A1,1,0,0,1,12,20Z"></path></svg>
                    <p>
                        Add New Division
                    </p>
                </button>
            </div>
        </header>
        
        <section class="my-3.5 md:my-6">
            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-1.5 sm:gap-3 md:gap-5">
                <div class="shadow-xl rounded-lg p-2">
                    <div class="flex items-center justify-start gap-x-2">
                        <div class="p-1 rounded-lg bg-emerald-100">
                            <Split size="20" class="text-emerald-300" />
                        </div>
                        <h3 class="font-second text-xl font-semibold">Division Units</h3>
                    </div>
                    <Doughnut :data="doughnut" :options="Options" class="max-h-60" />
                </div>
                <div class="xl:col-span-2 flex items-end">
                    <Baner :positions="props.Positions" :Time="props.time" :division="props.Totaldivisi" />
                </div>
            </div>
        </section>

        <section class="my-3.5 relative overflow-visible bg-white">
            <div class="flex items-center justify-between flex-wrap gap-3 bg-white p-3 rounded-t-lg">
                <SearchLoad v-model="search" :placeholder="'Search division name'" class="w-sm hidden md:block" />
                <div class="flex gap-x-2 items-center justify-end">
                    <vSelect v-model="lv" :options="props?.levels" label="level" class="division-select" placeholder="Level user" />
                    <vSelect v-model="unt" :options="props?.units" label="name" class="division-select" placeholder="Unit" />
                </div>
            </div>
            <div class="overflow-x-scroll bg-white my-4">
                <table class="w-full text-sm text-left text-gray-500">
                    <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                        <tr>
                            <th scope="col" class="px-4 py-4">No</th>
                            <th scope="col" class="px-4 py-3">Name</th>
                            <th scope="col" class="px-4 py-3">Unit</th>
                            <th scope="col" class="px-4 py-3">Level</th>
                            <th scope="col" class="px-4 py-3">Members</th>
                            <th scope="col" class="px-4 py-3">
                                <span class="sr-only">Actions</span>
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <template v-if="loading">
                            <tr>
                                <td colspan="6">
                                    <div class="my-5">
                                        <LoadingPrimary />
                                    </div>
                                </td>
                            </tr>
                        </template>
                        <template v-else>
                            <template v-if="divisions.length > 0">
                                <tr v-for="(division, index) in divisions" :key="division?.id" class="border-b">
                                    <th scope="row" class="px-4 py-3 font-medium text-gray-900 whitespace-nowrap">{{ (pagination.current_page - 1) * pagination.per_page + index + 1 }}</th>
                                    <td class="px-4 py-3">{{ division?.name }}</td>
                                    <td class="px-4 py-3">{{ division?.unit }}</td>
                                    <td class="px-4 py-3">{{ division?.level }}</td>
                                    <td class="px-4 py-3">{{ division?.total }} Members</td>
                                    <td class="px-4 py-3 flex items-center justify-end relative">
                                        <button @click.stop="toggleMenu(division?.id)" class="inline-flex items-center text-sm font-medium hover:bg-gray-100 p-1.5 text-center text-gray-500 hover:text-gray-800 rounded-lg focus:outline-none" type="button">
                                            <svg class="w-5 h-5" aria-hidden="true" fill="currentColor" viewbox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M6 10a2 2 0 11-4 0 2 2 0 014 0zM12 10a2 2 0 11-4 0 2 2 0 014 0zM16 12a2 2 0 100-4 2 2 0 000 4z" />
                                            </svg>
                                        </button>
                                        <div v-if="openMenu === division?.id" @click.stop class="absolute right-13 bottom-0  z-[99] w-44 bg-white rounded divide-y divide-gray-100 shadow">
                                            <ul class="py-1 text-sm">
                                                <li>
                                                    <button @click="handleopenupdate(division)" type="button" class="flex w-full items-center gap-x-2 py-2 px-4 text-yellow-600 transition hover:bg-yellow-100">
                                                        <SquarePen size="15" class="text-yellow-500" />
                                                        Update
                                                    </button>
                                                </li>
                                                <li>
                                                    <Link :href="route('super.admin.division.position', division?.slug)" class="flex w-full items-center gap-x-2 py-2 px-4 text-emerald-600 transition hover:bg-emerald-100">
                                                        <Workflow class="h-4 w-4 text-emerald-500" />
                                                        <span class="font-medium">
                                                            Positions
                                                        </span>
                                                    </Link>
                                                </li>
                                                <li>
                                                    <button @click="handleopendelete(division)" type="button" class="flex w-full items-center gap-x-2 py-2 px-4 text-red-600 hover:bg-red-50">
                                                        <Trash size="15" class="text-red-500" />
                                                        Delete
                                                    </button>
                                                </li>
                                            </ul>
                                        </div>
                                    </td>
                                </tr>
                            </template>
                            <template v-else>
                                <tr>
                                    <td colspan="6">
                                        <p class="text-center font-primary tex-md text-red-500">No Notification available.</p>
                                    </td>
                                </tr>
                            </template>
                        </template>
                    </tbody>
                </table>
            </div>
        </section>

        <section class="mt-6">
            <PaginationNumber :pagination="pagination" :name="'Divisions'" @next="next" @page="page" @prev="prev" />
        </section>

        <Create v-if="modalcreate" @close="modalcreate = false" :levels="props?.levels" :units="props.units" :worktime="props.WorkTime" @success="handlesuccesscreate" />
        <Update v-if="modalupdate" :division="division" :levels="props?.levels" :units="props.units" :worktime="props.WorkTime" @close="handlecloseupdate" @success="handlesuccessupdate" />
        <Delete v-if="modaldelete" :division="division" @close="handlclosedelete" @success="handlesuccessdelete" />
    </AuthenticatedLayout>
</template>

<style scoped>
/* Container utama */
:deep(.division-select) {
    width: auto;
    min-width: 180px;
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