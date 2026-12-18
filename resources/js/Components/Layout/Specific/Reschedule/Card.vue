<script setup>
import { formatDateTime } from '@/Helper/FormatDateTime';
import { formatTime } from '@/Helper/FormatTime';
import { ArrowDown, ArrowLeftRight, Calendar, Check, X } from 'lucide-vue-next';
import { usePage } from '@inertiajs/vue3';
import axios from 'axios';
import { onMounted, ref } from 'vue';
import FullScreenLoading from '@/Components/FullScreenLoading.vue';
import LoadingPrimary from '../../LoadingPrimary.vue';
import { eror, succes } from '@/Helper/Toast';

const user = usePage().props?.auth;
const emit = defineEmits(['successacknowledged', 'successapproval']);
const props = defineProps(['reschedule'])
const loading = ref(false);
async function approve(value) {
    try{
        loading.value = true;
        const response = await axios.patch(route('specific.reschedule.approval', props?.reschedule?.approve?.id), {
            approve: value
        });
        succes('Success',`Reschedule request ${value == 'approved' ? 'approved' : 'rejected'} successfully.`);
        emit('successapproval', response?.data?.data);
    }catch(error){
        eror(error?.response?.status, error?.response?.data?.message);
    }finally{
        loading.value = false;
    }
}
async function acknowledged() {
    try{
        loading.value = true;
        const response = await axios.patch(route('specific.reschedule.acknowledged', props?.reschedule?.approve?.acknowledged?.id));
        succes('Success','Reschedule request acknowledged successfully.');
        emit('successacknowledged', response?.data?.data);
    }catch(error){
        eror(error?.response?.status, error?.response?.data?.message);
    }finally{
        loading.value = false;
    }
}
onMounted(() => {
    console.log(props?.reschedule);
})
</script>

