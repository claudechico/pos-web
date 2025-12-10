<?php $this->extend('layout') ?>

<?php $this->section('content') ?>
<div class="login-container">
    <div class="login-card">
        <h1 class="login-title">Reset Password</h1>
        <p class="login-subtitle">Enter your new password</p>
        
        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-error">
                <?= esc(session()->getFlashdata('error')) ?>
            </div>
        <?php endif; ?>
        
        <form action="<?= base_url('auth/reset-password') ?>" method="post">
            <input type="hidden" name="token" value="<?= esc($token ?? '') ?>">
            
            <div class="form-group">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" required value="<?= old('email') ?>">
            </div>
            
            <div class="form-group">
                <label class="form-label">New Password</label>
                <input type="password" name="password" class="form-control" required minlength="6">
            </div>
            
            <div class="form-group">
                <label class="form-label">Confirm Password</label>
                <input type="password" name="confirm_password" class="form-control" required minlength="6">
            </div>
            
            <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 1rem;">Reset Password</button>
        </form>
        
        <p style="text-align: center; margin-top: 1.5rem; color: var(--gray-500);">
            <a href="<?= base_url('login') ?>" style="color: var(--primary); text-decoration: none;">Back to Login</a>
        </p>
    </div>
</div>
<?php $this->endSection() ?>

