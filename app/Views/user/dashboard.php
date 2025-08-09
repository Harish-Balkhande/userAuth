<?= view('layout/header') ?>
<?= view('layout/flash') ?>

<h2>Dashboard</h2>

<table border="1" width="100%" cellpadding="8">
    <tr>
        <th>ID</th>
        <th>Username</th>
        <th>Actions</th>
    </tr>
    <?php foreach ($users as $user): ?>
        <tr>
            <td><?= esc($user['id']) ?></td>
            <td><?= esc($user['username']) ?></td>
            <td>
                <a href="<?= site_url('edit/' . $user['id']) ?>">Edit</a> |
                <a href="<?= site_url('delete/' . $user['id']) ?>" onclick="return confirm('Are you sure?')">Delete</a>
            </td>
        </tr>
    <?php endforeach; ?>
</table>

<?= view('layout/footer') ?>

