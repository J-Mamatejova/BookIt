CREATE TABLE IF NOT EXISTS providers (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    name VARCHAR(150) NOT NULL,
    address VARCHAR(255) NOT NULL,
    city VARCHAR(100) NOT NULL,
    description TEXT NOT NULL,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO providers (name, address, city, description)
SELECT 'Relax centrum Harmónia', 'Hlavná 12', 'Bratislava',
       'Miesto pre oddych, masáže a starostlivosť o telo.'
WHERE NOT EXISTS (SELECT 1 FROM providers WHERE name = 'Relax centrum Harmónia');

INSERT INTO providers (name, address, city, description)
SELECT 'Salón Krása', 'Mierová 8', 'Košice',
       'Kadernícke a kozmetické služby pre celú rodinu.'
WHERE NOT EXISTS (SELECT 1 FROM providers WHERE name = 'Salón Krása');

INSERT INTO providers (name, address, city, description)
SELECT 'Štúdio Nechty', 'Jarná 4', 'Žilina',
       'Manikúra a starostlivosť o nechty.'
WHERE NOT EXISTS (SELECT 1 FROM providers WHERE name = 'Štúdio Nechty');

CREATE TABLE IF NOT EXISTS services (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    name VARCHAR(150) NOT NULL,
    description TEXT NOT NULL,
    price DECIMAL(10, 2) NOT NULL DEFAULT 0.00,
    duration INT UNSIGNED NOT NULL DEFAULT 60,
    provider_id INT UNSIGNED NOT NULL,
    PRIMARY KEY (id),
    CONSTRAINT fk_services_provider
        FOREIGN KEY (provider_id) REFERENCES providers(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO services (name, description, price, duration, provider_id)
SELECT 'Klasická masáž',
       'Uvoľňujúca masáž celého tela.',
       35.00, 60, providers.id
FROM providers
WHERE providers.name = 'Relax centrum Harmónia'
  AND NOT EXISTS (SELECT 1 FROM services WHERE name = 'Klasická masáž');

INSERT INTO services (name, description, price, duration, provider_id)
SELECT 'Dámsky strih',
       'Strihanie a základná úprava vlasov.',
       25.00, 45, providers.id
FROM providers
WHERE providers.name = 'Salón Krása'
  AND NOT EXISTS (SELECT 1 FROM services WHERE name = 'Dámsky strih');

INSERT INTO services (name, description, price, duration, provider_id)
SELECT 'Manikúra',
       'Úprava nechtov a základná starostlivosť o ruky.',
       20.00, 45, providers.id
FROM providers
WHERE providers.name = 'Štúdio Nechty'
  AND NOT EXISTS (SELECT 1 FROM services WHERE name = 'Manikúra');
