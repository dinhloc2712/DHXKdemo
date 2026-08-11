<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TeachingTemplate;
use App\Models\TeachingTemplateItem;
use App\Models\TeachingTemplateSession;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class TeachingTemplateController extends Controller
{
    /** Danh sách mẫu */
    public function index()
    {
        $this->authorize('view_teaching_template');
        $perPage = request('per_page', 15);
        $search  = request('search');

        $templates = TeachingTemplate::withCount(['items', 'sessions'])
            ->with('creator')
            ->when($search, fn ($q) => $q->where('name', 'like', "%{$search}%"))
            ->latest()
            ->paginate($perPage);

        return view('admin.teaching-templates.index', compact('templates'));
    }

    /** Form tạo mẫu mới */
    public function create()
    {
        $this->authorize('create_teaching_template');
        $template = null;
        return view('admin.teaching-templates._form', compact('template'));
    }

    /** Form chỉnh sửa mẫu */
    public function edit(TeachingTemplate $teachingTemplate)
    {
        $this->authorize('update_teaching_template');
        $teachingTemplate->load([
            'sessions' => fn ($q) => $q->orderBy('sort_order'),
            'sessions.items' => fn ($q) => $q->orderBy('sort_order'),
            'teachingProgress',
        ]);
        $template = $teachingTemplate;
        return view('admin.teaching-templates._form', compact('template'));
    }

    /** Tạo mẫu mới */
    public function store(Request $request)
    {
        $this->authorize('create_teaching_template');
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);
        $template = TeachingTemplate::create(array_merge($data, ['created_by' => auth()->id()]));

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['success' => true, 'id' => $template->id, 'name' => $template->name]);
        }

        return redirect()->route('admin.teaching-templates.edit', $template)
            ->with('success', 'Đã tạo mẫu: '.$template->name.'. Bạn có thể bắt đầu thêm buổi học.');
    }

    /** Xem chi tiết mẫu (JSON) */
    public function show(TeachingTemplate $teachingTemplate)
    {
        $this->authorize('view_teaching_template');
        $teachingTemplate->load('items');

        return response()->json($teachingTemplate);
    }

    /** Cập nhật tên/mô tả mẫu */
    public function update(Request $request, TeachingTemplate $teachingTemplate)
    {
        $this->authorize('update_teaching_template');
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);
        $teachingTemplate->update($data);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['success' => true]);
        }

        return back()->with('success', 'Đã cập nhật mẫu.');
    }

    /** Xoá mẫu */
    public function destroy(TeachingTemplate $teachingTemplate)
    {
        $this->authorize('delete_teaching_template');
        // Xoá file vật lý
        foreach ($teachingTemplate->items as $item) {
            foreach ($item->attachments_list as $a) {
                Storage::disk('private')->delete($a['path']);
            }
        }
        $teachingTemplate->delete();

        if (request()->ajax() || request()->wantsJson()) {
            return response()->json(['success' => true]);
        }

        return back()->with('success', 'Đã xoá mẫu.');
    }

    /** Nhân bản mẫu */
    public function duplicate(TeachingTemplate $teachingTemplate)
    {
        $this->authorize('create_teaching_template');

        $newTemplate = $teachingTemplate->replicate();
        $newTemplate->name = $teachingTemplate->name.' (Bản sao)';
        $newTemplate->save();

        foreach ($teachingTemplate->sessions as $session) {
            $newSession = $session->replicate();
            $newSession->template_id = $newTemplate->id;
            $newSession->save();

            foreach ($session->items as $item) {
                $newItem = $item->replicate();
                $newItem->template_id = $newTemplate->id;
                $newItem->teaching_template_session_id = $newSession->id;

                // Copy file đính kèm
                $copiedAttachments = [];
                foreach ($item->attachments_list as $a) {
                    $srcPath = $a['path'];
                    if (Storage::disk('private')->exists($srcPath)) {
                        $destFolder = "teaching_templates/{$newTemplate->id}";
                        $destPath = $destFolder.'/'.uniqid().'_'.basename($srcPath);
                        Storage::disk('private')->copy($srcPath, $destPath);
                        $copiedAttachments[] = [
                            'path' => $destPath,
                            'original_name' => $a['original_name'],
                            'size' => $a['size'],
                            'mime' => $a['mime'] ?? null,
                        ];
                    }
                }
                $newItem->attachments = $copiedAttachments ?: null;
                $newItem->save();
            }
        }

        if (request()->ajax() || request()->wantsJson()) {
            return response()->json(['success' => true]);
        }

        return back()->with('success', 'Đã nhân bản mẫu thành công.');
    }

    /** Thêm buổi dạy mới (Session) vào mẫu */
    public function storeSession(Request $request, TeachingTemplate $teachingTemplate)
    {
        $this->authorize('update_teaching_template');
        $data = $request->validate([
            'title' => 'required|string|max:255',
        ]);

        $session = $teachingTemplate->sessions()->create([
            'title' => $data['title'],
            'sort_order' => $teachingTemplate->sessions()->count() + 1,
            'offset_days' => ($teachingTemplate->sessions()->max('offset_days') ?? -1) + 1,
        ]);

        return response()->json(['success' => true, 'session' => $session]);
    }

    /** Cập nhật tên buổi dạy */
    public function updateSession(Request $request, TeachingTemplate $teachingTemplate, TeachingTemplateSession $session)
    {
        $this->authorize('update_teaching_template');
        if ($session->template_id !== $teachingTemplate->id) {
            abort(403);
        }

        $data = $request->validate([
            'title' => 'required|string|max:255',
        ]);

        $session->update($data);

        return response()->json(['success' => true]);
    }

    /** Xoá buổi dạy (xoá luôn các hạng mục bên trong) */
    public function destroySession(TeachingTemplate $teachingTemplate, TeachingTemplateSession $session)
    {
        $this->authorize('update_teaching_template');
        if ($session->template_id !== $teachingTemplate->id) {
            abort(403);
        }

        // Xoá file của các hạng mục bên trong
        foreach ($session->items as $item) {
            foreach ($item->attachments_list as $a) {
                Storage::disk('private')->delete($a['path']);
            }
        }

        $session->delete();

        return response()->json(['success' => true]);
    }

    // ─── ITEMS ────────────────────────────────────────────────

    /** Thêm buổi vào mẫu */
    public function storeItem(Request $request, TeachingTemplate $teachingTemplate)
    {
        $this->authorize('create_teaching_template');
        $data = $request->validate([
            'teaching_template_session_id' => 'required|exists:teaching_template_sessions,id',
            'title' => 'required|string|max:255',
            'performer' => 'nullable|string|max:255',
            'content' => 'nullable|string',
            'materials' => 'nullable|string',
            'duration_minutes' => 'nullable|integer|min:0',
            'control' => 'nullable|string',
            'notes' => 'nullable|string',
            'attachments' => 'nullable|array',
            'attachments.*' => 'file|max:20480',
        ]);

        $attachmentPaths = [];
        if ($request->hasFile('attachments')) {
            foreach ($request->file('attachments') as $file) {
                $folder = "teaching_templates/{$teachingTemplate->id}";
                $path = $file->store($folder, 'private');
                $attachmentPaths[] = [
                    'path' => $path,
                    'original_name' => $file->getClientOriginalName(),
                    'size' => $file->getSize(),
                    'mime' => $file->getMimeType(),
                ];
            }
        }

        $item = $teachingTemplate->items()->create([
            'teaching_template_session_id' => $data['teaching_template_session_id'],
            'title' => $data['title'],
            'performer' => $data['performer'] ?? null,
            'content' => $data['content'] ?? null,
            'materials' => $data['materials'] ?? null,
            'duration_minutes' => $data['duration_minutes'] ?? null,
            'control' => $data['control'] ?? null,
            'notes' => $data['notes'] ?? null,
            'sort_order' => $teachingTemplate->items()->count(),
            'attachments' => $attachmentPaths ?: null,
        ]);

        return response()->json(['success' => true, 'item' => $item]);
    }

    /** Sửa buổi trong mẫu */
    public function updateItem(Request $request, TeachingTemplate $teachingTemplate, TeachingTemplateItem $item)
    {
        $this->authorize('update_teaching_template');
        if ($item->template_id !== $teachingTemplate->id) {
            abort(403);
        }

        $data = $request->validate([
            'teaching_template_session_id' => 'required|exists:teaching_template_sessions,id',
            'title' => 'required|string|max:255',
            'performer' => 'nullable|string|max:255',
            'content' => 'nullable|string',
            'materials' => 'nullable|string',
            'duration_minutes' => 'nullable|integer|min:0',
            'control' => 'nullable|string',
            'notes' => 'nullable|string',
            'new_attachments' => 'nullable|array',
            'new_attachments.*' => 'file|max:20480',
            'remove_paths' => 'nullable|array',
            'remove_paths.*' => 'string',
        ]);

        $existing = $item->attachments_list;

        // Xoá file được yêu cầu
        if (! empty($data['remove_paths'])) {
            $existing = array_values(array_filter($existing, fn ($a) => ! in_array($a['path'], $data['remove_paths'])));
            foreach ($data['remove_paths'] as $p) {
                Storage::disk('private')->delete($p);
            }
        }

        // Thêm file mới
        if ($request->hasFile('new_attachments')) {
            foreach ($request->file('new_attachments') as $file) {
                $folder = "teaching_templates/{$teachingTemplate->id}";
                $path = $file->store($folder, 'private');
                $existing[] = [
                    'path' => $path,
                    'original_name' => $file->getClientOriginalName(),
                    'size' => $file->getSize(),
                    'mime' => $file->getMimeType(),
                ];
            }
        }

        $item->update([
            'teaching_template_session_id' => $data['teaching_template_session_id'],
            'title' => $data['title'],
            'performer' => $data['performer'] ?? null,
            'content' => $data['content'] ?? null,
            'materials' => $data['materials'] ?? null,
            'duration_minutes' => $data['duration_minutes'] ?? null,
            'control' => $data['control'] ?? null,
            'notes' => $data['notes'] ?? null,
            'attachments' => $existing ?: null,
        ]);

        return response()->json(['success' => true]);
    }

    /** Xoá buổi trong mẫu */
    public function destroyItem(TeachingTemplate $teachingTemplate, TeachingTemplateItem $item)
    {
        $this->authorize('delete_teaching_template');
        if ($item->template_id !== $teachingTemplate->id) {
            abort(403);
        }

        foreach ($item->attachments_list as $a) {
            Storage::disk('private')->delete($a['path']);
        }
        $item->delete();

        return response()->json(['success' => true]);
    }

    /** Nhân bản một buổi trong mẫu */
    public function duplicateItem(TeachingTemplate $teachingTemplate, TeachingTemplateItem $item)
    {
        $this->authorize('create_teaching_template');
        if ($item->template_id !== $teachingTemplate->id) {
            abort(403);
        }

        $newItem = $item->replicate();
        $newItem->title = $item->title.' (Copy)';
        $newItem->sort_order = $teachingTemplate->items()->count();

        // Copy file đính kèm
        $copiedAttachments = [];
        foreach ($item->attachments_list as $a) {
            $srcPath = $a['path'];
            if (Storage::disk('private')->exists($srcPath)) {
                $destFolder = "teaching_templates/{$teachingTemplate->id}";
                $destPath = $destFolder.'/'.uniqid().'_'.basename($srcPath);
                Storage::disk('private')->copy($srcPath, $destPath);
                $copiedAttachments[] = [
                    'path' => $destPath,
                    'original_name' => $a['original_name'],
                    'size' => $a['size'],
                    'mime' => $a['mime'] ?? null,
                ];
            }
        }
        $newItem->attachments = $copiedAttachments ?: null;
        $newItem->save();

        return response()->json(['success' => true]);
    }

    /** Serve file đính kèm của template item */
    public function serveItemFile(TeachingTemplate $teachingTemplate, TeachingTemplateItem $item, Request $request)
    {
        $this->authorize('view_teaching_template');
        if ($item->template_id !== $teachingTemplate->id) {
            abort(403);
        }

        $path = $request->input('path');
        if (str_contains($path, '..') || ! str_starts_with($path, "teaching_templates/{$teachingTemplate->id}/")) {
            abort(403);
        }

        if (! Storage::disk('private')->exists($path)) {
            abort(404);
        }

        $attachment = collect($item->attachments_list)->firstWhere('path', $path);
        $filename = $attachment['original_name'] ?? basename($path);

        return response()->file(
            storage_path('app/private/'.$path),
            ['Content-Disposition' => 'inline; filename="'.$filename.'"']
        );
    }

    /**
     * Tải file Excel mẫu
     */
    public function exportExcelTemplate()
    {
        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Quy trình giảng dạy');

        // Headers
        $headers = [
            'A1' => 'Tên buổi',
            'B1' => 'Hạng mục',
            'C1' => 'Người thực hiện',
            'D1' => 'Cách thực hiện',
            'E1' => 'Tài liệu sử dụng',
            'F1' => 'Thời gian (phút)',
            'G1' => 'Kiểm soát',
            'H1' => 'Ghi chú',
        ];

        foreach ($headers as $cell => $value) {
            $sheet->setCellValue($cell, $value);
        }

        // Style header
        $headerStyle = [
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF'], 'size' => 12],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '4e73df']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
        ];
        $sheet->getStyle('A1:H1')->applyFromArray($headerStyle);
        $sheet->getRowDimension(1)->setRowHeight(28);

        // Sample data rows
        $sampleData = [
            ['Buổi 1', 'Khởi động', 'Giáo viên', 'Mở đầu bài học, đặt vấn đề', '', 5, '', ''],
            ['Buổi 1', 'Kiểm tra bài cũ', 'Học viên', 'Học viên lên bảng trình bày', '', 15, 'Giáo viên chấm điểm', ''],
            ['Buổi 1', 'Kaiwa từng bài', 'Cả lớp', 'Nói chuyện theo cặp, theo nhóm', 'Sách giáo khoa', 30, 'Theo dõi phát âm', ''],
            ['Buổi 1', 'Giao bài về nhà', 'Giáo viên', 'Giao bài tập về nhà', '', 5, '', ''],
            ['Buổi 2', 'Khởi động', 'Giáo viên', '', '', 5, '', ''],
            ['Buổi 2', 'Học từ vựng', 'Học viên và GV', 'Thực hành flashcard', 'Flashcard Unit 3', 20, '', ''],
        ];

        $row = 2;
        $startMergeRow = 2;
        $currentSession = $sampleData[0][0] ?? '';

        foreach ($sampleData as $index => $data) {
            $col = 'A';
            foreach ($data as $val) {
                $sheet->setCellValue($col . $row, $val);
                $col++;
            }
            // Alternate row color
            if ($row % 2 === 0) {
                $sheet->getStyle("A{$row}:H{$row}")->applyFromArray([
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'f0f4ff']]
                ]);
            }

            $nextSession = $sampleData[$index + 1][0] ?? null;

            // Merge if it's the last row of the current session group
            if ($index === count($sampleData) - 1 || $nextSession !== $currentSession) {
                if ($row > $startMergeRow) {
                    $sheet->mergeCells("A{$startMergeRow}:A{$row}");
                    $sheet->getStyle("A{$startMergeRow}:A{$row}")->getAlignment()
                        ->setVertical(Alignment::VERTICAL_CENTER)
                        ->setHorizontal(Alignment::HORIZONTAL_CENTER);
                }
                $startMergeRow = $row + 1;
                $currentSession = $nextSession;
            }

            $row++;
        }

        // Column widths
        $widths = ['A' => 15, 'B' => 25, 'C' => 20, 'D' => 35, 'E' => 25, 'F' => 18, 'G' => 25, 'H' => 20];
        foreach ($widths as $col => $width) {
            $sheet->getColumnDimension($col)->setWidth($width);
        }

        // Add note sheet
        $noteSheet = $spreadsheet->createSheet();
        $noteSheet->setTitle('Hướng dẫn');
        $noteSheet->setCellValue('A1', 'Hướng dẫn điền file import');
        $noteSheet->setCellValue('A3', '• Cột "Tên buổi": Ghi tên buổi học. Các hạng mục cùng buổi để chung tên buổi.');
        $noteSheet->setCellValue('A4', '• Cột "Hạng mục": Tên hạng mục giảng dạy trong buổi đó. (Bắt buộc)');
        $noteSheet->setCellValue('A5', '• Cột "Tài liệu sử dụng": Tên tài liệu, giáo cụ sử dụng (tùy chọn).');
        $noteSheet->setCellValue('A6', '• Cột "Thời gian (phút)": Nhập số phút, để trống nếu không có.');
        $noteSheet->setCellValue('A7', '• Không xóa dòng tiêu đề (hàng 1).');
        $noteSheet->getColumnDimension('A')->setWidth(80);

        $writer = new Xlsx($spreadsheet);
        $filename = 'mau_quy_trinh_giang_day.xlsx';

        return response()->streamDownload(function () use ($writer) {
            $writer->save('php://output');
        }, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Cache-Control' => 'max-age=0',
        ]);

    }

    /**
     * Import mẫu quy trình từ file Excel
     */
    public function importExcel(Request $request)
    {
        $this->authorize('create_teaching_template');

        $request->validate([
            'name' => 'required|string|max:255',
            'file' => 'required|file|mimes:xlsx,xls|max:10240',
        ]);

        try {
            $spreadsheet = IOFactory::load($request->file('file')->getPathname());
            $sheet = $spreadsheet->getSheet(0);
            $rows = $sheet->toArray(null, true, true, true);

            // Remove header row
            array_shift($rows);

            // Group rows by session name
            $sessionMap = []; // sessionName => [items]
            $currentSessionName = '';
            
            foreach ($rows as $row) {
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

            if (empty($sessionMap)) {
                return response()->json(['success' => false, 'message' => 'File Excel không có dữ liệu hợp lệ.'], 422);
            }

            // Create template
            $template = TeachingTemplate::create([
                'name' => $request->input('name'),
                'description' => $request->input('description', ''),
                'created_by' => auth()->id(),
            ]);

            $sessionsCount = 0;
            $itemsCount = 0;
            $sortOrder = 1;

            foreach ($sessionMap as $sessionName => $items) {
                $session = $template->sessions()->create([
                    'title' => $sessionName,
                    'sort_order' => $sortOrder++,
                    'offset_days' => $sessionsCount, // day offset per session
                ]);

                $itemSort = 1;
                foreach ($items as $itemData) {
                    $session->items()->create(array_merge($itemData, [
                        'template_id' => $template->id,
                        'sort_order' => $itemSort++,
                    ]));
                    $itemsCount++;
                }

                $sessionsCount++;
            }

            return response()->json([
                'success' => true,
                'sessions_count' => $sessionsCount,
                'items_count' => $itemsCount,
            ]);

        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Lỗi xử lý file: '.$e->getMessage()], 500);
        }
    }
}
