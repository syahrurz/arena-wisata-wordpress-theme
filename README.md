# Fresh Consultant: Tema WordPress Program Pelatihan

Tema WordPress klasik (PHP) untuk halaman program pelatihan Fresh Consultant. Dibuat untuk tes **Fullstack Website Developer di PT Arena Wisata Mandiri**, berdasarkan tiga desain yang diberikan (Design 1.1, 1.2, 1.3).

![Tampilan tema](screenshot.jpg)

## Fitur

**Daftar pelatihan** (Design 1.1)
- Hero dengan kotak pencarian.
- Filter kategori, metode, dan lokasi. Filter langsung diterapkan saat pilihan diubah, dan ada tautan "Reset filter".
- Pelatihan dibagi ke dua bagian, Sertifikasi dan Non Sertifikasi, lalu dipaginasi.
- Halaman yang sama dipakai untuk beranda, arsip `/pelatihan/`, dan halaman taksonomi `/kategori/…`, `/metode/…`, `/lokasi/…`.
- Ada tampilan khusus bila hasil pencarian atau filter kosong.

**Detail pelatihan** (Design 1.2)
- Hero dengan tanggal, metode, dan lokasi.
- Tab bagian (Overview, Kurikulum, Persyaratan, Fasilitas, Training Method, Jadwal) yang menempel di atas saat halaman digulir dan menandai bagian yang sedang dibaca.
- Modul dikelompokkan, ada daftar persyaratan, fasilitas, metode pelatihan, dan tabel jadwal.
- Form pendaftaran singkat di samping yang ikut menempel saat digulir.
- Garis progres baca dan daftar pelatihan terkait.

**Pendaftaran** (Design 1.3)
- Form tiga langkah dengan indikator langkah.
- Setiap langkah divalidasi sebelum lanjut.
- Isian disimpan sementara (draft) di `sessionStorage`, jadi tidak hilang saat halaman dimuat ulang.
- Judul pelatihan otomatis terisi bila datang dari halaman detail (`?judul=…`).
- Setelah terkirim muncul panel sukses dengan tombol "Daftarkan Pelatihan Lain".

**Validasi dan notifikasi** (nilai tambah)
- Validasi di browser dan di server memakai aturan yang sama (`fc_form_fields()` dikirim ke JavaScript).
- Pesan error tampil di bawah tiap kolom, kolom yang salah bergetar, dan fokus pindah ke kolom pertama yang salah.
- Notifikasi toast untuk hasil kirim, error, dan draft yang dipulihkan.
- Form dikirim lewat AJAX. Tanpa JavaScript, form tetap bekerja lewat `admin-post.php`.
- Keamanan: nonce, honeypot anti-spam, sanitasi semua input, dan batas panjang tiap kolom.

**Admin**
- Tipe konten **Pelatihan** dengan taksonomi Kategori, Metode, Lokasi, dan kotak "Detail Pelatihan".
- Setiap pendaftaran disimpan sebagai entri **Pendaftaran** di menu admin (hanya baca) dan juga dikirim ke email admin lewat `wp_mail`.
- Teks hero, data perusahaan, kontak, dan tautan media sosial bisa diubah di Customizer.

**Efek dan aksesibilitas**
- Kartu muncul bertahap saat digulir.
- Transisi gambar kartu ke halaman detail memakai View Transitions.
- Header berubah saat digulir dan ada tombol kembali ke atas.
- Ada tautan "Lewati ke konten", fokus keyboard terlihat, dan submenu bisa dibuka dengan keyboard.
- Label dan `aria-live` dipasang di form.
- Semua animasi dimatikan bila pengguna memilih *reduce motion*.

Semua efek ditulis dengan CSS dan JavaScript biasa, tanpa library tambahan (tanpa jQuery, tanpa build step).

## Kebutuhan

- WordPress 6.3 atau lebih baru
- PHP 7.4 atau lebih baru (diuji di PHP 8.2)
- MySQL / MariaDB

## Cara install

