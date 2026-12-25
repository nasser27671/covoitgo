<?php

session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: connexion.php");
    exit;
}

$root = '../';
require __DIR__ . '/header.php';

?>

<main class="container">
    <section class="panel">

        <h1 class="mb-4">Publier un trajet</h1>

        <form method="post" action="../traitements/ajouter_trajet.php">

            <label class="form-label">Ville de départ</label>
            <input class="form-control mb-3" type="text" name="departure_city" required>

            <label class="form-label">Ville d'arrivée</label>
            <input class="form-control mb-3" type="text" name="arrival_city" required>

            <label class="form-label">Date de départ</label>
            <input class="form-control mb-3" type="datetime-local" name="departure_date" required>

            <label class="form-label">Prix (DH)</label>
            <input class="form-control mb-3" type="number" name="price" min="1" step="0.01" required>

            <label class="form-label">Places disponibles</label>
            <input class="form-control mb-3" type="number" name="available_seats" min="1" required>

            <button class="btn btn-success w-100">Publier</button>

        </form>

    </section>
</main>

<?php require __DIR__ . '/footer.php'; ?>