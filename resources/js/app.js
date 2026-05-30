/*
|--------------------------------------------------------------------------
| Program: Frontend Bootstrap
|--------------------------------------------------------------------------
| Deskripsi   : Mengaktifkan komponen Flowbite dan DataTables di halaman hasil.
| Initial     : DOM sudah dimuat oleh browser dan asset Vite sudah masuk.
| Final       : Tabel hasil punya fitur search, sort, pagination, dan label lokal.
| Author      : Rayhan Safar
| Versi/Tgl   : v1.0 / 2026-05-30
*/

import "flowbite";
import { DataTable } from "simple-datatables";
import "simple-datatables/dist/style.css";

/**
 * Deskripsi : Menyiapkan DataTables kalau tabel hasil ada di halaman.
 * Initial   : Browser berada di halaman apa pun dalam aplikasi.
 * Final     : DataTables aktif hanya pada halaman yang punya #registrations-table.
 * Author    : Rayhan Safar
 * Versi/Tgl : v1.0 / 2026-05-30
 */
document.addEventListener("DOMContentLoaded", () => {
    const registrationsTable = document.getElementById("registrations-table");

    // Cek apakah elemen tabel hasil ada di halaman. Kalau tidak, jangan inisialisasi DataTables.
    if (!registrationsTable) {
        return;
    }

    // Inisialisasi DataTables dengan opsi pencarian, pengurutan, pagination, dan label lokal.
    new DataTable(registrationsTable, {
        searchable: true,
        sortable: true,
        perPage: 5,
        perPageSelect: [5, 10, 15, 20],
        labels: {
            placeholder: "Cari pendaftar...",
            perPage: "data per halaman",
            noRows: "Tidak ada data pendaftaran",
            info: "Menampilkan {start} sampai {end} dari {rows} data",
            noResults: "Data tidak ditemukan",
        },
    });
});
