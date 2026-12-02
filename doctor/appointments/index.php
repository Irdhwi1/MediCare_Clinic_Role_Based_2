<?php
require_once __DIR__.'/../../includes/app.php';
page_start('My Appointments','My Appointments',['Doctor']);
$s=$conn->prepare('SELECT id FROM doctors WHERE user_id=?');$s->execute([$_SESSION['user_id']]);$doctor=$s->fetch();
$rows=[];
if($doctor){$s=$conn->prepare('SELECT a.*,p.full_name patient FROM appointments a JOIN patients p ON p.id=a.patient_id WHERE a.doctor_id=? ORDER BY a.appointment_date DESC,a.appointment_time DESC');$s->execute([$doctor['id']]);$rows=$s->fetchAll();}
?>
<div class="page-head"><div><h1>My Appointments</h1><p class="sub">View appointments assigned to your doctor account.</p></div></div>
<div class="card"><div class="table-wrap"><table><thead><tr><th>Patient</th><th>Date</th><th>Time</th><th>Reason</th><th>Status</th></tr></thead><tbody><?php foreach($rows as $r): ?><tr><td><?= h($r['patient']) ?></td><td><?= h($r['appointment_date']) ?></td><td><?= h(substr($r['appointment_time'],0,5)) ?></td><td><?= h($r['reason']) ?></td><td><?= h($r['status']) ?></td></tr><?php endforeach; ?><?php if(!$doctor): ?><tr><td colspan="5">Your login account is not linked to a doctor record. Contact the administrator.</td></tr><?php elseif(!$rows): ?><tr><td colspan="5">No appointments are assigned to you.</td></tr><?php endif; ?></tbody></table></div></div>
<?php page_end(); ?>
