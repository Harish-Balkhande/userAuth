
<?= view('layout/header') ?>
<?= view('layout/flash') ?>
<h2>Login</h2>

<?php if (isset($validation)): ?>
    <div style="color: red">
        <?= $validation->listErrors() ?>
    </div>
<?php endif; ?>

<form method="POST" action="<?= site_url('login') ?>">
    <table>
        <tr><td>Name</td><td>:<input type="text" name="username" required></td></tr>
        <tr><td>Password</td><td>:<input type="password" name="password" required></td></tr>
    </table>
    <?= csrf_field() ?>
    <button type="submit">Login</button>
</form>

<p>Don't have an account? <a href="<?= site_url('register') ?>">Register here</a>.</p>

<?= view('layout/footer') ?>
