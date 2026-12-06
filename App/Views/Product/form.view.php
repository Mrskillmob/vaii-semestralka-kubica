<?php
/** @var \App\Models\Product $product */
/** @var \App\Models\Category[] $categories */
/** @var string[] $errors */
/** @var \Framework\Support\LinkGenerator $link */

$isEdit = $product->getId() !== null;
?>

<div class="container">
    <nav class="breadcrumbs" aria-label="Drobečková navigácia">
        <a href="<?= $link->url('home.index') ?>">Domov</a>
        <span aria-hidden="true">/</span>
        <a href="<?= $link->url('product.index') ?>">Produkty</a>
        <span aria-hidden="true">/</span>
        <span><?= $isEdit ? 'Upraviť produkt' : 'Pridať produkt' ?></span>
    </nav>

    <main id="main-content" class="page-main">
        <section class="catalog-heading">
            <div>
                <p class="eyebrow">ADMINISTRÁCIA</p>
                <h1>
                    <?= $isEdit ? 'Upraviť produkt' : 'Pridať produkt' ?>
                </h1>
                <p class="muted">
                    Vyplňte informácie o produkte a vyberte jeho kategóriu.
                </p>
            </div>
        </section>

        <?php if (!empty($errors)): ?>
            <div class="form-errors" role="alert">
                <strong>Formulár obsahuje chyby:</strong>
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?= htmlspecialchars($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form class="product-form"
              method="post"
              action="<?= $link->url('product.save') ?>">

            <input type="hidden"
                   name="csrf_token"
                   value="<?= htmlspecialchars(\App\Auth\Csrf::token()) ?>">

            <input type="hidden"
                   name="id"
                   value="<?= $product->getId() ?? '' ?>">

            <div class="form-group">
                <label for="name">Názov produktu *</label>
                <input type="text"
                       id="name"
                       name="name"
                       maxlength="255"
                       required
                       value="<?= htmlspecialchars($product->getName()) ?>">
            </div>

            <div class="form-group">
                <label for="description">Popis produktu *</label>
                <textarea id="description"
                          name="description"
                          rows="4"
                          required><?= htmlspecialchars($product->getDescription()) ?></textarea>
            </div>

            <div class="form-group">
                <label for="price">Cena (€) *</label>
                <input type="number"
                       id="price"
                       name="price"
                       min="0"
                       max="99999999.99"
                       step="0.01"
                       required
                       value="<?= $product->getPrice() ?>">
            </div>

            <div class="form-group">
                <label for="stock">Skladové množstvo *</label>
                <input type="number"
                       id="stock"
                       name="stock"
                       min="0"
                       step="1"
                       required
                       value="<?= $product->getStock() ?>">
            </div>

            <div class="form-group">
                <label for="category_id">Kategória *</label>

                <select id="category_id"
                        name="category_id"
                        required>
                    <option value="">-- Vyberte kategóriu --</option>

                    <?php foreach ($categories as $category): ?>
                        <option
                            value="<?= $category->getId() ?>"
                            <?= $product->getCategoryId() === $category->getId()
                                ? 'selected'
                                : '' ?>>
                            <?= htmlspecialchars($category->getName()) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-actions">
                <button type="submit" class="primary-button">
                    <?= $isEdit ? 'Uložiť zmeny' : 'Pridať produkt' ?>
                </button>

                <a class="outline-button"
                   href="<?= $link->url('product.index') ?>">
                    Zrušiť
                </a>
            </div>
        </form>
    </main>
</div>
