<script setup>
import FullScreenLoading from '@/Components/FullScreenLoading.vue';
import LoadingPrimary from '@/Components/Layout/LoadingPrimary.vue';
import { eror, succes } from '@/Helper/Toast';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';
import { ArrowLeft, FileText, Upload, X } from 'lucide-vue-next';
import { onMounted, onUnmounted, ref } from 'vue';
import axios from 'axios';
import Menu from '@/Components/Menu.vue';

const props = defineProps(['chimestry', 'mamals', 'bloods']);
const fileInput = ref(null);
const fileName = ref('');
const previewUrl = ref('');
const isImage = ref(false);
const oldImg = ref('');
const err = ref({});
const loading = ref(false);
const mamals = ref([]);
const form = ref({
    blood: '',
    mamal: '',
    alb: '',
    alp: '',
    alt: '',
    amy: '',
    tbil: '',
    bun: '',
    ca: '',
    phos: '',
    cre: '',
    glu: '',
    na_plus: '',
    k_plus: '',
    tp: '',
    glob: '',
    hem: '',
    lip: '',
    ict: '',
    note: '',
    img: null,
    remove_img: false,
});

function clearPreview() {
    if (previewUrl.value.startsWith('blob:')) {
        URL.revokeObjectURL(previewUrl.value);
    }
    previewUrl.value = '';
}

function pickFile(e) {
    const file = e.target.files?.[0];
    if (!file) return;
    clearPreview();
    form.value.img = file;
    fileName.value = file.name;
    isImage.value = file.type.startsWith('image/');
    previewUrl.value = isImage.value ? URL.createObjectURL(file) : '';
}

function removeFile() {
    if (fileInput.value) fileInput.value.value = '';

    if (form.value.img) {
        clearPreview();
        form.value.img = null;

        if (oldImg.value && !form.value.remove_img) {
            const existingPath = props.chimestry.img;
            fileName.value = existingPath.split('/').pop();
            isImage.value = /\.(jpe?g|png)$/i.test(existingPath);
            previewUrl.value = isImage.value ? oldImg.value : '';
            return;
        }
    } else if (oldImg.value) {
        form.value.remove_img = true;
    }

    fileName.value = '';
    isImage.value = false;
    clearPreview();
}

async function update() {
    try {
        err.value = {};
        loading.value = true;
        const data = new FormData();
        data.append('blood', form.value.blood);
        data.append('mamal', form.value.mamal);
        data.append('alb', form.value.alb);
        data.append('alp', form.value.alp);
        data.append('alt', form.value.alt);
        data.append('amy', form.value.amy);
        data.append('tbil', form.value.tbil);
        data.append('bun', form.value.bun);
        data.append('ca', form.value.ca);
        data.append('phos', form.value.phos);
        data.append('cre', form.value.cre);
        data.append('glu', form.value.glu);
        data.append('na_plus', form.value.na_plus);
        data.append('k_plus', form.value.k_plus);
        data.append('tp', form.value.tp);
        data.append('glob', form.value.glob);
        data.append('hem', form.value.hem);
        data.append('lip', form.value.lip);
        data.append('ict', form.value.ict);
        data.append('note', form.value.note);
        if (form.value.img) {
            data.append('img', form.value.img);
        }
        data.append('remove_img', form.value.remove_img ? '1' : '0');
        data.append('_method', 'PATCH');
        await axios.post(route('specific.chimestry.update', props?.chimestry?.id), data);
        succes('Success', 'Chimestry report updated successfully');
    } catch (error) {
        if (error?.response?.status === 422) {
            err.value = error.response.data.errors;
        }
        eror(error?.response?.status, error?.response?.data?.message);
    } finally {
        loading.value = false;
    }
}
onMounted(() => {
    mamals.value = props?.mamals || [];
    form.value.blood = props?.chimestry?.blood_check_id ?? '';
    form.value.mamal = props?.chimestry?.mammal_id ?? '';
    form.value.alb = props?.chimestry?.alb ?? '';
    form.value.alp = props?.chimestry?.alp ?? '';
    form.value.alt = props?.chimestry?.alt ?? '';
    form.value.amy = props?.chimestry?.amy ?? '';
    form.value.tbil = props?.chimestry?.tbil ?? '';
    form.value.bun = props?.chimestry?.bun ?? '';
    form.value.ca = props?.chimestry?.ca ?? '';
    form.value.phos = props?.chimestry?.phos ?? '';
    form.value.cre = props?.chimestry?.cre ?? '';
    form.value.glu = props?.chimestry?.glu ?? '';
    form.value.na_plus = props?.chimestry?.na_plus ?? '';
    form.value.k_plus = props?.chimestry?.k_plus ?? '';
    form.value.tp = props?.chimestry?.tp ?? '';
    form.value.glob = props?.chimestry?.glob ?? '';
    form.value.hem = props?.chimestry?.hem ?? '';
    form.value.lip = props?.chimestry?.lip ?? '';
    form.value.ict = props?.chimestry?.ict ?? '';
    form.value.note = props?.chimestry?.note ?? '';
    oldImg.value = props?.chimestry?.img ? `/storage/${props?.chimestry?.img}` : '';
    if (oldImg.value) {
        fileName.value = props?.chimestry?.img.split('/').pop();
        isImage.value = /\.(jpe?g|png)$/i.test(props?.chimestry?.img);
        previewUrl.value = isImage.value ? oldImg.value : '';
    }
});

