<script setup>
import { onBeforeUnmount, onMounted, ref } from 'vue'
import { Ellipsis, Check, Package, Banknote, Zap, Truck, Clock, TriangleAlert, Flag, CalendarCheck2, ClockCheck, BanknoteX, X } from 'lucide-vue-next'
import { formatRupiah } from '@/Helper/Rupiah';
import { usePage } from '@inertiajs/vue3';
import { formatDateTime } from '@/Helper/FormatDateTime';

const user = usePage().props?.auth;
const isOpen = ref(false)
const dropdown = ref(null)
const props = defineProps(['order']);
const emit = defineEmits(['confirm', 'reject', 'arrival']);
function toogle() {
    isOpen.value = !isOpen.value
}

function closeDropdown(event) {
    if (dropdown.value && !dropdown.value.contains(event.target)) {
        isOpen.value = false
    }
}

onMounted(() => document.addEventListener('click', closeDropdown))
onBeforeUnmount(() => document.removeEventListener('click', closeDropdown))
</script>

<template>
    <article class="w-full rounded-xl border border-slate-200 bg-white p-4 text-slate-800 shadow-sm sm:p-6">
        <div class="flex items-center justify-between">
            <span class="text-xs text-slate-500 sm:text-sm">{{ props?.order?.date }}</span>
            <div ref="dropdown" class="relative">
                <button type="button" @click.stop="toogle" class="relative z-20 rounded-md p-1 text-slate-500 hover:bg-slate-100" :class="{ 'bg-slate-100': isOpen }">
                    <Ellipsis class="size-4" />
                </button>
                <div @click.stop v-if="isOpen" class="absolute right-0 top-full z-20 mt-2 w-52 rounded-xl border border-slate-200 bg-white shadow-lg sm:w-56">
                    <p class="border-b border-slate-100 px-4 py-3 text-base font-semibold sm:text-lg">Purchase order</p>
                    <div class="p-1.5 space-y-2">
                        <button type="button" @click="emit('confirm', props?.order)" v-if="user?.api?.includes('specific.purchase.order.approve') && (props?.order?.approve == null || props?.order?.approve?.approved === false)" class="flex w-full items-center gap-3 rounded-lg bg-emerald-50 px-3 py-2 text-sm hover:bg-emerald-100 text-emerald-400 active:scale-95 transition-all duration-300">
                            <Check class="size-4" /> Confirmation
                        </button>
                        <button type="button" @click="emit('reject', props?.order)" v-if="user?.api?.includes('specific.purchase.order.approve') && (props?.order?.approve == null || props?.order?.approve?.approved === false)" class="flex w-full items-center gap-3 rounded-lg bg-red-50 px-3 py-2 text-sm hover:bg-red-100 text-red-400 active:scale-95 transition-all duration-300">
                            <X class="size-4" /> Reject
                        </button>
                        <button type="button" @click="emit('arrival', props?.order)" class="flex w-full items-center gap-3 rounded-lg bg-yellow-50 px-3 py-2 text-sm text-yellow-400 hover:bg-yellow-100 active:scale-95 transition-all duration-300">
                            <Package class="size-4" /> Arrival
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-4 flex items-center gap-3">
            <img :src="props?.order?.officer?.profile ? `storage/${props?.order?.officer?.profile}` : `https://ui-avatars.com/api/?background=2DD4BF&color=ffff&name=${props?.order?.officer?.name}`" class="grid size-10 shrink-0 place-items-center rounded-full bg-sky-100 text-xs font-medium text-sky-500"/>
            <div>
                <p class="text-sm font-medium">{{ props?.order?.officer?.name }}</p>
                <p class="text-xs text-slate-500">{{ props?.order?.officer?.division }}</p>
            </div>
        </div>
        <div class="flex flex-wrap items-center justify-start gap-3 mt-4">
            <div>
                <template v-if="props?.order?.category == 'Operational'">
                    <span class="inline-block rounded-md bg-sky-100 px-2 py-1 text-xs text-sky-600">Operational</span>
                </template>
                <template v-else-if="props?.order?.category == 'Project'">
                    <span class="inline-block rounded-md bg-emerald-50 px-2 py-1 text-xs text-emerald-600">Project</span>
                </template>
                <template v-else>
                    <span class="inline-block rounded-md bg-rose-50 px-2 py-1 text-xs text-rose-600">Loss and Break</span>
                </template>
            </div>
            <div>
                <template v-if="props?.order?.type == 'Addition'">
                    <span class="inline-block rounded-md bg-emerald-100 px-2 py-1 text-xs text-emerald-600">Addition</span>
                </template>
                <template v-else>
                    <span class="inline-block rounded-md bg-blue-100 px-2 py-1 text-xs text-blue-600">New</span>
                </template>
            </div>
        </div>

        <h3 class="mt-3 text-base font-semibold sm:text-lg">{{ props?.order?.item }}</h3>
        <p class="text-xs text-slate-500">{{ props?.order?.remark ?? '' }}</p>

        <p class="mt-6 text-xs text-slate-500">Nominal purchase order</p>
        <p class="mt-1 text-2xl font-bold sm:text-3xl">{{ formatRupiah(props?.order?.nominal) }}</p>
        <div class="mt-2 flex items-center justify-between">
            <template v-if="props?.order?.status == 'Urgent'">
                <span class="flex items-center gap-1.5 rounded-md bg-red-50 px-2 py-1.5 text-xs text-red-500">
                    <Zap class="size-4" /> Urgent
                </span>
            </template>
            <template v-else-if="props?.order?.status == 'Incidental'">
                <span class="flex items-center gap-1.5 rounded-md bg-orange-50 px-2 py-1.5 text-xs text-orange-500">
                    <TriangleAlert class="size-4" /> Incidental
                </span>
            </template>
            <template v-else>
                <span class="flex items-center gap-1.5 rounded-md bg-slate-50 px-2 py-1.5 text-xs text-slate-500">
                    <Flag class="size-4" /> Normal
                </span>
            </template>
            <span class="flex items-center gap-1.5 text-xs text-slate-500"><Truck class="size-4" /> Estimated {{ props?.order?.duration }} days</span>
        </div>

        <div class="mt-3 border-t border-slate-200 pt-4 grid grid-cols-2 gap-3">
            <div>
                <p class="text-xs text-slate-500">Supplier</p>
                <p class="mt-2 text-sm font-medium">{{ props?.order?.supplier }}</p>
            </div>
            <div>
                <p class="flex items-center gap-2 text-xs text-slate-500"><Banknote class="size-4" /> Supplier bank / VA</p>
                <div class="mt-2 flex items-center gap-3">
                    <span class="text-sm">{{ props?.order?.rekening }}</span>
                </div>
            </div>
        </div>

        <div class="mt-4 flex items-center justify-between border-t border-slate-200 pt-4 text-xs">
            <template v-if="props?.order?.approve">
                <template v-if="Boolean(props?.order?.approve?.approved)">
                    <span class="flex items-center gap-1.5 text-emerald-600"><ClockCheck class="size-4" /> Approved by {{ props?.order?.officer?.spv }}</span>
                    <span class="text-emerald-600 flex items-center justify-start gap-x-1"><CalendarCheck2 class="size-4" /> {{formatDateTime(props?.order?.approve?.at) }}</span>
                </template>
                <template v-else>
                    <span class="flex items-center gap-1.5 text-red-600"><ClockCheck class="size-4" /> Rejected by {{ props?.order?.officer?.spv }}</span>
                    <span class="text-red-600 flex items-center justify-start gap-x-1"><CalendarCheck2 class="size-4" />{{formatDateTime(props?.order?.approve?.at) }}</span>
                </template>
            </template>
            <template v-else>
                <span class="flex items-center gap-1.5 text-slate-500"><Clock class="size-4" /> waiting <span class="text-slate-900">{{ props?.order?.officer?.spv }}</span> approval</span>
            </template>
        </div>
    </article>
</template>
