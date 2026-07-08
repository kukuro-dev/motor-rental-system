<footer class="main-footer mt-auto">
    <div class="footer-container">
        <!-- About Section -->
        <div class="footer-about">
            <h3><i class="fas fa-map-marked-alt"></i> TravelEase Camiguin</h3>
            <p>
                TravelEase Camiguin Rental and Services System streamlines motor rental operations, 
                simplifying bookings and management while supporting local tourism and innovation in Camiguin.
            </p>
        </div>

        <!-- Contact Info -->
        <div class="footer-contact">
            <h4><i class="fas fa-address-book"></i> Contact Us</h4>
            <p><i class="fas fa-map-pin"></i> Mambajao, Camiguin, Philippines</p>
            <p><i class="fas fa-phone-alt"></i> +63 912 345 6789</p>
            <p><i class="fas fa-envelope"></i> support@traveleasecamiguin.com</p>
        </div>
    </div>

    <hr>
    <div class="footer-bottom">
        &copy; <?= date('Y'); ?> TravelEase Camiguin Rental and Services System. All Rights Reserved.
    </div>
</footer>

<style>
/* General Layout */
html, body {
    height: 100%;
    margin: 0;
    display: flex;
    flex-direction: column;
    font-family: "Poppins", sans-serif;
}

main {
    flex: 1 0 auto;
}

.main-footer {
    flex-shrink: 0;
    background: linear-gradient(135deg, #2c3e50, #4ca1af);
    color: #fff;
    padding: 40px 70px 25px;
    border-top-left-radius: 20px;
    border-top-right-radius: 20px;
    box-shadow: 0 -4px 10px rgba(0, 0, 0, 0.2);
}

/* Footer Layout */
.footer-container {
    display: flex;
    flex-wrap: wrap;
    justify-content: space-between;
    gap: 40px;
}

/* About Section */
.footer-about {
    flex: 1;
    min-width: 280px;
}
.footer-about h3 {
    font-size: 22px;
    font-weight: 700;
    margin-bottom: 12px;
    display: flex;
    align-items: center;
    gap: 8px;
}
.footer-about p {
    font-size: 15px;
    line-height: 1.6;
    color: #e0e0e0;
    margin-bottom: 0;
}

/* Contact Info */
.footer-contact {
    flex: 0.8;
    min-width: 250px;
}
.footer-contact h4 {
    font-size: 18px;
    font-weight: 600;
    margin-bottom: 12px;
    display: flex;
    align-items: center;
    gap: 8px;
}
.footer-contact p {
    margin: 6px 0;
    color: #e0e0e0;
    font-size: 15px;
    display: flex;
    align-items: center;
    gap: 8px;
}

/* Divider */
.main-footer hr {
    border: none;
    border-top: 1px solid rgba(255, 255, 255, 0.3);
    margin: 25px 0;
}

/* Bottom Text */
.footer-bottom {
    text-align: right;
    color: #ccc;
    font-size: 14px;
}

/* ===== Responsive Mobile View ===== */
@media (max-width: 768px) {
    .main-footer {
        padding: 25px 20px 20px;
        text-align: center;
        border-top-left-radius: 15px;
        border-top-right-radius: 15px;
    }

    .footer-container {
        flex-direction: column;
        align-items: center;
        gap: 25px;
    }

    .footer-about h3 {
        font-size: 18px;
    }

    .footer-about p, 
    .footer-contact p {
        font-size: 14px;
        line-height: 1.5;
    }

    .footer-contact h4 {
        font-size: 16px;
    }

    .footer-bottom {
        text-align: center;
        font-size: 13px;
    }
}
</style>

<link rel="stylesheet" href="<?= base_url('public/assets/fontawesome/css/all.min.css') ?>">
