<?php
include 'config/database.php';

$fullname = "Administrator";
$username = "admin";
$email = "admin@gmail.com";
$password = password_hash("admin123", PASSWORD_DEFAULT);

// Fixed: parameters now match the INSERT order
$stmt = mysqli_prepare($conn, "INSERT INTO users(fullname, username, email, password) VALUES(?,?,?,?)");

// Fixed: parameter order matches the VALUES order
mysqli_stmt_bind_param($stmt, "ssss", $fullname, $username, $email, $password);

if(mysqli_stmt_execute($stmt)){
    echo "Admin account created successfully!";
}else{
    echo "Error: " . mysqli_error($conn);
}

// Close the statement
mysqli_stmt_close($stmt);
// Close the connection
mysqli_close($conn);
?>