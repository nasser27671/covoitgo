<?php

session_start();

require_once __DIR__ . '/../config/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../pages/connexion.php");
    exit;
}

$passenger_id = $_SESSION['user_id'];
$trip_id = $_POST['trip_id'] ?? 0;
$seats = filter_var($_POST['seats'] ?? 0, FILTER_VALIDATE_INT);

if ($seats === false || $seats <= 0) {
    exit("Nombre de places invalide.");
}

mysqli_begin_transaction($conn);

$sql = "SELECT * FROM trips WHERE id = ? FOR UPDATE";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $trip_id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$trip = mysqli_fetch_assoc($result);

if (!$trip) {
    mysqli_rollback($conn);
    exit("Trajet introuvable.");
}

if ($trip['driver_id'] == $passenger_id) {
    mysqli_rollback($conn);
    exit("Vous ne pouvez pas réserver votre propre trajet.");
}


$sql = "SELECT COALESCE(SUM(seats), 0) AS reserved
        FROM reservations
        WHERE trip_id = ?
        AND status != 'cancelled'";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $trip_id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$reservation = mysqli_fetch_assoc($result);

$remaining = $trip['available_seats'] - $reservation['reserved'];

if ($seats > $remaining) {
    mysqli_rollback($conn);
    exit("Il n'y a pas assez de places disponibles.");
}


$sql = "INSERT INTO reservations
        (trip_id, passenger_id, seats, status)
        VALUES (?, ?, ?, 'pending')";

$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param($stmt, "iii", $trip_id, $passenger_id, $seats);

mysqli_stmt_execute($stmt);

mysqli_commit($conn);

header("Location: ../pages/mes_reservation.php");
exit;