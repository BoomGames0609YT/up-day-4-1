## Установка

Проект лежит в папке mylaravel, поэтому сначала заходим туда.

1. Откройте терминал в корне репозитория
2. Выполните команды:

cd mylaravel
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve

3. Откройте http://localhost:8000

## Доступы

Администратор: логин Admin26, пароль Demo20
Обычный пользователь: регистрируется через форму на сайте
