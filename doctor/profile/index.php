
<?php

require_once __DIR__ . '/../../includes/app.php';

page_start('My Profile', 'My Profile', ['Doctor']);

$error = '';
$success = '';


// =====================================================
// 1. GET LOGGED-IN DOCTOR ACCOUNT DETAILS
// =====================================================

$stmt = $conn->prepare(
    "SELECT id, full_name, username
     FROM users
     WHERE id = ?"
);

$stmt->execute([$_SESSION['user_id']]);

$user = $stmt->fetch(PDO::FETCH_ASSOC);


// =====================================================
// 2. GET DOCTOR PROFESSIONAL DETAILS
// =====================================================

$stmt = $conn->prepare(
    "SELECT id, full_name, specialty, phone, email
     FROM doctors
     WHERE user_id = ?"
);

$stmt->execute([$_SESSION['user_id']]);

$doctor = $stmt->fetch(PDO::FETCH_ASSOC);


// =====================================================
// 3. DEFAULT FORM VALUES
// =====================================================

$data = [
    'full_name' => $doctor['full_name'] ?? ($user['full_name'] ?? ''),
    'specialty' => $doctor['specialty'] ?? '',
    'phone'     => $doctor['phone'] ?? '',
    'email'     => $doctor['email'] ?? ''
];


// =====================================================
// 4. PROCESS PROFILE UPDATE
// =====================================================

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    verify_csrf();

    // Get submitted values
    $data['full_name'] = trim($_POST['full_name'] ?? '');
    $data['specialty'] = trim($_POST['specialty'] ?? '');
    $data['phone']     = trim($_POST['phone'] ?? '');
    $data['email']     = trim($_POST['email'] ?? '');


    // =================================================
    // 5. SERVER-SIDE VALIDATIONS
    // =================================================

    // Doctor name validation
    if ($data['full_name'] === '') {

        $error = 'Doctor name is required.';

    } elseif (mb_strlen($data['full_name']) > 150) {

        $error = 'Doctor name cannot exceed 150 characters.';

    // Specialty validation
    } elseif (mb_strlen($data['specialty']) > 100) {

        $error = 'Specialty cannot exceed 100 characters.';

    // Contact number validation
    } elseif (
        $data['phone'] !== '' &&
        !preg_match('/^0[0-9]{9}$/', $data['phone'])
    ) {

        $error = 'Contact number must contain exactly 10 digits and start with 0. Example: 0712345678.';

    // Email length validation
    } elseif (strlen($data['email']) > 150) {

        $error = 'Email address cannot exceed 150 characters.';

    // Email format validation
    } elseif (
        $data['email'] !== '' &&
        !filter_var($data['email'], FILTER_VALIDATE_EMAIL)
    ) {

        $error = 'Please enter a valid email address. Example: doctor@gmail.com.';

    // Check doctor profile
    } elseif (!$doctor) {

        $error = 'Your doctor profile is not linked to your login account. Please contact the Administrator.';

    } else {

        try {

            // =========================================
            // 6. START DATABASE TRANSACTION
            // =========================================

            $conn->beginTransaction();


            // =========================================
            // 7. UPDATE DOCTORS TABLE
            // =========================================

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
                $data['specialty'] !== '' ? $data['specialty'] : null,
                $data['phone'] !== '' ? $data['phone'] : null,
                $data['email'] !== '' ? $data['email'] : null,
                $_SESSION['user_id']
            ]);


            // =========================================
            // 8. UPDATE USERS TABLE
            // =========================================

            $stmt = $conn->prepare(
                "UPDATE users
                 SET full_name = ?
                 WHERE id = ?"
            );

            $stmt->execute([
                $data['full_name'],
                $_SESSION['user_id']
            ]);


            // =========================================
            // 9. COMMIT DATABASE CHANGES
            // =========================================

            $conn->commit();


            // Update session name
            $_SESSION['full_name'] = $data['full_name'];


            // Success message and redirect
            flash('Your profile has been updated successfully.');

            go('doctor/profile/index.php');


        } catch (PDOException $e) {

            // Roll back database changes if necessary
            if ($conn->inTransaction()) {
                $conn->rollBack();
            }

            $error = 'Unable to update your profile. Please try again.';

        }

    }

}

?>


<!-- =====================================================
     10. PAGE HEADER
===================================================== -->

<div class="page-head">

    <div>

        <h1>My Profile</h1>

        <p class="sub">
            View and update your personal and professional details.
        </p>

    </div>

</div>



<!-- =====================================================
     11. DOCTOR PROFILE FORM
===================================================== -->

