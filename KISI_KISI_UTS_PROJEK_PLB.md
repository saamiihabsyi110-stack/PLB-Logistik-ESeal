# 📚 KISI-KISI & PANDUAN LENGKAP UJIAN TENGAH SEMESTER (UTS)
## Proyek: Cross-Border & Customs Logistics System (Pusat Logistik Berikat / Kepabeanan & IoT E-Seal)
**Kelompok 8 | Sistem Manajemen Logistik Pelabuhan Terintegrasi CEISA 4.0 & Digital Twin 3D**

---

> [!NOTE]
> Dokumen ini disusun secara terstruktur, rinci, dan komprehensif berdasarkan **Transkrip Arahan Dosen**, **Standard Operating Procedure (SOP)**, dan **Implementasi Nyata pada Aplikasi & Database**. Materi ini dirancang untuk memudahkan mahasiswa dalam menjawab soal teori, studi kasus, presentasi proyek, maupun tanya jawab ujian lisan.

---

## 📑 DAFTAR ISI
1. [Bagian 1: Identitas & Ruang Lingkup Proyek (Scope & Objectives)](#bagian-1-identitas--ruang-lingkup-proyek)
2. [Bagian 2: Teori Kepabeanan & Regulasi Pusat Logistik Berikat (PLB)](#bagian-2-teori-kepabeanan--regulasi-pusat-logistik-berikat-plb)
3. [Bagian 3: Alur Bisnis Operasional End-to-End (Inbound & Outbound)](#bagian-3-alur-bisnis-operasional-end-to-end)
4. [Bagian 4: Teknologi Hardware (RFID, E-Seal, Scanner, & Weighbridge)](#bagian-4-teknologi-hardware-rfid-e-seal-scanner--weighbridge)
5. [Bagian 5: Yard Management System (WMS/YMS) & Layout Master Plan](#bagian-5-yard-management-system-wmsyms--layout-master-plan)
6. [Bagian 6: Arsitektur Perangkat Lunak, Database & Integrasi API](#bagian-6-arsitektur-perangkat-lunak-database--integrasi-api)
7. [Bagian 7: Bank Soal Prediksi Ujian Dosen & Kunci Jawaban Emas](#bagian-7-bank-soal-prediksi-ujian-dosen--kunci-jawaban-emas)
8. [Bagian 8: Glosarium Istilah Kunci (Cheat Sheet Logistik & IT)](#bagian-8-glosarium-istilah-kunci)

---

## 🎯 BAGIAN 1: IDENTITAS & RUANG LINGKUP PROYEK

### 1.1 Latar Belakang Masalah
Pelabuhan internasional di Indonesia sering kali menghadapi tantangan tingginya **Dwelling Time** (waktu inap kontainer di pelabuhan), risiko penyelundupan atau ketidaksesuaian manifes kargo, serta fragmentasi sistem antara operator pelabuhan (*Terminal Operator*), pengelola Tempat Penimbunan Berikat (PLB), armada transportasi (*Trucking/TMS*), dan otoritas kepabeanan (Direktorat Jenderal Bea dan Cukai - DJBC).

### 1.2 Ruang Lingkup Sistem (Project Scope)
Sistem ini mengintegrasikan **5 domain utama**:
1. **WMS & Yard Management Pusat Logistik Berikat (PLB)**: Pengaturan lokasi penumpukan kargo (*yard slots*) di Blok A (Impor/Inbound) dan Blok B (Ekspor/Outbound).
2. **IoT E-Seal & RFID Kontainer**: Penguncian fisik kontainer secara elektronik, pemantauan status baterai/sinyal, sensor sabotase kawat (*tamper alert*), dan mekanisme *remote unlock* berbasis otorisasi.
3. **Integrasi Host-to-Host CEISA 4.0 Bea Cukai**: Pertukaran dokumen kepabeanan otomatis (BC 2.3 Impor PLB dan PEB BC 3.0 Ekspor) dengan respons status rilis (SPPB Jalur Hijau, Jalur Merah/Fisik, Reject 422, NPE Ekspor).
4. **Dashboard End-to-End Visibility & Security Audit**: Pemantauan metrik *Dwelling Time* 3 tahap, kalkulasi deviasi timbangan, audit trail kriptografi hash, dan geofencing.
5. **Simulasi 3D Digital Twin Interaktif**: Visualisasi operasional dermaga, kapal kargo, *Ship-to-Shore (STS) Crane*, *Rubber Tyred Gantry (RTG) Crane*, armada truk, serta jembatan timbang dan gerbang otomatis.

### 1.3 Prinsip Utama Arahan Dosen
> **"Aktivitas fisik dalam simulasi BUKAN sekadar animasi visual tanpa arti, melainkan representasi nyata dari aturan bisnis logistik dan kepabeanan."**  
Setiap pergerakan kontainer, pengangkatan crane, pembukaan palang gerbang, dan pelepasan segel E-Seal **wajib dipicu dan divalidasi oleh data transaksi riil** di database, timbangan aktual, serta respons izin resmi dari sistem kepabeanan.

---

## 🏛️ BAGIAN 2: TEORI KEPABEANAN & REGULASI PUSAT LOGISTIK BERIKAT (PLB)

### 2.1 Apa itu Pusat Logistik Berikat (PLB)?
- **Definisi**: PLB adalah Tempat Penimbunan Berikat untuk menimbun barang asal luar daerah pabean dan/atau barang yang berasal dari tempat lain dalam daerah pabean dalam jangka waktu tertentu, serta dapat disertai dengan 1 (satu) atau lebih kegiatan sederhana (PP No. 85 Tahun 2015 dan Peraturan Menteri Keuangan No. 272/PMK.04/2015).
- **Insentif & Fasilitas**:
  1. **Penangguhan Bea Masuk**: Pajak impor dan bea masuk belum perlu dibayar selama barang masih ditimbun di PLB.
  2. **Pembebasan Cukai & Tidak Dipungut PDRI** (PPN, PPh Pasal 22 Impor).
  3. **Efisiensi Logistik**: Mendekatkan kargo bahan baku ke sentra industri manufaktur domestik dan menurunkan *dwelling time* pelabuhan utama.

### 2.2 Perbedaan Kawasan Berikat (KB) vs Pusat Logistik Berikat (PLB)
| Parameter | Kawasan Berikat (KB) | Pusat Logistik Berikat (PLB) |
| :--- | :--- | :--- |
| **Fungsi Pokok** | Pengolahan / Manufaktur (bahan baku diolah menjadi barang jadi). | Penimbunan, konsolidasi, dan distribusi kargo logistik (bisa bahan baku atau barang modal). |
| **Kegiatan Barang** | Proses industri manufaktur primer. | Penyimpanan, *quality control*, *sorting*, *kitting*, *labeling*, dan distribusi. |
| **Waktu Penimbunan** | Terikat siklus produksi. | Maksimal hingga 3 tahun (bisa diperpanjang). |

### 2.3 Dokumen Pabean Utama dalam Proyek
1. **BC 2.3 (Pemberitahuan Impor Barang untuk Ditimbun di PLB)**:
   - Dokumen kepabeanan resmi yang diajukan importir/PLB untuk memasukkan barang impor dari luar daerah pabean ke dalam PLB tanpa membayar bea masuk di pelabuhan kedatangan.
2. **SPPB (Surat Persetujuan Pengeluaran Barang)**:
   - Surat persetujuan resmi dari Bea Cukai (DJBC) yang mengizinkan kontainer dikeluarkan dari pelabuhan/dermaga menuju PLB setelah verifikasi dokumen pabean dinyatakan lengkap dan memenuhi syarat.
3. **PEB (Pemberitahuan Ekspor Barang - BC 3.0)**:
   - Dokumen pabean yang diajukan eksportir kepada Bea Cukai untuk memberitahukan rencana ekspor barang ke luar negeri.
4. **NPE (Nota Pelayanan Ekspor)**:
   - Dokumen persetujuan pengeluaran barang ekspor yang diterbitkan DJBC setelah dokumen PEB disetujui, menjadi syarat wajib bagi truk kontainer ekspor untuk masuk dermaga pelabuhan (*gate-in*).

### 2.4 Sistem CEISA 4.0 & Penetapan Jalur Pabean
CEISA 4.0 (*Customs-Excise Information System and Automation*) menggunakan manajemen risiko terpadu (*Risk Management Engine*) untuk menetapkan jalur pabean:
- **Jalur Hijau (SPPB 200 OK)**: Kargo memiliki profil risiko rendah/patuh. Dokumen dinyatakan valid tanpa perlu pemeriksaan fisik barang. Segel E-Seal diotorisasi untuk dibuka (*remote unlock*).
- **Jalur Merah (Pemeriksaan Fisik Karantina)**: Kargo berisiko tinggi, terdapat anomali berat, atau komoditas wajib karantina. Kontainer harus dipindahkan ke **Gedung Karantina / Blok Penampungan Khusus** untuk pemeriksaan fisik oleh petugas Bea Cukai dan Pejabat Karantina sebelum SPPB diterbitkan.
- **Reject / Hold (Error 422 - Dokumen Mismatch)**: Terdapat ketidaksesuaian antara nomor manifes, nomor kontainer, atau nilai HS Code dengan basis data pabean. Proses dihentikan hingga dokumen manifes diperbaiki.

---

## 🔄 BAGIAN 3: ALUR BISNIS OPERASIONAL END-TO-END

Sistem ini menjalankan **2 skenario utama** yang mencerminkan operasional pelabuhan riil:

```
┌────────────────────────────────────────────────────────────────────────┐
│                        SKENARIO 1: INBOUND (IMPOR)                     │
│  Kapal Sandar ──> STS Crane ──> Gate In & Weighbridge ──> CEISA BC 2.3 │
│  ──> Yard Stacking Blok A (RTG Crane) ──> Unlock E-Seal & TMS Out      │
└────────────────────────────────────────────────────────────────────────┘

┌────────────────────────────────────────────────────────────────────────┐
│                       SKENARIO 2: OUTBOUND (EKSPOR)                    │
│  Stuffing Gudang ──> Aktivasi E-Seal ──> Pengajuan PEB & Terbit NPE    │
│  ──> Gate In Quad-Check ──> Yard Stacking Blok B ──> Loading ke Kapal  │
└────────────────────────────────────────────────────────────────────────┘
```

### 3.1 Skenario Inbound (Penerimaan Kontainer Impor dari Kapal)

#### Tahap 1: Pre-Arrival Manifest & Kedatangan Kapal
- Kapal kontainer (*vessel*) membawa data manifes kargo yang telah dikirim sebelum kapal tiba (*Inward Manifest / BC 1.1*).
- Sistem memuat data manifes dari database MySQL (`inbound_manifest`), mencakup nomor kontainer, importir, komoditas, HS Code, bobot deklarasi (*declared weight*), dan nomor E-Seal.
- Status awal: `WAITING_ARRIVAL`.

#### Tahap 2: Pembongkaran STS Quay Crane & Gate-In Weighbridge
- *Ship-to-Shore (STS) Crane* mengangkat kontainer dari atas kapal dan menurunkannya ke atas sasis truk internal di jalur transit (*Quayside Transit Lane*).
- Truk bergerak melintasi **Gate In**:
  1. **RFID Reader**: Membaca identitas tag RFID kontainer dan ID E-Seal secara non-kontak.
  2. **Jembatan Timbang (Weighbridge)**: Menimbang kontainer dan truk untuk mencatat bobot aktual (*actual weight*).
  3. **Kalkulasi Deviasi Berat**:
     $$\text{Deviasi Bobot (\%)} = \left| \frac{\text{Actual Weight} - \text{Declared Weight}}{\text{Declared Weight}} \right| \times 100\%$$
     - Jika toleransi $\le 5.0\% \rightarrow$ Lolos penimbangan.
     - Jika toleransi $> 5.0\% \rightarrow$ Flag anomali pabean (memicu Jalur Merah).

#### Tahap 3: Verifikasi Dokumen & Integrasi CEISA 4.0 Bea Cukai
- Sistem mengirimkan payload transaksi via REST API Host-to-Host CEISA 4.0 (Nomor Dokumen BC 2.3, Nomor Kontainer, CIF USD, HS Code).
- **Evaluasi Respons Pabean**:
  - **Status SPPB (Jalur Hijau)**: Dokumen disetujui, palang gerbang *Gate In* terangkat, lampu indikator berubah hijau.
  - **Status Jalur Merah**: Kargo dialihkan ke jalur inspeksi fisik.

#### Tahap 4: Penataan di Lapangan Penumpukan (Yard Stacking WMS)
- Truk bergerak masuk ke **Blok A (Inbound / Import)**.
- *Rubber Tyred Gantry (RTG) Crane* (RTG 01 / 02 / 03) menjepit kontainer dari truk dan menumpuknya pada slot yang telah dialokasikan oleh database WMS (`yard_slots`, misal slot `A-01` s/d `A-08`).
- Truk internal kembali kosong ke dermaga untuk mengambil kontainer berikutnya.

#### Tahap 5: Pelepasan Kunci E-Seal & Pengeluaran Armada TMS
- Berdasarkan respons persetujuan SPPB dari DJBC, sistem mengirimkan sinyal elektronik **Remote Unlock** ke modul E-Seal (status berubah dari `LOCKED` menjadi `UNLOCKED`).
- Sistem TMS (*Transport Management System*) menugaskan truk penjemput eksternal.
- Kontainer dimuat ke truk TMS dan melintasi **Gate Out** menuju kawasan industri/gudang importir. Slot di `yard_slots` kembali berstatus `EMPTY`.

---

### 3.2 Skenario Outbound (Pengiriman Kontainer Ekspor ke Luar Negeri)

#### Tahap 1: Stuffing & Aktivasi E-Seal di Gudang Eksportir
- Eksportir melakukan pemuatan barang (*stuffing*) ke dalam kontainer di gudang penyangga/pabrik luar pelabuhan.
- Petugas mengunci pintu kontainer dengan **IoT E-Seal**. Kawat sensor terhubung, status menjadi `LOCKED`, baterai 100%, dan kunci menghasilkan tanda tangan digital (hash SHA-256) yang dicatat ke `audit_trail`.

#### Tahap 2: Pengajuan PEB (BC 3.0) & Penerbitan Dokumen NPE
- Data ekspor diajukan secara elektronik ke CEISA 4.0 (Pemberitahuan Ekspor Barang - PEB).
- Sistem kepabeanan memvalidasi dokumen dan menerbitkan dokumen **NPE (Nota Pelayanan Ekspor)** resmi lengkap dengan nomor pabean dan QR Code DJBC.
- TMS menugaskan armada truk resmi dengan nomor polisi terdaftar.

#### Tahap 3: Validasi Empat Lapis (Quad-Check) di Gate In Pelabuhan
Truk kontainer eksternal tiba di pintu masuk pelabuhan (*Gate In*). Sistem menjalankan **Quad-Check Validation**:
1. **Validasi Plat Nomor TMS**: Memastikan nomor polisi truk fisik sesuai dengan data penugasan sistem.
2. **Validasi Dokumen Bea Cukai**: Memverifikasi keabsahan dokumen NPE dari CEISA (Status: Hijau/Valid).
3. **Validasi Integritas E-Seal IoT**: Memeriksa kawat segel elektronik (Status: `LOCKED`, kawat utuh / *tamper sensor* = 0).
   > *Catatan Ujian*: Jika kawat E-Seal diputus/dirusak, sistem membunyikan **Alarm Sabotase Merah**, status menjadi `TAMPERED`, gerbang terkunci, dan notifikasi pelanggaran tercatat di database.
4. **Validasi Timbangan**: Selisih berat aktual dengan berat kotor deklarasi $\le 5.0\%$.
- Jika ke-4 parameter terpenuhi $\rightarrow$ Palang gerbang terbuka dan truk diizinkan masuk kawasan terminal.

#### Tahap 4: Penumpukan di Yard Ekspor (Blok B)
- Truk bergerak ke **Blok B (Outbound / Export)**.
- RTG Crane (RTG 04 / 05 / 06) mengangkat kontainer ekspor dan menatanya di slot blok ekspor (`yard_slots` Blok B) dengan status `EXPORT_READY`.

#### Tahap 5: Pemuatan ke Kapal (Loading to Vessel)
- Sesuai jadwal keberangkatan kapal (*stowage plan*), kontainer dipindahkan dari Blok B menuju dermaga (*Quayside Apron*).
- STS Quay Crane mengangkat kontainer dari dermaga dan memuatnya ke dalam ruang palka kapal (*vessel hold*).
- Status transaksi diperbarui di database menjadi `SHIPPED / ON_BOARD`.

---

## 📡 BAGIAN 4: TEKNOLOGI HARDWARE (RFID, E-SEAL, SCANNER, & WEIGHBRIDGE)

### 4.1 Perbedaan Mendasar: Scanner vs RFID vs E-Seal (Poin Kunci Arahan Dosen)
Banyak orang salah mengira ketiga perangkat ini sama. Dalam ujian, **Anda wajib membedakannya secara tegas**:

| Perangkat | Teknologi & Fungsi Pokok | Sifat Informasi | Kewenangan Kebenaran Isi |
| :--- | :--- | :--- | :--- |
| **RFID Tag** | Perangkat identifikasi nirkabel pasif/aktif frekuensi radio (UHF 860–960 MHz) untuk membaca identitas (ID kontainer, nomor seri) tanpa kontak fisik langsung. | Menyimpan data identitas unik (*string tag*). | **Tidak membuktikan isi fisik**. Hanya mencocokkan nomor identitas dengan manifes. |
| **E-Seal (Electronic Seal)** | Perangkat keras segel elektronik berkawat sensor yang berfungsi sebagai **gembok/pengunci integritas fisik kontainer**. | Memonitor status buka/tutup, integritas kawat (*tamper status*), baterai, dan koordinat GPS/LBS. | **Hanya mengunci dan menjamin fisik tidak dibuka di jalan**. BUKAN penentu kesesuaian dokumen dengan fisik kargo. |
| **Scanner (X-Ray / Gamma Ray)** | Perangkat pemindai radiasi pencitraan kargo densitas tinggi untuk melihat gambar tembus pandang isi kontainer tanpa membongkar fisik (*Non-Intrusive Inspection / NII*). | Menghasilkan citra tomografi/visual internal kargo untuk deteksi anomali (senjata, barang terlarang, ruang kosong). | Digunakan oleh pejabat Bea Cukai untuk memverifikasi kesesuaian barang dengan dokumen pabean. |

### 4.2 Aturan Pelepasan E-Seal (Mengapa Tidak Boleh Sembarangan?)
- E-Seal berfungsi menjaga *supply chain integrity* di bawah pengawasan pabean (*under customs control*).
- **Prinsip Hukum**: Selama kontainer berstatus barang impor yang belum menyelesaikan kewajiban pabean atau barang ekspor yang sudah diawasi, pembukaan segel tanpa izin Bea Cukai merupakan **tindak pidana kepabeanan (penyelundupan/perusakan segel negara)**.
- **Mekanisme Sistem**:
  - Perintah pelepasan kunci (*Remote Unlock*) **hanya bisa dieksekusi oleh sistem apabila API CEISA 4.0 mengembalikan kode status rilis `SPPB` (Jalur Hijau)**.
  - Jika kontainer masuk Jalur Merah, E-Seal hanya boleh dibuka di depan Pejabat Bea Cukai di Gedung Karantina/Inspeksi Fisik.

### 4.3 Kode SSCC & Deteksi Sabotase (Tamper Alert)
- **SSCC (Serial Shipping Container Code)**: Standar identifikasi logistik global 18-digit dari GS1 untuk mengidentifikasi unit logistik kontainer secara unik di seluruh dunia.
- **Mekanisme Anti-Tamper**:
  - E-Seal dialiri sinyal listrik mikro (*continuity loop circuit*) melalui kabel baja.
  - Apabila kabel dipotong paksa atau dirusak saat truk masih dalam perjalanan atau berada di gerbang, sirkit listrik terputus.
  - Modul IoT seketika memicu status `TAMPERED`, mengirimkan koordinat insiden ke `audit_trail`, mengubah lampu gerbang menjadi berkedip merah (*alarm flashing*), dan mengunci palang gerbang secara otomatis.

### 4.4 Jembatan Timbang (Weighbridge) & Toleransi Deviasi
- **Tujuan**: Memastikan tidak ada selundupan kargo dengan bobot berlebih (*overweight* / *undeclared cargo*) atau pencurian kargo di jalan.
- **Ambang Batas Toleransi**: Ditetapkan toleransi maksimal **$5.0\%$** untuk mengakomodasi deviasi timbangan akibat perbedaan tara bahan bakar truk, kelembapan udara, atau toleransi sensor jembatan timbang.
- **Logika Sistem**:
  - $\Delta \le 5.0\% \rightarrow$ Lolos validasi timbangan.
  - $\Delta > 5.0\% \rightarrow$ Ditolak otomatis di gerbang, tercatat di *audit trail* sebagai indikasi ketidaksesuaian kargo, dan diarahkan ke pemeriksaan fisik pabean.

---

## 🏗️ BAGIAN 5: YARD MANAGEMENT SYSTEM (WMS/YMS) & LAYOUT MASTER PLAN

### 5.1 Zonasi Master Plan Kawasan Pelabuhan (Sesuai Denah Arsitektural)

```text
                             [ U T A R A :  L A U T ]
═══════════════════════════════════════════════════════════════════════════════
       [ KAPAL KONTAINER (MV MERATUS) ] ── (Z = -66.0)
─────────────────────────────────────────────────────────────────────────────
              STS 01                                   STS 02
       [   D E R M A G A   /   Q U A Y S I D E   A P R O N   ]
─────────────────────────────────────────────────────────────────────────────
       <-------  J A L A N   T R A N S I T   I N T E R N A L  ------->
═══════════════════════════════════════════════════════════════════════════════
[SAYAP BARAT]         [ CONTAINER YARD ]                   [SAYAP TIMUR]
• Kantor              ┌────────────────┐ ┌────────────────┐ • Warehouse PLB
  Operasional         │   BLOCK A      │ │   BLOCK B      │   (Atap Lengkung
• Workshop &          │ (INBOUND/IMPOR)│ │(OUTBOUND/EKSPOR│   4 Loading Bays)
  Maintenance         │  Border Biru   │ │  Border Hijau  │ • Gedung
• Fasilitas           │  RTG 01,02,03  │ │  RTG 04,05,06  │   Karantina
  Pendukung           └────────────────┘ └────────────────┘   (Inspeksi Fisik)
─────────────────────────────────────────────────────────────────────────────
                   GATE IN (Biru)           GATE OUT (Hijau)
                   Weighbridge + RFID       Weighbridge + RFID
═══════════════════════════════════════════════════════════════════════════════
       <--- J A L A N   E K S T E R N A L   /   H I N T E R L A N D --->
                               (Arteri 4 Lajur)
```

### 5.2 Rincian Zonasi & Aset Pelabuhan
1. **Utara (Laut & Dermaga)**:
   - Kedalaman air laut (*waterline*), kapal kontainer bersandar sejajar dermaga.
   - **2 Unit Ship-to-Shore (STS) Cranes**: *STS 01* (fokus bongkar impor) dan *STS 02* (fokus muat ekspor).
   - **Jalan Transit Internal**: Lajur selebar 9m untuk pergerakan truk trailer pelabuhan membawa kontainer antara kapal dan lapangan penumpukan.
2. **Tengah (Container Yard Stacking)**:
   - **BLOCK A (Inbound / Impor)**: Sisi Barat dengan garis perimeter biru, terdiri dari 3 bay vertikal dan digerakkan oleh **3 Unit RTG Crane Biru (RTG 01, RTG 02, RTG 03)**.
   - **BLOCK B (Outbound / Ekspor)**: Sisi Timur dengan garis perimeter hijau, terdiri dari 3 bay vertikal dan digerakkan oleh **3 Unit RTG Crane Hijau (RTG 04, RTG 05, RTG 06)**.
   - **Jalan Tengah ($X = 0$)**: Pembagi jalan arteri selebar 12m langsung menghubungkan dermaga dan gerbang.
3. **Sayap Barat (Fasilitas Operasional, $X = -86$)**:
   - **Kantor Operasional**: Gedung administrasi 2 lantai dengan fasad kaca modern, area parkir, dan kantor perwakilan Bea Cukai.
   - **Workshop & Maintenance**: Hanggar perawatan alat berat crane dan truk pelabuhan dengan 2 pintu gulung (*rollup doors*).
   - **Fasilitas Pendukung**: Paviliun istirahat sopir, kantin, dan klinik pelabuhan.
4. **Sayap Timur (Logistik PLB & Karantina, $X = +86$)**:
   - **Warehouse (PLB)**: Gudang penimbunan logistik berikat besar beratap lengkung (*barrel roof*) dengan 4 pintu dermaga muat (*loading docks*).
   - **Gedung Karantina**: Fasilitas khusus pemeriksaan fisik kargo berisiko tinggi dan pengujian karantina pertanian/hewan/ikan.
5. **Selatan (Gerbang Masuk/Keluar & Hinterland)**:
   - **Gate In ($X = -32.5$, Biru)**: Portal jembatan timbang neon biru, RFID laser biru, pos sekuriti, dan *boom barrier*.
   - **Gate Out ($X = +32.5$, Hijau)**: Portal jembatan timbang neon hijau, RFID laser hijau, pos sekuriti, dan *boom barrier*.
   - **Jalan Eksternal / Hinterland**: Jalan raya 4 lajur penghubung pelabuhan dengan kawasan industri hinterland dengan pergerakan truk kontainer otonom (*ambient traffic*).

### 5.3 Perbedaan Spesifik STS Crane vs RTG Crane
- **Ship-to-Shore (STS) Quay Crane**:
  - Ukuran raksasa (tinggi > 40m) yang berada di tepi dermaga dengan rel baja (*crane rails*).
  - Berfungsi memindahkan kontainer antara ruang palka/dek kapal kargo dengan dermaga atau truk pelabuhan.
- **Rubber Tyred Gantry (RTG) Crane**:
  - Alat berat portal beralas roda karet (*rubber tires*) dengan bentang lebar yang bergerak bebas di dalam lapangan penumpukan (*yard*).
  - Berfungsi menumpuk kontainer hingga 3–5 tingkat (*stacking*) dan memuatnya ke sasis truk penjemput.

---

## 💻 BAGIAN 6: ARSITEKTUR PERANGKAT LUNAK, DATABASE & INTEGRASI API

### 6.1 Tech Stack Aplikasi
- **Backend**: PHP Native (PDO) dengan penanganan transaksi database ACID.
- **Database**: MySQL 8.0 / MariaDB (Database: `plb_db`) di localhost XAMPP.
- **Frontend Architecture**: SPA (*Single Page Application*) dengan Tailwind CSS, FontAwesome 6, dan modal interaktif.
- **3D Digital Twin Engine**: Three.js WebGL (r128) dengan orbit controls, bayangan dinamis (*PCFSoftShadowMap*), interpolasi spline kurva Catmull-Rom untuk pergerakan truk, dan sistem audio sintetis Web Audio API.
- **Data Visualization**: Chart.js untuk grafik dwelling time dan komposisi kargo.

### 6.2 Skema Tabel Utama MySQL (`plb_db`)

```sql
-- 1. MANIFES INBOUND (IMPOR DARI KAPAL)
CREATE TABLE inbound_manifest (
    id INT AUTO_INCREMENT PRIMARY KEY,
    container_no VARCHAR(20) UNIQUE NOT NULL,
    vessel_name VARCHAR(100),
    bl_number VARCHAR(50),
    bc_document VARCHAR(50),         -- BC 2.3
    importer VARCHAR(100),
    commodity VARCHAR(100),
    hs_code VARCHAR(20),
    declared_weight_kg DECIMAL(10,2),
    actual_weight_kg DECIMAL(10,2),
    cif_usd DECIMAL(12,2),
    eseal_id VARCHAR(30),
    eseal_status ENUM('LOCKED', 'UNLOCKED', 'TAMPERED'),
    ceisa_status ENUM('SPPB', 'JALUR_MERAH', 'REJECT', 'PENDING'),
    yard_slot VARCHAR(10),           -- Slot penumpukan (A-01 s/d A-08)
    tms_truck_plate VARCHAR(20),
    current_stage TINYINT DEFAULT 0  -- 0 s/d 5
);

-- 2. EKSPOR OUTBOUND (PENGIRIMAN KE LUAR NEGERI)
CREATE TABLE outbound_exports (
    id INT AUTO_INCREMENT PRIMARY KEY,
    container_no VARCHAR(20) UNIQUE NOT NULL,
    carrier_line VARCHAR(100),
    exporter VARCHAR(100),
    commodity VARCHAR(100),
    hs_code VARCHAR(20),
    destination_port VARCHAR(100),
    peb_number VARCHAR(50),          -- BC 3.0
    npe_number VARCHAR(50),          -- Nota Pelayanan Ekspor
    npe_status ENUM('RELEASED', 'HOLD', 'PENDING'),
    declared_weight_kg DECIMAL(10,2),
    actual_weight_kg DECIMAL(10,2),
    fob_usd DECIMAL(12,2),
    eseal_id VARCHAR(30),
    eseal_status ENUM('LOCKED', 'UNLOCKED', 'TAMPERED'),
    yard_slot VARCHAR(10),           -- Slot penumpukan (B-01 s/d B-08)
    tms_truck_plate VARCHAR(20),
    audit_hash VARCHAR(64),
    current_stage TINYINT DEFAULT 1  -- 1 s/d 5
);

-- 3. ALOKASI SLOT WMS (YARD SLOTS)
CREATE TABLE yard_slots (
    slot_code VARCHAR(10) PRIMARY KEY, -- A-01 s/d A-08, B-01 s/d B-08
    block_name ENUM('BLOCK_A', 'BLOCK_B'),
    zone_desc VARCHAR(100),
    container_no VARCHAR(20),
    slot_status ENUM('EMPTY', 'INBOUND', 'SPPB_READY', 'HOLD_MERAH', 'EXPORT_READY')
);

-- 4. SECURITY AUDIT TRAIL
CREATE TABLE audit_trail (
    id INT AUTO_INCREMENT PRIMARY KEY,
    log_time TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    actor VARCHAR(50),
    container_no VARCHAR(20),
    severity ENUM('INFO', 'MEDIUM', 'HIGH', 'CRITICAL'),
    action VARCHAR(100),
    detail TEXT
);
```

### 6.3 REST API Endpoints (`api.php`)
1. `GET api.php?action=get_state`: Mengambil seluruh data awal secara realtime (manifes, slot yard, statistik KPI, log audit).
2. `POST api.php?action=advance_inbound_stage`: Memajukan tahap simulasi inbound (Tahap 1–5), menghitung deviasi timbangan, memvalidasi respon CEISA, mengalokasikan slot yard Blok A, dan membuka kunci E-Seal.
3. `POST api.php?action=advance_outbound_stage`: Memajukan tahap simulasi outbound (Tahap 1–5), memvalidasi Quad-Check di gate, mengalokasikan slot Blok B, dan menyelesaikan pemuatan ke kapal.
4. `POST api.php?action=trigger_tamper`: Mengirim sinyal insiden pemotongan kawat E-Seal (memicu alarm sabotase dan mengunci sistem gerbang).

---

## ❓ BAGIAN 7: BANK SOAL PREDIKSI UJIAN DOSEN & KUNCI JAWABAN EMAS

Berikut adalah **10 pertanyaan paling potensial** yang sering diajukan dosen penguji beserta jawaban berbobot ilmiah & praktis:

---

### Soal 1: "Apa fungsi utama E-Seal? Apakah E-Seal dapat mengetahui apakah barang di dalam kontainer sesuai dengan dokumen manifes?"
> **Jawaban Emas:**  
> **Tidak, E-Seal tidak dapat mengetahui kesesuaian fisik isi barang dengan dokumen manifes.**  
> E-Seal (*Electronic Seal*) pada dasarnya berfungsi sebagai **pengunci fisik elektronik (*integrity locking device*)** untuk memastikan bahwa pintu kontainer tidak dibuka, dirusak, atau disabotase selama perjalanan dari pelabuhan ke Pusat Logistik Berikat (PLB) atau sebaliknya.  
> Penentuan kesesuaian antara fisik barang dan dokumen merupakan **kewenangan mutlak otoritas kepabeanan (DJBC)** melalui analisis dokumen pabean (BC 2.3/PEB), profil manajemen risiko CEISA 4.0, atau pemeriksaan fisik langsung menggunakan *Cargo Scanner / X-Ray* dan pemeriksaan oleh Pejabat Bea Cukai.

---

### Soal 2: "Mengapa pelepasan kunci E-Seal tidak boleh dilakukan sembarangan dan harus terintegrasi dengan sistem kepabeanan?"
> **Jawaban Emas:**  
> Karena kontainer yang mengangkut barang impor ke PLB berstatus **barang di bawah pengawasan pabean (*under customs control*)** yang memperoleh fasilitas penangguhan bea masuk. Membuka segel tanpa izin resmi merupakan **tindak pidana kepabeanan** sesuai Undang-Undang Kepabeanan No. 17 Tahun 2006.  
> Dalam arsitektur sistem kami, pembukaan kunci E-Seal (*Remote Unlock*) **diatur secara otomatis berbasis aturan bisnis (Business-Rule Driven)**, di mana modul IoT hanya akan membuka gembok elektronik apabila sistem telah menerima respons resmi **SPPB (Surat Persetujuan Pengeluaran Barang) Jalur Hijau** dari API CEISA 4.0 Bea Cukai.

---

### Soal 3: "Jelaskan perbedaan fungsi antara RFID, E-Seal, dan Scanner di gerbang pelabuhan!"
> **Jawaban Emas:**  
> Ketiganya memiliki fungsi komplementer yang berbeda:
> 1. **RFID**: Berfungsi membaca **identitas unik (ID tag)** kontainer secara nirkabel dan non-kontak saat truk bergerak melintasi gerbang untuk dicocokkan dengan manifes di database.
> 2. **E-Seal**: Berfungsi menjaga **integritas penguncian fisik**, memantau status keamanan kawat pengunci (*anti-tamper*), dan menyediakan mekanisme kunci elektronik yang terhubung ke server pabean.
> 3. **Scanner (X-Ray/Gamma Ray)**: Berfungsi melakukan **pencitraan tembus pandang isi kontainer (*Non-Intrusive Inspection*)** untuk memeriksa ada tidaknya anomali barang selundupan atau ketidaksesuaian jenis kargo tanpa perlu membuka kontainer secara manual.

---

### Soal 4: "Bagaimana sistem Anda memvalidasi berat kontainer di Jembatan Timbang (Weighbridge) dan apa konsekuensinya jika terjadi ketidaksesuaian?"
> **Jawaban Emas:**  
> Sistem membandingkan bobot aktual kontainer hasil timbangan (*actual gross weight*) dengan bobot yang dideklarasikan importir pada manifes kargo (*declared weight*).  
> Sistem menerapkan rumus deviasi:
> $$\text{Deviasi (\%)} = \left| \frac{\text{Actual} - \text{Declared}}{\text{Declared}} \right| \times 100\%$$
> - Jika deviasi $\le 5.0\%$, kontainer dianggap wajar dan lolos penimbangan.
> - Jika deviasi $> 5.0\%$, sistem mencatat anomali berat di *audit trail*, menolak status Jalur Hijau otomatis, dan merekomendasikan kontainer masuk ke **Jalur Merah** untuk menjalani pemeriksaan fisik dan uji timbang ulang di Gedung Karantina/Inspeksi.

---

### Soal 5: "Jelaskan konsep 'Quad-Check Validation' pada skenario Gate-In Outbound (Ekspor)!"
> **Jawaban Emas:**  
> *Quad-Check Validation* adalah prosedur verifikasi 4 lapis otomatis sebelum truk kontainer ekspor diizinkan memasuki kawasan steril terminal ekspor pelabuhan:
> 1. **Validasi Armada TMS**: Pencocokan nomor polisi truk fisik di gerbang dengan surat penugasan sistem transportasi.
> 2. **Validasi Bea Cukai**: Pengecekan status dokumen ekspor, memastikan dokumen **NPE (Nota Pelayanan Ekspor)** telah terbit dan sah dari CEISA 4.0.
> 3. **Validasi Integritas E-Seal IoT**: Memeriksa bahwa kawat E-Seal berstatus aktif, terkunci (*LOCKED*), dan tidak ada rekaman pemotongan kawat (*tamper alert* = 0).
> 4. **Validasi Timbangan**: Selisih berat timbangan aktual dengan data PEB tidak melebihi batas toleransi $5\%$.  
> Jika salah satu dari keempat verifikasi ini gagal, palang gerbang tidak akan terbuka dan sistem membunyikan peringatan pabean.

---

### Soal 6: "Apa perbedaan antara alur Inbound dan Outbound pada proyek ini?"
> **Jawaban Emas:**  
> - **Alur Inbound (Impor)**: Berfokus pada penerimaan kargo dari kapal internasional. Alurnya: Kapal sandar di dermaga $\rightarrow$ STS Crane membongkar kontainer ke truk transit $\rightarrow$ Gate In & Timbangan RFID $\rightarrow$ Injeksi dokumen BC 2.3 ke CEISA 4.0 $\rightarrow$ Terbit SPPB $\rightarrow$ RTG Crane menata kontainer di Yard Blok A $\rightarrow$ Pelepasan E-Seal dan rilis ke truk penjemput TMS.
> - **Alur Outbound (Ekspor)**: Berfokus pada pengiriman kargo lokal ke luar negeri. Alurnya: Stuffing barang di gudang eksportir & penguncian E-Seal $\rightarrow$ Pengajuan PEB BC 3.0 ke CEISA $\rightarrow$ Terbit dokumen NPE $\rightarrow$ Truk masuk Gate In melalui verifikasi Quad-Check $\rightarrow$ RTG menata di Yard Blok B $\rightarrow$ STS Crane memuat kontainer ke dalam kapal kargo.

---

### Soal 7: "Mengapa sistem WMS membagi lapangan penumpukan menjadi Blok A dan Blok B?"
> **Jawaban Emas:**  
> Pemisahan ini mengikuti prinsip **segregasi kargo kepabeanan (*customs segregation*)** dan efisiensi logistik pelabuhan:
> 1. **Blok A (Inbound / Impor)**: Didedikasikan untuk kargo impor yang datang dari laut, ditempatkan di dekat area dermaga barat dengan pengawasan penangguhan bea masuk.
> 2. **Blok B (Outbound / Ekspor)**: Didedikasikan untuk kargo ekspor yang telah memiliki dokumen NPE dan siap muat (*export ready*), dipisahkan agar tidak terjadi kontaminasi kargo, kekeliruan pemuatan, atau tertukarnya status pajak ekspor-impor.

---

### Soal 8: "Apa yang terjadi di dalam sistem jika terjadi sabotase E-Seal (kabel dipotong di jalan)?"
> **Jawaban Emas:**  
> Ketika kabel dipotong, sirkuit pemantau E-Seal terputus (*circuit loop break*). Modul IoT langsung mengirim sinyal intrusi darurat ke server:
> 1. Status E-Seal di database `inbound_manifest` / `outbound_exports` berubah seketika menjadi `TAMPERED`.
> 2. Sistem mencatat insiden ke tabel `audit_trail` dengan level *Severity* `CRITICAL` beserta *timestamp* dan identitas kontainer.
> 3. Pada simulasi 3D dan HUD gerbang, lampu lalu lintas berganti menjadi **merah berkedip (*alarm flashing*)** dan alarm klakson berbunyi.
> 4. Palang gerbang otomatis terkunci rapat (*fail-secure lock*), mencegah truk masuk atau keluar sebelum aparat kepolisian dan Bea Cukai melakukan investigasi pengamanan.

---

### Soal 9: "Bagaimana sistem Anda mengukur performa pelabuhan menggunakan indikator Dwelling Time?"
> **Jawaban Emas:**  
> Sistem kami membagi pengukuran *Dwelling Time* menjadi **3 tahap terukur**:
> 1. **Pre-Clearance**: Waktu sejak kontainer dibongkar dari kapal hingga importir/PLB mengajukan dokumen pabean BC 2.3 ke CEISA.
> 2. **Customs Clearance**: Waktu yang dibutuhkan oleh Bea Cukai untuk memproses dokumen hingga menerbitkan surat rilis SPPB (evaluasi jalur pabean).
> 3. **Post-Clearance**: Waktu sejak SPPB terbit hingga kontainer fisik benar-benar keluar dari pintu gerbang pelabuhan (*Gate Out*).  
> Seluruh metrik ini disimpan dalam database dan divisualisasikan pada modul *Executive Dashboard* untuk mengidentifikasi *bottleneck* operasional.

---

### Soal 10: "Mengapa dalam pengembangan perangkat lunak proyek ini tidak boleh menggunakan data dummy statis di JavaScript?"
> **Jawaban Emas:**  
> Penggunaan data dummy statis (*hardcoded*) akan menyebabkan hilangnya integritas data (*data integrity loss*), di mana aksi pada satu modul (misalnya perizinan di CEISA) tidak tercermin pada modul lain (seperti status slot WMS atau pencatatan audit trail).  
> Proyek kami menerapkan prinsip **Single Source of Truth (SSOT)** menggunakan database MySQL riil (`plb_db`). Seluruh modul (3D HUD, tabel operasional, modul pabean, dan audit keamanan) mengambil dan memperbarui data melalui REST API controller (`api.php`), sehingga transaksi bersifat persisten, konsisten, dan memenuhi kaidah sistem enterprise.

---

## 📖 BAGIAN 8: GLOSARIUM ISTILAH KUNCI (CHEAT SHEET LOGISTIK & IT)

| Istilah | Kepanjangan / Definisi Singkat |
| :--- | :--- |
| **PLB** | **Pusat Logistik Berikat**: Kawasan pabean khusus penimbunan kargo logistik dengan fasilitas penangguhan bea masuk. |
| **DJBC** | **Direktorat Jenderal Bea dan Cukai**: Otoritas pemerintah pengawas lalu lintas barang internasional dan pemungut bea/cukai. |
| **CEISA 4.0** | *Customs-Excise Information System and Automation*: Sistem teknologi informasi pabean terpusat Kemenkeu RI. |
| **BC 2.3** | Dokumen pabean pemberitahuan impor barang untuk ditimbun di Tempat Penimbunan Berikat / PLB. |
| **PEB (BC 3.0)** | Pemberitahuan Ekspor Barang: Dokumen pabean yang diajukan eksportir untuk mengekspor kargo. |
| **SPPB** | Surat Persetujuan Pengeluaran Barang: Izin resmi pengeluaran barang impor dari pelabuhan/PLB. |
| **NPE** | Nota Pelayanan Ekspor: Izin resmi pabean untuk memuat kargo ekspor ke sarana pengangkut. |
| **E-Seal** | *Electronic Seal*: Segel pengunci kontainer berteknologi elektronik, sensor tamper, dan RFID/IoT. |
| **SSCC** | *Serial Shipping Container Code*: Kode identitas unik 18 digit standar GS1 internasional untuk kontainer logistik. |
| **RFID** | *Radio Frequency Identification*: Teknologi identifikasi nirkabel menggunakan frekuensi radio non-kontak. |
| **Weighbridge** | Jembatan timbang statis/dinamis untuk mengukur bobot kotor truk dan kontainer di gerbang pelabuhan. |
| **STS Crane** | *Ship-to-Shore Crane*: Derek pelabuhan raksasa di tepi dermaga untuk bongkar/muat kontainer ke/dari kapal. |
| **RTG Crane** | *Rubber Tyred Gantry Crane*: Derek portal beroda karet untuk menata dan menumpuk kontainer di lapangan *yard*. |
| **Dwelling Time** | Total durasi waktu tunggu kargo sejak diturunkan dari kapal hingga meninggalkan pelabuhan. |
| **TMS** | *Transport Management System*: Sistem perangkat lunak pengatur armada truk pengangkut kontainer. |
| **HS Code** | *Harmonized System Code*: Kode klasifikasi barang standar dunia untuk penetapan tarif bea masuk dan pajak. |
| **CIF** | *Cost, Insurance, and Freight*: Nilai barang impor yang mencakup harga beli, asuransi, dan ongkos angkut laut. |
| **FOB** | *Free on Board*: Nilai barang ekspor di atas kapal pada pelabuhan muat sebelum berlayar. |
| **Digital Twin** | Representasi model digital virtual 3D yang mencerminkan aset fisik nyata dan status operasionalnya secara realtime. |
| **Audit Trail** | Rekaman log kronologis yang tidak dapat diubah (*immutable*) mengenai seluruh aktivitas transaksi dan keamanan sistem. |

---

*Dokumen Kisi-Kisi UTS ini disusun secara resmi untuk Tim Kelompok 8 Proyek Cross-Border & Customs Logistics System PLB.*
