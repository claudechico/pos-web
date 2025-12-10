<?php $this->extend('layout') ?>

<?php $this->section('content') ?>
<div class="login-container">
    <div class="login-card">
        <h1 class="login-title">POS System</h1>
        <p class="login-subtitle">Sign in to your account</p>
        
        <?php 
        $error = session()->getFlashdata('error');
        $success = session()->getFlashdata('success');
        ?>
        <?php if ($error): ?>
            <div class="alert alert-error">
                <?= esc($error) ?>
            </div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="alert alert-success">
                <?= esc($success) ?>
            </div>
        <?php endif; ?>
        
        <form action="<?= base_url('login') ?>" method="post">
            <div class="form-group">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" required value="<?= old('email') ?>">
            </div>
            
            <div class="form-group">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            
            <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 1rem;">Sign In</button>
        </form>
        
        <p style="text-align: center; margin-top: 1.5rem; color: var(--gray-500);">
            <a href="<?= base_url('auth/forgot-password') ?>" style="color: var(--primary); text-decoration: none;">Forgot Password?</a>
        </p>
        <p style="text-align: center; margin-top: 0.5rem; color: var(--gray-500);">
            Don't have an account? <a href="<?= base_url('register') ?>" style="color: var(--primary); text-decoration: none;">Register</a>
        </p>
    </div>
</div>
<?php $this->endSection() ?>

