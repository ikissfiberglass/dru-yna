# Grupa 4 – logowanie i rejestracja (WYK-19, WYK-20, WYK-22)

Logowanie przez **e-mail + hasło**, rejestracja (e-mail, nazwa użytkownika, hasło x2).

## Jak wdrożyć w repo drużyny (kolejność ma znaczenie!)

1. Najpierw doinstaluj pakiety (Flex wygeneruje własne pliki konfiguracji):

       composer require twig form validator security translation orm

   Jeśli Flex zapyta o recepty Dockera – odpowiedz `n`.
2. Dopiero teraz skopiuj zawartość tego folderu do głównego katalogu projektu
   i zgódź się na **nadpisanie** plików: `.env`, `.env.dev`,
   `config/packages/security.yaml`, `config/packages/translation.yaml`.
   Reszta to nowe pliki.
3. Uruchom migracje SQLite (także dla istniejącej bazy utworzonej przez schema:update):

       php bin/console doctrine:migrations:migrate --no-interaction

4. Uruchom: `php -S localhost:8000 -t public` i wejdź na http://localhost:8000
5. Zacommituj także `composer.json` i `composer.lock`.

## Uwaga: GUI kolegów
Pliki `HomeController.php`, `home.html`, `wykresix.css`, `wykresix.js` leżały w podfolderze
`Wykresix_WYK12-16/`, więc nie były podpięte do aplikacji. Skopiowałem je na właściwe miejsca
(`src/`, `templates/`, `public/`). Do `home.html` dodałem jeden link „Wyloguj”.
Folder `Wykresix_WYK12-16/` można usunąć.

## Co jest zrobione
- WYK-19: `User`, `/register`, `/login`, `/logout`, przekierowanie po zalogowaniu na stronę docelową
  lub na `/`, blokada stron dla gości (`access_control`), unikalny e-mail.
- WYK-20: walidacja backendu (YAML w `config/validator/validation.yaml`), komunikaty przy polach,
  zachowanie wpisanych danych, komunikat o błędnych danych logowania, CSRF.
- WYK-22: przycisk „Pokaż/Ukryj” przy polach hasła (`public/js/auth.js`).

## Dalej
WYK-21 (limit prób), WYK-17 (PL/EN), WYK-27 (wylogowanie ze wszystkich urządzeń).
