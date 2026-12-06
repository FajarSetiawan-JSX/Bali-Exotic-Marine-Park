<?php

namespace App\Http\Controllers\api\Specific;

use App\Http\Controllers\Controller;
use App\Http\Resources\General\GetItemResource;
use App\Http\Resources\General\GetItemsResource;
use App\Models\Division;
use App\Models\Item;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class ItemController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $items = Item::orderBy('created_at', 'desc')->with('division');
        if ($user->getlevel() == 3) {
            $d = $user->getdivision();
            $items = $items->whereHas('division', function ($q) use ($d) {
                $q->where('name', '=', $d);
            });
        }
        if ($request->filled('search')) {
            $items = $items->where('name', 'like', '%' . $request->search . '%');
        }
        if ($request->filled('division')) {
            $items = $items->where('division_id', '=', $request->division);
        }
        if ($request->filled('category')) {
            $items = $items->where('category', '=', $request->category);
        }
        return GetItemsResource::collection($items->paginate(10)->withQueryString());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $valid = Validator::make($request->all(), [
            'division' => 'required|exists:divisions,id',
            'category' => 'required|in:Perlengkapan,Persediaan,Peralatan',
            'name' => 'required|string',
            'total' => 'required|numeric|min:1',
            'img' => 'nullable|file|mimes:jpg,jpeg,png|max:2048'
        ], [
            'required' => ':attribute is required.',
            'string' => ':attribute must be a string.',
            'min' => ':attribute minimum is 1.',
            'max' => ':attribute maximum is 2MB for files and 200 characters for text.',
            'file' => ':attribute must be a valid file.',
            'mimes' => ':attribute must be a JPG, JPEG, or PNG'
        ])->validate();
        DB::beginTransaction();
        try {
            $user = Auth::user();
            $path = null;
            if ($request->hasFile('img')) {
                $path = $request->file('img')->store('item', 'public');
            }
            $data = Item::create([
                'division_id' => $valid['division'],
                'category' => $valid['category'],
                'name' => $valid['name'],
                'slug' => Str::slug($valid['name']),
                'total' => $valid['total'],
                'img' => $path
            ]);
            $data->load('division');
            $user->log()->create([
                'log' => $user->name .  ' Add new item at ' . now()
            ]);
            DB::commit();
            return new GetItemResource($data);
        } catch (Exception $e) {
            DB::rollBack();
            Log::error([
                'title' => 'Create new item',
                'file' => 'Controller : api/Specific/ItemController.php',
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
    public function update(Request $request, $id)
    {
        $valid = Validator::make($request->all(), [
            'division' => 'required|exists:divisions,id',
            'category' => 'required|in:Perlengkapan,Persediaan,Peralatan',
            'name' => 'required|string',
            'total' => 'required|numeric|min:1',
            'img' => 'nullable|file|mimes:jpg,jpeg,png|max:2048'
        ], [
            'required' => ':attribute is required.',
            'string' => ':attribute must be a string.',
            'min' => ':attribute minimum is 1.',
            'max' => ':attribute maximum is 2MB for files and 200 characters for text.',
            'file' => ':attribute must be a valid file.',
            'mimes' => ':attribute must be a JPG, JPEG, or PNG'
        ])->validate();
        $item = Item::where('id', '=', $id)->first();
        if (!$item) {
            return response()->json(['message' => 'Item not found'], 404);
        }
        DB::beginTransaction();
        try {
            $old = $item->img;
            $img = null;
            if ($request->hasFile('img')) {
                $img = $request->file('img')->store('item', 'public');
            }
            $item->update([
                'division_id' => $valid['division'],
                'category' => $valid['category'],
                'name' => $valid['name'],
                'slug' => Str::slug($valid['name']),
                'total' => $valid['total'],
                'img' => $img
            ]);
            $item->load('division');
            if ($old) {
                Storage::disk('public')->delete($old);
            }
            $user = Auth::user();
            $user->log()->create([
                'log' => $user->name .  ' updated the' . $item->name . ' item at ' . now()
            ]);
            DB::commit();
            return response()->json(['message' => 'Success update item']);
        } catch (Exception $e) {
            DB::rollBack();
            Log::error([
                'title' => 'Update item',
                'file' => 'Controller : api/Specific/ItemController.php',
                'pesan' => $e->getMessage(),
                'baris' => $e->getLine()
            ]);
            return response()->json(['message' => 'Server Error'], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $item = Item::where('id', '=', $id)->first();
        if (!$item) {
            return response()->json(['message' => 'Item not found'], 404);
        }
        DB::beginTransaction();
        try {
            $name = $item->name;
            if ($item->img) {
                Storage::disk('public')->delete($item->img);
            }
            $item->delete();
            $user = Auth::user();
            $user->log()->create([
                'log' => $user->name .  ' delete the' . $name . ' item at ' . now()
            ]);
            DB::commit();
            return response()->json(['message' => 'Success delete item']);
        } catch (Exception $e) {
            DB::rollBack();
            Log::error([
                'title' => 'Delete item',
                'file' => 'Controller : api/Specific/ItemController.php',
                'pesan' => $e->getMessage(),
                'baris' => $e->getLine()
            ]);
            return response()->json(['message' => 'Server Error'], 500);
        }
    }
}
