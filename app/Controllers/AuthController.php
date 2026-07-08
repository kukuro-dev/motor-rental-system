<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use App\Models\TouristModel;
use App\Models\OwnerModel;

class AuthController extends Controller
{
    /* =========================
       🔐 LOGIN
    ========================= */
    public function login()
    {
        return view('auth/login');
    }

    public function processLogin()
    {
        $session = session();
        $request = service('request');

        $username = $request->getPost('username');
        $password = $request->getPost('password');

        $user = null;
        $userType = null;

        // 🔎 Tourist
        $touristModel = new TouristModel();
        $tourist = $touristModel->where('username', $username)->first();

        if ($tourist && (password_verify($password, $tourist['password']) || $password === $tourist['password'])) {
            $user = $tourist;
            $userType = 'tourist';
        }

        // 🔎 Owner
        if (!$user) {
            $ownerModel = new OwnerModel();
            $owner = $ownerModel->where('username', $username)->first();

            if ($owner && (password_verify($password, $owner['password']) || $password === $owner['password'])) {
                $user = $owner;
                $userType = 'owner';
            }
        }

        if ($user) {
            $session->set([
                'user_id'   => $userType === 'tourist' ? $user['tourist_id'] : $user['owner_id'],
                'username'  => $user['username'],
                'full_name' => $user['full_name'],
                'user_type' => $userType,
                'logged_in' => true
            ]);

            return $userType === 'tourist'
                ? redirect()->to('/tourist/dashboard')
                : redirect()->to('/owner/dashboard');
        }

        return redirect()->back()->with('error', 'Invalid username or password.');
    }

    /* =========================
       📝 REGISTER
    ========================= */
    public function register()
    {
        return view('auth/register');
    }

    public function processRegister()
    {
        $request = service('request');
        $userType = $request->getPost('user_type');

        $data = [
            'full_name'      => $request->getPost('full_name'),
            'email'          => $request->getPost('email'),
            'contact_number' => $request->getPost('contact_number'),
            'username'       => $request->getPost('username'),
            'password'       => password_hash($request->getPost('password'), PASSWORD_DEFAULT),
            'date_created'   => date('Y-m-d H:i:s')
        ];

        if ($userType === 'owner') {
            (new OwnerModel())->insert($data);
        } else {
            (new TouristModel())->insert($data);
        }

        return redirect()->to('/login')->with('success', 'Registration successful. You can now log in.');
    }

    /* =========================
       🚪 LOGOUT
    ========================= */
    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }

    /* =========================
       🔐 FORGOT PASSWORD
    ========================= */
    public function forgotPassword()
    {
        return view('auth/forgot-password');
    }

    public function sendResetLink()
    {
        // ✅ CORRECT INCLUDE PATH
        require_once ROOTPATH . 'public/include/PHPMailer/send_mail.php';

        $email = $this->request->getPost('email');

        if (!$email) {
            return redirect()->back()->with('error', 'Email is required.');
        }

        $touristModel = new TouristModel();
        $ownerModel   = new OwnerModel();

        $user = $touristModel->where('email', $email)->first()
             ?? $ownerModel->where('email', $email)->first();

        // Security response
        if (!$user) {
            return redirect()->back()->with(
                'success',
                'If this email exists, a password reset link has been sent.'
            );
        }

        $token   = bin2hex(random_bytes(32));
        $expires = date('Y-m-d H:i:s', strtotime('+1 hour'));

        $db = \Config\Database::connect();
        $db->table('password_resets')->insert([
            'email'      => $email,
            'token'      => $token,
            'expires_at' => $expires
        ]);

        $resetLink = base_url("reset-password/$token");

        $body = "
            <h2>Password Reset Request</h2>
            <p>Click the button below to reset your password:</p>
            <p>
                <a href='$resetLink'
                   style='background:#28a745;color:#fff;padding:12px 20px;
                          text-decoration:none;border-radius:5px;'>
                   Reset Password
                </a>
            </p>
            <p>This link expires in 1 hour.</p>
        ";

        \sendMailNotification(
            $email,
            $user['full_name'],
            'Password Reset - Camiguin Motor Rental',
            $body
        );

        return redirect()->back()->with(
            'success',
            'If this email exists, a password reset link has been sent.'
        );
    }

    /* =========================
       🔑 RESET PASSWORD
    ========================= */
    public function resetPassword($token)
    {
        $db = \Config\Database::connect();

        $reset = $db->table('password_resets')
            ->where('token', $token)
            ->where('expires_at >=', date('Y-m-d H:i:s'))
            ->get()
            ->getRowArray();

        if (!$reset) {
            return redirect()->to('/forgot-password')
                ->with('error', 'Reset link is invalid or expired.');
        }

        return view('auth/reset-password', ['token' => $token]);
    }

    public function updatePassword()
    {
        $token = $this->request->getPost('token');
        $password = $this->request->getPost('password');

        if (!$token || !$password) {
            return redirect()->back()->with('error', 'Invalid request.');
        }

        $db = \Config\Database::connect();

        $reset = $db->table('password_resets')
            ->where('token', $token)
            ->get()
            ->getRowArray();

        if (!$reset) {
            return redirect()->to('/forgot-password')->with('error', 'Invalid reset token.');
        }

        $hashed = password_hash($password, PASSWORD_DEFAULT);

        $db->table('tourist')->where('email', $reset['email'])->update(['password' => $hashed]);
        $db->table('owner')->where('email', $reset['email'])->update(['password' => $hashed]);

        $db->table('password_resets')->where('token', $token)->delete();

        return redirect()->to('/login')->with('success', 'Password reset successful.');
    }
}
