<?= $this->include('layout/home-header'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Camiguin Motor Rental</title>

    <!-- ✅ Bootstrap & FontAwesome -->
    <link href="<?= base_url('public/assets/bootstrap/css/bootstrap.min.css') ?>" rel="stylesheet">
    <link href="<?= base_url('public/assets/fontawesome/css/all.min.css') ?>" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">

    <style>
        body {
            background: #f4f4f9;
            font-family: 'Roboto', sans-serif;
        }

        header {
            background: linear-gradient(135deg, #2c3e50, #4ca1af);
            color: #fff;
            padding: 15px 20px;
        }

        header h1 {
            font-size: 22px;
            margin: 0;
        }

        nav a {
            color: #fff;
            margin-left: 15px;
            text-decoration: none;
            font-weight: 500;
        }

        nav a:hover {
            text-decoration: underline;
        }

        .login-container {
            max-width: 400px;
            margin: 80px auto;
            background: #fff;
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.2);
        }

        .login-container h2 {
            text-align: center;
            color: #2c3e50;
            margin-bottom: 25px;
            font-weight: bold;
        }

        .input-group-text {
            background-color: #4ca1af;
            color: #fff;
            border: none;
        }

        .btn-login {
            width: 100%;
            background: #4ca1af;
            border: none;
            padding: 10px;
            border-radius: 6px;
            color: white;
            font-size: 16px;
            font-weight: 500;
        }

        .btn-login:hover {
            background: #2c3e50;
        }

        .extra-links {
            text-align: center;
            margin-top: 15px;
        }

        .extra-links a {
            color: #4ca1af;
            text-decoration: none;
        }

        .extra-links a:hover {
            text-decoration: underline;
        }

        @media (max-width: 576px) {
            header {
                flex-direction: column;
                text-align: center;
            }
            nav a {
                display: block;
                margin: 8px 0;
            }
            .login-container {
                margin: 40px 15px;
            }
        }
    </style>
</head>
<body>



    <!-- ✅ Login Box -->
    <div class="login-container">
        <h2><i class="fas fa-motorcycle me-2"></i>Login</h2>

        <?php if(session()->getFlashdata('error')): ?>
            <div class="alert alert-danger text-center"><?= session()->getFlashdata('error') ?></div>
        <?php endif; ?>

        <?php if(session()->getFlashdata('success')): ?>
            <div class="alert alert-success text-center"><?= session()->getFlashdata('success') ?></div>
        <?php endif; ?>

        <form method="post" action="<?= base_url('login') ?>">
            <div class="mb-3 input-group">
                <span class="input-group-text"><i class="fas fa-user"></i></span>
                <input type="text" class="form-control" name="username" placeholder="Enter your username" required>
            </div>

            <div class="mb-3 input-group">
                <span class="input-group-text"><i class="fas fa-lock"></i></span>
                <input type="password" class="form-control" name="password" placeholder="Enter your password" required>
            </div>

            <button type="submit" class="btn-login">Login</button>
        </form>

        <div class="extra-links mt-3">
            <p><a href="<?= base_url('forgot-password') ?>">Forgot Password?</a></p>
            <p>Don't have an account? <a href="<?= base_url('register') ?>">Register here</a></p>
        </div>
    </div>

    <!-- ✅ Footer Include -->
    <?= $this->include('layout/footer'); ?>

    <!-- ✅ Bootstrap JS -->
    <script src="<?= base_url('public/assets/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
</body>
</html>
