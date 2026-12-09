# PANDUAN MASTER DEMO & PRESENTASI FINAL
**PT Marunda Terminal Otomasi (`MTO`) — PLB·TOS v4.0**
*Sistem Logistik Lintas Batas, Digital Twin Yard 3D, WCS/PLC, CEISA 4.0 & IoT E-Seal Terintegrasi*

**Mata Kuliah:** e-Logistics / Sistem Informasi Logistik
**Dosen Pengampu:** Dr. Tigor Franky, S.T., M.T.
**Tim Pengembang:** Kelompok 8 (4 Spesialis Inti)

---

## 1. Formasi & Pembagian Peran Presentasi (Durasi Total: 14 Menit)

| Urutan | Anggota Tim & NIM | Peran | Sesi Demo & Modul yang Dipegang | Alokasi |
|---|---|---|---|---|
| **01** | **Syalom Jovanka Putri Wardono** (`24D507001027`) | Lead System Architect & QA | Pembukaan PT MTO di Halaman Depan, Arsitektur 5 Sistem (`WMS·WCS·TMS·ERP·CEISA`), Overview KPI (`OTIF`, `YOR`, `TTT`, `MAPE 5,43%`, `Cycle Saving -74,3%`), & Penutup QA | **3,0 menit** |
| **02** | **Maulana Malik Ibrahim** (`24D507001021`) | Software & ERP Process Specialist | `01 Registrasi Kargo` (ISO 6346 + Preset Normal vs Ditolak), Muat Skenario Aktif, Handoff Opsi B ke Peta Yard 108-Lot & Stock Opname Freeze (`HTTP 423`), CEISA 4.0 SPPB/NPE PDF, ERP Billing & Pajak Tangguh 18,5% | **4,0 menit** |
| **03** | **Riyu Abadi Samudra** (`24D507001024`) | Hardware & Infrastructure Specialist | Live Yard 3D Multi-Kontainer (Bongkar beruntun kapal bersandar STS-01 + Outbound akumulasi Blok C hingga Kapal Penuh `4/4` & Berlayar), Tab `[WCS] MHE & PLC` (11 unit alat & koordinat `{x,y,z}`), Audit Keamanan E-Seal JT701 + GIS Leaflet, & Rincian CAPEX Rp 485 Jt / Payback 7,9 Bln | **4,0 menit** |
| **04** | **Muhammad Saamii** (`24D507001029`) | Data Integration Specialist | Gateway JSON B2B (HMAC-SHA256, Anti-Replay, CODE128, Diagram UML 5 Sistem), Uji Ketahanan **BCP 5-Paket Surge (`HTTP 202`) + Flush Buffer & DLQ**, serta **AI Agent ReAct (Gemini Live) & What-If Sandbox** | **3,0 menit** |

---

## 2. Checklist Persiapan Teknis (3 Menit Sebelum Presentasi)

1. **Aktifkan XAMPP**: Pastikan **Apache** dan **MySQL** berstatus `Running` (hijau).
2. **Buka Browser (Chrome / Edge, Zoom 100%, Layar Penuh `F11`)**:
   - Akses `http://localhost/PLB/` (tampil di Halaman Depan Editorial PT MTO).
   - Tekan `Ctrl + F5` sekali untuk memastikan cache CSS & JS versi terbaru termuat.
3. **Verifikasi Koneksi AI (Opsional)**: Buka menu `AI Agent` -> pastikan badge menunjukkan `GEMINI LIVE` (key tersimpan utuh di database). Jika ruang sidang tidak ada internet, AI Agent otomatis tetap berjalan via mode fallback/rule-based lokal tanpa crash.
4. **Kondisi Awal Database**:
   - Untuk demo yang langsung terlihat hidup dan realistis, masuk ke `01 Registrasi Kargo` lalu klik **`Muat Skenario Aktif`** (mengisi **6 kontainer di Yard Blok A/B/C + 2 antrean bongkar di dek kapal impor + 1 kontainer ekspor baru**).
   - Jika dosen meminta uji dari kondisi benar-benar kosong, klik **`Reset Yard Kosong`** (0 kontainer, 108/108 lot EMPTY, 8/8 truk AVAILABLE).

---

## 3. Skrip Demo Klik-per-Klik & Narasi Presentasi (14 Menit)

### SESI 1 — Pembukaan, Arsitektur 5 Sistem & Rapor KPI (Menit 00:00 – 03:00)
**Presenter:** Syalom Jovanka Putri Wardono (`Lead System Architect & QA`)

