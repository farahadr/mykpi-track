<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\PromotionApplicationModel;
use App\Models\UserProfileModel;
use App\Models\UserModel;
use CodeIgniter\I18n\Time;

class Dashboard extends BaseController
{
    public function index()
    {
        $session = session();
        if (!$session->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $role = $session->get('role');

        if ($role === 'lecturer') {
            return redirect()->to('/dashboard');
        }

        if ($role === 'dean' || $role === 'hr') {
            return redirect()->to('/kpi/faculty');
        }

        if ($role === 'admin') {
            return redirect()->to('/admin');
        }

        return redirect()->to('/login');
    }

    /**
     * Log the user out
     */
    public function logout()
    {
        $session = session();
        $session->destroy();
        return redirect()->to('/login');
    }

    /**
     * Determine special criteria (Syarat Khusus) options and rules based on grade and track.
     */
    private function _getSpecialCriteriaConfig(?string $grade, ?string $track): array
    {
        $grade = strtoupper(trim((string)$grade));
        $track = strtolower(trim((string)$track)); // general, teaching, research, leadership

        $options = [];
        $type    = 'none';
        $label   = '';
        $compulsoryCodes = [];

        /** DS54 Track 4 (Leadership) – choose 5 of 19 */
        if ($grade === 'DS54' && $track === 'leadership') {
            $type  = 'ds54_t4';
            $label = 'DS54 – Track 4 (Leadership)';
            $options = [
                ['code' => 'ds54_t4_1',  'label' => 'New infrastructure/facilities or new policies with significant impact to the university.'],
                ['code' => 'ds54_t4_2',  'label' => 'Income generation of RM2 million based on PSU Pillar 4.'],
                ['code' => 'ds54_t4_3',  'label' => 'Number of Scopus articles per academic staff/postgraduate student in the faculty, as set by the university.'],
                ['code' => 'ds54_t4_4',  'label' => 'Number of citations per academic staff in the faculty, as set by the university.'],
                ['code' => 'ds54_t4_5',  'label' => 'International research networking reflected in Scopus articles.'],
                ['code' => 'ds54_t4_6',  'label' => 'SETARA rating of 5 stars.'],
                ['code' => 'ds54_t4_7',  'label' => 'MyRA performance moving towards 5 stars.'],
                ['code' => 'ds54_t4_8',  'label' => 'Total research grants by faculty/PTj of RM2 million.'],
                ['code' => 'ds54_t4_9',  'label' => 'At least one new academic programme or programme review.'],
                ['code' => 'ds54_t4_10', 'label' => 'International accreditation.'],
                ['code' => 'ds54_t4_11', 'label' => 'Audit rating of at least 80%.'],
                ['code' => 'ds54_t4_12', 'label' => 'Graduate-on-time rate (GOT) of 95% for undergraduates, according to UPSI strategic plan OD.'],
                ['code' => 'ds54_t4_13', 'label' => 'Graduate employability (GE) rate of 90% for undergraduates.'],
                ['code' => 'ds54_t4_14', 'label' => 'Ten consultancy projects in the field of expertise, or total consultancy fees of at least RM100,000.'],
                ['code' => 'ds54_t4_15', 'label' => 'Three active international MoU/MoA collaborations with institutions in the Top 1000 QS-WUR.'],
                ['code' => 'ds54_t4_16', 'label' => 'Outstanding student development (mobility, entrepreneurship, innovation, exhibitions, competitions, leadership, overseas practicum, or external awards).'],
                ['code' => 'ds54_t4_17', 'label' => '100% of CPD credits for the PTj are achieved.'],
                ['code' => 'ds54_t4_18', 'label' => 'Membership in national/international committees in the field of expertise (Chair/Deputy Chair/Member).'],
                ['code' => 'ds54_t4_19', 'label' => 'Visibility via print and electronic media, webinars, or awards at University/National/International level.'],
            ];
        }

        // VK7 specific tracks
        if ($grade === 'VK7') {
            if ($track === 'general') {
                $type  = 'vk7_t1';
                $label = 'VK7 – Track 1 (General)';
                $options = [
                    ['code' => 'vk7_t1_1', 'label' => 'At least two recognitions or awards.'],
                    ['code' => 'vk7_t1_2', 'label' => 'Leads a new programme, programme review, guideline, policy, or MOOC that improves academic programme quality.'],
                ];
            } elseif ($track === 'teaching') {
                $type  = 'vk7_t2';
                $label = 'VK7 – Track 2 (Teaching)';
                $options = [
                    ['code' => 'vk7_t2_c1', 'label' => 'Teaching and Learning reference expert (6 internal, 3 external).'],
                    ['code' => 'vk7_t2_c2', 'label' => 'At least two recognitions in teaching and learning (PdP).'],
                    ['code' => 'vk7_t2_c3', 'label' => 'Application of four innovation/research outputs (e.g. prototype/copyright) in teaching and learning, aligned with current pedagogy/technology.'],
                    ['code' => 'vk7_t2_o1', 'label' => 'Leads a new programme or programme review at national or international level (as chair).'],
                    ['code' => 'vk7_t2_o2', 'label' => 'Visibility – at least five appearances in print and electronic media.'],
                    ['code' => 'vk7_t2_o3', 'label' => 'External examiner or assessor (journal, manuscript, or promotion).'],
                    ['code' => 'vk7_t2_o4', 'label' => 'MOOC.'],
                ];
                $compulsoryCodes = ['vk7_t2_c1', 'vk7_t2_c2', 'vk7_t2_c3'];
            } elseif ($track === 'research') {
                $type  = 'vk7_t3';
                $label = 'VK7 – Track 3 (Research)';
                $options = [
                    ['code' => 'vk7_t3_1', 'label' => 'At least two recognitions or awards in research.'],
                    ['code' => 'vk7_t3_2', 'label' => 'Granted Intellectual Property (IP).'],
                    ['code' => 'vk7_t3_3', 'label' => 'Visibility – at least five appearances in print and electronic media.'],
                ];
            } elseif ($track === 'leadership') {
                $type  = 'vk7_t4';
                $label = 'VK7 – Track 4 (Leadership)';
                // Uses the same 19-item list as DS54 Track 4
                $options = [
                    ['code' => 'vk7_t4_1',  'label' => 'New infrastructure/facilities or new policies with significant impact to the university.'],
                    ['code' => 'vk7_t4_2',  'label' => 'Income generation of RM2 million based on PSU Pillar 4.'],
                    ['code' => 'vk7_t4_3',  'label' => 'Number of Scopus articles per academic staff/postgraduate student in the faculty, as set by the university.'],
                    ['code' => 'vk7_t4_4',  'label' => 'Number of citations per academic staff in the faculty, as set by the university.'],
                    ['code' => 'vk7_t4_5',  'label' => 'International research networking reflected in Scopus articles.'],
                    ['code' => 'vk7_t4_6',  'label' => 'SETARA rating of 5 stars.'],
                    ['code' => 'vk7_t4_7',  'label' => 'MyRA performance moving towards 5 stars.'],
                    ['code' => 'vk7_t4_8',  'label' => 'Total research grants by faculty/PTj of RM2 million.'],
                    ['code' => 'vk7_t4_9',  'label' => 'At least one new academic programme or programme review.'],
                    ['code' => 'vk7_t4_10', 'label' => 'International accreditation.'],
                    ['code' => 'vk7_t4_11', 'label' => 'Audit rating of at least 80%.'],
                    ['code' => 'vk7_t4_12', 'label' => 'Graduate-on-time rate (GOT) of 95% for undergraduates, according to UPSI strategic plan OD.'],
                    ['code' => 'vk7_t4_13', 'label' => 'Graduate employability (GE) rate of 90% for undergraduates.'],
                    ['code' => 'vk7_t4_14', 'label' => 'Ten consultancy projects in the field of expertise, or total consultancy fees of at least RM100,000.'],
                    ['code' => 'vk7_t4_15', 'label' => 'Three active international MoU/MoA collaborations with institutions in the Top 1000 QS-WUR.'],
                    ['code' => 'vk7_t4_16', 'label' => 'Outstanding student development (mobility, entrepreneurship, innovation, exhibitions, competitions, leadership, overseas practicum, or external awards).'],
                    ['code' => 'vk7_t4_17', 'label' => '100% of CPD credits for the PTj are achieved.'],
                    ['code' => 'vk7_t4_18', 'label' => 'Membership in national/international committees in the field of expertise (Chair/Deputy Chair/Member).'],
                    ['code' => 'vk7_t4_19', 'label' => 'Visibility via print and electronic media, webinars, or awards at University/National/International level.'],
                ];
            }
        }

        return [
            'type'             => $type,
            'label'            => $label,
            'options'          => $options,
            'compulsory_codes' => $compulsoryCodes,
        ];
    }

    /**
     * Validate user KPI metrics against promotion criteria for their track/target.
     */
    protected function _evaluatePromotionCriteria(int $userId, array $context = []): array
    {
        $failures = [];
        $warnings = [];

        // TEMPORARY: For demo/testing, force KPI criteria to pass for
        // staff_id L004 regardless of underlying KPI metrics.
        try {
            $session = session();
            $staffId = (string)($session->get('staff_id') ?? '');
            if ($staffId === 'L004') {
                $warnings[] = 'KPI criteria were auto-approved for demo user L004.';
                return ['ok' => true, 'failures' => [], 'warnings' => $warnings];
            }
        } catch (\Throwable $e) {
            // If session is unavailable, fall through to normal logic.
        }

        $appModel = new \App\Models\PromotionApplicationModel();
        $trackModel = new \App\Models\TrackSelectionModel();
        $kpiModel = new \App\Models\UserKpiMetricModel();
        $profileModel = new \App\Models\UserProfileModel();

        $appRow = $appModel->where('user_id', $userId)->first();
        $trackRow = $trackModel->where('user_id', $userId)->first();
        $kpiRow = $kpiModel->where('user_id', $userId)->first();
        $profileRow = $profileModel->where('user_id', $userId)->first();

        if (!$appRow) {
            $failures[] = 'Promotion application data is missing; please save the promotion form first.';
        }

        if (!$trackRow || empty($trackRow['selected_track'])) {
            $failures[] = 'Select a track before submitting the application.';
        }

        // Prefer explicit context values when they are non-empty; otherwise
        // fall back to what is already stored in the application record.
        $grade = strtoupper(trim((string)($context['grade'] ?? '')));
        if ($grade === '') {
            $grade = strtoupper(trim((string)($appRow['gred'] ?? '')));
        }
        if ($grade === '') {
            $failures[] = 'Set the promotion target (gred) in the application form.';
        }

        $discipline = strtoupper(trim((string)($context['discipline'] ?? '')));
        if ($discipline === '') {
            $discipline = strtoupper(trim((string)($appRow['discipline'] ?? '')));
        }
        if ($discipline === '') {
            $failures[] = 'Select a discipline (S&T or SS) in the promotion form.';
        }

        if (!$kpiRow) {
            $failures[] = 'KPI metrics are missing; complete KPI data entry first.';
        }

        // If any prerequisites are missing, exit early
        if (!empty($failures)) {
            return ['ok' => false, 'failures' => $failures, 'warnings' => $warnings];
        }

        $trackMap = ['general' => 'Trek 1', 'teaching' => 'Trek 2', 'research' => 'Trek 3', 'leadership' => 'Trek 4'];
        $trek = $trackMap[$trackRow['selected_track']] ?? 'Trek 1';

        $db = \Config\Database::connect();
        $crit = $db->table('kpi_promotion_criteria')
                   ->where('promotion_target', $grade)
                   ->where('track', $trek)
                   ->where('discipline', $discipline)
                   ->get()->getRowArray();

        if (!$crit) {
            $failures[] = "Promotion criteria not found for {$grade} / {$trek} / {$discipline}.";
            return ['ok' => false, 'failures' => $failures, 'warnings' => $warnings];
        }

        $num = fn($val) => (int)($val ?? 0);
        $flt = fn($val) => (float)($val ?? 0);

        $totalGrants = $num($kpiRow['num_external_grants']) + $num($kpiRow['num_internal_grants']);
        if ($num($crit['min_grants']) > 0 && $totalGrants < $num($crit['min_grants'])) {
            $failures[] = "Grants: {$totalGrants}/{$crit['min_grants']} (external + internal).";
        }

        if ($num($crit['min_grant_value']) > 0 && $num($kpiRow['total_grant_value']) < $num($crit['min_grant_value'])) {
            $failures[] = "Grant value: {$kpiRow['total_grant_value']}/{$crit['min_grant_value']} RM.";
        }

        if ($num($crit['min_scopus_pubs']) > 0 && $num($kpiRow['num_scopus']) < $num($crit['min_scopus_pubs'])) {
            $failures[] = "Scopus publications: {$kpiRow['num_scopus']}/{$crit['min_scopus_pubs']}.";
        }

        if ($num($crit['min_corresponding_author']) > 0 && $num($kpiRow['num_corresponding']) < $num($crit['min_corresponding_author'])) {
            $failures[] = "Corresponding author count: {$kpiRow['num_corresponding']}/{$crit['min_corresponding_author']}.";
        }

        if ($num($crit['min_q1_q4']) > 0 && $num($kpiRow['num_q1_q4']) < $num($crit['min_q1_q4'])) {
            $failures[] = "Q1-Q4 publications: {$kpiRow['num_q1_q4']}/{$crit['min_q1_q4']}.";
        }

        if ($flt($crit['min_field_relevance']) > 0 && $flt($kpiRow['field_relevance_ratio']) < $flt($crit['min_field_relevance'])) {
            $failures[] = "Field relevance ratio: {$kpiRow['field_relevance_ratio']}/{$crit['min_field_relevance']}.";
        }

        if ($num($crit['min_citations']) > 0 && $num($kpiRow['scopus_citations']) < $num($crit['min_citations'])) {
            $failures[] = "Scopus citations: {$kpiRow['scopus_citations']}/{$crit['min_citations']}.";
        }

        if ($num($crit['min_h_index']) > 0 && $num($kpiRow['scopus_h_index']) < $num($crit['min_h_index'])) {
            $failures[] = "H-index: {$kpiRow['scopus_h_index']}/{$crit['min_h_index']}.";
        }

        if ($num($crit['min_consultations']) > 0 && $num($kpiRow['num_consultation']) < $num($crit['min_consultations'])) {
            $failures[] = "Consultations: {$kpiRow['num_consultation']}/{$crit['min_consultations']}.";
        }

        if ($num($crit['consultation_value']) > 0 && $num($kpiRow['consultation_value']) < $num($crit['consultation_value'])) {
            $failures[] = "Consultation value: {$kpiRow['consultation_value']}/{$crit['consultation_value']} RM.";
        }

        if ($num($crit['supervision_points']) > 0 && $num($kpiRow['supervision_points']) < $num($crit['supervision_points'])) {
            $failures[] = "Supervision points: {$kpiRow['supervision_points']}/{$crit['supervision_points']}.";
        }

        if ($num($crit['min_phd_graduated']) > 0 && $num($kpiRow['num_phd_graduated']) < $num($crit['min_phd_graduated'])) {
            $failures[] = "PhD graduated: {$kpiRow['num_phd_graduated']}/{$crit['min_phd_graduated']}.";
        }

        // Teaching load stored as a range string; take the lower bound
        // as the numeric requirement (matches dashboard display logic)
        $teachTarget = 0;
        $loadStr = (string)($crit['teaching_load'] ?? '');
        if (preg_match_all('/\d+/', $loadStr, $matches) && !empty($matches[0])) {
            $teachTarget = (int)min($matches[0]);
        }
        if ($teachTarget > 0 && $num($kpiRow['teaching_credits']) < $teachTarget) {
            $failures[] = "Teaching credits: {$kpiRow['teaching_credits']}/{$teachTarget}.";
        }

        // Admin role requirement (SYARAT ASAS for Trek 1-3 & Trek 4)
        $adminReq = strtolower(trim((string)($crit['admin_role_required'] ?? '')));
        if ($adminReq === 'yes') {
            $adminRole = trim((string)($profileRow['administrative_position'] ?? ''));
            if ($adminRole === '') {
                $failures[] = 'Administrative position is required for this track/grade (SYARAT ASAS).';
            } else {
                // Check tenure: must have held position for at least 6 months (1 term)
                $yearAdminStart = $profileRow['year_of_admin_position'] ?? null;
                if ($yearAdminStart) {
                    try {
                        // Create a date from the year (assume it's the starting year of the admin position)
                        $adminStartDate = \CodeIgniter\I18n\Time::parse("$yearAdminStart-01-01");
                        $monthsInPosition = $adminStartDate->difference(\CodeIgniter\I18n\Time::now())->getMonths();
                        // 1 term is typically 6 months
                        if ($monthsInPosition < 6) {
                            $failures[] = "Administrative position tenure: {$monthsInPosition} months / minimum 6 months (1 term) required.";
                        }
                    } catch (\Exception $e) {
                        $warnings[] = 'Unable to validate administrative position tenure; please verify your position start year.';
                    }
                } else {
                    $warnings[] = 'Administrative position start year is missing; unable to validate tenure requirement.';
                }
            }
        }

        // CPD completion requirement
        $cpdReq = strtolower(trim((string)($crit['cpd_completed'] ?? '')));
        if ($cpdReq === 'yes') {
            $cpdVal = isset($appRow['cpd_value']) ? (float)$appRow['cpd_value'] : 0.0;
            if ($cpdVal < 100.0) {
                $failures[] = "CPD requirement not met: {$cpdVal}% / 100%.";
            }
        }

        // Years in grade requirement
        $yearsReq = $num($crit['years_in_grade']);
        if ($yearsReq > 0) {
            $dateCurrent = $appRow['date_appointment_current'] ?? null;
            if ($dateCurrent) {
                try {
                    $yearsInGrade = Time::parse($dateCurrent)->difference(Time::now())->getYears();
                    if ($yearsInGrade < $yearsReq) {
                        $failures[] = "Years in current grade: {$yearsInGrade}/{$yearsReq}.";
                    }
                } catch (\Exception $e) {
                    $warnings[] = 'Unable to compute years in grade; please verify your appointment date.';
                }
            } else {
                $warnings[] = 'Appointment date (current position) is missing; unable to validate years in grade.';
            }
        }

        // Special criteria are free-text; surface as a warning for manual confirmation
        if (!empty($crit['special_criteria'])) {
            $warnings[] = 'Special criteria: ' . $crit['special_criteria'];
        }

        return [
            'ok' => empty($failures),
            'failures' => $failures,
            'warnings' => $warnings,
        ];
    }

    /**
     * Helper: format activity message for better display
     */
    protected function _formatActivityMessage($action, $description)
    {
        $messages = [
            'document_upload' => 'Uploaded ' . $description,
            'track_selection_saved' => 'Selected ' . str_replace('Track: ', '', $description),
            'promotion_form_submitted' => 'Applied for ' . str_replace('Position: ', '', ucwords(strtolower($description))),
            'profile_updated' => 'Updated personal information',
            'profile_details_updated' => 'Updated professional details',
            'test_activity' => 'System check completed',
        ];
        
        return $messages[$action] ?? ucwords(str_replace('_', ' ', $action));
    }

    /**
     * Helper function to get notifications based on role
     */
    protected function _getNotifications($role)
    {
        $notifications = [];

        // Try to read notifications from DB for the current user (if logged in)
        $session = session();
        $userId = $session->get('userId');

        try {
            $notifModel = new \App\Models\NotificationModel();

            if ($userId) {
                // Fetch recent (unread first) notifications for the user
                $rows = $notifModel->where('user_id', $userId)
                                   ->orderBy('is_read', 'ASC')
                                   ->orderBy('created_at', 'DESC')
                                   ->findAll(20);

                foreach ($rows as $r) {
                    // Provide a simple human-friendly time string (fallback to created_at)
                    $time = $r['created_at'] ?? null;
                    if ($time) {
                        $t = strtotime($time);
                        $diff = time() - $t;
                        if ($diff < 60) $timeStr = $diff . ' seconds ago';
                        elseif ($diff < 3600) $timeStr = floor($diff/60) . ' minutes ago';
                        elseif ($diff < 86400) $timeStr = floor($diff/3600) . ' hours ago';
                        else $timeStr = date('M j, Y', $t);
                    } else {
                        $timeStr = '';
                    }

                    $notifications[] = [
                            'id' => $r['id'],
                            'message' => $r['message'],
                            'time' => $timeStr,
                            'is_read' => isset($r['is_read']) ? (int)$r['is_read'] : 0,
                    ];
                }
            }
        } catch (\Exception $e) {
            // If DB is unavailable or table missing, fall back to lightweight mocks
            log_message('error', 'Failed to fetch notifications: ' . $e->getMessage());
        }

        // Fallback: if no notifications found and role-specific quick hints are useful,
        // show a minimal helper message (keeps UI consistent)
        if (empty($notifications)) {
            if (in_array($role, ['lecturer','dean','hr','admin'], true)) {
                $notifications[] = ['message' => 'No new notifications', 'time' => ''];
            }
        }

        return $notifications;
    }
    
    /**
     * Debug: return recent notification rows for the current user as JSON
     */
    public function debugNotifications()
    {
        $session = session();
        if (! $session->get('isLoggedIn')) {
            return $this->response->setStatusCode(403)->setJSON(['success' => false, 'message' => 'Not logged in']);
        }

        $userId = $session->get('userId');
        try {
            $notifModel = new \App\Models\NotificationModel();
            $rows = $notifModel->where('user_id', $userId)
                               ->orderBy('created_at', 'DESC')
                               ->findAll(50);
            return $this->response->setJSON(['success' => true, 'count' => count($rows), 'rows' => $rows]);
        } catch (\Exception $e) {
            log_message('error', 'debugNotifications failed: ' . $e->getMessage());
            return $this->response->setStatusCode(500)->setJSON(['success' => false, 'message' => 'Failed to query notifications']);
        }
    }
    
    /**
     * Generate PDF - shared method for preview and download
     */
    protected function generatePDF($forceDownload = false)
    {
        $session = session();
        $userId = $session->get('userId');
        $userModel = new UserModel();
        $profileModel = new UserProfileModel();
        $appModel = new PromotionApplicationModel();
        $evalModel = new \App\Models\ExternalEvaluatorModel();

        // Fetch user data
        $user = $userModel->find($userId);
        $profile = $profileModel->getProfile($userId);
        $application = $appModel->where('user_id', $userId)->first();
        
        // Fetch only HR-approved evaluators (max 3)
        $evaluators = $evalModel
            ->where('user_id', $userId)
            ->where('hr_selected', 1)
            ->orderBy('hr_selected_order', 'ASC')
            ->limit(3)
            ->findAll();

        // Derive display-friendly values for the report
        $statusMap = [
            'draft' => 'Draft',
            'pending_dean' => 'Pending Dean Verification',
            'pending_hr' => 'Pending HR Verification',
            'pending_committee' => 'Pending Committee Review',
            'approved' => 'Approved',
            'rejected' => 'Rejected',
        ];

        $statusKey = $application['status'] ?? '';
        $statusLabel = $statusMap[$statusKey] ?? 'Under Review';

        $submissionDate = isset($application['created_at'])
            ? date('d M Y', strtotime($application['created_at']))
            : '—';

        $deanDecision = 'Pending';
        if (!empty($application['dean_decision_date'])) {
            $deanDecision = $statusKey === 'rejected' ? 'Rejected' : 'Verified';
        }
        $deanDate = !empty($application['dean_decision_date'])
            ? date('d M Y', strtotime($application['dean_decision_date']))
            : '—';

        $hrDecision = 'Pending';
        if (!empty($application['hr_decision_date'])) {
            if ($statusKey === 'approved') {
                $hrDecision = 'Approved';
            } elseif ($statusKey === 'rejected') {
                $hrDecision = 'Rejected';
            } else {
                $hrDecision = 'Verified';
            }
        }
        $hrDate = !empty($application['hr_decision_date'])
            ? date('d M Y', strtotime($application['hr_decision_date']))
            : '—';

        $contactPhone = $application['mobile_phone_no'] ?? $profile['phone_mobile'] ?? null;
        $officePhone = $application['office_phone_no'] ?? null;
        $responsibilityCentre = $application['responsibility_centre'] ?? ($user['faculty'] ?? null);

        // Prepare data for PDF
        $data = [
            'user' => $user,
            'profile' => $profile,
            'application' => $application,
            'evaluators' => $evaluators,
            'generated_date' => date('d M Y, h:i A'),
            'statusLabel' => $statusLabel,
            'submissionDate' => $submissionDate,
            'deanDecision' => $deanDecision,
            'deanDate' => $deanDate,
            'hrDecision' => $hrDecision,
            'hrDate' => $hrDate,
            'contactPhone' => $contactPhone,
            'officePhone' => $officePhone,
            'responsibilityCentre' => $responsibilityCentre,
        ];

        // Load view and convert to HTML
        $html = view('pdf/promotion_report', $data);

        // Generate PDF using Dompdf
        $dompdf = new \Dompdf\Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        // Output PDF - inline for preview, attachment for download
        $filename = 'Promotion_Report_' . $user['staff_id'] . '_' . date('Ymd') . '.pdf';
        $dompdf->stream($filename, ['Attachment' => $forceDownload]);
    }

    /**
     * Get promotion requirements checklist for dashboard display
     * Focuses on administrative & completion requirements (KPI metrics shown in Overall Progress)
     */
    protected function _getPromotionRequirements($userId, $appRow, $trackRow, $kpiRow, $crit, $profileRow)
    {
        $requirements = [];
        $evalModel = new \App\Models\ExternalEvaluatorModel();

        // Helper: derive grade & track labels
        $grade = strtoupper((string) ($crit['promotion_target'] ?? ($appRow['gred'] ?? '')));
        $trackKey = $trackRow['selected_track'] ?? '';
        $trackLabelMap = [
            'general'    => 'General',
            'teaching'   => 'Teaching',
            'research'   => 'Research',
            'leadership' => 'Leadership',
        ];
        $trackLabel = $trackLabelMap[$trackKey] ?? ($trackKey ? ucfirst($trackKey) : 'General');

        // 1. Grants Requirement (show value by discipline + external/internal counts)
        $ext_grants = (int) ($kpiRow['num_external_grants'] ?? 0);
        $int_grants = (int) ($kpiRow['num_internal_grants'] ?? 0);
        $num_grants = $ext_grants + $int_grants;
        $min_grants = (int) ($crit['min_grants'] ?? 0);

        $minGrantValue   = (int) ($crit['min_grant_value'] ?? 0);      // required RM by criteria
        $totalGrantValue = (int) ($kpiRow['total_grant_value'] ?? 0);   // actual RM from KPI

        if ($minGrantValue > 0) {
            // Simplified text: only show required RM value, without discipline label
            $targetText = sprintf(
                'RM %s total grant value',
                number_format($minGrantValue, 0, '.', ',')
            );
        } else {
            // Fallback to grade/track text if value threshold is not configured
            $targetText = $min_grants > 0
                ? sprintf('%d total grants (%s, %s track)', $min_grants, $grade ?: 'Target grade', $trackLabel)
                : sprintf('Based on criteria for %s, %s track', $grade ?: 'target grade', $trackLabel);
        }

        $actualText = sprintf(
            'RM %s | External: %d | Internal: %d',
            number_format($totalGrantValue, 0, '.', ','),
            $ext_grants,
            $int_grants
        );

        // Met only when both count and value thresholds (if defined) are satisfied
        $grantsMet = true;
        if ($min_grants > 0 && $num_grants < $min_grants) {
            $grantsMet = false;
        }
        if ($minGrantValue > 0 && $totalGrantValue < $minGrantValue) {
            $grantsMet = false;
        }

        $requirements[] = [
            'name'   => 'Grants (External + Internal)',
            'actual' => $actualText,
            'target' => $targetText,
            'met'    => $grantsMet,
            'icon'   => 'bi-cash-coin',
        ];

        // 1b. Publication (Scopus) Requirement
        $scopus_pubs   = (int) ($kpiRow['num_scopus'] ?? 0);
        $min_scopus    = (int) ($crit['min_scopus_pubs'] ?? 0);
        if ($min_scopus > 0) {
            $requirements[] = [
                'name'   => 'Publication (Scopus)',
                'actual' => $scopus_pubs,
                'target' => $min_scopus,
                'met'    => $scopus_pubs >= $min_scopus,
                'icon'   => 'bi-journal-check',
            ];
        }
        
        // 2. PhD Graduated Requirement
        $phd_grad = (int)($kpiRow['num_phd_graduated'] ?? 0);
        $min_phd = (int)($crit['min_phd_graduated'] ?? 0);
        $requirements[] = [
            'name' => 'PhD Graduated',
            'actual' => $phd_grad,
            'target' => $min_phd,
            'met' => $phd_grad >= $min_phd,
            'icon' => 'bi-mortarboard'
        ];

        // 3. Supervision Mod (A/B/C) based on supervision points
        $supervision_points = (int) ($kpiRow['supervision_points'] ?? 0);
        $min_supervision    = (int) ($crit['supervision_points'] ?? 0);
        $modTypeRaw         = $kpiRow['mod_type'] ?? null;
        $modPoints          = $kpiRow['mod_points'] ?? null;

        if ($min_supervision > 0) {
            $modLabel = 'Mod ' . strtoupper((string) ($modTypeRaw ?: 'A'));
            $actualPoints = $modPoints !== null ? (float) $modPoints : (float) $supervision_points;

            $requirements[] = [
                'name'   => 'Supervision (' . $modLabel . ')',
                'actual' => $actualPoints,
                'target' => (float) $min_supervision,
                'met'    => $actualPoints >= (float) $min_supervision,
                'icon'   => 'bi-people-fill',
            ];
        }

        // 3b. Consultation Requirement (total consultations and value)
        $num_consults       = (int) ($kpiRow['num_consultation'] ?? 0);
        $min_consults       = (int) ($crit['min_consultations'] ?? 0);
        $minConsultValue    = (int) ($crit['consultation_value'] ?? 0);
        $totalConsultValue  = (int) ($kpiRow['consultation_value'] ?? 0);

        if ($min_consults > 0 || $minConsultValue > 0) {
            if ($minConsultValue > 0) {
                $consultTargetText = sprintf(
                    'RM %s total consultation value',
                    number_format($minConsultValue, 0, '.', ',')
                );
            } else {
                $consultTargetText = $min_consults > 0
                    ? sprintf('%d consultations', $min_consults)
                    : 'Based on consultation criteria';
            }

            // Show only total consultation value for the current figure
            $consultActualText = sprintf(
                'RM %s',
                number_format($totalConsultValue, 0, '.', ',')
            );

            $consultMet = true;
            if ($min_consults > 0 && $num_consults < $min_consults) {
                $consultMet = false;
            }
            if ($minConsultValue > 0 && $totalConsultValue < $minConsultValue) {
                $consultMet = false;
            }

            $requirements[] = [
                'name'   => 'Consultation',
                'actual' => $consultActualText,
                'target' => $consultTargetText,
                'met'    => $consultMet,
                'icon'   => 'bi-briefcase',
            ];
        }
        
        // 4. Field Relevance Ratio
        $field_ratio = (float)($kpiRow['field_relevance_ratio'] ?? 0);
        $min_ratio = (float)($crit['min_field_relevance'] ?? 0.5);
        $requirements[] = [
            'name' => 'Field Relevance Ratio',
            'actual' => number_format($field_ratio, 2),
            'target' => number_format($min_ratio, 2),
            'met' => $field_ratio >= $min_ratio,
            'icon' => 'bi-percent'
        ];
        
        // 5. CPD Requirement
        $cpd_val = (float)($profileRow['cpd_value'] ?? ($appRow['cpd_value'] ?? 0));
        $min_cpd = (float)($crit['cpd_completed'] ?? 0);
        $requirements[] = [
            'name' => 'CPD Completion (%)',
            'actual' => number_format($cpd_val, 1),
            'target' => number_format($min_cpd, 1),
            'met' => $cpd_val >= $min_cpd,
            'icon' => 'bi-book-fill'
        ];
        
        // 6. Years in Grade
        $years_grade = (int)($kpiRow['years_in_grade'] ?? 0);
        // Fallback: compute from current appointment date if KPI value is missing/zero
        if ($years_grade <= 0 && !empty($appRow['date_appointment_current'])) {
            try {
                $dt = Time::parse($appRow['date_appointment_current']);
                $months = Time::now()->difference($dt)->getMonths();
                $years_grade = (int) floor(max(0, $months) / 12); // clamp to avoid negative if date is in the future
            } catch (\Exception $e) {
                $years_grade = max(0, $years_grade); // ensure non-negative on parse failure
            }
        }
        $years_grade = max(0, $years_grade); // final clamp to non-negative
        $min_years = (int)($crit['years_in_grade'] ?? 0);
        $requirements[] = [
            'name' => 'Years in Grade',
            'actual' => $years_grade,
            'target' => $min_years,
            'met' => $years_grade >= $min_years,
            'icon' => 'bi-calendar-event'
        ];
        
        // 7. Administrative Position (if required)
        if (strtolower($crit['admin_role_required'] ?? 'no') === 'yes') {
            $admin_role = trim($profileRow['administrative_position'] ?? '');
            $year_admin = $profileRow['year_of_admin_position'] ?? '';

            $admin_met = !empty($admin_role);
            $tenure_months = 0;
            if ($admin_met && !empty($year_admin)) {
                // If the field looks like a small number (e.g., 3 = years of tenure), treat it as years.
                if (is_numeric($year_admin) && (float)$year_admin < 50) {
                    $tenure_months = (float)$year_admin * 12.0;
                } else {
                    // Otherwise treat it as a starting year and compute tenure
                    try {
                        $start = Time::parse($year_admin . '-01-01');
                        $tenure_months = Time::now()->difference($start)->getMonths();
                    } catch (\Exception $e) {
                        $tenure_months = 0;
                    }
                }
                $admin_met = $tenure_months >= 6;
            }

            // Build a cleaner display for the current value
            $admin_display = 'Not filled';
            if (!empty($admin_role)) {
                if ($tenure_months > 0) {
                    $years_display = round($tenure_months / 12, 1);
                    $admin_display = "$admin_role ({$years_display} yrs)";
                } elseif (!empty($year_admin)) {
                    $admin_display = "$admin_role ({$year_admin})";
                } else {
                    $admin_display = $admin_role;
                }
            }

            $requirements[] = [
                'name' => 'Administrative Position',
                'actual' => $admin_display,
                'target' => '6+ months tenure',
                'met' => $admin_met,
                'icon' => 'bi-briefcase-fill'
            ];
        }
        
        // 8. Track Selection
        $track_selected = !empty($trackRow['selected_track']);
        $requirements[] = [
            'name' => 'Track Selection',
            'actual' => $track_selected ? ucfirst($trackRow['selected_track']) : 'Not selected',
            'target' => 'Required',
            'met' => $track_selected,
            'icon' => 'bi-signpost-split'
        ];
        
        // 9. External Evaluators
        $eval_count = $evalModel->where('user_id', $userId)->countAllResults();
        $requirements[] = [
            'name' => 'External Evaluators',
            'actual' => $eval_count,
            'target' => 10,
            'met' => $eval_count >= 10,
            'icon' => 'bi-person-check'
        ];
        
        // Calculate completion percentage
        $total_reqs = count($requirements);
        $met_reqs = count(array_filter($requirements, fn($r) => $r['met']));
        $completion_percent = $total_reqs > 0 ? (int)round(($met_reqs / $total_reqs) * 100) : 0;
        
        return [
            'items' => $requirements,
            'total' => $total_reqs,
            'met' => $met_reqs,
            'completion_percent' => $completion_percent
        ];
    }
}