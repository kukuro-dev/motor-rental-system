<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Camiguin Motor Rental</title>

    <!-- ✅ Bootstrap & FontAwesome -->
    <link href="<?= base_url('public/assets/bootstrap/css/bootstrap.min.css') ?>" rel="stylesheet">
    <link href="<?= base_url('public/assets/fontawesome/css/all.min.css') ?>" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Roboto', sans-serif;
            margin: 0;
            padding-top: 85px; /* space for fixed header */
        }

        /* ✅ Header base */
        header {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            background: linear-gradient(90deg, #0b5b6f, #167d87);
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
            z-index: 1000;
            padding: 18px 40px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            transition: all 0.3s ease;
        }

        header.shrink {
            padding: 10px 35px;
        }

        /* ✅ Logo */
        .navbar-brand {
            display: flex;
            align-items: center;
            font-weight: 700;
            color: #fff;
            text-decoration: none;
            font-size: 20px;
        }

        .navbar-brand img {
            height: 50px;
            margin-right: 8px;
            transition: height 0.3s ease;
        }

        header.shrink .navbar-brand img {
            height: 38px;
        }

        /* ✅ Navigation links */
        nav {
            display: flex;
            align-items: center;
            gap: 10px; /* reduce space between links */
        }

        nav a {
            color: #fff;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
            padding: 5px 8px; /* tighter padding */
            border-radius: 5px;
        }

        nav a:hover,
        nav a:focus {
            background: #ffffff;
            color: #0b5b6f !important;
            transform: translateY(-1px);
        }

        /* ✅ Toggle icon (hidden on desktop) */
        .menu-toggle {
            display: none;
            font-size: 26px;
            color: #fff;
            background: none;
            border: none;
            cursor: pointer;
        }

        /* ✅ Mobile styles */
        @media (max-width: 768px) {
            header {
                flex-wrap: wrap;
                padding: 12px 25px;
            }

            .header-top {
                width: 100%;
                display: flex;
                align-items: center;
                justify-content: space-between;
            }

            nav {
                display: none;
                flex-direction: column;
                width: 100%;
                text-align: center;
                background: rgba(11, 91, 111, 0.95);
                margin-top: 8px;
                padding: 5px 0; /* tighter top-bottom padding */
                border-radius: 8px;
                box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
            }

            nav.show {
                display: flex;
                animation: slideDown 0.3s ease;
            }

            @keyframes slideDown {
                from { opacity: 0; transform: translateY(-10px); }
                to { opacity: 1; transform: translateY(0); }
            }

            nav a {
                padding: 6px 0; /* tighter padding */
                margin: 2px 8px; /* smaller margin */
                font-size: 15px;
            }

            nav a:hover {
                background: #ffffff;
                color: #0b5b6f !important;
                transform: none;
            }

            .menu-toggle {
                display: block;
            }

            header.shrink {
                background: linear-gradient(90deg, #0b5b6f, #167d87);
            }
        }
    </style>
</head>
<body>
    <!-- ✅ Header -->
    <header>
        <div class="header-top">
            <a href="<?= base_url('/') ?>" class="navbar-brand">
                <img src="<?= base_url('public/images/logo.png') ?>" alt="Logo">
                Camiguin Motor Rental
            </a>

            <!-- Toggle button (right side on mobile only) -->
            <button class="menu-toggle" id="menuToggle">
                <i class="fas fa-bars"></i>
            </button>
        </div>

        <!-- Navigation links -->
        <nav id="navMenu">
            <a href="<?= base_url('/') ?>">Home</a>
            <a href="#about">About</a>
            <a href="#contact">Contact</a>
            <a href="<?= base_url('login') ?>">Login</a>
        </nav>
    </header>

    <!-- ✅ Bootstrap JS -->
    <script src="<?= base_url('public/assets/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>

    <script>
        // ✅ Mobile menu toggle
        const menuToggle = document.getElementById('menuToggle');
        const navMenu = document.getElementById('navMenu');

        menuToggle.addEventListener('click', () => {
            navMenu.classList.toggle('show');
        });

        // ✅ Shrink header on scroll
        window.addEventListener('scroll', () => {
            const header = document.querySelector('header');
            if (window.scrollY > 50) {
                header.classList.add('shrink');
            } else {
                header.classList.remove('shrink');
            }
        });
    </script>
</body>
</html>
