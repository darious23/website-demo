<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['part_name'];
    $sku = $_POST['sku'];
    $qty = $_POST['qty'];
    $bike_id = $_POST['bike_id'];
    $symptoms = $_POST['symptoms']; // Added this

    $stmt = $conn->prepare("INSERT INTO parts (part_name, part_number, quantity, symptoms) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssis", $name, $sku, $qty, $symptoms);
    $stmt->execute();
    $last_id = $conn->insert_id;

    $stmt_link = $conn->prepare("INSERT INTO compatibility (part_id, bike_id) VALUES (?, ?)");
    $stmt_link->bind_param("ii", $last_id, $bike_id);
    $stmt_link->execute();

    header("Location: dashboard.php");
}
?>