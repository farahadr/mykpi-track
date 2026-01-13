<?php

namespace App\Models;

use CodeIgniter\Model;

class KpiPromotionCriteriaModel extends Model
{
    protected $table            = 'kpi_promotion_criteria';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;

    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;

    protected $allowedFields    = [
        'promotion_target',
        'track',
        'discipline',
        'track_name',
        'min_grants',
        'grant_types',
        'min_grant_value',
        'min_scopus_pubs',
        'min_corresponding_author',
        'min_q1_q4',
        'min_field_relevance',
        'min_citations',
        'min_h_index',
        'min_consultations',
        'consultation_value',
        'supervision_points',
        'min_phd_graduated',
        'teaching_load',
        'admin_role_required',
        'cpd_completed',
        'years_in_grade',
        'special_criteria',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
}
