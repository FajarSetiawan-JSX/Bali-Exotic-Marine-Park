<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';
import { Building2, Plus, Package, SquarePen, Trash, Eye, ArrowLeft, X } from "lucide-vue-next";
import { onBeforeUnmount, ref, watch } from 'vue';
import { onMounted } from 'vue';
import { eror, succes } from '@/Helper/Toast';
import axios from 'axios';
import PaginationNumber from '@/Components/PaginationNumber.vue';
import LoadingPrimary from '@/Components/Layout/LoadingPrimary.vue';
import { usePage } from '@inertiajs/vue3';
import SearchAnimation from '@/Components/SearchAnimation.vue';
import { useCounter } from '@/Helper/counter';
import Create from '@/Components/Layout/General/Item/Create.vue';
import Update from '@/Components/Layout/General/Item/Update.vue';
import Delete from '@/Components/Layout/General/Item/Delete.vue';
import vSelect from 'vue-select';
import 'vue-select/dist/vue-select.css';
import Show from '@/Components/Layout/General/Item/Show.vue';

const user = usePage().props?.auth;
const props = defineProps(['total', 'divisions']);
const count = useCounter();
const search = ref('');
const filterdivision = ref('');
const category = ref('');
const modalcreate = ref(false);
const modalupdate = ref(false);
const modaldelete = ref(false);
const modaldetail = ref(false);
const loading = ref(false);
const openMenu = ref(null);
const items = ref([]);
const pagination = ref({});
const record = ref({});
async function get(page = 1) {
    try{
        loading.value = true;
        const response = await axios.get(route('general.item.index'), {
            params: {
                page: page,
                search: search.value,
                division: filterdivision.value,
                category: category.value
            }
        })
        pagination.value = response?.data?.meta ?? {}
        items.value = response?.data?.data ?? []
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
function handleopendetail(data){
    record.value = data;
    modaldetail.value = true;
}
function handleclosedetail(){
    record.value = {};
    modaldetail.value = false;
}
function handleopendelete(data){
    record.value = data;
    modaldelete.value = true;
}
function handlclosedelete(){
    modaldelete.value = false;
    record.value = {};
}

function handleopenupdate(data){
    record.value = data;
    modalupdate.value = true;
}
function handlecloseupdate(){
    record.value = {};
    modalupdate.value = false;
}

function handlesuccesscreate(data){
    modalcreate.value = false;
    items.value.unshift(data);
    succes('Success', 'The new item was successfully added.')
}
function handlesuccessupdate(){
    modalupdate.value = false;
    succes('Success', 'The item has been successfully updated.')
    record.value = {}
    get()
}
function handlesuccessdelete(){
    modaldelete.value = false;
    succes('Success', 'The item has been successfully updated.')
    record.value = {}
    get()
}
watch(search, (val) => {
    setTimeout(()=>{
        get();
    },1000)
},{ immediate: true });
watch(() => filterdivision.value, (newfilter) => {
    if(newfilter != ''){
        return get();
    };
    return get();
});
watch(() => category.value, (newcategory) => {
    if(newcategory != ''){
        return get();
    };
    return get();
});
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
    count.start(props?.total);
    document.addEventListener('click', handleClickOutside);
})
onBeforeUnmount(() => {
    document.removeEventListener('click', handleClickOutside);
})
</script>

