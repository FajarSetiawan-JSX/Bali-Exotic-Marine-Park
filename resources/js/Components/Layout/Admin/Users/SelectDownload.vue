<script setup>
import FullScreenLoading from '@/Components/FullScreenLoading.vue';
import LoadingPrimary from '../../LoadingPrimary.vue';
import { eror, succes } from '@/Helper/Toast';
import axios from 'axios';
import { onMounted, ref } from 'vue';

const download = (type) => {
    if (!type) return

    if (type === 'pdf') {
        pdf();
    }
    if (type === 'xlsx') {
        xlsx();
    }
}
const loading = ref(false);

async function pdf() {
    try{
        loading.value = true;
        const response = await axios.post(route('specific.request.download.pdf.user.all'));
        succes('Processing', 'Request download PDF all users has been successfully sent. Please wait for the process to complete.');
        let jobs = JSON.parse(localStorage.getItem('download') || '[]');
        jobs.push(response?.data?.id);
        localStorage.setItem('download', JSON.stringify(jobs));
    }catch(error){
        eror(error?.response?.status, error?.response?.data?.message);
    }finally{
        loading.value = false;
    }
}
async function xlsx() {
    try{
        loading.value = true;
        const response = await axios.post(route('specific.request.download.xlsx.user.all'));
        succes('Processing', 'Request download XLSX all users has been successfully sent. Please wait for the process to complete.');
        let jobs = JSON.parse(localStorage.getItem('download') || '[]');
        jobs.push(response?.data?.id);
        localStorage.setItem('download', JSON.stringify(jobs));
    }catch(error){
        eror(error?.response?.status, error?.response?.data?.message);
    }finally{
        loading.value = false;
    }
}
onMounted(()=>{
    
})
</script>

<template>
    <select @change="download($event.target.value)" name="" id="" class="flex rounded-lg border-2 border-slate-300 focus:border-sky-500 focus:ring-1 focus: ring-sky-300">
        <option disabled selected value="">Download</option>
        <option value="pdf">All Data PDF</option>
        <option value="xlsx">All Data .xlsx</option>
    </select>

    <FullScreenLoading v-if="loading">
        <LoadingPrimary />
    </FullScreenLoading>
</template>