1. **Di Halaman Depan (`http://localhost/PLB/`)**:
   - **Aksi**: Tunjukkan identitas perusahaan **PT Marunda Terminal Otomasi (`MTO`)**, strip metrik live MySQL, dan gulir cepat ke bagian **Arsitektur 5 Sistem** serta **Kalkulator Pajak PLB 18,5%**.
   - **Narasi**:
     > *"Selamat siang Pak Tigor dan rekan-rekan. Kami dari Kelompok 8 mempersembahkan **PLB·TOS v4.0** dari PT Marunda Terminal Otomasi untuk koridor Tanjung Priok–Marunda. Berbeda dari aplikasi gudang biasa, sistem kami memisahkan secara ketat 5 domain operasional — **WMS, WCS (PLC/MHE), TMS, ERP, dan CEISA 4.0** — di atas satu basis data MySQL sehingga tidak ada tumpang tindih kewenangan antar departemen."*
2. **Klik `Masuk Portal Operasional` -> halaman `Overview (KPI)`**:
   - **Aksi**: Arahkan kursor ke **Strip 6 Benchmark Terminal** (`OTIF`, `YOR`, `TTT`, `Forecast MAPE 5,43%`, `Cycle Saving -74,3%`, `Pajak Tangguh`) dan gulir ke grafik **Forecast vs Aktual 14 Periode** (`#dash-forecast-analytics`).
   - **Narasi**:
     > *"Dari sisi analitik kuantitatif, peramalan arus peti kemas 14 periode mencatat **MAE 1,57 TEU** dan **MAPE 5,43%** (kategori sangat akurat <10%). Digitalisasi ini memangkas waktu tunggu dari 72 jam manual menjadi 18,5 jam atau **efisiensi 74,3%**. Bila ada gangguan seperti Jalur Merah atau E-Seal rusak, semuanya langsung muncul di **Exception Command Center**."*
   - *(Opsional)* Tunjukkan tombol **`Panduan Demo (25)`** di kiri bawah sidebar bahwa seluruh 25 fitur juga dapat dipandu otomatis dengan fitur Jeda/Lanjutkan.

---

### SESI 2 — Registrasi SSoT, Preset Ditolak, WMS 108-Lot, CEISA 4.0 & ERP (Menit 03:00 – 07:00)
**Presenter:** Maulana Malik Ibrahim (`Software & ERP Process Specialist`)

1. **Klik menu `01 Registrasi Kargo`**:
   - **Aksi A (Uji Validasi ISO 6346)**: Ubah digit terakhir nomor kontainer `MSKU-907032-3` menjadi `MSKU-907032-9` -> tunjukkan badge merah peringatan ISO 6346 -> klik **`Perbaiki Digit`** agar otomatis kembali ke `-3`.
   - **Aksi B (Preset Normal vs Ditolak)**: Klik tombol preset **`Deviasi Berat (+11.4%)`** -> tunjukkan kotak prediksi merah (*"Kargo akan DITOLAK MISMATCH di Tahap 2 Scanner dan wajib isolasi ke Karantina Blok B"*), lalu klik kembali **`Normal (Lolos)`**.
   - **Aksi C (Muat Kondisi Terminal Realistis)**: Klik tombol **`Muat Skenario Aktif`** di kanan atas! Layar otomatis masuk ke `02 Live Yard 3D` dengan Yard sudah terisi nyata (**Blok A: 2 kontainer, Karantina Blok B: 1 kontainer, Blok C Ekspor: 3 kontainer, Dek Kapal Impor: 2 kontainer siap bongkar**).
   - **Narasi**:
     > *"Kami menerapkan prinsip Single Source of Truth (SSoT): data kargo cukup diinput satu kali dengan validasi check-digit ISO 6346 dan pilihan kondisi Normal maupun Bermasalah/Ditolak. Agar yard tidak kosong seperti simulasi satu kontainer, kita aktifkan Skenario Terminal Aktif sehingga terlihat nyata kondisi penimbunan di Blok A, Karantina Blok B, dan Staging Ekspor Blok C."*
