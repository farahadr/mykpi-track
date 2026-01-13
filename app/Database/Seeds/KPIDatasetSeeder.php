<?php

namespace App\Database\Seeds;

use App\Models\UserModel;
use App\Models\UserProfileModel;
use App\Models\PromotionApplicationModel;
use App\Models\TrackSelectionModel;
use App\Models\ExternalEvaluatorModel;
use App\Models\HREvaluatorSelectionModel;
use App\Models\ActivityLogModel;
use App\Models\UserDocumentModel;
use CodeIgniter\I18n\Time;
use CodeIgniter\Database\Seeder;

class KPIDatasetSeeder extends Seeder
{
    private $userModel;
    private $profileModel;
    private $appModel;
    private $trackModel;
    private $extEvalModel;
    private $hrEvalModel;
    private $activityModel;
    private $docModel;
    private $faker;
    
    // 100 realistic Malaysian names (Malay, Chinese, Indian) with aligned emails
    private $malaysianNames = [
        ['name' => 'Ahmad Bin Abdullah', 'email' => 'ahmad.abdullah'],
        ['name' => 'Siti Nurhaliza Binti Hassan', 'email' => 'siti.hassan'],
        ['name' => 'Muhammad Hafiz Bin Ismail', 'email' => 'hafiz.ismail'],
        ['name' => 'Nurul Ain Binti Rahman', 'email' => 'nurul.rahman'],
        ['name' => 'Mohd Azlan Bin Yusof', 'email' => 'azlan.yusof'],
        ['name' => 'Fatimah Binti Ahmad', 'email' => 'fatimah.ahmad'],
        ['name' => 'Syafiq Bin Mohamed', 'email' => 'syafiq.mohamed'],
        ['name' => 'Nur Hana Binti Ibrahim', 'email' => 'hana.ibrahim'],
        ['name' => 'Zulkifli Bin Omar', 'email' => 'zulkifli.omar'],
        ['name' => 'Noraini Binti Ali', 'email' => 'noraini.ali'],
        ['name' => 'Aiman Bin Sulaiman', 'email' => 'aiman.sulaiman'],
        ['name' => 'Nadia Binti Karim', 'email' => 'nadia.karim'],
        ['name' => 'Faizal Bin Hashim', 'email' => 'faizal.hashim'],
        ['name' => 'Zarina Binti Zainal', 'email' => 'zarina.zainal'],
        ['name' => 'Razak Bin Mahmud', 'email' => 'razak.mahmud'],
        ['name' => 'Haslina Binti Ramli', 'email' => 'haslina.ramli'],
        ['name' => 'Khairul Bin Anwar', 'email' => 'khairul.anwar'],
        ['name' => 'Azizah Binti Bakar', 'email' => 'azizah.bakar'],
        ['name' => 'Ridzuan Bin Rashid', 'email' => 'ridzuan.rashid'],
        ['name' => 'Mariam Binti Salleh', 'email' => 'mariam.salleh'],
        ['name' => 'Lim Wei Ming', 'email' => 'lim.weiming'],
        ['name' => 'Tan Li Ying', 'email' => 'tan.liying'],
        ['name' => 'Wong Kar Wai', 'email' => 'wong.karwai'],
        ['name' => 'Lee Mei Ling', 'email' => 'lee.meiling'],
        ['name' => 'Ng Chee Keong', 'email' => 'ng.cheekeong'],
        ['name' => 'Teo Hui Min', 'email' => 'teo.huimin'],
        ['name' => 'Chan Wei Jian', 'email' => 'chan.weijian'],
        ['name' => 'Loh Siew Li', 'email' => 'loh.siewli'],
        ['name' => 'Ong Kian Chye', 'email' => 'ong.kianchye'],
        ['name' => 'Goh Mei Fong', 'email' => 'goh.meifong'],
        ['name' => 'Yeoh Boon Keat', 'email' => 'yeoh.boonkeat'],
        ['name' => 'Koh Yin Yin', 'email' => 'koh.yinyin'],
        ['name' => 'Chong Wai Kit', 'email' => 'chong.waikit'],
        ['name' => 'Lim Siew Hua', 'email' => 'lim.siewhua'],
        ['name' => 'Tan Kok Seng', 'email' => 'tan.kokseng'],
        ['name' => 'Chen Li Xuan', 'email' => 'chen.lixuan'],
        ['name' => 'Yap Choon Hoe', 'email' => 'yap.choonhoe'],
        ['name' => 'Teh Sue Ann', 'email' => 'teh.sueann'],
        ['name' => 'Khoo Jin Hui', 'email' => 'khoo.jinhui'],
        ['name' => 'Low Pei Shan', 'email' => 'low.peishan'],
        ['name' => 'Kumar A/L Rajan', 'email' => 'kumar.rajan'],
        ['name' => 'Priya A/P Suresh', 'email' => 'priya.suresh'],
        ['name' => 'Rajesh A/L Muthu', 'email' => 'rajesh.muthu'],
        ['name' => 'Devi A/P Ramesh', 'email' => 'devi.ramesh'],
        ['name' => 'Vijay A/L Kumar', 'email' => 'vijay.kumar'],
        ['name' => 'Latha A/P Samy', 'email' => 'latha.samy'],
        ['name' => 'Suresh A/L Krishnan', 'email' => 'suresh.krishnan'],
        ['name' => 'Anita A/P Gopal', 'email' => 'anita.gopal'],
        ['name' => 'Ravi A/L Nair', 'email' => 'ravi.nair'],
        ['name' => 'Meena A/P Raj', 'email' => 'meena.raj'],
        ['name' => 'Selvam A/L Dass', 'email' => 'selvam.dass'],
        ['name' => 'Kavitha A/P Maniam', 'email' => 'kavitha.maniam'],
        ['name' => 'Ganesh A/L Pillai', 'email' => 'ganesh.pillai'],
        ['name' => 'Vasantha A/P Raman', 'email' => 'vasantha.raman'],
        ['name' => 'Mohan A/L Velu', 'email' => 'mohan.velu'],
        ['name' => 'Sarala A/P Subramaniam', 'email' => 'sarala.subramaniam'],
        ['name' => 'Arjun A/L Naidu', 'email' => 'arjun.naidu'],
        ['name' => 'Lakshmi A/P Sundaram', 'email' => 'lakshmi.sundaram'],
        ['name' => 'Bala A/L Murthy', 'email' => 'bala.murthy'],
        ['name' => 'Shanti A/P Raj Kumar', 'email' => 'shanti.rajkumar'],
        ['name' => 'Hafizah Binti Idris', 'email' => 'hafizah.idris'],
        ['name' => 'Iskandar Bin Zulkarnain', 'email' => 'iskandar.zulkarnain'],
        ['name' => 'Rozita Binti Daud', 'email' => 'rozita.daud'],
        ['name' => 'Fadzli Bin Mansor', 'email' => 'fadzli.mansor'],
        ['name' => 'Sharifah Binti Saad', 'email' => 'sharifah.saad'],
        ['name' => 'Hisham Bin Harun', 'email' => 'hisham.harun'],
        ['name' => 'Norsiah Binti Mamat', 'email' => 'norsiah.mamat'],
        ['name' => 'Azhar Bin Yusoff', 'email' => 'azhar.yusoff'],
        ['name' => 'Zaharah Binti Samad', 'email' => 'zaharah.samad'],
        ['name' => 'Farid Bin Yaacob', 'email' => 'farid.yaacob'],
        ['name' => 'Chew Mei Chee', 'email' => 'chew.meichee'],
        ['name' => 'Sia Boon Heng', 'email' => 'sia.boonheng'],
        ['name' => 'Lai Wei Sheng', 'email' => 'lai.weisheng'],
        ['name' => 'Yong Xin Yi', 'email' => 'yong.xinyi'],
        ['name' => 'Heng Choon Wah', 'email' => 'heng.choonwah'],
        ['name' => 'Quek Li Na', 'email' => 'quek.lina'],
        ['name' => 'Koay Beng Soon', 'email' => 'koay.bengsoon'],
        ['name' => 'Tiong Mei Fung', 'email' => 'tiong.meifung'],
        ['name' => 'Chung Kah Chun', 'email' => 'chung.kahchun'],
        ['name' => 'Foong Siew Chin', 'email' => 'foong.siewchin'],
        ['name' => 'Raman A/L Siva', 'email' => 'raman.siva'],
        ['name' => 'Indra A/P Balan', 'email' => 'indra.balan'],
        ['name' => 'Thana A/L Segaran', 'email' => 'thana.segaran'],
        ['name' => 'Kamala A/P Devi', 'email' => 'kamala.devi'],
        ['name' => 'Siva A/L Raju', 'email' => 'siva.raju'],
        ['name' => 'Maliga A/P Arumugam', 'email' => 'maliga.arumugam'],
        ['name' => 'Murali A/L Sankar', 'email' => 'murali.sankar'],
        ['name' => 'Shamala A/P Nair', 'email' => 'shamala.nair'],
        ['name' => 'Dinesh A/L Prakash', 'email' => 'dinesh.prakash'],
        ['name' => 'Uma A/P Devi', 'email' => 'uma.devi'],
        ['name' => 'Hazrina Binti Hamid', 'email' => 'hazrina.hamid'],
        ['name' => 'Nasir Bin Razali', 'email' => 'nasir.razali'],
        ['name' => 'Aishah Binti Ahmad', 'email' => 'aishah.ahmad'],
        ['name' => 'Zamri Bin Samsuddin', 'email' => 'zamri.samsuddin'],
        ['name' => 'Fauziah Binti Mustapha', 'email' => 'fauziah.mustapha'],
        ['name' => 'Hamdan Bin Osman', 'email' => 'hamdan.osman'],
    ];
    
