<?php if (session()->getFlashdata('success')): ?>
    <div class='flash-msg' style="color: green;">
        <?= session()->getFlashdata('success') ?>
    </div>
<?php endif; ?>

<?php if (session()->getFlashdata('error')): ?>
    <div class='flash-msg' style="color: red;">
        <?= session()->getFlashdata('error') ?>
    </div>
<?php endif; ?>

<?php if (isset($validation)): ?>
    <div class='flash-msg' style="color: red">
        <?= $validation->listErrors() ?>
    </div>
<?php endif; ?>