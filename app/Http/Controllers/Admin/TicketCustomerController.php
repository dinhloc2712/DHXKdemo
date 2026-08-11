<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TicketCustomer;
use App\Models\User;
use App\Models\Department;
use Illuminate\Http\Request;

class TicketCustomerController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('view_travel');
        $search = $request->query('search');
        $allowedSortFields = ['name', 'phone', 'id_card', 'status', 'created_at'];

        $sortBy = in_array($request->query('sort_by'), $allowedSortFields) ? $request->query('sort_by') : 'id';
        $sortDir = ($request->query('sort_dir') == 'asc') ? 'asc' : 'desc';

        $customers = TicketCustomer::query()
            ->with(['user', 'department'])
            ->when($search, function ($query, $search) {
                return $query->where(function ($q) use ($search) {
                    $q->where('name', 'LIKE', "%{$search}%")
                        ->orWhere('phone', 'LIKE', "%{$search}%")
                        ->orWhere('email', 'LIKE', "%{$search}%");
                });
            })
            ->orderBy($sortBy, $sortDir)
            ->paginate(15)
            ->withQueryString();

        $users = User::all();
        $departments = Department::all();
        $ticketFunds = \App\Models\TicketFund::all();

        return view('admin.ticket-customers.index', compact('customers', 'users', 'departments', 'ticketFunds'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'type' => 'required|string|in:1 chiều,khứ hồi',
            'email' => 'nullable|email|max:255',
            'gender' => 'nullable|string',
            'id_card' => 'nullable|string|max:20',
            'department_id' => 'nullable|exists:departments,id',
            'user_id' => 'nullable|exists:users,id',
            'source' => 'nullable|string|max:255',
            'status' => 'nullable|string|max:255',
            'departure_time' => 'nullable|date',
            'departure_location' => 'nullable|string|max:255',
            'destination_location' => 'nullable|string|max:255',
            'note' => 'nullable|string',
            'evaluation' => 'nullable|string',
            'address' => 'nullable|string|max:255',
            'call_description' => 'nullable|string',
            'contact_date' => 'nullable|date',
            'pax' => 'nullable|integer|min:1',
            'referrer' => 'nullable|string|max:255',
        ]);

        try {
            TicketCustomer::create($validated);
            return redirect()->back()->with('success', 'Đã thêm khách hàng vé thành công!');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Lỗi: ' . $e->getMessage());
        }
    }

    public function update(Request $request, $id)
    {
        $customer = TicketCustomer::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'type' => 'required|string|in:1 chiều,khứ hồi',
            'email' => 'nullable|email|max:255',
            'gender' => 'nullable|string',
            'id_card' => 'nullable|string|max:20',
            'department_id' => 'nullable|exists:departments,id',
            'user_id' => 'nullable|exists:users,id',
            'source' => 'nullable|string|max:255',
            'status' => 'nullable|string|max:255',
            'departure_time' => 'nullable|date',
            'departure_location' => 'nullable|string|max:255',
            'destination_location' => 'nullable|string|max:255',
            'note' => 'nullable|string',
            'evaluation' => 'nullable|string',
            'address' => 'nullable|string|max:255',
            'call_description' => 'nullable|string',
            'contact_date' => 'nullable|date',
            'pax' => 'nullable|integer|min:1',
            'referrer' => 'nullable|string|max:255',
        ]);

        $customer->update($validated);
        return redirect()->back()->with('success', 'Cập nhật thành công!');
    }

    public function updateStatus(Request $request, $id)
    {
        $customer = TicketCustomer::findOrFail($id);
        $customer->update(['status' => $request->status]);

        if ($request->ajax()) {
            return response()->json(['success' => true, 'message' => 'Cập nhật trạng thái thành công!']);
        }

        return redirect()->back()->with('success', 'Cập nhật trạng thái thành công!');
    }

    public function destroy($id)
    {
        TicketCustomer::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Đã xóa khách hàng thành công!');
    }
}
