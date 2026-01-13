<?php

namespace App\Database\Seeds;

use App\Models\UserModel;
use App\Models\UserProfileModel;
use App\Models\PromotionApplicationModel;
use CodeIgniter\Database\Seeder;

class ImportSpreadsheetSeeder extends Seeder
{
    public function run()
    {
        $dataDir = APPPATH . 'Database/Seeds/data/';
        $excelCandidates = [
            $dataDir . 'Updated_Simulated_KPI_Dataset.xlsx',
            $dataDir . 'Updated_Simulated_KPI_Dataset.xls',
            $dataDir . 'Updated_Simulated_KPI_Dataset.csv',
        ];

        $file = null;
        foreach ($excelCandidates as $path) {
            if (is_file($path)) { $file = $path; break; }
        }

        if (!$file) {
            echo "[ImportSpreadsheetSeeder] No input file found.\n";
            echo "Place your Excel/CSV at: app/Database/Seeds/data/Updated_Simulated_KPI_Dataset.xlsx\n";
            return;
        }

        $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
        $rowsBySheet = [];

        if ($ext === 'csv') {
            $rowsBySheet['sheet1'] = $this->readCsv($file);
        } else {
            if (!class_exists('PhpOffice\\PhpSpreadsheet\\IOFactory')) {
                echo "PhpSpreadsheet not installed. Run: composer require phpoffice/phpspreadsheet\n";
                return;
            }
            $rowsBySheet = $this->readExcel($file);
        }

        $users = new UserModel();
        $profiles = new UserProfileModel();
        $applications = new PromotionApplicationModel();

        $maps = $this->getHeaderMaps();

        // Detect sheets by headers or names
        $detected = [ 'users' => null, 'user_profiles' => null, 'promotion_applications' => null ];
        foreach ($rowsBySheet as $sheetName => $rows) {
            if (empty($rows)) continue;
            $headers = array_map(function($h){ return $this->norm($h); }, $rows[0] ?? []);
            if ($this->isUsersHeaders($headers)) $detected['users'] = $sheetName;
            if ($this->isProfilesHeaders($headers)) $detected['user_profiles'] = $sheetName;
            if ($this->isApplicationsHeaders($headers)) $detected['promotion_applications'] = $sheetName;
            $n = strtolower($sheetName);
            if (strpos($n, 'user_profile') !== false) $detected['user_profiles'] = $sheetName;
            if (strpos($n, 'promotion') !== false) $detected['promotion_applications'] = $sheetName;
            if (strpos($n, 'user') !== false && !$detected['users']) $detected['users'] = $sheetName;
        }

        if ($detected['users'] && !empty($rowsBySheet[$detected['users']])) {
            $this->importUsers($users, $rowsBySheet[$detected['users']], $maps['users']);
        }

        if ($detected['user_profiles'] && !empty($rowsBySheet[$detected['user_profiles']])) {
            $this->importProfiles($profiles, $users, $rowsBySheet[$detected['user_profiles']], $maps['user_profiles']);
        }

        if ($detected['promotion_applications'] && !empty($rowsBySheet[$detected['promotion_applications']])) {
            $this->importApplications($applications, $users, $rowsBySheet[$detected['promotion_applications']], $maps['promotion_applications']);
        }

        echo "Import complete.\n";
    }

    private function getHeaderMaps(): array
    {
        return [
            'users' => [
                'staffid' => 'staff_id',
                'staff_id' => 'staff_id',
                'name' => 'name', 'fullname' => 'name', 'username' => 'name',
                'email' => 'email', 'mail' => 'email',
                'password' => 'password', 'pwd' => 'password',
                'role' => 'role',
                'faculty' => 'faculty'
            ],
            'user_profiles' => [
                'userid' => 'user_id', 'user_id' => 'user_id', 'staffid' => 'staff_id',
                'currentpositiongrade' => 'current_position_grade', 'currentposition_grade' => 'current_position_grade', 'grade' => 'current_position_grade',
                'phonemobile' => 'phone_mobile', 'mobile' => 'phone_mobile',
                'ic' => 'ic_passport', 'icpassport' => 'ic_passport', 'nationalid' => 'ic_passport'
            ],
            'promotion_applications' => [
                'userid' => 'user_id', 'user_id' => 'user_id', 'staffid' => 'staff_id',
                'status' => 'status',
                'positionapplied' => 'position_applied_for', 'positionappliedfor' => 'position_applied_for',
                'gred' => 'gred', 'grade' => 'gred',
                'nationalcardno' => 'nation_card_no', 'nationcardno' => 'nation_card_no', 'ic' => 'nation_card_no',
                'mobilephoneno' => 'mobile_phone_no', 'mobile' => 'mobile_phone_no',
                'officephoneno' => 'office_phone_no', 'office' => 'office_phone_no',
                'responsibilitycentre' => 'responsibility_centre', 'rc' => 'responsibility_centre', 'costcentre' => 'responsibility_centre',
                'dateappointmentcurrent' => 'date_appointment_current',
                'dateappointmentservice' => 'date_appointment_service',
                'dateconfirmation' => 'date_confirmation',
                'lnpt' => 'lnpt_scores', 'lnptscores' => 'lnpt_scores',
                'discipline' => 'discipline',
                'freefromdisciplinary' => 'free_from_disciplinary', 'disciplinary' => 'free_from_disciplinary',
                'disciplinarytype' => 'disciplinary_type', 'disciplinarydate' => 'disciplinary_date',
                'passedpropertydeclaration' => 'passed_property_declaration', 'propertynotes' => 'property_notes',
                'passedmacc' => 'passed_macc', 'freefromeducationloan' => 'free_from_education_loan',
                'applicantagreetransfer' => 'applicant_agree_transfer',
                'applicantagreesuccess' => 'applicant_agree_success',
                'applicantagreeplacement' => 'applicant_agree_placement',
                'applicantagreefinal' => 'applicant_agree_final',
                'applicantdate' => 'applicant_date'
            ],
        ];
    }

