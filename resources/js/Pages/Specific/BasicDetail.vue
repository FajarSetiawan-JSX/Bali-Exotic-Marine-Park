<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';
import { onMounted, ref, watch } from 'vue';
import { eror, succes } from '@/Helper/Toast';
import axios from 'axios';
import { usePage } from '@inertiajs/vue3';
import { ShoppingCart, Calendar, Clock, Flashlight, UserPlus, Truck, MapPin, TriangleAlert, ArrowRight, CircleCheck, User, ClipboardCheck, FolderCheck, ConciergeBell, Spotlight, Cat, FishOff, WavesLadder, FolderKanban, Syringe, CalendarCheck, SquareChartGantt, Settings, Siren, Cctv, Check, X, DollarSign, UserRoundCheck } from "lucide-vue-next";
import LoadingPrimary from '@/Components/Layout/LoadingPrimary.vue';
import { formatTime } from '@/Helper/FormatTime';
import FullScreenLoading from '@/Components/FullScreenLoading.vue';
import Create from '@/Components/Layout/Specific/Security/Visitor/Create.vue';
import Alert from '@/Components/Layout/Specific/Security/Visitor/Alert.vue';
import Menu from '@/Components/Menu.vue';
import CreateDelevery from '@/Components/Layout/Specific/Security/Delivery/CreateDelevery.vue';
import BookingCreate from '@/Components/Layout/Specific/Booking/BookingCreate.vue';
import OrderCreate from '@/Components/Layout/Specific/Order/OrderCreate.vue';
import PoolCreate from '@/Components/Layout/Specific/Pool/PoolCreate.vue';
import MamalReportCreate from '@/Components/Layout/Specific/Mamals/MamalReportCreate.vue';
import MamalDietCreate from '@/Components/Layout/Specific/Mamals/MamalDietCreate.vue';
import WorkOrderCreate from '@/Components/Layout/Specific/WorkOrder/WorkOrderCreate.vue';
import Table from '@/Components/Layout/Specific/Diet/Table.vue';
import PoolPlanCreate from '@/Components/Layout/Specific/Pool/PoolPlanCreate.vue';
import MamalReportVet from '@/Components/Layout/Specific/Mamals/MamalReportVet.vue';
import ReportMamalToday from '@/Components/Layout/Specific/Mamals/ReportMamalToday.vue';
import TablePurchaseOrder from '@/Components/Layout/Specific/Order/TablePurchaseOrder.vue';
import { computed } from 'vue';
import TableMaintenance from '@/Components/Layout/Specific/WorkOrder/TableMaintenance.vue';
import BookingToday from '@/Components/Layout/Specific/Booking/BookingToday.vue';
import GetAssignMM from '@/Components/Layout/Specific/Booking/GetAssignMM.vue';
import GetAssign from '@/Components/Layout/Specific/Booking/GetAssign.vue';

const user = usePage().props?.auth;
const props = defineProps(['basic', 'bookingmethodes', 'programcategories', 'suppliers', 'mamals', 'pools', 'programs', 'patrols', 'areas', 'visitors', 'deliveries', 'items', 'workdorders', 'opening', 'closing', 'incidents', 'controls', 'bookings', 'officers', 'products', 'purchases', 'poolreports', 'poolplans']);
const basic = ref({});
const search = ref('');
const modaldelivery = ref(false);
const tipe = ref('');
const modalalert = ref(false)
const modalvisitor = ref(false);
const modalbooking = ref(false);
const modalorder = ref(false);
const modalpool = ref(false);
const modalmamal = ref(false);
const modalmamalvet = ref(false);
const modaldiet = ref(false);
const modalplan = ref(false);
const modalworkorder = ref(false);
const record = ref({});
const loading = ref(false);
const bookingtoday = ref([]);
const newbookingtoday = ref(null);
const newmamalreport = ref(null);
const newdietplan = ref(null);

const progresspatrol = ref(0);
const percentageopening = ref(0);
const percentageopeningnormal = ref(0);
const percentageopeningcase = ref(0);
const percentageclosing = ref(0);
const percentageclosingnormal = ref(0);
const percentageclosingcase = ref(0);
async function done() {
    try{
        loading.value = true;
        const response = await axios.patch(route('specific.basics.information.daily.done', basic?.value.id));
        basic.value.done = true;
        succes('Success', 'Progress complete!');
    }catch(error){
        console.log(error?.response);
        eror(error?.response?.status, error?.response?.statusText);
    }finally{
        loading.value = false;
    }
}

