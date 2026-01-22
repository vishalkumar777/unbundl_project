<?php
session_start();
$con = mysqli_connect("localhost","root","","carsdekho");
if(!$con){
    die("Database connection failed");
}
?>
