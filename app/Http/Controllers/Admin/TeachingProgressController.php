<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TeachingProgress;
use App\Models\TeachingProgressSession;
use App\Models\TeachingTemplate;
use App\Models\TeachingTemplateSession;
use App\Models\TeachingTemplateItem;
use Illuminate\Http\Request;
use PhpOffice\PhpSpreadsheet\IOFactory;

class TeachingProgressController extends Controller
{
    /** Danh sách tiến độ */
    public function index()
    {
        $perPage = request('per_page', 15);
        $search  = request('search');
        $creatorId = request('creator_id');
        $sortColumn = request('sort_column', 'created_at');
        $sortOrder = request('sort_order', 'desc');

        $allowedSorts = ['id', 'content', 'created_at'];
        if (!in_array($sortColumn, $allowedSorts)) {
            $sortColumn = 'created_at';
        }

        $progresses = TeachingProgress::withCount('sessions')
            ->with('creator')
            ->when($search, fn ($q) => $q->where('content', 'like', "%{$search}%"))
            ->when($creatorId, fn ($q) => $q->where('created_by', $creatorId))
            ->orderBy($sortColumn, $sortOrder)
            ->paginate($perPage);

        $creatorIds = TeachingProgress::distinct()->pluck('created_by');
        $creators = \App\Models\User::whereIn('id', $creatorIds)->get();

        return view('admin.teaching-progresses.index', compact('progresses', 'sortColumn', 'sortOrder', 'creators'));
    }

    /** Form tạo mới */
    public function create()
    {
        return view('admin.teaching-progresses.create');
    }

    /** Lưu nội dung chính */
    public function store(Request $request)
    {
        $data = $request->validate([
            'content' => 'required|string|max:255',
        ]);

        $progress = TeachingProgress::create(array_merge($data, ['created_by' => auth()->id()]));

        return redirect()->route('admin.teaching-progresses.edit', $progress)
            ->with('success', 'Tạo tiến độ thành công! Vui lòng thêm các buổi học bên dưới.');
    }

    /** Form chỉnh sửa */
    public function edit(TeachingProgress $teachingProgress)
    {
        $teachingProgress->load('sessions');
        return view('admin.teaching-progresses.edit', compact('teachingProgress'));
    }

    /** Cập nhật nội dung chính */
    public function update(Request $request, TeachingProgress $teachingProgress)
    {
        $data = $request->validate([
            'content' => 'required|string|max:255',
        ]);

        $teachingProgress->update($data);

        return back()->with('success', 'Cập nhật tiến độ thành công.');
    }

    /** Xoá nội dung chính */
    public function destroy(TeachingProgress $teachingProgress)
    {
        $teachingProgress->delete();
        return redirect()->route('admin.teaching-progresses.index')->with('success', 'Đã xoá tiến độ giảng dạy.');
    }

    // ==========================================
    // QUẢN LÝ BUỔI HỌC (SESSIONS)
    // ==========================================

    /** Thêm buổi học mới */
    public function storeSession(Request $request, TeachingProgress $teachingProgress)
    {
        $data = $request->validate([
            'session_name' => 'required|string|max:255',
            'title' => 'nullable|string|max:255',
            'progress_content' => 'nullable|string',
            'practice_exercises' => 'nullable|string',
            'performer' => 'nullable|string|max:255',
            'time' => 'nullable|string|max:255',
        ]);

        $maxSort = $teachingProgress->sessions()->max('sort_order') ?? 0;
        $data['sort_order'] = $maxSort + 1;

        $teachingProgress->sessions()->create($data);

        return response()->json(['message' => 'Thêm buổi học thành công']);
    }

    /** Cập nhật buổi học */
    public function updateSession(Request $request, TeachingProgress $teachingProgress, TeachingProgressSession $session)
    {
        $data = $request->validate([
            'session_name' => 'required|string|max:255',
            'title' => 'nullable|string|max:255',
            'progress_content' => 'nullable|string',
            'practice_exercises' => 'nullable|string',
            'performer' => 'nullable|string|max:255',
            'time' => 'nullable|string|max:255',
        ]);

        $session->update($data);

        return response()->json(['message' => 'Cập nhật buổi học thành công']);
    }

    /** Xoá buổi học */
    public function destroySession(TeachingProgress $teachingProgress, TeachingProgressSession $session)
    {
        $session->delete();
        return response()->json(['message' => 'Đã xoá buổi học']);
    }

