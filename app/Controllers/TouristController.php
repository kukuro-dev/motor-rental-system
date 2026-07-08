<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use Config\Database;

class TouristController extends Controller
{
    public function dashboard()
    {
        $session = session();

        if ($session->get('user_type') !== 'tourist') {
            return redirect()->to('/login')->with('error', 'Unauthorized access.');
        }

        return view('tourist/tourist-dashboard');
    }

    /**
     * List available motors (used by rent.php)
     */
    public function rent()
    {
        $db = Database::connect();

        // Get all available motors
        $motors = $db->query("SELECT * FROM motor WHERE availability = 'Available'")->getResult();

        $motorData = [];

        foreach ($motors as $motor) {
            // Get owner details
            $owner = $db->query("SELECT * FROM owner WHERE owner_id = ?", [$motor->owner_id])->getRow();

            // Get images for this motor
            $images = $db->query("SELECT * FROM motor_image WHERE motor_id = ?", [$motor->motor_id])->getResult();

            $motorData[] = [
                'motor'  => $motor,
                'owner'  => $owner,
                'images' => $images
            ];
        }

        return view('tourist/rent', ['motorData' => $motorData]);
    }

    /**
     * Show single motor details + rental form.
     */
    public function rentMotor($motor_id = null)
    {
        if (!$motor_id) {
            return redirect()->to('/tourist/rent')->with('error', 'Motor not found.');
        }

        $db = Database::connect();

        $motor = $db->query("SELECT * FROM motor WHERE motor_id = ?", [$motor_id])->getRow();
        if (!$motor) {
            return redirect()->to('/tourist/rent')->with('error', 'Motor not found.');
        }

        $owner = $db->query("SELECT * FROM owner WHERE owner_id = ?", [$motor->owner_id])->getRow();
        $images = $db->query("SELECT * FROM motor_image WHERE motor_id = ?", [$motor_id])->getResult();

        return view('tourist/rent-motor', [
            'motor'  => $motor,
            'owner'  => $owner,
            'images' => $images
        ]);
    }

    /**
     * Handle rental submission (insert into `rental`)
     */
    public function submitRental()
    {
        $db = Database::connect();
        $session = session();

        $tourist_id = $session->get('user_id');
        if (!$tourist_id) {
            return redirect()->to('/login')->with('error', 'Please login to continue.');
        }

        $motor_id     = $this->request->getPost('motor_id');
        $rental_date  = $this->request->getPost('rental_date');
        $return_date  = $this->request->getPost('return_date');
        $rental_days  = $this->request->getPost('rental_days');
        $quantity     = $this->request->getPost('quantity');
        $total_amount = $this->request->getPost('total_amount');

        if (!$motor_id || !$rental_date || !$rental_days || !$quantity || !$total_amount) {
            return redirect()->back()->with('error', 'Please complete the form.');
        }

        // Insert rental record
        $builder = $db->table('rental');
        $data = [
            'tourist_id'    => $tourist_id,
            'motor_id'      => $motor_id,
            'rental_date'   => date('Y-m-d H:i:s', strtotime($rental_date)),
            'return_date'   => $return_date ? date('Y-m-d H:i:s', strtotime($return_date)) : null,
            'rental_days'   => (int)$rental_days,
            'quantity'      => (int)$quantity,
            'rental_status' => 'Pending', // Changed from 'Ongoing' to 'Pending'
            'total_amount'  => number_format((float)$total_amount, 2, '.', ''),
            'date_created'  => date('Y-m-d H:i:s')
        ];

        $builder->insert($data);

        // Reduce motor stock
        $motor = $db->table('motor')->getWhere(['motor_id' => $motor_id])->getRow();
        if ($motor) {
            $newQuantity = max(0, $motor->quantity - $quantity);
            $db->table('motor')->where('motor_id', $motor_id)->update(['quantity' => $newQuantity]);
        }

        return redirect()->to('/tourist/my-rentals')->with('success', 'Rental request submitted successfully.');
    }

    // 🧩 EDIT PROFILE PAGE
    public function editProfile()
    {
        $session = session();
        $db = Database::connect();

        $tourist_id = $session->get('user_id');

        if (!$tourist_id) {
            return redirect()->to('/login')->with('error', 'Please log in to edit your profile.');
        }

        $query = $db->query("SELECT * FROM tourist WHERE tourist_id = ?", [$tourist_id]);
        $data['tourist'] = $query->getRow();

        return view('tourist/edit-profile', $data);
    }