    private $cities = [
        ['city' => 'Shah Alam', 'state' => 'Selangor', 'postcode' => '40100'],
        ['city' => 'Petaling Jaya', 'state' => 'Selangor', 'postcode' => '46050'],
        ['city' => 'Kuala Lumpur', 'state' => 'Kuala Lumpur', 'postcode' => '50050'],
        ['city' => 'Johor Bahru', 'state' => 'Johor', 'postcode' => '80100'],
        ['city' => 'Melaka', 'state' => 'Melaka', 'postcode' => '75000'],
        ['city' => 'Ipoh', 'state' => 'Perak', 'postcode' => '30000'],
        ['city' => 'George Town', 'state' => 'Pulau Pinang', 'postcode' => '10000'],
        ['city' => 'Kota Bharu', 'state' => 'Kelantan', 'postcode' => '15000'],
        ['city' => 'Kuantan', 'state' => 'Pahang', 'postcode' => '25000'],
        ['city' => 'Kota Kinabalu', 'state' => 'Sabah', 'postcode' => '88000'],
    ];

    private function generateCPDValue(): float
    {
        // Dummy data should always meet promotion eligibility (100%)
        return 100.00;
    }

    public function run()
    {
        $this->userModel = new UserModel();
        $this->profileModel = new UserProfileModel();
        $this->appModel = new PromotionApplicationModel();
        $this->trackModel = new TrackSelectionModel();
        $this->extEvalModel = new ExternalEvaluatorModel();
        $this->hrEvalModel = new HREvaluatorSelectionModel();
        $this->activityModel = new ActivityLogModel();
        $this->docModel = new UserDocumentModel();

        // Single DB connection reused for criteria lookups
        $db = \Config\Database::connect();

        // Load Faker for generating realistic dummy data
        require VENDORPATH . 'autoload.php';
        $this->faker = \Faker\Factory::create('en_MY');

        $file = APPPATH . 'Database/Seeds/data/Updated_Simulated_KPI_Dataset.csv';

        if (!file_exists($file)) {
            echo "File not found: {$file}\n";
            return;
        }

        $handle = fopen($file, 'r');
        if (!$handle) {
            echo "Unable to open file: {$file}\n";
            return;
        }

        // Read header
        $headers = fgetcsv($handle);
        $headerCount = count($headers);

        $faculties = [
            'Faculty of Languages and Communications UPSI',
            'Faculty of Computing and Meta-Technology UPSI',
            'Faculty of Human Development UPSI',
            'Faculty of Sciences and Mathematics UPSI',
            'Faculty of Management and Economics UPSI',
            'Faculty of Human Sciences UPSI',
            'Faculty of Art, Sustainability and Creative Industry UPSI',
            'Faculty of Music and Performing Arts UPSI',
            'Faculty of Sports Sciences and Coaching UPSI',
            'Faculty of Technical and Vocational UPSI'
        ];

        // Map faculties to departments
        $faculty_departments = [
            'Faculty of Languages and Communications UPSI' => [
                'Department of Malay Language and Literature',
                'Department of English Language and Literature',
                'Department of Communication and Media',
                'Department of Ethnic Languages',
                'Department of Modern Languages (Arabic / Chinese / Tamil Programs)',
            ],
            'Faculty of Human Development UPSI' => [
                'Department of Educational Studies',
                'Department of Early Childhood Education',
                'Department of Psychology',
                'Department of Special Education',
                'Department of Guidance and Counselling',
            ],
            'Faculty of Sciences and Mathematics UPSI' => [
                'Department of Biology',
                'Department of Physics',
                'Department of Chemistry',
                'Department of Mathematics',
            ],
            'Faculty of Management and Economics UPSI' => [
                'Department of Economics',
                'Department of Educational Management',
                'Department of Accounting and Finance',
                'Department of Business Management and Entrepreneurship',
            ],
            'Faculty of Human Sciences UPSI' => [
                'Department of Geography and Environment',
                'Department of History',
                'Department of Islamic Studies',
                'Department of Malaysian Studies',
                'Department of Moral, Civic, and Character Education',
            ],
            'Faculty of Art, Sustainability and Creative Industry UPSI' => [
                'Department of Creative Multimedia',
                'Department of Art and Design',
            ],
            'Faculty of Music and Performing Arts UPSI' => [
                'Department of Music and Music Education',
                'Department of Performing Arts',
            ],
            'Faculty of Sports Sciences and Coaching UPSI' => [
                'Department of Physical Education and Sports Science',
                'Department of Coaching Science',
                'Department of Health Sciences',
            ],
            'Faculty of Technical and Vocational UPSI' => [
                'Department of Agricultural Science',
                'Department of Engineering Technology',
                'Department of Hospitality and Consumer Science',
            ],
            'Faculty of Computing and Meta-Technology UPSI' => [
                'Department of Computer Science and Digital Technology (SKTD)',
                'Department of Software Engineering and Smart Technology (KPTP)',
            ],
        ];
        $rowCount = 0;
        $skipped = 0;

        while (($row = fgetcsv($handle)) !== false) {
            if (count($row) < $headerCount) {
                $row = array_pad($row, $headerCount, '');
            }

            // Map CSV columns
            $lecturer_id = trim($row[0] ?? '');
            $track = trim($row[1] ?? '');
            $promotion_target = trim($row[2] ?? 'DS52'); // Grade (DS54, VK7, etc.)
            // Only DS54 and VK7 are open positions; remap any DS52 target upward to DS54
            if (strtoupper($promotion_target) === 'DS52') {
                $promotion_target = 'DS54';
            }
            $num_external_grants = (int)($row[3] ?? 0);
            $num_internal_grants = (int)($row[4] ?? 0);
            $total_grant_value = (int)($row[5] ?? 0);
            $num_scopus = (int)($row[6] ?? 0);
            $num_mycite = (int)($row[7] ?? 0);
            $num_corresponding = (int)($row[8] ?? 0);
            $num_q1_q4 = (int)($row[9] ?? 0);
            $field_relevance_ratio = (float)($row[10] ?? 0);
                        // DEBUG: Output the value being read for field_relevance_ratio
                        echo "Seeding {$lecturer_id}: field_relevance_ratio = {$field_relevance_ratio}\n";
            $scopus_citations = (int)($row[11] ?? 0);
            $scopus_h_index = (int)($row[12] ?? 0);
            $self_cite_ratio = (float)($row[13] ?? 0);
            $num_consultation = (int)($row[14] ?? 0);
            $consultation_value = (int)($row[15] ?? 0);
            $supervision_points = (int)($row[16] ?? 0);
            $num_phd_graduated = (int)($row[17] ?? 0);
            $teaching_credits = (int)($row[18] ?? 0);
            $held_admin_role = strtolower(trim($row[19] ?? 'No')) === 'yes' ? 1 : 0;
            $admin_term_count = (int)($row[20] ?? 0);
            $cpd_completion = strtolower(trim($row[21] ?? 'No')) === 'yes' ? 1 : 0;
            $years_in_grade = (int)($row[22] ?? 0);
            $special_criteria_count = (int)($row[23] ?? 0);
            $eligible = strtolower(trim($row[24] ?? 'No')) === '0' ? 0 : 1;

            if (empty($lecturer_id) || empty($track)) {
                $skipped++;
                continue;
            }

            // Use one of the 100 curated Malaysian names with aligned email
            $nameIndex = ($rowCount % count($this->malaysianNames));
            $selectedName = $this->malaysianNames[$nameIndex];
            $baseName = $selectedName['name'];
            $emailName = $selectedName['email'];
            $emailSuffix = strtolower($lecturer_id);
            $desiredEmail = $emailName . '.' . $emailSuffix . '@example.com';

            // Start with a random faculty; may be overridden by existing user record
            $selectedFaculty = $faculties[array_rand($faculties)];

            // Optionally add Dr. title (50% chance)
            $applyTitle = $this->faker->boolean(50);
            $fullName = $applyTitle ? ('Dr. ' . $baseName) : $baseName;

            // Check if staff_id already exists
            $existingUser = $this->userModel->where('staff_id', $lecturer_id)->first();
            if ($existingUser) {
                $user_id = $existingUser['id'];

                // Prefer the faculty already stored for this user
                $selectedFaculty = $existingUser['faculty'] ?? $selectedFaculty;

                // Assign department based on the FINAL faculty
                $selectedDepartment = '-';
                if (!empty($selectedFaculty) && isset($faculty_departments[$selectedFaculty])) {
                    $selectedDepartment = $faculty_departments[$selectedFaculty][array_rand($faculty_departments[$selectedFaculty])];
                }

                $updates = [];
                // Only add/update department if missing or different
                if (empty($existingUser['department']) || $existingUser['department'] !== $selectedDepartment) {
                    $updates['department'] = $selectedDepartment;
                }
                // Optionally set faculty if it was empty before
                if (empty($existingUser['faculty']) && !empty($selectedFaculty)) {
                    $updates['faculty'] = $selectedFaculty;
                }
                if (($existingUser['name'] ?? '') !== $fullName) {
                    $updates['name'] = $fullName;
                }
                if (($existingUser['email'] ?? '') !== $desiredEmail) {
                    $updates['email'] = $desiredEmail;
                }
                if (!empty($updates)) {
                    $this->userModel->update($user_id, $updates);
                }
            } else {
                // For new users, assign department based on the random faculty
                $selectedDepartment = '-';
                if (!empty($selectedFaculty) && isset($faculty_departments[$selectedFaculty])) {
                    $selectedDepartment = $faculty_departments[$selectedFaculty][array_rand($faculty_departments[$selectedFaculty])];
                }

                $userData = [
                    'staff_id' => $lecturer_id,
                    'name' => $fullName,
                    'email' => $desiredEmail,
                    'password' => password_hash('Password123!', PASSWORD_BCRYPT),
                    'role' => 'lecturer',
                    'faculty' => $selectedFaculty,
                    'department' => $selectedDepartment,
                ];

                try {
                    $this->userModel->insert($userData);
                    $user_id = $this->userModel->getInsertID();
                } catch (\Exception $e) {
                    echo "Error creating user {$lecturer_id}: " . $e->getMessage() . "\n";
                    $skipped++;
                    continue;
                }
            }

            // Infer discipline based on track and grade: check what disciplines have criteria for this combo
            $trackType = $this->mapTrackFromKPI($track, $promotion_target);
            $trackMap = ['general' => 'Trek 1', 'teaching' => 'Trek 2', 'research' => 'Trek 3', 'leadership' => 'Trek 4'];
            $trek = $trackMap[$trackType] ?? 'Trek 1';
            
            $discipline = $this->inferDisciplineByGradeAndTrack($promotion_target, $trek, $rowCount);

            // Create or update user profile
            $existingProfile = $this->profileModel->where('user_id', $user_id)->first();
            
            // Get grade info (current must be lower than target)
            $gradeInfo = $this->getGradeInfo($promotion_target);
            $currentGrade = $gradeInfo['current'];
            $positionName = $gradeInfo['position'];
            
            $cityData = $this->cities[array_rand($this->cities)];
            $dob = $this->faker->dateTimeBetween('-60 years', '-25 years');
            
            // Generate random field of lecturer
            $fields = ['Software Engineering', 'Mathematics', 'Physics', 'Biology', 'Chemistry', 
                      'English Language', 'Business Administration', 'Accounting', 'Information Technology',
                      'Education', 'Psychology', 'History', 'Geography', 'Music', 'Physical Education'];
            $lecturerField = $fields[array_rand($fields)];
            
            // Generate CPD value for profile (reuse same value for consistency)
            $cpdValue = $this->generateCPDValue();
            $cpdFields = ['Teaching & Learning', 'Research Methodology', 'Leadership', 'Curriculum Design', 'Assessment', 'Industry Engagement'];
            $cpdField = $cpdFields[array_rand($cpdFields)];

            // Generate administrative position dummy data for ALL lecturers
            $adminRoles = [
                'Head of Department',
                'Programme Coordinator',
                'Deputy Dean',
                'Faculty Research Coordinator',
                'Quality Assurance Coordinator',
                'Undergraduate Studies Coordinator',
                'Postgraduate Studies Coordinator',
            ];
            $adminRoleTitle = $adminRoles[array_rand($adminRoles)];
            $adminYears = $admin_term_count > 0 ? $admin_term_count : $this->faker->numberBetween(1, 5);

            $profileData = [
                'user_id' => $user_id,
                'gender' => $this->faker->randomElement(['M', 'F']),
                'date_of_birth' => $dob->format('Y-m-d'),
                'phone_mobile' => $this->fakeMobile(),
                'current_position_grade' => $currentGrade,
                'ic_passport' => $this->fakeNRIC($dob),
                'address_line1' => $this->faker->streetAddress(),
                'city' => $cityData['city'],
                'postcode' => $cityData['postcode'],
                'state' => $cityData['state'],
                'country' => 'Malaysia',
                'lecturer_field' => $lecturerField,
                'administrative_position' => $adminRoleTitle,
                'year_of_admin_position' => $adminYears,
                'cpd_value' => $cpdValue,
                'cpd_field' => $cpdField,
            ];

            if ($existingProfile) {
                $this->profileModel->update($existingProfile['id'], $profileData);
            } else {
                $this->profileModel->insert($profileData);
            }

            // Insert or update KPI metrics row
            $kpiModel = new \App\Models\UserKpiMetricModel();
            $existingKpi = $kpiModel->where('user_id', $user_id)->first();

            // Default Mod assignment (will be refined after criteria lookup)
            $defaultModType = 'A';

            $kpiData = [
                'user_id' => $user_id,
                'num_external_grants' => $num_external_grants,
                'num_internal_grants' => $num_internal_grants,
                'total_grant_value' => $total_grant_value,
                'num_scopus' => $num_scopus,
                'num_mycite' => $num_mycite,
                'num_corresponding' => $num_corresponding,
                'num_q1_q4' => $num_q1_q4,
                'field_relevance_ratio' => $field_relevance_ratio,
                'scopus_citations' => $scopus_citations,
                'scopus_h_index' => $scopus_h_index,
                'num_consultation' => $num_consultation,
                'consultation_value' => $consultation_value,
                'supervision_points' => $supervision_points,
                'mod_type' => $defaultModType,
                'mod_points' => (float) $supervision_points,
                'num_phd_graduated' => $num_phd_graduated,
                'teaching_credits' => $teaching_credits,
                'years_in_grade' => $years_in_grade,
            ];
            if ($existingKpi) {
                $kpiModel->update($existingKpi['id'], $kpiData);
            } else {
                $kpiModel->insert($kpiData);
            }

            // Seed deterministic document sets for ALL users so that:
            // - Every user has publication, research (Geran Luar/Dalam) and consultation files
            // - These files, together with KPI metrics, are enough to meet
            //   the promotion criteria targets for those categories
            $this->docModel->where('user_id', $user_id)->delete();

            // Look up KPI promotion criteria for this user's grade + track
            $crit = $db->table('kpi_promotion_criteria')
                       ->where('promotion_target', strtoupper($promotion_target))
                       ->where('track', $trek)
                       ->get()
                       ->getRowArray();

            $min_scopus_pubs = (int)($crit['min_scopus_pubs'] ?? 0);
            $min_grants      = (int)($crit['min_grants'] ?? 0);
            $min_consults    = (int)($crit['min_consultations'] ?? 0);
            $min_supervision = (int)($crit['supervision_points'] ?? 0);

            // Derive a simple Mod (A/B/C) label based on track/grade so
            // every lecturer has a deterministic Mod value.
            $gradeUpper = strtoupper($promotion_target);
            $modType = 'A';
            if (stripos($trek, '2') !== false) {
                $modType = 'B';
            } elseif (stripos($trek, '3') !== false) {
                $modType = 'C';
            } elseif (stripos($trek, '4') !== false) {
                $modType = ($gradeUpper === 'VK7') ? 'B' : 'A';
            }

            // Ensure Mod points meet or exceed the supervision threshold
            $modPoints = (float) max($supervision_points, $min_supervision);
            $kpiModel
                ->where('user_id', $user_id)
                ->set(['mod_type' => $modType, 'mod_points' => $modPoints])
                ->update();

            // Teaching load is stored as a text like "6" or
            // "12 (6 per semester)"; extract the maximum integer from it
            $teachLoadStr = (string)($crit['teaching_load'] ?? '');
            $teachTarget  = 0;
            if ($teachLoadStr !== '') {
                preg_match_all('/\d+/', $teachLoadStr, $m);
                if (! empty($m[0])) {
                    $teachTarget = (int) max($m[0]);
                }
            }

            // For display purposes we want the "actual" values in the
            // lecturer Overall Progress card to correspond directly to
            // the number of uploaded files. So we seed enough files to
            // meet the criteria targets using files alone.

            // If a target is zero/missing we still create at least 1 file
            $pubFilesNeeded = max(1, $min_scopus_pubs > 0 ? $min_scopus_pubs : 1);
            // For research we create at least 2 files so both Geran Luar
            // and Geran Dalam sections always have something to show.
            $grantFilesNeeded = max(2, $min_grants > 0 ? $min_grants : 2);
            $consultFilesNeeded = max(1, $min_consults > 0 ? $min_consults : 1);
            // Teaching & supervision uploads are no longer required in the
            // promotion workflow, so we do not create dummy files for these
            // document types.

            // Publication files (single bucket)
            for ($i = 0; $i < $pubFilesNeeded; $i++) {
                $this->docModel->insert([
                    'user_id' => $user_id,
                    'document_type' => 'publication',
                    'filepath' => "uploads/documents/{$lecturer_id}_publication_" . ($i + 1) . ".pdf",
                    'filename' => "Publication File " . ($i + 1),
                    'is_active' => 1,
                    'dean_status' => 'pending',
                    'dean_remark' => '',
                ]);
            }

            // Research files: split across Geran Luar and Geran Dalam buckets
            $luarFiles  = max(1, intdiv($grantFilesNeeded, 2));
            $dalamFiles = max(1, $grantFilesNeeded - $luarFiles);

            for ($i = 0; $i < $luarFiles; $i++) {
                $this->docModel->insert([
                    'user_id' => $user_id,
                    'document_type' => 'research-geran-luar',
                    'filepath' => "uploads/documents/{$lecturer_id}_research_luar_" . ($i + 1) . ".pdf",
                    'filename' => "Geran Luar File " . ($i + 1),
                    'is_active' => 1,
                    'dean_status' => 'pending',
                    'dean_remark' => '',
                ]);
            }

            for ($i = 0; $i < $dalamFiles; $i++) {
                $this->docModel->insert([
                    'user_id' => $user_id,
                    'document_type' => 'research-geran-dalam',
                    'filepath' => "uploads/documents/{$lecturer_id}_research_dalam_" . ($i + 1) . ".pdf",
                    'filename' => "Geran Dalam File " . ($i + 1),
                    'is_active' => 1,
                    'dean_status' => 'pending',
                    'dean_remark' => '',
                ]);
            }

            // Consultation files
            for ($i = 0; $i < $consultFilesNeeded; $i++) {
                $this->docModel->insert([
                    'user_id' => $user_id,
                    'document_type' => 'consultation',
                    'filepath' => "uploads/documents/{$lecturer_id}_consultation_" . ($i + 1) . ".pdf",
                    'filename' => "Consultation File " . ($i + 1),
                    'is_active' => 1,
                    'dean_status' => 'pending',
                    'dean_remark' => '',
                ]);
            }

            // Teaching and Supervision files are intentionally not seeded
            // anymore because these pages have been removed from the
            // promotion workflow and no uploads are expected.

            // Optional additional evidence categories (no external evaluator files by default)
            $extraCategories = ['cv', 'promotion'];
            foreach ($extraCategories as $cat) {
                $numExtra = rand(0, 2); // up to 2 files per extra category
                for ($i = 0; $i < $numExtra; $i++) {
                    $this->docModel->insert([
                        'user_id' => $user_id,
                        'document_type' => $cat,
                        'filepath' => "uploads/documents/{$lecturer_id}_{$cat}_" . ($i + 1) . ".pdf",
                        'filename' => ucwords(str_replace('-', ' ', $cat)) . " File " . ($i + 1),
                        'is_active' => 1,
                        'dean_status' => 'pending',
                        'dean_remark' => '',
                    ]);
                }
            }

            // Split lecturers: first 50 are approved, next 50 are draft
            // Determine if this is an approved or draft application
            $isApproved = ($rowCount % 2 === 0); // Alternating: 50 approved, 50 draft
            
            {
                $existingApp = $this->appModel->where('user_id', $user_id)->first();
                
                if (!$existingApp) {
                    $yearNow = (int) Time::now()->getYear();
                    
                    // Generate property declaration data (must be within the latest 5 years)
                    $propertyValue = $this->faker->numberBetween(100000, 1000000);
                    $propertyYear = $yearNow - $this->faker->numberBetween(0, 7); // may fall outside 5-year window
                    $propertyDeclared = ($propertyYear >= ($yearNow - 4)) ? 1 : 0; // Yes if within latest 5 years
                    
                    // Generate LNPT scores for 3 years with year labels
                    $lnpt_year1 = $this->faker->numberBetween(50, 100);
                    $lnpt_year2 = $this->faker->numberBetween(50, 100);
                    $lnpt_year3 = $this->faker->numberBetween(50, 100);
                    $lnpt_scores = ($yearNow - 2) . ":{$lnpt_year3}," . ($yearNow - 1) . ":{$lnpt_year2}," . $yearNow . ":{$lnpt_year1}";

                    // CPD random value and field
                    $cpdValue = $this->generateCPDValue();
                    $cpdFields = ['Teaching & Learning', 'Research Methodology', 'Leadership', 'Curriculum Design', 'Assessment', 'Industry Engagement'];
                    $cpdField = $cpdFields[array_rand($cpdFields)];
                    
                    $appData = [
                        'user_id' => $user_id,
                        'status' => $isApproved ? 'approved' : 'draft',
                        'position_applied_for' => $positionName,
                        'gred' => $promotion_target,
                        'discipline' => $discipline,
                        'nation_card_no' => $this->fakeNRIC($dob),
                        'mobile_phone_no' => $this->fakeMobile(),
                        'office_phone_no' => $this->fakeOffice(),
                        // Use the lecturer's faculty as the responsibility centre
                        'responsibility_centre' => $selectedFaculty,
                        'date_appointment_current' => $this->faker->dateTimeBetween('-15 years', '-5 years')->format('Y-m-d'),
                        'date_appointment_service' => $this->faker->dateTimeBetween('-20 years', '-10 years')->format('Y-m-d'),
                        'date_confirmation' => $this->faker->dateTimeBetween('-10 years', '-3 years')->format('Y-m-d'),
                        'lnpt_scores' => $lnpt_scores,
                        'cpd_value' => $cpdValue,
                        'cpd_field' => $cpdField,
                        'free_from_disciplinary' => 1,
                        'passed_property_declaration' => $propertyDeclared,
                        'property_value' => $propertyValue,
                        'property_year' => $propertyYear,
                        'property_notes' => "Property Value: RM {$propertyValue} | Declaration Year: {$propertyYear}",
                        'passed_macc' => 1,
                        'free_from_education_loan' => $this->faker->randomElement([0, 1]),
                        // NO pre-filled agreements - lecturer must tick themselves
                        'applicant_agree_transfer' => 0,
                        'applicant_agree_success' => 0,
                        'applicant_agree_placement' => 0,
                        'applicant_agree_final' => 0,
                        'applicant_date' => $isApproved ? Time::now()->subMonths(2) : null,
                    ];
                    
                    // Add dean and HR approval data for approved applications
                    if ($isApproved) {
                        $deanNames = ['Prof. Dr. Ahmad bin Hassan', 'Prof. Dr. Siti Aminah', 'Prof. Dr. Kumar Rajesh', 
                                      'Prof. Dr. Chen Wei', 'Assoc. Prof. Dr. Farah Nadia', 'Prof. Dr. Zulkifli Ibrahim'];
                        $appData['dean_remarks'] = 'Application is supported. Applicant meets all criteria.';
                        $appData['dean_decision_date'] = Time::now()->subMonths(1)->format('Y-m-d');
                        $appData['hr_macc_check'] = 1;
                        $appData['hr_loan_check'] = 1;
                        $appData['hr_remarks'] = 'All verifications completed. Application approved.';
                        $appData['hr_decision_date'] = Time::now()->subDays(15)->format('Y-m-d');
                    }

                    try {
                        $this->appModel->insert($appData);
                        
                        // Create track selection (NO pre-filled agreement for draft)
                        $trackType = $this->mapTrackFromKPI($track, $promotion_target);
                        $this->trackModel->insert([
                            'user_id' => $user_id,
                            'selection_type' => $trackType,
                            'selected_track' => $trackType,
                            'justification' => $this->faker->realText(200),
                            'applicant_agree' => $isApproved ? 1 : 0,
                            'applicant_date' => $isApproved ? Time::now()->subMonths(2) : null,
                            'jkkpu_meeting_no' => $isApproved ? 'JKKPU/' . $yearNow . '/' . str_pad($rowCount, 3, '0', STR_PAD_LEFT) : null,
                        ]);

                    } catch (\Exception $e) {
                        echo "Error creating application for {$lecturer_id}: " . $e->getMessage() . "\n";
                        $skipped++;
                        continue;
                    }
                } else {
                    // Update required fields for existing applications (including responsibility centre)
                    $yearNow = (int) Time::now()->getYear();
                    $propertyYear = $yearNow - $this->faker->numberBetween(0, 7); // may fall outside 5-year window
                    $propertyDeclared = ($propertyYear >= ($yearNow - 4)) ? 1 : 0; // Yes if within latest 5 years

                    try {
                        $this->appModel->update($existingApp['id'], [
                            'passed_property_declaration' => $propertyDeclared,
                            'property_year' => $propertyYear,
                            'discipline' => $existingApp['discipline'] ?? $discipline,
                            'cpd_value' => 100.00,
                            // Ensure responsibility centre is aligned with the user's faculty
                            'responsibility_centre' => $selectedFaculty,
                        ]);
                    } catch (\Exception $e) {
                        // non-fatal; continue
                    }
                }

                // Do NOT seed external evaluators or their CV files in dummy data.
                // Lecturers must upload/select external evaluators themselves in the real workflow.
                if ($isApproved) {
                    // Ensure tables are clean for this user but leave them empty
                    $this->extEvalModel->where('user_id', $user_id)->delete();
                    $this->hrEvalModel->where('user_id', $user_id)->delete();
                }
            }
            
            // Seed recent activity history ONLY for approved applications (outside the if block)
            if ($isApproved) {
                $this->activityModel->where('user_id', $user_id)->delete();
                $activityNow = Time::now();
                $activityEntries = [
                    ['action' => 'application_submitted', 'description' => 'Submitted application for ' . $promotion_target, 'created_at' => $activityNow->subDays(15)->toDateTimeString()],
                    ['action' => 'documents_uploaded', 'description' => 'Uploaded supporting documents (publication/teaching)', 'created_at' => $activityNow->subDays(12)->toDateTimeString()],
                    ['action' => 'dean_approved', 'description' => 'Dean approved the application', 'created_at' => $activityNow->subDays(8)->toDateTimeString()],
                    ['action' => 'external_evaluator_selected', 'description' => 'HR approved 3 external evaluators', 'created_at' => $activityNow->subDays(5)->toDateTimeString()],
                    ['action' => 'application_approved', 'description' => 'Application approved by HR and Dean', 'created_at' => $activityNow->subDays(2)->toDateTimeString()],
                ];
                foreach ($activityEntries as $entry) {
                    $this->activityModel->insert([
                        'user_id' => $user_id,
                        'action' => $entry['action'],
                        'description' => $entry['description'],
                        'created_at' => $entry['created_at'],
                    ]);
                }
            }
            
            // Update document approval status for approved applications (do this outside the existingApp check)
            if ($isApproved) {
                $this->docModel->where('user_id', $user_id)
                    ->set([
                        'dean_status' => 'approved',
                        'dean_remark' => 'Reviewed and approved',
                        'dean_decision_date' => Time::now()->subDays(rand(3, 10))->toDateString()
                    ])
                    ->update();
            }

            $rowCount++;
            if ($rowCount % 50 === 0) {
                echo "Processed {$rowCount} KPI records...\n";
            }
        }

        fclose($handle);
        echo "✓ KPI Dataset import complete. Total records: {$rowCount}, Skipped: {$skipped}\n";
    }

