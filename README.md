## SMS Gateway API (Laravel, MySQL, Queue)

Production-ready REST API for sending SMS via a per-project provider (Fake/Eskiz/Playmobile), with queued sending and history.

### Requirements

- PHP 8.1+ (this repo currently targets PHP 8.2+; running PHP 8.3 is OK)
- MySQL 8+ (or MariaDB)
- Composer

### Installation

```powershell
cd C:\zuxy\www
copy .env.example .env
php artisan key:generate
php artisan migrate
php artisan db:seed
```

Queue worker (database driver):

```powershell
php artisan queue:work --tries=3
```

Run API locally:

```powershell
php artisan serve
```

### .env example (MySQL)

```env
APP_NAME="SMS Gateway API"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sms_gateway
DB_USERNAME=root
DB_PASSWORD=

QUEUE_CONNECTION=database
```

### Create a Project (API key)

Option 1: seeded demo project (after `php artisan db:seed`)

- `api_key`: `demo_api_key_change_me_please_1234567890`
- `provider`: `fake`

Option 2: create via Artisan command:

```powershell
php artisan sms-gateway:project-create "My Project" --provider=fake --description="Test"
```

Providers supported: `fake`, `eskiz`, `playmobile`.

### API

All endpoints require an API key via:

- Header: `X-API-KEY: <api_key>`
- Or request field/query: `api_key`

#### Send SMS (single/bulk)

`POST /api/sms/send`

Request body:

```json
{
  "api_key": "string",
  "phones": ["+998901234567", "+998933334455"],
  "message": "Test message"
}
```

Rules:

- `api_key` must match a row in `projects`
- Uzbek phone format: `+998XXXXXXXXX`
- Always `phones` must be an array
- Creates 1 DB record per phone with `status=pending`
- Dispatches a queue job per phone and returns immediately

Example (curl):

```bash
curl -X POST "http://127.0.0.1:8000/api/sms/send" \
  -H "Content-Type: application/json" \
  -H "X-API-KEY: demo_api_key_change_me_please_1234567890" \
  -d "{\"phones\":[\"+998901234567\",\"+998933334455\"],\"message\":\"Test message\"}"
```

#### SMS History

`GET /api/sms/history`

Filters:

- `from_date` (YYYY-MM-DD, filters by `created_at`)
- `to_date` (YYYY-MM-DD, filters by `created_at`)
- `status` (`pending|sent|delivered|failed`)
- `phone` (`+998XXXXXXXXX`)
- `per_page` (1..100)

Example (curl):

```bash
curl "http://127.0.0.1:8000/api/sms/history?status=sent&per_page=20" \
  -H "X-API-KEY: demo_api_key_change_me_please_1234567890"
```

### Queue behavior

- Jobs use the database queue (table `jobs`)
- Job class: `app/Jobs/SendSmsJob.php`
- Provider resolution: `app/Sms/Providers/SmsProviderFactory.php`

### How to add a new provider

1. Create a class in `app/Sms/Providers/` implementing `App\\Sms\\Providers\\SmsProviderInterface`.
2. Add it to `App\\Sms\\Providers\\SmsProviderFactory::make()` mapping.
3. Set `projects.provider` to the new provider key.

### File structure (key files)

- `routes/api.php`
- `app/Http/Middleware/ProjectApiKeyMiddleware.php`
- `app/Http/Controllers/Api/SmsController.php`
- `app/Http/Requests/SendSmsRequest.php`
- `app/Http/Requests/SmsHistoryRequest.php`
- `app/Http/Resources/SmsMessageResource.php`
- `app/Models/Project.php`
- `app/Models/SmsMessage.php`
- `app/Enums/SmsStatus.php`
- `app/Services/SmsService.php`
- `app/Jobs/SendSmsJob.php`
- `app/Sms/Providers/*`
- `database/migrations/2026_02_24_000000_create_projects_table.php`
- `database/migrations/2026_02_24_000001_create_sms_messages_table.php`
