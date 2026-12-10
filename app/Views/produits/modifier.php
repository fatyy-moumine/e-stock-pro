<h2>Modifier un produit</h2>

<?php if (!empty($erreurs['global'])): ?>
    <div class="erreur"><?php echo htmlspecialchars($erreurs['global']); ?></div>
<?php endif; ?>

<form method="POST" action="index.php?route=produit/modifier&id=<?php echo (int) ($donneesForm['id'] ?? 0); ?>" style="max-width: 480px; background: #fff; padding: 20px; border-radius: 6px;">
    <input type="hidden" name="id" value="<?php echo (int) ($donneesForm['id'] ?? 0); ?>">

    <div style="margin-bottom: 12px;">
        <label for="libelle" style="display: block; margin-bottom: 4px;">Libellé</label>
        <input type="text" id="libelle" name="libelle" value="<?php echo htmlspecialchars($donneesForm['libelle'] ?? ''); ?>" style="width: 100%; padding: 8px; box-sizing: border-box;">
        <?php if (!empty($erreurs['libelle'])): ?>
            <div class="erreur" style="margin-top: 4px;"><?php echo htmlspecialchars($erreurs['libelle']); ?></div>
        <?php endif; ?>
    </div>

    <div style="margin-bottom: 12px;">
        <label for="prix" style="display: block; margin-bottom: 4px;">Prix unitaire</label>
        <input type="number" step="0.01" id="prix" name="prix" value="<?php echo htmlspecialchars((string) ($donneesForm['prix'] ?? '')); ?>" style="width: 100%; padding: 8px; box-sizing: border-box;">
        <?php if (!empty($erreurs['prix'])): ?>
            <div class="erreur" style="margin-top: 4px;"><?php echo htmlspecialchars($erreurs['prix']); ?></div>
        <?php endif; ?>
    </div>

    <div style="margin-bottom: 12px;">
        <label for="quantite" style="display: block; margin-bottom: 4px;">Quantité</label>
        <input type="number" id="quantite" name="quantite" value="<?php echo htmlspecialchars((string) ($donneesForm['quantite'] ?? '')); ?>" style="width: 100%; padding: 8px; box-sizing: border-box;">
        <?php if (!empty($erreurs['quantite'])): ?>
            <div class="erreur" style="margin-top: 4px;"><?php echo htmlspecialchars($erreurs['quantite']); ?></div>
        <?php endif; ?>
    </div>

    <div style="margin-bottom: 12px;">
        <label for="seuil_alerte" style="display: block; margin-bottom: 4px;">Seuil d'alerte</label>
        <input type="number" id="seuil_alerte" name="seuil_alerte" value="<?php echo htmlspecialchars((string) ($donneesForm['seuil_alerte'] ?? '5')); ?>" style="width: 100%; padding: 8px; box-sizing: border-box;">
        <?php if (!empty($erreurs['seuil_alerte'])): ?>
            <div class="erreur" style="margin-top: 4px;"><?php echo htmlspecialchars($erreurs['seuil_alerte']); ?></div>
        <?php endif; ?>
    </div>

    <div style="margin-bottom: 16px;">
        <label for="categorie" style="display: block; margin-bottom: 4px;">Catégorie</label>
        <input type="text" id="categorie" name="categorie" value="<?php echo htmlspecialchars($donneesForm['categorie'] ?? ''); ?>" style="width: 100%; padding: 8px; box-sizing: border-box;">
    </div>

    <button type="submit" class="btn">Mettre à jour</button>
    <a href="index.php?route=produit/index" class="btn btn-secondary">Annuler</a>
</form>