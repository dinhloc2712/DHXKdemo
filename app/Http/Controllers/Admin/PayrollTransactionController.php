<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PayrollTransaction;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class PayrollTransactionController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        // Mặc định cho phép tất cả user vào xem (ít nhất là xem của bản thân)
        // abort_unless(...) // Bỏ abort_unless vì mặc định ai cũng vào được

        $query = PayrollTransaction::with(['user', 'payroll']);

        // Lọc theo ID cụ thể nếu có (dùng cho link từ thông báo)
        if ($request->filled('id')) {
            $query->where('id', $request->id);
        }

        // Phân quyền dữ liệu
        if (!$user->can('view_payroll_transaction')) {
            if ($user->can('view_department_payroll_transaction')) {
                $query->whereHas('user', function($q) use ($user) {
                    $q->where('department_id', $user->department_id);
                });
            } else {
                // Mặc định chỉ xem của bản thân nếu không có quyền cao hơn
                $query->where('user_id', $user->id);
            }
        }

        if ($request->filled('type') && $request->type !== 'all') {
            $query->where('type', $request->type);
        }

        if ($request->filled('month') && $request->filled('year')) {
            $query->whereMonth('transaction_date', $request->month)
                ->whereYear('transaction_date', $request->year);
        } elseif (!$request->filled('id')) {
            // Chỉ mặc định load tháng hiện tại nếu KHÔNG có lọc theo ID
            $query->whereMonth('transaction_date', Carbon::now()->month)
                ->whereYear('transaction_date', Carbon::now()->year);
        }

        if ($request->filled('search')) {
            $query->whereHas('user', function ($q) use ($request) {
                $q->where('name', 'like', '%'.$request->search.'%')
                    ->orWhere('code', 'like', '%'.$request->search.'%');
            });
        }

        // Sort
        $sortColumn = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');

        $allowedSorts = ['id', 'amount', 'type', 'status', 'transaction_date', 'created_at'];
        if (in_array($sortColumn, $allowedSorts)) {
            $query->orderBy($sortColumn, $sortOrder);
        } else {
            $query->latest();
        }

        $transactions = $query->paginate(20)->withQueryString();

        // Lọc danh sách nhân viên có thể chọn khi tạo mới
        if ($user->can('create_payroll_transaction')) {
            $users = User::where('is_active', 1)->orderBy('name')->get();
        } else {
            // Mặc định chỉ được chọn bản thân
            $users = User::where('id', $user->id)->get();
        }
        
        $finePolicies = \App\Models\FinePolicy::all();

        return view('admin.payroll_transactions.index', compact('transactions', 'users', 'finePolicies', 'sortColumn', 'sortOrder'));
    }

    public function store(Request $request)
    {
        $user = auth()->user();
        
        // Kiểm tra quyền: Hoặc có quyền tạo chung, hoặc mặc định được tự tạo ứng lương cho bản thân
        $isOwnAdvance = $request->type === 'advance' && $request->user_id == $user->id;

        abort_unless($user->can('create_payroll_transaction') || $isOwnAdvance, 403, 'Bạn không có quyền thực hiện hành động này.');

        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'type' => 'required|in:bonus,penalty,advance',
            'fine_policy_id' => 'nullable|exists:fine_policies,id',
            'amount' => 'required|numeric|min:0',
            'transaction_date' => 'required|date',
            'description' => 'required|string',
        ]);

        $validated['status'] = 'pending';

        // Auto calculate fine if policy is selected
        if ($request->filled('fine_policy_id') && $request->type === 'penalty') {
            $policy = \App\Models\FinePolicy::find($request->fine_policy_id);
            $date = \Carbon\Carbon::parse($request->transaction_date);

            // Count occurrences IN THE SAME MONTH (Chỉ đếm các phiếu đã được duyệt)
            $occurrence = PayrollTransaction::where('user_id', $request->user_id)
                ->where('fine_policy_id', $request->fine_policy_id)
                ->whereMonth('transaction_date', $date->month)
                ->whereYear('transaction_date', $date->year)
                ->whereIn('status', ['approved', 'applied'])
                ->count() + 1;

            $validated['occurrence_number'] = $occurrence;

            // Calculate amount from policy
            $amounts = $policy->fine_amounts ?? [];
            $policyAmount = isset($amounts[$occurrence - 1]) ? $amounts[$occurrence - 1] : ($policy->max_fine ?? 0);

            // Nếu quy chế có cài đặt tiền (> 0) thì lấy tiền quy chế, 
            // Nếu quy chế ko cài tiền (policyAmount = 0) thì lấy tiền từ request gửi lên
            if ($policyAmount > 0) {
                $validated['amount'] = $policyAmount;
            } else {
                $validated['amount'] = $request->amount;
            }

            // Append policy name to description if not already there
            if (strpos($validated['description'], $policy->name) === false) {
                $validated['description'] = "[{$policy->name} - Lần {$occurrence}] " . $validated['description'];
            }
        }

        $transaction = PayrollTransaction::create($validated);

        // Send notification to the user
        if ($transaction->type === 'bonus' || $transaction->type === 'penalty') {
            $typeLabel = $transaction->type === 'bonus' ? 'Thưởng' : 'Phạt';
            $amountLabel = number_format($transaction->amount, 0, ',', '.');
            $transactionDate = Carbon::parse($transaction->transaction_date);
            
            // Link trực tiếp đến đúng ID của phiếu đó
            $slipUrl = route('admin.payroll-transactions.index', [
                'id' => $transaction->id
            ]);
            
            $chatUrl = route('admin.chat.index', [
                'user_id' => auth()->id(),
                'message' => "Tôi muốn phản hồi về <a href='{$slipUrl}' class='text-white fw-bold' style='text-decoration: underline;'>phiếu {$typeLabel}</a> ngày {$transactionDate->format('d/m/Y')}.",
                'auto_send' => 1
            ]);
            
            $feedbackButton = "\n\n<a href='{$chatUrl}' class='btn btn-tech-primary btn-sm'><i class='fas fa-reply me-1'></i> Phản hồi</a>";
            
            \App\Models\News::create([
                'title' => "Thông báo: Bạn có một phiếu {$typeLabel} mới",
                'content' => "Bạn đã nhận được một <a href='{$slipUrl}' class='fw-bold text-primary' style='text-decoration: underline;'>phiếu {$typeLabel}</a> vào ngày " . $transactionDate->format('d/m/Y') . ".\n" .
                           "Số tiền: <strong class='text-danger'>{$amountLabel} VNĐ</strong>.\n" .
                           "Lý do: {$transaction->description}" . 
                           ($transaction->type === 'penalty' ? $feedbackButton : ''),
                'recipient_type' => 'user',
                'recipient_ids' => [(string) $transaction->user_id],
                'created_by' => auth()->id()
            ]);
        }

        return redirect()->back()->with('success', 'Thêm mới giao dịch thành công.');
    }

    public function destroy(PayrollTransaction $payrollTransaction)
    {
        abort_unless(auth()->user()->can('delete_payroll_transaction'), 403);

        if ($payrollTransaction->status === 'applied' || $payrollTransaction->payroll_id) {
            return redirect()->back()->with('error', 'Không thể xóa giao dịch này vì đã được tính vào bảng lương khoá sổ.');
        }

        $payrollTransaction->delete();

        return redirect()->back()->with('success', 'Đã xóa giao dịch.');
    }

    public function approve(PayrollTransaction $payrollTransaction)
    {
        $user = auth()->user();
        $canApprove = $user->can('approve_payroll_transaction') || ($payrollTransaction->user_id == $user->id && $payrollTransaction->type === 'penalty');

        abort_unless($canApprove, 403, 'Bạn không có quyền thực hiện hành động này.');

        if ($payrollTransaction->status !== 'pending') {
            return redirect()->back()->with('error', 'Chỉ có thể duyệt giao dịch ở trạng thái chờ duyệt.');
        }

        $payrollTransaction->update(['status' => 'approved']);

        // Nếu là Phạt có Quy chế, cập nhật lại chính xác số lần và số tiền phạt theo các phiếu đã được duyệt trong tháng
        if ($payrollTransaction->type === 'penalty' && $payrollTransaction->fine_policy_id) {
            $policy = \App\Models\FinePolicy::find($payrollTransaction->fine_policy_id);
            if ($policy) {
                $date = \Carbon\Carbon::parse($payrollTransaction->transaction_date);
                $occurrence = PayrollTransaction::where('user_id', $payrollTransaction->user_id)
                    ->where('fine_policy_id', $payrollTransaction->fine_policy_id)
                    ->whereMonth('transaction_date', $date->month)
                    ->whereYear('transaction_date', $date->year)
                    ->whereIn('status', ['approved', 'applied'])
                    ->count();

                $amounts = $policy->fine_amounts ?? [];
                $policyAmount = isset($amounts[$occurrence - 1]) ? $amounts[$occurrence - 1] : ($policy->max_fine ?? 0);

                $updateData = ['occurrence_number' => $occurrence];
                if ($policyAmount > 0) {
                    $updateData['amount'] = $policyAmount;
                }

                if ($payrollTransaction->description) {
                    if (preg_match('/-\s*Lần\s*\d+\]/', $payrollTransaction->description)) {
                        $updateData['description'] = preg_replace('/-\s*Lần\s*\d+\]/', "- Lần {$occurrence}]", $payrollTransaction->description);
                    }
                }

                $payrollTransaction->update($updateData);
            }
        }

        // Chỉ tự động tạo Phiếu Chi nếu là Ứng lương
        if ($payrollTransaction->type === 'advance') {
            $financeType = 'expense';
            $prefix = 'PC';
            $count = \App\Models\Transaction::where('type', $financeType)->count() + 1;
            $code = $prefix.'-'.now()->format('Ymd').'-'.str_pad($count, 4, '0', STR_PAD_LEFT);

            \App\Models\Transaction::create([
                'type' => $financeType,
                'code' => $code,
                'transaction_date' => $payrollTransaction->transaction_date ?? now(),
                'amount' => $payrollTransaction->amount,
                'customer_name' => $payrollTransaction->user->name,
                'address' => '11 Huỳnh Thúc Kháng, Phường Trường Vinh, Tỉnh Nghệ An, Việt Nam',
                'payment_method' => 'cash',
                'status' => 'approved',
                'description' => 'Ứng lương: '.$payrollTransaction->description,
                'reference_id' => (string) $payrollTransaction->id,
                'reference_type' => get_class($payrollTransaction),
                'user_id' => auth()->id(),
            ]);

            return redirect()->back()->with('success', 'Đã duyệt giao dịch và tự động tạo Phiếu chi thành công.');
        }

        return redirect()->back()->with('success', 'Đã duyệt giao dịch thành công.');
    }

    public function reject(PayrollTransaction $payrollTransaction)
    {
        $user = auth()->user();
        $canReject = $user->can('approve_payroll_transaction') || ($payrollTransaction->user_id == $user->id && $payrollTransaction->type === 'penalty');

        abort_unless($canReject, 403, 'Bạn không có quyền từ chối giao dịch này.');

        if ($payrollTransaction->status !== 'pending') {
            return redirect()->back()->with('error', 'Chỉ có thể từ chối giao dịch ở trạng thái chờ duyệt.');
        }

        $payrollTransaction->update(['status' => 'rejected']);

        return redirect()->back()->with('success', 'Đã từ chối giao dịch.');
    }

    public function export(Request $request)
    {
        $user = auth()->user();
        // Mặc định cho phép xuất dữ liệu mà họ được phép xem

        $query = PayrollTransaction::with(['user']);

        // Phân quyền dữ liệu
        if (!$user->can('view_payroll_transaction')) {
            if ($user->can('view_department_payroll_transaction')) {
                $query->whereHas('user', function($q) use ($user) {
                    $q->where('department_id', $user->department_id);
                });
            } else {
                $query->where('user_id', $user->id);
            }
        }

        if ($request->filled('type') && $request->type !== 'all') {
            $query->where('type', $request->type);
        }

        if ($request->filled('month') && $request->filled('year')) {
            $query->whereMonth('transaction_date', $request->month)
                ->whereYear('transaction_date', $request->year);
        }

        if ($request->filled('search')) {
            $query->whereHas('user', function ($q) use ($request) {
                $q->where('name', 'like', '%'.$request->search.'%')
                    ->orWhere('code', 'like', '%'.$request->search.'%');
            });
        }

        $transactions = $query->latest()->get();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Title
        $sheet->mergeCells('A1:G1');
        $sheet->setCellValue('A1', "DANH SÁCH GIAO DỊCH LƯƠNG - " . now()->format('d/m/Y'));
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(16);
        $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        // Headers
        $headers = [
            'A3' => 'STT',
            'B3' => 'Nhân viên',
            'C3' => 'Loại',
            'D3' => 'Số tiền',
            'E3' => 'Ngày phát sinh',
            'F3' => 'Ghi chú',
            'G3' => 'Trạng thái'
        ];

        foreach ($headers as $cell => $val) {
            $sheet->setCellValue($cell, $val);
        }

        // Header styles
        $headerStyle = [
            'font' => ['bold' => true, 'color' => ['argb' => 'FFFFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'color' => ['argb' => 'FF4E73DF']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]],
        ];
        $sheet->getStyle('A3:G3')->applyFromArray($headerStyle);

        $row = 4;
        foreach ($transactions as $index => $txn) {
            $typeText = '';
            if ($txn->type == 'bonus') $typeText = 'Thưởng';
            elseif ($txn->type == 'penalty') $typeText = 'Phạt';
            else $typeText = 'Ứng lương';

            $statusText = '';
            if ($txn->status == 'pending') $statusText = 'Chờ duyệt';
            elseif ($txn->status == 'approved') $statusText = 'Sẵn sàng';
            elseif ($txn->status == 'applied') $statusText = 'Đã tính lương';
            elseif ($txn->status == 'rejected') $statusText = 'Đã từ chối';

            $sheet->setCellValue('A'.$row, $index + 1);
            $sheet->setCellValue('B'.$row, $txn->user->name . ($txn->user->code ? ' ('.$txn->user->code.')' : ''));
            $sheet->setCellValue('C'.$row, $typeText);
            $sheet->setCellValue('D'.$row, $txn->amount);
            $sheet->setCellValue('E'.$row, Carbon::parse($txn->transaction_date)->format('d/m/Y'));
            $sheet->setCellValue('F'.$row, $txn->description);
            $sheet->setCellValue('G'.$row, $statusText);

            $row++;
        }

        // Format Numbers
        if ($row > 4) {
            $sheet->getStyle('D4:D'.($row-1))->getNumberFormat()->setFormatCode('#,##0');
            $sheet->getStyle('A3:G'.($row-1))->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
        }

        // Auto size columns
        foreach (range('A', 'G') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        $writer = new Xlsx($spreadsheet);
        $fileName = "Giao_Dich_Luong_".now()->format('YmdHis').".xlsx";

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="'. urlencode($fileName).'"');
        header('Cache-Control: max-age=0');
        $writer->save('php://output');
        exit;
    }
}
