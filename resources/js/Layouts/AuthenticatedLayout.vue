<script setup>
import { ref, onMounted, onUnmounted } from "vue";
import { Logs, Bell, CircleChevronUp, ChevronRight, LoaderCircle } from "lucide-vue-next";
import NavButton from "@/Components/Layout/Admin/NavButton.vue";
import DropdownLink from "@/Components/DropdownLink.vue";
import { Link, usePage } from "@inertiajs/vue3";
import { computed } from "vue";
import axios from 'axios';
import { eror, succes } from '@/Helper/Toast';

const user = usePage().props?.auth;
let polling = null;
const sidebar = ref(false);
const showset = ref(false);
const loadingall = ref(false);
const loading = ref(false);
const id = ref([]);
const openSidebar = () => {
    sidebar.value = true;
};

const closeSidebar = () => {
    sidebar.value = false;
};

const resize = () => {
    if (window.innerWidth >= 1024) {
        sidebar.value = false;
    }
};
const showNotifications = ref(false);
const notifications = ref([]);
async function get() {
    try{
        const response = await axios.get(route('general.notification.index.unread', user?.user?.id));
        notifications.value = (response?.data?.data ?? []).filter(n => {
            if(n.level === user?.level && n.division != user?.division && n.position !== 'Admin HRD') return false;
            if(n.level === 2 && n.name != user?.supervisor) return false;
            if (n.name === user?.user?.name) return false;
            if (n.target?.length > 0) {
                return n.target.some(t => t.position?.name === user?.position);
            }
            return true;
        })
        .map(n => ({
            ...n,
            read: false
        }));
    }catch(error){
        eror(error?.response?.status, error?.response?.data?.message);
    }
}
async function read() {
    try{
        const response = await axios.post(route('specific.notification.read'), {
            id: id.value
        });
        response?.data?.data?.forEach(element => {
            setreaddone(element)
        });
        notifications.value = notifications.value.filter(item => item.read == false);
    }catch(error){
        eror(error?.response?.status, error?.response?.data?.message);
    }finally{
        loadingall.value = false;
        loading.value = false;
    }
}
async function getready() {
    try{
        const response = await axios.get(route('specific.request.download.ready'));
        const uploadJobs = new Set(JSON.parse(localStorage.getItem('upload') || '[]').map(String));
        const pendingDownloads = JSON.parse(localStorage.getItem('download') || '[]')
            .filter(id => !uploadJobs.has(String(id)));
        const readyDownloads = response?.data?.data ?? [];
        const jobs = [...new Set([...pendingDownloads, ...readyDownloads].map(String))];
        localStorage.setItem('download', JSON.stringify(jobs));
    }catch(error){
        console.log(error);
        eror(error?.response?.status, error?.response?.data?.message);
    }
}
function removeDownloadJob(id) {
    const jobs = JSON.parse(localStorage.getItem('download') || '[]')
        .filter(item => String(item) !== String(id));
    localStorage.setItem('download', JSON.stringify(jobs));
}
async function download(id) {
    try{
        const response = await axios.get(route('specific.download.file', id),{
            responseType: 'blob'
        });
        const url = URL.createObjectURL(response.data);
        const link = document.createElement('a');
        link.href = url;
        link.download = `download-${id}`;
        link.click();
        URL.revokeObjectURL(url);
        removeDownloadJob(id);
    }catch(error){
        if(error?.response?.status === 404){
            removeDownloadJob(id);
        }
        eror(error?.response?.status, error?.response?.data?.message);
    }
}
const unreadCount = computed(() =>
    notifications.value.filter(item => !item.read).length
);

const markAllAsRead = async() => {
    notifications.value.map(item => id.value.push(item?.id));
    loadingall.value = true;
    await read();
    id.value = [];
};
const markAsRead = async(notif) => {
    id.value.push(notif?.id);
    loading.value = notif?.id;
    await read();
    id.value = [];
};
const setreaddone = (id)=>{
    const data = notifications.value.find(item => {
        return item.id == id
    })
    if(data){
        data.read = true;
    }
}
const toggleNotifications = () => {
    showNotifications.value = !showNotifications.value;
};

const closeNotifications = (event) => {
    if (!event.target.closest("[data-notification-popup]")) {
        showNotifications.value = false;
    }
};
onMounted(() => {
    if(!localStorage.getItem('download')){
        localStorage.setItem('download', JSON.stringify([]));
    }
    get();
    if(user?.api?.includes('specific.request.download.ready')){
        getready();
    }
    polling = setInterval(() => {
        get();
        if(user?.api?.includes('specific.request.download.ready')){
            let id = localStorage.getItem('download');
            if(id && JSON.parse(id).length > 0){
                JSON.parse(id).forEach(element => {
                    download(element);
                });
            } 
        }
    }, 30000);

    window.addEventListener("click", closeNotifications);
    window.addEventListener("resize", resize);
});

onUnmounted(() => {
    clearInterval(polling)
    window.removeEventListener("click", closeNotifications);
    window.removeEventListener("resize", resize);
});
</script>

