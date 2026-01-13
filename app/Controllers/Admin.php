<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UserModel;
use App\Models\DepartmentModel;
use App\Models\KpiPromotionCriteriaModel;
use App\Models\FacultyModel;
use App\Models\DisciplineModel;
use App\Models\TrackModel;
use App\Models\PromotionApplicationModel;

class Admin extends BaseController
{
    protected function ensureAdmin()
    {
        $s = session();
        if (!$s->get('isLoggedIn') || $s->get('role') !== 'admin') {
            return false;
        }
        return true;
    }

    private function facultyDepartmentsMapping()
    {
        return [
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
                'Department of Computer Science and Digital Technology',
                'Department of Software Engineering and Smart Technology',
            ],
        ];
    }
    public function index()
    {
        $session = session();
        if (!$session->get('isLoggedIn') || $session->get('role') !== 'admin') {
            return redirect()->to('/login');
        }
        // Compute basic aggregates for the existing admin dashboard partial
        $userModel = new UserModel();
        $roles = ['lecturer','dean','hr','admin'];
        $admin_user_counts = [];
        foreach ($roles as $r) {
            $admin_user_counts[$r] = $userModel->where('role', $r)->countAllResults();
        }

        $appModel = new PromotionApplicationModel();
        $rows = $appModel->select('status, COUNT(*) as total')
                         ->groupBy('status')
                         ->findAll();
        $admin_application_counts = [];
        foreach ($rows as $row) {
            $status = $row['status'] ?? 'unknown';
            $admin_application_counts[$status] = (int)($row['total'] ?? 0);
        }

        $data = [
            'name'                     => $session->get('name'),
            'role'                     => $session->get('role'),
            'current_path'             => 'admin',
            'page_title'               => 'Admin Dashboard',
            'page_subtitle'            => 'Overview of users and applications',
            'breadcrumbs'              => [
                ['name' => 'Home', 'url' => '/dashboard'],
                ['name' => 'Admin', 'url' => '/admin', 'active' => true],
            ],
            'page_content'             => 'dashboard/admin_partial',
            'admin_user_counts'        => $admin_user_counts,
            'admin_application_counts' => $admin_application_counts,
        ];

        return view('dashboard_view', $data);
    }

    public function users()
    {
        $session = session();
        if (!$session->get('isLoggedIn') || $session->get('role') !== 'admin') {
            return redirect()->to('/login');
        }

        $userModel = new UserModel();
        $perPage = 15;
        $q = $this->request->getGet('q');
        $roleFilter = $this->request->getGet('role');
        $facultyFilter = $this->request->getGet('faculty');

        if (!empty($q)) {
            $userModel->groupStart()
                ->like('name', $q)
                ->orLike('email', $q)
                ->orLike('staff_id', $q)
            ->groupEnd();
        }

        if (!empty($roleFilter)) {
            $userModel->where('role', $roleFilter);
        }

        if (!empty($facultyFilter)) {
            $userModel->where('faculty', $facultyFilter);
        }

        $userModel->orderBy('name', 'ASC');
        $users = $userModel->paginate($perPage, 'users');

        if (!empty($users) && is_array($users)) {
            foreach ($users as &$u) {
                if (empty($u['grade'])) {
                    $u['grade'] = $u['current_position_grade'] ?? $u['currentpositiongrade'] ?? $u['currentposition_grade'] ?? $u['currentpositiongrade'] ?? $u['gred'] ?? '';
                }
            }
            unset($u);
        }

        // Faculties list for filter
        $filterModel = new UserModel();
        $facultiesRaw = $filterModel->select('faculty')->distinct()->orderBy('faculty', 'ASC')->findAll();
        $faculties = array_values(array_filter(array_map(function($r){ return $r['faculty'] ?? ''; }, $facultiesRaw)));

        $data = [
            'name' => $session->get('name'),
            'role' => $session->get('role'),
            'current_path' => 'admin/users',
        
            'page_title' => 'User Information',
            'page_subtitle' => 'Manage user information and access',
            'breadcrumbs' => [
                ['name' => 'Home', 'url' => '/dashboard'],
                ['name' => 'Admin', 'url' => '/admin', 'active' => true]
            ],
            'page_content' => 'admin/users_list',
            'users' => $users,
            'pager' => $userModel->pager,
            'q' => $q,
            'perPage' => $perPage,
            'roles' => ['lecturer','dean','hr','admin'],
            'faculties' => $faculties,
            'roleFilter' => $roleFilter,
            'facultyFilter' => $facultyFilter,
        ];

        return view('dashboard_view', $data);
    }

    public function deleteUser($id)
    {
        $session = session();
        if (!$session->get('isLoggedIn') || $session->get('role') !== 'admin') {
            return redirect()->to('/login');
        }

        $userModel = new UserModel();
        $user = $userModel->find($id);
        if (!$user) {
            return redirect()->to('/admin/users')->with('error', 'User not found.');
        }

        // Prevent deleting self
        if ($session->get('user_id') == $id) {
            return redirect()->to('/admin/users')->with('error', 'You cannot delete your own account.');
        }

        $userModel->delete($id);
        return redirect()->to('/admin/users')->with('success', 'User deleted.');
    }

    public function editUser($id = null)
    {
        $session = session();
        if (!$session->get('isLoggedIn') || $session->get('role') !== 'admin') {
            return redirect()->to('/login');
        }

        $userModel = new UserModel();
        $isNew = ($id == 0 || $id === null);

        if ($isNew) {
            // Provide empty row for create form
            $user = [
                'id' => 0,
                'name' => '',
                'staff_id' => '',
                'email' => '',
                'role' => 'lecturer',
                'faculty' => '',
                'department' => ''
            ];
        } else {
            $user = $userModel->find($id);
            if (!$user) {
                return redirect()->to('/admin/users')->with('error', 'User not found.');
            }
        }

        // Build faculties + departments from the admin-managed faculties table
        $facultyModel = new FacultyModel();
        $facultyRows  = $facultyModel->orderBy('name', 'ASC')->findAll();
        $faculties    = [];
        $facultyDepartments = [];

        foreach ($facultyRows as $row) {
            $fname = $row['name'] ?? '';
            if ($fname === '') {
                continue;
            }
            $faculties[] = $fname;

            $departmentsText = (string) ($row['departments'] ?? '');
            $facultyDepartments[$fname] = [];
            if (trim($departmentsText) === '') {
                continue;
            }
            $lines = preg_split('/\r?\n/', $departmentsText);
            foreach ($lines as $line) {
                $name = trim($line);
                if ($name === '') {
                    continue;
                }
                $facultyDepartments[$fname][] = $name;
            }
        }

        $data = [
            'name' => $session->get('name'),
            'role' => $session->get('role'),
            'current_path' => 'admin/users',
            'page_title' => $isNew ? 'Create User' : 'Edit User',
            'page_subtitle' => $isNew ? 'Create a new user account' : 'Update user account details',
            'page_content' => 'admin/user_edit',
            'breadcrumbs' => [
                ['name' => 'Home', 'url' => '/dashboard'],
                ['name' => 'Admin', 'url' => '/admin', 'active' => true],
                ['name' => 'User Information', 'url' => '/admin/users', 'active' => true]
            ],
            'userRow' => $user,
            'roles' => ['lecturer','dean','hr','admin'],
            'faculties' => $faculties,
            'faculty_departments' => $facultyDepartments,
        ];

        return view('dashboard_view', $data);
    }

    public function saveUser()
    {
        $session = session();
        if (!$session->get('isLoggedIn') || $session->get('role') !== 'admin') {
            return redirect()->to('/login');
        }

        $id = $this->request->getPost('id');
        $role = $this->request->getPost('role');
        $name = $this->request->getPost('name');
        $staff_id = $this->request->getPost('staff_id');
        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');
        $faculty = $this->request->getPost('faculty');
        $department = $this->request->getPost('department');

        $allowed = ['lecturer','dean','hr','admin'];
        if (!in_array($role, $allowed, true)) {
            return redirect()->back()->with('error', 'Invalid role selected.');
        }

        $userModel = new UserModel();
        // Create new user
        if (empty($id) || $id == 0) {
            // basic validation
            if (empty($name) || empty($staff_id) || empty($email) || empty($password)) {
                return redirect()->back()->with('error', 'Please provide name, staff ID, email and password for new user.');
            }

            if (strlen($password) < 8) {
                return redirect()->back()->with('error', 'Password must be at least 8 characters long.');
            }

            // ensure email/staff_id unique (simple check)
            $exists = $userModel->where('email', $email)->orWhere('staff_id', $staff_id)->first();
            if ($exists) {
                return redirect()->back()->with('error', 'A user with that email or staff ID already exists.');
            }

            $hash = password_hash($password, PASSWORD_BCRYPT);
            $newId = $userModel->insert([
                'name' => $name,
                'staff_id' => $staff_id,
                'email' => $email,
                'password' => $hash,
                'role' => $role,
                'faculty' => $faculty,
                'department' => $department,
            ]);

            if ($newId) {
                return redirect()->to('/admin/users')->with('success', 'User created.');
            }
            return redirect()->back()->with('error', 'Unable to create user.');
        }

        // Update existing user
        $user = $userModel->find($id);
        if (!$user) {
            return redirect()->to('/admin/users')->with('error', 'User not found.');
        }

        $updateData = ['role' => $role, 'faculty' => $faculty, 'department' => $department];
        // allow admin to change password when provided
        if (!empty($password)) {
            if (strlen($password) < 8) {
                return redirect()->back()->with('error', 'Password must be at least 8 characters long.');
            }
            $updateData['password'] = password_hash($password, PASSWORD_BCRYPT);
        }

        $userModel->update($id, $updateData);

        return redirect()->to('/admin/users')->with('success', 'User updated.');
    }
    
    // KPI Promotion Criteria
    public function kpiCriteria()
    {
        $session = session();
        if (!$session->get('isLoggedIn') || $session->get('role') !== 'admin') {
            return redirect()->to('/login');
        }

        $model = new KpiPromotionCriteriaModel();
        $criteria = $model->orderBy('promotion_target', 'ASC')
                          ->orderBy('track', 'ASC')
                          ->orderBy('discipline', 'ASC')
                          ->findAll();

        $data = [
            'name'         => $session->get('name'),
            'role'         => $session->get('role'),
            'current_path' => 'admin/kpi-criteria',
          
            'page_title'   => 'KPI Promotion Criteria',
            'page_subtitle'=> 'Manage KPI promotion thresholds by grade, track, and discipline',
            'page_content' => 'admin/kpi_promotion_criteria_list',
            'breadcrumbs'  => [
                ['name' => 'Home', 'url' => '/dashboard'],
                ['name' => 'Admin', 'url' => '/admin', 'active' => true],
                ['name' => 'KPI Promotion Criteria', 'url' => '/admin/kpi-criteria', 'active' => true],
            ],
            'criteria'     => $criteria,
        ];

        return view('dashboard_view', $data);
    }

    public function editKpiCriteria($id = null)
    {
        $session = session();
        if (!$session->get('isLoggedIn') || $session->get('role') !== 'admin') {
            return redirect()->to('/login');
        }

        $model = new KpiPromotionCriteriaModel();
        $isNew = ($id == 0 || $id === null);

        if ($isNew) {
            $row = [
                'id' => 0,
                'promotion_target' => '',
                'track' => '',
                'discipline' => '',
                'track_name' => '',
                'min_grants' => 0,
                'grant_types' => '',
                'min_grant_value' => 0,
                'min_scopus_pubs' => 0,
                'min_corresponding_author' => 0,
                'min_q1_q4' => 0,
                'min_field_relevance' => 0,
                'min_citations' => 0,
                'min_h_index' => 0,
                'min_consultations' => 0,
                'consultation_value' => 0,
                'supervision_points' => 0,
                'min_phd_graduated' => 0,
                'teaching_load' => '',
                'admin_role_required' => '',
                'cpd_completed' => '',
                'years_in_grade' => 0,
                'special_criteria' => '',
            ];
        } else {
            $row = $model->find($id);
            if (!$row) {
                return redirect()->to('/admin/kpi-criteria')->with('error', 'KPI promotion criteria row not found.');
            }
        }

        $data = [
            'name'         => $session->get('name'),
            'role'         => $session->get('role'),
            'current_path' => 'admin/kpi-criteria',
            'page_title'   => $isNew ? 'Create KPI Promotion Criteria' : 'Edit KPI Promotion Criteria',
            'page_subtitle'=> $isNew ? 'Create a new KPI promotion rule' : 'Update an existing KPI promotion rule',
            'page_content' => 'admin/kpi_promotion_criteria_edit',
            'breadcrumbs'  => [
                ['name' => 'Home', 'url' => '/dashboard'],
                ['name' => 'Admin', 'url' => '/admin', 'active' => true],
                ['name' => 'KPI Promotion Criteria', 'url' => '/admin/kpi-criteria'],
                ['name' => $isNew ? 'Create' : 'Edit', 'url' => current_url(), 'active' => true],
            ],
            'row'          => $row,
        ];

        return view('dashboard_view', $data);
    }

    public function saveKpiCriteria()
    {
        $session = session();
        if (!$session->get('isLoggedIn') || $session->get('role') !== 'admin') {
            return redirect()->to('/login');
        }

        $id = (int)($this->request->getPost('id') ?? 0);

        $data = [
            'promotion_target'        => trim((string)$this->request->getPost('promotion_target')),
            'track'                   => trim((string)$this->request->getPost('track')),
            'discipline'              => trim((string)$this->request->getPost('discipline')),
            'track_name'              => trim((string)$this->request->getPost('track_name')),
            'min_grants'              => (int)$this->request->getPost('min_grants'),
            'grant_types'             => trim((string)$this->request->getPost('grant_types')),
            'min_grant_value'         => (int)$this->request->getPost('min_grant_value'),
            'min_scopus_pubs'         => (int)$this->request->getPost('min_scopus_pubs'),
            'min_corresponding_author'=> (int)$this->request->getPost('min_corresponding_author'),
            'min_q1_q4'               => (int)$this->request->getPost('min_q1_q4'),
            'min_field_relevance'     => (float)$this->request->getPost('min_field_relevance'),
            'min_citations'           => (int)$this->request->getPost('min_citations'),
            'min_h_index'             => (int)$this->request->getPost('min_h_index'),
            'min_consultations'       => (int)$this->request->getPost('min_consultations'),
            'consultation_value'      => (int)$this->request->getPost('consultation_value'),
            'supervision_points'      => (int)$this->request->getPost('supervision_points'),
            'min_phd_graduated'       => (int)$this->request->getPost('min_phd_graduated'),
            'teaching_load'           => trim((string)$this->request->getPost('teaching_load')),
            'admin_role_required'     => trim((string)$this->request->getPost('admin_role_required')),
            'cpd_completed'           => trim((string)$this->request->getPost('cpd_completed')),
            'years_in_grade'          => (int)$this->request->getPost('years_in_grade'),
            'special_criteria'        => trim((string)$this->request->getPost('special_criteria')),
        ];

        if ($data['promotion_target'] === '' || $data['track'] === '') {
            return redirect()->back()->withInput()->with('error', 'Promotion target and track are required.');
        }

        $model = new KpiPromotionCriteriaModel();

        try {
            if ($id === 0) {
                $model->insert($data);
                return redirect()->to('/admin/kpi-criteria')->with('success', 'KPI promotion criteria created successfully.');
            }

            $existing = $model->find($id);
            if (!$existing) {
                return redirect()->to('/admin/kpi-criteria')->with('error', 'KPI promotion criteria row not found.');
            }

            $model->update($id, $data);
            return redirect()->to('/admin/kpi-criteria')->with('success', 'KPI promotion criteria updated successfully.');
        } catch (\Throwable $e) {
            log_message('error', 'Failed to save KPI promotion criteria: ' . $e->getMessage());
            return redirect()->back()->withInput()->with('error', 'Failed to save KPI promotion criteria.');
        }
    }

    public function deleteKpiCriteria($id)
    {
        $session = session();
        if (!$session->get('isLoggedIn') || $session->get('role') !== 'admin') {
            return redirect()->to('/login');
        }

        $model = new KpiPromotionCriteriaModel();
        $row = $model->find($id);
        if (!$row) {
            return redirect()->to('/admin/kpi-criteria')->with('error', 'KPI promotion criteria row not found.');
        }

        try {
            $model->delete($id);
            return redirect()->to('/admin/kpi-criteria')->with('success', 'KPI promotion criteria deleted successfully.');
        } catch (\Throwable $e) {
            log_message('error', 'Failed to delete KPI promotion criteria: ' . $e->getMessage());
            return redirect()->to('/admin/kpi-criteria')->with('error', 'Failed to delete KPI promotion criteria.');
        }
    }

    public function faculties()
    {
        if (!$this->ensureAdmin()) return redirect()->to('/login');
        $s = session();
        $m = new FacultyModel();
        $faculties = $m->orderBy('name','ASC')->findAll();
        $departmentsByFaculty = [];
        foreach ($faculties as $f) {
            $fid = $f['id'] ?? 0;
            $departmentsText = (string)($f['departments'] ?? '');
            $departmentsByFaculty[$fid] = [];
            if (trim($departmentsText) === '') {
                continue;
            }
            $lines = preg_split('/\r?\n/', $departmentsText);
            foreach ($lines as $line) {
                $name = trim($line);
                if ($name === '') continue;
                $departmentsByFaculty[$fid][] = ['name' => $name];
            }
        }

        $data = [
            'name' => $s->get('name'),
            'role' => $s->get('role'),
            'current_path' => 'admin/faculties',
            'page_title' => 'Faculties',
            'page_subtitle' => 'Manage faculties and their departments',
            'page_content' => 'admin/faculties_list',
            'faculties' => $faculties,
            'departments_by_faculty' => $departmentsByFaculty,
        ];
        return view('dashboard_view', $data);
    }

    public function editFaculty($id = null)
    {
        if (!$this->ensureAdmin()) return redirect()->to('/login');
        $s = session();
        $m = new FacultyModel();
        $isNew = ($id == 0 || $id === null);
        $faculty = $isNew ? ['id'=>0,'name'=>'','code'=>'','departments'=>''] : $m->find($id);
        if (!$faculty) return redirect()->to('/admin/faculties')->with('error','Faculty not found.');

        $departmentsText = (string)($faculty['departments'] ?? '');
        $data = [
            'name' => $s->get('name'),
            'role' => $s->get('role'),
            'current_path' => 'admin/faculties',
            'page_title' => $isNew ? 'Create Faculty' : 'Edit Faculty',
            'page_subtitle' => $isNew ? 'Add a new faculty' : 'Modify faculty details',
            'page_content' => 'admin/faculty_edit',
            'faculty' => $faculty,
            'departments_text' => $departmentsText,
        ];
        return view('dashboard_view', $data);
    }

    public function saveFaculty()
    {
        if (!$this->ensureAdmin()) return redirect()->to('/login');
        $m = new FacultyModel();
        $id = $this->request->getPost('id');
        $name = $this->request->getPost('name');
        $code = $this->request->getPost('code');
        $departmentsText = (string) $this->request->getPost('departments');
        if (empty($name)) return redirect()->back()->with('error','Name required.');
        if (empty($id) || $id == 0) {
            $newId = $m->insert([
                'name'        => $name,
                'code'        => $code,
                'departments' => $departmentsText,
            ]);
            if ($newId) {
                return redirect()->to('/admin/faculties')->with('success','Faculty created.');
            }
            return redirect()->back()->with('error','Unable to create faculty.');
        }
        $row = $m->find($id);
        if (!$row) return redirect()->to('/admin/faculties')->with('error','Faculty not found.');
        $m->update($id,[
            'name'        => $name,
            'code'        => $code,
            'departments' => $departmentsText,
        ]);
        return redirect()->to('/admin/faculties')->with('success','Faculty updated.');
    }

    public function deleteFaculty($id)
    {
        if (!$this->ensureAdmin()) return redirect()->to('/login');
        $m = new FacultyModel();
        $row = $m->find($id);
        if (!$row) return redirect()->to('/admin/faculties')->with('error','Faculty not found.');
        $m->delete($id);
        return redirect()->to('/admin/faculties')->with('success','Faculty deleted.');
    }

    public function disciplines()
    {
        if (!$this->ensureAdmin()) return redirect()->to('/login');
        $s = session();
        $m = new DisciplineModel();
        $data = [
            'name' => $s->get('name'),
            'role' => $s->get('role'),
            'current_path' => 'admin/disciplines',
            'page_title' => 'Disciplines',
            'page_subtitle' => 'Manage academic disciplines',
            'page_content' => 'admin/disciplines_list',
            'disciplines' => $m->orderBy('name','ASC')->findAll(),
        ];
        return view('dashboard_view', $data);
    }

    public function editDiscipline($id = null)
    {
        if (!$this->ensureAdmin()) return redirect()->to('/login');
        $s = session();
        $m = new DisciplineModel();
        $isNew = ($id == 0 || $id === null);
        $row = $isNew ? ['id'=>0,'name'=>'','code'=>''] : $m->find($id);
        if (!$row) return redirect()->to('/admin/disciplines')->with('error','Not found.');
        $data = [
            'name' => $s->get('name'),
            'role' => $s->get('role'),
            'current_path' => 'admin/disciplines',
            'page_title' => $isNew ? 'Create Discipline' : 'Edit Discipline',
            'page_subtitle' => $isNew ? 'Add a new discipline' : 'Modify discipline details',
            'page_content' => 'admin/discipline_edit',
            'discipline' => $row,
        ];
        return view('dashboard_view', $data);
    }

    public function saveDiscipline()
    {
        if (!$this->ensureAdmin()) return redirect()->to('/login');
        $m = new DisciplineModel();
        $id = $this->request->getPost('id');
        $name = $this->request->getPost('name');
        $code = $this->request->getPost('code');
        if (empty($name)) return redirect()->back()->with('error','Name required.');
        if (empty($id) || $id == 0) {
            $newId = $m->insert(['name'=>$name,'code'=>$code]);
            if ($newId) return redirect()->to('/admin/disciplines')->with('success','Discipline created.');
            return redirect()->back()->with('error','Unable to create discipline.');
        }
        $row = $m->find($id);
        if (!$row) return redirect()->to('/admin/disciplines')->with('error','Not found.');
        $m->update($id,['name'=>$name,'code'=>$code]);
        return redirect()->to('/admin/disciplines')->with('success','Discipline updated.');
    }

    public function deleteDiscipline($id)
    {
        if (!$this->ensureAdmin()) return redirect()->to('/login');
        $m = new DisciplineModel();
        $row = $m->find($id);
        if (!$row) return redirect()->to('/admin/disciplines')->with('error','Not found.');
        $m->delete($id);
        return redirect()->to('/admin/disciplines')->with('success','Deleted.');
    }

    public function tracks()
    {
        if (!$this->ensureAdmin()) return redirect()->to('/login');
        $s = session();
        $m = new TrackModel();
        $data = [
            'name' => $s->get('name'),
            'role' => $s->get('role'),
            'current_path' => 'admin/tracks',
            'page_title' => 'Tracks',
            'page_subtitle' => 'Manage tracks and grades',
            'page_content' => 'admin/tracks_list',
            'tracks' => $m->orderBy('name','ASC')->findAll(),
        ];
        return view('dashboard_view', $data);
    }

    public function editTrack($id = null)
    {
        if (!$this->ensureAdmin()) return redirect()->to('/login');
        $s = session();
        $m = new TrackModel();
        $isNew = ($id == 0 || $id === null);
        $row = $isNew ? ['id'=>0,'name'=>'','code'=>''] : $m->find($id);
        if (!$row) return redirect()->to('/admin/tracks')->with('error','Not found.');
        $data = [
            'name' => $s->get('name'),
            'role' => $s->get('role'),
            'current_path' => 'admin/tracks',
            'page_title' => $isNew ? 'Create Track' : 'Edit Track',
            'page_subtitle' => $isNew ? 'Add a new track' : 'Modify track details',
            'page_content' => 'admin/track_edit',
            'track' => $row,
        ];
        return view('dashboard_view', $data);
    }

    public function saveTrack()
    {
        if (!$this->ensureAdmin()) return redirect()->to('/login');
        $m = new TrackModel();
        $id = $this->request->getPost('id');
        $name = $this->request->getPost('name');
        $code = $this->request->getPost('code');
        $grade = $this->request->getPost('grade');
        if (empty($name)) return redirect()->back()->with('error','Name required.');
        if (empty($id) || $id == 0) {
            $newId = $m->insert(['name'=>$name,'code'=>$code,'grade'=>$grade]);
            if ($newId) return redirect()->to('/admin/tracks')->with('success','Track created.');
            return redirect()->back()->with('error','Unable to create track.');
        }
        $row = $m->find($id);
        if (!$row) return redirect()->to('/admin/tracks')->with('error','Not found.');
        $m->update($id,['name'=>$name,'code'=>$code,'grade'=>$grade]);
        return redirect()->to('/admin/tracks')->with('success','Track updated.');
    }

    public function deleteTrack($id)
    {
        if (!$this->ensureAdmin()) return redirect()->to('/login');
        $m = new TrackModel();
        $row = $m->find($id);
        if (!$row) return redirect()->to('/admin/tracks')->with('error','Not found.');
        $m->delete($id);
        return redirect()->to('/admin/tracks')->with('success','Deleted.');
    }
}
