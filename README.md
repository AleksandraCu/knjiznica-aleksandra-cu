# Knjižnica

Knjižnica je študijska aplikacija za predmet Spletne tehnologije. V spletnem katalogu lahko poiščete knjigo po naslovu, odprete podatke o avtorju ter dodajate, urejate in brišete zapise o knjigah in avtorjih.

## Zagon na drugem računalniku

Naslednji postopek je namenjen lokalni namestitvi v Ubuntuju ali v Ubuntuju znotraj WSL. Potrebujete Git, Composer 2, PHP CLI z razširitvijo `pdo_mysql` in strežnik MySQL. Aplikacija je bila preizkušena s PHP 8.5 in MySQL 8.4. Composer ob namestitvi preveri tudi razširitve za zaklenjene različice paketov.

1. Na strani tega repozitorija pod **Code → HTTPS** kopirajte naslov. V terminalu odprite mapo za projekte in izvedite spodnje ukaze. Ob pozivu prilepite kopirani naslov.

   ```bash
   read -rp "Naslov HTTPS repozitorija: " repo
   git clone "$repo" knjiznica
   cd knjiznica
   composer install
   cp .env.example .env
   php artisan key:generate
   ```

2. Zaženite MySQL in odprite skrbniško konzolo. Na sveži lokalni namestitvi Ubuntuja je običajen dostop z naslednjima ukazoma.

   ```bash
   sudo service mysql start
   sudo mysql
   ```

   V konzoli MySQL ustvarite prazno bazo za to aplikacijo. V ukazu za uporabnika nadomestite `IZBERITE_SVOJE_GESLO` z lastnim lokalnim geslom. Če baza ali uporabnik že obstajata, za novo namestitev izberite prosti imeni in ju ustrezno vpišite tudi v naslednjem koraku.

   ```sql
   CREATE DATABASE knjiznica CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   CREATE USER 'st'@'localhost' IDENTIFIED BY 'IZBERITE_SVOJE_GESLO';
   GRANT ALL PRIVILEGES ON knjiznica.* TO 'st'@'localhost';
   EXIT;
   ```

3. V lokalni datoteki `.env` nastavite povezavo. V polje `DB_PASSWORD` vpišite geslo iz prejšnjega koraka.

   ```dotenv
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=knjiznica
   DB_USERNAME=st
   DB_PASSWORD="IZBERITE_SVOJE_GESLO"
   ```

4. V terminalu projekta ustvarite tabele, v prazno bazo vnesite začetne podatke in zaženite aplikacijo.

   ```bash
   php artisan config:clear
   php artisan migrate --seed
   php artisan serve --port=8001
   ```

   Na strani [Knjige](http://127.0.0.1:8001/books) bo pet knjig, na strani [Avtorji](http://127.0.0.1:8001/authors) pa trije avtorji. Če v iskalnik vpišete `klancu`, se prikaže *Na klancu*. Strani za osnovni slog naložijo Pico CSS prek omrežja.

Ob naslednjem zagonu vključite MySQL in v mapi projekta izvedite `php artisan serve --port=8001`. Ukaz za vnos začetnih podatkov je namenjen prvi namestitvi v prazno bazo.

## Preverjanje delovanja

Ob delujočem strežniku v drugem terminalu poiščite knjigo prek API-ja.

```bash
curl -fsS 'http://127.0.0.1:8001/api/books?search=klancu'
```

Pri začetnih podatkih odgovor JSON vsebuje eno knjigo z naslovom *Na klancu*.
