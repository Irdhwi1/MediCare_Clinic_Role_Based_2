<?php
require_once __DIR__ . '/../../includes/app.php';
require_role(['Receptionist / Clinic Staff']);verify_csrf();
$id=(int)($_POST['id']??0);
try{$s=$conn->prepare('DELETE FROM patients WHERE id=?');$s->execute([$id]);flash('Patient record deleted.');}
catch(PDOException $e){flash('This patient cannot be deleted because related appointments exist. Cancel or remove those appointments first.','error');}
go('staff/patients/index.php');
