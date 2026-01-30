# Клонирование репозитория
git clone <repository-url>
cd task-manager

# Установка зависимостей
composer install

# Настройка окружения
cp .env.example .env

# Создание файла базы данных
touch database/database.sqlite

# Генерация ключа
php artisan key:generate

# Миграции
php artisan migrate

# Сиды
php artisan db:seed

# Запуск сервера
php artisan serve


task-manager/
├── app/
│   ├── Http/Controllers/TaskController.php
│   ├── Models/Task.php
│   └── View/Components/TaskList.php
├── config/
│   └── database.php
├── database/
│   ├── migrations/
│   └── database.sqlite
├── resources/views/
│   ├── layouts/
│   │   └── app.blade.php
│   ├── tasks/
│   │   ├── index.blade.php
│   │   └── form.blade.php
│   └── components/
│       └── task-list.blade.php
├── routes/
│   └── web.php
├── docker/
│   ├── nginx/
│   │   └── conf.d/
│   │       └── app.conf
│   └── php/
│       └── local.ini
├── Dockerfile
├── docker-compose.yml
└── README.md
