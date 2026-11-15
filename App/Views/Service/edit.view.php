<?php

/** @var \Framework\Support\LinkGenerator $link */
/** @var \App\Models\Service $service */
/** @var \App\Models\Provider[] $providers */
?>
<main class="page-content narrow-content">
    <a class="back-link" href="<?= htmlspecialchars($link->url('service.index')) ?>">← Späť na zoznam služieb</a>
    <h1>Upraviť službu</h1>
    <p class="lead">Upravte údaje služby a uložte zmeny.</p>

    <form class="service-form" action="<?= htmlspecialchars($link->url('service.edit', ['id' => $service->id])) ?>" method="post">
        <label for="name">Názov služby</label>
        <input id="name" name="name" type="text" value="<?= htmlspecialchars($service->name) ?>" required>

        <label for="description">Opis služby</label>
        <textarea id="description" name="description" rows="5" required><?= htmlspecialchars($service->description) ?></textarea>

        <label for="price">Cena (€)</label>
        <input id="price" name="price" type="number" min="0" step="0.01" value="<?= htmlspecialchars($service->price) ?>" required>

        <label for="duration">Trvanie (minúty)</label>
        <input id="duration" name="duration" type="number" min="1" step="1" value="<?= htmlspecialchars($service->duration) ?>" required>

        <label for="providerId">Poskytovateľ</label>
        <select id="providerId" name="providerId" required>
            <?php foreach ($providers as $provider): ?>
                <option value="<?= htmlspecialchars($provider->id) ?>"
                    <?= (int)$service->providerId === (int)$provider->id ? 'selected' : '' ?>>
                    <?= htmlspecialchars($provider->name) ?> (<?= htmlspecialchars($provider->city) ?>)
                </option>
            <?php endforeach; ?>
        </select>

        <button class="button-dark" type="submit">Uložiť zmeny</button>
    </form>
</main>
