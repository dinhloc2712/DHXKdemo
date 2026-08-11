<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StudentProfile;
use App\Models\Worker;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class BusinessResultController extends Controller
{
    public function abroad(Request $request)
    {
        $hasAllPermission = auth()->user()->can('view_all_business_results');

        // Date filter
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        $query = StudentProfile::query()
            ->with(['consultant', 'fees' => function ($q) {
                $q->where('type', 'commission')->select('id', 'student_id', 'amount', 'currency');
            }]);

        if (!$hasAllPermission) {
            $query->where('consultant_id', auth()->id());
        } elseif ($request->filled('staff_id')) {
            $query->where('consultant_id', $request->staff_id);
        }

        if ($startDate) {
            $query->whereDate('registration_date', '>=', $startDate);
        }
        if ($endDate) {
            $query->whereDate('registration_date', '<=', $endDate);
        }

        $allProfiles = $query->get();

        // Separate profiles
        $consultantProfiles = $allProfiles->filter(function($p) {
            $consultantName = trim($p->consultant->name ?? '');
            $source = trim($p->source ?? '');
            if ($consultantName !== '') {
                return $source === '' || strcasecmp($consultantName, $source) === 0;
            }
            return false;
        });

        $sourceProfiles = $allProfiles->filter(function($p) {
            $consultantName = trim($p->consultant->name ?? '');
            $source = trim($p->source ?? '');
            if ($consultantName === '') {
                return true;
            }
            return $source !== '' && strcasecmp($consultantName, $source) !== 0;
        });

        $profileTypes = StudentProfile::getProfileTypesMetadata();

        // Process Consultant Tab Data
        $reportDataConsultant = [];
        $consultantGrouped = $consultantProfiles->groupBy('consultant_id');
        
        foreach ($consultantGrouped as $cId => $profiles) {
            if (!$cId) continue;
            $user = $profiles->first()->consultant;
            if (!$user) continue;

            $staffProfiles = $profiles->values();
            $totalCommissions = [];
            foreach ($staffProfiles as $p) {
                $commissions = [];
                foreach ($p->fees as $fee) {
                    $commissions[$fee->currency] = ($commissions[$fee->currency] ?? 0) + $fee->amount;
                    $totalCommissions[$fee->currency] = ($totalCommissions[$fee->currency] ?? 0) + $fee->amount;
                }
                $commissionParts = [];
                foreach ($commissions as $currency => $amt) {
                    $commissionParts[] = number_format($amt, 0, ',', '.') . ' ' . $currency;
                }
                $p->formatted_commission = !empty($commissionParts) ? implode(', ', $commissionParts) : '0 VND';
            }

            $totalCommissionParts = [];
            foreach ($totalCommissions as $currency => $amt) {
                $totalCommissionParts[] = number_format($amt, 0, ',', '.') . ' ' . $currency;
            }
            $formattedTotalCommission = !empty($totalCommissionParts) ? implode(', ', $totalCommissionParts) : '0 VND';

            $row = [
                'staff_id' => $cId,
                'staff_name' => $user->name,
                'types' => [],
                'total' => 0,
                'total_points' => round($profiles->sum('consultant_point'), 2),
                'profiles' => $staffProfiles,
                'formatted_total_commission' => $formattedTotalCommission,
            ];

            foreach (array_keys($profileTypes) as $type) {
                $count = $profiles->where('profile_type', $type)->count();
                $row['types'][$type] = $count;
                $row['total'] += $count;
            }

            $reportDataConsultant[] = $row;
        }

        // Sort Consultant by total descending
        usort($reportDataConsultant, function($a, $b) {
            return $b['total'] <=> $a['total'];
        });

        // Process Source Tab Data
        $reportDataSource = [];
        $sourceGrouped = $sourceProfiles->groupBy(function($p) {
            return trim($p->source ?? '') !== '' ? trim($p->source) : 'Chưa phân loại';
        });

        $sourceIndex = 1;
        foreach ($sourceGrouped as $sourceName => $profiles) {
            $staffProfiles = $profiles->values();
            $totalCommissions = [];
            foreach ($staffProfiles as $p) {
                $commissions = [];
                foreach ($p->fees as $fee) {
                    $commissions[$fee->currency] = ($commissions[$fee->currency] ?? 0) + $fee->amount;
                    $totalCommissions[$fee->currency] = ($totalCommissions[$fee->currency] ?? 0) + $fee->amount;
                }
                $commissionParts = [];
                foreach ($commissions as $currency => $amt) {
                    $commissionParts[] = number_format($amt, 0, ',', '.') . ' ' . $currency;
                }
                $p->formatted_commission = !empty($commissionParts) ? implode(', ', $commissionParts) : '0 VND';
            }

            $totalCommissionParts = [];
            foreach ($totalCommissions as $currency => $amt) {
                $totalCommissionParts[] = number_format($amt, 0, ',', '.') . ' ' . $currency;
            }
            $formattedTotalCommission = !empty($totalCommissionParts) ? implode(', ', $totalCommissionParts) : '0 VND';

            $row = [
                'source_index' => $sourceIndex++,
                'source_name' => $sourceName,
                'types' => [],
                'total' => 0,
                'profiles' => $staffProfiles,
                'formatted_total_commission' => $formattedTotalCommission,
            ];

            foreach (array_keys($profileTypes) as $type) {
                $count = $profiles->where('profile_type', $type)->count();
                $row['types'][$type] = $count;
                $row['total'] += $count;
            }

            $reportDataSource[] = $row;
        }

        // Sort Source by total descending
        usort($reportDataSource, function($a, $b) {
            return $b['total'] <=> $a['total'];
        });

        // Get all active users for filter dropdown if they have view_all_business_results
        $allStaff = [];
        if ($hasAllPermission) {
            $allStaff = User::where('is_active', true)->orderBy('name')->get(['id', 'name']);
        }

        return view('admin.business_results.abroad', compact('reportDataConsultant', 'reportDataSource', 'profileTypes', 'allStaff', 'startDate', 'endDate'));
    }

    public function domestic(Request $request)
    {
        $hasAllPermission = auth()->user()->can('view_all_business_results');

        // Date filter
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        $query = Worker::query()
            ->select('recruiter_id', DB::raw('count(*) as total'))
            ->where('status', 'Đang làm')
            ->whereNotNull('recruiter_id');

        if (!$hasAllPermission) {
            $query->where('recruiter_id', auth()->id());
        } elseif ($request->filled('staff_id')) {
            $query->where('recruiter_id', $request->staff_id);
        }

        if ($startDate) {
            $query->whereDate('onboarding_date', '>=', $startDate);
        }
        if ($endDate) {
            $query->whereDate('onboarding_date', '<=', $endDate);
        }

        $results = $query->groupBy('recruiter_id')->get();

        // Get details of workers for dropdown list
        $detailQuery = Worker::query()
            ->where('status', 'Đang làm')
            ->whereNotNull('recruiter_id')
            ->select('id', 'recruiter_id', 'name', 'phone', 'id_card', 'onboarding_date');

        if (!$hasAllPermission) {
            $detailQuery->where('recruiter_id', auth()->id());
        } elseif ($request->filled('staff_id')) {
            $detailQuery->where('recruiter_id', $request->staff_id);
        }

        if ($startDate) {
            $detailQuery->whereDate('onboarding_date', '>=', $startDate);
        }
        if ($endDate) {
            $detailQuery->whereDate('onboarding_date', '<=', $endDate);
        }

        $allWorkers = $detailQuery->get();

        $recruiterIds = $results->pluck('recruiter_id')->unique();
        $users = User::whereIn('id', $recruiterIds)->get()->keyBy('id');

        $reportData = [];
        foreach ($results as $res) {
            $user = $users->get($res->recruiter_id);
            if (!$user) continue;

            $staffWorkers = $allWorkers->where('recruiter_id', $res->recruiter_id)->values();

            $reportData[] = [
                'staff_id' => $res->recruiter_id,
                'staff_name' => $user->name,
                'total' => $res->total,
                'recruiter_id' => $res->recruiter_id,
                'workers' => $staffWorkers
            ];
        }

        // Sort by total descending
        usort($reportData, function($a, $b) {
            return $b['total'] <=> $a['total'];
        });

        $allStaff = [];
        if ($hasAllPermission) {
            $allStaff = User::where('is_active', true)->orderBy('name')->get(['id', 'name']);
        }

        return view('admin.business_results.domestic', compact('reportData', 'allStaff', 'startDate', 'endDate'));
    }

    public function exportAbroad(Request $request)
    {
        $hasAllPermission = auth()->user()->can('view_all_business_results');

        // Date filter
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        $query = StudentProfile::query()
            ->with(['consultant', 'fees' => function ($q) {
                $q->where('type', 'commission')->select('id', 'student_id', 'amount', 'currency');
            }]);

        if (!$hasAllPermission) {
            $query->where('consultant_id', auth()->id());
        } elseif ($request->filled('staff_id')) {
            $query->where('consultant_id', $request->staff_id);
        }

        if ($startDate) {
            $query->whereDate('registration_date', '>=', $startDate);
        }
        if ($endDate) {
            $query->whereDate('registration_date', '<=', $endDate);
        }

        $allProfiles = $query->get();

        // Separate profiles
        $consultantProfiles = $allProfiles->filter(function($p) {
            $consultantName = trim($p->consultant->name ?? '');
            $source = trim($p->source ?? '');
            if ($consultantName !== '') {
                return $source === '' || strcasecmp($consultantName, $source) === 0;
            }
            return false;
        });

        $sourceProfiles = $allProfiles->filter(function($p) {
            $consultantName = trim($p->consultant->name ?? '');
            $source = trim($p->source ?? '');
            if ($consultantName === '') {
                return true;
            }
            return $source !== '' && strcasecmp($consultantName, $source) !== 0;
        });

        $profileTypes = StudentProfile::getProfileTypesMetadata();

        // Process Consultant Tab Data
        $reportDataConsultant = [];
        $consultantGrouped = $consultantProfiles->groupBy('consultant_id');
        
        foreach ($consultantGrouped as $cId => $profiles) {
            if (!$cId) continue;
            $user = $profiles->first()->consultant;
            if (!$user) continue;

            $staffProfiles = $profiles->values();
            $totalCommissions = [];
            foreach ($staffProfiles as $p) {
                $commissions = [];
                foreach ($p->fees as $fee) {
                    $commissions[$fee->currency] = ($commissions[$fee->currency] ?? 0) + $fee->amount;
                    $totalCommissions[$fee->currency] = ($totalCommissions[$fee->currency] ?? 0) + $fee->amount;
                }
            }

            $totalCommissionParts = [];
            foreach ($totalCommissions as $currency => $amt) {
                $totalCommissionParts[] = number_format($amt, 0, ',', '.') . ' ' . $currency;
            }
            $formattedTotalCommission = !empty($totalCommissionParts) ? implode(', ', $totalCommissionParts) : '0 VND';

            $row = [
                'staff_name' => $user->name,
                'types' => [],
                'total' => 0,
                'total_points' => round($profiles->sum('consultant_point'), 2),
                'formatted_total_commission' => $formattedTotalCommission,
            ];

            foreach (array_keys($profileTypes) as $type) {
                $count = $profiles->where('profile_type', $type)->count();
                $row['types'][$type] = $count;
                $row['total'] += $count;
            }

            $reportDataConsultant[] = $row;
        }

        usort($reportDataConsultant, function($a, $b) {
            return $b['total'] <=> $a['total'];
        });

        // Process Source Tab Data
        $reportDataSource = [];
        $sourceGrouped = $sourceProfiles->groupBy(function($p) {
            return trim($p->source ?? '') !== '' ? trim($p->source) : 'Chưa phân loại';
        });

        $sourceIndex = 1;
        foreach ($sourceGrouped as $sourceName => $profiles) {
            $staffProfiles = $profiles->values();
            $totalCommissions = [];
            foreach ($staffProfiles as $p) {
                $commissions = [];
                foreach ($p->fees as $fee) {
                    $commissions[$fee->currency] = ($commissions[$fee->currency] ?? 0) + $fee->amount;
                    $totalCommissions[$fee->currency] = ($totalCommissions[$fee->currency] ?? 0) + $fee->amount;
                }
            }

            $totalCommissionParts = [];
            foreach ($totalCommissions as $currency => $amt) {
                $totalCommissionParts[] = number_format($amt, 0, ',', '.') . ' ' . $currency;
            }
            $formattedTotalCommission = !empty($totalCommissionParts) ? implode(', ', $totalCommissionParts) : '0 VND';

            $row = [
                'source_name' => $sourceName,
                'types' => [],
                'total' => 0,
                'formatted_total_commission' => $formattedTotalCommission,
            ];

            foreach (array_keys($profileTypes) as $type) {
                $count = $profiles->where('profile_type', $type)->count();
                $row['types'][$type] = $count;
                $row['total'] += $count;
            }

            $reportDataSource[] = $row;
        }

        usort($reportDataSource, function($a, $b) {
            return $b['total'] <=> $a['total'];
        });

        // Generate Excel Spreadsheet
        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $spreadsheet->removeSheetByIndex(0);

        // --- SHEET 1: CÁN BỘ TƯ VẤN ---
        $sheet1 = $spreadsheet->createSheet();
        $sheet1->setTitle('Cán Bộ Tư Vấn');

        // Styles
        $headerStyle1 = [
            'font' => [
                'bold' => true,
                'color' => ['argb' => 'FFFFFFFF'],
            ],
            'fill' => [
                'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                'startColor' => ['argb' => 'FF4E73DF'], // Blue
            ],
            'alignment' => [
                'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
            ]
        ];

        $borderStyle = [
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['argb' => 'FFCCCCCC'],
                ],
            ],
        ];

        // Headers
        $headers1 = ['STT', 'Cán bộ tư vấn'];
        foreach ($profileTypes as $type => $meta) {
            $headers1[] = $meta['label'];
        }
        $headers1[] = 'Tổng hồ sơ';
        $headers1[] = 'Tổng điểm tư vấn';
        $headers1[] = 'Tổng hoa hồng';

        $colChar = 'A';
        foreach ($headers1 as $headerText) {
            $sheet1->setCellValue($colChar . '1', $headerText);
            $sheet1->getColumnDimension($colChar)->setAutoSize(true);
            $colChar++;
        }
        $lastColChar1 = chr(ord($colChar) - 1);
        $sheet1->getStyle('A1:' . $lastColChar1 . '1')->applyFromArray($headerStyle1);
        $sheet1->getRowDimension(1)->setRowHeight(25);

        // Data Row
        $rowNum = 2;
        foreach ($reportDataConsultant as $idx => $row) {
            $sheet1->setCellValue('A' . $rowNum, $idx + 1);
            $sheet1->setCellValue('B' . $rowNum, $row['staff_name']);
            
            $colChar = 'C';
            foreach ($profileTypes as $type => $meta) {
                $sheet1->setCellValue($colChar . $rowNum, $row['types'][$type] ?: '-');
                $sheet1->getStyle($colChar . $rowNum)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
                $colChar++;
            }
            $sheet1->setCellValue($colChar . $rowNum, $row['total']);
            $sheet1->getStyle($colChar . $rowNum)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
            $colChar++;

            $sheet1->setCellValue($colChar . $rowNum, number_format($row['total_points'], 2, ',', '.'));
            $sheet1->getStyle($colChar . $rowNum)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
            $colChar++;
            
            $sheet1->setCellValue($colChar . $rowNum, $row['formatted_total_commission']);
            $sheet1->getStyle($colChar . $rowNum)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
            
            $sheet1->getStyle('A' . $rowNum . ':' . $colChar . $rowNum)->applyFromArray($borderStyle);
            $rowNum++;
        }

        // --- SHEET 2: NGUỒN ĐẦU VÀO ---
        $sheet2 = $spreadsheet->createSheet();
        $sheet2->setTitle('Nguồn Đầu Vào');

        $headerStyle2 = [
            'font' => [
                'bold' => true,
                'color' => ['argb' => 'FFFFFFFF'],
            ],
            'fill' => [
                'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                'startColor' => ['argb' => 'FFF59E0B'], // Orange
            ],
            'alignment' => [
                'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
            ]
        ];

        // Headers
        $headers2 = ['STT', 'Nguồn đầu vào'];
        foreach ($profileTypes as $type => $meta) {
            $headers2[] = $meta['label'];
        }
        $headers2[] = 'Tổng hồ sơ';
        $headers2[] = 'Tổng hoa hồng';

        $colChar = 'A';
        foreach ($headers2 as $headerText) {
            $sheet2->setCellValue($colChar . '1', $headerText);
            $sheet2->getColumnDimension($colChar)->setAutoSize(true);
            $colChar++;
        }
        $lastColChar2 = chr(ord($colChar) - 1);
        $sheet2->getStyle('A1:' . $lastColChar2 . '1')->applyFromArray($headerStyle2);
        $sheet2->getRowDimension(1)->setRowHeight(25);

        // Data Row
        $rowNum = 2;
        foreach ($reportDataSource as $idx => $row) {
            $sheet2->setCellValue('A' . $rowNum, $idx + 1);
            $sheet2->setCellValue('B' . $rowNum, $row['source_name']);
            
            $colChar = 'C';
            foreach ($profileTypes as $type => $meta) {
                $sheet2->setCellValue($colChar . $rowNum, $row['types'][$type] ?: '-');
                $sheet2->getStyle($colChar . $rowNum)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
                $colChar++;
            }
            $sheet2->setCellValue($colChar . $rowNum, $row['total']);
            $sheet2->getStyle($colChar . $rowNum)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
            $colChar++;
            
            $sheet2->setCellValue($colChar . $rowNum, $row['formatted_total_commission']);
            $sheet2->getStyle($colChar . $rowNum)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
            
            $sheet2->getStyle('A' . $rowNum . ':' . $colChar . $rowNum)->applyFromArray($borderStyle);
            $rowNum++;
        }

        $filename = 'Bao_Cao_Tuyen_Dung_Nuoc_Ngoai.xlsx';
        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);

        return response()->streamDownload(function () use ($writer) {
            $writer->save('php://output');
        }, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    public function exportDomestic(Request $request)
    {
        $hasAllPermission = auth()->user()->can('view_all_business_results');

        // Date filter
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        $query = Worker::query()
            ->select('recruiter_id', DB::raw('count(*) as total'))
            ->where('status', 'Đang làm')
            ->whereNotNull('recruiter_id');

        if (!$hasAllPermission) {
            $query->where('recruiter_id', auth()->id());
        } elseif ($request->filled('staff_id')) {
            $query->where('recruiter_id', $request->staff_id);
        }

        if ($startDate) {
            $query->whereDate('onboarding_date', '>=', $startDate);
        }
        if ($endDate) {
            $query->whereDate('onboarding_date', '<=', $endDate);
        }

        $results = $query->groupBy('recruiter_id')->get();

        $recruiterIds = $results->pluck('recruiter_id')->unique();
        $users = User::whereIn('id', $recruiterIds)->get()->keyBy('id');

        $reportData = [];
        foreach ($results as $res) {
            $user = $users->get($res->recruiter_id);
            if (!$user) continue;

            $reportData[] = [
                'staff_name' => $user->name,
                'total' => $res->total,
            ];
        }

        // Sort by total descending
        usort($reportData, function($a, $b) {
            return $b['total'] <=> $a['total'];
        });

        // Generate Excel Spreadsheet
        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Tuyển dụng Vinajob');

        // Header style
        $headerStyle = [
            'font' => [
                'bold' => true,
                'color' => ['argb' => 'FFFFFFFF'],
            ],
            'fill' => [
                'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                'startColor' => ['argb' => 'FF1CC88A'], // Green
            ],
            'alignment' => [
                'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
            ]
        ];

        $borderStyle = [
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['argb' => 'FFCCCCCC'],
                ],
            ],
        ];

        $headers = ['STT', 'Nhân sự tuyển dụng', 'Tổng số lao động'];
        
        $colChar = 'A';
        foreach ($headers as $headerText) {
            $sheet->setCellValue($colChar . '1', $headerText);
            $sheet->getColumnDimension($colChar)->setAutoSize(true);
            $colChar++;
        }
        $sheet->getStyle('A1:C1')->applyFromArray($headerStyle);
        $sheet->getRowDimension(1)->setRowHeight(25);

        $rowNum = 2;
        foreach ($reportData as $idx => $row) {
            $sheet->setCellValue('A' . $rowNum, $idx + 1);
            $sheet->setCellValue('B' . $rowNum, $row['staff_name']);
            $sheet->setCellValue('C' . $rowNum, $row['total']);
            $sheet->getStyle('C' . $rowNum)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

            $sheet->getStyle('A' . $rowNum . ':C' . $rowNum)->applyFromArray($borderStyle);
            $rowNum++;
        }

        $filename = 'Bao_Cao_Tuyen_Dung_Trong_Nuoc.xlsx';
        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);

        return response()->streamDownload(function () use ($writer) {
            $writer->save('php://output');
        }, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }
}
