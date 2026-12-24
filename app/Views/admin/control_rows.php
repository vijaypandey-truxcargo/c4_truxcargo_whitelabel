<?php
if (empty($count)) {
    $count = 0;
}

foreach ($code as $key):
    $count++;
?>
    <tr class="active">
        <td><?= $count; ?></td>
        <td><?= $key->type; ?></td>
        <td><?= $key->role_name; ?></td>
        <td><?= $key->permission; ?></td>
        <td width="18%">
            <?php if(in_array("Add Access Control", $GLOBALS['permission'])): ?>
                <?= anchor("admin/control/edit/{$key->id}", 'Edit', ['class' => 'btn btn-primary col-md-4']); ?>
                <?= form_open('admin/control/delete', ['onsubmit' => 'return validate(this);']); ?>
                    <?= form_hidden('id', $key->id); ?>
                    <?= form_submit([
                        'name' => 'submit',
                        'value' => 'Delete',
                        'class' => 'btn btn-danger col-md-offset-1 col-md-5'
                    ]); ?>
                <?= form_close(); ?>
            <?php endif; ?>
        </td>
    </tr>
<?php endforeach; ?>
