<?php

namespace App\Http\Controllers;

use App\Models\AnswerSheet;
use App\Models\AssignSupervisor;
use App\Models\BasicInformation;
use App\Models\BloodCheck;
use App\Models\Booking;
use App\Models\BookingAssignAWF;
use App\Models\BookingOrder;
use App\Models\Cbc;
use App\Models\Chimestry;
use App\Models\DietPlan;
use App\Models\Division;
use App\Models\DivisionPosition;
use App\Models\Item;
use App\Models\Mamals;
use App\Models\Month;
use App\Models\Notification;
use App\Models\Program;
use App\Models\PurchaseOrder;
use App\Models\Question;
use App\Models\Schedule;
use App\Models\SheetApproval;
use App\Models\Time;
use App\Models\User;
use App\Models\UserDivisionPosition;
use App\Models\WaterQuality;
use App\Models\WorkOrder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;

class SpecificRoutingController extends Controller
{
    public function scheduleCreate($user, $month)
    {
        $user = User::findOrFail($user);
        $month = Month::with('date')->findOrFail($month);
        $users = User::whereHas('divisionPosition.divisionPosition.division', function ($query) use ($user) {
            $query->where('name', '=', $user->getdivision());
        })->whereDoesntHave('templete.schedule.date.month', function ($query) use ($month) {
            $query->where('id', '=', $month->id);
        })->with(['templete' => function ($query) {
            $query->where('active', '=', true);
        }])->get();
        return Inertia::render('Specific/ScheduleCreate', ['users' => $users, 'month' => $month]);
    }
    public function reschedule($id)
    {
        $schedule = Schedule::where('id', '=', $id)->with(['templete.user', 'templete.templetetime.time', 'date'])->first();
        if (!$schedule) {
            abort(404, 'Schedule not found');
        }
        $users = User::whereHas('divisionPosition.divisionPosition.division', function ($query) use ($schedule) {
            $query->where('name', '=', $schedule->templete->user->getdivision());
        })->where('id', '!=', $schedule->templete->user->id)->get();
        $availables = Schedule::whereHas('date', function ($query) use ($schedule) {
            $query->whereDate('date', '>=', $schedule->date->date);
        })->whereHas('templete.user', function ($query) use ($users) {
            $query->whereIn('id', $users->pluck('id')->toArray());
        })->with(['templete.user', 'templete.templetetime.time', 'date'])->get();
        return Inertia::render('Specific/RescheduleCreate', ['schedule' => $schedule, 'users' => $users, 'availables' => $availables]);
    }
    public function visitor()
    {
        return Inertia::render('Specific/Security/Visitor');
    }
    public function bookings()
    {
        $booking = Booking::with(['basic.date']);
        $today = $booking->whereHas('basic.date', function ($query) {
            $query->where('date', '=', now()->format('Y-m-d'));
        })->count();
        return Inertia::render('Specific/Booking', ['total' => $booking->count(), 'today' => $today]);
    }
    public function incidents()
    {
        $divisions = Division::all();
        $user = Auth::user();
        $sheet = AnswerSheet::whereHas('answer.question.report.report', function ($q) {
            $q->where('name', '=', 'Incident');
        });
        $approve = 0;
        $last = $sheet->latest()->first();
        if ($user->getlevel() == 3) {
            $id = $user->id;
            $sheet = $sheet->whereHas('basicinformation.templete.user', function ($q) use ($id) {
                $q->where('id', '=', $id);
            });
            $last = $sheet->latest()->first();
            if ($user->getrole() == 'Head') {
                $divisi = $user->getdivision();
                $sheets = $sheet->whereHas('answer.question.report.division', function ($q) use ($divisi) {
                    $q->where('name', '=', $divisi);
                })->with('approval')->get();
                foreach ($sheets as $report) {
                    $last = $report->approval()->latest()->first();
                    if ($last && $last->approved == false) {
                        $approve++;
                    }
                }
            }
        }
        $total = $sheet->count();
        $acknowledged = $sheet->where('approved', '=', TRUE)->count();
        return Inertia::render('Specific/Incident', ['divisions' => $divisions, 'total' => $total, 'acknowledged' => $acknowledged, 'last' => $last->created_at ?? null, 'approve' => $approve]);
    }
    public function incident($basic)
    {
        $basic = BasicInformation::where('id', '=', $basic)->with(['date', 'templete'])->first();
        if (!$basic) {
            return Inertia::render('Error', ['status' => '404', 'message' => 'Basic Information not found!']);
        }
        if ($basic->templete->name != 'Shift 3' && $basic->date->date != now()->format('Y-m-d')) {
            return Inertia::render('Error', ['status' => '409', 'message' => 'Create Basic Information first!']);
        }
        $user = User::whereHas('templete.basic', function ($q) use ($basic) {
            $q->where('id', '=', $basic->id);
        })->first();
        $division = Division::where('name', '=', $user->getdivision())->first();
        $questions = Question::whereHas('report.division', function ($q) use ($division) {
            $q->where('id', '=', $division->id);
        })->whereHas('report.report', function ($query) {
            $query->where('name', '=', 'Incident');
        })->orderBy('id', 'asc')->get();
        return Inertia::render('Specific/IncidentCreate', ['basic' => $basic, 'questions' => $questions]);
    }
    public function incidentedit($sheet)
    {
        $sheet = AnswerSheet::where('id', '=', $sheet)->with(['answer.question'])->first();
        if (!$sheet) {
            return abort(404, 'Incident report ID not found!');
        }
        $last = SheetApproval::where('answer_sheet_id', '=', $sheet->id)->latest()->first();
        if ($last?->approve == true || $sheet->approved == true) {
            return abort(409, 'The incident report has been approved. You are not allowed to edit it.');
        }
        $result = $sheet->answer->map(function ($item) {
            return [
                'id' => $item->id,
                'question_id' => $item->question_id,
                'answer' => $item->answer_checklist ?? $item->answer_text,
                'file' => $item->answer_img,
                'file_url' => $item->answer_img ? Storage::url($item->answer_img) : null,
                'date' => $item->created_at,
                'question' => $item->question->question,
                'reference' => $item->question->reference_question_id ?? null,
                'type' => $item->question->type,
                'case' => $item->question->case,
                'required' => $item->question->required_answer
            ];
        });
        return Inertia::render('Specific/IncidentEdit', ['result' => $result, 'sheet' => $sheet->id]);
    }
    public function notification()
    {
        $user = Auth::user();
        $total = Notification::count();
        $datas = DivisionPosition::whereHas('division.level', function ($q) {
            $q->where('level', '!=', 1);
        })->with(['position', 'division']);
        if ($user->getlevel() == 2) {
            $id = AssignSupervisor::where('user_id', '=', $user->id)->pluck('division_id');
            $datas = $datas->whereIn('division_id', $id);
        }
        $datas = $datas->get();
        $positions = [];
        foreach ($datas as $data) {
            if ($data->division->level->level == 3 && $data->position->name == 'Head') {
                $positions[] = $data;
            } elseif ($data->division->level->level == 2) {
                $positions[] = $data;
            } else {
                continue;
            }
        }
        return Inertia::render('Specific/Notification', ['total' => $total, 'positions' => $positions]);
    }
    public function workorders()
    {
        $data = WorkOrder::query();
        $total = $data->count();
        $reject = $data->where('confirm', '=', 'reject')->count();
        $confirm = WorkOrder::where('confirm', '=', 'confirmed')->count();
        $items = Item::all();
        $divisions = Division::all();
        $facilities = UserDivisionPosition::whereHas('divisionPosition.division', function ($q) {
            $q->where('name', '=', 'Facility Care');
        })->with(['user', 'divisionPosition'])->get()->map(function ($item) {
            return [
                'id' => $item->id,
                'name' => $item->user->name,
                'profile' => $item->user->profile ?? null,
                'position' => $item->divisionPosition->name ?? null
            ];
        });
        return Inertia::render('Specific/WorkOrder', ['total' => $total, 'confirm' => $confirm, 'reject' => $reject, 'items' => $items, 'divisions' => $divisions, 'facilities' => $facilities]);
    }
    public function order()
    {
        $user = Auth::user();
        $items = [];
        $purchases = PurchaseOrder::with(['approve.arrive']);
        if ($user->getlevel() == 3) {
            $purchases = $purchases->whereHas('basic.templete.user', function ($q) use ($user) {
                $q->where('id', '=', $user->id);
            });
            $items = Item::whereHas('division', function ($q) use ($user) {
                $q->where('name', '=', $user->getdivision());
            })->get();
        }
        if ($user->getlevel() == 2) {
            $purchases = $purchases->whereHas('spv', function ($q) use ($user) {
                $q->where('id', '=', $user->id);
            });
        }
        $total = (clone $purchases)->count();
        $nominal = (clone $purchases)->sum('nominal');
        $approve = (clone $purchases)->whereHas('latestApprove', fn($q) => $q->where('approved', true))->count();
        $waiting = $total - $approve;
        $arrive = (clone $purchases)->whereHas('approve.arrive')->count();
        return Inertia::render('Specific/Order', ['total' => $total, 'nominal' => $nominal, 'approve' => $approve, 'waiting' => $waiting, 'arrive' => $arrive, 'items' => $items]);
    }
    public function diets()
    {
        $datas = DietPlan::with(['approve'])->get();
        $approve = $datas->filter(function ($item) {
            return $item?->approve()->latest()->first()?->approve === TRUE;
        })->count();
        return Inertia::render('Specific/Diets', ['total' => $datas->count(), 'approve' => $approve]);
    }
    public function mamalreport()
    {
        return Inertia::render('Specific/MammalReport');
    }
    public function poolreport()
    {
        $total = WaterQuality::count();
        return Inertia::render('Specific/PoolReport', ['total' => $total]);
    }
    public function poolplan()
    {
        return Inertia::render('Specific/PoolPlan');
    }
    public function controls()
    {
        $divisions = Division::all();
        $user = Auth::user();
        $sheet = AnswerSheet::whereHas('answer.question.report.report', function ($q) {
            $q->where('name', '=', 'Control');
        });
        $approve = 0;
        $last = $sheet->latest()->first();
        if ($user->getlevel() == 3) {
            $id = $user->id;
            $sheet = $sheet->whereHas('basicinformation.templete.user', function ($q) use ($id) {
                $q->where('id', '=', $id);
            });
            $last = $sheet->latest()->first();
            if ($user->getrole() == 'Head') {
                $divisi = $user->getdivision();
                $sheets = $sheet->whereHas('answer.question.report.division', function ($q) use ($divisi) {
                    $q->where('name', '=', $divisi);
                })->with('approval')->get();
                foreach ($sheets as $report) {
                    $last = $report->approval()->latest()->first();
                    if ($last && $last->approved == false) {
                        $approve++;
                    }
                }
            }
        }
        $total = $sheet->count();
        $acknowledged = $sheet->where('approved', '=', TRUE)->count();
        return Inertia::render('Specific/Controls', ['divisions' => $divisions, 'total' => $total, 'acknowledged' => $acknowledged, 'approve' => $approve]);
    }
    public function control($basic)
    {
        $basic = BasicInformation::where('id', '=', $basic)->with(['date', 'templete'])->first();
        if (!$basic) {
            return Inertia::render('Error', ['status' => '404', 'message' => 'Basic Information not found!']);
        }
        if ($basic->templete->name != 'Shift 3' && $basic->date->date != now()->format('Y-m-d')) {
            return Inertia::render('Error', ['status' => '409', 'message' => 'Create Basic Information first!']);
        }
        $user = User::whereHas('templete.basic', function ($q) use ($basic) {
            $q->where('id', '=', $basic->id);
        })->first();
        $division = Division::where('name', '=', $user->getdivision())->first();
        $questions = Question::whereHas('report.division', function ($q) use ($division) {
            $q->where('id', '=', $division->id);
        })->whereHas('report.report', function ($query) {
            $query->where('name', '=', 'Control');
        })->orderBy('id', 'asc')->get();
        return Inertia::render('Specific/ControlCreate', ['basic' => $basic, 'questions' => $questions]);
    }
    public function controledit($sheet)
    {
        $sheet = AnswerSheet::where('id', '=', $sheet)->with(['answer.question'])->first();
        if (!$sheet) {
            return abort(404, 'Control report ID not found!');
        }
        $last = SheetApproval::where('answer_sheet_id', '=', $sheet->id)->latest()->first();
        if ($last?->approve == true || $sheet->approved == true) {
            return abort(409, 'The control report has been approved. You are not allowed to edit it.');
        }
        $result = $sheet->answer->map(function ($item) {
            return [
                'id' => $item->id,
                'question_id' => $item->question_id,
                'answer' => $item->answer_checklist ?? $item->answer_text,
                'file' => $item->answer_img,
                'file_url' => $item->answer_img ? Storage::url($item->answer_img) : null,
                'date' => $item->created_at,
                'question' => $item->question->question,
                'reference' => $item->question->reference_question_id ?? null,
                'type' => $item->question->type,
                'case' => $item->question->case,
                'required' => $item->question->required_answer
            ];
        });
        return Inertia::render('Specific/ControlEdit', ['result' => $result, 'sheet' => $sheet->id]);
    }
    public function opening()
    {
        $user = Auth::user();
        $divisionposition = DivisionPosition::whereHas('division.assign', function ($query) use ($user) {
            $query->where('user_id', '=', $user->id);
        })->get();
        $total = AnswerSheet::whereHas('answer.question.report.report', function ($q) {
            $q->where('name', '=', 'Opening Gear Check');
        })->count();
        $acknowledged = AnswerSheet::whereHas('answer.question.report.report', function ($q) {
            $q->where('name', '=', 'Opening Gear Check');
        })->where('approved', '=', true)->count();
        $data = AnswerSheet::whereHas('answer.question.report.report', function ($q) {
            $q->where('name', '=', 'Opening Gear Check');
        })->where('approved', '=', false);
        $unacknowledged = $data->count();
        $aproved = $data->whereHas('latestApproval', function ($query) {
            $query->where('approve', true);
        })->count();
        $unaproved = $data->whereHas('latestApproval', function ($query) {
            $query->where('approve', false)->orWhereNull('approve');
        })->orWhereDoesntHave('latestApproval')->count();
        return Inertia::render('Specific/Opening', ['divisionpositions' => $divisionposition, 'total' => $total, 'acknowledged' => $acknowledged, 'unacknowledged' => $unacknowledged, 'aproved' => $aproved, 'unaproved' => $unaproved]);
    }
    public function openingcreate($basic)
    {
        $basic = BasicInformation::where('id', '=', $basic)->with(['date', 'templete'])->first();
        if (!$basic) {
            return Inertia::render('Error', ['status' => '404', 'message' => 'Basic Information not found!']);
        }
        if ($basic->templete->name != 'Shift 3' && $basic->date->date != now()->format('Y-m-d')) {
            return Inertia::render('Error', ['status' => '409', 'message' => 'Create Basic Information first!']);
        }
        $user = User::whereHas('templete.basic', function ($q) use ($basic) {
            $q->where('id', '=', $basic->id);
        })->first();
        $questions = Question::whereHas('report.report', function ($query) {
            $query->where('name', '=', 'Opening Gear Check');
        })->whereHas('report.division', function ($query) use ($user) {
            $query->where('name', '=', $user->getdivision());
        })->orderBy('id', 'asc')->get();
        return Inertia::render('Specific/OpeningCreate', ['questions' => $questions, 'basic' => $basic]);
    }
    public function openingpreview($id)
    {
        return Inertia::render('Specific/OpeningPreview');
    }
    public function openingedit($sheet)
    {
        $sheet = AnswerSheet::where('id', '=', $sheet)->with(['answer.question'])->first();
        if (!$sheet) {
            return abort(404, 'Closing Gear Check report ID not found!');
        }
        $last = SheetApproval::where('answer_sheet_id', '=', $sheet->id)->latest()->first();
        if ($last?->approve == true || $sheet->approved == true) {
            return abort(409, 'The Closing Gear Check report has been approved. You are not allowed to edit it.');
        }
        $result = $sheet->answer->map(function ($item) {
            return [
                'id' => $item->id,
                'question_id' => $item->question_id,
                'answer' => $item->answer_checklist ?? $item->answer_text,
                'file' => $item->answer_img,
                'file_url' => $item->answer_img ? Storage::url($item->answer_img) : null,
                'date' => $item->created_at,
                'question' => $item->question->question,
                'reference' => $item->question->reference_question_id ?? null,
                'type' => $item->question->type,
                'case' => $item->question->case,
                'required' => $item->question->required_answer
            ];
        });
        return Inertia::render('Specific/OpeningEdit', ['result' => $result, 'sheet' => $sheet->id]);
    }
    public function closing()
    {
        $user = Auth::user();
        $divisionposition = DivisionPosition::whereHas('division.assign', function ($query) use ($user) {
            $query->where('user_id', '=', $user->id);
        })->get();
        $total = AnswerSheet::whereHas('answer.question.report.report', function ($q) {
            $q->where('name', '=', 'Closing Gear Check');
        })->count();
        $acknowledged = AnswerSheet::whereHas('answer.question.report.report', function ($q) {
            $q->where('name', '=', 'Closing Gear Check');
        })->where('approved', '=', true)->count();
        $data = AnswerSheet::whereHas('answer.question.report.report', function ($q) {
            $q->where('name', '=', 'Closing Gear Check');
        })->where('approved', '=', false);
        $unacknowledged = $data->count();
        $aproved = $data->whereHas('latestApproval', function ($query) {
            $query->where('approve', true);
        })->count();
        $unaproved = $data->whereHas('latestApproval', function ($query) {
            $query->where('approve', false)->orWhereNull('approve');
        })->orWhereDoesntHave('latestApproval')->count();
        return Inertia::render('Specific/Closing', ['divisionpositions' => $divisionposition, 'total' => $total, 'acknowledged' => $acknowledged, 'unacknowledged' => $unacknowledged, 'aproved' => $aproved, 'unaproved' => $unaproved]);
    }
    public function closingcreate($basic)
    {
        $basic = BasicInformation::where('id', '=', $basic)->with(['templete'])->first();
        if (!$basic) {
            return Inertia::render('Error', ['status' => '404', 'message' => 'Basic Information not found!']);
        }
        if ($basic->templete->name != 'Shift 3' && $basic->date->date != now()->format('Y-m-d')) {
            return Inertia::render('Error', ['status' => '409', 'message' => 'Create Basic Information first!']);
        }
        $user = User::whereHas('templete.basic', function ($q) use ($basic) {
            $q->where('id', '=', $basic->id);
        })->first();
        $questions = Question::whereHas('report.report', function ($query) {
            $query->where('name', '=', 'Closing Gear Check');
        })->whereHas('report.division', function ($query) use ($user) {
            $query->where('name', '=', $user->getdivision());
        })->orderBy('id', 'asc')->get();

        return Inertia::render('Specific/ClosingCreate', ['questions' => $questions, 'basic' => $basic]);
    }
    public function closingpreview($id)
    {
        return Inertia::render('Specific/ClosingPreview');
    }
    public function closingedit($sheet)
    {
        $sheet = AnswerSheet::where('id', '=', $sheet)->with(['answer.question'])->first();
        if (!$sheet) {
            return abort(404, 'Closing Gear Check report ID not found!');
        }
        $last = SheetApproval::where('answer_sheet_id', '=', $sheet->id)->latest()->first();
        if ($last?->approve == true || $sheet->approved == true) {
            return abort(409, 'The Closing Gear Check report has been approved. You are not allowed to edit it.');
        }
        $result = $sheet->answer->map(function ($item) {
            return [
                'id' => $item->id,
                'question_id' => $item->question_id,
                'answer' => $item->answer_checklist ?? $item->answer_text,
                'file' => $item->answer_img,
                'file_url' => $item->answer_img ? Storage::url($item->answer_img) : null,
                'date' => $item->created_at,
                'question' => $item->question->question,
                'reference' => $item->question->reference_question_id ?? null,
                'type' => $item->question->type,
                'case' => $item->question->case,
                'required' => $item->question->required_answer
            ];
        });
        return Inertia::render('Specific/ClosingEdit', ['result' => $result, 'sheet' => $sheet->id]);
    }
    public function maintenances()
    {
        return Inertia::render('Specific/Maintenance');
    }
    public function sales()
    {
        return Inertia::render('Specific/Sales');
    }
    public function AssignBookingAWF($basic)
    {
        $basic = BasicInformation::where('id', '=', $basic)->with(['templete.user'])->first();
        if (!$basic) {
            return Inertia::render('Error', ['status' => '404', 'message' => 'Basic Information not found!']);
        }
        if ($basic->date->date != now()->format('Y-m-d')) {
            return Inertia::render('Error', ['status' => '409', 'message' => 'Create Basic Information first!']);
        }
        if ($basic->templete->user->getdivision() != 'AWF') {
            return Inertia::render('Error', ['status' => '403', 'message' => 'You are not authorized to access this page!']);
        }
        $orders = BookingOrder::whereHas('booking', function ($query) use ($basic) {
            $query->where('activity', '=', $basic->date->date);
        })->whereDoesntHave('assignawf')->orderBy('booking_id', 'asc')->get()->map(function ($item) {
            return [
                'id' => $item->id,
                'bookingname' => $item->booking->name,
                'program' => $item->program->program->name,
                'program_id' => $item->program->program->id,
                'category' => $item->program->category,
                'session' => $item->session,
            ];
        });
        $officers = UserDivisionPosition::whereHas('divisionPosition.division', function ($query) {
            $query->where('name', '=', 'AWF');
        })->with(['user', 'divisionPosition'])->get()->map(function ($item) {
            return [
                'id' => $item->id,
                'name' => $item->user->name,
                'position' => $item->divisionPosition->name ?? null
            ];
        });
        $programs = Program::all();
        return Inertia::render('Specific/AssignBookingAWF', ['basic' => $basic, 'orders' => $orders, 'officers' => $officers, 'programs' => $programs]);
    }
    public function AssignBookingMM($basic)
    {
        $basic = BasicInformation::where('id', '=', $basic)->with(['templete.user'])->first();
        if (!$basic) {
            return Inertia::render('Error', ['status' => '404', 'message' => 'Basic Information not found!']);
        }
        if ($basic->date->date != now()->format('Y-m-d')) {
            return Inertia::render('Error', ['status' => '409', 'message' => 'Create Basic Information first!']);
        }
        if ($basic->templete->user->getdivision() != 'Multimedia') {
            return Inertia::render('Error', ['status' => '403', 'message' => 'You are not authorized to access this page!']);
        }
        $orders = BookingAssignAWF::whereHas('order.booking', function ($query) use ($basic) {
            $query->where('activity', '=', $basic->date->date);
        })->whereDoesntHave('assignmm')->orderBy('booking_order_id', 'asc')->get()->map(function ($item) {
            return [
                'id' => $item->id,
                'bookingname' => $item->order->booking->name,
                'program' => $item->order->program->program->name,
                'program_id' => $item->order->program->program->id,
                'category' => $item->order->program->category,
                'session' => $item->order->session,
            ];
        });
        $officers = UserDivisionPosition::whereHas('divisionPosition.division', function ($query) {
            $query->where('name', '=', 'Multimedia');
        })->with(['user', 'divisionPosition'])->get()->map(function ($item) {
            return [
                'id' => $item->id,
                'name' => $item->user->name,
                'position' => $item->divisionPosition->name ?? null
            ];
        });
        $programs = Program::all();
        return Inertia::render('Specific/AssignBookingMM', ['basic' => $basic, 'orders' => $orders, 'officers' => $officers, 'programs' => $programs]);
    }
    public function effective()
    {
        return Inertia::render('Specific/Effective');
    }
    public function consent()
    {
        return Inertia::render('Specific/Consent');
    }
    public function cbc()
    {
        $cbc = Cbc::with(['bloodcheck']);
        $total = (clone $cbc)->count();
        $incident = (clone $cbc)->whereHas('bloodCheck', function ($query) {
            $query->where('name', '=', 'Incidentil');
        })->count();
        $qurterly = (clone $cbc)->whereHas('bloodCheck', function ($query) {
            $query->where('name', '=', 'Quarterly');
        })->count();
        return Inertia::render('Specific/Cbc', ['total' => $total, 'incident' => $incident, 'qurterly' => $qurterly]);
    }
    public function cbccreate($basic)
    {
        $basic = BasicInformation::where('id', '=', $basic)->with(['templete.user'])->first();
        if (!$basic) {
            return Inertia::render('Error', ['status' => '404', 'message' => 'Basic Information not found!']);
        }
        if ($basic->date->date != now()->format('Y-m-d')) {
            return Inertia::render('Error', ['status' => '409', 'message' => 'Create Basic Information first!']);
        }
        $mamals = Mamals::whereDoesntHave('Cbc', function ($query) use ($basic) {
            $query->where('basic_information_id', '=', $basic->id);
        })->get();
        $bloods = BloodCheck::all();
        return Inertia::render('Specific/CbcCreate', ['basic' => $basic, 'mamals' => $mamals, 'bloods' => $bloods]);
    }
    public function cbcedit($id)
    {
        $cbc = Cbc::where('id', '=', $id)->with(['basic', 'mammal', 'bloodCheck'])->first();
        if (!$cbc) {
            return Inertia::render('Error', ['status' => '404', 'message' => 'CBC Report not found!']);
        }
        if ($cbc?->approval) {
            return Inertia::render('Error', ['status' => '409', 'message' => 'CBC Report has been approved! You are not allowed to edit it.']);
        }
        $mamals = Mamals::whereDoesntHave('Cbc', function ($query) use ($cbc) {
            $query->where('basic_information_id', '=', $cbc->basic->id)->where('id', '!=', $cbc->id);
        })->get();
        $bloods = BloodCheck::all();
        return Inertia::render('Specific/CbcEdit', ['cbc' => $cbc, 'mamals' => $mamals, 'bloods' => $bloods]);
    }

