
<?php
$categories = $categories ?? [];
$estAdmin = (isset($_SESSION['user']['role']) && $_SESSION['user']['role'] === 'ADMIN');
?>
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

<form method="GET" action="index.php" class="filter-form">
    <input type="hidden" name="route" value="produit/index">
    <input type="text" name="q" placeholder="Rechercher un produit..." value="<?php echo e($recherche ?? ''); ?>">
    <select name="categorie">
        <option value="0">-- Toutes les catégories --</option>
        <?php foreach ($categories as $cat): ?>
            <option value="<?php echo e($cat['id']); ?>"<?php if (($categorieId ?? 0) == $cat['id']): ?> selected<?php endif; ?>>
                <?php echo e($cat['libelle']); ?>
            </option>
        <?php endforeach; ?>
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
            <?php if ($estAdmin): ?>
                <th>Actions</th>
            <?php endif; ?>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($produits)): ?>
            <tr>
                <td colspan="<?php if ($estAdmin) { echo 9; } else { echo 8; } ?>" style="text-align: center;">Aucun produit trouvé.</td>
            </tr>
        <?php else: ?>
            <?php foreach ($produits as $p): ?>
                <?php $enAlerte = $p->estEnAlerte(); ?>
                <tr<?php if ($enAlerte): ?> class="alerte-ligne"<?php endif; ?>>
                    <td><?php echo e($p->getId()); ?></td>
                    <td><?php echo e($p->getLibelle()); ?></td>
                    <td><?php echo e($p->getCategorie()); ?></td>
                    <td><?php echo number_format((float) $p->getPrix(), 2, ',', ' '); ?> DH</td>
                    <td><strong><?php echo e($p->getQuantite()); ?></strong></td>
                    <td><?php echo e($p->getSeuilAlerte()); ?></td>
                    <td>
                        <?php if ($enAlerte): ?>
                            <span class="badge-alerte">ALERTE STOCK</span>
                        <?php else: ?>
                            <span class="badge-ok">EN STOCK</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <form method="POST" action="index.php?route=produit/ajusterQuantite" style="display: inline;">
                            <input type="hidden" name="id" value="<?php echo e($p->getId()); ?>">
                            <input type="hidden" name="delta" value="-1">
                            <button type="submit" class="btn btn-secondary">-</button>
                        </form>
                        <form method="POST" action="index.php?route=produit/ajusterQuantite" style="display: inline;">
                            <input type="hidden" name="id" value="<?php echo e($p->getId()); ?>">
                            <input type="hidden" name="delta" value="1">
                            <button type="submit" class="btn">+</button>
                        </form>
                    </td>
                    <?php if ($estAdmin): ?>
                        <td>
                            <a href="index.php?route=produit/modifier&id=<?php echo e($p->getId()); ?>" class="btn">Modifier</a>
                            <form method="POST" action="index.php?route=produit/supprimer" style="display: inline;" onsubmit="return confirm('Supprimer ce produit ?');">
                                <input type="hidden" name="id" value="<?php echo e($p->getId()); ?>">
                                <button type="submit" class="btn btn-danger">Supprimer</button>
                            </form>
                        </td>
                    <?php endif; ?>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>