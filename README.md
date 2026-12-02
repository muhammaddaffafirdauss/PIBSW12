# Profil Personil + CRUD (PHP, MySQLi)

Tugas PIBS: aplikasi web profil personil responsif dan aplikasi administrasi data (CRUD) menggunakan HTML, CSS, JavaScript, PHP, dan MySQLi.

## Struktur file
| File | Fungsi |
|---|---|
| `database.sql` | Membuat database `profil_personil`, 7 tabel, dan data contoh |
| `koneksi.php` | Hanya berisi koneksi ke MySQL |
| `index.php` | Halaman profil (HTML5 semantik: header, nav, main/section, aside, footer), isi dari database |
| `style.css` | CSS responsif (smartphone, tablet portrait, tablet landscape, desktop) |
| `adminbiodata.php`, `adminpendidikan.php`, `adminpengalaman.php`, `adminkeahlian.php`, `adminpublikasi.php`, `adminhobi.php`, `adminkontak.php` | CRUD all-in-one tiap tabel |

Pemetaan blok layout ke database:
- Header: nama dari tabel `biodata`
- Nav: menu Biodata, Pendidikan, Pengalaman, Keahlian, Publikasi
- Section: isi sesuai menu (tabel `biodata`, `pendidikan`, `pengalaman`, `keahlian`, `publikasi`)
- Aside: tabel `hobi`
- Footer: tabel `kontak` (Twitter, FB, Instagram)

## Cara menjalankan (XAMPP)
1. Salin semua file ke `C:\xampp\htdocs\profil-personil\`.
2. Jalankan Apache dan MySQL di XAMPP.
3. Buka `http://localhost/phpmyadmin`, tab **Import**, pilih `database.sql`, klik **Go**.
4. Buka `http://localhost/profil-personil/index.php` (profil).
5. Buka `http://localhost/profil-personil/adminbiodata.php` dan admin lainnya (CRUD).
6. Jika user/password MySQL berbeda, ubah di `koneksi.php`.

## Sinkronisasi ke GitHub
```bash
git init
git add .
git commit -m "Aplikasi profil personil dan CRUD"
git branch -M main
git remote add origin https://github.com/<username>/<nama-repo>.git
git push -u origin main
```

