# BookIt – Rezervačný systém služieb

BookIt je MVC webová aplikácia na vyhľadávanie služieb a vytváranie rezervácií. Verejné vyhľadávanie zachováva filtrovanie podľa služby, mesta, poskytovateľa a ceny, triedenie aj výber viacerých služieb s výpočtom celkovej ceny a trvania.

## Spustenie

Z koreňového priečinka projektu spustite Docker Compose:

```powershell
docker compose -f docker\docker-compose.yml --env-file docker\.env up -d
```

Aplikácia bude dostupná na `http://localhost/`, Adminer na `http://localhost:8080/`. Databáza sa pri prvom vytvorení kontajnera inicializuje SQL súborom `docker/sql/services.sql`. Pri existujúcej databáze treba tento SQL súbor spustiť alebo znovu vytvoriť databázový kontajner aj s jeho dátovým úložiskom, aby sa doplnili nové tabuľky a testovacie účty.

## Testovacie účty

| Používateľské meno | Heslo | Rola |
|---|---|---|
| `test_customer` | `Customer123!` | `customer` – zákazník |
| `test_provider` | `Provider123!` | `provider` – poskytovateľ |

Heslá sú v SQL súbore uložené iba ako hashe vytvorené pomocou `password_hash()`.

## Oprávnenia rolí

- **Zákazník** môže verejne vyhľadávať služby, vytvárať rezervácie a zobraziť iba vlastné rezervácie. Nemá prístup k správe služieb ani profilov poskytovateľov.
- **Poskytovateľ** môže prezerať verejnú ponuku, spravovať iba služby priradené k svojmu profilu a upravovať iba tento profil. Nemôže vytvárať ani prezerať zákaznícke rezervácie.
- **Neprihlásený návštevník** môže prezerať a filtrovať služby. Chránené akcie ho presmerujú na prihlásenie; prihlásený používateľ s nesprávnou rolou dostane HTTP 403.

Pri vytváraní rezervácie sa vybrané služby ukladajú ako samostatné položky priradené k zákazníkovi; aplikácia zatiaľ neeviduje konkrétne dátumy ani časové sloty.