<template>
    <div class="fixed inset-0 flex overflow-hidden bg-[#F4F7FC]">
        <Transition enter-active-class="transition duration-300" enter-from-class="opacity-0" enter-to-class="opacity-100" leave-active-class="transition duration-300" leave-from-class="opacity-100" leave-to-class="opacity-0">
            <div v-if="sidebar" @click="closeSidebar" class="fixed inset-0 z-40 bg-black/50 backdrop-blur-sm lg:hidden"/>
        </Transition>
        <aside :class="[ sidebar ? 'translate-x-0' : '-translate-x-full', 'fixed inset-y-0 left-0 z-50 w-[308px] bg-[#06192E] border-r border-white/5 flex flex-col transition-transform duration-300 lg:translate-x-0 lg:static lg:flex']">
            <div class="flex h-24 items-center border-b border-white/5 px-7">
                <div class="w-14 h-14 bg-contain bg-no-repeat bg-white bg-center rounded-lg" style="background-image: url('/lumba.png');">

                </div>
                <div class="ml-4">
                    <h1 class="text-[23px] font-bold font-exotic1 leading-none text-white">
                        Bali Exotic
                    </h1>
                    <p class="mt-1 text-[10px] font-semibold font-exotic2 uppercase tracking-[4px] text-cyan-400">
                        Marine PARK
                    </p>
                </div>
            </div>
            <div class="sidebar-scroll flex-1 overflow-y-auto px-5 py-6">
                <p class="mb-4 text-[11px] font-semibold uppercase tracking-[3px] text-[#71839A]">
                    Overview
                </p>
                <NavButton :href="route('dashboard')" :class="route().current('dashboard') ? 'bg-[#0B3A63] text-[#39BEFF] shadow-lg shadow-cyan-500/10' : 'text-[#AEBBC9] transition hover:bg-[#0B2E4B] hover:text-white'" class="relative flex justify-between h-12 w-full items-center rounded-xl  px-4 font-semibold mb-4">
                    <div class="flex items-center gap-x-1.5">
                        <svg class="fill-current" width="18px" height="18px" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-width="2" d="M4 5a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v5a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V5ZM14 5a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2a1 1 0 0 1-1 1h-4a1 1 0 0 1-1-1V5ZM4 16a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v3a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1v-3ZM14 13a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v6a1 1 0 0 1-1 1h-4a1 1 0 0 1-1-1v-6Z"/>
                        </svg>
                        Dashboard
                    </div>
                    <div v-if="route().current('dashboard')" class="absolute right-5 h-2 w-2 rounded-full bg-cyan-400"/>
                </NavButton>
                <NavButton v-if="user?.web?.includes('specific.notification')" :href="route('specific.notification')" :class="route().current('specific.notification') ? 'bg-[#0B3A63] text-[#39BEFF] shadow-lg shadow-cyan-500/10' : 'text-[#AEBBC9] transition hover:bg-[#0B2E4B] hover:text-white'" class="relative flex justify-between h-12 w-full items-center rounded-xl  px-4 font-semibold mb-4">
                    <div class="flex items-center gap-x-1.5">
                        <svg class="fill-current" width="18px" height="18px" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M10.146 3.248a2 2 0 0 1 3.708 0A7.003 7.003 0 0 1 19 10v4.697l1.832 2.748A1 1 0 0 1 20 19h-4.535a3.501 3.501 0 0 1-6.93 0H4a1 1 0 0 1-.832-1.555L5 14.697V10c0-3.224 2.18-5.94 5.146-6.752zM10.586 19a1.5 1.5 0 0 0 2.829 0h-2.83zM12 5a5 5 0 0 0-5 5v5a1 1 0 0 1-.168.555L5.869 17H18.13l-.963-1.445A1 1 0 0 1 17 15v-5a5 5 0 0 0-5-5z"/></svg>
                        Notification
                    </div>
                    <div v-if="route().current('specific.notification')" class="absolute right-5 h-2 w-2 rounded-full bg-cyan-400"/>
                </NavButton>
                <NavButton v-if="user?.web?.includes('item') && user?.level != 1" :href="route('item')" :class="route().current('item') ? 'bg-[#0B3A63] text-[#39BEFF] shadow-lg shadow-cyan-500/10' : 'text-[#AEBBC9] transition hover:bg-[#0B2E4B] hover:text-white'" class="relative flex justify-between h-12 w-full items-center rounded-xl  px-4 font-semibold mb-4">
                    <div class="flex items-center gap-x-1.5">
                        <svg class="fill-current" width="18px" height="18px" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100" xml:space="preserve">
                            <g>
                                <g>
                                    <path d="M22,66h5c1.1,0,2-0.9,2-2V33c0-1.1-0.9-2-2-2h-5c-1.1,0-2,0.9-2,2v31C20,65.1,20.9,66,22,66z"/>
                                </g>
                                <g>
                                    <path d="M78,31h-5c-1.1,0-2,0.9-2,2v31c0,1.1,0.9,2,2,2h5c1.1,0,2-0.9,2-2V33C80,31.9,79.1,31,78,31z"/>
                                </g>
                                <g>
                                    <path d="M53,66c1.1,0,2-0.9,2-2V33c0-1.1-0.9-2-2-2h-6c-1.1,0-2,0.9-2,2v31c0,1.1,0.9,2,2,2H53z"/>
                                </g>
                                <g>
                                    <path d="M65,66c1.1,0,2-0.9,2-2V33c0-1.1-0.9-2-2-2h-2c-1.1,0-2,0.9-2,2v31c0,1.1,0.9,2,2,2H65z"/>
                                </g>
                                <g>
                                    <path d="M39,66c1.1,0,2-0.9,2-2V33c0-1.1-0.9-2-2-2h-2c-1.1,0-2,0.9-2,2v31c0,1.1,0.9,2,2,2H39z"/>
                                </g>
                                <g>
                                    <path d="M78,72H22c-1.1,0-2,0.9-2,2v2c0,1.1,0.9,2,2,2h56c1.1,0,2-0.9,2-2v-2C80,72.9,79.1,72,78,72z"/>
                                </g>
                                <g>
                                    <path d="M78,20H22c-1.1,0-2,0.9-2,2v2c0,1.1,0.9,2,2,2h56c1.1,0,2-0.9,2-2v-2C80,20.9,79.1,20,78,20z"/>
                                </g>
                            </g>
                        </svg>
                        Item
                    </div>
                    <div v-if="route().current('item')" class="absolute right-5 h-2 w-2 rounded-full bg-cyan-400"/>
                </NavButton>
                <template v-if="user?.level == 1">
                    <div class="mt-8">
                        <p class="mb-4 text-[11px] font-semibold uppercase tracking-[3px] text-[#71839A]">
                            Master Data
                        </p>
                        <NavButton :href="route('super.admin.user')" :class="route().current('super.admin.user') ? 'bg-[#0B3A63] text-[#39BEFF] shadow-lg shadow-cyan-500/10' : 'text-[#AEBBC9] transition hover:bg-[#0B2E4B] hover:text-white'" class="relative flex justify-between h-12 w-full items-center rounded-xl  px-4 font-semibold mb-4">
                            <div class="flex items-center gap-x-1.5">
                                <svg class="fill-current" width="18px" height="18px" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M10 4a4 4 0 1 0 0 8 4 4 0 0 0 0-8zM4 8a6 6 0 1 1 12 0A6 6 0 0 1 4 8zm12.828-4.243a1 1 0 0 1 1.415 0 6 6 0 0 1 0 8.486 1 1 0 1 1-1.415-1.415 4 4 0 0 0 0-5.656 1 1 0 0 1 0-1.415zm.702 13a1 1 0 0 1 1.212-.727c1.328.332 2.169 1.18 2.652 2.148.468.935.606 1.98.606 2.822a1 1 0 1 1-2 0c0-.657-.112-1.363-.394-1.928-.267-.533-.677-.934-1.349-1.102a1 1 0 0 1-.727-1.212zM6.5 18C5.24 18 4 19.213 4 21a1 1 0 1 1-2 0c0-2.632 1.893-5 4.5-5h7c2.607 0 4.5 2.368 4.5 5a1 1 0 1 1-2 0c0-1.787-1.24-3-2.5-3h-7z"/></svg>
                                Users
                            </div>
                            <div v-if="route().current('super.admin.user')" class="absolute right-5 h-2 w-2 rounded-full bg-cyan-400"/>
                        </NavButton>
                        <NavButton :href="route('super.admin.contract')" :class="route().current('super.admin.contract') ? 'bg-[#0B3A63] text-[#39BEFF] shadow-lg shadow-cyan-500/10' : 'text-[#AEBBC9] transition hover:bg-[#0B2E4B] hover:text-white'" class="relative flex justify-between h-12 w-full items-center rounded-xl  px-4 font-semibold mb-4">
                            <div class="flex items-center gap-x-1.5">
                                <svg class="fill-current" width="18px" height="18px" viewBox="0 0 15 15" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M4.5 7H4V8H4.5V7ZM10.5 8H11V7H10.5V8ZM4.5 4H4V5H4.5V4ZM6.5 5H7V4H6.5V5ZM10.5 0.5L10.8536 0.146447L10.7071 0H10.5V0.5ZM13.5 3.5H14V3.29289L13.8536 3.14645L13.5 3.5ZM8 11L7.64645 11.3536L8 11ZM7.5 11.5L7.72361 11.9472L7.76393 11.9271L7.8 11.9L7.5 11.5ZM4.5 8H10.5V7H4.5V8ZM4.5 5H6.5V4H4.5V5ZM12.5 14H2.5V15H12.5V14ZM2 13.5V1.5H1V13.5H2ZM2.5 1H10.5V0H2.5V1ZM13 3.5V13.5H14V3.5H13ZM10.1464 0.853553L13.1464 3.85355L13.8536 3.14645L10.8536 0.146447L10.1464 0.853553ZM2.5 14C2.22386 14 2 13.7761 2 13.5H1C1 14.3284 1.67157 15 2.5 15V14ZM12.5 15C13.3284 15 14 14.3284 14 13.5H13C13 13.7761 12.7761 14 12.5 14V15ZM2 1.5C2 1.22386 2.22386 1 2.5 1V0C1.67157 0 1 0.671574 1 1.5H2ZM5.47434 11.6581C5.58548 11.3247 5.90087 11.0164 6.30473 10.9079C6.68131 10.8067 7.16602 10.8731 7.64645 11.3536L8.35355 10.6464C7.63399 9.92688 6.78536 9.74329 6.04527 9.94212C5.33246 10.1336 4.74785 10.6753 4.52566 11.3419L5.47434 11.6581ZM7.64645 11.3536C7.67908 11.3862 7.70467 11.4154 7.72459 11.4411L8.51426 10.8275C8.46608 10.7655 8.41233 10.7052 8.35355 10.6464L7.64645 11.3536ZM7.72459 11.4411C7.80288 11.5418 7.78541 11.5732 7.78796 11.5516C7.78967 11.537 7.7944 11.5596 7.73425 11.6143C7.67364 11.6694 7.57537 11.7298 7.4445 11.7829C7.31632 11.835 7.17676 11.8719 7.05043 11.891C6.91689 11.9112 6.83111 11.9066 6.80034 11.9005C6.78307 11.8971 6.81823 11.9001 6.86923 11.9376C6.93399 11.9852 7.01512 12.0856 7.02157 12.2302C7.02428 12.2912 7.01204 12.3388 7.00112 12.3682C6.99048 12.3968 6.97957 12.4125 6.978 12.4147C6.97644 12.4169 6.99299 12.3942 7.05032 12.3478C7.16415 12.2558 7.37375 12.1221 7.72361 11.9472L7.27639 11.0528C6.8991 11.2414 6.61656 11.4126 6.42161 11.5702C6.32456 11.6487 6.23256 11.737 6.16185 11.8368C6.09446 11.932 6.01405 12.0838 6.02256 12.2747C6.03219 12.4908 6.14944 12.6496 6.27681 12.7433C6.39042 12.8268 6.51467 12.8634 6.60653 12.8815C6.79402 12.9186 7.00664 12.909 7.20002 12.8798C7.58043 12.8222 8.07231 12.6585 8.40702 12.3541C8.58139 12.1955 8.74593 11.9674 8.78111 11.6684C8.81713 11.3623 8.70679 11.0753 8.51426 10.8275L7.72459 11.4411ZM7.8 11.9C7.98368 11.7622 8.1564 11.6631 8.31798 11.5932L7.92087 10.6754C7.68075 10.7793 7.44051 10.9196 7.2 11.1L7.8 11.9ZM8.31798 11.5932C8.96891 11.3115 9.54926 11.4604 10.1444 11.7438C10.2938 11.815 10.4398 11.8926 10.5877 11.9726C10.7318 12.0506 10.884 12.1345 11.0288 12.2078C11.3038 12.347 11.6465 12.5 12 12.5V11.5C11.9065 11.5 11.7523 11.4532 11.4804 11.3156C11.3518 11.2505 11.2181 11.1768 11.0638 11.0932C10.9132 11.0117 10.7483 10.9238 10.5744 10.841C9.876 10.5084 8.96304 10.2245 7.92087 10.6754L8.31798 11.5932Z"/>
                                </svg>
                                Contract
                            </div>
                            <div v-if="route().current('super.admin.contract')" class="absolute right-5 h-2 w-2 rounded-full bg-cyan-400"/>
                        </NavButton>
                        <NavButton :href="route('super.admin.division')" :class="route().current('super.admin.division') ? 'bg-[#0B3A63] text-[#39BEFF] shadow-lg shadow-cyan-500/10' : 'text-[#AEBBC9] transition hover:bg-[#0B2E4B] hover:text-white'" class="relative flex justify-between h-12 w-full items-center rounded-xl  px-4 font-semibold mb-4">
                            <div class="flex items-center gap-x-1.5">
                                <svg class="fill-current" width="18px" height="18px" viewBox="-0.15 0 33.41 33.41" xmlns="http://www.w3.org/2000/svg">
                                    <g transform="translate(-160.123 -641.343)">
                                        <path d="M176.373,650.843a4.75,4.75,0,1,1,4.75-4.75A4.755,4.755,0,0,1,176.373,650.843Zm0-7.5a2.75,2.75,0,1,0,2.75,2.75A2.752,2.752,0,0,0,176.373,643.343Z"/>
                                        <path d="M164.873,674.753a4.75,4.75,0,1,1,4.75-4.75A4.755,4.755,0,0,1,164.873,674.753Zm0-7.5a2.75,2.75,0,1,0,2.75,2.75A2.752,2.752,0,0,0,164.873,667.253Z"/>
                                        <path d="M188.482,674.753a4.75,4.75,0,1,1,4.75-4.75A4.756,4.756,0,0,1,188.482,674.753Zm0-7.5a2.75,2.75,0,1,0,2.75,2.75A2.752,2.752,0,0,0,188.482,667.253Z"/>
                                        <path d="M166.487,667.622a.989.989,0,0,1-.431-.1,1,1,0,0,1-.47-1.334l8.223-17.171a1,1,0,0,1,1.8.864l-8.224,17.17A1,1,0,0,1,166.487,667.622Z"/>
                                        <path d="M186.869,667.622a1,1,0,0,1-.9-.557l-8.495-17.171a1,1,0,1,1,1.793-.886l8.5,17.17a1,1,0,0,1-.453,1.34A.988.988,0,0,1,186.869,667.622Z"/>
                                        <path d="M184.732,671H168.623a1,1,0,0,1,0-2h16.109a1,1,0,0,1,0,2Z"/>
                                    </g>
                                </svg>
                                Division
                            </div>
                            <div v-if="route().current('super.admin.division')" class="absolute right-5 h-2 w-2 rounded-full bg-cyan-400"/>
                        </NavButton>
                        <NavButton :href="route('super.admin.area')" :class="route().current('super.admin.area') ? 'bg-[#0B3A63] text-[#39BEFF] shadow-lg shadow-cyan-500/10' : 'text-[#AEBBC9] transition hover:bg-[#0B2E4B] hover:text-white'" class="relative flex justify-between h-12 w-full items-center rounded-xl  px-4 font-semibold mb-4">
                            <div class="flex items-center gap-x-1.5">
                                <svg class="fill-current" width="18px" height="18px" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" fill="none"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 16.016c1.245.529 2 1.223 2 1.984 0 1.657-3.582 3-8 3s-8-1.343-8-3c0-.76.755-1.456 2-1.984"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8.444C17 11.537 12 17 12 17s-5-5.463-5-8.556C7 5.352 9.239 3 12 3s5 2.352 5 5.444z"/><circle cx="12" cy="8" r="1" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"/></svg>
                                Area
                            </div>
                            <div v-if="route().current('super.admin.area')" class="absolute right-5 h-2 w-2 rounded-full bg-cyan-400"/>
                        </NavButton>
                        <NavButton :href="route('super.admin.supplier')" :class="route().current('super.admin.supplier') ? 'bg-[#0B3A63] text-[#39BEFF] shadow-lg shadow-cyan-500/10' : 'text-[#AEBBC9] transition hover:bg-[#0B2E4B] hover:text-white'" class="relative flex justify-between h-12 w-full items-center rounded-xl  px-4 font-semibold mb-4">
                            <div class="flex items-center gap-x-1.5">
                                <svg class="fill-current" width="18px" height="18px" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M20.929,1.629A1,1,0,0,0,20,1H4a1,1,0,0,0-.929.629C1.04,6.778,1.022,6.589,1.008,6.961,1.007,6.975,1,6.986,1,7V22a1,1,0,0,0,1,1H22a1,1,0,0,0,1-1V7C23,6.539,22.5,5.7,20.929,1.629ZM4.677,3H19.323l1.2,3H3.477ZM21,21H3V8H21ZM11,15.5H9v-2h2v-2h2v2h2v2H13v2H11Z"/></svg>
                                Supplier
                            </div>
                            <div v-if="route().current('super.admin.supplier')" class="absolute right-5 h-2 w-2 rounded-full bg-cyan-400"/>
                        </NavButton>
                        <NavButton :href="route('super.admin.question')" :class="route().current('super.admin.question') ? 'bg-[#0B3A63] text-[#39BEFF] shadow-lg shadow-cyan-500/10' : 'text-[#AEBBC9] transition hover:bg-[#0B2E4B] hover:text-white'" class="relative flex justify-between h-12 w-full items-center rounded-xl  px-4 font-semibold mb-4">
                            <div class="flex items-center gap-x-1.5">
                                <svg class="fill-current" width="18px" height="18px" viewBox="0 0 16 16" xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd" d="M8,16 C3.58172,16 0,12.4183 0,8 C0,3.58172 3.58172,0 8,0 C12.4183,0 16,3.58172 16,8 C16,12.4183 12.4183,16 8,16 Z M4.4325,6.19122 C4.4325,5.7729 4.57483,5.34907 4.8595,4.91974 C5.14417,4.49041 5.5595,4.13484 6.1055,3.85303 C6.6515,3.57121 7.28848,3.43033 8.01648,3.43033 C8.69315,3.43033 9.2905,3.54811 9.8085,3.78369 C10.3265,4.01927 10.7267,4.33961 11.009,4.74472 C11.2913,5.14983 11.4325,5.59017 11.4325,6.06573 C11.4325,6.44002 11.352,6.76805 11.191,7.04987 C11.03,7.33168 10.8387,7.57497 10.617,7.77972 C10.3953,7.98448 9.9975,8.32904 9.42349,8.81342 C9.26483,8.94992 9.13766,9.06989 9.04199,9.17337 C8.94633,9.27685 8.87516,9.37153 8.82849,9.4574 C8.4428,10.3468 6.77018,10.2464 7.0925,9.00165 C7.21383,8.73084 7.37483,8.49306 7.5755,8.2883 C7.77617,8.08354 8.04681,7.84026 8.38748,7.55844 C8.68615,7.31185 8.902,7.12583 9.035,7.00034 C9.168,6.87484 9.28,6.73502 9.371,6.5809 C9.462,6.42678 9.50748,6.25946 9.50748,6.07892 C9.50748,5.72665 9.36867,5.42944 9.091,5.18726 C8.81334,4.94507 8.45515,4.82397 8.01648,4.82397 C7.50314,4.82397 7.12514,4.94616 6.88248,5.19055 C6.63981,5.43494 6.43448,5.79491 6.26648,6.27048 C6.10781,6.76806 5.80683,7.01685 5.36349,7.01685 C5.10216,7.01685 4.88166,6.92988 4.702,6.75595 C4.52233,6.58202 4.4325,6.39378 4.4325,6.19122 Z M8,13 C7.44771,13 7,12.5523 7,12 C7,11.4477 7.44771,11 8,11 C8.55229,11 9,11.4477 9,12 C9,12.5523 8.55229,13 8,13 Z"/>
                                </svg>
                                Question
                            </div>
                            <div v-if="route().current('super.admin.question')" class="absolute right-5 h-2 w-2 rounded-full bg-cyan-400"/>
                        </NavButton>
                        <NavButton :href="route('super.admin.booking.methode')" :class="route().current('super.admin.booking.methode') ? 'bg-[#0B3A63] text-[#39BEFF] shadow-lg shadow-cyan-500/10' : 'text-[#AEBBC9] transition hover:bg-[#0B2E4B] hover:text-white'" class="relative flex justify-between h-12 w-full items-center rounded-xl  px-4 font-semibold mb-4">
                            <div class="flex items-center gap-x-1.5">
                                <svg class="fill-current" width="18px" height="18px" viewBox="0 0 16 16" xmlns="http://www.w3.org/2000/svg"><path d="M13.51 4l-5-3h-1l-5 3-.49.86v6l.49.85 5 3h1l5-3 .49-.85v-6L13.51 4zm-6 9.56l-4.5-2.7V5.7l4.5 2.45v5.41zM3.27 4.7l4.74-2.84 4.74 2.84-4.74 2.59L3.27 4.7zm9.74 6.16l-4.5 2.7V8.15l4.5-2.45v5.16z"/></svg>
                                Booking Methode
                            </div>
                            <div v-if="route().current('super.admin.booking.methode')" class="absolute right-5 h-2 w-2 rounded-full bg-cyan-400"/>
                        </NavButton>
                        <NavButton :href="route('super.admin.program.category')" :class="route().current('super.admin.program.category') ? 'bg-[#0B3A63] text-[#39BEFF] shadow-lg shadow-cyan-500/10' : 'text-[#AEBBC9] transition hover:bg-[#0B2E4B] hover:text-white'" class="relative flex justify-between h-12 w-full items-center rounded-xl  px-4 font-semibold mb-4">
                            <div class="flex items-center gap-x-1.5">
                                <svg class="fill-current" width="18px" height="18px" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path d="M8.92993 2L8.95993 3.53003C8.97993 4.34003 9.64993 5 10.4599 5H13.4799C14.3099 5 14.9799 4.32 14.9799 3.5V2" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M17 17L15 19L17 21" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M20 17L22 19L20 21" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M13 22H8C4.5 22 3 20 3 17V7C3 4 4.5 2 8 2H16C19.5 2 21 4 21 7V14" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                                Program
                            </div>
                            <div v-if="route().current('super.admin.program.category')" class="absolute right-5 h-2 w-2 rounded-full bg-cyan-400"/>
                        </NavButton>
                        <NavButton :href="route('super.admin.pool')" :class="route().current('super.admin.pool') ? 'bg-[#0B3A63] text-[#39BEFF] shadow-lg shadow-cyan-500/10' : 'text-[#AEBBC9] transition hover:bg-[#0B2E4B] hover:text-white'" class="relative flex justify-between h-12 w-full items-center rounded-xl  px-4 font-semibold mb-4">
                            <div class="flex items-center gap-x-1.5">
                                <svg class="fill-current" width="18px" height="18px" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <title/>
                                    <g data-name="Layer 2" id="Layer_2">
                                    <path d="M18,18V5a3,3,0,0,0-3-3,3,3,0,0,0-3,3V6h2V5a1,1,0,0,1,1-1,1,1,0,0,1,.71.31A1,1,0,0,1,16,5V7H8V5a2.92,2.92,0,0,0-.87-2.11A2.94,2.94,0,0,0,5,2,3,3,0,0,0,2,5V6H4V5A1,1,0,0,1,5,4a1,1,0,0,1,.71.31A1,1,0,0,1,6,5V20H6c-.56,0-.8-.22-1.29-.71A3.56,3.56,0,0,0,2,18v2c.56,0,.8.22,1.29.71A3.56,3.56,0,0,0,6,22,3.56,3.56,0,0,0,8.7,20.71c.49-.49.73-.71,1.29-.71s.8.22,1.29.71a3.48,3.48,0,0,0,5.42,0c.49-.49.73-.71,1.3-.71s.8.22,1.29.71A3.57,3.57,0,0,0,22,22V20c-.56,0-.8-.22-1.29-.71A3.57,3.57,0,0,0,18,18Zm-2-3H8V13h8Zm0-6v2H8V9ZM14,20c-.56,0-.8-.22-1.29-.71A3.56,3.56,0,0,0,10,18a3.2,3.2,0,0,0-2,.65V17h8v1.65a6.48,6.48,0,0,0-.71.64C14.79,19.78,14.55,20,14,20Z"/>
                                    </g>
                                </svg>
                                Pool
                            </div>
                            <div v-if="route().current('super.admin.pool')" class="absolute right-5 h-2 w-2 rounded-full bg-cyan-400"/>
                        </NavButton>
                        <NavButton :href="route('super.admin.mamal')" :class="route().current('super.admin.mamal') ? 'bg-[#0B3A63] text-[#39BEFF] shadow-lg shadow-cyan-500/10' : 'text-[#AEBBC9] transition hover:bg-[#0B2E4B] hover:text-white'" class="relative flex justify-between h-12 w-full items-center rounded-xl  px-4 font-semibold mb-4">
                            <div class="flex items-center gap-x-1.5">
                                <svg class="fill-current" width="18px" height="18px" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 52 52" enable-background="new 0 0 52 52" xml:space="preserve">
                                <path d="M17.3890829,4.60305058 C20.0880643,3.58920045 22.95837,3.08227539 26,3.08227539 C29.04163,3.08227539 31.9119357,3.58920045 34.6109171,4.60305058 C35.4598238,3.05190158 37.1070695,2 39,2 C41.7614237,2 44,4.23857625 44,7 C44,7.82153519 43.8018664,8.5967938 43.4507773,9.28059773 C44.6893037,10.3202506 45.5390445,13.5600514 46,19 C46.3942871,22.0083008 48.9873047,31.0666504 49,33 C49.0522637,40.9591521 41.385597,46.6258188 26,50 C10.6666667,46.7063802 3,41.0397135 3,33 C3.04736328,30.9470215 5.49975586,22.1008301 6,19 C6.60252733,13.7112015 7.47002244,10.5050274 8.60248532,9.38147786 C8.21823697,8.67344093 8,7.86220645 8,7 C8,4.23857625 10.2385763,2 13,2 C14.8929305,2 16.5401762,3.05190158 17.3890829,4.60305058 Z M20.9679344,22.6949428 C19.2115289,23.2457145 18.0577532,24.92405 18.1725751,26.7612016 L18.563352,33.013632 C18.8087908,36.9406527 22.0653168,40 26,40 C29.9346832,40 33.1912092,36.9406527 33.436648,33.013632 L33.8190397,26.8953652 C33.93443,25.0491197 32.7688091,23.3645882 31.0003642,22.821873 C29.2149747,22.2739577 27.4300226,22 25.6455078,22 C24.0045692,22 22.4453781,22.2316476 20.9679344,22.6949428 Z M36,23 C37.6568542,23 39,21.209139 39,19 C39,16.790861 37.6568542,15 36,15 C34.3431458,15 33,16.790861 33,19 C33,21.209139 34.3431458,23 36,23 Z M16,23 C17.6568542,23 19,21.209139 19,19 C19,16.790861 17.6568542,15 16,15 C14.3431458,15 13,16.790861 13,19 C13,21.209139 14.3431458,23 16,23 Z M29.0736299,27.7089195 C27.3059198,29.7387833 24.4498682,29.7306529 22.7268765,27.6908335 C21.0039682,25.6510141 22.4503068,23.9901712 25.9410086,24.0000438 C29.4317105,24.0099164 30.8413399,25.6788897 29.0736299,27.7089195 Z"/>
                                </svg>
                                Mammal
                            </div>
                            <div v-if="route().current('super.admin.mamal')" class="absolute right-5 h-2 w-2 rounded-full bg-cyan-400"/>
                        </NavButton>
                        <NavButton v-if="user?.web?.includes('item')" :href="route('item')" :class="route().current('item') ? 'bg-[#0B3A63] text-[#39BEFF] shadow-lg shadow-cyan-500/10' : 'text-[#AEBBC9] transition hover:bg-[#0B2E4B] hover:text-white'" class="relative flex justify-between h-12 w-full items-center rounded-xl  px-4 font-semibold mb-4">
                            <div class="flex items-center gap-x-1.5">
                                <svg class="fill-current" width="18px" height="18px" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100" xml:space="preserve">
                                    <g>
                                        <g>
                                            <path d="M22,66h5c1.1,0,2-0.9,2-2V33c0-1.1-0.9-2-2-2h-5c-1.1,0-2,0.9-2,2v31C20,65.1,20.9,66,22,66z"/>
                                        </g>
                                        <g>
                                            <path d="M78,31h-5c-1.1,0-2,0.9-2,2v31c0,1.1,0.9,2,2,2h5c1.1,0,2-0.9,2-2V33C80,31.9,79.1,31,78,31z"/>
                                        </g>
                                        <g>
                                            <path d="M53,66c1.1,0,2-0.9,2-2V33c0-1.1-0.9-2-2-2h-6c-1.1,0-2,0.9-2,2v31c0,1.1,0.9,2,2,2H53z"/>
                                        </g>
                                        <g>
                                            <path d="M65,66c1.1,0,2-0.9,2-2V33c0-1.1-0.9-2-2-2h-2c-1.1,0-2,0.9-2,2v31c0,1.1,0.9,2,2,2H65z"/>
                                        </g>
                                        <g>
                                            <path d="M39,66c1.1,0,2-0.9,2-2V33c0-1.1-0.9-2-2-2h-2c-1.1,0-2,0.9-2,2v31c0,1.1,0.9,2,2,2H39z"/>
                                        </g>
                                        <g>
                                            <path d="M78,72H22c-1.1,0-2,0.9-2,2v2c0,1.1,0.9,2,2,2h56c1.1,0,2-0.9,2-2v-2C80,72.9,79.1,72,78,72z"/>
                                        </g>
                                        <g>
                                            <path d="M78,20H22c-1.1,0-2,0.9-2,2v2c0,1.1,0.9,2,2,2h56c1.1,0,2-0.9,2-2v-2C80,20.9,79.1,20,78,20z"/>
                                        </g>
                                    </g>
                                </svg>
                                Item
                            </div>
                            <div v-if="route().current('item')" class="absolute right-5 h-2 w-2 rounded-full bg-cyan-400"/>
                        </NavButton>
                    </div>
                    <div class="mt-8">
                        <p class="mb-4 text-[11px] font-semibold uppercase tracking-[3px] text-[#71839A]">
                            Assignment
                        </p>

                        <NavButton :href="route('super.admin.attachment')" :class="route().current('super.admin.attachment') ? 'bg-[#0B3A63] text-[#39BEFF] shadow-lg shadow-cyan-500/10' : 'text-[#AEBBC9] transition hover:bg-[#0B2E4B] hover:text-white'" class="relative flex justify-between h-12 w-full items-center rounded-xl  px-4 font-semibold mb-4">
                            <div class="flex items-center gap-x-1.5">
                                <svg class="fill-current" width="18px" height="18px" viewBox="0 0 15 15" xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M7.31802 0.974872C7.94222 0.350671 8.78882 0 9.67157 0C11.5098 0 13 1.49019 13 3.32843C13 4.21118 12.6493 5.05778 12.0251 5.68198L6.26777 11.4393C5.90878 11.7983 5.42189 12 4.91421 12C3.85702 12 3 11.143 3 10.0858C3 9.5781 3.20168 9.09122 3.56066 8.73223L9.14645 3.14645L9.85355 3.85355L4.26777 9.43934C4.09632 9.61079 4 9.84332 4 10.0858C4 10.5907 4.40931 11 4.91421 11C5.15668 11 5.38921 10.9037 5.56066 10.7322L11.318 4.97487C11.7547 4.53821 12 3.94596 12 3.32843C12 2.04247 10.9575 1 9.67157 1C9.05404 1 8.46179 1.24531 8.02513 1.68198L2.09619 7.61091C1.39431 8.31279 1 9.26475 1 10.2574C1 12.3244 2.67564 14 4.74264 14C5.73525 14 6.6872 13.6057 7.38909 12.9038L13.1464 7.14645L13.8536 7.85355L8.09619 13.6109C7.20678 14.5003 6.00047 15 4.74264 15C2.12335 15 0 12.8766 0 10.2574C0 8.99953 0.49967 7.79322 1.38909 6.90381L7.31802 0.974872Z"/>
                                </svg>
                                Supervisor
                            </div>
                            <div v-if="route().current('super.admin.attachment')" class="absolute right-5 h-2 w-2 rounded-full bg-cyan-400"/>
                        </NavButton>
                    </div>
                </template>
                
                <div class="mt-8">
                    <p class="mb-4 text-[11px] font-semibold uppercase tracking-[3px] text-[#71839A]">
                        Workforce
                    </p>
                    <template v-if="user?.level == 1">
                        <NavButton :href="route('super.admin.work')" :class="route().current('super.admin.work') ? 'bg-[#0B3A63] text-[#39BEFF] shadow-lg shadow-cyan-500/10' : 'text-[#AEBBC9] transition hover:bg-[#0B2E4B] hover:text-white'" class="relative flex justify-between h-12 w-full items-center rounded-xl  px-4 font-semibold mb-4">
                            <div class="flex items-center gap-x-1.5">
                                <svg class="fill-current" width="18px" height="18px" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd" d="M12,2 C17.5228475,2 22,6.4771525 22,12 C22,17.5228475 17.5228475,22 12,22 C6.4771525,22 2,17.5228475 2,12 C2,6.4771525 6.4771525,2 12,2 Z M12,4 C7.581722,4 4,7.581722 4,12 C4,16.418278 7.581722,20 12,20 C16.418278,20 20,16.418278 20,12 C20,7.581722 16.418278,4 12,4 Z M12,6 C12.5128358,6 12.9355072,6.38604019 12.9932723,6.88337887 L13,7 L13,11.5857864 L14.7071068,13.2928932 C15.0976311,13.6834175 15.0976311,14.3165825 14.7071068,14.7071068 C14.3466228,15.0675907 13.7793918,15.0953203 13.3871006,14.7902954 L13.2928932,14.7071068 L11.2928932,12.7071068 C11.1366129,12.5508265 11.0374017,12.3481451 11.0086724,12.131444 L11,12 L11,7 C11,6.44771525 11.4477153,6 12,6 Z"/>
                                </svg>
                                Work schedule
                            </div>
                            <div v-if="route().current('super.admin.work')" class="absolute right-5 h-2 w-2 rounded-full bg-cyan-400"/>
                        </NavButton>
                    </template>

                    <NavButton v-if="user?.web?.includes('schedule')" :href="route('schedule')" :class="route().current('schedule') ? 'bg-[#0B3A63] text-[#39BEFF] shadow-lg shadow-cyan-500/10' : 'text-[#AEBBC9] transition hover:bg-[#0B2E4B] hover:text-white'" class="relative flex justify-between h-12 w-full items-center rounded-xl  px-4 font-semibold mb-4">
                        <div class="flex items-center gap-x-1.5">
                            <svg width="18px" height="18px" viewBox="-2 -3 24 24" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="xMinYMin" class="jam jam-calendar fill-current"><path d='M18 7V5a1 1 0 0 0-1-1h-1v1a1 1 0 0 1-2 0V4H6v1a1 1 0 1 1-2 0V4H3a1 1 0 0 0-1 1v2h16zm0 2H2v6a1 1 0 0 0 1 1h14a1 1 0 0 0 1-1V9zm-2-7h1a3 3 0 0 1 3 3v10a3 3 0 0 1-3 3H3a3 3 0 0 1-3-3V5a3 3 0 0 1 3-3h1V1a1 1 0 1 1 2 0v1h8V1a1 1 0 0 1 2 0v1z'/></svg>
                            Schedule
                        </div>
                        <div v-if="route().current('schedule')" class="absolute right-5 h-2 w-2 rounded-full bg-cyan-400"/>
                    </NavButton>
                    <NavButton :href="route('reschedules')" :class="route().current('reschedules') ? 'bg-[#0B3A63] text-[#39BEFF] shadow-lg shadow-cyan-500/10' : 'text-[#AEBBC9] transition hover:bg-[#0B2E4B] hover:text-white'" class="relative flex justify-between h-12 w-full items-center rounded-xl  px-4 font-semibold mb-4">
                        <div class="flex items-center gap-x-1.5">
                            <svg width="18px" height="18px" class="fill-current" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path fill-rule="evenodd" d="M12,2 C17.5228475,2 22,6.4771525 22,12 C22,17.5228475 17.5228475,22 12,22 C6.4771525,22 2,17.5228475 2,12 C2,6.4771525 6.4771525,2 12,2 Z M12,4 C7.581722,4 4,7.581722 4,12 C4,16.418278 7.581722,20 12,20 C16.418278,20 20,16.418278 20,12 C20,7.581722 16.418278,4 12,4 Z M12,6 C12.5128358,6 12.9355072,6.38604019 12.9932723,6.88337887 L13,7 L13,11.5857864 L14.7071068,13.2928932 C15.0976311,13.6834175 15.0976311,14.3165825 14.7071068,14.7071068 C14.3466228,15.0675907 13.7793918,15.0953203 13.3871006,14.7902954 L13.2928932,14.7071068 L11.2928932,12.7071068 C11.1366129,12.5508265 11.0374017,12.3481451 11.0086724,12.131444 L11,12 L11,7 C11,6.44771525 11.4477153,6 12,6 Z"/>
                            </svg>
                            Reschedule
                        </div>
                        <div v-if="route().current('reschedules')" class="absolute right-5 h-2 w-2 rounded-full bg-cyan-400"/>
                    </NavButton>
                    <NavButton :href="route('effective.schedule')" :class="route().current('effective.schedule') ? 'bg-[#0B3A63] text-[#39BEFF] shadow-lg shadow-cyan-500/10' : 'text-[#AEBBC9] transition hover:bg-[#0B2E4B] hover:text-white'" class="relative flex justify-between h-12 w-full items-center rounded-xl  px-4 font-semibold mb-4">
                        <div class="flex items-center gap-x-1.5">
                            <svg width="18px" height="18px" class="fill-current" viewBox="0 0 16 16" xmlns="http://www.w3.org/2000/svg" ><path fill-rule="evenodd" clip-rule="evenodd" d="M14.5 2H13V1h-1v1H4V1H3v1H1.5l-.5.5v12l.5.5h13l.5-.5v-12l-.5-.5zM14 14H2V5h12v9zm0-10H2V3h12v1zM4 8H3v1h1V8zm-1 2h1v1H3v-1zm1 2H3v1h1v-1zm2-4h1v1H6V8zm1 2H6v1h1v-1zm-1 2h1v1H6v-1zm1-6H6v1h1V6zm2 2h1v1H9V8zm1 2H9v1h1v-1zm-1 2h1v1H9v-1zm1-6H9v1h1V6zm2 2h1v1h-1V8zm1 2h-1v1h1v-1zm-1-4h1v1h-1V6z"/></svg>
                            Effective Schedule
                        </div>
                        <div v-if="route().current('effective.schedule')" class="absolute right-5 h-2 w-2 rounded-full bg-cyan-400"/>
                    </NavButton>
                    <NavButton v-if="user?.web?.includes('absences')" :href="route('absences')" :class="route().current('absences') ? 'bg-[#0B3A63] text-[#39BEFF] shadow-lg shadow-cyan-500/10' : 'text-[#AEBBC9] transition hover:bg-[#0B2E4B] hover:text-white'" class="relative flex justify-between h-12 w-full items-center rounded-xl  px-4 font-semibold mb-4">
                        <div class="flex items-center gap-x-1.5">
                            <svg width="18px" height="18px" class="fill-current" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 52 52" enable-background="new 0 0 52 52" xml:space="preserve">
                            <path d="M21.9,37c0-2.7,0.9-5.8,2.3-8.2c1.7-3,3.6-4.2,5.1-6.4c2.5-3.7,3-9,1.4-13c-1.6-4.1-5.4-6.5-9.8-6.4
                                s-8,2.8-9.4,6.9c-1.6,4.5-0.9,9.9,2.7,13.3c1.5,1.4,2.9,3.6,2.1,5.7c-0.7,2-3.1,2.9-4.8,3.7c-3.9,1.7-8.6,4.1-9.4,8.7
                                C1.3,45.1,3.9,49,8,49h17c0.8,0,1.3-1,0.8-1.6C23.3,44.5,21.9,40.8,21.9,37z"/>
                            <path d="M46.4,28.5c-4.7-4.7-12.3-4.7-17,0c-4.7,4.7-4.7,12.3,0,17c4.7,4.7,12.3,4.7,17,0
                                C51.1,40.8,51.1,33.2,46.4,28.5z M42.9,39.1c0.4,0.4,0.4,1.1-0.1,1.5l-1.4,1.4c-0.4,0.4-0.9,0.4-1.3-0.1L38,39.8l-2.2,2.2
                                c-0.4,0.4-0.9,0.4-1.3-0.1L33,40.5c-0.4-0.4-0.5-0.9-0.1-1.3l2.2-2.2L33,34.8c-0.4-0.4-0.5-0.9-0.1-1.3l1.4-1.4
                                c0.4-0.4,1.1-0.5,1.5-0.1l2.1,2.1l2.1-2.1c0.4-0.4,1.1-0.5,1.5-0.1l1.4,1.4c0.4,0.4,0.4,1.1-0.1,1.5l-2.1,2.1L42.9,39.1z"/>
                            </svg>
                            Absences
                        </div>
                        <div v-if="route().current('absences')" class="absolute right-5 h-2 w-2 rounded-full bg-cyan-400"/>
                    </NavButton>
                    <NavButton v-if="user?.web?.includes('presences')" :href="route('presences')" :class="route().current('presences') ? 'bg-[#0B3A63] text-[#39BEFF] shadow-lg shadow-cyan-500/10' : 'text-[#AEBBC9] transition hover:bg-[#0B2E4B] hover:text-white'" class="relative flex justify-between h-12 w-full items-center rounded-xl  px-4 font-semibold mb-4">
                        <div class="flex items-center gap-x-1.5">
                            <svg width="18px" height="18px" class="fill-current" viewBox="0 0 256 256" id="Flat" xmlns="http://www.w3.org/2000/svg">
                                <path d="M159.99414,128.00842a224.41136,224.41136,0,0,1-26.375,105.54A11.99944,11.99944,0,1,1,112.459,222.2262a200.34852,200.34852,0,0,0,23.53516-94.21778,8,8,0,1,0-16,0,12,12,0,0,1-24,0,32,32,0,1,1,64,0Zm-32-72a12,12,0,0,0,0,24,48.05375,48.05375,0,0,1,48,48c0,7.626-.36133,15.32129-1.07519,22.87207a12.00107,12.00107,0,0,0,10.81933,13.0752q.57568.05419,1.1416.05371a12.002,12.002,0,0,0,11.9336-10.87305c.7832-8.29687,1.18066-16.75195,1.18066-25.12793A72.08124,72.08124,0,0,0,127.99414,56.00842ZM95.99512,92.2301A12.00047,12.00047,0,1,0,79.9873,74.34729a72.10854,72.10854,0,0,0-23.99316,53.66113,120.056,120.056,0,0,1-15.124,58.36817,11.99966,11.99966,0,1,0,20.959,11.6914,144.10737,144.10737,0,0,0,18.165-70.05957A48.07643,48.07643,0,0,1,95.99512,92.2301Zm10.10351,64.10449a12.00243,12.00243,0,0,0-14.4541,8.89356,158.791,158.791,0,0,1-18.88379,45.86426,12.00013,12.00013,0,1,0,20.5,12.48047,182.77859,182.77859,0,0,0,21.73145-52.78418A12.00094,12.00094,0,0,0,106.09863,156.33459ZM182.834,180.4a11.99065,11.99065,0,0,0-14.64746,8.56934,238.99,238.99,0,0,1-7.99121,24.86523,12.00022,12.00022,0,1,0,22.41211,8.58594,263.0061,263.0061,0,0,0,8.7959-27.37305A11.99909,11.99909,0,0,0,182.834,180.4ZM128.00586,16.00842A112.12757,112.12757,0,0,0,16.00684,127.442c-.00782.1875-.0127.37695-.0127.5664a79.73234,79.73234,0,0,1-4.96875,27.82617,12.00022,12.00022,0,1,0,22.502,8.34766,103.62962,103.62962,0,0,0,6.46485-35.60547c.00879-.1875.01367-.37793.01367-.56836a88.00023,88.00023,0,0,1,175.999-.502c-.00683.166-.01074.334-.01074.502a281.644,281.644,0,0,1-6.74707,61.38184,12.00025,12.00025,0,1,0,23.42188,5.23828,305.67152,305.67152,0,0,0,7.32421-66.07422c.00879-.18066.0127-.36328.0127-.5459A112.12707,112.12707,0,0,0,128.00586,16.00842Z"/>
                            </svg>
                            Presences
                        </div>
                        <div v-if="route().current('presences')" class="absolute right-5 h-2 w-2 rounded-full bg-cyan-400"/>
                    </NavButton>
                </div>
                <div class="mt-8">
                    <p class="mb-4 text-[11px] font-semibold uppercase tracking-[3px] text-[#71839A]">
                        Daily
                    </p>
                    <template v-if="user?.web?.includes('daily.basic')">
                        <NavButton :href="route('daily.basic')" :class="route().current('daily.basic') ? 'bg-[#0B3A63] text-[#39BEFF] shadow-lg shadow-cyan-500/10' : 'text-[#AEBBC9] transition hover:bg-[#0B2E4B] hover:text-white'" class="relative flex justify-between h-12 w-full items-center rounded-xl  px-4 font-semibold mb-4">
                            <div class="flex items-center gap-x-1.5">
                                <svg height="18px" width="18px" class="fill-current" viewBox="0 0 76 76" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" version="1.1" baseProfile="full" enable-background="new 0 0 76.00 76.00" xml:space="preserve">
                                    <path fill-opacity="1" stroke-width="0.2" stroke-linejoin="round" d="M 19,20L 33,20L 33,23L 19,23L 19,20 Z M 35,17.0001L 56.9999,17.0001L 56.9999,26.0001L 35,26.0001L 35,17.0001 Z M 37,19.0001L 37,24.0001L 54.9999,24.0001L 54.9999,19.0001L 37,19.0001 Z M 19,39L 42,39L 42,42L 19,42L 19,39 Z M 22,47L 23,47L 23,51L 22,51L 22,47 Z M 19,44L 57,44L 57,60L 19,60L 19,44 Z M 21,46L 21,58L 55,58L 55,46L 21,46 Z M 19,31L 33,31L 33,34L 19,34L 19,31 Z M 35,28L 57,28L 57,37L 35,37L 35,28 Z M 37,30L 37,35L 54.9999,35L 55,30L 37,30 Z M 38,33L 39,33L 39,34L 38,34L 38,33 Z M 38,22L 39,22L 39,23L 38,23L 38,22 Z M 40,33L 41,33L 41,34L 40,34L 40,33 Z M 42,33L 43,33L 43,34L 42,34L 42,33 Z M 40,22L 41,22L 41,23L 40,23L 40,22 Z M 42,22L 43,22L 43,23L 42,23L 42,22 Z "/>
                                </svg>
                                Basic
                            </div>
                            <div v-if="route().current('daily.basic')" class="absolute right-5 h-2 w-2 rounded-full bg-cyan-400"/>
                        </NavButton>
                    </template>
                    <template v-if="user?.web?.includes('specific.daily')">
                        <NavButton :href="route('specific.daily')" :class="route().current('specific.daily') ? 'bg-[#0B3A63] text-[#39BEFF] shadow-lg shadow-cyan-500/10' : 'text-[#AEBBC9] transition hover:bg-[#0B2E4B] hover:text-white'" class="relative flex justify-between h-12 w-full items-center rounded-xl  px-4 font-semibold mb-4">
                            <div class="flex items-center gap-x-1.5">
                                <svg height="18px" width="18px" class="fill-current" viewBox="0 0 76 76" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" version="1.1" baseProfile="full" enable-background="new 0 0 76.00 76.00" xml:space="preserve">
                                    <path fill-opacity="1" stroke-width="0.2" stroke-linejoin="round" d="M 19,20L 33,20L 33,23L 19,23L 19,20 Z M 35,17.0001L 56.9999,17.0001L 56.9999,26.0001L 35,26.0001L 35,17.0001 Z M 37,19.0001L 37,24.0001L 54.9999,24.0001L 54.9999,19.0001L 37,19.0001 Z M 19,39L 42,39L 42,42L 19,42L 19,39 Z M 22,47L 23,47L 23,51L 22,51L 22,47 Z M 19,44L 57,44L 57,60L 19,60L 19,44 Z M 21,46L 21,58L 55,58L 55,46L 21,46 Z M 19,31L 33,31L 33,34L 19,34L 19,31 Z M 35,28L 57,28L 57,37L 35,37L 35,28 Z M 37,30L 37,35L 54.9999,35L 55,30L 37,30 Z M 38,33L 39,33L 39,34L 38,34L 38,33 Z M 38,22L 39,22L 39,23L 38,23L 38,22 Z M 40,33L 41,33L 41,34L 40,34L 40,33 Z M 42,33L 43,33L 43,34L 42,34L 42,33 Z M 40,22L 41,22L 41,23L 40,23L 40,22 Z M 42,22L 43,22L 43,23L 42,23L 42,22 Z "/>
                                </svg>
                                Daily Task
                            </div>
                            <div v-if="route().current('specific.daily')" class="absolute right-5 h-2 w-2 rounded-full bg-cyan-400"/>
                        </NavButton>
                    </template>
                    <template v-if="user?.web?.includes('daily.patrols')">
                        <NavButton :href="route('daily.patrols')" :class="route().current('daily.patrols') ? 'bg-[#0B3A63] text-[#39BEFF] shadow-lg shadow-cyan-500/10' : 'text-[#AEBBC9] transition hover:bg-[#0B2E4B] hover:text-white'" class="relative flex justify-between h-12 w-full items-center rounded-xl  px-4 font-semibold mb-4">
                            <div class="flex items-center gap-x-1.5">
                                <svg height="18px" width="18px" class="fill-current" version="1.1" id="XMLID_179_" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" 
                                    viewBox="0 0 24 24" xml:space="preserve">
                                <g id="user-police">
                                    <g>
                                        <path d="M21,24H3v-2c0-3,1.4-5.7,3.8-7.3C5.7,13.4,5,11.6,5,9.6V9h2v0.6c0,3.1,2.1,5.4,5,5.4s5-2.3,5-5.4V9h2v0.6
                                            c0,2-0.7,3.8-1.8,5.1c0.4,0.3,0.8,0.6,1.2,1c1.7,1.5,2.6,3.9,2.6,6.3V24z M5,22h14c0-1.9-0.7-3.6-2-5c-0.4-0.4-0.9-0.8-1.3-1
                                            c-1,0.6-2.3,1-3.6,1s-2.6-0.4-3.6-1C6.3,17.2,5,19.5,5,22z M19,9L5,9L1.8,5.4l0.4-0.7C4.2,1.8,8,0,12,0s7.8,1.7,9.8,4.7l0.4,0.7
                                            L19,9z M5.9,7h12.3l1.6-1.7C18,3.2,15.1,2,12,2S6,3.2,4.3,5.3L5.9,7z"/>
                                    </g>
                                    <g>
                                        <path d="M12,3h-2c0,0-0.1,3,2,3c2,0,2-3,2-3H12z"/>
                                    </g>
                                </g>
                                </svg>
                                Patrol
                            </div>
                            <div v-if="route().current('daily.patrols')" class="absolute right-5 h-2 w-2 rounded-full bg-cyan-400"/>
                        </NavButton>
                    </template>
                    <template v-if="user?.web?.includes('security.visitor')">
                        <NavButton :href="route('security.visitor')" :class="route().current('security.visitor') ? 'bg-[#0B3A63] text-[#39BEFF] shadow-lg shadow-cyan-500/10' : 'text-[#AEBBC9] transition hover:bg-[#0B2E4B] hover:text-white'" class="relative flex justify-between h-12 w-full items-center rounded-xl  px-4 font-semibold mb-4">
                            <div class="flex items-center gap-x-1.5">
                                <svg height="18px" width="18px" class="fill-current" version="1.1" id="Capa_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px"
                                    viewBox="0 0 293.709 293.709" style="enable-background:new 0 0 293.709 293.709;" xml:space="preserve">
                                <g>
                                    <path d="M251.742,58.307c0,0,0-2.502,0-5.58s-0.386-9.894-3.878-13.168c-1.757-1.648-4.297-2.904-7.93-2.904
                                        h-19.668c0,0-10.481,0-10.481,9.834V56.98c0,11.166-20.511,10.878-20.511,10.878l-84.469,0.044c0,0-20.897-0.462-20.897-9.589
                                        V44.954c0,0,0.658-8.501-10.492-8.501H52.449c0,0-10.514,0-10.514,9.159v12.706c0,0,0.375,5.461-8.126,8.246
                                        c-6.478,2.121-20.641,0.109-27.489,5.972C2.768,75.57,0,80.65,0,89.097v147.839c0,0,0.647,20.32,20.973,20.32h250.436
                                        c0,0,22.3-1.305,22.3-19.662V88.45c0,0-0.68-20.309-21.647-20.309C272.062,68.135,251.742,66.803,251.742,58.307z M220.26,57.627
                                        c0-5.776,4.068-10.487,9.834-10.487h0.658c5.798,0,10.508,4.71,10.508,10.487v20.989c0,5.776-4.373,10.481-10.171,10.481h-0.658
                                        c-5.798,0-10.171-4.699-10.171-10.481V57.627z M184.335,162.525h52.449c2.888,0,5.232,2.339,5.232,5.254
                                        c0,2.888-2.344,5.238-5.232,5.238h-52.449c-2.888,0-5.254-2.35-5.254-5.238C179.081,164.863,181.447,162.525,184.335,162.525z
                                        M241.701,189.405c0,3.089-2.491,4.911-5.564,4.911h-51.144c-3.073,0-5.575-1.822-5.575-4.911c0-3.073,2.497-5.575,5.575-5.575
                                        h51.144C239.21,183.829,241.701,186.331,241.701,189.405z M89.674,99.627c16.176,0,29.289,14.354,29.289,33.711
                                        c0,19.363-13.114,35.077-29.289,35.077s-29.278-15.713-29.278-35.077C60.395,113.981,73.498,99.627,89.674,99.627z M52.764,57.072
                                        c0-5.776,4.036-9.834,9.834-9.834h0.658c5.798,0,10.16,4.052,10.16,9.834v21.544c0,5.776-4.71,10.481-10.481,10.481H62.25
                                        c-5.765,0-9.486-4.699-9.486-10.481C52.764,78.616,52.764,57.072,52.764,57.072z M144.489,212.64
                                        c-2.567,3.688-8.322,3.198-8.322,3.198H44.133c0,0-6.211,0.408-8.947-3.361c-1.474-2.034-0.451-6.162,0.566-8.469l2.48-5.64
                                        c0,0,6.842-15.306,14.637-24.182c4.786-5.439,10.481-4.199,14.163-2.431c2.268,1.088,4.835,4.264,6.706,5.945
                                        c2.584,2.317,7.141,4.95,14.598,5.096h4.574c7.452-0.141,12.009-2.779,14.588-5.096c1.876-1.681,4.368-4.95,6.614-6.075
                                        c3.383-1.692,8.523-2.73,13.184,2.567c7.8,8.877,13.968,24.465,13.968,24.465l2.535,5.532
                                        C144.848,206.467,145.925,210.573,144.489,212.64z M237.285,214.968h-53.439c-2.807,0-5.075-2.252-5.075-5.069
                                        c0-2.812,2.268-5.096,5.075-5.096h53.439c2.779,0,5.075,2.284,5.075,5.096C242.359,212.716,240.064,214.968,237.285,214.968z"/>
                                </g>
                                </svg>
                                Visitor
                            </div>
                            <div v-if="route().current('security.visitor')" class="absolute right-5 h-2 w-2 rounded-full bg-cyan-400"/>
                        </NavButton>
                    </template>
                    <template v-if="user?.web?.includes('daily.controls')">
                        <NavButton :href="route('daily.controls')" :class="route().current('daily.controls') ? 'bg-[#0B3A63] text-[#39BEFF] shadow-lg shadow-cyan-500/10' : 'text-[#AEBBC9] transition hover:bg-[#0B2E4B] hover:text-white'" class="relative flex justify-between h-12 w-full items-center rounded-xl  px-4 font-semibold mb-4">
                            <div class="flex items-center gap-x-1.5">
                                <svg height="18px" width="18px" class="fill-current" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 52 52" enable-background="new 0 0 52 52" xml:space="preserve">
                                <path d="M41.4,39.7l-0.9,0.9c-1,1-2.3,1.5-3.7,1.5h-2.6c-2.4,0-5-1.9-5-5.2v-2.5c0-2,0.9-3.2,1.4-3.9l10.8-11
                                    c0.3-0.3,0.6-1,0.6-1.4V9.8C42,7.2,39.8,5,37.2,5H11.6C9,5,6.8,7.4,6.8,9.8H5.2C3.4,9.8,2,11.3,2,13.1s1.4,3.2,3.2,3.2h1.6v6.5H5.2
                                    C3.4,22.8,2,24.2,2,26s1.4,3.2,3.2,3.2h1.6v6.5H5.2c-1.8,0-3.2,1.5-3.2,3.2c0,1.8,1.4,3.2,3.2,3.2h1.6c0,3.2,2.2,4.8,4.8,4.8H30h7.2
                                    c2.6,0,4.8-2.2,4.8-4.8V40C42,39.5,41.8,39.4,41.4,39.7z M33.2,17.1c0,0.9-0.7,1.6-1.6,1.6h-16c-0.9,0-1.6-0.7-1.6-1.6v-1.6
                                    c0-0.9,0.7-1.6,1.6-1.6h16c0.9,0,1.6,0.7,1.6,1.6V17.1z M26,36.5c0,0.9-0.7,1.6-1.6,1.6h-8.8c-0.9,0-1.6-0.7-1.6-1.6v-1.6
                                    c0-0.9,0.7-1.6,1.6-1.6h8.8c0.9,0,1.6,0.7,1.6,1.6V36.5z M28.4,26.8c0,0.9-0.7,1.6-1.6,1.6H15.6c-0.9,0-1.6-0.7-1.6-1.6v-1.6
                                    c0-0.9,0.7-1.6,1.6-1.6h11.2c0.9,0,1.6,0.7,1.6,1.6V26.8z"/>
                                <path d="M49.5,22.4l-1-1c-0.6-0.6-1.6-0.6-2.2,0L34.1,34C34,34,34,34.2,34,34.2v2.7c0,0.2,0,0.4,0.2,0.4h2.6
                                    c0.1,0,0.2-0.1,0.3-0.1l12.3-12.4C50.2,24.1,50.2,23.1,49.5,22.4z"/>
                                </svg>
                                Control
                            </div>
                            <div v-if="route().current('daily.controls')" class="absolute right-5 h-2 w-2 rounded-full bg-cyan-400"/>
                        </NavButton> 
                    </template>
                    <template v-if="user?.web?.includes('incidents')">
                        <NavButton :href="route('incidents')" :class="route().current('incidents') ? 'bg-[#0B3A63] text-[#39BEFF] shadow-lg shadow-cyan-500/10' : 'text-[#AEBBC9] transition hover:bg-[#0B2E4B] hover:text-white'" class="relative flex justify-between h-12 w-full items-center rounded-xl  px-4 font-semibold mb-4">
                            <div class="flex items-center gap-x-1.5">
                                <svg height="18px" width="18px" class="fill-current" viewBox="0 0 24 24" version="1.2" baseProfile="tiny" xmlns="http://www.w3.org/2000/svg"><path d="M21.171 15.398l-5.912-9.854c-.776-1.293-1.963-2.033-3.259-2.033s-2.483.74-3.259 2.031l-5.912 9.856c-.786 1.309-.872 2.705-.235 3.83.636 1.126 1.878 1.772 3.406 1.772h12c1.528 0 2.77-.646 3.406-1.771.637-1.125.551-2.521-.235-3.831zm-9.171 2.151c-.854 0-1.55-.695-1.55-1.549 0-.855.695-1.551 1.55-1.551s1.55.696 1.55 1.551c0 .854-.696 1.549-1.55 1.549zm1.633-7.424c-.011.031-1.401 3.468-1.401 3.468-.038.094-.13.156-.231.156s-.193-.062-.231-.156l-1.391-3.438c-.09-.233-.129-.443-.129-.655 0-.965.785-1.75 1.75-1.75s1.75.785 1.75 1.75c0 .212-.039.422-.117.625z"/></svg>
                                Incident
                            </div>
                            <div v-if="route().current('incidents')" class="absolute right-5 h-2 w-2 rounded-full bg-cyan-400"/>
                        </NavButton> 
                    </template>
                    <template v-if="user?.web?.includes('daily.opening.gear.check')">
                        <NavButton :href="route('daily.opening.gear.check')" :class="route().current('daily.opening.gear.check') ? 'bg-[#0B3A63] text-[#39BEFF] shadow-lg shadow-cyan-500/10' : 'text-[#AEBBC9] transition hover:bg-[#0B2E4B] hover:text-white'" class="relative flex justify-between h-12 w-full items-center rounded-xl  px-4 font-semibold mb-4">
                            <div class="flex items-center gap-x-1.5">
                                <svg height="18px" width="18px" class="fill-current" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M19,6.5H17.72l-.32-1a3,3,0,0,0-2.84-2H9.44A3,3,0,0,0,6.6,5.55l-.32,1H5a3,3,0,0,0-3,3v8a3,3,0,0,0,3,3H19a3,3,0,0,0,3-3v-8A3,3,0,0,0,19,6.5Zm1,11a1,1,0,0,1-1,1H5a1,1,0,0,1-1-1v-8a1,1,0,0,1,1-1H7a1,1,0,0,0,1-.68l.54-1.64a1,1,0,0,1,.95-.68h5.12a1,1,0,0,1,.95.68l.54,1.64A1,1,0,0,0,17,8.5h2a1,1,0,0,1,1,1Zm-8-9a4,4,0,1,0,4,4A4,4,0,0,0,12,8.5Zm0,6a2,2,0,1,1,2-2A2,2,0,0,1,12,14.5Z"/></svg>
                                Opening Gear
                            </div>
                            <div v-if="route().current('daily.opening.gear.check')" class="absolute right-5 h-2 w-2 rounded-full bg-cyan-400"/>
                        </NavButton> 
                    </template>
                    <template v-if="user?.web?.includes('daily.closing.gear.check')">
                        <NavButton :href="route('daily.closing.gear.check')" :class="route().current('daily.closing.gear.check') ? 'bg-[#0B3A63] text-[#39BEFF] shadow-lg shadow-cyan-500/10' : 'text-[#AEBBC9] transition hover:bg-[#0B2E4B] hover:text-white'" class="relative flex justify-between h-12 w-full items-center rounded-xl  px-4 font-semibold mb-4">
                            <div class="flex items-center gap-x-1.5">
                                <svg height="18px" width="18px" class="fill-current" viewBox="0 0 16 16" xmlns="http://www.w3.org/2000/svg"><path clip-rule="evenodd" d="M16 16H13L11.375 14H0V3H2.4375L0 0H3L16 16ZM8.84053 10.8807L5.35254 6.58774C5.12755 7.00861 5 7.48941 5 8C5 9.65685 6.34315 11 8 11C8.29178 11 8.57383 10.9583 8.84053 10.8807Z" fill-rule="evenodd"/><path d="M16 3V12.3077L6.8125 1H11L13 3H16Z"/></svg>
                                Closing Gear
                            </div>
                            <div v-if="route().current('daily.closing.gear.check')" class="absolute right-5 h-2 w-2 rounded-full bg-cyan-400"/>
                        </NavButton> 
                    </template>
                    <template v-if="user?.web?.includes('specific.bookings')">
                        <NavButton :href="route('specific.bookings')" :class="route().current('specific.bookings') ? 'bg-[#0B3A63] text-[#39BEFF] shadow-lg shadow-cyan-500/10' : 'text-[#AEBBC9] transition hover:bg-[#0B2E4B] hover:text-white'" class="relative flex justify-between h-12 w-full items-center rounded-xl  px-4 font-semibold mb-4">
                            <div class="flex items-center gap-x-1.5">
                                <svg height="18px" width="18px" class="fill-current" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M9,10a1,1,0,0,0-1,1v2a1,1,0,0,0,2,0V11A1,1,0,0,0,9,10Zm12,1a1,1,0,0,0,1-1V6a1,1,0,0,0-1-1H3A1,1,0,0,0,2,6v4a1,1,0,0,0,1,1,1,1,0,0,1,0,2,1,1,0,0,0-1,1v4a1,1,0,0,0,1,1H21a1,1,0,0,0,1-1V14a1,1,0,0,0-1-1,1,1,0,0,1,0-2ZM20,9.18a3,3,0,0,0,0,5.64V17H10a1,1,0,0,0-2,0H4V14.82A3,3,0,0,0,4,9.18V7H8a1,1,0,0,0,2,0H20Z"/></svg>
                                Booking
                            </div>
                            <div v-if="route().current('specific.bookings')" class="absolute right-5 h-2 w-2 rounded-full bg-cyan-400"/>
                        </NavButton>
                    </template>
                    <template v-if="user?.web?.includes('security.delivery')">
                        <NavButton :href="route('security.delivery')" :class="route().current('security.delivery') ? 'bg-[#0B3A63] text-[#39BEFF] shadow-lg shadow-cyan-500/10' : 'text-[#AEBBC9] transition hover:bg-[#0B2E4B] hover:text-white'" class="relative flex justify-between h-12 w-full items-center rounded-xl  px-4 font-semibold mb-4">
                            <div class="flex items-center gap-x-1.5">
                                <svg height="18px" width="18px" class="fill-current" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd" d="M19.8292943,16 L21,16 L21,12.5351838 L18.2243368,10.6847416 L16.381966,7 L3,7 L3,16 L4.17070571,16 C4.58254212,14.8348076 5.69378117,14 7,14 C8.30621883,14 9.41745788,14.8348076 9.82929429,16 L14.1707057,16 C14.5825421,14.8348076 15.6937812,14 17,14 C18.3062188,14 19.4174579,14.8348076 19.8292943,16 Z M19.8292943,18 C19.4174579,19.1651924 18.3062188,20 17,20 C15.6937812,20 14.5825421,19.1651924 14.1707057,18 L9.82929429,18 C9.41745788,19.1651924 8.30621883,20 7,20 C5.69378117,20 4.58254212,19.1651924 4.17070571,18 L3,18 C1.8954305,18 1,17.1045695 1,16 L1,7 C1,5.8954305 1.8954305,5 3,5 L16.381966,5 C17.1395101,5 17.8320364,5.42800475 18.1708204,6.10557281 L19.7756632,9.31525835 L23,11.4648162 L23,16 C23,17.1045695 22.1045695,18 21,18 L19.8292943,18 Z M7,18 C7.55228475,18 8,17.5522847 8,17 C8,16.4477153 7.55228475,16 7,16 C6.44771525,16 6,16.4477153 6,17 C6,17.5522847 6.44771525,18 7,18 Z M17,18 C17.5522847,18 18,17.5522847 18,17 C18,16.4477153 17.5522847,16 17,16 C16.4477153,16 16,16.4477153 16,17 C16,17.5522847 16.4477153,18 17,18 Z"/>
                                </svg>
                                Delivery
                            </div>
                            <div v-if="route().current('security.delivery')" class="absolute right-5 h-2 w-2 rounded-full bg-cyan-400"/>
                        </NavButton>
                    </template>
                    <template v-if="user?.web?.includes('specific.diet')">
                        <NavButton :href="route('specific.diet')" :class="route().current('specific.diet') ? 'bg-[#0B3A63] text-[#39BEFF] shadow-lg shadow-cyan-500/10' : 'text-[#AEBBC9] transition hover:bg-[#0B2E4B] hover:text-white'" class="relative flex justify-between h-12 w-full items-center rounded-xl  px-4 font-semibold mb-4">
                            <div class="flex items-center gap-x-1.5">
                                <svg height="18px" width="18px" class="fill-current" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 52 52" enable-background="new 0 0 52 52" xml:space="preserve">
                                <path d="M17.3890829,4.60305058 C20.0880643,3.58920045 22.95837,3.08227539 26,3.08227539 C29.04163,3.08227539 31.9119357,3.58920045 34.6109171,4.60305058 C35.4598238,3.05190158 37.1070695,2 39,2 C41.7614237,2 44,4.23857625 44,7 C44,7.82153519 43.8018664,8.5967938 43.4507773,9.28059773 C44.6893037,10.3202506 45.5390445,13.5600514 46,19 C46.3942871,22.0083008 48.9873047,31.0666504 49,33 C49.0522637,40.9591521 41.385597,46.6258188 26,50 C10.6666667,46.7063802 3,41.0397135 3,33 C3.04736328,30.9470215 5.49975586,22.1008301 6,19 C6.60252733,13.7112015 7.47002244,10.5050274 8.60248532,9.38147786 C8.21823697,8.67344093 8,7.86220645 8,7 C8,4.23857625 10.2385763,2 13,2 C14.8929305,2 16.5401762,3.05190158 17.3890829,4.60305058 Z M20.9679344,22.6949428 C19.2115289,23.2457145 18.0577532,24.92405 18.1725751,26.7612016 L18.563352,33.013632 C18.8087908,36.9406527 22.0653168,40 26,40 C29.9346832,40 33.1912092,36.9406527 33.436648,33.013632 L33.8190397,26.8953652 C33.93443,25.0491197 32.7688091,23.3645882 31.0003642,22.821873 C29.2149747,22.2739577 27.4300226,22 25.6455078,22 C24.0045692,22 22.4453781,22.2316476 20.9679344,22.6949428 Z M36,23 C37.6568542,23 39,21.209139 39,19 C39,16.790861 37.6568542,15 36,15 C34.3431458,15 33,16.790861 33,19 C33,21.209139 34.3431458,23 36,23 Z M16,23 C17.6568542,23 19,21.209139 19,19 C19,16.790861 17.6568542,15 16,15 C14.3431458,15 13,16.790861 13,19 C13,21.209139 14.3431458,23 16,23 Z M29.0736299,27.7089195 C27.3059198,29.7387833 24.4498682,29.7306529 22.7268765,27.6908335 C21.0039682,25.6510141 22.4503068,23.9901712 25.9410086,24.0000438 C29.4317105,24.0099164 30.8413399,25.6788897 29.0736299,27.7089195 Z"/>
                                </svg>
                                Diet Plan
                            </div>
                            <div v-if="route().current('specific.diet')" class="absolute right-5 h-2 w-2 rounded-full bg-cyan-400"/>
                        </NavButton>
                    </template>
                    <template v-if="user?.web?.includes('specific.work.order')">
                        <NavButton :href="route('specific.work.order')" :class="route().current('specific.work.order') ? 'bg-[#0B3A63] text-[#39BEFF] shadow-lg shadow-cyan-500/10' : 'text-[#AEBBC9] transition hover:bg-[#0B2E4B] hover:text-white'" class="relative flex justify-between h-12 w-full items-center rounded-xl  px-4 font-semibold mb-4">
                            <div class="flex items-center gap-x-1.5">
                                <svg height="18px" width="18px" class="fill-current icon" viewBox="0 0 1024 1024"  version="1.1" xmlns="http://www.w3.org/2000/svg"><path d="M53.6 1023.2c-6.4 0-12.8-2.4-17.6-8-4.8-4.8-7.2-11.2-6.4-18.4L80 222.4c0.8-12.8 11.2-22.4 24-22.4h211.2v-3.2c0-52.8 20.8-101.6 57.6-139.2C410.4 21.6 459.2 0.8 512 0.8c108 0 196.8 88 196.8 196.8 0 0.8-0.8 1.6-0.8 2.4v0.8H920c12.8 0 23.2 9.6 24 22.4l49.6 768.8c0.8 2.4 0.8 4 0.8 6.4-0.8 13.6-11.2 24.8-24.8 24.8H53.6z m25.6-48H944l-46.4-726.4H708v57.6h0.8c12.8 8.8 20 21.6 20 36 0 24.8-20 44.8-44.8 44.8s-44.8-20-44.8-44.8c0-14.4 7.2-27.2 20-36h0.8v-57.6H363.2v57.6h0.8c12.8 8.8 20 21.6 20 36 0 24.8-20 44.8-44.8 44.8-24.8 0-44.8-20-44.8-44.8 0-14.4 7.2-27.2 20-36h0.8v-57.6H125.6l-46.4 726.4zM512 49.6c-81.6 0-148.8 66.4-148.8 148.8v3.2h298.4l-0.8-1.6v-1.6c0-82.4-67.2-148.8-148.8-148.8z" /></svg>
                                Work Order
                            </div>
                            <div v-if="route().current('specific.work.order')" class="absolute right-5 h-2 w-2 rounded-full bg-cyan-400"/>
                        </NavButton>
                    </template>
                    <template v-if="user?.web?.includes('specific.purchase.order')">
                        <NavButton :href="route('specific.purchase.order')" :class="route().current('specific.purchase.order') ? 'bg-[#0B3A63] text-[#39BEFF] shadow-lg shadow-cyan-500/10' : 'text-[#AEBBC9] transition hover:bg-[#0B2E4B] hover:text-white'" class="relative flex justify-between h-12 w-full items-center rounded-xl  px-4 font-semibold mb-4">
                            <div class="flex items-center gap-x-1.5">
                                <svg height="18px" width="18px" class="fill-current" viewBox="0 0 50 50" xmlns="http://www.w3.org/2000/svg">
                                <g id="Solid">
                                <path d="M8,8H5A3,3,0,0,1,5,2H8a2.9938,2.9938,0,0,1,2.84111,2.08154A4.48267,4.48267,0,0,1,14.44332,7.833L15.30464,14h6.69529v6H14.12361L12.46285,8.11035a2.46006,2.46006,0,0,0-1.6878-1.97967A3.00169,3.00169,0,0,1,8,8ZM47.99984,40a.99943.99943,0,0,1-1,1H45.23807a4.48671,4.48671,0,0,1-7.2382,5.29352A4.48728,4.48728,0,0,1,30.76168,41H26.23813a4.4867,4.4867,0,0,1-7.23819,5.29352,4.48037,4.48037,0,0,1-7.09952-5.46643A3.98929,3.98929,0,0,1,13,33h2.93957l-.55872-4h6.61912v4h2V29h6v4h2V29h6v4h2V29h5.50761l-.77228,3.62109A3.03255,3.03255,0,0,1,41.77525,35H13a2,2,0,0,0,0,4H46.99984A.99943.99943,0,0,1,47.99984,40Zm-12,3.5a1.5,1.5,0,1,0-1.5,1.5A1.50164,1.50164,0,0,0,35.99988,43.5Zm7,0a1.5,1.5,0,1,0-1.5,1.5A1.50164,1.50164,0,0,0,42.99986,43.5Zm-25.99991,0A1.5,1.5,0,1,0,15.5,45,1.50164,1.50164,0,0,0,16.99995,43.5Zm7,0a1.5,1.5,0,1,0-1.5,1.5A1.50164,1.50164,0,0,0,23.99992,43.5Zm6.98045-33.30371A1.00025,1.00025,0,0,0,30.287,9.042l-10-3a.99986.99986,0,0,0-1.25683.71582L17.71967,12h12.9Zm1.96093.39355L32.65919,12h5.34068V3a.99942.99942,0,0,0-1-1h-12a.99943.99943,0,0,0-1,1V5.06757L30.86123,7.126A2.98711,2.98711,0,0,1,32.9413,10.58984Zm12.05855,1.41162V6a.99943.99943,0,0,0-1-1h-4v7h4.97361ZM23.99992,27h6V22h-6Zm6-13h-6v6h6Zm-8,13V22H14.403l.69843,5ZM37.99987,14h-6v6h6Zm9.93454,3.62012a2.97173,2.97173,0,0,0-.60156-2.498A3.02179,3.02179,0,0,0,44.97348,14H39.99987v6h7.427ZM47.00033,22H39.99987v5H45.934ZM31.99989,27h6V22h-6Z"/>
                                </g>
                                </svg>
                                Purchase Order
                            </div>
                            <div v-if="route().current('specific.purchase.order')" class="absolute right-5 h-2 w-2 rounded-full bg-cyan-400"/>
                        </NavButton>
                    </template>
                    <template v-if="user?.web?.includes('sales')">
                        <NavButton :href="route('sales')" :class="route().current('sales') ? 'bg-[#0B3A63] text-[#39BEFF] shadow-lg shadow-cyan-500/10' : 'text-[#AEBBC9] transition hover:bg-[#0B2E4B] hover:text-white'" class="relative flex justify-between h-12 w-full items-center rounded-xl  px-4 font-semibold mb-4">
                            <div class="flex items-center gap-x-1.5">
                                <svg height="18px" width="18px" class="fill-current" viewBox="0 0 28 28" xmlns="http://www.w3.org/2000/svg"><path clip-rule="evenodd" d="M21.6185 10.2153C22.6769 9.15692 22.6769 7.44086 21.6185 6.38243C20.5601 5.32399 18.844 5.32399 17.7856 6.38243C16.7271 7.44086 16.7271 9.15692 17.7856 10.2153C18.844 11.2738 20.5601 11.2738 21.6185 10.2153ZM20.4897 7.51122C20.9247 7.94623 20.9247 8.65154 20.4897 9.08656C20.0547 9.52158 19.3494 9.52158 18.9144 9.08656C18.4793 8.65154 18.4793 7.94623 18.9144 7.51122C19.3494 7.0762 20.0547 7.0762 20.4897 7.51122Z" fill-rule="evenodd"/><path clip-rule="evenodd" d="M1.58445 13.9772C0.805182 14.7564 0.805185 16.0199 1.58445 16.7991L11.2009 26.4155C11.9801 27.1948 13.2436 27.1948 14.0228 26.4155L26.4156 14.0228C26.7898 13.6486 27 13.1411 27 12.6119V2.99543C27 1.89339 26.1066 1 25.0046 1H15.3881C14.8589 1 14.3514 1.21023 13.9772 1.58445L1.58445 13.9772ZM13.319 24.2975C12.9284 24.688 12.2953 24.688 11.9047 24.2975L3.70254 16.0952C3.31202 15.7047 3.31202 15.0716 3.70254 14.681L15.0952 3.28833C15.2828 3.10079 15.5371 2.99543 15.8024 2.99543H24.0046C24.5568 2.99543 25.0046 3.44315 25.0046 3.99543V12.1976C25.0046 12.4629 24.8992 12.7172 24.7117 12.9047L13.319 24.2975Z" fill-rule="evenodd"/></svg>
                                Sales
                            </div>
                            <div v-if="route().current('sales')" class="absolute right-5 h-2 w-2 rounded-full bg-cyan-400"/>
                        </NavButton>
                    </template>
                    <template v-if="user?.web?.includes('specific.facility.maintenances')">
                        <NavButton :href="route('specific.facility.maintenances')" :class="route().current('specific.facility.maintenances') ? 'bg-[#0B3A63] text-[#39BEFF] shadow-lg shadow-cyan-500/10' : 'text-[#AEBBC9] transition hover:bg-[#0B2E4B] hover:text-white'" class="relative flex justify-between h-12 w-full items-center rounded-xl  px-4 font-semibold mb-4">
                            <div class="flex items-center gap-x-1.5">
                                <svg height="18px" width="18px" class="fill-current" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" data-name="Layer 1"><path d="M21.71,15.58l-4.52-4.51a6.85,6.85,0,0,0,.14-1.4A7.67,7.67,0,0,0,6.42,2.72a1,1,0,0,0-.57.74,1,1,0,0,0,.28.88l4.35,4.34-1.8,1.8L4.34,6.13a1,1,0,0,0-.88-.27,1,1,0,0,0-.74.56,7.67,7.67,0,0,0,7,10.91,6.85,6.85,0,0,0,1.4-.14l4.51,4.52a1,1,0,0,0,1.42,0,1,1,0,0,0,0-1.42l-4.9-4.9a1,1,0,0,0-.95-.26,5.88,5.88,0,0,1-1.48.2A5.67,5.67,0,0,1,4,9.67a6,6,0,0,1,.08-1L8,12.6a1,1,0,0,0,1.42,0L12.6,9.39A1,1,0,0,0,12.6,8L8.71,4.08a6.12,6.12,0,0,1,1-.08,5.67,5.67,0,0,1,5.66,5.67,5.88,5.88,0,0,1-.2,1.48,1,1,0,0,0,.26.95l4.9,4.9a1,1,0,0,0,1.42-1.42Z"/></svg>
                                Maintenance
                            </div>
                            <div v-if="route().current('specific.facility.maintenances')" class="absolute right-5 h-2 w-2 rounded-full bg-cyan-400"/>
                        </NavButton>
                    </template>
                    <template v-if="user?.web?.includes('specific.cbc')">
                        <NavButton :href="route('specific.cbc')" :class="route().current('specific.cbc') ? 'bg-[#0B3A63] text-[#39BEFF] shadow-lg shadow-cyan-500/10' : 'text-[#AEBBC9] transition hover:bg-[#0B2E4B] hover:text-white'" class="relative flex justify-between h-12 w-full items-center rounded-xl  px-4 font-semibold mb-4">
                            <div class="flex items-center gap-x-1.5">
                                <svg height="18px" width="18px" class="fill-current" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="m17.355 20.131 2.616-.146.153-2.615-4.978-4.978-2.767 2.762z"/><path d="m10.236 1.607-1.553 1.553-2.016-2.016c-.715-.765-1.73-1.242-2.856-1.242-2.157 0-3.906 1.749-3.906 3.906 0 1.126.477 2.141 1.24 2.854l.002.002 2.017 2.016-1.553 1.553 1.967 1.967 1.663-1.664 11.532 11.531 3.653-.207 2.136 2.136 1.45-1.45-2.136-2.136.207-3.653-11.531-11.531 1.664-1.664zm10.3 18.948-3.266.186-11.112-11.112 3.453-3.453 11.112 11.112z"/></svg>
                                CBC
                            </div>
                            <div v-if="route().current('specific.cbc')" class="absolute right-5 h-2 w-2 rounded-full bg-cyan-400"/>
                        </NavButton>
                    </template>
                    <template v-if="user?.web?.includes('specific.chimestry')">
                        <NavButton :href="route('specific.chimestry')" :class="route().current('specific.chimestry') ? 'bg-[#0B3A63] text-[#39BEFF] shadow-lg shadow-cyan-500/10' : 'text-[#AEBBC9] transition hover:bg-[#0B2E4B] hover:text-white'" class="relative flex justify-between h-12 w-full items-center rounded-xl  px-4 font-semibold mb-4">
                            <div class="flex items-center gap-x-1.5">
                                <svg height="18px" width="18px" class="fill-current" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="m17.355 20.131 2.616-.146.153-2.615-4.978-4.978-2.767 2.762z"/><path d="m10.236 1.607-1.553 1.553-2.016-2.016c-.715-.765-1.73-1.242-2.856-1.242-2.157 0-3.906 1.749-3.906 3.906 0 1.126.477 2.141 1.24 2.854l.002.002 2.017 2.016-1.553 1.553 1.967 1.967 1.663-1.664 11.532 11.531 3.653-.207 2.136 2.136 1.45-1.45-2.136-2.136.207-3.653-11.531-11.531 1.664-1.664zm10.3 18.948-3.266.186-11.112-11.112 3.453-3.453 11.112 11.112z"/></svg>
                                Chimestry
                            </div>
                            <div v-if="route().current('specific.chimestry')" class="absolute right-5 h-2 w-2 rounded-full bg-cyan-400"/>
                        </NavButton>
                    </template>
                    <template v-if="user?.web?.includes('specific.mammal.report')">
                        <NavButton :href="route('specific.mammal.report')" :class="route().current('specific.mammal.report') ? 'bg-[#0B3A63] text-[#39BEFF] shadow-lg shadow-cyan-500/10' : 'text-[#AEBBC9] transition hover:bg-[#0B2E4B] hover:text-white'" class="relative flex justify-between h-12 w-full items-center rounded-xl  px-4 font-semibold mb-4">
                            <div class="flex items-center gap-x-1.5">
                                <svg height="18px" width="18px" class="fill-current" viewBox="0 0 512 512" id="icon" version="1.1" xml:space="preserve" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                                    <g>
                                    <path d="M119.1818008,326.2879944c0.1753006,0.0464172,0.3169022,0.1577148,0.5004959,0.1860046   c0.0713043,0.0103149,0.135704-0.0176086,0.2065048-0.0097046c6.4304962,1.5917969,13.0685959,2.503418,19.8577042,2.503418   c20.6362,0,40.0484009-7.5381165,55.2206879-21.331604c15.1697083,13.7934875,34.5818024,21.331604,55.2180023,21.331604   c22.213913,0,43.3108063-8.9453125,58.7598114-24.7359009c13.2020874,13.4892883,30.5336914,21.9277954,49.148407,24.1166992   c0.015686,0,0.0287781,0.0087891,0.0446777,0.0087891c0.0037231,0,0.0068054,0,0.010498,0   c3.1577148,0.3687134,6.3403015,0.6104126,9.5586243,0.6104126c24.2138977,0,47.1056824-10.6319275,62.8029785-29.1753235   c1.8911133-2.2353821,1.6141968-5.577179-0.6208801-7.4711914c-2.2273254-1.8778992-5.5800171-1.6138-7.4660034,0.6210938   c-13.6822205,16.1631165-33.625,25.4291992-54.716095,25.4291992c-1.5027161,0-2.9824219-0.1508789-4.471405-0.2442017   c-0.7820129-22.6898804-2.0447083-125.0365906,35.010498-189.3568878   c7.7785034-13.5038986,5.2096863-21.9009018,1.6835938-26.5630035   c-11.2529907-14.9057007-43.718811-9.4057007-62.0682068-4.8012009   C263.5436096,116.0541,139.2509003,191.240097,116.3809967,314.4031982   c-10.0682983-3.4692078-19.3356934-9.1185913-27.1158981-16.8407898c-2.0822983-2.0644226-5.4328995-2.0537109-7.4944,0.0312805   c-2.0590973,2.074707-2.046402,5.4272156,0.0283051,7.4916992   C92.3201981,315.5263062,105.1932983,322.6947021,119.1818008,326.2879944z M340.4406128,107.6868973   c29.2350769-7.3471985,46.6996765-4.8378983,51.0351868,0.905304c2.8924866,3.8281021,0.2849121,10.2080002-2.4136047,14.8900986   C351.0541077,189.4608002,351.648407,289.90271,352.5606995,316.734314   c-15.2969055-3.3115234-29.2279968-11.5698242-39.5725098-23.7920227c-2.0126953-2.3695984-6.0739746-2.3695984-8.0867004,0   c-13.6766968,16.1631165-33.6195984,25.4291992-54.7162933,25.4291992c-19.5131989,0-37.771698-7.7397766-51.4152985-21.7973938   c-0.9981995-1.0292969-2.3692932-1.6088867-3.8027039-1.6088867c-1.4332886,0-2.8043976,0.5795898-3.800293,1.6088867   c-13.6461945,14.0576172-31.907196,21.7973938-51.4203949,21.7973938c-4.4446106,0-8.819809-0.4408875-13.1018066-1.2299805   C148.1994019,198.3690033,268.5340881,125.7265015,340.4406128,107.6868973z"/>
                                    <path d="M422.4233093,343.5379944c-13.6822205,16.1625977-33.625,25.4291992-54.716095,25.4291992   c-21.0940247,0-41.0393066-9.2666016-54.7190247-25.4291992c-2.0126953-2.3700867-6.0739746-2.3700867-8.0867004,0   c-13.6766968,16.1625977-33.6195984,25.4291992-54.7162933,25.4291992c-19.5131989,0-37.771698-7.7402039-51.4152985-21.7978821   c-0.9981995-1.0292969-2.3692932-1.6088257-3.8027039-1.6088257c-1.4332886,0-2.8043976,0.5795288-3.800293,1.6088257   c-13.6461945,14.0576782-31.907196,21.7978821-51.4203949,21.7978821c-19.0322037,0-36.9595032-7.3887024-50.4814072-20.8096008   c-2.0822983-2.059082-5.4328995-2.0487976-7.4944,0.031311c-2.0590973,2.074707-2.046402,5.4271851,0.0283051,7.4921875   c15.5219955,15.4023132,36.1007996,23.8822937,57.9475021,23.8822937c20.6362,0,40.0484009-7.5385742,55.2206879-21.3320923   c15.1697083,13.7935181,34.5818024,21.3320923,55.2180023,21.3320923c22.213913,0,43.3108063-8.9457703,58.7598114-24.7362976   c15.4541016,15.7905273,36.5507813,24.7362976,58.762207,24.7362976c24.2138977,0,47.1056824-10.6322937,62.8029785-29.1757813   c1.8911133-2.2348938,1.6141968-5.5776062-0.6208801-7.4711914   C427.6619873,341.0331116,424.3092957,341.3026123,422.4233093,343.5379944z"/>
                                    <path d="M422.4233093,394.1326904c-13.6822205,16.1631165-33.625,25.429718-54.716095,25.429718   c-21.0940247,0-41.0393066-9.2666016-54.7190247-25.429718c-2.0126953-2.3695984-6.0739746-2.3695984-8.0867004,0   c-13.6766968,16.1631165-33.6195984,25.429718-54.7162933,25.429718c-19.5131989,0-37.771698-7.7402039-51.4152985-21.7973938   c-0.9981995-1.0297241-2.3692932-1.609314-3.8027039-1.609314c-1.4332886,0-2.8043976,0.5795898-3.800293,1.609314   c-13.6461945,14.0571899-31.907196,21.7973938-51.4203949,21.7973938c-19.0322037,0-36.9595032-7.3882141-50.4814072-20.8091125   c-2.0822983-2.0649109-5.4328995-2.0541992-7.4944,0.0307922c-2.0590973,2.074707-2.046402,5.4272156,0.0283051,7.4916992   c15.5219955,15.4028015,36.1007996,23.8828125,57.9475021,23.8828125c20.6362,0,40.0484009-7.5386047,55.2206879-21.3320007   c15.1697083,13.793396,34.5818024,21.3320007,55.2180023,21.3320007c22.213913,0,43.3108063-8.9458008,58.7598114-24.7367859   c15.4541016,15.7909851,36.5507813,24.7367859,58.762207,24.7367859c24.2138977,0,47.1056824-10.6322937,62.8029785-29.175293   c1.8911133-2.235321,1.6141968-5.5776062-0.6208801-7.4712219   C427.6619873,391.6336975,424.3092957,391.8978882,422.4233093,394.1326904z"/>
                                    <path d="M168.7695007,283.2825928c0.5043945,0.1499023,1.0113983,0.2227173,1.5133972,0.2227173   c2.283905,0,4.3899078-1.4849243,5.0751953-3.7875977c1.4463043-4.8579102,3.1382141-9.7368164,5.0317078-14.4916992   c1.0812988-2.7217102-0.2456055-5.8003235-2.9645996-6.8814087c-2.7136078-1.0863953-5.7973022,0.2431946-6.8811035,2.9595032   c-2.0099945,5.0552063-3.8054047,10.2284851-5.3423004,15.3920898   C164.3688049,279.5003967,165.9649963,282.449585,168.7695007,283.2825928z"/>
                                    <path d="M188.8515015,236.102005c0.8798981,0.5643921,1.862793,0.8280945,2.8354034,0.8280945   c1.753891,0,3.4692993-0.8692017,4.478302-2.4575043c26.5597992-41.8154907,72.9718781-78.4824982,124.1519012-98.0917969   c2.7319031-1.0449982,4.0979004-4.1078949,3.0499878-6.8399048c-1.0476074-2.7367935-4.1159058-4.1024933-6.8422852-3.0521927   c-53.2286987,20.3900986-101.5686035,58.6352005-129.3054047,102.3026962   C185.6515045,231.259201,186.3813019,234.5346069,188.8515015,236.102005z"/>
                                    <path d="M342.9371948,128.9564056c0.4189148,0,0.8435059-0.0463104,1.2677917-0.1552124   c4.6021118-1.1279907,9.0075989-1.9970932,13.0974121-2.5766907c2.8974915-0.4140015,4.9101868-3.0937042,4.4989929-5.9912033   c-0.416687-2.8974991-3.138092-4.910202-5.9940796-4.501503c-4.4338074,0.6314011-9.1890259,1.5679016-14.1271973,2.7842026   c-2.8430176,0.6929016-4.5815125,3.5644989-3.8831177,6.405304   C338.3919983,127.3373032,340.5545959,128.9564056,342.9371948,128.9564056z"/>
                                    <path d="M179.6470947,150.3450928c0.3492126,0.0674133,0.6988068,0.1035004,1.0455017,0.1035004   c1.8339081,0,3.5673065-0.9515991,4.5400085-2.5658875c0.1266937-0.2124023,13.0665894-21.4199066,33.9120941-31.0952072   c8.2987976-3.8544998,13.2837067-10.0424957,13.6797028-16.9756012c0.3414917-5.9447937-2.7319031-11.4960938-8.2187958-14.8539963   c-7.750412-4.733902-18.3979034-4.0461044-28.4794006,1.8676987   c-26.6661072,15.6201019-20.933609,57.3212967-20.6773071,59.0858994   C175.7718964,148.1307983,177.4510956,149.9002991,179.6470947,150.3450928z M201.4810944,95.9627991   c4.0098114-2.3490982,7.9910126-3.5493011,11.4756012-3.5493011c2.2998047,0,4.3848114,0.5273056,6.1209106,1.5884018   c2.0980988,1.2778015,3.2826996,3.2285004,3.1687012,5.2050018c-0.1653137,2.9072952-2.923111,5.8149948-7.5640106,7.9673004   c-12.6269989,5.8622971-22.550293,15.1753006-29.1625977,22.7548904   C186.1611023,118.3915024,189.4338074,103.0252991,201.4810944,95.9627991z"/>
                                    <path d="M155.4620972,179.5359955c0.046402,0,0.0828094,0,0.1035004,0   c1.7953949-0.0361023,3.4329071-1.0135956,4.3798981-2.5350952c0.9490051-1.5263977,1.0422058-3.4662933,0.2817078-5.0908051   c-0.0437012-0.0932922-4.4365082-9.8305969,0.403595-30.9346008c2.5299988-11.0312958-1.9790039-16.0287933-4.8894043-18.0312958   c-4.9279938-3.3783951-12.0780945-2.8920975-18.2118988,1.2471008   c-6.6201019,4.4649048-12.6681976,13.8710938-9.7941971,26.8784027   C133.8845062,178.884201,153.6513062,179.5359955,155.4620972,179.5359955z M143.4559937,132.9765015   c1.7126007-1.1538086,3.4538116-1.6708984,4.7444-1.6708984c0.6523132,0,1.1875,0.134201,1.5444031,0.3773956   c0.8567047,0.5899048,1.5133972,2.7525024,0.5590973,6.9228973c-2.8146973,12.2671051-2.9049988,21.368103-2.1964874,27.6025085   c-3.7044067-2.5923004-7.8592072-7.6265106-10.0242004-17.4258118   C135.9073944,138.9472046,141.6452026,134.1972046,143.4559937,132.9765015z"/>
                                    </g>
                                </svg>
                                Mamals Report
                            </div>
                            <div v-if="route().current('specific.mammal.report')" class="absolute right-5 h-2 w-2 rounded-full bg-cyan-400"/>
                        </NavButton>
                    </template>
                    <template v-if="user?.web?.includes('specific.pool.plan')">
                        <NavButton :href="route('specific.pool.plan')" :class="route().current('specific.pool.plan') ? 'bg-[#0B3A63] text-[#39BEFF] shadow-lg shadow-cyan-500/10' : 'text-[#AEBBC9] transition hover:bg-[#0B2E4B] hover:text-white'" class="relative flex justify-between h-12 w-full items-center rounded-xl  px-4 font-semibold mb-4">
                            <div class="flex items-center gap-x-1.5">
                                <svg height="18px" width="18px" class="fill-current" version="1.1" id="Capa_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px"
                                    viewBox="0 0 496.559 496.559" style="enable-background:new 0 0 496.559 496.559;" xml:space="preserve">
                                <g>
                                    <path d="M198.768,264.508v-33.53h99.021v33.433c14.955-8.267,32.782-10.669,49.513-7.283V58.933
                                        c0-13.675-11.092-24.754-24.756-24.754c-13.669,0-24.757,11.08-24.757,24.754v40.019h-99.021V58.933
                                        c0-13.675-11.088-24.754-24.757-24.754c-13.664,0-24.752,11.08-24.752,24.754v198.334
                                        C165.986,253.92,183.829,256.314,198.768,264.508z M297.789,131.957v66.015h-99.021v-66.015H297.789z"/>
                                    <path d="M70.334,316.768c5.028-5.012,13.766-5.02,18.794,0.009c17.503,17.487,47.979,17.471,65.45,0
                                        c4.931-4.964,13.843-4.956,18.773-0.025l0.983,0.951c8.641,8.171,19.873,12.65,31.782,12.65c12.378,0,23.996-4.817,32.766-13.602
                                        c4.98-4.987,13.778-4.979,18.758-0.008l0.987,0.935c17.547,16.648,47.315,16.262,64.527-0.901
                                        c5.06-5.045,13.766-5.045,18.794-0.017c17.503,17.517,47.996,17.517,65.499-0.017c4.964-4.963,13.762-5.003,18.79,0.041
                                        c18.05,18.017,47.434,17.992,65.482-0.008c6.448-6.44,6.448-16.892,0.017-23.337c-6.448-6.465-16.904-6.448-23.353-0.017
                                        c-5.19,5.188-13.652,5.172-18.811,0.017c-17.39-17.398-48.076-17.446-65.511,0.016c-5,4.996-13.733,4.996-18.762-0.016
                                        c-17.455-17.504-47.963-17.535-65.483,0c-5.028,5.012-13.762,5.012-18.79,0l-0.967-0.936
                                        c-17.503-16.535-47.385-16.205-64.581,0.969c-4.931,4.947-13.749,4.972-18.745-0.025l-0.95-0.921
                                        c-17.374-16.412-47.64-16.05-64.581,0.929c-4.931,4.947-13.745,4.964-18.741-0.016c-17.503-17.504-47.979-17.479-65.45-0.024
                                        c-5.238,5.195-13.701,5.172-18.843,0.008c-6.443-6.432-16.904-6.448-23.352,0.017c-6.428,6.445-6.428,16.896,0.017,23.337
                                        C22.889,334.793,52.252,334.801,70.334,316.768z"/>
                                    <path d="M468.385,359.436c-5.19,5.19-13.652,5.174-18.811,0.017c-17.39-17.398-48.076-17.446-65.511,0.016
                                        c-5,4.996-13.733,4.996-18.762-0.016c-17.455-17.512-47.963-17.528-65.483,0c-5.028,5.012-13.762,5.012-18.79,0l-0.967-0.935
                                        c-17.503-16.528-47.385-16.213-64.581,0.967c-4.931,4.947-13.749,4.972-18.745-0.024l-0.95-0.918
                                        c-17.374-16.424-47.64-16.045-64.581,0.926c-4.931,4.948-13.745,4.964-18.741-0.016c-17.503-17.503-47.979-17.479-65.45-0.024
                                        c-5.238,5.206-13.701,5.165-18.843,0.008c-6.443-6.43-16.904-6.445-23.352,0.017c-6.428,6.445-6.428,16.898,0.017,23.337
                                        c18.054,18.019,47.417,18.027,65.499-0.009c5.028-5.012,13.766-5.021,18.794,0.009c17.503,17.486,47.979,17.471,65.45,0
                                        c4.931-4.964,13.843-4.955,18.773-0.025l0.983,0.953c8.641,8.17,19.873,12.651,31.782,12.651c12.378,0,23.996-4.82,32.766-13.604
                                        c4.98-4.987,13.778-4.979,18.758-0.008l0.987,0.938c17.547,16.646,47.315,16.27,64.527-0.904c5.06-5.045,13.766-5.045,18.794-0.017
                                        c17.503,17.52,47.996,17.52,65.499-0.017c4.964-4.963,13.762-5.004,18.79,0.041c18.05,18.027,47.434,17.986,65.482-0.008
                                        c6.448-6.438,6.448-16.892,0.017-23.337C485.289,352.991,474.833,353.006,468.385,359.436z"/>
                                    <path d="M468.385,425.452c-5.19,5.188-13.652,5.174-18.811,0.016c-17.39-17.398-48.076-17.447-65.511,0.016
                                        c-5,4.996-13.733,4.996-18.762-0.016c-17.455-17.504-47.963-17.536-65.483,0c-5.028,5.012-13.762,5.012-18.79,0l-0.967-0.937
                                        c-17.503-16.526-47.385-16.213-64.581,0.969c-4.931,4.939-13.749,4.979-18.745-0.024l-0.95-0.92
                                        c-17.374-16.413-47.64-16.035-64.581,0.928c-4.931,4.939-13.745,4.973-18.741-0.016c-17.503-17.504-47.979-17.479-65.45-0.024
                                        c-5.238,5.196-13.701,5.174-18.843,0.009c-6.443-6.433-16.904-6.449-23.352,0.016c-6.428,6.445-6.428,16.898,0.017,23.336
                                        c18.054,18.02,47.417,18.027,65.499-0.008c5.028-5.012,13.766-5.02,18.794,0.008c17.503,17.495,47.979,17.463,65.45,0
                                        c4.931-4.963,13.843-4.955,18.773-0.023l0.983,0.95c8.641,8.171,19.873,12.651,31.782,12.651c12.378,0,23.996-4.818,32.766-13.602
                                        c4.98-4.98,13.778-4.988,18.758-0.008l0.987,0.934c17.547,16.641,47.315,16.27,64.527-0.902c5.06-5.043,13.766-5.043,18.794-0.016
                                        c17.503,17.527,47.996,17.511,65.499-0.016c4.964-4.973,13.762-4.996,18.79,0.04c18.05,18.026,47.434,17.986,65.482-0.009
                                        c6.448-6.438,6.448-16.891,0.017-23.336C485.289,419.002,474.833,419.019,468.385,425.452z"/>
                                </g>
                                </svg>
                                Pool Plan
                            </div>
                            <div v-if="route().current('specific.pool.plan')" class="absolute right-5 h-2 w-2 rounded-full bg-cyan-400"/>
                        </NavButton>
                    </template>
                    <template v-if="user?.web?.includes('specific.pool.report')">
                        <NavButton :href="route('specific.pool.report')" :class="route().current('specific.pool.report') ? 'bg-[#0B3A63] text-[#39BEFF] shadow-lg shadow-cyan-500/10' : 'text-[#AEBBC9] transition hover:bg-[#0B2E4B] hover:text-white'" class="relative flex justify-between h-12 w-full items-center rounded-xl  px-4 font-semibold mb-4">
                            <div class="flex items-center gap-x-1.5">
                                <svg height="18px" width="18px" class="fill-current" viewBox="0 0 24 24" version="1.1" xml:space="preserve" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                                    <g id="Guides"/>
                                    <g id="_x32_0"/>
                                    <g id="_x31_9"/>
                                    <g id="_x31_8"/>
                                    <g id="_x31_7"/>
                                    <g id="_x31_6"/>
                                    <g id="_x31_5"/>
                                    <g id="_x31_4"/>
                                    <g id="_x31_3"/>
                                    <g id="_x31_2"/>
                                    <g id="_x31_1"/>
                                    <g id="_x31_0"/>
                                    <g id="_x30_9"/>
                                    <g id="_x30_8"/>
                                    <g id="_x30_7"/>
                                    <g id="_x30_6"/>
                                    <g id="_x30_5"/>
                                    <g id="_x30_4"/>
                                    <g id="_x30_3"/>
                                    <g id="_x30_2"/>
                                    <g id="_x30_1">
                                    <path d="M12,10V7c0-0.5522461-0.4477539-1-1-1s-1,0.4477539-1,1v1H7V7c0-0.5522461-0.4477539-1-1-1S5,6.4477539,5,7v4.0474243   C2.5471802,11.9343262,2,13.1233521,2,14c0,2.7480469,5.1835938,4,10,4s10-1.2519531,10-4S16.8164063,10,12,10z M10,10v1H7v-1H10z    M12,16c-5.2495117,0-8-1.4858398-8-2c0-0.0703125,0.2016602-0.4047852,1-0.7915039V14c0,0.5522461,0.4477539,1,1,1   s1-0.4477539,1-1v-1h3v1c0,0.5522461,0.4477539,1,1,1s1-0.4477539,1-1v-2c5.2490234,0,8,1.4858398,8,2S17.2490234,16,12,16z"/>
                                    </g>
                                </svg>
                                Pool Report
                            </div>
                            <div v-if="route().current('specific.pool.report')" class="absolute right-5 h-2 w-2 rounded-full bg-cyan-400"/>
                        </NavButton>
                    </template>
                </div>
                <template v-if="user?.level === 1">
                    <div class="mt-8">
                        <p class="mb-4 text-[11px] font-semibold uppercase tracking-[3px] text-[#71839A]">
                            Access
                        </p>

                        <NavButton :href="route('super.admin.permision.web')" :class="route().current('super.admin.permision.web') ? 'bg-[#0B3A63] text-[#39BEFF] shadow-lg shadow-cyan-500/10' : 'text-[#AEBBC9] transition hover:bg-[#0B2E4B] hover:text-white'" class="relative flex justify-between h-12 w-full items-center rounded-xl  px-4 font-semibold mb-4">
                            <div class="flex items-center gap-x-1.5">
                                <svg class="fill-current" width="18px" height="18px" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path d="M3.51211712,15 L8.17190229,15 C8.05949197,14.0523506 8,13.0444554 8,12 C8,10.9555446 8.05949197,9.94764942 8.17190229,9 L3.51211712,9 C3.18046266,9.93833678 3,10.9480937 3,12 C3,13.0519063 3.18046266,14.0616632 3.51211712,15 L3.51211712,15 Z M3.93551965,16 C5.12590433,18.3953444 7.35207678,20.1851177 10.0280093,20.783292 C9.24889451,19.7227751 8.65216136,18.0371362 8.31375067,16 L3.93551965,16 L3.93551965,16 Z M20.4878829,15 C20.8195373,14.0616632 21,13.0519063 21,12 C21,10.9480937 20.8195373,9.93833678 20.4878829,9 L15.8280977,9 C15.940508,9.94764942 16,10.9555446 16,12 C16,13.0444554 15.940508,14.0523506 15.8280977,15 L20.4878829,15 L20.4878829,15 Z M20.0644804,16 L15.6862493,16 C15.3478386,18.0371362 14.7511055,19.7227751 13.9719907,20.783292 C16.6479232,20.1851177 18.8740957,18.3953444 20.0644804,16 L20.0644804,16 Z M9.18440269,15 L14.8155973,15 C14.9340177,14.0623882 15,13.0528256 15,12 C15,10.9471744 14.9340177,9.93761183 14.8155973,9 L9.18440269,9 C9.06598229,9.93761183 9,10.9471744 9,12 C9,13.0528256 9.06598229,14.0623882 9.18440269,15 L9.18440269,15 Z M9.3349823,16 C9.85717082,18.9678295 10.9180729,21 12,21 C13.0819271,21 14.1428292,18.9678295 14.6650177,16 L9.3349823,16 L9.3349823,16 Z M3.93551965,8 L8.31375067,8 C8.65216136,5.96286383 9.24889451,4.27722486 10.0280093,3.21670804 C7.35207678,3.81488234 5.12590433,5.60465556 3.93551965,8 L3.93551965,8 Z M20.0644804,8 C18.8740957,5.60465556 16.6479232,3.81488234 13.9719907,3.21670804 C14.7511055,4.27722486 15.3478386,5.96286383 15.6862493,8 L20.0644804,8 L20.0644804,8 Z M9.3349823,8 L14.6650177,8 C14.1428292,5.03217048 13.0819271,3 12,3 C10.9180729,3 9.85717082,5.03217048 9.3349823,8 L9.3349823,8 Z M12,22 C6.4771525,22 2,17.5228475 2,12 C2,6.4771525 6.4771525,2 12,2 C17.5228475,2 22,6.4771525 22,12 C22,17.5228475 17.5228475,22 12,22 Z"/>
                                </svg>
                                WEB
                            </div>
                            <div v-if="route().current('super.admin.permision.web')" class="absolute right-5 h-2 w-2 rounded-full bg-cyan-400"/>
                        </NavButton>
                        <NavButton :href="route('super.admin.permission.api')" :class="route().current('super.admin.permission.api') ? 'bg-[#0B3A63] text-[#39BEFF] shadow-lg shadow-cyan-500/10' : 'text-[#AEBBC9] transition hover:bg-[#0B2E4B] hover:text-white'" class="relative flex justify-between h-12 w-full items-center rounded-xl  px-4 font-semibold mb-4">
                            <div class="flex items-center gap-x-1.5">
                                <svg width="18px" height="18px" viewBox="0 0 1024 1024" xmlns="http://www.w3.org/2000/svg" class="icon fill-current">
                                <path d="M917.7 148.8l-42.4-42.4c-1.6-1.6-3.6-2.3-5.7-2.3s-4.1.8-5.7 2.3l-76.1 76.1a199.27 199.27 0 0 0-112.1-34.3c-51.2 0-102.4 19.5-141.5 58.6L432.3 308.7a8.03 8.03 0 0 0 0 11.3L704 591.7c1.6 1.6 3.6 2.3 5.7 2.3 2 0 4.1-.8 5.7-2.3l101.9-101.9c68.9-69 77-175.7 24.3-253.5l76.1-76.1c3.1-3.2 3.1-8.3 0-11.4zM769.1 441.7l-59.4 59.4-186.8-186.8 59.4-59.4c24.9-24.9 58.1-38.7 93.4-38.7 35.3 0 68.4 13.7 93.4 38.7 24.9 24.9 38.7 58.1 38.7 93.4 0 35.3-13.8 68.4-38.7 93.4zm-190.2 105a8.03 8.03 0 0 0-11.3 0L501 613.3 410.7 523l66.7-66.7c3.1-3.1 3.1-8.2 0-11.3L441 408.6a8.03 8.03 0 0 0-11.3 0L363 475.3l-43-43a7.85 7.85 0 0 0-5.7-2.3c-2 0-4.1.8-5.7 2.3L206.8 534.2c-68.9 69-77 175.7-24.3 253.5l-76.1 76.1a8.03 8.03 0 0 0 0 11.3l42.4 42.4c1.6 1.6 3.6 2.3 5.7 2.3s4.1-.8 5.7-2.3l76.1-76.1c33.7 22.9 72.9 34.3 112.1 34.3 51.2 0 102.4-19.5 141.5-58.6l101.9-101.9c3.1-3.1 3.1-8.2 0-11.3l-43-43 66.7-66.7c3.1-3.1 3.1-8.2 0-11.3l-36.6-36.2zM441.7 769.1a131.32 131.32 0 0 1-93.4 38.7c-35.3 0-68.4-13.7-93.4-38.7a131.32 131.32 0 0 1-38.7-93.4c0-35.3 13.7-68.4 38.7-93.4l59.4-59.4 186.8 186.8-59.4 59.4z"/>
                                </svg>
                                API
                            </div>
                            <div v-if="route().current('super.admin.permission.api')" class="absolute right-5 h-2 w-2 rounded-full bg-cyan-400"/>
                        </NavButton>
                        <NavButton :href="route('super.admin.system')" :class="route().current('super.admin.system') ? 'bg-[#0B3A63] text-[#39BEFF] shadow-lg shadow-cyan-500/10' : 'text-[#AEBBC9] transition hover:bg-[#0B2E4B] hover:text-white'" class="relative flex justify-between h-12 w-full items-center rounded-xl  px-4 font-semibold mb-4">
                            <div class="flex items-center gap-x-1.5">
                                <svg width="18px" height="18px" class="fill-current" version="1.1" id="XMLID_208_" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" 
                                    viewBox="0 0 24 24" enable-background="new 0 0 24 24" xml:space="preserve">
                                    <g id="system">
                                        <g>
                                            <path d="M19,24H5v-2h2v-2H0V0h24v20h-7v2h2V24z M9,22h6v-2H9V22z M17,18h5V2H2v16H17z M13,16h-2v-2.1c-0.4-0.1-0.7-0.2-1-0.4
                                                L8.5,15l-1.4-1.4l1.5-1.5c-0.2-0.3-0.3-0.7-0.4-1H6v-2h2.1c0.1-0.4,0.2-0.7,0.4-1L7,6.6l1.4-1.4l1.5,1.5c0.3-0.2,0.7-0.3,1-0.4V4
                                                h2v2.1c0.4,0.1,0.7,0.2,1,0.4L15.4,5l1.4,1.4L15.4,8c0.2,0.3,0.3,0.7,0.4,1H18v2h-2.1c-0.1,0.4-0.2,0.7-0.4,1l1.5,1.5l-1.4,1.4
                                                L14,13.4c-0.3,0.2-0.7,0.3-1,0.4C13,13.8,13,16,13,16z M12,8c-1.1,0-2,0.9-2,2c0,1.1,0.9,2,2,2s2-0.9,2-2S13.1,8,12,8z"/>
                                        </g>
                                    </g>
                                </svg>
                                System
                            </div>
                            <div v-if="route().current('super.admin.system')" class="absolute right-5 h-2 w-2 rounded-full bg-cyan-400"/>
                        </NavButton>
                    </div>
                </template>
            </div>
            <div class="mb-5 px-5 font-second">
                <div class="rounded-2xl border border-white/5 p-5 bg-[#39BEFF]">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="font-semibold text-white inline">
                                {{ user.position ?? 'Unrecognize position' }}
                            </h3>
                            <p class="mt-1 text-sm text-slate-200">
                                User Level {{ user?.level ?? 'Unknow' }}
                            </p>
                        </div>
                        <div class="h-3 w-3 rounded-full bg-teal-300 animate-pulse"></div>
                    </div>
                </div>
            </div>
            <div class="border-t border-white/20 p-6 grid grid-cols-1 gap-y-2">
                <div class="flex items-center py-2">
                    <img :class="showset ? 'ring-2 ring-teal-400' : ''" :src="`https://ui-avatars.com/api/?background=2DD4BF&color=ffff&name=${user?.division}`" class="h-12 w-12 rounded-xl object-cover border-2 border-sky-600">
                    <div class="ml-4 flex-1">
                        <h3 class="font-semibold text-white">
                            {{ user?.division ?? 'Unrecognize division' }}
                        </h3>
                        <p class="mt-1 text-sm text-[#8FA2B6]">
                            Setting
                        </p>
                    </div>
                    <button @click="showset = !showset" type="button" class="flex max-w-max max-h-max items-center justify-center rounded-lg text-[#8FA2B6] transition hover:bg-white/10 hover:text-white">
                        <CircleChevronUp size="25" :class="!showset ? 'rotate-0' : 'rotate-180'" class="transition-all duration-300" />
                    </button>
                </div>
                <Transition name="nested" :duration="{ enter: 900, leave: 900 }">
                    <div v-if="showset" class="grid grid-cols-1 gap-y-2">
                        <NavButton :href="route('profile.edit')" :class="route().current('profile.edit') ? 'bg-[#0B3A63] text-[#39BEFF] shadow-lg shadow-cyan-500/10' : 'text-[#AEBBC9] transition hover:bg-[#0B2E4B] hover:text-white'" class="relative flex justify-between h-12 w-full items-center rounded-xl  px-4 font-semibold menu-item">
                            <div class="flex items-center gap-x-1.5">
                                <svg class="fill-current" width="18px" height="18px" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M12,11A5,5,0,1,0,7,6,5.006,5.006,0,0,0,12,11Zm0-8A3,3,0,1,1,9,6,3,3,0,0,1,12,3ZM3,22V18a5.006,5.006,0,0,1,5-5h8a5.006,5.006,0,0,1,5,5v4a1,1,0,0,1-2,0V18a3,3,0,0,0-3-3H8a3,3,0,0,0-3,3v4a1,1,0,0,1-2,0Z"/></svg>
                                Profile
                            </div>
                            <div v-if="route().current('profile.edit')" class="absolute right-5 h-2 w-2 rounded-full bg-cyan-400"/>
                        </NavButton>
                        <NavButton :href="route('user.history', user?.user?.id)" :class="route().current('user.history') ? 'bg-[#0B3A63] text-[#39BEFF] shadow-lg shadow-cyan-500/10' : 'text-[#AEBBC9] transition hover:bg-[#0B2E4B] hover:text-white'" class="relative flex justify-between h-12 w-full items-center rounded-xl  px-4 font-semibold menu-item">
                            <div class="flex items-center gap-x-1.5">
                                <svg class="fill-current" width="18px" height="18px" viewBox="0 0 512 512" xmlns="http://www.w3.org/2000/svg"><path d="M391.69 15.94c-16.368.073-31 5.07-41.975 16.044L73.83 307.87c4.225-.493 8.42-.613 12.56-.372 3.104.18 6.177.564 9.21 1.14 13.84 2.63 26.617 8.977 37.984 17.714 27.167-24.11 141.885-119.71 141.885-119.71-40.545 46.737-88.255 89.892-120.536 140.76.593.734 1.195 1.46 1.775 2.205 15.83 20.355 26.67 45.27 29.923 69.563.955 7.135 1.235 14.277.74 21.23l181.06-181.06-7.742-4.647c-.48.215-.962.43-1.493.647l-45.254 22.627 45.254-45.254c0 .09.02.18.026.27l.072-.12 43.52 26.114c1.272-5.898 3.794-11.413 7.824-16.05 4.662-5.37 11.21-9.078 19-10.74l-26.124-43.542 15.435-9.262 11.04 18.4 42.762-42.762c21.036-21.035 26.396-41.327 23.27-60.39-1.63-9.942-5.823-19.683-11.913-28.747l-72.876 72.875 63.522-84.697c-3.586-3.89-7.52-7.585-11.752-11.03-8.926-7.268-19.102-13.37-29.695-17.936.182.177.37.35.55.527l-56.567 33.942 21.668-43.337c-1.333-.107-2.66-.187-3.974-.233-1.106-.04-2.205-.055-3.297-.05zm43.593 233.36c-5.373.6-8.696 2.71-11.058 5.43-2.093 2.41-3.55 5.79-4.127 9.872 4.65-.945 7.952-2.652 10.228-4.928 2.3-2.3 4.02-5.645 4.957-10.375zM81.69 325.282c-15.297-.065-31.403 6.298-48.342 23.08-14.82 15.01-19.83 34.54-17.672 55.385 2.17 20.985 12 42.9 26.424 59.945 2.267 2.68 4.655 5.22 7.125 7.633 3.784-12.452 22.964-33.344 33.912-49.724-7.955 21.334-13.49 43.014-12.62 65.61 7.806 4.22 16.034 7.09 24.415 8.25 19.47 2.693 40.22-3.064 61.29-23.92 11.398-11.606 15.307-29.53 12.57-49.983-2.76-20.61-12.425-43.073-26.292-60.902-13.867-17.83-31.744-30.818-50.262-34.338-3.472-.66-6.987-1.022-10.547-1.037zm-8.21 19.8a73.833 55.395 45 0 1 60.14 26.034 73.833 55.395 45 0 1 13.038 91.377 73.833 55.395 45 0 1-46.732 11.692 61.463 48 45 0 0 29.154-11.608 61.463 48 45 0 0-9.52-77.4 61.463 48 45 0 0-77.402-9.522 61.463 48 45 0 0-11.62 29.147A73.833 55.395 45 0 1 42.24 358.08a73.833 55.395 45 0 1 31.237-12.998z"/></svg>
                                History
                            </div>
                            <div v-if="route().current('user.history')" class="absolute right-5 h-2 w-2 rounded-full bg-cyan-400"/>
                        </NavButton>
                        <DropdownLink :href="route('logout')" method="post" as="button" class="text-[#AEBBC9] transition hover:bg-[#0B2E4B] hover:text-white relative flex justify-between h-12 w-full items-center rounded-xl  px-4 font-semibold menu-item">
                            Log Out
                            <svg class="fill-current" width="18px" height="18px" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                <path d="M10.2392344,0 C13.3845587,0 16.2966635,1.39466883 18.2279685,3.74426305 C18.4595621,4.02601608 18.4134356,4.43777922 18.124942,4.66396176 C17.8364485,4.89014431 17.4148346,4.84509553 17.183241,4.5633425 C15.5035716,2.51988396 12.9739849,1.30841121 10.2392344,1.30841121 C5.32416443,1.30841121 1.33971292,5.19976806 1.33971292,10 C1.33971292,14.8002319 5.32416443,18.6915888 10.2392344,18.6915888 C13.0144533,18.6915888 15.5774656,17.443711 17.2546848,15.3485857 C17.4825482,15.0639465 17.9035339,15.0136047 18.1949827,15.2361442 C18.4864315,15.4586837 18.5379776,15.8698333 18.3101142,16.1544725 C16.3816305,18.5634688 13.4311435,20 10.2392344,20 C4.58426141,20 8.8817842e-14,15.5228475 8.8817842e-14,10 C8.8817842e-14,4.4771525 4.58426141,0 10.2392344,0 Z M17.0978642,7.15999289 L19.804493,9.86662172 C20.0660882,10.1282169 20.071043,10.5473918 19.8155599,10.802875 L17.17217,13.4462648 C16.9166868,13.701748 16.497512,13.6967932 16.2359168,13.435198 C15.9743215,13.1736028 15.9693667,12.7544279 16.2248499,12.4989447 L17.7715361,10.9515085 L7.46239261,10.9518011 C7.0924411,10.9518011 6.79253615,10.6589032 6.79253615,10.2975954 C6.79253615,9.93628766 7.0924411,9.64338984 7.46239261,9.64338984 L17.7305361,9.64250854 L16.1726778,8.08517933 C15.9110825,7.82358411 15.9061278,7.40440925 16.1616109,7.14892607 C16.4170941,6.89344289 16.836269,6.89839767 17.0978642,7.15999289 Z"/>
                            </svg>
                        </DropdownLink>
                    </div>
                </Transition>
            </div>
        </aside>
        <div class="flex flex-1 flex-col overflow-hidden bg-[#F3F8FF]">
            <header class="sticky top-0 z-30 flex p-3 items-center justify-between bg-white shadow-lg px-5 lg:px-6">
                <div class="flex items-center gap-4">
                    <button  @click="openSidebar"  class="max-w-max max-h-max p-1 rounded-lg text-xl transition bg-[#0B3A63] hover:bg-[#0B2E4B] lg:hidden active:scale-95">
                        <Logs size="30" class="text-[#39BEFF]" />
                    </button>
                    <slot name="header"/>
                </div>
                <div class="md:hidden">
                    <slot name="search" />
                </div>
                <div class="flex items-center gap-x-3">   
                    <div class="relative" data-notification-popup>
                        <button type="button" @click.stop="toggleNotifications" :aria-expanded="showNotifications" aria-label="Buka notifikasi" class="relative flex size-10 sm:size-11 items-center justify-center rounded-xl border border-amber-200/80 bg-amber-50/70 text-slate-700 transition hover:bg-amber-100 active:scale-95">
                            <Bell class="size-5" :class="showNotifications ? 'text-amber-600' : 'text-slate-700'" />
                            <span v-if="unreadCount" class="absolute right-2 top-2 size-2.5 rounded-full border-2 border-amber-50 bg-orange-500"/>
                        </button>
                        <Transition enter-active-class="transition duration-200 ease-out" enter-from-class="translate-y-2 opacity-0 scale-[0.98]" enter-to-class="translate-y-0 opacity-100 scale-100" leave-active-class="transition duration-150 ease-in" leave-from-class="translate-y-0 opacity-100 scale-100" leave-to-class="translate-y-2 opacity-0 scale-[0.98]">
                            <section v-if="showNotifications" aria-label="Daftar notifikasi" class="absolute right-0 top-full z-50 mt-3 flex max-h-[min(34rem,75dvh)] w-[min(24rem,calc(100vw-1.5rem))] flex-col overflow-hidden rounded-xl border border-slate-200/90 bg-white shadow-xl shadow-slate-900/10 sm:w-80 md:w-[20.5rem] lg:w-[22rem]">
                                <!-- Header -->
                                <div class="flex items-center justify-between gap-2 border-b border-slate-100 px-3 py-3 sm:px-4">
                                    <div class="flex min-w-0 items-center gap-2">
                                        <h2 class="truncate text-xs font-semibold text-slate-800 sm:text-sm">
                                            latest notification
                                        </h2>
                                        <span v-if="unreadCount" class="shrink-0 rounded-full bg-amber-100 px-2 py-0.5 text-xs font-semibold text-amber-800">
                                            {{ unreadCount }} new
                                        </span>
                                    </div>
                                    <button v-if="unreadCount" type="button" @click="markAllAsRead" :disabled="loading || loadingall" class="shrink-0 text-xs font-medium text-cyan-600 transition hover:text-cyan-800">
                                        <template v-if="loadingall">
                                            <LoaderCircle size="15" class="text-slate-500 animate-spin" />
                                        </template>
                                        <template v-else>
                                            Mark all as read
                                        </template>
                                    </button>
                                </div>
                                <div class="min-h-0 flex-1 overflow-y-auto overscroll-contain sidebar-scroll">
                                    <div v-for="item in notifications" :key="item.id" type="button" :class="item.read ? 'bg-white' : 'bg-slate-50/40'" class="flex w-full gap-2.5 border-b border-slate-100 px-3 py-3 text-left transition hover:bg-slate-50 sm:px-4">
                                        <!-- Avatar -->
                                        <div class="relative size-8 shrink-0 sm:size-9">
                                            <img :src="item?.profile ? `/storage/${item?.profile}` : `https://ui-avatars.com/api/?background=2DD4BF&color=fff&name=${item?.name}`" :alt="item.name" class="size-full rounded-full border border-slate-200 object-cover" loading="lazy"/>
                                            <span v-if="!item.read" class="absolute -right-0.5 -bottom-0.5 size-2.5 rounded-full border-2 bg-rose-500 border-white"/>
                                        </div>

                                        <!-- Content -->
                                        <div class="min-w-0 flex-1">
                                            <div class="flex items-start justify-between gap-2">
                                                <p class="min-w-0 truncate text-xs font-semibold text-slate-800 sm:text-sm">
                                                    {{ item.name }}
                                                </p>
                                                <span class="shrink-0 pt-0.5 text-[0.625rem] text-slate-400 sm:text-xs">
                                                    {{ item.time }}
                                                </span>
                                            </div>
                                            <div class="mt-1 flex items-start justify-between gap-2">
                                                <span class="inline-block max-w-full truncate rounded border border-cyan-100 bg-cyan-50 px-1.5 py-0.5 text-[0.625rem] font-medium text-teal-700">
                                                    {{ item.division }}
                                                </span>
                                                <button v-if="!item?.read" type="button" @click="markAsRead(item)" :disabled="loading === item?.id" class="shrink-0 text-xs font-medium text-cyan-600 transition hover:text-cyan-800">
                                                    <template v-if="loading === item?.id">
                                                        <LoaderCircle size="15" class="text-slate-500 animate-spin" />
                                                    </template>
                                                    <template v-else>
                                                        Mark as read
                                                    </template>
                                                </button>
                                            </div>
                                            <div class="mt-1.5">
                                                <p :class="item?.read ? 'text-slate-400' : 'text-slate-500'" class="line-clamp-2 text-xs leading-relaxed">
                                                    {{ item.message }}
                                                </p>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Empty state -->
                                    <div v-if="!notifications.length" class="flex flex-col items-center gap-2 px-4 py-10 text-center">
                                        <Bell class="size-8 text-slate-300" />
                                        <p class="text-sm font-medium text-slate-600">
                                            No notification yet
                                        </p>
                                        <p class="text-xs text-slate-400">
                                            Latest notifications will appear here.
                                        </p>
                                    </div>
                                </div>
                                <Link :href="user?.web?.includes('specific.notification') ? route('specific.notification') : route('dashboard')" class="flex shrink-0 items-center justify-center gap-1 border-t border-slate-100 bg-slate-50/80 px-4 py-3 text-xs font-semibold text-slate-700 transition hover:bg-slate-100 sm:text-sm">
                                    Preview all notifications
                                    <ChevronRight class="size-4" />
                                </Link>
                            </section>
                        </Transition>
                    </div>
                    <img  :src="user?.user?.profile ? `/storage/${user?.user?.profile}` : `https://ui-avatars.com/api/?background=2DD4BF&color=fff&name=${user?.user?.name}`"  class="h-11 w-11 rounded-xl object-cover border-2">
                    <div class="hidden lg:block">
                        <h4 class="font-semibold text-[#0F2742]">
                            {{ user?.user?.name }}
                        </h4>
                        <p class="text-sm text-[#8FA2B6]">
                            {{ user?.position }}
                        </p>
                    </div>
                </div>
            </header>
            <main class="flex-1 overflow-y-auto p-5 lg:p-8 content-scroll bg-gradient scroll-smooth">
                <slot/>
            </main>
        </div>
    </div>
