<!-- HALAMAN MANAJEMEN OPERASIONAL (OPERATIONS WORKSPACE - 100% MYSQL DATABASE INTEGRATED) -->
<!-- SESUAI ARAHAN DOSEN: DUA SKENARIO UTAMA (PENERIMAAN DARI KAPAL & PENGIRIMAN EKSPOR) + DWELLING TIME & YARD -->
<div id="page-operasional" class="hidden w-full flex-1 min-h-0 overflow-y-auto flex flex-col bg-[#F4EFE6] text-[#1F1D1A]"> <!-- LAYER 1: HEADER & NAVIGASI SUB-MODUL --> <header class="px-6 py-4 bg-[#FBF9F5] border-b border-[#DDD5C5] flex flex-col md:flex-row md:items-center justify-between gap-4 shrink-0"> <div> <div class="flex items-center gap-2 text-[11px] font-mono uppercase tracking-wider text-[#756C5F]"> <span class="text-[#1B4D63] font-semibold">WMS · WCS · TMS OPERATIONS</span> <span>·</span> <span>PT MTO (plb_db · SSoT)</span> </div> <h1 class="font-semibold text-xl text-[#1F1D1A] tracking-tight mt-0.5">Operasional Gudang (WMS), Kontrol MHE (WCS) &amp; Armada (TMS)</h1> <p class="text-[#544D44] text-xs mt-0.5">Seluruh data Inbound, Outbound, Slot Yard 108-Lot, Instruksi PLC MHE, Armada TMS, dan Dwelling Time terwarisi otomatis dari SSoT MySQL (Zero Re-entry).</p> </div> <!-- 6 Tab Toggle Responsif (Pemisahan Tegas [WMS] | [WCS] | [TMS]) --> <div class="flex flex-wrap items-center gap-2"> <div class="flex flex-wrap items-center gap-1 p-1 bg-[#F4EFE6] rounded border border-[#DDD5C5]"> <button id="tab-btn-inbound" onclick="switchOpsTab('inbound')" class="px-2.5 py-1.5 rounded text-[11px] font-semibold transition bg-[#1B4D63] text-[#FBF9F5] flex items-center gap-1.5"> <span class="px-1 py-0.5 rounded bg-[#FBF9F5]/15 font-mono text-[11px] font-bold">WMS</span> <span>Inbound</span> </button> <button id="tab-btn-outbound" onclick="switchOpsTab('outbound')" class="px-2.5 py-1.5 rounded text-[11px] font-medium text-[#544D44] hover:text-[#1F1D1A] transition flex items-center gap-1.5"> <span class="px-1 py-0.5 rounded bg-[#E6F0F4] text-[#143B4D] font-mono text-[11px] font-bold">WMS</span> <span>Outbound</span> </button> <button id="tab-btn-yard" onclick="switchOpsTab('yard')" class="px-2.5 py-1.5 rounded text-[11px] font-medium text-[#544D44] hover:text-[#1F1D1A] transition flex items-center gap-1.5"> <span class="px-1 py-0.5 rounded bg-[#E6F0F4] text-[#143B4D] font-mono text-[11px] font-bold">WMS</span> <span>Yard 108-Lot</span> </button> <button id="tab-btn-wcs" onclick="switchOpsTab('wcs')" class="px-2.5 py-1.5 rounded text-[11px] font-medium text-[#544D44] hover:text-[#1F1D1A] transition flex items-center gap-1.5"> <span class="px-1 py-0.5 rounded bg-[#F6F2FF] text-[#491D8B] font-mono text-[11px] font-bold">WCS</span> <span>MHE &amp; PLC</span> </button> <button id="tab-btn-tms" onclick="switchOpsTab('tms')" class="px-2.5 py-1.5 rounded text-[11px] font-medium text-[#544D44] hover:text-[#1F1D1A] transition flex items-center gap-1.5"> <span class="px-1 py-0.5 rounded bg-[#DEFBE6] text-[#0E6027] font-mono text-[11px] font-bold">TMS</span> <span>Armada &amp; SPK</span> </button> <button id="tab-btn-dwelling" onclick="switchOpsTab('dwelling')" class="px-2.5 py-1.5 rounded text-[11px] font-medium text-[#544D44] hover:text-[#1F1D1A] transition flex items-center gap-1.5"> <span class="px-1 py-0.5 rounded bg-[#E6F0F4] text-[#143B4D] font-mono text-[11px] font-bold">WMS</span> <span>Dwelling Time</span> </button> </div> <button onclick="if(window.app && app.syncDatabaseState) app.syncDatabaseState(true);" title="Muat Ulang Data dari MySQL" class="px-3 py-1.5 rounded bg-[#1B4D63] hover:bg-[#143B4D] text-white text-xs font-semibold transition inline-flex items-center gap-1.5 shrink-0"> <i data-lucide="refresh-cw" class="w-3.5 h-3.5"></i> <span>Sync DB</span> </button> </div> </header> <!-- ========================================================================= --> <!-- SKENARIO 1: TAB PENERIMAAN KONTAINER DARI KAPAL (INBOUND - MYSQL DB)      --> <!-- ========================================================================= --> <div id="ops-content-inbound" class="flex-1 p-6 space-y-6"> <!-- Progress Steps Tracker (Standar Kanonik 5-Tahap Inbound · Zero Re-entry SSoT) --> <div class="bg-[#FBF9F5] rounded-md border border-[#DDD5C5] p-4"> <div class="flex flex-wrap items-center justify-between gap-2 mb-3 pb-2.5 border-b border-[#DDD5C5]"> <span class="text-xs font-semibold uppercase tracking-wider text-[#1F1D1A] flex items-center gap-2"> <span class="w-2 h-2 rounded-full bg-[#1B4D63]"></span> <span>Alur Kanonik 5-Tahap Inbound (BC 2.3)</span> <span class="px-2 py-0.5 rounded bg-[#DEFBE6] text-[#0E6027] border border-[#A7F0BA] font-mono text-[11px] font-semibold">SSoT · ZERO RE-ENTRY</span> </span> <div class="flex items-center gap-2"> <span id="inbound-active-vessel-label" class="text-xs font-mono text-[#544D44]">Kapal: Menunggu SSoT</span> <button type="button" onclick="app.switchPage('input'); if(typeof switchInputSimTab==='function') switchInputSimTab('INBOUND');" class="px-3 py-1.5 rounded bg-[#1B4D63] hover:bg-[#143B4D] text-white text-xs font-semibold transition inline-flex items-center gap-1.5"> <i data-lucide="file-plus-2" class="w-3.5 h-3.5"></i> <span>Registrasi Kargo Baru (Single Entry)</span> </button> </div> </div> <!-- Hidden legacy DOM compatibility container (Zero duplicate manual entry in WMS) --> <div id="form-new-inbound-db" class="hidden" aria-hidden="true"> <input id="new-inb-container" type="hidden" value=""> <input id="new-inb-importer" type="hidden" value=""> <input id="new-inb-commodity" type="hidden" value=""> <input id="new-inb-hs" type="hidden" value=""> <input id="new-inb-bc" type="hidden" value=""> <input id="new-inb-decl-kg" type="hidden" value="19500"> <input id="new-inb-act-kg" type="hidden" value="19720"> <input id="new-inb-plate" type="hidden" value=""> <input id="new-inb-driver" type="hidden" value=""> <select id="new-inb-ceisa"><option value="SPPB_HIJAU">SPPB_HIJAU</option></select> </div> <div class="grid grid-cols-2 md:grid-cols-5 gap-2 text-left text-xs"> <div id="ops-inb-step-0" class="p-2.5 rounded border border-[#DDD5C5] bg-[#F4EFE6] text-[#393939]"> <div class="text-[11px] font-mono font-semibold text-[#756C5F] uppercase">Tahap 1 · STS-01</div> <div class="font-semibold text-[#1F1D1A] mt-0.5">Kapal Sandar &amp; Bongkar</div> </div> <div id="ops-inb-step-1" class="p-2.5 rounded border border-[#DDD5C5] bg-[#F4EFE6] text-[#393939]"> <div class="text-[11px] font-mono font-semibold text-[#756C5F] uppercase">Tahap 2 · RFID + WB</div> <div class="font-semibold text-[#1F1D1A] mt-0.5">Portal Scanner Gate-In</div> </div> <div id="ops-inb-step-2" class="p-2.5 rounded border border-[#DDD5C5] bg-[#F4EFE6] text-[#393939]"> <div class="text-[11px] font-mono font-semibold text-[#756C5F] uppercase">Tahap 3 · RTG Blok A/B</div> <div class="font-semibold text-[#1F1D1A] mt-0.5">Penumpukan Yard PLB</div> </div> <div id="ops-inb-step-3" class="p-2.5 rounded border border-[#DDD5C5] bg-[#F4EFE6] text-[#393939]"> <div class="text-[11px] font-mono font-semibold text-[#756C5F] uppercase">Tahap 4 · CEISA &amp; E-Seal</div> <div class="font-semibold text-[#1F1D1A] mt-0.5">SPPB &amp; Lepas Segel</div> </div> <div id="ops-inb-step-4" class="p-2.5 rounded border border-[#DDD5C5] bg-[#F4EFE6] text-[#393939]"> <div class="text-[11px] font-mono font-semibold text-[#756C5F] uppercase">Tahap 5 · TMS Eksternal</div> <div class="font-semibold text-[#1F1D1A] mt-0.5">Gate-Out ke Customer</div> </div> </div> </div> <!-- Master-Detail Split Grid: Manifest List (5 Kolom) + Stasiun Verifikasi & E-Seal (7 Kolom) --> <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 min-h-0"> <!-- KOLOM KIRI (5 Kolom): Manifest Kedatangan Kapal dari Database MySQL --> <div class="lg:col-span-5 bg-[#FBF9F5] rounded-xl border border-slate-200 shadow-sm flex flex-col p-5 max-h-[680px]"> <div class="flex items-center justify-between pb-3 border-b border-slate-100 mb-3"> <div> <h2 class="text-sm font-bold text-slate-800">Manifes Kontainer dari Kapal (MySQL)</h2> <p class="text-xs text-slate-400 mt-0.5">Klik kontainer untuk memilih atau jalankan simulasi berbeda tiap siklus</p> </div> <span id="inbound-manifest-count-badge" class="px-2.5 py-1 rounded-full bg-blue-50 text-blue-700 font-bold text-xs border border-blue-200"> 7 Kontainer DB
                    </span> </div> <!-- Daftar Kontainer Inbound (Dirender Dinamis dari Tabel inbound_manifest) --> <div id="inbound-manifest-list" class="space-y-3 overflow-y-auto pr-1 flex-1"> <!-- Populated dynamically by renderOperasionalInboundFromDb() --> </div> </div> <!-- KOLOM KANAN (7 Kolom): Stasiun Konfirmasi Fisik, Timbangan, & Otorisasi E-Seal --> <div class="lg:col-span-7 space-y-6"> <!-- Banner Kontainer Aktif & Tombol Simulasi 3D Langsung (Clean Maritime Light) --> <div class="bg-[#FBF9F5] rounded-md p-4 text-[#1F1D1A] border border-[#DDD5C5] border-l-4 border-l-[#1B4D63] flex flex-col sm:flex-row sm:items-center justify-between gap-3"> <div> <div class="flex items-center gap-2"> <span id="inbound-detail-cn" class="font-mono text-base font-bold text-[#1F1D1A]">TEMU-481920-4</span> <span id="inbound-detail-vessel" class="px-2 py-0.5 rounded bg-[#E6F0F4] border border-[#B4CED9] text-[#1B4D63] text-[11px] font-semibold">MV Meratus Singapore</span> </div> <p id="inbound-detail-sub" class="text-xs text-[#544D44] mt-1">Importir: PT Astra Agro Lestari Tbk | Komoditas: Komponen Traktor Pertanian (HS: 8432.90.00)</p> </div> <div class="flex items-center gap-2 shrink-0"> <button onclick="simulateSelectedInboundIn3D()" class="px-3.5 py-2 rounded-md bg-[#1B4D63] hover:bg-[#143B4D] text-white text-xs font-semibold transition inline-flex items-center gap-1.5"> <i data-lucide="play" class="w-3.5 h-3.5"></i> <span>Simulasikan di Live 3D</span> </button> </div> </div> <!-- Stasiun Portal Scanner Gate-In & Toleransi Berat --> <div id="ops-scanner-station-card" class="bg-[#FBF9F5] rounded-md border border-[#DDD5C5] p-5"> <div class="flex items-center justify-between pb-3 border-b border-[#DDD5C5] mb-4"> <div class="flex items-center gap-2.5"> <div class="w-8 h-8 rounded bg-[#E6F0F4] border border-[#B4CED9] text-[#143B4D] flex items-center justify-center shrink-0"> <i data-lucide="scan-line" class="w-4 h-4"></i> </div> <div> <h3 class="text-sm font-semibold text-[#1F1D1A]">Portal Scanner Gate-In (RFID &amp; Weighbridge 60T)</h3> <p class="text-xs text-[#544D44]">Pencocokan otomatis identitas &amp; berat kontainer terhadap Manifes BC 2.3 tanpa membuka E-Seal</p> </div> </div> <span id="inbound-rfid-badge" class="px-2.5 py-1 rounded text-xs font-mono font-semibold bg-[#DEFBE6] text-[#0E6027] border border-[#A7F0BA]"> SCANNER: STANDBY
                        </span> </div> <div class="grid grid-cols-1 md:grid-cols-2 gap-4 items-center"> <!-- LED Display Digital --> <div class="bg-[#EFE9DE] rounded-md p-4 border border-[#D4CAB6] text-center"> <span class="text-[11px] font-mono uppercase text-[#6B6256] tracking-wider block">Sensor Timbangan Aktual</span> <div id="inbound-weight-display" class="font-mono text-3xl font-bold text-[#1F6B48] mt-1 tracking-wider tabular-nums"> 0 <span class="text-sm text-[#1F6B48] font-normal">KG</span> </div> <span id="inbound-eseal-id-label" class="text-[11px] text-[#1B4D63] font-mono block mt-1">E-Seal ID: -</span> </div> <!-- Data Komparasi Toleransi --> <div class="space-y-2 text-xs"> <div class="flex justify-between text-[#544D44]"> <span>Berat Dokumen (BC 2.3):</span> <span id="inbound-doc-weight" class="font-mono font-semibold text-[#1F1D1A]">0 KG</span> </div> <div class="flex justify-between text-[#544D44]"> <span>Selisih Fisik vs Dokumen:</span> <span id="inbound-weight-delta" class="font-mono font-semibold text-[#198038]">0 KG (0.00%)</span> </div> <!-- Bar Toleransi 5% --> <div class="pt-1"> <div class="flex justify-between text-[11px] font-medium text-[#544D44] mb-1"> <span>Batas Toleransi Wajar (Maks. 5.0%)</span> <span id="inbound-tol-status" class="font-semibold text-[#198038]">Standby</span> </div> <div class="w-full bg-[#E0E0E0] rounded-sm h-2 overflow-hidden"> <div id="inbound-tol-bar" class="bg-[#198038] h-2 transition-all" style="width: 0%"></div> </div> </div> </div> </div> <!-- Aksi Langsung Stasiun Scanner (Terhubung ke Simulasi 3D Opsi B) --> <div class="mt-4 pt-3.5 border-t border-[#DDD5C5] flex flex-wrap items-center justify-between gap-2"> <span class="text-[11px] font-mono text-[#544D44]">Tahap 2 Inbound · Hasil scan langsung disimpan ke MySQL &amp; WCS PLC</span> <div class="flex flex-wrap items-center gap-2"> <button id="btn-ops-run-scanner-auto" type="button" onclick="window.app && app.executeHandoffScannerFromPage && app.executeHandoffScannerFromPage('AUTO')" class="px-3.5 py-1.5 rounded bg-[#1B4D63] hover:bg-[#143B4D] text-white text-xs font-semibold transition inline-flex items-center gap-1.5"> <i data-lucide="scan-line" class="w-3.5 h-3.5"></i> <span>Jalankan Verifikasi Scanner (Auto)</span> </button> <button id="btn-ops-run-scanner-mismatch" type="button" onclick="window.app && app.executeHandoffScannerFromPage && app.executeHandoffScannerFromPage('MISMATCH')" class="px-3 py-1.5 rounded bg-[#FFF1F1] hover:bg-[#FFD7D9] text-[#A2191F] border border-[#FFB3B8] text-xs font-semibold transition"> Uji Mismatch / Berat &gt; 5%
                            </button> </div> </div> </div> <!-- Panel Otorisasi E-Seal Berbasis Status CEISA (ATURAN KUNCI DOSEN POIN 3 & 4) --> <div class="bg-[#FBF9F5] rounded-xl border border-slate-200 shadow-sm p-5 space-y-4"> <div class="flex items-center justify-between pb-3 border-b border-slate-100"> <div class="flex items-center gap-2"> <span class="text-lg"></span> <div> <h3 class="text-sm font-bold text-slate-800">Kontrol Pelepasan Kunci E-Seal (Electronic Seal)</h3> <p class="text-xs text-slate-400">Aturan Dosen: E-Seal HANYA boleh dibuka jika kepabeanan menerbitkan SPPB</p> </div> </div> <div id="inbound-eseal-indicator" class="flex items-center gap-2 px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-700"> <span class="w-2 h-2 rounded-full bg-amber-500"></span> <span id="inbound-eseal-status-text">TERKUNCI AMAN (LOCKED)</span> </div> </div> <!-- Status Box Respons CEISA --> <div id="inbound-customs-decision-box" class="p-3.5 rounded-xl border border-emerald-200 bg-emerald-50/60 flex items-start justify-between gap-2"> <div> <div class="text-xs font-bold text-emerald-900 flex items-center gap-1.5 flex-wrap"> <span> Respon Resmi API CEISA:</span> <span id="inbound-ceisa-decision-badge" class="px-2 py-0.5 rounded bg-emerald-600 text-white text-[11px] font-bold">SPPB DITERBITKAN (Jalur Hijau)</span> </div> <p id="inbound-ceisa-decision-desc" class="text-xs text-emerald-800 mt-1">Dokumen Nomor: 000481/BC23/2026 telah diverifikasi otomatis. Kargo memenuhi syarat penangguhan bea masuk PLB.</p> </div> <div class="flex flex-col items-end gap-1 shrink-0"> <span id="inbound-ceisa-http-code" class="text-xs font-mono text-emerald-700 font-semibold bg-emerald-100 px-2 py-1 rounded">200 OK</span> <button type="button" onclick="app.switchPage('customs')" class="text-[11px] font-bold text-[#1B4D63] hover:underline"> Buka CEISA 4.0 →</button> <button onclick="changeInboundCustomsDecisionDb('SPPB_HIJAU')" class="text-[11px] font-bold text-emerald-700 hover:underline">Set SPPB Hijau</button> <button onclick="changeInboundCustomsDecisionDb('JALUR_MERAH')" class="text-[11px] font-bold text-rose-600 hover:underline">Set Jalur Merah</button> </div> </div> <!-- Tombol Aksi Kunci / Lepas E-Seal --> <div class="flex items-center gap-3 pt-2"> <button id="btn-unlock-eseal" onclick="unlockESealAction()" class="flex-1 px-4 py-2.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs shadow-md transition flex items-center justify-center gap-2"> <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 11V7a4 4 0 118 0m-4 8v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2z"/></svg> <span>Lepas Kunci E-Seal (Berdasarkan SPPB)</span> </button> <button onclick="lockESealActionDb()" class="px-4 py-2.5 rounded-lg border border-slate-300 text-slate-600 hover:bg-slate-100 text-xs font-semibold transition"> Kunci Kembali
                        </button> </div> <!-- Area TMS: Penugasan Truk Pengangkut (Arahan Dosen Poin 8) --> <div class="mt-4 pt-4 border-t border-slate-100 bg-slate-50/70 p-3.5 rounded-xl border border-slate-200"> <div class="flex items-center justify-between mb-2"> <span class="text-xs font-bold text-slate-700 flex items-center gap-1.5"> <span> Pengaturan Armada TMS (Transport Management System)</span> </span> <span id="inbound-yard-slot-badge" class="text-[11px] text-blue-600 font-semibold">Lokasi Yard: A-01</span> </div> <div class="grid grid-cols-3 gap-2 text-xs"> <div class="p-2 bg-[#FBF9F5] rounded-lg border border-slate-200"> <span class="text-[11px] text-slate-400 block">Armada Truk Terdaftar</span> <span id="inbound-tms-truck" class="font-mono font-bold text-slate-800">B 9021 TXT</span> </div> <div class="p-2 bg-[#FBF9F5] rounded-lg border border-slate-200"> <span class="text-[11px] text-slate-400 block">Pengemudi (Driver ID)</span> <span id="inbound-tms-driver" class="font-medium text-slate-800">Budi Santoso (DRV-088)</span> </div> <div class="p-2 bg-[#FBF9F5] rounded-lg border border-slate-200"> <span class="text-[11px] text-slate-400 block">Izin Gate-Out</span> <span id="inbound-tms-gateout" class="font-bold text-emerald-600">TEROTORISASI</span> </div> </div> </div> </div> </div> </div> </div> <!-- ========================================================================= --> <!-- SKENARIO 2: TAB PENGIRIMAN KONTAINER UNTUK EKSPOR (OUTBOUND - MYSQL DB)   --> <!-- ========================================================================= --> <div id="ops-content-outbound" class="flex-1 p-6 space-y-6 hidden"> <!-- Progress Steps Tracker Outbound (Arahan Dosen Poin 5) --> <div class="bg-[#FBF9F5] rounded-xl border border-slate-200 p-4 shadow-sm"> <div class="flex items-center justify-between mb-3 pb-2 border-b border-slate-100"> <span class="text-xs font-bold uppercase tracking-wider text-slate-600 flex items-center gap-1.5"> <span class="w-2 h-2 rounded-full bg-emerald-600"></span> Alur Kanonik 5-Tahap Outbound (PEB 3.0 — Tabel <code class="text-[#1B4D63]">outbound_exports</code>)
                </span> <span class="px-2 py-0.5 rounded bg-[#DEFBE6] text-[#0E6027] border border-[#A7F0BA] font-mono text-[11px] font-semibold">SSoT · ZERO RE-ENTRY</span> </div> <div class="grid grid-cols-2 md:grid-cols-5 gap-2 text-left text-xs"> <div id="ops-out-step-0" class="p-2.5 rounded border border-[#DDD5C5] bg-[#F4EFE6] text-[#393939]"> <div class="text-[11px] font-mono font-semibold text-[#756C5F] uppercase">Tahap 1 · Gate &amp; PEB</div> <div class="font-semibold text-[#1F1D1A] mt-0.5">Gate-In &amp; Manifes PEB 3.0</div> </div> <div id="ops-out-step-1" class="p-2.5 rounded border border-[#DDD5C5] bg-[#F4EFE6] text-[#393939]"> <div class="text-[11px] font-mono font-semibold text-[#756C5F] uppercase">Tahap 2 · RTG Blok C</div> <div class="font-semibold text-[#1F1D1A] mt-0.5">Penumpukan Yard Ekspor</div> </div> <div id="ops-out-step-2" class="p-2.5 rounded border border-[#DDD5C5] bg-[#F4EFE6] text-[#393939]"> <div class="text-[11px] font-mono font-semibold text-[#756C5F] uppercase">Tahap 3 · CEISA 4.0</div> <div class="font-semibold text-[#1F1D1A] mt-0.5">Pemeriksaan &amp; Terbit NPE</div> </div> <div id="ops-out-step-3" class="p-2.5 rounded border border-[#DDD5C5] bg-[#F4EFE6] text-[#393939]"> <div class="text-[11px] font-mono font-semibold text-[#756C5F] uppercase">Tahap 4 · E-Seal JT701</div> <div class="font-semibold text-[#1F1D1A] mt-0.5">Penyegelan Bea Cukai</div> </div> <div id="ops-out-step-4" class="p-2.5 rounded border border-[#DDD5C5] bg-[#F4EFE6] text-[#393939]"> <div class="text-[11px] font-mono font-semibold text-[#756C5F] uppercase">Tahap 5 · STS-02</div> <div class="font-semibold text-[#1F1D1A] mt-0.5">Cek Slot Kapal &amp; Muat</div> </div> </div> </div> <!-- SSoT OUTBOUND CONSUMER BAR (ZERO RE-ENTRY — NO DUPLICATE MANUAL FORM) --> <div id="outbound-register-panel" class="bg-[#EFE9DE] rounded-md border border-[#D4CAB6] p-5 text-[#1F1D1A]"> <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 pb-4 border-b border-[#D4CAB6]"> <div> <div class="inline-flex items-center gap-2 px-2 py-0.5 rounded bg-[#FBF9F5] border border-[#C9BFA9] text-[#1F6B48] text-[11px] font-mono font-semibold uppercase"> SSoT CONSUMER · OUTBOUND PEB 3.0 · ZERO RE-ENTRY DATA
                    </div> <h3 class="text-base font-semibold text-[#1F1D1A] mt-1.5">Kontainer Ekspor Aktif (Terwarisi Otomatis dari Registrasi Kargo)</h3> <p class="text-xs text-[#544D44] mt-0.5">Modul WMS Outbound tidak melakukan ketik ulang manifes; seluruh atribut PEB, berat, E-Seal, dan armada TMS dibaca langsung dari SSoT <code>containers</code>.</p> </div> <div class="flex flex-wrap items-center gap-2 shrink-0"> <button type="button" onclick="app.switchPage('input'); if(typeof switchInputSimTab==='function') switchInputSimTab('OUTBOUND');" class="px-3.5 py-2 bg-[#1B4D63] hover:bg-[#143B4D] text-white text-xs font-semibold rounded transition inline-flex items-center gap-1.5"> <i data-lucide="file-plus-2" class="w-3.5 h-3.5"></i> <span>Registrasi Ekspor Baru (Single Entry)</span> </button> <button type="button" onclick="app.switchPage('3d'); app.switchScenarioMode('OUTBOUND');" class="px-3.5 py-2 bg-[#EFE9DE] hover:bg-[#EFE9DE] text-[#1F1D1A] border border-[#C9BFA9] text-xs font-semibold rounded transition inline-flex items-center gap-1.5"> <i data-lucide="box" class="w-3.5 h-3.5"></i> <span>Buka Live Yard 3D</span> </button> </div> </div> <!-- Read-Only Inherited SSoT Telemetry Strip --> <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 mt-4 text-xs"> <div class="bg-[#FBF9F5] border border-[#D4CAB6] rounded p-3"> <div class="text-[11px] font-mono uppercase text-[#6B6256]">No. Kontainer (SSoT)</div> <div id="ops-out-ro-cn" class="font-mono font-bold text-[#1F6B48] text-sm mt-1">Belum ada data</div> <div id="ops-out-ro-carrier" class="text-[11px] font-mono text-[#544D44] mt-0.5">Pelayaran: -</div> </div> <div class="bg-[#FBF9F5] border border-[#D4CAB6] rounded p-3"> <div class="text-[11px] font-mono uppercase text-[#6B6256]">Eksportir &amp; Komoditas</div> <div id="ops-out-ro-exporter" class="font-semibold text-[#1F1D1A] text-sm mt-1 truncate">-</div> <div id="ops-out-ro-cargo" class="text-[11px] text-[#544D44] mt-0.5 truncate">-</div> </div> <div class="bg-[#FBF9F5] border border-[#D4CAB6] rounded p-3"> <div class="text-[11px] font-mono uppercase text-[#6B6256]">Berat &amp; Pelabuhan Tujuan</div> <div id="ops-out-ro-weight" class="font-mono font-bold text-[#8F5B0A] text-sm mt-1">0 KG</div> <div id="ops-out-ro-dest" class="text-[11px] text-[#544D44] mt-0.5 truncate">-</div> </div> <div class="bg-[#FBF9F5] border border-[#D4CAB6] rounded p-3"> <div class="text-[11px] font-mono uppercase text-[#6B6256]">IoT E-Seal &amp; Truk TMS</div> <div id="ops-out-ro-eseal" class="font-mono font-bold text-[#1B4D63] text-sm mt-1">-</div> <div class="flex items-center justify-between mt-0.5"> <span id="ops-out-eseal-state" class="text-[11px] font-mono text-[#544D44]">STANDBY</span> <span id="ops-out-hash" class="font-mono text-[11px] text-[#6B6256] truncate max-w-[110px]">-</span> </div> </div> </div> <!-- Hidden compatibility inputs auto-hydrated from SSoT (never user double-entry) --> <div class="hidden" aria-hidden="true"> <input id="input-out-container" type="hidden" value=""> <input id="input-out-carrier" type="hidden" value=""> <input id="input-out-exporter" type="hidden" value=""> <input id="input-out-hs" type="hidden" value=""> <input id="input-out-commodity" type="hidden" value=""> <input id="input-out-weight" type="hidden" value="22500"> <input id="input-out-dest" type="hidden" value=""> <input id="input-out-eseal" type="hidden" value=""> <input id="input-out-truck" type="hidden" value=""> <button id="btn-ops-outbound-register" type="button"></button> <span id="ops-out-t1"></span> <span id="ops-out-eseal-badge"></span> </div> </div> <!-- VISUAL WMS GRID (PENAMPUNGAN BLOK C) & VISUALISASI GRID SLOT KAPAL (ANTI PERMAINAN BAWAH TANGAN) --> <div class="grid grid-cols-1 lg:grid-cols-2 gap-6"> <!-- Kartu 1: Tempat Penampungan Blok C --> <div class="bg-[#FBF9F5] rounded-xl border border-slate-200 shadow-sm p-5"> <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-3 border-b border-slate-100 mb-4"> <div> <h3 class="text-sm font-bold text-slate-800 flex items-center gap-2"> <span></span> <span>Tempat Penampungan — Blok C (<code class="text-[#1B4D63]">yard_slots</code>)</span> </h3> <p class="text-xs text-slate-400">Tahap 2 &amp; 3: Kontainer ditumpuk di Penampungan untuk diperiksa &amp; disegel Bea Cukai.</p> </div> <div class="flex items-center gap-2 shrink-0"> <span id="ops-wms-c03-badge" class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200"> Penampungan C: Live
                        </span> <button onclick="app.outboundStage2YardPenampungan(true)" class="px-3 py-1.5 rounded-lg bg-[#1B4D63] hover:bg-[#143B4D] text-white text-xs font-bold transition"> Tahap 2 (Penampungan)
                        </button> </div> </div> <div id="wms-outbound-grid-c" class="grid grid-cols-2 sm:grid-cols-4 gap-2.5 text-center font-mono text-xs max-h-60 overflow-y-auto pr-1"> <!-- Populated dynamically from MySQL yard_slots (C1-1..C18-3) --> </div> </div> <!-- Kartu 2: Visualisasi Ketersediaan Slot di Kapal (Arahan Transkrip Dosen) --> <div class="bg-[#FBF9F5] rounded-xl border border-teal-200 shadow-sm p-5"> <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-3 border-b border-slate-100 mb-4"> <div> <h3 class="text-sm font-bold text-slate-800 flex items-center gap-2"> <span></span> <span>Grid Ketersediaan Slot di Kapal (Vessel Slot Transparency)</span> </h3> <p class="text-xs text-slate-400">Tahap 4: Transparansi slot palka kapal guna mencegah permainan slot bawah tangan sebelum pemuatan crane.</p> </div> <div class="flex items-center gap-2 shrink-0"> <span class="px-2.5 py-1 rounded-full text-[11px] font-mono font-bold bg-[#E6F0F4] text-[#1B4D63] border border-[#B4CED9]"> Slot: <strong id="ops-selected-vessel-slot">BAY1-S1</strong> </span> <button onclick="app.outboundStage4ValidateVesselSlot(true)" class="px-3 py-1.5 rounded-lg bg-teal-600 hover:bg-teal-700 text-white text-xs font-bold transition shrink-0"> Tahap 4 (Validasi Slot)
                        </button> </div> </div> <div id="ops-vessel-slot-grid" class="grid grid-cols-2 sm:grid-cols-4 gap-2.5 text-center font-mono text-xs"> <!-- Populated dynamically from MySQL vessel_slots (BAY1-S1..BAY2-S4) --> </div> </div> </div> <!-- Tabel Kontainer Ekspor Outbound (Dirender Dinamis dari Tabel outbound_exports) --> <div class="bg-[#FBF9F5] rounded-xl border border-slate-200 shadow-sm overflow-hidden"> <div class="p-4 border-b border-slate-100 bg-slate-50 flex flex-wrap items-center justify-between gap-2"> <div> <h3 class="text-sm font-bold text-slate-800">Daftar Kontainer Kesiapan Ekspor (Tabel MySQL <code class="text-emerald-700">outbound_exports</code>)</h3> <p class="text-xs text-slate-400">Klik baris mana saja atau gunakan tombol aksi untuk menjalankan simulasi dengan data kontainer tersebut</p> </div> <span id="outbound-table-count-badge" class="px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 font-bold text-xs border border-emerald-200"> 5 Kontainer Ekspor
                </span> </div> <div class="overflow-x-auto"> <table class="w-full text-sm text-left"> <thead class="bg-slate-50 text-slate-500 uppercase text-[11px] font-bold tracking-wider border-b border-slate-100"> <tr> <th class="px-4 py-3">No. Kontainer &amp; Carrier</th> <th class="px-4 py-3">Dokumen PEB / NPE</th> <th class="px-4 py-3">Eksportir &amp; Komoditas</th> <th class="px-4 py-3">Tujuan &amp; Truk TMS</th> <th class="px-4 py-3">Status Kepabeanan</th> <th class="px-4 py-3">Segel IoT &amp; Slot</th> <th class="px-4 py-3 text-right">Aksi Simulasi (Tahap 1-5)</th> </tr> </thead> <tbody id="outbound-exports-tbody" class="divide-y divide-slate-100 text-xs"> <!-- Populated dynamically from MySQL outbound_exports --> </tbody> </table> </div> </div> </div> <!-- ========================================================================= --> <!-- TAB 3: PENGUKURAN DWELLING TIME & BOTTLENECK ANALYSIS (MYSQL DB)          --> <!-- ========================================================================= --> <div id="ops-content-dwelling" class="flex-1 p-6 space-y-6 hidden"> <!-- Ringkasan Komparasi Efisiensi Waktu Tunggu --> <div class="grid grid-cols-1 md:grid-cols-3 gap-4"> <div class="bg-[#FBF9F5] rounded-xl border border-slate-200 p-5 shadow-sm"> <span class="text-xs text-slate-400 font-semibold uppercase block">Metode Manual Konvensional</span> <div class="text-3xl font-black text-rose-500 mt-1">3.8 Hari (91.2 Jam)</div> <p class="text-xs text-slate-500 mt-1.5">Pemeriksaan fisik dokumen kertas, potong segel timah manual di gate pelabuhan.</p> </div> <div class="bg-[#FBF9F5] rounded-xl border border-slate-200 p-5 shadow-sm"> <span class="text-xs text-slate-400 font-semibold uppercase block">Aktual Database PLB (Otomasi E-Seal &amp; CEISA)</span> <div id="dwelling-db-avg-days" class="text-3xl font-black text-emerald-600 mt-1">0.38 Hari (9.1 Jam)</div> <p class="text-xs text-slate-500 mt-1.5">Dihitung langsung dari rata-rata seluruh kontainer di tabel <code class="text-emerald-700">inbound_manifest</code>.</p> </div> <div class="bg-[#EBF5EE] rounded-md p-5 border border-[#BBDCC6] text-[#1F1D1A]"> <span class="text-xs text-[#1F6B48] font-semibold uppercase block">Efisiensi Dwelling Time</span> <div id="dwelling-db-efficiency" class="text-3xl font-bold font-mono text-[#1F6B48] mt-1">89.8% Lebih Cepat</div> <p class="text-xs text-[#3D372F] mt-1.5">Menghemat biaya demurrage dan memangkas waktu tunggu gerbang pelabuhan.</p> </div> </div> <!-- Breakdown Titik Waktu Tunggu per Tahapan (Dihitung dari Database) --> <div class="bg-[#FBF9F5] rounded-xl border border-slate-200 p-5 shadow-sm space-y-4"> <div class="flex items-center justify-between pb-3 border-b border-slate-100"> <div> <h3 class="text-sm font-bold text-slate-800">Bedah Titik Waktu Tunggu Logistik (Real-Time Database Stage Breakdown)</h3> <p class="text-xs text-slate-400 mt-0.5">Memisahkan waktu bongkar fisik (Pre-Clearance), validasi pabean (Customs), dan penjemputan truk TMS (Post-Clearance)</p> </div> <span id="dwelling-total-hrs-badge" class="text-xs font-semibold px-2.5 py-1 bg-blue-50 text-blue-700 rounded-full border border-blue-200"> Akumulasi Rata-rata: 9.1 Jam
                </span> </div> <div class="space-y-4 text-xs"> <!-- Tahap 1: Pre-Clearance --> <div> <div class="flex justify-between mb-1"> <span class="font-semibold text-slate-700">1. Pre-Clearance (Bongkar Kapal di Dermaga &amp; Alokasi Yard)</span> <span id="dwell-bar-1-label" class="font-mono font-bold text-blue-600">3.7 Jam</span> </div> <div class="w-full bg-slate-100 rounded-full h-2.5 overflow-hidden border border-slate-200"> <div id="dwell-bar-1" class="bg-blue-600 h-2.5 rounded-full transition-all" style="width: 42%"></div> </div> <span class="text-[11px] text-slate-400 mt-0.5 block">Waktu sejak kapal sandar hingga kontainer selesai diturunkan crane ke lapangan.</span> </div> <!-- Tahap 2: Customs Clearance --> <div> <div class="flex justify-between mb-1"> <span class="font-semibold text-slate-700">2. Customs Clearance (Validasi Manifest &amp; Respon Keputusan CEISA 4.0)</span> <span id="dwell-bar-2-label" class="font-mono font-bold text-emerald-600">4.3 Jam</span> </div> <div class="w-full bg-slate-100 rounded-full h-2.5 overflow-hidden border border-slate-200"> <div id="dwell-bar-2" class="bg-emerald-500 h-2.5 rounded-full transition-all" style="width: 38%"></div> </div> <span class="text-[11px] text-slate-400 mt-0.5 block">Waktu pertukaran data dokumen pabean dari submit hingga keluarnya keputusan SPPB / Jalur Merah.</span> </div> <!-- Tahap 3: Post-Clearance & Haulage --> <div> <div class="flex justify-between mb-1"> <span class="font-semibold text-slate-700">3. Post-Clearance (Penugasan Truk TMS, Pelepasan E-Seal, &amp; Gate-Out)</span> <span id="dwell-bar-3-label" class="font-mono font-bold text-amber-600">2.4 Jam</span> </div> <div class="w-full bg-slate-100 rounded-full h-2.5 overflow-hidden border border-slate-200"> <div id="dwell-bar-3" class="bg-amber-500 h-2.5 rounded-full transition-all" style="width: 20%"></div> </div> <span class="text-[11px] text-slate-400 mt-0.5 block">Waktu menunggu armada truk TMS tiba di pelabuhan untuk mengangkut kontainer keluar gerbang.</span> </div> </div> </div> <!-- Tabel Bottleneck Tracer: Penelusuran Keterlambatan per Kontainer dari MySQL --> <div class="bg-[#FBF9F5] rounded-xl border border-slate-200 shadow-sm overflow-hidden"> <div class="p-4 border-b border-slate-100 bg-slate-50 flex items-center justify-between"> <div> <h3 class="text-sm font-bold text-slate-800">Pelacak Bottleneck Kargo (Live dari Tabel MySQL <code class="text-blue-600">inbound_manifest</code>)</h3> <p class="text-xs text-slate-400">Identifikasi titik keterlambatan spesifik per kontainer sesuai arahan dosen</p> </div> </div> <div class="overflow-x-auto"> <table class="w-full text-xs text-left"> <thead class="bg-slate-50 uppercase text-[11px] text-slate-500 font-bold border-b border-slate-100"> <tr> <th class="px-4 py-3">No. Kontainer &amp; Importir</th> <th class="px-4 py-3">Waktu Tiba Kapal</th> <th class="px-4 py-3">Pre-Clearance</th> <th class="px-4 py-3">Durasi Pabean</th> <th class="px-4 py-3">Durasi Truk TMS</th> <th class="px-4 py-3">Total Dwelling</th> <th class="px-4 py-3">Titik Hambatan Utama (Bottleneck)</th> <th class="px-4 py-3">Status Evaluasi</th> </tr> </thead> <tbody id="dwelling-bottleneck-tbody" class="divide-y divide-slate-100 font-mono"> <!-- Populated dynamically from MySQL inbound_manifest --> </tbody> </table> </div> </div> </div> <!-- ========================================================================= --> <!-- TAB 4: LAPANGAN PENUMPUKAN (YARD) & STATUS RTG CRANE (MYSQL yard_slots)   --> <!-- ========================================================================= --> <div id="ops-content-yard" class="flex-1 p-6 space-y-6 hidden"> <!-- 0. YARD STOCK OPNAME FREEZE & DIGITAL PARITY CONTROL (SOP GUDANG) --> <div id="ops-yard-opname-card" class="bg-[#FBF9F5] rounded-md border border-[#DDD5C5] p-4 flex flex-col lg:flex-row lg:items-center justify-between gap-3"> <div class="space-y-1"> <div class="flex items-center gap-2 flex-wrap"> <span class="px-2 py-0.5 rounded bg-[#E6F0F4] text-[#143B4D] border border-[#B4CED9] font-mono text-[11px] font-bold">SOP STOCK OPNAME WMS</span> <h3 class="text-sm font-semibold text-[#1F1D1A]">Kontrol Audit Fisik &amp; Pembekuan Pintu Yard (Freeze Opname)</h3> <span id="ops-opname-status-badge" class="px-2 py-0.5 rounded text-[11px] font-mono font-bold bg-[#DEFBE6] text-[#0E6027] border border-[#A7F0BA]">OPERASI NORMAL</span> </div> <p class="text-[11.5px] text-[#544D44]"> Aktifkan <b>Freeze Opname</b> untuk mengunci mutasi Gate/Inbound/Outbound sementara (HTTP 423) sambil memverifikasi paritas 1:1 antara 108 lot 3D dan database MySQL.
                </p> <div id="ops-opname-result" class="hidden text-[11px] font-mono text-[#143B4D] bg-[#E6F0F4] border border-[#B4CED9] rounded px-2.5 py-1.5 mt-1"></div> </div> <div class="flex flex-wrap items-center gap-2 shrink-0"> <button id="btn-ops-opname-freeze" type="button" onclick="toggleYardOpnameFreeze()" class="px-3 py-1.5 rounded bg-[#1B4D63] hover:bg-[#143B4D] text-white text-xs font-semibold transition inline-flex items-center gap-1.5"> <i data-lucide="lock" class="w-3.5 h-3.5"></i> <span id="btn-ops-opname-freeze-lbl">Freeze In/Out Opname</span> </button> <button id="btn-ops-opname-sampling" type="button" onclick="runYardOpnameAudit('SAMPLING')" class="px-3 py-1.5 rounded bg-[#FBF9F5] hover:bg-[#F4EFE6] text-[#1F1D1A] border border-[#DDD5C5] text-xs font-semibold transition"> Audit Sampling (50%)
                </button> <button id="btn-ops-opname-full" type="button" onclick="runYardOpnameAudit('FULL')" class="px-3 py-1.5 rounded bg-[#1B4D63] hover:bg-[#143B4D] text-white text-xs font-semibold transition"> Audit Penuh (100% Paritas)
                </button> </div> </div> <!-- 1. STATUS 6 RUBBER TYRED GANTRY (RTG) CRANE (1-TO-1 DENGAN LIVE YARD 3D) --> <div> <div class="flex flex-wrap items-center justify-between gap-2 mb-3"> <h2 class="text-base font-bold text-slate-800 flex items-center gap-2"> <span></span> <span>Status 6 Rubber Tyred Gantry (RTG) Crane — Sinkron 3D</span> </h2> <span class="text-xs text-slate-500">RTG-01/02: <b class="text-blue-600">Blok A</b> • RTG-03: <b class="text-amber-600">Blok B</b> • RTG-04/05/06: <b class="text-emerald-600">Blok C</b></span> </div> <div id="ops-rtg-6-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3.5"> <!-- Populated dynamically for RTG-01..RTG-06 from yard_slots --> </div> </div> <!-- 2. MANUAL WMS LOT ALLOCATOR & RELOCATION BAR --> <div id="ops-yard-allocator-card" class="bg-[#FBF9F5] text-[#1F1D1A] rounded-md border border-[#DDD5C5] border-l-4 border-l-[#1B4D63] p-4"> <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3"> <div> <div class="flex items-center gap-2"> <span class="px-2 py-0.5 rounded bg-[#FBF9F5] text-[#1B4D63] border border-[#C9BFA9] font-mono text-[11px] font-semibold">WMS PRECISION DISPATCH</span> <h3 class="text-sm font-semibold text-[#1F1D1A]">Penempatan / Relokasi Lot Presisi (Aturan Gravitasi 3-Tier 40FT)</h3> </div> <p class="text-[11px] text-[#544D44] mt-0.5">Pilih kontainer dan alamat lot tujuan (mis. <code>A1-1</code>, <code>B1-1</code>, <code>C1-1</code>) atau biarkan <b>AUTO</b> untuk alokasi otomatis WMS → WCS RTG.</p> </div> <div class="flex flex-wrap items-center gap-2"> <select id="ops-wms-container-sel" class="px-3 py-1.5 rounded bg-[#E6F0F4] border border-[#B4CED9] text-[#1B4D63] font-mono text-xs font-semibold"> <option value="">-- Pilih Kontainer --</option> </select> <select id="ops-wms-slot-sel" class="px-3 py-1.5 rounded bg-[#FBF9F5] border border-[#C9BFA9] text-[#1F6B48] font-mono text-xs font-semibold"> <option value="AUTO">AUTO — Alokasi Otomatis WMS</option> </select> <button id="btn-ops-assign-wms-slot" type="button" onclick="opsAssignWmsSlotManual()" class="px-3.5 py-1.5 rounded bg-[#1B4D63] hover:bg-[#143B4D] text-white text-xs font-semibold transition"> Tetapkan Lot WMS
                    </button> </div> </div> <div id="ops-wms-feedback" class="hidden mt-2.5 px-3 py-2 rounded text-xs font-semibold"></div> </div> <!-- 3. VISUALISASI DIGITAL TWIN 2D — 108 SLOT PRESISI (36 TAPAK LOT × 3 TIER) --> <div class="bg-[#FBF9F5] rounded-xl border border-slate-200 shadow-sm p-5 space-y-4"> <div class="flex flex-wrap items-center justify-between gap-2 pb-3 border-b border-slate-100"> <div> <h3 class="text-sm font-bold text-slate-800">Peta 2D Alamat Lot Presisi WMS (108 Slot • 36 Tapak × 3 Tier)</h3> <p class="text-xs text-slate-400">Klik slot terisi untuk langsung membidik kamera <b>Live Yard 3D</b> ke lot tersebut. Setiap kartu menampilkan tumpukan vertikal <b>T3 / T2 / T1</b>.</p> </div> <div class="flex flex-wrap items-center gap-3 text-xs"> <div class="flex items-center gap-1.5"><span class="w-3 h-3 rounded bg-blue-500"></span><span>Inbound</span></div> <div class="flex items-center gap-1.5"><span class="w-3 h-3 rounded bg-[#143B4D]"></span><span>Export Ready</span></div> <div class="flex items-center gap-1.5"><span class="w-3 h-3 rounded bg-emerald-500"></span><span>SPPB Siap Rilis</span></div> <div class="flex items-center gap-1.5"><span class="w-3 h-3 rounded bg-rose-500"></span><span>Hold / Karantina</span></div> <div class="flex items-center gap-1.5"><span class="w-3 h-3 rounded bg-slate-200"></span><span>Kosong (EMPTY)</span></div> </div> </div> <div class="grid grid-cols-1 xl:grid-cols-3 gap-5"> <!-- BLOK A: Area Inbound / Impor (RTG-01 & RTG-02: A1..A12) --> <div class="border border-blue-200/80 rounded-xl p-4 bg-blue-50/30"> <div class="flex justify-between items-center mb-3 gap-1"> <span class="font-bold text-xs text-blue-900">BLOK A — Inbound / Impor (RTG-01 &amp; RTG-02)</span> <div class="flex items-center gap-1.5 shrink-0"> <span id="wms-blok-a-yor-badge" class="px-1.5 py-0.5 rounded text-[11px] font-mono font-bold bg-[#DEFBE6] text-[#0E6027]">YOR &lt;80%</span> <span id="wms-blok-a-pct" class="text-[11px] font-mono text-blue-700 font-bold">0% (0/36)</span> </div> </div> <div id="yard-grid-blok-a" class="grid grid-cols-2 sm:grid-cols-3 gap-2 font-mono text-[11px]"> <!-- Populated dynamically: A1..A12 (each with T3/T2/T1) --> </div> </div> <!-- BLOK B: Karantina / Hold Bea Cukai (RTG-03: B1..B6) --> <div class="border border-amber-200/80 rounded-xl p-4 bg-amber-50/30"> <div class="flex justify-between items-center mb-3 gap-1"> <span class="font-bold text-xs text-amber-900">BLOK B — Karantina / Hold BC (RTG-03)</span> <div class="flex items-center gap-1.5 shrink-0"> <span id="wms-blok-b-yor-badge" class="px-1.5 py-0.5 rounded text-[11px] font-mono font-bold bg-[#DEFBE6] text-[#0E6027]">YOR &lt;80%</span> <span id="wms-blok-b-pct" class="text-[11px] font-mono text-amber-700 font-bold">0% (0/18)</span> </div> </div> <div id="yard-grid-blok-b" class="grid grid-cols-2 gap-2 font-mono text-[11px]"> <!-- Populated dynamically: B1..B6 (each with T3/T2/T1) --> </div> </div> <!-- BLOK C: Area Ekspor / Outbound (RTG-04, RTG-05, RTG-06: C1..C18) --> <div class="border border-emerald-200/80 rounded-xl p-4 bg-emerald-50/30"> <div class="flex justify-between items-center mb-3 gap-1"> <span class="font-bold text-xs text-emerald-900">BLOK C — Outbound / Ekspor (RTG-04, 05, 06)</span> <div class="flex items-center gap-1.5 shrink-0"> <span id="wms-blok-c-yor-badge" class="px-1.5 py-0.5 rounded text-[11px] font-mono font-bold bg-[#DEFBE6] text-[#0E6027]">YOR &lt;80%</span> <span id="wms-blok-c-pct" class="text-[11px] font-mono text-emerald-700 font-bold">0% (0/54)</span> </div> </div> <div id="yard-grid-blok-c" class="grid grid-cols-2 sm:grid-cols-3 gap-2 font-mono text-[11px]"> <!-- Populated dynamically: C1..C18 (each with T3/T2/T1) --> </div> </div> </div> </div> </div> <!-- ========================================================================= --> <!-- SKENARIO 5: TAB KHUSUS TMS — ARMADA TRUK & DISPATCH ORDERS (WMS -> TMS)   --> <!-- ========================================================================= --> <div id="ops-content-tms" class="flex-1 p-6 space-y-6 hidden"> <!-- Ringkasan Status Armada Truk TMS --> <div class="bg-[#FBF9F5] rounded-xl border border-slate-200 shadow-sm p-5"> <div class="flex flex-wrap items-center justify-between gap-2 pb-3 border-b border-slate-100 mb-4"> <div> <div class="flex items-center gap-2"> <span class="px-2 py-0.5 rounded bg-emerald-100 text-emerald-800 font-mono text-[11px] font-bold"> SYSTEM DOMAIN: TMS</span> <h3 class="text-sm font-bold text-slate-800">Master Ketersediaan Armada Truk (<code class="text-emerald-600">tms_trucks</code>)</h3> </div> <p class="text-xs text-slate-400 mt-0.5">Pemisahan peran ketat: <b>INTERNAL_YARD</b> (Bongkar Dermaga ↔ Yard &amp; Muat Kapal STS-02) vs <b>EXTERNAL_TMS</b> (Gate-In Ekspor &amp; Gate-Out Impor).</p> </div> <button type="button" onclick="app.switchPage('input'); if(typeof switchInputSimTab==='function') switchInputSimTab('TRUCKS');" class="px-3 py-1.5 rounded-lg bg-[#1B4D63] hover:bg-[#143B4D] text-[#FBF9F5] text-xs font-semibold transition"> + Tambah / Kelola Armada TMS
                </button> </div> <div id="ops-tms-fleet-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 text-xs"> <!-- Populated dynamically from tmsTrucks --> </div> </div> <!-- Tabel Perintah Penugasan WMS -> TMS (truck_dispatch_orders) --> <div class="bg-[#FBF9F5] rounded-md border border-[#DDD5C5] overflow-hidden"> <div class="px-5 py-3.5 border-b border-[#DDD5C5] flex flex-wrap items-center justify-between gap-2"> <div> <h3 class="text-sm font-semibold text-[#1F1D1A]">Daftar Perintah Penugasan WMS → TMS (<code class="text-[#1B4D63]">truck_dispatch_orders</code>)</h3> <p class="text-[11px] text-[#544D44]">Setiap instruksi penjemputan/pengantaran kontainer (SPK) yang dikirim oleh WMS ke armada TMS tercatat di sini.</p> </div> <div class="flex items-center gap-2"> <span id="ops-tms-orders-badge" class="px-2.5 py-1 rounded bg-[#DEFBE6] text-[#0E6027] border border-[#A7F0BA] font-mono text-[11px] font-semibold">0 Order</span> <button type="button" onclick="exportTmsDispatchExcel()" class="px-3 py-1 rounded bg-[#FBF9F5] hover:bg-[#F4EFE6] text-[#1F1D1A] border border-[#DDD5C5] text-xs font-semibold transition inline-flex items-center gap-1.5" title="Unduh seluruh perintah SPK TMS dalam format Excel (.xlsx)"> <i data-lucide="file-spreadsheet" class="w-3.5 h-3.5 text-[#198038]"></i> <span>Ekspor SPK (.xlsx)</span> </button> </div> </div> <div class="overflow-x-auto"> <table class="w-full text-left text-xs"> <thead> <tr class="text-[11px] font-semibold uppercase tracking-wider text-[#544D44] border-b border-[#DDD5C5] bg-[#F4EFE6]"> <th class="py-2.5 px-4">Kode Order &amp; Truk</th> <th class="py-2.5 px-3">Kontainer &amp; Alur</th> <th class="py-2.5 px-3">Kategori Peran</th> <th class="py-2.5 px-3">Rute (Asal → Tujuan)</th> <th class="py-2.5 px-4 text-right">Status Order</th> </tr> </thead> <tbody id="ops-tms-dispatch-tbody" class="divide-y divide-[#DDD5C5]"> <tr> <td colspan="5" class="py-8 text-center text-[#756C5F] text-xs">Belum ada perintah penugasan truk (WMS → TMS).</td> </tr> </tbody> </table> </div> </div> </div> <!-- ========================================================================= --> <!-- TAB 6: WCS (WAREHOUSE CONTROL SYSTEM) -> PHYSICAL MHE & PLC TELEMETRY    --> <!-- ========================================================================= --> <div id="ops-content-wcs" class="flex-1 p-6 space-y-5 hidden"> <!-- WCS Telemetry Summary Strip (IBM Carbon Flat Hairline Grid) --> <section class="bg-[#FBF9F5] border border-[#DDD5C5] rounded-md grid grid-cols-2 lg:grid-cols-4 divide-y lg:divide-y-0 lg:divide-x divide-[#DDD5C5]"> <div class="p-4"> <div class="text-[11px] font-mono uppercase tracking-wider text-[#544D44]">Unit MHE Terintegrasi</div> <div id="wcs-kpi-units" class="text-xl font-bold font-mono text-[#1F1D1A] mt-1 tabular-nums">11 Unit</div> <div class="text-[11px] text-[#544D44] mt-0.5">2 STS · 6 RTG · RFID · WB · E-Seal</div> </div> <div class="p-4"> <div class="text-[11px] font-mono uppercase tracking-wider text-[#544D44]">Total Instruksi PLC (DB)</div> <div id="wcs-kpi-commands" class="text-xl font-bold font-mono text-[#1B4D63] mt-1 tabular-nums">0</div> <div class="text-[11px] text-[#544D44] mt-0.5">Tabel <code>wcs_mhe_commands</code></div> </div> <div class="p-4"> <div class="text-[11px] font-mono uppercase tracking-wider text-[#544D44]">Protokol Lapangan</div> <div class="text-sm font-bold font-mono text-[#1F1D1A] mt-1.5">OPC-UA · Modbus-TCP · MQTT</div> <div class="text-[11px] text-[#198038] mt-1">Sinkronisasi Koordinat 3D {X,Y,Z}</div> </div> <div class="p-4 flex flex-col justify-between gap-2"> <div class="flex items-center justify-between"> <span class="text-[11px] font-mono uppercase tracking-wider text-[#544D44]">Uji Diagnostik WCS</span> <span id="wcs-interlock-badge" class="px-2 py-0.5 rounded text-[11px] font-mono font-bold bg-[#DEFBE6] text-[#0E6027] border border-[#A7F0BA]">READY</span> </div> <button type="button" onclick="wcsDispatchDiagnostic()" class="w-full px-3 py-1.5 rounded bg-[#1B4D63] hover:bg-[#143B4D] text-white text-xs font-semibold transition inline-flex items-center justify-center gap-1.5"> <i data-lucide="cpu" class="w-3.5 h-3.5"></i> <span>Kirim Perintah PLC Uji (RTG-01)</span> </button> </div> </section> <!-- Physical MHE Hardware Matrix (11 Units) --> <section class="bg-[#FBF9F5] border border-[#DDD5C5] rounded-md overflow-hidden"> <div class="px-5 py-3.5 border-b border-[#DDD5C5] bg-[#F4EFE6] flex flex-wrap items-center justify-between gap-2"> <div> <h2 class="text-xs font-semibold uppercase tracking-wider text-[#1F1D1A]">Armada Perangkat Fisik MHE &amp; Sensor Gerbang (WCS Bridge)</h2> <p class="text-[11px] text-[#544D44] mt-0.5">Setiap instruksi lot dari WMS diterjemahkan WCS menjadi perintah deterministik ke perangkat fisik dan disinkronkan ke Live Yard 3D.</p> </div> <span class="text-[11px] font-mono text-[#544D44]">Alur Resmi: WMS → WCS → Physical MHE (ACK)</span> </div> <div class="overflow-x-auto"> <table class="w-full text-left text-xs"> <thead> <tr class="text-[11px] font-mono uppercase tracking-wider text-[#544D44] border-b border-[#DDD5C5] bg-[#F4EFE6]"> <th class="py-2.5 px-4">Unit MHE</th> <th class="py-2.5 px-3">Kategori &amp; Zona Fisik</th> <th class="py-2.5 px-3">Protokol</th> <th class="py-2.5 px-3">Perintah Terakhir</th> <th class="py-2.5 px-3">Kontainer / Lot</th> <th class="py-2.5 px-3">Job / Latensi</th> <th class="py-2.5 px-3">Status</th> <th class="py-2.5 px-4 text-right">3D Twin</th> </tr> </thead> <tbody id="wcs-fleet-tbody" class="divide-y divide-[#DDD5C5]"> <tr><td colspan="8" class="py-6 text-center text-[#756C5F] text-xs">Memuat telemetri perangkat MHE...</td></tr> </tbody> </table> </div> </section> <!-- Live PLC Command Stream + Dark Carbon Payload Inspector --> <section class="bg-[#FBF9F5] border border-[#DDD5C5] rounded-md overflow-hidden"> <div class="px-5 py-3.5 border-b border-[#DDD5C5] bg-[#F4EFE6] flex flex-wrap items-center justify-between gap-2"> <div> <h3 class="text-xs font-semibold uppercase tracking-wider text-[#1F1D1A]">Stream Instruksi PLC Real-Time (<code class="text-[#1B4D63]">wcs_mhe_commands</code>)</h3> <p class="text-[11px] text-[#544D44] mt-0.5">Klik salah satu instruksi di kiri untuk memeriksa payload koordinat <code>{x, y, z}</code> &amp; ACK perangkat keras di kanan.</p> </div> <span id="wcs-cmd-count-pill" class="px-2.5 py-1 rounded bg-[#F4EFE6] border border-[#DDD5C5] font-mono text-[11px] font-semibold text-[#1F1D1A]">0 Instruksi</span> </div> <div class="grid grid-cols-1 lg:grid-cols-12 divide-y lg:divide-y-0 lg:divide-x divide-[#DDD5C5]"> <div id="wcs-command-list" class="lg:col-span-7 max-h-[340px] overflow-y-auto divide-y divide-[#DDD5C5]"> <div class="p-6 text-center text-[#756C5F] text-xs">Belum ada perintah PLC. Jalankan simulasi kontainer atau tekan "Kirim Perintah PLC Uji (RTG-01)".</div> </div> <div class="lg:col-span-5 p-4 bg-[#EFE9DE] text-[#1F1D1A] flex flex-col"> <div class="flex items-center justify-between border-b border-[#D4CAB6] pb-2 mb-2.5"> <span class="text-[11px] font-mono font-semibold uppercase tracking-wider text-[#1B4D63]">WCS PLC / Telemetry Payload</span> <span id="wcs-inspector-unit" class="text-[11px] font-mono text-[#6B6256]">-</span> </div> <pre id="wcs-inspector-pre" class="tos-code-block text-[11px] font-mono text-[#1F1D1A] overflow-auto max-h-[280px] whitespace-pre-wrap p-0 border-0">// Pilih baris perintah WCS di kiri untuk memeriksa payload OPC-UA / Modbus-TCP / MQTT.</pre> </div> </div> </section> </div> </div> <!-- SCRIPT PENGATURAN SUB-TAB & LOGIKA OPERASIONAL BERBASIS DATABASE MYSQL -->
<script>
function exportTmsDispatchExcel() {
    const db = window.INITIAL_DB_DATA || {};
    const orders = db.dispatchOrders || [];
    if (!orders.length) {
        if (typeof window.plbNotify === 'function') window.plbNotify('Belum ada perintah penugasan SPK (WMS -> TMS) untuk diekspor ke Excel.', 'warn');
        return;
    }
    const rows = orders.map(o => ({
        'Kode SPK': o.order_code,
        'ID Truk': o.truck_id,
        'No. Kontainer': o.container_no,
        'Alur': o.flow_type,
        'Kategori Peran': o.truck_category || o.required_category || '-',
        'Titik Jemput': o.pickup_point,
        'Titik Tujuan': o.dropoff_point,
        'Status Order': o.order_status,
        'Waktu': o.dispatched_at || o.created_at || '-' }));
    if (typeof window.plbExportExcel === 'function') {
        const fname = `PLB_TMS_Dispatch_${new Date().toISOString().slice(0, 10)}.xlsx`;
        window.plbExportExcel(rows, 'TMS_Dispatch_SPK', fname);
        if (typeof window.plbNotify === 'function') {
            window.plbNotify(`Riwayat SPK TMS (${rows.length} baris) berhasil diekspor ke ${fname}.`, 'success');
        }
    }
}

function switchOpsTab(tab) {
    const tabs = ['inbound', 'outbound', 'yard', 'wcs', 'tms', 'dwelling'];
    const active = 'px-2.5 py-1.5 rounded text-[11px] font-semibold transition bg-[#1B4D63] text-[#FBF9F5] flex items-center gap-1.5';
    const inactive = 'px-2.5 py-1.5 rounded text-[11px] font-medium text-[#544D44] hover:text-[#1F1D1A] transition flex items-center gap-1.5';

    tabs.forEach(t => {
        const btn = document.getElementById('tab-btn-' + t);
        const content = document.getElementById('ops-content-' + t);
        if (btn) btn.className = inactive;
        if (content) content.classList.add('hidden');
    });

    const activeBtn = document.getElementById('tab-btn-' + tab);
    const activeContent = document.getElementById('ops-content-' + tab);
    if (activeBtn) activeBtn.className = active;
    if (activeContent) activeContent.classList.remove('hidden');

    if (typeof renderAllDatabaseViews === 'function') {
        renderAllDatabaseViews();
    }
    if (window.lucide && typeof window.lucide.createIcons === 'function') {
        window.lucide.createIcons();
    }
}

window.wcsSelectCommandPayload = function (idx) {
    const cmds = (window.INITIAL_DB_DATA && window.INITIAL_DB_DATA.wcsCommands) || [];
    const cmd = cmds[idx];
    const pre = document.getElementById('wcs-inspector-pre');
    const unitEl = document.getElementById('wcs-inspector-unit');
    if (!cmd || !pre) return;
    if (unitEl) unitEl.textContent = `${cmd.mhe_unit_id} · ${cmd.protocol} · ${cmd.latency_ms}ms`;
    try {
        const parsed = cmd.ack_payload_json ? JSON.parse(cmd.ack_payload_json) : cmd;
        pre.textContent = JSON.stringify(parsed, null, 2);
    } catch (e) {
        pre.textContent = JSON.stringify(cmd, null, 2);
    }
    if (window.plbHighlightElement) window.plbHighlightElement(pre, 'json');
};

window.wcsDispatchDiagnostic = async function () {
    const db = window.INITIAL_DB_DATA || {};
    const firstCn = (db.containers && db.containers[0]) ? db.containers[0].container_no : 'DIAG-MHE-01';
    try {
        const res = await fetch('api.php?action=wcs_dispatch_test', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                container_no: firstCn,
                mhe_type: 'RTG_CRANE',
                mhe_unit_id: 'RTG-01',
                command_type: 'GANTRY_DIAGNOSTIC',
                slot_code: 'A1-1',
                protocol: 'OPC-UA' })
        });
        const json = await res.json();
        if (!json.success) {
            if (typeof window.plbNotify === 'function') window.plbNotify(json.message || 'Perintah WCS ditolak.', 'error');
            return;
        }
        if (json.data) {
            window.INITIAL_DB_DATA = json.data;
            if (window.app && typeof app.onDatabaseUpdated === 'function') app.onDatabaseUpdated(json.data);
            renderAllDatabaseViews();
        }
        if (typeof window.plbNotify === 'function') window.plbNotify(json.message || 'Perintah PLC WCS berhasil dieksekusi.', 'success');
    } catch (e) {
        if (typeof window.plbNotify === 'function') window.plbNotify('Gagal menghubungi controller WCS.', 'error');
    }
};

window.renderWcsMheViews = function (dbData) {
    const db = dbData || window.INITIAL_DB_DATA || {};
    const fleet = db.wcsMheFleet || [];
    const cmds = db.wcsCommands || [];
    const frozen = Boolean(db.yardOpnameFreeze || (db.summary && db.summary.yardOpnameFreeze));

    const kUnits = document.getElementById('wcs-kpi-units');
    const kCmds = document.getElementById('wcs-kpi-commands');
    const kPill = document.getElementById('wcs-cmd-count-pill');
    const kLock = document.getElementById('wcs-interlock-badge');
    if (kUnits) kUnits.textContent = `${fleet.length || 11} Unit`;
    if (kCmds) kCmds.textContent = String(cmds.length);
    if (kPill) kPill.textContent = `${cmds.length} Instruksi`;
    if (kLock) {
        kLock.textContent = frozen ? 'FREEZE (423)' : 'READY';
        kLock.className = frozen
            ? 'px-2 py-0.5 rounded text-[11px] font-mono font-bold bg-[#FFF1F1] text-[#A2191F] border border-[#FFB3B8]' : 'px-2 py-0.5 rounded text-[11px] font-mono font-bold bg-[#DEFBE6] text-[#0E6027] border border-[#A7F0BA]';
    }

    const tbody = document.getElementById('wcs-fleet-tbody');
    if (tbody) {
        if (!fleet.length) {
            tbody.innerHTML = '<tr><td colspan="8" class="py-6 text-center text-[#756C5F] text-xs">Tidak ada data unit MHE.</td></tr>';
        } else {
            tbody.innerHTML = fleet.map(u => {
                const stBadge = u.status === 'FROZEN_OPNAME' ? '<span class="px-2 py-0.5 rounded text-[11px] font-mono font-semibold bg-[#FFF1F1] text-[#A2191F] border border-[#FFB3B8]">FROZEN</span>' : (u.status === 'ACTIVE_ACK' ? '<span class="px-2 py-0.5 rounded text-[11px] font-mono font-semibold bg-[#DEFBE6] text-[#0E6027] border border-[#A7F0BA]">ACTIVE ACK</span>' : '<span class="px-2 py-0.5 rounded text-[11px] font-mono font-semibold bg-[#F4EFE6] text-[#544D44] border border-[#DDD5C5]">STANDBY</span>');
                return `<tr class="hover:bg-[#F4EFE6]"> <td class="py-2.5 px-4 font-mono font-bold text-[#1F1D1A]">${u.unit_id}</td> <td class="py-2.5 px-3"><div class="font-medium text-[#1F1D1A]">${u.zone}</div><div class="text-[11px] font-mono text-[#756C5F]">${u.mhe_type}</div></td> <td class="py-2.5 px-3 font-mono text-[11px] text-[#143B4D]">${u.protocol}</td> <td class="py-2.5 px-3 font-mono text-[11px] text-[#1F1D1A]">${u.last_command}</td> <td class="py-2.5 px-3 font-mono text-[11px] text-[#393939]">${u.last_container} <span class="text-[#756C5F]">(${u.last_slot})</span></td> <td class="py-2.5 px-3 font-mono text-[11px] tabular-nums text-[#1F1D1A]">${u.jobs_executed} job · ${u.last_latency_ms}ms</td> <td class="py-2.5 px-3">${stBadge}</td> <td class="py-2.5 px-4 text-right"> <button type="button" onclick="app.switchPage('3d'); if(window.sim3D && sim3D.setCameraPreset) sim3D.setCameraPreset('${u.cam}');" class="px-2.5 py-1 rounded bg-[#FBF9F5] hover:bg-[#E6F0F4] text-[#1B4D63] border border-[#B4CED9] text-[11px] font-semibold transition">Fokus 3D</button> </td> </tr>`;
            }).join('');
        }
    }

    const listEl = document.getElementById('wcs-command-list');
    if (listEl) {
        if (!cmds.length) {
            listEl.innerHTML = '<div class="p-6 text-center text-[#756C5F] text-xs">Belum ada perintah PLC. Jalankan simulasi kontainer atau tekan "Kirim Perintah PLC Uji (RTG-01)".</div>';
        } else {
            listEl.innerHTML = cmds.slice(0, 30).map((c, idx) => ` <button type="button" onclick="wcsSelectCommandPayload(${idx})" class="w-full text-left px-4 py-2.5 hover:bg-[#E6F0F4]/60 transition flex items-center justify-between gap-3"> <div class="min-w-0"> <div class="flex items-center gap-2 flex-wrap"> <span class="font-mono text-[11px] font-bold text-[#1F1D1A]">${c.mhe_unit_id}</span> <span class="px-1.5 py-0.5 rounded bg-[#F6F2FF] text-[#491D8B] border border-[#D4BBFF] font-mono text-[11px] font-semibold">${c.command_type}</span> <span class="font-mono text-[11px] text-[#1B4D63] font-semibold">${c.container_no}</span> ${c.slot_code ? `<span class="font-mono text-[11px] text-[#544D44]">@ ${c.slot_code}</span>` : ''}
                        </div> <div class="text-[11px] font-mono text-[#756C5F] mt-0.5">${c.command_code} · ${c.source_system} → WCS (${c.protocol})</div> </div> <div class="text-right shrink-0"> <span class="px-1.5 py-0.5 rounded bg-[#DEFBE6] text-[#0E6027] font-mono text-[11px] font-semibold">${c.status}</span> <div class="text-[11px] font-mono text-[#756C5F] mt-0.5 tabular-nums">${c.latency_ms}ms</div> </div> </button> `).join('');
            wcsSelectCommandPayload(0);
        }
    }
};

let selectedInboundContainerNo = 'TEMU-481920-4';

function toggleNewInboundModal() {
    const el = document.getElementById('form-new-inbound-db');
    if (el) {
        el.classList.toggle('hidden');
        if (!el.classList.contains('hidden')) {
            fillRandomInboundForm();
        }
    }
}

function fillRandomInboundForm() {
    const prefixes = ['HLXU', 'MAEU', 'OOLU', 'CMAU', 'ONEU', 'MSKU', 'TEMU'];
    const importers = [
        { name: 'PT Unilever Indonesia Tbk', comm: 'Bahan Baku Oleochemical', hs: '3823.19.00', kg: 21400 },
        { name: 'PT Panasonic Manufacturing ID', comm: 'Kompresor Pendingin Industri', hs: '8414.30.00', kg: 16800 },
        { name: 'PT Kalbe Farma Tbk', comm: 'Ekstrak Bio-Farmasi Steril', hs: '3002.15.00', kg: 13200 },
        { name: 'PT Indofood CBP Sukses Makmur', comm: 'Gandum & Tepung Premiks', hs: '1101.00.11', kg: 24500 },
        { name: 'PT Astra Honda Motor', comm: 'Silinder Mesin & Transmisi', hs: '8714.10.90', kg: 19200 },
        { name: 'PT LG Electronics Indonesia', comm: 'Panel OLED & Modul Display', hs: '8529.90.91', kg: 15600 }
    ];
    const drivers = ['Hendra Kusuma (DRV-301)', 'Wahyu Hidayat (DRV-309)', 'Taufik Ismail (DRV-315)', 'Rizky Pratama (DRV-322)', 'Bambang Sutrisno (DRV-338)'];
    const pick = importers[Math.floor(Math.random() * importers.length)];
    const pref = prefixes[Math.floor(Math.random() * prefixes.length)];
    const rnd6 = Math.floor(100000 + Math.random() * 899999);
    const cn = typeof window.plbBuildIso6346Code === 'function' ? window.plbBuildIso6346Code(pref, rnd6)
        : (pref + '-' + rnd6 + '-' + Math.floor(1 + Math.random() * 9));
    const bc = String(Math.floor(490 + Math.random() * 500)).padStart(6, '0') + '/BC23/2026';
    const plate = 'B ' + Math.floor(8000 + Math.random() * 1999) + ' ' + String.fromCharCode(65 + Math.floor(Math.random() * 26)) + String.fromCharCode(65 + Math.floor(Math.random() * 26));
    const drv = drivers[Math.floor(Math.random() * drivers.length)];
    const actKg = pick.kg + Math.floor(50 + Math.random() * 350);

    document.getElementById('new-inb-container').value = cn;
    document.getElementById('new-inb-importer').value = pick.name;
    document.getElementById('new-inb-commodity').value = pick.comm;
    document.getElementById('new-inb-hs').value = pick.hs;
    document.getElementById('new-inb-bc').value = bc;
    document.getElementById('new-inb-decl-kg').value = pick.kg;
    document.getElementById('new-inb-act-kg').value = actKg;
    document.getElementById('new-inb-plate').value = plate;
    document.getElementById('new-inb-driver').value = drv;
}

async function submitNewInboundToDb() {
    const cNo = document.getElementById('new-inb-container').value.trim().toUpperCase();
    const importer = document.getElementById('new-inb-importer').value.trim();
    const commodity = document.getElementById('new-inb-commodity').value.trim();
    if (!cNo || !importer || !commodity) {
        if (typeof window.plbNotify === 'function') window.plbNotify('Nomor Kontainer, Nama Importir, dan Komoditas wajib diisi sebelum menyimpan ke MySQL.', 'warn');
        return;
    }
    const payload = {
        container_no: cNo,
        importer: importer,
        commodity: commodity,
        hs_code: document.getElementById('new-inb-hs').value.trim(),
        bc_document: document.getElementById('new-inb-bc').value.trim(),
        declared_weight_kg: parseInt(document.getElementById('new-inb-decl-kg').value, 10) || 18000,
        actual_weight_kg: parseInt(document.getElementById('new-inb-act-kg').value, 10) || 18250,
        tms_truck_plate: document.getElementById('new-inb-plate').value.trim(),
        tms_driver_name: document.getElementById('new-inb-driver').value.trim(),
        ceisa_status: document.getElementById('new-inb-ceisa').value
    };

    try {
        const res = await fetch('api.php?action=create_inbound', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(payload)
        });
        const json = await res.json();
        if (!json.success) {
            if (typeof window.plbNotify === 'function') window.plbNotify(json.message || json.error || 'Gagal menyimpan data kontainer Inbound.', 'error');
            return;
        }
        if (json.success && json.data) {
            window.INITIAL_DB_DATA = json.data;
            selectedInboundContainerNo = json.container_no;
            document.getElementById('form-new-inbound-db').classList.add('hidden');
            if (window.app && typeof app.onDatabaseUpdated === 'function') {
                app.onDatabaseUpdated(json.data);
            }
            renderAllDatabaseViews();
            selectInboundContainer(json.container_no);
        }
    } catch (e) {
        console.error('Failed to create inbound container:', e);
    }
}

function generateRandomOutboundForm() {
    const prefixes = ['EVRU', 'TGHU', 'SUDU', 'MAEU', 'KLINE', 'OOLU', 'ONEU'];
    const carriers = ['EVERGREEN', 'MAERSK LINE', 'HAPAG-LLOYD', 'ONE LINE', 'CMA CGM', 'OOCL'];
    const exporters = [
        { name: 'PT Sinar Mas Agro Resources', comm: 'Refined Palm Olein (CPO)', hs: '1511.90.20', kg: 24100, dest: 'Port of Rotterdam (NLRTM)' },
        { name: 'PT Mayora Indah Tbk', comm: 'Kopi Ekstrak & Biskuit Ekspor', hs: '2101.11.10', kg: 16800, dest: 'Port of Tokyo (JPTYO)' },
        { name: 'PT Bridgestone Tire Indonesia', comm: 'Ban Radial Kendaraan Niaga', hs: '4011.20.10', kg: 21300, dest: 'Port of Los Angeles (USLAX)' },
        { name: 'PT Yamaha Musical Products ID', comm: 'Instrumen Piano & Audio Digital', hs: '9207.10.00', kg: 15400, dest: 'Port of Hamburg (DEHAM)' },
        { name: 'PT Bio Farma Persero', comm: 'Vaksin & Produk Bioteknologi', hs: '3002.20.90', kg: 12800, dest: 'Port of Singapore (SGSIN)' },
        { name: 'PT Indah Kiat Pulp & Paper', comm: 'Kertas HVS & Packaging Premium', hs: '4802.56.90', kg: 23600, dest: 'Port of Shanghai (CNSHA)' },
        { name: 'PT Nusantara Ekspor', comm: 'Semikonduktor & Wafer IC', hs: '8542.31.00', kg: 22500, dest: 'Port of Singapore (SGSIN)' }
    ];
    const pick = exporters[Math.floor(Math.random() * exporters.length)];
    const cn = prefixes[Math.floor(Math.random() * prefixes.length)] + '-' + Math.floor(100000 + Math.random() * 900000) + '-' + Math.floor(1 + Math.random() * 9);
    const car = carriers[Math.floor(Math.random() * carriers.length)];
    const eseal = 'SSCC-OUT-' + Math.floor(20 + Math.random() * 79);
    const plate = 'B ' + Math.floor(8000 + Math.random() * 1999) + ' ' + String.fromCharCode(65 + Math.floor(Math.random() * 26)) + String.fromCharCode(65 + Math.floor(Math.random() * 26));

    const elCn = document.getElementById('input-out-container');
    const elCar = document.getElementById('input-out-carrier');
    const elExp = document.getElementById('input-out-exporter');
    const elHs = document.getElementById('input-out-hs');
    const elComm = document.getElementById('input-out-commodity');
    const elKg = document.getElementById('input-out-weight');
    const elDest = document.getElementById('input-out-dest');
    const elEs = document.getElementById('input-out-eseal');
    const elTrk = document.getElementById('input-out-truck');

    if (elCn) elCn.value = cn;
    if (elCar) elCar.value = car;
    if (elExp) elExp.value = pick.name;
    if (elHs) elHs.value = pick.hs;
    if (elComm) elComm.value = pick.comm;
    if (elKg) elKg.value = pick.kg;
    if (elDest) elDest.value = pick.dest;
    if (elEs) elEs.value = eseal;
    if (elTrk) elTrk.value = plate;
}

function selectInboundContainer(containerNo) {
    const db = window.INITIAL_DB_DATA || {};
    const list = db.inboundManifest || [];
    const item = list.find(x => x.container_no === containerNo) || list[0];
    if (!item) return;

    selectedInboundContainerNo = item.container_no;

    // Highlight selected card
    list.forEach(x => {
        const card = document.getElementById('inbound-card-' + x.container_no);
        if (card) {
            if (x.container_no === item.container_no) {
                card.className = 'cursor-pointer p-3.5 rounded-xl border-2 border-blue-500 bg-blue-50/40 transition-all shadow-sm';
            } else {
                card.className = 'cursor-pointer p-3.5 rounded-xl border border-slate-200 bg-[#FBF9F5] hover:border-slate-300 transition-all shadow-sm';
            }
        }
    });

    // Update top detail banner
    const dCn = document.getElementById('inbound-detail-cn');
    const dVsl = document.getElementById('inbound-detail-vessel');
    const dSub = document.getElementById('inbound-detail-sub');
    const vslLabel = document.getElementById('inbound-active-vessel-label');
    if (dCn) dCn.textContent = item.container_no;
    if (dVsl) dVsl.textContent = item.vessel_name + ' (' + item.voyage_no + ')';
    if (dSub) dSub.textContent = `Importir: ${item.importer} | Muatan: ${item.commodity} (HS: ${item.hs_code})`;
    if (vslLabel) vslLabel.textContent = `Kapal: ${item.vessel_name} (${list.length} Kontainer di Database)`;

    // Update Weighbridge & RFID
    const decl = item.declared_weight_kg || 18000;
    const act = item.actual_weight_kg || decl;
    const diff = act - decl;
    const pct = ((diff / Math.max(1, decl)) * 100);
    const absPct = Math.abs(pct);
    const isOverTol = absPct > 5.0;

    const weightDisplay = document.getElementById('inbound-weight-display');
    const docWeight = document.getElementById('inbound-doc-weight');
    const weightDelta = document.getElementById('inbound-weight-delta');
    const tolStatus = document.getElementById('inbound-tol-status');
    const tolBar = document.getElementById('inbound-tol-bar');
    const esIdLabel = document.getElementById('inbound-eseal-id-label');

    if (weightDisplay) {
        weightDisplay.innerHTML = `${act.toLocaleString('id-ID')} <span class="text-sm font-normal">KG</span>`;
        weightDisplay.className = 'font-mono text-3xl font-black mt-1 tracking-wider ' + (isOverTol ? 'text-rose-500' : 'text-[#1F6B48]');
    }
    if (esIdLabel) esIdLabel.textContent = `E-Seal ID: ${item.eseal_id} (Baterai ${item.eseal_battery}% | ${item.eseal_signal_dbm} dBm)`;
    if (docWeight) docWeight.textContent = decl.toLocaleString('id-ID') + ' KG';
    if (weightDelta) {
        const sign = diff >= 0 ? '+' : '';
        weightDelta.textContent = `${sign}${diff.toLocaleString('id-ID')} KG (${sign}${pct.toFixed(2)}%)`;
        weightDelta.className = 'font-mono font-bold ' + (isOverTol ? 'text-rose-600' : 'text-emerald-600');
    }
    if (tolStatus) {
        tolStatus.textContent = isOverTol ? 'MELEBIHI BATAS (> 5%)' : 'Lolos (< 5%)';
        tolStatus.className = 'font-bold ' + (isOverTol ? 'text-rose-600' : 'text-emerald-600');
    }
    if (tolBar) {
        tolBar.className = (isOverTol ? 'bg-rose-500' : 'bg-emerald-500') + ' h-2 rounded-full transition-all';
        tolBar.style.width = Math.min(100, (absPct / 5.0) * 100).toFixed(1) + '%';
    }

    // Update Dynamic RFID Scanner Badge & 5-Stage Progress Stepper
    const rfidBadge = document.getElementById('inbound-rfid-badge');
    const rfidSt = String(item.rfid_status || 'PENDING').toUpperCase();
    if (rfidBadge) {
        if (rfidSt === 'MATCHED') {
            rfidBadge.className = 'px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-700';
            rfidBadge.textContent = '● SCANNER: MANIFES SESUAI (MATCHED)';
        } else if (rfidSt === 'MISMATCH') {
            rfidBadge.className = 'px-2.5 py-1 rounded-full text-xs font-bold bg-rose-100 text-rose-700';
            rfidBadge.textContent = ' SCANNER: MISMATCH / DEVIASI';
        } else {
            rfidBadge.className = 'px-2.5 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-700';
            rfidBadge.textContent = ' SCANNER: MENUNGGU GATE-IN (PENDING)';
        }
    }
    const currInbStage = Number(item.current_stage || 0);
    for (let sIdx = 0; sIdx < 5; sIdx++) {
        const stepEl = document.getElementById('ops-inb-step-' + sIdx);
        if (!stepEl) continue;
        if (currInbStage > sIdx + 1) {
            stepEl.className = 'p-2.5 rounded-lg bg-emerald-50 border border-emerald-200 font-semibold text-emerald-700';
        } else if (currInbStage === sIdx + 1 || (currInbStage === 0 && sIdx === 0)) {
            stepEl.className = 'p-2.5 rounded-lg bg-blue-600 text-white font-bold shadow-sm ';
        } else {
            stepEl.className = 'p-2.5 rounded-lg bg-slate-100 border border-slate-200 font-medium text-slate-600';
        }
    }

    // Update CEISA Decision & E-Seal Lock Control
    const ceisaBox = document.getElementById('inbound-customs-decision-box');
    const ceisaBadge = document.getElementById('inbound-ceisa-decision-badge');
    const ceisaDesc = document.getElementById('inbound-ceisa-decision-desc');
    const ceisaCode = document.getElementById('inbound-ceisa-http-code');
    const unlockBtn = document.getElementById('btn-unlock-eseal');
    const esealInd = document.getElementById('inbound-eseal-indicator');
    const esealTxt = document.getElementById('inbound-eseal-status-text');

    const esealUpper = String(item.eseal_status || 'LOCKED').toUpperCase();
    if (esealUpper.includes('TAMPER') || esealUpper.includes('BREACH')) {
        if (esealInd) esealInd.className = 'flex items-center gap-2 px-3 py-1 rounded-full text-xs font-bold bg-rose-100 text-rose-700 ';
        if (esealTxt) esealTxt.textContent = ' ALERT TAMPER / RUSAK (' + item.eseal_status + ')';
    } else if (esealUpper === 'UNLOCKED') {
        if (esealInd) esealInd.className = 'flex items-center gap-2 px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-700';
        if (esealTxt) esealTxt.textContent = 'TERBUKA (RELEASED BY SPPB)';
    } else {
        if (esealInd) esealInd.className = 'flex items-center gap-2 px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-700';
        if (esealTxt) esealTxt.textContent = 'TERKUNCI AMAN (' + item.eseal_status + ')';
    }

    if (item.ceisa_status === 'SPPB_HIJAU') {
        if (ceisaBox) ceisaBox.className = 'p-3.5 rounded-xl border border-emerald-200 bg-emerald-50/60 flex items-start justify-between gap-2';
        if (ceisaBadge) {
            ceisaBadge.className = 'px-2 py-0.5 rounded bg-emerald-600 text-white text-[11px] font-bold';
            ceisaBadge.textContent = 'SPPB DITERBITKAN (Jalur Hijau)';
        }
        if (ceisaDesc) ceisaDesc.textContent = `Dokumen Nomor: ${item.bc_document} (${item.importer}) telah diverifikasi otomatis. Kargo memenuhi syarat penangguhan bea masuk PLB.`;
        if (ceisaCode) ceisaCode.textContent = '200 OK';
        if (unlockBtn) {
            unlockBtn.className = 'flex-1 px-4 py-2.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs shadow-md  transition flex items-center justify-center gap-2';
            unlockBtn.innerHTML = '<span> Lepas Kunci E-Seal (Berdasarkan SPPB ' + item.bc_document + ')</span>';
        }
    } else if (item.ceisa_status === 'JALUR_MERAH' || item.ceisa_status === 'REJECTED') {
        if (ceisaBox) ceisaBox.className = 'p-3.5 rounded-xl border border-rose-200 bg-rose-50/60 flex items-start justify-between gap-2';
        if (ceisaBadge) {
            ceisaBadge.className = 'px-2 py-0.5 rounded bg-rose-600 text-white text-[11px] font-bold';
            ceisaBadge.textContent = 'JALUR MERAH (HOLD PABEAN)';
        }
        if (ceisaDesc) ceisaDesc.textContent = `PERINGATAN: Kontainer ${item.container_no} (${item.bc_document}) ditahan di Jalur Merah untuk pemeriksaan fisik Bea Cukai.`;
        if (ceisaCode) ceisaCode.textContent = 'HOLD 403';
        if (unlockBtn) {
            unlockBtn.className = 'flex-1 px-4 py-2.5 rounded-lg bg-rose-600 hover:bg-rose-700 text-white font-bold text-xs shadow-md transition flex items-center justify-center gap-2 cursor-not-allowed';
            unlockBtn.innerHTML = '<span> Pelepasan E-Seal Ditolak (Tertahan Pabean)</span>';
        }
    } else {
        if (ceisaBox) ceisaBox.className = 'p-3.5 rounded-xl border border-amber-200 bg-amber-50/60 flex items-start justify-between gap-2';
        if (ceisaBadge) {
            ceisaBadge.className = 'px-2 py-0.5 rounded bg-amber-600 text-white text-[11px] font-bold';
            ceisaBadge.textContent = 'PENDING VALIDASI CEISA 4.0';
        }
        if (ceisaDesc) ceisaDesc.textContent = `Data kontainer ${item.container_no} (${item.bc_document}) sedang dalam antrean pemeriksaan algoritma profil risiko CEISA.`;
        if (ceisaCode) ceisaCode.textContent = 'PENDING';
        if (unlockBtn) {
            unlockBtn.className = 'flex-1 px-4 py-2.5 rounded-lg bg-[#EFE9DE] text-slate-400 border border-[#C9BFA9] font-bold text-xs cursor-not-allowed flex items-center justify-center gap-2';
            unlockBtn.innerHTML = '<span> Menunggu Persetujuan CEISA</span>';
        }
    }

    // Update TMS
    const tmsTruck = document.getElementById('inbound-tms-truck');
    const tmsDriver = document.getElementById('inbound-tms-driver');
    const tmsGateout = document.getElementById('inbound-tms-gateout');
    const yardBadge = document.getElementById('inbound-yard-slot-badge');

    if (tmsTruck) tmsTruck.textContent = item.tms_truck_plate;
    if (tmsDriver) tmsDriver.textContent = item.tms_driver_name;
    if (yardBadge) yardBadge.textContent = 'Lokasi Yard: ' + (item.yard_slot || '-');
    if (tmsGateout) {
        if (item.ceisa_status === 'SPPB_HIJAU') {
            tmsGateout.textContent = 'TEROTORISASI (SPPB)';
            tmsGateout.className = 'font-bold text-emerald-600';
        } else {
            tmsGateout.textContent = 'DIBLOKIR (NON-SPPB)';
            tmsGateout.className = 'font-bold text-rose-600';
        }
    }

    // Sync selection with 3D dropdown if available
    if (window.app && typeof app.selectInboundDbContainer === 'function') {
        app.selectInboundDbContainer(item.container_no, true);
    }
}

function simulateSelectedInboundIn3D() {
    if (window.app) {
        app.selectInboundDbContainer(selectedInboundContainerNo);
        app.switchPage('3d');
        app.switchScenarioMode('INBOUND');
        setTimeout(() => {
            app.triggerArrival();
        }, 400);
    }
}

async function changeInboundCustomsDecisionDb(decision) {
    try {
        const res = await fetch('api.php?action=update_customs_decision', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                container_no: selectedInboundContainerNo,
                flow_type: 'INBOUND',
                decision: decision
            })
        });
        const json = await res.json();
        if (json.success && json.data) {
            window.INITIAL_DB_DATA = json.data;
            if (window.app && typeof app.onDatabaseUpdated === 'function') app.onDatabaseUpdated(json.data);
            renderAllDatabaseViews();
            selectInboundContainer(selectedInboundContainerNo);
        }
    } catch (e) {
        console.error(e);
    }
}

