# PRD GAICHA Business Management System

Dokumen Kebutuhan Produk & Instruksi Pengembangan · 23 Desember 2026

## 1. Gambaran Proyek

Bangun sistem manajemen bisnis berbasis web yang lengkap untuk GAICHA, bisnis minuman F&B yang menjual minuman berbasis kopi, teh, dan matcha.

Aplikasi ini bukan sekadar Point of Sale (POS) biasa. Ia harus berfungsi sebagai sistem terpadu untuk operasional, inventaris, pencatatan keuangan, dan analitik bisnis.

Tujuan utamanya adalah membantu pemilik usaha:

1. Mencatat setiap penjualan secara akurat.
2. Mengurangi stok bahan baku otomatis berdasarkan resep tiap produk.
3. Memantau inventaris bahan secara real-time.
4. Mengalokasikan otomatis sebagian penjualan untuk marketing dan cadangan operasional lain.
5. Memisahkan anggaran yang dialokasikan dari uang yang benar-benar dibelanjakan.
6. Menghitung biaya produk dan estimasi margin.
7. Mencatat pemasukan dan pengeluaran aktual bisnis.
8. Menganalisis performa harian, mingguan, bulanan, tahunan, dan periode kustom.
9. Mengidentifikasi produk terlaris.
10. Mengekspor data bisnis lengkap untuk dianalisis dengan alat AI eksternal.

**Penting:** Jangan membangun asisten AI di dalam POS. Aplikasi harus fokus pada pencatatan data, perhitungan, pelaporan, dan ekspor yang akurat. Analisis data hasil ekspor dilakukan terpisah oleh alat AI eksternal.

## 2. Aturan Bisnis Inti

Nilai berikut adalah pengaturan awal (default) dan harus bisa diubah oleh pemilik.

| Parameter | Default |
| --- | --: |
| Alokasi marketing | 15% |
| Alokasi biaya lain | 5% |
| Alokasi biaya tetap per cup | Rp1.760 |
| Mata uang | IDR |
| Zona waktu | Asia/Jakarta |

Pemilik harus bisa mengubah pengaturan ini tanpa mengubah kode aplikasi.

## 3. Point of Sale (POS)

Buat antarmuka kasir yang berfungsi penuh. Kasir harus bisa:

- Melihat semua produk aktif.
- Mencari produk berdasarkan nama atau kategori.
- Memilih produk dan memasukkan jumlah.
- Memberikan diskon.
- Memilih metode pembayaran seperti Tunai, QRIS, dan Transfer Bank.
- Menyelesaikan transaksi.
- Melihat struk transaksi.
- Mengakses riwayat penjualan.

Contoh produk:

| Produk | Harga Standar |
| --- | --: |
| Kopi Gula Aren | Rp15.000 |
| Matcha | Dapat diatur |
| Osmanthus Tea | Dapat diatur |
| Minuman lain | Dapat diatur |

Aplikasi harus mendukung penambahan, pengubahan, pengaktifan, dan penonaktifan produk.

Setiap produk harus memiliki: nama produk, SKU atau kode produk, kategori, harga jual standar, gambar produk (opsional), resep, status, serta waktu pembuatan dan perubahan.

Transaksi yang selesai harus otomatis memicu seluruh proses berikut:

1. Mencatat penjualan.
2. Menghitung uang yang benar-benar diterima setelah diskon.
3. Mengurangi bahan sesuai resep.
4. Membuat alokasi marketing.
5. Membuat alokasi biaya lain.
6. Menghitung alokasi biaya tetap.
7. Menghitung estimasi sisa margin.
8. Memperbarui catatan keuangan dan dashboard.
9. Menyimpan riwayat transaksi.

Semua operasi ini harus konsisten. Jika salah satu gagal, aplikasi tidak boleh meninggalkan kondisi stok sudah berkurang sementara catatan penjualan atau keuangan belum lengkap.

## 4. Manajemen Resep dan HPP

