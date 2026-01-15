# Laravel Passport OAuth2 & JWT Configuration

## Database Schema
Database telah dibuat dengan nama: `sleepy_panda`

Tabel `users` memiliki struktur:
- `id` - INT, NOT NULL, AUTO_INCREMENT, PRIMARY KEY
- `email` - VARCHAR(255), utf8mb4_general_ci, UNIQUE KEY
- `hashed_password` - VARCHAR(255), utf8mb4_general_ci, NOT NULL
- `created_at` - TIMESTAMP, NOT NULL, DEFAULT CURRENT_TIMESTAMP
- `reset_token` - VARCHAR(255), utf8mb4_general_ci, NULL

## OAuth2 Implementation dengan Laravel Passport

### Installation
```bash
composer require laravel/passport --ignore-platform-req=ext-sodium -W
php artisan passport:install
```

### Configuration

#### 1. User Model (`app/Models/User.php`)
- Menggunakan trait `PassportHasApiTokens`
- Field `hashed_password` untuk password
- Implementasi `getAuthPassword()` untuk authentication

#### 2. Auth Service Provider (`app/Providers/AuthServiceProvider.php`)
- Registered Passport dengan `Passport::ignoreRoutes()`

#### 3. App Service Provider (`app/Providers/AppServiceProvider.php`)
- **Access Token Expiration: 30 minutes** (sesuai requirement)
- Refresh Token Expiration: 30 days
- Personal Access Token Expiration: 6 months

#### 4. Auth Configuration (`config/auth.php`)
- Guard `api` menggunakan driver `passport`

## JWT Configuration

### Token Settings
- **Algorithm: SHA-256** (Hash 256 bit)
- **Access Token Expire: 30 minutes** (1800 seconds)
- Token Type: Bearer
- Library: lcobucci/jwt (v5.6.0)

### JWT Token Structure
Passport menggunakan JWT (JSON Web Token) dengan:
- Header: Algorithm (RS256/HS256)
- Payload: User data, expiration time
- Signature: Signed dengan private key

## API Endpoints

### Public Endpoints

#### Register
```
POST /api/register
Content-Type: application/json

{
    "email": "user@example.com",
    "password": "password123"
}
```

Response:
```json
{
    "success": true,
    "message": "User registered successfully",
    "data": {
        "user": {
            "id": 1,
            "email": "user@example.com",
            "created_at": "2026-01-15T02:30:00.000000Z"
        },
        "access_token": "eyJ0eXAiOiJKV1QiLCJhbGci...",
        "token_type": "Bearer",
        "expires_in": 1800
    }
}
```

#### Login
```
POST /api/login
Content-Type: application/json

{
    "email": "user@example.com",
    "password": "password123"
}
```

### Protected Endpoints (Requires Bearer Token)

#### Get User
```
GET /api/user
Authorization: Bearer {access_token}
```

#### Logout
```
POST /api/logout
Authorization: Bearer {access_token}
```

## OAuth2 Clients

Personal Access Client:
- Client ID: 1
- Client Secret: MoH3ABA4ooVDTNTmEp1QEm65JUMTmcUf97vscUZ5

Password Grant Client:
- Client ID: 2
- Client Secret: V9b0ndG5f7tZFEltaIF6ZR1SwgP8fG420TEDzFG3

## Security Features

1. **Password Hashing**: Menggunakan bcrypt (Hash::make())
2. **Token Revocation**: Token dapat di-revoke saat logout
3. **Token Expiration**: Automatic expiration setelah 30 menit
4. **Secure Storage**: Private keys disimpan di `storage/oauth-private.key`
5. **HTTPS Recommended**: Untuk production environment

## Database Tables Created by Passport

- `oauth_auth_codes` - Authorization codes
- `oauth_access_tokens` - Access tokens
- `oauth_refresh_tokens` - Refresh tokens
- `oauth_clients` - OAuth clients
- `oauth_personal_access_clients` - Personal access clients

## Testing API

Menggunakan Postman/cURL:

```bash
# Register
curl -X POST http://localhost:8000/api/register \
  -H "Content-Type: application/json" \
  -d '{"email":"test@example.com","password":"password123"}'

# Login
curl -X POST http://localhost:8000/api/login \
  -H "Content-Type: application/json" \
  -d '{"email":"test@example.com","password":"password123"}'

# Get User (dengan token)
curl -X GET http://localhost:8000/api/user \
  -H "Authorization: Bearer {your_access_token}"

# Logout
curl -X POST http://localhost:8000/api/logout \
  -H "Authorization: Bearer {your_access_token}"
```

## Notes

- Database: MySQL/PostgreSQL dengan charset utf8mb4
- Laravel Version: 10.x
- Passport Version: 12.4.2
- JWT Library: lcobucci/jwt 5.6.0
- Token expires otomatis setelah 30 menit
- Refresh token dapat digunakan untuk mendapatkan access token baru
