<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AttendanceLocation;
use Illuminate\Http\Request;

class AttendanceLocationController extends Controller
{
    // Index is handled by WorkShiftController to display both on the same page using tabs.

    public function store(Request $request)
    {
        $this->authorize('create_attendance_location');
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'radius' => 'required|integer|min:1',
        ]);

        AttendanceLocation::create($validated);

        return redirect()->route('admin.work-shifts.index')
            ->with('success', 'Thêm vị trí chấm công thành công');
    }

    public function update(Request $request, AttendanceLocation $attendanceLocation)
    {
        $this->authorize('update_attendance_location');
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'radius' => 'required|integer|min:1',
        ]);

        $attendanceLocation->update($validated);

        return redirect()->route('admin.work-shifts.index')
            ->with('success', 'Cập nhật vị trí chấm công thành công');
    }

    public function destroy(AttendanceLocation $attendanceLocation)
    {
        $this->authorize('delete_attendance_location');
        $attendanceLocation->delete();

        return redirect()->route('admin.work-shifts.index')
            ->with('success', 'Đã xóa vị trí chấm công');
    }
}
