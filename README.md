# Wykresix

Projekt zespołowy PAW oparty na Symfony 7.4 LTS. Do uruchomienia lokalnego potrzebne są PHP 8.2 lub nowsze i Composer.

Po sklonowaniu repozytorium uruchom w katalogu projektu:

```sh
composer install
php bin/console about
php -S 127.0.0.1:8000 -t public
```

Otwórz `http://127.0.0.1:8000`. Na etapie konfiguracji frameworka nie ma jeszcze własnej strony głównej. W środowisku `dev` Symfony wyświetla ekran startowy.
