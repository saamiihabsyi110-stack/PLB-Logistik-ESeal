<!-- ============================================================================
     HALAMAN ERP & BILLING — IBM CARBON / MARITIME LIGHT + SHEETJS + HIGHLIGHT.JS
     Pemisahan Tegas 4 Sistem: WMS (Stok & Lot) | TMS (Armada) | ERP (Biaya & Gateway CEISA) | CEISA (Bea Cukai)
     ============================================================================ -->
<div id="page-erp" class="<?= (isset($initialPage) && $initialPage === 'erp') ? '' : 'hidden' ?> w-full flex-1 min-h-0 overflow-y-auto flex flex-col bg-[#F4EFE6] text-[#1F1D1A] font-sans"> <!-- LAYER 1: HEADER & STRICT PAYMENT POLICY TOGGLE --> <header class="px-6 py-4 bg-[#FBF9F5] border-b border-[#DDD5C5] flex flex-col lg:flex-row lg:items-center justify-between gap-4 shrink-0"> <div> <div class="flex items-center gap-2 flex-wrap text-[11px] font-mono uppercase tracking-wider text-[#756C5F]"> <span>SYSTEM DOMAIN</span> <span>/</span> <span class="text-[#1B4D63] font-semibold">ERP · BILLING &amp; ORCHESTRATOR</span> <span class="text-[#6B6256]">·</span> <span class="normal-case text-[#544D44]"><code>erp_billing</code> &amp; <code>inter_system_logs</code></span> </div> <h1 class="font-semibold text-xl text-[#1F1D1A] tracking-tight mt-0.5">ERP Keuangan, Billing Logistik &amp; Orchestrator CEISA</h1> <p class="text-[#544D44] text-xs mt-0.5"> Kalkulasi biaya <b>WMS</b> (THC, Sewa Yard, Karantina Blok B) + <b>TMS</b> (Trucking) + <b>PNBP Pabean</b>, pencatatan <b>Penangguhan Pajak PLB (BC 2.3)</b>, dan gerbang resmi <b>ERP → CEISA</b>.
            </p> </div> <div class="flex flex-wrap items-center gap-2"> <!-- Strict Payment Gate Toggle --> <label class="inline-flex items-center gap-2 px-3 py-1.5 rounded bg-[#F4EFE6] border border-[#DDD5C5] text-xs font-medium text-[#1F1D1A] cursor-pointer select-none" title="Jika aktif, Tahap 5 (Gate-Out / Muat Kapal) diblokir oleh backend sampai Invoice ERP berstatus PAID"> <input type="checkbox" id="chk-erp-require-payment" onchange="toggleErpStrictPaymentPolicy(this.checked)" class="w-3.5 h-3.5 rounded accent-[#1B4D63]"> <span>Wajibkan Lunas ERP (Tahap 5)</span> <span id="erp-policy-badge" class="px-1.5 py-0.5 rounded text-[11px] font-mono font-bold bg-[#E0E0E0] text-[#544D44]">OFF</span> </label> <button type="button" onclick="if(window.app && app.syncDatabaseState) app.syncDatabaseState();" class="px-3 py-1.5 rounded bg-[#1B4D63] hover:bg-[#143B4D] text-white text-xs font-semibold transition flex items-center gap-1.5"> <i data-lucide="refresh-cw" class="w-3.5 h-3.5"></i> <span>Sync ERP DB</span> </button> </div> </header> <div class="p-6 space-y-5 flex-1"> <!-- Toast Feedback --> <div id="erp-page-toast" class="hidden rounded-md px-4 py-3 border text-xs font-medium flex items-center justify-between gap-3"></div> <!-- LAYER 2: UNIFIED 5-METRIC ERP FINANCIAL TELEMETRY STRIP --> <section class="bg-[#FBF9F5] border border-[#DDD5C5] rounded-md grid grid-cols-2 lg:grid-cols-5 divide-y lg:divide-y-0 lg:divide-x divide-[#DDD5C5]"> <div class="p-4"> <span class="text-[11px] font-semibold uppercase tracking-wider text-[#544D44]">Total Tagihan Kas (IDR)</span> <div id="erp-kpi-total-billed" class="text-xl font-bold font-mono text-[#1F1D1A] mt-1.5 tabular-nums">Rp 0</div> <div id="erp-kpi-inv-count" class="text-[11px] text-[#544D44] mt-1">0 Invoice Aktif (Non-Pajak Tangguh)</div> </div> <div class="p-4"> <span class="text-[11px] font-semibold uppercase tracking-wider text-[#198038]">Total Lunas (PAID)</span> <div id="erp-kpi-total-paid" class="text-xl font-bold font-mono text-[#198038] mt-1.5 tabular-nums">Rp 0</div> <div id="erp-kpi-paid-count" class="text-[11px] text-[#544D44] mt-1">0 Invoice Lunas</div> </div> <div class="p-4"> <span class="text-[11px] font-semibold uppercase tracking-wider text-[#B28600]">Piutang Berjalan (UNPAID)</span> <div id="erp-kpi-total-unpaid" class="text-xl font-bold font-mono text-[#B28600] mt-1.5 tabular-nums">Rp 0</div> <div id="erp-kpi-unpaid-count" class="text-[11px] text-[#544D44] mt-1">0 Menunggu Pembayaran</div> </div> <div class="p-4" title="Bea Masuk 5% + PPN 11% + PPh 22 2.5% untuk BC 2.3 ditangguhkan oleh Fasilitas PLB (Rp 0 kas, tidak masuk tagihan total_idr)"> <span class="text-[11px] font-semibold uppercase tracking-wider text-[#1B4D63]">Modal Kerja Terjaga / Pajak PLB</span> <div id="erp-kpi-deferred-tax" class="text-xl font-bold font-mono text-[#1B4D63] mt-1.5 tabular-nums">Rp 0</div> <div id="erp-kpi-cashflow-note" class="text-[11px] text-[#544D44] mt-1">18.5% BM+PDRI Ditangguhkan (Rp 0 Kas)</div> </div> <div class="p-4"> <span class="text-[11px] font-semibold uppercase tracking-wider text-[#544D44]">Event Lintas 4 Sistem</span> <div id="erp-kpi-events" class="text-xl font-bold font-mono text-[#1F1D1A] mt-1.5 tabular-nums">0</div> <div class="text-[11px] text-[#544D44] mt-1">Log Terverifikasi HMAC-SHA256</div> </div> </section> <!-- LAYER 3: ARSITEKTUR PEMISAHAN 5 SISTEM LIVE (WMS | WCS | TMS | ERP | CEISA) --> <div class="bg-[#FBF9F5] rounded-md border border-[#DDD5C5] p-4"> <div class="flex flex-wrap items-center justify-between gap-2 pb-3 mb-3 border-b border-[#DDD5C5]"> <div class="flex items-center gap-2"> <i data-lucide="network" class="w-4 h-4 text-[#1B4D63]"></i> <h2 class="text-xs font-semibold uppercase tracking-wider text-[#1F1D1A]">Peta Batas Tanggung Jawab 5 Sistem (Zero Overlap)</h2> </div> <span class="text-[11px] font-mono text-[#544D44]">Alur Resmi: ERP ↔ CEISA → ERP → WMS → WCS (MHE) &amp; TMS → ERP</span> </div> <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3 text-xs"> <div onclick="app.switchPage('operasional'); if(typeof switchOpsTab==='function') switchOpsTab('yard');" class="cursor-pointer p-3.5 rounded-md border border-[#DDD5C5] bg-[#F4EFE6]/50 hover:border-[#1B4D63] transition space-y-1.5"> <div class="flex items-center justify-between gap-1"> <span class="inline-flex items-center gap-1.5 font-semibold text-[#1F1D1A]"> <i data-lucide="boxes" class="w-3.5 h-3.5 text-[#544D44]"></i> <span>1. WMS</span> </span> <span id="erp-arch-wms-stat" class="font-mono text-[11px] font-semibold px-1.5 py-0.5 rounded bg-[#FBF9F5] border border-[#DDD5C5] text-[#1F1D1A]">0/108 Lot</span> </div> <p class="text-[11px] text-[#544D44] leading-relaxed">Alokasi 108 lot (A/B/C), 8 slot kapal, &amp; Opname Freeze. Mendelegasikan eksekusi ke WCS &amp; TMS.</p> </div> <div onclick="app.switchPage('operasional'); if(typeof switchOpsTab==='function') switchOpsTab('wcs');" class="cursor-pointer p-3.5 rounded-md border border-[#DDD5C5] bg-[#F4EFE6]/50 hover:border-[#1B4D63] transition space-y-1.5"> <div class="flex items-center justify-between gap-1"> <span class="inline-flex items-center gap-1.5 font-semibold text-[#1F1D1A]"> <i data-lucide="cpu" class="w-3.5 h-3.5 text-[#491D8B]"></i> <span>2. WCS · MHE</span> </span> <span id="erp-arch-wcs-stat" class="font-mono text-[11px] font-semibold px-1.5 py-0.5 rounded bg-[#FBF9F5] border border-[#DDD5C5] text-[#1F1D1A]">0 PLC</span> </div> <p class="text-[11px] text-[#544D44] leading-relaxed">Menerjemahkan lot WMS menjadi instruksi PLC (OPC-UA/Modbus/MQTT) untuk STS, RTG, RFID, WB &amp; E-Seal.</p> </div> <div onclick="app.switchPage('operasional'); if(typeof switchOpsTab==='function') switchOpsTab('tms');" class="cursor-pointer p-3.5 rounded-md border border-[#DDD5C5] bg-[#F4EFE6]/50 hover:border-[#1B4D63] transition space-y-1.5"> <div class="flex items-center justify-between gap-1"> <span class="inline-flex items-center gap-1.5 font-semibold text-[#1F1D1A]"> <i data-lucide="truck" class="w-3.5 h-3.5 text-[#544D44]"></i> <span>3. TMS</span> </span> <span id="erp-arch-tms-stat" class="font-mono text-[11px] font-semibold px-1.5 py-0.5 rounded bg-[#FBF9F5] border border-[#DDD5C5] text-[#1F1D1A]">8/8 Siap</span> </div> <p class="text-[11px] text-[#544D44] leading-relaxed">Mengatur armada <code>INTERNAL_YARD</code> &amp; <code>EXTERNAL_TMS</code> serta mengeksekusi SPK dari WMS.</p> </div> <div class="p-3.5 rounded-md border-2 border-[#1B4D63] bg-[#E6F0F4]/40 space-y-1.5"> <div class="flex items-center justify-between gap-1"> <span class="inline-flex items-center gap-1.5 font-semibold text-[#143B4D]"> <i data-lucide="landmark" class="w-3.5 h-3.5 text-[#1B4D63]"></i> <span>4. ERP (Aktif)</span> </span> <span id="erp-arch-erp-stat" class="font-mono text-[11px] font-semibold px-1.5 py-0.5 rounded bg-[#1B4D63] text-white">0 Invoice</span> </div> <p class="text-[11px] text-[#393939] leading-relaxed">Koordinator bisnis, billing logistik, penangguhan pajak PLB 18.5%, analisis CAPEX/ROI &amp; gerbang CEISA.</p> </div> <div onclick="app.switchPage('customs');" class="cursor-pointer p-3.5 rounded-md border border-[#DDD5C5] bg-[#F4EFE6]/50 hover:border-[#1B4D63] transition space-y-1.5"> <div class="flex items-center justify-between gap-1"> <span class="inline-flex items-center gap-1.5 font-semibold text-[#1F1D1A]"> <i data-lucide="file-check-2" class="w-3.5 h-3.5 text-[#544D44]"></i> <span>5. CEISA 4.0</span> </span> <span id="erp-arch-ceisa-stat" class="font-mono text-[11px] font-semibold px-1.5 py-0.5 rounded bg-[#FBF9F5] border border-[#DDD5C5] text-[#1F1D1A]">0 Dok</span> </div> <p class="text-[11px] text-[#544D44] leading-relaxed">Otoritas Bea Cukai eksternal: verifikasi BC 2.3 / PEB 3.0, penetapan SPPB/NPE &amp; otorisasi E-Seal JT701.</p> </div> </div> </div> <!-- LAYER 3B: INTERACTIVE 5-SYSTEM UML SEQUENCE DIAGRAM (MERMAID.JS) --> <div id="erp-sequence-card" class="bg-[#FBF9F5] rounded-md border border-[#DDD5C5] p-4 space-y-3"> <div class="flex flex-wrap items-center justify-between gap-2 pb-2.5 border-b border-[#DDD5C5]"> <div class="flex items-center gap-2"> <i data-lucide="git-compare-arrows" class="w-4 h-4 text-[#1B4D63]"></i> <div> <h2 class="text-xs font-semibold uppercase tracking-wider text-[#1F1D1A]">Diagram Sequence UML — Integrasi 5 Sistem (ERP ↔ CEISA → WMS → WCS/MHE &amp; TMS)</h2> <p class="text-[11px] text-[#544D44]">Visualisasi batas domain antar-sistem: ERP sebagai gerbang CEISA, WMS mendelegasikan PLC ke WCS (MHE) &amp; SPK ke TMS.</p> </div> </div> <div class="flex items-center gap-1 text-[11px] font-mono"> <button type="button" onclick="window.plbZoomMermaid && window.plbZoomMermaid('erp-mermaid-canvas', -0.15)" class="px-2 py-1 rounded bg-[#F4EFE6] hover:bg-[#E0E0E0] border border-[#DDD5C5] text-[#1F1D1A] font-semibold" title="Perkecil Diagram">−</button> <button type="button" onclick="window.plbZoomMermaid && window.plbZoomMermaid('erp-mermaid-canvas', 0)" id="erp-mermaid-canvas-zoom" class="px-2.5 py-1 rounded bg-[#F4EFE6] hover:bg-[#E0E0E0] border border-[#DDD5C5] text-[#1F1D1A] font-semibold" title="Reset Zoom 100%">100%</button> <button type="button" onclick="window.plbZoomMermaid && window.plbZoomMermaid('erp-mermaid-canvas', 0.15)" class="px-2 py-1 rounded bg-[#F4EFE6] hover:bg-[#E0E0E0] border border-[#DDD5C5] text-[#1F1D1A] font-semibold" title="Perbesar Diagram">+</button> </div> </div> <div class="plb-mermaid-viewport"> <div id="erp-mermaid-canvas" class="plb-mermaid-canvas text-xs text-[#756C5F] font-mono">Memuat Sequence Diagram UML 4 Sistem...</div> </div> </div> <!-- LAYER 4: TABEL LEDGER BIAYA & INVOICE ERP PER KONTAINER --> <div class="bg-[#FBF9F5] rounded-md border border-[#DDD5C5] overflow-hidden"> <div class="px-5 py-4 border-b border-[#DDD5C5] flex flex-wrap items-center justify-between gap-3"> <div> <h3 class="text-sm font-semibold text-[#1F1D1A]">Ledger Biaya Logistik &amp; Invoice ERP (<code class="text-[#1B4D63]">erp_billing</code>)</h3> <p class="text-[11px] text-[#544D44] mt-0.5">Kalkulasi otomatis dari WMS (THC Rp 1,85jt + Yard Rp 450rb + Karantina Rp 750rb), TMS (Internal Rp 650rb / Eksternal Rp 2,4jt per trip), &amp; PNBP Pabean (Rp 500rb).</p> </div> <div class="flex items-center gap-2"> <span id="erp-ledger-badge" class="px-2.5 py-1 rounded bg-[#F4EFE6] text-[#1F1D1A] border border-[#DDD5C5] font-mono text-[11px] font-semibold">0 Invoice</span> <button type="button" onclick="exportErpBillingExcel()" class="px-3 py-1.5 rounded bg-[#FBF9F5] hover:bg-[#F4EFE6] text-[#1F1D1A] border border-[#DDD5C5] text-xs font-semibold transition inline-flex items-center gap-1.5" title="Unduh seluruh Ledger Invoice ERP dalam format Excel (.xlsx)"> <i data-lucide="file-spreadsheet" class="w-3.5 h-3.5 text-[#198038]"></i> <span>Ekspor Excel (.xlsx)</span> </button> </div> </div> <div class="overflow-x-auto"> <table class="w-full text-left text-xs"> <thead> <tr class="text-[11px] font-semibold uppercase tracking-wider text-[#544D44] border-b border-[#DDD5C5] bg-[#F4EFE6]"> <th class="py-2.5 px-4">Invoice &amp; Kontainer</th> <th class="py-2.5 px-3">WMS (THC + Yard + Karantina)</th> <th class="py-2.5 px-3">TMS (Trucking)</th> <th class="py-2.5 px-3">PNBP &amp; Pajak Tangguh PLB</th> <th class="py-2.5 px-3">Total Kas (IDR)</th> <th class="py-2.5 px-3">Status &amp; CEISA</th> <th class="py-2.5 px-4 text-right">Aksi ERP</th> </tr> </thead> <tbody id="erp-billing-tbody" class="divide-y divide-[#DDD5C5]"> <tr> <td colspan="7" class="py-8 text-center text-[#756C5F] text-xs"> Belum ada invoice ERP. Daftarkan kontainer di menu <b>Input Simulasi</b> untuk membuat ledger biaya otomatis.
                            </td> </tr> </tbody> </table> </div> </div> <!-- LAYER 4B: ANALISIS FINANSIAL & KELAYAKAN INVESTASI (CAPEX · OPEX · PAYBACK · ROI) --> <section id="erp-financial-roi-card" class="bg-[#FBF9F5] rounded-md border border-[#DDD5C5] overflow-hidden"> <div class="px-5 py-4 border-b border-[#DDD5C5] bg-[#F4EFE6] flex flex-wrap items-center justify-between gap-3"> <div> <span class="text-[11px] font-mono font-semibold uppercase tracking-wider text-[#1B4D63]">Analisis Finansial Proyek · PT Marunda Terminal Otomasi</span> <h3 class="text-sm font-semibold text-[#1F1D1A] mt-0.5">Kelayakan Investasi Perangkat Keras &amp; Sistem (CAPEX, OPEX, Payback &amp; ROI)</h3> </div> <button type="button" onclick="exportFinancialRoiExcel()" class="px-3 py-1.5 rounded bg-[#FBF9F5] hover:bg-[#F4EFE6] text-[#1F1D1A] border border-[#DDD5C5] text-xs font-semibold transition inline-flex items-center gap-1.5"> <i data-lucide="file-spreadsheet" class="w-3.5 h-3.5 text-[#198038]"></i> <span>Ekspor CAPEX/ROI (.xlsx)</span> </button> </div> <!-- 4-KPI Financial Investment Summary --> <div class="grid grid-cols-2 lg:grid-cols-4 divide-y lg:divide-y-0 lg:divide-x divide-[#DDD5C5] border-b border-[#DDD5C5]"> <div class="p-4"> <div class="text-[11px] font-mono uppercase text-[#544D44]">Total CAPEX Awal</div> <div id="roi-kpi-capex" class="text-lg font-bold font-mono text-[#1F1D1A] mt-1 tabular-nums">Rp 485.000.000</div> <div class="text-[11px] text-[#544D44] mt-0.5">E-Seal, RFID, Weighbridge &amp; Server</div> </div> <div class="p-4"> <div class="text-[11px] font-mono uppercase text-[#544D44]">Net Benefit / Bulan</div> <div id="roi-kpi-net-monthly" class="text-lg font-bold font-mono text-[#198038] mt-1 tabular-nums">Rp 61.500.000</div> <div id="roi-kpi-opex-sub" class="text-[11px] text-[#544D44] mt-0.5">Saving Rp 86jt − OPEX Rp 24,5jt</div> </div> <div class="p-4"> <div class="text-[11px] font-mono uppercase text-[#544D44]">Payback Period</div> <div id="roi-kpi-payback" class="text-lg font-bold font-mono text-[#1B4D63] mt-1 tabular-nums">7.9 Bulan</div> <div class="text-[11px] text-[#544D44] mt-0.5">CAPEX / Net Benefit Bulanan</div> </div> <div class="p-4"> <div class="text-[11px] font-mono uppercase text-[#544D44]">ROI Tahun 1 / Tahun 3</div> <div id="roi-kpi-pct" class="text-lg font-bold font-mono text-[#198038] mt-1 tabular-nums">+52.2% / +356.5%</div> <div class="text-[11px] text-[#544D44] mt-0.5">Di luar likuiditas Pajak Tangguh 18.5%</div> </div> </div> <!-- 2-Column Breakdown Table: CAPEX vs OPEX/Savings --> <div class="grid grid-cols-1 lg:grid-cols-2 divide-y lg:divide-y-0 lg:divide-x divide-[#DDD5C5] text-xs"> <div> <div class="px-4 py-2.5 bg-[#F4EFE6] border-b border-[#DDD5C5] font-mono text-[11px] font-semibold uppercase text-[#544D44]"> A. Rincian Belanja Modal Perangkat &amp; Integrasi (CAPEX)
                    </div> <table class="w-full text-left"> <tbody id="roi-capex-tbody" class="divide-y divide-[#DDD5C5]"> <tr><td colspan="3" class="py-4 px-4 text-[#756C5F]">Memuat rincian CAPEX...</td></tr> </tbody> </table> </div> <div> <div class="px-4 py-2.5 bg-[#F4EFE6] border-b border-[#DDD5C5] font-mono text-[11px] font-semibold uppercase text-[#544D44]"> B. Efisiensi Operasional vs OPEX Bulanan (Cashflow Impact)
                    </div> <table class="w-full text-left"> <tbody id="roi-opex-tbody" class="divide-y divide-[#DDD5C5]"> <tr><td colspan="2" class="py-4 px-4 text-[#756C5F]">Memuat rincian OPEX &amp; Efisiensi...</td></tr> </tbody> </table> </div> </div> </section> <!-- LAYER 5: LIVE STREAM KOMUNIKASI ANTAR 5 SISTEM (WMS <-> WCS <-> TMS <-> ERP <-> CEISA) --> <div class="bg-[#FBF9F5] rounded-md border border-[#DDD5C5] overflow-hidden"> <div class="px-5 py-4 border-b border-[#DDD5C5] flex flex-wrap items-center justify-between gap-3"> <div> <h3 class="text-sm font-semibold text-[#1F1D1A]">Stream Pertukaran Data Antar 5 Sistem (<code class="text-[#1B4D63]">inter_system_logs</code>)</h3> <p class="text-[11px] text-[#544D44] mt-0.5">Setiap transaksi antar WMS, WCS (MHE), TMS, ERP, dan CEISA dicatat lengkap dengan sistem pengirim, penerima, dan payload JSON-nya.</p> </div> <div class="flex flex-wrap items-center gap-1.5 text-[11px]"> <button type="button" onclick="setErpLogFilter('ALL')" id="erp-log-flt-ALL" class="px-2.5 py-1 rounded bg-[#1B4D63] text-[#FBF9F5] font-semibold">Semua</button> <button type="button" onclick="setErpLogFilter('WMS->WCS')" id="erp-log-flt-WMS->WCS" class="px-2.5 py-1 rounded bg-[#F4EFE6] text-[#393939] border border-[#DDD5C5] hover:bg-[#E0E0E0] font-medium">WMS → WCS</button> <button type="button" onclick="setErpLogFilter('WMS->TMS')" id="erp-log-flt-WMS->TMS" class="px-2.5 py-1 rounded bg-[#F4EFE6] text-[#393939] border border-[#DDD5C5] hover:bg-[#E0E0E0] font-medium">WMS → TMS</button> <button type="button" onclick="setErpLogFilter('ERP->CEISA')" id="erp-log-flt-ERP->CEISA" class="px-2.5 py-1 rounded bg-[#F4EFE6] text-[#393939] border border-[#DDD5C5] hover:bg-[#E0E0E0] font-medium">ERP → CEISA</button> <button type="button" onclick="setErpLogFilter('CEISA->ERP')" id="erp-log-flt-CEISA->ERP" class="px-2.5 py-1 rounded bg-[#F4EFE6] text-[#393939] border border-[#DDD5C5] hover:bg-[#E0E0E0] font-medium">CEISA → ERP</button> <button type="button" onclick="setErpLogFilter('TO_ERP')" id="erp-log-flt-TO_ERP" class="px-2.5 py-1 rounded bg-[#F4EFE6] text-[#393939] border border-[#DDD5C5] hover:bg-[#E0E0E0] font-medium">WMS/TMS → ERP</button> <button type="button" onclick="exportErpLogsExcel()" class="ml-1 px-2.5 py-1 rounded bg-[#FBF9F5] hover:bg-[#F4EFE6] text-[#1F1D1A] border border-[#DDD5C5] font-semibold inline-flex items-center gap-1" title="Ekspor Audit Log Lintas 4 Sistem ke Excel (.xlsx)"> <i data-lucide="download" class="w-3 h-3 text-[#198038]"></i> <span>.xlsx</span> </button> </div> </div> <div class="grid grid-cols-1 lg:grid-cols-12 divide-y lg:divide-y-0 lg:divide-x divide-[#DDD5C5]"> <div class="lg:col-span-7 max-h-[340px] overflow-y-auto divide-y divide-[#DDD5C5]" id="erp-inter-system-list"> <div class="p-6 text-center text-[#756C5F] text-xs">Belum ada event komunikasi lintas 4 sistem.</div> </div> <div class="lg:col-span-5 p-4 bg-[#EFE9DE] text-[#1F1D1A] flex flex-col"> <div class="flex items-center justify-between border-b border-[#D4CAB6] pb-2 mb-2.5"> <span class="text-[11px] font-mono font-semibold uppercase tracking-wider text-[#1B4D63]">JSON Payload Inspector</span> <span id="erp-json-selected-route" class="text-[11px] font-mono text-[#6B6256]">-</span> </div> <pre id="erp-json-preview" class="tos-code-block text-[11px] font-mono text-[#1F1D1A] overflow-auto max-h-[280px] whitespace-pre-wrap p-0 border-0">// Klik salah satu baris log di kiri untuk memeriksa JSON pertukaran antar sistem.</pre> </div> </div> </div> </div>
</div> <script>
let currentErpLogFilter = 'ALL';

function formatIdrShort(val) {
    return 'Rp ' + Number(val || 0).toLocaleString('id-ID');
}

function showErpToast(msg, type = 'success') {
    const el = document.getElementById('erp-page-toast');
    if (!el) return;
    el.classList.remove('hidden');
    if (type === 'error') {
        el.className = 'rounded-md px-4 py-3 border text-xs font-medium flex items-center justify-between gap-3 bg-[#FFF1F1] border-[#FFB3B8] text-[#A2191F]';
    } else if (type === 'warn') {
        el.className = 'rounded-md px-4 py-3 border text-xs font-medium flex items-center justify-between gap-3 bg-[#FCF4D6] border-[#F1C21B] text-[#8E6A00]';
    } else {
        el.className = 'rounded-md px-4 py-3 border text-xs font-medium flex items-center justify-between gap-3 bg-[#DEFBE6] border-[#A7F0BA] text-[#0E6027]';
    }
    el.innerHTML = `<span>${msg}</span><button type="button" onclick="this.parentElement.classList.add('hidden')" class="opacity-70 hover:opacity-100 font-bold">×</button>`;
}

function setErpLogFilter(flt) {
    currentErpLogFilter = flt;
    ['ALL', 'WMS->WCS', 'WMS->TMS', 'ERP->CEISA', 'CEISA->ERP', 'TO_ERP'].forEach(k => {
        const b = document.getElementById('erp-log-flt-' + k);
        if (!b) return;
        b.className = (k === flt)
            ? 'px-2.5 py-1 rounded bg-[#1B4D63] text-[#FBF9F5] font-semibold' : 'px-2.5 py-1 rounded bg-[#F4EFE6] text-[#393939] border border-[#DDD5C5] hover:bg-[#E0E0E0] font-medium';
    });
    renderErpPageFromDb();
}

function inspectErpLogJson(logId) {
    const db = window.INITIAL_DB_DATA || {};
    const logs = db.interSystemLogs || [];
    const item = logs.find(l => Number(l.id) === Number(logId));
    const pre = document.getElementById('erp-json-preview');
    const lbl = document.getElementById('erp-json-selected-route');
    if (!item || !pre) return;
    if (lbl) lbl.textContent = `${item.source_system} → ${item.target_system} (${item.event_type})`;
    try {
        const parsed = item.payload_json ? JSON.parse(item.payload_json) : { event_type: item.event_type, summary: item.summary };
        const payloadObj = {
            route: `${item.source_system} -> ${item.target_system}`,
            event_type: item.event_type,
            container_no: item.container_no,
            http_status: Number(item.http_status || 200),
            timestamp: item.event_time,
            payload: parsed
        };
        if (typeof window.plbHighlightJson === 'function') {
            window.plbHighlightJson(pre, payloadObj);
        } else {
            pre.textContent = JSON.stringify(payloadObj, null, 2);
        }
    } catch (e) {
        pre.textContent = item.payload_json || item.summary;
    }
}

function exportErpBillingExcel() {
    const db = window.INITIAL_DB_DATA || {};
    const invoices = db.erpBilling || [];
    if (!invoices.length) {
        showErpToast('Belum ada data invoice ERP untuk diekspor ke Excel.', 'warn');
        return;
    }
    const rows = invoices.map(inv => ({
        'No. Invoice': inv.invoice_no,
        'No. Kontainer': inv.container_no,
        'Alur': inv.flow_type,
        'Perusahaan': inv.company_name,
        'THC Handling (IDR)': Number(inv.thc_handling_idr || 0),
        'Sewa Yard (IDR)': Number(inv.yard_storage_idr || 0),
        'Karantina Blok B (IDR)': Number(inv.quarantine_surcharge_idr || 0),
        'Trucking TMS (IDR)': Number(inv.tms_trucking_idr || 0),
        'PNBP Pabean (IDR)': Number(inv.customs_pnbp_idr || 0),
        'Pajak Tangguh PLB (IDR)': Number(inv.deferred_tax_idr || 0),
        'Total Kas (IDR)': Number(inv.total_idr || 0),
        'Status Bayar': inv.payment_status,
        'Status CEISA': inv.ceisa_submission_status
    }));
    const ok = typeof window.plbExportExcel === 'function' ? window.plbExportExcel(rows, 'ERP_Billing_PLB', `PLB_ERP_Billing_${new Date().toISOString().slice(0, 10)}.xlsx`)
        : false;
    if (ok) showErpToast(`Berhasil mengekspor ${rows.length} invoice ERP ke file Excel (.xlsx).`);
}

function exportErpLogsExcel() {
    const db = window.INITIAL_DB_DATA || {};
    const logs = db.interSystemLogs || [];
    if (!logs.length) {
        showErpToast('Belum ada event komunikasi lintas 4 sistem untuk diekspor.', 'warn');
        return;
    }
    const rows = logs.map(l => ({
        'Waktu': l.event_time,
        'Pengirim': l.source_system,
        'Penerima': l.target_system,
        'Event Type': l.event_type,
        'Kontainer': l.container_no || '-',
        'HTTP Status': Number(l.http_status || 200),
        'Ringkasan': l.summary || '-' }));
    const ok = typeof window.plbExportExcel === 'function' ? window.plbExportExcel(rows, 'Inter_System_Logs', `PLB_InterSystem_Logs_${new Date().toISOString().slice(0, 10)}.xlsx`)
        : false;
    if (ok) showErpToast(`Berhasil mengekspor ${rows.length} log komunikasi 4 sistem ke Excel (.xlsx).`);
}

async function toggleErpStrictPaymentPolicy(enabled) {
    try {
        const res = await fetch('api.php?action=set_erp_settings', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ require_erp_payment: Boolean(enabled) })
        });
        const json = await res.json();
        if (json.success && json.data) {
            if (window.app && typeof app.onDatabaseUpdated === 'function') app.onDatabaseUpdated(json.data);
            showErpToast(enabled
                ? 'Kebijakan ketat AKTIF: Tahap 5 (Gate-Out / Muat Kapal) mewajibkan Invoice ERP berstatus PAID.' : 'Kebijakan fleksibel AKTIF: Status bayar ERP tampil sebagai indikator tanpa memblokir animasi 3D.',
                enabled ? 'warn' : 'success' );
        }
    } catch (e) {
        console.error(e);
    }
}

