<?php
$conn = new mysqli("localhost", "root", "", "moto_parts_db");
if ($conn->connect_error) { die("Connection failed: " . $conn->connect_error); }
?>