
<?php

require_once __DIR__ . '/includes/app.php';

// If already logged in, go to the dashboard
if (logged_in()) {
    role_home();
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Forgot Password | MediCare Clinic</title>

    <link rel="stylesheet"
          href="assets/css/style.css">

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

        <div class="auth-card">

            <h1>Forgot Password?</h1>

            <p class="auth-sub">
                Need help accessing your account?
            </p>


            <p>
                Please contact your clinic system administrator
                and provide your username. 
            </p>

            
            <a href="<?= h(app_url('login.php')) ?>"
               class="btn"
               style="display:block; text-align:center;">

                Back to Login

            </a>

        </div>

    </div>

</main>

</body>

</html>