    /** Import Excel sessions */
    public function importExcel(Request $request, TeachingProgress $teachingProgress)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls|max:10240',
        ]);

        try {
            $spreadsheet = IOFactory::load($request->file('file')->getPathname());
            
            // Import teaching progress from sheet 1
            $sheet = $spreadsheet->getSheet(0);
            $rows = $sheet->toArray(null, true, true, true);

            // Bỏ qua 2 dòng tiêu đề (2 dòng đầu tiên)
            array_shift($rows);
            array_shift($rows);

            $sessionsCount = 0;
            $maxSort = $teachingProgress->sessions()->max('sort_order') ?? 0;
            $currentTitle = '';

            foreach ($rows as $row) {
                $rawA = trim($row['A'] ?? '');
                $rawB = trim($row['B'] ?? '');
                $rawC = trim($row['C'] ?? '');
                $rawD = trim($row['D'] ?? '');
                $rawE = trim($row['E'] ?? '');
                $rawF = trim($row['F'] ?? '');

                if ($rawA === '' && $rawB === '' && $rawC === '' && $rawD === '' && $rawE === '' && $rawF === '') {
                    continue; // Skip completely empty rows
                }

                // Cột A: Tên buổi, Cột B: Tên bài học, Cột C: Tiến độ, Cột D: Bài tập, Cột E: Phụ trách, Cột F: Thời gian
                if ($rawB !== '') {
                    $currentTitle = $rawB;
                }
                
                $title = $currentTitle;
                $sessionName = $rawA;
                $content = $rawC;
                $practiceExercises = $rawD;
                $performer = $rawE;
                $time = $rawF;

                // Chỉ tạo session nếu có title
                if ($title === '') {
                    continue;
                }

                $maxSort++;

                $teachingProgress->sessions()->create([
                    'session_name' => $sessionName,
                    'title' => $title,
                    'progress_content' => $content,
                    'practice_exercises' => $practiceExercises,
                    'performer' => $performer,
                    'time' => $time,
                    'sort_order' => $maxSort,
                ]);

                $sessionsCount++;
            }

            // Import teaching template from sheet 2 if exists
            $templateData = null;
            if ($spreadsheet->getSheetCount() > 1) {
                $templateSheet = $spreadsheet->getSheet(1);
                $templateRows = $templateSheet->toArray(null, true, true, true);
                
                // Bỏ qua 2 dòng tiêu đề (2 dòng đầu tiên)
                array_shift($templateRows);
                array_shift($templateRows);
                
                // Group rows by session name
                $sessionMap = [];
                $currentSessionName = '';
                
                foreach ($templateRows as $row) {
                    if (trim($row['A'] ?? '') !== '') {
                        $currentSessionName = trim($row['A']);
                    }
                    
                    $sessionName = $currentSessionName;
                    $itemTitle = trim($row['B'] ?? '');
                    
                    if (! $sessionName || ! $itemTitle) {
                        continue;
                    }
                    
                    if (! isset($sessionMap[$sessionName])) {
                        $sessionMap[$sessionName] = [];
                    }
                    
                    $sessionMap[$sessionName][] = [
                        'title' => $itemTitle,
                        'performer' => trim($row['C'] ?? ''),
                        'content' => trim($row['D'] ?? ''),
                        'materials' => trim($row['E'] ?? ''),
                        'duration_minutes' => is_numeric($row['F'] ?? '') ? (int) $row['F'] : null,
                        'control' => trim($row['G'] ?? ''),
                        'notes' => trim($row['H'] ?? ''),
                    ];
                }
                
                if (! empty($sessionMap)) {
                    // Create template with name based on teaching progress
                    $template = TeachingTemplate::create([
                        'name' => 'Đề cương: ' . $teachingProgress->content,
                        'description' => 'Tự động tạo từ import tiến độ',
                        'created_by' => auth()->id(),
                    ]);
                    
                    $templateSessionsCount = 0;
                    $templateItemsCount = 0;
                    $sortOrder = 1;
                    
                    foreach ($sessionMap as $sessionName => $items) {
                        $session = $template->sessions()->create([
                            'title' => $sessionName,
                            'sort_order' => $sortOrder++,
                            'offset_days' => $templateSessionsCount,
                        ]);
                        
                        $itemSort = 1;
                        foreach ($items as $itemData) {
                            $session->items()->create(array_merge($itemData, [
                                'template_id' => $template->id,
                                'sort_order' => $itemSort++,
                            ]));
                            $templateItemsCount++;
                        }
                        $templateSessionsCount++;
                    }
                    
                    // Link template to teaching progress
                    $teachingProgress->update(['teaching_template_id' => $template->id]);
                    
                    $templateData = [
                        'template_id' => $template->id,
                        'template_name' => $template->name,
                        'sessions_count' => $templateSessionsCount,
                        'items_count' => $templateItemsCount,
                    ];
                }
            }

            return response()->json([
                'success' => true,
                'sessions_count' => $sessionsCount,
                'template' => $templateData,
            ]);

        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Lỗi xử lý file: '.$e->getMessage()], 500);
        }
    }
}