    /**
     * Map KPI track to promotion track type
     */
    private function mapTrackFromKPI($csvTrack, $grade)
    {
        $trackMap = [
            'Trek 1' => 'general',
            'Trek 2' => 'teaching',
            'Trek 3' => 'research',
            'Trek 4' => 'leadership',
        ];
        
        return $trackMap[trim($csvTrack)] ?? 'general';
    }

    /**
     * Get current grade (one level below target) and position name for target grade
     */
    private function getGradeInfo($targetGrade)
    {
        $gradeMap = [
            'DS52' => ['current' => 'DS51', 'position' => 'Senior Lecturer'],
            'DS54' => ['current' => 'DS52', 'position' => 'Associate Professor'],
            'VK7' => ['current' => 'DS54', 'position' => 'Professor'],
        ];
        
        $normalized = strtoupper(trim($targetGrade));
        return $gradeMap[$normalized] ?? ['current' => 'DS45', 'position' => 'Lecturer'];
    }

    private function fakeMobile(): string
    {
        // Format: 01X-XXXXXXX (Malaysia)
        $prefix = $this->faker->numberBetween(0, 9);
        $middle = $this->faker->numberBetween(1000000, 9999999);
        return '01' . $prefix . '-' . str_pad($middle, 7, '0', STR_PAD_LEFT);
    }

