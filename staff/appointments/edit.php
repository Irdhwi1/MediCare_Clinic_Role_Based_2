<?php
require_once __DIR__ . '/../../includes/app.php';
page_start('Appointment','Appointments',['Receptionist / Clinic Staff']);
$id=(int)($_GET['id']??0);$edit=$id>0;
$data=['patient_id'=>'','doctor_id'=>'','appointment_date'=>'','appointment_time'=>'','reason'=>'','status'=>'Scheduled'];
if($edit){$s=$conn->prepare('SELECT * FROM appointments WHERE id=?');$s->execute([$id]);$data=$s->fetch();if(!$data){flash('Appointment not found.','error');go('staff/appointments/index.php');}}
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){verify_csrf();foreach($data as $k=>$v){$data[$k]=$_POST[$k]??$v;}
if(!$data['patient_id']||!$data['doctor_id']||!$data['appointment_date']||!$data['appointment_time'])$error='Please complete all required appointment fields.';
else{
try{
$check=$conn->prepare("SELECT id FROM appointments WHERE doctor_id=? AND appointment_date=? AND appointment_time=? AND status<>'Cancelled' AND id<>?");
$check->execute([$data['doctor_id'],$data['appointment_date'],$data['appointment_time'],$id]);
if($check->fetch())$error='This doctor already has an appointment at that date and time.';
else{
if($edit){$s=$conn->prepare('UPDATE appointments SET patient_id=?,doctor_id=?,appointment_date=?,appointment_time=?,reason=?,status=? WHERE id=?');$s->execute([$data['patient_id'],$data['doctor_id'],$data['appointment_date'],$data['appointment_time'],$data['reason'],$data['status'],$id]);}
else{$s=$conn->prepare('INSERT INTO appointments(patient_id,doctor_id,appointment_date,appointment_time,reason,status,created_by) VALUES(?,?,?,?,?,?,?)');$s->execute([$data['patient_id'],$data['doctor_id'],$data['appointment_date'],$data['appointment_time'],$data['reason'],$data['status'],$_SESSION['user_id']]);}
flash($edit?'Appointment updated successfully.':'Appointment booked successfully.');go('staff/appointments/index.php');
}
}catch(PDOException $e){$error='Unable to save appointment. Check selected patient and doctor.';}
}}
$patients=$conn->query('SELECT id,patient_code,full_name FROM patients ORDER BY full_name')->fetchAll();
$doctors=$conn->query('SELECT id,full_name FROM doctors WHERE status="Active" ORDER BY full_name')->fetchAll();
$slots=$conn->query('SELECT start_time,end_time FROM time_slots WHERE status="Available" ORDER BY start_time')->fetchAll();
?>
<div class="page-head"><div><h1><?= $edit?'Edit Appointment':'Appointment' ?></h1><p class="sub">Schedule a visit using registered patients and available doctor time slots.</p></div></div>
<div class="appointment-layout"><div class="form-panel"><div class="panel-heading"><h2>Appointment Details</h2><p>Complete the fields to create a new appointment.</p></div>
<?php if($error): ?><div class="hint" style="background:#fff0f0"><?= h($error) ?></div><?php endif; ?>
<form method="post"><?php csrf_field(); ?><div class="form-grid">
<div class="field full"><label>Select Patient *</label><select name="patient_id" required><option value="">Search by patient name or patient ID</option><?php foreach($patients as $p): ?><option value="<?= (int)$p['id'] ?>" <?= (string)$data['patient_id']===(string)$p['id']?'selected':'' ?>><?= h($p['patient_code'].' - '.$p['full_name']) ?></option><?php endforeach; ?></select></div>
<div class="field full"><label>Select Doctor *</label><select name="doctor_id" required><option value="">Choose a registered doctor</option><?php foreach($doctors as $d): ?><option value="<?= (int)$d['id'] ?>" <?= (string)$data['doctor_id']===(string)$d['id']?'selected':'' ?>><?= h($d['full_name']) ?></option><?php endforeach; ?></select></div>
<div class="field"><label>Appointment Date *</label><input type="date" name="appointment_date" required value="<?= h($data['appointment_date']) ?>"></div>
<div class="field"><label>Available Time Slot *</label><select name="appointment_time" required><option value="">Select an available time slot</option><?php foreach($slots as $slot): ?><option value="<?= h($slot['start_time']) ?>" <?= substr((string)$data['appointment_time'],0,5)===substr($slot['start_time'],0,5)?'selected':'' ?>><?= h(substr($slot['start_time'],0,5).' - '.substr($slot['end_time'],0,5)) ?></option><?php endforeach; ?></select></div>
<div class="field"><label>Status</label><select name="status"><?php foreach(['Scheduled','Waiting','In Consultation','Completed','Cancelled'] as $st): ?><option <?= $data['status']===$st?'selected':'' ?>><?= h($st) ?></option><?php endforeach; ?></select></div>
<div class="field"><label>Reason for Visit (Optional)</label><input name="reason" value="<?= h($data['reason']) ?>" placeholder="Enter a short reason if provided"></div>
</div><div class="form-actions"><a class="btn secondary" href="<?= h(app_url('staff/appointments/index.php')) ?>">Cancel</a><button><?= $edit?'Update Appointment':'Book Appointment' ?></button></div></form></div>
<div class="side-panels"><div class="card"><h2>Booking Checklist</h2><div class="check-list"><div class="check-item"><span class="check-number done">✓</span>Select a registered patient</div><div class="check-item"><span class="check-number">2</span>Choose a registered doctor</div><div class="check-item"><span class="check-number">3</span>Choose an available time slot</div><div class="check-item"><span class="check-number">4</span>Confirm and save appointment</div></div></div><div class="card"><h2>Scheduling Notes</h2><div class="note-list"><div class="note-item">Select a slot for the chosen doctor and date.</div><div class="note-item">Duplicate doctor bookings at the same time are prevented.</div><div class="note-item">Allocate a queue number when the patient arrives at the clinic.</div></div></div></div></div>
<?php page_end(); ?>
