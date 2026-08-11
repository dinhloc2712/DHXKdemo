<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Bank;
use Illuminate\Http\Request;

class BankController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $this->authorize('view_finance');
        $banks = Bank::with(['transactions' => function ($query) {
            $query->orderBy('transaction_date', 'desc');
        }])->orderBy('created_at', 'desc')->get();
        return view('admin.banks.index', compact('banks'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->authorize('view_finance');
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'account_number' => 'required|string|max:255',
            'account_holder' => 'required|string|max:255',
            'balance' => 'required|numeric|min:0',
        ]);

        Bank::create($validated);

        return redirect()->route('admin.banks.index')->with('success', 'Tạo tài khoản ngân hàng thành công!');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Bank $bank)
    {
        $this->authorize('view_finance');
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'account_number' => 'required|string|max:255',
            'account_holder' => 'required|string|max:255',
            'balance' => 'required|numeric|min:0',
        ]);

        $bank->update($validated);

        return redirect()->route('admin.banks.index')->with('success', 'Cập nhật tài khoản ngân hàng thành công!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Bank $bank)
    {
        $this->authorize('view_finance');
        $bank->delete();

        return redirect()->route('admin.banks.index')->with('success', 'Xóa tài khoản ngân hàng thành công!');
    }
}