Setiap produk harus punya resep sendiri. Pemilik harus bisa menentukan bahan apa saja yang dibutuhkan untuk membuat satu unit produk tertentu.

Contoh: **Kopi Gula Aren, Rp15.000**

| Bahan | Jumlah per Cup |
| --- | --: |
| Kopi | Dapat diatur |
| Susu | 50 ml |
| Gula aren | 20 ml |
| Bahan lain | Dapat diatur |

Resep harus bisa diedit. Aplikasi harus mendukung satuan ml, liter, gram, kilogram, pcs, dan satuan lain yang dapat diatur.

Terapkan konversi satuan jika relevan:

- 1 liter = 1.000 ml
- 1 kilogram = 1.000 gram

HPP setiap resep harus dihitung otomatis:

**HPP = Total dari (jumlah bahan yang dipakai × biaya satuan bahan saat ini)**

Harga bahan bisa berubah saat ada pembelian stok baru. Sistem harus memperbarui biaya persediaan rata-rata tertimbang (weighted average) dan memakai biaya bahan yang sesuai saat menghitung penjualan berikutnya.

**Syarat akurasi historis:** Penjualan yang sudah selesai harus menyimpan snapshot harga, resep, dan perhitungan biaya aslinya. Mengubah resep atau harga jual tidak boleh mengubah transaksi lama.

## 5. Manajemen Inventaris

Buat modul inventaris bahan baku real-time yang menampilkan jumlah terkini setiap bahan.

| Bahan | Stok Saat Ini | Satuan |
| --- | --: | --- |
| Susu | 2.000 | ml |
| Gula aren | 1.500 | ml |
| Kopi | 800 | gram |
| Bubuk matcha | 500 | gram |

Pemilik harus bisa mencatat pembelian baru. Contoh: setelah pembelian 2.000 ml susu dikonfirmasi, stok susu bertambah 2.000 ml.

Setiap catatan pembelian harus mencakup: bahan, jumlah, satuan, harga beli, pemasok (opsional), tanggal pembelian, akun pembayaran, serta struk atau lampiran (opsional).

**Pengurangan stok otomatis:** Jika pelanggan membeli satu Kopi Gula Aren yang resepnya memakai 50 ml susu, sistem otomatis mengurangi 50 ml. Stok susu 2.000 ml menjadi 1.950 ml. Proses yang sama berlaku untuk semua bahan dalam resep, pada setiap penjualan yang selesai.

Fitur inventaris tambahan:

- Ringkasan stok saat ini
- Riwayat pergerakan stok
- Stok masuk dan stok keluar
- Peringatan stok menipis
- Penyesuaian stok
- Stock opname fisik
- Catatan bahan terbuang dan rusak
- Valuasi persediaan
- Laporan pemakaian persediaan

**Pencatatan waste:** Resep mewakili konsumsi bahan standar. Jika pemakaian aktual melebihi standar, staf harus bisa mencatat kelebihannya sebagai waste atau penyesuaian stok.

Contoh: pemakaian susu standar 50 ml, lalu 15 ml terbuang. Catat 15 ml sebagai pergerakan waste, lengkap dengan alasan, waktu, pengguna, dan biayanya.

Kerugian waste ditutup dari **Alokasi Biaya Lain (5%)**. Contoh: resep butuh 50 ml susu, tetapi tertuang 60 ml. Kelebihan 10 ml dicatat sebagai waste, baik tetap dipakai maupun dibuang, dan nilainya mengurangi sisa anggaran Biaya Lain.

Pemilik harus bisa membandingkan konsumsi yang diharapkan menurut resep, konsumsi aktual, waste yang tercatat, dan selisih stok fisik. Jangan otomatis menganggap setiap selisih sebagai waste. Sediakan kolom penjelasan atau alasan penyesuaian.

## 6. Alokasi Anggaran Otomatis

