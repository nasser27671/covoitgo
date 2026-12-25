<?php

require_once __DIR__ . '/config/db.php';
$departure = $_GET['departure_city'] ?? '';
$arrival = $_GET['arrival_city'] ?? '';

$sql = "SELECT trips.*, users.name AS conducteur
        FROM trips
        INNER JOIN users
        ON trips.driver_id = users.id
        WHERE trips.available_seats > 0
        AND trips.departure_city LIKE ?
        AND trips.arrival_city LIKE ?
        ORDER BY trips.departure_date ASC";

$stmt = mysqli_prepare($conn, $sql);
$departure = '%' . $departure . '%';
$arrival = '%' . $arrival . '%';
mysqli_stmt_bind_param($stmt, "ss", $departure, $arrival);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

require __DIR__ . '/pages/header.php';

?>

<main class="container py-4">

    <section class="hero">

        <p class="eyebrow">
            LE COVOITURAGE AU MAROC
        </p>

        <h1>La route est meilleure à plusieurs.</h1>

        <p class="lead">
            Partagez vos trajets, réduisez vos dépenses
            et faites de nouvelles rencontres.
        </p>

    </section>

    <form class="search row g-3" method="get">

        <div class="col-md">

            <label class="form-label">Départ</label>

            <input class="form-control" name="departure_city" placeholder="Marrakech">

        </div>

        <div class="col-md">

            <label class="form-label">Arrivée</label>

            <input class="form-control" name="arrival_city" placeholder="Safi">

        </div>

        <div class="col-md-auto align-self-end">

            <button class="btn btn-success p-3">
                Rechercher
            </button>

        </div>

    </form>

    <div class="d-flex justify-content-between align-items-center mt-5 mb-3">

        <h2>Trajets disponibles</h2>

        <small class="text-secondary">
            <?= mysqli_num_rows($result) ?> trajets
        </small>

    </div>

    <div class="row g-3">

        <?php if (mysqli_num_rows($result) == 0): ?>

            <p>Aucun trajet disponible.</p>

        <?php endif; ?>

        <?php while ($t = mysqli_fetch_assoc($result)): ?>

            <div class="col-md-4">

                <article class="trip">

                    <small class="text-secondary">

                        <?= date(
                            'd/m/Y H:i',
                            strtotime($t['departure_date'])
                        ) ?>

                    </small>

                    <div class="route my-3">

                        <h5>
                            <?= htmlspecialchars($t['departure_city']) ?>
                        </h5>

                        <h5>
                            <?= htmlspecialchars($t['arrival_city']) ?>
                        </h5>

                    </div>

                    <p>
                        <?= htmlspecialchars($t['conducteur']) ?>
                        · <?= $t['available_seats'] ?> places
                    </p>

                    <div class="d-flex justify-content-between align-items-center">

                        <span class="price">
                            <?= $t['price'] ?> DH
                        </span>

                        <a class="btn btn-outline-success" href="pages/trajet.php?id=<?= $t['id'] ?>">

                            Voir le trajet

                        </a>

                    </div>

                </article>

            </div>

        <?php endwhile; ?>

    </div>

</main>

<?php require __DIR__ . '/pages/footer.php'; ?>