1. Masuk ke folder `wp-content/themes/` di instalasi WordPress, lalu clone repo ini:
   ```bash
   git clone https://github.com/syahrurz/arena-wisata-wordpress-theme.git
   ```
   Cara lain: unduh ZIP repo ini lalu unggah lewat **Tampilan → Tema → Tambah Baru → Unggah Tema**.
2. Aktifkan tema **Fresh Consultant** di **Tampilan → Tema**.
3. Saat pertama kali diaktifkan, tema otomatis membuat isi demo:
   - 28 pelatihan: 14 Sertifikasi dan 14 Non Sertifikasi, lengkap dengan kategori, metode, lokasi, dan detailnya.
   - Halaman Beranda, Tentang Kami, Artikel, Aktivitas, Kontak, dan Pendaftaran Pelatihan.
   - Menu Utama (dengan submenu Pelatihan) dan Menu Footer.
   - Beranda statis dan URL rapi `/%postname%/`, bila situs masih memakai URL bawaan.

   Impor ini hanya berjalan sekali dan tidak pernah menghapus atau menimpa konten yang sudah ada.
4. Bila `/pelatihan/` menampilkan 404, buka **Pengaturan → Permalink** lalu klik **Simpan** sekali.

## Cara pakai

**Menambah pelatihan:** buka **Pelatihan → Tambah Pelatihan**, isi judul, deskripsi, dan gambar unggulan. Bila gambar kosong, tema memakai foto bawaan. Setelah itu isi kotak **Detail Pelatihan**:

| Kolom | Isi |
|---|---|
| Jenis | Sertifikasi atau Non Sertifikasi. Menentukan bagian di halaman daftar. |
| Tanggal mulai / selesai | Ditampilkan ringkas, misalnya "2 - 4 September 2026". |
| Keterangan sertifikat | Contoh: "Termasuk Sertifikat Kompetensi KEMNAKER RI". Kosongkan bila tidak ada. |
| Modul | Satu modul per baris. Baris yang diawali `#` menjadi nama kelompok, misalnya `# Kelompok Dasar`. |
| Persyaratan, Fasilitas, Training method | Satu item per baris. |
| Jadwal | Satu jadwal per baris dengan format `Tanggal \| Tempat \| Kota`. |

Pilih juga Kategori, Metode, dan Lokasi di samping editor.

**Melihat pendaftar:** menu **Pendaftaran** di admin.

**Mengubah teks dan kontak:** **Tampilan → Sesuaikan → Fresh Consultant**. Isinya teks dan gambar hero, nama perusahaan, alamat, telepon, email, dan tautan media sosial. Logo berwarna bisa diganti di **Identitas Situs**.

**Halaman pendaftaran:** halaman mana pun bisa dipakai dengan memilih template **Pendaftaran Pelatihan** di pengaturan halaman.

## Struktur

```
├── style.css                 Header tema + semua CSS (token, layout, komponen, responsif, animasi)
├── functions.php             Setup tema, memuat CSS/JS, data untuk JavaScript (fcData)
├── header.php / footer.php   Header (menu, pencarian, menu mobile) dan footer
├── front-page.php            Beranda → daftar pelatihan
├── archive-pelatihan.php     Arsip /pelatihan/
├── taxonomy.php              Halaman kategori / metode / lokasi
├── single-pelatihan.php      Detail pelatihan
├── index.php                 Cadangan untuk artikel dan halaman lain
├── page-templates/
│   └── pendaftaran.php       Form pendaftaran tiga langkah
├── template-parts/
│   ├── listing.php           Hero, filter, dan daftar pelatihan (dipakai 3 halaman di atas)
│   ├── card-pelatihan.php    Kartu satu pelatihan
│   └── field.php             Satu kolom form (label, input, pesan error)
├── inc/
│   ├── post-types.php        Tipe konten Pelatihan + 3 taksonomi
│   ├── meta-boxes.php        Kotak "Detail Pelatihan" di editor
│   ├── form-handler.php      Aturan form, validasi server, simpan pendaftaran, kirim email
│   ├── customizer.php        Pengaturan di Customizer
│   ├── template-tags.php     Fungsi bantu: ikon SVG, tanggal, logo, URL pendaftaran
│   └── demo-content.php      Isi demo saat tema diaktifkan
├── assets/
│   ├── js/main.js            Semua interaksi (vanilla JS)
│   └── img/                  Logo, foto, dan logo sertifikasi
└── tests/
    └── validation-check.php  Uji validasi form di server
```

