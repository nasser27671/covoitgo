<?php $root = '../';
require __DIR__ . '/header.php'; ?>
<main class='container'>
    <section class="panel">
        <h1 class="mb-4">Connexion</h1>
        <form method="post" action="../traitements/connexion.php"><label class="form-label"
                for="email">Email</label><input class="form-control mb-3" id="email" name="email" type="email"
                required><label class="form-label" for="password">Mot de passe</label><input class="form-control mb-3"
                id="password" name="password" type="password" required><button class="btn btn-success w-100">Se
                connecter</button></form>
        <p class="text-secondary mt-3">Interface de démonstration — traitement PHP à connecter.</p>
    </section>
</main><?php require __DIR__ . '/footer.php'; ?>