# Akun pengirim newsletter

## Pengelolaan oleh Super Admin

Buka **Pengaturan → Akun Pengirim Newsletter** (`/admin/newsletter-senders`).
Tambahkan nama akun, alamat/nama pengirim, server/port SMTP, keamanan koneksi,
username, dan password. Password disimpan terenkripsi menggunakan `APP_KEY`;
pertahankan kunci aplikasi yang sama pada seluruh worker dan saat deployment.
Password tidak ditampilkan kembali. Kosongkan password saat mengedit untuk
mempertahankan password sebelumnya.

Akun aktif tersedia di `/emails/compose`. Pilih akun tersimpan atau pilih
**Otomatis sesuai jenis penerima** untuk mengikuti bawaan Academic/Employer
yang ditetapkan Super Admin. Jika belum ada bawaan tersimpan, konfigurasi `.env`
yang sudah ada tetap dipakai. Akun yang dipakai direkam pada penerima antrean;
mengubah bawaan tidak mengganti akun tersebut. Akun dapat dinonaktifkan agar
tidak dipakai lagi. Job yang mengacu pada akun nonaktif akan gagal dengan jelas,
bukan berpindah ke pengirim lain.

Alamat pengirim harus diizinkan penyedia SMTP (mailbox atau izin Send As).
Mengubah alamat saja tidak memberikan izin mengirim sebagai mailbox tersebut.

Nama pengirim dapat diubah pada `/emails/compose` dan disimpan per kampanye.
Pengiriman ulang menggunakan nama kampanye yang tersimpan.

Akun SMTP dipilih per penerima: profil Academic untuk Academic Peer, profil
Employer untuk Employer Peer. Newsletter dengan penerima campuran menggunakan
kedua akun tersebut. Pengiriman dibatasi 25 pesan per menit per akun melalui
queue; pesan yang menunggu batas laju dapat dicoba selama maksimal 24 jam.
Kegagalan pengiriman dibatasi tiga exception per job.

## Penyusun blok (mode "Susun blok")

Bagian **Isi** pada `/emails/compose` memiliki dua mode: **Teks bebas** (editor
teks seperti sebelumnya) dan **Susun blok**. Pada mode blok, email disusun dari
blok Header, Teks, Gambar, Berita utama, Grid berita, Tombol, Garis pemisah,
Footer, dan Respons. Blok dapat ditambah, diisi, dinaikkan/diturunkan, dan
dihapus; setiap kolom gambar memiliki tombol **Unggah**. Bagian **Gaya
tampilan** mengatur warna dan jenis huruf. Pratinjau di kanan diperbarui
otomatis. Teks blok berupa teks polos (bukan HTML); `{name}` tetap dapat dipakai.
Pergantian bahasa email pada mode blok tidak menerjemahkan isi blok.

**Template:** pilih template (bawaan **Standar** dan **UNDIP Monthly**, atau
template tersimpan) untuk menyalin isinya ke penyusun blok. Perubahan per edisi
tidak mengubah template. **Simpan sebagai template** menyimpan susunan saat ini
dengan nama baru; **Hapus template** hanya tersedia untuk template non-bawaan.

**Kotak respons:** blok **Respons** menentukan posisi kotak respons penerima di
email. Jenis respons tetap diatur pada **Pengaturan respons penerima**; jika
jenisnya "Tanpa respons", blok Respons tidak menampilkan apa pun. Jika tidak ada blok
Respons, kotak respons ditambahkan di akhir email.

Blok dan gaya dikirim sebagai dua field JSON (`blocks_json`, `style_json`), bukan
puluhan field form terpisah, agar tidak terpotong oleh batas PHP
`max_input_vars` (sama seperti daftar penerima yang dikirim sebagai
`recipient_ids_csv`). Isi email selalu dirender ulang di server dari blok yang
sudah divalidasi.

## Konfigurasi server

Isi variabel `NEWSLETTER_ACADEMIC_*` dan `NEWSLETTER_EMPLOYER_*` pada `.env`
server mengikuti `.env.example`. Simpan password hanya pada `.env` atau secret
manager server. File `.env` tidak ikut deployment GitHub.

- Host: `smtp.office365.com`
- Port: `587`, STARTTLS diwajibkan.
- Username: alamat mailbox lengkap untuk masing-masing akun.
- `*_ENABLED=true` mengaktifkan akun tersebut. Saat profil nonaktif, pengiriman
  memakai mailer dan alamat pengirim bawaan aplikasi.

Microsoft 365 harus mengizinkan SMTP AUTH dan metode autentikasi yang digunakan
oleh mailbox. Password SMTP hanya berfungsi jika kebijakan tenant mengizinkannya.
Jika tenant mewajibkan OAuth, diperlukan integrasi OAuth atau jalur pengiriman
lain yang disetujui administrator; konfigurasi password saja tidak cukup.
Jangan menonaktifkan kebijakan keamanan organisasi untuk melewati penolakan login.

Setelah deployment, jalankan migrasi penambahan nama pengirim:

```sh
php artisan migrate --force
php artisan config:cache
php artisan queue:restart
```

Pastikan queue worker tetap berjalan melalui pengelola proses server. Konfigurasi
cache harus dapat digunakan bersama oleh seluruh worker agar batas pengiriman
per akun berlaku bersama.

Kampanye lama tanpa nama pengirim tersimpan tetap dapat dikirim menggunakan
nama pengirim bawaan. Profil yang diaktifkan tetapi belum lengkap ditolak sebelum
kampanye diantrekan. Jika server SMTP menolak login, penerima tidak ditandai
berhasil; status kegagalan tetap dicatat untuk pengiriman ulang setelah diperbaiki.

Referensi: [pengiriman aplikasi Microsoft 365](https://learn.microsoft.com/en-us/exchange/mail-flow-best-practices/how-to-set-up-a-multifunction-device-or-application-to-send-email-using-microsoft-365-or-office-365).
