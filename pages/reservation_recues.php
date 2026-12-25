<?php $root = '../';
require __DIR__ . '/header.php'; ?>
<main class='container'>
    <section class="trip mt-5">
        <h1>Réservations reçues</h1>
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Trajet</th>
                        <th>Places</th>
                        <th>Statut</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Marrakech → Safi</td>
                        <td>2</td>
                        <td>En attente</td>
                    </tr>
                </tbody>
            </table>
        </div><small>Exemple de démonstration</small>
    </section>
</main><?php require __DIR__ . '/footer.php'; ?>