2. **Demo Alur Handoff Terpandu (Opsi B) — Inbound `CMAU-458210-1` (di Blok A2-1)**:
   - **Aksi**: Di dropdown Inbound panel kanan 3D, pilih **`CMAU-458210-1`** (sudah terparkir di `A2-1`, Tahap 3, status `WAITING`).
   - Pastikan centang **`Pandu ke Halaman Departemen`** aktif. Pada Stage Director bawah, klik **`Proses Pengeluaran di CEISA 4.0 ->`**.
   - **Di halaman `CEISA 4.0`**: Tunjukkan banner biru-navy **`SIMULASI TERPANDU`** di atas, dokumen BC 2.3 otomatis terpilih, kalkulasi penangguhan pajak PLB (`BM 5% + PPN 11% + PPh 22 2,5% = Rp 0 kas`), lalu klik **`Terbitkan SPPB / NPE`** (yang disorot) -> layar **otomatis kembali ke Live Yard 3D**!
   - *(Opsional 10 detik)* Buka `CEISA 4.0` -> klik **`Unduh SPPB / NPE (PDF)`** untuk menunjukkan dokumen resmi berkop DJBC dengan Barcode CODE128.
3. **Buka menu `WMS, WCS & TMS` -> Tab `Peta Yard 108-Lot`**:
   - **Aksi**: Tunjukkan peta 108 slot tersinkron 1:1 dengan 3D (Blok A, B, C terlihat terisi persis sama!), klik **`Aktifkan Freeze Opname`** sebentar untuk menjelaskan bahwa mutasi gerbang & perintah WCS PLC terkunci `HTTP 423` selama audit fisik, lalu matikan kembali agar demo 3D tetap lancar.
4. **Buka menu `ERP & Billing`**:
   - **Aksi**: Tunjukkan pemisahan **Tagihan Kas Operasional** vs **Pajak Ditangguhkan PLB 18,5%**, serta ledger invoice yang bisa dilunasi 1-klik dan diekspor ke **Excel (`.xlsx`)**.

---

### SESI 3 — Live Yard 3D Multi-Kontainer, Kapal Penuh, WCS PLC, E-Seal & CAPEX (Menit 07:00 – 11:00)
**Presenter:** Riyu Abadi Samudra (`Hardware & Infrastructure Specialist`)

1. **Buka `02 Live Yard 3D` — Demo Inbound Bongkar Beruntun Tanpa Kapal Teleport**:
   - **Aksi**: Tunjukkan bar telemetri kiri atas: `YARD: 6/108 | TMS: 8/8 | DEK IMPOR: 2 | KAPAL: 0/4`.
   - Pilih kontainer antrean dek **`HLXU-308114-5`** (Tahap 0) -> klik **`1. Bongkar dari Kapal`**.
   - **Poin penting yang dijelaskan**: Kapal **sudah bersandar** di Dermaga Barat dan STS-01 langsung mengangkat kontainer ke truk `INTERNAL_YARD` (tanpa mengulang animasi sandar dari awal!). Jalankan Tahap 2 (`Scanner`) dan Tahap 3 (`Yard Blok A`) -> kontainer menumpuk menjadi kontainer ke-7 di Yard PLB!
   - Tunjukkan pada Stage Director Tahap 3 bahwa sistem menawarkan **`Bongkar Kargo Berikutnya di Kapal (Sisa 1)`** (membiarkan kontainer ini tetap terparkir berikat di PLB) ATAU proses pengeluaran.
2. **Demo Outbound — Akumulasi Yard Blok C & Kapal Berlayar HANYA Saat Penuh (`4/4`)**:
   - **Aksi**: Klik tab **`Outbound (Ekspor)`** di dock kanan 3D. Tunjukkan di dropdown sudah ada **3 kontainer siap muat di Blok C** (`EGHU-842109-4`, `MSCU-519204-8`, `MRKU-773190-5` berstatus `NPE_ISSUED` & `E-Seal LOCKED`) serta `HLCU-224891-6` (baru masuk Gate-In).
   - Muat kontainer ke-1 (`EGHU-842109-4`) -> klik `5. Muat` -> pilih slot `BAY1-S1` -> STS-02 memuat ke dek kapal.
   - **Tunjukkan aturan Kapal Penuh**: Di bar atas muncul tombol kuning **`Menunggu Penuh (1/4)`** — klik sekali untuk membuktikan sistem **menolak memberangkatkan kapal yang belum penuh** (muncul peringatan *"Kapal belum penuh 1/4 — muat 3 kontainer lagi dari Blok C"*).
   - Muat `MSCU-519204-8` (`2/4`), `MRKU-773190-5` (`3/4`), dan selesaikan/muat `HLCU-224891-6` (`4/4`) *(atau ubah target ke 4 slot / demonstrasikan 2 muatan lalu tunjukkan `Override: Berangkatkan Kapal Parsial` di tab Fasilitas bila waktu presentasi ketat)*. Begitu `4/4` tercapai, tombol berubah hijau **`Berangkatkan Kapal (4/4)`** -> klik untuk memutar animasi klakson & kapal berlayar keluar dermaga!
