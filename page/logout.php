<?php
require_once '../database/db_connect.php';
session_destroy();
header('Location: login.php');
exit;
?>