async function unlockESealAction() {
    const db = window.INITIAL_DB_DATA || {};
    const item = (db.inboundManifest || []).find(x => x.container_no === selectedInboundContainerNo);
    if (!item) return;

    if (item.ceisa_status !== 'SPPB_HIJAU') {
        if (typeof window.plbNotify === 'function') window.plbNotify(`PELANGGARAN ATURAN BISNIS: E-Seal ${item.container_no} dilarang dilepas karena status CEISA saat ini ${item.ceisa_status} (Bukan SPPB Hijau).`, 'error');
        return;
    }

    try {
        const res = await fetch('api.php?action=toggle_eseal_lock', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                container_no: item.container_no,
                flow_type: 'INBOUND',
                eseal_status: 'UNLOCKED' })
        });
        const json = await res.json();
        if (json.success && json.data) {
            window.INITIAL_DB_DATA = json.data;
            if (window.app && typeof app.onDatabaseUpdated === 'function') app.onDatabaseUpdated(json.data);
            renderAllDatabaseViews();
            selectInboundContainer(item.container_no);
            if (typeof window.plbNotify === 'function') window.plbNotify(`Sinyal terkirim ke E-Seal ${item.eseal_id}. Gembok ${item.container_no} resmi dibuka berdasarkan SPPB ${item.bc_document}.`, 'success');
        } else {
            if (typeof window.plbNotify === 'function') window.plbNotify(`Pelepasan E-Seal ditolak: ${(json && (json.message || json.error)) || 'Belum memenuhi syarat Scanner MATCHED & SPPB Hijau.'}`, 'error');
        }
    } catch (e) {
        console.error(e);
    }
}

