<?php

/** @var string $contentHTML */
/** @var \Framework\Support\LinkGenerator $link */
/** @var \Framework\Auth\AppUser $user */
?>
<!DOCTYPE html>
<html lang="sk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BookIt</title>
    <link rel="stylesheet" href="<?= $link->asset('css/bookit.css') ?>">
</head>
<body>
<header class="site-header">
    <a class="logo" href="<?= $link->url('home.index') ?>">BookIt</a>
    <nav class="main-nav" aria-label="Hlavná navigácia">
        <a href="<?= $link->url('home.index') ?>">Domov</a>
        <a href="<?= $link->url('home.index') ?>">Vyhľadať služby</a>
        <?php if (!$user->isLoggedIn() || $user->getRole() === 'customer'): ?>
            <a href="<?= $link->url('home.reservations') ?>">Moje rezervácie</a>
        <?php endif; ?>
    </nav>
    <div class="account-actions">
        <?php if (!$user->isLoggedIn()): ?>
            <a class="button" href="<?= $link->url('auth.login') ?>">Prihlásiť sa</a>
            <a class="button button-dark" href="<?= $link->url('auth.register') ?>">Registrovať</a>
        <?php else: ?>
            <?php if ($user->getRole() === 'provider'): ?>
                <a class="button" href="<?= $link->url('service.index') ?>">Moje služby</a>
                <a class="button" href="<?= $link->url('provider.index') ?>">Profil poskytovateľa</a>
            <?php endif; ?>
            <span class="account-name"><?= e($user->getName()) ?></span>
            <a class="button button-dark" href="<?= $link->url('auth.logout') ?>">Odhlásiť sa</a>
        <?php endif; ?>
    </div>
</header>

<?= $contentHTML ?>

<footer class="site-footer">
    <span>&copy; <?= date('Y') ?> BookIt. Všetky práva vyhradené.</span>
    <nav class="footer-nav" aria-label="Pätička">
        <a href="#">O nás</a>
        <a href="<?= $link->url('home.contact') ?>">Kontakt</a>
        <a href="#">Podmienky používania</a>
    </nav>
</footer>
<script src="<?= $link->asset('js/service-manager.js') ?>"></script>
</body>
</html>
