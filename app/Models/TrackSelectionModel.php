<?php

namespace App\Models;

use CodeIgniter\Model;

class TrackSelectionModel extends Model
{
    protected $table            = 'track_selections';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $protectFields    = true;
    
    protected $allowedFields    = [
        'user_id',
        'selection_type',
        'justification',
        'selected_track',
        'applicant_agree',
        'applicant_date',
        'acknowledge_agree', 
        'acknowledge_date',
        'jkkpu_meeting_no',
        'jkkpu_date',
        'jkkpu_year',
        'hr_verify_remarks',
        'dean_verify_remarks'
    ];

    // Dates
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // Intercept updates to log what's being changed
    public function update($id = null, $data = null): bool
    {
        // Log the update for debugging
        $before = $this->find($id);
        log_message('info', '===== TrackSelectionModel UPDATE =====');
        log_message('info', 'ID: ' . $id);
        log_message('info', 'Data being saved: ' . json_encode($data));
        log_message('info', 'Before: selected_track = ' . ($before['selected_track'] ?? 'NULL'));
        
        $result = parent::update($id, $data);
        
        $after = $this->find($id);
        log_message('info', 'After: selected_track = ' . ($after['selected_track'] ?? 'NULL'));
        log_message('info', '======================================');
        
        return $result;
    }

    /**
     * Gets or creates a track selection record for a user
     */
    public function getSelection($userId)
    {
        $selection = $this->where('user_id', $userId)->first();

        if (!$selection) {
            // Record doesn't exist, create a new one
            $this->save([
                'user_id' => $userId
            ]);
            // Re-fetch the newly created record
            $selection = $this->where('user_id', $userId)->first();
        }

        return $selection;
    }
}