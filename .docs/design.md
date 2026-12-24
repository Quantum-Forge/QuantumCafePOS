# Design System — # GAICHA BUSINESS MANAGEMENT SYSTEM

> Baca file ini sebelum membuat atau mengubah UI apa pun. Semua warna, font, radius, dan spacing WAJIB lewat token di bawah. Jangan menulis hex atau ukuran acak di komponen.

## 1. Gaya: Corporate

Rapi, padat informasi, terpercaya. Cocok untuk dashboard dan tool bisnis.

- Mode tema: **Light** (default UI bisnis). Jika mode gelap starter masih aktif, token harus tetap kontras.
- Font heading: **IBM Plex Sans**, font body: **IBM Plex Sans** (Google Fonts)
- Radius dasar: **6px**
- Prioritas UX dari PRD: kasir cepat, angka keuangan jelas, inventaris mudah dipantau, filter laporan mudah, tabel mudah dibaca, navigasi intuitif, responsif di ponsel dan tablet.
- Jangan korbankan kemudahan pakai demi dekorasi.

## 2. Warna

| Token | Hex | Dipakai untuk |
|---|---|---|
| `primary` | `#1D4ED8` | CTA utama, state aktif, fokus, link penting |
| `secondary` | `#0F766E` | Aksen pendukung, badge, highlight sekunder |
| `neutral` | `#64748B` | Teks, border, background permukaan, ikon |
| `background` (light) | `#F8FAFC` | Latar halaman |
| `success` | `#16A34A` | Berhasil, status aktif |
| `warning` | `#D97706` | Peringatan |
| `danger` | `#DC2626` | Error, aksi hapus |

### Skala shade (50 paling terang, 950 paling gelap; 500 = warna dasar)

| Token | 50 | 100 | 200 | 300 | 400 | 500 | 600 | 700 | 800 | 900 | 950 |
|---|---|---|---|---|---|---|---|---|---|---|---|
| `primary` | `#F3F7FE` | `#E7EEFD` | `#C3D5FA` | `#A0BCF5` | `#5D88E8` | `#1D4ED8` | `#153DAE` | `#0E2D85` | `#071E5F` | `#030F3B` | `#01041B` |
| `secondary` | `#F4F8F7` | `#E9F1F0` | `#C8DCD9` | `#A7C7C2` | `#659E97` | `#0F766E` | `#0A5E57` | `#054741` | `#03312D` | `#011C19` | `#000908` |
| `neutral` | `#F7F8F9` | `#EEF0F3` | `#D6DBE1` | `#BEC5CF` | `#909CAD` | `#64748B` | `#4F5C6F` | `#3B4554` | `#28303A` | `#161B23` | `#07090D` |

### Kontras (WCAG)

- Teks di atas `primary`: pakai `#FFFFFF` (rasio 6.7:1).
- Teks utama mode light: `neutral-900` `#161B23` di atas `#F8FAFC` (rasio 16.5:1).
- Minimal 4.5:1 untuk teks biasa, 3:1 untuk teks besar dan ikon. Cek ulang kalau mengganti warna.

## 3. Tipografi

| Peran | Font | Ukuran / line-height | Weight |
|---|---|---|---|
| Display | IBM Plex Sans | 48px / 56px | 700 |
| H1 | IBM Plex Sans | 36px / 44px | 700 |
| H2 | IBM Plex Sans | 28px / 36px | 600 |
| H3 | IBM Plex Sans | 22px / 30px | 600 |
| Body | IBM Plex Sans | 16px / 24px | 400 |
| Small | IBM Plex Sans | 14px / 20px | 400 |
| Label | IBM Plex Sans | 14px / 20px | 500 |

Di mobile, turunkan Display ke 36px dan H1 ke 30px.

## 4. Spacing, radius, elevasi

- Spacing kelipatan 4px: 4, 8, 12, 16, 24, 32, 48, 64.
- Radius: `6px` untuk tombol, input, kartu; `9999px` untuk badge/avatar.
- Elevasi: maksimal 2 level shadow (kartu, lalu modal/dropdown). Utamakan border `neutral-200` daripada shadow.
- Lebar konten laporan/pengaturan maksimal 1200px; area baca teks panjang maksimal 70 karakter per baris.
- Halaman POS memakai lebar penuh area kerja. Jangan kunci POS ke 1200px.

## 5. Komponen

- **Button primary**: bg `primary-500`, teks `#FFFFFF`, hover `primary-600`, tinggi 40px (mobile 44px), padding x 16px.
- **Button secondary**: bg `neutral-100`, teks `neutral-900`, hover `neutral-200`.
- **Button outline**: border 1px `primary-500`, teks `primary-600`, bg transparan.
- **Button destructive**: bg `danger`, teks putih. Wajib ada konfirmasi untuk aksi hapus.
- **Input**: tinggi 40px, border `neutral-300`, fokus ring 2px `primary-500`, label di atas field, pesan error `danger` di bawah field.
- **Card**: bg putih, border `neutral-200`, padding 16–24px. Mode gelap jika dipakai: bg `neutral-900`, border `neutral-800`.
- **Navigasi**: item aktif pakai `primary-500` (ikon/teks atau pill bg `primary-50`), item lain `neutral-500`.
- **State wajib**: setiap komponen interaktif punya hover, focus-visible, disabled, dan loading. Setiap list punya empty state.

## 6. Do & Don't

