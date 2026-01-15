# Konfigurasi SMTP untuk Forgot Password - Sleepy Panda

## Langkah-Langkah Konfigurasi SMTP

### 1. Update File .env

Buka file `.env` dan update bagian MAIL dengan konfigurasi SMTP Anda:

#### Contoh menggunakan Gmail:

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-app-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=your-email@gmail.com
MAIL_FROM_NAME="${APP_NAME}"
```

#### Contoh menggunakan Mailtrap (untuk testing):

```env
MAIL_MAILER=smtp
MAIL_HOST=sandbox.smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=your-mailtrap-username
MAIL_PASSWORD=your-mailtrap-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@sleepypanda.com
MAIL_FROM_NAME="Sleepy Panda"
```

#### Contoh menggunakan Outlook/Hotmail:

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp-mail.outlook.com
MAIL_PORT=587
MAIL_USERNAME=your-email@outlook.com
MAIL_PASSWORD=your-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=your-email@outlook.com
MAIL_FROM_NAME="${APP_NAME}"
```

### 2. Cara Mendapatkan App Password untuk Gmail

1. Buka [Google Account Security](https://myaccount.google.com/security)
2. Aktifkan **2-Step Verification** jika belum aktif
3. Setelah 2FA aktif, buka [App Passwords](https://myaccount.google.com/apppasswords)
4. Pilih **Mail** dan **Windows Computer** (atau device lain)
5. Klik **Generate**
6. Copy password yang digenerate (16 karakter tanpa spasi)
7. Gunakan password ini di `MAIL_PASSWORD` di file `.env`

### 3. Testing Email

Untuk testing email tanpa menggunakan SMTP real, gunakan Mailtrap:

1. Daftar di [Mailtrap.io](https://mailtrap.io) (gratis)
2. Buat inbox baru
3. Copy credentials dari inbox tersebut
4. Update `.env` dengan credentials Mailtrap

### 4. Clear Cache Setelah Update .env

```bash
php artisan config:clear
php artisan cache:clear
```

## Cara Kerja Fitur Forgot Password

### Flow Proses:

1. **User Request Reset Password**
   - User mengakses halaman `/forgot-password`
   - Input email
   - Sistem generate OTP 6 digit random
   - OTP disimpan di database table `password_resets`
   - Email dikirim ke user dengan OTP

2. **User Verifikasi OTP**
   - User diarahkan ke halaman `/verify-otp`
   - Input OTP yang diterima via email
   - Sistem validasi OTP:
     - Cek apakah OTP valid
     - Cek apakah OTP sudah expired (10 menit)
   - Jika valid, generate password baru random

3. **Password Baru Digenerate**
   - System generate password random 10 karakter
   - Password baru di-hash dan update ke database
   - OTP dihapus dari database
   - User diarahkan ke halaman success dengan password baru

4. **User Login dengan Password Baru**
   - User copy password baru
   - Login dengan email dan password baru
   - Dianjurkan untuk mengganti password setelah login

### Struktur Database

**Table: password_resets**
```sql
- id (bigint, primary key)
- email (string, indexed)
- otp (string, 6 digit)
- created_at (timestamp)
```

### File-File yang Terlibat

1. **Controller**: `app/Http/Controllers/Auth/ForgotPasswordController.php`
2. **Mail Class**: `app/Mail/ForgotPasswordMail.php`
3. **Email Template**: `resources/views/emails/forgot-password.blade.php`
4. **Views**:
   - `resources/views/auth/forgot-password.blade.php` (Input Email)
   - `resources/views/auth/verify-otp.blade.php` (Input OTP)
   - `resources/views/auth/password-success.blade.php` (Tampil Password Baru)
5. **Migration**: `database/migrations/2026_01_14_092635_create_password_resets_table.php`
6. **Routes**: `routes/web.php`

### Routes yang Tersedia

```php
GET  /forgot-password          -> Form input email
POST /forgot-password          -> Kirim OTP via email
GET  /verify-otp               -> Form input OTP
POST /verify-otp               -> Verifikasi OTP dan generate password
GET  /password-success         -> Tampil password baru
```

## Security Features

1. **OTP Expiration**: OTP berlaku 10 menit
2. **OTP Single Use**: OTP dihapus setelah digunakan
3. **Random Password**: Password baru digenerate secara random (10 karakter)
4. **Password Hashing**: Password di-hash menggunakan bcrypt
5. **Email Validation**: Validasi email sebelum kirim OTP

## Troubleshooting

### Error: "Connection refused"
- Pastikan SMTP credentials benar
- Cek firewall atau port yang diblok
- Coba ganti `MAIL_ENCRYPTION=tls` dengan `ssl` atau sebaliknya

### Error: "Authentication failed"
- Untuk Gmail, pastikan menggunakan App Password, bukan password biasa
- Pastikan 2FA sudah aktif untuk Gmail
- Cek username dan password di `.env`

### Email tidak terkirim tapi tidak ada error
- Cek folder spam/junk email
- Pastikan `MAIL_FROM_ADDRESS` adalah email yang valid
- Test dengan Mailtrap untuk memastikan kode berjalan dengan baik

### OTP expired terus
- Cek timezone server
- Pastikan `created_at` di database sudah benar
- Sesuaikan durasi expired di controller jika perlu

## Tips Pengembangan

1. **Untuk Production**: Gunakan queue untuk mengirim email agar tidak memblokir request
   ```php
   Mail::to($email)->queue(new ForgotPasswordMail($user, $otp));
   ```

2. **Rate Limiting**: Tambahkan rate limiting untuk mencegah spam
   ```php
   Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetLinkEmail'])
       ->middleware('throttle:3,1'); // 3 requests per menit
   ```

3. **Logging**: Log setiap request forgot password untuk audit
   ```php
   Log::info('Password reset requested', ['email' => $email]);
   ```

4. **Notification**: Kirim notifikasi ke email jika ada aktivitas suspicious

## Contoh Testing Manual

1. Buka browser: `http://localhost/forgot-password`
2. Input email: `test@gmail.com`
3. Check email inbox atau Mailtrap
4. Copy OTP dari email
5. Input OTP di halaman verifikasi
6. Copy password baru
7. Login dengan password baru

---

**Dibuat untuk**: Sleepy Panda Application  
**Tanggal**: {{ date('d F Y') }}  
**Developer**: [Your Name]
