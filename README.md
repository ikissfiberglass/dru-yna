# Wykresix

Projekt zespołowy PAW oparty na Symfony 7.4 LTS. Do uruchomienia lokalnego potrzebne są PHP 8.2 lub nowsze z rozszerzeniem `pdo_sqlite` oraz Composer.

Po sklonowaniu repozytorium uruchom w katalogu projektu:

```sh
composer install
php bin/console about
php bin/console doctrine:migrations:migrate --no-interaction
php bin/console dbal:run-sql 'SELECT sqlite_version()'
php -S 127.0.0.1:8000 -t public
```

Otwórz `http://127.0.0.1:8000`. Na etapie konfiguracji frameworka nie ma jeszcze własnej strony głównej. W środowisku `dev` Symfony wyświetla ekran startowy.

Lokalna baza SQLite środowiska `dev` jest zapisywana w `var/data_dev.db`.
