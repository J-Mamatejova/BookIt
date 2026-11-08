CREATE TABLE IF NOT EXISTS services (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    name VARCHAR(150) NOT NULL,
    description TEXT NOT NULL,
    price DECIMAL(10, 2) NOT NULL DEFAULT 0.00,
    duration INT UNSIGNED NOT NULL DEFAULT 60,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO services (name, description, price, duration)
SELECT 'Klasická masáž',
       'Uvoľňujúca masáž celého tela.',
       35.00,
       60
WHERE NOT EXISTS (SELECT 1 FROM services WHERE name = 'Klasická masáž');

INSERT INTO services (name, description, price, duration)
SELECT 'Dámsky strih',
       'Strihanie a základná úprava vlasov.',
       25.00,
       45
WHERE NOT EXISTS (SELECT 1 FROM services WHERE name = 'Dámsky strih');

INSERT INTO services (name, description, price, duration)
SELECT 'Manikúra',
       'Úprava nechtov a základná starostlivosť o ruky.',
       20.00,
       45
WHERE NOT EXISTS (SELECT 1 FROM services WHERE name = 'Manikúra');
