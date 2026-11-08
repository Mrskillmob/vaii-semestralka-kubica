<?php
/** @var \App\Models\Category[] $categories */
/** @var \Framework\Support\LinkGenerator $link */
?>
<div class="container category-admin">
    <nav class="breadcrumbs" aria-label="Drobečková navigácia">
        <a href="<?= $link->url('home.index') ?>">Domov</a>
        <span aria-hidden="true">/</span><span>Správa kategórií</span>
    </nav>
    <main id="main-content">
        <div class="category-admin-heading">
            <div>
                <p class="eyebrow">ADMINISTRÁCIA</p>
                <h1>Kategórie produktov</h1>
                <p class="muted">Zoznam kategórií načítaných z databázy.</p>
            </div>
            <a class="primary-button" href="<?= $link->url('category.add') ?>">+ Pridať kategóriu</a>
        </div>

        <?php if (count($categories) === 0): ?>
            <p>Zatiaľ nemáš žiadne kategórie.</p>
        <?php else: ?>
            <div class="category-table-wrap">
                <table class="category-table">
                    <thead><tr><th>ID</th><th>Názov</th><th>Slug</th><th>Popis</th><th>Akcie</th></tr></thead>
                    <tbody>
                    <?php foreach ($categories as $category): ?>
                        <tr>
                            <td><?= $category->getId() ?></td>
                            <td><strong><?= e($category->getName()) ?></strong></td>
                            <td><?= e($category->getSlug()) ?></td>
                            <td><?= e($category->getDescription()) ?></td>
                            <td>
                                <div class="category-actions">
                                    <a class="outline-button" href="<?= $link->url('category.edit', ['id' => $category->getId()]) ?>">Upraviť</a>
                                    <form method="post" action="<?= $link->url('category.delete') ?>">
                                        <input type="hidden" name="id" value="<?= $category->getId() ?>">
                                        <button class="category-danger" type="submit">Zmazať</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </main>
</div>
