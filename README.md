# Pustikom Tween UI

![WordPress](https://img.shields.io/badge/WordPress-6.0%2B-21759B?style=flat-square&logo=wordpress&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-7.4%2B-777BB4?style=flat-square&logo=php&logoColor=white)
![GSAP](https://img.shields.io/badge/GSAP-3.12.7-88CE02?style=flat-square&logo=greensock&logoColor=white)
![License](https://img.shields.io/badge/License-GPLv2%2B-blue?style=flat-square)
[![GitHub Release](https://img.shields.io/github/v/release/abbyar/pustikom-tween-ui?style=flat-square)](https://github.com/abbyar/pustikom-tween-ui/releases)

Tema WordPress kinetik modern untuk **PUSTIKOM (Pusat Teknologi Informasi dan Komunikasi) UIN Siber Syekh Nurjati Cirebon** yang dibangun dengan komponen dan blok animasi **GSAP 3** dari Tween UI, dukungan penuh **Dark/Light Mode**, **Elementor**, **Block Editor**, serta **auto-updater bawaan via GitHub Releases**.

![Preview Pustikom Tween UI](./screenshot.jpg)

---

## Fitur Utama

### Animasi & Komponen Kinetik (GSAP 3)
Menggunakan **GSAP 3 Core**, **ScrollTrigger**, dan **MotionPathPlugin** dengan dukungan penuh `prefers-reduced-motion`:
- **Loader Line Fold** — Preloader pembuka yang dapat dikustomisasi
- **Navbar Gooey Bloom & Pill Glide** — Navigasi modern dengan transisi halus
- **Hero Shutter Slider & Morphing Text** — Tampilan hero dinamis dengan teks berubah otomatis
- **Integration Hub** — Hub layanan interaktif di beranda ("Bentuk Layanan Kami")
- **Sliding Tabs & Card Spotlight Grid** — Tab geser dan kartu dengan efek sorotan
- **Blog Hover Expand** — Kartu artikel/berita dengan efek ekspansi saat hover
- **Team Scatter Focus + 3D Flip Card** — Galeri personel interaktif dengan kartu bolak-balik 3D
- **FAQ Accordion & CTA Starfall** — Akordeon pertanyaan umum dan bagian ajakan bertindak beranimasi
- **Theme Toggle Reveal** — Pergantian mode gelap/terang tanpa *flash of unstyled content* (default: *Dark Studio*)

### Fitur WordPress & Manajemen Konten
- **Custom Post Types (CPT) Bawaan:**
  - `tim_pustikom` (**Tim PUSTIKOM**) — Pengelolaan data personel (jabatan, divisi, bio belakang kartu, email, telepon, Instagram, LinkedIn, tautan profil, dan foto).
  - `layanan_pustikom` (**Layanan Hub**) — Pengelolaan daftar layanan di Integration Hub beranda (deskripsi singkat, URL tujuan, 11 pilihan ikon, dan opsi buka tab baru).
- **One-Click Auto-Setup (`after_switch_theme`):** Secara otomatis dan aman (*idempotent*) mengisi data awal 10 personel Tim PUSTIKOM dan 6 item Layanan Hub jika CPT masih kosong, serta menyesuaikan template halaman `/tim-pustikom/`.
- **Dukungan Elementor & Block Editor:** Mendukung Elementor Pro Theme Builder (`register_all_core_location`), `theme.json`, `align-wide`, `wp-block-styles`, dan `editor-styles`.
- **Auto-Updater GitHub Releases:** Terintegrasi langsung dengan **Appearance → Themes** dan **Dashboard → Updates** di WordPress.

---

## Persyaratan Sistem

- **WordPress:** 6.0 atau lebih baru (diuji hingga 7.1)
- **PHP:** 7.4 atau lebih baru
- **Koneksi CDN (Frontend):** Memuat Google Fonts (`Outfit` & `JetBrains Mono`) dan GSAP `3.12.7` melalui jsDelivr.

---

## Instalasi

### Opsi 1: Melalui GitHub Releases (Disarankan untuk Produksi)
1. Unduh berkas `pustikom-tween-ui.zip` dari halaman [Releases](https://github.com/abbyar/pustikom-tween-ui/releases/latest).
2. Masuk ke Dashboard WordPress → **Appearance → Themes → Add New → Upload Theme**.
3. Unggah `pustikom-tween-ui.zip`, klik **Install Now**, lalu **Activate**.

### Opsi 2: Melalui Git Clone (Untuk Pengembangan)
```bash
cd wp-content/themes
git clone https://github.com/abbyar/pustikom-tween-ui.git
```
Aktifkan tema melalui **Appearance → Themes** di Dashboard WordPress.

---

## Konfigurasi & Kustomisasi

### 1. WordPress Customizer
Buka **Appearance → Customize → Pengaturan PUSTIKOM Tween Studio** untuk mengatur:
- **Logo & Mode Terang** — Unggah logo khusus mode terang dan pengaturan identitas visual.
- **Tata Letak & Lebar Tema** — Pengaturan lebar kontainer, sinkronisasi lebar navbar, dan jumlah artikel per halaman arsip (kelipatan 3: `6`, `9`, `12`, `15`, `18`).
- **Warna Aksen Tema** — Preset warna aksen dinamis untuk mode gelap dan mode terang.
- **Hero & Morphing Text** — Konten utama hero dan daftar teks morphing.
- **Kontak & Helpdesk** — Informasi kontak dan tautan layanan bantuan PUSTIKOM.
- **Preloader (Loader Line Fold)** — Pengaturan tampilan dan perilaku preloader.
- **Update Tema (GitHub)** — Konfigurasi repositori GitHub dan opsional token akses.

### 2. Lokasi Menu & Widget
- **Menu Navigasi:**
  - `primary` — Menu Utama (Navbar Pill Glide)
  - `footer_portal` — Footer — Portal Layanan
  - `footer_links` — Footer — Tautan Cepat
- **Sidebar / Widget Area:**
  - `sidebar-1` — Sidebar Berita & Artikel

### 3. Page Templates
Tema ini menyediakan beberapa template halaman siap pakai:
- **Full Width / Canvas (Elementor & Block Editor)** (`page-templates/template-fullwidth.php`)
- **Profil PUSTIKOM (Tween Studio)** (`page-templates/template-profil.php`)
- **Katalog Layanan IT (Tween Studio)** (`page-templates/template-layanan.php`)
- **Kontak & Helpdesk (Tween Studio)** (`page-templates/template-kontak.php`)
- **Halaman Tim Otomatis:** `page-tim-pustikom.php` dan `page-tim-ptipd.php`

---

## Update Otomatis & Rilis (CI/CD)

### Konfigurasi Auto-Updater
Secara default, tema memeriksa rilis terbaru dari repositori `abbyar/pustikom-tween-ui` (di-cache selama 6 jam). Anda juga dapat menimpanya melalui Customizer atau konstanta di `wp-config.php`:

```php
define( 'PKTWEEN_GITHUB_REPO', 'abbyar/pustikom-tween-ui' );
// Opsional: hanya diperlukan jika repositori bersifat private
define( 'PKTWEEN_GITHUB_TOKEN', 'ghp_xxxxxxxxxxxx' );
```

### Membuat Rilis Baru
Repositori ini dilengkapi GitHub Actions workflow ([`.github/workflows/release.yml`](./.github/workflows/release.yml)) yang otomatis memaketkan `pustikom-tween-ui.zip` dan membuat GitHub Release setiap kali tag `v*` di-push:

```bash
# 1. Perbarui versi di style.css dan PKTWEEN_VERSION di functions.php
# 2. Commit perubahan, lalu buat dan push tag versi
git tag v1.0.20
git push origin v1.0.20
```

---

## Struktur Direktori

```text
pustikom-tween-ui/
├── .github/workflows/
│   └── release.yml            # CI/CD build pustikom-tween-ui.zip & GitHub Release
├── assets/
│   ├── css/tween-ui.css       # Stylesheet utama (Dark/Light tokens & komponen)
│   └── js/tween-ui.js         # Inisialisasi animasi GSAP 3 & interaksi UI
├── inc/
│   ├── auto-setup.php         # Seeding awal CPT saat aktivasi tema
│   ├── customizer.php         # Panel & kontrol WordPress Customizer
│   ├── services-cpt.php       # CPT Layanan Hub (layanan_pustikom)
│   ├── team-cpt.php           # CPT Tim PUSTIKOM (tim_pustikom)
│   ├── template-tags.php      # Helper template & markup
│   └── theme-updater.php      # Integrasi auto-update via GitHub Releases
├── page-templates/
│   ├── template-fullwidth.php
│   ├── template-kontak.php
│   ├── template-layanan.php
│   └── template-profil.php
├── template-parts/
│   ├── content-card.php
│   └── team-scatter.php
├── front-page.php             # Template beranda utama
├── functions.php              # Setup tema, enqueue aset, & integrasi Elementor
├── style.css                  # Metadata tema WordPress
└── theme.json                 # Konfigurasi Block Editor
```

---

## Lisensi

Tema ini dirilis di bawah lisensi **GNU General Public License v2 or later** ([GPL-2.0-or-later](https://www.gnu.org/licenses/gpl-2.0.html)).

Dikembangkan oleh **PUSTIKOM UIN Siber Syekh Nurjati Cirebon** — [https://pustikom.uinssc.ac.id](https://pustikom.uinssc.ac.id).
