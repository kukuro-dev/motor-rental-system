<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Camiguin Motor Rental</title>

    <link href="<?= base_url('public/assets/bootstrap/css/bootstrap.min.css') ?>" rel="stylesheet">
    <link href="<?= base_url('public/assets/fontawesome/css/all.min.css') ?>" rel="stylesheet">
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
            padding-top: 85px;
        }

        /* ========== HEADER ========== */
        header {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            z-index: 9999;
            background: linear-gradient(135deg, #2c3e50, #4ca1af);
            backdrop-filter: blur(15px);
            box-shadow: 0 4px 25px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }

        header.shrink {
            box-shadow: 0 2px 15px rgba(0, 0, 0, 0.15);
        }

        .header-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: padding 0.3s ease;
        }

        header.shrink .header-container {
            padding: 10px 30px;
        }

        /* Logo Section */
        .logo-section {
            display: flex;
            align-items: center;
            gap: 15px;
            text-decoration: none;
            transition: transform 0.3s ease;
        }

        .logo-section:hover {
            transform: translateX(5px);
        }

        .logo-section .logo-icon {
            font-size: 45px;
            color: #667eea;
            transition: all 0.3s ease;
        }

        header.shrink .logo-section .logo-icon {
            font-size: 38px;
        }

        .logo-section img {
            height: 50px;
            width: auto;
            transition: height 0.3s ease;
        }

        header.shrink .logo-section img {
            height: 40px;
        }

        .logo-text h1 {
            font-size: 24px;
            font-weight: 700;
            background: linear-gradient(135deg, #ffffffff, #4ca1af);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin: 0;
            transition: font-size 0.3s ease;
        }

        header.shrink .logo-text h1 {
            font-size: 20px;
        }

        .logo-text .tagline {
            font-size: 12px;
            color: #666;
            font-weight: 500;
            margin-top: -3px;
            transition: all 0.3s ease;
        }

        header.shrink .logo-text .tagline {
            font-size: 11px;
        }

        /* Navigation */
        nav {
            display: flex;
            align-items: center;
            gap: 30px;
        }

        nav a {
            color: #333;
            text-decoration: none;
            font-weight: 600;
            font-size: 15px;
            transition: all 0.3s ease;
            position: relative;
            padding: 5px 0;
        }

        nav a::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 0;
            height: 2px;
            background: linear-gradient(135deg, #20c997 0%, #28a745 100%);
            transition: width 0.3s ease;
        }

        nav a:hover {
            color: #fefeffff;
        }

        nav a:hover::after {
            width: 100%;
        }

        nav a.active {
            color: #6ffda3ff;
        }

        nav a.active::after {
            width: 100%;
        }

        /* Login Button */
        .nav-btn {
           background: linear-gradient(135deg, #20c997 0%, #70e48bff 100%);
            color: white !important;
            padding: 10px 25px;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.3);
        }

        .nav-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(102, 126, 234, 0.4);
            color: white !important;
        }

        .nav-btn::after {
            display: none;
        }

        .nav-btn i {
            margin-right: 5px;
        }

        /* Mobile Menu Toggle */
        .menu-toggle {
            display: none;
            flex-direction: column;
            gap: 5px;
            cursor: pointer;
            padding: 5px;
            background: none;
            border: none;
        }

        .menu-toggle span {
            width: 30px;
            height: 3px;
            background: #667eea;
            border-radius: 3px;
            transition: all 0.3s ease;
        }

        .menu-toggle.active span:nth-child(1) {
            transform: rotate(45deg) translateY(11px);
        }

        .menu-toggle.active span:nth-child(2) {
            opacity: 0;
        }

        .menu-toggle.active span:nth-child(3) {
            transform: rotate(-45deg) translateY(-11px);
        }

        /* Responsive Design */
        @media (max-width: 992px) {
            nav {
                position: fixed;
                top: 80px;
                left: -100%;
                width: 100%;
                height: calc(100vh - 80px);
                background: white;
                flex-direction: column;
                justify-content: flex-start;
                padding: 40px 30px;
                gap: 20px;
                transition: left 0.3s ease;
                box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            }

            nav.active {
                left: 0;
            }

            nav a {
                font-size: 18px;
                width: 100%;
                text-align: center;
                padding: 12px 0;
            }

            nav a::after {
                left: 50%;
                transform: translateX(-50%);
            }

            .nav-btn {
                width: 100%;
                text-align: center;
                justify-content: center;
                display: flex;
                align-items: center;
            }

            .menu-toggle {
                display: flex;
            }

            .header-container {
                padding: 15px 20px;
            }

            header.shrink nav {
                top: 70px;
                height: calc(100vh - 70px);
            }
        }

        @media (max-width: 768px) {
            .logo-text h1 {
                font-size: 20px;
            }

            .logo-section .logo-icon {
                font-size: 40px;
            }

            .logo-section img {
                height: 45px;
            }

            header.shrink .logo-section .logo-icon {
                font-size: 35px;
            }

            header.shrink .logo-section img {
                height: 38px;
            }

            header.shrink .logo-text h1 {
                font-size: 18px;
            }
        }

        @media (max-width: 480px) {
            .logo-text h1 {
                font-size: 18px;
            }

            .logo-section .logo-icon {
                font-size: 35px;
            }

            .logo-section img {
                height: 40px;
            }

            .logo-section {
                gap: 10px;
            }

            .header-container {
                padding: 12px 15px;
            }

            header.shrink .logo-section .logo-icon {
                font-size: 30px;
            }

            header.shrink .logo-section img {
                height: 35px;
            }

            header.shrink .logo-text h1 {
                font-size: 16px;
            }

            header.shrink .logo-text .tagline {
                font-size: 10px;
            }
        }
    </style>
