<?php

namespace App\Http\Controllers\AdminControllers;

use App\Http\Controllers\Controller;
use App\Models\Business;
use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Log;

class SubAgentProfileController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {

        $user = auth()->user();
        $agent = json_decode($request->agent, true);
        $markup = Business::select('markup_type', 'markup_value')->where('id', $user->business_id)->first();
         return Inertia::render(
            'Admin/SubAgentProfile/SubAgentProfile',
            [
                'agent' => $agent,
                'markup' => $markup,
                'authUser' => Auth::user()
            ]
        );
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    public function users(string $id): JsonResponse
    {
        $business = Business::with('users.role')->findOrFail($id);

        $businessRole = Role::find($business->users->first()->role_id);
        $rolesBelow = Role::where('power_level', '>', $businessRole->power_level)->get();

        return response()->json([
            'business' => $business,
            'users' => $business->users,
            'roles' => $rolesBelow,
        ]);

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email',
            'role_id' => 'required|exists:roles,id',
            'phone' => 'nullable|string|max:20',
            'nic' => 'nullable|string|max:20',
            // 'email_notification' => 'boolean|default:0',
            // 'sms_notification' =>  'boolean|default:0',
            'passport' => 'nullable|string|max:20',
            'country' => 'nullable|string|max:100',
            'address' => 'nullable|string|max:500',
            'password' => 'required|string|min:8|confirmed',
        ]);


        $business = Business::find($request->agent_id);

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


    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
        log::info($request->all());
        $business = Business::findOrFail($request->agent_id);

        $validated = $request->validate([
            'markup_type' => 'required',
            'markup_value' => 'required|numeric|min:0',
        ]);

        $business->update([
            'markup_type' => $validated['markup_type'],
            'markup_value' => $validated['markup_value'],
        ]);

        // return redirect()->back()->with('success', 'Business Updated Successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $business = Business::findOrFail($id);

        // soft delete
        $business->delete();

        return redirect()->back()->with('success', 'Business Suspended');
    }

    /**
     * Restore a soft-deleted business.
     */
    public function restore(string $id)
    {
        $business = Business::withTrashed()->findOrFail($id);

        $business->restore();

        return redirect()->back()->with('success', 'Business Unsuspended');
    }
}