</template>

<style scoped>
.bg-gradient{
    background:
    radial-gradient(
        800px circle at -10% -20%,
        rgba(79,70,229,.08),
        transparent 50%
    ),
    radial-gradient(
        700px circle at 110% 10%,
        rgba(59,130,246,.06),
        transparent 45%
    ),
    radial-gradient(
        600px circle at 50% 120%,
        rgba(168,85,247,.05),
        transparent 45%
    ),
    linear-gradient(
        180deg,
        #fcfcff 0%,
        #f7f8ff 55%,
        #ffffff 100%
    );
}
.sidebar-scroll::-webkit-scrollbar {
    width: 6px;
}

.sidebar-scroll::-webkit-scrollbar-track {
    background: transparent;
}

.sidebar-scroll::-webkit-scrollbar-thumb {
    background: #173552;
    border-radius: 999px;
}

.sidebar-scroll::-webkit-scrollbar-thumb:hover {
    background: #24527F;
}

/* Firefox */
.sidebar-scroll {
    scrollbar-width: thin;
    scrollbar-color: #173552 transparent;
}
.content-scroll {
    scrollbar-width: thin;
    scrollbar-color: rgba(100,116,139,.35) transparent;
}

.content-scroll::-webkit-scrollbar {
    width: 8px;
    height: 8px;
}

