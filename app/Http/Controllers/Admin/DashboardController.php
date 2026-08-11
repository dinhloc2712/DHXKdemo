<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\User;
use App\Models\Inspection;
use App\Models\Transaction;
use App\Models\Proposal;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $this->authorize('view_dashboard');

        // 1. HỒ SƠ ĐANG DUYỆT (Processing)
        $inspectingCount = Proposal::where('status', 'pending')->count();

        // 2. TỔNG CÔNG NỢ
        $totalDebt = Proposal::sum('amount');
        
        // Compare with last month debt
        $debtLastMonth = Proposal::whereMonth('created_at', Carbon::now()->subMonth()->month)
                                    ->whereYear('created_at', Carbon::now()->subMonth()->year)
                                    ->sum('amount');
        $debtGrowthRate = $debtLastMonth > 0 ? round((($totalDebt - $debtLastMonth) / $debtLastMonth) * 100, 1) : ($totalDebt > 0 ? 100 : 0);
        
        // 3. Lưu lượng Đăng kiểm (6 tháng)
        $trafficData = ['done' => [], 'new' => []];
        $trafficMonths = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i);
            $trafficMonths[] = 'T' . $month->month;
            
            $doneCount = Inspection::where('status', 'completed')
                ->whereMonth('created_at', $month->month)
                ->whereYear('created_at', $month->year)
                ->count();
                
            $newCount = Inspection::whereMonth('created_at', $month->month)
                ->whereYear('created_at', $month->year)
                ->count();
                
            $trafficData['done'][] = $doneCount;
            $trafficData['new'][] = $newCount;
        }

        // 4. Quản lý Doanh thu & Công nợ (6 tháng)
        $revenueData = ['revenue' => [], 'debt' => []];
        for ($i = 5; $i >= 0; $i--) {
            $monthStart = Carbon::now()->subMonths($i)->startOfMonth();
            $monthEnd = Carbon::now()->subMonths($i)->endOfMonth();
            
            $thucThu = Transaction::where('type', 'income')
                ->whereBetween('transaction_date', [$monthStart, $monthEnd])
                ->sum('amount');
                
            $congNo = Proposal::whereBetween('created_at', [$monthStart, $monthEnd])
                ->sum('amount');
                
            // Convert to millions for chart
            $revenueData['revenue'][] = round($thucThu / 1000000, 2);
            $revenueData['debt'][] = round($congNo / 1000000, 2);
        }

        // 5. Cơ cấu Nhân sự (Theo Role)
        $userStructureDB = User::with('role')
                                ->selectRaw('role_id, count(*) as total')
                                ->groupBy('role_id')
                                ->get();
                                
        $userStructure = ['labels' => [], 'series' => []];
        $totalUserStructure = 0;
        foreach ($userStructureDB as $item) {
            $label = $item->role ? ($item->role->display_name ?? $item->role->name) : 'Chưa phân quyền';
            $userStructure['labels'][] = $label;
            $userStructure['series'][] = $item->total;
            $totalUserStructure += $item->total;
        }
        
        $userStructureDetails = [];
        foreach ($userStructureDB as $item) {
            $label = $item->role ? ($item->role->display_name ?? $item->role->name) : 'Chưa phân quyền';
            $percent = $totalUserStructure > 0 ? round(($item->total / $totalUserStructure) * 100, 1) : 0;
            $userStructureDetails[] = [
                'name' => $label,
                'count' => $item->total,
                'percent' => $percent
            ];
        }
        
        // Handle empty structure
        if (empty($userStructure['labels'])) {
            $userStructure['labels'] = ['Chưa có dữ liệu'];
            $userStructure['series'] = [0];
        }

        return view('admin.dashboard', compact(
            'inspectingCount',
            'totalDebt', 'debtGrowthRate',
            'trafficMonths', 'trafficData',
            'revenueData',
            'userStructure', 'userStructureDetails', 'totalUserStructure'
        ));
    }
}
