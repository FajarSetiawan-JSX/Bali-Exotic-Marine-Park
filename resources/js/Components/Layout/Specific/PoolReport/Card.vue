
<script setup>
import { ref } from 'vue';
import { Waves, ChevronUp, ChevronDown, ShieldCheck, FlaskConical, ClipboardList, Pencil, Trash2 } from 'lucide-vue-next';

const props = defineProps(['report']);
const expanded = ref(false);
const emit = defineEmits(['edit', 'delete']);
</script>

<template>
    <article :class="expanded ? 'border border-sky-400' : 'border-0'" class="w-full overflow-hidden rounded-xl bg-white shadow-md">
        <button type="button" @click="expanded = !expanded" class="flex w-full items-center gap-3 px-3 py-3 text-left transition hover:bg-slate-50 sm:px-4">
            <span class="min-w-0 flex-1">
                <span class="flex flex-wrap items-center gap-1.5 text-xs font-semibold text-slate-800">
                    <span>{{ props?.report?.date }}</span>
                    <span class="rounded bg-slate-100 px-2 py-1 text-xs font-medium text-slate-600">{{ props?.report?.time }}</span>
                </span>
                <span class="mt-1 flex items-center gap-1.5 text-xs text-slate-500">
                    <ShieldCheck :size="14" class="shrink-0 text-amber-600" />
                    <span class="truncate">Officer: {{ props?.report?.officer?.name }}</span>
                </span>
            </span>
            <span class="hidden shrink-0 items-center gap-1 rounded-full bg-emerald-100 px-3 py-1 text-xs font-medium text-emerald-700 sm:flex"><span class="size-2 rounded-full bg-emerald-500"></span> {{ props?.report?.pool }}</span>
            <span class="flex size-7 shrink-0 items-center justify-center rounded-full bg-slate-100 text-slate-500">
                <ChevronUp v-if="expanded" :size="16" />
                <ChevronDown v-else :size="16" />
            </span>
        </button>

        <Transition
            enter-active-class="transition-all duration-300 ease-out"
            enter-from-class="grid-rows-[0fr] opacity-0"
            enter-to-class="grid-rows-[1fr] opacity-100"
            leave-active-class="transition-all duration-200 ease-in"
            leave-from-class="grid-rows-[1fr] opacity-100"
            leave-to-class="grid-rows-[0fr] opacity-0"
        >
            <div v-if="expanded" class="grid grid-rows-[1fr] border-t border-slate-100">
                <div class="min-h-0 overflow-hidden">
                    <div class="p-3 sm:p-4">
                        <div class="mb-4 flex flex-col gap-3 rounded-xl border border-slate-200 p-3 sm:flex-row sm:items-center sm:justify-between">
                            <div class="flex items-center gap-3">
                                <div class="flex size-10 shrink-0 items-center justify-center rounded-full border border-amber-400 bg-amber-50 text-amber-700 sm:size-12"><ShieldCheck :size="20" /></div>
                                <div class="min-w-0">
                                    <div class="flex flex-wrap items-center gap-1.5 text-sm font-bold text-slate-800">
                                        {{ props?.report?.officer?.name }}
                                        <span class="inline-flex items-center gap-1 rounded-full bg-blue-50 px-2 py-1 text-xs font-medium text-blue-600"><ShieldCheck :size="12" /> {{ props?.report?.officer?.division }}</span>
                                    </div>
                                    <p class="mt-1 text-xs text-slate-500">Position: {{ props?.report?.officer?.position }}</p>
                                </div>
                            </div>
                            <div class="text-left text-xs sm:text-right">
                                <p class="text-slate-400">Date & time</p>
                                <p class="font-semibold text-slate-700">{{ props?.report?.date }}, {{ props?.report?.time }}</p>
                                <p class="text-emerald-600">Shift Pagi</p>
                            </div>
                        </div>

                        <div class="mb-3 flex flex-wrap items-center justify-between gap-2">
                            <h3 class="flex items-center gap-2 text-xs font-bold tracking-wide text-slate-600"><FlaskConical :size="16" class="text-sky-600" /> Pool Report / Water Quality</h3>
                        </div>

                        <div class="grid grid-cols-2 gap-x-4 gap-y-5 border-b border-slate-100 py-3 sm:grid-cols-3 lg:grid-cols-5">
                            <div><p class="text-xs text-slate-500">pH</p><p class="mt-1 text-lg font-bold leading-tight text-slate-800">{{ props?.report?.ph }} <span class="text-xs font-medium text-slate-500">pH</span></p></div>
                            <div v-if="props?.report?.c"><p class="text-xs text-slate-500">Suhu</p><p class="mt-1 text-lg font-bold leading-tight text-slate-800">{{ props?.report?.c }} <span class="text-xs font-medium text-slate-500">°C</span></p></div>
                            <div><p class="text-xs text-slate-500">Salinitas</p><p class="mt-1 text-lg font-bold leading-tight text-slate-800">{{ props?.report?.sanalitas }} <span class="text-xs font-medium text-slate-500">ppt</span></p></div>
                            <div v-if="props?.report?.chlorine"><p class="text-xs text-slate-500">Free Chlorine</p><p class="mt-1 text-lg font-bold leading-tight text-slate-800">{{ props?.report?.chlorine }} <span class="text-xs font-medium text-slate-500">ppm</span></p></div>
                            <div v-if="props?.report?.alkanilitas"><p class="text-xs text-slate-500">Alkalinitas</p><p class="mt-1 text-lg font-bold leading-tight text-slate-800">{{ props?.report?.alkanilitas }} <span class="text-xs font-medium text-slate-500">ppm</span></p></div>
                            <div><p class="text-xs text-slate-500">ORP</p><p class="mt-1 text-lg font-bold leading-tight text-slate-800">{{ props?.report?.orp }} <span class="text-xs font-medium text-slate-500">mV</span></p></div>
                        </div>

                        <div class="mt-3 flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                            <div class="min-w-0 flex-1">
                                <h4 class="mb-1 flex items-center gap-1.5 text-xs font-semibold text-slate-600"><ClipboardList :size="16" /> Remark / caption</h4>
                                <p class="text-xs leading-relaxed text-slate-500">{{ props?.report?.remark ?? '' }}</p>
                            </div>
                            <div class="flex shrink-0 gap-2 sm:pt-1">
                                <button type="button" @click.stop="emit('edit')" class="inline-flex items-center justify-center gap-1.5 rounded-lg border border-sky-200 bg-sky-50 px-3 py-2 text-xs font-medium text-sky-600 transition hover:bg-sky-100"><Pencil :size="14" /> Edit</button>
                                <button type="button" @click.stop="emit('delete')" class="inline-flex items-center justify-center gap-1.5 rounded-lg border border-red-200 bg-red-50 px-3 py-2 text-xs font-medium text-red-500 transition hover:bg-red-100"><Trash2 :size="14" /> Hapus</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </Transition>
    </article>
</template>
