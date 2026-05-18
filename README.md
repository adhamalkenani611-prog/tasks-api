# Task Manager API

Laravel backend جاهز لتطبيق Flutter مع تسجيل دخول عبر Sanctum tokens وقاعدة بيانات MySQL وإدارة مهام كاملة.

## Setup

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve
```

إعداد MySQL الافتراضي في `.env.example`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=task_manager
DB_USERNAME=root
DB_PASSWORD=
```

أنشئ قاعدة البيانات `task_manager` في MySQL أو غيّر الاسم في `.env` قبل تشغيل `php artisan migrate`.

## Authentication

كل الطلبات ترجع JSON. بعد تسجيل الدخول استخدم التوكن في Flutter بهذا الشكل:

```http
Authorization: Bearer YOUR_TOKEN
Accept: application/json
```

### Register

`POST /api/register`

```json
{
  "name": "Adham",
  "email": "adham@example.com",
  "password": "password123",
  "password_confirmation": "password123",
  "device_name": "flutter-app"
}
```

### Login

`POST /api/login`

```json
{
  "email": "adham@example.com",
  "password": "password123",
  "device_name": "flutter-app"
}
```

### Profile and Logout

```http
GET /api/me
POST /api/logout
POST /api/logout-all
```

## Tasks

المسارات التالية تحتاج Bearer token:

```http
GET /api/tasks
POST /api/tasks
GET /api/tasks/{id}
PATCH /api/tasks/{id}
DELETE /api/tasks/{id}
```

### Task Fields

```json
{
  "title": "Prepare Flutter API",
  "content": "Build auth and task endpoints.",
  "priority": 4,
  "status": "in_progress",
  "due_at": "2026-05-15 12:00:00"
}
```

القيم المسموحة للحالة:

```text
pending
in_progress
completed
```

يمكن فلترة القائمة:

```http
GET /api/tasks?status=pending&search=api&per_page=20
```

## Tests

```bash
php artisan test
```
