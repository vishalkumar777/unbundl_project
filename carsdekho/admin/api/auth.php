<?php
include_once('../config/db.php');

if (!isset($_SESSION['LOGIN']) || $_SESSION['LOGIN'] !== 'yes') {
    header('Location: index.php');
    exit;
}
?>