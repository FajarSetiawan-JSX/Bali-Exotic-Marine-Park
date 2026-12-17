<script setup>
import PaginationNumber from '@/Components/PaginationNumber.vue';
import vSelect from 'vue-select';
import 'vue-select/dist/vue-select.css';
import axios from 'axios';
import SelectDownload from './SelectDownload.vue';
import SearchLoad from '@/Components/SearchLoad.vue';
import LoadingPrimary from '../../LoadingPrimary.vue';
import { onBeforeUnmount, ref, watch } from 'vue';
import { eror, succes } from '@/Helper/Toast';
import { Pencil, Trash2, Info, Globe, ReceiptText } from 'lucide-vue-next';
import Update from '@/Components/Layout/Admin/Users/Update.vue';
import { formatDate } from '@/Helper/FormatDate'
import { onMounted } from 'vue';
import { Link } from '@inertiajs/vue3';
import { usePage } from '@inertiajs/vue3'
import Delete from './Delete.vue';

const userpage = usePage().props?.auth;
const props = defineProps(['divisions', 'positions']);
const filterdivision = ref('');
const openMenu = ref(null);
const search = ref('');
const datas = ref([]);
const loading = ref(false);
const toggling = ref(null);
const pagination = ref({});
const modalupdate = ref(false);
const modaldelete = ref(false);
const person = ref({});
async function getusers(page = 1) {
    try{
        loading.value = true;
        const response = await axios.get(route('user.index'),{
            params: {
                page: page,
                search: search.value,
                filter: filterdivision?.value?.nama
            }
        });
        datas.value = response?.data?.data ?? [];
        pagination.value = response?.data?.meta ?? {};
        console.log(response?.data?.data);
    }catch(error){
        eror(error?.response?.status, error?.response?.data?.message);
    }finally{
        loading.value = false;
    }
}
function next(page){
    if(page){
        getusers(page)
    }
}
function page(page){
    if(page){
        getusers(page)
    }
}
function prev(page){
    if(page){
        getusers(page)
    }
}
function handleopenupdate(data){
    if(data){
        person.value = data;
        modalupdate.value = true;
    }
}
function handlecloseupdate(){
    modalupdate.value = false;
    person.value = {}
}
function handlesuccessupdate(){
    modalupdate.value = false;
    succes('Success', `${person.value.name} data has been successfully updated.`);
    person.value = {};
    getusers();
}
function handleopendelete(data){
    if(data){
        person.value = data;
        modaldelete.value = true;
    }
}
function handleclosedelete(){
    modaldelete.value = false;
    person.value = {}
}
function handlesuccessdelete(){
    modaldelete.value = false;
    succes('Success', `${person.value.name} data has been successfully deleted.`);
    person.value = {};
    getusers();
}
watch(() => filterdivision.value, (newfilter) => {
    if(newfilter != ''){
        return getusers();
    };
    return getusers();
});
watch(() => search.value, (newfilter) => {
    setTimeout(() => {
        getusers();
    }, 1000);
}, {immediate:true});
async function toggle(record) {
    const newStatus = Number(record.status) !== 1;
    try {
        toggling.value = record.id;
        const response = await axios.patch(route('super.admin.user.status', record.id),{status: newStatus});
        record.status = newStatus;
        succes('Success', response?.data?.message);
    } catch (error) {
        eror(error?.response?.status, error?.response?.data?.message);
    } finally {
        toggling.value = null;
    }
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
    getusers();
    document.addEventListener('click', handleClickOutside);
})
onBeforeUnmount(() => {
    document.removeEventListener('click', handleClickOutside);
})
</script>

