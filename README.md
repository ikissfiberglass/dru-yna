# Wykresix

Projekt zespołowy PAW oparty na Symfony 7.4 LTS. Do uruchomienia lokalnego potrzebne są PHP 8.2 lub nowsze z rozszerzeniem GD (JPEG, PNG i WebP) oraz Composer.

Po sklonowaniu repozytorium uruchom w katalogu projektu:

```sh
composer install
php bin/console about
php -S 127.0.0.1:8000 -t public
```

Otwórz `http://127.0.0.1:8000`. Na etapie konfiguracji frameworka nie ma jeszcze własnej strony głównej. W środowisku `dev` Symfony wyświetla ekran startowy.

Zdjęcia profilowe są zapisywane lokalnie w katalogu var/profile-photos, poza katalogiem publicznym.

Publiczna strona informacji o prywatności i cookies znajduje się pod /privacy.
Przed publicznym wdrożeniem ustaw APP_PRIVACY_CONTROLLER i APP_PRIVACY_EMAIL oraz
uzupełnij informacje właściwe dla wdrożenia, w tym podstawy przetwarzania, odbiorców
danych i okresy przechowywania. Tekst w repozytorium opisuje wersję demonstracyjną.
