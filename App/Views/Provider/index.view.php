<?php

/** @var \Framework\Support\LinkGenerator $link */
/** @var \App\Models\Provider[] $providers */
?>
<main class="page-content">
    <div class="page-heading">
        <div>
            <h1>Správa poskytovateľov</h1>
            <p class="lead">Prehľad prevádzok a poskytovateľov služieb.</p>
        </div>
        <a class="button button-dark" href="<?= htmlspecialchars($link->url('provider.create')) ?>">Pridať poskytovateľa</a>
    </div>

    <?php if (count($providers) === 0): ?>
        <p>Momentálne nie sú uložené žiadni poskytovatelia.</p>
    <?php else: ?>
        <div class="table-wrapper">
            <table class="services-table">
                <thead>
                <tr>
                    <th>Názov</th>
                    <th>Adresa</th>
                    <th>Mesto</th>
                    <th>Opis</th>
                    <th>Služby</th>
                    <th>Akcie</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($providers as $provider): ?>
                    <?php $services = $provider->getServices(); ?>
                    <tr>
                        <td><?= htmlspecialchars($provider->name) ?></td>
                        <td><?= htmlspecialchars($provider->address) ?></td>
                        <td><?= htmlspecialchars($provider->city) ?></td>
                        <td><?= htmlspecialchars($provider->description) ?></td>
                        <td>
                            <?php if (count($services) === 0): ?>
                                Žiadne služby
                            <?php else: ?>
                                <ul>
                                    <?php foreach ($services as $service): ?>
                                        <li><?= htmlspecialchars($service->name) ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            <?php endif; ?>
                        </td>
                        <td class="table-actions">
                            <a class="button" href="<?= htmlspecialchars($link->url('provider.edit', ['id' => $provider->id])) ?>">Upraviť</a>
                            <a class="button danger-button"
                               href="<?= htmlspecialchars($link->url('provider.delete', ['id' => $provider->id])) ?>"
                               onclick="return confirm('Naozaj chcete vymazať tohto poskytovateľa aj jeho služby?');">Vymazať</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</main>