Ini salah satu modul terpenting. Setiap penjualan yang berhasil otomatis menghasilkan tiga alokasi.

### A. Alokasi Marketing: 15%

Dihitung dari harga jual standar asli, bukan harga setelah diskon.

**Alokasi Marketing = Harga Asli Produk × 15% × Jumlah Terjual**

Contoh: harga asli Rp15.000 menghasilkan alokasi Rp2.250. Walaupun pelanggan mendapat diskon 50% dan membayar Rp7.500, alokasi marketing tetap Rp2.250.

**Diskon dibebankan ke anggaran marketing.** Selisih antara harga normal dan harga bayar dicatat sebagai pemakaian anggaran. Contoh diskon 50% di atas: +Rp2.250 − Rp7.500 = −Rp5.250. Saldo boleh minus dan terisi lagi dari penjualan berikutnya.

Tujuan laporan ini: pemilik bisa melihat besar minus saat kampanye besar, atau mengumpulkan anggaran dulu lalu memutuskan pemakaiannya (diskon, KOL, iklan di Gojek beserta CPC-nya, dan lainnya).

### B. Alokasi Biaya Lain: 5%

**Alokasi Biaya Lain = Harga Asli Produk × 5% × Jumlah Terjual**

Contoh: harga asli Rp15.000 menghasilkan alokasi Rp750. Diskon promo 50% tidak mengubah jumlah ini.

### C. Alokasi Biaya Tetap: Rp1.760 per Cup

**Alokasi Biaya Tetap = Rp1.760 × Jumlah Terjual**

Contoh: satu cup = Rp1.760, sepuluh cup = Rp17.600. Pemilik harus bisa mengubah nilai ini di pengaturan.

## 7. Dashboard Anggaran

Buat kartu terpisah untuk Anggaran Marketing, Anggaran Biaya Lain, dan Alokasi Biaya Tetap. Setiap kartu harus menampilkan nilai yang jelas terpisah.

**Tiga mode tampilan.** Setiap kartu anggaran punya tombol untuk berganti mode. Semua angka dihitung sejak usaha dibuka dan diperbarui real-time setiap ada transaksi di POS.

| Mode | Isi | Marketing | Biaya Lain | Biaya Tetap |
| --- | --- | --- | --- | --- |
| Terkumpul | Total alokasi dari penjualan; tidak berkurang saat dipakai | 15% harga normal | 5% harga normal | Rp1.760 per cup |
| Terpakai | Catatan setiap pemakaian | Diskon, iklan, KOL, kampanye | Waste dan biaya lain | Biaya tetap aktual |
| Saldo | Terkumpul − Terpakai; bisa plus atau minus | Saldo marketing | Saldo biaya lain | Saldo biaya tetap |

Angka Terkumpul hanya berubah turun jika penjualan di-void atau di-refund lewat entri pembalik.

Untuk kartu Anggaran Marketing:

- Total alokasi marketing yang terbentuk sejak usaha dibuka.
- Total pengeluaran marketing aktual.
- Sisa alokasi marketing.

**Sisa Alokasi = Total Alokasi Terbentuk − Diskon yang Diberikan − Pengeluaran Marketing Aktual**

| Keterangan | Jumlah |
| --- | --: |
| Total terbentuk | Rp200.000 |
| Pengeluaran aktual | Rp500.000 |
| Sisa alokasi | −Rp300.000 |

Sisa alokasi boleh negatif, dan kondisi ini harus memicu peringatan visual.

**Penting:** Total alokasi yang terbentuk sepanjang waktu tidak boleh berkurang saat uang dibelanjakan. Jika pemilik membelanjakan Rp500.000 untuk Instagram Ads, sistem harus:

- Menambah pengeluaran marketing aktual sebesar Rp500.000.
- Mengurangi sisa alokasi marketing sebesar Rp500.000.
- Mempertahankan total alokasi yang terbentuk.
- Mencatat pengeluaran di buku besar pengeluaran.

