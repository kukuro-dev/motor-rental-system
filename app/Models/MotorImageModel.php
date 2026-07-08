<?php

namespace App\Models;

use CodeIgniter\Model;

class MotorImageModel extends Model
{
    protected $table      = 'motor_image';
    protected $primaryKey = 'image_id';

    protected $allowedFields = [
        'image_id',      // ✅ Add this
        'motor_id',
        'image_path',
        'date_uploaded'
    ];

    protected $useTimestamps = false;
}
