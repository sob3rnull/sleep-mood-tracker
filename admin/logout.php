<?php
require_once '../database/db_connect.php';
unset($_SESSION['admin_id'], $_SESSION['admin_name']);
header('Location: login.php');
exit;
?>
