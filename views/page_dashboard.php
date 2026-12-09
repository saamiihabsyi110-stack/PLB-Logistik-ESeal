<!-- HALAMAN DASHBOARD UTAMA (OVERVIEW — IBM CARBON / MARITIME LIGHT) -->
<div id="page-dashboard" class="<?= (isset($initialPage) && $initialPage !== 'dashboard') ? 'hidden' : '' ?> w-full flex-1 min-h-0 overflow-y-auto flex flex-col bg-[#F4EFE6] text-[#1F1D1A]"> <!-- LAYER 1: TOPBAR & HEADER --> <header class="px-6 py-4 bg-[#FBF9F5] border-b border-[#DDD5C5] flex flex-col sm:flex-row sm:items-center justify-between gap-4 shrink-0"> <div> <div class="flex items-center gap-2 text-[11px] font-mono uppercase tracking-wider text-[#756C5F]"> <span>PUSAT LOGISTIK BERIKAT</span> <span>/</span> <span class="text-[#1B4D63] font-semibold">OVERVIEW OPERASIONAL</span> </div> <h1 class="font-semibold text-xl text-[#1F1D1A] tracking-tight mt-0.5">Dashboard Operasional PLB</h1> </div> <div class="flex items-center gap-2.5 self-end sm:self-auto"> <!-- Jam Sistem --> <div class="flex items-center gap-2 px-3 py-1.5 rounded bg-[#F4EFE6] border border-[#DDD5C5] text-xs font-medium text-[#393939] font-mono"> <i data-lucide="clock" class="w-3.5 h-3.5 text-[#544D44]"></i> <span id="clock">15 Okt 2026, 23:45 WIB</span> </div> <!-- Badge Status Sistem (Static semantic indicator, no decorative pulse) --> <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded bg-[#DEFBE6] text-[#0E6027] border border-[#A7F0BA] text-xs font-mono font-semibold"> <span class="w-2 h-2 rounded-full bg-[#198038]"></span> <span>CEISA 4.0 · ONLINE</span> </div> </div> </header> <div class="p-6 space-y-5 flex-1"> <!-- QUICK-START BAR (ONLY VISIBLE WHEN YARD IS EMPTY = 0 CONTAINERS) --> <section id="dash-quickstart-card" class="hidden bg-[#FBF9F5] border border-[#DDD5C5] border-l-4 border-l-[#1B4D63] rounded-md px-5 py-4 flex flex-col lg:flex-row lg:items-center justify-between gap-4"> <div class="space-y-1"> <div class="text-[11px] font-mono font-semibold uppercase tracking-wider text-[#1B4D63]">Yard Sedang Kosong · Mulai Simulasi Terpandu</div> <div class="text-[13px] text-[#3D372F]"> Daftar kontainer manual lewat <strong class="text-[#1F1D1A]">01 Registrasi Kargo</strong> atau muat langsung <strong class="text-[#1F1D1A]">Skenario Terminal Aktif</strong> agar Yard 3D terisi realistis (Blok A, B, C &amp; Kapal Bersandar).
                </div> </div> <div class="flex flex-wrap items-center gap-2 shrink-0"> <button id="btn-dash-seed-realistic" type="button" onclick="window.app && app.seedRealisticTerminalManifest && app.seedRealisticTerminalManifest()" class="px-3.5 py-2 rounded-md bg-[#FBF9F5] hover:bg-[#EFE9DE] border border-[#C9BFA9] text-[#1F1D1A] text-xs font-semibold transition inline-flex items-center gap-1.5"> <i data-lucide="layers" class="w-3.5 h-3.5 text-[#1B4D63]"></i> <span>Muat Skenario Terminal Aktif</span> </button> <button type="button" onclick="app.switchPage('input')" class="px-4 py-2 rounded-md bg-[#1B4D63] hover:bg-[#143B4D] text-white text-xs font-semibold transition inline-flex items-center gap-1.5"> <span>01 Registrasi Kargo</span> <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i> </button> </div> </section> <!-- LAYER 2: UNIFIED HORIZONTAL TELEMETRY BAR (6 KPIs, Clean Hairlines, Zero Decorative Icon Clutter) --> <section class="bg-[#FBF9F5] border border-[#DDD5C5] rounded-md grid grid-cols-2 md:grid-cols-3 xl:grid-cols-6 divide-y md:divide-y-0 md:divide-x divide-[#DDD5C5]"> <div class="p-4 flex flex-col justify-between"> <span class="text-[11px] font-semibold uppercase tracking-wider text-[#756C5F]">Truk Gate-In</span> <div class="mt-2"> <div id="kpi-dashboard-trucks" class="text-2xl font-bold font-mono text-[#1F1D1A] tabular-nums">0</div> <div class="text-[11px] font-mono text-[#756C5F] mt-1"> <span id="kpi-dashboard-trucks-sub">0 Impor · 0 Ekspor</span> </div> </div> </div> <div class="p-4 flex flex-col justify-between"> <span class="text-[11px] font-semibold uppercase tracking-wider text-[#756C5F]">Throughput Ekspor</span> <div class="mt-2"> <div id="kpi-export-teus" class="text-2xl font-bold font-mono text-[#1F1D1A] tabular-nums">0 TEUs</div> <div id="kpi-export-teus-sub" class="text-[11px] font-medium text-[#1F6B48] mt-1"> <span>Siap Muat Kapal</span> </div> </div> </div> <div class="p-4 flex flex-col justify-between"> <span class="text-[11px] font-semibold uppercase tracking-wider text-[#756C5F]">Yard Capacity</span> <div class="mt-2"> <div id="kpi-dashboard-yard-pct" class="text-2xl font-bold font-mono text-[#1F1D1A] tabular-nums">0%</div> <div class="w-full bg-[#DDD5C5] rounded-sm h-1.5 mt-2 overflow-hidden"> <div id="kpi-dashboard-yard-bar" class="bg-[#1B4D63] h-1.5 transition-all duration-300" style="width:0%"></div> </div> </div> </div> <div class="p-4 flex flex-col justify-between"> <span class="text-[11px] font-semibold uppercase tracking-wider text-[#756C5F]">Pending Clearance</span> <div class="mt-2"> <div id="kpi-dashboard-pending" class="text-2xl font-bold font-mono text-[#1F1D1A] tabular-nums">0</div> <div id="kpi-dashboard-pending-sub" class="text-[11px] font-medium text-[#8F5B0A] mt-1"> <span>Menunggu Verifikasi CEISA</span> </div> </div> </div> <div class="p-4 flex flex-col justify-between"> <span class="text-[11px] font-semibold uppercase tracking-wider text-[#756C5F]">Alert Keamanan</span> <div class="mt-2"> <div id="kpi-security-alerts" class="text-2xl font-bold font-mono text-[#1F1D1A] tabular-nums">0</div> <div id="kpi-security-alerts-sub" class="text-[11px] font-medium text-[#1F6B48] mt-1"> <span>Integritas E-Seal 100% Aman</span> </div> </div> </div> <div class="p-4 flex flex-col justify-between"> <span class="text-[11px] font-semibold uppercase tracking-wider text-[#756C5F]">Avg Dwelling Time</span> <div class="mt-2"> <div id="kpi-dwelling-avg" class="text-2xl font-bold font-mono text-[#1B4D63] tabular-nums">0.0 Jam</div> <div id="kpi-dwelling-sub" class="text-[11px] font-medium text-[#756C5F] mt-1"> <span>Menunggu data kargo</span> </div> </div> </div> </section> <!-- LAYER 2.2: PORT KPI BENCHMARKS (OTIF, YOR, TTT, MAPE/MAE, CYCLE TIME & MODAL KERJA PAJAK PLB) --> <section id="dash-benchmark-strip" class="bg-[#FBF9F5] border border-[#DDD5C5] rounded-md grid grid-cols-2 md:grid-cols-3 xl:grid-cols-6 divide-y md:divide-y-0 md:divide-x divide-[#DDD5C5]"> <div class="p-3.5 flex flex-col justify-between"> <div class="flex items-center justify-between gap-1.5"> <span class="text-[11px] font-mono font-semibold uppercase tracking-wider text-[#544D44]">OTIF</span> <span id="kpi-bench-otif-badge" class="px-1.5 py-0.5 rounded text-[11px] font-mono font-bold bg-[#DEFBE6] text-[#0E6027] border border-[#A7F0BA] shrink-0">SESUAI SLA</span> </div> <div id="kpi-bench-otif" class="text-xl font-bold font-mono text-[#1F1D1A] mt-1.5 tabular-nums">100.0%</div> <div class="text-[11px] text-[#544D44] mt-0.5">Target SLA: ≥ 95%</div> </div> <div class="p-3.5 flex flex-col justify-between"> <div class="flex items-center justify-between gap-1.5"> <span class="text-[11px] font-mono font-semibold uppercase tracking-wider text-[#544D44]">YOR (Yard)</span> <span id="kpi-bench-yor-badge" class="px-1.5 py-0.5 rounded text-[11px] font-mono font-bold bg-[#DEFBE6] text-[#0E6027] border border-[#A7F0BA] shrink-0">AMAN</span> </div> <div id="kpi-bench-yor" class="text-xl font-bold font-mono text-[#1F1D1A] mt-1.5 tabular-nums">0.0%</div> <div class="text-[11px] text-[#544D44] mt-0.5">Batas Aman: &lt; 80%</div> </div> <div class="p-3.5 flex flex-col justify-between"> <div class="flex items-center justify-between gap-1.5"> <span class="text-[11px] font-mono font-semibold uppercase tracking-wider text-[#544D44]">TTT (Gate)</span> <span id="kpi-bench-ttt-badge" class="px-1.5 py-0.5 rounded text-[11px] font-mono font-bold bg-[#E6F0F4] text-[#143B4D] border border-[#B4CED9] shrink-0">STANDBY</span> </div> <div id="kpi-bench-ttt" class="text-xl font-bold font-mono text-[#1F1D1A] mt-1.5 tabular-nums">0.0 mnt</div> <div class="text-[11px] text-[#544D44] mt-0.5">Target Gate: &lt; 45 mnt</div> </div> <div class="p-3.5 flex flex-col justify-between" title="Mean Absolute Percentage Error & Mean Absolute Error dari tabel plb_forecast_metrics"> <div class="flex items-center justify-between gap-1.5"> <span class="text-[11px] font-mono font-semibold uppercase tracking-wider text-[#544D44]">Forecast MAPE</span> <span id="kpi-bench-mape-badge" class="px-1.5 py-0.5 rounded text-[11px] font-mono font-bold bg-[#DEFBE6] text-[#0E6027] border border-[#A7F0BA] shrink-0">&lt; 10%</span> </div> <div id="kpi-bench-mape" class="text-xl font-bold font-mono text-[#1F1D1A] mt-1.5 tabular-nums">0.0%</div> <div id="kpi-bench-mae-sub" class="text-[11px] font-mono text-[#544D44] mt-0.5">MAE: 0.00 TEU</div> </div> <div class="p-3.5 flex flex-col justify-between" title="Penghematan siklus waktu (Cycle Time) PLB Digital dibanding PLB tradisional manual (72 jam)"> <div class="flex items-center justify-between gap-1.5"> <span class="text-[11px] font-mono font-semibold uppercase tracking-wider text-[#544D44]">Cycle Saving</span> <span class="px-1.5 py-0.5 rounded text-[11px] font-mono font-bold bg-[#DEFBE6] text-[#0E6027] border border-[#A7F0BA] shrink-0">EFISIEN</span> </div> <div id="kpi-bench-cycle-save" class="text-xl font-bold font-mono text-[#198038] mt-1.5 tabular-nums">-74.3%</div> <div id="kpi-bench-cycle-sub" class="text-[11px] font-mono text-[#544D44] mt-0.5">18.5j vs 72.0j Manual</div> </div> <div class="p-3.5 flex flex-col justify-between" title="Modal kerja importir yang terselamatkan berkat penangguhan Bea Masuk 5% + PPN 11% + PPh 22 2.5% di PLB BC 2.3"> <div class="flex items-center justify-between gap-1.5"> <span class="text-[11px] font-mono font-semibold uppercase tracking-wider text-[#1B4D63]">Pajak Tangguh</span> <span class="px-1.5 py-0.5 rounded text-[11px] font-mono font-bold bg-[#E6F0F4] text-[#143B4D] border border-[#B4CED9] shrink-0">BC 2.3</span> </div> <div id="kpi-bench-cashflow" class="text-lg font-bold font-mono text-[#1B4D63] mt-1.5 tabular-nums truncate">Rp 0</div> <div class="text-[11px] text-[#544D44] mt-0.5">18.5% BM+PDRI PLB</div> </div> </section> <!-- LAYER 2.5: 5-SYSTEM ARCHITECTURE STRIP (WMS | WCS | TMS | ERP | CEISA) --> <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-5 gap-3.5"> <!-- WMS --> <div onclick="app.switchPage('operasional'); if(typeof switchOpsTab==='function') switchOpsTab('yard');" class="bg-[#FBF9F5] p-4 rounded-md border border-[#DDD5C5] cursor-pointer hover:border-[#1B4D63] transition group"> <div class="flex items-center justify-between gap-2"> <div class="inline-flex items-center gap-1.5"> <i data-lucide="boxes" class="w-4 h-4 text-[#1F1D1A]"></i> <span class="font-mono text-[11px] font-bold uppercase tracking-wider text-[#1F1D1A]">1. WMS</span> </div> <span class="text-[11px] font-medium text-[#1B4D63] group-hover:underline">108-Lot →</span> </div> <div id="dash-sys-wms-val" class="text-sm font-bold text-[#1F1D1A] mt-2 font-mono tabular-nums">0/108 Lot · 0/8 Kapal</div> <div class="text-[11px] text-[#544D44] mt-1">Alokasi Lot A/B/C &amp; Opname</div> </div> <!-- WCS --> <div onclick="app.switchPage('operasional'); if(typeof switchOpsTab==='function') switchOpsTab('wcs');" class="bg-[#FBF9F5] p-4 rounded-md border border-[#DDD5C5] cursor-pointer hover:border-[#1B4D63] transition group"> <div class="flex items-center justify-between gap-2"> <div class="inline-flex items-center gap-1.5"> <i data-lucide="cpu" class="w-4 h-4 text-[#491D8B]"></i> <span class="font-mono text-[11px] font-bold uppercase tracking-wider text-[#1F1D1A]">2. WCS · MHE</span> </div> <span class="text-[11px] font-medium text-[#1B4D63] group-hover:underline">PLC Log →</span> </div> <div id="dash-sys-wcs-val" class="text-sm font-bold text-[#1F1D1A] mt-2 font-mono tabular-nums">0 PLC · 11 Unit MHE</div> <div class="text-[11px] text-[#544D44] mt-1">STS, RTG, RFID, WB &amp; E-Seal</div> </div> <!-- TMS --> <div onclick="app.switchPage('operasional'); if(typeof switchOpsTab==='function') switchOpsTab('tms');" class="bg-[#FBF9F5] p-4 rounded-md border border-[#DDD5C5] cursor-pointer hover:border-[#1B4D63] transition group"> <div class="flex items-center justify-between gap-2"> <div class="inline-flex items-center gap-1.5"> <i data-lucide="truck" class="w-4 h-4 text-[#1F1D1A]"></i> <span class="font-mono text-[11px] font-bold uppercase tracking-wider text-[#1F1D1A]">3. TMS</span> </div> <span class="text-[11px] font-medium text-[#1B4D63] group-hover:underline">SPK →</span> </div> <div id="dash-sys-tms-val" class="text-sm font-bold text-[#1F1D1A] mt-2 font-mono tabular-nums">8/8 Truk Siap</div> <div class="text-[11px] text-[#544D44] mt-1">Armada Internal &amp; Eksternal</div> </div> <!-- ERP --> <div onclick="app.switchPage('erp');" class="bg-[#FBF9F5] p-4 rounded-md border border-[#DDD5C5] cursor-pointer hover:border-[#1B4D63] transition group"> <div class="flex items-center justify-between gap-2"> <div class="inline-flex items-center gap-1.5"> <i data-lucide="landmark" class="w-4 h-4 text-[#1F1D1A]"></i> <span class="font-mono text-[11px] font-bold uppercase tracking-wider text-[#1F1D1A]">4. ERP · ROI</span> </div> <span class="text-[11px] font-medium text-[#1B4D63] group-hover:underline">Ledger →</span> </div> <div id="dash-sys-erp-val" class="text-sm font-bold text-[#1F1D1A] mt-2 font-mono tabular-nums">Rp 0 · 0/0 Lunas</div> <div class="text-[11px] text-[#544D44] mt-1">Billing, Pajak PLB &amp; CAPEX</div> </div> <!-- CEISA --> <div onclick="app.switchPage('customs');" class="bg-[#FBF9F5] p-4 rounded-md border border-[#DDD5C5] cursor-pointer hover:border-[#1B4D63] transition group"> <div class="flex items-center justify-between gap-2"> <div class="inline-flex items-center gap-1.5"> <i data-lucide="file-check-2" class="w-4 h-4 text-[#1F1D1A]"></i> <span class="font-mono text-[11px] font-bold uppercase tracking-wider text-[#1F1D1A]">5. CEISA 4.0</span> </div> <span class="text-[11px] font-medium text-[#1B4D63] group-hover:underline">Pabean →</span> </div> <div id="dash-sys-ceisa-val" class="text-sm font-bold text-[#1F1D1A] mt-2 font-mono tabular-nums">0 Dok · 0 Hijau</div> <div class="text-[11px] text-[#544D44] mt-1">BC 2.3 / PEB 3.0, SPPB &amp; NPE</div> </div> </section> <!-- LAYER 2.6: AUTONOMOUS AI AGENT & GUARDRAIL LIVE STATUS STRIP --> <section id="dash-ai-strip" onclick="app.switchPage('ai')" class="bg-[#FBF9F5] px-4 py-3 rounded-md border border-[#DDD5C5] hover:border-[#1B4D63] transition cursor-pointer flex flex-wrap items-center justify-between gap-3"> <div class="flex items-center gap-3 min-w-0"> <div class="w-8 h-8 rounded bg-[#E6F0F4] border border-[#B4CED9] text-[#1B4D63] flex items-center justify-center shrink-0"> <i data-lucide="bot" class="w-4 h-4"></i> </div> <div class="min-w-0"> <div class="flex items-center gap-2 flex-wrap"> <span class="font-mono text-[11px] font-bold uppercase tracking-wider text-[#1F1D1A]">Autonomous AI Agent · Orkestrasi ReAct</span> <span id="dash-ai-mode-pill" class="px-2 py-0.5 rounded text-[11px] font-mono font-semibold bg-[#FFF8E1] text-[#8E6A00] border border-[#F1C21B]">STANDBY</span> <span id="dash-ai-hitl-pill" class="hidden px-2 py-0.5 rounded text-[11px] font-mono font-semibold bg-[#FFF1F1] text-[#A2191F] border border-[#FFB3B8]">0 HITL</span> <span id="dash-ai-weather-pill" class="hidden px-2 py-0.5 rounded text-[11px] font-mono font-semibold bg-[#FFF4E5] text-[#8A3800] border border-[#FF832B]">REROUTE CUACA AKTIF</span> </div> <div id="dash-ai-summary-text" class="text-[11.5px] text-[#544D44] mt-0.5 truncate"> Terhubung ke MySQL, WMS, TMS, ERP, CEISA 4.0 &amp; Peta Leaflet · Guardrail Otonom Rp 1.000.000
                    </div> </div> </div> <span class="text-xs font-semibold text-[#1B4D63] inline-flex items-center gap-1 shrink-0"> <span>Buka Konsol AI Agent</span> <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i> </span> </section> <!-- LAYER 2.7: PUSAT PENGECUALIAN OPERASIONAL ("JIKA TERJADI SESUATU" — UNIFIED EXCEPTION CENTER) --> <section id="dash-exception-center" class="bg-[#FBF9F5] rounded-md border border-[#DDD5C5] overflow-hidden"> <div class="px-4 py-3 border-b border-[#DDD5C5] bg-[#F4EFE6] flex flex-wrap items-center justify-between gap-2"> <div class="flex items-center gap-2"> <i data-lucide="alert-triangle" class="w-4 h-4 text-[#B28600]"></i> <h2 class="text-xs font-semibold uppercase tracking-wider text-[#1F1D1A]">Pusat Pengecualian Operasional (Exception Command Center)</h2> <span id="dash-exception-count" class="px-2 py-0.5 rounded text-[11px] font-mono font-bold bg-[#DEFBE6] text-[#0E6027] border border-[#A7F0BA]">0 ANOMALI AKTIF</span> </div> <span class="text-[11px] text-[#544D44]">Agregator otomatis: Jalur Merah/Hold · E-Seal Tamper · Gateways HTTP 503/DLQ · BCP Buffer · Eskalasi HITL · Opname Freeze</span> </div> <div id="dash-exception-list" class="p-3.5 space-y-2"> <div id="dash-exception-empty" class="flex items-center justify-between gap-3 px-3 py-2 rounded bg-[#DEFBE6]/40 border border-[#A7F0BA] text-xs text-[#0E6027]"> <span class="font-medium">Seluruh jalur operasional WMS, TMS, ERP &amp; CEISA 4.0 berjalan normal tanpa hambatan aktif.</span> <span class="font-mono text-[11px] font-bold">SLA TERJAGA</span> </div> </div> </section> <!-- LAYER 3: AREA ANALITIK GRAFIK --> <section class="flex flex-col lg:flex-row gap-5 h-auto lg:h-72 shrink-0"> <!-- Kiri: Tren Volume Truk (65%) --> <div class="w-full lg:w-[65%] bg-[#FBF9F5] p-5 rounded-md border border-[#DDD5C5] flex flex-col h-80 lg:h-full"> <div class="flex items-center justify-between flex-wrap gap-2"> <div> <h2 class="text-sm font-semibold text-[#1F1D1A]">Tren Volume Truk (7 Hari)</h2> <p class="text-[11px] text-[#544D44] mt-0.5">Arus kendaraan gate-in impor &amp; gate-out ekspor harian</p> </div> <div class="flex items-center gap-3"> <span class="inline-flex items-center gap-1.5 text-[11px] text-[#393939]"> <span class="w-2.5 h-2.5 rounded-sm bg-[#1B4D63]"></span> Gate-In (Impor)
                        </span> <span class="inline-flex items-center gap-1.5 text-[11px] text-[#393939]"> <span class="w-2.5 h-2.5 rounded-sm bg-[#198038]"></span> Gate-Out (Ekspor)
                        </span> <span id="dash-total-flow-badge" class="text-[11px] font-mono font-semibold text-[#1F1D1A] bg-[#F4EFE6] border border-[#DDD5C5] px-2.5 py-0.5 rounded">Total: 0 Unit</span> </div> </div> <div class="flex-1 mt-3 relative w-full min-h-[170px]"> <canvas id="chart-truck-volume"></canvas> </div> </div> <!-- Kanan: Distribusi Jalur CEISA (35%) --> <div class="w-full lg:w-[35%] bg-[#FBF9F5] p-5 rounded-md border border-[#DDD5C5] flex flex-col h-80 lg:h-full"> <div class="flex items-center justify-between"> <div> <h2 class="text-sm font-semibold text-[#1F1D1A]">Distribusi Jalur CEISA</h2> <p class="text-[11px] text-[#544D44] mt-0.5">Proporsi jalur hijau, kuning &amp; merah</p> </div> <span class="text-[11px] font-mono font-semibold text-[#1F1D1A] bg-[#F4EFE6] border border-[#DDD5C5] px-2 py-0.5 rounded">HARI INI</span> </div> <div class="flex-1 mt-3 relative w-full min-h-[170px] flex items-center justify-center"> <canvas id="chart-ceisa-distribution"></canvas> </div> </div> </section> <!-- LAYER 3.5: QUANTITATIVE ANALYTICS (MAE / MAPE FORECAST ACCURACY & CYCLE TIME EFFICIENCY) --> <section id="dash-forecast-analytics" class="grid grid-cols-1 lg:grid-cols-12 gap-5"> <!-- Left 8 cols: Actual vs Forecast Throughput (Chart.js) --> <div class="lg:col-span-8 bg-[#FBF9F5] rounded-md border border-[#DDD5C5] p-5 flex flex-col"> <div class="flex flex-wrap items-start justify-between gap-3 pb-3 border-b border-[#DDD5C5]"> <div> <div class="text-[11px] font-mono font-semibold uppercase tracking-wider text-[#1B4D63]">Analitik Peramalan Permintaan · Tabel plb_forecast_metrics</div> <h2 class="text-sm font-semibold text-[#1F1D1A] mt-0.5">Akurasi Peramalan Throughput Harian (Actual vs Forecast TEU)</h2> </div> <div class="flex items-center gap-2 font-mono text-[11px]"> <span id="dash-fc-mae-pill" class="px-2 py-1 rounded bg-[#F4EFE6] border border-[#DDD5C5] text-[#1F1D1A] font-semibold">MAE: 0.00 TEU</span> <span id="dash-fc-mape-pill" class="px-2 py-1 rounded bg-[#DEFBE6] border border-[#A7F0BA] text-[#0E6027] font-bold">MAPE: 0.00%</span> </div> </div> <div class="mt-3 relative w-full h-52"> <canvas id="chart-forecast-mape"></canvas> </div> <!-- Compact Live Observation Input (Recomputes MAE/MAPE in MySQL) --> <div class="mt-3 pt-3 border-t border-[#DDD5C5] flex flex-wrap items-center justify-between gap-2 text-xs"> <span class="text-[11px] font-mono text-[#544D44]">Rumus: MAE = (1/n) Σ|Actual−Forecast| · MAPE = (100%/n) Σ|(Actual−Forecast)/Actual|</span> <div class="flex items-center gap-1.5 flex-wrap"> <input id="fc-in-period" type="text" placeholder="H+1 (15 Okt)" class="w-28 px-2 py-1 rounded border border-[#C6C6C6] font-mono text-[11px] text-[#1F1D1A]"> <input id="fc-in-forecast" type="number" step="1" value="32" title="Forecast TEU" class="w-16 px-2 py-1 rounded border border-[#C6C6C6] font-mono text-[11px] text-[#1F1D1A]" placeholder="Fc"> <input id="fc-in-actual" type="number" step="1" value="34" title="Actual TEU" class="w-16 px-2 py-1 rounded border border-[#C6C6C6] font-mono text-[11px] text-[#1F1D1A]" placeholder="Act"> <button type="button" onclick="submitForecastObservation()" class="px-2.5 py-1 rounded bg-[#1B4D63] hover:bg-[#143B4D] text-white text-[11px] font-semibold transition">+ Uji Observasi</button> </div> </div> </div> <!-- Right 4 cols: Cycle Time Efficiency & Financial ROI Shortcut --> <div class="lg:col-span-4 bg-[#FBF9F5] rounded-md border border-[#DDD5C5] p-5 flex flex-col justify-between gap-4"> <div> <div class="text-[11px] font-mono font-semibold uppercase tracking-wider text-[#198038]">Efisiensi Siklus Waktu &amp; Finansial</div> <h2 class="text-sm font-semibold text-[#1F1D1A] mt-0.5">PLB·TOS Digital vs PLB Manual Siloed</h2> <div class="mt-4 space-y-3.5 text-xs"> <div> <div class="flex justify-between font-mono text-[11px] mb-1"> <span class="text-[#544D44]">Dwelling Time (Manual vs Digital)</span> <span id="dash-ct-dwell-save" class="font-bold text-[#198038]">-74.3%</span> </div> <div class="space-y-1"> <div class="flex items-center gap-2"> <span class="w-14 text-[11px] font-mono text-[#756C5F]">Manual</span> <div class="flex-1 bg-[#E0E0E0] h-2 rounded-sm overflow-hidden"><div class="bg-[#8D8D8D] h-2" style="width:100%"></div></div> <span id="dash-ct-dwell-man" class="w-12 text-right font-mono text-[11px] text-[#544D44]">72.0 j</span> </div> <div class="flex items-center gap-2"> <span class="w-14 text-[11px] font-mono text-[#1B4D63] font-semibold">PLB·TOS</span> <div class="flex-1 bg-[#E0E0E0] h-2 rounded-sm overflow-hidden"><div id="dash-ct-dwell-bar" class="bg-[#1B4D63] h-2" style="width:26%"></div></div> <span id="dash-ct-dwell-dig" class="w-12 text-right font-mono text-[11px] font-bold text-[#1F1D1A]">18.5 j</span> </div> </div> </div> <div> <div class="flex justify-between font-mono text-[11px] mb-1"> <span class="text-[#544D44]">Truck Turnaround Gate (TTT)</span> <span id="dash-ct-ttt-save" class="font-bold text-[#198038]">-76.8%</span> </div> <div class="space-y-1"> <div class="flex items-center gap-2"> <span class="w-14 text-[11px] font-mono text-[#756C5F]">Manual</span> <div class="flex-1 bg-[#E0E0E0] h-2 rounded-sm overflow-hidden"><div class="bg-[#8D8D8D] h-2" style="width:100%"></div></div> <span id="dash-ct-ttt-man" class="w-12 text-right font-mono text-[11px] text-[#544D44]">95 mnt</span> </div> <div class="flex items-center gap-2"> <span class="w-14 text-[11px] font-mono text-[#198038] font-semibold">PLB·TOS</span> <div class="flex-1 bg-[#E0E0E0] h-2 rounded-sm overflow-hidden"><div id="dash-ct-ttt-bar" class="bg-[#198038] h-2" style="width:23%"></div></div> <span id="dash-ct-ttt-dig" class="w-12 text-right font-mono text-[11px] font-bold text-[#1F1D1A]">22 mnt</span> </div> </div> </div> </div> </div> <div class="pt-3 border-t border-[#DDD5C5] space-y-2"> <div class="grid grid-cols-2 gap-2 text-xs"> <div class="p-2.5 rounded bg-[#F4EFE6] border border-[#DDD5C5]"> <div class="text-[11px] font-mono uppercase text-[#544D44]">Payback Period</div> <div id="dash-fin-payback" class="font-mono font-bold text-sm text-[#1F1D1A] mt-0.5 tabular-nums">7.9 Bln</div> </div> <div class="p-2.5 rounded bg-[#F4EFE6] border border-[#DDD5C5]"> <div class="text-[11px] font-mono uppercase text-[#544D44]">ROI Tahun ke-1</div> <div id="dash-fin-roi1" class="font-mono font-bold text-sm text-[#198038] mt-0.5 tabular-nums">52.2%</div> </div> </div> <button type="button" onclick="app.switchPage('erp')" class="w-full py-2 px-3 rounded bg-[#1B4D63] hover:bg-[#143B4D] text-white text-xs font-semibold transition inline-flex items-center justify-center gap-1.5"> <span>Buka Rincian CAPEX, OPEX &amp; ROI di ERP →</span> </button> </div> </div> </section> <!-- LAYER 4: TABEL LOG TERKINI --> <section class="pb-8"> <div class="bg-[#FBF9F5] rounded-md border border-[#DDD5C5] overflow-hidden"> <div class="px-5 py-4 border-b border-[#DDD5C5] flex items-center justify-between gap-3"> <div> <h2 class="text-sm font-semibold text-[#1F1D1A]">Aktivitas Gerbang &amp; Pabean Terkini</h2> <p class="text-[11px] text-[#544D44] mt-0.5">Log kontainer Inbound (BC 2.3) &amp; Outbound (PEB/NPE), pembacaan E-Seal, dan respon CEISA real-time dari MySQL</p> </div> <span class="inline-flex items-center gap-1.5 text-[11px] font-mono font-semibold text-[#0E6027] bg-[#DEFBE6] border border-[#A7F0BA] px-2.5 py-1 rounded"> <span class="w-1.5 h-1.5 rounded-full bg-[#198038]"></span> LIVE MYSQL
                    </span> </div> <div class="overflow-x-auto"> <table class="w-full text-left border-collapse"> <thead> <tr class="bg-[#F4EFE6] text-[#544D44] text-[11px] font-semibold uppercase tracking-wider border-b border-[#DDD5C5]"> <th class="py-2.5 px-4">Kontainer &amp; Alur</th> <th class="py-2.5 px-4">Truk TMS &amp; HS Code</th> <th class="py-2.5 px-4">Status E-Seal</th> <th class="py-2.5 px-4">Keputusan CEISA</th> <th class="py-2.5 px-4 text-right">Aksi</th> </tr> </thead> <tbody id="dashboard-live-tbody" class="divide-y divide-[#DDD5C5] text-xs"> </tbody> </table> </div> </div> </section> </div>
</div> <script> function renderDashboardFromDb() {
        const db = window.INITIAL_DB_DATA || {};
        const inbounds = db.inboundManifest || [];
        const outbounds = db.outboundExports || [];
        const slots = db.yardSlots || [];
        const sum = db.summary || {};

        // 1. Update KPI Cards strictly from real MySQL data
        const elTrucks = document.getElementById('kpi-dashboard-trucks');
        const gateInCnt = sum.gateInCount !== undefined
            ? Number(sum.gateInCount)
            : (inbounds.filter(i => Number(i.current_stage || 0) >= 2).length + outbounds.filter(o => Number(o.current_stage || 0) >= 1).length);
        if (elTrucks) elTrucks.innerText = String(gateInCnt);
        const elTrucksSub = document.getElementById('kpi-dashboard-trucks-sub');
        if (elTrucksSub) elTrucksSub.innerText = `${inbounds.length} Impor · ${outbounds.length} Ekspor`;

        const elTeus = document.getElementById('kpi-export-teus');
        const expTeus = sum.exportTeus !== undefined ? Number(sum.exportTeus) : outbounds.length * 2;
        if (elTeus) elTeus.innerText = `${expTeus} TEUs`;

        const totalSlots = slots.length || 108;
        const occupiedCount = slots.filter(s => s.container_no && s.slot_status !== 'EMPTY').length;
        const pct = sum.yardCapacityPct !== undefined ? sum.yardCapacityPct : Math.round((occupiedCount / totalSlots) * 100);
        const elPct = document.getElementById('kpi-dashboard-yard-pct');
        if (elPct) elPct.innerText = `${pct}%`;
        const elBar = document.getElementById('kpi-dashboard-yard-bar');
        if (elBar) elBar.style.width = `${pct}%`;

        // 1B. Update 4-System Command Strip (WMS | TMS | ERP | CEISA)
        const vSlots = db.vesselSlots || [];
        const occVs = sum.occupiedVesselSlots !== undefined ? sum.occupiedVesselSlots : vSlots.filter(v => v.container_no && v.slot_status !== 'EMPTY').length;
        const totVs = sum.totalVesselSlots || vSlots.length || 8;
        const elWms = document.getElementById('dash-sys-wms-val');
        if (elWms) elWms.innerText = `${occupiedCount}/${totalSlots} Lot · ${occVs}/${totVs} Kapal`;

        const trucks = db.tmsTrucks || [];
        const availTrk = sum.availableTrucks !== undefined ? sum.availableTrucks : trucks.filter(t => t.status === 'AVAILABLE').length;
        const totTrk = sum.totalTrucks !== undefined ? sum.totalTrucks : trucks.length;
        const elTms = document.getElementById('dash-sys-tms-val');
        if (elTms) elTms.innerText = `${availTrk}/${totTrk} Truk Siap`;

        const erpBillings = db.erpBilling || [];
        const erpSum = sum.erp || {};
        const totalBilled = Number(erpSum.totalBilledIdr !== undefined ? erpSum.totalBilledIdr : erpBillings.reduce((a, b) => a + Number(b.total_idr || 0), 0));
        const paidCnt = Number(erpSum.paidCount !== undefined ? erpSum.paidCount : erpBillings.filter(b => b.payment_status === 'PAID').length);
        const invCnt = Number(erpSum.invoiceCount !== undefined ? erpSum.invoiceCount : erpBillings.length);
        const elErp = document.getElementById('dash-sys-erp-val');
        if (elErp) elErp.innerText = `Rp ${totalBilled.toLocaleString('id-ID')} · ${paidCnt}/${invCnt} Lunas`;

        const totalDocs = inbounds.length + outbounds.length;
        const greenDocs = inbounds.filter(i => String(i.ceisa_status || '').toUpperCase().includes('HIJAU')).length
            + outbounds.filter(o => ['NPE_ISSUED', 'EXPORTED'].includes(String(o.npe_status || '').toUpperCase())).length;
        const elCeisa = document.getElementById('dash-sys-ceisa-val');
        if (elCeisa) elCeisa.innerText = `${totalDocs} Dok · ${greenDocs} Hijau/NPE`;

        // Real Average Dwelling Time from database
        let totalDwell = 0;
        inbounds.forEach(i => {
            totalDwell += (Number(i.pre_clearance_hrs || 0) + Number(i.customs_clearance_hrs || 0) + Number(i.post_clearance_hrs || 0));
        });
        const avgDwell = inbounds.length > 0 ? (totalDwell / inbounds.length) : (sum.avgDwellHours !== undefined ? Number(sum.avgDwellHours) : 0);
        const elDwell = document.getElementById('kpi-dwelling-avg');
        if (elDwell) elDwell.innerText = `${avgDwell.toFixed(1)} Jam`;
        const elDwellSub = document.getElementById('kpi-dwelling-sub');
        if (elDwellSub) {
            if (inbounds.length === 0) {
                elDwellSub.className = 'text-[11px] font-medium text-[#544D44] mt-1';
                elDwellSub.innerHTML = '<span>Menunggu data kargo</span>';
            } else if (avgDwell <= 48) {
                elDwellSub.className = 'text-[11px] font-medium text-[#198038] mt-1';
                elDwellSub.innerHTML = '<span>Target &lt; 2.0 Hari Tercapai</span>';
            } else {
                elDwellSub.className = 'text-[11px] font-medium text-[#DA1E28] mt-1';
                elDwellSub.innerHTML = '<span>Melebihi SLA 48 Jam (Perlu Evaluasi)</span>';
            }
        }

        // 1C. Update Live Autonomous AI Agent Status Strip
        const aiCfg = db.aiAgentSettings || {};
        const aiRuns = db.aiAgentRuns || [];
        const aiPending = Number(sum.aiPendingHitl !== undefined ? sum.aiPendingHitl : aiRuns.filter(r => r.status === 'AWAITING_HITL').length);
        const aiModePill = document.getElementById('dash-ai-mode-pill');
        if (aiModePill) {
            const prov = String(aiCfg.provider || 'gemini').toUpperCase();
            if (prov === 'OLLAMA') {
                aiModePill.className = 'px-2 py-0.5 rounded text-[11px] font-mono font-semibold bg-[#E6F0F4] text-[#143B4D] border border-[#B4CED9]';
                aiModePill.textContent = `LOCAL OLLAMA · ${aiCfg.model || 'qwen2.5:7b'}`;
            } else if (aiCfg.has_api_key) {
                aiModePill.className = 'px-2 py-0.5 rounded text-[11px] font-mono font-semibold bg-[#DEFBE6] text-[#0E6027] border border-[#A7F0BA]';
                aiModePill.textContent = `LIVE ${prov} · ${aiCfg.model || 'gemini-3.1-flash-lite-preview'}`;
            } else {
                aiModePill.className = 'px-2 py-0.5 rounded text-[11px] font-mono font-semibold bg-[#FFF8E1] text-[#8E6A00] border border-[#F1C21B]';
                aiModePill.textContent = `OFFLINE FALLBACK (${prov})`;
            }
        }
        const aiHitlPill = document.getElementById('dash-ai-hitl-pill');
        if (aiHitlPill) {
            aiHitlPill.classList.toggle('hidden', aiPending === 0);
            aiHitlPill.textContent = `${aiPending} MENUNGGU HITL`;
        }
        const aiWeatherPill = document.getElementById('dash-ai-weather-pill');
        if (aiWeatherPill) {
            aiWeatherPill.classList.toggle('hidden', !aiCfg.weather_reroute_active);
        }
        const aiSumTxt = document.getElementById('dash-ai-summary-text');
        if (aiSumTxt) {
            const limStr = Number(aiCfg.guardrail_max_cost_idr ?? 1000000).toLocaleString('id-ID');
            aiSumTxt.textContent = `${aiRuns.length} keputusan tersimpan di MySQL · ${aiPending} menunggu persetujuan Manajer (HITL) · Guardrail Otonom Rp ${limStr}`;
        }

        const pendingCount = inbounds.filter(i => {
            const st = (i.ceisa_status || '').toUpperCase();
            return st.includes('PENDING') || st.includes('MERAH') || st.includes('HOLD') || st.includes('REJECT') || st.includes('ERROR');
        }).length
            + outbounds.filter(o => {
                const st = (o.npe_status || '').toUpperCase();
                return st.includes('WAITING') || st.includes('HOLD') || st.includes('MERAH') || st.includes('REJECT');
            }).length;
        const elPend = document.getElementById('kpi-dashboard-pending');
        if (elPend) elPend.innerText = String(pendingCount);

        const allUnits = [...outbounds, ...inbounds];
        const tamperCount = allUnits.filter(u => (u.eseal_status || '').toUpperCase().includes('TAMPER') || (u.eseal_status || '').toUpperCase().includes('BREACH')).length;

        // 1D. Update Port KPI Benchmarks (OTIF >= 95%, YOR < 80%, TTT < 45m, Modal Kerja Pajak PLB)
        const otifVal = Number(sum.otifPct !== undefined ? sum.otifPct : 100);
        const otifEl = document.getElementById('kpi-bench-otif');
        const otifBadge = document.getElementById('kpi-bench-otif-badge');
        if (otifEl) otifEl.textContent = `${otifVal.toFixed(1)}%`;
        if (otifBadge) {
            if (otifVal >= 95) {
                otifBadge.className = 'px-2 py-0.5 rounded text-[11px] font-mono font-bold bg-[#DEFBE6] text-[#0E6027] border border-[#A7F0BA] shrink-0';
                otifBadge.textContent = 'SESUAI SLA';
            } else {
                otifBadge.className = 'px-2 py-0.5 rounded text-[11px] font-mono font-bold bg-[#FFF1F1] text-[#A2191F] border border-[#FFB3B8] shrink-0';
                otifBadge.textContent = 'DI BAWAH SLA';
            }
        }

        const yorVal = Number(sum.yorPct !== undefined ? sum.yorPct : pct);
        const yorEl = document.getElementById('kpi-bench-yor');
        const yorBadge = document.getElementById('kpi-bench-yor-badge');
        if (yorEl) yorEl.textContent = `${yorVal.toFixed(1)}%`;
        if (yorBadge) {
            if (yorVal < 80) {
                yorBadge.className = 'px-2 py-0.5 rounded text-[11px] font-mono font-bold bg-[#DEFBE6] text-[#0E6027] border border-[#A7F0BA] shrink-0';
                yorBadge.textContent = 'AMAN (<80%)';
            } else {
                yorBadge.className = 'px-2 py-0.5 rounded text-[11px] font-mono font-bold bg-[#FFF1F1] text-[#A2191F] border border-[#FFB3B8] shrink-0';
                yorBadge.textContent = 'KRITIS (≥80%)';
            }
        }

        const tttVal = Number(sum.avgTttMinutes !== undefined ? sum.avgTttMinutes : 0);
        const tttEl = document.getElementById('kpi-bench-ttt');
        const tttBadge = document.getElementById('kpi-bench-ttt-badge');
        if (tttEl) tttEl.textContent = `${tttVal.toFixed(1)} mnt`;
        if (tttBadge) {
            if (tttVal === 0) {
                tttBadge.className = 'px-2 py-0.5 rounded text-[11px] font-mono font-bold bg-[#E6F0F4] text-[#143B4D] border border-[#B4CED9] shrink-0';
                tttBadge.textContent = 'STANDBY';
            } else if (tttVal < 45) {
                tttBadge.className = 'px-2 py-0.5 rounded text-[11px] font-mono font-bold bg-[#DEFBE6] text-[#0E6027] border border-[#A7F0BA] shrink-0';
                tttBadge.textContent = 'CEPAT (<45m)';
            } else {
                tttBadge.className = 'px-2 py-0.5 rounded text-[11px] font-mono font-bold bg-[#FFF8E1] text-[#8E6A00] border border-[#F1C21B] shrink-0';
                tttBadge.textContent = 'LAMBAT (≥45m)';
            }
        }

        const cashSaved = Number(sum.cashflowSavedIdr !== undefined ? sum.cashflowSavedIdr : (erpSum.totalDeferredTaxIdr || 0));
        const cashEl = document.getElementById('kpi-bench-cashflow');
        if (cashEl) cashEl.textContent = `Rp ${cashSaved.toLocaleString('id-ID')}`;

        // 1E. Update Unified Exception Command Center ("Jika Terjadi Sesuatu")
        const excListEl = document.getElementById('dash-exception-list');
        const excCountEl = document.getElementById('dash-exception-count');
        const exceptions = (typeof window.plbGetActiveExceptions === 'function') ? window.plbGetActiveExceptions(db) : [];
        if (excCountEl) {
            excCountEl.textContent = `${exceptions.length} ANOMALI AKTIF`;
            excCountEl.className = exceptions.length > 0
                ? 'px-2 py-0.5 rounded text-[11px] font-mono font-bold bg-[#FFF1F1] text-[#A2191F] border border-[#FFB3B8]' : 'px-2 py-0.5 rounded text-[11px] font-mono font-bold bg-[#DEFBE6] text-[#0E6027] border border-[#A7F0BA]';
        }
        if (excListEl) {
            if (!exceptions.length) {
                excListEl.innerHTML = `<div id="dash-exception-empty" class="flex items-center justify-between gap-3 px-3 py-2 rounded bg-[#DEFBE6]/40 border border-[#A7F0BA] text-xs text-[#0E6027]"><span class="font-medium">Seluruh jalur operasional WMS, TMS, ERP &amp; CEISA 4.0 berjalan normal tanpa hambatan aktif.</span><span class="font-mono text-[11px] font-bold">SLA TERJAGA</span></div>`;
            } else {
                excListEl.innerHTML = exceptions.map((ex, idx) => {
                    const isCrit = ex.severity === 'CRITICAL';
                    const boxCls = isCrit ? 'bg-[#FFF1F1] border-[#FFB3B8] text-[#A2191F]' : 'bg-[#FFF8E1] border-[#F1C21B] text-[#8E6A00]';
                    const btnCls = isCrit ? 'bg-[#DA1E28] hover:bg-[#BA1B23] text-white' : 'bg-[#1B4D63] hover:bg-[#143B4D] text-white';
                    return ` <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 px-3.5 py-2.5 rounded border ${boxCls}"> <div class="min-w-0"> <div class="flex items-center gap-2 flex-wrap"> <span class="px-1.5 py-0.5 rounded bg-[#FBF9F5]/80 font-mono text-[11px] font-bold">${ex.severity}</span> <span class="font-mono text-[11px] font-bold">${ex.code}</span> <span class="text-xs font-semibold text-[#1F1D1A]">${ex.title}</span> </div> <div class="text-[11px] text-[#393939] mt-0.5">${ex.detail}</div> </div> <button type="button" onclick="window.plbExecuteExceptionAction(${idx})" class="px-3 py-1.5 rounded text-[11px] font-semibold transition shrink-0 cursor-pointer ${btnCls}"> Tangani Sekarang →
                            </button> </div> `;
                }).join('');
            }
        }
        const elAlert = document.getElementById('kpi-security-alerts');
        const elAlertSub = document.getElementById('kpi-security-alerts-sub');
        if (elAlert) {
            elAlert.innerText = String(tamperCount);
            if (tamperCount > 0) {
                elAlert.className = 'text-2xl font-bold font-mono text-[#DA1E28] tabular-nums';
                if (elAlertSub) elAlertSub.innerHTML = `<span class="text-[#DA1E28] font-semibold">${tamperCount} Segel Tampered / Rusak</span>`;
            } else {
                elAlert.className = 'text-2xl font-bold font-mono text-[#1F1D1A] tabular-nums';
                if (elAlertSub) elAlertSub.innerHTML = `<span class="text-[#198038]">Integritas E-Seal 100% Aman</span>`;
            }
        }

        // Toggle Quick-Start Card when Yard has 0 containers
        const qsCard = document.getElementById('dash-quickstart-card');
        if (qsCard) qsCard.classList.toggle('hidden', (inbounds.length + outbounds.length) > 0);

        // 1.5 Hydrate WCS System Card + Quantitative MAE/MAPE, Cycle Time & ROI Analytics
        const elWcsCard = document.getElementById('dash-sys-wcs-val');
        if (elWcsCard) {
            const wcsCnt = sum.wcsCommandCount ?? (db.wcsCommands ? db.wcsCommands.length : 0);
            const mheUnits = (db.wcsMheFleet && db.wcsMheFleet.length) ? db.wcsMheFleet.length : 11;
            elWcsCard.innerText = `${wcsCnt} PLC · ${mheUnits} Unit MHE`;
        }
        const an = db.analytics || null;
        if (an) {
            const setT = (id, v) => { const e = document.getElementById(id); if (e) e.innerText = v; };
            setT('kpi-bench-mape', `${Number(an.mapePct || 0).toFixed(2)}%`);
            setT('kpi-bench-mae-sub', `MAE: ${Number(an.maeTeu || 0).toFixed(2)} TEU`);
            const mapeB = document.getElementById('kpi-bench-mape-badge');
            if (mapeB) {
                const ok = Number(an.mapePct || 0) <= 10;
                mapeB.innerText = ok ? '< 10% AKURAT' : 'KALIBRASI';
                mapeB.className = ok
                    ? 'px-1.5 py-0.5 rounded text-[11px] font-mono font-bold bg-[#DEFBE6] text-[#0E6027] border border-[#A7F0BA] shrink-0' : 'px-1.5 py-0.5 rounded text-[11px] font-mono font-bold bg-[#FFF8E1] text-[#8E6A00] border border-[#F1C21B] shrink-0';
            }
            setT('dash-fc-mae-pill', `MAE: ${Number(an.maeTeu || 0).toFixed(2)} TEU`);
            setT('dash-fc-mape-pill', `MAPE: ${Number(an.mapePct || 0).toFixed(2)}% (${an.mapeGrade || 'AKURAT'})`);

            if (an.cycleTime) {
                const ct = an.cycleTime;
                setT('kpi-bench-cycle-save', `-${ct.dwellingSavingPct}%`);
                setT('kpi-bench-cycle-sub', `${ct.digitalDwellingHours}j vs ${ct.manualDwellingHours}j Manual`);
                setT('dash-ct-dwell-save', `-${ct.dwellingSavingPct}%`);
                setT('dash-ct-dwell-man', `${ct.manualDwellingHours} j`);
                setT('dash-ct-dwell-dig', `${ct.digitalDwellingHours} j`);
                const dBar = document.getElementById('dash-ct-dwell-bar');
                if (dBar) dBar.style.width = Math.min(100, Math.max(8, (ct.digitalDwellingHours / Math.max(1, ct.manualDwellingHours)) * 100)).toFixed(1) + '%';
                setT('dash-ct-ttt-save', `-${ct.tttSavingPct}%`);
                setT('dash-ct-ttt-man', `${ct.manualGateTttMin} mnt`);
                setT('dash-ct-ttt-dig', `${ct.digitalGateTttMin} mnt`);
                const tBar = document.getElementById('dash-ct-ttt-bar');
                if (tBar) tBar.style.width = Math.min(100, Math.max(8, (ct.digitalGateTttMin / Math.max(1, ct.manualGateTttMin)) * 100)).toFixed(1) + '%';
            }
            if (an.financial) {
                setT('dash-fin-payback', `${an.financial.paybackMonths} Bln`);
                setT('dash-fin-roi1', `+${an.financial.roi1YearPct}%`);
            }

            // Render Chart.js Actual vs Forecast (MAE/MAPE)
            const fcCanvas = document.getElementById('chart-forecast-mape');
            if (fcCanvas && typeof Chart !== 'undefined' && Array.isArray(an.forecastSeries) && an.forecastSeries.length) {
                const labels = an.forecastSeries.map(s => s.period_label);
                const fcVals = an.forecastSeries.map(s => s.forecast_teu);
                const acVals = an.forecastSeries.map(s => s.actual_teu);
                if (window._plbForecastChart) {
                    window._plbForecastChart.data.labels = labels;
                    window._plbForecastChart.data.datasets[0].data = acVals;
                    window._plbForecastChart.data.datasets[1].data = fcVals;
                    window._plbForecastChart.update('none');
                } else {
                    window._plbForecastChart = new Chart(fcCanvas.getContext('2d'), {
                        type: 'line',
                        data: {
                            labels,
                            datasets: [
                                {
                                    label: 'Actual Throughput (TEU)',
                                    data: acVals,
                                    borderColor: '#1B4D63',
                                    backgroundColor: 'rgba(15, 98, 254, 0.08)',
                                    borderWidth: 2,
                                    pointRadius: 3,
                                    tension: 0.25,
                                    fill: true
                                },
                                {
                                    label: 'Forecast Model (TEU)',
                                    data: fcVals,
                                    borderColor: '#1F1D1A',
                                    borderDash: [5, 4],
                                    borderWidth: 1.75,
                                    pointRadius: 2.5,
                                    tension: 0.25,
                                    fill: false
                                }
                            ]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: {
                                legend: { position: 'top', align: 'end', labels: { boxWidth: 12, font: { family: 'IBM Plex Mono, monospace', size: 10 } } }
                            },
                            scales: {
                                x: { grid: { display: false }, ticks: { font: { family: 'IBM Plex Mono, monospace', size: 9.5 }, color: '#544D44' } },
                                y: { beginAtZero: false, grid: { color: '#EDEDED' }, ticks: { font: { family: 'IBM Plex Mono, monospace', size: 10 }, color: '#544D44' } }
                            }
                        }
                    });
                }
            }
        }

        // 2. Render Tabel Aktivitas Gerbang & Pabean Terkini dari Database
        const tbody = document.getElementById('dashboard-live-tbody');
        if (!tbody) return;

        const combined = [
            ...outbounds.map(o => ({
                container_no: o.container_no,
                flow: 'OUTBOUND · EKSPOR',
                flowBadge: 'bg-[#DEFBE6] text-[#0E6027] border-[#A7F0BA]',
                truck: o.tms_truck || 'Menunggu TMS',
                hs: `${o.hs_code} (${(o.commodity || '').slice(0, 24)})`,
                eseal: `${o.eseal_id} · ${o.eseal_status}`,
                isTamper: (o.eseal_status || '').toUpperCase().includes('TAMPER') || (o.eseal_status || '').toUpperCase().includes('BREACH'),
                ceisa: (o.npe_status === 'NPE_ISSUED' || o.npe_status === 'EXPORTED') ? `${o.npe_status === 'EXPORTED' ? 'EXPORTED' : 'NPE Terbit'} (${o.npe_number && o.npe_number !== '-' ? o.npe_number : 'NPE'})` : o.npe_status,
                isOk: o.npe_status === 'NPE_ISSUED' || o.npe_status === 'EXPORTED',
                owner: o.exporter
            })),
            ...inbounds.map(i => ({
                container_no: i.container_no,
                flow: 'INBOUND · IMPOR',
                flowBadge: 'bg-[#E6F0F4] text-[#143B4D] border-[#B4CED9]',
                truck: i.tms_truck || 'Di Kapal / Yard',
                hs: `${i.hs_code} (${(i.commodity || '').slice(0, 24)})`,
                eseal: `${i.eseal_id} · ${i.eseal_status}`,
                isTamper: (i.eseal_status || '').toUpperCase().includes('TAMPER') || (i.eseal_status || '').toUpperCase().includes('BREACH'),
                ceisa: i.ceisa_status,
                isOk: (i.ceisa_status || '').includes('HIJAU') || (i.ceisa_status || '').includes('RELEASED'),
                owner: i.importer
            }))
        ];

        if (!combined.length) {
            tbody.innerHTML = `<tr><td colspan="5" class="py-10 text-center text-[#756C5F] text-xs">Belum ada aktivitas kontainer di database. Silakan daftarkan kontainer baru di menu <button type="button" onclick="app.switchPage('input')" class="text-[#1B4D63] font-semibold hover:underline">Input Simulasi</button>.</td></tr>`;
            return;
        }

        tbody.innerHTML = combined.slice(0, 10).map(row => {
            const sealBadge = row.isTamper
                ? `<span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-mono font-semibold bg-[#FFF1F1] text-[#A2191F] border border-[#FFB3B8]"><span class="w-1.5 h-1.5 rounded-full bg-[#DA1E28] mr-1.5"></span>${row.eseal}</span>` : `<span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-mono font-medium bg-[#DEFBE6] text-[#0E6027] border border-[#A7F0BA]"><span class="w-1.5 h-1.5 rounded-full bg-[#198038] mr-1.5"></span>${row.eseal}</span>`;

            const ceisaBadge = row.isOk
                ? `<span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-mono font-semibold bg-[#E6F0F4] text-[#143B4D] border border-[#B4CED9]">${row.ceisa}</span>` : `<span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-mono font-semibold bg-[#FCF4D6] text-[#8E6A00] border border-[#F1C21B]">${row.ceisa}</span>`;

            return ` <tr class="hover:bg-[#F4EFE6]/70 transition-colors"> <td class="py-3 px-4"> <div class="font-mono font-semibold text-[#1F1D1A]">${row.container_no}</div> <span class="inline-block mt-1 px-1.5 py-0.5 rounded text-[11px] font-mono font-semibold border ${row.flowBadge}">${row.flow}</span> </td> <td class="py-3 px-4"> <div class="font-mono font-medium text-[#1F1D1A]">${row.truck}</div> <div class="text-[11px] text-[#544D44] mt-0.5">HS ${row.hs}</div> </td> <td class="py-3 px-4">${sealBadge}</td> <td class="py-3 px-4">${ceisaBadge}</td> <td class="py-3 px-4 text-right"> <button onclick="app.switchPage('customs')" class="text-[#1B4D63] hover:text-[#143B4D] font-semibold text-xs transition-colors">Buka CEISA →</button> </td> </tr> `;
        }).join('');
    }

    window.submitForecastObservation = async function () {
        const pEl = document.getElementById('fc-in-period');
        const fEl = document.getElementById('fc-in-forecast');
        const aEl = document.getElementById('fc-in-actual');
        const period = (pEl && pEl.value.trim()) ? pEl.value.trim() : ('H+' + new Date().toTimeString().slice(0, 5));
        const fc = Number(fEl ? fEl.value : 32) || 32;
        const ac = Number(aEl ? aEl.value : 34) || 34;
        try {
            const res = await fetch('api.php?action=add_forecast_observation', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ period_label: period, forecast_teu: fc, actual_teu: ac })
            });
            const json = await res.json();
            if (json.data) {
                window.INITIAL_DB_DATA = json.data;
                if (window.app && typeof app.onDatabaseUpdated === 'function') app.onDatabaseUpdated(json.data);
                renderDashboardFromDb();
            }
            if (typeof window.plbNotify === 'function') window.plbNotify(json.message || 'Observasi forecast disimpan.', 'success');
            if (pEl) pEl.value = '';
        } catch (e) {
            if (typeof window.plbNotify === 'function') window.plbNotify('Gagal menyimpan observasi forecast.', 'error');
        }
    };

    document.addEventListener('DOMContentLoaded', () => {
        setTimeout(renderDashboardFromDb, 150);
    });
</script>
