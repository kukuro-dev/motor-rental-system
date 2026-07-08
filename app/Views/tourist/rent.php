<?= $this->include('layout/tourist-header') ?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Available Motors | Motor Rental</title>

<!-- ✅ Local Bootstrap & FontAwesome -->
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
    font-family: "Poppins", sans-serif;
    min-height: 100%;
    display: flex;
    flex-direction: column;
}

/* PREVENT OVERLAP WITH HEADER/FOOTER */
.page-wrapper {
    padding-top: 120px; /* Space for fixed header */
    padding-bottom: 50px; /* Space before footer */
    flex: 1 0 auto; /* This makes it grow and push footer down */
}

.page-title {
    text-align: center;
    font-weight: 700;
    color: #1a1a1a;
    margin: 40px 0 30px;
    font-size: clamp(1.5rem, 4vw, 2.2rem);
    text-shadow: 2px 2px 4px rgba(0,0,0,0.05);
}

.page-title i {
    display: inline-block;
    animation: bounce 2s infinite;
}

@keyframes bounce {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-10px); }
}

.motor-section {
    margin-bottom: 60px;
    padding: 0 15px;
}

.motor-card {
    display: flex;
    flex-wrap: wrap;
    background: #fff;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 8px 24px rgba(0,0,0,0.08);
    transition: all .3s ease;
    margin-bottom: 30px;
    position: relative;
}

.motor-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(90deg, #28a745, #20c997);
}

.motor-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 12px 40px rgba(40, 167, 69, 0.15);
}

/* LEFT SIDE IMAGE */
.motor-left {
    flex: 1 1 100%;
    min-height: 280px;
    display: flex;
    justify-content: center;
    align-items: center;
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    overflow: hidden;
    position: relative;
}

.motor-left::after {
    content: '';
    position: absolute;
    inset: 0;
    background: linear-gradient(180deg, transparent 60%, rgba(0,0,0,0.3));
    pointer-events: none;
}

.motor-left img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.5s ease;
    cursor: pointer;
}

.motor-left img:hover {
    transform: scale(1.08);
}

/* RIGHT SIDE DETAILS */
.motor-right {
    flex: 1 1 100%;
    padding: 25px 20px;
}

.motor-right h4 {
    font-weight: 700;
    color: #1a1a1a;
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 15px;
    font-size: clamp(1.2rem, 3vw, 1.5rem);
}

.motor-right h4 i {
    color: #28a745;
    font-size: 1.3em;
}

.info-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: linear-gradient(135deg, #e8f5e9 0%, #f1f8f4 100%);
    padding: 8px 16px;
    border-radius: 12px;
    margin: 6px 6px 6px 0;
    color: #2d5016;
    font-size: 14px;
    font-weight: 500;
    border: 1px solid rgba(40, 167, 69, 0.1);
}

.info-badge i {
    color: #28a745;
}

.price-badge {
    background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
    color: white;
    font-size: 16px;
    font-weight: 700;
    padding: 10px 20px;
}

.price-badge i {
    color: white;
}

