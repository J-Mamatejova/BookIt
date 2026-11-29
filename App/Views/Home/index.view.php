<?php

/** @var \Framework\Support\LinkGenerator $link */
/** @var \Framework\Auth\AppUser $user */
/** @var \App\Models\Service[] $services */
/** @var \App\Models\Provider[] $providers */

$canReserve = $user->isLoggedIn() && $user->getRole() === 'customer';

$serviceData = [];
foreach ($services as $service) {
    $provider = $service->getProvider();
    $serviceData[] = [
        'id' => (int)$service->id,
        'name' => $service->name,
        'description' => $service->description,
        'price' => (float)$service->price,
        'duration' => (int)$service->duration,
        'providerId' => $provider !== null ? (int)$provider->id : 0,
        'providerName' => $provider !== null ? $provider->name : 'Nepriradený',
        'address' => $provider !== null ? $provider->address : '',
        'city' => $provider !== null ? $provider->city : '',
    ];
}
$jsonData = json_encode($serviceData, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP);
?>
<main class="page-content">
    <section aria-labelledby="search-title">
        <h1 id="search-title">Vyhľadať služby</h1>
        <p class="lead">Nájdite poskytovateľa vo svojom okolí a rezervujte si termín.</p>
        <form class="search-form" id="search-form" action="<?= $link->url('home.index') ?>" method="get">
            <div class="field">
                <label for="service-search">Názov služby</label>
                <input id="service-search" name="service" type="search" placeholder="Napr. masáž, strih, manikúra">
            </div>
            <div class="field">
                <label for="city">Mesto alebo obec</label>
                <select id="city" name="city">
                    <option value="all">Všetky mestá</option>
                    <?php
                    $cities = [];
                    foreach ($providers as $provider) {
                        $cities[$provider->city] = $provider->city;
                    }
                    ksort($cities);
                    foreach ($cities as $city):
                    ?>
                        <option value="<?= htmlspecialchars($city) ?>"><?= htmlspecialchars($city) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <button class="button-dark" type="submit">Vyhľadať</button>
        </form>
    </section>

    <div class="results-layout">
        <aside class="filter-box" aria-label="Filtre vyhľadávania">
            <div class="filter-heading">
                <h2>Filtre</h2>
                <button type="button" id="clear-filters" class="text-button">Vymazať</button>
            </div>
            <div class="field">
                <label for="provider-filter">Poskytovateľ</label>
                <select id="provider-filter">
                    <option value="all">Všetci poskytovatelia</option>
                    <?php foreach ($providers as $provider): ?>
                        <option value="<?= (int)$provider->id ?>"><?= htmlspecialchars($provider->name) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="field">
                <label for="price">Cena</label>
                <select id="price">
                    <option value="all">Bez obmedzenia</option>
                    <option value="under25">Do 25 €</option>
                    <option value="25to50">25 € až 50 €</option>
                    <option value="over50">Nad 50 €</option>
                </select>
            </div>
            <button class="full-button" id="apply-filters" type="button">Použiť filtre</button>
        </aside>

        <section aria-labelledby="results-title">
            <div class="results-heading">
                <h2 id="results-title">Ponúkané služby</h2>
                <label class="sort">Zoradiť podľa
                    <select id="service-sort">
                        <option value="name-asc">Názov A-Z</option>
                        <option value="price-asc">Cena vzostupne</option>
                        <option value="price-desc">Cena zostupne</option>
                        <option value="duration-asc">Trvanie služby</option>
                    </select>
                </label>
            </div>

            <form class="selection-panel" id="reservation-form" aria-labelledby="selection-title"
                  action="<?= e($link->url('reservation.create')) ?>" method="post">
                <div>
                    <h3 id="selection-title">Môj výber</h3>
                    <p id="selection-empty">Zatiaľ ste nevybrali žiadnu službu.</p>
                    <div id="selected-service-list"></div>
                    <div id="selected-service-ids"></div>
                </div>
                <div class="selection-summary" aria-live="polite">
                    <strong>Počet: <span id="selected-count">0</span></strong>
                    <strong>Cena: <span id="selected-price">0,00 €</span></strong>
                    <strong>Trvanie: <span id="selected-duration">0 min</span></strong>
                </div>
                <?php if ($canReserve): ?>
                    <button class="button-dark" type="submit">Vytvoriť rezervácie</button>
                <?php elseif (!$user->isLoggedIn()): ?>
                    <a class="button-dark" href="<?= e($link->url('auth.login')) ?>">Prihláste sa na rezerváciu</a>
                <?php endif; ?>
            </form>

            <div class="cards" id="service-cards"></div>
            <p class="no-results" id="no-results" hidden>Nenašli sa žiadne služby pre zadané filtre.</p>
            <p class="results-count" id="results-count"></p>
        </section>
    </div>
    <script id="service-data" type="application/json"><?= $jsonData ?></script>
</main>
