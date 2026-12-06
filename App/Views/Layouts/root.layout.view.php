
<?php
/** @var string $contentHTML */
/** @var \Framework\Auth\AppUser $user */
/** @var \Framework\Support\LinkGenerator $link */

$isLoggedIn = $user->isLoggedIn();
$identity = $user->getIdentity();

$isAdmin = $isLoggedIn
        && $identity instanceof \App\Auth\UserIdentity
        && $identity->isAdmin();

if ($isLoggedIn && empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
?>

<!doctype html>
<html lang="sk">

<head>
    <meta charset="utf-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <meta name="description"
          content="ElectroShop – internetový obchod s elektronikou.">

    <title>ElectroShop | Semestrálny projekt VAII</title>

    <!-- Hlavné CSS aplikácie -->
    <link rel="stylesheet"
          href="<?= $link->asset('css/styles.css') ?>">

    <!-- CSS administrácie -->
    <link rel="stylesheet"
          href="<?= $link->asset('css/admin.css') ?>">
</head>

<body>

<header class="site-header">

    <div class="container header-inner">

        <!-- Logo -->
        <a class="brand"
           href="<?= $link->url('home.index') ?>"
           aria-label="ElectroShop – domov">

            <span class="brand-icon" aria-hidden="true">E</span>

            <span>
                Electro<span class="brand-accent">Shop</span>
            </span>

        </a>

        <!-- Vyhľadávanie produktov -->
        <form class="header-search"
              role="search"
              action="<?= $link->url('catalog.index') ?>"
              method="get">

            <input type="hidden" name="c" value="catalog">

            <label class="sr-only" for="header-search">
                Hľadať produkty
            </label>

            <input id="header-search"
                   type="search"
                   name="q"
                   placeholder="Hľadať produkty…">

            <button type="submit">
                Hľadať
            </button>

        </form>

        <!-- Hlavná navigácia -->
        <nav class="main-nav" aria-label="Hlavná navigácia">

            <a href="<?= $link->url('home.index') ?>">
                Domov
            </a>

            <a href="<?= $link->url('catalog.index') ?>">
                Katalóg
            </a>

            <!-- Administrátorské odkazy -->
            <?php if ($isAdmin): ?>

                <a href="<?= $link->url('category.index') ?>">
                    Správa kategórií
                </a>

                <a href="<?= $link->url('product.index') ?>">
                    Správa produktov
                </a>

            <?php endif; ?>

            <!-- Prihlásený používateľ -->
            <?php if ($isLoggedIn): ?>

                <a class="cart-link"
                   aria-disabled="true"
                   title="Košík bude doplnený neskôr">

                    Košík <span class="cart-count">0</span>

                </a>

                <span class="user-name">
                    <?= htmlspecialchars($user->getName()) ?>
                </span>

                <form method="post"
                      class="logout-form"
                      action="<?= $link->url('auth.logout') ?>">

                    <input type="hidden"
                           name="csrf_token"
                           value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">

                    <button type="submit"
                            class="logout-button">
                        Odhlásiť sa
                    </button>

                </form>

            <?php else: ?>

                <!-- Neprihlásený návštevník -->
                <a href="<?= $link->url('auth.login') ?>">
                    Prihlásiť sa
                </a>

            <?php endif; ?>

        </nav>

    </div>

</header>

<!-- Obsah aktuálnej stránky -->
<?= $contentHTML ?>

<!-- Pätička -->
<footer class="site-footer" id="kontakt">

    <div class="container footer-inner">

        <span>
            © 2026 ElectroShop · Semestrálny projekt VAII
        </span>

        <nav aria-label="Pätička">

            <a href="<?= $link->url('home.index') ?>#o-aplikacii">
                O aplikácii
            </a>

            <a href="#kontakt">
                Kontakt
            </a>

            <a href="<?= $link->url('home.index') ?>#informacie">
                Informácie
            </a>

        </nav>

    </div>

</footer>

<!-- JavaScript -->
<script src="<?= $link->asset('js/catalog.js') ?>" defer></script>

</body>
</html>