3. **Buka `WMS, WCS & TMS` -> Tab `[WCS] MHE & PLC`**:
   - **Aksi**: Tunjukkan **11 unit hardware** (`STS-01/02`, `RTG-01..06`, `RFID-GATE-IN-01`, `WB-GATE-01`, `ESL-GW-01`), protokol (`OPC-UA`, `MQTT-TLS`, `Modbus-TCP`), serta log perintah PLC nyata lengkap dengan koordinat `{x, y, z}` dari gerakan 3D barusan.
4. **Buka `Audit Keamanan` & `ERP & Billing` (Kartu CAPEX/ROI)**:
   - **Aksi**: Tunjukkan kontrol **E-Seal JT701**, Peta **Geofencing Leaflet** koridor Priok–Koja–Marunda (`±50m`), tab **`BCP & Mitigasi Risiko` (7 poin)**, lalu tunjukkan kartu **CAPEX Rp 485 Jt · Net Benefit Rp 61,5 Jt/bln · Payback 7,9 Bln · ROI Tahun-1 +52,2%** di `ERP & Billing`.

---

### SESI 4 — Gateway JSON B2B, Ketahanan BCP 5-Paket Surge & AI Agent (Menit 11:00 – 14:00)
**Presenter:** Muhammad Saamii (`Data Integration Specialist`)

1. **Buka `Gateway JSON`**:
   - **Aksi**: Tunjukkan **Diagram Sequence UML 5 Sistem** dan klik uji cepat `200 OK`, lalu uji **`403 Tamper`** dan **`403 Replay Attack`** (membuktikan HMAC-SHA256 + tabel `api_used_nonces`).
2. **Uji Ketahanan BCP 5-Paket Surge (`HTTP 202`) & Flush Buffer**:
   - **Aksi**: Klik tab **`DLQ & BCP 202`** -> klik **`Uji Lonjakan 5-Paket Surge (Mode BCP)`** -> tunjukkan **5/5 paket aman tertampung (`HTTP 202 BUFFERED`) tanpa data hilang**, lalu klik **`Flush BCP Buffer`** -> seluruh 5 paket terkirim tuntas ke CEISA saat jaringan pulih.
3. **Buka `AI Agent` (ReAct & What-If Sandbox)**:
   - **Aksi A (What-If Sandbox Read-Only)**: Klik tab **`What-If Sandbox`** -> pilih skenario **Peak Season +300%** -> klik **`Jalankan Simulasi What-If`** -> tunjukkan grafik perbandingan **Opsi A (Hemat)** vs **Opsi B (Balanced)** vs **Opsi C (Express 3PL)** terhadap target OTIF ≥ 95% (0 mutasi database sebelum disetujui manajer!).
   - **Aksi B (Live AI Prompt / Skenario Krisis)**: Kembali ke tab **`ReAct Agent`** -> jalankan skenario **Cold-Chain Vaksin (+2.4°C)** atau persilakan dosen mengetik perintah bebas -> tunjukkan **Reasoning Trace**, **HITL Guardrail**, dan **Diff Before/After**.
4. **Penutup oleh Syalom**: Ringkas manfaat PLB·TOS v4.0 (5 sistem terintegrasi, keamanan kriptografis, ketahanan BCP, efisiensi 74,3%, payback 7,9 bulan) dan buka sesi tanya-jawab.

---

## 4. Pemetaan Kriteria Penilaian Dosen -> Bukti Live di Aplikasi

