# Scholarship Registration

Sistem pendaftaran beasiswa berbasis Laravel. Memuat pilihan beasiswa, form
pendaftaran, upload berkas, dan halaman hasil pendaftaran berbasis session.

## Fitur

- Pilihan beasiswa akademik dan non-akademik
- Validasi form di server
- Upload berkas PDF/JPG/PNG
- Daftar hasil pendaftaran per session browser
- Lihat berkas upload melalui route aplikasi

## Teknologi

- PHP 8.3 + Laravel 13
- Vite + Tailwind CSS + Flowbite
- Simple Datatables

## Instalasi

1. composer install
2. Salin .env.example menjadi .env
3. php artisan key:generate
4. Atur konfigurasi database di .env
5. php artisan migrate
6. npm install

## Menjalankan (dev)

- php artisan serve
- npm run dev

Atau gunakan script:

- composer run setup
- composer run dev

## Rute utama

- /pilihan-beasiswa
- /daftar (GET/POST)
- /hasil
- /berkas/{filename}

## Catatan

- Data pendaftaran disimpan di session, bukan database.
- Berkas upload disimpan di storage/app/public/scholarship-documents.
- Aturan IPK dan daftar beasiswa dapat diubah di ScholarshipController.
