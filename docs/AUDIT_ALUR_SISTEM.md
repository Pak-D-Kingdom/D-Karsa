# Audit Alur Sistem D'Karsa

Status keputusan: pelanggan D'Karsa **tidak memiliki akun atau portal pelanggan**. Pengelolaan undangan dilakukan oleh admin internal melalui panel admin.

| Area | Status | Catatan |
|---|---|---|
| Pengunjung | Sebagian selesai | Membuka undangan publik, RSVP, mengirim ucapan, dan memakai chatbot. |
| Konsumen/pemesan | Tanpa portal | Pemesan membuat undangan secara publik; tidak ada login atau dashboard pemilik. Pengelolaan lanjutan dilakukan oleh admin internal. |
| Admin | Ada | Panel Filament mengelola undangan, acara, galeri, tamu, RSVP, dan ucapan. |
| Builder | Ada | Pembuatan undangan, unggah foto, galeri, acara, tema, dan checkout tersedia. |
| Pembayaran Midtrans | Perlu pengamanan produksi | Checkout, token Snap, dan webhook tersedia. Jalur simulasi/fallback pembayaran harus dibatasi untuk lokal atau admin sebelum produksi. |
| WhatsApp blast | Perlu konfigurasi produksi | Tanpa provider, pengiriman berjalan sebagai simulasi dan hanya dicatat pada log. |
| AI chatbot | Integrasi selesai | Widget tersedia pada halaman utama dan undangan publik, terhubung ke AI Assistant/9router dengan fallback dan monitoring dasar. |

## Prioritas sebelum produksi

1. Batasi simulasi pembayaran dan fallback status pembayaran agar tidak dapat dipicu publik di produksi.
2. Pastikan kredensial Midtrans serta provider WhatsApp produksi terpasang dan diuji.
3. Pastikan preview undangan nonpublik hanya dapat diakses admin internal.
4. Lengkapi dependency lokal dan jalankan test fitur serta E2E.
