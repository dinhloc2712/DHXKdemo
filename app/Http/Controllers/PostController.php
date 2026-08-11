<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Post;

class PostController extends Controller
{
    /**
     * Display the specified post.
     */
    public function show($slug)
    {
        $lastSegment = collect(explode('/', $slug))->last();

        $query = Post::where(function ($q) use ($slug, $lastSegment) {
            $q->where('slug', $slug)
              ->orWhere('slug', $lastSegment)
              ->orWhere('slug', 'like', "%/{$lastSegment}");
        });

        // Chỉ cho phép xem nếu bài đã xuất bản, HOẶC người dùng đang đăng nhập (quản trị viên tự xem preview)
        if (!auth()->check()) {
            $query->where('status', 'published');
        }

        $post = $query->with(['blocks' => function ($q) {
                $q->orderBy('order', 'asc');
            }])
            ->firstOrFail();

        // Nếu truy cập qua link cũ có chứa dấu gạch chéo (/), tự động chuyển hướng 301 về link ngắn sạch
        if (str_contains($slug, '/')) {
            return redirect()->route('posts.show', $lastSegment, 301);
        }

        return view('posts.show', compact('post'));
    }
}