/* QUANTITY BADGE - HIGHLIGHT LOW STOCK */
.quantity-badge {
    background: linear-gradient(135deg, #e8f5e9 0%, #f1f8f4 100%);
    border: 2px solid #28a745;
}

.quantity-badge.low-stock {
    background: linear-gradient(135deg, #fff3cd 0%, #fef9e7 100%);
    border-color: #ffc107;
    color: #856404;
}

.quantity-badge.low-stock i {
    color: #ffc107;
}

.quantity-badge.out-of-stock {
    background: linear-gradient(135deg, #f8d7da 0%, #f5c6cb 100%);
    border-color: #dc3545;
    color: #721c24;
}

.quantity-badge.out-of-stock i {
    color: #dc3545;
}

.info-grid {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    margin: 15px 0;
}

hr {
    border: none;
    height: 1px;
    background: linear-gradient(90deg, transparent, #e0e0e0, transparent);
    margin: 20px 0;
}

.owner-section h5 {
    font-weight: 600;
    color: #1a1a1a;
    display: flex;
    align-items: center;
    gap: 8px;
    margin-bottom: 12px;
    font-size: 1.1rem;
}

.owner-section h5 i {
    color: #28a745;
}

.owner-info {
    background: #f8f9fa;
    padding: 15px;
    border-radius: 12px;
    border-left: 4px solid #28a745;
}

.owner-info p {
    margin: 8px 0;
    color: #555;
    font-size: 14px;
    display: flex;
    align-items: center;
    gap: 10px;
}

.owner-info p i {
    width: 20px;
    color: #28a745;
}

.image-gallery {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    margin-top: 20px;
}

.image-gallery img {
    width: 80px;
    height: 80px;
    object-fit: cover;
    border-radius: 12px;
    border: 3px solid #e0e0e0;
    cursor: pointer;
    transition: all 0.3s ease;
}

.image-gallery img:hover {
    border-color: #28a745;
    transform: scale(1.1);
    box-shadow: 0 4px 12px rgba(40, 167, 69, 0.3);
}

.btn-rent {
    margin-top: 20px;
    background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
    border: none;
    color: #fff;
    font-weight: 600;
    border-radius: 50px;
    padding: 14px 32px;
    font-size: 16px;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(40, 167, 69, 0.3);
    display: inline-flex;
    align-items: center;
    gap: 10px;
    width: 100%;
    justify-content: center;
}

.btn-rent:hover {
    background: linear-gradient(135deg, #20c997 0%, #28a745 100%);
    transform: translateY(-3px);
    box-shadow: 0 6px 20px rgba(40, 167, 69, 0.4);
    color: #fff;
    text-decoration: none;
}

.btn-rent i {
    font-size: 1.1em;
}

.btn-rent:disabled,
.btn-rent.disabled {
    background: linear-gradient(135deg, #6c757d 0%, #5a6268 100%);
    cursor: not-allowed;
    opacity: 0.6;
}

.btn-rent:disabled:hover,
.btn-rent.disabled:hover {
    transform: none;
    box-shadow: 0 4px 15px rgba(108, 117, 125, 0.3);
}

/* MODAL IMAGE VIEWER */
.modal-img {
    display: none;
    position: fixed;
    z-index: 99999; /* Very high z-index to ensure it's above header/footer */
    padding-top: 60px;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0,0,0,0.95);
    overflow: auto;
    animation: fadeIn 0.3s ease;
}

@keyframes fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}

.modal-img img {
    margin: auto;
    display: block;
    max-width: 90%;
    max-height: 85vh;
    object-fit: contain;
    border-radius: 12px;
    animation: zoomIn 0.3s ease;
}

@keyframes zoomIn {
    from { transform: scale(0.8); opacity: 0; }
    to { transform: scale(1); opacity: 1; }
}

.modal-img .close {
    position: absolute;
    top: 20px;
    right: 35px;
    color: #fff;
    font-size: 45px;
    font-weight: bold;
    cursor: pointer;
    transition: all 0.3s ease;
    z-index: 100000;
    background: rgba(255,255,255,0.1);
    width: 50px;
    height: 50px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    line-height: 1;
}

.modal-img .close:hover {
    background: rgba(255,255,255,0.2);
    transform: rotate(90deg);
}

.empty-state {
    text-align: center;
    padding: 60px 20px;
    background: white;
    border-radius: 20px;
    box-shadow: 0 8px 24px rgba(0,0,0,0.08);
}

.empty-state i {
    font-size: 80px;
    color: #dee2e6;
    margin-bottom: 20px;
}

.empty-state p {
    color: #6c757d;
    font-size: 18px;
}

/* FORCE FOOTER TO BOTTOM */
footer {
    flex-shrink: 0;
    margin-top: auto;
}

/* TABLET RESPONSIVENESS */
@media (min-width: 768px) {
    .motor-card {
        flex-direction: row;
    }
    
    .motor-left {
        flex: 1 1 45%;
        min-height: 400px;
    }
    
    .motor-right {
        flex: 1 1 55%;
        padding: 30px;
    }
    
    .btn-rent {
        width: auto;
    }
}

/* DESKTOP RESPONSIVENESS */
@media (min-width: 1024px) {
    .motor-section {
        max-width: 1200px;
        margin-left: auto;
        margin-right: auto;
    }
    
    .motor-left {
        flex: 1 1 40%;
    }
    
    .motor-right {
        flex: 1 1 60%;
    }
    
    .image-gallery img {
        width: 90px;
        height: 90px;
    }
}

/* MOBILE SPECIFIC IMPROVEMENTS */
@media (max-width: 767px) {
    .page-wrapper {
        padding-top: 100px; /* Adjusted for mobile header */
        padding-bottom: 30px; /* Less padding on mobile */
    }
    
    .page-title {
        margin: 25px 0 20px;
        font-size: 1.5rem;
    }
    
    .motor-card {
        margin-bottom: 20px;
        border-radius: 16px;
    }
    
    .motor-left {
        min-height: 240px;
    }
    
    .motor-right {
        padding: 20px 16px;
    }
    
    .info-badge {
        font-size: 13px;
        padding: 6px 12px;
    }
    
    .owner-info p {
        font-size: 13px;
    }
    
    .image-gallery img {
        width: 70px;
        height: 70px;
    }
    
    .modal-img .close {
        top: 10px;
        right: 15px;
        font-size: 35px;
        width: 45px;
        height: 45px;
    }
}

/* EXTRA SMALL DEVICES */
@media (max-width: 480px) {
    .motor-section {
        padding: 0 10px;
    }
    
    .motor-right h4 {
        font-size: 1.1rem;
    }
    
    .btn-rent {
        padding: 12px 24px;
        font-size: 15px;
    }
}
</style>
</head>
<body>

<div class="page-wrapper">
    <div class="container-fluid motor-section">
        <h2 class="page-title"><i class="fa-solid fa-motorcycle text-success"></i> Available Motors for Rent</h2>

        <?php if (!empty($motorData)): ?>
            <?php foreach ($motorData as $data): ?>
                <?php 
                    $allImages = !empty($data['images']) ? $data['images'] : [(object)['image_path' => 'public/images/default.jpg']]; 
                    
                    // Get actual quantity from database
                    $quantity = (int)$data['motor']->quantity;
                    $isAvailable = strtolower($data['motor']->availability) === 'available';
                    
                    // Determine quantity badge class
                    $quantityClass = 'quantity-badge';
                    if ($quantity <= 0 || !$isAvailable) {
                        $quantityClass .= ' out-of-stock';
                    } elseif ($quantity <= 3) {
                        $quantityClass .= ' low-stock';
                    }
                ?>
                
                <div class="motor-card">
                    <!-- LEFT SIDE: MAIN IMAGE -->
                    <div class="motor-left">
                        <img src="<?= base_url($allImages[0]->image_path) ?>" 
                             alt="<?= esc($data['motor']->motor_type) ?>" 
                             onclick="openModal('modal<?= $data['motor']->motor_id ?>', this.src)">
                    </div>

                    <!-- RIGHT SIDE: DETAILS -->
                    <div class="motor-right">
                        <h4><i class="fa-solid fa-motorcycle"></i> <?= esc($data['motor']->motor_type) ?></h4>
                        
                        <div class="info-grid">
                            <div class="info-badge price-badge">
                                <i class="fa-solid fa-peso-sign"></i>
                                <strong><?= number_format($data['motor']->price, 2) ?></strong> / day
                            </div>
                            
                            <!-- DYNAMIC QUANTITY BADGE -->
                            <div class="info-badge <?= $quantityClass ?>">
                                <i class="fa-solid fa-box"></i>
                                <span>
                                    <?php if ($quantity <= 0 || !$isAvailable): ?>
                                        <strong>Out of Stock</strong>
                                    <?php elseif ($quantity <= 3): ?>
                                        Only <strong><?= $quantity ?></strong> left!
                                    <?php else: ?>
                                        Available: <strong><?= $quantity ?></strong>
                                    <?php endif; ?>
                                </span>
                            </div>
                            
                            <div class="info-badge">
                                <i class="fa-solid fa-calendar-check"></i>
                                <span><?= esc($data['motor']->availability) ?></span>
                            </div>
                        </div>

                        <hr>
                        
                        <div class="owner-section">
                            <h5><i class="fa-solid fa-user-tie"></i> Owner Details</h5>
                            <div class="owner-info">
                                <p><i class="fa-solid fa-user"></i> <strong><?= esc($data['owner']->full_name ?? 'N/A') ?></strong></p>
                                <p><i class="fa-solid fa-briefcase"></i> <?= esc($data['owner']->business_name ?? 'N/A') ?></p>
                                <p><i class="fa-solid fa-envelope"></i> <?= esc($data['owner']->email ?? 'N/A') ?></p>
                                <p><i class="fa-solid fa-phone"></i> <?= esc($data['owner']->contact_number ?? 'N/A') ?></p>
                                <p><i class="fa-solid fa-location-dot"></i> <?= esc($data['owner']->business_address ?? 'N/A') ?></p>
                            </div>
                        </div>

                        <!-- RENT BUTTON - DISABLED IF OUT OF STOCK -->
                        <?php if ($quantity > 0 && $isAvailable): ?>
                            <a href="<?= base_url('tourist/rent-motor/' . $data['motor']->motor_id) ?>" class="btn btn-rent">
                                <i class="fa-solid fa-key"></i> Rent Now
                            </a>
                        <?php else: ?>
                            <button class="btn btn-rent disabled" disabled>
                                <i class="fa-solid fa-ban"></i> Currently Unavailable
                            </button>
                        <?php endif; ?>

                        <!-- GALLERY -->
                        <?php if(count($allImages) > 1): ?>
                            <div class="image-gallery">
                                <?php foreach($allImages as $img): ?>
                                    <img src="<?= base_url($img->image_path) ?>" 
                                         alt="Motor Image" 
                                         onclick="openModal('modal<?= $data['motor']->motor_id ?>', this.src)">
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- MODAL -->
                <div id="modal<?= $data['motor']->motor_id ?>" class="modal-img">
                    <span class="close" onclick="closeModal('modal<?= $data['motor']->motor_id ?>')">&times;</span>
                    <img id="modalImg<?= $data['motor']->motor_id ?>" alt="Motor Image">
                </div>

            <?php endforeach; ?>
        <?php else: ?>
            <div class="empty-state">
                <i class="fa-solid fa-circle-info"></i>
                <p>No motors available right now. Please check back later!</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<script src="<?= base_url('public/assets/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
<script>
function openModal(modalId, src){
    var modal = document.getElementById(modalId);
    var img = document.getElementById('modalImg'+modalId.replace('modal',''));
    img.src = src;
    modal.style.display = "block";
    document.body.style.overflow = 'hidden'; // Prevent background scroll
}

function closeModal(modalId){
    document.getElementById(modalId).style.display = "none";
    document.body.style.overflow = 'auto'; // Restore scroll
}

// Close modal when clicking outside the image
window.onclick = function(event) {
    if (event.target.classList.contains('modal-img')) {
        event.target.style.display = "none";
        document.body.style.overflow = 'auto';
    }
}

// Close modal with Escape key
document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        var modals = document.querySelectorAll('.modal-img');
        modals.forEach(function(modal) {
            if (modal.style.display === 'block') {
                modal.style.display = 'none';
                document.body.style.overflow = 'auto';
            }
        });
    }
});
</script>

</body>
</html>

<?= $this->include('layout/footer') ?>