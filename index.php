<?php
require_once __DIR__.'/includes/app.php';
if (logged_in()) role_home();
go('login.php');
