<?php

namespace App\Http\Middleware;

use App\Models\Level;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that is loaded on the first page visit.
     *
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Determine the current asset version.
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Define the props that are shared by default.
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        //ambil route dashboard dinamis sesuai divisi
        $user = Auth::user();
        $level = null;
        $division = null;
        $position = null;
        $supervisor = null;
        $role = null;
        $web = [];
        $api = [];

        if ($user) {
            $level = $user->getlevel();
            $division = $user->getdivision();
            $position = $user->getposition();
            $role = $user->getrole() ?? null;
            $supervisor = $user->getsupervisor() ?? null;
            $web = $user->getpermissionweb($position) ?? [];
            $api = $user->getpermissionapi($position) ?? [];
        }
        return [
            ...parent::share($request),
            'auth' => [
                'user' => $request->user(),
                'level' => $level,
                'division' => $division,
                'position' => $position,
                'role' => $role,
                'supervisor' => $supervisor,
                'web' => $web,
                'api' => $api,
                //shere route melalui inertia
                'dashboard' => 'dashboard'
            ],
        ];
    }
}
