<?php

session_start();

require_once __DIR__ . '/../config/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../pages/connexion.php");
    exit;
}

$id = $_POST['id'];
$driver_id = $_SESSION['user_id'];
$departure = $_POST['departure_city'];
$arrival = $_POST['arrival_city'];
$date = $_POST['departure_date'];
$price = $_POST['price'];
$seats = $_POST['available_seats'];

$sql = "UPDATE trips SET
        departure_city = ?,
        arrival_city = ?,
        departure_date = ?,
        price = ?,
        available_seats = ?
        WHERE id = ? AND driver_id = ?";

$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param($stmt, "sssdiii",
    $departure, $arrival, $date, $price, $seats, $id, $driver_id);

mysqli_stmt_execute($stmt);

header("Location: ../pages/mes_trajet.php");
exit;