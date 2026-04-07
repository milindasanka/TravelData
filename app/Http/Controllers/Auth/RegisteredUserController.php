<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Currency;
use App\Models\Role;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Inertia\Inertia;
use Inertia\Response;
use App\Models\Wallet;
use App\Models\Business;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): Response
    {
        return Inertia::render('Auth/Register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'avatar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'email' => 'required|string|email|max:255|unique:users,email',
            'role_id' => 'required|exists:roles,id',
            'phone' => 'nullable|string|max:20',
            'balance' => 'nullable|numeric|min:0',
            'currency_id' => 'nullable|exists:currencies,id',
            'nic' => 'nullable|string|max:20',
            // 'email_notification' => 'boolean|default:0',
            // 'sms_notification' =>  'boolean|default:0',
            'passport' => 'nullable|string|max:20',
            'country' => 'nullable|string|max:100',
            'address' => 'nullable|string|max:500',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $authUser = auth()->user();

        if($authUser->role->power_level === 1){
            $business = Business::create();

            Wallet::create([
                'currency_id' => $validated["currency_id"],
                'balance' => 0,
                'business_id' => $business->id
            ]);

            if ($validated['avatar']){
                $avatar = $validated['avatar'];
                $avatar_new_name = time() . $avatar->getClientOriginalName();
                $avatarPath = '/uploads/business/'.$business->id.'/avatar/';
                $avatar->move(public_path($avatarPath), $avatar_new_name);

                $business->avatar = $avatarPath.$avatar_new_name;
                $business->save();
            }

        }else {
            $business = $authUser->business;
        }

        User::create([
            'business_id' => $business->id,
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role_id' => $validated['role_id'],
            'phone' => $validated['phone'],
            'nic' => $validated['nic'] ?? "",
            'passport' => $validated['passport'] ?? "",
            'country' => $validated['country'],
            'address' => $validated['address'],
            'password' => Hash::make($validated['password']),
        ]);

        return redirect()->route('agents.index');
    }
}
