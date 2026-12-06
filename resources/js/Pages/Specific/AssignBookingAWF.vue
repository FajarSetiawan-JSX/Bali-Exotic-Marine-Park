<script setup>
import { onMounted, ref, watch } from 'vue';
import { Head, Link, usePage } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { CalendarCheck, ChevronDown, ClipboardCheck, IdCard, MoveLeft, Package } from 'lucide-vue-next';
import axios from 'axios';
import { eror, succes } from '@/Helper/Toast';
import { computed } from 'vue';
import FullScreenLoading from '@/Components/FullScreenLoading.vue';
import LoadingPrimary from '@/Components/Layout/LoadingPrimary.vue';

const page = usePage();
const props = defineProps(['basic', 'orders', 'officers', 'programs']);
const officers = ref([]);
const programs = ref([]);
const tickets = ref([]);
const loading = ref(false);
const form = ref({
    officer: '',
    program: '',
    session: '',
    max: '',
    orders: [],
});
function resetForm() {
    form.value = {
        officer: '',
        program: '',
        session: '',
        max: '',
        orders: [],
    };
}

async function submit() {
    if(Number(form.value?.orders?.length) > Number(selectprogram?.value?.max)){
        eror('Failed', 'Selected tickets exceed the maximum allowed for this program');
        return;
    }
    try {
        loading.value = true;
        form.value.max = selectprogram.value?.max;
        const response = await axios.post(route('specific.booking.order.assign.store'), form.value);
        ticketavailable.value = ticketavailable.value?.filter(item => !form.value?.orders?.includes(item?.id))
        tickets.value = tickets.value?.filter(item => !form.value?.orders?.includes(item?.id))
        resetForm();
        succes('Success', 'Successfully assigned officer to booking schedule');
    } catch (error) {
        eror(error?.response?.status, error?.response?.data?.message);
    }finally {
        loading.value = false;
    }
}
const ticketavailable = computed(() => {
    return tickets.value.filter(ticket => {
        const matchSession = !form.value.session || ticket.session === form.value.session;
        const matchProgram = !form.value.program || ticket.program_id == form.value.program;
        return matchSession && matchProgram;
    });
});
const selectprogram = computed(() => {
    return programs.value?.find(program => program.id == form.value.program);
});
onMounted(()=>{
    officers.value = props?.officers;
    programs.value = props?.programs;
    tickets.value = props?.orders;
})
</script>

