<link rel="stylesheet" href="../asset/css/style.css">
<link rel="stylesheet" href="../asset/css/avis.css">
<link rel="stylesheet" href="../asset/css/popup.css">

<dialog id="popup-avis">
    <h2 class="titre">Votre avis sur <span data-zone="titre"></span> </h2>
    <form action="avis.php" method="post" class="form-avis">
            <h2 id="titre-avis"></h2>
            <input type="hidden" name="id_vue" id="id-vue">

            <label for="note">Note</label>
            <select name="note" id="note" required>
                <option value="">Choisir</option>
                <option value="1">★</option>
                <option value="2">★★</option>
                <option value="3">★★★</option>
                <option value="4">★★★★</option>
                <option value="5">★★★★★</option>
            </select>

            <label><input type="checkbox" name="coup_coeur" value="1"> Coup de cœur</label>

            <label for="date">Date de visionnage : </label>
            <input type="date" name="date" id="date"
               max="<?= date('Y-m-d') ?>" required>

            <label for="commentaire">Ton avis</label>
            <textarea name="commentaire" id="commentaire" rows="5"></textarea>



            <button type="submit" class="btn-ajout">Enregistrer</button>
            <button type="button" id="fermer-avis" data-fermer>Annuler</button>
    </form>
</dialog>
