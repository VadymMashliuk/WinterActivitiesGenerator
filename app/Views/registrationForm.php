<?= $this->extend('layout') ?>
<?= $this->section('section') ?>
<form action="<?= base_url('register') ?>" method="post">
    <?= csrf_field() ?>
    <label class="form-label" for="username">Create a username</label>
    <input class="form-control" type="text" id="username" name="username" required>
    <label class="form-label" for="password">Create a password</label>
    <input class="form-control" type="password" id="password" name="password" required>
    <button type="submit" class="btn btn-primary">Register</button>
</form>
<?= $this->endSection() ?>