<template>
    <section class="my-3.5 relative overflow-visible bg-white">
        <div class="flex items-center justify-between flex-wrap gap-3 bg-white p-3 rounded-t-lg">
            <SearchLoad v-model="search" :placeholder="'Search name'" class="w-sm hidden md:block" />
            <div class="flex gap-x-2 items-center justify-end">
                <vSelect v-model="filterdivision" :options="props.divisions" label="nama" class="division-select" placeholder="All Division" />
                <SelectDownload v-if="userpage?.api.includes('specific.request.download.pdf.user.all') || userpage?.api.includes('specific.request.download.xlsx.user.all')" />
            </div>
        </div>
        <div class="overflow-x-auto bg-white mb-4">
            <table class="w-full text-sm text-left text-gray-500">
                <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                    <tr>
                        <th scope="col" class="px-4 py-4">No</th>
                        <th scope="col" class="px-4 py-3">Name</th>
                        <th scope="col" class="px-4 py-3">Division</th>
                        <th scope="col" class="px-4 py-3">Position</th>
                        <th scope="col" class="px-4 py-3">Joined</th>
                        <th v-if="userpage?.level == 1" scope="col" class="px-4 py-3">Active</th>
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
                        <template v-if="datas.length > 0">
                            <tr v-for="(user, index) in datas" :key="user?.id" class="border-b">
                                <th scope="row" class="px-4 py-3 font-medium text-gray-900 whitespace-nowrap">{{ (pagination.current_page - 1) * pagination.per_page + index + 1 }}</th>
                                <td class="px-4 py-3">{{ user?.name }}</td>
                                <td class="px-4 py-3">{{ user?.division ?? 'Unregistered' }}</td>
                                <td class="px-4 py-3">{{ user?.position ?? 'Unregistered' }}</td>
                                <td class="px-4 py-3">{{ formatDate(user?.join) }}</td>
                                <td v-if="userpage?.level == 1" class="px-4 py-3">
                                    <label class="relative inline-flex cursor-pointer items-center">
                                        <input
                                            type="checkbox"
                                            class="peer sr-only"
                                            :checked="Number(user.status) === 1"
                                            :disabled="toggling === user.id"
                                            @change="toggle(user)"
                                        />
                                        <div class="h-7 w-12 rounded-full bg-slate-300 transition peer-checked:bg-emerald-600 peer-disabled:opacity-50" />
                                        <div class="absolute left-1 top-1 h-5 w-5 rounded-full bg-white transition peer-checked:translate-x-5" />
                                    </label>
                                </td>
                                <td class="px-4 py-3 flex items-center justify-end [anchor-scope:--menu]">
                                    <button @click.stop="toggleMenu(user?.id)" class="[anchor-name:--menu] inline-flex items-center text-sm font-medium hover:bg-gray-100 p-1.5 text-center text-gray-500 hover:text-gray-800 rounded-lg focus:outline-none" type="button">
                                        <svg class="w-5 h-5" aria-hidden="true" fill="currentColor" viewbox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M6 10a2 2 0 11-4 0 2 2 0 014 0zM12 10a2 2 0 11-4 0 2 2 0 014 0zM16 12a2 2 0 100-4 2 2 0 000 4z" />
                                        </svg>
                                    </button>
                                    <div v-if="openMenu === user?.id" @click.stop class="fixed z-50 w-44 bg-white rounded shadow divide-y divide-gray-100 [position-anchor:--menu] [position-area:bottom_span-left] [position-try-fallbacks:flip-block]">
                                        <ul class="py-1 text-sm">
                                            <li>
                                                <Link :href="route('user.detail', user?.id)" class="flex w-full items-center gap-3 px-4 py-3 text-sm text-emerald-500 hover:bg-emerald-50">
                                                    <Info :size="16"/>
                                                    Detail
                                                </Link>
                                            </li>
                                            <li>
                                                <Link :href="route('user.contract', user?.id)" class="flex w-full items-center gap-3 px-4 py-3 text-sm text-sky-500 hover:bg-sky-50">
                                                    <ReceiptText :size="16"/>
                                                    Contract
                                                </Link>
                                            </li>
                                            <template v-if="userpage?.level == 1">
                                                <li>
                                                    <button type="button" @click="handleopenupdate(user)" class="flex w-full items-center gap-3 px-4 py-3 text-sm hover:bg-slate-50">
                                                        <Pencil :size="16"/>
                                                        Edit
                                                    </button>
                                                </li>
                                                <li>
                                                    <button type="button" @click="handleopendelete(user)" class="flex w-full items-center gap-3 px-4 py-3 text-sm text-red-500 hover:bg-red-50">
                                                        <Trash2 :size="16"/>
                                                        Delete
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
                                <td :colspan="userpage?.level == 1 ? 7 : 6">
                                    <p class="text-center font-primary tex-md text-red-500">No users available.</p>
                                </td>
                            </tr>
                        </template>
                    </template>
                </tbody>
            </table>
        </div>
    </section>

    <section class="mt-6">
        <PaginationNumber :pagination="pagination" :name="'Users'" @next="next" @page="page" @prev="prev" />
    </section>

    <Update v-if="modalupdate" :divisions="props?.divisions" :positions="props?.positions" @close="handlecloseupdate" @success="handlesuccessupdate" :user="person" />
    <Delete v-if="modaldelete" :user="person" @close="handleclosedelete" @success="handlesuccessdelete" />
</template>

<style scoped>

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