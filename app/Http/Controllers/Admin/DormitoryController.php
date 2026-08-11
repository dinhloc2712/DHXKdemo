<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dormitory;
use App\Models\StudentProfile;
use Illuminate\Http\Request;

class DormitoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $this->authorize('view_dormitory');
        $query = Dormitory::with('studentProfiles');

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where('room_number', 'like', "%{$search}%")
                  ->orWhere('room_type', 'like', "%{$search}%");
        }

        $dormitories = $query->latest()->paginate(15);

        // Calculate KTX statistics
        $allDorms = Dormitory::with('studentProfiles')->get();
        $totalRooms = $allDorms->count();
        $totalStudents = 0;
        $maleStudents = 0;
        $femaleStudents = 0;

        foreach ($allDorms as $dorm) {
            $count = $dorm->studentProfiles->count();
            $totalStudents += $count;
            if ($dorm->room_type === 'nam') {
                $maleStudents += $count;
            } elseif ($dorm->room_type === 'nữ') {
                $femaleStudents += $count;
            }
        }

        $stats = (object) [
            'total_rooms' => $totalRooms,
            'total_students' => $totalStudents,
            'male_students' => $maleStudents,
            'female_students' => $femaleStudents,
        ];

        return view('admin.dormitories.index', compact('dormitories', 'stats'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $this->authorize('create_dormitory');
        $students = StudentProfile::select('id', 'full_name', 'student_code')->get();
        return view('admin.dormitories.create', compact('students'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->authorize('create_dormitory');
        $validated = $request->validate([
            'room_number'            => 'required|string|max:255',
            'bed_count'              => 'required|integer|min:0',
            'available_beds'         => 'required|integer|min:0',
            'room_type'              => 'nullable|string|in:nam,nữ',
            'last_electricity_index' => 'required|integer|min:0',
            'electricity_price'      => 'required|integer|min:0',
            'water_price'            => 'required|integer|min:0',
            'student_profile_ids'    => 'nullable|array',
            'check_in_dates'         => 'nullable|array',
            'check_in_dates.*'       => 'nullable|date',
        ]);

        \Illuminate\Support\Facades\DB::transaction(function () use ($validated) {
            $studentIds = $validated['student_profile_ids'] ?? [];
            $checkInDates = $validated['check_in_dates'] ?? [];
            unset($validated['student_profile_ids'], $validated['check_in_dates']);

            $dorm = Dormitory::create($validated);

            foreach ($studentIds as $sid) {
                \App\Models\DormitoryStudentHistory::where('student_profile_id', $sid)
                    ->where('status', 'active')
                    ->update([
                        'check_out_date' => now()->toDateString(),
                        'status' => 'transferred'
                    ]);

                $checkInDate = $checkInDates[$sid] ?? now()->toDateString();

                \App\Models\DormitoryStudentHistory::create([
                    'dormitory_id' => $dorm->id,
                    'student_profile_id' => $sid,
                    'check_in_date' => $checkInDate,
                    'status' => 'active',
                ]);
            }

            // Recalculate available_beds
            $activeCount = count($studentIds);
            $dorm->update(['available_beds' => max(0, $dorm->bed_count - $activeCount)]);

            // Recalculate other affected dorms' available_beds
            $otherDorms = Dormitory::all();
            foreach ($otherDorms as $otherDorm) {
                if ((int)$otherDorm->id !== (int)$dorm->id) {
                    $otherDorm->update(['available_beds' => max(0, $otherDorm->bed_count - $otherDorm->activeHistories()->count())]);
                }
            }
        });

        return redirect()->route('admin.dormitories.index')->with('success', 'Thêm phòng KTX thành công.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Dormitory $dormitory)
    {
        $this->authorize('update_dormitory');
        $students = StudentProfile::select('id', 'full_name', 'student_code')->get();
        return view('admin.dormitories.edit', compact('dormitory', 'students'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Dormitory $dormitory)
    {
        $this->authorize('update_dormitory');
        $validated = $request->validate([
            'room_number'            => 'required|string|max:255',
            'bed_count'              => 'required|integer|min:0',
            'available_beds'         => 'required|integer|min:0',
            'room_type'              => 'nullable|string|in:nam,nữ',
            'last_electricity_index' => 'required|integer|min:0',
            'electricity_price'      => 'required|integer|min:0',
            'water_price'            => 'required|integer|min:0',
            'student_profile_ids'    => 'nullable|array',
            'check_in_dates'         => 'nullable|array',
            'check_in_dates.*'       => 'nullable|date',
        ]);

        \Illuminate\Support\Facades\DB::transaction(function () use ($validated, $dormitory) {
            $studentIds = array_map('intval', $validated['student_profile_ids'] ?? []);
            $checkInDates = $validated['check_in_dates'] ?? [];
            unset($validated['student_profile_ids'], $validated['check_in_dates']);

            $dormitory->update($validated);

            // Get current active students in this room
            $currentActiveIds = $dormitory->activeHistories()->pluck('student_profile_id')->toArray();

            // Students to remove (they were active but not in new list)
            $toRemove = array_diff($currentActiveIds, $studentIds);
            foreach ($toRemove as $sid) {
                \App\Models\DormitoryStudentHistory::where('dormitory_id', $dormitory->id)
                    ->where('student_profile_id', $sid)
                    ->where('status', 'active')
                    ->update([
                        'check_out_date' => now()->toDateString(),
                        'status' => 'completed'
                    ]);
            }

            // Students to add or update (they are in new list)
            foreach ($studentIds as $sid) {
                $checkInDate = $checkInDates[$sid] ?? now()->toDateString();

                if (in_array($sid, $currentActiveIds)) {
                    // Already in room, check if check_in_date needs updating!
                    \App\Models\DormitoryStudentHistory::where('dormitory_id', $dormitory->id)
                        ->where('student_profile_id', $sid)
                        ->where('status', 'active')
                        ->update([
                            'check_in_date' => $checkInDate
                        ]);
                } else {
                    // Checkout from other rooms first
                    \App\Models\DormitoryStudentHistory::where('student_profile_id', $sid)
                        ->where('status', 'active')
                        ->update([
                            'check_out_date' => now()->toDateString(),
                            'status' => 'transferred'
                        ]);

                    \App\Models\DormitoryStudentHistory::create([
                        'dormitory_id' => $dormitory->id,
                        'student_profile_id' => $sid,
                        'check_in_date' => $checkInDate,
                        'status' => 'active',
                    ]);
                }
            }

            // Recalculate available beds for all rooms to make sure it's accurate
            $allDorms = Dormitory::all();
            foreach ($allDorms as $dorm) {
                $activeCount = $dorm->activeHistories()->count();
                $dorm->update(['available_beds' => max(0, $dorm->bed_count - $activeCount)]);
            }
        });

        return redirect()->route('admin.dormitories.index')->with('success', 'Cập nhật phòng KTX thành công.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Dormitory $dormitory)
    {
        $this->authorize('delete_dormitory');
        $dormitory->delete();
        return redirect()->route('admin.dormitories.index')->with('success', 'Xóa phòng KTX thành công.');
    }

    public function storeBill(Request $request, Dormitory $dormitory)
    {
        $this->authorize('update_dormitory');
        $validated = $request->validate([
            'billing_month'          => 'required|string|regex:/^\d{4}-\d{2}$/',
            'old_electricity_index'  => 'required|integer|min:0',
            'new_electricity_index'  => 'required|integer|min:0',
            'electricity_price'      => 'required|integer|min:0',
            'water_price'            => 'required|integer|min:0',
        ]);

        $billingMonth = $validated['billing_month'];

        // Check if a bill already exists for this room and month
        $exists = \App\Models\DormitoryUtilityBill::where('dormitory_id', $dormitory->id)
            ->where('billing_month', $billingMonth)
            ->exists();

        if ($exists) {
            return back()->withErrors(['billing_month' => "Hóa đơn KTX tháng {$billingMonth} của phòng này đã tồn tại."]);
        }

        // Get currently active students in this room
        $students = $dormitory->studentProfiles;
        $N = $students->count();

        $consumption = max(0, $validated['new_electricity_index'] - $validated['old_electricity_index']);
        $totalElectricityCost = $consumption * $validated['electricity_price'];
        
        $elecPerStudent = $N > 0 ? (int) round($totalElectricityCost / $N) : 0;
        $waterPrice = $validated['water_price'];

        $details = [];
        foreach ($students as $student) {
            $details[] = [
                'id' => $student->id,
                'student_code' => $student->student_code,
                'full_name' => $student->full_name,
                'electricity_share' => $elecPerStudent,
                'water_share' => $waterPrice,
                'total_share' => $elecPerStudent + $waterPrice,
            ];
        }

        $totalWaterCost = $waterPrice * $N;
        $totalAmount = $totalElectricityCost + $totalWaterCost;

        \App\Models\DormitoryUtilityBill::create([
            'dormitory_id'           => $dormitory->id,
            'billing_month'          => $billingMonth,
            'old_electricity_index'  => $validated['old_electricity_index'],
            'new_electricity_index'  => $validated['new_electricity_index'],
            'electricity_price'      => $validated['electricity_price'],
            'water_price'            => $validated['water_price'],
            'total_amount'           => $totalAmount,
            'details'                => $details,
        ]);

        // Also update the room's current last_electricity_index to the new reading
        $dormitory->update([
            'last_electricity_index' => $validated['new_electricity_index'],
            'electricity_price'      => $validated['electricity_price'],
            'water_price'            => $validated['water_price'],
        ]);

        return back()->with('success', "Lập hóa đơn tháng {$billingMonth} thành công.");
    }

    public function destroyBill($id)
    {
        $this->authorize('update_dormitory');
        $bill = \App\Models\DormitoryUtilityBill::findOrFail($id);
        $bill->delete();

        return back()->with('success', 'Xóa hóa đơn KTX thành công.');
    }
}
