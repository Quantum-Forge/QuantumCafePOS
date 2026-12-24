# Skema Database: GAICHA Business Management System

Sumber: PRD §16, arsitektur §5, keputusan Q1–Q8 di `.docs/task.md`.
Uang dan jumlah bahan: `DECIMAL(19,4)`. Jangan pakai `FLOAT`/`DOUBLE`.
Semua tabel bisnis punya `id`, `outlet_id`, `created_at`, `updated_at`, kecuali disebut lain.
Satu outlet aktif di versi awal. Query bisnis selalu filter `outlet_id` sesi user.
Catatan selesai tidak dihapus. Koreksi lewat void/refund atau entri pembalik.

## Konvensi kolom

| Jenis | Tipe | Catatan |
| --- | --- | --- |
| Uang | `DECIMAL(19,4)` | Simpan 4 desimal. Tampilan dibulatkan ke rupiah utuh |
| Jumlah bahan | `DECIMAL(19,4)` | Satuan stok bahan |
| Persen | `DECIMAL(8,4)` | Contoh `15.0000` |
| Waktu bisnis | `DATETIME` | Disimpan UTC; batas laporan dihitung di `Asia/Jakarta` |
| Uang tampilan | — | Half-up ke 0 desimal. Lihat `.docs/formulas.md` |

Index wajib: setiap `outlet_id`, plus unique yang disebut di tabel.

## 1. Outlet, user, pengaturan

### `outlets`

| Kolom | Tipe | Catatan |
| --- | --- | --- |
| name | string | Seed: GAICHA |
| timezone | string | Default `Asia/Jakarta` |
| is_active | bool | |

### `users` (ubah tabel starter)

Tambah:

| Kolom | Tipe | Catatan |
| --- | --- | --- |
| outlet_id | FK outlets | Wajib setelah seed |
| role | string | Nama role, contoh `Super Admin`, `Kasir`, `Staf`. Bukan enum. |
| is_active | bool | Default true |

Registrasi publik dimatikan. Akun dibuat pemilik.

Tabel Spatie: `roles`, `permissions`, `model_has_permissions`, `model_has_roles`, `role_has_permissions`. User tidak di-assign role Spatie (`syncRoles([])`). Izin efektif ada di `model_has_permissions`. Role hanya template.

### `business_settings`

Satu baris per outlet.

| Kolom | Tipe | Default |
| --- | --- | --- |
| outlet_id | FK unique | |
| business_name | string | GAICHA |
| currency | string | IDR |
| timezone | string | Asia/Jakarta |
| marketing_percent | decimal | 15.0000 |
| other_cost_percent | decimal | 5.0000 |
| fixed_cost_per_cup | decimal | 1760.0000 |
| tax_percent | decimal | 0 |
| payment_fee_percent | decimal | 0 |
| allow_negative_stock | bool | true |

## 2. Master produk dan bahan

### `units`

| Kolom | Tipe | Catatan |
| --- | --- | --- |
| outlet_id | FK | |
| code | string | `ml`, `l`, `g`, `kg`, `pcs`, kustom |
| name | string | |
| dimension | enum | `volume`, `mass`, `count`, `custom` |
| factor_to_base | decimal | ml/g/pcs = 1; l = 1000; kg = 1000 |
| is_system | bool | Satuan bawaan tidak dihapus |

Unique: `(outlet_id, code)`.

### `categories`

| Kolom | Tipe |
| --- | --- |
| outlet_id | FK |
| name | string |
| is_active | bool |

### `products`

| Kolom | Tipe | Catatan |
| --- | --- | --- |
| outlet_id | FK | |
| category_id | FK nullable | |
| name | string | |
| sku | string | Unique per outlet |
| standard_price | decimal | Harga jual standar |
| image_path | string nullable | |
| is_active | bool | |

### `ingredients`

| Kolom | Tipe | Catatan |
| --- | --- | --- |
| outlet_id | FK | |
| name | string | |
| stock_unit_id | FK units | Satuan stok, biasanya ml atau g |
| current_stock | decimal | Cache jumlah `stock_movements`; update di transaksi yang sama |
| avg_unit_cost | decimal | Weighted average per satuan stok |
| low_stock_threshold | decimal | |
| is_active | bool | |

### `recipes`

Satu resep aktif per produk.

| Kolom | Tipe |
| --- | --- |
| outlet_id | FK |
| product_id | FK unique |
| notes | text nullable |

### `recipe_items`

| Kolom | Tipe | Catatan |
| --- | --- | --- |
| recipe_id | FK | |
| ingredient_id | FK | |
| quantity | decimal | Jumlah per 1 unit produk |
| unit_id | FK units | Boleh beda dari satuan stok; dikonversi saat pakai |

