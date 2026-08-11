<?php

namespace App\Traits;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

trait BulkActions
{
    /**
     * Perform bulk deletion based on request type (selected or all)
     * 
     * @param Request $request
     * @param \Illuminate\Database\Eloquent\Builder $query The base query with filters already applied
     * @param string $permission The permission name to check
     * @return \Illuminate\Http\RedirectResponse
     */
    protected function performBulkDelete(Request $request, $query, $permission = null)
    {
        if ($permission) {
            $this->authorize($permission);
        }

        $type = $request->input('bulk_action_type');
        $count = 0;

        try {
            DB::beginTransaction();

            if ($type === 'selected') {
                $ids = $request->input('selected_ids', []);
                if (empty($ids)) {
                    return back()->with('error', 'Vui lòng chọn ít nhất một mục để xóa.');
                }
                
                // Use a fresh query restricted to the IDs but still respecting any global scopes
                // if they are important, though usually whereIn('id') is enough.
                $count = $query->whereIn('id', $ids)->delete();
            } elseif ($type === 'all') {
                // The query passed should already have filters applied
                $count = $query->delete();
            }

            DB::commit();
            
            if ($count > 0) {
                return back()->with('success', "Đã xóa thành công {$count} bản ghi.");
            } else {
                return back()->with('info', 'Không có bản ghi nào được xóa.');
            }

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Có lỗi xảy ra trong quá trình xóa: ' . $e->getMessage());
        }
    }
}
