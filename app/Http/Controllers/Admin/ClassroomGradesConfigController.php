<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ClassroomGradesConfig;
use Illuminate\Http\Request;

class ClassroomGradesConfigController extends Controller
{
    public function index()
    {
        $configs = ClassroomGradesConfig::latest()->paginate(20);
        return view('admin.classroom-grades-configs.index', compact('configs'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'group_name' => 'required|string|max:255',
            'columns' => 'required|array|min:1',
            'columns.*.name' => 'required|string|max:255',
            'columns.*.max_score' => 'required|numeric|min:1',
        ]);

        ClassroomGradesConfig::create($validated);
        return redirect()->route('admin.classroom-grades-configs.index')->with('success', 'Tạo cấu hình điểm thành công');
    }

    public function update(Request $request, ClassroomGradesConfig $classroomGradesConfig)
    {
        $validated = $request->validate([
            'group_name' => 'required|string|max:255',
            'columns' => 'required|array|min:1',
            'columns.*.name' => 'required|string|max:255',
            'columns.*.max_score' => 'required|numeric|min:1',
        ]);

        $classroomGradesConfig->update($validated);
        return redirect()->route('admin.classroom-grades-configs.index')->with('success', 'Cập nhật cấu hình điểm thành công');
    }

    public function destroy(ClassroomGradesConfig $classroomGradesConfig)
    {
        $classroomGradesConfig->delete();
        return redirect()->route('admin.classroom-grades-configs.index')->with('success', 'Đã xoá cấu hình điểm');
    }
}
