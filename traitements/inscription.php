<?php

require_once __DIR__ . '/../config/db.php';

$name = $_POST['name'] ?? '';
$email = $_POST['email'] ?? '';
$phone = $_POST['phone'] ?? '';
$password = $_POST['password'] ?? '';

if ($name == '' || $email == '' || $phone == '' || $password == '') {
    exit("Veuillez remplir tous les champs.");
}

$password = password_hash($password, PASSWORD_DEFAULT);

$sql = "INSERT INTO users (name, email, phone, password)
        VALUES (?, ?, ?, ?)";

$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param($stmt, "ssss", $name, $email, $phone, $password);

mysqli_stmt_execute($stmt);

header("Location: ../pages/connexion.php");
exit;