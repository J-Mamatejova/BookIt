<?php

/** @var \Framework\Support\LinkGenerator $link */
/** @var \App\Models\Service[] $services */
?>
<main class="page-content">
    <div class="page-heading">
        <div>
            <h1>Správa služieb</h1>
            <p class="lead">Prehľad služieb ponúkaných v aplikácii BookIt.</p>
        </div>
        <a class="button button-dark" href="<?= htmlspecialchars($link->url('service.create')) ?>">Pridať službu</a>
    </div>

    <?php if (count($services) === 0): ?>
        <p>Momentálne nie sú uložené žiadne služby.</p>
    <?php else: ?>
        <div class="table-wrapper">
            <table class="services-table">
                <thead>
                <tr>
                    <th>Názov</th>
                    <th>Opis</th>
                    <th>Cena</th>
                    <th>Trvanie</th>
                    <th>Poskytovateľ</th>
                    <th>Akcie</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($services as $service): ?>
                    <tr>
                        <td><?= htmlspecialchars($service->name) ?></td>
                        <td><?= htmlspecialchars($service->description) ?></td>
                        <td><?= htmlspecialchars(number_format((float)$service->price, 2, ',', ' ')) ?> €</td>
                        <td><?= htmlspecialchars($service->duration) ?> min</td>
                        <td>
                            <?php $provider = $service->getProvider(); ?>
                            <?= $provider !== null ? htmlspecialchars($provider->name) : 'Nepriradený' ?>
                        </td>
                        <td class="table-actions">
                            <a class="button" href="<?= htmlspecialchars($link->url('service.edit', ['id' => $service->id])) ?>">Upraviť</a>
                            <form method="post" action="<?= htmlspecialchars($link->url('service.delete', ['id' => $service->id])) ?>"
                                  onsubmit="return confirm('Naozaj chcete vymazať túto službu?');">
                                <button class="button danger-button" type="submit">Vymazať</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</main>