Kartu Biaya Lain memakai struktur yang sama.

**Sisa Biaya Lain = Total Alokasi Terbentuk − Nilai Waste − Pengeluaran Biaya Lain Aktual**

Nilai waste mengurangi anggaran ini tanpa mengurangi kas lagi, karena bahannya sudah dibayar saat pembelian.

Kartu Biaya Tetap menampilkan total alokasi biaya tetap dari penjualan, total biaya tetap aktual yang dicatat, dan selisih keduanya.

Semua alokasi ini adalah perhitungan manajemen, bukan saldo rekening terpisah atau uang tunai yang otomatis dipisahkan.

## 8. Riwayat Transaksi Anggaran

Setiap alokasi dan pengeluaran harus punya riwayat rinci.

**Riwayat Alokasi Marketing**

| Waktu | Keterangan | Jumlah |
| --- | --- | --: |
| 09.15 | 1 Kopi Gula Aren terjual | +Rp2.250 |
| 14.00 | 1 Matcha terjual | +Rp3.000 |
| 14.30 | 1 Osmanthus Tea terjual | +Rp3.000 |

**Riwayat Pengeluaran Marketing**

| Tanggal | Keterangan | Jumlah |
| --- | --- | --: |
| 10 Des | Instagram Ads | −Rp500.000 |
| 15 Des | Kolaborasi KOL | −Rp300.000 |

Alokasi yang terbentuk harus dihitung dari catatan penjualan aktual. Pengeluaran harus berasal dari transaksi biaya yang dicatat terpisah.

Pemilik tidak boleh mengubah manual riwayat alokasi otomatis. Koreksi dilakukan lewat transaksi pembalik atau penyesuaian yang memiliki jejak audit.

## 9. Manajemen Keuangan / Pembukuan

Buat modul keuangan dengan pembukuan yang jelas.

**Pemasukan:** penjualan produk, pendapatan usaha lain, penerimaan lain.

**Pengeluaran:** marketing, pembelian bahan, gaji karyawan, listrik, sewa, biaya operasional, waste dan kerusakan, pengeluaran lain.

Setiap transaksi keuangan harus mencakup: tanggal, waktu, kategori, keterangan, jumlah, metode pembayaran atau akun, dan bukti pendukung (opsional).

Sertakan arus kas masuk, arus kas keluar, catatan debit dan kredit, saldo kas, saldo bank, riwayat transaksi, kategori pengeluaran, dan kategori pemasukan. Pemilik harus bisa membuat akun kas dan bank terpisah.

Logika akuntansi penting:

1. Pembelian bahan mengurangi kas dan menambah nilai persediaan.
2. Bahan yang terpakai melalui penjualan menjadi HPP/COGS.
3. Belanja marketing aktual dicatat sebagai beban operasional.
4. Gaji, listrik, dan sewa dicatat sebagai beban aktual.
5. Setoran modal pemilik tidak boleh dihitung sebagai pendapatan penjualan.
6. Penarikan oleh pemilik (prive) tidak boleh dihitung sebagai beban operasional.
7. Transfer antarakun internal tidak boleh dihitung sebagai pemasukan atau pengeluaran.

Pembelian persediaan dan konsumsi bahan tidak boleh dihitung sebagai beban yang sama dua kali.

**Pemisahan arus kas dan laba rugi:**

- Pembelian bahan hanya masuk arus kas (kas berkurang, persediaan bertambah), bukan beban di laba rugi.
- Waste masuk laba rugi sebagai kerugian dan dibebankan ke anggaran Biaya Lain. Waste tidak dicatat sebagai arus kas keluar.

## 10. Analisis Laba Rugi

Sistem harus membedakan estimasi margin produk dari laba bisnis aktual.

### A. Estimasi Margin Setelah Alokasi

**Penjualan pada Harga Normal − HPP − Alokasi Marketing − Alokasi Biaya Lain − Alokasi Biaya Tetap = Estimasi Sisa Margin**

