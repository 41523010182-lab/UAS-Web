# Fitur Forgot Password - Sleepy Panda

## 📋 Deskripsi
Fitur ini memungkinkan pengguna untuk mereset password mereka melalui email dengan menggunakan sistem OTP (One-Time Password).

## ✨ Fitur Utama
1. ✅ Kirim OTP 6 digit via email menggunakan SMTP
2. ✅ Validasi OTP dengan expiry time 10 menit
3. ✅ Generate password baru secara otomatis
4. ✅ Template email yang profesional dan responsive
5. ✅ Interface yang user-friendly
6. ✅ Security features (OTP expiration, single use, etc.)

## 🎯 Cara Penggunaan

### 1. Setup SMTP
Edit file `.env` dan sesuaikan konfigurasi SMTP:

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-app-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=your-email@gmail.com
MAIL_FROM_NAME="Sleepy Panda"
```

> **Catatan:** Untuk Gmail, gunakan App Password. Lihat panduan lengkap di `SMTP_SETUP_GUIDE.md`

### 2. Clear Cache
```bash
php artisan config:clear
php artisan cache:clear
```

### 3. Testing
1. Buka: `http://localhost/login`
2. Klik link "Lupa password?"
3. Masukkan email yang terdaftar
4. Check email inbox untuk OTP
5. Masukkan OTP di halaman verifikasi
6. Copy password baru
7. Login dengan password baru

## 🔄 Flow Proses

```
[User Request Reset] 
        ↓
[Input Email] 
        ↓
[Generate OTP] → [Simpan ke Database]
        ↓
[Kirim Email dengan OTP]
        ↓
[User Input OTP]
        ↓
[Validasi OTP]
        ↓
[Generate Password Baru]
        ↓
[Update Database] → [Hapus OTP]
        ↓
[Tampilkan Password Baru]
        ↓
[User Login]
```

## 📁 File Structure

```
app/
├── Http/Controllers/Auth/
│   └── ForgotPasswordController.php    # Main controller
├── Mail/
│   └── ForgotPasswordMail.php          # Mail class
database/
└── migrations/
    └── 2026_01_14_092635_create_password_resets_table.php
resources/views/
├── auth/
│   ├── forgot-password.blade.php       # Form input email
│   ├── verify-otp.blade.php            # Form input OTP
│   └── password-success.blade.php      # Display password baru
└── emails/
    └── forgot-password.blade.php       # Email template
routes/
└── web.php                             # Routes
```

## 🛣️ Routes

| Method | URL | Description |
|--------|-----|-------------|
| GET | `/forgot-password` | Form input email |
| POST | `/forgot-password` | Kirim OTP ke email |
| GET | `/verify-otp` | Form verifikasi OTP |
| POST | `/verify-otp` | Proses verifikasi OTP |
| GET | `/password-success` | Tampil password baru |

## 🗃️ Database Schema

**Table: `password_resets`**
```sql
- id (bigint, primary key, auto increment)
- email (string, indexed)
- otp (string, 6 digit)
- created_at (timestamp)
```

## 🔐 Security Features

1. **OTP Expiration:** OTP berlaku 10 menit
2. **Single Use OTP:** OTP dihapus setelah digunakan
3. **Random Password:** Password baru di-generate secara random
4. **Password Hashing:** Menggunakan bcrypt
5. **Email Validation:** Email divalidasi sebelum kirim OTP
6. **Database Indexing:** Optimasi query performance

## 📧 Contoh Email yang Dikirim

Email akan berisi:
- Greeting dengan nama user
- Kode OTP 6 digit
- Informasi expiry (10 menit)
- Warning untuk keamanan
- Design yang profesional dan responsive

## ⚠️ Troubleshooting

### Email tidak terkirim
- ✅ Check SMTP credentials di `.env`
- ✅ Untuk Gmail, pastikan menggunakan App Password
- ✅ Check firewall atau antivirus
- ✅ Test dengan Mailtrap terlebih dahulu

### OTP expired terus
- ✅ Check timezone server
- ✅ Pastikan timestamp di database benar
- ✅ Sesuaikan durasi expired di controller

### Error "Connection refused"
- ✅ Check MAIL_HOST dan MAIL_PORT
- ✅ Coba ganti TLS dengan SSL atau sebaliknya
- ✅ Pastikan tidak ada firewall yang memblokir

## 📚 Dokumentasi Lengkap

Lihat `SMTP_SETUP_GUIDE.md` untuk panduan lengkap konfigurasi SMTP dan troubleshooting.

## 💡 Tips Pengembangan

1. **Production:** Gunakan queue untuk mengirim email
2. **Rate Limiting:** Tambahkan throttle untuk prevent spam
3. **Logging:** Log setiap request untuk audit trail
4. **Monitoring:** Monitor email delivery rate

## 📝 Testing Checklist

- [ ] SMTP terkoneksi dengan baik
- [ ] Email terkirim dengan template yang benar
- [ ] OTP ter-generate dengan benar (6 digit)
- [ ] OTP tersimpan di database
- [ ] Validasi OTP berjalan dengan baik
- [ ] OTP expired setelah 10 menit
- [ ] Password baru ter-generate
- [ ] Password baru ter-update di database
- [ ] OTP terhapus setelah digunakan
- [ ] User bisa login dengan password baru
- [ ] Halaman success menampilkan password dengan benar

## 🎨 Screenshot

### 1. Halaman Forgot Password
![Forgot Password](attachment:image.png)

### 2. Halaman Verifikasi OTP
(User input 6 digit OTP yang diterima via email)

### 3. Email Template
(Email profesional dengan OTP dan informasi lengkap)

### 4. Halaman Success
(Menampilkan password baru dengan tombol copy)

---

**Developed by:** [Your Name]  
**Date:** 14 Januari 2026  
**Version:** 1.0.0
