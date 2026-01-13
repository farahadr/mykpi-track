<?php

namespace App\Models;

use CodeIgniter\Model;

class HREvaluatorSelectionModel extends Model
{
    protected $table = 'hr_evaluator_selections';
    protected $primaryKey = 'id';
    protected $allowedFields = ['user_id', 'slot_index', 'evaluator_name', 'evaluator_cv_filename', 'selected_by'];
    protected $useTimestamps = true;

    public function getSelectionsForUser($userId)
    {
        return $this->where('user_id', $userId)->findAll();
    }
}
