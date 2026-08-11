<?php

namespace App\Http\Controllers;

use App\Models\Tour;
use App\Models\TourCustomer;
use Illuminate\Http\Request;

class PublicTourBookingController extends Controller
{
    /**
     * Handle public tour booking form submission.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'tour_id' => 'required|exists:tours,id',
            'customer_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'travel_date' => 'required|date',
            'pickup_location' => 'nullable|string|max:255',
            'adult_count' => 'required|integer|min:0',
            'child_count' => 'required|integer|min:0',
            'infant_count' => 'required|integer|min:0',
        ]);

        $tour = Tour::findOrFail($validated['tour_id']);
        $adults = (int)$validated['adult_count'];
        $children = (int)$validated['child_count'];
        $infants = (int)$validated['infant_count'];
        $requestedSeats = $adults + $children + $infants;
        $availableSeats = $tour->max_participants - $tour->total_participants;

        if ($requestedSeats > $availableSeats) {
            return back()->withInput()->with('error', "Không đủ chỗ! Tour chỉ còn {$availableSeats} chỗ trống.");
        }

        try {
            TourCustomer::create([
                'tour_id' => $validated['tour_id'],
                'name' => $validated['customer_name'],
                'phone' => $validated['phone'],
                'departure_time' => $validated['travel_date'],
                'pickup_location' => $validated['pickup_location'],
                'adult_count' => $validated['adult_count'],
                'child_count' => $validated['child_count'],
                'infant_count' => $validated['infant_count'],
                'source' => 'Website',
                'status' => 'Chưa liên hệ',
            ]);

            return back()->with('success', 'Cảm ơn bạn đã đặt tour. KBTECH sẽ liên hệ lại với bạn sớm nhất!');
        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'Có lỗi xảy ra: ' . $e->getMessage());
        }
    }
}