watch(()=>search.value, ($newsearch)=>{
    if($newsearch){
        setTimeout(() => {
            get()
        }, 1000);
    }
},{ immediate: true });
function handlesuccesscreatevisitor (type, name, info, time){
    modalvisitor.value = false;
    tipe.value = type;
    let data = {
        name: name,
        information: info,
        time: time
    }
    visitors.value?.push(data);
    succes('Success', 'Success create new visitor');
    setTimeout(() => {
        modalalert.value = true;
    }, 500);
}
function handleclosealert (){
    modalalert.value = false;
    tipe.value = '';
}
function handlesuccesscreatebooking(name, payment, methode, total, respon){
    modalbooking.value = false;
    succes('Success', 'Success create new booking');
    let data = {
        id: '',
        name: name,
        payment: payment,
        methode: methode,
        total: total
    }
    if(respon){
        newbookingtoday.value = respon;
    }
    bookings.value?.push(data);
}
function handlesuccesscreatedietplan(data){
    modaldiet.value = false;
    succes('Success', 'Success create new diet plan');
    newdietplan.value = data;
}
function handlesuccesscreatepool(data){
    modalpool.value = false;
    succes('Success', 'Success create new pool report');
    let parsing = {
        id: data?.id,
        pool: data?.pool,
        time: data?.time,
    }
    poolreports.value?.push(parsing);
}
function handlesuccesscreatepoolplan(data){
    modalplan.value = false;
    succes('Success', 'Success create new pool plan');
    let respon = {
        id: data?.id,
        pool: data?.pool.name,
        chlorine: data?.chlorine,
        soda: data?.soda,
        hcl: data?.hcl,
    }
    poolplans.value?.push(respon);
}
function handlesuccesscreatemamalvet(){
    modalmamalvet.value = false;
    succes('Success', 'Success create new mamal report VET');
    window.location.reload();
}
function handlesuccesscreatemamalreport(data){
    modalmamal.value = false;
    succes('Success', 'Success create new mamal report');
    newmamalreport.value = data;
}
function handleopenmamalreportvet(data){
    modalmamalvet.value = true;
    record.value = data;
}
function handleclosemamalreportvet(){
    modalmamalvet.value = false;
    record.value = {};
}
function handlesuccesscreateworkorder(name, qty, status){
    modalworkorder.value = false;
    succes('Success', 'Success create new work order');
    let data = {
        name: name,
        qty: qty,
        status: status
    }
    workorders.value?.push(data);
}
function handlesuccesscreatedelivery(type, sender, information, receiver){
    modaldelivery.value = false;
    succes('Success', 'Success create new delivery');
    let data = {
        sender: sender,
        receiver: receiver,
        status: false,
        information: information,
        type: type
    }
    deliveries?.value?.push(data);
}
function handlesuccesscreatepurchaseorder(data){
    modalorder.value = false;
    succes('Success', 'Success create new purchase order');
    let order = {
        item: data?.item,
        category: data?.category,
        status: data?.status,
    }
    purchases.value?.push(order);

}
onMounted(()=>{
    basic.value = props?.basic;

    setTimeout(()=>{
        const timerId = setInterval(() => {
            progresspatrol.value++
            if (progresspatrol.value >= patrolcounttarget.value) {
                progresspatrol.value = patrolcounttarget.value;
                clearInterval(timerId);
                return
            }
            }, 50);
    }, 1000)
    visitors.value = props?.visitors ?? [];
    deliveries.value = props?.deliveries ?? [];
    workorders.value = props?.workdorders ?? [];
    bookings.value = props?.bookings ?? [];
    purchases.value = props?.purchases ?? [];
    poolreports.value = props?.poolreports ?? [];
    poolplans.value = props?.poolplans ?? [];
    setTimeout(()=>{
        const openingnormal = setInterval(() => {
            if (percentageopening.value >= openingpercentage.value) {
                percentageopening.value = openingpercentage.value;
                clearInterval(openingnormal);
                return
            }
            percentageopening.value++
            }, 50);
    }, 1000)
    setTimeout(()=>{
        const openingnormalanswered = setInterval(() => {
            if (percentageopeningnormal.value >= openingnormalansweredpercentage.value) {
                percentageopeningnormal.value = openingnormalansweredpercentage.value;
                clearInterval(openingnormalanswered);
                return
            }
            percentageopeningnormal.value++
            }, 50);
    }, 1000)
    setTimeout(()=>{
        const openingcaseanswered = setInterval(() => {
            if (percentageopeningcase.value >= openingcaseansweredpercentage.value) {
                percentageopeningcase.value = openingcaseansweredpercentage.value;
                clearInterval(openingcaseanswered);
                return
            }
            percentageopeningcase.value++
            }, 50);
    }, 1000)

    setTimeout(()=>{
        const closingnormal = setInterval(() => {
            if (percentageclosing.value >= closingpercentage.value) {
                percentageclosing.value = closingpercentage.value;
                clearInterval(closingnormal);
                return
            }
            percentageclosing.value++
            }, 50);
    }, 1000)
    setTimeout(()=>{
        const closingnormalanswered = setInterval(() => {
            if (percentageclosingnormal.value >= closingnormalansweredpercentage.value) {
                percentageclosingnormal.value = closingnormalansweredpercentage.value;
                clearInterval(closingnormalanswered);
                return
            }
            percentageclosingnormal.value++
            }, 50);
    }, 1000)
    setTimeout(()=>{
        const closingcaseanswered = setInterval(() => {
            if (percentageclosingcase.value >= closingcaseansweredpercentage.value) {
                percentageclosingcase.value = closingcaseansweredpercentage.value;
                clearInterval(closingcaseanswered);
                return
            }
            percentageclosingcase.value++
            }, 50);
    }, 1000)
})

//patrol
const patrolcounttarget = computed(()=>{
    return Math.round((props?.patrols?.length / props?.areas)*100)
})
const couting = (answer, total)=>{
    return Math.round((answer / total) * 100)
}

//visitor
const visitors = ref([]);
const latestvisitor = computed(()=>{
    return visitors.value[visitors?.value?.length - 1]
})

//deliveries
const deliveries = ref([]);
const received = computed(()=>{
    return deliveries?.value?.filter(item => {
        return item?.status == true
    }).length ?? 0
})
const unreceived = computed(()=>{
    return deliveries?.value?.filter(item => {
        return item?.status == false
    }).length ?? 0
})

//workorders
const workorders = ref([]);

//opening multimedia
const openingtotal = computed(()=>{
    return props?.opening?.answers?.length ?? 0
})
const openinganswered = computed(()=>{
    return props?.opening?.answers?.filter(item => {
        return item?.answer != null
    }).length ?? 0
})
const openingpercentage = computed(()=>{
    return openingtotal.value > 0 ? Math.round((openinganswered.value / openingtotal.value) * 100) : 0;
})
const openingnormaltotal = computed(()=>{
    return props?.opening?.answers?.filter(item => {
        return item?.case == 'Normal'
    }).length ?? 0
})
const openingnormalansweredpercentage = computed(()=>{
    const data = props?.opening?.answers?.filter(item => {
        return item?.case == 'Normal' && item?.answer != null
    }).length ?? 0
    return Math.round((data / openingnormaltotal.value) * 100)
})
const openingcasetotal = computed(()=>{
    return props?.opening?.answers?.filter(item => {
        return item?.case == 'Case'
    }).length ?? 0
})
const openingcaseansweredpercentage = computed(()=>{
    const data = props?.opening?.answers?.filter(item => {
        return item?.case == 'Case' && item?.answer != null
    }).length ?? 0
    return Math.round((data / openingcasetotal.value) * 100)
})

//closing multimedia
const closingtotal = computed(()=>{
    return props?.closing?.answers?.length ?? 0
})
const closinganswered = computed(()=>{
    return props?.closing?.answers?.filter(item => {
        return item?.answer != null
    }).length ?? 0
})
const closingpercentage = computed(()=>{
    return closingtotal.value > 0 ? Math.round((closinganswered.value / closingtotal.value) * 100) : 0;
})
const closingnormaltotal = computed(()=>{
    return props?.closing?.answers?.filter(item => {
        return item?.case == 'Normal'
    }).length ?? 0
})
const closingnormalansweredpercentage = computed(()=>{
    const data = props?.closing?.answers?.filter(item => {
        return item?.case == 'Normal' && item?.answer != null
    }).length ?? 0
    return Math.round((data / closingnormaltotal.value) * 100)
})
const closingcasetotal = computed(()=>{
    return props?.closing?.answers?.filter(item => {
        return item?.reference
    }).length ?? 0
})
const closingcaseansweredpercentage = computed(()=>{
    const data = props?.closing?.answers?.filter(item => {
        return item?.any && item?.answer != null
    }).length ?? 0
    return Math.round((data / closingcasetotal.value) * 100)
})

//incident
const latestincident = computed(()=>{
    return props?.incidents[props?.incidents?.length - 1] ?? null
})

//bookings
const bookings = ref([]);

//purchases
const purchases = ref([]);

//poolreport
const poolreports = ref([]);
const percentagepoolreport = computed(()=>{
    return poolreports.value?.length > 0 ? Math.round((poolreports.value?.length / props?.pools?.length) * 100) : 0;
})

//poolplans
const poolplans = ref([]);
</script>