</head>
<body>
    <!-- ========== HEADER ========== -->
    <header id="mainHeader">
        <div class="header-container">
            <a href="<?= base_url('/') ?>" class="logo-section">
                <img src="<?= base_url('public/images/logo.png') ?>" alt="Camiguin Motor Rental Logo">
                
                <div class="logo-text">
                    <h1>Camiguin Motor Rental</h1>
                    <div class="tagline">Your Adventure Starts Here</div>
                </div>
            </a>

            <nav id="mainNav">
                <a href="<?= base_url('/') ?>" class="active">Home</a>
                <a href="<?= base_url('about') ?>">About</a>
                <a href="<?= base_url('service') ?>">Services</a>
                <a href="<?= base_url('contact') ?>">Contact</a>
                <a href="<?= base_url('login') ?>" class="nav-btn">
                    <i class="fas fa-sign-in-alt"></i> Login
                </a>
            </nav>

            <button class="menu-toggle" id="menuToggle" aria-label="Toggle navigation menu">
                <span></span>
                <span></span>
                <span></span>
            </button>
        </div>
    </header>

    <!-- YOUR MAIN CONTENT GOES HERE -->

    <script src="<?= base_url('public/assets/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>

    <script>
        // Mobile menu toggle
        const menuToggle = document.getElementById('menuToggle');
        const mainNav = document.getElementById('mainNav');

        menuToggle.addEventListener('click', function() {
            this.classList.toggle('active');
            mainNav.classList.toggle('active');
        });

        // Close menu when clicking outside
        document.addEventListener('click', function(event) {
            if (!menuToggle.contains(event.target) && !mainNav.contains(event.target)) {
                menuToggle.classList.remove('active');
                mainNav.classList.remove('active');
            }
        });

        // Close mobile menu when clicking a nav link
        const navLinks = document.querySelectorAll('nav a');
        navLinks.forEach(link => {
            link.addEventListener('click', function() {
                if (window.innerWidth <= 992) {
                    menuToggle.classList.remove('active');
                    mainNav.classList.remove('active');
                }
            });
        });

        // Shrink header on scroll
        const mainHeader = document.getElementById('mainHeader');
        let lastScroll = 0;

        window.addEventListener('scroll', function() {
            const currentScroll = window.pageYOffset;

            if (currentScroll > 50) {
                mainHeader.classList.add('shrink');
            } else {
                mainHeader.classList.remove('shrink');
            }

            lastScroll = currentScroll;
        });

        // Set active nav link based on current page
        const currentLocation = window.location.href;
        const menuItems = document.querySelectorAll('nav a');
        
        menuItems.forEach(item => {
            if(item.href === currentLocation) {
                item.classList.add('active');
            }
        });
    </script>
</body>
</html>