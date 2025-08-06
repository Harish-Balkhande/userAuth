<?= view('layout/header') ?>
<?= view('layout/flash') ?>

<h2>Register</h2>

<form method="POST" action="<?= site_url('register') ?>">
    <input type="text" name="username" placeholder="Username" required>
    <input type="password" name="password" placeholder="Password" required>
    <?= csrf_field() ?>
    <button type="submit">Register</button>
</form>

<p>Already have an account? <a href="<?= site_url('login') ?>">Login here</a>.</p>

<?= view('layout/footer') ?>