<template>
    <Head title="Basic Detail" />
    <AuthenticatedLayout>
        <template #header>
            <h1 class="font-semibold">Basic Detail</h1>
        </template>
        <div class="space-y-4 md:space-y-6">
            <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-slate-900 via-slate-900 to-teal-800 p-5 md:p-8 text-white">
                <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-5">
                    <div>
                        <div class="flex flex-wrap items-center gap-2 mb-4">
                            <span class="flex items-center gap-1.5 rounded-full bg-white/10 px-3 py-1 text-xs md:text-sm">
                                <Calendar class="size-3.5" /> {{ basic?.date }}
                            </span>
                            <span class="flex items-center gap-1.5 rounded-full bg-emerald-400/20 px-3 py-1 text-xs md:text-sm text-emerald-300">
                                <Clock class="size-3.5" /> {{ basic?.time }} {{ formatTime(basic?.start) }} - {{ formatTime(basic?.end) }}
                            </span>
                        </div>
                        <h1 class="text-xl md:text-2xl xl:text-3xl font-semibold">Halo, {{ basic?.name }}!</h1>
                        <p class="mt-1 max-w-md text-sm md:text-base text-slate-300">
                            Start making progress now and complete your tasks!
                        </p>
                    </div>
                    <div>
                        <template v-if="!basic.done">
                            <div class="flex flex-wrap gap-2 md:gap-3 max-w-xl">
                                <Menu v-if="user.web.includes('daily.patrol.create')" :href="route('daily.patrol.create', props?.basic?.id)" class="flex items-center gap-1.5 rounded-lg bg-teal-400 px-3.5 py-2 text-sm md:text-sm font-medium text-slate-900 hover:bg-teal-300 active:scale-95 transition-all duration-300">
                                    <Flashlight class="size-4" /> Patrol
                                </Menu>
                                <Menu v-if="user.web.includes('control.create')" :href="route('control.create', props?.basic?.id)" class="flex items-center gap-1.5 rounded-lg bg-teal-400 px-3.5 py-2 text-sm md:text-sm font-medium text-slate-900 hover:bg-teal-300 active:scale-95 transition-all duration-300">
                                    <Spotlight class="size-4" /> Control
                                </Menu>
                                <button v-if="user.api.includes('specific.security.delivery.store')" type="button" @click="modalvisitor = true" class="flex items-center gap-1.5 rounded-lg bg-white/10 px-3.5 py-2 text-xs md:text-sm hover:bg-white/20 active:scale-95 transition-all duration-300">
                                    <UserPlus class="size-4" /> Report Visitor
                                </button>
                                <button v-if="user.api.includes('specific.security.delivery.store')" type="button" @click="modaldelivery = true" class="flex items-center gap-1.5 rounded-lg bg-white/10 px-3.5 py-2 text-xs md:text-sm hover:bg-white/20 active:scale-95 transition-all duration-300">
                                    <Truck class="size-4" /> Report Delivery
                                </button>
                                <Menu v-if="user.web.includes('incident.create')" :href="route('incident.create', props?.basic?.id)" class="flex items-center gap-1.5 rounded-lg bg-red-400 px-3.5 py-2 text-sm md:text-md font-medium text-slate-900 hover:bg-red-300 active:scale-95 transition-all duration-300">
                                    <TriangleAlert class="size-4" /> Incident
                                </Menu>
                                <button v-if="user.api.includes('specific.booking.store')" type="button" @click="modalbooking = true" class="flex items-center gap-1.5 rounded-lg bg-white/10 px-3.5 py-2 text-xs md:text-sm hover:bg-white/20 active:scale-95 transition-all duration-300">
                                    <ConciergeBell class="size-4" /> Booking
                                </button>
                                <button v-if="user.api.includes('specific.order.store')" type="button" @click="modalorder = true" class="flex items-center gap-1.5 rounded-lg bg-white/10 px-3.5 py-2 text-xs md:text-sm hover:bg-white/20 active:scale-95 transition-all duration-300">
                                    <ShoppingCart class="size-4" /> Purchase Order
                                </button>
                                <button v-if="user.api.includes('specific.mammal.report.store')" type="button" @click="modalmamal = true" class="flex items-center gap-1.5 rounded-lg bg-white/10 px-3.5 py-2 text-xs md:text-sm hover:bg-white/20 active:scale-95 transition-all duration-300">
                                    <Cat class="size-4" /> Mammals Report
                                </button>
                                <template v-if="user.api.includes('specific.diet.store')">
                                    <button type="button" @click="modaldiet = true" class="flex items-center gap-1.5 rounded-lg bg-white/10 px-3.5 py-2 text-xs md:text-sm hover:bg-white/20 active:scale-95 transition-all duration-300">
                                        <FishOff class="size-4" /> Mammals Diet Plan
                                    </button>
                                </template>
                                <button v-if="user.api.includes('specific.pool.report.store')" type="button" @click="modalpool = true" class="flex items-center gap-1.5 rounded-lg bg-white/10 px-3.5 py-2 text-xs md:text-sm hover:bg-white/20 active:scale-95 transition-all duration-300">
                                    <WavesLadder class="size-4" /> Pool Report
                                </button>
                                <button v-if="user.api.includes('specific.pool.plan.store')" type="button" @click="modalplan = true" class="flex items-center gap-1.5 rounded-lg bg-white/10 px-3.5 py-2 text-xs md:text-sm hover:bg-white/20 active:scale-95 transition-all duration-300">
                                    <FolderKanban class="size-4" /> Pool Plan
                                </button>
                                <button v-if="user.api.includes('specific.work.order.store')" type="button" @click="modalworkorder = true" class="flex items-center gap-1.5 rounded-lg bg-white/10 px-3.5 py-2 text-xs md:text-sm hover:bg-white/20 active:scale-95 transition-all duration-300">
                                    <SquareChartGantt class="size-4" /> Work Order
                                </button>
                                <Menu v-if="user.web.includes('daily.opening.gear.check.create')" :href="route('daily.opening.gear.check.create', props?.basic?.id)" class="flex items-center gap-1.5 rounded-lg bg-white/10 px-3.5 py-2 text-xs md:text-sm hover:bg-white/20 active:scale-95 transition-all duration-300">
                                    <Settings class="size-4" /> Opening Check Gear
                                </Menu>
                                <Menu v-if="user.web.includes('daily.closing.gear.check.create')" :href="route('daily.closing.gear.check.create', props?.basic?.id)" class="flex items-center gap-1.5 rounded-lg bg-white/10 px-3.5 py-2 text-xs md:text-sm hover:bg-white/20 active:scale-95 transition-all duration-300">
                                    <Settings class="size-4" /> Closing Check Gear
                                </Menu>
                                <Menu v-if="user.web.includes('specific.assign.booking.awf.create')" :href="route('specific.assign.booking.awf.create', props?.basic?.id)" class="flex items-center gap-1.5 rounded-lg bg-white/10 px-3.5 py-2 text-xs md:text-sm hover:bg-white/20 active:scale-95 transition-all duration-300">
                                    <UserRoundCheck class="size-4" /> Assign Bookings
                                </Menu>
                                <Menu v-if="user.web.includes('specific.assign.booking.mm.create')" :href="route('specific.assign.booking.mm.create', props?.basic?.id)" class="flex items-center gap-1.5 rounded-lg bg-white/10 px-3.5 py-2 text-xs md:text-sm hover:bg-white/20 active:scale-95 transition-all duration-300">
                                    <UserRoundCheck class="size-4" /> Assign Staff
                                </Menu>
                                <Menu v-if="user.web.includes('specific.cbc.create')" :href="route('specific.cbc.create', props?.basic?.id)" class="flex items-center gap-1.5 rounded-lg bg-white/10 px-3.5 py-2 text-xs md:text-sm hover:bg-white/20 active:scale-95 transition-all duration-300">
                                    <Syringe class="size-4" /> CBC
                                </Menu>
                                <Menu v-if="user.web.includes('specific.chimestry.create')" :href="route('specific.chimestry.create', props?.basic?.id)" class="flex items-center gap-1.5 rounded-lg bg-white/10 px-3.5 py-2 text-xs md:text-sm hover:bg-white/20 active:scale-95 transition-all duration-300">
                                    <Syringe class="size-4" /> Chemistry
                                </Menu>
                            </div>
                            <form action="" @submit.prevent="done">
                                <button type="submit" class="w-full py-1 rounded-sm bg-white flex items-center justify-center gap-x-1.5 text-slate-500 font-second text-sm my-5 hover:bg-emerald-100 transition-all duration-300 active:scale-95">
                                    <ClipboardCheck size="15" class="text-slate-500" />
                                    Mark as done
                                </button>
                            </form>
                        </template>
                        <template v-else>
                            <div class="max-w-max px-5 py-1.5 bg-white/10 text-white text-md flex gap-x-2 items-center justify-center rounded-md mx-auto">
                                <FolderCheck size="20" class="text-emerald-300" />
                                Done!
                            </div>
                        </template>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 md:gap-6">
                <div v-if="user?.web?.includes('daily.patrol.create')" class="rounded-2xl border border-slate-200">
                    <div class="flex items-start justify-between p-4 md:p-5">
                        <div>
                            <h2 class="text-sm md:text-base font-semibold text-slate-900">Patrol</h2>
                        </div>
                        <template v-if="progresspatrol >= 100">
                            <span class="rounded-full bg-teal-50 px-2.5 py-1 text-xs font-medium text-teal-600">complete</span>
                        </template>
                        <template v-else>
                            <span class="rounded-full bg-orange-50 px-2.5 py-1 text-xs font-medium text-orange-600">uncomplete</span>
                        </template>
                    </div>

                    <div class="px-4 md:px-5">
                        <div class="flex items-center justify-between text-xs md:text-sm text-slate-600">
                            <span>Patrol Progress Area</span>
                            <span class="font-semibold text-slate-900">{{ progresspatrol }}%</span>
                        </div>
                        <div class="mt-1.5 h-2 rounded-full bg-slate-100">
                            <div class="h-2 rounded-full bg-gradient-to-r from-sky-400 to-blue-600 transition-all duration-300" :style="{width: `${progresspatrol}%`}" />
                        </div>
                        <div class="mt-1 flex justify-between text-xs text-slate-400">
                            <span>{{ props?.patrols?.length }} of {{ props?.areas }} areas</span>
                        </div>
                    </div>
                    <template v-if="props?.patrols?.length > 0">
                        <TransitionGroup name="stagger" appear tag="div" class="max-h-64 overflow-y-auto scroll-area p-2 md:p-3">
                            <div v-for="(patrol, index) in props?.patrols" :key="index" :style="{ transitionDelay: `${index * 0.12}s` }" class="mt-4">
                                <p class="mt-2 flex items-center gap-1.5 text-xs md:text-sm font-medium text-slate-900">
                                    <MapPin class="size-4 text-slate-400" /> {{ patrol?.area }}
                                </p>
                                <div class="flex items-center justify-between flex-wrap gap-2">
                                    <p class="text-xs text-slate-500 ml-5.5">{{ patrol?.answered }} of {{ patrol?.total }} questions</p>
                                    <p class="text-xs text-slate-500 ml-5.5">{{ couting(patrol?.answered, patrol?.total) }}%</p>
                                </div>
                                <div class="w-full">
                                    <div class="h-1 rounded-full bg-emerald-600" :style="{width: `${couting(patrol?.answered, patrol?.total)}%`}" />
                                </div>
                            </div>
                        </TransitionGroup>
                    </template>
                    <template v-else>
                        <p class="text-center text-slate-500 font-second my-2 text-xs">No patrol exists yet</p>
                    </template>

                    <div class="mt-4 flex items-center justify-end border-t border-slate-100 pt-3 text-xs md:text-sm p-4 md:p-5">
                        <Menu :href="route('daily.patrols')" class="flex items-center gap-1 font-medium text-teal-600 hover:underline">Preview all <ArrowRight class="size-3.5" /></Menu>
                    </div>
                </div>

                <div v-if="user?.api?.includes('specific.incident.report.store')" class="rounded-2xl border border-slate-200">
                    <div class="flex items-start justify-between p-4 md:p-5">
                        <div>
                            <h2 class="text-sm md:text-base font-semibold text-slate-900">Incident report</h2>
                            <p v-if="latestincident" class="text-xs md:text-sm text-slate-500">latest incident at <span class="text-slate-700">{{ latestincident?.time }}</span></p>
                        </div>
                        <div class="p-2 rounded-sm bg-red-100">
                            <Siren size="15" class="text-red-500" />
                        </div>
                    </div>
                    <template v-if="props?.incidents?.length > 0">
                        <TransitionGroup name="stagger" appear tag="div" class="max-h-80 overflow-y-auto scroll-area px-2 md:px-3">
                            <div v-for="(incident, index) in props?.incidents" :key="index" :style="{ transitionDelay: `${index * 0.12}s` }" class="mt-4 space-y-1.5">
                                <div class="flex items-center justify-between">
                                    <p class="text-xs md:text-sm text-slate-600"><span class="text-slate-400">{{ index + 1 }}.</span> Percentage</p>
                                    <p class="text-xs md:text-sm text-slate-400">{{ incident?.percentage }}%</p>
                                </div>
                                <div class="w-full rounded-full overflow-hidden">
                                    <div class="h-1 bg-red-500 rounded-full transition-all duration-300" :style="{ width: `${incident?.percentage}%`}" />
                                </div>
                                <p class="text-xs text-slate-400 flex items-center justify-start gap-1"><Clock size="14" />{{ incident?.time }}</p>
                            </div>
                        </TransitionGroup>
                    </template>
                    <template v-else>
                        <p class="text-center text-slate-500 font-second my-2 text-xs">No incident exists yet</p>
                    </template>

                    <div class="flex items-center justify-between border-t border-slate-100 text-xs p-4 md:p-5">
                        <span class="text-slate-500">{{ props?.incidents?.length }} incidents recorded</span>
                        <Menu :href="route('incidents')" class="flex items-center gap-1 font-medium text-teal-600 hover:underline">Preview all <ArrowRight class="size-3.5" /></Menu>
                    </div>
                </div>

                <div v-if="user?.api?.includes('specific.control.store')" class="rounded-2xl border border-slate-200">
                    <div class="flex items-start justify-between p-4 md:p-5">
                        <div>
                            <h2 class="text-sm md:text-base font-semibold text-slate-900">Control report</h2>
                            <p v-if="latestvisitor" class="text-xs md:text-sm text-slate-500">latest control at <span class="text-slate-700">{{ latestvisitor?.time }}</span></p>
                        </div>
                        <div class="p-2 rounded-sm bg-emerald-100">
                            <Cctv size="15" class="text-emerald-500" />
                        </div>
                    </div>
                    <template v-if="props?.controls?.length > 0">
                        <TransitionGroup name="stagger" appear tag="div" class="max-h-80 overflow-y-auto scroll-area px-2 md:px-3">
                            <div v-for="(control, index) in props?.controls" :key="index" :style="{ transitionDelay: `${index * 0.12}s` }" class="mt-4 space-y-1.5">
                                <div class="flex items-center justify-between">
                                    <p class="text-xs md:text-sm text-slate-600"><span class="text-slate-400">{{ index + 1 }}.</span> Index Normal</p>
                                    <p class="text-xs md:text-sm text-slate-400">{{ control?.percentage }}%</p>
                                </div>
                                <div class="w-full rounded-full overflow-hidden">
                                    <div class="h-1 bg-emerald-500 rounded-full transition-all duration-300" :style="{ width: `${control?.percentage}%`}" />
                                </div>
                                <p class="text-xs text-slate-400 flex items-center justify-start gap-1">{{ control?.normal }} / {{ control?.total }} Normal Quesstions</p>
                            </div>
                        </TransitionGroup>
                    </template>
                    <template v-else>
                        <p class="text-center text-slate-500 font-second my-2 text-xs">No control exists yet</p>
                    </template>

                    <div class="flex items-center justify-between border-t border-slate-100 text-xs p-4 md:p-5">
                        <span class="text-slate-500">{{ props?.controls?.length }} controls recorded</span>
                        <Menu :href="route('daily.controls')" class="flex items-center gap-1 font-medium text-teal-600 hover:underline">Preview all <ArrowRight class="size-3.5" /></Menu>
                    </div>
                </div>

                <div v-if="user?.web?.includes('daily.opening.gear.check')" class="rounded-2xl border border-slate-200">
                    <div class="flex items-start justify-between p-4 md:p-5">
                        <div>
                            <h2 class="text-sm md:text-base font-semibold text-slate-900">Opening Gear Check</h2>
                        </div>
                        <template v-if="props?.opening">
                            <span class="rounded-full bg-teal-50 px-2.5 py-1 text-xs font-medium text-teal-600">complete</span>
                        </template>
                        <template v-else>
                            <span class="rounded-full bg-orange-50 px-2.5 py-1 text-xs font-medium text-orange-600">uncomplete</span>
                        </template>
                    </div>

                    <div class="px-4 md:px-5">
                        <div class="flex items-center justify-between text-xs md:text-sm text-slate-600">
                            <span>Percentage</span>
                            <span class="font-semibold text-slate-900">{{ percentageopening }}%</span>
                        </div>
                        <div class="mt-1.5 h-2 rounded-full bg-slate-100">
                            <div class="h-2 rounded-full bg-gradient-to-r from-sky-400 to-blue-600 transition-all duration-300" :style="{width: `${percentageopening}%`}" />
                        </div>
                        <div class="mt-1 flex justify-between text-xs text-slate-400">
                            <span>{{ openinganswered }} of {{ openingtotal }} questions</span>
                        </div>
                    </div>
                    <template v-if="props?.opening">
                        <div class="max-h-64 overflow-y-auto scroll-area p-2 md:p-3">
                            <div class="mt-4">
                                <p class="mt-2 flex items-center gap-1.5 text-xs md:text-sm font-medium text-slate-900">
                                    <Check class="size-4 text-slate-400" />Normal
                                </p>
                                <div class="flex items-center justify-between flex-wrap gap-2">
                                    <p class="text-xs text-slate-500 ml-5.5">answered</p>
                                    <p class="text-xs text-slate-500 ml-5.5">{{ percentageopeningnormal }}%</p>
                                </div>
                                <div class="w-full">
                                    <div class="h-1 rounded-full bg-emerald-500" :style="{width: `${percentageopeningnormal}%`}" />
                                </div>
                            </div>

                            <div class="mt-4">
                                <p class="mt-2 flex items-center gap-1.5 text-xs md:text-sm font-medium text-slate-900">
                                    <X class="size-4 text-slate-400" />Abnormal
                                </p>
                                <div class="flex items-center justify-between flex-wrap gap-2">
                                    <p class="text-xs text-slate-500 ml-5.5">answered</p>
                                    <p class="text-xs text-slate-500 ml-5.5">{{ percentageopeningcase }}%</p>
                                </div>
                                <div class="w-full">
                                    <div class="h-1 rounded-full bg-red-600" :style="{width: `${percentageopeningcase}%`}" />
                                </div>
                            </div>
                        </div>
                    </template>
                    <template v-else>
                        <p class="text-center text-slate-500 font-second my-2 text-xs">No opening gear check exists yet</p>
                    </template>

                    <div class="mt-4 flex items-center justify-end border-t border-slate-100 pt-3 text-xs md:text-sm p-4 md:p-5">
                        <Menu :href="route('daily.opening.gear.check')" class="flex items-center gap-1 font-medium text-teal-600 hover:underline">Preview all <ArrowRight class="size-3.5" /></Menu>
                    </div>
                </div>

                <div v-if="user?.web?.includes('daily.closing.gear.check')" class="rounded-2xl border border-slate-200">
                    <div class="flex items-start justify-between p-4 md:p-5">
                        <div>
                            <h2 class="text-sm md:text-base font-semibold text-slate-900">Closing Gear Check</h2>
                        </div>
                        <template v-if="props?.closing">
                            <span class="rounded-full bg-teal-50 px-2.5 py-1 text-xs font-medium text-teal-600">complete</span>
                        </template>
                        <template v-else>
                            <span class="rounded-full bg-orange-50 px-2.5 py-1 text-xs font-medium text-orange-600">uncomplete</span>
                        </template>
                    </div>

                    <div class="px-4 md:px-5">
                        <div class="flex items-center justify-between text-xs md:text-sm text-slate-600">
                            <span>Percentage</span>
                            <span class="font-semibold text-slate-900">{{ percentageclosing }}%</span>
                        </div>
                        <div class="mt-1.5 h-2 rounded-full bg-slate-100">
                            <div class="h-2 rounded-full bg-gradient-to-r from-sky-400 to-blue-600 transition-all duration-300" :style="{width: `${percentageclosing}%`}" />
                        </div>
                        <div class="mt-1 flex justify-between text-xs text-slate-400">
                            <span>{{ closinganswered }} of {{ closingtotal }} questions</span>
                        </div>
                    </div>
                    <template v-if="props?.closing">
                        <div class="max-h-64 overflow-y-auto scroll-area p-2 md:p-3">
                            <div class="mt-4">
                                <p class="mt-2 flex items-center gap-1.5 text-xs md:text-sm font-medium text-slate-900">
                                    <Check class="size-4 text-slate-400" />Normal
                                </p>
                                <div class="flex items-center justify-between flex-wrap gap-2">
                                    <p class="text-xs text-slate-500 ml-5.5">answered</p>
                                    <p class="text-xs text-slate-500 ml-5.5">{{ percentageclosingnormal }}%</p>
                                </div>
                                <div class="w-full">
                                    <div class="h-1 rounded-full bg-emerald-500" :style="{width: `${percentageclosingnormal}%`}" />
                                </div>
                            </div>

                            <div class="mt-4">
                                <p class="mt-2 flex items-center gap-1.5 text-xs md:text-sm font-medium text-slate-900">
                                    <X class="size-4 text-slate-400" />Abnormal
                                </p>
                                <div class="flex items-center justify-between flex-wrap gap-2">
                                    <p class="text-xs text-slate-500 ml-5.5">answered</p>
                                    <p class="text-xs text-slate-500 ml-5.5">{{ percentageclosingcase }}%</p>
                                </div>
                                <div class="w-full">
                                    <div class="h-1 rounded-full bg-red-600" :style="{width: `${percentageclosingcase}%`}" />
                                </div>
                            </div>
                        </div>
                    </template>
                    <template v-else>
                        <p class="text-center text-slate-500 font-second my-2 text-xs">No closing gear check exists yet</p>
                    </template>

                    <div class="mt-4 flex items-center justify-end border-t border-slate-100 pt-3 text-xs md:text-sm p-4 md:p-5">
                        <Menu :href="route('daily.closing.gear.check')" class="flex items-center gap-1 font-medium text-teal-600 hover:underline">Preview all <ArrowRight class="size-3.5" /></Menu>
                    </div>
                </div>

                <div v-if="user.api.includes('specific.security.visitor.store')" class="rounded-2xl border border-slate-200">
                    <div class="flex items-start justify-between p-4 md:p-5">
                        <div>
                            <h2 class="text-sm md:text-base font-semibold text-slate-900">Report Visitor</h2>
                            <p v-if="latestvisitor" class="text-xs md:text-sm text-slate-500">latest visitor at <span class="text-slate-700">{{ latestvisitor?.time }}</span></p>
                        </div>
                        <div class="p-2 rounded-sm bg-rose-100">
                            <User size="15" class="text-rose-400" />
                        </div>
                    </div>
                    <template v-if="visitors?.length > 0">
                        <TransitionGroup name="stagger" appear tag="div" class="max-h-80 overflow-y-auto scroll-area px-2 md:px-3">
                            <div v-for="(visit, index) in visitors" :key="index" :style="{ transitionDelay: `${index * 0.12}s` }" class="mt-4">
                                <div class="flex items-center justify-between">
                                    <p class="text-xs md:text-sm font-medium text-slate-900">{{ visit?.name }}</p>
                                </div>
                                <p class="text-xs text-slate-500">{{ visit?.information }}</p>
                                <div class="flex justify-between text-xs text-slate-400">In: {{ visit?.time }} WITA</div>
                            </div>
                        </TransitionGroup>
                    </template>
                    <template v-else>
                        <p class="text-center text-slate-500 font-second my-2 text-xs">No visitor exists yet</p>
                    </template>

                    <div class="flex items-center justify-between border-t border-slate-100 text-xs p-4 md:p-5">
                        <span class="text-slate-500">{{ visitors?.length }} visitors recorded</span>
                        <Menu :href="route('security.visitor')" class="flex items-center gap-1 font-medium text-teal-600 hover:underline">Preview all <ArrowRight class="size-3.5" /></Menu>
                    </div>
                </div>

                <div v-if="user.api.includes('specific.security.delivery.store')" class="rounded-2xl border border-slate-200 p-4 md:p-5">
                    <div class="flex items-start justify-between">
                        <div>
                            <h2 class="text-sm md:text-base font-semibold text-slate-900">Delivery report</h2>
                            <p class="text-xs md:text-sm text-slate-500">Screening logistik & gate pass</p>
                        </div>
                        <div class="p-2 rounded-sm bg-amber-100">
                            <Truck size="15" class="text-amber-400" />
                        </div>
                    </div>

                    <div class="mt-4 grid grid-cols-2 gap-3">
                        <div class="rounded-xl bg-slate-50 p-3 text-center">
                            <p class="text-lg md:text-xl font-semibold text-slate-900">{{ received }}</p>
                            <p class="text-xs text-slate-500">Received</p>
                        </div>
                        <div class="rounded-xl bg-amber-50 p-3 text-center">
                            <p class="text-lg md:text-xl font-semibold text-amber-600">{{ unreceived }}</p>
                            <p class="text-xs text-amber-600">Waiting</p>
                        </div>
                    </div>
                    <template v-if="deliveries?.length > 0">
                        <TransitionGroup name="stagger" appear tag="div" class="max-h-40 overflow-y-auto scroll-area px-2 md:px-3">
                            <div v-for="(delivery, index) in deliveries" :key="index" :style="{ transitionDelay: `${index * 0.12}s` }" class="mt-3 space-y-3">
                                <div>
                                    <div class="flex items-center justify-between">
                                        <p class="text-xs md:text-sm font-medium text-slate-900">{{ delivery.receiver }}</p>
                                        <template v-if="delivery?.status">
                                            <span class="rounded-full bg-emerald-50 px-2 py-0.5 text-xs font-medium text-emerald-600">Received</span>
                                        </template>
                                        <template v-else>
                                            <span class="rounded-full bg-orange-50 px-2 py-0.5 text-xs font-medium text-orange-600">Waiting</span>
                                        </template>
                                    </div>
                                    <p class="text-xs text-slate-500">{{ delivery?.information }}</p>
                                    <div class="flex justify-between text-xs text-slate-400"><span>{{ delivery?.type }}</span><span>Oleh: {{ delivery?.sender }}</span></div>
                                </div>
                            </div>
                        </TransitionGroup>
                    </template>
                    <template v-else>
                        <p class="text-center text-slate-500 font-second my-2 text-xs">No deliveries exists yet</p>
                    </template>

                    <div class="mt-4 flex items-center justify-between border-t border-slate-100 pt-3 text-xs md:text-sm">
                        <span class="text-slate-500">{{ deliveries?.length }} Delivery recorded</span>
                        <Menu :href="route('security.delivery')" class="flex items-center gap-1 font-medium text-teal-600 hover:underline">Preview all <ArrowRight class="size-3.5" /></Menu>
                    </div>
                </div>

                <div v-if="user.api.includes('specific.booking.store')" class="rounded-2xl border border-slate-200 p-4 md:p-5">
                    <div class="flex items-start justify-between">
                        <div>
                            <h2 class="text-sm md:text-base font-semibold text-slate-900">Booking</h2>
                            <p class="text-xs md:text-sm text-slate-500">Shorcut bookings</p>
                        </div>
                        <div class="p-2 rounded-sm bg-amber-100">
                            <ConciergeBell size="15" class="text-amber-400" />
                        </div>
                    </div>
                    <template v-if="bookings?.length > 0">
                        <TransitionGroup name="stagger" appear tag="div" class="max-h-80 overflow-y-auto scroll-area px-1">
                            <div v-for="(booking, index) in bookings" :key="index" :style="{ transitionDelay: `${index * 0.12}s` }" class="mt-4 space-y-0.5 bg-white p-2 md:p-3 rounded-lg shadow-sm">
                                <div class="flex items-center justify-between">
                                    <p class="text-xs md:text-sm font-medium text-slate-900"><span class="text-slate-500">{{ index + 1 }}. </span>{{ booking?.name }}</p>
                                    <span class="rounded-full bg-emerald-50 px-2 py-0.5 text-xs font-medium text-emerald-600">{{ booking?.total }} person</span>
                                </div>
                                <p class="text-xs text-slate-500">{{ booking?.methode }}</p>
                                <div class="text-sm text-slate-400 flex items-end justify-start gap-x-2"><DollarSign class="size-4" /><span>{{ booking.payment }}</span></div>
                            </div>
                        </TransitionGroup>
                    </template>
                    <template v-else>
                        <p class="text-center text-slate-500 font-second my-2 text-xs">No booking exists yet</p>
                    </template>

                    <div class="mt-4 flex items-center justify-between border-t border-slate-100 pt-3 text-xs md:text-sm">
                        <span class="text-slate-500">{{ bookings?.length }} Bookings</span>
                        <Menu :href="route('specific.bookings')" class="flex items-center gap-1 font-medium text-teal-600 hover:underline">Preview all <ArrowRight class="size-3.5" /></Menu>
                    </div>
                </div>

                <div v-if="user.api.includes('specific.order.store')" class="rounded-2xl border border-slate-200 p-4 md:p-5">
                    <div class="flex items-start justify-between">
                        <div>
                            <h2 class="text-sm md:text-base font-semibold text-slate-900">Purchase Order</h2>
                            <p class="text-xs md:text-sm text-slate-500">Purchase order today</p>
                        </div>
                        <div class="p-2 rounded-sm bg-sky-100">
                            <ShoppingCart size="15" class="text-sky-400" />
                        </div>
                    </div>
                    <template v-if="purchases?.length > 0">
                        <TransitionGroup name="stagger" appear tag="div" class="max-h-40 overflow-y-auto scroll-area px-2 md:px-3">
                            <div v-for="(order, index) in purchases" :key="index" :style="{ transitionDelay: `${index * 0.12}s` }" class="mt-3 space-y-3">
                                <div>
                                    <div class="flex items-center justify-between">
                                        <p class="text-xs md:text-sm font-medium text-slate-900">{{ order?.item }}</p>
                                        <template v-if="order?.status == 'Normal'">
                                            <span class="rounded-full bg-emerald-50 px-2 py-0.5 text-xs font-medium text-emerald-600">{{ order?.status }}</span>
                                        </template>
                                        <template v-if="order?.status == 'Urgent'">
                                            <span class="rounded-full bg-orange-50 px-2 py-0.5 text-xs font-medium text-orange-600">{{ order?.status }}</span>
                                        </template>
                                        <template v-if="order?.status == 'Incidental'">
                                            <span class="rounded-full bg-red-50 px-2 py-0.5 text-xs font-medium text-red-600">{{ order?.status }}</span>
                                        </template>
                                    </div>
                                    <p class="text-xs text-slate-500">{{ order?.category }}</p>
                                </div>
                            </div>
                        </TransitionGroup>
                    </template>
                    <template v-else>
                        <p class="text-center text-slate-500 font-second my-2 text-xs">No purchase orders exists yet</p>
                    </template>

                    <div class="mt-4 flex items-center justify-between border-t border-slate-100 pt-3 text-xs md:text-sm">
                        <span class="text-slate-500">{{ purchases?.length }} Purchase orders</span>
                        <Menu :href="route('specific.purchase.order')" class="flex items-center gap-1 font-medium text-teal-600 hover:underline">Preview all <ArrowRight class="size-3.5" /></Menu>
                    </div>
                </div>

                <div v-if="user.api.includes('specific.work.order.store')" class="rounded-2xl border border-slate-200 p-4 md:p-5">
                    <div class="flex items-start justify-between">
                        <div>
                            <h2 class="text-sm md:text-base font-semibold text-slate-900">Work Order</h2>
                            <p class="text-xs md:text-sm text-slate-500">Work order today</p>
                        </div>
                        <div class="p-2 rounded-sm bg-sky-100">
                            <SquareChartGantt size="15" class="text-sky-400" />
                        </div>
                    </div>
                    <template v-if="workorders?.length > 0">
                        <TransitionGroup name="stagger" appear tag="div" class="max-h-40 overflow-y-auto scroll-area px-2 md:px-3">
                            <div v-for="(item, index) in workorders" :key="index" :style="{ transitionDelay: `${index * 0.12}s` }" class="mt-3 space-y-3">
                                <div>
                                    <div class="flex items-center justify-between">
                                        <p class="text-xs md:text-sm font-medium text-slate-900">{{ item?.name }}</p>
                                        <template v-if="item?.status == 'Penambahan'">
                                            <span class="rounded-full bg-emerald-50 px-2 py-0.5 text-xs font-medium text-emerald-600">{{ item?.status }}</span>
                                        </template>
                                        <template v-else-if="item?.status == 'Ganti'">
                                            <span class="rounded-full bg-amber-50 px-2 py-0.5 text-xs font-medium text-amber-600">{{ item?.status }}</span>
                                        </template>
                                        <template v-else-if="item?.status == 'Maintenance'">
                                            <span class="rounded-full bg-blue-50 px-2 py-0.5 text-xs font-medium text-blue-600">{{ item?.status }}</span>
                                        </template>
                                    </div>
                                    <p class="text-xs text-slate-500">{{ item?.qty }}</p>
                                </div>
                            </div>
                        </TransitionGroup>
                    </template>
                    <template v-else>
                        <p class="text-center text-slate-500 font-second my-2 text-xs">No work orders exists yet</p>
                    </template>
                    <div class="mt-4 flex items-center justify-between border-t border-slate-100 pt-3 text-xs md:text-sm">
                        <span class="text-slate-500">{{ workorders?.length }} Purchase orders</span>
                        <Menu :href="route('specific.purchase.order')" class="flex items-center gap-1 font-medium text-teal-600 hover:underline">Preview all <ArrowRight class="size-3.5" /></Menu>
                    </div>
                </div>

                <div v-if="user?.api?.includes('specific.pool.report.store')" class="rounded-2xl border border-slate-200">
                    <div class="flex items-start justify-between p-4 md:p-5 gap-3">
                        <div class="w-full">
                            <h2 class="text-sm md:text-base font-semibold text-slate-900">Pool report</h2>
                            <div class="w-full rounded-full bg-slate-100 overflow-hidden mt-1">
                                <div class="h-1 rounded-full bg-sky-400 w-full transition-all duration-300" :style="{width: `${percentagepoolreport}%`}" />
                            </div>
                            <div class="flex items-center justify-between mt-2">
                                <p class="text-xs text-slate-500">{{ poolreports?.length }}/{{ props?.pools?.length }} pools</p>
                                <p class="text-xs text-slate-500">{{ percentagepoolreport }}%</p>
                            </div>
                        </div>
                        <div class="p-2 rounded-sm bg-sky-100">
                            <WavesLadder size="15" class="text-sky-500" />
                        </div>
                    </div>
                    <template v-if="poolreports?.length > 0">
                        <TransitionGroup name="stagger" appear tag="div" class="max-h-80 overflow-y-auto scroll-area px-2 md:px-3">
                            <div v-for="(pool, index) in poolreports" :key="index" :style="{ transitionDelay: `${index * 0.12}s` }" class="mt-4 space-y-1.5 flex justify-between gap-2">
                                <p class="text-xs md:text-sm text-slate-600"><span class="text-slate-400">{{ index + 1 }}.</span> {{ pool?.pool }}</p>
                                <p class="text-xs text-slate-400 flex items-center justify-start gap-1"><Clock size="14" />{{ pool?.time }}</p>
                            </div>
                        </TransitionGroup>
                    </template>
                    <template v-else>
                        <p class="text-center text-slate-500 font-second my-2 text-xs">No pool report exists yet</p>
                    </template>

                    <div class="flex items-center justify-between border-t border-slate-100 text-xs p-4 md:p-5">
                        <span class="text-slate-500">{{ poolreports?.length }} pool report recorded</span>
                        <Menu :href="route('specific.pool.report')" class="flex items-center gap-1 font-medium text-teal-600 hover:underline">Preview all <ArrowRight class="size-3.5" /></Menu>
                    </div>
                </div>

                <div v-if="user?.api?.includes('specific.pool.plan.store')" class="rounded-2xl border border-slate-200">
                    <div class="flex items-start justify-between p-4 md:p-5 gap-3">
                        <div class="w-full">
                            <h2 class="text-sm md:text-base font-semibold text-slate-900">Pool Plan</h2>
                        </div>
                        <div class="p-2 rounded-sm bg-sky-100">
                            <FolderKanban size="15" class="text-sky-500" />
                        </div>
                    </div>
                    <template v-if="poolplans?.length > 0">
                        <TransitionGroup name="stagger" appear tag="div" class="max-h-80 overflow-y-auto scroll-area px-2 md:px-3">
                            <div v-for="(pool, index) in poolplans" :key="index" :style="{ transitionDelay: `${index * 0.12}s` }" class="mt-4 space-y-1.5 flex justify-between gap-2">
                                <p class="text-xs md:text-sm text-slate-600"><span class="text-slate-400">{{ index + 1 }}.</span> {{ pool?.pool }}</p>
                                <p class="text-xs text-slate-400 flex items-center justify-start gap-1"><Clock size="14" />{{ pool?.time }}</p>
                            </div>
                        </TransitionGroup>
                    </template>
                    <template v-else>
                        <p class="text-center text-slate-500 font-second my-2 text-xs">No pool plan exists yet</p>
                    </template>

                    <div class="flex items-center justify-between border-t border-slate-100 text-xs p-4 md:p-5">
                        <span class="text-slate-500">{{ poolplans?.length }} pool plans recorded</span>
                        <Menu :href="route('specific.pool.plan')" class="flex items-center gap-1 font-medium text-teal-600 hover:underline">Preview all <ArrowRight class="size-3.5" /></Menu>
                    </div>
                </div>
            </div>
        </div>

        <section v-if="user?.api?.includes('specific.booking.index')" class="my-5">
            <BookingToday :basic="props?.basic" :officers="props?.officers" :newbooking="newbookingtoday" />
        </section>

        <section v-if="user?.api?.includes('specific.booking.assigned.index')" class="my-5">
            <GetAssign :basic="props?.basic" :products="props?.products" />
        </section>

        <section v-if="user?.api?.includes('specific.booking.order.task.mm.index')" class="my-5">
            <GetAssignMM :basic="props?.basic" :products="props?.products" />
        </section>

        <section v-if="user.web.includes('specific.diet')" class="my-5">
            <Table :basic="props?.basic" :dietplans="newdietplan" :today="true" :mamals="props?.mamals" />
        </section>

        <section v-if="user.web.includes('specific.mammal.report')">
            <ReportMamalToday @open="handleopenmamalreportvet"  />
        </section>

        <section v-if="user.api.includes('specific.purchase.order.approved.index')" class="my-5">
            <TablePurchaseOrder :basic="props?.basic" />
        </section>

        <section v-if="user.api.includes('specific.work.order.assign.maintenance.index')" class="my-5">
            <TableMaintenance :basic="props?.basic" />
        </section>

        <Create v-if="modalvisitor" @close="modalvisitor = false" :basic="basic?.id" :suppliers="props?.suppliers" :bookings="bookingtoday" @success="handlesuccesscreatevisitor" />
        <Alert v-if="modalalert" :tipe="tipe" @close="handleclosealert" />
        <CreateDelevery v-if="modaldelivery" @close="modaldelivery = false" :basic="props?.basic" @success="handlesuccesscreatedelivery" />
        <BookingCreate v-if="modalbooking" @close="modalbooking = false" @success="handlesuccesscreatebooking" :programcategories="props?.programcategories" :bookingmethodes="props?.bookingmethodes" :basic="props?.basic" />
        <OrderCreate v-if="modalorder" @close="modalorder = false" :basic="props?.basic" :items="props?.items" @success="handlesuccesscreatepurchaseorder" />
        <PoolCreate v-if="modalpool" @close="modalpool = false" :basic="props?.basic" :pools="props?.pools" @success="handlesuccesscreatepool" />
        <PoolPlanCreate v-if="modalplan" @close="modalplan = false" :basic="props?.basic" :pools="props?.pools" :poolplans="poolplans" @success="handlesuccesscreatepoolplan" />
        <MamalReportCreate v-if="modalmamal" @close="modalmamal = false" :basic="props?.basic" :mamals="props?.mamals" @success="handlesuccesscreatemamalreport" />
        <MamalReportVet v-if="modalmamalvet" @close="handleclosemamalreportvet" :basic="props?.basic" :report="record" :programs="props?.programs" @success="handlesuccesscreatemamalvet" />
        <MamalDietCreate v-if="modaldiet" @close="modaldiet = false" :mamals="props?.mamals" :basic="props?.basic" @success="handlesuccesscreatedietplan" />
        <WorkOrderCreate v-if="modalworkorder" @close="modalworkorder = false" :basic="props?.basic" :items="props?.items" @success="handlesuccesscreateworkorder" />

        <FullScreenLoading v-if="loading">
            <LoadingPrimary />
        </FullScreenLoading>

    </AuthenticatedLayout>
</template>

<style scoped>
.stagger-enter-active {
    transition: opacity 0.4s ease, transform 0.4s ease, max-height 0.4s ease;
    overflow: hidden;
}
.stagger-enter-from {
    opacity: 0;
    transform: translateY(-0.5rem);
    max-height: 0;
}
.stagger-enter-to {
    max-height: 8rem;
}
.scroll-area {
    scrollbar-width: thin;
    scrollbar-color: #cbd5e1 transparent;
}
.scroll-area::-webkit-scrollbar {
    width: 0.25rem;
}
.scroll-area::-webkit-scrollbar-track {
    background: transparent;
}
.scroll-area::-webkit-scrollbar-thumb {
    background: #cbd5e1;
    border-radius: 9999rem;
}
.scroll-area::-webkit-scrollbar-button {
    display: none;
}
</style>