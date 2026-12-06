<?php

namespace App\Services;

use App\Models\DivisionWorkTime;
use App\Models\Templete;

class GenerateTemplete
{
    public function generateTemplate($userID, $divisionID)
    {
        $divsionworktimes = DivisionWorkTime::where('division_id', '=', $divisionID)->where('active', '=', TRUE)->get();
        foreach ($divsionworktimes as $worktime) {
            if ($worktime->work == TRUE) {
                foreach ($worktime->worktime->time as $time) {
                    $templete = Templete::create([
                        'division_work_time_id' => $worktime->id,
                        'user_id' => $userID,
                        'name' => $time->name,
                    ]);
                    $templete->templetetime()->create([
                        'time_id' => $time->id,
                    ]);
                }
            } else {
                $worktime->templete()->create([
                    'user_id' => $userID,
                    'name' => 'Off Day',
                ]);
            }
        }
    }
}
