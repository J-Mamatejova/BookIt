<?php

/** @var \Framework\Support\LinkGenerator $link */
/** @var array $reservations */
?>
<main class="page-content narrow-content">
    <h1>Moje rezervácie</h1>
    <?php if ($reservations === []): ?>
        <p class="lead">Zatiaľ nemáte žiadne rezervácie.</p>
    <?php else: ?>
        <div class="table-wrapper">
            <table class="services-table">
                <thead>
                <tr><th>Služba</th><th>Poskytovateľ</th><th>Cena</th><th>Trvanie</th><th>Vytvorené</th></tr>
                </thead>
                <tbody>
                <?php foreach ($reservations as $reservation): ?>
                    <tr>
                        <td><?= e($reservation['service_name']) ?></td>
                        <td><?= e($reservation['provider_name']) ?></td>
                        <td><?= e(number_format((float)$reservation['price'], 2, ',', ' ')) ?> €</td>
                        <td><?= e($reservation['duration']) ?> min</td>
                        <td><?= e($reservation['created_at']) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
    <a class="button" href="<?= $link->url('home.index') ?>">Vyhľadať služby</a>
</main>
