<?php
require_once __DIR__.'/../includes/app.php';
page_start('Administrator Dashboard','Dashboard',['Administrator']);
$users=(int)$conn->query("SELECT COUNT(*) FROM users")->fetchColumn();
$doctors=(int)$conn->query("SELECT COUNT(*) FROM doctors")->fetchColumn();
$patients=(int)$conn->query("SELECT COUNT(*) FROM patients")->fetchColumn();
$today=date('Y-m-d');$s=$conn->prepare("SELECT COUNT(*) FROM appointments WHERE appointment_date=?");$s->execute([$today]);$apps=(int)$s->fetchColumn();
?>
<div class="page-head"><div><h1>Administrator Dashboard</h1><p class="sub">Manage clinic users, doctors, availability and reports.</p></div></div>
<div class="grid"><?php foreach([['System Users',$users],['Doctors',$doctors],['Patients',$patients],['Appointments Today',$apps]] as $c): ?><div class="card metric-card"><div class="metric-label"><?= h($c[0]) ?></div><div class="metric"><?= $c[1] ?></div></div><?php endforeach; ?></div>
<div class="dashboard-columns"><div class="card"><h2>System Administration</h2><p class="card-sub">Administrator-only management functions</p><div class="queue-list"><?php foreach([['Manage Staff Accounts','admin/users/index.php'],['Manage Doctors','admin/doctors/index.php'],['Configure Time Slots','admin/time-slots/index.php'],['Generate Reports','admin/reports/index.php'],['View Notifications','admin/notifications/index.php']] as $x): ?><a class="queue-item" href="<?= h(app_url($x[1])) ?>"><?= h($x[0]) ?> →</a><?php endforeach; ?></div></div><div class="card"><h2>Role responsibilities</h2><div class="note-list"><div class="note-item">Administrator maintains users, doctor records and clinic availability.</div><div class="note-item">Receptionist manages patient registration, appointments and queue allocation.</div><div class="note-item">Doctor views assigned appointments and updates consultation progress.</div></div></div></div>
<?php page_end(); ?>
