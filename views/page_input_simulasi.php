<!-- ============================================================================
     HALAMAN INPUT SIMULASI — ENTERPRISE CONTAINER MANIFEST & SCENARIO REGISTRY
     ============================================================================ -->
<div id="page-input" class="<?= ($initialPage === 'input') ? '' : 'hidden' ?> flex-1 flex flex-col h-full bg-[#F4EFE6] overflow-y-auto font-sans text-[#1F1D1A]"> <!-- 1. EXECUTIVE TOP HEADER BAR --> <header class="bg-[#FBF9F5] border-b border-[#DDD5C5] px-6 py-4 sticky top-0 z-20"> <div class="max-w-7xl mx-auto flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3"> <!-- Brand & Title --> <div class="flex items-center gap-3"> <div class="w-9 h-9 rounded bg-[#1B4D63] text-[#FBF9F5] flex items-center justify-center shrink-0"> <i data-lucide="package-plus" class="w-4 h-4"></i> </div> <div> <div class="flex items-center gap-2"> <h1 class="text-base font-semibold text-[#1F1D1A] tracking-tight">Registrasi Manifes &amp; Skenario Simulasi</h1> <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded text-[11px] font-mono font-semibold bg-[#DEFBE6] text-[#0E6027] border border-[#A7F0BA]"> <span class="w-1.5 h-1.5 rounded-full bg-[#198038]"></span> ISO 6346 · MYSQL LIVE
                        </span> </div> <p class="text-xs text-[#544D44] mt-0.5"> Daftarkan dokumen kontainer <b>Inbound (BC 2.3)</b> atau <b>Outbound (PEB BC 3.0)</b> tervalidasi ISO 6346 untuk disimulasikan di <b>Live Yard 3D</b>.
                    </p> </div> </div> <!-- Segmented Flow Switcher & Global Actions --> <div class="flex items-center gap-2 flex-wrap"> <div class="bg-[#F4EFE6] p-1 rounded border border-[#DDD5C5] flex items-center gap-1"> <button id="btn-input-tab-inbound" onclick="switchInputSimTab('INBOUND')" class="px-3 py-1.5 rounded text-xs font-semibold transition flex items-center gap-1.5 bg-[#1B4D63] text-[#FBF9F5]"> <i data-lucide="ship" class="w-3.5 h-3.5"></i> <span>Inbound (Impor)</span> </button> <button id="btn-input-tab-outbound" onclick="switchInputSimTab('OUTBOUND')" class="px-3 py-1.5 rounded text-xs font-medium transition flex items-center gap-1.5 text-[#544D44] hover:text-[#1F1D1A]"> <i data-lucide="truck" class="w-3.5 h-3.5"></i> <span>Outbound (Ekspor)</span> </button> <button id="btn-input-tab-trucks" onclick="switchInputSimTab('TRUCKS')" class="px-3 py-1.5 rounded text-xs font-medium transition flex items-center gap-1.5 text-[#544D44] hover:text-[#1F1D1A]"> <i data-lucide="car-front" class="w-3.5 h-3.5"></i> <span>Armada TMS</span> <span id="input-tab-truck-badge" class="px-1.5 py-0.5 rounded bg-[#E0E0E0] text-[#1F1D1A] font-mono text-[11px] font-semibold">8</span> </button> </div> <button id="btn-input-seed-realistic" type="button" onclick="window.app && app.seedRealisticTerminalManifest && app.seedRealisticTerminalManifest()" title="Isi terminal secara instan dengan kontainer Inbound (Blok A/B + dek kapal) & Outbound (Blok C siap muat)" class="px-3 py-1.5 rounded-md bg-[#FBF9F5] hover:bg-[#E6F0F4] text-[#1B4D63] border border-[#B4CED9] text-xs font-semibold transition inline-flex items-center gap-1.5"> <i data-lucide="layers" class="w-3.5 h-3.5"></i> <span>Muat Skenario Aktif</span> </button> <button onclick="clearAllSimulationData()" title="Kosongkan seluruh kontainer & 108 slot Yard (0 Kontainer, 8 Truk TMS Siap)" class="px-3 py-1.5 rounded-md bg-[#FBF9F5] hover:bg-[#FBECEB] text-[#544D44] hover:text-[#A32A29] border border-[#C9BFA9] hover:border-[#E8BCB9] text-xs font-semibold transition inline-flex items-center gap-1.5"> <i data-lucide="trash-2" class="w-3.5 h-3.5"></i> <span>Reset Yard Kosong</span> </button> <button onclick="app.switchPage('3d')" class="px-3.5 py-1.5 rounded-md bg-[#1B4D63] hover:bg-[#143B4D] text-white text-xs font-semibold transition inline-flex items-center gap-1.5"> <i data-lucide="box" class="w-3.5 h-3.5"></i> <span>Buka Live Yard 3D</span> </button> </div> </div> </header> <!-- 2. MAIN WORKSPACE --> <div class="max-w-7xl mx-auto w-full px-6 py-6 space-y-6"> <!-- Toast Notification --> <div id="input-sim-toast" class="hidden rounded-md px-4 py-3 border text-xs font-medium flex items-center justify-between gap-3"></div> <!-- SSoT ZERO RE-ENTRY LINEAGE BAR (1x Single Entry -> 6 Downstream Systems) --> <section id="ssot-lineage-strip" class="bg-[#FBF9F5] border border-[#DDD5C5] rounded-md overflow-hidden"> <div class="px-4 py-2.5 border-b border-[#DDD5C5] bg-[#F4EFE6] flex flex-wrap items-center justify-between gap-2"> <div class="flex items-center gap-2"> <span class="w-2 h-2 rounded-full bg-[#198038]"></span> <span class="text-[11px] font-mono font-semibold uppercase tracking-wider text-[#1F1D1A]">Single Source of Truth (SSoT) · Zero Re-entry Data Pipeline</span> </div> <span class="text-[11px] font-mono text-[#544D44]">1× Registrasi di sini otomatis mempropagasi data ke seluruh modul tanpa input ulang</span> </div> <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 divide-y sm:divide-y-0 sm:divide-x divide-[#DDD5C5] text-xs"> <div class="p-3"> <div class="text-[11px] font-mono uppercase text-[#756C5F]">1. SSoT Registry</div> <div id="ssot-lin-containers" class="font-mono font-bold text-[#1F1D1A] mt-0.5 tabular-nums">0 Kontainer</div> <div class="text-[11px] text-[#544D44]">Tabel <code>containers</code></div> </div> <div class="p-3"> <div class="text-[11px] font-mono uppercase text-[#756C5F]">2. WMS Yard</div> <div id="ssot-lin-wms" class="font-mono font-bold text-[#1F1D1A] mt-0.5 tabular-nums">0/108 Lot</div> <div class="text-[11px] text-[#544D44]">Alokasi Blok A/B/C</div> </div> <div class="p-3"> <div class="text-[11px] font-mono uppercase text-[#756C5F]">3. WCS · MHE PLC</div> <div id="ssot-lin-wcs" class="font-mono font-bold text-[#1F1D1A] mt-0.5 tabular-nums">0 Perintah</div> <div class="text-[11px] text-[#544D44]">STS · RTG · RFID · WB</div> </div> <div class="p-3"> <div class="text-[11px] font-mono uppercase text-[#756C5F]">4. TMS Armada</div> <div id="ssot-lin-tms" class="font-mono font-bold text-[#1F1D1A] mt-0.5 tabular-nums">0 SPK Aktif</div> <div class="text-[11px] text-[#544D44]">Internal &amp; Eksternal</div> </div> <div class="p-3"> <div class="text-[11px] font-mono uppercase text-[#756C5F]">5. ERP Billing</div> <div id="ssot-lin-erp" class="font-mono font-bold text-[#1F1D1A] mt-0.5 tabular-nums">0 Invoice</div> <div class="text-[11px] text-[#544D44]">Auto-Kas &amp; Pajak PLB</div> </div> <div class="p-3"> <div class="text-[11px] font-mono uppercase text-[#756C5F]">6. CEISA &amp; E-Seal</div> <div id="ssot-lin-ceisa" class="font-mono font-bold text-[#1F1D1A] mt-0.5 tabular-nums">0 Dokumen</div> <div class="text-[11px] text-[#544D44]">BC 2.3 / PEB &amp; JT701</div> </div> </div> </section> <!-- Post-Save Registration Banner (Tahap 0 Selesai) --> <div id="inbound-post-save-summary" class="hidden bg-[#FBF9F5] text-[#1F1D1A] rounded-md p-4 border-2 border-[#198038]"> <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 border-b border-[#DDD5C5] pb-3 mb-3"> <div class="flex items-center gap-2.5"> <span class="px-2 py-0.5 rounded bg-[#DEFBE6] text-[#0E6027] border border-[#A7F0BA] font-mono text-[11px] font-semibold uppercase">Tahap 0 Terdaftar · Zero Re-entry</span> <h4 class="text-xs font-semibold text-[#1F1D1A]">Data Manifes Kontainer Tersimpan di SSoT MySQL &amp; Otomatis Tersinkron ke 5 Sistem</h4> </div> <button type="button" id="btn-goto-3d-from-summary" onclick="proceedTo3dAfterRegistration()" class="px-4 py-1.5 rounded bg-[#1B4D63] hover:bg-[#143B4D] text-white font-semibold text-xs transition inline-flex items-center gap-1.5 shrink-0"> <i data-lucide="play" class="w-3.5 h-3.5"></i> <span>Mulai Simulasi di Live Yard 3D →</span> </button> </div> <div id="inbound-post-save-summary-body" class="grid grid-cols-2 md:grid-cols-4 gap-2.5 text-xs"></div> </div> <!-- =================================================================
             FLOW 1: INBOUND CONTAINER REGISTRATION (MASTER-DETAIL LAYOUT)
             ================================================================= --> <div id="form-card-inbound"> <form id="form-sim-inbound" onsubmit="event.preventDefault(); submitNewInboundForm(true);" class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start"> <!-- LEFT COLUMN (8/12): CATEGORIZED ENTERPRISE FORM --> <div class="lg:col-span-8 bg-[#FBF9F5] border border-[#DDD5C5] rounded-md overflow-hidden"> <!-- Card Header --> <div class="px-5 py-3.5 border-b border-[#DDD5C5] flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 bg-[#F4EFE6]"> <div> <div class="flex items-center gap-2"> <span class="text-[11px] font-mono font-semibold uppercase tracking-wider px-2 py-0.5 rounded bg-[#E6F0F4] text-[#143B4D] border border-[#B4CED9]">BC 2.3 · INBOUND</span> <h2 class="text-sm font-semibold text-[#1F1D1A]">Pendaftaran Manifes Kontainer Impor (Single Entry Point)</h2> </div> <p class="text-[11px] text-[#544D44] mt-0.5">Lengkapi parameter kontainer, manifes berat, dan perangkat E-Seal sekali saja; seluruh modul hilir mewarisi data secara otomatis.</p> </div> <button type="button" onclick="fillSampleInboundForm()" class="px-3 py-1.5 rounded bg-[#FBF9F5] hover:bg-[#F4EFE6] text-[#1F1D1A] border border-[#C6C6C6] text-xs font-semibold transition flex items-center gap-1.5 shrink-0"> <i data-lucide="sparkles" class="w-3.5 h-3.5 text-[#1B4D63]"></i> <span>Isi Data Contoh</span> </button> </div> <div class="p-6 space-y-6"> <!-- SECTION 0: PROFIL KONDISI KARGO (NORMAL VS DITOLAK / BERMASALAH) --> <div class="space-y-2.5 bg-[#F4EFE6] border border-[#DDD5C5] rounded-md p-4"> <div class="flex flex-wrap items-center justify-between gap-2"> <div class="flex items-center gap-2"> <span class="w-5 h-5 rounded bg-[#1B4D63] text-white font-mono text-[11px] font-bold flex items-center justify-center">00</span> <h3 class="text-xs font-semibold uppercase tracking-wider text-[#1F1D1A]">Pilih Kondisi Kargo Impor (Normal vs Ditolak / Bermasalah)</h3> </div> <span id="inb-preset-active-badge" class="px-2 py-0.5 rounded bg-[#DEFBE6] text-[#0E6027] border border-[#A7F0BA] font-mono text-[11px] font-semibold">NORMAL · LOLOS LANCAR</span> </div> <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-2 text-left"> <button type="button" id="btn-inb-preset-NORMAL" onclick="applyInboundConditionPreset('NORMAL')" class="p-2.5 rounded border-2 border-[#1B4D63] bg-[#FBF9F5] text-left transition"> <div class="text-[11px] font-mono font-bold text-[#198038] uppercase">Normal</div> <div class="text-[11px] font-semibold text-[#1F1D1A] mt-0.5">Lolos SPPB Hijau</div> <div class="text-[11px] text-[#544D44] mt-0.5">Deviasi &lt; 1% · Lancar</div> </button> <button type="button" id="btn-inb-preset-WEIGHT_ANOMALY" onclick="applyInboundConditionPreset('WEIGHT_ANOMALY')" class="p-2.5 rounded border border-[#DDD5C5] bg-[#FBF9F5] hover:border-[#DA1E28] text-left transition"> <div class="text-[11px] font-mono font-bold text-[#DA1E28] uppercase">Ditolak T2</div> <div class="text-[11px] font-semibold text-[#1F1D1A] mt-0.5">Berat Melenceng &gt;5%</div> <div class="text-[11px] text-[#544D44] mt-0.5">Mismatch Scanner → B</div> </button> <button type="button" id="btn-inb-preset-JALUR_MERAH" onclick="applyInboundConditionPreset('JALUR_MERAH')" class="p-2.5 rounded border border-[#DDD5C5] bg-[#FBF9F5] hover:border-[#B28600] text-left transition"> <div class="text-[11px] font-mono font-bold text-[#B28600] uppercase">Hold T4A</div> <div class="text-[11px] font-semibold text-[#1F1D1A] mt-0.5">Jalur Merah BC</div> <div class="text-[11px] text-[#544D44] mt-0.5">Karantina Blok B +750rb</div> </button> <button type="button" id="btn-inb-preset-CUSTOMS_REJECTED" onclick="applyInboundConditionPreset('CUSTOMS_REJECTED')" class="p-2.5 rounded border border-[#DDD5C5] bg-[#FBF9F5] hover:border-[#DA1E28] text-left transition"> <div class="text-[11px] font-mono font-bold text-[#DA1E28] uppercase">Ditolak T4A</div> <div class="text-[11px] font-semibold text-[#1F1D1A] mt-0.5">Dokumen Rejected</div> <div class="text-[11px] text-[#544D44] mt-0.5">BC 2.3 Ditolak · Locked</div> </button> <button type="button" id="btn-inb-preset-ESEAL_TAMPER" onclick="applyInboundConditionPreset('ESEAL_TAMPER')" class="p-2.5 rounded border border-[#DDD5C5] bg-[#FBF9F5] hover:border-[#DA1E28] text-left transition"> <div class="text-[11px] font-mono font-bold text-[#DA1E28] uppercase">Insiden T4B</div> <div class="text-[11px] font-semibold text-[#1F1D1A] mt-0.5">Sabotase E-Seal</div> <div class="text-[11px] text-[#544D44] mt-0.5">Kabel Putus · Blok Out</div> </button> </div> <div id="inb-preset-prediction" class="px-3 py-2 rounded bg-[#FBF9F5] border border-[#DDD5C5] text-[11px] text-[#393939] flex items-center justify-between gap-2"> <span><b>Prediksi Alur:</b> Kargo lolos normal dari Tahap 1 hingga Gate-Out Tahap 5 (SPPB Hijau).</span> <span class="font-mono text-[11px] font-semibold text-[#198038] shrink-0">HIJAU</span> </div> </div> <!-- SECTION 1: IDENTITAS KONTAINER & PELAYARAN --> <div class="space-y-3.5"> <div class="flex items-center gap-2 border-b border-slate-100 pb-2"> <span class="w-5 h-5 rounded-md bg-[#1B4D63] text-[#FBF9F5] font-mono text-[11px] font-bold flex items-center justify-center">01</span> <h3 class="text-xs font-bold uppercase tracking-wider text-slate-700">Identitas Kontainer &amp; Pelayaran</h3> </div> <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-3.5"> <div> <div class="flex items-center justify-between mb-1"> <label class="block text-[11px] font-semibold text-[#544D44]">Nomor Kontainer *</label> <span id="inb-dup-status-badge" class="text-[11px] font-mono font-semibold text-[#198038]">Unik</span> </div> <input type="text" id="inb-f-container" required oninput="checkInboundDuplicateLive(); updateLiveInboundTicket();" placeholder="MSKU-907032-3" value="MSKU-907032-3" class="w-full px-3 py-2 rounded border border-[#C6C6C6] bg-[#FBF9F5] font-mono text-xs font-semibold text-[#1F1D1A] uppercase focus:outline-none focus:border-[#1B4D63] transition"> <div id="inb-iso-status-row" class="mt-1 flex items-center justify-between gap-1 text-[11px] font-mono"> <span id="inb-iso-badge" class="text-[#198038] font-semibold">ISO 6346 Valid</span> <button type="button" id="inb-iso-fix-btn" onclick="applyIsoFixToInput('inb-f-container')" class="hidden text-[#1B4D63] hover:underline font-semibold">Perbaiki Digit</button> </div> </div> <div> <label class="block text-[11px] font-semibold text-slate-600 mb-1">Nama Kapal (Vessel) *</label> <input type="text" id="inb-f-vessel" required oninput="updateLiveInboundTicket()" placeholder="MV Meratus Singapore" value="MV Meratus Singapore" class="w-full px-3 py-2 rounded-lg border border-slate-200 bg-slate-50/50 focus:bg-[#FBF9F5] text-xs font-medium text-slate-900 focus:outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-500/15 transition"> </div> <div> <label class="block text-[11px] font-semibold text-slate-600 mb-1">Voyage Number *</label> <input type="text" id="inb-f-voyage" required oninput="updateLiveInboundTicket()" placeholder="VOY-2026-SG18" value="VOY-2026-SG18" class="w-full px-3 py-2 rounded-lg border border-slate-200 bg-slate-50/50 focus:bg-[#FBF9F5] font-mono text-xs font-semibold text-slate-800 focus:outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-500/15 transition"> </div> <div> <label class="block text-[11px] font-semibold text-slate-600 mb-1">Dokumen BC 2.3 *</label> <input type="text" id="inb-f-bcdoc" required oninput="updateLiveInboundTicket()" placeholder="000512/BC23/2026" value="000512/BC23/2026" class="w-full px-3 py-2 rounded-lg border border-slate-200 bg-slate-50/50 focus:bg-[#FBF9F5] font-mono text-xs font-medium text-slate-800 focus:outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-500/15 transition"> </div> </div> </div> <!-- SECTION 2: DATA IMPORTIR, KOMODITAS & TIMBANGAN --> <div class="space-y-3.5"> <div class="flex items-center gap-2 border-b border-slate-100 pb-2"> <span class="w-5 h-5 rounded-md bg-[#1B4D63] text-[#FBF9F5] font-mono text-[11px] font-bold flex items-center justify-center">02</span> <h3 class="text-xs font-bold uppercase tracking-wider text-slate-700">Importir, Spesifikasi Kargo &amp; Timbangan</h3> </div> <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-3.5"> <div> <label class="block text-[11px] font-semibold text-slate-600 mb-1">Perusahaan Importir *</label> <input type="text" id="inb-f-importer" required oninput="updateLiveInboundTicket()" placeholder="PT Kalbe Farma Tbk" value="PT Kalbe Farma Tbk" class="w-full px-3 py-2 rounded-lg border border-slate-200 bg-slate-50/50 focus:bg-[#FBF9F5] text-xs font-medium text-slate-900 focus:outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-500/15 transition"> </div> <div> <label class="block text-[11px] font-semibold text-slate-600 mb-1">NPWP Importir</label> <input type="text" id="inb-f-npwp" placeholder="01.345.678.9-012.000" value="01.345.678.9-012.000" class="w-full px-3 py-2 rounded-lg border border-slate-200 bg-slate-50/50 focus:bg-[#FBF9F5] font-mono text-xs text-slate-700 focus:outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-500/15 transition"> </div> <div> <label class="block text-[11px] font-semibold text-slate-600 mb-1">Pelabuhan Asal (Origin) *</label> <input type="text" id="inb-f-origin" required oninput="updateLiveInboundTicket()" placeholder="Singapore (SGSIN)" value="Singapore (SGSIN)" class="w-full px-3 py-2 rounded-lg border border-slate-200 bg-slate-50/50 focus:bg-[#FBF9F5] text-xs text-slate-800 focus:outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-500/15 transition"> </div> <div> <label class="block text-[11px] font-semibold text-slate-600 mb-1">Pos Tarif (HS Code) *</label> <input type="text" id="inb-f-hs" required oninput="updateLiveInboundTicket()" placeholder="3004.90.99" value="3004.90.99" class="w-full px-3 py-2 rounded-lg border border-slate-200 bg-slate-50/50 focus:bg-[#FBF9F5] font-mono text-xs font-medium text-slate-800 focus:outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-500/15 transition"> </div> <div class="sm:col-span-2"> <label class="block text-[11px] font-semibold text-slate-600 mb-1">Jenis Barang / Komoditas *</label> <input type="text" id="inb-f-commodity" required oninput="updateLiveInboundTicket()" placeholder="Bahan Baku Farmasi & Reagen Medis" value="Bahan Baku Farmasi & Reagen Medis" class="w-full px-3 py-2 rounded-lg border border-slate-200 bg-slate-50/50 focus:bg-[#FBF9F5] text-xs font-medium text-slate-900 focus:outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-500/15 transition"> </div> <div> <label class="block text-[11px] font-semibold text-slate-600 mb-1">Berat Deklarasi (KG) *</label> <input type="number" id="inb-f-decl-kg" required min="100" oninput="updateInboundWeightDiffPreview(); updateLiveInboundTicket();" value="18500" class="w-full px-3 py-2 rounded-lg border border-slate-200 bg-slate-50/50 focus:bg-[#FBF9F5] font-mono text-xs font-bold text-slate-900 focus:outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-500/15 transition"> </div> <div> <div class="flex items-center justify-between mb-1"> <label class="block text-[11px] font-semibold text-slate-600">Berat Aktual (KG) *</label> <span id="inb-weight-diff-badge" class="text-[11px] font-mono font-bold text-emerald-600">+0.32% (OK)</span> </div> <input type="number" id="inb-f-act-kg" required min="100" oninput="updateInboundWeightDiffPreview(); updateLiveInboundTicket();" value="18560" class="w-full px-3 py-2 rounded-lg border border-slate-200 bg-slate-50/50 focus:bg-[#FBF9F5] font-mono text-xs font-bold text-slate-900 focus:outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-500/15 transition"> </div> </div> </div> <!-- SECTION 3: TELEMETRI E-SEAL, ARMADA & SKENARIO CEISA --> <div class="space-y-3.5"> <div class="flex items-center gap-2 border-b border-slate-100 pb-2"> <span class="w-5 h-5 rounded-md bg-[#1B4D63] text-[#FBF9F5] font-mono text-[11px] font-bold flex items-center justify-center">03</span> <h3 class="text-xs font-bold uppercase tracking-wider text-slate-700">Keamanan IoT E-Seal, Truk &amp; Target Skenario</h3> </div> <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-3.5"> <div> <div class="flex items-center justify-between mb-1"> <label class="block text-[11px] font-semibold text-slate-600">ID E-Seal *</label> <span class="px-1.5 py-0.5 rounded bg-slate-100 text-slate-700 font-mono text-[11px] font-bold">LOCKED </span> </div> <input type="text" id="inb-f-eseal" required oninput="updateLiveInboundTicket()" placeholder="ESL-IN-0101" value="ESL-IN-0101" class="w-full px-3 py-2 rounded-lg border border-slate-200 bg-slate-50/50 focus:bg-[#FBF9F5] font-mono text-xs font-bold text-blue-700 focus:outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-500/15 transition"> </div> <div> <div class="flex items-center justify-between mb-1"> <label class="block text-[11px] font-semibold text-slate-600">Truk Eksternal (TMS) *</label> <span class="text-[11px] font-mono text-blue-600 font-bold">Gate-Out</span> </div> <select id="inb-f-truck-select" onchange="onSelectInboundTmsTruck(this.value)" class="w-full px-2.5 py-2 rounded-lg border border-slate-200 bg-slate-50/50 focus:bg-[#FBF9F5] font-mono text-[11px] font-bold text-slate-900 focus:outline-none focus:border-blue-600"> <option value="AUTO"> Auto-Assign TMS (Available)</option> </select> <input type="hidden" id="inb-f-truck" value="B 9102 KLF"> </div> <div> <label class="block text-[11px] font-semibold text-slate-600 mb-1">Pengemudi Truk</label> <input type="text" id="inb-f-driver" placeholder="Budi Santoso (DRV-101)" value="Budi Santoso (DRV-101)" class="w-full px-3 py-2 rounded-lg border border-slate-200 bg-slate-50/50 focus:bg-[#FBF9F5] text-xs text-slate-800 focus:outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-500/15 transition"> </div> <div> <label class="block text-[11px] font-semibold text-slate-600 mb-1">Default Respons CEISA</label> <input type="hidden" id="inb-f-cif" value="125000"> <select id="inb-f-scenario" onchange="updateLiveInboundTicket()" class="w-full px-3 py-2 rounded-lg border border-slate-200 bg-slate-50/50 focus:bg-[#FBF9F5] text-xs font-semibold text-slate-900 focus:outline-none focus:border-blue-600"> <option value="SPPB_HIJAU"> SPPB Jalur Hijau (Clear)</option> <option value="JALUR_MERAH"> Jalur Merah (Fisik)</option> <option value="HOLD"> Hold (Dokumen)</option> <option value="REJECTED"> Rejected (Ditolak)</option> </select> </div> </div> <!-- WMS Precision Lot Allocation & 40FT Lock Bar --> <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 p-3 rounded-xl bg-blue-50/60 border border-blue-200/70"> <div> <label class="block text-[11px] font-bold uppercase text-blue-800 mb-1">Standar Ukuran Kontainer</label> <div class="px-2.5 py-1.5 rounded-lg bg-[#FBF9F5] border border-blue-200 font-mono text-[11px] font-bold text-slate-800 flex items-center justify-between"> <span>40FT (2 TEU)</span> <span class="text-[11px] text-emerald-600"> Tier 1–3</span> </div> </div> <div> <label class="block text-[11px] font-bold uppercase text-blue-800 mb-1">Target Alamat Lot WMS</label> <select id="inb-f-slot-select" class="w-full px-2.5 py-1.5 rounded-lg border border-blue-200 bg-[#FBF9F5] font-mono text-[11px] font-bold text-slate-900"> <option value="AUTO"> Auto-Assign WMS (Blok A / B)</option> </select> </div> <div class="flex flex-col justify-center"> <label class="flex items-start gap-2 text-[11px] font-semibold text-slate-700 cursor-pointer select-none"> <input type="checkbox" id="inb-f-place-now" class="mt-0.5 rounded border-blue-300 text-blue-600 focus:ring-0"> <span>Langsung tempatkan di Lot 3D (Update Yard seketika)</span> </label> <span class="text-[11px] text-slate-500 mt-0.5 pl-5">Bongkar dermaga otomatis memakai <b>INTERNAL_YARD</b></span> </div> </div> </div> <!-- Collapsible Pre-Save Preview Box (Light Enterprise) --> <div id="inbound-pre-save-preview" class="hidden bg-[#EFE9DE] text-[#1F1D1A] rounded-md p-4 border border-[#C9BFA9] space-y-2.5"> <div class="flex items-center justify-between border-b border-[#DDD5C5] pb-2"> <span class="text-[11px] font-mono font-semibold uppercase text-[#1B4D63]">Preview Data Registrasi (Tahap 0)</span> <button type="button" onclick="toggleInboundPreview(false)" class="text-[#756C5F] hover:text-[#1F1D1A] text-xs font-semibold">Tutup</button> </div> <div id="inbound-pre-save-preview-body" class="grid grid-cols-2 md:grid-cols-4 gap-2 text-xs"></div> </div> </div> </div> <!-- RIGHT COLUMN (4/12): LIVE DIGITAL MANIFEST PASS & ACTIONS (CARBON LIGHT) --> <div class="lg:col-span-4 bg-[#FBF9F5] text-[#1F1D1A] rounded-md border border-[#DDD5C5] p-5 space-y-4 sticky top-20"> <div class="flex items-center justify-between border-b border-[#DDD5C5] pb-3"> <div> <span class="text-[11px] font-mono font-semibold uppercase tracking-widest text-[#1B4D63]">Digital Manifest Pass</span> <h3 id="live-tkt-container" class="text-base font-mono font-bold text-[#1F1D1A] mt-0.5">MSKU-907032-3</h3> </div> <span class="px-2 py-0.5 rounded bg-[#FFF1F1] border border-[#FFB3B8] text-[#A2191F] font-mono text-[11px] font-semibold"> E-SEAL LOCKED
                        </span> </div> <!-- Route Strip --> <div class="bg-[#F4EFE6] border border-[#DDD5C5] rounded p-3 flex items-center justify-between gap-2 text-xs"> <div class="min-w-0"> <span class="text-[11px] uppercase text-[#756C5F] font-semibold block">Origin Port</span> <span id="live-tkt-origin" class="font-semibold text-[#1F1D1A] truncate block">Singapore (SGSIN)</span> </div> <i data-lucide="arrow-right" class="w-4 h-4 text-[#1B4D63] shrink-0"></i> <div class="text-right min-w-0"> <span class="text-[11px] uppercase text-[#756C5F] font-semibold block">Destination</span> <span class="font-semibold text-[#1B4D63] truncate block">Dermaga PLB</span> </div> </div> <!-- Key Metadata List --> <div class="space-y-2 text-xs font-mono"> <div class="flex justify-between py-1 border-b border-[#DDD5C5]"> <span class="text-[#544D44] font-sans">Kapal / Voyage</span> <span id="live-tkt-vessel" class="text-[#1F1D1A] font-semibold text-right truncate max-w-[180px]">MV Meratus Singapore</span> </div> <div class="flex justify-between py-1 border-b border-[#DDD5C5]"> <span class="text-[#544D44] font-sans">Importir</span> <span id="live-tkt-importer" class="text-[#1F1D1A] font-semibold font-sans text-right truncate max-w-[180px]">PT Kalbe Farma Tbk</span> </div> <div class="flex justify-between py-1 border-b border-[#DDD5C5]"> <span class="text-[#544D44] font-sans">Dokumen BC 2.3</span> <span id="live-tkt-bcdoc" class="text-[#1B4D63] font-semibold">000512/BC23/2026</span> </div> <div class="flex justify-between py-1 border-b border-[#DDD5C5]"> <span class="text-[#544D44] font-sans">Berat (Decl / Act)</span> <span id="live-tkt-weight" class="text-[#198038] font-semibold">18.500 / 18.560 KG</span> </div> <div class="flex justify-between py-1"> <span class="text-[#544D44] font-sans">E-Seal &amp; Truk</span> <span id="live-tkt-seal-truck" class="text-[#8E6A00] font-semibold">ESL-IN-0101 · B 9102 KLF</span> </div> </div> <div class="pt-2 border-t border-[#DDD5C5] space-y-2.5"> <label class="flex items-center gap-2 text-[11px] text-[#393939] cursor-pointer select-none"> <input type="checkbox" id="inb-f-strict-erp" class="rounded accent-[#1B4D63]"> <span>Uji Blokir ERP Tahap 5 (Wajib Lunas sebelum Gate-Out)</span> </label> <label class="flex items-center gap-2 text-[11px] text-[#393939] cursor-pointer select-none"> <input type="checkbox" id="inb-f-allow-overwrite" onchange="checkInboundDuplicateLive()" class="rounded accent-[#1B4D63]"> <span>Perbarui &amp; reset jika nomor kontainer sudah ada</span> </label> <button type="submit" class="w-full py-2.5 px-4 rounded bg-[#1B4D63] hover:bg-[#143B4D] text-white text-xs font-semibold tracking-wide transition inline-flex items-center justify-center gap-2"> <i data-lucide="play" class="w-3.5 h-3.5"></i> <span>Simpan &amp; Mulai Simulasi 3D →</span> </button> <div class="grid grid-cols-2 gap-2"> <button type="button" onclick="toggleInboundPreview(true)" class="py-2 px-3 rounded bg-[#F4EFE6] hover:bg-[#E0E0E0] text-[#1F1D1A] border border-[#DDD5C5] text-[11px] font-semibold transition inline-flex items-center justify-center gap-1.5"> <i data-lucide="eye" class="w-3.5 h-3.5"></i> <span>Preview</span> </button> <button type="button" onclick="submitNewInboundForm(false)" class="py-2 px-3 rounded bg-[#F4EFE6] hover:bg-[#E0E0E0] text-[#1F1D1A] border border-[#DDD5C5] text-[11px] font-semibold transition inline-flex items-center justify-center gap-1.5"> <i data-lucide="database" class="w-3.5 h-3.5 text-[#1B4D63]"></i> <span>Simpan Saja</span> </button> </div> </div> </div> </form> </div> <!-- =================================================================
             FLOW 2: OUTBOUND CONTAINER REGISTRATION (MASTER-DETAIL LAYOUT)
             ================================================================= --> <div id="form-card-outbound" class="hidden"> <form id="form-sim-outbound" onsubmit="event.preventDefault(); submitNewOutboundForm(true);" class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start"> <!-- LEFT COLUMN (8/12): CATEGORIZED OUTBOUND FORM --> <div class="lg:col-span-8 bg-[#FBF9F5] border border-[#DDD5C5] rounded-md overflow-hidden"> <div class="px-5 py-3.5 border-b border-[#DDD5C5] flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 bg-[#F4EFE6]"> <div> <div class="flex items-center gap-2"> <span class="text-[11px] font-mono font-semibold uppercase tracking-wider px-2 py-0.5 rounded bg-[#DEFBE6] text-[#0E6027] border border-[#A7F0BA]">PEB BC 3.0 · OUTBOUND</span> <h2 class="text-sm font-semibold text-[#1F1D1A]">Pendaftaran Manifes Kontainer Ekspor (Single Entry Point)</h2> </div> <p class="text-[11px] text-[#544D44] mt-0.5">Simulasikan alur ekspor terpandu dari Gate-In → Yard Blok C → NPE CEISA → Segel Bea Cukai → Muat Kapal STS-02.</p> </div> <button type="button" onclick="fillSampleOutboundForm()" class="px-3 py-1.5 rounded bg-[#FBF9F5] hover:bg-[#F4EFE6] text-[#1F1D1A] border border-[#C6C6C6] text-xs font-semibold transition flex items-center gap-1.5 shrink-0"> <i data-lucide="sparkles" class="w-3.5 h-3.5 text-[#198038]"></i> <span>Isi Data Contoh</span> </button> </div> <div class="p-6 space-y-6"> <!-- SECTION 0: PROFIL KONDISI KARGO EKSPOR (NORMAL VS DITOLAK / BERMASALAH) --> <div class="space-y-2.5 bg-[#F4EFE6] border border-[#DDD5C5] rounded-md p-4"> <div class="flex flex-wrap items-center justify-between gap-2"> <div class="flex items-center gap-2"> <span class="w-5 h-5 rounded bg-[#198038] text-white font-mono text-[11px] font-bold flex items-center justify-center">00</span> <h3 class="text-xs font-semibold uppercase tracking-wider text-[#1F1D1A]">Pilih Kondisi Kargo Ekspor (Normal vs Ditolak / Bermasalah)</h3> </div> <span id="out-preset-active-badge" class="px-2 py-0.5 rounded bg-[#DEFBE6] text-[#0E6027] border border-[#A7F0BA] font-mono text-[11px] font-semibold">NORMAL · NPE LANCAR</span> </div> <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-2 text-left"> <button type="button" id="btn-out-preset-NORMAL" onclick="applyOutboundConditionPreset('NORMAL')" class="p-2.5 rounded border-2 border-[#1B4D63] bg-[#FBF9F5] text-left transition"> <div class="text-[11px] font-mono font-bold text-[#198038] uppercase">Normal</div> <div class="text-[11px] font-semibold text-[#1F1D1A] mt-0.5">Ekspor NPE Lancar</div> <div class="text-[11px] text-[#544D44] mt-0.5">Blok C → NPE → STS-02</div> </button> <button type="button" id="btn-out-preset-WEIGHT_OVER_5" onclick="applyOutboundConditionPreset('WEIGHT_OVER_5')" class="p-2.5 rounded border border-[#DDD5C5] bg-[#FBF9F5] hover:border-[#DA1E28] text-left transition"> <div class="text-[11px] font-mono font-bold text-[#DA1E28] uppercase">Ditolak T1</div> <div class="text-[11px] font-semibold text-[#1F1D1A] mt-0.5">Berat Melenceng &gt;5%</div> <div class="text-[11px] text-[#544D44] mt-0.5">Tolak Blok C → Karantina B</div> </button> <button type="button" id="btn-out-preset-PEB_HOLD" onclick="applyOutboundConditionPreset('PEB_HOLD')" class="p-2.5 rounded border border-[#DDD5C5] bg-[#FBF9F5] hover:border-[#B28600] text-left transition"> <div class="text-[11px] font-mono font-bold text-[#B28600] uppercase">Hold T3</div> <div class="text-[11px] font-semibold text-[#1F1D1A] mt-0.5">PEB 3.0 Hold / Merah</div> <div class="text-[11px] text-[#544D44] mt-0.5">NPE Tertahan · Blok Muat</div> </button> <button type="button" id="btn-out-preset-ESEAL_TAMPER" onclick="applyOutboundConditionPreset('ESEAL_TAMPER')" class="p-2.5 rounded border border-[#DDD5C5] bg-[#FBF9F5] hover:border-[#DA1E28] text-left transition"> <div class="text-[11px] font-mono font-bold text-[#DA1E28] uppercase">Insiden T4</div> <div class="text-[11px] font-semibold text-[#1F1D1A] mt-0.5">Sabotase E-Seal</div> <div class="text-[11px] text-[#544D44] mt-0.5">Kabel Putus · Blok STS-02</div> </button> </div> <div id="out-preset-prediction" class="px-3 py-2 rounded bg-[#FBF9F5] border border-[#DDD5C5] text-[11px] text-[#393939] flex items-center justify-between gap-2"> <span><b>Prediksi Alur:</b> Kargo ekspor lolos scan (+0.1%), masuk Blok C, terbit NPE, disegel BC, lalu dimuat STS-02.</span> <span class="font-mono text-[11px] font-semibold text-[#198038] shrink-0">HIJAU</span> </div> </div> <!-- SECTION 1: IDENTITAS KONTAINER & PELAYARAN EKSPOR --> <div class="space-y-3.5"> <div class="flex items-center gap-2 border-b border-slate-100 pb-2"> <span class="w-5 h-5 rounded-md bg-[#1B4D63] text-[#FBF9F5] font-mono text-[11px] font-bold flex items-center justify-center">01</span> <h3 class="text-xs font-bold uppercase tracking-wider text-slate-700">Identitas Kontainer &amp; Kapal Tujuan</h3> </div> <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5"> <div> <label class="block text-[11px] font-semibold text-[#544D44] mb-1">Nomor Kontainer Ekspor *</label> <input type="text" id="out-f-container" required oninput="checkOutboundIsoLive()" placeholder="EVRU-772190-5" value="EVRU-772190-5" class="w-full px-3 py-2 rounded border border-[#C6C6C6] bg-[#FBF9F5] font-mono text-xs font-semibold text-[#1F1D1A] uppercase focus:outline-none focus:border-[#1B4D63]"> <div id="out-iso-status-row" class="mt-1 flex items-center justify-between gap-1 text-[11px] font-mono"> <span id="out-iso-badge" class="text-[#198038] font-semibold">ISO 6346 Valid</span> <button type="button" id="out-iso-fix-btn" onclick="applyIsoFixToInput('out-f-container')" class="hidden text-[#1B4D63] hover:underline font-semibold">Perbaiki Digit</button> </div> </div> <div> <label class="block text-[11px] font-semibold text-slate-600 mb-1">Pelayaran (Shipping Line) *</label> <select id="out-f-carrier" class="w-full px-3 py-2 rounded-lg border border-slate-200 bg-slate-50/50 focus:bg-[#FBF9F5] text-xs font-semibold text-slate-900 focus:outline-none focus:border-emerald-600"> <option value="EVERGREEN">EVERGREEN</option> <option value="MAERSK">MAERSK</option> <option value="ONE">ONE (Ocean Network Express)</option> <option value="CMA CGM">CMA CGM</option> <option value="HAPAG-LLOYD">HAPAG-LLOYD</option> </select> </div> <div> <label class="block text-[11px] font-semibold text-slate-600 mb-1">Nama Kapal Ekspor *</label> <input type="text" id="out-f-vessel" required placeholder="MV Evergreen Glory" value="MV Evergreen Glory" class="w-full px-3 py-2 rounded-lg border border-slate-200 bg-slate-50/50 focus:bg-[#FBF9F5] text-xs font-medium text-slate-900 focus:outline-none focus:border-emerald-600"> </div> </div> </div> <!-- SECTION 2: EKSPORTIR & KOMODITAS --> <div class="space-y-3.5"> <div class="flex items-center gap-2 border-b border-slate-100 pb-2"> <span class="w-5 h-5 rounded-md bg-[#1B4D63] text-[#FBF9F5] font-mono text-[11px] font-bold flex items-center justify-center">02</span> <h3 class="text-xs font-bold uppercase tracking-wider text-slate-700">Eksportir, Dokumen PEB &amp; Spesifikasi Muatan</h3> </div> <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5"> <div> <label class="block text-[11px] font-semibold text-slate-600 mb-1">Perusahaan Eksportir *</label> <input type="text" id="out-f-exporter" required placeholder="PT Kalbe Farma Internasional" value="PT Kalbe Farma Internasional" class="w-full px-3 py-2 rounded-lg border border-slate-200 bg-slate-50/50 focus:bg-[#FBF9F5] text-xs font-medium text-slate-900 focus:outline-none focus:border-emerald-600"> </div> <div> <label class="block text-[11px] font-semibold text-slate-600 mb-1">NPWP Eksportir</label> <input type="text" id="out-f-npwp" placeholder="02.456.789.1-014.000" value="02.456.789.1-014.000" class="w-full px-3 py-2 rounded-lg border border-slate-200 bg-slate-50/50 focus:bg-[#FBF9F5] font-mono text-xs text-slate-700 focus:outline-none focus:border-emerald-600"> </div> <div> <label class="block text-[11px] font-semibold text-slate-600 mb-1">Pelabuhan Tujuan *</label> <input type="text" id="out-f-dest" required placeholder="Port of Singapore (SGSIN)" value="Port of Singapore (SGSIN)" class="w-full px-3 py-2 rounded-lg border border-slate-200 bg-slate-50/50 focus:bg-[#FBF9F5] text-xs font-medium text-slate-900 focus:outline-none focus:border-emerald-600"> </div> <div> <label class="block text-[11px] font-semibold text-slate-600 mb-1">Komoditas Ekspor *</label> <input type="text" id="out-f-commodity" required placeholder="Produk Farmasi & Alat Kesehatan Steril" value="Produk Farmasi & Alat Kesehatan Steril" class="w-full px-3 py-2 rounded-lg border border-slate-200 bg-slate-50/50 focus:bg-[#FBF9F5] text-xs font-medium text-slate-900 focus:outline-none focus:border-emerald-600"> </div> <div> <label class="block text-[11px] font-semibold text-slate-600 mb-1">Pos Tarif (HS Code) *</label> <input type="text" id="out-f-hs" required placeholder="3004.50.00" value="3004.50.00" class="w-full px-3 py-2 rounded-lg border border-slate-200 bg-slate-50/50 focus:bg-[#FBF9F5] font-mono text-xs font-medium text-slate-900 focus:outline-none focus:border-emerald-600"> </div> <div> <label class="block text-[11px] font-semibold text-slate-600 mb-1">Nomor PEB (BC 3.0) *</label> <input type="text" id="out-f-peb" required placeholder="PEB-20261112-001" value="PEB-20261112-001" class="w-full px-3 py-2 rounded-lg border border-slate-200 bg-slate-50/50 focus:bg-[#FBF9F5] font-mono text-xs font-medium text-slate-900 focus:outline-none focus:border-emerald-600"> </div> </div> </div> <!-- SECTION 3: TIMBANGAN & ARMADA --> <div class="space-y-3.5"> <div class="flex items-center gap-2 border-b border-slate-100 pb-2"> <span class="w-5 h-5 rounded-md bg-[#1B4D63] text-[#FBF9F5] font-mono text-[11px] font-bold flex items-center justify-center">03</span> <h3 class="text-xs font-bold uppercase tracking-wider text-slate-700">Berat Timbangan, IoT E-Seal &amp; Truk Pengangkut</h3> </div> <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5"> <div> <label class="block text-[11px] font-semibold text-slate-600 mb-1">Berat Deklarasi (KG) *</label> <input type="number" id="out-f-decl-kg" required value="21000" class="w-full px-3 py-2 rounded-lg border border-slate-200 bg-slate-50/50 focus:bg-[#FBF9F5] font-mono text-xs font-bold text-slate-900 focus:outline-none focus:border-emerald-600"> </div> <div> <label class="block text-[11px] font-semibold text-slate-600 mb-1">Berat Aktual (KG) *</label> <input type="number" id="out-f-act-kg" required value="21020" class="w-full px-3 py-2 rounded-lg border border-slate-200 bg-slate-50/50 focus:bg-[#FBF9F5] font-mono text-xs font-bold text-slate-900 focus:outline-none focus:border-emerald-600"> </div> <div> <label class="block text-[11px] font-semibold text-slate-600 mb-1">Nilai FOB (USD)</label> <input type="number" id="out-f-fob" value="145000" class="w-full px-3 py-2 rounded-lg border border-slate-200 bg-slate-50/50 focus:bg-[#FBF9F5] font-mono text-xs text-slate-900 focus:outline-none focus:border-emerald-600"> </div> <div> <div class="flex items-center justify-between mb-1"> <label class="block text-[11px] font-semibold text-slate-600">ID Perangkat E-Seal *</label> <span class="px-1.5 py-0.5 rounded bg-amber-100 text-amber-800 font-mono text-[11px] font-bold"> UNSEALED</span> </div> <input type="text" id="out-f-eseal" required placeholder="SSCC-OUT-101" value="SSCC-OUT-101" class="w-full px-3 py-2 rounded-lg border border-slate-200 bg-slate-50/50 focus:bg-[#FBF9F5] font-mono text-xs font-bold text-emerald-700 focus:outline-none focus:border-emerald-600"> </div> <div> <div class="flex items-center justify-between mb-1"> <label class="block text-[11px] font-semibold text-slate-600">Truk Eksternal (TMS) *</label> <span class="text-[11px] font-mono text-emerald-700 font-bold">Gate-In</span> </div> <select id="out-f-truck-select" onchange="onSelectOutboundTmsTruck(this.value)" class="w-full px-2.5 py-2 rounded-lg border border-slate-200 bg-slate-50/50 focus:bg-[#FBF9F5] font-mono text-[11px] font-bold text-slate-900 focus:outline-none focus:border-emerald-600"> <option value="AUTO"> Auto-Assign TMS (Available)</option> </select> <input type="hidden" id="out-f-truck" value="B 9442 KJT"> </div> <div> <label class="block text-[11px] font-semibold text-slate-600 mb-1">Pengemudi Truk</label> <input type="text" id="out-f-driver" placeholder="Surya Darma (DRV-102)" value="Surya Darma (DRV-102)" class="w-full px-3 py-2 rounded-lg border border-slate-200 bg-slate-50/50 focus:bg-[#FBF9F5] text-xs text-slate-800 focus:outline-none focus:border-emerald-600"> </div> </div> <!-- WMS Precision Lot Allocation Blok C & 40FT Lock Bar --> <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 p-3 rounded-xl bg-emerald-50/60 border border-emerald-200/70"> <div> <label class="block text-[11px] font-bold uppercase text-emerald-800 mb-1">Standar Ukuran &amp; Segel Awal</label> <div class="px-2.5 py-1.5 rounded-lg bg-[#FBF9F5] border border-emerald-200 font-mono text-[11px] font-bold text-slate-800 flex items-center justify-between"> <span>40FT (2 TEU)</span> <span class="text-[11px] text-amber-700"> Gembok Biasa</span> </div> </div> <div> <label class="block text-[11px] font-bold uppercase text-emerald-800 mb-1">Target Alamat Lot Blok C</label> <select id="out-f-slot-select" class="w-full px-2.5 py-1.5 rounded-lg border border-emerald-200 bg-[#FBF9F5] font-mono text-[11px] font-bold text-slate-900"> <option value="AUTO"> Auto-Assign WMS (Blok C)</option> </select> </div> <div class="flex flex-col justify-center"> <label class="flex items-start gap-2 text-[11px] font-semibold text-slate-700 cursor-pointer select-none"> <input type="checkbox" id="out-f-place-now" class="mt-0.5 rounded border-emerald-300 text-emerald-600 focus:ring-0"> <span>Langsung tempatkan di Lot 3D Blok C</span> </label> <span class="text-[11px] text-slate-500 mt-0.5 pl-5">Muat ke kapal otomatis memakai <b>INTERNAL_YARD</b></span> </div> </div> </div> </div> </div> <!-- RIGHT COLUMN (4/12): OUTBOUND SUMMARY & ACTIONS (CARBON LIGHT) --> <div class="lg:col-span-4 bg-[#FBF9F5] text-[#1F1D1A] rounded-md border border-[#DDD5C5] p-5 space-y-4 sticky top-20"> <div class="flex items-center justify-between border-b border-[#DDD5C5] pb-3"> <div> <span class="text-[11px] font-mono font-semibold uppercase tracking-widest text-[#198038]">Export Booking Pass</span> <h3 class="text-base font-semibold text-[#1F1D1A] mt-0.5">Alur 5 Tahap Outbound</h3> </div> <span class="px-2 py-0.5 rounded bg-[#DEFBE6] border border-[#A7F0BA] text-[#0E6027] font-mono text-[11px] font-semibold"> PEB BC 3.0
                        </span> </div> <div class="space-y-2 text-xs text-[#393939]"> <div class="flex items-center gap-2.5 p-2 rounded bg-[#F4EFE6] border border-[#DDD5C5]"> <span class="w-5 h-5 rounded bg-[#FBF9F5] border border-[#C6C6C6] text-[#1F1D1A] font-mono text-[11px] font-semibold flex items-center justify-center shrink-0">1</span> <span>Verifikasi Manifes &amp; Gate-In Scanner</span> </div> <div class="flex items-center gap-2.5 p-2 rounded bg-[#F4EFE6] border border-[#DDD5C5]"> <span class="w-5 h-5 rounded bg-[#FBF9F5] border border-[#C6C6C6] text-[#1F1D1A] font-mono text-[11px] font-semibold flex items-center justify-center shrink-0">2</span> <span>Stacking di Lapangan Penampungan (Blok C)</span> </div> <div class="flex items-center gap-2.5 p-2 rounded bg-[#F4EFE6] border border-[#DDD5C5]"> <span class="w-5 h-5 rounded bg-[#FBF9F5] border border-[#C6C6C6] text-[#1F1D1A] font-mono text-[11px] font-semibold flex items-center justify-center shrink-0">3</span> <span>Pemeriksaan &amp; Penyegelan Bea Cukai (NPE)</span> </div> <div class="flex items-center gap-2.5 p-2 rounded bg-[#F4EFE6] border border-[#DDD5C5]"> <span class="w-5 h-5 rounded bg-[#FBF9F5] border border-[#C6C6C6] text-[#1F1D1A] font-mono text-[11px] font-semibold flex items-center justify-center shrink-0">4</span> <span>Validasi Slot Palka &amp; Muat ke Kapal (STS 02)</span> </div> </div> <div class="pt-2 border-t border-[#DDD5C5] space-y-2"> <button type="submit" class="w-full py-2.5 px-4 rounded bg-[#198038] hover:bg-[#0E6027] text-white text-xs font-semibold tracking-wide transition inline-flex items-center justify-center gap-2"> <i data-lucide="play" class="w-3.5 h-3.5"></i> <span>Simpan &amp; Mulai Simulasi Outbound →</span> </button> <button type="button" onclick="submitNewOutboundForm(false)" class="w-full py-2 px-3 rounded bg-[#F4EFE6] hover:bg-[#E0E0E0] text-[#1F1D1A] border border-[#DDD5C5] text-[11px] font-semibold transition inline-flex items-center justify-center gap-1.5"> <i data-lucide="database" class="w-3.5 h-3.5 text-[#198038]"></i> <span>Simpan ke Antrean Database Saja</span> </button> </div> </div> </form> </div> <!-- =================================================================
             FLOW 3: MASTER DATABASE ARMADA TRUK TMS (INTERNAL_YARD & EXTERNAL_TMS)
             ================================================================= --> <div id="form-card-trucks" class="hidden space-y-5"> <!-- TMS KPI Strip --> <div class="grid grid-cols-2 lg:grid-cols-4 gap-4"> <div class="bg-[#FBF9F5] border border-slate-200/90 rounded-2xl p-4 shadow-2xs"> <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Armada TMS</span> <div id="tms-kpi-total" class="text-2xl font-black text-slate-900 font-mono mt-1">8</div> <span class="text-[11px] text-slate-500">Tabel <code class="text-blue-600">tms_trucks</code></span> </div> <div class="bg-[#FBF9F5] border border-blue-200/80 rounded-2xl p-4 shadow-2xs"> <span class="text-[11px] font-bold uppercase tracking-wider text-blue-600">Internal Yard (Siap)</span> <div id="tms-kpi-internal" class="text-2xl font-black text-blue-700 font-mono mt-1">4 / 4</div> <span class="text-[11px] text-slate-500">Dermaga STS ↔ Yard</span> </div> <div class="bg-[#FBF9F5] border border-emerald-200/80 rounded-2xl p-4 shadow-2xs"> <span class="text-[11px] font-bold uppercase tracking-wider text-emerald-600">Eksternal TMS (Siap)</span> <div id="tms-kpi-external" class="text-2xl font-black text-emerald-700 font-mono mt-1">4 / 4</div> <span class="text-[11px] text-slate-500">Gate-In Ekspor &amp; Gate-Out Impor</span> </div> <div class="bg-[#FBF9F5] border border-amber-200/80 rounded-2xl p-4 shadow-2xs"> <span class="text-[11px] font-bold uppercase tracking-wider text-amber-600">Sedang Bertugas</span> <div id="tms-kpi-busy" class="text-2xl font-black text-amber-700 font-mono mt-1">0</div> <span class="text-[11px] text-slate-500">ASSIGNED / ON_TRIP</span> </div> </div> <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start"> <!-- Form Tambah Armada Baru (Wrapped in div.bg-[#FBF9F5] for consistent dark-mode card styling) --> <div class="lg:col-span-4 bg-[#FBF9F5] border border-slate-200/90 rounded-2xl shadow-2xs p-5"> <form id="form-new-tms-truck" onsubmit="event.preventDefault(); submitNewTmsTruck();" class="space-y-3.5"> <div class="border-b border-slate-100 pb-2.5"> <span class="text-[11px] font-mono font-bold uppercase px-2 py-0.5 rounded bg-amber-50 text-amber-700 border border-amber-200">TMS FLEET REGISTRY</span> <h3 class="text-sm font-bold text-slate-900 mt-1">Tambah Armada Truk Baru</h3> <p class="text-[11px] text-slate-500">Truk yang ditambahkan langsung tersedia di dropdown penugasan simulasi.</p> </div> <div> <label class="block text-[11px] font-semibold text-slate-600 mb-1">Kategori Peran Truk *</label> <select id="trk-f-category" class="w-full px-3 py-2 rounded-lg border border-slate-200 bg-slate-50/50 focus:bg-[#FBF9F5] text-xs font-semibold text-slate-900"> <option value="EXTERNAL_TMS"> EXTERNAL_TMS (Gate-In Ekspor / Gate-Out Impor)</option> <option value="INTERNAL_YARD"> INTERNAL_YARD (Head Truck Dermaga ↔ Yard)</option> </select> </div> <div> <label class="block text-[11px] font-semibold text-slate-600 mb-1">Plat Nomor / Kode Unit *</label> <input type="text" id="trk-f-plate" required placeholder="Misal: B 9912 PLB atau YT-05 PLB" class="w-full px-3 py-2 rounded-lg border border-slate-200 bg-slate-50/50 focus:bg-[#FBF9F5] font-mono text-xs font-bold uppercase text-slate-900"> </div> <div> <label class="block text-[11px] font-semibold text-slate-600 mb-1">Nama Pengemudi *</label> <input type="text" id="trk-f-driver" required placeholder="Misal: Eko Prasetyo (DRV-105)" class="w-full px-3 py-2 rounded-lg border border-slate-200 bg-slate-50/50 focus:bg-[#FBF9F5] text-xs text-slate-900"> </div> <div> <label class="block text-[11px] font-semibold text-slate-600 mb-1">Perusahaan / Operator</label> <input type="text" id="trk-f-company" placeholder="PT Mitra Logistik TMS" class="w-full px-3 py-2 rounded-lg border border-slate-200 bg-slate-50/50 focus:bg-[#FBF9F5] text-xs text-slate-900"> </div> <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-amber-600 hover:bg-amber-500 text-white text-xs font-bold transition flex items-center justify-center gap-2 shadow-sm"> <i class="fa-solid fa-plus text-[11px]"></i> <span>Simpan Armada ke MySQL</span> </button> </form> </div> <!-- Tabel Master Armada Truk TMS --> <div class="lg:col-span-8 bg-[#FBF9F5] border border-slate-200/90 rounded-2xl shadow-2xs overflow-hidden"> <div class="px-5 py-3.5 border-b border-slate-100 flex items-center justify-between bg-slate-50/40"> <div> <h3 class="text-xs font-bold uppercase tracking-wider text-slate-800">Daftar Armada Truk TMS (Live MySQL)</h3> <p class="text-[11px] text-slate-500">Status diperbarui otomatis oleh API saat penugasan bongkar, gate-in, muat kapal, &amp; gate-out.</p> </div> <span id="tms-table-count" class="px-2.5 py-0.5 rounded-md text-[11px] font-mono font-bold bg-slate-100 text-slate-700">8 Unit</span> </div> <div class="overflow-x-auto"> <table class="w-full text-left text-xs"> <thead> <tr class="text-[11px] font-bold uppercase tracking-wider text-slate-400 border-b border-slate-100 bg-slate-50/30"> <th class="py-2.5 px-4">ID &amp; Plat</th> <th class="py-2.5 px-3">Kategori &amp; Supir</th> <th class="py-2.5 px-3">Status &amp; Tugas Aktif</th> <th class="py-2.5 px-3">Trip</th> <th class="py-2.5 px-4 text-right">Aksi</th> </tr> </thead> <tbody id="tms-trucks-tbody" class="divide-y divide-slate-100"></tbody> </table> </div> </div> </div> </div> <!-- =================================================================
             3. ENTERPRISE DATABASE QUEUE TABLES (CLEAN, SPACIOUS LAYOUT)
             ================================================================= --> <div class="grid grid-cols-1 lg:grid-cols-2 gap-6"> <!-- Inbound Queue Card --> <div class="bg-[#FBF9F5] border border-slate-200/90 rounded-2xl shadow-2xs overflow-hidden"> <div class="px-5 py-3.5 border-b border-slate-100 flex items-center justify-between bg-slate-50/40"> <div class="flex items-center gap-2.5"> <span class="w-2 h-2 rounded-full bg-blue-600"></span> <h3 class="text-xs font-bold uppercase tracking-wider text-slate-800">Daftar Kontainer Inbound Terdaftar</h3> </div> <span id="input-page-inbound-count" class="px-2.5 py-0.5 rounded-md text-[11px] font-mono font-bold bg-blue-50 text-blue-700 border border-blue-200/70">0 Kontainer</span> </div> <div class="overflow-x-auto"> <table class="w-full text-left text-xs"> <thead> <tr class="text-[11px] font-bold uppercase tracking-wider text-slate-400 border-b border-slate-100 bg-slate-50/30"> <th class="py-2.5 px-4">Kontainer &amp; Kapal</th> <th class="py-2.5 px-3">Importir &amp; Komoditas</th> <th class="py-2.5 px-3">Berat &amp; Truk</th> <th class="py-2.5 px-4 text-right">Simulasi</th> </tr> </thead> <tbody id="input-page-inbound-tbody" class="divide-y divide-slate-100"> <tr> <td colspan="4" class="py-8 text-center text-slate-400 text-xs"> Belum ada kontainer Inbound terdaftar.
                                </td> </tr> </tbody> </table> </div> </div> <!-- Outbound Queue Card --> <div class="bg-[#FBF9F5] border border-slate-200/90 rounded-2xl shadow-2xs overflow-hidden"> <div class="px-5 py-3.5 border-b border-slate-100 flex items-center justify-between bg-slate-50/40"> <div class="flex items-center gap-2.5"> <span class="w-2 h-2 rounded-full bg-emerald-600"></span> <h3 class="text-xs font-bold uppercase tracking-wider text-slate-800">Daftar Kontainer Outbound Terdaftar</h3> </div> <span id="input-page-outbound-count" class="px-2.5 py-0.5 rounded-md text-[11px] font-mono font-bold bg-emerald-50 text-emerald-700 border border-emerald-200/70">0 Kontainer</span> </div> <div class="overflow-x-auto"> <table class="w-full text-left text-xs"> <thead> <tr class="text-[11px] font-bold uppercase tracking-wider text-slate-400 border-b border-slate-100 bg-slate-50/30"> <th class="py-2.5 px-4">Kontainer &amp; Carrier</th> <th class="py-2.5 px-3">Eksportir &amp; Komoditas</th> <th class="py-2.5 px-3">Berat &amp; Truk</th> <th class="py-2.5 px-4 text-right">Simulasi</th> </tr> </thead> <tbody id="input-page-outbound-tbody" class="divide-y divide-slate-100"> <tr> <td colspan="4" class="py-8 text-center text-slate-400 text-xs"> Belum ada kontainer Outbound terdaftar.
                                </td> </tr> </tbody> </table> </div> </div> </div> </div>
</div> <script> function switchInputSimTab(mode) {
        const cardIn = document.getElementById('form-card-inbound');
        const cardOut = document.getElementById('form-card-outbound');
        const cardTrk = document.getElementById('form-card-trucks');
        const btnIn = document.getElementById('btn-input-tab-inbound');
        const btnOut = document.getElementById('btn-input-tab-outbound');
        const btnTrk = document.getElementById('btn-input-tab-trucks');

        const activeBtnCls = 'px-3 py-1.5 rounded text-xs font-semibold transition flex items-center gap-1.5 bg-[#1B4D63] text-[#FBF9F5]';
        const inactiveBtnCls = 'px-3 py-1.5 rounded text-xs font-medium transition flex items-center gap-1.5 text-[#544D44] hover:text-[#1F1D1A]';

        [cardIn, cardOut, cardTrk].forEach(el => { if (el) el.classList.add('hidden'); });
        [btnIn, btnOut, btnTrk].forEach(el => { if (el) el.className = inactiveBtnCls; });

        if (mode === 'OUTBOUND') {
            if (cardOut) cardOut.classList.remove('hidden');
            if (btnOut) btnOut.className = activeBtnCls;
        } else if (mode === 'TRUCKS') {
            if (cardTrk) cardTrk.classList.remove('hidden');
            if (btnTrk) btnTrk.className = activeBtnCls;
            renderTmsTruckManagement();
        } else {
            if (cardIn) cardIn.classList.remove('hidden');
            if (btnIn) btnIn.className = activeBtnCls;
        }
    }

    function populateTmsAndWmsSelectors() {
        const db = window.INITIAL_DB_DATA || {};
        const trucks = db.tmsTrucks || [];
        const slots = db.yardSlots || [];
        const extTrucks = trucks.filter(t => t.truck_category === 'EXTERNAL_TMS');

        const fillTruckSelect = (selId, hiddenPlateId, driverId) => {
            const sel = document.getElementById(selId);
            if (!sel) return;
            const prev = sel.value || 'AUTO';
            const opts = ['<option value="AUTO"> Auto-Assign TMS (Truk Available)</option>'];
            extTrucks.forEach(t => {
                const isAvail = t.status === 'AVAILABLE';
                const tag = isAvail ? ' READY' : ` ${t.status}`;
                opts.push(`<option value="${t.truck_id}" ${!isAvail ? 'disabled' : ''}>${t.truck_id} • ${t.plate_no} (${tag})</option>`);
            });
            sel.innerHTML = opts.join('');
            if (Array.from(sel.options).some(o => o.value === prev && !o.disabled)) {
                sel.value = prev;
            }
            const firstAvail = extTrucks.find(t => t.status === 'AVAILABLE') || extTrucks[0];
            if (firstAvail && sel.value === 'AUTO') {
                const hp = document.getElementById(hiddenPlateId);
                const dr = document.getElementById(driverId);
                if (hp) hp.value = firstAvail.plate_no;
                if (dr) dr.value = firstAvail.driver_name;
            }
        };

        fillTruckSelect('inb-f-truck-select', 'inb-f-truck', 'inb-f-driver');
        fillTruckSelect('out-f-truck-select', 'out-f-truck', 'out-f-driver');

        // Build valid empty WMS slot options obeying gravity (Tier 1 empty, or Tier 2 over occupied Tier 1, etc.)
        const slotMap = new Map(slots.map(s => [s.slot_code, s]));
        const isGravityValid = (s) => {
            if (s.container_no && s.slot_status !== 'EMPTY') return false;
            if (Number(s.tier_no) === 1) return true;
            const below = slotMap.get(`${s.lot_code}-${Number(s.tier_no) - 1}`);
            return Boolean(below && below.container_no && below.slot_status !== 'EMPTY');
        };

        const fillSlotSelect = (selId, blocks, autoLabel) => {
            const sel = document.getElementById(selId);
            if (!sel) return;
            const prev = sel.value || 'AUTO';
            const validSlots = slots.filter(s => blocks.includes(s.block_name) && isGravityValid(s));
            const opts = [`<option value="AUTO">${autoLabel}</option>`];
            validSlots.forEach(s => {
                const tierTxt = Number(s.tier_no) > 1 ? ` (Tumpuk Tier ${s.tier_no})` : ' (Lantai Tier 1)';
                opts.push(`<option value="${s.slot_code}">Lot ${s.slot_code} • ${s.rtg_code}${tierTxt}</option>`);
            });
            sel.innerHTML = opts.join('');
            if (Array.from(sel.options).some(o => o.value === prev)) sel.value = prev;
        };

        fillSlotSelect('inb-f-slot-select', ['A', 'B'], ' Auto-Assign WMS (Blok A / B)');
        fillSlotSelect('out-f-slot-select', ['C'], ' Auto-Assign WMS (Blok C)');

        const tabBadge = document.getElementById('input-tab-truck-badge');
        if (tabBadge) tabBadge.innerText = trucks.length;
    }

    function onSelectInboundTmsTruck(truckId) {
        const db = window.INITIAL_DB_DATA || {};
        const t = (db.tmsTrucks || []).find(x => x.truck_id === truckId);
        if (t) {
            const hp = document.getElementById('inb-f-truck');
            const dr = document.getElementById('inb-f-driver');
            if (hp) hp.value = t.plate_no;
            if (dr) dr.value = t.driver_name;
        }
        updateLiveInboundTicket();
    }

    function onSelectOutboundTmsTruck(truckId) {
        const db = window.INITIAL_DB_DATA || {};
        const t = (db.tmsTrucks || []).find(x => x.truck_id === truckId);
        if (t) {
            const hp = document.getElementById('out-f-truck');
            const dr = document.getElementById('out-f-driver');
            if (hp) hp.value = t.plate_no;
            if (dr) dr.value = t.driver_name;
        }
    }

    function renderTmsTruckManagement() {
        const db = window.INITIAL_DB_DATA || {};
        const trucks = db.tmsTrucks || [];
        const intAll = trucks.filter(t => t.truck_category === 'INTERNAL_YARD');
        const extAll = trucks.filter(t => t.truck_category === 'EXTERNAL_TMS');
        const intReady = intAll.filter(t => t.status === 'AVAILABLE').length;
        const extReady = extAll.filter(t => t.status === 'AVAILABLE').length;
        const busy = trucks.filter(t => t.status === 'ASSIGNED' || t.status === 'ON_TRIP').length;

        const setTxt = (id, v) => { const el = document.getElementById(id); if (el) el.innerText = v; };
        setTxt('tms-kpi-total', trucks.length);
        setTxt('tms-kpi-internal', `${intReady} / ${intAll.length}`);
        setTxt('tms-kpi-external', `${extReady} / ${extAll.length}`);
        setTxt('tms-kpi-busy', busy);
        setTxt('tms-table-count', `${trucks.length} Unit`);

        const tbody = document.getElementById('tms-trucks-tbody');
        if (!tbody) return;
        tbody.innerHTML = trucks.map(t => {
            const isInt = t.truck_category === 'INTERNAL_YARD';
            const catBadge = isInt
                ? '<span class="px-1.5 py-0.5 rounded bg-blue-50 text-blue-700 border border-blue-200 font-mono text-[11px] font-bold">INTERNAL_YARD</span>' : '<span class="px-1.5 py-0.5 rounded bg-emerald-50 text-emerald-700 border border-emerald-200 font-mono text-[11px] font-bold">EXTERNAL_TMS</span>';
            let stCls = 'bg-emerald-100 text-emerald-800';
            if (t.status === 'ON_TRIP' || t.status === 'ASSIGNED') stCls = 'bg-amber-100 text-amber-800';
            if (t.status === 'MAINTENANCE') stCls = 'bg-rose-100 text-rose-800';
            const toggleTarget = (t.status === 'MAINTENANCE') ? 'AVAILABLE' : 'MAINTENANCE';
            const toggleLabel = (t.status === 'MAINTENANCE') ? 'Aktifkan' : 'Maintenance';
            return ` <tr class="hover:bg-slate-50/80 transition"> <td class="py-3 px-4 font-mono"> <div class="font-bold text-slate-900">${t.truck_id}</div> <div class="text-[11px] font-semibold text-blue-700">${t.plate_no}</div> </td> <td class="py-3 px-3"> <div class="mb-0.5">${catBadge}</div> <div class="text-[11px] font-semibold text-slate-800">${t.driver_name}</div> <div class="text-[11px] text-slate-400">${t.company_name || '-'}</div> </td> <td class="py-3 px-3"> <span class="px-2 py-0.5 rounded-full text-[11px] font-mono font-bold ${stCls}">${t.status}</span> <div class="text-[11px] text-slate-500 font-mono mt-1">${t.assigned_container_no ? `Box: <b>${t.assigned_container_no}</b> (${t.assigned_flow || ''})` : t.current_zone}</div> </td> <td class="py-3 px-3 font-mono font-bold text-slate-700">${t.total_trips || 0}×</td> <td class="py-3 px-4 text-right whitespace-nowrap"> <button type="button" onclick="toggleTmsTruckStatus('${t.truck_id}', '${toggleTarget}')" class="px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-[11px] font-semibold transition"> ${toggleLabel}
                        </button> </td> </tr> `;
        }).join('');
    }

    async function submitNewTmsTruck() {
        const plate = document.getElementById('trk-f-plate')?.value.trim().toUpperCase() || '';
        const driver = document.getElementById('trk-f-driver')?.value.trim() || '';
        const category = document.getElementById('trk-f-category')?.value || 'EXTERNAL_TMS';
        const company = document.getElementById('trk-f-company')?.value.trim() || '';
        if (!plate || !driver) {
            showInputToast(' Plat Nomor dan Nama Pengemudi wajib diisi.', 'warn');
            return;
        }
        try {
            const res = await fetch('api.php?action=create_truck', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ plate_no: plate, driver_name: driver, truck_category: category, company_name: company })
            });
            const json = await res.json();
            if (!json.success) {
                showInputToast(` ${json.message || 'Gagal menambah armada truk.'}`, 'error');
                return;
            }
            if (json.data) {
                app.onDatabaseUpdated(json.data);
                populateTmsAndWmsSelectors();
                renderTmsTruckManagement();
            }
            document.getElementById('trk-f-plate').value = '';
            document.getElementById('trk-f-driver').value = '';
            document.getElementById('trk-f-company').value = '';
            showInputToast(` Armada truk <b>${json.truck_id}</b> (${plate}) berhasil ditambahkan ke TMS (Status: AVAILABLE).`);
        } catch (e) {
            console.error(e);
        }
    }

    async function toggleTmsTruckStatus(truckId, newStatus) {
        try {
            const res = await fetch('api.php?action=update_truck_status', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ truck_id: truckId, status: newStatus })
            });
            const json = await res.json();
            if (!json.success) {
                showInputToast(` ${json.message || 'Gagal mengubah status truk.'}`, 'error');
                return;
            }
            if (json.data) {
                app.onDatabaseUpdated(json.data);
                populateTmsAndWmsSelectors();
                renderTmsTruckManagement();
            }
            showInputToast(` Status armada <b>${truckId}</b> diperbarui menjadi <b>${newStatus}</b>.`);
        } catch (e) {
            console.error(e);
        }
    }

    function updateLiveInboundTicket() {
        const p = getInboundFormPayload();
        const setTxt = (id, val) => { const el = document.getElementById(id); if (el) el.innerText = val || '-'; };
        setTxt('live-tkt-container', p.container_no);
        setTxt('live-tkt-origin', p.origin_port);
        setTxt('live-tkt-vessel', `${p.vessel_name} (${p.voyage_no})`);
        setTxt('live-tkt-importer', p.importer);
        setTxt('live-tkt-bcdoc', p.bc_document);
        setTxt('live-tkt-weight', `${Number(p.declared_weight_kg || 0).toLocaleString('id-ID')} / ${Number(p.actual_weight_kg || 0).toLocaleString('id-ID')} KG`);
        setTxt('live-tkt-seal-truck', `${p.eseal_id} • ${p.tms_truck_plate}`);
    }

    function showInputToast(msg, type = 'success') {
        const el = document.getElementById('input-sim-toast');
        if (!el) return;
        el.classList.remove('hidden');
        if (type === 'warn') {
            el.className = 'rounded-xl px-4 py-3 border text-xs font-semibold flex items-center justify-between gap-3 bg-amber-50 border-amber-200 text-amber-900';
        } else if (type === 'error') {
            el.className = 'rounded-xl px-4 py-3 border text-xs font-semibold flex items-center justify-between gap-3 bg-rose-50 border-rose-200 text-rose-900';
        } else {
            el.className = 'rounded-xl px-4 py-3 border text-xs font-semibold flex items-center justify-between gap-3 bg-emerald-50 border-emerald-200 text-emerald-900';
        }
        el.innerHTML = `<span>${msg}</span><button onclick="this.parentElement.classList.add('hidden')" class="text-slate-400 hover:text-slate-800">×</button>`;
    }

    function updateInboundWeightDiffPreview() {
        const decl = Number(document.getElementById('inb-f-decl-kg')?.value || 18500);
        const act = Number(document.getElementById('inb-f-act-kg')?.value || 18500);
        const badge = document.getElementById('inb-weight-diff-badge');
        if (!badge || decl <= 0) return;
        const diff = ((act - decl) / decl) * 100;
        const sign = diff >= 0 ? '+' : '';
        if (Math.abs(diff) > 5.0) {
            badge.className = 'text-[11px] font-mono font-bold text-rose-600';
            badge.innerText = `${sign}${diff.toFixed(2)}% (>5% Anomali)`;
        } else {
            badge.className = 'text-[11px] font-mono font-bold text-emerald-600';
            badge.innerText = `${sign}${diff.toFixed(2)}% (OK)`;
        }
    }

    let lastRegisteredInboundNo = null;
    let lastRegisteredInboundScenario = 'SPPB_HIJAU';

    function renderIsoBadgeForInput(inputId, badgeId, fixBtnId) {
        const inputEl = document.getElementById(inputId);
        const badgeEl = document.getElementById(badgeId);
        const fixBtn = document.getElementById(fixBtnId);
        if (!inputEl || !badgeEl) return;
        const val = (inputEl.value || '').trim().toUpperCase();
        if (!val) {
            badgeEl.className = 'text-[#756C5F] font-medium';
            badgeEl.textContent = 'Format: XXXX-123456-C';
            if (fixBtn) fixBtn.classList.add('hidden');
            return;
        }
        if (typeof window.plbValidateIso6346 !== 'function') return;
        const res = window.plbValidateIso6346(val);
        if (res.valid) {
            badgeEl.className = 'text-[#198038] font-semibold';
            badgeEl.textContent = 'ISO 6346 Valid';
            if (fixBtn) fixBtn.classList.add('hidden');
        } else if (res.expectedFormatted) {
            badgeEl.className = 'text-[#B28600] font-semibold';
            badgeEl.textContent = `Check digit: -${res.expectedDigit}`;
            if (fixBtn) {
                fixBtn.dataset.fixValue = res.expectedFormatted;
                fixBtn.classList.remove('hidden');
            }
        } else {
            badgeEl.className = 'text-[#DA1E28] font-semibold';
            badgeEl.textContent = res.reason || 'Format ISO 6346 tidak valid';
            if (fixBtn) fixBtn.classList.add('hidden');
        }
    }

    function applyIsoFixToInput(inputId) {
        const inputEl = document.getElementById(inputId);
        const isOut = inputId === 'out-f-container';
        const fixBtn = document.getElementById(isOut ? 'out-iso-fix-btn' : 'inb-iso-fix-btn');
        if (!inputEl || !fixBtn || !fixBtn.dataset.fixValue) return;
        inputEl.value = fixBtn.dataset.fixValue;
        if (isOut) {
            checkOutboundIsoLive();
        } else {
            checkInboundDuplicateLive();
            updateLiveInboundTicket();
        }
    }

    function checkOutboundIsoLive() {
        renderIsoBadgeForInput('out-f-container', 'out-iso-badge', 'out-iso-fix-btn');
    }

    function checkInboundDuplicateLive() {
        const inputEl = document.getElementById('inb-f-container');
        const badgeEl = document.getElementById('inb-dup-status-badge');
        renderIsoBadgeForInput('inb-f-container', 'inb-iso-badge', 'inb-iso-fix-btn');
        if (!inputEl || !badgeEl) return false;
        const val = inputEl.value.trim().toUpperCase();
        const db = window.INITIAL_DB_DATA || {};
        const inbounds = db.inboundManifest || [];
        const exists = inbounds.some(item => (item.container_no || '').toUpperCase() === val);
        const allowOverwrite = document.getElementById('inb-f-allow-overwrite')?.checked;
        if (!val) {
            badgeEl.className = 'text-[11px] font-mono font-semibold text-[#DA1E28]';
            badgeEl.innerText = 'Wajib Diisi';
            return false;
        }
        if (exists && !allowOverwrite) {
            badgeEl.className = 'text-[11px] font-mono font-semibold text-[#DA1E28]';
            badgeEl.innerText = 'Duplikat';
            return true;
        } else if (exists && allowOverwrite) {
            badgeEl.className = 'text-[11px] font-mono font-semibold text-[#B28600]';
            badgeEl.innerText = 'Overwrite';
            return false;
        } else {
            badgeEl.className = 'text-[11px] font-mono font-semibold text-[#198038]';
            badgeEl.innerText = 'Unik';
            return false;
        }
    }

    function getInboundFormPayload() {
        return {
            container_no: (document.getElementById('inb-f-container')?.value || '').trim().toUpperCase(),
            vessel_name: (document.getElementById('inb-f-vessel')?.value || '').trim(),
            voyage_no: (document.getElementById('inb-f-voyage')?.value || '').trim().toUpperCase(),
            bc_document: (document.getElementById('inb-f-bcdoc')?.value || '').trim(),
            importer: (document.getElementById('inb-f-importer')?.value || '').trim(),
            npwp: (document.getElementById('inb-f-npwp')?.value || '').trim(),
            origin_port: (document.getElementById('inb-f-origin')?.value || '').trim(),
            commodity: (document.getElementById('inb-f-commodity')?.value || '').trim(),
            hs_code: (document.getElementById('inb-f-hs')?.value || '').trim(),
            cif_usd: Number(document.getElementById('inb-f-cif')?.value || 125000),
            declared_weight_kg: Number(document.getElementById('inb-f-decl-kg')?.value || 0),
            actual_weight_kg: Number(document.getElementById('inb-f-act-kg')?.value || 0),
            eseal_id: (document.getElementById('inb-f-eseal')?.value || '').trim().toUpperCase(),
            tms_truck_id: (document.getElementById('inb-f-truck-select')?.value || 'AUTO'),
            tms_truck_plate: (document.getElementById('inb-f-truck')?.value || '').trim().toUpperCase(),
            tms_driver_name: (document.getElementById('inb-f-driver')?.value || '').trim(),
            ceisa_status: (document.getElementById('inb-f-scenario')?.value || 'PENDING'),
            size_teu: '40FT',
            preferred_slot_code: (document.getElementById('inb-f-slot-select')?.value || 'AUTO'),
            place_in_yard_now: Boolean(document.getElementById('inb-f-place-now')?.checked),
            prevent_duplicate: true,
            allow_overwrite: Boolean(document.getElementById('inb-f-allow-overwrite')?.checked)
        };
    }

    function renderInboundSummaryGrid(p) {
        const decl = Math.max(1, p.declared_weight_kg || 1);
        const diffPct = (((p.actual_weight_kg - decl) / decl) * 100).toFixed(2);
        const isMismatch = Math.abs(Number(diffPct)) > 5.0;
        const itemCell = (lbl, val, cls = 'text-[#1F1D1A] font-semibold') => ` <div class="bg-[#F4EFE6] border border-[#DDD5C5] rounded p-2.5"> <div class="text-[11px] uppercase tracking-wider text-[#756C5F] font-semibold">${lbl}</div> <div class="mt-0.5 truncate ${cls}">${val || '-'}</div> </div>`;
        return [
            itemCell('No. Kontainer', p.container_no, 'font-mono font-bold text-[#1B4D63]'),
            itemCell('Kapal & Voyage', `${p.vessel_name} (${p.voyage_no})`, 'text-[#1F1D1A] font-semibold'),
            itemCell('Dokumen BC 2.3', p.bc_document, 'font-mono text-[#143B4D] font-semibold'),
            itemCell('Importir', p.importer, 'text-[#1F1D1A] font-semibold'),
            itemCell('Komoditas & HS', `${p.commodity} (${p.hs_code})`, 'text-[#393939]'),
            itemCell('Pelabuhan Asal', p.origin_port, 'text-[#393939]'),
            itemCell('Berat (Decl vs Act)', `${p.declared_weight_kg.toLocaleString('id-ID')} / ${p.actual_weight_kg.toLocaleString('id-ID')} KG (${diffPct}%)`, isMismatch ? 'font-mono font-bold text-[#DA1E28]' : 'font-mono font-bold text-[#198038]'),
            itemCell('E-Seal & Truk', `${p.eseal_id} [LOCKED] · ${p.tms_truck_plate}`, 'font-mono font-bold text-[#8E6A00]')
        ].join('');
    }

    function toggleInboundPreview(show) {
        const box = document.getElementById('inbound-pre-save-preview');
        const body = document.getElementById('inbound-pre-save-preview-body');
        if (!box || !body) return;
        if (!show) {
            box.classList.add('hidden');
            return;
        }
        const p = getInboundFormPayload();
        body.innerHTML = renderInboundSummaryGrid(p);
        box.classList.remove('hidden');
        checkInboundDuplicateLive();
    }

    function fillSampleInboundForm() {
        const samples = [
            { pref: 'MSKU', imp: 'PT Kalbe Farma Tbk', comm: 'Bahan Baku Farmasi & Reagen Medis', hs: '3004.90.99', vsl: 'MV Meratus Singapore', voy: 'VOY-2026-SG18', orig: 'Singapore (SGSIN)', kg: 18500 },
            { pref: 'MAEU', imp: 'PT Astra Otoparts Tbk', comm: 'Komponen Transmisi & Gear Otomotif', hs: '8708.40.92', vsl: 'MV Maersk Sentosa', voy: 'VOY-2026-JP09', orig: 'Yokohama (JPYOK)', kg: 21400 },
            { pref: 'CMAU', imp: 'PT Samsung Electronics Indonesia', comm: 'Panel OLED & Modul Chipset Pintar', hs: '8529.90.94', vsl: 'MV CMA CGM Volga', voy: 'VOY-2026-KR42', orig: 'Busan (KRPUS)', kg: 16800 },
            { pref: 'ONEU', imp: 'PT Kimia Farma Diagnostika', comm: 'Instrumen Laboratorium & Vaksin', hs: '3822.19.00', vsl: 'MV ONE Competence', voy: 'VOY-2026-NL11', orig: 'Rotterdam (NLRTM)', kg: 15200 }
        ];
        const s = samples[Math.floor(Math.random() * samples.length)];
        const rnd = Math.floor(100000 + Math.random() * 899999);
        const validCode = typeof window.plbBuildIso6346Code === 'function' ? window.plbBuildIso6346Code(s.pref, rnd)
            : `${s.pref}-${rnd}-${Math.floor(1 + Math.random() * 8)}`;
        document.getElementById('inb-f-container').value = validCode;
        document.getElementById('inb-f-vessel').value = s.vsl;
        const voyEl = document.getElementById('inb-f-voyage');
        if (voyEl) voyEl.value = s.voy;
        document.getElementById('inb-f-bcdoc').value = `000${Math.floor(500 + Math.random() * 490)}/BC23/2026`;
        document.getElementById('inb-f-importer').value = s.imp;
        document.getElementById('inb-f-origin').value = s.orig;
        document.getElementById('inb-f-commodity').value = s.comm;
        document.getElementById('inb-f-hs').value = s.hs;
        document.getElementById('inb-f-decl-kg').value = s.kg;
        document.getElementById('inb-f-act-kg').value = s.kg + Math.floor(Math.random() * 120);
        document.getElementById('inb-f-eseal').value = `ESL-IN-${Math.floor(1000 + Math.random() * 8999)}`;
        const availExtInb = ((window.INITIAL_DB_DATA && window.INITIAL_DB_DATA.tmsTrucks) || []).find(t => t.truck_category === 'EXTERNAL_TMS' && t.status === 'AVAILABLE')
            || ((window.INITIAL_DB_DATA && window.INITIAL_DB_DATA.tmsTrucks) || []).find(t => t.truck_category === 'EXTERNAL_TMS');
        document.getElementById('inb-f-truck').value = availExtInb ? availExtInb.plate_no : 'B 9102 KLF';
        if (typeof populateTmsAndWmsSelectors === 'function') populateTmsAndWmsSelectors();
        updateInboundWeightDiffPreview();
        checkInboundDuplicateLive();
        updateLiveInboundTicket();
        if (!document.getElementById('inbound-pre-save-preview')?.classList.contains('hidden')) {
            toggleInboundPreview(true);
        }
    }

    function fillSampleOutboundForm() {
        const samples = [
            { pref: 'EVRU', car: 'EVERGREEN', exp: 'PT Kalbe Farma Internasional', comm: 'Produk Farmasi & Alat Kesehatan Steril', hs: '3004.50.00', vsl: 'MV Evergreen Glory', dest: 'Port of Singapore (SGSIN)', kg: 21000 },
            { pref: 'MAEU', car: 'MAERSK', exp: 'PT Indofood CBP Sukses Makmur', comm: 'Produk Pangan Olahan Ekspor', hs: '1902.30.40', vsl: 'MV Maersk Mc-Kinney', dest: 'Port of Rotterdam (NLRTM)', kg: 23200 },
            { pref: 'ONEU', car: 'ONE', exp: 'PT Nusantara Semikonduktor', comm: 'Wafer Silikon & Modul IoT Industri', hs: '8542.31.00', vsl: 'MV ONE Apus', dest: 'Port of Tokyo (JPTYO)', kg: 19500 },
            { pref: 'TGHU', car: 'CMA CGM', exp: 'PT Nusantara Ekspor Prima', comm: 'Kopi Arabika & Rempah Nusantara', hs: '0901.11.10', vsl: 'MV CMA CGM Marco Polo', dest: 'Port of Hamburg (DEHAM)', kg: 20400 }
        ];
        const s = samples[Math.floor(Math.random() * samples.length)];
        const rnd = Math.floor(100000 + Math.random() * 899999);
        const validCode = typeof window.plbBuildIso6346Code === 'function' ? window.plbBuildIso6346Code(s.pref, rnd)
            : `${s.pref}-${rnd}-${Math.floor(1 + Math.random() * 8)}`;
        document.getElementById('out-f-container').value = validCode;
        document.getElementById('out-f-carrier').value = s.car;
        document.getElementById('out-f-vessel').value = s.vsl;
        document.getElementById('out-f-exporter').value = s.exp;
        document.getElementById('out-f-dest').value = s.dest;
        document.getElementById('out-f-commodity').value = s.comm;
        document.getElementById('out-f-hs').value = s.hs;
        document.getElementById('out-f-peb').value = `PEB-20261112-${Math.floor(100 + Math.random() * 899)}`;
        document.getElementById('out-f-decl-kg').value = s.kg;
        document.getElementById('out-f-act-kg').value = s.kg + 20;
        document.getElementById('out-f-eseal').value = `SSCC-OUT-${Math.floor(100 + Math.random() * 899)}`;
        const availExtOut = ((window.INITIAL_DB_DATA && window.INITIAL_DB_DATA.tmsTrucks) || []).find(t => t.truck_category === 'EXTERNAL_TMS' && t.status === 'AVAILABLE')
            || ((window.INITIAL_DB_DATA && window.INITIAL_DB_DATA.tmsTrucks) || []).find(t => t.truck_category === 'EXTERNAL_TMS');
        document.getElementById('out-f-truck').value = availExtOut ? availExtOut.plate_no : 'B 9442 KJT';
        if (typeof populateTmsAndWmsSelectors === 'function') populateTmsAndWmsSelectors();
        if (typeof checkOutboundIsoLive === 'function') checkOutboundIsoLive();
    }

    window.plbContainerPresets = window.plbContainerPresets || {};
    window._activeInboundPreset = 'NORMAL';
    window._activeOutboundPreset = 'NORMAL';

    window.applyInboundConditionPreset = function (code) {
        window._activeInboundPreset = code || 'NORMAL';
        const declEl = document.getElementById('inb-f-decl-kg');
        const actEl = document.getElementById('inb-f-act-kg');
        const scenEl = document.getElementById('inb-f-scenario');
        const commEl = document.getElementById('inb-f-commodity');
        const hsEl = document.getElementById('inb-f-hs');
        const badge = document.getElementById('inb-preset-active-badge');
        const pred = document.getElementById('inb-preset-prediction');
        const declKg = Math.max(5000, Number(declEl ? declEl.value : 18500) || 18500);

        ['NORMAL', 'WEIGHT_ANOMALY', 'JALUR_MERAH', 'CUSTOMS_REJECTED', 'ESEAL_TAMPER'].forEach(k => {
            const b = document.getElementById('btn-inb-preset-' + k);
            if (!b) return;
            b.className = (k === code)
                ? 'p-2.5 rounded border-2 border-[#1B4D63] bg-[#E6F0F4]/40 text-left transition' : 'p-2.5 rounded border border-[#DDD5C5] bg-[#FBF9F5] hover:border-[#8D8D8D] text-left transition';
        });

        const cfg = {
            NORMAL: {
                act: Math.round(declKg * 1.008),
                scen: 'SPPB_HIJAU',
                badge: 'NORMAL · LOLOS LANCAR',
                badgeCls: 'bg-[#DEFBE6] text-[#0E6027] border-[#A7F0BA]',
                pred: '<b>Prediksi Alur:</b> Kargo lolos normal dari Tahap 1 hingga Gate-Out Tahap 5 (SPPB Hijau).',
                tag: 'HIJAU', tagCls: 'text-[#198038]' },
            WEIGHT_ANOMALY: {
                act: Math.round(declKg * 1.114),
                scen: 'JALUR_MERAH',
                badge: 'DITOLAK T2 · BERAT +11.4%',
                badgeCls: 'bg-[#FFF1F1] text-[#A2191F] border-[#FFB3B8]',
                pred: '<b>Prediksi Blokir:</b> Kargo akan <b>DITOLAK (MISMATCH)</b> di Tahap 2 Scanner karena berat melenceng +11.4% (&gt; 5%) dan wajib isolasi ke Karantina Blok B.',
                tag: 'DITOLAK T2', tagCls: 'text-[#DA1E28]' },
            JALUR_MERAH: {
                act: Math.round(declKg * 1.012),
                scen: 'JALUR_MERAH',
                comm: 'Bahan Kimia Prekursor Industri (Lartas)',
                hs: '2915.24.00',
                badge: 'HOLD T4A · JALUR MERAH',
                badgeCls: 'bg-[#FCF4D6] text-[#8E6A00] border-[#F1C21B]',
                pred: '<b>Prediksi Blokir:</b> Di Tahap 4A CEISA 4.0, kargo ditahan <b>Jalur Merah</b>, dipindah ke Blok B (+Rp 750rb), dan E-Seal diblokir sampai inspeksi fisik selesai.',
                tag: 'HOLD MERAH', tagCls: 'text-[#B28600]' },
            CUSTOMS_REJECTED: {
                act: Math.round(declKg * 1.005),
                scen: 'REJECTED',
                badge: 'DITOLAK T4A · BC 2.3 REJECTED',
                badgeCls: 'bg-[#FFF1F1] text-[#A2191F] border-[#FFB3B8]',
                pred: '<b>Prediksi Blokir:</b> Pengajuan dokumen BC 2.3 akan <b>DITOLAK (REJECTED)</b> di CEISA 4.0; pembukaan E-Seal &amp; Gate-Out terkunci total.',
                tag: 'REJECTED', tagCls: 'text-[#DA1E28]' },
            ESEAL_TAMPER: {
                act: Math.round(declKg * 1.006),
                scen: 'SPPB_HIJAU',
                badge: 'INSIDEN T4B · SABOTASE E-SEAL',
                badgeCls: 'bg-[#FFF1F1] text-[#A2191F] border-[#FFB3B8]',
                pred: '<b>Prediksi Blokir:</b> Di Tahap 4B Audit Keamanan, skenario <b>Potong Kabel E-Seal (Tamper)</b> disorot merah → alarm menyala &amp; Gate-Out diblokir sampai disegel ulang BC.',
                tag: 'TAMPER', tagCls: 'text-[#DA1E28]' }
        }[code] || null;

        if (!cfg) return;
        if (actEl) actEl.value = cfg.act;
        if (scenEl) scenEl.value = cfg.scen;
        if (cfg.comm && commEl) commEl.value = cfg.comm;
        if (cfg.hs && hsEl) hsEl.value = cfg.hs;
        if (badge) {
            badge.className = `px-2 py-0.5 rounded border font-mono text-[11px] font-semibold ${cfg.badgeCls}`;
            badge.textContent = cfg.badge;
        }
        if (pred) {
            pred.innerHTML = `<span>${cfg.pred}</span><span class="font-mono text-[11px] font-semibold ${cfg.tagCls} shrink-0">${cfg.tag}</span>`;
        }
        if (typeof updateInboundWeightDiffPreview === 'function') updateInboundWeightDiffPreview();
        if (typeof updateLiveInboundTicket === 'function') updateLiveInboundTicket();
    };

    window.applyOutboundConditionPreset = function (code) {
        window._activeOutboundPreset = code || 'NORMAL';
        const declEl = document.getElementById('out-f-decl-kg');
        const actEl = document.getElementById('out-f-act-kg');
        const badge = document.getElementById('out-preset-active-badge');
        const pred = document.getElementById('out-preset-prediction');
        const declKg = Math.max(5000, Number(declEl ? declEl.value : 21000) || 21000);

        ['NORMAL', 'WEIGHT_OVER_5', 'PEB_HOLD', 'ESEAL_TAMPER'].forEach(k => {
            const b = document.getElementById('btn-out-preset-' + k);
            if (!b) return;
            b.className = (k === code)
                ? 'p-2.5 rounded border-2 border-[#1B4D63] bg-[#E6F0F4]/40 text-left transition' : 'p-2.5 rounded border border-[#DDD5C5] bg-[#FBF9F5] hover:border-[#8D8D8D] text-left transition';
        });

        const cfg = {
            NORMAL: {
                act: Math.round(declKg * 1.001),
                badge: 'NORMAL · NPE LANCAR',
                badgeCls: 'bg-[#DEFBE6] text-[#0E6027] border-[#A7F0BA]',
                pred: '<b>Prediksi Alur:</b> Kargo ekspor lolos scan (+0.1%), masuk Blok C, terbit NPE, disegel BC, lalu dimuat STS-02.',
                tag: 'HIJAU', tagCls: 'text-[#198038]' },
            WEIGHT_OVER_5: {
                act: Math.round(declKg * 1.125),
                badge: 'DITOLAK T1 · BERAT +12.5%',
                badgeCls: 'bg-[#FFF1F1] text-[#A2191F] border-[#FFB3B8]',
                pred: '<b>Prediksi Blokir:</b> Di Tahap 1 Gate-In, berat melenceng +12.5% (&gt; 5%) → <b>DITOLAK</b> masuk Blok C &amp; ditahan di Karantina Blok B (HOLD_MERAH).',
                tag: 'DITOLAK T1', tagCls: 'text-[#DA1E28]' },
            PEB_HOLD: {
                act: Math.round(declKg * 1.004),
                badge: 'HOLD T3 · PEB 3.0 MERAH',
                badgeCls: 'bg-[#FCF4D6] text-[#8E6A00] border-[#F1C21B]',
                pred: '<b>Prediksi Blokir:</b> Di Tahap 3 CEISA 4.0, dokumen PEB 3.0 ditahan Bea Cukai → pemuatan ke kapal diblokir sampai NPE diterbitkan.',
                tag: 'HOLD NPE', tagCls: 'text-[#B28600]' },
            ESEAL_TAMPER: {
                act: Math.round(declKg * 1.003),
                badge: 'INSIDEN T4 · SABOTASE E-SEAL',
                badgeCls: 'bg-[#FFF1F1] text-[#A2191F] border-[#FFB3B8]',
                pred: '<b>Prediksi Blokir:</b> Di Tahap 4 Audit Keamanan, uji <b>Potong Kabel E-Seal</b> disorot merah → crane STS-02 diblokir sampai BC menyegel ulang.',
                tag: 'TAMPER', tagCls: 'text-[#DA1E28]' }
        }[code] || null;

        if (!cfg) return;
        if (actEl) actEl.value = cfg.act;
        if (badge) {
            badge.className = `px-2 py-0.5 rounded border font-mono text-[11px] font-semibold ${cfg.badgeCls}`;
            badge.textContent = cfg.badge;
        }
        if (pred) {
            pred.innerHTML = `<span>${cfg.pred}</span><span class="font-mono text-[11px] font-semibold ${cfg.tagCls} shrink-0">${cfg.tag}</span>`;
        }
    };

    function proceedTo3dAfterRegistration(containerNo, chosenScenario) {
        const cNo = containerNo || lastRegisteredInboundNo;
        const scen = chosenScenario || lastRegisteredInboundScenario || 'SPPB_HIJAU';
        if (!cNo) return;
        app.resetCurrentInboundStateOnly();
        app.selectInboundDbContainer(cNo);
        app.switchScenarioMode('INBOUND');
        app.switchPage('3d');
        setTimeout(() => {
            if (typeof app.prepareGuidedInboundStage0 === 'function') {
                app.prepareGuidedInboundStage0(cNo, scen);
            }
        }, 120);
    }

    async function submitNewInboundForm(start3dNow = true) {
        const payload = getInboundFormPayload();
        const chosenScenario = document.getElementById('inb-f-scenario')?.value || 'SPPB_HIJAU';

        const requiredFields = [
            ['container_no', 'Nomor Kontainer'],
            ['vessel_name', 'Nama Kapal'],
            ['voyage_no', 'Voyage Number'],
            ['bc_document', 'Nomor Manifes / BC 2.3'],
            ['importer', 'Nama Importir'],
            ['commodity', 'Jenis Barang'],
            ['hs_code', 'HS Code'],
            ['origin_port', 'Asal Barang'],
            ['eseal_id', 'ID E-Seal']
        ];
        for (const [key, label] of requiredFields) {
            if (!payload[key]) {
                showInputToast(` Data wajib belum lengkap: <b>${label}</b> tidak boleh kosong.`, 'error');
                return;
            }
        }
        if (payload.declared_weight_kg <= 0 || payload.actual_weight_kg <= 0) {
            showInputToast(' Berat Deklarasi dan Berat Aktual harus lebih besar dari 0 KG.', 'error');
            return;
        }

        try {
            const res = await fetch('api.php?action=create_inbound', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(payload)
            });
            const json = await res.json();
            if (!json.success) {
                showInputToast(` ${json.message || 'Gagal menyimpan data kontainer.'}`, 'error');
                checkInboundDuplicateLive();
                return;
            }
            if (json.success && json.data) {
                window.plbContainerPresets[json.container_no] = window._activeInboundPreset || 'NORMAL';
                if (document.getElementById('inb-f-strict-erp')?.checked) {
                    await fetch('api.php?action=set_erp_settings', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({ require_erp_payment: true })
                    }).catch(() => {});
                }
                lastRegisteredInboundNo = json.container_no;
                lastRegisteredInboundScenario = chosenScenario;
                app.onDatabaseUpdated(json.data);
                app.selectInboundDbContainer(json.container_no);
                const selScen = document.getElementById('sel-scenario');
                if (selScen) selScen.value = chosenScenario;
                app.data.override = chosenScenario;

                renderInputPageTables();
                populateTmsAndWmsSelectors();
                renderTmsTruckManagement();
                checkInboundDuplicateLive();

                const summaryBox = document.getElementById('inbound-post-save-summary');
                const summaryBody = document.getElementById('inbound-post-save-summary-body');
                if (summaryBox && summaryBody) {
                    summaryBody.innerHTML = renderInboundSummaryGrid(payload);
                    summaryBox.classList.remove('hidden');
                }
                toggleInboundPreview(false);

                const savedInb = (json.data.inboundManifest || []).find(x => x.container_no === json.container_no);
                const slotTxt = (savedInb && savedInb.yard_slot && savedInb.yard_slot !== '-') ? ` di Lot <b>${savedInb.yard_slot}</b>` : '';
                showInputToast(` Kontainer Inbound <b>${json.container_no}</b> (${payload.importer}) tersimpan${slotTxt} [40FT • E-Seal LOCKED].`);

                if (start3dNow) {
                    if (payload.place_in_yard_now && savedInb && savedInb.yard_slot && savedInb.yard_slot !== '-') {
                        app.switchPage('3d');
                        app.switchScenarioMode('INBOUND');
                        setTimeout(() => {
                            if (window.sim3D && typeof sim3D.focusYardSlot === 'function') sim3D.focusYardSlot(savedInb.yard_slot);
                        }, 250);
                    } else {
                        proceedTo3dAfterRegistration(json.container_no, chosenScenario);
                    }
                }
            }
        } catch (err) {
            console.error(err);
        }
    }

    async function submitNewOutboundForm(start3dNow = true) {
        const cNo = document.getElementById('out-f-container').value.trim().toUpperCase();
        const exporter = document.getElementById('out-f-exporter').value.trim();
        const commodity = document.getElementById('out-f-commodity').value.trim();
        if (!cNo || !exporter || !commodity) {
            showInputToast(' Nomor Kontainer, Eksportir, dan Komoditas wajib diisi sebelum menyimpan.', 'warn');
            return;
        }
        const placeNow = Boolean(document.getElementById('out-f-place-now')?.checked);
        const payload = {
            container_no: cNo,
            carrier_line: document.getElementById('out-f-carrier').value.trim(),
            vessel_name: document.getElementById('out-f-vessel').value.trim(),
            exporter: exporter,
            npwp: document.getElementById('out-f-npwp').value.trim(),
            destination_port: document.getElementById('out-f-dest').value.trim(),
            commodity: commodity,
            hs_code: document.getElementById('out-f-hs').value.trim(),
            peb_number: document.getElementById('out-f-peb').value.trim(),
            declared_weight_kg: Number(document.getElementById('out-f-decl-kg').value || 21000),
            actual_weight_kg: Number(document.getElementById('out-f-act-kg').value || 21020),
            fob_usd: Number(document.getElementById('out-f-fob').value || 145000),
            eseal_id: document.getElementById('out-f-eseal').value.trim(),
            tms_truck_id: document.getElementById('out-f-truck-select')?.value || 'AUTO',
            tms_truck_plate: document.getElementById('out-f-truck').value.trim(),
            tms_driver_name: document.getElementById('out-f-driver').value.trim(),
            size_teu: '40FT',
            preferred_slot_code: document.getElementById('out-f-slot-select')?.value || 'AUTO',
            place_in_yard_now: placeNow
        };

        try {
            const res = await fetch('api.php?action=create_outbound', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(payload)
            });
            const json = await res.json();
            if (!json.success) {
                showInputToast(` ${json.message || 'Gagal menyimpan data kontainer Outbound.'}`, 'error');
                return;
            }
            if (json.success && json.data) {
                window.plbContainerPresets[json.container_no] = window._activeOutboundPreset || 'NORMAL';
                app.onDatabaseUpdated(json.data);
                app.selectOutboundDbContainer(json.container_no);
                renderInputPageTables();
                populateTmsAndWmsSelectors();
                renderTmsTruckManagement();
                const slotTxt = (json.yard_slot && json.yard_slot !== '-') ? ` di Lot <b>${json.yard_slot}</b>` : '';
                showInputToast(` Kontainer Outbound <b>${json.container_no}</b> (${payload.exporter}) tersimpan${slotTxt} [40FT • E-Seal UNSEALED].`);

                if (start3dNow) {
                    app.switchPage('3d');
                    app.switchScenarioMode('OUTBOUND');
                    if (placeNow && json.yard_slot && json.yard_slot !== '-') {
                        setTimeout(() => {
                            if (window.sim3D && typeof sim3D.focusYardSlot === 'function') sim3D.focusYardSlot(json.yard_slot);
                        }, 250);
                    } else {
                        setTimeout(() => {
                            app.selectOutboundDbContainer(json.container_no);
                            app.outboundStage1RegisterStuffing(false, { skipCreateDb: true });
                        }, 350);
                    }
                }
            }
        } catch (err) {
            console.error(err);
        }
    }

    async function clearAllSimulationData() {
        try {
            const res = await fetch('api.php?action=reset_empty_yard', { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify({}) });
            const json = await res.json();
            if (!json.success) {
                showInputToast(` ${json.message || 'Gagal mereset database simulasi.'}`, 'error');
                return;
            }
            if (json.success && json.data) {
                app.activeInboundContainer = null;
                app.outboundData = { container_no: '', carrier: 'EVERGREEN', exporter: '-', npwp: '-', commodity: '-', hs_code: '-', destination_port: '-', peb_number: '-', npe_number: '-', npe_status: 'WAITING_NPE', eseal_status: 'UNSEALED / MENUNGGU BC', current_stage: 0, declared_weight_kg: 0, actual_weight_kg: 0, eseal_id: '-', tms_truck: '-', yard_slot: '-', vessel_name: '-', audit_hash: '-' };
                if (typeof lastRegisteredInboundNo !== 'undefined') lastRegisteredInboundNo = '';
                const summaryBox = document.getElementById('inbound-post-save-summary');
                if (summaryBox) summaryBox.classList.add('hidden');
                app.onDatabaseUpdated(json.data);
                renderInputPageTables();
                populateTmsAndWmsSelectors();
                renderTmsTruckManagement();
                checkInboundDuplicateLive();
                showInputToast(' Yard 3D berhasil dikosongkan (0 kontainer, 108/108 slot EMPTY, 8 armada truk TMS berstatus AVAILABLE).', 'warn');
            }
        } catch (err) {
            console.error(err);
        }
    }

    async function runSavedContainerIn3D(mode, containerNo) {
        if (mode === 'OUTBOUND') {
            app.selectOutboundDbContainer(containerNo);
            app.switchPage('3d');
            app.switchScenarioMode('OUTBOUND');
            setTimeout(() => {
                app.outboundStage1RegisterStuffing(false, { skipCreateDb: true });
            }, 350);
        } else {
            // If container already completed Stage 5, reset DB state to Stage 0 first so 3D and DB stay 100% synced
            const db = window.INITIAL_DB_DATA || {};
            const existing = (db.inboundManifest || []).find(i => i.container_no === containerNo);
            if (existing && Number(existing.current_stage || 0) >= 5) {
                try {
                    const rr = await fetch('api.php?action=reset_inbound_container', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({ container_no: containerNo })
                    }).then(r => r.json());
                    if (rr && rr.success && rr.data) {
                        app.onDatabaseUpdated(rr.data);
                        renderInputPageTables();
                    }
                } catch (e) {}
            }
            app.resetCurrentInboundStateOnly();
            app.selectInboundDbContainer(containerNo);
            app.switchScenarioMode('INBOUND');
            app.switchPage('3d');
            setTimeout(() => {
                if (typeof app.prepareGuidedInboundStage0 === 'function') {
                    app.prepareGuidedInboundStage0(containerNo);
                }
            }, 120);
        }
    }

    function renderInputPageTables() {
        const db = window.INITIAL_DB_DATA || {};
        const inbounds = db.inboundManifest || [];
        const outbounds = db.outboundExports || [];

        const inCountEl = document.getElementById('input-page-inbound-count');
        if (inCountEl) inCountEl.innerText = `${inbounds.length} Kontainer`;

        const outCountEl = document.getElementById('input-page-outbound-count');
        if (outCountEl) outCountEl.innerText = `${outbounds.length} Kontainer`;

        const inTbody = document.getElementById('input-page-inbound-tbody');
        if (inTbody) {
            if (inbounds.length === 0) {
                inTbody.innerHTML = `<tr><td colspan="4" class="py-8 text-center text-slate-400 text-xs">Belum ada kontainer Inbound terdaftar.</td></tr>`;
            } else {
                inTbody.innerHTML = inbounds.map(item => ` <tr class="hover:bg-slate-50/80 transition"> <td class="py-3 px-4"> <div class="font-mono font-bold text-slate-900">${item.container_no}</div> <div class="text-[11px] text-slate-500 truncate max-w-[140px]">${item.vessel_name}</div> </td> <td class="py-3 px-3"> <div class="font-semibold text-slate-800 truncate max-w-[180px]">${item.importer}</div> <div class="text-[11px] text-slate-500 truncate max-w-[180px]">${item.commodity}</div> </td> <td class="py-3 px-3 font-mono text-[11px] whitespace-nowrap"> <div class="font-bold text-slate-700">${Number(item.declared_weight_kg).toLocaleString('id-ID')} KG</div> <div class="text-[11px] text-slate-500">${item.tms_truck_plate}</div> ${item.yard_slot && item.yard_slot !== '-' ? `<span class="inline-block mt-0.5 px-1.5 py-0.5 rounded bg-blue-50 text-blue-700 border border-blue-200 text-[11px] font-bold"> ${item.yard_slot}</span>` : ''}
                        </td> <td class="py-3 px-4 text-right whitespace-nowrap space-x-1"> ${/^[ABC]\d+-[123]$/i.test(String(item.yard_slot || '')) ? `<button onclick="app.switchPage('3d'); setTimeout(()=>window.sim3D && sim3D.focusYardSlot('${item.yard_slot}'), 250);" class="px-2 py-1.5 rounded-lg bg-blue-50 hover:bg-blue-100 text-blue-700 text-[11px] font-semibold transition" title="Fokus Kamera 3D ke Lot ${item.yard_slot}"> 3D</button>` : ''}
                            <button onclick="runSavedContainerIn3D('INBOUND', '${item.container_no}')" class="px-3 py-1.5 rounded-lg bg-[#1B4D63] hover:bg-[#143B4D] text-white text-[11px] font-semibold transition inline-flex items-center gap-1.5"> <i class="fa-solid fa-play text-[11px]"></i> <span>Simulasikan</span> </button> </td> </tr> `).join('');
            }
        }

        const outTbody = document.getElementById('input-page-outbound-tbody');
        if (outTbody) {
            if (outbounds.length === 0) {
                outTbody.innerHTML = `<tr><td colspan="4" class="py-8 text-center text-slate-400 text-xs">Belum ada kontainer Outbound terdaftar.</td></tr>`;
            } else {
                outTbody.innerHTML = outbounds.map(item => ` <tr class="hover:bg-slate-50/80 transition"> <td class="py-3 px-4"> <div class="font-mono font-bold text-slate-900">${item.container_no}</div> <div class="text-[11px] text-emerald-600 font-semibold">${item.carrier_line}</div> </td> <td class="py-3 px-3"> <div class="font-semibold text-slate-800 truncate max-w-[180px]">${item.exporter}</div> <div class="text-[11px] text-slate-500 truncate max-w-[180px]">${item.commodity}</div> </td> <td class="py-3 px-3 font-mono text-[11px] whitespace-nowrap"> <div class="font-bold text-slate-700">${Number(item.declared_weight_kg).toLocaleString('id-ID')} KG</div> <div class="text-[11px] text-slate-500">${item.tms_truck_plate}</div> ${item.yard_slot && item.yard_slot !== '-' ? `<span class="inline-block mt-0.5 px-1.5 py-0.5 rounded bg-emerald-50 text-emerald-700 border border-emerald-200 text-[11px] font-bold"> ${item.yard_slot}</span>` : ''}
                        </td> <td class="py-3 px-4 text-right whitespace-nowrap space-x-1"> ${/^[ABC]\d+-[123]$/i.test(String(item.yard_slot || '')) ? `<button onclick="app.switchPage('3d'); setTimeout(()=>window.sim3D && sim3D.focusYardSlot('${item.yard_slot}'), 250);" class="px-2 py-1.5 rounded-lg bg-emerald-50 hover:bg-emerald-100 text-emerald-700 text-[11px] font-semibold transition" title="Fokus Kamera 3D ke Lot ${item.yard_slot}"> 3D</button>` : ''}
                            <button onclick="runSavedContainerIn3D('OUTBOUND', '${item.container_no}')" class="px-3 py-1.5 rounded-lg bg-[#1F6B48] hover:bg-[#175237] text-white text-[11px] font-semibold transition inline-flex items-center gap-1.5"> <i class="fa-solid fa-play text-[11px]"></i> <span>Simulasikan</span> </button> </td> </tr> `).join('');
            }
        }
    }

    window.addEventListener('DOMContentLoaded', () => {
        setTimeout(() => {
            renderInputPageTables();
            populateTmsAndWmsSelectors();
            renderTmsTruckManagement();
            // Ensure default container inputs are ISO 6346 valid and non-colliding
            const db = window.INITIAL_DB_DATA || {};
            const cIn = document.getElementById('inb-f-container');
            if (cIn) {
                if (typeof window.plbValidateIso6346 === 'function') {
                    const chk = window.plbValidateIso6346(cIn.value);
                    if (!chk.valid && chk.expectedFormatted) cIn.value = chk.expectedFormatted;
                }
                if ((db.inboundManifest || []).some(i => (i.container_no || '').toUpperCase() === cIn.value.trim().toUpperCase())) {
                    const rnd = Math.floor(100000 + Math.random() * 899999);
                    cIn.value = typeof window.plbBuildIso6346Code === 'function' ? window.plbBuildIso6346Code('MSKU', rnd)
                        : ('MSKU-' + rnd + '-' + Math.floor(1 + Math.random() * 9));
                }
            }
            const cOut = document.getElementById('out-f-container');
            if (cOut && typeof window.plbValidateIso6346 === 'function') {
                const chkOut = window.plbValidateIso6346(cOut.value);
                if (!chkOut.valid && chkOut.expectedFormatted) cOut.value = chkOut.expectedFormatted;
            }
            if (typeof checkInboundDuplicateLive === 'function') checkInboundDuplicateLive();
            if (typeof checkOutboundIsoLive === 'function') checkOutboundIsoLive();
            updateLiveInboundTicket();
        }, 200);
    });
</script>
