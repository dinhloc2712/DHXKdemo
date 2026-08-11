<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Budget;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;
use App\Models\Worker;
use App\Models\User;
use Carbon\Carbon;

class BudgetController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $this->authorize('view_marketing_budget');
        $budgets = Budget::with('jobPostings')
            ->orderBy('created_at', 'desc')
            ->get();

        // Base join condition reused across all stats queries
        // Match: workers.source = budgets.source AND workers.job_posting_id linked to budget via pivot
        // Time filter: workers.created_at within budget's [start_date, end_date]

        // 1. Worker Status Stats
        $workerStats = DB::table('workers')
            ->join('budgets', 'workers.source', '=', 'budgets.source')
            ->join('budget_job_posting', function($join) {
                $join->on('budgets.id', '=', 'budget_job_posting.budget_id')
                     ->on('workers.job_posting_id', '=', 'budget_job_posting.job_posting_id');
            })
            ->where(function($query) {
                $query->whereRaw('DATE(workers.created_at) = budgets.date')
                      ->orWhereNull('budgets.date');
            })
            ->whereNotNull('workers.source')
            ->whereNotNull('budgets.source')
            ->select(
                'budgets.id as budget_id',
                'budget_job_posting.job_posting_id',
                'workers.status',
                DB::raw('count(*) as count')
            )
            ->groupBy('budgets.id', 'budget_job_posting.job_posting_id', 'workers.status')
            ->get();

        $budgetWorkerStats = [];
        foreach ($workerStats as $stat) {
            $budgetWorkerStats[$stat->budget_id][$stat->job_posting_id]['statuses'][$stat->status] = $stat->count;
            $budgetWorkerStats[$stat->budget_id][$stat->job_posting_id]['total'] = ($budgetWorkerStats[$stat->budget_id][$stat->job_posting_id]['total'] ?? 0) + $stat->count;
        }



        // 3. Worker User Stats (By data-entry staff)
        $userStats = DB::table('workers')
            ->join('budgets', 'workers.source', '=', 'budgets.source')
            ->join('budget_job_posting', function($join) {
                $join->on('budgets.id', '=', 'budget_job_posting.budget_id')
                     ->on('workers.job_posting_id', '=', 'budget_job_posting.job_posting_id');
            })
            ->join('users', 'workers.user_id', '=', 'users.id')
            ->where(function($query) {
                $query->whereRaw('DATE(workers.created_at) = budgets.date')
                      ->orWhereNull('budgets.date');
            })
            ->whereNotNull('workers.source')
            ->whereNotNull('budgets.source')
            ->select(
                'budgets.id as budget_id',
                'budget_job_posting.job_posting_id',
                'users.name as user_name',
                DB::raw('count(*) as count')
            )
            ->groupBy('budgets.id', 'budget_job_posting.job_posting_id', 'users.name')
            ->orderBy('count', 'desc')
            ->get();

        $budgetUserStats = [];
        foreach ($userStats as $stat) {
            $budgetUserStats[$stat->budget_id][$stat->job_posting_id][] = [
                'name' => $stat->user_name,
                'count' => $stat->count
            ];
        }

        $jobPostings = \App\Models\JobPosting::select('id', 'name')->latest()->get();

        // Fetch distinct sources from workers for the create form
        $workerSources = DB::table('workers')
            ->whereNotNull('source')
            ->where('source', '!=', '')
            ->distinct()
            ->orderBy('source')
            ->pluck('source');

        // Team members for comparison (self + subordinates)
        $user = auth()->user();
        $teamIds = array_merge([$user->id], $user->getAllSubordinateIds());
        $teamMembers = User::whereIn('id', $teamIds)->orderBy('name')->get(['id', 'name']);

        return view('admin.budgets.index', compact(
            'budgets',
            'budgetWorkerStats',
            'budgetUserStats',
            'jobPostings',
            'workerSources',
            'teamMembers'
        ));
    }

    public function overviewStats(Request $request)
    {
        $this->authorize('view_marketing_budget');
        $user = auth()->user();
        $startDate = $request->get('start_date') ? Carbon::parse($request->get('start_date')) : Carbon::now()->subDays(13);
        $endDate = $request->get('end_date') ? Carbon::parse($request->get('end_date')) : Carbon::now();
        $sources = $request->get('sources', []);

        $teamIds = array_merge([$user->id], $user->getAllSubordinateIds());

        // Source Stats (Applies Source Filter)
        $sourceQuery = Worker::whereDate('workers.created_at', '>=', $startDate)
            ->whereDate('workers.created_at', '<=', $endDate);
        if (!empty($sources)) {
            $sourceQuery->whereIn('workers.source', $sources);
        }
        $sourceData = $sourceQuery
            ->select('workers.source', DB::raw('DATE(workers.created_at) as date'), DB::raw('count(*) as count'))
            ->groupBy('workers.source', 'date')
            ->orderBy('date')
            ->get();

        // Team & Employee Stats (IGNORE Source Filter, only filtered by Date and Team IDs)
        $baseTeamQuery = Worker::whereDate('workers.created_at', '>=', $startDate)
            ->whereDate('workers.created_at', '<=', $endDate)
            ->whereIn('workers.user_id', $teamIds);

        // 2. Stats for Team Total (Me + Subs)
        $teamTotalData = (clone $baseTeamQuery)
            ->select(DB::raw('DATE(workers.created_at) as date'), DB::raw('count(*) as count'))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // 3. Stats by Employee
        $employeeData = (clone $baseTeamQuery)
            ->join('users', 'workers.user_id', '=', 'users.id')
            ->select('users.name', DB::raw('DATE(workers.created_at) as date'), DB::raw('count(*) as count'))
            ->groupBy('users.name', 'date')
            ->orderBy('date')
            ->get();

        // 4. Budget Trend Stats (Column)
        $budgetQuery = Budget::whereBetween('date', [$startDate, $endDate]);
        if (!empty($sources)) {
            $budgetQuery->whereIn('source', $sources);
        }
        $budgetData = $budgetQuery
            ->select('date', DB::raw('SUM(total_amount) as total'))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // 5. Campaign Budget Distribution (Donut)
        $campaignDistQuery = DB::table('budget_job_posting')
            ->join('budgets', 'budget_job_posting.budget_id', '=', 'budgets.id')
            ->join('job_postings', 'budget_job_posting.job_posting_id', '=', 'job_postings.id')
            ->whereBetween('budgets.date', [$startDate, $endDate]);
        if (!empty($sources)) {
            $campaignDistQuery->whereIn('budgets.source', $sources);
        }
        $campaignDistData = $campaignDistQuery
            ->select('job_postings.name', DB::raw('SUM(budget_job_posting.allocated_budget) as total'))
            ->groupBy('job_postings.name')
            ->orderBy('total', 'desc')
            ->get();

        // Prepare labels (all dates in range)
        $labels = [];
        $current = clone $startDate;
        while ($current <= $endDate) {
            $labels[] = $current->format('Y-m-d');
            $current->addDay();
        }

        return response()->json([
            'labels' => $labels,
            'source_stats' => $this->formatChartData($sourceData, $labels, 'source'),
            'team_total_stats' => $this->formatChartData($teamTotalData, $labels, null, 'Tổng Team'),
            'employee_stats' => $this->formatChartData($employeeData, $labels, 'name'),
            'budget_stats' => $this->formatChartData($budgetData, $labels, null, 'Ngân sách', 'total'),
            'campaign_distribution' => [
                'labels' => $campaignDistData->pluck('name')->values()->all(),
                'series' => $campaignDistData->pluck('total')->map(fn($v) => (float)$v)->values()->all()
            ]
        ]);
    }

    private function formatChartData($data, $labels, $groupKey = null, $defaultName = 'Count', $valueKey = 'count')
    {
        $series = [];
        
        if ($groupKey) {
            $grouped = $data->groupBy($groupKey);
            foreach ($grouped as $name => $items) {
                $counts = array_fill(0, count($labels), 0);
                $itemMap = $items->pluck($valueKey, 'date')->toArray();
                
                foreach ($labels as $index => $date) {
                    $counts[$index] = $itemMap[$date] ?? 0;
                }
                
                $series[] = [
                    'name' => $name,
                    'data' => $counts
                ];
            }
        } else {
            $counts = array_fill(0, count($labels), 0);
            $itemMap = $data->pluck($valueKey, 'date')->toArray();
            
            foreach ($labels as $index => $date) {
                $counts[$index] = $itemMap[$date] ?? 0;
            }
            
            $series[] = [
                'name' => $defaultName,
                'data' => $counts
            ];
        }
        
        return $series;
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->authorize('create_marketing_budget');
        $request->validate([
            'name' => 'required|string|max:255',
            'source' => 'required|string|max:255',
            'total_amount' => 'required|numeric|min:0',
            'date' => 'nullable|date',
        ]);

        Budget::create($request->only(['name', 'source', 'total_amount', 'date']));

        return redirect()->route('admin.budgets.index')->with('success', 'Thêm ngân sách thành công.');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Budget $budget)
    {
        $this->authorize('update_marketing_budget');
        $request->validate([
            'name' => 'required|string|max:255',
            'source' => 'required|string|max:255',
            'total_amount' => 'required|numeric|min:0',
            'date' => 'nullable|date',
        ]);

        $budget->update($request->only(['name', 'source', 'total_amount', 'date']));

        return redirect()->route('admin.budgets.index')->with('success', 'Cập nhật ngân sách thành công.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Budget $budget)
    {
        $this->authorize('delete_marketing_budget');
        $budget->delete();
        return redirect()->route('admin.budgets.index')->with('success', 'Xóa ngân sách thành công.');
    }

    public function allocateCampaign(Request $request, Budget $budget)
    {
        $this->authorize('update_marketing_budget');
        $request->validate([
            'job_posting_id' => 'required|exists:job_postings,id',
            'allocated_budget' => 'required|numeric|min:0',
            'message_count' => 'nullable|integer|min:0',
        ]);

        $budget->jobPostings()->sync([
            $request->job_posting_id => [
                'allocated_budget' => $request->allocated_budget,
                'message_count' => $request->message_count ?? 0
            ]
        ], false);

        return redirect()->route('admin.budgets.index')->with('success', 'Phân bổ ngân sách chiến dịch thành công.');
    }

    /**
     * Update an existing campaign budget allocated and spent amounts.
     */
    public function updateCampaignBudget(Request $request, Budget $budget, $jobPostingId)
    {
        $this->authorize('update_marketing_budget');
        $request->validate([
            'allocated_budget' => 'required|numeric|min:0',
            'spent_budget' => 'required|numeric|min:0',
            'message_count' => 'required|integer|min:0',
        ]);

        $budget->jobPostings()->updateExistingPivot($jobPostingId, [
            'allocated_budget' => $request->allocated_budget,
            'spent_budget' => $request->spent_budget,
            'message_count' => $request->message_count,
        ]);

        return redirect()->route('admin.budgets.index')->with('success', 'Đã cập nhật thông tin ngân sách phân bổ thành công.');
    }

    public function exportExcel(Budget $budget)
    {
        $this->authorize('view_marketing_budget');
        $budget->load('jobPostings');

        // Fetch worker counts for this budget's campaigns (same logic as index)
        $workerStats = DB::table('workers')
            ->join('budgets', 'workers.source', '=', 'budgets.source')
            ->join('budget_job_posting', function($join) {
                $join->on('budgets.id', '=', 'budget_job_posting.budget_id')
                     ->on('workers.job_posting_id', '=', 'budget_job_posting.job_posting_id');
            })
            ->where('budgets.id', $budget->id)
            ->where(function($query) {
                $query->whereRaw('DATE(workers.created_at) = budgets.date')
                      ->orWhereNull('budgets.date');
            })
            ->select('budget_job_posting.job_posting_id', DB::raw('count(*) as count'))
            ->groupBy('budget_job_posting.job_posting_id')
            ->pluck('count', 'job_posting_id');

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // 1. Main Title
        $sheet->mergeCells('A1:H1');
        $sheet->setCellValue('A1', 'BÁO CÁO TỔNG QUÁT ' . mb_strtoupper($budget->name));
        $sheet->getStyle('A1')->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF'], 'size' => 14],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '4472C4']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
        ]);
        $sheet->getRowDimension(1)->setRowHeight(35);

        // 2. Headers
        $headers = [
            'STT', 'Tên chiến dịch', 'Chi tiêu (VNĐ)', 'Ứng viên', 'Tin nhắn', 
            'Chi phí/ Tin nhắn (VNĐ)', 'Chi phí/ Ứng viên (VNĐ)', 'Tỷ lệ Ứng viên/ Tin nhắn'
        ];
        $sheet->fromArray($headers, null, 'A2');
        $sheet->getStyle('A2:H2')->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'ED7D31']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]],
        ]);
        $sheet->getRowDimension(2)->setRowHeight(25);

        // 3. Data
        $row = 3;
        $totalSpent = 0;
        $totalApplicants = 0;
        $totalMessages = 0;

        foreach ($budget->jobPostings as $index => $campaign) {
            $spent = $campaign->pivot->spent_budget ?? 0;
            $applicants = $workerStats[$campaign->id] ?? 0;
            $messages = $campaign->pivot->message_count ?? 0;

            $costPerMessage = $messages > 0 ? $spent / $messages : 0;
            $costPerApplicant = $applicants > 0 ? $spent / $applicants : 0;
            $ratio = $messages > 0 ? $applicants / $messages : 0;

            $sheet->setCellValue('A' . $row, $index + 1);
            $sheet->setCellValue('B' . $row, $campaign->name);
            $sheet->setCellValue('C' . $row, $spent);
            $sheet->setCellValue('D' . $row, $applicants);
            $sheet->setCellValue('E' . $row, $messages);
            $sheet->setCellValue('F' . $row, $costPerMessage);
            $sheet->setCellValue('G' . $row, $costPerApplicant);
            $sheet->setCellValue('H' . $row, $ratio);

            $totalSpent += $spent;
            $totalApplicants += $applicants;
            $totalMessages += $messages;
            $row++;
        }

        // 4. Totals Row
        $lastDataRow = $row - 1;
        $sheet->setCellValue('A' . $row, 'TỔNG');
        $sheet->mergeCells("A{$row}:B{$row}");
        $sheet->setCellValue('C' . $row, $totalSpent);
        $sheet->setCellValue('D' . $row, $totalApplicants);
        $sheet->setCellValue('E' . $row, $totalMessages);
        
        $totalCostPerMsg = $totalMessages > 0 ? $totalSpent / $totalMessages : 0;
        $totalCostPerApp = $totalApplicants > 0 ? $totalSpent / $totalApplicants : 0;
        $totalRatio = $totalMessages > 0 ? $totalApplicants / $totalMessages : 0;

        $sheet->setCellValue('F' . $row, $totalCostPerMsg);
        $sheet->setCellValue('G' . $row, $totalCostPerApp);
        $sheet->setCellValue('H' . $row, $totalRatio);

        $sheet->getStyle("A{$row}:H{$row}")->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'FF0000']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]],
        ]);
        $sheet->getRowDimension($row)->setRowHeight(25);

        // Final Formatting
        $sheet->getStyle('C3:G' . $row)->getNumberFormat()->setFormatCode('#,##0');
        $sheet->getStyle('H3:H' . $row)->getNumberFormat()->setFormatCode('0.00%');
        
        $sheet->getStyle('A3:H' . $lastDataRow)->applyFromArray([
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]],
            'alignment' => [
                'vertical' => Alignment::VERTICAL_CENTER,
                'horizontal' => Alignment::HORIZONTAL_CENTER,
            ],
        ]);
        
        // Auto size columns
        foreach (range('A', 'H') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        $writer = new Xlsx($spreadsheet);
        $fileName = 'Bao_cao_marketing_' . date('d_m_Y') . '.xlsx';
        
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="'. urlencode($fileName).'"');
        $writer->save('php://output');
        exit;
    }
}
