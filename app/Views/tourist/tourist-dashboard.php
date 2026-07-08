<?= $this->include('layout/tourist-header') ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Tourist Dashboard | TravelEase Camiguin</title>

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

html {
    height: 100%;
}

body {
    background: linear-gradient(135deg, #f5f7fa 0%, #e8f0f5 100%);
    font-family: 'Poppins', sans-serif;
    min-height: 100%;
    display: flex;
    flex-direction: column;
}

.page-wrapper {
    padding-top: 120px;
    padding-bottom: 50px;
    flex: 1 0 auto;
}

footer {
    flex-shrink: 0;
    margin-top: auto;
}

/* Welcome Section */
.welcome-section {
    text-align: center;
    margin-bottom: 50px;
    padding: 40px 20px;
    background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
    border-radius: 24px;
    color: white;
    box-shadow: 0 10px 40px rgba(40, 167, 69, 0.3);
    position: relative;
    overflow: hidden;
}

.welcome-section::before {
    content: '';
    position: absolute;
    top: -50%;
    right: -10%;
    width: 300px;
    height: 300px;
    background: rgba(255, 255, 255, 0.1);
    border-radius: 50%;
}

.welcome-section::after {
    content: '';
    position: absolute;
    bottom: -30%;
    left: -5%;
    width: 250px;
    height: 250px;
    background: rgba(255, 255, 255, 0.08);
    border-radius: 50%;
}

.welcome-content {
    position: relative;
    z-index: 1;
}

.welcome-title {
    font-size: clamp(1.8rem, 4vw, 2.5rem);
    font-weight: 700;
    margin-bottom: 10px;
    text-shadow: 2px 2px 4px rgba(0,0,0,0.1);
}

.welcome-subtitle {
    font-size: clamp(1rem, 2vw, 1.2rem);
    font-weight: 400;
    opacity: 0.95;
}

/* Dashboard Cards Grid */
.dashboard-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 30px;
    margin-bottom: 50px;
}

.dashboard-card {
    background: white;
    border-radius: 20px;
    padding: 35px;
    box-shadow: 0 8px 30px rgba(0, 0, 0, 0.08);
    transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    text-align: center;
    position: relative;
    overflow: hidden;
}

.dashboard-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 5px;
    background: linear-gradient(90deg, #28a745, #20c997);
    transform: scaleX(0);
    transition: transform 0.3s ease;
}

.dashboard-card:hover::before {
    transform: scaleX(1);
}

.dashboard-card:hover {
    transform: translateY(-10px) scale(1.02);
    box-shadow: 0 15px 50px rgba(40, 167, 69, 0.2);
}

.card-icon {
    width: 80px;
    height: 80px;
    margin: 0 auto 20px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2.2rem;
    background: linear-gradient(135deg, #e8f5e9 0%, #f1f8f4 100%);
    color: #28a745;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(40, 167, 69, 0.15);
}

.dashboard-card:hover .card-icon {
    background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
    color: white;
    transform: rotate(360deg) scale(1.1);
}

.card-title {
    font-size: 1.4rem;
    font-weight: 700;
    color: #1a1a1a;
    margin-bottom: 15px;
}

.card-description {
    color: #666;
    font-size: 0.95rem;
    line-height: 1.6;
    margin-bottom: 25px;
}

.card-btn {
    background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
    color: white;
    border: none;
    border-radius: 50px;
    padding: 12px 32px;
    font-weight: 600;
    font-size: 15px;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 10px;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(40, 167, 69, 0.3);
}

.card-btn:hover {
    background: linear-gradient(135deg, #20c997 0%, #28a745 100%);
    transform: translateY(-3px);
    box-shadow: 0 6px 20px rgba(40, 167, 69, 0.4);
    color: white;
}

.card-btn i {
    transition: transform 0.3s ease;
}

.card-btn:hover i {
    transform: translateX(5px);
}

/* Carousel Section */
.carousel-section {
    margin-top: 60px;
}

.section-title {
    text-align: center;
    font-size: clamp(1.8rem, 4vw, 2.3rem);
    font-weight: 700;
    color: #1a1a1a;
    margin-bottom: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 15px;
}

.section-title i {
    color: #28a745;
    animation: bounce 2s infinite;
}

@keyframes bounce {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-10px); }
}

.carousel-container {
    border-radius: 24px;
    overflow: hidden;
    box-shadow: 0 15px 50px rgba(0, 0, 0, 0.15);
    position: relative;
}

.carousel-inner {
    border-radius: 24px;
}

.carousel-item {
    position: relative;
}

.carousel-item img {
    width: 100%;
    height: 600px;
    object-fit: cover;
    display: block;
}

