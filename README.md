<div align="center">

<img src="public/assets/img/city-skyline.svg" alt="TEMPATIN Illustration" width="140" />

<h3>TEMPATIN — Platform Pencarian, Booking &amp; Pengelolaan Kos Berbasis Web</h3>

[![Laravel](https://img.shields.io/badge/Laravel-12.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)](https://laravel.com)
[![PHP](https://img.shields.io/badge/PHP-8.2+-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://www.php.net)
[![Bootstrap](https://img.shields.io/badge/Bootstrap-Blade-7952B3?style=for-the-badge&logo=bootstrap&logoColor=white)](https://getbootstrap.com)
[![MySQL](https://img.shields.io/badge/MySQL-SQLite-4479A1?style=for-the-badge&logo=mysql&logoColor=white)](https://www.mysql.com)
[![Midtrans](https://img.shields.io/badge/Midtrans-DomPDF-003B5C?style=for-the-badge)](https://midtrans.com)

<p>
  <a href="#fitur-utama">Fitur Utama</a> •
  <a href="#alur-pengguna">Alur Pengguna</a> •
  <a href="#tech-stack--arsitektur">Tech Stack</a> •
  <a href="#cara-menjalankan">Cara Menjalankan</a> •
  <a href="#route-penting">Route Penting</a> •
  <a href="#dokumentasi">Dokumentasi</a>
</p>

</div>

---

## Tentang TEMPATIN

**TEMPATIN** adalah aplikasi web pencarian dan pengelolaan properti kos berbasis **Laravel 12** yang dirancang untuk tiga peran utama: **Pengunjung Umum**, **Pemilik Kos (Owner)**, dan **Penghuni / Member**.  
Dibangun dengan **Blade templating**, **Bootstrap**, serta pemisahan routing, controller, model, policy, dan request per area fungsi—dilengkapi dukungan **Laravel Socialite**, **Midtrans Payment**, dan **DomPDF** untuk pencetakan invoice/dokumen.

---

## Fitur Utama

<table>
  <tr>
    <td width="50%" valign="top">
      <h3>Publik &amp; Member (Pencari Kos)</h3>
      <ul>
        <li><b>Homepage &amp; Rekomendasi</b>: Tampilan beranda dengan daftar kos unggulan dan akses pencarian cepat.</li>
        <li><b>Pencarian &amp; Detail Kos Publik</b>: Halaman eksplorasi daftar kos (<code>/kos</code>) beserta informasi detail properti (<code>/kos/{slug}</code>).</li>
        <li><b>Autentikasi Multi-Peran</b>: Registrasi &amp; login terpisah untuk Member dan Owner (serta dukungan Socialite).</li>
        <li><b>Area Member</b>: Melihat kos, melakukan booking kamar, memantau invoice (PDF via DomPDF), mengelola profil, serta pusat notifikasi.</li>
      </ul>
    </td>
    <td width="50%" valign="top">
      <h3>Pemilik Kos (Owner Console)</h3>
      <ul>
        <li><b>Dashboard &amp; Statistik Owner</b>: Ringkasan performa properti dan analitik okupansi kos.</li>
        <li><b>Manajemen Daftar Kos</b>: Tambah, edit, dan hapus listing properti kos secara terstruktur (<code>/owner/kos</code>).</li>
        <li><b>Penilaian &amp; Ulasan</b>: Pemantauan ulasan penghuni atas properti yang dikelola.</li>
        <li><b>Notifikasi &amp; Transaksi</b>: Notifikasi booking masuk dan pemrosesan pembayaran terintegrasi.</li>
      </ul>
    </td>
  </tr>
</table>

---

## Alur Pengguna

```mermaid
flowchart LR
    A["Pengunjung Publik\nHomepage & Cari Kos (/kos)"] --> B["Detail Properti\n/kos/slug & Auth Member/Owner"]
    B --> C["Customer / Member\nBooking · Invoice · Profil"]
    B --> D["Owner Kos\nDashboard · CRUD Kos · Statistik"]
    C --> E["Notifikasi &amp; Pembayaran\nMidtrans &amp; DomPDF"]
    D --> E
```

---

## Tech Stack &amp; Arsitektur

| Lapisan | Teknologi |
| :--- | :--- |
| **Framework &amp; Bahasa** | Laravel `12.x` • PHP `^8.2` |
| **Frontend &amp; Templating** | Blade Templating • Bootstrap • FontAwesome • Owl Carousel |
| **Integrasi &amp; Paket** | `midtrans/midtrans-php` • `barryvdh/laravel-dompdf` (`^3.1`) • `laravel/socialite` (`^5.31`) |
| **Database** | MySQL / SQLite / PostgreSQL (sesuai `.env`) |
| **Testing &amp; Tooling** | PHPUnit `^11.0` • Laravel Pint • Composer |

<details>
<summary><b>Struktur Direktori Project</b></summary>

```text
TEMPATIN/
├── app/
│   ├── Http/Controllers/        # Controllers publik, auth, owner & member
│   ├── Http/Requests/           # FormRequest validasi input
│   ├── Models/ & Policies/      # Model domain & otorisasi
│   └── Providers/
├── config/ & database/          # Konfigurasi Laravel, migrasi & seeder
├── packages/midtrans-php/       # Paket integrasi Midtrans lokal
├── public/assets/               # Bootstrap, CSS, FontAwesome & gambar UI
├── resources/views/             # Template Blade terpisah sesuai area role
├── routes/                      # Pemisahan route berdasarkan role & fitur
├── tests/                       # Suite pengujian PHPUnit
├── DESIGN.md & composer.json
```

</details>

---

## Cara Menjalankan

```powershell
git clone https://github.com/briandicky09/TEMPATIN.git
cd TEMPATIN
composer install
cp .env.example .env
php artisan key:generate
```
1. Atur koneksi database pada `.env` (contoh MySQL: `DB_CONNECTION=mysql`, `DB_DATABASE=tempatin`, `DB_USERNAME=root`).
2. Jalankan migrasi dan server pengembangan:
```powershell
php artisan migrate
php artisan serve
```
Akses aplikasi di `http://localhost:8000`.

---

## Route Penting

```text
/                    /login               /register
/kos                 /kos/{slug}          /customer/kos
/member              /owner               /owner/kos           /owner/kos/create
```

---

## Dokumentasi

- [DESIGN.md](DESIGN.md) — Panduan desain antarmuka &amp; konsistensi layout TEMPATIN.
- Pengujian lokal dapat dijalankan melalui `php artisan test` atau `vendor/bin/phpunit`.

<div align="center">
  <br />
  <img src="public/assets/img/city-skyline.svg" alt="TEMPATIN Skyline" width="84" />
  <br />
  <sub>Built with Laravel 12 &amp; Bootstrap — TEMPATIN Pencarian &amp; Manajemen Kos</sub>
</div>
