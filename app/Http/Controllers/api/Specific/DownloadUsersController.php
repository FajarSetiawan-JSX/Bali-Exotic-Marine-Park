<?php

namespace App\Http\Controllers\api\Specific;

use App\Http\Controllers\Controller;
use App\Jobs\ProcessDownloadAllUserPDF;
use App\Jobs\ProcessDownloadAllUserXLSX;
use App\Models\JobHistory;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Str;

class DownloadUsersController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function pdf()
    {
        $user = Auth::user();
        DB::beginTransaction();
        try {
            $history = JobHistory::create([
                'user_id' => $user->id,
                'job_id' => null,
                'uuid' => Str::uuid(),
                'name' => 'Process Download All User PDF',
                'queue' => 'download_all_user_pdf',
                'status' => 'pending',
                'action' => 'download',
                'type' => 'pdf',
                'started_at' => null,
                'completed_at' => null,
                'path' => null,
            ]);
            $jobId = Queue::connection('database')->pushOn(
                'download_all_user_pdf',
                new ProcessDownloadAllUserPDF($user, $history->id)
            );
            $history->update([
                'job_id' => $jobId,
            ]);
            $user->log()->create([
                'log' => 'Request download PDF all user at ' . now(),
            ]);
            DB::commit();
            return response()->json(['message' => 'Request download PDF user information has been created!', 'id' => $history->id]);
        } catch (Exception $e) {
            DB::rollBack();
            Log::error([
                'title' => 'Create request download PDF all user information',
                'file' => 'Controller : api/Specific/DownloadUsersController.php',
                'pesan' => $e->getMessage(),
                'baris' => $e->getLine()
            ]);
            return response()->json(['message' => 'Server Error'], 500);
        }
    }

    public function xlsx()
    {
        $user = Auth::user();
        DB::beginTransaction();
        try {
            $history = JobHistory::create([
                'user_id' => $user->id,
                'job_id' => null,
                'uuid' => Str::uuid(),
                'name' => 'Process Download All User XLSX',
                'queue' => 'download_all_user_xlsx',
                'status' => 'pending',
                'action' => 'download',
                'type' => 'xlsx',
                'started_at' => null,
                'completed_at' => null,
                'path' => null,
            ]);
            $jobId = Queue::connection('database')->pushOn(
                'download_all_user_xlsx',
                new ProcessDownloadAllUserXLSX($user, $history->id)
            );
            $history->update([
                'job_id' => $jobId,
            ]);
            $user->log()->create([
                'log' => 'Request download XLSX all user at ' . now(),
            ]);
            DB::commit();
            return response()->json(['message' => 'Request download XLSX user information has been created!', 'id' => $history->id]);
        } catch (Exception $e) {
            DB::rollBack();
            Log::error([
                'title' => 'Create request download XLSX all user information',
                'file' => 'Controller : api/Specific/DownloadUsersController.php',
                'pesan' => $e->getMessage(),
                'baris' => $e->getLine()
            ]);
            return response()->json(['message' => 'Server Error'], 500);
        }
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
