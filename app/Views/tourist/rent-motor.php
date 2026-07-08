<?= $this->include('layout/tourist-header') ?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Rent Motor | Motor Rental</title>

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

    .page-title {
      text-align: center;
      font-weight: 700;
      color: #1a1a1a;
      margin-bottom: 40px;
      font-size: clamp(1.8rem, 4vw, 2.5rem);
      text-shadow: 2px 2px 4px rgba(0,0,0,0.05);
    }

    .page-title i {
      color: #28a745;
      animation: pulse 2s infinite;
    }

    @keyframes pulse {
      0%, 100% { transform: scale(1); }
      50% { transform: scale(1.1); }
    }

    .motor-container {
      background: #fff;
      border-radius: 24px;
      padding: 40px;
      box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
      margin-bottom: 40px;
      position: relative;
      overflow: hidden;
    }

    .motor-container::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 6px;
      background: linear-gradient(90deg, #28a745, #20c997, #17a2b8);
    }

    /* IMAGE SECTION */
    .image-section {
      position: relative;
    }

    .motor-main-image-wrapper {
      position: relative;
      border-radius: 16px;
      overflow: hidden;
      background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
      box-shadow: 0 8px 24px rgba(0,0,0,0.12);
    }

    .motor-main-image {
      width: 100%;
      height: 380px;
      object-fit: cover;
      cursor: pointer;
      transition: transform 0.5s ease;
      display: block;
    }

    .motor-main-image:hover {
      transform: scale(1.05);
    }

    .zoom-icon {
      position: absolute;
      top: 15px;
      right: 15px;
      background: rgba(255,255,255,0.95);
      width: 45px;
      height: 45px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      transition: all 0.3s ease;
      box-shadow: 0 4px 12px rgba(0,0,0,0.15);
      z-index: 10;
    }

    .zoom-icon:hover {
      background: #28a745;
      color: white;
      transform: scale(1.1);
    }

    .motor-thumbnails {
      display: flex;
      flex-wrap: wrap;
      gap: 12px;
      margin-top: 16px;
    }

    .motor-thumbnails img {
      width: 90px;
      height: 90px;
      object-fit: cover;
      border-radius: 12px;
      border: 3px solid #e0e0e0;
      cursor: pointer;
      transition: all 0.3s ease;
    }

    .motor-thumbnails img:hover,
    .motor-thumbnails img.active {
      border-color: #28a745;
      transform: scale(1.05);
      box-shadow: 0 4px 16px rgba(40, 167, 69, 0.3);
    }

    /* DETAILS SECTION */
    .motor-details {
      padding: 20px 0;
    }

    .motor-details h4 {
      font-weight: 700;
      color: #1a1a1a;
      font-size: clamp(1.5rem, 3vw, 2rem);
      margin-bottom: 20px;
      display: flex;
      align-items: center;
      gap: 12px;
    }

    .motor-details h4 i {
      color: #28a745;
      font-size: 1.2em;
    }

    .price-tag {
      background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
      color: white;
      padding: 16px 24px;
      border-radius: 16px;
      display: inline-flex;
      align-items: center;
      gap: 10px;
      font-size: 1.3rem;
      font-weight: 700;
      margin-bottom: 20px;
      box-shadow: 0 6px 20px rgba(40, 167, 69, 0.3);
    }

    .price-tag i {
      font-size: 1.1em;
    }

    .info-box {
      background: #f8f9fa;
      border-left: 4px solid #28a745;
      padding: 20px;
      border-radius: 12px;
      margin-bottom: 20px;
    }

    .info-item {
      display: flex;
      align-items: center;
      gap: 12px;
      padding: 8px 0;
      color: #555;
      font-size: 15px;
    }

    .info-item i {
      width: 24px;
      color: #28a745;
      font-size: 1.1em;
    }

    .info-item strong {
      color: #1a1a1a;
      margin-right: 6px;
    }

    hr {
      border: none;
      height: 2px;
      background: linear-gradient(90deg, transparent, #e0e0e0, transparent);
      margin: 24px 0;
    }

    /* RENTAL FORM */
    .rental-form {
      background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
      padding: 30px;
      border-radius: 16px;
      border: 2px solid #e9ecef;
      margin-top: 20px;
    }

    .form-title {
      font-size: 1.3rem;
      font-weight: 700;
      color: #1a1a1a;
      margin-bottom: 20px;
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .form-title i {
      color: #28a745;
    }

    .form-group {
      margin-bottom: 20px;
    }

    .rental-form label {
      font-weight: 600;
      color: #333;
      display: flex;
      align-items: center;
      gap: 10px;
      margin-bottom: 8px;
      font-size: 14px;
    }

    .rental-form label i {
      color: #28a745;
      font-size: 1.1em;
    }

    .form-control {
      border-radius: 12px;
      padding: 12px 16px;
      border: 2px solid #e0e0e0;
      transition: all 0.3s ease;
      font-size: 15px;
    }

    .form-control:focus {
      border-color: #28a745;
      box-shadow: 0 0 0 0.2rem rgba(40, 167, 69, 0.15);
    }

    .form-control:read-only {
      background: #f1f3f5;
      cursor: not-allowed;
    }

    .quantity-control {
      display: flex;
      align-items: center;
      gap: 12px;
    }

    .quantity-btn {
      width: 40px;
      height: 40px;
      border-radius: 50%;
      border: 2px solid #28a745;
      background: white;
      color: #28a745;
      font-size: 1.2rem;
      font-weight: 700;
      cursor: pointer;
      transition: all 0.3s ease;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .quantity-btn:hover {
      background: #28a745;
      color: white;
      transform: scale(1.1);
    }

    .quantity-btn:disabled {
      opacity: 0.4;
      cursor: not-allowed;
    }

    .quantity-btn:disabled:hover {
      background: white;
      color: #28a745;
      transform: none;
    }

    #quantity {
      text-align: center;
      font-weight: 600;
      font-size: 1.1rem;
    }

    .total-display {
      background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
      color: white;
      padding: 20px;
      border-radius: 12px;
      text-align: center;
      margin: 20px 0;
      box-shadow: 0 6px 20px rgba(40, 167, 69, 0.25);
    }

    .total-display label {
      color: rgba(255,255,255,0.9);
      font-size: 14px;
      margin-bottom: 8px;
    }

    .total-display .amount {
      font-size: 2.2rem;
      font-weight: 700;
      color: white;
    }

    .btn-rent {
      background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
      color: white;
      font-weight: 700;
      border-radius: 50px;
      padding: 16px 32px;
      font-size: 1.1rem;
      border: none;
      transition: all 0.3s ease;
      box-shadow: 0 6px 20px rgba(40, 167, 69, 0.3);
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 12px;
      width: 100%;
    }

    .btn-rent:hover {
      background: linear-gradient(135deg, #20c997 0%, #28a745 100%);
      transform: translateY(-3px);
      box-shadow: 0 8px 25px rgba(40, 167, 69, 0.4);
    }

    .btn-rent i {
      font-size: 1.2em;
    }

    /* MODAL */
    .modal-content {
      border: none;
      border-radius: 20px;
      overflow: hidden;
    }

    .modal-img-wrapper {
      position: relative;
      background: #000;
    }

    #zoomImage {
      width: 100%;
      height: auto;
      max-height: 80vh;
      object-fit: contain;
    }

    .modal-close-btn {
      position: absolute;
      top: 20px;
      right: 20px;
      width: 50px;
      height: 50px;
      border-radius: 50%;
      background: rgba(255,255,255,0.9);
      border: none;
      color: #333;
      font-size: 1.5rem;
      cursor: pointer;
      transition: all 0.3s ease;
      display: flex;
      align-items: center;
      justify-content: center;
      z-index: 10;
    }

    .modal-close-btn:hover {
      background: white;
      transform: rotate(90deg);
    }

    /* RESPONSIVE */
    @media (max-width: 991px) {
      .motor-container {
        padding: 30px 25px;
      }

      .motor-main-image {
        height: 320px;
      }
    }

    @media (max-width: 767px) {
      .page-wrapper {
        padding-top: 100px;
        padding-bottom: 30px;
      }

      .motor-container {
        padding: 25px 20px;
        border-radius: 20px;
      }

      .motor-main-image {
        height: 280px;
      }

      .motor-thumbnails img {
        width: 75px;
        height: 75px;
      }

      .price-tag {
        font-size: 1.1rem;
        padding: 12px 20px;
      }

      .rental-form {
        padding: 20px;
      }

      .total-display .amount {
        font-size: 1.8rem;
      }
    }

    @media (max-width: 480px) {
      .page-title {
        font-size: 1.5rem;
        margin-bottom: 25px;
      }

      .motor-container {
        padding: 20px 15px;
      }

      .motor-main-image {
        height: 240px;
      }

      .motor-thumbnails img {
        width: 65px;
        height: 65px;
      }

      .form-title {
        font-size: 1.1rem;
      }

      .btn-rent {
        padding: 14px 24px;
        font-size: 1rem;
      }
    }
  </style>
</head>
<body>

<div class="page-wrapper">
  <div class="container">
    <h2 class="page-title">
      <i class="fa-solid fa-motorcycle"></i> 
      Rent Your Motor
    </h2>

    <div class="motor-container">
      <div class="row g-4">
        <!-- LEFT COLUMN - IMAGES -->
        <div class="col-lg-6">
          <div class="image-section">
            <?php 
              $mainImage = !empty($images) ? $images[0]->image_path : 'public/images/default.jpg';
            ?>
            
            <div class="motor-main-image-wrapper">
              <img id="mainImage" src="<?= base_url($mainImage) ?>" class="motor-main-image" alt="<?= esc($motor->motor_type) ?>" data-bs-toggle="modal" data-bs-target="#zoomModal">
              <div class="zoom-icon" data-bs-toggle="modal" data-bs-target="#zoomModal">
                <i class="fa-solid fa-magnifying-glass-plus"></i>
              </div>
            </div>

            <?php if(!empty($images) && count($images) > 1): ?>
              <div class="motor-thumbnails">
                <?php foreach($images as $index => $img): ?>
                  <img src="<?= base_url($img->image_path) ?>" 
                       class="<?= $index === 0 ? 'active' : '' ?>" 
                       onclick="changeMainImage('<?= base_url($img->image_path) ?>', this)" 
                       alt="Thumbnail <?= $index + 1 ?>">
                <?php endforeach; ?>
              </div>
            <?php endif; ?>
          </div>
        </div>

        <!-- RIGHT COLUMN - DETAILS & FORM -->
        <div class="col-lg-6">
          <div class="motor-details">
            <h4>
              <i class="fa-solid fa-motorcycle"></i> 
              <?= esc($motor->motor_type) ?>
            </h4>

            <div class="price-tag">
              <i class="fa-solid fa-peso-sign"></i>
              <span><?= number_format($motor->price, 2) ?></span>
              <span style="font-size: 0.7em; font-weight: 500;">/ day</span>
            </div>

            <div class="info-box">
              <div class="info-item">
                <i class="fa-solid fa-user"></i>
                <span><strong>Owner:</strong> <?= esc($owner->full_name) ?></span>
              </div>
              <div class="info-item">
                <i class="fa-solid fa-phone"></i>
                <span><strong>Contact:</strong> <?= esc($owner->contact_number ?? 'N/A') ?></span>
              </div>
              <div class="info-item">
                <i class="fa-solid fa-briefcase"></i>
                <span><strong>Business:</strong> <?= esc($owner->business_name ?? 'N/A') ?></span>
              </div>
              <div class="info-item">
                <i class="fa-solid fa-box"></i>
                <span><strong>Available Units:</strong> <?= esc($motor->quantity) ?></span>
              </div>
            </div>

            <hr>

            <!-- RENTAL FORM -->
            <form class="rental-form" method="post" action="<?= base_url('tourist/submit-rental') ?>">
              <div class="form-title">
                <i class="fa-solid fa-file-lines"></i>
                Rental Details
              </div>

              <input type="hidden" name="motor_id" value="<?= $motor->motor_id ?>">

              <div class="form-group">
                <label>
                  <i class="fa-solid fa-calendar-days"></i> 
                  Rental Date
                </label>
                <input type="date" name="rental_date" id="rental_date" class="form-control" required>
              </div>

              <div class="form-group">
                <label>
                  <i class="fa-solid fa-calendar-check"></i> 
                  Return Date
                </label>
                <input type="date" name="return_date" id="return_date" class="form-control" required>
              </div>

              <div class="form-group">
                <label>
                  <i class="fa-solid fa-clock"></i> 
                  Rental Duration (Days)
                </label>
                <input type="number" name="rental_days" id="rental_days" class="form-control" min="1" readonly required>
              </div>

              <div class="form-group">
                <label>
                  <i class="fa-solid fa-layer-group"></i> 
                  Quantity (Max: <?= esc($motor->quantity) ?>)
                </label>
                <div class="quantity-control">
                  <button type="button" class="quantity-btn" id="decreaseQty">−</button>
                  <input type="number" name="quantity" id="quantity" class="form-control" min="1" max="<?= esc($motor->quantity) ?>" value="1" readonly required>
                  <button type="button" class="quantity-btn" id="increaseQty">+</button>
                </div>
              </div>

              <div class="total-display">
                <label>
                  <i class="fa-solid fa-receipt"></i> 
                  Total Amount
                </label>
                <div class="amount">
                  ₱<span id="total_amount_display">0.00</span>
                </div>
                <input type="hidden" name="total_amount" id="total_amount" required>
              </div>

              <button type="submit" class="btn btn-rent">
                <i class="fa-solid fa-key"></i> 
                Confirm Rental
              </button>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- ZOOM MODAL -->
<div class="modal fade" id="zoomModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-xl">
    <div class="modal-content">
      <div class="modal-img-wrapper">
        <img id="zoomImage" src="<?= base_url($mainImage) ?>" alt="Motor Image">
        <button type="button" class="modal-close-btn" data-bs-dismiss="modal">
          <i class="fa-solid fa-xmark"></i>
        </button>
      </div>
    </div>
  </div>
</div>

<!-- ✅ Local Bootstrap JS -->
<script src="<?= base_url('public/assets/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>

<script>
  // Change main image and update active thumbnail
  function changeMainImage(src, thumbnail) {
    document.getElementById('mainImage').src = src;
    document.getElementById('zoomImage').src = src;
    
    // Update active thumbnail
    document.querySelectorAll('.motor-thumbnails img').forEach(img => {
      img.classList.remove('active');
    });
    if (thumbnail) {
      thumbnail.classList.add('active');
    }
  }

  // Form elements
  const rentalDate = document.getElementById('rental_date');
  const returnDate = document.getElementById('return_date');
  const rentalDays = document.getElementById('rental_days');
  const totalAmount = document.getElementById('total_amount');
  const totalAmountDisplay = document.getElementById('total_amount_display');
  const pricePerDay = <?= $motor->price ?>;
  const quantity = document.getElementById('quantity');
  const maxQuantity = <?= $motor->quantity ?>;

  // Set minimum dates (today for rental, tomorrow for return)
  const today = new Date().toISOString().split('T')[0];
  rentalDate.min = today;
  rentalDate.value = today;

  // Update return date minimum when rental date changes
  rentalDate.addEventListener('change', function() {
    const selectedDate = new Date(this.value);
    selectedDate.setDate(selectedDate.getDate() + 1);
    returnDate.min = selectedDate.toISOString().split('T')[0];
    if (returnDate.value && returnDate.value <= this.value) {
      returnDate.value = selectedDate.toISOString().split('T')[0];
    }
    calculateRental();
  });

  // Calculate rental when dates change
  function calculateRental() {
    if (rentalDate.value && returnDate.value) {
      const start = new Date(rentalDate.value);
      const end = new Date(returnDate.value);
      let days = Math.ceil((end - start) / (1000 * 60 * 60 * 24));
      
      if (days < 1) {
        days = 1;
        // Auto-adjust return date if needed
        const newReturnDate = new Date(start);
        newReturnDate.setDate(newReturnDate.getDate() + 1);
        returnDate.value = newReturnDate.toISOString().split('T')[0];
      }
      
      rentalDays.value = days;
      updateTotal();
    }
  }

  // Update total amount
  function updateTotal() {
    const days = parseInt(rentalDays.value) || 0;
    const qty = parseInt(quantity.value) || 1;
    const total = (days * pricePerDay * qty).toFixed(2);
    totalAmount.value = total;
    totalAmountDisplay.textContent = parseFloat(total).toLocaleString('en-US', {
      minimumFractionDigits: 2,
      maximumFractionDigits: 2
    });
  }

  // Quantity buttons
  document.getElementById('decreaseQty').addEventListener('click', function() {
    let currentQty = parseInt(quantity.value);
    if (currentQty > 1) {
      quantity.value = currentQty - 1;
      updateTotal();
    }
  });

  document.getElementById('increaseQty').addEventListener('click', function() {
    let currentQty = parseInt(quantity.value);
    if (currentQty < maxQuantity) {
      quantity.value = currentQty + 1;
      updateTotal();
    }
  });

  // Update quantity button states
  quantity.addEventListener('input', function() {
    const decreaseBtn = document.getElementById('decreaseQty');
    const increaseBtn = document.getElementById('increaseQty');
    const currentQty = parseInt(this.value);
    
    decreaseBtn.disabled = currentQty <= 1;
    increaseBtn.disabled = currentQty >= maxQuantity;
    
    updateTotal();
  });

  // Event listeners
  rentalDate.addEventListener('change', calculateRental);
  returnDate.addEventListener('change', calculateRental);
  
  // Initial calculation
  calculateRental();

  // Form validation
  document.querySelector('.rental-form').addEventListener('submit', function(e) {
    if (!rentalDate.value || !returnDate.value || !quantity.value) {
      e.preventDefault();
      alert('Please fill in all required fields.');
      return false;
    }
    
    const days = parseInt(rentalDays.value);
    if (days < 1) {
      e.preventDefault();
      alert('Return date must be after rental date.');
      return false;
    }
  });
</script>

</body>
</html>

<?= $this->include('layout/footer') ?>