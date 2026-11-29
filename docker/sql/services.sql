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

INSERT INTO providers (name, address, city, description)
SELECT 'BookIt testovací poskytovateľ', 'Testovacia 1', 'Bratislava',
       'Testovací profil pre účet poskytovateľa.'
WHERE NOT EXISTS (SELECT 1 FROM providers WHERE name = 'BookIt testovací poskytovateľ');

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

CREATE TABLE IF NOT EXISTS users (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    username VARCHAR(190) NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('customer', 'provider') NOT NULL,
    provider_id INT UNSIGNED NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_users_username (username),
    UNIQUE KEY uq_users_provider (provider_id),
    CONSTRAINT fk_users_provider
        FOREIGN KEY (provider_id) REFERENCES providers(id)
        ON DELETE RESTRICT,
    CONSTRAINT chk_users_provider_role CHECK (
        (role = 'customer' AND provider_id IS NULL)
        OR (role = 'provider' AND provider_id IS NOT NULL)
    )
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO users (username, password, role, provider_id)
SELECT 'test_customer',
       '$2y$10$5BvP21QSfCyyZCAz9s11lu7W/FXZcAr3cERpJOhUi5L8RuFphwg/6',
       'customer',
       NULL
WHERE NOT EXISTS (SELECT 1 FROM users WHERE username = 'test_customer');

INSERT INTO users (username, password, role, provider_id)
SELECT 'test_provider',
       '$2y$10$TSC3j0OR3Qyvuqqk8oEwv.pxWQCoincuVIwsEtVezSRPDFX1elQFO',
       'provider',
       providers.id
FROM providers
WHERE providers.name = 'BookIt testovací poskytovateľ'
  AND NOT EXISTS (SELECT 1 FROM users WHERE username = 'test_provider');

CREATE TABLE IF NOT EXISTS reservations (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    user_id INT UNSIGNED NOT NULL,
    service_id INT UNSIGNED NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_reservations_user (user_id),
    KEY idx_reservations_service (service_id),
    CONSTRAINT fk_reservations_user
        FOREIGN KEY (user_id) REFERENCES users(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE,
    CONSTRAINT fk_reservations_service
        FOREIGN KEY (service_id) REFERENCES services(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
