# Service Request & WhatsApp Notification API (Laravel)

Sistem Web Dashboard CRUD dan REST API Pengaduan Tiket yang disiapkan untuk integrasi notifikasi WhatsApp otomatis melalui n8n.

## Deskripsi Fitur
1. **Web Dashboard**:
   - Menampilkan daftar tiket pengaduan dengan indikator warna status.
   - Form pembuatan tiket baru (nama, nomor WA, deskripsi).
   - Fitur update status tiket dan hapus tiket.
   - Validasi input (Nomor WA berupa angka, deskripsi min. 10 karakter).
2. **RESTful API**:
   - `GET /api/tickets/pending`: Mengambil data tiket berstatus pending untuk pemicu n8n.
   - `POST /api/tickets/{id}/notify-status`: Memperbarui status tiket setelah notifikasi dikirim.

## Panduan Instalasi
1. Clone repository ini:
   ```bash
   git clone <LINK_REPOSITORY_GITHUB_ANDA>
   cd service-request-app