    private function fakeOffice(): string
    {
        // Simple office pattern 03-XXXXXXX
        $num = $this->faker->numberBetween(1000000, 9999999);
        return '03-' . str_pad($num, 7, '0', STR_PAD_LEFT);
    }

    private function fakeNRIC(\DateTimeInterface $dob): string
    {
        // Malaysia NRIC: YYMMDD-PP-XXXX (PP = place code approx; using random 01-99)
        $yy = $dob->format('y');
        $mm = $dob->format('m');
        $dd = $dob->format('d');
        $place = str_pad((string)$this->faker->numberBetween(1, 99), 2, '0', STR_PAD_LEFT);
        $serial = str_pad((string)$this->faker->numberBetween(0, 9999), 4, '0', STR_PAD_LEFT);
        return "{$yy}{$mm}{$dd}-{$place}-{$serial}";
    }

    private function inferDiscipline(string $faculty, int $rowIndex): string
    {
        $sAndT = [
            'Faculty of Computing and Meta-Technology UPSI',
            'Faculty of Sciences and Mathematics UPSI',
            'Faculty of Sports Sciences and Coaching UPSI',
            'Faculty of Technical and Vocational UPSI',
        ];
        $social = [
            'Faculty of Languages and Communications UPSI',
            'Faculty of Human Development UPSI',
            'Faculty of Management and Economics UPSI',
            'Faculty of Human Sciences UPSI',
            'Faculty of Art, Sustainability and Creative Industry UPSI',
            'Faculty of Music and Performing Arts UPSI',
        ];

        if (in_array($faculty, $sAndT, true)) {
            return 'S&T';
        }
        if (in_array($faculty, $social, true)) {
            return 'SS';
        }
        return ($rowIndex % 2 === 0) ? 'S&T' : 'SS';
    }

    /**
     * Infer discipline by checking kpi_promotion_criteria for the given grade+track combo.
     * Returns the discipline that has matching criteria; prefers S&T if both exist.
     */
    private function inferDisciplineByGradeAndTrack(string $grade, string $trek, int $rowIndex): string
    {
        try {
            $db = \Config\Database::connect();
            $disciplines = $db->table('kpi_promotion_criteria')
                              ->select('discipline')
                              ->where('promotion_target', strtoupper(trim($grade)))
                              ->where('track', trim($trek))
                              ->distinct()
                              ->get()
                              ->getResultArray();

            if (!empty($disciplines)) {
                $availableDisciplines = array_column($disciplines, 'discipline');
                // Prefer S&T if it exists; fall back to first available
                if (in_array('S&T', $availableDisciplines)) {
                    return 'S&T';
                }
                if (in_array('SS', $availableDisciplines)) {
                    return 'SS';
                }
                return $availableDisciplines[0] ?? 'S&T';
            }
        } catch (\Exception $e) {
            log_message('warning', 'Failed to infer discipline from criteria: ' . $e->getMessage());
        }

        // Fallback: alternate between S&T and SS based on row index
        return ($rowIndex % 2 === 0) ? 'S&T' : 'SS';
    }
}
