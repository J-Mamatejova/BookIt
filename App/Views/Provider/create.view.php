<?php

/** @var \Framework\Support\LinkGenerator $link */
?>
<main class="page-content narrow-content">
    <a class="back-link" href="<?= htmlspecialchars($link->url('provider.index')) ?>">← Späť na zoznam poskytovateľov</a>
    <h1>Pridať poskytovateľa</h1>
    <p class="lead">Vyplňte údaje novej prevádzky.</p>

    <form class="service-form" action="<?= htmlspecialchars($link->url('provider.create')) ?>" method="post">
        <label for="name">Názov prevádzky</label>
        <input id="name" name="name" type="text" required>

        <label for="address">Adresa</label>
        <input id="address" name="address" type="text" required>

        <label for="city">Mesto</label>
        <input id="city" name="city" type="text" required>

        <label for="description">Opis prevádzky</label>
        <textarea id="description" name="description" rows="5" required></textarea>

        <button class="button-dark" type="submit">Uložiť poskytovateľa</button>
    </form>
</main>
