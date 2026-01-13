<?php

namespace App\Database\Seeds;

use App\Models\UserModel;
use App\Models\UserProfileModel;
use CodeIgniter\I18n\Time;
use CodeIgniter\Database\Seeder;

class CreateTestAccountsSeeder extends Seeder
{
    public function run()
    {
        $userModel = new UserModel();
        $profileModel = new UserProfileModel();

        // Faculty list for dean assignments
        $faculties = [
            'Faculty of Languages and Communications UPSI' => 'FBK',
            'Faculty of Computing and Meta-Technology UPSI' => 'FKMT',
            'Faculty of Human Development UPSI' => 'FPM',
            'Faculty of Sciences and Mathematics UPSI' => 'FSM',
            'Faculty of Management and Economics UPSI' => 'FPE',
            'Faculty of Human Sciences UPSI' => 'FSK',
            'Faculty of Art, Sustainability and Creative Industry UPSI' => 'FSKIK',
            'Faculty of Music and Performing Arts UPSI' => 'FMSP',
            'Faculty of Sports Sciences and Coaching UPSI' => 'FSSK',
            'Faculty of Technical and Vocational UPSI' => 'FTV',
        ];

        // Realistic Malaysian dean names for each faculty
        $deanNames = [
            'FBK' => 'Prof. Dr. Ahmad bin Hassan',
            'FKMT' => 'Prof. Dr. Siti Aminah binti Abdullah',
            'FPM' => 'Prof. Dr. Kumar Rajesh',
            'FSM' => 'Assoc. Prof. Dr. Chen Wei Ming',
            'FPE' => 'Prof. Dr. Farah Nadia binti Yusof',
            'FSK' => 'Prof. Dr. Zulkifli bin Ibrahim',
            'FSKIK' => 'Assoc. Prof. Dr. Anita Devi',
            'FMSP' => 'Prof. Dr. Lim Hui Ying',
            'FSSK' => 'Prof. Dr. Hafiz bin Rashid',
            'FTV' => 'Prof. Dr. Priya Meena',
        ];

        // Create 10 Dean accounts (one per faculty)
        $deanCounter = 1;
        foreach ($faculties as $fullFaculty => $shortCode) {
            $staffId = 'DEAN' . str_pad($deanCounter, 3, '0', STR_PAD_LEFT);
            $email = 'dean.' . strtolower($shortCode) . '@upsi.edu.my';
            $deanName = $deanNames[$shortCode] ?? 'Dr. Dean ' . $shortCode;
            
            $existing = $userModel->where('staff_id', $staffId)->first();
            
            if (!$existing) {
                $userData = [
                    'staff_id' => $staffId,
                    'name' => $deanName,
                    'email' => $email,
                    'password' => password_hash('Password123!', PASSWORD_BCRYPT),
                    'role' => 'dean',
                    'faculty' => $fullFaculty,
                ];
                
                $userModel->insert($userData);
                $user_id = $userModel->getInsertID();

                $profileModel->insert([
                    'user_id' => $user_id,
                    'gender' => ($deanCounter % 2 === 0) ? 'F' : 'M',
                    'date_of_birth' => '1970-01-15',
                    'phone_mobile' => '012-' . str_pad($deanCounter * 111111, 7, '0', STR_PAD_LEFT),
                    'current_position_grade' => 'DS54',
                    'ic_passport' => '7001' . str_pad($deanCounter, 2, '0', STR_PAD_LEFT) . '-01-' . str_pad($deanCounter * 100, 4, '0', STR_PAD_LEFT),
                    'address_line1' => 'Universiti Pendidikan Sultan Idris',
                    'city' => 'Tanjong Malim',
                    'postcode' => '35900',
                    'state' => 'Perak',
                    'country' => 'Malaysia',
                ]);

                echo "✓ Created dean for {$shortCode}: {$deanName} ({$email})\n";
            }
            
            $deanCounter++;
        }

        // Create one HR account with proper name
        $hrStaffId = 'HR001';
        $hrEmail = 'hr@upsi.edu.my';
        $hrName = 'Puan Siti Nurhaliza binti Ahmad';
        
        $existingHr = $userModel->where('staff_id', $hrStaffId)->first();
        if (!$existingHr) {
            $hrData = [
                'staff_id' => $hrStaffId,
                'name' => $hrName,
                'email' => $hrEmail,
                'password' => password_hash('Password123!', PASSWORD_BCRYPT),
                'role' => 'hr',
                'faculty' => null,
            ];
            
            $userModel->insert($hrData);
            $hrUserId = $userModel->getInsertID();

            $profileModel->insert([
                'user_id' => $hrUserId,
                'gender' => 'F',
                'date_of_birth' => '1975-05-20',
                'phone_mobile' => '013-7654321',
                'current_position_grade' => 'N54',
                'ic_passport' => '750520-01-1234',
                'address_line1' => 'Bahagian Sumber Manusia, UPSI',
                'city' => 'Tanjong Malim',
                'postcode' => '35900',
                'state' => 'Perak',
                'country' => 'Malaysia',
            ]);

            echo "✓ Created HR: {$hrName} ({$hrEmail})\n";
        }

        echo "\n✓ Test accounts setup complete!\n";
        echo "10 Dean accounts created (one per faculty) with proper names\n";
        echo "1 HR account: {$hrName} ({$hrEmail})\n";
    }
}
