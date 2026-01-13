<?php

namespace App\Models;

use CodeIgniter\Model;

class RecordValidationApplicationModel extends Model
{
    protected $table            = 'record_validation_applications';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $protectFields    = true;

    protected $allowedFields    = [
        'user_id',
        'status',
        'remarks',
        'applied_at',
        'endorsed_at',
        'rejected_at',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
}
