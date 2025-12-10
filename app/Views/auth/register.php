<?php $this->extend('layout') ?>

<?php $this->section('content') ?>
<div class="login-container">
    <div class="login-card">
        <h1 class="login-title">Create Account</h1>
        <p class="login-subtitle">Register for a new account</p>
        
        <?php if (session()->getFlashdata('errors')): ?>
            <div class="alert alert-error">
                <?php foreach (session()->getFlashdata('errors') as $error): ?>
                    <div><?= $error ?></div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
        
        <form action="<?= base_url('register') ?>" method="post">
            <div class="form-group">
                <label class="form-label">Full Name</label>
                <input type="text" name="name" class="form-control" required value="<?= old('name') ?>">
            </div>
            
            <div class="form-group">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" required value="<?= old('email') ?>">
            </div>
            
            <div class="form-group">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            
            <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 1rem;">Register</button>
        </form>
        
        <p style="text-align: center; margin-top: 1.5rem; color: var(--gray-500);">
            Already have an account? <a href="<?= base_url('login') ?>" style="color: var(--primary); text-decoration: none;">Sign In</a>
        </p>
    </div>
</div>
<?php $this->endSection() ?>

