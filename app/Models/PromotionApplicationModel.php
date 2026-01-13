<?php

namespace App\Models;

use CodeIgniter\Model;

class PromotionApplicationModel extends Model
{
    protected $table            = 'promotion_applications';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $protectFields    = true;
    
    protected $allowedFields    = [
        'user_id',
        'status',
        'dean_remarks',           
        'dean_decision_date',
        'hr_macc_check',
        'hr_loan_check',
        'hr_remarks',
        'hr_decision_date',
        'position_applied_for', 'gred',
        'discipline',
        'nation_card_no', 'mobile_phone_no', 'office_phone_no',
        'responsibility_centre',
        'date_appointment_current', 'date_appointment_service', 'date_confirmation',
        'lnpt_scores', 'cpd_value', 'cpd_field', 'free_from_disciplinary',
        'disciplinary_type',
        'disciplinary_date',
        'passed_property_declaration', 'property_value','property_year','property_notes',
        'passed_macc', 'free_from_education_loan',
        'applicant_agree_transfer', 'applicant_agree_success', 
        'applicant_agree_placement', 'applicant_agree_final', 'applicant_date',
        // Special criteria (Syarat Khusus) selections for "Others" step
        'special_criteria_codes', 'special_criteria_profile'
    ];

    // Dates
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    /**
     * Gets or creates a promotion application record for a user
     */
    public function getApplication($userId)
    {
        $application = $this->where('user_id', $userId)->first();

        if (!$application) {
            // Record doesn't exist, create a new one
            $this->save([ 'user_id' => $userId ]);
            // Re-fetch the newly created record
            $application = $this->where('user_id', $userId)->first();
        }

        return $application;
    }
}