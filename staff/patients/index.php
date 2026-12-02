
<?php

require_once __DIR__ . '/../../includes/app.php';

// Check login and receptionist role
page_start('Patients', 'Patients', ['Receptionist / Clinic Staff']);

// Get search value
$q = trim($_GET['q'] ?? '');

// Retrieve patient records
$sql = "SELECT * FROM patients";
$params = [];

// Search functionality
if ($q !== '') {

    $sql .= " WHERE full_name LIKE ?
              OR patient_code LIKE ?
              OR nic LIKE ?
              OR contact_no LIKE ?
              OR email LIKE ?
              OR emergency_contact LIKE ?
              OR address LIKE ?";

    $like = "%$q%";

    $params = [
        $like,
        $like,
        $like,
        $like,
        $like,
        $like,
        $like
    ];
}

// Display latest registered patients first
$sql .= " ORDER BY id DESC";

$s = $conn->prepare($sql);
$s->execute($params);

?>

<!-- Page Heading -->

<div class="page-head">

    <div>

        <h1>Patient Management</h1>

        <p class="sub">
            Register, search, view, update and delete patient records.
        </p>

    </div>

    <a class="btn"
       href="<?= h(app_url('staff/patients/create.php')) ?>">

        + Register Patient

    </a>

</div>


<!-- Search and Clear Options -->

<form class="toolbar" method="get">

    <input
        type="text"
        name="q"
        value="<?= h($q) ?>"
        placeholder="Search name, patient ID, NIC, phone or emergency contact"
    >

    <button type="submit">
        Search
    </button>

    <a class="btn secondary"
       href="<?= h(app_url('staff/patients/index.php')) ?>">

        Clear

    </a>

</form>


<!-- Patient Information Table -->

<div class="card">

    <div class="table-wrap">

        <table>

            <thead>

                <tr>

                    <th>Patient ID</th>

                    <th>Full Name</th>

                    <th>NIC</th>

                    <th>Date of Birth</th>

                    <th>Gender</th>

                    <th>Contact</th>

                    <th>Email</th>

                    <th>Address</th>

                    <th>Emergency Contact</th>

                    <th>Additional Notes</th>

                    <th>Actions</th>

                </tr>

            </thead>


            <tbody>

                <?php foreach ($s as $r): ?>

                    <tr>

                        <td>
                            <?= h($r['patient_code']) ?>
                        </td>

                        <td>
                            <?= h($r['full_name']) ?>
                        </td>

                        <td>
                            <?= h($r['nic']) ?>
                        </td>

                        <td>
                            <?= h($r['date_of_birth'] ?? '') ?>
                        </td>

                        <td>
                            <?= h($r['gender'] ?? '') ?>
                        </td>

                        <td>
                            <?= h($r['contact_no']) ?>
                        </td>

                        <td>
                            <?= h($r['email']) ?>
                        </td>

                        <td>
                            <?= h($r['address']) ?>
                        </td>

                        <td>
                            <?= h($r['emergency_contact'] ?? '') ?>
                        </td>

                        <td>
                            <?= h($r['notes'] ?? '') ?>
                        </td>

                        <td>

                            <!-- Edit Option -->

                            <a class="text-link"
                               href="<?= h(app_url('staff/patients/edit.php?id='.$r['id'])) ?>">

                                Edit

                            </a>

                            &nbsp; | &nbsp;

                            <!-- Delete Option -->

                            <form
                                style="display:inline"
                                method="post"
                                action="<?= h(app_url('staff/patients/delete.php')) ?>"
                                onsubmit="return confirm('Are you sure you want to delete this patient record?')"
                            >

                                <?php csrf_field(); ?>

                                <input
                                    type="hidden"
                                    name="id"
                                    value="<?= (int)$r['id'] ?>"
                                >

                                <button
                                    type="submit"
                                    class="btn danger"
                                    style="padding:5px 8px"
                                >

                                    Delete

                                </button>

                            </form>

                        </td>

                    </tr>

                <?php endforeach; ?>


                <!-- No Patient Records -->

                <?php if (!$s->rowCount()): ?>

                    <tr>

                        <td colspan="11">
                            No patient records found.
                        </td>

                    </tr>

                <?php endif; ?>

            </tbody>

        </table>

    </div>

</div>


<?php

// End page layout
page_end();

?>
