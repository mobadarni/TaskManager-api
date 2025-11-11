# TaskManager API (Laravel)

Simple REST API for tasks:
- List, search, paginate
- Create, update, delete
- Reorder within current page

## Requirements
- PHP 8.2+ and Composer
- MySQL 8+ (or MariaDB)
- cURL (optional for quick tests)

## Setup
```bash
# 1) go to the backend folder
cd TaskManager-api

# 2) install PHP deps
composer install

# 3) copy env file
cp .env.example .env

# 4) edit .env (use Notepad)
open -e .env
# Set:
# DB_CONNECTION=mysql
# DB_HOST=127.0.0.1
# DB_PORT=3306
# DB_DATABASE=TaskManager_db
# DB_USERNAME=TaskManager_user
# DB_PASSWORD=TaskManager_pass_123

# 5) app key
php artisan key:generate

# 6) migrate
php artisan migrate

# 7) run server
php artisan serve --host=127.0.0.1 --port=8000



## Quick cURL test
# Create
curl -sS -X POST http://127.0.0.1:8000/api/tasks \
  -H "Content-Type: application/json" \
  -d '{"title":"Write README","description":"draft","status":"todo","due_date":"2025-11-01"}'

# List
curl -sS "http://127.0.0.1:8000/api/tasks?page=1"

# Update
curl -sS -X PUT http://127.0.0.1:8000/api/tasks/1 \
  -H "Content-Type: application/json" \
  -d '{"status":"in_progress"}'

# Reorder
curl -sS -X PATCH http://127.0.0.1:8000/api/tasks/reorder \
  -H "Content-Type: application/json" \
  -d '{"order":[{"id":1,"order":2},{"id":2,"order":1}]}'

