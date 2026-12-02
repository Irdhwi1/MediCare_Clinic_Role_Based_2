
<?php

require_once __DIR__ . '/../../includes/app.php';

page_start('My Profile', 'My Profile', ['Doctor']);

$error = '';
$success = '';

// Get the logged-in doctor's account details
$stmt = $conn->prepare(
    "SELECT id, full_name, username
     FROM users
     WHERE id = ?"
);

$stmt->execute([$_SESSION['user_id']]);

$user = $stmt->fetch(PDO::FETCH_ASSOC);


// Get the doctor's professional details
$stmt = $conn->prepare(
    "SELECT id, full_name, specialty, phone, email
     FROM doctors
     WHERE user_id = ?"
);

$stmt->execute([$_SESSION['user_id']]);

$doctor = $stmt->fetch(PDO::FETCH_ASSOC);


// Default form values
$data = [
    'full_name' => $doctor['full_name'] ?? ($user['full_name'] ?? ''),
    'specialty' => $doctor['specialty'] ?? '',
    'phone' => $doctor['phone'] ?? '',
    'email' => $doctor['email'] ?? ''
];


// Process profile update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    verify_csrf();

    $data['full_name'] = trim($_POST['full_name'] ?? '');

    $data['specialty'] = trim($_POST['specialty'] ?? '');

    $data['phone'] = trim($_POST['phone'] ?? '');

    $data['email'] = trim($_POST['email'] ?? '');


    // Validate required fields
    if ($data['full_name'] === '') {

        $error = 'Doctor name is required.';

    } elseif (
        $data['email'] !== '' &&
        !filter_var($data['email'], FILTER_VALIDATE_EMAIL)
    ) {

        $error = 'Please enter a valid email address.';

    } elseif (!$doctor) {

        $error = 'Your doctor profile is not linked to your login account. Please contact the Administrator.';

    } else {

        try {

            // Start database transaction
            $conn->beginTransaction();


            // Update professional details in doctors table
            $stmt = $conn->prepare(
                "UPDATE doctors
                 SET full_name = ?,
                     specialty = ?,
                     phone = ?,
                     email = ?
                 WHERE user_id = ?"
            );

            $stmt->execute([
                $data['full_name'],
                $data['specialty'] ?: null,
                $data['phone'] ?: null,
                $data['email'] ?: null,
                $_SESSION['user_id']
            ]);


            // Update the name in the users table too
            $stmt = $conn->prepare(
                "UPDATE users
                 SET full_name = ?
                 WHERE id = ?"
            );

            $stmt->execute([
                $data['full_name'],
                $_SESSION['user_id']
            ]);


            // Commit changes
            $conn->commit();


            // Update the session name
            $_SESSION['full_name'] = $data['full_name'];

            flash('Your profile has been updated successfully.');

            go('doctor/profile/index.php');


        } catch (PDOException $e) {

            // Roll back if an error occurs
            if ($conn->inTransaction()) {
                $conn->rollBack();
            }

            $error = 'Unable to update your profile. Please try again.';

        }

    }

}

?>

<div class="page-head">

    <div>

        <h1>My Profile</h1>

        <p class="sub">
            View and update your personal and professional details.
        </p>

    </div>

</div>


<div class="form-panel">

    <div class="panel-heading">

        <h2>Doctor Information</h2>

        <p>Update your professional information below.</p>

    </div>


    <?php if ($error): ?>

        <div class="hint" style="background:#fff0f0;color:#b42318;">
            <?= h($error) ?>
        </div>

    <?php endif; ?>


    <?php if (!$doctor): ?>

        <div class="hint" style="background:#fff0f0;">

            Your doctor profile is not linked to your login account.

            Please contact the Administrator to link your Doctor account
            with your doctor record.

        </div>

    <?php else: ?>


        <form method="POST">

            <?php csrf_field(); ?>


            <div class="form-grid">


                <div class="field">

                    <label>Doctor Name *</label>

                    <input
                        type="text"
                        name="full_name"
                        value="<?= h($data['full_name']) ?>"
                        required
                    >

                </div>


                <div class="field">

                    <label>Username</label>

                    <input
                        type="text"
                        value="<?= h($user['username'] ?? '') ?>"
                        disabled
                    >

                    <small>Username cannot be changed here.</small>

                </div>


                <div class="field">

                    <label>Role</label>

                    <input
                        type="text"
                        value="Doctor"
                        disabled
                    >

                </div>


                <div class="field">

                    <label>Specialty</label>

                    <input
                        type="text"
                        name="specialty"
                        value="<?= h($data['specialty']) ?>"
                        placeholder="Enter your specialty"
                    >

                </div>


                <div class="field">

                    <label>Contact Number</label>

                    <input
                        type="text"
                        name="phone"
                        value="<?= h($data['phone']) ?>"
                        placeholder="Enter contact number"
                    >

                </div>


                <div class="field">

                    <label>Email Address</label>

                    <input
                        type="email"
                        name="email"
                        value="<?= h($data['email']) ?>"
                        placeholder="Enter email address"
                    >

                </div>


            </div>


            <div class="form-actions">

                <a
                    href="<?= h(app_url('doctor/dashboard.php')) ?>"
                    class="btn secondary"
                >
                    Cancel
                </a>


                <button type="submit">
                    Save Changes
                </button>

            </div>

        </form>


    <?php endif; ?>

</div>


<?php page_end(); ?>
