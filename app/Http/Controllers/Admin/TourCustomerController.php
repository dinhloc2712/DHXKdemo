<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TourCustomer;
use App\Models\User;
use App\Models\Department;
use App\Models\Tour;
use Illuminate\Http\Request;

class TourCustomerController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('view_travel');
        $search = $request->query('search');
        $allowedSortFields = ['name', 'phone', 'id_card', 'status', 'created_at'];

        $sortBy = in_array($request->query('sort_by'), $allowedSortFields) ? $request->query('sort_by') : 'id';
        $sortDir = ($request->query('sort_dir') == 'asc') ? 'asc' : 'desc';

        $customers = TourCustomer::query()
            ->with(['user', 'department', 'tour'])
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
        $tours = Tour::all();

        return view('admin.tour-customers.index', compact('customers', 'users', 'departments', 'tours'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'tour_id' => 'nullable|exists:tours,id',
            'email' => 'nullable|email|max:255',
            'gender' => 'nullable|string',
            'id_card' => 'nullable|string|max:20',
            'department_id' => 'nullable|exists:departments,id',
            'user_id' => 'nullable|exists:users,id',
            'source' => 'nullable|string|max:255',
            'status' => 'nullable|string|max:255',
            'deposit_amount' => 'nullable|numeric|min:0',
            'departure_time' => 'nullable|date',
            'departure_location' => 'nullable|string|max:255',
            'destination_location' => 'nullable|string|max:255',
            'note' => 'nullable|string',
            'evaluation' => 'nullable|string',
            'address' => 'nullable|string|max:255',
            'call_description' => 'nullable|string',
            'contact_date' => 'nullable|date',
            'pickup_location' => 'nullable|string|max:255',
            'adult_count' => 'nullable|integer|min:0',
            'child_count' => 'nullable|integer|min:0',
            'infant_count' => 'nullable|integer|min:0',
        ]);

        if (($validated['status'] ?? '') !== 'đã cọc') {
            $validated['deposit_amount'] = null;
        }

        if (!empty($validated['tour_id'])) {
            $tour = Tour::findOrFail($validated['tour_id']);
            $adults = (int)($request->adult_count ?? 1);
            $children = (int)($request->child_count ?? 0);
            $infants = (int)($request->infant_count ?? 0);
            $requestedSeats = $adults + $children + $infants;
            $availableSeats = $tour->max_participants - $tour->total_participants;

            if ($requestedSeats > $availableSeats) {
                return redirect()->back()->withInput()->with('error', "Không đủ chỗ! Tour chỉ còn {$availableSeats} chỗ trống.");
            }
        }

        try {
            $tourCustomer = TourCustomer::create($validated);
            if ($request->has('customers')) {
                foreach ($request->input('customers') as $custData) {
                    if (!empty($custData['name'])) {
                        $tourCustomer->customerTours()->create([
                            'name' => $custData['name'],
                            'birthday' => $custData['birthday'] ?? null,
                            'phone' => $custData['phone'] ?? null,
                            'address' => $custData['address'] ?? null,
                        ]);
                    }
                }
            }
            return redirect()->back()->with('success', 'Đã thêm khách hàng tour thành công!');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Lỗi: ' . $e->getMessage());
        }
    }

    public function update(Request $request, $id)
    {
        $customer = TourCustomer::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'tour_id' => 'nullable|exists:tours,id',
            'email' => 'nullable|email|max:255',
            'gender' => 'nullable|string',
            'id_card' => 'nullable|string|max:20',
            'department_id' => 'nullable|exists:departments,id',
            'user_id' => 'nullable|exists:users,id',
            'source' => 'nullable|string|max:255',
            'status' => 'nullable|string|max:255',
            'deposit_amount' => 'nullable|numeric|min:0',
            'departure_time' => 'nullable|date',
            'departure_location' => 'nullable|string|max:255',
            'destination_location' => 'nullable|string|max:255',
            'note' => 'nullable|string',
            'evaluation' => 'nullable|string',
            'address' => 'nullable|string|max:255',
            'call_description' => 'nullable|string',
            'contact_date' => 'nullable|date',
            'pickup_location' => 'nullable|string|max:255',
            'adult_count' => 'nullable|integer|min:0',
            'child_count' => 'nullable|integer|min:0',
            'infant_count' => 'nullable|integer|min:0',
        ]);

        if (($validated['status'] ?? '') !== 'đã cọc') {
            $validated['deposit_amount'] = null;
        }

        if (!empty($validated['tour_id'])) {
            $tour = Tour::findOrFail($validated['tour_id']);
            $oldAdults = (int)($customer->adult_count ?? 0);
            $oldChildren = (int)($customer->child_count ?? 0);
            $oldInfants = (int)($customer->infant_count ?? 0);
            $oldSeats = $oldAdults + $oldChildren + $oldInfants;

            $newAdults = (int)($request->adult_count ?? 1);
            $newChildren = (int)($request->child_count ?? 0);
            $newInfants = (int)($request->infant_count ?? 0);
            $newSeats = $newAdults + $newChildren + $newInfants;

            $currentTourTotal = $tour->total_participants;
            $availableSeatsWithoutMe = $tour->max_participants - ($currentTourTotal - $oldSeats);

            if ($newSeats > $availableSeatsWithoutMe) {
                return redirect()->back()->withInput()->with('error', "Không thể cập nhật! Số lượng khách mới ({$newSeats}) vượt quá chỗ trống còn lại ({$availableSeatsWithoutMe}).");
            }
        }

        $customer->update($validated);
        if ($request->has('customers')) {
            $customer->customerTours()->delete();
            foreach ($request->input('customers') as $custData) {
                if (!empty($custData['name'])) {
                    $customer->customerTours()->create([
                        'name' => $custData['name'],
                        'birthday' => $custData['birthday'] ?? null,
                        'phone' => $custData['phone'] ?? null,
                        'address' => $custData['address'] ?? null,
                    ]);
                }
            }
        }
        return redirect()->back()->with('success', 'Cập nhật thành công!');
    }

    public function destroy($id)
    {
        TourCustomer::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Đã xóa khách hàng thành công!');
    }
}
