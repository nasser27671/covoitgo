<?php

session_start();

require_once __DIR__ . '/../config/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: connexion.php");
    exit;
}

$id = $_GET['id'] ?? 0;
$driver_id = $_SESSION['user_id'];

$sql = "SELECT * FROM trips WHERE id = ? AND driver_id = ?";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "ii", $id, $driver_id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$trip = mysqli_fetch_assoc($result);

if (!$trip) {
    exit("Trajet introuvable.");
}

require __DIR__ . '/header.php';

?>

<main class="container">
    <section class="panel">

        <h1>Modifier un trajet</h1>

        <form method="post" action="../traitements/modifier_trajet.php">

            <input type="hidden" name="id" value="<?= $trip['id'] ?>">

            <label>Ville de départ</label>
            <input class="form-control mb-3" name="departure_city"
                value="<?= htmlspecialchars($trip['departure_city']) ?>" required>

            <label>Ville d'arrivée</label>
            <input class="form-control mb-3" name="arrival_city"
                value="<?= htmlspecialchars($trip['arrival_city']) ?>" required>

            <label>Date de départ</label>
            <input class="form-control mb-3" type="datetime-local"
                name="departure_date"
                value="<?= date('Y-m-d\TH:i', strtotime($trip['departure_date'])) ?>" required>

            <label>Prix</label>
            <input class="form-control mb-3" type="number" name="price"
                value="<?= $trip['price'] ?>" min="1" step="0.01" required>

            <label>Places disponibles</label>
            <input class="form-control mb-3" type="number" name="available_seats"
                value="<?= $trip['available_seats'] ?>" min="1" required>

            <button class="btn btn-success w-100">Enregistrer</button>

        </form>

    </section>
</main>

<?php require __DIR__ . '/footer.php'; ?>