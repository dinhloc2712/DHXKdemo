<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\PostCategory;
use Illuminate\Support\Str;

class PostCategoryController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('view_category');
        $search = $request->input('search');
        $perPage = (int) $request->input('per_page', 50); // Mặc định nhiều hơn để hiện cây tốt hơn
        $sortColumn = $request->input('sort');
        $sortOrder = $request->input('order', 'asc');

        $query = PostCategory::withCount('posts')
            ->with('parent')
            ->when($search, function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            });

        if ($search || $sortColumn) {
            // Nếu search hoặc sort cụ thể, dùng phẳng
            if (in_array($sortColumn, ['name', 'slug', 'created_at', 'posts_count'])) {
                $query->orderBy($sortColumn, $sortOrder);
            } else {
                $query->orderBy('created_at', 'desc');
            }
            $categories = $query->paginate($perPage)->appends($request->all());
        } else {
            // Chế độ cây: lấy tất cả và sắp xếp
            $all = $query->orderBy('name')->get();
            $sorted = collect();
            $this->sortCategoriesHierarchically($all, null, $sorted);
            
            // Manual pagination for tree
            $page = (int) $request->input('page', 1);
            $offset = ($page - 1) * $perPage;
            $items = $sorted->slice($offset, $perPage)->values();
            
            $categories = new \Illuminate\Pagination\LengthAwarePaginator(
                $items,
                $sorted->count(),
                $perPage,
                $page,
                ['path' => $request->url(), 'query' => $request->query()]
            );
        }
        
        // Danh sách cho select cha (dùng trong modal) - Sắp xếp theo cây
        $allCats = PostCategory::orderBy('name')->get();
        $allCategories = collect();
        $this->sortCategoriesHierarchically($allCats, null, $allCategories);

        return view('admin.post_categories.index', compact('categories', 'search', 'sortColumn', 'sortOrder', 'allCategories'));
    }

    /** Helper sắp xếp đệ quy */
    private function sortCategoriesHierarchically($categories, $parentId, &$result, $depth = 0)
    {
        foreach ($categories as $category) {
            if ($category->parent_id == $parentId) {
                $category->depth = $depth;
                $result->push($category);
                $this->sortCategoriesHierarchically($categories, $category->id, $result, $depth + 1);
            }
        }
    }

    public function create()
    {
        $this->authorize('create_category');
        return view('admin.post_categories.create');
    }

    public function store(Request $request)
    {
        $this->authorize('create_category');
        $request->validate([
            'name'        => 'required|string|max:255',
            'slug'        => 'required|string|max:255|unique:post_categories,slug',
            'description' => 'nullable|string',
            'parent_id'   => 'nullable|exists:post_categories,id',
        ]);

        PostCategory::create($request->only('name', 'slug', 'description', 'parent_id'));

        return redirect()->route('admin.post-categories.index')->with('success', 'Tạo chuyên mục thành công!');
    }

    public function edit(PostCategory $postCategory)
    {
        $this->authorize('update_category');
        return view('admin.post_categories.edit', compact('postCategory'));
    }

    public function update(Request $request, PostCategory $postCategory)
    {
        $this->authorize('update_category');
        $request->validate([
            'name'        => 'required|string|max:255',
            'slug'        => 'required|string|max:255|unique:post_categories,slug,' . $postCategory->id,
            'description' => 'nullable|string',
            'parent_id'   => 'nullable|exists:post_categories,id',
        ]);

        $parentId = $request->input('parent_id') ?: null;

        // Kiểm tra vòng lặp: không được đặt chính mình làm cha
        if ($parentId && (int) $parentId === $postCategory->id) {
            return back()->with('error', 'Không thể đặt chuyên mục làm cha của chính nó!');
        }

        // Kiểm tra vòng lặp: không được đặt con (hoặc cháu) làm cha
        if ($parentId) {
            $newParent = PostCategory::find($parentId);
            if ($newParent && $newParent->isDescendantOf($postCategory->id)) {
                return back()->with('error', 'Không thể đặt chuyên mục con làm cha của chuyên mục này (vòng lặp)!');
            }
        }

        $postCategory->update([
            'name'        => $request->input('name'),
            'slug'        => $request->input('slug'),
            'description' => $request->input('description'),
            'parent_id'   => $parentId,
        ]);

        return redirect()->route('admin.post-categories.index')->with('success', 'Cập nhật chuyên mục thành công!');
    }

    public function destroy(PostCategory $postCategory)
    {
        $this->authorize('delete_category');
        if ($postCategory->posts()->count() > 0) {
            return back()->with('error', 'Không thể xoá chuyên mục đang có bài viết!');
        }
        if ($postCategory->children()->count() > 0) {
            return back()->with('error', 'Không thể xoá chuyên mục đang có chuyên mục con!');
        }

        $postCategory->delete();
        return redirect()->route('admin.post-categories.index')->with('success', 'Xoá chuyên mục thành công!');
    }
}
