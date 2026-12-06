<script setup>
import { Building2, X, ClipboardList } from 'lucide-vue-next';
import { ref } from 'vue';
import { onMounted } from 'vue';
import { formatDateTime } from '@/Helper/FormatDateTime';

const emit = defineEmits(['close']);
const props = defineProps(['item']);
const show = ref(false);
onMounted(async () => {
    setTimeout(() => {
        show.value = true;
    }, 500);
});
</script>

<template>
    <div class="fixed inset-0 z-[9999] flex items-center justify-center bg-gradient-to-br from-indigo-950/95 via-violet-900/85 to-fuchsia-900/90 backdrop-blur-sm p-4">
        <div data-aos="zoom-in" class="w-full max-w-sm md:max-w-md rounded-2xl md:rounded-3xl bg-white shadow-2xl overflow-hidden">
            <div class="flex items-center justify-between border-b border-slate-200 px-5 md:px-6 py-4 md:py-5">
                <div>
                    <h2 class="text-base md:text-lg font-semibold text-slate-900">
                        Detail {{ props?.item?.name }} item
                    </h2>
                    <p class="text-xs md:text-sm text-slate-500 flex items-center justify-start gap-x-2"><Building2 class="size-4" />{{ props?.item?.division }} 
                        <template v-if="props?.item?.category == 'Peralatan'">
                            <span class="px-1 rounded-sm bg-sky-200 text-sky-600">{{ props?.item?.category }}</span>
                        </template>
                        <template v-else-if="props?.item?.category == 'Persediaan'">
                            <span class="px-1 rounded-sm bg-rose-200 text-rose-600">{{ props?.item?.category }}</span>
                        </template>
                        <template v-else>
                            <span class="px-1 rounded-sm bg-emerald-200 text-emerald-600">{{ props?.item?.category }}</span>
                        </template>
                    </p>
                </div>
                <button type="button" @click="emit('close')" class="rounded-lg p-1.5 text-slate-400 transition hover:bg-slate-100 hover:text-slate-600">
                    <X :size="18" />
                </button>
            </div>
            <div class="space-y-4 px-5 md:px-6 py-5 max-h-80 overflow-y-scroll font-second">
                <section class="grid gap-2">
                    <h3 class="text-sm font-medium text-slate-700">Quantity & condition</h3>
                    <div class="grid grid-cols-3 gap-2">
                        <div class="grid justify-items-center gap-0.5 rounded-2xl border border-emerald-100 bg-emerald-50 p-3">
                            <span class="text-xs font-bold uppercase tracking-wider text-emerald-600">Normal</span>
                            <span class="text-xl font-bold text-slate-800">{{ props?.item?.normal }}</span>
                            <span class="text-xs text-teal-600 text-center">Ready to use</span>
                        </div>
                        <div class="grid justify-items-center gap-0.5 rounded-2xl border border-amber-100 bg-amber-50 p-3">
                            <span class="text-xs font-bold uppercase tracking-wider text-amber-600">Maintenance</span>
                            <span class="text-xl font-bold text-slate-800">{{ props?.item?.maintenance }}</span>
                            <span class="text-xs text-amber-500 text-center">On maintenance</span>
                        </div>
                        <div class="grid justify-items-center gap-0.5 rounded-2xl border border-rose-100 bg-rose-50 p-3">
                            <span class="text-xs font-bold uppercase tracking-wider text-rose-600">Damaged</span>
                            <span class="text-xl font-bold text-slate-800">{{ props?.item?.damaged }}</span>
                            <span class="text-xs text-rose-500 text-center">need to replaced</span>
                        </div>
                    </div>
                    <div class="flex items-center justify-between rounded-2xl border border-slate-200 bg-slate-50 p-3">
                        <div class="flex items-center gap-3">
                            <span class="grid size-9 place-items-center rounded-lg bg-emerald-100 text-emerald-600"><ClipboardList class="size-4" /></span>
                            <span class="text-sm text-slate-600">Total Quantity</span>
                        </div>
                        <span class="rounded-xl border border-slate-200 bg-white px-3 py-1 text-lg font-bold text-slate-800">{{ props?.item?.total }}</span>
                    </div>
                </section>
        
                <section v-if="props?.item?.img" class="grid gap-2">
                    <h3 class="text-sm font-medium text-slate-700">Item Image</h3>
                    <div class="relative aspect-video overflow-hidden rounded-2xl group">
                        <img :src="`/storage/${props?.item?.img}`" :alt="props?.item?.name" class="size-full object-cover" />
                        <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent" />
                        <div class="absolute inset-x-3 bottom-3 hidden group-hover:flex items-end justify-between gap-2 text-white transition-all duration-300">
                            <div class="min-w-0">
                                <p class="truncate text-sm font-semibold">{{ props?.item?.name }}</p>
                                <p class="text-xs opacity-80">Posted at: {{ formatDateTime(props?.item?.date) }}</p>
                            </div>
                        </div>
                    </div>
                </section>
            </div>
            <div class="flex-shrink-0 border-t border-slate-200 bg-white px-6 py-4">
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