# Panduan Arsitektur & Aturan Teknis: GAICHA Business Management System

Dokumen ini menerjemahkan `.docs/PRD.md` menjadi rencana implementasi. Jika ada perbedaan, PRD yang menang.

## 1. Proyek saat ini

Codebase masih Laravel Vue Starter Kit. Belum ada modul bisnis GAICHA.

Yang sudah ada:

- Auth: Laravel Fortify (login, registrasi publik, reset password, verifikasi email, 2FA, passkey)
- UI: Inertia.js + Vue 3 + Tailwind CSS v4 + komponen shadcn-vue + Lucide
- Halaman: Welcome, Dashboard placeholder, Settings (profil, keamanan, tampilan)
- Tabel: `users`, `password_reset_tokens`, `sessions`, `cache`, `jobs`, kolom 2FA, `passkeys`
- Tes: Pest
- Default lokal: `DB_CONNECTION=sqlite`, `APP_TIMEZONE=UTC`, `APP_LOCALE=en`

Yang belum ada: role, produk, resep, POS, inventaris, alokasi, keuangan, analitik, ekspor.

## 2. Tech stack

| Lapisan | Pilihan | Catatan |
| --- | --- | --- |
| Framework | Laravel 13 | Tetap di starter kit yang ada |
| UI | Inertia.js + Vue 3 | Jangan ganti ke Blade penuh atau SPA terpisah |
| CSS | Tailwind CSS v4 | Token di `.docs/design.md` |
| Auth | Laravel Fortify | Tambah role; matikan registrasi publik |
| Database produksi | MySQL | Keputusan deploy VPS |
| Database lokal/tes | SQLite boleh | Jangan andalkan perilaku SQLite yang tidak ada di MySQL |
| Deploy | VPS | Backup database wajib |
| Antrian | `QUEUE_CONNECTION=database` | Cukup untuk ekspor berat nanti |
| File | disk `local` / `public` | Gambar produk, struk pembelian |

Pola: monolit fullstack. Controller tipis. Validasi di Form Request. Logika bisnis di Action/Service. Query laporan di class terpisah jika controller mulai gemuk. Ikuti struktur folder Laravel yang sudah ada.

Jangan bangun asisten AI di dalam aplikasi. Jangan buka data bisnis lewat endpoint publik. Siapkan batas modul agar API read-only aman bisa ditambah di fase berikutnya.

## 3. Keputusan spesifikasi

- Pengguna: **Pemilik** dan **Kasir**.
- Aksi inti kasir: jualan dan lihat stok yang relevan di POS.
- QRIS dan Transfer Bank: dicatat manual. Tidak ada payment gateway di versi ini.
- Satu outlet dulu. Semua tabel bisnis wajib punya `outlet_id`.
- Mata uang: IDR, bilangan bulat rupiah. Jangan pakai float.
- Jumlah bahan: desimal, presisi cukup untuk ml/gram.
- Zona waktu bisnis: `Asia/Jakarta`. Semua batas hari/minggu/bulan laporan memakai zona ini.
- Locale UI: Indonesia. Format Rupiah jelas, contoh `Rp15.000`.
- Pengaturan alokasi default (bisa diubah pemilik tanpa ubah kode): marketing 15%, biaya lain 5%, biaya tetap Rp1.760 per cup.

## 4. Peran dan akses

Registrasi publik dimatikan. Akun dibuat oleh pemilik.

| Modul | Kasir | Pemilik |
| --- | --- | --- |
| POS, struk, riwayat penjualan | ya | ya |
| Void/refund | tidak | ya |
| Produk & resep | lihat | kelola |
| Inventaris, pembelian, waste, opname | catat waste & lihat stok | kelola penuh |
| Alokasi anggaran & pengeluaran | tidak | ya |
| Keuangan, modal, prive, transfer akun | tidak | ya |
| Dashboard bisnis, analitik, laporan, ekspor | tidak | ya |
| Pengaturan bisnis & user | tidak | ya |
| Pengaturan profil sendiri | ya | ya |

Kasir yang login masuk ke POS. Pemilik yang login masuk ke Dashboard hari ini.

## 5. Arsitektur data

