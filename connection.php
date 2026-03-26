<?php

$name = $_POST["name"];
$message = $_POST["number"];
$priority = filter_input(INPUT_POST, "email", FILTER_VALIDATE_INT);
$type = filter_input(INPUT_POST, "health", FILTER_VALIDATE_INT);
$do = filter_input(INPUT_POST, "doctor", FILTER_VALIDATE_BOOL);
$date = $_POST["date"];

if ( ! $terms) {
    die("Terms must be accepted");
}   

$host = "localhost";
$dbname = "connect";
$username = "root";
$password = "";
        
$conn = mysqli_connect(hostname: $host,username: $username,password: $password,database: $dbname);
        
if (mysqli_connect_errno()) {
    die("Connection error: " . mysqli_connect_error());
}           
        
$sql = "INSERT INTO message (name, body, priority, type)
        VALUES (?, ?, ?, ?)";

$stmt = mysqli_stmt_init($conn);

if ( ! mysqli_stmt_prepare($stmt, $sql)) {
    die(mysqli_error($conn));
}

mysqli_stmt_bind_param($stmt, "ssii",$name, $message, $priority,$type);

mysqli_stmt_execute($stmt);

echo "Record saved.";