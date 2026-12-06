<?php
/** @var \App\Models\Product[] $products */
/** @var \App\Models\Category[] $categories */
/** @var \Framework\Support\LinkGenerator $link */

// Vytvoríme mapu kategórií podľa ID
$categoryNames = [];

foreach ($categories as $category) {
    $categoryNames[$category->getId()] = $category->getName();
}
?>

<div class="container">
    <nav class="breadcrumbs" aria-label="Drobečková navigácia">
        <a href="<?= $link->url('home.index') ?>">Domov</a>
        <span aria-hidden="true">/</span>
        <span>Správa produktov</span>
    </nav>

    <main id="main-content" class="page-main">
        <section class="catalog-heading">
            <div>
                <p class="eyebrow">ADMINISTRÁCIA</p>
                <h1>Správa produktov</h1>
                <p class="muted">
                    Produkty uložené v databáze ElectroShopu.
                </p>
            </div>

            <a class="primary-button"
               href="<?= $link->url('product.add') ?>">
                + Pridať produkt
            </a>
        </section>

        <?php if (empty($products)): ?>
            <p class="muted">
                Zatiaľ nemáte žiadne produkty.
            </p>
        <?php else: ?>

            <div class="product-grid">
                <?php foreach ($products as $product): ?>
                    <article class="product-card">
                        <div class="product-info">

                            <p class="product-category">
                                <?= htmlspecialchars(
                                    $categoryNames[$product->getCategoryId()]
                                    ?? 'Neznáma kategória'
                                ) ?>
                            </p>

                            <h2>
                                <?= htmlspecialchars($product->getName()) ?>
                            </h2>

                            <p class="product-meta">
                                <?= htmlspecialchars(
                                    $product->getDescription()
                                ) ?>
                            </p>

                            <p>
                                Skladom:
                                <?= $product->getStock() ?> ks
                            </p>

                            <div class="product-bottom">
                                <strong>
                                    <?= number_format(
                                        $product->getPrice(),
                                        2,
                                        ',',
                                        ' '
                                    ) ?> €
                                </strong>
                            </div>

                            <div class="product-actions">
                                <a class="outline-button"
                                   href="<?= $link->url(
                                       'product.edit',
                                       ['id' => $product->getId()]
                                   ) ?>">
                                    Upraviť
                                </a>

                                <form method="post"
                                      action="<?= $link->url('product.delete') ?>"
                                      onsubmit="return confirm('Naozaj odstrániť produkt?');">

                                    <input type="hidden"
                                           name="csrf_token"
                                           value="<?= htmlspecialchars(\App\Auth\Csrf::token()) ?>">

                                    <input type="hidden"
                                           name="id"
                                           value="<?= $product->getId() ?>">

                                    <button class="outline-button"
                                            type="submit">
                                        Odstrániť
                                    </button>
                                </form>
                            </div>

                        </div>
                    </article>
                <?php endforeach; ?>
            </div>

        <?php endif; ?>
    </main>
</div>
