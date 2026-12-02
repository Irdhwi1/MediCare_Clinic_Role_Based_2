
<?php

require_once __DIR__ . '/../../includes/app.php';

page_start('Appointment', 'Appointments', ['Receptionist / Clinic Staff']);

$id = 0;
$edit = false;

$data = [
    'patient_id' => '',
    'doctor_id' => '',
    'appointment_date' => '',
    'appointment_time' => '',
    'reason' => '',
    'status' => 'Scheduled'
];

// Error message
$error = '';

// Process appointment form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    verify_csrf();

    foreach ($data as $k => $v) {
        $data[$k] = $_POST[$k] ?? $v;
    }

    if (
        !$data['patient_id'] ||
        !$data['doctor_id'] ||
        !$data['appointment_date'] ||
        !$data['appointment_time']
    ) {

        $error = 'Please complete all required appointment fields.';

    } else {

        try {

            // Check duplicate doctor appointment
            $check = $conn->prepare("
                SELECT id
                FROM appointments
                WHERE doctor_id = ?
                AND appointment_date = ?
                AND appointment_time = ?
                AND status <> 'Cancelled'
                AND id <> ?
            ");

            $check->execute([
                $data['doctor_id'],
                $data['appointment_date'],
                $data['appointment_time'],
                $id
            ]);

            if ($check->fetch()) {

                $error = 'This doctor already has an appointment at that date and time.';

            } else {

                // Insert new appointment
                if ($edit) {

                    $s = $conn->prepare("
                        UPDATE appointments
                        SET patient_id = ?,
                            doctor_id = ?,
                            appointment_date = ?,
                            appointment_time = ?,
                            reason = ?,
                            status = ?
                        WHERE id = ?
                    ");

                    $s->execute([
                        $data['patient_id'],
                        $data['doctor_id'],
                        $data['appointment_date'],
                        $data['appointment_time'],
                        $data['reason'],
                        $data['status'],
                        $id
                    ]);

                } else {

                    $s = $conn->prepare("
                        INSERT INTO appointments
                        (
                            patient_id,
                            doctor_id,
                            appointment_date,
                            appointment_time,
                            reason,
                            status,
                            created_by
                        )
                        VALUES (?, ?, ?, ?, ?, ?, ?)
                    ");

                    $s->execute([
                        $data['patient_id'],
                        $data['doctor_id'],
                        $data['appointment_date'],
                        $data['appointment_time'],
                        $data['reason'],
                        $data['status'],
                        $_SESSION['user_id']
                    ]);
                }

                flash(
                    $edit
                    ? 'Appointment updated successfully.'
                    : 'Appointment booked successfully.'
                );

                go('staff/appointments/index.php');
            }

        } catch (PDOException $e) {

            $error = 'Unable to save appointment. Check selected patient and doctor.';
        }
    }
}


// Retrieve registered patients
$patients = $conn->query("
    SELECT id, patient_code, full_name
    FROM patients
    ORDER BY full_name
")->fetchAll();


// Retrieve active doctors
$doctors = $conn->query("
    SELECT id, full_name
    FROM doctors
    WHERE status = 'Active'
    ORDER BY full_name
")->fetchAll();


// Retrieve available time slots
$slots = $conn->query("
    SELECT start_time, end_time
    FROM time_slots
    WHERE status = 'Available'
    ORDER BY start_time
")->fetchAll();


// Find selected patient name for the search box
$selectedPatientLabel = '';

foreach ($patients as $p) {

    if ((string)$data['patient_id'] === (string)$p['id']) {

        $selectedPatientLabel =
            $p['patient_code'] . ' - ' . $p['full_name'];

        break;
    }
}

?>

<!-- Page Heading -->

<div class="page-head">

    <div>

        <h1><?= $edit ? 'Edit Appointment' : 'Book Appointment' ?></h1>

        <p class="sub">
            Schedule a visit using registered patients and available doctor time slots.
        </p>

    </div>

</div>


<div class="appointment-layout">

    <div class="form-panel">

        <div class="panel-heading">

            <h2>Appointment Details</h2>

            <p>
                Complete the fields to create a new appointment.
            </p>

        </div>


        <!-- Error Message -->

        <?php if ($error): ?>

            <div class="hint" style="background:#fff0f0">

                <?= h($error) ?>

            </div>

        <?php endif; ?>


        <form method="post">

            <?php csrf_field(); ?>

            <div class="form-grid">


                <!-- SEARCHABLE PATIENT SELECTION -->

                <div class="field full">

                    <label for="patientSearch">
                        Search Patient *
                    </label>

                    <input
                        type="text"
                        id="patientSearch"
                        placeholder="Type patient name or patient ID..."
                        autocomplete="off"
                        value="<?= h($selectedPatientLabel) ?>"
                    >

                    <small>
                        Type a patient name or ID to filter registered patients.
                    </small>

                </div>


                <!-- Patient Dropdown -->

                <div class="field full">

                    <label for="patientSelect">
                        Select Patient *
                    </label>

                    <select
                        name="patient_id"
                        id="patientSelect"
                        required
                    >

                        <option value="">
                            Select a patient
                        </option>

                        <?php foreach ($patients as $p): ?>

                            <option
                                value="<?= (int)$p['id'] ?>"
                                <?= (string)$data['patient_id'] === (string)$p['id'] ? 'selected' : '' ?>
                            >

                                <?= h($p['patient_code'] . ' - ' . $p['full_name']) ?>

                            </option>

                        <?php endforeach; ?>

                    </select>

                    <small id="patientSearchMessage">
                        Select the correct patient from the list.
                    </small>

                </div>


                <!-- Doctor Selection -->

                <div class="field full">

                    <label for="doctor_id">
                        Select Doctor *
                    </label>

                    <select
                        name="doctor_id"
                        id="doctor_id"
                        required
                    >

                        <option value="">
                            Choose a registered doctor
                        </option>

                        <?php foreach ($doctors as $d): ?>

                            <option
                                value="<?= (int)$d['id'] ?>"
                                <?= (string)$data['doctor_id'] === (string)$d['id'] ? 'selected' : '' ?>
                            >

                                <?= h($d['full_name']) ?>

                            </option>

                        <?php endforeach; ?>

                    </select>

                </div>


                <!-- Appointment Date -->

                <div class="field">

                    <label for="appointment_date">
                        Appointment Date *
                    </label>

                    <input
                        type="date"
                        name="appointment_date"
                        id="appointment_date"
                        required
                        value="<?= h($data['appointment_date']) ?>"
                    >

                </div>


                <!-- Appointment Time -->

                <div class="field">

                    <label for="appointment_time">
                        Available Time Slot *
                    </label>

                    <select
                        name="appointment_time"
                        id="appointment_time"
                        required
                    >

                        <option value="">
                            Select an available time slot
                        </option>

                        <?php foreach ($slots as $slot): ?>

                            <option
                                value="<?= h($slot['start_time']) ?>"
                                <?= substr((string)$data['appointment_time'], 0, 5) === substr($slot['start_time'], 0, 5) ? 'selected' : '' ?>
                            >

                                <?= h(
                                    substr($slot['start_time'], 0, 5)
                                    . ' - ' .
                                    substr($slot['end_time'], 0, 5)
                                ) ?>

                            </option>

                        <?php endforeach; ?>

                    </select>

                </div>


                <!-- Appointment Status -->

                <div class="field">

                    <label for="status">
                        Status
                    </label>

                    <select name="status" id="status">

                        <?php foreach (
                            ['Scheduled', 'Waiting', 'In Consultation', 'Completed', 'Cancelled']
                            as $st
                        ): ?>

                            <option
                                <?= $data['status'] === $st ? 'selected' : '' ?>
                            >

                                <?= h($st) ?>

                            </option>

                        <?php endforeach; ?>

                    </select>

                </div>


                <!-- Reason for Visit -->

                <div class="field">

                    <label for="reason">
                        Reason for Visit (Optional)
                    </label>

                    <input
                        type="text"
                        name="reason"
                        id="reason"
                        value="<?= h($data['reason']) ?>"
                        placeholder="Enter a short reason if provided"
                    >

                </div>


            </div>


            <!-- Form Buttons -->

            <div class="form-actions">

                <a
                    class="btn secondary"
                    href="<?= h(app_url('staff/appointments/index.php')) ?>"
                >

                    Cancel

                </a>

                <button type="submit">

                    <?= $edit ? 'Update Appointment' : 'Book Appointment' ?>

                </button>

            </div>

        </form>

    </div>


    <!-- SIDE PANELS -->

    <div class="side-panels">


        <!-- Booking Checklist -->

        <div class="card">

            <h2>Booking Checklist</h2>

            <div class="check-list">

                <div class="check-item">

                    <span class="check-number done">✓</span>

                    Select a registered patient

                </div>

                <div class="check-item">

                    <span class="check-number">2</span>

                    Choose a registered doctor

                </div>

                <div class="check-item">

                    <span class="check-number">3</span>

                    Choose an available time slot

                </div>

                <div class="check-item">

                    <span class="check-number">4</span>

                    Confirm and save appointment

                </div>

            </div>

        </div>


        <!-- Scheduling Notes -->

        <div class="card">

            <h2>Scheduling Notes</h2>

            <div class="note-list">

                <div class="note-item">

                    Select a slot for the chosen doctor and date.

                </div>

                <div class="note-item">

                    Duplicate doctor bookings at the same time are prevented.

                </div>

                <div class="note-item">

                    Allocate a queue number when the patient arrives at the clinic.

                </div>

            </div>

        </div>

    </div>

</div>


<!-- PATIENT SEARCH JAVASCRIPT -->

<script>

document.addEventListener('DOMContentLoaded', function () {

    const searchInput = document.getElementById('patientSearch');

    const patientSelect = document.getElementById('patientSelect');

    const searchMessage = document.getElementById('patientSearchMessage');


    // Filter patients while typing
    searchInput.addEventListener('input', function () {

        const searchValue = this.value.toLowerCase().trim();

        let visibleCount = 0;

        const options = patientSelect.options;


        for (let i = 0; i < options.length; i++) {

            const option = options[i];

            // Keep the first placeholder option
            if (i === 0) {
                continue;
            }

            const patientText = option.text.toLowerCase();

            // Check patient name or patient ID
            if (patientText.includes(searchValue)) {

                option.hidden = false;

                visibleCount++;

            } else {

                option.hidden = true;
            }

        }


        // Show search result message
        if (searchValue === '') {

            searchMessage.textContent =
                'Select the correct patient from the list.';

        } else if (visibleCount > 0) {

            searchMessage.textContent =
                visibleCount + ' matching patient(s) found. Select a patient from the list.';

        } else {

            searchMessage.textContent =
                'No matching patients found. Please check the name or patient ID.';

        }

    });


    // Update search box when a patient is selected
    patientSelect.addEventListener('change', function () {

        if (this.selectedIndex > 0) {

            searchInput.value =
                this.options[this.selectedIndex].text;

            searchMessage.textContent =
                'Patient selected successfully.';

        }

    });

});

</script>


<?php page_end(); ?>
