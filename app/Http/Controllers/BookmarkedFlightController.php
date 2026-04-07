<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\FlightBookingModels\BookmarkedFlight;
use Inertia\Inertia;
use Illuminate\Support\Facades\Auth;

class BookmarkedFlightController extends Controller
{
    /**
     * Display a listing of the user's bookmarked flights.
     */
    public function index()
    {
        $bookmarks = BookmarkedFlight::where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();

        return Inertia::render('Bookings/BookmarkedFlights', [
            'bookmarks' => $bookmarks,
        ]);
    }

    /**
     * Store a newly created bookmark in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'flight_data' => 'required|array',
            'search_data' => 'required|array',
        ]);

        $userId = Auth::id();

        // Prevent duplicate bookmarks for the exact same flight data
        // We can do a simple hash or just JSON compare, but searching JSON in DB can be tricky across dialects.
        // A simple approach is checking if the refNumber or similar unique flight identifier exists in JSON.
        // Since flight_data structure might be large, we'll hash the JSON to check exact duplicates.
        $flightDataJson = json_encode($validated['flight_data']);

        $exists = BookmarkedFlight::where('user_id', $userId)
            ->whereRaw("JSON_EXTRACT(flight_data, '$.refNumber') = ?", [$validated['flight_data']['refNumber'] ?? null])
            ->exists();

        // If your flight_data doesn't consistently have refNumber at the top level, 
        // a fallback duplicate check could be used, but let's just make sure we don't save exact duplicates.
        // To be safer without DB specific JSON queries:
        $existingBookmarks = BookmarkedFlight::where('user_id', $userId)->get();
        $isDuplicate = $existingBookmarks->contains(function ($bookmark) use ($validated) {
            // Using a loose comparison to avoid strict typing issues, or checking specific identifiers
            return json_encode($bookmark->flight_data) === json_encode($validated['flight_data']);
        });

        if ($isDuplicate) {
            return redirect()->back()->with('error', 'Flight is already bookmarked.');
        }

        BookmarkedFlight::create([
            'user_id' => $userId,
            'flight_data' => $validated['flight_data'],
            'search_data' => $validated['search_data'],
        ]);

        return redirect()->back()->with('success', 'Flight bookmarked successfully!');
    }

    /**
     * Remove the specified bookmark from storage.
     */
    public function destroy($id)
    {
        $bookmark = BookmarkedFlight::where('user_id', Auth::id())->findOrFail($id);
        $bookmark->delete();

        return redirect()->back()->with('success', 'Bookmark removed successfully!');
    }
}
