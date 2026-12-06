<?php
/** @var \App\Models\Product[] $products */
/** @var \App\Models\Category[] $categories */
/** @var \Framework\Support\LinkGenerator $link */

$categoryNames = [];

foreach ($categories as $category) {
    $categoryNames[$category->getId()] = $category->getName();
}
?>

<div class="container" id="catalog">

    <nav class="breadcrumbs" aria-label="Drobečková navigácia">
        <a href="<?= $link->url('home.index') ?>">Domov</a>
        <span aria-hidden="true">/</span>
        <span>Katalóg produktov</span>
    </nav>

    <div class="catalog-heading">
        <div>
            <p class="eyebrow">NAŠA PONUKA</p>
            <h1>Katalóg produktov</h1>
            <p class="muted">
                Vyberte si z elektroniky a počítačového príslušenstva.
            </p>
        </div>

        <span class="count-pill" id="product-count">
            <?= count($products) ?> produktov
        </span>
    </div>

    <div class="page-layout catalog-layout">

        <aside class="sidebar filter-panel" id="filtre">
            <h2>Filtre</h2>

            <form id="filter-form">

                <fieldset>
                    <legend>Kategória</legend>

                    <?php foreach ($categories as $category): ?>
                        <label class="check-row">
                            <input type="checkbox"
                                   name="category[]"
                                   value="<?= $category->getId() ?>">
                            <?= htmlspecialchars($category->getName()) ?>
                        </label>
                    <?php endforeach; ?>
                </fieldset>

                <fieldset id="cena">
                    <legend>Cena (€)</legend>

                    <div class="price-inputs">
                        <label>
                            Od
                            <input type="number"
                                   id="min-price"
                                   min="0"
                                   step="0.01"
                                   placeholder="0">
                        </label>

                        <label>
                            Do
                            <input type="number"
                                   id="max-price"
                                   min="0"
                                   step="0.01"
                                   placeholder="1500">
                        </label>
                    </div>
                </fieldset>

                <fieldset>
                    <legend>Dostupnosť</legend>

                    <label class="check-row">
                        <input type="checkbox" id="in-stock">
                        Len skladom
                    </label>
                </fieldset>

                <button class="primary-button full-width"
                        type="submit">
                    Použiť filtre
                </button>

                <button class="outline-button full-width"
                        type="reset">
                    Zrušiť filtre
                </button>

            </form>
        </aside>

        <main id="main-content" class="page-main catalog-main">

            <section class="toolbar"
                     aria-label="Vyhľadávanie a triedenie">

                <form class="catalog-search"
                      id="catalog-search"
                      role="search">

                    <label class="sr-only" for="catalog-query">
                        Vyhľadávanie produktu
                    </label>

                    <input id="catalog-query"
                           type="search"
                           placeholder="Názov produktu…">

                    <button type="submit">Hľadať</button>
                </form>

                <div class="sort-wrap">
                    <label for="sort">Zoradiť:</label>

                    <select id="sort">
                        <option value="default">Najnovšie pridané</option>
                        <option value="price-asc">Cena: od najnižšej</option>
                        <option value="price-desc">Cena: od najvyššej</option>
                        <option value="name-asc">Názov A–Z</option>
                        <option value="name-desc">Názov Z–A</option>
                    </select>
                </div>

            </section>

            <section class="product-grid"
                     id="product-grid"
                     aria-label="Produkty">

                <?php foreach ($products as $product): ?>

                    <article class="product-card"
                             data-id="<?= $product->getId() ?>"
                             data-name="<?= htmlspecialchars($product->getName()) ?>"
                             data-price="<?= $product->getPrice() ?>"
                             data-stock="<?= $product->getStock() ?>"
                             data-category="<?= $product->getCategoryId() ?>">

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
                                <?= htmlspecialchars($product->getDescription()) ?>
                            </p>

                            <p>
                                <?= $product->getStock() > 0
                                        ? 'Skladom: ' . $product->getStock() . ' ks'
                                        : 'Momentálne nedostupné' ?>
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

                                <span class="outline-button"
                                      aria-disabled="true">
                                    Detail
                                </span>

                            </div>
                        </div>

                    </article>

                <?php endforeach; ?>

            </section>

            <p id="no-results"
               class="muted"
                    <?= count($products) > 0 ? 'hidden' : '' ?>>
                Nenašli sa žiadne produkty.
            </p>

            <div class="pagination-row">
                <p id="results-info">
                    Zobrazené produkty:
                    <?= count($products) ?> z <?= count($products) ?>
                </p>
            </div>

        </main>
    </div>
</div>