| Aspek Penilaian Dosen | Bukti Nyata di PLB·TOS v4.0 | Lokasi Menu |
|---|---|---|
| **Arsitektur & Alur Sistem Jelas (Zero Overlap)** | 5 sistem terpisah (`WMS · WCS · TMS · ERP · CEISA`), diagram UML Mermaid, alur 5 tahap Inbound & Outbound dengan Handoff Terpandu Opsi B | `Overview`, `ERP & Billing`, `Gateway JSON` |
| **Akurasi Operasional & Multi-Kontainer Yard** | 108 lot 3-tier + gravitasi + LIFO, akumulasi multi-kontainer Blok A/B/C, kapal ekspor berlayar saat penuh (`4/4` / `8/8`), kapal impor bongkar beruntun | `01 Registrasi Kargo`, `02 Live Yard 3D`, `WMS, WCS & TMS` |
| **Integrasi Hardware & WCS / PLC** | 11 unit MHE (`STS`, `RTG`, `RFID`, `Weighbridge`, `E-Seal JT701`), protokol OPC-UA/MQTT/Modbus-TCP, koordinat 3D `{x,y,z}`, interlock Opname `HTTP 423` | `WMS, WCS & TMS` -> tab `[WCS] MHE & PLC`, `Audit Keamanan` |
| **Peramalan Kuantitatif & Analisis Finansial** | 14 periode historis: **MAE 1,57 TEU**, **MAPE 5,43%**, Cycle Time **-74,3%**, CAPEX **Rp 485 Jt**, Payback **7,9 bln**, ROI 1Y **+52,2%** | `Overview`, `ERP & Billing` |
| **Keamanan Data, BCP & Exception Handling** | HMAC-SHA256, Anti-Replay Nonce, BCP 5-Paket Surge (`HTTP 202`) + Flush, DLQ, Manual Override SHA-256, 7-Poin BCP Risk Matrix, 4 Preset Ditolak | `Gateway JSON`, `Audit Keamanan`, `01 Registrasi Kargo` |
| **Inovasi Digital Twin & AI Decision Support** | Three.js 3D Digital Twin, AI ReAct (Gemini Live / Groq / Ollama) 8 official tools, What-If Sandbox Read-Only + HITL + Diff Inspector | `02 Live Yard 3D`, `AI Agent` |

---

## 5. Bank 15 Pertanyaan Kritis Dosen & Jawaban Teknis Siap Pakai

1. **Apa bedanya PLB dengan gudang pelabuhan / TPS biasa?**
   - Di **PLB (Pusat Logistik Berikat)** berdasarkan PMK 28/2018, importir mendapat **penangguhan Bea Masuk (5%), PPN (11%), dan PPh 22 (2,5%) = total 18,5%** hingga 3 tahun selama barang ditimbun di yard (`Rp 0` kas pajak di muka). Karena itulah pada simulasi Inbound kami, kontainer ditimbun/diakumulasi di Yard Blok A terlebih dahulu dan baru dikeluarkan per permintaan (*call-off*).
2. **Kenapa pada Outbound kapal tidak langsung berlayar setelah 1 kontainer naik?**
   - Secara ekonomi pelayaran (*vessel utilization*), kapal feeder tidak berlayar membawa 1 boks. Sistem kami memisahkan tahap staging di **Yard Blok C (Tahap 1–4)** dari pemuatan kapal (**Tahap 5**), dan mengunci keberangkatan kapal (`HTTP 409 VESSEL_NOT_FULL`) hingga target kapasitas manifest terpenuhi (`4/4` atau `8/8` slot), dengan mekanisme override terkontrol bila ada keberangkatan parsial darurat.
3. **Kenapa CEISA 4.0 tidak boleh langsung memerintah truk TMS?**
   - Untuk mencegah *domain overlap* dan pelanggaran audit. CEISA 4.0 adalah sistem otoritas kepabeanan (DJBC), bukan pengelola armada swasta. Jalur resmi di arsitektur kami: `CEISA 4.0 -> ERP (validasi billing & dokumen) -> WMS (otorisasi pelepasan lot) -> WCS (perintah RTG/Gate) -> TMS (penugasan truk)`.
4. **Bagaimana jika kontainer yang mau diambil tertumpuk di bawah (Tier 1) oleh kontainer lain di Tier 2?**
   - Backend `api.php` menegakkan **LIFO Safety (`checkStackRemovalAllowed`)** dan **Gravitasi 3-Tier** di level database. Pengambilan Tier 1 akan ditolak oleh server selama Tier 2/3 di atasnya belum direlokasi terlebih dahulu.
5. **Apa yang terjadi jika berat aktual di Weighbridge berbeda dengan dokumen BC 2.3 / PEB?**
   - Toleransi sistem adalah **±5%**. Jika deviasi melebihi 5% (dapat diuji langsung lewat preset **`Deviasi Berat (+11.4%)`**), Portal Scanner menolak otomatis (`MISMATCH`), memblokir masuk ke Blok A reguler, dan mengalihkan kontainer ke **Blok B Karantina Bea Cukai**.
6. **Siapa yang berhak membuka dan mengunci E-Seal JT701?**
   - **Hanya Otoritas Bea Cukai (DJBC)**. Pada Inbound, kontainer datang `LOCKED` dan baru boleh dibuka (`UNLOCKED`) pada Tahap 4B *setelah* `SPPB_HIJAU` terbit. Pada Outbound, kontainer masuk `UNSEALED` dan dikunci Bea Cukai pada Tahap 4 *setelah* `NPE_ISSUED` terbit. Jika kabel dipotong (`TAMPERED`), Gate-Out & Loading diblokir total.
