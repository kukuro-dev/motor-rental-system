<?php

namespace App\Controllers;

use App\Models\MotorModel;
use CodeIgniter\Controller;
use Config\Database;

class Rentals extends Controller
{
    public function rentMotor()
    {
        $db = Database::connect();

        // Load models
        $motorModel = new MotorModel();

        // Fetch all motors
        $motors = $motorModel->findAll();

        $motorData = [];

        foreach ($motors as $motor) {
            // ✅ Get motor images (assuming stored in `motor_images` table)
            $images = $db->table('motor_images')
                ->where('motor_id', $motor->motor_id)
                ->get()
                ->getResult();

            // ✅ Get owner details (assuming stored in `motor_owner` table)
            $owner = $db->table('motor_owner')
                ->where('owner_id', $motor->owner_id)
                ->get()
                ->getRow();

            $motorData[] = [
                'motor' => $motor,
                'owner' => $owner,
                'images' => $images
            ];
        }

        $data['motorData'] = $motorData;

        return view('tourist/rent-motor', $data);
    }
}
