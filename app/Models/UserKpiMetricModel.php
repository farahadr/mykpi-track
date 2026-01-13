<?php

namespace App\Models;

use CodeIgniter\Model;

class UserKpiMetricModel extends Model
{
    protected $table = 'user_kpi_metrics';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $protectFields = true;

    protected $allowedFields = [
        'user_id',
        'num_external_grants',
        'num_internal_grants',
        'total_grant_value',
        'num_scopus',
        'num_mycite',
        'num_corresponding',
        'num_q1_q4',
        'field_relevance_ratio',
        'scopus_citations',
        'scopus_h_index',
        'num_consultation',
        'consultation_value',
        'supervision_points',
        'mod_type',
        'mod_points',
        'num_phd_graduated',
        'teaching_credits',
        'years_in_grade',
    ];

    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
}
