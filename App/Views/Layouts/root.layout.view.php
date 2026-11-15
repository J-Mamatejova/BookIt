<?php

/** @var string $contentHTML */
/** @var \Framework\Support\LinkGenerator $link */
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
        <a href="<?= $link->url('service.index') ?>">Správa služieb</a>
        <a href="<?= $link->url('provider.index') ?>">Správa poskytovateľov</a>
        <a href="<?= $link->url('home.index') ?>">Moje rezervácie</a>
    </nav>
    <div class="account-actions">
        <a class="button" href="<?= App\Configuration::LOGIN_URL ?>">Prihlásiť sa</a>
        <a class="button button-dark" href="<?= App\Configuration::LOGIN_URL ?>">Registrovať</a>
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
</body>
</html>
