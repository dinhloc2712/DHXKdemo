<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Post;
use App\Models\PostCategory;
use App\Models\PostBlock;
use Illuminate\Support\Str;
use App\Traits\BulkActions;

class PostController extends Controller
{
    use BulkActions;

    public function index(Request $request)
    {
        $this->authorize('view_post');
        $search = $request->input('search');
        $perPage = $request->input('per_page', 15);
        $sortColumn = $request->input('sort', 'created_at');
        $sortOrder = $request->input('order', 'desc');
        $status = $request->input('status');
        $categoryId = $request->input('category_id');

        $query = Post::with('category')->withCount('blocks')
            ->when($search, function ($q) use ($search) {
                $q->where(function($sub) use ($search) {
                    $sub->where('title', 'like', "%{$search}%")
                        ->orWhere('slug', 'like', "%{$search}%");
                });
            })
            ->when($status, function ($q) use ($status) {
                $q->where('status', $status);
            })
            ->when($categoryId, function ($q) use ($categoryId) {
                $categoryIds = $this->getAllCategoryIds($categoryId);
                $q->whereIn('category_id', $categoryIds);
            });

        if (in_array($sortColumn, ['title', 'slug', 'status', 'created_at', 'blocks_count'])) {
            $query->orderBy($sortColumn, $sortOrder);
        } else {
            $query->orderBy('created_at', 'desc');
        }

        $posts = $query->paginate($perPage)->appends($request->all());
        $categories = PostCategory::all();

        return view('admin.posts.index', compact('posts', 'categories', 'search', 'sortColumn', 'sortOrder', 'status', 'categoryId'));
    }

    public function create()
    {
        $this->authorize('create_post');   
        $categories = PostCategory::all();
        return view('admin.posts.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $this->authorize('create_post');   
        $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:posts,slug',
            'category_id' => 'nullable|exists:post_categories,id',
            'summary' => 'nullable|string|max:2000',
            'thumbnail' => 'nullable|string|max:255',
            'meta_title' => 'nullable|string|max:255',
            'meta_keywords' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:1000',
            'hide_in_list' => 'nullable|boolean',
        ], [
            'title.required' => 'Vui lòng nhập tiêu đề bài viết.',
            'title.max' => 'Tiêu đề không được vượt quá 255 ký tự.',
            'slug.required' => 'Vui lòng nhập đường dẫn tự chọn (slug).',
            'slug.unique' => 'Đường dẫn (slug) này đã được sử dụng. Vui lòng nhập hoặc tự động tạo đường dẫn khác.',
            'slug.max' => 'Đường dẫn không được vượt quá 255 ký tự.',
            'category_id.exists' => 'Chuyên mục đã chọn không hợp lệ.',
            'summary.max' => 'Mô tả ngắn không được vượt quá 2000 ký tự.',
            'thumbnail.max' => 'Đường dẫn ảnh đại diện không được vượt quá 255 ký tự.',
            'meta_title.max' => 'SEO Meta Title không được vượt quá 255 ký tự.',
            'meta_keywords.max' => 'SEO Meta Keywords không được vượt quá 255 ký tự.',
            'meta_description.max' => 'SEO Meta Description không được vượt quá 1000 ký tự.',
        ]);

        $data = $request->all();
        $data['hide_in_list'] = $request->has('hide_in_list') ? 1 : 0;
        $post = Post::create($data);

