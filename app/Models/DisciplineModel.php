<?php

namespace App\Models;

use CodeIgniter\Model;

class DisciplineModel extends Model
{
    protected $table = 'disciplines';
    protected $primaryKey = 'id';
    protected $allowedFields = ['name','code','created_at','updated_at'];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
}
