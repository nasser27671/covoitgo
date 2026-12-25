<?php $root = '../';
require __DIR__ . '/header.php'; ?>
<main class='container'>
    <section class="panel">
        <h1>Marrakech → Safi</h1>
        <p>Ahmed · 60 DH · 3 places</p>
        <form onsubmit="return false"><label>Nombre de places</label><input type="number" name="seats" min="1"
                class="form-control my-3"><button class="btn btn-success">Réserver</button></form>
        <hr>
        <h2>Laisser un avis</h2>
        <form onsubmit="return false"><label>Note</label><select name="rating" class="form-select my-2">
                <option>5</option>
                <option>4</option>
                <option>3</option>
                <option>2</option>
                <option>1</option>
            </select><textarea name="comment" class="form-control mb-3" placeholder="Commentaire"></textarea><button
                class="btn btn-success">Envoyer</button></form><small>Exemple de démonstration</small>
    </section>
</main><?php require __DIR__ . '/footer.php'; ?>