    // 💾 UPDATE PROFILE
    public function updateProfile()
    {
        $session = session();
        $db = Database::connect();

        $tourist_id = $session->get('user_id');

        if (!$tourist_id) {
            return redirect()->to('/login')->with('error', 'Please log in first.');
        }

        $data = [
            'full_name'       => $this->request->getPost('full_name'),
            'email'           => $this->request->getPost('email'),
            'contact_number'  => $this->request->getPost('contact_number'),
            'place_stayed'    => $this->request->getPost('place_stayed'),
            'pickup_location' => $this->request->getPost('pickup_location'),
            'username'        => $this->request->getPost('username'),
            'password'        => $this->request->getPost('password'),
        ];

        $builder = $db->table('tourist');
        $builder->where('tourist_id', $tourist_id);
        $builder->update($data);

        return redirect()->to('/tourist/dashboard')->with('success', 'Profile updated successfully!');
    }

    /**
     * View all rentals for logged-in tourist (My Rentals)
     */
    public function viewRentals()
    {
        $db = Database::connect();
        $session = session();

        $tourist_id = $session->get('user_id');
        if (!$tourist_id) {
            return redirect()->to('/login')->with('error', 'Please login to continue.');
        }

        // Fetch all rentals for this tourist, ordered by most recent
        $query = $db->query("SELECT * FROM rental WHERE tourist_id = ? ORDER BY date_created DESC", [$tourist_id]);
        $rentals = $query->getResult();

        return view('tourist/my-rentals', ['rentals' => $rentals]);
    }

    /**
     * 📋 View detailed information about a specific rental
     */
    public function rentalDetails($rental_id = null)
    {
        $db = Database::connect();
        $session = session();

        $tourist_id = $session->get('user_id');
        if (!$tourist_id) {
            return redirect()->to('/login')->with('error', 'Please login to continue.');
        }

        if (!$rental_id) {
            return redirect()->to('/tourist/my-rentals')->with('error', 'Rental not found.');
        }

        // Get rental details - verify it belongs to the logged-in tourist
        $rental = $db->query("SELECT * FROM rental WHERE rental_id = ? AND tourist_id = ?", 
            [$rental_id, $tourist_id])->getRow();

        if (!$rental) {
            return redirect()->to('/tourist/my-rentals')->with('error', 'Rental not found or access denied.');
        }

        // Get motor details
        $motor = $db->query("SELECT * FROM motor WHERE motor_id = ?", [$rental->motor_id])->getRow();

        // Get owner details
        $owner = null;
        if ($motor) {
            $owner = $db->query("SELECT * FROM owner WHERE owner_id = ?", [$motor->owner_id])->getRow();
        }

        return view('tourist/rental-details', [
            'rental' => $rental,
            'motor'  => $motor,
            'owner'  => $owner
        ]);
    }

    /**
     * ❌ Cancel a rental
     */
    public function cancelRental($rental_id = null)
    {
        $db = Database::connect();
        $session = session();

        $tourist_id = $session->get('user_id');
        if (!$tourist_id) {
            return redirect()->to('/login')->with('error', 'Please login to continue.');
        }

        if (!$rental_id) {
            return redirect()->to('/tourist/my-rentals')->with('error', 'Rental not found.');
        }

        // Get rental details - verify it belongs to the logged-in tourist
        $rental = $db->query("SELECT * FROM rental WHERE rental_id = ? AND tourist_id = ?", 
            [$rental_id, $tourist_id])->getRow();

        if (!$rental) {
            return redirect()->to('/tourist/my-rentals')->with('error', 'Rental not found or access denied.');
        }

        // Check if rental can be cancelled (only Pending or Accepted)
        if (!in_array($rental->rental_status, ['Pending', 'Accepted'])) {
            return redirect()->to('/tourist/rental-details/' . $rental_id)
                           ->with('error', 'This rental cannot be cancelled. Status: ' . $rental->rental_status);
        }

        // Update rental status to Cancelled
        $builder = $db->table('rental');
        $builder->where('rental_id', $rental_id);
        $builder->update([
            'rental_status' => 'Cancelled',
            'date_created'  => date('Y-m-d H:i:s') // Update timestamp
        ]);

        // Restore motor quantity
        $motor = $db->table('motor')->getWhere(['motor_id' => $rental->motor_id])->getRow();
        if ($motor) {
            $restoredQuantity = $motor->quantity + $rental->quantity;
            $db->table('motor')->where('motor_id', $rental->motor_id)
               ->update(['quantity' => $restoredQuantity]);
        }

        return redirect()->to('/tourist/my-rentals')
                       ->with('success', 'Rental cancelled successfully. Motor quantity has been restored.');
    }

    /**
     * 🔗 Alias for viewRentals (for consistency with routes)
     */
    public function myRentals()
    {
        return $this->viewRentals();
    }
}