<?php

session_start();

require_once __DIR__ . '/../config/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: connexion.php");
    exit;
}

$driver_id = $_SESSION['user_id'];

$sql = "SELECT reservations.*, trips.departure_city,
        trips.arrival_city, users.name AS passager
        FROM reservations
        INNER JOIN trips ON reservations.trip_id = trips.id
        INNER JOIN users ON reservations.passenger_id = users.id
        WHERE trips.driver_id = ?";

$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param($stmt, "i", $driver_id);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

require __DIR__ . '/header.php';

?>

<main class="container py-4">

    <h1 class="mb-4">Réservations reçues</h1>

    <?php if (mysqli_num_rows($result) == 0) { ?>

        <p>Aucune réservation reçue.</p>

    <?php } ?>

    <?php while ($r = mysqli_fetch_assoc($result)) { ?>

        <div class="card p-3 mb-3">

            <h3>
                <?= htmlspecialchars($r['departure_city']) ?>
                →
                <?= htmlspecialchars($r['arrival_city']) ?>
            </h3>

            <p>Passager : <?= htmlspecialchars($r['passager']) ?></p>

            <p>Places réservées : <?= $r['seats'] ?></p>

            <p>Statut : <?= htmlspecialchars($r['status']) ?></p>

            <form method="post" action="../traitements/modifier_statu.php">

                <input type="hidden" name="id" value="<?= $r['id'] ?>">

                <select name="status" class="form-select mb-3">

                    <option value="pending" <?= $r['status'] == 'pending' ? 'selected' : '' ?>>
                        En attente
                    </option>

                    <option value="confirmed" <?= $r['status'] == 'confirmed' ? 'selected' : '' ?>>
                        Confirmée
                    </option>

                    <option value="cancelled" <?= $r['status'] == 'cancelled' ? 'selected' : '' ?>>
                        Annulée
                    </option>

                </select>

                <button class="btn btn-success">Enregistrer</button>

            </form>

        </div>

    <?php } ?>

</main>

<?php require __DIR__ . '/footer.php'; ?>