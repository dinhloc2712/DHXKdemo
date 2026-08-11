<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\Request;

class SiteLayoutController extends Controller
{
    private const KEY_GLOBAL_HEADER = 'global_header_content';
    private const KEY_GLOBAL_FOOTER = 'global_footer_content';

    public function editHeader()
    {
        $this->authorize('view_global_header');

        $content = $this->decodeJsonSetting(self::KEY_GLOBAL_HEADER) ?? [];

        return view('admin.site-layout.header', compact('content'));
    }

    public function updateHeader(Request $request)
    {
        $this->authorize('update_global_header');

        $json = (string) $request->input('content_json', '');
        $decoded = $this->decodeJson($json);

        SiteSetting::set(self::KEY_GLOBAL_HEADER, json_encode($decoded, JSON_UNESCAPED_UNICODE), 'Header chung (JSON)');

        return back()->with('success', 'Đã lưu Header chung.');
    }

    public function destroyHeader()
    {
        $this->authorize('delete_global_header');

        SiteSetting::forget(self::KEY_GLOBAL_HEADER);

        return back()->with('success', 'Đã khôi phục Header chung về mặc định.');
    }

    public function editFooter()
    {
        $this->authorize('view_global_footer');

        $content = $this->decodeJsonSetting(self::KEY_GLOBAL_FOOTER) ?? [];

        return view('admin.site-layout.footer', compact('content'));
    }

    public function updateFooter(Request $request)
    {
        $this->authorize('update_global_footer');

        $json = (string) $request->input('content_json', '');
        $decoded = $this->decodeJson($json);

        SiteSetting::set(self::KEY_GLOBAL_FOOTER, json_encode($decoded, JSON_UNESCAPED_UNICODE), 'Footer chung (JSON)');

        return back()->with('success', 'Đã lưu Footer chung.');
    }

    public function destroyFooter()
    {
        $this->authorize('delete_global_footer');

        SiteSetting::forget(self::KEY_GLOBAL_FOOTER);

        return back()->with('success', 'Đã khôi phục Footer chung về mặc định.');
    }

    public function editLaborPosts()
    {
        $this->authorize('view_post');

        $allCats = \App\Models\PostCategory::orderBy('name')->get();
        $categories = collect();
        $this->sortCategoriesHierarchically($allCats, null, $categories);

        $studyAbroadCategoryId = \App\Models\SiteSetting::get('labor_study_abroad_category');
        $exportCategoryId = \App\Models\SiteSetting::get('labor_export_category');
        $marqueeText = \App\Models\SiteSetting::get('labor_program_marquee_text');
        if (is_null($marqueeText)) {
            $marqueeText = 'Chào mừng bạn đến với Cổng thông tin Chương trình của KBTECH! Khám phá ngay các cơ hội du học Nhật Bản, Hàn Quốc, Đài Loan và hàng ngàn vị trí xuất khẩu lao động, kỹ sư chất lượng cao thu nhập hấp dẫn! Chúc bạn tìm được cơ hội phát triển bản thân lý tưởng nhất!';
        }

        return view('admin.site-layout.labor-posts', compact('categories', 'studyAbroadCategoryId', 'exportCategoryId', 'marqueeText'));
    }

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

    public function updateLaborPosts(Request $request)
    {
        $this->authorize('update_post');

        $studyAbroadId = $request->input('study_abroad_category_id');
        $exportId = $request->input('export_category_id');
        $marqueeText = $request->input('marquee_text');

        \App\Models\SiteSetting::set('labor_study_abroad_category', (string) $studyAbroadId, 'Chuyên mục bài viết Du học');
        \App\Models\SiteSetting::set('labor_export_category', (string) $exportId, 'Chuyên mục bài viết Xuất khẩu');
        \App\Models\SiteSetting::set('labor_program_marquee_text', (string) $marqueeText, 'Dòng chữ chạy đầu trang Chương trình');

        return back()->with('success', 'Đã cập nhật cấu hình cho chương trình du học và xuất khẩu.');
    }

    private function decodeJsonSetting(string $key): ?array
    {
        $raw = SiteSetting::get($key);
        if (!$raw) return null;

        return $this->decodeJson((string) $raw);
    }

    private function decodeJson(string $json): array
    {
        $decoded = json_decode($json, true);
        if (!is_array($decoded)) {
            // Fallback: accept empty/invalid payload as empty config
            return [];
        }
        return $decoded;
    }
}

