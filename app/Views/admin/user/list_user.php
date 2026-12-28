<div class="admin-user-page clearfix">
    <div class="col-md-12 graphs">
        <div class="xs">
            <div style="margin-bottom:15px; display:flex; justify-content:space-between; align-items:center;">
                <h3 style="margin:0">All User</h3>
                <div>
                    <?php if ($canAdd): ?>
                        <?= anchor('admin/users/add', 'Add User', ['class' => 'btn btn-danger']) ?>
                    <?php endif ?>
                    <?= anchor('admin/users/user_export', 'Export All', ['class' => 'btn btn-success']) ?>
                </div>
            </div>
            <?php if ($message = session()->getFlashdata('user_message')): ?>
                <div class="alert <?= session()->getFlashdata('user_message_success') ? 'alert-success' : 'alert-danger' ?>" role="alert"><?= esc($message) ?></div>
            <?php endif ?>
            <div class="bs-example4">
                <?= form_open('admin/users/index') ?>
                <?= csrf_field() ?>
                <div class="row" style="margin-bottom:15px">
                    <?php foreach (['username' => ['Name', 'selected_name'], 'email' => ['Email', 'selected_email'], 'mobile' => ['Mobile Number', 'selected_mobile']] as $field => [$label, $key]): ?>
                        <div class="col-md-2">
                            <input type="text" class="form-control" name="<?= esc($field, 'attr') ?>" placeholder="<?= esc($label, 'attr') ?>"
                                   aria-label="<?= esc($label, 'attr') ?>" value="<?= esc($data[$key] ?? '', 'attr') ?>">
                        </div>
                    <?php endforeach ?>
                    <div class="col-md-2">
                        <select class="form-control" name="hub" aria-label="Hub">
                            <option value="">All Hubs</option>
                            <?php foreach ($hub_list as $hub): ?>
                                <option value="<?= esc($hub->id, 'attr') ?>" <?= $data['selected_hub'] == $hub->id ? 'selected' : '' ?>><?= esc($hub->name) ?></option>
                            <?php endforeach ?>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select class="form-control" name="role" aria-label="Role">
                            <option value="All">All Roles</option>
                            <?php foreach ($all_role as $role): ?>
                                <option value="<?= esc($role->id, 'attr') ?>" <?= $data['selected_role'] == $role->id ? 'selected' : '' ?>><?= esc($role->name) ?></option>
                            <?php endforeach ?>
                        </select>
                    </div>
                    <div class="col-md-2" style="display:flex;gap:8px">
                        <button type="submit" class="btn btn-primary" style="flex:1">Apply</button>
                        <?= anchor('admin/users/index/all', 'Reset', ['class' => 'btn btn-default', 'style' => 'flex:1']) ?>
                    </div>
                </div>
                <?= form_close() ?>
                <div class="table-responsive">
                    <table class="table" id="example">
                        <thead>
                            <tr><th>Sr.No.</th><th>User Name</th><th>Email</th><th>Phone</th><th>Role</th><th>Status</th><th>Action</th></tr>
                        </thead>
                        <tbody>
                            <?php foreach ($data['code'] as $user): ?>
                                <?php $manageable = $adminRole === 1 || in_array((int) $user->role, array_map('intval', $manageableRoles), true); ?>
                                <tr class="active">
                                    <td><?= ++$count ?></td>
                                    <td><?= esc($user->userName) ?></td>
                                    <td><?= esc($user->userEmail) ?></td>
                                    <td><?= esc($user->userPhone) ?></td>
                                    <td><?= esc($roles[$user->role] ?? 'N/A') ?></td>
                                    <td><span class="<?= $user->status == 1 ? 'text-success' : 'text-danger' ?>"><?= $user->status == 1 ? 'Active' : 'Inactive' ?></span></td>
                                    <td style="white-space:nowrap">
                                        <?php if ($canEdit && $manageable): ?>
                                            <?= anchor('admin/users/edit_user/' . $user->id, 'Edit', ['class' => 'btn btn-primary']) ?>
                                        <?php endif ?>
                                        <?php if ($canDelete && $manageable && (int) $user->id !== $adminId): ?>
                                            <?= form_open('admin/users/delete', ['style' => 'display:inline-block', 'onsubmit' => "return confirm('Do you really want to delete this record ?');"]) ?>
                                            <?= csrf_field() ?>
                                            <?= form_hidden('id', (string) $user->id) ?>
                                            <button type="submit" class="btn btn-danger">Delete</button>
                                            <?= form_close() ?>
                                        <?php endif ?>
                                    </td>
                                </tr>
                            <?php endforeach ?>
                            <?php if (empty($data['code'])): ?>
                                <tr><td colspan="7" class="text-center">No users found.</td></tr>
                            <?php endif ?>
                        </tbody>
                    </table>
                </div>
                <?= $data['links'] ?>
            </div>
        </div>
    </div>
</div>