- Tabel dan form adalah komponen utama: rapikan kolom, rata kanan untuk angka, header tabel sticky.
- Density sedang: padding sel 8–12px, jangan terlalu longgar seperti landing page.
- Pakai satu set ikon saja (mis. Lucide), ukuran 16/20/24px. Jangan pakai emoji sebagai ikon.
- Jangan pakai gradient ungu-biru generik atau glassmorphism kecuali diminta.
- Jangan menambah warna baru di luar token. Butuh variasi? Ambil dari skala shade.
- Semua elemen interaktif bisa diakses keyboard dan punya focus ring yang terlihat.

## 7. Token siap pakai

Tailwind CSS v4: taruh di CSS utama, lalu kelas seperti `bg-primary-500`, `text-neutral-900`, `font-heading`, `rounded-base` langsung tersedia. Tanpa Tailwind: ganti `@theme` menjadi `:root` dan pakai `var(--color-primary-500)`.

```css
@theme {
  --color-primary-50: #F3F7FE;
  --color-primary-100: #E7EEFD;
  --color-primary-200: #C3D5FA;
  --color-primary-300: #A0BCF5;
  --color-primary-400: #5D88E8;
  --color-primary-500: #1D4ED8;
  --color-primary-600: #153DAE;
  --color-primary-700: #0E2D85;
  --color-primary-800: #071E5F;
  --color-primary-900: #030F3B;
  --color-primary-950: #01041B;
  --color-secondary-50: #F4F8F7;
  --color-secondary-100: #E9F1F0;
  --color-secondary-200: #C8DCD9;
  --color-secondary-300: #A7C7C2;
  --color-secondary-400: #659E97;
  --color-secondary-500: #0F766E;
  --color-secondary-600: #0A5E57;
  --color-secondary-700: #054741;
  --color-secondary-800: #03312D;
  --color-secondary-900: #011C19;
  --color-secondary-950: #000908;
  --color-neutral-50: #F7F8F9;
  --color-neutral-100: #EEF0F3;
  --color-neutral-200: #D6DBE1;
  --color-neutral-300: #BEC5CF;
  --color-neutral-400: #909CAD;
  --color-neutral-500: #64748B;
  --color-neutral-600: #4F5C6F;
  --color-neutral-700: #3B4554;
  --color-neutral-800: #28303A;
  --color-neutral-900: #161B23;
  --color-neutral-950: #07090D;
  --color-background: #F8FAFC;
  --color-on-primary: #FFFFFF;
  --color-success: #16A34A;
  --color-warning: #D97706;
  --color-danger: #DC2626;
  --radius-base: 6px;
  --font-heading: "IBM Plex Sans", sans-serif;
  --font-sans: "IBM Plex Sans", sans-serif;
}
```

Tailwind v3 atau framework lain: petakan nama token yang sama di config tema.

## 8. Navigasi

Sembilan menu utama, urutan tetap:

1. Dashboard
2. POS
3. Produk dan Resep
4. Inventaris
5. Alokasi Anggaran
6. Keuangan
7. Analitik
8. Laporan dan Ekspor
9. Pengaturan

Kasir hanya melihat POS, plus tautan profil. Pemilik melihat semua menu. Item aktif memakai `primary-500`. Ikon Lucide 16/20/24px. Setelah login, kasir masuk POS; pemilik masuk Dashboard.

Di ponsel, navigasi jadi drawer. Target sentuh minimal 44px.

## 9. POS kasir

Layar kasir dioptimalkan untuk tablet dan desktop, tetap bisa dipakai di ponsel.

- Kiri/atas: cari nama atau kategori, grid produk aktif (nama, harga, gambar jika ada).
- Kanan/bawah: keranjang, qty, diskon, metode bayar Tunai / QRIS / Transfer Bank, total diterima, tombol selesaikan.
- Satu transaksi selesai menampilkan struk. Ada akses ke riwayat penjualan.
- Tombol utama tinggi 44px di mobile. Aksi selesai tidak boleh dobel-submit: tombol loading lalu disabled sampai respons datang.
- Qty memakai stepper besar. Diskon terlihat sebagai potongan, total diterima tetap angka paling menonjol.
- Error stok atau validasi tampil di dekat aksi, warna `danger`, bukan hanya toast.

## 10. Angka, kartu, dan status

- Semua uang: format Rupiah, rata kanan di tabel, `font-variant-numeric: tabular-nums`.
- Kartu keuangan: label, nilai saat ini, konteks historis singkat.
- Tiga kartu anggaran terpisah: Marketing, Biaya Lain, Biaya Tetap. Masing-masing punya pengganti mode **Terkumpul / Terpakai / Saldo**.
- Saldo negatif: teks dan angka `danger`, plus peringatan visual di kartu. Jangan samarkan minus.
- Stok menipis: badge `warning`. Stok habis atau penjualan ditolak: `danger`.
- Estimasi sisa margin dan laba operasional aktual ditampilkan sebagai dua angka berbeda, dengan label yang tidak tertukar.

## 11. Filter, tabel, grafik

- Filter periode di laporan: hari ini, kemarin, minggu ini, bulan ini, bulan lalu, tahun ini, tahun lalu, rentang kustom, sepanjang waktu.
- Filter yang sama dipakai di penjualan, alokasi, HPP, laba, inventaris, dan peringkat produk.
- Tabel: header sticky, angka rata kanan, empty state, loading skeleton.
- Grafik hanya jika membantu tren penjualan, pendapatan, alokasi vs pengeluaran marketing, performa produk, beban operasional, profitabilitas. Jika tabel lebih jelas, pakai tabel.

## 12. Inventaris dan form padat

- Ringkasan stok: nama bahan, stok saat ini, satuan, status menipis.
- Form pembelian, waste, penyesuaian, dan opname: label di atas field, alasan wajib untuk waste/penyesuaian/selisih opname.
- Jangan samakan selisih opname dengan waste di UI. Tampilkan kolom penjelasan terpisah.
