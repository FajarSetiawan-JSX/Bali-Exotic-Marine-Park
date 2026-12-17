<script setup>
import { ChevronDown, ChevronUp, ClipboardCheck, ShieldAlert, CircleCheck, ArrowRight } from 'lucide-vue-next';
import { onMounted, ref } from 'vue';
import Menu from '@/Components/Menu.vue';
import { formatDateTime } from '@/Helper/FormatDateTime';
import { formatDate } from '@/Helper/FormatDate';
import { formatTime } from '@/Helper/FormatTime';

const props = defineProps(['basic']);
const isOpen = ref(false);
onMounted(() => {
    console.log(props?.basic);
});
</script>

<template>
    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
        <button @click="isOpen = !isOpen" type="button" class="flex w-full flex-wrap items-start gap-3 px-4 py-4 text-left sm:px-5">
            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-cyan-50 text-cyan-600">
                <ClipboardCheck :size="18" />
            </div>

            <div class="min-w-0 flex-1">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="text-sm font-bold text-slate-800">{{ props?.basic?.user }}</span>
                    <span class="rounded-full bg-cyan-50 px-2 py-0.5 text-xs font-semibold text-cyan-600">{{ props?.basic?.templete }}</span>
                </div>
                <p class="mt-0.5 text-xs text-slate-500">{{ props?.basic?.division }} • {{ props?.basic?.position }}</p>
            </div>

            <div class="flex shrink-0 items-center gap-2">
                <span v-if="props?.basic?.done" class="hidden items-center gap-1 rounded-full border border-emerald-200 bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-600 sm:inline-flex">
                    <CircleCheck :size="12" /> Done • {{ formatDateTime(props?.basic?.at) }}
                </span>
                <span class="hidden items-center gap-1 rounded-full border border-slate-200 bg-white px-2.5 py-1 text-xs font-semibold text-slate-600 sm:inline-flex">
                    <ShieldAlert :size="12" /> 0 Incidents
                </span>
                <span class="flex h-8 w-8 items-center justify-center rounded-lg border border-slate-200 text-slate-500">
                    <component :is="isOpen ? ChevronUp : ChevronDown" :size="14" />
                </span>
            </div>
        </button>

        <Transition enter-active-class="transition duration-300 ease-out" enter-from-class="opacity-0 -translate-y-2" enter-to-class="opacity-100 translate-y-0" leave-active-class="transition duration-200 ease-in" leave-from-class="opacity-100 translate-y-0" leave-to-class="opacity-0 -translate-y-2">
            <div v-if="isOpen" class="border-t border-slate-100">
                <div class="grid gap-3 p-4 sm:grid-cols-2 sm:p-5 lg:grid-cols-4">
                    <div class="rounded-lg border border-slate-200 bg-slate-50/60 p-3">
                        <p class="text-xs font-semibold uppercase text-slate-500">Working Hours</p>
                        <p class="mt-1 text-sm font-bold text-slate-800">{{ formatTime(props?.basic?.time?.start) }} – {{ formatTime(props?.basic?.time?.end) }}</p>
                        <p class="mt-0.5 text-xs text-slate-500">{{ formatDate(props?.basic?.date?.date) }}</p>
                    </div>
                    <div class="rounded-lg border border-slate-200 bg-slate-50/60 p-3">
                        <p class="text-xs font-semibold uppercase text-slate-500">Sheet Completion</p>
                        <template v-if="props?.basic?.done">
                            <p class="mt-1 text-sm font-bold text-slate-800">Done</p>
                            <p class="mt-0.5 text-xs text-slate-500">{{ formatDateTime(props?.basic?.at) }}</p>
                        </template>
                        <template v-else>
                            <p class="mt-1 text-sm font-bold text-slate-800">Not Done</p>
                        </template>
                    </div>
                    <div class="rounded-lg border border-slate-200 bg-slate-50/60 p-3">
                        <p class="text-xs font-semibold uppercase text-slate-500">Head Division</p>
                        <template v-if="props?.basic?.approve">
                            <p class="mt-1 text-sm font-bold text-emerald-700">Approved</p>
                            <p class="mt-0.5 text-xs text-slate-500">{{ props?.basic?.approve.by }}</p>
                        </template>
                        <template v-else>
                            <p class="mt-1 text-sm font-bold text-red-500">Unapproved</p>
                        </template>
                    </div>
                    <div class="rounded-lg border border-slate-200 bg-slate-50/60 p-3">
                        <p class="text-xs font-semibold uppercase text-slate-500">Supervisor</p>
                        <template v-if="props?.basic?.approve && props?.basic?.approve?.acknowledged">
                            <p class="mt-1 text-sm font-bold text-emerald-700">Acknowledged</p>
                            <p class="mt-0.5 text-xs text-slate-500">{{ props?.basic?.approve?.acknowledged?.by }}</p>
                        </template>
                    </div>

                    <div v-if="props?.basic?.detail" class="rounded-lg border border-slate-200 bg-slate-50/60 p-3 sm:col-span-2 lg:col-span-4">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <p class="text-xs font-semibold uppercase text-slate-500">Handover Notes</p>
                        </div>
                        <p class="mt-1 text-xs leading-5 text-slate-600">
                            {{ props?.basic?.detail }}
                        </p>
                    </div>
                </div>

                <div class="flex flex-wrap items-center justify-between gap-2 border-t border-slate-100 bg-slate-50/60 px-4 py-3 sm:px-5">
                    <p class="font-mono text-xs text-slate-500">{{ formatDateTime(props?.basic?.tanggal) }}</p>
                    <Menu :href="route('daily.basic.detail', props?.basic?.id)" class="inline-flex items-center gap-1.5 rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs font-bold text-slate-700 transition hover:bg-slate-50 active:scale-95">
                        Go to Sheet <ArrowRight :size="12" />
                    </Menu>
                </div>
            </div>
        </Transition>
    </div>
</template>