Diskon tidak dikurangkan di rumus ini karena sudah dibebankan ke anggaran marketing. Di laba operasional aktual, pendapatan bersih sudah dipotong diskon, jadi diskon tidak dicatat lagi sebagai biaya.

Tampilkan angka ini segera setelah setiap penjualan selesai.

### B. Laba Operasional Aktual

**Pendapatan Penjualan Bersih − HPP bahan terpakai − Nilai waste − Biaya marketing aktual − Biaya operasional lain aktual − Gaji aktual − Listrik, sewa, dan biaya tetap aktual lainnya = Laba Operasional**

Pajak dan biaya pembayaran yang berlaku dicatat terpisah jika dikonfigurasi.

Jangan mengurangkan angka alokasi lagi dari laba operasional aktual. Alokasi adalah perhitungan manajemen, bukan pengeluaran aktual tambahan. Tampilkan perbedaan antara estimasi margin dan laba aktual dengan jelas.

## 11. Dashboard Bisnis Real-Time

Buat dashboard informatif yang diperbarui setelah setiap transaksi selesai. Tampilkan:

- Total penjualan, pendapatan bersih diterima, jumlah transaksi, dan jumlah cup terjual
- HPP, alokasi marketing, alokasi biaya lain, dan alokasi biaya tetap
- Estimasi sisa margin, pengeluaran aktual, dan laba operasional aktual
- Inventaris saat ini dan peringatan stok menipis
- Anggaran marketing terbentuk, terpakai, dan tersisa

Pemilik harus langsung melihat performa hari ini setelah login. Gunakan format Rupiah yang jelas.

## 12. Analitik Penjualan dan Peringkat Produk

Buat modul analitik khusus yang memeringkat produk berdasarkan jumlah terjual.

| Peringkat | Produk | Unit Terjual |
| --- | --- | --: |
| 1 | Kopi Gula Aren | 25 |
| 2 | Matcha | 18 |
| 3 | Osmanthus Tea | 12 |

Filter peringkat: hari ini, kemarin, minggu ini, bulan ini, bulan lalu, tahun ini, tahun lalu, dan rentang tanggal kustom.

Peringkat juga bisa ditampilkan berdasarkan jumlah terjual, pendapatan, HPP, dan estimasi margin. Pemilik harus bisa membuka satu produk dan melihat riwayat penjualannya secara rinci.

## 13. Pelaporan Historis

Semua data bisnis harus bisa difilter berdasarkan periode: harian, mingguan, bulanan, kuartalan, tahunan, rentang kustom, dan sepanjang waktu sejak usaha dibuka.

Logika filter yang sama harus berlaku konsisten untuk:

- Penjualan dan pendapatan
- Alokasi dan pengeluaran marketing
- Alokasi dan pengeluaran biaya lain
- Alokasi biaya tetap dan biaya tetap aktual
- HPP dan laba
- Pergerakan inventaris
- Peringkat produk

Misalnya, saat memilih tiga bulan terakhir, semua angka dashboard dan hasil peringkat harus tepat sesuai rentang tersebut. Angka sepanjang waktu harus tetap tersedia terlepas dari periode yang dipilih.

Gunakan Asia/Jakarta untuk semua timestamp bisnis dan batas periode laporan.

## 14. Ekspor Data dan Kompatibilitas AI Eksternal

Ini kebutuhan kritis. Pemilik berencana mengekspor informasi bisnis dan menganalisisnya dengan alat AI eksternal.

Format yang didukung: Excel (.xlsx), CSV, JSON, dan PDF untuk laporan berformat.

Sediakan ekspor untuk:

1. Transaksi penjualan
2. Rincian item penjualan
3. Data master produk
4. Resep produk
5. Persediaan bahan
6. Pembelian persediaan
7. Pergerakan persediaan
8. Catatan waste
9. Pemasukan dan pengeluaran keuangan
10. Riwayat alokasi marketing
11. Riwayat pengeluaran marketing
12. Riwayat alokasi biaya lain
13. Riwayat alokasi biaya tetap
14. Ringkasan performa harian, mingguan, dan bulanan
15. Laporan laba rugi
16. Laporan arus kas

