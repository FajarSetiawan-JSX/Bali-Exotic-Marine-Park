<script setup>
import FormLoading from '@/Components/FormLoading.vue';
import { X, Plus, Copy } from 'lucide-vue-next';
import { onMounted, ref } from 'vue';
import axios from 'axios';
import { eror } from '@/Helper/Toast';
import { formatRupiah } from '@/Helper/Rupiah';
import { formatDate } from '@/Helper/FormatDate';
import { formatDateTime } from '@/Helper/FormatDateTime';

const props = defineProps(['order']);
const emit = defineEmits(['close']);
const show = ref(false);
onMounted(()=>{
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
                            Preview purchase order
                        </h2>
                        <p class="text-sm text-slate-500">Detail of the purchase order.</p>
                    </div>
                    <button type="button" @click="emit('close')" class="rounded-lg p-2 transition hover:bg-slate-100">
                        <X size="20" />
                    </button>
                </div>
                <div class="mt-4 max-h-80 w-full space-y-4 overflow-y-auto text-left">
                    <div class="flex flex-wrap gap-2 text-xs font-medium">
                        <template v-if="props?.order?.status == 'Urgent'">
                            <span class="rounded-full bg-orange-50-50 px-3 py-1 text-orange-600">● Urgent</span>
                        </template>
                        <template v-if="props?.order?.status == 'Incident'">
                            <span class="rounded-full bg-red-50 px-3 py-1 text-red-600">● Incident</span>
                        </template>
                        <template v-if="props?.order?.status == 'Normal'">
                            <span class="rounded-full bg-slate-50 px-3 py-1 text-slate-600">● Normal</span>
                        </template>

                        <template v-if="props?.order?.type == 'New'">
                            <span class="rounded-full bg-violet-50 px-3 py-1 text-violet-600">New</span>
                        </template>
                        <template v-if="props?.order?.type == 'Addition'">
                            <span class="rounded-full bg-sky-50 px-3 py-1 text-sky-600">Addition</span>
                        </template>

                        <template v-if="props?.order?.category == 'Project'">
                            <span class="rounded-full bg-emerald-100 px-3 py-1 text-emerald-600">Project</span>
                        </template>
                        <template v-if="props?.order?.category == 'Operational'">
                            <span class="rounded-full bg-purple-100 px-3 py-1 text-purple-600">Operational</span>
                        </template>
                        <template v-if="props?.order?.category == 'Loss and Break'">
                            <span class="rounded-full bg-yellow-100 px-3 py-1 text-yellow-600">Loss and Break</span>
                        </template>
                    </div>
                    <div>
                        <p class="text-xs font-semibold uppercase text-slate-400">Item</p>
                        <p class="text-sm font-bold text-slate-900">{{ props?.order?.item }}</p>
                    </div>
                    <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
                        <p class="text-xs text-slate-500">Price</p>
                        <p class="text-md font-bold text-slate-900">{{ formatRupiah(props?.order?.nominal) }}</p>
                        <div class="mt-3 grid grid-cols-1 gap-3 border-t border-slate-200 pt-3 sm:grid-cols-2">
                            <div>
                                <p class="text-xs text-slate-500">Nomor VA</p>
                                <p class="flex items-center gap-2 text-sm font-semibold text-slate-900">{{ props?.order?.rekening }} <Copy size="14" class="text-slate-400" /></p>
                            </div>
                            <div>
                                <p class="text-xs text-slate-500">Duration (days)</p>
                                <p class="text-sm font-semibold text-slate-900">{{ props?.order?.duration }} Days</p>
                            </div>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div class="rounded-2xl border border-slate-200 p-4">
                            <div>
                                <p class="text-xs font-semibold uppercase text-slate-400">Officer</p>
                                <p class="text-sm font-semibold text-slate-900">{{ props?.order?.officer?.name }}</p>
                                <p class="text-xs text-slate-500">{{ props?.order?.officer?.division }}</p>
                            </div>
                        </div>
                        <div class="rounded-2xl border border-slate-200 p-4">
                            <div>
                                <p class="text-xs font-semibold uppercase text-slate-400">SUPERVISOR</p>
                                <p class="text-sm font-semibold text-slate-900">{{ props?.order?.officer?.spv }}</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-3 rounded-2xl border border-slate-200 p-4">
                            <Calendar size="18" class="shrink-0 text-slate-400" />
                            <div>
                                <p class="text-xs font-semibold uppercase text-slate-400">Date Create</p>
                                <p class="text-sm font-semibold text-slate-900">{{ formatDate(props?.order?.date) }}</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-3 rounded-2xl border border-slate-200 p-4">
                            <CircleCheck size="18" class="shrink-0 text-emerald-500" />
                            <div>
                                <p class="text-xs font-semibold uppercase text-slate-400">Date Confirm</p>
                                <p class="text-sm font-semibold text-slate-900">{{ formatDateTime(props?.order?.approve?.at) }}</p>
                            </div>
                        </div>
                    </div>
                    <div>
                        <p class="text-xs font-semibold uppercase text-slate-400">Remark</p>
                        <p class="mt-1 rounded-2xl bg-slate-50 p-4 text-sm text-slate-700">{{ props?.order?.remark }}</p>
                    </div>
                </div>
            </div>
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