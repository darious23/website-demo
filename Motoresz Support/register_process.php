<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = mysqli_real_escape_string($conn, $_POST['new_user']);
    $pass = $_POST['new_pass'];

    // Security: Check for minimum length on server side too
    if (strlen($pass) < 6) {
        die("<script>alert('Password too short!'); window.history.back();</script>");
    }

    $hashed_pass = password_hash($pass, PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
    $stmt->bind_param("ss", $user, $hashed_pass);

    if ($stmt->execute()) {
        echo "<script>alert('Technician Account Created!'); window.location.href='index.php';</script>";
    } else {
        echo "<script>alert('Username already taken!'); window.history.back();</script>";
    }
    
    $stmt->close();
    $conn->close();
}
?>