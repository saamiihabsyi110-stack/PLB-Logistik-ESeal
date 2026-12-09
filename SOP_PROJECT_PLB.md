# STANDARD OPERATING PROCEDURE (SOP) & PANDUAN PENGEMBANGAN MULTI-DEVELOPER
## Proyek: Cross-Border & Customs Logistics System (Pusat Logistik Berikat - PLB / Kepabeanan)
**Kelompok 8 | Single Source of Truth Arsitektur & Logika Bisnis**

---

> [!IMPORTANT]
> **DOKUMEN INI ADALAH RUJUKAN UTAMA (CANONICAL REFERENCE).**  
> Proyek ini dikerjakan oleh tim dengan banyak kontributor dan sesi pengerjaan AI yang berbeda-beda. Setiap pengembang, kontributor tim, atau asisten AI yang mengerjakan proyek ini **WAJIB** membaca dan mematuhi aturan di dokumen ini. Dilarang mengubah arsitektur, logika pabean, atau kembali menggunakan data dummy hardcoded yang bertentangan dengan SOP ini.

---

## 📌 1. Identitas & Ruang Lingkup Proyek (Sesuai Arahan Dosen)

| Komponen | Spesifikasi / Ketentuan |
| :--- | :--- |
| **Nama Sistem** | Cross-Border & Customs Logistics System (PLB Tanjung Priok / Cakung) |
| **Tech Stack** | **Backend**: PHP Native (PDO) + MySQL (`plb_db`) di localhost XAMPP<br/>**Frontend**: HTML5, Tailwind CSS, FontAwesome 6, Chart.js, QRCode.js<br/>**3D Engine**: Three.js WebGL Interactive Port Yard Simulation |
| **Lingkup Wajib** | 1. **WMS Pusat Logistik Berikat (PLB)** & Lapangan Penumpukan (*Yard Slots* Blok A, B, C)<br/>2. **IoT E-Seal & RFID Kontainer** (Status baterai, sinyal dBm, kabel tamper, remote unlock)<br/>3. **Integrasi Host-to-Host CEISA 4.0 Bea Cukai** (BC 2.3 Impor & PEB BC 3.0 Ekspor)<br/>4. **Dashboard End-to-End Visibility** (Dwelling time 3-stage, deviasi berat, audit trail)<br/>5. **Simulasi 3D Interaktif**: Kapal, Quay Crane, RTG Crane, Truk TMS, Automated Gate |
| **Prinsip Utama Dosen** | **Aktivitas fisik 3D HARUS terikat aturan bisnis logistik riil**. Bukan sekadar animasi; gerbang, crane, dan status E-Seal bergerak berdasarkan data timbangan, dokumen kepabeanan, dan respons API. |

---

## 🗂️ 2. Struktur Direktori & Peran File

```text
c:\xampp\htdocs\PLB\
├── config/
│   └── database.php             # Koneksi PDO MySQL (localhost, user: root, pass: '', db: plb_db)
├── database/
│   ├── schema.sql               # Skema DDL lengkap seluruh tabel (inbound, outbound, yard, audit)
│   └── seed.php                 # Skrip migrasi & seed data awal realistis
├── api.php                      # REST API Controller terpadu (CRUD, simulasi stage, CEISA, E-Seal)
├── index.php                    # Entry point aplikasi (memuat layout, header, navigasi, dan modul)
├── SOP_PROJECT_PLB.md           # [FILE INI] SOP & Dokumen Fondasi Multi-Developer
├── includes/
│   ├── header.php               # CDN Tailwind, Three.js, FontAwesome, Chart.js, QRCode.js
│   ├── command_nav.php          # Bilah navigasi atas (Switch Modul 3D, Ops, Customs, Security, Dashboard)
│   ├── top_header.php           # Status bar, jam WIB, kontrol simulasi
│   ├── quick_sidebar.php        # Quick drawer navigasi cepat
│   ├── modals.php               # Modal dialog (Cetak SPPB/NPE, E-Seal QR, Case Detail, Tim)
│   └── footer.php               # Penutup layout & load script JavaScript
├── views/
│   ├── tab_simulasi.php         # Canvas 3D Three.js, HUD telemetri, tombol simulasi Inbound & Outbound
│   ├── page_operasional.php     # Modul Operasional: Inbound, Outbound, Dwelling Time, Yard WMS 2D
│   ├── page_customs.php         # Modul CEISA 4.0: Antrean pabean, kalkulasi BM/PPN, payload JSON
│   ├── page_security.php        # Modul Keamanan: IoT E-Seal grid, Quad-Check gate, tamper, audit trail
│   ├── page_dashboard.php       # Modul Executive: KPI ringkasan, grafik Chart.js, live feed
│   └── page_settings.php        # Modul Konfigurasi: Profil, koneksi API, notifikasi
└── assets/
    ├── css/style.css            # Custom styling, dark theme, animasi laser gate & weighbridge
    └── js/
        ├── sim3d.js             # Engine 3D Three.js: Dermaga, Kapal, Quay Crane, RTG, Truk, Gates
        └── app.js               # State Manager, Controller Stage 1-5, API sync, render helper
```

