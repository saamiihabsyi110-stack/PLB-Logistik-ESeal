# Sistem Logistik Lintas Batas (PLB) & E-Seal Terintegrasi - Kelompok 8
**Arsitektur Modular PHP & MySQL Database**

> [!IMPORTANT]
> **PANDUAN STANDAR PENGEMBANGAN MULTI-DEVELOPER (SOP)**:  
> Untuk menjaga alur bisnis, aturan pabean CEISA 4.0, telemetri E-Seal IoT, dan database tetap konsisten di seluruh sesi dan tim, silakan rujuk:  
> 👉 **[SOP_PROJECT_PLB.md](file:///c:/xampp/htdocs/PLB/SOP_PROJECT_PLB.md)** (Panduan Arsitektur, Alur Baku End-to-End, dan Template Prompt AI)  
> 👉 **[KISI_KISI_UTS_PROJEK_PLB.md](file:///c:/xampp/htdocs/PLB/KISI_KISI_UTS_PROJEK_PLB.md)** (Materi Kisi-Kisi Ujian Terkait Proyek PLB)

Aplikasi ini menggunakan arsitektur **Single Page Application (SPA) modular berbasis PHP native** dan **MySQL** yang terintegrasi dengan **3D Digital Twin Three.js**, **Tailwind CSS**, dan **CEISA 4.0 Host-to-Host Simulation**.

---

## 📁 Struktur File & Direktori Proyek (Clean & Modular)

```
c:\xampp\htdocs\PLB\
├── config/
│   └── database.php           # Konfigurasi koneksi database MySQL menggunakan PDO singleton (plb_db)
├── database/
│   ├── schema.sql             # Skema DDL lengkap (18 tabel) & data seed awal operasional PLB
│   └── seed.php               # Skrip PHP untuk migrasi / seed database via CLI atau web
├── api.php                    # REST API Controller (12 actions) untuk sinkronisasi data frontend & MySQL
├── index.php                  # Titik masuk utama (Main Entry Point) SPA aplikasi PHP
├── includes/
│   ├── header.php             # Tag HTML <head>, library CDN (Tailwind, Three.js r128, FontAwesome, Chart.js)
│   ├── command_nav.php        # Sidebar navigasi kiri untuk 7 halaman utama
│   ├── modals.php             # Seluruh popup modal (Case, Tim Kelompok 8, Dokumen SPPB/NPE, E-Seal QR)
│   └── footer.php             # Penutupan tag HTML & inisialisasi skrip engine JavaScript
├── views/
│   ├── page_dashboard.php     # Halaman 1: Dashboard KPI utama, grafik volume truk, dan live table
│   ├── page_input_simulasi.php# Halaman 2: Input kontainer Inbound (BC 2.3) / Outbound (PEB) & Reset Database
│   ├── tab_simulasi.php       # Halaman 3: Live Yard 3D Digital Twin HUD (Three.js, CCTV, Weather, SFX)
│   ├── page_operasional.php   # Halaman 4: Operasional gate, timbangan toleransi 5%, yard 2D, dwelling time
│   ├── page_customs.php       # Halaman 5: Verifikasi kepabeanan CEISA 4.0, kalkulator bea masuk, JSON host
│   ├── page_security.php      # Halaman 6: Telemetri IoT E-Seal, sabotase tamper, geofencing & Immutable Audit Trail
│   └── page_settings.php      # Halaman 7: Pengaturan profil, gateway CEISA, dan konfigurasi sistem
├── assets/
│   ├── css/
│   │   └── style.css          # Styling custom CSS, animasi keyframes, glass panel & scrollbar
│   └── js/
│       ├── sim3d.js           # Engine 3D Digital Twin (Three.js r128): kapal, crane STS/RTG, truk, lintasan fillet
│       └── app.js             # Controller utama frontend (State machine Inbound/Outbound, Charts, DB sync)
├── SOP_PROJECT_PLB.md         # Dokumentasi Standar Operasional Prosedur (SOP) & bisnis proses
├── KISI_KISI_UTS_PROJEK_PLB.md# Dokumentasi materi kisi-kisi UTS & bank soal kepabeanan PLB
└── README.md                  # Dokumentasi teknis proyek
```

---

## 🗄️ Struktur Database MySQL (`plb_db` — 18 Tabel)

Database `plb_db` dikelola otomatis oleh `config/database.php` dan `database/seed.php`:

### 1. Operasional & WMS Inti
- **`inbound_manifest`**: Data kontainer impor (BC 2.3), manifes kapal, timbangan, E-Seal, status CEISA, alokasi yard, metrik dwelling time, dan tahap pergerakan 0–5.
- **`outbound_exports`**: Data kontainer ekspor (PEB BC 3.0), NPE, toleransi berat, segel aktif E-Seal, slot yard Blok C, dan slot palka kapal.
- **`yard_slots`**: 24 slot lapangan penumpukan (Blok A Dermaga/Inbound, Blok B Inti PLB/Hold, Blok C Ekspor Outbound).
- **`fleet_armada`**: Telemetri armada truk kontainer internal dan eksternal.
- **`manifest_items`**: Manifes kargo dan dokumen pabean pelabuhan.

### 2. Log & Audit Keamanan
- **`audit_trail`**: Log immutable aktivitas operasional dan sistem lengkap dengan SHA-256 display hash.
- **`cases`**: Registry shipment kasus dan dokumen operasional versi Control Tower.

### 3. Enterprise Governance
- **`enterprise_requirements`**: Manajemen kebutuhan modul sistem.
- **`enterprise_tests`**: Skenario pengujian QA dan traceability requirement.
- **`enterprise_defects`**: Pelacakan bug dan status investigasi.
- **`enterprise_assets`**: Manajemen alat berat pelabuhan (Quay Crane STS, RTG, Forklift, Generator).
- **`enterprise_workorders`**: Surat perintah kerja pemeliharaan aset.
- **`enterprise_spare_parts`**: Stok suku cadang alat berat.
- **`enterprise_costs`**: Pelacakan anggaran OPEX vs realisasi biaya operasional.
- **`enterprise_changes`**: Change Request (CR) dan analisis dampak perubahan proses.
- **`enterprise_risks`**: Register risiko logistik dan mitigasi.
- **`enterprise_stakeholders`**: Matriks RACI stakeholder operasional.
- **`enterprise_notifications`**: Peringatan pemeliharaan dan stok.

---

## 🚀 Cara Menjalankan & Menguji Proyek

### 1. Menjalankan di Localhost (XAMPP):
- Pastikan Apache dan MySQL di XAMPP Control Panel dalam status **Running**.
- Buka browser dan akses:
  ```
  http://localhost/PLB/
  ```
- Database `plb_db` dan tabel-tabelnya akan otomatis diinisialisasi jika belum ada.

### 2. Reset Data Simulasi:
- Akses menu **Input Simulasi** dari sidebar kiri.
- Klik tombol merah **"Reset / Kosongkan Database"** untuk membersihkan kontainer dan memulai simulasi dari kondisi bersih (*fresh start*).
