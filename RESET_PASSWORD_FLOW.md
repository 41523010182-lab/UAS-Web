# Reset Password Flow - Sleepy Panda

## Alur Reset Password yang Telah Dibuat

### 1. User Lupa Password (Forgot Password)
- User mengklik "Lupa password?" di halaman login
- URL: `/forgot-password`
- User memasukkan email yang terdaftar
- Sistem mengirim OTP ke email user (kode 6 digit)
- OTP berlaku selama 5 menit

### 2. Verifikasi OTP
- User diarahkan ke halaman verify OTP
- URL: `/verify-otp`
- User memasukkan 6 digit OTP yang diterima di email
- Jika OTP benar dan masih berlaku, user diarahkan ke halaman reset password
- Jika OTP salah atau expired, user akan mendapat error message

### 3. Reset Password (BARU!)
- User diarahkan ke halaman reset password
- URL: `/reset-password`
- User memasukkan:
  - Password baru (minimal 8 karakter)
  - Konfirmasi password baru
- Sistem validasi:
  - Password minimal 8 karakter
  - Password harus cocok dengan konfirmasi
  - Ada indikator kekuatan password (weak/medium/strong)
- Setelah berhasil, user diarahkan ke halaman login

### 4. Login dengan Password Baru
- User login dengan email dan password baru
- Jika berhasil, masuk ke dashboard
- Ini membuktikan password sudah berhasil diubah

## Cara Testing Manual

### Test 1: Reset Password Success Flow
1. Buka browser: `http://localhost:8000/login`
2. Klik "Lupa password?"
3. Masukkan email yang terdaftar (contoh: admin@example.com)
4. Cek email, copy kode OTP 6 digit
5. Masukkan OTP di halaman verify
6. Setelah OTP valid, akan redirect ke halaman reset password
7. Masukkan password baru dan konfirmasi (minimal 8 karakter)
8. Klik "Reset Password"
9. Akan redirect ke halaman login dengan pesan sukses
10. Login dengan email dan password baru
11. Jika berhasil masuk dashboard, berarti password sudah berubah ✓

### Test 2: Validasi Password
1. Ikuti langkah 1-6 dari Test 1
2. Di halaman reset password, coba:
   - Password kurang dari 8 karakter → Error
   - Password dan konfirmasi tidak sama → Error
   - Password valid (8+ karakter, sama dengan konfirmasi) → Sukses

### Test 3: Security Check
1. Coba akses `/reset-password` langsung tanpa melalui OTP verification
2. Seharusnya redirect ke `/forgot-password` dengan error message
3. Ini memastikan user tidak bisa akses halaman reset tanpa verifikasi OTP

## File-file yang Dibuat/Diupdate

### File Baru:
1. `resources/views/Auth/reset-password.blade.php` - Halaman reset password

### File yang Diupdate:
1. `app/Http/Controllers/Auth/ForgotPasswordController.php`
   - Menambahkan method `showResetForm()` - Tampilkan halaman reset password
   - Menambahkan method `resetPassword()` - Proses reset password
   - Mengubah `verifyOTP()` - Redirect ke halaman reset password setelah OTP valid

2. `routes/web.php`
   - Menambahkan route GET `/reset-password` → `password.reset`
   - Menambahkan route POST `/reset-password` → `password.reset.submit`

## Fitur-fitur di Halaman Reset Password

1. **Password Strength Indicator**
   - Menampilkan bar warna untuk kekuatan password
   - Merah (weak), Kuning (medium), Hijau (strong)

2. **Toggle Password Visibility**
   - Icon mata untuk show/hide password
   - Tersedia untuk password dan konfirmasi password

3. **Real-time Validation**
   - Cek kekuatan password saat user mengetik
   - Alert jika password tidak memenuhi syarat

4. **Requirements Display**
   - Menampilkan syarat password di atas form
   - Minimal 8 karakter
   - Mengandung huruf dan angka
   - Password dan konfirmasi harus sama

## Database

Tabel yang digunakan:
- `users` - Menyimpan user dan password (di-hash dengan bcrypt)
- `password_otps` - Menyimpan OTP sementara (dihapus setelah verifikasi)

## Security Features

1. OTP expired setelah 5 menit
2. OTP dihapus setelah digunakan (tidak bisa dipakai lagi)
3. Password di-hash dengan bcrypt sebelum disimpan
4. Session-based security untuk prevent direct URL access
5. Validation di controller dan client-side

## Pesan Success/Error

### Success Messages:
- Setelah OTP valid: "OTP terverifikasi. Silakan buat password baru."
- Setelah password berhasil diubah: "Password berhasil diubah! Silakan login dengan password baru."

### Error Messages:
- OTP salah: "OTP salah"
- OTP expired: "OTP sudah kedaluwarsa"
- Password < 8 karakter: "Password minimal 8 karakter"
- Password tidak cocok: "Konfirmasi password tidak cocok"
- Akses reset password tanpa verifikasi: "Silakan mulai dari awal proses reset password"

## Next Steps (Opsional)

Jika ingin meningkatkan fitur:
1. Tambahkan rate limiting untuk prevent brute force
2. Tambahkan CAPTCHA di halaman forgot password
3. Tambahkan email notification setelah password berhasil diubah
4. Tambahkan password history (prevent reuse password lama)
5. Tambahkan 2FA (Two Factor Authentication)
