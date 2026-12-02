
<?php

// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Connect to database
require_once __DIR__ . '/../db_connection.php';


// =====================================
// BASE URL CONFIGURATION
// =====================================

$script = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');

$base = preg_replace(
    '~/(admin|staff|doctor)(?:/.*)?$~',
    '',
    dirname($script)
);

define('BASE_URL', rtrim($base, '/'));


// =====================================
// COMMON HELPER FUNCTIONS
// =====================================

// Escape HTML output
function h($value) {
    return htmlspecialchars(
        (string)$value,
        ENT_QUOTES,
        'UTF-8'
    );
}

// Generate application URL
function app_url($path = '') {
    return BASE_URL . '/' . ltrim($path, '/');
}

// Redirect to another page
function go($path) {
    header('Location: ' . app_url($path));
    exit;
}


// =====================================
// USER AUTHENTICATION FUNCTIONS
// =====================================

// Get logged-in user's role
function user_role() {
    return $_SESSION['role'] ?? '';
}

// Compatibility function used by other pages
function current_role() {
    return user_role();
}

// Check login status
function logged_in() {
    return isset($_SESSION['user_id']);
}

// Require login
function require_login() {
    if (!logged_in()) {
        go('login.php');
    }
}

// Check user permissions
function require_role($roles) {

    require_login();

    if (!in_array(user_role(), (array)$roles, true)) {

        http_response_code(403);

        exit(
            'Access denied. Your account role cannot access this page.'
        );
    }
}


// =====================================
// CSRF SECURITY FUNCTIONS
// =====================================

// Generate security token
function csrf_token() {

    if (empty($_SESSION['csrf_token'])) {

        $_SESSION['csrf_token'] =
            bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

// Verify security token
function verify_csrf() {

    if (
        $_SERVER['REQUEST_METHOD'] === 'POST' &&
        !hash_equals(
            $_SESSION['csrf_token'] ?? '',
            $_POST['csrf_token'] ?? ''
        )
    ) {

        http_response_code(419);

        exit('Invalid form token. Please return and try again.');
    }
}

// Add security token to forms
function csrf_field() {

    echo '<input type="hidden" name="csrf_token" value="' .
        h(csrf_token()) .
        '">';
}


// =====================================
// FLASH MESSAGE FUNCTIONS
// =====================================

// Store message
function flash($message, $type = 'success') {

    $_SESSION['flash'] = [
        'message' => $message,
        'type' => $type
    ];
}

// Display message
function show_flash() {

    if (!empty($_SESSION['flash'])) {

        $f = $_SESSION['flash'];

        unset($_SESSION['flash']);

        echo '<div class="hint" style="margin:0 0 14px">' .
            h($f['message']) .
            '</div>';
    }
}


// =====================================
// ROLE-BASED DASHBOARD REDIRECTION
// =====================================

function role_home() {

    if (user_role() === 'Administrator') {

        go('admin/dashboard.php');

    } elseif (user_role() === 'Doctor') {

        go('doctor/dashboard.php');

    } elseif (user_role() === 'Receptionist / Clinic Staff') {

        go('staff/dashboard.php');

    } else {

        go('login.php');
    }
}


// =====================================
// COMMON PAGE HEADER AND NAVIGATION
// =====================================

function page_start($title, $active = '', $allowed = null) {

    if ($allowed !== null) {

        require_role($allowed);

    } else {

        require_login();
    }

    $role = user_role();


    // ADMINISTRATOR NAVIGATION
    if ($role === 'Administrator') {

        $nav = [

            ['Dashboard', 'admin/dashboard.php'],

            ['Staff Accounts', 'admin/users/index.php'],

            ['Doctors', 'admin/doctors/index.php'],

            ['Time Slots', 'admin/time-slots/index.php'],

            ['Reports', 'admin/reports/index.php'],

            ['Notifications', 'admin/notifications/index.php']

        ];


    // STAFF NAVIGATION
    } elseif ($role === 'Receptionist / Clinic Staff') {

        $nav = [

            ['Dashboard', 'staff/dashboard.php'],

            ['Patients', 'staff/patients/index.php'],

            ['Appointments', 'staff/appointments/index.php'],

            ['Queue Management', 'staff/queue/index.php'],

            ['Reports', 'staff/reports/index.php'],

            ['Notifications', 'staff/notifications/index.php']

        ];


    // DOCTOR NAVIGATION
    } else {

        $nav = [

            ['Dashboard', 'doctor/dashboard.php'],

            ['My Appointments', 'doctor/appointments/index.php'],

            ['My Queue', 'doctor/queue/index.php'],

            ['Notifications', 'doctor/notifications/index.php'],

            ['My Profile', 'doctor/profile/index.php']

        ];
    }


    // PAGE HTML
    echo '<!doctype html>

    <html lang="en">

    <head>

        <meta charset="utf-8">

        <meta name="viewport"
              content="width=device-width, initial-scale=1">

        <title>' . h($title) . ' | MediCare Clinic</title>

        <link rel="stylesheet"
              href="' . h(app_url('assets/css/style.css')) . '">

    </head>

    <body>

    <div class="layout">';


    // TOP HEADER
    echo '<header class="topbar">

        <div class="brand">

            <span class="brand-mark">✚</span>

            <span>
                MediCare Clinic

                <small>
                    Appointment and Queue Management System
                </small>
            </span>

        </div>

        <div class="searchbox">

            <input type="search"
                   placeholder="Search..."
                   disabled>

        </div>

        <div class="top-user">

            <span class="avatar">' .
                h(strtoupper(substr(
                    $_SESSION['full_name'] ?? 'U',
                    0,
                    1
                ))) .
            '</span>

            <span>

                <b>' .
                    h($_SESSION['full_name'] ?? 'User') .
                '</b>

                <br>' . h($role) . '

            </span>

            <a href="' . h(app_url('logout.php')) . '">
                Logout
            </a>

        </div>

    </header>';


    // SIDEBAR
    echo '<div class="app-body">

        <aside class="sidebar">

            <div class="side-caption">
                Workspace
            </div>

            <nav class="nav">';


    // Display navigation links
    foreach ($nav as $item) {

        echo '<a class="' .
            ($active === $item[0] ? 'active' : '') .
            '"

            href="' . h(app_url($item[1])) . '">

            <span class="nav-icon">›</span>' .

            h($item[0]) .

            '</a>';
    }


    echo '</nav>

        </aside>

        <main class="main">

            <section class="content">';


    show_flash();
}


// =====================================
// CLOSE PAGE LAYOUT
// =====================================

function page_end() {

    echo '</section>

        </main>

        </div>

        </div>

        </body>

        </html>';
}


// =====================================
// CLINIC MANAGEMENT PERMISSION
// =====================================

function can_manage_clinic() {

    return in_array(

        user_role(),

        [
            'Administrator',
            'Receptionist / Clinic Staff'
        ],

        true
    );
}

?>