        return redirect()->route('admin.posts.edit', $post->id)->with('success', 'Tạo bài viết thành công! Hãy bắt đầu thêm các khối nội dung.');
    }

    public function edit(Post $post)
    {
        $this->authorize('update_post');   
        $post->load(['blocks' => function ($query) {
            $query->orderBy('order', 'asc');
        }]);
        $categories = PostCategory::all();
        return view('admin.posts.edit', compact('post', 'categories'));
    }

    public function update(Request $request, Post $post)
    {
        $this->authorize('update_post');   
        $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:posts,slug,' . $post->id,
            'category_id' => 'nullable|exists:post_categories,id',
            'summary' => 'nullable|string|max:2000',
            'thumbnail' => 'nullable|string|max:255',
            'meta_title' => 'nullable|string|max:255',
            'meta_keywords' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:1000',
            'hide_in_list' => 'nullable|boolean',
        ], [
            'title.required' => 'Vui lòng nhập tiêu đề bài viết.',
            'title.max' => 'Tiêu đề không được vượt quá 255 ký tự.',
            'slug.required' => 'Vui lòng nhập đường dẫn tự chọn (slug).',
            'slug.unique' => 'Đường dẫn (slug) này đã được sử dụng. Vui lòng nhập hoặc tự động tạo đường dẫn khác.',
            'slug.max' => 'Đường dẫn không được vượt quá 255 ký tự.',
            'category_id.exists' => 'Chuyên mục đã chọn không hợp lệ.',
            'summary.max' => 'Mô tả ngắn không được vượt quá 2000 ký tự.',
            'thumbnail.max' => 'Đường dẫn ảnh đại diện không được vượt quá 255 ký tự.',
            'meta_title.max' => 'SEO Meta Title không được vượt quá 255 ký tự.',
            'meta_keywords.max' => 'SEO Meta Keywords không được vượt quá 255 ký tự.',
            'meta_description.max' => 'SEO Meta Description không được vượt quá 1000 ký tự.',
        ]);

        $data = $request->all();
        $data['hide_in_list'] = $request->has('hide_in_list') ? 1 : 0;
        $post->update($data);

        return back()->with('success', 'Cập nhật thông tin cơ bản thành công!');
    }

    public function destroy(Post $post)
    {
        $this->authorize('delete_post');   
        $post->delete();
        return redirect()->route('admin.posts.index')->with('success', 'Xoá bài viết thành công!');
    }

    private function buildFilterQuery(Request $request)
    {
        $search = $request->input('search');
        $status = $request->input('status');
        $categoryId = $request->input('category_id');

        $query = Post::query()
            ->when($search, function ($q) use ($search) {
                $q->where(function($sub) use ($search) {
                    $sub->where('title', 'like', "%{$search}%")
                        ->orWhere('slug', 'like', "%{$search}%");
                });
            })
            ->when($status, function ($q) use ($status) {
                $q->where('status', $status);
            })
            ->when($categoryId, function ($q) use ($categoryId) {
                $categoryIds = $this->getAllCategoryIds($categoryId);
                $q->whereIn('category_id', $categoryIds);
            });

        return $query;
    }

    public function bulkDestroy(Request $request)
    {
        return $this->performBulkDelete($request, $this->buildFilterQuery($request), 'delete_post');
    }


    public function duplicate(Post $post)
    {
        $this->authorize('create_post');
        $newPost = $post->replicate();
        $newPost->title = $post->title . ' (Bản sao)';
        $newPost->slug = $post->slug . '-copy-' . time();
        $newPost->status = 'draft';
        $newPost->save();

        foreach ($post->blocks as $block) {
            $newBlock = $block->replicate();
            $newBlock->post_id = $newPost->id;
            $newBlock->save();
        }

        return redirect()->route('admin.posts.index')->with('success', 'Đã nhân bản bài viết thành công!');
    }

    /**
     * AJAX action to save blocks
     */
    public function saveBlocks(Request $request, Post $post)
    {
        $blocksData = $request->input('blocks', []);
        
        // Delete blocks not in the list if needed, but usually we just sync
        $post->blocks()->delete();

        foreach ($blocksData as $index => $data) {
            PostBlock::create([
                'post_id' => $post->id,
                'type' => $data['type'],
                'content' => $data['content'],
                'order' => $index
            ]);
        }

        return response()->json(['success' => true]);
    }

    /**
     * Return all posts with their blocks (for the copy-block source picker)
     */
    public function blocksSource(Request $request)
    {
        $excludeId = $request->query('exclude');
        $posts = Post::with(['blocks' => fn($q) => $q->orderBy('order')])
            ->when($excludeId, fn($q) => $q->where('id', '!=', $excludeId))
            ->orderBy('title')
            ->get(['id', 'title']);

        $blockNames = [
            'header' => 'Header Điều hướng', 'footer' => 'Footer Chân trang',
            'hero_content' => 'Hero / Giới thiệu', 'text' => 'Văn bản / Tiêu đề',
            'image' => 'Hình ảnh', 'video' => 'Video', 'grid' => 'Bố cục (Grid)',
            'accordion' => 'FAQ / Accordion', 'pricing' => 'Bảng giá', 'banner' => 'Banner',
            'testimonial' => 'Khách hàng nói gì?', 'slider' => 'Trình chiếu (Slider)',
            'cta' => 'Nút kêu gọi (CTA)', 'marquee' => 'Băng chuyền',
            'globe' => 'Địa cầu 3D', 'contact_form' => 'Mẫu liên hệ',
            'office_map' => 'Hệ thống văn phòng (Bản đồ)',
            'spacer' => 'Khoảng cách', 'divider' => 'Đường kẻ',
        ];

        $data = $posts->map(fn($post) => [
            'id'     => $post->id,
            'title'  => $post->title,
            'blocks' => $post->blocks->map(fn($b) => [
                'id'    => $b->id,
                'type'  => $b->type,
                'label' => $blockNames[$b->type] ?? ucfirst($b->type),
                'order' => $b->order,
            ]),
        ]);

        return response()->json($data);
    }

    /**
     * Copy selected blocks from another post into this post
     */
    public function copyBlocksFrom(Request $request, Post $post)
    {
        $request->validate([
            'block_ids'   => 'required|array',
            'block_ids.*' => 'integer|exists:post_blocks,id',
        ]);

        $maxOrder = $post->blocks()->max('order') ?? -1;
        $blocks   = PostBlock::whereIn('id', $request->block_ids)->orderBy('order')->get();

        foreach ($blocks as $i => $block) {
            PostBlock::create([
                'post_id' => $post->id,
                'type'    => $block->type,
                'content' => $block->content,
                'order'   => $maxOrder + 1 + $i,
            ]);
        }

        return response()->json(['success' => true, 'copied' => $blocks->count()]);
    }

    /**
     * Publish a single block's content to overwrite multiple target blocks
     */
    public function publishBlock(Request $request, Post $post)
    {
        $request->validate([
            'source_type'      => 'required|string',
            'source_content'   => 'required', // Array/Object
            'target_block_ids' => 'required|array',
            'target_block_ids.*' => 'integer|exists:post_blocks,id',
        ]);

        // Bulk update using Query Builder requires manual JSON encoding for JSON columns
        $content = is_string($request->source_content) ? $request->source_content : json_encode($request->source_content);

        $updated = PostBlock::whereIn('id', $request->target_block_ids)->update([
            'type'       => $request->source_type,
            'content'    => $content,
            'updated_at' => now(),
        ]);

        return response()->json(['success' => true, 'updated' => $updated]);
    }

    /** Helper lấy ID chuyên mục và con cháu */
    private function getAllCategoryIds($categoryId)
    {
        $ids = [(int)$categoryId];
        $children = PostCategory::where('parent_id', $categoryId)->pluck('id')->toArray();
        foreach ($children as $childId) {
            $ids = array_merge($ids, $this->getAllCategoryIds($childId));
        }
        return array_unique($ids);
    }
}
