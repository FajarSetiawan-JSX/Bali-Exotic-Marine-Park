<?php

use App\Http\Controllers\DailySecurityRoutingController;
use App\Http\Controllers\GeneralRoutingController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RoutingController;
use App\Http\Controllers\SpecificRoutingController;
use Illuminate\Support\Facades\Route;


Route::get('/', [RoutingController::class, 'home'])->name('home');

Route::middleware(['auth', 'verified', 'super_admin_page', 'throttle:web'])->group(function () {
    Route::get('/user', [RoutingController::class, 'user'])->name('super.admin.user');
    Route::get('/contracts', [RoutingController::class, 'contract'])->name('super.admin.contract');
    Route::get('/areas', [RoutingController::class, 'area'])->name('super.admin.area');
    Route::get('/suppliers', [RoutingController::class, 'supplier'])->name('super.admin.supplier');
    Route::get('/methodes', [RoutingController::class, 'methode'])->name('super.admin.booking.methode');
    Route::get('/pools', [RoutingController::class, 'pool'])->name('super.admin.pool');
    Route::get('/division', [RoutingController::class, 'division'])->name('super.admin.division');
    Route::get('/spvassign', [RoutingController::class, 'spvassign'])->name('super.admin.attachment');
    Route::get('/work-type', [RoutingController::class, 'worktype'])->name('super.admin.work');
    Route::get('/questions', [RoutingController::class, 'question'])->name('super.admin.question');
    Route::get('/mammals', [RoutingController::class, 'mamal'])->name('super.admin.mamal');
    Route::get('/programs', [RoutingController::class, 'program'])->name('super.admin.program');
    Route::get('/programavailable', [RoutingController::class, 'programavailable'])->name('super.admin.program.category');
    Route::get('/web', [RoutingController::class, 'web'])->name('super.admin.permision.web');
    Route::get('/api', [RoutingController::class, 'api'])->name('super.admin.permission.api');
    Route::get('/division/{slug}', [RoutingController::class, 'position'])->name('super.admin.division.position');
    Route::get('/divisionposition/web/{slug}', [RoutingController::class, 'divisionpositionpage'])->name('super.admin.divisionposition.page');
    Route::get('/divisionposition/api/{slug}', [RoutingController::class, 'divisionpositionapi'])->name('super.admin.divisionposition.api');
    Route::get('/system', [RoutingController::class, 'system'])->name('super.admin.system');
});

Route::middleware(['auth', 'verified', 'general_page'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::get('/dashboard', [GeneralRoutingController::class, 'dashboard'])->name('dashboard');
    Route::get('/schedule', [GeneralRoutingController::class, 'schedule'])->name('schedule');
    Route::get('/item', [GeneralRoutingController::class, 'item'])->name('item');
    Route::get('/reschedules', [GeneralRoutingController::class, 'reschedules'])->name('reschedules');
    Route::get('/effective', [GeneralRoutingController::class, 'effective'])->name('effective.schedule');
    Route::get('/absences', [GeneralRoutingController::class, 'absences'])->name('absences');
    Route::get('/user/{id}', [GeneralRoutingController::class, 'userDetail'])->name('user.detail');
    Route::get('/user/history/{id}', [GeneralRoutingController::class, 'history'])->name('user.history');
    Route::get('/user/{id}/contract', [GeneralRoutingController::class, 'usercontract'])->name('user.contract');
});

