<!-- tourist-header.php -->
<header id="mainHeader">
    <div class="logo-container">
        <img src="<?= base_url('public/images/logo.png') ?>" alt="Logo" class="logo">
        <h2 class="site-title">TravelEase Camiguin</h2>
        <button class="menu-toggle" id="menuToggle"><i class="fas fa-bars"></i></button>
    </div>

    <nav id="navMenu">
        <a href="<?= base_url('tourist/dashboard') ?>"><i class="fas fa-home"></i> Menu</a>
        <a href="<?= base_url('tourist/rent') ?>"><i class="fas fa-motorcycle"></i> Rent</a>
        <a href="<?= base_url('tourist/view-rentals') ?>"><i class="fas fa-list"></i> View Rentals</a>
        <a href="<?= base_url('logout') ?>" class="logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </nav>
</header>

<!-- CSS -->
<style>
/* Base Header */
#mainHeader {
    background: linear-gradient(135deg, #2c3e50, #4ca1af);
    color: #fff;
    padding: 15px 40px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    box-shadow: 0 3px 6px rgba(0,0,0,0.2);
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    z-index: 999;
    transition: all 0.3s ease;
}

/* Shrink on scroll */
#mainHeader.shrink {
    padding: 8px 25px;
    background: linear-gradient(135deg, #1f2a36, #3a7b89);
}
#mainHeader.shrink .logo {
    width: 55px;
    height: 55px;
}
#mainHeader.shrink .site-title {
    font-size: 16px;
}

/* Logo & title */
.logo-container {
    display: flex;
    align-items: center;
    gap: 10px;
}
.logo {
    width: 100px;
    height: 100px;
    transition: all 0.3s ease;
}
.site-title {
    font-size: 20px;
    font-weight: 700;
    transition: all 0.3s ease;
}

/* Navigation */
nav {
    display: flex;
    align-items: center;
    gap: 25px;
}
nav a {
    color: #fff;
    text-decoration: none;
    font-weight: 500;
    font-size: 17px;
    transition: 0.3s;
    display: flex;
    align-items: center;
    gap: 8px;
}
nav a:hover {
    color: #ffd700;
}
nav a.logout {
    color: #ffd700;
    font-weight: 600;
}

/* Mobile adjustments */
.menu-toggle {
    display: none;
    background: none;
    border: none;
    color: #fff;
    font-size: 26px;
    cursor: pointer;
}

@media (max-width: 768px) {
    #mainHeader {
        flex-direction: column;
        align-items: flex-start;
        padding: 12px 20px;
    }

    .logo-container {
        width: 100%;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .logo {
        width: 70px;
        height: 70px;
    }

    .site-title {
        font-size: 18px;
    }

    nav {
        display: none;
        flex-direction: column;
        width: 100%;
        margin-top: 10px;
        background: rgba(0, 0, 0, 0.2);
        padding: 10px;
        border-radius: 10px;
    }

    nav a {
        font-size: 16px;
        padding: 8px 0;
        width: 100%;
        text-align: left;
    }

    .menu-toggle {
        display: block;
    }

    /* Show menu when active */
    nav.active {
        display: flex;
    }
}
</style>

<!-- JS for shrink & toggle -->
<script>
window.addEventListener("scroll", function() {
    const header = document.getElementById("mainHeader");
    if (window.scrollY > 50) {
        header.classList.add("shrink");
    } else {
        header.classList.remove("shrink");
    }
});

// Toggle mobile menu
document.addEventListener("DOMContentLoaded", function() {
    const toggle = document.getElementById("menuToggle");
    const navMenu = document.getElementById("navMenu");
    toggle.addEventListener("click", function() {
        navMenu.classList.toggle("active");
    });
});
</script>

<!-- FontAwesome -->
<link rel="stylesheet" href="<?= base_url('public/assets/fontawesome/css/all.min.css') ?>">
