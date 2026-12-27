<?php

session_start();

require_once __DIR__ . '/../config/db.php';

$id = $_GET['id'] ?? 0;

$sql = "SELECT trips.*, users.name AS conducteur,
        trips.available_seats - (
            SELECT COALESCE(SUM(reservations.seats), 0)
            FROM reservations
            WHERE reservations.trip_id = trips.id
            AND reservations.status != 'cancelled'
        ) AS remaining_seats
        FROM trips
        INNER JOIN users ON trips.driver_id = users.id
        WHERE trips.id = ?";

$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param($stmt, "i", $id);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

$trip = mysqli_fetch_assoc($result);

if (!$trip) {
    exit("Trajet introuvable.");
}

require __DIR__ . '/header.php';

?>

<main class="container py-4">

    <section class="panel">

        <h1>
            <?= htmlspecialchars($trip['departure_city']) ?>
            →
            <?= htmlspecialchars($trip['arrival_city']) ?>
        </h1>

        <p>Conducteur : <?= htmlspecialchars($trip['conducteur']) ?></p>

        <p>Date : <?= $trip['departure_date'] ?></p>

        <p>Prix : <?= $trip['price'] ?> DH</p>

        <p>Places disponibles : <?= $trip['remaining_seats'] ?></p>

        <form method="post" action="../traitements/reserver.php">

            <input type="hidden" name="trip_id" value="<?= $trip['id'] ?>">

            <label>Nombre de places</label>

            <input type="number" name="seats"
                class="form-control mb-3" min="1" required>

            <button class="btn btn-success">Réserver</button>

        </form>

        <a href="/index.php" class="btn btn-secondary mt-3">
            Retour
        </a>

    </section>

</main>

<?php require __DIR__ . '/footer.php'; ?>