<?php

session_start();

require_once __DIR__ . '/../config/db.php';
if(!isset($_SESSION['user_id'])){
    header("Location: ../pages/connexion.php");
    exit;
}

$driver_id = $_SESSION['user_id'];
$departure = $_POST['departure_city'];
$arrival = $_POST['arrival_city'];
$date = $_POST['departure_date'];
$price = $_POST['price'];
$seats = $_POST['available_seats'];

$sql = "INSERT INTO trips (driver_id,departure_city,arrival_city,departure_date,price,available_seats)
VALUES
(?,?,?,?,?,?)";

$stmt = mysqli_prepare($conn,$sql);

mysqli_stmt_bind_param($stmt, "isssdi", $driver_id,$departure,$arrival,$date,$price,$seats);
mysqli_stmt_execute($stmt);

header("location: ../index.php");
exit;
