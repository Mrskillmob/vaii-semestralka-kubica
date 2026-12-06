<?php
/** @var string[] $errors */
/** @var string $name */
/** @var string $email */
/** @var string $csrfToken */
/** @var \Framework\Support\LinkGenerator $link */
?>

<div class="container">

    <nav class="breadcrumbs" aria-label="Navigácia">
        <a href="<?= $link->url('home.index') ?>">Domov</a>
        <span>/</span>
        <span>Registrácia</span>
    </nav>

    <main class="auth-container">

        <section class="auth-card">

            <p class="eyebrow">POUŽÍVATEĽSKÝ ÚČET</p>
            <h1>Registrácia</h1>

            <p class="muted">
                Vytvorte si nový účet v ElectroShope.
            </p>

            <?php if (!empty($errors)): ?>
                <div class="form-errors" role="alert">
                    <?php foreach ($errors as $error): ?>
                        <p><?= htmlspecialchars($error) ?></p>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <form method="post"
                  class="auth-form"
                  action="<?= $link->url('auth.register') ?>">

                <input type="hidden"
                       name="csrf_token"
                       value="<?= htmlspecialchars($csrfToken) ?>">

                <div class="form-group">
                    <label for="name">Meno</label>

                    <input type="text"
                           id="name"
                           name="name"
                           autocomplete="name"
                           maxlength="100"
                           value="<?= htmlspecialchars($name) ?>"
                           required>
                </div>

                <div class="form-group">
                    <label for="email">E-mail</label>

                    <input type="email"
                           id="email"
                           name="email"
                           autocomplete="email"
                           value="<?= htmlspecialchars($email) ?>"
                           required>
                </div>

                <div class="form-group">
                    <label for="password">Heslo</label>

                    <input type="password"
                           id="password"
                           name="password"
                           autocomplete="new-password"
                           minlength="8"
                           required>
                </div>

                <div class="form-group">
                    <label for="password2">Zopakujte heslo</label>

                    <input type="password"
                           id="password2"
                           name="password2"
                           autocomplete="new-password"
                           minlength="8"
                           required>
                </div>

                <button type="submit"
                        class="primary-button full-width">
                    Zaregistrovať sa
                </button>

            </form>

            <p class="auth-switch">
                Už máte účet?
                <a href="<?= $link->url('auth.login') ?>">
                    Prihláste sa
                </a>
            </p>

        </section>

    </main>
</div>
