<?= $this->include('layout/home-header') ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Camiguin Motor Rental</title>

    <link href="<?= base_url('public/assets/bootstrap/css/bootstrap.min.css') ?>" rel="stylesheet">
    <link href="<?= base_url('public/assets/fontawesome/css/all.min.css') ?>" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #2c3e50, #4ca1af);
            position: relative;
            overflow-x: hidden;
            display: flex;
            flex-direction: column;
        }

        /* Animated background elements */
        body::before,
        body::after {
            content: '';
            position: fixed;
            border-radius: 50%;
            z-index: 0;
            opacity: 0.08;
            pointer-events: none;
        }

        body::before {
            width: 600px;
            height: 600px;
            background: white;
            top: -150px;
            right: -150px;
            animation: float 25s infinite ease-in-out;
        }

        body::after {
            width: 400px;
            height: 400px;
            background: white;
            bottom: -100px;
            left: -100px;
            animation: float 20s infinite ease-in-out reverse;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0) translateX(0) rotate(0deg); }
            50% { transform: translateY(-80px) translateX(80px) rotate(180deg); }
        }

        /* ========== MAIN CONTENT ========== */
        .main-content {
            flex: 1;
            position: relative;
            z-index: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 150px 20px 80px;
        }

        /* Wider container, split into two columns: side panel + form panel */
        .login-container {
            max-width: 1000px;
            width: 100%;
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(15px);
            border-radius: 30px;
            box-shadow: 0 25px 70px rgba(0, 0, 0, 0.3);
            animation: fadeInUp 0.7s ease;
            display: flex;
            overflow: hidden;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(40px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* ========== SIDE PANEL ========== */
        .login-side-panel {
            flex: 1;
            min-width: 0;
            background: linear-gradient(135deg, #20c997 0%, #28a745 100%);
            color: #fff;
            padding: 50px 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        .login-side-panel::before,
        .login-side-panel::after {
            content: '';
            position: absolute;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.12);
            pointer-events: none;
        }

        .login-side-panel::before {
            width: 260px;
            height: 260px;
            top: -80px;
            left: -80px;
        }

        .login-side-panel::after {
            width: 200px;
            height: 200px;
            bottom: -60px;
            right: -60px;
        }

        .login-side-panel .side-icon {
            width: 80px;
            height: 80px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 25px;
            position: relative;
            z-index: 1;
        }

        .login-side-panel .side-icon i {
            font-size: 38px;
            color: #fff;
        }

        .login-side-panel h3 {
            font-size: 30px;
            font-weight: 700;
            margin-bottom: 15px;
            position: relative;
            z-index: 1;
        }

        .login-side-panel p {
            font-size: 15px;
            line-height: 1.7;
            opacity: 0.95;
            margin-bottom: 30px;
            position: relative;
            z-index: 1;
        }

        .login-side-panel .side-features {
            list-style: none;
            position: relative;
            z-index: 1;
        }

        .login-side-panel .side-features li {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 16px;
            font-size: 14px;
        }

        .login-side-panel .side-features li i {
            font-size: 16px;
            background: rgba(255, 255, 255, 0.2);
            width: 32px;
            height: 32px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        /* ========== FORM PANEL ========== */
        .login-form-panel {
            flex: 1;
            min-width: 0;
            padding: 50px 45px;
        }

        /* Login Header */
        .login-header {
            text-align: center;
            margin-bottom: 40px;
        }

        .login-header .icon-circle {
            width: 100px;
            height: 100px;
            background: linear-gradient(135deg, #20c997 0%, #28a745 100%);
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 20px;
            box-shadow: 0 15px 40px rgba(102, 126, 234, 0.4);
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }

        .login-header .icon-circle i {
            font-size: 45px;
            color: white;
        }

        .login-header h2 {
            font-weight: 700;
            background: linear-gradient(135deg, #20c997 0%, #28a745 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 10px;
            font-size: 34px;
        }

        .login-header p {
            color: #666;
            font-size: 15px;
        }

        /* Alert Messages */
        .alert {
            padding: 15px 20px;
            border-radius: 12px;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 500;
            font-size: 14px;
            animation: slideDown 0.4s ease;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .alert-danger {
            background: linear-gradient(135deg, #ff6b6b, #ee5a6f);
            color: white;
            border: none;
        }

        .alert-success {
            background: linear-gradient(135deg, #51cf66, #37b24d);
            color: white;
            border: none;
        }

        .alert i {
            font-size: 18px;
        }

        /* Form Groups */
        .form-group {
            margin-bottom: 25px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: 600;
            font-size: 14px;
        }

        /* Input Group */
        .input-group-custom {
            position: relative;
            display: flex;
            align-items: stretch;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
        }

        .input-group-custom:focus-within {
            box-shadow: 0 5px 20px rgba(102, 126, 234, 0.3);
            transform: translateY(-2px);
        }

        .input-icon-wrapper {
            background: linear-gradient(135deg, #20c997 0%, #28a745 100%);;
            color: white;
            padding: 14px 18px;
            min-width: 55px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .input-icon {
            font-size: 17px;
        }

        .form-control-custom {
            width: 100%;
            padding: 14px 16px;
            border: 2px solid #e0e0e0;
            border-left: none;
            font-size: 15px;
            transition: all 0.3s ease;
            background: #fff;
            outline: none;
        }

        .form-control-custom:focus {
            border-color: #667eea;
        }

        /* Password Toggle */
        .password-wrapper {
            position: relative;
        }

        .toggle-password {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #667eea;
            cursor: pointer;
            font-size: 18px;
            padding: 5px;
            transition: all 0.3s ease;
            z-index: 2;
        }

        .toggle-password:hover {
            color: #764ba2;
            transform: translateY(-50%) scale(1.1);
        }

        .password-wrapper .form-control-custom {
            padding-right: 50px;
        }

        /* Login Button */
        .btn-login {
            width: 100%;
            padding: 16px;
            background: linear-gradient(135deg, #20c997 0%, #28a745 100%);
            color: white;
            border: none;
            border-radius: 50px;
            font-size: 18px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.4);
            margin-top: 10px;
            position: relative;
            overflow: hidden;
        }

        .btn-login::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.2);
            transform: translate(-50%, -50%);
            transition: width 0.6s, height 0.6s;
        }

        .btn-login:hover::before {
            width: 400px;
            height: 400px;
        }

        .btn-login:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 40px rgba(102, 126, 234, 0.5);
        }

        .btn-login i {
            margin-right: 8px;
        }

        .btn-login span {
            position: relative;
            z-index: 1;
        }

        /* Extra Links */
        .extra-links {
            text-align: center;
            margin-top: 30px;
            padding-top: 25px;
            border-top: 2px solid #f0f0f0;
        }

        .extra-links p {
            margin: 12px 0;
            color: #666;
            font-size: 14px;
        }

        .extra-links a {
            color: #667eea;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .extra-links a:hover {
            color: #764ba2;
            text-decoration: underline;
        }

        .extra-links a i {
            margin-right: 5px;
        }

        /* Divider */
        .divider {
            display: flex;
            align-items: center;
            text-align: center;
            margin: 20px 0;
        }

        .divider::before,
        .divider::after {
            content: '';
            flex: 1;
            border-bottom: 1px solid #e0e0e0;
        }

        .divider span {
            padding: 0 15px;
            color: #999;
            font-size: 13px;
            font-weight: 600;
        }

        /* Responsive Design */
        @media (max-width: 900px) {
            .login-side-panel {
                display: none;
            }
        }

        @media (max-width: 768px) {
            .main-content {
                padding: 130px 15px 60px;
            }

            .login-form-panel {
                padding: 40px 30px;
            }

            .login-container {
                border-radius: 25px;
            }

            .login-header h2 {
                font-size: 28px;
            }

            .login-header .icon-circle {
                width: 85px;
                height: 85px;
            }

            .login-header .icon-circle i {
                font-size: 38px;
            }
        }

        @media (max-width: 480px) {
            .main-content {
                padding: 120px 15px 50px;
            }

            .login-form-panel {
                padding: 35px 25px;
            }

            .login-header h2 {
                font-size: 24px;
            }

            .login-header .icon-circle {
                width: 75px;
                height: 75px;
            }

            .login-header .icon-circle i {
                font-size: 32px;
            }

            .form-control-custom {
                padding: 12px 14px;
                font-size: 14px;
            }

            .input-icon-wrapper {
                padding: 12px 15px;
                min-width: 50px;
            }

            .input-icon {
                font-size: 16px;
            }

            .toggle-password {
                font-size: 16px;
            }

            .btn-login {
                padding: 14px;
                font-size: 16px;
            }
        }
    </style>
</head>
<body>

    <!-- ========== MAIN CONTENT ========== -->
    <div class="main-content">
        <div class="login-container">

            <!-- Side Panel (hidden on smaller screens) -->
            <div class="login-side-panel">
                <div class="side-icon">
                    <i class="fas fa-motorcycle"></i>
                </div>
                <h3>Camiguin Motor Rental</h3>
                <p>Explore the island at your own pace. Manage your bookings, track your rentals, and ride worry-free.</p>
                <ul class="side-features">
                    <li><i class="fas fa-check"></i> Easy online booking</li>
                    <li><i class="fas fa-shield-alt"></i> Secure &amp; verified rentals</li>
                    <li><i class="fas fa-headset"></i> 24/7 customer support</li>
                </ul>
            </div>

            <!-- Login Form Panel -->
            <div class="login-form-panel">
                <!-- Login Header -->
                <div class="login-header">
                    <div class="icon-circle">
                        <i class="fas fa-sign-in-alt"></i>
                    </div>
                    <h2>Welcome Back</h2>
                    <p>Please login to your account</p>
                </div>

                <!-- Alert Messages -->
                <?php if(session()->getFlashdata('error')): ?>
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-circle"></i>
                        <span><?= session()->getFlashdata('error') ?></span>
                    </div>
                <?php endif; ?>

                <?php if(session()->getFlashdata('success')): ?>
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle"></i>
                        <span><?= session()->getFlashdata('success') ?></span>
                    </div>
                <?php endif; ?>

                <!-- Login Form -->
                <form method="post" action="<?= base_url('login') ?>">
                    <!-- Username Field -->
                    <div class="form-group">
                        <label for="username">Username</label>
                        <div class="input-group-custom">
                            <div class="input-icon-wrapper">
                                <i class="fas fa-user input-icon"></i>
                            </div>
                            <input type="text" 
                                   id="username"
                                   name="username" 
                                   class="form-control-custom" 
                                   placeholder="Enter your username" 
                                   required>
                        </div>
                    </div>

                    <!-- Password Field -->
                    <div class="form-group">
                        <label for="password">Password</label>
                        <div class="input-group-custom password-wrapper">
                            <div class="input-icon-wrapper">
                                <i class="fas fa-lock input-icon"></i>
                            </div>
                            <input type="password" 
                                   id="password"
                                   name="password" 
                                   class="form-control-custom" 
                                   placeholder="Enter your password" 
                                   required>
                            <button type="button" 
                                    class="toggle-password" 
                                    onclick="togglePassword()"
                                    aria-label="Toggle password visibility">
                                <i class="fas fa-eye" id="toggleIcon"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Login Button -->
                    <button type="submit" class="btn-login">
                        <span>
                            <i class="fas fa-sign-in-alt"></i>
                            Login
                        </span>
                    </button>
                </form>

                <!-- Extra Links -->
                <div class="extra-links">
                    <p><a href="<?= base_url('forgot-password') ?>"><i class="fas fa-key"></i> Forgot Password?</a></p>
                    <div class="divider">
                        <span>OR</span>
                    </div>
                    <p>Don't have an account? <a href="<?= base_url('register') ?>">Register here</a></p>
                </div>
            </div>

        </div>
    </div>

    <!-- Include Footer Section -->
    <?= $this->include('layout/footer'); ?>

    <script src="<?= base_url('public/assets/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>

    <script>
        // Toggle Password
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const toggleIcon = document.getElementById('toggleIcon');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleIcon.classList.remove('fa-eye');
                toggleIcon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                toggleIcon.classList.remove('fa-eye-slash');
                toggleIcon.classList.add('fa-eye');
            }
        }

        // Auto-hide alerts
        setTimeout(function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                alert.style.transition = 'opacity 0.5s ease';
                alert.style.opacity = '0';
                setTimeout(() => alert.remove(), 500);
            });
        }, 5000);
    </script>
</body>
</html>