Route::middleware(['auth', 'verified', 'specific_page'])->group(function () {
    Route::get('/daily', [GeneralRoutingController::class, 'dailies'])->name('specific.daily');
    Route::get('/presences', [GeneralRoutingController::class, 'presences'])->name('presences');
    Route::get('/basics', [GeneralRoutingController::class, 'basics'])->name('daily.basic');
    Route::get('/basic/{id}', [GeneralRoutingController::class, 'basic'])->name('daily.basic.detail');
    Route::get('/maintenances', [SpecificRoutingController::class, 'maintenances'])->name('specific.facility.maintenances');
    Route::get('/logistics', [DailySecurityRoutingController::class, 'logistics'])->name('logistics');
    Route::get('/deliveries', [DailySecurityRoutingController::class, 'deliveries'])->name('security.delivery');
    Route::get('/sales', [DailySecurityRoutingController::class, 'sales'])->name('sales');
    Route::get('/consumptions', [SpecificRoutingController::class, 'consumptions'])->name('specific.consumptions');
    Route::get('/healthchecks', [SpecificRoutingController::class, 'healthchecks'])->name('specific.healthchecks');
    Route::get('/waterqualities', [SpecificRoutingController::class, 'waterqualities'])->name('specific.waterqualities');
    Route::get('/poolreports', [SpecificRoutingController::class, 'poolreport'])->name('specific.pool.report');
    Route::get('/poolplan', [SpecificRoutingController::class, 'poolplan'])->name('specific.pool.plan');
    Route::get('/bookings', [SpecificRoutingController::class, 'bookings'])->name('specific.bookings');
    Route::get('/booking/{id}', [SpecificRoutingController::class, 'bookings'])->name('specific.booking.detail');
    Route::get('/patrols', [DailySecurityRoutingController::class, 'patrols'])->name('daily.patrols');
    Route::get('/patrol/{basic}', [DailySecurityRoutingController::class, 'patrol'])->name('daily.patrol.create');
    Route::get('/patrol/edit/{sheet}', [DailySecurityRoutingController::class, 'edit'])->name('daily.patrol.edit');
    Route::get('/patrol/result/{id}', [DailySecurityRoutingController::class, 'patrolpreview'])->name('daily.patrol.preview');
    Route::get('/incidents', [SpecificRoutingController::class, 'incidents'])->name('incidents');
    Route::get('/incident/{basic}', [SpecificRoutingController::class, 'incident'])->name('incident.create');
    Route::get('/incident/edit/{sheet}', [SpecificRoutingController::class, 'incidentedit'])->name('incident.edit');
    Route::get('/incident/result/{id}', [SpecificRoutingController::class, 'incident'])->name('incident.preview');
    Route::get('/controls', [SpecificRoutingController::class, 'controls'])->name('daily.controls');
    Route::get('/control/{basic}', [SpecificRoutingController::class, 'control'])->name('control.create');
    Route::get('/control/edit/{sheet}', [SpecificRoutingController::class, 'controledit'])->name('control.edit');
    Route::get('/control/result/{id}', [SpecificRoutingController::class, 'controls'])->name('control.preview');
    Route::get('/reschedule/{id}', [SpecificRoutingController::class, 'reschedule'])->name('reschedule.create');
    Route::get('/cbc', [SpecificRoutingController::class, 'cbc'])->name('specific.cbc');
    Route::get('/cbc/{basic}', [SpecificRoutingController::class, 'cbccreate'])->name('specific.cbc.create');
    Route::get('/cbc/edit/{id}', [SpecificRoutingController::class, 'cbcedit'])->name('specific.cbc.edit');
    Route::get('/cbc/result/{id}', [SpecificRoutingController::class, 'openingpreview'])->name('specific.cbc.preview');
    Route::get('/chimestry', [SpecificRoutingController::class, 'chimestry'])->name('specific.chimestry');
    Route::get('/chimestry/{basic}', [SpecificRoutingController::class, 'chimestrycreate'])->name('specific.chimestry.create');
    Route::get('/chimestry/edit/{id}', [SpecificRoutingController::class, 'chimestryedit'])->name('specific.chimestry.edit');
    Route::get('/chimestry/result/{id}', [SpecificRoutingController::class, 'openingpreview'])->name('specific.chimestry.preview');
    Route::get('/incident/{basic}', [SpecificRoutingController::class, 'incident'])->name('incident.create');
    Route::get('/visitor', [SpecificRoutingController::class, 'visitor'])->name('security.visitor');
    Route::get('/notifications', [SpecificRoutingController::class, 'notification'])->name('specific.notification');
    Route::get('/mammalreport', [SpecificRoutingController::class, 'mamalreport'])->name('specific.mammal.report');
    Route::get('/diets', [SpecificRoutingController::class, 'diets'])->name('specific.diet');
    Route::get('/orders', [SpecificRoutingController::class, 'order'])->name('specific.purchase.order');
    Route::get('/arrives', [SpecificRoutingController::class, 'arrives'])->name('specific.purchase.order.arrive');
    Route::get('/workorders', [SpecificRoutingController::class, 'workorders'])->name('specific.work.order');
    Route::get('/openinggearcheck', [SpecificRoutingController::class, 'opening'])->name('daily.opening.gear.check');
    Route::get('/openinggearcheck/{basic}', [SpecificRoutingController::class, 'openingcreate'])->name('daily.opening.gear.check.create');
    Route::get('/openinggearcheck/edit/{sheet}', [SpecificRoutingController::class, 'openingedit'])->name('daily.opening.gear.check.edit');
    Route::get('/openinggearcheck/result/{id}', [SpecificRoutingController::class, 'openingpreview'])->name('daily.opening.gear.check.preview');
    Route::get('/closinggearcheck', [SpecificRoutingController::class, 'closing'])->name('daily.closing.gear.check');
    Route::get('/closinggearcheck/{basic}', [SpecificRoutingController::class, 'closingcreate'])->name('daily.closing.gear.check.create');
    Route::get('/closinggearcheck/edit/{sheet}', [SpecificRoutingController::class, 'closingedit'])->name('daily.closing.gear.check.edit');
    Route::get('/closinggearcheck/preview/{id}', [SpecificRoutingController::class, 'closingpreview'])->name('daily.closing.gear.check.preview');
    Route::get('/schedule/{user}/{month}', [SpecificRoutingController::class, 'scheduleCreate'])->name('head.schedule.daily.create');
    Route::get('/assignbookingawf/{basic}', [SpecificRoutingController::class, 'AssignBookingAWF'])->name('specific.assign.booking.awf.create');
    Route::get('/assignbookingmm/{basic}', [SpecificRoutingController::class, 'AssignBookingMM'])->name('specific.assign.booking.mm.create');
    Route::get('/schedule/{user}/{month}/edit', [SpecificRoutingController::class, 'scheduleCreate'])->name('head.schedule.daily.edit');
});

Route::middleware('auth')->group(function () {
    Route::get('/change-password', [ProfileController::class, 'changepassword'])->name('profile.changepassword');
    //Route::patch('/profile/update', [ProfileController::class, 'update'])->name('profile.update');
    //Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
