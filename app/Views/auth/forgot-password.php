<?= view('layout/home-header') ?>

<style>
    body {
        background: linear-gradient(135deg, #2c3e50, #4ca1af);
        min-height: 100vh;
        display: flex;
        flex-direction: column;
    }

    .forgot-container {
        flex: 1;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .forgot-card {
        background: #ffffff;
        width: 100%;
        max-width: 420px;
        padding: 30px;
        border-radius: 12px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
    }

    .forgot-card h3 {
        text-align: center;
        margin-bottom: 10px;
        font-weight: 600;
    }

    .forgot-card p {
        text-align: center;
        font-size: 14px;
        color: #666;
        margin-bottom: 25px;
    }

    .form-control {
        height: 45px;
        border-radius: 8px;
    }

    .btn-reset {
        background-color: #28a745;
        color: #fff;
        border-radius: 8px;
        height: 45px;
        font-weight: 600;
    }

    .btn-reset:hover {
        background-color: #218838;
    }

    .back-login {
        display: block;
        text-align: center;
        margin-top: 15px;
        font-size: 14px;
    }
</style>

<div class="forgot-container">
    <div class="forgot-card">
        <h3>Forgot Password</h3>
        <p>Enter your email address and we’ll send you a password reset link.</p>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger">
                <?= session()->getFlashdata('error') ?>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success">
                <?= session()->getFlashdata('success') ?>
            </div>
        <?php endif; ?>

        <form method="post" action="<?= base_url('forgot-password') ?>">
            <?= csrf_field() ?>

            <div class="form-group mb-3">
                <input
                    type="email"
                    name="email"
                    class="form-control"
                    placeholder="Enter your email"
                    required
                >
            </div>

            <button type="submit" class="btn btn-reset w-100">
                Send Reset Link
            </button>
        </form>

        <a href="<?= base_url('login') ?>" class="back-login">
            ← Back to Login
        </a>
    </div>
</div>

<?= view('layout/footer') ?>
