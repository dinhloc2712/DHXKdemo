<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EducationAdmission;
use App\Models\EducationPartner;
use App\Models\StudentProfile;
use Illuminate\Http\Request;
use App\Traits\BulkActions;

class EducationAdmissionController extends Controller
{
    use BulkActions;

    public function index(Request $request)
    {
        $this->authorize('view_education_admissions');

        $search  = $request->input('search');
        $status  = $request->input('quota_status');
        $market  = $request->input('market');
        $year    = $request->input('intake_year');
        $month   = $request->input('intake_month');

        $query = EducationAdmission::query()
            ->withCount([
                'studentProfiles as processing_profiles_count' => fn($q) => $q->whereIn('profile_type', [StudentProfile::PROFILE_TYPE_PROCESSING, StudentProfile::PROFILE_TYPE_EXPORT]),
            ])
            ->latest();

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('program_type', 'like', "%{$search}%")
                  ->orWhere('language_requirement', 'like', "%{$search}%")
                  ->orWhere('education_level', 'like', "%{$search}%")
                  ->orWhere('market', 'like', "%{$search}%");
            });
        }

        if ($status) {
            $query->where('quota_status', $status);
        }

        if ($market) {
            $query->where('market', $market);
        }

        if ($year) {
            $query->where('intake_year', (int) $year);
        }

        if ($month) {
            $query->where('intake_month', (int) $month);
        }

        $perPage    = $request->get('per_page', 20);
        $admissions = $query->paginate($perPage);
        $admissions->appends($request->query());

        $markets = StudentProfile::getUniqueMarkets();

        $years = EducationAdmission::query()
            ->whereNotNull('intake_year')
            ->distinct()
            ->orderByDesc('intake_year')
            ->pluck('intake_year');

        return view('admin.education_admissions.index', compact('admissions', 'markets', 'years'));
    }

    public function create()
    {
        $this->authorize('create_education_admissions');
        $markets = StudentProfile::getUniqueMarkets();
        return view('admin.education_admissions.create', compact('markets'));
    }

    public function store(Request $request)
    {
        $this->authorize('create_education_admissions');

        $validated = $request->validate([
            'market'               => 'nullable|string|max:255',
            'program_type'         => 'required|string|max:255',
            'intake_month'         => 'nullable|integer|min:1|max:12',
            'intake_year'          => 'nullable|integer|min:2020|max:2040',
            'quota_status'         => 'required|in:open,closed',
            'application_deadline' => 'nullable|date',
            'coe_visa_timeline'    => 'nullable|string|max:255',
            'age_requirement'      => 'nullable|string|max:255',
            'education_level'      => 'nullable|string|max:255',
            'language_requirement' => 'nullable|string|max:255',
            'gap_time_allowed'     => 'nullable|string|max:255',
            'financial_requirement'=> 'nullable|string|max:255',
            'priority_regions'     => 'nullable|string',
            'notes'                => 'nullable|string',
        ]);

        EducationAdmission::create($validated);

        return redirect()
            ->route('admin.admissions.index')
            ->with('success', 'Thêm đợt tuyển sinh thành công.');
    }

    public function edit(EducationAdmission $admission)
    {
        $this->authorize('update_education_admissions');
        $markets = StudentProfile::getUniqueMarkets();
        return view('admin.education_admissions.edit', compact('admission', 'markets'));
    }

    public function update(Request $request, EducationAdmission $admission)
    {
        $this->authorize('update_education_admissions');

        $validated = $request->validate([
            'market'               => 'nullable|string|max:255',
            'program_type'         => 'required|string|max:255',
            'intake_month'         => 'nullable|integer|min:1|max:12',
            'intake_year'          => 'nullable|integer|min:2020|max:2040',
            'quota_status'         => 'required|in:open,closed',
            'application_deadline' => 'nullable|date',
            'coe_visa_timeline'    => 'nullable|string|max:255',
            'age_requirement'      => 'nullable|string|max:255',
            'education_level'      => 'nullable|string|max:255',
            'language_requirement' => 'nullable|string|max:255',
            'gap_time_allowed'     => 'nullable|string|max:255',
            'financial_requirement'=> 'nullable|string|max:255',
            'priority_regions'     => 'nullable|string',
            'notes'                => 'nullable|string',
        ]);

        $admission->update($validated);

        return redirect()
            ->route('admin.admissions.index')
            ->with('success', 'Cập nhật đợt tuyển sinh thành công.');
    }

    public function destroy(EducationAdmission $admission)
    {
        $this->authorize('delete_education_admissions');

        $admission->delete();

        return redirect()
            ->route('admin.admissions.index')
            ->with('success', 'Xóa đợt tuyển sinh thành công.');
    }

    protected function buildFilterQuery(Request $request)
    {
        $search  = $request->input('search');
        $status  = $request->input('quota_status');
        $market  = $request->input('market');
        $year    = $request->input('intake_year');
        $month   = $request->input('intake_month');

        $query = EducationAdmission::query()
            ->withCount([
                'studentProfiles as processing_profiles_count' => fn($q) => $q->whereIn('profile_type', [StudentProfile::PROFILE_TYPE_PROCESSING, StudentProfile::PROFILE_TYPE_EXPORT]),
            ]);

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('program_type', 'like', "%{$search}%")
                  ->orWhere('language_requirement', 'like', "%{$search}%")
                  ->orWhere('education_level', 'like', "%{$search}%")
                  ->orWhere('market', 'like', "%{$search}%");
            });
        }

        if ($status) {
            $query->where('quota_status', $status);
        }

        if ($market) {
            $query->where('market', $market);
        }

        if ($year) {
            $query->where('intake_year', (int) $year);
        }

        if ($month) {
            $query->where('intake_month', (int) $month);
        }

        return $query;
    }

    public function bulkDestroy(Request $request)
    {
        return $this->performBulkDelete($request, $this->buildFilterQuery($request), 'delete_education_admissions');
    }

    public function dossiers(Request $request, EducationAdmission $admission)
    {
        $this->authorize('view_student_processing');

        $query = $admission->studentProfiles()
            ->with(['processor:id,name'])
            ->whereIn('profile_type', [StudentProfile::PROFILE_TYPE_PROCESSING, StudentProfile::PROFILE_TYPE_EXPORT])
            ->latest('updated_at');

        if ($request->filled('status')) {
            $query->where('status', $request->string('status')->toString());
        }

        if ($request->filled('search')) {
            $search = trim((string) $request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                    ->orWhere('student_code', 'like', "%{$search}%")
                    ->orWhere('student_phone', 'like', "%{$search}%");
            });
        }

        $students = $query->paginate((int) $request->input('per_page', 20))->withQueryString();

        return view('admin.education_admissions.dossiers', [
            'admission' => $admission,
            'students' => $students,
        ]);
    }
}
