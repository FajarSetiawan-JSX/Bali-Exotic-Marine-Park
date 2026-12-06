<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Models\ContractUser;
use App\Models\User;
use App\Models\UserDivisionPosition;
use Carbon\Carbon;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Inertia\Inertia;
use Inertia\Response;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): Response
    {
        $user = Auth::user();
        $division = $user->getdivision();
        $supervisor = User::whereHas('division.division', function ($q) use ($division) {
            $q->where('name', '=', $division);
        })->first();
        $head = UserDivisionPosition::whereHas('divisionPosition.position', function ($q) {
            $q->where('name', '=', 'Head');
        })->whereHas('divisionPosition.division', function ($query) use ($division) {
            $query->where('name', '=', $division);
        })->with(['user'])->first();
        $contract = ContractUser::where('user_id', '=', $user->id)->with(['user', 'contract'])->latest()->first();
        $data = [
            'id' => $user->id,
            'name' => $user->name,
            'status' => $user->status,
            'nik' => decrypt($user->nik),
            'username' => $user->username,
            'email' => $user->email,
            'phone' => decrypt($user->phone),
            'emergency' => decrypt($user->emergency),
            'bank' => $user->rekening ? decrypt($user->rekening) : null,
            'bpjs_kes' => $user->bpjs_kes ? decrypt($user->bpjs_kes) : null,
            'bpjs_ker' => $user->bpjs_tk ? decrypt($user->bpjs_tk) : null,
            'gender' => $user->gender,
            'city' => $user->born_at,
            'birthday' => $user->birthday,
            'address' => $user->address,
            'profile' => $user->profile,
            'tk' => $user->status_tk,
            'religion' => $user->religion,
            'verified' => $user->email_verified_at,
            'division' => $division,
            'position' => $user->getposition() ?? null,
            'unit' => $user->getunit() ?? null,
            'level' => $user->getlevel() ?? null,
            'supervisor' => $supervisor->name ?? null,
            'head' => $head->user->name ?? null,
            'contract' => [
                'name' => $contract?->contract?->name ?? null,
                'in' => $contract?->in ? Carbon::parse($contract->in)->format('d-m-Y') : null,
                'end' => $contract?->in ? Carbon::parse($contract->in)->addMonths($contract?->contract?->duration)->format('d-m-Y') : null
            ],
        ];
        if ($user->getlevel() == 1) {
            return Inertia::render('Admin/profile/Edit', [
                'mustVerifyEmail' => $request->user() instanceof MustVerifyEmail,
                'status' => session('status'),
                'user' => $data

            ]);
        } else {
            return Inertia::render('General/Profile', [
                'mustVerifyEmail' => $request->user() instanceof MustVerifyEmail,
                'status' => session('status'),
                'user' => $data
            ]);
        }
    }

    public function changepassword()
    {
        $user = Auth::user();
        if ($user->getlevel() == 1) {
            return Inertia::render('Admin/profile/Changepassword');
        } elseif ($user->getlevel() == 2) {
        } else {
        }
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        return Redirect::route('profile.edit');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validate([
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
