# Panduan Arsitektur & Aturan Teknis: # GAICHA BUSINESS MANAGEMENT SYSTEM

## Pilihan Teknologi (Tech Stack)
- **Fullstack Framework**: Laravel
- **Database**: MySQL
- **Deploy**: VPS
- **Pola Arsitektur**: fullstack

## Keputusan Spesifikasi & Pertanyaan Terjawab
- **Siapa saja yang pakai aplikasinya?**: Pemilik & Kasir
- **Apa aksi utama di versi pertama?**: Jualan & Stok
- **Bagaimana cara bayar QRIS dicatat?**: Input manual

## Konvensi Rekayasa Perangkat Lunak
1. **Keterbacaan**: Utamakan kode yang jelas dan memiliki kepemilikan layer yang tegas.
2. **Keamanan Boundary**: Validasi semua input pengguna di API boundary (server-side).
3. **Konsistensi Gaya**: Ikuti pola penamaan file dan struktur folder yang sudah ada di codebase.
