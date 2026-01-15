# Project_UAS_Web

Nama: Muhamad Rizki Wahyu Saputra

NIM: 312410534

Kelas: TI.24.A5

Mata Kuliah: Pemograman Web 1

# Project UAS Pemrograman Web  
## Sistem Informasi Data Mahasiswa Berbasis Web

---

## Deskripsi Aplikasi
Aplikasi Sistem Informasi Data Mahasiswa merupakan aplikasi berbasis web
yang digunakan untuk mengelola data mahasiswa secara terstruktur dan
terkomputerisasi. Aplikasi ini dibuat menggunakan PHP Native dengan konsep
modular dan routing aplikasi menggunakan `.htaccess`.

Aplikasi ini dilengkapi dengan sistem login berbasis role (Admin dan User),
serta fitur CRUD (Create, Read, Update, Delete), pencarian data, dan
pagination dengan tampilan responsive (mobile first).

---

## Tujuan Pembuatan Aplikasi
- Memenuhi tugas Project Ujian Akhir Semester (UAS) mata kuliah Pemrograman Web
- Menerapkan konsep pemrograman web modular
- Mengimplementasikan sistem login dengan hak akses berbeda
- Mengelola data mahasiswa secara efektif dan efisien
- Menghasilkan aplikasi web dengan tampilan yang responsive

---

## Teknologi yang Digunakan
- PHP Native
- MySQL / MariaDB
- Bootstrap 5
- Apache Web Server
- Routing menggunakan `.htaccess`

---

## Struktur Direktori Project
```txt
project_uas/
├── assets/
│ └── style.css
├── config/
│ └── database.php
├── data/
│ ├── add.php
│ ├── edit.php
│ └── delete.php
├── layout/
│ ├── header.php
│ └── footer.php
├── modules/
│ └── auth/
│ ├── login.php
│ └── logout.php
├── .htaccess
├── index.php
├── dashboard.php
└── mahasiswa.php
```

---

## Sistem Login & Hak Akses
Aplikasi memiliki dua jenis pengguna, yaitu **Admin** dan **User**.

### Admin
- Login ke sistem
- Mengelola data mahasiswa (tambah, edit, hapus)
- Melihat seluruh data mahasiswa

### User
- Login ke sistem
- Melihat data mahasiswa (read only)
- Tidak memiliki akses untuk mengubah data

---

## Fitur Aplikasi

### 1️⃣ Login & Logout
Fitur login digunakan untuk mengautentikasi pengguna sebelum mengakses sistem.
Logout digunakan untuk mengakhiri sesi pengguna.

<img width="1852" height="720" alt="image" src="https://github.com/user-attachments/assets/21b45247-fd4e-459f-81d9-b63a58949f46" />

---

### 2️⃣ Dashboard
Halaman dashboard menampilkan informasi umum aplikasi, seperti jumlah total
mahasiswa dan informasi role pengguna yang sedang login.

<img width="1748" height="607" alt="image" src="https://github.com/user-attachments/assets/22bec81e-b94d-4313-ad07-71d8119ab7e8" />

---

### 3️⃣ Data Mahasiswa
Halaman data mahasiswa menampilkan seluruh data mahasiswa dalam bentuk tabel.
Data dapat diakses oleh admin dan user dengan hak akses yang berbeda.

<img width="1771" height="823" alt="image" src="https://github.com/user-attachments/assets/73b47b58-12cb-48f5-9684-ed9423e10b69" />

---

### 4️⃣ CRUD Data Mahasiswa
Fitur CRUD digunakan untuk mengelola data mahasiswa.

- **Create**: Menambahkan data mahasiswa baru
- **Read**: Menampilkan data mahasiswa
- **Update**: Mengubah data mahasiswa
- **Delete**: Menghapus data mahasiswa

Fitur ini **hanya dapat diakses oleh Admin**.

Tambah Data Mahasiswa
<img width="1719" height="853" alt="image" src="https://github.com/user-attachments/assets/8232fabe-8673-4e91-b5cc-19c1d1ae8153" />

Edit Data Mahasiswa
<img width="1717" height="852" alt="image" src="https://github.com/user-attachments/assets/1f2e8ad6-90d1-494e-983e-0cf55942c6e0" />

Hapus Data Mahasiswa
<img width="1749" height="397" alt="image" src="https://github.com/user-attachments/assets/44bb2610-70e1-47da-9895-c5f83448e736" />

---

### 5️⃣ Pencarian Data
Fitur pencarian digunakan untuk mencari data mahasiswa berdasarkan
NIM atau nama mahasiswa sehingga memudahkan pengguna dalam menemukan data.

Pencarian Data
<img width="1692" height="493" alt="image" src="https://github.com/user-attachments/assets/a78b1262-5d00-4ebe-8c54-7dac508e9298" />

---

### 6️⃣ Pagination
Pagination digunakan untuk membagi data mahasiswa ke dalam beberapa halaman
agar tampilan lebih rapi dan mudah dibaca, serta menyesuaikan jumlah data
yang tersedia.

---

## Tampilan Responsive
Aplikasi dirancang dengan konsep **mobile first** menggunakan Bootstrap,
sehingga dapat diakses dengan baik pada berbagai ukuran layar, baik
perangkat desktop maupun mobile.

---

## Cara Menjalankan Aplikasi
1. Clone repository ini
2. Letakkan folder project di direktori `htdocs`
3. Import database `project_uas`
4. Jalankan aplikasi melalui browser:



