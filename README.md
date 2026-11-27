# Tugas Praktikum 9 - Desain dan Pemrograman Berorientasi Objek (DPBO) 2026

## Janji
Saya Luthfi Naufal Alfareza dengan NIM 2511437 mengerjakan Tugas Praktikum 9 dalam mata kuliah Desain dan Pemrograman Berorientasi Objek (DPBO) untuk keberkahan-Nya maka saya tidak akan melakukan kecurangan seperti yang telah dispesifikasikan. Aamiin.

---

## 1. Struktur Direktori

```text
TP9DPBO2526C1/
├── dokumentasi/
│   ├── 01_kandidat_list.png
│   ├── 02_kandidat_tambah.png
│   ├── 03_kandidat_edit.png
│   ├── 04_kandidat_after_update.png
│   ├── 05_kandidat_after_delete.png
│   ├── 06_lowongan_list.png
│   ├── 07_lowongan_tambah.png
│   ├── 08_lowongan_edit.png
│   ├── 09_lowongan_after_update.png
│   └── 10_lowongan_after_delete.png
├── project/
│   ├── index.php
│   ├── lowongan.php
│   ├── mvp_db.sql
│   ├── models/
│   │   ├── DB.php
│   │   ├── Kandidat.php
│   │   ├── KontrakModel.php
│   │   ├── TabelKandidat.php
│   │   ├── Lowongan.php
│   │   ├── KontrakModelLowongan.php
│   │   └── TabelLowongan.php
│   ├── presenters/
│   │   ├── KontrakPresenter.php
│   │   ├── PresenterKandidat.php
│   │   ├── KontrakPresenterLowongan.php
│   │   └── PresenterLowongan.php
│   ├── views/
│   │   ├── KontrakView.php
│   │   ├── ViewKandidat.php
│   │   └── ViewLowongan.php
│   └── template/
│       ├── skin.html
│       ├── form.html
│       ├── skin_lowongan.html
│       └── form_lowongan.html
├── mvp_db.sql
└── README.md
```

---

## 2. Desain Program & Arsitektur MVP (Strict Passive View)

Aplikasi ini mengelola data rekrutmen karyawan yang terdiri atas dua modul mandiri: **Kandidat** (`index.php`) dan **Lowongan Pekerjaan** (`lowongan.php`). Seluruh aplikasi dibangun mengikuti pola **Model–View–Presenter (MVP)** varian **Strict Passive View** dengan komunikasi berbasis *interface* (*contract*).

```mermaid
flowchart LR
    IDX["index.php"] --> KP1["KontrakPresenter"]
    LOW["lowongan.php"] --> KP2["KontrakPresenterLowongan"]
    PK["PresenterKandidat"] -.implements.-> KP1
    PL["PresenterLowongan"] -.implements.-> KP2
    PK --> KM1["KontrakModel"]
    PK --> KV["KontrakView"]
    PL --> KM2["KontrakModelLowongan"]
    PL --> KV
    TK["TabelKandidat"] -.implements.-> KM1
    TL["TabelLowongan"] -.implements.-> KM2
    TK --> DB["DB (PDO)"]
    TL --> DB
    VK["ViewKandidat"] -.implements.-> KV
    VL["ViewLowongan"] -.implements.-> KV
    VK --> TPL["template/*.html"]
    VL --> TPL
```

### Pembagian Komponen

1. **Model (`project/models/`)**
   - `DB.php`: mengelola koneksi PDO MySQL (`mvp_kandidat_db`) serta helper `executeQuery()` (*prepared statements*) dan `getAllResult()`.
   - **Modul Kandidat:** entitas `Kandidat`, kontrak `KontrakModel`, dan implementasi `TabelKandidat` (`getAllKandidat`, `getKandidatById`, `addKandidat`, `updateKandidat`, `deleteKandidat`).
   - **Modul Lowongan:** entitas `Lowongan`, kontrak `KontrakModelLowongan`, dan implementasi `TabelLowongan` (`getAllLowongan`, `getLowonganById`, `addLowongan`, `updateLowongan`, `deleteLowongan`).
2. **Presenter (`project/presenters/`)**
   - `KontrakPresenter` & `PresenterKandidat`: mengambil data kandidat dari `KontrakModel`, menghitung total data, merakit HTML baris tabel `<tr>...</tr>` melalui `buildRowHtml()`, memvalidasi input (trim teks, rentang `skorTes` 0–100, `pengalamanTahun >= 0`), dan meneruskan string siap tampil ke `KontrakView`.
   - `KontrakPresenterLowongan` & `PresenterLowongan`: mengambil data lowongan dari `KontrakModelLowongan`, merakit baris tabel beserta badge status (`Dibuka`/`Ditutup`) via `buildRowHtml()`, merakit elemen `<option>` status via `buildStatusOptionsHtml()`, memvalidasi input (`kuota >= 1`, whitelist status), lalu memanggil `KontrakView`.
3. **View (`project/views/` & `project/template/`)**
   - `KontrakView` digunakan bersama oleh `ViewKandidat` dan `ViewLowongan`.
   - **Strict Passive View:** tidak ada `require_once` Model/Entity, tidak ada `foreach`, dan tidak ada `count()` di dalam `project/views/`. View hanya memuat template HTML dan mengganti *placeholder token* (`{{TABLE_ROWS}}`, `{{TOTAL_DATA}}`, `{{FORM_TITLE}}`, `{{STATUS_OPTIONS}}`, dst.).

---

## 3. Desain Database (`mvp_db.sql`)

Database `mvp_kandidat_db` menggunakan engine `InnoDB` dengan dua tabel mandiri bertema rekrutmen/HR:

