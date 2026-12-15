<?php
$nomCategorie = isset($categorie['nom']) ? (string) $categorie['nom'] : 'Produits';
$noteMax = 5;
?>

<section class="section" id="products">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="section-heading">
                    <h2><?= htmlspecialchars($nomCategorie, ENT_QUOTES, 'UTF-8') ?></h2>
                    <span>Liste des produits de la catégorie <?= htmlspecialchars($nomCategorie, ENT_QUOTES, 'UTF-8') ?>.</span>
                </div>
            </div>
        </div>
    </div>

    <div class="container">
        <div class="row">
            <?php if (empty($produits)): ?>
                <div class="col-12">
                    <p>Aucun produit disponible dans cette catégorie.</p>
                </div>
            <?php else: ?>
                <?php foreach ($produits as $produit): ?>
                    <?php
                    $note = max(1, min($noteMax, (int) ($produit['note'] ?? 1)));
                    $photo = basename((string) ($produit['photo'] ?? 'men-01.jpg'));
                    ?>
                    <div class="col-lg-4">
                        <div class="item">
                            <div class="thumb">
                                <img src="/assets/images/<?= htmlspecialchars($photo, ENT_QUOTES, 'UTF-8') ?>"
                                     alt="<?= htmlspecialchars((string) $produit['nom'], ENT_QUOTES, 'UTF-8') ?>">
                            </div>
                            <div class="down-content">
                                <h4><?= htmlspecialchars((string) $produit['nom'], ENT_QUOTES, 'UTF-8') ?></h4>
                                <span>$<?= number_format((float) $produit['prix'], 2, '.', '') ?></span>
                                <ul class="stars">
                                    <?php for ($i = 1; $i <= $noteMax; $i++): ?>
                                        <li>
                                            <i class="fa fa-star<?= $i <= $note ? '' : '-o' ?>"></i>
                                        </li>
                                    <?php endfor; ?>
                                </ul>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</section>