async function lockESealActionDb() {
    try {
        const res = await fetch('api.php?action=toggle_eseal_lock', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                container_no: selectedInboundContainerNo,
                flow_type: 'INBOUND',
                eseal_status: 'LOCKED' })
        });
        const json = await res.json();
        if (json.success && json.data) {
            window.INITIAL_DB_DATA = json.data;
            if (window.app && typeof app.onDatabaseUpdated === 'function') app.onDatabaseUpdated(json.data);
            renderAllDatabaseViews();
            selectInboundContainer(selectedInboundContainerNo);
        }
    } catch (e) {
        console.error(e);
    }
}

function loadOutboundRowIntoForm(containerNo) {
    const db = window.INITIAL_DB_DATA || {};
    const item = (db.outboundExports || []).find(x => x.container_no === containerNo);
    if (!item) return;

    const elCn = document.getElementById('input-out-container');
    const elCar = document.getElementById('input-out-carrier');
    const elExp = document.getElementById('input-out-exporter');
    const elHs = document.getElementById('input-out-hs');
    const elComm = document.getElementById('input-out-commodity');
    const elKg = document.getElementById('input-out-weight');
    const elDest = document.getElementById('input-out-dest');
    const elEs = document.getElementById('input-out-eseal');
    const elTrk = document.getElementById('input-out-truck');

    if (elCn) elCn.value = item.container_no;
    if (elCar) elCar.value = item.carrier_line;
    if (elExp) elExp.value = item.exporter;
    if (elHs) elHs.value = item.hs_code;
    if (elComm) elComm.value = item.commodity;
    if (elKg) elKg.value = item.declared_weight_kg;
    if (elDest) elDest.value = item.destination_port;
    if (elEs) elEs.value = item.eseal_id;
    if (elTrk) elTrk.value = item.tms_truck_plate;

    if (window.app && typeof app.selectOutboundDbContainer === 'function') {
        app.selectOutboundDbContainer(item.container_no);
    }
}