onUnmounted(clearPreview);
</script>

<template>
    <Head title="Chimestry Edit" />
    <AuthenticatedLayout>
        <template #header>
            <h1 class="font-semibold">Chimestry Edit</h1>
        </template>
        <section data-aos="fade-up" class="rounded-2xl bg-linear-to-r from-[#06263f] via-[#00677c] to-[#009ab8] p-5 shadow-sm sm:p-7 font-second">
            <div class="grid items-center gap-5 md:grid-cols-[1fr_auto] md:gap-8">
                <div data-aos="fade-right" data-aos-delay="100" class="min-w-0">
                    <div class="mb-3 inline-flex items-center gap-2 rounded-full border border-cyan-300/20 bg-cyan-400/10 px-3 py-1 text-xs font-semibold uppercase tracking-wide text-cyan-300">
                        <span class="h-1.5 w-1.5 rounded-full bg-cyan-300" />
                        Veterinary Laboratory Form
                    </div>
                    <h1 class="text-lg font-bold tracking-tight text-white sm:text-xl">Chimestry Report</h1>
                    <p class="mt-1 max-w-xl text-xs leading-5 text-white sm:text-sm">
                        Chimestry laboratory entry sheet. Enter each measured parameter below; values support up to two decimal places.
                    </p>
                </div>

                <Menu data-aos="zoom-in" data-aos-delay="200" :href="route('specific.chimestry')" class="w-full rounded-lg bg-black px-4 py-2.5 text-xs font-semibold text-white shadow-md shadow-emerald-500/20 transition hover:bg-slate-900 text-center flex items-center justify-center gap-2 active:scale-95">
                    <ArrowLeft class="text-xs" size="15" />
                    Back
                </Menu>
            </div>
        </section>

        <form action="" @submit.prevent="update" class="space-y-3 mt-5">
            <section class="grid gap-3 sm:grid-cols-2 font-second">
                <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5 font-second">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div class="flex items-center gap-2">
                            <span class="rounded-md bg-slate-50 px-1.5 py-0.5 text-xs font-bold text-slate-600">#1</span>
                            <h3 class="text-sm font-bold text-slate-800">Mamal</h3>
                        </div>
                    </div>
                    <select v-model="form.mamal" class="w-full mt-1 rounded-lg border border-slate-300 px-3 py-2 text-sm md:text-base text-slate-800 focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500">
                        <option value="" disabled selected>Select Mammal</option>
                        <option v-for="value in mamals" :value="value.id">{{ value.name }}</option>
                    </select>
                    <p v-if="err.mamal" class="mt-1 text-xs text-red-500">{{ err.mamal[0] }}</p>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5 font-second">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div class="flex items-center gap-2">
                            <span class="rounded-md bg-slate-50 px-1.5 py-0.5 text-xs font-bold text-slate-600">#2</span>
                            <h3 class="text-sm font-bold text-slate-800">Type</h3>
                        </div>
                    </div>
                    <select v-model="form.blood" class="w-full mt-1 rounded-lg border border-slate-300 px-3 py-2 text-sm md:text-base text-slate-800 focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500">
                        <option value="" disabled selected>Select Type</option>
                        <option v-for="value in props?.bloods" :value="value.id">{{ value.name }}</option>
                    </select>
                    <p v-if="err.blood" class="mt-1 text-xs text-red-500">{{ err.blood[0] }}</p>
                </div>
            </section>

            <section class="grid gap-3 sm:grid-cols-2 font-second">
                <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5 font-second">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div class="flex items-center gap-2">
                            <span class="rounded-md bg-slate-50 px-1.5 py-0.5 text-xs font-bold text-slate-600">#3</span>
                            <h3 class="text-sm font-bold text-slate-800">ALB</h3>
                        </div>
                        <span class="ml-auto rounded-full border border-slate-200 bg-slate-50 px-2.5 py-0.5 font-mono text-xs text-slate-500">Ref: 4.11–5.19 g/dL</span>
                    </div>
                    <input v-model.number="form.alb" type="number" min="0" inputmode="decimal" step="0.01" placeholder="0.00" required class="w-full mt-1 resize-none rounded-lg border border-slate-300 px-3 py-2 text-sm md:text-base text-slate-800 placeholder:text-slate-400 focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500" />
                    <p v-if="err.alb" class="mt-1 text-xs text-red-500">{{ err.alb[0] }}</p>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5 font-second">
                    <div class="flex items-center gap-2">
                        <span class="rounded-md bg-slate-50 px-1.5 py-0.5 text-xs font-bold text-slate-600">#4</span>
                        <h3 class="text-sm font-bold text-slate-800">ALP</h3>
                        <span class="ml-auto rounded-full border border-slate-200 bg-slate-50 px-2.5 py-0.5 font-mono text-xs text-slate-500">Ref: 0.00–1444.80 U/L</span>
                    </div>
                    <input v-model.number="form.alp" type="number" min="0" inputmode="decimal" step="0.01" placeholder="0.00" required class="w-full mt-1 rounded-lg border border-slate-300 px-3 py-2 text-sm md:text-base text-slate-800 placeholder:text-slate-400 focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500" />
                    <p v-if="err.alp" class="mt-1 text-xs text-red-500">{{ err.alp[0] }}</p>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5 font-second">
                    <div class="flex items-center gap-2">
                        <span class="rounded-md bg-slate-50 px-1.5 py-0.5 text-xs font-bold text-slate-600">#5</span>
                        <h3 class="text-sm font-bold text-slate-800">ALT</h3>
                        <span class="ml-auto rounded-full border border-slate-200 bg-slate-50 px-2.5 py-0.5 font-mono text-xs text-slate-500">Ref: 18.43–125.03 U/L</span>
                    </div>
                    <input v-model.number="form.alt" type="number" min="0" inputmode="decimal" step="0.01" placeholder="0.00" required class="w-full mt-1 rounded-lg border border-slate-300 px-3 py-2 text-sm md:text-base text-slate-800 placeholder:text-slate-400 focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500" />
                    <p v-if="err.alt" class="mt-1 text-xs text-red-500">{{ err.alt[0] }}</p>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5 font-second">
                    <div class="flex items-center gap-2">
                        <span class="rounded-md bg-slate-50 px-1.5 py-0.5 text-xs font-bold text-slate-600">#6</span>
                        <h3 class="text-sm font-bold text-slate-800">AMY</h3>
                        <span class="ml-auto rounded-full border border-slate-200 bg-slate-50 px-2.5 py-0.5 font-mono text-xs text-slate-500">Ref: 0.00–&lt;3.00 U/L</span>
                    </div>
                    <input v-model.number="form.amy" type="number" min="0" inputmode="decimal" step="0.01" placeholder="0.00" required class="w-full mt-1 rounded-lg border border-slate-300 px-3 py-2 text-sm md:text-base text-slate-800 placeholder:text-slate-400 focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500" />
                    <p v-if="err.amy" class="mt-1 text-xs text-red-500">{{ err.amy[0] }}</p>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5 font-second">
                    <div class="flex items-center gap-2">
                        <span class="rounded-md bg-slate-50 px-1.5 py-0.5 text-xs font-bold text-slate-600">#7</span>
                        <h3 class="text-sm font-bold text-slate-800">TBIL</h3>
                        <span class="ml-auto rounded-full border border-slate-200 bg-slate-50 px-2.5 py-0.5 font-mono text-xs text-slate-500">Ref: 0.02–0.32 mg/dL</span>
                    </div>
                    <input v-model.number="form.tbil" type="number" min="0" inputmode="decimal" step="0.01" placeholder="0.00" required class="w-full mt-1 rounded-lg border border-slate-300 px-3 py-2 text-sm md:text-base text-slate-800 placeholder:text-slate-400 focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500" />
                    <p v-if="err.tbil" class="mt-1 text-xs text-red-500">{{ err.tbil[0] }}</p>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5 font-second">
                    <div class="flex items-center gap-2">
                        <span class="rounded-md bg-slate-50 px-1.5 py-0.5 text-xs font-bold text-slate-600">#8</span>
                        <h3 class="text-sm font-bold text-slate-800">BUN</h3>
                        <span class="ml-auto rounded-full border border-slate-200 bg-slate-50 px-2.5 py-0.5 font-mono text-xs text-slate-500">Ref: 34.41–59.37 mg/dL</span>
                    </div>
                    <input v-model.number="form.bun" type="number" min="0" inputmode="decimal" step="0.01" placeholder="0.00" required class="w-full mt-1 rounded-lg border border-slate-300 px-3 py-2 text-sm md:text-base text-slate-800 placeholder:text-slate-400 focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500" />
                    <p v-if="err.bun" class="mt-1 text-xs text-red-500">{{ err.bun[0] }}</p>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5 font-second">
                    <div class="flex items-center gap-2">
                        <span class="rounded-md bg-slate-50 px-1.5 py-0.5 text-xs font-bold text-slate-600">#9</span>
                        <h3 class="text-sm font-bold text-slate-800">CA</h3>
                        <span class="ml-auto rounded-full border border-slate-200 bg-slate-50 px-2.5 py-0.5 font-mono text-xs text-slate-500">Ref: 8.50–9.88 mg/dL</span>
                    </div>
                    <input v-model.number="form.ca" type="number" min="0" inputmode="decimal" step="0.01" placeholder="0.00" required class="w-full mt-1 rounded-lg border border-slate-300 px-3 py-2 text-sm md:text-base text-slate-800 placeholder:text-slate-400 focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500" />
                    <p v-if="err.ca" class="mt-1 text-xs text-red-500">{{ err.ca[0] }}</p>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5 font-second">
                    <div class="flex items-center gap-2">
                        <span class="rounded-md bg-slate-50 px-1.5 py-0.5 text-xs font-bold text-slate-600">#10</span>
                        <h3 class="text-sm font-bold text-slate-800">PHOS</h3>
                        <span class="ml-auto rounded-full border border-slate-200 bg-slate-50 px-2.5 py-0.5 font-mono text-xs text-slate-500">Ref: 3.15–5.20 mg/dL</span>
                    </div>
                    <input v-model.number="form.phos" type="number" min="0" inputmode="decimal" step="0.01" placeholder="0.00" required class="w-full mt-1 rounded-lg border border-slate-300 px-3 py-2 text-sm md:text-base text-slate-800 placeholder:text-slate-400 focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500" />
                    <p v-if="err.phos" class="mt-1 text-xs text-red-500">{{ err.phos[0] }}</p>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5 font-second">
                    <div class="flex items-center gap-2">
                        <span class="rounded-md bg-slate-50 px-1.5 py-0.5 text-xs font-bold text-slate-600">#11</span>
                        <h3 class="text-sm font-bold text-slate-800">CRE</h3>
                        <span class="ml-auto rounded-full border border-slate-200 bg-slate-50 px-2.5 py-0.5 font-mono text-xs text-slate-500">Ref: 1.08–2.06 mg/dL</span>
                    </div>
                    <input v-model.number="form.cre" type="number" min="0" inputmode="decimal" step="0.01" placeholder="0.00" required class="w-full mt-1 rounded-lg border border-slate-300 px-3 py-2 text-sm md:text-base text-slate-800 placeholder:text-slate-400 focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500" />
                    <p v-if="err.cre" class="mt-1 text-xs text-red-500">{{ err.cre[0] }}</p>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5 font-second">
                    <div class="flex items-center gap-2">
                        <span class="rounded-md bg-slate-50 px-1.5 py-0.5 text-xs font-bold text-slate-600">#12</span>
                        <h3 class="text-sm font-bold text-slate-800">GLU</h3>
                        <span class="ml-auto rounded-full border border-slate-200 bg-slate-50 px-2.5 py-0.5 font-mono text-xs text-slate-500">Ref: 57.73–119.42 mg/dL</span>
                    </div>
                    <input v-model.number="form.glu" type="number" min="0" inputmode="decimal" step="0.01" placeholder="0.00" required class="w-full mt-1 rounded-lg border border-slate-300 px-3 py-2 text-sm md:text-base text-slate-800 placeholder:text-slate-400 focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500" />
                    <p v-if="err.glu" class="mt-1 text-xs text-red-500">{{ err.glu[0] }}</p>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5 font-second">
                    <div class="flex items-center gap-2">
                        <span class="rounded-md bg-slate-50 px-1.5 py-0.5 text-xs font-bold text-slate-600">#13</span>
                        <h3 class="text-sm font-bold text-slate-800">NA+</h3>
                        <span class="ml-auto rounded-full border border-slate-200 bg-slate-50 px-2.5 py-0.5 font-mono text-xs text-slate-500">Ref: 152.95–160.83 mmol/L</span>
                    </div>
                    <input v-model.number="form.na_plus" type="number" min="0" inputmode="decimal" step="0.01" placeholder="0.00" required class="w-full mt-1 rounded-lg border border-slate-300 px-3 py-2 text-sm md:text-base text-slate-800 placeholder:text-slate-400 focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500" />
                    <p v-if="err.na_plus" class="mt-1 text-xs text-red-500">{{ err.na_plus[0] }}</p>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5 font-second">
                    <div class="flex items-center gap-2">
                        <span class="rounded-md bg-slate-50 px-1.5 py-0.5 text-xs font-bold text-slate-600">#14</span>
                        <h3 class="text-sm font-bold text-slate-800">K+</h3>
                        <span class="ml-auto rounded-full border border-slate-200 bg-slate-50 px-2.5 py-0.5 font-mono text-xs text-slate-500">Ref: 2.85–3.90 mmol/L</span>
                    </div>
                    <input v-model.number="form.k_plus" type="number" min="0" inputmode="decimal" step="0.01" placeholder="0.00" required class="w-full mt-1 rounded-lg border border-slate-300 px-3 py-2 text-sm md:text-base text-slate-800 placeholder:text-slate-400 focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500" />
                    <p v-if="err.k_plus" class="mt-1 text-xs text-red-500">{{ err.k_plus[0] }}</p>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5 font-second">
                    <div class="flex items-center gap-2">
                        <span class="rounded-md bg-slate-50 px-1.5 py-0.5 text-xs font-bold text-slate-600">#15</span>
                        <h3 class="text-sm font-bold text-slate-800">TP</h3>
                        <span class="ml-auto rounded-full border border-slate-200 bg-slate-50 px-2.5 py-0.5 font-mono text-xs text-slate-500">Ref: 5.59–7.32 g/dL</span>
                    </div>
                    <input v-model.number="form.tp" type="number" min="0" inputmode="decimal" step="0.01" placeholder="0.00" required class="w-full mt-1 rounded-lg border border-slate-300 px-3 py-2 text-sm md:text-base text-slate-800 placeholder:text-slate-400 focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500" />
                    <p v-if="err.tp" class="mt-1 text-xs text-red-500">{{ err.tp[0] }}</p>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5 font-second">
                    <div class="flex items-center gap-2">
                        <span class="rounded-md bg-slate-50 px-1.5 py-0.5 text-xs font-bold text-slate-600">#16</span>
                        <h3 class="text-sm font-bold text-slate-800">GLOB</h3>
                        <span class="ml-auto rounded-full border border-slate-200 bg-slate-50 px-2.5 py-0.5 font-mono text-xs text-slate-500">Ref: 1.20–2.38 g/dL</span>
                    </div>
                    <input v-model.number="form.glob" type="number" min="0" inputmode="decimal" step="0.01" placeholder="0.00" required class="w-full mt-1 rounded-lg border border-slate-300 px-3 py-2 text-sm md:text-base text-slate-800 placeholder:text-slate-400 focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500" />
                    <p v-if="err.glob" class="mt-1 text-xs text-red-500">{{ err.glob[0] }}</p>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5 font-second">
                    <div class="flex items-center gap-2">
                        <span class="rounded-md bg-slate-50 px-1.5 py-0.5 text-xs font-bold text-slate-600">#17</span>
                        <h3 class="text-sm font-bold text-slate-800">HEM</h3>
                    </div>
                    <input v-model.number="form.hem" type="number" min="0" inputmode="decimal" step="0.01" placeholder="0.00" required class="w-full mt-1 rounded-lg border border-slate-300 px-3 py-2 text-sm md:text-base text-slate-800 placeholder:text-slate-400 focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500" />
                    <p v-if="err.hem" class="mt-1 text-xs text-red-500">{{ err.hem[0] }}</p>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5 font-second">
                    <div class="flex items-center gap-2">
                        <span class="rounded-md bg-slate-50 px-1.5 py-0.5 text-xs font-bold text-slate-600">#18</span>
                        <h3 class="text-sm font-bold text-slate-800">LIP</h3>
                    </div>
                    <input v-model.number="form.lip" type="number" min="0" inputmode="decimal" step="0.01" placeholder="0.00" required class="w-full mt-1 rounded-lg border border-slate-300 px-3 py-2 text-sm md:text-base text-slate-800 placeholder:text-slate-400 focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500" />
                    <p v-if="err.lip" class="mt-1 text-xs text-red-500">{{ err.lip[0] }}</p>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5 font-second">
                    <div class="flex items-center gap-2">
                        <span class="rounded-md bg-slate-50 px-1.5 py-0.5 text-xs font-bold text-slate-600">#19</span>
                        <h3 class="text-sm font-bold text-slate-800">ICT</h3>
                    </div>
                    <input v-model.number="form.ict" type="number" min="0" inputmode="decimal" step="0.01" placeholder="0.00" required class="w-full mt-1 rounded-lg border border-slate-300 px-3 py-2 text-sm md:text-base text-slate-800 placeholder:text-slate-400 focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500" />
                    <p v-if="err.ict" class="mt-1 text-xs text-red-500">{{ err.ict[0] }}</p>
                </div>
            </section> 
            <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5 font-second">
                <div class="flex items-center gap-2">
                    <span class="rounded-md bg-slate-50 px-1.5 py-0.5 text-xs font-bold text-slate-600">#20</span>
                    <h3 class="text-sm font-bold text-slate-800">Note</h3>
                </div>
                <textarea v-model="form.note" placeholder="additional note" class="w-full resize-none rounded-lg border border-slate-300 px-3 py-2 text-sm md:text-base text-slate-800 placeholder:text-slate-400 focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500"></textarea>
                <p v-if="err.note" class="mt-1 text-xs text-red-500">{{ err.note[0] }}</p>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5 font-second">
                <div class="flex items-center gap-2">
                    <span class="rounded-md bg-slate-50 px-1.5 py-0.5 text-xs font-bold text-slate-600">#21</span>
                    <h3 class="text-sm font-bold text-slate-800">Image</h3>
                </div>
                <div v-if="fileName" class="relative rounded-lg border border-slate-300 p-3">
                    <button type="button" @click="removeFile" class="absolute -right-2 -top-2 rounded-full bg-slate-700 p-1 text-white shadow hover:bg-slate-900">
                        <X :size="12" />
                    </button>

                    <img v-if="isImage" :src="previewUrl" class="mx-auto max-h-48 w-full rounded-lg object-contain" />
                    <div v-else class="flex items-center gap-2 py-4 justify-center">
                        <FileText :size="20" class="text-slate-500" />
                        <span class="text-sm md:text-base text-slate-700 truncate max-w-[70%]">{{ fileName }}</span>
                    </div>
                </div>
                <label v-else class="flex flex-col items-center justify-center gap-1.5 rounded-lg border-2 border-dashed border-slate-300 px-4 py-6 text-center cursor-pointer transition hover:border-emerald-400 hover:bg-emerald-50/40">
                    <input ref="fileInput" type="file" accept=".jpg,.jpeg,.png,.pdf" class="hidden" @change="pickFile" />
                    <div class="rounded-lg bg-emerald-500 p-2">
                        <Upload :size="16" class="text-white" />
                    </div>
                    <p class="text-xs md:text-sm text-slate-600">
                        <span class="font-medium text-emerald-600">Upload</span> or drop photo here.
                    </p>
                    <p class="text-[10px] md:text-xs text-slate-400">JPG, PNG, or PDF (Max. 2 MB)</p>
                </label>
                <input v-if="fileName" ref="fileInput" type="file" accept=".jpg,.jpeg,.png,.pdf" class="hidden" @change="pickFile" />
                <p v-if="err.img" class="mt-1 text-xs text-red-500">{{ err.img[0] }}</p>
            </div>

            <footer class="flex flex-col gap-2 border-t border-slate-200 px-5 md:px-6 py-4">
                <button type="submit" class="w-full rounded-lg bg-emerald-500 px-4 py-2.5 text-sm md:text-base font-semibold text-white shadow-md shadow-emerald-500/20 transition hover:bg-emerald-600">
                    Edit
                </button>
            </footer>
        </form>
        
        <FullScreenLoading v-if="loading">
            <LoadingPrimary />
        </FullScreenLoading>
    </AuthenticatedLayout>
</template>