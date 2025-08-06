<?= view('layout/header') ?>
<?= view('layout/flash') ?>

<h2>Create New User</h2>

<form method="POST">
    <input type="text" name="username" placeholder="Username" required>
    <input type="password" name="password" placeholder="Password" required>
    <?= csrf_field() ?>
    <button type="submit">Create</button>
</form>

<p><a href="<?= site_url('dashboard') ?>">← Back to Dashboard</a></p>

<?= view('layout/footer') ?>