Setiap tabel bisnis memakai `id`, `outlet_id`, `created_at`, `updated_at`. Transaksi selesai tidak dihapus. Koreksi lewat void/refund atau jurnal pembalik yang tertaut ke dokumen asal.

### 5.1 Master

- `outlets` — satu baris awal GAICHA
- `users` — tambah `role` (`owner`/`cashier`), `outlet_id`, `is_active`
- `business_settings` — persen marketing, persen biaya lain, biaya tetap per cup, timezone, nama usaha
- `units` — ml, liter, gram, kilogram, pcs, plus satuan kustom; simpan faktor ke satuan dasar
- `categories`
- `products` — nama, SKU, kategori, harga jual standar, gambar opsional, status aktif, timestamps
- `ingredients` — nama, satuan stok, stok saat ini, biaya rata-rata tertimbang, ambang stok menipis
- `recipes` + `recipe_items` — bahan dan jumlah per 1 unit produk, dalam satuan yang dipilih

Konversi wajib: 1 liter = 1.000 ml, 1 kilogram = 1.000 gram. Satuan kustom harus punya faktor ke satuan stok bahan.

### 5.2 Penjualan

- `sales` — nomor, waktu, kasir, metode bayar (`cash`/`qris`/`transfer`), subtotal harga asli, total diskon, total diterima, status (`completed`/`voided`/`refunded`), `idempotency_key` unik
- `sale_items` — snapshot: produk, nama, SKU, harga asli, diskon, harga aktual, qty, HPP, alokasi marketing, alokasi biaya lain, alokasi biaya tetap, estimasi sisa margin
- `sale_item_recipes` — snapshot bahan, jumlah, satuan, biaya satuan saat jual, biaya baris

Mengubah harga jual atau resep setelah transaksi tidak boleh mengubah angka di `sale_items` / `sale_item_recipes`.

### 5.3 Inventaris

- `purchases` + `purchase_items` — bahan, jumlah, satuan, harga beli, pemasok opsional, tanggal, akun pembayaran, lampiran opsional
- `stock_movements` — jenis: `purchase`, `sale`, `sale_void`, `waste`, `adjustment`, `opname`; qty bertanda; alasan; user; waktu; biaya
- `waste_records` — bahan, qty, alasan, waktu, user, nilai biaya; tertaut ke movement
- `stock_opnames` + `stock_opname_items` — stok sistem, stok fisik, selisih, penjelasan. Selisih tidak otomatis jadi waste

Stok bahan = hasil penjumlahan `stock_movements`, disimpan juga di `ingredients.current_stock` dalam transaksi yang sama.

HPP pembelian memperbarui rata-rata tertimbang:

`biaya_baru = ((stok_lama × biaya_lama) + (qty_masuk × biaya_beli_satuan)) / (stok_lama + qty_masuk)`

Jika stok lama ≤ 0, biaya baru = biaya beli satuan.

### 5.4 Alokasi anggaran

Alokasi adalah hitungan manajemen, bukan rekening terpisah.

- `allocation_entries` — jenis (`marketing`/`other`/`fixed`), sumber (`sale`/`sale_void`), sale_id, jumlah bertanda, waktu
- Pemakaian marketing/biaya lain/biaya tetap aktual dicatat sebagai transaksi keuangan berkategori, bukan dengan mengubah total terkumpul

Tiga mode per kartu, dihitung dari catatan, bukan dari kolom saldo yang diedit manual:

- **Terkumpul** = jumlah alokasi dari penjualan, dikurangi hanya oleh void/refund
- **Terpakai** = diskon + pengeluaran aktual (marketing); waste + pengeluaran aktual (biaya lain); biaya tetap aktual (biaya tetap)
- **Saldo** = Terkumpul − Terpakai; boleh negatif

Riwayat alokasi otomatis tidak boleh diedit. Koreksi hanya lewat pembalik.

### 5.5 Keuangan

- `cash_accounts` — kas dan bank, saldo berjalan
- `finance_categories` — pemasukan dan pengeluaran, termasuk flag agar modal, prive, dan transfer internal tidak masuk laba rugi
- `finance_transactions` — tanggal, waktu, kategori, keterangan, jumlah, akun, bukti opsional, jenis (`income`/`expense`/`transfer`/`capital`/`draw`/`void`), tautan ke sale/purchase/pengeluaran
- Transfer antar akun: dua baris tertaut, kas sumber turun, kas tujuan naik, laba rugi tidak berubah