function renderAllDatabaseViews() {
    const db = window.INITIAL_DB_DATA || {};
    const inboundList = db.inboundManifest || [];
    const outboundList = db.outboundExports || [];
    const yardSlots = db.yardSlots || [];
    const sum = db.summary || {};

    // Hydrate WCS MHE & PLC Telemetry Views
    if (typeof window.renderWcsMheViews === 'function') {
        window.renderWcsMheViews(db);
    }

    // Hydrate SSoT Zero Re-entry Lineage Strip (page_input_simulasi.php)
    const setLin = (id, v) => { const el = document.getElementById(id); if (el) el.textContent = v; };
    setLin('ssot-lin-containers', `${sum.totalContainers ?? (inboundList.length + outboundList.length)} Kontainer`);
    setLin('ssot-lin-wms', `${sum.occupiedSlots ?? 0}/${sum.totalSlots ?? 108} Lot`);
    setLin('ssot-lin-wcs', `${sum.wcsCommandCount ?? (db.wcsCommands ? db.wcsCommands.length : 0)} Perintah`);
    setLin('ssot-lin-tms', `${(db.dispatchOrders || []).length} SPK`);
    setLin('ssot-lin-erp', `${(sum.erp && sum.erp.invoiceCount) ?? (db.erpBilling ? db.erpBilling.length : 0)} Invoice`);
    setLin('ssot-lin-ceisa', `${inboundList.length + outboundList.length} Dokumen`);

    // Hydrate Read-Only SSoT Outbound Consumer Bar & Canonical 5-Stage Outbound Stepper
    const activeOut = outboundList[0] || null;
    if (activeOut) {
        setLin('ops-out-ro-cn', activeOut.container_no || '-');
        setLin('ops-out-ro-carrier', `Pelayaran: ${activeOut.carrier || '-'}`);
        setLin('ops-out-ro-exporter', activeOut.exporter || '-');
        setLin('ops-out-ro-cargo', `${activeOut.hs_code || '-'} · ${activeOut.commodity || '-'}`);
        setLin('ops-out-ro-weight', `${Number(activeOut.weight_kg || 0).toLocaleString('id-ID')} KG`);
        setLin('ops-out-ro-dest', activeOut.destination_port || '-');
        setLin('ops-out-ro-eseal', `${activeOut.eseal_id || '-'} · ${activeOut.tms_truck_plate || '-'}`);
        setLin('ops-out-eseal-state', activeOut.eseal_status || 'UNSEALED');
        setLin('ops-out-hash', activeOut.peb_doc || '-');
        const setVal = (id, v) => { const el = document.getElementById(id); if (el) el.value = v ?? ''; };
        setVal('input-out-container', activeOut.container_no);
        setVal('input-out-carrier', activeOut.carrier);
        setVal('input-out-exporter', activeOut.exporter);
        setVal('input-out-hs', activeOut.hs_code);
        setVal('input-out-commodity', activeOut.commodity);
        setVal('input-out-weight', activeOut.weight_kg);
        setVal('input-out-dest', activeOut.destination_port);
        setVal('input-out-eseal', activeOut.eseal_id);
        setVal('input-out-truck', activeOut.tms_truck_plate);
        const curOutStg = Number(activeOut.current_stage || 0);
        for (let i = 0; i < 5; i++) {
            const stEl = document.getElementById('ops-out-step-' + i);
            if (!stEl) continue;
            if (curOutStg > i + 1) {
                stEl.className = 'p-2.5 rounded border border-[#A7F0BA] bg-[#DEFBE6]/60 text-[#0E6027]';
            } else if (curOutStg === i + 1) {
                stEl.className = 'p-2.5 rounded border-2 border-[#1B4D63] bg-[#E6F0F4] text-[#143B4D]';
            } else {
                stEl.className = 'p-2.5 rounded border border-[#DDD5C5] bg-[#F4EFE6] text-[#393939]';
            }
        }
    } else {
        setLin('ops-out-ro-cn', 'Belum ada kontainer ekspor');
        setLin('ops-out-ro-carrier', 'Pelayaran: -');
        setLin('ops-out-ro-exporter', 'Daftarkan di Registrasi Kargo');
        setLin('ops-out-ro-cargo', 'Zero Re-entry dari SSoT MySQL');
        setLin('ops-out-ro-weight', '0 KG');
        setLin('ops-out-ro-dest', '-');
        setLin('ops-out-ro-eseal', '-');
        setLin('ops-out-eseal-state', 'STANDBY');
        setLin('ops-out-hash', '-');
        for (let i = 0; i < 5; i++) {
            const stEl = document.getElementById('ops-out-step-' + i);
            if (stEl) stEl.className = 'p-2.5 rounded border border-[#DDD5C5] bg-[#F4EFE6] text-[#393939]';
        }
    }

    // RTG Crane Dynamic Target Binding from MySQL database (clear stale IDs on empty DB)
    const rtg01 = document.getElementById('rtg01-target-box');
    const rtg02 = document.getElementById('rtg02-target-box');
    const rtg03 = document.getElementById('rtg03-target-box');
    if (rtg01) rtg01.textContent = inboundList[0] ? inboundList[0].container_no : 'STANDBY';
    if (rtg02) rtg02.textContent = inboundList[1] ? inboundList[1].container_no : 'STANDBY';
    if (rtg03) rtg03.textContent = outboundList[0] ? outboundList[0].container_no : 'STANDBY';

    // 1. Render Inbound Manifest List
    const inbContainer = document.getElementById('inbound-manifest-list');
    const inbCountBadge = document.getElementById('inbound-manifest-count-badge');
    if (inbCountBadge) inbCountBadge.textContent = inboundList.length + ' Kontainer DB';

    if (inbContainer) {
        if (!inboundList.length) {
            selectedInboundContainerNo = '';
            inbContainer.innerHTML = `<div class="p-6 text-center text-xs text-[#544D44] border border-dashed border-[#C6C6C6] rounded-md">Belum ada kontainer Inbound di database SSoT. Daftarkan satu kali melalui menu <b>Registrasi Kargo</b>.</div>`;
            const setTxt = (id, v) => { const el = document.getElementById(id); if (el) el.textContent = v; };
            setTxt('inbound-detail-cn', 'Belum ada kontainer aktif');
            setTxt('inbound-detail-vessel', 'YARD KOSONG');
            setTxt('inbound-detail-sub', 'Daftarkan kontainer satu kali melalui menu Registrasi Kargo (Single Entry Point).');
            setTxt('inbound-rfid-badge', '● SCANNER: STANDBY');
            const wDisp = document.getElementById('inbound-weight-display');
            if (wDisp) wDisp.innerHTML = `0 <span class="text-sm text-emerald-500 font-normal">KG</span>`;
            setTxt('inbound-eseal-id-label', 'E-Seal ID: -');
            setTxt('inbound-doc-weight', '0 KG');
            setTxt('inbound-weight-delta', '0 KG (0.00%)');
            setTxt('inbound-tol-status', 'Standby');
            const tBar = document.getElementById('inbound-tol-bar');
            if (tBar) tBar.style.width = '0%';
            setTxt('inbound-eseal-status-text', 'STANDBY');
            setTxt('inbound-ceisa-decision-badge', 'MENUNGGU DATA');
            setTxt('inbound-ceisa-decision-desc', 'Belum ada dokumen BC 2.3 aktif di database.');
            setTxt('inbound-ceisa-http-code', '-');
            setTxt('inbound-yard-slot-badge', 'Lokasi Yard: -');
            setTxt('inbound-tms-truck', '-');
            setTxt('inbound-tms-driver', 'Belum ada armada ditugaskan');
            setTxt('inbound-tms-gateout', 'MENUNGGU');
        } else {
            if (!selectedInboundContainerNo || !inboundList.some(i => i.container_no === selectedInboundContainerNo)) {
                selectedInboundContainerNo = inboundList[0].container_no;
            }
            inbContainer.innerHTML = inboundList.map(item => {
            const isSelected = item.container_no === selectedInboundContainerNo;
            const decl = item.declared_weight_kg || 1;
            const pct = (((item.actual_weight_kg - decl) / decl) * 100).toFixed(1);
            let badgeHtml = '';
            if (item.ceisa_status === 'SPPB_HIJAU') {
                badgeHtml = `<span class="px-2 py-0.5 rounded text-[11px] font-bold bg-emerald-100 text-emerald-700 border border-emerald-200">● SPPB HIJAU</span>`;
            } else if (item.ceisa_status === 'JALUR_MERAH' || item.ceisa_status === 'REJECTED') {
                badgeHtml = `<span class="px-2 py-0.5 rounded text-[11px] font-bold bg-rose-100 text-rose-700 border border-rose-200"> JALUR MERAH</span>`;
            } else {
                badgeHtml = `<span class="px-2 py-0.5 rounded text-[11px] font-bold bg-amber-100 text-amber-700 border border-amber-200"> PENDING CEISA</span>`;
            }

            const stageNames = ['Di Kapal (Manifes)', '1. Bongkar Kapal', '2. Portal Scanner', '3. Di Penampungan (' + item.yard_slot + ')', '4. Cleared & Segel Dibuka BC', '5. Gate-Out Customer'];
            const stgLabel = stageNames[Math.min(5, item.current_stage || 0)];

            return ` <div onclick="selectInboundContainer('${item.container_no}')" id="inbound-card-${item.container_no}" class="cursor-pointer p-3.5 rounded-xl ${isSelected ? 'border-2 border-blue-500 bg-blue-50/40' : 'border border-slate-200 bg-[#FBF9F5] hover:border-slate-300'} transition-all shadow-sm"> <div class="flex items-center justify-between"> <span class="font-mono text-xs font-bold text-slate-800">${item.container_no}</span> ${badgeHtml}
                    </div> <div class="mt-2 text-xs text-slate-600"> <div>Importir: <span class="font-semibold text-slate-800">${item.importer}</span></div> <div class="flex items-center justify-between mt-1 text-[11px]"> <span class="truncate max-w-[180px]">${item.commodity}</span> <span class="font-mono text-slate-700 font-bold">${Number(item.actual_weight_kg).toLocaleString('id-ID')} KG (${pct >= 0 ? '+' : ''}${pct}%)</span> </div> </div> <div class="mt-2.5 pt-2 border-t border-slate-100 flex items-center justify-between text-[11px]"> <span class="text-slate-500 font-mono text-[11px]"> ${item.tms_truck_plate} |  ${item.eseal_status}</span> <span class="text-blue-700 font-bold">${stgLabel} →</span> </div> </div> `;
        }).join('');
        }
    }

    // 2. Render Outbound Visual WMS Grid (Blok C)
    const gridC = document.getElementById('wms-outbound-grid-c');
    const cSlots = yardSlots.filter(s => s.block_name === 'C');
    if (gridC && cSlots.length) {
        gridC.innerHTML = cSlots.map(s => {
            const occupied = s.container_no && s.slot_status !== 'EMPTY';
            const cls = occupied
                ? 'p-3 rounded-lg bg-[#1B4D63] text-white font-bold shadow-sm transition-all duration-500' : 'p-3 rounded-lg bg-slate-100 text-slate-400 border border-dashed border-slate-300 transition-all duration-500';
            return ` <div id="wms-outbound-slot-${s.slot_code.replace('-', '')}" class="${cls}"> <div>${s.slot_code}</div> <div class="text-[11px] font-normal mt-0.5 truncate">${occupied ? s.container_no : 'Kosong'}</div> </div> `;
        }).join('');
    }

    // 2B. Render Real 8 Vessel Slots Grid (BAY1-S1..BAY2-S4) from MySQL vessel_slots
    const vsGrid = document.getElementById('ops-vessel-slot-grid');
    const vesselSlots = db.vesselSlots || [];
    if (vsGrid && vesselSlots.length) {
        const activeVs = (window.app && app.outboundState && app.outboundState.selectedVesselSlot) || 'BAY1-S1';
        const lblOps = document.getElementById('ops-selected-vessel-slot');
        if (lblOps) lblOps.textContent = activeVs;
        vsGrid.innerHTML = vesselSlots.map(vs => {
            const occ = vs.container_no && vs.slot_status !== 'EMPTY';
            const shortLbl = vs.slot_code.replace('BAY', 'B');
            if (occ) {
                return ` <div id="vslot-${vs.slot_code}" class="p-2.5 rounded-lg bg-slate-100 text-slate-400 border border-slate-200"> <div class="font-bold">${vs.slot_code}</div> <div class="text-[11px] text-rose-500 font-semibold mt-0.5 truncate">TERISI (${vs.container_no})</div> </div> `;
            }
            const isSel = vs.slot_code === activeVs;
            const cls = isSel
                ? 'p-2.5 rounded-lg bg-[#1B4D63] text-white border border-[#B4CED9] font-extrabold ring-1 ring-[#B4CED9] transition' : 'p-2.5 rounded-lg bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-300 font-bold transition';
            return ` <button id="vslot-${vs.slot_code}" type="button" onclick="app.selectVesselSlot('${vs.slot_code}')" class="${cls}"> ${shortLbl}${isSel ? '' : ''}
                </button> `;
        }).join('');
    }

    // 3. Render Outbound Exports Table
    const outTbody = document.getElementById('outbound-exports-tbody');
    const outCountBadge = document.getElementById('outbound-table-count-badge');
    if (outCountBadge) outCountBadge.textContent = outboundList.length + ' Kontainer Ekspor DB';

    if (outTbody) {
        if (!outboundList.length) {
            outTbody.innerHTML = `<tr><td colspan="7" class="py-8 text-center text-slate-400 text-xs">Belum ada kontainer ekspor Outbound terdaftar di database.</td></tr>`;
        } else {
            outTbody.innerHTML = outboundList.map(item => {
            const npeStUpper = String(item.npe_status || 'WAITING_NPE').toUpperCase();
            let npeBadge = '';
            if (npeStUpper === 'EXPORTED' || Number(item.current_stage || 0) >= 5) {
                npeBadge = `<span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-blue-100 text-blue-800"> SUDAH DIMUAT KE KAPAL</span>`;
            } else if (npeStUpper === 'NPE_ISSUED') {
                npeBadge = `<span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-emerald-100 text-emerald-700">NPE TERBIT (${item.npe_number})</span>`;
            } else if (['HOLD', 'HOLD_MERAH', 'JALUR_MERAH', 'REJECTED', 'MISMATCH'].includes(npeStUpper)) {
                npeBadge = `<span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-rose-100 text-rose-700"> HOLD / JALUR MERAH</span>`;
            } else {
                npeBadge = `<span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-amber-100 text-amber-800"> Menunggu NPE (${item.peb_number})</span>`;
            }

            const esealOutUp = String(item.eseal_status || '').toUpperCase();
            const sealColor = (esealOutUp.includes('BREACH') || esealOutUp.includes('TAMPER'))
                ? 'bg-rose-100 text-rose-700' : (esealOutUp.includes('UNSEAL') || esealOutUp.includes('MENUNGGU'))
                    ? 'bg-amber-100 text-amber-800' : 'bg-emerald-100 text-emerald-700';

            return ` <tr onclick="loadOutboundRowIntoForm('${item.container_no}')" class="cursor-pointer hover:bg-emerald-50/40 transition"> <td class="px-4 py-3"> <div class="font-mono font-black text-slate-800 text-xs">${item.container_no}</div> <span class="px-1.5 py-0.5 rounded bg-[#EFE9DE] text-emerald-300 text-[11px] font-bold">${item.carrier_line}</span> </td> <td class="px-4 py-3 font-mono text-[11px] text-slate-700"> <div>${item.peb_number}</div> <div class="text-[11px] text-emerald-700 font-bold">${item.npe_number !== '-' ? item.npe_number : 'Belum NPE'}</div> </td> <td class="px-4 py-3"> <div class="font-bold text-slate-800">${item.exporter}</div> <div class="text-[11px] text-slate-500">${item.commodity} (HS: ${item.hs_code}) — <strong>${Number(item.declared_weight_kg).toLocaleString('id-ID')} KG</strong></div> </td> <td class="px-4 py-3"> <div class="font-semibold text-slate-700">${item.destination_port}</div> <div class="text-[11px] font-mono text-amber-700 font-bold"> ${item.tms_truck_plate} (${item.tms_driver_name})</div> </td> <td class="px-4 py-3">${npeBadge}</td> <td class="px-4 py-3"> <span class="px-2 py-0.5 rounded-full text-[11px] font-bold ${sealColor}"> ${item.eseal_id} (${item.eseal_status})</span> <div class="text-[11px] font-mono text-slate-500 mt-0.5">Slot Yard: <strong>${item.yard_slot}</strong> | Tahap ${item.current_stage}/5</div> </td> <td class="px-4 py-3 text-right space-x-1 whitespace-nowrap"> <button onclick="event.stopPropagation(); loadOutboundRowIntoForm('${item.container_no}'); app.switchPage('3d'); app.switchScenarioMode('OUTBOUND');" class="px-2.5 py-1 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-[11px] font-bold transition"> ▶ Simulasi 3D
                        </button> <button onclick="event.stopPropagation(); loadOutboundRowIntoForm('${item.container_no}'); app.outboundStage2RequestNPE(true);" class="px-2 py-1 rounded-lg bg-[#1B4D63] hover:bg-[#143B4D] text-white text-[11px] font-bold transition"> NPE
                        </button> </td> </tr> `;
        }).join('');
        }
    }

    // 4. Render Dwelling Time & Bottleneck Table from inbound_manifest
    const dwellTbody = document.getElementById('dwelling-bottleneck-tbody');
    if (dwellTbody) {
        if (!inboundList.length) {
            dwellTbody.innerHTML = `<tr><td colspan="8" class="py-8 text-center text-slate-400 font-sans text-xs">Belum ada data kontainer Inbound untuk diukur dwelling time-nya.</td></tr>`;
            const elDays = document.getElementById('dwelling-db-avg-days');
            const elEff = document.getElementById('dwelling-db-efficiency');
            const elTotBadge = document.getElementById('dwelling-total-hrs-badge');
            if (elDays) elDays.textContent = '0.00 Hari (0.0 Jam)';
            if (elEff) elEff.textContent = '-';
            if (elTotBadge) elTotBadge.textContent = 'Akumulasi Rata-rata: 0.0 Jam';
            [1, 2, 3].forEach(idx => {
                const bar = document.getElementById('dwell-bar-' + idx);
                const lbl = document.getElementById('dwell-bar-' + idx + '-label');
                if (bar) bar.style.width = '0%';
                if (lbl) lbl.textContent = '0.0 Jam';
            });
        } else {
        let sumPre = 0, sumCust = 0, sumPost = 0;
        dwellTbody.innerHTML = inboundList.map(item => {
            const pre = Number(item.pre_clearance_hrs || 3.5);
            const cust = Number(item.customs_clearance_hrs || 1.2);
            const post = Number(item.post_clearance_hrs || 1.5);
            const tot = pre + cust + post;
            sumPre += pre;
            sumCust += cust;
            sumPost += post;

            const isHold = item.ceisa_status === 'JALUR_MERAH' || cust > 10;
            const isHaulageDelay = post > 5;
            let evalBadge = `<span class="px-2 py-0.5 rounded bg-emerald-100 text-emerald-700 text-[11px] font-bold">OPTIMAL</span>`;
            if (isHold) evalBadge = `<span class="px-2 py-0.5 rounded bg-rose-100 text-rose-700 text-[11px] font-bold">HOLD PABEAN</span>`;
            else if (isHaulageDelay) evalBadge = `<span class="px-2 py-0.5 rounded bg-amber-100 text-amber-700 text-[11px] font-bold">DELAY HAULAGE</span>`;

            return ` <tr class="hover:bg-slate-50"> <td class="px-4 py-3"> <div class="font-bold text-slate-800">${item.container_no}</div> <div class="font-sans text-[11px] text-slate-400">${item.importer}</div> </td> <td class="px-4 py-3 text-slate-500">${item.arrival_time}</td> <td class="px-4 py-3 text-slate-600">${pre.toFixed(1)} Jam</td> <td class="px-4 py-3 ${isHold ? 'text-rose-600 font-bold' : 'text-emerald-600 font-semibold'}">${cust.toFixed(1)} Jam</td> <td class="px-4 py-3 ${isHaulageDelay ? 'text-amber-600 font-bold' : 'text-slate-600'}">${post.toFixed(1)} Jam</td> <td class="px-4 py-3 font-bold text-slate-800">${tot.toFixed(1)} Jam</td> <td class="px-4 py-3 font-sans ${isHold ? 'text-rose-600 font-bold' : (isHaulageDelay ? 'text-amber-600 font-bold' : 'text-slate-500')}">${item.bottleneck_note}</td> <td class="px-4 py-3 font-sans">${evalBadge}</td> </tr> `;
        }).join('');

        const n = Math.max(1, inboundList.length);
        const avgPre = sumPre / n;
        const avgCust = sumCust / n;
        const avgPost = sumPost / n;
        const avgTot = avgPre + avgCust + avgPost;
        const avgDays = (avgTot / 24).toFixed(2);
        const effPct = Math.max(10, Math.min(98, ((91.2 - avgTot) / 91.2) * 100)).toFixed(1);

        const elDays = document.getElementById('dwelling-db-avg-days');
        const elEff = document.getElementById('dwelling-db-efficiency');
        const elTotBadge = document.getElementById('dwelling-total-hrs-badge');
        const elB1L = document.getElementById('dwell-bar-1-label');
        const elB2L = document.getElementById('dwell-bar-2-label');
        const elB3L = document.getElementById('dwell-bar-3-label');
        const elB1 = document.getElementById('dwell-bar-1');
        const elB2 = document.getElementById('dwell-bar-2');
        const elB3 = document.getElementById('dwell-bar-3');

        if (elDays) elDays.textContent = `${avgDays} Hari (${avgTot.toFixed(1)} Jam)`;
        if (elEff) elEff.textContent = `${effPct}% Lebih Cepat`;
        if (elTotBadge) elTotBadge.textContent = `Akumulasi Rata-rata: ${avgTot.toFixed(1)} Jam`;

        const p1 = ((avgPre / Math.max(0.1, avgTot)) * 100).toFixed(1);
        const p2 = ((avgCust / Math.max(0.1, avgTot)) * 100).toFixed(1);
        const p3 = ((avgPost / Math.max(0.1, avgTot)) * 100).toFixed(1);
        if (elB1L) elB1L.textContent = `${avgPre.toFixed(1)} Jam (${p1}%)`;
        if (elB2L) elB2L.textContent = `${avgCust.toFixed(1)} Jam (${p2}%)`;
        if (elB3L) elB3L.textContent = `${avgPost.toFixed(1)} Jam (${p3}%)`;
        if (elB1) elB1.style.width = p1 + '%';
        if (elB2) elB2.style.width = p2 + '%';
        if (elB3) elB3.style.width = p3 + '%';
        }
    }

    // 5. Render 6 RTG Crane Cards (RTG-01..RTG-06 synced 1-to-1 with 3D Yard)
    const rtgGrid = document.getElementById('ops-rtg-6-grid');
    if (rtgGrid) {
        const rtgDefs = [
            { code: 'RTG-01', block: 'A', zone: 'Blok A • Lot A1–A6 (Inbound)', accent: 'blue' },
            { code: 'RTG-02', block: 'A', zone: 'Blok A • Lot A7–A12 (Inbound)', accent: 'blue' },
            { code: 'RTG-03', block: 'B', zone: 'Blok B • Lot B1–B6 (Karantina BC)', accent: 'amber' },
            { code: 'RTG-04', block: 'C', zone: 'Blok C • Lot C1–C6 (Ekspor)', accent: 'emerald' },
            { code: 'RTG-05', block: 'C', zone: 'Blok C • Lot C7–C12 (Ekspor)', accent: 'emerald' },
            { code: 'RTG-06', block: 'C', zone: 'Blok C • Lot C13–C18 (Ekspor)', accent: 'emerald' }
        ];
        rtgGrid.innerHTML = rtgDefs.map(r => {
            const laneSlots = yardSlots.filter(s => (s.rtg_code || '') === r.code);
            const occupied = laneSlots.filter(s => s.container_no && s.slot_status !== 'EMPTY');
            const latest = occupied[occupied.length - 1];
            const isActive = occupied.length > 0;
            const badge = isActive
                ? `<span class="px-2 py-0.5 rounded text-[11px] font-bold bg-${r.accent}-100 text-${r.accent}-700">● AKTIF (${occupied.length}/${laneSlots.length || 18})</span>` : `<span class="px-2 py-0.5 rounded text-[11px] font-bold bg-slate-100 text-slate-500"> STANDBY (0/${laneSlots.length || 18})</span>`;
            return ` <div class="bg-[#FBF9F5] rounded-xl border border-slate-200 p-3.5 shadow-sm hover:shadow-md transition"> <div class="flex items-center justify-between pb-2 border-b border-slate-100"> <span class="font-bold text-xs text-slate-800">${r.code} Gantry</span> ${badge}
                    </div> <div class="mt-2.5 space-y-1 text-[11px] text-slate-600"> <div class="flex justify-between"><span>Cakupan:</span><span class="font-bold text-slate-800">${r.zone}</span></div> <div class="flex justify-between"><span>Kontainer Terbaru:</span><span class="font-mono font-bold text-${r.accent}-700">${latest ? `${latest.container_no} (${latest.slot_code})` : 'KOSONG'}</span></div> </div> </div> `;
        }).join('');
    }

    // 5b. Populate Manual WMS Allocator dropdowns
    const cSel = document.getElementById('ops-wms-container-sel');
    const sSel = document.getElementById('ops-wms-slot-sel');
    const allContainers = db.containers || [];
    if (cSel) {
        const prevC = cSel.value;
        const activeList = allContainers.filter(c => c.location_state !== 'GATE_OUT' && c.location_state !== 'SHIPPED');
        cSel.innerHTML = '<option value="">-- Pilih Kontainer Aktif --</option>' + activeList.map(c => `<option value="${c.container_no}" data-flow="${c.flow_type}">${c.container_no} [${c.flow_type}] ${c.yard_slot_code ? '• ' + c.yard_slot_code : '• Belum di Yard'}</option>` ).join('');
        if (Array.from(cSel.options).some(o => o.value === prevC)) cSel.value = prevC;
    }
    if (sSel) {
        const prevS = sSel.value || 'AUTO';
        const slotMap = new Map(yardSlots.map(s => [s.slot_code, s]));
        const validEmpty = yardSlots.filter(s => {
            if (s.container_no && s.slot_status !== 'EMPTY') return false;
            if (Number(s.tier_no) === 1) return true;
            const below = slotMap.get(`${s.lot_code}-${Number(s.tier_no) - 1}`);
            return Boolean(below && below.container_no && below.slot_status !== 'EMPTY');
        });
        sSel.innerHTML = '<option value="AUTO"> Auto-Assign WMS</option>' + validEmpty.map(s => `<option value="${s.slot_code}">Lot ${s.slot_code} (${s.rtg_code} • Tier ${s.tier_no})</option>` ).join('');
        if (Array.from(sSel.options).some(o => o.value === prevS)) sSel.value = prevS;
    }

    // 5c. Render Yard Digital Twin 2D Grids (36 Ground Lots × 3 Tiers = 108 Precision Slots)
    ['A', 'B', 'C'].forEach(blk => {
        const gridEl = document.getElementById('yard-grid-blok-' + blk.toLowerCase());
        const pctEl = document.getElementById('wms-blok-' + blk.toLowerCase() + '-pct');
        const slots = yardSlots.filter(s => s.block_name === blk);
        if (!gridEl || !slots.length) return;

        const occupiedCount = slots.filter(s => s.container_no && s.slot_status !== 'EMPTY').length;
        const pct = Math.round((occupiedCount / slots.length) * 100);
        if (pctEl) pctEl.textContent = `${pct}% (${occupiedCount}/${slots.length})`;
        const yorEl = document.getElementById('wms-blok-' + blk.toLowerCase() + '-yor-badge');
        if (yorEl) {
            if (pct >= 80) {
                yorEl.className = 'px-1.5 py-0.5 rounded text-[11px] font-mono font-bold bg-[#FFF1F1] text-[#A2191F] border border-[#FFB3B8]';
                yorEl.textContent = `YOR ${pct}% (≥80%)`;
            } else {
                yorEl.className = 'px-1.5 py-0.5 rounded text-[11px] font-mono font-bold bg-[#DEFBE6] text-[#0E6027]';
                yorEl.textContent = `YOR ${pct}% (<80%)`;
            }
        }

        // Group slots by ground lot_code (e.g., A1..A12, B1..B6, C1..C18)
        const lotGroups = new Map();
        slots.forEach(s => {
            const lc = s.lot_code || s.slot_code.split('-')[0];
            if (!lotGroups.has(lc)) lotGroups.set(lc, { lotCode: lc, rtg: s.rtg_code || '-', tiers: {} });
            lotGroups.get(lc).tiers[Number(s.tier_no || 1)] = s;
        });

        gridEl.innerHTML = Array.from(lotGroups.values()).map(g => {
            const tierRows = [3, 2, 1].map(tNum => {
                const s = g.tiers[tNum];
                if (!s) return '';
                const hasBox = Boolean(s.container_no && s.slot_status !== 'EMPTY');
                let cls = 'bg-slate-100 text-slate-400 border-slate-200';
                if (hasBox) {
                    if (s.slot_status === 'SPPB_READY') cls = 'bg-emerald-500 text-white border-emerald-600 font-bold cursor-pointer hover:brightness-110';
                    else if (s.slot_status === 'HOLD_MERAH') cls = 'bg-rose-500 text-white border-rose-600 font-bold cursor-pointer hover:brightness-110';
                    else if (s.slot_status === 'EXPORT_READY') cls = 'bg-[#143B4D] text-white border-[#B4CED9] font-bold cursor-pointer hover:brightness-110';
                    else cls = 'bg-blue-500 text-white border-blue-600 font-bold cursor-pointer hover:brightness-110';
                }
                const clickAttr = hasBox
                    ? `onclick="app.switchPage('3d'); setTimeout(()=>window.sim3D && sim3D.focusYardSlot('${s.slot_code}'), 250);"` : `onclick="const sl=document.getElementById('ops-wms-slot-sel'); if(sl){sl.value='${s.slot_code}';}"`;
                return ` <div ${clickAttr} title="${s.slot_code} (${s.rtg_code}): ${hasBox ? s.container_no + ' [' + s.slot_status + '] — Klik untuk fokus di 3D' : 'Kosong (EMPTY)'}" class="px-1.5 py-0.5 rounded border text-[11px] flex items-center justify-between gap-1 ${cls} transition"> <span class="opacity-80">T${tNum}</span> <span class="truncate">${hasBox ? s.container_no : 'EMPTY'}</span> </div> `;
            }).join('');

            return ` <div class="bg-[#FBF9F5] rounded-lg border border-slate-200 p-2 shadow-2xs space-y-1"> <div class="flex items-center justify-between border-b border-slate-100 pb-1"> <span class="font-black text-slate-800 text-[11px]">${g.lotCode}</span> <span class="text-[11px] text-slate-400">${g.rtg}</span> </div> <div class="space-y-1">${tierRows}</div> </div> `;
        }).join('');
    });

    // 5d. Render Live TMS Fleet Status Grid
    const tmsGrid = document.getElementById('ops-tms-fleet-grid');
    if (tmsGrid) {
        const trucks = db.tmsTrucks || [];
        tmsGrid.innerHTML = trucks.map(t => {
            const isInt = t.truck_category === 'INTERNAL_YARD';
            const stCls = t.status === 'AVAILABLE' ? 'bg-emerald-100 text-emerald-800' : (t.status === 'MAINTENANCE' ? 'bg-rose-100 text-rose-800' : 'bg-amber-100 text-amber-800');
            return ` <div class="p-3 rounded-xl border ${isInt ? 'border-blue-200/80 bg-blue-50/30' : 'border-emerald-200/80 bg-emerald-50/30'} space-y-1"> <div class="flex items-center justify-between gap-1"> <span class="font-mono font-bold text-slate-900">${t.truck_id}</span> <span class="px-1.5 py-0.5 rounded text-[11px] font-mono font-bold ${stCls}">${t.status}</span> </div> <div class="font-mono font-bold text-[11px] ${isInt ? 'text-blue-700' : 'text-emerald-700'}">${t.plate_no}</div> <div class="text-[11px] text-slate-600 truncate">${t.driver_name}</div> <div class="text-[11px] text-slate-500 font-mono truncate">${t.assigned_container_no ? ' ' + t.assigned_container_no : t.current_zone} • ${t.total_trips || 0} trip</div> </div> `;
        }).join('');
    }

    // 5e. Render WMS -> TMS Dispatch Orders table
    const dispTbody = document.getElementById('ops-tms-dispatch-tbody');
    const dispBadge = document.getElementById('ops-tms-orders-badge');
    const orders = db.dispatchOrders || [];
    if (dispBadge) dispBadge.textContent = `${orders.length} Order`;
    if (dispTbody) {
        if (!orders.length) {
            dispTbody.innerHTML = `<tr><td colspan="5" class="py-8 text-center text-slate-400 text-xs">Belum ada perintah penugasan truk (WMS → TMS).</td></tr>`;
        } else {
            dispTbody.innerHTML = orders.map(o => {
                const isInt = o.truck_category === 'INTERNAL_YARD';
                const catCls = isInt ? 'bg-blue-50 text-blue-700 border-blue-200' : 'bg-emerald-50 text-emerald-700 border-emerald-200';
                const stCls = o.order_status === 'COMPLETED' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800';
                return ` <tr class="hover:bg-slate-50/70 transition"> <td class="py-2.5 px-4 font-mono"> <div class="font-bold text-slate-900">${o.order_code}</div> <div class="text-[11px] text-blue-700 font-bold">${o.truck_id}</div> </td> <td class="py-2.5 px-3 font-mono"> <div class="font-bold text-slate-800">${o.container_no}</div> <div class="text-[11px] text-slate-500">${o.flow_type}</div> </td> <td class="py-2.5 px-3"> <span class="px-1.5 py-0.5 rounded border font-mono text-[11px] font-bold ${catCls}">${o.truck_category}</span> </td> <td class="py-2.5 px-3 font-mono text-[11px] text-slate-700"> <span>${o.pickup_point}</span> <span class="text-slate-400">→</span> <span class="font-bold text-slate-900">${o.dropoff_point}</span> </td> <td class="py-2.5 px-4 text-right"> <span class="px-2 py-0.5 rounded-full font-mono text-[11px] font-bold ${stCls}">${o.order_status}</span> </td> </tr> `;
            }).join('');
        }
    }
}

