<script setup>
import axios from 'axios';
import { eror, succes } from '@/Helper/Toast';
import FullScreenLoading from '@/Components/FullScreenLoading.vue';
import LoadingPrimary from '../../LoadingPrimary.vue';
import { ref } from 'vue';

const props = defineProps(['id']);
const loading = ref(false);
const download = (type) => {
    if (!type) return

    if (type === 'pdf') {
        pdf();
    }
    if (type === 'xlsx') {
        xlsx();
    }
}
async function pdf() {
    if(!props?.id){
        eror('Failed', 'Please select month first');
        return;
    }
    try{
        loading.value = true;
        const response = await axios.post(route('specific.request.download.pdf.schedule',{
            id: props?.id
        }));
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
    if(!props?.id){
        eror('Failed', 'Please select month first');
        return;
    }
    try{
        loading.value = true;
        const response = await axios.post(route('specific.request.download.xlsx.schedule',{
            id: props?.id
        }));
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
</script>

<template>
    <select name="" id="" class="flex rounded-lg" @change="download($event.target.value)">
        <option value="" disabled selected>Download</option>
        <option value="pdf">PDF</option>
        <option value="xlsx">.xlsx</option>
    </select>

    <FullScreenLoading v-if="loading" >
        <LoadingPrimary />
    </FullScreenLoading>
</template>