Ekspor harus mendukung data sepanjang waktu, rentang tanggal kustom, laporan satuan, dan paket data bisnis lengkap.

Setiap ekspor harus mempertahankan secara akurat timestamp, ID transaksi, ID produk, jumlah, satuan, harga asli, harga aktual, diskon, dan nilai keuangan.

Sertakan kamus data atau README yang mudah dipahami, berisi penjelasan kolom dan perhitungan. Struktur data ekspor harus memungkinkan sistem AI lain memahami performa bisnis tanpa tangkapan layar atau rekonstruksi manual.

Rancang backend agar API read-only yang aman bisa ditambahkan di fase berikutnya. Jangan membuka data bisnis privat lewat endpoint publik.

## 15. Antarmuka dan Pengalaman Pengguna

Buat dashboard bisnis yang modern, profesional, dan bersih, dengan prioritas:

- Operasional kasir yang cepat
- Informasi keuangan yang jelas
- Pemantauan inventaris yang mudah
- Filter laporan yang mudah
- Tabel data yang mudah dibaca
- Navigasi intuitif
- Responsif di ponsel dan tablet

Usulan navigasi:

1. Dashboard
2. POS
3. Produk dan Resep
4. Inventaris
5. Alokasi Anggaran
6. Keuangan
7. Analitik
8. Laporan dan Ekspor
9. Pengaturan

Kartu keuangan harus menampilkan label, nilai saat ini, dan informasi historis dengan jelas.

Sediakan grafik jika benar-benar membantu pemilik memahami tren penjualan, tren pendapatan, alokasi vs pengeluaran marketing, performa produk, beban operasional, dan profitabilitas.

Jangan mengorbankan kemudahan pakai demi desain dekoratif.

## 16. Kebutuhan Teknis dan Integritas Data

Sistem harus memakai penyimpanan database permanen. Jangan membuat simulasi frontend saja atau dashboard berisi data contoh hardcode. Semua angka penjualan, inventaris, alokasi, dan keuangan harus berasal dari catatan yang benar-benar tersimpan.

Perilaku teknis yang wajib:

- Database permanen
- Autentikasi aman
- Antarmuka responsif
- Pemrosesan transaksi yang andal
- Pembaruan dashboard real-time
- Validasi data
- Riwayat audit untuk perubahan penting
- Kemampuan backup dan pemulihan database
- Perlindungan dari transaksi ganda
- Penanganan desimal yang benar untuk jumlah bahan
- Perhitungan keuangan IDR yang benar
- Penanganan tanggal dan waktu yang konsisten

Transaksi penjualan harus bisa dibatalkan lewat proses void atau refund yang benar, dengan koreksi inventaris dan keuangan melalui entri pembalik yang tertaut. Jangan pernah menghapus diam-diam catatan keuangan yang sudah selesai.

Sistem awalnya mendukung satu outlet GAICHA, tetapi database harus menyertakan ID outlet agar fungsi multi-outlet bisa ditambahkan nanti tanpa membangun ulang model data inti.

## 17. Uji Penerimaan

Sebelum aplikasi dianggap selesai, verifikasi skenario berikut.

**Uji 1: Penjualan standar.** Produk Kopi Gula Aren, harga Rp15.000, jumlah 1, resep susu 50 ml. Hasil yang diharapkan:

- Penjualan tercatat.
- Stok susu berkurang 50 ml.
- Alokasi marketing bertambah Rp2.250.
- Alokasi biaya lain bertambah Rp750.
- Alokasi biaya tetap bertambah Rp1.760.
- HPP dihitung dari resep.
- Estimasi sisa margin dihitung dengan benar.

