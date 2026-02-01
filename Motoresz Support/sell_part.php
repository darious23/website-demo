<?php
include 'db.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    // Check current quantity first
    $check = $conn->query("SELECT quantity FROM parts WHERE id = $id");
    $row = $check->fetch_assoc();

    if ($row['quantity'] > 0) {
        // Subtract 1 from stock
        $conn->query("UPDATE parts SET quantity = quantity - 1 WHERE id = $id");
        header("Location: dashboard.php?sale=success");
    } else {
        echo "<script>alert('Out of Stock!'); window.location.href='dashboard.php';</script>";
    }
}
?>