.content-scroll::-webkit-scrollbar-track {
    background: transparent;
}

.content-scroll::-webkit-scrollbar-thumb {
    background: rgba(100,116,139,.35);
    border: 2px solid transparent;
    background-clip: content-box;
    border-radius: 9999px;
    transition: all .2s ease;
}

.content-scroll::-webkit-scrollbar-thumb:hover {
    background: rgba(100,116,139,.55);
    background-clip: content-box;
}

.content-scroll::-webkit-scrollbar-corner {
    background: transparent;
}
.nested-enter-active,
.nested-leave-active {
    transition: all 0.9s ease-in-out;
}

.nested-enter-active .menu-item,
.nested-leave-active .menu-item {
    transition: all 0.3s ease-in-out;
}

/* ENTER */
.nested-enter-from .menu-item {
    opacity: 0;
    transform: translateY(20px);
}

.nested-enter-active .menu-item:nth-child(2) {
    transition-delay: 300ms;
}
.nested-enter-active .menu-item:nth-child(3) {
    transition-delay: 600ms;
}


/* LEAVE (dari bawah ke atas) */
.nested-leave-to .menu-item {
    opacity: 0;
    transform: translateY(20px);
}

.nested-leave-active .menu-item:nth-child(1) {
    transition-delay: 600ms;
}

.nested-leave-active .menu-item:nth-child(2) {
    transition-delay: 300ms;
}
.nested-leave-active .menu-item:nth-child(3) {
    transition-delay: 0ms;
}
</style>