    private function importUsers(UserModel $users, array $rows, array $map): void
    {
        $headers = $this->normalizeHeaders($rows[0] ?? []);
        for ($i = 1; $i < count($rows); $i++) {
            $raw = $this->assocRow($headers, $rows[$i]);
            $data = $this->mapRow($raw, $map);
            if (empty($data['staff_id']) || empty($data['email'])) continue;
            if (!empty($data['password']) && strlen((string)$data['password']) < 40) {
                $data['password'] = password_hash((string)$data['password'], PASSWORD_BCRYPT);
            }
            if (empty($data['password'])) {
                $data['password'] = password_hash('Password123!', PASSWORD_BCRYPT);
            }
            try { $users->insert($data); } catch (\Throwable $e) { /* ignore duplicates */ }
        }
    }

    private function importProfiles(UserProfileModel $profiles, UserModel $users, array $rows, array $map): void
    {
        $headers = $this->normalizeHeaders($rows[0] ?? []);
        for ($i = 1; $i < count($rows); $i++) {
            $raw = $this->assocRow($headers, $rows[$i]);
            $data = $this->mapRow($raw, $map);

            if (empty($data['user_id']) && !empty($raw['staff_id'])) {
                $u = $users->where('staff_id', $raw['staff_id'])->first();
                if ($u) $data['user_id'] = $u['id'];
            }
            if (empty($data['user_id'])) continue;

            try { $profiles->insert($data); } catch (\Throwable $e) { /* ignore duplicates */ }
        }
    }

    private function importApplications(PromotionApplicationModel $apps, UserModel $users, array $rows, array $map): void
    {
        $headers = $this->normalizeHeaders($rows[0] ?? []);
        for ($i = 1; $i < count($rows); $i++) {
            $raw = $this->assocRow($headers, $rows[$i]);
            $data = $this->mapRow($raw, $map);

            if (empty($data['user_id']) && !empty($raw['staff_id'])) {
                $u = $users->where('staff_id', $raw['staff_id'])->first();
                if ($u) $data['user_id'] = $u['id'];
            }
            if (empty($data['user_id'])) continue;

            foreach (['free_from_disciplinary','passed_property_declaration','passed_macc','free_from_education_loan'] as $yn) {
                if (isset($data[$yn])) {
                    $val = strtolower((string)$data[$yn]);
                    if (in_array($val, ['1','true','yes','y'])) $data[$yn] = 'yes';
                    elseif (in_array($val, ['0','false','no','n'])) $data[$yn] = 'no';
                }
            }
            foreach (['applicant_agree_transfer','applicant_agree_success','applicant_agree_placement','applicant_agree_final'] as $b) {
                if (isset($data[$b])) {
                    $val = strtolower((string)$data[$b]);
                    $data[$b] = in_array($val, ['1','true','yes','y']) ? 1 : 0;
                }
            }

            try { $apps->insert($data); } catch (\Throwable $e) { /* ignore duplicates */ }
        }
    }

    private function readCsv(string $path): array
    {
        $rows = [];
        if (($h = fopen($path, 'r')) !== false) {
            while (($row = fgetcsv($h)) !== false) { $rows[] = $row; }
            fclose($h);
        }
        return $rows ? ['sheet1' => $rows] : [];
    }

    private function readExcel(string $path): array
    {
        $rowsBySheet = [];
        $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($path);
        foreach ($spreadsheet->getWorksheetIterator() as $ws) {
            $name = $ws->getTitle();
            $rows = [];
            foreach ($ws->toArray(null, true, true, true) as $r) {
                $rows[] = array_values($r);
            }
            $rowsBySheet[$name] = $rows;
        }
        return $rowsBySheet;
    }

    private function normalizeHeaders(array $headers): array
    {
        return array_map(fn($h) => $this->norm($h), $headers);
    }

    private function assocRow(array $normHeaders, array $row): array
    {
        $assoc = [];
        foreach ($normHeaders as $idx => $h) {
            $assoc[$h] = $row[$idx] ?? null;
        }
        return $assoc;
    }

    private function mapRow(array $rawNormAssoc, array $map): array
    {
        $out = [];
        foreach ($rawNormAssoc as $normKey => $val) {
            if (isset($map[$normKey])) {
                $out[$map[$normKey]] = $val;
            } elseif (isset($rawNormAssoc[$map[$normKey] ?? ''])) {
                $out[$map[$normKey]] = $rawNormAssoc[$map[$normKey]];
            }
        }
        return $out;
    }

    private function norm($h): string
    {
        $h = (string)$h;
        $h = strtolower(trim($h));
        $h = str_replace(['-', ' ', "\t", "\n", "\r", '__'], ['_', '', '', '', '', '_'], $h);
        return preg_replace('/[^a-z0-9_]/', '', $h);
    }

    private function isUsersHeaders(array $h): bool
    { return in_array('staffid', $h) || in_array('staff_id', $h) || in_array('email', $h); }
    private function isProfilesHeaders(array $h): bool
    { return in_array('currentpositiongrade', $h) || in_array('current_position_grade', $h); }
    private function isApplicationsHeaders(array $h): bool
    { return in_array('positionappliedfor', $h) || in_array('positionapplied', $h) || in_array('gred', $h); }
}
