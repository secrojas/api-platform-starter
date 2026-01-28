# API Platform

A Laravel DDD (Domain-Driven Design) API Platform with authentication, authorization, and external service integrations.

## Stack

- **Framework**: Laravel 12
- **PHP**: 8.2+
- **Database**: MySQL 8.0
- **Cache/Queue**: Redis
- **Authentication**: Laravel Sanctum
- **Authorization**: spatie/laravel-permission
- **Testing**: Pest PHP
- **Documentation**: L5-Swagger (OpenAPI 3)

## Architecture

The project follows DDD principles with a layered architecture:

```
app/
├── Domain/          # Business logic (Entities, Value Objects, Repositories, Services)
├── Application/     # Use Cases and DTOs
├── Infrastructure/  # Technical implementations (Eloquent, HTTP Clients, Services)
└── Presentation/    # HTTP layer (Controllers, Requests, Resources, Middleware)
```

## Getting Started

### Local Development (Laragon/WAMP)

1. Create the database:
```sql
CREATE DATABASE api_platform;
```

2. Install dependencies:
```bash
composer install
```

3. Configure environment:
```bash
cp .env.example .env
php artisan key:generate
```

4. Run migrations and seeders:
```bash
php artisan migrate
php artisan db:seed
```

5. Generate Swagger documentation:
```bash
php artisan l5-swagger:generate
```

### Docker Development

1. Copy Docker environment file:
```bash
cp .env.docker .env
```

2. Start containers:
```bash
docker-compose up -d
```

3. Install dependencies and setup:
```bash
docker-compose exec app composer install
docker-compose exec app php artisan key:generate
docker-compose exec app php artisan migrate
docker-compose exec app php artisan db:seed
```

## Default Users

After seeding, the following users are available:

| Email | Password | Role |
|-------|----------|------|
| admin@example.com | password | super-admin |
| manager@example.com | password | admin |
| test@example.com | password | user |

## API Endpoints

### Authentication
- `POST /api/v1/auth/register` - Register new user
- `POST /api/v1/auth/login` - Login
- `POST /api/v1/auth/logout` - Logout (authenticated)
- `POST /api/v1/auth/refresh` - Refresh token (authenticated)
- `GET /api/v1/auth/me` - Get current user (authenticated)

### Users (requires authentication)
- `GET /api/v1/users` - List users (permission: users.view)
- `POST /api/v1/users` - Create user (permission: users.create)
- `GET /api/v1/users/{id}` - Get user (permission: users.view)
- `PUT /api/v1/users/{id}` - Update user (permission: users.update)
- `DELETE /api/v1/users/{id}` - Delete user (permission: users.delete)

### Health
- `GET /api/v1/health` - Health check

## API Documentation

Swagger UI is available at: `http://localhost:8080/api/documentation`

### Postman Collection

Import the collection and environment from the `postman/` folder:

1. Open Postman
2. Click **Import** (or `Ctrl+O`)
3. Select both files:
   - `postman/API-Platform.postman_collection.json`
   - `postman/API-Platform.postman_environment.json`
4. Select the environment **"API Platform - Local"** in the top-right corner
5. Run **Login** to get a token (saved automatically for subsequent requests)

## Testing

Run all tests:
```bash
./vendor/bin/pest
```

Run unit tests only:
```bash
./vendor/bin/pest tests/Unit
```

Run feature tests only:
```bash
./vendor/bin/pest tests/Feature
```

## Response Format

### Success Response
```json
{
  "success": true,
  "data": { ... },
  "meta": {
    "correlation_id": "uuid",
    "timestamp": "2024-01-01T00:00:00Z"
  }
}
```

### Error Response
```json
{
  "success": false,
  "error": {
    "code": "VALIDATION_ERROR",
    "message": "The given data was invalid.",
    "details": { ... }
  },
  "correlation_id": "uuid"
}
```

## Configuration

### External Services

Configure in `.env`:
```env
USE_MOCK_SERVICES=true  # Set to false for real integrations

EXTERNAL_USER_SERVICE_URL=https://api.external.com
EXTERNAL_USER_SERVICE_KEY=your-api-key

NOTIFICATION_SERVICE_URL=https://notifications.external.com
NOTIFICATION_SERVICE_KEY=your-api-key

PAYMENT_SERVICE_URL=https://payments.external.com
PAYMENT_SERVICE_KEY=your-api-key
```

### Audit Logging

Audit logs are written to `storage/logs/audit.log` and include:
- User CRUD operations
- Authentication events
- Permission/Role changes

## Roles and Permissions

### Roles
- **super-admin**: Full system access
- **admin**: User management, view integrations
- **user**: View users only

### Permissions
- `users.view`, `users.create`, `users.update`, `users.delete`
- `roles.view`, `roles.manage`
- `integrations.view`, `integrations.manage`

## Docker Services

| Service | Port | Description |
|---------|------|-------------|
| nginx | 8080 | Web server |
| mysql | 3307 | Database |
| redis | 6380 | Cache/Queue |
| mailpit | 8025 | Email testing UI |