    public function chimestry()
    {
        $chimestry = Chimestry::with(['bloodcheck']);
        $total = (clone $chimestry)->count();
        $incident = (clone $chimestry)->whereHas('bloodCheck', function ($query) {
            $query->where('name', '=', 'Incidentil');
        })->count();
        $qurterly = (clone $chimestry)->whereHas('bloodCheck', function ($query) {
            $query->where('name', '=', 'Quarterly');
        })->count();
        return Inertia::render('Specific/Chimestry', ['total' => $total, 'incident' => $incident, 'qurterly' => $qurterly]);
    }
    public function chimestrycreate($basic)
    {
        $basic = BasicInformation::where('id', '=', $basic)->with(['templete.user'])->first();
        if (!$basic) {
            return Inertia::render('Error', ['status' => '404', 'message' => 'Basic Information not found!']);
        }
        if ($basic->date->date != now()->format('Y-m-d')) {
            return Inertia::render('Error', ['status' => '409', 'message' => 'Create Basic Information first!']);
        }
        $mamals = Mamals::whereDoesntHave('chimestry', function ($query) use ($basic) {
            $query->where('basic_information_id', '=', $basic->id);
        })->get();
        $bloods = BloodCheck::all();
        return Inertia::render('Specific/ChimestryCreate', ['basic' => $basic, 'mamals' => $mamals, 'bloods' => $bloods]);
    }
    public function chimestryedit($id)
    {
        $chimestry = Chimestry::where('id', '=', $id)->with(['basic', 'mammal', 'bloodCheck'])->first();
        if (!$chimestry) {
            return Inertia::render('Error', ['status' => '404', 'message' => 'Chimestry Report not found!']);
        }
        if ($chimestry?->approval) {
            return Inertia::render('Error', ['status' => '409', 'message' => 'Chimestry Report has been approved! You are not allowed to edit it.']);
        }
        $mamals = Mamals::whereDoesntHave('chimestry', function ($query) use ($chimestry) {
            $query->where('basic_information_id', '=', $chimestry->basic->id)->where('id', '!=', $chimestry->id);
        })->get();
        $bloods = BloodCheck::all();
        return Inertia::render('Specific/ChimestryEdit', ['chimestry' => $chimestry, 'mamals' => $mamals, 'bloods' => $bloods]);
    }
}
