<?php

namespace App\Models;

use CodeIgniter\Model;

class MotorModel extends Model
{
    protected $table      = 'motor';
    protected $primaryKey = 'motor_id';

    // ✅ Updated allowed fields — removed plate_number, added price & quantity
    protected $allowedFields = [
        'motor_id',
        'owner_id',
        'motor_type',
        'price',
        'quantity',
        'availability',
        'date_created'
    ];

    protected $useTimestamps = false;
}
