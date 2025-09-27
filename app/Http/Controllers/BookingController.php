<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Venue;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function __construct()
    {
        //$this->middleware('auth');
    }

    public function index()
    {
        // Super Admin or Support Admin can see all bookings
        if (auth()->user()->privilege == 1 || auth()->user()->privilege == 2) {
            $bookings = Booking::with('user', 'venue')->latest()->get();
        } else {
            // Normal user can only see their own bookings
            $bookings = Booking::with('venue')
                ->where('user_id', auth()->id())
                ->latest()
                ->get();
        }
        return view('bookings.index', compact('bookings'));
    }

    public function create()
    {
        $venues = Venue::all();
        return view('bookings.create', compact('venues'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'venue_id'   => 'required|exists:venues,id',
            'start_time' => 'required|date|after:now',
            'end_time'   => 'required|date|after:start_time',
        ]);

        // Check for overlapping bookings
        $conflict = Booking::where('venue_id', $request->venue_id)
            ->where(function ($query) use ($request) {
                $query->whereBetween('start_time', [$request->start_time, $request->end_time])
                      ->orWhereBetween('end_time', [$request->start_time, $request->end_time])
                      ->orWhere(function ($q) use ($request) {
                          $q->where('start_time', '<=', $request->start_time)
                            ->where('end_time', '>=', $request->end_time);
                      });
            })
            ->exists();

        if ($conflict) {
            return back()
                ->withInput()
                ->withErrors(['time' => 'This venue is already booked during the selected time.']);
        }

        Booking::create([
            'user_id'    => auth()->id(),
            'venue_id'   => $request->venue_id,
            'start_time' => $request->start_time,
            'end_time'   => $request->end_time,
        ]);

        return redirect()->route('bookings.index')
            ->with('success', 'Booking created successfully.');
    }

    public function edit(Booking $booking)
    {
        // Restrict edit if not owner and not admin
        if (auth()->user()->privilege == 3 && $booking->user_id != auth()->id()) {
            abort(403, 'Unauthorized');
        }
        $venues = Venue::all();
        return view('bookings.edit', compact('booking','venues'));
    }

    public function update(Request $request, Booking $booking)
    {
        if (auth()->user()->privilege == 3 && $booking->user_id != auth()->id()) {
            abort(403, 'Unauthorized');
        }

        $request->validate([
            'venue_id'   => 'required|exists:venues,id',
            'start_time' => 'required|date|after:now',
            'end_time'   => 'required|date|after:start_time',
        ]);

        // Check for overlapping bookings, excluding current booking
        $conflict = Booking::where('venue_id', $request->venue_id)
            ->where('id', '!=', $booking->id)
            ->where(function ($query) use ($request) {
                $query->whereBetween('start_time', [$request->start_time, $request->end_time])
                      ->orWhereBetween('end_time', [$request->start_time, $request->end_time])
                      ->orWhere(function ($q) use ($request) {
                          $q->where('start_time', '<=', $request->start_time)
                            ->where('end_time', '>=', $request->end_time);
                      });
            })
            ->exists();

        if ($conflict) {
            return back()
                ->withInput()
                ->withErrors(['time' => 'This venue is already booked during the selected time.']);
        }

        $booking->update([
            'venue_id'   => $request->venue_id,
            'start_time' => $request->start_time,
            'end_time'   => $request->end_time,
        ]);

        return redirect()->route('bookings.index')
            ->with('success', 'Booking updated successfully.');
    }

    public function destroy(Booking $booking)
    {
        if (auth()->user()->privilege == 3 && $booking->user_id != auth()->id()) {
            abort(403, 'Unauthorized');
        }
        $booking->delete();
        return redirect()->route('bookings.index')
            ->with('success', 'Booking deleted successfully.');
    }
}
