<?php

session_start();

require_once __DIR__ . '/../config/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../pages/connexion.php");
    exit;
}

$id = $_POST['id'] ?? 0;
$driver_id = $_SESSION['user_id'];

$sql = "DELETE FROM trips WHERE id = ? AND driver_id = ?";

$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param($stmt, "ii", $id, $driver_id);

mysqli_stmt_execute($stmt);

header("Location: ../pages/mes_trajet.php");
exit;