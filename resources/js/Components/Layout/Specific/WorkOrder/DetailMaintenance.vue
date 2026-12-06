<script setup>
import { X, Bell, BadgeCheck, CalendarDays, Building2, Package, Info } from 'lucide-vue-next';
import { onMounted } from 'vue';
import { formatDateTime } from '@/Helper/FormatDateTime';
import { ref } from 'vue';
import { formatDate } from '@/Helper/FormatDate';

const emit = defineEmits(['close']);
const props = defineProps(['maintenance']);
const show = ref(false);
onMounted(()=>{
    setTimeout(() => {
        show.value = true;
    }, 100);
})
</script>

<template>
    <div class="fixed inset-0 z-[9999] flex items-center justify-center bg-gradient-to-br from-indigo-950/95 via-violet-900/85 to-fuchsia-900/90 backdrop-blur-sm p-4">
        <div data-aos="zoom-in" class="flex flex-col w-full max-w-sm md:max-w-md max-h-[90vh] rounded-2xl md:rounded-3xl bg-slate-50 shadow-2xl overflow-hidden">
            <div class="flex items-center justify-between border-b border-slate-200 px-5 md:px-6 py-4 md:py-5">
                <div class="space-y-1">
                    <div class="flex items-center justify-start flex-wrap gap-1.5">
                        <h2 class="text-sm md:text-md font-semibold text-slate-900">Detail Maintenance</h2>
                        <template v-if="props?.maintenance?.status == 'pending'">
                            <span class="inline-flex items-center gap-1 rounded-full border border-red-200 bg-red-50 px-2 py-1 text-xs font-medium text-red-600">
                                <span class="size-2 rounded-full bg-red-500" />Pending
                            </span>
                        </template>
                        <template v-else-if="props?.maintenance?.status == 'done'">
                            <span class="inline-flex items-center gap-1 rounded-full border border-emerald-200 bg-emerald-50 px-2 py-1 text-xs font-medium text-emerald-600">
                                <span class="size-2 rounded-full bg-emerald-500" />Done
                            </span>
                        </template>
                        <template v-else-if="props?.maintenance?.status == 'process'">
                            <span class="inline-flex items-center gap-1 rounded-full border border-blue-200 bg-blue-50 px-2 py-1 text-xs font-medium text-blue-600">
                                <span class="size-2 rounded-full bg-blue-500" />Processing
                            </span>
                        </template>
                        
                    </div>
                    <p class="flex w-full items-center gap-2 text-xs text-slate-400"><CalendarDays class="size-4" />{{ formatDateTime(props?.maintenance?.date) }}</p>
                </div>
                
                <button type="button" @click="emit('close')" class="rounded-lg p-1.5 text-slate-400 transition hover:bg-slate-100 hover:text-slate-600">
                    <X :size="18" />
                </button>
            </div>
            <div class="space-y-4 px-5 md:px-6 py-5 max-h-80 overflow-y-auto font-second">
                <Transition name="fade-up">
                    <section v-if="show" class="space-y-4 font-second">
                        <div class="w-full space-y-2">
                            <h3 class="text-xs font-semibold uppercase tracking-wider text-slate-400">Detail Author</h3>
                            <div class="rounded-xl border border-slate-200 bg-white p-2">
                                <div class="min-w-0 p-2">
                                    <p class="flex items-center gap-2 text-sm font-bold text-slate-900">
                                        {{ props?.maintenance?.workorder?.position ?? '' }}
                                    </p>
                                    <p class="truncate text-xs text-slate-500">{{ props?.maintenance?.workorder?.division ?? '' }}</p>
                                </div>
                            </div>
                        </div>

                        <div class="w-full space-y-2">
                            <h3 class="text-xs font-semibold uppercase tracking-wider text-slate-400">Detail Item</h3>
                            <div class="grid w-full items-center gap-3 rounded-xl border border-slate-200 bg-white p-4 sm:grid-cols-[1fr_auto]">
                                <div class="min-w-0">
                                    <p class="text-sm font-bold text-slate-900 sm:text-lg">{{ props?.maintenance?.item?.name }}</p>
                                    <p class="mt-1 flex flex-wrap items-center gap-2 text-xs text-slate-500">
                                        <span class="rounded bg-slate-100 px-2 py-1 font-mono">Category: {{ props?.maintenance?.item?.category }}</span>
                                    </p>
                                </div>
                                <span class="inline-flex w-full items-center justify-center gap-2 rounded-lg bg-slate-900 px-3 py-2 text-xs font-semibold text-white sm:w-auto">
                                    <Package class="size-4" />{{ props?.maintenance?.workorder?.quantity }} Unit
                                </span>
                            </div>
                        </div>

                        <div v-if="props?.maintenance?.workorder?.img" class="w-full space-y-2">
                            <h3 class="text-xs font-semibold uppercase tracking-wider text-slate-400">Image</h3>
                            <div class="w-full overflow-hidden rounded-xl border border-slate-200 bg-white">
                                <div class="grid w-full place-items-center bg-slate-100">
                                    <img :src="`storage/${props?.maintenance?.workorder?.img}`" alt="MacBook_Pro_16_Setup.png" class="h-40 w-full object-contain sm:h-52" />
                                </div>
                            </div>
                        </div>

                        <div v-if="props?.maintenance?.status != 'pending'" class="w-full space-y-2">
                            <h3 class="text-xs font-semibold uppercase tracking-wider text-slate-400">Timeline</h3>
                            <div class="grid w-full gap-3 sm:grid-cols-2">
                                <div class="flex w-full items-center gap-3 rounded-xl border border-slate-200 bg-white p-4">
                                    <span class="grid size-10 shrink-0 place-items-center rounded-lg bg-emerald-100 text-emerald-600"><CalendarDays class="size-5" /></span>
                                    <div>
                                        <p class="text-xs font-medium uppercase text-slate-400">Start</p>
                                        <p class="text-sm font-bold text-slate-800">{{ formatDate(props?.maintenance?.start_at) }}</p>
                                    </div>
                                </div>
                                <div class="flex w-full items-center gap-3 rounded-xl border border-slate-200 bg-white p-4">
                                    <span class="grid size-10 shrink-0 place-items-center rounded-lg bg-amber-100 text-amber-600"><CalendarDays class="size-5" /></span>
                                    <div>
                                        <p class="text-xs font-medium uppercase text-slate-400">End</p>
                                        <p class="text-sm font-bold text-slate-800">{{ formatDate(props?.maintenance?.end_at) }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div v-if="props?.maintenance?.status == 'done'" class="w-full space-y-2">
                            <h3 class="text-xs font-semibold uppercase tracking-wider text-slate-400">Note</h3>
                            <p class="flex w-full items-start gap-2 rounded-xl border border-amber-200 bg-amber-50 p-4 text-xs text-amber-900 sm:text-sm">
                                <Info class="mt-1 size-4 shrink-0 text-amber-500" />
                                <span>Mohon pastikan spesifikasi RAM 36GB dan unit cadangan terdistribusi sebelum jadwal kickoff project quarter 4. Prioritas mendesak.</span>
                            </p>
                        </div>
                    </section>
                </Transition>
            </div>
            <div class="h-2 w-full" />
        </div>
    </div>
</template>
<style scoped>
.fade-up-enter-active { transition: opacity 0.5s ease, transform 0.5s ease; }
.fade-up-enter-from { opacity: 0; transform: translateY(1rem); }
@media (prefers-reduced-motion: reduce) { .fade-up-enter-active { transition: none; } }
</style>