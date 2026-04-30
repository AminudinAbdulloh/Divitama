<?php

namespace App\Models;

use CodeIgniter\Model;

class ContactRequestModel extends Model
{
    protected $table = 'contact_requests';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'client_id',
        'pesan',
        'status',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $returnType = 'array';
}

