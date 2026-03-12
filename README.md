## Dokumentasi Program
Sistem Pengaduan Masyarakat 
1. Deskripsi Program
Program Sistem Pengaduan Masyarakat merupakan aplikasi berbasis web yang dibuat menggunakan bahasa pemrograman PHP dengan konsep Object Oriented Programming (OOP) dan arsitektur Model View Controller (MVC). Sistem ini digunakan untuk mempermudah masyarakat dalam menyampaikan laporan atau pengaduan serta membantu petugas dalam mengelola dan menindaklanjuti laporan tersebut secara terstruktur.
Program ini memiliki beberapa fitur utama seperti login petugas, pengelolaan data pengaduan, pemberian tanggapan terhadap laporan, serta penyimpanan data ke dalam database MySQL. Dengan adanya sistem ini, proses pengelolaan pengaduan masyarakat dapat dilakukan dengan lebih efektif, terorganisir, dan terdokumentasi dengan baik.
2. Struktur Direktori Program
Struktur folder program pengaduan-main disusun menggunakan konsep MVC sebagai berikut:
pengaduan-main
```
│
├── app
│   ├── controllers
│   │   ├── Admin.php
│   │   ├── Login.php
│   │
│   ├── models
│   │   ├── Aduan_model.php
│   │   ├── Petugas_model.php
│   │
│   ├── views
│   │   ├── admin
│   │   ├── templates
│   │
│   ├── core
│   │   ├── Controller.php
│   │   ├── Database.php
│   │
│   └── config
│       ├── config.php
│
└── public
    ├── index.php

```
## Penjelasan Struktur
```
controllers : Mengatur alur logika program
models : Mengelola data dan database
views : Menampilkan antarmuka pengguna
core : Komponen inti sistem
config : Konfigurasi aplikasi
public : Entry point aplikasi
```
