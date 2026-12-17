<script setup>
import FullScreenLoading from '@/Components/FullScreenLoading.vue';
import LoadingPrimary from '@/Components/Layout/LoadingPrimary.vue';
import Menu from '@/Components/Menu.vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';
import { ArrowLeft, FileText, Upload, X } from 'lucide-vue-next';
import { computed, onMounted, onUnmounted, ref } from 'vue';
import axios from 'axios';
import { succes, eror } from '@/Helper/Toast';

const props = defineProps(['cbc', 'mamals', 'bloods']);
const fileInput = ref(null);
const fileName = ref('');
const previewUrl = ref('');
const isImage = ref(false);
const oldImg = ref('');
const loading = ref(false);
const err = ref({});
const mamals = ref([]);
const form = ref({
    blood: '',
    mamal: '',
    rbc: '',
    hct: '',
    hgb: '',
    mcv: '',
    mch: '',
    mchc: '',
    rdw: '',
    retic_percent: '',
    retic: '',
    wbc: '',
    neu_percent: '',
    lym_percent: '',
    mono_percent: '',
    eos_percent: '',
    baso_percent: '',
    neu: '',
    lym: '',
    mono: '',
    eos: '',
    baso: '',
    plt: '',
    mpv: '',
    pdw: '',
    pct: '',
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
            const existingPath = props.cbc.img;
            fileName.value = existingPath.split('/').pop();
            isImage.value = /\.(jpe?g|png)$/i.test(existingPath);
            previewUrl.value = isImage.value ? oldImg.value : '';
            return;
        }
    } else if (oldImg.value) {
        form.value.remove_img = true;
    }

    form.value.img = null;
    fileName.value = '';
    isImage.value = false;
    clearPreview();
}

const answered = computed(() => {
    let answered = 0;
    for (const key in form.value) {
        if (form.value[key] !== '' && form.value[key] !== null) {
            answered++;
        }
    }
    return answered - 1;
});
const percentage = computed(() => {
    const total = 28;
    return answered.value === 0 ? 0 : Math.round((answered.value / total) * 100);
});

async function create() {
    try {
        err.value = {};
        loading.value = true;
        const data = new FormData();
        data.append('blood', form.value.blood);
        data.append('mamal', form.value.mamal);
        data.append('rbc', form.value.rbc);
        data.append('hct', form.value.hct);
        data.append('hgb', form.value.hgb);
        data.append('mcv', form.value.mcv);
        data.append('mch', form.value.mch);
        data.append('mchc', form.value.mchc);
        data.append('rdw', form.value.rdw);
        data.append('retic_percent', form.value.retic_percent);
        data.append('retic', form.value.retic);
        data.append('wbc', form.value.wbc);
        data.append('neu_percent', form.value.neu_percent);
        data.append('lym_percent', form.value.lym_percent);
        data.append('mono_percent', form.value.mono_percent);
        data.append('eos_percent', form.value.eos_percent);
        data.append('baso_percent', form.value.baso_percent);
        data.append('neu', form.value.neu);
        data.append('lym', form.value.lym);
        data.append('mono', form.value.mono);
        data.append('eos', form.value.eos);
        data.append('baso', form.value.baso);
        data.append('plt', form.value.plt);
        data.append('mpv', form.value.mpv);
        data.append('pdw', form.value.pdw);
        data.append('pct', form.value.pct);
        data.append('note', form.value.note);
        if (form.value.img) {
            data.append('img', form.value.img);
        }
        data.append('remove_img', form.value.remove_img ? '1' : '0');
        data.append('_method', 'PATCH');
        const response = await axios.post(route('specific.cbc.update', props?.cbc?.id), data);
        succes('Success','CBC report updated successfully');
    } catch (error) {
        if (error.response && error.response.status === 422) {
            err.value = error.response.data.errors;
        }
        eror(error?.response?.status, error?.response?.data?.message);
    }finally {
        loading.value = false;
    }
}
onMounted(() => {
    mamals.value = props?.mamals || [];
    form.value.blood = props?.cbc?.blood_check_id || '';
    form.value.mamal = props?.cbc?.mammal_id || '';
    form.value.rbc = props?.cbc?.rbc || '';
    form.value.hct = props?.cbc?.hct || '';
    form.value.hgb = props?.cbc?.hgb || '';
    form.value.mcv = props?.cbc?.mcv || '';
    form.value.mch = props?.cbc?.mch || '';
    form.value.mchc = props?.cbc?.mchc || '';
    form.value.rdw = props?.cbc?.rdw || '';
    form.value.retic_percent = props?.cbc?.retic_percent || '';
    form.value.retic = props?.cbc?.retic || '';
    form.value.wbc = props?.cbc?.wbc || '';
    form.value.neu_percent = props?.cbc?.neu_percent || '';
    form.value.lym_percent = props?.cbc?.lym_percent || '';
    form.value.mono_percent = props?.cbc?.mono_percent || '';
    form.value.eos_percent = props?.cbc?.eos_percent || '';
    form.value.baso_percent = props?.cbc?.baso_percent || '';
    form.value.neu = props?.cbc?.neu || '';
    form.value.lym = props?.cbc?.lym || '';
    form.value.mono = props?.cbc?.mono || '';
    form.value.eos = props?.cbc?.eos || '';
    form.value.baso = props?.cbc?.baso || '';
    form.value.plt = props?.cbc?.plt || '';
    form.value.mpv = props?.cbc?.mpv || '';
    form.value.pdw = props?.cbc?.pdw || '';
    form.value.pct = props?.cbc?.pct || '';
    form.value.note = props?.cbc?.note || '';
    oldImg.value = props?.cbc?.img ? `/storage/${props?.cbc?.img}` : '';
    if (oldImg.value) {
        fileName.value = props.cbc.img.split('/').pop();
        isImage.value = /\.(jpe?g|png)$/i.test(props?.cbc?.img);
        previewUrl.value = isImage.value ? oldImg.value : '';
    }
});

