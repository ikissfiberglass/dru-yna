# WYK-17 – obsługa języków (PL / EN)

Skopiuj zawartość tego folderu do głównego katalogu projektu (nadpisz pliki, które już istnieją),
a potem wykonaj **jedną ręczną zmianę** w `config/packages/security.yaml` – dodaj w `access_control`
nad regułą `^/`:

    - { path: ^/locale, roles: PUBLIC_ACCESS }

Następnie wyczyść cache: `php bin/console cache:clear`.

Jak to działa: przełącznik PL | EN w nagłówku wywołuje `/locale/{pl|en}`, który zapisuje wybór
w ciasteczku `wykresix_locale` (rok). `LocaleSubscriber` ustawia język przy każdym żądaniu.
Domyślnie polski. Wszystkie teksty są w `translations/` (messages = interfejs, validators = błędy formularzy).
