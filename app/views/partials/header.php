    <header class="header-area header-sticky">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <nav class="main-nav">
                        <!-- ***** Logo Start ***** -->
                        <a href="/" class="logo">
                            <img src="/assets/images/logo.png">
                        </a>
                        
                        <ul class="nav">
    <li class="scroll-to-section"><a href="/" class="active">Accueil</a></li>
    <?php foreach ($categories as $c): ?>
        <li><a href="/categorie/<?= (int)$c['id'] ?>"><?= htmlspecialchars($c['nom']) ?></a></li>
    <?php endforeach; ?>
    <li class="submenu">
        <a href="javascript:;">Admin</a>
        <ul>
            <li><a href="/admin/produits">Produits</a></li>
            <li><a href="/admin/categories">Catégories</a></li>
        </ul>
    </li>
</ul>
                             
                        <a class='menu-trigger'>
                            <span>Menu</span>
                        </a>
                        <!-- ***** Menu End ***** -->
                    </nav>
                </div>
            </div>
        </div>
    </header>
