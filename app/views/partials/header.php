<header>
    <nav>
        <a href="">Accueil</a>
        <?php foreach ($categories as $c): ?>
            <a href="categorie/<?= (int)$c['id'] ?>"><?= htmlspecialchars($c['nom']) ?></a>
        <?php endforeach; ?>
    </nav>
</header>