<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Factory;
use Illuminate\Http\Request;
use App\Traits\BulkActions;

class FactoryController extends Controller
{
    use BulkActions;

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');
        $query = Factory::query()->where('type', 'trong nước');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('partner_code', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('market', 'like', "%{$search}%")
                  ->orWhere('type', 'like', "%{$search}%")
                  ->orWhere('address', 'like', "%{$search}%");
            });
        }

        // Sorting
        $sortColumn = $request->get('sort_by', 'created_at');
        $sortOrder  = $request->get('sort_order', 'desc');
        $allowedSorts = ['name', 'partner_code', 'phone', 'address', 'market', 'type', 'created_at'];

        if (in_array($sortColumn, $allowedSorts)) {
            $query->orderBy($sortColumn, $sortOrder);
        } else {
            $query->latest();
        }

        $perPage = $request->get('per_page', 15);
        $factories = $query->paginate($perPage);
        $factories->appends($request->query());

        $title = 'Nhà máy trong nước';
        $subTitle = 'Danh sách các nhà máy đối tác trong nước';
        $currentType = 'trong nước';

        return view('admin.factories.index', compact('factories', 'sortColumn', 'sortOrder', 'title', 'subTitle', 'currentType'));
    }

    /**
     * Display a listing of export factories.
     */
    public function exportIndex(Request $request)
    {
        $search = $request->input('search');
        $query = Factory::query()->where('type', 'xuất khẩu');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('partner_code', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('market', 'like', "%{$search}%")
                  ->orWhere('type', 'like', "%{$search}%")
                  ->orWhere('address', 'like', "%{$search}%");
            });
        }

        // Sorting
        $sortColumn = $request->get('sort_by', 'created_at');
        $sortOrder  = $request->get('sort_order', 'desc');
        $allowedSorts = ['name', 'partner_code', 'phone', 'address', 'market', 'type', 'created_at'];

        if (in_array($sortColumn, $allowedSorts)) {
            $query->orderBy($sortColumn, $sortOrder);
        } else {
            $query->latest();
        }

        $perPage = $request->get('per_page', 15);
        $factories = $query->paginate($perPage);
        $factories->appends($request->query());

        $title = 'Nhà máy xuất khẩu';
        $subTitle = 'Danh sách các nhà máy đối tác xuất khẩu';
        $currentType = 'xuất khẩu';

        return view('admin.factories.index', compact('factories', 'sortColumn', 'sortOrder', 'title', 'subTitle', 'currentType'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        $type = $request->get('type', 'trong nước');
        return view('admin.factories.create', compact('type'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'partner_code' => 'nullable|string|max:50',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
            'market' => 'nullable|string|max:255',
            'type' => 'nullable|string|max:255',
        ]);

        $factory = Factory::create($validated);

        $route = $factory->type === 'xuất khẩu' ? 'admin.factories.export_index' : 'admin.factories.index';

        return redirect()->route($route)
                         ->with('success', 'Thêm nhà máy thành công.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Factory $factory)
    {
        return view('admin.factories.edit', compact('factory'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Factory $factory)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'partner_code' => 'nullable|string|max:50',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
            'market' => 'nullable|string|max:255',
            'type' => 'nullable|string|max:255',
        ]);

        $factory->update($validated);

        $route = $factory->type === 'xuất khẩu' ? 'admin.factories.export_index' : 'admin.factories.index';

        return redirect()->route($route)
                         ->with('success', 'Cập nhật nhà máy thành công.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Factory $factory)
    {
        $factory->delete();

        return redirect()->back()
                         ->with('success', 'Xóa nhà máy thành công.');
    }

    private function buildFilterQuery(Request $request)
    {
        $search = $request->input('search');
        $type = $request->input('factory_type', 'trong nước');
        
        $query = Factory::query()->where('type', $type);

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('partner_code', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('market', 'like', "%{$search}%")
                  ->orWhere('type', 'like', "%{$search}%")
                  ->orWhere('address', 'like', "%{$search}%");
            });
        }

        return $query;
    }

    public function bulkDestroy(Request $request)
    {
        return $this->performBulkDelete($request, $this->buildFilterQuery($request));
    }
}
