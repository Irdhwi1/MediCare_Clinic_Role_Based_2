
<?php

require_once __DIR__ . '/../../includes/app.php';

page_start(
    'Staff Accounts',
    'Staff Accounts',
    ['Administrator']
);

// Get all registered user accounts
$stmt = $conn->query(
    "SELECT id, full_name, username, role, status, created_at
     FROM users
     ORDER BY id DESC"
);

$users = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<div class="page-head">

    <div>
        <h1>Staff Accounts</h1>

        <p class="sub">
            View and manage administrator, receptionist and doctor accounts.
        </p>
    </div>

</div>


<div class="card">

    <div class="table-wrap">

        <table>

            <thead>
                <tr>
                    <th>Name</th>
                    <th>Username</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th>Created</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>

                <?php if (count($users) > 0): ?>

                    <?php foreach ($users as $user): ?>

                        <tr>

                            <td>
                                <?= h($user['full_name']) ?>
                            </td>

                            <td>
                                <?= h($user['username']) ?>
                            </td>

                            <td>
                                <?= h($user['role']) ?>
                            </td>

                            <td>
                                <?= h($user['status']) ?>
                            </td>

                            <td>
                                <?= h($user['created_at']) ?>
                            </td>

                            <td>

                                <?php if (
                                    (int)$user['id'] ===
                                    (int)$_SESSION['user_id']
                                ): ?>

                                    <span class="sub">
                                        Current Account
                                    </span>

                                <?php else: ?>

                                    <form
                                        method="POST"
                                        action="<?= h(app_url('admin/users/delete.php')) ?>"
                                        onsubmit="return confirm('Are you sure you want to delete this user account? This action cannot be undone.');"
                                        style="display:inline;"
                                    >

                                        <?php csrf_field(); ?>

                                        <input
                                            type="hidden"
                                            name="user_id"
                                            value="<?= (int)$user['id'] ?>"
                                        >

                                        <button
                                            type="submit"
                                            class="btn danger"
                                        >
                                            Delete
                                        </button>

                                    </form>

                                <?php endif; ?>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="6">
                            No user accounts found.
                        </td>
                    </tr>

                <?php endif; ?>

            </tbody>

        </table>

    </div>

</div>


<?php page_end(); ?>
