# Tugas Pertemuan 11 - Exploratory Data Analysis (EDA) Kelulusan Mahasiswa

## Identitas

* Nama : Setio Permadi
* NIM : 411232072
* Mata Kuliah : Grafik dan Virtualisasi Data
* Pertemuan : 11

---

## Deskripsi

Project ini merupakan implementasi Exploratory Data Analysis (EDA) untuk menganalisis pola kelulusan mahasiswa berdasarkan data akademik yang tersedia. Analisis dilakukan menggunakan Laravel dengan visualisasi data untuk membantu menemukan hubungan antar variabel yang mempengaruhi kelulusan mahasiswa.

Analisis yang dilakukan meliputi:

* Pola titik (Scatter Plot)
* Distribusi kelulusan mahasiswa
* Analisis korelasi antar variabel
* Rata-rata IPK mahasiswa
* Rata-rata kehadiran mahasiswa
* Identifikasi anomali (outlier)
* Visualisasi data kelulusan mahasiswa

---

## Teknologi yang Digunakan

* Laravel
* PHP
* MySQL
* Chart.js

---

## Struktur Data

Dataset mahasiswa berisi informasi:

* IPK
* Kehadiran
* SKS Lulus
* Kelulusan Tepat Waktu

---

## Cara Menjalankan Project

1. Clone repository

```bash
git clone https://github.com/setiorajinbelajar/Grafik-Virtualisasi.git
```

2. Masuk ke folder project

```bash
cd Grafik-Virtualisasi
```

3. Install dependency

```bash
composer install
```

4. Copy file environment

```bash
copy .env.example .env
```

5. Atur koneksi database pada file `.env`

6. Import database SQL ke MySQL

7. Jalankan aplikasi

```bash
php artisan serve
```

8. Buka browser

```text
http://127.0.0.1:8000/praktikum-eda
```

---

## Fitur Dashboard

* Dashboard Ringkasan Data Mahasiswa
* Scatter Plot Kelulusan Mahasiswa
* Distribusi Kelulusan
* Analisis Korelasi
* Analisis Anomali (Outlier)
* Tabel Data Mahasiswa

---

## Repository

https://github.com/setiorajinbelajar/Grafik-Virtualisasi

---

## Link Bukti Berhasil Running

https://drive.google.com/file/d/1ua8jzRpsppnaqtbaAbuczoZsBZHk4sD3/view?usp=sharing