async function opsAssignWmsSlotManual() {
    const cSel = document.getElementById('ops-wms-container-sel');
    const sSel = document.getElementById('ops-wms-slot-sel');
    const fb = document.getElementById('ops-wms-feedback');
    const cNo = cSel ? cSel.value : '';
    const slotCode = sSel ? sSel.value : 'AUTO';
    if (!cNo) {
        if (fb) {
            fb.className = 'mt-2.5 px-3 py-2 rounded-lg text-xs font-semibold bg-amber-500/20 border border-amber-500/40 text-amber-200';
            fb.textContent = ' Pilih kontainer terlebih dahulu sebelum menempatkan ke Lot WMS.';
            fb.classList.remove('hidden');
        }
        return;
    }
    const opt = cSel.options[cSel.selectedIndex];
    const flow = opt ? (opt.getAttribute('data-flow') || '') : '';
    try {
        const res = await fetch('api.php?action=assign_wms_slot', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ container_no: cNo, slot_code: slotCode, flow_type: flow })
        });
        const json = await res.json();
        if (!json.success) {
            if (fb) {
                fb.className = 'mt-2.5 px-3 py-2 rounded-lg text-xs font-semibold bg-rose-500/20 border border-rose-500/40 text-rose-200';
                fb.textContent = ' ' + (json.message || 'Gagal menempatkan kontainer ke lot.');
                fb.classList.remove('hidden');
            }
            return;
        }
        if (json.data) {
            window.INITIAL_DB_DATA = json.data;
            if (window.app && typeof app.onDatabaseUpdated === 'function') app.onDatabaseUpdated(json.data);
            renderAllDatabaseViews();
        }
        if (fb) {
            fb.className = 'mt-2.5 px-3 py-2 rounded text-xs font-semibold bg-[#EBF5EE] border border-[#BBDCC6] text-[#1F6B48]';
            fb.textContent = `Kontainer ${cNo} berhasil ditempatkan di Lot ${json.slot_code} (Tersimpan di MySQL, WCS PLC & Live Yard 3D).`;
            fb.classList.remove('hidden');
        }
        if (window.app && app.guidedHandoff && app.guidedHandoff.active && app.guidedHandoff.stepKey === 'YARD_STACK') {
            app.completeGuidedHandoffAndReturn({ slotCode: json.slot_code, containerNo: cNo });
        }
    } catch (e) {
        console.error(e);
    }
}