---

## 🔄 3. Alur Baku End-to-End (The Immutable Business Flows)

Sistem memiliki **2 alur utama** yang tidak boleh diubah urutan logikanya:

### 🛳️ ALUR A: INBOUND (Penerimaan Kontainer Impor dari Kapal)

```
[Kapal Tiba di Dermaga]
         │
         ▼
[Tahap 1: Pre-Arrival Manifest] ──> Data otomatis dimuat dari tabel MySQL `inbound_manifest`
         │
         ▼
[Tahap 2: STS Quay Crane & Gate-In Weighbridge]
         │──> Kontainer diturunkan ke truk pelabuhan
         │──> Truk melintas portal RFID (Scan E-Seal ID)
         │──> Timbangan jembatan timbang (Weighbridge) mencatat bobot aktual
         │──> Hitung Deviasi Bobot: ((Actual - Declared) / Declared) * 100%
         │    ├── Deviasi ≤ 5.0% : Lolos verifikasi timbangan
         │    └── Deviasi > 5.0% : Flag Jalur Merah / Pemeriksaan Fisik
         ▼
[Tahap 3: Verifikasi CEISA 4.0 Bea Cukai (BC 2.3)]
         │──> Injeksi payload JSON (HS Code, CIF USD, Importir, Pungutan Bea Masuk/PPN/PPh)
         │──> Respons API CEISA 4.0:
         │    ├── HTTP 200 OK -> Status: SPPB_HIJAU (Surat Persetujuan Pengeluaran Barang)
         │    └── Status: JALUR_MERAH (Pemeriksaan Fisik Karantina) atau HOLD
         │──> Dokumen resmi SPPB terbit dengan QR Code dan nomor sah Kemenkeu DJBC
         ▼
[Tahap 4: Penataan Lapangan Penumpukan Yard WMS (RTG Crane)]
         │──> Sistem mengalokasikan slot di tabel `yard_slots`:
         │    ├── Jalur Hijau -> Blok A (Zona Dermaga / Impor Reguler)
         │    └── Jalur Merah -> Blok B (Zona Gudang PLB & Karantina Pengawasan Khusus)
         │──> RTG Crane 3D memindahkan kontainer dari truk ke slot tujuan
         ▼
[Tahap 5: Pelepasan Kunci E-Seal & Gate-Out Armada TMS]
         │──> E-Seal Remote Unlock: Perintah IoT membuka kunci (Status: UNLOCKED)
         │──> TMS menugaskan truk eksternal penjemput
         │──> Gerbang keluar (Gate-Out) terbuka, slot `yard_slots` dibebaskan (EMPTY)
         └──> Sistem otomatis berotasi ke kontainer impor berikutnya di database
```

---

### 🚛 ALUR B: OUTBOUND (Pengiriman Kontainer Ekspor ke Kapal)

