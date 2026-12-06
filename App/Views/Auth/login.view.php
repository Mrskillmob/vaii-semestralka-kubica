<?php
/** @var string[] $errors */
/** @var string $email */
/** @var string $csrfToken */
/** @var \Framework\Support\LinkGenerator $link */
?>

<div class="container">

    <nav class="breadcrumbs" aria-label="Navigácia">
        <a href="<?= $link->url('home.index') ?>">Domov</a>
        <span>/</span>
        <span>Prihlásenie</span>
    </nav>

    <main class="auth-container">

        <section class="auth-card">

            <p class="eyebrow">POUŽÍVATEĽSKÝ ÚČET</p>
            <h1>Prihlásenie</h1>

            <p class="muted">
                Prihláste sa do svojho účtu v ElectroShope.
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
                  action="<?= $link->url('auth.login') ?>">

                <input type="hidden"
                       name="csrf_token"
                       value="<?= htmlspecialchars($csrfToken) ?>">

                <div class="form-group">
                    <label for="email">E-mail</label>

                    <input type="email"
                           id="email"
                           name="email"
                           autocomplete="email"
                           placeholder="vas@email.sk"
                           value="<?= htmlspecialchars($email) ?>"
                           required>
                </div>

                <div class="form-group">
                    <label for="password">Heslo</label>

                    <input type="password"
                           id="password"
                           name="password"
                           autocomplete="current-password"
                           placeholder="Zadajte heslo"
                           required>
                </div>

                <button type="submit"
                        class="primary-button full-width">
                    Prihlásiť sa
                </button>

            </form>

            <p class="auth-switch">
                Ešte nemáte účet?
                <a href="<?= $link->url('auth.register') ?>">
                    Zaregistrujte sa
                </a>
            </p>

        </section>

    </main>
</div>
