<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - Camiguin Motor Rental System</title>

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
            background: linear-gradient(135deg, #f5f7fa 0%, #e8f0f5 100%);
            display: flex;
            flex-direction: column;
        }

        /* Header/Navbar spacing */
        .content-wrapper {
            flex: 1;
            padding-top: 100px;
            padding-bottom: 60px;
        }

        .container-about {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        /* Hero Section */
        .hero-section {
            background: linear-gradient(135deg, #2c3e50, #4ca1af);
            color: white;
            padding: 80px 20px;
            border-radius: 25px;
            margin-bottom: 50px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
            position: relative;
            overflow: hidden;
            animation: fadeInUp 0.8s ease;
        }

        .hero-section::before {
            content: '';
            position: absolute;
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
            top: -200px;
            right: -200px;
            animation: float 20s infinite ease-in-out;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0) rotate(0deg); }
            50% { transform: translateY(-30px) rotate(5deg); }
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

        .hero-content {
            text-align: center;
            position: relative;
            z-index: 1;
        }

        .hero-icon {
            font-size: 80px;
            margin-bottom: 20px;
            animation: bounce 2s infinite;
        }

        @keyframes bounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-15px); }
        }

        .hero-title {
            font-size: clamp(2rem, 5vw, 3.5rem);
            font-weight: 700;
            margin-bottom: 15px;
            text-shadow: 2px 2px 10px rgba(0, 0, 0, 0.2);
        }

        .hero-subtitle {
            font-size: clamp(1rem, 2.5vw, 1.3rem);
            font-weight: 300;
            opacity: 0.95;
        }

        /* Content Cards */
        .content-section {
            background: white;
            border-radius: 20px;
            padding: 40px;
            margin-bottom: 30px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
            animation: fadeInUp 0.8s ease;
            animation-fill-mode: both;
        }

        .content-section:nth-child(2) { animation-delay: 0.1s; }
        .content-section:nth-child(3) { animation-delay: 0.2s; }
        .content-section:nth-child(4) { animation-delay: 0.3s; }

        .content-section:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 50px rgba(0, 0, 0, 0.12);
        }

        .section-header {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 25px;
            padding-bottom: 20px;
            border-bottom: 3px solid #4ca1af;
        }

        .section-icon {
            font-size: 40px;
            color: #4ca1af;
        }

        .section-title {
            font-size: clamp(1.5rem, 3vw, 2rem);
            font-weight: 700;
            color: #2c3e50;
        }

        .section-content {
            color: #555;
            font-size: 16px;
            line-height: 1.8;
            text-align: justify;
        }

        /* Features Grid */
        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 25px;
            margin-top: 30px;
        }

        .feature-card {
            background: linear-gradient(135deg, #f8f9fa, #e9ecef);
            padding: 30px;
            border-radius: 15px;
            border: 2px solid #e0e0e0;
            transition: all 0.3s ease;
            text-align: center;
        }

        .feature-card:hover {
            border-color: #4ca1af;
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(76, 161, 175, 0.2);
        }

        .feature-icon {
            font-size: 50px;
            color: #4ca1af;
            margin-bottom: 15px;
        }

        .feature-title {
            font-size: 1.2rem;
            font-weight: 700;
            color: #2c3e50;
            margin-bottom: 10px;
        }

        .feature-description {
            color: #666;
            font-size: 14px;
            line-height: 1.6;
        }

        /* Vision Section */
        .vision-section {
            background: linear-gradient(135deg, #4ca1af, #2c3e50);
            color: white;
            padding: 50px 40px;
            border-radius: 20px;
            text-align: center;
            box-shadow: 0 15px 50px rgba(0, 0, 0, 0.15);
            margin-bottom: 30px;
        }

        .vision-icon {
            font-size: 60px;
            margin-bottom: 20px;
        }

        .vision-title {
            font-size: clamp(1.8rem, 4vw, 2.5rem);
            font-weight: 700;
            margin-bottom: 20px;
        }

        .vision-text {
            font-size: 1.1rem;
            line-height: 1.8;
            opacity: 0.95;
        }

        /* Stats Section */
        .stats-section {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin: 40px 0;
        }

        .stat-card {
            background: white;
            padding: 30px;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.12);
        }

        .stat-icon {
            font-size: 40px;
            color: #4ca1af;
            margin-bottom: 10px;
        }

        .stat-number {
            font-size: 2.5rem;
            font-weight: 700;
            color: #2c3e50;
            margin-bottom: 5px;
        }

        .stat-label {
            color: #666;
            font-size: 14px;
            font-weight: 500;
        }

        /* CTA Section */
        .cta-section {
            background: linear-gradient(135deg, #28a745, #20c997);
            color: white;
            padding: 50px 40px;
            border-radius: 20px;
            text-align: center;
            margin-top: 50px;
        }

        .cta-title {
            font-size: clamp(1.5rem, 3vw, 2rem);
            font-weight: 700;
            margin-bottom: 20px;
        }

        .cta-text {
            font-size: 1.1rem;
            margin-bottom: 30px;
            opacity: 0.95;
        }

        .cta-buttons {
            display: flex;
            gap: 15px;
            justify-content: center;
            flex-wrap: wrap;
        }

        .btn-cta {
            padding: 15px 40px;
            border-radius: 30px;
            font-weight: 600;
            font-size: 16px;
            border: none;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
        }

        .btn-primary-cta {
            background: white;
            color: #28a745;
        }

        .btn-primary-cta:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(255, 255, 255, 0.3);
        }

        .btn-secondary-cta {
            background: transparent;
            color: white;
            border: 2px solid white;
        }

        .btn-secondary-cta:hover {
            background: white;
            color: #28a745;
            transform: translateY(-3px);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .content-wrapper {
                padding-top: 80px;
            }

            .hero-section {
                padding: 50px 20px;
            }

            .content-section {
                padding: 25px 20px;
            }

            .section-header {
                flex-direction: column;
                text-align: center;
            }

            .features-grid {
                grid-template-columns: 1fr;
            }

            .stats-section {
                grid-template-columns: repeat(2, 1fr);
            }

            .cta-buttons {
                flex-direction: column;
            }

            .btn-cta {
                width: 100%;
                justify-content: center;
            }
        }

        @media (max-width: 480px) {
            .stats-section {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <!-- Include Header -->
    <?= $this->include('layout/home-header') ?>

    <div class="content-wrapper">
        <div class="container-about">
            <!-- Hero Section -->
            <div class="hero-section">
                <div class="hero-content">
                    <div class="hero-icon">
                        <i class="fas fa-motorcycle"></i>
                    </div>
                    <h1 class="hero-title">About Us</h1>
                    <p class="hero-subtitle">Connecting Motor Rental Businesses and Tourists in Camiguin Island</p>
                </div>
            </div>

            <!-- What We Are Section -->
            <div class="content-section">
                <div class="section-header">
                    <div class="section-icon">
                        <i class="fas fa-info-circle"></i>
                    </div>
                    <h2 class="section-title">What We Are</h2>
                </div>
                <div class="section-content">
                    <p>Our Motor Rental System for Camiguin Island is a digital platform designed to connect motor rental business owners and tourists in one convenient and easy-to-use system. The purpose of this platform is to simplify the process of listing, searching, and renting motorcycles, making transportation in Camiguin more accessible, organized, and efficient for everyone.</p>
                </div>
            </div>

            <!-- For Business Owners Section -->
            <div class="content-section">
                <div class="section-header">
                    <div class="section-icon">
                        <i class="fas fa-store"></i>
                    </div>
                    <h2 class="section-title">For Business Owners</h2>
                </div>
                <div class="section-content">
                    <p>The system allows registered motor rental business owners to create their own accounts where they can display their available motorcycles, prices, rental terms, and business information. Through this feature, business owners can promote their services online, manage their rental units, monitor bookings, and reach more customers without relying only on walk-in clients.</p>
                </div>

                <div class="features-grid">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-laptop"></i>
                        </div>
                        <div class="feature-title">Online Presence</div>
                        <div class="feature-description">Showcase your motor rental business to a wider online audience</div>
                    </div>
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-tasks"></i>
                        </div>
                        <div class="feature-title">Manage Rentals</div>
                        <div class="feature-description">Easily manage your rental units and bookings in one place</div>
                    </div>
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <div class="feature-title">Grow Your Business</div>
                        <div class="feature-description">Reach more customers and increase your revenue</div>
                    </div>
                </div>
            </div>

            <!-- For Tourists Section -->
            <div class="content-section">
                <div class="section-header">
                    <div class="section-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <h2 class="section-title">For Tourists & Customers</h2>
                </div>
                <div class="section-content">
                    <p>For tourists and customers, the system provides a simple way to browse available motor rentals, compare prices, view rental details, and choose the most suitable unit based on their needs. Instead of going from place to place to look for a rental, tourists can easily find trusted rental options through the system, saving time and effort while ensuring a smooth and convenient experience.</p>
                </div>

                <div class="features-grid">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-search"></i>
                        </div>
                        <div class="feature-title">Easy Search</div>
                        <div class="feature-description">Find available motor rentals quickly and conveniently</div>
                    </div>
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-balance-scale"></i>
                        </div>
                        <div class="feature-title">Compare Options</div>
                        <div class="feature-description">Compare prices and rental terms to find the best deal</div>
                    </div>
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div class="feature-title">Save Time</div>
                        <div class="feature-description">Book your rental online without visiting multiple locations</div>
                    </div>
                </div>
            </div>

            <!-- Supporting Tourism Section -->
            <div class="content-section">
                <div class="section-header">
                    <div class="section-icon">
                        <i class="fas fa-handshake"></i>
                    </div>
                    <h2 class="section-title">Supporting Tourism in Camiguin</h2>
                </div>
                <div class="section-content">
                    <p>This platform supports the growing tourism industry in Camiguin by providing reliable digital access to transportation services. It also helps local entrepreneurs expand their businesses by giving them an online presence where they can showcase their services to a wider audience. By connecting renters and business owners in one system, the platform promotes transparency, convenience, and trust between both parties.</p>
                </div>
            </div>

            <!-- System Goals Section -->
            <div class="content-section">
                <div class="section-header">
                    <div class="section-icon">
                        <i class="fas fa-bullseye"></i>
                    </div>
                    <h2 class="section-title">Our Goals</h2>
                </div>
                <div class="section-content">
                    <p>The system is built with the goals of efficiency, security, and user satisfaction. It includes features for account registration, motor listing, booking transactions, and record management to ensure that all rentals are properly documented. Both business owners and customers benefit from faster transactions, clear information, and a more organized rental process.</p>
                </div>

                <div class="stats-section">
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <div class="stat-label">Secure</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-bolt"></i>
                        </div>
                        <div class="stat-label">Efficient</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-user-check"></i>
                        </div>
                        <div class="stat-label">User-Friendly</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <div class="stat-label">Reliable</div>
                    </div>
                </div>
            </div>

            <!-- Vision Section -->
            <div class="vision-section">
                <div class="vision-icon">
                    <i class="fas fa-eye"></i>
                </div>
                <h2 class="vision-title">Our Vision</h2>
                <p class="vision-text">
                    Our vision is to make this Motor Rental System the central online hub for motor rentals in Camiguin Island, supporting digital transformation in the local tourism industry. Through innovation, accessibility, and user-friendly design, the system aims to enhance the overall travel experience of tourists while empowering local motor rental businesses to grow and succeed.
                </p>
            </div>

            <!-- Call to Action -->
            <div class="cta-section">
                <h2 class="cta-title">Ready to Get Started?</h2>
                <p class="cta-text">Join our platform today and experience the convenience of digital motor rentals in Camiguin!</p>
                <div class="cta-buttons">
                    <a href="<?= base_url('register') ?>" class="btn-cta btn-primary-cta">
                        <i class="fas fa-user-plus"></i>
                        Register Now
                    </a>
                    <a href="<?= base_url('motors') ?>" class="btn-cta btn-secondary-cta">
                        <i class="fas fa-motorcycle"></i>
                        Browse Motors
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Include Footer -->
    <?= $this->include('layout/footer') ?>

    <!-- Bootstrap JS -->
    <script src="<?= base_url('public/assets/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
</body>
</html>