onUnmounted(clearPreview);
</script>

<template>
    <Head title="CBC Edit" />
    <AuthenticatedLayout>
        <template #header>
            <h1 class="font-semibold">CBC Edit</h1>
        </template>
        <section data-aos="fade-up" class="rounded-2xl bg-linear-to-r from-[#06263f] via-[#00677c] to-[#009ab8] p-5 shadow-sm sm:p-7 font-second">
            <div class="grid items-center gap-5 md:grid-cols-[1fr_auto] md:gap-8">
                <div data-aos="fade-right" data-aos-delay="100" class="min-w-0">
                    <div class="mb-3 inline-flex items-center gap-2 rounded-full border border-cyan-300/20 bg-cyan-400/10 px-3 py-1 text-xs font-semibold uppercase tracking-wide text-cyan-300">
                        <span class="h-1.5 w-1.5 rounded-full bg-cyan-300" />
                        Veterinary Laboratory Form
                    </div>
                    <h1 class="text-lg font-bold tracking-tight text-white sm:text-xl">CBC Report Edit</h1>
                    <p class="mt-1 max-w-xl text-xs leading-5 text-white sm:text-sm">
                        Complete Blood Count (CBC) laboratory entry sheet. Enter each measured parameter below; values support up to two decimal places.
                    </p>
                </div>

                <Menu data-aos="zoom-in" data-aos-delay="200" :href="route('specific.cbc')" class="w-full rounded-lg bg-black px-4 py-2.5 text-xs font-semibold text-white shadow-md shadow-emerald-500/20 transition hover:bg-slate-900 text-center flex items-center justify-center gap-2 active:scale-95">
                    <ArrowLeft class="text-xs" size="15" />
                    Back
                </Menu>
            </div>
        </section>

        <form action="" @submit.prevent="create" class="space-y-3 mt-5">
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
                            <h3 class="text-sm font-bold text-slate-800">RBC</h3>
                        </div>
                        <span class="rounded-full border border-slate-200 bg-slate-50 px-2.5 py-0.5 font-mono text-xs text-slate-500">
                            Ref: 3.28 – 4.36 M/µL
                        </span>
                    </div>
                    <input v-model.number="form.rbc" type="number" min="0" inputmode="decimal" step="0.01" placeholder="0.00" required class="w-full mt-1 resize-none rounded-lg border border-slate-300 px-3 py-2 text-sm md:text-base text-slate-800 placeholder:text-slate-400 focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500" />
                    <p v-if="err.rbc" class="mt-1 text-xs text-red-500">{{ err.rbc[0] }}</p>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5 font-second">
                    <div class="flex w-full flex-wrap items-center gap-2">
                        <span class="rounded-md bg-slate-50 px-1.5 py-0.5 text-xs font-bold text-slate-600">#4</span>
                        <h3 class="text-sm font-bold text-slate-800">HCT</h3>
                        <span class="ml-auto rounded-full border border-slate-200 bg-slate-50 px-2.5 py-0.5 font-mono text-xs text-slate-500">Ref: 38.54 – 50.26 %</span>
                    </div>
                    <input v-model.number="form.hct" type="number" min="0" inputmode="decimal" step="0.01" placeholder="0.00" required class="w-full mt-1 rounded-lg border border-slate-300 px-3 py-2 text-sm md:text-base text-slate-800 placeholder:text-slate-400 focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500" />
                    <p v-if="err.hct" class="mt-1 text-xs text-red-500">{{ err.hct[0] }}</p>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5 font-second">
                    <div class="flex w-full flex-wrap items-center gap-2">
                        <span class="rounded-md bg-slate-50 px-1.5 py-0.5 text-xs font-bold text-slate-600">#5</span>
                        <h3 class="text-sm font-bold text-slate-800">HGB</h3>
                        <span class="ml-auto rounded-full border border-slate-200 bg-slate-50 px-2.5 py-0.5 font-mono text-xs text-slate-500">Ref: 13.89 – 17.58 g/dL</span>
                    </div>
                    <input v-model.number="form.hgb" type="number" min="0" inputmode="decimal" step="0.01" placeholder="0.00" required class="w-full mt-1 rounded-lg border border-slate-300 px-3 py-2 text-sm md:text-base text-slate-800 placeholder:text-slate-400 focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500" />
                    <p v-if="err.hgb" class="mt-1 text-xs text-red-500">{{ err.hgb[0] }}</p>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5 font-second">
                    <div class="flex w-full flex-wrap items-center gap-2">
                        <span class="rounded-md bg-slate-50 px-1.5 py-0.5 text-xs font-bold text-slate-600">#6</span>
                        <h3 class="text-sm font-bold text-slate-800">MCV</h3>
                        <span class="ml-auto rounded-full border border-slate-200 bg-slate-50 px-2.5 py-0.5 font-mono text-xs text-slate-500">Ref: 107.82 – 125.86 fL</span>
                    </div>
                    <input v-model.number="form.mcv" type="number" min="0" inputmode="decimal" step="0.01" placeholder="0.00" required class="w-full mt-1 rounded-lg border border-slate-300 px-3 py-2 text-sm md:text-base text-slate-800 placeholder:text-slate-400 focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500" />
                    <p v-if="err.mcv" class="mt-1 text-xs text-red-500">{{ err.mcv[0] }}</p>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5 font-second">
                    <div class="flex w-full flex-wrap items-center gap-2">
                        <span class="rounded-md bg-slate-50 px-1.5 py-0.5 text-xs font-bold text-slate-600">#7</span>
                        <h3 class="text-sm font-bold text-slate-800">MCH</h3>
                        <span class="ml-auto rounded-full border border-slate-200 bg-slate-50 px-2.5 py-0.5 font-mono text-xs text-slate-500">Ref: 37 – 47 pg</span>
                    </div>
                    <input v-model.number="form.mch" type="number" min="0" inputmode="decimal" step="0.01" placeholder="0.00" required class="w-full mt-1 rounded-lg border border-slate-300 px-3 py-2 text-sm md:text-base text-slate-800 placeholder:text-slate-400 focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500" />
                    <p v-if="err.mch" class="mt-1 text-xs text-red-500">{{ err.mch[0] }}</p>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5 font-second">
                    <div class="flex w-full flex-wrap items-center gap-2">
                        <span class="rounded-md bg-slate-50 px-1.5 py-0.5 text-xs font-bold text-slate-600">#8</span>
                        <h3 class="text-sm font-bold text-slate-800">MCHC</h3>
                        <span class="ml-auto rounded-full border border-slate-200 bg-slate-50 px-2.5 py-0.5 font-mono text-xs text-slate-500">Ref: 33.61 – 37.01 g/dL</span>
                    </div>
                    <input v-model.number="form.mchc" type="number" min="0" inputmode="decimal" step="0.01" placeholder="0.00" required class="w-full mt-1 rounded-lg border border-slate-300 px-3 py-2 text-sm md:text-base text-slate-800 placeholder:text-slate-400 focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500" />
                    <p v-if="err.mchc" class="mt-1 text-xs text-red-500">{{ err.mchc[0] }}</p>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5 font-second">
                    <div class="flex w-full flex-wrap items-center gap-2">
                        <span class="rounded-md bg-slate-50 px-1.5 py-0.5 text-xs font-bold text-slate-600">#9</span>
                        <h3 class="text-sm font-bold text-slate-800">RDW</h3>
                        <span class="ml-auto rounded-full border border-slate-200 bg-slate-50 px-2.5 py-0.5 font-mono text-xs text-slate-500">Ref: 12.83 – 15.48 %</span>
                    </div>
                    <input v-model.number="form.rdw" type="number" min="0" inputmode="decimal" step="0.01" placeholder="0.00" required class="w-full mt-1 rounded-lg border border-slate-300 px-3 py-2 text-sm md:text-base text-slate-800 placeholder:text-slate-400 focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500" />
                    <p v-if="err.rdw" class="mt-1 text-xs text-red-500">{{ err.rdw[0] }}</p>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5 font-second">
                    <div class="flex w-full flex-wrap items-center gap-2">
                        <span class="rounded-md bg-slate-50 px-1.5 py-0.5 text-xs font-bold text-slate-600">#10</span>
                        <h3 class="text-sm font-bold text-slate-800">RETIC %</h3>
                        <span class="ml-auto rounded-full border border-slate-200 bg-slate-50 px-2.5 py-0.5 font-mono text-xs text-slate-500">Ref: 0.99 – 5.32 %</span>
                    </div>
                    <input v-model.number="form.retic_percent" type="number" min="0" inputmode="decimal" step="0.01" placeholder="0.00" required class="w-full mt-1 rounded-lg border border-slate-300 px-3 py-2 text-sm md:text-base text-slate-800 placeholder:text-slate-400 focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500" />
                    <p v-if="err.retic_percent" class="mt-1 text-xs text-red-500">{{ err.retic_percent[0] }}</p>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5 font-second">
                    <div class="flex w-full flex-wrap items-center gap-2">
                        <span class="rounded-md bg-slate-50 px-1.5 py-0.5 text-xs font-bold text-slate-600">#11</span>
                        <h3 class="text-sm font-bold text-slate-800">RETIC</h3>
                        <span class="ml-auto rounded-full border border-slate-200 bg-slate-50 px-2.5 py-0.5 font-mono text-xs text-slate-500">Ref: 9 – 140 K/µL</span>
                    </div>
                    <input v-model.number="form.retic" type="number" min="0" inputmode="decimal" step="0.01" placeholder="0.00" required class="w-full mt-1 rounded-lg border border-slate-300 px-3 py-2 text-sm md:text-base text-slate-800 placeholder:text-slate-400 focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500" />
                    <p v-if="err.retic" class="mt-1 text-xs text-red-500">{{ err.retic[0] }}</p>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5 font-second">
                    <div class="flex w-full flex-wrap items-center gap-2">
                        <span class="rounded-md bg-slate-50 px-1.5 py-0.5 text-xs font-bold text-slate-600">#12</span>
                        <h3 class="text-sm font-bold text-slate-800">WBC</h3>
                        <span class="ml-auto rounded-full border border-slate-200 bg-slate-50 px-2.5 py-0.5 font-mono text-xs text-slate-500">Ref: 3.12 – 7.36 K/µL</span>
                    </div>
                    <input v-model.number="form.wbc" type="number" min="0" inputmode="decimal" step="0.01" placeholder="0.00" required class="w-full mt-1 rounded-lg border border-slate-300 px-3 py-2 text-sm md:text-base text-slate-800 placeholder:text-slate-400 focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500" />
                    <p v-if="err.wbc" class="mt-1 text-xs text-red-500">{{ err.wbc[0] }}</p>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5 font-second">
                    <div class="flex w-full flex-wrap items-center gap-2">
                        <span class="rounded-md bg-slate-50 px-1.5 py-0.5 text-xs font-bold text-slate-600">#13</span>
                        <h3 class="text-sm font-bold text-slate-800">NEU %</h3>
                        <span class="ml-auto rounded-full border border-slate-200 bg-slate-50 px-2.5 py-0.5 font-mono text-xs text-slate-500">Unit: %</span>
                    </div>
                    <input v-model.number="form.neu_percent" type="number" min="0" inputmode="decimal" step="0.01" placeholder="0.00" required class="w-full mt-1 rounded-lg border border-slate-300 px-3 py-2 text-sm md:text-base text-slate-800 placeholder:text-slate-400 focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500" />
                    <p v-if="err.neu_percent" class="mt-1 text-xs text-red-500">{{ err.neu_percent[0] }}</p>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5 font-second">
                    <div class="flex w-full flex-wrap items-center gap-2">
                        <span class="rounded-md bg-slate-50 px-1.5 py-0.5 text-xs font-bold text-slate-600">#14</span>
                        <h3 class="text-sm font-bold text-slate-800">LYM %</h3>
                        <span class="ml-auto rounded-full border border-slate-200 bg-slate-50 px-2.5 py-0.5 font-mono text-xs text-slate-500">Unit: %</span>
                    </div>
                    <input v-model.number="form.lym_percent" type="number" min="0" inputmode="decimal" step="0.01" placeholder="0.00" required class="w-full mt-1 rounded-lg border border-slate-300 px-3 py-2 text-sm md:text-base text-slate-800 placeholder:text-slate-400 focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500" />
                    <p v-if="err.lym_percent" class="mt-1 text-xs text-red-500">{{ err.lym_percent[0] }}</p>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5 font-second">
                    <div class="flex w-full flex-wrap items-center gap-2">
                        <span class="rounded-md bg-slate-50 px-1.5 py-0.5 text-xs font-bold text-slate-600">#15</span>
                        <h3 class="text-sm font-bold text-slate-800">MONO %</h3>
                        <span class="ml-auto rounded-full border border-slate-200 bg-slate-50 px-2.5 py-0.5 font-mono text-xs text-slate-500">Unit: %</span>
                    </div>
                    <input v-model.number="form.mono_percent" type="number" min="0" inputmode="decimal" step="0.01" placeholder="0.00" required class="w-full mt-1 rounded-lg border border-slate-300 px-3 py-2 text-sm md:text-base text-slate-800 placeholder:text-slate-400 focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500" />
                    <p v-if="err.mono_percent" class="mt-1 text-xs text-red-500">{{ err.mono_percent[0] }}</p>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5 font-second">
                    <div class="flex w-full flex-wrap items-center gap-2">
                        <span class="rounded-md bg-slate-50 px-1.5 py-0.5 text-xs font-bold text-slate-600">#16</span>
                        <h3 class="text-sm font-bold text-slate-800">EOS %</h3>
                        <span class="ml-auto rounded-full border border-slate-200 bg-slate-50 px-2.5 py-0.5 font-mono text-xs text-slate-500">Unit: %</span>
                    </div>
                    <input v-model.number="form.eos_percent" type="number" min="0" inputmode="decimal" step="0.01" placeholder="0.00" required class="w-full mt-1 rounded-lg border border-slate-300 px-3 py-2 text-sm md:text-base text-slate-800 placeholder:text-slate-400 focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500" />
                    <p v-if="err.eos_percent" class="mt-1 text-xs text-red-500">{{ err.eos_percent[0] }}</p>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5 font-second">
                    <div class="flex w-full flex-wrap items-center gap-2">
                        <span class="rounded-md bg-slate-50 px-1.5 py-0.5 text-xs font-bold text-slate-600">#17</span>
                        <h3 class="text-sm font-bold text-slate-800">BASO %</h3>
                        <span class="ml-auto rounded-full border border-slate-200 bg-slate-50 px-2.5 py-0.5 font-mono text-xs text-slate-500">Unit: %</span>
                    </div>
                    <input v-model.number="form.baso_percent" type="number" min="0" inputmode="decimal" step="0.01" placeholder="0.00" required class="w-full mt-1 rounded-lg border border-slate-300 px-3 py-2 text-sm md:text-base text-slate-800 placeholder:text-slate-400 focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500" />
                    <p v-if="err.baso_percent" class="mt-1 text-xs text-red-500">{{ err.baso_percent[0] }}</p>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5 font-second">
                    <div class="flex w-full flex-wrap items-center gap-2">
                        <span class="rounded-md bg-slate-50 px-1.5 py-0.5 text-xs font-bold text-slate-600">#18</span>
                        <h3 class="text-sm font-bold text-slate-800">NEU</h3>
                        <span class="ml-auto rounded-full border border-slate-200 bg-slate-50 px-2.5 py-0.5 font-mono text-xs text-slate-500">Ref: 0 – 5.22 K/µL</span>
                    </div>
                    <input v-model.number="form.neu" type="number" min="0" inputmode="decimal" step="0.01" placeholder="0.00" required class="w-full mt-1 rounded-lg border border-slate-300 px-3 py-2 text-sm md:text-base text-slate-800 placeholder:text-slate-400 focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500" />
                    <p v-if="err.neu" class="mt-1 text-xs text-red-500">{{ err.neu[0] }}</p>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5 font-second">
                    <div class="flex w-full flex-wrap items-center gap-2">
                        <span class="rounded-md bg-slate-50 px-1.5 py-0.5 text-xs font-bold text-slate-600">#19</span>
                        <h3 class="text-sm font-bold text-slate-800">LYM</h3>
                        <span class="ml-auto rounded-full border border-slate-200 bg-slate-50 px-2.5 py-0.5 font-mono text-xs text-slate-500">Ref: 0 – 1.66 K/µL</span>
                    </div>
                    <input v-model.number="form.lym" type="number" min="0" inputmode="decimal" step="0.01" placeholder="0.00" required class="w-full mt-1 rounded-lg border border-slate-300 px-3 py-2 text-sm md:text-base text-slate-800 placeholder:text-slate-400 focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500" />
                    <p v-if="err.lym" class="mt-1 text-xs text-red-500">{{ err.lym[0] }}</p>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5 font-second">
                    <div class="flex w-full flex-wrap items-center gap-2">
                        <span class="rounded-md bg-slate-50 px-1.5 py-0.5 text-xs font-bold text-slate-600">#20</span>
                        <h3 class="text-sm font-bold text-slate-800">MONO</h3>
                        <span class="ml-auto rounded-full border border-slate-200 bg-slate-50 px-2.5 py-0.5 font-mono text-xs text-slate-500">Ref: 0 – 0.44 K/µL</span>
                    </div>
                    <input v-model.number="form.mono" type="number" min="0" inputmode="decimal" step="0.01" placeholder="0.00" required class="w-full mt-1 rounded-lg border border-slate-300 px-3 py-2 text-sm md:text-base text-slate-800 placeholder:text-slate-400 focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500" />
                    <p v-if="err.mono" class="mt-1 text-xs text-red-500">{{ err.mono[0] }}</p>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5 font-second">
                    <div class="flex w-full flex-wrap items-center gap-2">
                        <span class="rounded-md bg-slate-50 px-1.5 py-0.5 text-xs font-bold text-slate-600">#21</span>
                        <h3 class="text-sm font-bold text-slate-800">EOS</h3>
                        <span class="ml-auto rounded-full border border-slate-200 bg-slate-50 px-2.5 py-0.5 font-mono text-xs text-slate-500">Ref: 0 – 1.45 K/µL</span>
                    </div>
                    <input v-model.number="form.eos" type="number" min="0" inputmode="decimal" step="0.01" placeholder="0.00" required class="w-full mt-1 rounded-lg border border-slate-300 px-3 py-2 text-sm md:text-base text-slate-800 placeholder:text-slate-400 focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500" />
                    <p v-if="err.eos" class="mt-1 text-xs text-red-500">{{ err.eos[0] }}</p>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5 font-second">
                    <div class="flex w-full flex-wrap items-center gap-2">
                        <span class="rounded-md bg-slate-50 px-1.5 py-0.5 text-xs font-bold text-slate-600">#22</span>
                        <h3 class="text-sm font-bold text-slate-800">BASO</h3>
                        <span class="ml-auto rounded-full border border-slate-200 bg-slate-50 px-2.5 py-0.5 font-mono text-xs text-slate-500">Ref: 0 K/µL</span>
                    </div>
                    <input v-model.number="form.baso" type="number" min="0" inputmode="decimal" step="0.01" placeholder="0.00" required class="w-full mt-1 rounded-lg border border-slate-300 px-3 py-2 text-sm md:text-base text-slate-800 placeholder:text-slate-400 focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500" />
                    <p v-if="err.baso" class="mt-1 text-xs text-red-500">{{ err.baso[0] }}</p>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5 font-second">
                    <div class="flex w-full flex-wrap items-center gap-2">
                        <span class="rounded-md bg-slate-50 px-1.5 py-0.5 text-xs font-bold text-slate-600">#23</span>
                        <h3 class="text-sm font-bold text-slate-800">PLT</h3>
                        <span class="ml-auto rounded-full border border-slate-200 bg-slate-50 px-2.5 py-0.5 font-mono text-xs text-slate-500">Ref: 42.82 – 163.64 K/µL</span>
                    </div>
                    <input v-model.number="form.plt" type="number" min="0" inputmode="decimal" step="0.01" placeholder="0.00" required class="w-full mt-1 rounded-lg border border-slate-300 px-3 py-2 text-sm md:text-base text-slate-800 placeholder:text-slate-400 focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500" />
                    <p v-if="err.plt" class="mt-1 text-xs text-red-500">{{ err.plt[0] }}</p>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5 font-second">
                    <div class="flex w-full flex-wrap items-center gap-2">
                        <span class="rounded-md bg-slate-50 px-1.5 py-0.5 text-xs font-bold text-slate-600">#24</span>
                        <h3 class="text-sm font-bold text-slate-800">MPV</h3>
                        <span class="ml-auto rounded-full border border-slate-200 bg-slate-50 px-2.5 py-0.5 font-mono text-xs text-slate-500">Ref: 12.14 – 20.07 fL</span>
                    </div>
                    <input v-model.number="form.mpv" type="number" min="0" inputmode="decimal" step="0.01" placeholder="0.00" required class="w-full mt-1 rounded-lg border border-slate-300 px-3 py-2 text-sm md:text-base text-slate-800 placeholder:text-slate-400 focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500" />
                    <p v-if="err.mpv" class="mt-1 text-xs text-red-500">{{ err.mpv[0] }}</p>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5 font-second">
                    <div class="flex w-full flex-wrap items-center gap-2">
                        <span class="rounded-md bg-slate-50 px-1.5 py-0.5 text-xs font-bold text-slate-600">#25</span>
                        <h3 class="text-sm font-bold text-slate-800">PDW</h3>
                        <span class="ml-auto rounded-full border border-slate-200 bg-slate-50 px-2.5 py-0.5 font-mono text-xs text-slate-500">Unit: fL</span>
                    </div>
                    <input v-model.number="form.pdw" type="number" min="0" inputmode="decimal" step="0.01" placeholder="0.00" required class="w-full mt-1 rounded-lg border border-slate-300 px-3 py-2 text-sm md:text-base text-slate-800 placeholder:text-slate-400 focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500" />
                    <p v-if="err.pdw" class="mt-1 text-xs text-red-500">{{ err.pdw[0] }}</p>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5 font-second">
                    <div class="flex items-center gap-2">
                        <span class="rounded-md bg-slate-50 px-1.5 py-0.5 text-xs font-bold text-slate-600">#26</span>
                        <h3 class="text-sm font-bold text-slate-800">PCT</h3>
                        <span class="ml-auto rounded-full border border-slate-200 bg-slate-50 px-2.5 py-0.5 font-mono text-xs text-slate-500">Unit: %</span>
                    </div>
                    <input v-model.number="form.pct" type="number" min="0" inputmode="decimal" step="0.01" placeholder="0.00" required class="w-full mt-1 rounded-lg border border-slate-300 px-3 py-2 text-sm md:text-base text-slate-800 placeholder:text-slate-400 focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500" />
                    <p v-if="err.pct" class="mt-1 text-xs text-red-500">{{ err.pct[0] }}</p>
                </div>
            </section> 
            <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5 font-second">
                <div class="flex items-center gap-2">
                    <span class="rounded-md bg-slate-50 px-1.5 py-0.5 text-xs font-bold text-slate-600">#27</span>
                    <h3 class="text-sm font-bold text-slate-800">Note</h3>
                </div>
                <textarea v-model="form.note" placeholder="additional note" class="w-full resize-none rounded-lg border border-slate-300 px-3 py-2 text-sm md:text-base text-slate-800 placeholder:text-slate-400 focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500"></textarea>
                <p v-if="err.note" class="mt-1 text-xs text-red-500">{{ err.note[0] }}</p>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5 font-second">
                <div class="flex items-center gap-2">
                    <span class="rounded-md bg-slate-50 px-1.5 py-0.5 text-xs font-bold text-slate-600">#28</span>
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