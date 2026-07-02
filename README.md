# URL Shorter

Веб-приложение на Laravel 11 для создания коротких ссылок с отслеживанием переходов и личным кабинетом на Filament v3.

## Возможности

- Регистрация и вход через личный кабинет (`/cabinet`)
- Создание коротких ссылок на главной странице (доступно всем)
- Привязка ссылок к аккаунту при создании авторизованным пользователем
- Редирект по короткой ссылке с фиксацией IP и времени перехода
- Управление ссылками в Filament: список, создание, удаление, статистика

## Требования

- PHP 8.2+
- Composer
- SQLite (по умолчанию) или MySQL/PostgreSQL

## Установка

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
# Укажите DB_DATABASE в .env (полный путь к database/database.sqlite)
php artisan migrate
php artisan serve
```

Откройте http://127.0.0.1:8000

## Маршруты

| URL | Описание |
|-----|----------|
| `/` | Главная — создание короткой ссылки |
| `/cabinet` | Личный кабинет (Filament) |
| `/cabinet/register` | Регистрация |
| `/cabinet/login` | Вход |
| `/{code}` | Редирект на оригинальный URL |

## Стек

- Laravel 11
- Filament v3
- SQLite
# url_shorter
# url_shorter