Unique: `(recipe_id, ingredient_id)`.

## 3. Penjualan

### `sales`

| Kolom | Tipe | Catatan |
| --- | --- | --- |
| outlet_id | FK | |
| number | string | `INV-YYYYMMDD-####` per outlet per hari Jakarta |
| sold_at | datetime | |
| cashier_id | FK users | |
| payment_method | enum | `cash`, `qris`, `transfer` |
| cash_account_id | FK | Akun penerima |
| subtotal_standard | decimal | Jumlah harga asli × qty |
| item_discount_total | decimal | Jumlah diskon per item |
| order_discount_total | decimal | Diskon transaksi sebelum dibagi |
| discount_total | decimal | item + order |
| tax_total | decimal | 0 jika pajak nonaktif |
| payment_fee_total | decimal | 0 jika biaya bayar nonaktif |
| amount_received | decimal | Uang yang benar-benar diterima |
| status | enum | `completed`, `voided`, `refunded` |
| idempotency_key | string | Unique `(outlet_id, idempotency_key)` |
| voided_at | datetime nullable | |
| voided_by | FK users nullable | |
| void_stock_action | enum nullable | `restore`, `waste` — dipilih saat void (Q3) |
| notes | text nullable | |

### `sale_items`

Snapshot. Ubah harga/resep kemudian tidak mengubah baris ini.

| Kolom | Tipe | Catatan |
| --- | --- | --- |
| sale_id | FK | |
| product_id | FK | |
| product_name | string | Snapshot |
| sku | string | Snapshot |
| quantity | decimal | Cup |
| standard_price | decimal | Harga asli per unit |
| item_discount | decimal | Diskon yang menempel di item |
| allocated_order_discount | decimal | Bagian diskon transaksi |
| line_discount | decimal | item + allocated order |
| actual_line_total | decimal | (standard × qty) − line_discount |
| hpp_total | decimal | |
| marketing_allocation | decimal | |
| other_allocation | decimal | |
| fixed_allocation | decimal | |
| estimated_margin | decimal | |

### `sale_item_recipes`

| Kolom | Tipe | Catatan |
| --- | --- | --- |
| sale_item_id | FK | |
| ingredient_id | FK | |
| ingredient_name | string | Snapshot |
| quantity | decimal | Jumlah terpakai dalam satuan stok |
| unit_id | FK | Satuan stok |
| unit_cost | decimal | avg cost saat jual |
| line_cost | decimal | quantity × unit_cost |

## 4. Inventaris

### `suppliers`

| Kolom | Tipe |
| --- | --- |
| outlet_id | FK |
| name | string |
| phone | string nullable |
| notes | text nullable |

### `purchases`

| Kolom | Tipe | Catatan |
| --- | --- | --- |
| outlet_id | FK | |
| purchased_at | datetime | |
| supplier_id | FK nullable | |
| cash_account_id | FK | |
| total_amount | decimal | |
| attachment_path | string nullable | |
| created_by | FK users | |
| status | enum | `completed`, `voided` |

### `purchase_items`

| Kolom | Tipe | Catatan |
| --- | --- | --- |
| purchase_id | FK | |
| ingredient_id | FK | |
| quantity | decimal | Dalam satuan input |
| unit_id | FK | |
| quantity_stock | decimal | Setelah konversi ke satuan stok |
| unit_cost_stock | decimal | Biaya per satuan stok |
| line_total | decimal | |

### `stock_movements`

Sumber kebenaran stok.

| Kolom | Tipe | Catatan |
| --- | --- | --- |
| outlet_id | FK | |
| ingredient_id | FK | |
| type | enum | `purchase`, `sale`, `sale_void`, `waste`, `adjustment`, `opname` |
| quantity | decimal | Bertanda: masuk +, keluar − |
| unit_cost | decimal | Biaya satuan saat movement |
| total_cost | decimal | abs(quantity) × unit_cost |
| reason | string nullable | Wajib untuk waste, adjustment, opname |
| reference_type | string nullable | Morph ke sale/purchase/waste/opname |
| reference_id | bigint nullable | |
| occurred_at | datetime | |
| created_by | FK users | |

### `waste_records`

| Kolom | Tipe | Catatan |
| --- | --- | --- |
| outlet_id | FK | |
| ingredient_id | FK | |
| stock_movement_id | FK | |
| quantity | decimal | Positif, satuan stok |
| unit_cost | decimal | |
| total_cost | decimal | Memotong anggaran Biaya Lain; bukan kas keluar |
| reason | string | Wajib |
| occurred_at | datetime | |
| created_by | FK users | |
| sale_id | FK nullable | Terisi jika waste dari void |

### `stock_opnames`