<div class="form-panel">

    <div class="panel-heading">

        <h2>Doctor Information</h2>

        <p>Update your professional information below.</p>

    </div>


    <!-- Display validation error -->

    <?php if ($error): ?>

        <div class="hint" style="background:#fff0f0;color:#b42318;">

            <?= h($error) ?>

        </div>

    <?php endif; ?>



    <!-- Check doctor profile -->

    <?php if (!$doctor): ?>

        <div class="hint" style="background:#fff0f0;">

            Your doctor profile is not linked to your login account.

            Please contact the Administrator to link your Doctor account
            with your doctor record.

        </div>


    <?php else: ?>


        <form method="POST" id="doctorProfileForm">

            <?php csrf_field(); ?>


            <div class="form-grid">


                <!-- DOCTOR NAME -->

                <div class="field">

                    <label for="full_name">Doctor Name *</label>

                    <input
                        type="text"
                        id="full_name"
                        name="full_name"
                        value="<?= h($data['full_name']) ?>"
                        maxlength="150"
                        required
                        placeholder="Enter doctor name"
                    >

                </div>



                <!-- USERNAME -->

                <div class="field">

                    <label for="username">Username</label>

                    <input
                        type="text"
                        id="username"
                        value="<?= h($user['username'] ?? '') ?>"
                        disabled
                    >

                    <small>Username cannot be changed here.</small>

                </div>



                <!-- ROLE -->

                <div class="field">

                    <label for="role">Role</label>

                    <input
                        type="text"
                        id="role"
                        value="Doctor"
                        disabled
                    >

                </div>



                <!-- SPECIALTY -->

                <div class="field">

                    <label for="specialty">Specialty</label>

                    <input
                        type="text"
                        id="specialty"
                        name="specialty"
                        value="<?= h($data['specialty']) ?>"
                        maxlength="100"
                        placeholder="Enter your specialty"
                    >

                </div>



                <!-- CONTACT NUMBER -->

                <div class="field">

                    <label for="phone">Contact Number</label>

                    <input
                        type="tel"
                        id="phone"
                        name="phone"
                        value="<?= h($data['phone']) ?>"
                        placeholder="0712345678"
                        maxlength="10"
                        pattern="0[0-9]{9}"
                        inputmode="numeric"
                        title="Enter exactly 10 digits starting with 0. Example: 0712345678."
                    >

                    <small>
                        Enter exactly 10 digits starting with 0.
                        Example: 0712345678.
                    </small>

                    <small
                        id="phoneError"
                        style="color:#b42318;"
                    ></small>

                </div>



                <!-- EMAIL ADDRESS -->

                <div class="field">

                    <label for="email">Email Address</label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="<?= h($data['email']) ?>"
                        maxlength="150"
                        placeholder="example@gmail.com"
                        autocomplete="email"
                    >

                    <small>
                        Enter a valid email address.
                    </small>

                    <small
                        id="emailError"
                        style="color:#b42318;"
                    ></small>

                </div>


            </div>



            <!-- FORM BUTTONS -->

            <div class="form-actions">

                <a
                    href="<?= h(app_url('doctor/dashboard.php')) ?>"
                    class="btn secondary"
                >
                    Cancel
                </a>


                <button type="submit" id="saveButton">

                    Save Changes

                </button>

            </div>


        </form>


    <?php endif; ?>


</div>



<!-- =====================================================
     12. JAVASCRIPT FORM VALIDATION
===================================================== -->

<script>

document.addEventListener('DOMContentLoaded', function () {

    const form = document.getElementById('doctorProfileForm');

    const phone = document.getElementById('phone');
    const phoneError = document.getElementById('phoneError');

    const email = document.getElementById('email');
    const emailError = document.getElementById('emailError');


    if (!form || !phone || !email) {
        return;
    }


    // ==========================================
    // CONTACT NUMBER VALIDATION
    // ==========================================

    function validatePhone() {

        const value = phone.value.trim();

        // Contact number is optional
        if (value === '') {

            phoneError.textContent = '';
            phone.setCustomValidity('');

            return true;
        }

        // Must start with 0 and contain exactly 10 digits
        const phonePattern = /^0[0-9]{9}$/;

        if (!phonePattern.test(value)) {

            phoneError.textContent =
                'Invalid contact number. Enter exactly 10 digits starting with 0. Example: 0712345678.';

            phone.setCustomValidity(
                'Contact number must contain exactly 10 digits and start with 0.'
            );

            return false;
        }

        // Valid contact number
        phoneError.textContent = '';
        phone.setCustomValidity('');

        return true;
    }


    // Validate phone while typing
    phone.addEventListener('input', function () {

        // Allow numbers only
        this.value = this.value.replace(/[^0-9]/g, '').slice(0, 10);

        validatePhone();

    });


    // Validate phone when leaving the field
    phone.addEventListener('blur', validatePhone);



    // ==========================================
    // EMAIL ADDRESS VALIDATION
    // ==========================================

    function validateEmail() {

        const value = email.value.trim();

        // Email address is optional
        if (value === '') {

            emailError.textContent = '';
            email.setCustomValidity('');

            return true;
        }


        // Check maximum length
        if (value.length > 150) {

            emailError.textContent =
                'Email address cannot exceed 150 characters.';

            email.setCustomValidity(
                'Email address cannot exceed 150 characters.'
            );

            return false;
        }


        // Check email format
        const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;

        if (!emailPattern.test(value) ||
            !email.checkValidity()) {

            emailError.textContent =
                'Please enter a valid email address. Example: doctor@gmail.com.';

            email.setCustomValidity(
                'Please enter a valid email address.'
            );

            return false;
        }


        // Valid email address
        emailError.textContent = '';
        email.setCustomValidity('');

        return true;
    }


    // Validate email while typing
    email.addEventListener('input', validateEmail);


    // Validate email when leaving the field
    email.addEventListener('blur', validateEmail);



    // ==========================================
    // FORM SUBMISSION VALIDATION
    // ==========================================

    form.addEventListener('submit', function (event) {

        const phoneValid = validatePhone();
        const emailValid = validateEmail();


        if (!phoneValid || !emailValid) {

            event.preventDefault();

            if (!phoneValid) {

                phone.reportValidity();

            } else {

                email.reportValidity();

            }

        }

    });

});

</script>



<?php

// End page layout
page_end();

?>
