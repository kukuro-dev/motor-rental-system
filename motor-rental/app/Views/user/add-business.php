<?= $this->include('layout/user-header') ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Business - Camiguin Motor Rental</title>

    <!-- Bootstrap & FontAwesome -->
    <link rel="stylesheet" href="<?= base_url('public/assets/bootstrap/css/bootstrap.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('public/assets/fontawesome/css/all.min.css') ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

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
        body::before {
            content: '';
            position: absolute;
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, rgba(255,255,255,0.08) 0%, transparent 70%);
            top: -200px;
            right: -200px;
            animation: float 20s infinite ease-in-out;
            pointer-events: none;
        }

        body::after {
            content: '';
            position: absolute;
            width: 400px;
            height: 400px;
            background: radial-gradient(circle, rgba(255,255,255,0.06) 0%, transparent 70%);
            bottom: -150px;
            left: -150px;
            animation: float 15s infinite ease-in-out reverse;
            pointer-events: none;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0) rotate(0deg); }
            50% { transform: translateY(-30px) rotate(5deg); }
        }

        /* Main content wrapper */
        .main-content {
            flex: 1;
            position: relative;
            z-index: 1;
            padding: 150px 20px 80px;
        }

        /* Container */
        .container-form {
            max-width: 900px;
            margin: 0 auto;
            background: rgba(255, 255, 255, 0.97);
            backdrop-filter: blur(10px);
            padding: 50px;
            border-radius: 25px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            animation: fadeInUp 0.8s ease;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Header */
        .form-header {
            text-align: center;
            margin-bottom: 40px;
        }

        .form-header h2 {
            color: #2c3e50;
            font-size: 36px;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .form-header h2 i {
            background: linear-gradient(135deg, #2c3e50, #4ca1af);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-right: 12px;
        }

        .form-header p {
            color: #666;
            font-size: 16px;
        }

        /* Section Headers */
        .section-header {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 15px 20px;
            background: linear-gradient(135deg, #2c3e50, #4ca1af);
            color: white;
            border-radius: 12px;
            margin: 30px 0 25px;
            font-size: 20px;
            font-weight: 600;
        }

        .section-header i {
            font-size: 24px;
        }

        /* Form Groups */
        .form-group {
            margin-bottom: 25px;
        }

        .form-group label {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 10px;
            color: #2c3e50;
            font-weight: 500;
            font-size: 15px;
        }

        .form-group label i {
            color: #4ca1af;
            width: 20px;
        }

        /* Form Controls */
        .form-control,
        .form-select {
            width: 100%;
            padding: 14px 18px;
            border: 2px solid #e0e0e0;
            border-radius: 12px;
            font-size: 15px;
            transition: all 0.3s ease;
            background: #fff;
        }

        .form-control:focus,
        .form-select:focus {
            outline: none;
            border-color: #4ca1af;
            box-shadow: 0 0 0 4px rgba(76, 161, 175, 0.1);
        }

        textarea.form-control {
            resize: vertical;
            min-height: 100px;
        }

        .form-select {
            cursor: pointer;
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%234ca1af' d='M6 9L1 4h10z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 18px center;
            padding-right: 45px;
        }

        /* File Upload */
        .file-upload-wrapper {
            position: relative;
        }

        input[type="file"] {
            padding: 12px;
            background: #f8f9fa;
            border: 2px dashed #4ca1af;
            border-radius: 12px;
            cursor: pointer;
        }

        input[type="file"]::file-selector-button {
            padding: 8px 20px;
            background: linear-gradient(135deg, #2c3e50, #4ca1af);
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 500;
            margin-right: 15px;
            transition: all 0.3s ease;
        }

        input[type="file"]::file-selector-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(76, 161, 175, 0.3);
        }

        /* Divider */
        hr {
            border: none;
            height: 2px;
            background: linear-gradient(90deg, transparent, #e0e0e0, transparent);
            margin: 35px 0;
        }

        /* Alert Messages */
        .alert {
            padding: 18px 24px;
            border-radius: 12px;
            margin-bottom: 30px;
            display: flex;
            align-items: center;
            gap: 12px;
            font-weight: 500;
            animation: slideDown 0.5s ease;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .alert i {
            font-size: 20px;
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 2px solid #c3e6cb;
        }

        .alert-danger {
            background: #f8d7da;
            color: #721c24;
            border: 2px solid #f5c6cb;
        }

        /* Button */
        .btn-submit {
            width: 100%;
            padding: 16px;
            background: linear-gradient(135deg, #2c3e50, #4ca1af);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 18px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 10px 30px rgba(76, 161, 175, 0.3);
            margin-top: 20px;
            position: relative;
            overflow: hidden;
        }

        .btn-submit::before {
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

        .btn-submit:hover::before {
            width: 400px;
            height: 400px;
        }

        .btn-submit:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 40px rgba(76, 161, 175, 0.5);
        }

        .btn-submit i {
            margin-right: 10px;
            position: relative;
            z-index: 1;
        }

        .btn-submit span {
            position: relative;
            z-index: 1;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .main-content {
                padding: 130px 15px 60px;
            }

            .container-form {
                padding: 35px 25px;
                border-radius: 20px;
            }

            .form-header h2 {
                font-size: 28px;
            }

            .form-header p {
                font-size: 14px;
            }

            .section-header {
                font-size: 18px;
                padding: 12px 16px;
            }

            .section-header i {
                font-size: 20px;
            }

            .form-control,
            .form-select {
                padding: 12px 15px;
                font-size: 14px;
            }

            .btn-submit {
                padding: 14px;
                font-size: 16px;
            }
        }

        @media (max-width: 480px) {
            .main-content {
                padding: 120px 10px 50px;
            }

            .container-form {
                padding: 25px 20px;
            }

            .form-header h2 {
                font-size: 24px;
            }

            .section-header {
                font-size: 16px;
                padding: 10px 14px;
            }

            .form-group label {
                font-size: 14px;
            }

            input[type="file"]::file-selector-button {
                padding: 6px 15px;
                font-size: 13px;
            }
        }
    </style>
</head>
<body>
  

    <!-- Main Content -->
    <div class="main-content">
        <div class="container-form">
            <!-- Form Header -->
            <div class="form-header">
                <h2><i class="fas fa-building"></i>Add Business</h2>
                <p>Register your motor rental business and start offering services</p>
            </div>

            <!-- Success/Error Messages -->
            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success">
                    <i class="fas fa-circle-check"></i>
                    <span><?= session()->getFlashdata('success') ?></span>
                </div>
            <?php elseif (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger">
                    <i class="fas fa-triangle-exclamation"></i>
                    <span><?= session()->getFlashdata('error') ?></span>
                </div>
            <?php endif; ?>

            <!-- Form -->
            <form action="<?= base_url('owner/save-business') ?>" method="post" enctype="multipart/form-data">
                
                <!-- Business Information Section -->
                <div class="section-header">
                    <i class="fas fa-briefcase"></i>
                    <span>Business Information</span>
                </div>

                <div class="form-group">
                    <label for="business_name">
                        <i class="fas fa-signature"></i>
                        <span>Business Name</span>
                    </label>
                    <input type="text" id="business_name" name="business_name" class="form-control" 
                           placeholder="Enter your business name" required>
                </div>

                <div class="form-group">
                    <label for="business_address">
                        <i class="fas fa-location-dot"></i>
                        <span>Business Address</span>
                    </label>
                    <textarea id="business_address" name="business_address" class="form-control" 
                              placeholder="Enter your complete business address" required></textarea>
                </div>

                <div class="form-group">
                    <label for="contact_number">
                        <i class="fas fa-phone"></i>
                        <span>Contact Number</span>
                    </label>
                    <input type="text" id="contact_number" name="contact_number" class="form-control" 
                           placeholder="Enter contact number (e.g., +63 912 345 6789)" required>
                </div>

                <hr>

                <!-- Motor Information Section -->
                <div class="section-header">
                    <i class="fas fa-motorcycle"></i>
                    <span>Motor Information</span>
                </div>

                <div class="form-group">
                    <label for="motor_type">
                        <i class="fas fa-list"></i>
                        <span>Motor Type</span>
                    </label>
                    <select id="motor_type" name="motor_type" class="form-select" required>
                        <option value="">-- Select Motor Type --</option>
                        <option value="Scooter">Scooter</option>
                        <option value="Underbone">Underbone</option>
                        <option value="Big Bike">Big Bike</option>
                        <option value="Sport Bike">Sport Bike</option>
                        <option value="Cruiser">Cruiser</option>
                        <option value="Electric">Electric</option>
                        <option value="Off-Road">Off-Road</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="price">
                        <i class="fas fa-peso-sign"></i>
                        <span>Price per Day (₱)</span>
                    </label>
                    <input type="number" id="price" name="price" class="form-control" 
                           placeholder="Enter rental price per day" required min="0" step="0.01">
                </div>

                <div class="form-group">
                    <label for="quantity">
                        <i class="fas fa-hashtag"></i>
                        <span>Available Motors</span>
                    </label>
                    <input type="number" id="quantity" name="quantity" class="form-control" 
                           placeholder="Enter number of available motors" required min="1">
                </div>

                <div class="form-group">
                    <label for="motor_image">
                        <i class="fas fa-upload"></i>
                        <span>Upload Motor Images</span>
                    </label>
                    <div class="file-upload-wrapper">
                        <input type="file" id="motor_image" name="motor_image[]" class="form-control" 
                               multiple accept="image/*">
                    </div>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="btn-submit">
                    <i class="fas fa-save"></i>
                    <span>Save Business</span>
                </button>
            </form>
        </div>
    </div>

    <!-- Include Footer Section -->
    <?= $this->include('layout/footer') ?>

    <!-- Bootstrap JS -->
    <script src="<?= base_url('public/assets/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
</body>
</html>