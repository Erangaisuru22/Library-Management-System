<?php
include "db.php";

$username = "admin";
$password = "admin123";

$hashed_password = password_hash($password, PASSWORD_DEFAULT);

$sql = "INSERT INTO managers (username, password) VALUES (?, ?)";
$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param($stmt, "ss", $username, $hashed_password);

if (mysqli_stmt_execute($stmt)) {
    echo "Manager account created successfully.<br>";
    echo "Username: admin<br>";
    echo "Password: admin123<br>";
    echo "<b>Now delete create_manager.php file for security.</b>";
} else {
    echo "Error: " . mysqli_error($conn);
}
?>