## Pengujian

**Uji validasi server**, dijalankan dari folder WordPress (butuh WP-CLI):

```bash
wp eval-file wp-content/themes/arena-wisata-wordpress-theme/tests/validation-check.php
```

Bila folder tema diberi nama lain, sesuaikan nama folder di perintah itu. Uji ini mencakup 11 kasus: data benar, semua kolom kosong, nama berisi angka, email dan nomor HP salah, tanggal lewat, dan seterusnya. Hasil terakhir: 11/11 OK. Uji ini tidak menyimpan data apa pun.

**Pengecekan lain yang sudah dilakukan:**
- `php -l` pada semua file PHP dan `node --check` pada `main.js`: tanpa error.
- Uji manual di browser pada lebar 1440 px untuk beranda, taksonomi, detail, pendaftaran, artikel, halaman biasa, pencarian, hasil kosong, dan 404. Beranda, detail, pendaftaran, dan artikel juga diuji pada 768 dan 375 px.
- Alur form: kirim kosong, kirim salah, kirim benar, pindah langkah maju dan mundur, pemulihan draft, panel sukses, dan form singkat di halaman detail.
- Menu mobile, pencarian (termasuk tombol Esc), filter otomatis, tab yang menempel, dan penanda tab aktif.
- Tidak ada error PHP di `debug.log` dan tidak ada error di console browser saat pemakaian normal.

## Catatan dan keputusan

- **Foto hero:** foto hero di file desain sudah tertimpa teks dan menu, jadi tidak bisa dipotong bersih. Sebagai gantinya dipakai foto pekerja dari desain halaman detail, dengan lapisan gelap. Foto bisa diganti lewat Customizer.
- **Typo di desain:** "Lengkapi *date* secara bertahap" ditulis "Lengkapi *data* secara bertahap".
- **Kontras warna:** abu-abu teks kecil `#9ca3af` di desain diganti `#6b7280` supaya lolos kontras WCAG AA.
- **Langkah 2 dan 3 pendaftaran:** desain hanya menampilkan langkah 1, jadi langkah 2 dan 3 dirancang mengikuti gaya yang sama.
- **Tampilan mobile:** desain hanya untuk desktop. Versi tablet dan mobile adalah interpretasi saya, dengan susunan konten mengikuti urutan baca desain.
- **Tanpa dependency:** tidak ada plugin, framework CSS, atau library JS. Tema cukup diaktifkan dan langsung berjalan.

## Penggunaan AI

Dalam pengembangan tema ini, saya menggunakan **Claude Code (Claude Opus)** sebagai alat bantu coding. Saya tetap memegang peran dalam memahami kebutuhan proyek, menentukan arah implementasi, meninjau kode, dan memastikan hasil akhirnya sesuai dengan desain serta fungsi yang dibutuhkan.

Claude Code membantu proses teknis, terutama saat menulis atau menyesuaikan bagian kode, menelusuri penyebab bug, mengevaluasi alternatif implementasi, dan menyiapkan pengujian. Hasil bantuannya tidak langsung dianggap benar; setiap perubahan ditinjau dan diperiksa kembali sebelum diterapkan.

### Alur pengembangan

Tema ini dikembangkan melalui 8 tahap agar pekerjaan dapat diperiksa secara bertahap:

1. Inspeksi desain
2. Fondasi tema
3. Layout inti
4. Desain utama
5. Responsif
6. Fungsionalitas
7. Testing & optimasi
8. Dokumentasi

Pada setiap tahap, saya menentukan kebutuhan dan prioritas pekerjaan, kemudian meninjau hasil implementasinya sebelum melanjutkan ke tahap berikutnya. Saya juga menetapkan beberapa batasan selama proses pengembangan:

