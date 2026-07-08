<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use App\Models\OwnerModel;
use App\Models\MotorModel;
use App\Models\MotorImageModel;

class OwnerController extends Controller
{
    // 🏠 OWNER DASHBOARD
    public function dashboard()
    {
        $session = session();

        if ($session->get('user_type') !== 'owner') {
            return redirect()->to('/login')->with('error', 'Unauthorized access.');
        }

        return view('user/user-dashboard');
    }

    // ➕ ADD BUSINESS PAGE
    public function addBusiness()
    {
        $session = session();

        if ($session->get('user_type') !== 'owner') {
            return redirect()->to('/login')->with('error', 'Unauthorized access.');
        }

        return view('user/add-business');
    }

    // 📝 SAVE BUSINESS & MOTOR
    public function saveBusiness()
    {
        helper(['form', 'url']);
        $session = session();

        if ($session->get('user_type') !== 'owner') {
            return redirect()->to('/login')->with('error', 'Unauthorized access.');
        }

        $ownerID = $session->get('user_id');

        if (empty($ownerID)) {
            return redirect()->back()->with('error', 'Session expired or invalid owner ID.');
        }

        $ownerModel      = new OwnerModel();
        $motorModel      = new MotorModel();
        $motorImageModel = new MotorImageModel();

        // Update owner's business info
        $ownerModel->update($ownerID, [
            'business_name'    => $this->request->getPost('business_name'),
            'business_address' => $this->request->getPost('business_address'),
            'contact_number'   => $this->request->getPost('contact_number'),
        ]);

        // Generate new Motor ID
        $lastMotor = $motorModel->selectMax('motor_id')->first();
        if ($lastMotor && !empty($lastMotor['motor_id'])) {
            $lastNum = (int) substr($lastMotor['motor_id'], 4);
            $newMotorID = 'MRID' . str_pad($lastNum + 1, 4, '0', STR_PAD_LEFT);
        } else {
            $newMotorID = 'MRID0001';
        }

        // Insert new motor
        $motorData = [
            'motor_id'     => $newMotorID,
            'owner_id'     => $ownerID,
            'motor_type'   => $this->request->getPost('motor_type'),
            'price'        => $this->request->getPost('price'),
            'quantity'     => $this->request->getPost('quantity'),
            'availability' => 'Available',
            'date_created' => date('Y-m-d H:i:s')
        ];

        $motorModel->insert($motorData);

        // Upload motor images
        $images = $this->request->getFileMultiple('motor_image');
        if ($images) {
            foreach ($images as $img) {
                if ($img->isValid() && !$img->hasMoved()) {
                    $newName = $img->getRandomName();
                    $img->move(FCPATH . 'uploads/motors/', $newName);

                    // Generate unique Image ID
                    $lastImage = $motorImageModel->selectMax('image_id')->first();
                    if ($lastImage && !empty($lastImage['image_id'])) {
                        $lastNum = (int) substr($lastImage['image_id'], 5);
                        $newImageID = 'IMRID' . str_pad($lastNum + 1, 6, '0', STR_PAD_LEFT);
                    } else {
                        $newImageID = 'IMRID000001';
                    }

                    $motorImageModel->insert([
                        'image_id'      => $newImageID,
                        'motor_id'      => $newMotorID,
                        'image_path'    => 'uploads/motors/' . $newName,
                        'date_uploaded' => date('Y-m-d H:i:s')
                    ]);
                }
            }
        }

        return redirect()->to('owner/manage-business')->with('success', '✅ Business and motor added successfully!');
    }

    // 🏢 MANAGE BUSINESS PAGE
    public function manageBusiness()
    {
        $session = session();

        if ($session->get('user_type') !== 'owner') {
            return redirect()->to('/login')->with('error', 'Unauthorized access.');
        }

        $ownerID = $session->get('user_id');
        $ownerModel      = new OwnerModel();
        $motorModel      = new MotorModel();
        $motorImageModel = new MotorImageModel();

        $owner  = $ownerModel->find($ownerID);
        $motors = $motorModel->where('owner_id', $ownerID)->findAll();

        foreach ($motors as &$motor) {
            $motor['images'] = $motorImageModel->where('motor_id', $motor['motor_id'])->findAll();
        }

        return view('user/manage-business', [
            'owner'  => $owner,
            'motors' => $motors,
        ]);
    }

    // ➕ ADD MOTOR IMAGE
    public function addMotorImage($motorID)
    {
        helper(['form', 'url']);
        $session = session();

        if ($session->get('user_type') !== 'owner') {
            return redirect()->to('/login')->with('error', 'Unauthorized access.');
        }

        $motorImageModel = new MotorImageModel();
        $images = $this->request->getFileMultiple('motor_image');

        if ($images) {
            foreach ($images as $img) {
                if ($img->isValid() && !$img->hasMoved()) {
                    $newName = $img->getRandomName();
                    $img->move(FCPATH . 'uploads/motors/', $newName);

                    // Generate Image ID
                    $lastImage = $motorImageModel->selectMax('image_id')->first();
                    if ($lastImage && !empty($lastImage['image_id'])) {
                        $lastNum = (int) substr($lastImage['image_id'], 5);
                        $newImageID = 'IMRID' . str_pad($lastNum + 1, 6, '0', STR_PAD_LEFT);
                    } else {
                        $newImageID = 'IMRID000001';
                    }

                    $motorImageModel->insert([
                        'image_id'      => $newImageID,
                        'motor_id'      => $motorID,
                        'image_path'    => 'uploads/motors/' . $newName,
                        'date_uploaded' => date('Y-m-d H:i:s')
                    ]);
                }
            }
        }

        return redirect()->to('owner/manage-business')->with('success', '✅ Images added successfully!');
    }

