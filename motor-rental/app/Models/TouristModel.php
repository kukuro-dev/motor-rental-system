<?php

namespace App\Models;

use CodeIgniter\Model;

class TouristModel extends Model
{
    protected $table = 'tourist';
    protected $primaryKey = 'tourist_id';
    protected $allowedFields = [
        'full_name', 'email', 'contact_number', 'place_stayed',
        'pickup_location', 'username', 'password', 'date_created'
    ];
}
