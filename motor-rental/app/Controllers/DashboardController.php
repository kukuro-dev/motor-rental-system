<?php

namespace App\Controllers;

use CodeIgniter\Controller;

class DashboardController extends Controller
{
    public function index()
    {
        $session = session();
        $role = $session->get('role');

        if ($role === 'owner') {
            // ✅ Correct file path
            return view('user/user-dashboard'); 
        } elseif ($role === 'tourist') {
            // ✅ Correct file path
            return view('tourist/tourist-dashboard');
        } else {
            return redirect()->to('/login')->with('error', 'Unauthorized access.');
        }
    }
}