```
[Tahap 1: Stuffing & Aktivasi E-Seal di Gudang Eksportir]
         │──> Pendaftaran data ekspor di `outbound_exports` (Eksportir, HS Code, FOB USD, Pelabuhan Tujuan)
         │──> Petugas mengunci kontainer dengan IoT E-Seal (Status: ACTIVE & LOCKED, Baterai 100%)
         │──> Hash kriptografi dicatat ke `audit_trail`
         │──> Truk trailer eksternal spawn di jalan raya luar pelabuhan (3D)
         ▼
[Tahap 2: Pengajuan PEB BC 3.0 & Penerbitan NPE (Nota Pelayanan Ekspor)]
         │──> Pengajuan dokumen ekspor ke Host-to-Host CEISA Bea Cukai
         │──> CEISA memvalidasi dokumen ekspor -> Terbit NPE (Nota Pelayanan Ekspor)
         │──> Dokumen resmi NPE terbit dengan tanda tangan digital & QR Code DJBC
         │──> TMS menugaskan armada resmi (Plat nomor diizinkan masuk ke pelabuhan)
         ▼
[Tahap 3: Gate-In Pelabuhan & Validasi Empat Lapis (Quad-Check)]
         │──> Truk berhenti di atas jembatan timbang Gate 01
         │──> Sistem melakukan evaluasi Quad-Check otomatis:
         │    1. Validasi Plat TMS: Cocok dengan penugasan sistem (Pass)
         │    2. Validasi Bea Cukai: Dokumen NPE sah dan valid (Pass)
         │    3. Validasi Integritas E-Seal IoT: Kabel sensor utuh (Pass)
         │       * Jika disabotase/dipotong (Tamper): Gate DITOLAK & Alarm Merah berbunyi!
         │    4. Validasi Berat Timbangan: Selisih berat actual vs declared < 5% (Pass)
         │──> Jika seluruh 4 syarat Pass -> Palang gerbang terangkat & Truk masuk
         ▼
[Tahap 4: Penumpukan di Yard Ekspor (Blok C)]
         │──> Truk melaju ke Lapangan Penumpukan Ekspor (Blok C)
         │──> RTG Crane mengangkat kontainer dan menata di slot C-01 s/d C-08
         │──> Status slot di `yard_slots` terupdate: EXPORT_READY
         ▼
[Tahap 5: Pemuatan ke Kapal Pengangkut Ekspor (Loading to Ship)]
         │──> Truk internal membawa kontainer ke dermaga ekspor
         │──> STS Quay Crane mengangkat kontainer ke dalam ruang palka kapal
         │──> Status kontainer terupdate menjadi: SHIPPED / ON_BOARD
         └──> Sistem otomatis berotasi ke kontainer ekspor berikutnya di database
```

---

## 🗄️ 4. Aturan Standar Database MySQL (`plb_db`)

Database adalah **Single Source of Truth**. Dilarang membuat state dummy terisolasi di JavaScript yang tidak sinkron dengan MySQL.

### Tabel Utama:
1. **`inbound_manifest`**:
   - Kolom Utama: `container_no` (UNIQUE), `vessel_name`, `bl_number`, `bc_document`, `importer`, `commodity`, `hs_code`, `declared_weight_kg`, `actual_weight_kg`, `cif_usd`, `eseal_id`, `eseal_status`, `ceisa_status`, `yard_slot`, `tms_truck_plate`, `current_stage` (0-5).
   - Metrik Dwelling Time: `pre_clearance_hrs`, `customs_clearance_hrs`, `post_clearance_hrs`.
2. **`outbound_exports`**:
   - Kolom Utama: `container_no` (UNIQUE), `carrier_line`, `exporter`, `commodity`, `hs_code`, `destination_port`, `peb_number`, `npe_number`, `npe_status`, `declared_weight_kg`, `actual_weight_kg`, `fob_usd`, `eseal_id`, `eseal_status`, `tms_truck_plate`, `yard_slot`, `audit_hash`, `current_stage` (1-5).
3. **`yard_slots`**:
   - 24 Slot terdaftar:
     - `A-01` s/d `A-08`: Blok A (Dermaga / Inbound Reguler)
     - `B-01` s/d `B-08`: Blok B (Gudang PLB & Karantina Jalur Merah)
     - `C-01` s/d `C-08`: Blok C (Zona Penumpukan Ekspor Outbound)
   - Kolom: `slot_code` (PK), `block_name`, `zone_desc`, `container_no`, `slot_status` (`EMPTY`, `INBOUND`, `SPPB_READY`, `HOLD_MERAH`, `EXPORT_READY`).
4. **`audit_trail`**:
   - Menyimpan seluruh log perubahan: `id`, `log_time`, `actor`, `container_no`, `severity` (`INFO`, `MEDIUM`, `HIGH`, `CRITICAL`), `action`, `detail`.

---

## 📐 5. Tujuh Hukum Emas Pengembangan (Golden Rules)

Jika Anda memodifikasi kode proyek ini, Anda **WAJIB** menaati 7 aturan berikut:

