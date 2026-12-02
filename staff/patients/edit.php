<?php
require_once __DIR__ . '/../../includes/app.php';
page_start('Patient Registration','Patients',['Receptionist / Clinic Staff']);
$id=(int)($_GET['id']??0);$edit=$id>0;$data=['full_name'=>'','nic'=>'','date_of_birth'=>'','gender'=>'','contact_no'=>'','email'=>'','address'=>'','emergency_contact'=>'','notes'=>''];
if($edit){$s=$conn->prepare('SELECT * FROM patients WHERE id=?');$s->execute([$id]);$data=$s->fetch();if(!$data){flash('Patient not found.','error');go('staff/patients/index.php');}}
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){verify_csrf();foreach($data as $k=>$v){$data[$k]=trim($_POST[$k]??'');}
if($data['full_name']===''||$data['nic']===''||$data['contact_no']==='')$error='Full name, NIC and contact number are required.';
else{
try{
if($edit){$s=$conn->prepare('UPDATE patients SET full_name=?,nic=?,date_of_birth=?,gender=?,contact_no=?,email=?,address=?,emergency_contact=?,notes=? WHERE id=?');$s->execute([$data['full_name'],$data['nic'],$data['date_of_birth']?:null,$data['gender'],$data['contact_no'],$data['email'],$data['address'],$data['emergency_contact'],$data['notes'],$id]);}
else{$code='P'.date('ymd').strtoupper(bin2hex(random_bytes(2)));$s=$conn->prepare('INSERT INTO patients(patient_code,full_name,nic,date_of_birth,gender,contact_no,email,address,emergency_contact,notes) VALUES(?,?,?,?,?,?,?,?,?,?)');$s->execute([$code,$data['full_name'],$data['nic'],$data['date_of_birth']?:null,$data['gender'],$data['contact_no'],$data['email'],$data['address'],$data['emergency_contact'],$data['notes']]);}
flash($edit?'Patient updated successfully.':'Patient registered successfully.');go('staff/patients/index.php');
}catch(PDOException $e){$error='Could not save patient. Check whether the NIC is already registered.';}
}}
?>
<div class="page-head"><div><h1><?= $edit?'Edit Patient':'Patient Registration' ?></h1><p class="sub">Register a new patient or update an existing patient record.</p></div><a class="btn secondary" href="<?= h(app_url('staff/patients/index.php')) ?>">Search Existing Patients</a></div>
<div class="form-panel"><div class="panel-heading"><h2>Patient Information</h2><p>Enter the patient's details below. Fields marked with * are required.</p></div>
<?php if($error): ?><div class="hint" style="background:#fff0f0"><?= h($error) ?></div><?php endif; ?>
<form method="post"><?php csrf_field(); ?><div class="form-grid">
<div class="field"><label>Full Name *</label><input name="full_name" required value="<?= h($data['full_name']) ?>" placeholder="Enter patient full name"></div>
<div class="field"><label>NIC / Identification Number *</label><input name="nic" required value="<?= h($data['nic']) ?>" placeholder="Enter NIC or other ID"></div>
<div class="field"><label>Date of Birth</label><input type="date" name="date_of_birth" value="<?= h($data['date_of_birth']) ?>"></div>
<div class="field"><label>Gender</label><select name="gender"><option value="">Select gender</option><?php foreach(['Female','Male','Other'] as $g): ?><option <?= $data['gender']===$g?'selected':'' ?>><?= h($g) ?></option><?php endforeach; ?></select></div>
<div class="field"><label>Contact Number *</label><input name="contact_no" required value="<?= h($data['contact_no']) ?>" placeholder="07X XXX XXXX"></div>
<div class="field"><label>Email Address</label><input type="email" name="email" value="<?= h($data['email']) ?>" placeholder="example@gmail.com"></div>
<div class="field"><label>Address</label><input name="address" value="<?= h($data['address']) ?>" placeholder="Street, city"></div>
<div class="field"><label>Emergency Contact (Optional)</label><input name="emergency_contact" value="<?= h($data['emergency_contact']) ?>" placeholder="Contact person's name and phone"></div>
<div class="field full"><label>Additional Notes (Optional)</label><textarea name="notes"><?= h($data['notes']) ?></textarea></div>
</div><div class="form-actions"><a class="btn secondary" href="<?= h(app_url('staff/patients/index.php')) ?>">Cancel</a><button type="submit"><?= $edit?'Update Patient':'Save Patient' ?></button></div></form><div class="hint">ⓘ Check for existing patient records before saving a new record.</div></div>
<?php page_end(); ?>