.carousel-item::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    height: 50%;
    background: linear-gradient(to top, rgba(0,0,0,0.7) 0%, transparent 100%);
}

.carousel-caption {
    position: absolute;
    bottom: 40px;
    left: 50%;
    transform: translateX(-50%);
    z-index: 10;
    text-align: center;
    width: 90%;
}

.carousel-caption h3 {
    font-size: clamp(1.5rem, 3vw, 2rem);
    font-weight: 700;
    margin-bottom: 10px;
    text-shadow: 2px 2px 8px rgba(0,0,0,0.5);
}

.carousel-caption p {
    font-size: clamp(0.9rem, 2vw, 1.1rem);
    opacity: 0.95;
    text-shadow: 1px 1px 4px rgba(0,0,0,0.5);
}

.carousel-control-prev,
.carousel-control-next {
    width: 60px;
    height: 60px;
    background: rgba(255, 255, 255, 0.9);
    border-radius: 50%;
    top: 50%;
    transform: translateY(-50%);
    opacity: 0;
    transition: all 0.3s ease;
}

.carousel-container:hover .carousel-control-prev,
.carousel-container:hover .carousel-control-next {
    opacity: 1;
}

.carousel-control-prev {
    left: 20px;
}

.carousel-control-next {
    right: 20px;
}

.carousel-control-prev:hover,
.carousel-control-next:hover {
    background: white;
    transform: translateY(-50%) scale(1.1);
}

.carousel-control-prev-icon,
.carousel-control-next-icon {
    filter: invert(1);
    width: 25px;
    height: 25px;
}

.carousel-indicators {
    bottom: 20px;
}

.carousel-indicators button {
    width: 12px;
    height: 12px;
    border-radius: 50%;
    margin: 0 5px;
    background: rgba(255, 255, 255, 0.5);
    border: 2px solid white;
}

.carousel-indicators button.active {
    background: white;
}

/* Quick Stats Section */
.quick-stats {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 20px;
    margin-bottom: 50px;
}

.stat-card {
    background: white;
    padding: 25px;
    border-radius: 16px;
    text-align: center;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
    transition: all 0.3s ease;
}

.stat-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.12);
}

.stat-icon {
    font-size: 2rem;
    color: #28a745;
    margin-bottom: 10px;
}

.stat-number {
    font-size: 2rem;
    font-weight: 700;
    color: #1a1a1a;
    margin-bottom: 5px;
}