7. **Bagaimana sistem menangani koneksi ke server CEISA DJBC yang tiba-tiba down saat jam sibuk?**
   - Menggunakan mekanisme **BCP Store-and-Forward (`HTTP 202 BUFFERED`)** yang kami uji langsung dengan **5-Paket Surge Burst**. Transaksi tetap diterima lokal tanpa menghentikan antrean truk di gerbang, lalu otomatis di-replay (`Flush BCP Buffer`) saat koneksi pulih. Untuk error permanen tersedia **Dead Letter Queue (DLQ)** dan **Manual Override** ber-audit SHA-256.
8. **Apa bukti keamanan pertukaran data JSON antar sistem bukan sekadar dummy?**
   - Setiap request POST ditandatangani dengan **HMAC-SHA256** kanonik + timestamp UTC (`±300 detik`) + nonce unik yang disimpan di tabel MySQL `api_used_nonces`. Jika 1 karakter diubah muncul `HTTP 403 Tamper`, dan jika paket yang sama dikirim ulang muncul `HTTP 403 Replay Attack`.
9. **Kenapa armada truk dipisah antara `INTERNAL_YARD` dan `EXTERNAL_TMS`?**
   - Sesuai keselamatan terminal pelabuhan: headtruck `INTERNAL_YARD` khusus hilir-mudik di area steril dermaga–yard (STS <-> RTG), sedangkan `EXTERNAL_TMS` melayani jalan raya tol dari/ke pabrik importir/eksportir.
10. **Bagaimana cara menjamin paritas data stok fisik yard dengan database saat audit?**
    - Lewat fitur **Stock Opname Freeze** di halaman WMS Yard. Saat aktif, seluruh mutasi gerbang, Inbound, Outbound, dan perintah WCS PLC diblokir server dengan **`HTTP 423 Locked`** hingga audit 1:1 selesai dan sertifikat hash SHA-256 diterbitkan.
11. **Dari mana angka MAPE 5,43% dan Payback Period 7,9 bulan berasal?**
    - Dihitung dinamis dari tabel `plb_forecast_metrics` (14 periode data aktual vs peramalan TEU -> `MAE = 1,57 TEU`, `MAPE = 5,43%`). Investasi **CAPEX Rp 485 juta** (perangkat keras RFID, Weighbridge, E-Seal, server & integrasi) menghasilkan penghematan bersih **Rp 61,5 juta/bulan** setelah OPEX Rp 24,5 juta/bulan -> `485 / 61,5 = 7,9 bulan` (`ROI Tahun-1 +52,2%`).
12. **Apakah AI Agent bisa seenaknya mengubah data Bea Cukai atau mengeluarkan biaya tak terbatas?**
    - **Tidak.** AI Agent dilindungi **Policy Guardrail** (`guardrail_max_cost_idr` Rp 1.000.000 dan `hitl_require_customs_approval = true`). Keputusan berisiko atau bernilai tinggi otomatis masuk antrean **Human-in-the-Loop (HITL)** untuk disetujui/ditolak Manajer, serta tersedia **What-If Sandbox Read-Only** yang tidak menyentuh database sama sekali sebelum disetujui.
13. **Bagaimana jika tidak ada kuota API Gemini atau tidak ada internet saat operasional?**
    - Sistem mendukung **3 provider** (Google Gemini Live, Groq, dan Local Ollama) serta memiliki engine deterministik lokal sebagai fallback agar operasional terminal tidak pernah bergantung pada cloud eksternal.
14. **Bagaimana 3D Digital Twin tahu posisi persis setiap kontainer?**
    - Setiap dari 108 lot di tabel `yard_slots` menyimpan koordinat fisik 3D (`world_x`, `world_y`, `world_z`) dan kode RTG (`RTG-01` s.d. `RTG-06`). Saat WCS mengeluarkan perintah PLC, koordinat yang sama persis dipakai oleh RTG di Three.js.
15. **Bagaimana bila ada kesalahan input atau dosen ingin menguji dari awal lagi?**
    - Cukup klik **`Reset Yard Kosong`** untuk kembali ke 0 kontainer dalam <1 detik, atau klik **`Muat Skenario Aktif`** untuk kembali ke kondisi terminal aktif multi-kontainer tanpa perlu menginput ulang manual.
