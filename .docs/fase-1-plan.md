# Plan Fase 1: Fondasi, produk, POS, inventaris

Sumber: `.docs/task.md` T1.1–T1.13, PRD §3–§5 §16, `.docs/schema.md`, `.docs/formulas.md`.
Permission mengikuti pola [able-pro-laravel-starter](https://github.com/brianbct129/able-pro-laravel-starter): `spatie/laravel-permission`, nama `{module}.{action}`, UI tabel modul × aksi.
Stack UI tetap Inertia + Vue + shadcn-vue. Jangan bawa Vuetify, Pinia, atau Sanctum SPA dari starter itu.

## 1. Yang diambil dari able-pro

| Pola | Di able-pro | Di GAICHA |
| --- | --- | --- |
| Package | `spatie/laravel-permission` ^6.24 | sama, guard `web` |
| Nama permission | `user-management.access`, nested `warehouse-management.storage.create` | sama |
| Aksi standar | `access`, `create`, `read`, `edit`, `delete` | sama, plus aksi khusus POS/stok |
| `access` | tampil menu | tampil menu sidebar |
| Seeder | daftar modul = sumber kebenaran; permission yatim dihapus | sama |
| User | `HasRoles` + append `permission_list` | sama |
| Kolom role | `users.role` string = nama role | sama: `Super Admin` / `Kasir` / `Staf` / role kustom |
| Izin efektif | `syncRoles([])` lalu `syncPermissions` ke user | sama. Role = template. Izin jalan = permission user |
| Super Admin | `Gate::before` lolos semua ability | `users.role === 'Super Admin'` lolos semua ability. Jangan `hasRole()`, karena role Spatie dikosongkan |
| Frontend | `permission_list` dicek `hasPermission` | share lewat Inertia `auth.permissions` |
| Directive | `v-permission` sembunyi atau disable | `v-permission` sembunyi default, modifier `.disable`; `can()` untuk filter data/menu |
| Sidebar | item punya `permissions: ['….access']` | sama di `AppSidebar` |
| UI role | `PermissionTable`: switch modul, lalu switch aksi; nested parent/child | komponen shadcn, perilaku sama |
| UI user | pilih role, centang permission sendiri | sama |
| Role CRUD | buat/ubah/hapus role, sync permissions | sama; role sistem tidak dihapus |

## 2. Yang tidak ditiru

- Vuetify, Pinia, Sanctum SPA
- Route tanpa cek izin server. Able-pro hanya `auth:sanctum`. GAICHA wajib `permission:` atau `authorize` di setiap route bisnis. Sembunyi tombol saja tidak cukup.

Alur simpan user, sama able-pro:

1. Simpan `users.role` = nama role yang dipilih.
2. Jika role diisi: `$user->syncRoles([])`.
3. `$user->syncPermissions($permissions)` dari form.
4. Pilih role di UI mengisi default permission dari template role. Super Admin boleh ubah centang per user sebelum simpan.
5. Ubah permission role tidak menimpa user lama otomatis. User yang sudah ada tetap pakai permission yang nempel di akunnya, sampai diedit.

Hitung `users_count` role: `User::where('role', $role->name)`. Hapus role ditolak jika masih dipakai.

## 3. T1.1 Auth dan permission

Urutan kerja:

1. `composer require spatie/laravel-permission`, publish migration + config.
2. User: `HasRoles`, `outlet_id`, `role` string, `is_active`. Append `permission_list`.
3. Matikan `Features::registration()`. Akun dibuat Super Admin.
4. Seed outlet GAICHA, timezone `Asia/Jakarta`, locale `id`.
5. `RolePermissionSeeder` + tiga role sistem: Super Admin, Kasir, Staf. Seed user awal: `role` + `syncPermissions` dari template.
6. `Gate::before`: `users.role === 'Super Admin'` → true.
7. Middleware alias Spatie. Setiap route bisnis pakai `permission:…`. Cek ability memakai permission user, bukan role Spatie.
8. Share `auth.permissions` dan `auth.role` di `HandleInertiaRequests`.
9. Redirect setelah login: Kasir → POS, Staf → Inventaris, Super Admin → Dashboard.
10. Halaman Pengaturan: User (pilih role + tabel permission) dan Role & Permission, hanya jika `user-management.access` / `role-management.access`.
11. Tes Pest: Kasir tidak bisa buka produk kelola; Staf tidak bisa POS; Super Admin bisa semua; user Kasir yang permission `products.edit` dicentang bisa edit produk; request tanpa permission = 403; registrasi 404.

Login, 2FA, passkey starter tetap.

### Katalog permission

Format sama able-pro. Nested hanya jika satu menu punya sub-layar.

```
dashboard.access

pos.access
pos.create
pos.read

products.access
products.create
products.read
products.edit

inventory.access
inventory.read
inventory.purchase          # catat pembelian
inventory.adjust            # penyesuaian
inventory.opname
inventory.waste             # catat waste

user-management.access
user-management.create
user-management.read
user-management.edit

role-management.access
role-management.create
role-management.edit
role-management.delete

settings.access
settings.edit

audit.access
```

Fase 2–4 menambah modul baru di seeder yang sama: `allocations.*`, `finance.*`, `analytics.*`, `reports.*`. Jangan seed modul yang layarnya belum ada, kecuali role-management sudah dibutuhkan di T1.1.

Void/refund = Fase 2 (`pos.void` nanti).

### Default role

| Permission | Kasir | Staf | Super Admin |
| --- | --- | --- | --- |
| dashboard.access | | | ya |
| pos.access / create / read | ya | | ya |
| products.access / read | ya | ya | ya |
| products.create / edit | | | ya |
| inventory.access / read | ya | ya | ya |
| inventory.waste | | ya | ya |
| inventory.purchase / adjust / opname | | | ya |
| user-management.* | | | ya |
| role-management.* | | | ya |
| settings.access / edit | | | ya |
| audit.access | | | ya |

Tabel di atas = template awal role. Setelah user dibuat, izin yang berlaku adalah permission yang nempel di user. Super Admin boleh mengubah template Kasir/Staf dan boleh override permission per user. Role Super Admin tidak diedit dan tidak dihapus.

## 4. T1.2 Pengaturan bisnis

- Tabel `outlets`, `business_settings`.
- Form: nama usaha, marketing %, biaya lain %, biaya tetap per cup, timezone, `allow_negative_stock`.
- Pajak dan biaya bayar tampil, default 0 (Q7). Dipakai hitungan di Fase 2.
- `APP_TIMEZONE` proses boleh UTC; batas hari laporan = `Asia/Jakarta`.

## 5. T1.3–T1.4 Master

- Satuan sistem: ml, l, g, kg, pcs. Konversi l↔ml, kg↔g. Satuan kustom wajib `factor_to_base`.
- Bahan: satuan stok, ambang menipis, `avg_unit_cost`, `current_stock`.
- Produk: SKU unik per outlet, kategori, harga, gambar opsional, aktif/nonaktif.
- Resep 1:1 produk. Item: bahan + qty + satuan.
- Gambar: disk `public`, validasi mime/ukuran.

## 6. T1.5–T1.8 POS

- Layar kasir: cari, grid produk aktif, keranjang, diskon item + diskon nota proporsional (Q1), Tunai/QRIS/Transfer, struk, riwayat.
- Satu `DB::transaction`: sale + snapshot harga/resep/biaya + kurangi stok + movement `sale`. Alokasi dan jurnal kas menyusul Fase 2; kolom snapshot alokasi/margin di `sale_items` sudah diisi dari rumus `.docs/formulas.md` supaya Uji 1 angka HPP/margin siap, tanpa kartu anggaran.
- Stok kurang: tetap jual, stok boleh minus, peringatan (Q2).
- `idempotency_key` unik per outlet. Submit ganda mengembalikan sale yang sama.
- Nomor struk `INV-YYYYMMDD-####` per hari Jakarta.

Catatan fase: task mensyaratkan alokasi di transaksi yang sama baru di T2.1. Fase 1 selesai jika stok Uji 1 dan Uji 3 benar. Snapshot HPP tetap wajib (T1.7).

## 7. T1.9–T1.12 Inventaris

- Pembelian: pemasok opsional, akun kas seed `Kas`, lampiran opsional, weighted average, movement `purchase`, stok naik.
- Jurnal kas penuh = Fase 2. Fase 1 tetap simpan `cash_account_id` dan total beli.
- Penyesuaian dan opname: alasan/penjelasan wajib. Selisih opname bukan otomatis waste.
- Waste: alasan, user, waktu, biaya = qty × avg cost. Kas tidak keluar lagi.
- Layar: stok, peringatan menipis/minus, valuasi, riwayat movement, banding resep vs aktual vs waste vs selisih fisik.

## 8. T1.13 Audit

`audit_logs` untuk ubah harga, resep, stok, pengaturan, user, role. Void menyusul Fase 2.

## 9. Urutan implementasi

Kerjakan berurutan. Jangan loncat ke POS sebelum master bahan/produk ada.

1. T1.1 permission + user/role UI
2. T1.2 settings + timezone/locale
3. T1.3 satuan + bahan
4. T1.4 produk + resep
5. T1.5–T1.8 POS atomik
6. T1.9–T1.12 inventaris
7. T1.13 audit
8. Pest: Uji 1 stok susu −50 ml; Uji 3 stok 4.000 ml; permission matrix

Setiap langkah: Form Request, Action class, tanpa data hardcode, tanpa tombol mati.

## 10. Di luar Fase 1

Alokasi, kartu anggaran, buku besar, void/refund, dashboard angka bisnis, ekspor, offline kasir, payment gateway, multi-outlet UI.