.stat-label {
    font-size: 0.9rem;
    color: #666;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

/* Responsive Design */
@media (max-width: 991px) {
    .dashboard-grid {
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 25px;
    }

    .carousel-item img {
        height: 450px;
    }
}

@media (max-width: 767px) {
    .page-wrapper {
        padding-top: 100px;
        padding-bottom: 30px;
    }

    .welcome-section {
        padding: 30px 20px;
        margin-bottom: 30px;
    }

    .dashboard-grid {
        grid-template-columns: 1fr;
        gap: 20px;
    }

    .dashboard-card {
        padding: 25px;
    }

    .carousel-item img {
        height: 300px;
    }

    .carousel-control-prev,
    .carousel-control-next {
        width: 45px;
        height: 45px;
    }

    .carousel-control-prev {
        left: 10px;
    }

    .carousel-control-next {
        right: 10px;
    }

    .quick-stats {
        grid-template-columns: repeat(2, 1fr);
        gap: 15px;
    }

    .section-title {
        font-size: 1.5rem;
    }
}

@media (max-width: 480px) {
    .carousel-item img {
        height: 250px;
    }

    .carousel-caption {
        bottom: 20px;
    }

    .quick-stats {
        grid-template-columns: 1fr;
    }
}
</style>
</head>
<body>

<div class="page-wrapper">
    <div class="container">
        <!-- Welcome Section -->
        <div class="welcome-section">
            <div class="welcome-content">
                <h1 class="welcome-title">
                    <i class="fa-solid fa-hand-wave"></i>
                    Welcome to Your Dashboard!
                </h1>
                <p class="welcome-subtitle">Explore Camiguin with ease. Book your ride and start your adventure today!</p>
            </div>
        </div>

        <!-- Quick Stats -->
        <div class="quick-stats">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fa-solid fa-motorcycle"></i>
                </div>
                <div class="stat-number">50+</div>
                <div class="stat-label">Motors Available</div>
            </div>

            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fa-solid fa-users"></i>
                </div>
                <div class="stat-number">1000+</div>
                <div class="stat-label">Happy Tourists</div>
            </div>

            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fa-solid fa-star"></i>
                </div>
                <div class="stat-number">4.8</div>
                <div class="stat-label">Average Rating</div>
            </div>

            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fa-solid fa-map-location-dot"></i>
                </div>
                <div class="stat-number">20+</div>
                <div class="stat-label">Destinations</div>
            </div>
        </div>

        <!-- Dashboard Cards -->
        <div class="dashboard-grid">
            <!-- Book a Ride -->
            <div class="dashboard-card">
                <div class="card-icon">
                    <i class="fa-solid fa-motorcycle"></i>
                </div>
                <h3 class="card-title">Book a Ride</h3>
                <p class="card-description">
                    Browse our wide selection of motorcycles and reserve your perfect ride for exploring Camiguin's beautiful attractions.
                </p>
                <a href="<?= base_url('tourist/rent') ?>" class="card-btn">
                    Book Now
                    <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>

            <!-- My Rentals -->
            <div class="dashboard-card">
                <div class="card-icon">
                    <i class="fa-solid fa-receipt"></i>
                </div>
                <h3 class="card-title">My Rentals</h3>
                <p class="card-description">
                    Track your current bookings and review your rental history. Manage all your motorcycle rentals in one place.
                </p>
                <a href="<?= base_url('tourist/my-rentals') ?>" class="card-btn">
                    View Rentals
                    <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>

            <!-- Profile -->
            <div class="dashboard-card">
                <div class="card-icon">
                    <i class="fa-solid fa-user-circle"></i>
                </div>
                <h3 class="card-title">My Profile</h3>
                <p class="card-description">
                    Update your personal information, contact details, and account settings. Keep your profile up to date.
                </p>
                <a href="<?= base_url('tourist/edit-profile') ?>" class="card-btn">
                    Edit Profile
                    <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>
        </div>

        <!-- Carousel Section -->
        <div class="carousel-section">
            <h2 class="section-title">
                <i class="fa-solid fa-camera-retro"></i>
                Discover Camiguin's Beauty
            </h2>

            <div class="carousel-container">
                <div id="adventureCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="5000">
                    <div class="carousel-indicators">
                        <?php for($i = 0; $i < 5; $i++): ?>
                            <button type="button" data-bs-target="#adventureCarousel" data-bs-slide-to="<?= $i ?>" 
                                    class="<?= $i === 0 ? 'active' : '' ?>" 
                                    aria-current="<?= $i === 0 ? 'true' : 'false' ?>" 
                                    aria-label="Slide <?= $i + 1 ?>"></button>
                        <?php endfor; ?>
                    </div>

                    <div class="carousel-inner">
                        <?php 
                        $adventures = [
                            ['img' => 'ad1.jpg', 'title' => 'Camiguin Island', 'desc' => 'Experience the hidden gem of northen mindanao'],
                            ['img' => 'ad2.jpg', 'title' => 'Camiguin Road', 'desc' => 'Explore this unique historical landmark'],
                            ['img' => 'ad3.jpg', 'title' => 'Camiguin Geographical Map', 'desc' => 'Find your destinations'],
                            ['img' => 'ad4.jpg', 'title' => 'Sunken Cemetery', 'desc' => 'Explore this unique historical landmark'],
                            ['img' => 'ad5.jpg', 'title' => 'White Island', 'desc' => 'Experience the pristine white sandbar']
                        ];
                        
                        foreach($adventures as $index => $adventure): ?>
                            <div class="carousel-item <?= $index === 0 ? 'active' : '' ?>">
                                <img src="<?= base_url('public/images/' . $adventure['img']) ?>" 
                                     alt="<?= $adventure['title'] ?>">
                                <div class="carousel-caption">
                                    <h3><?= $adventure['title'] ?></h3>
                                    <p><?= $adventure['desc'] ?></p>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <button class="carousel-control-prev" type="button" data-bs-target="#adventureCarousel" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Previous</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#adventureCarousel" data-bs-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Next</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->include('layout/footer') ?>

<!-- Local Bootstrap JS -->
<script src="<?= base_url('public/assets/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>

<script>
// Auto-play carousel with smooth transitions
document.addEventListener('DOMContentLoaded', function() {
    const carousel = document.querySelector('#adventureCarousel');
    
    // Pause carousel on hover
    carousel.addEventListener('mouseenter', function() {
        const bsCarousel = bootstrap.Carousel.getInstance(carousel);
        if (bsCarousel) {
            bsCarousel.pause();
        }
    });
    
    // Resume carousel on mouse leave
    carousel.addEventListener('mouseleave', function() {
        const bsCarousel = bootstrap.Carousel.getInstance(carousel);
        if (bsCarousel) {
            bsCarousel.cycle();
        }
    });
});
</script>

</body>
</html>