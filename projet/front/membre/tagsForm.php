<link rel="stylesheet" href="../asset/css/popup.css">
<link rel="stylesheet" href="../asset/css/tagsForm.css">

<dialog id="popup-tags">
    <h2 class="titre">Tags de <span data-zone="titre"></span></h2>

    <form action="ajoutTags.php" method="post" class="form-tags">
        <input type="hidden" name="id_vue">

        <!-- Choisir un tag existant -->
        <label for="id-tag">Un tag existant</label>
        <select name="id_tag" id="id-tag">
            <option value="">Choisir</option>
            <?php foreach ($tags as $tag): ?>
                <option value="<?= (int) $tag['idTags'] ?>"><?= htmlspecialchars($tag['nomTags']) ?></option>
            <?php endforeach; ?>
        </select>
        <button type="submit" name="action" value="ajout" class="btn-ajout">Ajouter ce tag</button>

        <!-- Ou en créer un -->
        <label for="nouveau-tag">Ou un nouveau tag</label>
        <input type="text" name="nouveau_tag" id="nouveau-tag" maxlength="255">
        <button type="submit" name="action" value="creer" class="btn-ajout">Créer et ajouter</button>

        <button type="button" data-fermer>Annuler</button>
    </form>
</dialog>
