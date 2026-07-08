<?= view('layout/home-header') ?>

<div class="forgot-container">
    <div class="forgot-card">
        <h3>Reset Password</h3>

        <form method="post" action="<?= base_url('reset-password') ?>">
            <?= csrf_field() ?>
            <input type="hidden" name="token" value="<?= esc($token) ?>">

            <input type="password" name="password"
                   class="form-control mb-3"
                   placeholder="New Password" required>

            <button class="btn btn-reset w-100">
                Update Password
            </button>
        </form>
    </div>
</div>

<?= view('layout/footer') ?>
