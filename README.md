# CampusInfo - Database Engineering dengan Laravel

Implementasi studi kasus akademik Laravel 12 untuk materi Database Engineering. Skema berisi
tujuh tabel akademik dan menggunakan tabel `users` bawaan Laravel untuk autentikasi.

## Relasi dan aturan integritas

```text
program_studis 1---* mahasiswas 1---* krs 1---* krs_details *---1 kelas_kuliahs
dosens 0..1---* kelas_kuliahs *---1 mata_kuliahs
```

- `program_studis` memiliki banyak `mahasiswas`; prodi yang masih dipakai mahasiswa tidak dapat dihapus.
- `mahasiswas` memiliki banyak KRS dan hanya boleh memiliki satu KRS per tahun akademik/semester.
- `mata_kuliahs` dan `dosens` menjadi master untuk `kelas_kuliahs`; kelas membatasi penghapusan mata kuliah, sedangkan penghapusan dosen mengosongkan `dosen_id`.
- `krs` adalah header pengambilan kelas. `krs_details` menyimpan kelas yang diambil; penghapusan KRS menghapus detailnya, dan kelas yang masih dipakai tidak dapat dihapus.
- Unique constraint pada kode/NIM/email, periode kelas, periode KRS, dan pasangan KRS-kelas menjaga data tetap konsisten.
- Index gabungan `mahasiswas(program_studi_id, angkatan)` melayani daftar mahasiswa berdasarkan prodi dan angkatan; `kelas_kuliahs(tahun_akademik, semester)` melayani daftar penawaran per periode. Unique index periode KRS juga mendukung pencarian KRS mahasiswa per semester.

## Menyiapkan aplikasi

Jalankan migration dan data contoh:

```bash
php artisan migrate
php artisan db:seed
```

Seeder membuat minimal tiga program studi, tiga dosen, tiga mata kuliah, 50 mahasiswa, enam kelas, dan satu KRS berisi tiga detail. Untuk mengulang data dari kondisi kosong gunakan `php artisan migrate:fresh --seed`; perintah `migrate:fresh` menghapus semua tabel dan data.

## Transaksi dan eager loading

`App\Services\KrsService` membuat header KRS beserta seluruh detail di dalam satu `DB::transaction()`.
Service mengembalikan relasi mahasiswa/prodi, kelas/mata kuliah, dan dosen dengan eager loading untuk
menghindari query N+1:

```php
Krs::with([
    'mahasiswa.programStudi',
    'details.kelasKuliah.mataKuliah',
    'details.kelasKuliah.dosen',
])->findOrFail($id);
```

## Pengujian

```bash
php artisan test --filter=AcademicDatabaseTest
```

Pengujian memakai SQLite in-memory, memeriksa relasi dan aturan penghapusan, memverifikasi seeder,
serta membuktikan header dan detail KRS ikut rollback jika salah satu detail gagal disimpan.

## Advanced Eloquent ORM

Dashboard Academic Query Center sekarang menggunakan data riil:

- Daftar mahasiswa mendukung pencarian, filter prodi/angkatan/status, sorting whitelist, eager loading prodi, dan pagination.
- Detail mahasiswa memuat prodi serta riwayat KRS dan detail kelas melalui nested eager loading.
- Halaman kelas mendukung filter periode/pencarian dan menampilkan jumlah peserta melalui `withCount`.
- Report mahasiswa per prodi dan angkatan menggunakan Query Builder untuk agregasi lintas tabel.
- Model mahasiswa memiliki scope reusable (`aktif`, `angkatan`, `programStudi`, `search`), accessor/mutator nama/email/identitas, dan cast boolean.
- Penggunaan `preventLazyLoading` di development membantu menemukan akses relasi yang belum dimuat.

Gunakan pagination atau chunk untuk dataset besar. Query Builder dipakai untuk laporan agregat lintas tabel,
sedangkan Eloquent dipakai untuk query domain dan pemuatan relasi.

## Praktikum Authentication & Authorization

Modul praktikum tersedia melalui halaman `/login` atau menu **Praktikum Auth**.

Akunku demonstrasi yang dibuat oleh `PraktikumAuthSeeder`:

- Administrator: `admin@example.test` / `password`
- Staff Akademik: `staff@example.test` / `password`
- Mahasiswa: `user@example.test` / `password`

Fitur yang diterapkan:

- Login dengan `Auth::attempt`, remember-me, regenerasi session, dan logout POST dengan CSRF.
- Middleware `auth`, `guest`, dan middleware role `role:admin,staff`.
- Gate untuk dashboard pengguna dan laporan.
- Policy pengumuman untuk aturan create, update, delete, dan ownership Staff.
- Permission role-permission berbasis tabel `roles`, `permissions`, dan `permission_role`.
- Menu yang mengikuti authorization serta proteksi server-side pada route dan controller.
- Rate limiting lima percobaan login per menit berdasarkan email dan alamat IP.

Pengujian modul:

```bash
php artisan db:seed --class=PraktikumAuthSeeder
php artisan test --filter=PraktikumAuthTest
```

## Database Relationship

- Mahasiswa memiliki satu `ProfilMahasiswa` melalui relasi `hasOne`; penghapusan mahasiswa
  menghapus profil dengan `cascadeOnDelete`.
- Mahasiswa memiliki satu Program Studi melalui `belongsTo`; Program Studi memiliki banyak
  mahasiswa melalui `hasMany`. Program studi yang masih digunakan tidak dapat dihapus.
- Mahasiswa dan Mata Kuliah terhubung melalui pivot `krs_pivot` dengan atribut
  `tahun_akademik`, `semester`, dan `status`. Composite unique mencegah duplikasi pasangan
  mahasiswa-mata-kuliah-periode.
- CRUD mahasiswa menggunakan transaction untuk memperbarui mahasiswa, profil, dan pivot secara
  bersamaan; update pivot menggunakan `sync`, sedangkan penghapusan mahasiswa melepas seluruh
  KRS dan mengandalkan cascade pada profil/pivot.
- Halaman detail memuat seluruh relasi dengan eager loading. Daftar mahasiswa mendukung filter
  berdasarkan mata kuliah melalui `whereHas`.

## Authentication & Authorization

Praktikum login multi-role tersedia pada `/login` dan dashboard pada
`/praktikum/auth`.

Akun development:

- Admin: `admin@example.test` / `password`
- Staff: `staff@example.test` / `password`
- Mahasiswa: `user@example.test` / `password`

Implementasi mencakup `Auth::attempt`, regenerate session, logout POST dengan CSRF,
middleware role, Gate dashboard/report, permission role dari database, dan
`PostPolicy` untuk ownership serta hak hapus admin. Login dibatasi lima percobaan
per menit untuk kombinasi email dan alamat IP.