1. **`kandidat`**
   - `id` (`INT`, PK, `AUTO_INCREMENT`)
   - `nama` (`VARCHAR(100)`, `NOT NULL`)
   - `posisi` (`VARCHAR(100)`, `NOT NULL`)
   - `domisili` (`VARCHAR(100)`, `NOT NULL`)
   - `skorTes` (`INT`, `NOT NULL`, default `0`) — diurutkan `DESC` pada halaman daftar
   - `pengalamanTahun` (`INT`, `NOT NULL`, default `0`)

2. **`lowongan`** *(tabel baru)*
   - `id` (`INT`, PK, `AUTO_INCREMENT`)
   - `judulPosisi` (`VARCHAR(100)`, `NOT NULL`)
   - `departemen` (`VARCHAR(100)`, `NOT NULL`)
   - `lokasi` (`VARCHAR(100)`, `NOT NULL`)
   - `kuota` (`INT`, `NOT NULL`, default `1`)
   - `status` (`ENUM('Dibuka','Ditutup')`, `NOT NULL`, default `'Dibuka'`) — diurutkan agar status `Dibuka` tampil lebih dulu

### Cara Menjalankan
1. Import file `mvp_db.sql` ke MySQL / phpMyAdmin (otomatis membuat database `mvp_kandidat_db`, tabel `kandidat`, tabel `lowongan`, dan data awal).
2. Letakkan folder `project/` di `htdocs/` (XAMPP/LAMPP) atau jalankan PHP built-in server dari dalam `project/`:
   ```bash
   php -S localhost:8000 -t project
   ```
3. Akses halaman **Kandidat** di `http://localhost:8000/index.php` dan **Lowongan** di `http://localhost:8000/lowongan.php`.

---

## 4. Penjelasan Alur Program

1. **Menampilkan Daftar (Read):**
   - Pengguna membuka `index.php` (Kandidat) atau `lowongan.php` (Lowongan) melalui navigasi tab di bagian atas halaman.
   - Entry point memanggil `tampilkanKandidat()` / `tampilkanLowongan()` pada Presenter.
   - Presenter mengambil daftar entitas dari Model, menghitung total baris, merakit markup `<tr>...</tr>`, lalu mengirimnya ke View untuk disisipkan ke template HTML.
2. **Menambah Data (Create):**
   - Pengguna menekan tombol `+ Tambah Kandidat` (`index.php?screen=add`) atau `+ Tambah Lowongan` (`lowongan.php?screen=add`).
   - Presenter memanggil `renderForm()` dengan `action="tambah"`. Saat form dikirim via `POST`, entry point memanggil `tambahKandidat()` / `tambahLowongan()`, Presenter memvalidasi input, Model mengeksekusi query `INSERT` (*prepared statement*), lalu aplikasi melakukan redirect (pola Post/Redirect/Get).
3. **Mengubah Data (Update):**
   - Pengguna menekan tombol `Edit` (`?screen=edit&id={id}`).
   - Presenter mengambil 1 entitas via `getKandidatById()` / `getLowonganById()`, menyiapkan array *prefill* (termasuk `<option selected>` untuk status lowongan), lalu menampilkannya lewat View. Pengiriman form `POST` (`action="ubah"`) menjalankan query `UPDATE` dan redirect kembali ke daftar.
4. **Menghapus Data (Delete):**
   - Pengguna menekan tombol `Hapus` (konfirmasi dialog browser) yang mengirimkan form `POST` (`action="hapus"`, `id={id}`).
   - Presenter meneruskan `id` ke Model untuk mengeksekusi query `DELETE` (*prepared statement*), lalu redirect kembali ke halaman daftar.

---

## 5. Dokumentasi

Dokumentasi screenshot pengujian CRUD pada kedua modul disimpan di folder `dokumentasi/`:

### Modul Kandidat (`index.php`)

1. **Read — Daftar Kandidat Awal (5 Data, Urut Skor Tes Tertinggi)**
   ![Daftar Kandidat Awal](dokumentasi/01_kandidat_list.png)

2. **Create — Form Tambah Kandidat Baru**
   ![Form Tambah Kandidat](dokumentasi/02_kandidat_tambah.png)

3. **Update — Form Ubah Data Kandidat (Prefill Data)**
   ![Form Edit Kandidat](dokumentasi/03_kandidat_edit.png)

4. **Hasil Create & Update pada Daftar Kandidat (6 Data)**
   ![Daftar Kandidat Setelah Update](dokumentasi/04_kandidat_after_update.png)

5. **Delete — Daftar Kandidat Setelah Hapus (Kembali ke 5 Data)**
   ![Daftar Kandidat Setelah Delete](dokumentasi/05_kandidat_after_delete.png)

### Modul Lowongan (`lowongan.php`)

1. **Read — Daftar Lowongan Awal (5 Data, Status Dibuka di Atas)**
   ![Daftar Lowongan Awal](dokumentasi/06_lowongan_list.png)

2. **Create — Form Tambah Lowongan Baru**
   ![Form Tambah Lowongan](dokumentasi/07_lowongan_tambah.png)

3. **Update — Form Ubah Data Lowongan (Prefill Data & Dropdown Status)**
   ![Form Edit Lowongan](dokumentasi/08_lowongan_edit.png)

4. **Hasil Create & Update pada Daftar Lowongan (Status Berubah ke Ditutup)**
   ![Daftar Lowongan Setelah Update](dokumentasi/09_lowongan_after_update.png)

5. **Delete — Daftar Lowongan Setelah Hapus (Kembali ke 5 Data)**
   ![Daftar Lowongan Setelah Delete](dokumentasi/10_lowongan_after_delete.png)
