<?php
require_once __DIR__ . '/../../includes/app.php';
page_start('Appointments','Appointments',['Receptionist / Clinic Staff']);
$q=trim($_GET['date']??'');$sql="SELECT a.*,p.full_name patient,d.full_name doctor FROM appointments a JOIN patients p ON p.id=a.patient_id JOIN doctors d ON d.id=a.doctor_id";$params=[];
if($q!==''){$sql.=" WHERE a.appointment_date=?";$params[]=$q;}
$sql.=" ORDER BY a.appointment_date DESC,a.appointment_time DESC";$s=$conn->prepare($sql);$s->execute($params);
?>
<div class="page-head"><div><h1>Appointment Management</h1><p class="sub">Create, view, update and cancel patient appointments.</p></div><?php if(can_manage_clinic()): ?><a class="btn" href="<?= h(app_url('staff/appointments/create.php')) ?>">+ Book Appointment</a><?php endif; ?></div>
<form class="toolbar" method="get"><input type="date" name="date" value="<?= h($q) ?>"><button>Filter</button><a class="btn secondary" href="<?= h(app_url('staff/appointments/index.php')) ?>">Clear</a></form>
<div class="card"><div class="table-wrap"><table><thead><tr><th>ID</th><th>Patient</th><th>Doctor</th><th>Date</th><th>Time</th><th>Status</th><th>Actions</th></tr></thead><tbody>
<?php foreach($s as $r): ?><tr><td>A<?= (int)$r['id'] ?></td><td><?= h($r['patient']) ?></td><td><?= h($r['doctor']) ?></td><td><?= h($r['appointment_date']) ?></td><td><?= h(substr($r['appointment_time'],0,5)) ?></td><td><?= h($r['status']) ?></td><td><?php if(can_manage_clinic()): ?><a class="text-link" href="<?= h(app_url('staff/appointments/edit.php?id='.$r['id'])) ?>">Edit</a> <form style="display:inline" method="post" action="<?= h(app_url('staff/appointments/delete.php')) ?>" onsubmit="return confirm('Cancel this appointment?')"><?php csrf_field(); ?><input type="hidden" name="id" value="<?= (int)$r['id'] ?>"><button class="btn danger" style="padding:5px 8px">Cancel</button></form><?php else: ?>View<?php endif; ?></td></tr><?php endforeach; ?>
<?php if(!$s->rowCount()): ?><tr><td colspan="7">No appointments found.</td></tr><?php endif; ?>
</tbody></table></div></div>
<?php page_end(); ?>
