<?php

namespace App\Http\Controllers\api\General;

use App\Http\Controllers\Controller;
use App\Http\Resources\General\LogsResource;
use App\Models\Log;
use App\Models\User;
use Illuminate\Http\Request;

class LogsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request, $id)
    {
        $user = User::where('id', '=', $id)->with('log')->first();
        if (!$user) {
            return response()->json(['message' => 'User ID not found!'], 404);
        }
        $logs = Log::where('user_id', '=', $user->id)->orderBy('created_at', 'desc');
        if ($request->filled('search')) {
            $logs = $logs->where('log', 'like', '%' . $request->search . '%');
        }
        if ($request->filled('from') && $request->filled('to')) {
            $logs = $logs->whereBetween('created_at', [$request->from, $request->to]);
        }
        return LogsResource::collection($logs->paginate(10)->withQueryString());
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