Aturan posting:

1. Penjualan menambah kas/akun sesuai metode bayar sebesar uang yang diterima, dan mencatat pendapatan penjualan.
2. Pembelian bahan mengurangi kas dan menambah nilai persediaan. Pembelian bukan beban laba rugi.
3. Bahan terpakai lewat penjualan menjadi HPP/COGS.
4. Waste masuk laba rugi dan mengurangi anggaran Biaya Lain. Waste tidak mencatat arus kas keluar lagi.
5. Belanja marketing aktual = beban operasional + pemakaian anggaran marketing + kas keluar.
6. Gaji, listrik, sewa = beban aktual.
7. Setoran modal pemilik bukan pendapatan penjualan.
8. Prive bukan beban operasional.
9. Pembelian persediaan dan konsumsi bahan tidak boleh jadi beban dua kali.

Pajak dan biaya payment dicatat terpisah hanya jika pemilik mengaktifkannya di pengaturan. Default: nonaktif.

### 5.6 Audit, idempotensi, outlet

- `audit_logs` — user, aksi, entitas, id, sebelum/sesudah, waktu. Wajib untuk ubah harga, resep, stok, pengaturan, void, akun keuangan
- Penjualan wajib `idempotency_key`. Submit ganda dengan key sama mengembalikan transaksi yang sudah ada
- Semua query bisnis memfilter `outlet_id` sesi user

## 6. Alur penjualan atomik

Satu `DB::transaction`. Jika satu langkah gagal, rollback semua.

1. Validasi kasir, produk aktif, qty, diskon, metode bayar, idempotency key.
2. Kunci baris bahan yang dipakai resep (`lockForUpdate`).
3. Hitung dari snapshot harga dan resep saat ini:
   - diterima = (harga asli × qty) − diskon
   - HPP = jumlah (qty bahan terpakai × biaya rata-rata saat ini)
   - alokasi marketing = harga asli × 15% × qty
   - alokasi biaya lain = harga asli × 5% × qty
   - alokasi biaya tetap = Rp1.760 × qty
   - estimasi sisa margin = (harga asli × qty) − HPP − ketiga alokasi
4. Simpan `sales`, `sale_items`, `sale_item_recipes`.
5. Kurangi stok sesuai resep; tulis `stock_movements` jenis `sale`.
6. Tulis `allocation_entries`.
7. Tulis `finance_transactions` pendapatan + mutasi akun.
8. Commit. Dashboard membaca angka dari catatan ini, bukan dari cache contoh.

Diskon tidak mengurangi alokasi. Diskon memotong anggaran marketing:

contoh harga Rp15.000, diskon 50%, bayar Rp7.500 → alokasi marketing tetap Rp2.250, perubahan saldo marketing = 2.250 − 7.500 = −5.250.

Void/refund: jangan hapus sale. Tandai status, kembalikan stok, balik alokasi, balik keuangan, tautkan dokumen pembalik.

Stok tidak cukup: tolak penjualan. Kasir tidak boleh membuat stok bahan negatif.

## 7. Logika laporan

- Filter periode yang sama untuk penjualan, alokasi, pengeluaran, HPP, laba, inventaris, peringkat produk: hari ini, kemarin, minggu ini, bulan ini, bulan lalu, kuartal, tahun ini, tahun lalu, kustom, sepanjang waktu.
- Angka sepanjang waktu tetap tersedia terpisah dari filter periode.
- Estimasi margin ≠ laba operasional aktual. Laba aktual tidak mengurangi angka alokasi lagi.
- Peringkat produk: qty, pendapatan, HPP, estimasi margin. Buka satu produk untuk riwayat jual.
- Dashboard pemilik setelah login: angka hari ini, format Rupiah, peringatan stok menipis, peringatan saldo anggaran negatif.

Rumus laba operasional aktual:

Pendapatan penjualan bersih − HPP bahan terpakai − nilai waste − marketing aktual − operasional lain aktual − gaji aktual − listrik/sewa/biaya tetap aktual lainnya.

## 8. Ekspor

Format: `.xlsx`, CSV, JSON, PDF untuk laporan berformat.