window.renderYardOpnameState = function (dbData) {
    const db = dbData || window.INITIAL_DB_DATA || {};
    const frozen = Boolean(db.yardOpnameFreeze || (db.summary && db.summary.yardOpnameFreeze));
    const badge = document.getElementById('ops-opname-status-badge');
    const lbl = document.getElementById('btn-ops-opname-freeze-lbl');
    const btn = document.getElementById('btn-ops-opname-freeze');
    if (badge) {
        badge.className = frozen
            ? 'px-2 py-0.5 rounded text-[11px] font-mono font-bold bg-[#FFF1F1] text-[#A2191F] border border-[#FFB3B8]' : 'px-2 py-0.5 rounded text-[11px] font-mono font-bold bg-[#DEFBE6] text-[#0E6027] border border-[#A7F0BA]';
        badge.textContent = frozen ? 'FREEZE OPNAME AKTIF (HTTP 423)' : 'OPERASI NORMAL';
    }
    if (lbl) lbl.textContent = frozen ? 'Lepas Freeze Opname' : 'Freeze In/Out Opname';
    if (btn) btn.className = frozen
        ? 'px-3 py-1.5 rounded bg-[#DA1E28] hover:bg-[#BA1B23] text-white text-xs font-semibold transition inline-flex items-center gap-1.5' : 'px-3 py-1.5 rounded bg-[#1B4D63] hover:bg-[#143B4D] text-white text-xs font-semibold transition inline-flex items-center gap-1.5';
}

