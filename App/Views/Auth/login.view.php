<?php

/** @var string|null $message */
/** @var \Framework\Support\LinkGenerator $link */
?>

<main class="page-content narrow-content">
    <h1>Prihlásenie</h1>
    <?php if ($message !== null): ?><p class="form-error"><?= e($message) ?></p><?php endif; ?>
    <form class="service-form" method="post" action="<?= e($link->url('auth.login')) ?>">
        <label for="username">Používateľské meno alebo e-mail</label>
        <input name="username" type="text" id="username" maxlength="190" autocomplete="username" required autofocus>
        <label for="password">Heslo</label>
        <input name="password" type="password" id="password" autocomplete="current-password" required>
        <button class="button-dark" type="submit" name="submit" value="1">Prihlásiť sa</button>
    </form>
    <p>Ešte nemáte účet? <a href="<?= e($link->url('auth.register')) ?>">Registrovať sa</a></p>
</main>
