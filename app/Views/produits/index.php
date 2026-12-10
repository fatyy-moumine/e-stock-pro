<h2>Tableau de bord du stock</h2>

<div class="kpis">
    <div class="kpi-card">
        <div>Valeur totale du stock</div>
        <h3 style="margin: 8px 0 0;"><?php echo number_format((float) ($stats['valeur_totale'] ?? 0), 2, ',', ' '); ?> DH</h3>
    </div>
    <div class="kpi-card">
        <div>Nombre de références</div>
        <h3 style="margin: 8px 0 0;"><?php echo (int) ($stats['nb_references'] ?? 0); ?></h3>
    </div>
    <div class="kpi-card">
        <div>Produits en alerte</div>
        <h3 style="margin: 8px 0 0; color: #d63031;"><?php echo (int) ($stats['nb_alertes'] ?? 0); ?></h3>
    </div>
</div>

<form method="GET" action="index.php" style="margin-bottom: 18px; display: flex; gap: 10px; align-items: center;">
    <input type="hidden" name="route" value="produit/index">
    <input
        type="text"
        name="q"
        placeholder="Rechercher un produit..."
        value="<?php echo htmlspecialchars($recherche ?? ''); ?>"
        style="padding: 7px 10px;"
    >
    <select name="categorie" style="padding: 7px 10px;">
        <option value="0">-- Toutes les catégories --</option>
        <option value="1" <?php echo (($categorieId ?? 0) == 1) ? 'selected' : ''; ?>>Informatique</option>
        <option value="2" <?php echo (($categorieId ?? 0) == 2) ? 'selected' : ''; ?>>Bureautique</option>
        <option value="3" <?php echo (($categorieId ?? 0) == 3) ? 'selected' : ''; ?>>Réseaux</option>
    </select>
    <button type="submit" class="btn">Filtrer</button>
    <a href="index.php?route=produit/index" class="btn btn-secondary">Réinitialiser</a>
</form>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Libellé</th>
            <th>Catégorie</th>
            <th>Prix</th>
            <th>Quantité</th>
            <th>Seuil</th>
            <th>Statut</th>
            <th>Ajuster</th>
            <?php if (isset($_SESSION['user']['role']) && $_SESSION['user']['role'] === 'ADMIN'): ?>
                <th>Actions</th>
            <?php endif; ?>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($produits)): ?>
            <tr>
                <td colspan="9" style="text-align: center;">Aucun produit trouvé.</td>
            </tr>
        <?php else: ?>
            <?php foreach ($produits as $p): ?>
                <?php $enAlerte = ($p->getQuantite() <= $p->getSeuilAlerte()); ?>
                <tr class="<?php echo $enAlerte ? 'alerte-ligne' : ''; ?>">
                    <td><?php echo (int) $p->getId(); ?></td>
                    <td><?php echo htmlspecialchars($p->getLibelle()); ?></td>
                    <td><?php echo htmlspecialchars($p->getCategorie()); ?></td>
                    <td><?php echo number_format((float) $p->getPrix(), 2, ',', ' '); ?> DH</td>
                    <td><strong><?php echo (int) $p->getQuantite(); ?></strong></td>
                    <td><?php echo (int) $p->getSeuilAlerte(); ?></td>
                    <td>
                        <?php if ($enAlerte): ?>
                            <span class="badge-alerte">ALERTE STOCK</span>
                        <?php else: ?>
                            <span class="badge-ok">EN STOCK</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <form method="POST" action="index.php?route=produit/ajusterQuantite" style="display: inline;">
                            <input type="hidden" name="id" value="<?php echo (int) $p->getId(); ?>">
                            <input type="hidden" name="delta" value="-1">
                            <button type="submit" class="btn btn-secondary">-</button>
                        </form>
                        <form method="POST" action="index.php?route=produit/ajusterQuantite" style="display: inline;">
                            <input type="hidden" name="id" value="<?php echo (int) $p->getId(); ?>">
                            <input type="hidden" name="delta" value="1">
                            <button type="submit" class="btn">+</button>
                        </form>
                    </td>
                    <?php if (isset($_SESSION['user']['role']) && $_SESSION['user']['role'] === 'ADMIN'): ?>
                        <td>
                            <a href="index.php?route=produit/modifier&id=<?php echo (int) $p->getId(); ?>" class="btn">Modifier</a>
                            <form method="POST" action="index.php?route=produit/supprimer" style="display: inline;" onsubmit="return confirm('Supprimer ce produit ?');">
                                <input type="hidden" name="id" value="<?php echo (int) $p->getId(); ?>">
                                <button type="submit" class="btn btn-danger">Supprimer</button>
                            </form>
                        </td>
                    <?php endif; ?>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>