| Kolom | Tipe |
| --- | --- |
| outlet_id | FK |
| counted_at | datetime |
| notes | text nullable |
| created_by | FK users |
| status | enum `draft`, `posted` |

### `stock_opname_items`

| Kolom | Tipe | Catatan |
| --- | --- | --- |
| stock_opname_id | FK | |
| ingredient_id | FK | |
| system_qty | decimal | |
| physical_qty | decimal | |
| difference | decimal | physical − system |
| explanation | string | Wajib jika selisih ≠ 0. Selisih bukan otomatis waste |

## 5. Alokasi anggaran

Alokasi = hitungan manajemen, bukan rekening.

### `allocation_entries`

| Kolom | Tipe | Catatan |
| --- | --- | --- |
| outlet_id | FK | |
| type | enum | `marketing`, `other`, `fixed` |
| source | enum | `sale`, `sale_void` |
| sale_id | FK | |
| sale_item_id | FK nullable | |
| amount | decimal | Bertanda: jual +, void − |
| occurred_at | datetime | |

Tidak ada edit manual. Koreksi hanya pembalik.

Pemakaian anggaran (diskon, iklan, waste, gaji) tidak mengubah baris terkumpul. Terpakai dihitung dari diskon penjualan + transaksi keuangan berkategori + waste.

## 6. Keuangan

### `cash_accounts`

| Kolom | Tipe | Catatan |
| --- | --- | --- |
| outlet_id | FK | |
| name | string | Kas, Bank BCA, … |
| type | enum | `cash`, `bank` |
| current_balance | decimal | Cache; update di transaksi yang sama |
| is_active | bool | |

### `finance_categories`

| Kolom | Tipe | Catatan |
| --- | --- | --- |
| outlet_id | FK | |
| name | string | |
| direction | enum | `income`, `expense` |
| budget_bucket | enum | `none`, `marketing`, `other`, `fixed` |
| include_in_pnl | bool | Modal, prive, transfer = false |
| include_in_cashflow | bool | Transfer internal = false di laporan arus kas usaha; mutasi akun tetap tercatat |
| is_system | bool | |

Seed pemetaan Q4:

| Kategori | budget_bucket | include_in_pnl |
| --- | --- | --- |
| Penjualan produk | none | true |
| Pendapatan usaha lain | none | true |
| Marketing / iklan / KOL | marketing | true |
| Pembelian bahan | none | false |
| Waste dan kerusakan | other | true |
| Gaji karyawan | fixed | true |
| Listrik | fixed | true |
| Sewa | fixed | true |
| Biaya operasional | other | true |
| Pengeluaran lain | other | true |
| Setoran modal | none | false |
| Prive | none | false |
| Transfer antar akun | none | false |

Pemilik boleh mengubah `budget_bucket` per kategori.

### `finance_transactions`

| Kolom | Tipe | Catatan |
| --- | --- | --- |
| outlet_id | FK | |
| occurred_at | datetime | |
| category_id | FK | |
| cash_account_id | FK | |
| counter_account_id | FK nullable | Transfer |
| type | enum | `income`, `expense`, `transfer`, `capital`, `draw`, `void` |
| amount | decimal | Selalu positif; arah dari `type` |
| description | string | |
| attachment_path | string nullable | |
| sale_id | FK nullable | |
| purchase_id | FK nullable | |
| reverses_id | FK nullable | Entri pembalik |
| created_by | FK users | |

Pembelian bahan: kas turun, persediaan naik, `include_in_pnl = false`.
Waste: tidak membuat `finance_transactions` kas keluar.

## 7. Audit

### `audit_logs`

| Kolom | Tipe |
| --- | --- |
| outlet_id | FK |
| user_id | FK |
| action | string |
| entity_type | string |
| entity_id | bigint |
| before | json nullable |
| after | json nullable |
| created_at | datetime |

Wajib untuk ubah harga, resep, stok, pengaturan, void, akun keuangan, kategori, user.

## 8. Relasi inti

```
outlets 1──* users
outlets 1──1 business_settings
outlets 1──* products 1──1 recipes 1──* recipe_items *──1 ingredients
outlets 1──* sales 1──* sale_items 1──* sale_item_recipes
sales 1──* allocation_entries
sales 1──* stock_movements (type=sale)
purchases 1──* purchase_items *──1 ingredients
purchases 1──* stock_movements (type=purchase)
ingredients 1──* stock_movements
waste_records 1──1 stock_movements
cash_accounts 1──* finance_transactions
finance_categories 1──* finance_transactions
```

## 9. Yang tidak dibuat di versi awal

- Tabel multi-outlet UI (kolom `outlet_id` sudah ada)
- Tabel payment gateway
- Antrian offline / sinkron kasir
- Endpoint API publik
