<script setup>
import FormLoading from '@/Components/FormLoading.vue';
import { X, Plus } from 'lucide-vue-next';
import { onMounted, ref } from 'vue';
import axios from 'axios';
import { eror } from '@/Helper/Toast';
import { computed } from 'vue';
import { watch } from 'vue';

const emit = defineEmits(['close', 'success']);
const props = defineProps(['divisions', 'areas']);
const divisions = ref([]);
const show = ref(false);
const loading = ref(false);
const addcase = ref(false);
const form = ref({
    division: '',
    report: '',
    area: '',
    typeQuestion: '',
    typeAnswer: '',
    required: '',
    question: '',
    caseTypeAnswer: '',
    caseQuestion: ''
});
const err = ref({});
async function create() {
    try{
        err.value = {};
        loading.value = true;
        const response = await axios.post(route('super.admin.question.store'), form.value);
        emit('success', response?.data?.data);
    }catch(error){
        if(error?.response?.status == 422){
            err.value = error?.response?.data?.errors;
        }
        eror(error?.response?.status, error?.response?.data?.message);
    }finally{
        loading.value = false;
    }
}
const reports = computed(()=>{
    return divisions?.value?.find((item)=>{
        return item?.name == form.value.division
    });
})
function clearadditional(){
    form.value.caseQuestion = '',
    form.value.caseTypeAnswer = '';
}
const openadditional = computed(()=>{
    return form.value.typeAnswer == 'Checklist' && form.value.typeQuestion != 'Incident' && form.value.typeQuestion != 'Case' ? true : false 
})
watch(() => form.value.report, (value) => {
    form.value.typeQuestion = value == 'Incident' ? 'Incident' : '';
}, { immediate: true });
watch(() => openadditional.value, (value) => {
    if(!value){
        clearadditional()
    }
}, { immediate: true });
function toogle(){
    if(addcase.value){
        addcase.value = false;
        clearadditional();
    }else{
        addcase.value = true;
    }
}
onMounted(()=>{
    divisions.value = props?.divisions;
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
                            Create new question
                        </h2>
                        <p class="text-sm text-slate-500">Add a new question.</p>
                    </div>
                    <button type="button" @click="emit('close')" class="rounded-lg p-2 transition hover:bg-slate-100">
                        <X size="20" />
                    </button>
                </div>
            </div>

            <form @submit.prevent="create" class="flex flex-1 flex-col overflow-hidden font-second">
                <div class="flex-1 overflow-y-auto max-h-80 p-6 space-y-2">
                    <div class="col-span-2">
                        <label for="division" class="block text-sm font-medium text-slate-700">Division</label>
                        <select name="" id="division" v-model="form.division" class="flex w-full rounded-lg mt-1 border-2 border-slate-300 focus:border-sky-500 focus:outline-none focus:ring-1 focus:ring-sky-500">
                            <option value="" disabled selected>Select Division</option>
                            <option :value="division?.name" v-for="division in divisions" :key="division?.id" >{{ division?.name }}</option>
                        </select>
                        <p v-if="err.division" class="mt-2 text-red-500 text-xs">{{ err.division[0] }}</p>
                    </div>

                    <div class="col-span-2" v-if="reports">
                        <label for="report" class="block text-sm font-medium text-slate-700">Report</label>
                        <select name="" id="report" v-model="form.report" class="flex w-full rounded-lg mt-1 border-2 border-slate-300 focus:border-sky-500 focus:outline-none focus:ring-1 focus:ring-sky-500">
                            <option value="" disabled selected>Select Report</option>
                            <option :value="r?.report?.name" v-for="r in reports.report" :key="r?.id" >{{ r?.report?.name }}</option>
                        </select>
                        <p v-if="err.report" class="mt-2 text-red-500 text-xs">{{ err.report[0] }}</p>
                    </div>

                    <div class="col-span-2" v-if="form.report == 'Patrol'">
                        <label for="patrol" class="block text-sm font-medium text-slate-700">Area</label>
                        <select name="" id="patrol" v-model="form.area" class="flex w-full rounded-lg mt-1 border-2 border-slate-300 focus:border-sky-500 focus:outline-none focus:ring-1 focus:ring-sky-500">
                            <option value="" disabled selected>Select Area</option>
                            <option :value="area?.id" v-for="area in props?.areas" :key="area?.id" >{{ area?.name }}</option>
                        </select>
                        <p v-if="err.area" class="mt-2 text-red-500 text-xs">{{ err.area[0] }}</p>
                    </div>

                    <div class="col-span-2">
                        <label for="q" class="block text-sm font-medium text-slate-700">Type Question</label>
                        <select name="" id="q" v-model="form.typeQuestion" class="flex w-full rounded-lg mt-1 border-2 border-slate-300 focus:border-sky-500 focus:outline-none focus:ring-1 focus:ring-sky-500">
                            <option value="" disabled selected>Select Type Question</option>
                            <template v-if="form?.report != 'Incident'">
                                <option value="Normal">Normal</option>
                                <option value="Additional">Additional</option>
                                <option value="Case" v-if="form?.report != 'Patrol'">Case</option>
                            </template>
                            <template v-else>
                                <option value="Incident">Incident</option>
                            </template>
                        </select>
                        <p v-if="err.typeQuestion" class="mt-2 text-red-500 text-xs">{{ err.typeQuestion[0] }}</p>
                    </div>

                    <div class="col-span-2">
                        <label for="a" class="block text-sm font-medium text-slate-700">Type Answer</label>
                        <select name="" id="a" v-model="form.typeAnswer" class="flex w-full rounded-lg mt-1 border-2 border-slate-300 focus:border-sky-500 focus:outline-none focus:ring-1 focus:ring-sky-500">
                            <option value="" disabled selected>Select Type Answer</option>
                            <option v-if="form.typeQuestion != 'Incident'" value="Checklist">Checklist</option>
                            <option value="Text">Text</option>
                            <option value="Upload">Upload</option>
                        </select>
                        <p v-if="err.typeAnswer" class="mt-2 text-red-500 text-xs">{{ err.typeAnswer[0] }}</p>
                    </div>

                    <div class="col-span-2">
                        <label class="block text-sm font-medium text-slate-700">Is this a mandatory question to answer?</label>
                        <div class="flex items-center justify-start gap-x-5 text-sm mt-2">
                            <label for="yes">
                                <input type="radio" name="" id="yes" :value="true" v-model="form.required">
                                Yes
                            </label>
                            <label for="no">
                                <input type="radio" name="" id="no" :value="false" v-model="form.required">
                                No
                            </label>
                        </div>
                        <p v-if="err.required" class="mt-2 text-red-500 text-xs">{{ err.required[0] }}</p>
                    </div>
                    
                    <div class="col-span-2">
                        <label for="desc" class="block text-sm font-medium text-slate-700">Question</label>
                        <textarea v-model="form.question" type="text" name="desc" id="desc" placeholder="how are you?" class="mt-1 block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm placeholder:text-slate-400 focus:border-sky-500 focus:outline-none focus:ring-1 focus:ring-sky-500"></textarea>
                        <p v-if="err.question" class="mt-2 text-red-500 text-xs">{{ err.question[0] }}</p>
                    </div>
                    <div v-if="openadditional" class="space-y-2">
                        <div class="col-span-2">
                            <button type="button" @click="toogle" :disabled="loading" :class="!addcase ? 'bg-orange-400 hover:bg-orange-500' : 'bg-red-500 hover:bg-red-600'" class="mt-4 flex w-full items-center justify-center gap-2 rounded-lg py-2 text-white active:scale-95 transition-all duration-150 disabled:cursor-not-allowed">
                                <template v-if="!addcase">
                                    <Plus size="20" />
                                    <span>Add a case question</span>
                                </template>
                                <template v-else>
                                    <X size="20" />
                                    <span>Cancel</span>
                                </template>
                            </button>
                        </div>

                        <Transition enter-active-class="transition-all duration-300 ease-out" enter-from-class="max-h-0 opacity-0 -translate-y-2" enter-to-class="max-h-40 opacity-100 translate-y-0" leave-active-class="transition-all duration-200 ease-in" leave-from-class="max-h-40 opacity-100 translate-y-0" leave-to-class="max-h-0 opacity-0 -translate-y-2">
                            <div v-if="addcase" class="col-span-2">
                                <label for="aq" class="block text-sm font-medium text-slate-700">Type Answer (Case)</label>
                                <select name="" id="aq" v-model="form.caseTypeAnswer" class="flex w-full rounded-lg mt-1 border-2 border-slate-300 focus:border-sky-500 focus:outline-none focus:ring-1 focus:ring-sky-500">
                                    <option value="" disabled selected>Select Type Answer (Case)</option>
                                    <option value="Text">Text</option>
                                    <option value="Upload">Upload</option>
                                </select>
                                <p v-if="err.caseTypeAnswer" class="mt-2 text-red-500 text-xs">{{ err.caseTypeAnswer[0] }}</p>
                            </div>
                        </Transition>
                        <Transition enter-active-class="transition-all duration-300 ease-out delay-100" enter-from-class="max-h-0 opacity-0 -translate-y-2" enter-to-class="max-h-40 opacity-100 translate-y-0" leave-active-class="transition-all duration-200 ease-in" leave-from-class="max-h-40 opacity-100 translate-y-0" leave-to-class="max-h-0 opacity-0 -translate-y-2" >
                            <div v-if="addcase" class="col-span-2">
                                <label for="qa" class="block text-sm font-medium text-slate-700">Question (Case)</label>
                                <textarea v-model="form.caseQuestion" type="text" name="qa" id="qa" placeholder="Please explain the case!" class="mt-1 block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm placeholder:text-slate-400 focus:border-sky-500 focus:outline-none focus:ring-1 focus:ring-sky-500"></textarea>
                                <p v-if="err.caseQuestion" class="mt-2 text-red-500 text-xs">{{ err.caseQuestion[0] }}</p>
                            </div>
                        </Transition>
                    </div>
                </div>
                <div class="flex-shrink-0 border-t border-slate-200 bg-white px-6 py-4">
                    <Transition name="zoom">
                        <button v-if="show" type="submit" :disabled="loading" class="mt-4 flex w-full items-center justify-center gap-2 rounded-lg bg-emerald-400 py-2 text-white transition hover:bg-emerald-500 disabled:cursor-not-allowed">
                            <template v-if="!loading">
                                <Plus size="20" />
                                <span>Create</span>
                            </template>
                            <template v-else>
                                <FormLoading color="bg-white my-3" />
                            </template>
                        </button>
                    </Transition>
                </div>
            </form>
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