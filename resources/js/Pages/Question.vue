<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';
import { onMounted, ref, watch } from 'vue';
import { eror, succes } from '@/Helper/Toast';
import axios from 'axios';
import { usePage } from '@inertiajs/vue3';
import { CircleQuestionMark, Plus, SquarePen, Trash } from 'lucide-vue-next'
import PaginationNumber from '@/Components/PaginationNumber.vue';
import Create from '@/Components/Layout/Admin/Question/Create.vue';
import Update from '@/Components/Layout/Admin/Question/Update.vue';
import Delete from '@/Components/Layout/Admin/Question/Delete.vue';
import { useCounter } from '@/Helper/counter';
import { onBeforeUnmount } from 'vue';
import LoadingPrimary from '@/Components/Layout/LoadingPrimary.vue';
import vSelect from 'vue-select';
import 'vue-select/dist/vue-select.css';

const user = usePage().props?.auth;
const props = defineProps(['total', 'normal', 'incident', 'divisions', 'areas', 'reports']);
const filterdivision = ref('');
const filterreport = ref('');
const counttotal = useCounter();
const countnormal = useCounter();
const countincident = useCounter();
const modalcreate = ref(false);
const modalupdate = ref(false);
const modaldelete = ref(false);
const questions = ref([]);
const record = ref({});
const openMenu = ref(null);
const pagination = ref({});
const loading = ref(false);
async function get(page = 1) {
    try{
        loading.value = true;
        const response = await axios.get(route('super.admin.question.index'), {
            params: {
                page: page,
                division: filterdivision.value?.id ?? '',
                report: filterreport.value?.id ?? '',
            }
        });
        questions.value = response?.data?.data ?? [];
        pagination.value = response?.data?.meta ?? {};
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
watch(() => filterdivision.value, (newfilter) => {
    if(newfilter != ''){
        return get();
    };
    return get();
});
watch(() => filterreport.value, (filter) => {
    if(filter != ''){
        return get();
    };
    return get();
});
function handlesuccesscreate(data){
    modalcreate.value = false;
    questions.value.unshift(data);
    succes('Success', 'Success created new question');
}
function handleopenupdate(data){
    modalupdate.value = true;
    record.value = data;
}
function handlesuccessupdate(){
    modalupdate.value = false;
    record.value = {};
    succes('Success', 'Success update question');
    get();
}

function handlecloseupdate(){
    modalupdate.value = false;
    record.value = {};
}
function handleopendelete(data){
    modaldelete.value = true;
    record.value = data;
}
function handlesuccessdelete(){
    modaldelete.value = false;
    record.value = {};
    succes('Success', 'Success deleted question');
    get();
}
function handleclosedelete(){
    modaldelete.value = false;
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
    get()
    counttotal.start(props?.total);
    countnormal.start(props?.normal);
    countincident.start(props?.incident);
    document.addEventListener('click', handleClickOutside);
})
onBeforeUnmount(() => {
    document.removeEventListener('click', handleClickOutside);
})
</script>

<template>
    <Head title="Question" />
    <AuthenticatedLayout>
        <template #header>
            <h1 class="font-semibold">Question</h1>
        </template>

        <section>
            <div class="relative overflow-hidden rounded-2xl p-6 font-second" style="background:linear-gradient(135deg,#0C0C2B 0%,#1E1B4B 50%,#0A2540 100%)">
                <div class="absolute -right-16 -top-16 h-72 w-72 rounded-full border border-white/10"/>
                <div class="absolute right-10 -top-5 h-40 w-40 rounded-full border border-violet-500/20"/>
                <div class="absolute right-24 -bottom-10 h-52 w-52 rounded-full" style="background:radial-gradient(circle,rgba(99,102,241,.12),transparent 70%)"/>
                <div class="relative flex flex-wrap items-start justify-between gap-4">
                    <div>
                        <span data-aos="flip-up" class="inline-flex items-center gap-2 rounded-full bg-indigo-500/10 px-3 py-1 text-xs font-semibold text-indigo-300">
                            <span class="size-1.5 rounded-full bg-indigo-400"></span>MANAGEMENT QUESTION
                        </span>
                        <h2 data-aos="flip-up" data-aos-delay="100" data-aos-offset="0" class="mt-3 text-md font-bold text-white sm:text-lg md:text-2xl lg:text-3xl">Bank Question</h2>
                        <p data-aos="flip-up" data-aos-delay="200" data-aos-offset="0" class="mt-1 max-w-xl text-xs text-slate-400 sm:text-sm md:text-md">Manage the master question repository, categorization of the mammal attraction division, testing specifications, and curation of standard operational evaluations for BEMP.</p>
                    </div>
                    <div class="flex gap-2">
                        <button data-aos="zoom-in" type="button" @click="modalcreate = true" class="flex items-center gap-2 rounded-lg bg-sky-900 px-4 py-2 text-xs font-medium text-white hover:bg-sky-950 sm:text-sm transition-all duration-300 active:scale-95">
                            <Plus class="size-4" />
                            Add New Question
                        </button>
                    </div>
                </div>

                <div class="relative mt-6 border-t border-white/10 pt-5">
                    <div class="grid grid-cols-2 gap-y-5 sm:grid-cols-3">
                        <div>
                            <div class="flex items-center gap-2">
                                <span class="text-2xl font-semibold text-white">{{ counttotal.count }}</span>
                            </div>
                            <p class="mt-1 text-xs text-indigo-300">Total Question</p>
                        </div>

                        <div>
                            <div class="flex items-center gap-2">
                                <span class="text-2xl font-bold text-white">{{ countnormal.count }}</span>
                                <span class="rounded bg-sky-500/15 px-1.5 py-0.5 text-xs font-medium text-sky-400">/ {{ props?.total }}</span>
                            </div>
                            <p class="mt-1 text-xs text-indigo-300">Checklist Question</p>
                        </div>

                        <div>
                            <div class="flex items-center gap-2">
                                <span class="text-2xl font-semibold text-white">{{ countincident.count }}</span>
                                <span class="rounded bg-emerald-500/15 px-1.5 py-0.5 text-xs font-medium text-emerald-400">/ {{ props?.total }}</span>
                            </div>
                            <p class="mt-1 text-xs text-indigo-300">Text Question</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="my-3.5 relative overflow-visible">
            <div class="flex items-center justify-between flex-wrap bg-white p-3 rounded-t-lg gap-2">
                <div class="flex items-center justify-start gap-3 flex-wrap">
                    <vSelect v-model="filterdivision" :options="props?.divisions" label="name" class="division-select" placeholder="All Division" />
                    <vSelect v-model="filterreport" :options="props?.reports" label="name" class="division-select" placeholder="All Report" />
                </div>
                <h1 class="text-md md:text-xl font-second font-semibold flex items-center justify-start gap-x-2"><CircleQuestionMark size="20" class="text-emerald-500" />Question lists</h1>
            </div>
            <div class="overflow-x-scroll bg-white mb-4">
                <table class="w-full text-sm text-left text-gray-500">
                    <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                        <tr>
                            <th scope="col" class="px-4 py-4">No</th>
                            <th scope="col" class="px-4 py-3">Division</th>
                            <th scope="col" class="px-4 py-3">Report</th>
                            <th scope="col" class="px-4 py-3">Area</th>
                            <th scope="col" class="px-4 py-3">Type Answer</th>
                            <th scope="col" class="px-4 py-3">Type Question</th>
                            <th scope="col" class="px-4 py-3">Question</th>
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
                            <template v-if="questions.length > 0">
                                <tr v-for="(q, index) in questions" :key="q?.id" class="border-b">
                                    <th scope="row" class="px-4 py-3 font-medium text-gray-900 whitespace-nowrap">{{ (pagination.current_page - 1) * pagination.per_page + index + 1 }}</th>
                                    <td class="px-4 py-3">{{ q?.division }}</td>
                                    <td class="px-4 py-3">{{ q?.report }}</td>
                                    <td class="px-4 py-3">{{ q?.area ?? '' }}</td>
                                    <td class="px-4 py-3">{{ q?.type }}</td>
                                    <td class="px-4 py-3">{{ q?.case }}</td>
                                    <td class="px-4 py-3">{{ q?.question }}</td>
                                    <td class="px-4 py-3 flex items-center justify-end relative">
                                        <button @click.stop="toggleMenu(q?.id)" class="inline-flex items-center text-sm font-medium hover:bg-gray-100 p-1.5 text-center text-gray-500 hover:text-gray-800 rounded-lg focus:outline-none" type="button">
                                            <svg class="w-5 h-5" aria-hidden="true" fill="currentColor" viewbox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M6 10a2 2 0 11-4 0 2 2 0 014 0zM12 10a2 2 0 11-4 0 2 2 0 014 0zM16 12a2 2 0 100-4 2 2 0 000 4z" />
                                            </svg>
                                        </button>
                                        <div v-if="openMenu === q?.id" @click.stop class="absolute right-13 bottom-0  z-[99] w-44 bg-white rounded divide-y divide-gray-100 shadow">
                                            <ul class="py-1 text-sm">
                                                <li>
                                                    <button @click="handleopenupdate(q)" type="button" class="flex w-full items-center gap-x-2 py-2 px-4 text-gray-700 hover:bg-yellow-50">
                                                        <SquarePen size="15" class="text-yellow-500" />
                                                        Update
                                                    </button>
                                                </li>
                                                <li>
                                                    <button @click="handleopendelete(q)" type="button" class="flex w-full items-center gap-x-2 py-2 px-4 text-gray-700 hover:bg-red-50">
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
                                    <td colspan="8">
                                        <p class="text-center font-primary text-md text-red-500 my-5">No question available</p>
                                    </td>
                                </tr>
                            </template>
                        </template>
                    </tbody>
                </table>
            </div>
        </section>

        <section class="mt-6">
            <PaginationNumber :pagination="pagination" :name="'Questions'" @next="next" @page="page" @prev="prev" />
        </section>

        <Create v-if="modalcreate" @close="modalcreate = false" @success="handlesuccesscreate" :divisions="props?.divisions" :areas="props?.areas" />
        <Update v-if="modalupdate" @close="handlecloseupdate" @success="handlesuccessupdate" :question="record" :divisions="props?.divisions" :areas="props?.areas" />
        <Delete v-if="modaldelete" @close="handleclosedelete" @success="handlesuccessdelete" :question="record" />
    </AuthenticatedLayout>
</template>

<style scoped>
/* Container utama */
:deep(.division-select) {
    width: max-content;
    min-width: 200px;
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
.zoom-enter-active,
.zoom-leave-active{
    transition:.18s;
}

.zoom-enter-from,
.zoom-leave-to{
    opacity:0;
    transform:scale(.9);
}

.zoom-enter-to,
.zoom-leave-from{
    opacity:1;
    transform:scale(1);
}

</style>