# Spesifikasi Rumus: GAICHA Business Management System

Sumber: PRD §4, §6, §10. Keputusan pembulatan: Q5.
Semua hitungan uang dan bahan memakai desimal 4 tempat. Jangan pakai float.
Simpan 4 desimal. Tampilkan rupiah dibulatkan half-up ke 0 desimal.
Persentase pengaturan disimpan sebagai angka persen (`15` = 15%), bukan pecahan `0.15`.

Notasi:

- `qty` = jumlah cup pada baris
- `P` = harga jual standar per cup (snapshot)
- `d_item` = diskon per item pada baris
- `d_order_share` = bagian diskon transaksi pada baris
- `D` = `d_item + d_order_share`
- `C_i` = biaya rata-rata bahan `i` per satuan stok saat transaksi
- `q_i` = jumlah bahan `i` terpakai dalam satuan stok

## 1. Konversi satuan

Satuan stok bahan adalah satuan dasar dimensinya, atau satuan kustom yang dipilih.

| Dari | Ke satuan stok | Faktor |
| --- | --- | --- |
| liter | ml | × 1.000 |
| kilogram | gram | × 1.000 |
| satuan kustom | satuan stok bahan | `factor_to_base` milik satuan itu, dibagi `factor_to_base` satuan stok |

```
qty_stok = qty_input × factor_to_base(unit_input) / factor_to_base(stock_unit)
```

Konversi hanya sah jika `dimension` sama, atau satuan kustom terikat ke bahan itu.

## 2. Weighted average

Dipakai saat pembelian stok dikonfirmasi.

```
stok_baru = stok_lama + qty_masuk_stok
jika stok_lama <= 0:
    biaya_baru = biaya_beli_per_satuan_stok
selain itu:
    biaya_baru = ((stok_lama × biaya_lama) + (qty_masuk_stok × biaya_beli_per_satuan_stok)) / stok_baru
```

`biaya_beli_per_satuan_stok = line_total / qty_masuk_stok`.

Penjualan, waste, dan penyesuaian keluar tidak mengubah `avg_unit_cost`.
Void penjualan yang mengembalikan stok memakai `unit_cost` snapshot penjualan, lalu weighted average dihitung ulang dengan rumus yang sama seperti pembelian.

## 3. HPP

HPP resep saat ini (master produk):

```
HPP_resep = Σ (q_i_per_cup × C_i_saat_ini)
```

HPP baris penjualan (snapshot):

```
HPP_baris = Σ (q_i × C_i_saat_jual)
q_i = qty_cup × qty_resep_dalam_satuan_stok
```

HPP penjualan = jumlah HPP semua baris.
Ubah resep atau biaya bahan setelah transaksi tidak mengubah HPP snapshot.

## 4. Diskon (Q1)

Diskon per item dan diskon per transaksi keduanya didukung.

Diskon transaksi `D_order` dibagi proporsional ke baris menurut nilai harga asli baris:

```
nilai_asli_baris = P × qty
nilai_asli_nota  = Σ nilai_asli_baris
d_order_share    = D_order × nilai_asli_baris / nilai_asli_nota
```

Sisa pembulatan 4 desimal ditaruh di baris terakhir agar jumlah `d_order_share` = `D_order`.

```
D_baris = d_item + d_order_share
diterima_baris = nilai_asli_baris − D_baris
```

Diskon tidak mengurangi alokasi. Diskon memotong anggaran marketing.

## 5. Alokasi

Persen dan biaya tetap diambil dari `business_settings` saat transaksi, lalu di-snapshot di `sale_items`.

```
alokasi_marketing_baris = P × (marketing_percent / 100) × qty
alokasi_biaya_lain_baris = P × (other_cost_percent / 100) × qty
alokasi_biaya_tetap_baris = fixed_cost_per_cup × qty
```

Default: 15%, 5%, Rp1.760.

Contoh PRD: `P = 15000`, `qty = 1` → marketing `2250`, biaya lain `750`, biaya tetap `1760`.
Diskon 50% tidak mengubah ketiga angka itu.

Perubahan saldo marketing satu penjualan:

```
Δ saldo marketing = alokasi_marketing − diskon_total
```

Contoh diskon 50%: `2250 − 7500 = −5250`.

## 6. Estimasi sisa margin

Dihitung dari harga normal, bukan harga setelah diskon.

```
estimasi_sisa_margin_baris =
    (P × qty)
    − HPP_baris
    − alokasi_marketing_baris
    − alokasi_biaya_lain_baris
    − alokasi_biaya_tetap_baris
```

Diskon tidak dikurangkan di rumus ini.

## 7. Pajak dan biaya pembayaran (Q7)

Default `tax_percent = 0`, `payment_fee_percent = 0`. Jika 0, tidak ada baris pajak/biaya.

Jika diaktifkan:

```
dasar_pajak = subtotal_standard − discount_total
tax_total = dasar_pajak × tax_percent / 100
payment_fee_total = (dasar_pajak + tax_total) × payment_fee_percent / 100
amount_received = dasar_pajak + tax_total
```

