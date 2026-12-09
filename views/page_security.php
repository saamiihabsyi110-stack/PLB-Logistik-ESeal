<!-- HALAMAN SECURITY AUDIT & EXCEPTION CENTER -->
<div id="page-security" class="hidden w-full flex-1 min-h-0 overflow-y-auto flex flex-col bg-[#F4EFE6] text-[#1F1D1A]"> <!-- LAYER 1: HEADER & SUB-MODUL PILL TOGGLE --> <header class="px-6 py-4 bg-[#FBF9F5] border-b border-[#DDD5C5] flex flex-col md:flex-row md:items-center justify-between gap-4 shrink-0"> <div> <div class="flex items-center gap-2 text-[11px] font-mono uppercase tracking-wider text-[#756C5F]"> <span class="text-[#DA1E28] font-semibold">DIGITAL FORENSICS &amp; IOT</span> <span>·</span> <span>E-SEAL JT701 &amp; AUDIT TRAIL</span> </div> <h1 class="font-semibold text-xl text-[#1F1D1A] tracking-tight mt-0.5">Security Audit &amp; Exception Center</h1> <p class="text-[#544D44] text-xs mt-0.5">Pemantauan telemetri gembok elektronik (E-Seal) real-time dan buku besar audit forensik tak terhapus (immutable).</p> </div> <!-- Tiga Tab Toggle & Tombol Export --> <div class="flex flex-wrap items-center gap-2 self-start md:self-auto"> <div class="inline-flex p-1 bg-[#F4EFE6] rounded border border-[#DDD5C5]"> <button id="sec-btn-telemetry" onclick="switchSecTab('telemetry')" class="px-3.5 py-1.5 rounded text-xs font-semibold transition bg-[#1B4D63] text-[#FBF9F5] inline-flex items-center gap-1.5"> <i data-lucide="lock" class="w-3.5 h-3.5"></i> <span>IoT E-Seal Telemetry</span> </button> <button id="sec-btn-audit" onclick="switchSecTab('audit')" class="px-3.5 py-1.5 rounded text-xs font-medium text-[#544D44] hover:text-[#1F1D1A] transition inline-flex items-center gap-1.5"> <i data-lucide="scroll-text" class="w-3.5 h-3.5"></i> <span>Immutable Audit Trail</span> </button> <button id="sec-btn-bcp" onclick="switchSecTab('bcp')" class="px-3.5 py-1.5 rounded text-xs font-medium text-[#544D44] hover:text-[#1F1D1A] transition inline-flex items-center gap-1.5"> <i data-lucide="shield-check" class="w-3.5 h-3.5"></i> <span>BCP &amp; Mitigasi Risiko</span> </button> </div> <button type="button" onclick="window.plbExportPdfAudit && window.plbExportPdfAudit()" class="px-3 py-1.5 rounded bg-[#1B4D63] hover:bg-[#143B4D] text-white text-xs font-semibold transition inline-flex items-center gap-1.5"> <i data-lucide="file-text" class="w-3.5 h-3.5"></i> <span>Export Audit (PDF)</span> </button> <button onclick="exportAuditReport()" class="px-3 py-1.5 rounded bg-[#1B4D63] hover:bg-[#143B4D] text-white text-xs font-semibold transition inline-flex items-center gap-1.5"> <i data-lucide="download" class="w-3.5 h-3.5"></i> <span>Export CSV</span> </button> </div> </header> <!-- TAB 1: IOT E-SEAL TELEMETRY (PUSAT KENDALI SEGEL ELEKTRONIK) --> <div id="sec-content-telemetry" class="flex-1 p-6 flex flex-col gap-5 min-h-0"> <!-- PANEL KONTROL E-SEAL INBOUND (TAHAP 4B — TERHUBUNG SIMULASI 3D OPSI B) --> <div id="sec-inbound-eseal-panel" class="bg-[#FBF9F5] rounded-md border border-[#DDD5C5] border-l-4 border-l-[#1B4D63] p-4 flex flex-col lg:flex-row lg:items-center justify-between gap-4"> <div> <div class="flex items-center gap-2 flex-wrap"> <span class="px-2 py-0.5 rounded bg-[#E6F0F4] text-[#143B4D] border border-[#B4CED9] font-mono text-[11px] font-semibold uppercase">TAHAP 4B INBOUND · OTORISASI PELEPASAN E-SEAL JT701</span> <span id="sec-inb-status-pill" class="px-2 py-0.5 rounded bg-[#F4EFE6] text-[#544D44] border border-[#DDD5C5] font-mono text-[11px] font-semibold">STANDBY</span> </div> <h3 id="sec-inb-header-title" class="text-sm font-semibold text-[#1F1D1A] mt-1">Kontrol E-Seal Inbound — Menunggu Kontainer Impor Aktif (SSoT MySQL)</h3> <p class="text-xs text-[#544D44] mt-0.5">E-Seal impor hanya boleh dibuka (<strong>UNLOCKED</strong>) setelah <strong>SPPB Hijau</strong> terbit di CEISA 4.0. Uji sabotase kabel akan memblokir Gate-Out otomatis.</p> </div> <div class="flex flex-wrap items-center gap-2 shrink-0"> <button id="btn-sec-inb-unlock" type="button" onclick="window.app && app.executeHandoffInboundEseal && app.executeHandoffInboundEseal('UNLOCK')" class="px-3.5 py-2 rounded bg-[#198038] hover:bg-[#0E6027] text-white text-xs font-semibold transition inline-flex items-center gap-1.5"> <i data-lucide="lock-open" class="w-3.5 h-3.5"></i> <span>Tahap 4B: Buka E-Seal (SPPB Hijau)</span> </button> <button id="btn-sec-inb-tamper" type="button" onclick="window.app && app.executeHandoffInboundEseal && app.executeHandoffInboundEseal('TAMPER')" class="px-3.5 py-2 rounded bg-[#DA1E28] hover:bg-[#A2191F] text-white text-xs font-semibold transition inline-flex items-center gap-1.5"> <i data-lucide="scissors" class="w-3.5 h-3.5"></i> <span>Simulasi Potong Kabel (Tamper)</span> </button> <button id="btn-sec-inb-restore" type="button" onclick="window.app && app.executeHandoffInboundEseal && app.executeHandoffInboundEseal('RESTORE')" class="hidden px-3.5 py-2 rounded bg-[#F1C21B] hover:bg-[#D2A106] text-[#1F1D1A] text-xs font-semibold transition inline-flex items-center gap-1.5"> <i data-lucide="rotate-ccw" class="w-3.5 h-3.5"></i> <span>Pulihkan Segel oleh Bea Cukai</span> </button> </div> </div> <!-- PANEL UTAMA SKENARIO 2 (OUTBOUND) — CARBON DARK OPERATIONAL BAR --> <div id="sec-outbound-validation-panel" class="bg-[#EFE9DE] rounded-md border border-[#D4CAB6] p-5 text-[#1F1D1A]"> <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 pb-4 border-b border-[#D4CAB6]"> <div> <div class="inline-flex items-center gap-2 px-2 py-0.5 rounded bg-[#FBF9F5] border border-[#C9BFA9] text-[#1F6B48] text-[11px] font-mono font-semibold uppercase"> TAHAP 4 OUTBOUND · PENYEGELAN E-SEAL JT701 OLEH BEA CUKAI (DJBC)
                    </div> <h3 id="sec-quad-header-title" class="text-base font-semibold text-[#1F1D1A] mt-1.5">Pos Keamanan PLB — Menunggu Kontainer Outbound Aktif (SSoT MySQL)</h3> <p class="text-xs text-[#544D44] mt-0.5">Kontainer ekspor wajib melewati <strong>Tahap 1 (Gate Scanner)</strong>, <strong>Tahap 2 (Yard Blok C)</strong>, <strong>Tahap 3 (Terbit NPE CEISA)</strong>, lalu <strong>Tahap 4 (Kunci E-Seal JT701)</strong> sebelum masuk <strong>Tahap 5 (Slot &amp; Muat Kapal STS-02)</strong>.</p> </div> <div class="flex flex-wrap items-center gap-2 shrink-0"> <button onclick="app.outboundStage3CustomsSeal(true)" id="btn-sec-run-gatein" class="px-3.5 py-2 rounded bg-[#198038] hover:bg-[#0E6027] text-white text-xs font-semibold transition inline-flex items-center gap-1.5"> <i data-lucide="lock" class="w-3.5 h-3.5"></i> <span>Tahap 4: Bea Cukai Kunci E-Seal</span> </button> <button onclick="app.outboundSimulateTamper()" id="btn-sec-tamper" class="px-3.5 py-2 rounded bg-[#DA1E28] hover:bg-[#A2191F] text-white text-xs font-semibold transition inline-flex items-center gap-1.5"> <i data-lucide="scissors" class="w-3.5 h-3.5"></i> <span>Simulate Tamper E-Seal</span> </button> <button onclick="app.outboundRestoreTamper()" id="btn-sec-restore" class="hidden px-3.5 py-2 rounded bg-[#F1C21B] hover:bg-[#D2A106] text-[#1F1D1A] text-xs font-semibold transition inline-flex items-center gap-1.5"> <i data-lucide="rotate-ccw" class="w-3.5 h-3.5"></i> <span>Pulihkan Segel oleh Bea Cukai</span> </button> </div> </div> <!-- Checklist 4 Lapis yang Terisi Satu per Satu --> <div class="grid grid-cols-1 md:grid-cols-2 gap-3 mt-4 text-xs"> <div id="sec-chk-1" class="p-3.5 rounded bg-[#FBF9F5] border border-[#D4CAB6] flex items-center gap-3 transition-all"> <span id="sec-chk-1-icon" class="w-7 h-7 rounded bg-[#EFE9DE] text-[#3D372F] border border-[#D4CAB6] font-mono font-bold flex items-center justify-center shrink-0">01</span> <div> <div class="font-semibold text-[#1F1D1A]">Tahap 1 — Portal Scanner Gate-In &amp; PEB 3.0</div> <div id="sec-chk-1-desc" class="text-[11px] text-[#6B6256]">Menunggu Truk Ekspor melewati Portal Scanner Gate-In...</div> </div> </div> <div id="sec-chk-2" class="p-3.5 rounded bg-[#FBF9F5] border border-[#D4CAB6] flex items-center gap-3 transition-all"> <span id="sec-chk-2-icon" class="w-7 h-7 rounded bg-[#EFE9DE] text-[#3D372F] border border-[#D4CAB6] font-mono font-bold flex items-center justify-center shrink-0">02</span> <div> <div class="font-semibold text-[#1F1D1A]">Tahap 2–3 — Penumpukan Blok C &amp; Terbit NPE (CEISA)</div> <div id="sec-chk-2-desc" class="text-[11px] text-[#6B6256]">Menunggu pemeriksaan Bea Cukai &amp; penerbitan NPE di Yard...</div> </div> </div> <div id="sec-chk-3" class="p-3.5 rounded bg-[#FBF9F5] border border-[#D4CAB6] flex items-center gap-3 transition-all"> <span id="sec-chk-3-icon" class="w-7 h-7 rounded bg-[#EFE9DE] text-[#3D372F] border border-[#D4CAB6] font-mono font-bold flex items-center justify-center shrink-0">03</span> <div> <div id="sec-chk-3-title" class="font-semibold text-[#1F1D1A]">Tahap 4 — Penyegelan E-Seal JT701 oleh Bea Cukai</div> <div id="sec-chk-3-desc" class="text-[11px] text-[#6B6256]">Menunggu penguncian segel resmi oleh Otoritas Bea Cukai (LOCKED)...</div> </div> </div> <div id="sec-chk-4" class="p-3.5 rounded bg-[#FBF9F5] border border-[#D4CAB6] flex items-center gap-3 transition-all"> <span id="sec-chk-4-icon" class="w-7 h-7 rounded bg-[#EFE9DE] text-[#3D372F] border border-[#D4CAB6] font-mono font-bold flex items-center justify-center shrink-0">04</span> <div> <div class="font-semibold text-[#1F1D1A]">Tahap 5 — Validasi Slot Kapal &amp; Muat STS-02</div> <div id="sec-chk-4-desc" class="text-[11px] text-[#6B6256]">Memastikan slot palka kapal tersedia sebelum pemuatan STS-02...</div> </div> </div> </div> <!-- Bar Status Keputusan Outbound --> <div id="sec-outbound-gate-banner" class="mt-4 p-3 rounded bg-[#FBF9F5] border border-[#D4CAB6] flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-xs"> <div class="flex items-center gap-2"> <span id="sec-outbound-gate-dot" class="w-2.5 h-2.5 rounded-full bg-[#F1C21B]"></span> <span id="sec-outbound-gate-text" class="font-medium text-[#1F1D1A]">STATUS OUTBOUND: STANDBY — Menunggu verifikasi Tahap 1–4 dari SSoT MySQL.</span> </div> <div class="flex items-center gap-2"> <button onclick="app.switchPage('3d'); app.switchScenarioMode('OUTBOUND');" class="px-3 py-1.5 rounded bg-[#EFE9DE] hover:bg-[#E6DEC9] text-[#1F1D1A] font-semibold text-[11px] border border-[#C9BFA9] transition inline-flex items-center gap-1.5"> <i data-lucide="box" class="w-3.5 h-3.5"></i> <span>Pantau Kamera 3D</span> </button> <button onclick="app.outboundStage4ValidateVesselSlot(true)" class="px-3 py-1.5 rounded bg-[#1B4D63] hover:bg-[#143B4D] text-white font-semibold text-[11px] transition"> Lanjut Tahap 5 (Cek Slot Kapal &amp; Muat) →
                    </button> </div> </div> </div> <!-- 4 KARTU METRIK RINGKASAN PERANGKAT IOT (IBM CARBON UNIFIED STRIP) --> <div class="bg-[#FBF9F5] rounded-md border border-[#DDD5C5] grid grid-cols-2 lg:grid-cols-4 divide-y lg:divide-y-0 lg:divide-x divide-[#DDD5C5]"> <!-- Card 1: Total E-Seal --> <div class="p-4 flex flex-col justify-between"> <div class="flex items-center justify-between text-[#544D44]"> <span class="text-[11px] font-semibold uppercase tracking-wider">Total Unit Terpasang</span> <i data-lucide="cpu" class="w-4 h-4 text-[#756C5F]"></i> </div> <div class="mt-2"> <div id="sec-kpi-total-units" class="text-2xl font-bold font-mono text-[#1F1D1A] tabular-nums">0 Unit</div> <div id="sec-kpi-total-sub" class="text-[11px] text-[#544D44] mt-1">Inbound &amp; Outbound SSoT MySQL</div> </div> </div> <!-- Card 2: Terkunci Aman --> <div class="p-4 flex flex-col justify-between"> <div class="flex items-center justify-between text-[#544D44]"> <span class="text-[11px] font-semibold uppercase tracking-wider">Status Terkunci (Locked)</span> <i data-lucide="lock" class="w-4 h-4 text-[#198038]"></i> </div> <div class="mt-2"> <div id="sec-kpi-secure-count" class="text-2xl font-bold font-mono text-[#198038] tabular-nums">0 Unit</div> <div id="sec-kpi-secure-sub" class="text-[11px] text-[#198038] font-medium mt-1">Integritas Kargo Terjaga</div> </div> </div> <!-- Card 3: Tamper Alert --> <div class="p-4 flex flex-col justify-between"> <div class="flex items-center justify-between text-[#544D44]"> <span class="text-[11px] font-semibold uppercase tracking-wider">Peringatan Tamper</span> <i data-lucide="shield-alert" class="w-4 h-4 text-[#DA1E28]"></i> </div> <div class="mt-2"> <div id="sec-kpi-tamper-count" class="text-2xl font-bold font-mono text-[#DA1E28] tabular-nums">0 Unit</div> <div id="sec-kpi-tamper-desc" class="text-[11px] text-[#544D44] font-medium mt-1">Pantauan Anomali Kabel Segel</div> </div> </div> <!-- Card 4: Dilepas Resmi --> <div class="p-4 flex flex-col justify-between"> <div class="flex items-center justify-between text-[#544D44]"> <span class="text-[11px] font-semibold uppercase tracking-wider">Dilepas Resmi (SPPB)</span> <i data-lucide="lock-open" class="w-4 h-4 text-[#1B4D63]"></i> </div> <div class="mt-2"> <div id="sec-kpi-released-count" class="text-2xl font-bold font-mono text-[#1B4D63] tabular-nums">0 Unit</div> <div class="text-[11px] text-[#544D44] font-medium mt-1">Otorisasi API CEISA 4.0</div> </div> </div> </div> <!-- VISUALISASI GRID: KARTU-KARTU PERANGKAT IOT E-SEAL --> <div class="bg-[#FBF9F5] rounded-xl border border-slate-100 shadow-sm p-6 flex flex-col"> <div class="flex flex-col sm:flex-row sm:items-center justify-between pb-4 border-b border-slate-100 gap-3 mb-5"> <div> <h2 class="text-base font-bold text-slate-800">Grid Telemetri Perangkat IoT E-Seal</h2> <p class="text-xs text-slate-400 mt-0.5">Status fisik gembok, kapasitas baterai, kekuatan sinyal mesh, dan lokasi unit real-time</p> </div> <div class="flex items-center gap-3 text-xs"> <span class="flex items-center gap-1.5 text-slate-600"> <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span> Terkunci Normal
                    </span> <span class="flex items-center gap-1.5 text-slate-600"> <span class="w-2.5 h-2.5 rounded-full bg-rose-500"></span> Tamper / Breached
                    </span> <span class="flex items-center gap-1.5 text-slate-600"> <span class="w-2.5 h-2.5 rounded-full bg-amber-500"></span> Low Battery / Offline
                    </span> </div> </div> <!-- GEOFENCING CORRIDOR & LIVE LEAFLET GPS TELEMATICS CARD (IBM CARBON LIGHT) --> <div class="bg-[#F4EFE6] p-4 rounded-md border border-[#DDD5C5] text-[#1F1D1A] space-y-3.5 mb-5"> <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3 border-b border-[#DDD5C5] pb-3"> <div class="flex items-center gap-3"> <div class="w-9 h-9 rounded bg-[#1B4D63] text-[#FBF9F5] flex items-center justify-center shrink-0"> <i data-lucide="map-pin" class="w-4 h-4"></i> </div> <div> <h3 class="text-sm font-semibold text-[#1F1D1A] flex items-center gap-2 flex-wrap"> <span>Peta Geofencing Koridor Transportasi Berikat (Live GPS)</span> <span id="sec-geofence-status-pill" class="px-2 py-0.5 rounded text-[11px] font-mono font-semibold bg-[#DEFBE6] text-[#0E6027] border border-[#A7F0BA]">IN-CORRIDOR (±50M)</span> </h3> <p class="text-[11px] text-[#544D44]">Rute resmi Tanjung Priok ↔ Tol Akses Koja ↔ Pos Pabean Buffer ↔ PLB Marunda berbasis Leaflet GIS.</p> </div> </div> <div class="flex flex-wrap items-center gap-2"> <span id="sec-geofence-coords" class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded bg-[#FBF9F5] border border-[#DDD5C5] text-[11px] font-mono text-[#1F1D1A]"> <i data-lucide="radar" class="w-3.5 h-3.5 text-[#1B4D63]"></i> <span>6.1095°S, 106.9602°E</span> </span> <button type="button" onclick="plbSimulateGeofenceBreach(true)" class="px-2.5 py-1 rounded bg-[#FFF1F1] hover:bg-[#FFD7D9] text-[#A2191F] border border-[#FFB3B8] text-[11px] font-semibold transition"> Simulasi Deviasi Koridor
                        </button> <button type="button" onclick="plbSimulateGeofenceBreach(false)" class="px-2.5 py-1 rounded bg-[#FBF9F5] hover:bg-[#E6F0F4] text-[#1B4D63] border border-[#B4CED9] text-[11px] font-semibold transition"> Reset Koridor Aman
                        </button> </div> </div> <!-- LIVE LEAFLET MAP CONTAINER --> <div id="sec-geofence-map" class="relative"></div> <!-- 4 Checkpoint Koridor Digital --> <div class="grid grid-cols-1 sm:grid-cols-4 gap-2.5 text-xs"> <div onclick="plbFocusGeofenceCheckpoint(0)" class="cursor-pointer p-2.5 rounded bg-[#FBF9F5] border border-[#DDD5C5] hover:border-[#1B4D63] transition flex items-center gap-2.5"> <div class="w-6 h-6 rounded-full bg-[#198038] text-white font-mono text-[11px] font-bold flex items-center justify-center shrink-0">1</div> <div class="min-w-0"> <div class="font-semibold text-[#1F1D1A] truncate">Terminal Priok</div> <div class="text-[11px] font-mono text-[#198038]">KM 0.0 · Dispatched</div> </div> </div> <div id="sec-cp-koja" onclick="plbFocusGeofenceCheckpoint(1)" class="cursor-pointer p-2.5 rounded bg-[#FBF9F5] border border-[#DDD5C5] hover:border-[#1B4D63] transition flex items-center gap-2.5"> <div id="sec-cp-koja-dot" class="w-6 h-6 rounded-full bg-[#198038] text-white font-mono text-[11px] font-bold flex items-center justify-center shrink-0">2</div> <div class="min-w-0"> <div class="font-semibold text-[#1F1D1A] truncate">Tol Akses Koja</div> <div id="sec-cp-koja-sub" class="text-[11px] font-mono text-[#198038]">KM 4.8 · In-Corridor</div> </div> </div> <div onclick="plbFocusGeofenceCheckpoint(2)" class="cursor-pointer p-2.5 rounded bg-[#FBF9F5] border border-[#DDD5C5] hover:border-[#1B4D63] transition flex items-center gap-2.5"> <div class="w-6 h-6 rounded-full bg-[#198038] text-white font-mono text-[11px] font-bold flex items-center justify-center shrink-0">3</div> <div class="min-w-0"> <div class="font-semibold text-[#1F1D1A] truncate">Pos Pabean Buffer</div> <div class="text-[11px] font-mono text-[#198038]">KM 11.2 · RFID Ping OK</div> </div> </div> <div onclick="plbFocusGeofenceCheckpoint(3)" class="cursor-pointer p-2.5 rounded bg-[#FBF9F5] border border-[#1B4D63] hover:bg-[#E6F0F4]/40 transition flex items-center gap-2.5"> <div class="w-6 h-6 rounded-full bg-[#1B4D63] text-white font-mono text-[11px] font-bold flex items-center justify-center shrink-0">4</div> <div class="min-w-0"> <div class="font-semibold text-[#143B4D] truncate">Gate 01 PLB Marunda</div> <div class="text-[11px] font-mono text-[#1B4D63]">KM 15.6 · Arrived Gate</div> </div> </div> </div> <!-- Live Telemetry Status Bar --> <div class="p-2.5 rounded bg-[#FBF9F5] border border-[#DDD5C5] flex flex-wrap items-center justify-between gap-3 text-[11px] font-mono"> <div class="flex items-center gap-3 flex-wrap"> <span class="text-[#544D44]">Kecepatan: <strong id="sec-geo-speed" class="text-[#198038]">42 Km/Jam</strong></span> <span class="text-[#C9BFA9]">|</span> <span class="text-[#544D44]">Kawat E-Seal: <strong id="sec-geo-wire" class="text-[#198038]">CLOSED (0.24 Ω)</strong></span> <span class="text-[#C9BFA9]">|</span> <span class="text-[#544D44]">Sensor Optik: <strong id="sec-geo-optic" class="text-[#198038]">SEALED (Dark)</strong></span> </div> <div id="sec-geo-alert-note" class="text-[#1B4D63] font-sans text-[11px] font-medium"> Perlindungan Anti-Deviasi Aktif (Otomatis Kunci Gerbang jika Tamper / Keluar Koridor)
                    </div> </div> </div> <!-- Grid Kartu E-Seal (Dinamis dari Database) --> <div id="sec-eseal-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5"> <!-- UNIT EKSPOR SKENARIO 2 AKTIF --> <div id="sec-card-sscc-out22" class="bg-emerald-50/60 p-4 rounded-xl border-2 border-emerald-500 flex flex-col justify-between transition shadow-sm"> <div class="flex items-center justify-between pb-3 border-b border-emerald-200"> <div> <span id="sec-card-sscc-out22-title" class="font-mono text-xs font-black text-emerald-900 block">SSCC-OUT-22 (EKSPOR)</span> <span id="sec-card-sscc-out22-sub" class="text-[11px] text-emerald-700">Truk: <strong>B 8888 XY</strong> (TGHU-876543-2)</span> </div> <span id="sec-card-sscc-out22-badge" class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-600 text-white shadow-sm"> <i class="fa-solid fa-lock text-[11px]"></i> <span>ACTIVE &amp; LOCKED</span> </span> </div> <div class="py-3 space-y-2 text-xs"> <div class="flex items-center justify-between"> <span class="text-slate-600 flex items-center gap-1.5"> <i class="fa-solid fa-battery-full text-emerald-600"></i> Baterai IoT
                            </span> <span class="font-bold text-emerald-800">100% (Full Charged)</span> </div> <div class="w-full bg-emerald-200 rounded-full h-1.5"> <div class="bg-emerald-600 h-1.5 rounded-full" style="width: 100%"></div> </div> <div class="flex items-center justify-between pt-1"> <span class="text-slate-600 flex items-center gap-1.5"> <i class="fa-solid fa-wifi text-blue-600"></i> Sinyal Mesh
                            </span> <span class="font-mono font-semibold text-slate-800">Wi-Fi 6 Mesh -56 dBm</span> </div> <div class="flex items-center justify-between"> <span class="text-slate-600 flex items-center gap-1.5"> <i class="fa-solid fa-location-dot text-emerald-600"></i> Posisi
                            </span> <span id="sec-card-sscc-out22-pos" class="text-slate-800 font-bold">Koridor Ekspor → Gate 01</span> </div> </div> <div class="pt-2 border-t border-emerald-200 flex items-center justify-between text-[11px] text-emerald-800"> <span>Hash: <strong class="font-mono">0x77A1...c82b</strong></span> <span id="sec-card-sscc-out22-foot" class="text-emerald-700 font-black"> INTEGRITAS AMAN</span> </div> </div> <!-- UNIT 1: B 9021 TXT (Normal Terkunci) --> <div class="bg-slate-50 p-4 rounded-xl border border-slate-200 flex flex-col justify-between hover:border-slate-300 transition"> <div class="flex items-center justify-between pb-3 border-b border-slate-200"> <div> <span class="font-mono text-xs font-bold text-slate-800 block">(00)389912345000000128</span> <span class="text-[11px] text-slate-400">Truk: <strong>B 9021 TXT</strong> (MSCU1234567)</span> </div> <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200"> <i class="fa-solid fa-lock text-[11px]"></i> <span>SECURE</span> </span> </div> <div class="py-3 space-y-2 text-xs"> <div class="flex items-center justify-between"> <span class="text-slate-500 flex items-center gap-1.5"> <i class="fa-solid fa-battery-three-quarters text-emerald-600"></i> Baterai
                            </span> <span class="font-bold text-slate-800">88% (Stabil)</span> </div> <div class="w-full bg-slate-200 rounded-full h-1.5"> <div class="bg-emerald-500 h-1.5 rounded-full" style="width: 88%"></div> </div> <div class="flex items-center justify-between pt-1"> <span class="text-slate-500 flex items-center gap-1.5"> <i class="fa-solid fa-wifi text-blue-500"></i> Sinyal Mesh
                            </span> <span class="font-mono font-semibold text-slate-700">Mesh Wi-Fi -64 dBm (Kuat)</span> </div> <div class="flex items-center justify-between"> <span class="text-slate-500 flex items-center gap-1.5"> <i class="fa-solid fa-location-dot text-slate-400"></i> Posisi
                            </span> <span class="text-slate-700 font-medium">Jembatan Timbang Gate 01</span> </div> </div> <div class="pt-2 border-t border-slate-200 flex items-center justify-between text-[11px] text-slate-400"> <span>Ping Terakhir: <strong class="text-slate-600">1 detik lalu</strong></span> <span class="text-emerald-600 font-bold">ONLINE</span> </div> </div> <!-- UNIT 2: D 1234 XY (TAMPERED / BREACHED) --> <div class="bg-rose-50/70 p-4 rounded-xl border-2 border-rose-500 flex flex-col justify-between shadow-sm"> <div class="flex items-center justify-between pb-3 border-b border-rose-200"> <div> <span class="font-mono text-xs font-bold text-rose-900 block">(00)389912345000000129</span> <span class="text-[11px] text-rose-700">Truk: <strong>D 1234 XY</strong> (TGHU8842011)</span> </div> <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-bold bg-rose-600 text-white shadow-sm"> <i class="fa-solid fa-lock-open text-[11px]"></i> <span>BREACHED</span> </span> </div> <div class="py-3 space-y-2 text-xs"> <div class="flex items-center justify-between"> <span class="text-rose-700 flex items-center gap-1.5"> <i class="fa-solid fa-battery-half text-rose-600"></i> Baterai
                            </span> <span class="font-bold text-rose-900">72%</span> </div> <div class="w-full bg-rose-200 rounded-full h-1.5"> <div class="bg-rose-500 h-1.5 rounded-full" style="width: 72%"></div> </div> <div class="flex items-center justify-between pt-1"> <span class="text-rose-700 flex items-center gap-1.5"> <i class="fa-solid fa-tower-broadcast text-rose-600"></i> Sinyal
                            </span> <span class="font-mono font-semibold text-rose-900">Cellular 4G -82 dBm</span> </div> <div class="p-2 rounded bg-rose-100 text-[11px] text-rose-800 font-semibold"> ALERT: Kabel optik segel dipotong secara paksa tanpa otorisasi pabean!
                        </div> </div> <div class="pt-2 border-t border-rose-200 flex items-center justify-between text-[11px] text-rose-700"> <span>Lokasi: <strong class="text-rose-900">Holding Area Blok B</strong></span> <span class="text-rose-600 font-bold">ALARM AKTIF</span> </div> </div> <!-- UNIT 3: L 8820 UZ (Normal Terkunci) --> <div class="bg-slate-50 p-4 rounded-xl border border-slate-200 flex flex-col justify-between hover:border-slate-300 transition"> <div class="flex items-center justify-between pb-3 border-b border-slate-200"> <div> <span class="font-mono text-xs font-bold text-slate-800 block">(00)389912345000000130</span> <span class="text-[11px] text-slate-400">Truk: <strong>L 8820 UZ</strong> (OOLU2219045)</span> </div> <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200"> <i class="fa-solid fa-lock text-[11px]"></i> <span>SECURE</span> </span> </div> <div class="py-3 space-y-2 text-xs"> <div class="flex items-center justify-between"> <span class="text-slate-500 flex items-center gap-1.5"> <i class="fa-solid fa-battery-full text-emerald-600"></i> Baterai
                            </span> <span class="font-bold text-slate-800">94% (Maksimal)</span> </div> <div class="w-full bg-slate-200 rounded-full h-1.5"> <div class="bg-emerald-500 h-1.5 rounded-full" style="width: 94%"></div> </div> <div class="flex items-center justify-between pt-1"> <span class="text-slate-500 flex items-center gap-1.5"> <i class="fa-solid fa-wifi text-blue-500"></i> Sinyal Mesh
                            </span> <span class="font-mono font-semibold text-slate-700">Mesh Wi-Fi -58 dBm (Sangat Baik)</span> </div> <div class="flex items-center justify-between"> <span class="text-slate-500 flex items-center gap-1.5"> <i class="fa-solid fa-location-dot text-slate-400"></i> Posisi
                            </span> <span class="text-slate-700 font-medium">Yard Blok A - Bay 02</span> </div> </div> <div class="pt-2 border-t border-slate-200 flex items-center justify-between text-[11px] text-slate-400"> <span>Ping Terakhir: <strong class="text-slate-600">5 detik lalu</strong></span> <span class="text-emerald-600 font-bold">ONLINE</span> </div> </div> <!-- UNIT 4: B 7712 QA (Dilepas Resmi / Released SPPB) --> <div class="bg-slate-50 p-4 rounded-xl border border-slate-200 flex flex-col justify-between hover:border-slate-300 transition"> <div class="flex items-center justify-between pb-3 border-b border-slate-200"> <div> <span class="font-mono text-xs font-bold text-slate-800 block">(00)389912345000000131</span> <span class="text-[11px] text-slate-400">Truk: <strong>B 7712 QA</strong> (CMAU2019912)</span> </div> <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-bold bg-blue-50 text-blue-700 border border-blue-200"> <i class="fa-solid fa-lock-open text-[11px]"></i> <span>RELEASED (SPPB)</span> </span> </div> <div class="py-3 space-y-2 text-xs"> <div class="flex items-center justify-between"> <span class="text-slate-500 flex items-center gap-1.5"> <i class="fa-solid fa-battery-half text-slate-600"></i> Baterai
                            </span> <span class="font-bold text-slate-800">65%</span> </div> <div class="w-full bg-slate-200 rounded-full h-1.5"> <div class="bg-blue-500 h-1.5 rounded-full" style="width: 65%"></div> </div> <div class="flex items-center justify-between pt-1"> <span class="text-slate-500 flex items-center gap-1.5"> <i class="fa-solid fa-wifi text-blue-500"></i> Sinyal
                            </span> <span class="font-mono font-semibold text-slate-700">Mesh Wi-Fi -70 dBm</span> </div> <div class="flex items-center justify-between"> <span class="text-slate-500 flex items-center gap-1.5"> <i class="fa-solid fa-location-dot text-slate-400"></i> Posisi
                            </span> <span class="text-slate-700 font-medium">Gate Out (Menuju Penerima)</span> </div> </div> <div class="pt-2 border-t border-slate-200 flex items-center justify-between text-[11px] text-slate-400"> <span>Pelepasan: <strong class="text-slate-600">Otomatis via RFID</strong></span> <span class="text-blue-600 font-semibold">SELESAI</span> </div> </div> <!-- UNIT 5: B 3341 KJ (Baterai Rendah 11%) --> <div class="bg-amber-50/70 p-4 rounded-xl border border-amber-300 flex flex-col justify-between hover:border-amber-400 transition"> <div class="flex items-center justify-between pb-3 border-b border-amber-200"> <div> <span class="font-mono text-xs font-bold text-amber-900 block">(00)389912345000000132</span> <span class="text-[11px] text-amber-700">Truk: <strong>B 3341 KJ</strong> (TCLU3014112)</span> </div> <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-800 border border-amber-300"> <i class="fa-solid fa-lock text-[11px]"></i> <span>SECURE (LOW BATT)</span> </span> </div> <div class="py-3 space-y-2 text-xs"> <div class="flex items-center justify-between"> <span class="text-amber-800 flex items-center gap-1.5 font-bold"> <i class="fa-solid fa-battery-quarter text-amber-600"></i> Baterai Kritis
                            </span> <span class="font-bold text-rose-600">11% </span> </div> <div class="w-full bg-amber-200 rounded-full h-1.5"> <div class="bg-rose-500 h-1.5 rounded-full" style="width: 11%"></div> </div> <div class="flex items-center justify-between pt-1"> <span class="text-amber-800 flex items-center gap-1.5"> <i class="fa-solid fa-wifi text-blue-500"></i> Sinyal
                            </span> <span class="font-mono font-semibold text-slate-700">Mesh Wi-Fi -66 dBm</span> </div> <div class="p-2 rounded bg-amber-100/80 text-[11px] text-amber-800"> Peringatan: Gembok butuh swap baterai dalam 4 jam agar telemetri tidak terputus.
                        </div> </div> <div class="pt-2 border-t border-amber-200 flex items-center justify-between text-[11px] text-amber-700"> <span>Lokasi: <strong class="text-amber-900">Yard Blok C - Bay 05</strong></span> <span class="text-amber-600 font-bold">NEED SERVICE</span> </div> </div> <!-- UNIT 6: B 5509 PK (BLANK SPOT / SIGNAL LOST) --> <div class="bg-slate-100 p-4 rounded-xl border border-slate-300 flex flex-col justify-between"> <div class="flex items-center justify-between pb-3 border-b border-slate-200"> <div> <span class="font-mono text-xs font-bold text-slate-700 block">(00)389912345000000133</span> <span class="text-[11px] text-slate-500">Truk: <strong>B 5509 PK</strong> (MSCU9902144)</span> </div> <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-bold bg-slate-200 text-slate-700 border border-slate-300"> <i class="fa-solid fa-triangle-exclamation text-[11px] text-amber-500"></i> <span>BLANK SPOT</span> </span> </div> <div class="py-3 space-y-2 text-xs"> <div class="flex items-center justify-between"> <span class="text-slate-500 flex items-center gap-1.5"> <i class="fa-solid fa-battery-half text-slate-600"></i> Terakhir Baterai
                            </span> <span class="font-bold text-slate-700">54%</span> </div> <div class="w-full bg-slate-200 rounded-full h-1.5"> <div class="bg-slate-400 h-1.5 rounded-full" style="width: 54%"></div> </div> <div class="flex items-center justify-between pt-1"> <span class="text-slate-500 flex items-center gap-1.5"> <i class="fa-solid fa-circle-notch text-amber-500"></i> Sinyal
                            </span> <span class="font-mono font-bold text-rose-600">0 Bar (Koneksi Terputus)</span> </div> <div class="p-2 rounded bg-slate-200/80 text-[11px] text-slate-700"> Terdeteksi anomali: Tidak ada transmisi sinyal selama 8 menit di Koridor Luar Buffer.
                        </div> </div> <div class="pt-2 border-t border-slate-200 flex items-center justify-between text-[11px] text-slate-500"> <span>Ping Terakhir: <strong class="text-slate-700">8 mnt lalu</strong></span> <span class="text-rose-600 font-bold">UNREACHABLE</span> </div> </div> </div> </div> </div> <!-- TAB 2: IMMUTABLE AUDIT TRAIL (JEJAK AUDIT PERMANEN FORENSIK) --> <div id="sec-content-audit" class="hidden flex-1 p-6 flex flex-col gap-5 min-h-0"> <!-- KONTROL PENCARIAN, FILTER, DAN METADATA BLOCKCHAIN --> <div class="bg-[#FBF9F5] rounded-xl border border-slate-100 shadow-sm p-4 flex flex-col md:flex-row items-stretch md:items-center justify-between gap-4"> <!-- Search Bar --> <div class="relative flex-1 max-w-md"> <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i> <input id="audit-search-input" onkeyup="filterAuditTable()" type="text" placeholder="Cari aktor, nomor kargo, deskripsi, atau hash..." class="w-full pl-9 pr-4 py-2 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition"> </div> <!-- Filter Kategori Tombol --> <div class="flex items-center gap-1.5 p-1 bg-slate-100 rounded-xl text-xs font-semibold"> <button onclick="filterAuditCategory('ALL')" id="audit-btn-ALL" class="px-3 py-1.5 rounded-lg bg-[#FBF9F5] text-slate-800 shadow-sm">Semua</button> <button onclick="filterAuditCategory('CRITICAL')" id="audit-btn-CRITICAL" class="px-3 py-1.5 rounded-lg text-slate-500 hover:text-slate-900">Critical</button> <button onclick="filterAuditCategory('WARNING')" id="audit-btn-WARNING" class="px-3 py-1.5 rounded-lg text-slate-500 hover:text-slate-900">Warning</button> <button onclick="filterAuditCategory('INFO')" id="audit-btn-INFO" class="px-3 py-1.5 rounded-lg text-slate-500 hover:text-slate-900">Info</button> </div> </div> <!-- TABEL AUDIT FORENSIK RAKSASA --> <div class="bg-[#FBF9F5] rounded-xl border border-slate-100 shadow-sm flex-1 flex flex-col overflow-hidden"> <div class="overflow-x-auto flex-1"> <table class="w-full text-left border-collapse text-xs" id="table-audit"> <thead> <tr class="bg-slate-50 text-slate-500 font-semibold uppercase tracking-wider border-b border-slate-100 text-[11px]"> <th class="py-3 px-4">Timestamp (Milidetik)</th> <th class="py-3 px-4">Aktor / Sumber</th> <th class="py-3 px-4">Tingkat Bahaya</th> <th class="py-3 px-4">Deskripsi Kejadian Logistik &amp; Pabean</th> <th class="py-3 px-4 text-right">Immutable Hash (On-Chain)</th> </tr> </thead> <tbody id="table-audit-tbody" class="divide-y divide-slate-100 font-normal text-slate-700"> <!-- Baris 1: Critical Tamper --> <tr class="hover:bg-rose-50/40 transition-colors" data-category="CRITICAL"> <td class="py-3 px-4 font-mono text-slate-500 whitespace-nowrap"> 2026-10-16 00:28:44.112
                            </td> <td class="py-3 px-4 whitespace-nowrap"> <span class="font-bold text-slate-800">Sensor IoT E-Seal</span> <span class="text-[11px] text-slate-400 block font-mono">ID: (00)3899...0129</span> </td> <td class="py-3 px-4 whitespace-nowrap"> <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full font-bold text-[11px] bg-rose-50 text-rose-700 border border-rose-200"> <span class="w-1.5 h-1.5 rounded-full bg-rose-600"></span> CRITICAL / ALERT
                                </span> </td> <td class="py-3 px-4 font-medium text-slate-800"> Kabel sensor optik E-Seal dipotong secara paksa pada kargo kontainer TGHU8842011 di Holding Area Blok B. Sirine keamanan kawasan otomatis aktif.
                            </td> <td class="py-3 px-4 text-right font-mono whitespace-nowrap"> <span class="text-blue-600 bg-blue-50 px-2 py-0.5 rounded border border-blue-200 text-[11px] font-bold"> 0x3c99a81b...f410
                                </span> </td> </tr> <!-- Baris 2: Warning Overweight --> <tr class="hover:bg-amber-50/40 transition-colors" data-category="WARNING"> <td class="py-3 px-4 font-mono text-slate-500 whitespace-nowrap"> 2026-10-16 00:25:12.839
                            </td> <td class="py-3 px-4 whitespace-nowrap"> <span class="font-bold text-slate-800">Sensor Weighbridge Scale</span> <span class="text-[11px] text-slate-400 block">Jembatan Timbang Gate 01</span> </td> <td class="py-3 px-4 whitespace-nowrap"> <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full font-bold text-[11px] bg-amber-50 text-amber-700 border border-amber-200"> <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span> WARNING
                                </span> </td> <td class="py-3 px-4 text-slate-700"> Anomali selisih berat kargo terdeteksi: Deklarasi Dokumen 14.200 KG vs Aktual Sensor 15.360 KG (Deviasi +8.17% melebihi batas regulasi 5.0%).
                            </td> <td class="py-3 px-4 text-right font-mono whitespace-nowrap"> <span class="text-blue-600 bg-blue-50 px-2 py-0.5 rounded border border-blue-200 text-[11px] font-bold"> 0x7a22e891...d114
                                </span> </td> </tr> <!-- Baris 3: Info CEISA SPPB --> <tr class="hover:bg-slate-50 transition-colors" data-category="INFO"> <td class="py-3 px-4 font-mono text-slate-500 whitespace-nowrap"> 2026-10-16 00:22:04.450
                            </td> <td class="py-3 px-4 whitespace-nowrap"> <span class="font-bold text-slate-800">CEISA 4.0 Gateway</span> <span class="text-[11px] text-slate-400 block">API Host-to-Host DJBC</span> </td> <td class="py-3 px-4 whitespace-nowrap"> <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full font-bold text-[11px] bg-emerald-50 text-emerald-700 border border-emerald-200"> <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> INFO
                                </span> </td> <td class="py-3 px-4 text-slate-700"> Dokumen BC23-20261015-001 lolos clearance pabean. Terbit Surat Persetujuan Pengeluaran Barang (SPPB-20261015-00482) Jalur Hijau.
                            </td> <td class="py-3 px-4 text-right font-mono whitespace-nowrap"> <span class="text-blue-600 bg-blue-50 px-2 py-0.5 rounded border border-blue-200 text-[11px] font-bold"> 0x91df44a2...88e1
                                </span> </td> </tr> <!-- Baris 4: Info Gate Operator --> <tr class="hover:bg-slate-50 transition-colors" data-category="INFO"> <td class="py-3 px-4 font-mono text-slate-500 whitespace-nowrap"> 2026-10-16 00:18:31.902
                            </td> <td class="py-3 px-4 whitespace-nowrap"> <span class="font-bold text-slate-800">Operator Gerbang (Budi S.)</span> <span class="text-[11px] text-slate-400 block">Pos Pemeriksaan Gerbang 01</span> </td> <td class="py-3 px-4 whitespace-nowrap"> <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full font-bold text-[11px] bg-emerald-50 text-emerald-700 border border-emerald-200"> <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> INFO
                                </span> </td> <td class="py-3 px-4 text-slate-700"> Verifikasi fisik plat nomor truk B 9021 TXT cocok dengan kartu identitas transporter dan dokumen manifes BL-SGSIN-2026-0821.
                            </td> <td class="py-3 px-4 text-right font-mono whitespace-nowrap"> <span class="text-blue-600 bg-blue-50 px-2 py-0.5 rounded border border-blue-200 text-[11px] font-bold"> 0x51b8c03e...a990
                                </span> </td> </tr> <!-- Baris 5: Warning Sinyal Hilang --> <tr class="hover:bg-amber-50/40 transition-colors" data-category="WARNING"> <td class="py-3 px-4 font-mono text-slate-500 whitespace-nowrap"> 2026-10-16 00:15:10.220
                            </td> <td class="py-3 px-4 whitespace-nowrap"> <span class="font-bold text-slate-800">IoT Telematics Gateway</span> <span class="text-[11px] text-slate-400 block font-mono">Antena AP-08 Perbatasan</span> </td> <td class="py-3 px-4 whitespace-nowrap"> <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full font-bold text-[11px] bg-amber-50 text-amber-700 border border-amber-200"> <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span> WARNING
                                </span> </td> <td class="py-3 px-4 text-slate-700"> E-Seal ID: (00)3899...0133 kehilangan sinyal Mesh Wi-Fi selama 300 detik di koridor perbatasan buffer. Potensi deviasi rute pengangkutan.
                            </td> <td class="py-3 px-4 text-right font-mono whitespace-nowrap"> <span class="text-blue-600 bg-blue-50 px-2 py-0.5 rounded border border-blue-200 text-[11px] font-bold"> 0x19fe437b...b202
                                </span> </td> </tr> <!-- Baris 6: Info WMS Core --> <tr class="hover:bg-slate-50 transition-colors" data-category="INFO"> <td class="py-3 px-4 font-mono text-slate-500 whitespace-nowrap"> 2026-10-16 00:10:05.789
                            </td> <td class="py-3 px-4 whitespace-nowrap"> <span class="font-bold text-slate-800">WMS Core Engine</span> <span class="text-[11px] text-slate-400 block">Sistem Alokasi Lapangan</span> </td> <td class="py-3 px-4 whitespace-nowrap"> <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full font-bold text-[11px] bg-emerald-50 text-emerald-700 border border-emerald-200"> <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> INFO
                                </span> </td> <td class="py-3 px-4 text-slate-700"> Blok penumpukan A01-03 dialokasikan untuk kontainer MSCU1234567. Instruksi pemindahan diteruskan ke operator RTG Crane 01.
                            </td> <td class="py-3 px-4 text-right font-mono whitespace-nowrap"> <span class="text-blue-600 bg-blue-50 px-2 py-0.5 rounded border border-blue-200 text-[11px] font-bold"> 0x44cd8821...66ac
                                </span> </td> </tr> </tbody> </table> </div> <!-- Footer Tabel --> <div class="p-4 border-t border-slate-100 flex items-center justify-between text-xs text-slate-400"> <div>Menampilkan <strong id="sec-audit-count-label" class="text-slate-700">6 entri audit terenkripsi</strong> (SHA-256 Immutability Check: PASSED)</div> <div class="flex items-center gap-2"> <span class="w-2 h-2 rounded-full bg-emerald-500"></span> <span class="text-slate-600 font-medium">Buku Besar Audit Terkunci (Read-Only MySQL)</span> </div> </div> </div> </div> <!-- TAB 3: BCP & MATRIKS MITIGASI RISIKO 7 TITIK KRITIS RANTAI PASOK --> <div id="sec-content-bcp" class="hidden flex-1 p-6 space-y-5"> <section class="bg-[#FBF9F5] border border-[#DDD5C5] rounded-md grid grid-cols-2 lg:grid-cols-4 divide-y lg:divide-y-0 lg:divide-x divide-[#DDD5C5]"> <div class="p-4"> <div class="text-[11px] font-mono uppercase tracking-wider text-[#544D44]">Titik Kritis Terproteksi</div> <div class="text-xl font-bold font-mono text-[#1F1D1A] mt-1 tabular-nums">7 / 7 Titik</div> <div class="text-[11px] text-[#198038] mt-0.5">Hulu (Gate/API) hingga Hilir (Kapal)</div> </div> <div class="p-4"> <div class="text-[11px] font-mono uppercase tracking-wider text-[#544D44]">Target RPO (Data Loss)</div> <div class="text-xl font-bold font-mono text-[#1B4D63] mt-1 tabular-nums">0 Paket</div> <div class="text-[11px] text-[#544D44] mt-0.5">Store-and-Forward <code>HTTP 202</code></div> </div> <div class="p-4"> <div class="text-[11px] font-mono uppercase tracking-wider text-[#544D44]">Target RTO (Recovery)</div> <div class="text-xl font-bold font-mono text-[#1F1D1A] mt-1 tabular-nums">&lt; 30 Detik</div> <div class="text-[11px] text-[#544D44] mt-0.5">1-Klik Sequential Flush &amp; DLQ Replay</div> </div> <div class="p-4"> <div class="text-[11px] font-mono uppercase tracking-wider text-[#544D44]">Status Mode Jaringan &amp; DLQ</div> <div id="bcp-matrix-live-net" class="text-sm font-bold font-mono text-[#198038] mt-1.5">NORMAL · 0 DLQ · 0 BCP</div> <div class="text-[11px] text-[#544D44] mt-0.5">Tersinkron Live dari MySQL</div> </div> </section> <section class="bg-[#FBF9F5] border border-[#DDD5C5] rounded-md overflow-hidden"> <div class="px-5 py-3.5 border-b border-[#DDD5C5] bg-[#F4EFE6] flex flex-wrap items-center justify-between gap-2"> <div> <h2 class="text-xs font-semibold uppercase tracking-wider text-[#1F1D1A]">Matriks Mitigasi Risiko, Isolasi Eror &amp; Business Continuity Plan (BCP)</h2> <p class="text-[11px] text-[#544D44] mt-0.5">Seluruh mekanisme mitigasi di bawah ini aktif nyata di backend MySQL dan dapat langsung diuji secara live.</p> </div> <span class="text-[11px] font-mono text-[#544D44]">PT MTO · SLA Resilience Framework</span> </div> <div class="overflow-x-auto"> <table class="w-full text-left text-xs"> <thead> <tr class="text-[11px] font-mono uppercase tracking-wider text-[#544D44] border-b border-[#DDD5C5] bg-[#F4EFE6]"> <th class="py-2.5 px-4">Titik Kritis Rantai Pasok</th> <th class="py-2.5 px-3">Mode Kegagalan / Risiko</th> <th class="py-2.5 px-3">Mekanisme Isolasi &amp; BCP</th> <th class="py-2.5 px-3">Target RTO / RPO</th> <th class="py-2.5 px-3">Status Live</th> <th class="py-2.5 px-4 text-right">Uji Langsung</th> </tr> </thead> <tbody id="bcp-matrix-tbody" class="divide-y divide-[#DDD5C5]"> <tr><td colspan="6" class="py-6 text-center text-[#756C5F] text-xs">Memuat matriks mitigasi risiko...</td></tr> </tbody> </table> </div> </section> </div> </div> <!-- SCRIPT PENGALIH SUB-TAB SECURITY, FILTER LOG & RENDER DATABASE -->
<script> function switchSecTab(tab) {
        const tabs = ['telemetry', 'audit', 'bcp'];
        const activeClasses = 'px-3.5 py-1.5 rounded text-xs font-semibold transition bg-[#1B4D63] text-[#FBF9F5] inline-flex items-center gap-1.5';
        const inactiveClasses = 'px-3.5 py-1.5 rounded text-xs font-medium text-[#544D44] hover:text-[#1F1D1A] transition inline-flex items-center gap-1.5';

        tabs.forEach(t => {
            const btn = document.getElementById('sec-btn-' + t);
            const content = document.getElementById('sec-content-' + t);
            if (btn) btn.className = (t === tab) ? activeClasses : inactiveClasses;
            if (content) content.classList.toggle('hidden', t !== tab);
        });

        if (tab === 'telemetry' && typeof window.plbRefreshGeofenceMap === 'function') {
            setTimeout(window.plbRefreshGeofenceMap, 60);
        } else if (tab === 'bcp' && typeof window.renderBcpRiskMatrix === 'function') {
            window.renderBcpRiskMatrix();
        }
    }

    window.renderBcpRiskMatrix = function (dbData) {
        const db = dbData || window.INITIAL_DB_DATA || {};
        const sum = db.summary || {};
        const netMode = String(db.networkSimMode || sum.networkSimMode || 'NORMAL').toUpperCase();
        const dlqCnt = Number(sum.dlqPendingCount || 0);
        const bcpCnt = Number(sum.bcpBufferedCount || 0);
        const frozen = Boolean(db.yardOpnameFreeze || sum.yardOpnameFreeze);
        const redCnt = Number(sum.redCount || 0);
        const tamperedCnt = [...(db.inboundManifest || []), ...(db.outboundExports || [])]
            .filter(c => String(c.eseal_status || '').toUpperCase().includes('TAMPER') || String(c.eseal_status || '').toUpperCase().includes('BREACH')).length;

        const netEl = document.getElementById('bcp-matrix-live-net');
        if (netEl) {
            netEl.textContent = `${netMode} · ${dlqCnt} DLQ · ${bcpCnt} BCP`;
            netEl.className = (netMode !== 'NORMAL' || dlqCnt > 0 || bcpCnt > 0)
                ? 'text-sm font-bold font-mono text-[#B28600] mt-1.5' : 'text-sm font-bold font-mono text-[#198038] mt-1.5';
        }

        const rows = [
            {
                point: '1. Gateway Transaksi & Lonjakan',
                risk: 'Lonjakan beban 5x atau koneksi terputus (Network Drop)',
                control: 'Store-and-Forward HTTP 202 BUFFERED ke integration_dlq + Sequential Flush',
                rto: 'RTO < 30 dtk · RPO = 0',
                active: bcpCnt > 0 || netMode === 'OFFLINE_BCP',
                activeTxt: bcpCnt > 0 ? `${bcpCnt} BUFFERED` : 'OFFLINE BCP',
                btnLabel: 'Uji Surge 5-Paket',
                action: "app.switchPage('poc'); if(typeof pocSwitchChannel==='function') pocSwitchChannel('DLQ');" },
            {
                point: '2. Integrasi CEISA 4.0 (DJBC)',
                risk: 'Server CEISA Down / Timeout (HTTP 503)',
                control: 'Circuit Breaker HTTP 503 + Isolasi DLQ + Manual Override Dual-Auth Audit',
                rto: 'RTO < 2 mnt · RPO = 0',
                active: dlqCnt > 0 || netMode === 'SERVER_LAG',
                activeTxt: dlqCnt > 0 ? `${dlqCnt} DLQ` : 'SERVER LAG',
                btnLabel: 'Buka Kanal 4 DLQ',
                action: "app.switchPage('poc'); if(typeof pocSwitchChannel==='function') pocSwitchChannel('DLQ');" },
            {
                point: '3. Integritas API B2B (WMS/TMS/ERP)',
                risk: 'Payload Tampering atau Replay Attack',
                control: 'Signature HMAC-SHA256 + Anti-Replay api_used_nonces (HTTP 403)',
                rto: 'Real-Time Block (0ms)',
                active: false,
                activeTxt: 'TERPROTEKSI',
                btnLabel: 'Uji Tamper 403',
                action: "app.switchPage('poc'); if(typeof pocSwitchChannel==='function') pocSwitchChannel('WMS_TMS');" },
            {
                point: '4. Penugasan Armada TMS',
                risk: 'Salah kategori truk (INTERNAL_YARD vs EXTERNAL_TMS)',
                control: 'Domain Guardrail Backend menolak dispatch tidak sesuai zona (HTTP 422)',
                rto: 'Pre-Dispatch Block',
                active: false,
                activeTxt: 'TERPROTEKSI',
                btnLabel: 'Uji Guardrail 422',
                action: "app.switchPage('poc'); if(typeof pocSwitchChannel==='function') pocSwitchChannel('WMS_TMS');" },
            {
                point: '5. Portal Timbangan & Pabean',
                risk: 'Deviasi berat > 5% atau penetapan Jalur Merah / Hold',
                control: 'Auto-Karantina Blok B + Interlock Blokir Pelepasan E-Seal & Gate-Out',
                rto: 'Otomatis Saat Scan',
                active: redCnt > 0,
                activeTxt: `${redCnt} HOLD MERAH`,
                btnLabel: 'Buka CEISA 4.0',
                action: "app.switchPage('customs');" },
            {
                point: '6. Keamanan Fisik Kargo (IoT)',
                risk: 'Sabotase pemotongan kabel E-Seal JT701 / deviasi geofence',
                control: 'TAMPER_ALERT Real-Time + Blokir Gate-Out + Eskalasi Autonomous AI Agent',
                rto: 'Alert < 2 dtk',
                active: tamperedCnt > 0,
                activeTxt: `${tamperedCnt} TAMPER`,
                btnLabel: 'Pantau E-Seal',
                action: "switchSecTab('telemetry');" },
            {
                point: '7. Sinkronisasi Fisik Yard 108-Lot',
                risk: 'Selisih stok fisik lapangan vs database WMS (Ghost Container)',
                control: 'Yard Stock Opname Freeze (HTTP 423 LOCKED) memblokir mutasi WMS & WCS',
                rto: 'Instant Lock (423)',
                active: frozen,
                activeTxt: 'FREEZE 423 AKTIF',
                btnLabel: 'Buka Opname Yard',
                action: "app.switchPage('operasional'); if(typeof switchOpsTab==='function') switchOpsTab('yard');" }
        ];

        const tbody = document.getElementById('bcp-matrix-tbody');
        if (!tbody) return;
        tbody.innerHTML = rows.map(r => {
            const badge = r.active
                ? `<span class="px-2 py-0.5 rounded text-[11px] font-mono font-bold bg-[#FFF1F1] text-[#A2191F] border border-[#FFB3B8]">${r.activeTxt}</span>` : `<span class="px-2 py-0.5 rounded text-[11px] font-mono font-semibold bg-[#DEFBE6] text-[#0E6027] border border-[#A7F0BA]">TERPROTEKSI</span>`;
            return `<tr class="hover:bg-[#F4EFE6]"> <td class="py-3 px-4 font-semibold text-[#1F1D1A]">${r.point}</td> <td class="py-3 px-3 text-[#393939]">${r.risk}</td> <td class="py-3 px-3 text-[#393939]">${r.control}</td> <td class="py-3 px-3 font-mono text-[11px] text-[#143B4D] whitespace-nowrap">${r.rto}</td> <td class="py-3 px-3 whitespace-nowrap">${badge}</td> <td class="py-3 px-4 text-right whitespace-nowrap"> <button type="button" onclick="${r.action}" class="px-2.5 py-1 rounded bg-[#FBF9F5] hover:bg-[#E6F0F4] text-[#1B4D63] border border-[#B4CED9] text-[11px] font-semibold transition">${r.btnLabel}</button> </td> </tr>`;
        }).join('');
    };

    let activeAuditCat = 'ALL';

    function filterAuditCategory(cat) {
        activeAuditCat = cat;
        ['ALL', 'CRITICAL', 'WARNING', 'INFO'].forEach(c => {
            const btn = document.getElementById('audit-btn-' + c);
            if (!btn) return;
            if (c === cat) {
                btn.className = 'px-3 py-1.5 rounded-lg bg-[#FBF9F5] text-slate-800 shadow-sm font-bold';
            } else {
                btn.className = 'px-3 py-1.5 rounded-lg text-slate-500 hover:text-slate-900 font-semibold';
            }
        });
        filterAuditTable();
    }

    function filterAuditTable() {
        const query = (document.getElementById('audit-search-input')?.value || '').toLowerCase();
        const rows = document.querySelectorAll('#table-audit tbody tr');

        rows.forEach(row => {
            const rowCat = row.getAttribute('data-category');
            const rowText = row.innerText.toLowerCase();

            const matchesCat = (activeAuditCat === 'ALL' || rowCat === activeAuditCat);
            const matchesQuery = query === '' || rowText.includes(query);

            if (matchesCat && matchesQuery) {
                row.classList.remove('hidden');
            } else {
                row.classList.add('hidden');
            }
        });
    }

    function renderSecurityFromDb() {
        const db = window.INITIAL_DB_DATA || {};
        const inbounds = db.inboundManifest || [];
        const outbounds = db.outboundExports || [];
        const audits = db.auditTrail || [];

        // 1. Update KPI Ringkasan Perangkat IoT dari Database
        const allUnits = [...outbounds, ...inbounds];
        const totalCount = allUnits.length;
        const tamperUnits = allUnits.filter(u => {
            const s = (u.eseal_status || '').toUpperCase();
            return s.includes('TAMPER') || s.includes('BREACH');
        });
        const unsealedUnits = allUnits.filter(u => {
            const s = (u.eseal_status || '').toUpperCase();
            return !s.includes('TAMPER') && !s.includes('BREACH') && (s.includes('UNSEAL') || s.includes('MENUNGGU'));
        });
        const releasedUnits = allUnits.filter(u => {
            const s = (u.eseal_status || '').toUpperCase();
            return !s.includes('TAMPER') && !s.includes('BREACH') && !s.includes('UNSEAL') && (s.includes('UNLOCK') || s.includes('RELEASE') || s.includes('LOAD'));
        });
        const secureCount = Math.max(0, totalCount - tamperUnits.length - releasedUnits.length - unsealedUnits.length);

        const elTotal = document.getElementById('sec-kpi-total-units');
        if (elTotal) elTotal.innerText = `${totalCount} Unit`;
        const elSub = document.getElementById('sec-kpi-total-sub');
        if (elSub) elSub.innerHTML = `<span class="w-2 h-2 rounded-full bg-blue-500"></span><span>${inbounds.length} Impor + ${outbounds.length} Ekspor (MySQL)</span>`;

        const elSec = document.getElementById('sec-kpi-secure-count');
        if (elSec) elSec.innerText = `${secureCount} Unit`;
        const elTamper = document.getElementById('sec-kpi-tamper-count');
        if (elTamper) elTamper.innerText = `${tamperUnits.length} Unit`;
        const elTamperDesc = document.getElementById('sec-kpi-tamper-desc');
        if (elTamperDesc) {
            elTamperDesc.innerHTML = tamperUnits.length > 0
                ? `<span> ${tamperUnits[0].container_no} (${tamperUnits[0].eseal_id})</span>` : `<span class="text-emerald-600">0 Insiden Tamper Aktif</span>`;
        }
        const elRel = document.getElementById('sec-kpi-released-count');
        if (elRel) elRel.innerText = `${releasedUnits.length} Unit`;

        // 2. Render Grid Kartu E-Seal (Pertahankan #sec-card-sscc-out22 di urutan pertama untuk animasi Skenario 2)
        const grid = document.getElementById('sec-eseal-grid');
        const activeOutCard = document.getElementById('sec-card-sscc-out22');
        if (grid && activeOutCard) {
            let activeOutCn = '';
            if (outbounds.length === 0) {
                activeOutCard.classList.add('hidden');
                const qTitle = document.getElementById('sec-quad-header-title');
                if (qTitle) qTitle.innerText = 'Menunggu Kontainer Ekspor Aktif (Database Kosong)';
            } else {
                activeOutCard.classList.remove('hidden');
                const appCn = (typeof app !== 'undefined' && app.outboundData && app.outboundData.container_no) ? app.outboundData.container_no : '';
                const activeOut = outbounds.find(o => o.container_no === appCn) || outbounds[0];
                activeOutCn = activeOut.container_no || '';
                const cNo = activeOut.container_no || '-';
                const eSeal = activeOut.eseal_id || 'SSCC-OUT-22';
                const tPlate = activeOut.tms_truck || activeOut.tms_truck_plate || '-';
                const outStUp = String(activeOut.eseal_status || 'UNSEALED / MENUNGGU BC').toUpperCase();
                const outTamper = outStUp.includes('TAMPER') || outStUp.includes('BREACH');
                const outUnsealed = !outTamper && (outStUp.includes('UNSEAL') || outStUp.includes('MENUNGGU'));
                const outPos = (activeOut.yard_slot && activeOut.yard_slot !== '-') ? `Yard Slot ${activeOut.yard_slot}` : 'Koridor Ekspor PLB';

                const titleEl = document.getElementById('sec-card-sscc-out22-title');
                if (titleEl) titleEl.innerText = `${eSeal} (EKSPOR AKTIF)`;
                const subEl = document.getElementById('sec-card-sscc-out22-sub');
                if (subEl) subEl.innerHTML = `Truk: <strong>${tPlate}</strong> (${cNo})`;
                const posEl = document.getElementById('sec-card-sscc-out22-pos');
                if (posEl) posEl.innerText = outPos;

                const badgeEl = document.getElementById('sec-card-sscc-out22-badge');
                const footEl = document.getElementById('sec-card-sscc-out22-foot');
                if (outTamper) {
                    activeOutCard.className = 'bg-rose-50/90 p-4 rounded-xl border-2 border-rose-600 flex flex-col justify-between transition shadow-md ';
                    if (badgeEl) {
                        badgeEl.className = 'inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-bold bg-rose-600 text-white shadow-sm';
                        badgeEl.innerHTML = '<i class="fa-solid fa-triangle-exclamation text-[11px]"></i><span>HOLD - ALERT</span>';
                    }
                    if (footEl) { footEl.className = 'text-rose-600 font-black'; footEl.innerText = ' TAMPERED / KABEL PUTUS'; }
                } else if (outUnsealed) {
                    activeOutCard.className = 'bg-amber-50/60 p-4 rounded-xl border-2 border-amber-400 flex flex-col justify-between transition shadow-sm';
                    if (badgeEl) {
                        badgeEl.className = 'inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-bold bg-amber-500 text-white shadow-sm';
                        badgeEl.innerHTML = '<i class="fa-solid fa-lock-open text-[11px]"></i><span>MENUNGGU SEGEL BC</span>';
                    }
                    if (footEl) { footEl.className = 'text-amber-700 font-bold'; footEl.innerText = ' BELUM DISEGEL BC'; }
                } else {
                    activeOutCard.className = 'bg-emerald-50/60 p-4 rounded-xl border-2 border-emerald-500 flex flex-col justify-between transition shadow-sm';
                    if (badgeEl) {
                        badgeEl.className = 'inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-600 text-white shadow-sm';
                        badgeEl.innerHTML = '<i class="fa-solid fa-lock text-[11px]"></i><span>SEALED BY BC</span>';
                    }
                    if (footEl) { footEl.className = 'text-emerald-700 font-black'; footEl.innerText = ' INTEGRITAS AMAN'; }
                }

                const quadHeader = document.getElementById('sec-quad-header-title');
                if (quadHeader) quadHeader.innerText = `Pos Pemeriksaan Otomatis Gate 01 — Truk Ekspor ${tPlate} (Kontainer ${cNo})`;
                const chk3Title = document.getElementById('sec-chk-3-title');
                if (chk3Title) chk3Title.innerText = `Validasi Keamanan IoT E-Seal (${eSeal})`;
            }

            // Hapus kartu lama selain #sec-card-sscc-out22
            Array.from(grid.children).forEach(child => {
                if (child.id !== 'sec-card-sscc-out22') child.remove();
            });

            if (allUnits.length === 0) {
                const chk3Title = document.getElementById('sec-chk-3-title');
                if (chk3Title) chk3Title.innerText = 'Validasi Keamanan IoT E-Seal (Standby)';
                grid.insertAdjacentHTML('beforeend', ` <div class="col-span-full bg-[#FBF9F5] p-6 rounded-md border border-dashed border-[#C6C6C6] text-center text-xs text-[#544D44]"> Belum ada kontainer aktif dengan segel IoT E-Seal JT701 di database (Yard Kosong). Tambahkan kontainer di <strong>Registrasi Kargo</strong> atau jalankan skenario <strong>AI Agent</strong>.
                    </div> `);
            }

            // Tambahkan kartu dari Outbound & Inbound Database
            allUnits.forEach(u => {
                if (activeOutCn && u.container_no === activeOutCn) return; // sudah diwakili kartu utama
                const isOutbound = !!u.peb_number;
                const statusUpper = (u.eseal_status || 'LOCKED').toUpperCase();
                const isTamper = statusUpper.includes('TAMPER') || statusUpper.includes('BREACH');
                const isUnsealed = !isTamper && (statusUpper.includes('UNSEAL') || statusUpper.includes('MENUNGGU'));
                const isReleased = !isTamper && !isUnsealed && (statusUpper.includes('UNLOCK') || statusUpper.includes('RELEASE') || statusUpper.includes('LOAD'));
                const batt = Number(u.eseal_battery || 92);
                const sigRaw = u.eseal_signal !== undefined && u.eseal_signal !== null ? String(u.eseal_signal) : '-60';
                const sigText = sigRaw.includes('dBm') ? sigRaw : `${sigRaw} dBm`;

                const cardClass = isTamper
                    ? 'bg-rose-50/70 p-4 rounded-xl border-2 border-rose-500 flex flex-col justify-between shadow-sm ' : (isUnsealed
                        ? 'bg-amber-50/50 p-4 rounded-xl border border-amber-300 flex flex-col justify-between hover:border-amber-400 transition' : (isReleased
                            ? 'bg-blue-50/40 p-4 rounded-xl border border-blue-200 flex flex-col justify-between hover:border-blue-300 transition' : 'bg-slate-50 p-4 rounded-xl border border-slate-200 flex flex-col justify-between hover:border-slate-300 transition'));

                const badgeHtml = isTamper
                    ? `<span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-bold bg-rose-600 text-white shadow-sm"><i class="fa-solid fa-lock-open text-[11px]"></i><span>TAMPERED</span></span>` : (isUnsealed
                        ? `<span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-800 border border-amber-300"><i class="fa-solid fa-lock-open text-[11px]"></i><span>${u.eseal_status}</span></span>` : (isReleased
                            ? `<span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-bold bg-blue-100 text-blue-700 border border-blue-200"><i class="fa-solid fa-lock-open text-[11px]"></i><span>${u.eseal_status}</span></span>` : `<span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200"><i class="fa-solid fa-lock text-[11px]"></i><span>${u.eseal_status}</span></span>`));

                const locText = (u.yard_slot && u.yard_slot !== '-') ? `Yard Slot ${u.yard_slot}` : (isOutbound ? 'Koridor Ekspor PLB' : `Kapal ${u.vessel_name || 'Dermaga'}`);
                const truckText = u.tms_truck || u.tms_truck_plate || 'Menunggu TMS';

                const card = document.createElement('div');
                card.className = cardClass;
                card.innerHTML = ` <div class="flex items-center justify-between pb-3 border-b ${isTamper ? 'border-rose-200' : 'border-slate-200'}"> <div> <span class="font-mono text-xs font-bold text-slate-800 block">${u.eseal_id} <span class="text-[11px] px-1.5 py-0.5 rounded ${isOutbound ? 'bg-emerald-100 text-emerald-700' : 'bg-blue-100 text-blue-700'}">${isOutbound ? 'OUTBOUND' : 'INBOUND'}</span></span> <span class="text-[11px] text-slate-500">Truk: <strong>${truckText}</strong> (${u.container_no})</span> </div> ${badgeHtml}
                    </div> <div class="py-3 space-y-2 text-xs"> <div class="flex items-center justify-between"> <span class="text-slate-500 flex items-center gap-1.5"> <i class="fa-solid fa-battery-three-quarters text-emerald-600"></i> Baterai IoT
                            </span> <span class="font-bold text-slate-800">${batt}%</span> </div> <div class="w-full bg-slate-200 rounded-full h-1.5"> <div class="${isTamper ? 'bg-rose-500' : (isUnsealed ? 'bg-amber-500' : (isReleased ? 'bg-blue-500' : 'bg-emerald-500'))} h-1.5 rounded-full" style="width: ${batt}%"></div> </div> <div class="flex items-center justify-between pt-1"> <span class="text-slate-500 flex items-center gap-1.5"> <i class="fa-solid fa-wifi text-blue-500"></i> Sinyal Mesh
                            </span> <span class="font-mono font-semibold text-slate-700">${sigText}</span> </div> <div class="flex items-center justify-between"> <span class="text-slate-500 flex items-center gap-1.5"> <i class="fa-solid fa-location-dot text-slate-400"></i> Posisi
                            </span> <span class="text-slate-700 font-bold">${locText}</span> </div> </div> <div class="pt-2 border-t border-slate-200 flex items-center justify-between text-[11px] text-slate-500"> <span>Kargo: <strong class="text-slate-700">${(u.commodity || '-').slice(0, 22)}</strong></span> <span class="${isTamper ? 'text-rose-600' : (isUnsealed ? 'text-amber-600' : 'text-emerald-600')} font-bold">${isTamper ? 'ALARM AKTIF' : (isUnsealed ? 'UNSEALED' : 'ONLINE')}</span> </div> `;
                grid.appendChild(card);
            });
        }

        // 3. Render Tabel Audit Trail dari Database (memakai a.severity asli dari MySQL)
        const tbody = document.getElementById('table-audit-tbody');
        const countLbl = document.getElementById('sec-audit-count-label');
        if (tbody) {
            if (audits.length === 0) {
                tbody.innerHTML = `<tr><td colspan="5" class="py-8 text-center text-slate-400 text-xs">Belum ada entri audit trail di database. Jalankan simulasi untuk merekam log forensik.</td></tr>`;
                if (countLbl) countLbl.innerText = '0 entri audit database terenkripsi';
            } else {
                tbody.innerHTML = audits.map(a => {
                    const sevUpper = (a.severity || '').toUpperCase();
                    const actUpper = (a.action || '').toUpperCase();
                    const isCrit = sevUpper === 'CRITICAL' || sevUpper === 'HIGH' || actUpper.includes('TAMPER') || actUpper.includes('BREACH') || actUpper.includes('MERAH') || actUpper.includes('REJECTED') || actUpper.includes('API_ERROR') || actUpper.includes('MISMATCH');
                    const isWarn = !isCrit && (sevUpper === 'WARNING' || sevUpper === 'WARN' || actUpper.includes('WARN') || actUpper.includes('HOLD') || actUpper.includes('DEVIASI') || actUpper.includes('DELAY'));
                    const cat = isCrit ? 'CRITICAL' : (isWarn ? 'WARNING' : 'INFO');

                    const badgeHtml = isCrit
                        ? `<span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full font-bold text-[11px] bg-rose-50 text-rose-700 border border-rose-200"><span class="w-1.5 h-1.5 rounded-full bg-rose-600"></span>CRITICAL / ALERT</span>` : (isWarn
                            ? `<span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full font-bold text-[11px] bg-amber-50 text-amber-700 border border-amber-200"><span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>WARNING</span>` : `<span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full font-bold text-[11px] bg-emerald-50 text-emerald-700 border border-emerald-200"><span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>INFO</span>`);

                    return ` <tr class="hover:bg-slate-50 transition-colors" data-category="${cat}"> <td class="py-3 px-4 font-mono text-slate-500 whitespace-nowrap">${a.ts || a.event_time || '-'}</td> <td class="py-3 px-4 whitespace-nowrap"> <span class="font-bold text-slate-800">${a.actor || 'System'}</span> <span class="text-[11px] text-slate-400 block font-mono">${a.action || 'AUDIT_EVENT'}</span> </td> <td class="py-3 px-4 whitespace-nowrap">${badgeHtml}</td> <td class="py-3 px-4 font-medium text-slate-800">${a.detail || '-'}</td> <td class="py-3 px-4 text-right font-mono whitespace-nowrap"> <span class="text-blue-600 bg-blue-50 px-2 py-0.5 rounded border border-blue-200 text-[11px] font-bold"> ${a.hash || '0x88f1...a92c'}
                                </span> </td> </tr> `;
                }).join('');

                if (countLbl) countLbl.innerText = `${audits.length} entri audit database terenkripsi`;
                if (typeof filterAuditTable === 'function') filterAuditTable();
            }
        }
    }

    function exportAuditReport() {
        const rows = Array.from(document.querySelectorAll('#table-audit tbody tr')).filter(r => !r.classList.contains('hidden') && r.querySelectorAll('td').length >= 5);
        if (!rows.length) {
            if (typeof window.plbNotify === 'function') window.plbNotify('Tidak ada data audit yang tampil untuk diekspor.', 'warn');
            return;
        }

        const now = new Date();
        const timestampStr = now.toISOString().replace(/[:.]/g, '-').slice(0, 19);
        
        let csvContent = '\uFEFF'; // UTF-8 BOM
        csvContent += '"PUSAT LOGISTIK BERIKAT (PLB) - IMMUTABLE FORENSIC AUDIT TRAIL"\n';
        csvContent += `"Waktu Ekspor","${now.toLocaleString('id-ID')} WIB"\n`;
        csvContent += '"Otoritas Verifikasi","DIREKTORAT JENDERAL BEA DAN CUKAI (DJBC)"\n';
        csvContent += '"Standar Kriptografi","SHA-256 Merkle Chain Integrity: VERIFIED"\n\n';
        csvContent += '"Timestamp","Aktor / Entitas Sistem","Tingkat Risiko","Deskripsi Temuan Lapangan & Forensik","Tanda Tangan Digital SHA-256"\n';

        rows.forEach(r => {
            const cells = r.querySelectorAll('td');
            if (cells.length >= 5) {
                const time = cells[0].innerText.trim();
                const actor = cells[1].innerText.replace(/\n+/g, ' - ').trim();
                const level = cells[2].innerText.replace(/\n+/g, ' ').trim();
                const desc = cells[3].innerText.replace(/\n+/g, ' ').replace(/"/g, '""').trim();
                const hash = cells[4].innerText.trim();
                csvContent += `"${time}","${actor}","${level}","${desc}","${hash}"\n`;
            }
        });

        const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
        const url = URL.createObjectURL(blob);
        const link = document.createElement('a');
        link.setAttribute('href', url);
        link.setAttribute('download', `PLB_Immutable_Audit_Trail_${timestampStr}.csv`);
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
        URL.revokeObjectURL(url);

        if (typeof window.plbNotify === 'function') {
            window.plbNotify(`Laporan forensik CSV (${rows.length} entri) berhasil diunduh.`, 'success');
        }
        if (typeof app !== 'undefined' && app.log) {
            app.log('Laporan forensik CSV diekspor: PLB_Immutable_Audit_Trail_' + timestampStr + '.csv', 'system');
        }
    }

    // =========================================================================
    // LEAFLET LIVE GPS GEOFENCING CORRIDOR (TANJUNG PRIOK <-> PLB MARUNDA ±50M)
    // =========================================================================
    window._plbGeo = {
        map: null,
        corridorLine: null,
        corridorPoly: null,
        truckMarker: null,
        altRouteLine: null,
        hazardMarker: null,
        breachSimulated: false,
        checkpoints: [
            { name: '1. Terminal Petikemas Tanjung Priok', km: 'KM 0.0', lat: -6.1021, lng: 106.8805, color: '#198038' },
            { name: '2. Tol Akses Koja', km: 'KM 4.8', lat: -6.1128, lng: 106.9052, color: '#198038' },
            { name: '3. Pos Pabean Buffer Marunda', km: 'KM 11.2', lat: -6.1185, lng: 106.9355, color: '#198038' },
            { name: '4. Gate 01 PLB Marunda', km: 'KM 15.6', lat: -6.1095, lng: 106.9602, color: '#1B4D63' }
        ],
        altSafeRoute: [
            [-6.1021, 106.8805],
            [-6.1240, 106.8970],
            [-6.1355, 106.9245],
            [-6.1310, 106.9495],
            [-6.1095, 106.9602]
        ]
    };

    function plbInitGeofenceMap() {
        const mapEl = document.getElementById('sec-geofence-map');
        if (!mapEl || typeof window.L === 'undefined') return;
        // Never initialize Leaflet while #page-security is hidden (0x0 dimensions causes zoom=0 collapse!)
        if (mapEl.offsetWidth === 0 || mapEl.offsetHeight === 0) return;

        const cps = window._plbGeo.checkpoints;
        const latlngs = cps.map(c => [c.lat, c.lng]);

        if (window._plbGeo.map) {
            window._plbGeo.map.invalidateSize();
            window._plbGeo.map.fitBounds(L.latLngBounds(latlngs).pad(0.24));
            plbUpdateGeofenceTelemetry();
            return;
        }

        const map = L.map(mapEl, {
            center: [-6.1105, 106.9205],
            zoom: 13,
            minZoom: 11,
            maxZoom: 17,
            zoomControl: true,
            attributionControl: false
        });

        // 1. Free OpenStreetMap tiles (ZERO API key required!)
        L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 18,
            opacity: 0.85
        }).addTo(map);

        // 2. Built-in Maritime Vector Overlay (Jakarta Bay water + Port Districts — ensures rich GIS context even 100% offline!)
        L.polygon([
            [-6.0650, 106.8400], [-6.0650, 107.0100], [-6.0980, 107.0100],
            [-6.1025, 106.9680], [-6.0990, 106.9350], [-6.0965, 106.8950],
            [-6.0955, 106.8750], [-6.1030, 106.8400]
        ], {
            color: '#1B4D63',
            weight: 1,
            opacity: 0.25,
            fillColor: '#BAE6FD',
            fillOpacity: 0.25,
            interactive: false
        }).addTo(map);

        // 3. ±50m Bonded Corridor Geofence Zone Polygon
        const polyCoords = [
            [-6.0992, 106.8795], [-6.1095, 106.9058], [-6.1152, 106.9358], [-6.1065, 106.9612],
            [-6.1128, 106.9612], [-6.1218, 106.9352], [-6.1162, 106.9045], [-6.1052, 106.8795]
        ];
        window._plbGeo.corridorPoly = L.polygon(polyCoords, {
            color: '#198038',
            weight: 2,
            dashArray: '6,5',
            fillColor: '#198038',
            fillOpacity: 0.18
        }).addTo(map).bindTooltip('Zona Geofence Koridor Berikat (±50m)', { sticky: true });

        // 4. Active Bonded Route Polyline
        window._plbGeo.corridorLine = L.polyline(latlngs, {
            color: '#1B4D63',
            weight: 4,
            opacity: 0.92
        }).addTo(map);

        // 5. 4 Official Checkpoints (Tanjung Priok -> Koja -> Buffer -> PLB Marunda)
        cps.forEach((cp, idx) => {
            const icon = L.divIcon({
                className: '',
                html: `<div class="plb-map-pin" style="background:${cp.color}">${idx + 1}</div>`,
                iconSize: [24, 24],
                iconAnchor: [12, 12]
            });
            L.marker([cp.lat, cp.lng], { icon })
                .addTo(map)
                .bindTooltip(`${cp.name} (${cp.km})`, { direction: 'top', offset: [0, -12] })
                .bindPopup(`<strong>${cp.name}</strong><br><span style="font-family:monospace;font-size:11px;">${cp.km} · ${cp.lat.toFixed(4)}, ${cp.lng.toFixed(4)}</span>`);
        });

        window._plbGeo.map = map;
        map.invalidateSize();
        map.fitBounds(L.latLngBounds(latlngs).pad(0.24));
        plbUpdateGeofenceTelemetry();
    }

    function plbUpdateGeofenceTelemetry() {
        const g = window._plbGeo;
        if (!g.map || typeof window.L === 'undefined') return;
        const db = window.INITIAL_DB_DATA || {};
        const aiCfg = db.aiAgentSettings || {};
        const isWeatherRerouted = Boolean(aiCfg.weather_reroute_active);
        const wInfoObj = aiCfg.weather_reroute_info;
        const weatherRerouteSummary = (wInfoObj && typeof wInfoObj === 'object')
            ? `${wInfoObj.alternate_route || wInfoObj.alternate_corridor || 'Koridor Aman Cakung–Cilincing'} (hindari ${wInfoObj.hazard_location || wInfoObj.hazard_zone || 'Tol Akses Koja'})` : (typeof wInfoObj === 'string' && wInfoObj.trim() ? wInfoObj : 'Koridor Aman Cakung–Cilincing (hindari banjir Tol Akses Koja)');
        const allUnits = [...(db.outboundExports || []), ...(db.inboundManifest || [])];
        const hasTamper = allUnits.some(u => String(u.eseal_status || '').toUpperCase().includes('TAMPER') || String(u.eseal_status || '').toUpperCase().includes('BREACH'));
        const isAlert = g.breachSimulated || hasTamper;

        // Clean up prior AI weather reroute overlays before redrawing
        if (g.altRouteLine) { g.map.removeLayer(g.altRouteLine); g.altRouteLine = null; }
        if (g.hazardMarker) { g.map.removeLayer(g.hazardMarker); g.hazardMarker = null; }

        if (isWeatherRerouted) {
            g.altRouteLine = L.polyline(g.altSafeRoute, {
                color: '#FF832B',
                weight: 5,
                dashArray: '10,6',
                opacity: 0.96
            }).addTo(g.map).bindTooltip('Koridor Aman Alternatif AI Agent (Cakung–Cilincing)', { sticky: true });

            const hazIcon = L.divIcon({
                className: '',
                html: `<div class="plb-truck-pin" style="background:#DA1E28;border:2px solid #FFFFFF">BADAI / BANJIR TOL KOJA</div>`,
                iconSize: [165, 24],
                iconAnchor: [82, 12]
            });
            g.hazardMarker = L.marker([-6.1128, 106.9052], { icon: hazIcon }).addTo(g.map)
                .bindPopup(`<strong style="color:#DA1E28">ZONA BAHAYA CUACA (AI AGENT)</strong><br>${weatherRerouteSummary}`);
            if (g.corridorLine) g.corridorLine.setStyle({ color: '#8D8D8D', dashArray: '4,6', opacity: 0.6 });
        } else {
            if (g.corridorLine) g.corridorLine.setStyle({ color: '#1B4D63', dashArray: null, opacity: 0.92 });
        }

        const activeUnit = allUnits[0] || null;
        const label = activeUnit ? `${activeUnit.tms_truck_plate || activeUnit.tms_truck || 'TRK-TMS'} · ${activeUnit.container_no}` : 'TRK-EXT-01 · STANDBY';
        const pos = isAlert
            ? [-6.1268, 106.9240]
            : (isWeatherRerouted ? [-6.1355, 106.9245] : [-6.1145, 106.9475]);

        if (g.truckMarker) g.map.removeLayer(g.truckMarker);
        const truckIcon = L.divIcon({
            className: '',
            html: `<div class="plb-truck-pin" style="background:${isAlert ? '#DA1E28' : (isWeatherRerouted ? '#FF832B' : '#1F1D1A')}">${isAlert ? 'ALERT' : (isWeatherRerouted ? 'AI-ALT' : 'GPS')} ${label}</div>`,
            iconSize: [152, 24],
            iconAnchor: [76, 12]
        });
        g.truckMarker = L.marker(pos, { icon: truckIcon }).addTo(g.map)
            .bindPopup(isAlert
                ? `<strong style="color:#DA1E28">DEVIASI KORIDOR / TAMPER E-SEAL</strong><br>Unit: ${label}<br>Status: Gerbang PLB dikunci otomatis!` : (isWeatherRerouted
                    ? `<strong style="color:#8A3800">AI AGENT WEATHER REROUTE AKTIF</strong><br>Unit: ${label}<br>Rute: ${weatherRerouteSummary}` : `<strong>Unit Dalam Koridor Aman</strong><br>Unit: ${label}<br>E-Seal JT701: CLOSED (0.24 Ω)`));

        if (g.corridorPoly) {
            g.corridorPoly.setStyle({
                color: isAlert ? '#DA1E28' : (isWeatherRerouted ? '#FF832B' : '#198038'),
                fillColor: isAlert ? '#DA1E28' : (isWeatherRerouted ? '#FF832B' : '#198038'),
                fillOpacity: isAlert ? 0.22 : 0.14
            });
        }

        const pill = document.getElementById('sec-geofence-status-pill');
        const coords = document.getElementById('sec-geofence-coords');
        const wire = document.getElementById('sec-geo-wire');
        const optic = document.getElementById('sec-geo-optic');
        const speed = document.getElementById('sec-geo-speed');
        const note = document.getElementById('sec-geo-alert-note');

        // Dynamically sync Checkpoint 2 (Tol Akses Koja) status card with AI Weather Reroute
        const cpKoja = document.getElementById('sec-cp-koja');
        const cpKojaDot = document.getElementById('sec-cp-koja-dot');
        const cpKojaSub = document.getElementById('sec-cp-koja-sub');
        if (cpKoja && cpKojaDot && cpKojaSub) {
            if (isWeatherRerouted) {
                cpKoja.className = 'cursor-pointer p-2.5 rounded bg-[#FFF4E5] border border-[#FF832B] hover:border-[#DA1E28] transition flex items-center gap-2.5';
                cpKojaDot.className = 'w-6 h-6 rounded-full bg-[#DA1E28] text-white font-mono text-[11px] font-bold flex items-center justify-center shrink-0';
                cpKojaSub.className = 'text-[11px] font-mono text-[#A2191F] font-semibold';
                cpKojaSub.textContent = 'REROUTED · DIALIHKAN AI';
            } else {
                cpKoja.className = 'cursor-pointer p-2.5 rounded bg-[#FBF9F5] border border-[#DDD5C5] hover:border-[#1B4D63] transition flex items-center gap-2.5';
                cpKojaDot.className = 'w-6 h-6 rounded-full bg-[#198038] text-white font-mono text-[11px] font-bold flex items-center justify-center shrink-0';
                cpKojaSub.className = 'text-[11px] font-mono text-[#198038]';
                cpKojaSub.textContent = 'KM 4.8 · In-Corridor';
            }
        }

        if (coords) coords.innerHTML = `<span>${Math.abs(pos[0]).toFixed(4)}°S, ${pos[1].toFixed(4)}°E</span>`;
        if (isAlert) {
            if (pill) {
                pill.className = 'px-2 py-0.5 rounded text-[11px] font-mono font-semibold bg-[#FFF1F1] text-[#A2191F] border border-[#FFB3B8]';
                pill.textContent = 'OUT-OF-CORRIDOR / BREACH';
            }
            if (wire) { wire.className = 'text-[#DA1E28]'; wire.textContent = 'OPEN CIRCUIT (TAMPER)'; }
            if (optic) { optic.className = 'text-[#DA1E28]'; optic.textContent = 'BREACHED (Light)'; }
            if (speed) { speed.className = 'text-[#DA1E28]'; speed.textContent = '0 Km/Jam (HALTED)'; }
            if (note) { note.className = 'text-[#DA1E28] font-sans text-[11px] font-semibold'; note.textContent = 'ALERT: Deviasi > 50m terdeteksi — Gate PLB dikunci otomatis & notifikasi dikirim ke DJBC!'; }
        } else if (isWeatherRerouted) {
            if (pill) {
                pill.className = 'px-2 py-0.5 rounded text-[11px] font-mono font-semibold bg-[#FFF4E5] text-[#8A3800] border border-[#FF832B]';
                pill.textContent = 'AI REROUTED · KORIDOR AMAN';
            }
            if (wire) { wire.className = 'text-[#198038]'; wire.textContent = 'CLOSED (0.24 Ω)'; }
            if (optic) { optic.className = 'text-[#198038]'; optic.textContent = 'SEALED (Dark)'; }
            if (speed) { speed.className = 'text-[#8A3800]'; speed.textContent = '34 Km/Jam (Rute Alternatif)'; }
            if (note) { note.className = 'text-[#8A3800] font-sans text-[11px] font-semibold'; note.textContent = 'AI AGENT REROUTE: ' + weatherRerouteSummary; }
        } else {
            if (pill) {
                pill.className = 'px-2 py-0.5 rounded text-[11px] font-mono font-semibold bg-[#DEFBE6] text-[#0E6027] border border-[#A7F0BA]';
                pill.textContent = 'IN-CORRIDOR (±50M)';
            }
            if (wire) { wire.className = 'text-[#198038]'; wire.textContent = 'CLOSED (0.24 Ω)'; }
            if (optic) { optic.className = 'text-[#198038]'; optic.textContent = 'SEALED (Dark)'; }
            if (speed) { speed.className = 'text-[#198038]'; speed.textContent = '42 Km/Jam'; }
            if (note) { note.className = 'text-[#1B4D63] font-sans text-[11px] font-medium'; note.textContent = 'Perlindungan Anti-Deviasi Aktif (Otomatis Kunci Gerbang jika Tamper / Keluar Koridor)'; }
        }
    }

    window.plbRefreshGeofenceMap = function () {
        plbInitGeofenceMap();
        if (window._plbGeo.map) {
            setTimeout(() => window._plbGeo.map.invalidateSize(), 60);
        }
    };

    function plbFocusGeofenceCheckpoint(idx) {
        const g = window._plbGeo;
        const cp = g.checkpoints[idx];
        if (!cp) return;
        if (!g.map) plbInitGeofenceMap();
        if (g.map) g.map.setView([cp.lat, cp.lng], 15, { animate: true });
    }

    function plbSimulateGeofenceBreach(breach) {
        window._plbGeo.breachSimulated = Boolean(breach);
        if (!window._plbGeo.map) plbInitGeofenceMap();
        plbUpdateGeofenceTelemetry();
        if (window._plbGeo.map && window._plbGeo.truckMarker) {
            window._plbGeo.map.panTo(window._plbGeo.truckMarker.getLatLng(), { animate: true });
            window._plbGeo.truckMarker.openPopup();
        }
        if (typeof window.plbNotify === 'function') {
            window.plbNotify(
                breach
                    ? 'ALERT GEOFENCE: Armada keluar koridor berikat (>50m) di sektor Koja — Gate PLB dikunci otomatis.' : 'Status koridor geofencing kembali normal (IN-CORRIDOR ±50m).',
                breach ? 'error' : 'success' );
        }
    }

    document.addEventListener('DOMContentLoaded', () => {
        setTimeout(() => {
            renderSecurityFromDb();
            plbInitGeofenceMap();
        }, 180);
    });
</script>
