<?= $this->include('layout/home-header'); ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Services - Camiguin Motor Rental</title>
    
    <!-- Local Bootstrap & FontAwesome -->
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
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: #f8f9fa;
            min-height: 100vh;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 60px 20px;
        }

        /* Header Section */
        .page-header {
            text-align: center;
            margin-bottom: 60px;
            animation: fadeInDown 0.8s ease-out;
        }

        @keyframes fadeInDown {
            from {
                opacity: 0;
                transform: translateY(-30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .header-icon {
            width: 100px;
            height: 100px;
            background: linear-gradient(135deg, #2c3e50, #4ca1af);
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 25px;
            box-shadow: 0 15px 40px rgba(44, 62, 80, 0.3);
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }

        .header-icon i {
            font-size: 45px;
            color: white;
        }

        .page-title {
            font-size: 48px;
            font-weight: 700;
            background: linear-gradient(135deg, #2c3e50, #4ca1af);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 15px;
        }

        .page-subtitle {
            font-size: 18px;
            color: #666;
            max-width: 800px;
            margin: 0 auto;
            line-height: 1.6;
        }

        /* Services Grid */
        .services-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 30px;
            margin-top: 50px;
        }

        .service-card {
            background: white;
            border-radius: 20px;
            padding: 35px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
            transition: all 0.4s ease;
            position: relative;
            overflow: hidden;
            animation: fadeInUp 0.6s ease-out backwards;
        }

        .service-card:nth-child(1) { animation-delay: 0.1s; }
        .service-card:nth-child(2) { animation-delay: 0.2s; }
        .service-card:nth-child(3) { animation-delay: 0.3s; }
        .service-card:nth-child(4) { animation-delay: 0.4s; }
        .service-card:nth-child(5) { animation-delay: 0.5s; }
        .service-card:nth-child(6) { animation-delay: 0.6s; }
        .service-card:nth-child(7) { animation-delay: 0.7s; }
        .service-card:nth-child(8) { animation-delay: 0.8s; }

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

        .service-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: linear-gradient(90deg, #2c3e50, #4ca1af);
            transform: scaleX(0);
            transition: transform 0.4s ease;
        }

        .service-card:hover::before {
            transform: scaleX(1);
        }

        .service-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 60px rgba(44, 62, 80, 0.2);
        }

        .service-icon {
            width: 70px;
            height: 70px;
            background: linear-gradient(135deg, #2c3e50, #4ca1af);
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 20px;
            box-shadow: 0 8px 20px rgba(44, 62, 80, 0.3);
            transition: all 0.3s ease;
        }

        .service-card:hover .service-icon {
            transform: rotateY(360deg);
        }

        .service-icon i {
            font-size: 32px;
            color: white;
        }

        .service-number {
            position: absolute;
            top: 20px;
            right: 20px;
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, #2c3e50, #4ca1af);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            color: white;
            font-size: 18px;
            box-shadow: 0 4px 15px rgba(44, 62, 80, 0.3);
        }

        .service-title {
            font-size: 22px;
            font-weight: 700;
            color: #1a1a1a;
            margin-bottom: 15px;
            line-height: 1.3;
        }

        .service-description {
            color: #666;
            font-size: 15px;
            line-height: 1.7;
            margin-bottom: 20px;
        }

        .service-features {
            list-style: none;
            padding: 0;
        }

        .service-features li {
            padding: 8px 0;
            color: #555;
            font-size: 14px;
            display: flex;
            align-items: flex-start;
            gap: 10px;
        }

        .service-features li::before {
            content: '✓';
            color: #4ca1af;
            font-weight: 700;
            font-size: 16px;
            flex-shrink: 0;
        }

        /* CTA Section */
        .cta-section {
            margin-top: 80px;
            text-align: center;
            background: white;
            padding: 50px;
            border-radius: 25px;
            box-shadow: 0 15px 50px rgba(0, 0, 0, 0.1);
            animation: fadeIn 1s ease-out;
            position: relative;
            overflow: hidden;
        }

        .cta-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: linear-gradient(90deg, #2c3e50, #4ca1af);
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        .cta-title {
            font-size: 32px;
            font-weight: 700;
            background: linear-gradient(135deg, #2c3e50, #4ca1af);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 15px;
        }

        .cta-description {
            color: #666;
            font-size: 16px;
            margin-bottom: 30px;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
        }

        .cta-buttons {
            display: flex;
            gap: 15px;
            justify-content: center;
            flex-wrap: wrap;
        }

        .btn {
            padding: 15px 35px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 16px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
        }

        .btn-primary {
            background: linear-gradient(135deg, #2c3e50, #4ca1af);
            color: white;
            box-shadow: 0 8px 25px rgba(44, 62, 80, 0.3);
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 35px rgba(44, 62, 80, 0.4);
            color: white;
        }

        .btn-secondary {
            background: white;
            color: #2c3e50;
            border: 2px solid #2c3e50;
        }

        .btn-secondary:hover {
            background: #2c3e50;
            color: white;
            transform: translateY(-3px);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .page-title {
                font-size: 36px;
            }

            .page-subtitle {
                font-size: 16px;
            }

            .services-grid {
                grid-template-columns: 1fr;
                gap: 25px;
            }

            .service-card {
                padding: 25px;
            }

            .cta-section {
                padding: 35px 25px;
            }

            .cta-title {
                font-size: 26px;
            }

            .cta-buttons {
                flex-direction: column;
            }

            .btn {
                width: 100%;
                justify-content: center;
            }
        }

        @media (max-width: 480px) {
            .page-title {
                font-size: 28px;
            }

            .service-title {
                font-size: 20px;
            }

            .header-icon {
                width: 80px;
                height: 80px;
            }

            .header-icon i {
                font-size: 35px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="page-header">
            <div class="header-icon">
                <i class="fas fa-concierge-bell"></i>
            </div>
            <h1 class="page-title">Our Services</h1>
            <p class="page-subtitle">
                Our Motor Rental System for Camiguin Island offers a wide range of digital services designed to benefit tourists, motor rental business owners, and system administrators. These services ensure a smooth, organized, and secure rental experience for all users of the platform.
            </p>
        </div>

        <!-- Services Grid -->
        <div class="services-grid">
            <!-- Service 1 -->
            <div class="service-card">
                <div class="service-number">1</div>
                <div class="service-icon">
                    <i class="fas fa-list-alt"></i>
                </div>
                <h3 class="service-title">Online Motor Rental Listing</h3>
                <p class="service-description">
                    Registered business owners can upload and manage their available motorcycles through their accounts.
                </p>
                <ul class="service-features">
                    <li>Motor details (brand, type, plate number)</li>
                    <li>Rental price (per hour/day)</li>
                    <li>Availability status</li>
                    <li>Business information</li>
                </ul>
            </div>

            <!-- Service 2 -->
            <div class="service-card">
                <div class="service-number">2</div>
                <div class="service-icon">
                    <i class="fas fa-search"></i>
                </div>
                <h3 class="service-title">Tourist Browsing & Booking Service</h3>
                <p class="service-description">
                    Tourists and customers can easily find and book their perfect ride.
                </p>
                <ul class="service-features">
                    <li>Browse available motor rentals</li>
                    <li>Compare prices from different business owners</li>
                    <li>View motor details and rental terms</li>
                    <li>Choose and rent a motor through the system</li>
                </ul>
            </div>

            <!-- Service 3 -->
            <div class="service-card">
                <div class="service-number">3</div>
                <div class="service-icon">
                    <i class="fas fa-user-circle"></i>
                </div>
                <h3 class="service-title">User Account Registration & Management</h3>
                <p class="service-description">
                    Secure registration for three main users with complete profile management.
                </p>
                <ul class="service-features">
                    <li>Business Owners – manage rentals and bookings</li>
                    <li>Tourists/Customers – book motor rentals</li>
                    <li>Administrator – manages the entire system</li>
                    <li>Update profile and track transaction history</li>
                </ul>
            </div>

            <!-- Service 4 -->
            <div class="service-card">
                <div class="service-number">4</div>
                <div class="service-icon">
                    <i class="fas fa-calendar-check"></i>
                </div>
                <h3 class="service-title">Online Booking & Reservation Management</h3>
                <p class="service-description">
                    Advanced reservation system to ensure organized transactions.
                </p>
                <ul class="service-features">
                    <li>Reserve motors in advance</li>
                    <li>View incoming booking requests</li>
                    <li>Accept or decline reservations</li>
                    <li>Update motor availability</li>
                    <li>Monitor rental status</li>
                </ul>
            </div>

            <!-- Service 5 -->
            <div class="service-card">
                <div class="service-number">5</div>
                <div class="service-icon">
                    <i class="fas fa-file-invoice-dollar"></i>
                </div>
                <h3 class="service-title">Transaction & Rental Records</h3>
                <p class="service-description">
                    All rental transactions are automatically recorded in the system.
                </p>
                <ul class="service-features">
                    <li>Customer details tracking</li>
                    <li>Rental duration records</li>
                    <li>Motor information logging</li>
                    <li>Payment status monitoring</li>
                </ul>
            </div>

            <!-- Service 6 -->
            <div class="service-card">
                <div class="service-number">6</div>
                <div class="service-icon">
                    <i class="fas fa-bullhorn"></i>
                </div>
                <h3 class="service-title">Business Promotion & Visibility</h3>
                <p class="service-description">
                    Help local motor rental businesses gain online exposure and reach more tourists.
                </p>
                <ul class="service-features">
                    <li>Showcase services to tourists before arrival</li>
                    <li>Increase customer reach</li>
                    <li>Support growth of local tourism businesses</li>
                    <li>Build online presence</li>
                </ul>
            </div>

            <!-- Service 7 -->
            <div class="service-card">
                <div class="service-number">7</div>
                <div class="service-icon">
                    <i class="fas fa-shield-alt"></i>
                </div>
                <h3 class="service-title">Admin Monitoring & Management</h3>
                <p class="service-description">
                    Comprehensive system administration for quality assurance.
                </p>
                <ul class="service-features">
                    <li>Monitor all registered users</li>
                    <li>Verify business owner accounts</li>
                    <li>Manage rental listings</li>
                    <li>View system transactions</li>
                    <li>Ensure platform security and proper use</li>
                </ul>
            </div>

            <!-- Service 8 -->
            <div class="service-card">
                <div class="service-number">8</div>
                <div class="service-icon">
                    <i class="fas fa-lock"></i>
                </div>
                <h3 class="service-title">Secure & User-Friendly System</h3>
                <p class="service-description">
                    Built with security and user experience as top priorities.
                </p>
                <ul class="service-features">
                    <li>Secure login and account verification</li>
                    <li>Organized data management</li>
                    <li>Easy-to-use interface</li>
                    <li>Fast booking and browsing features</li>
                </ul>
            </div>
        </div>

        <!-- CTA Section -->
        <div class="cta-section">
            <h2 class="cta-title">Ready to Start Your Adventure?</h2>
            <p class="cta-description">
                Join thousands of satisfied tourists and business owners using our platform to make motor rentals in Camiguin Island easier, safer, and more convenient.
            </p>
            <div class="cta-buttons">
                <a href="<?= base_url('register') ?>" class="btn btn-primary">
                    <i class="fas fa-user-plus"></i>
                    Register Now
                </a>
                <a href="<?= base_url('browse-motors') ?>" class="btn btn-secondary">
                    <i class="fas fa-motorcycle"></i>
                    Browse Motors
                </a>
            </div>
        </div>
    </div>
        <!-- Include Footer -->
    <?= $this->include('layout/footer') ?>


    <script src="<?= base_url('public/assets/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
</body>
</html>