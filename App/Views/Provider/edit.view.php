<?php

/** @var \Framework\Support\LinkGenerator $link */
/** @var \App\Models\Provider $provider */
/** @var \App\Models\Service[] $services */
?>
<main class="page-content narrow-content">
    <a class="back-link" href="<?= htmlspecialchars($link->url('provider.index')) ?>">← Späť na zoznam poskytovateľov</a>
    <h1>Upraviť poskytovateľa</h1>
    <p class="lead">Upravte údaje prevádzky a pozrite si jej služby.</p>

    <form class="service-form" action="<?= htmlspecialchars($link->url('provider.edit', ['id' => $provider->id])) ?>" method="post">
        <label for="name">Názov prevádzky</label>
        <input id="name" name="name" type="text" value="<?= htmlspecialchars($provider->name) ?>" required>

        <label for="address">Adresa</label>
        <input id="address" name="address" type="text" value="<?= htmlspecialchars($provider->address) ?>" required>

        <label for="city">Mesto</label>
        <input id="city" name="city" type="text" value="<?= htmlspecialchars($provider->city) ?>" required>

        <label for="description">Opis prevádzky</label>
        <textarea id="description" name="description" rows="5" required><?= htmlspecialchars($provider->description) ?></textarea>

        <button class="button-dark" type="submit">Uložiť zmeny</button>
    </form>

    <h2>Aktuálne služby</h2>
    <?php if (count($services) === 0): ?>
        <p>Tomuto poskytovateľovi zatiaľ nepatrí žiadna služba.</p>
    <?php else: ?>
        <ul>
            <?php foreach ($services as $service): ?>
                <li><?= htmlspecialchars($service->name) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</main>