`payment_fee_total` dicatat terpisah sebagai biaya, tidak mengurangi `amount_received` kecuali pemilik mengubah pengaturan nanti. Versi awal: biaya payment mengurangi laba operasional, tidak mengurangi uang yang dicatat diterima dari pelanggan.

Pajak dan biaya payment tidak masuk rumus estimasi margin.

## 8. Kartu anggaran

Dihitung dari catatan, bukan kolom saldo yang diedit.

Marketing:

```
terkumpul = Σ allocation_entries.amount  WHERE type = marketing
terpakai  = Σ diskon penjualan selesai + Σ pengeluaran kategori budget_bucket = marketing
saldo     = terkumpul − terpakai
```

Void mengurangi terkumpul lewat `allocation_entries` bertanda negatif, dan mengurangi terpakai sebesar diskon yang dibalik.

Biaya lain:

```
terkumpul = Σ allocation_entries WHERE type = other
terpakai  = Σ waste.total_cost + Σ pengeluaran budget_bucket = other
saldo     = terkumpul − terpakai
```

Biaya tetap:

```
terkumpul = Σ allocation_entries WHERE type = fixed
terpakai  = Σ pengeluaran budget_bucket = fixed
saldo     = terkumpul − terpakai
```

Terkumpul tidak turun karena belanja. Saldo boleh negatif.

## 9. Laba operasional aktual

```
laba_operasional =
    pendapatan_penjualan_bersih
    − HPP_bahan_terpakai
    − nilai_waste
    − biaya_marketing_aktual
    − biaya_operasional_lain_aktual
    − gaji_aktual
    − listrik_sewa_dan_biaya_tetap_aktual_lainnya
    − pajak_dan_biaya_payment_jika_dikonfigurasi
```

`pendapatan_penjualan_bersih` = jumlah `amount_received` penjualan selesai, dikurangi void/refund. Diskon sudah memotong angka ini, jadi diskon tidak dikurangkan lagi sebagai biaya.

Jangan kurangkan alokasi marketing, biaya lain, atau biaya tetap dari laba operasional. Alokasi bukan beban tambahan.

Estimasi sisa margin dan laba operasional aktual selalu ditampilkan sebagai dua angka terpisah.

## 10. Arus kas vs laba rugi

| Peristiwa | Arus kas | Laba rugi | Anggaran |
| --- | --- | --- | --- |
| Penjualan | + amount_received | + pendapatan bersih | + alokasi; diskon potong marketing |
| Pembelian bahan | − total beli | tidak ada beban | tidak ada |
| Bahan terpakai jual | tidak ada | − HPP | tidak ada |
| Waste | tidak ada | − nilai waste | − Biaya Lain |
| Belanja marketing | − jumlah | − beban | − Marketing |
| Gaji, listrik, sewa | − jumlah | − beban | − Biaya Tetap |
| Modal | + jumlah | tidak ada | tidak ada |
| Prive | − jumlah | tidak ada | tidak ada |
| Transfer akun | 0 neto usaha | tidak ada | tidak ada |

Pembelian persediaan dan konsumsi bahan tidak boleh jadi beban dua kali.

## 11. Stok

```
current_stock = Σ stock_movements.quantity
```

`ingredients.current_stock` wajib sama dengan jumlah itu setelah setiap transaksi.

Penjualan mengurangi stok sesuai snapshot resep. Jika stok tidak cukup: penjualan tetap boleh (Q2), `current_stock` boleh negatif, UI memberi peringatan.

Void:

- `restore`: movement `sale_void` mengembalikan qty snapshot
- `waste`: stok tidak kembali; catat `waste_records` senilai HPP snapshot; potong Biaya Lain

## 12. Contoh Uji 1 dan Uji 2

Asumsi contoh HPP: susu 50 ml, biaya susu Rp20/ml → HPP = Rp1.000. Angka HPP di PRD tidak dikunci; yang dikunci adalah alokasi.

**Uji 1.** Kopi Gula Aren, P = 15000, qty = 1, tanpa diskon.

| Pos | Nilai |
| --- | ---: |
| Diterima | 15.000 |
| Marketing | 2.250 |
| Biaya lain | 750 |
| Biaya tetap | 1.760 |
| HPP | 1.000 |
| Estimasi sisa margin | 15.000 − 1.000 − 2.250 − 750 − 1.760 = 9.240 |
| Stok susu | −50 ml |

**Uji 2.** Diskon 50%, bayar 7.500.

| Pos | Nilai |
| --- | ---: |
| Diterima | 7.500 |
| Marketing | 2.250 |
| Biaya lain | 750 |
| Biaya tetap | 1.760 |
| Estimasi sisa margin | tetap 9.240 |
| Δ saldo marketing | 2.250 − 7.500 = −5.250 |

## 13. Pembulatan tampilan

```
tampil_rupiah = round_half_up(nilai_4_desimal, 0)
```

Laporan menjumlahkan nilai 4 desimal dulu, baru membulatkan total tampilan. Jangan jumlahkan angka yang sudah dibulatkan per baris sebagai sumber kebenaran.
