<?php

session_start();

require_once __DIR__ . '/../config/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: connexion.php");
    exit;
}

$driver_id = $_SESSION['user_id'];

$sql = "SELECT * FROM trips WHERE driver_id = ?";

$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param($stmt, "i", $driver_id);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

$root = '../';
require __DIR__ . '/header.php';

?>

<main class="container py-4">

    <h1>Mes trajets</h1>

    <?php if (mysqli_num_rows($result) == 0) { ?>

        <p>Aucun trajet publié.</p>

    <?php } ?>

    <?php while ($trip = mysqli_fetch_assoc($result)) { ?>

        <div class="card p-3 mb-3">

            <h3>
                <?= htmlspecialchars($trip['departure_city']) ?>
                →
                <?= htmlspecialchars($trip['arrival_city']) ?>
            </h3>

            <p>Date : <?= $trip['departure_date'] ?></p>

            <p>Prix : <?= $trip['price'] ?> DH</p>

            <p>Places : <?= $trip['available_seats'] ?></p>

            <div class="d-flex gap-2">

                <a class="btn btn-warning"
                   href="modifier_trajet.php?id=<?= $trip['id'] ?>">
                    Modifier
                </a>

                <form method="post" action="../traitements/supprimer_trajet.php">

                    <input type="hidden" name="id" value="<?= $trip['id'] ?>">

                    <button class="btn btn-danger">Supprimer</button>

                </form>

            </div>

        </div>

    <?php } ?>

</main>

<?php require __DIR__ . '/footer.php'; ?>