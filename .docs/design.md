# Design System: GAICHA Business Management System

> Baca file ini sebelum membuat atau mengubah UI. UI dibangun dengan **shadcn/ui** (https://ui.shadcn.com) + Tailwind CSS v4. Warna, font, dan radius WAJIB lewat token. Jangan menulis hex di komponen.

## 1. Prinsip

- Gaya corporate: rapi, padat informasi, terpercaya.
- Prioritas: kasir cepat, angka keuangan jelas, inventaris mudah dipantau, filter dan tabel mudah dibaca, responsif di ponsel dan tablet.
- Kemudahan pakai lebih penting daripada dekorasi. Tanpa gradient dan glassmorphism.
- Tema default: **light**.

## 2. Aturan memakai shadcn/ui

1. Pakai komponen shadcn dulu. Buat komponen sendiri hanya jika tidak ada padanannya.
2. Tambahkan lewat CLI (`npx shadcn@latest add <nama>`). Kodenya ada di `components/ui`.
3. Ubah tampilan lewat token CSS atau variant (`cva`), bukan override kelas berulang di halaman.
4. Komponen gabungan (mis. `BudgetCard`, `MoneyCell`) disimpan di luar `components/ui`.
5. Ikon: Lucide, ukuran 16/20/24px. Tanpa emoji.

`components.json`: `"cssVariables": true`, `"baseColor": "slate"`, `"iconLibrary": "lucide"`.

> Jika frontend memakai Vue, gunakan port komunitas **shadcn-vue** dengan token yang sama. Nama atau API sebagian komponen bisa berbeda.

## 3. Token warna

```css
@import "tailwindcss";
@custom-variant dark (&:is(.dark *));

:root {
  --radius: 6px;
  --background: #F8FAFC;
  --foreground: #161B23;
  --card: #FFFFFF;
  --card-foreground: #161B23;
  --popover: #FFFFFF;
  --popover-foreground: #161B23;
  --primary: #1D4ED8;
  --primary-foreground: #FFFFFF;
  --secondary: #EEF0F3;
  --secondary-foreground: #161B23;
  --muted: #EEF0F3;
  --muted-foreground: #4F5C6F;
  --accent: #F3F7FE;
  --accent-foreground: #0E2D85;
  --destructive: #DC2626;
  --destructive-foreground: #FFFFFF;
  --success: #16A34A;
  --success-foreground: #161B23;
  --warning: #D97706;
  --warning-foreground: #161B23;
  --highlight: #0F766E;
  --highlight-foreground: #FFFFFF;
  --border: #D6DBE1;
  --input: #BEC5CF;
  --ring: #1D4ED8;
  --chart-1: #1D4ED8;
  --chart-2: #0F766E;
  --chart-3: #D97706;
  --chart-4: #64748B;
  --chart-5: #5D88E8;
  --sidebar: #FFFFFF;
  --sidebar-foreground: #4F5C6F;
  --sidebar-primary: #1D4ED8;
  --sidebar-primary-foreground: #FFFFFF;
  --sidebar-accent: #F3F7FE;
  --sidebar-accent-foreground: #1D4ED8;
  --sidebar-border: #D6DBE1;
  --sidebar-ring: #1D4ED8;
}

.dark {
  --background: #07090D;
  --foreground: #F7F8F9;
  --card: #161B23;
  --card-foreground: #F7F8F9;
  --popover: #161B23;
  --popover-foreground: #F7F8F9;
  --primary: #5D88E8;
  --primary-foreground: #01041B;
  --secondary: #28303A;
  --secondary-foreground: #F7F8F9;
  --muted: #28303A;
  --muted-foreground: #BEC5CF;
  --accent: #28303A;
  --accent-foreground: #F7F8F9;
  --border: #28303A;
  --input: #3B4554;
  --ring: #5D88E8;
  --sidebar: #161B23;
  --sidebar-foreground: #BEC5CF;
  --sidebar-primary: #5D88E8;
  --sidebar-primary-foreground: #01041B;
  --sidebar-accent: #28303A;
  --sidebar-accent-foreground: #F7F8F9;
  --sidebar-border: #28303A;
  --sidebar-ring: #5D88E8;
}

@theme inline {
  --color-background: var(--background);
  --color-foreground: var(--foreground);
  --color-card: var(--card);
  --color-card-foreground: var(--card-foreground);
  --color-popover: var(--popover);
  --color-popover-foreground: var(--popover-foreground);
  --color-primary: var(--primary);
  --color-primary-foreground: var(--primary-foreground);
  --color-secondary: var(--secondary);
  --color-secondary-foreground: var(--secondary-foreground);
  --color-muted: var(--muted);
  --color-muted-foreground: var(--muted-foreground);
  --color-accent: var(--accent);
  --color-accent-foreground: var(--accent-foreground);
  --color-destructive: var(--destructive);
  --color-destructive-foreground: var(--destructive-foreground);
  --color-success: var(--success);
  --color-success-foreground: var(--success-foreground);
  --color-warning: var(--warning);
  --color-warning-foreground: var(--warning-foreground);
  --color-highlight: var(--highlight);
  --color-highlight-foreground: var(--highlight-foreground);
  --color-border: var(--border);
  --color-input: var(--input);
  --color-ring: var(--ring);
  --color-chart-1: var(--chart-1);
  --color-chart-2: var(--chart-2);
  --color-chart-3: var(--chart-3);
  --color-chart-4: var(--chart-4);
  --color-chart-5: var(--chart-5);
  --color-sidebar: var(--sidebar);
  --color-sidebar-foreground: var(--sidebar-foreground);
  --color-sidebar-primary: var(--sidebar-primary);
  --color-sidebar-primary-foreground: var(--sidebar-primary-foreground);
  --color-sidebar-accent: var(--sidebar-accent);
  --color-sidebar-accent-foreground: var(--sidebar-accent-foreground);
  --color-sidebar-border: var(--sidebar-border);
  --color-sidebar-ring: var(--sidebar-ring);
  --radius-sm: calc(var(--radius) - 2px);
  --radius-md: var(--radius);
  --radius-lg: var(--radius);
  --font-sans: "IBM Plex Sans", sans-serif;
  --font-heading: "IBM Plex Sans", sans-serif;
}
```

Catatan:
- `secondary` di shadcn adalah latar tombol netral. Teal brand memakai token `highlight`.
- `success` dan `warning` dipakai sebagai latar badge dengan teks `-foreground`, bukan sebagai warna teks kecil di latar putih (kontras kurang).

## 4. Tipografi, spacing, elevasi

| Peran | Ukuran / line-height | Weight | Mobile |
| --- | --- | --- | --- |
| Display | 48 / 56 | 700 | 36px |
| H1 | 36 / 44 | 700 | 30px |
| H2 | 28 / 36 | 600 | |
| H3 | 22 / 30 | 600 | |
| Body | 16 / 24 | 400 | |
| Small, Label | 14 / 20 | 400, 500 | |

- Spacing kelipatan 4px. Radius 6px; badge dan avatar `rounded-full`.
- Shadow maksimal 2 level (kartu, modal/dropdown). Utamakan `border`.
- Laporan, master, dan pengaturan `max-w-[1200px] px-4 py-6`; POS lebar penuh (`fullBleed`). Header aplikasi `h-14` selalu lebar penuh tanpa sidebar.

## 5. Peta komponen

| Kebutuhan | Komponen shadcn |
| --- | --- |
| Navigasi | Top bar `Button` ghost (`Sheet` di `<1024px`, `DropdownMenu` "Lainnya" bila >6 menu); sub-menu Pengaturan memakai tab horizontal |
| Tombol | `Button`: default, secondary, outline, destructive, ghost |
| Form | `Field`, `Input`, `Select`, `Textarea`, `Calendar` + `Popover` |
| Kartu angka | `Card`, `Badge` |
| Mode anggaran | `Tabs` atau `ToggleGroup` |
| Tabel | `Table` + TanStack Table |
| Keranjang di ponsel | `Sheet` atau `Drawer` |
| Cari produk | `Input`; `Command` untuk pencarian cepat |
| Konfirmasi hapus/void | `AlertDialog` |
| Notifikasi | `Sonner` |
| Loading dan kosong | `Skeleton`, `Spinner`, `Empty` |
| Grafik | `Chart` (Recharts) |

- Tinggi tombol dan input: `h-10` di desktop, `h-11` di ponsel.
- Setiap komponen interaktif punya state hover, focus-visible, disabled, dan loading. Setiap list punya empty state.

## 6. Navigasi

Urutan tetap: Dashboard, POS, Produk dan Resep, Inventaris, Alokasi Anggaran, Keuangan, Analitik, Laporan dan Ekspor, Pengaturan.

Kasir hanya melihat POS dan profil, dan masuk ke POS setelah login. Staf melihat Inventaris dan profil, dan masuk ke Inventaris setelah login. Super Admin melihat semua menu dan masuk ke Dashboard. Target sentuh minimal 44px.

## 7. POS kasir

- Kiri/atas: pencarian dan grid produk aktif (`Card`: gambar, nama, harga).
- Kanan/bawah: keranjang, stepper qty besar, diskon, metode bayar (`ToggleGroup`: Tunai, QRIS, Transfer Bank), total, tombol selesaikan.
- Total diterima adalah angka paling menonjol; diskon tampil sebagai potongan.
- Saat submit, tombol menampilkan `Spinner` dan disabled sampai ada respons.
- Error stok atau validasi tampil di dekat tombol, bukan hanya toast.
- Setelah selesai tampil struk; riwayat penjualan bisa diakses.

## 8. Angka, kartu, status

- Uang berformat Rupiah, `tabular-nums`, rata kanan di tabel.
- Tiga kartu terpisah: Marketing, Biaya Lain, Biaya Tetap, masing-masing dengan mode **Terkumpul / Terpakai / Saldo**.
- Saldo negatif: angka `text-destructive`, tanda minus jelas, plus `Alert` di kartu. Di mode gelap, cek kontrasnya.
- Stok menipis: badge `warning`. Stok habis atau minus: badge `destructive` plus peringatan; penjualan tetap boleh.
- Estimasi sisa margin dan laba operasional aktual tampil sebagai dua angka terpisah dengan label berbeda.

## 9. Filter, tabel, grafik

- Filter periode: hari ini, kemarin, minggu ini, bulan ini, bulan lalu, kuartal, tahun ini, tahun lalu, rentang kustom, sepanjang waktu. Satu komponen dipakai di semua laporan.
- Tabel: header sticky, padding sel 8–12px, loading skeleton, empty state.
- Grafik hanya jika membantu memahami tren; kalau tabel lebih jelas, pakai tabel.

## 10. Inventaris dan form

- Ringkasan stok: bahan, stok, satuan, status.
- Form pembelian, waste, penyesuaian, opname: label di atas field. Alasan wajib untuk waste, penyesuaian, dan selisih opname.
- Selisih opname tidak disamakan dengan waste; punya kolom penjelasan sendiri.