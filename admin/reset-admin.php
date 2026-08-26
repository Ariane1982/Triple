<?php

require_once "../includes/db.php";

$username = "admin";
$password = "Admin@123";

$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

$stmt = $conn->prepare(
    "UPDATE users SET password = ? WHERE username = ?"
);

$stmt->bind_param(
    "ss",
    $hashedPassword,
    $username
);

if ($stmt->execute()) {

    echo "<h2>Admin password reset successfully.</h2>";
    echo "<p>Username: <strong>admin</strong></p>";
    echo "<p>Password: <strong>Admin@123</strong></p>";
    echo "<p>Delete this reset_admin.php file after testing.</p>";

} else {

    echo "Error: " . $stmt->error;

}

$stmt->close();
$conn->close();