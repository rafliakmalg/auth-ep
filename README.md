# auth-ep

Service autentikasi: login, users, roles, permissions (RBAC), dan penerbit JWT RS256. Laravel 13, PHP 8.3+, PostgreSQL (ekstensi `pdo_pgsql`).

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

`php artisan db:seed` membuat izin `permission`, `role`, `user`; role `admin` dan `user`; serta akun `admin`.

Data khusus project ditaruh di `database/seeders/ProjectSeeder.php` (kosong di base). Ia berjalan setelah izin dasar dan sebelum role, sehingga `admin` otomatis mendapat izin project.

Kata sandi akun contoh: `admin123`. Jangan dipakai di production. Seeder role menimpa izin role `admin` setiap kali dijalankan.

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

Repo ini adalah base. Tiap project punya repo turunan sendiri, dengan database dan key sendiri. Buat repo kosong, lalu:

```bash
git clone https://github.com/rafliakmalg/auth-ep nama-auth
cd nama-auth
git remote rename origin upstream
git remote add origin <url-repo-project>
git push -u origin main
```

Mengambil pembaruan base:

```bash
git fetch upstream
git merge upstream/main
```

Supaya merge tidak konflik, di repo turunan tambahkan file baru dan ubah hanya `ProjectSeeder.php`. Fitur khusus project jangan masuk ke base.

Backend project hanya diberi **public key** dan memverifikasi token secara lokal. Frontend login ke service auth, lalu mengirim token ke backend.

Klaim token: `sub`, `name`, `roles`, `permissions`, `iat`, `exp`.

Untuk backend Laravel, salin `app/Support/Jwt.php` (cukup bagian `decode`), `config/jwt.php`, blok `Auth::viaRequest` dan `Gate::before` dari `app/Providers/AppServiceProvider.php`, serta guard `api` dari `config/auth.php`. Pasang `firebase/php-jwt`.

## Batasan

- Umur token 1 jam (`JWT_TTL`). Belum ada refresh token.
- Logout tidak mencabut token; token berlaku sampai kedaluwarsa.
- Perubahan izin berlaku pada token berikutnya.

## Tes

Butuh database PostgreSQL `auth_ep_testing`.

```bash
composer test
```