async function payErpInvoiceAction(containerNo) {
    try {
        const res = await fetch('api.php?action=pay_erp_invoice', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ container_no: containerNo })
        });
        const json = await res.json();
        if (!json.success) {
            showErpToast(json.message || 'Gagal melunasi invoice ERP.', 'error');
            return;
        }
        if (json.data && window.app && typeof app.onDatabaseUpdated === 'function') {
            app.onDatabaseUpdated(json.data);
        }
        showErpToast(`Invoice <b>${json.invoice_no}</b> untuk kontainer <b>${containerNo}</b> resmi berstatus <b>PAID</b>. Sinyal rilis finansial ERP → WMS terkirim.`);
        if (window.app && app.guidedHandoff && app.guidedHandoff.active && app.guidedHandoff.stepKey === 'ERP_GATE_CHECK') {
            app.completeGuidedHandoffAndReturn({ paid: true, containerNo: containerNo });
        }
    } catch (e) {
        console.error(e);
    }
}

async function erpSubmitToCeisaAction(containerNo) {
    try {
        const res = await fetch('api.php?action=erp_submit_to_ceisa', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ container_no: containerNo })
        });
        const json = await res.json();
        if (!json.success) {
            showErpToast(json.message || 'Gagal mengirim dokumen ke CEISA.', 'error');
            return;
        }
        if (json.data && window.app && typeof app.onDatabaseUpdated === 'function') {
            app.onDatabaseUpdated(json.data);
        }
        showErpToast(`ERP resmi mengirim dokumen pabean & PNBP kontainer <b>${containerNo}</b> ke <b>CEISA 4.0</b> (Event <code>ERP → CEISA</code> tercatat).`);
    } catch (e) {
        console.error(e);
    }
}