window.toggleYardOpnameFreeze = async function () {
    try {
        const res = await fetch('api.php?action=toggle_yard_opname', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({})
        });
        const json = await res.json();
        if (json.data) {
            window.INITIAL_DB_DATA = json.data;
            if (window.app && typeof app.onDatabaseUpdated === 'function') app.onDatabaseUpdated(json.data);
            renderYardOpnameState(json.data);
        }
        if (typeof window.plbNotify === 'function') window.plbNotify(json.message || 'Status Freeze Opname diperbarui.', json.yard_opname_freeze ? 'warn' : 'success');
    } catch (e) {}
};

window.runYardOpnameAudit = async function (mode) {
    const out = document.getElementById('ops-opname-result');
    try {
        const res = await fetch('api.php?action=run_yard_opname_audit', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ mode: mode || 'FULL' })
        });
        const json = await res.json();
        if (json.data && window.app && typeof app.onDatabaseUpdated === 'function') app.onDatabaseUpdated(json.data);
        if (out) {
            out.classList.remove('hidden');
            out.textContent = json.message || '';
        }
        if (typeof window.plbNotify === 'function') window.plbNotify(json.message || 'Audit Stock Opname selesai.', json.mismatch_count > 0 ? 'warn' : 'success');
    } catch (e) {}
};

document.addEventListener('DOMContentLoaded', () => {
    renderAllDatabaseViews();
    renderYardOpnameState();
    selectInboundContainer(selectedInboundContainerNo);
});
</script>
