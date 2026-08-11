<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Models\Worker;
use App\Models\TourCustomer;
use App\Models\TicketCustomer;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    /**
     * Store a new contact submission from the frontend.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone_number' => 'required|string|max:20',
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string|max:500',
            'demand' => 'nullable|string|max:255',
        ]);

        // Save to Contacts table
        Contact::create($validated);

        // Map demand: "Học ngoại ngữ" => "Khóa học"
        $demand = $request->demand;
        if ($demand === 'Học ngoại ngữ') {
            $demand = 'Khóa học';
        }

        // Save to Workers table
        Worker::create([
            'name' => $request->name,
            'phone' => $request->phone_number,
            'email' => $request->email,
            'address' => $request->address,
            'demand' => $demand,
            'source' => 'Website Contact Form',
            'status' => 'Đang chờ xử lý',
        ]);

        // Specific handling for Travel and Tickets
        if ($request->demand === 'Du lịch') {
            TourCustomer::create([
                'name' => $request->name,
                'phone' => $request->phone_number,
                'email' => $request->email,
                'address' => $request->address,
                'status' => 'Đang chờ xử lý',
                'source' => 'Website Contact Form',
            ]);
        } elseif ($request->demand === 'Vé máy bay') {
            TicketCustomer::create([
                'name' => $request->name,
                'phone' => $request->phone_number,
                'email' => $request->email,
                'address' => $request->address,
                'status' => 'Đang chờ xử lý',
                'source' => 'Website Contact Form',
            ]);
        }

        return back()->with('success', 'Cảm ơn bạn đã để lại thông tin. KBTECH sẽ liên hệ lại với bạn sớm nhất!');
    }
}
