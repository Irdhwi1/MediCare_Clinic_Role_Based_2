<?php
require_once __DIR__.'/../../includes/app.php';
page_start('Add Doctor','Doctors',['Administrator']);
$error='';
$accounts=$conn->query("SELECT id,full_name,username FROM users WHERE role='Doctor' AND status='Active' ORDER BY full_name")->fetchAll();
if($_SERVER['REQUEST_METHOD']==='POST'){
 verify_csrf();
 $name=trim($_POST['full_name']??'');$spec=trim($_POST['specialty']??'');$phone=trim($_POST['phone']??'');$email=trim($_POST['email']??'');$uid=(int)($_POST['user_id']??0);
 if($name==='')$error='Doctor name is required.';
 else{
  try{$s=$conn->prepare('INSERT INTO doctors(full_name,user_id,specialty,phone,email) VALUES(?,?,?,?,?)');$s->execute([$name,$uid?:null,$spec,$phone,$email]);flash('Doctor record created and login account linked.');go('admin/doctors/index.php');}
  catch(PDOException $e){$error='Could not save doctor. Check whether the selected account is already linked.';}
 }
}
?>
<div class="page-head"><div><h1>Add Doctor</h1><p class="sub">Register a doctor and optionally link their Doctor login account.</p></div></div>
<div class="form-panel"><?php if($error): ?><div class="hint" style="background:#fff0f0"><?= h($error) ?></div><?php endif; ?><form method="post"><?php csrf_field(); ?><div class="form-grid"><div class="field"><label>Doctor Name *</label><input name="full_name" required></div><div class="field"><label>Link Doctor Login Account</label><select name="user_id"><option value="">Select doctor account (optional)</option><?php foreach($accounts as $a): ?><option value="<?= (int)$a['id'] ?>"><?= h($a['full_name'].' ('.$a['username'].')') ?></option><?php endforeach; ?></select></div><div class="field"><label>Specialty</label><input name="specialty"></div><div class="field"><label>Phone</label><input name="phone"></div><div class="field"><label>Email</label><input type="email" name="email"></div></div><div class="form-actions"><a class="btn secondary" href="<?= h(app_url('admin/doctors/index.php')) ?>">Cancel</a><button>Save Doctor</button></div></form></div>
<?php page_end(); ?>
