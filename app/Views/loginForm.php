<?= $this->extend('layout') ?>
<?= $this->section('section') ?>
<form action="<?= base_url('login') ?>" method="post">
    <?= csrf_field() ?>
    <label class="form-label" for="username">Enter your username</label>
    <input class="form-control" type="text" id="username" name="username" required>
    <label class="form-label" for="password">Enter your password</label>
    <input class="form-control" type="password" id="password" name="password" required>
    <button type="submit" class="btn btn-primary">Login</button>
</form>
<?= $this->endSection() ?>