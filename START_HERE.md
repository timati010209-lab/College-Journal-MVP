# Быстрый старт

Публикационная версия запускается локально на SQLite. Отдельный MySQL/PostgreSQL, Docker, Laragon, аккаунты БД и пароли не нужны.

1. Открыть PowerShell в папке проекта.
2. Установить зависимости и подготовить локальную базу:

```bash
composer install
npm install
copy .env.example .env
php artisan key:generate
php -r "file_exists('database/database.sqlite') || touch('database/database.sqlite');"
php artisan migrate --seed
npm run build
php artisan serve
```

После запуска открыть:

```text
http://localhost:8000
```

На главной странице есть кнопки демо-входа для студента, преподавателя и администратора.
