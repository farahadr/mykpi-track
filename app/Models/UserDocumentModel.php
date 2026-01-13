<?php

namespace App\Models;

use CodeIgniter\Model;

class UserDocumentModel extends Model
{
    protected $table            = 'user_documents';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $protectFields    = true;
    
    protected $allowedFields    = [
        'user_id',
        'document_type',
        'filepath',
        'link',
        'filename',
        'is_active',
        'dean_status',
        'dean_remark',
        'dean_decision_date',
    ];

    // Dates
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    /**
     * Gets the active/accepted document for a user (only one per type)
     * Falls back to most recent if no is_active flag is set
     */
    public function getDocument($userId, $docType)
    {
        $doc = $this->where('user_id', $userId)
                    ->where('document_type', $docType)
                    ->where('is_active', 1)
                    ->first();
        
        // Fallback: if no active document, return the most recent one
        if (!$doc) {
            $doc = $this->where('user_id', $userId)
                        ->where('document_type', $docType)
                        ->orderBy('updated_at', 'DESC')
                        ->first();
        }
        
        return $doc;
    }
}