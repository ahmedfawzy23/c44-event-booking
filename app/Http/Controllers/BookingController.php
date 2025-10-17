<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Booking;
use Illuminate\Http\Request;
use App\Http\Resources\BookingResource;

class BookingController extends Controller
{
    public function index()
    {
        return (BookingResource::collection(Booking::paginate(10)));
    }

    public function show(Booking $booking)
    {
        return new BookingResource($booking);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'event_id' => 'required|exists:events,id',
            'user_id' => 'required|exists:users,id',
        ]);

        $event = Event::findOrFail($data['event_id']);
        if (!$event->is_active) {
            return response()->json(['message' => 'Cannot book an inactive event.'], 400);
        }
        if (Booking::where('event_id', $data['event_id'])->where('user_id', $data['user_id'])->exists()) {
            return response()->json(['message' => 'You have already booked this event.'], 400);
        }
        if ($event->available_seats <= 0) {
            return response()->json(['message' => 'No available seats for this event.'], 400);
        }
        $booking = Booking::create($data);
        $event->decrement('available_seats');
        return response()->json(['message' => 'Booking created successfully.', 'booking' => new BookingResource($booking)], 201);
    }

    public function update(Request $request, Booking $booking)
    {
        $data = $request->validate([
            'status' => 'required|in:confirmed,cancelled',
        ]);

        if ($data['status'] === 'confirmed') {
            $event = Event::findOrFail($booking->event_id);
            if ($event->available_seats <= 0) {
                return response()->json(['message' => 'No available seats to confirm this booking.'], 400);
            }
            $event->decrement('available_seats');
        } elseif ($data['status'] === 'cancelled') {
            $event = Event::findOrFail($booking->event_id);
            $event->increment('available_seats');
        }

        $booking->update($data);
        return response()->json(['message' => 'Booking updated successfully.', 'booking' => new BookingResource($booking)], 200);
    }

    public function toggle(Booking $booking)
    {
        $booking->is_active = !$booking->is_active;
        $booking->save();
        return response()->json(['message' => 'Booking status toggled successfully.', 'is_active' => $booking->is_active], 200);
    }
}
