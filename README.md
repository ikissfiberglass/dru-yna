# Wykresix

Projekt zespołowy PAW oparty na Symfony 7.4 LTS. Do uruchomienia lokalnego potrzebne są Composer i PHP 8.4 lub nowsze z rozszerzeniami PDO SQLite i GD z obsługą JPEG, PNG i WebP.

## Uruchomienie lokalne

W głównym katalogu repozytorium wykonaj:

```sh
composer install
php bin/console doctrine:migrations:migrate --no-interaction
php -S 127.0.0.1:8000 -t public
```

Otwórz [Wykresix](http://127.0.0.1:8000). Możesz założyć konto na ekranie rejestracji, a następnie zalogować się do panelu.

## Aktualizacja istniejącej instalacji

Po pobraniu zmian wykonaj `composer install` i migracje z powyższej instrukcji. Jeśli instalacja ma zdjęcia zapisane według dawnych ID użytkowników, uruchom następnie:

```sh
php bin/console app:profile-photos:import-legacy
```

Uruchom import w tym samym środowisku aplikacji, z bazą SQLite i folderem zdjęć z tej samej instalacji. Import zachowuje pliki źródłowe i pomija zdjęcia już przypisane do klucza. Pliki zdjęć znajdują się w `var/profile-photos/<środowisko>`, poza katalogiem publicznym. Przy tworzeniu kopii zapasowej uwzględnij bazę i katalog zdjęć.

## Prywatność

Publiczna strona informacji o prywatności i cookies znajduje się pod `/privacy`. Przed publicznym wdrożeniem ustaw `APP_PRIVACY_CONTROLLER` i `APP_PRIVACY_EMAIL` oraz uzupełnij informacje właściwe dla wdrożenia, w tym podstawy przetwarzania, odbiorców danych i okresy przechowywania. Tekst w repozytorium opisuje wersję demonstracyjną.

## Powiadomienia push

Ustaw w środowisku aplikacji APP_FIREBASE_WEB_CONFIG jako obiekt JSON z publiczną
konfiguracją aplikacji Web w Firebase oraz APP_FIREBASE_VAPID_KEY jako publiczny
klucz Web Push. Użytkownik może włączyć powiadomienia w zakładce Ustawienia.
Firebase jest ładowany w przeglądarce po wyrażeniu zgody lub przy aktywnej rejestracji.

Do wysłania powiadomienia z konsoli zainstaluj zależności przez npm ci i użyj Node.js 22.13 lub nowszego.
Skonfiguruj Application Default Credentials dla projektu Firebase poza repozytorium.

    node scripts/send-notification.mjs var/data_dev.db odbiorca@example.test "Tytuł" "Treść"
