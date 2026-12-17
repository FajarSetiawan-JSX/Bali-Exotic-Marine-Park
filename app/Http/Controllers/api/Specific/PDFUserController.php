<?php

namespace App\Http\Controllers\api\Specific;

use App\Http\Controllers\Controller;
use App\Jobs\ProcessDownloadContractUserPDF;
use App\Jobs\ProcessDownloadContractUserXLSX;
use App\Models\JobHistory;
use App\Models\User;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class PDFUserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $valid = Validator::make($request->all(), [
            'id' => 'required|exists:users,id',
        ], [
            'required' => 'User ID is required!',
            'exists' => 'Invalid User ID!',
        ])->validate();
        $user = User::where('id', '=', $valid['id'])->first();
        $author = Auth::user();
        DB::beginTransaction();
        try {
            //ProcessDownloadContractUserPDF::dispatch($user, $author)->onQueue('download_user_pdf');
            $history = JobHistory::create([
                'user_id' => $author->id,
                'job_id' => null,
                'uuid' => Str::uuid(),
                'name' => 'Process Download User PDF',
                'queue' => 'download_user_pdf',
                'status' => 'pending',
                'action' => 'download',
                'type' => 'pdf',
                'started_at' => null,
                'completed_at' => null,
                'path' => null,
            ]);
            $jobId = Queue::connection('database')->pushOn(
                'download_user_pdf',
                new ProcessDownloadContractUserPDF($user, $author, $history->id)
            );
            $history->update([
                'job_id' => $jobId,
            ]);
            $author->log()->create([
                'log' => 'Request download PDF user information for user ID: ' . $user->id . ' - ' . $user->name,
            ]);
            DB::commit();
            return response()->json(['message' => 'Request download PDF user information has been created!', 'id' => $history->id]);
        } catch (Exception $e) {
            DB::rollBack();
            Log::error([
                'title' => 'Create request download PDF user information',
                'file' => 'Controller : api/Specific/PDFUserController.php',
                'pesan' => $e->getMessage(),
                'baris' => $e->getLine()
            ]);
            return response()->json(['message' => 'Server Error'], 500);
        }
    }

    public function xlsx(Request $request)
    {
        $valid = Validator::make($request->all(), [
            'id' => 'required|exists:users,id',
        ], [
            'required' => 'User ID is required!',
            'exists' => 'Invalid User ID!',
        ])->validate();
        $user = User::where('id', '=', $valid['id'])->first();
        $author = Auth::user();
        DB::beginTransaction();
        try {
            $history = JobHistory::create([
                'user_id' => $author->id,
                'job_id' => null,
                'uuid' => Str::uuid(),
                'name' => 'Process Download User XLSX',
                'queue' => 'download_user_xlsx',
                'status' => 'pending',
                'action' => 'download',
                'type' => 'xlsx',
                'started_at' => null,
                'completed_at' => null,
                'path' => null,
            ]);
            $jobId = Queue::connection('database')->pushOn(
                'download_user_xlsx',
                new ProcessDownloadContractUserXLSX($user, $author, $history->id)
            );
            $history->update([
                'job_id' => $jobId,
            ]);
            $author->log()->create([
                'log' => 'Request download XLSX user information for user ID: ' . $user->id . ' - ' . $user->name,
            ]);
            DB::commit();
            return response()->json(['message' => 'Request download XLSX user information has been created!', 'id' => $history->id]);
        } catch (Exception $e) {
            DB::rollBack();
            Log::error([
                'title' => 'Create request download XLSX user information',
                'file' => 'Controller : api/Specific/PDFUserController.php',
                'pesan' => $e->getMessage(),
                'baris' => $e->getLine()
            ]);
            return response()->json(['message' => 'Server Error'], 500);
        }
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
