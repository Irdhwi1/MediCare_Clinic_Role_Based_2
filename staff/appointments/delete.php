<?php
require_once __DIR__ . '/../../includes/app.php';
require_role(['Receptionist / Clinic Staff']);verify_csrf();
$id=(int)($_POST['id']??0);$s=$conn->prepare("UPDATE appointments SET status='Cancelled' WHERE id=?");$s->execute([$id]);flash('Appointment cancelled.');go('staff/appointments/index.php');
