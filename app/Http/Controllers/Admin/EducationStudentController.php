<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StudentProfile;
use App\Models\EducationAdmission;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EducationStudentController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('view_student_processing');

        $classrooms = \App\Models\Classroom::withCount('activeStudents')->orderBy('name')->get();
        $admissions = EducationAdmission::query()
            ->orderBy('intake_year', 'desc')
            ->orderBy('intake_month', 'desc')
            ->get();

        $user = auth()->user();
        if ($user->isAdmin()) {
            $processors = User::orderBy('name')->get(['id', 'name']);
            $consultants = User::where('is_active', true)->orderBy('name')->get(['id', 'name']);
        } else {
            $subordinateIds = $user->getAllSubordinateIds();
            $processors = User::whereIn('id', array_merge([$user->id], $subordinateIds))
                ->orderBy('name')
                ->get(['id', 'name']);
            $consultants = User::where('is_active', true)
                ->whereIn('id', array_merge([$user->id], $subordinateIds))
                ->orderBy('name')
                ->get(['id', 'name']);
        }

        $search = trim((string) $request->input('search', ''));
        $query = StudentProfile::with('classrooms');

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                    ->orWhere('student_code', 'like', "%{$search}%")
                    ->orWhere('student_phone', 'like', "%{$search}%")
                    ->orWhere('address', 'like', "%{$search}%");
            });
        }

        if ($request->filled('profile_type')) {
            $query->where('profile_type', $request->profile_type);
        }

        if ($request->filled('program_country')) {
            $query->where('program_country', $request->program_country);
        }

        if ($request->filled('stage')) {
            $query->where('stage', $request->stage);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('risk_level')) {
            $query->where('risk_level', $request->risk_level);
        }

        if ($request->filled('registration_from')) {
            $query->whereDate('registration_date', '>=', $request->registration_from);
        }

        if ($request->filled('registration_to')) {
            $query->whereDate('registration_date', '<=', $request->registration_to);
        }

        if ($request->filled('classroom_id')) {
            $query->whereHas('classrooms', function ($q) use ($request) {
                $q->where('classrooms.id', $request->classroom_id);
            });
        }

        if ($request->filled('education_admission_id')) {
            $query->where('education_admission_id', $request->education_admission_id);
        }

        if ($request->filled('processor_id')) {
            $query->where('processor_id', $request->processor_id);
        }

        if ($request->filled('consultant_id')) {
            $query->where('consultant_id', $request->consultant_id);
        }

        $sortColumn = $request->string('sort_by', 'student_code')->toString();
        $sortOrder = $request->string('sort_order', 'desc')->toString();
        $sortOrder = $sortOrder === 'asc' ? 'asc' : 'desc';

        $allowedSorts = ['student_code', 'full_name', 'updated_at'];
        if (in_array($sortColumn, $allowedSorts, true)) {
            $query->orderBy($sortColumn, $sortOrder);
        } else {
            $query->orderBy('student_code', 'desc');
        }

        $perPage = max(10, min(100, (int) $request->input('per_page', 15)));
        $students = $query->paginate($perPage);
        $students->appends($request->query());

        $profileTypesMetadata = StudentProfile::getProfileTypesMetadata();
        $statTotal = StudentProfile::count();
        $statCompleted = StudentProfile::where('status', 'completed')->count();

        // Calculate counts for each profile type
        $typeCounts = StudentProfile::select('profile_type', \DB::raw('count(*) as count'))
            ->groupBy('profile_type')
            ->pluck('count', 'profile_type')
            ->toArray();

        $profileTypes = [];
        foreach ($profileTypesMetadata as $type => $meta) {
            $profileTypes[$type] = array_merge($meta, [
                'count' => $typeCounts[$type] ?? 0,
            ]);
        }

        return view('admin.education_students.index', [
            'students' => $students,
            'classrooms' => $classrooms,
            'admissions' => $admissions,
            'processors' => $processors,
            'consultants' => $consultants,
            'sortColumn' => $sortColumn,
            'sortOrder' => $sortOrder,
            'statTotal' => $statTotal,
            'statCompleted' => $statCompleted,
            'profileTypes' => $profileTypes,
        ]);

    }

    public function exportExcel(Request $request)
    {
        $this->authorize('view_student_processing');

        $search = trim((string) $request->input('search', ''));
        $query = StudentProfile::with(['consultant', 'processor']);

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                    ->orWhere('student_code', 'like', "%{$search}%")
                    ->orWhere('student_phone', 'like', "%{$search}%")
                    ->orWhere('address', 'like', "%{$search}%");
            });
        }

        if ($request->filled('profile_type')) {
            $query->where('profile_type', $request->profile_type);
        }

        if ($request->filled('program_country')) {
            $query->where('program_country', $request->program_country);
        }

        if ($request->filled('stage')) {
            $query->where('stage', $request->stage);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('risk_level')) {
            $query->where('risk_level', $request->risk_level);
        }

        if ($request->filled('registration_from')) {
            $query->whereDate('registration_date', '>=', $request->registration_from);
        }

        if ($request->filled('registration_to')) {
            $query->whereDate('registration_date', '<=', $request->registration_to);
        }

        if ($request->filled('classroom_id')) {
            $query->whereHas('classrooms', function ($q) use ($request) {
                $q->where('classrooms.id', $request->classroom_id);
            });
        }

        if ($request->filled('education_admission_id')) {
            $query->where('education_admission_id', $request->education_admission_id);
        }

        if ($request->filled('consultant_id')) {
            $query->where('consultant_id', $request->consultant_id);
        }

        if ($request->filled('student_code')) {
            $query->where('student_code', $request->student_code);
        }

        $sortColumn = $request->string('sort_by', 'student_code')->toString();
        $sortOrder = $request->string('sort_order', 'desc')->toString();
        $sortOrder = $sortOrder === 'asc' ? 'asc' : 'desc';

        $allowedSorts = ['student_code', 'full_name', 'updated_at'];
        if (in_array($sortColumn, $allowedSorts, true)) {
            $query->orderBy($sortColumn, $sortOrder);
        } else {
            $query->orderBy('student_code', 'desc');
        }

        $students = $query->get();  

        $profileTypesMetadata = StudentProfile::getProfileTypesMetadata();

        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Title
        $sheet->mergeCells('A1:H1');
        $sheet->setCellValue('A1', 'DANH SÁCH HỌC VIÊN');
        $sheet->getStyle('A1')->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF'], 'size' => 14],
            'fill' => ['fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID, 'startColor' => ['rgb' => '4472C4']],
            'alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER, 'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER],
        ]);
        $sheet->getRowDimension(1)->setRowHeight(35);

        // Table Headers
        $headers = [
            'Mã học viên',
            'Họ tên',
            'Cán bộ tư vấn',
            'Thị trường',
            'Loại hồ sơ',
            'Ngày đăng ký',
            'Nguồn đầu vào',
            'Điểm tư vấn'
        ];
        $sheet->fromArray($headers, null, 'A2');
        $sheet->getStyle('A2:H2')->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID, 'startColor' => ['rgb' => 'ED7D31']],
            'alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER, 'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER],
            'borders' => ['allBorders' => ['borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN]],
        ]);
        $sheet->getRowDimension(2)->setRowHeight(25);

        // Set column A (student code) to text format to preserve full code
        $sheet->getStyle('A')->getNumberFormat()->setFormatCode(\PhpOffice\PhpSpreadsheet\Style\NumberFormat::FORMAT_TEXT);

        // Fill Data
        $row = 3;
        foreach ($students as $student) {
            $consultantName = $student->consultant->name ?? ($student->processor->name ?? 'N/A');
            $profileTypeLabel = $profileTypesMetadata[$student->profile_type]['label'] ?? $student->profile_type;

            // Generate student code based on registration date if available
            if (!empty($student->registration_date)) {
                try {
                    $regDateObj = \Carbon\Carbon::parse($student->registration_date);
                    $regDate = $regDateObj->format('d/m/Y');
                } catch (\Exception $e) {
                    $regDate = 'N/A';
                }
            } else {
                $regDate = 'N/A';
            }

            // Set student code as text to preserve full code
            $sheet->setCellValue('A' . $row, $student->student_code);
            $sheet->setCellValue('B' . $row, $student->full_name);
            $sheet->setCellValue('C' . $row, $consultantName);
            $sheet->setCellValue('D' . $row, $student->program_country ?? 'N/A');
            $sheet->setCellValue('E' . $row, $profileTypeLabel);
            $sheet->setCellValue('F' . $row, $regDate);
            $sheet->setCellValue('G' . $row, $student->source ?? 'N/A');
            $sheet->setCellValue('H' . $row, number_format($student->consultant_point ?? 0, 2, ',', '.'));

            $row++;
        }

        // Apply borders and alignment to data cells
        $lastRow = $row - 1;
        if ($lastRow >= 3) {
            $sheet->getStyle('A3:H' . $lastRow)->applyFromArray([
                'borders' => ['allBorders' => ['borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN]],
                'alignment' => [
                    'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                ],
            ]);
            
            // Center align code, market, type, date, source, points
            $sheet->getStyle('A3:A' . $lastRow)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle('D3:H' . $lastRow)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        }

        // Set row heights
        for ($i = 3; $i <= $lastRow; $i++) {
            $sheet->getRowDimension($i)->setRowHeight(22);
        }

        // Auto size columns
        foreach (range('A', 'H') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
        $fileName = 'Danh_sach_hoc_vien_' . date('d_m_Y') . '.xlsx';

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="' . urlencode($fileName) . '"');
        $writer->save('php://output');
        exit;
    }

    public function destroy(StudentProfile $student)
    {
        $this->authorize('delete_student_processing');

        $student->forceDelete();

        return redirect()->route('admin.education-students.index')->with('success', 'Đã xóa hồ sơ học viên.');
    }

    public function downloadTemplate()
    {
        $this->authorize('view_student_processing');

        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        
        // Title block
        $sheet->mergeCells('A1:G1');
        $sheet->setCellValue('A1', 'MẪU NHẬP HỌC VIÊN HÀNG LOẠT');
        $sheet->getStyle('A1')->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF'], 'size' => 13],
            'fill' => ['fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID, 'startColor' => ['rgb' => '0D9488']],
            'alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER, 'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER],
        ]);
        $sheet->getRowDimension(1)->setRowHeight(35);

        // Header
        $headers = [
            'Họ tên (*)',
            'Ngày sinh (*)',
            'Số điện thoại (*)',
            'Địa chỉ (*)',
            'Thị trường',
            'Loại hồ sơ (*)',
            'Ngày đăng ký (Không bắt buộc)'
        ];
        $sheet->fromArray($headers, null, 'A2');
        $sheet->getStyle('A2:G2')->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID, 'startColor' => ['rgb' => 'ED7D31']],
            'alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER, 'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER],
            'borders' => ['allBorders' => ['borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN]],
        ]);
        $sheet->getRowDimension(2)->setRowHeight(25);

        // Add instructions or sample row
        $sampleData = [
            [
                'Nguyễn Văn A',
                '15/08/2004',
                '0987654321',
                'TP. Vinh, Nghệ An',
                'Nhật Bản',
                'Du học',
                '19/05/2026'
            ],
            [
                'Trần Thị B',
                '20/12/2002',
                '0912345678',
                'Hà Nội',
                'Hàn Quốc',
                'Xuất khẩu',
                ''
            ]
        ];
        $sheet->fromArray($sampleData, null, 'A3');

        // Add explanation text at the bottom
        $sheet->setCellValue('A6', 'Lưu ý hướng dẫn điền thông tin:');
        $sheet->getStyle('A6')->getFont()->setBold(true)->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color('FF0000'));
        
        $sheet->setCellValue('A7', '1. Các cột có dấu (*) là bắt buộc phải nhập.');
        $sheet->setCellValue('A8', '2. Định dạng ngày sinh và ngày đăng ký: Ngày/Tháng/Năm (ví dụ: 15/08/2004) hoặc Năm/Tháng/Ngày (ví dụ: 2004/08/15).');
        $sheet->setCellValue('A9', '3. Các giá trị hợp lệ cho cột "Loại hồ sơ": Du học, Xuất khẩu, Kỹ sư, Ngoại ngữ, Tokutei mới, Tokutei quay lại, 18B (hoặc nhập tự do loại hồ sơ khác).');

        // Auto size columns
        foreach (range('A', 'G') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
        $fileName = 'Mau_nhap_hoc_vien.xlsx';

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="' . urlencode($fileName) . '"');
        $writer->save('php://output');
        exit;
    }

    public function importExcel(Request $request)
    {
        $this->authorize('view_student_processing');

        $request->validate([
            'excel_file' => 'required|file|mimes:xlsx,xls|max:10240',
        ], [
            'excel_file.required' => 'Vui lòng chọn file Excel.',
            'excel_file.mimes' => 'File tải lên phải có định dạng .xlsx hoặc .xls.',
            'excel_file.max' => 'Dung lượng file tối đa là 10MB.',
        ]);

        try {
            $file = $request->file('excel_file');
            $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($file->getRealPath());
            $sheet = $spreadsheet->getActiveSheet();
            $rows = $sheet->toArray(null, true, true, true);

            $successCount = 0;
            $skippedCount = 0;
            $skippedDetails = [];

            // Mapping profile type in Vietnamese to raw values
            $profileTypeMap = [
                'du hoc' => 'processing',
                'processing' => 'processing',
                'xuat khau' => 'export',
                'export' => 'export',
                'ky su' => 'engineer',
                'engineer' => 'engineer',
                'ngoai ngu' => 'language',
                'language' => 'language',
                'tokutei moi' => 'tokutei_new',
                'tokutei_new' => 'tokutei_new',
                'tokutei quay lai' => 'tokutei_return',
                'tokutei_return' => 'tokutei_return',
                '18b' => '18b',
            ];

            // Helper to clean accent for mapping
            $cleanString = function($str) {
                $str = preg_replace('/[áàảãạăắằẳẵặâấầẩẫậ]/u', 'a', $str);
                $str = preg_replace('/[éèẻẽẹêếềểễệ]/u', 'e', $str);
                $str = preg_replace('/[íìỉĩị]/u', 'i', $str);
                $str = preg_replace('/[óòỏõọôốồổỗộơớờởỡợ]/u', 'o', $str);
                $str = preg_replace('/[úùủũụưứừửữự]/u', 'u', $str);
                $str = preg_replace('/[ýỳỷỹỵ]/u', 'y', $str);
                $str = preg_replace('/[đ]/u', 'd', $str);
                return trim(strtolower($str));
            };

            $sanitizeString = function ($value) {
                if (!is_string($value)) {
                    return $value;
                }

                $cleaned = @iconv('UTF-8', 'UTF-8//IGNORE', $value);
                if ($cleaned === false) {
                    $cleaned = @iconv('CP1252', 'UTF-8//IGNORE', $value);
                }

                return $cleaned !== false ? $cleaned : $value;
            };

            // Helper to parse dates with multiple formats
            $parseImportDate = function ($dateRaw) {
                if (empty($dateRaw)) {
                    return null;
                }

                $timeZone = config('app.timezone') ?: 'UTC';
                if (is_numeric($dateRaw)) {
                    try {
                        $dateTime = \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject(
                            $dateRaw,
                            new \DateTimeZone($timeZone)
                        );
                        return \Carbon\Carbon::instance($dateTime)->startOfDay();
                    } catch (\Exception $e) {
                        // ignore and try string parsing
                    }
                }

                $formats = [
                    'd/m/Y',
                    'd/m/y',
                    'd-m-Y',
                    'd-m-y',
                    'Y/m/d',
                    'Y-m-d',
                ];

                foreach ($formats as $format) {
                    try {
                        $parsed = \Carbon\Carbon::createFromFormat($format, $dateRaw);
                        if ($parsed) {
                            return $parsed->startOfDay();
                        }
                    } catch (\Exception $e) {
                        // ignore and try next format
                    }
                }

                // Fallback to generic parsing
                try {
                    return \Carbon\Carbon::parse($dateRaw)->startOfDay();
                } catch (\Exception $e) {
                    throw new \Exception("Invalid date format");
                }
            };

            $insertRows = [];
            $now = now();

            DB::transaction(function () use (&$insertRows, &$skippedCount, &$skippedDetails, $rows, $profileTypeMap, $cleanString, $sanitizeString, $parseImportDate, $now) {
                // Track the last code for each year-month combination
                $lastCodesByYearMonth = [];

                foreach ($rows as $index => $row) {
                    if ($index < 3) {
                        continue;
                    }

                    $fullName = trim((string) ($row['A'] ?? ''));
                    $dobRaw = trim((string) ($row['B'] ?? ''));
                    $phone = trim((string) ($row['C'] ?? ''));
                    $address = trim((string) ($row['D'] ?? ''));
                    $programCountryRaw = trim((string) ($row['E'] ?? ''));
                    $profileTypeRaw = trim((string) ($row['F'] ?? ''));
                    $regDateRaw = trim((string) ($row['G'] ?? ''));

                    $fullName = $sanitizeString($fullName);
                    $dobRaw = $sanitizeString($dobRaw);
                    $phone = $sanitizeString($phone);
                    $address = $sanitizeString($address);
                    $programCountryRaw = $sanitizeString($programCountryRaw);
                    $profileTypeRaw = $sanitizeString($profileTypeRaw);
                    $regDateRaw = $sanitizeString($regDateRaw);

                    if (empty($fullName) && empty($dobRaw) && empty($phone) && empty($address) && empty($profileTypeRaw)) {
                        continue;
                    }

                    $rowNum = $index;
                    if (empty($fullName) || empty($dobRaw) || empty($phone) || empty($address) || empty($profileTypeRaw)) {
                        $skippedCount++;
                        $skippedDetails[] = "Dòng $rowNum: Thiếu thông tin bắt buộc.";
                        continue;
                    }

                    $cleanProfileType = $cleanString($profileTypeRaw);
                    $profileType = isset($profileTypeMap[$cleanProfileType])
                        ? $profileTypeMap[$cleanProfileType]
                        : mb_substr($profileTypeRaw, 0, 20, 'UTF-8');

                    try {
                        $dob = $parseImportDate($dobRaw);
                    } catch (\Exception $e) {
                        $skippedCount++;
                        $skippedDetails[] = "Dòng $rowNum: Ngày sinh '$dobRaw' không đúng định dạng.";
                        continue;
                    }

                    $regDate = null;
                    if ($regDateRaw) {
                        try {
                            $regDate = $parseImportDate($regDateRaw);
                        } catch (\Exception $e) {
                            $regDate = null;
                        }
                    }

                    if (!preg_match('/^(?:\+84|0)(?:[1-9])[0-9]{8,9}$/', $phone)) {
                        $skippedCount++;
                        $skippedDetails[] = "Dòng $rowNum: Số điện thoại '$phone' không hợp lệ.";
                        continue;
                    }

                    // Generate student code based on registration date if available
                    if ($regDate) {
                        $yearMonth = $regDate->format('ym');
                    } else {
                        $yearMonth = $now->format('ym');
                    }

                    // Get or initialize the last code for this year-month
                    if (!isset($lastCodesByYearMonth[$yearMonth])) {
                        $lastStudent = StudentProfile::where('student_code', 'REGEXP', '^' . $yearMonth . '[0-9]+$')
                            ->orderByRaw('CAST(student_code AS UNSIGNED) DESC')
                            ->lockForUpdate()
                            ->first();
                        $lastCodesByYearMonth[$yearMonth] = $lastStudent ? (int) $lastStudent->student_code : (int) ($yearMonth . '000');
                    }

                    $lastCodesByYearMonth[$yearMonth]++;
                    $studentCode = (string) $lastCodesByYearMonth[$yearMonth];

                    $insertRows[] = [
                        'student_code' => $studentCode,
                        'full_name' => $fullName,
                        'date_of_birth' => $dob ? $dob->format('Y-m-d') : null,
                        'student_phone' => $phone,
                        'address' => $address,
                        'program_country' => $programCountryRaw ?: null,
                        'profile_type' => $profileType,
                        'registration_date' => $regDate ? $regDate->format('Y-m-d') : null,
                        'stage' => 'input',
                        'status' => 'Đang tư vấn chọn trường, chọn kỳ',
                        'risk_level' => 'low',
                        'created_at' => $now,
                        'updated_at' => $now,
                    ];
                }

                foreach (array_chunk($insertRows, 200) as $chunk) {
                    DB::table('student_profiles')->insert($chunk);
                }
            });

            $successCount = count($insertRows);
            $message = "Đã nhập thành công $successCount học viên.";
            if ($skippedCount > 0) {
                $skippedDetails = array_map($sanitizeString, $skippedDetails);
                $message .= " Bỏ qua $skippedCount dòng lỗi. Chi tiết: " . implode(" | ", $skippedDetails);
            }
            $message = $sanitizeString($message);

            return redirect()->route('admin.education-students.index')->with('success', $message);

        } catch (\Exception $e) {
            return redirect()->route('admin.education-students.index')->withErrors(['excel_file' => 'Có lỗi xảy ra khi đọc file Excel: ' . $e->getMessage()]);
        }
    }

    public function importJson(Request $request)
    {
        $this->authorize('view_student_processing');

        $request->validate([
            'records' => 'required|array|min:1',
            'records.*' => 'array',
        ], [
            'records.required' => 'Dữ liệu import không hợp lệ.',
            'records.array' => 'Dữ liệu import không hợp lệ.',
        ]);

        $records = $request->input('records', []);
        $successCount = 0;
        $skippedCount = 0;
        $skippedDetails = [];

        $profileTypeMap = [
            'du hoc' => 'processing',
            'processing' => 'processing',
            'xuat khau' => 'export',
            'export' => 'export',
            'ky su' => 'engineer',
            'engineer' => 'engineer',
            'ngoai ngu' => 'language',
            'language' => 'language',
            'tokutei moi' => 'tokutei_new',
            'tokutei_new' => 'tokutei_new',
            'tokutei quay lai' => 'tokutei_return',
            'tokutei_return' => 'tokutei_return',
            '18b' => '18b',
        ];

        $cleanString = function ($str) {
            $str = preg_replace('/[áàảãạăắằẳẵặâấầẩẫậ]/u', 'a', $str);
            $str = preg_replace('/[éèẻẽẹêếềểễệ]/u', 'e', $str);
            $str = preg_replace('/[íìỉĩị]/u', 'i', $str);
            $str = preg_replace('/[óòỏõọôốồổỗộơớờởỡợ]/u', 'o', $str);
            $str = preg_replace('/[úùủũụưứừửữự]/u', 'u', $str);
            $str = preg_replace('/[ýỳỷỹỵ]/u', 'y', $str);
            $str = preg_replace('/[đ]/u', 'd', $str);
            return trim(strtolower($str));
        };

        $sanitizeString = function ($value) {
            if (!is_string($value)) {
                return $value;
            }

            $cleaned = @iconv('UTF-8', 'UTF-8//IGNORE', $value);
            if ($cleaned === false) {
                $cleaned = @iconv('CP1252', 'UTF-8//IGNORE', $value);
            }

            return $cleaned !== false ? $cleaned : $value;
        };

        $parseImportDate = function ($dateRaw) {
            if (empty($dateRaw)) {
                return null;
            }

            $timeZone = config('app.timezone') ?: 'UTC';
            if (is_numeric($dateRaw)) {
                try {
                    return \Carbon\Carbon::instance(
                        \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject(
                            $dateRaw,
                            new \DateTimeZone($timeZone)
                        )
                    )->startOfDay();
                } catch (\Exception $e) {
                    // ignore and try string parsing
                }
            }

            $formats = [
                'Y-m-d',
                'Y/m/d',
                'd/m/Y',
                'd-m-Y',
                'd/m/y',
                'd-m-y',
            ];

            foreach ($formats as $format) {
                try {
                    $parsed = \Carbon\Carbon::createFromFormat($format, $dateRaw, $timeZone);
                    if ($parsed && $parsed->format($format) === $dateRaw) {
                        return $parsed->startOfDay();
                    }
                } catch (\Exception $e) {
                    // ignore and try next format
                }
            }

            try {
                return \Carbon\Carbon::parse($dateRaw, $timeZone)->startOfDay();
            } catch (\Exception $e) {
                throw new \Exception('Invalid date format');
            }
        };

        try {
            $insertRows = [];
            $now = now();

            DB::transaction(function () use (&$insertRows, &$skippedCount, &$skippedDetails, $records, $profileTypeMap, $cleanString, $sanitizeString, $parseImportDate, $now) {
                // Track the last code for each year-month combination
                $lastCodesByYearMonth = [];

                foreach ($records as $index => $row) {
                    $rowNum = $index + 1;
                    $fullName = trim((string) ($row['full_name'] ?? ''));
                    $dobRaw = trim((string) ($row['date_of_birth'] ?? ''));
                    $phone = trim((string) ($row['student_phone'] ?? ''));
                    $address = trim((string) ($row['address'] ?? ''));
                    $programCountryRaw = trim((string) ($row['program_country'] ?? ''));
                    $profileTypeRaw = trim((string) ($row['profile_type'] ?? ''));
                    $regDateRaw = trim((string) ($row['registration_date'] ?? ''));

                    $fullName = $sanitizeString($fullName);
                    $dobRaw = $sanitizeString($dobRaw);
                    $phone = $sanitizeString($phone);
                    $address = $sanitizeString($address);
                    $programCountryRaw = $sanitizeString($programCountryRaw);
                    $profileTypeRaw = $sanitizeString($profileTypeRaw);
                    $regDateRaw = $sanitizeString($regDateRaw);

                    if (empty($fullName) && empty($dobRaw) && empty($phone) && empty($address) && empty($profileTypeRaw)) {
                        continue;
                    }

                    if (empty($fullName) || empty($dobRaw) || empty($phone) || empty($address) || empty($profileTypeRaw)) {
                        $skippedCount++;
                        $skippedDetails[] = "Dòng $rowNum: Thiếu thông tin bắt buộc.";
                        continue;
                    }

                    $cleanProfileType = $cleanString($profileTypeRaw);
                    if (isset($profileTypeMap[$cleanProfileType])) {
                        $profileType = $profileTypeMap[$cleanProfileType];
                    } else {
                        $profileType = mb_substr($profileTypeRaw, 0, 20, 'UTF-8');
                    }

                    try {
                        $dob = $parseImportDate($dobRaw);
                    } catch (\Exception $e) {
                        $skippedCount++;
                        $skippedDetails[] = "Dòng $rowNum: Ngày sinh '$dobRaw' không đúng định dạng.";
                        continue;
                    }

                    $regDate = null;
                    if ($regDateRaw) {
                        try {
                            $regDate = $parseImportDate($regDateRaw);
                        } catch (\Exception $e) {
                            $regDate = null;
                        }
                    }

                    if (!preg_match('/^(?:\+84|0)(?:[1-9])[0-9]{8,9}$/', $phone)) {
                        $skippedCount++;
                        $skippedDetails[] = "Dòng $rowNum: Số điện thoại '$phone' không hợp lệ.";
                        continue;
                    }

                    // Generate student code based on registration date if available
                    if ($regDate) {
                        $yearMonth = $regDate->format('ym');
                    } else {
                        $yearMonth = $now->format('ym');
                    }

                    // Get or initialize the last code for this year-month
                    if (!isset($lastCodesByYearMonth[$yearMonth])) {
                        $lastStudent = StudentProfile::where('student_code', 'REGEXP', '^' . $yearMonth . '[0-9]+$')
                            ->orderByRaw('CAST(student_code AS UNSIGNED) DESC')
                            ->lockForUpdate()
                            ->first();
                        $lastCodesByYearMonth[$yearMonth] = $lastStudent ? (int) $lastStudent->student_code : (int) ($yearMonth . '000');
                    }

                    $lastCodesByYearMonth[$yearMonth]++;
                    $studentCode = (string) $lastCodesByYearMonth[$yearMonth];

                    $insertRows[] = [
                        'student_code' => $studentCode,
                        'full_name' => $fullName,
                        'date_of_birth' => $dob ? $dob->format('Y-m-d') : null,
                        'student_phone' => $phone,
                        'address' => $address,
                        'program_country' => $programCountryRaw ?: null,
                        'profile_type' => $profileType,
                        'registration_date' => $regDate ? $regDate->format('Y-m-d') : null,
                        'stage' => 'input',
                        'status' => 'Đang tư vấn chọn trường, chọn kỳ',
                        'risk_level' => 'low',
                        'created_at' => $now,
                        'updated_at' => $now,
                    ];
                }

                foreach (array_chunk($insertRows, 200) as $chunk) {
                    DB::table('student_profiles')->insert($chunk);
                }
            });

            $successCount = count($insertRows);
            $message = "Đã nhập thành công $successCount học viên.";
            if ($skippedCount > 0) {
                $skippedDetails = array_map($sanitizeString, $skippedDetails);
            }
            $message = $sanitizeString($message);

            return response()->json([
                'success' => true,
                'message' => $message,
                'success_count' => $successCount,
                'skipped_count' => $skippedCount,
                'skipped_details' => $skippedDetails
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Có lỗi xảy ra khi nhập dữ liệu: ' . $e->getMessage(),
            ], 500);
        }
    }

    private function getNextStudentCodeSequence(): int
    {
        $yearMonth = now()->format('ym');

        // find the highest numeric student_code that starts with current yearMonth
        $lastStudent = StudentProfile::where('student_code', 'REGEXP', '^' . $yearMonth . '[0-9]+$')
            ->orderByRaw('CAST(student_code AS UNSIGNED) DESC')
            ->first();

        return $lastStudent ? (int) $lastStudent->student_code : (int) ($yearMonth . '000');
    }

    private function generateStudentCodeFromImport(string $profileType): string
    {
        $yearMonth = now()->format('ym');

        // find the highest numeric student_code that starts with current yearMonth
        $lastStudent = StudentProfile::where('student_code', 'REGEXP', '^' . $yearMonth . '[0-9]+$')
            ->orderByRaw('CAST(student_code AS UNSIGNED) DESC')
            ->first();

        if ($lastStudent) {
            $lastNumber = (int) $lastStudent->student_code;
            $newCode = (string) ($lastNumber + 1);
        } else {
            $newCode = $yearMonth . '001';
        }

        return $newCode;
    }

    /**
     * AJAX: Cập nhật lớp học cho học viên (Requires update_classroom permission)
     */
    public function updateClassrooms(Request $request, StudentProfile $student)
    {
        $this->authorize('update_classroom');

        $classroomIds = $request->input('classroom_ids', []);
        
        $existingClassroomIds = $student->classrooms()->pluck('classrooms.id')->toArray();
        $newClassroomIds = array_diff($classroomIds, $existingClassroomIds);

        $syncData = [];
        foreach ($classroomIds as $classId) {
            $syncData[$classId] = [
                'enrolled_at' => now()->toDateString(),
                'status' => 'active'
            ];
        }

        $student->classrooms()->sync($syncData);

        if (!empty($newClassroomIds)) {
            $newClassrooms = \App\Models\Classroom::whereIn('id', $newClassroomIds)->get();
            foreach ($newClassrooms as $classroom) {
                \App\Models\News::notifyTeacherNewStudent($classroom, $student);
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Cập nhật lớp học thành công!'
        ]);
    }

    /**
     * AJAX: Lấy danh sách lớp học của học viên
     */
    public function getClassrooms(StudentProfile $student)
    {
        $this->authorize('update_classroom');

        $classroomIds = $student->classrooms()->pluck('classrooms.id')->toArray();

        return response()->json([
            'success' => true,
            'classrooms' => $classroomIds
        ]);
    }

    /**
     * Try to create a StudentProfile while handling duplicate student_code collisions.
     * Returns the created model or null if failed after retries.
     */
    private function createStudentProfileSafely(array $data, int $maxAttempts = 6)
    {
        for ($attempt = 0; $attempt < $maxAttempts; $attempt++) {
            try {
                return StudentProfile::create($data);
            } catch (\Illuminate\Database\QueryException $e) {
                // Duplicate entry (unique key) -> try to bump the numeric code and retry
                $sqlState = $e->getCode();
                $message = $e->getMessage();
                if ($sqlState === '23000' || stripos($message, 'Duplicate entry') !== false) {
                    if (isset($data['student_code'])) {
                        $num = (int) $data['student_code'];
                        $num++;
                        $data['student_code'] = (string) $num;
                        // small backoff
                        usleep(100000);
                        continue;
                    }
                    // if no student_code in payload, nothing to do
                    return null;
                }
                throw $e;
            }
        }

        return null;
    }
}
