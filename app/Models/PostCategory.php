<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PostCategory extends Model
{
    protected $fillable = ['name', 'slug', 'description', 'parent_id'];

    /** Quan hệ cha */
    public function parent()
    {
        return $this->belongsTo(PostCategory::class, 'parent_id');
    }

    /** Quan hệ con trực tiếp */
    public function children()
    {
        return $this->hasMany(PostCategory::class, 'parent_id');
    }

    /** Bài viết thuộc chuyên mục */
    public function posts()
    {
        return $this->hasMany(Post::class, 'category_id');
    }

    /**
     * Kiểm tra xem $ancestorId có phải là con (cháu) của $this không.
     * Dùng để phát hiện vòng lặp cha – con.
     */
    public function isDescendantOf(int $ancestorId): bool
    {
        $current = $this;
        while ($current->parent_id !== null) {
            if ($current->parent_id === $ancestorId) {
                return true;
            }
            $current = $current->parent;
            if ($current === null) break;
        }
        return false;
    }
}
