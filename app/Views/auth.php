<?= $this->extend('layout') ?>
<?= $this->section('section') ?>
<div class="d-grid">
    <a href="<?= base_url('loginForm') ?>" class="w-100">
        <button class="btn-solid theme-primary btn-lg mt-5 mb-5 w-100" type="button">Login</button>
    </a>
    <a href="<?= base_url('registrationForm') ?>" class="w-100">
        <button class="btn-solid theme-success btn-lg w-100" type="button">Register</button>
    </a>
</div>
<?= $this->endSection() ?>