**Uji 2: Penjualan diskon.** Harga asli Rp15.000, diskon 50%, pembayaran aktual Rp7.500. Hasil yang diharapkan:

- Pendapatan diterima Rp7.500.
- Alokasi marketing tetap Rp2.250.
- Alokasi biaya lain tetap Rp750.
- Alokasi biaya tetap tetap Rp1.760.
- Pengurangan bahan tetap mengikuti resep asli.
- Estimasi margin dihitung dari Rp15.000; diskon Rp7.500 memotong anggaran marketing, sehingga perubahan saldonya −Rp5.250.

**Uji 3: Pembelian persediaan.** Stok susu awal 2.000 ml, pembelian baru 2.000 ml. Stok yang diharapkan 4.000 ml. Pembelian juga harus tercermin di arus kas dan valuasi persediaan.

**Uji 4: Pengeluaran marketing.** Alokasi marketing terbentuk Rp200.000, lalu dicatat pengeluaran Rp500.000. Hasil yang diharapkan:

- Total alokasi terbentuk tetap Rp200.000.
- Pengeluaran aktual menjadi Rp500.000.
- Sisa alokasi menjadi −Rp300.000.
- Pengeluaran muncul di riwayat transaksi marketing.
- Saldo kas berkurang Rp500.000 jika dibayar dari akun kas atau bank yang dipilih.

**Uji 5: Laporan historis.** Catat penjualan di beberapa tanggal, lalu pilih periode satu minggu. Hasil yang diharapkan:

- Hanya transaksi dalam periode terpilih yang muncul.
- Peringkat produk dihitung ulang untuk periode tersebut.
- Total alokasi marketing dan alokasi lain cocok dengan transaksi terkait.
- Total sepanjang waktu tetap bisa diakses terpisah.

**Uji 6: Ekspor data.** Ekspor data bisnis satu bulan, lalu verifikasi:

- Semua transaksi relevan disertakan.
- Pergerakan inventaris disertakan.
- Alokasi marketing dan pengeluaran aktual terpisah.
- Angka keuangan cocok dengan aplikasi.
- File bisa dibuka dan dipahami secara mandiri.

## 18. Pendekatan Pengembangan

Jangan langsung menghasilkan banyak kode tanpa merencanakan sistem. Pertama:

1. Periksa proyek saat ini dan tech stack-nya.
2. Identifikasi database dan arsitektur aplikasi yang sudah ada.
3. Terjemahkan PRD ini menjadi rencana implementasi.
4. Rancang skema database dan relasinya.
5. Jelaskan logika perhitungan keuangan.
6. Identifikasi kebutuhan yang saling bertentangan.
7. Usulkan urutan pengembangan.

Lalu bangun aplikasi secara bertahap:

- **Fase 1:** Database, autentikasi, produk, resep, POS, dan inventaris.
- **Fase 2:** Alokasi marketing, alokasi biaya lain, alokasi biaya tetap, dan buku besar keuangan.
- **Fase 3:** Dashboard, peringkat produk, analitik, dan pelaporan historis.
- **Fase 4:** Ekspor Excel, CSV, JSON, dan PDF.
- **Fase 5:** Pengujian, validasi, backup, dan keamanan.

Setiap fase harus berfungsi penuh sebelum lanjut ke fase berikutnya. Jangan memakai data tiruan sebagai pengganti operasi database sungguhan. Jangan biarkan tombol, formulir, filter, atau navigasi penting tidak berfungsi. Jangan menganggap proyek selesai hanya karena tampilannya terlihat jadi.

**Tujuan akhir:** Membangun GAICHA Business Management System yang andal, sehingga pemilik memahami persis apa yang terjadi di dalam bisnis secara finansial dan operasional, mulai dari setiap cup yang terjual hingga performa usaha secara keseluruhan sejak dibuka.

Akurasi, ketertelusuran, integritas keuangan, dan skalabilitas di masa depan lebih penting daripada dekorasi visual.
