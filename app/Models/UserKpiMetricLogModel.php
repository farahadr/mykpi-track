<?php

namespace App\Models;

use CodeIgniter\Model;

class UserKpiMetricLogModel extends Model
{
    protected $table = 'user_kpi_metric_logs';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $protectFields = true;

    protected $allowedFields = [
        'user_id',
        'metric_key',
        'metric_value',
        'note',
    ];

    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
}
