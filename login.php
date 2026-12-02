
<?php
session_start();

require_once 'includes/app.php';

// If user is already logged in, redirect to relevant dashboard
if (isset($_SESSION['user_id'])) {

    if ($_SESSION['role'] == 'Administrator') {
        header("Location: admin/dashboard.php");

    } elseif ($_SESSION['role'] == 'Receptionist / Clinic Staff') {
        header("Location: staff/dashboard.php");

    } elseif ($_SESSION['role'] == 'Doctor') {
        header("Location: doctor/dashboard.php");
    }

    exit();
}

$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $role = $_POST['role'];

    if (empty($username) || empty($password) || empty($role)) {

        $error = "Please fill in all fields";

    } else {

        try {

            // Check username and selected role
            $stmt = $conn->prepare(
                "SELECT * FROM users WHERE username = ? AND role = ?"
            );

            $stmt->execute([$username, $role]);

            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            // Verify username, password and account status
            if (
                $user &&
                $user['status'] == 'Active' &&
                password_verify($password, $user['password_hash'])
            ) {

                // Create a new session ID
                session_regenerate_id(true);

                // Store user information in session
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['full_name'] = $user['full_name'];
                $_SESSION['role'] = $user['role'];

                // Redirect according to user role
                if ($user['role'] == 'Administrator') {

                    header("Location: admin/dashboard.php");

                } elseif ($user['role'] == 'Receptionist / Clinic Staff') {

                    header("Location: staff/dashboard.php");

                } elseif ($user['role'] == 'Doctor') {

                    header("Location: doctor/dashboard.php");
                }

                exit();

            } else {

                $error = "Invalid username, password or role.";
            }

        } catch (PDOException $e) {

            $error = "Database error. Please try again.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login | MediCare Clinic</title>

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

        <form class="auth-card" method="POST" action="login.php">

            <h1>Login</h1>

            <p class="auth-sub">
                Please enter your credentials to continue
            </p>

            <?php if (!empty($error)): ?>

                <div class="hint" style="background:#fff0f0">
                    <?php echo htmlspecialchars($error); ?>
                </div>

            <?php endif; ?>

            <div class="field">

                <label>Username</label>

                <input
                    type="text"
                    name="username"
                    required
                >

            </div>

            <div class="field">

                <label>Password</label>

                <input
                    type="password"
                    name="password"
                    required
                >

            </div>

            <div class="field">

                <label>Role</label>

                <select name="role" required>

                    <option value="">Select your role</option>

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
                Login
            </button>
 <p align="left" class="auth-foot">
               
                <a href="Forgot Password.php"> Forgot Password?</a>
            <p class="auth-foot">
                New user?
                <a href="register.php">Sign up</a>
            </p>
           
            </p>

        </form>

    </div>

</main>

</body>
</html>
