<?php

namespace App\Http\Controllers\Admin;

use App\Enums\StudentProcessingStage;
use App\Http\Controllers\Controller;
use App\Models\EducationAdmission;
use App\Models\StudentProfile;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;

class StudentProcessingReportController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('view_student_processing');

        $activePreset = $request->string('preset')->toString();
        $hasManualDate = $request->filled('from') || $request->filled('to');

        if ($hasManualDate) {
            $from = $request->date('from') ? Carbon::parse($request->input('from'))->startOfDay() : now()->startOfMonth();
            $to = $request->date('to') ? Carbon::parse($request->input('to'))->endOfDay() : now()->endOfDay();
            $activePreset = '';
        } else {
            $to = now()->endOfDay();
            if ($activePreset === '7d') {
                $from = now()->subDays(6)->startOfDay();
            } elseif ($activePreset === '30d') {
                $from = now()->subDays(29)->startOfDay();
            } elseif ($activePreset === 'quarter') {
                $from = now()->firstOfQuarter()->startOfDay();
            } else {
                $from = now()->startOfMonth();
                $activePreset = 'month';
            }
        }

        if ($from->greaterThan($to)) {
            [$from, $to] = [$to->copy()->startOfDay(), $from->copy()->endOfDay()];
            $activePreset = '';
        }

        $query = StudentProfile::query()
            ->with(['admission:id,program_type,intake_month,intake_year', 'processor:id,name'])
            ->whereIn('profile_type', [StudentProfile::PROFILE_TYPE_PROCESSING, StudentProfile::PROFILE_TYPE_EXPORT])
            ->whereBetween('created_at', [$from, $to]);

        if ($request->filled('program_type')) {
            $programType = $request->string('program_type')->toString();
            $query->whereHas('admission', fn($q) => $q->where('program_type', $programType));
        }

        if ($request->filled('intake_year')) {
            $year = $request->integer('intake_year');
            $query->whereHas('admission', fn($q) => $q->where('intake_year', $year));
        }

        if ($request->filled('processor_id')) {
            $query->where('processor_id', $request->integer('processor_id'));
        }

        $rows = $query->get();

        $total = $rows->count();
        $statusStats = $rows->groupBy('status')->map->count()->sortDesc();
        $stageLabels = collect(StudentProcessingStage::options())->pluck('label', 'value')->all();
        $stageStats = $rows
            ->groupBy(function ($item) use ($stageLabels) {
                $stage = (string) ($item->stage?->value ?? 'unknown');
                return $stageLabels[$stage] ?? strtoupper($stage);
            })
            ->map->count()
            ->sortDesc();
        $processorStats = $rows
            ->groupBy(fn($item) => $item->processor->name ?? 'Chưa phân công')
            ->map->count()
            ->sortDesc();

        $admissionStats = $rows
            ->groupBy(function ($item) {
                $admission = $item->admission;
                if (!$admission) {
                    return 'Không có kỳ nhập học';
                }

                $label = $admission->program_type;
                if ($admission->intake_month && $admission->intake_year) {
                    $label .= ' - Tháng ' . $admission->intake_month . '/' . $admission->intake_year;
                }

                return $label;
            })
            ->map->count()
            ->sortDesc();

        $diffDays = max(1, $from->diffInDays($to) + 1);
        $previousTo = $from->copy()->subSecond();
        $previousFrom = $previousTo->copy()->subDays($diffDays - 1)->startOfDay();

        $previousTotal = StudentProfile::query()
            ->whereIn('profile_type', [StudentProfile::PROFILE_TYPE_PROCESSING, StudentProfile::PROFILE_TYPE_EXPORT])
            ->whereBetween('created_at', [$previousFrom, $previousTo])
            ->count();

        $comparisonRate = $previousTotal > 0
            ? round((($total - $previousTotal) / $previousTotal) * 100, 2)
            : null;

        $programTypes = EducationAdmission::query()->distinct()->orderBy('program_type')->pluck('program_type')->filter();
        $years = EducationAdmission::query()->whereNotNull('intake_year')->distinct()->orderByDesc('intake_year')->pluck('intake_year');
        $processors = User::query()->where('is_active', true)->orderBy('name')->get(['id', 'name']);

        return view('admin.processing.reports', [
            'from' => $from,
            'to' => $to,
            'total' => $total,
            'previousTotal' => $previousTotal,
            'comparisonRate' => $comparisonRate,
            'statusStats' => $statusStats,
            'stageStats' => $stageStats,
            'processorStats' => $processorStats,
            'admissionStats' => $admissionStats,
            'programTypes' => $programTypes,
            'years' => $years,
            'processors' => $processors,
            'activePreset' => $activePreset,
        ]);
    }
}
