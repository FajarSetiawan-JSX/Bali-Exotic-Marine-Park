<script setup>
import { X, Package, Store, Truck, DollarSign, Box, ShieldX } from 'lucide-vue-next';
import { onMounted } from 'vue';
import { formatDateTime } from '@/Helper/FormatDateTime';
import { formatRupiah } from '@/Helper/Rupiah';

const emit = defineEmits(['close']);
const props = defineProps(['order']);

onMounted(()=>{
})
</script>

<template>
    <div class="fixed inset-0 z-[9999] flex items-center justify-center bg-gradient-to-br from-indigo-950/95 via-violet-900/85 to-fuchsia-900/90 backdrop-blur-sm p-4">
        <div data-aos="zoom-in" class="flex flex-col w-full max-w-sm md:max-w-md max-h-[90vh] rounded-2xl md:rounded-3xl bg-slate-50 shadow-2xl overflow-hidden">
            <div class="border-b border-slate-200 px-5 md:px-6 py-4 md:py-5">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-x-3">
                        <div class="flex items-center justify-center size-10 rounded-xl bg-emerald-50 text-emerald-500"><Package :size="18" /></div>
                        <div>
                            <p class="text-xs font-semibold uppercase text-emerald-500">Receiving good</p>
                            <h2 class="text-sm md:text-md font-bold text-slate-900">logistics report from purchase order</h2>
                        </div>
                    </div>
                    <button type="button" @click="emit('close')" class="rounded-lg p-1.5 text-slate-400 transition hover:bg-slate-100 hover:text-slate-600">
                        <X :size="18" />
                    </button>
                </div>
                <p class="text-xs text-slate-500 mt-2">{{ props?.order?.arrive?.date }}</p>
            </div>
            <div class="space-y-4 px-5 md:px-6 py-5 max-h-80 overflow-y-auto font-second">
                <template v-if="props?.order?.confirm == 'reject'">
                    <p class="flex items-center justify-center gap-x-1 text-xs text-red-500"><ShieldX size="15" />This purchase order has not been approved by the {{ props?.order?.officer?.spv }}.</p>
                </template>
                <template v-else>
                    <template v-if="props?.order?.arrive">
                        <div class="grid grid-cols-2 gap-5">
                            <div>
                                <div class="flex items-center justify-start gap-x-2 text-slate-500">
                                    <Store size="18" />
                                    <span class="text-sm">Supplier</span>
                                </div>
                                <p class="text-base mt-1">{{ props?.order?.arrive?.supplier }}</p>
                            </div>
                            <div>
                                <div class="flex items-center justify-start gap-x-2 text-slate-500">
                                    <Package size="18" />
                                    <span class="text-sm">Item</span>
                                </div>
                                <p class="text-base mt-1">{{ props?.order?.arrive?.item }}</p>
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-5">
                            <div>
                                <div class="flex items-center justify-start gap-x-2 text-slate-500">
                                    <DollarSign size="18" />
                                    <span class="text-sm">Price</span>
                                </div>
                                <p class="text-base mt-1">{{ formatRupiah(props?.order?.arrive?.nominal) }}</p>
                            </div>
                            <div>
                                <div class="flex items-center justify-start gap-x-2 text-slate-500">
                                    <Box size="18" />
                                    <span class="text-sm">PCS</span>
                                </div>
                                <p class="text-base mt-1">{{ props?.order?.arrive?.pcs }}</p>
                            </div>
                        </div>
                        <div>
                            <span class="text-sm text-slate-500">Remark</span>
                            <p class="text-base">{{ props?.order?.arrive?.remark }}</p>
                        </div>
                        <img v-if="props?.order?.arrive?.img" :src="`storage/${props?.order?.arrive?.img}`" alt="" class="w-full max-w-80 max-h-60 mx-auto rounded-2xl border border-slate-200 object-cover">
                    </template>
                    <template v-else>
                        <p class="flex items-center justify-center gap-x-2 text-md text-red-500"><Truck size="20" />The item is currently being shipped.</p>
                    </template>
                </template>
            </div>
        </div>
    </div>
</template>