function renderErpPageFromDb() {
    const db = window.INITIAL_DB_DATA || {};
    const summary = db.summary || {};
    const erpSum = summary.erp || {};
    const invoices = db.erpBilling || [];
    const logs = db.interSystemLogs || [];
    const reqPay = Boolean((db.erpSettings && db.erpSettings.require_erp_payment) || erpSum.requireErpPayment);

    const setTxt = (id, v) => { const el = document.getElementById(id); if (el) el.textContent = v; };

    // Sync policy checkbox & badge
    const chk = document.getElementById('chk-erp-require-payment');
    const polBadge = document.getElementById('erp-policy-badge');
    if (chk) chk.checked = reqPay;
    if (polBadge) {
        polBadge.textContent = reqPay ? 'STRICT ON' : 'OFF';
        polBadge.className = reqPay
            ? 'px-1.5 py-0.5 rounded text-[11px] font-mono font-bold bg-[#FFF1F1] text-[#A2191F] border border-[#FFB3B8]' : 'px-1.5 py-0.5 rounded text-[11px] font-mono font-bold bg-[#E0E0E0] text-[#544D44]';
    }

    // 4-System strip stats
    setTxt('erp-arch-wms-stat', `${summary.occupiedSlots || 0}/${summary.totalSlots || 108} Lot`);
    setTxt('erp-arch-tms-stat', `${summary.availableTrucks || 0}/${summary.totalTrucks || 8} Siap`);
    setTxt('erp-arch-erp-stat', `${invoices.length} Invoice`);
    const totalDocs = (db.inboundManifest || []).length + (db.outboundExports || []).length;
    setTxt('erp-arch-ceisa-stat', `${totalDocs} Dokumen`);

    // 5 Executive Financial KPIs
    setTxt('erp-kpi-total-billed', formatIdrShort(erpSum.totalBilledIdr || 0));
    setTxt('erp-kpi-inv-count', `${invoices.length} Invoice Aktif (Non-Pajak Tangguh)`);
    setTxt('erp-kpi-total-paid', formatIdrShort(erpSum.totalPaidIdr || 0));
    setTxt('erp-kpi-paid-count', `${erpSum.paidCount || 0} Invoice Lunas`);
    setTxt('erp-kpi-total-unpaid', formatIdrShort(erpSum.totalUnpaidIdr || 0));
    setTxt('erp-kpi-unpaid-count', `${erpSum.unpaidCount || 0} Menunggu Pembayaran`);
    setTxt('erp-kpi-deferred-tax', formatIdrShort(erpSum.totalDeferredTaxIdr || 0));
    setTxt('erp-kpi-events', String(logs.length));
    setTxt('erp-ledger-badge', `${invoices.length} Invoice`);

    // Billing table
    const tbody = document.getElementById('erp-billing-tbody');
    if (tbody) {
        if (!invoices.length) {
            tbody.innerHTML = `<tr><td colspan="7" class="py-8 text-center text-[#756C5F] text-xs">Belum ada invoice ERP. Daftarkan kontainer di menu <b>Input Simulasi</b> untuk membuat ledger biaya otomatis.</td></tr>`;
        } else {
            tbody.innerHTML = invoices.map(inv => {
                const isPaid = inv.payment_status === 'PAID';
                const flowBadge = inv.flow_type === 'OUTBOUND' ? '<span class="px-1.5 py-0.5 rounded bg-[#DEFBE6] text-[#0E6027] border border-[#A7F0BA] font-mono text-[11px] font-semibold">OUTBOUND</span>' : '<span class="px-1.5 py-0.5 rounded bg-[#E6F0F4] text-[#143B4D] border border-[#B4CED9] font-mono text-[11px] font-semibold">INBOUND</span>';
                const payBadge = isPaid
                    ? '<span class="px-2 py-0.5 rounded bg-[#DEFBE6] text-[#0E6027] border border-[#A7F0BA] font-mono text-[11px] font-semibold">PAID</span>' : '<span class="px-2 py-0.5 rounded bg-[#FCF4D6] text-[#8E6A00] border border-[#F1C21B] font-mono text-[11px] font-semibold">UNPAID</span>';
                const ceisaBadge = inv.ceisa_submission_status === 'CLEARED_BY_CEISA' ? '<span class="text-[11px] font-mono text-[#198038] font-semibold">CEISA: CLEARED</span>' : (inv.ceisa_submission_status === 'CUSTOMS_HOLD' ? '<span class="text-[11px] font-mono text-[#DA1E28] font-semibold">CEISA: HOLD</span>' : `<span class="text-[11px] font-mono text-[#544D44]">CEISA: ${inv.ceisa_submission_status}</span>`);
                const qrHtml = Number(inv.quarantine_surcharge_idr) > 0
                    ? `<div class="text-[11px] text-[#DA1E28] font-semibold">+Karantina: ${formatIdrShort(inv.quarantine_surcharge_idr)}</div>` : '';
                const dtaxHtml = Number(inv.deferred_tax_idr) > 0
                    ? `<div class="text-[11px] text-[#1B4D63] font-medium" title="Ditangguhkan oleh Fasilitas PLB BC 2.3 (Rp 0 kas)">Tangguh PLB: ${formatIdrShort(inv.deferred_tax_idr)}</div>` : '<div class="text-[11px] text-[#756C5F]">Ekspor (Rp 0 Tangguh)</div>';

                return ` <tr id="erp-row-${inv.container_no}" data-erp-cn="${inv.container_no}" class="hover:bg-[#F4EFE6]/70 transition"> <td class="py-3 px-4"> <div class="flex items-center gap-1.5"> <span class="font-mono font-semibold text-[#1F1D1A]">${inv.invoice_no}</span> ${flowBadge}
                            </div> <div class="font-mono text-[11px] font-semibold text-[#1B4D63] mt-0.5">${inv.container_no}</div> <div class="text-[11px] text-[#544D44] truncate max-w-[180px]">${inv.company_name}</div> </td> <td class="py-3 px-3 font-mono text-[11px] tabular-nums"> <div>THC: <b>${formatIdrShort(inv.thc_handling_idr)}</b></div> <div class="text-[11px] text-[#544D44]">Yard: ${formatIdrShort(inv.yard_storage_idr)}</div> ${qrHtml}
                        </td> <td class="py-3 px-3 font-mono text-[11px] font-semibold text-[#1F1D1A] tabular-nums"> ${formatIdrShort(inv.tms_trucking_idr)}
                        </td> <td class="py-3 px-3 font-mono text-[11px] tabular-nums"> <div>PNBP: <b>${formatIdrShort(inv.customs_pnbp_idr)}</b></div> ${dtaxHtml}
                        </td> <td class="py-3 px-3 font-mono text-xs font-bold text-[#1F1D1A] whitespace-nowrap tabular-nums"> ${formatIdrShort(inv.total_idr)}
                        </td> <td class="py-3 px-3"> <div>${payBadge}</div> <div class="mt-1">${ceisaBadge}</div> </td> <td class="py-3 px-4 text-right whitespace-nowrap space-x-1"> <button type="button" onclick="window.plbExportPdfInvoice && window.plbExportPdfInvoice('${inv.container_no}')" class="px-2 py-1 rounded bg-[#F4EFE6] hover:bg-[#E0E0E0] text-[#1F1D1A] border border-[#DDD5C5] text-[11px] font-semibold transition" title="Unduh Invoice Resmi ERP (PDF)"> PDF
                            </button> <button type="button" onclick="erpSubmitToCeisaAction('${inv.container_no}')" class="px-2.5 py-1 rounded bg-[#FBF9F5] hover:bg-[#E6F0F4] text-[#1B4D63] border border-[#B4CED9] text-[11px] font-semibold transition" title="Kirim resmi ERP → CEISA 4.0"> Kirim CEISA
                            </button> ${!isPaid ? `<button type="button" onclick="payErpInvoiceAction('${inv.container_no}')" class="px-2.5 py-1 rounded bg-[#198038] hover:bg-[#0E6027] text-white text-[11px] font-semibold transition">Lunasi</button>` : '<span class="text-[11px] font-mono text-[#198038] font-semibold px-1.5">Selesai</span>'}
                        </td> </tr> `;
            }).join('');
        }
    }

    // Hydrate WCS Architecture Card & Financial CAPEX/OPEX/ROI Section
    const elWcsArch = document.getElementById('erp-arch-wcs-stat');
    if (elWcsArch) elWcsArch.textContent = `${(db.wcsCommands || []).length} PLC`;
    const fin = db.analytics && db.analytics.financial ? db.analytics.financial : null;
    if (fin) {
        const sTxt = (id, v) => { const e = document.getElementById(id); if (e) e.textContent = v; };
        sTxt('roi-kpi-capex', formatIdrShort(fin.totalCapexIdr));
        sTxt('roi-kpi-net-monthly', formatIdrShort(fin.netMonthlyBenefitIdr));
        sTxt('roi-kpi-opex-sub', `Saving ${formatIdrShort(fin.grossMonthlySavingsIdr)} − OPEX ${formatIdrShort(fin.monthlyOpexIdr)}`);
        sTxt('roi-kpi-payback', `${fin.paybackMonths} Bulan`);
        sTxt('roi-kpi-pct', `+${fin.roi1YearPct}% / +${fin.roi3YearPct}%`);
        const capTb = document.getElementById('roi-capex-tbody');
        if (capTb && Array.isArray(fin.capexItems)) {
            capTb.innerHTML = fin.capexItems.map(it => ` <tr> <td class="py-2.5 px-4"><div class="font-medium text-[#1F1D1A]">${it.item}</div><div class="text-[11px] font-mono text-[#756C5F]">${it.category} · ${it.qty}</div></td> <td class="py-2.5 px-4 text-right font-mono font-semibold text-[#1F1D1A] whitespace-nowrap tabular-nums">${formatIdrShort(it.total_idr)}</td> </tr> `).join('') + `<tr class="bg-[#F4EFE6]"><td class="py-2.5 px-4 font-semibold text-[#1F1D1A]">TOTAL INVESTASI AWAL (CAPEX)</td><td class="py-2.5 px-4 text-right font-mono font-bold text-[#1B4D63] tabular-nums">${formatIdrShort(fin.totalCapexIdr)}</td></tr>`;
        }
        const opTb = document.getElementById('roi-opex-tbody');
        if (opTb) {
            const savRows = (fin.savingsItems || []).map(it => ` <tr> <td class="py-2 px-4 text-[#1F1D1A]"><span class="px-1.5 py-0.5 rounded bg-[#DEFBE6] text-[#0E6027] font-mono text-[11px] font-semibold mr-1.5">SAVING</span>${it.item}</td> <td class="py-2 px-4 text-right font-mono font-semibold text-[#198038] whitespace-nowrap tabular-nums">+${formatIdrShort(it.monthly_idr)}</td> </tr> `).join('');
            const opRows = (fin.opexItems || []).map(it => ` <tr> <td class="py-2 px-4 text-[#393939]"><span class="px-1.5 py-0.5 rounded bg-[#FFF1F1] text-[#A2191F] font-mono text-[11px] font-semibold mr-1.5">OPEX</span>${it.item}</td> <td class="py-2 px-4 text-right font-mono font-semibold text-[#A2191F] whitespace-nowrap tabular-nums">−${formatIdrShort(it.monthly_idr)}</td> </tr> `).join('');
            opTb.innerHTML = savRows + opRows + `<tr class="bg-[#F4EFE6]"><td class="py-2.5 px-4 font-semibold text-[#1F1D1A]">NET BENEFIT BULANAN (PER BULAN)</td><td class="py-2.5 px-4 text-right font-mono font-bold text-[#198038] tabular-nums">+${formatIdrShort(fin.netMonthlyBenefitIdr)}</td></tr>`;
        }
    }

    // Inter-system logs stream
    const listEl = document.getElementById('erp-inter-system-list');
    if (listEl) {
        const filtered = logs.filter(l => {
            if (currentErpLogFilter === 'ALL') return true;
            if (currentErpLogFilter === 'WMS->WCS') return l.source_system === 'WMS' && l.target_system === 'WCS';
            if (currentErpLogFilter === 'WMS->TMS') return l.source_system === 'WMS' && l.target_system === 'TMS';
            if (currentErpLogFilter === 'ERP->CEISA') return l.source_system === 'ERP' && l.target_system === 'CEISA';
            if (currentErpLogFilter === 'CEISA->ERP') return l.source_system === 'CEISA' && l.target_system === 'ERP';
            if (currentErpLogFilter === 'TO_ERP') return (l.source_system === 'WMS' || l.source_system === 'TMS' || l.source_system === 'WCS') && l.target_system === 'ERP';
            return true;
        });

        const sysBadge = (sys) => {
            if (sys === 'WMS') return '<span class="px-1.5 py-0.5 rounded bg-[#E6F0F4] text-[#143B4D] border border-[#B4CED9] font-mono text-[11px] font-semibold">WMS</span>';
            if (sys === 'WCS') return '<span class="px-1.5 py-0.5 rounded bg-[#F6F2FF] text-[#491D8B] border border-[#D4BBFF] font-mono text-[11px] font-semibold">WCS</span>';
            if (sys === 'TMS') return '<span class="px-1.5 py-0.5 rounded bg-[#DEFBE6] text-[#0E6027] border border-[#A7F0BA] font-mono text-[11px] font-semibold">TMS</span>';
            if (sys === 'ERP') return '<span class="px-1.5 py-0.5 rounded bg-[#F4EFE6] text-[#1F1D1A] border border-[#C6C6C6] font-mono text-[11px] font-semibold">ERP</span>';
            return '<span class="px-1.5 py-0.5 rounded bg-[#FCF4D6] text-[#8E6A00] border border-[#F1C21B] font-mono text-[11px] font-semibold">CEISA</span>';
        };

        if (!filtered.length) {
            listEl.innerHTML = `<div class="p-6 text-center text-[#756C5F] text-xs">Belum ada event komunikasi untuk filter ini.</div>`;
        } else {
            listEl.innerHTML = filtered.map(l => ` <div onclick="inspectErpLogJson(${l.id})" class="p-3 hover:bg-[#F4EFE6]/70 cursor-pointer transition flex items-start justify-between gap-3"> <div class="min-w-0 space-y-1"> <div class="flex items-center gap-1.5 flex-wrap"> <span class="font-mono text-[11px] text-[#756C5F]">${l.event_time}</span> ${sysBadge(l.source_system)}
                            <span class="text-[#756C5F] text-[11px]">→</span> ${sysBadge(l.target_system)}
                            <span class="font-mono text-[11px] font-semibold text-[#1F1D1A]">${l.event_type}</span> </div> <p class="text-[11px] text-[#544D44] leading-snug">${l.summary}</p> </div> <span class="px-1.5 py-0.5 rounded font-mono text-[11px] font-semibold shrink-0 border ${Number(l.http_status) >= 400 ? 'bg-[#FFF1F1] text-[#A2191F] border-[#FFB3B8]' : 'bg-[#DEFBE6] text-[#0E6027] border-[#A7F0BA]'}">HTTP ${l.http_status || 200}</span> </div> `).join('');
        }
    }
}

