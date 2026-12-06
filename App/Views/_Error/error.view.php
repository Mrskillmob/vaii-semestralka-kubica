
<?php
/** @var \Throwable $exception */
/** @var \Framework\Support\LinkGenerator $link */

$statusCode = (int)$exception->getCode();

$title = match ($statusCode) {
    403 => 'Prístup zamietnutý',
    404 => 'Stránka sa nenašla',
    405 => 'Nepovolená požiadavka',
    default => 'Chyba aplikácie'
};

$message = match ($statusCode) {
    403 => 'Nemáte oprávnenie alebo požiadavka nie je platná.',
    404 => 'Požadovaná stránka alebo záznam neexistuje.',
    405 => 'Táto operácia nie je povolená.',
    default => 'Pri spracovaní požiadavky nastala chyba.'
};
?>

<div class="container">
    <main class="auth-container">
        <section class="auth-card">

            <h1><?= htmlspecialchars($title) ?></h1>

            <p class="muted">
                <?= htmlspecialchars($message) ?>
            </p>

            <a class="primary-button"
               href="<?= $link->url('home.index') ?>">
                Späť na úvodnú stránku
            </a>

        </section>
    </main>
</div>
