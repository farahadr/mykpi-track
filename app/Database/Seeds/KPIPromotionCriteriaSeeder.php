<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class KPIPromotionCriteriaSeeder extends Seeder
{
    public function run()
    {
        $this->db->table('kpi_promotion_criteria')->truncate();

        $rows = $this->criteriaRows();
        if (empty($rows)) {
            echo "No criteria rows to insert.\n";
            return;
        }

        $this->db->table('kpi_promotion_criteria')->insertBatch($rows);
        echo "✓ KPI Promotion Criteria import complete. Total records: " . count($rows) . "\n";
    }

    private function baseRow(string $target, string $track, string $trackName, string $discipline): array
    {
        // Trek 1-3 require administrative position (SYARAT ASAS)
        // Trek 4 (Kepimpinan) has special requirements - set to Yes for Trek 4
        $adminRequired = in_array($track, ['Trek 1', 'Trek 2', 'Trek 3', 'Trek 4']) ? 'Yes' : 'No';
        
        return [
            'promotion_target' => $target,
            'track' => $track,
            'track_name' => $trackName,
            'discipline' => $discipline,
            'min_field_relevance' => 0.6,
            'cpd_completed' => 'Yes',
            'years_in_grade' => 5,
            'admin_role_required' => $adminRequired,
            'special_criteria' => '',
        ];
    }

    private function criteriaRows(): array
    {
        $rows = [];

        // DS54
        $rows[] = array_merge($this->baseRow('DS54', 'Trek 1', 'Umum', 'S&T'), [
            'min_grants' => 3, 'grant_types' => '2L+1D/L', 'min_grant_value' => 150000,
            'min_scopus_pubs' => 13, 'min_corresponding_author' => 6, 'min_q1_q4' => 4,
            'min_citations' => 75, 'min_h_index' => 4,
            'min_consultations' => 3, 'consultation_value' => 13000,
            'supervision_points' => 15, 'min_phd_graduated' => 1,
            'teaching_load' => '18-24',
        ]);
        $rows[] = array_merge($this->baseRow('DS54', 'Trek 1', 'Umum', 'SS'), [
            'min_grants' => 3, 'grant_types' => '2L+1D/L', 'min_grant_value' => 75000,
            'min_scopus_pubs' => 13, 'min_corresponding_author' => 6, 'min_q1_q4' => 2,
            'min_citations' => 40, 'min_h_index' => 3,
            'min_consultations' => 3, 'consultation_value' => 13000,
            'supervision_points' => 15, 'min_phd_graduated' => 1,
            'teaching_load' => '18-24',
        ]);

        $rows[] = array_merge($this->baseRow('DS54', 'Trek 2', 'Pengajaran', 'S&T'), [
            'min_grants' => 2, 'grant_types' => '1L+1D/L + T&L grant', 'min_grant_value' => 75000,
            'min_scopus_pubs' => 10, 'min_corresponding_author' => 5, 'min_q1_q4' => 2,
            'min_citations' => 40, 'min_h_index' => 3,
            'min_consultations' => 3, 'consultation_value' => 13000,
            'supervision_points' => 20, 'min_phd_graduated' => 1,
            'teaching_load' => '24-30',
        ]);
        $rows[] = array_merge($this->baseRow('DS54', 'Trek 2', 'Pengajaran', 'SS'), [
            'min_grants' => 2, 'grant_types' => '1L+1D/L + T&L grant', 'min_grant_value' => 50000,
            'min_scopus_pubs' => 10, 'min_corresponding_author' => 5, 'min_q1_q4' => 0,
            'min_citations' => 20, 'min_h_index' => 2,
            'min_consultations' => 3, 'consultation_value' => 13000,
            'supervision_points' => 20, 'min_phd_graduated' => 1,
            'teaching_load' => '24-30',
        ]);

        $rows[] = array_merge($this->baseRow('DS54', 'Trek 3', 'Penyelidikan', 'S&T'), [
            'min_grants' => 3, 'grant_types' => '2L+1D/L', 'min_grant_value' => 175000,
            'min_scopus_pubs' => 15, 'min_corresponding_author' => 7, 'min_q1_q4' => 5,
            'min_citations' => 150, 'min_h_index' => 6,
            'min_consultations' => 3, 'consultation_value' => 13000,
            'supervision_points' => 15, 'min_phd_graduated' => 1,
            'teaching_load' => '12-15',
        ]);
        $rows[] = array_merge($this->baseRow('DS54', 'Trek 3', 'Penyelidikan', 'SS'), [
            'min_grants' => 3, 'grant_types' => '2L+1D/L', 'min_grant_value' => 100000,
            'min_scopus_pubs' => 12, 'min_corresponding_author' => 5, 'min_q1_q4' => 1,
            'min_citations' => 100, 'min_h_index' => 4,
            'min_consultations' => 3, 'consultation_value' => 13000,
            'supervision_points' => 15, 'min_phd_graduated' => 1,
            'teaching_load' => '12-15',
        ]);

        $rows[] = array_merge($this->baseRow('DS54', 'Trek 4', 'Kepimpinan', 'S&T'), [
            'min_grants' => 2, 'grant_types' => '1L+1D/L', 'min_grant_value' => 75000,
            'min_scopus_pubs' => 8, 'min_corresponding_author' => 4, 'min_q1_q4' => 1,
            'min_citations' => 40, 'min_h_index' => 4,
            'min_consultations' => 3, 'consultation_value' => 0,
            'supervision_points' => 15, 'min_phd_graduated' => 1,
            'teaching_load' => '6',
            'special_criteria' => 'SYARAT KHUSUS (Trek 4): Demonstrasi peningkatan prestasi dan pencapaian KPI dalam kepimpinan organisasi. Pilih 5 terbaik dari: (1) Infra/prasarana/dasar baharu, (2) Penjanaan grant (RM2M), (3) Scopus articles berkualiti, (4) Sitasi nisbah akademik, (5) International research networking, (6) SETARA rating, (7) MyRA rating, (8) Faculty research papers, (9) Program/semester baru.',
        ]);
        $rows[] = array_merge($this->baseRow('DS54', 'Trek 4', 'Kepimpinan', 'SS'), [
            'min_grants' => 2, 'grant_types' => '1L+1D/L', 'min_grant_value' => 50000,
            'min_scopus_pubs' => 8, 'min_corresponding_author' => 4, 'min_q1_q4' => 1,
            'min_citations' => 25, 'min_h_index' => 2,
            'min_consultations' => 3, 'consultation_value' => 0,
            'supervision_points' => 15, 'min_phd_graduated' => 1,
            'teaching_load' => '6',
            'special_criteria' => 'SYARAT KHUSUS (Trek 4): Demonstrasi peningkatan prestasi dan pencapaian KPI dalam kepimpinan organisasi. Pilih 5 terbaik dari: (1) Infra/prasarana/dasar baharu, (2) Penjanaan grant (RM2M), (3) Scopus articles berkualiti, (4) Sitasi nisbah akademik, (5) International research networking, (6) SETARA rating, (7) MyRA rating, (8) Faculty research papers, (9) Program/semester baru.',
        ]);

        // VK7
        $rows[] = array_merge($this->baseRow('VK7', 'Trek 1', 'Umum', 'S&T'), [
            'min_grants' => 5, 'grant_types' => '3L+2D/L', 'min_grant_value' => 300000,
            'min_scopus_pubs' => 25, 'min_corresponding_author' => 12, 'min_q1_q4' => 8,
            'min_citations' => 150, 'min_h_index' => 8,
            'min_consultations' => 5, 'consultation_value' => 25000,
            'supervision_points' => 30, 'min_phd_graduated' => 2,
            'teaching_load' => '18-24',
            'special_criteria' => 'SYARAT KHUSUS (Trek 1): Minimum 2 items dari: (1) Pengiktirafan/award OR (2) Lead new program dengan academic quality improvement.',
        ]);
        $rows[] = array_merge($this->baseRow('VK7', 'Trek 1', 'Umum', 'SS'), [
            'min_grants' => 5, 'grant_types' => '3L+2D/L', 'min_grant_value' => 150000,
            'min_scopus_pubs' => 25, 'min_corresponding_author' => 12, 'min_q1_q4' => 4,
            'min_citations' => 80, 'min_h_index' => 6,
            'min_consultations' => 5, 'consultation_value' => 25000,
            'supervision_points' => 30, 'min_phd_graduated' => 2,
            'teaching_load' => '18-24',
            'special_criteria' => 'SYARAT KHUSUS (Trek 1): Minimum 2 items dari: (1) Pengiktirafan/award OR (2) Lead new program dengan academic quality improvement.',
        ]);

        $rows[] = array_merge($this->baseRow('VK7', 'Trek 2', 'Pengajaran', 'S&T'), [
            'min_grants' => 4, 'grant_types' => '2L+2D/L + 2 T&L', 'min_grant_value' => 150000,
            'min_scopus_pubs' => 20, 'min_corresponding_author' => 10, 'min_q1_q4' => 3,
            'min_citations' => 80, 'min_h_index' => 6,
            'min_consultations' => 5, 'consultation_value' => 25000,
            'supervision_points' => 40, 'min_phd_graduated' => 2,
            'teaching_load' => '24-30',
            'special_criteria' => 'SYARAT KHUSUS (Trek 2): Minimum 3 WAJIB + 2 PILIHAN = 5 total. WAJIB: (1) T&L expert (CPMG), (2) PdP recognition min 2, (3) 4 innovations applied. PILIHAN: Lead program, National/international committee, Media visibility, External collaborations, MOOC offerings.',
        ]);
        $rows[] = array_merge($this->baseRow('VK7', 'Trek 2', 'Pengajaran', 'SS'), [
            'min_grants' => 4, 'grant_types' => '2L+2D/L + 2 T&L', 'min_grant_value' => 100000,
            'min_scopus_pubs' => 20, 'min_corresponding_author' => 10, 'min_q1_q4' => 2,
            'min_citations' => 50, 'min_h_index' => 4,
            'min_consultations' => 5, 'consultation_value' => 25000,
            'supervision_points' => 40, 'min_phd_graduated' => 2,
            'teaching_load' => '24-30',
            'special_criteria' => 'SYARAT KHUSUS (Trek 2): Minimum 3 WAJIB + 2 PILIHAN = 5 total. WAJIB: (1) T&L expert (CPMG), (2) PdP recognition min 2, (3) 4 innovations applied. PILIHAN: Lead program, National/international committee, Media visibility, External collaborations, MOOC offerings.',
        ]);

        $rows[] = array_merge($this->baseRow('VK7', 'Trek 3', 'Penyelidikan', 'S&T'), [
            'min_grants' => 6, 'grant_types' => '3L+3D/L', 'min_grant_value' => 350000,
            'min_scopus_pubs' => 30, 'min_corresponding_author' => 15, 'min_q1_q4' => 10,
            'min_citations' => 300, 'min_h_index' => 10,
            'min_consultations' => 5, 'consultation_value' => 25000,
            'supervision_points' => 30, 'min_phd_graduated' => 2,
            'teaching_load' => '12-15',
            'special_criteria' => 'SYARAT KHUSUS (Trek 3): Pilih 1 dari: (1) Pengiktirafan/award minimum 2 OR (2) IP granted minimum 2 OR (3) Media visibility dari 5 media cetak & elektronik.',
        ]);
        $rows[] = array_merge($this->baseRow('VK7', 'Trek 3', 'Penyelidikan', 'SS'), [
            'min_grants' => 6, 'grant_types' => '3L+3D/L', 'min_grant_value' => 200000,
            'min_scopus_pubs' => 30, 'min_corresponding_author' => 15, 'min_q1_q4' => 5,
            'min_citations' => 200, 'min_h_index' => 8,
            'min_consultations' => 5, 'consultation_value' => 25000,
            'supervision_points' => 30, 'min_phd_graduated' => 2,
            'teaching_load' => '12-15',
            'special_criteria' => 'SYARAT KHUSUS (Trek 3): Pilih 1 dari: (1) Pengiktirafan/award minimum 2 OR (2) IP granted minimum 2 OR (3) Media visibility dari 5 media cetak & elektronik.',
        ]);

        $rows[] = array_merge($this->baseRow('VK7', 'Trek 4', 'Kepimpinan', 'S&T'), [
            'min_grants' => 3, 'grant_types' => '1L+2D/L', 'min_grant_value' => 150000,
            'min_scopus_pubs' => 15, 'min_corresponding_author' => 7, 'min_q1_q4' => 1,
            'min_citations' => 40, 'min_h_index' => 4,
            'min_consultations' => 5, 'consultation_value' => 0,
            'supervision_points' => 30, 'min_phd_graduated' => 2,
            'teaching_load' => '6',
            'special_criteria' => 'SYARAT KHUSUS (Trek 4): Pilih 5 terbaik dari 19 items: Infrastructure, RM2M grants, Scopus articles, Research networking, SETARA, MyRA, Faculty papers, International accreditation, Audit results (80%+ or 55% GOT or 90% GE), Student projects (RM100K+), Faculty CPD, National committees, Consultant services (RM100K+), MoU with Top 1000 universities, Student development (scholarships), Cabinet involvement, Accreditation audit participation, Media visibility.',
        ]);
        $rows[] = array_merge($this->baseRow('VK7', 'Trek 4', 'Kepimpinan', 'SS'), [
            'min_grants' => 3, 'grant_types' => '1L+2D/L', 'min_grant_value' => 100000,
            'min_scopus_pubs' => 15, 'min_corresponding_author' => 7, 'min_q1_q4' => 1,
            'min_citations' => 25, 'min_h_index' => 2,
            'min_consultations' => 5, 'consultation_value' => 0,
            'supervision_points' => 30, 'min_phd_graduated' => 2,
            'teaching_load' => '6',
            'special_criteria' => 'SYARAT KHUSUS (Trek 4): Pilih 5 terbaik dari 19 items: Infrastructure, RM2M grants, Scopus articles, Research networking, SETARA, MyRA, Faculty papers, International accreditation, Audit results (80%+ or 55% GOT or 90% GE), Student projects (RM100K+), Faculty CPD, National committees, Consultant services (RM100K+), MoU with Top 1000 universities, Student development (scholarships), Cabinet involvement, Accreditation audit participation, Media visibility.',
        ]);

        return $rows;
    }
}
