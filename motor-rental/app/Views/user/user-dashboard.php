<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard - Camiguin Motor Rental</title>
    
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

        /* Main content wrapper to push footer down */
        .main-content {
            flex: 1;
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

        /* DASHBOARD WRAPPER */
        .dashboard-wrapper {
            position: relative;
            z-index: 1;
            padding-top: 150px;
            padding-bottom: 80px;
            flex: 1;
        }

        .dashboard-header {
            text-align: center;
            margin-bottom: 50px;
            animation: fadeInDown 0.8s ease;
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

        .dashboard-header h1 {
            color: white;
            font-size: 42px;
            font-weight: 700;
            margin-bottom: 10px;
            text-shadow: 2px 2px 20px rgba(0, 0, 0, 0.2);
        }

        .dashboard-header p {
            color: rgba(255, 255, 255, 0.9);
            font-size: 18px;
            font-weight: 300;
        }

        /* DASHBOARD CARDS */
        .dashboard {
            width: 90%;
            max-width: 1200px;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 30px;
            padding: 0 30px;
            margin: 0 auto;
        }

        .card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.15);
            padding: 45px 30px;
            text-align: center;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            position: relative;
            overflow: hidden;
            animation: fadeInUp 0.8s ease backwards;
            border: none;
        }

        .card:nth-child(1) { animation-delay: 0.1s; }
        .card:nth-child(2) { animation-delay: 0.2s; }
        .card:nth-child(3) { animation-delay: 0.3s; }
        .card:nth-child(4) { animation-delay: 0.4s; }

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

        .card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: linear-gradient(90deg, #2c3e50 0%, #4ca1af 100%);
            transform: scaleX(0);
            transition: transform 0.4s ease;
        }

        .card:hover::before {
            transform: scaleX(1);
        }

        .card:hover {
            transform: translateY(-15px) scale(1.02);
            box-shadow: 0 20px 60px rgba(76, 161, 175, 0.4);
        }

        .card-icon {
            width: 70px;
            height: 70px;
            margin: 0 auto 20px;
            background: linear-gradient(135deg, #2c3e50 0%, #4ca1af 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 32px;
            transition: transform 0.4s ease;
            color: white;
        }

        .card:hover .card-icon {
            transform: rotate(360deg) scale(1.1);
        }

        .card h3 {
            font-size: 24px;
            color: #2c3e50;
            margin-bottom: 15px;
            font-weight: 600;
        }

        .card p {
            color: #666;
            font-size: 15px;
            margin-bottom: 25px;
            line-height: 1.6;
        }

        .card a {
            text-decoration: none;
            display: inline-block;
            padding: 14px 35px;
            background: linear-gradient(135deg, #2c3e50 0%, #4ca1af 100%);
            color: #fff;
            border-radius: 50px;
            transition: all 0.3s ease;
            font-weight: 500;
            font-size: 15px;
            box-shadow: 0 5px 15px rgba(76, 161, 175, 0.3);
            position: relative;
            overflow: hidden;
        }

        .card a::before {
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

        .card a:hover::before {
            width: 300px;
            height: 300px;
        }

        .card a:hover {
            transform: scale(1.05);
            box-shadow: 0 8px 25px rgba(76, 161, 175, 0.5);
        }

        .card a span {
            position: relative;
            z-index: 1;
        }

        /* Special styling for logout card */
        .card.logout-card .card-icon {
            background: linear-gradient(135deg, #e74c3c 0%, #c0392b 100%);
        }

        .card.logout-card a {
            background: linear-gradient(135deg, #e74c3c 0%, #c0392b 100%);
            box-shadow: 0 5px 15px rgba(231, 76, 60, 0.3);
        }

        .card.logout-card a:hover {
            box-shadow: 0 8px 25px rgba(231, 76, 60, 0.5);
        }

        /* Responsive Design */
        @media (max-width: 992px) {
            .dashboard {
                grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
                gap: 25px;
            }

            .dashboard-header h1 {
                font-size: 36px;
            }

            .dashboard-wrapper {
                padding-top: 140px;
            }
        }

        @media (max-width: 768px) {
            .dashboard-wrapper {
                padding-top: 130px;
                padding-bottom: 60px;
            }

            .dashboard-header {
                margin-bottom: 40px;
            }

            .dashboard-header h1 {
                font-size: 32px;
            }

            .dashboard-header p {
                font-size: 16px;
            }

            .dashboard {
                grid-template-columns: 1fr;
                gap: 20px;
                padding: 0 20px;
                max-width: 500px;
            }

            .card {
                padding: 35px 25px;
            }

            .card h3 {
                font-size: 22px;
            }

            .card p {
                font-size: 14px;
            }

            .card-icon {
                width: 60px;
                height: 60px;
                font-size: 28px;
            }

            .card a {
                padding: 12px 30px;
                font-size: 14px;
            }
        }

        @media (max-width: 480px) {
            .dashboard-wrapper {
                padding-top: 120px;
            }

            .dashboard-header h1 {
                font-size: 28px;
            }

            .dashboard-header p {
                font-size: 14px;
            }

            .dashboard {
                padding: 0 15px;
            }

            .card {
                padding: 30px 20px;
            }

            .card h3 {
                font-size: 20px;
            }

            .card p {
                font-size: 13px;
                margin-bottom: 20px;
            }

            .card-icon {
                width: 55px;
                height: 55px;
                font-size: 26px;
                margin-bottom: 15px;
            }

            .card a {
                padding: 12px 28px;
                font-size: 13px;
            }
        }
    </style>
</head>
<body>
    <!-- Include Header Section -->
    <?= $this->include('layout/user-header') ?>

    <!-- DASHBOARD WRAPPER -->
    <div class="dashboard-wrapper">
        <div class="dashboard-header">
            <h1>Your Dashboard</h1>
            <p>Manage your motor rental business with ease</p>
        </div>

        <!-- DASHBOARD CARDS -->
        <div class="dashboard">
            <div class="card">
                <div class="card-icon">
                    <i class="fas fa-building"></i>
                </div>
                <h3>Add Business</h3>
                <p>Register your motor rental business and start offering services to customers.</p>
                <a href="<?= base_url('owner/add-business') ?>">
                    <span>Open</span>
                </a>
            </div>

            <div class="card">
                <div class="card-icon">
                    <i class="fas fa-cog"></i>
                </div>
                <h3>Manage Business</h3>
                <p>Update business details, edit information, and track performance metrics.</p>
                <a href="<?= base_url('owner/manage-business') ?>">
                    <span>Open</span>
                </a>
            </div>

            <div class="card">
                <div class="card-icon">
                    <i class="fas fa-chart-line"></i>
                </div>
                <h3>Manage Rentals</h3>
                <p>View and manage all current and past rental transactions seamlessly.</p>
                <a href="<?= base_url('/manage-rentals') ?>">
                    <span>Open</span>
                </a>
            </div>

            <div class="card logout-card">
                <div class="card-icon">
                    <i class="fas fa-sign-out-alt"></i>
                </div>
                <h3>Logout</h3>
                <p>Sign out from your account securely and end your session.</p>
                <a href="<?= base_url('/logout') ?>">
                    <span>Logout</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Include Footer Section -->
    <?= $this->include('layout/footer') ?>

    <!-- Bootstrap JS (Optional - if needed) -->
    <script src="<?= base_url('public/assets/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
</body>
</html>