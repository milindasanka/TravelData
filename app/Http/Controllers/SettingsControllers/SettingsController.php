<?php

namespace App\Http\Controllers\SettingsControllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

use App\Models\User;
use App\Models\Role;
use App\Models\Currency;

class SettingsController extends Controller
{

    public function getUsers(Request $request): Response
    {
        $businessId = auth()->user()->business_id;

        $users = User::with(['role', 'business.wallet.currency'])
            ->where('business_id', $businessId)
            ->orderBy('id', 'asc')
            ->get();

        // Attach wallet info safely
        $users->transform(function ($user) {
            $wallet = $user->business?->wallet;

            return [
                'id'       => $user->id,
                'name'     => $user->name,
                'email'    => $user->email,
                'phone'    => $user->phone,
                'role'     => $user->role,
                'wallet'   => [
                    'balance'  => $wallet?->balance ?? 0,
                    'currency' => $wallet?->currency?->code ?? 'N/A',
                ],
                'created_at' => $user->created_at,
            ];
        });

        return Inertia::render('Settings/Users/Users', [
            'users' => $users,
        ]);
    }


    public function addUser(Request $request): Response
    {
        $authUser = auth()->user();

        $authRole = Role::find($authUser->role_id);

        $roles = Role::where('power_level', '>', $authRole->power_level)
            ->orderBy('power_level')
            ->get();

        $currencies = Currency::all();

        return Inertia::render('Settings/Users/AddUser', [
            'roles' => $roles,
            'currencies' => $currencies
        ]);
    }

    public function viewSettings(Request $request): Response
    {
        return Inertia::render('Settings/Settings');
    }
}