<template>
    <div class="grid grid-cols-[44px_minmax(0,1fr)] gap-3 rounded-xl border border-gray-200 bg-white p-3 shadow-sm sm:grid-cols-[56px_minmax(0,1fr)] sm:gap-4 sm:p-5 lg:grid-cols-[56px_minmax(0,1fr)_130px]">
        <div class="flex flex-col items-center gap-3 pt-1">
            <img :src="props?.reschedule?.from?.templete?.user?.profile ? `storage/${props?.reschedule?.from?.templete?.user?.profile}` : `https://ui-avatars.com/api/?background=2DD4BF&color=fff&name=${props?.reschedule?.from?.templete?.user?.name}`" alt="Sarah Jenkins" class="h-11 w-11 rounded-full object-cover"/>
            <ArrowDown class="text-gray-400 text-[2px]" />
            <img :src="props?.reschedule?.to?.templete?.user?.profile ? `storage/${props?.reschedule?.to?.templete?.user?.profile}` : `https://ui-avatars.com/api/?background=2DD4BF&color=fff&name=${props?.reschedule?.to?.templete?.user?.name}`" alt="Sarah Jenkins" class="h-11 w-11 rounded-full object-cover"/>
        </div>
        <div class="min-w-0">
            <div class="mb-3 flex flex-col gap-2 sm:flex-row sm:items-start sm:justify-between">
                <div>
                    <template v-if="props?.reschedule?.approve?.approve">
                        <template v-if="props?.reschedule?.approve?.approve == 'approved'">
                            <div class="px-2 rounded-lg max-w-max bg-emerald-200 text-emerald-500 text-xs flex items-center gap-1">
                                <Check class="text-xs" size="15" /> Approved
                            </div>
                            <div v-if="props?.reschedule?.approve?.acknowledged?.acknowledged" class="px-2 mt-1.5 rounded-lg flex items-start gap-1 bg-emerald-200 text-emerald-500 text-xs">
                                <Check class="text-xs" size="15" /> Acknowledged
                            </div>
                        </template>
                        <template v-else>
                            <div class="px-2 rounded-lg max-w-max bg-red-200 text-red-500 text-xs flex items-start gap-1">
                               <X class="text-xs" size="15" /> Rejected
                            </div>
                        </template>
                    </template>
                    <template v-else>
                        <div class="px-2 rounded-lg bg-orange-200 text-orange-500 text-xs">
                            waiting for approval
                        </div>
                    </template>
                    
                </div>

                <span class="text-xs text-gray-500 sm:text-right">
                    Submitted at {{ formatDateTime(props?.reschedule?.at) }}
                </span>
            </div>
            <div class="flex flex-col gap-3 rounded-lg border border-gray-200 bg-gray-50 p-3 lg:flex-row lg:items-center lg:gap-4">
                <div class="min-w-0 flex-1">
                    <p class="text-xs text-gray-400">From</p>
                    <p class="break-words text-xs font-semibold text-gray-700">
                        {{ props?.reschedule?.from?.templete.name }} • {{ props?.reschedule?.from?.templete?.templetetime?.start }} - {{ props?.reschedule?.from?.templete?.templetetime?.end }}
                    </p>
                    <p class="break-words text-xs text-gray-500">{{ props?.reschedule?.from?.templete?.user?.name }}</p>
                    <p class="break-words text-xs text-gray-800">{{ props?.reschedule?.from?.templete?.user?.division }}</p>
                    <p class="break-words text-xs text-gray-500">{{ props?.reschedule?.from?.templete?.user?.position }}</p>
                    <p class="break-words text-xs text-gray-500 flex items-center justify-start gap-1"><Calendar size="14" /> {{ props?.reschedule?.from?.date }}</p>
                </div>
                <ArrowLeftRight class="h-5 w-5 shrink-0 rotate-90 text-sky-600 lg:rotate-0" />
                <div class="min-w-0 flex-1">
                    <p class="text-xs text-gray-400">To</p>
                    <p class="break-words text-xs font-semibold text-sky-600">
                        {{ props?.reschedule?.to?.templete.name }} • {{ formatTime(props?.reschedule?.to?.templete?.templetetime?.time?.start) }} - {{ formatTime(props?.reschedule?.to?.templete?.templetetime?.time?.end) }}
                    </p>
                    <p class="break-words text-xs text-gray-500">{{ props?.reschedule?.to?.templete?.user?.name }}</p>
                    <p class="break-words text-xs text-gray-800">{{ props?.reschedule?.to?.templete?.user?.division }}</p>
                    <p class="break-words text-xs text-gray-500">{{ props?.reschedule?.to?.templete?.user?.position }}</p>
                    <p class="break-words text-xs text-gray-500 flex items-center justify-start gap-1"><Calendar size="14" /> {{ props?.reschedule?.to?.date }}</p>
                </div>
            </div>
            <div class="mt-3 break-words border-l-4 border-sky-300 pl-2.5 text-xs italic leading-relaxed text-gray-500">
            “{{ props?.reschedule?.text}}”
            </div>
        </div>
        <div v-if="user?.level == 3 && user?.role == 'Head' && !props?.reschedule?.approve?.approve" class="col-span-full flex gap-2 border-t border-gray-200 pt-3 lg:col-span-1 lg:flex-col lg:justify-center lg:gap-2 lg:border-l lg:border-t-0 lg:pl-5 lg:pt-0">
            <button type="button" @click="approve('approved')" class="rounded-md bg-sky-600 px-3 py-2 text-[11px] font-medium text-white transition hover:bg-sky-700">
                ✓ Approve
            </button>
            <button type="button" @click="approve('rejected')" class="rounded-md bg-gray-200 px-3 py-2 text-[11px] font-medium text-gray-600 transition hover:bg-gray-300">
                ⊗ Decline
            </button>
        </div>
        <div v-if="user?.level == 2 && !props?.reschedule?.approve?.acknowledged?.acknowledged && props?.reschedule?.approve?.approve == 'approved'" class="col-span-full flex border-t border-gray-200 pt-3 lg:col-span-1 lg:items-center lg:justify-center lg:border-l lg:border-t-0 lg:pl-5 lg:pt-0">
            <button type="button" @click="acknowledged" class="w-full rounded-md bg-sky-600 px-3 py-2 text-xs font-medium text-white transition hover:bg-sky-700 lg:w-auto">
                ✓ Acknowledge
            </button>
        </div>
    </div>
    <FullScreenLoading v-if="loading">
        <LoadingPrimary />
    </FullScreenLoading>
</template>