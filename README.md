# auth-ep

Service autentikasi: login, users, roles, permissions (RBAC), dan penerbit JWT RS256. Laravel 13, PHP 8.3+, MySQL.

## Menjalankan di lokal

```bash
composer install
cp .env.example .env
php artisan key:generate
```

Buat pasangan key JWT. Default-nya di folder `../keys` (di luar repo):

```bash
mkdir -p ../keys
openssl genrsa -out ../keys/jwt-private.pem 2048
openssl rsa -in ../keys/jwt-private.pem -pubout -out ../keys/jwt-public.pem
```

Buat database `auth_ep`, sesuaikan `DB_*` di `.env`, lalu:

```bash
php artisan migrate --seed
php artisan serve --port=8001
```

## Seeder

| Perintah | Isi |
|---|---|
| `php artisan db:seed` | Umum: izin `permission`, `role`, `user`; role `admin` dan `user`; akun `admin` |
| `php artisan db:seed --class=SunProjectSeeder` | Sun Logistic: izin gudang; role `admin`, `supervisor`, `operator`; akun dengan nama yang sama |

Kata sandi akun contoh: `admin123`. Jangan dipakai di production.

Pilih salah satu seeder per database. Seeder role menimpa izin role bawaan setiap kali dijalankan.

## Endpoint

Semua berawalan `/api`. Selain login, wajib header `Authorization: Bearer <token>`.

| Method | Path | Izin |
|---|---|---|
| POST | `/auth/login` (`username`, `password`; maks. 5x per menit) | tanpa token |
| POST | `/auth/logout` | login |
| GET | `/auth/me` | login |
| GET | `/permissions` | `permission.read` |
| GET, POST, PUT, DELETE | `/roles` | `role.*` |
| GET, POST, PUT, DELETE | `/users` | `user.*` |

Token ada di `data.token` pada respons login.

## Memakai di project baru

1. Jalankan satu `auth-ep` untuk project itu, dengan database dan key sendiri.
2. Tambahkan izin project di `database/seeders/PermissionSeeder.php` (format `resource.action`).
3. Beri backend project **hanya public key**. Verifikasi token dilakukan lokal, tanpa memanggil `auth-ep`.
4. Frontend login ke `auth-ep`, lalu mengirim token ke backend.

Klaim token: `sub`, `name`, `roles`, `permissions`, `iat`, `exp`.

Untuk backend Laravel, salin `app/Support/Jwt.php` (cukup bagian `decode`), `config/jwt.php`, blok `Auth::viaRequest` dan `Gate::before` dari `app/Providers/AppServiceProvider.php`, serta guard `api` dari `config/auth.php`. Pasang `firebase/php-jwt`.

## Batasan

- Umur token 1 jam (`JWT_TTL`). Belum ada refresh token.
- Logout tidak mencabut token; token berlaku sampai kedaluwarsa.
- Perubahan izin berlaku pada token berikutnya.

## Tes

Butuh database MySQL `auth_ep_testing`.

```bash
composer test
```
