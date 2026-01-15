# PANDUAN CEPAT - Fitur Forgot Password

## 🚀 Quick Start (5 Menit)

### Step 1: Konfigurasi SMTP
Buka file `.env` dan edit:

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=emailanda@gmail.com
MAIL_PASSWORD=xxxx xxxx xxxx xxxx   # App Password dari Gmail
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=emailanda@gmail.com
MAIL_FROM_NAME="Sleepy Panda"
```

### Step 2: Cara Mendapat App Password Gmail
1. Buka: https://myaccount.google.com/security
2. Aktifkan "2-Step Verification"
3. Buka: https://myaccount.google.com/apppasswords
4. Pilih "Mail" → "Windows Computer"
5. Klik "Generate"
6. Copy password (16 karakter)
7. Paste ke MAIL_PASSWORD di .env

### Step 3: Clear Cache
```bash
php artisan config:clear
php artisan cache:clear
```

### Step 4: Test!
1. Buka: http://localhost/login
2. Klik "Lupa password?"
3. Input email yang terdaftar
4. Check email inbox
5. Copy OTP (6 digit)
6. Input OTP
7. Copy password baru
8. Login!

## 🎯 Untuk Testing Tanpa Email Real

Gunakan Mailtrap (Gratis):
1. Daftar: https://mailtrap.io
2. Buat inbox baru
3. Copy credentials
4. Update `.env`:

```env
MAIL_MAILER=smtp
MAIL_HOST=sandbox.smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=xxxxxxxxxxxx
MAIL_PASSWORD=xxxxxxxxxxxx
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@sleepypanda.com
MAIL_FROM_NAME="Sleepy Panda"
```

## ❓ Troubleshooting

**Q: Email tidak terkirim?**
- A: Pastikan App Password sudah benar, bukan password biasa

**Q: Error "Connection refused"?**
- A: Check MAIL_HOST dan MAIL_PORT, coba ganti tls dengan ssl

**Q: OTP expired terus?**
- A: Check timezone server, OTP berlaku 10 menit

**Q: Email masuk spam?**
- A: Normal, check folder spam/junk

## 📋 Checklist Sebelum Production

- [ ] SMTP credentials sudah benar
- [ ] Test kirim email berhasil
- [ ] OTP berfungsi dengan baik
- [ ] Password baru ter-generate
- [ ] User bisa login dengan password baru
- [ ] Email template tampil dengan baik
- [ ] Responsive di mobile
- [ ] Check di berbagai email client (Gmail, Outlook, dll)

## 🔗 Dokumentasi Lengkap

- `SMTP_SETUP_GUIDE.md` - Panduan lengkap SMTP
- `FORGOT_PASSWORD_README.md` - Dokumentasi fitur
- `.env.smtp.example` - Contoh konfigurasi SMTP

## 📞 Bantuan

Jika ada masalah, check file `SMTP_SETUP_GUIDE.md` untuk troubleshooting lengkap.

---
**Good Luck! 🚀**
