<?php

namespace App\Models;
use CodeIgniter\Model;

class RentalModel extends Model
{
    protected $table = 'rental';
    protected $primaryKey = 'rental_id';
    protected $allowedFields = [
        'rental_id',
        'tourist_id',
        'motor_id',
        'rental_date',
        'return_date',
        'rental_days',
        'quantity',
        'rental_status',
        'total_amount',
        'date_created'
    ];
}
