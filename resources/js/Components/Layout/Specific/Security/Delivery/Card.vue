<script setup>
import { Box,  Check,  CalendarDays,  ClockFading,  ArrowUpRight,  ArrowDownLeft,  ShieldCheck,  HandCoins } from 'lucide-vue-next';
import { formatDate } from '@/Helper/FormatDate';

const props = defineProps(['delivery']);
const emit = defineEmits(['done']);
</script>

<template>
    <article class="w-full overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="relative aspect-video w-full bg-slate-200 sm:aspect-[2/1]">
            <img :src="props?.delivery?.img ? `storage/${props?.delivery?.img}` : 'assets/emptycard.jpg'" alt="Perlengkapan operasional" class="size-full object-cover"/>
            <div class="absolute inset-x-3 bottom-3 flex items-center justify-between gap-2 sm:inset-x-4 sm:bottom-4">
                <span class="inline-flex items-center gap-1.5 rounded-lg bg-white px-2.5 py-1.5 text-xs font-medium text-slate-700 shadow-sm sm:text-sm">
                    <Box class="size-3.5 sm:size-4" :stroke-width="1.75" />
                    {{ props?.delivery?.type }}
                </span>
            </div>
        </div>
        <div class="p-4 sm:p-5 md:p-6">
            <div class="flex items-center justify-between gap-3">
                <p class="truncate text-xs text-slate-500 sm:text-sm" v-if="props?.delivery?.received_at">{{ props?.delivery?.received_at }}</p>
                <template v-if="props?.delivery?.status">
                    <span class="inline-flex shrink-0 items-center gap-1.5 rounded-lg bg-emerald-50 px-2.5 py-1 text-xs font-medium text-emerald-700 ring-1 ring-emerald-200 sm:text-sm">
                        <Check class="size-3.5 sm:size-4" :stroke-width="2.25" />
                        Received
                    </span>
                </template>
                <template v-else>
                    <span class="inline-flex shrink-0 items-center gap-1.5 rounded-lg bg-red-50 px-2.5 py-1 text-xs font-medium text-red-700 ring-1 ring-red-200 sm:text-sm">
                        <ClockFading class="size-3.5 sm:size-4" :stroke-width="2.25" />
                        Waiting
                    </span>
                </template>
            </div>
            <h3 class="mt-3 text-base font-bold text-slate-900 sm:text-lg md:text-xl">
                {{ props?.delivery?.information ?? '' }}
            </h3>
            <div class="mt-2 flex flex-wrap items-center gap-x-3 gap-y-1 text-xs text-slate-500 sm:text-sm">
                <span class="inline-flex items-center gap-1.5">
                    <CalendarDays class="size-4" :stroke-width="1.75" />
                    {{ formatDate(props?.delivery?.officer?.date) }}
                </span>
            </div>
            <div class="mt-5 space-y-4">
                <div class="flex items-center gap-3 sm:gap-4">
                    <div class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-slate-100 text-slate-600 sm:size-12">
                        <ArrowUpRight class="size-4 sm:size-5" :stroke-width="1.75" />
                    </div>
                    <div class="min-w-0">
                        <p class="text-xs text-slate-500">Sender</p>
                        <p class="truncate text-sm font-semibold text-slate-900 md:text-base">
                            {{ props?.delivery?.sender }}
                        </p>
                    </div>
                </div>

                <div class="flex items-center gap-3 sm:gap-4">
                    <div class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-teal-50 text-teal-700 sm:size-12">
                        <ArrowDownLeft class="size-4 sm:size-5" :stroke-width="1.75" />
                    </div>
                    <div class="min-w-0">
                        <p class="text-xs text-slate-500">Receiver</p>
                        <p class="truncate text-sm font-semibold text-slate-900 md:text-base">
                            {{ props?.delivery?.receiver }}
                        </p>
                    </div>
                </div>
            </div>
            <div class="mt-5 flex items-center justify-between gap-3 border-t border-slate-200 pt-4">
                <div class="flex min-w-0 items-center gap-3">
                    <img :src="props?.delivery?.officer?.profile ? `storage/${props?.delivery?.officer?.profile}` : `https://ui-avatars.com/api/?background=2DD4BF&color=ffff&name=${props?.delivery?.officer?.name}`" class="flex size-10 shrink-0 items-center justify-center rounded-full bg-slate-100 text-xs font-semibold text-slate-500 sm:size-12 sm:text-sm">
                    <div class="min-w-0">
                        <p class="text-xs text-slate-500">Officer</p>
                        <p class="flex items-center gap-1.5 text-sm font-semibold text-slate-900 md:text-base">
                            <span class="truncate">{{ props?.delivery?.officer?.name }}</span>
                            <ShieldCheck class="size-4 shrink-0 text-teal-600" :stroke-width="1.75" />
                        </p>
                    </div>
                </div>
                <button v-if="!props?.delivery?.received_at" type="button" @click="emit('done', props?.delivery)" aria-label="Lihat detail pengiriman" class="flex size-10 shrink-0 items-center justify-center rounded-full bg-slate-100 text-slate-500 transition hover:bg-slate-200 focus-visible:ring-2 focus-visible:ring-teal-500 focus-visible:outline-none sm:size-12">
                    <HandCoins class="size-4 sm:size-5" :stroke-width="1.75" />
                </button>
            </div>
        </div>
    </article>
</template>
