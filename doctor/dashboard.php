<?php
require_once __DIR__.'/../includes/app.php';
page_start('Doctor Dashboard','Dashboard',['Doctor']);
$s=$conn->prepare('SELECT id FROM doctors WHERE user_id=?');$s->execute([$_SESSION['user_id']]);$doctor=$s->fetch();
$total=$waiting=0;
if($doctor){$today=date('Y-m-d');$s=$conn->prepare('SELECT COUNT(*) FROM appointments WHERE doctor_id=? AND appointment_date=?');$s->execute([$doctor['id'],$today]);$total=(int)$s->fetchColumn();$s=$conn->prepare("SELECT COUNT(*) FROM appointments WHERE doctor_id=? AND appointment_date=? AND status='Waiting'");$s->execute([$doctor['id'],$today]);$waiting=(int)$s->fetchColumn();}
?>
<div class="page-head"><div><h1>Doctor Dashboard</h1><p class="sub">View your scheduled appointments and assigned patient queue.</p></div></div>
<div class="grid"><div class="card metric-card"><div class="metric-label">My Appointments Today</div><div class="metric"><?= $total ?></div></div><div class="card metric-card"><div class="metric-label">Waiting Patients</div><div class="metric"><?= $waiting ?></div></div></div>
<div class="card" style="margin-top:14px"><h2>My Clinical Activities</h2><div class="queue-list"><a class="queue-item" href="<?= h(app_url('doctor/appointments/index.php')) ?>">View my appointments →</a><a class="queue-item" href="<?= h(app_url('doctor/queue/index.php')) ?>">View and update my queue →</a><a class="queue-item" href="<?= h(app_url('doctor/profile/index.php')) ?>">View my profile →</a></div><?php if(!$doctor): ?><div class="hint">Your doctor login has not yet been linked to a doctor record. Ask the administrator to link your account under Doctor Management.</div><?php endif; ?></div>
<?php page_end(); ?>
