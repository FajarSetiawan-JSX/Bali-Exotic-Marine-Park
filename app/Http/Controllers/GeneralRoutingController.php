<?php

namespace App\Http\Controllers;

use App\Models\Absen;
use App\Models\AnswerSheet;
use App\Models\Area;
use App\Models\BasicInformation;
use App\Models\Booking;
use App\Models\BookingMethode;
use App\Models\Contract;
use App\Models\Delivery;
use App\Models\Division;
use App\Models\DivisionPosition;
use App\Models\Item;
use App\Models\Level;
use App\Models\Log;
use App\Models\Mamals;
use App\Models\Month;
use App\Models\Notification;
use App\Models\PatrolArea;
use App\Models\Pool;
use App\Models\PoolPlan;
use App\Models\Position;
use App\Models\Product;
use App\Models\Program;
use App\Models\ProgramCategory;
use App\Models\PurchaseOrder;
use App\Models\Reason;
use App\Models\Reschedule;
use App\Models\Supplier;
use App\Models\Templete;
use App\Models\User;
use App\Models\UserDivisionPosition;
use App\Models\Visitor;
use App\Models\WaterQuality;
use App\Models\WorkOrder;
use App\Models\WorkTime;

use Carbon\Carbon;
use function PHPUnit\Framework\matches;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class GeneralRoutingController extends Controller
{
    public function dashboard()
    {
        $levels = Level::with(['division'])->get();
        $datalevel = [];
        foreach ($levels as $level) {
            $datalevel[] = $level->division()->count();
        }
        $label = [];
        $data = [];
        $divisions = Division::get();
        foreach ($divisions as $divisi) {
            $label[] = $divisi->name;
            $data[] = $divisi->getuser()->count();
        }
        $user = User::count();
        $iam = Auth::user();
        $notifications = Notification::orderBy('created_at', 'desc')->with(['user.user', 'user.divisionPosition'])->take(5)->get();
        $notifications = $notifications->filter(function ($item) use ($iam) {
            $position = DivisionPosition::where('name', '=', $item->user->user->getposition())->first();
            if ($item->user->user->getlevel() == 3 && $position->position->name == 'Head') {
                return $item->user->divisionPosition->division->name == $iam->getdivision();
            }
            return $item;
        })->map(function ($n) {
            return [
                'id' => $n->id,
                'name' => $n->user->user->name,
                'avatar' => $n->user->user->profile,
                'position' => $n->user->user->getposition(),
                'division' => $n->user->user->getdivision(),
                'notification' => $n->notification,
                'img' => $n->img,
                'date' => $n->created_at
            ];
        });
        return Inertia::render('Dashboard', ['datalevel' => $datalevel, 'label' => $label, 'data' => $data, 'user' => $user, 'notifications' => $notifications]);
    }

    public function userDetail($id)
    {
        $user = User::where('id', '=', $id)->first();
        if (!$user) {
            abort(404, 'User Not Found!');
        }
        return Inertia::render('UserDetail', ['user' => $user]);
    }

    public function userHistory($id)
    {
        $user = User::where('id', '=', $id)->first();
        if (!$user) {
            abort(404, 'User Not Found');
        }
        return Inertia::render('History');
    }

    public function schedule()
    {
        $user = Auth::user();
        $divisionPosition = DivisionPosition::where('name', '=', $user->getposition())->with(['position'])->first();
        $worktime = WorkTime::whereHas('division.division', function ($query) use ($user) {
            $query->where('name', '=', $user->getdivision());
        })->first();
        if (!$divisionPosition) {
            abort(409, 'Position not found!');
        }
        $months = Month::get();
        $reasons = Reason::all();
        return Inertia::render('General/Schedule', ['worktime' => $worktime, 'months' => $months, 'reasons' => $reasons]);
    }

    public function reschedules()
    {
        $user = Auth::user();
        $months = Month::orderBy('id', 'desc')->take(5)->get();
        $id = $months->pluck('id')->toArray();
        $now = $months->firstWhere('month', now()->format('Y-m'));
        $divisions = Division::where('level_id', '!=', 1)->get();
        $reschedules = Reschedule::with(['approve.acknowledged'])->whereHas('from.date.month', function ($q) use ($id) {
            $q->whereIn('id', $id);
        });
        if( $user->getlevel() == 3 && $user->getposition() != 'Admin HRD') {
            if ($user->getrole() == 'Head') {
                $reschedules = $reschedules->whereHas('from.templete.divisionworktime.division', function ($q) use ($user) {
                    $q->where('name', '=', $user->getdivision());
                });
            } else {
                $reschedules = $reschedules->whereHas('from.templete.user', function ($q) use ($user) {
                    $q->where('id', '=', $user->id);
                });
            }
        }
        if ($user->getlevel() == 2) {
            $reschedules = $reschedules->whereHas('from.templete.divisionworktime.division.assign', function ($q) use ($user) {
                $q->where('user_id', '=', $user->id);
            });
        }
        $total = $reschedules->count();
        $approve = (clone $reschedules)->whereHas('approve', function ($q) {
            $q->where('approve', '=', 'approved');
        })->count();
        $rejected = (clone $reschedules)->whereHas('approve', function ($q) {
            $q->where('approve', '=', 'rejected');
        })->count();
        $waiting = (clone $reschedules)->whereDoesntHave('approve')->count();
        $acknowledged = (clone $reschedules)->whereHas('approve.acknowledged', function ($q) {
            $q->where('acknowledged', '=', true);
        })->count();
        $waitingAck = (clone $reschedules)->whereHas('approve', function ($q) {
            $q->where('approve', '=', 'approved');
        })->whereDoesntHave('approve.acknowledged')->count();
        return Inertia::render('General/Reschedule', ['total' => $total, 'approve' => $approve, 'rejected' => $rejected, 'waiting' => $waiting, 'acknowledged' => $acknowledged, 'waitingAck' => $waitingAck, 'divisions' => $divisions, 'months' => $months, 'now' => $now]);
    }

    public function effective()
    {
        $months = Month::get();
        $now = Month::where('month', '=', now()->format('Y-m'))->first();
        $reasons = Reason::where('involving', '=', false)->get();
        return Inertia::render('General/Effective', ['months' => $months, 'now' => $now, 'reasons' => $reasons]);
    }

    public function absences()
    {
        $user = Auth::user();
        $months = Month::orderBy('id', 'desc')->take(5)->get();
        $id = $months->pluck('id')->toArray();
        $now = $months->firstWhere('month', now()->format('Y-m'));
        $divisions = Division::where('level_id', '!=', 1)->get();
        $absences = Absen::with(['approve.acknowledged'])->whereHas('schedule.date.month', function ($q) use ($id) {
            $q->whereIn('id', $id);
        });
        if ($user->getlevel() == 3 && $user->getposition() != 'Admin HRD') {
            if ($user->getposition() == 'Head') {
                $absences = $absences->whereHas('schedule.templete.divisionworktime.division', function ($q) use ($user) {
                    $q->where('name', '=', $user->getdivision());
                });
            } else {
                $absences = $absences->whereHas('schedule.templete.user', function ($q) use ($user) {
                    $q->where('id', '=', $user->id);
                });
            }
        }
        if ($user->getlevel() == 2) {
            $absences = $absences->whereHas('schedule.templete.divisionworktime.division.assign', function ($q) use ($user) {
                $q->where('user_id', '=', $user->id);
            });
        }
        $total = $absences->count();
        $approve = (clone $absences)->whereHas('approve', function ($q) {
            $q->where('approve', '=', true);
        })->count();
        $acknowledged = (clone $absences)->whereHas('approve.acknowledged', function ($q) {
            $q->where('acknowledged', '=', true);
        })->count();
        return Inertia::render('General/Absence', ['months' => $months, 'now' => $now, 'divisions' => $divisions, 'total' => $total, 'approve' => $approve, 'acknowledged' => $acknowledged]);
    }
    public function presences()
    {
        $months = Month::orderBy('id', 'desc')->take(5)->get();
        return Inertia::render('General/Presence', ['months' => $months]);
    }
    public function basics()
    {
        $templete = Templete::where('user_id', '=', Auth::user()->id)->whereHas('divisionworktime', function ($q) {
            $q->where('work', '=', 1);
        })->with(['templetetime.time'])->get();
        $total = BasicInformation::whereHas('date', function ($b) {
            $b->where('date', '=', now()->format('d-m-Y'));
        })->count();
        return Inertia::render('General/Basic', ['templets' => $templete, 'total' => $total]);
    }
    public function basic($id)
    {
        $basic = BasicInformation::where('id', '=', $id)->first();
        if (!$basic) {
            abort(404, 'Basic Information not found!');
        }
        $user = Auth::user();
        $suppliers = Supplier::all();
        $bookingmethodes = BookingMethode::all();
        $mamals = Mamals::orderBy('name', 'asc')->get();
        $pools = Pool::all();
        $programcategpries = ProgramCategory::with(['program'])->get();
        $programs = Program::all();
        $result = [
            'id' => $basic->id,
            'done' => $basic->done,
            'name' => $basic->templete->user->name,
            'date' => $basic->date->date,
            'division' => $basic->division->name,
            'time' => $basic->templete->templetetime->time->name,
            'start' => $basic->templete->templetetime->time->start,
            'end' => $basic->templete->templetetime->time->end
        ];
        $patrols = $this->getpatrols($basic->id);
        $areas = Area::count();
        $visitors = $this->getvisitor($id);
        $deliveries = $this->getdeliveries($id);
        $items = Item::whereHas('division', function ($q) use ($basic) {
            $q->where('name', '=', $basic->templete->user->getdivision());
        })->get();
        $workorders = $this->getworkorders($id);
        $closing = $this->getclosing($id);
        $opening = $this->getopening($id);
        $incident = $this->getincident($id);
        $control = $this->getcontrol($id);
        $booking = $this->getbooking($id);
        $officers = $this->getofficer($user->getdivision(), $user->id);
        $purchases = $this->getpurchases($id);
        $products = Product::all();
        $poolreport = $this->getpoolreport($id);
        $poolplans = $this->getpoolplan($id);
        return Inertia::render(
            'Specific/BasicDetail',
            [
                'basic' => $result,
                'bookingmethodes' => $bookingmethodes,
                'programcategories' => $programcategpries,
                'suppliers' => $suppliers,
                'mamals' => $mamals,
                'pools' => $pools,
                'programs' => $programs,
                'areas' => $areas,
                'patrols' => $patrols,
                'visitors' => $visitors,
                'deliveries' => $deliveries,
                'items' => $items,
                'workdorders' => $workorders,
                'opening' => $opening,
                'closing' => $closing,
                'incidents' => $incident,
                'controls' => $control,
                'bookings' => $booking,
                'officers' => $officers,
                'products' => $products,
                'purchases' => $purchases,
                'poolreports' => $poolreport,
                'poolplans' => $poolplans,
            ]
        );
    }
    public function dailies()
    {
        $user = Auth::user();
        if ($user->getlevel() == 3 && $user->getrole() != 'Head') {
            return abort(403, 'You are not authorized to access this page!');
        }
        $divisions = Division::all();
        $basics = BasicInformation::where('done', true);
        if ($user->getlevel() == 3) {
            $basics = $basics->whereHas('division', function ($q) use ($user) {
                $q->where('name', '=', $user->getdivision());
            });
        }
        if ($user->getlevel() == 2) {
            $basics = $basics->whereHas('division.assign', function ($q) use ($user) {
                $q->where('user_id', '=', $user->id);
            });
        }
        $total = $basics->count();
        $approve = (clone $basics)->whereHas('approval', function ($q) {
            $q->where('approved', true);
        })->count();
        $acknowledged = (clone $basics)->whereHas('approval.acknowledged', function ($q) {
            $q->where('acknowledged', true);
        })->count();
        return Inertia::render('Specific/Daily', ['divisions' => $divisions, 'total' => $total, 'approve' => $approve, 'acknowledged' => $acknowledged]);
    }
    public function usercontract($id)
    {
        $user = User::where('id', '=', $id)->with(['contract'])->first();
        if (!$user) {
            abort(404, 'User Not Found!');
        }
        $last = $user->contract()->latest()->with('contract')->first();
        $expired = null;
        if ($last) {
            $duration = (int) $last->contract->duration;
            $expired = Carbon::parse($last->in)->addMonths($duration)->toDateString();
        }
        $result = [
            'id' => $user->id,
            'name' => $user->name,
            'division' => $user->getdivision(),
            'position' => $user->getposition(),
            'nik' => decrypt($user->nik),
            'profile' => $user->avatar,
            'bank' => $user->rekening ? decrypt($user->rekening) : null,
            'health' => $user->bpjs_kes ? decrypt($user->bpjs_kes) : null,
            'work' => $user->bpjs_tk ? decrypt($user->bpjs_tk) : null,
            'contract' => $user->contract()->count(),
            'join' => $user->created_at,
            'last' => $last ? [
                'id' => $last->id,
                'contract' => $last->contract->name,
                'duration' => $last->contract->duration,
                'in' => $last->in,
                'expired' => $expired,
                'status' => $expired > now() ? true : false
            ] : null
        ];
        $contract = Contract::all();
        return Inertia::render('General/Contract', ['user' => $result, 'contracts' => $contract]);
    }

    public function item()
    {
        $total = 0;
        $user = Auth::user();
        if ($user->getlevel() == 3) {
            $d = $user->getdivision();
            $total = Item::whereHas('division', function ($q) use ($d) {
                $q->where('name', '=', $d);
            })->count();
        } else {
            $total = Item::count();
        }
        $divisions = Division::where('level_id', '!=', 1)->get();
        return Inertia::render('General/Item', ['total' => $total, 'divisions' => $divisions]);
    }

    public function history($id)
    {
        $user = User::where('id', '=', $id)->with('log')->first();
        if (!$user) {
            abort(404, 'User Not Found!');
        }
        // $logs = Log::where('user_id', '=', $user->id)->get()->map(function($item){
        //     return[
        //         'id' => $item->id,
        //         'date' => $item->created_at,
        //         'activity' => $item->log
        //     ];
        // });
        return Inertia::render('General/History');
    }

    private function getpatrols($id)
    {
        $patrolareas = PatrolArea::whereHas('answersheet.basicinformation', function ($q) use ($id) {
            $q->where('id', '=', $id);
        })->with(['area', 'answer'])->get()->map(function ($patrol) {
            return [
                'id' => $patrol->id,
                'area' => $patrol->area->name,
                'total' => $patrol->answer->count(),
                'answered' => $patrol->answer->filter(function ($item) {
                    return filled($item->answer_checklist) || filled($item->answer_text) || filled($item->answer_img);
                })->count()
            ];
        });
        return $patrolareas ?? [];
    }
    private function getvisitor($id)
    {
        $visitor = Visitor::where('basic_information_id', '=', $id)->with(['supplier.supplier', 'booking.booking'])->get()->map(function ($item) {
            return [
                'name' => match ($item->category) {
                    'supplier' => $item?->supplier?->supplier?->name,
                    'vendor' => $item?->booking?->booking?->name,
                    default => $item->name
                },
                'information' => $item->information,
                'time' => $item->time
            ];
        });
        return $visitor ?? [];
    }
    private function getdeliveries($id)
    {
        $deliveries = Delivery::where('basic_information_id', '=', $id)->get()->map(function ($item) {
            return [
                'sender' => $item->sender,
                'receiver' => $item->receiver,
                'status' => $item->status,
                'information' => $item->information,
                'type' => $item->type,
            ];
        });
        return $deliveries ?? [];
    }
    private function getworkorders($id)
    {
        $workorders = WorkOrder::where('basic_information_id', '=', $id)->with(['item.item'])->get()->map(function ($item) {
            return [
                'name' => $item->item->item->name,
                'status' => $item->status,
                'qty' => $item->item->quantity,
            ];
        });
        return $workorders ?? [];
    }
    private function getopening($id)
    {
        $opening = AnswerSheet::where('basic_information_id', '=', $id)->whereHas('answer.question.report.report', function ($q) {
            $q->where('name', '=', 'Opening Gear Check');
        })->with(['answer.question'])->first();
        return $opening ? [
            'id' => $opening->id,
            'answers' => $opening->answer->map(function ($item) {
                return [
                    'question' => $item->question->question,
                    'type' => $item->question->type,
                    'case' => $item->question->case,
                    'reference' => $item->question->reference_question_id,
                    'answer' => $item->answer_checklist ?? $item->answer_text ?? $item->answer_img ?? null
                ];
            })
        ] : null;
    }
    private function getclosing($id)
    {
        $closing = AnswerSheet::where('basic_information_id', '=', $id)->whereHas('answer.question.report.report', function ($q) {
            $q->where('name', '=', 'Closing Gear Check');
        })->with(['answer.question'])->first();
        return $closing ? [
            'id' => $closing->id,
            'answers' => $closing->answer->map(function ($item) {
                return [
                    'question' => $item->question->question,
                    'type' => $item->question->type,
                    'case' => $item->question->case,
                    'reference' => $item->question->reference_question_id,
                    'answer' => $item->answer_checklist ?? $item->answer_text ?? $item->answer_img ?? null
                ];
            })
        ] : null;
    }
    private function getincident($id)
    {
        return AnswerSheet::where('basic_information_id', '=', $id)->whereHas('answer.question.report.report', function ($q) {
            $q->where('name', '=', 'Incident');
        })->with(['answer.question'])->get()->map(function ($item) {
            $total = $item->answer->count() ?? 0;
            $answered = $item->answer->filter(function ($item) {
                return filled($item->answer_checklist) || filled($item->answer_text) || filled($item->answer_img);
            })->count();
            return [
                'id' => $item->id,
                'time' => $item->created_at->format('H:i:s'),
                'percentage' => $total > 0 ? round(($answered / $total) * 100, 2) : 0
            ];
        });
    }
    private function getcontrol($id)
    {
        return AnswerSheet::where('basic_information_id', '=', $id)->whereHas('answer.question.report.report', function ($q) {
            $q->where('name', '=', 'Control');
        })->with(['answer.question'])->get()->map(function ($item) {
            $total = $item->answer->filter(function ($item) {
                return $item->question->case === 'Normal';
            })->count() ?? 0;
            $normal = $item->answer->filter(function ($item) {
                return $item->answer_checklist ?? $item->answer_text ?? $item->answer_img && $item->question->reference_question_id != null;
            })->count();
            return [
                'id' => $item->id,
                'time' => $item->created_at->format('H:i:s'),
                'percentage' => $total > 0 ? round(($normal / $total) * 100, 2) : 0,
                'total' => $total,
                'normal' => $normal,
            ];
        });
    }
    private function getbooking($id)
    {
        return Booking::where('basic_information_id', '=', $id)->with(['methode_booking', 'order'])->get()->map(function ($item) {
            return [
                'id' => $item->id,
                'name' => $item->name,
                'payment' => $item->payment,
                'methode' => $item->methode_booking->name,
                'total' => $item->order()->count(),
            ];
        });
    }
    private function getofficer($division, $id)
    {
        return UserDivisionPosition::whereHas('divisionPosition.division', function ($query) use ($division) {
            $query->where('name', '=', $division);
        })->where('user_id', '!=', $id)->with('user', 'divisionPosition')->get()->map(function ($item) {
            return [
                'id' => $item->id,
                'name' => $item->user->name,
                'position' => $item->divisionPosition->name,
                'profile' => $item->user->profile
            ];
        }) ?? [];
    }
    private function getpurchases($id)
    {
        return PurchaseOrder::where('basic_information_id', '=', $id)->with('purchaseitem')->get()->map(function ($item) {
            return [
                'id' => $item->id,
                'item' => $item?->purchaseitem->item->name ?? $item->item,
                'category' => $item->category,
                'status' => $item->status
            ];
        }) ?? [];
    }
    private function getpoolreport($id)
    {
        return WaterQuality::where('basic_information_id', '=', $id)->with(['pool'])->get()->map(function ($item) {
            return [
                'id' => $item->id,
                'pool' => $item->pool->name,
                'time' => Carbon::parse($item->time)->format('H:i')
            ];
        }) ?? [];
    }
    private function getpoolplan($id)
    {
        return PoolPlan::where('basic_information_id', '=', $id)->with(['pool'])->get()->map(function ($item) {
            return [
                'id' => $item->id,
                'pool' => $item->pool->name,
                'chlorine' => $item->chlorine,
                'soda' => $item->soda,
                'hcl' => $item->hcl,
            ];
        }) ?? [];
    }
}