window.exportFinancialRoiExcel = function () {
    const fin = window.INITIAL_DB_DATA && window.INITIAL_DB_DATA.analytics && window.INITIAL_DB_DATA.analytics.financial;
    if (!fin) return;
    const rows = [
        ...(fin.capexItems || []).map(i => ({ Kelompok: 'CAPEX', Item: i.item, Kategori: i.category, Qty: i.qty, Nominal_IDR: i.total_idr })),
        ...(fin.savingsItems || []).map(i => ({ Kelompok: 'SAVING_BULANAN', Item: i.item, Kategori: 'Efisiensi', Qty: '1 Bulan', Nominal_IDR: i.monthly_idr })),
        ...(fin.opexItems || []).map(i => ({ Kelompok: 'OPEX_BULANAN', Item: i.item, Kategori: 'Operasional', Qty: '1 Bulan', Nominal_IDR: -i.monthly_idr })),
        { Kelompok: 'RINGKASAN', Item: `Payback Period (${fin.paybackMonths} Bulan) · ROI 1Y (+${fin.roi1YearPct}%) · ROI 3Y (+${fin.roi3YearPct}%)`, Kategori: 'ROI', Qty: '-', Nominal_IDR: fin.netMonthlyBenefitIdr }
    ];
    if (typeof window.plbExportExcel === 'function') {
        const fname = `PT_MTO_CAPEX_ROI_${new Date().toISOString().slice(0, 10)}.xlsx`;
        window.plbExportExcel(rows, 'CAPEX_OPEX_ROI', fname);
        showErpToast(`Analisis CAPEX/OPEX/ROI berhasil diekspor ke ${fname}.`, 'success');
    }
};

document.addEventListener('DOMContentLoaded', () => {
    renderErpPageFromDb();
});
</script>
