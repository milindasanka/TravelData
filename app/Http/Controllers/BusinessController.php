<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use App\Models\Role;
use App\Models\Currency;
use App\Models\Business;
use App\Models\Transaction;
use Inertia\Inertia;
use Inertia\Response;
use App\Models\Wallet;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Log;

class BusinessController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $authUser = auth()->user();
        $search   = $request->input('search');
        $perPage  = $request->input('per_page', 10);

        // Subquery: get first user id per business
        $firstUserSubQuery = User::selectRaw('MIN(id)')
            ->groupBy('business_id');

        $query = User::whereIn('id', $firstUserSubQuery)
            ->with([
                // include `status` so it's available on the eager-loaded `business`
                'business:id,agent_code,business_name,status,markup_type,markup_value',
                'business.wallet:id,business_id,balance,currency_id',
                'business.wallet.currency:id,key',
            ]);

        // Search
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhereHas('business', function ($b) use ($search) {
                        $b->where('agent_code', 'like', "%{$search}%");
                    });
            });
        }

        $agents = $query
            ->orderBy('name')
            ->paginate($perPage)
            ->withQueryString();

        // Transform for frontend
        $agents->through(function ($user) {
            return [
                'id'         => $user->id,
                'name'       => $user->name,
                'email'      => $user->email,
                'phone'      => $user->phone,

                'agent_code' => $user->business?->agent_code,

                'currency'   => $user->business?->wallet?->currency?->key ?? 'N/A',
                'balance'    => $user->business?->wallet?->balance ?? 0,
                'markup_type' => $user->business?->markup_type,
                'markup_value' => $user->business?->markup_value,
                'status'     => $user->business?->status == 1 ? 'enable':'disable',
            ];
        });


        return Inertia::render('Agents/index', [
            'agents' => $agents,
            'search' => $search,
        ]);
    }



    /**
     * Show the form for creating a new resource.
     */
    public function create() {}

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request) {}

    /**
     * Display the specified resource.
     */
    public function show(Airline $airline) {}

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Airline $airline) {}

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Airline $airline) {}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Airline $airline) {}

    public function addSubAgent()
    {
        $authUser = auth()->user();

        $authRole = Role::find($authUser->role_id);

        $roles = Role::where('power_level', '>', $authRole->power_level)
            ->orderBy('power_level')
            ->get();

        $currencies = Currency::all();

        return Inertia::render('Agents/AddAgent', [
            'roles' => $roles,
            'currencies' => $currencies
        ]);
    }

    public function storeSubAgent(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'avatar' => 'nullable|image|mimes:jpg,jpeg,png,PNG,JPG,JPEG|max:2048',
            'email' => 'required|string|email|max:255|unique:users,email',
            'role_id' => 'required|exists:roles,id',
            'phone' => 'nullable|string|max:20',
            'balance' => 'nullable|numeric|min:0',
            'currency_id' => 'required|exists:currencies,id',
            'nic' => 'nullable|string|max:20',
            // 'email_notification' => 'boolean|default:0',
            // 'sms_notification' =>  'boolean|default:0',
            'passport' => 'nullable|string|max:20',
            'country' => 'nullable|string|max:100',
            'address' => 'nullable|string|max:500',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $authUser = auth()->user();
        
        // Log for debugging
        Log::info('Create Sub Agent', [
            'auth_user_id' => $authUser->id,
            'power_level' => $authUser->role->power_level,
            'power_level_type' => gettype($authUser->role->power_level),
        ]);

        // Use == instead of === to handle string/int comparison
        if ($authUser->role->power_level == 1) {
            $business = Business::create();
            
            Log::info('Business created for sub-agent', ['business_id' => $business->id]);

            Wallet::create([
                'currency_id' => $validated["currency_id"],
                'balance' => 0,
                'business_id' => $business->id
            ]);

            // Handle avatar upload if provided
            if ($request->hasFile('avatar')) {
                $avatar = $request->file('avatar');
                $avatar_new_name = time() . '_' . $avatar->getClientOriginalName();
                $avatarPath = '/uploads/business/' . $business->id . '/avatar/';
                $avatar->move(public_path($avatarPath), $avatar_new_name);

                $business->avatar = $avatarPath . $avatar_new_name;
                $business->save();
            }
        } else {
            $business = $authUser->business;
            Log::info('Using existing business for sub-agent', ['business_id' => $business?->id]);
        }

        User::create([
            'business_id' => $business->id,
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role_id' => $validated['role_id'],
            'phone' => $validated['phone'],
            'nic' => $validated['nic'],
            'passport' => $validated['passport'],
            'country' => $validated['country'],
            'address' => $validated['address'],
            'password' => Hash::make($validated['password']),
        ]);

        return redirect()->route('agents.index');
    }

    public function updateAgentMarkup(Request $request)
    {
        $authUser = auth()->user();
        $business = $authUser->business;

        Business::where('id', $business->id)->update([
            'markup_type'  => $request->type,
            'markup_value' => $request->value,
        ]);
    }
}
