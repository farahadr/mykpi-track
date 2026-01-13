<?php

namespace App\Models;

use CodeIgniter\Model;

class ActivityLogModel extends Model
{
    protected $table = 'activity_logs';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $allowedFields = ['user_id', 'action', 'description', 'created_at'];
    protected $useTimestamps = false;

    /**
     * Log a user activity
     */
    public static function log($userId, $action, $description = '')
    {
        $model = new self();
        return $model->save([
            'user_id'     => $userId,
            'action'      => $action,
            'description' => $description,
        ]);
    }

    /**
     * Get recent activities for a user
     */
    public function getRecentActivities($userId, $limit = 5)
    {
        return $this->where('user_id', $userId)
                    ->orderBy('created_at', 'DESC')
                    ->limit($limit)
                    ->findAll();
    }
}
