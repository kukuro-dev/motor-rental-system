<?php

namespace App\Models;

use CodeIgniter\Model;

class OwnerModel extends Model
{
    protected $table = 'owner';
    protected $primaryKey = 'owner_id';
    protected $allowedFields = [
        'full_name', 'email', 'contact_number', 'username', 'password', 'date_created'
    ];
}
