<?php

namespace Database\Seeders;

use App\Models\Area;
use App\Models\BloodCheck;
use App\Models\bookingMethode;
use App\Models\Contract;
use App\Models\Division;
use App\Models\DivisionPosition;
use App\Models\Level;
use App\Models\Mamals;
use App\Models\Methode;
use App\Models\Pool;
use App\Models\Position;
use App\Models\Priority;
use App\Models\Product;
use App\Models\Program;
use App\Models\Question;
use App\Models\Reason;
use App\Models\Report;
use App\Models\Supplier;
use App\Models\Templete;
use App\Models\Unit;
use App\Models\User;
use App\Models\WorkTime;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        //Blood Check
        BloodCheck::create([
            'name' => 'Quarterly',
            'slug' => 'quarterly'
        ]);
        BloodCheck::create([
            'name' => 'Incidentil',
            'slug' => 'incidentil'
        ]);

        //supplier
        Supplier::create([
            'name' => 'KITCHEN - UD NUSA',
            'slug' => 'kitchen-ud-nusa'
        ]);
        Supplier::create([
            'name' => 'KITCHEN - MEIDI ARTA',
            'slug' => 'kitchen-meidi-arta'
        ]);
        Supplier::create([
            'name' => 'KITCHEN - UD KHRISNA JAYA',
            'slug' => 'kitchen-ud-khrisna-jaya'
        ]);
        Supplier::create([
            'name' => 'KITCHEN - BALI GOLDEN MEAT',
            'slug' => 'kitchen-bali-golden-meat'
        ]);
        Supplier::create([
            'name' => 'KITCHEN - PAKKA/FUSION NIAGA/BOGA PRIMA',
            'slug' => 'kitchen-pakka-fusion-niaga-boga-prima'
        ]);
        Supplier::create([
            'name' => 'KITCHEN - SEGARA SEAFOOD',
            'slug' => 'kitchen-segara-seafood'
        ]);
        Supplier::create([
            'name' => 'KITCHEN - BALI ES CUBE',
            'slug' => 'kitchen-bali-es-cube'
        ]);
        Supplier::create([
            'name' => 'KITCHEN - AQUA TALESALES',
            'slug' => 'kitchen-aqua-talesales'
        ]);
        Supplier::create([
            'name' => 'KITCHEN - QUADRO',
            'slug' => 'kitchen-quadro'
        ]);
        Supplier::create([
            'name' => 'KITCHEN - LIM SIANG HUAT',
            'slug' => 'kitchen-lim-siang-huat'
        ]);
        Supplier::create([
            'name' => 'KITCHEN - ATLAKU KELAPA',
            'slug' => 'kitchen-atlaku-kelapa'
        ]);
        Supplier::create([
            'name' => 'TIRTA JATI',
            'slug' => 'tirta-jati'
        ]);
        Supplier::create([
            'name' => 'TIRTA JAYA POOL',
            'slug' => 'tirta-jaya-pool'
        ]);
        Supplier::create([
            'name' => 'SINAR JAYA POOL',
            'slug' => 'sinar-jaya-pool'
        ]);
        Supplier::create([
            'name' => 'NOVITA JAYA',
            'slug' => 'novita-jaya'
        ]);
        Supplier::create([
            'name' => 'RF PUTRA',
            'slug' => 'rf-putra'
        ]);
        Supplier::create([
            'name' => 'PT. SARI SEGARA',
            'slug' => 'pt-sari-segara'
        ]);
        Supplier::create([
            'name' => 'TIRTA SAKTI MANDIRI',
            'slug' => 'tirta-sakti-mandiri'
        ]);
        Supplier::create([
            'name' => 'BALI SOFT',
            'slug' => 'bali-soft'
        ]);
        Supplier::create([
            'name' => 'WANARA LAUNDRY',
            'slug' => 'wanara-laundry'
        ]);
        Supplier::create([
            'name' => 'NINA MONIKA',
            'slug' => 'nina-monika'
        ]);
        Supplier::create([
            'name' => 'BALI UNITED',
            'slug' => 'bali-united'
        ]);
        Supplier::create([
            'name' => 'TMBM SWIMWEAR',
            'slug' => 'tmbm-swimwear'
        ]);
        Supplier::create([
            'name' => 'LEONI',
            'slug' => 'leoni'
        ]);
        Supplier::create([
            'name' => 'PAK BALIK',
            'slug' => 'pak-balik'
        ]);
        Supplier::create([
            'name' => 'YULA RATTAN',
            'slug' => 'yula-rattan'
        ]);
        Supplier::create([
            'name' => 'MADE JEBOS',
            'slug' => 'made-jebos'
        ]);
        Supplier::create([
            'name' => 'BALINESE ART SHOP',
            'slug' => 'balinese-art-shop'
        ]);
        Supplier::create([
            'name' => 'PT. CONSERVANA',
            'slug' => 'pt-conservana'
        ]);
        Supplier::create([
            'name' => 'AMETHYST SKY',
            'slug' => 'amethyst-sky'
        ]);
        Supplier::create([
            'name' => 'CRAFTDEWATA',
            'slug' => 'craftdewata'
        ]);
        Supplier::create([
            'name' => 'SUNAKA JEWELRY',
            'slug' => 'sunaka-jewelry'
        ]);
        Supplier::create([
            'name' => 'NYOMAN SOUVENIR BALI',
            'slug' => 'nyoman-souvenir-bali'
        ]);
        Supplier::create([
            'name' => 'UD. BALIKUN',
            'slug' => 'ud-balikun'
        ]);
        Supplier::create([
            'name' => 'KLUK',
            'slug' => 'kluk'
        ]);
        Supplier::create([
            'name' => 'PT. SABOO',
            'slug' => 'pt-saboo'
        ]);
        Supplier::create([
            'name' => 'SIANA GARMENT',
            'slug' => 'siana-garment'
        ]);

        //Methode Booking
        bookingMethode::create([
            'name' => 'WhatsApp',
            'slug' => 'whatsapp'
        ]);
        bookingMethode::create([
            'name' => 'Traveloka',
            'slug' => 'traveloka'
        ]);

        //Methode
        $get = Methode::create([
            'methode' => 'GET',
            'slug' => 'get'
        ]);
        $post = Methode::create([
            'methode' => 'POST',
            'slug' => 'post'
        ]);
        $patch = Methode::create([
            'methode' => 'PATCH',
            'slug' => 'patch'
        ]);
        $delete = Methode::create([
            'methode' => 'DELETE',
            'slug' => 'delete'
        ]);

        //Programs
        $discovery = Program::create([
            'name' => 'Discovery',
            'slug' => 'discovery',
            'max' => 10,
        ]);
        $discoveryplus = Program::create([
            'name' => 'Discovery+',
            'slug' => 'discovery+',
            'max' => 10,
        ]);
        $explorer = Program::create([
            'name' => 'Explorer',
            'slug' => 'explorer',
            'max' => 10,
        ]);
        $encounter = Program::create([
            'name' => 'Encounter',
            'slug' => 'encounter',
            'max' => 8,
        ]);
        //program available
        $adultdiscovery = $discovery->category()->create([
            'category' => 'Adult',
            'price' => 1499000
        ]);
        $childdiscovery = $discovery->category()->create([
            'category' => 'Child',
            'price' => 1350000
        ]);
        $adultexplorer = $explorer->category()->create([
            'category' => 'Adult',
            'price' => 350000
        ]);
        $childexplorer = $explorer->category()->create([
            'category' => 'Child',
            'price' => 350000
        ]);
        $adultencounter = $encounter->category()->create([
            'category' => 'Adult',
            'price' => 650000
        ]);
        $childencounter = $encounter->category()->create([
            'category' => 'Child',
            'price' => 580000
        ]);
        $adultdiscoveryplus = $discoveryplus->category()->create([
            'category' => 'Adult',
            'price' => 8580000
        ]);
        $childdiscoveryplus = $discoveryplus->category()->create([
            'category' => 'Child',
            //FIX: harga sebelumnya 85800000 (nol kelebihan), sekarang sama dengan Adult Discovery+
            'price' => 8580000
        ]);

        //kontrak kerja
        $probation = Contract::create([
            'name' => 'Probation',
            'slug' => 'probation',
            'duration' => 3
        ]);
        $pkwt = Contract::create([
            'name' => 'PKWT',
            'slug' => 'pkwt',
            'duration' => 12
        ]);

        //Pool
        Pool::create([
            'name' => 'Main Pool',
            'slug' => 'main-pool'
        ]);
        Pool::create([
            'name' => 'Quarantine Pool',
            'slug' => 'quarantine-pool'
        ]);
        Pool::create([
            'name' => 'Balancing',
            'slug' => 'balancing'
        ]);
        Pool::create([
            'name' => 'Ground Tank',
            'slug' => 'ground-tank'
        ]);

        //Mamals
        Mamals::create([
            'name' => 'Simba',
            'slug' => 'simba'
        ]);
        Mamals::create([
            'name' => 'Emon',
            'slug' => 'emon'
        ]);
        Mamals::create([
            'name' => 'Arafiq',
            'slug' => 'arafiq'
        ]);
        Mamals::create([
            'name' => 'Marco',
            'slug' => 'marco'
        ]);
        Mamals::create([
            'name' => 'Rico',
            'slug' => 'rico'
        ]);
        Mamals::create([
            'name' => 'Rama',
            'slug' => 'rama'
        ]);
        Mamals::create([
            'name' => 'Bima',
            'slug' => 'bima'
        ]);
        Mamals::create([
            'name' => 'Jesica',
            'slug' => 'jesica'
        ]);

        //Available page / web.php
        $dashboard = $get->web()->create([
            'name' => 'Dashboard page',
            'slug' => 'dashboard-page',
            'route' => 'dashboard',
            'scope' => 'General',
            'description' => 'Halaman utama aplikasi yang menampilkan ringkasan informasi penting dan akses cepat ke fitur utama. Halaman ini dirancang untuk memberikan pengguna gambaran umum tentang status sistem, notifikasi terbaru, dan akses ke modul-modul penting lainnya.'
        ]);
        $user = $get->web()->create([
            'name' => 'Users page',
            'slug' => 'users-page',
            'route' => 'super.admin.user',
            'scope' => 'Super Admin',
        ]);
        $area = $get->web()->create([
            'name' => 'Area page',
            'slug' => 'area-page',
            'route' => 'super.admin.area',
            'scope' => 'Super Admin',
        ]);
        $userDetail = $get->web()->create([
            'name' => 'User Detail page',
            'slug' => 'user-detail-page',
            'route' => 'user.detail',
            'scope' => 'General',
            'description' => 'Halaman detail pengguna yang menampilkan informasi lengkap tentang pengguna tertentu.'
        ]);
        $userConteact = $get->web()->create([
            'name' => 'User Contract page',
            'slug' => 'user-contract-page',
            'route' => 'user.contract',
            'scope' => 'General',
            'description' => 'Halaman Contract pengguna menampilkan seluruh informasi kontrak kerja pengguna berdasarkan ID tertentu.'
        ]);
        $userHistory = $get->web()->create([
            'name' => 'User History Page',
            'slug' => 'user-history-page',
            'route' => 'user.history',
            'scope' => 'General',
            'description' => 'Halaman riwayat pengguna yang menampilkan aktivitas dan perubahan yang dilakukan oleh pengguna.'
        ]);
        $divisipage = $get->web()->create([
            'name' => 'Divisions page',
            'slug' => 'divisions-page',
            'route' => 'super.admin.division',
            'scope' => 'Super Admin',
            'description' => 'Halaman divisi yang menampilkan daftar divisi dan informasi terkait.'
        ]);
        $divisiposisipage = $get->web()->create([
            'name' => 'Division position page',
            'slug' => 'division-position-page',
            'route' => 'super.admin.division.position',
            'scope' => 'Super Admin',
            'description' => 'Halaman posisi / jabatan divisi yang menampilkan daftar jabatan / posisi yang tersedia oleh sistem berdasarkan divisi terkait.'
        ]);
        $divisiposisiaccesspage = $get->web()->create([
            'name' => 'Division position access management page',
            'slug' => 'division-position-access-management-page',
            'route' => 'super.admin.divisionposition.page',
            'scope' => 'Super Admin',
            'description' => 'Halaman manajemen akses halaman berdasarkan posisi / jabatan di divisi tertentu.'
        ]);
        $divisiposisiaccessapi = $get->web()->create([
            'name' => 'Division position access API management page',
            'slug' => 'division-position-access-api-management-page',
            'route' => 'super.admin.divisionposition.api',
            'scope' => 'Super Admin',
            'description' => 'Halaman manajemen akses data API berdasarkan posisi / jabatan di divisi tertentu.'
        ]);
        $assign = $get->web()->create([
            'name' => 'Assign Supervisor page',
            'slug' => 'assign-supervisor-page',
            'route' => 'super.admin.attachment',
            'scope' => 'Super Admin',
            'description' => 'Halaman penugasan supervisor yang memungkinkan pengelolaan penugasan supervisor kepada pengguna.'
        ]);
        $worktype = $get->web()->create([
            'name' => 'Work Type page',
            'slug' => 'work-type-page',
            'route' => 'super.admin.work',
            'scope' => 'Super Admin',
            'description' => 'Halaman tipe pekerjaan yang menampilkan daftar tipe pekerjaan dan informasi terkait.'
        ]);
        $web = $get->web()->create([
            'name' => 'WEB page',
            'slug' => 'web-page',
            'route' => 'super.admin.permision.web',
            'scope' => 'Super Admin',
            'description' => 'Halaman web yang menampilkan daftar halaman web dan informasi terkait.'
        ]);
        $api = $get->web()->create([
            'name' => 'API page',
            'slug' => 'api-page',
            'route' => 'super.admin.permission.api',
            'scope' => 'Super Admin',
            'description' => 'Halaman API yang menampilkan daftar endpoint API dan informasi terkait.'
        ]);
        $schedule = $get->web()->create([
            'name' => 'Schedule page',
            'slug' => 'schedule-page',
            'route' => 'schedule',
            'scope' => 'General',
            'description' => 'Halaman jadwal yang menampilkan daftar jadwal dan informasi terkait.'
        ]);
        $scheduledaily = $get->web()->create([
            'name' => 'Schedule Daily page',
            'slug' => 'schedule-daily-page',
            'route' => 'head.schedule.daily.create',
            'scope' => 'Specific',
            'description' => 'Halaman Schedule Daily untuk membuat jadwal harian dalam 1 bulan. Hanya Head of Division yang dizinkan oleh sistem.'
        ]);
        $scheduledailyedit = $get->web()->create([
            'name' => 'Schedule Daily Edit page',
            'slug' => 'schedule-daily-edit-page',
            'route' => 'head.schedule.daily.edit',
            'scope' => 'Specific',
            'description' => 'Halaman Schedule Daily Edit untuk mengedit jadwal harian dalam 1 bulan. Hanya Head of Division yang dizinkan oleh sistem.'
        ]);
        $reschedule = $get->web()->create([
            'name' => 'Reschedule page',
            'slug' => 'reschedule-page',
            'route' => 'reschedules',
            'scope' => 'General',
            'description' => 'Halaman reschedule yang menampilkan seluruh reschedule yang pernah dibuat. bagi supervisor, halaman ini untuk checklist. Bagi head of division, halaman ini meampilkan approval.'
        ]);
        $rescheduleCreate = $get->web()->create([
            'name' => 'Reschedule Create page',
            'slug' => 'reschedule-create-page',
            'route' => 'reschedule.create',
            'scope' => 'Specific',
            'description' => 'Halaman reschedule yang menampilkan form untuk submission reschedule.'
        ]);
        $visitorDaily = $get->web()->create([
            'name' => 'Visitor page',
            'slug' => 'visitor-page',
            'route' => 'security.visitor',
            'scope' => 'Specific',
            'description' => 'Halaman visitor page untuk menampilkan seluruh report visitor yang telah dibuat oleh user security. Akses ke halaman ini hanya Security.'
        ]);
        $profile = $get->web()->create([
            'name' => 'Profile Information page',
            'slug' => 'profile-information-page',
            'route' => 'profile.edit',
            'scope' => 'General',
            'description' => 'Halaman Profile Information menampilkan detail informasi user, memungkinkan user untuk mengubah profile, namun user selain Super Admin hanya diizinkan melihat, tidak untuk mengedit profile.'
        ]);
        $basicDaily = $get->Web()->create([
            'name' => 'Basic Information page',
            'slug' => 'basic-information-page',
            'route' => 'daily.basic',
            'scope' => 'Specific',
            'description' => 'Halaman Basic Information Page sebagai halaman utama sebelum membuat daily bagi semua user. Akses ke halaman ini untuk user level 3.'
        ]);
        $dailyTask = $get->Web()->create([
            'name' => 'Daily Task page',
            'slug' => 'daily-task-page',
            'route' => 'specific.daily',
            'scope' => 'Specific',
            'description' => 'Halaman Daily Task page sebagai halaman utama untuk menampilkan tugas harian. Akses ke halaman ini hanya untuk user level 3 dengan posisi Head.'
        ]);
        $basicDetail = $get->Web()->create([
            'name' => 'Basic Detail Information page',
            'slug' => 'basic-detail-information-page',
            'route' => 'daily.basic.detail',
            'scope' => 'Specific',
            'description' => 'Halaman Basic Information Page sebagai halaman utama sebelum membuat daily bagi semua user. Akses ke halaman ini untuk semua orang user level 3.'
        ]);
        $patrolDaily = $get->web()->create([
            'name' => 'Daily Patrol page',
            'slug' => 'daily-patrol-page',
            'route' => 'daily.patrols',
            'scope' => 'Specific',
            'description' => 'Halaman Daily Patrol menampilkan seluruh laporan hasil patroli user divisi security. Halaman ini hanya bisa diakses oleh security dan supervisor.'
        ]);
        $patrolDailyCreate = $get->web()->create([
            'name' => 'New Daily Patrol page',
            'slug' => 'new-daily-patrol-page',
            'route' => 'daily.patrol.create',
            'scope' => 'Specific',
            'description' => 'Halaman yang menampilkan form daily question patrol bagi security. Form terdiri dari beberapa area. Halaman ini hanya bisa diakses oleh security.'
        ]);
        $patrolDailyEdit = $get->web()->create([
            'name' => 'Edit Daily Patrol page',
            'slug' => 'edit-daily-patrol-page',
            'route' => 'daily.patrol.edit',
            'scope' => 'Specific',
            'description' => 'Halaman yang menampilkan form untuk mengubah daily patrol berdasarkan ID Sheet. Halaman ini hanya bisa diakses oleh security.'
        ]);
        $supplier = $get->web()->create([
            'name' => 'Supplier page',
            'slug' => 'supplier-page',
            'route' => 'super.admin.supplier',
            'scope' => 'Super Admin',
            'description' => 'Halaman Supplier khusus untuk Super Admin'
        ]);
        $questionpage = $get->web()->create([
            'name' => 'Question page',
            'slug' => 'question-page',
            'route' => 'super.admin.question',
            'scope' => 'Super Admin',
            'description' => 'Halaman Question menampilkan seluruh question yang tersedia di sistem. Question ini digunakan oleh Security saat patroli. Akses ke halaman ini hanya super admin.'
        ]);
        $incident = $get->web()->create([
            'name' => 'Incident page',
            'slug' => 'incident-page',
            'route' => 'incidents',
            'scope' => 'Specific',
            'description' => 'Halaman incident yang menampilkan seluruh incident yang pernah dibuat. Hanya user level 2 dan 3 yang memiliki akses ke halaman ini.'
        ]);
        $incidentCreate = $get->web()->create([
            'name' => 'New Incident page',
            'slug' => 'new-incident-page',
            'route' => 'incident.create',
            'scope' => 'Specific',
            'description' => 'Halaman yang menampilkan form question incident baru. Akses ke halaman ini untuk seluruh user divisi level 3, supervisor tidak memiliki akses.'
        ]);
        $incidentEdit = $get->web()->create([
            'name' => 'Edit Incident page',
            'slug' => 'edit-incident-page',
            'route' => 'incident.edit',
            'scope' => 'Specific',
            'description' => 'Halaman yang menampilkan form untuk mengubah incident berdasarkan ID Sheet. Akses ke halaman ini hanya untuk user divisi level 3, supervisor tidak memiliki akses.'
        ]);
        $bookingmethode = $get->web()->create([
            'name' => 'Booking Methode page',
            'slug' => 'booking-methode-page',
            'route' => 'super.admin.booking.methode',
            'scope' => 'Super Admin',
            'description' => 'Halaman booking methode menampilkan seluruh booking methode yang tersdia dalam sistem. Akses ke halaman ini hanya Super Admin.'
        ]);
        $booking = $get->web()->create([
            'name' => 'Booking page',
            'slug' => 'booking-page',
            'route' => 'specific.bookings',
            'scope' => 'Specific',
            'description' => 'Halaman booking yang menampilkan seluruh booking yang pernah dibuat. Hanya user level 2 dan 3 yang memiliki akses ke halaman ini.'
        ]);
        $logistics = $get->web()->create([
            'name' => 'Logistics page',
            'slug' => 'logistics-page',
            'route' => 'logistics',
            'scope' => 'Specific',
            'description' => 'Halaman Logistics menampilkan seluruh logistics yang telah dibuat oleh Security dan atau Admin Office. Akses ke halaman ini adalah user level 2 dan 3 bagi Security dan Admin Office.'
        ]);
        $delivery = $get->web()->create([
            'name' => 'Deliveries page',
            'slug' => 'deliveries-page',
            'route' => 'security.delivery',
            'scope' => 'Specific',
            'description' => 'Halaman Delivery menampilkan seluruh delivery yang telah dibuat oleh security. Akses ke halaman ini adalah user level 2 dan 3 divisi Securtiy.'
        ]);
        $sales = $get->web()->create([
            'name' => 'Sales page',
            'slug' => 'sales-page',
            'route' => 'sales',
            'scope' => 'Specific',
            'description' => 'Halaman Sales menampilkan seluruh sales yang telah dibuat oleh Cashier. Akses ke halaman ini adalah user level 2, Cashier, Host, AWF dan Photographer.'
        ]);
        $consumption = $get->web()->create([
            'name' => 'Consumptions page',
            'slug' => 'consumptions-page',
            'route' => 'specific.consumptions',
            'scope' => 'Specific',
            'description' => 'Halaman Consumption menampilkan seluruh consumption yang telah dibuat oleh Fishrom. Akses ke halaman ini adalah user level 2 dan fishroom.'
        ]);
        $healthcheck = $get->web()->create([
            'name' => 'Healtch Checks page',
            'slug' => 'health-checks-page',
            'route' => 'specific.healthchecks',
            'scope' => 'Specific',
            'description' => 'Halaman Health Check menampilkan seluruh health check yang telah dibuat oleh Veterinary. Akses ke halaman ini adalah user level 2 dan veterinary.'
        ]);
        $waterquality = $get->web()->create([
            'name' => 'Water Qualities page',
            'slug' => 'water-qualities-page',
            'route' => 'specific.waterqualities',
            'scope' => 'Specific',
            'description' => 'Halaman Health Check menampilkan seluruh health check yang telah dibuat oleh Sustainable Development. Akses ke halaman ini adalah user level 2 dan sustainable development.'
        ]);
        $poolreport = $get->web()->create([
            'name' => 'Pool Report page',
            'slug' => 'pool-report-page',
            'route' => 'specific.pool.report',
            'scope' => 'Specific',
            'description' => 'Halaman Pool Report menampilkan seluruh Pool report yang telah dibuat . Akses ke halaman ini adalah user level 2 dan Sustainable / Enrichment.'
        ]);
        $poolplan = $get->web()->create([
            'name' => 'Pool Plan page',
            'slug' => 'pool-plan-page',
            'route' => 'specific.pool.plan',
            'scope' => 'Specific',
            'description' => 'Halaman Pool Plan menampilkan seluruh Pool Plan yang telah dibuat . Akses ke halaman ini adalah user level 2 dan Sustainable / Enrichment.'
        ]);
        $program = $get->web()->create([
            'name' => 'Program page',
            'slug' => 'program-page',
            'route' => 'super.admin.program',
            'scope' => 'Super Admin',
            'description' => 'Halaman Program menampilkan seluruh program dan detail category program yang tersedia didalam sistem. Akses ke halaman ini hanya untuk Super Admin'
        ]);
        $programcategory = $get->web()->create([
            'name' => 'Program Category page',
            'slug' => 'program-category-page',
            'route' => 'super.admin.program.category',
            'scope' => 'Super Admin',
            'description' => 'Halaman Program menampilkan seluruh program category tersedia didalam sistem. Akses ke halaman ini hanya untuk Super Admin'
        ]);
        $contract = $get->web()->create([
            'name' => 'Contract page',
            'slug' => 'contract-page',
            'route' => 'super.admin.contract',
            'scope' => 'Super Admin',
            'description' => 'Halaman Contract menampilkan seluruh Contract tersedia didalam sistem. Akses ke halaman ini hanya untuk Super Admin'
        ]);
        $order = $get->Web()->create([
            'name' => 'Order page',
            'slug' => 'order-page',
            'route' => 'specific.purchase.order',
            'scope' => 'Specific',
            'description' => 'Halaman Order Page sebagai halaman utama untuk menampilkan informasi Purchase Order . Akses ke halaman ini untuk Supervisor dan Head of Division.'
        ]);
        $notification = $get->Web()->create([
            'name' => 'Notification page',
            'slug' => 'notification-page',
            'route' => 'specific.notification',
            'scope' => 'Specific',
            'description' => 'Halaman Notification page merupakan halaman untuk menejemen notifikasi. Akses ke halaman ini hanya untuk Super Admin, Supervisor, HRD dan Head of Division.'
        ]);
        $mammalsreport = $get->Web()->create([
            'name' => 'Mammals Report page',
            'slug' => 'mammals-report-page',
            'route' => 'specific.mammal.report',
            'scope' => 'Specific',
            'description' => 'Halaman Mammals Report page merupakan halaman untuk menejemen laporan mamalia. Akses ke halaman ini hanya untuk Supervisor, Veterinary dan Head of AWF.'
        ]);
        $diets = $get->Web()->create([
            'name' => 'Diet page',
            'slug' => 'diet-page',
            'route' => 'specific.diet',
            'scope' => 'Specific',
            'description' => 'Halaman Diet page merupakan halaman untuk menejemen informasi diet plan. Akses ke halaman ini hanya untuk Supervisor, Fishroom Veterinary dan Head of AWF.'
        ]);
        $pool = $get->web()->create([
            'name' => 'Pool page',
            'slug' => 'pool-page',
            'route' => 'super.admin.pool',
            'scope' => 'Super Admin',
            'description' => 'Halaman Pool menampilkan seluruh Pool yang tersedia didalam sistem. Akses ke halaman ini hanya untuk Super Admin'
        ]);
        $workorder = $get->web()->create([
            'name' => 'Work Order Page',
            'slug' => 'work-order-page',
            'route' => 'specific.work.order',
            'scope' => 'Specific',
            'description' => 'Halaman Work Order menampilkan seluruh Work Order yang tersedia didalam sistem. Akses ke halaman ini hanya untuk Super Admin, Supervisor dan Head of Division'
        ]);
        $mamal = $get->web()->create([
            'name' => 'Mamals page',
            'slug' => 'mamals-page',
            'route' => 'super.admin.mamal',
            'scope' => 'Super Admin',
            'description' => 'Halaman web yang menampilkan mamal yang tersedia pada sistem.'
        ]);
        $item = $get->web()->create([
            'name' => 'Item page',
            'slug' => 'item-page',
            'route' => 'item',
            'scope' => 'General',
            'description' => 'Halaman Item menampilkan seluruh item yang tersedia pada sistem. Untuk Super Admin dan Supervisor menampilkan seluruh Item, sedangkan user level 3 menampilkan Item berdasarkan divisi.'
        ]);
        $control = $get->Web()->create([
            'name' => 'Control page',
            'slug' => 'control-page',
            'route' => 'daily.controls',
            'scope' => 'Specific',
            'description' => 'Halaman Control merupakan halaman untuk melihat laporan control pada sistem. Akses ke halaman ini hanya untuk user level 3 yang terdapat control report dan Supervisor'
        ]);
        $controlcreate = $get->Web()->create([
            'name' => 'Control Create page',
            'slug' => 'control-create-page',
            'route' => 'control.create',
            'scope' => 'Specific',
            'description' => 'Halaman Control Create merupakan halaman untuk membuat laporan control berdasarkan ID Basic. Akses ke halaman ini hanya untuk user level 3 yang terdapat control report.'
        ]);
        $controlEdit = $get->web()->create([
            'name' => 'Control Edit page',
            'slug' => 'control-edit-page',
            'route' => 'control.edit',
            'scope' => 'Specific',
            'description' => 'Halaman Control Edit merupakan halaman untuk mengubah laporan control berdasarkan ID Sheet. Akses ke halaman ini hanya untuk user level 3 yang terdapat control report, kecuali security.'
        ]);
        $patrolDailyPreview = $get->web()->create([
            'name' => 'Patrol Preview page',
            'slug' => 'patrol-preview-page',
            'route' => 'daily.patrol.preview',
            'scope' => 'Specific',
            'description' => 'Halaman Patrol Preview menampilkan seluruh laporan hasil patroli user divisi security. Halaman ini hanya bisa diakses oleh security dan supervisor.'
        ]);
        $incidentPreview = $get->web()->create([
            'name' => 'Incident Preview page',
            'slug' => 'incident-preview-page',
            'route' => 'incident.preview',
            'scope' => 'Specific',
            'description' => 'Halaman Incident Preview menampilkan seluruh laporan hasil incident. Halaman ini hanya bisa diakses oleh user yang memiliki privilage membuat incident dan supervisor.'
        ]);
        $controlPreview = $get->Web()->create([
            'name' => 'Control Preview page',
            'slug' => 'control-preview-page',
            'route' => 'control.preview',
            'scope' => 'Specific',
            'description' => 'Halaman Control Preview merupakan halaman untuk melihat laporan detail control pada sistem. Akses ke halaman ini hanya untuk user level 3 yang terdapat control report dan Supervisor'
        ]);
        $openinggearpage = $get->web()->create([
            'name' => 'Opening Gear Check page',
            'slug' => 'opening-gear-check-page',
            'route' => 'daily.opening.gear.check',
            'scope' => 'Specific',
            'description' => 'Halaman Opening Gear Check menampilkan seluruh laporan Opening Gear Check. Akses ke halaman ini hanya untuk divisi Multimedia dan Supervisor.'
        ]);
        $openinggearcreatepage = $get->web()->create([
            'name' => 'New Opening Gear Check page',
            'slug' => 'new-opening-gear-check-page',
            'route' => 'daily.opening.gear.check.create',
            'scope' => 'Specific',
            'description' => 'Halaman yang menampilkan form Opening Gear Check baru berdasarkan ID Basic. Akses ke halaman ini hanya untuk divisi Multimedia.'
        ]);
        $openinggeareditpage = $get->web()->create([
            'name' => 'Edit Opening Gear Check page',
            'slug' => 'edit-opening-gear-check-page',
            'route' => 'daily.opening.gear.check.edit',
            'scope' => 'Specific',
            'description' => 'Halaman yang menampilkan form untuk mengubah Opening Gear Check berdasarkan ID Sheet. Akses ke halaman ini hanya untuk divisi Multimedia.'
        ]);
        $openinggearpreviewpage = $get->web()->create([
            'name' => 'Opening Gear Check Preview page',
            'slug' => 'opening-gear-check-preview-page',
            'route' => 'daily.opening.gear.check.preview',
            'scope' => 'Specific',
            'description' => 'Halaman Opening Gear Check Preview merupakan halaman untuk melihat detail laporan Opening Gear Check. Akses ke halaman ini hanya untuk divisi Multimedia dan Supervisor.'
        ]);
        $closinggearpage = $get->web()->create([
            'name' => 'Closing Gear Check page',
            'slug' => 'closing-gear-check-page',
            'route' => 'daily.closing.gear.check',
            'scope' => 'Specific',
            'description' => 'Halaman Closing Gear Check menampilkan seluruh laporan Closing Gear Check. Akses ke halaman ini hanya untuk divisi Multimedia dan Supervisor.'
        ]);
        $closinggearcreatepage = $get->web()->create([
            'name' => 'New Closing Gear Check page',
            'slug' => 'new-closing-gear-check-page',
            'route' => 'daily.closing.gear.check.create',
            'scope' => 'Specific',
            'description' => 'Halaman yang menampilkan form Closing Gear Check baru berdasarkan ID Basic. Akses ke halaman ini hanya untuk divisi Multimedia.'
        ]);
        $closinggeareditpage = $get->web()->create([
            'name' => 'Edit Closing Gear Check page',
            'slug' => 'edit-closing-gear-check-page',
            'route' => 'daily.closing.gear.check.edit',
            'scope' => 'Specific',
            'description' => 'Halaman yang menampilkan form untuk mengubah Closing Gear Check berdasarkan ID Sheet. Akses ke halaman ini hanya untuk divisi Multimedia.'
        ]);
        $closinggearpreviewpage = $get->web()->create([
            'name' => 'Closing Gear Check Preview page',
            'slug' => 'closing-gear-check-preview-page',
            'route' => 'daily.closing.gear.check.preview',
            'scope' => 'Specific',
            'description' => 'Halaman Closing Gear Check Preview merupakan halaman untuk melihat detail laporan Closing Gear Check. Akses ke halaman ini hanya untuk divisi Multimedia dan Supervisor.'
        ]);
        $maintenances = $get->web()->create([
            'name' => 'Maintenances page',
            'slug' => 'maintenances-page',
            'route' => 'specific.facility.maintenances',
            'scope' => 'Specific',
            'description' => 'Halaman yang menampilkan daftar maintenance yang tersedia. Akses ke halaman ini hanya untuk Facility Care.'
        ]);
        $bookingdetail = $get->web()->create([
            'name' => 'Booking Detail page',
            'slug' => 'booking-detail-page',
            'route' => 'specific.booking.detail',
            'scope' => 'Specific',
            'description' => 'Halaman yang menampilkan detail booking berdasarkan ID booking. Akses ke halaman ini untuk supervisor dan user level 3 division Reservation / Cashier, Multimedia dan AWF.'
        ]);
        $bookingassignawf = $get->web()->create([
            'name' => 'Assign Booking AWF page',
            'slug' => 'assign-booking-awf-page',
            'route' => 'specific.assign.booking.awf.create',
            'scope' => 'Specific',
            'description' => 'Halaman yang menampilkan form untuk mengassign booking ke staff AWF. Akses ke halaman ini hanya untuk Head of AWF.'
        ]);
        $bookingassignmm = $get->web()->create([
            'name' => 'Assign Booking Multimedia page',
            'slug' => 'assign-booking-mm-page',
            'route' => 'specific.assign.booking.mm.create',
            'scope' => 'Specific',
            'description' => 'Halaman yang menampilkan form untuk mengassign booking ke staff Multimedia. Akses ke halaman ini hanya untuk Head of Multimedia.'
        ]);
        $absences = $get->web()->create([
            'name' => 'Absences page',
            'slug' => 'absences-page',
            'route' => 'absences',
            'scope' => 'General',
            'description' => 'Halaman yang menampilkan daftar ketidakhadiran karyawan. Akses ke halaman ini untuk semua user.'
        ]);
        $presences = $get->web()->create([
            'name' => 'Presences page',
            'slug' => 'presences-page',
            'route' => 'presences',
            'scope' => 'Specific',
            'description' => 'Halaman yang menampilkan daftar kehadiran karyawan. Akses ke halaman ini untuk semua user.'
        ]);
        $effective = $get->web()->create([
            'name' => 'Effective Schedule page',
            'slug' => 'effective-schedule-page',
            'route' => 'effective.schedule',
            'scope' => 'General',
            'description' => 'Halaman yang menampilkan jadwal efektif, Akses ke halaman ini hanya untuk Super Admin, Supervisor dan HRD.'
        ]);
        $arrive = $get->web()->create([
            'name' => 'Arrive page',
            'slug' => 'arrive-page',
            'route' => 'specific.purchase.order.arrive',
            'scope' => 'Specific',
            'description' => 'Halaman yang menampilkan daftar arrive dari Purchase Order pada sistem. Akses ke halaman ini hanya untuk Supervisor dan Admin Inventory.'
        ]);
        $system = $get->web()->create([
            'name' => 'System page',
            'slug' => 'system-page',
            'route' => 'super.admin.system',
            'scope' => 'Super Admin',
            'description' => 'Halaman yang menampilkan list tentang sistem. Akses ke halaman ini hanya untuk Super Admin.'
        ]);
        $cbc = $get->web()->create([
            'name' => 'CBC page',
            'slug' => 'cbc-page',
            'route' => 'specific.cbc',
            'scope' => 'Specific',
            'description' => 'Halaman CBC. Akses ke halaman ini hanya untuk Super Admin, Supervisor, Head of AWF dan Veterinary.'
        ]);
        $cbcPreview = $get->web()->create([
            'name' => 'CBC Result page',
            'slug' => 'cbc-result-page',
            'route' => 'specific.cbc.preview',
            'scope' => 'Specific',
            'description' => 'Halaman hasil CBC. Akses ke halaman ini hanya untuk Super Admin, Supervisor, Head of AWF dan Veterinary.'
        ]);
        $cbcCreate = $get->web()->create([
            'name' => 'CBC Create page',
            'slug' => 'cbc-create-page',
            'route' => 'specific.cbc.create',
            'scope' => 'Specific',
            'description' => 'Halaman untuk membuat CBC. Akses ke halaman ini hanya untuk Veterinary.'
        ]);
        $cbcEdit = $get->web()->create([
            'name' => 'CBC Edit page',
            'slug' => 'cbc-edit-page',
            'route' => 'specific.cbc.edit',
            'scope' => 'Specific',
            'description' => 'Halaman untuk mengedit CBC. Akses ke halaman ini hanya untuk Veterinary.'
        ]);
        $chimestry = $get->web()->create([
            'name' => 'Chimestry page',
            'slug' => 'chimestry-page',
            'route' => 'specific.chimestry',
            'scope' => 'Specific',
            'description' => 'Halaman Chimestry. Akses ke halaman ini hanya untuk Super Admin, Supervisor, Head of AWF dan Veterinary.'
        ]);
        $chimestryPreview = $get->web()->create([
            'name' => 'Chimestry Result page',
            'slug' => 'chimestry-result-page',
            'route' => 'specific.chimestry.preview',
            'scope' => 'Specific',
            'description' => 'Halaman hasil Chimestry. Akses ke halaman ini hanya untuk Super Admin, Supervisor, Head of AWF dan Veterinary.'
        ]);
        $chimestryCreate = $get->web()->create([
            'name' => 'Chimestry Create page',
            'slug' => 'chimestry-create-page',
            'route' => 'specific.chimestry.create',
            'scope' => 'Specific',
            'description' => 'Halaman untuk membuat Chimestry. Akses ke halaman ini hanya untuk Veterinary.'
        ]);
        $chimestryEdit = $get->web()->create([
            'name' => 'Chimestry Edit page',
            'slug' => 'chimestry-edit-page',
            'route' => 'specific.chimestry.edit',
            'scope' => 'Specific',
            'description' => 'Halaman untuk mengedit Chimestry. Akses ke halaman ini hanya untuk Veterinary.'
        ]);

        //Available api / api.php
        $webapi = $get->api()->create([
            'name' => 'Access Page Available',
            'slug' => 'access-page-available',
            'route' => 'super.admin.web.index',
            'url' => '/webs',
            'scope' => 'Super Admin',
            'description' => 'Access untuk memperoleh semua halaman / page tersedia pada sistem',
        ]);
        $apiapi = $get->api()->create([
            'name' => 'Access API',
            'slug' => 'access-api',
            'route' => 'super.admin.api.index',
            'url' => '/apis',
            'scope' => 'Super Admin',
            'description' => 'Access untuk memperoleh semua API tersedia pada sistem',
        ]);
        $apiusers = $get->api()->create([
            'name' => 'Access Users',
            'slug' => 'access-users',
            'route' => 'user.index',
            'url' => '/users',
            'scope' => 'Specific',
            'description' => 'Access untuk memperoleh data user pada sistem. Access ini hanya untuk Super Admin, Supervisor, Head of Division dan Admin HRD',
        ]);
        $apicreateuser = $post->api()->create([
            'name' => 'New User',
            'slug' => 'new-user',
            'route' => 'super.admin.user.store',
            'url' => '/user',
            'scope' => 'Super Admin',
            'description' => 'Access untuk menambahkan user baru pada sistem. Access fitur ini hanya untuk Super Admin',
        ]);
        $apishoweuser = $get->api()->create([
            'name' => 'Access Detail User',
            'slug' => 'access-detail-user',
            'route' => 'user.show',
            'url' => '/user/{id}',
            'scope' => 'General',
            'description' => 'Access untuk memperoleh data user lebih detail pada sistem berdasarkan ID user. Access ini hanya untuk Super Admin dan Supervisor',
        ]);
        $apipatchuser = $patch->api()->create([
            'name' => 'Update User',
            'slug' => 'update-user',
            'route' => 'super.admin.user.update',
            'url' => '/user/{id}',
            'scope' => 'Super Admin',
            'description' => 'Access untuk memperbarui data user pada sistem berdasarkan ID user. Access fitur ini hanya untuk Super Admin',
        ]);
        $apipatchstatususer = $patch->api()->create([
            'name' => 'Update User Status',
            'slug' => 'update-user-status',
            'route' => 'super.admin.user.status',
            'url' => '/user/status/{id}',
            'scope' => 'Super Admin',
            'description' => 'Access untuk mengubah status user pada sistem berdasarkan ID user. Access fitur ini hanya untuk Super Admin',
        ]);
        $apipatchadditionaluser = $patch->api()->create([
            'name' => 'Update User Additional',
            'slug' => 'update-user-additional',
            'route' => 'super.admin.user.update.additional',
            'url' => '/user/{id}/additional',
            'scope' => 'Super Admin',
            'description' => 'Access untuk mengubah informasi rekening, ID BPJS Kesehatan dan ID BPJS Ketenagakerjaan user pada sistem berdasarkan ID user. Access fitur ini hanya untuk Super Admin',
        ]);
        $apihistoryuser = $get->api()->create([
            'name' => 'Access User History',
            'slug' => 'access-user-history',
            'route' => 'user.show.history',
            'url' => '/user/history/{id}',
            'scope' => 'General',
            'description' => 'Access fitur untuk memperoleh seluruh history user berdasarkan ID. Akses fitur ini untuk seluruh user.',
        ]);
        $apideleteuser = $delete->api()->create([
            'name' => 'Delete user',
            'slug' => 'delete-user',
            'route' => 'super.admin.user.delete',
            'url' => '/user/{id}',
            'scope' => 'Super Admin',
            'description' => 'Access untuk menghapus data user pada sistem berdasarkan ID user. Access fitur ini hanya untuk Super Admin',
        ]);
        $apidivisions = $get->api()->create([
            'name' => 'Access divisions',
            'slug' => 'access-divisions',
            'route' => 'super.admin.division.index',
            'url' => '/divisions',
            'scope' => 'Super Admin',
            'description' => 'Access untuk memperoleh divisi yang tersedia pada sistem. Access fitur ini hanya untuk Super Admin',
        ]);
        $apipostdivision = $post->api()->create([
            'name' => 'New division',
            'slug' => 'new-division',
            'route' => 'super.admin.division.store',
            'url' => '/division',
            'scope' => 'Super Admin',
            'description' => 'Access untuk membuat divisi baru pada sistem. Access fitur ini hanya untuk Super Admin',
        ]);
        $apipatchdivision = $patch->api()->create([
            'name' => 'Update division',
            'slug' => 'update-division',
            'route' => 'super.admin.division.update',
            'url' => '/division/{id}',
            'scope' => 'Super Admin',
            'description' => 'Access untuk memperbarui data divisi yang tersedia pada sistem berdasarkan ID divisi. Access fitur ini hanya untuk Super Admin',
        ]);
        $apideletedivision = $delete->api()->create([
            'name' => 'Delete division',
            'slug' => 'delete-division',
            'route' => 'super.admin.division.delete',
            'url' => '/division/{id}',
            'scope' => 'Super Admin',
            'description' => 'Access untuk menghapus data divisi yang tersedia pada sistem berdasarkan ID divisi. Access fitur ini hanya untuk Super Admin',
        ]);

        $apicreatearea = $post->api()->create([
            'name' => 'New Area',
            'slug' => 'new-area',
            'route' => 'super.admin.area.store',
            'url' => '/area',
            'scope' => 'Super Admin',
            'description' => 'Access untuk menambahkan area baru pada sistem. Access fitur ini hanya untuk Super Admin. Area digunakan untuk pemilihan opsi area untuk divisi Secuirty',
        ]);
        $apishowarea = $get->api()->create([
            'name' => 'Access Area',
            'slug' => 'access-area',
            'route' => 'super.admin.area.index',
            'url' => '/areas',
            'scope' => 'Super Admin',
            'description' => 'Access untuk memperoleh data area pada sistem. Access fitur ini hanya untuk Super Admin. Area digunakan untuk pemilihan opsi area untuk divisi Secuirty',
        ]);
        $apipatcharea = $patch->api()->create([
            'name' => 'Update Area',
            'slug' => 'update-area',
            'route' => 'super.admin.area.update',
            'url' => '/area/{id}',
            'scope' => 'Super Admin',
            'description' => 'Access untuk memperbarui informasi area pada sistem berdasarkan ID. Access fitur ini hanya untuk Super Admin. Area digunakan untuk pemilihan opsi area untuk divisi Secuirty',
        ]);
        $apideletarea = $delete->api()->create([
            'name' => 'Delete Area',
            'slug' => 'delete-area',
            'route' => 'super.admin.area.delete',
            'url' => '/area/{id}',
            'scope' => 'Super Admin',
            'description' => 'Access untuk menghapus area pada sistem berdasarkan ID. Access fitur ini hanya untuk Super Admin. Area digunakan untuk pemilihan opsi area untuk divisi Secuirty',
        ]);

        $apipositions = $get->api()->create([
            'name' => 'Access positions',
            'slug' => 'access-positions',
            'route' => 'super.admin.position.index',
            'url' => '/positions/{division}',
            'scope' => 'Super Admin',
            'description' => 'Access untuk memperoleh jabatan tersedia pada sistem berdasarkan divisi yang telah ditentukan. Access fitur ini hanya untuk Super Admin',
        ]);
        $apipostposition = $post->api()->create([
            'name' => 'New position',
            'slug' => 'new-position',
            'route' => 'super.admin.position.store',
            'url' => '/position/{slug}',
            'scope' => 'Super Admin',
            'description' => 'Access untuk menambah jabatan baru pada sistem berdasarkan divisi yang telah ditentukan. Access fitur ini hanya untuk Super Admin',
        ]);
        $apipatchposition = $patch->api()->create([
            'name' => 'Update position',
            'slug' => 'update-position',
            'route' => 'super.admin.position.update',
            'url' => '/position/{id}',
            'scope' => 'Super Admin',
            'description' => 'Access untuk memperbarui data jabatan berdasarkan ID posisi tersedia pada sistem berdasarkan divisi yang telah ditentukan. Access fitur ini hanya untuk Super Admin',
        ]);
        $apideleteposition = $delete->api()->create([
            'name' => 'Delete position',
            'slug' => 'delete-position',
            'route' => 'super.admin.position.delete',
            'url' => '/position/{id}',
            'scope' => 'Super Admin',
            'description' => 'Access untuk menghapus data jabatan berdasarkan ID posisi tersedia pada sistem berdasarkan divisi yang telah ditentukan. Access fitur ini hanya untuk Super Admin',
        ]);

        $apisupervisors = $get->api()->create([
            'name' => 'Access supervisors assigns',
            'slug' => 'access-supervisors',
            'route' => 'super.admin.supervisor.index',
            'url' => '/supervisor',
            'scope' => 'Super Admin',
            'description' => 'Access untuk memperoleh user dangan divisi Supervisor beserta tugas pengawasan divisi. Access fitur ini hanya untuk Super Admin',
        ]);
        $apipostsupervisors = $post->api()->create([
            'name' => 'New supervisor assign',
            'slug' => 'new-supervisor-assign',
            'route' => 'super.admin.supervisor.store',
            'url' => '/supervisor',
            'scope' => 'Super Admin',
            'description' => 'Access untuk membuat penugasan baru terhadap user dengan divisi supervisor tertentu. Access fitur ini hanya untuk Super Admin',
        ]);
        $apideletesupervisors = $delete->api()->create([
            'name' => 'Delete supervisor assign',
            'slug' => 'delete-supervisor-assign',
            'route' => 'super.admin.supervisor.delete',
            'url' => '/supervisor/{id}',
            'scope' => 'Super Admin',
            'description' => 'Access untuk melepas / menghapus divisi berdasarkan ID dari penugasan supervisor. Access fitur ini hanya untuk Super Admin',
        ]);

        $apifulltime = $get->api()->create([
            'name' => 'Access fulltime',
            'slug' => 'access-fulltime',
            'route' => 'super.admin.fulltime.index',
            'url' => '/fulltime',
            'scope' => 'Super Admin',
            'description' => 'Access untuk memperoleh Divisi dan jam kerja dengan sesi kerja Full Time. Akses ini hanya untuk Super Admin',
        ]);
        $apipostfulltime = $post->api()->create([
            'name' => 'New fulltime',
            'slug' => 'new-fulltime',
            'route' => 'super.admin.fulltime.store',
            'url' => '/fulltime',
            'scope' => 'Super Admin',
            'description' => 'Access untuk membuat sesi kerja Full Time baru pada sistem. Akses ini hanya untuk Super Admin',
        ]);
        $apishifting = $get->api()->create([
            'name' => 'Acess shifting',
            'slug' => 'access-shifting',
            'route' => 'super.admin.shifting.index',
            'url' => '/shifting',
            'scope' => 'Super Admin',
            'description' => 'Access untuk memperoleh Divisi dan jam kerja dengan sesi kerja Shifting. Akses ini hanya untuk Super Admin',
        ]);
        $apipostshifting = $post->api()->create([
            'name' => 'New shifting',
            'slug' => 'new-shifting',
            'route' => 'super.admin.shifting.store',
            'url' => '/shifting',
            'scope' => 'Super Admin',
            'description' => 'Access untuk membuat sesi kerja Shifting baru pada sistem. Akses ini hanya untuk Super Admin',
        ]);
        $apideletetime = $delete->api()->create([
            'name' => 'Delete time',
            'slug' => 'delete-time',
            'route' => 'super.admin.time.delete',
            'url' => '/time/{id}',
            'scope' => 'Super Admin',
            'description' => 'Access untuk menghapus sesi kerja Full Time / Shifting baru pada sistem berdasarkan ID waktu. Akses ini hanya untuk Super Admin',
        ]);
        $apipatchtime = $patch->api()->create([
            'name' => 'Update time',
            'slug' => 'update-time',
            'route' => 'super.admin.time.patch',
            'url' => '/time/{id}',
            'scope' => 'Super Admin',
            'description' => 'Access untuk memperbarui informasi sesi kerja Full Time / Shifting baru pada sistem berdasarkan ID waktu. Akses ini hanya untuk Super Admin',
        ]);

        $apiaccesswebs = $get->api()->create([
            'name' => 'Division Position Access Web',
            'slug' => 'division-position-access-web',
            'route' => 'super.admin.accessweb.index',
            'url' => '/accesswebs/{id}',
            'scope' => 'Super Admin',
            'description' => 'Access untuk memperoleh semua izin halaman pada jabatan divisi berdasarkan parameter ID division position. Akses ke fitur ini hanya untuk Super Admin',
        ]);
        $apipostaccesswebs = $post->api()->create([
            'name' => 'New Division Position Access web',
            'slug' => 'new-division-position-access-web',
            'route' => 'super.admin.accessweb.store',
            'url' => '/accessweb/{id}',
            'scope' => 'Super Admin',
            'description' => 'Access untuk menambahkan izin halaman baru pada jabatan divisi berdasarkan parameter ID division position. Akses ke fitur ini hanya untuk Super Admin',
        ]);
        $apipatchaccesswebs = $patch->api()->create([
            'name' => 'Update Division Position Access Web',
            'slug' => 'update-division-position-access-web',
            'route' => 'super.admin.accessweb.update',
            'url' => '/accessweb/{id}',
            'scope' => 'Super Admin',
            'description' => 'Access untuk memperbarui izin halaman baru pada jabatan divisi berdasarkan parameter ID division position. Akses ke fitur ini hanya untuk Super Admin',
        ]);
        $apideleteaccesswebs = $delete->api()->create([
            'name' => 'Delete Division Position Access Web',
            'slug' => 'delete-division-position-access-web',
            'route' => 'super.admin.accessweb.delete',
            'url' => '/accessweb/{id}',
            'scope' => 'Super Admin',
            'description' => 'Access untuk menghapus izin halaman pada jabatan divisi berdasarkan parameter ID division position. Akses ke fitur ini hanya untuk Super Admin',
        ]);

        $apiaccessapis = $get->api()->create([
            'name' => 'Access Division Position Access API',
            'slug' => 'access-division-position-access-api',
            'route' => 'super.admin.accessapi.index',
            'url' => '/accessapis/{id}',
            'scope' => 'Super Admin',
            'description' => 'Access untuk memperoleh semua privilage fitur yang berkaitan dengan data baik CREATE, READ, UPDATE dan DELETE pada jabatan divisi berdasarkan parameter ID division position. Akses ke fitur ini hanya untuk Super Admin',
        ]);
        $apipostaccessapis = $post->api()->create([
            'name' => 'New Division Position Access API',
            'slug' => 'new-division-position-access-api',
            'route' => 'super.admin.accessapi.store',
            'url' => '/accessapi/{id}',
            'scope' => 'Super Admin',
            'description' => 'Access untuk menambahkan privilage fitur / permission fitur baru pada jabatan divisi berdasarkan parameter ID division position. Akses ke fitur ini hanya untuk Super Admin',
        ]);
        $apipatchaccessapis = $patch->api()->create([
            'name' => 'Update Division Position Access API',
            'slug' => 'update-division-position-access-api',
            'route' => 'super.admin.accessapi.update',
            'url' => '/accessapi/{id}',
            'scope' => 'Super Admin',
            'description' => 'Access untuk memperbarui privilage fitur / permission fitur pada jabatan divisi berdasarkan parameter ID division position. Akses ke fitur ini hanya untuk Super Admin',
        ]);
        $apideleteaccessapis = $delete->api()->create([
            'name' => 'Delete Division Position Access API',
            'slug' => 'delete-division-position-access-api',
            'route' => 'super.admin.accessapi.delete',
            'url' => '/accessapi/{id}',
            'scope' => 'Super Admin',
            'description' => 'Access untuk menghapus privilage fitur / permission fitur pada jabatan divisi berdasarkan parameter ID division position. Akses ke fitur ini hanya untuk Super Admin',
        ]);

        $apimonthschedule = $get->api()->create([
            'name' => 'Access month schedule',
            'slug' => 'access-month-schedule',
            'route' => 'general.months.schedule',
            'url' => '/months',
            'scope' => 'General',
            'description' => 'Access fitur untuk memperoleh jadwal lengkap dalam 1 bulan. Akses ini untuk semua posisi dan divisi yang tersedia pada sistem',
        ]);
        $apimonthgenerate = $post->api()->create([
            'name' => 'New month schedule',
            'slug' => 'new-month-schedule',
            'route' => 'specific.months.generate',
            'url' => '/month',
            'scope' => 'Specific',
            'description' => 'Access fitur untuk membuat / generate hari baru lengkap dalam 1 bulan. Akses fitur ini hanya dimiliki oleh user dengan jabatan Admin HR pada divisi Office',
        ]);
        $apimonthdelete = $delete->api()->create([
            'name' => 'Delete Month Schedule',
            'slug' => 'delete-month-schedule',
            'route' => 'specific.months.delete',
            'url' => '/month/{id}',
            'scope' => 'Specific',
            'description' => 'Access fitur menghapus hari dalam 1 bulan beserta schedule yang telah dibuat oleh Head of Division. Akses fitur ini hanya dimiliki oleh user dengan jabatan Admin HR pada divisi Office',
        ]);
        $apischedulecreate = $post->api()->create([
            'name' => 'New Schedule',
            'slug' => 'new-schedule',
            'route' => 'specific.schedule.create',
            'url' => '/schedule',
            'scope' => 'Specific',
            'description' => 'Access fitur untuk membuat schedule baru. Akses fitur ini hanya dimiliki oleh head of division.',
        ]);
        $apischeduleedit = $patch->api()->create([
            'name' => 'Update Schedule',
            'slug' => 'update-schedule',
            'route' => 'specific.schedule.update',
            'url' => '/schedule',
            'scope' => 'Specific',
            'description' => 'Access fitur untuk memperbarui schedule. Akses fitur ini hanya dimiliki oleh head of division.',
        ]);

        $apireschedulecreate = $post->api()->create([
            'name' => 'New Reschedule',
            'slug' => 'new-reschedule',
            'route' => 'specific.reschedule.create',
            'url' => '/reschedule',
            'scope' => 'Specific',
            'description' => 'Access fitur untuk membuat reschedule. Akses fitur ini untuk seluruh user kecuali Super Admin dan user dengan divisi Supervisor.',
        ]);
        $apipatchreschedule = $patch->api()->create([
            'name' => 'Update Reschedule',
            'slug' => 'update-reschedule',
            'route' => 'specific.reschedule.update',
            'url' => '/reschedule/{id}',
            'scope' => 'Specific',
            'description' => 'Access fitur untuk memperbarui reschedule. Akses fitur ini untuk seluruh user kecuali Super Admin dan user dengan divisi Supervisor.',
        ]);
        $apideletereschedule = $delete->api()->create([
            'name' => 'Delete Reschedule',
            'slug' => 'delete-reschedule',
            'route' => 'specific.reschedule.delete',
            'url' => '/reschedule/{id}',
            'scope' => 'Specific',
            'description' => 'Access fitur untuk menghapus reschedule. Akses fitur ini untuk seluruh user kecuali Super Admin dan user dengan divisi Supervisor.',
        ]);
        $apiapprovereschedule = $patch->api()->create([
            'name' => 'Approve Reschedule',
            'slug' => 'approve-reschedule',
            'route' => 'specific.reschedule.approval',
            'url' => '/reschedule/{id}/approval',
            'scope' => 'Specific',
            'description' => 'Access fitur untuk menyetujui reschedule. Akses fitur ini untuk head of division.',
        ]);
        $apiacknowledgedreschedule = $patch->api()->create([
            'name' => 'Acknowledged Reschedule',
            'slug' => 'acknowledged-reschedule',
            'route' => 'specific.reschedule.acknowledged',
            'url' => '/reschedule/{id}/acknowledged',
            'scope' => 'Specific',
            'description' => 'Access fitur untuk menandai reschedule sebagai telah disketahui. Akses fitur ini untuk supervisor.',
        ]);

        $apireschedule = $get->api()->create([
            'name' => 'Access Reschedule',
            'slug' => 'access-reschedule',
            'route' => 'general.reschedules',
            'url' => '/reschedules',
            'scope' => 'General',
            'description' => 'Access fitur untuk memperoleh Reschedule yang telah diajukan. Akses fitur ini untuk seluruh user.',
        ]);
        $apiabsencreate = $post->api()->create([
            'name' => 'New Not Present',
            'slug' => 'new-not-present',
            'route' => 'specific.schedule.absen',
            'url' => '/absen',
            'scope' => 'Specific',
            'description' => 'Access fitur untuk membuat laporan ketidak hadiran bagi seluruh karyawan. Akses fitur ini dimiliki oleh seluruh user kecuali Super Admin',
        ]);

        $apibasic = $get->api()->create([
            'name' => 'Access Daily Basic Information',
            'slug' => 'access-daily-basic-information',
            'route' => 'specific.basics.information.daily.index',
            'url' => '/basics',
            'scope' => 'Specific',
            'description' => 'Access fitur untuk memperoleh Daily Basic Information dari daily report seluruh user. Akses fitur ini untuk Super Admin, Supervisor (Head dan Staff), serta Head dari setiap divisi.',
        ]);
        $apidailytaskpersonal = $get->api()->create([
            'name' => 'Access Daily Task',
            'slug' => 'access-daily-task',
            'route' => 'specific.basics.information.daily.personal',
            'url' => '/dailies',
            'scope' => 'Specific',
            'description' => 'Access fitur untuk memperoleh Daily Basic Information dari halaman daily task. Akses fitur ini untuk seluruh user level 3.',
        ]);
        $apibasiccreate = $post->api()->create([
            'name' => 'New Daily Basic Information',
            'slug' => 'new-daily-basic-information',
            'route' => 'specific.basics.information.daily.create',
            'url' => '/basic',
            'scope' => 'Specific',
            'description' => 'Access fitur untuk membuat Daily Basic Information oleh seluruh user. Akses fitur ini specific terhadap user yang diberi akses',
        ]);
        $apibasicdone = $patch->api()->create([
            'name' => 'Daily Basic Information Done Status',
            'slug' => 'daily-basic-information-done-status',
            'route' => 'specific.basics.information.daily.done',
            'url' => '/basic/{id}/done',
            'scope' => 'Specific',
            'description' => 'Access fitur untuk mengubah status basic information. Akses fitur ini untuk seluruh user level 3.',
        ]);
        $apipatchbasic = $patch->api()->create([
            'name' => 'Update Daily Basic Information',
            'slug' => 'update-daily-basic-information',
            'route' => 'specific.basics.information.daily.update',
            'url' => '/basic/{id}',
            'scope' => 'Specific',
            'description' => 'Access fitur untuk mengubah information basic information. Akses fitur ini untuk seluruh user level 3.',
        ]);
        $apideletebasic = $delete->api()->create([
            'name' => 'Delete Daily Basic Information',
            'slug' => 'delete-daily-basic-information',
            'route' => 'specific.basics.information.daily.delete',
            'url' => '/basic/{id}',
            'scope' => 'Specific',
            'description' => 'Access fitur untuk menghapus basic information. Akses ke fitur ini hanya untuk Supervisor.',
        ]);
        $apibasicapprove = $post->api()->create([
            'name' => 'Approve Daily Basic Information',
            'slug' => 'approve-daily-basic-information',
            'route' => 'specific.basics.information.daily.approve',
            'url' => '/basic/{id}/approve',
            'scope' => 'Specific',
            'description' => 'Access fitur untuk mengetahui approve basic information yang telah done. Akses fitur ini hanya untuk user level 3 dengan posisi Head.',
        ]);
        $apibasicacknowledged = $post->api()->create([
            'name' => 'Acknowledged Daily Basic Information',
            'slug' => 'acknowledged-daily-basic-information',
            'route' => 'specific.basics.information.daily.acknowledged',
            'url' => '/basic/{id}/acknowledged',
            'scope' => 'Specific',
            'description' => 'Access fitur untuk mengetahui Daily Basic Information yang telah selesai. Akses fitur ini specific untuk supervisor.',
        ]);

        $apipatrols = $get->api()->create([
            'name' => 'Access Daily Patrol',
            'slug' => 'access-daily-patrol',
            'route' => 'specific.patrol.index',
            'url' => '/patrols',
            'scope' => 'Specific',
            'description' => 'Access fitur untuk memperoleh Daily Patrol yang telah dibuat oleh user pada divisi security. Akses fitur ini hanya untuk user Divisi Security selaku pemilik hak akses penuh dan Supervisor selaku penanggung jawab.',
        ]);
        $apipatrolcreate = $post->api()->create([
            'name' => 'New Daily Patrol',
            'slug' => 'new-daily-patrol',
            'route' => 'specific.patrol.store',
            'url' => '/patrol',
            'scope' => 'Specific',
            'description' => 'Access fitur untuk membuat Daily Patrol oleh user pada divisi security. Akses fitur ini hanya untuk user divisi Security.',
        ]);
        $apipatrolbasic = $get->api()->create([
            'name' => 'Access Show Daily Patrol Today',
            'slug' => 'access-show-daily-patrol-today',
            'route' => 'specific.patrol.show',
            'url' => '/patrol/{basic}',
            'scope' => 'Specific',
            'description' => 'Access fitur untuk memperoleh Daily Patrol berdasarkan ID Basic Information yang telah dibuat oleh user pada divisi security. Akses fitur ini hanya untuk user Divisi Security.',
        ]);
        $apipatchpatrol = $patch->api()->create([
            'name' => 'Update Patrol',
            'slug' => 'update-patrol',
            'route' => 'specific.patrol.update',
            'url' => '/patrol/{id}',
            'scope' => 'Specific',
            'description' => 'Access untuk memperbarui patrol berdasarkan ID. Akses ke fitur ini hanya untuk Security.',
        ]);
        $apideletepatrol = $delete->api()->create([
            'name' => 'Delete Patrol',
            'slug' => 'delete-patrol',
            'route' => 'specific.patrol.delete',
            'url' => '/patrol/{id}',
            'scope' => 'Specific',
            'description' => 'Access untuk menghapus patrol berdasarkan ID. Akses ke fitur hanya untuk Supervisor.',
        ]);
        $apipatroldetail = $get->api()->create([
            'name' => 'Access Daily Patrol Detail',
            'slug' => 'access-daily-patrol-detail',
            'route' => 'specific.patrol.show.detail',
            'url' => '/patrol/result/{id}',
            'scope' => 'Specific',
            'description' => 'Access fitur untuk memperoleh hasil Patrol yang telah dibuat oleh user pada divisi security. Akses fitur ini hanya untuk user Divisi Security selaku pemilik hak akses penuh dan Supervisor selaku penanggung jawab.',
        ]);
        $apipatchpatroldone = $patch->api()->create([
            'name' => 'Done Patrol',
            'slug' => 'done-patrol',
            'route' => 'specific.patrol.done',
            'url' => '/patrol/done/{id}',
            'scope' => 'Specific',
            'description' => 'Access untuk menandai patrol berdasarkan ID sebagai selesai atau diketahui supervisor. Akses ke fitur ini hanya untuk supervisor',
        ]);
        $apipostpatrolapprove = $post->api()->create([
            'name' => 'Approve Patrol',
            'slug' => 'approve-patrol',
            'route' => 'specific.patrol.approve',
            'url' => '/patrol/approve/{sheet}',
            'scope' => 'Specific',
            'description' => 'Access untuk menyetujui (approve) patrol berdasarkan ID Sheet. Akses ke fitur ini hanya untuk Head of Security.',
        ]);

        $apiincidents = $get->api()->create([
            'name' => 'Access Incidents',
            'slug' => 'access-incidents',
            'route' => 'specific.incident.report.index',
            'url' => '/incidents',
            'scope' => 'Specific',
            'description' => 'Access fitur untuk memperoleh Incidents report dari seluruh User. Akses fitur ini hanya untuk user level 2 dan 3.',
        ]);
        $apipostincident = $post->api()->create([
            'name' => 'New Incident',
            'slug' => 'new-incident',
            'route' => 'specific.incident.report.store',
            'url' => '/incident',
            'scope' => 'Specific',
            'description' => 'Access fitur untuk membuat report Incident baru pada sistem. Akses fitur ini hanya untuk user yang telah ditentukan.',
        ]);
        $apipatchincident = $patch->api()->create([
            'name' => 'Update Incident',
            'slug' => 'update-incident',
            'route' => 'specific.incident.report.update',
            'url' => '/incident/{id}',
            'scope' => 'Specific',
            'description' => 'Access untuk memperbarui Incident berdasarkan ID. Akses ke fitur ini hanya untuk user level 3',
        ]);
        $apideleteincident = $delete->api()->create([
            'name' => 'Delete Incident',
            'slug' => 'delete-incident',
            'route' => 'specific.incident.report.delete',
            'url' => '/incident/{id}',
            'scope' => 'Specific',
            'description' => 'Access untuk menghapus Incident berdasarkan ID. Akses ke fitur ini hanya untuk user level 3.',
        ]);
        $apipatchincidentacknowledged = $patch->api()->create([
            'name' => 'Acknowledged Incident',
            'slug' => 'acknowledged-incident',
            'route' => 'specific.incident.report.acknowledged',
            'url' => '/incident/{id}/acknowledged',
            'scope' => 'Specific',
            'description' => 'Access untuk menandai Incident sebagai mengetahui berdasarkan ID. Akses ke fitur ini hanya untuk Supervisor',
        ]);
        $apiincidentdetail = $get->api()->create([
            'name' => 'Access Incident Detail',
            'slug' => 'access-incident-detail',
            'route' => 'specific.incident.report.show',
            'url' => '/incident/result/{id}',
            'scope' => 'Specific',
            'description' => 'Access fitur untuk memperoleh detail Incidents report dari seluruh User. Akses fitur ini hanya untuk user level 2 dan 3.',
        ]);
        $apipostincidentapprove = $post->api()->create([
            'name' => 'Approve Incident',
            'slug' => 'approve-incident',
            'route' => 'specific.incident.report.approve',
            'url' => '/incident/approve/{sheet}',
            'scope' => 'Specific',
            'description' => 'Access untuk menyetujui (approve) Incident berdasarkan ID Sheet. Akses ke fitur ini hanya untuk Head of masing-masing divisi level 3.',
        ]);

        $apisupplies = $get->api()->create([
            'name' => 'Access Supplies',
            'slug' => 'access-supplies',
            'route' => 'super.admin.supplier.index',
            'url' => '/supplies',
            'scope' => 'Super Admin',
            'description' => 'Access untuk memperoleh semua supplier yang tersedia pada sistem. Akses ke fitur ini hanya untuk Super Admin',
        ]);
        $apipostsupplier = $post->api()->create([
            'name' => 'New Supplier',
            'slug' => 'new-supplier',
            'route' => 'super.admin.supplier.store',
            'url' => '/supplier',
            'scope' => 'Super Admin',
            'description' => 'Access untuk menambahkan supplier baru ke dalam sistem. Akses ke fitur ini hanya untuk Super Admin',
        ]);
        $apipatchsupplier = $patch->api()->create([
            'name' => 'Update Supplier',
            'slug' => 'update-supplier',
            'route' => 'super.admin.supplier.update',
            'url' => '/supplier/{id}',
            'scope' => 'Super Admin',
            'description' => 'Access untuk memperbarui supplier berdasarkan ID. Akses ke fitur ini hanya untuk Super Admin',
        ]);
        $apideletesupplier = $delete->api()->create([
            'name' => 'Delete Supplier',
            'slug' => 'delete-supplier',
            'route' => 'super.admin.supplier.delete',
            'url' => '/supplier/{id}',
            'scope' => 'Super Admin',
            'description' => 'Access untuk menghapus supplier berdasarkan ID. Akses ke fitur ini hanya untuk Super Admin',
        ]);

        $apivisitors = $get->api()->create([
            'name' => 'Access Visitors',
            'slug' => 'access-visitors',
            'route' => 'specific.security.visitor.index',
            'url' => '/visitors',
            'scope' => 'Specific',
            'description' => 'Access untuk memperoleh laporan visitor. Akses ke fitur ini hanya Security dan Supervisor',
        ]);
        $apipostvisitor = $post->api()->create([
            'name' => 'New Visitor',
            'slug' => 'new-visitor',
            'route' => 'specific.security.visitor.store',
            'url' => '/visitor',
            'scope' => 'Specific',
            'description' => 'Access untuk menambahkan laporan visitor baru ke dalam sistm. Akses ke fitur ini hanya untuk Security',
        ]);
        $apipatchvisitor = $patch->api()->create([
            'name' => 'Update Visitor',
            'slug' => 'update-visitor',
            'route' => 'specific.security.visitor.update',
            'url' => '/visitor/{id}',
            'scope' => 'Specific',
            'description' => 'Access untuk memperbarui laporan visitor berdasarkan ID. Akses ke fitur ini hanya untuk Security.',
        ]);
        $apideletevisitor = $delete->api()->create([
            'name' => 'Delete Visitor',
            'slug' => 'delete-visitor',
            'route' => 'specific.security.visitor.delete',
            'url' => '/visitor/{id}',
            'scope' => 'Specific',
            'description' => 'Access untuk menghapus laporan visitor berdasarkan ID. Akses ke fitur ini hanya untuk Security.',
        ]);

        $apiquestions = $get->api()->create([
            'name' => 'Access Questions',
            'slug' => 'access-questions',
            'route' => 'super.admin.question.index',
            'url' => '/questions',
            'scope' => 'Super Admin',
            'description' => 'Access untuk memperoleh semua question yang tersedia pada sistem. Akses ke fitur ini hanya untuk Super Admin',
        ]);
        $apiquestion = $post->api()->create([
            'name' => 'New Question',
            'slug' => 'new-question',
            'route' => 'super.admin.question.store',
            'url' => '/question',
            'scope' => 'Super Admin',
            'description' => 'Access untuk menambahkan question baru ke dalam sistem. Akses ke fitur ini hanya untuk Super Admin',
        ]);
        $apipatchquestion = $patch->api()->create([
            'name' => 'Update Question',
            'slug' => 'update-question',
            'route' => 'super.admin.question.update',
            'url' => '/question/{id}',
            'scope' => 'Super Admin',
            'description' => 'Access untuk memperbarui question berdasarkan ID. Akses ke fitur ini hanya untuk Super Admin',
        ]);
        $apideletequestion = $delete->api()->create([
            'name' => 'Delete question',
            'slug' => 'delete-question',
            'route' => 'super.admin.question.delete',
            'url' => '/question/{id}',
            'scope' => 'Super Admin',
            'description' => 'Access untuk menghapus question berdasarkan ID. Akses ke fitur ini hanya untuk Super Admin',
        ]);

        $apiabsens = $get->api()->create([
            'name' => 'Access Absen',
            'slug' => 'access-absen',
            'route' => 'general.absen.index',
            'url' => '/absens',
            'scope' => 'General',
            'description' => 'Access untuk memperoleh absen ketidak hadiran yang telah dibuat oleh user pada sistem. Akses ke fitur ini untuk general',
        ]);
        $apiabsen = $post->api()->create([
            'name' => 'New Absen',
            'slug' => 'new-absen',
            'route' => 'specific.absen.store',
            'url' => '/absen',
            'scope' => 'Specific',
            'description' => 'Access untuk menambahkan absen ketidak hadiran pada sitem. Akses ke fitur ini untuk semua user level 2 dan 3',
        ]);
        $apipatchabsen = $patch->api()->create([
            'name' => 'Update Absen',
            'slug' => 'update-absen',
            'route' => 'specific.absen.update',
            'url' => '/absen/{id}',
            'scope' => 'Specific',
            'description' => 'Access untuk memperbarui absen berdasarkan ID. Akses ke fitur ini untuk Admin HR',
        ]);
        $apideleteabsen = $delete->api()->create([
            'name' => 'Delete Absen',
            'slug' => 'delete-absen',
            'route' => 'specific.absen.delete',
            'url' => '/absen/{id}',
            'scope' => 'Specific',
            'description' => 'Access untuk menghapus absen berdasarkan ID. Akses ke fitur ini untuk Admin HR',
        ]);
        $apipatchabsenapprove = $patch->api()->create([
            'name' => 'Approve Absen',
            'slug' => 'approve-absen',
            'route' => 'specific.absen.approval',
            'url' => '/absen/{id}/approval',
            'scope' => 'Specific',
            'description' => 'Access untuk menyetujui absen berdasarkan ID. Akses ke fitur ini untuk Head of Division.',
        ]);
        $apipatchabsenacknowledged = $patch->api()->create([
            'name' => 'Acknowledge Absen',
            'slug' => 'acknowledge-absen',
            'route' => 'specific.absen.acknowledged',
            'url' => '/absen/{id}/acknowledged',
            'scope' => 'Specific',
            'description' => 'Access untuk menandai absen telah diketahui berdasarkan ID. Akses ke fitur ini untuk Supervisor.',
        ]);

        $apimethodebookings = $get->api()->create([
            'name' => 'Access Methode Bookings',
            'slug' => 'access-methode-bookings',
            'route' => 'super.admin.methode.booking.index',
            'url' => '/methodes',
            'scope' => 'Super Admin',
            'description' => 'Access untuk memperoleh Methode Booking yang tersedia pada sistem. Akses ke fitur ini hanya untuk Super Admin',
        ]);
        $apipostmethodebooking = $post->api()->create([
            'name' => 'New Methode Booking',
            'slug' => 'new-methode-booking',
            'route' => 'super.admin.methode.booking.store',
            'url' => '/methode',
            'scope' => 'Super Admin',
            'description' => 'Access untuk membuat Methode Booking baru pada sistem. Akses ke fitur ini hanya untuk Super Admin',
        ]);
        $apipatchmethodebooking = $patch->api()->create([
            'name' => 'Update Methode Booking',
            'slug' => 'update-methode-booking',
            'route' => 'super.admin.methode.booking.update',
            'url' => '/methode/{id}',
            'scope' => 'Super Admin',
            'description' => 'Access untuk memperbarui Methode Booking berdasarkan ID pada sistem. Akses ke fitur ini hanya untuk Super Admin',
        ]);
        $apideletemethodebooking = $delete->api()->create([
            'name' => 'Delete Methode Booking',
            'slug' => 'delete-methode-booking',
            'route' => 'super.admin.methode.booking.delete',
            'url' => '/methode/{id}',
            'scope' => 'Super Admin',
            'description' => 'Access untuk menghapus Methode Booking berdasarkan ID pada sistem. Akses ke fitur ini hanya untuk Super Admin',
        ]);

        $apibookings = $get->api()->create([
            'name' => 'Access Bookings',
            'slug' => 'access-booking',
            'route' => 'specific.booking.index',
            'url' => '/bookings',
            'scope' => 'Specific',
            'description' => 'Access untuk memperoleh jabatan tersedia pada sistem berdasarkan divisi yang telah ditentukan. Access fitur ini hanya untuk Super Admin',
        ]);
        $apipostbooking = $post->api()->create([
            'name' => 'New Booking',
            'slug' => 'new-booking',
            'route' => 'specific.booking.store',
            'url' => '/booking',
            'scope' => 'Specific',
            'description' => 'Access untuk menambah booking baru pada sistem. Access fitur ini hanya untuk user pada divisi Reservation.',
        ]);
        $apipatchbooking = $patch->api()->create([
            'name' => 'Update Booking',
            'slug' => 'update-booking',
            'route' => 'specific.booking.update',
            'url' => '/booking/{id}',
            'scope' => 'Specific',
            'description' => 'Access untuk memperbarui booking berdasarkan ID pada sistem. Access fitur ini hanya untuk Supervisor dan Reservation.',
        ]);
        $apideletebooking = $delete->api()->create([
            'name' => 'Delete Booking',
            'slug' => 'delete-booking',
            'route' => 'specific.booking.delete',
            'url' => '/booking/{id}',
            'scope' => 'Specific',
            'description' => 'Access untuk menghapus booking berdasarkan ID posisi tersedia pada sistem. Access fitur ini hanya untuk supervisor',
        ]);

        $apipostbookingorderAssignbyAWF = $post->api()->create([
            'name' => 'New Booking Order Assign',
            'slug' => 'new-booking-order-assign',
            'route' => 'specific.booking.order.assign.store',
            'url' => '/bookingorderassignawf',
            'scope' => 'Specific',
            'description' => 'Access untuk menugaskan booking order kepada staff AWF. Akses ke fitur ini hanya untuk Head of AWF.',
        ]);

        $apibookingordertasks = $get->api()->create([
            'name' => 'Access Booking Order Assigned',
            'slug' => 'access-booking-order-assigned',
            'route' => 'specific.booking.assigned.index',
            'url' => '/bookingordertask/{division}',
            'scope' => 'Specific',
            'description' => 'Access untuk memperoleh task berdasarkan division (AWF / Multimedia). Akses ke fitur ini hanya untuk Head Multimedia dan Staff AWF.',
        ]);
        $apipostbookingorderAssignbyAWFtask = $post->api()->create([
            'name' => 'New Task Booking Order Assign AWF',
            'slug' => 'new-task-booking-order-assign-awf',
            'route' => 'specific.booking.order.task.awf.store',
            'url' => '/bookingordertaskawf',
            'scope' => 'Specific',
            'description' => 'Access untuk submit task booking order. Akses ke fitur ini hanya untuk Staff of AWF.',
        ]);
        $apipostbookingorderassignmm = $post->api()->create([
            'name' => 'New Task Booking Order Assign Multimedia',
            'slug' => 'new-task-booking-order-assign-multimedia',
            'route' => 'specific.booking.order.task.mm.store',
            'url' => '/bookingorderassignmm',
            'scope' => 'Specific',
            'description' => 'Access untuk menugaskan booking order kepada staff Multimedia. Akses ke fitur ini hanya untuk Head of Multimedia.',
        ]);
        $apibookingordertasksmultimedia = $get->api()->create([
            'name' => 'Access Task Booking Order Assigned Multimedia',
            'slug' => 'access-task-booking-order-assigned-multimedia',
            'route' => 'specific.booking.order.task.mm.index',
            'url' => '/taskmm',
            'scope' => 'Specific',
            'description' => 'Access untuk memperoleh task booking order yang ditugaskan kepada staff Multimedia. Akses ke fitur ini hanya untuk Staff of Multimedia.',
        ]);
        $apibookingordertasksmultimediadone = $patch->api()->create([
            'name' => 'Mark as done Booking Order Assigned Multimedia',
            'slug' => 'mark-as-done-booking-order-assigned-multimedia',
            'route' => 'specific.booking.order.task.mm.update',
            'url' => '/taskmm/{id}',
            'scope' => 'Specific',
            'description' => 'Access untuk mengubah status menjadi done pada task booking order yang ditugaskan kepada staff Multimedia. Akses ke fitur ini hanya untuk Staff of Multimedia.',
        ]);

        $apideliveries = $get->api()->create([
            'name' => 'Access Deliveries',
            'slug' => 'access-delivery',
            'route' => 'specific.delivery.index',
            'url' => '/deliveries',
            'scope' => 'Specific',
            'description' => 'Access untuk memperoleh Delivery pada sistem. Access fitur ini hanya untuk Supervisor dan Security.',
        ]);
        $apipostdelivery = $post->api()->create([
            'name' => 'New Delivery',
            'slug' => 'new-delivery',
            'route' => 'specific.security.delivery.store',
            'url' => '/delivery',
            'scope' => 'Specific',
            'description' => 'Access untuk menambah delivery baru pada sistem. Access fitur ini hanya untuk user pada divisi Security.',
        ]);
        $apipatchdelivery = $patch->api()->create([
            'name' => 'Update Delivery',
            'slug' => 'update-delivery',
            'route' => 'specific.security.delivery.update',
            'url' => '/delivery/{id}',
            'scope' => 'Specific',
            'description' => 'Access untuk memperbarui delivery berdasarkan ID pada sistem. Access fitur ini hanya untuk Supervisor dan Securirty.',
        ]);
        $apideletedelivery = $delete->api()->create([
            'name' => 'Delete Delivery',
            'slug' => 'delete-delivery',
            'route' => 'specific.security.delivery.delete',
            'url' => '/delivery/{id}',
            'scope' => 'Specific',
            'description' => 'Access untuk menghapus delivery berdasarkan ID pada sistem. Access fitur ini hanya untuk supervisor',
        ]);

        $apiconsumption = $get->api()->create([
            'name' => 'Access Consumption',
            'slug' => 'access-consumption',
            'route' => 'specific.consumption.index',
            'url' => '/consumptions',
            'scope' => 'Specific',
            'description' => 'Access untuk memperoleh Consumptions pada sistem. Access fitur ini hanya untuk Supervisor dan Fishroom',
        ]);
        $apipostconsumption = $post->api()->create([
            'name' => 'New Consumption',
            'slug' => 'new-consumption',
            'route' => 'specific.fishroom.consumption.store',
            'url' => '/consumption',
            'scope' => 'Specific',
            'description' => 'Access untuk menambah Consumption baru pada sistem. Access fitur ini hanya untuk user pada divisi Fishroom',
        ]);
        $apipatchconsumption = $patch->api()->create([
            'name' => 'Update Consumption',
            'slug' => 'update-consumption',
            'route' => 'specific.fishroom.consumption.update',
            'url' => '/consumption/{id}',
            'scope' => 'Specific',
            'description' => 'Access untuk memperbarui Consumption berdasarkan ID pada sistem. Access fitur ini hanya untuk Supervisor dan Fishroom.',
        ]);
        $apideleteconsumption = $delete->api()->create([
            'name' => 'Delete Consumption',
            'slug' => 'delete-consumption',
            'route' => 'specific.fishroom.consumption.delete',
            'url' => '/consumption/{id}',
            'scope' => 'Specific',
            'description' => 'Access untuk menghapus Consumption berdasarkan ID pada sistem. Access fitur ini hanya untuk supervisor',
        ]);

        $apihealthcheck = $get->api()->create([
            'name' => 'Access Health Check',
            'slug' => 'access-healthcheck',
            'route' => 'specific.healthcheck.index',
            'url' => '/healthchecks',
            'scope' => 'Specific',
            'description' => 'Access untuk memperoleh Health Check pada sistem. Access fitur ini hanya untuk Supervisor dan Veterinary.',
        ]);
        $apiposthealthcheck = $post->api()->create([
            'name' => 'New Health Check',
            'slug' => 'new-health-check',
            'route' => 'specific.veterinary.healthcheck.store',
            'url' => '/healthcheck',
            'scope' => 'Specific',
            'description' => 'Access untuk menambah Health Check baru pada sistem. Access fitur ini hanya untuk user pada divisi Veterinary.',
        ]);
        $apipatchhealthcheck = $patch->api()->create([
            'name' => 'Update Health Check',
            'slug' => 'update-health-check',
            'route' => 'specific.veterinary.healthcheck.update',
            'url' => '/healthcheck/{id}',
            'scope' => 'Specific',
            'description' => 'Access untuk memperbarui Health Check berdasarkan ID pada sistem. Access fitur ini hanya untuk Veterinary.',
        ]);
        $apideletehealthcheck = $delete->api()->create([
            'name' => 'Delete Health Check',
            'slug' => 'delete-health-check',
            'route' => 'specific.veterinary.healthcheck.delete',
            'url' => '/healthcheck/{id}',
            'scope' => 'Specific',
            'description' => 'Access untuk menghapus health Check berdasarkan ID pada sistem. Access fitur ini hanya untuk supervisor.',
        ]);

        $apiwaterqualities = $get->api()->create([
            'name' => 'Access Water Qualities',
            'slug' => 'access-water-qualities',
            'route' => 'specific.waterquality.index',
            'url' => '/waterqualities',
            'scope' => 'Specific',
            'description' => 'Access untuk memperoleh Water Quality pada sistem. Access fitur ini hanya untuk Supervisor dan Sustainable.',
        ]);
        $apipostwaterquality = $post->api()->create([
            'name' => 'New Water Quality',
            'slug' => 'new-water-quality',
            'route' => 'specific.sustainable.waterquality.store',
            'url' => '/waterquality',
            'scope' => 'Specific',
            'description' => 'Access untuk menambah Water Quality baru pada sistem. Access fitur ini hanya untuk user pada divisi Sustainable.',
        ]);
        $apipatchwaterquality = $patch->api()->create([
            'name' => 'Update Water Quality',
            'slug' => 'update-water-quality',
            'route' => 'specific.sustainable.waterquality.update',
            'url' => '/waterquality/{id}',
            'scope' => 'Specific',
            'description' => 'Access untuk memperbarui Water Quality berdasarkan ID pada sistem. Access fitur ini hanya untuk Sustainable.',
        ]);
        $apideletewaterquality = $delete->api()->create([
            'name' => 'Delete Water Quality',
            'slug' => 'delete-water-quality',
            'route' => 'specific.sustainable.waterquality.delete',
            'url' => '/waterquality/{id}',
            'scope' => 'Specific',
            'description' => 'Access untuk menghapus Water Quality berdasarkan ID pada sistem. Access fitur ini hanya untuk Supervisor.',
        ]);

        $apipoolreport = $get->api()->create([
            'name' => 'Access Pool Report',
            'slug' => 'access-pool-report',
            'route' => 'specific.pool.report.index',
            'url' => '/poolreports',
            'scope' => 'Specific',
            'description' => 'Access untuk memperoleh Pool Report pada sistem. Access fitur ini hanya untuk Supervisor dan Sustainable / Enrichment',
        ]);
        $apipostpoolreport = $post->api()->create([
            'name' => 'New Pool Report',
            'slug' => 'new-pool-report',
            'route' => 'specific.pool.report.store',
            'url' => '/poolreport',
            'scope' => 'Specific',
            'description' => 'Access untuk menambah Pool Report baru pada sistem. Access fitur ini hanya untuk Sustainable / Enrichment',
        ]);
        $apipatchpoolreport = $patch->api()->create([
            'name' => 'Update Pool Report',
            'slug' => 'update-pool-report',
            'route' => 'specific.pool.report.update',
            'url' => '/poolreport/{id}',
            'scope' => 'Specific',
            'description' => 'Access untuk memperbarui Pool Report berdasarkan ID pada sistem. Access fitur ini hanya untuk Sustainable / Enrichment',
        ]);
        $apideletepoolreport = $delete->api()->create([
            'name' => 'Delete Pool Report',
            'slug' => 'delete-pool-report',
            'route' => 'specific.pool.report.delete',
            'url' => '/poolreport/{id}',
            'scope' => 'Specific',
            'description' => 'Access untuk menghapus Pool Report berdasarkan ID pada sistem. Access fitur ini hanya untuk Supervisor dan Sustainable / Enrichment',
        ]);

        $apipoolplan = $get->api()->create([
            'name' => 'Access Pool Plan',
            'slug' => 'access-pool-plan',
            'route' => 'specific.pool.plan.index',
            'url' => '/poolplans',
            'scope' => 'Specific',
            'description' => 'Access untuk memperoleh Pool Plan pada sistem. Access fitur ini hanya untuk Supervisor dan Sustainable / Enrichment',
        ]);
        $apipostpoolplan = $post->api()->create([
            'name' => 'New Pool Plan',
            'slug' => 'new-pool-plan',
            'route' => 'specific.pool.plan.store',
            'url' => '/poolplan',
            'scope' => 'Specific',
            'description' => 'Access untuk menambah Pool Plan baru pada sistem. Access fitur ini hanya untuk Sustainable / Enrichment',
        ]);
        $apipatchpoolplan = $patch->api()->create([
            'name' => 'Update Pool Plan',
            'slug' => 'update-pool-plan',
            'route' => 'specific.pool.plan.update',
            'url' => '/poolplan/{id}',
            'scope' => 'Specific',
            'description' => 'Access untuk memperbarui Pool Plan berdasarkan ID pada sistem. Access fitur ini hanya untuk Sustainable / Enrichment',
        ]);
        $apideletepoolplan = $delete->api()->create([
            'name' => 'Delete Pool Plan',
            'slug' => 'delete-pool-plan',
            'route' => 'specific.pool.plan.delete',
            'url' => '/poolplan/{id}',
            'scope' => 'Specific',
            'description' => 'Access untuk menghapus Pool Plan berdasarkan ID pada sistem. Access fitur ini hanya untuk Supervisor dan Sustainable / Enrichment',
        ]);

        $apiaccessprogram = $get->api()->create([
            'name' => 'Access Program',
            'slug' => 'access-program',
            'route' => 'super.admin.program.index',
            'url' => '/programs',
            'scope' => 'Super Admin',
            'description' => 'Access untuk memperoleh semua Program inti yang tersedia pada sistem. Akses ke fitur ini hanya untuk Super Admin',
        ]);
        $apipostprogram = $post->api()->create([
            'name' => 'New Program',
            'slug' => 'new-program',
            'route' => 'super.admin.program.store',
            'url' => '/program',
            'scope' => 'Super Admin',
            'description' => 'Access untuk menambahkan program inti baru pada sistem. Akses ke fitur ini hanya untuk Super Admin',
        ]);
        $apipatchprogram = $patch->api()->create([
            'name' => 'Update Program',
            'slug' => 'update-program',
            'route' => 'super.admin.program.update',
            'url' => '/program/{id}',
            'scope' => 'Super Admin',
            'description' => 'Access untuk memperbarui program inti baru pada sistem berdasarkan parameter ID Program. Akses ke fitur ini hanya untuk Super Admin',
        ]);
        $apideleteprogram = $delete->api()->create([
            'name' => 'Delete Program',
            'slug' => 'delete-program',
            'route' => 'super.admin.program.delete',
            'url' => '/program/{id}',
            'scope' => 'Super Admin',
            'description' => 'Access untuk menghapus program inti baru pada sistem berdasarkan parameter ID Program. Akses ke fitur ini hanya untuk Super Admin',
        ]);

        $apiaccessprogramcategories = $get->api()->create([
            'name' => 'Access Program Categories',
            'slug' => 'access-program-categories',
            'route' => 'super.admin.program.category.index',
            'url' => '/programcategories',
            'scope' => 'Super Admin',
            'description' => 'Access untuk memperoleh semua Program Category yang tersedia pada sistem. Akses ke fitur ini hanya untuk Super Admin',
        ]);
        $apipostprogramcategory = $post->api()->create([
            'name' => 'New Program Category',
            'slug' => 'new-program-category',
            'route' => 'super.admin.program.category.store',
            'url' => '/programcategory',
            'scope' => 'Super Admin',
            'description' => 'Access untuk menambahkan Program Category inti baru pada sistem. Akses ke fitur ini hanya untuk Super Admin',
        ]);
        $apipatchprogramcategory = $patch->api()->create([
            'name' => 'Update Program Category',
            'slug' => 'update-program-category',
            'route' => 'super.admin.program.category.update',
            'url' => '/programcategory/{id}',
            'scope' => 'Super Admin',
            'description' => 'Access untuk memperbarui Program Category inti baru pada sistem berdasarkan parameter ID Program. Akses ke fitur ini hanya untuk Super Admin',
        ]);
        $apideleteprogramcategory = $delete->api()->create([
            'name' => 'Delete Program Category',
            'slug' => 'delete-program-category',
            'route' => 'super.admin.program.category.delete',
            'url' => '/programcategory/{id}',
            'scope' => 'Super Admin',
            'description' => 'Access untuk menghapus Program Category inti baru pada sistem berdasarkan parameter ID Program. Akses ke fitur ini hanya untuk Super Admin',
        ]);

        $apicontract = $get->api()->create([
            'name' => 'Access Contract User',
            'slug' => 'access-contract-user',
            'route' => 'user.contract.index',
            'url' => '/user/{id}/contract',
            'scope' => 'General',
            'description' => 'Access fitur untuk memperoleh informasi kontrak pengguna berdasarkan ID user. Akses fitur ini untuk seluruh user',
        ]);
        $apipostcontractuser = $post->api()->create([
            'name' => 'New User Contract',
            'slug' => 'new-user-contract',
            'route' => 'user.contract.store',
            'url' => '/user/{id}/contract',
            'scope' => 'Specific',
            'description' => 'Access fitur untuk membuat kontrak baru pada sistem berdasarkan ID user. Akses fitur ini hanya untuk Admin HR.',
        ]);
        $apipatchcontractuser = $patch->api()->create([
            'name' => 'Update User Contract',
            'slug' => 'update-user-contract',
            'route' => 'user.contract.update',
            'url' => '/user/contract/{id}',
            'scope' => 'Specific',
            'description' => 'Access untuk memperbarui kontrak user berdasarkan ID kontrak. Akses ke fitur ini hanya untuk Admin HR',
        ]);
        $apideletecontractuser = $delete->api()->create([
            'name' => 'Delete User Contract',
            'slug' => 'delete-user-contract',
            'route' => 'user.contract.delete',
            'url' => '/user/contract/{id}',
            'scope' => 'Specific',
            'description' => 'Access untuk menghapus kontrak user berdasarkan ID kontrak. Akses ke fitur ini hanya untuk Admin HR',
        ]);

        $apiuserdownloadpdfrequest = $post->api()->create([
            'name' => 'Request Download User PDF',
            'slug' => 'request-download-user-pdf',
            'route' => 'specific.request.download.pdf.user',
            'url' => '/download-pdf/user',
            'scope' => 'Specific',
            'description' => 'Access untuk meminta pengunduhan kontrak user dalam bentuk PDF. Akses ke fitur ini hanya untuk Admin HR dan Super Admin.',
        ]);
        $apiuserdownloadxlsxrequest = $post->api()->create([
            'name' => 'Request Download User XLSX',
            'slug' => 'request-download-user-xlsx',
            'route' => 'specific.request.download.xlsx.user',
            'url' => '/download-xlsx/user',
            'scope' => 'Specific',
            'description' => 'Access untuk meminta pengunduhan kontrak user dalam bentuk XLSX. Akses ke fitur ini hanya untuk Admin HR dan Super Admin.',
        ]);
        $apidownloadfile = $get->api()->create([
            'name' => 'Download File',
            'slug' => 'download-file',
            'route' => 'specific.download.file',
            'url' => '/download/ready/{id}',
            'scope' => 'Specific',
            'description' => 'Access untuk meminta file PDF dari sistem setelah proses request selesai. Akses ke fitur ini hanya untuk Admin HR dan Super Admin.',
        ]);
        $apiacessreadyfile = $delete->api()->create([
            'name' => 'Access File Ready',
            'slug' => 'access-file-ready',
            'route' => 'specific.request.download.ready',
            'url' => '/download/ready',
            'scope' => 'Specific',
            'description' => 'Access untuk menghapus file PDF dari sistem setelah proses request selesai. Akses ke fitur ini hanya untuk Admin HR dan Super Admin.',
        ]);

        $apiuseralldownloadpdf = $post->api()->create([
            'name' => 'Download All User PDF',
            'slug' => 'download-all-user-pdf',
            'route' => 'specific.request.download.pdf.user.all',
            'url' => '/download-pdf/users',
            'scope' => 'Specific',
            'description' => 'Access untuk mengunduh all data user dalam bentuk PDF. Akses ke fitur ini hanya untuk Admin HR dan Super Admin.',
        ]);
        $apiuseralldownloadxlsx = $post->api()->create([
            'name' => 'Download All User XLSX',
            'slug' => 'download-all-user-xlsx',
            'route' => 'specific.request.download.xlsx.user.all',
            'url' => '/download-xlsx/users',
            'scope' => 'Specific',
            'description' => 'Access untuk mengunduh all data user dalam bentuk XLSX. Akses ke fitur ini hanya untuk Admin HR dan Super Admin.',
        ]);

        $apischeduledownloadxlsx = $post->api()->create([
            'name' => 'Download Schedule XLSX',
            'slug' => 'download-schedule-xlsx',
            'route' => 'specific.request.download.xlsx.schedule',
            'url' => '/download-xlsx/schedule',
            'scope' => 'Specific',
            'description' => 'Access untuk mengunduh schedule fixed dalam bentuk XLSX. Akses ke fitur ini hanya untuk Admin HR dan Super Admin.',
        ]);
        $apischeduledownloadpdf = $post->api()->create([
            'name' => 'Download Schedule PDF',
            'slug' => 'download-schedule-pdf',
            'route' => 'specific.request.download.pdf.schedule',
            'url' => '/download-pdf/schedule',
            'scope' => 'Specific',
            'description' => 'Access untuk mengunduh schedule fixed dalam bentuk PDF. Akses ke fitur ini hanya untuk Admin HR dan Super Admin.',
        ]);

        $apieffectivescheduledownloadxlsx = $post->api()->create([
            'name' => 'Download Effective Schedule XLSX',
            'slug' => 'download-effective-schedule-xlsx',
            'route' => 'specific.request.download.xlsx.schedule.effective',
            'url' => '/download-xlsx/effective-schedule',
            'scope' => 'Specific',
            'description' => 'Access untuk mengunduh effective schedule dalam bentuk XLSX. Akses ke fitur ini hanya untuk Admin HR dan Super Admin.',
        ]);
        $apieffectivescheduledownloadpdf = $post->api()->create([
            'name' => 'Download Effective Schedule PDF',
            'slug' => 'download-effective-schedule-pdf',
            'route' => 'specific.request.download.pdf.schedule.effective',
            'url' => '/download-pdf/effective-schedule',
            'scope' => 'Specific',
            'description' => 'Access untuk mengunduh effective schedule dalam bentuk PDF. Akses ke fitur ini hanya untuk Admin HR dan Super Admin.',
        ]);

        $apirescheduledownloadxlsx = $post->api()->create([
            'name' => 'Download Reschedule XLSX',
            'slug' => 'download-reschedule-xlsx',
            'route' => 'specific.request.download.xlsx.reschedule',
            'url' => '/download-xlsx/reschedule',
            'scope' => 'Specific',
            'description' => 'Access untuk mengunduh reschedule dalam bentuk XLSX. Akses ke fitur ini hanya untuk Admin HR dan Super Admin.',
        ]);
        $apirescheduledownloadpdf = $post->api()->create([
            'name' => 'Download Reschedule PDF',
            'slug' => 'download-reschedule-pdf',
            'route' => 'specific.request.download.pdf.reschedule',
            'url' => '/download-pdf/reschedule',
            'scope' => 'Specific',
            'description' => 'Access untuk mengunduh reschedule dalam bentuk PDF. Akses ke fitur ini hanya untuk Admin HR dan Super Admin.',
        ]);

        $apiabsencedownloadxlsx = $post->api()->create([
            'name' => 'Download Absence XLSX',
            'slug' => 'download-absence-xlsx',
            'route' => 'specific.request.download.xlsx.absence',
            'url' => '/download-xlsx/absence',
            'scope' => 'Specific',
            'description' => 'Access untuk mengunduh absence dalam bentuk XLSX. Akses ke fitur ini hanya untuk Admin HR dan Super Admin.',
        ]);
        $apiabsencedownloadpdf = $post->api()->create([
            'name' => 'Download Absence PDF',
            'slug' => 'download-absence-pdf',
            'route' => 'specific.request.download.pdf.absence',
            'url' => '/download-pdf/absence',
            'scope' => 'Specific',
            'description' => 'Access untuk mengunduh absence dalam bentuk PDF. Akses ke fitur ini hanya untuk Admin HR dan Super Admin.',
        ]);

        $apipresencedownloadxlsx = $post->api()->create([
            'name' => 'Download Presence XLSX',
            'slug' => 'download-presence-xlsx',
            'route' => 'specific.request.download.xlsx.presence',
            'url' => '/download-xlsx/presence',
            'scope' => 'Specific',
            'description' => 'Access untuk mengunduh presence dalam bentuk XLSX. Akses ke fitur ini hanya untuk Admin HR dan Super Admin.',
        ]);
        $apipresencedownloadpdf = $post->api()->create([
            'name' => 'Download Presence PDF',
            'slug' => 'download-presence-pdf',
            'route' => 'specific.request.download.pdf.presence',
            'url' => '/download-pdf/presence',
            'scope' => 'Specific',
            'description' => 'Access untuk mengunduh presence dalam bentuk PDF. Akses ke fitur ini hanya untuk Admin HR dan Super Admin.',
        ]);
        $apipresenceupload = $post->api()->create([
            'name' => 'Upload Presence',
            'slug' => 'upload-presence',
            'route' => 'specific.request.upload.presence',
            'url' => '/upload/presence',
            'scope' => 'Specific',
            'description' => 'Access untuk mengunggah presence. Akses ke fitur ini hanya untuk Admin HR dan Super Admin.',
        ]);
        $apitempletepresencedownloadxlsx = $post->api()->create([
            'name' => 'Download Templete Presence XLSX',
            'slug' => 'download-templete-presence-xlsx',
            'route' => 'specific.request.download.xlsx.templete.presence',
            'url' => '/download-xlsx/templete-presence',
            'scope' => 'Specific',
            'description' => 'Access untuk mengunduh templete presence dalam bentuk XLSX. Akses ke fitur ini hanya untuk Admin HR dan Super Admin.',
        ]);

        $apiaccesscontracts = $get->api()->create([
            'name' => 'Access Contract',
            'slug' => 'access-contract',
            'route' => 'super.admin.contract.index',
            'url' => '/contracts',
            'scope' => 'Super Admin',
            'description' => 'Access untuk memperoleh semua Program Contract yang tersedia pada sistem. Akses ke fitur ini hanya untuk Super Admin',
        ]);
        $apipostcontract = $post->api()->create([
            'name' => 'New Contract',
            'slug' => 'new-contract',
            'route' => 'super.admin.contract.store',
            'url' => '/contract',
            'scope' => 'Super Admin',
            'description' => 'Access untuk menambahkan Contract baru pada sistem. Akses ke fitur ini hanya untuk Super Admin',
        ]);
        $apipatchcontract = $patch->api()->create([
            'name' => 'Update Contract',
            'slug' => 'update-contract',
            'route' => 'super.admin.contract.update',
            'url' => '/contract/{id}',
            'scope' => 'Super Admin',
            'description' => 'Access untuk memperbarui Contract pada sistem berdasarkan parameter ID Contract. Akses ke fitur ini hanya untuk Super Admin',
        ]);
        $apideletecontract = $delete->api()->create([
            'name' => 'Delete Contract',
            'slug' => 'delete-contract',
            'route' => 'super.admin.contract.delete',
            'url' => '/contract/{id}',
            'scope' => 'Super Admin',
            'description' => 'Access untuk menghapus Contract pada sistem berdasarkan parameter ID Contract. Akses ke fitur ini hanya untuk Super Admin',
        ]);

        $apiaccessorder = $get->api()->create([
            'name' => 'Access Order',
            'slug' => 'access-order',
            'route' => 'specific.order.index',
            'url' => '/orders',
            'scope' => 'Specific',
            'description' => 'Access untuk memperoleh semua Order yang tersedia pada sistem. Akses ke fitur ini hanya untuk Supervisor dan Head of Division',
        ]);
        $apipostorder = $post->api()->create([
            'name' => 'New Order',
            'slug' => 'new-order',
            'route' => 'specific.order.store',
            'url' => '/order',
            'scope' => 'Specific',
            'description' => 'Access untuk menambahkan Order baru pada sistem. Akses ke fitur ini hanya untuk Head of Division',
        ]);
        $apipatchorder = $patch->api()->create([
            'name' => 'Update Order',
            'slug' => 'update-order',
            'route' => 'specific.order.update',
            'url' => '/order/{id}',
            'scope' => 'Specific',
            'description' => 'Access untuk memperbarui Order pada sistem berdasarkan parameter ID Order. Akses ke fitur ini hanya untuk Supervisor.',
        ]);
        $apideleteorder = $delete->api()->create([
            'name' => 'Delete Order',
            'slug' => 'delete-order',
            'route' => 'specific.order.destroy',
            'url' => '/order/{id}',
            'scope' => 'Specific',
            'description' => 'Access untuk menghapus Order pada sistem berdasarkan parameter ID Order. Akses ke fitur ini hanya untuk Supervisor.',
        ]);
        $apiorderapprove = $post->api()->create([
            'name' => 'Approve Order',
            'slug' => 'approve-order',
            'route' => 'specific.purchase.order.approve',
            'url' => '/orderapprove',
            'scope' => 'Specific',
            'description' => 'Access untuk approve Purchase Order pada sistem. Akses ke fitur ini hanya untuk Supervisor.',
        ]);
        $apiarriveorderapprove = $patch->api()->create([
            'name' => 'Approve Arrive Order',
            'slug' => 'approve-arrive-order',
            'route' => 'specific.arrive.approve',
            'url' => '/arrive/{id}/approve',
            'scope' => 'Specific',
            'description' => 'Access untuk approve Arrive pada sistem. Akses ke fitur ini hanya untuk Supervisor.',
        ]);

        $apiaccessarrives = $get->api()->create([
            'name' => 'Access Arrives',
            'slug' => 'access-arrives',
            'route' => 'specific.arrive.index',
            'url' => '/arrives',
            'scope' => 'Specific',
            'description' => 'Access untuk memperoleh semua Arrive yang tersedia pada sistem. Akses ke fitur ini hanya untuk Supervisor dan Admin Inventory',
        ]);
        $apiaccessapprovedorders = $get->api()->create([
            'name' => 'Access Approved Orders',
            'slug' => 'access-approved-orders',
            'route' => 'specific.purchase.order.approved.index',
            'url' => '/orderapprove',
            'scope' => 'Specific',
            'description' => 'Access untuk memperoleh approve Purchase Order pada sistem. Akses ke fitur ini hanya untuk Admin Inventory',
        ]);
        $apipostarrive = $post->api()->create([
            'name' => 'New Arrive',
            'slug' => 'new-arrive',
            'route' => 'specific.arrive.store',
            'url' => '/arrive',
            'scope' => 'Specific',
            'description' => 'Access untuk menambahkan Arrive baru pada sistem. Akses ke fitur ini hanya untuk Admin Inventory',
        ]);
        $apipatcharrive = $patch->api()->create([
            'name' => 'Update Arrive',
            'slug' => 'update-arrive',
            'route' => 'specific.arrive.update',
            'url' => '/arrive/{id}',
            'scope' => 'Specific',
            'description' => 'Access untuk memperbarui Arrive pada sistem berdasarkan parameter ID Arrive. Akses ke fitur ini hanya untuk Admin Inventory',
        ]);



        $apiaccessnotification = $get->api()->create([
            'name' => 'Access Notifications',
            'slug' => 'access-notifications',
            'route' => 'general.notification.index',
            'url' => '/notifications',
            'scope' => 'General',
            'description' => 'Access untuk memperoleh semua Notification yang tersedia pada sistem. Akses ke fitur ini hanya untuk Supervisor dan Head of Division',
        ]);
        $apipostnotification = $post->api()->create([
            'name' => 'New Notification',
            'slug' => 'new-notification',
            'route' => 'specific.notification.store',
            'url' => '/notification',
            'scope' => 'Specific',
            'description' => 'Access untuk menambahkan Notification baru pada sistem. Akses ke fitur ini hanya untuk Super Admin, HRD dan Head of Division',
        ]);
        $apipatchnotification = $patch->api()->create([
            'name' => 'Update Notification',
            'slug' => 'update-notification',
            'route' => 'specific.notification.update',
            'url' => '/notification/{id}',
            'scope' => 'Specific',
            'description' => 'Access untuk memperbarui Notification pada sistem berdasarkan parameter ID Notification. Akses ke fitur ini hanya untuk Super Admin, HRD dan Head of Division',
        ]);
        $apideletenotification = $delete->api()->create([
            'name' => 'Delete Notification',
            'slug' => 'delete-notification',
            'route' => 'specific.notification.delete',
            'url' => '/notification/{id}',
            'scope' => 'Specific',
            'description' => 'Access untuk menghapus Notification pada sistem berdasarkan parameter ID Notification. Akses ke fitur ini hanya untuk Super Admin, HRD dan Head of Division',
        ]);
        $apipatchnotificationread = $post->api()->create([
            'name' => 'Read Notification',
            'slug' => 'read-notification',
            'route' => 'specific.notification.read',
            'url' => '/notification/read',
            'scope' => 'General',
            'description' => 'Access untuk menandai Notification telah dibaca berdasarkan parameter ID Notification. Akses ke fitur ini untuk semua user',
        ]);
        $apiaccessunnotification = $get->api()->create([
            'name' => 'Access Unread Notifications',
            'slug' => 'access-unread-notifications',
            'route' => 'general.notification.index.unread',
            'url' => '/notification/unread/{id}',
            'scope' => 'General',
            'description' => 'Access untuk memperoleh semua Notification yang belum dibaca oleh user berdasarkan ID User. Akses ke fitur ini hanya untuk seluruh user. Notifikasi pada fitur ini ditampilkan di pojok kanan atas (ikon lonceng notifikasi).',
        ]);

        $apiaccessmamalreport = $get->api()->create([
            'name' => 'Access Mammal Reports',
            'slug' => 'access-mammal-reports',
            'route' => 'specific.mammal.report.index',
            'url' => '/mammalreports',
            'scope' => 'Specific',
            'description' => 'Access untuk memperoleh semua laporan Mammal yang tersedia pada sistem. Akses ke fitur ini hanya untuk Supervisor dan Divisi AWF',
        ]);
        $apipostmamalreport = $post->api()->create([
            'name' => 'New Mammal Report',
            'slug' => 'new-mammal-report',
            'route' => 'specific.mammal.report.store',
            'url' => '/mammalreport',
            'scope' => 'Specific',
            'description' => 'Access untuk menambahkan laporan Mammal baru pada sistem. Akses ke fitur ini hanya Head of AWF ( TRAINER ) dan Staff AWF.',
        ]);
        $apipatchmamalreport = $patch->api()->create([
            'name' => 'Update Mammal Report',
            'slug' => 'update-mammal-report',
            'route' => 'specific.mammal.report.update',
            'url' => '/mammalreport/{id}',
            'scope' => 'Specific',
            'description' => 'Access untuk memperbarui laporan Mammal pada sistem berdasarkan parameter ID Mammal report. Akses ke fitur ini hanya Head of AWF ( TRAINER ) dan Staff AWF.',
        ]);
        $apideletemamalreport = $delete->api()->create([
            'name' => 'Delete Mammal Report',
            'slug' => 'delete-mammal-report',
            'route' => 'specific.mammal.report.delete',
            'url' => '/mammalreport/{id}',
            'scope' => 'Specific',
            'description' => 'Access untuk menghapus laporan Mammal pada sistem berdasarkan parameter ID Mammal report. Akses ke fitur ini hanya Head of AWF ( TRAINER ) dan Staff AWF.',
        ]);
        $apipostmamalreportvet = $post->api()->create([
            'name' => 'New Mammal Report Veterinary',
            'slug' => 'new-mammal-report-veterinary',
            'route' => 'specific.mammal.report.vet.store',
            'url' => '/mammalreport/{id}/vet',
            'scope' => 'Specific',
            'description' => 'Access untuk menambahkan laporan Mammal Veterinary baru pada sistem. Akses ke fitur ini hanya Veterinary.',
        ]);
        $apipatchmamalreportvet = $patch->api()->create([
            'name' => 'Update Mammal Report Veterinary',
            'slug' => 'update-mammal-report-veterinary',
            'route' => 'specific.mammal.report.vet.update',
            'url' => '/mammalreport/{id}/vet',
            'scope' => 'Specific',
            'description' => 'Access untuk memperbarui laporan Mammal Veterinary pada sistem berdasarkan parameter ID Mammal report. Akses ke fitur ini hanya Veterinary.',
        ]);

        $apiaccessdiet = $get->api()->create([
            'name' => 'Access Diets',
            'slug' => 'access-diets',
            'route' => 'specific.diet.index',
            'url' => '/diets',
            'scope' => 'Specific',
            'description' => 'Access untuk memperoleh semua laporan Diet yang tersedia pada sistem. Akses ke fitur ini hanya untuk Supervisor Head of AWF, Fishroom dan Veterinary',
        ]);
        $apipostdiet = $post->api()->create([
            'name' => 'New Diet Report',
            'slug' => 'new-diet-report',
            'route' => 'specific.diet.store',
            'url' => '/diet',
            'scope' => 'Specific',
            'description' => 'Access untuk menambahkan laporan Diet baru pada sistem. Akses ke fitur ini hanya Fishroom',
        ]);
        $apipatchdiet = $patch->api()->create([
            'name' => 'Update Diet Report',
            'slug' => 'update-diet-report',
            'route' => 'specific.diet.update',
            'url' => '/diet/{id}',
            'scope' => 'Specific',
            'description' => 'Access untuk memperbarui laporan Diet pada sistem berdasarkan parameter ID Diet. Akses ke fitur ini hanya untuk Fishroom',
        ]);
        $apideletediet = $delete->api()->create([
            'name' => 'Delete Diet Report',
            'slug' => 'delete-diet-report',
            'route' => 'specific.diet.destroy',
            'url' => '/diet/{id}',
            'scope' => 'Specific',
            'description' => 'Access untuk menghapus laporan Diet pada sistem berdasarkan parameter ID Diet. Akses ke fitur ini hanya untuk Fishroom',
        ]);
        $apipatchdietapprove = $patch->api()->create([
            'name' => 'Approve Diet Report',
            'slug' => 'approve-diet-report',
            'route' => 'specific.diet.approve',
            'url' => '/diet/{id}/approve',
            'scope' => 'Specific',
            'description' => 'Access untuk memperbarui approve laporan Diet pada sistem berdasarkan parameter ID Diet. Akses ke fitur ini hanya untuk Veterinary',
        ]);
        $apipatchdietexecute = $patch->api()->create([
            'name' => 'Execute Diet Report',
            'slug' => 'execute-diet-report',
            'route' => 'specific.diet.execute',
            'url' => '/diet/{id}/execute',
            'scope' => 'Specific',
            'description' => 'Access untuk memperbarui execute laporan Diet pada sistem berdasarkan parameter ID Diet. Akses ke fitur ini hanya untuk Head of AWF',
        ]);

        $apiaccpool = $get->api()->create([
            'name' => 'Access Pools',
            'slug' => 'access-pools',
            'route' => 'super.admin.pool.index',
            'url' => '/pools',
            'scope' => 'Super Admin',
            'description' => 'Access untuk memperoleh semua pool yang tersedia pada sistem. Akses ke fitur ini hanya untuk Super Admin',
        ]);
        $apipostpool = $post->api()->create([
            'name' => 'New Mammal Pool',
            'slug' => 'new-mammal-pool',
            'route' => 'super.admin.pool.store',
            'url' => '/pool',
            'scope' => 'Super Admin',
            'description' => 'Access untuk menambahkan pool baru pada sistem. Akses ke fitur ini hanya untuk Super Admin',
        ]);
        $apipatchpool = $patch->api()->create([
            'name' => 'Update Mammal Pool',
            'slug' => 'update-mammal-pool',
            'route' => 'super.admin.pool.update',
            'url' => '/pool/{id}',
            'scope' => 'Super Admin',
            'description' => 'Access untuk memperbarui pool pada sistem berdasarkan parameter ID pool. Akses ke fitur ini hanya untuk Super Admin',
        ]);
        $apideletepool = $delete->api()->create([
            'name' => 'Delete Mammal Pool',
            'slug' => 'delete-mammal-pool',
            'route' => 'super.admin.pool.delete',
            'url' => '/pool/{id}',
            'scope' => 'Super Admin',
            'description' => 'Access untuk menghapus pool pada sistem berdasarkan parameter ID Mammal. Akses ke fitur ini hanya untuk Super Admin',
        ]);

        $apiaccessworkorder = $get->api()->create([
            'name' => 'Access Work Orders',
            'slug' => 'access-work-orders',
            'route' => 'specific.work.order.index',
            'url' => '/workorders',
            'scope' => 'Specific',
            'description' => 'Access untuk memperoleh semua Work Order yang tersedia pada sistem. Akses ke fitur ini hanya untuk Supervisor, Super Admin dan Head of Division',
        ]);
        $apipostworkorder = $post->api()->create([
            'name' => 'New Work Order',
            'slug' => 'new-work-order',
            'route' => 'specific.work.order.store',
            'url' => '/workorder',
            'scope' => 'Specific',
            'description' => 'Access untuk menambahkan Work Order baru pada sistem. Akses ke fitur ini hanya untuk Head of Division',
        ]);
        $apipatchworkorder = $patch->api()->create([
            'name' => 'Update-work-order',
            'slug' => 'update-work-order',
            'route' => 'specific.work.order.update',
            'url' => '/workorder/{id}',
            'scope' => 'Specific',
            'description' => 'Access untuk memperbarui Work Order pada sistem berdasarkan parameter ID Work Order. Akses ke fitur ini hanya untuk Head of Division',
        ]);
        $apiconfirmworkorder = $patch->api()->create([
            'name' => 'Confirm Work Order',
            'slug' => 'confirm-work-order',
            'route' => 'specific.work.order.confirm',
            'url' => '/workorder/{id}/confirm',
            'scope' => 'Specific',
            'description' => 'Access untuk mengkonfirmasi Work Order pada sistem berdasarkan parameter ID work order. Akses ke fitur ini hanya untuk Supervisor',
        ]);
        $apideleteworkorder = $delete->api()->create([
            'name' => 'Delete Work Order',
            'slug' => 'delete-work-order',
            'route' => 'specific.work.order.delete',
            'url' => '/workorder/{id}',
            'scope' => 'Specific',
            'description' => 'Access untuk menghapus Work Order pada sistem berdasarkan parameter ID Work Order. Akses ke fitur ini hanya untuk Supervisor dan Head of Division',
        ]);

        $apiaccessmamal = $get->api()->create([
            'name' => 'Access Mammals',
            'slug' => 'access-mamals',
            'route' => 'super.admin.mamal.index',
            'url' => '/mammals',
            'scope' => 'Super Admin',
            'description' => 'Access untuk memperoleh semua mammal yang tersedia pada sistem. Akses ke fitur ini hanya untuk Super Admin',
        ]);
        $apipostmamal = $post->api()->create([
            'name' => 'New Mammal',
            'slug' => 'new-mammal',
            'route' => 'super.admin.mamal.store',
            'url' => '/mammal',
            'scope' => 'Super Admin',
            'description' => 'Access untuk menambahkan mammal baru pada sistem. Akses ke fitur ini hanya untuk Super Admin',
        ]);
        $apipatchmamal = $patch->api()->create([
            'name' => 'Update Mammal',
            'slug' => 'update-mammal',
            'route' => 'super.admin.mamal.update',
            'url' => '/mammal/{id}',
            'scope' => 'Super Admin',
            'description' => 'Access untuk memperbarui mammal berdasarkan parameter ID mammal. Akses ke fitur ini hanya untuk Super Admin',
        ]);
        $apideletemamal = $delete->api()->create([
            'name' => 'Delete Mammal',
            'slug' => 'delete-mammal',
            'route' => 'super.admin.mamal.delete',
            'url' => '/mammal/{id}',
            'scope' => 'Super Admin',
            'description' => 'Access untuk menghapus mammal berdasarkan parameter ID mammal. Akses ke fitur ini hanya untuk Super Admin',
        ]);

        $apiaccessitem = $get->api()->create([
            'name' => 'Access Item',
            'slug' => 'access-item',
            'route' => 'general.item.index',
            'url' => '/items',
            'scope' => 'General',
            'description' => 'Access untuk memperoleh data area pada sistem. Access fitur ini hanya untuk Super Admin. Area digunakan untuk pemilihan opsi area untuk divisi Secuirty',
        ]);
        $apipostitem = $post->api()->create([
            'name' => 'New Item',
            'slug' => 'new-item',
            'route' => 'specific.item.store',
            'url' => '/item',
            'scope' => 'Specific',
            'description' => 'Access untuk menambahkan item baru pada sistem. Access fitur ini hanya untuk User level 3 dengan jabatan Head of Division.',
        ]);
        $apipatchitem = $patch->api()->create([
            'name' => 'Update Item',
            'slug' => 'update-item',
            'route' => 'specific.item.update',
            'url' => '/item/{id}',
            'scope' => 'Specific',
            'description' => 'Access untuk memperbarui informasi item pada sistem berdasarkan ID. Access fitur ini hanya untuk User level 3 dengan jabatan Head of Division.',
        ]);
        $apideleteitem = $delete->api()->create([
            'name' => 'Delete Item',
            'slug' => 'delete-item',
            'route' => 'specific.item.delete',
            'url' => '/item/{id}',
            'scope' => 'Specific',
            'description' => 'Access untuk menghapus item pada sistem berdasarkan ID. Access fitur ini hanya untuk User level 3 dengan jabatan Head of Division.',
        ]);

        $apiaccesscontrol = $get->api()->create([
            'name' => 'Access Control Report',
            'slug' => 'access-control-report',
            'route' => 'specific.control.index',
            'url' => '/controls',
            'scope' => 'Specific',
            'description' => 'Access fitur untuk melihat contol report. Akses fitur ini untuk seluruh user level 2 dan level 3 yang memiliki report control.',
        ]);
        $apiaccesscontrolbasic = $get->api()->create([
            'name' => 'Access Control Report Now',
            'slug' => 'access-control-report-now',
            'route' => 'specific.control.show',
            'url' => '/control/{basic}',
            'scope' => 'Specific',
            'description' => 'Access fitur untuk melihat contol report berdasarkan ID Basic Information. Akses fitur ini untuk level 3 yang memiliki report control.',
        ]);
        $apipostcontrol = $post->api()->create([
            'name' => 'New Control Report',
            'slug' => 'new-control-report',
            'route' => 'specific.control.store',
            'url' => '/control',
            'scope' => 'Specific',
            'description' => 'Access fitur untuk membuat contol report baru pada sistem. Akses fitur ini hanya untuk user level 3 yang memiliki report control.',
        ]);
        $apipatchcontrol = $patch->api()->create([
            'name' => 'Update Control Report',
            'slug' => 'update-control-report',
            'route' => 'specific.control.update',
            'url' => '/control/{id}',
            'scope' => 'Specific',
            'description' => 'Access untuk memperbarui control report berdasarkan ID control report. Akses ke fitur ini hanya untuk user level 3 yang memiliki report control.',
        ]);
        $apideletecontrol = $delete->api()->create([
            'name' => 'Delete Control Report',
            'slug' => 'delete-control-report',
            'route' => 'specific.control.delete',
            'url' => '/control/{id}',
            'scope' => 'Specific',
            'description' => 'Access untuk menghapus control report berdasarkan ID control report. Akses ke fitur ini hanya untuk user level 3 yang memiliki report control.',
        ]);
        $apiaccesscontroldetail = $get->api()->create([
            'name' => 'Access Control Report Detail',
            'slug' => 'access-control-report-detail',
            'route' => 'specific.control.show.detail',
            'url' => '/control/result/{id}',
            'scope' => 'Specific',
            'description' => 'Access fitur untuk melihat detail contol report. Akses fitur ini untuk seluruh user level 2 dan level 3 yang memiliki report control.',
        ]);
        $apipatchcontroldone = $patch->api()->create([
            'name' => 'Done Control Report',
            'slug' => 'done-control-report',
            'route' => 'specific.control.done',
            'url' => '/control/acknowledged/{id}',
            'scope' => 'Specific',
            'description' => 'Access untuk menandai control report berdasarkan ID control report sebagai selesai atau diketahui oleh supervisor. Akses ke fitur ini hanya untuk user level 2.',
        ]);
        $apipostcontrolapprove = $post->api()->create([
            'name' => 'Approve Control Report',
            'slug' => 'approve-control-report',
            'route' => 'specific.control.approve',
            'url' => '/control/approve/{sheet}',
            'scope' => 'Specific',
            'description' => 'Access untuk menyetujui (approve) Control Report berdasarkan ID Sheet. Akses ke fitur ini hanya untuk Head of masing-masing divisi level 3, kecuali security.',
        ]);
        $apiopeninggears = $get->api()->create([
            'name' => 'Access Opening Gear Checks',
            'slug' => 'access-opening-gear-checks',
            'route' => 'specific.opening.gear.index',
            'url' => '/opengearchecks',
            'scope' => 'Specific',
            'description' => 'Access fitur untuk memperoleh Opening Gear Check. Akses fitur ini hanya untuk divisi Multimedia dan Supervisor.',
        ]);
        $apipostopeninggear = $post->api()->create([
            'name' => 'New Opening Gear Check',
            'slug' => 'new-opening-gear-check',
            'route' => 'specific.opening.gear.store',
            'url' => '/opengearcheck',
            'scope' => 'Specific',
            'description' => 'Access fitur untuk membuat Opening Gear Check baru. Akses fitur ini hanya untuk divisi Multimedia.',
        ]);
        $apipatchopeninggear = $patch->api()->create([
            'name' => 'Update Opening Gear Check',
            'slug' => 'update-opening-gear-check',
            'route' => 'specific.opening.gear.update',
            'url' => '/opengearcheck/{id}',
            'scope' => 'Specific',
            'description' => 'Access untuk memperbarui Opening Gear Check berdasarkan ID. Akses ke fitur ini hanya untuk divisi Multimedia.',
        ]);
        $apideleteopeninggear = $delete->api()->create([
            'name' => 'Delete Opening Gear Check',
            'slug' => 'delete-opening-gear-check',
            'route' => 'specific.opening.gear.delete',
            'url' => '/opengearcheck/{id}',
            'scope' => 'Specific',
            'description' => 'Access untuk menghapus Opening Gear Check berdasarkan ID. Akses ke fitur ini hanya untuk divisi Multimedia.',
        ]);
        $apipostopeninggearapproval = $post->api()->create([
            'name' => 'Approve Opening Gear Check',
            'slug' => 'approve-opening-gear-check',
            'route' => 'specific.opening.gear.approval',
            'url' => '/opengearcheck/approval/{id}',
            'scope' => 'Specific',
            'description' => 'Access untuk menyetujui (approve) Opening Gear Check berdasarkan ID. Akses ke fitur ini hanya untuk Head of Multimedia.',
        ]);
        $apipatchopeninggearacknowledged = $patch->api()->create([
            'name' => 'Acknowledged Opening Gear Check',
            'slug' => 'acknowledged-opening-gear-check',
            'route' => 'specific.opening.gear.acknowledged',
            'url' => '/opengearcheck/acknowledged/{id}',
            'scope' => 'Specific',
            'description' => 'Access untuk menandai Opening Gear Check sebagai mengetahui berdasarkan ID. Akses ke fitur ini hanya untuk Supervisor.',
        ]);
        $apiclosinggears = $get->api()->create([
            'name' => 'Access Closing Gear Checks',
            'slug' => 'access-closing-gear-checks',
            'route' => 'specific.closing.gear.index',
            'url' => '/closegearchecks',
            'scope' => 'Specific',
            'description' => 'Access fitur untuk memperoleh Closing Gear Check. Akses fitur ini hanya untuk divisi Multimedia dan Supervisor.',
        ]);
        $apipostclosinggear = $post->api()->create([
            'name' => 'New Closing Gear Check',
            'slug' => 'new-closing-gear-check',
            'route' => 'specific.closing.gear.store',
            'url' => '/closegearcheck',
            'scope' => 'Specific',
            'description' => 'Access fitur untuk membuat Closing Gear Check baru. Akses fitur ini hanya untuk divisi Multimedia.',
        ]);
        $apipatchclosinggear = $patch->api()->create([
            'name' => 'Update Closing Gear Check',
            'slug' => 'update-closing-gear-check',
            'route' => 'specific.closing.gear.update',
            'url' => '/closegearcheck/{id}',
            'scope' => 'Specific',
            'description' => 'Access untuk memperbarui Closing Gear Check berdasarkan ID. Akses ke fitur ini hanya untuk divisi Multimedia.',
        ]);
        $apideleteclosinggear = $delete->api()->create([
            'name' => 'Delete Closing Gear Check',
            'slug' => 'delete-closing-gear-check',
            'route' => 'specific.closing.gear.delete',
            'url' => '/closegearcheck/{id}',
            'scope' => 'Specific',
            'description' => 'Access untuk menghapus Closing Gear Check berdasarkan ID. Akses ke fitur ini hanya untuk divisi Multimedia.',
        ]);
        $apipostclosinggearapproval = $post->api()->create([
            'name' => 'Approve Closing Gear Check',
            'slug' => 'approve-closing-gear-check',
            'route' => 'specific.closing.gear.approval',
            'url' => '/closegearcheck/approval/{id}',
            'scope' => 'Specific',
            'description' => 'Access untuk menyetujui (approve) Closing Gear Check berdasarkan ID. Akses ke fitur ini hanya untuk Head of Multimedia.',
        ]);
        $apipatchclosinggearacknowledged = $patch->api()->create([
            'name' => 'Acknowledged Closing Gear Check',
            'slug' => 'acknowledged-closing-gear-check',
            'route' => 'specific.closing.gear.acknowledged',
            'url' => '/closegearcheck/acknowledged/{id}',
            'scope' => 'Specific',
            'description' => 'Access untuk menandai Closing Gear Check sebagai mengetahui berdasarkan ID. Akses ke fitur ini hanya untuk Supervisor.',
        ]);
        $apiaccesscbc = $get->api()->create([
            'name' => 'Access CBC',
            'slug' => 'access-cbc',
            'route' => 'specific.cbc.index',
            'url' => '/cbcs',
            'scope' => 'Specific',
            'description' => 'Access untuk memperoleh CBC. Akses fitur ini hanya untuk Super Admin, Supervisor, Head of AWF dan Veterinary.',
        ]);
        $apipostcbc = $post->api()->create([
            'name' => 'New CBC',
            'slug' => 'new-cbc',
            'route' => 'specific.cbc.store',
            'url' => '/cbs',
            'scope' => 'Specific',
            'description' => 'Access untuk membuat CBC. Akses fitur ini hanya untuk Veterinary.',
        ]);
        $apipatchcbc = $patch->api()->create([
            'name' => 'Update CBC',
            'slug' => 'update-cbc',
            'route' => 'specific.cbc.update',
            'url' => '/cbs/{id}',
            'scope' => 'Specific',
            'description' => 'Access untuk memperbarui CBC berdasarkan ID. Akses fitur ini hanya untuk Veterinary.',
        ]);
        $apideletecbc = $delete->api()->create([
            'name' => 'Delete CBC',
            'slug' => 'delete-cbc',
            'route' => 'specific.cbc.delete',
            'url' => '/cbs/{id}',
            'scope' => 'Specific',
            'description' => 'Access untuk menghapus CBC berdasarkan ID. Akses fitur ini hanya untuk Veterinary.',
        ]);
        $apipostcbcapproval = $post->api()->create([
            'name' => 'Approve CBC',
            'slug' => 'approve-cbc',
            'route' => 'specific.cbc.approval',
            'url' => '/cbs/approval/{id}',
            'scope' => 'Specific',
            'description' => 'Access untuk menyetujui CBC. Akses fitur ini hanya untuk Head of AWF.',
        ]);
        $apipatchcbcacknowledged = $patch->api()->create([
            'name' => 'Acknowledge CBC',
            'slug' => 'acknowledge-cbc',
            'route' => 'specific.cbc.acknowledged',
            'url' => '/cbs/acknowledged/{id}',
            'scope' => 'Specific',
            'description' => 'Access untuk menandai CBC telah diketahui. Akses fitur ini hanya untuk Supervisor.',
        ]);
        $apiaccesschimestry = $get->api()->create([
            'name' => 'Access Chimestry',
            'slug' => 'access-chimestry',
            'route' => 'specific.chimestries.index',
            'url' => '/chimestries',
            'scope' => 'Specific',
            'description' => 'Access untuk memperoleh Chimestry. Akses fitur ini hanya untuk Super Admin, Supervisor, Head of AWF dan Veterinary.',
        ]);
        $apipostchimestry = $post->api()->create([
            'name' => 'New Chimestry',
            'slug' => 'new-chimestry',
            'route' => 'specific.chimestry.store',
            'url' => '/chimestry',
            'scope' => 'Specific',
            'description' => 'Access untuk membuat Chimestry. Akses fitur ini hanya untuk Veterinary.',
        ]);
        $apipatchchimestry = $patch->api()->create([
            'name' => 'Update Chimestry',
            'slug' => 'update-chimestry',
            'route' => 'specific.chimestry.update',
            'url' => '/chimestry/{id}',
            'scope' => 'Specific',
            'description' => 'Access untuk memperbarui Chimestry berdasarkan ID. Akses fitur ini hanya untuk Veterinary.',
        ]);
        $apideletechimestry = $delete->api()->create([
            'name' => 'Delete Chimestry',
            'slug' => 'delete-chimestry',
            'route' => 'specific.chimestry.delete',
            'url' => '/chimestry/{id}',
            'scope' => 'Specific',
            'description' => 'Access untuk menghapus Chimestry berdasarkan ID. Akses fitur ini hanya untuk Veterinary.',
        ]);
        $apipostchimestryapproval = $post->api()->create([
            'name' => 'Approve Chimestry',
            'slug' => 'approve-chimestry',
            'route' => 'specific.chimestry.approval',
            'url' => '/chimestry/approval/{id}',
            'scope' => 'Specific',
            'description' => 'Access untuk menyetujui Chimestry. Akses fitur ini hanya untuk Head of AWF.',
        ]);
        $apipatchchimestryacknowledged = $patch->api()->create([
            'name' => 'Acknowledge Chimestry',
            'slug' => 'acknowledge-chimestry',
            'route' => 'specific.chimestry.acknowledged',
            'url' => '/chimestry/acknowledged/{id}',
            'scope' => 'Specific',
            'description' => 'Access untuk menandai Chimestry telah diketahui. Akses fitur ini hanya untuk Supervisor.',
        ]);
        $apimaintenances = $get->api()->create([
            'name' => 'Work Order Maintenances',
            'slug' => 'work-order-maintenances',
            'route' => 'specific.work.order.assign.index',
            'url' => '/workorderassigns',
            'scope' => 'Specific',
            'description' => 'Access untuk memperoleh semua Maintenance dari Work Order yang tersedia pada sistem. Akses ke fitur ini hanya untuk Facility Care.',
        ]);
        $apimaintenance = $get->api()->create([
            'name' => 'Work Order Maintenance',
            'slug' => 'work-order-maintenance',
            'route' => 'specific.work.order.assign.maintenance.index',
            'url' => '/workorderassign/{basic}',
            'scope' => 'Specific',
            'description' => 'Access untuk memperoleh semua Maintenance dari Work Order yang tersedia pada sistem. Akses ke fitur ini hanya untuk Facility Care melalui Basic Information.',
        ]);
        $apimaintenanceset = $patch->api()->create([
            'name' => 'Work Order Maintenance Set',
            'slug' => 'work-order-maintenance-set',
            'route' => 'specific.work.order.assign.maintenance.set',
            'url' => '/workorderassign/{id}',
            'scope' => 'Specific',
            'description' => 'Access untuk memperbarui Maintenance dari Work Order yang tersedia pada sistem. Akses ke fitur ini hanya untuk Facility Care melalui Basic Information.',
        ]);
        $apimaintenancedone = $patch->api()->create([
            'name' => 'Work Order Maintenance Done',
            'slug' => 'work-order-maintenance-done',
            'route' => 'specific.work.order.assign.maintenance.done',
            'url' => '/workorderdone/{id}',
            'scope' => 'Specific',
            'description' => 'Access untuk menandai Maintenance dari Work Order yang tersedia pada sistem sebagai selesai. Akses ke fitur ini hanya untuk Facility Care melalui Basic Information.',
        ]);
        $apimaintenanceacknowledge = $patch->api()->create([
            'name' => 'Work Order Maintenance Acknowledge',
            'slug' => 'work-order-maintenance-acknowledge',
            'route' => 'specific.work.order.result.done',
            'url' => '/workorderresult/{id}',
            'scope' => 'Specific',
            'description' => 'Access untuk menandai Maintenance dari Work Order yang tersedia pada sistem sebagai selesai. Akses ke fitur ini hanya untuk Supervisor.',
        ]);
        $apiaccesssales = $get->api()->create([
            'name' => 'Access Sales',
            'slug' => 'access-sales',
            'route' => 'specific.sales.index',
            'url' => '/sales',
            'scope' => 'Specific',
            'description' => 'Access fitur untuk memperoleh Sales. Akses fitur ini hanya untuk divisi Multimedia, AWF dan Supervisor.',
        ]);
        $apipostsales = $post->api()->create([
            'name' => 'New Sale',
            'slug' => 'new-sale',
            'route' => 'specific.sales.store',
            'url' => '/sale',
            'scope' => 'Specific',
            'description' => 'Access fitur untuk membuat Sale baru. Akses fitur ini hanya untuk divisi Multimedia.',
        ]);
        $apipatchsales = $patch->api()->create([
            'name' => 'Update Sale',
            'slug' => 'update-sale',
            'route' => 'specific.sales.update',
            'url' => '/sale/{id}',
            'scope' => 'Specific',
            'description' => 'Access untuk memperbarui Sale berdasarkan ID. Akses ke fitur ini hanya untuk divisi Multimedia.',
        ]);
        $apideletesales = $delete->api()->create([
            'name' => 'Delete Sale',
            'slug' => 'delete-sale',
            'route' => 'specific.sales.delete',
            'url' => '/sale/{id}',
            'scope' => 'Specific',
            'description' => 'Access untuk menghapus Sale berdasarkan ID. Akses ke fitur ini hanya untuk divisi Multimedia.',
        ]);
        $apiaccesspresences = $get->api()->create([
            'name' => 'Access Presences',
            'slug' => 'access-presences',
            'route' => 'specific.presences.index',
            'url' => '/presences',
            'scope' => 'Specific',
            'description' => 'Access fitur untuk memperoleh Presences. Akses fitur ini hanya untuk semua user.',
        ]);
        $apipostpresences = $post->api()->create([
            'name' => 'New Presence',
            'slug' => 'new-presence',
            'route' => 'specific.presences.store',
            'url' => '/presence',
            'scope' => 'Specific',
            'description' => 'Access fitur untuk membuat Presence baru. Akses fitur ini hanya untuk Admin HRD.',
        ]);
        $apideletepresences = $delete->api()->create([
            'name' => 'Delete Presence',
            'slug' => 'delete-presence',
            'route' => 'specific.presences.delete',
            'url' => '/presence/{month}',
            'scope' => 'Specific',
            'description' => 'Access fitur untuk membuat Presence baru. Akses fitur ini hanya untuk Admin HRD.',
        ]);
        $apiaccesseffective = $get->api()->create([
            'name' => 'Access Effective Schedule',
            'slug' => 'access-effective-schedule',
            'route' => 'general.effective.schedule.index',
            'url' => '/schedule/effective',
            'scope' => 'General',
            'description' => 'Access fitur untuk memperoleh Effective Schedule. Akses fitur ini untuk semua user.',
        ]);
        $apiaccesssystem = $get->api()->create([
            'name' => 'Access System',
            'slug' => 'access-system',
            'route' => 'super.admin.system.index',
            'url' => '/systems',
            'scope' => 'Super Admin',
            'description' => 'Access fitur untuk memperoleh informasi tentang sistem. Akses fitur ini hanya untuk Super Admin.',
        ]);

        //Unit
        $FH = Unit::create([
            'name' => 'Front of House',
            'slug' => 'front-of-house'
        ]);
        $BH = Unit::create([
            'name' => 'Back of House',
            'slug' => 'back-of-house'
        ]);
        //Jabatan
        $head = Position::create([
            'name' => 'Head',
            'slug' => 'head'
        ]);
        $staff = Position::create([
            'name' => 'Staff',
            'slug' => 'staff'
        ]);

        //Jam kerja
        $fulltime = WorkTime::create([
            'name' => 'Full Time',
            'slug' => 'full-time',
        ]);
        $shifting = WorkTime::create([
            'name' => 'Shifting',
            'slug' => 'shifting',
        ]);
        $morning = $fulltime->time()->create([
            'name' => 'Full Time Morning',
            'slug' => 'full-time-morning',
            'start' => '08:00',
            'end' => '16:00',
            'break_start' => '12:00',
            'break_end' => '13:00'
        ]);
        $afternoon = $fulltime->time()->create([
            'name' => 'Full Time Afternoon',
            'slug' => 'full-time-afternoon',
            'start' => '10:00',
            'end' => '18:00',
            'break_start' => '14:00',
            'break_end' => '15:00'
        ]);
        $shift1 = $shifting->time()->create([
            'name' => 'Shift 1',
            'slug' => 'shift-1',
            'start' => '07:00',
            'end' => '15:00',
            'break_start' => '11:00',
            'break_end' => '12:00'
        ]);
        $shift2 = $shifting->time()->create([
            'name' => 'Shift 2',
            'slug' => 'shift-2',
            'start' => '15:00',
            'end' => '23:00',
            'break_start' => '19:00',
            'break_end' => '20:00'
        ]);
        $shift3 = $shifting->time()->create([
            'name' => 'Shift 3',
            'slug' => 'shift-3',
            'start' => '23:00',
            'end' => '07:00',
            'break_start' => '04:00',
            'break_end' => '05:00'
        ]);

        //Level user
        $level1 = Level::create([
            'level' => 1
        ]);
        $level2 = Level::create([
            'level' => 2
        ]);
        $level3 = Level::create([
            'level' => 3
        ]);

        //DIVISION
        //SUPER ADMIN
        $superadmin = $level1->division()->create([
            'name' => 'Super Admin',
            'slug' => 'super-admin',
            'description' => 'The division with the highest access rights, responsible for managing system operations, master data, and all company activities.'
        ]);
        $headsuperadmin = DivisionPosition::create([
            'name' => 'Full Access',
            'slug' => 'full-access',
            'position_id' => $head->id,
            'division_id' => $superadmin->id
        ]);
        $headsuperadmin->web()->create([
            'web_id' => $dashboard->id
        ]);
        $headsuperadmin->web()->create([
            'web_id' => $profile->id,
        ]);
        $headsuperadmin->web()->create([
            'web_id' => $web->id,
        ]);
        $headsuperadmin->web()->create([
            'web_id' => $userDetail->id,
        ]);
        $headsuperadmin->web()->create([
            'web_id' => $api->id,
        ]);
        $headsuperadmin->web()->create([
            'web_id' => $user->id,
        ]);
        $headsuperadmin->web()->create([
            'web_id' => $area->id,
        ]);
        $headsuperadmin->web()->create([
            'web_id' => $divisipage->id,
        ]);
        $headsuperadmin->web()->create([
            'web_id' => $divisiposisipage->id,
        ]);
        $headsuperadmin->web()->create([
            'web_id' => $assign->id,
        ]);
        $headsuperadmin->web()->create([
            'web_id' => $worktype->id,
        ]);
        $headsuperadmin->web()->create([
            'web_id' => $reschedule->id,
        ]);
        $headsuperadmin->web()->create([
            'web_id' => $userHistory->id,
        ]);
        $headsuperadmin->web()->create([
            'web_id' => $divisiposisiaccesspage->id,
        ]);
        $headsuperadmin->web()->create([
            'web_id' => $divisiposisiaccessapi->id,
        ]);
        //FIX: duplikat $reschedule dihapus dari $headsuperadmin
        $headsuperadmin->web()->create([
            'web_id' => $supplier->id,
        ]);
        $headsuperadmin->web()->create([
            'web_id' => $questionpage->id,
        ]);
        $headsuperadmin->web()->create([
            'web_id' => $bookingmethode->id,
        ]);
        $headsuperadmin->web()->create([
            'web_id' => $program->id,
        ]);
        $headsuperadmin->web()->create([
            'web_id' => $programcategory->id,
        ]);
        $headsuperadmin->web()->create([
            'web_id' => $userConteact->id,
        ]);
        $headsuperadmin->web()->create([
            'web_id' => $contract->id,
        ]);
        $headsuperadmin->web()->create([
            'web_id' => $notification->id,
        ]);
        $headsuperadmin->web()->create([
            'web_id' => $pool->id,
        ]);
        $headsuperadmin->web()->create([
            'web_id' => $mamal->id,
        ]);
        $headsuperadmin->web()->create([
            'web_id' => $item->id,
        ]);
        $headsuperadmin->web()->create([
            'web_id' => $presences->id,
        ]);
        $headsuperadmin->web()->create([
            'web_id' => $effective->id,
        ]);
        $headsuperadmin->web()->create([
            'web_id' => $system->id,
        ]);
        $headsuperadmin->web()->create([
            'web_id' => $absences->id,
        ]);
        $headsuperadmin->web()->create([
            'web_id' => $schedule->id,
        ]);
        $headsuperadmin->web()->create([
            'web_id' => $cbc->id,
        ]);
        $headsuperadmin->web()->create([
            'web_id' => $cbcPreview->id,
        ]);
        $headsuperadmin->web()->create([
            'web_id' => $chimestry->id,
        ]);
        $headsuperadmin->web()->create([
            'web_id' => $chimestryPreview->id,
        ]);
        $headsuperadmin->api()->create([
            'api_id' => $webapi->id,
        ]);
        $headsuperadmin->api()->create([
            'api_id' => $apiapi->id,
        ]);
        $headsuperadmin->api()->create([
            'api_id' => $apiusers->id,
        ]);
        $headsuperadmin->api()->create([
            'api_id' => $apipatchadditionaluser->id,
        ]);
        $headsuperadmin->api()->create([
            'api_id' => $apicreateuser->id,
        ]);
        $headsuperadmin->api()->create([
            'api_id' => $apishoweuser->id,
        ]);
        $headsuperadmin->api()->create([
            'api_id' => $apipatchuser->id,
        ]);
        $headsuperadmin->api()->create([
            'api_id' => $apipatchstatususer->id,
        ]);
        $headsuperadmin->api()->create([
            'api_id' => $apideleteuser->id,
        ]);
        $headsuperadmin->api()->create([
            'api_id' => $apidivisions->id,
        ]);
        $headsuperadmin->api()->create([
            'api_id' => $apipostdivision->id,
        ]);
        $headsuperadmin->api()->create([
            'api_id' => $apipatchdivision->id,
        ]);
        $headsuperadmin->api()->create([
            'api_id' => $apideletedivision->id,
        ]);
        $headsuperadmin->api()->create([
            'api_id' => $apipositions->id,
        ]);
        $headsuperadmin->api()->create([
            'api_id' => $apipostposition->id,
        ]);
        $headsuperadmin->api()->create([
            'api_id' => $apipatchposition->id,
        ]);
        $headsuperadmin->api()->create([
            'api_id' => $apideleteposition->id,
        ]);
        $headsuperadmin->api()->create([
            'api_id' => $apisupervisors->id,
        ]);
        $headsuperadmin->api()->create([
            'api_id' => $apipostsupervisors->id,
        ]);
        $headsuperadmin->api()->create([
            'api_id' => $apideletesupervisors->id,
        ]);
        $headsuperadmin->api()->create([
            'api_id' => $apifulltime->id,
        ]);
        $headsuperadmin->api()->create([
            'api_id' => $apipostfulltime->id,
        ]);
        $headsuperadmin->api()->create([
            'api_id' => $apishifting->id,
        ]);
        $headsuperadmin->api()->create([
            'api_id' => $apipostshifting->id,
        ]);
        $headsuperadmin->api()->create([
            'api_id' => $apideletetime->id,
        ]);
        $headsuperadmin->api()->create([
            'api_id' => $apipatchtime->id,
        ]);
        $headsuperadmin->api()->create([
            'api_id' => $apiaccesswebs->id,
        ]);
        $headsuperadmin->api()->create([
            'api_id' => $apipostaccesswebs->id,
        ]);
        $headsuperadmin->api()->create([
            'api_id' => $apipatchaccesswebs->id,
        ]);
        $headsuperadmin->api()->create([
            'api_id' => $apideleteaccesswebs->id,
        ]);
        $headsuperadmin->api()->create([
            'api_id' => $apiaccessapis->id,
        ]);
        $headsuperadmin->api()->create([
            'api_id' => $apipostaccessapis->id,
        ]);
        $headsuperadmin->api()->create([
            'api_id' => $apipatchaccessapis->id,
        ]);
        $headsuperadmin->api()->create([
            'api_id' => $apideleteaccessapis->id,
        ]);
        $headsuperadmin->api()->create([
            'api_id' => $apireschedule->id,
        ]);
        $headsuperadmin->api()->create([
            'api_id' => $apicreatearea->id,
        ]);
        $headsuperadmin->api()->create([
            'api_id' => $apishowarea->id,
        ]);
        $headsuperadmin->api()->create([
            'api_id' => $apipatcharea->id,
        ]);
        $headsuperadmin->api()->create([
            'api_id' => $apideletarea->id,
        ]);
        $headsuperadmin->api()->create([
            'api_id' => $apisupplies->id,
        ]);
        $headsuperadmin->api()->create([
            'api_id' => $apipostsupplier->id,
        ]);
        $headsuperadmin->api()->create([
            'api_id' => $apipatchsupplier->id,
        ]);
        $headsuperadmin->api()->create([
            'api_id' => $apideletesupplier->id,
        ]);
        $headsuperadmin->api()->create([
            'api_id' => $apiquestions->id,
        ]);
        $headsuperadmin->api()->create([
            'api_id' => $apiquestion->id,
        ]);
        $headsuperadmin->api()->create([
            'api_id' => $apipatchquestion->id,
        ]);
        $headsuperadmin->api()->create([
            'api_id' => $apideletequestion->id,
        ]);
        $headsuperadmin->api()->create([
            'api_id' => $apiabsens->id,
        ]);
        $headsuperadmin->api()->create([
            'api_id' => $apimethodebookings->id,
        ]);
        $headsuperadmin->api()->create([
            'api_id' => $apipostmethodebooking->id,
        ]);
        $headsuperadmin->api()->create([
            'api_id' => $apipatchmethodebooking->id,
        ]);
        $headsuperadmin->api()->create([
            'api_id' => $apideletemethodebooking->id,
        ]);
        $headsuperadmin->api()->create([
            'api_id' => $apiaccessprogram->id,
        ]);
        $headsuperadmin->api()->create([
            'api_id' => $apipostprogram->id,
        ]);
        $headsuperadmin->api()->create([
            'api_id' => $apipatchprogram->id,
        ]);
        $headsuperadmin->api()->create([
            'api_id' => $apideleteprogram->id,
        ]);
        $headsuperadmin->api()->create([
            'api_id' => $apiaccessprogramcategories->id,
        ]);
        $headsuperadmin->api()->create([
            'api_id' => $apipostprogramcategory->id,
        ]);
        $headsuperadmin->api()->create([
            'api_id' => $apipatchprogramcategory->id,
        ]);
        $headsuperadmin->api()->create([
            'api_id' => $apideleteprogramcategory->id,
        ]);
        $headsuperadmin->api()->create([
            'api_id' => $apiuserdownloadpdfrequest->id,
        ]);
        $headsuperadmin->api()->create([
            'api_id' => $apiacessreadyfile->id,
        ]);
        $headsuperadmin->api()->create([
            'api_id' => $apidownloadfile->id,
        ]);
        $headsuperadmin->api()->create([
            'api_id' => $apiuseralldownloadpdf->id,
        ]);
        $headsuperadmin->api()->create([
            'api_id' => $apiuserdownloadxlsxrequest->id,
        ]);
        $headsuperadmin->api()->create([
            'api_id' => $apiuseralldownloadxlsx->id,
        ]);
        $headsuperadmin->api()->create([
            'api_id' => $apischeduledownloadxlsx->id,
        ]);
        $headsuperadmin->api()->create([
            'api_id' => $apischeduledownloadpdf->id,
        ]);
        $headsuperadmin->api()->create([
            'api_id' => $apirescheduledownloadxlsx->id,
        ]);
        $headsuperadmin->api()->create([
            'api_id' => $apirescheduledownloadpdf->id,
        ]);
        $headsuperadmin->api()->create([
            'api_id' => $apiabsencedownloadxlsx->id,
        ]);
        $headsuperadmin->api()->create([
            'api_id' => $apiabsencedownloadpdf->id,
        ]);
        $headsuperadmin->api()->create([
            'api_id' => $apipresencedownloadxlsx->id,
        ]);
        $headsuperadmin->api()->create([
            'api_id' => $apipresencedownloadpdf->id,
        ]);
        $headsuperadmin->api()->create([
            'api_id' => $apieffectivescheduledownloadxlsx->id,
        ]);
        $headsuperadmin->api()->create([
            'api_id' => $apieffectivescheduledownloadpdf->id,
        ]);
        $headsuperadmin->api()->create([
            'api_id' => $apipresenceupload->id,
        ]);
        $headsuperadmin->api()->create([
            'api_id' => $apitempletepresencedownloadxlsx->id,
        ]);
        $headsuperadmin->api()->create([
            'api_id' => $apiaccesscontracts->id,
        ]);
        $headsuperadmin->api()->create([
            'api_id' => $apipostcontract->id,
        ]);
        $headsuperadmin->api()->create([
            'api_id' => $apipatchcontract->id,
        ]);
        $headsuperadmin->api()->create([
            'api_id' => $apideletecontract->id,
        ]);
        $headsuperadmin->api()->create([
            'api_id' => $apicontract->id,
        ]);
        $headsuperadmin->api()->create([
            'api_id' => $apipostcontractuser->id,
        ]);
        $headsuperadmin->api()->create([
            'api_id' => $apipatchcontractuser->id,
        ]);
        $headsuperadmin->api()->create([
            'api_id' => $apideletecontractuser->id,
        ]);
        $headsuperadmin->api()->create([
            'api_id' => $apiaccessnotification->id,
        ]);
        $headsuperadmin->api()->create([
            'api_id' => $apiaccessunnotification->id,
        ]);
        $headsuperadmin->api()->create([
            'api_id' => $apipostnotification->id,
        ]);
        $headsuperadmin->api()->create([
            'api_id' => $apipatchnotification->id,
        ]);
        $headsuperadmin->api()->create([
            'api_id' => $apideletenotification->id,
        ]);
        $headsuperadmin->api()->create([
            'api_id' => $apiaccpool->id,
        ]);
        $headsuperadmin->api()->create([
            'api_id' => $apipostpool->id,
        ]);
        $headsuperadmin->api()->create([
            'api_id' => $apipatchpool->id,
        ]);
        $headsuperadmin->api()->create([
            'api_id' => $apideletepool->id,
        ]);
        $headsuperadmin->api()->create([
            'api_id' => $apiaccessworkorder->id,
        ]);
        $headsuperadmin->api()->create([
            'api_id' => $apiaccessmamal->id,
        ]);
        $headsuperadmin->api()->create([
            'api_id' => $apipostmamal->id,
        ]);
        $headsuperadmin->api()->create([
            'api_id' => $apipatchmamal->id,
        ]);
        $headsuperadmin->api()->create([
            'api_id' => $apideletemamal->id,
        ]);
        $headsuperadmin->api()->create([
            'api_id' => $apiaccessitem->id,
        ]);
        $headsuperadmin->api()->create([
            'api_id' => $apiaccesscontrol->id,
        ]);
        $headsuperadmin->api()->create([
            'api_id' => $apihistoryuser->id,
        ]);
        $headsuperadmin->api()->create([
            'api_id' => $apipostitem->id,
        ]);
        $headsuperadmin->api()->create([
            'api_id' => $apipatchitem->id,
        ]);
        $headsuperadmin->api()->create([
            'api_id' => $apideleteitem->id,
        ]);
        $headsuperadmin->api()->create([
            'api_id' => $apipatchnotificationread->id,
        ]);
        $headsuperadmin->api()->create([
            'api_id' => $apipatroldetail->id,
        ]);
        $headsuperadmin->api()->create([
            'api_id' => $apiaccesscontroldetail->id,
        ]);
        $headsuperadmin->api()->create([
            'api_id' => $apiincidentdetail->id,
        ]);
        $headsuperadmin->api()->create([
            'api_id' => $apiaccesspresences->id,
        ]);
        $headsuperadmin->api()->create([
            'api_id' => $apideletepresences->id,
        ]);
        $headsuperadmin->api()->create([
            'api_id' => $apiaccesssystem->id,
        ]);
        $headsuperadmin->api()->create([
            'api_id' => $apiaccesseffective->id,
        ]);
        $headsuperadmin->api()->create([
            'api_id' => $apimonthschedule->id,
        ]);
        $headsuperadmin->api()->create([
            'api_id' => $apibasic->id,
        ]);
        $headsuperadmin->api()->create([
            'api_id' => $apiaccesscbc->id,
        ]);
        $headsuperadmin->api()->create([
            'api_id' => $apiaccesschimestry->id,
        ]);

        //SUPERVISOR
        $supervisor = $level2->division()->create([
            'name' => 'Supervisor',
            'slug' => 'supervisor',
            'description' => 'The division with the highest access rights, responsible for managing system operations, master data, and all company activities.'
        ]);
        $supervisor->unit()->create([
            'unit_id' => $FH->id
        ]);
        $supervisor->worktime()->create([
            'work_time_id' => $fulltime->id,
            'work' => 1
        ]);
        $supervisor->worktime()->create([
            'work_time_id' => $fulltime->id,
            'work' => 0
        ]);
        $headsupervisor = DivisionPosition::create([
            'name' => 'Head of Supervisor',
            'slug' => 'head-of-supervisor',
            'position_id' => $head->id,
            'division_id' => $supervisor->id
        ]);
        $headsupervisor->web()->create([
            'web_id' => $dashboard->id,
        ]);
        $headsupervisor->web()->create([
            'web_id' => $profile->id,
        ]);
        $headsupervisor->web()->create([
            'web_id' => $reschedule->id,
        ]);
        $headsupervisor->web()->create([
            'web_id' => $basicDetail->id,
        ]);
        $headsupervisor->web()->create([
            'web_id' => $incident->id,
        ]);
        $headsupervisor->web()->create([
            'web_id' => $booking->id,
        ]);
        $headsupervisor->web()->create([
            'web_id' => $patrolDaily->id,
        ]);
        $headsupervisor->web()->create([
            'web_id' => $logistics->id,
        ]);
        $headsupervisor->web()->create([
            'web_id' => $delivery->id,
        ]);
        $headsupervisor->web()->create([
            'web_id' => $sales->id,
        ]);
        $headsupervisor->web()->create([
            'web_id' => $consumption->id,
        ]);
        $headsupervisor->web()->create([
            'web_id' => $healthcheck->id,
        ]);
        $headsupervisor->web()->create([
            'web_id' => $waterquality->id,
        ]);
        $headsupervisor->web()->create([
            'web_id' => $poolreport->id,
        ]);
        $headsupervisor->web()->create([
            'web_id' => $poolplan->id,
        ]);
        $headsupervisor->web()->create([
            'web_id' => $userConteact->id,
        ]);
        $headsupervisor->web()->create([
            'web_id' => $notification->id,
        ]);
        $headsupervisor->web()->create([
            'web_id' => $mammalsreport->id,
        ]);
        $headsupervisor->web()->create([
            'web_id' => $diets->id,
        ]);
        $headsupervisor->web()->create([
            'web_id' => $workorder->id,
        ]);
        $headsupervisor->web()->create([
            'web_id' => $item->id,
        ]);
        $headsupervisor->web()->create([
            'web_id' => $control->id,
        ]);
        $headsupervisor->web()->create([
            'web_id' => $userHistory->id,
        ]);
        $headsupervisor->web()->create([
            'web_id' => $patrolDailyPreview->id,
        ]);
        $headsupervisor->web()->create([
            'web_id' => $incidentPreview->id,
        ]);
        $headsupervisor->web()->create([
            'web_id' => $controlPreview->id,
        ]);
        $headsupervisor->web()->create([
            'web_id' => $openinggearpage->id,
        ]);
        $headsupervisor->web()->create([
            'web_id' => $openinggearpreviewpage->id,
        ]);
        $headsupervisor->web()->create([
            'web_id' => $closinggearpage->id,
        ]);
        $headsupervisor->web()->create([
            'web_id' => $closinggearpreviewpage->id,
        ]);
        $headsupervisor->web()->create([
            'web_id' => $presences->id,
        ]);
        $headsupervisor->web()->create([
            'web_id' => $effective->id,
        ]);
        $headsupervisor->web()->create([
            'web_id' => $arrive->id,
        ]);
        $headsupervisor->web()->create([
            'web_id' => $absences->id,
        ]);
        $headsupervisor->web()->create([
            'web_id' => $schedule->id,
        ]);
        $headsupervisor->web()->create([
            'web_id' => $cbc->id,
        ]);
        $headsupervisor->web()->create([
            'web_id' => $cbcPreview->id,
        ]);
        $headsupervisor->web()->create([
            'web_id' => $chimestry->id,
        ]);
        $headsupervisor->web()->create([
            'web_id' => $chimestryPreview->id,
        ]);
        $headsupervisor->web()->create([
            'web_id' => $order->id,
        ]);
        $headsupervisor->web()->create([
            'web_id' => $dailyTask->id,
        ]);
        $headsupervisor->api()->create([
            'api_id' => $apiusers->id,
        ]);
        $headsupervisor->api()->create([
            'api_id' => $apishoweuser->id,
        ]);
        $headsupervisor->api()->create([
            'api_id' => $apireschedule->id,
        ]);
        $headsupervisor->api()->create([
            'api_id' => $apiacknowledgedreschedule->id,
        ]);
        $headsupervisor->api()->create([
            'api_id' => $apibasic->id,
        ]);
        $headsupervisor->api()->create([
            'api_id' => $apiincidents->id,
        ]);
        $headsupervisor->api()->create([
            'api_id' => $apipatchincidentacknowledged->id,
        ]);
        $headsupervisor->api()->create([
            'api_id' => $apiabsencreate->id,
        ]);
        $headsupervisor->api()->create([
            'api_id' => $apiabsens->id,
        ]);
        $headsupervisor->api()->create([
            'api_id' => $apiabsen->id,
        ]);
        $headsupervisor->api()->create([
            'api_id' => $apipatchabsenacknowledged->id,
        ]);
        $headsupervisor->api()->create([
            'api_id' => $apibasicacknowledged->id,
        ]);
        $headsupervisor->api()->create([
            'api_id' => $apipatchbasic->id,
        ]);
        $headsupervisor->api()->create([
            'api_id' => $apideletebasic->id,
        ]);
        $headsupervisor->api()->create([
            'api_id' => $apideletebooking->id,
        ]);
        $headsupervisor->api()->create([
            'api_id' => $apipatchbooking->id,
        ]);
        $headsupervisor->api()->create([
            'api_id' => $apibookings->id,
        ]);
        $headsupervisor->api()->create([
            'api_id' => $apipatrols->id,
        ]);
        $headsupervisor->api()->create([
            'api_id' => $apipatchpatroldone->id,
        ]);
        $headsupervisor->api()->create([
            'api_id' => $apideletepatrol->id,
        ]);
        $headsupervisor->api()->create([
            'api_id' => $apideliveries->id,
        ]);
        $headsupervisor->api()->create([
            'api_id' => $apideletedelivery->id,
        ]);
        $headsupervisor->api()->create([
            'api_id' => $apideletesales->id,
        ]);
        $headsupervisor->api()->create([
            'api_id' => $apiconsumption->id,
        ]);
        $headsupervisor->api()->create([
            'api_id' => $apideleteconsumption->id,
        ]);
        $headsupervisor->api()->create([
            'api_id' => $apihealthcheck->id,
        ]);
        $headsupervisor->api()->create([
            'api_id' => $apideletehealthcheck->id,
        ]);
        $headsupervisor->api()->create([
            'api_id' => $apiwaterqualities->id,
        ]);
        $headsupervisor->api()->create([
            'api_id' => $apideletewaterquality->id,
        ]);
        $headsupervisor->api()->create([
            'api_id' => $apicontract->id,
        ]);
        $headsupervisor->api()->create([
            'api_id' => $apiaccessorder->id,
        ]);
        $headsupervisor->api()->create([
            'api_id' => $apiaccessarrives->id,
        ]);
        $headsupervisor->api()->create([
            'api_id' => $apiorderapprove->id,
        ]);
        $headsupervisor->api()->create([
            'api_id' => $apiarriveorderapprove->id,
        ]);
        $headsupervisor->api()->create([
            'api_id' => $apiaccessnotification->id,
        ]);
        $headsupervisor->api()->create([
            'api_id' => $apiaccessunnotification->id,
        ]);
        $headsupervisor->api()->create([
            'api_id' => $apiaccessmamalreport->id,
        ]);
        $headsupervisor->api()->create([
            'api_id' => $apiaccessdiet->id,
        ]);
        $headsupervisor->api()->create([
            'api_id' => $apiaccessworkorder->id,
        ]);
        $headsupervisor->api()->create([
            'api_id' => $apiconfirmworkorder->id,
        ]);
        $headsupervisor->api()->create([
            'api_id' => $apideleteworkorder->id,
        ]);
        $headsupervisor->api()->create([
            'api_id' => $apipoolreport->id,
        ]);
        $headsupervisor->api()->create([
            'api_id' => $apideletepoolreport->id,
        ]);
        $headsupervisor->api()->create([
            'api_id' => $apipoolplan->id,
        ]);
        $headsupervisor->api()->create([
            'api_id' => $apideletepoolplan->id,
        ]);
        $headsupervisor->api()->create([
            'api_id' => $apiaccessitem->id,
        ]);
        $headsupervisor->api()->create([
            'api_id' => $apiaccesscontrol->id,
        ]);
        $headsupervisor->api()->create([
            'api_id' => $apihistoryuser->id,
        ]);
        $headsupervisor->api()->create([
            'api_id' => $apipatchnotificationread->id,
        ]);
        $headsupervisor->api()->create([
            'api_id' => $apipatroldetail->id,
        ]);
        $headsupervisor->api()->create([
            'api_id' => $apiaccesscontroldetail->id,
        ]);
        $headsupervisor->api()->create([
            'api_id' => $apipatchcontroldone->id,
        ]);
        $headsupervisor->api()->create([
            'api_id' => $apiincidentdetail->id,
        ]);
        $headsupervisor->api()->create([
            'api_id' => $apipostnotification->id,
        ]);
        $headsupervisor->api()->create([
            'api_id' => $apipatchnotification->id,
        ]);
        $headsupervisor->api()->create([
            'api_id' => $apideletenotification->id,
        ]);
        $headsupervisor->api()->create([
            'api_id' => $apiopeninggears->id,
        ]);
        $headsupervisor->api()->create([
            'api_id' => $apipatchopeninggearacknowledged->id,
        ]);
        $headsupervisor->api()->create([
            'api_id' => $apiclosinggears->id,
        ]);
        $headsupervisor->api()->create([
            'api_id' => $apipatchclosinggearacknowledged->id,
        ]);
        $headsupervisor->api()->create([
            'api_id' => $apimaintenanceacknowledge->id,
        ]);
        $headsupervisor->api()->create([
            'api_id' => $apiaccesssales->id,
        ]);
        $headsupervisor->api()->create([
            'api_id' => $apiaccesseffective->id,
        ]);
        $headsupervisor->api()->create([
            'api_id' => $apimonthschedule->id,
        ]);
        $headsupervisor->api()->create([
            'api_id' => $apiaccesscbc->id,
        ]);
        $headsupervisor->api()->create([
            'api_id' => $apiaccesschimestry->id,
        ]);
        $headsupervisor->api()->create([
            'api_id' => $apipatchcbcacknowledged->id,
        ]);
        $headsupervisor->api()->create([
            'api_id' => $apipatchchimestryacknowledged->id,
        ]);

        $staffsupervisor = DivisionPosition::create([
            'name' => 'Staff of Supervisor',
            'slug' => 'staff-of-supervisor',
            'position_id' => $staff->id,
            'division_id' => $supervisor->id
        ]);
        $staffsupervisor->web()->create([
            'web_id' => $dashboard->id,
        ]);
        $staffsupervisor->web()->create([
            'web_id' => $profile->id,
        ]);
        $staffsupervisor->web()->create([
            'web_id' => $userDetail->id,
        ]);
        $staffsupervisor->web()->create([
            'web_id' => $reschedule->id,
        ]);
        $staffsupervisor->web()->create([
            'web_id' => $basicDetail->id,
        ]);
        $staffsupervisor->web()->create([
            'web_id' => $incident->id,
        ]);
        $staffsupervisor->web()->create([
            'web_id' => $booking->id,
        ]);
        $staffsupervisor->web()->create([
            'web_id' => $patrolDaily->id,
        ]);
        $staffsupervisor->web()->create([
            'web_id' => $logistics->id,
        ]);
        $staffsupervisor->web()->create([
            'web_id' => $delivery->id,
        ]);
        $staffsupervisor->web()->create([
            'web_id' => $sales->id,
        ]);
        $staffsupervisor->web()->create([
            'web_id' => $consumption->id,
        ]);
        $staffsupervisor->web()->create([
            'web_id' => $healthcheck->id,
        ]);
        $staffsupervisor->web()->create([
            'web_id' => $waterquality->id,
        ]);
        $staffsupervisor->web()->create([
            'web_id' => $poolreport->id,
        ]);
        $staffsupervisor->web()->create([
            'web_id' => $poolplan->id,
        ]);
        $staffsupervisor->web()->create([
            'web_id' => $userConteact->id,
        ]);
        $staffsupervisor->web()->create([
            'web_id' => $order->id,
        ]);
        $staffsupervisor->web()->create([
            'web_id' => $notification->id,
        ]);
        $staffsupervisor->web()->create([
            'web_id' => $mammalsreport->id,
        ]);
        $staffsupervisor->web()->create([
            'web_id' => $diets->id,
        ]);
        $staffsupervisor->web()->create([
            'web_id' => $workorder->id,
        ]);
        $staffsupervisor->web()->create([
            'web_id' => $item->id,
        ]);
        $staffsupervisor->web()->create([
            'web_id' => $control->id,
        ]);
        $staffsupervisor->web()->create([
            'web_id' => $userHistory->id,
        ]);
        $staffsupervisor->web()->create([
            'web_id' => $patrolDailyPreview->id,
        ]);
        $staffsupervisor->web()->create([
            'web_id' => $incidentPreview->id,
        ]);
        $staffsupervisor->web()->create([
            'web_id' => $controlPreview->id,
        ]);
        $staffsupervisor->web()->create([
            'web_id' => $openinggearpage->id,
        ]);
        $staffsupervisor->web()->create([
            'web_id' => $openinggearpreviewpage->id,
        ]);
        $staffsupervisor->web()->create([
            'web_id' => $closinggearpage->id,
        ]);
        $staffsupervisor->web()->create([
            'web_id' => $closinggearpreviewpage->id,
        ]);
        $staffsupervisor->web()->create([
            'web_id' => $presences->id,
        ]);
        $staffsupervisor->web()->create([
            'web_id' => $effective->id,
        ]);
        $staffsupervisor->web()->create([
            'web_id' => $arrive->id,
        ]);
        $staffsupervisor->web()->create([
            'web_id' => $absences->id,
        ]);
        $staffsupervisor->web()->create([
            'web_id' => $schedule->id,
        ]);
        $staffsupervisor->web()->create([
            'web_id' => $cbc->id,
        ]);
        $staffsupervisor->web()->create([
            'web_id' => $cbcPreview->id,
        ]);
        $staffsupervisor->web()->create([
            'web_id' => $chimestry->id,
        ]);
        $staffsupervisor->web()->create([
            'web_id' => $chimestryPreview->id,
        ]);
        $staffsupervisor->web()->create([
            'web_id' => $dailyTask->id,
        ]);
        $staffsupervisor->api()->create([
            'api_id' => $apiusers->id,
        ]);
        $staffsupervisor->api()->create([
            'api_id' => $apishoweuser->id,
        ]);
        $staffsupervisor->api()->create([
            'api_id' => $apireschedule->id,
        ]);
        $staffsupervisor->api()->create([
            'api_id' => $apiacknowledgedreschedule->id,
        ]);
        $staffsupervisor->api()->create([
            'api_id' => $apibasic->id,
        ]);
        $staffsupervisor->api()->create([
            'api_id' => $apiincidents->id,
        ]);
        $staffsupervisor->api()->create([
            'api_id' => $apipatchincidentacknowledged->id,
        ]);
        $staffsupervisor->api()->create([
            'api_id' => $apiabsencreate->id,
        ]);
        $staffsupervisor->api()->create([
            'api_id' => $apiabsens->id,
        ]);
        $staffsupervisor->api()->create([
            'api_id' => $apiabsen->id,
        ]);
        $staffsupervisor->api()->create([
            'api_id' => $apipatchabsenacknowledged->id,
        ]);
        $staffsupervisor->api()->create([
            'api_id' => $apibasicacknowledged->id,
        ]);
        $staffsupervisor->api()->create([
            'api_id' => $apipatchbasic->id,
        ]);
        $staffsupervisor->api()->create([
            'api_id' => $apideletebasic->id,
        ]);
        $staffsupervisor->api()->create([
            'api_id' => $apideletebooking->id,
        ]);
        $staffsupervisor->api()->create([
            'api_id' => $apipatchbooking->id,
        ]);
        $staffsupervisor->api()->create([
            'api_id' => $apibookings->id,
        ]);
        $staffsupervisor->api()->create([
            'api_id' => $apipatrols->id,
        ]);
        $staffsupervisor->api()->create([
            'api_id' => $apipatchpatroldone->id,
        ]);
        $staffsupervisor->api()->create([
            'api_id' => $apideletepatrol->id,
        ]);
        $staffsupervisor->api()->create([
            'api_id' => $apideliveries->id,
        ]);
        $staffsupervisor->api()->create([
            'api_id' => $apideletedelivery->id,
        ]);
        $staffsupervisor->api()->create([
            'api_id' => $apiaccesssales->id,
        ]);
        $staffsupervisor->api()->create([
            'api_id' => $apideletesales->id,
        ]);
        $staffsupervisor->api()->create([
            'api_id' => $apiconsumption->id,
        ]);
        $staffsupervisor->api()->create([
            'api_id' => $apideleteconsumption->id,
        ]);
        $staffsupervisor->api()->create([
            'api_id' => $apihealthcheck->id,
        ]);
        $staffsupervisor->api()->create([
            'api_id' => $apideletehealthcheck->id,
        ]);
        $staffsupervisor->api()->create([
            'api_id' => $apiwaterqualities->id,
        ]);
        $staffsupervisor->api()->create([
            'api_id' => $apideletewaterquality->id,
        ]);
        $staffsupervisor->api()->create([
            'api_id' => $apicontract->id,
        ]);
        $staffsupervisor->api()->create([
            'api_id' => $apiaccessorder->id,
        ]);
        $staffsupervisor->api()->create([
            'api_id' => $apiaccessarrives->id,
        ]);
        $staffsupervisor->api()->create([
            'api_id' => $apiorderapprove->id,
        ]);
        $staffsupervisor->api()->create([
            'api_id' => $apiarriveorderapprove->id,
        ]);
        $staffsupervisor->api()->create([
            'api_id' => $apiaccessnotification->id,
        ]);
        $staffsupervisor->api()->create([
            'api_id' => $apiaccessunnotification->id,
        ]);
        $staffsupervisor->api()->create([
            'api_id' => $apiaccessmamalreport->id,
        ]);
        $staffsupervisor->api()->create([
            'api_id' => $apiaccessdiet->id,
        ]);
        $staffsupervisor->api()->create([
            'api_id' => $apiaccessworkorder->id,
        ]);
        $staffsupervisor->api()->create([
            'api_id' => $apiconfirmworkorder->id,
        ]);
        $staffsupervisor->api()->create([
            'api_id' => $apideleteworkorder->id,
        ]);
        $staffsupervisor->api()->create([
            'api_id' => $apipoolreport->id,
        ]);
        $staffsupervisor->api()->create([
            'api_id' => $apideletepoolreport->id,
        ]);
        $staffsupervisor->api()->create([
            'api_id' => $apipoolplan->id,
        ]);
        $staffsupervisor->api()->create([
            'api_id' => $apideletepoolplan->id,
        ]);
        $staffsupervisor->api()->create([
            'api_id' => $apiaccessitem->id,
        ]);
        $staffsupervisor->api()->create([
            'api_id' => $apiaccesscontrol->id,
        ]);
        $staffsupervisor->api()->create([
            'api_id' => $apipatchcontroldone->id,
        ]);
        $staffsupervisor->api()->create([
            'api_id' => $apihistoryuser->id,
        ]);
        $staffsupervisor->api()->create([
            'api_id' => $apipatchnotificationread->id,
        ]);
        $staffsupervisor->api()->create([
            'api_id' => $apipatroldetail->id,
        ]);
        $staffsupervisor->api()->create([
            'api_id' => $apiaccesscontroldetail->id,
        ]);
        $staffsupervisor->api()->create([
            'api_id' => $apiincidentdetail->id,
        ]);
        $staffsupervisor->api()->create([
            'api_id' => $apipostnotification->id,
        ]);
        $staffsupervisor->api()->create([
            'api_id' => $apipatchnotification->id,
        ]);
        $staffsupervisor->api()->create([
            'api_id' => $apideletenotification->id,
        ]);
        $staffsupervisor->api()->create([
            'api_id' => $apiopeninggears->id,
        ]);
        $staffsupervisor->api()->create([
            'api_id' => $apipatchopeninggearacknowledged->id,
        ]);
        $staffsupervisor->api()->create([
            'api_id' => $apiclosinggears->id,
        ]);
        $staffsupervisor->api()->create([
            'api_id' => $apipatchclosinggearacknowledged->id,
        ]);
        $staffsupervisor->api()->create([
            'api_id' => $apimaintenanceacknowledge->id,
        ]);
        $staffsupervisor->api()->create([
            'api_id' => $apiaccesseffective->id,
        ]);
        $staffsupervisor->api()->create([
            'api_id' => $apimonthschedule->id,
        ]);
        $staffsupervisor->api()->create([
            'api_id' => $apiaccesscbc->id,
        ]);
        $staffsupervisor->api()->create([
            'api_id' => $apiaccesschimestry->id,
        ]);
        $staffsupervisor->api()->create([
            'api_id' => $apipatchcbcacknowledged->id,
        ]);
        $staffsupervisor->api()->create([
            'api_id' => $apipatchchimestryacknowledged->id,
        ]);

        //KITCHEN
        $kitchen = $level3->division()->create([
            'name' => 'Kitchen',
            'slug' => 'kitchen',
            'description' => 'The division with the highest access rights, responsible for managing system operations, master data, and all company activities.'
        ]);
        $kitchen->unit()->create([
            'unit_id' => $BH->id
        ]);
        $kitchen->worktime()->create([
            'work_time_id' => $fulltime->id,
            'work' => 1
        ]);
        $kitchen->worktime()->create([
            'work_time_id' => $fulltime->id,
            'work' => 0
        ]);
        $headkitchen = DivisionPosition::create([
            'name' => 'Head of Kitchen',
            'slug' => 'head-of-kitchen',
            'position_id' => $head->id,
            'division_id' => $kitchen->id
        ]);
        $headkitchen->web()->create([
            'web_id' => $effective->id,
        ]);
        $headkitchen->web()->create([
            'web_id' => $dashboard->id,
        ]);
        $headkitchen->web()->create([
            'web_id' => $profile->id,
        ]);
        $headkitchen->web()->create([
            'web_id' => $userDetail->id,
        ]);
        $headkitchen->web()->create([
            'web_id' => $reschedule->id,
        ]);
        $headkitchen->web()->create([
            'web_id' => $basicDaily->id,
        ]);
        $headkitchen->web()->create([
            'web_id' => $basicDetail->id,
        ]);
        $headkitchen->web()->create([
            'web_id' => $rescheduleCreate->id,
        ]);
        $headkitchen->web()->create([
            'web_id' => $incident->id,
        ]);
        $headkitchen->web()->create([
            'web_id' => $incidentCreate->id,
        ]);
        $headkitchen->web()->create([
            'web_id' => $userConteact->id,
        ]);
        $headkitchen->web()->create([
            'web_id' => $order->id,
        ]);
        $headkitchen->web()->create([
            'web_id' => $notification->id,
        ]);
        $headkitchen->web()->create([
            'web_id' => $workorder->id,
        ]);
        $headkitchen->web()->create([
            'web_id' => $item->id,
        ]);
        $headkitchen->web()->create([
            'web_id' => $control->id,
        ]);
        $headkitchen->web()->create([
            'web_id' => $controlcreate->id,
        ]);
        $headkitchen->web()->create([
            'web_id' => $scheduledaily->id,
        ]);
        $headkitchen->web()->create([
            'web_id' => $scheduledailyedit->id,
        ]);
        $headkitchen->web()->create([
            'web_id' => $userHistory->id,
        ]);
        $headkitchen->web()->create([
            'web_id' => $incidentPreview->id,
        ]);
        $headkitchen->web()->create([
            'web_id' => $controlPreview->id,
        ]);
        $headkitchen->web()->create([
            'web_id' => $controlEdit->id,
        ]);
        $headkitchen->web()->create([
            'web_id' => $incidentEdit->id,
        ]);
        $headkitchen->web()->create([
            'web_id' => $absences->id,
        ]);
        $headkitchen->api()->create([
            'api_id' => $apiusers->id,
        ]);
        $headkitchen->api()->create([
            'api_id' => $apischedulecreate->id,
        ]);
        $headkitchen->api()->create([
            'api_id' => $apischeduleedit->id,
        ]);
        $headkitchen->api()->create([
            'api_id' => $apireschedulecreate->id,
        ]);
        $headkitchen->api()->create([
            'api_id' => $apireschedule->id,
        ]);
        $headkitchen->api()->create([
            'api_id' => $apibasic->id,
        ]);
        $headkitchen->api()->create([
            'api_id' => $apiincidents->id,
        ]);
        $headkitchen->api()->create([
            'api_id' => $apipostincident->id,
        ]);
        $headkitchen->api()->create([
            'api_id' => $apipatchincident->id,
        ]);
        $headkitchen->api()->create([
            'api_id' => $apideleteincident->id,
        ]);
        $headkitchen->api()->create([
            'api_id' => $apibasiccreate->id,
        ]);
        $headkitchen->api()->create([
            'api_id' => $apibasicdone->id,
        ]);
        $headkitchen->api()->create([
            'api_id' => $apiabsencreate->id,
        ]);
        $headkitchen->api()->create([
            'api_id' => $apiabsens->id,
        ]);
        $headkitchen->api()->create([
            'api_id' => $apiabsen->id,
        ]);
        $headkitchen->api()->create([
            'api_id' => $apicontract->id,
        ]);
        $headkitchen->api()->create([
            'api_id' => $apiaccessorder->id,
        ]);
        $headkitchen->api()->create([
            'api_id' => $apipostorder->id,
        ]);
        $headkitchen->api()->create([
            'api_id' => $apipatchorder->id,
        ]);
        $headkitchen->api()->create([
            'api_id' => $apiaccessnotification->id,
        ]);
        $headkitchen->api()->create([
            'api_id' => $apiaccessunnotification->id,
        ]);
        $headkitchen->api()->create([
            'api_id' => $apipostnotification->id,
        ]);
        $headkitchen->api()->create([
            'api_id' => $apipatchnotification->id,
        ]);
        $headkitchen->api()->create([
            'api_id' => $apideletenotification->id,
        ]);
        $headkitchen->api()->create([
            'api_id' => $apiaccessworkorder->id,
        ]);
        $headkitchen->api()->create([
            'api_id' => $apipostworkorder->id,
        ]);
        $headkitchen->api()->create([
            'api_id' => $apipatchworkorder->id,
        ]);
        $headkitchen->api()->create([
            'api_id' => $apideleteworkorder->id,
        ]);
        $headkitchen->api()->create([
            'api_id' => $apiaccessitem->id,
        ]);
        $headkitchen->api()->create([
            'api_id' => $apiaccesscontrol->id,
        ]);
        $headkitchen->api()->create([
            'api_id' => $apiaccesscontrolbasic->id,
        ]);
        $headkitchen->api()->create([
            'api_id' => $apipostcontrol->id,
        ]);
        $headkitchen->api()->create([
            'api_id' => $apipatchcontrol->id,
        ]);
        $headkitchen->api()->create([
            'api_id' => $apideletecontrol->id,
        ]);
        $headkitchen->api()->create([
            'api_id' => $apihistoryuser->id,
        ]);
        $headkitchen->api()->create([
            'api_id' => $apipatchnotificationread->id,
        ]);
        $headkitchen->api()->create([
            'api_id' => $apiaccesscontroldetail->id,
        ]);
        $headkitchen->api()->create([
            'api_id' => $apiincidentdetail->id,
        ]);
        $headkitchen->api()->create([
            'api_id' => $apipostcontrolapprove->id,
        ]);
        $headkitchen->api()->create([
            'api_id' => $apipostincidentapprove->id,
        ]);
        $headkitchen->web()->create([
            'web_id' => $dailyTask->id,
        ]);
        $headkitchen->api()->create([
            'api_id' => $apidailytaskpersonal->id,
        ]);
        $headkitchen->api()->create([
            'api_id' => $apibasicapprove->id,
        ]);

        $staffkitchen = DivisionPosition::create([
            'name' => 'Staff of Kitchen',
            'slug' => 'staff-of-kitchen',
            'position_id' => $staff->id,
            'division_id' => $kitchen->id
        ]);
        $staffkitchen->web()->create([
            'web_id' => $effective->id,
        ]);
        $staffkitchen->web()->create([
            'web_id' => $dashboard->id
        ]);
        $staffkitchen->web()->create([
            'web_id' => $profile->id,
        ]);
        $staffkitchen->web()->create([
            'web_id' => $reschedule->id,
        ]);
        $staffkitchen->web()->create([
            'web_id' => $basicDaily->id,
        ]);
        $staffkitchen->web()->create([
            'web_id' => $basicDetail->id,
        ]);
        $staffkitchen->web()->create([
            'web_id' => $rescheduleCreate->id,
        ]);
        $staffkitchen->web()->create([
            'web_id' => $incident->id,
        ]);
        $staffkitchen->web()->create([
            'web_id' => $userConteact->id,
        ]);
        $staffkitchen->web()->create([
            'web_id' => $item->id,
        ]);
        $staffkitchen->web()->create([
            'web_id' => $control->id,
        ]);
        $staffkitchen->web()->create([
            'web_id' => $controlcreate->id,
        ]);
        $staffkitchen->web()->create([
            'web_id' => $userHistory->id,
        ]);
        $staffkitchen->web()->create([
            'web_id' => $incidentPreview->id,
        ]);
        $staffkitchen->web()->create([
            'web_id' => $controlPreview->id,
        ]);
        $staffkitchen->web()->create([
            'web_id' => $controlEdit->id,
        ]);
        $staffkitchen->web()->create([
            'web_id' => $incidentCreate->id,
        ]);
        $staffkitchen->web()->create([
            'web_id' => $incidentEdit->id,
        ]);
        $staffkitchen->web()->create([
            'web_id' => $absences->id,
        ]);
        $staffkitchen->api()->create([
            'api_id' => $apireschedulecreate->id,
        ]);
        $staffkitchen->api()->create([
            'api_id' => $apireschedule->id,
        ]);
        $staffkitchen->api()->create([
            'api_id' => $apiincidents->id,
        ]);
        $staffkitchen->api()->create([
            'api_id' => $apipostincident->id,
        ]);
        $staffkitchen->api()->create([
            'api_id' => $apipatchincident->id,
        ]);
        $staffkitchen->api()->create([
            'api_id' => $apideleteincident->id,
        ]);
        $staffkitchen->api()->create([
            'api_id' => $apibasiccreate->id,
        ]);
        $staffkitchen->api()->create([
            'api_id' => $apibasicdone->id,
        ]);
        $staffkitchen->api()->create([
            'api_id' => $apiabsencreate->id,
        ]);
        $staffkitchen->api()->create([
            'api_id' => $apiabsens->id,
        ]);
        $staffkitchen->api()->create([
            'api_id' => $apiabsen->id,
        ]);
        $staffkitchen->api()->create([
            'api_id' => $apicontract->id,
        ]);
        $staffkitchen->api()->create([
            'api_id' => $apiaccessnotification->id,
        ]);
        $staffkitchen->api()->create([
            'api_id' => $apiaccessunnotification->id,
        ]);
        $staffkitchen->api()->create([
            'api_id' => $apiaccessitem->id,
        ]);
        $staffkitchen->api()->create([
            'api_id' => $apiaccesscontrol->id,
        ]);
        $staffkitchen->api()->create([
            'api_id' => $apiaccesscontrolbasic->id,
        ]);
        $staffkitchen->api()->create([
            'api_id' => $apipostcontrol->id,
        ]);
        $staffkitchen->api()->create([
            'api_id' => $apipatchcontrol->id,
        ]);
        $staffkitchen->api()->create([
            'api_id' => $apideletecontrol->id,
        ]);
        $staffkitchen->api()->create([
            'api_id' => $apihistoryuser->id,
        ]);
        $staffkitchen->api()->create([
            'api_id' => $apipatchnotificationread->id,
        ]);
        $staffkitchen->api()->create([
            'api_id' => $apiaccesscontroldetail->id,
        ]);
        $staffkitchen->api()->create([
            'api_id' => $apiincidentdetail->id,
        ]);

        //RESERVATION
        $reservation = $level3->division()->create([
            'name' => 'Reservation / Cashier',
            'slug' => 'reservation-cashier',
            'description' => 'The division with the highest access rights, responsible for managing system operations, master data, and all company activities.'
        ]);
        $reservation->unit()->create([
            'unit_id' => $FH->id
        ]);
        $workreservation = $reservation->worktime()->create([
            'work_time_id' => $fulltime->id,
            'work' => 1
        ]);
        $offreservation = $reservation->worktime()->create([
            'work_time_id' => $fulltime->id,
            'work' => 0
        ]);
        $headreservation = DivisionPosition::create([
            'name' => 'Head of Reservation / Cashier',
            'slug' => 'head-of-reservation-cashier',
            'position_id' => $head->id,
            'division_id' => $reservation->id
        ]);
        $headreservation->web()->create([
            'web_id' => $dailyTask->id,
        ]);
        $headreservation->api()->create([
            'api_id' => $apidailytaskpersonal->id,
        ]);
        $headreservation->api()->create([
            'api_id' => $apibasicapprove->id,
        ]);
        $staffreservation = DivisionPosition::create([
            'name' => 'Staff of Reservation',
            'slug' => 'staff-of-reservation',
            'position_id' => $staff->id,
            'division_id' => $reservation->id
        ]);
        $staffcashier = DivisionPosition::create([
            'name' => 'Staff of Cashier',
            'slug' => 'staff-of-cashier',
            'position_id' => $staff->id,
            'division_id' => $reservation->id
        ]);
        $headreservation->web()->create([
            'web_id' => $effective->id,
        ]);
        $headreservation->web()->create([
            'web_id' => $dashboard->id
        ]);
        $headreservation->web()->create([
            'web_id' => $profile->id,
        ]);
        $headreservation->web()->create([
            'web_id' => $userDetail->id
        ]);
        $headreservation->web()->create([
            'web_id' => $reschedule->id,
        ]);
        $headreservation->web()->create([
            'web_id' => $basicDaily->id,
        ]);
        $headreservation->web()->create([
            'web_id' => $basicDetail->id,
        ]);
        $headreservation->web()->create([
            'web_id' => $rescheduleCreate->id,
        ]);
        $headreservation->web()->create([
            'web_id' => $incident->id,
        ]);
        $headreservation->web()->create([
            'web_id' => $incidentCreate->id,
        ]);
        $headreservation->web()->create([
            'web_id' => $booking->id,
        ]);
        $headreservation->web()->create([
            'web_id' => $userConteact->id,
        ]);
        $headreservation->web()->create([
            'web_id' => $order->id,
        ]);
        $headreservation->web()->create([
            'web_id' => $notification->id,
        ]);
        $headreservation->web()->create([
            'web_id' => $workorder->id,
        ]);
        $headreservation->web()->create([
            'web_id' => $item->id,
        ]);
        $headreservation->web()->create([
            'web_id' => $control->id,
        ]);
        $headreservation->web()->create([
            'web_id' => $controlcreate->id,
        ]);
        $headreservation->web()->create([
            'web_id' => $scheduledaily->id,
        ]);
        $headreservation->web()->create([
            'web_id' => $scheduledailyedit->id,
        ]);
        $headreservation->web()->create([
            'web_id' => $userHistory->id,
        ]);
        $headreservation->web()->create([
            'web_id' => $incidentPreview->id,
        ]);
        $headreservation->web()->create([
            'web_id' => $controlPreview->id,
        ]);
        $headreservation->web()->create([
            'web_id' => $bookingdetail->id,
        ]);
        $headreservation->web()->create([
            'web_id' => $controlEdit->id,
        ]);
        $headreservation->web()->create([
            'web_id' => $incidentEdit->id,
        ]);
        $headreservation->web()->create([
            'web_id' => $absences->id,
        ]);
        $headreservation->api()->create([
            'api_id' => $apischedulecreate->id,
        ]);
        $headreservation->api()->create([
            'api_id' => $apischeduleedit->id,
        ]);
        $headreservation->api()->create([
            'api_id' => $apireschedulecreate->id,
        ]);
        $headreservation->api()->create([
            'api_id' => $apireschedule->id,
        ]);
        $headreservation->api()->create([
            'api_id' => $apibasic->id,
        ]);
        $headreservation->api()->create([
            'api_id' => $apiincidents->id,
        ]);
        $headreservation->api()->create([
            'api_id' => $apipostincident->id,
        ]);
        $headreservation->api()->create([
            'api_id' => $apipatchincident->id,
        ]);
        $headreservation->api()->create([
            'api_id' => $apideleteincident->id,
        ]);
        $headreservation->api()->create([
            'api_id' => $apibasiccreate->id,
        ]);
        $headreservation->api()->create([
            'api_id' => $apibasicdone->id,
        ]);
        $headreservation->api()->create([
            'api_id' => $apipatchbooking->id,
        ]);
        $headreservation->api()->create([
            'api_id' => $apibookings->id,
        ]);
        $headreservation->api()->create([
            'api_id' => $apipostbooking->id,
        ]);
        $headreservation->api()->create([
            'api_id' => $apiabsencreate->id,
        ]);
        $headreservation->api()->create([
            'api_id' => $apiabsens->id,
        ]);
        $headreservation->api()->create([
            'api_id' => $apiabsen->id,
        ]);
        $headreservation->api()->create([
            'api_id' => $apicontract->id,
        ]);
        $headreservation->api()->create([
            'api_id' => $apiaccessorder->id,
        ]);
        $headreservation->api()->create([
            'api_id' => $apipostorder->id,
        ]);
        $headreservation->api()->create([
            'api_id' => $apiaccessnotification->id,
        ]);
        $headreservation->api()->create([
            'api_id' => $apiaccessunnotification->id,
        ]);
        $headreservation->api()->create([
            'api_id' => $apipostnotification->id,
        ]);
        $headreservation->api()->create([
            'api_id' => $apipatchnotification->id,
        ]);
        $headreservation->api()->create([
            'api_id' => $apideletenotification->id,
        ]);
        $headreservation->api()->create([
            'api_id' => $apiaccessworkorder->id,
        ]);
        $headreservation->api()->create([
            'api_id' => $apipostworkorder->id,
        ]);
        $headreservation->api()->create([
            'api_id' => $apipatchworkorder->id,
        ]);
        $headreservation->api()->create([
            'api_id' => $apideleteworkorder->id,
        ]);
        $headreservation->api()->create([
            'api_id' => $apiaccessitem->id,
        ]);
        $headreservation->api()->create([
            'api_id' => $apiaccesscontrol->id,
        ]);
        $headreservation->api()->create([
            'api_id' => $apiaccesscontrolbasic->id,
        ]);
        $headreservation->api()->create([
            'api_id' => $apipostcontrol->id,
        ]);
        $headreservation->api()->create([
            'api_id' => $apipatchcontrol->id,
        ]);
        $headreservation->api()->create([
            'api_id' => $apideletecontrol->id,
        ]);
        $headreservation->api()->create([
            'api_id' => $apihistoryuser->id,
        ]);
        $headreservation->api()->create([
            'api_id' => $apipatchnotificationread->id,
        ]);
        $headreservation->api()->create([
            'api_id' => $apiaccesscontroldetail->id,
        ]);
        $headreservation->api()->create([
            'api_id' => $apiincidentdetail->id,
        ]);
        $headreservation->api()->create([
            'api_id' => $apipostcontrolapprove->id,
        ]);
        $headreservation->api()->create([
            'api_id' => $apipostincidentapprove->id,
        ]);
        $staffreservation->web()->create([
            'web_id' => $effective->id,
        ]);
        $staffreservation->web()->create([
            'web_id' => $dashboard->id
        ]);
        $staffreservation->web()->create([
            'web_id' => $profile->id,
        ]);
        $staffreservation->web()->create([
            'web_id' => $reschedule->id,
        ]);
        $staffreservation->web()->create([
            'web_id' => $basicDaily->id,
        ]);
        $staffreservation->web()->create([
            'web_id' => $basicDetail->id,
        ]);
        $staffreservation->web()->create([
            'web_id' => $rescheduleCreate->id,
        ]);
        $staffreservation->web()->create([
            'web_id' => $incident->id,
        ]);
        $staffreservation->web()->create([
            'web_id' => $incidentCreate->id,
        ]);
        $staffreservation->web()->create([
            'web_id' => $booking->id,
        ]);
        $staffreservation->web()->create([
            'web_id' => $userConteact->id,
        ]);
        $staffreservation->web()->create([
            'web_id' => $item->id,
        ]);
        $staffreservation->web()->create([
            'web_id' => $control->id,
        ]);
        $staffreservation->web()->create([
            'web_id' => $controlcreate->id,
        ]);
        $staffreservation->web()->create([
            'web_id' => $userHistory->id,
        ]);
        $staffreservation->web()->create([
            'web_id' => $incidentPreview->id,
        ]);
        $staffreservation->web()->create([
            'web_id' => $controlPreview->id,
        ]);
        $staffreservation->web()->create([
            'web_id' => $bookingdetail->id,
        ]);
        $staffreservation->web()->create([
            'web_id' => $controlEdit->id,
        ]);
        $staffreservation->web()->create([
            'web_id' => $incidentEdit->id,
        ]);
        $staffreservation->web()->create([
            'web_id' => $absences->id,
        ]);
        $staffreservation->api()->create([
            'api_id' => $apireschedulecreate->id,
        ]);
        $staffreservation->api()->create([
            'api_id' => $apireschedule->id,
        ]);
        $staffreservation->api()->create([
            'api_id' => $apiincidents->id,
        ]);
        $staffreservation->api()->create([
            'api_id' => $apipostincident->id,
        ]);
        $staffreservation->api()->create([
            'api_id' => $apipatchincident->id,
        ]);
        $staffreservation->api()->create([
            'api_id' => $apideleteincident->id,
        ]);
        $staffreservation->api()->create([
            'api_id' => $apibasiccreate->id,
        ]);
        $staffreservation->api()->create([
            'api_id' => $apibasicdone->id,
        ]);
        $staffreservation->api()->create([
            'api_id' => $apipatchbooking->id,
        ]);
        $staffreservation->api()->create([
            'api_id' => $apibookings->id,
        ]);
        $staffreservation->api()->create([
            'api_id' => $apipostbooking->id,
        ]);
        $staffreservation->api()->create([
            'api_id' => $apiabsencreate->id,
        ]);
        $staffreservation->api()->create([
            'api_id' => $apiabsens->id,
        ]);
        $staffreservation->api()->create([
            'api_id' => $apiabsen->id,
        ]);
        $staffreservation->api()->create([
            'api_id' => $apicontract->id,
        ]);
        $staffreservation->api()->create([
            'api_id' => $apiaccessnotification->id,
        ]);
        $staffreservation->api()->create([
            'api_id' => $apiaccessunnotification->id,
        ]);
        $staffreservation->api()->create([
            'api_id' => $apiaccessitem->id,
        ]);
        $staffreservation->api()->create([
            'api_id' => $apiaccesscontrol->id,
        ]);
        $staffreservation->api()->create([
            'api_id' => $apiaccesscontrolbasic->id,
        ]);
        $staffreservation->api()->create([
            'api_id' => $apipostcontrol->id,
        ]);
        $staffreservation->api()->create([
            'api_id' => $apipatchcontrol->id,
        ]);
        $staffreservation->api()->create([
            'api_id' => $apideletecontrol->id,
        ]);
        $staffreservation->api()->create([
            'api_id' => $apihistoryuser->id,
        ]);
        $staffreservation->api()->create([
            'api_id' => $apipatchnotificationread->id,
        ]);
        $staffreservation->api()->create([
            'api_id' => $apiaccesscontroldetail->id,
        ]);
        $staffreservation->api()->create([
            'api_id' => $apiincidentdetail->id,
        ]);
        $staffcashier->web()->create([
            'web_id' => $effective->id,
        ]);
        $staffcashier->web()->create([
            'web_id' => $dashboard->id
        ]);
        $staffcashier->web()->create([
            'web_id' => $profile->id,
        ]);
        $staffcashier->web()->create([
            'web_id' => $reschedule->id,
        ]);
        $staffcashier->web()->create([
            'web_id' => $basicDaily->id,
        ]);
        $staffcashier->web()->create([
            'web_id' => $basicDetail->id,
        ]);
        $staffcashier->web()->create([
            'web_id' => $rescheduleCreate->id,
        ]);
        $staffcashier->web()->create([
            'web_id' => $incident->id,
        ]);
        $staffcashier->web()->create([
            'web_id' => $incidentCreate->id,
        ]);
        $staffcashier->web()->create([
            'web_id' => $userConteact->id,
        ]);
        $staffcashier->web()->create([
            'web_id' => $item->id,
        ]);
        $staffcashier->web()->create([
            'web_id' => $control->id,
        ]);
        $staffcashier->web()->create([
            'web_id' => $controlcreate->id,
        ]);
        $staffcashier->web()->create([
            'web_id' => $userHistory->id,
        ]);
        $staffcashier->web()->create([
            'web_id' => $incidentPreview->id,
        ]);
        $staffcashier->web()->create([
            'web_id' => $controlPreview->id,
        ]);
        $staffcashier->web()->create([
            'web_id' => $bookingdetail->id,
        ]);
        $staffcashier->web()->create([
            'web_id' => $controlEdit->id,
        ]);
        $staffcashier->web()->create([
            'web_id' => $incidentEdit->id,
        ]);
        $staffcashier->web()->create([
            'web_id' => $absences->id,
        ]);
        $staffcashier->api()->create([
            'api_id' => $apireschedulecreate->id,
        ]);
        $staffcashier->api()->create([
            'api_id' => $apireschedule->id,
        ]);
        $staffcashier->api()->create([
            'api_id' => $apiincidents->id,
        ]);
        $staffcashier->api()->create([
            'api_id' => $apipostincident->id,
        ]);
        $staffcashier->api()->create([
            'api_id' => $apipatchincident->id,
        ]);
        $staffcashier->api()->create([
            'api_id' => $apideleteincident->id,
        ]);
        $staffcashier->api()->create([
            'api_id' => $apibasiccreate->id,
        ]);
        $staffcashier->api()->create([
            'api_id' => $apibasicdone->id,
        ]);
        $staffcashier->api()->create([
            'api_id' => $apiabsencreate->id,
        ]);
        $staffcashier->api()->create([
            'api_id' => $apiabsens->id,
        ]);
        $staffcashier->api()->create([
            'api_id' => $apiabsen->id,
        ]);
        $staffcashier->api()->create([
            'api_id' => $apicontract->id,
        ]);
        $staffcashier->api()->create([
            'api_id' => $apiaccessnotification->id,
        ]);
        $staffcashier->api()->create([
            'api_id' => $apiaccessunnotification->id,
        ]);
        $staffcashier->api()->create([
            'api_id' => $apiaccessitem->id,
        ]);
        $staffcashier->api()->create([
            'api_id' => $apiaccesscontrol->id,
        ]);
        $staffcashier->api()->create([
            'api_id' => $apiaccesscontrolbasic->id,
        ]);
        $staffcashier->api()->create([
            'api_id' => $apipostcontrol->id,
        ]);
        $staffcashier->api()->create([
            'api_id' => $apipatchcontrol->id,
        ]);
        $staffcashier->api()->create([
            'api_id' => $apideletecontrol->id,
        ]);
        $staffcashier->api()->create([
            'api_id' => $apihistoryuser->id,
        ]);
        $staffcashier->api()->create([
            'api_id' => $apipatchnotificationread->id,
        ]);
        $staffcashier->api()->create([
            'api_id' => $apiaccesscontroldetail->id,
        ]);
        $staffcashier->api()->create([
            'api_id' => $apiincidentdetail->id,
        ]);

        //GUEST EXPERIENCE & EDUCATION
        $ged = $level3->division()->create([
            'name' => 'Guest Experience And Education',
            'slug' => 'guest-experience-and-education',
            'description' => 'The division with the highest access rights, responsible for managing system operations, master data, and all company activities.'
        ]);
        $ged->unit()->create([
            'unit_id' => $FH->id
        ]);
        $workged = $ged->worktime()->create([
            'work_time_id' => $fulltime->id,
            'work' => 1
        ]);
        $offged = $ged->worktime()->create([
            'work_time_id' => $fulltime->id,
            'work' => 0
        ]);
        $headged = DivisionPosition::create([
            'name' => 'Head of Host',
            'slug' => 'head-of-host',
            'position_id' => $head->id,
            'division_id' => $ged->id
        ]);
        $headged->web()->create([
            'web_id' => $dailyTask->id,
        ]);
        $headged->api()->create([
            'api_id' => $apidailytaskpersonal->id,
        ]);
        $headged->api()->create([
            'api_id' => $apibasicapprove->id,
        ]);
        $staffged = DivisionPosition::create([
            'name' => 'Staff of Host',
            'slug' => 'staff-of-host',
            'position_id' => $staff->id,
            'division_id' => $ged->id
        ]);
        $headged->web()->create([
            'web_id' => $effective->id,
        ]);
        $headged->web()->create([
            'web_id' => $dashboard->id
        ]);
        $headged->web()->create([
            'web_id' => $profile->id,
        ]);
        $headged->web()->create([
            'web_id' => $userDetail->id
        ]);
        $headged->web()->create([
            'web_id' => $reschedule->id,
        ]);
        $headged->web()->create([
            'web_id' => $basicDaily->id,
        ]);
        $headged->web()->create([
            'web_id' => $basicDetail->id,
        ]);
        $headged->web()->create([
            'web_id' => $rescheduleCreate->id,
        ]);
        $headged->web()->create([
            'web_id' => $incident->id,
        ]);
        $headged->web()->create([
            'web_id' => $userConteact->id,
        ]);
        $headged->web()->create([
            'web_id' => $order->id,
        ]);
        $headged->web()->create([
            'web_id' => $notification->id,
        ]);
        $headged->web()->create([
            'web_id' => $workorder->id,
        ]);
        $headged->web()->create([
            'web_id' => $item->id,
        ]);
        $headged->web()->create([
            'web_id' => $control->id,
        ]);
        $headged->web()->create([
            'web_id' => $controlcreate->id,
        ]);
        $headged->web()->create([
            'web_id' => $incidentCreate->id,
        ]);
        $headged->web()->create([
            'web_id' => $scheduledaily->id,
        ]);
        $headged->web()->create([
            'web_id' => $scheduledailyedit->id,
        ]);
        $headged->web()->create([
            'web_id' => $userHistory->id,
        ]);
        $headged->web()->create([
            'web_id' => $incidentPreview->id,
        ]);
        $headged->web()->create([
            'web_id' => $controlPreview->id,
        ]);
        $headged->web()->create([
            'web_id' => $controlEdit->id,
        ]);
        $headged->web()->create([
            'web_id' => $incidentEdit->id,
        ]);
        $headged->web()->create([
            'web_id' => $absences->id,
        ]);
        $headged->api()->create([
            'api_id' => $apiusers->id,
        ]);
        $headged->api()->create([
            'api_id' => $apischedulecreate->id,
        ]);
        $headged->api()->create([
            'api_id' => $apischeduleedit->id,
        ]);
        $headged->api()->create([
            'api_id' => $apireschedulecreate->id,
        ]);
        $headged->api()->create([
            'api_id' => $apireschedule->id,
        ]);
        $headged->api()->create([
            'api_id' => $apibasic->id,
        ]);
        $headged->api()->create([
            'api_id' => $apiincidents->id,
        ]);
        $headged->api()->create([
            'api_id' => $apipostincident->id,
        ]);
        $headged->api()->create([
            'api_id' => $apipatchincident->id,
        ]);
        $headged->api()->create([
            'api_id' => $apideleteincident->id,
        ]);
        $headged->api()->create([
            'api_id' => $apibasiccreate->id,
        ]);
        $headged->api()->create([
            'api_id' => $apibasicdone->id,
        ]);
        $headged->api()->create([
            'api_id' => $apiabsencreate->id,
        ]);
        $headged->api()->create([
            'api_id' => $apiabsens->id,
        ]);
        $headged->api()->create([
            'api_id' => $apiabsen->id,
        ]);
        $headged->api()->create([
            'api_id' => $apipostsales->id,
        ]);
        $headged->api()->create([
            'api_id' => $apipatchsales->id,
        ]);
        $headged->api()->create([
            'api_id' => $apicontract->id,
        ]);
        $headged->api()->create([
            'api_id' => $apiaccessorder->id,
        ]);
        $headged->api()->create([
            'api_id' => $apipostorder->id,
        ]);
        $headged->api()->create([
            'api_id' => $apipatchorder->id,
        ]);
        $headged->api()->create([
            'api_id' => $apiaccessnotification->id,
        ]);
        $headged->api()->create([
            'api_id' => $apiaccessunnotification->id,
        ]);
        $headged->api()->create([
            'api_id' => $apipostnotification->id,
        ]);
        $headged->api()->create([
            'api_id' => $apipatchnotification->id,
        ]);
        $headged->api()->create([
            'api_id' => $apideletenotification->id,
        ]);
        $headged->api()->create([
            'api_id' => $apiaccessworkorder->id,
        ]);
        $headged->api()->create([
            'api_id' => $apipostworkorder->id,
        ]);
        $headged->api()->create([
            'api_id' => $apipatchworkorder->id,
        ]);
        $headged->api()->create([
            'api_id' => $apideleteworkorder->id,
        ]);
        $headged->api()->create([
            'api_id' => $apiaccessitem->id,
        ]);
        $headged->api()->create([
            'api_id' => $apiaccesscontrol->id,
        ]);
        $headged->api()->create([
            'api_id' => $apiaccesscontrolbasic->id,
        ]);
        $headged->api()->create([
            'api_id' => $apipostcontrol->id,
        ]);
        $headged->api()->create([
            'api_id' => $apipatchcontrol->id,
        ]);
        $headged->api()->create([
            'api_id' => $apideletecontrol->id,
        ]);
        $headged->api()->create([
            'api_id' => $apihistoryuser->id,
        ]);
        $headged->api()->create([
            'api_id' => $apipatchnotificationread->id,
        ]);
        $headged->api()->create([
            'api_id' => $apiaccesscontroldetail->id,
        ]);
        $headged->api()->create([
            'api_id' => $apiincidentdetail->id,
        ]);
        $headged->api()->create([
            'api_id' => $apipostcontrolapprove->id,
        ]);
        $headged->api()->create([
            'api_id' => $apipostincidentapprove->id,
        ]);

        $staffged->web()->create([
            'web_id' => $effective->id,
        ]);
        $staffged->web()->create([
            'web_id' => $dashboard->id
        ]);
        $staffged->web()->create([
            'web_id' => $profile->id,
        ]);
        $staffged->web()->create([
            'web_id' => $reschedule->id,
        ]);
        $staffged->web()->create([
            'web_id' => $basicDaily->id,
        ]);
        $staffged->web()->create([
            'web_id' => $basicDetail->id,
        ]);
        $staffged->web()->create([
            'web_id' => $rescheduleCreate->id,
        ]);
        $staffged->web()->create([
            'web_id' => $incident->id,
        ]);
        $staffged->web()->create([
            'web_id' => $incidentCreate->id,
        ]);
        $staffged->web()->create([
            'web_id' => $userConteact->id,
        ]);
        $staffged->web()->create([
            'web_id' => $item->id,
        ]);
        $staffged->web()->create([
            'web_id' => $control->id,
        ]);
        $staffged->web()->create([
            'web_id' => $controlcreate->id,
        ]);
        $staffged->web()->create([
            'web_id' => $userHistory->id,
        ]);
        $staffged->web()->create([
            'web_id' => $incidentPreview->id,
        ]);
        $staffged->web()->create([
            'web_id' => $controlPreview->id,
        ]);
        $staffged->web()->create([
            'web_id' => $controlEdit->id,
        ]);
        $staffged->web()->create([
            'web_id' => $incidentEdit->id,
        ]);
        $staffged->web()->create([
            'web_id' => $absences->id,
        ]);
        $staffged->api()->create([
            'api_id' => $apireschedulecreate->id,
        ]);
        $staffged->api()->create([
            'api_id' => $apireschedule->id,
        ]);
        $staffged->api()->create([
            'api_id' => $apiincidents->id,
        ]);
        $staffged->api()->create([
            'api_id' => $apipostincident->id,
        ]);
        $staffged->api()->create([
            'api_id' => $apipatchincident->id,
        ]);
        $staffged->api()->create([
            'api_id' => $apideleteincident->id,
        ]);
        $staffged->api()->create([
            'api_id' => $apibasiccreate->id,
        ]);
        $staffged->api()->create([
            'api_id' => $apibasicdone->id,
        ]);
        $staffged->api()->create([
            'api_id' => $apiabsencreate->id,
        ]);
        $staffged->api()->create([
            'api_id' => $apiabsens->id,
        ]);
        $staffged->api()->create([
            'api_id' => $apiabsen->id,
        ]);
        $staffged->api()->create([
            'api_id' => $apipostsales->id,
        ]);
        $staffged->api()->create([
            'api_id' => $apipatchsales->id,
        ]);
        $staffged->api()->create([
            'api_id' => $apicontract->id,
        ]);
        $staffged->api()->create([
            'api_id' => $apiaccessnotification->id,
        ]);
        $staffged->api()->create([
            'api_id' => $apiaccessunnotification->id,
        ]);
        $staffged->api()->create([
            'api_id' => $apiaccessitem->id,
        ]);
        $staffged->api()->create([
            'api_id' => $apiaccesscontrol->id,
        ]);
        $staffged->api()->create([
            'api_id' => $apiaccesscontrolbasic->id,
        ]);
        $staffged->api()->create([
            'api_id' => $apipostcontrol->id,
        ]);
        $staffged->api()->create([
            'api_id' => $apipatchcontrol->id,
        ]);
        $staffged->api()->create([
            'api_id' => $apideletecontrol->id,
        ]);
        $staffged->api()->create([
            'api_id' => $apihistoryuser->id,
        ]);
        $staffged->api()->create([
            'api_id' => $apipatchnotificationread->id,
        ]);
        $staffged->api()->create([
            'api_id' => $apiaccesscontroldetail->id,
        ]);
        $staffged->api()->create([
            'api_id' => $apiincidentdetail->id,
        ]);

        //MULTIMEDIA
        $mm = $level3->division()->create([
            'name' => 'Multimedia',
            'slug' => 'multimedia',
            'description' => 'The division with the highest access rights, responsible for managing system operations, master data, and all company activities.'
        ]);
        $mm->unit()->create([
            'unit_id' => $FH->id
        ]);
        $workmm = $mm->worktime()->create([
            'work_time_id' => $fulltime->id,
            'work' => 1
        ]);
        $offmm = $mm->worktime()->create([
            'work_time_id' => $fulltime->id,
            'work' => 0
        ]);
        $headmultimedia = DivisionPosition::create([
            'name' => 'Head of Multimedia',
            'slug' => 'head-of-multimedia',
            'position_id' => $head->id,
            'division_id' => $mm->id
        ]);
        $headmultimedia->web()->create([
            'web_id' => $dailyTask->id,
        ]);
        $headmultimedia->api()->create([
            'api_id' => $apidailytaskpersonal->id,
        ]);
        $headmultimedia->api()->create([
            'api_id' => $apibasicapprove->id,
        ]);
        $headretail = DivisionPosition::create([
            'name' => 'Staff of Retail',
            'slug' => 'staff-of-retail',
            'position_id' => $staff->id,
            'division_id' => $mm->id
        ]);
        $staffmultimedia = DivisionPosition::create([
            'name' => 'Staff of Multimedia',
            'slug' => 'staff-of-multimedia',
            'position_id' => $staff->id,
            'division_id' => $mm->id
        ]);
        $photographer = DivisionPosition::create([
            'name' => 'Photographer',
            'slug' => 'photographer',
            'position_id' => $staff->id,
            'division_id' => $mm->id
        ]);
        $headmultimedia->web()->create([
            'web_id' => $effective->id,
        ]);
        $headmultimedia->web()->create([
            'web_id' => $dashboard->id
        ]);
        $headmultimedia->web()->create([
            'web_id' => $profile->id,
        ]);
        $headmultimedia->web()->create([
            'web_id' => $userDetail->id
        ]);
        $headmultimedia->web()->create([
            'web_id' => $reschedule->id,
        ]);
        $headmultimedia->web()->create([
            'web_id' => $basicDaily->id,
        ]);
        $headmultimedia->web()->create([
            'web_id' => $basicDetail->id,
        ]);
        $headmultimedia->web()->create([
            'web_id' => $rescheduleCreate->id,
        ]);
        $headmultimedia->web()->create([
            'web_id' => $incident->id,
        ]);
        $headmultimedia->web()->create([
            'web_id' => $incidentCreate->id,
        ]);
        $headmultimedia->web()->create([
            'web_id' => $userConteact->id,
        ]);
        $headmultimedia->web()->create([
            'web_id' => $order->id,
        ]);
        $headmultimedia->web()->create([
            'web_id' => $notification->id,
        ]);
        $headmultimedia->web()->create([
            'web_id' => $workorder->id,
        ]);
        $headmultimedia->web()->create([
            'web_id' => $item->id,
        ]);
        $headmultimedia->web()->create([
            'web_id' => $control->id,
        ]);
        $headmultimedia->web()->create([
            'web_id' => $controlcreate->id,
        ]);
        $headmultimedia->web()->create([
            'web_id' => $scheduledaily->id,
        ]);
        $headmultimedia->web()->create([
            'web_id' => $scheduledailyedit->id,
        ]);
        $headmultimedia->web()->create([
            'web_id' => $userHistory->id,
        ]);
        $headmultimedia->web()->create([
            'web_id' => $incidentPreview->id,
        ]);
        $headmultimedia->web()->create([
            'web_id' => $controlPreview->id,
        ]);
        $headmultimedia->web()->create([
            'web_id' => $controlEdit->id,
        ]);
        $headmultimedia->web()->create([
            'web_id' => $incidentEdit->id,
        ]);
        $headmultimedia->web()->create([
            'web_id' => $openinggearpage->id,
        ]);
        $headmultimedia->web()->create([
            'web_id' => $openinggearcreatepage->id,
        ]);
        $headmultimedia->web()->create([
            'web_id' => $openinggeareditpage->id,
        ]);
        $headmultimedia->web()->create([
            'web_id' => $openinggearpreviewpage->id,
        ]);
        $headmultimedia->web()->create([
            'web_id' => $closinggearpage->id,
        ]);
        $headmultimedia->web()->create([
            'web_id' => $closinggearcreatepage->id,
        ]);
        $headmultimedia->web()->create([
            'web_id' => $closinggeareditpage->id,
        ]);
        $headmultimedia->web()->create([
            'web_id' => $closinggearpreviewpage->id,
        ]);
        $headmultimedia->web()->create([
            'web_id' => $sales->id,
        ]);
        $headmultimedia->web()->create([
            'web_id' => $bookingassignmm->id,
        ]);
        $headmultimedia->web()->create([
            'web_id' => $absences->id,
        ]);
        $headmultimedia->api()->create([
            'api_id' => $apiusers->id,
        ]);
        $headmultimedia->api()->create([
            'api_id' => $apischedulecreate->id,
        ]);
        $headmultimedia->api()->create([
            'api_id' => $apischeduleedit->id,
        ]);
        $headmultimedia->api()->create([
            'api_id' => $apireschedulecreate->id,
        ]);
        $headmultimedia->api()->create([
            'api_id' => $apireschedule->id,
        ]);
        $headmultimedia->api()->create([
            'api_id' => $apibasic->id,
        ]);
        $headmultimedia->api()->create([
            'api_id' => $apiincidents->id,
        ]);
        $headmultimedia->api()->create([
            'api_id' => $apipostincident->id,
        ]);
        $headmultimedia->api()->create([
            'api_id' => $apipatchincident->id,
        ]);
        $headmultimedia->api()->create([
            'api_id' => $apideleteincident->id,
        ]);
        $headmultimedia->api()->create([
            'api_id' => $apibasiccreate->id,
        ]);
        $headmultimedia->api()->create([
            'api_id' => $apibasicdone->id,
        ]);
        $headmultimedia->api()->create([
            'api_id' => $apiabsencreate->id,
        ]);
        $headmultimedia->api()->create([
            'api_id' => $apiabsens->id,
        ]);
        $headmultimedia->api()->create([
            'api_id' => $apiabsen->id,
        ]);
        $headmultimedia->api()->create([
            'api_id' => $apicontract->id,
        ]);
        $headmultimedia->api()->create([
            'api_id' => $apiaccessorder->id,
        ]);
        $headmultimedia->api()->create([
            'api_id' => $apipostorder->id,
        ]);
        $headmultimedia->api()->create([
            'api_id' => $apipatchorder->id,
        ]);
        $headmultimedia->api()->create([
            'api_id' => $apiaccessnotification->id,
        ]);
        $headmultimedia->api()->create([
            'api_id' => $apiaccessunnotification->id,
        ]);
        $headmultimedia->api()->create([
            'api_id' => $apipostnotification->id,
        ]);
        $headmultimedia->api()->create([
            'api_id' => $apipatchnotification->id,
        ]);
        $headmultimedia->api()->create([
            'api_id' => $apideletenotification->id,
        ]);
        $headmultimedia->api()->create([
            'api_id' => $apiaccessworkorder->id,
        ]);
        $headmultimedia->api()->create([
            'api_id' => $apipostworkorder->id,
        ]);
        $headmultimedia->api()->create([
            'api_id' => $apipatchworkorder->id,
        ]);
        $headmultimedia->api()->create([
            'api_id' => $apideleteworkorder->id,
        ]);
        $headmultimedia->api()->create([
            'api_id' => $apiaccessitem->id,
        ]);
        $headmultimedia->api()->create([
            'api_id' => $apiaccesscontrol->id,
        ]);
        $headmultimedia->api()->create([
            'api_id' => $apiaccesscontrolbasic->id,
        ]);
        $headmultimedia->api()->create([
            'api_id' => $apipostcontrol->id,
        ]);
        $headmultimedia->api()->create([
            'api_id' => $apipatchcontrol->id,
        ]);
        $headmultimedia->api()->create([
            'api_id' => $apideletecontrol->id,
        ]);
        $headmultimedia->api()->create([
            'api_id' => $apihistoryuser->id,
        ]);
        $headmultimedia->api()->create([
            'api_id' => $apipatchnotificationread->id,
        ]);
        $headmultimedia->api()->create([
            'api_id' => $apiaccesscontroldetail->id,
        ]);
        $headmultimedia->api()->create([
            'api_id' => $apiincidentdetail->id,
        ]);
        $headmultimedia->api()->create([
            'api_id' => $apipostcontrolapprove->id,
        ]);
        $headmultimedia->api()->create([
            'api_id' => $apipostincidentapprove->id,
        ]);
        $headmultimedia->api()->create([
            'api_id' => $apiopeninggears->id,
        ]);
        $headmultimedia->api()->create([
            'api_id' => $apipostopeninggear->id,
        ]);
        $headmultimedia->api()->create([
            'api_id' => $apipatchopeninggear->id,
        ]);
        $headmultimedia->api()->create([
            'api_id' => $apideleteopeninggear->id,
        ]);
        $headmultimedia->api()->create([
            'api_id' => $apipostopeninggearapproval->id,
        ]);
        $headmultimedia->api()->create([
            'api_id' => $apiclosinggears->id,
        ]);
        $headmultimedia->api()->create([
            'api_id' => $apipostclosinggear->id,
        ]);
        $headmultimedia->api()->create([
            'api_id' => $apipatchclosinggear->id,
        ]);
        $headmultimedia->api()->create([
            'api_id' => $apideleteclosinggear->id,
        ]);
        $headmultimedia->api()->create([
            'api_id' => $apipostclosinggearapproval->id,
        ]);
        $headmultimedia->api()->create([
            'api_id' => $apiaccesssales->id,
        ]);
        $headmultimedia->api()->create([
            'api_id' => $apipostsales->id,
        ]);
        $headmultimedia->api()->create([
            'api_id' => $apipatchsales->id,
        ]);
        $headmultimedia->api()->create([
            'api_id' => $apideletesales->id,
        ]);
        $headmultimedia->api()->create([
            'api_id' => $apibookingordertasks->id,
        ]);
        $headmultimedia->api()->create([
            'api_id' => $apipostbookingorderassignmm->id,
        ]);
        $headretail->web()->create([
            'web_id' => $effective->id,
        ]);
        $headretail->web()->create([
            'web_id' => $dashboard->id
        ]);
        $headretail->web()->create([
            'web_id' => $profile->id,
        ]);
        $headretail->web()->create([
            'web_id' => $reschedule->id,
        ]);
        $headretail->web()->create([
            'web_id' => $basicDaily->id,
        ]);
        $headretail->web()->create([
            'web_id' => $basicDetail->id,
        ]);
        $headretail->web()->create([
            'web_id' => $rescheduleCreate->id,
        ]);
        //FIX: duplikat $reschedule dihapus dari $headretail
        $headretail->web()->create([
            'web_id' => $incident->id,
        ]);
        $headretail->web()->create([
            'web_id' => $incidentCreate->id,
        ]);
        $headretail->web()->create([
            'web_id' => $userConteact->id,
        ]);
        $headretail->web()->create([
            'web_id' => $item->id,
        ]);
        $headretail->web()->create([
            'web_id' => $control->id,
        ]);
        $headretail->web()->create([
            'web_id' => $controlcreate->id,
        ]);
        $headretail->web()->create([
            'web_id' => $userHistory->id,
        ]);
        $headretail->web()->create([
            'web_id' => $incidentPreview->id,
        ]);
        $headretail->web()->create([
            'web_id' => $controlPreview->id,
        ]);
        //FIX: tambah akses $controlEdit, $incidentEdit, $openinggearpage, $openinggearcreatepage, $openinggeareditpage, $openinggearpreviewpage, $closinggearpage, $closinggearcreatepage, $closinggeareditpage, $closinggearpreviewpage, $apiopeninggears, $apipostopeninggear, $apipatchopeninggear, $apideleteopeninggear, $apiclosinggears, $apipostclosinggear, $apipatchclosinggear, $apideleteclosinggear untuk $headretail
        $headretail->web()->create([
            'web_id' => $controlEdit->id,
        ]);
        $headretail->web()->create([
            'web_id' => $incidentEdit->id,
        ]);
        $headretail->web()->create([
            'web_id' => $openinggearpage->id,
        ]);
        $headretail->web()->create([
            'web_id' => $openinggearcreatepage->id,
        ]);
        $headretail->web()->create([
            'web_id' => $openinggeareditpage->id,
        ]);
        $headretail->web()->create([
            'web_id' => $openinggearpreviewpage->id,
        ]);
        $headretail->web()->create([
            'web_id' => $closinggearpage->id,
        ]);
        $headretail->web()->create([
            'web_id' => $closinggearcreatepage->id,
        ]);
        $headretail->web()->create([
            'web_id' => $closinggeareditpage->id,
        ]);
        $headretail->web()->create([
            'web_id' => $closinggearpreviewpage->id,
        ]);
        $headretail->web()->create([
            'web_id' => $sales->id,
        ]);
        $headretail->web()->create([
            'web_id' => $absences->id,
        ]);
        $headretail->api()->create([
            'api_id' => $apireschedulecreate->id,
        ]);
        $headretail->api()->create([
            'api_id' => $apireschedule->id,
        ]);
        $headretail->api()->create([
            'api_id' => $apiincidents->id,
        ]);
        $headretail->api()->create([
            'api_id' => $apipostincident->id,
        ]);
        $headretail->api()->create([
            'api_id' => $apipatchincident->id,
        ]);
        $headretail->api()->create([
            'api_id' => $apideleteincident->id,
        ]);
        $headretail->api()->create([
            'api_id' => $apibasiccreate->id,
        ]);
        $headretail->api()->create([
            'api_id' => $apibasicdone->id,
        ]);
        //FIX: duplikat $apipostincident dihapus dari $headretail
        $headretail->api()->create([
            'api_id' => $apiabsencreate->id,
        ]);
        $headretail->api()->create([
            'api_id' => $apiabsens->id,
        ]);
        $headretail->api()->create([
            'api_id' => $apiabsen->id,
        ]);
        $headretail->api()->create([
            'api_id' => $apicontract->id,
        ]);
        $headretail->api()->create([
            'api_id' => $apiaccessnotification->id,
        ]);
        $headretail->api()->create([
            'api_id' => $apiaccessunnotification->id,
        ]);
        $headretail->api()->create([
            'api_id' => $apiaccessitem->id,
        ]);
        $headretail->api()->create([
            'api_id' => $apiaccesscontrol->id,
        ]);
        $headretail->api()->create([
            'api_id' => $apiaccesscontrolbasic->id,
        ]);
        $headretail->api()->create([
            'api_id' => $apipostcontrol->id,
        ]);
        $headretail->api()->create([
            'api_id' => $apipatchcontrol->id,
        ]);
        $headretail->api()->create([
            'api_id' => $apideletecontrol->id,
        ]);
        $headretail->api()->create([
            'api_id' => $apihistoryuser->id,
        ]);
        $headretail->api()->create([
            'api_id' => $apipatchnotificationread->id,
        ]);
        $headretail->api()->create([
            'api_id' => $apiaccesscontroldetail->id,
        ]);
        $headretail->api()->create([
            'api_id' => $apiincidentdetail->id,
        ]);
        $headretail->api()->create([
            'api_id' => $apiopeninggears->id,
        ]);
        $headretail->api()->create([
            'api_id' => $apipostopeninggear->id,
        ]);
        $headretail->api()->create([
            'api_id' => $apipatchopeninggear->id,
        ]);
        $headretail->api()->create([
            'api_id' => $apideleteopeninggear->id,
        ]);
        $headretail->api()->create([
            'api_id' => $apiclosinggears->id,
        ]);
        $headretail->api()->create([
            'api_id' => $apipostclosinggear->id,
        ]);
        $headretail->api()->create([
            'api_id' => $apipatchclosinggear->id,
        ]);
        $headretail->api()->create([
            'api_id' => $apideleteclosinggear->id,
        ]);
        $headretail->api()->create([
            'api_id' => $apiaccesssales->id,
        ]);
        $headretail->api()->create([
            'api_id' => $apipostsales->id,
        ]);
        $headretail->api()->create([
            'api_id' => $apipatchsales->id,
        ]);
        $headretail->api()->create([
            'api_id' => $apideletesales->id,
        ]);
        $headretail->api()->create([
            'api_id' => $apibookingordertasksmultimedia->id,
        ]);
        $headretail->api()->create([
            'api_id' => $apibookingordertasksmultimediadone->id,
        ]);
        $staffmultimedia->web()->create([
            'web_id' => $effective->id,
        ]);
        $staffmultimedia->web()->create([
            'web_id' => $dashboard->id
        ]);
        $staffmultimedia->web()->create([
            'web_id' => $profile->id,
        ]);
        $staffmultimedia->web()->create([
            'web_id' => $reschedule->id,
        ]);
        $staffmultimedia->web()->create([
            'web_id' => $basicDaily->id,
        ]);
        $staffmultimedia->web()->create([
            'web_id' => $basicDetail->id,
        ]);
        $staffmultimedia->web()->create([
            'web_id' => $rescheduleCreate->id,
        ]);
        //FIX: duplikat $reschedule dihapus dari $staffmultimedia
        $staffmultimedia->web()->create([
            'web_id' => $incident->id,
        ]);
        $staffmultimedia->web()->create([
            'web_id' => $incidentCreate->id,
        ]);
        $staffmultimedia->web()->create([
            'web_id' => $userConteact->id,
        ]);
        $staffmultimedia->web()->create([
            'web_id' => $item->id,
        ]);
        $staffmultimedia->web()->create([
            'web_id' => $control->id,
        ]);
        $staffmultimedia->web()->create([
            'web_id' => $controlcreate->id,
        ]);
        $staffmultimedia->web()->create([
            'web_id' => $userHistory->id,
        ]);
        $staffmultimedia->web()->create([
            'web_id' => $incidentPreview->id,
        ]);
        $staffmultimedia->web()->create([
            'web_id' => $controlPreview->id,
        ]);
        //FIX: tambah akses $controlEdit, $incidentEdit, $openinggearpage, $openinggearcreatepage, $openinggeareditpage, $openinggearpreviewpage, $closinggearpage, $closinggearcreatepage, $closinggeareditpage, $closinggearpreviewpage, $apiopeninggears, $apipostopeninggear, $apipatchopeninggear, $apideleteopeninggear, $apiclosinggears, $apipostclosinggear, $apipatchclosinggear, $apideleteclosinggear untuk $staffmultimedia
        $staffmultimedia->web()->create([
            'web_id' => $controlEdit->id,
        ]);
        $staffmultimedia->web()->create([
            'web_id' => $incidentEdit->id,
        ]);
        $staffmultimedia->web()->create([
            'web_id' => $openinggearpage->id,
        ]);
        $staffmultimedia->web()->create([
            'web_id' => $openinggearcreatepage->id,
        ]);
        $staffmultimedia->web()->create([
            'web_id' => $openinggeareditpage->id,
        ]);
        $staffmultimedia->web()->create([
            'web_id' => $openinggearpreviewpage->id,
        ]);
        $staffmultimedia->web()->create([
            'web_id' => $closinggearpage->id,
        ]);
        $staffmultimedia->web()->create([
            'web_id' => $closinggearcreatepage->id,
        ]);
        $staffmultimedia->web()->create([
            'web_id' => $closinggeareditpage->id,
        ]);
        $staffmultimedia->web()->create([
            'web_id' => $closinggearpreviewpage->id,
        ]);
        $staffmultimedia->web()->create([
            'web_id' => $sales->id,
        ]);
        $staffmultimedia->web()->create([
            'web_id' => $absences->id,
        ]);
        $staffmultimedia->api()->create([
            'api_id' => $apireschedulecreate->id,
        ]);
        $staffmultimedia->api()->create([
            'api_id' => $apireschedule->id,
        ]);
        $staffmultimedia->api()->create([
            'api_id' => $apiincidents->id,
        ]);
        $staffmultimedia->api()->create([
            'api_id' => $apipostincident->id,
        ]);
        $staffmultimedia->api()->create([
            'api_id' => $apipatchincident->id,
        ]);
        $staffmultimedia->api()->create([
            'api_id' => $apideleteincident->id,
        ]);
        $staffmultimedia->api()->create([
            'api_id' => $apibasiccreate->id,
        ]);
        $staffmultimedia->api()->create([
            'api_id' => $apibasicdone->id,
        ]);
        //FIX: duplikat $apipostincident dihapus dari $staffmultimedia
        $staffmultimedia->api()->create([
            'api_id' => $apiabsencreate->id,
        ]);
        $staffmultimedia->api()->create([
            'api_id' => $apiabsens->id,
        ]);
        $staffmultimedia->api()->create([
            'api_id' => $apiabsen->id,
        ]);
        $staffmultimedia->api()->create([
            'api_id' => $apicontract->id,
        ]);
        $staffmultimedia->api()->create([
            'api_id' => $apiaccessnotification->id,
        ]);
        $staffmultimedia->api()->create([
            'api_id' => $apiaccessunnotification->id,
        ]);
        $staffmultimedia->api()->create([
            'api_id' => $apiaccessitem->id,
        ]);
        $staffmultimedia->api()->create([
            'api_id' => $apiaccesscontrol->id,
        ]);
        $staffmultimedia->api()->create([
            'api_id' => $apiaccesscontrolbasic->id,
        ]);
        $staffmultimedia->api()->create([
            'api_id' => $apipostcontrol->id,
        ]);
        $staffmultimedia->api()->create([
            'api_id' => $apipatchcontrol->id,
        ]);
        $staffmultimedia->api()->create([
            'api_id' => $apideletecontrol->id,
        ]);
        $staffmultimedia->api()->create([
            'api_id' => $apihistoryuser->id,
        ]);
        $staffmultimedia->api()->create([
            'api_id' => $apipatchnotificationread->id,
        ]);
        $staffmultimedia->api()->create([
            'api_id' => $apiaccesscontroldetail->id,
        ]);
        $staffmultimedia->api()->create([
            'api_id' => $apiincidentdetail->id,
        ]);
        $staffmultimedia->api()->create([
            'api_id' => $apiopeninggears->id,
        ]);
        $staffmultimedia->api()->create([
            'api_id' => $apipostopeninggear->id,
        ]);
        $staffmultimedia->api()->create([
            'api_id' => $apipatchopeninggear->id,
        ]);
        $staffmultimedia->api()->create([
            'api_id' => $apideleteopeninggear->id,
        ]);
        $staffmultimedia->api()->create([
            'api_id' => $apiclosinggears->id,
        ]);
        $staffmultimedia->api()->create([
            'api_id' => $apipostclosinggear->id,
        ]);
        $staffmultimedia->api()->create([
            'api_id' => $apipatchclosinggear->id,
        ]);
        $staffmultimedia->api()->create([
            'api_id' => $apideleteclosinggear->id,
        ]);
        $staffmultimedia->api()->create([
            'api_id' => $apiaccesssales->id,
        ]);
        $staffmultimedia->api()->create([
            'api_id' => $apipostsales->id,
        ]);
        $staffmultimedia->api()->create([
            'api_id' => $apipatchsales->id,
        ]);
        $staffmultimedia->api()->create([
            'api_id' => $apideletesales->id,
        ]);
        $staffmultimedia->api()->create([
            'api_id' => $apibookingordertasksmultimedia->id,
        ]);
        $staffmultimedia->api()->create([
            'api_id' => $apibookingordertasksmultimediadone->id,
        ]);
        $photographer->web()->create([
            'web_id' => $effective->id,
        ]);
        $photographer->web()->create([
            'web_id' => $dashboard->id
        ]);
        $photographer->web()->create([
            'web_id' => $profile->id,
        ]);
        $photographer->web()->create([
            'web_id' => $reschedule->id,
        ]);
        $photographer->web()->create([
            'web_id' => $basicDaily->id,
        ]);
        $photographer->web()->create([
            'web_id' => $basicDetail->id,
        ]);
        $photographer->web()->create([
            'web_id' => $rescheduleCreate->id,
        ]);
        //FIX: duplikat $reschedule dihapus dari $photographer
        $photographer->web()->create([
            'web_id' => $incident->id,
        ]);
        $photographer->web()->create([
            'web_id' => $incidentCreate->id,
        ]);
        $photographer->web()->create([
            'web_id' => $sales->id,
        ]);
        $photographer->web()->create([
            'web_id' => $userConteact->id,
        ]);
        $photographer->web()->create([
            'web_id' => $item->id,
        ]);
        $photographer->web()->create([
            'web_id' => $control->id,
        ]);
        $photographer->web()->create([
            'web_id' => $controlcreate->id,
        ]);
        $photographer->web()->create([
            'web_id' => $userHistory->id,
        ]);
        $photographer->web()->create([
            'web_id' => $incidentPreview->id,
        ]);
        $photographer->web()->create([
            'web_id' => $controlPreview->id,
        ]);
        //FIX: tambah akses $controlEdit, $incidentEdit, $openinggearpage, $openinggearcreatepage, $openinggeareditpage, $openinggearpreviewpage, $closinggearpage, $closinggearcreatepage, $closinggeareditpage, $closinggearpreviewpage, $apiopeninggears, $apipostopeninggear, $apipatchopeninggear, $apideleteopeninggear, $apiclosinggears, $apipostclosinggear, $apipatchclosinggear, $apideleteclosinggear untuk $photographer
        $photographer->web()->create([
            'web_id' => $controlEdit->id,
        ]);
        $photographer->web()->create([
            'web_id' => $incidentEdit->id,
        ]);
        $photographer->web()->create([
            'web_id' => $openinggearpage->id,
        ]);
        $photographer->web()->create([
            'web_id' => $openinggearcreatepage->id,
        ]);
        $photographer->web()->create([
            'web_id' => $openinggeareditpage->id,
        ]);
        $photographer->web()->create([
            'web_id' => $openinggearpreviewpage->id,
        ]);
        $photographer->web()->create([
            'web_id' => $closinggearpage->id,
        ]);
        $photographer->web()->create([
            'web_id' => $closinggearcreatepage->id,
        ]);
        $photographer->web()->create([
            'web_id' => $closinggeareditpage->id,
        ]);
        $photographer->web()->create([
            'web_id' => $closinggearpreviewpage->id,
        ]);
        $photographer->web()->create([
            'web_id' => $absences->id,
        ]);
        $photographer->api()->create([
            'api_id' => $apireschedulecreate->id,
        ]);
        $photographer->api()->create([
            'api_id' => $apireschedule->id,
        ]);
        $photographer->api()->create([
            'api_id' => $apiincidents->id,
        ]);
        $photographer->api()->create([
            'api_id' => $apipostincident->id,
        ]);
        $photographer->api()->create([
            'api_id' => $apipatchincident->id,
        ]);
        $photographer->api()->create([
            'api_id' => $apideleteincident->id,
        ]);
        $photographer->api()->create([
            'api_id' => $apibasiccreate->id,
        ]);
        $photographer->api()->create([
            'api_id' => $apibasicdone->id,
        ]);
        //FIX: duplikat $apipostincident dihapus dari $photographer
        $photographer->api()->create([
            'api_id' => $apiabsencreate->id,
        ]);
        $photographer->api()->create([
            'api_id' => $apiabsens->id,
        ]);
        $photographer->api()->create([
            'api_id' => $apiabsen->id,
        ]);
        $photographer->api()->create([
            'api_id' => $apipostsales->id,
        ]);
        $photographer->api()->create([
            'api_id' => $apipatchsales->id,
        ]);
        $photographer->api()->create([
            'api_id' => $apicontract->id,
        ]);
        $photographer->api()->create([
            'api_id' => $apiaccessnotification->id,
        ]);
        $photographer->api()->create([
            'api_id' => $apiaccessunnotification->id,
        ]);
        $photographer->api()->create([
            'api_id' => $apiaccessitem->id,
        ]);
        $photographer->api()->create([
            'api_id' => $apiaccesscontrol->id,
        ]);
        $photographer->api()->create([
            'api_id' => $apiaccesscontrolbasic->id,
        ]);
        $photographer->api()->create([
            'api_id' => $apipostcontrol->id,
        ]);
        $photographer->api()->create([
            'api_id' => $apipatchcontrol->id,
        ]);
        $photographer->api()->create([
            'api_id' => $apideletecontrol->id,
        ]);
        $photographer->api()->create([
            'api_id' => $apihistoryuser->id,
        ]);
        $photographer->api()->create([
            'api_id' => $apipatchnotificationread->id,
        ]);
        $photographer->api()->create([
            'api_id' => $apiaccesscontroldetail->id,
        ]);
        $photographer->api()->create([
            'api_id' => $apiincidentdetail->id,
        ]);
        $photographer->api()->create([
            'api_id' => $apiopeninggears->id,
        ]);
        $photographer->api()->create([
            'api_id' => $apipostopeninggear->id,
        ]);
        $photographer->api()->create([
            'api_id' => $apipatchopeninggear->id,
        ]);
        $photographer->api()->create([
            'api_id' => $apideleteopeninggear->id,
        ]);
        $photographer->api()->create([
            'api_id' => $apiclosinggears->id,
        ]);
        $photographer->api()->create([
            'api_id' => $apipostclosinggear->id,
        ]);
        $photographer->api()->create([
            'api_id' => $apipatchclosinggear->id,
        ]);
        $photographer->api()->create([
            'api_id' => $apideleteclosinggear->id,
        ]);
        $photographer->api()->create([
            'api_id' => $apiaccesssales->id,
        ]);
        $photographer->api()->create([
            'api_id' => $apideletesales->id,
        ]);
        $photographer->api()->create([
            'api_id' => $apibookingordertasksmultimedia->id,
        ]);
        $photographer->api()->create([
            'api_id' => $apibookingordertasksmultimediadone->id,
        ]);

        //MARKETING
        $marketing = $level3->division()->create([
            'name' => 'Marketing',
            'slug' => 'marketing',
            'description' => 'The division with the highest access rights, responsible for managing system operations, master data, and all company activities.'
        ]);
        $marketing->unit()->create([
            'unit_id' => $FH->id
        ]);
        $workmarketing = $marketing->worktime()->create([
            'work_time_id' => $fulltime->id,
            'work' => 1
        ]);
        $offmarketing = $marketing->worktime()->create([
            'work_time_id' => $fulltime->id,
            'work' => 0
        ]);
        $headmarketing = DivisionPosition::create([
            'name' => 'Head of Marketing',
            'slug' => 'head-of-marketing',
            'position_id' => $head->id,
            'division_id' => $marketing->id
        ]);
        $headmarketing->web()->create([
            'web_id' => $dailyTask->id,
        ]);
        $headmarketing->api()->create([
            'api_id' => $apidailytaskpersonal->id,
        ]);
        $headmarketing->api()->create([
            'api_id' => $apibasicapprove->id,
        ]);
        $staffmarketing = DivisionPosition::create([
            'name' => 'Staff of Marketing',
            'slug' => 'staff-of-marketing',
            'position_id' => $staff->id,
            'division_id' => $marketing->id
        ]);
        $headmarketing->web()->create([
            'web_id' => $effective->id,
        ]);
        $headmarketing->web()->create([
            'web_id' => $dashboard->id
        ]);
        $headmarketing->web()->create([
            'web_id' => $profile->id,
        ]);
        $headmarketing->web()->create([
            'web_id' => $reschedule->id,
        ]);
        $headmarketing->web()->create([
            'web_id' => $userDetail->id
        ]);
        $headmarketing->web()->create([
            'web_id' => $basicDaily->id,
        ]);
        $headmarketing->web()->create([
            'web_id' => $basicDetail->id,
        ]);
        $headmarketing->web()->create([
            'web_id' => $rescheduleCreate->id,
        ]);
        //FIX: duplikat $reschedule dihapus dari $headmarketing
        $headmarketing->web()->create([
            'web_id' => $incident->id,
        ]);
        $headmarketing->web()->create([
            'web_id' => $incidentCreate->id,
        ]);
        $headmarketing->web()->create([
            'web_id' => $userConteact->id,
        ]);
        $headmarketing->web()->create([
            'web_id' => $order->id,
        ]);
        $headmarketing->web()->create([
            'web_id' => $workorder->id,
        ]);
        $headmarketing->web()->create([
            'web_id' => $item->id,
        ]);
        $headmarketing->web()->create([
            'web_id' => $control->id,
        ]);
        $headmarketing->web()->create([
            'web_id' => $controlcreate->id,
        ]);
        $headmarketing->web()->create([
            'web_id' => $userHistory->id,
        ]);
        $headmarketing->web()->create([
            'web_id' => $scheduledaily->id,
        ]);
        $headmarketing->web()->create([
            'web_id' => $scheduledailyedit->id,
        ]);
        $headmarketing->web()->create([
            'web_id' => $incidentPreview->id,
        ]);
        $headmarketing->web()->create([
            'web_id' => $controlPreview->id,
        ]);
        $headmarketing->web()->create([
            'web_id' => $controlEdit->id,
        ]);
        $headmarketing->web()->create([
            'web_id' => $incidentEdit->id,
        ]);
        $headmarketing->web()->create([
            'web_id' => $notification->id,
        ]);
        $headmarketing->web()->create([
            'web_id' => $absences->id,
        ]);
        $headmarketing->api()->create([
            'api_id' => $apiusers->id,
        ]);
        $headmarketing->api()->create([
            'api_id' => $apischedulecreate->id,
        ]);
        $headmarketing->api()->create([
            'api_id' => $apischeduleedit->id,
        ]);
        $headmarketing->api()->create([
            'api_id' => $apireschedulecreate->id,
        ]);
        $headmarketing->api()->create([
            'api_id' => $apireschedule->id,
        ]);
        $headmarketing->api()->create([
            'api_id' => $apibasic->id,
        ]);
        $headmarketing->api()->create([
            'api_id' => $apiincidents->id,
        ]);
        $headmarketing->api()->create([
            'api_id' => $apipostincident->id,
        ]);
        $headmarketing->api()->create([
            'api_id' => $apipatchincident->id,
        ]);
        $headmarketing->api()->create([
            'api_id' => $apideleteincident->id,
        ]);
        $headmarketing->api()->create([
            'api_id' => $apibasiccreate->id,
        ]);
        $headmarketing->api()->create([
            'api_id' => $apibasicdone->id,
        ]);
        $headmarketing->api()->create([
            'api_id' => $apiabsencreate->id,
        ]);
        $headmarketing->api()->create([
            'api_id' => $apiabsens->id,
        ]);
        $headmarketing->api()->create([
            'api_id' => $apiabsen->id,
        ]);
        $headmarketing->api()->create([
            'api_id' => $apicontract->id,
        ]);
        $headmarketing->api()->create([
            'api_id' => $apiaccessorder->id,
        ]);
        $headmarketing->api()->create([
            'api_id' => $apipostorder->id,
        ]);
        $headmarketing->api()->create([
            'api_id' => $apipatchorder->id,
        ]);
        $headmarketing->api()->create([
            'api_id' => $apiaccessnotification->id,
        ]);
        $headmarketing->api()->create([
            'api_id' => $apiaccessunnotification->id,
        ]);
        $headmarketing->api()->create([
            'api_id' => $apipostnotification->id,
        ]);
        $headmarketing->api()->create([
            'api_id' => $apipatchnotification->id,
        ]);
        $headmarketing->api()->create([
            'api_id' => $apideletenotification->id,
        ]);
        $headmarketing->api()->create([
            'api_id' => $apiaccessworkorder->id,
        ]);
        $headmarketing->api()->create([
            'api_id' => $apipostworkorder->id,
        ]);
        $headmarketing->api()->create([
            'api_id' => $apipatchworkorder->id,
        ]);
        $headmarketing->api()->create([
            'api_id' => $apideleteworkorder->id,
        ]);
        $headmarketing->api()->create([
            'api_id' => $apiaccessitem->id,
        ]);
        $headmarketing->api()->create([
            'api_id' => $apiaccesscontrol->id,
        ]);
        $headmarketing->api()->create([
            'api_id' => $apiaccesscontrolbasic->id,
        ]);
        $headmarketing->api()->create([
            'api_id' => $apipostcontrol->id,
        ]);
        $headmarketing->api()->create([
            'api_id' => $apipatchcontrol->id,
        ]);
        $headmarketing->api()->create([
            'api_id' => $apideletecontrol->id,
        ]);
        $headmarketing->api()->create([
            'api_id' => $apihistoryuser->id,
        ]);
        $headmarketing->api()->create([
            'api_id' => $apipatchnotificationread->id,
        ]);
        $headmarketing->api()->create([
            'api_id' => $apiaccesscontroldetail->id,
        ]);
        $headmarketing->api()->create([
            'api_id' => $apiincidentdetail->id,
        ]);
        $headmarketing->api()->create([
            'api_id' => $apipostcontrolapprove->id,
        ]);
        $headmarketing->api()->create([
            'api_id' => $apipostincidentapprove->id,
        ]);

        $staffmarketing->web()->create([
            'web_id' => $effective->id,
        ]);
        $staffmarketing->web()->create([
            'web_id' => $dashboard->id
        ]);
        $staffmarketing->web()->create([
            'web_id' => $profile->id,
        ]);
        $staffmarketing->web()->create([
            'web_id' => $reschedule->id,
        ]);
        $staffmarketing->web()->create([
            'web_id' => $basicDaily->id,
        ]);
        $staffmarketing->web()->create([
            'web_id' => $basicDetail->id,
        ]);
        $staffmarketing->web()->create([
            'web_id' => $rescheduleCreate->id,
        ]);
        $staffmarketing->web()->create([
            'web_id' => $incident->id,
        ]);
        $staffmarketing->web()->create([
            'web_id' => $incidentCreate->id,
        ]);
        $staffmarketing->web()->create([
            'web_id' => $userConteact->id,
        ]);
        $staffmarketing->web()->create([
            'web_id' => $item->id,
        ]);
        $staffmarketing->web()->create([
            'web_id' => $control->id,
        ]);
        $staffmarketing->web()->create([
            'web_id' => $controlcreate->id,
        ]);
        $staffmarketing->web()->create([
            'web_id' => $userHistory->id,
        ]);
        $staffmarketing->web()->create([
            'web_id' => $incidentPreview->id,
        ]);
        $staffmarketing->web()->create([
            'web_id' => $controlPreview->id,
        ]);
        $staffmarketing->web()->create([
            'web_id' => $controlEdit->id,
        ]);
        $staffmarketing->web()->create([
            'web_id' => $incidentEdit->id,
        ]);
        $staffmarketing->web()->create([
            'web_id' => $absences->id,
        ]);
        $staffmarketing->api()->create([
            'api_id' => $apireschedulecreate->id,
        ]);
        $staffmarketing->api()->create([
            'api_id' => $apireschedule->id,
        ]);
        $staffmarketing->api()->create([
            'api_id' => $apiincidents->id,
        ]);
        $staffmarketing->api()->create([
            'api_id' => $apipostincident->id,
        ]);
        $staffmarketing->api()->create([
            'api_id' => $apipatchincident->id,
        ]);
        $staffmarketing->api()->create([
            'api_id' => $apideleteincident->id,
        ]);
        $staffmarketing->api()->create([
            'api_id' => $apibasiccreate->id,
        ]);
        $staffmarketing->api()->create([
            'api_id' => $apibasicdone->id,
        ]);
        $staffmarketing->api()->create([
            'api_id' => $apiabsencreate->id,
        ]);
        $staffmarketing->api()->create([
            'api_id' => $apiabsens->id,
        ]);
        $staffmarketing->api()->create([
            'api_id' => $apiabsen->id,
        ]);
        $staffmarketing->api()->create([
            'api_id' => $apicontract->id,
        ]);
        $staffmarketing->api()->create([
            'api_id' => $apiaccessnotification->id,
        ]);
        $staffmarketing->api()->create([
            'api_id' => $apiaccessunnotification->id,
        ]);
        $staffmarketing->api()->create([
            'api_id' => $apiaccessitem->id,
        ]);
        $staffmarketing->api()->create([
            'api_id' => $apiaccesscontrol->id,
        ]);
        $staffmarketing->api()->create([
            'api_id' => $apiaccesscontrolbasic->id,
        ]);
        $staffmarketing->api()->create([
            'api_id' => $apipostcontrol->id,
        ]);
        $staffmarketing->api()->create([
            'api_id' => $apipatchcontrol->id,
        ]);
        $staffmarketing->api()->create([
            'api_id' => $apideletecontrol->id,
        ]);
        $staffmarketing->api()->create([
            'api_id' => $apihistoryuser->id,
        ]);
        $staffmarketing->api()->create([
            'api_id' => $apipatchnotificationread->id,
        ]);
        $staffmarketing->api()->create([
            'api_id' => $apiaccesscontroldetail->id,
        ]);
        $staffmarketing->api()->create([
            'api_id' => $apiincidentdetail->id,
        ]);

        //AWF
        $awf = $level3->division()->create([
            'name' => 'AWF',
            'slug' => 'awf',
            'description' => 'The division with the highest access rights, responsible for managing system operations, master data, and all company activities.'
        ]);
        $awf->unit()->create([
            'unit_id' => $BH->id
        ]);
        $workawf = $awf->worktime()->create([
            'work_time_id' => $fulltime->id,
            'work' => 1
        ]);
        $offawf = $awf->worktime()->create([
            'work_time_id' => $fulltime->id,
            'work' => 0
        ]);
        $headawf = DivisionPosition::create([
            'name' => 'Head of AWF',
            'slug' => 'head-of-awf',
            'position_id' => $head->id,
            'division_id' => $awf->id
        ]);
        $headawf->web()->create([
            'web_id' => $dailyTask->id,
        ]);
        $headawf->api()->create([
            'api_id' => $apidailytaskpersonal->id,
        ]);
        $headawf->api()->create([
            'api_id' => $apibasicapprove->id,
        ]);
        $veterinary = DivisionPosition::create([
            'name' => 'Veterinary',
            'slug' => 'veterinary',
            'position_id' => $staff->id,
            'division_id' => $awf->id
        ]);
        $habitat = DivisionPosition::create([
            'name' => 'Habitat',
            'slug' => 'habitat',
            'position_id' => $staff->id,
            'division_id' => $awf->id
        ]);
        $fishroom = DivisionPosition::create([
            'name' => 'Fishroom',
            'slug' => 'fishroom',
            'position_id' => $staff->id,
            'division_id' => $awf->id
        ]);
        $staffawf = DivisionPosition::create([
            'name' => 'Staff of AWF',
            'slug' => 'staff-of-awf',
            'position_id' => $staff->id,
            'division_id' => $awf->id
        ]);
        $assistanawf = DivisionPosition::create([
            'name' => 'Assistan Trainer',
            //FIX: slug sebelumnya 'assistan-trainer' (typo)
            'slug' => 'assistant-trainer',
            'position_id' => $staff->id,
            'division_id' => $awf->id
        ]);
        $assistanawf->api()->create([
            'api_id' => $apibasicdone->id,
        ]);
        $apprentice = DivisionPosition::create([
            'name' => 'Apprentice',
            'slug' => 'apprentice',
            'position_id' => $staff->id,
            'division_id' => $awf->id
        ]);
        $apprentice->api()->create([
            'api_id' => $apibasicdone->id,
        ]);
        $peralihan = DivisionPosition::create([
            'name' => 'Peralihan',
            'slug' => 'peralihan',
            'position_id' => $staff->id,
            'division_id' => $awf->id
        ]);
        $peralihan->api()->create([
            'api_id' => $apibasicdone->id,
        ]);
        $sustainable = DivisionPosition::create([
            'name' => 'Sustainable Development',
            'slug' => 'sustainable-development',
            'position_id' => $staff->id,
            'division_id' => $awf->id
        ]);
        $headawf->web()->create([
            'web_id' => $effective->id,
        ]);
        $headawf->web()->create([
            'web_id' => $dashboard->id
        ]);
        $headawf->web()->create([
            'web_id' => $profile->id,
        ]);
        $headawf->web()->create([
            'web_id' => $userDetail->id
        ]);
        $headawf->web()->create([
            'web_id' => $reschedule->id,
        ]);
        $headawf->web()->create([
            'web_id' => $basicDaily->id,
        ]);
        $headawf->web()->create([
            'web_id' => $basicDetail->id,
        ]);
        $headawf->web()->create([
            'web_id' => $rescheduleCreate->id,
        ]);
        //FIX: duplikat $reschedule dihapus dari $headawf
        $headawf->web()->create([
            'web_id' => $incident->id,
        ]);
        $headawf->web()->create([
            'web_id' => $incidentCreate->id,
        ]);
        $headawf->web()->create([
            'web_id' => $sales->id,
        ]);
        $headawf->web()->create([
            'web_id' => $userConteact->id,
        ]);
        $headawf->web()->create([
            'web_id' => $order->id,
        ]);
        $headawf->web()->create([
            'web_id' => $notification->id,
        ]);
        $headawf->web()->create([
            'web_id' => $mammalsreport->id,
        ]);
        $headawf->web()->create([
            'web_id' => $diets->id,
        ]);
        $headawf->web()->create([
            'web_id' => $workorder->id,
        ]);
        $headawf->web()->create([
            'web_id' => $item->id,
        ]);
        $headawf->web()->create([
            'web_id' => $control->id,
        ]);
        $headawf->web()->create([
            'web_id' => $controlcreate->id,
        ]);
        $headawf->web()->create([
            'web_id' => $scheduledaily->id,
        ]);
        $headawf->web()->create([
            'web_id' => $scheduledailyedit->id,
        ]);
        $headawf->web()->create([
            'web_id' => $userHistory->id,
        ]);
        $headawf->web()->create([
            'web_id' => $incidentPreview->id,
        ]);
        $headawf->web()->create([
            'web_id' => $controlPreview->id,
        ]);
        $headawf->web()->create([
            'web_id' => $controlEdit->id,
        ]);
        $headawf->web()->create([
            'web_id' => $incidentEdit->id,
        ]);
        $headawf->web()->create([
            'web_id' => $bookingassignawf->id,
        ]);
        $headawf->web()->create([
            'web_id' => $absences->id,
        ]);
        $headawf->web()->create([
            'web_id' => $cbc->id,
        ]);
        $headawf->web()->create([
            'web_id' => $cbcPreview->id,
        ]);
        $headawf->web()->create([
            'web_id' => $chimestry->id,
        ]);
        $headawf->web()->create([
            'web_id' => $chimestryPreview->id,
        ]);
        $headawf->api()->create([
            'api_id' => $apiusers->id,
        ]);
        $headawf->api()->create([
            'api_id' => $apischedulecreate->id,
        ]);
        $headawf->api()->create([
            'api_id' => $apischeduleedit->id,
        ]);
        $headawf->api()->create([
            'api_id' => $apireschedulecreate->id,
        ]);
        $headawf->api()->create([
            'api_id' => $apireschedule->id,
        ]);
        $headawf->api()->create([
            'api_id' => $apibasic->id,
        ]);
        $headawf->api()->create([
            'api_id' => $apiincidents->id,
        ]);
        $headawf->api()->create([
            'api_id' => $apipostincident->id,
        ]);
        $headawf->api()->create([
            'api_id' => $apipatchincident->id,
        ]);
        $headawf->api()->create([
            'api_id' => $apideleteincident->id,
        ]);
        $headawf->api()->create([
            'api_id' => $apibasiccreate->id,
        ]);
        $headawf->api()->create([
            'api_id' => $apibasicdone->id,
        ]);
        $headawf->api()->create([
            'api_id' => $apiabsencreate->id,
        ]);
        $headawf->api()->create([
            'api_id' => $apiabsens->id,
        ]);
        $headawf->api()->create([
            'api_id' => $apiabsen->id,
        ]);
        $headawf->api()->create([
            'api_id' => $apiaccesssales->id,
        ]);
        $headawf->api()->create([
            'api_id' => $apipostsales->id,
        ]);
        $headawf->api()->create([
            'api_id' => $apipatchsales->id,
        ]);
        $headawf->api()->create([
            'api_id' => $apideletesales->id,
        ]);
        $headawf->api()->create([
            'api_id' => $apicontract->id,
        ]);
        $headawf->api()->create([
            'api_id' => $apiaccessorder->id,
        ]);
        $headawf->api()->create([
            'api_id' => $apipostorder->id,
        ]);
        $headawf->api()->create([
            'api_id' => $apipatchorder->id,
        ]);
        $headawf->api()->create([
            'api_id' => $apiaccessnotification->id,
        ]);
        $headawf->api()->create([
            'api_id' => $apiaccessunnotification->id,
        ]);
        $headawf->api()->create([
            'api_id' => $apipostnotification->id,
        ]);
        $headawf->api()->create([
            'api_id' => $apipatchnotification->id,
        ]);
        $headawf->api()->create([
            'api_id' => $apideletenotification->id,
        ]);
        $headawf->api()->create([
            'api_id' => $apiaccessmamalreport->id,
        ]);
        $headawf->api()->create([
            'api_id' => $apipostmamalreport->id,
        ]);
        $headawf->api()->create([
            'api_id' => $apipatchmamalreport->id,
        ]);
        $headawf->api()->create([
            'api_id' => $apideletemamalreport->id,
        ]);
        $headawf->api()->create([
            'api_id' => $apiaccessdiet->id,
        ]);
        $headawf->api()->create([
            'api_id' => $apipatchdietexecute->id,
        ]);
        $headawf->api()->create([
            'api_id' => $apiaccessworkorder->id,
        ]);
        $headawf->api()->create([
            'api_id' => $apipostworkorder->id,
        ]);
        $headawf->api()->create([
            'api_id' => $apipatchworkorder->id,
        ]);
        $headawf->api()->create([
            'api_id' => $apideleteworkorder->id,
        ]);
        $headawf->api()->create([
            'api_id' => $apiaccessitem->id,
        ]);
        $headawf->api()->create([
            'api_id' => $apiaccesscontrol->id,
        ]);
        $headawf->api()->create([
            'api_id' => $apiaccesscontrolbasic->id,
        ]);
        $headawf->api()->create([
            'api_id' => $apipostcontrol->id,
        ]);
        $headawf->api()->create([
            'api_id' => $apipatchcontrol->id,
        ]);
        $headawf->api()->create([
            'api_id' => $apideletecontrol->id,
        ]);
        $headawf->api()->create([
            'api_id' => $apihistoryuser->id,
        ]);
        $headawf->api()->create([
            'api_id' => $apipatchnotificationread->id,
        ]);
        $headawf->api()->create([
            'api_id' => $apiaccesscontroldetail->id,
        ]);
        $headawf->api()->create([
            'api_id' => $apiincidentdetail->id,
        ]);
        $headawf->api()->create([
            'api_id' => $apipostcontrolapprove->id,
        ]);
        $headawf->api()->create([
            'api_id' => $apipostincidentapprove->id,
        ]);
        $headawf->api()->create([
            'api_id' => $apipostbookingorderAssignbyAWF->id,
        ]);
        $headawf->api()->create([
            'api_id' => $apibookings->id,
        ]);
        $headawf->api()->create([
            'api_id' => $apiaccesscbc->id,
        ]);
        $headawf->api()->create([
            'api_id' => $apiaccesschimestry->id,
        ]);
        $headawf->api()->create([
            'api_id' => $apipostcbcapproval->id,
        ]);
        $headawf->api()->create([
            'api_id' => $apipostchimestryapproval->id,
        ]);
        $veterinary->web()->create([
            'web_id' => $effective->id,
        ]);
        $veterinary->web()->create([
            'web_id' => $dashboard->id
        ]);
        $veterinary->web()->create([
            'web_id' => $profile->id,
        ]);
        $veterinary->web()->create([
            'web_id' => $reschedule->id,
        ]);
        $veterinary->web()->create([
            'web_id' => $basicDaily->id,
        ]);
        $veterinary->web()->create([
            'web_id' => $basicDetail->id,
        ]);
        $veterinary->web()->create([
            'web_id' => $rescheduleCreate->id,
        ]);
        //FIX: duplikat $reschedule dihapus dari $veterinary
        $veterinary->web()->create([
            'web_id' => $incident->id,
        ]);
        $veterinary->web()->create([
            'web_id' => $incidentCreate->id,
        ]);
        $veterinary->web()->create([
            'web_id' => $healthcheck->id,
        ]);
        $veterinary->web()->create([
            'web_id' => $userConteact->id,
        ]);
        $veterinary->web()->create([
            'web_id' => $order->id,
        ]);
        $veterinary->web()->create([
            'web_id' => $mammalsreport->id,
        ]);
        $veterinary->web()->create([
            'web_id' => $diets->id,
        ]);
        $veterinary->web()->create([
            'web_id' => $item->id,
        ]);
        $veterinary->web()->create([
            'web_id' => $control->id,
        ]);
        $veterinary->web()->create([
            'web_id' => $controlcreate->id,
        ]);
        $veterinary->web()->create([
            'web_id' => $userHistory->id,
        ]);
        $veterinary->web()->create([
            'web_id' => $incidentPreview->id,
        ]);
        $veterinary->web()->create([
            'web_id' => $controlPreview->id,
        ]);
        $veterinary->web()->create([
            'web_id' => $sales->id,
        ]);
        $veterinary->web()->create([
            'web_id' => $controlEdit->id,
        ]);
        $veterinary->web()->create([
            'web_id' => $incidentEdit->id,
        ]);
        $veterinary->web()->create([
            'web_id' => $absences->id,
        ]);
        $veterinary->web()->create([
            'web_id' => $cbc->id,
        ]);
        $veterinary->web()->create([
            'web_id' => $cbcPreview->id,
        ]);
        $veterinary->web()->create([
            'web_id' => $cbcCreate->id,
        ]);
        $veterinary->web()->create([
            'web_id' => $cbcEdit->id,
        ]);
        $veterinary->web()->create([
            'web_id' => $chimestry->id,
        ]);
        $veterinary->web()->create([
            'web_id' => $chimestryPreview->id,
        ]);
        $veterinary->web()->create([
            'web_id' => $chimestryCreate->id,
        ]);
        $veterinary->web()->create([
            'web_id' => $chimestryEdit->id,
        ]);
        $veterinary->api()->create([
            'api_id' => $apireschedulecreate->id,
        ]);
        $veterinary->api()->create([
            'api_id' => $apireschedule->id,
        ]);
        $veterinary->api()->create([
            'api_id' => $apiincidents->id,
        ]);
        $veterinary->api()->create([
            'api_id' => $apipostincident->id,
        ]);
        $veterinary->api()->create([
            'api_id' => $apipatchincident->id,
        ]);
        $veterinary->api()->create([
            'api_id' => $apideleteincident->id,
        ]);
        $veterinary->api()->create([
            'api_id' => $apibasiccreate->id,
        ]);
        $veterinary->api()->create([
            'api_id' => $apibasicdone->id,
        ]);
        //FIX: duplikat $apipostincident dihapus dari $veterinary
        $veterinary->api()->create([
            'api_id' => $apiabsencreate->id,
        ]);
        $veterinary->api()->create([
            'api_id' => $apiabsens->id,
        ]);
        $veterinary->api()->create([
            'api_id' => $apiabsen->id,
        ]);
        $veterinary->api()->create([
            'api_id' => $apihealthcheck->id,
        ]);
        $veterinary->api()->create([
            'api_id' => $apiposthealthcheck->id,
        ]);
        $veterinary->api()->create([
            'api_id' => $apipatchhealthcheck->id,
        ]);
        $veterinary->api()->create([
            'api_id' => $apicontract->id,
        ]);
        $veterinary->api()->create([
            'api_id' => $apiaccessorder->id,
        ]);
        $veterinary->api()->create([
            'api_id' => $apipostorder->id,
        ]);
        $veterinary->api()->create([
            'api_id' => $apipatchorder->id,
        ]);
        $veterinary->api()->create([
            'api_id' => $apiaccessnotification->id,
        ]);
        $veterinary->api()->create([
            'api_id' => $apiaccessunnotification->id,
        ]);
        $veterinary->api()->create([
            'api_id' => $apiaccessmamalreport->id,
        ]);
        $veterinary->api()->create([
            'api_id' => $apipostmamalreportvet->id,
        ]);
        $veterinary->api()->create([
            'api_id' => $apipatchmamalreportvet->id,
        ]);
        $veterinary->api()->create([
            'api_id' => $apipatchdietapprove->id,
        ]);
        $veterinary->api()->create([
            'api_id' => $apiaccessdiet->id,
        ]);
        $veterinary->api()->create([
            'api_id' => $apiaccessitem->id,
        ]);
        $veterinary->api()->create([
            'api_id' => $apiaccesscontrol->id,
        ]);
        $veterinary->api()->create([
            'api_id' => $apiaccesscontrolbasic->id,
        ]);
        $veterinary->api()->create([
            'api_id' => $apipostcontrol->id,
        ]);
        $veterinary->api()->create([
            'api_id' => $apipatchcontrol->id,
        ]);
        $veterinary->api()->create([
            'api_id' => $apideletecontrol->id,
        ]);
        $veterinary->api()->create([
            'api_id' => $apihistoryuser->id,
        ]);
        $veterinary->api()->create([
            'api_id' => $apipatchnotificationread->id,
        ]);
        $veterinary->api()->create([
            'api_id' => $apiaccesscontroldetail->id,
        ]);
        $veterinary->api()->create([
            'api_id' => $apiincidentdetail->id,
        ]);
        $veterinary->api()->create([
            'api_id' => $apiaccesssales->id,
        ]);
        $veterinary->api()->create([
            'api_id' => $apipostsales->id,
        ]);
        $veterinary->api()->create([
            'api_id' => $apipatchsales->id,
        ]);
        $veterinary->api()->create([
            'api_id' => $apideletesales->id,
        ]);
        $veterinary->api()->create([
            'api_id' => $apibookingordertasks->id,
        ]);
        $veterinary->api()->create([
            'api_id' => $apipostbookingorderAssignbyAWFtask->id,
        ]);
        $veterinary->api()->create([
            'api_id' => $apiaccesscbc->id,
        ]);
        $veterinary->api()->create([
            'api_id' => $apiaccesschimestry->id,
        ]);
        $veterinary->api()->create([
            'api_id' => $apipostcbc->id,
        ]);
        $veterinary->api()->create([
            'api_id' => $apipatchcbc->id,
        ]);
        $veterinary->api()->create([
            'api_id' => $apideletecbc->id,
        ]);
        $veterinary->api()->create([
            'api_id' => $apipostchimestry->id,
        ]);
        $veterinary->api()->create([
            'api_id' => $apipatchchimestry->id,
        ]);
        $veterinary->api()->create([
            'api_id' => $apideletechimestry->id,
        ]);
        $habitat->web()->create([
            'web_id' => $effective->id,
        ]);
        $habitat->web()->create([
            'web_id' => $dashboard->id
        ]);
        $habitat->web()->create([
            'web_id' => $profile->id,
        ]);
        $habitat->web()->create([
            'web_id' => $reschedule->id,
        ]);
        $habitat->web()->create([
            'web_id' => $basicDaily->id,
        ]);
        $habitat->web()->create([
            'web_id' => $basicDetail->id,
        ]);
        $habitat->web()->create([
            'web_id' => $rescheduleCreate->id,
        ]);
        //FIX: duplikat $reschedule dihapus dari $habitat
        $habitat->web()->create([
            'web_id' => $incident->id,
        ]);
        $habitat->web()->create([
            'web_id' => $incidentCreate->id,
        ]);
        $habitat->web()->create([
            'web_id' => $userConteact->id,
        ]);
        $habitat->web()->create([
            'web_id' => $order->id,
        ]);
        $habitat->web()->create([
            'web_id' => $mammalsreport->id,
        ]);
        $habitat->web()->create([
            'web_id' => $item->id,
        ]);
        $habitat->web()->create([
            'web_id' => $control->id,
        ]);
        $habitat->web()->create([
            'web_id' => $controlcreate->id,
        ]);
        $habitat->web()->create([
            'web_id' => $userHistory->id,
        ]);
        $habitat->web()->create([
            'web_id' => $incidentPreview->id,
        ]);
        $habitat->web()->create([
            'web_id' => $controlPreview->id,
        ]);
        $habitat->web()->create([
            'web_id' => $sales->id,
        ]);
        //FIX: tambah akses $controlEdit, $incidentEdit untuk $habitat
        $habitat->web()->create([
            'web_id' => $controlEdit->id,
        ]);
        $habitat->web()->create([
            'web_id' => $incidentEdit->id,
        ]);
        $habitat->web()->create([
            'web_id' => $absences->id,
        ]);
        $habitat->api()->create([
            'api_id' => $apireschedulecreate->id,
        ]);
        $habitat->api()->create([
            'api_id' => $apireschedule->id,
        ]);
        $habitat->api()->create([
            'api_id' => $apiincidents->id,
        ]);
        $habitat->api()->create([
            'api_id' => $apipostincident->id,
        ]);
        $habitat->api()->create([
            'api_id' => $apipatchincident->id,
        ]);
        $habitat->api()->create([
            'api_id' => $apideleteincident->id,
        ]);
        $habitat->api()->create([
            'api_id' => $apibasiccreate->id,
        ]);
        $habitat->api()->create([
            'api_id' => $apibasicdone->id,
        ]);
        $habitat->api()->create([
            'api_id' => $apibookingordertasks->id,
        ]);
        $habitat->api()->create([
            'api_id' => $apipostbookingorderAssignbyAWFtask->id,
        ]);
        //FIX: duplikat $apipostincident dihapus dari $habitat
        $habitat->api()->create([
            'api_id' => $apiabsencreate->id,
        ]);
        $habitat->api()->create([
            'api_id' => $apiabsens->id,
        ]);
        $habitat->api()->create([
            'api_id' => $apiabsen->id,
        ]);
        $habitat->api()->create([
            'api_id' => $apicontract->id,
        ]);
        $habitat->api()->create([
            'api_id' => $apiaccessorder->id,
        ]);
        $habitat->api()->create([
            'api_id' => $apipostorder->id,
        ]);
        $habitat->api()->create([
            'api_id' => $apipatchorder->id,
        ]);
        $habitat->api()->create([
            'api_id' => $apiaccessmamalreport->id,
        ]);
        $habitat->api()->create([
            'api_id' => $apipostmamalreport->id,
        ]);
        $habitat->api()->create([
            'api_id' => $apipatchmamalreport->id,
        ]);
        $habitat->api()->create([
            'api_id' => $apideletemamalreport->id,
        ]);
        $habitat->api()->create([
            'api_id' => $apiaccessitem->id,
        ]);
        $habitat->api()->create([
            'api_id' => $apiaccesscontrol->id,
        ]);
        $habitat->api()->create([
            'api_id' => $apiaccesscontrolbasic->id,
        ]);
        $habitat->api()->create([
            'api_id' => $apipostcontrol->id,
        ]);
        $habitat->api()->create([
            'api_id' => $apipatchcontrol->id,
        ]);
        $habitat->api()->create([
            'api_id' => $apideletecontrol->id,
        ]);
        $habitat->api()->create([
            'api_id' => $apihistoryuser->id,
        ]);
        $habitat->api()->create([
            'api_id' => $apipatchnotificationread->id,
        ]);
        $habitat->api()->create([
            'api_id' => $apiaccesscontroldetail->id,
        ]);
        $habitat->api()->create([
            'api_id' => $apiincidentdetail->id,
        ]);
        //FIX: pasang API Access Unread Notifications ke $habitat (sebelumnya belum terpasang)
        $habitat->api()->create([
            'api_id' => $apiaccessunnotification->id,
        ]);
        $habitat->api()->create([
            'api_id' => $apiaccesssales->id,
        ]);
        $habitat->api()->create([
            'api_id' => $apipostsales->id,
        ]);
        $habitat->api()->create([
            'api_id' => $apipatchsales->id,
        ]);
        $habitat->api()->create([
            'api_id' => $apideletesales->id,
        ]);
        $fishroom->web()->create([
            'web_id' => $effective->id,
        ]);
        $fishroom->web()->create([
            'web_id' => $dashboard->id
        ]);
        $fishroom->web()->create([
            'web_id' => $profile->id,
        ]);
        $fishroom->web()->create([
            'web_id' => $reschedule->id,
        ]);
        $fishroom->web()->create([
            'web_id' => $basicDaily->id,
        ]);
        $fishroom->web()->create([
            'web_id' => $basicDetail->id,
        ]);
        $fishroom->web()->create([
            'web_id' => $rescheduleCreate->id,
        ]);
        //FIX: duplikat $reschedule dihapus dari $fishroom
        $fishroom->web()->create([
            'web_id' => $incident->id,
        ]);
        $fishroom->web()->create([
            'web_id' => $incidentCreate->id,
        ]);
        $fishroom->web()->create([
            'web_id' => $consumption->id,
        ]);
        $fishroom->web()->create([
            'web_id' => $userConteact->id,
        ]);
        $fishroom->web()->create([
            'web_id' => $order->id,
        ]);
        $fishroom->web()->create([
            'web_id' => $diets->id,
        ]);
        $fishroom->web()->create([
            'web_id' => $mammalsreport->id,
        ]);
        $fishroom->web()->create([
            'web_id' => $item->id,
        ]);
        $fishroom->web()->create([
            'web_id' => $control->id,
        ]);
        $fishroom->web()->create([
            'web_id' => $controlcreate->id,
        ]);
        $fishroom->web()->create([
            'web_id' => $userHistory->id,
        ]);
        $fishroom->web()->create([
            'web_id' => $incidentPreview->id,
        ]);
        $fishroom->web()->create([
            'web_id' => $controlPreview->id,
        ]);
        $fishroom->web()->create([
            'web_id' => $sales->id,
        ]);
        //FIX: tambah akses $controlEdit, $incidentEdit untuk $fishroom
        $fishroom->web()->create([
            'web_id' => $controlEdit->id,
        ]);
        $fishroom->web()->create([
            'web_id' => $incidentEdit->id,
        ]);
        $fishroom->web()->create([
            'web_id' => $absences->id,
        ]);
        $fishroom->api()->create([
            'api_id' => $apireschedulecreate->id,
        ]);
        $fishroom->api()->create([
            'api_id' => $apireschedule->id,
        ]);
        $fishroom->api()->create([
            'api_id' => $apiincidents->id,
        ]);
        $fishroom->api()->create([
            'api_id' => $apipostincident->id,
        ]);
        $fishroom->api()->create([
            'api_id' => $apipatchincident->id,
        ]);
        $fishroom->api()->create([
            'api_id' => $apideleteincident->id,
        ]);
        $fishroom->api()->create([
            'api_id' => $apibasiccreate->id,
        ]);
        $fishroom->api()->create([
            'api_id' => $apibasicdone->id,
        ]);
        //FIX: duplikat $apipostincident dihapus dari $fishroom
        $fishroom->api()->create([
            'api_id' => $apiabsencreate->id,
        ]);
        $fishroom->api()->create([
            'api_id' => $apiabsens->id,
        ]);
        $fishroom->api()->create([
            'api_id' => $apiabsen->id,
        ]);
        $fishroom->api()->create([
            'api_id' => $apiconsumption->id,
        ]);
        $fishroom->api()->create([
            'api_id' => $apipostconsumption->id,
        ]);
        $fishroom->api()->create([
            'api_id' => $apipatchconsumption->id,
        ]);
        $fishroom->api()->create([
            'api_id' => $apicontract->id,
        ]);
        $fishroom->api()->create([
            'api_id' => $apiaccessorder->id,
        ]);
        $fishroom->api()->create([
            'api_id' => $apipostorder->id,
        ]);
        $fishroom->api()->create([
            'api_id' => $apipatchorder->id,
        ]);
        $fishroom->api()->create([
            'api_id' => $apiaccessnotification->id,
        ]);
        $fishroom->api()->create([
            'api_id' => $apiaccessunnotification->id,
        ]);
        $fishroom->api()->create([
            'api_id' => $apiaccessdiet->id,
        ]);
        $fishroom->api()->create([
            'api_id' => $apipostdiet->id,
        ]);
        $fishroom->api()->create([
            'api_id' => $apipatchdiet->id,
        ]);
        $fishroom->api()->create([
            'api_id' => $apideletediet->id,
        ]);
        $fishroom->api()->create([
            'api_id' => $apiaccessmamalreport->id,
        ]);
        $fishroom->api()->create([
            'api_id' => $apipostmamalreport->id,
        ]);
        $fishroom->api()->create([
            'api_id' => $apipatchmamalreport->id,
        ]);
        $fishroom->api()->create([
            'api_id' => $apideletemamalreport->id,
        ]);
        $fishroom->api()->create([
            'api_id' => $apiaccessitem->id,
        ]);
        $fishroom->api()->create([
            'api_id' => $apiaccesscontrol->id,
        ]);
        $fishroom->api()->create([
            'api_id' => $apiaccesscontrolbasic->id,
        ]);
        $fishroom->api()->create([
            'api_id' => $apipostcontrol->id,
        ]);
        $fishroom->api()->create([
            'api_id' => $apipatchcontrol->id,
        ]);
        $fishroom->api()->create([
            'api_id' => $apideletecontrol->id,
        ]);
        $fishroom->api()->create([
            'api_id' => $apihistoryuser->id,
        ]);
        $fishroom->api()->create([
            'api_id' => $apipatchnotificationread->id,
        ]);
        $fishroom->api()->create([
            'api_id' => $apiaccesscontroldetail->id,
        ]);
        $fishroom->api()->create([
            'api_id' => $apiincidentdetail->id,
        ]);
        $fishroom->api()->create([
            'api_id' => $apiaccesssales->id,
        ]);
        $fishroom->api()->create([
            'api_id' => $apipostsales->id,
        ]);
        $fishroom->api()->create([
            'api_id' => $apipatchsales->id,
        ]);
        $fishroom->api()->create([
            'api_id' => $apideletesales->id,
        ]);
        $fishroom->api()->create([
            'api_id' => $apibookingordertasks->id,
        ]);
        $fishroom->api()->create([
            'api_id' => $apipostbookingorderAssignbyAWFtask->id,
        ]);
        $staffawf->web()->create([
            'web_id' => $effective->id,
        ]);
        $staffawf->web()->create([
            'web_id' => $dashboard->id
        ]);
        $staffawf->web()->create([
            'web_id' => $profile->id,
        ]);
        $staffawf->web()->create([
            'web_id' => $reschedule->id,
        ]);
        $staffawf->web()->create([
            'web_id' => $basicDaily->id,
        ]);
        $staffawf->web()->create([
            'web_id' => $basicDetail->id,
        ]);
        $staffawf->web()->create([
            'web_id' => $rescheduleCreate->id,
        ]);
        //FIX: duplikat $reschedule dihapus dari $staffawf
        $staffawf->web()->create([
            'web_id' => $incident->id,
        ]);
        $staffawf->web()->create([
            'web_id' => $incidentCreate->id,
        ]);
        $staffawf->web()->create([
            'web_id' => $sales->id,
        ]);
        $staffawf->web()->create([
            'web_id' => $userConteact->id,
        ]);
        $staffawf->web()->create([
            'web_id' => $mammalsreport->id,
        ]);
        $staffawf->web()->create([
            'web_id' => $item->id,
        ]);
        $staffawf->web()->create([
            'web_id' => $control->id,
        ]);
        $staffawf->web()->create([
            'web_id' => $controlcreate->id,
        ]);
        $staffawf->web()->create([
            'web_id' => $userHistory->id,
        ]);
        $staffawf->web()->create([
            'web_id' => $incidentPreview->id,
        ]);
        $staffawf->web()->create([
            'web_id' => $controlPreview->id,
        ]);
        //FIX: tambah akses $controlEdit, $incidentEdit untuk $staffawf
        $staffawf->web()->create([
            'web_id' => $controlEdit->id,
        ]);
        $staffawf->web()->create([
            'web_id' => $incidentEdit->id,
        ]);
        $staffawf->web()->create([
            'web_id' => $absences->id,
        ]);
        $staffawf->api()->create([
            'api_id' => $apireschedulecreate->id,
        ]);
        $staffawf->api()->create([
            'api_id' => $apireschedule->id,
        ]);
        $staffawf->api()->create([
            'api_id' => $apiincidents->id,
        ]);
        $staffawf->api()->create([
            'api_id' => $apipostincident->id,
        ]);
        $staffawf->api()->create([
            'api_id' => $apipatchincident->id,
        ]);
        $staffawf->api()->create([
            'api_id' => $apideleteincident->id,
        ]);
        $staffawf->api()->create([
            'api_id' => $apibasiccreate->id,
        ]);
        $staffawf->api()->create([
            'api_id' => $apibasicdone->id,
        ]);
        //FIX: duplikat $apipostincident dihapus dari $staffawf
        $staffawf->api()->create([
            'api_id' => $apiabsencreate->id,
        ]);
        $staffawf->api()->create([
            'api_id' => $apiabsens->id,
        ]);
        $staffawf->api()->create([
            'api_id' => $apiabsen->id,
        ]);
        $staffawf->api()->create([
            'api_id' => $apipostsales->id,
        ]);
        $staffawf->api()->create([
            'api_id' => $apipatchsales->id,
        ]);
        $staffawf->api()->create([
            'api_id' => $apicontract->id,
        ]);
        $staffawf->api()->create([
            'api_id' => $apiaccessmamalreport->id,
        ]);
        $staffawf->api()->create([
            'api_id' => $apipostmamalreport->id,
        ]);
        $staffawf->api()->create([
            'api_id' => $apipatchmamalreport->id,
        ]);
        $staffawf->api()->create([
            'api_id' => $apideletemamalreport->id,
        ]);
        $staffawf->api()->create([
            'api_id' => $apiaccessitem->id,
        ]);
        $staffawf->api()->create([
            'api_id' => $apiaccesscontrol->id,
        ]);
        $staffawf->api()->create([
            'api_id' => $apiaccesscontrolbasic->id,
        ]);
        $staffawf->api()->create([
            'api_id' => $apipostcontrol->id,
        ]);
        $staffawf->api()->create([
            'api_id' => $apipatchcontrol->id,
        ]);
        $staffawf->api()->create([
            'api_id' => $apideletecontrol->id,
        ]);
        $staffawf->api()->create([
            'api_id' => $apihistoryuser->id,
        ]);
        $staffawf->api()->create([
            'api_id' => $apipatchnotificationread->id,
        ]);
        $staffawf->api()->create([
            'api_id' => $apiaccesscontroldetail->id,
        ]);
        $staffawf->api()->create([
            'api_id' => $apiincidentdetail->id,
        ]);
        $staffawf->api()->create([
            'api_id' => $apiaccesssales->id,
        ]);
        $staffawf->api()->create([
            'api_id' => $apideletesales->id,
        ]);
        $staffawf->api()->create([
            'api_id' => $apiaccessunnotification->id,
        ]);
        $staffawf->api()->create([
            'api_id' => $apibookingordertasks->id,
        ]);
        $staffawf->api()->create([
            'api_id' => $apipostbookingorderAssignbyAWFtask->id,
        ]);
        $sustainable->web()->create([
            'web_id' => $effective->id,
        ]);
        $sustainable->web()->create([
            'web_id' => $dashboard->id
        ]);
        $sustainable->web()->create([
            'web_id' => $profile->id,
        ]);
        $sustainable->web()->create([
            'web_id' => $reschedule->id,
        ]);
        $sustainable->web()->create([
            'web_id' => $basicDaily->id,
        ]);
        $sustainable->web()->create([
            'web_id' => $basicDetail->id,
        ]);
        $sustainable->web()->create([
            'web_id' => $rescheduleCreate->id,
        ]);
        //FIX: duplikat $reschedule dihapus dari $sustainable
        $sustainable->web()->create([
            'web_id' => $incident->id,
        ]);
        $sustainable->web()->create([
            'web_id' => $incidentCreate->id,
        ]);
        $sustainable->web()->create([
            'web_id' => $waterquality->id,
        ]);
        $sustainable->web()->create([
            'web_id' => $userConteact->id,
        ]);
        $sustainable->web()->create([
            'web_id' => $order->id,
        ]);
        $sustainable->web()->create([
            'web_id' => $poolreport->id,
        ]);
        $sustainable->web()->create([
            'web_id' => $poolplan->id,
        ]);
        $sustainable->web()->create([
            'web_id' => $item->id,
        ]);
        $sustainable->web()->create([
            'web_id' => $control->id,
        ]);
        $sustainable->web()->create([
            'web_id' => $controlcreate->id,
        ]);
        $sustainable->web()->create([
            'web_id' => $userHistory->id,
        ]);
        $sustainable->web()->create([
            'web_id' => $incidentPreview->id,
        ]);
        $sustainable->web()->create([
            'web_id' => $controlPreview->id,
        ]);
        $sustainable->web()->create([
            'web_id' => $sales->id,
        ]);
        //FIX: tambah akses $controlEdit, $incidentEdit untuk $sustainable
        $sustainable->web()->create([
            'web_id' => $controlEdit->id,
        ]);
        $sustainable->web()->create([
            'web_id' => $incidentEdit->id,
        ]);
        $sustainable->web()->create([
            'web_id' => $absences->id,
        ]);
        $sustainable->api()->create([
            'api_id' => $apireschedulecreate->id,
        ]);
        $sustainable->api()->create([
            'api_id' => $apireschedule->id,
        ]);
        $sustainable->api()->create([
            'api_id' => $apiincidents->id,
        ]);
        $sustainable->api()->create([
            'api_id' => $apipostincident->id,
        ]);
        $sustainable->api()->create([
            'api_id' => $apipatchincident->id,
        ]);
        $sustainable->api()->create([
            'api_id' => $apideleteincident->id,
        ]);
        $sustainable->api()->create([
            'api_id' => $apibasiccreate->id,
        ]);
        $sustainable->api()->create([
            'api_id' => $apibasicdone->id,
        ]);
        //FIX: duplikat $apipostincident dihapus dari $sustainable
        $sustainable->api()->create([
            'api_id' => $apiabsencreate->id,
        ]);
        $sustainable->api()->create([
            'api_id' => $apiabsens->id,
        ]);
        $sustainable->api()->create([
            'api_id' => $apiabsen->id,
        ]);
        $sustainable->api()->create([
            'api_id' => $apiwaterqualities->id,
        ]);
        $sustainable->api()->create([
            'api_id' => $apipostwaterquality->id,
        ]);
        $sustainable->api()->create([
            'api_id' => $apipatchwaterquality->id,
        ]);
        $sustainable->api()->create([
            'api_id' => $apicontract->id,
        ]);
        $sustainable->api()->create([
            'api_id' => $apiaccessorder->id,
        ]);
        $sustainable->api()->create([
            'api_id' => $apipostorder->id,
        ]);
        $sustainable->api()->create([
            'api_id' => $apipatchorder->id,
        ]);
        $sustainable->api()->create([
            'api_id' => $apipoolreport->id,
        ]);
        $sustainable->api()->create([
            'api_id' => $apideletepoolreport->id,
        ]);
        $sustainable->api()->create([
            'api_id' => $apipostpoolreport->id,
        ]);
        $sustainable->api()->create([
            'api_id' => $apipatchpoolreport->id,
        ]);
        $sustainable->api()->create([
            'api_id' => $apipoolplan->id,
        ]);
        $sustainable->api()->create([
            'api_id' => $apideletepoolplan->id,
        ]);
        $sustainable->api()->create([
            'api_id' => $apipostpoolplan->id,
        ]);
        $sustainable->api()->create([
            'api_id' => $apipatchpoolplan->id,
        ]);
        $sustainable->api()->create([
            'api_id' => $apiaccessitem->id,
        ]);
        $sustainable->api()->create([
            'api_id' => $apiaccesscontrol->id,
        ]);
        $sustainable->api()->create([
            'api_id' => $apiaccesscontrolbasic->id,
        ]);
        $sustainable->api()->create([
            'api_id' => $apipostcontrol->id,
        ]);
        $sustainable->api()->create([
            'api_id' => $apipatchcontrol->id,
        ]);
        $sustainable->api()->create([
            'api_id' => $apideletecontrol->id,
        ]);
        $sustainable->api()->create([
            'api_id' => $apihistoryuser->id,
        ]);
        $sustainable->api()->create([
            'api_id' => $apipatchnotificationread->id,
        ]);
        $sustainable->api()->create([
            'api_id' => $apiaccesscontroldetail->id,
        ]);
        $sustainable->api()->create([
            'api_id' => $apiincidentdetail->id,
        ]);
        $sustainable->api()->create([
            'api_id' => $apiaccesssales->id,
        ]);
        $sustainable->api()->create([
            'api_id' => $apipostsales->id,
        ]);
        $sustainable->api()->create([
            'api_id' => $apipatchsales->id,
        ]);
        $sustainable->api()->create([
            'api_id' => $apideletesales->id,
        ]);
        $sustainable->api()->create([
            'api_id' => $apiaccessunnotification->id,
        ]);
        $sustainable->api()->create([
            'api_id' => $apibookingordertasks->id,
        ]);
        $sustainable->api()->create([
            'api_id' => $apipostbookingorderAssignbyAWFtask->id,
        ]);
        //FIX: tambah akses $control, $controlcreate, $controlEdit, $controlPreview, $incident, $incidentCreate, $incidentEdit, $incidentPreview, $apiaccesscontrol, $apiaccesscontrolbasic, $apipostcontrol, $apipatchcontrol, $apideletecontrol, $apiaccesscontroldetail, $apiincidents, $apipostincident, $apipatchincident, $apideleteincident, $apiincidentdetail untuk $assistanawf
        $assistanawf->web()->create([
            'web_id' => $effective->id,
        ]);
        $assistanawf->web()->create([
            'web_id' => $control->id,
        ]);
        $assistanawf->web()->create([
            'web_id' => $controlcreate->id,
        ]);
        $assistanawf->web()->create([
            'web_id' => $controlEdit->id,
        ]);
        $assistanawf->web()->create([
            'web_id' => $controlPreview->id,
        ]);
        $assistanawf->web()->create([
            'web_id' => $incident->id,
        ]);
        $assistanawf->web()->create([
            'web_id' => $incidentCreate->id,
        ]);
        $assistanawf->web()->create([
            'web_id' => $incidentEdit->id,
        ]);
        $assistanawf->web()->create([
            'web_id' => $incidentPreview->id,
        ]);
        $assistanawf->web()->create([
            'web_id' => $sales->id,
        ]);
        $assistanawf->web()->create([
            'web_id' => $absences->id,
        ]);
        //FIX: pasang API Read & Unread Notifications ke $assistanawf (sebelumnya belum punya izin API sama sekali)
        $assistanawf->api()->create([
            'api_id' => $apipatchnotificationread->id,
        ]);
        $assistanawf->api()->create([
            'api_id' => $apiaccessunnotification->id,
        ]);
        $assistanawf->api()->create([
            'api_id' => $apiaccesscontrol->id,
        ]);
        $assistanawf->api()->create([
            'api_id' => $apiaccesscontrolbasic->id,
        ]);
        $assistanawf->api()->create([
            'api_id' => $apipostcontrol->id,
        ]);
        $assistanawf->api()->create([
            'api_id' => $apipatchcontrol->id,
        ]);
        $assistanawf->api()->create([
            'api_id' => $apideletecontrol->id,
        ]);
        $assistanawf->api()->create([
            'api_id' => $apiaccesscontroldetail->id,
        ]);
        $assistanawf->api()->create([
            'api_id' => $apiincidents->id,
        ]);
        $assistanawf->api()->create([
            'api_id' => $apipostincident->id,
        ]);
        $assistanawf->api()->create([
            'api_id' => $apipatchincident->id,
        ]);
        $assistanawf->api()->create([
            'api_id' => $apideleteincident->id,
        ]);
        $assistanawf->api()->create([
            'api_id' => $apiincidentdetail->id,
        ]);
        $assistanawf->api()->create([
            'api_id' => $apiaccesssales->id,
        ]);
        $assistanawf->api()->create([
            'api_id' => $apipostsales->id,
        ]);
        $assistanawf->api()->create([
            'api_id' => $apipatchsales->id,
        ]);
        $assistanawf->api()->create([
            'api_id' => $apideletesales->id,
        ]);
        $assistanawf->api()->create([
            'api_id' => $apibookingordertasks->id,
        ]);
        $assistanawf->api()->create([
            'api_id' => $apipostbookingorderAssignbyAWFtask->id,
        ]);
        //FIX: tambah akses $control, $controlcreate, $controlEdit, $controlPreview, $incident, $incidentCreate, $incidentEdit, $incidentPreview, $apiaccesscontrol, $apiaccesscontrolbasic, $apipostcontrol, $apipatchcontrol, $apideletecontrol, $apiaccesscontroldetail, $apiincidents, $apipostincident, $apipatchincident, $apideleteincident, $apiincidentdetail untuk $apprentice
        $apprentice->web()->create([
            'web_id' => $effective->id,
        ]);
        $apprentice->web()->create([
            'web_id' => $control->id,
        ]);
        $apprentice->web()->create([
            'web_id' => $controlcreate->id,
        ]);
        $apprentice->web()->create([
            'web_id' => $controlEdit->id,
        ]);
        $apprentice->web()->create([
            'web_id' => $controlPreview->id,
        ]);
        $apprentice->web()->create([
            'web_id' => $incident->id,
        ]);
        $apprentice->web()->create([
            'web_id' => $incidentCreate->id,
        ]);
        $apprentice->web()->create([
            'web_id' => $incidentEdit->id,
        ]);
        $apprentice->web()->create([
            'web_id' => $incidentPreview->id,
        ]);
        $apprentice->web()->create([
            'web_id' => $sales->id,
        ]);
        $apprentice->web()->create([
            'web_id' => $absences->id,
        ]);
        //FIX: pasang API Read & Unread Notifications ke $apprentice (sebelumnya belum punya izin API sama sekali)
        $apprentice->api()->create([
            'api_id' => $apipatchnotificationread->id,
        ]);
        $apprentice->api()->create([
            'api_id' => $apiaccessunnotification->id,
        ]);
        $apprentice->api()->create([
            'api_id' => $apiaccesscontrol->id,
        ]);
        $apprentice->api()->create([
            'api_id' => $apiaccesscontrolbasic->id,
        ]);
        $apprentice->api()->create([
            'api_id' => $apipostcontrol->id,
        ]);
        $apprentice->api()->create([
            'api_id' => $apipatchcontrol->id,
        ]);
        $apprentice->api()->create([
            'api_id' => $apideletecontrol->id,
        ]);
        $apprentice->api()->create([
            'api_id' => $apiaccesscontroldetail->id,
        ]);
        $apprentice->api()->create([
            'api_id' => $apiincidents->id,
        ]);
        $apprentice->api()->create([
            'api_id' => $apipostincident->id,
        ]);
        $apprentice->api()->create([
            'api_id' => $apipatchincident->id,
        ]);
        $apprentice->api()->create([
            'api_id' => $apideleteincident->id,
        ]);
        $apprentice->api()->create([
            'api_id' => $apiincidentdetail->id,
        ]);
        $apprentice->api()->create([
            'api_id' => $apiaccesssales->id,
        ]);
        $apprentice->api()->create([
            'api_id' => $apipostsales->id,
        ]);
        $apprentice->api()->create([
            'api_id' => $apipatchsales->id,
        ]);
        $apprentice->api()->create([
            'api_id' => $apideletesales->id,
        ]);
        $apprentice->api()->create([
            'api_id' => $apibookingordertasks->id,
        ]);
        $apprentice->api()->create([
            'api_id' => $apipostbookingorderAssignbyAWFtask->id,
        ]);
        //FIX: tambah akses $control, $controlcreate, $controlEdit, $controlPreview, $incident, $incidentCreate, $incidentEdit, $incidentPreview, $apiaccesscontrol, $apiaccesscontrolbasic, $apipostcontrol, $apipatchcontrol, $apideletecontrol, $apiaccesscontroldetail, $apiincidents, $apipostincident, $apipatchincident, $apideleteincident, $apiincidentdetail untuk $peralihan
        $peralihan->web()->create([
            'web_id' => $effective->id,
        ]);
        $peralihan->web()->create([
            'web_id' => $control->id,
        ]);
        $peralihan->web()->create([
            'web_id' => $controlcreate->id,
        ]);
        $peralihan->web()->create([
            'web_id' => $controlEdit->id,
        ]);
        $peralihan->web()->create([
            'web_id' => $controlPreview->id,
        ]);
        $peralihan->web()->create([
            'web_id' => $incident->id,
        ]);
        $peralihan->web()->create([
            'web_id' => $incidentCreate->id,
        ]);
        $peralihan->web()->create([
            'web_id' => $incidentEdit->id,
        ]);
        $peralihan->web()->create([
            'web_id' => $incidentPreview->id,
        ]);
        $peralihan->web()->create([
            'web_id' => $sales->id,
        ]);
        $peralihan->web()->create([
            'web_id' => $absences->id,
        ]);
        //FIX: pasang API Read & Unread Notifications ke $peralihan (sebelumnya belum punya izin API sama sekali)
        $peralihan->api()->create([
            'api_id' => $apipatchnotificationread->id,
        ]);
        $peralihan->api()->create([
            'api_id' => $apiaccessunnotification->id,
        ]);
        $peralihan->api()->create([
            'api_id' => $apiaccesscontrol->id,
        ]);
        $peralihan->api()->create([
            'api_id' => $apiaccesscontrolbasic->id,
        ]);
        $peralihan->api()->create([
            'api_id' => $apipostcontrol->id,
        ]);
        $peralihan->api()->create([
            'api_id' => $apipatchcontrol->id,
        ]);
        $peralihan->api()->create([
            'api_id' => $apideletecontrol->id,
        ]);
        $peralihan->api()->create([
            'api_id' => $apiaccesscontroldetail->id,
        ]);
        $peralihan->api()->create([
            'api_id' => $apiincidents->id,
        ]);
        $peralihan->api()->create([
            'api_id' => $apipostincident->id,
        ]);
        $peralihan->api()->create([
            'api_id' => $apipatchincident->id,
        ]);
        $peralihan->api()->create([
            'api_id' => $apideleteincident->id,
        ]);
        $peralihan->api()->create([
            'api_id' => $apiincidentdetail->id,
        ]);
        $peralihan->api()->create([
            'api_id' => $apiaccesssales->id,
        ]);
        $peralihan->api()->create([
            'api_id' => $apipostsales->id,
        ]);
        $peralihan->api()->create([
            'api_id' => $apipatchsales->id,
        ]);
        $peralihan->api()->create([
            'api_id' => $apideletesales->id,
        ]);
        $peralihan->api()->create([
            'api_id' => $apibookingordertasks->id,
        ]);
        $peralihan->api()->create([
            'api_id' => $apipostbookingorderAssignbyAWFtask->id,
        ]);

        //SECURITY
        $security = $level3->division()->create([
            'name' => 'Security',
            'slug' => 'security',
            'description' => 'The division with the highest access rights, responsible for managing system operations, master data, and all company activities.'
        ]);
        $security->unit()->create([
            'unit_id' => $BH->id
        ]);
        $worksecurity = $security->worktime()->create([
            'work_time_id' => $shifting->id,
            'work' => 1
        ]);
        $offsecurity = $security->worktime()->create([
            'work_time_id' => $shifting->id,
            'work' => 0
        ]);
        $headsecurity = DivisionPosition::create([
            'name' => 'Head of Security',
            'slug' => 'head-of-security',
            'position_id' => $head->id,
            'division_id' => $security->id
        ]);
        $headsecurity->web()->create([
            'web_id' => $dailyTask->id,
        ]);
        $headsecurity->api()->create([
            'api_id' => $apidailytaskpersonal->id,
        ]);
        $headsecurity->api()->create([
            'api_id' => $apibasicapprove->id,
        ]);
        $staffsecurity = DivisionPosition::create([
            'name' => 'Staff of Security',
            'slug' => 'staff-of-security',
            'position_id' => $staff->id,
            'division_id' => $security->id
        ]);
        $headsecurity->web()->create([
            'web_id' => $effective->id,
        ]);
        $headsecurity->web()->create([
            'web_id' => $dashboard->id
        ]);
        $headsecurity->web()->create([
            'web_id' => $profile->id,
        ]);
        $headsecurity->web()->create([
            'web_id' => $userDetail->id
        ]);
        $headsecurity->web()->create([
            'web_id' => $reschedule->id,
        ]);
        $headsecurity->web()->create([
            'web_id' => $basicDaily->id,
        ]);
        $headsecurity->web()->create([
            'web_id' => $basicDetail->id,
        ]);
        $headsecurity->web()->create([
            'web_id' => $patrolDaily->id,
        ]);
        $headsecurity->web()->create([
            'web_id' => $scheduledaily->id,
        ]);
        $headsecurity->web()->create([
            'web_id' => $scheduledailyedit->id,
        ]);
        $headsecurity->web()->create([
            'web_id' => $userHistory->id,
        ]);
        $headsecurity->web()->create([
            'web_id' => $rescheduleCreate->id,
        ]);
        $headsecurity->web()->create([
            'web_id' => $patrolDailyCreate->id,
        ]);
        $headsecurity->web()->create([
            'web_id' => $visitorDaily->id,
        ]);
        $headsecurity->web()->create([
            'web_id' => $incident->id,
        ]);
        $headsecurity->web()->create([
            'web_id' => $delivery->id,
        ]);
        $headsecurity->web()->create([
            'web_id' => $userConteact->id,
        ]);
        $headsecurity->web()->create([
            'web_id' => $incidentCreate->id,
        ]);
        $headsecurity->web()->create([
            'web_id' => $order->id,
        ]);
        $headsecurity->web()->create([
            'web_id' => $notification->id,
        ]);
        $headsecurity->web()->create([
            'web_id' => $workorder->id,
        ]);
        $headsecurity->web()->create([
            'web_id' => $item->id,
        ]);
        $headsecurity->web()->create([
            'web_id' => $patrolDailyPreview->id,
        ]);
        $headsecurity->web()->create([
            'web_id' => $incidentPreview->id,
        ]);
        //FIX: tambah akses $patrolDailyEdit, $incidentEdit, $apipostpatrolapprove, $apipostincidentapprove untuk $headsecurity
        $headsecurity->web()->create([
            'web_id' => $patrolDailyEdit->id,
        ]);
        $headsecurity->web()->create([
            'web_id' => $incidentEdit->id,
        ]);
        $headsecurity->web()->create([
            'web_id' => $absences->id,
        ]);
        $headsecurity->api()->create([
            'api_id' => $apiusers->id,
        ]);
        $headsecurity->api()->create([
            'api_id' => $apischedulecreate->id,
        ]);
        $headsecurity->api()->create([
            'api_id' => $apischeduleedit->id,
        ]);
        $headsecurity->api()->create([
            'api_id' => $apireschedulecreate->id,
        ]);
        $headsecurity->api()->create([
            'api_id' => $apireschedule->id,
        ]);
        $headsecurity->api()->create([
            'api_id' => $apibasic->id,
        ]);
        $headsecurity->api()->create([
            'api_id' => $apiincidents->id,
        ]);
        $headsecurity->api()->create([
            'api_id' => $apipostincident->id,
        ]);
        $headsecurity->api()->create([
            'api_id' => $apipatchincident->id,
        ]);
        $headsecurity->api()->create([
            'api_id' => $apideleteincident->id,
        ]);
        $headsecurity->api()->create([
            'api_id' => $apibasiccreate->id,
        ]);
        $headsecurity->api()->create([
            'api_id' => $apibasicdone->id,
        ]);
        //FIX: duplikat $apipostincident dihapus dari $headsecurity
        $headsecurity->api()->create([
            'api_id' => $apipatrols->id,
        ]);
        $headsecurity->api()->create([
            'api_id' => $apipatrolcreate->id,
        ]);
        $headsecurity->api()->create([
            'api_id' => $apipatrolbasic->id,
        ]);
        $headsecurity->api()->create([
            'api_id' => $apipatchpatrol->id,
        ]);
        $headsecurity->api()->create([
            'api_id' => $apiabsencreate->id,
        ]);
        $headsecurity->api()->create([
            'api_id' => $apiabsens->id,
        ]);
        $headsecurity->api()->create([
            'api_id' => $apiabsen->id,
        ]);
        $headsecurity->api()->create([
            'api_id' => $apivisitors->id,
        ]);
        $headsecurity->api()->create([
            'api_id' => $apipostvisitor->id,
        ]);
        $headsecurity->api()->create([
            'api_id' => $apipatchvisitor->id,
        ]);
        $headsecurity->api()->create([
            'api_id' => $apideletevisitor->id,
        ]);
        $headsecurity->api()->create([
            'api_id' => $apideliveries->id,
        ]);
        $headsecurity->api()->create([
            'api_id' => $apipostdelivery->id,
        ]);
        $headsecurity->api()->create([
            'api_id' => $apipatchdelivery->id,
        ]);
        $headsecurity->api()->create([
            'api_id' => $apicontract->id,
        ]);
        $headsecurity->api()->create([
            'api_id' => $apiaccessorder->id,
        ]);
        $headsecurity->api()->create([
            'api_id' => $apipostorder->id,
        ]);
        $headsecurity->api()->create([
            'api_id' => $apipatchorder->id,
        ]);
        $headsecurity->api()->create([
            'api_id' => $apiaccessnotification->id,
        ]);
        $headsecurity->api()->create([
            'api_id' => $apiaccessunnotification->id,
        ]);
        $headsecurity->api()->create([
            'api_id' => $apipostnotification->id,
        ]);
        $headsecurity->api()->create([
            'api_id' => $apipatchnotification->id,
        ]);
        $headsecurity->api()->create([
            'api_id' => $apideletenotification->id,
        ]);
        $headsecurity->api()->create([
            'api_id' => $apiaccessworkorder->id,
        ]);
        $headsecurity->api()->create([
            'api_id' => $apipostworkorder->id,
        ]);
        $headsecurity->api()->create([
            'api_id' => $apipatchworkorder->id,
        ]);
        $headsecurity->api()->create([
            'api_id' => $apideleteworkorder->id,
        ]);
        $headsecurity->api()->create([
            'api_id' => $apibookings->id,
        ]);
        $headsecurity->api()->create([
            'api_id' => $apiaccessitem->id,
        ]);
        $headsecurity->api()->create([
            'api_id' => $apihistoryuser->id,
        ]);
        $headsecurity->api()->create([
            'api_id' => $apipatchnotificationread->id,
        ]);
        $headsecurity->api()->create([
            'api_id' => $apipatroldetail->id,
        ]);
        $headsecurity->api()->create([
            'api_id' => $apiincidentdetail->id,
        ]);
        $headsecurity->api()->create([
            'api_id' => $apipostpatrolapprove->id,
        ]);
        $headsecurity->api()->create([
            'api_id' => $apipostincidentapprove->id,
        ]);
        $staffsecurity->web()->create([
            'web_id' => $effective->id,
        ]);
        $staffsecurity->web()->create([
            'web_id' => $dashboard->id
        ]);
        $staffsecurity->web()->create([
            'web_id' => $profile->id,
        ]);
        $staffsecurity->web()->create([
            'web_id' => $reschedule->id,
        ]);
        $staffsecurity->web()->create([
            'web_id' => $basicDaily->id,
        ]);
        $staffsecurity->web()->create([
            'web_id' => $basicDetail->id,
        ]);
        $staffsecurity->web()->create([
            'web_id' => $patrolDaily->id,
        ]);
        $staffsecurity->web()->create([
            'web_id' => $rescheduleCreate->id,
        ]);
        //FIX: duplikat $reschedule dihapus dari $staffsecurity
        $staffsecurity->web()->create([
            'web_id' => $patrolDailyCreate->id,
        ]);
        $staffsecurity->web()->create([
            'web_id' => $visitorDaily->id,
        ]);
        $staffsecurity->web()->create([
            'web_id' => $incident->id,
        ]);
        $staffsecurity->web()->create([
            'web_id' => $delivery->id,
        ]);
        $staffsecurity->web()->create([
            'web_id' => $userConteact->id,
        ]);
        $staffsecurity->web()->create([
            'web_id' => $incidentCreate->id,
        ]);
        $staffsecurity->web()->create([
            'web_id' => $item->id,
        ]);
        $staffsecurity->web()->create([
            'web_id' => $userHistory->id,
        ]);
        $staffsecurity->web()->create([
            'web_id' => $patrolDailyPreview->id,
        ]);
        $staffsecurity->web()->create([
            'web_id' => $incidentPreview->id,
        ]);
        //FIX: tambah akses $patrolDailyEdit, $incidentEdit untuk $staffsecurity
        $staffsecurity->web()->create([
            'web_id' => $patrolDailyEdit->id,
        ]);
        $staffsecurity->web()->create([
            'web_id' => $incidentEdit->id,
        ]);
        $staffsecurity->web()->create([
            'web_id' => $absences->id,
        ]);
        $staffsecurity->api()->create([
            'api_id' => $apireschedulecreate->id,
        ]);
        $staffsecurity->api()->create([
            'api_id' => $apireschedule->id,
        ]);
        $staffsecurity->api()->create([
            'api_id' => $apiincidents->id,
        ]);
        $staffsecurity->api()->create([
            'api_id' => $apipostincident->id,
        ]);
        $staffsecurity->api()->create([
            'api_id' => $apipatchincident->id,
        ]);
        $staffsecurity->api()->create([
            'api_id' => $apideleteincident->id,
        ]);
        $staffsecurity->api()->create([
            'api_id' => $apibasiccreate->id,
        ]);
        $staffsecurity->api()->create([
            'api_id' => $apibasicdone->id,
        ]);
        //FIX: duplikat $apipostincident dihapus dari $staffsecurity
        $staffsecurity->api()->create([
            'api_id' => $apipatrols->id,
        ]);
        $staffsecurity->api()->create([
            'api_id' => $apipatrolcreate->id,
        ]);
        $staffsecurity->api()->create([
            'api_id' => $apipatrolbasic->id,
        ]);
        $staffsecurity->api()->create([
            'api_id' => $apipatchpatrol->id,
        ]);
        $staffsecurity->api()->create([
            'api_id' => $apiabsencreate->id,
        ]);
        $staffsecurity->api()->create([
            'api_id' => $apiabsens->id,
        ]);
        $staffsecurity->api()->create([
            'api_id' => $apiabsen->id,
        ]);
        $staffsecurity->api()->create([
            'api_id' => $apivisitors->id,
        ]);
        $staffsecurity->api()->create([
            'api_id' => $apipostvisitor->id,
        ]);
        $staffsecurity->api()->create([
            'api_id' => $apipatchvisitor->id,
        ]);
        $staffsecurity->api()->create([
            'api_id' => $apideletevisitor->id,
        ]);
        $staffsecurity->api()->create([
            'api_id' => $apideliveries->id,
        ]);
        $staffsecurity->api()->create([
            'api_id' => $apipostdelivery->id,
        ]);
        $staffsecurity->api()->create([
            'api_id' => $apipatchdelivery->id,
        ]);
        $staffsecurity->api()->create([
            'api_id' => $apicontract->id,
        ]);
        $staffsecurity->api()->create([
            'api_id' => $apiaccessnotification->id,
        ]);
        $staffsecurity->api()->create([
            'api_id' => $apiaccessunnotification->id,
        ]);
        $staffsecurity->api()->create([
            'api_id' => $apibookings->id,
        ]);
        $staffsecurity->api()->create([
            'api_id' => $apiaccessitem->id,
        ]);
        $staffsecurity->api()->create([
            'api_id' => $apihistoryuser->id,
        ]);
        $staffsecurity->api()->create([
            'api_id' => $apipatchnotificationread->id,
        ]);
        $staffsecurity->api()->create([
            'api_id' => $apipatroldetail->id,
        ]);
        $staffsecurity->api()->create([
            'api_id' => $apiincidentdetail->id,
        ]);

        //FACILITY CARE
        $facility = $level3->division()->create([
            'name' => 'Facility Care',
            'slug' => 'facility-care',
            'description' => 'The division with the highest access rights, responsible for managing system operations, master data, and all company activities.'
        ]);
        $facility->unit()->create([
            'unit_id' => $BH->id
        ]);
        $workfacility = $facility->worktime()->create([
            'work_time_id' => $fulltime->id,
            'work' => 1
        ]);
        $offfacility = $facility->worktime()->create([
            'work_time_id' => $fulltime->id,
            'work' => 0
        ]);
        $headfacility = DivisionPosition::create([
            'name' => 'Head of Facility',
            'slug' => 'head-of-facility',
            'position_id' => $head->id,
            'division_id' => $facility->id
        ]);
        $headfacility->web()->create([
            'web_id' => $dailyTask->id,
        ]);
        $headfacility->api()->create([
            'api_id' => $apidailytaskpersonal->id,
        ]);
        $headfacility->api()->create([
            'api_id' => $apibasicapprove->id,
        ]);
        $stafffacility = DivisionPosition::create([
            'name' => 'Staff of Facility',
            'slug' => 'staff-of-facility',
            'position_id' => $staff->id,
            'division_id' => $facility->id
        ]);
        $stafffacility->api()->create([
            'api_id' => $apibasicdone->id,
        ]);
        $cleaningservice = DivisionPosition::create([
            'name' => 'Cleaning Service',
            'slug' => 'cleaning-service',
            'position_id' => $staff->id,
            'division_id' => $facility->id
        ]);
        $engineering = DivisionPosition::create([
            'name' => 'Engineering',
            'slug' => 'engineering',
            'position_id' => $staff->id,
            'division_id' => $facility->id
        ]);
        $headfacility->web()->create([
            'web_id' => $effective->id,
        ]);
        $headfacility->web()->create([
            'web_id' => $dashboard->id
        ]);
        $headfacility->web()->create([
            'web_id' => $profile->id,
        ]);
        $headfacility->web()->create([
            'web_id' => $userDetail->id
        ]);
        $headfacility->web()->create([
            'web_id' => $reschedule->id,
        ]);
        $headfacility->web()->create([
            'web_id' => $basicDaily->id,
        ]);
        $headfacility->web()->create([
            'web_id' => $basicDetail->id,
        ]);
        $headfacility->web()->create([
            'web_id' => $rescheduleCreate->id,
        ]);
        //FIX: duplikat $reschedule dihapus dari $headfacility
        $headfacility->web()->create([
            'web_id' => $incident->id,
        ]);
        $headfacility->web()->create([
            'web_id' => $incidentCreate->id,
        ]);
        $headfacility->web()->create([
            'web_id' => $userConteact->id,
        ]);
        $headfacility->web()->create([
            'web_id' => $order->id,
        ]);
        $headfacility->web()->create([
            'web_id' => $notification->id,
        ]);
        $headfacility->web()->create([
            'web_id' => $workorder->id,
        ]);
        $headfacility->web()->create([
            'web_id' => $item->id,
        ]);
        $headfacility->web()->create([
            'web_id' => $control->id,
        ]);
        $headfacility->web()->create([
            'web_id' => $controlcreate->id,
        ]);
        $headfacility->web()->create([
            'web_id' => $scheduledaily->id,
        ]);
        $headfacility->web()->create([
            'web_id' => $scheduledailyedit->id,
        ]);
        $headfacility->web()->create([
            'web_id' => $userHistory->id,
        ]);
        $headfacility->web()->create([
            'web_id' => $incidentPreview->id,
        ]);
        $headfacility->web()->create([
            'web_id' => $controlPreview->id,
        ]);
        $headfacility->web()->create([
            'web_id' => $maintenances->id,
        ]);
        //FIX: tambah akses $controlEdit, $incidentEdit, $apipostcontrolapprove, $apipostincidentapprove untuk $headfacility
        $headfacility->web()->create([
            'web_id' => $controlEdit->id,
        ]);
        $headfacility->web()->create([
            'web_id' => $incidentEdit->id,
        ]);
        $headfacility->web()->create([
            'web_id' => $absences->id,
        ]);
        $headfacility->api()->create([
            'api_id' => $apiusers->id,
        ]);
        $headfacility->api()->create([
            'api_id' => $apischedulecreate->id,
        ]);
        $headfacility->api()->create([
            'api_id' => $apischeduleedit->id,
        ]);
        $headfacility->api()->create([
            'api_id' => $apireschedulecreate->id,
        ]);
        $headfacility->api()->create([
            'api_id' => $apireschedule->id,
        ]);
        $headfacility->api()->create([
            'api_id' => $apibasic->id,
        ]);
        $headfacility->api()->create([
            'api_id' => $apiincidents->id,
        ]);
        $headfacility->api()->create([
            'api_id' => $apipostincident->id,
        ]);
        $headfacility->api()->create([
            'api_id' => $apipatchincident->id,
        ]);
        $headfacility->api()->create([
            'api_id' => $apideleteincident->id,
        ]);
        $headfacility->api()->create([
            'api_id' => $apibasiccreate->id,
        ]);
        $headfacility->api()->create([
            'api_id' => $apibasicdone->id,
        ]);
        //FIX: duplikat $apipostincident dihapus dari $headfacility
        $headfacility->api()->create([
            'api_id' => $apiabsencreate->id,
        ]);
        $headfacility->api()->create([
            'api_id' => $apiabsens->id,
        ]);
        $headfacility->api()->create([
            'api_id' => $apiabsen->id,
        ]);
        $headfacility->api()->create([
            'api_id' => $apicontract->id,
        ]);
        $headfacility->api()->create([
            'api_id' => $apiaccessorder->id,
        ]);
        $headfacility->api()->create([
            'api_id' => $apipostorder->id,
        ]);
        $headfacility->api()->create([
            'api_id' => $apipatchorder->id,
        ]);
        $headfacility->api()->create([
            'api_id' => $apiaccessnotification->id,
        ]);
        $headfacility->api()->create([
            'api_id' => $apiaccessunnotification->id,
        ]);
        $headfacility->api()->create([
            'api_id' => $apipostnotification->id,
        ]);
        $headfacility->api()->create([
            'api_id' => $apipatchnotification->id,
        ]);
        $headfacility->api()->create([
            'api_id' => $apideletenotification->id,
        ]);
        $headfacility->api()->create([
            'api_id' => $apiaccessworkorder->id,
        ]);
        $headfacility->api()->create([
            'api_id' => $apipostworkorder->id,
        ]);
        $headfacility->api()->create([
            'api_id' => $apipatchworkorder->id,
        ]);
        $headfacility->api()->create([
            'api_id' => $apideleteworkorder->id,
        ]);
        $headfacility->api()->create([
            'api_id' => $apiaccessitem->id,
        ]);
        $headfacility->api()->create([
            'api_id' => $apiaccesscontrol->id,
        ]);
        $headfacility->api()->create([
            'api_id' => $apiaccesscontrolbasic->id,
        ]);
        $headfacility->api()->create([
            'api_id' => $apipostcontrol->id,
        ]);
        $headfacility->api()->create([
            'api_id' => $apipatchcontrol->id,
        ]);
        $headfacility->api()->create([
            'api_id' => $apideletecontrol->id,
        ]);
        $headfacility->api()->create([
            'api_id' => $apihistoryuser->id,
        ]);
        $headfacility->api()->create([
            'api_id' => $apipatchnotificationread->id,
        ]);
        $headfacility->api()->create([
            'api_id' => $apiaccesscontroldetail->id,
        ]);
        $headfacility->api()->create([
            'api_id' => $apiincidentdetail->id,
        ]);
        $headfacility->api()->create([
            'api_id' => $apipostcontrolapprove->id,
        ]);
        $headfacility->api()->create([
            'api_id' => $apipostincidentapprove->id,
        ]);
        $headfacility->api()->create([
            'api_id' => $apimaintenances->id,
        ]);
        $headfacility->api()->create([
            'api_id' => $apimaintenance->id,
        ]);
        $headfacility->api()->create([
            'api_id' => $apimaintenanceset->id,
        ]);
        $headfacility->api()->create([
            'api_id' => $apimaintenancedone->id,
        ]);
        $cleaningservice->web()->create([
            'web_id' => $effective->id,
        ]);
        $cleaningservice->web()->create([
            'web_id' => $dashboard->id
        ]);
        $cleaningservice->web()->create([
            'web_id' => $profile->id,
        ]);
        $cleaningservice->web()->create([
            'web_id' => $reschedule->id,
        ]);
        $cleaningservice->web()->create([
            'web_id' => $basicDaily->id,
        ]);
        $cleaningservice->web()->create([
            'web_id' => $basicDetail->id,
        ]);
        $cleaningservice->web()->create([
            'web_id' => $rescheduleCreate->id,
        ]);
        $cleaningservice->web()->create([
            'web_id' => $incident->id,
        ]);
        $cleaningservice->web()->create([
            'web_id' => $incidentCreate->id,
        ]);
        $cleaningservice->web()->create([
            'web_id' => $userConteact->id,
        ]);
        $cleaningservice->web()->create([
            'web_id' => $item->id,
        ]);
        $cleaningservice->web()->create([
            'web_id' => $control->id,
        ]);
        $cleaningservice->web()->create([
            'web_id' => $controlcreate->id,
        ]);
        $cleaningservice->web()->create([
            'web_id' => $userHistory->id,
        ]);
        $cleaningservice->web()->create([
            'web_id' => $incidentPreview->id,
        ]);
        $cleaningservice->web()->create([
            'web_id' => $controlPreview->id,
        ]);
        $cleaningservice->web()->create([
            'web_id' => $controlEdit->id,
        ]);
        $cleaningservice->web()->create([
            'web_id' => $incidentEdit->id,
        ]);
        $cleaningservice->web()->create([
            'web_id' => $maintenances->id,
        ]);
        $cleaningservice->web()->create([
            'web_id' => $absences->id,
        ]);
        $cleaningservice->api()->create([
            'api_id' => $apireschedulecreate->id,
        ]);
        $cleaningservice->api()->create([
            'api_id' => $apireschedule->id,
        ]);
        $cleaningservice->api()->create([
            'api_id' => $apiincidents->id,
        ]);
        $cleaningservice->api()->create([
            'api_id' => $apipostincident->id,
        ]);
        $cleaningservice->api()->create([
            'api_id' => $apipatchincident->id,
        ]);
        $cleaningservice->api()->create([
            'api_id' => $apideleteincident->id,
        ]);
        $cleaningservice->api()->create([
            'api_id' => $apibasiccreate->id,
        ]);
        $cleaningservice->api()->create([
            'api_id' => $apibasicdone->id,
        ]);
        $cleaningservice->api()->create([
            'api_id' => $apiabsencreate->id,
        ]);
        $cleaningservice->api()->create([
            'api_id' => $apiabsens->id,
        ]);
        $cleaningservice->api()->create([
            'api_id' => $apiabsen->id,
        ]);
        $cleaningservice->api()->create([
            'api_id' => $apicontract->id,
        ]);
        $cleaningservice->api()->create([
            'api_id' => $apiaccessitem->id,
        ]);
        $cleaningservice->api()->create([
            'api_id' => $apiaccesscontrol->id,
        ]);
        $cleaningservice->api()->create([
            'api_id' => $apiaccesscontrolbasic->id,
        ]);
        $cleaningservice->api()->create([
            'api_id' => $apipostcontrol->id,
        ]);
        $cleaningservice->api()->create([
            'api_id' => $apipatchcontrol->id,
        ]);
        $cleaningservice->api()->create([
            'api_id' => $apideletecontrol->id,
        ]);
        $cleaningservice->api()->create([
            'api_id' => $apihistoryuser->id,
        ]);
        $cleaningservice->api()->create([
            'api_id' => $apipatchnotificationread->id,
        ]);
        $cleaningservice->api()->create([
            'api_id' => $apiaccesscontroldetail->id,
        ]);
        $cleaningservice->api()->create([
            'api_id' => $apiincidentdetail->id,
        ]);
        //FIX: pasang API Access Unread Notifications ke $cleaningservice (sebelumnya belum terpasang)
        $cleaningservice->api()->create([
            'api_id' => $apiaccessunnotification->id,
        ]);
        $cleaningservice->api()->create([
            'api_id' => $apimaintenances->id,
        ]);
        $cleaningservice->api()->create([
            'api_id' => $apimaintenance->id,
        ]);
        $cleaningservice->api()->create([
            'api_id' => $apimaintenanceset->id,
        ]);
        $cleaningservice->api()->create([
            'api_id' => $apimaintenancedone->id,
        ]);
        $engineering->web()->create([
            'web_id' => $effective->id,
        ]);
        $engineering->web()->create([
            'web_id' => $dashboard->id
        ]);
        $engineering->web()->create([
            'web_id' => $profile->id,
        ]);
        $engineering->web()->create([
            'web_id' => $reschedule->id,
        ]);
        $engineering->web()->create([
            'web_id' => $basicDaily->id,
        ]);
        $engineering->web()->create([
            'web_id' => $basicDetail->id,
        ]);
        $engineering->web()->create([
            'web_id' => $rescheduleCreate->id,
        ]);
        //FIX: duplikat $reschedule dihapus dari $engineering
        $engineering->web()->create([
            'web_id' => $incident->id,
        ]);
        $engineering->web()->create([
            'web_id' => $incidentCreate->id,
        ]);
        $engineering->web()->create([
            'web_id' => $userConteact->id,
        ]);
        $engineering->web()->create([
            'web_id' => $item->id,
        ]);
        $engineering->web()->create([
            'web_id' => $control->id,
        ]);
        $engineering->web()->create([
            'web_id' => $controlcreate->id,
        ]);
        $engineering->web()->create([
            'web_id' => $userHistory->id,
        ]);
        $engineering->web()->create([
            'web_id' => $incidentPreview->id,
        ]);
        $engineering->web()->create([
            'web_id' => $controlPreview->id,
        ]);
        $engineering->web()->create([
            'web_id' => $maintenances->id,
        ]);
        //FIX: tambah akses $controlEdit, $incidentEdit untuk $engineering
        $engineering->web()->create([
            'web_id' => $controlEdit->id,
        ]);
        $engineering->web()->create([
            'web_id' => $incidentEdit->id,
        ]);
        $engineering->web()->create([
            'web_id' => $absences->id,
        ]);
        $engineering->api()->create([
            'api_id' => $apimaintenances->id,
        ]);
        $engineering->api()->create([
            'api_id' => $apimaintenance->id,
        ]);
        $engineering->api()->create([
            'api_id' => $apimaintenanceset->id,
        ]);
        $engineering->api()->create([
            'api_id' => $apimaintenancedone->id,
        ]);
        $engineering->api()->create([
            'api_id' => $apireschedulecreate->id,
        ]);
        $engineering->api()->create([
            'api_id' => $apireschedule->id,
        ]);
        $engineering->api()->create([
            'api_id' => $apiincidents->id,
        ]);
        $engineering->api()->create([
            'api_id' => $apipostincident->id,
        ]);
        $engineering->api()->create([
            'api_id' => $apipatchincident->id,
        ]);
        $engineering->api()->create([
            'api_id' => $apideleteincident->id,
        ]);
        $engineering->api()->create([
            'api_id' => $apibasiccreate->id,
        ]);
        $engineering->api()->create([
            'api_id' => $apibasicdone->id,
        ]);
        //FIX: duplikat $apipostincident dihapus dari $engineering
        $engineering->api()->create([
            'api_id' => $apiabsencreate->id,
        ]);
        $engineering->api()->create([
            'api_id' => $apiabsens->id,
        ]);
        $engineering->api()->create([
            'api_id' => $apiabsen->id,
        ]);
        $engineering->api()->create([
            'api_id' => $apicontract->id,
        ]);
        $engineering->api()->create([
            'api_id' => $apiaccessitem->id,
        ]);
        $engineering->api()->create([
            'api_id' => $apiaccesscontrol->id,
        ]);
        $engineering->api()->create([
            'api_id' => $apiaccesscontrolbasic->id,
        ]);
        $engineering->api()->create([
            'api_id' => $apipostcontrol->id,
        ]);
        $engineering->api()->create([
            'api_id' => $apipatchcontrol->id,
        ]);
        $engineering->api()->create([
            'api_id' => $apideletecontrol->id,
        ]);
        $engineering->api()->create([
            'api_id' => $apihistoryuser->id,
        ]);
        $engineering->api()->create([
            'api_id' => $apipatchnotificationread->id,
        ]);
        $engineering->api()->create([
            'api_id' => $apiaccesscontroldetail->id,
        ]);
        $engineering->api()->create([
            'api_id' => $apiincidentdetail->id,
        ]);
        //FIX: pasang API Access Unread Notifications ke $engineering (sebelumnya belum terpasang)
        $engineering->api()->create([
            'api_id' => $apiaccessunnotification->id,
        ]);
        //FIX: tambah akses $control, $controlcreate, $controlEdit, $controlPreview, $incident, $incidentCreate, $incidentEdit, $incidentPreview, $apiaccesscontrol, $apiaccesscontrolbasic, $apipostcontrol, $apipatchcontrol, $apideletecontrol, $apiaccesscontroldetail, $apiincidents, $apipostincident, $apipatchincident, $apideleteincident, $apiincidentdetail untuk $stafffacility
        $stafffacility->web()->create([
            'web_id' => $effective->id,
        ]);
        $stafffacility->web()->create([
            'web_id' => $control->id,
        ]);
        $stafffacility->web()->create([
            'web_id' => $controlcreate->id,
        ]);
        $stafffacility->web()->create([
            'web_id' => $controlEdit->id,
        ]);
        $stafffacility->web()->create([
            'web_id' => $controlPreview->id,
        ]);
        $stafffacility->web()->create([
            'web_id' => $incident->id,
        ]);
        $stafffacility->web()->create([
            'web_id' => $incidentCreate->id,
        ]);
        $stafffacility->web()->create([
            'web_id' => $incidentEdit->id,
        ]);
        $stafffacility->web()->create([
            'web_id' => $incidentPreview->id,
        ]);
        $stafffacility->web()->create([
            'web_id' => $maintenances->id,
        ]);
        $stafffacility->web()->create([
            'web_id' => $absences->id,
        ]);
        //FIX: pasang API Read & Unread Notifications ke $stafffacility (sebelumnya belum punya izin API sama sekali)
        $stafffacility->api()->create([
            'api_id' => $apipatchnotificationread->id,
        ]);
        $stafffacility->api()->create([
            'api_id' => $apiaccessunnotification->id,
        ]);
        $stafffacility->api()->create([
            'api_id' => $apimaintenances->id,
        ]);
        $stafffacility->api()->create([
            'api_id' => $apimaintenance->id,
        ]);
        $stafffacility->api()->create([
            'api_id' => $apimaintenanceset->id,
        ]);
        $stafffacility->api()->create([
            'api_id' => $apimaintenancedone->id,
        ]);
        $stafffacility->api()->create([
            'api_id' => $apiaccesscontrol->id,
        ]);
        $stafffacility->api()->create([
            'api_id' => $apiaccesscontrolbasic->id,
        ]);
        $stafffacility->api()->create([
            'api_id' => $apipostcontrol->id,
        ]);
        $stafffacility->api()->create([
            'api_id' => $apipatchcontrol->id,
        ]);
        $stafffacility->api()->create([
            'api_id' => $apideletecontrol->id,
        ]);
        $stafffacility->api()->create([
            'api_id' => $apiaccesscontroldetail->id,
        ]);
        $stafffacility->api()->create([
            'api_id' => $apiincidents->id,
        ]);
        $stafffacility->api()->create([
            'api_id' => $apipostincident->id,
        ]);
        $stafffacility->api()->create([
            'api_id' => $apipatchincident->id,
        ]);
        $stafffacility->api()->create([
            'api_id' => $apideleteincident->id,
        ]);
        $stafffacility->api()->create([
            'api_id' => $apiincidentdetail->id,
        ]);

        //OFFICE
        $office = $level3->division()->create([
            'name' => 'Office',
            'slug' => 'office',
            'description' => 'The division with the highest access rights, responsible for managing system operations, master data, and all company activities.'
        ]);
        $office->unit()->create([
            'unit_id' => $BH->id
        ]);
        $workoffice = $office->worktime()->create([
            'work_time_id' => $fulltime->id,
            'work' => 1
        ]);
        $offoffice = $office->worktime()->create([
            'work_time_id' => $fulltime->id,
            'work' => 0
        ]);
        $headoffice = DivisionPosition::create([
            'name' => 'Head of Office',
            'slug' => 'head-of-office',
            'position_id' => $head->id,
            'division_id' => $office->id
        ]);
        $headoffice->web()->create([
            'web_id' => $dailyTask->id,
        ]);
        $headoffice->api()->create([
            'api_id' => $apidailytaskpersonal->id,
        ]);
        $headoffice->api()->create([
            'api_id' => $apibasicapprove->id,
        ]);
        $hrd = DivisionPosition::create([
            'name' => 'Admin HRD',
            'slug' => 'admin-hrd',
            'position_id' => $staff->id,
            'division_id' => $office->id
        ]);
        $inventory = DivisionPosition::create([
            'name' => 'Admin Inventory',
            'slug' => 'admin-inventory',
            'position_id' => $staff->id,
            'division_id' => $office->id
        ]);
        $accounting = DivisionPosition::create([
            'name' => 'Accounting',
            'slug' => 'accounting',
            'position_id' => $staff->id,
            'division_id' => $office->id
        ]);
        $receivable = DivisionPosition::create([
            'name' => 'receivable',
            'slug' => 'receivable',
            'position_id' => $staff->id,
            'division_id' => $office->id
        ]);
        $staffoffice = DivisionPosition::create([
            'name' => 'Staff of Office',
            'slug' => 'staff-of-office',
            'position_id' => $staff->id,
            'division_id' => $office->id
        ]);
        $headoffice->web()->create([
            'web_id' => $effective->id,
        ]);
        $headoffice->web()->create([
            'web_id' => $dashboard->id
        ]);
        $headoffice->web()->create([
            'web_id' => $profile->id,
        ]);
        $headoffice->web()->create([
            'web_id' => $userDetail->id
        ]);
        $headoffice->web()->create([
            'web_id' => $reschedule->id,
        ]);
        $headoffice->web()->create([
            'web_id' => $basicDaily->id,
        ]);
        $headoffice->web()->create([
            'web_id' => $basicDetail->id,
        ]);
        $headoffice->web()->create([
            'web_id' => $rescheduleCreate->id,
        ]);
        //FIX: duplikat $reschedule dihapus dari $headoffice
        $headoffice->web()->create([
            'web_id' => $incident->id,
        ]);
        $headoffice->web()->create([
            'web_id' => $incidentCreate->id,
        ]);
        $headoffice->web()->create([
            'web_id' => $logistics->id,
        ]);
        $headoffice->web()->create([
            'web_id' => $userConteact->id,
        ]);
        $headoffice->web()->create([
            'web_id' => $order->id,
        ]);
        $headoffice->web()->create([
            'web_id' => $notification->id,
        ]);
        $headoffice->web()->create([
            'web_id' => $workorder->id,
        ]);
        $headoffice->web()->create([
            'web_id' => $item->id,
        ]);
        $headoffice->web()->create([
            'web_id' => $control->id,
        ]);
        $headoffice->web()->create([
            'web_id' => $controlcreate->id,
        ]);
        $headoffice->web()->create([
            'web_id' => $scheduledaily->id,
        ]);
        $headoffice->web()->create([
            'web_id' => $scheduledailyedit->id,
        ]);
        $headoffice->web()->create([
            'web_id' => $userHistory->id,
        ]);
        $headoffice->web()->create([
            'web_id' => $incidentPreview->id,
        ]);
        $headoffice->web()->create([
            'web_id' => $controlPreview->id,
        ]);
        //FIX: tambah akses $controlEdit, $incidentEdit, $apipostcontrolapprove, $apipostincidentapprove untuk $headoffice
        $headoffice->web()->create([
            'web_id' => $controlEdit->id,
        ]);
        $headoffice->web()->create([
            'web_id' => $incidentEdit->id,
        ]);
        //FIX: tambah akses $absences dan $presences untuk $headoffice
        $headoffice->web()->create([
            'web_id' => $presences->id,
        ]);
        $headoffice->web()->create([
            'web_id' => $absences->id,
        ]);
        $headoffice->api()->create([
            'api_id' => $apiusers->id,
        ]);
        $headoffice->api()->create([
            'api_id' => $apischedulecreate->id,
        ]);
        $headoffice->api()->create([
            'api_id' => $apischeduleedit->id,
        ]);
        $headoffice->api()->create([
            'api_id' => $apireschedulecreate->id,
        ]);
        $headoffice->api()->create([
            'api_id' => $apireschedule->id,
        ]);
        $headoffice->api()->create([
            'api_id' => $apibasic->id,
        ]);
        $headoffice->api()->create([
            'api_id' => $apiincidents->id,
        ]);
        $headoffice->api()->create([
            'api_id' => $apipostincident->id,
        ]);
        $headoffice->api()->create([
            'api_id' => $apipatchincident->id,
        ]);
        $headoffice->api()->create([
            'api_id' => $apideleteincident->id,
        ]);
        $headoffice->api()->create([
            'api_id' => $apibasiccreate->id,
        ]);
        $headoffice->api()->create([
            'api_id' => $apibasicdone->id,
        ]);
        //FIX: duplikat $apipostincident dihapus dari $headoffice
        $headoffice->api()->create([
            'api_id' => $apiabsencreate->id,
        ]);
        $headoffice->api()->create([
            'api_id' => $apiabsens->id,
        ]);
        $headoffice->api()->create([
            'api_id' => $apiabsen->id,
        ]);
        $headoffice->api()->create([
            'api_id' => $apicontract->id,
        ]);
        $headoffice->api()->create([
            'api_id' => $apiaccessorder->id,
        ]);
        $headoffice->api()->create([
            'api_id' => $apipostorder->id,
        ]);
        $headoffice->api()->create([
            'api_id' => $apipatchorder->id,
        ]);
        $headoffice->api()->create([
            'api_id' => $apiaccessnotification->id,
        ]);
        $headoffice->api()->create([
            'api_id' => $apiaccessunnotification->id,
        ]);
        $headoffice->api()->create([
            'api_id' => $apipostnotification->id,
        ]);
        $headoffice->api()->create([
            'api_id' => $apipatchnotification->id,
        ]);
        $headoffice->api()->create([
            'api_id' => $apideletenotification->id,
        ]);
        $headoffice->api()->create([
            'api_id' => $apiaccessworkorder->id,
        ]);
        $headoffice->api()->create([
            'api_id' => $apipostworkorder->id,
        ]);
        $headoffice->api()->create([
            'api_id' => $apipatchworkorder->id,
        ]);
        $headoffice->api()->create([
            'api_id' => $apideleteworkorder->id,
        ]);
        $headoffice->api()->create([
            'api_id' => $apiaccessitem->id,
        ]);
        $headoffice->api()->create([
            'api_id' => $apiaccesscontrol->id,
        ]);
        $headoffice->api()->create([
            'api_id' => $apiaccesscontrolbasic->id,
        ]);
        $headoffice->api()->create([
            'api_id' => $apipostcontrol->id,
        ]);
        $headoffice->api()->create([
            'api_id' => $apipatchcontrol->id,
        ]);
        $headoffice->api()->create([
            'api_id' => $apideletecontrol->id,
        ]);
        $headoffice->api()->create([
            'api_id' => $apihistoryuser->id,
        ]);
        $headoffice->api()->create([
            'api_id' => $apipatchnotificationread->id,
        ]);
        $headoffice->api()->create([
            'api_id' => $apiaccesscontroldetail->id,
        ]);
        $headoffice->api()->create([
            'api_id' => $apiincidentdetail->id,
        ]);
        $headoffice->api()->create([
            'api_id' => $apipostcontrolapprove->id,
        ]);
        $headoffice->api()->create([
            'api_id' => $apipostincidentapprove->id,
        ]);
        $hrd->web()->create([
            'web_id' => $dashboard->id
        ]);
        $hrd->web()->create([
            'web_id' => $profile->id,
        ]);
        $hrd->web()->create([
            'web_id' => $reschedule->id,
        ]);
        $hrd->web()->create([
            'web_id' => $basicDaily->id,
        ]);
        $hrd->web()->create([
            'web_id' => $basicDetail->id,
        ]);
        $hrd->web()->create([
            'web_id' => $rescheduleCreate->id,
        ]);
        //FIX: duplikat $reschedule dihapus dari $hrd
        $hrd->web()->create([
            'web_id' => $incident->id,
        ]);
        $hrd->web()->create([
            'web_id' => $incidentCreate->id,
        ]);
        $hrd->web()->create([
            'web_id' => $userConteact->id,
        ]);
        $hrd->web()->create([
            'web_id' => $order->id,
        ]);
        $hrd->web()->create([
            'web_id' => $notification->id,
        ]);
        $hrd->web()->create([
            'web_id' => $item->id,
        ]);
        $hrd->web()->create([
            'web_id' => $control->id,
        ]);
        $hrd->web()->create([
            'web_id' => $controlcreate->id,
        ]);
        $hrd->web()->create([
            'web_id' => $userHistory->id,
        ]);
        $hrd->web()->create([
            'web_id' => $incidentPreview->id,
        ]);
        $hrd->web()->create([
            'web_id' => $controlPreview->id,
        ]);
        //FIX: tambah akses $controlEdit, $incidentEdit untuk $hrd
        $hrd->web()->create([
            'web_id' => $controlEdit->id,
        ]);
        $hrd->web()->create([
            'web_id' => $incidentEdit->id,
        ]);
        //FIX: tambah akses $absences, $presences, dan $effective untuk $hrd
        $hrd->web()->create([
            'web_id' => $presences->id,
        ]);
        $hrd->web()->create([
            'web_id' => $effective->id,
        ]);
        $hrd->web()->create([
            'web_id' => $absences->id,
        ]);
        $hrd->web()->create([
            'web_id' => $schedule->id,
        ]);
        $hrd->api()->create([
            'api_id' => $apimonthgenerate->id,
        ]);
        $hrd->api()->create([
            'api_id' => $apimonthdelete->id,
        ]);
        $hrd->api()->create([
            'api_id' => $apireschedulecreate->id,
        ]);
        $hrd->api()->create([
            'api_id' => $apireschedule->id,
        ]);
        $hrd->api()->create([
            'api_id' => $apiincidents->id,
        ]);
        $hrd->api()->create([
            'api_id' => $apipostincident->id,
        ]);
        $hrd->api()->create([
            'api_id' => $apipatchincident->id,
        ]);
        $hrd->api()->create([
            'api_id' => $apideleteincident->id,
        ]);
        $hrd->api()->create([
            'api_id' => $apibasiccreate->id,
        ]);
        $hrd->api()->create([
            'api_id' => $apibasicdone->id,
        ]);
        $hrd->api()->create([
            'api_id' => $apiabsencreate->id,
        ]);
        $hrd->api()->create([
            'api_id' => $apiabsens->id,
        ]);
        $hrd->api()->create([
            'api_id' => $apiabsen->id,
        ]);
        $hrd->api()->create([
            'api_id' => $apicontract->id,
        ]);
        $hrd->api()->create([
            'api_id' => $apipostcontractuser->id,
        ]);
        $hrd->api()->create([
            'api_id' => $apipatchcontractuser->id,
        ]);
        $hrd->api()->create([
            'api_id' => $apideletecontractuser->id,
        ]);
        $hrd->api()->create([
            'api_id' => $apiuserdownloadpdfrequest->id,
        ]);
        $hrd->api()->create([
            'api_id' => $apiuserdownloadxlsxrequest->id,
        ]);
        $hrd->api()->create([
            'api_id' => $apiuseralldownloadxlsx->id,
        ]);
        $hrd->api()->create([
            'api_id' => $apischeduledownloadxlsx->id,
        ]);
        $hrd->api()->create([
            'api_id' => $apischeduledownloadpdf->id,
        ]);
        $hrd->api()->create([
            'api_id' => $apirescheduledownloadxlsx->id,
        ]);
        $hrd->api()->create([
            'api_id' => $apirescheduledownloadpdf->id,
        ]);
        $hrd->api()->create([
            'api_id' => $apiabsencedownloadxlsx->id,
        ]);
        $hrd->api()->create([
            'api_id' => $apiabsencedownloadpdf->id,
        ]);
        $hrd->api()->create([
            'api_id' => $apipresencedownloadxlsx->id,
        ]);
        $hrd->api()->create([
            'api_id' => $apipresencedownloadpdf->id,
        ]);
        $hrd->api()->create([
            'api_id' => $apieffectivescheduledownloadxlsx->id,
        ]);
        $hrd->api()->create([
            'api_id' => $apieffectivescheduledownloadpdf->id,
        ]);
        $hrd->api()->create([
            'api_id' => $apipresenceupload->id,
        ]);
        $hrd->api()->create([
            'api_id' => $apitempletepresencedownloadxlsx->id,
        ]);
        $hrd->api()->create([
            'api_id' => $apiacessreadyfile->id,
        ]);
        $hrd->api()->create([
            'api_id' => $apidownloadfile->id,
        ]);
        $hrd->api()->create([
            'api_id' => $apiuseralldownloadpdf->id,
        ]);
        $hrd->api()->create([
            'api_id' => $apiusers->id,
        ]);
        $hrd->api()->create([
            'api_id' => $apiaccessorder->id,
        ]);
        $hrd->api()->create([
            'api_id' => $apipostorder->id,
        ]);
        $hrd->api()->create([
            'api_id' => $apipatchorder->id,
        ]);
        $hrd->api()->create([
            'api_id' => $apiaccessnotification->id,
        ]);
        $hrd->api()->create([
            'api_id' => $apiaccessunnotification->id,
        ]);
        $hrd->api()->create([
            'api_id' => $apipostnotification->id,
        ]);
        $hrd->api()->create([
            'api_id' => $apipatchnotification->id,
        ]);
        $hrd->api()->create([
            'api_id' => $apideletenotification->id,
        ]);
        $hrd->api()->create([
            'api_id' => $apiaccessitem->id,
        ]);
        $hrd->api()->create([
            'api_id' => $apiaccesscontrol->id,
        ]);
        $hrd->api()->create([
            'api_id' => $apiaccesscontrolbasic->id,
        ]);
        $hrd->api()->create([
            'api_id' => $apipostcontrol->id,
        ]);
        $hrd->api()->create([
            'api_id' => $apipatchcontrol->id,
        ]);
        $hrd->api()->create([
            'api_id' => $apideletecontrol->id,
        ]);
        $hrd->api()->create([
            'api_id' => $apihistoryuser->id,
        ]);
        $hrd->api()->create([
            'api_id' => $apipatchnotificationread->id,
        ]);
        $hrd->api()->create([
            'api_id' => $apiaccesscontroldetail->id,
        ]);
        $hrd->api()->create([
            'api_id' => $apiincidentdetail->id,
        ]);
        $hrd->api()->create([
            'api_id' => $apiaccesspresences->id,
        ]);
        $hrd->api()->create([
            'api_id' => $apipostpresences->id,
        ]);
        $hrd->api()->create([
            'api_id' => $apideletepresences->id,
        ]);
        $inventory->web()->create([
            'web_id' => $effective->id,
        ]);
        $inventory->web()->create([
            'web_id' => $dashboard->id
        ]);
        $inventory->web()->create([
            'web_id' => $profile->id,
        ]);
        $inventory->web()->create([
            'web_id' => $reschedule->id,
        ]);
        $inventory->web()->create([
            'web_id' => $basicDaily->id,
        ]);
        $inventory->web()->create([
            'web_id' => $basicDetail->id,
        ]);
        $inventory->web()->create([
            'web_id' => $rescheduleCreate->id,
        ]);
        $inventory->web()->create([
            'web_id' => $incident->id,
        ]);
        $inventory->web()->create([
            'web_id' => $incidentCreate->id,
        ]);
        $inventory->web()->create([
            'web_id' => $userConteact->id,
        ]);
        $inventory->web()->create([
            'web_id' => $order->id,
        ]);
        $inventory->web()->create([
            'web_id' => $item->id,
        ]);
        $inventory->web()->create([
            'web_id' => $control->id,
        ]);
        $inventory->web()->create([
            'web_id' => $controlcreate->id,
        ]);
        $inventory->web()->create([
            'web_id' => $userHistory->id,
        ]);
        $inventory->web()->create([
            'web_id' => $incidentPreview->id,
        ]);
        $inventory->web()->create([
            'web_id' => $controlPreview->id,
        ]);
        $inventory->web()->create([
            'web_id' => $controlEdit->id,
        ]);
        $inventory->web()->create([
            'web_id' => $incidentEdit->id,
        ]);
        $inventory->web()->create([
            'web_id' => $arrive->id,
        ]);
        $inventory->web()->create([
            'web_id' => $absences->id,
        ]);
        $inventory->api()->create([
            'api_id' => $apireschedulecreate->id,
        ]);
        $inventory->api()->create([
            'api_id' => $apireschedule->id,
        ]);
        $inventory->api()->create([
            'api_id' => $apiincidents->id,
        ]);
        $inventory->api()->create([
            'api_id' => $apipostincident->id,
        ]);
        $inventory->api()->create([
            'api_id' => $apipatchincident->id,
        ]);
        $inventory->api()->create([
            'api_id' => $apideleteincident->id,
        ]);
        $inventory->api()->create([
            'api_id' => $apibasiccreate->id,
        ]);
        $inventory->api()->create([
            'api_id' => $apibasicdone->id,
        ]);
        //FIX: duplikat $apipostincident dihapus dari $inventory
        $inventory->api()->create([
            'api_id' => $apiabsencreate->id,
        ]);
        $inventory->api()->create([
            'api_id' => $apiabsens->id,
        ]);
        $inventory->api()->create([
            'api_id' => $apiabsen->id,
        ]);
        $inventory->api()->create([
            'api_id' => $apicontract->id,
        ]);
        $inventory->api()->create([
            'api_id' => $apiaccessorder->id,
        ]);
        $inventory->api()->create([
            'api_id' => $apiaccessapprovedorders->id,
        ]);
        $inventory->api()->create([
            'api_id' => $apiaccessarrives->id,
        ]);
        $inventory->api()->create([
            'api_id' => $apipostarrive->id,
        ]);
        $inventory->api()->create([
            'api_id' => $apipatcharrive->id,
        ]);
        $inventory->api()->create([
            'api_id' => $apiaccessnotification->id,
        ]);
        $inventory->api()->create([
            'api_id' => $apiaccessunnotification->id,
        ]);
        $inventory->api()->create([
            'api_id' => $apiaccessitem->id,
        ]);
        $inventory->api()->create([
            'api_id' => $apiaccesscontrol->id,
        ]);
        $inventory->api()->create([
            'api_id' => $apiaccesscontrolbasic->id,
        ]);
        $inventory->api()->create([
            'api_id' => $apipostcontrol->id,
        ]);
        $inventory->api()->create([
            'api_id' => $apipatchcontrol->id,
        ]);
        $inventory->api()->create([
            'api_id' => $apideletecontrol->id,
        ]);
        $inventory->api()->create([
            'api_id' => $apihistoryuser->id,
        ]);
        $inventory->api()->create([
            'api_id' => $apipostitem->id,
        ]);
        $inventory->api()->create([
            'api_id' => $apipatchitem->id,
        ]);
        $inventory->api()->create([
            'api_id' => $apideleteitem->id,
        ]);
        $inventory->api()->create([
            'api_id' => $apipatchnotificationread->id,
        ]);
        $inventory->api()->create([
            'api_id' => $apiaccesscontroldetail->id,
        ]);
        $inventory->api()->create([
            'api_id' => $apiincidentdetail->id,
        ]);
        $accounting->web()->create([
            'web_id' => $effective->id,
        ]);
        $accounting->web()->create([
            'web_id' => $dashboard->id
        ]);
        $accounting->web()->create([
            'web_id' => $profile->id,
        ]);
        $accounting->web()->create([
            'web_id' => $reschedule->id,
        ]);
        $accounting->web()->create([
            'web_id' => $basicDaily->id,
        ]);
        $accounting->web()->create([
            'web_id' => $basicDetail->id,
        ]);
        //FIX: duplikat $schedule dihapus dari $accounting
        //FIX: duplikat $reschedule dihapus dari $accounting
        $accounting->web()->create([
            'web_id' => $rescheduleCreate->id,
        ]);
        //FIX: duplikat $reschedule dihapus dari $accounting
        $accounting->web()->create([
            'web_id' => $incident->id,
        ]);
        $accounting->web()->create([
            'web_id' => $incidentCreate->id,
        ]);
        $accounting->web()->create([
            'web_id' => $userConteact->id,
        ]);
        $accounting->web()->create([
            'web_id' => $order->id,
        ]);
        $accounting->web()->create([
            'web_id' => $item->id,
        ]);
        $accounting->web()->create([
            'web_id' => $control->id,
        ]);
        $accounting->web()->create([
            'web_id' => $controlcreate->id,
        ]);
        $accounting->web()->create([
            'web_id' => $userHistory->id,
        ]);
        $accounting->web()->create([
            'web_id' => $incidentPreview->id,
        ]);
        $accounting->web()->create([
            'web_id' => $controlPreview->id,
        ]);
        //FIX: tambah akses $controlEdit, $incidentEdit untuk $accounting
        $accounting->web()->create([
            'web_id' => $controlEdit->id,
        ]);
        $accounting->web()->create([
            'web_id' => $incidentEdit->id,
        ]);
        $accounting->web()->create([
            'web_id' => $absences->id,
        ]);
        $accounting->api()->create([
            'api_id' => $apireschedulecreate->id,
        ]);
        $accounting->api()->create([
            'api_id' => $apireschedule->id,
        ]);
        $accounting->api()->create([
            'api_id' => $apiincidents->id,
        ]);
        $accounting->api()->create([
            'api_id' => $apipostincident->id,
        ]);
        $accounting->api()->create([
            'api_id' => $apipatchincident->id,
        ]);
        $accounting->api()->create([
            'api_id' => $apideleteincident->id,
        ]);
        $accounting->api()->create([
            'api_id' => $apibasiccreate->id,
        ]);
        $accounting->api()->create([
            'api_id' => $apibasicdone->id,
        ]);
        //FIX: duplikat $apipostincident dihapus dari $accounting
        $accounting->api()->create([
            'api_id' => $apiabsencreate->id,
        ]);
        $accounting->api()->create([
            'api_id' => $apiabsens->id,
        ]);
        $accounting->api()->create([
            'api_id' => $apiabsen->id,
        ]);
        $accounting->api()->create([
            'api_id' => $apicontract->id,
        ]);
        $accounting->api()->create([
            'api_id' => $apiaccessorder->id,
        ]);
        $accounting->api()->create([
            'api_id' => $apipostorder->id,
        ]);
        $accounting->api()->create([
            'api_id' => $apipatchorder->id,
        ]);
        $accounting->api()->create([
            'api_id' => $apiaccessnotification->id,
        ]);
        $accounting->api()->create([
            'api_id' => $apiaccessunnotification->id,
        ]);
        $accounting->api()->create([
            'api_id' => $apiaccessitem->id,
        ]);
        $accounting->api()->create([
            'api_id' => $apiaccesscontrol->id,
        ]);
        $accounting->api()->create([
            'api_id' => $apiaccesscontrolbasic->id,
        ]);
        $accounting->api()->create([
            'api_id' => $apipostcontrol->id,
        ]);
        $accounting->api()->create([
            'api_id' => $apipatchcontrol->id,
        ]);
        $accounting->api()->create([
            'api_id' => $apideletecontrol->id,
        ]);
        $accounting->api()->create([
            'api_id' => $apihistoryuser->id,
        ]);
        $accounting->api()->create([
            'api_id' => $apipatchnotificationread->id,
        ]);
        $accounting->api()->create([
            'api_id' => $apiaccesscontroldetail->id,
        ]);
        $accounting->api()->create([
            'api_id' => $apiincidentdetail->id,
        ]);
        $receivable->web()->create([
            'web_id' => $effective->id,
        ]);
        $receivable->web()->create([
            'web_id' => $dashboard->id
        ]);
        $receivable->web()->create([
            'web_id' => $profile->id,
        ]);
        $receivable->web()->create([
            'web_id' => $reschedule->id,
        ]);
        $receivable->web()->create([
            'web_id' => $basicDaily->id,
        ]);
        $receivable->web()->create([
            'web_id' => $basicDetail->id,
        ]);
        $receivable->web()->create([
            'web_id' => $rescheduleCreate->id,
        ]);
        //FIX: duplikat $reschedule dihapus dari $receivable
        $receivable->web()->create([
            'web_id' => $incident->id,
        ]);
        $receivable->web()->create([
            'web_id' => $incidentCreate->id,
        ]);
        $receivable->web()->create([
            'web_id' => $userConteact->id,
        ]);
        $receivable->web()->create([
            'web_id' => $order->id,
        ]);
        $receivable->web()->create([
            'web_id' => $item->id,
        ]);
        $receivable->web()->create([
            'web_id' => $control->id,
        ]);
        $receivable->web()->create([
            'web_id' => $controlcreate->id,
        ]);
        $receivable->web()->create([
            'web_id' => $userHistory->id,
        ]);
        $receivable->web()->create([
            'web_id' => $incidentPreview->id,
        ]);
        $receivable->web()->create([
            'web_id' => $controlPreview->id,
        ]);
        //FIX: tambah akses $controlEdit, $incidentEdit untuk $receivable
        $receivable->web()->create([
            'web_id' => $controlEdit->id,
        ]);
        $receivable->web()->create([
            'web_id' => $incidentEdit->id,
        ]);
        $receivable->web()->create([
            'web_id' => $absences->id,
        ]);
        $receivable->api()->create([
            'api_id' => $apireschedulecreate->id,
        ]);
        $receivable->api()->create([
            'api_id' => $apireschedule->id,
        ]);
        $receivable->api()->create([
            'api_id' => $apiincidents->id,
        ]);
        $receivable->api()->create([
            'api_id' => $apipostincident->id,
        ]);
        $receivable->api()->create([
            'api_id' => $apipatchincident->id,
        ]);
        $receivable->api()->create([
            'api_id' => $apideleteincident->id,
        ]);
        $receivable->api()->create([
            'api_id' => $apibasiccreate->id,
        ]);
        $receivable->api()->create([
            'api_id' => $apibasicdone->id,
        ]);
        //FIX: duplikat $apipostincident dihapus dari $receivable
        $receivable->api()->create([
            'api_id' => $apiabsencreate->id,
        ]);
        $receivable->api()->create([
            'api_id' => $apiabsens->id,
        ]);
        $receivable->api()->create([
            'api_id' => $apiabsen->id,
        ]);
        $receivable->api()->create([
            'api_id' => $apicontract->id,
        ]);
        $receivable->api()->create([
            'api_id' => $apiaccessorder->id,
        ]);
        $receivable->api()->create([
            'api_id' => $apipostorder->id,
        ]);
        $receivable->api()->create([
            'api_id' => $apipatchorder->id,
        ]);
        $receivable->api()->create([
            'api_id' => $apiaccessnotification->id,
        ]);
        $receivable->api()->create([
            'api_id' => $apiaccessunnotification->id,
        ]);
        $receivable->api()->create([
            'api_id' => $apiaccessitem->id,
        ]);
        $receivable->api()->create([
            'api_id' => $apiaccesscontrol->id,
        ]);
        $receivable->api()->create([
            'api_id' => $apiaccesscontrolbasic->id,
        ]);
        $receivable->api()->create([
            'api_id' => $apipostcontrol->id,
        ]);
        $receivable->api()->create([
            'api_id' => $apipatchcontrol->id,
        ]);
        $receivable->api()->create([
            'api_id' => $apideletecontrol->id,
        ]);
        $receivable->api()->create([
            'api_id' => $apihistoryuser->id,
        ]);
        $receivable->api()->create([
            'api_id' => $apipatchnotificationread->id,
        ]);
        $receivable->api()->create([
            'api_id' => $apiaccesscontroldetail->id,
        ]);
        $receivable->api()->create([
            'api_id' => $apiincidentdetail->id,
        ]);
        $staffoffice->web()->create([
            'web_id' => $effective->id,
        ]);
        $staffoffice->web()->create([
            'web_id' => $dashboard->id
        ]);
        $staffoffice->web()->create([
            'web_id' => $profile->id,
        ]);
        $staffoffice->web()->create([
            'web_id' => $reschedule->id,
        ]);
        $staffoffice->web()->create([
            'web_id' => $basicDaily->id,
        ]);
        $staffoffice->web()->create([
            'web_id' => $basicDetail->id,
        ]);
        $staffoffice->web()->create([
            'web_id' => $rescheduleCreate->id,
        ]);
        //FIX: duplikat $reschedule dihapus dari $staffoffice
        $staffoffice->web()->create([
            'web_id' => $incident->id,
        ]);
        $staffoffice->web()->create([
            'web_id' => $incidentCreate->id,
        ]);
        $staffoffice->web()->create([
            'web_id' => $logistics->id,
        ]);
        $staffoffice->web()->create([
            'web_id' => $userConteact->id,
        ]);
        $staffoffice->web()->create([
            'web_id' => $item->id,
        ]);
        $staffoffice->web()->create([
            'web_id' => $control->id,
        ]);
        $staffoffice->web()->create([
            'web_id' => $controlcreate->id,
        ]);
        $staffoffice->web()->create([
            'web_id' => $userHistory->id,
        ]);
        $staffoffice->web()->create([
            'web_id' => $incidentPreview->id,
        ]);
        $staffoffice->web()->create([
            'web_id' => $controlPreview->id,
        ]);
        $staffoffice->web()->create([
            'web_id' => $controlEdit->id,
        ]);
        $staffoffice->web()->create([
            'web_id' => $incidentEdit->id,
        ]);
        $staffoffice->web()->create([
            'web_id' => $absences->id,
        ]);
        $staffoffice->api()->create([
            'api_id' => $apireschedulecreate->id,
        ]);
        $staffoffice->api()->create([
            'api_id' => $apireschedule->id,
        ]);
        $staffoffice->api()->create([
            'api_id' => $apiincidents->id,
        ]);
        $staffoffice->api()->create([
            'api_id' => $apipostincident->id,
        ]);
        $staffoffice->api()->create([
            'api_id' => $apipatchincident->id,
        ]);
        $staffoffice->api()->create([
            'api_id' => $apideleteincident->id,
        ]);
        $staffoffice->api()->create([
            'api_id' => $apibasiccreate->id,
        ]);
        $staffoffice->api()->create([
            'api_id' => $apibasicdone->id,
        ]);
        //FIX: duplikat $apipostincident dihapus dari $staffoffice
        $staffoffice->api()->create([
            'api_id' => $apiabsencreate->id,
        ]);
        $staffoffice->api()->create([
            'api_id' => $apiabsens->id,
        ]);
        $staffoffice->api()->create([
            'api_id' => $apiabsen->id,
        ]);
        $staffoffice->api()->create([
            'api_id' => $apicontract->id,
        ]);
        $staffoffice->api()->create([
            'api_id' => $apiaccessnotification->id,
        ]);
        $staffoffice->api()->create([
            'api_id' => $apiaccessunnotification->id,
        ]);
        $staffoffice->api()->create([
            'api_id' => $apiaccessitem->id,
        ]);
        $staffoffice->api()->create([
            'api_id' => $apiaccesscontrol->id,
        ]);
        $staffoffice->api()->create([
            'api_id' => $apiaccesscontrolbasic->id,
        ]);
        $staffoffice->api()->create([
            'api_id' => $apipostcontrol->id,
        ]);
        $staffoffice->api()->create([
            'api_id' => $apipatchcontrol->id,
        ]);
        $staffoffice->api()->create([
            'api_id' => $apideletecontrol->id,
        ]);
        $staffoffice->api()->create([
            'api_id' => $apihistoryuser->id,
        ]);
        $staffoffice->api()->create([
            'api_id' => $apipatchnotificationread->id,
        ]);
        $staffoffice->api()->create([
            'api_id' => $apiaccesscontroldetail->id,
        ]);
        $staffoffice->api()->create([
            'api_id' => $apiincidentdetail->id,
        ]);

        $waiter = $level3->division()->create([
            'name' => 'Waiter',
            'slug' => 'waiter',
            'description' => 'The division with the highest access rights, responsible for managing system operations, master data, and all company activities.'
        ]);
        $waiter->unit()->create([
            'unit_id' => $FH->id
        ]);
        $waiter->worktime()->create([
            'work_time_id' => $fulltime->id,
            'work' => 1
        ]);
        $waiter->worktime()->create([
            'work_time_id' => $fulltime->id,
            'work' => 0
        ]);
        $headwaiter = DivisionPosition::create([
            'name' => 'Head of Waiter',
            'slug' => 'head-of-waiter',
            'position_id' => $head->id,
            'division_id' => $waiter->id
        ]);
        $headwaiter->web()->create([
            'web_id' => $effective->id,
        ]);
        $headwaiter->web()->create([
            'web_id' => $dashboard->id,
        ]);
        $headwaiter->web()->create([
            'web_id' => $profile->id,
        ]);
        $headwaiter->web()->create([
            'web_id' => $userDetail->id,
        ]);
        $headwaiter->web()->create([
            'web_id' => $reschedule->id,
        ]);
        $headwaiter->web()->create([
            'web_id' => $basicDaily->id,
        ]);
        $headwaiter->web()->create([
            'web_id' => $basicDetail->id,
        ]);
        $headwaiter->web()->create([
            'web_id' => $rescheduleCreate->id,
        ]);
        $headwaiter->web()->create([
            'web_id' => $incident->id,
        ]);
        $headwaiter->web()->create([
            'web_id' => $incidentCreate->id,
        ]);
        $headwaiter->web()->create([
            'web_id' => $userConteact->id,
        ]);
        $headwaiter->web()->create([
            'web_id' => $order->id,
        ]);
        $headwaiter->web()->create([
            'web_id' => $notification->id,
        ]);
        $headwaiter->web()->create([
            'web_id' => $workorder->id,
        ]);
        $headwaiter->web()->create([
            'web_id' => $item->id,
        ]);
        $headwaiter->web()->create([
            'web_id' => $control->id,
        ]);
        $headwaiter->web()->create([
            'web_id' => $controlcreate->id,
        ]);
        $headwaiter->web()->create([
            'web_id' => $scheduledaily->id,
        ]);
        $headwaiter->web()->create([
            'web_id' => $scheduledailyedit->id,
        ]);
        $headwaiter->web()->create([
            'web_id' => $userHistory->id,
        ]);
        $headwaiter->web()->create([
            'web_id' => $incidentPreview->id,
        ]);
        $headwaiter->web()->create([
            'web_id' => $controlPreview->id,
        ]);
        $headwaiter->web()->create([
            'web_id' => $controlEdit->id,
        ]);
        $headwaiter->web()->create([
            'web_id' => $incidentEdit->id,
        ]);
        $headwaiter->web()->create([
            'web_id' => $absences->id,
        ]);
        $headwaiter->api()->create([
            'api_id' => $apiusers->id,
        ]);
        $headwaiter->api()->create([
            'api_id' => $apischedulecreate->id,
        ]);
        $headwaiter->api()->create([
            'api_id' => $apischeduleedit->id,
        ]);
        $headwaiter->api()->create([
            'api_id' => $apireschedulecreate->id,
        ]);
        $headwaiter->api()->create([
            'api_id' => $apireschedule->id,
        ]);
        $headwaiter->api()->create([
            'api_id' => $apibasic->id,
        ]);
        $headwaiter->api()->create([
            'api_id' => $apiincidents->id,
        ]);
        $headwaiter->api()->create([
            'api_id' => $apipostincident->id,
        ]);
        $headwaiter->api()->create([
            'api_id' => $apipatchincident->id,
        ]);
        $headwaiter->api()->create([
            'api_id' => $apideleteincident->id,
        ]);
        $headwaiter->api()->create([
            'api_id' => $apibasiccreate->id,
        ]);
        $headwaiter->api()->create([
            'api_id' => $apibasicdone->id,
        ]);
        $headwaiter->api()->create([
            'api_id' => $apiabsencreate->id,
        ]);
        $headwaiter->api()->create([
            'api_id' => $apiabsens->id,
        ]);
        $headwaiter->api()->create([
            'api_id' => $apiabsen->id,
        ]);
        $headwaiter->api()->create([
            'api_id' => $apicontract->id,
        ]);
        $headwaiter->api()->create([
            'api_id' => $apiaccessorder->id,
        ]);
        $headwaiter->api()->create([
            'api_id' => $apipostorder->id,
        ]);
        $headwaiter->api()->create([
            'api_id' => $apipatchorder->id,
        ]);
        $headwaiter->api()->create([
            'api_id' => $apiaccessnotification->id,
        ]);
        $headwaiter->api()->create([
            'api_id' => $apiaccessunnotification->id,
        ]);
        $headwaiter->api()->create([
            'api_id' => $apipostnotification->id,
        ]);
        $headwaiter->api()->create([
            'api_id' => $apipatchnotification->id,
        ]);
        $headwaiter->api()->create([
            'api_id' => $apideletenotification->id,
        ]);
        $headwaiter->api()->create([
            'api_id' => $apiaccessworkorder->id,
        ]);
        $headwaiter->api()->create([
            'api_id' => $apipostworkorder->id,
        ]);
        $headwaiter->api()->create([
            'api_id' => $apipatchworkorder->id,
        ]);
        $headwaiter->api()->create([
            'api_id' => $apideleteworkorder->id,
        ]);
        $headwaiter->api()->create([
            'api_id' => $apiaccessitem->id,
        ]);
        $headwaiter->api()->create([
            'api_id' => $apiaccesscontrol->id,
        ]);
        $headwaiter->api()->create([
            'api_id' => $apiaccesscontrolbasic->id,
        ]);
        $headwaiter->api()->create([
            'api_id' => $apipostcontrol->id,
        ]);
        $headwaiter->api()->create([
            'api_id' => $apipatchcontrol->id,
        ]);
        $headwaiter->api()->create([
            'api_id' => $apideletecontrol->id,
        ]);
        $headwaiter->api()->create([
            'api_id' => $apihistoryuser->id,
        ]);
        $headwaiter->api()->create([
            'api_id' => $apipatchnotificationread->id,
        ]);
        $headwaiter->api()->create([
            'api_id' => $apiaccesscontroldetail->id,
        ]);
        $headwaiter->api()->create([
            'api_id' => $apiincidentdetail->id,
        ]);
        $headwaiter->api()->create([
            'api_id' => $apipostcontrolapprove->id,
        ]);
        $headwaiter->api()->create([
            'api_id' => $apipostincidentapprove->id,
        ]);
        $headwaiter->web()->create([
            'web_id' => $dailyTask->id,
        ]);
        $headwaiter->api()->create([
            'api_id' => $apidailytaskpersonal->id,
        ]);
        $headwaiter->api()->create([
            'api_id' => $apibasicapprove->id,
        ]);
        $staffwaiter = DivisionPosition::create([
            'name' => 'Staff of Waiter',
            'slug' => 'staff-of-waiter',
            'position_id' => $staff->id,
            'division_id' => $waiter->id
        ]);
        $staffwaiter->web()->create([
            'web_id' => $effective->id,
        ]);
        $staffwaiter->web()->create([
            'web_id' => $dashboard->id
        ]);
        $staffwaiter->web()->create([
            'web_id' => $profile->id,
        ]);
        $staffwaiter->web()->create([
            'web_id' => $reschedule->id,
        ]);
        $staffwaiter->web()->create([
            'web_id' => $basicDaily->id,
        ]);
        $staffwaiter->web()->create([
            'web_id' => $basicDetail->id,
        ]);
        $staffwaiter->web()->create([
            'web_id' => $rescheduleCreate->id,
        ]);
        $staffwaiter->web()->create([
            'web_id' => $incident->id,
        ]);
        $staffwaiter->web()->create([
            'web_id' => $userConteact->id,
        ]);
        $staffwaiter->web()->create([
            'web_id' => $item->id,
        ]);
        $staffwaiter->web()->create([
            'web_id' => $control->id,
        ]);
        $staffwaiter->web()->create([
            'web_id' => $controlcreate->id,
        ]);
        $staffwaiter->web()->create([
            'web_id' => $userHistory->id,
        ]);
        $staffwaiter->web()->create([
            'web_id' => $incidentPreview->id,
        ]);
        $staffwaiter->web()->create([
            'web_id' => $controlPreview->id,
        ]);
        $staffwaiter->web()->create([
            'web_id' => $controlEdit->id,
        ]);
        $staffwaiter->web()->create([
            'web_id' => $incidentCreate->id,
        ]);
        $staffwaiter->web()->create([
            'web_id' => $incidentEdit->id,
        ]);
        $staffwaiter->web()->create([
            'web_id' => $absences->id,
        ]);
        $staffwaiter->api()->create([
            'api_id' => $apireschedulecreate->id,
        ]);
        $staffwaiter->api()->create([
            'api_id' => $apireschedule->id,
        ]);
        $staffwaiter->api()->create([
            'api_id' => $apiincidents->id,
        ]);
        $staffwaiter->api()->create([
            'api_id' => $apipostincident->id,
        ]);
        $staffwaiter->api()->create([
            'api_id' => $apipatchincident->id,
        ]);
        $staffwaiter->api()->create([
            'api_id' => $apideleteincident->id,
        ]);
        $staffwaiter->api()->create([
            'api_id' => $apibasiccreate->id,
        ]);
        $staffwaiter->api()->create([
            'api_id' => $apibasicdone->id,
        ]);
        $staffwaiter->api()->create([
            'api_id' => $apiabsencreate->id,
        ]);
        $staffwaiter->api()->create([
            'api_id' => $apiabsens->id,
        ]);
        $staffwaiter->api()->create([
            'api_id' => $apiabsen->id,
        ]);
        $staffwaiter->api()->create([
            'api_id' => $apicontract->id,
        ]);
        $staffwaiter->api()->create([
            'api_id' => $apiaccessnotification->id,
        ]);
        $staffwaiter->api()->create([
            'api_id' => $apiaccessunnotification->id,
        ]);
        $staffwaiter->api()->create([
            'api_id' => $apiaccessitem->id,
        ]);
        $staffwaiter->api()->create([
            'api_id' => $apiaccesscontrol->id,
        ]);
        $staffwaiter->api()->create([
            'api_id' => $apiaccesscontrolbasic->id,
        ]);
        $staffwaiter->api()->create([
            'api_id' => $apipostcontrol->id,
        ]);
        $staffwaiter->api()->create([
            'api_id' => $apipatchcontrol->id,
        ]);
        $staffwaiter->api()->create([
            'api_id' => $apideletecontrol->id,
        ]);
        $staffwaiter->api()->create([
            'api_id' => $apihistoryuser->id,
        ]);
        $staffwaiter->api()->create([
            'api_id' => $apipatchnotificationread->id,
        ]);
        $staffwaiter->api()->create([
            'api_id' => $apiaccesscontroldetail->id,
        ]);
        $staffwaiter->api()->create([
            'api_id' => $apiincidentdetail->id,
        ]);

        // Kitchen
        $headkitchen->api()->create([
            'api_id' => $apipatchabsen->id,
        ]);
        $headkitchen->api()->create([
            'api_id' => $apideleteabsen->id,
        ]);
        $headkitchen->api()->create([
            'api_id' => $apipatchreschedule->id,
        ]);
        $headkitchen->api()->create([
            'api_id' => $apideletereschedule->id,
        ]);
        $headkitchen->api()->create([
            'api_id' => $apipatchabsenapprove->id,
        ]);
        $headkitchen->api()->create([
            'api_id' => $apiapprovereschedule->id,
        ]);
        $headkitchen->api()->create([
            'api_id' => $apiaccesseffective->id,
        ]);
        $staffkitchen->api()->create([
            'api_id' => $apipatchabsen->id,
        ]);
        $staffkitchen->api()->create([
            'api_id' => $apideleteabsen->id,
        ]);
        $staffkitchen->api()->create([
            'api_id' => $apipatchreschedule->id,
        ]);
        $staffkitchen->api()->create([
            'api_id' => $apideletereschedule->id,
        ]);
        $staffkitchen->api()->create([
            'api_id' => $apiaccesseffective->id,
        ]);
        $staffkitchen->api()->create([
            'api_id' => $apidailytaskpersonal->id,
        ]);

        // Reservation / Cashier
        $headreservation->api()->create([
            'api_id' => $apipatchabsen->id,
        ]);
        $headreservation->api()->create([
            'api_id' => $apideleteabsen->id,
        ]);
        $headreservation->api()->create([
            'api_id' => $apipatchreschedule->id,
        ]);
        $headreservation->api()->create([
            'api_id' => $apideletereschedule->id,
        ]);
        $headreservation->api()->create([
            'api_id' => $apipatchabsenapprove->id,
        ]);
        $headreservation->api()->create([
            'api_id' => $apiapprovereschedule->id,
        ]);
        $headreservation->api()->create([
            'api_id' => $apiaccesseffective->id,
        ]);
        $staffreservation->api()->create([
            'api_id' => $apipatchabsen->id,
        ]);
        $staffreservation->api()->create([
            'api_id' => $apideleteabsen->id,
        ]);
        $staffreservation->api()->create([
            'api_id' => $apipatchreschedule->id,
        ]);
        $staffreservation->api()->create([
            'api_id' => $apideletereschedule->id,
        ]);
        $staffreservation->api()->create([
            'api_id' => $apiaccesseffective->id,
        ]);
        $staffreservation->api()->create([
            'api_id' => $apidailytaskpersonal->id,
        ]);
        $staffcashier->api()->create([
            'api_id' => $apipatchabsen->id,
        ]);
        $staffcashier->api()->create([
            'api_id' => $apideleteabsen->id,
        ]);
        $staffcashier->api()->create([
            'api_id' => $apipatchreschedule->id,
        ]);
        $staffcashier->api()->create([
            'api_id' => $apideletereschedule->id,
        ]);
        $staffcashier->api()->create([
            'api_id' => $apiaccesseffective->id,
        ]);
        $staffcashier->api()->create([
            'api_id' => $apidailytaskpersonal->id,
        ]);

        // Guest Experience & Education
        $headged->api()->create([
            'api_id' => $apipatchabsen->id,
        ]);
        $headged->api()->create([
            'api_id' => $apideleteabsen->id,
        ]);
        $headged->api()->create([
            'api_id' => $apipatchreschedule->id,
        ]);
        $headged->api()->create([
            'api_id' => $apideletereschedule->id,
        ]);
        $headged->api()->create([
            'api_id' => $apipatchabsenapprove->id,
        ]);
        $headged->api()->create([
            'api_id' => $apiapprovereschedule->id,
        ]);
        $headged->api()->create([
            'api_id' => $apiaccesseffective->id,
        ]);
        $staffged->api()->create([
            'api_id' => $apipatchabsen->id,
        ]);
        $staffged->api()->create([
            'api_id' => $apideleteabsen->id,
        ]);
        $staffged->api()->create([
            'api_id' => $apipatchreschedule->id,
        ]);
        $staffged->api()->create([
            'api_id' => $apideletereschedule->id,
        ]);
        $staffged->api()->create([
            'api_id' => $apiaccesseffective->id,
        ]);
        $staffged->api()->create([
            'api_id' => $apidailytaskpersonal->id,
        ]);

        // Multimedia
        $headmultimedia->api()->create([
            'api_id' => $apipatchabsen->id,
        ]);
        $headmultimedia->api()->create([
            'api_id' => $apideleteabsen->id,
        ]);
        $headmultimedia->api()->create([
            'api_id' => $apipatchreschedule->id,
        ]);
        $headmultimedia->api()->create([
            'api_id' => $apideletereschedule->id,
        ]);
        $headmultimedia->api()->create([
            'api_id' => $apipatchabsenapprove->id,
        ]);
        $headmultimedia->api()->create([
            'api_id' => $apiapprovereschedule->id,
        ]);
        $headmultimedia->api()->create([
            'api_id' => $apiaccesseffective->id,
        ]);
        $headretail->api()->create([
            'api_id' => $apipatchabsen->id,
        ]);
        $headretail->api()->create([
            'api_id' => $apideleteabsen->id,
        ]);
        $headretail->api()->create([
            'api_id' => $apipatchreschedule->id,
        ]);
        $headretail->api()->create([
            'api_id' => $apideletereschedule->id,
        ]);
        $headretail->api()->create([
            'api_id' => $apiaccesseffective->id,
        ]);
        $headretail->api()->create([
            'api_id' => $apidailytaskpersonal->id,
        ]);
        $staffmultimedia->api()->create([
            'api_id' => $apipatchabsen->id,
        ]);
        $staffmultimedia->api()->create([
            'api_id' => $apideleteabsen->id,
        ]);
        $staffmultimedia->api()->create([
            'api_id' => $apipatchreschedule->id,
        ]);
        $staffmultimedia->api()->create([
            'api_id' => $apideletereschedule->id,
        ]);
        $staffmultimedia->api()->create([
            'api_id' => $apiaccesseffective->id,
        ]);
        $staffmultimedia->api()->create([
            'api_id' => $apidailytaskpersonal->id,
        ]);
        $photographer->api()->create([
            'api_id' => $apipatchabsen->id,
        ]);
        $photographer->api()->create([
            'api_id' => $apideleteabsen->id,
        ]);
        $photographer->api()->create([
            'api_id' => $apipatchreschedule->id,
        ]);
        $photographer->api()->create([
            'api_id' => $apideletereschedule->id,
        ]);
        $photographer->api()->create([
            'api_id' => $apiaccesseffective->id,
        ]);
        $photographer->api()->create([
            'api_id' => $apidailytaskpersonal->id,
        ]);

        // Marketing
        $headmarketing->api()->create([
            'api_id' => $apipatchabsen->id,
        ]);
        $headmarketing->api()->create([
            'api_id' => $apideleteabsen->id,
        ]);
        $headmarketing->api()->create([
            'api_id' => $apipatchreschedule->id,
        ]);
        $headmarketing->api()->create([
            'api_id' => $apideletereschedule->id,
        ]);
        $headmarketing->api()->create([
            'api_id' => $apipatchabsenapprove->id,
        ]);
        $headmarketing->api()->create([
            'api_id' => $apiapprovereschedule->id,
        ]);
        $headmarketing->api()->create([
            'api_id' => $apiaccesseffective->id,
        ]);
        $staffmarketing->api()->create([
            'api_id' => $apipatchabsen->id,
        ]);
        $staffmarketing->api()->create([
            'api_id' => $apideleteabsen->id,
        ]);
        $staffmarketing->api()->create([
            'api_id' => $apipatchreschedule->id,
        ]);
        $staffmarketing->api()->create([
            'api_id' => $apideletereschedule->id,
        ]);
        $staffmarketing->api()->create([
            'api_id' => $apiaccesseffective->id,
        ]);
        $staffmarketing->api()->create([
            'api_id' => $apidailytaskpersonal->id,
        ]);

        // AWF
        $headawf->api()->create([
            'api_id' => $apipatchabsen->id,
        ]);
        $headawf->api()->create([
            'api_id' => $apideleteabsen->id,
        ]);
        $headawf->api()->create([
            'api_id' => $apipatchreschedule->id,
        ]);
        $headawf->api()->create([
            'api_id' => $apideletereschedule->id,
        ]);
        $headawf->api()->create([
            'api_id' => $apipatchabsenapprove->id,
        ]);
        $headawf->api()->create([
            'api_id' => $apiapprovereschedule->id,
        ]);
        $headawf->api()->create([
            'api_id' => $apiaccesseffective->id,
        ]);
        $veterinary->api()->create([
            'api_id' => $apipatchabsen->id,
        ]);
        $veterinary->api()->create([
            'api_id' => $apideleteabsen->id,
        ]);
        $veterinary->api()->create([
            'api_id' => $apipatchreschedule->id,
        ]);
        $veterinary->api()->create([
            'api_id' => $apideletereschedule->id,
        ]);
        $veterinary->api()->create([
            'api_id' => $apiaccesseffective->id,
        ]);
        $veterinary->api()->create([
            'api_id' => $apidailytaskpersonal->id,
        ]);
        $habitat->api()->create([
            'api_id' => $apipatchabsen->id,
        ]);
        $habitat->api()->create([
            'api_id' => $apideleteabsen->id,
        ]);
        $habitat->api()->create([
            'api_id' => $apipatchreschedule->id,
        ]);
        $habitat->api()->create([
            'api_id' => $apideletereschedule->id,
        ]);
        $habitat->api()->create([
            'api_id' => $apiaccesseffective->id,
        ]);
        $habitat->api()->create([
            'api_id' => $apidailytaskpersonal->id,
        ]);
        $fishroom->api()->create([
            'api_id' => $apipatchabsen->id,
        ]);
        $fishroom->api()->create([
            'api_id' => $apideleteabsen->id,
        ]);
        $fishroom->api()->create([
            'api_id' => $apipatchreschedule->id,
        ]);
        $fishroom->api()->create([
            'api_id' => $apideletereschedule->id,
        ]);
        $fishroom->api()->create([
            'api_id' => $apiaccesseffective->id,
        ]);
        $fishroom->api()->create([
            'api_id' => $apidailytaskpersonal->id,
        ]);
        $staffawf->api()->create([
            'api_id' => $apipatchabsen->id,
        ]);
        $staffawf->api()->create([
            'api_id' => $apideleteabsen->id,
        ]);
        $staffawf->api()->create([
            'api_id' => $apipatchreschedule->id,
        ]);
        $staffawf->api()->create([
            'api_id' => $apideletereschedule->id,
        ]);
        $staffawf->api()->create([
            'api_id' => $apiaccesseffective->id,
        ]);
        $staffawf->api()->create([
            'api_id' => $apidailytaskpersonal->id,
        ]);
        $assistanawf->api()->create([
            'api_id' => $apipatchabsen->id,
        ]);
        $assistanawf->api()->create([
            'api_id' => $apideleteabsen->id,
        ]);
        $assistanawf->api()->create([
            'api_id' => $apipatchreschedule->id,
        ]);
        $assistanawf->api()->create([
            'api_id' => $apideletereschedule->id,
        ]);
        $assistanawf->api()->create([
            'api_id' => $apiaccesseffective->id,
        ]);
        $assistanawf->api()->create([
            'api_id' => $apidailytaskpersonal->id,
        ]);
        $apprentice->api()->create([
            'api_id' => $apipatchabsen->id,
        ]);
        $apprentice->api()->create([
            'api_id' => $apideleteabsen->id,
        ]);
        $apprentice->api()->create([
            'api_id' => $apipatchreschedule->id,
        ]);
        $apprentice->api()->create([
            'api_id' => $apideletereschedule->id,
        ]);
        $apprentice->api()->create([
            'api_id' => $apiaccesseffective->id,
        ]);
        $apprentice->api()->create([
            'api_id' => $apidailytaskpersonal->id,
        ]);
        $peralihan->api()->create([
            'api_id' => $apipatchabsen->id,
        ]);
        $peralihan->api()->create([
            'api_id' => $apideleteabsen->id,
        ]);
        $peralihan->api()->create([
            'api_id' => $apipatchreschedule->id,
        ]);
        $peralihan->api()->create([
            'api_id' => $apideletereschedule->id,
        ]);
        $peralihan->api()->create([
            'api_id' => $apiaccesseffective->id,
        ]);
        $peralihan->api()->create([
            'api_id' => $apidailytaskpersonal->id,
        ]);
        $sustainable->api()->create([
            'api_id' => $apipatchabsen->id,
        ]);
        $sustainable->api()->create([
            'api_id' => $apideleteabsen->id,
        ]);
        $sustainable->api()->create([
            'api_id' => $apipatchreschedule->id,
        ]);
        $sustainable->api()->create([
            'api_id' => $apideletereschedule->id,
        ]);
        $sustainable->api()->create([
            'api_id' => $apiaccesseffective->id,
        ]);
        $sustainable->api()->create([
            'api_id' => $apidailytaskpersonal->id,
        ]);

        // Security
        $headsecurity->api()->create([
            'api_id' => $apipatchabsen->id,
        ]);
        $headsecurity->api()->create([
            'api_id' => $apideleteabsen->id,
        ]);
        $headsecurity->api()->create([
            'api_id' => $apipatchreschedule->id,
        ]);
        $headsecurity->api()->create([
            'api_id' => $apideletereschedule->id,
        ]);
        $headsecurity->api()->create([
            'api_id' => $apipatchabsenapprove->id,
        ]);
        $headsecurity->api()->create([
            'api_id' => $apiapprovereschedule->id,
        ]);
        $headsecurity->api()->create([
            'api_id' => $apiaccesseffective->id,
        ]);
        $staffsecurity->api()->create([
            'api_id' => $apipatchabsen->id,
        ]);
        $staffsecurity->api()->create([
            'api_id' => $apideleteabsen->id,
        ]);
        $staffsecurity->api()->create([
            'api_id' => $apipatchreschedule->id,
        ]);
        $staffsecurity->api()->create([
            'api_id' => $apideletereschedule->id,
        ]);
        $staffsecurity->api()->create([
            'api_id' => $apiaccesseffective->id,
        ]);
        $staffsecurity->api()->create([
            'api_id' => $apidailytaskpersonal->id,
        ]);

        // Facility Care
        $headfacility->api()->create([
            'api_id' => $apipatchabsen->id,
        ]);
        $headfacility->api()->create([
            'api_id' => $apideleteabsen->id,
        ]);
        $headfacility->api()->create([
            'api_id' => $apipatchreschedule->id,
        ]);
        $headfacility->api()->create([
            'api_id' => $apideletereschedule->id,
        ]);
        $headfacility->api()->create([
            'api_id' => $apipatchabsenapprove->id,
        ]);
        $headfacility->api()->create([
            'api_id' => $apiapprovereschedule->id,
        ]);
        $headfacility->api()->create([
            'api_id' => $apiaccesseffective->id,
        ]);
        $stafffacility->api()->create([
            'api_id' => $apipatchabsen->id,
        ]);
        $stafffacility->api()->create([
            'api_id' => $apideleteabsen->id,
        ]);
        $stafffacility->api()->create([
            'api_id' => $apipatchreschedule->id,
        ]);
        $stafffacility->api()->create([
            'api_id' => $apideletereschedule->id,
        ]);
        $stafffacility->api()->create([
            'api_id' => $apiaccesseffective->id,
        ]);
        $stafffacility->api()->create([
            'api_id' => $apidailytaskpersonal->id,
        ]);
        $cleaningservice->api()->create([
            'api_id' => $apipatchabsen->id,
        ]);
        $cleaningservice->api()->create([
            'api_id' => $apideleteabsen->id,
        ]);
        $cleaningservice->api()->create([
            'api_id' => $apipatchreschedule->id,
        ]);
        $cleaningservice->api()->create([
            'api_id' => $apideletereschedule->id,
        ]);
        $cleaningservice->api()->create([
            'api_id' => $apiaccesseffective->id,
        ]);
        $cleaningservice->api()->create([
            'api_id' => $apidailytaskpersonal->id,
        ]);
        $engineering->api()->create([
            'api_id' => $apipatchabsen->id,
        ]);
        $engineering->api()->create([
            'api_id' => $apideleteabsen->id,
        ]);
        $engineering->api()->create([
            'api_id' => $apipatchreschedule->id,
        ]);
        $engineering->api()->create([
            'api_id' => $apideletereschedule->id,
        ]);
        $engineering->api()->create([
            'api_id' => $apiaccesseffective->id,
        ]);
        $engineering->api()->create([
            'api_id' => $apidailytaskpersonal->id,
        ]);

        // Office
        $headoffice->api()->create([
            'api_id' => $apipatchabsen->id,
        ]);
        $headoffice->api()->create([
            'api_id' => $apideleteabsen->id,
        ]);
        $headoffice->api()->create([
            'api_id' => $apipatchreschedule->id,
        ]);
        $headoffice->api()->create([
            'api_id' => $apideletereschedule->id,
        ]);
        $headoffice->api()->create([
            'api_id' => $apipatchabsenapprove->id,
        ]);
        $headoffice->api()->create([
            'api_id' => $apiapprovereschedule->id,
        ]);
        $headoffice->api()->create([
            'api_id' => $apiaccesseffective->id,
        ]);
        $hrd->api()->create([
            'api_id' => $apipatchabsen->id,
        ]);
        $hrd->api()->create([
            'api_id' => $apideleteabsen->id,
        ]);
        $hrd->api()->create([
            'api_id' => $apipatchreschedule->id,
        ]);
        $hrd->api()->create([
            'api_id' => $apideletereschedule->id,
        ]);
        $hrd->api()->create([
            'api_id' => $apiaccesseffective->id,
        ]);
        $hrd->api()->create([
            'api_id' => $apimonthschedule->id,
        ]);
        $hrd->api()->create([
            'api_id' => $apidailytaskpersonal->id,
        ]);
        $inventory->api()->create([
            'api_id' => $apipatchabsen->id,
        ]);
        $inventory->api()->create([
            'api_id' => $apideleteabsen->id,
        ]);
        $inventory->api()->create([
            'api_id' => $apipatchreschedule->id,
        ]);
        $inventory->api()->create([
            'api_id' => $apideletereschedule->id,
        ]);
        $inventory->api()->create([
            'api_id' => $apiaccesseffective->id,
        ]);
        $inventory->api()->create([
            'api_id' => $apidailytaskpersonal->id,
        ]);
        $accounting->api()->create([
            'api_id' => $apipatchabsen->id,
        ]);
        $accounting->api()->create([
            'api_id' => $apideleteabsen->id,
        ]);
        $accounting->api()->create([
            'api_id' => $apipatchreschedule->id,
        ]);
        $accounting->api()->create([
            'api_id' => $apideletereschedule->id,
        ]);
        $accounting->api()->create([
            'api_id' => $apiaccesseffective->id,
        ]);
        $accounting->api()->create([
            'api_id' => $apidailytaskpersonal->id,
        ]);
        $receivable->api()->create([
            'api_id' => $apipatchabsen->id,
        ]);
        $receivable->api()->create([
            'api_id' => $apideleteabsen->id,
        ]);
        $receivable->api()->create([
            'api_id' => $apipatchreschedule->id,
        ]);
        $receivable->api()->create([
            'api_id' => $apideletereschedule->id,
        ]);
        $receivable->api()->create([
            'api_id' => $apiaccesseffective->id,
        ]);
        $receivable->api()->create([
            'api_id' => $apidailytaskpersonal->id,
        ]);
        $staffoffice->api()->create([
            'api_id' => $apipatchabsen->id,
        ]);
        $staffoffice->api()->create([
            'api_id' => $apideleteabsen->id,
        ]);
        $staffoffice->api()->create([
            'api_id' => $apipatchreschedule->id,
        ]);
        $staffoffice->api()->create([
            'api_id' => $apideletereschedule->id,
        ]);
        $staffoffice->api()->create([
            'api_id' => $apiaccesseffective->id,
        ]);
        $staffoffice->api()->create([
            'api_id' => $apidailytaskpersonal->id,
        ]);

        // Waiter
        $headwaiter->api()->create([
            'api_id' => $apipatchabsen->id,
        ]);
        $headwaiter->api()->create([
            'api_id' => $apideleteabsen->id,
        ]);
        $headwaiter->api()->create([
            'api_id' => $apipatchreschedule->id,
        ]);
        $headwaiter->api()->create([
            'api_id' => $apideletereschedule->id,
        ]);
        $headwaiter->api()->create([
            'api_id' => $apipatchabsenapprove->id,
        ]);
        $headwaiter->api()->create([
            'api_id' => $apiapprovereschedule->id,
        ]);
        $headwaiter->api()->create([
            'api_id' => $apiaccesseffective->id,
        ]);
        $staffwaiter->api()->create([
            'api_id' => $apipatchabsen->id,
        ]);
        $staffwaiter->api()->create([
            'api_id' => $apideleteabsen->id,
        ]);
        $staffwaiter->api()->create([
            'api_id' => $apipatchreschedule->id,
        ]);
        $staffwaiter->api()->create([
            'api_id' => $apideletereschedule->id,
        ]);
        $staffwaiter->api()->create([
            'api_id' => $apiaccesseffective->id,
        ]);
        $staffwaiter->api()->create([
            'api_id' => $apidailytaskpersonal->id,
        ]);

        //FIX: seeding baru Report, Division Report, Area dan Question (tanpa Section)
        //REPORT
        $closinggear = Report::create([
            'name' => 'Closing Gear Check',
            'slug' => 'closing-gear-check'
        ]);
        $openinggear = Report::create([
            'name' => 'Opening Gear Check',
            'slug' => 'opening-gear-check'
        ]);
        $incidentreport = Report::create([
            'name' => 'Incident',
            'slug' => 'incident'
        ]);
        $controlreport = Report::create([
            'name' => 'Control',
            'slug' => 'control'
        ]);
        $patrolreport = Report::create([
            'name' => 'Patrol',
            'slug' => 'patrol'
        ]);

        //DIVISION REPORT
        //Patrol -> Security | Opening & Closing Gear Check -> Multimedia
        //Incident -> semua divisi level 3 | Control -> semua divisi level 3 kecuali Security (mengikuti akses halaman yang sudah ada)
        $divisionclosinggear = $mm->report()->create([
            'report_id' => $closinggear->id
        ]);
        $divisionopeninggear = $mm->report()->create([
            'report_id' => $openinggear->id
        ]);
        $divisionpatrol = $security->report()->create([
            'report_id' => $patrolreport->id
        ]);
        $divisionincidentkitchen = $kitchen->report()->create([
            'report_id' => $incidentreport->id
        ]);
        $divisionincidentreservation = $reservation->report()->create([
            'report_id' => $incidentreport->id
        ]);
        $divisionincidentged = $ged->report()->create([
            'report_id' => $incidentreport->id
        ]);
        $divisionincidentmm = $mm->report()->create([
            'report_id' => $incidentreport->id
        ]);
        $divisionincidentmarketing = $marketing->report()->create([
            'report_id' => $incidentreport->id
        ]);
        $divisionincidentawf = $awf->report()->create([
            'report_id' => $incidentreport->id
        ]);
        $divisionincidentsecurity = $security->report()->create([
            'report_id' => $incidentreport->id
        ]);
        $divisionincidentfacility = $facility->report()->create([
            'report_id' => $incidentreport->id
        ]);
        $divisionincidentoffice = $office->report()->create([
            'report_id' => $incidentreport->id
        ]);
        $divisioncontrolkitchen = $kitchen->report()->create([
            'report_id' => $controlreport->id
        ]);
        $divisioncontrolreservation = $reservation->report()->create([
            'report_id' => $controlreport->id
        ]);
        $divisioncontrolged = $ged->report()->create([
            'report_id' => $controlreport->id
        ]);
        $divisioncontrolmm = $mm->report()->create([
            'report_id' => $controlreport->id
        ]);
        $divisioncontrolmarketing = $marketing->report()->create([
            'report_id' => $controlreport->id
        ]);
        $divisioncontrolawf = $awf->report()->create([
            'report_id' => $controlreport->id
        ]);
        $divisioncontrolfacility = $facility->report()->create([
            'report_id' => $controlreport->id
        ]);
        $divisioncontroloffice = $office->report()->create([
            'report_id' => $controlreport->id
        ]);

        //AREA
        //Area patroli Security dari kolom sheet (kolom terakhir 'FINAL...' terpotong di gambar, belum ikut)
        $parkirandepan = Area::create([
            'name' => 'Parkiran Depan',
            'slug' => 'parkiran-depan',
            'description' => 'Area patroli Parkiran Depan untuk divisi Security.'
        ]);
        $tanggalobby = Area::create([
            'name' => 'Tangga Lobby',
            'slug' => 'tangga-lobby',
            'description' => 'Area patroli Tangga Lobby untuk divisi Security.'
        ]);
        $lobby = Area::create([
            'name' => 'Lobby',
            'slug' => 'lobby',
            'description' => 'Area patroli Lobby untuk divisi Security.'
        ]);
        $parkiran1 = Area::create([
            'name' => 'Parkiran 1',
            'slug' => 'parkiran-1',
            'description' => 'Area patroli Parkiran 1 untuk divisi Security.'
        ]);
        $aksespintubelakang = Area::create([
            'name' => 'Akses Pintu Belakang',
            'slug' => 'akses-pintu-belakang',
            'description' => 'Area patroli Akses Pintu Belakang untuk divisi Security.'
        ]);
        $parkiran2 = Area::create([
            'name' => 'Parkiran 2',
            'slug' => 'parkiran-2',
            'description' => 'Area patroli Parkiran 2 untuk divisi Security.'
        ]);
        $halamanbelakang = Area::create([
            'name' => 'Halaman Belakang',
            'slug' => 'halaman-belakang',
            'description' => 'Area patroli Halaman Belakang untuk divisi Security.'
        ]);
        $gedung3 = Area::create([
            'name' => 'Gedung 3',
            'slug' => 'gedung-3',
            'description' => 'Area patroli Gedung 3 untuk divisi Security.'
        ]);
        $pumproom = Area::create([
            'name' => 'Pumproom',
            'slug' => 'pumproom',
            'description' => 'Area patroli Pumproom untuk divisi Security.'
        ]);
        $gedung2 = Area::create([
            'name' => 'Gedung 2',
            'slug' => 'gedung-2',
            'description' => 'Area patroli Gedung 2 untuk divisi Security.'
        ]);
        $kolam = Area::create([
            'name' => 'Kolam',
            'slug' => 'kolam',
            'description' => 'Area patroli Kolam untuk divisi Security.'
        ]);
        $proshop = Area::create([
            'name' => 'Proshop',
            'slug' => 'proshop',
            'description' => 'Area patroli Proshop untuk divisi Security.'
        ]);

        //PARKIRAN DEPAN
        $divisionpatrol->question()->create([
            'area_id' => $parkirandepan->id,
            'question' => 'Apakah Area Tanpa Benda Asing?',
            'type' => 'Checklist',
            'case' => 'Normal',
            'required_answer' => true
        ]);
        $divisionpatrol->question()->create([
            'area_id' => $parkirandepan->id,
            'question' => 'Apakah Area Tanpa Orang Asing?',
            'type' => 'Checklist',
            'case' => 'Normal',
            'required_answer' => true
        ]);
        $divisionpatrol->question()->create([
            'area_id' => $parkirandepan->id,
            'question' => 'Apakah Akses Aman Untuk Di Lewati?',
            'type' => 'Checklist',
            'case' => 'Normal',
            'required_answer' => true
        ]);
        $divisionpatrol->question()->create([
            'area_id' => $parkirandepan->id,
            'question' => 'Apakah Fasilitas Seluruh Nya Berfungsi Dengan Baik?',
            'type' => 'Checklist',
            'case' => 'Normal',
            'required_answer' => true
        ]);
        $divisionpatrol->question()->create([
            'area_id' => $parkirandepan->id,
            'question' => 'Apakah Pagar Terbuka (Jam Operasional) & Terkunci (Jam Non-Operasional)?',
            'type' => 'Checklist',
            'case' => 'Normal',
            'required_answer' => true
        ]);
        $divisionpatrol->question()->create([
            'area_id' => $parkirandepan->id,
            'question' => 'Jelaskan masalah yang terjadi di area ini!',
            'type' => 'Text',
            'case' => 'Case',
            'required_answer' => false
        ]);
        $divisionpatrol->question()->create([
            'area_id' => $parkirandepan->id,
            'question' => 'Upload Foto Area Saat Ini !',
            'type' => 'Upload',
            'case' => 'Normal',
            'required_answer' => true
        ]);
        //TANGGA LOBBY
        $divisionpatrol->question()->create([
            'area_id' => $tanggalobby->id,
            'question' => 'Apakah Area Tanpa Benda Asing?',
            'type' => 'Checklist',
            'case' => 'Normal',
            'required_answer' => true
        ]);
        $divisionpatrol->question()->create([
            'area_id' => $tanggalobby->id,
            'question' => 'Apakah Akses Aman Untuk Di Lewati?',
            'type' => 'Checklist',
            'case' => 'Normal',
            'required_answer' => true
        ]);
        $divisionpatrol->question()->create([
            'area_id' => $tanggalobby->id,
            'question' => 'Apakah Fasilitas Seluruh Nya Berfungsi Dengan Baik?',
            'type' => 'Checklist',
            'case' => 'Normal',
            'required_answer' => true
        ]);
        $divisionpatrol->question()->create([
            'area_id' => $tanggalobby->id,
            'question' => 'Upload Foto Area Saat Ini !',
            'type' => 'Upload',
            'case' => 'Normal',
            'required_answer' => true
        ]);
        //LOBBY
        $divisionpatrol->question()->create([
            'area_id' => $lobby->id,
            'question' => 'Apakah Area Tanpa Benda Asing?',
            'type' => 'Checklist',
            'case' => 'Normal',
            'required_answer' => true
        ]);
        $divisionpatrol->question()->create([
            'area_id' => $lobby->id,
            'question' => 'Apakah Area Tanpa Orang Asing?',
            'type' => 'Checklist',
            'case' => 'Normal',
            'required_answer' => true
        ]);
        $divisionpatrol->question()->create([
            'area_id' => $lobby->id,
            'question' => 'Apakah Fasilitas Seluruh Nya Berfungsi Dengan Baik?',
            'type' => 'Checklist',
            'case' => 'Normal',
            'required_answer' => true
        ]);
        $divisionpatrol->question()->create([
            'area_id' => $lobby->id,
            'question' => 'Apakah Penerangan Normal?',
            'type' => 'Checklist',
            'case' => 'Normal',
            'required_answer' => true
        ]);
        $divisionpatrol->question()->create([
            'area_id' => $lobby->id,
            'question' => 'Upload Foto Area Saat Ini !',
            'type' => 'Upload',
            'case' => 'Normal',
            'required_answer' => true
        ]);
        //PARKIRAN 1
        $divisionpatrol->question()->create([
            'area_id' => $parkiran1->id,
            'question' => 'Apakah Area Tanpa Benda Asing?',
            'type' => 'Checklist',
            'case' => 'Normal',
            'required_answer' => true
        ]);
        $divisionpatrol->question()->create([
            'area_id' => $parkiran1->id,
            'question' => 'Apakah Area Tanpa Orang Asing?',
            'type' => 'Checklist',
            'case' => 'Normal',
            'required_answer' => true
        ]);
        $divisionpatrol->question()->create([
            'area_id' => $parkiran1->id,
            'question' => 'Apakah Akses Aman Untuk Di Lewati?',
            'type' => 'Checklist',
            'case' => 'Normal',
            'required_answer' => true
        ]);
        $divisionpatrol->question()->create([
            'area_id' => $parkiran1->id,
            'question' => 'Apakah Fasilitas Seluruh Nya Berfungsi Dengan Baik?',
            'type' => 'Checklist',
            'case' => 'Normal',
            'required_answer' => true
        ]);
        $divisionpatrol->question()->create([
            'area_id' => $parkiran1->id,
            'question' => 'Apakah Penerangan Normal?',
            'type' => 'Checklist',
            'case' => 'Normal',
            'required_answer' => true
        ]);
        $divisionpatrol->question()->create([
            'area_id' => $parkiran1->id,
            'question' => 'Apakah Penataan Parkir Rapi?',
            'type' => 'Checklist',
            'case' => 'Normal',
            'required_answer' => true
        ]);
        $divisionpatrol->question()->create([
            'area_id' => $parkiran1->id,
            'question' => 'Upload Foto Area Saat Ini !',
            'type' => 'Upload',
            'case' => 'Normal',
            'required_answer' => true
        ]);
        //AKSES PINTU BELAKANG
        $divisionpatrol->question()->create([
            'area_id' => $aksespintubelakang->id,
            'question' => 'Apakah Area Tanpa Benda Asing?',
            'type' => 'Checklist',
            'case' => 'Normal',
            'required_answer' => true
        ]);
        $divisionpatrol->question()->create([
            'area_id' => $aksespintubelakang->id,
            'question' => 'Apakah Akses Aman Untuk Di Lewati?',
            'type' => 'Checklist',
            'case' => 'Normal',
            'required_answer' => true
        ]);
        $divisionpatrol->question()->create([
            'area_id' => $aksespintubelakang->id,
            'question' => 'Apakah Pintu Terbuka (Jam Operasional) & Terkunci (Jam Non-Operasional)?',
            'type' => 'Checklist',
            'case' => 'Normal',
            'required_answer' => true
        ]);
        $divisionpatrol->question()->create([
            'area_id' => $aksespintubelakang->id,
            'question' => 'Upload Foto Area Saat Ini !',
            'type' => 'Upload',
            'case' => 'Normal',
            'required_answer' => true
        ]);
        //PARKIRAN 2
        $divisionpatrol->question()->create([
            'area_id' => $parkiran2->id,
            'question' => 'Apakah Area Tanpa Benda Asing?',
            'type' => 'Checklist',
            'case' => 'Normal',
            'required_answer' => true
        ]);
        $divisionpatrol->question()->create([
            'area_id' => $parkiran2->id,
            'question' => 'Apakah Area Tanpa Orang Asing?',
            'type' => 'Checklist',
            'case' => 'Normal',
            'required_answer' => true
        ]);
        $divisionpatrol->question()->create([
            'area_id' => $parkiran2->id,
            'question' => 'Apakah Akses Aman Untuk Di Lewati?',
            'type' => 'Checklist',
            'case' => 'Normal',
            'required_answer' => true
        ]);
        $divisionpatrol->question()->create([
            'area_id' => $parkiran2->id,
            'question' => 'Apakah Fasilitas Seluruh Nya Berfungsi Dengan Baik?',
            'type' => 'Checklist',
            'case' => 'Normal',
            'required_answer' => true
        ]);
        $divisionpatrol->question()->create([
            'area_id' => $parkiran2->id,
            'question' => 'Apakah Penerangan Normal?',
            'type' => 'Checklist',
            'case' => 'Normal',
            'required_answer' => true
        ]);
        $divisionpatrol->question()->create([
            'area_id' => $parkiran2->id,
            'question' => 'Apakah Penataan Parkir Rapi?',
            'type' => 'Checklist',
            'case' => 'Normal',
            'required_answer' => true
        ]);
        $divisionpatrol->question()->create([
            'area_id' => $parkiran2->id,
            'question' => 'Upload Foto Area Saat Ini !',
            'type' => 'Upload',
            'case' => 'Normal',
            'required_answer' => true
        ]);
        //HALAMAN BELAKANG
        $divisionpatrol->question()->create([
            'area_id' => $halamanbelakang->id,
            'question' => 'Apakah Area Tanpa Benda Asing?',
            'type' => 'Checklist',
            'case' => 'Normal',
            'required_answer' => true
        ]);
        $divisionpatrol->question()->create([
            'area_id' => $halamanbelakang->id,
            'question' => 'Apakah Area Tanpa Orang Asing?',
            'type' => 'Checklist',
            'case' => 'Normal',
            'required_answer' => true
        ]);
        $divisionpatrol->question()->create([
            'area_id' => $halamanbelakang->id,
            'question' => 'Apakah Penerangan Normal?',
            'type' => 'Checklist',
            'case' => 'Normal',
            'required_answer' => true
        ]);
        $divisionpatrol->question()->create([
            'area_id' => $halamanbelakang->id,
            'question' => 'Upload Foto Area Saat Ini !',
            'type' => 'Upload',
            'case' => 'Normal',
            'required_answer' => true
        ]);
        //GEDUNG 3
        $divisionpatrol->question()->create([
            'area_id' => $gedung3->id,
            'question' => 'Apakah Area Tanpa Benda Asing?',
            'type' => 'Checklist',
            'case' => 'Normal',
            'required_answer' => true
        ]);
        $divisionpatrol->question()->create([
            'area_id' => $gedung3->id,
            'question' => 'Apakah Area Tanpa Orang Asing?',
            'type' => 'Checklist',
            'case' => 'Normal',
            'required_answer' => true
        ]);
        $divisionpatrol->question()->create([
            'area_id' => $gedung3->id,
            'question' => 'Apakah Pintu Terbuka (Jam Operasional) & Terkunci (Jam Non-Operasional)?',
            'type' => 'Checklist',
            'case' => 'Normal',
            'required_answer' => true
        ]);
        $divisionpatrol->question()->create([
            'area_id' => $gedung3->id,
            'question' => 'Apakah Penerangan Normal?',
            'type' => 'Checklist',
            'case' => 'Normal',
            'required_answer' => true
        ]);
        $divisionpatrol->question()->create([
            'area_id' => $gedung3->id,
            'question' => 'Upload Foto Area Saat Ini !',
            'type' => 'Upload',
            'case' => 'Normal',
            'required_answer' => true
        ]);
        //PUMPROOM
        $divisionpatrol->question()->create([
            'area_id' => $pumproom->id,
            'question' => 'Apakah Area Tanpa Benda Asing?',
            'type' => 'Checklist',
            'case' => 'Normal',
            'required_answer' => true
        ]);
        $divisionpatrol->question()->create([
            'area_id' => $pumproom->id,
            'question' => 'Apakah Pintu Terbuka (Jam Operasional) & Terkunci (Jam Non-Operasional)?',
            'type' => 'Checklist',
            'case' => 'Normal',
            'required_answer' => true
        ]);
        $divisionpatrol->question()->create([
            'area_id' => $pumproom->id,
            'question' => 'Apakah Fasilitas Seluruh Nya Berfungsi Dengan Baik?',
            'type' => 'Checklist',
            'case' => 'Normal',
            'required_answer' => true
        ]);
        $divisionpatrol->question()->create([
            'area_id' => $pumproom->id,
            'question' => 'Apakah Penerangan Normal?',
            'type' => 'Checklist',
            'case' => 'Normal',
            'required_answer' => true
        ]);
        $divisionpatrol->question()->create([
            'area_id' => $pumproom->id,
            'question' => 'Upload Foto Area Saat Ini !',
            'type' => 'Upload',
            'case' => 'Normal',
            'required_answer' => true
        ]);
        //GEDUNG 2
        $divisionpatrol->question()->create([
            'area_id' => $gedung2->id,
            'question' => 'Apakah Area Tanpa Benda Asing?',
            'type' => 'Checklist',
            'case' => 'Normal',
            'required_answer' => true
        ]);
        $divisionpatrol->question()->create([
            'area_id' => $gedung2->id,
            'question' => 'Apakah Area Tanpa Orang Asing?',
            'type' => 'Checklist',
            'case' => 'Normal',
            'required_answer' => true
        ]);
        $divisionpatrol->question()->create([
            'area_id' => $gedung2->id,
            'question' => 'Apakah Pintu Terbuka (Jam Operasional) & Terkunci (Jam Non-Operasional)?',
            'type' => 'Checklist',
            'case' => 'Normal',
            'required_answer' => true
        ]);
        $divisionpatrol->question()->create([
            'area_id' => $gedung2->id,
            'question' => 'Apakah Penerangan Normal?',
            'type' => 'Checklist',
            'case' => 'Normal',
            'required_answer' => true
        ]);
        $divisionpatrol->question()->create([
            'area_id' => $gedung2->id,
            'question' => 'Upload Foto Area Saat Ini !',
            'type' => 'Upload',
            'case' => 'Normal',
            'required_answer' => true
        ]);
        //KOLAM
        $divisionpatrol->question()->create([
            'area_id' => $kolam->id,
            'question' => 'Apakah Area Tanpa Benda Asing?',
            'type' => 'Checklist',
            'case' => 'Normal',
            'required_answer' => true
        ]);
        $divisionpatrol->question()->create([
            'area_id' => $kolam->id,
            'question' => 'Apakah Area Tanpa Orang Asing?',
            'type' => 'Checklist',
            'case' => 'Normal',
            'required_answer' => true
        ]);
        $divisionpatrol->question()->create([
            'area_id' => $kolam->id,
            'question' => 'Apakah Fasilitas Seluruh Nya Berfungsi Dengan Baik?',
            'type' => 'Checklist',
            'case' => 'Normal',
            'required_answer' => true
        ]);
        $divisionpatrol->question()->create([
            'area_id' => $kolam->id,
            'question' => 'Apakah Penerangan Normal?',
            'type' => 'Checklist',
            'case' => 'Normal',
            'required_answer' => true
        ]);
        $divisionpatrol->question()->create([
            'area_id' => $kolam->id,
            'question' => 'Upload Foto Area Saat Ini !',
            'type' => 'Upload',
            'case' => 'Normal',
            'required_answer' => true
        ]);
        //PROSHOP
        $divisionpatrol->question()->create([
            'area_id' => $proshop->id,
            'question' => 'Apakah Area Tanpa Benda Asing?',
            'type' => 'Checklist',
            'case' => 'Normal',
            'required_answer' => true
        ]);
        $divisionpatrol->question()->create([
            'area_id' => $proshop->id,
            'question' => 'Apakah Area Tanpa Orang Asing?',
            'type' => 'Checklist',
            'case' => 'Normal',
            'required_answer' => true
        ]);
        $divisionpatrol->question()->create([
            'area_id' => $proshop->id,
            'question' => 'Apakah Fasilitas Seluruh Nya Berfungsi Dengan Baik?',
            'type' => 'Checklist',
            'case' => 'Normal',
            'required_answer' => true
        ]);
        $divisionpatrol->question()->create([
            'area_id' => $proshop->id,
            'question' => 'Apakah Penerangan Normal?',
            'type' => 'Checklist',
            'case' => 'Normal',
            'required_answer' => true
        ]);
        $divisionpatrol->question()->create([
            'area_id' => $proshop->id,
            'question' => 'Upload Foto Area Saat Ini !',
            'type' => 'Upload',
            'case' => 'Normal',
            'required_answer' => true
        ]);

        foreach ([
            $tanggalobby,
            $lobby,
            $parkiran1,
            $aksespintubelakang,
            $parkiran2,
            $halamanbelakang,
            $gedung3,
            $pumproom,
            $gedung2,
            $kolam,
            $proshop,
        ] as $area) {
            $divisionpatrol->question()->create([
                'area_id' => $area->id,
                'question' => 'Jelaskan masalah yang terjadi di area ini!',
                'type' => 'Text',
                'case' => 'Case',
                'required_answer' => false
            ]);
        }

        //QUESTION OPENING GEAR CHECK (MULTIMEDIA)
        //Parent: Checklist + Normal | Child: Text + Case, dihubungkan lewat reference_question_id untuk penjelasan jika abnormal
        $openingcamera = $divisionopeninggear->question()->create([
            'question' => 'Camera Ready For Use?',
            'type' => 'Checklist',
            'case' => 'Normal',
            'required_answer' => true
        ]);
        $divisionopeninggear->question()->create([
            'reference_question_id' => $openingcamera->id,
            'question' => 'Jelaskan kenapa Camera tidak siap digunakan!',
            'type' => 'Text',
            'case' => 'Case',
            'required_answer' => true
        ]);
        $openingmemory = $divisionopeninggear->question()->create([
            'question' => 'Memory Cards Ready For Use?',
            'type' => 'Checklist',
            'case' => 'Normal',
            'required_answer' => true
        ]);
        $divisionopeninggear->question()->create([
            'reference_question_id' => $openingmemory->id,
            'question' => 'Jelaskan kenapa Memory Cards tidak siap digunakan!',
            'type' => 'Text',
            'case' => 'Case',
            'required_answer' => true
        ]);
        $openingcomputer = $divisionopeninggear->question()->create([
            'question' => 'Computer Normal & Running Well?',
            'type' => 'Checklist',
            'case' => 'Normal',
            'required_answer' => true
        ]);
        $divisionopeninggear->question()->create([
            'reference_question_id' => $openingcomputer->id,
            'question' => 'Jelaskan kenapa Computer tidak normal atau tidak berjalan dengan baik!',
            'type' => 'Text',
            'case' => 'Case',
            'required_answer' => true
        ]);
        $openingprinter = $divisionopeninggear->question()->create([
            'question' => 'Photo Printer Normal & Running Well?',
            'type' => 'Checklist',
            'case' => 'Normal',
            'required_answer' => true
        ]);
        $divisionopeninggear->question()->create([
            'reference_question_id' => $openingprinter->id,
            'question' => 'Jelaskan kenapa Photo Printer tidak normal atau tidak berjalan dengan baik!',
            'type' => 'Text',
            'case' => 'Case',
            'required_answer' => true
        ]);

        //QUESTION CLOSING GEAR CHECK (MULTIMEDIA)
        //Parent: Checklist + Normal | Child: Text + Case, dihubungkan lewat reference_question_id untuk penjelasan jika abnormal
        $closingcamera = $divisionclosinggear->question()->create([
            'question' => 'Camera Ready For Use?',
            'type' => 'Checklist',
            'case' => 'Normal',
            'required_answer' => true
        ]);
        $divisionclosinggear->question()->create([
            'reference_question_id' => $closingcamera->id,
            'question' => 'Jelaskan kenapa Camera tidak siap digunakan!',
            'type' => 'Text',
            'case' => 'Case',
            'required_answer' => true
        ]);
        $closingmemory = $divisionclosinggear->question()->create([
            'question' => 'Memory Cards Ready For Use?',
            'type' => 'Checklist',
            'case' => 'Normal',
            'required_answer' => true
        ]);
        $divisionclosinggear->question()->create([
            'reference_question_id' => $closingmemory->id,
            'question' => 'Jelaskan kenapa Memory Cards tidak siap digunakan!',
            'type' => 'Text',
            'case' => 'Case',
            'required_answer' => true
        ]);
        $closingcomputer = $divisionclosinggear->question()->create([
            'question' => 'Computer Normal & Running Well?',
            'type' => 'Checklist',
            'case' => 'Normal',
            'required_answer' => true
        ]);
        $divisionclosinggear->question()->create([
            'reference_question_id' => $closingcomputer->id,
            'question' => 'Jelaskan kenapa Computer tidak normal atau tidak berjalan dengan baik!',
            'type' => 'Text',
            'case' => 'Case',
            'required_answer' => true
        ]);
        $closingprinter = $divisionclosinggear->question()->create([
            'question' => 'Photo Printer Normal & Running Well?',
            'type' => 'Checklist',
            'case' => 'Normal',
            'required_answer' => true
        ]);
        $divisionclosinggear->question()->create([
            'reference_question_id' => $closingprinter->id,
            'question' => 'Jelaskan kenapa Photo Printer tidak normal atau tidak berjalan dengan baik!',
            'type' => 'Text',
            'case' => 'Case',
            'required_answer' => true
        ]);

        //USER
        //FIX: variabel nik, phone dan emergency disesuaikan dengan 'name' user (contoh: Staff of Host 3 -> $staffofhost3nik)
        $superadminnik = '1234567891011121';
        $superadminphone = '12345678910';
        $superadminemergency = '01987654321';
        $Fajar = User::create([
            'name' => 'Super Admin',
            'nik' => encrypt($superadminnik),
            'nik_hash' => hash_hmac('sha256', $superadminnik, config('app.key')),
            'username' => 'adminlifeexotic',
            'email' => 'admn.0124@gmail.com',
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
            'phone' => encrypt($superadminphone),
            'phone_hash' => hash_hmac('sha256', $superadminphone, config('app.key')),
            'emergency' => encrypt($superadminemergency),
            'emergency_hash' => hash_hmac('sha256', $superadminemergency, config('app.key')),
            'gender' => 'male',
            'born_at' => 'Bali',
            'birthday' => today(),
            'address' => 'Bali, Indonesia'
        ]);
        $SaFajar = $Fajar->divisionPosition()->create([
            'division_position_id' => $headsuperadmin->id
        ]);

        //SPV 1
        $supervisor1nik = '9998563236555212';
        $supervisor1phone = '1111444569';
        $supervisor1emergency = '8889996552';
        $Dimas = User::create([
            'name' => 'Supervisor 1',
            'nik' => encrypt($supervisor1nik),
            'nik_hash' => hash_hmac('sha256', $supervisor1nik, config('app.key')),
            'username' => 'SUPERVISOR001',
            'email' => 'spv1@gmail.com',
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
            'phone' => encrypt($supervisor1phone),
            'phone_hash' => hash_hmac('sha256', $supervisor1phone, config('app.key')),
            'emergency' => encrypt($supervisor1emergency),
            'emergency_hash' => hash_hmac('sha256', $supervisor1emergency, config('app.key')),
            'gender' => 'male',
            'born_at' => 'Bali',
            'birthday' => today(),
            'address' => 'Bali, Indonesia'
        ]);
        $SpvDim = $Dimas->divisionPosition()->create([
            'division_position_id' => $headsupervisor->id
        ]);
        //SPV 2
        $supervisor2nik = '7784565212545689';
        $supervisor2phone = '7777778458';
        $supervisor2emergency = '8888855540';
        $laura = User::create([
            'name' => 'Supervisor 2',
            'nik' => encrypt($supervisor2nik),
            'nik_hash' => hash_hmac('sha256', $supervisor2nik, config('app.key')),
            'username' => 'SUPERVISOR002',
            'email' => 'spv2@gmail.com',
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
            'phone' => encrypt($supervisor2phone),
            'phone_hash' => hash_hmac('sha256', $supervisor2phone, config('app.key')),
            'emergency' => encrypt($supervisor2emergency),
            'emergency_hash' => hash_hmac('sha256', $supervisor2emergency, config('app.key')),
            'gender' => 'female',
            'born_at' => 'Bali',
            'birthday' => today(),
            'address' => 'Bali Indonesia'
        ]);
        $Spvstf = $laura->divisionPosition()->create([
            'division_position_id' => $staffsupervisor->id
        ]);

        //ASSIGN SUPERVISOR
        $reservation->assign()->create([
            'user_id' => $Dimas->id
        ]);
        $ged->assign()->create([
            'user_id' => $Dimas->id
        ]);
        $mm->assign()->create([
            'user_id' => $Dimas->id
        ]);
        $marketing->assign()->create([
            'user_id' => $Dimas->id
        ]);
        $awf->assign()->create([
            'user_id' => $laura->id
        ]);
        $security->assign()->create([
            'user_id' => $laura->id
        ]);
        $facility->assign()->create([
            'user_id' => $laura->id
        ]);
        $office->assign()->create([
            'user_id' => $laura->id
        ]);
        $kitchen->assign()->create([
            'user_id' => $laura->id
        ]);

        //CASHIER / RESERVATION
        //HEAD CASHIER / RESERVATION
        $headofcashierreservationnik = '7788854565874589';
        $headofcashierreservationphone = '5544589654';
        $headofcashierreservationemergency = '7744111458';
        $tomi = User::create([
            'name' => 'Head of Cashier / Reservation',
            'nik' => encrypt($headofcashierreservationnik),
            'nik_hash' => hash_hmac('sha256', $headofcashierreservationnik, config('app.key')),
            'username' => 'CASHIERRESERVATION001',
            'email' => 'tbestemail@gmail.com',
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
            'phone' => encrypt($headofcashierreservationphone),
            'phone_hash' => hash_hmac('sha256', $headofcashierreservationphone, config('app.key')),
            'emergency' => encrypt($headofcashierreservationemergency),
            'emergency_hash' => hash_hmac('sha256', $headofcashierreservationemergency, config('app.key')),
            'gender' => 'male',
            'born_at' => 'Bali',
            'birthday' => today(),
            'address' => 'Bali, Indonesia'
        ]);
        $tomi->divisionPosition()->create([
            'division_position_id' => $staffcashier->id
        ]);
        $templeteoff = Templete::create([
            'division_work_time_id' => $offreservation->id,
            'user_id' => $tomi->id,
            'name' => 'Off Day'
        ]);
        $templetemorning = Templete::create([
            'division_work_time_id' => $workreservation->id,
            'user_id' => $tomi->id,
            'name' => 'Full Time Morning'
        ]);
        $templeteafternoon = Templete::create([
            'division_work_time_id' => $workreservation->id,
            'user_id' => $tomi->id,
            'name' => 'Full Time Afternoon'
        ]);
        $templetemorning->templetetime()->create([
            'time_id' => $morning->id
        ]);
        $templeteafternoon->templetetime()->create([
            'time_id' => $afternoon->id
        ]);
        //STAFF RESERVATION 1
        $staffofreservation1nik = '7411477852125458';
        $staffofreservation1phone = '9656985656';
        $staffofreservation1emergency = '7845569856';
        $andreas = User::create([
            'name' => 'STAFF OF RESERVATION 1',
            'nik' => encrypt($staffofreservation1nik),
            'nik_hash' => hash_hmac('sha256', $staffofreservation1nik, config('app.key')),
            'username' => 'STAFFOFRESERVATION001',
            'email' => null,
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
            'phone' => encrypt($staffofreservation1phone),
            'phone_hash' => hash_hmac('sha256', $staffofreservation1phone, config('app.key')),
            'emergency' => encrypt($staffofreservation1emergency),
            'emergency_hash' => hash_hmac('sha256', $staffofreservation1emergency, config('app.key')),
            'gender' => 'male',
            'born_at' => 'Denhag',
            'birthday' => today(),
            'address' => 'Tangerang'
        ]);
        $staffrservation = $andreas->divisionPosition()->create([
            'division_position_id' => $staffreservation->id
        ]);
        $templeteoff = Templete::create([
            'division_work_time_id' => $offreservation->id,
            'user_id' => $andreas->id,
            'name' => 'Off Day'
        ]);
        $templetemorning = Templete::create([
            'division_work_time_id' => $workreservation->id,
            'user_id' => $andreas->id,
            'name' => 'Full Time Morning'
        ]);
        $templeteafternoon = Templete::create([
            'division_work_time_id' => $workreservation->id,
            'user_id' => $andreas->id,
            'name' => 'Full Time Afternoon'
        ]);
        $templetemorning->templetetime()->create([
            'time_id' => $morning->id
        ]);
        $templeteafternoon->templetetime()->create([
            'time_id' => $afternoon->id
        ]);
        //STAFF RESERVATION 2
        $staffofreservation2nik = '200012032555201';
        $staffofreservation2phone = '4545663256';
        $staffofreservation2emergency = '1201203250';
        $andreas = User::create([
            'name' => 'STAFF OF RESERVATION 2',
            'nik' => encrypt($staffofreservation2nik),
            'nik_hash' => hash_hmac('sha256', $staffofreservation2nik, config('app.key')),
            'username' => 'STAFFOFRESERVATION002',
            'email' => null,
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
            'phone' => encrypt($staffofreservation2phone),
            'phone_hash' => hash_hmac('sha256', $staffofreservation2phone, config('app.key')),
            'emergency' => encrypt($staffofreservation2emergency),
            'emergency_hash' => hash_hmac('sha256', $staffofreservation2emergency, config('app.key')),
            'gender' => 'male',
            'born_at' => 'Denhag',
            'birthday' => today(),
            'address' => 'Tangerang'
        ]);
        $staffrservation = $andreas->divisionPosition()->create([
            'division_position_id' => $staffreservation->id
        ]);
        $templeteoff = Templete::create([
            'division_work_time_id' => $offreservation->id,
            'user_id' => $andreas->id,
            'name' => 'Off Day'
        ]);
        $templetemorning = Templete::create([
            'division_work_time_id' => $workreservation->id,
            'user_id' => $andreas->id,
            'name' => 'Full Time Morning'
        ]);
        $templeteafternoon = Templete::create([
            'division_work_time_id' => $workreservation->id,
            'user_id' => $andreas->id,
            'name' => 'Full Time Afternoon'
        ]);
        $templetemorning->templetetime()->create([
            'time_id' => $morning->id
        ]);
        $templeteafternoon->templetetime()->create([
            'time_id' => $afternoon->id
        ]);
        //STAFF CASHIER 1
        $staffofcashier1nik = '1112220002123562';
        $staffofcashier1phone = '8856596521';
        $staffofcashier1emergency = '9998565235';
        $andreas = User::create([
            'name' => 'STAFF OF CASHIER 1',
            'nik' => encrypt($staffofcashier1nik),
            'nik_hash' => hash_hmac('sha256', $staffofcashier1nik, config('app.key')),
            'username' => 'STAFFOFCASHIER001',
            'email' => null,
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
            'phone' => encrypt($staffofcashier1phone),
            'phone_hash' => hash_hmac('sha256', $staffofcashier1phone, config('app.key')),
            'emergency' => encrypt($staffofcashier1emergency),
            'emergency_hash' => hash_hmac('sha256', $staffofcashier1emergency, config('app.key')),
            'gender' => 'male',
            'born_at' => 'Denhag',
            'birthday' => today(),
            'address' => 'Tangerang'
        ]);
        $staffcashir = $andreas->divisionPosition()->create([
            'division_position_id' => $staffcashier->id
        ]);
        $templeteoff = Templete::create([
            'division_work_time_id' => $offreservation->id,
            'user_id' => $andreas->id,
            'name' => 'Off Day'
        ]);
        $templetemorning = Templete::create([
            'division_work_time_id' => $workreservation->id,
            'user_id' => $andreas->id,
            'name' => 'Full Time Morning'
        ]);
        $templeteafternoon = Templete::create([
            'division_work_time_id' => $workreservation->id,
            'user_id' => $andreas->id,
            'name' => 'Full Time Afternoon'
        ]);
        $templetemorning->templetetime()->create([
            'time_id' => $morning->id
        ]);
        $templeteafternoon->templetetime()->create([
            'time_id' => $afternoon->id
        ]);
        //STAFF CASHIER 2
        $staffofcashier2nik = '3275042204870016';
        $staffofcashier2phone = '0821576999';
        $staffofcashier2emergency = '0821576990';
        $andreas = User::create([
            'name' => 'STAFF OF CASHIER 2',
            'nik' => encrypt($staffofcashier2nik),
            'nik_hash' => hash_hmac('sha256', $staffofcashier2nik, config('app.key')),
            'username' => 'STAFFOFCASHIER002',
            'email' => null,
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
            'phone' => encrypt($staffofcashier2phone),
            'phone_hash' => hash_hmac('sha256', $staffofcashier2phone, config('app.key')),
            'emergency' => encrypt($staffofcashier2emergency),
            'emergency_hash' => hash_hmac('sha256', $staffofcashier2emergency, config('app.key')),
            'gender' => 'male',
            'born_at' => 'Denhag',
            'birthday' => today(),
            'address' => 'Tangerang'
        ]);
        $staffcashir = $andreas->divisionPosition()->create([
            'division_position_id' => $staffcashier->id
        ]);
        $templeteoff = Templete::create([
            'division_work_time_id' => $offreservation->id,
            'user_id' => $andreas->id,
            'name' => 'Off Day'
        ]);
        $templetemorning = Templete::create([
            'division_work_time_id' => $workreservation->id,
            'user_id' => $andreas->id,
            'name' => 'Full Time Morning'
        ]);
        $templeteafternoon = Templete::create([
            'division_work_time_id' => $workreservation->id,
            'user_id' => $andreas->id,
            'name' => 'Full Time Afternoon'
        ]);
        $templetemorning->templetetime()->create([
            'time_id' => $morning->id
        ]);
        $templeteafternoon->templetetime()->create([
            'time_id' => $afternoon->id
        ]);

        //MULTIMEDIA 
        //HEAD
        $headofmultimedianik = '4411111114445986';
        $headofmultimediaphone = '7745589658';
        $headofmultimediaemergency = '770124558789';
        $cika = User::create([
            'name' => 'Head of Multimedia',
            'nik' => encrypt($headofmultimedianik),
            'nik_hash' => hash_hmac('sha256', $headofmultimedianik, config('app.key')),
            'username' => 'HEADOFMULTIMEDIA001',
            'email' => 'photos.bemp@gmail.com',
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
            'phone' => encrypt($headofmultimediaphone),
            'phone_hash' => hash_hmac('sha256', $headofmultimediaphone, config('app.key')),
            'emergency' => encrypt($headofmultimediaemergency),
            'emergency_hash' => hash_hmac('sha256', $headofmultimediaemergency, config('app.key')),
            'gender' => 'female',
            'born_at' => 'Bali',
            'birthday' => today(),
            'address' => 'Bali Indonesia'
        ]);
        $cika->divisionPosition()->create([
            'division_position_id' => $headmultimedia->id
        ]);
        $templeteoff = Templete::create([
            'division_work_time_id' => $offmm->id,
            'user_id' => $cika->id,
            'name' => 'Off Day'
        ]);
        $templetemorning = Templete::create([
            'division_work_time_id' => $workmm->id,
            'user_id' => $cika->id,
            'name' => 'Morning'
        ]);
        $templeteaternoon = Templete::create([
            'division_work_time_id' => $workmm->id,
            'user_id' => $cika->id,
            'name' => 'Afternoon'
        ]);
        $templetemorning->templetetime()->create([
            'time_id' => $morning->id
        ]);
        $templeteaternoon->templetetime()->create([
            'time_id' => $afternoon->id
        ]);
        //RETAIL
        $retailnik = '5551232124551245';
        $retailphone = '7445124568';
        $retailemergency = '4111245652';
        $cika = User::create([
            'name' => 'Retail',
            'nik' => encrypt($retailnik),
            'nik_hash' => hash_hmac('sha256', $retailnik, config('app.key')),
            'username' => 'RETAIL001',
            'email' => 'retail.bemp@gmail.com',
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
            'phone' => encrypt($retailphone),
            'phone_hash' => hash_hmac('sha256', $retailphone, config('app.key')),
            'emergency' => encrypt($retailemergency),
            'emergency_hash' => hash_hmac('sha256', $retailemergency, config('app.key')),
            'gender' => 'female',
            'born_at' => 'Bali',
            'birthday' => today(),
            'address' => 'Bali Indonesia'
        ]);
        $cika->divisionPosition()->create([
            'division_position_id' => $headretail->id
        ]);
        $templeteoff = Templete::create([
            'division_work_time_id' => $offmm->id,
            'user_id' => $cika->id,
            'name' => 'Off Day'
        ]);
        $templetemorning = Templete::create([
            'division_work_time_id' => $workmm->id,
            'user_id' => $cika->id,
            'name' => 'Morning'
        ]);
        $templeteaternoon = Templete::create([
            'division_work_time_id' => $workmm->id,
            'user_id' => $cika->id,
            'name' => 'Afternoon'
        ]);
        $templetemorning->templetetime()->create([
            'time_id' => $morning->id
        ]);
        $templeteaternoon->templetetime()->create([
            'time_id' => $afternoon->id
        ]);
        //STAFF MM 1
        $staffofmultimedia1nik = '1245556323356895';
        $staffofmultimedia1phone = '4441254565';
        $staffofmultimedia1emergency = '4441245213';
        $cika = User::create([
            'name' => 'STAFF OF MULTIMEDIA 1',
            'nik' => encrypt($staffofmultimedia1nik),
            'nik_hash' => hash_hmac('sha256', $staffofmultimedia1nik, config('app.key')),
            'username' => 'STAFFOFMULTIMEDIA001',
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
            'phone' => encrypt($staffofmultimedia1phone),
            'phone_hash' => hash_hmac('sha256', $staffofmultimedia1phone, config('app.key')),
            'emergency' => encrypt($staffofmultimedia1emergency),
            'emergency_hash' => hash_hmac('sha256', $staffofmultimedia1emergency, config('app.key')),
            'gender' => 'female',
            'born_at' => 'Bali',
            'birthday' => today(),
            'address' => 'Bali Indonesia'
        ]);
        $cika->divisionPosition()->create([
            'division_position_id' => $staffmultimedia->id
        ]);
        $templeteoff = Templete::create([
            'division_work_time_id' => $offmm->id,
            'user_id' => $cika->id,
            'name' => 'Off Day'
        ]);
        $templetemorning = Templete::create([
            'division_work_time_id' => $workmm->id,
            'user_id' => $cika->id,
            'name' => 'Morning'
        ]);
        $templeteaternoon = Templete::create([
            'division_work_time_id' => $workmm->id,
            'user_id' => $cika->id,
            'name' => 'Afternoon'
        ]);
        $templetemorning->templetetime()->create([
            'time_id' => $morning->id
        ]);
        $templeteaternoon->templetetime()->create([
            'time_id' => $afternoon->id
        ]);
        //STAFF MM 2
        $staffofmultimedia2nik = '3636362525858596';
        $staffofmultimedia2phone = '4555666660';
        $staffofmultimedia2emergency = '5151452123';
        $cika = User::create([
            'name' => 'STAFF OF MULTIMEDIA 2',
            'nik' => encrypt($staffofmultimedia2nik),
            'nik_hash' => hash_hmac('sha256', $staffofmultimedia2nik, config('app.key')),
            'username' => 'STAFFOFMULTIMEDIA002',
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
            'phone' => encrypt($staffofmultimedia2phone),
            'phone_hash' => hash_hmac('sha256', $staffofmultimedia2phone, config('app.key')),
            'emergency' => encrypt($staffofmultimedia2emergency),
            'emergency_hash' => hash_hmac('sha256', $staffofmultimedia2emergency, config('app.key')),
            'gender' => 'female',
            'born_at' => 'Bali',
            'birthday' => today(),
            'address' => 'Bali Indonesia'
        ]);
        $cika->divisionPosition()->create([
            'division_position_id' => $staffmultimedia->id
        ]);
        $templeteoff = Templete::create([
            'division_work_time_id' => $offmm->id,
            'user_id' => $cika->id,
            'name' => 'Off Day'
        ]);
        $templetemorning = Templete::create([
            'division_work_time_id' => $workmm->id,
            'user_id' => $cika->id,
            'name' => 'Morning'
        ]);
        $templeteaternoon = Templete::create([
            'division_work_time_id' => $workmm->id,
            'user_id' => $cika->id,
            'name' => 'Afternoon'
        ]);
        $templetemorning->templetetime()->create([
            'time_id' => $morning->id
        ]);
        $templeteaternoon->templetetime()->create([
            'time_id' => $afternoon->id
        ]);
        //STAFF MM 3
        $staffofmultimedia3nik = '3173011805860100';
        $staffofmultimedia3phone = '7756127380';
        $staffofmultimedia3emergency = '5856127380';
        $cika = User::create([
            'name' => 'STAFF OF MULTIMEDIA 3',
            'nik' => encrypt($staffofmultimedia3nik),
            'nik_hash' => hash_hmac('sha256', $staffofmultimedia3nik, config('app.key')),
            'username' => 'STAFFOFMULTIMEDIA003',
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
            'phone' => encrypt($staffofmultimedia3phone),
            'phone_hash' => hash_hmac('sha256', $staffofmultimedia3phone, config('app.key')),
            'emergency' => encrypt($staffofmultimedia3emergency),
            'emergency_hash' => hash_hmac('sha256', $staffofmultimedia3emergency, config('app.key')),
            'gender' => 'female',
            'born_at' => 'Bali',
            'birthday' => today(),
            'address' => 'Bali Indonesia'
        ]);
        $cika->divisionPosition()->create([
            'division_position_id' => $staffmultimedia->id
        ]);
        $templeteoff = Templete::create([
            'division_work_time_id' => $offmm->id,
            'user_id' => $cika->id,
            'name' => 'Off Day'
        ]);
        $templetemorning = Templete::create([
            'division_work_time_id' => $workmm->id,
            'user_id' => $cika->id,
            'name' => 'Morning'
        ]);
        $templeteaternoon = Templete::create([
            'division_work_time_id' => $workmm->id,
            'user_id' => $cika->id,
            'name' => 'Afternoon'
        ]);
        $templetemorning->templetetime()->create([
            'time_id' => $morning->id
        ]);
        $templeteaternoon->templetetime()->create([
            'time_id' => $afternoon->id
        ]);
        //STAFF MM 4
        $staffofmultimedia4nik = '8585969625152456';
        $staffofmultimedia4phone = '5554556259';
        $staffofmultimedia4emergency = '1515462596';
        $cika = User::create([
            'name' => 'STAFF OF MULTIMEDIA 4',
            'nik' => encrypt($staffofmultimedia4nik),
            'nik_hash' => hash_hmac('sha256', $staffofmultimedia4nik, config('app.key')),
            'username' => 'STAFFOFMULTIMEDIA004',
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
            'phone' => encrypt($staffofmultimedia4phone),
            'phone_hash' => hash_hmac('sha256', $staffofmultimedia4phone, config('app.key')),
            'emergency' => encrypt($staffofmultimedia4emergency),
            'emergency_hash' => hash_hmac('sha256', $staffofmultimedia4emergency, config('app.key')),
            'gender' => 'female',
            'born_at' => 'Bali',
            'birthday' => today(),
            'address' => 'Bali Indonesia'
        ]);
        $cika->divisionPosition()->create([
            'division_position_id' => $staffmultimedia->id
        ]);
        $templeteoff = Templete::create([
            'division_work_time_id' => $offmm->id,
            'user_id' => $cika->id,
            'name' => 'Off Day'
        ]);
        $templetemorning = Templete::create([
            'division_work_time_id' => $workmm->id,
            'user_id' => $cika->id,
            'name' => 'Morning'
        ]);
        $templeteaternoon = Templete::create([
            'division_work_time_id' => $workmm->id,
            'user_id' => $cika->id,
            'name' => 'Afternoon'
        ]);
        $templetemorning->templetetime()->create([
            'time_id' => $morning->id
        ]);
        $templeteaternoon->templetetime()->create([
            'time_id' => $afternoon->id
        ]);


        //MARKETING
        //HEAD
        $headofmarketingnik = '1232125445774568';
        $headofmarketingphone = '0111002308';
        $headofmarketingemergency = '1100001245';
        $andreas = User::create([
            'name' => 'HEAD OF MARKETING',
            'nik' => encrypt($headofmarketingnik),
            'nik_hash' => hash_hmac('sha256', $headofmarketingnik, config('app.key')),
            'username' => 'HEADOFMARKETING001',
            'email' => 'bempbizdev@gmail.com',
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
            'phone' => encrypt($headofmarketingphone),
            'phone_hash' => hash_hmac('sha256', $headofmarketingphone, config('app.key')),
            'emergency' => encrypt($headofmarketingemergency),
            'emergency_hash' => hash_hmac('sha256', $headofmarketingemergency, config('app.key')),
            'gender' => 'male',
            'born_at' => 'Bali',
            'birthday' => today(),
            'address' => 'Bali, Indonesia'
        ]);
        $andreas->divisionPosition()->create([
            'division_position_id' => $headmarketing->id
        ]);
        $templeteoff = Templete::create([
            'division_work_time_id' => $offmarketing->id,
            'user_id' => $andreas->id,
            'name' => 'Off Day'
        ]);
        $templetemorning = Templete::create([
            'division_work_time_id' => $workmarketing->id,
            'user_id' => $andreas->id,
            'name' => 'Full Time Morning'
        ]);
        $templeteafternoon = Templete::create([
            'division_work_time_id' => $workmarketing->id,
            'user_id' => $andreas->id,
            'name' => 'Full Time Afternoon'
        ]);
        $templetemorning->templetetime()->create([
            'time_id' => $morning->id
        ]);
        $templeteafternoon->templetetime()->create([
            'time_id' => $afternoon->id
        ]);
        //STAFF MARKETING 1
        $staffofmarketing001nik = '9656323584451254';
        $staffofmarketing001phone = '7845125456';
        $staffofmarketing001emergency = '4554124563';
        $andreas = User::create([
            'name' => 'STAFF OF MARKETING 001',
            'nik' => encrypt($staffofmarketing001nik),
            'nik_hash' => hash_hmac('sha256', $staffofmarketing001nik, config('app.key')),
            'username' => 'STAFFOFMARKETING001',
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
            'phone' => encrypt($staffofmarketing001phone),
            'phone_hash' => hash_hmac('sha256', $staffofmarketing001phone, config('app.key')),
            'emergency' => encrypt($staffofmarketing001emergency),
            'emergency_hash' => hash_hmac('sha256', $staffofmarketing001emergency, config('app.key')),
            'gender' => 'male',
            'born_at' => 'Bali',
            'birthday' => today(),
            'address' => 'Bali, Indonesia'
        ]);
        $andreas->divisionPosition()->create([
            'division_position_id' => $staffmarketing->id
        ]);
        $templeteoff = Templete::create([
            'division_work_time_id' => $offmarketing->id,
            'user_id' => $andreas->id,
            'name' => 'Off Day'
        ]);
        $templetemorning = Templete::create([
            'division_work_time_id' => $workmarketing->id,
            'user_id' => $andreas->id,
            'name' => 'Full Time Morning'
        ]);
        $templeteafternoon = Templete::create([
            'division_work_time_id' => $workmarketing->id,
            'user_id' => $andreas->id,
            'name' => 'Full Time Afternoon'
        ]);
        $templetemorning->templetetime()->create([
            'time_id' => $morning->id
        ]);
        $templeteafternoon->templetetime()->create([
            'time_id' => $afternoon->id
        ]);
        //STAFF MARKETING 2
        $staffofmarketing002nik = '7441245212563212';
        $staffofmarketing002phone = '7451122236';
        $staffofmarketing002emergency = '9996523658';
        $andreas = User::create([
            'name' => 'STAFF OF MARKETING 002',
            'nik' => encrypt($staffofmarketing002nik),
            'nik_hash' => hash_hmac('sha256', $staffofmarketing002nik, config('app.key')),
            'username' => 'STAFFOFMARKETING002',
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
            'phone' => encrypt($staffofmarketing002phone),
            'phone_hash' => hash_hmac('sha256', $staffofmarketing002phone, config('app.key')),
            'emergency' => encrypt($staffofmarketing002emergency),
            'emergency_hash' => hash_hmac('sha256', $staffofmarketing002emergency, config('app.key')),
            'gender' => 'male',
            'born_at' => 'Bali',
            'birthday' => today(),
            'address' => 'Bali, Indonesia'
        ]);
        $andreas->divisionPosition()->create([
            'division_position_id' => $staffmarketing->id
        ]);
        $templeteoff = Templete::create([
            'division_work_time_id' => $offmarketing->id,
            'user_id' => $andreas->id,
            'name' => 'Off Day'
        ]);
        $templetemorning = Templete::create([
            'division_work_time_id' => $workmarketing->id,
            'user_id' => $andreas->id,
            'name' => 'Full Time Morning'
        ]);
        $templeteafternoon = Templete::create([
            'division_work_time_id' => $workmarketing->id,
            'user_id' => $andreas->id,
            'name' => 'Full Time Afternoon'
        ]);
        $templetemorning->templetetime()->create([
            'time_id' => $morning->id
        ]);
        $templeteafternoon->templetetime()->create([
            'time_id' => $afternoon->id
        ]);
        //STAFF MARKETING 3
        $staffofmarketing003nik = '0002120325541055';
        $staffofmarketing003phone = '3030302056';
        $staffofmarketing003emergency = '1010101254';
        $andreas = User::create([
            'name' => 'STAFF OF MARKETING 003',
            'nik' => encrypt($staffofmarketing003nik),
            'nik_hash' => hash_hmac('sha256', $staffofmarketing003nik, config('app.key')),
            'username' => 'STAFFOFMARKETING003',
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
            'phone' => encrypt($staffofmarketing003phone),
            'phone_hash' => hash_hmac('sha256', $staffofmarketing003phone, config('app.key')),
            'emergency' => encrypt($staffofmarketing003emergency),
            'emergency_hash' => hash_hmac('sha256', $staffofmarketing003emergency, config('app.key')),
            'gender' => 'male',
            'born_at' => 'Bali',
            'birthday' => today(),
            'address' => 'Bali, Indonesia'
        ]);
        $andreas->divisionPosition()->create([
            'division_position_id' => $staffmarketing->id
        ]);
        $templeteoff = Templete::create([
            'division_work_time_id' => $offmarketing->id,
            'user_id' => $andreas->id,
            'name' => 'Off Day'
        ]);
        $templetemorning = Templete::create([
            'division_work_time_id' => $workmarketing->id,
            'user_id' => $andreas->id,
            'name' => 'Full Time Morning'
        ]);
        $templeteafternoon = Templete::create([
            'division_work_time_id' => $workmarketing->id,
            'user_id' => $andreas->id,
            'name' => 'Full Time Afternoon'
        ]);
        $templetemorning->templetetime()->create([
            'time_id' => $morning->id
        ]);
        $templeteafternoon->templetetime()->create([
            'time_id' => $afternoon->id
        ]);

        //AWF
        //HEAD AWF / TRAINER
        $headofanimalwelfarenik = '9856988745556698';
        $headofanimalwelfarephone = '7447855459';
        $headofanimalwelfareemergency = '1455212548';
        $andreas = User::create([
            'name' => 'HEAD OF ANIMAL WELFARE',
            'nik' => encrypt($headofanimalwelfarenik),
            'nik_hash' => hash_hmac('sha256', $headofanimalwelfarenik, config('app.key')),
            'username' => 'HEADOFANIMALWELFARE001',
            'email' => 'animalwelfarebemp@gmail.com',
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
            'phone' => encrypt($headofanimalwelfarephone),
            'phone_hash' => hash_hmac('sha256', $headofanimalwelfarephone, config('app.key')),
            'emergency' => encrypt($headofanimalwelfareemergency),
            'emergency_hash' => hash_hmac('sha256', $headofanimalwelfareemergency, config('app.key')),
            'gender' => 'male',
            'born_at' => 'Bali',
            'birthday' => today(),
            'address' => 'Bali, Indonesia'
        ]);
        $andreas->divisionPosition()->create([
            'division_position_id' => $headawf->id
        ]);
        $templeteoff = Templete::create([
            'division_work_time_id' => $offawf->id,
            'user_id' => $andreas->id,
            'name' => 'Off Day'
        ]);
        $templetemorning = Templete::create([
            'division_work_time_id' => $workawf->id,
            'user_id' => $andreas->id,
            'name' => 'Full Time Morning'
        ]);
        $templeteafternoon = Templete::create([
            'division_work_time_id' => $workawf->id,
            'user_id' => $andreas->id,
            'name' => 'Full Time Afternoon'
        ]);
        $templetemorning->templetetime()->create([
            'time_id' => $morning->id
        ]);
        $templeteafternoon->templetetime()->create([
            'time_id' => $afternoon->id
        ]);
        //VETERINATY
        $veterinarynik = '4455588877744125';
        $veterinaryphone = '7854569856';
        $veterinaryemergency = '7455458789';
        $cika = User::create([
            'name' => 'VETERINARY',
            'nik' => encrypt($veterinarynik),
            'nik_hash' => hash_hmac('sha256', $veterinarynik, config('app.key')),
            'username' => 'VETERINARY001',
            'email' => 'vetcare.bemp@gmail.com',
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
            'phone' => encrypt($veterinaryphone),
            'phone_hash' => hash_hmac('sha256', $veterinaryphone, config('app.key')),
            'emergency' => encrypt($veterinaryemergency),
            'emergency_hash' => hash_hmac('sha256', $veterinaryemergency, config('app.key')),
            'gender' => 'female',
            'born_at' => 'Bali',
            'birthday' => today(),
            'address' => 'Bali Indonesia'
        ]);
        $cika->divisionPosition()->create([
            'division_position_id' => $veterinary->id
        ]);
        $templeteoff = Templete::create([
            'division_work_time_id' => $offawf->id,
            'user_id' => $cika->id,
            'name' => 'Off Day'
        ]);
        $templetemorning = Templete::create([
            'division_work_time_id' => $workawf->id,
            'user_id' => $cika->id,
            'name' => 'Full Time Morning'
        ]);
        $templeteafternoon = Templete::create([
            'division_work_time_id' => $workawf->id,
            'user_id' => $cika->id,
            'name' => 'Full Time Afternoon'
        ]);
        $templetemorning->templetetime()->create([
            'time_id' => $morning->id
        ]);
        $templeteafternoon->templetetime()->create([
            'time_id' => $afternoon->id
        ]);
        //HABITAT
        $habitatnik = '1112222222101214';
        $habitatphone = '0002123025';
        $habitatemergency = '7444512012';
        $cika = User::create([
            'name' => 'Habitat',
            'nik' => encrypt($habitatnik),
            'nik_hash' => hash_hmac('sha256', $habitatnik, config('app.key')),
            'username' => 'HABITAT001',
            'email' => 'habitat.bemp@gmail.com',
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
            'phone' => encrypt($habitatphone),
            'phone_hash' => hash_hmac('sha256', $habitatphone, config('app.key')),
            'emergency' => encrypt($habitatemergency),
            'emergency_hash' => hash_hmac('sha256', $habitatemergency, config('app.key')),
            'gender' => 'female',
            'born_at' => 'Bali',
            'birthday' => today(),
            'address' => 'Bali Indonesia'
        ]);
        $cika->divisionPosition()->create([
            'division_position_id' => $habitat->id
        ]);
        $templeteoff = Templete::create([
            'division_work_time_id' => $offawf->id,
            'user_id' => $cika->id,
            'name' => 'Off Day'
        ]);
        $templetemorning = Templete::create([
            'division_work_time_id' => $workawf->id,
            'user_id' => $cika->id,
            'name' => 'Full Time Morning'
        ]);
        $templeteafternoon = Templete::create([
            'division_work_time_id' => $workawf->id,
            'user_id' => $cika->id,
            'name' => 'Full Time Afternoon'
        ]);
        $templetemorning->templetetime()->create([
            'time_id' => $morning->id
        ]);
        $templeteafternoon->templetetime()->create([
            'time_id' => $afternoon->id
        ]);
        //ENRICHMENT
        $enrichmentsustainablenik = '7898745447856665';
        $enrichmentsustainablephone = '5511000236';
        $enrichmentsustainableemergency = '784556985';
        $cika = User::create([
            'name' => 'Enrichment / Sustainable',
            'nik' => encrypt($enrichmentsustainablenik),
            'nik_hash' => hash_hmac('sha256', $enrichmentsustainablenik, config('app.key')),
            'username' => 'ENRICHMENT001',
            'email' => 'enrichment.bemp@gmail.com',
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
            'phone' => encrypt($enrichmentsustainablephone),
            'phone_hash' => hash_hmac('sha256', $enrichmentsustainablephone, config('app.key')),
            'emergency' => encrypt($enrichmentsustainableemergency),
            'emergency_hash' => hash_hmac('sha256', $enrichmentsustainableemergency, config('app.key')),
            'gender' => 'female',
            'born_at' => 'Bali',
            'birthday' => today(),
            'address' => 'Bali Indonesia'
        ]);
        $cika->divisionPosition()->create([
            'division_position_id' => $sustainable->id
        ]);
        $templeteoff = Templete::create([
            'division_work_time_id' => $offawf->id,
            'user_id' => $cika->id,
            'name' => 'Off Day'
        ]);
        $templetemorning = Templete::create([
            'division_work_time_id' => $workawf->id,
            'user_id' => $cika->id,
            'name' => 'Full Time Morning'
        ]);
        $templeteafternoon = Templete::create([
            'division_work_time_id' => $workawf->id,
            'user_id' => $cika->id,
            'name' => 'Full Time Afternoon'
        ]);
        $templetemorning->templetetime()->create([
            'time_id' => $morning->id
        ]);
        $templeteafternoon->templetetime()->create([
            'time_id' => $afternoon->id
        ]);
        //FISHROOM
        $fishroomnik = '4521123569877444';
        $fishroomphone = '0000021256';
        $fishroomemergency = '9999965680';
        $cika = User::create([
            'name' => 'Fishroom',
            'nik' => encrypt($fishroomnik),
            'nik_hash' => hash_hmac('sha256', $fishroomnik, config('app.key')),
            'username' => 'FISHROOM001',
            'email' => 'fishroom.bemp@gmail.com',
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
            'phone' => encrypt($fishroomphone),
            'phone_hash' => hash_hmac('sha256', $fishroomphone, config('app.key')),
            'emergency' => encrypt($fishroomemergency),
            'emergency_hash' => hash_hmac('sha256', $fishroomemergency, config('app.key')),
            'gender' => 'female',
            'born_at' => 'Bali',
            'birthday' => today(),
            'address' => 'Bali Indonesia'
        ]);
        $cika->divisionPosition()->create([
            'division_position_id' => $fishroom->id
        ]);
        $templeteoff = Templete::create([
            'division_work_time_id' => $offawf->id,
            'user_id' => $cika->id,
            'name' => 'Off Day'
        ]);
        $templetemorning = Templete::create([
            'division_work_time_id' => $workawf->id,
            'user_id' => $cika->id,
            'name' => 'Full Time Morning'
        ]);
        $templeteafternoon = Templete::create([
            'division_work_time_id' => $workawf->id,
            'user_id' => $cika->id,
            'name' => 'Full Time Afternoon'
        ]);
        $templetemorning->templetetime()->create([
            'time_id' => $morning->id
        ]);
        $templeteafternoon->templetetime()->create([
            'time_id' => $afternoon->id
        ]);
        //STAFF AWF 1
        $staffawf1nik = '1220009652123456';
        $staffawf1phone = '4441256325';
        $staffawf1emergency = '5554124563';
        $cika = User::create([
            'name' => 'STAFF AWF 1',
            'nik' => encrypt($staffawf1nik),
            'nik_hash' => hash_hmac('sha256', $staffawf1nik, config('app.key')),
            'username' => 'TRAINER001',
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
            'phone' => encrypt($staffawf1phone),
            'phone_hash' => hash_hmac('sha256', $staffawf1phone, config('app.key')),
            'emergency' => encrypt($staffawf1emergency),
            'emergency_hash' => hash_hmac('sha256', $staffawf1emergency, config('app.key')),
            'gender' => 'female',
            'born_at' => 'Bali',
            'birthday' => today(),
            'address' => 'Bali Indonesia'
        ]);
        $cika->divisionPosition()->create([
            'division_position_id' => $staffawf->id
        ]);
        $templeteoff = Templete::create([
            'division_work_time_id' => $offawf->id,
            'user_id' => $cika->id,
            'name' => 'Off Day'
        ]);
        $templetemorning = Templete::create([
            'division_work_time_id' => $workawf->id,
            'user_id' => $cika->id,
            'name' => 'Full Time Morning'
        ]);
        $templeteafternoon = Templete::create([
            'division_work_time_id' => $workawf->id,
            'user_id' => $cika->id,
            'name' => 'Full Time Afternoon'
        ]);
        $templetemorning->templetetime()->create([
            'time_id' => $morning->id
        ]);
        $templeteafternoon->templetetime()->create([
            'time_id' => $afternoon->id
        ]);
        //STAFF AWF 2
        $staffawf2nik = '7745556821232149';
        $staffawf2phone = '0012221239';
        $staffawf2emergency = '9651245639';
        $cika = User::create([
            'name' => 'STAFF AWF 2',
            'nik' => encrypt($staffawf2nik),
            'nik_hash' => hash_hmac('sha256', $staffawf2nik, config('app.key')),
            'username' => 'TRAINER002',
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
            'phone' => encrypt($staffawf2phone),
            'phone_hash' => hash_hmac('sha256', $staffawf2phone, config('app.key')),
            'emergency' => encrypt($staffawf2emergency),
            'emergency_hash' => hash_hmac('sha256', $staffawf2emergency, config('app.key')),
            'gender' => 'female',
            'born_at' => 'Bali',
            'birthday' => today(),
            'address' => 'Bali Indonesia'
        ]);
        $cika->divisionPosition()->create([
            'division_position_id' => $staffawf->id
        ]);
        $templeteoff = Templete::create([
            'division_work_time_id' => $offawf->id,
            'user_id' => $cika->id,
            'name' => 'Off Day'
        ]);
        $templetemorning = Templete::create([
            'division_work_time_id' => $workawf->id,
            'user_id' => $cika->id,
            'name' => 'Full Time Morning'
        ]);
        $templeteafternoon = Templete::create([
            'division_work_time_id' => $workawf->id,
            'user_id' => $cika->id,
            'name' => 'Full Time Afternoon'
        ]);
        $templetemorning->templetetime()->create([
            'time_id' => $morning->id
        ]);
        $templeteafternoon->templetetime()->create([
            'time_id' => $afternoon->id
        ]);
        //STAFF AWF 3
        $staffawf3nik = '0122200130259719';
        $staffawf3phone = '0122232019';
        $staffawf3emergency = '7899985653';
        $cika = User::create([
            'name' => 'STAFF AWF 3',
            'nik' => encrypt($staffawf3nik),
            'nik_hash' => hash_hmac('sha256', $staffawf3nik, config('app.key')),
            'username' => 'TRAINER003',
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
            'phone' => encrypt($staffawf3phone),
            'phone_hash' => hash_hmac('sha256', $staffawf3phone, config('app.key')),
            'emergency' => encrypt($staffawf3emergency),
            'emergency_hash' => hash_hmac('sha256', $staffawf3emergency, config('app.key')),
            'gender' => 'female',
            'born_at' => 'Bali',
            'birthday' => today(),
            'address' => 'Bali Indonesia'
        ]);
        $cika->divisionPosition()->create([
            'division_position_id' => $staffawf->id
        ]);
        $templeteoff = Templete::create([
            'division_work_time_id' => $offawf->id,
            'user_id' => $cika->id,
            'name' => 'Off Day'
        ]);
        $templetemorning = Templete::create([
            'division_work_time_id' => $workawf->id,
            'user_id' => $cika->id,
            'name' => 'Full Time Morning'
        ]);
        $templeteafternoon = Templete::create([
            'division_work_time_id' => $workawf->id,
            'user_id' => $cika->id,
            'name' => 'Full Time Afternoon'
        ]);
        $templetemorning->templetetime()->create([
            'time_id' => $morning->id
        ]);
        $templeteafternoon->templetetime()->create([
            'time_id' => $afternoon->id
        ]);
        //ASSISTAN TRAINER
        $assistantrainernik = '0321125987541369';
        $assistantrainerphone = '9513578526';
        $assistantraineremergency = '9632563237';
        $cika = User::create([
            'name' => 'Assistan Trainer',
            'nik' => encrypt($assistantrainernik),
            'nik_hash' => hash_hmac('sha256', $assistantrainernik, config('app.key')),
            'username' => 'ASSISTANT001',
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
            'phone' => encrypt($assistantrainerphone),
            'phone_hash' => hash_hmac('sha256', $assistantrainerphone, config('app.key')),
            'emergency' => encrypt($assistantraineremergency),
            'emergency_hash' => hash_hmac('sha256', $assistantraineremergency, config('app.key')),
            'gender' => 'female',
            'born_at' => 'Bali',
            'birthday' => today(),
            'address' => 'Bali Indonesia'
        ]);
        $cika->divisionPosition()->create([
            'division_position_id' => $assistanawf->id
        ]);
        $templeteoff = Templete::create([
            'division_work_time_id' => $offawf->id,
            'user_id' => $cika->id,
            'name' => 'Off Day'
        ]);
        $templetemorning = Templete::create([
            'division_work_time_id' => $workawf->id,
            'user_id' => $cika->id,
            'name' => 'Full Time Morning'
        ]);
        $templeteafternoon = Templete::create([
            'division_work_time_id' => $workawf->id,
            'user_id' => $cika->id,
            'name' => 'Full Time Afternoon'
        ]);
        $templetemorning->templetetime()->create([
            'time_id' => $morning->id
        ]);
        $templeteafternoon->templetetime()->create([
            'time_id' => $afternoon->id
        ]);
        //APPRENTICE
        $appreenticenik = '1002312596664127';
        $appreenticephone = '1021236529';
        $appreenticeemergency = '9565452129';
        $cika = User::create([
            'name' => 'Appreentice',
            'nik' => encrypt($appreenticenik),
            'nik_hash' => hash_hmac('sha256', $appreenticenik, config('app.key')),
            'username' => 'APPRENTICE001',
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
            'phone' => encrypt($appreenticephone),
            'phone_hash' => hash_hmac('sha256', $appreenticephone, config('app.key')),
            'emergency' => encrypt($appreenticeemergency),
            'emergency_hash' => hash_hmac('sha256', $appreenticeemergency, config('app.key')),
            'gender' => 'female',
            'born_at' => 'Bali',
            'birthday' => today(),
            'address' => 'Bali Indonesia'
        ]);
        $cika->divisionPosition()->create([
            'division_position_id' => $apprentice->id
        ]);
        $templeteoff = Templete::create([
            'division_work_time_id' => $offawf->id,
            'user_id' => $cika->id,
            'name' => 'Off Day'
        ]);
        $templetemorning = Templete::create([
            'division_work_time_id' => $workawf->id,
            'user_id' => $cika->id,
            'name' => 'Full Time Morning'
        ]);
        $templeteafternoon = Templete::create([
            'division_work_time_id' => $workawf->id,
            'user_id' => $cika->id,
            'name' => 'Full Time Afternoon'
        ]);
        $templetemorning->templetetime()->create([
            'time_id' => $morning->id
        ]);
        $templeteafternoon->templetetime()->create([
            'time_id' => $afternoon->id
        ]);
        //PERALIHAN 1
        $peralihan1nik = '5200012365495631';
        $peralihan1phone = '1222001039';
        $peralihan1emergency = '9515746250';
        $cika = User::create([
            'name' => 'Peralihan 1',
            'nik' => encrypt($peralihan1nik),
            'nik_hash' => hash_hmac('sha256', $peralihan1nik, config('app.key')),
            'username' => 'PERALIHAN001',
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
            'phone' => encrypt($peralihan1phone),
            'phone_hash' => hash_hmac('sha256', $peralihan1phone, config('app.key')),
            'emergency' => encrypt($peralihan1emergency),
            'emergency_hash' => hash_hmac('sha256', $peralihan1emergency, config('app.key')),
            'gender' => 'female',
            'born_at' => 'Bali',
            'birthday' => today(),
            'address' => 'Bali Indonesia'
        ]);
        $cika->divisionPosition()->create([
            'division_position_id' => $peralihan->id
        ]);
        $templeteoff = Templete::create([
            'division_work_time_id' => $offawf->id,
            'user_id' => $cika->id,
            'name' => 'Off Day'
        ]);
        $templetemorning = Templete::create([
            'division_work_time_id' => $workawf->id,
            'user_id' => $cika->id,
            'name' => 'Full Time Morning'
        ]);
        $templeteafternoon = Templete::create([
            'division_work_time_id' => $workawf->id,
            'user_id' => $cika->id,
            'name' => 'Full Time Afternoon'
        ]);
        $templetemorning->templetetime()->create([
            'time_id' => $morning->id
        ]);
        $templeteafternoon->templetetime()->create([
            'time_id' => $afternoon->id
        ]);
        //PERALIHAN 2
        $peralihan2nik = '3174052809910007';
        $peralihan2phone = '0857391264';
        $peralihan2emergency = '0812684053';
        $cika = User::create([
            'name' => 'Peralihan 2',
            'nik' => encrypt($peralihan2nik),
            'nik_hash' => hash_hmac('sha256', $peralihan2nik, config('app.key')),
            'username' => 'PERALIHAN002',
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
            'phone' => encrypt($peralihan2phone),
            'phone_hash' => hash_hmac('sha256', $peralihan2phone, config('app.key')),
            'emergency' => encrypt($peralihan2emergency),
            'emergency_hash' => hash_hmac('sha256', $peralihan2emergency, config('app.key')),
            'gender' => 'female',
            'born_at' => 'Bali',
            'birthday' => today(),
            'address' => 'Bali Indonesia'
        ]);
        $cika->divisionPosition()->create([
            'division_position_id' => $peralihan->id
        ]);
        $templeteoff = Templete::create([
            'division_work_time_id' => $offawf->id,
            'user_id' => $cika->id,
            'name' => 'Off Day'
        ]);
        $templetemorning = Templete::create([
            'division_work_time_id' => $workawf->id,
            'user_id' => $cika->id,
            'name' => 'Full Time Morning'
        ]);
        $templeteafternoon = Templete::create([
            'division_work_time_id' => $workawf->id,
            'user_id' => $cika->id,
            'name' => 'Full Time Afternoon'
        ]);
        $templetemorning->templetetime()->create([
            'time_id' => $morning->id
        ]);
        $templeteafternoon->templetetime()->create([
            'time_id' => $afternoon->id
        ]);

        //SECURITY
        //HEAD
        $headofsecuritynik = '12325698569877456';
        $headofsecurityphone = '1114445878';
        $headofsecurityemergency = '9632365896';
        $emanuel = User::create([
            'name' => 'Head of Security',
            'nik' => encrypt($headofsecuritynik),
            'nik_hash' => hash_hmac('sha256', $headofsecuritynik, config('app.key')),
            'username' => 'HEADOFSECURITY001',
            'email' => 'emanuel@gmail.com',
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
            'phone' => encrypt($headofsecurityphone),
            'phone_hash' => hash_hmac('sha256', $headofsecurityphone, config('app.key')),
            'emergency' => encrypt($headofsecurityemergency),
            'emergency_hash' => hash_hmac('sha256', $headofsecurityemergency, config('app.key')),
            'gender' => 'male',
            'born_at' => 'Tokyo',
            'birthday' => today(),
            'address' => 'Bali, Indonesia'
        ]);
        $headsatpam = $emanuel->divisionPosition()->create([
            'division_position_id' => $headsecurity->id
        ]);
        $templeteoff = Templete::create([
            'division_work_time_id' => $offsecurity->id,
            'user_id' => $emanuel->id,
            'name' => 'Off Day'
        ]);
        $templeteshift1 = Templete::create([
            'division_work_time_id' => $worksecurity->id,
            'user_id' => $emanuel->id,
            'name' => 'Shift 1'
        ]);
        $templeteshift2 = Templete::create([
            'division_work_time_id' => $worksecurity->id,
            'user_id' => $emanuel->id,
            'name' => 'Shift 2'
        ]);
        $templeteshift3 = Templete::create([
            'division_work_time_id' => $worksecurity->id,
            'user_id' => $emanuel->id,
            'name' => 'Shift 3'
        ]);
        $templeteshift1->templetetime()->create([
            'time_id' => $shift1->id
        ]);
        $templeteshift2->templetetime()->create([
            'time_id' => $shift2->id
        ]);
        $templeteshift3->templetetime()->create([
            'time_id' => $shift3->id
        ]);
        //STAFF SATPAM 1
        $staffofsecurity1nik = '5552369855544125';
        $staffofsecurity1phone = '5566698887';
        $staffofsecurity1emergency = '0101235654';
        $indra = User::create([
            'name' => 'Staff of Security 1',
            'nik' => encrypt($staffofsecurity1nik),
            'nik_hash' => hash_hmac('sha256', $staffofsecurity1nik, config('app.key')),
            'username' => 'STAFFOFSECURITY001',
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
            'phone' => encrypt($staffofsecurity1phone),
            'phone_hash' => hash_hmac('sha256', $staffofsecurity1phone, config('app.key')),
            'emergency' => encrypt($staffofsecurity1emergency),
            'emergency_hash' => hash_hmac('sha256', $staffofsecurity1emergency, config('app.key')),
            'gender' => 'male',
            'born_at' => 'Surabaya',
            'birthday' => today(),
            'address' => 'Pal Merah'
        ]);
        $staffsatpam = $indra->divisionPosition()->create([
            'division_position_id' => $staffsecurity->id
        ]);
        Templete::create([
            'division_work_time_id' => $offsecurity->id,
            'user_id' => $indra->id,
            'name' => 'Off Day'
        ]);
        $templeteshift1indra = Templete::create([
            'division_work_time_id' => $worksecurity->id,
            'user_id' => $indra->id,
            'name' => 'Shift 1'
        ]);
        $templeteshift2indra = Templete::create([
            'division_work_time_id' => $worksecurity->id,
            'user_id' => $indra->id,
            'name' => 'Shift 2'
        ]);
        $templeteshift3indra = Templete::create([
            'division_work_time_id' => $worksecurity->id,
            'user_id' => $indra->id,
            'name' => 'Shift 3'
        ]);
        $templeteshift1indra->templetetime()->create([
            'time_id' => $shift1->id
        ]);
        $templeteshift2indra->templetetime()->create([
            'time_id' => $shift2->id
        ]);
        $templeteshift3indra->templetetime()->create([
            'time_id' => $shift3->id
        ]);
        //STAFF SATPAM 2
        $staffofsecurity2nik = '8541124523656895';
        $staffofsecurity2phone = '4121245212';
        $staffofsecurity2emergency = '4121245215';
        $indra = User::create([
            'name' => 'Staff of Security 2',
            'nik' => encrypt($staffofsecurity2nik),
            'nik_hash' => hash_hmac('sha256', $staffofsecurity2nik, config('app.key')),
            'username' => 'STAFFOFSECURITY002',
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
            'phone' => encrypt($staffofsecurity2phone),
            'phone_hash' => hash_hmac('sha256', $staffofsecurity2phone, config('app.key')),
            'emergency' => encrypt($staffofsecurity2emergency),
            'emergency_hash' => hash_hmac('sha256', $staffofsecurity2emergency, config('app.key')),
            'gender' => 'male',
            'born_at' => 'Manila',
            'birthday' => today(),
            'address' => 'Bali, Indonesia'
        ]);
        $staffsatpam = $indra->divisionPosition()->create([
            'division_position_id' => $staffsecurity->id
        ]);
        Templete::create([
            'division_work_time_id' => $offsecurity->id,
            'user_id' => $indra->id,
            'name' => 'Off Day'
        ]);
        $templeteshift1indra = Templete::create([
            'division_work_time_id' => $worksecurity->id,
            'user_id' => $indra->id,
            'name' => 'Shift 1'
        ]);
        $templeteshift2indra = Templete::create([
            'division_work_time_id' => $worksecurity->id,
            'user_id' => $indra->id,
            'name' => 'Shift 2'
        ]);
        $templeteshift3indra = Templete::create([
            'division_work_time_id' => $worksecurity->id,
            'user_id' => $indra->id,
            'name' => 'Shift 3'
        ]);
        $templeteshift1indra->templetetime()->create([
            'time_id' => $shift1->id
        ]);
        $templeteshift2indra->templetetime()->create([
            'time_id' => $shift2->id
        ]);
        $templeteshift3indra->templetetime()->create([
            'time_id' => $shift3->id
        ]);
        //STAFF SATPAM 3
        $staffofsecurity3nik = '1071021408890138';
        $staffofsecurity3phone = '4121240212';
        $staffofsecurity3emergency = '4021245215';
        $indra = User::create([
            'name' => 'Staff of Security 3',
            'nik' => encrypt($staffofsecurity3nik),
            'nik_hash' => hash_hmac('sha256', $staffofsecurity3nik, config('app.key')),
            'username' => 'STAFFOFSECURITY003',
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
            'phone' => encrypt($staffofsecurity3phone),
            'phone_hash' => hash_hmac('sha256', $staffofsecurity3phone, config('app.key')),
            'emergency' => encrypt($staffofsecurity3emergency),
            'emergency_hash' => hash_hmac('sha256', $staffofsecurity3emergency, config('app.key')),
            'gender' => 'male',
            'born_at' => 'Manila',
            'birthday' => today(),
            'address' => 'Bali, Indonesia'
        ]);
        $staffsatpam = $indra->divisionPosition()->create([
            'division_position_id' => $staffsecurity->id
        ]);
        Templete::create([
            'division_work_time_id' => $offsecurity->id,
            'user_id' => $indra->id,
            'name' => 'Off Day'
        ]);
        $templeteshift1indra = Templete::create([
            'division_work_time_id' => $worksecurity->id,
            'user_id' => $indra->id,
            'name' => 'Shift 1'
        ]);
        $templeteshift2indra = Templete::create([
            'division_work_time_id' => $worksecurity->id,
            'user_id' => $indra->id,
            'name' => 'Shift 2'
        ]);
        $templeteshift3indra = Templete::create([
            'division_work_time_id' => $worksecurity->id,
            'user_id' => $indra->id,
            'name' => 'Shift 3'
        ]);
        $templeteshift1indra->templetetime()->create([
            'time_id' => $shift1->id
        ]);
        $templeteshift2indra->templetetime()->create([
            'time_id' => $shift2->id
        ]);
        $templeteshift3indra->templetetime()->create([
            'time_id' => $shift3->id
        ]);
        //STAFF SATPAM 4
        $staffofsecurity4nik = '1212220120211452';
        $staffofsecurity4phone = '9595966656';
        $staffofsecurity4emergency = '7454124589';
        $indra = User::create([
            'name' => 'Staff of Security 4',
            'nik' => encrypt($staffofsecurity4nik),
            'nik_hash' => hash_hmac('sha256', $staffofsecurity4nik, config('app.key')),
            'username' => 'STAFFOFSECURITY004',
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
            'phone' => encrypt($staffofsecurity4phone),
            'phone_hash' => hash_hmac('sha256', $staffofsecurity4phone, config('app.key')),
            'emergency' => encrypt($staffofsecurity4emergency),
            'emergency_hash' => hash_hmac('sha256', $staffofsecurity4emergency, config('app.key')),
            'gender' => 'male',
            'born_at' => 'Manila',
            'birthday' => today(),
            'address' => 'Bali, Indonesia'
        ]);
        $staffsatpam = $indra->divisionPosition()->create([
            'division_position_id' => $staffsecurity->id
        ]);
        Templete::create([
            'division_work_time_id' => $offsecurity->id,
            'user_id' => $indra->id,
            'name' => 'Off Day'
        ]);
        $templeteshift1indra = Templete::create([
            'division_work_time_id' => $worksecurity->id,
            'user_id' => $indra->id,
            'name' => 'Shift 1'
        ]);
        $templeteshift2indra = Templete::create([
            'division_work_time_id' => $worksecurity->id,
            'user_id' => $indra->id,
            'name' => 'Shift 2'
        ]);
        $templeteshift3indra = Templete::create([
            'division_work_time_id' => $worksecurity->id,
            'user_id' => $indra->id,
            'name' => 'Shift 3'
        ]);
        $templeteshift1indra->templetetime()->create([
            'time_id' => $shift1->id
        ]);
        $templeteshift2indra->templetetime()->create([
            'time_id' => $shift2->id
        ]);
        $templeteshift3indra->templetetime()->create([
            'time_id' => $shift3->id
        ]);

        //FACILITY
        //HEAD
        $headoffacilitynik = '787454511145258';
        $headoffacilityphone = '7874545895';
        $headoffacilityemergency = '854566589';
        $cika = User::create([
            'name' => 'Head of Facility',
            'nik' => encrypt($headoffacilitynik),
            'nik_hash' => hash_hmac('sha256', $headoffacilitynik, config('app.key')),
            'username' => 'HEADOFFACILITY001',
            'email' => 'headfacility@gmail.com',
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
            'phone' => encrypt($headoffacilityphone),
            'phone_hash' => hash_hmac('sha256', $headoffacilityphone, config('app.key')),
            'emergency' => encrypt($headoffacilityemergency),
            'emergency_hash' => hash_hmac('sha256', $headoffacilityemergency, config('app.key')),
            'gender' => 'male',
            'born_at' => 'Tokyo',
            'birthday' => today(),
            'address' => 'Bali, Indonesia'
        ]);
        $headfaslity = $cika->divisionPosition()->create([
            'division_position_id' => $headfacility->id
        ]);
        $templeteoff = Templete::create([
            'division_work_time_id' => $offawf->id,
            'user_id' => $cika->id,
            'name' => 'Off Day'
        ]);
        $templetemorning = Templete::create([
            'division_work_time_id' => $workawf->id,
            'user_id' => $cika->id,
            'name' => 'Full Time Morning'
        ]);
        $templeteafternoon = Templete::create([
            'division_work_time_id' => $workawf->id,
            'user_id' => $cika->id,
            'name' => 'Full Time Afternoon'
        ]);
        $templetemorning->templetetime()->create([
            'time_id' => $morning->id
        ]);
        $templeteafternoon->templetetime()->create([
            'time_id' => $afternoon->id
        ]);
        //ENGINERNG 1
        $engineering1nik = '1271034506880021';
        $engineering1phone = '0896340721';
        $engineering1emergency = '0821576938';
        $cika = User::create([
            'name' => 'ENGINEERING 1',
            'nik' => encrypt($engineering1nik),
            'nik_hash' => hash_hmac('sha256', $engineering1nik, config('app.key')),
            'username' => 'ENGINEERING001',
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
            'phone' => encrypt($engineering1phone),
            'phone_hash' => hash_hmac('sha256', $engineering1phone, config('app.key')),
            'emergency' => encrypt($engineering1emergency),
            'emergency_hash' => hash_hmac('sha256', $engineering1emergency, config('app.key')),
            'gender' => 'male',
            'born_at' => 'Tokyo',
            'birthday' => today(),
            'address' => 'Bali, Indonesia'
        ]);
        $headfaslity = $cika->divisionPosition()->create([
            'division_position_id' => $engineering->id
        ]);
        $templeteoff = Templete::create([
            'division_work_time_id' => $offawf->id,
            'user_id' => $cika->id,
            'name' => 'Off Day'
        ]);
        $templetemorning = Templete::create([
            'division_work_time_id' => $workawf->id,
            'user_id' => $cika->id,
            'name' => 'Full Time Morning'
        ]);
        $templeteafternoon = Templete::create([
            'division_work_time_id' => $workawf->id,
            'user_id' => $cika->id,
            'name' => 'Full Time Afternoon'
        ]);
        $templetemorning->templetetime()->create([
            'time_id' => $morning->id
        ]);
        $templeteafternoon->templetetime()->create([
            'time_id' => $afternoon->id
        ]);
        //ENGINERNG 2
        $engineering2nik = '6471025309930082';
        $engineering2phone = '0813904627';
        $engineering2emergency = '0856127380';
        $cika = User::create([
            'name' => 'ENGINEERING 2',
            'nik' => encrypt($engineering2nik),
            'nik_hash' => hash_hmac('sha256', $engineering2nik, config('app.key')),
            'username' => 'ENGINEERING002',
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
            'phone' => encrypt($engineering2phone),
            'phone_hash' => hash_hmac('sha256', $engineering2phone, config('app.key')),
            'emergency' => encrypt($engineering2emergency),
            'emergency_hash' => hash_hmac('sha256', $engineering2emergency, config('app.key')),
            'gender' => 'male',
            'born_at' => 'Tokyo',
            'birthday' => today(),
            'address' => 'Bali, Indonesia'
        ]);
        $headfaslity = $cika->divisionPosition()->create([
            'division_position_id' => $engineering->id
        ]);
        $templeteoff = Templete::create([
            'division_work_time_id' => $offawf->id,
            'user_id' => $cika->id,
            'name' => 'Off Day'
        ]);
        $templetemorning = Templete::create([
            'division_work_time_id' => $workawf->id,
            'user_id' => $cika->id,
            'name' => 'Full Time Morning'
        ]);
        $templeteafternoon = Templete::create([
            'division_work_time_id' => $workawf->id,
            'user_id' => $cika->id,
            'name' => 'Full Time Afternoon'
        ]);
        $templetemorning->templetetime()->create([
            'time_id' => $morning->id
        ]);
        $templeteafternoon->templetetime()->create([
            'time_id' => $afternoon->id
        ]);
        //ENGINERNG 3
        $engineering3nik = '3515033010020091';
        $engineering3phone = '0819307526';
        $engineering3emergency = '0877684120';
        $cika = User::create([
            'name' => 'ENGINEERING 3',
            'nik' => encrypt($engineering3nik),
            'nik_hash' => hash_hmac('sha256', $engineering3nik, config('app.key')),
            'username' => 'ENGINEERING003',
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
            'phone' => encrypt($engineering3phone),
            'phone_hash' => hash_hmac('sha256', $engineering3phone, config('app.key')),
            'emergency' => encrypt($engineering3emergency),
            'emergency_hash' => hash_hmac('sha256', $engineering3emergency, config('app.key')),
            'gender' => 'male',
            'born_at' => 'Tokyo',
            'birthday' => today(),
            'address' => 'Bali, Indonesia'
        ]);
        $headfaslity = $cika->divisionPosition()->create([
            'division_position_id' => $engineering->id
        ]);
        $templeteoff = Templete::create([
            'division_work_time_id' => $offawf->id,
            'user_id' => $cika->id,
            'name' => 'Off Day'
        ]);
        $templetemorning = Templete::create([
            'division_work_time_id' => $workawf->id,
            'user_id' => $cika->id,
            'name' => 'Full Time Morning'
        ]);
        $templeteafternoon = Templete::create([
            'division_work_time_id' => $workawf->id,
            'user_id' => $cika->id,
            'name' => 'Full Time Afternoon'
        ]);
        $templetemorning->templetetime()->create([
            'time_id' => $morning->id
        ]);
        $templeteafternoon->templetetime()->create([
            'time_id' => $afternoon->id
        ]);
        //ENGINERNG 4
        $engineering4nik = '3374062912010149';
        $engineering4phone = '0852948601';
        $engineering4emergency = '0819307526';
        $cika = User::create([
            'name' => 'ENGINEERING 4',
            'nik' => encrypt($engineering4nik),
            'nik_hash' => hash_hmac('sha256', $engineering4nik, config('app.key')),
            'username' => 'ENGINEERING004',
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
            'phone' => encrypt($engineering4phone),
            'phone_hash' => hash_hmac('sha256', $engineering4phone, config('app.key')),
            'emergency' => encrypt($engineering4emergency),
            'emergency_hash' => hash_hmac('sha256', $engineering4emergency, config('app.key')),
            'gender' => 'male',
            'born_at' => 'Tokyo',
            'birthday' => today(),
            'address' => 'Bali, Indonesia'
        ]);
        $headfaslity = $cika->divisionPosition()->create([
            'division_position_id' => $engineering->id
        ]);
        $templeteoff = Templete::create([
            'division_work_time_id' => $offawf->id,
            'user_id' => $cika->id,
            'name' => 'Off Day'
        ]);
        $templetemorning = Templete::create([
            'division_work_time_id' => $workawf->id,
            'user_id' => $cika->id,
            'name' => 'Full Time Morning'
        ]);
        $templeteafternoon = Templete::create([
            'division_work_time_id' => $workawf->id,
            'user_id' => $cika->id,
            'name' => 'Full Time Afternoon'
        ]);
        $templetemorning->templetetime()->create([
            'time_id' => $morning->id
        ]);
        $templeteafternoon->templetetime()->create([
            'time_id' => $afternoon->id
        ]);
        //CLEANING SERVICE 1
        $cleaningservice1nik = '3173011805860167';
        $cleaningservice1phone = '0813420987';
        $cleaningservice1emergency = '0896573012';
        $cika = User::create([
            'name' => 'CLEANING SERVICE 1',
            'nik' => encrypt($cleaningservice1nik),
            'nik_hash' => hash_hmac('sha256', $cleaningservice1nik, config('app.key')),
            'username' => 'CLEANINGSERVICE001',
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
            'phone' => encrypt($cleaningservice1phone),
            'phone_hash' => hash_hmac('sha256', $cleaningservice1phone, config('app.key')),
            'emergency' => encrypt($cleaningservice1emergency),
            'emergency_hash' => hash_hmac('sha256', $cleaningservice1emergency, config('app.key')),
            'gender' => 'male',
            'born_at' => 'Tokyo',
            'birthday' => today(),
            'address' => 'Bali, Indonesia'
        ]);
        $headfaslity = $cika->divisionPosition()->create([
            'division_position_id' => $cleaningservice->id
        ]);
        $templeteoff = Templete::create([
            'division_work_time_id' => $offawf->id,
            'user_id' => $cika->id,
            'name' => 'Off Day'
        ]);
        $templetemorning = Templete::create([
            'division_work_time_id' => $workawf->id,
            'user_id' => $cika->id,
            'name' => 'Full Time Morning'
        ]);
        $templeteafternoon = Templete::create([
            'division_work_time_id' => $workawf->id,
            'user_id' => $cika->id,
            'name' => 'Full Time Afternoon'
        ]);
        $templetemorning->templetetime()->create([
            'time_id' => $morning->id
        ]);
        $templeteafternoon->templetetime()->create([
            'time_id' => $afternoon->id
        ]);
        //CLEANING SERVICE 2
        $cleaningservice2nik = '3601057003920126';
        $cleaningservice2phone = '0831459087';
        $cleaningservice2emergency = '0877694120';
        $cika = User::create([
            'name' => 'CLEANING SERVICE 2',
            'nik' => encrypt($cleaningservice2nik),
            'nik_hash' => hash_hmac('sha256', $cleaningservice2nik, config('app.key')),
            'username' => 'CLEANINGSERVICE002',
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
            'phone' => encrypt($cleaningservice2phone),
            'phone_hash' => hash_hmac('sha256', $cleaningservice2phone, config('app.key')),
            'emergency' => encrypt($cleaningservice2emergency),
            'emergency_hash' => hash_hmac('sha256', $cleaningservice2emergency, config('app.key')),
            'gender' => 'male',
            'born_at' => 'Tokyo',
            'birthday' => today(),
            'address' => 'Bali, Indonesia'
        ]);
        $headfaslity = $cika->divisionPosition()->create([
            'division_position_id' => $cleaningservice->id
        ]);
        $templeteoff = Templete::create([
            'division_work_time_id' => $offawf->id,
            'user_id' => $cika->id,
            'name' => 'Off Day'
        ]);
        $templetemorning = Templete::create([
            'division_work_time_id' => $workawf->id,
            'user_id' => $cika->id,
            'name' => 'Full Time Morning'
        ]);
        $templeteafternoon = Templete::create([
            'division_work_time_id' => $workawf->id,
            'user_id' => $cika->id,
            'name' => 'Full Time Afternoon'
        ]);
        $templetemorning->templetetime()->create([
            'time_id' => $morning->id
        ]);
        $templeteafternoon->templetetime()->create([
            'time_id' => $afternoon->id
        ]);
        //CLEANING SERVICE 3
        $cleaningservice3nik = '3374062912014149';
        $cleaningservice3phone = '0613904627';
        $cleaningservice3emergency = '1813904627';
        $cika = User::create([
            'name' => 'CLEANING SERVICE 3',
            'nik' => encrypt($cleaningservice3nik),
            'nik_hash' => hash_hmac('sha256', $cleaningservice3nik, config('app.key')),
            'username' => 'CLEANINGSERVICE003',
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
            'phone' => encrypt($cleaningservice3phone),
            'phone_hash' => hash_hmac('sha256', $cleaningservice3phone, config('app.key')),
            'emergency' => encrypt($cleaningservice3emergency),
            'emergency_hash' => hash_hmac('sha256', $cleaningservice3emergency, config('app.key')),
            'gender' => 'male',
            'born_at' => 'Tokyo',
            'birthday' => today(),
            'address' => 'Bali, Indonesia'
        ]);
        $headfaslity = $cika->divisionPosition()->create([
            'division_position_id' => $cleaningservice->id
        ]);
        $templeteoff = Templete::create([
            'division_work_time_id' => $offawf->id,
            'user_id' => $cika->id,
            'name' => 'Off Day'
        ]);
        $templetemorning = Templete::create([
            'division_work_time_id' => $workawf->id,
            'user_id' => $cika->id,
            'name' => 'Full Time Morning'
        ]);
        $templeteafternoon = Templete::create([
            'division_work_time_id' => $workawf->id,
            'user_id' => $cika->id,
            'name' => 'Full Time Afternoon'
        ]);
        $templetemorning->templetetime()->create([
            'time_id' => $morning->id
        ]);
        $templeteafternoon->templetetime()->create([
            'time_id' => $afternoon->id
        ]);

        //OFFICE
        //HEAD
        $headofofficenik = '778854411235698';
        $headofofficephone = '1120012548';
        $headofofficeemergency = '7778888555';
        $cika = User::create([
            'name' => 'Head of Office',
            'nik' => encrypt($headofofficenik),
            'nik_hash' => hash_hmac('sha256', $headofofficenik, config('app.key')),
            'username' => 'HEADOFOFFICE001',
            'email' => 'accstafbemp@gmail.com',
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
            'phone' => encrypt($headofofficephone),
            'phone_hash' => hash_hmac('sha256', $headofofficephone, config('app.key')),
            'emergency' => encrypt($headofofficeemergency),
            'emergency_hash' => hash_hmac('sha256', $headofofficeemergency, config('app.key')),
            'gender' => 'female',
            'born_at' => 'Bali',
            'birthday' => today(),
            'address' => 'Bali Indonesia'
        ]);
        $cika->divisionPosition()->create([
            'division_position_id' => $headoffice->id
        ]);
        $templeteoff = Templete::create([
            'division_work_time_id' => $offoffice->id,
            'user_id' => $cika->id,
            'name' => 'Off Day'
        ]);
        $templetemorning = Templete::create([
            'division_work_time_id' => $workoffice->id,
            'user_id' => $cika->id,
            'name' => 'Morning'
        ]);
        $templeteaternoon = Templete::create([
            'division_work_time_id' => $workoffice->id,
            'user_id' => $cika->id,
            'name' => 'Afternoon'
        ]);
        $templetemorning->templetetime()->create([
            'time_id' => $morning->id
        ]);
        $templeteaternoon->templetetime()->create([
            'time_id' => $afternoon->id
        ]);
        //HRD
        $adminhrdnik = '7878787898789878';
        $adminhrdphone = '8525896545';
        $adminhrdemergency = '7845698632';
        $cika = User::create([
            'name' => 'Admin HRD',
            'nik' => encrypt($adminhrdnik),
            'nik_hash' => hash_hmac('sha256', $adminhrdnik, config('app.key')),
            'username' => 'ADMINHRD001',
            'email' => 'hr.baliexoticmarinepark@gmail.com',
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
            'phone' => encrypt($adminhrdphone),
            'phone_hash' => hash_hmac('sha256', $adminhrdphone, config('app.key')),
            'emergency' => encrypt($adminhrdemergency),
            'emergency_hash' => hash_hmac('sha256', $adminhrdemergency, config('app.key')),
            'gender' => 'female',
            'born_at' => 'Bali',
            'birthday' => today(),
            'address' => 'Bali Indonesia'
        ]);
        $hr = $cika->divisionPosition()->create([
            'division_position_id' => $hrd->id
        ]);
        $templeteoff = Templete::create([
            'division_work_time_id' => $offoffice->id,
            'user_id' => $cika->id,
            'name' => 'Off Day'
        ]);
        $templetemorning = Templete::create([
            'division_work_time_id' => $workoffice->id,
            'user_id' => $cika->id,
            'name' => 'Morning'
        ]);
        $templeteaternoon = Templete::create([
            'division_work_time_id' => $workoffice->id,
            'user_id' => $cika->id,
            'name' => 'Afternoon'
        ]);
        $templetemorning->templetetime()->create([
            'time_id' => $morning->id
        ]);
        $templeteaternoon->templetetime()->create([
            'time_id' => $afternoon->id
        ]);
        //INVENTORY
        $admininventorynik = '4445552212457856';
        $admininventoryphone = '7888774583';
        $admininventoryemergency = '7411110000';
        $cika = User::create([
            'name' => 'Admin Inventory',
            'nik' => encrypt($admininventorynik),
            'nik_hash' => hash_hmac('sha256', $admininventorynik, config('app.key')),
            'username' => 'ADMININVENTORY001',
            'email' => 'abemp521@gmail.com',
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
            'phone' => encrypt($admininventoryphone),
            'phone_hash' => hash_hmac('sha256', $admininventoryphone, config('app.key')),
            'emergency' => encrypt($admininventoryemergency),
            'emergency_hash' => hash_hmac('sha256', $admininventoryemergency, config('app.key')),
            'gender' => 'female',
            'born_at' => 'Bali',
            'birthday' => today(),
            'address' => 'Bali Indonesia'
        ]);
        $cika->divisionPosition()->create([
            'division_position_id' => $inventory->id
        ]);
        $templeteoff = Templete::create([
            'division_work_time_id' => $offoffice->id,
            'user_id' => $cika->id,
            'name' => 'Off Day'
        ]);
        $templetemorning = Templete::create([
            'division_work_time_id' => $workoffice->id,
            'user_id' => $cika->id,
            'name' => 'Morning'
        ]);
        $templeteaternoon = Templete::create([
            'division_work_time_id' => $workoffice->id,
            'user_id' => $cika->id,
            'name' => 'Afternoon'
        ]);
        $templetemorning->templetetime()->create([
            'time_id' => $morning->id
        ]);
        $templeteaternoon->templetetime()->create([
            'time_id' => $afternoon->id
        ]);
        //ACCOUNTING
        $accountingnik = '412222512222201';
        $accountingphone = '7787856985';
        $accountingemergency = '4441124568';
        $cika = User::create([
            'name' => 'Accounting',
            'nik' => encrypt($accountingnik),
            'nik_hash' => hash_hmac('sha256', $accountingnik, config('app.key')),
            'username' => 'ACCOUNTING001',
            'email' => 'bempacct@gmail.com',
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
            'phone' => encrypt($accountingphone),
            'phone_hash' => hash_hmac('sha256', $accountingphone, config('app.key')),
            'emergency' => encrypt($accountingemergency),
            'emergency_hash' => hash_hmac('sha256', $accountingemergency, config('app.key')),
            'gender' => 'female',
            'born_at' => 'Bali',
            'birthday' => today(),
            'address' => 'Bali Indonesia'
        ]);
        $cika->divisionPosition()->create([
            'division_position_id' => $accounting->id
        ]);
        $templeteoff = Templete::create([
            'division_work_time_id' => $offoffice->id,
            'user_id' => $cika->id,
            'name' => 'Off Day'
        ]);
        $templetemorning = Templete::create([
            'division_work_time_id' => $workoffice->id,
            'user_id' => $cika->id,
            'name' => 'Morning'
        ]);
        $templeteaternoon = Templete::create([
            'division_work_time_id' => $workoffice->id,
            'user_id' => $cika->id,
            'name' => 'Afternoon'
        ]);
        $templetemorning->templetetime()->create([
            'time_id' => $morning->id
        ]);
        $templeteaternoon->templetetime()->create([
            'time_id' => $afternoon->id
        ]);
        //RECEIVABLE
        $receivablenik = '7878896587454578';
        $receivablephone = '1114445452';
        $receivableemergency = '6698555212';
        $cika = User::create([
            'name' => 'Receivable',
            'nik' => encrypt($receivablenik),
            'nik_hash' => hash_hmac('sha256', $receivablenik, config('app.key')),
            'username' => 'RECEIVABLE001',
            'email' => 'officebemp@gmail.com',
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
            'phone' => encrypt($receivablephone),
            'phone_hash' => hash_hmac('sha256', $receivablephone, config('app.key')),
            'emergency' => encrypt($receivableemergency),
            'emergency_hash' => hash_hmac('sha256', $receivableemergency, config('app.key')),
            'gender' => 'female',
            'born_at' => 'Bali',
            'birthday' => today(),
            'address' => 'Bali Indonesia'
        ]);
        $cika->divisionPosition()->create([
            'division_position_id' => $receivable->id
        ]);
        $templeteoff = Templete::create([
            'division_work_time_id' => $offoffice->id,
            'user_id' => $cika->id,
            'name' => 'Off Day'
        ]);
        $templetemorning = Templete::create([
            'division_work_time_id' => $workoffice->id,
            'user_id' => $cika->id,
            'name' => 'Morning'
        ]);
        $templeteaternoon = Templete::create([
            'division_work_time_id' => $workoffice->id,
            'user_id' => $cika->id,
            'name' => 'Afternoon'
        ]);
        $templetemorning->templetetime()->create([
            'time_id' => $morning->id
        ]);
        $templeteaternoon->templetetime()->create([
            'time_id' => $afternoon->id
        ]);

        //GUEST EXPERIENCE & EDUCATION
        //HEAD
        $headofhostnik = '7778544669999991';
        $headofhostphone = '9990000212';
        $headofhostemergency = '0001221021';
        $cika = User::create([
            'name' => 'Head of Host',
            'nik' => encrypt($headofhostnik),
            'nik_hash' => hash_hmac('sha256', $headofhostnik, config('app.key')),
            'username' => 'HEADOFHOST001',
            'email' => 'headhost123@gmail.com',
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
            'phone' => encrypt($headofhostphone),
            'phone_hash' => hash_hmac('sha256', $headofhostphone, config('app.key')),
            'emergency' => encrypt($headofhostemergency),
            'emergency_hash' => hash_hmac('sha256', $headofhostemergency, config('app.key')),
            'gender' => 'female',
            'born_at' => 'Bali',
            'birthday' => today(),
            'address' => 'Bali Indonesia'
        ]);
        $cika->divisionPosition()->create([
            'division_position_id' => $headged->id
        ]);
        $templeteoff = Templete::create([
            'division_work_time_id' => $offawf->id,
            'user_id' => $cika->id,
            'name' => 'Off Day'
        ]);
        $templetemorning = Templete::create([
            'division_work_time_id' => $workawf->id,
            'user_id' => $cika->id,
            'name' => 'Full Time Morning'
        ]);
        $templeteafternoon = Templete::create([
            'division_work_time_id' => $workawf->id,
            'user_id' => $cika->id,
            'name' => 'Full Time Afternoon'
        ]);
        $templetemorning->templetetime()->create([
            'time_id' => $morning->id
        ]);
        $templeteafternoon->templetetime()->create([
            'time_id' => $afternoon->id
        ]);
        //STAFF 1
        $staffofhost1nik = '0202021356235689';
        $staffofhost1phone = '8585654525';
        $staffofhost1emergency = '2021222459';
        $cika = User::create([
            'name' => 'Staff of Host 1',
            'nik' => encrypt($staffofhost1nik),
            'nik_hash' => hash_hmac('sha256', $staffofhost1nik, config('app.key')),
            'username' => 'STAFFOFHOST001',
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
            'phone' => encrypt($staffofhost1phone),
            'phone_hash' => hash_hmac('sha256', $staffofhost1phone, config('app.key')),
            'emergency' => encrypt($staffofhost1emergency),
            'emergency_hash' => hash_hmac('sha256', $staffofhost1emergency, config('app.key')),
            'gender' => 'female',
            'born_at' => 'Bali',
            'birthday' => today(),
            'address' => 'Bali Indonesia'
        ]);
        $cika->divisionPosition()->create([
            'division_position_id' => $staffged->id
        ]);
        $templeteoff = Templete::create([
            'division_work_time_id' => $offawf->id,
            'user_id' => $cika->id,
            'name' => 'Off Day'
        ]);
        $templetemorning = Templete::create([
            'division_work_time_id' => $workawf->id,
            'user_id' => $cika->id,
            'name' => 'Full Time Morning'
        ]);
        $templeteafternoon = Templete::create([
            'division_work_time_id' => $workawf->id,
            'user_id' => $cika->id,
            'name' => 'Full Time Afternoon'
        ]);
        $templetemorning->templetetime()->create([
            'time_id' => $morning->id
        ]);
        $templeteafternoon->templetetime()->create([
            'time_id' => $afternoon->id
        ]);
        //STAFF 2
        $staffofhost2nik = '6666330000012028';
        $staffofhost2phone = '9996665585';
        $staffofhost2emergency = '1515199650';
        $cika = User::create([
            'name' => 'Staff of Host 2',
            'nik' => encrypt($staffofhost2nik),
            'nik_hash' => hash_hmac('sha256', $staffofhost2nik, config('app.key')),
            'username' => 'STAFFOFHOST002',
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
            'phone' => encrypt($staffofhost2phone),
            'phone_hash' => hash_hmac('sha256', $staffofhost2phone, config('app.key')),
            'emergency' => encrypt($staffofhost2emergency),
            'emergency_hash' => hash_hmac('sha256', $staffofhost2emergency, config('app.key')),
            'gender' => 'female',
            'born_at' => 'Bali',
            'birthday' => today(),
            'address' => 'Bali Indonesia'
        ]);
        $cika->divisionPosition()->create([
            'division_position_id' => $staffged->id
        ]);
        $templeteoff = Templete::create([
            'division_work_time_id' => $offawf->id,
            'user_id' => $cika->id,
            'name' => 'Off Day'
        ]);
        $templetemorning = Templete::create([
            'division_work_time_id' => $workawf->id,
            'user_id' => $cika->id,
            'name' => 'Full Time Morning'
        ]);
        $templeteafternoon = Templete::create([
            'division_work_time_id' => $workawf->id,
            'user_id' => $cika->id,
            'name' => 'Full Time Afternoon'
        ]);
        $templetemorning->templetetime()->create([
            'time_id' => $morning->id
        ]);
        $templeteafternoon->templetetime()->create([
            'time_id' => $afternoon->id
        ]);
        //STAFF 3
        $staffofhost3nik = '0000000008000007';
        $staffofhost3phone = '8552100019';
        $staffofhost3emergency = '9655412000';
        $cika = User::create([
            'name' => 'Staff of Host 3',
            'nik' => encrypt($staffofhost3nik),
            'nik_hash' => hash_hmac('sha256', $staffofhost3nik, config('app.key')),
            'username' => 'STAFFOFHOST003',
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
            'phone' => encrypt($staffofhost3phone),
            'phone_hash' => hash_hmac('sha256', $staffofhost3phone, config('app.key')),
            'emergency' => encrypt($staffofhost3emergency),
            'emergency_hash' => hash_hmac('sha256', $staffofhost3emergency, config('app.key')),
            'gender' => 'female',
            'born_at' => 'Bali',
            'birthday' => today(),
            'address' => 'Bali Indonesia'
        ]);
        $cika->divisionPosition()->create([
            'division_position_id' => $staffged->id
        ]);
        $templeteoff = Templete::create([
            'division_work_time_id' => $offawf->id,
            'user_id' => $cika->id,
            'name' => 'Off Day'
        ]);
        $templetemorning = Templete::create([
            'division_work_time_id' => $workawf->id,
            'user_id' => $cika->id,
            'name' => 'Full Time Morning'
        ]);
        $templeteafternoon = Templete::create([
            'division_work_time_id' => $workawf->id,
            'user_id' => $cika->id,
            'name' => 'Full Time Afternoon'
        ]);
        $templetemorning->templetetime()->create([
            'time_id' => $morning->id
        ]);
        $templeteafternoon->templetetime()->create([
            'time_id' => $afternoon->id
        ]);
        //STAFF 4
        $staffofhost4nik = '1111111171111129';
        $staffofhost4phone = '1110002321';
        $staffofhost4emergency = '1917541239';
        $cika = User::create([
            'name' => 'Staff of Host 4',
            'nik' => encrypt($staffofhost4nik),
            'nik_hash' => hash_hmac('sha256', $staffofhost4nik, config('app.key')),
            'username' => 'STAFFOFHOST004',
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
            'phone' => encrypt($staffofhost4phone),
            'phone_hash' => hash_hmac('sha256', $staffofhost4phone, config('app.key')),
            'emergency' => encrypt($staffofhost4emergency),
            'emergency_hash' => hash_hmac('sha256', $staffofhost4emergency, config('app.key')),
            'gender' => 'female',
            'born_at' => 'Bali',
            'birthday' => today(),
            'address' => 'Bali Indonesia'
        ]);
        $cika->divisionPosition()->create([
            'division_position_id' => $staffged->id
        ]);
        $templeteoff = Templete::create([
            'division_work_time_id' => $offawf->id,
            'user_id' => $cika->id,
            'name' => 'Off Day'
        ]);
        $templetemorning = Templete::create([
            'division_work_time_id' => $workawf->id,
            'user_id' => $cika->id,
            'name' => 'Full Time Morning'
        ]);
        $templeteafternoon = Templete::create([
            'division_work_time_id' => $workawf->id,
            'user_id' => $cika->id,
            'name' => 'Full Time Afternoon'
        ]);
        $templetemorning->templetetime()->create([
            'time_id' => $morning->id
        ]);
        $templeteafternoon->templetetime()->create([
            'time_id' => $afternoon->id
        ]);

        Product::create([
            'name' => 'USB EXCLUSIVE',
            'slug' => 'usb-exclusive',
            'price' => 600000
        ]);
        Product::create([
            'name' => 'SAND FRAME',
            'slug' => 'sand-frame',
            'price' => 95000
        ]);
        Product::create([
            'name' => 'PAPER FRAME',
            'slug' => 'paper-frame',
            'price' => 55000
        ]);
        Product::create([
            'name' => 'CUSTOM KEY CHAIN',
            'slug' => 'custom-key-chain',
            'price' => 50000
        ]);
        Product::create([
            'name' => 'SOFT FILE ALL PHOTOS',
            'slug' => 'soft-file-all-photos',
            'price' => 600000
        ]);

        Reason::create([
            'name' => 'Izin Off',
            'slug' => 'izin-off',
            'involving' => false
        ]);
        Reason::create([
            'name' => 'Izin Sakit',
            'slug' => 'izin-sakit',
            'involving' => false
        ]);
        Reason::create([
            'name' => 'Izin Cuti',
            'slug' => 'izin-cuti',
            'involving' => false
        ]);
        Reason::create([
            'name' => 'Tukar Shift',
            'slug' => 'tukar-shift',
            'involving' => true
        ]);
        Reason::create([
            'name' => 'Tanpa Izin',
            'slug' => 'tanpa-izin',
            'involving' => false
        ]);
    }
}