<template>
    <Head title="Assign Booking AWF" />
    <AuthenticatedLayout>
        <template #header>
            <h1 class="font-semibold">Assign Booking AWF</h1>
        </template>

        <form @submit.prevent="submit" class="mx-auto grid gap-6">
            <section class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-6">
                <header class="flex flex-wrap items-start justify-between gap-3 border-b border-slate-200 pb-4">
                    <div>
                        <h2 class="text-xl font-bold">Assignment of Officer</h2>
                        <p class="text-sm text-slate-500">Select an officer and an available program side-by-side to assign a booking schedule for today.</p>
                    </div>
                    <Link :href="route('daily.basic.detail', props?.basic?.id)" class="inline-flex w-full items-center justify-center gap-2 rounded-lg bg-black px-3 py-1 text-sm font-semibold text-white sm:w-auto active:scale-95 transition-all duration-300">
                        <MoveLeft class="size-4" /> Back
                    </Link>
                </header>

                <div class="mt-5 grid gap-4 lg:grid-cols-2">
                    <!-- Officer -->
                    <div class="grid gap-4 rounded-xl border border-slate-200 bg-slate-50 p-4">
                        <div class="flex items-center gap-3">
                            <span class="grid size-10 place-items-center rounded-lg bg-sky-100 text-sky-800"><IdCard class="size-5" /></span>
                            <div>
                                <h3 class="text-md font-bold">Select Officer</h3>
                                <p class="text-xs text-slate-500">Available officers of AWF Division</p>
                            </div>
                        </div>
                        <label class="grid gap-1 text-xs font-semibold">
                            Officer AWF
                            <div class="relative">
                                <select v-model="form.officer" class="w-full appearance-none rounded-lg border border-slate-300 bg-white px-3 py-2 pr-9 text-sm font-normal">
                                    <option value="" disabled selected>Select Officer</option>
                                    <option v-for="officer in officers" :key="officer.id" :value="officer.id">
                                        {{ officer.name }} ({{ officer.position }})
                                    </option>
                                </select>
                                <ChevronDown class="pointer-events-none absolute right-3 top-1/2 size-4 -translate-y-1/2 text-slate-500" />
                            </div>
                        </label>
                    </div>

                    <!-- Program -->
                    <div class="grid gap-4 rounded-xl border border-slate-200 bg-slate-50 p-4">
                        <div class="flex items-center gap-3">
                            <span class="grid size-10 place-items-center rounded-lg bg-teal-100 text-teal-700"><Package class="size-5" /></span>
                            <div>
                                <h3 class="text-md font-bold">Program & Session</h3>
                                <p class="text-xs text-slate-500">Select programs and sessions to assign</p>
                            </div>
                        </div>
                        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                            <label class="grid gap-1 text-xs font-semibold">
                                Program
                                <div class="relative">
                                    <select v-model="form.program" class="w-full appearance-none rounded-lg border border-slate-300 bg-white px-3 py-2 pr-9 text-sm font-normal">
                                        <option value="" disabled selected>Select Program</option>
                                        <option v-for="program in programs" :key="program?.id" :value="program.id">
                                            {{ program?.name }}
                                        </option>
                                    </select>
                                    <ChevronDown class="pointer-events-none absolute right-3 top-1/2 size-4 -translate-y-1/2 text-slate-500" />
                                </div>
                            </label>
                            <label class="grid gap-1 text-xs font-semibold">
                                Select Session
                                <div class="relative">
                                    <select v-model="form.session" class="w-full appearance-none rounded-lg border border-slate-300 bg-white px-3 py-2 pr-9 text-sm font-normal">
                                        <option selected disabled value="">Select Session</option>
                                        <option :value="'09:30'">09:30</option>
                                        <option :value="'10:00'">10:00</option>
                                        <option :value="'10:30'">10:30</option>
                                        <option :value="'11:30'">11:30</option>
                                        <option :value="'12:00'">12:00</option>
                                        <option :value="'13:00'">13:00</option>
                                        <option :value="'14:00'">14:00</option>
                                        <option :value="'15:00'">15:00</option>
                                        <option :value="'16:00'">16:00</option>
                                    </select>
                                    <ChevronDown class="pointer-events-none absolute right-3 top-1/2 size-4 -translate-y-1/2 text-slate-500" />
                                </div>
                            </label>
                        </div>
                    </div>
                </div>

                <footer class="mt-5 flex flex-wrap items-center justify-between gap-3 border-t border-slate-200 pt-4">
                    <p class="text-sm text-slate-600">Maximal Selection : <span class="font-bold text-black">{{ selectprogram?.max ?? 0 }}</span></p>
                    <button type="submit" class="inline-flex w-full items-center justify-center gap-2 rounded-lg bg-sky-800 px-5 py-2.5 text-sm font-semibold text-white hover:bg-sky-900 sm:w-auto">
                        <ClipboardCheck class="size-4" /> Assign Officer
                    </button>
                </footer>
            </section>
            <!-- Booking list -->
            <section class="grid gap-3">
                <header class="flex flex-wrap items-start justify-between gap-2 px-1">
                    <div>
                        <h2 class="text-lg font-bold">Booking Tickets</h2>
                        <p class="text-xs text-slate-500">list of ticket bookings for today.</p>
                    </div>
                    <template v-if="selectprogram">
                        <span :class="form.orders.length > selectprogram?.max ? 'bg-red-200 text-red-800' : 'bg-slate-200 text-slate-600'" class="rounded-full px-3 py-1 text-xs font-semibold">{{ form.orders.length }} selected tickets</span>
                    </template>
                </header>

                <div class="overflow-x-auto rounded-2xl border border-slate-200 bg-white shadow-sm">
                    <table class="w-full min-w-max text-left text-sm">
                        <thead class="bg-slate-50 text-xs font-semibold text-slate-500">
                            <tr>
                                <th class="px-5 py-3">No</th>
                                <th class="px-5 py-3">NAME</th>
                                <th class="px-5 py-3">PROGRAM</th>
                                <th class="px-5 py-3">CATEGORY</th>
                                <th class="px-5 py-3">SESION</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200">
                            <tr v-for="(ticket, index) in ticketavailable" :key="ticket?.id" class="hover:bg-slate-50">
                                <td class="px-5 py-4 font-mono text-xs">{{ index + 1 }}</td>
                                <td class="px-5 py-4 flex items-center gap-2">
                                    <label class="flex items-center gap-2">
                                        <input type="checkbox" :value="ticket?.id" v-model="form.orders" class="rounded border-slate-300 text-emerald-500 focus:ring-emerald-600" />
                                    </label>
                                    {{ ticket?.bookingname }}
                                </td>
                                <td class="px-5 py-4">{{ ticket?.program }}</td>
                                <td class="px-5 py-4">{{ ticket?.category }}</td>
                                <td class="px-5 py-4 text-xs text-slate-500">{{ ticket.session }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>
        </form>

        <FullScreenLoading v-if="loading">
            <LoadingPrimary />
        </FullScreenLoading>

    </AuthenticatedLayout>
</template>