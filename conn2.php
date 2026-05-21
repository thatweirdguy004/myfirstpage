<?php
session_start();


$conn = new PDO("mysql:host=localhost;dbname=student_records", "root", "");
$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

?>