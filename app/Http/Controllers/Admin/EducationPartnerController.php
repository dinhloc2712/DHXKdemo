<?php

namespace App\Http\Controllers\Admin;

use App\Enums\StudentProcessingStage;
use App\Http\Controllers\Controller;
use App\Models\EducationPartner;
use App\Models\StudentProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Traits\BulkActions;

class EducationPartnerController extends Controller
{
    use BulkActions;

    private function stripPolicyInputs(array $validated): array
    {
        $policyKeys = [
            'tuition_title', 'tuition_amount', 'tuition_period',
            'dormitory_title', 'dormitory_amount', 'dormitory_mandatory_months',
            'scholarship_title', 'scholarship_amount', 'scholarship_conditions',
            'fee_rule_title', 'fee_rule_action', 'fee_rule_reason', 'fee_rule_amount',
        ];

        foreach ($policyKeys as $key) {
            unset($validated[$key]);
        }

        return $validated;
    }

    private function policyValidationRules(): array
    {
        return [
            'tuition_title' => ['nullable', 'array'],
            'tuition_title.*' => ['nullable', 'string', 'max:255'],
            'tuition_amount' => ['nullable', 'array'],
            'tuition_amount.*' => ['nullable', 'numeric', 'min:0', 'max:9999999999.99'],
            'tuition_period' => ['nullable', 'array'],
            'tuition_period.*' => ['nullable', 'in:yearly,semiannual,semester,monthly,one_time'],

            'dormitory_title' => ['nullable', 'array'],
            'dormitory_title.*' => ['nullable', 'string', 'max:255'],
            'dormitory_amount' => ['nullable', 'array'],
            'dormitory_amount.*' => ['nullable', 'numeric', 'min:0', 'max:9999999999.99'],
            'dormitory_mandatory_months' => ['nullable', 'array'],
            'dormitory_mandatory_months.*' => ['nullable', 'integer', 'min:0', 'max:120'],

            'scholarship_title' => ['nullable', 'array'],
            'scholarship_title.*' => ['nullable', 'string', 'max:255'],
            'scholarship_amount' => ['nullable', 'array'],
            'scholarship_amount.*' => ['nullable', 'numeric', 'min:0', 'max:9999999999.99'],
            'scholarship_conditions' => ['nullable', 'array'],
            'scholarship_conditions.*' => ['nullable', 'string'],

            'fee_rule_title' => ['nullable', 'array'],
            'fee_rule_title.*' => ['nullable', 'string', 'max:255'],
            'fee_rule_action' => ['nullable', 'array'],
            'fee_rule_action.*' => ['nullable', 'in:refund,penalty'],
            'fee_rule_reason' => ['nullable', 'array'],
            'fee_rule_reason.*' => ['nullable', 'string'],
            'fee_rule_amount' => ['nullable', 'array'],
            'fee_rule_amount.*' => ['nullable', 'numeric', 'min:0', 'max:9999999999.99'],
        ];
    }

