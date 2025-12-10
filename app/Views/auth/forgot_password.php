<?php $this->extend('layout') ?>

<?php $this->section('content') ?>
<div class="login-container">
    <div class="login-card">
        <h1 class="login-title">Forgot Password</h1>
        <p class="login-subtitle">Enter your email to receive a password reset link</p>
        
        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-error">
                <?= esc(session()->getFlashdata('error')) ?>
            </div>
        <?php endif; ?>
        
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success">
                <?= esc(session()->getFlashdata('success')) ?>
            </div>
        <?php endif; ?>
        
        <form action="<?= base_url('auth/forgot-password') ?>" method="post">
            <div class="form-group">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" required value="<?= old('email') ?>">
            </div>
            
            <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 1rem;">Send Reset Link</button>
        </form>
        
        <p style="text-align: center; margin-top: 1.5rem; color: var(--gray-500);">
            <a href="<?= base_url('login') ?>" style="color: var(--primary); text-decoration: none;">Back to Login</a>
        </p>
    </div>
</div>
<?php $this->endSection() ?>

