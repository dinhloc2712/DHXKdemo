<?php

namespace App\Http\Controllers\Admin;

use App\Enums\StudentProcessingStage;
use App\Http\Controllers\Controller;
use App\Models\EducationAdmission;
use App\Models\EducationPartner;
use App\Models\StudentChecklistItem;
use App\Models\StudentProfile;
use App\Models\User;
use App\Models\Warehouse;
use App\Models\WarehouseRecord;
use App\Models\Factory;
use App\Models\JobPosting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class StudentProcessingController extends Controller
{
    private const DEFAULT_FILE_PROVIDER = 'private';

    private const STATUS_INCIDENT_PROCESSING = 'Đang xử lý phát sinh';

    private const STATUS_WITHDRAWN = 'Đã phát sinh, rút hồ sơ';

    private const STATUS_ARCHIVED = 'Đã xuất cảnh và lưu hồ sơ';

    private const STATUS_LANGUAGE = 'Học viên học tiếng';

    private const STATUS_ON_HOLD = 'Đang bảo lưu';

    private const STATUS_OPTIONS_BY_STAGE = [
        'input' => [
            'Đã nộp cọc và ký hợp đồng',
            'Đang hướng dẫn hồ sơ đầu vào',
            'Đang tư vấn chọn trường, chọn kỳ, chọn đơn',
            'Đang tiến cử trường/vào đơn',
        ],
        'school' => [
            'Đỗ phỏng vấn',
            'Đang xử lý hồ sơ trình cục/Đại sứ quán',
            'Đang hướng dẫn đề cương',
            'Đang xin Visa',
            'Hoàn tất, chờ xuất cảnh',
            self::STATUS_LANGUAGE,
        ],
        'embassy' => [
            'Đang xử lý hồ sơ trình Cục, Đại sứ quán',
            'Đã nộp trường/trình cục/Đại sứ quán',
        ],
        'coe' => [
            'Đỗ COE/CODE/VISA',
        ],
        'fail' => [
            'Trượt COE/CODE/VISA',
        ],
        'on_hold' => [ 
            self::STATUS_ON_HOLD,
        ],
        'visa' => [
            'Đỗ visa',
            'Hoàn tất, chờ xuất cảnh',
        ],
        'withdrawn' => [
            self::STATUS_INCIDENT_PROCESSING,
            self::STATUS_WITHDRAWN,
        ],
        'departed' => [
            self::STATUS_ARCHIVED,
        ],
    ];

    private const DEADLINE_TYPES = [
        'interview' => 'Lịch phỏng vấn',
        'language_check' => 'Lịch check tiếng',
        'soft_file' => 'Hạn hoàn thành hồ sơ file mềm',
        'original_file' => 'Hạn gửi hồ sơ gốc sang trường',
        'embassy_submit' => 'Hạn trình Cục/Đại sứ quán',
        'visa_apply' => 'Hạn xin visa',
        'coe_result' => 'Dự kiến có kết quả COE',
        'visa_result' => 'Dự kiến có kết quả visa',
        'departure' => 'Ngày xuất cảnh',
        'enrollment' => 'Ngày nhập học tại trường',
    ];

    private const CHECKLIST_STATUS_OPTIONS = [
        'missing' => 'Chưa có',
        'need_more' => 'Đã nhận - cần bổ sung',
        'completed' => 'Hoàn thành',
    ];

    private function statusOptionsForStage(string $stage): array
    {
        $options = self::STATUS_OPTIONS_BY_STAGE[$stage] ?? self::STATUS_OPTIONS_BY_STAGE[StudentProcessingStage::Input->value];

        foreach ([self::STATUS_INCIDENT_PROCESSING, self::STATUS_WITHDRAWN] as $incidentStatus) {
            if (! in_array($incidentStatus, $options, true)) {
                $options[] = $incidentStatus;
            }
        }

        return $options;
    }

    public function allStatusOptions(): array
    {
        $all = [];
        foreach (self::STATUS_OPTIONS_BY_STAGE as $options) {
            foreach ($options as $status) {
                if (! in_array($status, $all, true)) {
                    $all[] = $status;
                }
            }
        }

        if (! in_array(self::STATUS_LANGUAGE, $all, true)) {
            $all[] = self::STATUS_LANGUAGE;
        }

        return $all;
    }

    private function stageFromStatus(?string $status, string $fallbackStage): string
    {
        $status = trim((string) $status);
        $resolvedStage = $fallbackStage;

        if ($status !== '') {
            foreach (self::STATUS_OPTIONS_BY_STAGE as $stage => $options) {
                if (in_array($status, $options, true)) {
                    $resolvedStage = $stage;
                    break;
                }
            }

            if ($status === self::STATUS_LANGUAGE) {
                $resolvedStage = StudentProcessingStage::Input->value;
            }
        }

        return $resolvedStage;
    }

    private function buildStudentValidationRules(bool $includeCreateAssets = false): array
    {
        $rules = [
            'student_code' => [
                'nullable',
                'string',
                'max:50',
                Rule::unique('student_profiles', 'student_code')->ignore(request()->route('student')?->id),
            ],
            'full_name' => ['required', 'string', 'max:255'],
            'foreign_name' => ['nullable', 'string', 'max:255'],
            'avatar' => ['nullable', 'file', 'image', 'max:5120'],
            'delete_avatar' => ['nullable', 'in:0,1'],
            'date_of_birth' => ['required', 'date'],
            'registration_date' => ['nullable', 'date'],
            'student_phone' => ['required', 'string', 'regex:/^(?:\+84|0)(?:[1-9])[0-9]{8,9}$/'],
            'address' => ['required', 'string', 'max:255'],
            'profile_type' => ['required', 'string', 'max:20'],

            'program_country' => ['nullable', 'string', 'max:50'],
            'education_partner_id' => [
                'nullable',
                request('profile_type') === 'processing' || (request()->route('student') && request()->route('student')->profile_type === 'processing') 
                    ? Rule::exists('education_partners', 'id')
                    : Rule::exists('factories', 'id')
            ],
            'education_admission_id' => [
                'nullable',
                request('profile_type') === 'processing' || (request()->route('student') && request()->route('student')->profile_type === 'processing') 
                    ? Rule::exists('education_admissions', 'id')->where('quota_status', 'open')
                    : Rule::exists('job_postings', 'id')
            ],
            'consultant_id' => ['nullable', 'exists:users,id'],
            'processor_id' => ['nullable', 'exists:users,id'],
            'status' => ['nullable', Rule::in($this->allStatusOptions())],
            'study_status' => ['nullable', 'string', 'max:50'],
            'study_status_date' => ['nullable', 'date'],
            'risk_level' => ['nullable', Rule::in(['low', 'medium', 'high'])],
            'result_summary' => ['nullable', 'string', 'max:255'],
            'issue_note' => ['nullable', 'string', 'max:255'],
            'source' => ['nullable', 'string', 'max:255'],
            'consultant_point' => ['nullable', 'numeric', 'min:0'],
            'marital_status' => ['nullable', Rule::in(['độc thân', 'đã kết hôn', 'ly hôn', 'góa'])],
            'cccd' => ['nullable', 'array'],
            'cccd.number' => ['nullable', 'string', 'max:20'],
            'cccd.issued_date' => ['nullable', 'date'],
            'ethnicity' => ['nullable', 'string', 'max:255'],
            'religion' => ['nullable', 'string', 'max:255'],
            'guarantor' => ['nullable', 'array'],
            'guarantor.name' => ['nullable', 'string', 'max:255'],
            'guarantor.job' => ['nullable', 'string', 'max:255'],
            'guarantor.cccd_number' => ['nullable', 'string', 'max:20'],
            'guarantor.cccd_issued_date' => ['nullable', 'date'],
            'guarantor.cccd_issued_place' => ['nullable', 'string', 'max:255'],
            'family' => ['nullable', 'array'],
            'family.*.name' => ['required', 'string', 'max:255'],
            'family.*.dob' => ['nullable', 'date'],
            'family.*.relation' => ['nullable', 'string', 'max:100'],
            'family.*.address' => ['nullable', 'string', 'max:255'],
            'family.*.job' => ['nullable', 'string', 'max:255'],
            'family.*.phone' => ['nullable', 'string', 'max:50'],
            'education' => ['nullable', 'array'],
            'education.*.school_name' => ['required', 'string', 'max:255'],
            'education.*.time' => ['nullable', 'string', 'max:100'],
            'education.*.address' => ['nullable', 'string', 'max:255'],
            'work_history' => ['nullable', 'array'],
            'work_history.domestic' => ['nullable', 'array'],
            'work_history.domestic.*.time' => ['nullable', 'string', 'max:100'],
            'work_history.domestic.*.company_name' => ['required', 'string', 'max:255'],
            'work_history.domestic.*.industry' => ['nullable', 'string', 'max:255'],
            'work_history.domestic.*.job_description' => ['nullable', 'string'],
            'work_history.international' => ['nullable', 'array'],
            'work_history.international.*.time' => ['nullable', 'string', 'max:100'],
            'work_history.international.*.country' => ['nullable', 'string', 'max:255'],
            'work_history.international.*.company_name' => ['required', 'string', 'max:255'],
            'work_history.international.*.industry' => ['nullable', 'string', 'max:255'],
            'work_history.international.*.job_description' => ['nullable', 'string'],
            'work_history.international.*.xnc_type' => ['nullable', 'string', 'max:255'],
        ];

        if ($includeCreateAssets) {
            $rules['checklist_titles'] = ['nullable', 'array'];
            $rules['checklist_titles.*'] = ['nullable', 'string', 'max:255'];
            $rules['checklist_statuses'] = ['nullable', 'array'];
            $rules['checklist_statuses.*'] = ['nullable', Rule::in(array_keys(self::CHECKLIST_STATUS_OPTIONS))];
            $rules['checklist_notes'] = ['nullable', 'array'];
            $rules['checklist_notes.*'] = ['nullable', 'string'];
            $rules['checklist_attachments'] = ['nullable', 'array'];
            $rules['checklist_attachments.*'] = ['nullable', 'array'];
            $rules['checklist_attachments.*.*'] = ['file', 'max:20480'];
            $rules['initial_final_files'] = ['nullable', 'array'];
            $rules['initial_final_files.*'] = ['file', 'max:51200'];
        }

        return $rules;
    }

    private function studentValidationMessages(): array
    {
        return [
            'full_name.required' => 'Vui lòng nhập họ tên học viên.',
            'date_of_birth.required' => 'Vui lòng nhập ngày sinh.',
            'student_phone.required' => 'Vui lòng nhập số điện thoại học viên.',
            'student_phone.regex' => 'Số điện thoại học viên không hợp lệ (ví dụ: 09xxxxxxxx hoặc +84xxxxxxxxx).',
            'address.required' => 'Vui lòng nhập địa chỉ học viên.',
            'education_partner_id.exists' => 'Đối tác/trường không hợp lệ.',
            'education_admission_id.exists' => 'Đợt tuyển sinh không hợp lệ hoặc không còn mở.',
            'status.in' => 'Trạng thái hồ sơ không hợp lệ.',
        ];
    }

    private function sanitizeStudentPayload(array $validated, string $stage): array
    {
        if (! empty($validated['student_phone'])) {
            $validated['student_phone'] = trim((string) $validated['student_phone']);
        }

        if (empty($validated['status'] ?? null)) {
            $validated['status'] = $this->statusOptionsForStage($stage)[0] ?? null;
        }

        $validated['stage'] = $this->stageFromStatus(
            (string) ($validated['status'] ?? ''),
            $stage
        );

        if (empty($validated['risk_level'] ?? null)) {
            $validated['risk_level'] = 'low';
        }

        return $validated;
    }

    private function buildStudentCodePrefix(string $country): string
    {
        return match (Str::lower($country)) {
            'nhật bản' => 'JP',
            'hàn quốc' => 'KR',
            'đài loan' => 'TW',
            default => 'HS',
        };
    }

    private function generateStudentCode(string $profileType, string $programCountry = ''): string
    {
        $yearMonth = now()->format('ym'); // e.g., "2605"

        // Tìm mã lớn nhất trong tháng hiện tại có định dạng 7 chữ số (YYMMXXX)
        $lastStudent = StudentProfile::where('student_code', 'REGEXP', '^' . $yearMonth . '[0-9]{3}$')
            ->orderBy('student_code', 'desc')
            ->first();

        if ($lastStudent) {
            $lastNumber = (int) $lastStudent->student_code;
            $newCode = (string) ($lastNumber + 1);
        } else {
            // Nếu chưa có thì bắt đầu từ YYMM001
            $newCode = $yearMonth . '001';
        }

        return $newCode;
    }

    private function ensureNotWithdrawn(StudentProfile $student): void
    {
        if ((string) $student->status === self::STATUS_WITHDRAWN) {
            abort(403, 'Hồ sơ đã rút. Vui lòng mở lại xử lý phát sinh để tiếp tục cập nhật.');
        }
    }

    private function normalizeFileProvider(?string $provider): string
    {
        $provider = trim((string) $provider);

        return $provider !== '' ? $provider : self::DEFAULT_FILE_PROVIDER;
    }

    private function getStoredFilePath(array $file): string
    {
        return trim((string) ($file['file_path'] ?? $file['path'] ?? ''));
    }

    private function getStudentDiskFolderPath(StudentProfile $student, string $subfolder = ''): string
    {
        $baseFolder = "HoSoHocVien/{$student->student_code}";
        if ($subfolder !== '') {
            $baseFolder .= '/'.trim($subfolder, '/');
        }

        return $baseFolder;
    }

    private function storeFileForStudent(mixed $file, StudentProfile $student, string $subfolder): string
    {
        $diskPath = $this->getStudentDiskFolderPath($student, $subfolder);
        $originalName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
        $extension = $file->getClientOriginalExtension();
        $cleanName = Str::slug($originalName).'.'.$extension;
        $filename = time().'_'.Str::random(4).'_'.$cleanName;

        return $file->storeAs($diskPath, $filename, self::DEFAULT_FILE_PROVIDER);
    }

    private function getStoredFileProvider(array $file): string
    {
        return $this->normalizeFileProvider((string) ($file['provider'] ?? $file['disk'] ?? self::DEFAULT_FILE_PROVIDER));
    }

    private function buildStoredFilePayload(mixed $file, string $storedPath, string $provider = self::DEFAULT_FILE_PROVIDER): array
    {
        $originalName = (string) $file->getClientOriginalName();
        $provider = $this->normalizeFileProvider($provider);

        if ($provider === 'private') {
            \App\Models\Document::updateOrCreate(
                ['file_path' => $storedPath],
                [
                    'uploaded_by' => auth()->id(),
                    'document_type' => 'other',
                    'title' => pathinfo($originalName, PATHINFO_FILENAME),
                    'file_name' => $originalName,
                    'file_size' => $file->getSize(),
                    'mime_type' => $file->getMimeType(),
                    'notes' => 'Tự động lưu từ chức năng Xử lý hồ sơ',
                ]
            );
        }

        return [
            'name' => $originalName,
            'provider' => $provider,
            'file_path' => $storedPath,
            'uploaded_at' => now()->toDateTimeString(),
        ];
    }

    private function normalizeStoredFiles(array $files): array
    {
        $normalized = [];

        foreach ($files as $file) {
            if (! is_array($file)) {
                continue;
            }

            $path = $this->getStoredFilePath($file);
            if ($path === '') {
                continue;
            }

            $normalized[] = [
                'name' => (string) ($file['name'] ?? 'File'),
                'provider' => $this->getStoredFileProvider($file),
                'file_path' => $path,
                'uploaded_at' => (string) ($file['uploaded_at'] ?? now()->toDateTimeString()),
            ];
        }

        return $normalized;
    }

    private function resolveStoredFileUrl(array $file): string
    {
        $resolvedUrl = '#';

        if (! empty($file['url']) && is_string($file['url'])) {
            $resolvedUrl = (string) $file['url'];
        } else {
            $path = $this->getStoredFilePath($file);
            if ($path !== '') {
                $provider = $this->getStoredFileProvider($file);
                if ($provider === 'private') {
                    $resolvedUrl = route('admin.media.serve', ['filename' => ltrim($path, '/')]);
                } elseif (in_array($provider, ['public', 'local'], true)) {
                    $resolvedUrl = url('storage/'.ltrim($path, '/'));
                } else {
                    $diskBaseUrl = (string) config("filesystems.disks.{$provider}.url", '');
                    if ($diskBaseUrl !== '') {
                        $resolvedUrl = rtrim($diskBaseUrl, '/').'/'.ltrim($path, '/');
                    }
                }
            }
        }

        return $resolvedUrl;
    }

    private function deleteStoredFile(array $file): void
    {
        $path = $this->getStoredFilePath($file);
        if ($path === '') {
            return;
        }

        $provider = $this->getStoredFileProvider($file);
        if ($provider === 'private') {
            \App\Models\Document::where('file_path', $path)->delete();
        }
        Storage::disk($provider)->delete($path);
    }

    private function toExistingFilePreviewPayload(array $file): ?array
    {
        $path = $this->getStoredFilePath($file);
        if ($path === '') {
            return null;
        }

        return [
            'name' => (string) ($file['name'] ?? 'File'),
            'path' => $path,
            'url' => $this->resolveStoredFileUrl($file),
        ];
    }

    private function buildExistingFilePreviewCollection(array $files): array
    {
        return collect($files)
            ->map(fn ($file) => is_array($file) ? $this->toExistingFilePreviewPayload($file) : null)
            ->filter()
            ->values()
            ->all();
    }

    private function getActivePartners()
    {
        return EducationPartner::query()
            ->select('id', 'name_vi', 'country', 'city')
            ->orderBy('name_vi')
            ->get();
    }

    private function getOpenAdmissions()
    {
        return EducationAdmission::query()
            ->select('id', 'market', 'program_type', 'intake_month', 'intake_year')
            ->where('quota_status', 'open')
            ->orderBy('intake_year', 'desc')
            ->orderBy('intake_month', 'desc')
            ->get();
    }

    private function validateStudentPayload(Request $request, bool $includeCreateAssets = false): array
    {
        if ($request->has('guarantor')) {
            $guarantor = $request->input('guarantor');
            if (is_array($guarantor)) {
                $hasData = false;
                foreach ($guarantor as $val) {
                    if (!empty(trim((string)$val))) {
                        $hasData = true;
                        break;
                    }
                }
                if (!$hasData) {
                    $request->merge(['guarantor' => null]);
                }
            }
        }

        if ($request->has('family')) {
            $family = $request->input('family');
            if (is_array($family)) {
                $filteredFamily = array_filter($family, function ($row) {
                    // A family row is active only if name, relation, or job is intentionally filled.
                    // If only autofill fields (phone, address, dob) are filled, we filter it out.
                    return !empty(trim($row['name'] ?? '')) ||
                           !empty(trim($row['relation'] ?? '')) ||
                           !empty(trim($row['job'] ?? ''));
                });
                $request->merge(['family' => array_values($filteredFamily)]);
            }
        }

        if ($request->has('education')) {
            $education = $request->input('education');
            if (is_array($education)) {
                $filteredEducation = array_filter($education, function ($row) {
                    // An education row is active only if school_name or time is filled (address is often autofilled).
                    return !empty(trim($row['school_name'] ?? '')) ||
                           !empty(trim($row['time'] ?? ''));
                });
                $request->merge(['education' => array_values($filteredEducation)]);
            }
        }

        if ($request->has('work_history')) {
            $workHistory = $request->input('work_history');
            if (is_array($workHistory)) {
                $domestic = $workHistory['domestic'] ?? [];
                if (is_array($domestic)) {
                    $filteredDomestic = array_filter($domestic, function ($row) {
                        return !empty(trim($row['time'] ?? '')) ||
                               !empty(trim($row['company_name'] ?? '')) ||
                               !empty(trim($row['industry'] ?? '')) ||
                               !empty(trim($row['job_description'] ?? ''));
                    });
                    $workHistory['domestic'] = array_values($filteredDomestic);
                }
                
                $international = $workHistory['international'] ?? [];
                if (is_array($international)) {
                    $filteredInternational = array_filter($international, function ($row) {
                        // Country is often autofilled, so we check other fields.
                        return !empty(trim($row['time'] ?? '')) ||
                               !empty(trim($row['company_name'] ?? '')) ||
                               !empty(trim($row['industry'] ?? '')) ||
                               !empty(trim($row['job_description'] ?? '')) ||
                               !empty(trim($row['xnc_type'] ?? ''));
                    });
                    $workHistory['international'] = array_values($filteredInternational);
                }
                $request->merge(['work_history' => $workHistory]);
            }
        }

        $validator = Validator::make(
            $request->all(),
            $this->buildStudentValidationRules($includeCreateAssets),
            $this->studentValidationMessages()
        );

        if ($validator->fails()) {
            if ($request->expectsJson()) {
                $errorMessages = [];
                foreach ($validator->errors()->all() as $error) {
                    $errorMessages[] = $error;
                }

                response()->json([
                    'message' => implode("\n", $errorMessages),
                    'errors' => $validator->errors(),
                ], 422)->throwResponse();
            }

            throw new ValidationException($validator);
        }

        return $validator->validated();
    }

    private function createInitialChecklistItems(StudentProfile $student, array $payload): void
    {
        foreach ($payload['titles'] as $index => $title) {
            $title = trim((string) $title);
            if ($title === '') {
                continue;
            }

            $status = (string) ($payload['statuses'][$index] ?? 'missing');
            if (! array_key_exists($status, self::CHECKLIST_STATUS_OPTIONS)) {
                $status = 'missing';
            }

            $item = $student->checklistItems()->create([
                'title' => $title,
                'status' => $status,
                'note' => (string) ($payload['notes'][$index] ?? ''),
                'sort_order' => (int) $index + 1,
            ]);

            $attachments = [];
            foreach ((array) ($payload['attachments'][$index] ?? []) as $file) {
                $storedPath = $this->storeFileForStudent($file, $student, 'Checklist');
                $attachments[] = $this->buildStoredFilePayload($file, $storedPath);
            }

            if (! empty($attachments)) {
                $item->update(['attachments' => $attachments]);
            }
        }
    }

    private function createInitialFinalDossierFiles(StudentProfile $student, array $files): void
    {
        $finalFiles = [];
        foreach ($files as $file) {
            $storedPath = $this->storeFileForStudent($file, $student, 'HoSoHoanThien');
            $finalFiles[] = $this->buildStoredFilePayload($file, $storedPath);
        }

        if (! empty($finalFiles)) {
            $student->update(['full_dossier_files' => $finalFiles]);
        }
    }

    public function index(Request $request)
    {
        $this->authorize('view_student_processing');

        $withdrawnStatus = self::STATUS_WITHDRAWN;
        $archivedStatus = self::STATUS_ARCHIVED;

        $query = StudentProfile::select([
            'id',
            'student_code',
            'full_name',
            'profile_type',
            'status',
            'stage',
            'program_country',
            'risk_level',
            'issue_note',
            'processor_id',
            'education_partner_id',
            'updated_at',
        ])->with([
            'partner:id,name_vi,country,city',
            'processor:id,name',
            'upcomingDeadline:id,student_profile_id,title,due_date,completed_at',
        ])
            ->where(function ($q) use ($archivedStatus) {
                $q->where('status', '!=', $archivedStatus)
                    ->orWhere('stage', StudentProcessingStage::Departed->value);
            })
            ->latest();

        if ($request->filled('profile_type')) {
            $query->where('profile_type', $request->string('profile_type'));
        }

        if ($request->filled('search')) {
            $search = trim((string) $request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                    ->orWhere('student_code', 'like', "%{$search}%")
                    ->orWhere('student_phone', 'like', "%{$search}%")
                    ->orWhereHas('partner', fn ($p) => $p->where('name_vi', 'like', "%{$search}%"));
            });
        }

        if ($request->filled('program_country')) {
            $query->where('program_country', $request->string('program_country'));
        }

        if ($request->filled('stage')) {
            $stage = $request->string('stage')->toString();
            if ($stage === 'withdrawn') {
                $query->where('status', $withdrawnStatus);
            } else {
                $query->where('stage', $stage);
            }
        }

        if ($request->filled('processor_id')) {
            $query->where('processor_id', $request->integer('processor_id'));
        }

        if ($request->filled('risk_level')) {
            $query->where('risk_level', $request->string('risk_level'));
        }

        $students = $query->get();
        $stageOptions = StudentProcessingStage::options();
        $boardStageOptions = $stageOptions;

        $cardsByStage = [];
        foreach ($stageOptions as $stage) {
            $cardsByStage[$stage['value']] = $students
                ->filter(fn (StudentProfile $student) => $student->stage?->value === $stage['value'])
                ->values();
        }

        $processors = User::query()
            ->select('id', 'name')
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        $partners = $this->getActivePartners();
        $admissions = $this->getOpenAdmissions();

        return view('admin.processing.index', [
            'stageOptions' => $stageOptions,
            'boardStageOptions' => $boardStageOptions,
            'cardsByStage' => $cardsByStage,
            'processors' => $processors,
            'partners' => $partners,
            'admissions' => $admissions,
            'statusOptions' => $this->statusOptionsForStage(StudentProcessingStage::Input->value),
            'deadlineTypes' => self::DEADLINE_TYPES,
            'checklistStatusOptions' => self::CHECKLIST_STATUS_OPTIONS,
            'markets' => StudentProfile::getUniqueMarkets(),
            'profileTypes' => StudentProfile::getProfileTypesMetadata(),
        ]);
    }

    public function create()
    {
        $this->authorize('create_student_processing');

        $partners = $this->getActivePartners();
        $admissions = $this->getOpenAdmissions();

        $processors = User::query()
            ->select('id', 'name')
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        $exportFactories = Factory::where('type', 'xuất khẩu')->orderBy('name')->get();
        $jobPostings = JobPosting::where('is_domestic', 0)->orderBy('name')->get();
        $sources = StudentProfile::whereNotNull('source')
            ->where('source', '!=', '')
            ->distinct()
            ->orderBy('source')
            ->pluck('source')
            ->toArray();

        return view('admin.processing.create', [
            'partners' => $partners,
            'exportFactories' => $exportFactories,
            'admissions' => $admissions,
            'jobPostings' => $jobPostings,
            'processors' => $processors,
            'stageOptions' => StudentProcessingStage::options(),
            'statusOptions' => $this->allStatusOptions(),
            'checklistStatusOptions' => self::CHECKLIST_STATUS_OPTIONS,
            'markets' => StudentProfile::getUniqueMarkets(),
            'sources' => $sources,
        ]);
    }

    public function store(Request $request)
    {
        $this->authorize('create_student_processing');

        $validated = $this->validateStudentPayload($request, true);

        $stage = StudentProcessingStage::Input->value;
        $validated = $this->sanitizeStudentPayload($validated, $stage);

        if (empty($validated['source'] ?? null)) {
            if (!empty($validated['consultant_id'] ?? null)) {
                $consultant = User::find($validated['consultant_id']);
                if ($consultant) {
                    $validated['source'] = $consultant->name;
                }
            }
        }
        $profileType = (string) ($validated['profile_type'] ?? StudentProfile::PROFILE_TYPE_PROCESSING);

        if ($request->filled('student_code')) {
            $validated['student_code'] = $request->input('student_code');
        } else {
            $validated['student_code'] = $this->generateStudentCode($profileType, (string) ($validated['program_country'] ?? 'Khác'));
        }
        $validated['profile_type'] = $profileType;
        if ($profileType === StudentProfile::PROFILE_TYPE_LANGUAGE) {
            $validated['status'] = self::STATUS_LANGUAGE;
        }
        $validated['stage'] = $stage;

        if ($request->hasFile('avatar')) {
            $validated['avatar'] = $request->file('avatar')->store('avatars', 'public');
        }

        $createPayload = [
            'titles' => (array) ($validated['checklist_titles'] ?? []),
            'statuses' => (array) ($validated['checklist_statuses'] ?? []),
            'notes' => (array) ($validated['checklist_notes'] ?? []),
            'attachments' => (array) $request->file('checklist_attachments', []),
            'finalFiles' => (array) $request->file('initial_final_files', []),
        ];

        unset(
            $validated['checklist_titles'],
            $validated['checklist_statuses'],
            $validated['checklist_notes'],
            $validated['checklist_attachments'],
            $validated['initial_final_files']
        );

        DB::transaction(function () use ($validated, $createPayload, $request) {
            $student = StudentProfile::create($validated);

            $this->createInitialChecklistItems($student, $createPayload);
            $this->createInitialFinalDossierFiles($student, $createPayload['finalFiles']);

            if ($request->filled('converted_from_worker_id')) {
                \App\Models\Worker::where('id', $request->input('converted_from_worker_id'))
                    ->update(['converted_to_student_id' => $student->id]);
            }

            // Create notification for direct managers and top managers of configured departments
            $notificationDeptIds = json_decode(\App\Models\SiteSetting::get('student_processing_notification_departments', '[]'), true);
            if (!empty($notificationDeptIds)) {
                $recipientIds = [];
                $departments = \App\Models\Department::whereIn('id', $notificationDeptIds)->get();
                foreach ($departments as $dept) {
                    if ($dept->manager_id) {
                        $manager = \App\Models\User::find($dept->manager_id);
                        if ($manager) {
                            // Notify direct department manager (trưởng phòng)
                            if ($manager->is_active) {
                                $recipientIds[] = (string) $manager->id;
                            }

                            // Notify top supervisor of the manager
                            $topManager = $manager;
                            $visited = [$topManager->id];
                            while ($topManager && $topManager->user_id && $topManager->user_id != $topManager->id && !in_array($topManager->user_id, $visited)) {
                                $nextManager = \App\Models\User::find($topManager->user_id);
                                if (!$nextManager) {
                                    break;
                                }
                                $topManager = $nextManager;
                                $visited[] = $topManager->id;
                            }
                            if ($topManager && $topManager->is_active) {
                                $recipientIds[] = (string) $topManager->id;
                            }
                        }
                    }
                }
                $recipientIds = array_values(array_unique($recipientIds));
                if (!empty($recipientIds)) {
                    \App\Models\News::create([
                        'title' => 'Thông báo: Hồ sơ học viên mới được tạo',
                        'content' => 'Học viên <strong>' . e($student->full_name) . '</strong> (' . e($student->student_code) . ') đã được tạo mới thành công trên hệ thống bởi <strong>' . e(auth()->user()->name ?? 'Hệ thống') . '</strong>.<br><br><a href="' . route('admin.processing.show', $student->id) . '" class="btn btn-sm btn-primary rounded-pill text-white px-3"><i class="fas fa-eye me-1"></i>Xem chi tiết hồ sơ</a>',
                        'recipient_type' => 'user',
                        'recipient_ids' => $recipientIds,
                        'created_by' => auth()->id() ?? 1,
                    ]);
                }
            }
        });

        $redirectRoute = $profileType === StudentProfile::PROFILE_TYPE_LANGUAGE
            ? 'admin.education-students.index'
            : 'admin.processing.index';

        $redirectParams = [];
        if ($redirectRoute === 'admin.processing.index') {
            $redirectParams['profile_type'] = $profileType;
        }

        return redirect()->route($redirectRoute, $redirectParams)->with('success', 'Đã tạo hồ sơ học viên mới.');
    }

    public function idCardConfig(Request $request)
    {
        $this->authorize('view_student_processing');
        $market = $request->query('market', '');

        $configQuery = \App\Models\IdCardConfig::query();
        if ($market) {
            $configQuery->where('market', $market);
        } else {
            $configQuery->whereNull('market')->orWhere('market', '');
        }

        $configModel = $configQuery->first();
        $config = $configModel ? $configModel->toArray() : \App\Models\IdCardConfig::defaultConfig();
        $markets = StudentProfile::getUniqueMarkets();

        return view('admin.processing.id-card-config', compact('config', 'market', 'markets'));
    }

    public function saveIdCardConfig(Request $request)
    {
        $this->authorize('update_student_processing');
        $validated = $request->validate([
            'market' => 'nullable|string|max:50',
            'company_name' => 'nullable|string|max:255',
            'company_address' => 'nullable|string|max:255',
            'company_hotline' => 'nullable|string|max:255',
            'logo_url' => 'nullable|image|max:2048',
            'bg_color' => 'nullable|string|max:20',
            'label_birth_place' => 'nullable|string|max:100',
            'label_birth_year' => 'nullable|string|max:100',
            'label_student_code' => 'nullable|string|max:100',
        ]);

        $market = $request->input('market', '');

        $configQuery = \App\Models\IdCardConfig::query();
        if ($market) {
            $configQuery->where('market', $market);
        } else {
            $configQuery->whereNull('market')->orWhere('market', '');
        }

        $configModel = $configQuery->first() ?: new \App\Models\IdCardConfig(['market' => $market ?: null]);

        if ($request->hasFile('logo_url')) {
            $configModel->logo_url = '/storage/'.$request->file('logo_url')->store('settings', 'public');
        }

        $configModel->company_name = $validated['company_name'] ?? '';
        $configModel->company_address = $validated['company_address'] ?? '';
        $configModel->company_hotline = $validated['company_hotline'] ?? '';
        $configModel->bg_color = $validated['bg_color'] ?? '#0084c8';
        $configModel->show_foreign_name = $request->has('show_foreign_name');
        $configModel->show_birth_place = $request->has('show_birth_place');
        $configModel->show_birth_year = $request->has('show_birth_year');
        $configModel->show_student_code = $request->has('show_student_code');
        $configModel->label_birth_place = $validated['label_birth_place'] ?? '出身地:';
        $configModel->label_birth_year = $validated['label_birth_year'] ?? '年生:';
        $configModel->label_student_code = $validated['label_student_code'] ?? 'コード:';

        $configModel->save();

        return redirect()->route('admin.processing.id-card-config', ['market' => $market])->with('success', 'Đã lưu cấu hình thẻ học viên.');
    }

    public function idCard(StudentProfile $student)
    {
        $this->authorize('view_student_processing');
        $configModel = \App\Models\IdCardConfig::getForMarket($student->program_country);
        $config = $configModel->toArray();

        return view('admin.processing.id-card', compact('student', 'config'));
    }

    public function show(StudentProfile $student)
    {
        $this->authorize('view_student_processing');

        $warehouses = \App\Models\Warehouse::all();

        $student->load([
            'partner:id,name_vi,country,city',
            'admission:id,market,program_type,intake_month,intake_year,application_deadline',
            'consultant:id,name',
            'processor:id,name',
            'deadlines:id,student_profile_id,deadline_type,title,due_date,completed_at,note',
            'checklistItems:id,student_profile_id,title,status,note,sort_order,attachments,created_at',
            'fees',
            'warehouseRecords.warehouse',
            'dormitoryHistories.dormitory',
        ]);

        $checklistExistingFiles = [];
        foreach ($student->checklistItems as $item) {
            $checklistExistingFiles[$item->id] = $this->buildExistingFilePreviewCollection((array) $item->attachments);
        }

        $finalDossierExistingFiles = $this->buildExistingFilePreviewCollection((array) $student->full_dossier_files);

        $partners = $this->getActivePartners();
        $admissions = $this->getOpenAdmissions($student->education_partner_id);

        $dormitories = \App\Models\Dormitory::all();
        $currentDormitory = $student->currentDormitory()->first();

        $warehouseDetails = $warehouses->map(function($w) {
            $sizes = $this->getWarehouseSizes($w);
            $lastRecord = $w->records()->orderBy('date', 'desc')->orderBy('id', 'desc')->first();
            $stock = $lastRecord ? $lastRecord->stock_data : [];
            
            foreach ($sizes as &$s) {
                $s['stock'] = $stock[$s['key']] ?? 0;
            }
            
            return [
                'id' => $w->id,
                'name' => $w->name,
                'item_name' => $w->item_name,
                'items' => $sizes
            ];
        });

        $exportFactories = Factory::where('type', 'xuất khẩu')->orderBy('name')->get();
        $jobPostings = JobPosting::where('is_domestic', 0)->orderBy('name')->get();
        $sources = StudentProfile::whereNotNull('source')
            ->where('source', '!=', '')
            ->distinct()
            ->orderBy('source')
            ->pluck('source')
            ->toArray();

        return view('admin.processing.show', [
            'student' => $student,
            'partners' => $partners,
            'exportFactories' => $exportFactories,
            'admissions' => $admissions,
            'jobPostings' => $jobPostings,
            'processors' => User::where('is_active', true)->select('id', 'name')->orderBy('name')->get(),
            'stageOptions' => StudentProcessingStage::options(),
            'statusOptions' => $this->allStatusOptions(),
            'deadlineTypes' => self::DEADLINE_TYPES,
            'checklistStatusOptions' => self::CHECKLIST_STATUS_OPTIONS,
            'sources' => $sources,
            'checklistExistingFiles' => $checklistExistingFiles,
            'finalDossierExistingFiles' => $finalDossierExistingFiles,
            'warehouses' => $warehouses,
            'warehouseDetails' => $warehouseDetails,
            'markets' => StudentProfile::getUniqueMarkets(),
            'dormitories' => $dormitories,
            'currentDormitory' => $currentDormitory,
        ]);
    }

    public function updateSupplies(Request $request, StudentProfile $student)
    {
        $this->authorize('update_student_processing');
        $this->ensureNotWithdrawn($student);

        $validated = $request->validate([
            'warehouses' => ['nullable', 'array'],
            'warehouses.*' => ['exists:warehouses,id'],
        ]);

        $student->update([
            'supplies' => $validated['warehouses'] ?? [],
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Đã cập nhật thông tin vật tư.',
            ]);
        }

        return redirect()->back()->with('success', 'Đã cập nhật thông tin vật tư.');
    }

    public function issueSupplies(Request $request, StudentProfile $student)
    {
        $this->authorize('update_student_processing');
        $this->ensureNotWithdrawn($student);

        $validated = $request->validate([
            'warehouses'   => ['required', 'array', 'min:1'],
            'warehouses.*' => ['array'],
            'content'      => ['nullable', 'string', 'max:255'],
        ]);

        $warehousesInput = $validated['warehouses'] ?? [];
        $content = $validated['content'] ?? null;

        $totalIssued = 0;
        $batchId = (string) \Illuminate\Support\Str::uuid(); // Single UUID for the entire issuance

        DB::transaction(function () use ($student, $warehousesInput, $content, $batchId, &$totalIssued) {
            foreach ($warehousesInput as $warehouseId => $quantities) {
                $warehouse = Warehouse::find($warehouseId);
                if (!$warehouse) continue;

                $outData = [];
                foreach ($quantities as $key => $qty) {
                    $qty = (int)$qty;
                    if ($qty > 0) {
                        $outData[$key] = $qty;
                    }
                }
                if (empty($outData)) continue;

                $lastVoucher = WarehouseRecord::where('warehouse_id', $warehouse->id)
                    ->orderBy('id', 'desc')->value('voucher_no');
                $nextVoucher = $this->generateNextVoucher($lastVoucher);

                WarehouseRecord::create([
                    'warehouse_id'       => $warehouse->id,
                    'student_profile_id' => $student->id,
                    'batch_id'           => $batchId,
                    'voucher_no'         => $nextVoucher,
                    'date'               => now(),
                    'content'            => $content ?? "Phát vật tư cho học viên: {$student->full_name}",
                    'target_name'        => $student->full_name,
                    'target_detail'      => $student->student_code,
                    'program'            => $student->program_country,
                    'exporter'           => auth()->user()->name,
                    'receiver'           => $student->full_name,
                    'in_data'            => [],
                    'out_data'           => $outData,
                    'stock_data'         => [],
                ]);

                $this->recalculateStock($warehouse);
                $totalIssued++;
            }
        });

        if ($totalIssued === 0) {
            return redirect()->back()->withErrors(['warehouses' => 'Vui lòng chọn ít nhất một kho và nhập số lượng lớn hơn 0.']);
        }

        return redirect()->back()->with('success', "Đã phát vật tư từ {$totalIssued} kho và trừ tồn kho thành công.");
    }

    public function printSupplyBatch(StudentProfile $student, string $batchId)
    {
        $this->authorize('view_student_processing');

        $records = WarehouseRecord::with('warehouse')
            ->where('student_profile_id', $student->id)
            ->where('batch_id', $batchId)
            ->orderBy('id')
            ->get();

        if ($records->isEmpty()) {
            abort(404);
        }

        // Combine all items from all warehouses into a single list
        $items = [];
        foreach ($records as $record) {
            if (!$record->warehouse) continue;
            $itemName = $record->warehouse->item_name ?? '';
            $allSizes = $this->getWarehouseSizes($record->warehouse);
            foreach ($allSizes as $s) {
                $qty = $record->out_data[$s['key']] ?? 0;
                if ($qty > 0) {
                    $items[] = [
                        'item_name' => $itemName,
                        'group'     => $s['group'],
                        'size'      => $s['size'],
                        'label'     => $s['label'],
                        'qty'       => $qty,
                    ];
                }
            }
        }

        // Use first record's metadata for header info
        $firstRecord = $records->first();

        return view('admin.processing.print-supply-voucher', [
            'student' => $student,
            'record'  => $firstRecord,
            'items'   => $items,
        ]);
    }

    public function printSupplyVoucher(StudentProfile $student, WarehouseRecord $record)
    {
        $this->authorize('view_student_processing');

        if ((int)$record->student_profile_id !== (int)$student->id) {
            abort(404);
        }

        $record->load('warehouse');

        // Prepare items for display
        // Each item includes: item_name (loại hàng hóa), group (nhóm), size (nếu có), qty
        $items = [];
        $itemName = $record->warehouse?->item_name ?? '';
        $allSizes = $this->getWarehouseSizes($record->warehouse);
        foreach ($allSizes as $s) {
            $qty = $record->out_data[$s['key']] ?? 0;
            if ($qty > 0) {
                $items[] = [
                    'item_name' => $itemName,   // Tên loại hàng hóa (VD: Giáo trình)
                    'group'     => $s['group'], // Tên nhóm (VD: Từ vựng ngữ pháp)
                    'size'      => $s['size'],  // Tên size nếu có (VD: 70k), rỗng nếu không
                    'label'     => $s['label'], // Fallback label
                    'qty'       => $qty,
                ];
            }
        }

        return view('admin.processing.print-supply-voucher', compact('student', 'record', 'items'));
    }

    private function generateNextVoucher($lastVoucher)
    {
        if (!$lastVoucher) return 'P001';
        preg_match('/^([^\d]*)(\d+)/', $lastVoucher, $matches);
        if (count($matches) == 3) {
            $prefix = $matches[1];
            $number = (int)$matches[2] + 1;
            $width = strlen($matches[2]);
            return $prefix . str_pad($number, $width, '0', STR_PAD_LEFT);
        }
        return $lastVoucher . '-1';
    }

    private function recalculateStock(Warehouse $warehouse)
    {
        $records = $warehouse->records()->orderBy('date', 'asc')->orderBy('id', 'asc')->get();
        $prevStock = [];
        $allSizes = $this->getWarehouseSizes($warehouse);

        foreach ($records as $record) {
            $stockData = [];
            foreach ($allSizes as $s) {
                $inVal = (int)($record->in_data[$s['key']] ?? 0);
                $outVal = (int)($record->out_data[$s['key']] ?? 0);
                $prevVal = (int)($prevStock[$s['key']] ?? 0);
                $stockData[$s['key']] = $prevVal + $inVal - $outVal;
            }
            $record->update(['stock_data' => $stockData]);
            $prevStock = $stockData;
        }
    }

    private function getWarehouseSizes(Warehouse $warehouse)
    {
        $allSizes = [];
        foreach ($warehouse->sizes_config ?? [] as $group) {
            if (empty($group['sizes'])) {
                $allSizes[] = [
                    'group' => $group['name'],
                    'size' => '',
                    'key' => $group['name'] . '_default',
                    'label' => $group['name']
                ];
            } else {
                foreach ($group['sizes'] as $size) {
                    $allSizes[] = [
                        'group' => $group['name'],
                        'size' => $size,
                        'key' => $group['name'] . '_' . $size,
                        'label' => $group['name'] . " ($size)"
                    ];
                }
            }
        }
        return $allSizes;
    }

    public function update(Request $request, StudentProfile $student)
    {
        $this->authorize('update_student_processing');

        $this->ensureNotWithdrawn($student);

        $validated = $this->validateStudentPayload($request);

        $stage = $student->stage?->value ?? StudentProcessingStage::Input->value;
        $validated = $this->sanitizeStudentPayload($validated, $stage);

        if (empty($validated['source'] ?? null)) {
            $consultantId = $validated['consultant_id'] ?? $student->consultant_id;
            if ($consultantId) {
                $consultant = User::find($consultantId);
                if ($consultant) {
                    $validated['source'] = $consultant->name;
                }
            }
        }

        if ($request->hasFile('avatar')) {
            if ($student->avatar) {
                Storage::disk('public')->delete($student->avatar);
            }
            $validated['avatar'] = $request->file('avatar')->store('avatars', 'public');
        } elseif ($request->input('delete_avatar') === '1') {
            if ($student->avatar) {
                Storage::disk('public')->delete($student->avatar);
            }
            $validated['avatar'] = null;
        }

        $student->update($validated);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Đã cập nhật hồ sơ học viên.',
            ]);
        }

        return redirect()->route('admin.processing.show', $student)->with('success', 'Đã cập nhật hồ sơ học viên.');
    }

    public function destroy(Request $request, StudentProfile $student)
    {
        $this->authorize('delete_student_processing');

        $student->delete();

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Đã xóa hồ sơ học viên.',
                'redirect' => route('admin.processing.index'),
            ]);
        }

        return redirect()->route('admin.processing.index')->with('success', 'Đã xóa mềm hồ sơ học viên.');
    }

    public function updateStage(Request $request, StudentProfile $student)
    {
        $this->authorize('update_student_processing');
        $this->ensureNotWithdrawn($student);

        $validated = $request->validate([
            'stage' => ['required', Rule::in(array_merge(array_column(StudentProcessingStage::options(), 'value'), ['withdrawn']))],
        ]);

        $previousStage = $student->stage?->label() ?? 'Không xác định';

        // Handle withdrawn stage separately
        if ($validated['stage'] === 'withdrawn') {
            $nextStage = 'Rút hồ sơ';
            $student->update([
                'stage' => 'withdrawn',
                'status' => self::STATUS_WITHDRAWN,
            ]);
        } else {
            $nextStage = StudentProcessingStage::from($validated['stage'])->label();

            $nextStatusOptions = $this->statusOptionsForStage($validated['stage']);
            $statusForNextStage = in_array((string) $student->status, $nextStatusOptions, true)
                ? (string) $student->status
                : $nextStatusOptions[0];

            $student->update([
                'stage' => $validated['stage'],
                'status' => $statusForNextStage,
            ]);
        }

        return redirect()->back()->with('success', "Đã cập nhật giai đoạn: {$previousStage} -> {$nextStage}.");
    }

    public function admissionsByPartner(EducationPartner $partner)
    {
        $this->authorize('view_student_processing');

        $admissions = $this->getOpenAdmissions($partner->id)
            ->map(fn (EducationAdmission $admission) => [
                'id' => $admission->id,
                'education_partner_id' => $admission->education_partner_id,
                'program_type' => $admission->program_type,
                'intake_label' => $admission->intake_label,
            ])
            ->values();

        return response()->json([
            'data' => $admissions,
        ]);
    }

    public function assignDormitory(Request $request, StudentProfile $student)
    {
        $this->authorize('update_student_processing');
        $this->ensureNotWithdrawn($student);

        $validated = $request->validate([
            'dormitory_id' => 'nullable|exists:dormitories,id',
            'check_in_date' => 'nullable|date',
        ]);

        $newDormId = $validated['dormitory_id'];
        $checkInDate = $validated['check_in_date'] ?? now()->toDateString();

        // Get current active dormitory history (if any)
        $currentHistory = \App\Models\DormitoryStudentHistory::where('student_profile_id', $student->id)
            ->where('status', 'active')
            ->first();

        DB::transaction(function () use ($student, $newDormId, $checkInDate, $currentHistory) {
            // Case 1: Student is leaving dormitory (no new dormitory selected)
            if (!$newDormId) {
                if ($currentHistory) {
                    $currentHistory->update([
                        'check_out_date' => now()->toDateString(),
                        'status' => 'completed',
                    ]);

                    // Recalculate available beds for old room
                    $oldDorm = $currentHistory->dormitory;
                    if ($oldDorm) {
                        $activeCount = $oldDorm->activeHistories()->count();
                        $oldDorm->update(['available_beds' => max(0, $oldDorm->bed_count - $activeCount)]);
                    }
                }
                return;
            }

            // Case 2: Room is being changed or assigned for the first time
            if (!$currentHistory || (int)$currentHistory->dormitory_id !== (int)$newDormId) {
                // If there was a current room, checkout first
                if ($currentHistory) {
                    $currentHistory->update([
                        'check_out_date' => now()->toDateString(),
                        'status' => 'transferred',
                    ]);

                    $oldDorm = $currentHistory->dormitory;
                    if ($oldDorm) {
                        $activeCount = $oldDorm->activeHistories()->count();
                        $oldDorm->update(['available_beds' => max(0, $oldDorm->bed_count - $activeCount)]);
                    }
                }

                // Check in to the new room
                \App\Models\DormitoryStudentHistory::create([
                    'dormitory_id' => $newDormId,
                    'student_profile_id' => $student->id,
                    'check_in_date' => $checkInDate,
                    'status' => 'active',
                ]);

                $newDorm = \App\Models\Dormitory::find($newDormId);
                if ($newDorm) {
                    $activeCount = $newDorm->activeHistories()->count();
                    $newDorm->update(['available_beds' => max(0, $newDorm->bed_count - $activeCount)]);
                }
            } else {
                // Same room, just update check_in_date if changed
                $currentHistory->update([
                    'check_in_date' => $checkInDate,
                ]);
            }
        });

        return redirect()->back()->with('success', 'Đã cập nhật thông tin KTX.');
    }

    public function updateDormitoryHistory(Request $request, StudentProfile $student, \App\Models\DormitoryStudentHistory $history)
    {
        $this->authorize('update_student_processing');
        $this->ensureNotWithdrawn($student);

        if ((int)$history->student_profile_id !== (int)$student->id) {
            abort(404);
        }

        $validated = $request->validate([
            'status' => 'required|string|in:active,completed,transferred',
            'check_out_date' => 'nullable|date',
            'note' => 'nullable|string|max:255',
        ]);

        \Illuminate\Support\Facades\DB::transaction(function () use ($history, $validated) {
            $oldStatus = $history->status;
            
            $history->update([
                'status' => $validated['status'],
                'check_out_date' => $validated['status'] !== 'active' ? ($validated['check_out_date'] ?? now()->toDateString()) : null,
                'note' => $validated['note'] ?? $history->note,
            ]);

            // Recalculate available beds for the room if status changed
            if ($oldStatus !== $validated['status']) {
                $dorm = $history->dormitory;
                if ($dorm) {
                    $activeCount = $dorm->activeHistories()->count();
                    $dorm->update(['available_beds' => max(0, $dorm->bed_count - $activeCount)]);
                }
            }
        });

        return redirect()->back()->with('success', 'Đã cập nhật trạng thái lịch sử KTX.');
    }

    public function updateIncidentStatus(Request $request, StudentProfile $student)
    {
        $this->authorize('update_student_processing');

        $validated = $request->validate([
            'incident_status' => ['required', Rule::in(['processing', 'withdrawn'])],
            'issue_note' => ['nullable', 'string', 'max:255'],
        ]);

        $isWithdrawn = (string) $student->status === self::STATUS_WITHDRAWN;
        $isInputStage = ($student->stage?->value ?? StudentProcessingStage::Input->value) === StudentProcessingStage::Input->value;

        if ($validated['incident_status'] === 'processing' && ! $isWithdrawn && $isInputStage) {
            return redirect()->back()->withErrors([
                'incident_status' => 'Chỉ được đánh dấu phát sinh khi hồ sơ đã qua bước Tiếp nhận.',
            ]);
        }

        $status = $validated['incident_status'] === 'withdrawn'
            ? self::STATUS_WITHDRAWN
            : self::STATUS_INCIDENT_PROCESSING;

        $student->update([
            'status' => $status,
            'issue_note' => $validated['issue_note'] ?? $student->issue_note,
            'risk_level' => 'high',
        ]);

        // create order
        if ($student->stage === \App\Enums\StudentProcessingStage::Visa) {
            // Thực hiện logic tạo Order tại đây
            // Ví dụ: Order::create([...]);
        }

        return redirect()->back()->with('success', 'Đã cập nhật trạng thái phát sinh của hồ sơ.');
    }

    public function saveDossier(StudentProfile $student)
    {
        $this->authorize('update_student_processing');
        $this->ensureNotWithdrawn($student);

        $isVisaStage = ($student->stage?->value ?? StudentProcessingStage::Input->value) === StudentProcessingStage::Visa->value;

        if (! $isVisaStage) {
            return redirect()->back()->withErrors([
                'stage' => 'Chỉ có thể lưu hồ sơ khi đang ở giai đoạn Đã có Visa/Vé.',
            ]);
        }

        $student->update([
            'status' => self::STATUS_ARCHIVED,
        ]);

        // Note: create-order workflow will be triggered here in a follow-up task.

        return redirect()->route('admin.processing.index')->with('success', 'Đã lưu hồ sơ.');
    }

    public function storeDeadline(Request $request, StudentProfile $student)
    {
        $this->authorize('update_student_processing');
        $this->ensureNotWithdrawn($student);

        $validated = $request->validate([
            'deadline_type' => ['nullable', Rule::in(array_keys(self::DEADLINE_TYPES))],
            'title' => ['required', 'string', 'max:255'],
            'due_date' => ['required', 'date'],
            'note' => ['nullable', 'string'],
        ]);

        $validated['created_by'] = auth()->id();

        $student->deadlines()->create($validated);

        return redirect()->back()->with('success', 'Đã thêm deadline cho hồ sơ.');
    }

    public function storeChecklistItem(Request $request, StudentProfile $student)
    {
        $this->authorize('update_student_processing');
        $this->ensureNotWithdrawn($student);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'status' => ['required', Rule::in(array_keys(self::CHECKLIST_STATUS_OPTIONS))],
            'note' => ['nullable', 'string'],
        ]);

        $validated['sort_order'] = $student->checklistItems()->max('sort_order') + 1;
        $student->checklistItems()->create($validated);

        return redirect()->back()->with('success', 'Đã thêm mục checklist.');
    }

    public function updateChecklistItem(Request $request, StudentProfile $student, StudentChecklistItem $item)
    {
        $this->authorize('update_student_processing');
        $this->ensureNotWithdrawn($student);

        if ((int) $item->student_profile_id !== (int) $student->id) {
            abort(404);
        }

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'status' => ['required', Rule::in(array_keys(self::CHECKLIST_STATUS_OPTIONS))],
            'note' => ['nullable', 'string'],
        ]);

        $item->update($validated);

        $message = 'Đã cập nhật mục checklist.';
        if (($validated['status'] ?? null) === 'need_more') {
            $message = 'Đã cập nhật checklist: hồ sơ cần bổ sung thêm thông tin.';
        }

        return redirect()->back()->with('success', $message);
    }

    public function deleteChecklistItem(StudentProfile $student, StudentChecklistItem $item)
    {
        $this->authorize('update_student_processing');
        $this->ensureNotWithdrawn($student);

        if ((int) $item->student_profile_id !== (int) $student->id) {
            abort(404);
        }

        $attachments = $item->attachments ?? [];
        foreach ($attachments as $file) {
            if (is_array($file)) {
                $this->deleteStoredFile($file);
            }
        }

        $item->delete();

        return redirect()->back()->with('success', 'Đã xóa mục checklist.');
    }

    public function uploadChecklistFile(Request $request, StudentProfile $student, StudentChecklistItem $item)
    {
        $this->authorize('update_student_processing');
        $this->ensureNotWithdrawn($student);

        if ((int) $item->student_profile_id !== (int) $student->id) {
            abort(404);
        }

        $request->validate([
            'file' => ['required', 'file', 'max:20480'],
        ]);

        $file = $request->file('file');
        $storedPath = $this->storeFileForStudent($file, $student, 'Checklist');

        $attachments = $item->attachments ?? [];
        $attachments[] = $this->buildStoredFilePayload($file, $storedPath);
        $item->update(['attachments' => $attachments]);

        return redirect()->back()->with('success', 'Đã tải file checklist thành công.');
    }

    public function deleteChecklistFile(Request $request, StudentProfile $student, StudentChecklistItem $item)
    {
        $this->authorize('update_student_processing');
        $this->ensureNotWithdrawn($student);

        if ((int) $item->student_profile_id !== (int) $student->id) {
            abort(404);
        }

        $request->validate([
            'path' => ['required', 'string'],
        ]);

        $path = trim($request->string('path')->toString());
        $attachments = collect($this->normalizeStoredFiles((array) $item->attachments));

        $attachmentsToDelete = $attachments
            ->filter(fn ($f) => $this->getStoredFilePath($f) === $path)
            ->values();

        foreach ($attachmentsToDelete as $file) {
            $this->deleteStoredFile((array) $file);
        }

        $newAttachments = $attachments
            ->reject(fn ($f) => $this->getStoredFilePath($f) === $path)
            ->values()
            ->all();

        $item->update(['attachments' => $newAttachments]);

        return redirect()->back()->with('success', 'Đã xóa file checklist.');
    }

    public function uploadFinalDossierFiles(Request $request, StudentProfile $student)
    {
        $this->authorize('update_student_processing');
        $this->ensureNotWithdrawn($student);

        $request->validate([
            'files' => ['required', 'array', 'min:1'],
            'files.*' => ['file', 'max:51200'],
        ]);

        $finalFiles = $this->normalizeStoredFiles((array) $student->full_dossier_files);
        foreach ($request->file('files', []) as $file) {
            $storedPath = $this->storeFileForStudent($file, $student, 'HoSoHoanThien');
            $finalFiles[] = $this->buildStoredFilePayload($file, $storedPath);
        }

        $student->update(['full_dossier_files' => $finalFiles]);

        return redirect()->back()->with('success', 'Đã tải lên hồ sơ hoàn thiện.');
    }

    public function deleteFinalDossierFile(Request $request, StudentProfile $student)
    {
        $this->authorize('update_student_processing');
        $this->ensureNotWithdrawn($student);

        $request->validate([
            'path' => ['required', 'string'],
        ]);

        $path = trim($request->string('path')->toString());
        $files = collect($this->normalizeStoredFiles((array) $student->full_dossier_files));

        $filesToDelete = $files
            ->filter(fn ($f) => $this->getStoredFilePath($f) === $path)
            ->values();

        foreach ($filesToDelete as $file) {
            $this->deleteStoredFile((array) $file);
        }

        $newFiles = $files
            ->reject(fn ($f) => $this->getStoredFilePath($f) === $path)
            ->values()
            ->all();

        $student->update(['full_dossier_files' => $newFiles]);

        return redirect()->back()->with('success', 'Đã xóa file hồ sơ hoàn thiện.');
    }

    public function updateDeadlinesSection(Request $request, StudentProfile $student)
    {
        $this->authorize('update_student_processing');
        $this->ensureNotWithdrawn($student);

        $request->validate([
            'deadline_id' => ['nullable', 'array'],
            'deadline_id.*' => ['nullable', 'integer'],
            'deadline_type' => ['nullable', 'array'],
            'deadline_type.*' => ['nullable', Rule::in(array_keys(self::DEADLINE_TYPES))],
            'deadline_title' => ['nullable', 'array'],
            'deadline_title.*' => ['nullable', 'string', 'max:255'],
            'deadline_due_date' => ['nullable', 'array'],
            'deadline_due_date.*' => ['nullable', 'date'],
            'deadline_note' => ['nullable', 'array'],
            'deadline_note.*' => ['nullable', 'string'],
            'deadline_completed' => ['nullable', 'array'],
            'deadline_delete' => ['nullable', 'array'],
            'new_deadline_type' => ['nullable', 'array'],
            'new_deadline_type.*' => ['nullable', Rule::in(array_keys(self::DEADLINE_TYPES))],
            'new_deadline_title' => ['nullable', 'array'],
            'new_deadline_title.*' => ['nullable', 'string', 'max:255'],
            'new_deadline_due_date' => ['nullable', 'array'],
            'new_deadline_due_date.*' => ['nullable', 'date'],
            'new_deadline_note' => ['nullable', 'array'],
            'new_deadline_note.*' => ['nullable', 'string'],
            'new_deadline_completed' => ['nullable', 'array'],
        ]);

        DB::transaction(function () use ($request, $student) {
            $rowIds = (array) $request->input('deadline_id', []);
            $existing = $student->deadlines()->whereIn('id', array_filter($rowIds))->get()->keyBy('id');

            foreach ($rowIds as $index => $id) {
                $deadline = $existing->get((int) $id);
                if (! $deadline) {
                    continue;
                }

                $isDeleted = (bool) data_get($request->input('deadline_delete', []), (string) $index);
                if ($isDeleted) {
                    $deadline->delete();

                    continue;
                }

                $title = trim((string) data_get($request->input('deadline_title', []), (string) $index, ''));
                $dueDate = data_get($request->input('deadline_due_date', []), (string) $index);

                if ($title === '' || empty($dueDate)) {
                    continue;
                }

                $completed = (bool) data_get($request->input('deadline_completed', []), (string) $index);

                $deadline->update([
                    'deadline_type' => data_get($request->input('deadline_type', []), (string) $index),
                    'title' => $title,
                    'due_date' => $dueDate,
                    'note' => data_get($request->input('deadline_note', []), (string) $index),
                    'completed_at' => $completed ? ($deadline->completed_at ?? now()) : null,
                ]);
            }

            $newTitles = (array) $request->input('new_deadline_title', []);
            foreach ($newTitles as $index => $rawTitle) {
                $title = trim((string) $rawTitle);
                $dueDate = data_get($request->input('new_deadline_due_date', []), (string) $index);
                if ($title === '' || empty($dueDate)) {
                    continue;
                }

                $student->deadlines()->create([
                    'deadline_type' => data_get($request->input('new_deadline_type', []), (string) $index),
                    'title' => $title,
                    'due_date' => $dueDate,
                    'note' => data_get($request->input('new_deadline_note', []), (string) $index),
                    'created_by' => auth()->id(),
                    'completed_at' => (bool) data_get($request->input('new_deadline_completed', []), (string) $index)
                        ? now()
                        : null,
                ]);
            }
        });

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Đã cập nhật deadline.',
            ]);
        }

        return redirect()->back()->with('success', 'Đã cập nhật deadline.');
    }

    public function updateChecklistSection(Request $request, StudentProfile $student)
    {
        $this->authorize('update_student_processing');
        $this->ensureNotWithdrawn($student);

        $request->validate([
            'item_id' => ['nullable', 'array'],
            'item_id.*' => ['nullable', 'integer'],
            'item_title' => ['nullable', 'array'],
            'item_title.*' => ['nullable', 'string', 'max:255'],
            'item_status' => ['nullable', 'array'],
            'item_status.*' => ['nullable', Rule::in(array_keys(self::CHECKLIST_STATUS_OPTIONS))],
            'item_note' => ['nullable', 'array'],
            'item_note.*' => ['nullable', 'string'],
            'item_delete' => ['nullable', 'array'],
            'remove_attachment_paths' => ['nullable', 'array'],
            'remove_attachment_paths.*' => ['nullable', 'array'],
            'remove_attachment_paths.*.*' => ['string'],
            'item_new_attachments' => ['nullable', 'array'],
            'item_new_attachments.*' => ['nullable', 'array'],
            'item_new_attachments.*.*' => ['file', 'max:20480'],
            'new_item_title' => ['nullable', 'array'],
            'new_item_title.*' => ['nullable', 'string', 'max:255'],
            'new_item_status' => ['nullable', 'array'],
            'new_item_status.*' => ['nullable', Rule::in(array_keys(self::CHECKLIST_STATUS_OPTIONS))],
            'new_item_note' => ['nullable', 'array'],
            'new_item_note.*' => ['nullable', 'string'],
            'new_item_attachments' => ['nullable', 'array'],
            'new_item_attachments.*' => ['nullable', 'array'],
            'new_item_attachments.*.*' => ['file', 'max:20480'],
        ]);

        DB::transaction(function () use ($request, $student) {
            $rowIds = (array) $request->input('item_id', []);
            $existing = $student->checklistItems()->whereIn('id', array_filter($rowIds))->get()->keyBy('id');
            $sortOrder = 1;

            foreach ($rowIds as $index => $id) {
                $item = $existing->get((int) $id);
                if (! $item) {
                    continue;
                }

                $isDeleted = (bool) data_get($request->input('item_delete', []), (string) $index);
                if ($isDeleted) {
                    foreach (($item->attachments ?? []) as $attachment) {
                        if (is_array($attachment)) {
                            $this->deleteStoredFile($attachment);
                        }
                    }
                    $item->delete();

                    continue;
                }

                $title = trim((string) data_get($request->input('item_title', []), (string) $index, ''));
                if ($title === '') {
                    continue;
                }

                $item->update([
                    'title' => $title,
                    'status' => data_get($request->input('item_status', []), (string) $index, 'missing'),
                    'note' => data_get($request->input('item_note', []), (string) $index),
                    'sort_order' => $sortOrder++,
                ]);

                $attachments = collect($this->normalizeStoredFiles((array) $item->attachments));
                $removedPaths = collect(data_get($request->input('remove_attachment_paths', []), (string) $item->id, []));

                if ($removedPaths->isNotEmpty()) {
                    $attachments
                        ->filter(fn ($file) => $removedPaths->contains($this->getStoredFilePath((array) $file)))
                        ->each(function ($file) {
                            $this->deleteStoredFile((array) $file);
                        });

                    $attachments = $attachments->reject(
                        fn ($file) => $removedPaths->contains($this->getStoredFilePath((array) $file))
                    );
                }

                $uploadedForItem = (array) $request->file("item_new_attachments.{$item->id}", []);
                foreach ($uploadedForItem as $file) {
                    $storedPath = $this->storeFileForStudent($file, $student, 'Checklist');
                    $attachments->push($this->buildStoredFilePayload($file, $storedPath));
                }

                $item->update(['attachments' => $attachments->values()->all()]);
            }

            $newTitles = (array) $request->input('new_item_title', []);
            foreach ($newTitles as $index => $rawTitle) {
                $title = trim((string) $rawTitle);
                if ($title === '') {
                    continue;
                }

                $newItem = $student->checklistItems()->create([
                    'title' => $title,
                    'status' => data_get($request->input('new_item_status', []), (string) $index, 'missing'),
                    'note' => data_get($request->input('new_item_note', []), (string) $index),
                    'sort_order' => $sortOrder++,
                ]);

                $attachments = [];
                foreach ((array) $request->file("new_item_attachments.{$index}", []) as $file) {
                    $storedPath = $this->storeFileForStudent($file, $student, 'Checklist');
                    $attachments[] = $this->buildStoredFilePayload($file, $storedPath);
                }

                if (! empty($attachments)) {
                    $newItem->update(['attachments' => $attachments]);
                }
            }
        });

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Đã cập nhật checklist hồ sơ.',
            ]);
        }

        return redirect()->back()->with('success', 'Đã cập nhật checklist hồ sơ.');
    }

    public function updateFinalDossierSection(Request $request, StudentProfile $student)
    {
        $this->authorize('update_student_processing');
        $this->ensureNotWithdrawn($student);

        $request->validate([
            'remove_paths' => ['nullable', 'array'],
            'remove_paths.*' => ['string'],
            'new_files' => ['nullable', 'array'],
            'new_files.*' => ['file', 'max:51200'],
        ]);

        $removePaths = collect((array) $request->input('remove_paths', []));
        $files = collect($this->normalizeStoredFiles((array) $student->full_dossier_files));

        if ($removePaths->isNotEmpty()) {
            $files
                ->filter(fn ($f) => $removePaths->contains($this->getStoredFilePath((array) $f)))
                ->each(function ($file) {
                    $this->deleteStoredFile((array) $file);
                });

            $files = $files->reject(fn ($f) => $removePaths->contains($this->getStoredFilePath((array) $f)));
        }

        foreach ((array) $request->file('new_files', []) as $file) {
            $storedPath = $this->storeFileForStudent($file, $student, 'HoSoHoanThien');
            $files->push($this->buildStoredFilePayload($file, $storedPath));
        }

        $student->update(['full_dossier_files' => $files->values()->all()]);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Đã cập nhật hồ sơ hoàn thiện.',
            ]);
        }

        return redirect()->back()->with('success', 'Đã cập nhật hồ sơ hoàn thiện.');
    }

    public function updateFinanceSection(Request $request, StudentProfile $student)
    {
        $this->authorize('update_student_processing');
        $this->ensureNotWithdrawn($student);

        $request->validate([
            'fee_id' => ['nullable', 'array'],
            'fee_id.*' => ['nullable', 'integer'],
            'fee_name' => ['nullable', 'array'],
            'fee_name.*' => ['nullable', 'string', 'max:255'],
            'fee_amount' => ['nullable', 'array'],
            'fee_amount.*' => ['nullable', 'numeric', 'min:0'],
            'fee_currency' => ['nullable', 'array'],
            'fee_currency.*' => ['nullable', 'string', 'max:50'],
            'fee_delete' => ['nullable', 'array'],

            'new_income_fee_name' => ['nullable', 'array'],
            'new_income_fee_name.*' => ['nullable', 'string', 'max:255'],
            'new_income_fee_amount' => ['nullable', 'array'],
            'new_income_fee_amount.*' => ['nullable', 'numeric', 'min:0'],
            'new_income_fee_currency' => ['nullable', 'array'],
            'new_income_fee_currency.*' => ['nullable', 'string', 'max:50'],

            'new_expense_fee_name' => ['nullable', 'array'],
            'new_expense_fee_name.*' => ['nullable', 'string', 'max:255'],
            'new_expense_fee_amount' => ['nullable', 'array'],
            'new_expense_fee_amount.*' => ['nullable', 'numeric', 'min:0'],
            'new_expense_fee_currency' => ['nullable', 'array'],
            'new_expense_fee_currency.*' => ['nullable', 'string', 'max:50'],

            'new_commission_fee_name' => ['nullable', 'array'],
            'new_commission_fee_name.*' => ['nullable', 'string', 'max:255'],
            'new_commission_fee_amount' => ['nullable', 'array'],
            'new_commission_fee_amount.*' => ['nullable', 'numeric', 'min:0'],
            'new_commission_fee_currency' => ['nullable', 'array'],
            'new_commission_fee_currency.*' => ['nullable', 'string', 'max:50'],
        ]);

        DB::transaction(function () use ($request, $student) {
            $rowIds = (array) $request->input('fee_id', []);
            $existing = $student->fees()->whereIn('id', array_filter($rowIds))->get()->keyBy('id');

            foreach ($rowIds as $id) {
                $fee = $existing->get((int) $id);
                if (! $fee) {
                    continue;
                }

                $isDeleted = (bool) data_get($request->input('fee_delete', []), (string) $id);
                if ($isDeleted) {
                    $fee->delete();

                    continue;
                }

                $name = trim((string) data_get($request->input('fee_name', []), (string) $id, ''));
                $amount = data_get($request->input('fee_amount', []), (string) $id);
                $currency = data_get($request->input('fee_currency', []), (string) $id, 'VND');

                if ($name === '') {
                    continue;
                }

                $fee->update([
                    'name' => $name,
                    'amount' => $amount ?? 0,
                    'currency' => $currency,
                ]);
            }

            // New Income Fees
            foreach ((array) $request->input('new_income_fee_name', []) as $index => $rawName) {
                $name = trim((string) $rawName);
                if ($name === '') {
                    continue;
                }

                $student->fees()->create([
                    'type' => 'income',
                    'name' => $name,
                    'amount' => data_get($request->input('new_income_fee_amount', []), (string) $index, 0),
                    'currency' => data_get($request->input('new_income_fee_currency', []), (string) $index, 'VND'),
                    'status' => 'chưa đóng',
                ]);
            }

            // New Expense Fees
            foreach ((array) $request->input('new_expense_fee_name', []) as $index => $rawName) {
                $name = trim((string) $rawName);
                if ($name === '') {
                    continue;
                }

                $student->fees()->create([
                    'type' => 'expense',
                    'name' => $name,
                    'amount' => data_get($request->input('new_expense_fee_amount', []), (string) $index, 0),
                    'currency' => data_get($request->input('new_expense_fee_currency', []), (string) $index, 'VND'),
                    'status' => 'chưa đóng',
                ]);
            }

            // New Commission Fees
            foreach ((array) $request->input('new_commission_fee_name', []) as $index => $rawName) {
                $name = trim((string) $rawName);
                if ($name === '') {
                    continue;
                }

                $student->fees()->create([
                    'type' => 'commission',
                    'name' => $name,
                    'amount' => data_get($request->input('new_commission_fee_amount', []), (string) $index, 0),
                    'currency' => data_get($request->input('new_commission_fee_currency', []), (string) $index, 'VND'),
                    'status' => 'chưa đóng',
                ]);
            }
        });

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Đã cập nhật thông tin tài chính.',
            ]);
        }

        return redirect()->back()->with('success', 'Đã cập nhật thông tin tài chính.');
    }

    public function payFee(Request $request, StudentProfile $student, \App\Models\StudentFee $fee)
    {
        $this->authorize('update_student_processing');
        $this->ensureNotWithdrawn($student);

        if ((int) $fee->student_id !== (int) $student->id) {
            abort(404);
        }

        if ($fee->status !== 'chưa đóng') {
            return response()->json(['message' => 'Khoản phí này đã được xử lý hoặc đang chờ duyệt.'], 422);
        }

        DB::transaction(function () use ($student, $fee) {
            $type = in_array($fee->type, ['expense', 'commission'], true) ? 'expense' : 'income';
            $prefix = $type === 'income' ? 'PT' : 'PC';
            $count = \App\Models\Transaction::where('type', $type)->count() + 1;
            $code = $prefix.'-'.now()->format('Ymd').'-'.str_pad($count, 4, '0', STR_PAD_LEFT);

            $customerName = $student->full_name . ' (' . $student->student_code . ')';
            if ($fee->type === 'commission') {
                $customerName = ($student->consultant?->name ?? ($student->processor?->name ?? 'Cán bộ tư vấn')) . ' (' . $student->student_code . ')';
            }

            \App\Models\Transaction::create([
                'code' => $code,
                'type' => $type,
                'transaction_date' => now(),
                'amount' => $fee->amount,
                'currency' => $fee->currency ?? 'VND',
                'customer_name' => $customerName,
                'address' => $student->address,
                'payment_method' => 'transfer',
                'status' => 'pending',
                'description' => "{$fee->name}",
                'reference_id' => $fee->id,
                'reference_type' => 'student_fee',
                'user_id' => auth()->id(),
            ]);

            $fee->update(['status' => 'chờ duyệt']);
        });

        $msg = in_array($fee->type, ['expense', 'commission'], true) ? 'Đã tạo phiếu chi và chuyển trạng thái chờ duyệt.' : 'Đã tạo phiếu thu và chuyển trạng thái chờ duyệt.';

        return response()->json([
            'message' => $msg,
            'reload' => true,
        ]);
    }

    public function getStudentByCode($code)
    {
        $this->authorize('view_student_processing');

        $student = StudentProfile::where('student_code', $code)->first();

        if (!$student) {
            return response()->json(['student' => null], 404);
        }

        return response()->json([
            'student' => [
                'id' => $student->id,
                'student_code' => $student->student_code,
                'full_name' => $student->full_name,
                'address' => $student->address,
            ]
        ]);
    }

    public function searchStudents(Request $request)
    {
        $this->authorize('view_student_processing');

        $query = $request->get('q', '');
        $students = StudentProfile::where('full_name', 'like', "%{$query}%")
            ->orWhere('student_code', 'like', "%{$query}%")
            ->limit(10)
            ->get(['id', 'student_code', 'full_name', 'address']);

        return response()->json([
            'results' => $students->map(function ($student) {
                return [
                    'id' => $student->id,
                    'text' => $student->full_name . ' (' . $student->student_code . ')',
                    'student_code' => $student->student_code,
                    'full_name' => $student->full_name,
                    'address' => $student->address,
                ];
            })
        ]);
    }

    public function notificationConfig()
    {
        $this->authorize('view_student_processing');
        $departments = \App\Models\Department::with('manager')->where('is_active', true)->orderBy('name')->get();
        $selectedDeptIds = json_decode(\App\Models\SiteSetting::get('student_processing_notification_departments', '[]'), true);

        return view('admin.processing.notification-config', compact('departments', 'selectedDeptIds'));
    }

    public function saveNotificationConfig(Request $request)
    {
        $this->authorize('view_student_processing');

        $validated = $request->validate([
            'notification_departments' => 'nullable|array',
            'notification_departments.*' => 'exists:departments,id',
        ]);

        $deptIds = $request->input('notification_departments', []);
        
        \App\Models\SiteSetting::set(
            'student_processing_notification_departments', 
            json_encode(array_map('intval', $deptIds)), 
            'Phòng ban nhận thông báo khi tạo mới hồ sơ học viên'
        );

        return redirect()->route('admin.processing.notification-config')->with('success', 'Lưu cấu hình phòng ban nhận thông báo thành công.');
    }
}
