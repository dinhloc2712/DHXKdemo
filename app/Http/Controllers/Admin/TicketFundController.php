<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TicketFund;
use Illuminate\Http\Request;

class TicketFundController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $this->authorize('view_travel');
        $funds = TicketFund::with(['transactions' => function($query) {
            $query->orderBy('transaction_date', 'desc');
        }, 'bookings' => function($query) {
            $query->orderBy('updated_at', 'desc');
        }])->orderBy('created_at', 'desc')->get();

        // Vé hợp lệ: đã thu tiền khách (paid) VÀ chưa xuất quỹ (fund_status = chua_xuat)
        // Bao gồm cả vé có sẵn quỹ nhưng chưa xuất, và vé chưa có quỹ
        $eligibleBookings = \App\Models\Booking::with('ticketFund')
            ->where('customer_payment_status', 'paid')
            ->where('fund_status', 'chua_xuat')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.ticket_funds.index', compact('funds', 'eligibleBookings'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'note' => 'nullable|string'
        ]);

        TicketFund::create($validated);

        return redirect()->route('admin.ticket-funds.index')->with('success', 'Tạo quỹ mới thành công');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, TicketFund $ticketFund)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'note' => 'nullable|string'
        ]);

        $ticketFund->update($validated);

        return redirect()->route('admin.ticket-funds.index')->with('success', 'Cập nhật quỹ thành công');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(TicketFund $ticketFund)
    {
        $ticketFund->delete();
        return redirect()->route('admin.ticket-funds.index')->with('success', 'Xóa quỹ thành công');
    }

    /**
     * Update fund balance with a transaction (Import/Export)
     */
    public function addTransaction(Request $request, TicketFund $ticketFund)
    {
        $validated = $request->validate([
            'type' => 'required|in:import,export',
            'amount' => 'required|numeric|min:0',
            'note' => 'nullable|string'
        ]);

        $amount = $validated['amount'];

        if ($validated['type'] === 'import') {
            $ticketFund->imported_amount += $amount;
            $ticketFund->balance += $amount;
        } else {
            $ticketFund->exported_amount += $amount;
            $ticketFund->balance -= $amount;
        }

        if ($validated['note']) {
            $currentNote = $ticketFund->note;
            $timestamp = date('d/m/Y H:i');
            $typeLabel = $validated['type'] === 'import' ? 'Nhập' : 'Xuất';
            $newEntry = "[{$timestamp}] {$typeLabel}: " . number_format($amount) . " - " . $validated['note'];
            $ticketFund->note = ($currentNote ? $currentNote . "\n" : "") . $newEntry;
        }

        $ticketFund->save();

        return redirect()->route('admin.ticket-funds.index')->with('success', 'Ghi nhận giao dịch thành công');
    }
}
