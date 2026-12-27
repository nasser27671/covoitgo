<?php

session_start();

require_once __DIR__ . '/../config/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: connexion.php");
    exit;
}

$passenger_id = $_SESSION['user_id'];

$sql = "SELECT reservations.*, trips.departure_city,
        trips.arrival_city, trips.departure_date
        FROM reservations
        INNER JOIN trips ON reservations.trip_id = trips.id
        WHERE reservations.passenger_id = ?";

$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param($stmt, "i", $passenger_id);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

require __DIR__ . '/header.php';

?>

<main class="container py-4">

    <h1 class="mb-4">Mes réservations</h1>

    <?php if (mysqli_num_rows($result) == 0) { ?>

        <p>Aucune réservation.</p>

    <?php } ?>

    <?php while ($r = mysqli_fetch_assoc($result)) { ?>

        <div class="card p-3 mb-3">

            <h3>
                <?= htmlspecialchars($r['departure_city']) ?>
                →
                <?= htmlspecialchars($r['arrival_city']) ?>
            </h3>

            <p>Date : <?= $r['departure_date'] ?></p>

            <p>Places réservées : <?= $r['seats'] ?></p>

            <p>Statut : <?= htmlspecialchars($r['status']) ?></p>

        </div>

    <?php } ?>

</main>

<?php require __DIR__ . '/footer.php'; ?>