<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use App\Models\UserModel;

class UserDepartmentSeeder extends Seeder
{
    public function run()
    {
        $userModel = new UserModel();

        // Map faculties (as stored in users.faculty) to departments
        $facultyDepartments = [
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

        // Get all users (100 dummy users plus any others)
        $users = $userModel->findAll();
        $updated = 0;

        foreach ($users as $user) {
            $faculty = $user['faculty'] ?? null;
            if (!$faculty || !isset($facultyDepartments[$faculty])) {
                continue; // Skip users without a mapped faculty
            }

            // Only set department if empty/NULL, so we don't override any manual values
            if (!empty($user['department'])) {
                continue;
            }

            $departments = $facultyDepartments[$faculty];
            $department = $departments[array_rand($departments)];

            $userModel->update($user['id'], ['department' => $department]);
            $updated++;
        }

        echo "UserDepartmentSeeder: updated department for {$updated} users.\n";
    }
}
