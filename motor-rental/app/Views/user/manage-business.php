<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Business - Camiguin Motor Rental</title>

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

        /* Animated background */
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
        .container-page {
            max-width: 1100px;
            margin: 0 auto;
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

        /* Page Header */
        .page-header {
            text-align: center;
            margin-bottom: 50px;
        }

        .page-header h1 {
            color: white;
            font-size: 42px;
            font-weight: 700;
            margin-bottom: 10px;
            text-shadow: 2px 2px 20px rgba(0, 0, 0, 0.2);
        }

        .page-header h1 i {
            margin-right: 12px;
        }

        .page-header p {
            color: rgba(255, 255, 255, 0.9);
            font-size: 18px;
            font-weight: 300;
        }

        /* Alert */
        .alert {
            padding: 18px 24px;
            border-radius: 12px;
            margin-bottom: 30px;
            display: flex;
            align-items: center;
            gap: 12px;
            font-weight: 500;
            animation: slideDown 0.5s ease;
            background: rgba(212, 237, 218, 0.95);
            backdrop-filter: blur(10px);
            color: #155724;
            border: 2px solid rgba(195, 230, 203, 0.8);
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

        /* Business Info Card */
        .business-info {
            background: rgba(255, 255, 255, 0.97);
            backdrop-filter: blur(10px);
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 15px 50px rgba(0, 0, 0, 0.25);
            margin-bottom: 40px;
            text-align: center;
            border: 3px solid rgba(76, 161, 175, 0.3);
        }

        .business-info h2 {
            color: #2c3e50;
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 20px;
        }

        .business-info h2 i {
            color: #4ca1af;
            margin-right: 12px;
        }

        .business-info p {
            color: #555;
            font-size: 16px;
            margin: 10px 0;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .business-info p i {
            color: #4ca1af;
            font-size: 18px;
        }

        /* Section Title */
        .section-title {
            color: white;
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 30px;
            display: flex;
            align-items: center;
            gap: 12px;
            text-shadow: 2px 2px 15px rgba(0, 0, 0, 0.2);
        }

        .section-title i {
            font-size: 32px;
        }

        /* Motor Card */
        .motor-card {
            background: rgba(255, 255, 255, 0.97);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 35px;
            margin-bottom: 30px;
            box-shadow: 0 15px 50px rgba(0, 0, 0, 0.25);
            transition: all 0.3s ease;
            border: 2px solid rgba(76, 161, 175, 0.2);
        }

        .motor-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 60px rgba(76, 161, 175, 0.4);
        }

        /* Motor Header */
        .motor-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            padding-bottom: 20px;
            border-bottom: 2px solid #f0f0f0;
        }

        .motor-header h3 {
            font-size: 22px;
            color: #2c3e50;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .motor-header h3 i {
            color: #4ca1af;
        }

        /* Availability Badge */
        .availability {
            font-size: 14px;
            font-weight: 600;
            padding: 8px 16px;
            border-radius: 20px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .availability.available {
            background: linear-gradient(135deg, #d4edda, #c3e6cb);
            color: #155724;
        }

        .availability.unavailable {
            background: linear-gradient(135deg, #f8d7da, #f5c6cb);
            color: #721c24;
        }

        .availability i {
            font-size: 10px;
        }

        /* Motor Body */
        .motor-body {
            display: flex;
            flex-direction: column;
            gap: 30px;
        }

        .motor-images-wrapper {
            width: 100%;
        }

        /* Motor Images */
        .motor-images {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            width: 100%;
            max-width: 100%;
        }

        .motor-images img {
            width: 150px;
            height: 110px;
            border-radius: 12px;
            object-fit: cover;
            border: 3px solid #e0e0e0;
            transition: all 0.3s ease;
            cursor: pointer;
            flex-shrink: 0;
        }

        .motor-images img:hover {
            transform: scale(1.05);
            border-color: #4ca1af;
            box-shadow: 0 8px 20px rgba(76, 161, 175, 0.3);
        }

        .no-img {
            color: #999;
            font-style: italic;
            padding: 20px;
            text-align: center;
            background: #f8f9fa;
            border-radius: 12px;
            width: 100%;
        }

        /* Motor Details Form */
        .motor-details {
            background: #f8f9fa;
            padding: 30px;
            border-radius: 15px;
            border: 2px solid #e0e0e0;
        }

        .form-row {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            margin-bottom: 25px;
        }
        
        @media (max-width: 768px) {
            .form-row {
                grid-template-columns: 1fr;
            }
        }

        .form-group {
            margin-bottom: 0;
        }

        .form-group label {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 10px;
            color: #2c3e50;
            font-weight: 600;
            font-size: 15px;
        }

        .form-group label i {
            color: #4ca1af;
            width: 20px;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-size: 15px;
            transition: all 0.3s ease;
        }

        .form-group input:focus,
        .form-group select:focus {
            outline: none;
            border-color: #4ca1af;
            box-shadow: 0 0 0 4px rgba(76, 161, 175, 0.1);
        }

        /* Buttons */
        .button-group {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }

        .btn-update {
            background: linear-gradient(135deg, #27ae60, #2ecc71);
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 10px;
            cursor: pointer;
            font-weight: 600;
            font-size: 15px;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 5px 15px rgba(46, 204, 113, 0.3);
        }

        .btn-update:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(46, 204, 113, 0.4);
        }

        .btn-delete {
            background: linear-gradient(135deg, #e74c3c, #c0392b);
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 10px;
            cursor: pointer;
            font-weight: 600;
            font-size: 15px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s ease;
            box-shadow: 0 5px 15px rgba(231, 76, 60, 0.3);
        }

        .btn-delete:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(231, 76, 60, 0.4);
        }

        /* Upload Form */
        .upload-form {
            background: white;
            padding: 25px;
            border-radius: 12px;
            margin-top: 20px;
            border: 2px dashed #4ca1af;
        }

        .upload-form label {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 12px;
            color: #2c3e50;
            font-weight: 600;
            font-size: 15px;
        }

        .upload-form label i {
            color: #4ca1af;
        }

        .upload-form input[type="file"] {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            background: #f8f9fa;
        }

        .btn-upload {
            background: linear-gradient(135deg, #3498db, #2980b9);
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 10px;
            cursor: pointer;
            font-weight: 600;
            font-size: 15px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s ease;
            box-shadow: 0 5px 15px rgba(52, 152, 219, 0.3);
        }

        .btn-upload:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(52, 152, 219, 0.4);
        }

        /* Date Added */
        .date-added {
            text-align: right;
            color: #7f8c8d;
            font-size: 14px;
            margin-top: 20px;
            padding-top: 15px;
            border-top: 2px solid #f0f0f0;
        }

        .date-added i {
            margin-right: 6px;
        }

        /* Empty State */
        .empty-state {
            background: rgba(255, 255, 255, 0.97);
            backdrop-filter: blur(10px);
            padding: 60px;
            border-radius: 20px;
            text-align: center;
            box-shadow: 0 15px 50px rgba(0, 0, 0, 0.25);
        }

        .empty-state i {
            font-size: 64px;
            color: #4ca1af;
            margin-bottom: 20px;
        }

        .empty-state p {
            color: #555;
            font-size: 18px;
        }

        /* Responsive Design */
        @media (max-width: 992px) {
            .main-content {
                padding: 140px 15px 60px;
            }
        }

        @media (max-width: 768px) {
            .main-content {
                padding: 130px 15px 60px;
            }

            .page-header h1 {
                font-size: 28px;
            }

            .page-header p {
                font-size: 15px;
            }

            .business-info {
                padding: 25px 15px;
            }

            .business-info h2 {
                font-size: 22px;
            }

            .business-info p {
                font-size: 14px;
                flex-direction: column;
                gap: 5px;
            }

            .section-title {
                font-size: 22px;
            }

            .motor-card {
                padding: 20px 15px;
            }

            .motor-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }

            .motor-header h3 {
                font-size: 18px;
            }

            .motor-images {
                display: flex;
                overflow-x: auto;
                overflow-y: hidden;
                flex-wrap: nowrap;
                gap: 12px;
                padding-bottom: 10px;
                -webkit-overflow-scrolling: touch;
                scroll-snap-type: x mandatory;
                width: 100%;
                max-width: 100%;
            }

            .motor-images img {
                width: 140px;
                min-width: 140px;
                height: 105px;
                flex-shrink: 0;
                scroll-snap-align: start;
            }

            .motor-details {
                padding: 20px 15px;
            }

            .button-group {
                flex-direction: column;
            }

            .btn-update,
            .btn-delete,
            .btn-upload {
                width: 100%;
                justify-content: center;
            }

            .date-added {
                text-align: left;
                font-size: 13px;
            }

            .empty-state {
                padding: 40px 20px;
            }

            .empty-state i {
                font-size: 48px;
            }

            .empty-state p {
                font-size: 16px;
            }
        }

        @media (max-width: 480px) {
            .main-content {
                padding: 120px 10px 50px;
            }

            .page-header h1 {
                font-size: 24px;
            }

            .page-header p {
                font-size: 14px;
            }

            .section-title {
                font-size: 20px;
            }

            .business-info {
                padding: 20px 12px;
            }

            .business-info h2 {
                font-size: 20px;
            }

            .motor-card {
                padding: 18px 12px;
            }

            .motor-header h3 {
                font-size: 16px;
            }

            .motor-images img {
                width: 110px;
                min-width: 110px;
                height: 82px;
            }

            .motor-details {
                padding: 15px 12px;
            }

            .form-group label {
                font-size: 14px;
            }

            .form-group input,
            .form-group select {
                padding: 10px 12px;
                font-size: 14px;
            }

            .upload-form {
                padding: 20px 15px;
            }
        }
    </style>
</head>
<body>
    <!-- Include Header Section -->
    <?= $this->include('layout/user-header') ?>

    <!-- Main Content -->
    <div class="main-content">
        <div class="container-page">
            <!-- Page Header -->
            <div class="page-header">
                <h1><i class="fas fa-tools"></i>Motor Management Dashboard</h1>
                <p>Manage and update your registered motor details for rental availability</p>
            </div>

            <!-- Success Message -->
            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert">
                    <i class="fas fa-check-circle"></i>
                    <span><?= session()->getFlashdata('success') ?></span>
                </div>
            <?php endif; ?>

            <!-- Business Info Card -->
            <div class="business-info">
                <h2><i class="fas fa-building"></i><?= esc($owner['business_name']) ?></h2>
                <p>
                    <i class="fas fa-map-marker-alt"></i>
                    <span><strong>Address:</strong> <?= esc($owner['business_address']) ?></span>
                </p>
                <p>
                    <i class="fas fa-phone-alt"></i>
                    <span><strong>Contact:</strong> <?= esc($owner['contact_number']) ?></span>
                </p>
            </div>

            <!-- Motors Section -->
            <div class="section-title">
                <i class="fas fa-motorcycle"></i>
                <span>Registered Motors</span>
            </div>

            <?php if (empty($motors)): ?>
                <div class="empty-state">
                    <i class="fas fa-inbox"></i>
                    <p>No motors registered yet. Add your first motor to get started!</p>
                </div>
            <?php else: ?>
                <?php foreach ($motors as $motor): ?>
                    <div class="motor-card">
                        <!-- Motor Header -->
                        <div class="motor-header">
                            <h3>
                                <i class="fas fa-id-card"></i>
                                <?= esc($motor['motor_id']) ?> - <?= esc($motor['motor_type']) ?>
                            </h3>
                            <span class="availability <?= strtolower($motor['availability']) ?>">
                                <i class="fas fa-circle"></i>
                                <?= esc($motor['availability']) ?>
                            </span>
                        </div>

                        <!-- Motor Body -->
                        <div class="motor-body">
                            <!-- Motor Images -->
                            <div>
                                <div class="motor-images">
                                    <?php if (!empty($motor['images'])): ?>
                                        <?php foreach ($motor['images'] as $img): ?>
                                            <img src="<?= base_url($img['image_path']) ?>" alt="Motor Image">
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <div class="no-img">
                                            <i class="fas fa-image"></i> No images uploaded yet
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <!-- Motor Details Form -->
                            <div class="motor-details">
                                <form action="<?= base_url('owner/update-motor/' . $motor['motor_id']) ?>" method="post">
                                    <div class="form-row">
                                        <div class="form-group">
                                            <label>
                                                <i class="fas fa-motorcycle"></i>
                                                <span>Motor Type</span>
                                            </label>
                                            <input type="text" name="motor_type" value="<?= esc($motor['motor_type']) ?>" required>
                                        </div>

                                        <div class="form-group">
                                            <label>
                                                <i class="fas fa-money-bill-wave"></i>
                                                <span>Price per Day (₱)</span>
                                            </label>
                                            <input type="number" name="price" step="0.01" value="<?= esc($motor['price']) ?>" required>
                                        </div>
                                    </div>

                                    <div class="form-row">
                                        <div class="form-group">
                                            <label>
                                                <i class="fas fa-cogs"></i>
                                                <span>Quantity</span>
                                            </label>
                                            <input type="number" name="quantity" value="<?= esc($motor['quantity']) ?>" required>
                                        </div>

                                        <div class="form-group">
                                            <label>
                                                <i class="fas fa-toggle-on"></i>
                                                <span>Availability</span>
                                            </label>
                                            <select name="availability" required>
                                                <option value="Available" <?= $motor['availability'] == 'Available' ? 'selected' : '' ?>>Available</option>
                                                <option value="Unavailable" <?= $motor['availability'] == 'Unavailable' ? 'selected' : '' ?>>Unavailable</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="button-group">
                                        <button type="submit" class="btn-update">
                                            <i class="fas fa-save"></i>
                                            <span>Save Changes</span>
                                        </button>
                                        <a href="<?= base_url('owner/delete-motor/' . $motor['motor_id']) ?>" 
                                           class="btn-delete" 
                                           onclick="return confirm('Are you sure you want to delete this motor?')">
                                            <i class="fas fa-trash"></i>
                                            <span>Delete Motor</span>
                                        </a>
                                    </div>
                                </form>

                                <!-- Upload Additional Images -->
                                <form class="upload-form" action="<?= base_url('owner/add-motor-image/' . $motor['motor_id']) ?>" method="post" enctype="multipart/form-data">
                                    <label>
                                        <i class="fas fa-upload"></i>
                                        <span>Add Additional Images</span>
                                    </label>
                                    <input type="file" name="motor_image[]" multiple accept="image/*" required>
                                    <button type="submit" class="btn-upload">
                                        <i class="fas fa-file-upload"></i>
                                        <span>Upload Images</span>
                                    </button>
                                </form>
                            </div>
                        </div>

                        <!-- Date Added -->
                        <p class="date-added">
                            <i class="fas fa-calendar-alt"></i>
                            <strong>Date Added:</strong> <?= date('F d, Y', strtotime($motor['date_created'])) ?>
                        </p>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <!-- Include Footer Section -->
    <?= $this->include('layout/footer') ?>

    <!-- Bootstrap JS -->
    <script src="<?= base_url('public/assets/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
</body>
</html>