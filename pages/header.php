<?php

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

?>

<!doctype html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>CovoitGo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="/assets/css/style.css" rel="stylesheet">
</head>

<body>
    <nav class="navbar navbar-expand bg-white border-bottom">
        <div class="container">

            <a class="navbar-brand fw-bold" href="/index.php">
                covoit<span>go.</span>
            </a>

            <div class="d-flex gap-2">

                <?php if (isset($_SESSION['user_id'])) { ?>

                    <span class="btn">
                        Bonjour, <?= htmlspecialchars($_SESSION['name']) ?>
                    </span>

                    <a class="btn btn-light" href="/pages/mes_trajet.php">
                        Mes trajets
                    </a>

                    <a class="btn btn-light" href="/pages/mes_reservation.php">
                        Mes réservations
                    </a>

                    <a class="btn btn-light" href="/pages/reservation_recues.php">
                        Réservations reçues
                    </a>

                    <a class="btn btn-success" href="/pages/publier_trajet.php">
                        + Publier
                    </a>

                    <a class="btn btn-danger" href="/traitements/deconnexion.php">
                        Déconnexion
                    </a>

                <?php } else { ?>

                    <a class="btn btn-light" href="/pages/connexion.php">
                        Connexion
                    </a>

                    <a class="btn btn-light" href="/pages/inscription.php">
                        Inscription
                    </a>

                <?php } ?>

            </div>
        </div>
    </nav>