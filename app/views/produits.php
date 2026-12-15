<h2><?= htmlspecialchars($categorie['nom']) ?></h2>
<?php foreach ($produits as $p): ?>
    <div class="item">
        <div class="thumb">
            <a href="/produit/<?= (int)$p['id'] ?>">
                <img src="/assets/images/<?= htmlspecialchars($p['photo']) ?>" alt="">
            </a>
        </div>
        <div class="down-content">
            <h4><?= htmlspecialchars($p['nom']) ?></h4>
            <span><?= number_format($p['prix'], 0, ',', ' ') ?> Ar</span>
            <ul class="stars">
                <?php for ($i = 0; $i < (int)$p['note']; $i++): ?>
                    <li><i class="fa fa-star"></i></li>
                <?php endfor; ?>
            </ul>
        </div>
    </div>
<?php endforeach; ?>