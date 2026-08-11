<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Fund;
use App\Models\User;
use App\Models\Transaction;
use App\Models\FundEditHistory;
use Illuminate\Http\Request;

class FundController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $this->authorize('view_finance');
        
        $funds = Fund::with('user')->get();
        
        $groupedFunds = [];
        $systemTotals = [];

        foreach ($funds as $fund) {
            $userId = $fund->user_id;
            if (!$fund->user) continue;

            if (!isset($groupedFunds[$userId])) {
                $groupedFunds[$userId] = (object) [
                    'id' => $fund->id,
                    'user_id' => $userId,
                    'user' => $fund->user,
                    'totals_by_currency' => [],
                    'transactions' => Transaction::with('bank')->where('approved_by', $userId)
                        ->where('status', 'approved')
                        ->where('payment_method', 'cash')
                        ->orderBy('transaction_date', 'desc')
                        ->get(),
                    'edit_histories' => FundEditHistory::with('editor')
                        ->where('user_id', $userId)
                        ->orderBy('created_at', 'desc')
                        ->get()
                ];
            }
            
            $groupedFunds[$userId]->totals_by_currency[$fund->currency] = $fund->total;

            // System totals aggregation
            if (!isset($systemTotals[$fund->currency])) {
                $systemTotals[$fund->currency] = 0;
            }
            $systemTotals[$fund->currency] += $fund->total;
        }

        $users = User::orderBy('name')->get();
        $funds = collect(array_values($groupedFunds));

        return view('admin.funds.index', compact('funds', 'users', 'systemTotals'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->authorize('update_fund');
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
        ]);

        // Recalculate will automatically group and create funds for each currency
        Transaction::recalculateFundForUser($validated['user_id']);

        return redirect()->route('admin.funds.index')->with('success', 'Thêm quỹ thành công!');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Fund $fund)
    {
        $this->authorize('update_fund');

        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'totals'  => 'required|array',
        ]);

        foreach ($validated['totals'] as $currency => $amountStr) {
            $amount = (int) str_replace('.', '', $amountStr);
            
            // Lấy số dư cũ
            $oldFund = Fund::where('user_id', $validated['user_id'])
                ->where('currency', $currency)
                ->first();
            $oldBalance = $oldFund ? $oldFund->total : 0;

            if ($oldBalance !== $amount) {
                Fund::updateOrCreate(
                    ['user_id' => $validated['user_id'], 'currency' => $currency],
                    ['total' => $amount]
                );

                // Ghi nhận lịch sử chỉnh sửa
                FundEditHistory::create([
                    'user_id' => $validated['user_id'],
                    'edited_by' => auth()->id(),
                    'currency' => $currency,
                    'old_balance' => $oldBalance,
                    'new_balance' => $amount
                ]);
            }
        }

        return redirect()->route('admin.funds.index')->with('success', 'Cập nhật quỹ thành công!');
    }

    /**
     * Reverse the specified resource.
     */
    public function destroy(Fund $fund)
    {
        $this->authorize('update_fund');
        Fund::where('user_id', $fund->user_id)->delete();

        return redirect()->route('admin.funds.index')->with('success', 'Xóa quỹ thành công!');
    }
}
