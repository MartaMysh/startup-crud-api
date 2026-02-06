# Laravel 12 - User Management API

Aplikacja w Laravel 12 realizująca **CRUD użytkowników** z możliwością posiadania wielu adresów e-mail i wysyłką powitalnych e-maili.

---

## Funkcjonalności

- Tworzenie użytkownika z wieloma adresami e-mail
- Odczyt listy użytkowników i pojedynczego użytkownika
- Aktualizacja użytkownika i jego adresów e-mail
- Usuwanie użytkownika (cascade delete dla e-maili)
- Wysyłka powitalnego e-maila do wszystkich adresów użytkownika

API jest **stateless**, wszystkie odpowiedzi zwracane są w formacie JSON.

---

## Wymagania

- PHP >= 8.2
- Composer
- Laravel 12
- Serwer bazy danych (MySQL, PostgreSQL lub SQLite do testów)

---

## Instalacja

1. Sklonuj repozytorium:

```bash
git clone <repo-url>
cd <project-folder>
```

2. Zainstaluj zależności:
```bash
composer install
```

3. Skonfiguruj .env  (baza danych, mailer itp.):

```bash
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=laravel_api
DB_USERNAME=root
DB_PASSWORD=test

MAIL_MAILER=log
```

4. Wygeneruj klucz aplikacji:
```bash
php artisan key:generate
```

5. Wykonaj migracje:
```bash
php artisan migrate
```

---------------------

Przykładowy JSON dla POST /api/users:
```bash
{
    "first_name": "Jan",
    "last_name": "Kowalski",
    "phone_number": "123456789",
    "emails": ["jan@example.com", "kowalski@example.com"]
}
```

---------------------

Testy:
Uruchamianie testów
```bash
php artisan test
```

---------------------
Wysyłka e-maili

Mail wysyłany jest poprzez Service (UserService)

Domyślnie mailer używa log – sprawdza e-maile w logach storage/logs/laravel.log

Treść maila jest statyczna w kodzie, np.:

"Witamy użytkownika Jan Kowalski"