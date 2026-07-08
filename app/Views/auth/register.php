<?= $this->include('layout/home-header') ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register - Camiguin Motor Rental</title>

  <link rel="stylesheet" href="<?= base_url('public/assets/bootstrap/css/bootstrap.min.css') ?>">
  <link rel="stylesheet" href="<?= base_url('public/assets/fontawesome/css/all.min.css') ?>">

  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      background: linear-gradient(135deg, #2c3e50, #4ca1af);
      font-family: 'Poppins', sans-serif;
      min-height: 100vh;
      position: relative;
      overflow-x: hidden;
    }

    /* Animated Background Elements */
    body::before,
    body::after {
      content: '';
      position: fixed;
      border-radius: 50%;
      z-index: 0;
      opacity: 0.08;
    }

    body::before {
      width: 600px;
      height: 600px;
      background: white;
      top: -150px;
      right: -150px;
      animation: float 25s infinite ease-in-out;
    }

    body::after {
      width: 400px;
      height: 400px;
      background: white;
      bottom: -100px;
      left: -100px;
      animation: float 20s infinite ease-in-out reverse;
    }

    @keyframes float {
      0%, 100% { transform: translateY(0) translateX(0) rotate(0deg); }
      50% { transform: translateY(-80px) translateX(80px) rotate(180deg); }
    }

    /* ========== MAIN CONTENT ========== */
    .main-content {
      padding-top: 140px;
      padding-bottom: 60px;
      position: relative;
      z-index: 1;
    }

    /* Wider container, split into side panel + form panel */
    .register-container {
      max-width: 1050px;
      margin: auto;
      background: rgba(255, 255, 255, 0.98);
      backdrop-filter: blur(15px);
      border-radius: 30px;
      box-shadow: 0 25px 70px rgba(0, 0, 0, 0.3);
      animation: slideUp 0.7s ease-out;
      display: flex;
      align-items: stretch;
      overflow: hidden;
    }

    @keyframes slideUp {
      from {
        opacity: 0;
        transform: translateY(40px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    /* ========== SIDE PANEL ========== */
    .register-side-panel {
      flex: 0 0 34%;
      min-width: 0;
      background: linear-gradient(135deg, #20c997 0%, #28a745 100%);
      color: #fff;
      padding: 50px 35px;
      display: flex;
      flex-direction: column;
      justify-content: center;
      position: relative;
      overflow: hidden;
    }

    .register-side-panel::before,
    .register-side-panel::after {
      content: '';
      position: absolute;
      border-radius: 50%;
      background: rgba(255, 255, 255, 0.12);
      pointer-events: none;
    }

    .register-side-panel::before {
      width: 240px;
      height: 240px;
      top: -70px;
      left: -70px;
    }

    .register-side-panel::after {
      width: 190px;
      height: 190px;
      bottom: -50px;
      right: -50px;
    }

    .register-side-panel .side-icon {
      width: 75px;
      height: 75px;
      background: rgba(255, 255, 255, 0.2);
      border-radius: 20px;
      display: flex;
      align-items: center;
      justify-content: center;
      margin-bottom: 22px;
      position: relative;
      z-index: 1;
    }

    .register-side-panel .side-icon i {
      font-size: 34px;
      color: #fff;
    }

    .register-side-panel h3 {
      font-size: 26px;
      font-weight: 700;
      margin-bottom: 14px;
      position: relative;
      z-index: 1;
    }

    .register-side-panel p {
      font-size: 14px;
      line-height: 1.7;
      opacity: 0.95;
      margin-bottom: 28px;
      position: relative;
      z-index: 1;
    }

    .register-side-panel .side-features {
      list-style: none;
      position: relative;
      z-index: 1;
    }

    .register-side-panel .side-features li {
      display: flex;
      align-items: center;
      gap: 12px;
      margin-bottom: 16px;
      font-size: 13.5px;
    }

    .register-side-panel .side-features li i {
      font-size: 15px;
      background: rgba(255, 255, 255, 0.2);
      width: 30px;
      height: 30px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
    }

    /* ========== FORM PANEL ========== */
    .register-form-panel {
      flex: 1;
      min-width: 0;
      padding: 50px 45px;
    }

    .register-header {
      text-align: center;
      margin-bottom: 40px;
    }

    .register-header .icon-circle {
      width: 100px;
      height: 100px;
      background: linear-gradient(135deg, #20c997 0%, #28a745 100%);
      border-radius: 50%;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      margin-bottom: 20px;
      box-shadow: 0 15px 40px rgba(102, 126, 234, 0.4);
      animation: pulse 2s infinite;
    }

    @keyframes pulse {
      0%, 100% { transform: scale(1); }
      50% { transform: scale(1.05); }
    }

    .register-header .icon-circle i {
      font-size: 45px;
      color: white;
    }

    h2 {
      font-weight: 700;
      background: linear-gradient(135deg, #20c997 0%, #28a745 100%);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
      margin-bottom: 10px;
      font-size: 34px;
    }

    .register-subtitle {
      color: #666;
      font-size: 15px;
      margin-bottom: 0;
    }

    .form-label {
      font-weight: 600;
      color: #333;
      margin-bottom: 8px;
      font-size: 14px;
      display: block;
    }

    .input-group {
      position: relative;
      display: flex;
      align-items: stretch;
      border-radius: 12px;
      overflow: hidden;
      box-shadow: 0 3px 10px rgba(0, 0, 0, 0.08);
      transition: all 0.3s ease;
      margin-bottom: 20px;
    }

    .input-group:focus-within {
      box-shadow: 0 5px 20px rgba(102, 126, 234, 0.3);
      transform: translateY(-2px);
    }

    .input-group-text {
      background: linear-gradient(135deg, #20c997 0%, #28a745 100%);
      color: #fff;
      border: none;
      padding: 14px 18px;
      min-width: 55px;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .input-group-text i {
      font-size: 17px;
    }

    .form-control,
    .form-select {
      border: 2px solid #e0e0e0;
      border-left: none;
      padding: 13px 16px;
      font-size: 15px;
      transition: all 0.3s ease;
      background: white;
    }

    .form-control:focus,
    .form-select:focus {
      border-color: #667eea;
      box-shadow: none;
      outline: none;
    }

    .form-select {
      cursor: pointer;
    }

    #ownerFields {
      background: linear-gradient(135deg, rgba(102, 126, 234, 0.05), rgba(118, 75, 162, 0.05));
      padding: 25px;
      border-radius: 15px;
      margin-bottom: 20px;
      border: 2px dashed rgba(102, 126, 234, 0.3);
      animation: fadeIn 0.5s ease-out;
    }

    @keyframes fadeIn {
      from { opacity: 0; }
      to { opacity: 1; }
    }

    .owner-fields-title {
      color: #667eea;
      font-weight: 600;
      font-size: 16px;
      margin-bottom: 20px;
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .owner-fields-title i {
      font-size: 20px;
    }

    button[type="submit"] {
      background: linear-gradient(135deg, #20c997 0%, #28a745 100%);
      border: none;
      font-size: 18px;
      padding: 16px;
      border-radius: 50px;
      color: white;
      width: 100%;
      font-weight: 700;
      transition: all 0.3s ease;
      box-shadow: 0 10px 30px rgba(102, 126, 234, 0.4);
      margin-top: 10px;
    }

    button[type="submit"]:hover {
      transform: translateY(-3px);
      box-shadow: 0 15px 40px rgba(102, 126, 234, 0.5);
    }

    button[type="submit"] i {
      margin-right: 10px;
    }

    .message {
      text-align: center;
      margin-top: 25px;
      color: #666;
      font-size: 15px;
    }

    .message a {
      color: #667eea;
      font-weight: 600;
      text-decoration: none;
      transition: color 0.3s;
    }

    .message a:hover {
      color: #764ba2;
      text-decoration: underline;
    }

    .error,
    .success {
      text-align: center;
      padding: 15px 20px;
      border-radius: 12px;
      margin-bottom: 25px;
      font-weight: 500;
      font-size: 15px;
      animation: slideDown 0.4s ease-out;
    }

    @keyframes slideDown {
      from {
        opacity: 0;
        transform: translateY(-10px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .error {
      background: linear-gradient(135deg, #ff6b6b, #ee5a6f);
      color: white;
      border: none;
    }

    .success {
      background: linear-gradient(135deg, #51cf66, #37b24d);
      color: white;
      border: none;
    }

    /* User Type Cards */
    .user-type-selector {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 15px;
      margin-bottom: 25px;
    }

    .user-type-card {
      position: relative;
      padding: 20px;
      border: 3px solid #e0e0e0;
      border-radius: 15px;
      text-align: center;
      cursor: pointer;
      transition: all 0.3s ease;
      background: white;
    }

    .user-type-card:hover {
      border-color: #00ef94ff;
      transform: translateY(-3px);
      box-shadow: 0 8px 20px rgba(102, 126, 234, 0.2);
    }

    .user-type-card.active {
      border-color: #179c69ff;
      background: linear-gradient(135deg, rgba(102, 126, 234, 0.1), rgba(118, 75, 162, 0.1));
    }

    .user-type-card input[type="radio"] {
      display: none;
    }

    .user-type-card i {
      font-size: 35px;
      color: #667eea;
      margin-bottom: 10px;
    }

    .user-type-card .type-label {
      font-weight: 600;
      color: #333;
      font-size: 16px;
    }

    /* Responsive Design */
    @media (max-width: 900px) {
      .register-side-panel {
        display: none;
      }
    }

    @media (max-width: 768px) {
      .register-form-panel {
        padding: 40px 30px;
      }

      .register-container {
        border-radius: 25px;
        margin: 0 15px;
      }

      h2 {
        font-size: 28px;
      }

      .register-header .icon-circle {
        width: 85px;
        height: 85px;
      }

      .register-header .icon-circle i {
        font-size: 38px;
      }

      .user-type-selector {
        grid-template-columns: 1fr;
      }

      #ownerFields {
        padding: 20px;
      }

      .main-content {
        padding-top: 120px;
      }
    }

    @media (max-width: 480px) {
      .register-form-panel {
        padding: 30px 20px;
      }

      h2 {
        font-size: 24px;
      }

      button[type="submit"] {
        font-size: 16px;
        padding: 14px;
      }

      .input-group-text {
        padding: 12px 15px;
        min-width: 50px;
      }

      .form-control,
      .form-select {
        font-size: 14px;
      }
    }
  </style>
</head>
<body>

  <!-- ========== MAIN CONTENT ========== -->
  <div class="main-content">
    <div class="register-container">

      <!-- Side Panel (hidden on smaller screens) -->
      <div class="register-side-panel">
        <div class="side-icon">
          <i class="fa-solid fa-motorcycle"></i>
        </div>
        <h3>Join Camiguin Motor Rental</h3>
        <p>Create an account to book rides as a tourist or list your motors as an owner. It only takes a minute.</p>
        <ul class="side-features">
          <li><i class="fa-solid fa-check"></i> Fast, easy registration</li>
          <li><i class="fa-solid fa-shield-alt"></i> Your info stays secure</li>
          <li><i class="fa-solid fa-motorcycle"></i> Tourist or Owner accounts</li>
        </ul>
      </div>

      <!-- Register Form Panel -->
      <div class="register-form-panel">
        <div class="register-header">
          <div class="icon-circle">
            <i class="fa-solid fa-user-plus"></i>
          </div>
          <h2>Create an Account</h2>
          <p class="register-subtitle">Join our community and start your adventure</p>
        </div>

        <?php if(session()->getFlashdata('error')): ?>
          <div class="error">
            <i class="fas fa-exclamation-circle me-2"></i>
            <?= session()->getFlashdata('error') ?>
          </div>
        <?php endif; ?>

        <?php if(session()->getFlashdata('success')): ?>
          <div class="success">
            <i class="fas fa-check-circle me-2"></i>
            <?= session()->getFlashdata('success') ?>
          </div>
        <?php endif; ?>

        <form method="post" action="<?= base_url('register') ?>" id="registerForm">
          
          <!-- User Type Cards -->
          <label class="form-label">Register As</label>
          <div class="user-type-selector">
            <label class="user-type-card active" id="touristCard">
              <input type="radio" name="user_type" value="tourist" checked>
              <i class="fa-solid fa-user"></i>
              <div class="type-label">Tourist</div>
            </label>
            <label class="user-type-card" id="ownerCard">
              <input type="radio" name="user_type" value="owner">
              <i class="fa-solid fa-briefcase"></i>
              <div class="type-label">Owner</div>
            </label>
          </div>

          <!-- Full Name -->
          <div class="mb-3">
            <label class="form-label">Full Name</label>
            <div class="input-group">
              <span class="input-group-text"><i class="fa-solid fa-user"></i></span>
              <input type="text" class="form-control" name="full_name" placeholder="Enter your full name" required>
            </div>
          </div>

          <!-- Owner-only fields -->
          <div id="ownerFields" style="display:none;">
            <div class="owner-fields-title">
              <i class="fa-solid fa-building"></i>
              Business Information
            </div>
            
            <div class="mb-3">
              <label class="form-label">Business Name</label>
              <div class="input-group">
                <span class="input-group-text"><i class="fa-solid fa-store"></i></span>
                <input type="text" class="form-control" name="business_name" placeholder="Your business name">
              </div>
            </div>

            <div class="mb-3">
              <label class="form-label">Business Address</label>
              <div class="input-group">
                <span class="input-group-text"><i class="fa-solid fa-location-dot"></i></span>
                <input type="text" class="form-control" name="business_address" placeholder="Your business address">
              </div>
            </div>

            <div class="mb-3">
              <label class="form-label">Total Motors Available</label>
              <div class="input-group">
                <span class="input-group-text"><i class="fa-solid fa-motorcycle"></i></span>
                <input type="number" class="form-control" name="total_motors_available" min="0" placeholder="Number of available motors">
              </div>
            </div>
          </div>

          <!-- Email -->
          <div class="mb-3">
            <label class="form-label">Email Address</label>
            <div class="input-group">
              <span class="input-group-text"><i class="fa-solid fa-envelope"></i></span>
              <input type="email" class="form-control" name="email" placeholder="example@gmail.com" required>
            </div>
          </div>

          <!-- Contact -->
          <div class="mb-3">
            <label class="form-label">Contact Number</label>
            <div class="input-group">
              <span class="input-group-text"><i class="fa-solid fa-phone"></i></span>
              <input type="text" class="form-control" name="contact_number" placeholder="09XXXXXXXXX" required>
            </div>
          </div>

          <!-- Username -->
          <div class="mb-3">
            <label class="form-label">Username</label>
            <div class="input-group">
              <span class="input-group-text"><i class="fa-solid fa-user-circle"></i></span>
              <input type="text" class="form-control" name="username" placeholder="Choose a username" required>
            </div>
          </div>

          <!-- Password -->
          <div class="mb-3">
            <label class="form-label">Password</label>
            <div class="input-group">
              <span class="input-group-text"><i class="fa-solid fa-lock"></i></span>
              <input type="password" class="form-control" name="password" id="passwordField" placeholder="Create a strong password" required>
            </div>
          </div>

          <button type="submit" class="btn btn-primary">
            <i class="fa-solid fa-right-to-bracket"></i> Create Account
          </button>
        </form>

        <div class="message">
          <p>Already have an account? <a href="<?= base_url('login') ?>">Login here</a></p>
        </div>
      </div>

    </div>
  </div>

  <?= $this->include('layout/footer'); ?>

  <script src="<?= base_url('public/assets/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
  <script>
    // User type card selection
    const touristCard = document.getElementById('touristCard');
    const ownerCard = document.getElementById('ownerCard');
    const ownerFields = document.getElementById('ownerFields');
    const userTypeInputs = document.querySelectorAll('input[name="user_type"]');

    userTypeInputs.forEach(input => {
      input.addEventListener('change', function() {
        if (this.value === 'tourist') {
          touristCard.classList.add('active');
          ownerCard.classList.remove('active');
          ownerFields.style.display = 'none';
        } else {
          ownerCard.classList.add('active');
          touristCard.classList.remove('active');
          ownerFields.style.display = 'block';
        }
      });
    });

    // Auto-hide alerts
    setTimeout(function() {
      const alerts = document.querySelectorAll('.error, .success');
      alerts.forEach(alert => {
        alert.style.transition = 'opacity 0.5s ease';
        alert.style.opacity = '0';
        setTimeout(() => alert.remove(), 500);
      });
    }, 5000);
  </script>

</body>
</html>