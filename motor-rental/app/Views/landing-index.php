<?= $this->include('layout/home-header'); ?>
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
            background: #f4f4f9;
            color: #333;
        }

        header {
            background: linear-gradient(135deg, #2c3e50, #4ca1af);
            color: #fff;
            padding: 15px 25px;
        }

        nav a {
            color: #fff;
            text-decoration: none;
            margin-left: 15px;
            font-weight: 500;
        }

        nav a:hover {
            text-decoration: underline;
        }

        .carousel-item img {
            height: 500px;
            object-fit: cover;
            width: 100%;
        }

        .section-title {
            text-align: center;
            margin: 50px 0 30px;
            font-weight: bold;
            color: #2c3e50;
        }

        .card {
            border: none;
            border-radius: 12px;
            overflow: hidden;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 15px rgba(0,0,0,0.2);
        }

        .card img {
            width: 100%;
            height: 220px;
            object-fit: cover;
        }

        .card-body {
            padding: 15px;
            flex-grow: 1;
        }

        .card h5, .card h6 {
            color: #2c3e50;
            font-weight: 700;
        }

        footer {
            background: #2c3e50;
            color: #fff;
            text-align: center;
            padding: 20px;
            margin-top: 50px;
        }

        /* ✅ Getting Started Button */
        .getting-started {
            text-align: center;
            margin: 60px 0;
        }

        .getting-started .rocket-btn {
            font-size: 20px;
            padding: 15px 30px;
            border-radius: 50px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
            background-color: #0b5b6f;
            border: none;
            color: #fff;
            text-decoration: none; /* ✅ no underline */
        }

        .getting-started .rocket-btn i {
            transition: transform 0.5s ease;
        }

        /* ✅ Spin rocket on hover */
        .getting-started .rocket-btn:hover i {
            transform: rotate(360deg);
        }

        /* Hover color */
        .getting-started .rocket-btn:hover {
            background-color: #ff5722;
            text-decoration: none; /* still no underline */
        }

        @media (max-width: 768px) {
            header {
                flex-direction: column;
                text-align: center;
            }
            nav a {
                display: block;
                margin: 10px 0;
            }
            .carousel-item img {
                height: 250px;
            }
            .card img {
                height: 180px;
            }
        }
    </style>
</head>
<body>

    <!-- ✅ Carousel -->
    <div id="mainCarousel" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#mainCarousel" data-bs-slide-to="0" class="active"></button>
            <button type="button" data-bs-target="#mainCarousel" data-bs-slide-to="1"></button>
            <button type="button" data-bs-target="#mainCarousel" data-bs-slide-to="2"></button>
            <button type="button" data-bs-target="#mainCarousel" data-bs-slide-to="3"></button>
            <button type="button" data-bs-target="#mainCarousel" data-bs-slide-to="4"></button>
        </div>
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="<?= base_url('public/images/motor1.jpg') ?>" class="d-block w-100" alt="Motor 1">
            </div>
            <div class="carousel-item">
                <img src="<?= base_url('public/images/motor2.jpg') ?>" class="d-block w-100" alt="Motor 2">
            </div>
            <div class="carousel-item">
                <img src="<?= base_url('public/images/motor3.jpg') ?>" class="d-block w-100" alt="Motor 3">
            </div>
            <div class="carousel-item">
                <img src="<?= base_url('public/images/motor4.png') ?>" class="d-block w-100" alt="Motor 4">
            </div>
            <div class="carousel-item">
                <img src="<?= base_url('public/images/motor5.jpg') ?>" class="d-block w-100" alt="Motor 5">
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#mainCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#mainCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
        </button>
    </div>

    <!-- ✅ Getting Started Button -->
    <section class="getting-started">
        <a href="<?= base_url('register') ?>" class="rocket-btn">
            <i class="fas fa-rocket me-2"></i> Getting Started
        </a>
    </section>

    <!-- ✅ Motor Types -->
    <section id="motors" class="container mt-5">
        <h2 class="section-title"><i class="fas fa-motorcycle me-2"></i>Motor Types to Rent</h2>
        <div class="row g-4">
            <div class="col-md-4 col-sm-6">
                <div class="card text-center shadow-sm">
                    <img src="<?= base_url('public/images/scooter.jpg') ?>" alt="Scooter">
                    <div class="card-body">
                        <h5 class="card-title">Scooter</h5>
                        <p>Perfect for quick rides around the island with ease and comfort.</p>
                        <a href="<?= base_url('login') ?>" class="btn btn-primary w-100"><i class="fas fa-key me-1"></i>Rent Now</a>
                    </div>
                </div>
            </div>

            <div class="col-md-4 col-sm-6">
                <div class="card text-center shadow-sm">
                    <img src="<?= base_url('public/images/underbone.jpg') ?>" alt="Underbone">
                    <div class="card-body">
                        <h5 class="card-title">Underbone</h5>
                        <p>Lightweight and fuel-efficient, perfect for exploring every hidden gem.</p>
                        <a href="<?= base_url('login') ?>" class="btn btn-primary w-100"><i class="fas fa-key me-1"></i>Rent Now</a>
                    </div>
                </div>
            </div>

            <div class="col-md-4 col-sm-6">
                <div class="card text-center shadow-sm">
                    <img src="<?= base_url('public/images/sportbike.jpg') ?>" alt="Sport Bike">
                    <div class="card-body">
                        <h5 class="card-title">Sport Bike</h5>
                        <p>For thrill-seekers who want to explore Camiguin with power and style.</p>
                        <a href="<?= base_url('login') ?>" class="btn btn-primary w-100"><i class="fas fa-key me-1"></i>Rent Now</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ✅ Tourist Spots Carousel -->
    <section id="spots" class="container mt-5 mb-5">
        <h2 class="section-title"><i class="fas fa-map-marker-alt me-2"></i>Discover Camiguin Tourist Spots</h2>
        <div id="spotsCarousel" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <img src="<?= base_url('public/images/white_island.jpg') ?>" class="d-block w-100" alt="White Island">
                </div>
                <div class="carousel-item">
                    <img src="<?= base_url('public/images/sunken_cemetery.jpg') ?>" class="d-block w-100" alt="Sunken Cemetery">
                </div>
                <div class="carousel-item">
                    <img src="<?= base_url('public/images/katibawasan.jpg') ?>" class="d-block w-100" alt="Katibawasan Falls">
                </div>
                <div class="carousel-item">
                    <img src="<?= base_url('public/images/ardent_spring.jpg') ?>" class="d-block w-100" alt="Ardent Hot Spring">
                </div>
                <div class="carousel-item">
                    <img src="<?= base_url('public/images/mantigue_island.jpg') ?>" class="d-block w-100" alt="Mantigue Island">
                </div>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#spotsCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon"></span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#spotsCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon"></span>
            </button>
        </div>
    </section>

    <!-- ✅ Footer -->
    <?= $this->include('layout/footer'); ?>

    <script src="<?= base_url('public/assets/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
</body>
</html>
