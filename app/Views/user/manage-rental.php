<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Rentals - Camiguin Motor Rental</title>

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
            max-width: 1400px;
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

        /* Rental Card */
        .rental-card {
            background: rgba(255, 255, 255, 0.97);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 35px;
            margin-bottom: 30px;
            box-shadow: 0 15px 50px rgba(0, 0, 0, 0.25);
            transition: all 0.3s ease;
            position: relative;
            border: 2px solid rgba(76, 161, 175, 0.2);
        }

        .rental-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 60px rgba(76, 161, 175, 0.4);
        }

        /* Card Header */
        .card-header-custom {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid #f0f0f0;
        }

        .card-title-custom {
            font-size: 22px;
            font-weight: 700;
            color: #2c3e50;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .card-title-custom i {
            color: #4ca1af;
            font-size: 24px;
        }

        /* Status Badge */
        .badge-status {
            font-size: 14px;
            font-weight: 600;
            padding: 8px 16px;
            border-radius: 20px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .badge-pending {
            background: linear-gradient(135deg, #6c757d, #5a6268);
            color: #fff;
        }

        .badge-ongoing {
            background: linear-gradient(135deg, #ffc107, #ffb300);
            color: #000;
        }

        .badge-accepted {
            background: linear-gradient(135deg, #17a2b8, #138496);
            color: #fff;
        }

        .badge-completed {
            background: linear-gradient(135deg, #28a745, #218838);
            color: #fff;
        }

        .badge-returned {
            background: linear-gradient(135deg, #28a745, #218838);
            color: #fff;
        }

        .badge-cancelled {
            background: linear-gradient(135deg, #dc3545, #c82333);
            color: #fff;
        }

        .badge-status i {
            font-size: 10px;
        }

        /* Card Body */
        .card-body-custom {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 25px;
        }

        /* Card Section */
        .card-section {
            background: linear-gradient(135deg, #f8f9fa, #e9ecef);
            padding: 25px;
            border-radius: 15px;
            border: 2px solid #e0e0e0;
            transition: all 0.3s ease;
        }

        .card-section:hover {
            border-color: #4ca1af;
            box-shadow: 0 5px 15px rgba(76, 161, 175, 0.2);
        }

        .card-section h5 {
            font-weight: 700;
            margin-bottom: 20px;
            color: #2c3e50;
            font-size: 18px;
            display: flex;
            align-items: center;
            gap: 10px;
            padding-bottom: 15px;
            border-bottom: 2px solid #4ca1af;
        }

        .card-section h5 i {
            color: #4ca1af;
            font-size: 20px;
        }

        .card-section p {
            margin-bottom: 12px;
            font-size: 14px;
            color: #2c3e50;
            display: flex;
            align-items: flex-start;
            gap: 8px;
            line-height: 1.6;
        }

        .card-section p i {
            color: #4ca1af;
            margin-top: 3px;
            min-width: 16px;
        }

        .card-section p strong {
            font-weight: 600;
            color: #2c3e50;
        }

        /* Status Dropdown */
        .status-form {
            margin-top: 20px;
            padding-top: 20px;
            border-top: 2px dashed #dee2e6;
        }

        .status-form label {
            display: block;
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 10px;
            font-size: 14px;
        }

        .status-select {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 500;
            background: white;
            color: #2c3e50;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-bottom: 15px;
        }

        .status-select:focus {
            outline: none;
            border-color: #4ca1af;
            box-shadow: 0 0 0 4px rgba(76, 161, 175, 0.1);
        }

        .status-select:hover {
            border-color: #4ca1af;
        }

        /* Update Button */
        .btn-update-status {
            width: 100%;
            padding: 12px 20px;
            background: linear-gradient(135deg, #4ca1af, #2c3e50);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .btn-update-status:hover {
            background: linear-gradient(135deg, #3d8a97, #1a252f);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(76, 161, 175, 0.3);
        }

        .btn-update-status:active {
            transform: translateY(0);
        }

        .btn-update-status i {
            font-size: 16px;
        }

        /* Status locked message */
        .status-locked {
            background: linear-gradient(135deg, #e9ecef, #dee2e6);
            padding: 15px;
            border-radius: 10px;
            margin-top: 20px;
            border-left: 4px solid #28a745;
        }

        .status-locked p {
            margin: 0;
            color: #2c3e50;
            font-size: 13px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .status-locked i {
            color: #28a745;
        }

        /* Empty State */
        .empty-state {
            background: rgba(255, 255, 255, 0.97);
            backdrop-filter: blur(10px);
            padding: 80px 40px;
            border-radius: 20px;
            text-align: center;
            box-shadow: 0 15px 50px rgba(0, 0, 0, 0.25);
        }

        .empty-state i {
            font-size: 80px;
            color: #4ca1af;
            margin-bottom: 25px;
            display: block;
        }

        .empty-state p {
            color: #555;
            font-size: 20px;
            font-weight: 500;
        }

        /* Responsive Design */
        @media (max-width: 1200px) {
            .card-body-custom {
                grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            }
        }

        @media (max-width: 992px) {
            .main-content {
                padding: 140px 15px 60px;
            }

            .card-body-custom {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 768px) {
            .main-content {
                padding: 130px 15px 60px;
            }

            .page-header h1 {
                font-size: 32px;
            }

            .page-header p {
                font-size: 16px;
            }

            .rental-card {
                padding: 25px 20px;
            }

            .card-header-custom {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }

            .card-title-custom {
                font-size: 18px;
            }

            .card-section {
                padding: 20px;
            }

            .card-section h5 {
                font-size: 16px;
            }

            .card-section p {
                font-size: 13px;
            }
        }

        @media (max-width: 480px) {
            .main-content {
                padding: 120px 10px 50px;
            }

            .page-header h1 {
                font-size: 28px;
            }

            .page-header p {
                font-size: 14px;
            }

            .rental-card {
                padding: 20px 15px;
            }

            .card-title-custom {
                font-size: 16px;
            }

            .card-section {
                padding: 15px;
            }

            .empty-state {
                padding: 60px 20px;
            }

            .empty-state i {
                font-size: 60px;
            }

            .empty-state p {
                font-size: 18px;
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
                <h1><i class="fas fa-clipboard-list"></i>Manage Rentals</h1>
                <p>View and manage all your rental transactions</p>
            </div>

            <!-- Rental Cards -->
            <?php if (empty($rentals)): ?>
                <div class="empty-state">
                    <i class="fas fa-inbox"></i>
                    <p>No rental records available at the moment</p>
                </div>
            <?php else: ?>
                <?php foreach ($rentals as $rental): ?>
                    <div class="rental-card">
                        <!-- Card Header -->
                        <div class="card-header-custom">
                            <div class="card-title-custom">
                                <i class="fas fa-id-card"></i>
                                <span>Rental ID: <?= esc($rental['rental_id']); ?></span>
                            </div>
                            <span class="badge-status 
                                <?php
                                    // Handle empty status - treat as Pending
                                    $displayStatus = !empty($rental['rental_status']) ? $rental['rental_status'] : 'Pending';
                                    
                                    switch($displayStatus) {
                                        case 'Pending':
                                            echo 'badge-pending';
                                            break;
                                        case 'Ongoing':
                                            echo 'badge-ongoing';
                                            break;
                                        case 'Accepted':
                                            echo 'badge-accepted';
                                            break;
                                        case 'Completed':
                                        case 'Returned':
                                            echo 'badge-completed';
                                            break;
                                        case 'Cancelled':
                                            echo 'badge-cancelled';
                                            break;
                                        default:
                                            echo 'badge-pending';
                                    }
                                ?>">
                                <i class="fas fa-circle"></i>
                                <?= esc($displayStatus); ?>
                            </span>
                        </div>

                        <!-- Card Body -->
                        <div class="card-body-custom">
                            <!-- Tourist Info Section -->
                            <div class="card-section">
                                <h5>
                                    <i class="fas fa-user"></i>
                                    <span>Tourist Information</span>
                                </h5>
                                <p>
                                    <i class="fas fa-user-tag"></i>
                                    <span><strong>Full Name:</strong> <?= esc($rental['full_name']); ?></span>
                                </p>
                                <p>
                                    <i class="fas fa-user-circle"></i>
                                    <span><strong>Username:</strong> <?= esc($rental['username']); ?></span>
                                </p>
                                <p>
                                    <i class="fas fa-envelope"></i>
                                    <span><strong>Email:</strong> <?= esc($rental['email']); ?></span>
                                </p>
                                <p>
                                    <i class="fas fa-phone"></i>
                                    <span><strong>Contact:</strong> <?= esc($rental['contact_number']); ?></span>
                                </p>
                            </div>

                            <!-- Motor Info Section -->
                            <div class="card-section">
                                <h5>
                                    <i class="fas fa-motorcycle"></i>
                                    <span>Motor Information</span>
                                </h5>
                                <p>
                                    <i class="fas fa-list"></i>
                                    <span><strong>Motor Type:</strong> <?= esc($rental['motor_type']); ?></span>
                                </p>
                                <p>
                                    <i class="fas fa-money-bill-wave"></i>
                                    <span><strong>Price per Day:</strong> ₱<?= esc($rental['price']); ?></span>
                                </p>
                            </div>

                            <!-- Rental Details Section -->
                            <div class="card-section">
                                <h5>
                                    <i class="fas fa-calendar-alt"></i>
                                    <span>Rental Details</span>
                                </h5>
                                <p>
                                    <i class="fas fa-hotel"></i>
                                    <span><strong>Place Stayed:</strong> <?= esc($rental['place_stayed']); ?></span>
                                </p>
                                <p>
                                    <i class="fas fa-map-marker-alt"></i>
                                    <span><strong>Pickup Location:</strong> <?= esc($rental['pickup_location']); ?></span>
                                </p>
                                <p>
                                    <i class="fas fa-calendar-day"></i>
                                    <span><strong>Rental Date:</strong> <?= esc($rental['rental_date']); ?></span>
                                </p>
                                <p>
                                    <i class="fas fa-calendar-check"></i>
                                    <span><strong>Return Date:</strong> <?= esc($rental['return_date']); ?></span>
                                </p>
                                <p>
                                    <i class="fas fa-clock"></i>
                                    <span><strong>Total Days:</strong> <?= esc($rental['rental_days']); ?></span>
                                </p>
                                <p>
                                    <i class="fas fa-cogs"></i>
                                    <span><strong>Quantity:</strong> <?= esc($rental['quantity']); ?></span>
                                </p>
                                <p>
                                    <i class="fas fa-dollar-sign"></i>
                                    <span><strong>Total Amount:</strong> ₱<?= esc($rental['total_amount']); ?></span>
                                </p>

                                <!-- Status Update Form - Show for statuses that can still be updated -->
                                <?php 
                                    // Handle empty or null status - treat as 'Pending'
                                    $currentStatus = !empty($rental['rental_status']) ? $rental['rental_status'] : 'Pending';
                                    
                                    // Can update if status is Pending, Ongoing, or Accepted
                                    $canUpdate = in_array($currentStatus, ['Pending', 'Ongoing', 'Accepted']);
                                ?>
                                
                                <?php if ($canUpdate): ?>
                                    <div class="status-form">
                                        <form method="post" action="<?= base_url('owner/update_status/'.$rental['rental_id']); ?>" id="status-form-<?= $rental['rental_id']; ?>">
                                            <?= csrf_field() ?>
                                            <label for="status-<?= $rental['rental_id']; ?>">
                                                <i class="fas fa-edit"></i> Update Rental Status
                                            </label>
                                            <select name="rental_status" 
                                                    id="status-<?= $rental['rental_id']; ?>"
                                                    class="status-select"
                                                    data-original-value="<?= esc($currentStatus); ?>">
                                                
                                                <?php if ($currentStatus === 'Pending'): ?>
                                                    <option value="Pending" selected>Pending</option>
                                                    <option value="Ongoing">Ongoing</option>
                                                    <option value="Accepted">Accepted</option>
                                                    <option value="Cancelled">Cancelled</option>
                                                
                                                <?php elseif ($currentStatus === 'Ongoing'): ?>
                                                    <option value="Ongoing" selected>Ongoing</option>
                                                    <option value="Accepted">Accepted</option>
                                                    <option value="Cancelled">Cancelled</option>
                                                
                                                <?php elseif ($currentStatus === 'Accepted'): ?>
                                                    <option value="Accepted" selected>Accepted</option>
                                                    <option value="Completed">Completed</option>
                                                    <option value="Returned">Returned</option>
                                                    <option value="Cancelled">Cancelled</option>
                                                <?php endif; ?>
                                            </select>
                                            
                                            <button type="button" class="btn-update-status" onclick="confirmStatusChange(<?= $rental['rental_id']; ?>)">
                                                <i class="fas fa-save"></i>
                                                <span>Update Status</span>
                                            </button>
                                        </form>
                                    </div>
                                <?php else: ?>
                                    <!-- Status is locked (Completed, Returned, or Cancelled) -->
                                    <div class="status-locked">
                                        <p>
                                            <i class="fas fa-lock"></i>
                                            <span><strong>Status Final:</strong> This rental has been <?= strtolower(esc($currentStatus)); ?> and cannot be modified.</span>
                                        </p>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <!-- Include Footer Section -->
    <?= $this->include('layout/footer') ?>

    <!-- Bootstrap JS -->
    <script src="<?= base_url('public/assets/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
    
    <script>
        function confirmStatusChange(rentalId) {
            const form = document.getElementById('status-form-' + rentalId);
            const selectElement = document.getElementById('status-' + rentalId);
            const newStatus = selectElement.value;
            const originalValue = selectElement.getAttribute('data-original-value');
            
            // If status hasn't changed, do nothing
            if (newStatus === originalValue) {
                alert('Please select a different status to update.');
                return false;
            }
            
            let message = '';
            
            switch(newStatus) {
                case 'Accepted':
                    message = 'Are you sure you want to accept this rental? The tourist will be notified.';
                    break;
                case 'Completed':
                    message = 'Mark this rental as completed? This action cannot be undone.';
                    break;
                case 'Returned':
                    message = 'Confirm that the motor has been returned? This will finalize the rental.';
                    break;
                case 'Cancelled':
                    message = 'Are you sure you want to cancel this rental? This action cannot be undone.';
                    break;
                case 'Ongoing':
                    message = 'Change status to Ongoing? This will notify the tourist.';
                    break;
                default:
                    message = 'Are you sure you want to update this status?';
            }
            
            if (confirm(message)) {
                form.submit();
            } else {
                // Reset to original value
                selectElement.value = originalValue;
            }
        }
    </script>
</body>
</html>