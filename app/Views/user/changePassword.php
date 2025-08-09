<h2>Change Password</h2>

<?= view('layout/flash') ?>

<form action="<?= site_url('change-password') ?>" method="POST">
    <label>Old Password:</label><br>
    <input type="password" name="old_password" required><br><br>

    <label>New Password:</label><br>
    <input type="password" name="new_password" required><br><br>

    <label>Confirm New Password:</label><br>
    <input type="password" name="confirm_password" required><br><br>

    <?= csrf_field() ?>
    <button type="submit">Change Password</button>
</form>
