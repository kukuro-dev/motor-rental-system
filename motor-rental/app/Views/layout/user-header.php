<!-- owner-header.php -->
<header id="mainHeader">
    <div class="header-left">
        <img src="<?= base_url('public/images/logo.png') ?>" alt="Logo">
        <h2>TravelEase Owner Portal</h2>
    </div>

    <!-- ✅ Toggle button for mobile -->
    <button class="menu-toggle" id="menuToggle">
        <i class="fas fa-bars"></i>
    </button>

    <nav id="navMenu">
        <a href="<?= base_url('owner/dashboard') ?>"><i class="fas fa-home"></i> Home</a>
        <a href="<?= base_url('owner/add-business') ?>"><i class="fas fa-plus-circle"></i> Add Business</a>
        <a href="<?= base_url('owner/manage-business') ?>"><i class="fas fa-briefcase"></i> Manage Business</a>
        <a href="<?= base_url('manage-rentals') ?>"><i class="fas fa-motorcycle"></i> Manage Rentals</a>
        <a href="<?= base_url('logout') ?>" class="logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </nav>
</header>

<!-- ✅ FontAwesome -->
<link rel="stylesheet" href="<?= base_url('public/assets/fontawesome/css/all.min.css') ?>">

<style>
/* ===== Base Header Styles ===== */
#mainHeader {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    background: linear-gradient(135deg, rgba(44,62,80,0.9), rgba(76,161,175,0.9));
    backdrop-filter: blur(10px);
    color: #fff;
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 18px 35px; /* ✅ Reduced padding to prevent cutoff */
    box-shadow: 0 4px 12px rgba(0,0,0,0.25);
    z-index: 1000;
    transition: all 0.3s ease;
    box-sizing: border-box;
    overflow-x: hidden;
}

/* Logo & Title */
.header-left {
    display: flex;
    align-items: center;
    gap: 10px;
}
.header-left img {
    width: 110px;
    height: 110px;
    transition: all 0.3s ease;
}
.header-left h2 {
    font-size: 20px;
    font-weight: 600;
}

/* Navigation */
#navMenu {
    display: flex;
    align-items: center;
    gap: 18px; /* ✅ reduced gap */
    flex-wrap: nowrap;
    white-space: nowrap;
}
#navMenu a {
    color: #f9f9f9;
    text-decoration: none;
    font-weight: 500;
    font-size: 16px;
    display: flex;
    align-items: center;
    gap: 6px;
    transition: 0.3s;
}
#navMenu a:hover {
    color: #aee0f2;
}

/* Logout link distinct color */
#navMenu a.logout {
    color: #ffd700;
    font-weight: 600;
}

/* Shrink effect */
#mainHeader.shrink {
    padding: 10px 25px;
}
#mainHeader.shrink img {
    width: 70px;
    height: 70px;
}
#mainHeader.shrink h2 {
    font-size: 18px;
}

/* Toggle Button (Mobile) */
.menu-toggle {
    display: none;
    background: none;
    border: none;
    color: white;
    font-size: 26px;
    cursor: pointer;
}

/* Mobile Responsive */
@media (max-width: 992px) {
    #mainHeader {
        flex-wrap: wrap;
        padding: 15px 20px;
    }

    .menu-toggle {
        display: block;
        position: absolute;
        right: 25px;
        top: 30px;
    }

    #navMenu {
        display: none;
        flex-direction: column;
        width: 100%;
        margin-top: 15px;
        background: rgba(0, 0, 0, 0.4);
        border-radius: 10px;
        padding: 15px;
        text-align: center;
    }

    #navMenu.active {
        display: flex;
    }

    #navMenu a {
        font-size: 15px;
        padding: 8px 0;
    }

    .header-left {
        justify-content: center;
        width: 100%;
    }
}
</style>

<script>
/* Shrink on scroll */
window.addEventListener('scroll', () => {
    const header = document.getElementById('mainHeader');
    header.classList.toggle('shrink', window.scrollY > 50);
});

/* Toggle menu on mobile */
document.getElementById('menuToggle').addEventListener('click', () => {
    document.getElementById('navMenu').classList.toggle('active');
});
</script>