    private function collectPolicyRows(Request $request, string $group): array
    {
        $rows = [];

        if ($group === 'tuition') {
            $titles = (array) $request->input('tuition_title', []);
            $amounts = (array) $request->input('tuition_amount', []);
            $periods = (array) $request->input('tuition_period', []);

            foreach ($titles as $idx => $title) {
                $title = trim((string) $title);
                $amount = $amounts[$idx] ?? null;
                $period = $periods[$idx] ?? null;

                if ($title === '' && ($amount === null || $amount === '') && $period === null) {
                    continue;
                }

                $rows[] = [
                    'policy_group' => 'tuition',
                    'title' => $title !== '' ? $title : 'Học phí',
                    'amount' => $amount !== '' ? $amount : null,
                    'period_unit' => $period ?: null,
                    'mandatory_months' => null,
                    'action_type' => null,
                    'conditions' => null,
                    'reason' => null,
                    'sort_order' => $idx,
                ];
            }
        }

        if ($group === 'dormitory') {
            $titles = (array) $request->input('dormitory_title', []);
            $amounts = (array) $request->input('dormitory_amount', []);
            $months = (array) $request->input('dormitory_mandatory_months', []);

            foreach ($titles as $idx => $title) {
                $title = trim((string) $title);
                $amount = $amounts[$idx] ?? null;
                $month = $months[$idx] ?? null;

                if ($title === '' && ($amount === null || $amount === '') && ($month === null || $month === '')) {
                    continue;
                }

                $rows[] = [
                    'policy_group' => 'dormitory',
                    'title' => $title !== '' ? $title : 'Ký túc xá',
                    'amount' => $amount !== '' ? $amount : null,
                    'period_unit' => 'monthly',
                    'mandatory_months' => $month !== '' ? (int) $month : null,
                    'action_type' => null,
                    'conditions' => null,
                    'reason' => null,
                    'sort_order' => $idx,
                ];
            }
        }

        if ($group === 'scholarship') {
            $titles = (array) $request->input('scholarship_title', []);
            $amounts = (array) $request->input('scholarship_amount', []);
            $conditions = (array) $request->input('scholarship_conditions', []);

            foreach ($titles as $idx => $title) {
                $title = trim((string) $title);
                $amount = $amounts[$idx] ?? null;
                $condition = $conditions[$idx] ?? null;

                if ($title === '' && ($amount === null || $amount === '') && (string) $condition === '') {
                    continue;
                }

                $rows[] = [
                    'policy_group' => 'scholarship',
                    'title' => $title,
                    'amount' => $amount !== '' ? $amount : null,
                    'period_unit' => 'one_time',
                    'mandatory_months' => null,
                    'action_type' => null,
                    'conditions' => $condition,
                    'reason' => null,
                    'sort_order' => $idx,
                ];
            }
        }

        if ($group === 'fee_rule') {
            $titles = (array) $request->input('fee_rule_title', []);
            $actions = (array) $request->input('fee_rule_action', []);
            $reasons = (array) $request->input('fee_rule_reason', []);
            $amounts = (array) $request->input('fee_rule_amount', []);

            foreach ($titles as $idx => $title) {
                $title = trim((string) $title);
                $action = (string) ($actions[$idx] ?? '');
                $reason = $reasons[$idx] ?? null;
                $amount = $amounts[$idx] ?? null;

                if ($title === '' && $action === '' && (string) $reason === '' && ($amount === null || $amount === '')) {
                    continue;
                }

                $rows[] = [
                    'policy_group' => 'fee_rule',
                    'title' => $title,
                    'amount' => $amount !== '' ? $amount : null,
                    'period_unit' => 'one_time',
                    'mandatory_months' => null,
                    'action_type' => $action !== '' ? $action : null,
                    'conditions' => null,
                    'reason' => $reason,
                    'sort_order' => $idx,
                ];
            }
        }

        return $rows;
    }

    private function syncFinancialPolicies(EducationPartner $partner, Request $request): void
    {
        $allRows = array_merge(
            $this->collectPolicyRows($request, 'tuition'),
            $this->collectPolicyRows($request, 'dormitory'),
            $this->collectPolicyRows($request, 'scholarship'),
            $this->collectPolicyRows($request, 'fee_rule')
        );

        $partner->financialPolicies()->delete();
        if (!empty($allRows)) {
            $partner->financialPolicies()->createMany($allRows);
        }
    }

