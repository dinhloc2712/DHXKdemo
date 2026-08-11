<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\FinePolicy;
use App\Traits\BulkActions;

class FinePolicyController extends Controller
{
    use BulkActions;

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $policies = FinePolicy::all();
        return view('admin.fine_policies.index', compact('policies'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'fine_amounts' => 'nullable|array',
            'fine_amounts.*' => 'nullable|numeric|min:0',
            'max_fine' => 'nullable|numeric|min:0',
        ]);

        FinePolicy::create($request->all());

        return redirect()->back()->with('success', 'Tạo quy chế thành công');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, FinePolicy $finePolicy)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'fine_amounts' => 'nullable|array',
            'fine_amounts.*' => 'nullable|numeric|min:0',
            'max_fine' => 'nullable|numeric|min:0',
        ]);

        $finePolicy->update($request->all());

        return redirect()->back()->with('success', 'Cập nhật quy chế thành công');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(FinePolicy $finePolicy)
    {
        $finePolicy->delete();
        return redirect()->back()->with('success', 'Xóa quy chế thành công');
    }

    private function buildFilterQuery(Request $request)
    {
        return FinePolicy::query();
    }

    public function bulkDestroy(Request $request)
    {
        return $this->performBulkDelete($request, $this->buildFilterQuery($request));
    }


    public function getAmount(Request $request)
    {
        $policy = FinePolicy::find($request->fine_policy_id);
        if (!$policy) return response()->json(['amount' => 0, 'occurrence' => 0]);

        $date = $request->transaction_date ? \Carbon\Carbon::parse($request->transaction_date) : now();

        $occurrence = \App\Models\PayrollTransaction::where('user_id', $request->user_id)
            ->where('fine_policy_id', $request->fine_policy_id)
            ->whereMonth('transaction_date', $date->month)
            ->whereYear('transaction_date', $date->year)
            ->whereIn('status', ['approved', 'applied'])
            ->count() + 1;

        $amounts = $policy->fine_amounts ?? [];
        $amount = isset($amounts[$occurrence - 1]) ? $amounts[$occurrence - 1] : ($policy->max_fine ?? 0);

        return response()->json([
            'amount' => $amount,
            'occurrence' => $occurrence,
            'policy_name' => $policy->name
        ]);
    }
}
