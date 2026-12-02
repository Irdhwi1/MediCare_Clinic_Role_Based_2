<?php
require_once __DIR__ . '/../../includes/app.php';
page_start('Doctors','Doctors',['Administrator']);
$s=$conn->query('SELECT d.*,u.username linked_username FROM doctors d LEFT JOIN users u ON u.id=d.user_id ORDER BY d.full_name');
?>
<div class="page-head"><div><h1>Doctors & Availability</h1><p class="sub">View registered doctors and their professional details.</p></div><?php if(current_role()==='Administrator'): ?><a class="btn" href="<?= h(app_url('admin/doctors/create.php')) ?>">+ Add Doctor</a><?php endif; ?></div>
<div class="card"><div class="table-wrap"><table><thead><tr><th>Doctor ID</th><th>Name</th><th>Specialty</th><th>Phone</th><th>Email</th><th>Login Account</th><th>Status</th></tr></thead><tbody><?php foreach($s as $d): ?><tr><td>D<?= (int)$d['id'] ?></td><td><?= h($d['full_name']) ?></td><td><?= h($d['specialty']) ?></td><td><?= h($d['phone']) ?></td><td><?= h($d['email']) ?></td><td><?= h($d['linked_username']??'Not linked') ?></td><td><?= h($d['status']) ?></td></tr><?php endforeach; ?></tbody></table></div></div>
<?php page_end(); ?>
