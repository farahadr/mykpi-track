<?php

namespace App\Models; 

use CodeIgniter\Model;

class UserProfileModel extends Model
{
    protected $table            = 'user_profiles';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $protectFields    = true;

    protected $allowedFields    = [
        'user_id',
        'profile_image_path',
        'cv_filepath',
        'cv_filename',
        'ic_passport',
        'gender',
        'date_of_birth',
        'phone_mobile',
        'current_position_grade',
        'address_line1',
        'address_line2',
        'city',
        'postcode',
        'state',
        'country',
        'lecturer_field',
        'department',
        'years_of_service',
        'administrative_position',
        'year_of_admin_position',
        'cpd_value',
        'cpd_field',
    ];

    // Dates
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    
    /**
     * Helper function to get or create a profile for a user
     * This prevents errors if a user logs in but has no profile row
     */
    public function getProfile($userId)
    {
        $profile = $this->where('user_id', $userId)->first();

        if (!$profile) {
            // Profile doesn't exist, create a new one
            $this->save([
                'user_id' => $userId
            ]);
            // Re-fetch the newly created profile
            $profile = $this->where('user_id', $userId)->first();
        }

        return $profile;
    }
}