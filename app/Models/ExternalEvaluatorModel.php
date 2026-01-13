<?php

namespace App\Models;

use CodeIgniter\Model;

class ExternalEvaluatorModel extends Model
{
    protected $table            = 'external_evaluators';
    protected $primaryKey       = 'id';
    protected $allowedFields    = [
        'user_id',
        'evaluator_name',
        'cv_filename',
        'cv_filepath',
        'hr_selected',
        'hr_selected_order',
    ];
    protected $useTimestamps    = true;

    /**
     * Get all evaluators for a specific user
     */
    public function getEvaluators($userId)
    {
        return $this->where('user_id', $userId)->findAll();
    }
    
}