1. **NO HARDCODED DUMMY DATA**:
   Semua data kontainer, importir, eksportir, nomor segel, plat truk, dan status pabean harus berasal dari database MySQL atau dibuat melalui endpoint `api.php`.
2. **PRESERVE THE 3D ENGINE (`sim3d.js`)**:
   Dilarang menghapus atau merusak setup scene Three.js, animasi crane lerp, sistem pencahayaan (directional + ambient light), collision box, dan camera controls. 3D canvas harus selalu bisa me-render dermaga, kapal, crane, kontainer, dan truk secara mulus.
3. **PRESERVE TAILWIND STYLING & CLEAN UI**:
   Gunakan palet warna industrial modern: latar belakang gelap slate (`bg-slate-900`/`bg-slate-950`) untuk 3D HUD dan kartu telemetri, atau abu-abu bersih (`bg-slate-50`) untuk tabel operasional. Dilarang menambahkan tombol-tombol melayang raksasa yang menutupi viewport 3D.
4. **CEISA 4.0 ACCURACY**:
   - Dokumen impor harus mengacu pada **BC 2.3** (Tempat Penimbunan Berikat / PLB).
   - Dokumen ekspor harus mengacu pada **PEB BC 3.0** dan output izin muat adalah **NPE (Nota Pelayanan Ekspor)**.
   - Pintu gerbang tidak boleh dibuka untuk ekspor tanpa NPE atau jika kabel E-Seal terputus (*tamper alert*).
5. **E-SEAL IOT SECURITY INTEGRITY**:
   E-Seal memiliki 3 status resmi: `LOCKED`, `UNLOCKED`, dan `TAMPERED`. Pelepasan kunci hanya boleh terjadi setelah dokumen pabean (SPPB) terbit.
6. **DATABASE FIELD ALIASING COMPATIBILITY**:
   Pada `api.php` dan `app.js`, selalu sediakan alias yang saling kompatibel (`bc_doc` ↔ `bc_document`, `tms_truck` ↔ `tms_truck_plate`, `carrier` ↔ `carrier_line`, `containerNo` ↔ `container_no`) agar modul lama maupun baru tidak mengalami error `undefined`.
7. **MUTUAL EXCLUSIVITY OF PAGES**:
   Aplikasi memiliki 6 halaman utama: `page-dashboard`, `page-3d`, `page-operasional`, `page-customs`, `page-security`, dan `page-settings`. Perpindahan halaman dilakukan via fungsi `app.switchPage(id)` yang secara rapi menyembunyikan halaman lain dengan class `hidden`.

---

## 💬 6. Golden Prompt Template (Untuk Sesi Chat / Kolaborator Baru)

Salin (*copy-paste*) template teks di bawah ini ke dalam instruksi atau prompt Anda setiap kali memulai sesi pengerjaan baru bersama AI atau rekan tim lain:

```markdown
Halo! Saya sedang mengerjakan proyek: "Cross-Border & Customs Logistics System (PLB Tanjung Priok)".
Mohon perhatikan fundamental arsitektur dan SOP proyek ini sebelum membuat perubahan apa pun:
1. Rujukan Utama: Patuhi seluruh standar di file `SOP_PROJECT_PLB.md`.
2. Single Source of Truth: Data wajib bersumber dari database MySQL `plb_db` (tabel: inbound_manifest, outbound_exports, yard_slots, audit_trail) melalui `api.php`. Dilarang menggunakan data dummy hardcoded statis.
3. Dua Skenario Wajib:
   - Inbound (Impor): Kapal -> Quay Crane -> Timbangan -> CEISA BC 2.3 (SPPB) -> Yard Blok A/B (RTG) -> E-Seal Unlock -> Gate-Out TMS.
   - Outbound (Ekspor): Stuffing Gudang Luar -> Aktivasi E-Seal -> CEISA PEB BC 3.0 (NPE) -> Gate-In Quad-Check -> Yard Blok C -> Quay Crane Loading ke Kapal.
4. Jangan merusak visual 3D Three.js (`sim3d.js`), layout modular PHP, atau sistem navigasi command bar.
5. Jalankan instruksi tugas saya berikut ini dengan tetap menjaga konsistensi SOP di atas:
[TULIS PERMINTAAN FITUR / REVISI ANDA DI SINI]
```

---
*Dokumen SOP ini dibuat untuk menjamin konsistensi kualitas, logika pabean, dan integritas arsitektur sistem PLB Kelompok 8.*
