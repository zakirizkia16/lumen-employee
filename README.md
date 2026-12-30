# Employee Management — Lumen REST API

Proyek praktikum CRUD dengan Lumen 10, Guzzle, Blade, Bootstrap 5, dan DummyJSON. Tidak membutuhkan MySQL/XAMPP Apache; PHP dari XAMPP dan Composer cukup.

## Menjalankan di Windows (VS Code)

1. Ekstrak folder proyek, buka folder `lumen-employee` melalui VS Code.
2. Buka terminal PowerShell dan jalankan:

```powershell
php -v
composer --version
composer install
Copy-Item .env.example .env
php -S localhost:8000 -t public
```

PHP minimal 8.1; aktifkan ekstensi yang diperlukan Composer seperti mbstring dan openssl pada php.ini XAMPP. Jika PHP tidak dikenali, tambahkan C:\xampp\php ke PATH. Buka http://localhost:8000.

Login demo: username `admin`, password `admin123` (atur di .env). Login ini untuk praktikum lokal, bukan untuk produksi. Jangan unggah .env atau vendor.

## REST API yang digunakan

| Fitur | Method | Endpoint DummyJSON | Rute aplikasi |
|---|---|---|---|
| List | GET | /users?limit=0&select=id,firstName,lastName,email,age | GET /employees |
| Detail | GET | /users/{id} | GET /employees/{id} |
| Tambah | POST | /users/add | POST /employees |
| Edit | PUT | /users/{id} | POST /employees/{id}/update |
| Hapus | DELETE | /users/{id} | POST /employees/{id}/delete |

Form HTML menggunakan POST untuk mutasi, tetapi EmployeeApi memakai method REST API yang sesuai. Sumber: https://dummyjson.com/docs/users

**Batasan:** DummyJSON mensimulasikan POST, PUT, DELETE dan tidak menyimpan perubahan ke server. Setelah operasi remote berhasil, session menyimpan overlay agar list/detail mencerminkan perubahan. Karyawan yang baru ditambahkan memiliki ID session mulai dari 1000000; edit/delete/detail untuk data tersebut dilakukan terhadap overlay karena ID hasil POST simulasi tidak tersedia di API. Data kembali ke keadaan semula setelah logout/session berakhir. Tidak ada database permanen. Dummy REST API awal (https://dummy.restapiexample.com/) mengembalikan 503 saat diuji dari lingkungan pembuatan.

## Struktur
- `routes/web.php`: mapping route.
- `AuthController`: login dan logout, validasi token CSRF, regenerasi session ID.
- `Authenticate`: proteksi route.
- `EmployeeController`: validasi input dan koordinasi CRUD.
- `EmployeeApi`: request Guzzle dan overlay session.
- `resources/views`: Blade untuk login, list, form, detail, error.
- `public/style.css`: desain responsif.

## Checklist pengujian manual
1. Akses /employees sebelum login: harus redirect ke /login.
2. Coba login salah: harus muncul pesan error; login benar: daftar karyawan.
3. Klik View pada karyawan API asli: tampil detail.
4. Edit karyawan API asli, klik Save Edit: hasil edit terlihat di list/detail setelah refresh.
5. Delete karyawan API asli: Cancel tidak menghapus, OK menghapus dari list.
6. Tambah karyawan; Submit menampilkan ID lokal baru pada bagian atas daftar.
7. Edit dan hapus karyawan baru: overlay lokal diperbarui.
8. Masukkan email tidak valid atau usia di luar rentang: ditolak.
9. Logout, akses URL CRUD langsung: redirect ke login.
10. Login kembali: data simulasi kembali ke awal.

## GitHub
Buat repository kosong PUBLIC di akun GitHub (tanpa README awal, .gitignore, license). Jalankan di terminal pada folder proyek:

```powershell
git init
git add .
git commit -m "Implement employee CRUD REST API and authentication"
git branch -M main
git remote add origin https://github.com/USERNAME/lumen-employee.git
git push -u origin main
```

Ganti USERNAME dengan username GitHub. Pastikan repo public, jangan commit .env, vendor atau file berisi kredensial pribadi. Kumpulkan URL repo.

## Status
GET API DummyJSON dapat diakses dari lingkungan pembuatan. Runtime PHP dan Composer tidak tersedia di lingkungan tersebut, sehingga aplikasi ini belum diuji end-to-end. Jalankan checklist di komputer lokal sebelum pengumpulan.
