<?php
/** @var \App\Models\Category $category */
/** @var string[] $errors */
/** @var \Framework\Support\LinkGenerator $link */
?>
<div class="container category-admin">
    <nav class="breadcrumbs" aria-label="Drobečková navigácia">
        <a href="<?= $link->url('home.index') ?>">Domov</a><span aria-hidden="true">/</span>
        <a href="<?= $link->url('category.index') ?>">Kategórie</a>
    </nav>
    <main id="main-content" class="category-form-box">
        <p class="eyebrow">ADMINISTRÁCIA</p>
        <h1><?= $category->getId() === null ? 'Nová kategória' : 'Upraviť kategóriu' ?></h1>

        <?php if ($errors !== []): ?>
            <div class="category-error" role="alert">
                <?php foreach ($errors as $error): ?>
                    <p><?= e($error) ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form method="post" action="<?= $link->url('category.save') ?>" class="category-form">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(\App\Auth\Csrf::token()) ?>">
            <input type="hidden" name="id" value="<?= $category->getId() ?>">
            <label for="category-name">Názov</label>
            <input id="category-name" name="name" type="text" maxlength="100" required value="<?= e($category->getName()) ?>" placeholder="Napr. Notebooky">

            <label for="category-slug">Slug (URL názov)</label>
            <input id="category-slug" name="slug" type="text" maxlength="100" required pattern="[a-z0-9-]+" value="<?= e($category->getSlug()) ?>" placeholder="napr. notebooky">

            <label for="category-description">Popis</label>
            <textarea id="category-description" name="description" rows="5" maxlength="1000" placeholder="Popis kategórie..."><?= e($category->getDescription()) ?></textarea>
            <div class="category-actions">
                <button class="primary-button" type="submit">Uložiť</button>
                <a class="outline-button" href="<?= $link->url('category.index') ?>">Späť</a>
            </div>
        </form>
    </main>
</div>
