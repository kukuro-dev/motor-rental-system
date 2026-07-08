<?= $this->include('layout/home-header'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register - Camiguin Motor Rental</title>

  <!-- ✅ Local Bootstrap & Font Awesome -->
  <link rel="stylesheet" href="<?= base_url('public/assets/bootstrap/css/bootstrap.min.css') ?>">
  <link rel="stylesheet" href="<?= base_url('public/assets/fontawesome/css/all.min.css') ?>">

  <style>
    body {
      background: #f4f4f9;
      font-family: 'Roboto', sans-serif;
      color: #333;
    }

    header {
      background: linear-gradient(135deg, #2c3e50, #4ca1af);
      color: #fff;
      padding: 15px 25px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      flex-wrap: wrap;
    }

    header h1 {
      font-size: 1.3rem;
      margin-bottom: 8px;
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

    .container {
      max-width: 500px;
      margin: 60px auto;
      background: #fff;
      padding: 25px;
      border-radius: 12px;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
    }

    h2 {
      text-align: center;
      margin-bottom: 25px;
      color: #2c3e50;
      font-weight: 700;
      font-size: 1.6rem;
    }

    .form-label {
      font-weight: 500;
    }

    .input-group-text {
      background: #4ca1af;
      color: white;
      border: none;
    }

    button[type="submit"] {
      background: #2c3e50;
      border: none;
      font-size: 1rem;
      padding: 12px;
      border-radius: 6px;
      color: white;
      width: 100%;
    }

    button[type="submit"]:hover {
      background: #4ca1af;
    }

    .message, .error, .success {
      text-align: center;
      margin-top: 10px;
    }

    .error { color: red; }
    .success { color: green; }

    /* ✅ Mobile adjustments */
    @media (max-width: 576px) {
      header {
        flex-direction: column;
        text-align: center;
      }
      nav a {
        display: inline-block;
        margin: 5px;
      }
      .container {
        width: 90%;
        padding: 20px;
      }
      h2 {
        font-size: 1.4rem;
      }
    }
  </style>
</head>
<body>



  <div class="container">
    <h2><i class="fa-solid fa-user-plus"></i> Create an Account</h2>

    <?php if(session()->getFlashdata('error')): ?>
      <p class="error"><?= session()->getFlashdata('error') ?></p>
    <?php endif; ?>

    <?php if(session()->getFlashdata('success')): ?>
      <p class="success"><?= session()->getFlashdata('success') ?></p>
    <?php endif; ?>

    <form method="post" action="<?= base_url('register') ?>" id="registerForm">
      <!-- User Type -->
      <div class="mb-3">
        <label for="user_type" class="form-label">Register As</label>
        <div class="input-group">
          <span class="input-group-text"><i class="fa-solid fa-users"></i></span>
          <select class="form-select" name="user_type" id="user_type" required>
            <option value="tourist">Tourist</option>
            <option value="owner">Owner</option>
          </select>
        </div>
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
        <div class="mb-3">
          <label class="form-label">Business Name</label>
          <div class="input-group">
            <span class="input-group-text"><i class="fa-solid fa-building"></i></span>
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
            <input type="number" class="form-control" name="total_motors_available" min="0" placeholder="0">
          </div>
        </div>
      </div>

      <!-- Email -->
      <div class="mb-3">
        <label class="form-label">Email</label>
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
          <input type="text" class="form-control" name="contact_number" placeholder="09XXXXXXXXX">
        </div>
      </div>

      <!-- Username -->
      <div class="mb-3">
        <label class="form-label">Username</label>
        <div class="input-group">
          <span class="input-group-text"><i class="fa-solid fa-user-circle"></i></span>
          <input type="text" class="form-control" name="username" placeholder="Enter your username" required>
        </div>
      </div>

      <!-- Password -->
      <div class="mb-3">
        <label class="form-label">Password</label>
        <div class="input-group">
          <span class="input-group-text"><i class="fa-solid fa-lock"></i></span>
          <input type="password" class="form-control" name="password" placeholder="Enter password" required>
        </div>
      </div>

      <button type="submit" class="btn btn-primary mt-3">
        <i class="fa-solid fa-right-to-bracket"></i> Register
      </button>
    </form>

    <div class="message mt-3">
      <p>Already have an account? <a href="<?= base_url('login') ?>">Login here</a></p>
    </div>
  </div>

  <!-- ✅ Shared Footer -->
  <?= $this->include('layout/footer'); ?>

  <script src="<?= base_url('public/assets/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
  <script>
    // ✅ Toggle owner fields based on dropdown
    document.getElementById('user_type').addEventListener('change', function() {
      const ownerFields = document.getElementById('ownerFields');
      ownerFields.style.display = this.value === 'owner' ? 'block' : 'none';
    });
  </script>

</body>
</html>