<template>
    <Head title="Items" />
    <AuthenticatedLayout>
        <template #header>
            <h1 class="font-semibold">Items</h1>
        </template>

        <section>
            <div data-aos="fade-up" class="relative flex flex-col gap-6 overflow-hidden rounded-3xl bg-gradient-to-r from-slate-950 via-sky-900 to-sky-600 p-6 shadow-xl sm:p-10 md:flex-row md:items-center md:justify-between font-second font-second">
                <div class="pointer-events-none absolute -right-10 top-0 size-64 rounded-full border border-white/10" />
                <div class="relative grid gap-3">
                    <span v-if="user?.level == 3" data-aos="fade-right" data-aos-delay="100" class="flex w-fit items-center gap-2 rounded-full border border-white/20 bg-white/10 px-3 py-1 text-xs font-bold uppercase tracking-widest text-white">
                        <Building2 class="size-4 text-sky-400" />Division · {{ user?.division }}
                    </span>
                    <h1 data-aos="fade-up" data-aos-delay="200" class="text-xl font-bold text-white sm:text-2xl md:text-3xl">Item Management</h1>
                    <p data-aos="fade-up" data-aos-delay="300" class="text-xs text-slate-300 sm:text-sm">
                        Showing all items registered under <template v-if="user?.level == 3">the <span class="font-semibold text-sky-400">{{ user?.division }}</span></template><template v-else>all</template> division based on your access.
                    </p>
                </div>

                <div class="relative flex flex-col items-stretch gap-3 md:items-end">
                    <div data-aos="zoom-in" data-aos-delay="300" class="flex items-center gap-3 rounded-2xl border border-white/20 bg-white/15 p-4 backdrop-blur md:pr-10">
                        <span class="grid size-10 place-items-center rounded-xl bg-sky-400/30 text-sky-300">
                            <Package class="size-5" />
                        </span>
                        <div class="grid">
                            <span class="text-xs uppercase tracking-wide text-sky-100/80">Total Items</span>
                            <span class="text-xl font-bold text-white md:text-2xl">{{ count.count }}</span>
                        </div>
                    </div>
                    <button v-if="user?.api?.includes('specific.item.store')" data-aos="fade-left" data-aos-delay="400" type="button" @click="modalcreate = true" class="flex items-center justify-center gap-2 rounded-full bg-gradient-to-r from-sky-400 to-emerald-300 px-5 py-2 text-sm font-semibold text-slate-900 shadow-lg transition-all hover:brightness-110 md:w-fit duration-300">
                        <Plus class="size-4" />Add New
                    </button>
                </div>
            </div>
        </section>
        
        <section class="my-3.5 relative overflow-visible">
            <div class="flex items-center justify-between flex-wrap bg-white p-3 rounded-t-lg">
                <div class="flex items-center justify-start gap-x-3">
                    <SearchAnimation placeholder="Search name" v-model="search">
                        <template #search>
                            <svg width="18px" height="18px" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M17 17L22 22M19.5 10.75C19.5 15.5825 15.5825 19.5 10.75 19.5C5.91751 19.5 2 15.5825 2 10.75C2 5.91751 5.91751 2 10.75 2C15.5825 2 19.5 5.91751 19.5 10.75Z" stroke="#000000" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </template>

                        <template #back>
                            <ArrowLeft :size="18"/>
                        </template>
                    </SearchAnimation>
                </div>
                <template v-if="user?.level == 2 || user?.api?.includes('specific.item.store')">
                    <div class="flex items-center justify-start gap-x-3 flex-wrap">
                        <vSelect v-model="filterdivision" :options="props.divisions" label="name" class="division-select" placeholder="All Division" />
                        <vSelect
                            v-model="category"
                            :options="['Perlengkapan', 'Persediaan', 'Peralatan']"
                            class="division-select"
                            placeholder="All Category"
                        />
                    </div>
                </template>
                <template v-else>
                    <h1 class="text-sm md:text-xl font-second font-semibold">Item lists</h1>
                </template>
            </div>
            <div class="overflow-x-scroll bg-white mb-4">
                <table class="w-full text-sm text-left text-gray-500">
                    <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                        <tr>
                            <th scope="col" class="px-4 py-4">No</th>
                            <th v-if="user?.level == 2 || user?.api?.includes('specific.item.store')" scope="col" class="px-4 py-3">Division</th>
                            <th scope="col" class="px-4 py-3">Category</th>
                            <th scope="col" class="px-4 py-3">Name</th>
                            <th scope="col" class="px-4 py-3">Normal</th>
                            <th scope="col" class="px-4 py-3">Maintenance</th>
                            <th scope="col" class="px-4 py-3">Total</th>
                            <th scope="col" class="px-4 py-3">
                                <span class="sr-only">Actions</span>
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <template v-if="loading">
                            <tr>
                                <td :colspan="user?.level == 2 || user?.api?.includes('specific.item.store') ? '7' : '8'">
                                    <div class="my-5">
                                        <LoadingPrimary />
                                    </div>
                                </td>
                            </tr>
                        </template>
                        <template v-else>
                            <template v-if="items.length > 0">
                                <tr v-for="(item, index) in items" :key="item?.id" class="border-b">
                                    <th scope="row" class="px-4 py-3 font-medium text-gray-900 whitespace-nowrap">{{ (pagination.current_page - 1) * pagination.per_page + index + 1 }}</th>
                                    <td v-if="user?.level == 2 || user?.api?.includes('specific.item.store')" class="px-4 py-3">{{ item?.division }}</td>
                                    <td class="px-4 py-3">{{ item?.category }}</td>
                                    <td class="px-4 py-3">{{ item?.name }}</td>
                                    <td class="px-4 py-3">{{ item?.normal }}</td>
                                    <td class="px-4 py-3">{{ item?.maintenance }}</td>
                                    <td class="px-4 py-3">{{ item?.total }}</td>
                                    <td class="px-4 py-3 flex items-center justify-end relative">
                                        <button @click.stop="toggleMenu(item?.id)" class="inline-flex items-center text-sm font-medium hover:bg-gray-100 p-1.5 text-center text-gray-500 hover:text-gray-800 rounded-lg focus:outline-none" type="button">
                                            <svg class="w-5 h-5" aria-hidden="true" fill="currentColor" viewbox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M6 10a2 2 0 11-4 0 2 2 0 014 0zM12 10a2 2 0 11-4 0 2 2 0 014 0zM16 12a2 2 0 100-4 2 2 0 000 4z" />
                                            </svg>
                                        </button>
                                        <div v-if="openMenu === item?.id" @click.stop class="absolute right-13 bottom-0  z-[99] w-44 bg-white rounded divide-y divide-gray-100 shadow">
                                            <ul class="py-1 text-sm">
                                                <template v-if="user?.api?.includes('specific.item.update')">
                                                    <li>
                                                        <button @click="handleopendetail(item)" type="button" class="flex w-full items-center gap-x-2 py-2 px-4 text-gray-700 hover:bg-slate-50">
                                                            <Eye size="15" class="text-slate-500" />
                                                            Detail
                                                        </button>
                                                    </li>
                                                    <li>
                                                        <button @click="handleopenupdate(item)" type="button" class="flex w-full items-center gap-x-2 py-2 px-4 text-gray-700 hover:bg-yellow-50">
                                                            <SquarePen size="15" class="text-yellow-500" />
                                                            Update
                                                        </button>
                                                    </li>
                                                    <li>
                                                        <button @click="handleopendelete(item)" type="button" class="flex w-full items-center gap-x-2 py-2 px-4 text-gray-700 hover:bg-red-50">
                                                            <Trash size="15" class="text-red-500" />
                                                            Delete
                                                        </button>
                                                    </li>
                                                </template>
                                                <template v-else>
                                                    <li>
                                                        <button @click="handleopendetail(item)" type="button" class="flex w-full items-center gap-x-2 py-2 px-4 text-gray-700 hover:bg-slate-50">
                                                            <Eye size="15" class="text-slate-500" />
                                                            Detail
                                                        </button>
                                                    </li>
                                                </template>
                                            </ul>
                                        </div>
                                    </td>
                                </tr>
                            </template>
                            <template v-else>
                                <tr>
                                    <td :colspan="user?.level == 2 || user?.api?.includes('specific.item.store') ? '7' : '8'">
                                        <p class="text-center font-primary text-md text-red-500 my-5">No items available</p>
                                    </td>
                                </tr>
                            </template>
                        </template>
                    </tbody>
                </table>
            </div>
        </section>
        
        <section class="mt-6">
            <PaginationNumber :pagination="pagination" :name="'Items'" @next="next" @page="page" @prev="prev" />
        </section>

        <Create v-if="modalcreate" @close="modalcreate = false" @success="handlesuccesscreate" :divisions="props?.divisions" />
        <Update v-if="modalupdate" :item="record" @close="handlecloseupdate" @success="handlesuccessupdate" :divisions="props?.divisions" />
        <Delete v-if="modaldelete" :item="record" @close="handlclosedelete" @success="handlesuccessdelete" />
        <Show v-if="modaldetail" :item="record" @close="handleclosedetail" />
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