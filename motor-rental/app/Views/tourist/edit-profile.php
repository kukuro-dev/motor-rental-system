<?= $this->include('layout/tourist-header') ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Profile | Adventure Motorbike</title>
    <link rel="stylesheet" href="<?= base_url('public/assets/bootstrap/css/bootstrap.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('public/assets/fontawesome/css/all.min.css') ?>">
    <style>
        body {
            background: linear-gradient(135deg, #2c3e50, #4ca1af); 
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 0;
        }

        header {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            z-index: 9999;
            background-color: #fff;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .main-content {
            padding-top: 120px;
            padding-bottom: 40px;
        }

        .profile-container {
            max-width: 700px;
            margin: auto;
            background: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
        }

        .profile-container h3 {
            font-weight: 600;
            color: #003366;
            margin-bottom: 25px;
            text-align: center;
        }

        .form-label {
            font-weight: 500;
            color: #333;
        }

        .input-group-text {
            background: #0b5b6f;
            color: #fff;
            border: none;
        }

        .form-control:focus {
            border-color: #007bff;
            box-shadow: 0 0 5px rgba(0, 123, 255, 0.5);
        }

        .btn-save {
            background-color: #f63346ff;
            border: none;
            padding: 10px 30px;
            font-weight: 600;
            border-radius: 50px;
            transition: 0.3s;
        }

        .btn-save:hover {
            background-color: #0056b3;
        }

        .alert {
            margin-bottom: 20px;
        }
    </style>
</head>
<body>

<div class="main-content">
    <div class="container">
        <div class="profile-container">
            <h3>Edit Tourist Profile</h3>

            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
            <?php elseif (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
            <?php endif; ?>

            <form action="<?= base_url('tourist/update-profile') ?>" method="POST">
                <div class="mb-3 input-group">
                    <span class="input-group-text"><i class="fas fa-user"></i></span>
                    <input type="text" name="full_name" value="<?= esc($tourist->full_name) ?>" class="form-control" placeholder="Full Name" required>
                </div>

                <div class="mb-3 input-group">
                    <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                    <input type="email" name="email" value="<?= esc($tourist->email) ?>" class="form-control" placeholder="Email" required>
                </div>

                <div class="mb-3 input-group">
                    <span class="input-group-text"><i class="fas fa-phone"></i></span>
                    <input type="text" name="contact_number" value="<?= esc($tourist->contact_number) ?>" class="form-control" placeholder="Contact Number" required>
                </div>

                <div class="mb-3 input-group">
                    <span class="input-group-text"><i class="fas fa-hotel"></i></span>
                    <input type="text" name="place_stayed" value="<?= esc($tourist->place_stayed) ?>" class="form-control" placeholder="Place Stayed" required>
                </div>

                <div class="mb-3 input-group">
                    <span class="input-group-text"><i class="fas fa-map-marker-alt"></i></span>
                    <input type="text" name="pickup_location" value="<?= esc($tourist->pickup_location) ?>" class="form-control" placeholder="Pickup Location" required>
                </div>

                <div class="mb-3 input-group">
                    <span class="input-group-text"><i class="fas fa-user-circle"></i></span>
                    <input type="text" name="username" value="<?= esc($tourist->username) ?>" class="form-control" placeholder="Username" required>
                </div>

                <div class="mb-3 input-group">
                    <span class="input-group-text"><i class="fas fa-lock"></i></span>
                    <input type="password" name="password" value="<?= esc($tourist->password) ?>" class="form-control" placeholder="Password" required>
                </div>

                <div class="text-center mt-4">
                    <button type="submit" class="btn btn-save"><i class="fas fa-save me-2"></i>Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?= $this->include('layout/footer') ?>

<!-- Bootstrap JS -->
<script src="<?= base_url('public/assets/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
</body>
</html>
