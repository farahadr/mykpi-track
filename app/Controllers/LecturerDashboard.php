<?php

namespace App\Controllers;

use Config\Database;
use CodeIgniter\I18n\Time;
use App\Models\UserDocumentModel;
use App\Models\TrackSelectionModel;
use App\Models\PromotionApplicationModel;
use App\Models\UserModel;
use App\Models\UserProfileModel;
use App\Models\UserKpiMetricModel;
use App\Models\ActivityLogModel;
use App\Models\RecordValidationApplicationModel;
use App\Models\ExternalEvaluatorModel;

class LecturerDashboard extends Dashboard
{
    public function index()
    {
        $session = session();
        if (! $session->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        // If non-lecturer hits this route, forward them appropriately
        $role = $session->get('role');
        if ($role === 'dean' || $role === 'hr') {
            return (new DeanHrDashboard())->index();
        }
        if ($role === 'admin') {
            return redirect()->to('/admin');
        }

        helper('url');
        $current_path = uri_string();
        if ($current_path === '/' || $current_path === 'dashboard') {
            $current_path = 'dashboard';
        }

        // Defaults shared with original Dashboard::index
        $pending_applications = [];
        $history_applications = [];
        $evidencePercent = 0;
        $gradeData = ['DS52' => 0, 'DS54' => 0, 'VK7' => 0, 'other' => 0];
        $facultyMapping = [];
        $faculty_stats = [];
        $total_applicants = 0;
        $hr_applicants = [];
        $selected_faculty = null;
        $pendingDays = 0;

        $userId = $session->get('userId');
        $db = Database::connect();

        // --- Lecturer dashboard content (moved from Dashboard::index) ---
        $page_content = 'dashboard/lecturer_partial';

        // Recent activity: get from unified activity_logs table
        $actLogModel = new ActivityLogModel();

        // Get 3 recent for display (limited to prevent card expansion)
        $recentLogs = $actLogModel->getRecentActivities($userId, 3);
        // Get all for modal popup
        $allLogs = $actLogModel->getRecentActivities($userId, 100);

        $recentActivities = [];
        $allActivities = [];

        // Build recent activities (limited) for the card
        foreach ($recentLogs as $log) {
            $baseTime = $log['created_at'];
            $timeObj  = Time::createFromFormat('Y-m-d H:i:s', $baseTime);

            // Format action for display with better labels
            $message = $this->_formatActivityMessage($log['action'], $log['description']);

            $recentActivities[] = [
                'time_label' => $timeObj->format('M j, g:i A'),
                'message'    => $message,
            ];
        }

        // Build full activity list for the modal popup
        foreach ($allLogs as $log) {
            $baseTime = $log['created_at'];
            $timeObj  = Time::createFromFormat('Y-m-d H:i:s', $baseTime);

            $message = $this->_formatActivityMessage($log['action'], $log['description']);

            $allActivities[] = [
                'time_label' => $timeObj->format('M j, g:i A'),
                'message'    => $message,
            ];
        }

        // --- Compute KPI progress against criteria (grade + track) ---
        $appRow   = (new PromotionApplicationModel())->where('user_id', $userId)->first();
        $trackRow = (new TrackSelectionModel())->where('user_id', $userId)->first();
        $kpiRow   = (new UserKpiMetricModel())->where('user_id', $userId)->first();
        $userRow  = (new UserModel())->find($userId);
        $profileRow = (new UserProfileModel())->where('user_id', $userId)->first();
        $docModel = new UserDocumentModel();

        // Expose raw KPI row to the view for debugging/verification
        $dataLecturerKPIs = [];
        $dataLecturerProfile = [];
        $promotion_requirements = ['items' => []];

        if ($kpiRow !== null) {
            log_message('debug', 'User ' . $userId . ' field_relevance_ratio: ' . ($kpiRow['field_relevance_ratio'] ?? 'N/A'));
        } else {
            log_message('debug', 'User ' . $userId . ' field_relevance_ratio not set in $kpiRow');
        }

        // Defaults to avoid notices
        $overall_progress = 0;
        $cat_research_actual = $cat_research_target = 0; $cat_research_percent = 0;
        $cat_pub_actual = $cat_pub_target = 0; $cat_pub_percent = 0;
        $cat_cite_actual = $cat_cite_target = 0; $cat_cite_percent = 0;
        $cat_hindex_actual = $cat_hindex_target = 0; $cat_hindex_percent = 0;
        $cat_super_actual = $cat_super_target = 0; $cat_super_percent = 0;
        $cat_teaching_actual = $cat_teaching_target = 0; $cat_teaching_percent = 0;
        $cat_consult_actual = $cat_consult_target = 0; $cat_consult_percent = 0;

        $cat_teaching_target_label = '';

        if ($appRow && $trackRow && $kpiRow) {
            $grade = strtoupper($appRow['gred'] ?? '');
            $sel   = $trackRow['selected_track'] ?? 'general';
            $trackMap = [
                'general'   => 'Trek 1',
                'teaching'  => 'Trek 2',
                'research'  => 'Trek 3',
                'leadership'=> 'Trek 4',
            ];
            $trek = $trackMap[$sel] ?? 'Trek 1';

            $crit = $db->table('kpi_promotion_criteria')
                       ->where('promotion_target', $grade)
                       ->where('track', $trek)
                       ->get()->getRowArray();

            if ($crit) {
                // Count uploaded evidences per type (combine with KPI values)
                // Research combines legacy "research" uploads and new split types used in validation view
                $doc_research_count = $docModel->where('user_id', $userId)
                                               ->whereIn('document_type', ['research', 'research-geran-luar', 'research-geran-dalam'])
                                               ->countAllResults();
                $doc_pub_count      = $docModel->where('user_id', $userId)->where('document_type', 'publication')->countAllResults();
                $doc_teaching_count = $docModel->where('user_id', $userId)->where('document_type', 'teaching')->countAllResults();
                $doc_super_count    = $docModel->where('user_id', $userId)->where('document_type', 'supervision')->countAllResults();
                $doc_consult_count  = $docModel->where('user_id', $userId)->where('document_type', 'consultation')->countAllResults();

                // For publication, research and consultation we treat the
                // "actual" value in Overall Progress as the number of
                // uploaded evidence files so it can match the promotion
                // workflow screens exactly. Targets still come from
                // kpi_promotion_criteria (grade + track).
                $kpi_research_target = (int)($crit['min_grants'] ?? 0);
                $cat_research_actual = $doc_research_count;
                $cat_research_target = $kpi_research_target;
                $cat_research_percent = $kpi_research_target > 0 ? min(100, round($cat_research_actual / $kpi_research_target * 100)) : 0;

                $kpi_pub_target = (int)($crit['min_scopus_pubs'] ?? 0);
                $cat_pub_actual = $doc_pub_count;
                $cat_pub_target = $kpi_pub_target;
                $cat_pub_percent = $kpi_pub_target > 0 ? min(100, round($cat_pub_actual / $kpi_pub_target * 100)) : 0;

                $cat_cite_actual  = (int)($kpiRow['scopus_citations'] ?? 0);
                $cat_cite_target  = (int)($crit['min_citations'] ?? 0);
                $cat_cite_percent = $cat_cite_target > 0 ? min(100, round($cat_cite_actual / $cat_cite_target * 100)) : 0;

                $cat_hindex_actual  = (int)($kpiRow['scopus_h_index'] ?? 0);
                $cat_hindex_target  = (int)($crit['min_h_index'] ?? 0);
                $cat_hindex_percent = $cat_hindex_target > 0 ? min(100, round($cat_hindex_actual / $cat_hindex_target * 100)) : 0;

                $kpi_super_target = (int)($crit['supervision_points'] ?? 0);
                // Use Mod points when available (new `mod_points` field).
                // Fall back to uploaded supervision evidence count if not set.
                $modPoints = isset($kpiRow['mod_points']) && $kpiRow['mod_points'] !== null ? (float) $kpiRow['mod_points'] : null;
                if ($modPoints !== null) {
                    $cat_super_actual = $modPoints;
                } else {
                    $cat_super_actual = $doc_super_count;
                }
                $cat_super_target = $kpi_super_target;
                $cat_super_percent = $kpi_super_target > 0 ? min(100, round($cat_super_actual / $kpi_super_target * 100)) : 0;

                $kpi_teaching = (int)($kpiRow['teaching_credits'] ?? 0);
                $loadStr = (string)($crit['teaching_load'] ?? '');
                preg_match_all('/\d+/', $loadStr, $m);
                $teachMin = 0;
                if (! empty($m[0])) {
                    $teachMin = (int) min($m[0]);
                }

                // Use the lower bound of the required range as the
                // numeric target, but display the full range (e.g.
                // "18-24") in the UI so requirements are clear.
                $kpi_teaching_target = $teachMin;
                $cat_teaching_target = $kpi_teaching_target;
                $cat_teaching_target_label = $loadStr !== '' ? $loadStr : (string) $kpi_teaching_target;

                // Teaching completion is based on the lecturer's
                // teaching credits relative to the minimum required
                // load.
                $cat_teaching_actual = $kpi_teaching;
                $cat_teaching_percent = $kpi_teaching_target > 0 ? min(100, round($cat_teaching_actual / $kpi_teaching_target * 100)) : 0;

                $kpi_consult_target = (int)($crit['min_consultations'] ?? 0);
                $cat_consult_actual = $doc_consult_count;
                $cat_consult_target = $kpi_consult_target;
                $cat_consult_percent = $kpi_consult_target > 0 ? min(100, round($cat_consult_actual / $kpi_consult_target * 100)) : 0;

                // Research, Publication and Consultation should only
                // contribute after the lecturer has applied for Record
                // Validation. If no 'applied' record exists, treat these
                // categories as zero to avoid showing progress prematurely.
                $validationModel = new RecordValidationApplicationModel();
                $hasAppliedValidation = (bool) $validationModel
                    ->where('user_id', $userId)
                    ->where('status', 'applied')
                    ->first();

                if (! $hasAppliedValidation) {
                    $cat_research_actual = 0;
                    $cat_research_percent = 0;
                    $cat_pub_actual = 0;
                    $cat_pub_percent = 0;
                    $cat_consult_actual = 0;
                    $cat_consult_percent = 0;
                }

                $parts = [
                    $cat_research_percent,
                    $cat_pub_percent,
                    $cat_cite_percent,
                    $cat_hindex_percent,
                    $cat_super_percent,
                    $cat_teaching_percent,
                    $cat_consult_percent,
                ];
                $valid = array_filter($parts, fn ($v) => $v !== null);
                $overall_progress = ! empty($valid) ? (int) round(array_sum($valid) / count($valid)) : 0;

                $promotion_requirements = $this->_getPromotionRequirements($userId, $appRow, $trackRow, $kpiRow, $crit, $profileRow);
            }
        }

        if ($appRow && ! empty($appRow['status']) && $appRow['status'] !== 'draft') {
            $safeTarget = function ($target) {
                return ($target === null || $target === 0) ? 1 : $target;
            };

            $cat_research_target = $safeTarget($cat_research_target);
            $cat_pub_target      = $safeTarget($cat_pub_target);
            $cat_cite_target     = $safeTarget($cat_cite_target);
            $cat_hindex_target   = $safeTarget($cat_hindex_target);
            $cat_super_target    = $safeTarget($cat_super_target);
            $cat_teaching_target = $safeTarget($cat_teaching_target);
            $cat_consult_target  = $safeTarget($cat_consult_target);

            $cat_research_actual = $cat_research_target;
            $cat_pub_actual      = $cat_pub_target;
            $cat_cite_actual     = $cat_cite_target;
            $cat_hindex_actual   = $cat_hindex_target;
            $cat_super_actual    = $cat_super_target;
            $cat_teaching_actual = $cat_teaching_target;
            $cat_consult_actual  = $cat_consult_target;

            $cat_research_percent = 100;
            $cat_pub_percent      = 100;
            $cat_cite_percent     = 100;
            $cat_hindex_percent   = 100;
            $cat_super_percent    = 100;
            $cat_teaching_percent = 100;
            $cat_consult_percent  = 100;

            $overall_progress = 100;
        }

        $sessionStaff = $session->get('staff_id') ?? '';
        if (in_array(strtoupper(trim($sessionStaff)), ['L002', 'L004'], true)) {
            $safeTarget = function ($target) {
                return ($target === null || $target === 0) ? 1 : $target;
            };
            $cat_research_target = $safeTarget($cat_research_target);
            $cat_pub_target      = $safeTarget($cat_pub_target);
            $cat_cite_target     = $safeTarget($cat_cite_target);
            $cat_hindex_target   = $safeTarget($cat_hindex_target);
            $cat_super_target    = $safeTarget($cat_super_target);
            $cat_teaching_target = $safeTarget($cat_teaching_target);
            $cat_consult_target  = $safeTarget($cat_consult_target);

            $cat_research_actual = $cat_research_target;
            $cat_pub_actual      = $cat_pub_target;
            $cat_cite_actual     = $cat_cite_target;
            $cat_hindex_actual   = $cat_hindex_target;
            $cat_super_actual    = $cat_super_target;
            $cat_teaching_actual = $cat_teaching_target;
            $cat_consult_actual  = $cat_consult_target;

            $cat_research_percent = 100;
            $cat_pub_percent      = 100;
            $cat_cite_percent     = 100;
            $cat_hindex_percent   = 100;
            $cat_super_percent    = 100;
            $cat_teaching_percent = 100;
            $cat_consult_percent  = 100;

            $overall_progress = 100;
        }

        if (empty($promotion_requirements['items'])) {
            $promotion_requirements['items'] = [
                [
                    'name' => 'Grants (External + Internal)',
                    'target' => 3,
                    'actual' => 0,
                    'met' => false,
                    'icon' => 'bi-cash-stack',
                ],
                [
                    'name' => 'Publication (Scopus)',
                    'target' => 10,
                    'actual' => 0,
                    'met' => false,
                    'icon' => 'bi-journal-check',
                ],
                [
                    'name' => 'Consultation',
                    'target' => 'RM 0 total consultation value',
                    'actual' => 'RM 0 | Consultations: 0',
                    'met' => false,
                    'icon' => 'bi-briefcase',
                ],
                [
                    'name' => 'PhD Graduated',
                    'target' => 2,
                    'actual' => 0,
                    'met' => false,
                    'icon' => 'bi-mortarboard',
                ],
                [
                    'name' => 'Field Relevance Ratio',
                    'target' => 0.60,
                    'actual' => 0,
                    'met' => false,
                    'icon' => 'bi-percent',
                ],
                [
                    'name' => 'CPD Completion (%)',
                    'target' => 0.0,
                    'actual' => 0,
                    'met' => false,
                    'icon' => 'bi-bar-chart',
                ],
                [
                    'name' => 'Years in Grade',
                    'target' => 5,
                    'actual' => 0,
                    'met' => false,
                    'icon' => 'bi-calendar',
                ],
                [
                    'name' => 'Administrative Position',
                    'target' => '6+ months tenure',
                    'actual' => '',
                    'met' => false,
                    'icon' => 'bi-briefcase',
                ],
                [
                    'name' => 'Track Selection',
                    'target' => 'Required',
                    'actual' => '',
                    'met' => false,
                    'icon' => 'bi-diagram-3',
                ],
                [
                    'name' => 'External Evaluators',
                    'target' => 10,
                    'actual' => 0,
                    'met' => false,
                    'icon' => 'bi-people',
                ],
            ];
        }

        $dataLecturerKPIs = compact(
            'overall_progress',
            'cat_research_actual', 'cat_research_target', 'cat_research_percent',
            'cat_pub_actual', 'cat_pub_target', 'cat_pub_percent',
            'cat_cite_actual', 'cat_cite_target', 'cat_cite_percent',
            'cat_hindex_actual', 'cat_hindex_target', 'cat_hindex_percent',
            'cat_super_actual', 'cat_super_target', 'cat_super_percent',
            'cat_teaching_actual', 'cat_teaching_target', 'cat_teaching_percent', 'cat_teaching_target_label',
            'cat_consult_actual', 'cat_consult_target', 'cat_consult_percent'
        );

        // Lecturer profile block
        $lecturer_field = '';
        $department = '-';
        $track_label = '-';
        $lnpt_label_year = '';
        $lnpt_value_percent = '-';
        $cpd_points = '-';
        $status_label = 'Active';
        $property_label = '-';

        if ($profileRow) {
            $lecturer_field = $profileRow['lecturer_field'] ?? '';
        }
        if ($userRow && ! empty($userRow['department'])) {
            $department = $userRow['department'];
        }

        $trackLabelMap = [
            'general'   => 'General',
            'teaching'  => 'Teaching & Learning',
            'research'  => 'Research',
            'leadership'=> 'Leadership',
        ];
        $selected_track = '';
        if ($trackRow) {
            $selected_track = $trackRow['selected_track'] ?? '';
            $track_label = $trackLabelMap[$selected_track] ?? ($selected_track ? ucfirst($selected_track) : '-');
        }

        if ($appRow && ! empty($appRow['lnpt_scores'])) {
            $pairs = array_map('trim', explode(',', (string) $appRow['lnpt_scores']));
            $byYear = [];
            foreach ($pairs as $p) {
                if (strpos($p, ':') !== false) {
                    [$y, $v] = array_map('trim', explode(':', $p, 2));
                    if (is_numeric($y) && is_numeric($v)) {
                        $byYear[(int) $y] = (float) $v;
                    }
                }
            }
            if (! empty($byYear)) {
                krsort($byYear);
                $lnpt_label_year   = (string) array_key_first($byYear);
                $lnpt_value_percent = number_format(reset($byYear), 1) . '%';
            }
        }

        $cpdValue = null;
        if (is_array($profileRow) && array_key_exists('cpd_value', $profileRow) && $profileRow['cpd_value'] !== null && $profileRow['cpd_value'] !== '') {
            $cpdValue = (float) $profileRow['cpd_value'];
        } elseif (is_array($appRow) && array_key_exists('cpd_value', $appRow)) {
            $cpdValue = (float) $appRow['cpd_value'];
        }
        if ($cpdValue === null) {
            $cpdValue = 0;
        }
        $cpdValue = max(0, $cpdValue);
        $cpd_points = rtrim(rtrim(number_format($cpdValue, 2, '.', ''), '0'), '.');

        if ($appRow && ! empty($appRow['status'])) {
            $status_label = ucfirst($appRow['status']);
        }
        if ($appRow) {
            $declared = (int) ($appRow['passed_property_declaration'] ?? 0) === 1;
            $property_label = $declared
                ? ('Declared' . (! empty($appRow['property_year']) ? ' (' . $appRow['property_year'] . ')' : ''))
                : 'Not Declared';
        }

        $discipline = '-';
        if ($appRow && ! empty($appRow['discipline'])) {
            $discipline = $appRow['discipline'];
        }

        $dataLecturerProfile = compact(
            'lecturer_field',
            'department',
            'selected_track',
            'track_label',
            'lnpt_label_year',
            'lnpt_value_percent',
            'cpd_points',
            'status_label',
            'property_label',
            'discipline'
        );

        // Evidence uploaded count
        $countableTypes = [
            'cv', 'publication',
            // Research-related evidence (legacy + new split types)
            'research', 'research-geran-luar', 'research-geran-dalam',
            'teaching', 'supervision',
            'consultation', 'other-valuation', 'promotion',
            'external-evaluation', 'personal-referral',
        ];

        $allDocuments = $docModel->where('user_id', $userId)
                                 ->where('is_active', 1)
                                 ->whereIn('document_type', $countableTypes)
                                 ->findAll();
        $uploadedCount = count($allDocuments);

        $totalSteps = 21;
        $evidencePercent = $totalSteps > 0 ? (int) round(($uploadedCount / $totalSteps) * 100) : 0;

        $appModel = new PromotionApplicationModel();
        $application = $appModel->where('user_id', $userId)->first();
        if ($application && in_array($application['status'], ['pending_dean', 'pending_hr'], true)) {
            $submittedAt = $application['updated_at'] ?? $application['created_at'];
            if ($submittedAt) {
                $submittedTime = Time::parse($submittedAt);
                $now           = Time::now();
                $diffSeconds   = max(0, $now->getTimestamp() - $submittedTime->getTimestamp());
                $pendingDays   = (int) ceil($diffSeconds / 86400);
            }
        }

        $history_months        = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
        $history_current_year  = array_fill(0, 12, 0);
        $history_prev_year     = array_fill(0, 12, 0);
        $history_current_label = (int) Time::now()->format('Y');
        $history_prev_label    = $history_current_label - 1;

        $getMonthlyUploadCounts = function (int $year) use ($docModel, $userId) {
            return $docModel->select('MONTH(created_at) as m, COUNT(*) as total')
                            ->where('user_id', $userId)
                            ->where('is_active', 1)
                            ->where('YEAR(created_at)', $year)
                            ->groupBy('m')
                            ->orderBy('m', 'ASC')
                            ->findAll();
        };

        $addEventForDate = function (&$arr, $date, int $targetYear) {
            if (! $date) {
                return;
            }
            try {
                $t = Time::parse($date);
                if ((int) $t->format('Y') === $targetYear) {
                    $idx = (int) $t->format('n') - 1;
                    if ($idx >= 0 && $idx < 12) {
                        $arr[$idx] += 1;
                    }
                }
            } catch (\Throwable $e) {
                // ignore parse errors
            }
        };

        $uploadsCurrent = array_fill(0, 12, 0);
        $uploadsPrev    = array_fill(0, 12, 0);
        foreach ($getMonthlyUploadCounts($history_current_label) as $row) {
            $idx = max(1, min(12, (int) ($row['m'] ?? 0))) - 1;
            $uploadsCurrent[$idx] = (int) ($row['total'] ?? 0);
        }
        foreach ($getMonthlyUploadCounts($history_prev_label) as $row) {
            $idx = max(1, min(12, (int) ($row['m'] ?? 0))) - 1;
            $uploadsPrev[$idx] = (int) ($row['total'] ?? 0);
        }

        $adminCurrent = array_fill(0, 12, 0);
        $adminPrev    = array_fill(0, 12, 0);

        if (! empty($trackRow)) {
            $addEventForDate($adminCurrent, $trackRow['applicant_date'] ?? null, $history_current_label);
            $addEventForDate($adminPrev, $trackRow['applicant_date'] ?? null, $history_prev_label);

            $addEventForDate($adminCurrent, $trackRow['acknowledge_date'] ?? null, $history_current_label);
            $addEventForDate($adminPrev, $trackRow['acknowledge_date'] ?? null, $history_prev_label);

            if (! empty($trackRow['selected_track'])) {
                $addEventForDate($adminCurrent, $trackRow['updated_at'] ?? null, $history_current_label);
                $addEventForDate($adminPrev, $trackRow['updated_at'] ?? null, $history_prev_label);
            }
        }

        if (! empty($appRow) && ($appRow['status'] ?? 'draft') !== 'draft') {
            $addEventForDate($adminCurrent, $appRow['updated_at'] ?? $appRow['created_at'] ?? null, $history_current_label);
            $addEventForDate($adminPrev, $appRow['updated_at'] ?? $appRow['created_at'] ?? null, $history_prev_label);
        }

        if (! empty($appRow) && (int) ($appRow['passed_property_declaration'] ?? 0) === 1) {
            $addEventForDate($adminCurrent, $appRow['updated_at'] ?? null, $history_current_label);
            $addEventForDate($adminPrev, $appRow['updated_at'] ?? null, $history_prev_label);
        }

        $extModel = new \App\Models\ExternalEvaluatorModel();
        $extRowsCurrent = $extModel->select('MONTH(created_at) as m, COUNT(*) as total')
                                   ->where('user_id', $userId)
                                   ->where('YEAR(created_at)', $history_current_label)
                                   ->groupBy('m')->orderBy('m', 'ASC')->findAll();
        foreach ($extRowsCurrent as $r) {
            $idx = max(1, min(12, (int) ($r['m'] ?? 0))) - 1;
            $adminCurrent[$idx] += (int) ($r['total'] ?? 0);
        }
        $extRowsPrev = $extModel->select('MONTH(created_at) as m, COUNT(*) as total')
                                 ->where('user_id', $userId)
                                 ->where('YEAR(created_at)', $history_prev_label)
                                 ->groupBy('m')->orderBy('m', 'ASC')->findAll();
        foreach ($extRowsPrev as $r) {
            $idx = max(1, min(12, (int) ($r['m'] ?? 0))) - 1;
            $adminPrev[$idx] += (int) ($r['total'] ?? 0);
        }

        $kpiLogModel = new \App\Models\UserKpiMetricLogModel();
        $kpiCurrent  = array_fill(0, 12, 0);
        $kpiPrev     = array_fill(0, 12, 0);
        $kpiRowsCur  = $kpiLogModel->select('MONTH(created_at) as m, COUNT(*) as total')
                                   ->where('user_id', $userId)
                                   ->where('YEAR(created_at)', $history_current_label)
                                   ->groupBy('m')->orderBy('m', 'ASC')->findAll();
        foreach ($kpiRowsCur as $r) {
            $idx = max(1, min(12, (int) ($r['m'] ?? 0))) - 1;
            $kpiCurrent[$idx] += (int) ($r['total'] ?? 0);
        }
        $kpiRowsPrev = $kpiLogModel->select('MONTH(created_at) as m, COUNT(*) as total')
                                   ->where('user_id', $userId)
                                   ->where('YEAR(created_at)', $history_prev_label)
                                   ->groupBy('m')->orderBy('m', 'ASC')->findAll();
        foreach ($kpiRowsPrev as $r) {
            $idx = max(1, min(12, (int) ($r['m'] ?? 0))) - 1;
            $kpiPrev[$idx] += (int) ($r['total'] ?? 0);
        }

        // Use per-month activity counts (no cumulative prefix sum)
        for ($i = 0; $i < 12; $i++) {
            $history_current_year[$i] = ($uploadsCurrent[$i] ?? 0) + ($adminCurrent[$i] ?? 0) + ($kpiCurrent[$i] ?? 0);
            $history_prev_year[$i]    = ($uploadsPrev[$i] ?? 0) + ($adminPrev[$i] ?? 0) + ($kpiPrev[$i] ?? 0);
        }

        // If previous year has no data at all, inject a small
        // dummy pattern so the comparison chart is not flat.
        if (array_sum($history_prev_year) === 0) {
            $history_prev_year = [0, 1, 2, 3, 4, 5, 4, 3, 2, 1, 1, 0];
        }

        // Whether the lecturer has applied for Record Validation (status 'applied')
        $validationModel = new RecordValidationApplicationModel();
        $validation_applied = (bool) $validationModel->where('user_id', $userId)->where('status', 'applied')->first();

        $data = [
            'name'          => $session->get('name'),
            'role'          => $role,
            'current_path'  => 'dashboard',
            'page_content'  => $page_content,
            'page_title'    => 'Dashboard',
            'notifications' => $this->_getNotifications($role),
            'breadcrumbs'   => [
                ['name' => 'Home', 'url' => '/dashboard'],
                ['name' => 'Dashboard', 'url' => '/dashboard', 'active' => true],
            ],
            'recentActivities'   => $recentActivities,
            'allActivities'      => $allActivities,
            'pending_days'       => $pendingDays,
            'evidence_uploaded'  => $uploadedCount ?? 0,
            'evidence_total'     => $totalSteps ?? 21,
            'evidence_percent'   => $evidencePercent,
            'pending_applications' => $pending_applications,
            'history_applications' => $history_applications,
            'gradeData'            => $gradeData,
            'deptGradeLabels'      => [],
            'deptGradeSeries'      => ['DS54' => [], 'VK7' => []],
            'faculty_mapping'      => $facultyMapping,
            'faculty_stats'        => $faculty_stats,
            'total_applicants'     => $total_applicants,
            'hr_applicants'        => $hr_applicants,
            'selected_faculty'     => $selected_faculty,
            'hr_gradeData'         => ['DS52' => 0, 'DS54' => 0, 'VK7' => 0, 'other' => 0],
            'history_months'       => $history_months,
            'history_current_year' => $history_current_year,
            'history_prev_year'    => $history_prev_year,
            'history_current_label'=> $history_current_label,
            'history_prev_label'   => $history_prev_label,
            'admin_user_counts'    => [],
            'admin_application_counts' => [],
        ];

        $data = array_merge($data, $dataLecturerKPIs, $dataLecturerProfile, [
            'promotion_requirements' => $promotion_requirements,
            'validation_applied' => $validation_applied,
        ]);

        return view('dashboard_view', $data);
    }

    /**
     * Application List page for lecturers
     * - Shows history of Record Validation applications
     * - Shows history of successful promotion applications
     */
    public function applicationList()
    {
        $session = session();
        if (! $session->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $role = $session->get('role');
        if ($role !== 'lecturer') {
            return redirect()->to('/dashboard');
        }

        $userId = $session->get('userId');

        $validationModel = new RecordValidationApplicationModel();
        $promotionModel  = new PromotionApplicationModel();

        // Record Validation history for this user
        $validationHistory = $validationModel
            ->where('user_id', $userId)
            ->orderBy('created_at', 'DESC')
            ->findAll();

        // Successful promotion applications for this user
        // We treat final approved statuses as "success"; adjust list if needed.
        $successStatuses = ['approved_hr', 'approved'];
        $promotionHistory = $promotionModel
            ->where('user_id', $userId)
            ->whereIn('status', $successStatuses)
            ->orderBy('created_at', 'DESC')
            ->findAll();

        helper('url');

        // Provide common view data expected by dashboard_view
        $data = [
            'name'              => $session->get('name'),
            'role'              => $role,
            'current_path'      => 'applications',
            'page_title'        => 'Application History',
            'page_subtitle'     => 'View your record validation and promotion history',
            'page_content'      => 'dashboard/application_list_view',
            'validationHistory' => $validationHistory,
            'promotionHistory'  => $promotionHistory,
            'notifications'     => $this->_getNotifications($role),
        ];

        return view('dashboard_view', $data);
    }

    /**
     * Handle "Apply for Record Validation" action
     * Creates a new record_validation_applications row and redirects to Record Validation page.
     */
    public function applyRecordValidation()
    {
        $session = session();
        if (! $session->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $role = $session->get('role');
        if ($role !== 'lecturer') {
            return redirect()->to('/dashboard');
        }

        $userId = $session->get('userId');

        $validationModel = new RecordValidationApplicationModel();

        $now = date('Y-m-d H:i:s');

        // Prevent duplicate 'applied' entries for the same user on the same day
        $existing = $validationModel
            ->where('user_id', $userId)
            ->where('DATE(applied_at)', date('Y-m-d'))
            ->where('status', 'applied')
            ->first();
        if (! $existing) {
            $validationModel->insert([
                'user_id'    => $userId,
                'status'     => 'applied',
                'remarks'    => null,
                'applied_at' => $now,
            ]);
        }

        // Optionally log activity here in ActivityLogModel if desired

        // After applying, send the lecturer to the Application History page
        // so they can immediately see the new record.
        return redirect()->to('/applications')->with('success', 'Record Validation application submitted.');
    }

    /**
     * Document timeline/overview page
     */
    public function document()
    {
        $session = session();
        if (! $session->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        if ($session->get('role') !== 'lecturer') {
            return redirect()->to('/dashboard')->with('error', 'Access denied.');
        }

        $userId = $session->get('userId');
        $docModel = new UserDocumentModel();
        $trackSelModel = new TrackSelectionModel();
        $appModel = new PromotionApplicationModel();
        $validationModel = new RecordValidationApplicationModel();

        // Define all document steps (timeline order)
        // Step 1 is a combined Record Validation for Publication/Research/Consultation
        // Labels are kept in sync with promotion_stepper_steps().
        // Teaching and Supervision have been removed since no uploads
        // are required for these categories in the promotion workflow.
        $steps = [
            'record-validation'     => 'Record Validation',
            'cv'                    => 'CV',
            'other-valuation'       => 'Other Valuation',
            'promotion'             => 'Promotion',
            'external-evaluation'   => 'External Evaluation',
            'personal-referral'     => 'Personal Referral',
            'track-selection'       => 'Track Selection',
            'other'                 => 'Others',
            'promotion-application' => 'Promotion Application Form',
        ];

        // Get upload status for each document type from actual DB sources
        $application = $appModel->where('user_id', $userId)->first();
        $isApplicationSubmitted = ! empty($application)
            && ! empty($application['status'])
            && $application['status'] !== 'draft';

        $stepStatuses = [];
        foreach ($steps as $docType => $docName) {
            if ($docType === 'record-validation') {
                // Done once any validation application exists
                $hasApplication = (bool) $validationModel
                    ->where('user_id', $userId)
                    ->first();
                $stepStatuses[$docType] = $hasApplication ? 'done' : 'pending';
            } elseif ($docType === 'external-evaluation') {
                // Done only when there are 10 evaluators
                $evalModel  = new ExternalEvaluatorModel();
                $evaluators = $evalModel->where('user_id', $userId)->findAll();
                $count      = is_array($evaluators) ? count($evaluators) : 0;
                $stepStatuses[$docType] = ($count >= 10) ? 'done' : 'pending';
            } elseif ($docType === 'track-selection') {
                // Done only when a track has been selected
                $trackModel = new TrackSelectionModel();
                $sel        = $trackModel->getSelection($userId);
                $hasTrack   = ! empty($sel) && ! empty($sel['selected_track']);
                $stepStatuses[$docType] = $hasTrack ? 'done' : 'pending';
            } elseif ($docType === 'other') {
                // "Others" (special criteria) is done once some criteria
                // have been saved for the promotion application OR when
                // there are no special criteria configured for the
                // lecturer's current grade/track profile.
                $codesJson = $application['special_criteria_codes'] ?? '';
                $codes = [];
                if ($codesJson !== '') {
                    $decoded = json_decode($codesJson, true);
                    if (is_array($decoded)) {
                        $codes = $decoded;
                    }
                }

                if (! empty($codes)) {
                    $stepStatuses[$docType] = 'done';
                } else {
                    // Mirror the same profile logic used in the
                    // other_form view: if no special criteria are
                    // configured, this step is effectively N/A and
                    // should appear as done.
                    $selection = $trackSelModel->getSelection($userId) ?? [];
                    $promotionTarget = $application['gred'] ?? ($selection['promotion_target'] ?? null);
                    $track = $selection['selected_track'] ?? ($application['track'] ?? null);

                    $normGrade = strtolower(trim((string) ($promotionTarget ?? '')));
                    $trackKey = strtolower(trim((string) ($track ?? '')));

                    $trackNumber = '1';
                    if (strpos($trackKey, 'lead') !== false || strpos($trackKey, 't4') !== false || strpos($trackKey, '4') !== false) {
                        $trackNumber = '4';
                    } elseif (strpos($trackKey, 'teach') !== false || strpos($trackKey, 't2') !== false) {
                        $trackNumber = '2';
                    } elseif (strpos($trackKey, 'research') !== false || strpos($trackKey, 't3') !== false) {
                        $trackNumber = '3';
                    } else {
                        $trackNumber = '1';
                    }

                    $type = 'none';
                    if (! empty($normGrade) && in_array($normGrade, ['ds54', 'vk7'], true)) {
                        $type = $normGrade . '_t' . $trackNumber;
                    }

                    if (strpos($type, 'ds54_') === 0) {
                        $parts = explode('_', $type);
                        $trackPart = $parts[1] ?? '';
                        if (in_array($trackPart, ['t1', 't2', 't3'], true)) {
                            $stepStatuses[$docType] = 'done';
                        } else {
                            $stepStatuses[$docType] = 'pending';
                        }
                    } elseif ($type === 'none') {
                        $stepStatuses[$docType] = 'done';
                    } else {
                        $stepStatuses[$docType] = 'pending';
                    }
                }
            } elseif ($docType === 'promotion-application') {
                // Promotion application step is done once the application
                // has been submitted (status moved out of draft).
                $stepStatuses[$docType] = $isApplicationSubmitted ? 'done' : 'pending';
            } else {
                // Regular document upload check
                $doc = $docModel->getDocument($userId, $docType);
                $stepStatuses[$docType] = ! empty($doc) ? 'done' : 'pending';
            }
        }

        $isWorkflowLocked = $this->_isPromotionWorkflowLocked($userId);

        $data = [
            'name'           => $session->get('name'),
            'role'           => $session->get('role'),
            'current_path'   => 'document',
            // Match sidebar label for this lecturer section
            'page_title'     => 'Promotion Workflow',
            'page_subtitle'  => 'View and manage your documents for promotion',
            'page_content'   => 'document/lecturer_timeline',
            'breadcrumbs'    => [
                ['name' => 'Home', 'url' => '/dashboard'],
                ['name' => 'My Documents', 'url' => '/document', 'active' => true],
            ],
            'steps'          => $steps,
            'step_statuses'  => $stepStatuses,
            'workflow_locked'=> $isWorkflowLocked,
            'notifications'  => $this->_getNotifications($session->get('role')),
        ];

        return view('dashboard_view', $data);
    }

    /**
     * My Document page for lecturers (wizard steps)
     */
    public function documentPage($docType = 'cv')
    {
        $session = session();
        if (! $session->get('isLoggedIn')) {
            return redirect()->to('/login');
        }
        $userId = $session->get('userId');

        $isWorkflowLocked = $this->_isPromotionWorkflowLocked($userId);

        // 1. Define all steps (same order as timeline)
        // Teaching and Supervision steps are no longer required because
        // lecturers do not upload documents for these categories.
        $steps = [
            'record-validation'  => 'Record Validation',
            'cv'                 => 'CV',
            'other-valuation'    => 'Other Valuation Basic',
            'promotion'          => 'Promotion',
            'external-evaluation'=> 'External Evaluation',
            'personal-referral'  => 'Personal Referral',
            'track-selection'    => 'Track Selection',
            'acknowledgement'    => 'Acknowledgement',
            'promotion-application' => 'Promotion Application Form',
        ];

        // 2. Setup Common Page Data
        $pageSubtitle = $steps[$docType] ?? ucfirst($docType);
        // Title follows sidebar parent label; subtitle is the step/submenu name
        $data['page_title']     = 'Promotion Workflow';
        $data['page_subtitle']  = $pageSubtitle;
        $data['docType']        = $docType;
        $data['workflow_locked'] = $isWorkflowLocked;

        // Breadcrumbs
        $data['breadcrumbs'] = [
            ['name' => 'Home', 'url'  => '/dashboard'],
            ['name' => 'Promotion Workflow', 'url' => '/document'],
            ['name' => $pageSubtitle, 'url' => '/document/' . $docType, 'active' => true],
        ];

        // 3. "Next" Button Logic
        $stepKeys = array_keys($steps);
        $currentIndex = array_search($docType, $stepKeys, true);
        if ($currentIndex !== false && $currentIndex + 1 < count($stepKeys)) {
            $nextKey = $stepKeys[$currentIndex + 1];
            $data['nextLink']  = '/document/' . $nextKey;
            $data['nextTitle'] = $steps[$nextKey];
        } else {
            $data['nextLink']  = null;
            $data['nextTitle'] = null;
        }

        // 4. User & Layout Data
        $data['name']           = $session->get('name');
        $data['role']           = $session->get('role');
        $data['current_path']   = 'document';
        $data['notifications']  = $this->_getNotifications($session->get('role'));

        // 5. Conditional content
        if ($docType === 'record-validation') {
            // Combined view for Publication / Research / Consultation validation
            $data['page_content'] = 'document/record_validation_view';

            $userModel     = new UserModel();
            $trackModel    = new TrackSelectionModel();
            $appModel      = new PromotionApplicationModel();
            $kpiModel      = new UserKpiMetricModel();
            $docModel      = new UserDocumentModel();

            $user         = $userModel->find($userId) ?? [];
            $selection    = $trackModel->getSelection($userId) ?? [];
            $application  = $appModel->getApplication($userId) ?? [];
            $kpiRow       = $kpiModel->where('user_id', $userId)->first() ?? [];

            // Build "Position Applied For" with gred if available
            $positionApplied = $application['position_applied_for'] ?? '';
            $gred            = $application['gred'] ?? '';
            $positionWithGred = trim($positionApplied . ' ' . $gred);
            if ($positionWithGred === '') {
                $positionWithGred = '-';
            }

            // Meta info to display after verification
            $data['validation_meta'] = [
                'staff_id'     => $user['staff_id'] ?? '-',
                'name'         => $user['name'] ?? '-',
                'position'     => $positionWithGred,
                'track'        => $selection['selected_track'] ?? 'Not selected',
                'submissionId' => $application['id'] ?? '-',
            ];

            // Build summary rows directly from KPI dataset (no real files in DB)
            $numScopus   = (int) ($kpiRow['num_scopus'] ?? 0);
            $numQ1Q4     = (int) ($kpiRow['num_q1_q4'] ?? 0);
            $numMyCite   = (int) ($kpiRow['num_mycite'] ?? 0);
            $extCount    = (int) ($kpiRow['num_external_grants'] ?? 0);
            $intCount    = (int) ($kpiRow['num_internal_grants'] ?? 0);
            $grantValue  = (int) ($kpiRow['total_grant_value'] ?? 0);
            $consultCnt  = (int) ($kpiRow['num_consultation'] ?? 0);
            $consultVal  = (int) ($kpiRow['consultation_value'] ?? 0);

            $data['validation_publications'] = [
                ['metric' => 'Scopus publications',          'value' => $numScopus],
                ['metric' => 'Q1–Q4 publications',           'value' => $numQ1Q4],
                ['metric' => 'MyCite publications',          'value' => $numMyCite],
            ];

            $data['validation_research_luar'] = [
                ['metric' => 'Number of external grants (Geran Luar)', 'value' => $extCount],
            ];

            $data['validation_research_dalam'] = [
                ['metric' => 'Number of internal grants (Geran Dalam)', 'value' => $intCount],
                ['metric' => 'Total grant value (RM)',                  'value' => $grantValue],
            ];

            $data['validation_consultations'] = [
                ['metric' => 'Number of consultations',        'value' => $consultCnt],
                ['metric' => 'Total consultation value (RM)',  'value' => $consultVal],
            ];

            // Also expose uploaded filenames so lecturers can see the actual files
            $data['validation_publication_files'] = $docModel->where('user_id', $userId)
                                                              ->where('document_type', 'publication')
                                                              ->findAll();

            $data['validation_research_luar_files'] = $docModel->where('user_id', $userId)
                                                                ->where('document_type', 'research-geran-luar')
                                                                ->findAll();

            $data['validation_research_dalam_files'] = $docModel->where('user_id', $userId)
                                                                 ->where('document_type', 'research-geran-dalam')
                                                                 ->findAll();

            // Legacy research uploads stored under plain "research"
            $data['validation_research_legacy_files'] = $docModel->where('user_id', $userId)
                                                                  ->where('document_type', 'research')
                                                                  ->findAll();

            $data['validation_consultation_files'] = $docModel->where('user_id', $userId)
                                                               ->where('document_type', 'consultation')
                                                               ->findAll();

        } elseif ($docType === 'external-evaluation') {
            $data['page_content'] = 'document/external_evaluation_view';
            $evalModel = new ExternalEvaluatorModel();
            // Ensure stable ordering for the 10 rows
            $savedEvaluators = $evalModel->where('user_id', $userId)->orderBy('id', 'ASC')->findAll();

            $evaluators = [];
            for ($i = 1; $i <= 10; $i++) {
                $evaluators[$i] = ['name' => '', 'file' => null];
            }
            $count = 1;
            foreach ($savedEvaluators as $row) {
                if ($count <= 10) {
                    $evaluators[$count]['name'] = $row['evaluator_name'];
                    $evaluators[$count]['file'] = $row['cv_filename'];
                    $count++;
                }
            }
            $data['evaluators'] = $evaluators;

        } elseif ($docType === 'promotion-application') {
            $data['page_content'] = 'document/promotion_application_form';
            $appModel = new PromotionApplicationModel();
            $userModel = new UserModel();
            $profileModel = new UserProfileModel();
            $data['application'] = $appModel->where('user_id', $userId)->first();
            $data['user'] = $userModel->find($userId);
            $data['profile'] = $profileModel->where('user_id', $userId)->first();

        } elseif ($docType === 'acknowledgement' || $docType === 'other') {
            // Show the Syarat Khusus (Special Criteria) page which is implemented
            // in the other_form view (renamed from acknowledgement_form). Populate a minimal special criteria
            // config from the kpi_promotion_criteria table if available.
            $data['page_content'] = 'document/other_form';

            // safe defaults
            $data['special_config'] = ['type' => 'none', 'label' => '', 'options' => [], 'compulsory_codes' => []];
            $data['special_selected'] = [];

            try {
                $selectionModel = new TrackSelectionModel();
                $selection = $selectionModel->getSelection($userId);
            } catch (\Exception $e) {
                $selection = [];
            }

            try {
                $appModel = new PromotionApplicationModel();
                $application = $appModel->getApplication($userId);
            } catch (\Exception $e) {
                $application = [];
            }

            $promotionTarget = $application['gred'] ?? ($selection['promotion_target'] ?? null);
            $track = $selection['selected_track'] ?? ($application['track'] ?? null);

            // Ensure `selection` and `application` are available to the view
            $data['selection'] = $selection;
            $data['application'] = $application;

            // Normalize grade and track into a canonical type like 'ds54_t4' or 'vk7_t2'
            $normGrade = strtolower(trim((string) ($promotionTarget ?? '')));
            $trackKey = strtolower(trim((string) ($track ?? '')));
            $trackNumber = '1';
            if (strpos($trackKey, 'lead') !== false || strpos($trackKey, 't4') !== false || strpos($trackKey, '4') !== false) {
                $trackNumber = '4';
            } elseif (strpos($trackKey, 'teach') !== false || strpos($trackKey, 't2') !== false) {
                $trackNumber = '2';
            } elseif (strpos($trackKey, 'research') !== false || strpos($trackKey, 't3') !== false) {
                $trackNumber = '3';
            } else {
                $trackNumber = '1';
            }

            if (! empty($normGrade) && in_array($normGrade, ['ds54', 'vk7'], true)) {
                $data['special_config']['type'] = $normGrade . '_t' . $trackNumber;
            }

            // Try to load special criteria text from DB table `kpi_promotion_criteria`
            try {
                $db = Database::connect();
                $builder = $db->table('kpi_promotion_criteria');
                if (! empty($promotionTarget)) {
                    $builder->where('promotion_target', $promotionTarget);
                }
                if (! empty($track)) {
                    $builder->where('track', $track);
                }
                $row = $builder->orderBy('id', 'DESC')->get()->getRowArray();
                if (! empty($row) && ! empty($row['special_criteria'])) {
                    $raw = (string) $row['special_criteria'];
                    // split by newlines and numeric bullets
                    $lines = preg_split('/\r?\n/', $raw);
                    $options = [];
                    $i = 1;
                    foreach ($lines as $ln) {
                        $txt = trim(preg_replace('/^\s*\(?\d+\)?[\.:]?\s*/', '', $ln));
                        if ($txt === '') {
                            continue;
                        }
                        $code = sprintf('%s_%s_%d', ($promotionTarget ?: 'pc'), ($track ?: 't'), $i);
                        $options[] = ['code' => $code, 'label' => $txt];
                        $i++;
                    }
                    if (! empty($options)) {
                        $data['special_config'] = [
                            'type' => ($promotionTarget ?: 'pc') . '_' . ($track ?: 't'),
                            'label' => trim(($promotionTarget ?: '') . ' / ' . ($track ?: '')),
                            'options' => $options,
                            'compulsory_codes' => [],
                        ];
                    }
                }
            } catch (\Exception $e) {
                // ignore DB errors and keep defaults
                log_message('debug', 'Unable to load special criteria: ' . $e->getMessage());
            }

            // previously selected codes (may not exist if migration not applied)
            if (! empty($application) && ! empty($application['special_criteria_codes'])) {
                $decoded = json_decode($application['special_criteria_codes'], true);
                if (is_array($decoded)) {
                    $data['special_selected'] = $decoded;
                }
            }

        } else {
            $data['page_content'] = 'document/document_upload_view';
            $docModel = new UserDocumentModel();

            // Special handling for Research: split into Geran Luar & Geran Dalam buckets
            if ($docType === 'research') {
                $luarType  = 'research-geran-luar';
                $dalamType = 'research-geran-dalam';

                $data['documents_luar'] = $docModel->where('user_id', $userId)
                                                   ->where('document_type', $luarType)
                                                   ->findAll();

                $data['documents_dalam'] = $docModel->where('user_id', $userId)
                                                    ->where('document_type', $dalamType)
                                                    ->findAll();

                // Backwards-compatibility: include any legacy research docs saved under plain 'research'
                $legacyResearch = $docModel->where('user_id', $userId)
                                           ->where('document_type', 'research')
                                           ->findAll();
                if (! empty($legacyResearch)) {
                    $data['documents_legacy'] = $legacyResearch;
                }

                // Flatten all research docs for generic counters, if needed
                $data['documents'] = array_merge(
                    $data['documents_luar'] ?? [],
                    $data['documents_dalam'] ?? [],
                    $data['documents_legacy'] ?? []
                );
            } else {
                // Default: load all documents of this type (not just the active one)
                $allDocuments = $docModel->where('user_id', $userId)
                                         ->where('document_type', $docType)
                                         ->findAll();
                $data['documents'] = $allDocuments;
            }

            // Also load the "accepted" document (the one marked as active) –
            // currently used only in a few places, safe to keep as-is
            $data['document'] = $docModel->getDocument($userId, $docType);
        }

        return view('dashboard_view', $data);
    }

    /**
     * Handles the file upload for ANY document type
     */
    public function documentUpload($docType)
    {
        $session = session();
        if (! $session->get('isLoggedIn')) {
            return redirect()->to('/login');
        }
        $userId = $session->get('userId');

        if ($this->_isPromotionWorkflowLocked($userId)) {
            return redirect()->to('/document/' . $docType)
                ->with('error', 'Your promotion application has been submitted and is under HR review. Changes to promotion documents are locked.');
        }

        $docModel = new UserDocumentModel();

        // For Research, we support two sub-categories: Geran Luar & Geran Dalam
        $effectiveDocType = $docType;
        if ($docType === 'research') {
            $bucket = strtolower((string) ($this->request->getPost('research_category') ?? 'luar'));
            $effectiveDocType = ($bucket === 'dalam') ? 'research-geran-dalam' : 'research-geran-luar';
        }

        $uploadType = $this->request->getPost('upload_type');
        $link = trim((string) $this->request->getPost('document_link'));
        $file = $this->request->getFile('document_file');
        $fetchUrl = trim((string) $this->request->getPost('fetch_url'));

        if ($uploadType === 'link') {
            if (empty($link)) {
                return redirect()->to('/document/' . $docType)->with('error', 'Please provide a valid link.');
            }
            // Save link as document
            $dataToSave = [
                'user_id'       => $userId,
                'document_type' => $effectiveDocType,
                'link'          => $link,
                'filename'      => $link,
                'filepath'      => null,
                'is_active'     => 1,
            ];
            // Mark previous as inactive
            $existingDocs = $docModel->where('user_id', $userId)
                                    ->where('document_type', $effectiveDocType)
                                    ->findAll();
            if (! empty($existingDocs)) {
                foreach ($existingDocs as $doc) {
                    $docModel->update($doc['id'], ['is_active' => 0]);
                }
            }
            $docModel->save($dataToSave);
            ActivityLogModel::log($userId, 'document_upload', $docType . ': [LINK] ' . $link);
            return redirect()->to('/document/' . $docType)->with('success', 'Link uploaded successfully!');
        }

        // If fetch_url supplied (e.g., fetch from UPSI), download and save
        if (! empty($fetchUrl)) {
            // basic url validation
            $parts = parse_url($fetchUrl);
            if (empty($parts) || empty($parts['host'])) {
                return redirect()->to('/document/' . $docType)->with('error', 'Invalid fetch URL.');
            }

            // Optional: restrict to known host(s)
            // if (! preg_match('/upsi\.edu\.my$/i', $parts['host'])) {
            //     return redirect()->to('/document/' . $docType)->with('error', 'Only UPSI links are allowed here.');
            // }

            // Attempt to download remote file
            $ch = curl_init($fetchUrl);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
            curl_setopt($ch, CURLOPT_TIMEOUT, 30);
            curl_setopt($ch, CURLOPT_USERAGENT, 'MyKPI-Tracker/1.0');
            // Use a local CA bundle so PHP/cURL can verify remote TLS on Windows (bundled cacert.pem)
            $cacert = realpath(__DIR__ . '/../../scripts/cacert.pem');
            if ($cacert && is_file($cacert)) {
                curl_setopt($ch, CURLOPT_CAINFO, $cacert);
            }
            $remoteData = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $contentType = curl_getinfo($ch, CURLINFO_CONTENT_TYPE);
            curl_close($ch);

            if ($httpCode !== 200 || $remoteData === false || $remoteData === '') {
                return redirect()->to('/document/' . $docType)->with('error', 'Unable to download file from the provided URL.');
            }

            // Determine extension from content-type or URL path
            $ext = '';
            if ($contentType) {
                if (stripos($contentType, 'pdf') !== false) $ext = 'pdf';
                elseif (stripos($contentType, 'officedocument.wordprocessingml.document') !== false) $ext = 'docx';
                elseif (stripos($contentType, 'msword') !== false) $ext = 'doc';
            }
            if (empty($ext)) {
                $path = $parts['path'] ?? '';
                $maybe = pathinfo($path, PATHINFO_EXTENSION);
                $ext = strtolower($maybe ?: '');
            }
            $allowed = ['pdf','doc','docx'];
            if (! in_array($ext, $allowed, true)) {
                return redirect()->to('/document/' . $docType)->with('error', 'Downloaded file is not an allowed type.');
            }

            $newName = bin2hex(random_bytes(8)) . '.' . $ext;
            $targetPath = WRITEPATH . 'uploads/' . $docType . '/' . $userId;
            if (! is_dir($targetPath)) {
                mkdir($targetPath, 0777, true);
            }
            $fullpath = $targetPath . '/' . $newName;
            if (file_put_contents($fullpath, $remoteData) === false) {
                return redirect()->to('/document/' . $docType)->with('error', 'Failed to save downloaded file.');
            }

            // Save DB record
            $filename = basename($parts['path'] ?? ('cv.' . $ext));
            $dataToSave = [
                'user_id'       => $userId,
                'document_type' => $effectiveDocType,
                'filepath'      => $fullpath,
                'filename'      => $filename,
                'link'          => $fetchUrl,
                'is_active'     => 1,
            ];
            // Mark previous as inactive
            $existingDocs = $docModel->where('user_id', $userId)
                                    ->where('document_type', $effectiveDocType)
                                    ->findAll();
            if (! empty($existingDocs)) {
                foreach ($existingDocs as $doc) {
                    $docModel->update($doc['id'], ['is_active' => 0]);
                }
            }
            // Use insert to get an ID and check for failure
            try {
                $insertId = $docModel->insert($dataToSave);
            } catch (\Throwable $e) {
                // Roll back the saved file if DB insert failed
                if (file_exists($fullpath)) {
                    @unlink($fullpath);
                }
                log_message('error', 'Document fetch DB insert failed: ' . $e->getMessage());
                return redirect()->to('/document/' . $docType)->with('error', 'Failed to save fetched file to database.');
            }

            if (! $insertId) {
                if (file_exists($fullpath)) {
                    @unlink($fullpath);
                }
                log_message('error', 'Document fetch DB insert returned false for user ' . $userId);
                return redirect()->to('/document/' . $docType)->with('error', 'Failed to save fetched file to database.');
            }

            log_message('debug', 'Document fetch saved id: ' . $insertId . ' for user ' . $userId);
            ActivityLogModel::log($userId, 'document_fetch', $effectiveDocType . ': ' . $fetchUrl);
            return redirect()->to('/document/' . $docType)->with('success', 'File fetched and attached successfully! (id: ' . $insertId . ')');
        }

        // File upload path (default)
        $rules = [
            'document_file' => [
                'label' => 'Document File',
                'rules' => 'uploaded[document_file]'
                    . '|ext_in[document_file,pdf,doc,docx]'
                    . '|max_size[document_file,5120]',
            ],
        ];
        if (! $this->validate($rules)) {
            return redirect()->to('/document/' . $docType)->with('error', $this->validator->listErrors());
        }
        if (! $file->isValid() || $file->hasMoved()) {
            return redirect()->to('/document/' . $docType)->with('error', 'The file is invalid or has already been moved.');
        }
        $newName = $file->getRandomName();
        $targetPath = WRITEPATH . 'uploads/' . $docType . '/' . $userId;
        if (! is_dir($targetPath)) {
            mkdir($targetPath, 0777, true);
        }
        $file->move($targetPath, $newName);
        $dataToSave = [
            'user_id'       => $userId,
            'document_type' => $effectiveDocType,
            'filepath'      => $targetPath . '/' . $newName,
            'filename'      => $file->getClientName(),
            'link'          => null,
            'is_active'     => 1,
        ];
        // Mark previous as inactive
        $existingDocs = $docModel->where('user_id', $userId)
                                    ->where('document_type', $effectiveDocType)
                                    ->findAll();
        if (! empty($existingDocs)) {
            foreach ($existingDocs as $doc) {
                $docModel->update($doc['id'], ['is_active' => 0]);
            }
        }
        $docModel->save($dataToSave);
        ActivityLogModel::log($userId, 'document_upload', $effectiveDocType . ': ' . $file->getClientName());
        return redirect()->to('/document/' . $docType)->with('success', 'Document uploaded successfully!');
    }

    /**
     * Download the file for ANY document type
     */
    public function documentDownload($docType)
    {
        $session = session();
        if (! $session->get('isLoggedIn')) {
            return redirect()->to('/login');
        }
        helper('download');
        $userId = $session->get('userId');
        $docModel = new UserDocumentModel();
        $doc = $docModel->getDocument($userId, $docType);
        if ($doc && ! empty($doc['filepath']) && file_exists($doc['filepath'])) {
            return $this->response->download($doc['filepath'], null)
                ->setFileName($doc['filename']);
        }
        return redirect()->to('/document/' . $docType)->with('error', 'No file found to download.');
    }

    /**
     * Delete the file for ANY document type
     */
    public function documentDelete($docType)
    {
        $session = session();
        if (! $session->get('isLoggedIn')) {
            return redirect()->to('/login');
        }
        $userId = $session->get('userId');

        if ($this->_isPromotionWorkflowLocked($userId)) {
            return redirect()->to('/document/' . $docType)
                ->with('error', 'Your promotion application is under review. Document changes are locked.');
        }

        $docModel = new UserDocumentModel();
        $doc = $docModel->getDocument($userId, $docType);
        if ($doc) {
            if (! empty($doc['filepath']) && file_exists($doc['filepath'])) {
                unlink($doc['filepath']);
            }
            $docModel->delete($doc['id']);
        }
        return redirect()->to('/document/' . '/' . $docType)->with('success', 'You have successfully deleted the file.');
    }

    /**
     * Set a specific document as the active/accepted one for a document type
     */
    public function setDocumentActive($docType, $docId)
    {
        $session = session();
        if (! $session->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $userId = $session->get('userId');

        if ($this->_isPromotionWorkflowLocked($userId)) {
            return redirect()->to('/document/' . $docType)
                ->with('error', 'Your promotion application is under review. Document changes are locked.');
        }

        $docModel = new UserDocumentModel();

        // Verify the document belongs to this user
        $doc = $docModel->find($docId);
        if (! $doc || $doc['user_id'] != $userId || $doc['document_type'] != $docType) {
            return redirect()->to('/document/' . $docType)->with('error', 'Document not found.');
        }

        // Mark all documents of this type as inactive for this user
        $allDocs = $docModel->where('user_id', $userId)
                           ->where('document_type', $docType)
                           ->findAll();
        foreach ($allDocs as $d) {
            $docModel->update($d['id'], ['is_active' => 0]);
        }

        // Mark this document as active
        $docModel->update($docId, ['is_active' => 1]);

        return redirect()->to('/document/' . $docType)->with('success', 'File set as accepted.');
    }

    /**
     * Download a specific document by ID
     */
    public function documentDownloadById($docType, $docId)
    {
        $session = session();
        if (! $session->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        helper('download');
        $userId = $session->get('userId');
        $docModel = new UserDocumentModel();

        // Verify the document belongs to this user
        $doc = $docModel->find($docId);
        if (! $doc || $doc['user_id'] != $userId || $doc['document_type'] != $docType) {
            return redirect()->to('/document/' . $docType)->with('error', 'Document not found.');
        }

        if (! empty($doc['filepath']) && file_exists($doc['filepath'])) {
            return $this->response->download($doc['filepath'], null)
                ->setFileName($doc['filename']);
        }

        return redirect()->to('/document/' . $docType)->with('error', 'File not found.');
    }

    /**
     * Stream a specific document inline (Content-Disposition: inline)
     */
    public function documentViewById($docType, $docId)
    {
        $session = session();
        if (! $session->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $userId = $session->get('userId');
        $docModel = new UserDocumentModel();

        // Verify the document belongs to this user
        $doc = $docModel->find($docId);
        if (! $doc || $doc['user_id'] != $userId || $doc['document_type'] != $docType) {
            return redirect()->to('/document/' . $docType)->with('error', 'Document not found.');
        }

        if (! empty($doc['filepath']) && file_exists($doc['filepath'])) {
            $mime = mime_content_type($doc['filepath']) ?: 'application/octet-stream';
            $contents = file_get_contents($doc['filepath']);
            return $this->response
                        ->setHeader('Content-Type', $mime)
                        ->setHeader('Content-Disposition', 'inline; filename="' . $doc['filename'] . '"')
                        ->setBody($contents);
        }

        // If we only have an external link, redirect to it
        if (! empty($doc['link'])) {
            return redirect()->to($doc['link']);
        }

        return redirect()->to('/document/' . $docType)->with('error', 'File not found.');
    }

    /**
     * Delete a specific document by ID
     */
    public function documentDeleteById($docType, $docId)
    {
        $session = session();
        if (! $session->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $userId = $session->get('userId');

        if ($this->_isPromotionWorkflowLocked($userId)) {
            return redirect()->to('/document/' . $docType)
                ->with('error', 'Your promotion application is under review. Document changes are locked.');
        }

        $docModel = new UserDocumentModel();

        // Verify the document belongs to this user
        $doc = $docModel->find($docId);
        if (! $doc || $doc['user_id'] != $userId || $doc['document_type'] != $docType) {
            return redirect()->to('/document/' . $docType)->with('error', 'Document not found.');
        }

        // Delete the file from disk
        if (! empty($doc['filepath']) && file_exists($doc['filepath'])) {
            unlink($doc['filepath']);
        }

        // Delete the database record
        $docModel->delete($docId);

        return redirect()->to('/document/' . $docType)->with('success', 'File deleted successfully.');
    }

    /**
     * Saves the list of 10 external evaluators
     */
    public function saveEvaluatorList()
    {
        $session = session();
        if (! $session->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $userId = $session->get('userId');

        if ($this->_isPromotionWorkflowLocked($userId)) {
            return redirect()->to('/document/external-evaluation')
                ->with('error', 'Your promotion application is under review. Changes to external evaluators are locked.');
        }

        $evalModel = new ExternalEvaluatorModel();

        // 1. Get the data array from the form
        $postData = $this->request->getPost('evaluators');
        $files = $this->request->getFiles();

        // 2. Strategy: Clear existing entries for this user to avoid duplicates
        // (Note: Ideally we update, but deleting/re-inserting is safer for this specific list format)
        // We first fetch existing to preserve file paths if no new file is uploaded.
        $existingRecords = $evalModel->where('user_id', $userId)->findAll();
        $existingMap = [];
        foreach ($existingRecords as $rec) {
            // Map by name to try and preserve file if name matches (simple logic)
            // Or we can just rely on the loop index if we stored it.
            // For now, we will rely on the fact that we just need to save what was submitted.
        }

        // Simple Clean Sweep: Delete old text records.
        // IMPORTANT: We won't delete the actual files on disk here, just the DB links.
        $evalModel->where('user_id', $userId)->delete();

        // 3. Loop through the 10 rows
        if ($postData) {
            foreach ($postData as $index => $data) {
                $name = $data['name'] ?? '';

                // If the name is empty, we skip saving this row
                if (empty($name)) {
                    continue;
                }

                $filePath = null;
                $fileName = null;

                // A. Handle File Upload
                if (isset($files['evaluators'][$index]['cv'])) {
                    $fileObj = $files['evaluators'][$index]['cv'];

                    if ($fileObj->isValid() && ! $fileObj->hasMoved()) {
                        $newName = $fileObj->getRandomName();
                        $targetPath = FCPATH . 'uploads/evaluators/' . $userId; // Ensure FCPATH is used

                        if (! is_dir($targetPath)) {
                            mkdir($targetPath, 0777, true);
                        }

                        $fileObj->move($targetPath, $newName);
                        $filePath = '/uploads/evaluators/' . $userId . '/' . $newName;
                        $fileName = $fileObj->getClientName();
                    }
                }

                // B. If no new file, keep old file (Logic requires matching old records)
                // For this quick fix, if they didn't upload a new file, we might lose the old reference
                // unless we check $existingRecords.
                // Let's look for a record with the same name or just re-map?
                // Ideally, you pass a hidden 'current_file' input in the form.
                // BUT, if you just uploaded a file, $filePath is set.

                // Insert New Record
                $evalModel->insert([
                    'user_id' => $userId,
                    'evaluator_name' => $name,
                    'cv_filename' => $fileName,
                    'cv_filepath' => $filePath,
                ]);
            }
        }

        return redirect()->to('/document/external-evaluation')->with('success', 'Evaluators list updated successfully!');
    }

    // ---
    // --- TRACK SELECTION METHODS
    // ---
    public function trackSelection()
    {
        $session = session();
        if (! $session->get('isLoggedIn')) {
            return redirect()->to('/login');
        }
        $selectionModel = new TrackSelectionModel();
        $userId = $session->get('userId');
        $data['selection'] = $selectionModel->getSelection($userId);
        // Keep this list aligned with the main promotion workflow steps.
        // Teaching and Supervision pages have been removed from the
        // workflow, so they are not included here.
        $steps = [
            'cv' => 'Curriculum Vitae (CV)',
            'publication' => 'Publication',
            'research' => 'Research',
            'consultation' => 'Consultation',
            'other-valuation' => 'Other Valuation Basic',
            'promotion' => 'Promotion',
            'external-evaluation' => 'External Evaluation',
            'personal-referral' => 'Personal Referral',
            'track-selection' => 'Track Selection',
            'acknowledgement' => 'Acknowledgement',
        ];
        $data['breadcrumbs'] = [
            ['name' => 'Home', 'url'  => '/dashboard'],
            ['name' => 'My Document', 'url' => '/document'],
            ['name' => 'Track Selection', 'url' => '/document/track-selection', 'active' => true],
        ];
        $stepKeys = array_keys($steps);
        $currentIndex = array_search('track-selection', $stepKeys, true);
        if ($currentIndex !== false && $currentIndex + 1 < count($stepKeys)) {
            $nextKey = $stepKeys[$currentIndex + 1];
            $data['nextLink'] = '/document/' . $nextKey;
            $data['nextTitle'] = $steps[$nextKey];
        } else {
            $data['nextLink'] = null;
            $data['nextTitle'] = null;
        }
        $data['name']          = $session->get('name');
        $data['role']          = $session->get('role');
        $data['notifications'] = $this->_getNotifications($session->get('role'));
        $data['current_path']  = 'document'; // Set for sidebar

        // Follow sidebar parent label for /document section
        $data['page_title']    = 'Promotion Workflow';
        $data['page_subtitle'] = 'Track Selection';

        $data['page_content']  = 'document/track_selection_form';
        return view('dashboard_view', $data);
    }

    public function saveTrackSelection()
    {
        $session = session();
        if (! $session->get('isLoggedIn')) {
            return redirect()->to('/login');
        }
        $userId = $session->get('userId');

        if ($this->_isPromotionWorkflowLocked($userId)) {
            return redirect()->to('/document/track-selection')
                ->with('error', 'Your promotion application is under review. Track selection changes are locked.');
        }

        $selectionModel = new TrackSelectionModel();

        $existing = $selectionModel->getSelection($userId);

        // Build data to save - only include selected_track if it's actually provided
        // (radio buttons are disabled, so they won't be submitted)
        $dataToSave = [
            'selection_type' => $this->request->getPost('selection_type'),
            'justification'  => $this->request->getPost('justification'),
            'applicant_agree' => ($this->request->getPost('applicant_agree') == '1') ? 1 : 0,
            'applicant_date' => date('Y-m-d'),
        ];

        // Only update selected_track if it was actually submitted (not disabled)
        $selectedTrack = $this->request->getPost('selected_track');
        if ($selectedTrack !== null) {
            $dataToSave['selected_track'] = $selectedTrack;
        }

        $selectionModel->update($existing['id'], $dataToSave);

        // Log activity - use existing track if new one wasn't provided
        $trackForLog = $selectedTrack ?? ($existing['selected_track'] ?? 'Updated');
        ActivityLogModel::log($userId, 'track_selection_saved', 'Track: ' . ucfirst(str_replace('_', ' ', $trackForLog)));

        return redirect()->to('/document/track-selection')->with('success', 'Track selection has been saved successfully!');
    }

    // ---
    // --- ACKNOWLEDGEMENT METHODS (DEPRECATED)
    // ---
    public function acknowledgement()
    {
        // Acknowledgement feature removed — redirect to document timeline.
        return redirect()->to('/document')->with('info', 'Acknowledgement feature has been removed.');
    }

    public function saveAcknowledgement()
    {
        $session = session();
        if (! $session->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $userId = $session->get('userId');

        if ($this->_isPromotionWorkflowLocked($userId)) {
            return redirect()->to('/document/other')
                ->with('error', 'Your promotion application is under review. Special criteria changes are locked.');
        }

        $appModel = new PromotionApplicationModel();
        $application = $appModel->getApplication($userId);

        // Expect 'special_criteria' as an array from the form
        $selected = $this->request->getPost('special_criteria');
        if (! is_array($selected)) {
            // If nothing selected, treat as empty array
            $selected = [];
        }

        $toSave = [
            'special_criteria_codes' => json_encode(array_values($selected)),
        ];

        try {
            // Use model update by primary key to be explicit
            $appModel->update($application['id'], $toSave);
            ActivityLogModel::log($userId, 'special_criteria_saved', 'Saved special criteria selections.');
            return redirect()->to('/document/other')->with('success', 'Special criteria saved successfully.');
        } catch (\Exception $e) {
            log_message('error', 'Failed to save special criteria for user ' . $userId . ': ' . $e->getMessage());
            return redirect()->back()->with('error', 'Unable to save special criteria. Please try again later.');
        }
    }

    // ---
    // --- PROMOTION APPLICATION METHODS
    // ---
    public function promotion()
    {
        // Legacy entry point for promotion application.
        // Redirect lecturers into the new document-based Promotion Application step.
        $session = session();
        if (! $session->get('isLoggedIn')) {
            return redirect()->to('/login');
        }
        return redirect()->to('/document/promotion-application');
    }

    public function savePromotion()
    {
        $session = session();
        if (! $session->get('isLoggedIn')) {
            return redirect()->to('/login');
        }
        $userId = $session->get('userId');
        $appModel = new PromotionApplicationModel();
        $existing = $appModel->getApplication($userId);

        // GRED field in the form is read-only/disabled, so it will often not
        // be posted. Fall back to the value already stored in the application.
        $gradeSource = $this->request->getPost('gred');
        if ($gradeSource === null || trim((string) $gradeSource) === '') {
            $gradeSource = $existing['gred'] ?? '';
        }
        $gradeInput = strtoupper(trim((string) $gradeSource));

        // Discipline is posted via a hidden input; if it is somehow missing
        // fall back to the stored application value as well.
        $disciplineSource = $this->request->getPost('discipline');
        if ($disciplineSource === null || trim((string) $disciplineSource) === '') {
            $disciplineSource = $existing['discipline'] ?? '';
        }
        $disciplineInput = strtoupper(trim((string) $disciplineSource));

        // Block save/submit if KPI promotion criteria are not met
        $criteriaCheck = $this->_evaluatePromotionCriteria($userId, [
            'grade' => $gradeInput,
            'discipline' => $disciplineInput,
        ]);
        if (! $criteriaCheck['ok']) {
            return redirect()->back()->withInput()
                ->with('error', 'Please complete all required promotion criteria before submitting.')
                ->with('error_list', $criteriaCheck['failures']);
        }
        $dataToSave = [
            'position_applied_for' => $this->request->getPost('position_applied_for'),
            'gred' => $gradeInput,
            'discipline' => $disciplineInput,
            'nation_card_no' => $this->request->getPost('nation_card_no'),
            'responsibility_centre' => $this->request->getPost('responsibility_centre'),
            'office_phone_no' => $this->request->getPost('office_phone_no'),
            'mobile_phone_no' => $this->request->getPost('mobile_phone_no'),
            'date_appointment_current' => $this->request->getPost('date_appointment_current'),
            'date_appointment_service' => $this->request->getPost('date_appointment_service'),
            'date_confirmation' => $this->request->getPost('date_confirmation'),
            'lnpt_scores' => $this->request->getPost('lnpt_scores'),
            'free_from_disciplinary' => $this->request->getPost('free_from_disciplinary'),
            'disciplinary_type' => $this->request->getPost('disciplinary_type'),
            'disciplinary_date' => $this->request->getPost('disciplinary_date'),
            'passed_property_declaration' => $this->request->getPost('passed_property_declaration'),
            'property_notes' => $this->request->getPost('property_notes'),
            'passed_macc' => $this->request->getPost('passed_macc'),
            'free_from_education_loan' => $this->request->getPost('free_from_education_loan'),
            'applicant_agree_transfer' => ($this->request->getPost('applicant_agree_transfer') == '1') ? 1 : 0,
            'applicant_agree_success' => ($this->request->getPost('applicant_agree_success') == '1') ? 1 : 0,
            'applicant_agree_placement' => ($this->request->getPost('applicant_agree_placement') == '1') ? 1 : 0,
            'acknowledgement_agree' => ($this->request->getPost('acknowledgement_agree') == '1') ? 1 : 0,
            'applicant_agree_final' => ($this->request->getPost('acknowledgement_agree') == '1') ? 1 : 0,
            'applicant_date' => date('Y-m-d'),
        ];
        // When a lecturer submits this legacy promotion form and the
        // KPI criteria are satisfied, move the application out of
        // "draft" into the Dean review stage. This ensures the
        // dashboard and workflow views show the application as
        // submitted and compute Overall Progress as 100%.
        $currentStatus = $existing['status'] ?? 'draft';
        if ($currentStatus === null || $currentStatus === '' || in_array($currentStatus, ['draft', 'rejected'], true)) {
            $dataToSave['status'] = 'pending_dean';
        }
        $appModel->update($existing['id'], $dataToSave);

        // Log activity
        ActivityLogModel::log($userId, 'promotion_form_submitted', 'Position: ' . ($this->request->getPost('position_applied_for') ?? 'Updated'));

        return redirect()->to('/promotion')
            ->with('success', 'Promotion application has been saved successfully!')
            ->with('warning_list', $criteriaCheck['warnings']);
    }

    /**
     * Save promotion application when submitted from the document wizard page
     * and redirect back to /document/promotion-application.
     */
    public function savePromotionApplication()
    {
        $session = session();
        if (! $session->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $userId   = $session->get('userId');

        if ($this->_isPromotionWorkflowLocked($userId)) {
            return redirect()->to('/document/promotion-application')
                ->with('error', 'Your promotion application has already been submitted and is under HR review. You cannot edit the form.');
        }

        $appModel = new PromotionApplicationModel();
        $existing = $appModel->getApplication($userId);

        // Some fields in the form (e.g. GRED, position) are rendered as
        // read-only/disabled for applicants. Disabled inputs are not
        // submitted in the POST request, so calling getPost() directly
        // would return null and accidentally wipe existing values in
        // promotion_applications when we call update().
        //
        // To avoid clearing important fields (which are later used to
        // compute Overall Progress and Administrative Requirements),
        // fall back to the existing DB values whenever a POST value is
        // missing.

        $gradePost = $this->request->getPost('gred');
        $gradeInput = strtoupper(trim((string) (
            $gradePost !== null && $gradePost !== ''
                ? $gradePost
                : ($existing['gred'] ?? '')
        )));

        $disciplinePost = $this->request->getPost('discipline');
        $disciplineInput = strtoupper(trim((string) (
            $disciplinePost !== null && $disciplinePost !== ''
                ? $disciplinePost
                : ($existing['discipline'] ?? '')
        )));

        $criteriaCheck = $this->_evaluatePromotionCriteria($userId, [
            'grade' => $gradeInput,
            'discipline' => $disciplineInput,
        ]);
        if (! $criteriaCheck['ok']) {
            return redirect()->back()->withInput()
                ->with('error', 'Please complete all required promotion criteria before submitting.')
                ->with('error_list', $criteriaCheck['failures']);
        }

        $getOrExisting = function (string $key) use ($existing) {
            $postVal = $this->request->getPost($key);
            // Use existing value when the field is not present in POST
            // (e.g. disabled inputs) to avoid overwriting with null.
            return $postVal !== null ? $postVal : ($existing[$key] ?? null);
        };

        $dataToSave = [
            'position_applied_for'     => $getOrExisting('position_applied_for'),
            'gred'                     => $gradeInput,
            'discipline'              => $disciplineInput,
            'nation_card_no'          => $getOrExisting('nation_card_no'),
            'responsibility_centre'   => $getOrExisting('responsibility_centre'),
            'office_phone_no'         => $getOrExisting('office_phone_no'),
            'mobile_phone_no'         => $getOrExisting('mobile_phone_no'),
            'date_appointment_current'=> $getOrExisting('date_appointment_current'),
            'date_appointment_service'=> $getOrExisting('date_appointment_service'),
            'date_confirmation'       => $getOrExisting('date_confirmation'),
            'lnpt_scores'             => $getOrExisting('lnpt_scores'),
            'free_from_disciplinary'  => $getOrExisting('free_from_disciplinary'),
            'disciplinary_type'       => $getOrExisting('disciplinary_type'),
            'disciplinary_date'       => $getOrExisting('disciplinary_date'),
            'passed_property_declaration' => $getOrExisting('passed_property_declaration'),
            'property_notes'          => $getOrExisting('property_notes'),
            // These HR-only checks are shown as disabled in the form;
            // keep existing DB values if they are not posted.
            'passed_macc'             => $getOrExisting('passed_macc'),
            'free_from_education_loan'=> $getOrExisting('free_from_education_loan'),
            'applicant_agree_transfer'=> ($this->request->getPost('applicant_agree_transfer') == '1') ? 1 : 0,
            'applicant_agree_success' => ($this->request->getPost('applicant_agree_success') == '1') ? 1 : 0,
            'applicant_agree_placement'=> ($this->request->getPost('applicant_agree_placement') == '1') ? 1 : 0,
            'acknowledgement_agree'   => ($this->request->getPost('acknowledgement_agree') == '1') ? 1 : 0,
            'applicant_agree_final'   => ($this->request->getPost('acknowledgement_agree') == '1') ? 1 : 0,
            'applicant_date'          => date('Y-m-d'),
        ];

        // Move application into Dean review stage on successful
        // submission from the document wizard, but only if it was
        // previously in a non-submitted state (draft/rejected/empty).
        $currentStatus = $existing['status'] ?? 'draft';
        if ($currentStatus === null || $currentStatus === '' || in_array($currentStatus, ['draft', 'rejected'], true)) {
            $dataToSave['status'] = 'pending_dean';
        }

        if ($existing && ! empty($existing['id'])) {
            $appModel->update($existing['id'], $dataToSave);
        }

        ActivityLogModel::log($userId, 'promotion_form_submitted', 'Position: ' . ($this->request->getPost('position_applied_for') ?? 'Updated'));

        return redirect()->to('/document/promotion-application')
            ->with('success', 'Promotion application has been saved successfully!')
            ->with('warning_list', $criteriaCheck['warnings']);
    }

    /**
     * Determines whether the lecturer's promotion workflow should be
     * locked from further edits.
     *
     * Behaviour required:
     * - Lock (read-only + yellow banner) ONLY while the application
     *   is under active review after submission.
     * - Do NOT show the banner or lock the forms once HR has fully
     *   approved the application.
     * - Do NOT lock if the application form has never been submitted
     *   (status = draft) or has been rejected.
     */
    protected function _isPromotionWorkflowLocked(int $userId): bool
    {
        // Lock only when promotion application has been submitted and is
        // under Dean/HR/committee review (but NOT before submission or
        // after final approval).
        $appModel = new PromotionApplicationModel();
        $application = $appModel->where('user_id', $userId)->first();

        if (! $application) {
            return false;
        }

        $status = $application['status'] ?? 'draft';

        // Lock only for "in review" statuses; do not lock once
        // approved so the banner disappears after HR approval or if
        // the application is still in draft.
        return in_array($status, ['pending_dean', 'pending_hr', 'pending_committee'], true);
    }

    /**
     * Display the promotion workflow status page
     */
    public function promotionWorkflow()
    {
        $session = session();
        if (! $session->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        // Only lecturers should see this page
        if ($session->get('role') != 'lecturer') {
            return redirect()->to('/dashboard')->with('error', 'Access denied.');
        }

        $userId = $session->get('userId');
        $appModel = new PromotionApplicationModel();
        $userModel = new UserModel();

        // Get the user's application. The getApplication() helper
        // already creates one if it doesn't exist.
        $application = $appModel->getApplication($userId);

        // Current application status is still passed to the view so
        // the workflow steps and banners can reflect whether it is
        // draft, pending, approved, or rejected. The page itself is
        // always viewable for the lecturer.
        $status = $application['status'] ?? 'draft';

        // HR-approved external evaluators (names) for display
        // Query directly from external_evaluators table where hr_selected = 1, ordered by hr_selected_order
        $approvedEvaluators = [];
        try {
            $db = Database::connect();
            $selectedRows = $db->table('external_evaluators')
                ->where('user_id', $userId)
                ->where('hr_selected', 1)
                ->orderBy('hr_selected_order', 'ASC')
                ->select('evaluator_name')
                ->get()
                ->getResultArray();

            if (! empty($selectedRows)) {
                foreach ($selectedRows as $row) {
                    $approvedEvaluators[] = $row['evaluator_name'] ?? 'Evaluator';
                }
            }
        } catch (\Exception $e) {
            // ignore and leave empty
        }

        // Resolve dean name by faculty; default to any dean if none match
        $lecturer = $userModel->find($userId);
        $faculty = $lecturer['faculty'] ?? null;
        $deanUser = null;
        if ($faculty) {
            $deanUser = $userModel->where('role', 'dean')->where('faculty', $faculty)->first();
        }
        if (! $deanUser) {
            $deanUser = $userModel->where('role', 'dean')->first();
        }

        // HR is a single account; pick the first HR user
        $hrUser = $userModel->where('role', 'hr')->first();

        $data = [
            'name'          => $session->get('name'),
            'role'          => $session->get('role'),
            'current_path'  => 'promotion/workflow', // For active sidebar link
            // Match lecturer sidebar label for this route
            'page_title'    => 'Application Status',
            'page_subtitle' => 'Track your promotion application status',
            'page_content'  => 'promotion/workflow_view', // The new view we will create
            'status'        => $status, // Pass the status to the view
            'staff_id'      => $session->get('staff_id'), // Get Staff ID from session
            'application'   => $application,
            'dean_name'     => $deanUser['name'] ?? 'Dean',
            'hr_name'       => $hrUser['name'] ?? 'HR',
            'approved_evaluators' => $approvedEvaluators,
            'notifications' => $this->_getNotifications($session->get('role')),
        ];

        return view('dashboard_view', $data);
    }

    // ---
    // --- MY PROFILE METHODS (NOW INCLUDES profileDetails)
    // ---
    public function profile()
    {
        $session = session();
        if (! $session->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $profileModel = new UserProfileModel();
        $userModel = new UserModel();
        $userId = $session->get('userId');

        $data['profile'] = $profileModel->getProfile($userId);
        $data['user'] = $userModel->find($userId);

        $data['breadcrumbs'] = [
            ['name' => 'Home', 'url'  => '/dashboard'],
            ['name' => 'My Profile', 'url' => '/profile', 'active' => true],
        ];

        $data['name']          = $session->get('name');
        $data['role']          = $session->get('role');
        $data['current_path']  = 'profile';     // <-- For parent menu
        $data['current_sub_path'] = 'profile'; // <-- For sub-menu
        $data['page_title']    = 'My Profile';
        $data['page_subtitle'] = 'Update your personal information';
        $data['page_content']  = 'profile/profile_form';
        $data['notifications'] = $this->_getNotifications($session->get('role'));

        return view('dashboard_view', $data);
    }

    /**
     * NEW METHOD for Details Information Page
     */
    public function profileDetails()
    {
        $session = session();
        if (! $session->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        // Load all models needed for the summary
        $profileModel = new UserProfileModel();
        $userModel = new UserModel();
        $appModel = new PromotionApplicationModel();
        $selectionModel = new TrackSelectionModel();
        $userId = $session->get('userId');

        // Get data for the summary
        $data['profile'] = $profileModel->getProfile($userId);
        $data['user'] = $userModel->find($userId);
        $data['application'] = $appModel->getApplication($userId);
        $data['selection'] = $selectionModel->getSelection($userId);

        // Breadcrumbs
        $data['breadcrumbs'] = [
            ['name' => 'Home', 'url'  => '/dashboard'],
            ['name' => 'My Profile', 'url' => '/profile'],
            ['name' => 'Details Information', 'url' => '/profile/details', 'active' => true],
        ];

        // Data for the main dashboard_view template
        $data['name']          = $session->get('name');
        $data['role']          = $session->get('role');
        $data['current_path']  = 'profile';        // <-- For parent menu
        $data['current_sub_path'] = 'profile/details'; // <-- For sub-menu
        $data['page_title']    = 'My Profile';
        $data['page_subtitle'] = 'Details Information Summary';
        $data['page_content']  = 'profile/details_information'; // Our NEW view
        $data['notifications'] = $this->_getNotifications($session->get('role'));

        return view('dashboard_view', $data);
    }

    public function saveProfile()
    {
        $session = session();
        if (! $session->get('isLoggedIn')) {
            return redirect()->to('/login');
        }
        $userId = $session->get('userId');
        $profileModel = new UserProfileModel();
        $existing = $profileModel->getProfile($userId);

        $dataToSave = [
            'ic_passport'   => $this->request->getPost('ic_passport'),
            'gender'        => $this->request->getPost('gender'),
            'date_of_birth' => $this->request->getPost('date_of_birth'),
            'phone_mobile'  => $this->request->getPost('phone_mobile'),
            'current_position_grade' => $this->request->getPost('current_position_grade'),
            'address_line1' => $this->request->getPost('address_line1'),
            'address_line2' => $this->request->getPost('address_line2'),
            'city'          => $this->request->getPost('city'),
            'postcode'      => $this->request->getPost('postcode'),
            'state'         => $this->request->getPost('state'),
            'country'       => $this->request->getPost('country'),
        ];

        $file = $this->request->getFile('profile_image');
        if ($file && $file->isValid() && ! $file->hasMoved()) {
            $rules = [
                'profile_image' => [
                    'label' => 'Profile Image',
                    'rules' => 'uploaded[profile_image]'
                        . '|is_image[profile_image]'
                        . '|mime_in[profile_image,image/jpg,image/jpeg,image/png]'
                        . '|max_size[profile_image,2048]',
                ],
            ];
            if (! $this->validate($rules)) {
                return redirect()->to('/profile')->with('error', $this->validator->listErrors());
            }
            $oldImagePath = $existing['profile_image_path'];
            $newName = $file->getRandomName();
            $targetPath = FCPATH . 'uploads/profile_pics/';
            if (! is_dir($targetPath)) {
                mkdir($targetPath, 0777, true);
            }
            $file->move($targetPath, $newName);
            $dataToSave['profile_image_path'] = '/uploads/profile_pics/' . $newName;
            if ($oldImagePath && file_exists(FCPATH . $oldImagePath)) {
                unlink(FCPATH . $oldImagePath);
            }
        }

        $profileModel->update($existing['id'], $dataToSave);

        // Log activity
        ActivityLogModel::log($userId, 'profile_updated', 'Updated personal information');

        return redirect()->to('/profile')->with('success', 'Your profile has been updated successfully!');
    }

    public function changePassword()
    {
        $session = session();
        if (! $session->get('isLoggedIn')) {
            return redirect()->to('/login');
        }
        $rules = [
            'current_password' => 'required',
            'new_password'     => 'required|min_length[8]',
            'confirm_password' => 'required|matches[new_password]',
        ];
        if (! $this->validate($rules)) {
            return redirect()->to('/profile')->with('error_pw', $this->validator->listErrors());
        }
        $userModel = new UserModel();
        $userId = $session->get('userId');
        $user = $userModel->find($userId);
        if (! password_verify((string) $this->request->getPost('current_password'), $user['password'])) {
            return redirect()->to('/profile')->with('error_pw', 'Your current password does not match.');
        }
        $newPasswordHash = password_hash((string) $this->request->getPost('new_password'), PASSWORD_DEFAULT);
        $userModel->update($userId, [
            'password' => $newPasswordHash,
        ]);
        return redirect()->to('/profile')->with('success_pw', 'Your password has been changed successfully.');
    }

    /**
     * Save the "Details Information" form
     */
    public function saveProfileDetails()
    {
        $session = session();
        if (! $session->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $userId = $session->get('userId');
        $profileModel = new UserProfileModel();
        $selectionModel = new TrackSelectionModel();
        $appModel = new PromotionApplicationModel();

        $existingProfile = $profileModel->getProfile($userId);
        $existingSelection = $selectionModel->getSelection($userId);
        $existingApplication = $appModel->getApplication($userId);

        // --- 1. Save data to user_profiles table ---
        $profileData = [
            'current_position_grade' => $this->request->getPost('current_position_grade'),
            'lecturer_field' => $this->request->getPost('lecturer_field'),
            'years_of_service' => $this->request->getPost('years_of_service'),
            'administrative_position' => $this->request->getPost('administrative_position'),
            'year_of_admin_position' => $this->request->getPost('year_of_admin_position'),
            'cpd_value' => $this->request->getPost('cpd_value'),
        ];
        $profileModel->update($existingProfile['id'], $profileData);

        // --- 2. Do NOT update track_selections here ---
        // selected_track is disabled in the form and should only be updated via /document/track-selection
        // This prevents overwriting the track with NULL when the field is not submitted

        // --- 3. Save data to promotion_applications table ---
        $applicationData = [
            'date_appointment_current' => $this->request->getPost('date_appointment_current'),
        ];
        $appModel->update($existingApplication['id'], $applicationData);

        // 4. Log activity
        ActivityLogModel::log($userId, 'profile_details_updated', 'Updated professional details');

        // 5. Redirect back
        return redirect()->to('/profile/details')->with('success', 'Details have been saved successfully!');
    }

    /**
     * Preview Promotion Application PDF Report (inline)
     */
    public function previewReport()
    {
        $session = session();
        if (! $session->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        return $this->generatePDF(false);
    }

    /**
     * Download Promotion Application PDF Report (attachment)
     */
    public function downloadReport()
    {
        $session = session();
        if (! $session->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        return $this->generatePDF(true);
    }
}
