<?php

namespace App\Controllers;

use App\Models\TouristModel;
use App\Models\OwnerModel;
use CodeIgniter\Controller;

class AuthController extends Controller
{
    // ✅ Show login form
    public function login()
    {
        return view('auth/login');
    }

    // ✅ Show registration form
    public function register()
    {
        return view('auth/register');
    }

    // ✅ Process Login (Owner / Tourist)
    public function processLogin()
    {
        $session = session();
        $request = service('request');

        $username = $request->getPost('username');
        $password = $request->getPost('password');

        $user = null;
        $userType = null;

        // 🔹 Check Tourist table
        $touristModel = new TouristModel();
        $tourist = $touristModel->where('username', $username)->first();

        if ($tourist && (password_verify($password, $tourist['password']) || $password === $tourist['password'])) {
            $user = $tourist;
            $userType = 'tourist';
        }

        // 🔹 Check Owner table only if not found in Tourist
        if (!$user) {
            $ownerModel = new OwnerModel();
            $owner = $ownerModel->where('username', $username)->first();

            if ($owner && (password_verify($password, $owner['password']) || $password === $owner['password'])) {
                $user = $owner;
                $userType = 'owner';
            }
        }

        // ✅ Successful login
        if ($user) {
            $session->set([
                'user_id'   => $userType === 'tourist' ? $user['tourist_id'] : $user['owner_id'],
                'username'  => $user['username'],
                'full_name' => $user['full_name'],
                'user_type' => $userType,
                'logged_in' => true
            ]);

            if ($userType === 'tourist') {
                return redirect()->to('/tourist/dashboard');
            } else {
                return redirect()->to('/owner/dashboard');
            }
        }

        // ❌ Invalid credentials
        return redirect()->back()->with('error', 'Invalid username or password.');
    }

    // ✅ Process Registration (Tourist / Owner)
    public function processRegister()
    {
        $request = service('request');
        $userType = $request->getPost('user_type'); // "tourist" or "owner"

        if ($userType === 'owner') {
            $model = new OwnerModel();
            $data = [
                'full_name'            => $request->getPost('full_name'),
                'business_name'        => $request->getPost('business_name'),
                'email'                => $request->getPost('email'),
                'contact_number'       => $request->getPost('contact_number'),
                'business_address'     => $request->getPost('business_address'),
                'total_motors_available' => $request->getPost('total_motors_available') ?: 0,
                'username'             => $request->getPost('username'),
                'password'             => password_hash($request->getPost('password'), PASSWORD_DEFAULT),
                'date_created'         => date('Y-m-d H:i:s')
            ];
            $model->insert($data);
            $msg = 'Owner registration successful!';
        } else {
            $model = new TouristModel();
            $data = [
                'full_name'       => $request->getPost('full_name'),
                'email'           => $request->getPost('email'),
                'contact_number'  => $request->getPost('contact_number'),
                'place_stayed'    => null,
                'pickup_location' => null,
                'username'        => $request->getPost('username'),
                'password'        => password_hash($request->getPost('password'), PASSWORD_DEFAULT),
                'date_created'    => date('Y-m-d H:i:s')
            ];
            $model->insert($data);
            $msg = 'Tourist registration successful!';
        }

        return redirect()->to('/login')->with('success', $msg . ' You can now log in.');
    }

    // ✅ Logout
    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }
}
