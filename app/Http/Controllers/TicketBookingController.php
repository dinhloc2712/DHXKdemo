<?php

namespace App\Http\Controllers;

use App\Models\TicketCustomer;
use Illuminate\Http\Request;

class TicketBookingController extends Controller
{
    /**
     * Handle public ticket booking form submission.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone_number' => 'required|string|max:20',
            'departure' => 'required|string|max:255',
            'destination' => 'required|string|max:255',
            'departure_date' => 'required|date',
            'ticket_type' => 'required|string|in:1 chiều,khứ hồi',
            'participant_count' => 'required|integer|min:1',
            'referrer' => 'nullable|string|max:255',
            'address' => 'nullable|string',
        ]);

        try {
            TicketCustomer::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'phone' => $validated['phone_number'],
                'departure_location' => $validated['departure'],
                'destination_location' => $validated['destination'],
                'departure_time' => $validated['departure_date'],
                'type' => $validated['ticket_type'],
                'pax' => $validated['participant_count'],
                'referrer' => $validated['referrer'],
                'note' => $validated['address'], // 'address' in form is used for 'note' in table
                'status' => 'Đang chờ xử lý',
                'source' => 'Phòng vé (Website)',
            ]);

            return back()->with('success', 'Cảm ơn bạn đã đặt vé. KBTECH sẽ liên hệ lại với bạn sớm nhất!');
        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'Có lỗi xảy ra: ' . $e->getMessage());
        }
    }
}
