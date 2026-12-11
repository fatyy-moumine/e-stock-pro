<?php $categories = $categories ?? []; ?>
<div class="form-page">
    <h2>Ajouter un produit</h2>

    <?php if (!empty($erreurs['global'])): ?>
        <div class="erreur"><?php echo e($erreurs['global']); ?></div>
    <?php endif; ?>

    <form method="POST" action="index.php?route=produit/ajouter" class="form-card">
        <div class="form-group">
            <label for="libelle">Libellé</label>
            <input type="text" id="libelle" name="libelle" value="<?php echo e($ancien['libelle'] ?? ''); ?>">
            <?php if (!empty($erreurs['libelle'])): ?>
                <div class="erreur"><?php echo e($erreurs['libelle']); ?></div>
            <?php endif; ?>
        </div>

        <div class="form-group">
            <label for="prix">Prix unitaire</label>
            <input type="number" step="0.01" id="prix" name="prix" value="<?php echo e($ancien['prix'] ?? ''); ?>">
            <?php if (!empty($erreurs['prix'])): ?>
                <div class="erreur"><?php echo e($erreurs['prix']); ?></div>
            <?php endif; ?>
        </div>

        <div class="form-group">
            <label for="quantite">Quantité initiale</label>
            <input type="number" id="quantite" name="quantite" value="<?php echo e($ancien['quantite'] ?? ''); ?>">
            <?php if (!empty($erreurs['quantite'])): ?>
                <div class="erreur"><?php echo e($erreurs['quantite']); ?></div>
            <?php endif; ?>
        </div>

        <div class="form-group">
            <label for="seuil_alerte">Seuil d'alerte</label>
            <input type="number" id="seuil_alerte" name="seuil_alerte" value="<?php echo e($ancien['seuil_alerte'] ?? '5'); ?>">
            <?php if (!empty($erreurs['seuil_alerte'])): ?>
                <div class="erreur"><?php echo e($erreurs['seuil_alerte']); ?></div>
            <?php endif; ?>
        </div>

        <div class="form-group">
            <label for="categorie">Catégorie</label>
            <select id="categorie" name="categorie">
                <option value="">-- Choisir une catégorie --</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?php echo e($cat['libelle']); ?>"<?php if (($ancien['categorie'] ?? '') === $cat['libelle']): ?> selected<?php endif; ?>>
                        <?php echo e($cat['libelle']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <?php if (!empty($erreurs['categorie'])): ?>
                <div class="erreur"><?php echo e($erreurs['categorie']); ?></div>
            <?php endif; ?>
        </div>

        <button type="submit" class="btn">Enregistrer</button>
        <a href="index.php?route=produit/index" class="btn btn-secondary">Annuler</a>
    </form>
</div>