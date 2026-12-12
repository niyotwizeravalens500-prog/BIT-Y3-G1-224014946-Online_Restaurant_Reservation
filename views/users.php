<?php $title = 'Users'; ?>
<div class="bar">
    <h1>Users</h1><a class="btn" href="<?= url('user_form') ?>">Add user</a>
</div>
<div class="scroll">
    <table class="data">
        <thead>
            <tr>
                <th>Username</th>
                <th>Email</th>
                <th>Role</th>
                <th>Joined</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($rows as $u): ?><tr>
                <td><?= e($u['username']) ?></td>
                <td><?= e($u['email']) ?></td>
                <td><span class="badge <?= e($u['role']) ?>"><?= e($u['role']) ?></span></td>
                <td><?= e(date('j M Y', strtotime($u['created_at']))) ?></td>
                <td class="actions"><a href="<?= url('user_form', ['id' => $u['user_id']]) ?>">Edit</a>
                    <?php if ((int)$u['user_id'] !== user()['id']): ?><form method="post"
                        action="<?= url('user_delete') ?>" class="inline" data-confirm="Delete this user?">
                        <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$u['user_id'] ?>"><button
                            class="link danger">Delete</button></form><?php endif; ?></td>
            </tr><?php endforeach; ?></tbody>
    </table>
</div>