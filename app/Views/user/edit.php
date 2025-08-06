<?= view('layout/header') ?>

<h2>Edit User</h2>

<form method="POST" action="<?= site_url('register') ?>">
    <input type="text" name="username" value="<?= esc($user['username']) ?>" required>
    <?= csrf_field() ?>
    <button type="submit">Update</button>
</form>

<p><a href="<?= site_url('dashboard') ?>">← Back to Dashboard</a></p>

<?= view('layout/footer') ?>