Wajib bisa diekspor: transaksi penjualan, item penjualan, master produk, resep, persediaan, pembelian, pergerakan stok, waste, pemasukan/pengeluaran, riwayat alokasi marketing, pengeluaran marketing, alokasi biaya lain, alokasi biaya tetap, ringkasan harian/mingguan/bulanan, laba rugi, arus kas.

Cakupan: sepanjang waktu, rentang kustom, satu laporan, paket lengkap.

Setiap file menjaga timestamp, ID transaksi, ID produk, jumlah, satuan, harga asli, harga aktual, diskon, nilai keuangan. Sertakan kamus data (README kolom + rumus) agar alat AI eksternal paham tanpa screenshot.

## 9. Kebutuhan yang saling terkait

| Topik | Aturan yang dipakai |
| --- | --- |
| Diskon vs alokasi 15% | Alokasi dari harga asli. Diskon memotong saldo marketing |
| Estimasi margin vs laba aktual | Dua angka terpisah. Alokasi tidak dikurangkan lagi di laba aktual |
| Pembelian bahan vs HPP | Beli = arus kas + persediaan. HPP muncul saat bahan terpakai |
| Waste vs kas | Waste = rugi + potong anggaran Biaya Lain. Kas sudah keluar saat beli |
| Terkumpul vs terpakai | Belanja tidak mengurangi angka terkumpul |
| Filter periode vs sepanjang waktu | Dua tampilan. Filter tidak menghapus total sejak buka |
| SQLite lokal vs MySQL produksi | Dev boleh SQLite. Produksi MySQL. Uang integer, waktu Asia/Jakarta |
| Fase 1 “Jualan & Stok” | Itu irisan pertama, bukan lingkup akhir. Produk selesai = seluruh PRD |
| Starter kit dark mode | UI bisnis default Light sesuai design.md. Token harus tetap terbaca jika mode gelap starter masih ada |
| Registrasi publik starter | Dimatikan. Tidak cocok untuk POS usaha |

Hal yang PRD belum kunci, keputusan sementara:

- Nomor struk: `INV-YYYYMMDD-####` per outlet per hari
- Gambar produk dan lampiran: opsional, batas ukuran wajar, validasi mime
- Backup: dump MySQL harian di VPS + unduhan manual oleh pemilik

## 10. Urutan pengembangan

Setiap fase harus jalan di database sungguhan, tanpa data hardcode, tanpa tombol mati. Jangan loncat fase.

**Fase 1 — Fondasi operasional**  
Timezone, locale, MySQL-ready, role, matikan registrasi publik, `outlet_id`, pengaturan bisnis, produk, resep, satuan, POS, struk, riwayat jual, inventaris, pembelian, movement, waste, opname, HPP weighted average, snapshot penjualan.

**Fase 2 — Alokasi dan buku besar**  
Tiga alokasi otomatis, kartu terkumpul/terpakai/saldo, pengeluaran marketing/biaya lain/biaya tetap, akun kas/bank, jurnal, modal, prive, transfer, pemisahan arus kas vs laba rugi.

**Fase 3 — Dashboard dan analitik**  
Dashboard hari ini, peringkat produk, filter periode konsisten, laba rugi, angka sepanjang waktu.

**Fase 4 — Ekspor**  
xlsx, CSV, JSON, PDF, kamus data, paket lengkap.

**Fase 5 — Kerasikan**  
Uji penerimaan PRD §17, anti transaksi ganda, audit, backup/restore, hardening auth.

Uji wajib sebelum dianggap selesai: penjualan standar, penjualan diskon, pembelian stok, pengeluaran marketing, laporan historis, ekspor. Angka acuan ada di PRD §17.

## 11. Konvensi rekayasa

1. Kode jelas, batas layer tegas: Request → Controller → Action → Model.
2. Validasi semua input di server.
3. Ikuti penamaan dan struktur folder yang sudah ada.
4. Uang integer. Bahan decimal. Jangan hitung uang di frontend sebagai sumber kebenaran.
5. Transaksi penjualan, void, pembelian, dan penyesuaian stok selalu atomik.
6. Jangan hapus diam-diam catatan keuangan atau penjualan yang sudah selesai.
7. Jangan taruh rahasia di frontend. Jangan buat endpoint bisnis tanpa auth.
8. UI mengikuti `.docs/design.md`.
