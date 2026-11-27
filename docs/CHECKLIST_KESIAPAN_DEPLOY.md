# Checklist Kesiapan Deploy D'Karsa

Status: belum siap deploy produksi sampai seluruh item wajib di bawah selesai dan diverifikasi.

## A. Wajib diperbaiki pada kode

- [x] Batasi rute simulasi pembayaran `POST /buat-undangan/pembayaran/{slug}/simulasi` hanya untuk lingkungan lokal/sandbox atau admin internal.
- [x] Pastikan fallback pembayaran berbasis parameter URL hanya aktif pada lingkungan lokal/sandbox, tidak di produksi.
- [x] Wajibkan verifikasi signature Midtrans pada webhook produksi; webhook tanpa signature valid harus ditolak.
- [x] Batasi preview undangan berstatus `pending` melalui autentikasi guard panel Filament `admin`.
- [x] Tambahkan rate limit yang konsisten pada pembuatan undangan, RSVP, dan pengiriman ucapan untuk membatasi spam.

## B. Konfigurasi environment produksi

- [ ] Atur `APP_ENV=production`.
- [ ] Atur `APP_DEBUG=false`.
- [ ] Atur `APP_URL` ke domain HTTPS produksi D'Karsa.
- [ ] Siapkan database MySQL produksi, kredensial aman, dan jalankan migrasi.
- [ ] Isi `MIDTRANS_SERVER_KEY`, `MIDTRANS_CLIENT_KEY`, dan `MIDTRANS_IS_PRODUCTION=true` setelah kredensial live tersedia.
- [ ] Isi `AI_ENGINE_URL` dengan domain HTTPS publik AI Assistant.
- [ ] Isi `AI_ENGINE_INTERNAL_KEY` dan samakan nilainya dengan `INTERNAL_API_KEY` di AI Assistant.
- [ ] Konfigurasi provider WhatsApp bila blast undangan digunakan: `WHATSAPP_PROVIDER` serta kredensial provider terkait.
- [ ] Konfigurasi mailer produksi bila email notifikasi digunakan.
- [ ] Pastikan `storage:link`, izin tulis storage/cache, dan strategi penyimpanan foto/audio tersedia.

## C. Infrastruktur dan operasional

- [ ] Aktifkan HTTPS untuk D'Karsa dan AI Assistant.
- [ ] Konfigurasikan cron untuk menjalankan `php artisan schedule:run` setiap menit.
- [ ] Jalankan queue worker bila antrean database digunakan oleh proses produksi.
- [ ] Siapkan backup database, unggahan foto, audio, dan file konfigurasi rahasia.
- [ ] Siapkan rotasi log dan pemantauan error aplikasi.
- [ ] Pastikan DNS dan firewall mengizinkan D'Karsa menjangkau AI Assistant dan Midtrans.

## D. Pengujian sebelum go-live

- [ ] Perbaiki runner PHPUnit PHP 8.4 Windows: seluruh file workspace terbaca `is_readable=false`, sehingga PHPUnit berhenti sebelum menjalankan test walau Composer dependency sudah tersedia.
- [ ] Jalankan test fitur D'Karsa dan perbaiki seluruh kegagalan.
- [ ] Jalankan uji browser nyata untuk alur: builder → Midtrans sandbox → webhook → admin publish → undangan publik.
- [ ] Uji RSVP dan ucapan pada undangan terpublikasi.
- [ ] Uji pembuatan tautan tamu dan pengiriman WhatsApp pada mode sandbox/provider uji.
- [ ] Uji chatbot: widget tampil, Enter mengirim pesan, jawaban 9router diterima, fallback tampil saat AI engine gagal.
- [ ] Uji tampilan mobile beberapa template dari kategori berbeda; pastikan chatbot tidak menutup RSVP, musik, navigasi, atau tombol penting.

## E. Keputusan alur yang sudah ditetapkan

- [x] Pelanggan tidak memiliki akun atau portal.
- [x] Pengelolaan undangan, acara, tamu, RSVP, ucapan, dan publikasi dilakukan admin internal melalui Filament.
- [x] Chatbot bersifat bantuan umum D'Karsa dan tidak boleh mengungkap data privat undangan, RSVP, tamu, atau pembayaran.
