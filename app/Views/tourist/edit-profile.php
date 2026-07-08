<?= $this->include('layout/tourist-header') ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profile | Adventure Motorbike</title>
    <link rel="stylesheet" href="<?= base_url('public/assets/bootstrap/css/bootstrap.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('public/assets/fontawesome/css/all.min.css') ?>">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: linear-gradient(135deg, #2c3e50, #4ca1af);
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
            position: relative;
            overflow-x: hidden;
        }

        /* Animated Background Circles */
        body::before,
        body::after {
            content: '';
            position: fixed;
            border-radius: 50%;
            z-index: 0;
            opacity: 0.1;
        }

        body::before {
            width: 500px;
            height: 500px;
            background: white;
            top: -100px;
            right: -100px;
            animation: float 20s infinite ease-in-out;
        }

        body::after {
            width: 300px;
            height: 300px;
            background: white;
            bottom: -50px;
            left: -50px;
            animation: float 15s infinite ease-in-out reverse;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0) translateX(0); }
            50% { transform: translateY(-50px) translateX(50px); }
        }

        header {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            z-index: 9999;
            background-color: #fff;
            box-shadow: 0 2px 15px rgba(0, 0, 0, 0.1);
        }

        .main-content {
            padding-top: 140px;
            padding-bottom: 60px;
            position: relative;
            z-index: 1;
        }

        .profile-container {
            max-width: 800px;
            margin: auto;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            padding: 50px 45px;
            border-radius: 25px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            animation: slideUp 0.6s ease-out;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .profile-header {
            text-align: center;
            margin-bottom: 40px;
        }

        .profile-header .icon-circle {
            width: 90px;
            height: 90px;
            background: linear-gradient(135deg, #20c997 0%, #28a745 100%);
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 20px;
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.4);
        }

        .profile-header .icon-circle i {
            font-size: 40px;
            color: white;
        }

        .profile-container h3 {
            font-weight: 700;
            background: linear-gradient(135deg, #20c997 0%, #28a745 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 10px;
            font-size: 32px;
        }

        .profile-subtitle {
            color: #666;
            font-size: 15px;
            margin-bottom: 0;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 20px;
        }

        .form-group-full {
            grid-column: 1 / -1;
        }

        .form-label {
            font-weight: 600;
            color: #333;
            margin-bottom: 8px;
            font-size: 14px;
            display: block;
        }

        .input-wrapper {
            position: relative;
        }

        .input-group {
            position: relative;
            display: flex;
            align-items: center;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
        }

        .input-group:focus-within {
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
            transform: translateY(-2px);
        }

        .input-group-text {
            background: linear-gradient(135deg, #20c997 0%, #28a745 100%);
            color: #fff;
            border: none;
            padding: 12px 16px;
            min-width: 50px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .input-group-text i {
            font-size: 16px;
        }

        .form-control {
            border: 2px solid #e0e0e0;
            border-left: none;
            padding: 12px 16px;
            font-size: 15px;
            transition: all 0.3s ease;
            background: white;
        }

        .form-control:focus {
            border-color: #667eea;
            box-shadow: none;
            outline: none;
        }

        .btn-container {
            text-align: center;
            margin-top: 35px;
            display: flex;
            gap: 15px;
            justify-content: center;
        }

        .btn-save,
        .btn-cancel {
            padding: 14px 40px;
            font-weight: 600;
            font-size: 16px;
            border-radius: 50px;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
        }

        .btn-save {
            background: linear-gradient(135deg, #20c997 0%, #28a745 100%);
            color: white;
            box-shadow: 0 8px 20px rgba(102, 126, 234, 0.4);
        }

        .btn-save:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 30px rgba(102, 126, 234, 0.5);
        }

        .btn-cancel {
            background: white;
            color: #667eea;
            border: 2px solid #667eea;
        }

        .btn-cancel:hover {
            background: #667eea;
            color: white;
            transform: translateY(-3px);
        }

        .alert {
            margin-bottom: 30px;
            border-radius: 12px;
            border: none;
            padding: 15px 20px;
            font-weight: 500;
            animation: slideDown 0.4s ease-out;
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

        .alert-success {
            background: linear-gradient(135deg, #11998e, #38ef7d);
            color: white;
        }

        .alert-danger {
            background: linear-gradient(135deg, #eb3349, #f45c43);
            color: white;
        }

        /* Password Toggle */
        .password-toggle {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #999;
            z-index: 10;
            transition: color 0.3s;
        }

        .password-toggle:hover {
            color: #667eea;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .profile-container {
                padding: 35px 25px;
                border-radius: 20px;
            }

            .form-row {
                grid-template-columns: 1fr;
                gap: 15px;
            }

            .profile-header h3 {
                font-size: 26px;
            }

            .btn-container {
                flex-direction: column;
            }

            .btn-save,
            .btn-cancel {
                width: 100%;
                justify-content: center;
            }

            .main-content {
                padding-top: 120px;
            }
        }

        @media (max-width: 480px) {
            .profile-container {
                padding: 30px 20px;
            }

            .input-group-text {
                padding: 12px 14px;
                min-width: 45px;
            }

            .form-control {
                font-size: 14px;
            }
        }
    </style>
</head>
<body>

<div class="main-content">
    <div class="container">
        <div class="profile-container">
            <div class="profile-header">
                <div class="icon-circle">
                    <i class="fas fa-user-edit"></i>
                </div>
                <h3>Edit Tourist Profile</h3>
                <p class="profile-subtitle">Update your information below</p>
            </div>

            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle me-2"></i>
                    <?= session()->getFlashdata('success') ?>
                </div>
            <?php elseif (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle me-2"></i>
                    <?= session()->getFlashdata('error') ?>
                </div>
            <?php endif; ?>

            <form action="<?= base_url('tourist/update-profile') ?>" method="POST">
                <div class="form-row">
                    <div>
                        <label class="form-label">Full Name</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-user"></i></span>
                            <input type="text" name="full_name" value="<?= esc($tourist->full_name) ?>" class="form-control" placeholder="Enter full name" required>
                        </div>
                    </div>

                    <div>
                        <label class="form-label">Email Address</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                            <input type="email" name="email" value="<?= esc($tourist->email) ?>" class="form-control" placeholder="Enter email" required>
                        </div>
                    </div>
                </div>

                <div class="form-row">
                    <div>
                        <label class="form-label">Contact Number</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-phone"></i></span>
                            <input type="text" name="contact_number" value="<?= esc($tourist->contact_number) ?>" class="form-control" placeholder="Enter contact number" required>
                        </div>
                    </div>

                    <div>
                        <label class="form-label">Place Stayed</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-hotel"></i></span>
                            <input type="text" name="place_stayed" value="<?= esc($tourist->place_stayed) ?>" class="form-control" placeholder="Enter place stayed" required>
                        </div>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group-full">
                        <label class="form-label">Pickup Location</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-map-marker-alt"></i></span>
                            <input type="text" name="pickup_location" value="<?= esc($tourist->pickup_location) ?>" class="form-control" placeholder="Enter pickup location" required>
                        </div>
                    </div>
                </div>

                <div class="form-row">
                    <div>
                        <label class="form-label">Username</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-user-circle"></i></span>
                            <input type="text" name="username" value="<?= esc($tourist->username) ?>" class="form-control" placeholder="Enter username" required>
                        </div>
                    </div>

                    <div>
                        <label class="form-label">Password</label>
                        <div class="input-wrapper">
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                <input type="password" name="password" id="passwordField" value="<?= esc($tourist->password) ?>" class="form-control" placeholder="Enter password" required>
                            </div>
                            <i class="fas fa-eye password-toggle" id="togglePassword" onclick="togglePasswordVisibility()"></i>
                        </div>
                    </div>
                </div>

                <div class="btn-container">
                    <button type="submit" class="btn-save">
                        <i class="fas fa-save"></i>
                        Save Changes
                    </button>
                    <a href="<?= base_url('tourist/dashboard') ?>" class="btn-cancel">
                        <i class="fas fa-times"></i>
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<?= $this->include('layout/footer') ?>

<script src="<?= base_url('public/assets/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
<script>
    function togglePasswordVisibility() {
        const passwordField = document.getElementById('passwordField');
        const toggleIcon = document.getElementById('togglePassword');
        
        if (passwordField.type === 'password') {
            passwordField.type = 'text';
            toggleIcon.classList.remove('fa-eye');
            toggleIcon.classList.add('fa-eye-slash');
        } else {
            passwordField.type = 'password';
            toggleIcon.classList.remove('fa-eye-slash');
            toggleIcon.classList.add('fa-eye');
        }
    }

    // Auto-hide alerts after 5 seconds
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