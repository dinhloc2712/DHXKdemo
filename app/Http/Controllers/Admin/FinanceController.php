<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;

class FinanceController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('view_finance');

        // Helper closure to apply common request filters (start_date, end_date, user_id, search)
        $applyFilters = function ($q) use ($request) {
            if ($request->filled('start_date')) {
                $q->whereDate('transaction_date', '>=', $request->start_date);
            }
            if ($request->filled('end_date')) {
                $q->whereDate('transaction_date', '<=', $request->end_date);
            }
            if ($request->filled('user_id')) {
                $q->where('user_id', $request->user_id);
            }
            if ($request->filled('search')) {
                $search = $request->search;
                $q->where(function ($sub) use ($search) {
                    $sub->where('code', 'like', "%{$search}%")
                        ->orWhere('customer_name', 'like', "%{$search}%");
                });
            }
            return $q;
        };

        // Grouped income
        $incomeQuery = Transaction::where('type', 'income')->where('status', 'approved');
        $applyFilters($incomeQuery);
        $incomeByCurrency = $incomeQuery
            ->selectRaw('currency, sum(amount) as total')
            ->groupBy('currency')
            ->pluck('total', 'currency')
            ->toArray();

        // Grouped expense
        $expenseQuery = Transaction::where('type', 'expense')->where('status', 'approved');
        $applyFilters($expenseQuery);
        $expenseByCurrency = $expenseQuery
            ->selectRaw('currency, sum(amount) as total')
            ->groupBy('currency')
            ->pluck('total', 'currency')
            ->toArray();

        // Get all unique currencies involved
        $currencies = array_unique(array_merge(array_keys($incomeByCurrency), array_keys($expenseByCurrency)));
        if (empty($currencies)) {
            $currencies = ['VND'];
        }

        $balanceByCurrency = [];
        foreach ($currencies as $cur) {
            $inc = $incomeByCurrency[$cur] ?? 0;
            $exp = $expenseByCurrency[$cur] ?? 0;
            $balanceByCurrency[$cur] = $inc - $exp;
        }

        // Tách tổng thu ra tiền mặt và ngân hàng
        $incMethodQuery = Transaction::where('type', 'income')->where('status', 'approved');
        $applyFilters($incMethodQuery);
        $incomeByMethod = $incMethodQuery
            ->selectRaw('currency, payment_method, sum(amount) as total')
            ->groupBy('currency', 'payment_method')
            ->get();

        $cashIncomeByCurrency = [];
        $bankIncomeByCurrency = [];

        foreach ($incomeByMethod as $item) {
            if ($item->payment_method === 'cash') {
                $cashIncomeByCurrency[$item->currency] = $item->total;
            } else {
                $bankIncomeByCurrency[$item->currency] = ($bankIncomeByCurrency[$item->currency] ?? 0) + $item->total;
            }
        }

        // Tách tổng chi ra tiền mặt và ngân hàng
        $expMethodQuery = Transaction::where('type', 'expense')->where('status', 'approved');
        $applyFilters($expMethodQuery);
        $expenseByMethod = $expMethodQuery
            ->selectRaw('currency, payment_method, sum(amount) as total')
            ->groupBy('currency', 'payment_method')
            ->get();

        $cashExpenseByCurrency = [];
        $bankExpenseByCurrency = [];

        foreach ($expenseByMethod as $item) {
            if ($item->payment_method === 'cash') {
                $cashExpenseByCurrency[$item->currency] = $item->total;
            } else {
                $bankExpenseByCurrency[$item->currency] = ($bankExpenseByCurrency[$item->currency] ?? 0) + $item->total;
            }
        }

        // Tính số dư tiền mặt và số dư ngân hàng
        $cashBalanceByCurrency = [];
        $bankBalanceByCurrency = [];
        foreach ($currencies as $cur) {
            $cashInc = $cashIncomeByCurrency[$cur] ?? 0;
            $cashExp = $cashExpenseByCurrency[$cur] ?? 0;
            $cashBalanceByCurrency[$cur] = $cashInc - $cashExp;

            $bankInc = $bankIncomeByCurrency[$cur] ?? 0;
            $bankExp = $bankExpenseByCurrency[$cur] ?? 0;
            $bankBalanceByCurrency[$cur] = $bankInc - $bankExp;
        }

        // Chi tiết từng ngân hàng cho thu, chi và số dư
        $banksList = \App\Models\Bank::orderBy('name')->get();

        $incBankDataQuery = Transaction::where('type', 'income')
            ->where('status', 'approved')
            ->where('payment_method', 'transfer')
            ->whereNotNull('bank_id');
        $applyFilters($incBankDataQuery);
        $incomeByBankData = $incBankDataQuery
            ->selectRaw('currency, bank_id, sum(amount) as total')
            ->groupBy('currency', 'bank_id')
            ->get();

        $incomeByBank = [];
        foreach ($incomeByBankData as $item) {
            $incomeByBank[$item->currency][$item->bank_id] = $item->total;
        }

        $incOtherBankQuery = Transaction::where('type', 'income')
            ->where('status', 'approved')
            ->where('payment_method', 'transfer')
            ->whereNull('bank_id');
        $applyFilters($incOtherBankQuery);
        $incomeOtherBank = $incOtherBankQuery
            ->selectRaw('currency, sum(amount) as total')
            ->groupBy('currency')
            ->pluck('total', 'currency')
            ->toArray();

        $expBankDataQuery = Transaction::where('type', 'expense')
            ->where('status', 'approved')
            ->where('payment_method', 'transfer')
            ->whereNotNull('bank_id');
        $applyFilters($expBankDataQuery);
        $expenseByBankData = $expBankDataQuery
            ->selectRaw('currency, bank_id, sum(amount) as total')
            ->groupBy('currency', 'bank_id')
            ->get();

        $expenseByBank = [];
        foreach ($expenseByBankData as $item) {
            $expenseByBank[$item->currency][$item->bank_id] = $item->total;
        }

        $expOtherBankQuery = Transaction::where('type', 'expense')
            ->where('status', 'approved')
            ->where('payment_method', 'transfer')
            ->whereNull('bank_id');
        $applyFilters($expOtherBankQuery);
        $expenseOtherBank = $expOtherBankQuery
            ->selectRaw('currency, sum(amount) as total')
            ->groupBy('currency')
            ->pluck('total', 'currency')
            ->toArray();

        $balanceByBank = [];
        $balanceOtherBank = [];
        foreach ($currencies as $cur) {
            foreach ($banksList as $bank) {
                $bankInc = $incomeByBank[$cur][$bank->id] ?? 0;
                $bankExp = $expenseByBank[$cur][$bank->id] ?? 0;
                $balanceByBank[$cur][$bank->id] = $bankInc - $bankExp;
            }
            $otherInc = $incomeOtherBank[$cur] ?? 0;
            $otherExp = $expenseOtherBank[$cur] ?? 0;
            $balanceOtherBank[$cur] = $otherInc - $otherExp;
        }

        // Các phiếu đang chờ duyệt (lọc theo bộ lọc nếu có)
        $pendingQuery = Transaction::where('status', 'pending');
        $applyFilters($pendingQuery);
        $pendingCount = (clone $pendingQuery)->count();

        $pendingAmtQuery = Transaction::where('status', 'pending')->where('type', 'income');
        $applyFilters($pendingAmtQuery);
        $pendingAmountByCurrency = $pendingAmtQuery
            ->selectRaw('currency, sum(amount) as total')
            ->groupBy('currency')
            ->pluck('total', 'currency')
            ->toArray();

        $chartData = [];
        $chartLabels = [];
        for ($i = 5; $i >= 0; $i--) {
            $monthStart = now()->subMonths($i)->startOfMonth();
            $monthEnd = now()->subMonths($i)->endOfMonth();
            $chartLabels[] = 'T'.$monthStart->format('n');
            $chartData[] = Transaction::where('type', 'income')
                ->whereBetween('transaction_date', [$monthStart, $monthEnd])
                ->sum('amount');
        }

        $recentTransactions = Transaction::orderBy('transaction_date', 'desc')->take(5)->get();

        $perPage = $request->get('per_page', 20);
        $search = $request->get('search', '');

        $query = Transaction::with(['user', 'approver'])->orderBy('transaction_date', 'desc');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('code', 'like', "%{$search}%")
                    ->orWhere('customer_name', 'like', "%{$search}%");
            });
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        if ($request->filled('start_date')) {
            $query->whereDate('transaction_date', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('transaction_date', '<=', $request->end_date);
        }

        $transactions = $query->paginate($perPage)->withQueryString();
        $users = \App\Models\User::orderBy('name')->get();

        return view('admin.finance.index', compact(
            'currencies', 'incomeByCurrency', 'expenseByCurrency', 'balanceByCurrency', 'pendingCount', 'pendingAmountByCurrency',
            'cashIncomeByCurrency', 'bankIncomeByCurrency',
            'cashExpenseByCurrency', 'bankExpenseByCurrency',
            'cashBalanceByCurrency', 'bankBalanceByCurrency',
            'banksList', 'incomeByBank', 'incomeOtherBank', 'expenseByBank', 'expenseOtherBank', 'balanceByBank', 'balanceOtherBank',
            'chartLabels', 'chartData',
            'recentTransactions', 'transactions',
            'search', 'perPage', 'users'
        ));
    }

    public function create(Request $request)
    {
        $this->authorize('create_finance');
        $proposals = \App\Models\Proposal::orderBy('created_at', 'desc')->get();
        $banks = \App\Models\Bank::orderBy('name')->get();

        // Pre-fill từ URL params (khi click từ trang worker)
        $prefill = [
            'person_type'   => $request->query('person_type'),
            'worker_id'     => $request->query('worker_id'),
            'customer_name' => $request->query('customer_name'),
            'type'          => $request->query('type', 'expense'),
        ];

        return view('admin.finance.create', compact('proposals', 'prefill', 'banks'));
    }

    public function store(Request $request)
    {
        $this->authorize('create_finance');
        $validated = $request->validate([
            'type'             => 'required|in:income,expense',
            'transaction_date' => 'required|date',
            'amount'           => 'required|numeric|min:1',
            'currency'         => 'required|string|max:50',
            'customer_name'    => 'nullable|string|max:255',
            'address'          => 'nullable|string|max:255',
            'payment_method'   => 'required|in:cash,transfer',
            'status'           => 'required|in:pending,approved,rejected',
            'description'      => 'nullable|string|max:1000',
            'reference_id'     => 'nullable|string|max:100',
            'reference_type'   => 'nullable|string|max:255',
            'proposal_id'      => 'nullable|exists:proposals,id',
            'person_type'      => 'nullable|string|in:external,employee,student,worker',
            'worker_id'        => 'nullable|exists:workers,id',
            'bank_id'          => 'nullable|exists:banks,id',
        ]);

        // Auto-generate code: PT-YYYYMMDD-XXXX or PC-...
        $prefix = $validated['type'] === 'income' ? 'PT' : 'PC';
        $count = Transaction::where('type', $validated['type'])->count() + 1;
        $validated['code'] = $prefix.'-'.now()->format('Ymd').'-'.str_pad($count, 4, '0', STR_PAD_LEFT);
        $validated['user_id'] = Auth::id();

        // Extract student code from customer_name if present (format: "Họ tên (Mã học viên)")
        $studentCode = null;
        if (preg_match('/\(([^)]+)\)$/', $validated['customer_name'] ?? '', $matches)) {
            $studentCode = $matches[1];
        }

        $transaction = Transaction::create($validated);

        // Adjust bank balance if approved and transfer
        if ($transaction->status === 'approved' && $transaction->payment_method === 'transfer' && $transaction->bank_id) {
            $bank = \App\Models\Bank::find($transaction->bank_id);
            if ($bank) {
                if ($transaction->type === 'income') {
                    $bank->balance += $transaction->amount;
                } else {
                    $bank->balance -= $transaction->amount;
                }
                $bank->save();
            }
        }

        // Create StudentFee if student code is provided (for both income and expense)
        if ($studentCode) {
            $student = \App\Models\StudentProfile::where('student_code', $studentCode)->first();
            if ($student) {
                $feeType = $transaction->type;
                $feeStatus = $transaction->status === 'approved' ? 'đã đóng' : ($transaction->status === 'pending' ? 'chờ duyệt' : 'chưa đóng');
                $feeName = $transaction->description;

                $fee = \App\Models\StudentFee::create([
                    'student_id' => $student->id,
                    'type' => $feeType,
                    'name' => $feeName,
                    'amount' => $transaction->amount,
                    'status' => $feeStatus,
                ]);

                // Link transaction to the fee
                $transaction->update([
                    'reference_id' => $fee->id,
                    'reference_type' => 'student_fee',
                ]);
            }
        }

        if ($transaction->reference_type === 'proposal' && $transaction->reference_id) {
            $proposal = \App\Models\Proposal::find($transaction->reference_id);
            if ($proposal) {
                $proposal->amount -= $transaction->amount;
                if ($proposal->amount < 0) {
                    $proposal->amount = 0;
                }
                $proposal->paid_amount += $transaction->amount;
                $proposal->save();
            }
        }

        // Ticket Fund Integration
        if ($transaction->reference_type === 'ticket_fund' && $transaction->reference_id) {
            $fund = \App\Models\TicketFund::find($transaction->reference_id);
            if ($fund) {
                // Tracking
                $ids = $fund->transaction_ids ?: [];
                if (! in_array($transaction->id, $ids)) {
                    $ids[] = $transaction->id;
                    $fund->transaction_ids = $ids;
                    $fund->save();
                }

                // Balance Update if approved
                if ($transaction->status === 'approved') {
                    $fund->processTransaction($transaction);
                }
            }
        }

        // Student Fee Integration
        if ($transaction->reference_type === 'student_fee' && $transaction->reference_id) {
            $fee = \App\Models\StudentFee::find($transaction->reference_id);
            if ($fee) {
                if ($transaction->status === 'approved') {
                    $fee->update(['status' => 'đã đóng']);
                } elseif ($transaction->status === 'pending') {
                    $fee->update(['status' => 'chờ duyệt']);
                }
            }
        }

        return redirect()->route('admin.finance.index')
            ->with('success', 'Tạo phiếu '.($validated['type'] === 'income' ? 'thu' : 'chi').' thành công!');
    }

    public function edit(Transaction $finance)
    {
        $this->authorize('update_finance');
        $banks = \App\Models\Bank::orderBy('name')->get();

        return view('admin.finance.edit', compact('finance', 'banks'));
    }

    public function update(Request $request, Transaction $finance)
    {
        $this->authorize('update_finance');
        $validated = $request->validate([
            'type'             => 'required|in:income,expense',
            'transaction_date' => 'required|date',
            'amount'           => 'required|numeric|min:1',
            'currency'         => 'required|string|max:50',
            'customer_name'    => 'nullable|string|max:255',
            'address'          => 'nullable|string|max:255',
            'payment_method'   => 'required|in:cash,transfer',
            'status'           => 'required|in:pending,approved,rejected',
            'description'      => 'nullable|string|max:1000',
            'reference_id'     => 'nullable|string|max:100',
            'reference_type'   => 'nullable|string|max:255',
            'proposal_id'      => 'nullable|exists:proposals,id',
            'person_type'      => 'nullable|string|in:external,employee,student,worker',
            'worker_id'        => 'nullable|exists:workers,id',
            'bank_id'          => 'nullable|exists:banks,id',
        ]);

        $oldStatus = $finance->status;
        $oldAmount = $finance->amount;
        $oldBankId = $finance->bank_id;
        $oldType = $finance->type;
        $oldMethod = $finance->payment_method;

        $finance->update($validated);

        // Revert old bank balance if old state was approved and transfer with bank
        if ($oldStatus === 'approved' && $oldMethod === 'transfer' && $oldBankId) {
            $oldBank = \App\Models\Bank::find($oldBankId);
            if ($oldBank) {
                if ($oldType === 'income') {
                    $oldBank->balance -= $oldAmount;
                } else {
                    $oldBank->balance += $oldAmount;
                }
                $oldBank->save();
            }
        }

        // Apply new bank balance if new state is approved and transfer with bank
        if ($finance->status === 'approved' && $finance->payment_method === 'transfer' && $finance->bank_id) {
            $newBank = \App\Models\Bank::find($finance->bank_id);
            if ($newBank) {
                if ($finance->type === 'income') {
                    $newBank->balance += $finance->amount;
                } else {
                    $newBank->balance -= $finance->amount;
                }
                $newBank->save();
            }
        }

        // Ticket Fund Status Transition Logic
        if ($finance->reference_type === 'ticket_fund' && $finance->reference_id) {
            $fund = \App\Models\TicketFund::find($finance->reference_id);
            if ($fund) {
                // Pending/Rejected -> Approved
                if ($oldStatus !== 'approved' && $finance->status === 'approved') {
                    $fund->processTransaction($finance);
                }
                // Approved -> Pending/Rejected
                elseif ($oldStatus === 'approved' && $finance->status !== 'approved') {
                    $fund->revertTransaction($finance);
                }
            }
        }

        // Booking Status Transition Logic
        if ($finance->reference_type === 'booking_customer_paid' && $finance->reference_id) {
            $booking = \App\Models\Booking::find($finance->reference_id);
            if ($booking) {
                // Pending/Rejected -> Approved
                if ($oldStatus !== 'approved' && $finance->status === 'approved') {
                    $services = $booking->services ?: [];
                    foreach ($services as &$svc) {
                        $svc['is_paid'] = true;
                    }
                    $booking->update([
                        'customer_payment_status' => 'paid',
                        'services' => $services,
                    ]);
                }
                // Approved -> Pending
                elseif ($oldStatus === 'approved' && $finance->status === 'pending') {
                    $booking->update(['customer_payment_status' => 'pending_approval']);
                }
                // Anything -> Rejected
                elseif ($finance->status === 'rejected') {
                    $services = $booking->services ?: [];
                    foreach ($services as &$svc) {
                        $svc['is_paid'] = false;
                    }
                    $booking->update([
                        'customer_payment_status' => 'unpaid',
                        'services' => $services,
                    ]);
                }
            }
        }

        // Booking Supplement / Service Income Status Transition Logic
        if (in_array($finance->reference_type, ['booking_service_income', 'booking_supplement_income']) && $finance->reference_id) {
            $booking = \App\Models\Booking::find($finance->reference_id);
            if ($booking) {
                $services = $booking->services ?: [];
                if ($oldStatus !== 'approved' && $finance->status === 'approved') {
                    foreach ($services as &$svc) {
                        $svc['is_paid'] = true;
                    }
                    $booking->update(['services' => $services]);
                } elseif ($finance->status !== 'approved') {
                    foreach ($services as &$svc) {
                        $svc['is_paid'] = false;
                    }
                    $booking->update(['services' => $services]);
                }
            }
        }

        // Booking Status Transition Logic for Refund Customer Expense (booking_refund_customer_expense)
        if ($finance->reference_type === 'booking_refund_customer_expense' && $finance->reference_id) {
            $booking = \App\Models\Booking::find($finance->reference_id);
            if ($booking) {
                $fund = $booking->ticket_fund_id ? \App\Models\TicketFund::find($booking->ticket_fund_id) : null;
                if ($oldStatus !== 'approved' && $finance->status === 'approved') {
                    $booking->update(['customer_payment_status' => 'refunded']);
                    if ($fund) {
                        $fund->processTransaction($finance);
                    }
                } elseif ($oldStatus === 'approved' && $finance->status !== 'approved' && $finance->status !== 'rejected') {
                    $booking->update(['customer_payment_status' => 'pending_refund']);
                    if ($fund) {
                        $fund->revertTransaction($finance);
                    }
                } elseif ($finance->status === 'rejected') {
                    $booking->update([
                        'customer_payment_status' => 'paid',
                        'refund_amount' => 0
                    ]);
                    if ($fund && $oldStatus === 'approved') {
                        $fund->revertTransaction($finance);
                    }
                }
            }
        }

        // Booking Ticket Change Fee: subtract/export from Ticket Fund when approved
        if ($finance->reference_type === 'booking_change_customer_income' && $finance->reference_id) {
            $booking = \App\Models\Booking::find($finance->reference_id);
            if ($booking) {
                if ($finance->status === 'rejected') {
                    $booking->update([
                        'change_fee' => 0,
                        'fund_fee' => 0
                    ]);
                }
                if ($booking->ticket_fund_id) {
                    $fund = \App\Models\TicketFund::find($booking->ticket_fund_id);
                    if ($fund) {
                        $fundFee = 0;
                        if (preg_match('/Phí quỹ:\s*([\d,]+)/', $finance->description, $matches)) {
                            $fundFee = (float) str_replace(',', '', $matches[1]);
                        }
                        if ($fundFee > 0) {
                            if ($oldStatus !== 'approved' && $finance->status === 'approved') {
                                $fund->exported_amount += $fundFee;
                                $fund->balance -= $fundFee;
                                
                                $ids = $fund->transaction_ids ?: [];
                                if (!in_array($finance->id, $ids)) {
                                    $ids[] = $finance->id;
                                    $fund->transaction_ids = $ids;
                                }
                                $fund->save();
                            } elseif ($oldStatus === 'approved' && $finance->status !== 'approved') {
                                $fund->exported_amount -= $fundFee;
                                $fund->balance += $fundFee;
                                $fund->save();
                            }
                        }
                    }
                }
            }
        }

        // Student Fee Status Transition Logic
        if ($finance->reference_type === 'student_fee' && $finance->reference_id) {
            $fee = \App\Models\StudentFee::find($finance->reference_id);
            if ($fee) {
                if ($finance->status === 'approved') {
                    $fee->update(['status' => 'đã đóng']);
                } elseif ($finance->status === 'pending') {
                    $fee->update(['status' => 'chờ duyệt']);
                } elseif ($finance->status === 'rejected') {
                    $fee->update(['status' => 'chưa đóng']);
                }
            }
        }

        return redirect()->route('admin.finance.index')
            ->with('success', 'Cập nhật phiếu thành công!');
    }

    public function destroy(Transaction $finance)
    {
        $this->authorize('delete_finance');

        // Revert bank balance if it was approved and transfer
        if ($finance->status === 'approved' && $finance->payment_method === 'transfer' && $finance->bank_id) {
            $bank = \App\Models\Bank::find($finance->bank_id);
            if ($bank) {
                if ($finance->type === 'income') {
                    $bank->balance -= $finance->amount;
                } else {
                    $bank->balance += $finance->amount;
                }
                $bank->save();
            }
        }

        // Revert booking status and refund_amount on delete
        if ($finance->reference_type === 'booking_refund_customer_expense' && $finance->reference_id) {
            $booking = \App\Models\Booking::find($finance->reference_id);
            if ($booking) {
                $booking->update([
                    'customer_payment_status' => 'paid',
                    'refund_amount' => 0
                ]);
                if ($finance->status === 'approved' && $booking->ticket_fund_id) {
                    $fund = \App\Models\TicketFund::find($booking->ticket_fund_id);
                    if ($fund) {
                        $fund->revertTransaction($finance);
                    }
                }
            }
        }

        // Revert ticket change fee, fund_fee and fund export on delete
        if ($finance->reference_type === 'booking_change_customer_income' && $finance->reference_id) {
            $booking = \App\Models\Booking::find($finance->reference_id);
            if ($booking) {
                $booking->update([
                    'change_fee' => 0,
                    'fund_fee' => 0
                ]);
                if ($finance->status === 'approved' && $booking->ticket_fund_id) {
                    $fund = \App\Models\TicketFund::find($booking->ticket_fund_id);
                    if ($fund) {
                        $fundFee = 0;
                        if (preg_match('/Phí quỹ:\s*([\d,]+)/', $finance->description, $matches)) {
                            $fundFee = (float) str_replace(',', '', $matches[1]);
                        }
                        if ($fundFee > 0) {
                            $fund->exported_amount -= $fundFee;
                            $fund->balance += $fundFee;
                            $fund->save();
                        }
                    }
                }
            }
        }

        $finance->delete();

        return redirect()->route('admin.finance.index')
            ->with('success', 'Xóa phiếu thành công!');
    }

    public function print(Transaction $finance)
    {
        $this->authorize('view_finance');

        return view('admin.finance.print', compact('finance'));
    }

    public function exportExcel(Request $request)
    {
        $this->authorize('view_finance');

        $search = $request->get('search', '');

        $query = Transaction::with(['user', 'approver'])->orderBy('transaction_date', 'desc');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('code', 'like', "%{$search}%")
                    ->orWhere('customer_name', 'like', "%{$search}%");
            });
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        $transactions = $query->get();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // 1. Title
        $sheet->mergeCells('A1:J1');
        $sheet->setCellValue('A1', 'DANH SÁCH PHIẾU THU / CHI');
        $sheet->getStyle('A1')->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF'], 'size' => 14],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '4472C4']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
        ]);
        $sheet->getRowDimension(1)->setRowHeight(35);

        // 2. Headers
        $headers = [
            'STT', 'Mã phiếu', 'Loại phiếu', 'Ngày ghi nhận', 'Người nộp/nhận', 
            'Nội dung', 'Số tiền (VNĐ)', 'Hình thức', 'Người tạo', 'Người duyệt'
        ];
        $sheet->fromArray($headers, null, 'A2');
        $sheet->getStyle('A2:J2')->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'ED7D31']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]],
        ]);
        $sheet->getRowDimension(2)->setRowHeight(25);

        // 3. Data
        $row = 3;
        foreach ($transactions as $index => $tx) {
            $typeText = $tx->type === 'income' ? 'Phiếu Thu' : 'Phiếu Chi';
            $paymentText = $tx->payment_method === 'cash' ? 'Tiền mặt' : 'Chuyển khoản';
            $dateFormatted = $tx->transaction_date ? $tx->transaction_date->format('d/m/Y') : '---';

            $sheet->setCellValue('A' . $row, $index + 1);
            $sheet->setCellValue('B' . $row, $tx->code ?: '---');
            $sheet->setCellValue('C' . $row, $typeText);
            $sheet->setCellValue('D' . $row, $dateFormatted);
            $sheet->setCellValue('E' . $row, $tx->customer_name ?: '---');
            $sheet->setCellValue('F' . $row, $tx->description ?: '---');
            $sheet->setCellValue('G' . $row, $tx->amount ?: 0);
            $sheet->setCellValue('H' . $row, $paymentText);
            $sheet->setCellValue('I' . $row, $tx->user->name ?? 'Admin');
            $sheet->setCellValue('J' . $row, $tx->approver->name ?? '---');

            $row++;
        }

        $lastDataRow = $row - 1;

        // Formats
        if ($lastDataRow >= 3) {
            $sheet->getStyle('G3:G' . $lastDataRow)->getNumberFormat()->setFormatCode('#,##0');
            $sheet->getStyle('A3:J' . $lastDataRow)->applyFromArray([
                'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]],
                'alignment' => [
                    'vertical' => Alignment::VERTICAL_CENTER,
                ],
            ]);
            // Center align some columns
            $sheet->getStyle('A3:D' . $lastDataRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle('H3:H' . $lastDataRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        }

        // Auto size columns
        foreach (range('A', 'J') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        $writer = new Xlsx($spreadsheet);
        $fileName = 'Danh_sach_phieu_thu_chi_' . date('d_m_Y') . '.xlsx';
        
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="'. urlencode($fileName).'"');
        $writer->save('php://output');
        exit;
    }
}
