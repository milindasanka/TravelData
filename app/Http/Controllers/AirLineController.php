<?php

namespace App\Http\Controllers;

use App\Models\AirLine;
use App\Models\BusinessAirline;
use Illuminate\Http\Request;
use App\Models\Business;
use Inertia\Inertia;
use Log;

class AirLineController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:airlines.list')->only('index');
        $this->middleware('permission:airlines.edit')->only('edit');
        $this->middleware('permission:airlines.update')->only('update');
        $this->middleware('permission:airlines.store')->only('store');
        $this->middleware('permission:airlines.destroy')->only('destroy');
    }

    /**
     * Display a listing of airlines.
     */
    public function index(Request $request)
    {
        $user = auth()->user();
        $search = $request->input('search');

        // Base query
        $query = Airline::query();

        // Only show enabled for non-admin
        if ($user->role->power_level != 1) {
            $query->where('status', 'enable');
        }

        // Search filter
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%$search%")
                    ->orWhere('code', 'like', "%$search%");
            });
        }
        $perPage = $request->input('per_page', 10);

        $airlines = $query->orderBy('name')->paginate($perPage)
            ->withQueryString(); // Keep search in pagination links

        if ($user->role->power_level != 1) {
            $airlineIds = $airlines->pluck('id');
            $overrides = BusinessAirline::where('business_id', $user->business_id)
                ->whereIn('air_line_id', $airlineIds)
                ->pluck('status', 'air_line_id');

            foreach ($airlines as $airline) {
                $airline->status = $overrides[$airline->id] ?? 'enable';
            }
        }

        $markup = Business::select('markup_type', 'markup_value')->where('id', $user->business_id)->first();


        return Inertia::render('Airlines/index', [
            'airlines' => $airlines,
            'search' => $search,
            'markup' => $markup,
            'can_edit' => $user->role->power_level == 1
        ]);
    }


    /**
     * Show the form for editing an airline.
     */
    public function edit($id)
    {
        $user = auth()->user();

        // Only power level 1 can edit
        if ($user->role->power_level != 1) {
            abort(403, 'Unauthorized.');
        }

        $airline = Airline::findOrFail($id);

        return Inertia::render('Airlines/Edit', [
            'airline' => $airline
        ]);
    }


    /**
     * Update the airline record.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'nullable|string|max:255',
            'logo' => 'nullable|image|mimes:jpg,png,jpeg,webp|max:1024',
            // 'code' => 'nullable|string|max:10|unique:air_lines,code,' . ($airline->id ?? null),
            'status' => 'required|in:enable,disable',
            // 'commission' => 'required|numeric|min:0|max:100',
        ]);

        $user = auth()->user();
        $data = $request->all();

        // Restrict update to power level 1
        if ($user->role->power_level != 1) {
            $this->enableDisableForBusiness($data, $id);
        } else {
            $airline = Airline::findOrFail($id);

            if ($airline->logo != null && $request->hasFile('logo')) {
                if (file_exists(public_path($airline->logo))) {
                    unlink(public_path($airline->logo));
                }
            }

            // Handle logo update
            // if ($request->hasFile('logo')) {
            //     $avatar = $request->logo;
            //     $avatar_new_name = time() . $avatar->getClientOriginalName();
            //     $avatarPath = '/uploads/airlines/';
            //     $avatar->move(public_path($avatarPath), $avatar_new_name);

            //     $airline->logo = $avatarPath . $avatar_new_name;
            // }
            Log::info($request->all());
            if ($request->hasFile('logo')) {
                $avatar = $request->logo;
                $slugName = \Illuminate\Support\Str::slug($request->name);
                $extension = $avatar->getClientOriginalExtension();
                $avatar_new_name = $slugName . '.' . $extension;
                $avatarPath = '/images/AirLineImages/';
                $avatar->move(public_path($avatarPath), $avatar_new_name);

                $airline->logo = $avatarPath . $avatar_new_name;
                $airline->save();
            }


            if ($request->name) {
                $airline->name = $request->name;
            }

            if ($request->code) {
                $airline->code = $request->code;
            }

            if ($request->status) {
                $airline->status = $request->status;
            }

            if ($request->commission) {
                $airline->commission = $request->commission;
            }

            $airline->save();
        }





        return response()->json([
            'message' => 'Airline updated successfully.',
            'airline' => $airline
        ]);
    }

    /**
     * Store a new airline (Only power level 1).
     */
    public function store(Request $request)
    {
        $user = auth()->user();

        if ($user->role->power_level != 1) {
            abort(403, 'Unauthorized.');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'logo' => 'nullable|image|mimes:jpg,png,jpeg,webp|max:2048',
            'code' => 'required|string|max:10|unique:air_lines,code',
            'status' => 'required|in:enable,disable',
            'commission' => 'required|numeric|min:0|max:100',
        ]);



        $airline = Airline::create([
            'name' => $request->name,
            'code' => $request->code,
            'status' => $request->status,
            'commission' => $request->commission,
        ]);

        if ($request->hasFile('logo')) {

            $avatar = $request->logo;
            $slugName = \Illuminate\Support\Str::slug($request->name);
            $extension = $avatar->getClientOriginalExtension();
            $avatar_new_name = $slugName . '.' . $extension;
            $avatarPath = '/images/AirLineImages/';
            $avatar->move(public_path($avatarPath), $avatar_new_name);


            $airline->logo = $avatarPath . $avatar_new_name;
            $airline->save();
        }

        return response()->json([
            'message' => 'Airline created successfully.',
            'airline' => $airline
        ]);
    }


    private function enableDisableForBusiness($request, $airlineId)
    {
        $user = auth()->user();

        $airline = Airline::where('id', $airlineId)
            ->where('status', 'enable')
            ->first();

        if (!$airline) {
            return response()->json(['error' => 'Airline disabled globally'], 403);
        }

        $businessAirline = BusinessAirline::updateOrCreate(
            [
                'business_id' => $user->business_id,
                'air_line_id' => $airlineId
            ],
            [
                'status' => $request['status']
            ]
        );

        //    return response()->json([
        //        'message' => 'Updated for business',
        //        'data' => $businessAirline
        //    ]);
    }

    /**
     * Delete airline (Only highest power).
     */
    public function destroy($id)
    {
        $user = auth()->user();

        if ($user->role->power_level != 1) {
            abort(403, 'Unauthorized.');
        }

        $airline = Airline::findOrFail($id);

        if ($airline->logo != null) {
            if (file_exists(public_path($airline->logo))) {
                unlink(public_path($airline->logo));
            }
        }

        $airline->delete();
    }
}