    public function index(Request $request)
    {
        $this->authorize('view_education_partners');

        $search  = $request->input('search');
        $status  = $request->input('status');
        $country = $request->input('country');
        $city = $request->input('city');
        $transcriptMin = $request->input('transcript_score_min');
        $tuitionMax = $request->input('tuition_max');
        $acceptsGdtx = $request->input('accepts_gdtx');
        $ageFrom = $request->input('age_from');
        $ageTo = $request->input('age_to');
        $languageLevel = $request->input('language_level');

        $query = EducationPartner::query();

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name_vi', 'like', "%{$search}%")
                  ->orWhere('name_en', 'like', "%{$search}%")
                  ->orWhere('name_official', 'like', "%{$search}%")
                  ->orWhere('country', 'like', "%{$search}%")
                  ->orWhere('city', 'like', "%{$search}%");
            });
        }

        if ($status) {
            $query->where('status', $status);
        }

        if ($country) {
            $query->where('country', 'like', "%{$country}%");
        }

        if ($city) {
            $query->where('city', 'like', "%{$city}%");
        }

        if ($transcriptMin !== null && $transcriptMin !== '') {
            $query->where(function ($q) use ($transcriptMin) {
                $q->whereNull('transcript_score_min')
                    ->orWhere('transcript_score_min', '>=', (float) $transcriptMin);
            });
        }

        if ($tuitionMax !== null && $tuitionMax !== '') {
            $query->where(function ($q) use ($tuitionMax) {
                $q->whereNotNull('tuition_amount_min')
                    ->where('tuition_amount_min', '<=', (float) $tuitionMax)
                    ->orWhereHas('financialPolicies', function ($policyQ) use ($tuitionMax) {
                        $policyQ->where('policy_group', 'tuition')
                            ->whereNotNull('amount')
                            ->where('amount', '<=', (float) $tuitionMax);
                    });
            });
        }

        if ($acceptsGdtx !== null && $acceptsGdtx !== '') {
            $query->where('accepts_continuing_education', (int) $acceptsGdtx === 1);
        }

        if ($ageFrom !== null && $ageFrom !== '') {
            $query->where(function ($q) use ($ageFrom) {
                $q->whereNull('age_min')
                    ->orWhere('age_min', '<=', (int) $ageFrom);
            });
        }

        if ($ageTo !== null && $ageTo !== '') {
            $query->where(function ($q) use ($ageTo) {
                $q->whereNull('age_max')
                    ->orWhere('age_max', '>=', (int) $ageTo);
            });
        }

        if ($languageLevel) {
            $query->where('language_requirement', 'like', "%{$languageLevel}%");
        }

        // Sort
        $sortColumn = $request->get('sort_by', 'created_at');
        $sortOrder  = $request->get('sort_order', 'desc');

        $allowedSorts = ['name_vi', 'country', 'city', 'status', 'created_at'];
        if (in_array($sortColumn, $allowedSorts)) {
            $query->orderBy($sortColumn, $sortOrder);
        } else {
            $query->latest();
        }

        $perPage  = $request->get('per_page', 15);
        $partners = $query->paginate($perPage);
        $partners->appends($request->query());

        return view('admin.education_partners.index', compact('partners', 'sortColumn', 'sortOrder'));
    }

    public function create()
    {
        $this->authorize('create_education_partners');
        return view('admin.education_partners.create');
    }

    public function store(Request $request)
    {
        $this->authorize('create_education_partners');

        $validated = $request->validate([
            'name_vi'            => 'required|string|max:255',
            'name_en'            => 'nullable|string|max:255',
            'name_official'      => 'nullable|string|max:255',
            'country'            => 'nullable|string|max:100',
            'city'               => 'nullable|string|max:100',
            'specific_address'   => 'nullable|string|max:255',
            'website'            => 'nullable|string|max:255',
            'facebook'           => 'nullable|string|max:255',
            'contact_person'     => 'nullable|string|max:255',
            'contact_email'      => 'nullable|email|max:255',
            'contact_zalo'       => 'nullable|string|max:100',
            'contact_fb'         => 'nullable|string|max:255',
            'contact_teams'      => 'nullable|string|max:255',
            'contact_phone'      => 'nullable|string|max:50',
            'has_dormitory'      => 'nullable|boolean',
            'dormitory_required' => 'nullable|boolean',
            'transcript_score_min' => 'nullable|numeric|min:0|max:10',
            'accepts_continuing_education' => 'nullable|boolean',
            'age_min'            => 'nullable|integer|min:0|max:100',
            'age_max'            => 'nullable|integer|min:0|max:100|gte:age_min',
            'language_requirement' => 'nullable|string|max:255',
            'tuition_amount_min' => 'nullable|numeric|min:0|max:9999999999.99',
            'tuition_amount_max' => 'nullable|numeric|min:0|max:9999999999.99|gte:tuition_amount_min',
            'dormitory_fee_amount' => 'nullable|numeric|min:0|max:9999999999.99',
            'dormitory_required_months' => 'nullable|integer|min:0|max:120',
            'status'             => 'required|in:active,paused,stopped',
            'notes'              => 'nullable|string',
            'student_submission_notes' => 'nullable|string',
            ...$this->policyValidationRules(),
        ]);

        $validated['has_dormitory']      = $request->boolean('has_dormitory');
        $validated['dormitory_required'] = $request->boolean('dormitory_required');
        $validated['accepts_continuing_education'] = $request->boolean('accepts_continuing_education');
        $partnerPayload = $this->stripPolicyInputs($validated);

        DB::transaction(function () use ($partnerPayload, $request) {
            $partner = EducationPartner::create($partnerPayload);

            $this->syncFinancialPolicies($partner, $request);

            $tuitionAmounts = $partner->financialPolicies()
                ->where('policy_group', 'tuition')
                ->whereNotNull('amount')
                ->pluck('amount')
                ->map(fn($v) => (float) $v);

            if ($tuitionAmounts->isNotEmpty()) {
                $partner->update([
                    'tuition_amount_min' => $tuitionAmounts->min(),
                    'tuition_amount_max' => $tuitionAmounts->max(),
                ]);
            } else {
                $partner->update([
                    'tuition_amount_min' => null,
                    'tuition_amount_max' => null,
                ]);
            }

            $dormitoryAmounts = $partner->financialPolicies()
                ->where('policy_group', 'dormitory')
                ->whereNotNull('amount')
                ->pluck('amount')
                ->map(fn($v) => (float) $v);

            $firstDormitory = $partner->financialPolicies()
                ->where('policy_group', 'dormitory')
                ->first();

            $partner->update([
                'dormitory_fee_amount' => $dormitoryAmounts->isNotEmpty() ? $dormitoryAmounts->min() : null,
                'dormitory_required_months' => $firstDormitory ? $firstDormitory->mandatory_months : null,
            ]);
        });

        return redirect()->route('admin.education-partners.index')
                         ->with('success', 'Thêm đối tác thành công.');
    }

    public function edit(EducationPartner $educationPartner)
    {
        $this->authorize('update_education_partners');
        $educationPartner->load('financialPolicies');
        return view('admin.education_partners.edit', compact('educationPartner'));
    }

    public function update(Request $request, EducationPartner $educationPartner)
    {
        $this->authorize('update_education_partners');

        $validated = $request->validate([
            'name_vi'            => 'required|string|max:255',
            'name_en'            => 'nullable|string|max:255',
            'name_official'      => 'nullable|string|max:255',
            'country'            => 'nullable|string|max:100',
            'city'               => 'nullable|string|max:100',
            'specific_address'   => 'nullable|string|max:255',
            'website'            => 'nullable|string|max:255',
            'facebook'           => 'nullable|string|max:255',
            'contact_person'     => 'nullable|string|max:255',
            'contact_email'      => 'nullable|email|max:255',
            'contact_zalo'       => 'nullable|string|max:100',
            'contact_fb'         => 'nullable|string|max:255',
            'contact_teams'      => 'nullable|string|max:255',
            'contact_phone'      => 'nullable|string|max:50',
            'has_dormitory'      => 'nullable|boolean',
            'dormitory_required' => 'nullable|boolean',
            'transcript_score_min' => 'nullable|numeric|min:0|max:10',
            'accepts_continuing_education' => 'nullable|boolean',
            'age_min'            => 'nullable|integer|min:0|max:100',
            'age_max'            => 'nullable|integer|min:0|max:100|gte:age_min',
            'language_requirement' => 'nullable|string|max:255',
            'tuition_amount_min' => 'nullable|numeric|min:0|max:9999999999.99',
            'tuition_amount_max' => 'nullable|numeric|min:0|max:9999999999.99|gte:tuition_amount_min',
            'dormitory_fee_amount' => 'nullable|numeric|min:0|max:9999999999.99',
            'dormitory_required_months' => 'nullable|integer|min:0|max:120',
            'status'             => 'required|in:active,paused,stopped',
            'notes'              => 'nullable|string',
            'student_submission_notes' => 'nullable|string',
            ...$this->policyValidationRules(),
        ]);

        $validated['has_dormitory']      = $request->boolean('has_dormitory');
        $validated['dormitory_required'] = $request->boolean('dormitory_required');
        $validated['accepts_continuing_education'] = $request->boolean('accepts_continuing_education');
        $partnerPayload = $this->stripPolicyInputs($validated);

        DB::transaction(function () use ($educationPartner, $partnerPayload, $request) {
            $educationPartner->update($partnerPayload);
            $this->syncFinancialPolicies($educationPartner, $request);

            $tuitionAmounts = $educationPartner->financialPolicies()
                ->where('policy_group', 'tuition')
                ->whereNotNull('amount')
                ->pluck('amount')
                ->map(fn($v) => (float) $v);

            if ($tuitionAmounts->isNotEmpty()) {
                $educationPartner->update([
                    'tuition_amount_min' => $tuitionAmounts->min(),
                    'tuition_amount_max' => $tuitionAmounts->max(),
                ]);
            } else {
                $educationPartner->update([
                    'tuition_amount_min' => null,
                    'tuition_amount_max' => null,
                ]);
            }

            $dormitoryAmounts = $educationPartner->financialPolicies()
                ->where('policy_group', 'dormitory')
                ->whereNotNull('amount')
                ->pluck('amount')
                ->map(fn($v) => (float) $v);

            $firstDormitory = $educationPartner->financialPolicies()
                ->where('policy_group', 'dormitory')
                ->first();

            $educationPartner->update([
                'dormitory_fee_amount' => $dormitoryAmounts->isNotEmpty() ? $dormitoryAmounts->min() : null,
                'dormitory_required_months' => $firstDormitory ? $firstDormitory->mandatory_months : null,
            ]);
        });

        return redirect()->route('admin.education-partners.index')
                         ->with('success', 'Cập nhật đối tác thành công.');
    }

    public function dashboard(Request $request, EducationPartner $educationPartner)
    {
        $this->authorize('view_education_partners');

        $fromDate = $request->filled('from')
            ? \Carbon\Carbon::parse($request->input('from'))->startOfDay()
            : now()->subMonths(6)->startOfDay();
        $toDate = $request->filled('to')
            ? \Carbon\Carbon::parse($request->input('to'))->endOfDay()
            : now()->endOfDay();
        if ($fromDate->gt($toDate)) {
            [$fromDate, $toDate] = [$toDate->copy()->startOfDay(), $fromDate->copy()->endOfDay()];
        }

        $profiles = StudentProfile::query()
            ->whereIn('profile_type', [StudentProfile::PROFILE_TYPE_PROCESSING, StudentProfile::PROFILE_TYPE_EXPORT])
            ->where('education_partner_id', $educationPartner->id)
            ->whereBetween('created_at', [$fromDate, $toDate]);

        $total = (clone $profiles)->count();
        $flown = (clone $profiles)->where('status', 'Đã xuất cảnh và lưu hồ sơ')->count();
        $failed = (clone $profiles)->where(function ($q) {
            $q->where('status', 'like', 'Trượt%')
                ->orWhere('status', 'Đã phát sinh, rút hồ sơ');
        })->count();
        $inProgress = max(0, $total - $flown - $failed);
        $unprocessed = (clone $profiles)
            ->where('stage', 'input')
            ->where('status', 'Đang hướng dẫn hồ sơ đầu vào')
            ->count();

        $passRate = ($flown + $failed) > 0
            ? round(($flown / ($flown + $failed)) * 100, 2)
            : 0;

        $history = (clone $profiles)
            ->selectRaw("DATE_FORMAT(created_at, '%Y-%m') as period, COUNT(*) as total")
            ->groupBy('period')
            ->orderBy('period')
            ->get();

        $statusBreakdown = (clone $profiles)
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->orderByDesc('total')
            ->get();

        $stageBreakdown = (clone $profiles)
            ->selectRaw('stage, COUNT(*) as total')
            ->groupBy('stage')
            ->orderByDesc('total')
            ->get();

        $stageLabelMap = collect(StudentProcessingStage::options())->pluck('label', 'value')->all();

        $stageBreakdown = $stageBreakdown->map(function ($row) use ($stageLabelMap) {
                $stageValue = $row->stage;
                if ($stageValue instanceof StudentProcessingStage) {
                    $stageValue = $stageValue->value;
                }

                $stageValue = (string) $stageValue;

                return (object) [
                    'stage' => $stageValue,
                    'label' => $stageLabelMap[$stageValue] ?? strtoupper($stageValue),
                    'total' => $row->total,
                ];
            });

        return view('admin.education_partners.dashboard', [
            'partner' => $educationPartner,
            'fromDate' => $fromDate,
            'toDate' => $toDate,
            'total' => $total,
            'flown' => $flown,
            'failed' => $failed,
            'inProgress' => $inProgress,
            'unprocessed' => $unprocessed,
            'passRate' => $passRate,
            'history' => $history,
            'statusBreakdown' => $statusBreakdown,
            'stageBreakdown' => $stageBreakdown,
        ]);
    }

    protected function buildFilterQuery(Request $request)
    {
        $search  = $request->input('search');
        $status  = $request->input('status');
        $country = $request->input('country');
        $city = $request->input('city');
        $transcriptMin = $request->input('transcript_score_min');
        $tuitionMax = $request->input('tuition_max');
        $acceptsGdtx = $request->input('accepts_gdtx');
        $ageFrom = $request->input('age_from');
        $ageTo = $request->input('age_to');
        $languageLevel = $request->input('language_level');

        $query = EducationPartner::query();

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name_vi', 'like', "%{$search}%")
                  ->orWhere('name_en', 'like', "%{$search}%")
                  ->orWhere('name_official', 'like', "%{$search}%")
                  ->orWhere('country', 'like', "%{$search}%")
                  ->orWhere('city', 'like', "%{$search}%");
            });
        }

        if ($status) {
            $query->where('status', $status);
        }

        if ($country) {
            $query->where('country', 'like', "%{$country}%");
        }

        if ($city) {
            $query->where('city', 'like', "%{$city}%");
        }

        if ($transcriptMin !== null && $transcriptMin !== '') {
            $query->where(function ($q) use ($transcriptMin) {
                $q->whereNull('transcript_score_min')
                    ->orWhere('transcript_score_min', '>=', (float) $transcriptMin);
            });
        }

        if ($tuitionMax !== null && $tuitionMax !== '') {
            $query->where(function ($q) use ($tuitionMax) {
                $q->whereNotNull('tuition_amount_min')
                    ->where('tuition_amount_min', '<=', (float) $tuitionMax)
                    ->orWhereHas('financialPolicies', function ($policyQ) use ($tuitionMax) {
                        $policyQ->where('policy_group', 'tuition')
                            ->whereNotNull('amount')
                            ->where('amount', '<=', (float) $tuitionMax);
                    });
            });
        }

        if ($acceptsGdtx !== null && $acceptsGdtx !== '') {
            $query->where('accepts_continuing_education', (int) $acceptsGdtx === 1);
        }

        if ($ageFrom !== null && $ageFrom !== '') {
            $query->where(function ($q) use ($ageFrom) {
                $q->whereNull('age_min')
                    ->orWhere('age_min', '<=', (int) $ageFrom);
            });
        }

        if ($ageTo !== null && $ageTo !== '') {
            $query->where(function ($q) use ($ageTo) {
                $q->whereNull('age_max')
                    ->orWhere('age_max', '>=', (int) $ageTo);
            });
        }

        if ($languageLevel) {
            $query->where('language_requirement', 'like', "%{$languageLevel}%");
        }

        return $query;
    }

    public function bulkDestroy(Request $request)
    {
        return $this->performBulkDelete($request, $this->buildFilterQuery($request), 'delete_education_partners');
    }

    public function destroy(EducationPartner $educationPartner)
    {
        $this->authorize('delete_education_partners');

        $educationPartner->delete();

        return redirect()->route('admin.education-partners.index')
                         ->with('success', 'Xóa đối tác thành công.');
    }
}
