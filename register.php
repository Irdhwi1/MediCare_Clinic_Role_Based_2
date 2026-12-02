
<?php

require_once __DIR__ . '/includes/app.php';

// If already logged in, go to the relevant dashboard
if (logged_in()) {
    role_home();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    verify_csrf();

    // Get form values
    $name = trim($_POST['full_name'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';
    $role = $_POST['role'] ?? '';

    // Available roles
    $allowed = [
        'Administrator',
        'Receptionist / Clinic Staff',
        'Doctor'
    ];

    // Validate inputs
    if (
        $name === '' ||
        $username === '' ||
        strlen($password) < 8 ||
        $password !== $confirm ||
        !in_array($role, $allowed, true)
    ) {
        $error = 'Complete all fields, select a valid role, and enter matching passwords of at least 8 characters.';

    } else {

        try {

            // Check whether username already exists
            // Correct database column is id, not user_id
            $stmt = $conn->prepare(
                'SELECT id FROM users WHERE username = ?'
            );

            $stmt->execute([$username]);

            if ($stmt->fetch()) {

                $error = 'This username already exists. Please choose another username.';

            } else {

                // Encrypt password
                $hashedPassword = password_hash(
                    $password,
                    PASSWORD_DEFAULT
                );

                // Insert new user
                $stmt = $conn->prepare(
                    'INSERT INTO users
                    (full_name, username, password_hash, role, status)
                    VALUES (?, ?, ?, ?, ?)'
                );

                $stmt->execute([
                    $name,
                    $username,
                    $hashedPassword,
                    $role,
                    'Active'
                ]);

                // Registration successful
                flash('Registration successful. Please log in.');

                go('login.php');
            }

        } catch (PDOException $e) {

            // Log technical error and show a safe message
            error_log($e->getMessage());

            $error = 'Registration failed. Please check the database and try again.';
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Sign Up | MediCare Clinic</title>

    <link rel="stylesheet" href="assets/css/style.css">

</head>

<body>

<main class="auth-page">

    <div class="auth-inner">

        <div class="auth-brand">

            <div class="auth-logo">✚</div>

            <div class="auth-brand-title">
                <span>MediCare</span> Clinic

                <small>
                    Appointment and Queue Management System
                </small>
            </div>

        </div>

        <form class="auth-card" method="POST">

            <h1>Create Account</h1>

            <p class="auth-sub">
                Register an authorized clinic user
            </p>

            <?php if ($error !== ''): ?>

                <div class="hint"
                     style="background:#fff0f0">

                    <?= h($error) ?>

                </div>

            <?php endif; ?>

            <?php csrf_field(); ?>

            <div class="field">

                <label>Full Name</label>

                <input
                    type="text"
                    name="full_name"
                    placeholder="Enter your full name"
                    required
                    value="<?= h($_POST['full_name'] ?? '') ?>"
                >

            </div>

            <div class="field">

                <label>Username</label>

                <input
                    type="text"
                    name="username"
                    placeholder="Enter username"
                    required
                    value="<?= h($_POST['username'] ?? '') ?>"
                >

            </div>

            <div class="field">

                <label>Password (minimum 8 characters)</label>

                <input
                    type="password"
                    name="password"
                    minlength="8"
                    required
                >

            </div>

            <div class="field">

                <label>Confirm Password</label>

                <input
                    type="password"
                    name="confirm_password"
                    minlength="8"
                    required
                >

            </div>

            <div class="field">

                <label>Role</label>

                <select name="role" required>

                    <option value="">
                        Select your role
                    </option>

                    <option value="Administrator">
                        Administrator
                    </option>

                    <option value="Receptionist / Clinic Staff">
                        Receptionist / Clinic Staff
                    </option>

                    <option value="Doctor">
                        Doctor
                    </option>

                </select>

            </div>

            <button type="submit">
                Create Account
            </button>

            <p class="auth-foot">

                Already registered?

                <a href="login.php">Login</a>

            </p>

        </form>

    </div>

</main>

</body>

</html>
