<?php
/** @var string $contentHTML */
/** @var \Framework\Auth\AppUser $user */
/** @var \Framework\Support\LinkGenerator $link */
?>
<!doctype html>
<html lang="sk">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="ElectroShop – internetový obchod s elektronikou.">
  <title>ElectroShop | Semestrálny projekt VAII</title>
  <link rel="stylesheet" href="<?= $link->asset('css/styles.css') ?>">
</head>
<body>
  <header class="site-header">
    <div class="container header-inner">
      <a class="brand" href="<?= $link->url('home.index') ?>" aria-label="ElectroShop – domov">
        <span class="brand-icon" aria-hidden="true">E</span><span>Electro<span class="brand-accent">Shop</span></span>
      </a>
      <form class="header-search" role="search" action="<?= $link->url('catalog.index') ?>" method="get">
        <label class="sr-only" for="header-search">Hľadať produkty</label>
        <input id="header-search" type="search" name="q" placeholder="Hľadať produkty…">
        <button type="submit">Hľadať</button>
      </form>
      <nav class="main-nav" aria-label="Hlavná navigácia">
        <a href="<?= $link->url('home.index') ?>">Domov</a>
        <a href="<?= $link->url('catalog.index') ?>">Katalóg</a>
        <a href="<?= $link->url('catalog.index') ?>#filtre">Kategórie</a>
          <a href="<?= $link->url('product.index') ?>">Správa produktov</a>
        <a aria-disabled="true" title="Prihlásenie bude doplnené neskôr">Prihlásiť sa</a>
        <a class="cart-link" aria-disabled="true" title="Košík bude doplnený neskôr">Košík <span class="cart-count">0</span></a>
      </nav>
    </div>
  </header>
  <?= $contentHTML ?>
  <footer class="site-footer" id="kontakt">
    <div class="container footer-inner"><span>© 2026 ElectroShop · Semestrálny projekt VAII</span><nav aria-label="Pätička"><a href="<?= $link->url('home.index') ?>#o-aplikacii">O aplikácii</a><a href="#kontakt">Kontakt</a><a href="<?= $link->url('home.index') ?>#informacie">Informácie</a></nav></div>
  </footer>
  <script src="<?= $link->asset('js/catalog.js') ?>" defer></script>
</body>
</html>
