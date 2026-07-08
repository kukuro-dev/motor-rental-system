<?php

namespace App\Models;

use CodeIgniter\Model;

class BusinessModel extends Model
{
    protected $table = 'businesses';
    protected $primaryKey = 'id';
    protected $allowedFields = ['owner_id', 'business_name', 'location', 'contact_number', 'description'];
}
