# Task List: GAICHA Business Management System

Sumber: PRD GAICHA (23 Desember 2026). Tanda § merujuk ke bagian PRD.
Kerjakan berurutan. Setiap fase harus berfungsi penuh sebelum lanjut (§18).

## Keputusan Q1–Q8

Keputusan kerja Fase 0, 24 Desember 2026. Mengikuti kolom usulan. Pemilik boleh mengubah sebelum tugas yang diblokir dikerjakan.

| ID | Pertanyaan | Keputusan | Memblokir |
| --- | --- | --- | --- |
| Q1 | Diskon per item atau per transaksi? | Keduanya; diskon transaksi dibagi proporsional ke item | T1.5 |
| Q2 | Stok tidak cukup: tolak penjualan atau boleh minus? | Boleh minus, dengan peringatan | T1.6 |
| Q3 | Saat void/refund, apakah stok dikembalikan? | Dipilih saat void: belum dibuat = kembali, sudah dibuat = waste | T2.6 |
| Q4 | Kategori pengeluaran mana yang memotong Biaya Tetap dan mana Biaya Lain? | Gaji, listrik, sewa = Tetap; setiap kategori punya pemetaan yang bisa diatur | T2.4 |
| Q5 | Aturan pembulatan rupiah untuk alokasi dan HPP? | Simpan 4 desimal, bulatkan saat ditampilkan | T0.3 |
| Q6 | Peran pengguna apa saja? | Super Admin, Kasir, Staf | T1.1 |
| Q7 | Pajak dan biaya pembayaran (mis. QRIS) dipakai sejak awal? | Sediakan pengaturan, default 0 | T2.5 |
| Q8 | Kasir harus bisa jalan saat internet mati? | Tidak untuk versi awal | T0.1 |

## Fase 0: Perencanaan

- [x] T0.1 Periksa proyek yang ada, tentukan tech stack dan arsitektur (§18)
- [x] T0.2 Rancang skema database dan relasi, dengan `outlet_id` di data inti (§16)
- [x] T0.3 Tulis spesifikasi rumus: alokasi, HPP, weighted average, estimasi margin, laba operasional (§4, §6, §10)
- [x] T0.4 Selesaikan Q1–Q8

## Fase 1: Fondasi, produk, POS, inventaris

- [x] T1.1 Autentikasi aman dan hak akses per peran
- [ ] T1.2 Pengaturan: persentase alokasi, biaya tetap per cup, mata uang, zona waktu Asia/Jakarta (§2)
- [ ] T1.3 Master bahan, satuan, dan konversi (l↔ml, kg↔g, satuan kustom) (§4)
- [ ] T1.4 Produk dan resep: CRUD, SKU, kategori, gambar, status aktif (§3, §4)
- [ ] T1.5 Layar POS: cari produk, jumlah, diskon, Tunai/QRIS/Transfer, struk, riwayat (§3)
- [ ] T1.6 Proses transaksi atomik: catat penjualan dan kurangi stok sesuai resep; gagal satu, batal semua (§3)
- [ ] T1.7 Snapshot harga, resep, dan biaya di setiap penjualan (§4)
- [ ] T1.8 Perlindungan transaksi ganda (idempotency key) (§16)
- [ ] T1.9 Pembelian stok: pemasok, akun pembayaran, lampiran, pembaruan weighted average (§4, §5)
- [ ] T1.10 Pergerakan stok, penyesuaian, stock opname dengan alasan (§5)
- [ ] T1.11 Pencatatan waste: alasan, waktu, pengguna, biaya (§5)
- [ ] T1.12 Peringatan stok menipis, valuasi, laporan pemakaian, perbandingan resep vs aktual vs waste vs selisih fisik (§5)
- [ ] T1.13 Log audit untuk perubahan penting (§16)

**Selesai jika:** stok pada Uji 1 berkurang 50 ml dan stok pada Uji 3 menjadi 4.000 ml.

## Fase 2: Alokasi anggaran dan keuangan

- [ ] T2.1 Alokasi otomatis per penjualan, di transaksi database yang sama dengan T1.6: marketing 15% dan biaya lain 5% dari harga normal, biaya tetap Rp1.760 per cup (§6)
- [ ] T2.2 Diskon dicatat sebagai pemakaian anggaran marketing (§6A)
- [ ] T2.3 Riwayat alokasi dan pengeluaran; tidak bisa diedit manual, koreksi lewat entri pembalik (§8)
- [ ] T2.4 Pengeluaran aktual terhubung ke anggaran; waste memotong Biaya Lain tanpa arus kas keluar (§7, §9)
- [ ] T2.5 Buku besar: akun kas/bank, kategori, pemasukan, pengeluaran, transfer, modal, prive, bukti (§9)
- [ ] T2.6 Void/refund dengan entri pembalik untuk penjualan, stok, alokasi, dan kas (§16)
- [ ] T2.7 Catatan debit/kredit; pembelian bahan tidak boleh terhitung sebagai beban dua kali (§9)

**Selesai jika:** Uji 1–4 lulus penuh.

## Fase 3: Dashboard, analitik, laporan historis

- [ ] T3.1 Satu komponen filter periode dan logika batas tanggal Asia/Jakarta untuk semua laporan (§13)
- [ ] T3.2 Kartu anggaran dengan mode Terkumpul / Terpakai / Saldo dan peringatan saldo minus (§7)
- [ ] T3.3 Dashboard real-time: penjualan, HPP, alokasi, margin, laba, stok (§11)
- [ ] T3.4 Laporan estimasi margin dan laba operasional aktual, ditampilkan terpisah (§10)
- [ ] T3.5 Laporan arus kas (§9)
- [ ] T3.6 Peringkat produk (unit, pendapatan, HPP, margin) dan detail per produk (§12)
- [ ] T3.7 Grafik tren penjualan, alokasi vs pengeluaran, beban, profitabilitas (§15)

**Selesai jika:** Uji 5 lulus.

## Fase 4: Ekspor data

- [ ] T4.1 Layanan ekspor CSV, JSON, dan XLSX untuk 16 dataset di §14
- [ ] T4.2 Laporan PDF berformat
- [ ] T4.3 Paket data lengkap (sepanjang waktu atau rentang kustom)
- [ ] T4.4 Kamus data / README: arti kolom dan rumus
- [ ] T4.5 Pisahkan lapisan query agar API read-only mudah ditambahkan nanti; tanpa endpoint publik (§14)

**Selesai jika:** Uji 6 lulus dan angkanya sama dengan di aplikasi.

## Fase 5: Pengujian, keamanan, rilis

- [ ] T5.1 Tes otomatis untuk Uji 1–6 (§17)
- [ ] T5.2 Tes kasus tepi: transaksi bersamaan, klik ganda, void, desimal, pergantian hari di zona Jakarta
- [ ] T5.3 Backup otomatis dan uji pemulihan
- [ ] T5.4 Tinjauan keamanan: akses, validasi input, unggahan file
- [ ] T5.5 Uji tampilan ponsel dan tablet (§15)
- [ ] T5.6 Pastikan tidak ada data tiruan atau tombol yang tidak berfungsi, lalu deploy

## Di luar lingkup

- Asisten AI di dalam aplikasi (§1)
- Multi-outlet (hanya disiapkan di skema)
- API read-only (fase berikutnya)