    // ✏️ UPDATE MOTOR DETAILS
    public function updateMotor($motorID)
    {
        helper(['form', 'url']);
        $session = session();

        if ($session->get('user_type') !== 'owner') {
            return redirect()->to('/login')->with('error', 'Unauthorized access.');
        }

        $motorModel = new MotorModel();

        $data = [
            'motor_type'   => $this->request->getPost('motor_type'),
            'price'        => $this->request->getPost('price'),
            'quantity'     => $this->request->getPost('quantity'),
            'availability' => $this->request->getPost('availability'),
        ];

        $motorModel->update($motorID, $data);

        return redirect()->to('owner/manage-business')->with('success', '✅ Motor details updated successfully!');
    }

    // ❌ DELETE MOTOR
    public function deleteMotor($motorID)
    {
        $motorModel = new MotorModel();
        $motorModel->delete($motorID);

        return redirect()->to('owner/manage-business')->with('success', '🗑️ Motor deleted successfully!');
    }

    // 📋 MANAGE RENTALS PAGE
    public function manageRentals()
    {
        $session = session();

        // Only allow logged-in owners
        if ($session->get('user_type') !== 'owner') {
            return redirect()->to('/login')->with('error', 'Unauthorized access.');
        }

        // Load the rental model
        $rentalModel = new \App\Models\RentalModel();

        // Get current owner ID
        $ownerID = $session->get('user_id');

        // Fetch rentals that belong to the owner's motors, including tourist info
        $rentals = $rentalModel
            ->select('rental.rental_id, rental.motor_id, rental.tourist_id, 
                      rental.rental_date, rental.return_date, rental.rental_days, 
                      rental.quantity, rental.total_amount, rental.rental_status, 
                      rental.date_created,
                      motor.motor_type, motor.price, 
                      tourist.full_name, tourist.email, tourist.contact_number, 
                      tourist.place_stayed, tourist.pickup_location, tourist.username')
            ->join('motor', 'motor.motor_id = rental.motor_id', 'left')
            ->join('tourist', 'tourist.tourist_id = rental.tourist_id', 'left')
            ->where('motor.owner_id', $ownerID)
            ->orderBy('rental.date_created', 'DESC')
            ->findAll();

        // Debug: Log the fetched rentals
        log_message('debug', 'Total rentals fetched for owner ' . $ownerID . ': ' . count($rentals));
        
        foreach ($rentals as $rental) {
            log_message('debug', 'Rental ID: ' . $rental['rental_id'] . ' - Status: ' . $rental['rental_status']);
        }

        // Pass data to the view
        return view('user/manage-rental', ['rentals' => $rentals]);
    }

    // 🔄 UPDATE RENTAL STATUS
    public function updateStatus($rental_id)
    {
        $session = session();

        if ($session->get('user_type') !== 'owner') {
            return redirect()->to('/login')->with('error', 'Unauthorized access.');
        }

        $rentalModel = new \App\Models\RentalModel();
        $status = $this->request->getPost('rental_status');

        // Validate status
        if (!$status || !in_array($status, ['Pending', 'Ongoing', 'Accepted', 'Completed', 'Returned', 'Cancelled'])) {
            return redirect()->to('/owner/manage-rentals')->with('error', 'Invalid status selected.');
        }

        // Get the current rental to verify ownership
        $rental = $rentalModel
            ->select('rental.*, motor.owner_id')
            ->join('motor', 'motor.motor_id = rental.motor_id', 'left')
            ->where('rental.rental_id', $rental_id)
            ->first();

        if (!$rental) {
            return redirect()->to('/owner/manage-rentals')->with('error', 'Rental not found.');
        }

        // Verify ownership
        if ($rental['owner_id'] != $session->get('user_id')) {
            return redirect()->to('/owner/manage-rentals')->with('error', 'Unauthorized access to this rental.');
        }

        // Check if status can be updated (not already completed/returned/cancelled)
        if (in_array($rental['rental_status'], ['Completed', 'Returned', 'Cancelled'])) {
            return redirect()->to('/owner/manage-rentals')->with('error', 'Cannot update a finalized rental status.');
        }

        // Update the status
        $updateResult = $rentalModel->update($rental_id, ['rental_status' => $status]);

        // Debug log
        log_message('debug', 'Update Status - Rental ID: ' . $rental_id . ' | Old Status: ' . $rental['rental_status'] . ' | New Status: ' . $status . ' | Result: ' . ($updateResult ? 'Success' : 'Failed'));

        if ($updateResult) {
            return redirect()->to('/owner/manage-rentals')->with('success', '✅ Rental status updated to ' . $status . ' successfully!');
        } else {
            return redirect()->to('/owner/manage-rentals')->with('error', 'Failed to update rental status.');
        }
    }
}