<?php

namespace App\Http\Controllers\api\Specific;

use App\Http\Controllers\Controller;
use App\Http\Resources\General\GetEffectiveScheduleResource;
use App\Models\Month;
use Illuminate\Http\Request;

class EffectiveScheduleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $month = Month::with([
            'date.schedule.templete.user',
            'date.schedule.templete.user.divisionPosition.divisionPosition.division',
            'date.schedule.templete.templetetime.time',
            'date.schedule.reschedulefrom.approve',
            'date.schedule.reschedulefrom.to.templete.user',
            'date.schedule.reschedulefrom.to.templete.templetetime.time',
            'date.schedule.rescheduleto.approve',
            'date.schedule.rescheduleto.from.templete.user',
            'date.schedule.rescheduleto.from.templete.templetetime.time',
            'date.schedule.absen.reason',
            'date.schedule.absen.approve.acknowledged',
        ]);
        if ($request->filled('month')) {
            $month = $month->where('month', '=', $request->month)->first();
        } else {
            $month = $month->where('month', '=', now()->format('Y-m'))->first();
        }
        return new GetEffectiveScheduleResource($month);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
