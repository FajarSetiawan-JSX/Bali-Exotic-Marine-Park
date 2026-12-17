<?php

namespace App\Http\Controllers\api\Specific;

use App\Http\Controllers\Controller;
use App\Models\JobHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class JobHistoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $id = [];
        $history = JobHistory::where('status', '=', 'ready')
            ->where('action', '=', 'download')
            ->whereNotNull('path')
            ->orderBy('created_at', 'desc')
            ->whereDate('created_at', '=', today())
            ->get();
        foreach ($history as $item) {
            $id[] = $item->id;
        }
        return response()->json(['message' => 'List of ready download files', 'data' => $id]);
    }

    /**
     * Display the specified resource.
     */
    public function file($id)
    {
        $job = JobHistory::findorFail($id);
        if ($job->status !== 'ready') {
            return response()->json(['message' => 'File is not ready for download'], 409);
        }
        if (!$job->path || !Storage::disk('public')->exists($job->path)) {
            return response()->json(['message' => 'File not found'], 404);
        }
        $job->update([
            'status' => 'completed',
        ]);
        return response()->download(Storage::disk('public')->path($job->path))->deleteFileAfterSend(true);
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
