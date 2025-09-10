# ⚡ PLN Dashboard Monitoring

Dashboard web untuk memantau **gangguan distribusi listrik PLN** secara real-time. Dibangun dengan **Laravel**, **Bootstrap 5**, dan **Chart.js**.

---

## ✨ Fitur Utama

* 📊 **Statistik Gangguan**

  * Total gangguan
  * Gangguan selesai
  * Gangguan dalam proses

* 🥧 **Visualisasi Data**

  * Pie chart status gangguan (Selesai vs Proses)
  * Tabel interaktif dengan filter bulan & tahun

* 📝 **Manajemen Data**

  * Tambah gangguan baru
  * Edit data gangguan via modal popup
  * Hapus data dengan konfirmasi

* 🎨 **UI/UX**

  * Skema warna sesuai brand **PLN**
  * Efek glossy & animasi hover
  * Responsif & modern design

---

## 🚀 Tech Stack

* **Laravel** – Backend & MVC
* **Bootstrap 5** – Styling & layout
* **Chart.js** – Data visualization
* **DataTables** – Table interaktif

---

## 📂 Struktur Project

```
pln_dashboard/
│-- app/Http/Controllers/   # Controller (GangguanController)
│-- resources/views/        # Blade templates (dashboard)
│-- routes/web.php          # Route utama
│-- public/                 # Aset publik (CSS, JS, dll)
│-- database/migrations/    # Struktur database
```

---

## 📸 Preview

![Preview Dashboard](https://dummyimage.com/900x400/14a2ba/ffffff\&text=PLN+Dashboard+Preview)

---

## ⚙️ Cara Menjalankan

1. Clone repo:

   ```bash
   git clone https://github.com/username/pln_dashboard.git
   cd pln_dashboard
   ```
2. Install dependencies:

   ```bash
   composer install
   npm install && npm run dev
   ```
3. Konfigurasi file `.env` untuk database.
4. Jalankan migrasi:

   ```bash
   php artisan migrate
   ```
5. Run server lokal:

   ```bash
   php artisan serve
   ```
6. Akses di browser → `http://127.0.0.1:8000/dashboard`

---

## 👨‍💻 Author

Dibuat untuk keperluan pembelajaran & simulasi proyek PLN.

---

⚡ "Memonitor listrik, menjaga nyala terang Indonesia."