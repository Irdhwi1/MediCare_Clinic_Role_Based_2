
<?php

require_once __DIR__ . '/../../includes/app.php';

// Allow only administrators
require_role(['Administrator']);

// Accept POST requests only
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    go('admin/users/index.php');
}

// Verify security token
verify_csrf();

// Get selected user ID
$user_id = (int)($_POST['user_id'] ?? 0);

if ($user_id <= 0) {
    flash('Invalid user account.', 'error');
    go('admin/users/index.php');
}

// Prevent deleting the currently logged-in administrator
if ($user_id === (int)$_SESSION['user_id']) {
    flash('You cannot delete your own account.', 'error');
    go('admin/users/index.php');
}

try {

    // Check whether the user exists
    $stmt = $conn->prepare(
        "SELECT id, full_name, role
         FROM users
         WHERE id = ?"
    );

    $stmt->execute([$user_id]);

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        flash('User account not found.', 'error');
        go('admin/users/index.php');
    }

    // Protect the last administrator account
    if ($user['role'] === 'Administrator') {

        $stmt = $conn->prepare(
            "SELECT COUNT(*)
             FROM users
             WHERE role = 'Administrator'"
        );

        $stmt->execute();

        if ((int)$stmt->fetchColumn() <= 1) {
            flash(
                'The last Administrator account cannot be deleted.',
                'error'
            );

            go('admin/users/index.php');
        }
    }

    // Check whether this user created appointments
    $stmt = $conn->prepare(
        "SELECT COUNT(*)
         FROM appointments
         WHERE created_by = ?"
    );

    $stmt->execute([$user_id]);

    if ((int)$stmt->fetchColumn() > 0) {
        flash(
            'This account is linked to existing appointments and cannot be deleted.',
            'error'
        );

        go('admin/users/index.php');
    }

    // Delete user account
    $stmt = $conn->prepare(
        "DELETE FROM users WHERE id = ?"
    );

    $stmt->execute([$user_id]);

    flash('User account deleted successfully.');

    go('admin/users/index.php');

} catch (PDOException $e) {

    flash(
        'Unable to delete this account. It may be linked to other records.',
        'error'
    );

    go('admin/users/index.php');
}

?>
