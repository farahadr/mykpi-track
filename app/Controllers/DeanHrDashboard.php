<?php

namespace App\Controllers;

use App\Controllers\Dashboard;
use App\Models\UserDocumentModel;
use App\Models\TrackSelectionModel;
use App\Models\PromotionApplicationModel;
use App\Models\UserModel;
use App\Models\UserProfileModel;
use App\Models\FacultyModel;
use App\Services\ExternalDashboardService;

class DeanHrDashboard extends Dashboard
{
    /**
     * Dean/HR dashboard page (moved from Dashboard::index).
     */
    public function index()
    {
        $session = session();
        if (!$session->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        helper('url');
        $role = $session->get('role');

        // Only dean & hr should reach here; others go back to main dashboard.
        if (!in_array($role, ['dean', 'hr'], true)) {
            return redirect()->to('/dashboard');
        }

        $current_path = uri_string();
        if ($current_path === '/' || $current_path === 'dashboard') {
            $current_path = 'dashboard';
        }

        // --- Initialize shared variables (to avoid undefined index notices) ---
        $pending_applications = [];
        $history_applications = [];
        $evidencePercent = 0;
        $gradeData = ['DS52' => 0, 'DS54' => 0, 'VK7' => 0, 'other' => 0];

        // HR specific variables
        $facultyMapping = [];
        $faculty_stats = [];
        $total_applicants = 0;
        $hr_applicants = [];
        $selected_faculty = null;
        $pendingDays = 0;

        $appModel = new PromotionApplicationModel();

        // ====================================================
        // LOGIC FOR DEAN
        // ====================================================
        if ($role === 'dean') {
            $page_content = 'dashboard/dean_partial';

            $deanFaculty = $session->get('faculty');
            if (empty($deanFaculty)) {
                try {
                    $userModel = new UserModel();
                    $me = $userModel->find($session->get('userId'));
                    if (!empty($me['faculty'])) {
                        $deanFaculty = $me['faculty'];
                    }
                } catch (\Exception $e) {
                    log_message('error', 'Failed to read dean faculty from user model: ' . $e->getMessage());
                }
            }

            // 1. Get Pending Applications (Action Items)
            $builder = $appModel->db->table('promotion_applications as app');
            $builder->select('app.user_id, users.name, users.staff_id, app.updated_at as submitted_at');
            $builder->join('users', 'users.id = app.user_id');
            $builder->where('app.status', 'pending_dean');
            if (!empty($deanFaculty)) {
                $builder->where('users.faculty', $deanFaculty);
            }
            $builder->orderBy('app.updated_at', 'ASC');
            $pending_applications = $builder->get()->getResultArray();

            // 2. Get Applicants by Target Grade (only open positions DS54, VK7)
            $chartBuilder = $appModel->db->table('promotion_applications as app');
            $chartBuilder->select('app.gred as grade, COUNT(app.id) as count');
            $chartBuilder->join('users', 'users.id = app.user_id');
            if (!empty($deanFaculty)) {
                $chartBuilder->where('users.faculty', $deanFaculty);
            }
            // Align with approval history: exclude draft and pending_dean
            $chartBuilder->whereNotIn('app.status', ['draft', 'pending_dean']);
            $chartBuilder->whereIn('app.gred', ['DS54', 'VK7']);
            $chartBuilder->groupBy('app.gred');
            $results = $chartBuilder->get()->getResultArray();

            // Reset grade buckets (only open positions)
            $gradeData = ['DS54' => 0, 'VK7' => 0];
            foreach ($results as $row) {
                $gradeRaw = (string)($row['grade'] ?? '');
                $norm = strtoupper(trim($gradeRaw));
                $count = (int)$row['count'];

                if ($norm === 'DS54') {
                    $gradeData['DS54'] += $count;
                } elseif ($norm === 'VK7') {
                    $gradeData['VK7'] += $count;
                }
            }

            try {
                $extSvc = new ExternalDashboardService();
                $ext = $extSvc->getExternalData();
                if (!empty($ext['data']) && is_array($ext['data'])) {
                    $external = $ext['data'];
                    // merge gradeData: augment local counts
                    if (!empty($external['gradeData']) && is_array($external['gradeData'])) {
                        foreach ($external['gradeData'] as $g => $c) {
                            $norm = strtoupper(preg_replace('/[^A-Z0-9]/', '', (string)$g));
                            if (in_array($norm, ['DS52', 'DS54', 'VK7'])) {
                                $gradeData[$norm] = ($gradeData[$norm] ?? 0) + (int)$c;
                            } else {
                                $gradeData['other'] = ($gradeData['other'] ?? 0) + (int)$c;
                            }
                        }
                    }
                    // merge pending applications count
                    if (isset($external['pending_applications'])) {
                        $data['external_pending'] = (int)$external['pending_applications'];
                    }
                    // expose a fetched_at if present
                    if (!empty($ext['fetched_at'])) {
                        $data['external_fetched_at'] = $ext['fetched_at'];
                    }
                    $data['external_source'] = $ext['source'] ?? 'remote';
                }
            } catch (\Exception $e) {
                log_message('error', 'ExternalDashboardService failed: ' . $e->getMessage());
                $data['external_source'] = 'error';
            }

            // 2b. Get Applicants by Department and Grade (for stacked bar chart)
            $deptBuilder = $appModel->db->table('promotion_applications as app');
            $deptBuilder->select('users.department as department, app.gred as grade, COUNT(app.id) as count');
            $deptBuilder->join('users', 'users.id = app.user_id');
            if (!empty($deanFaculty)) {
                $deptBuilder->where('users.faculty', $deanFaculty);
            }
            $deptBuilder->whereNotIn('app.status', ['draft', 'pending_dean']);
            $deptBuilder->whereIn('app.gred', ['DS54', 'VK7']);
            $deptBuilder->groupBy('users.department, app.gred');
            $deptResults = $deptBuilder->get()->getResultArray();

            $deptGradeMap = [];
            foreach ($deptResults as $row) {
                $dept = trim((string)($row['department'] ?? 'Unknown'));
                if ($dept === '') {
                    $dept = 'Unknown';
                }
                $grade = strtoupper(trim((string)($row['grade'] ?? '')));
                $count = (int)($row['count'] ?? 0);

                if (!isset($deptGradeMap[$dept])) {
                    $deptGradeMap[$dept] = ['DS54' => 0, 'VK7' => 0];
                }
                if (in_array($grade, ['DS54', 'VK7'], true)) {
                    $deptGradeMap[$dept][$grade] += $count;
                }
            }

            if (!empty($deanFaculty)) {
                $allDepts = $this->getFacultyDepartmentsForDean($deanFaculty);
                foreach ($allDepts as $deptName) {
                    if (!isset($deptGradeMap[$deptName])) {
                        $deptGradeMap[$deptName] = ['DS54' => 0, 'VK7' => 0];
                    }
                }
            }

            // Keep department labels ordered alphabetically for a
            // predictable chart layout.
            if (!empty($deptGradeMap)) {
                ksort($deptGradeMap, SORT_NATURAL | SORT_FLAG_CASE);
            }

            $deptGradeLabels = array_keys($deptGradeMap);
            $deptGradeSeries = [
                'DS54' => [],
                'VK7'  => [],
            ];
            foreach ($deptGradeLabels as $deptName) {
                $deptGradeSeries['DS54'][] = $deptGradeMap[$deptName]['DS54'] ?? 0;
                $deptGradeSeries['VK7'][]  = $deptGradeMap[$deptName]['VK7'] ?? 0;
            }

            // 3. Get Application History (Processed Items)
            $histBuilder = $appModel->db->table('promotion_applications as app');
            $histBuilder->select('app.user_id, users.name, users.staff_id, app.status, app.dean_decision_date');
            $histBuilder->join('users', 'users.id = app.user_id');
            if (!empty($deanFaculty)) {
                $histBuilder->where('users.faculty', $deanFaculty);
            }
            // Show anything that is NOT draft and NOT pending_dean (meaning it moved past Dean)
            $histBuilder->whereNotIn('app.status', ['draft', 'pending_dean']);
            $histBuilder->orderBy('app.dean_decision_date', 'DESC');
            $history_applications = $histBuilder->get()->getResultArray();

            log_message('debug', 'Dean Faculty: ' . ($deanFaculty ?? 'NOT SET') . ' | History Count: ' . count($history_applications));

        // ====================================================
        // LOGIC FOR HR
        // ====================================================
        } elseif ($role === 'hr') {
            $page_content = 'dashboard/hr_partial';

            // 1. Build Faculty Mapping dynamically from admin-managed faculties table
            $facultyModel = new FacultyModel();
            $facultyRows  = $facultyModel->orderBy('name', 'ASC')->findAll();
            $facultyMapping = [];
            $faculty_stats  = [];

            // Legacy short codes (fallback when faculties.code is empty)
            $legacyShortCodes = [
                'Faculty of Languages and Communications UPSI'              => 'FBK',
                'Faculty of Computing and Meta-Technology UPSI'            => 'FKMT',
                'Faculty of Human Development UPSI'                        => 'FPM',
                'Faculty of Sciences and Mathematics UPSI'                 => 'FSM',
                'Faculty of Management and Economics UPSI'                 => 'FPE',
                'Faculty of Human Sciences UPSI'                           => 'FSK',
                'Faculty of Art, Sustainability and Creative Industry UPSI'=> 'FSKIK',
                'Faculty of Music and Performing Arts UPSI'                => 'FMSP',
                'Faculty of Sports Sciences and Coaching UPSI'             => 'FSSK',
                'Faculty of Technical and Vocational UPSI'                 => 'FTV',
            ];

            foreach ($facultyRows as $facRow) {
                $fullName = trim((string)($facRow['name'] ?? ''));
                if ($fullName === '') {
                    continue;
                }

                if (in_array($fullName, $legacyShortCodes, true)) {
                    continue;
                }
                $short = trim((string)($facRow['code'] ?? ''));
                if ($short === '' && isset($legacyShortCodes[$fullName])) {
                    $short = $legacyShortCodes[$fullName];
                }
                if ($short === '') {
                    $short = $fullName;
                }
                $facultyMapping[$fullName] = $short;
                $faculty_stats[$fullName]  = 0;
            }

            // 2. Get Statistics (Count by Faculty)
            $builder = $appModel->db->table('promotion_applications as app');
            $builder->select('users.faculty, COUNT(app.id) as count');
            $builder->join('users', 'users.id = app.user_id');
            $builder->where('app.status !=', 'draft');
            $builder->groupBy('users.faculty');
            $results = $builder->get()->getResultArray();

            foreach ($results as $row) {
                $facName = trim((string)($row['faculty'] ?? ''));
                $count   = (int)($row['count'] ?? 0);
                if ($facName === '') {
                    continue;
                }

                // If a faculty appears in applications but is not yet in the
                // faculties table, include it with its full name as the label.
                if (!array_key_exists($facName, $faculty_stats)) {
                    $facultyMapping[$facName] = $facName;
                    $faculty_stats[$facName]  = 0;
                }

                $faculty_stats[$facName] = $count;
                $total_applicants       += $count;
            }

            // 4. Get Applicant List (Filtered)
            // Use global request service to avoid null $this->request in some contexts
            $selected_faculty = service('request')->getGet('faculty');

            $listBuilder = $appModel->db->table('promotion_applications as app');
            $listBuilder->select('app.user_id, users.name, users.staff_id, users.faculty, app.status, app.updated_at');
            $listBuilder->join('users', 'users.id = app.user_id');
            $listBuilder->where('app.status !=', 'draft');

            if ($selected_faculty) {
                $listBuilder->where('users.faculty', $selected_faculty);
            }

            $listBuilder->orderBy('app.updated_at', 'DESC');
            $hr_applicants = $listBuilder->get()->getResultArray();

            // 5. Get Grade Overview (by target grade, restricted to open positions DS54/VK7)
            $gradeBuilder = $appModel->db->table('promotion_applications as app');
            $gradeBuilder->select('app.gred as grade, COUNT(app.id) as count');
            $gradeBuilder->join('users', 'users.id = app.user_id');
            $gradeBuilder->whereNotIn('app.status', ['draft']);
            $gradeBuilder->whereIn('app.gred', ['DS54', 'VK7']);
            if ($selected_faculty) {
                $gradeBuilder->where('users.faculty', $selected_faculty);
            }
            $gradeBuilder->groupBy('app.gred');
            $gradeRows = $gradeBuilder->get()->getResultArray();

            $hrGradeData = ['DS54' => 0, 'VK7' => 0];
            foreach ($gradeRows as $row) {
                $gradeRaw = (string)($row['grade'] ?? '');
                $norm = strtoupper(preg_replace('/[^A-Z0-9]/', '', $gradeRaw));
                $count = (int)($row['count'] ?? 0);
                if ($norm === 'DS54') {
                    $hrGradeData['DS54'] += $count;
                } elseif ($norm === 'VK7') {
                    $hrGradeData['VK7'] += $count;
                }
            }
        }

        // --- Prepare Final Data Array ---
        $data = [
            'name'          => $session->get('name'),
            'role'          => $role,
            'current_path'  => $current_path,
            'page_content'  => $page_content,
            'page_title'    => 'Dashboard',
            'notifications' => $this->_getNotifications($role),
            'breadcrumbs'   => [
                ['name' => 'Home', 'url' => '/dashboard'],
                ['name' => 'Dashboard', 'url' => '/dashboard', 'active' => true],
            ],
            'recentActivities' => $recentActivities ?? [],
            'allActivities'    => $allActivities ?? [],
            'pending_days'     => $pendingDays,
            'evidence_uploaded' => $uploadedCount ?? 0,
            'evidence_total'    => $totalSteps ?? 21,
            'evidence_percent'  => $evidencePercent,
            // Dean Data
            'pending_applications' => $pending_applications,
            'history_applications' => $history_applications,
            'gradeData'            => $gradeData,
            'deptGradeLabels'      => $deptGradeLabels ?? [],
            'deptGradeSeries'      => $deptGradeSeries ?? ['DS54' => [], 'VK7' => []],
            // HR Data
            'faculty_mapping'  => $facultyMapping,
            'faculty_stats'    => $faculty_stats,
            'total_applicants' => $total_applicants,
            'hr_applicants'    => $hr_applicants,
            'selected_faculty' => $selected_faculty,
            'hr_gradeData'     => $hrGradeData ?? ['DS52' => 0, 'DS54' => 0, 'VK7' => 0, 'other' => 0],
        ];

        return view('dashboard_view', $data);
    }

    /**
     * Returns the list of departments for a given dean faculty name,
     * ensuring the department-level chart always lists all
     * departments, even when some have zero applications.
     */
    private function getFacultyDepartmentsForDean(?string $facultyName): array
    {
        if (empty($facultyName)) {
            return [];
        }

        // Stored faculty names typically include the trailing
        // "UPSI"; normalise by stripping it so we can match the
        // base faculty name used in the mapping below.
        $base = trim((string) $facultyName);
        $base = preg_replace('/\s*UPSI$/', '', $base);

        $map = [
            'Faculty of Languages and Communications' => [
                'Department of Malay Language and Literature',
                'Department of English Language and Literature',
                'Department of Communication and Media',
                'Department of Ethnic Languages',
                'Department of Modern Languages (Arabic / Chinese / Tamil Programs)',
            ],
            'Faculty of Human Development' => [
                'Department of Educational Studies',
                'Department of Early Childhood Education',
                'Department of Psychology',
                'Department of Special Education',
                'Department of Guidance and Counselling',
            ],
            'Faculty of Sciences and Mathematics' => [
                'Department of Biology',
                'Department of Physics',
                'Department of Chemistry',
                'Department of Mathematics',
            ],
            'Faculty of Management and Economics' => [
                'Department of Economics',
                'Department of Educational Management',
                'Department of Accounting and Finance',
                'Department of Business Management and Entrepreneurship',
            ],
            'Faculty of Human Sciences' => [
                'Department of Geography and Environment',
                'Department of History',
                'Department of Islamic Studies',
                'Department of Malaysian Studies',
                'Department of Moral, Civic, and Character Education',
            ],
            'Faculty of Art, Sustainability and Creative Industry' => [
                'Department of Creative Multimedia',
                'Department of Art and Design',
            ],
            'Faculty of Music and Performing Arts' => [
                'Department of Music and Music Education',
                'Department of Performing Arts',
            ],
            'Faculty of Sports Sciences and Coaching' => [
                'Department of Physical Education and Sports Science',
                'Department of Coaching Science',
                'Department of Health Sciences',
            ],
            'Faculty of Technical and Vocational' => [
                'Department of Agricultural Science',
                'Department of Engineering Technology',
                'Department of Hospitality and Consumer Science',
            ],
            'Faculty of Computing and Meta-Technology' => [
                'Department of Computer Science and Digital Technology (SKTD)',
                'Department of Software Engineering and Smart Technology (KPTP)',
            ],
        ];

        return $map[$base] ?? [];
    }

    /**
     * Dean's/HR page for reviewing a specific lecturer's application.
     * Handles both search (Case 2) and reviewing (Case 1).
     */
    public function applicationDocument()
    {
        $session = session();
        if (!$session->get('isLoggedIn')) {
            return redirect()->to('/login');
        }
        if (!in_array($session->get('role'), ['dean', 'hr'])) {
            return redirect()->to('/dashboard')->with('error', 'Access denied.');
        }

        $role = $session->get('role');

        $data = [
            'name'          => $session->get('name'),
            'role'          => $role,
            'current_path'  => 'application/document',
            'page_title'    => 'Application and Document',
            'page_subtitle' => 'Search and review promotion applications and documents',
            'breadcrumbs'   => [
                ['name' => 'Home', 'url'  => '/dashboard'],
                ['name' => 'Application and Document', 'url' => '/application/document', 'active' => true],
            ],
            'notifications' => $this->_getNotifications($role),
        ];

        $searchQuery    = $this->request->getGet('search');
        $lecturerUserId = $this->request->getGet('user_id');

        $userModel = new UserModel();

        if ($lecturerUserId) {
            // --- CASE 1: We have a user_id, show the wizard ---
            $applicant = $userModel->find($lecturerUserId);
            if (!$applicant) {
                return redirect()->to('/application/document')->with('error', 'Applicant not found.');
            }

            $data['applicant'] = $applicant;

            // --- WIZARD STEP LOGIC ---
            $step = $this->request->getGet('step') ?? 'documents';
            $data['current_step'] = $step;

            $docModel     = new UserDocumentModel();
            $trackModel   = new TrackSelectionModel();
            $promoModel   = new PromotionApplicationModel();
            $profileModel = new UserProfileModel();

            // Pass all data for the applicant
            // HR can only see documents once the Dean has approved them,
            // except for Publication, Research and Consultation, which are
            // visible regardless of Dean status.
            if ($session->get('role') === 'hr') {
                $allDocs = $docModel
                    ->where('user_id', $lecturerUserId)
                    ->findAll();

                $visibleDocs = [];
                foreach ($allDocs as $doc) {
                    $type = $doc['document_type'] ?? '';
                    if (in_array($type, ['publication', 'research', 'research-geran-luar', 'research-geran-dalam', 'consultation'], true)) {
                        $visibleDocs[] = $doc;
                    } else {
                        if (($doc['dean_status'] ?? '') === 'approved') {
                            $visibleDocs[] = $doc;
                        }
                    }
                }
                $data['applicant_documents'] = $visibleDocs;
            } else {
                $data['applicant_documents'] = $docModel
                    ->where('user_id', $lecturerUserId)
                    ->findAll();
            }

            // Load external evaluators list (if any) for this applicant so HR can choose
            try {
                $evalModel = new \App\Models\ExternalEvaluatorModel();
                $savedEvaluators = $evalModel->where('user_id', $lecturerUserId)->findAll();
                $evaluators = [];
                foreach ($savedEvaluators as $idx => $row) {
                    $evaluators[$idx] = [
                        'name' => $row['evaluator_name'] ?? '',
                        'file' => $row['cv_filename'] ?? null,
                        'path' => $row['cv_filepath'] ?? null,
                    ];
                }
                $data['evaluators'] = $evaluators;
            } catch (\Exception $e) {
                $data['evaluators'] = [];
            }

            // Load any HR selections already made for this applicant (so checkboxes can be pre-checked)
            try {
                $evalModel = new \App\Models\ExternalEvaluatorModel();
                $selectedEvaluators = $evalModel
                    ->where('user_id', $lecturerUserId)
                    ->where('hr_selected', 1)
                    ->orderBy('hr_selected_order', 'ASC')
                    ->findAll();

                $selectedSlots = [];
                if (!empty($selectedEvaluators)) {
                    $allEvaluators = $evalModel
                        ->where('user_id', $lecturerUserId)
                        ->orderBy('id', 'ASC')
                        ->findAll();

                    $idToIndex = [];
                    foreach ($allEvaluators as $idx => $ev) {
                        $idToIndex[$ev['id']] = $idx;
                    }

                    foreach ($selectedEvaluators as $selEv) {
                        if (isset($idToIndex[$selEv['id']])) {
                            $selectedSlots[] = $idToIndex[$selEv['id']];
                        }
                    }
                }

                $data['hr_selected_slots'] = $selectedSlots;
            } catch (\Exception $e) {
                $data['hr_selected_slots'] = [];
            }

            $data['applicant_track']     = $trackModel->getSelection($lecturerUserId);
            $data['applicant_promotion'] = $promoModel->getApplication($lecturerUserId);
            $data['applicant_profile']   = $profileModel->getProfile($lecturerUserId);
            $data['lecturerUserId']      = $lecturerUserId;

            $applicationStatus           = $data['applicant_promotion']['status'] ?? 'draft';
            $data['application_status']  = $applicationStatus;
            // HR can only view once Dean has completed their stage; block 'pending_dean'.
            if ($session->get('role') === 'hr' && $applicationStatus === 'pending_dean') {
                return redirect()->to('/kpi/faculty')
                    ->with('error', 'This application is still pending Dean approval.');
            }

            $data['hr_can_edit']         = ($session->get('role') === 'hr' && $applicationStatus === 'pending_hr');

            $data['page_content'] = 'approvals/review_wizard_view';

        } elseif ($searchQuery) {
            // --- CASE 2: We have a search query ---
            $data['search_results'] = $userModel
                ->where('role', 'lecturer')
                ->groupStart()
                    ->like('name', $searchQuery)
                    ->orLike('staff_id', $searchQuery)
                ->groupEnd()
                ->findAll();

            $data['search_query'] = $searchQuery;
            $data['page_content'] = 'approvals/application_search_view';

        } else {
            // --- CASE 2 (Entry): No user_id, no search. Just show search page. ---
            $data['page_content'] = 'approvals/application_search_view';
        }

        return view('dashboard_view', $data);
    }

    /**
     * Handles downloading a specific document for the Dean/HR.
     */
    public function downloadApplicantDocument($docId)
    {
        $session = session();
        if (!$session->get('isLoggedIn')) {
            return redirect()->to('/login');
        }
        if (!in_array($session->get('role'), ['dean', 'hr'])) {
            return redirect()->to('/dashboard')->with('error', 'Access denied.');
        }

        $docModel = new UserDocumentModel();
        $document = $docModel->find($docId);

        if (!$document) {
            return redirect()->to('/application/document')->with('error', 'Document not found.');
        }

        $path = $document['filepath'];

        // Prefer absolute path as stored; if missing and looks relative,
        // try resolving from the public web root (FCPATH).
        $resolvedPath = $path;
        if ($resolvedPath && !is_file($resolvedPath) && strpos($resolvedPath, ':') === false) {
            $candidate = rtrim(FCPATH, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . ltrim($resolvedPath, '\/');
            if (is_file($candidate)) {
                $resolvedPath = $candidate;
            }
        }

        if ($resolvedPath && is_file($resolvedPath)) {
            return $this->response->download($resolvedPath, null)->setFileName($document['filename']);
        }

        // If no file is present but the document is a link-only entry,
        // redirect HR/Dean to the external link instead of failing.
        if (!empty($document['link'])) {
            return redirect()->to($document['link']);
        }

        return redirect()->to('/application/document')->with('error', 'File not found on server.');
    }

    /**
     * Streams a document inline for viewing in-browser for Dean/HR.
     */
    public function viewApplicantDocument($docId)
    {
        $session = session();
        if (!$session->get('isLoggedIn')) {
            return redirect()->to('/login');
        }
        if (!in_array($session->get('role'), ['dean', 'hr'])) {
            return redirect()->to('/dashboard')->with('error', 'Access denied.');
        }

        $docModel = new UserDocumentModel();
        $document = $docModel->find($docId);

        if (!$document) {
            return redirect()->to('/application/document')->with('error', 'Document not found.');
        }

        $path = $document['filepath'];

        // Prefer absolute path; if not found and looks relative, try from FCPATH.
        $resolvedPath = $path;
        if ($resolvedPath && !is_file($resolvedPath) && strpos($resolvedPath, ':') === false) {
            $candidate = rtrim(FCPATH, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . ltrim($resolvedPath, '\/');
            if (is_file($candidate)) {
                $resolvedPath = $candidate;
            }
        }

        if ($resolvedPath && is_file($resolvedPath)) {
            $mime = null;
            if (function_exists('finfo_open')) {
                $finfo = finfo_open(FILEINFO_MIME_TYPE);
                if ($finfo) {
                    $mt = finfo_file($finfo, $resolvedPath);
                    if ($mt) {
                        $mime = $mt;
                    }
                    finfo_close($finfo);
                }
            }
            if (!$mime && function_exists('mime_content_type')) {
                $mime = mime_content_type($resolvedPath);
            }
            if (!$mime) {
                $mime = 'application/octet-stream';
            }

            $content = file_get_contents($resolvedPath);

            return $this->response
                ->setHeader('Content-Type', $mime)
                ->setHeader('Content-Disposition', 'inline; filename="' . addslashes($document['filename']) . '"')
                ->setBody($content);
        }

        // If this is a link-only document, redirect to the link instead
        // of treating it as a missing file.
        if (!empty($document['link'])) {
            return redirect()->to($document['link']);
        }

        return redirect()->to('/application/document')->with('error', 'File not found on server.');
    }

    /**
     * Streams or downloads an evaluator CV file by absolute path.
     * GET /approval/download-file?path=/absolute/path/to/file.pdf&name=FileName.pdf
     */
    public function downloadEvaluatorFile()
    {
        $session = session();
        if (!$session->get('isLoggedIn')) {
            return redirect()->to('/login');
        }
        if (!in_array($session->get('role'), ['dean', 'hr'])) {
            return redirect()->to('/dashboard')->with('error', 'Access denied.');
        }

        $path = $this->request->getGet('path');
        $name = $this->request->getGet('name');
        if (!$path) {
            return redirect()->back()->with('error', 'Missing file path.');
        }

        // Resolve stored path which is typically like "/uploads/evaluators/{userId}/file.pdf".
        // If it's not an absolute filesystem path, try resolving relative to FCPATH/WRITEPATH.
        $candidates = [$path];
        if (strpos($path, '://') === false && strpos($path, ':') === false) {
            $trimmed = ltrim($path, '\/');
            $candidates[] = rtrim(FCPATH, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . $trimmed;
            $candidates[] = rtrim(WRITEPATH, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . $trimmed;
        }

        $real = null;
        foreach ($candidates as $candidate) {
            $realCandidate = realpath($candidate);
            if ($realCandidate && is_file($realCandidate)) {
                $real = $realCandidate;
                break;
            }
        }
        if (!$real) {
            return redirect()->back()->with('error', 'File not found.');
        }

        $allowedRoots = [
            rtrim(WRITEPATH, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . 'uploads',
            rtrim(FCPATH, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . 'uploads',
        ];
        $isAllowed = false;
        foreach ($allowedRoots as $root) {
            $rootReal = realpath($root);
            if ($rootReal && strncmp($real, $rootReal, strlen($rootReal)) === 0) {
                $isAllowed = true;
                break;
            }
        }
        if (!$isAllowed) {
            return redirect()->back()->with('error', 'Access to this file is not permitted.');
        }

        $downloadName = $name ?: basename($real);
        return $this->response->download($real, null)->setFileName($downloadName);
    }

    /**
     * Streams an evaluator CV file inline for viewing (Dean/HR).
     * GET /approval/view-file?path=/uploads/evaluators/{userId}/file.pdf&name=FileName.pdf
     */
    public function viewEvaluatorFile()
    {
        $session = session();
        if (!$session->get('isLoggedIn')) {
            return redirect()->to('/login');
        }
        if (!in_array($session->get('role'), ['dean', 'hr'])) {
            return redirect()->to('/dashboard')->with('error', 'Access denied.');
        }

        $path = $this->request->getGet('path');
        $name = $this->request->getGet('name');
        if (!$path) {
            return redirect()->back()->with('error', 'Missing file path.');
        }

        // Resolve relative paths like "/uploads/evaluators/..." to real files.
        $candidates = [$path];
        if (strpos($path, '://') === false && strpos($path, ':') === false) {
            $trimmed = ltrim($path, '\/');
            $candidates[] = rtrim(FCPATH, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . $trimmed;
            $candidates[] = rtrim(WRITEPATH, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . $trimmed;
        }

        $real = null;
        foreach ($candidates as $candidate) {
            $realCandidate = realpath($candidate);
            if ($realCandidate && is_file($realCandidate)) {
                $real = $realCandidate;
                break;
            }
        }
        if (!$real) {
            return redirect()->back()->with('error', 'File not found.');
        }

        // Security: ensure the resolved path is under allowed upload roots.
        $allowedRoots = [
            rtrim(WRITEPATH, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . 'uploads',
            rtrim(FCPATH, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . 'uploads',
        ];
        $isAllowed = false;
        foreach ($allowedRoots as $root) {
            $rootReal = realpath($root);
            if ($rootReal && strncmp($real, $rootReal, strlen($rootReal)) === 0) {
                $isAllowed = true;
                break;
            }
        }
        if (!$isAllowed) {
            return redirect()->back()->with('error', 'Access to this file is not permitted.');
        }

        // Detect MIME type for inline display.
        $mime = null;
        if (function_exists('finfo_open')) {
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            if ($finfo) {
                $mt = finfo_file($finfo, $real);
                if ($mt) {
                    $mime = $mt;
                }
                finfo_close($finfo);
            }
        }
        if (!$mime && function_exists('mime_content_type')) {
            $mime = mime_content_type($real);
        }
        // If MIME detection failed or is too generic, infer from extension.
        if (!$mime || $mime === 'application/octet-stream') {
            $ext = strtolower(pathinfo($real, PATHINFO_EXTENSION));
            if ($ext === 'pdf') {
                $mime = 'application/pdf';
            } else {
                $mime = 'application/octet-stream';
            }
        }

        $content = file_get_contents($real);
        $viewName = $name ?: basename($real);

        return $this->response
            ->setHeader('Content-Type', $mime)
            ->setHeader('Content-Disposition', 'inline; filename="' . addslashes($viewName) . '"')
            ->setBody($content);
    }

    /**
     * HR selects exactly 3 external evaluators. Persist selection per applicant in DB.
     * POST /approval/external-evaluation/select
     */
    public function saveExternalEvaluatorSelection()
    {
        $session = session();
        if (!$session->get('isLoggedIn')) {
            return redirect()->to('/login');
        }
        if ($session->get('role') !== 'hr') {
            return redirect()->to('/dashboard')->with('error', 'Access denied.');
        }

        $userId = (int)($this->request->getPost('user_id') ?? 0);
        $slots  = $this->request->getPost('evaluators') ?? [];
        if (!is_array($slots)) {
            $slots = [];
        }
        $slots = array_values(array_unique(array_map('intval', $slots)));

        if ($userId <= 0) {
            return redirect()->back()->with('error', 'Invalid applicant.');
        }
        if (count($slots) !== 3) {
            return redirect()->back()->with('error', 'Please select exactly 3 evaluators.');
        }

        $evalModel = new \App\Models\ExternalEvaluatorModel();

        $savedEvaluators = $evalModel->where('user_id', $userId)->findAll();
        if (empty($savedEvaluators)) {
            return redirect()->back()->with('error', 'No evaluators available for this applicant.');
        }

        foreach ($slots as $idx) {
            if (!array_key_exists($idx, $savedEvaluators)) {
                return redirect()->back()->with('error', 'Invalid evaluator selection.');
            }
        }

        $db = \Config\Database::connect();
        $db->transStart();

        $db->table('external_evaluators')
            ->where('user_id', $userId)
            ->update(['hr_selected' => 0, 'hr_selected_order' => null]);

        foreach ($slots as $order => $idx) {
            $evaluatorId = $savedEvaluators[$idx]['id'] ?? null;
            if (!$evaluatorId) {
                continue;
            }
            $db->table('external_evaluators')
                ->where('id', $evaluatorId)
                ->where('user_id', $userId)
                ->update([
                    'hr_selected'       => 1,
                    'hr_selected_order' => ($order + 1),
                ]);
        }

        $db->transComplete();

        if ($db->transStatus() === false) {
            $session->set('hr_selected_slots_' . $userId, $slots);
            return redirect()->back()->with('error', 'Unable to save selections. Please try again.');
        }

        $session->set('hr_selected_slots_' . $userId, $slots);

        if ($this->request->isAJAX()) {
            return $this->response->setJSON([
                'ok'        => true,
                'user_id'   => $userId,
                'selected'  => $slots,
                'csrf_name' => csrf_token(),
                'csrf_hash' => csrf_hash(),
            ]);
        }

        return redirect()->back()->with('message', 'External evaluators saved.');
    }

    /**
     * Processes the Dean's and HR approval or rejection.
     */
    public function processApproval()
    {
        $session = session();
        if (!$session->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $role = $session->get('role');
        if (!in_array($role, ['dean', 'hr'])) {
            return redirect()->to('/dashboard')->with('error', 'Access denied.');
        }

        $appId    = $this->request->getPost('application_id');
        $userId   = $this->request->getPost('user_id');
        $decision = $this->request->getPost('decision');

        $appModel = new \App\Models\PromotionApplicationModel();
        $application = $appModel->find($appId);

        if (!$application) {
            return redirect()->to('/application/document')->with('error', 'Application not found.');
        }

        $dataToSave = [];

        if ($role === 'dean') {
            $dataToSave['dean_remarks']       = $this->request->getPost('dean_remarks');
            $dataToSave['dean_decision_date'] = date('Y-m-d H:i:s');

            if ($decision === 'approve') {
                $dataToSave['status'] = 'pending_hr';
            } elseif ($decision === 'reject') {
                $dataToSave['status'] = 'rejected';
            }
        } elseif ($role === 'hr') {
            $dataToSave['hr_remarks']      = $this->request->getPost('hr_remarks');
            $dataToSave['hr_macc_check']   = $this->request->getPost('hr_macc_check');
            $dataToSave['hr_loan_check']   = $this->request->getPost('hr_loan_check');
            $dataToSave['hr_decision_date'] = date('Y-m-d H:i:s');

            if ($decision === 'approve') {
                $dataToSave['status'] = 'approved';
            } elseif ($decision === 'reject') {
                $dataToSave['status'] = 'rejected';
            }
        }

        if ($appModel->update($appId, $dataToSave)) {
            $userModel = new \App\Models\UserModel();
            $applicant = $userModel->find($userId);
            $applicantName = $applicant ? $applicant['name'] : 'the applicant';

            try {
                if ($role === 'dean' && $this->request->getPost('save_to_track')) {
                    $trackModel = new \App\Models\TrackSelectionModel();
                    $selection  = $trackModel->getSelection($userId);
                    if ($selection) {
                        $trackModel->update($selection['id'], [
                            'dean_verify_remarks' => $this->request->getPost('dean_remarks') ?? '',
                        ]);
                    }
                }
            } catch (\Exception $e) {
                log_message('error', 'Failed to save dean_verify_remarks: ' . $e->getMessage());
            }

            try {
                $notifModel = new \App\Models\NotificationModel();

                if ($role === 'dean' && isset($decision) && $decision === 'approve') {
                    $hrUsers  = $userModel->where('role', 'hr')->findAll();
                    $adminUsers = $userModel->where('role', 'admin')->findAll();
                    $deanName = $session->get('name') ?: 'Dean';
                    $message  = "Application for {$applicantName} has been approved by {$deanName} and is pending HR verification.";
                    foreach ($hrUsers as $h) {
                        try {
                            $notifModel->insert([
                                'user_id' => $h['id'],
                                'message' => $message,
                                'is_read' => 0,
                            ]);
                        } catch (\Exception $e) {
                            log_message('error', 'Failed to insert HR notification: ' . $e->getMessage());
                        }
                    }

                    // Also notify admins
                    foreach ($adminUsers as $a) {
                        try {
                            $notifModel->insert([
                                'user_id' => $a['id'],
                                'message' => $message,
                                'is_read' => 0,
                            ]);
                        } catch (\Exception $e) {
                            log_message('error', 'Failed to insert Admin notification: ' . $e->getMessage());
                        }
                    }

                    try {
                        $notifModel->insert([
                            'user_id' => $userId,
                            'message' => "Your application has been approved by {$deanName} and forwarded to HR for final verification.",
                            'is_read' => 0,
                        ]);
                    } catch (\Exception $e) {
                        log_message('error', 'Failed to insert applicant notification (dean approve): ' . $e->getMessage());
                    }
                }

                if ($role === 'hr' && isset($decision) && in_array($decision, ['approve', 'reject'], true)) {
                    $deanUsers = $userModel->where('role', 'dean')->findAll();
                    $adminUsers = $userModel->where('role', 'admin')->findAll();
                    $hrName    = $session->get('name') ?: 'HR';
                    $statusLabel = ($decision === 'approve') ? 'APPROVED' : 'REJECTED';
                    $message     = "Application for {$applicantName} has been {$statusLabel} by {$hrName}.";
                    foreach ($deanUsers as $d) {
                        try {
                            $notifModel->insert([
                                'user_id' => $d['id'],
                                'message' => $message,
                                'is_read' => 0,
                            ]);
                        } catch (\Exception $e) {
                            log_message('error', 'Failed to insert Dean notification: ' . $e->getMessage());
                        }
                    }

                    // Also notify admins
                    foreach ($adminUsers as $a) {
                        try {
                            $notifModel->insert([
                                'user_id' => $a['id'],
                                'message' => $message,
                                'is_read' => 0,
                            ]);
                        } catch (\Exception $e) {
                            log_message('error', 'Failed to insert Admin notification: ' . $e->getMessage());
                        }
                    }

                    try {
                        $notifModel->insert([
                            'user_id' => $userId,
                            'message' => "Your application has been {$statusLabel} by {$hrName}.",
                            'is_read' => 0,
                        ]);
                    } catch (\Exception $e) {
                        log_message('error', 'Failed to insert applicant notification (hr decision): ' . $e->getMessage());
                    }
                }
            } catch (\Exception $e) {
                log_message('error', 'notification dispatch failed: ' . $e->getMessage());
            }

            return redirect()->to('/dashboard')->with('success', "Application for {$applicantName} processed successfully.");
        }

        return redirect()->back()->with('error', 'Failed to save decision.');
    }

    /**
     * Endpoint used by Dean to verify a specific uploaded document.
     * Expects POST: doc_id, status (approved|pending|rejected), remark (optional)
     * Returns JSON { success: true } on success.
     */
    public function verifyDocument()
    {
        $session = session();
        if (!$session->get('isLoggedIn') || $session->get('role') !== 'dean') {
            return $this->response
                ->setStatusCode(403)
                ->setJSON([
                    'success'   => false,
                    'message'   => 'Access denied.',
                    'csrf_name' => csrf_token(),
                    'csrf_hash' => csrf_hash(),
                ]);
        }

        $docId  = $this->request->getPost('doc_id');
        $status = $this->request->getPost('status') ?? 'pending';
        $remark = $this->request->getPost('remark') ?? '';

        if (!$docId) {
            return $this->response
                ->setStatusCode(400)
                ->setJSON([
                    'success'   => false,
                    'message'   => 'Missing document id.',
                    'csrf_name' => csrf_token(),
                    'csrf_hash' => csrf_hash(),
                ]);
        }

        $docModel = new UserDocumentModel();
        try {
            $document = $docModel->find($docId);
        } catch (\Exception $e) {
            log_message('error', 'verifyDocument: failed to find document id=' . $docId . ' error=' . $e->getMessage());
            return $this->response
                ->setStatusCode(500)
                ->setJSON([
                    'success'   => false,
                    'message'   => 'Failed to read document.',
                    'csrf_name' => csrf_token(),
                    'csrf_hash' => csrf_hash(),
                ]);
        }

        if (!$document) {
            return $this->response
                ->setStatusCode(404)
                ->setJSON([
                    'success'   => false,
                    'message'   => 'Document not found.',
                    'csrf_name' => csrf_token(),
                    'csrf_hash' => csrf_hash(),
                ]);
        }

        $dataToSave = [
            'dean_status'       => $status,
            'dean_remark'       => $remark,
            'dean_decision_date'=> date('Y-m-d H:i:s'),
        ];

        try {
            $updated = $docModel->update($docId, $dataToSave);
            if ($updated === false) {
                $errors = method_exists($docModel, 'errors') ? $docModel->errors() : null;
                $errMsg = 'Failed to update document.';
                if (!empty($errors)) {
                    $errMsg .= ' Validation: ' . json_encode($errors);
                }
                log_message('error', 'verifyDocument: update failed id=' . $docId . ' errors=' . json_encode($errors));
                return $this->response
                    ->setStatusCode(500)
                    ->setJSON([
                        'success'   => false,
                        'message'   => $errMsg,
                        'csrf_name' => csrf_token(),
                        'csrf_hash' => csrf_hash(),
                    ]);
            }
        } catch (\Exception $e) {
            $exMsg = 'Failed to update document: ' . $e->getMessage();
            log_message('error', 'verifyDocument: update exception id=' . $docId . ' error=' . $e->getMessage());
            return $this->response
                ->setStatusCode(500)
                ->setJSON([
                    'success'   => false,
                    'message'   => $exMsg,
                    'csrf_name' => csrf_token(),
                    'csrf_hash' => csrf_hash(),
                ]);
        }

        try {
            $notifModel = new \App\Models\NotificationModel();
            $userId     = $document['user_id'];
            $docTypeLabel = ucfirst(str_replace('-', ' ', $document['document_type']));
            $statusLabel  = ucfirst($status);
            $message      = "Your {$docTypeLabel} document has been {$statusLabel}.";
            if (!empty($remark)) {
                $message .= " Remark: {$remark}";
            }
            $notifModel->insert([
                'user_id' => $userId,
                'message' => $message,
                'is_read' => 0,
            ]);
            // Notify admins about document decision as well
            try {
                $userModel = new \App\Models\UserModel();
                $applicant = $userModel->find($userId);
                $applicantName = $applicant ? $applicant['name'] : 'the applicant';
                $adminUsers = $userModel->where('role', 'admin')->findAll();
                foreach ($adminUsers as $a) {
                    try {
                        $notifModel->insert([
                            'user_id' => $a['id'],
                            'message' => "{$applicantName}'s {$docTypeLabel} document has been {$statusLabel}.",
                            'is_read' => 0,
                        ]);
                    } catch (\Exception $e) {
                        log_message('error', 'Failed to insert Admin notification (doc): ' . $e->getMessage());
                    }
                }
            } catch (\Exception $e) {
                // ignore
            }
        } catch (\Exception $e) {
            log_message('error', 'Failed to insert notification: ' . $e->getMessage());
        }

        return $this->response->setJSON([
            'success'   => true,
            'csrf_name' => csrf_token(),
            'csrf_hash' => csrf_hash(),
        ]);
    }

    /**
     * Return unread notification count for the current user.
     * Useful for AJAX sync across pages.
     */
    public function unreadNotificationsCount()
    {
        $session = session();
        if (!$session->get('isLoggedIn')) {
            return $this->response
                ->setStatusCode(403)
                ->setJSON([
                    'success'   => false,
                    'message'   => 'Not logged in.',
                    'csrf_name' => csrf_token(),
                    'csrf_hash' => csrf_hash(),
                ]);
        }

        $userId = $session->get('userId');
        if (!$userId) {
            return $this->response
                ->setStatusCode(400)
                ->setJSON([
                    'success'   => false,
                    'message'   => 'Missing user context.',
                    'csrf_name' => csrf_token(),
                    'csrf_hash' => csrf_hash(),
                ]);
        }

        try {
            $notifModel = new \App\Models\NotificationModel();
            $count = $notifModel->where('user_id', $userId)->where('is_read', 0)->countAllResults();
        } catch (\Exception $e) {
            log_message('error', 'unreadNotificationsCount failed: ' . $e->getMessage());
            return $this->response
                ->setStatusCode(500)
                ->setJSON([
                    'success'   => false,
                    'message'   => 'Failed to retrieve notification count.',
                    'csrf_name' => csrf_token(),
                    'csrf_hash' => csrf_hash(),
                ]);
        }

        return $this->response->setJSON([
            'success'   => true,
            'count'     => (int)$count,
            'csrf_name' => csrf_token(),
            'csrf_hash' => csrf_hash(),
        ]);
    }

    /**
     * HR: Save selected external evaluators for an applicant using legacy slots table.
     * Expects POST: user_id, doc_id, evaluators[] (indices 1..10)
     */
    public function selectExternalEvaluators()
    {
        $session = session();
        if (!$session->get('isLoggedIn') || $session->get('role') !== 'hr') {
            return redirect()->back()->with('error', 'Access denied.');
        }

        $userId   = $this->request->getPost('user_id');
        $docId    = $this->request->getPost('doc_id');
        $selected = $this->request->getPost('evaluators');

        if (!$userId || !$docId) {
            return redirect()->back()->with('error', 'Missing context for evaluator selection.');
        }

        $selected = is_array($selected) ? array_map('intval', $selected) : [];
        if (count($selected) > 3) {
            return redirect()->back()->with('error', 'You may select up to 3 evaluators only.');
        }

        $evalModel = new \App\Models\ExternalEvaluatorModel();
        $saved     = $evalModel->where('user_id', $userId)->findAll();
        $evaluators = [];
        $count      = 1;
        foreach ($saved as $row) {
            if ($count <= 10) {
                $evaluators[$count] = [
                    'name' => $row['evaluator_name'],
                    'file' => $row['cv_filename'],
                ];
                $count++;
            }
        }

        $hrModel = new \App\Models\HREvaluatorSelectionModel();
        try {
            $hrModel->where('user_id', $userId)->delete();
        } catch (\Exception $e) {
            // non-fatal
        }

        foreach ($selected as $slot) {
            $slot = (int)$slot;
            if ($slot <= 0) {
                continue;
            }
            $name = $evaluators[$slot]['name'] ?? null;
            $file = $evaluators[$slot]['file'] ?? null;
            try {
                $hrModel->insert([
                    'user_id'                 => $userId,
                    'slot_index'              => $slot,
                    'evaluator_name'          => $name,
                    'evaluator_cv_filename'   => $file,
                    'selected_by'             => $session->get('userId'),
                ]);
            } catch (\Exception $e) {
                log_message('error', 'Failed to insert HR evaluator selection: ' . $e->getMessage());
            }
        }

        return redirect()->back()->with('success', 'HR evaluator selection saved.');
    }

    /**
     * Mark all notifications for the current user as read.
     * Expects AJAX POST from authenticated user.
     */
    public function markNotificationsRead()
    {
        $session = session();
        if (!$session->get('isLoggedIn')) {
            return $this->response
                ->setStatusCode(403)
                ->setJSON([
                    'success'   => false,
                    'message'   => 'Not logged in.',
                    'csrf_name' => csrf_token(),
                    'csrf_hash' => csrf_hash(),
                ]);
        }

        $userId = $session->get('userId');
        if (!$userId) {
            return $this->response
                ->setStatusCode(400)
                ->setJSON([
                    'success'   => false,
                    'message'   => 'Missing user context.',
                    'csrf_name' => csrf_token(),
                    'csrf_hash' => csrf_hash(),
                ]);
        }

        try {
            $db = \Config\Database::connect();
            $db->table('notifications')
                ->where('user_id', $userId)
                ->where('is_read', 0)
                ->update(['is_read' => 1]);
        } catch (\Exception $e) {
            log_message('error', 'markNotificationsRead failed: ' . $e->getMessage());
            return $this->response
                ->setStatusCode(500)
                ->setJSON([
                    'success'   => false,
                    'message'   => 'Failed to mark notifications as read.',
                    'csrf_name' => csrf_token(),
                    'csrf_hash' => csrf_hash(),
                ]);
        }

        return $this->response->setJSON([
            'success'   => true,
            'csrf_name' => csrf_token(),
            'csrf_hash' => csrf_hash(),
        ]);
    }

    /**
     * Mark a single notification as read. Expects notification id in URI.
     */
    public function markNotificationRead($id = null)
    {
        $session = session();
        if (!$session->get('isLoggedIn')) {
            return $this->response
                ->setStatusCode(403)
                ->setJSON([
                    'success'   => false,
                    'message'   => 'Not logged in.',
                    'csrf_name' => csrf_token(),
                    'csrf_hash' => csrf_hash(),
                ]);
        }

        if (!$id) {
            return $this->response
                ->setStatusCode(400)
                ->setJSON([
                    'success'   => false,
                    'message'   => 'Missing notification id.',
                    'csrf_name' => csrf_token(),
                    'csrf_hash' => csrf_hash(),
                ]);
        }

        $userId = $session->get('userId');

        try {
            $notifModel = new \App\Models\NotificationModel();
            $notif      = $notifModel->find($id);
            if (!$notif) {
                return $this->response
                    ->setStatusCode(404)
                    ->setJSON([
                        'success'   => false,
                        'message'   => 'Notification not found.',
                        'csrf_name' => csrf_token(),
                        'csrf_hash' => csrf_hash(),
                    ]);
            }

            if ((int)$notif['user_id'] !== (int)$userId) {
                return $this->response
                    ->setStatusCode(403)
                    ->setJSON([
                        'success'   => false,
                        'message'   => 'Not allowed.',
                        'csrf_name' => csrf_token(),
                        'csrf_hash' => csrf_hash(),
                    ]);
            }

            if ((int)$notif['is_read'] === 0) {
                $notifModel->update($id, ['is_read' => 1]);
            }
        } catch (\Exception $e) {
            log_message('error', 'markNotificationRead failed: ' . $e->getMessage());
            return $this->response
                ->setStatusCode(500)
                ->setJSON([
                    'success'   => false,
                    'message'   => 'Failed to mark notification read.',
                    'csrf_name' => csrf_token(),
                    'csrf_hash' => csrf_hash(),
                ]);
        }

        return $this->response->setJSON([
            'success'   => true,
            'csrf_name' => csrf_token(),
            'csrf_hash' => csrf_hash(),
        ]);
    }

    /**
     * Saves HR Verification for Track Selection (Step 2)
     */
    public function saveTrackVerification()
    {
        $session = session();
        if (!$session->get('isLoggedIn') || $session->get('role') !== 'hr') {
            return redirect()->back()->with('error', 'Access denied.');
        }

        $userId     = $this->request->getPost('user_id');
        $trackModel = new TrackSelectionModel();
        $selection  = $trackModel->getSelection($userId);

        if (!$selection) {
            return redirect()->back()->with('error', 'Record not found.');
        }

        $decision = $this->request->getPost('decision') ?? 'approve';

        if ($decision === 'reject') {
            $dataToSave = [
                'status'            => 'rejected',
                'hr_verify_remarks' => $this->request->getPost('hr_verify_remarks'),
                'hr_decision_date'  => date('Y-m-d H:i:s'),
            ];

            $trackModel->update($selection['id'], $dataToSave);

            return redirect()->to("/application/document?user_id={$userId}&step=track")
                ->with('success', 'Track verification rejected.');
        }

        $dataToSave = [
            'jkkpu_meeting_no'  => $this->request->getPost('jkkpu_meeting_no'),
            'jkkpu_date'        => $this->request->getPost('jkkpu_date'),
            'jkkpu_year'        => $this->request->getPost('jkkpu_year'),
            'hr_verify_remarks' => $this->request->getPost('hr_verify_remarks'),
            'hr_decision_date'  => date('Y-m-d H:i:s'),
        ];

        $trackModel->update($selection['id'], $dataToSave);

        return redirect()->to("/application/document?user_id={$userId}&step=promotion")
            ->with('success', 'Track verification saved.');
    }

    public function promotionApprovals()
    {
        return redirect()->to('/application/document');
    }
}
