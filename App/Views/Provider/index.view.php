<?php

/** @var \Framework\Support\LinkGenerator $link */
/** @var \App\Models\Provider[] $providers */
?>
<main class="page-content">
    <div class="page-heading">
        <div>
            <h1>Profil poskytovateľa</h1>
            <p class="lead">Vaše údaje o prevádzke.</p>
        </div>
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
                            <a class="button" href="<?= htmlspecialchars($link->url('provider.edit', ['id' => $provider->id])) ?>">Upraviť profil</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</main>