- Perubahan harus mengacu pada desain dan kebutuhan proyek, bukan sekadar preferensi AI.
- Fitur yang sudah ada perlu dipertahankan saat dilakukan pembangunan ulang atau refactoring.
- Dependency tambahan tidak digunakan tanpa alasan teknis yang jelas.
- Perubahan kode dan hasil pengujian perlu diperiksa sebelum diterima.
- Commit dan push Git saya lakukan sendiri secara manual.

### Kontribusi saya

Fokus utama saya dalam proyek ini adalah pengembangan website dan implementasi teknis. Saya terlibat dalam proses coding sekaligus memastikan setiap bagian bekerja sesuai kebutuhan. Kontribusi saya mencakup:

- **Menerjemahkan desain menjadi kebutuhan teknis.** Saya mempelajari tiga desain yang diberikan, lalu menggunakannya sebagai acuan untuk struktur halaman, komponen, dan perilaku antarmuka.
- **Menentukan alur dan fungsi website.** Saya menetapkan alur dari daftar pelatihan, detail pelatihan, hingga formulir pendaftaran, termasuk kebutuhan pengelolaan data dari dashboard WordPress.
- **Mengarahkan implementasi.** Saya menentukan prioritas fitur dan perilaku yang perlu dibuat, seperti Customizer, metadata pelatihan, validasi formulir, notifikasi, serta tampilan responsif.
- **Meninjau dan memperbaiki kode.** Saya memeriksa hasil implementasi, mengidentifikasi bagian yang belum sesuai, lalu mengarahkan penyesuaian atau perbaikan.
- **Memeriksa hasil di browser.** Saya meninjau tampilan dan alur penggunaan pada beberapa ukuran layar serta mengecek kembali fitur setelah perubahan dilakukan.
- **Mengelola perubahan proyek.** Saya memeriksa perubahan file dan menangani proses Git, termasuk commit dan push.

### Bantuan Claude Code

Claude Code digunakan sebagai pendamping selama proses pengembangan, khususnya untuk:

- Membantu menulis dan menyesuaikan kode PHP, CSS, dan JavaScript berdasarkan kebutuhan serta arahan implementasi.
- Membantu menganalisis struktur tema dan menelusuri penyebab masalah.
- Memberikan alternatif perbaikan, refactoring, dan optimasi kode untuk ditinjau sebelum diterapkan.
- Membantu menyiapkan data demo, skrip pengujian validasi, serta dokumentasi proyek.
- Membantu menjalankan pemeriksaan teknis dan pengujian browser pada beberapa ukuran layar.

Dengan pembagian ini, AI berperan sebagai alat bantu dalam proses coding, bukan sebagai pengganti keputusan teknis dan tanggung jawab saya terhadap hasil proyek. Saya tetap perlu memahami kode yang digunakan agar dapat menjelaskan, mengevaluasi, dan melakukan perubahan ketika dibutuhkan.

### Masalah yang ditemukan dan diperbaiki

Selama proses pengembangan dan pengujian, beberapa masalah yang ditemukan antara lain:

- **404 di `/pelatihan/`:** terjadi saat tema diaktifkan lewat WP-CLI karena aturan URL belum terdaftar. Diperbaiki di `inc/demo-content.php`.
- **Berat font:** belum sesuai desain, lalu disesuaikan.
- **Kolom pencarian di mobile:** mengecil dan tertutup. Diperbaiki.
- **Tanggal berbahasa Inggris:** muncul di situs uji karena bahasa situsnya belum Indonesia. Ini masalah pengaturan situs uji, bukan masalah tema.
- **Fitur versi pertama yang hilang:** tab dan form yang menempel, getar pada kolom error, panel sukses pendaftaran, dan notifikasi. Fitur tersebut dikembalikan dan diperiksa kembali dengan membandingkan kedua versi pada lebar 1440, 768, dan 375 px.

## Lisensi

GPL-2.0-or-later, sama dengan WordPress.
