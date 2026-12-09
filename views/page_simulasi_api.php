<?php // views/page_simulasi_api.php — Inter-System JSON Exchange Console (IBM Carbon Light + Highlight.js) ?>
<div id="page-poc" class="<?= (isset($initialPage) && in_array($initialPage, ['poc', 'api', 'simulasi_api'], true)) ? '' : 'hidden' ?> w-full h-full overflow-y-auto flex flex-col bg-[#F4EFE6] text-[#1F1D1A]"> <!-- TOP BAR --> <header class="px-6 py-4 bg-[#FBF9F5] border-b border-[#DDD5C5] flex flex-col xl:flex-row xl:items-center justify-between gap-4 shrink-0"> <div> <div class="flex items-center gap-2 flex-wrap text-[11px] font-mono uppercase tracking-wider text-[#756C5F]"> <span class="text-[#1B4D63] font-semibold">INTER-SYSTEM JSON EXCHANGE</span> <span>·</span> <span>HMAC-SHA256 + ANTI-REPLAY NONCE</span> <span>·</span> <span>LIVE MYSQL &amp; 3D SYNC</span> </div> <h1 class="text-xl font-semibold text-[#1F1D1A] tracking-tight mt-0.5">Gateway Pertukaran Data JSON (WMS → TMS &amp; ERP → CEISA 4.0)</h1> <p class="text-xs text-[#544D44] mt-0.5">Simulasi pertukaran payload JSON terverifikasi HMAC-SHA256 &amp; Anti-Replay Nonce pada 2 kanal B2B utama PLB beserta sinkronisasi nyata ke MySQL dan Live Yard 3D.</p> </div> <div class="flex flex-wrap items-center gap-2"> <button id="btn-poc-toggle-seq" type="button" onclick="pocToggleSequenceDiagram()" class="px-3 py-1.5 rounded bg-[#FBF9F5] hover:bg-[#E6F0F4] text-[#1B4D63] border border-[#B4CED9] text-xs font-semibold transition inline-flex items-center gap-1.5"> <i data-lucide="git-compare-arrows" class="w-3.5 h-3.5"></i> <span>Sequence Diagram (UML)</span> </button> <button type="button" onclick="app.switchPage('erp')" class="px-3 py-1.5 rounded bg-[#FBF9F5] hover:bg-[#F4EFE6] text-[#1F1D1A] border border-[#DDD5C5] text-xs font-semibold transition inline-flex items-center gap-1.5"> <i data-lucide="landmark" class="w-3.5 h-3.5 text-[#544D44]"></i> <span>ERP &amp; Billing</span> </button> <button type="button" onclick="app.switchPage('3d')" class="px-3 py-1.5 rounded bg-[#1B4D63] hover:bg-[#143B4D] text-white text-xs font-semibold transition inline-flex items-center gap-1.5"> <i data-lucide="box" class="w-3.5 h-3.5"></i> <span>Lihat di Live Yard 3D</span> </button> </div> </header> <!-- COLLAPSIBLE INTERACTIVE B2B SEQUENCE DIAGRAM PANEL (MERMAID.JS) --> <div id="poc-sequence-panel" class="hidden px-6 pt-4 shrink-0"> <div class="bg-[#FBF9F5] border border-[#DDD5C5] rounded-md p-4 space-y-3"> <div class="flex flex-wrap items-center justify-between gap-2 pb-2 border-b border-[#DDD5C5]"> <div class="flex items-center gap-2"> <i data-lucide="git-compare-arrows" class="w-4 h-4 text-[#1B4D63]"></i> <span class="text-xs font-semibold uppercase tracking-wider text-[#1F1D1A]">Sequence Diagram UML — 2 Kanal Pertukaran JSON B2B (HMAC-SHA256 + Anti-Replay)</span> </div> <div class="flex items-center gap-1 text-[11px] font-mono"> <button type="button" onclick="window.plbZoomMermaid && window.plbZoomMermaid('poc-mermaid-canvas', -0.15)" class="px-2 py-1 rounded bg-[#F4EFE6] hover:bg-[#E0E0E0] border border-[#DDD5C5] text-[#1F1D1A] font-semibold">−</button> <button type="button" onclick="window.plbZoomMermaid && window.plbZoomMermaid('poc-mermaid-canvas', 0)" id="poc-mermaid-canvas-zoom" class="px-2.5 py-1 rounded bg-[#F4EFE6] hover:bg-[#E0E0E0] border border-[#DDD5C5] text-[#1F1D1A] font-semibold">100%</button> <button type="button" onclick="window.plbZoomMermaid && window.plbZoomMermaid('poc-mermaid-canvas', 0.15)" class="px-2 py-1 rounded bg-[#F4EFE6] hover:bg-[#E0E0E0] border border-[#DDD5C5] text-[#1F1D1A] font-semibold">+</button> <button type="button" onclick="pocToggleSequenceDiagram()" class="ml-1 px-2 py-1 rounded bg-[#1B4D63] text-[#FBF9F5] font-sans font-semibold">Tutup</button> </div> </div> <div class="plb-mermaid-viewport"> <div id="poc-mermaid-canvas" class="plb-mermaid-canvas text-xs text-[#756C5F] font-mono">Memuat Sequence Diagram UML 2 Kanal B2B...</div> </div> </div> </div> <!-- RESILIENCE CONTROL BAR: NETWORK / BCP MODE, SURGE TEST & STORE-AND-FORWARD FLUSH --> <div class="px-6 pt-3 shrink-0"> <div class="bg-[#FBF9F5] border border-[#DDD5C5] rounded-md px-4 py-2.5 flex flex-wrap items-center justify-between gap-3"> <div class="flex items-center gap-2.5 flex-wrap"> <span class="font-mono text-[11px] font-bold uppercase tracking-wider text-[#1F1D1A]">Resilience Jaringan &amp; BCP:</span> <span id="poc-net-badge" class="px-2 py-0.5 rounded text-[11px] font-mono font-bold bg-[#DEFBE6] text-[#0E6027] border border-[#A7F0BA]">NORMAL</span> <div class="inline-flex rounded border border-[#DDD5C5] overflow-hidden text-[11px] font-mono"> <button id="btn-net-NORMAL" type="button" onclick="pocSetNetworkMode('NORMAL')" class="px-2.5 py-1 bg-[#1B4D63] text-[#FBF9F5] font-semibold transition">Normal (200)</button> <button id="btn-net-SERVER_LAG" type="button" onclick="pocSetNetworkMode('SERVER_LAG')" class="px-2.5 py-1 bg-[#FBF9F5] text-[#544D44] hover:bg-[#FFF8E1] border-l border-[#DDD5C5] transition">Server Lag (503→DLQ)</button> <button id="btn-net-OFFLINE_BCP" type="button" onclick="pocSetNetworkMode('OFFLINE_BCP')" class="px-2.5 py-1 bg-[#FBF9F5] text-[#544D44] hover:bg-[#FFF1F1] border-l border-[#DDD5C5] transition">Offline BCP (202 Buffer)</button> </div> </div> <div class="flex flex-wrap items-center gap-2"> <button id="btn-poc-surge-test" type="button" onclick="pocRunSurgeBcpTest()" class="px-3 py-1 rounded bg-[#FFF8E1] hover:bg-[#FEE6B5] text-[#8E6A00] border border-[#F1C21B] text-[11px] font-semibold transition inline-flex items-center gap-1.5"> <i data-lucide="zap" class="w-3.5 h-3.5"></i> <span>Uji Lonjakan 5-Paket → 202</span> </button> <button id="btn-poc-flush-bcp" type="button" onclick="pocFlushBcpBuffer()" class="px-3 py-1 rounded bg-[#1B4D63] hover:bg-[#143B4D] text-white text-[11px] font-semibold transition inline-flex items-center gap-1.5"> <i data-lucide="refresh-cw" class="w-3.5 h-3.5"></i> <span>Flush BCP Buffer (<span id="poc-bcp-count">0</span>)</span> </button> </div> </div> </div> <!-- FOCUSED CHANNEL SWITCHER BAR (4 TABS) --> <div class="px-6 pt-3 pb-1 flex flex-wrap items-center justify-between gap-3 shrink-0"> <div class="bg-[#FBF9F5] p-1 rounded-md border border-[#DDD5C5] flex flex-wrap items-center gap-1"> <button id="poc-chtab-wms-tms" type="button" onclick="pocSwitchChannel('WMS_TMS')" class="px-3.5 py-1.5 rounded text-xs font-semibold bg-[#1B4D63] text-[#FBF9F5] transition inline-flex items-center gap-1.5"> <i data-lucide="truck" class="w-3.5 h-3.5"></i> <span>Kanal 1: WMS → TMS (Dispatch &amp; Lot)</span> </button> <button id="poc-chtab-erp-ceisa" type="button" onclick="pocSwitchChannel('ERP_CEISA')" class="px-3.5 py-1.5 rounded text-xs font-medium text-[#544D44] hover:text-[#1F1D1A] hover:bg-[#F4EFE6] transition inline-flex items-center gap-1.5"> <i data-lucide="file-check-2" class="w-3.5 h-3.5"></i> <span>Kanal 2: ERP → CEISA 4.0 (Pabean &amp; Callback)</span> </button> <button id="poc-chtab-legacy" type="button" onclick="pocSwitchChannel('LEGACY_5STAGE')" class="px-3.5 py-1.5 rounded text-xs font-medium text-[#544D44] hover:text-[#1F1D1A] hover:bg-[#F4EFE6] transition inline-flex items-center gap-1.5"> <i data-lucide="git-branch" class="w-3.5 h-3.5"></i> <span>Kanal 3: Alur 5-Tahap &amp; Stream 4-Sistem</span> </button> <button id="poc-chtab-dlq" type="button" onclick="pocSwitchChannel('DLQ')" class="px-3.5 py-1.5 rounded text-xs font-medium text-[#544D44] hover:text-[#1F1D1A] hover:bg-[#F4EFE6] transition inline-flex items-center gap-1.5"> <i data-lucide="shield-alert" class="w-3.5 h-3.5 text-[#DA1E28]"></i> <span>Kanal 4: DLQ &amp; BCP Recovery</span> <span id="poc-dlq-tab-badge" class="hidden px-1.5 py-0.5 rounded bg-[#DA1E28] text-white font-mono text-[11px] font-bold">0</span> </button> </div> <div class="text-[11px] font-mono text-[#544D44] flex items-center gap-2 bg-[#FBF9F5] px-3 py-1.5 rounded border border-[#DDD5C5]"> <span class="w-2 h-2 rounded-full bg-[#198038]"></span> <span id="poc-global-counter">0 Kontainer · 0 Event Lintas Sistem</span> </div> </div> <!-- CONTENT CONTAINER --> <div class="p-6 space-y-5 flex-1"> <!-- EMPTY-YARD 1-CLICK HELPER BANNER (Appears only when 0 containers exist in MySQL) --> <div id="poc-empty-helper" class="hidden bg-[#FCF4D6] border border-[#F1C21B] rounded-md p-4 flex flex-col lg:flex-row lg:items-center justify-between gap-3"> <div class="flex items-start gap-3"> <span class="w-8 h-8 rounded bg-[#FBF9F5] border border-[#F1C21B] text-[#8E6A00] flex items-center justify-center shrink-0"> <i data-lucide="package-plus" class="w-4 h-4"></i> </span> <div> <div class="text-xs font-semibold text-[#1F1D1A] uppercase tracking-wider">Yard 3D &amp; Database Kontainer Sedang Kosong (0 Unit)</div> <p class="text-xs text-[#393939] mt-0.5">Untuk langsung mendemokan pertukaran JSON <strong>WMS → TMS</strong> &amp; <strong>ERP → CEISA 4.0</strong>, daftarkan 1 kontainer uji dengan 1 klik di samping (atau melalui menu <em>Input Simulasi</em>).</p> </div> </div> <div class="flex flex-wrap items-center gap-2 shrink-0"> <button type="button" onclick="pocQuickCreateSample('INBOUND')" class="px-3 py-1.5 rounded bg-[#1B4D63] hover:bg-[#143B4D] text-white text-xs font-semibold transition"> + Kontainer Uji Inbound (MSKU di A1-1)
                </button> <button type="button" onclick="pocQuickCreateSample('OUTBOUND')" class="px-3 py-1.5 rounded bg-[#198038] hover:bg-[#0E6027] text-white text-xs font-semibold transition"> + Kontainer Uji Outbound (TGHU di C1-1)
                </button> </div> </div> <!-- ========================================================================= --> <!-- KANAL 1 (DEFAULT): WMS -> TMS (DISPATCH ARMADA & KOORDINAT LOT PRESISI)    --> <!-- ========================================================================= --> <div id="poc-panel-wms-tms" class="space-y-5"> <!-- Control Surface --> <section class="bg-[#FBF9F5] border border-[#DDD5C5] rounded-md p-5 space-y-4"> <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3 border-b border-[#DDD5C5] pb-3.5"> <div> <span class="px-2 py-0.5 rounded bg-[#E6F0F4] border border-[#B4CED9] text-[#143B4D] text-[11px] font-mono font-semibold uppercase">KANAL B2B #1 · WMS → TMS</span> <h2 class="text-base font-semibold text-[#1F1D1A] mt-1">Perintah Dispatch Armada Truk (SPK), Informasi Barang &amp; Koordinat Lot Presisi</h2> <p class="text-xs text-[#544D44] mt-0.5">WMS mengirim JSON terverifikasi berisi <code class="text-[#1B4D63]">container_info</code> (barang, berat, E-Seal) + <code class="text-[#1B4D63]">wms_slot</code> (Lot, RTG, koordinat X/Y/Z) ke TMS untuk penugasan armada <code class="text-[#198038]">INTERNAL_YARD</code> / <code class="text-[#8E6A00]">EXTERNAL_TMS</code>.</p> </div> <div class="flex items-center gap-2 bg-[#F4EFE6] px-3 py-1.5 rounded border border-[#DDD5C5] font-mono text-[11px] shrink-0"> <span class="text-[#143B4D] font-semibold">WMS</span> <span class="text-[#756C5F]">──[HMAC + Nonce]──▶</span> <span class="text-[#0E6027] font-semibold">TMS</span> <span class="text-[#756C5F]">──▶</span> <span class="text-[#1F1D1A] font-semibold">ERP</span> </div> </div> <!-- Interactive Controls Grid --> <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-3"> <div> <label class="block text-[11px] font-mono font-semibold uppercase text-[#544D44] mb-1">1. Kontainer Aktif (DB)</label> <select id="ex-wt-container" onchange="pocRefreshWmsTmsPreview()" class="w-full px-3 py-2 rounded bg-[#FBF9F5] border border-[#C6C6C6] font-mono text-xs font-semibold text-[#1F1D1A] focus:outline-none focus:border-[#1B4D63]"> <option value="">-- Belum Ada Kontainer --</option> </select> </div> <div> <label class="block text-[11px] font-mono font-semibold uppercase text-[#544D44] mb-1">2. Jenis Perintah WMS</label> <select id="ex-wt-op" onchange="pocRefreshWmsTmsPreview()" class="w-full px-3 py-2 rounded bg-[#FBF9F5] border border-[#C6C6C6] text-xs font-medium text-[#1F1D1A] focus:outline-none focus:border-[#1B4D63]"> <option value="INBOUND_DISCHARGE_TO_YARD">Inbound: Dermaga → Yard Blok A (INTERNAL_YARD)</option> <option value="INBOUND_YARD_TO_GATE_OUT">Inbound: Yard → Gate-Out Customer (EXTERNAL_TMS)</option> <option value="OUTBOUND_GATE_IN_TO_YARD">Outbound: Gate-In → Yard Blok C (EXTERNAL_TMS)</option> <option value="OUTBOUND_YARD_TO_VESSEL_STS">Outbound: Yard Blok C → STS-02 Kapal (INTERNAL_YARD)</option> </select> </div> <div> <label class="block text-[11px] font-mono font-semibold uppercase text-[#544D44] mb-1">3. Armada Truk TMS</label> <select id="ex-wt-truck" onchange="pocRefreshWmsTmsPreview()" class="w-full px-3 py-2 rounded bg-[#FBF9F5] border border-[#C6C6C6] font-mono text-xs font-semibold text-[#1F1D1A] focus:outline-none focus:border-[#1B4D63]"> <option value="AUTO">AUTO — Pilih Otomatis Sesuai Kategori</option> </select> </div> <div id="ex-wt-vslot-wrap"> <label class="block text-[11px] font-mono font-semibold uppercase text-[#544D44] mb-1">4. Slot Kapal / Opsi Trip</label> <div class="flex items-center gap-2"> <select id="ex-wt-vslot" onchange="pocRefreshWmsTmsPreview()" class="flex-1 px-2.5 py-2 rounded bg-[#FBF9F5] border border-[#C6C6C6] font-mono text-xs font-semibold text-[#1F1D1A] focus:outline-none focus:border-[#1B4D63]"> <option value="BAY1-S1">BAY1-S1</option> <option value="BAY1-S2">BAY1-S2</option> <option value="BAY1-S3">BAY1-S3</option> <option value="BAY1-S4">BAY1-S4</option> <option value="BAY2-S1">BAY2-S1</option> <option value="BAY2-S2">BAY2-S2</option> <option value="BAY2-S3">BAY2-S3</option> <option value="BAY2-S4">BAY2-S4</option> </select> <label class="inline-flex items-center gap-1.5 text-[11px] text-[#393939] cursor-pointer shrink-0 bg-[#F4EFE6] px-2.5 py-2 rounded border border-[#DDD5C5]" title="Jika dicentang, trip langsung selesai & slot Yard/Kapal langsung disinkronkan ke 3D"> <input id="ex-wt-complete" type="checkbox" checked onchange="pocRefreshWmsTmsPreview()" class="accent-[#1B4D63]"> <span class="font-medium">Tuntaskan Trip</span> </label> </div> </div> </div> <!-- Action Buttons (Valid + Security + Domain Rule Tests) --> <div class="flex flex-wrap items-center gap-2 pt-1"> <button id="btn-ex-wt-send" type="button" onclick="pocSendWmsToTms('VALID')" class="px-4 py-2 rounded bg-[#1B4D63] hover:bg-[#143B4D] text-white text-xs font-semibold transition inline-flex items-center gap-2"> <i data-lucide="send" class="w-3.5 h-3.5"></i> <span>Kirim Signed JSON (WMS → TMS)</span> </button> <button type="button" onclick="pocSendWmsToTms('WRONG_CATEGORY')" class="px-3 py-2 rounded bg-[#FCF4D6] hover:bg-[#F5E6B3] text-[#8E6A00] border border-[#F1C21B] text-xs font-semibold transition inline-flex items-center gap-1.5"> <i data-lucide="alert-triangle" class="w-3.5 h-3.5"></i> <span>Uji Salah Kategori (422)</span> </button> <button type="button" onclick="pocSendWmsToTms('TAMPER')" class="px-3 py-2 rounded bg-[#FFF1F1] hover:bg-[#FFD7D9] text-[#A2191F] border border-[#FFB3B8] text-xs font-semibold transition inline-flex items-center gap-1.5"> <i data-lucide="shield-alert" class="w-3.5 h-3.5"></i> <span>Uji Tamper Payload (403)</span> </button> <button type="button" onclick="pocSendWmsToTms('REPLAY')" class="px-3 py-2 rounded bg-[#FBF9F5] hover:bg-[#F4EFE6] text-[#1F1D1A] border border-[#C6C6C6] text-xs font-semibold transition inline-flex items-center gap-1.5"> <i data-lucide="repeat" class="w-3.5 h-3.5"></i> <span>Uji Replay Attack (403)</span> </button> </div> </section> <!-- Split Request vs Response Inspector (WMS -> TMS) --> <div class="grid grid-cols-1 xl:grid-cols-2 gap-5"> <div class="bg-[#FBF9F5] border border-[#DDD5C5] rounded-md p-4 space-y-3"> <div class="flex items-center justify-between gap-2"> <div class="flex items-center gap-2"> <span class="w-2 h-2 rounded-full bg-[#1B4D63]"></span> <h3 class="text-xs font-semibold uppercase tracking-wider text-[#1F1D1A]">Signed Request JSON (WMS → TMS)</h3> </div> <button type="button" onclick="pocCopyTextFrom('ex-wt-req-pre', this)" class="px-2.5 py-1 rounded bg-[#F4EFE6] hover:bg-[#E0E0E0] text-[#1F1D1A] border border-[#DDD5C5] text-[11px] font-medium">Salin Request</button> </div> <div class="tos-code-block max-h-[410px] overflow-auto"> <pre id="ex-wt-req-pre" class="font-mono text-[11px] leading-relaxed whitespace-pre-wrap break-words">// Pilih kontainer untuk memuat payload WMS -&gt; TMS...</pre> </div> <div class="flex items-center justify-between text-[11px] font-mono text-[#544D44]"> <span>Endpoint: <strong class="text-[#1F1D1A]">POST api.php?action=exchange_wms_to_tms</strong></span> <span class="text-[#198038] font-semibold">HMAC-SHA256 + Nonce</span> </div> </div> <div class="bg-[#FBF9F5] border border-[#DDD5C5] rounded-md p-4 space-y-3"> <div class="flex items-center justify-between gap-2"> <div class="flex items-center gap-2"> <span id="ex-wt-res-dot" class="w-2 h-2 rounded-full bg-[#8D8D8D]"></span> <h3 class="text-xs font-semibold uppercase tracking-wider text-[#1F1D1A]">Live Response JSON &amp; Cascade Trace</h3> </div> <div class="flex items-center gap-2"> <span id="ex-wt-http-badge" class="px-2 py-0.5 rounded bg-[#F4EFE6] text-[#544D44] border border-[#DDD5C5] font-mono text-[11px] font-semibold">SIAP DIKIRIM</span> <button type="button" onclick="pocCopyTextFrom('ex-wt-res-pre', this)" class="px-2.5 py-1 rounded bg-[#F4EFE6] hover:bg-[#E0E0E0] text-[#1F1D1A] border border-[#DDD5C5] text-[11px] font-medium">Salin Response</button> </div> </div> <div id="ex-wt-cascade" class="space-y-1.5 hidden"></div> <div class="tos-code-block max-h-[340px] overflow-auto"> <pre id="ex-wt-res-pre" class="font-mono text-[11px] leading-relaxed whitespace-pre-wrap break-words">// Klik "Kirim Signed JSON (WMS → TMS)" atau tombol uji untuk melihat respons nyata dari MySQL...</pre> </div> </div> </div> </div> <!-- ========================================================================= --> <!-- KANAL 2: ERP -> CEISA 4.0 (BC 2.3 / PEB BC 3.0 & 3-HOP CALLBACK)           --> <!-- ========================================================================= --> <div id="poc-panel-erp-ceisa" class="hidden space-y-5"> <section class="bg-[#FBF9F5] border border-[#DDD5C5] rounded-md p-5 space-y-4"> <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3 border-b border-[#DDD5C5] pb-3.5"> <div> <span class="px-2 py-0.5 rounded bg-[#FCF4D6] border border-[#F1C21B] text-[#8E6A00] text-[11px] font-mono font-semibold uppercase">KANAL B2B #2 · ERP → CEISA 4.0</span> <h2 class="text-base font-semibold text-[#1F1D1A] mt-1">Pengiriman Dokumen Kepabeanan (BC 2.3 / PEB BC 3.0) &amp; Callback 3-Hop</h2> <p class="text-xs text-[#544D44] mt-0.5">ERP mengirim dokumen pabean, nilai CIF/FOB, PNBP Rp 500rb, serta fasilitas <code class="text-[#1B4D63]">deferred_tax_idr</code> ke CEISA 4.0. CEISA membalas ke <strong>ERP</strong> → diteruskan ke <strong>WMS</strong> (tanpa pernah memerintah TMS langsung).</p> </div> <div class="flex items-center gap-1.5 bg-[#F4EFE6] px-3 py-1.5 rounded border border-[#DDD5C5] font-mono text-[11px] shrink-0 flex-wrap"> <span class="text-[#1F1D1A] font-semibold">ERP</span> <span class="text-[#756C5F]">──▶</span> <span class="text-[#8E6A00] font-semibold">CEISA</span> <span class="text-[#756C5F]">──▶</span> <span class="text-[#1F1D1A] font-semibold">ERP</span> <span class="text-[#756C5F]">──▶</span> <span class="text-[#143B4D] font-semibold">WMS</span> </div> </div> <!-- Interactive Controls Grid --> <div class="grid grid-cols-1 md:grid-cols-3 gap-3"> <div> <label class="block text-[11px] font-mono font-semibold uppercase text-[#544D44] mb-1">1. Kontainer &amp; Dokumen ERP</label> <select id="ex-ec-container" onchange="pocOnErpContainerChanged()" class="w-full px-3 py-2 rounded bg-[#FBF9F5] border border-[#C6C6C6] font-mono text-xs font-semibold text-[#1F1D1A] focus:outline-none focus:border-[#1B4D63]"> <option value="">-- Belum Ada Kontainer --</option> </select> </div> <div> <label class="block text-[11px] font-mono font-semibold uppercase text-[#544D44] mb-1">2. Mode Evaluasi CEISA 4.0</label> <select id="ex-ec-mode" onchange="pocRefreshErpCeisaPreview()" class="w-full px-3 py-2 rounded bg-[#FBF9F5] border border-[#C6C6C6] text-xs font-medium text-[#1F1D1A] focus:outline-none focus:border-[#1B4D63]"> <option value="AUTO_RISK">AUTO_RISK — Otomatis (Deviasi &gt; 5% → Jalur Merah 422)</option> <option value="SPPB_HIJAU">Terbitkan SPPB Hijau / NPE (HTTP 200)</option> <option value="JALUR_MERAH">Tahan Jalur Merah / Hold (+Rp 750rb &amp; Blok B — HTTP 422)</option> <option value="API_ERROR_503">Simulasi Gangguan Gateway DJBC (HTTP 503)</option> </select> </div> <div> <label class="block text-[11px] font-mono font-semibold uppercase text-[#544D44] mb-1">3. Berat Aktual Sensor (KG) &amp; Deviasi</label> <div class="flex items-center gap-2"> <input id="ex-ec-weight" type="number" min="1000" step="100" oninput="pocRefreshErpCeisaPreview()" class="w-32 px-3 py-2 rounded bg-[#FBF9F5] border border-[#C6C6C6] font-mono text-xs font-semibold text-[#1F1D1A] focus:outline-none focus:border-[#1B4D63]"> <span id="ex-ec-diff-badge" class="px-2.5 py-2 rounded bg-[#DEFBE6] text-[#0E6027] border border-[#A7F0BA] font-mono text-[11px] font-semibold">0.00% (AMAN)</span> </div> </div> </div> <!-- Action Buttons --> <div class="flex flex-wrap items-center gap-2 pt-1"> <button id="btn-ex-ec-send" type="button" onclick="pocSendErpToCeisa('VALID')" class="px-4 py-2 rounded bg-[#1B4D63] hover:bg-[#143B4D] text-white text-xs font-semibold transition inline-flex items-center gap-2"> <i data-lucide="send" class="w-3.5 h-3.5"></i> <span>Kirim Signed JSON (ERP → CEISA 4.0)</span> </button> <button type="button" onclick="pocSendErpToCeisa('RED_LANE')" class="px-3 py-2 rounded bg-[#FFF1F1] hover:bg-[#FFD7D9] text-[#A2191F] border border-[#FFB3B8] text-xs font-semibold transition inline-flex items-center gap-1.5"> <i data-lucide="alert-octagon" class="w-3.5 h-3.5"></i> <span>Uji Deviasi +9.5% → Merah (422)</span> </button> <button type="button" onclick="pocSendErpToCeisa('TAMPER')" class="px-3 py-2 rounded bg-[#FFF1F1] hover:bg-[#FFD7D9] text-[#A2191F] border border-[#FFB3B8] text-xs font-semibold transition inline-flex items-center gap-1.5"> <i data-lucide="shield-alert" class="w-3.5 h-3.5"></i> <span>Uji Tamper Payload (403)</span> </button> <button type="button" onclick="pocSendErpToCeisa('REPLAY')" class="px-3 py-2 rounded bg-[#FBF9F5] hover:bg-[#F4EFE6] text-[#1F1D1A] border border-[#C6C6C6] text-xs font-semibold transition inline-flex items-center gap-1.5"> <i data-lucide="repeat" class="w-3.5 h-3.5"></i> <span>Uji Replay Attack (403)</span> </button> </div> </section> <!-- Split Request vs Response Inspector (ERP -> CEISA) --> <div class="grid grid-cols-1 xl:grid-cols-2 gap-5"> <div class="bg-[#FBF9F5] border border-[#DDD5C5] rounded-md p-4 space-y-3"> <div class="flex items-center justify-between gap-2"> <div class="flex items-center gap-2"> <span class="w-2 h-2 rounded-full bg-[#B28600]"></span> <h3 class="text-xs font-semibold uppercase tracking-wider text-[#1F1D1A]">Signed Request JSON (ERP → CEISA 4.0)</h3> </div> <button type="button" onclick="pocCopyTextFrom('ex-ec-req-pre', this)" class="px-2.5 py-1 rounded bg-[#F4EFE6] hover:bg-[#E0E0E0] text-[#1F1D1A] border border-[#DDD5C5] text-[11px] font-medium">Salin Request</button> </div> <div class="tos-code-block max-h-[410px] overflow-auto"> <pre id="ex-ec-req-pre" class="font-mono text-[11px] leading-relaxed whitespace-pre-wrap break-words">// Pilih kontainer untuk memuat payload ERP -&gt; CEISA 4.0...</pre> </div> <div class="flex items-center justify-between text-[11px] font-mono text-[#544D44]"> <span>Endpoint: <strong class="text-[#1F1D1A]">POST api.php?action=exchange_erp_to_ceisa</strong></span> <span class="text-[#198038] font-semibold">HMAC-SHA256 + Nonce</span> </div> </div> <div class="bg-[#FBF9F5] border border-[#DDD5C5] rounded-md p-4 space-y-3"> <div class="flex items-center justify-between gap-2"> <div class="flex items-center gap-2"> <span id="ex-ec-res-dot" class="w-2 h-2 rounded-full bg-[#8D8D8D]"></span> <h3 class="text-xs font-semibold uppercase tracking-wider text-[#1F1D1A]">Live Response &amp; 3-Hop Cascade (CEISA → ERP → WMS)</h3> </div> <div class="flex items-center gap-2"> <span id="ex-ec-http-badge" class="px-2 py-0.5 rounded bg-[#F4EFE6] text-[#544D44] border border-[#DDD5C5] font-mono text-[11px] font-semibold">SIAP DIKIRIM</span> <button type="button" onclick="pocCopyTextFrom('ex-ec-res-pre', this)" class="px-2.5 py-1 rounded bg-[#F4EFE6] hover:bg-[#E0E0E0] text-[#1F1D1A] border border-[#DDD5C5] text-[11px] font-medium">Salin Response</button> </div> </div> <div id="ex-ec-cascade" class="space-y-1.5 hidden"></div> <div class="tos-code-block max-h-[340px] overflow-auto"> <pre id="ex-ec-res-pre" class="font-mono text-[11px] leading-relaxed whitespace-pre-wrap break-words">// Klik "Kirim Signed JSON (ERP → CEISA 4.0)" untuk melihat keputusan CEISA &amp; rantai callback ERP → WMS...</pre> </div> </div> </div> </div> <!-- ========================================================================= --> <!-- KANAL 3: ALUR 5-TAHAP POC (TERJAGA) + UNIFIED 4-SYSTEM STREAM             --> <!-- ========================================================================= --> <div id="poc-panel-legacy" class="hidden space-y-5"> <!-- Legacy Controls Subbar --> <div class="bg-[#FBF9F5] border border-[#DDD5C5] rounded-md p-4 flex flex-wrap items-center justify-between gap-2.5"> <div class="bg-[#F4EFE6] p-1 rounded border border-[#DDD5C5] inline-flex items-center gap-1"> <button id="poc-btn-mode-inbound" type="button" onclick="pocSwitchMode('INBOUND')" class="px-3 py-1.5 rounded text-xs font-semibold bg-[#1B4D63] text-white transition inline-flex items-center gap-1.5"> <i data-lucide="ship" class="w-3.5 h-3.5"></i> <span>Inbound (BC 2.3)</span> </button> <button id="poc-btn-mode-outbound" type="button" onclick="pocSwitchMode('OUTBOUND')" class="px-3 py-1.5 rounded text-xs font-medium text-[#544D44] hover:text-[#1F1D1A] transition inline-flex items-center gap-1.5"> <i data-lucide="truck" class="w-3.5 h-3.5"></i> <span>Outbound (BC 3.0)</span> </button> </div> <div class="flex flex-wrap items-center gap-2"> <select id="poc-container-select" onchange="pocSelectContainer(this.value)" class="px-3 py-1.5 rounded bg-[#FBF9F5] border border-[#C6C6C6] font-mono text-xs font-semibold text-[#1F1D1A] focus:outline-none focus:border-[#1B4D63] min-w-[240px]"> <option value="">-- Memuat Kontainer DB --</option> </select> <button type="button" onclick="pocResetActiveContainer()" title="Reset kontainer terpilih ke tahap awal" class="px-3 py-1.5 rounded bg-[#F4EFE6] hover:bg-[#E0E0E0] text-[#1F1D1A] border border-[#DDD5C5] text-xs font-semibold transition inline-flex items-center gap-1.5"> <i data-lucide="rotate-ccw" class="w-3.5 h-3.5 text-[#544D44]"></i> <span>Reset Tahap</span> </button> </div> </div> <!-- 1. PROGRES 5 TAHAPAN PERPINDAHAN DATA KARGO (HORIZONTAL STEPPER) --> <section class="bg-[#FBF9F5] border border-[#DDD5C5] rounded-md p-5"> <div class="flex flex-wrap items-center justify-between gap-2 mb-4"> <div class="flex items-center gap-2"> <i data-lucide="git-branch" class="w-4 h-4 text-[#1B4D63]"></i> <h2 id="poc-stepper-heading" class="text-xs font-semibold uppercase tracking-wider text-[#1F1D1A]">Progres 5 Tahapan Perpindahan Data Kontainer Inbound</h2> </div> <span id="poc-overall-status-pill" class="px-2.5 py-0.5 rounded text-[11px] font-mono font-semibold bg-[#E6F0F4] text-[#143B4D] border border-[#B4CED9]"> Tahap Aktif: 0 / 5
                </span> </div> <div id="poc-stepper-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3"> <!-- Populated dynamically by renderPocPage() --> </div> </section> <!-- 2. MAIN TWO-COLUMN SPLIT: ARCHITECTURE & EXECUTION (LEFT 7) + REST API & AUDIT (RIGHT 5) --> <div class="grid grid-cols-1 xl:grid-cols-12 gap-5 items-start"> <!-- LEFT COLUMN (7 COLS) --> <div class="xl:col-span-7 space-y-5"> <!-- STAGE ARCHITECTURE & EXECUTION CARD --> <div class="bg-[#FBF9F5] border border-[#DDD5C5] rounded-md p-5 space-y-4"> <div class="flex flex-wrap items-start justify-between gap-3 border-b border-[#DDD5C5] pb-3.5"> <div class="flex items-center gap-3"> <div id="poc-stage-icon-box" class="w-10 h-10 rounded bg-[#E6F0F4] border border-[#B4CED9] text-[#1B4D63] flex items-center justify-center text-base shrink-0"> <i class="fa-solid fa-ship"></i> </div> <div> <div id="poc-stage-kicker" class="text-[11px] font-mono font-semibold uppercase tracking-wider text-[#1B4D63]">TAHAP 1 DARI 5</div> <h3 id="poc-stage-title" class="text-sm font-semibold text-[#1F1D1A]">-</h3> </div> </div> <span id="poc-stage-status-badge" class="px-2.5 py-1 rounded text-[11px] font-mono font-semibold bg-[#FCF4D6] text-[#8E6A00] border border-[#F1C21B]"> MENUNGGU EKSEKUSI
                        </span> </div> <!-- LAYER 1 HARDWARE vs LAYER 2 SOFTWARE --> <div class="grid grid-cols-1 md:grid-cols-2 gap-3"> <div class="bg-[#F4EFE6] border border-[#DDD5C5] rounded p-3.5 space-y-1.5"> <div class="flex items-center justify-between gap-2"> <span class="text-[11px] font-mono font-semibold uppercase tracking-wider text-[#544D44]">Layer 1: Hardware Lapangan</span> <span class="px-1.5 py-0.5 rounded bg-[#FBF9F5] text-[#143B4D] border border-[#B4CED9] font-mono text-[11px] font-semibold">JSON Surrogate</span> </div> <div id="poc-layer-hw" class="text-xs font-medium text-[#1F1D1A] leading-snug">-</div> </div> <div class="bg-[#F4EFE6] border border-[#DDD5C5] rounded p-3.5 space-y-1.5"> <div class="flex items-center justify-between gap-2"> <span class="text-[11px] font-mono font-semibold uppercase tracking-wider text-[#544D44]">Layer 2: Software Sistem</span> <span class="px-1.5 py-0.5 rounded bg-[#FBF9F5] text-[#0E6027] border border-[#A7F0BA] font-mono text-[11px] font-semibold">REST Endpoint</span> </div> <div id="poc-layer-sw" class="text-xs font-medium text-[#1F1D1A] leading-snug">-</div> </div> </div> <!-- VISUAL NODE-TO-NODE FLOW --> <div class="bg-[#F4EFE6] border border-[#DDD5C5] rounded p-4 flex flex-col sm:flex-row items-center justify-center gap-4 text-center"> <div class="flex flex-col items-center min-w-[140px]"> <div class="w-9 h-9 rounded bg-[#FBF9F5] border border-[#DDD5C5] text-[#1B4D63] flex items-center justify-center text-sm mb-1.5"> <i id="poc-node-src-icon" class="fa-solid fa-truck"></i> </div> <div id="poc-node-src-title" class="font-mono text-xs font-semibold text-[#1F1D1A]">-</div> <div id="poc-node-src-sub" class="text-[11px] text-[#544D44]">-</div> </div> <div class="flex flex-col items-center px-2"> <span id="poc-flow-proto" class="text-[11px] font-mono font-semibold text-[#1B4D63] mb-1">JSON Event</span> <div class="flex items-center gap-1.5 text-[#1B4D63]"> <span class="w-12 h-0.5 bg-[#B4CED9] hidden sm:inline-block"></span> <i class="fa-solid fa-arrow-right-long text-sm"></i> <span class="w-12 h-0.5 bg-[#B4CED9] hidden sm:inline-block"></span> </div> <span id="poc-flow-endpoint" class="text-[11px] font-mono text-[#544D44] mt-1">POST api.php</span> </div> <div class="flex flex-col items-center min-w-[140px]"> <div class="w-9 h-9 rounded bg-[#FBF9F5] border border-[#DDD5C5] text-[#198038] flex items-center justify-center text-sm mb-1.5"> <i id="poc-node-dst-icon" class="fa-solid fa-server"></i> </div> <div id="poc-node-dst-title" class="font-mono text-xs font-semibold text-[#1F1D1A]">-</div> <div id="poc-node-dst-sub" class="text-[11px] text-[#544D44]">-</div> </div> </div> <!-- ARCHITECTURAL EXPLANATION --> <div class="bg-[#E6F0F4] border border-[#B4CED9] rounded p-3.5 space-y-1"> <div class="text-[11px] font-semibold text-[#143B4D] flex items-center gap-1.5"> <i data-lucide="info" class="w-3.5 h-3.5"></i> <span>Penjelasan Arsitektur &amp; Aturan Bisnis PLB:</span> </div> <p id="poc-arch-note" class="text-xs text-[#1F1D1A] leading-relaxed">-</p> </div> <!-- DYNAMIC ANOMALY / SCENARIO CONTROLS FOR INSPECTED STAGE --> <div id="poc-scenario-controls" class="hidden bg-[#F4EFE6] border border-[#DDD5C5] rounded p-3 flex flex-wrap items-center justify-between gap-2"> <span class="text-[11px] font-semibold text-[#1F1D1A] flex items-center gap-1.5"> <i data-lucide="flask-conical" class="w-3.5 h-3.5 text-[#8E6A00]"></i> <span>Skenario Eksekusi Tahap Ini:</span> </span> <div id="poc-scenario-buttons" class="flex flex-wrap items-center gap-1.5"></div> </div> <!-- STAGE EXECUTION & NAVIGATION BAR --> <div class="pt-2 border-t border-[#DDD5C5] space-y-3"> <div class="flex flex-wrap items-center gap-2"> <button id="poc-btn-execute-stage" type="button" onclick="pocExecuteCurrentStage({})" class="px-4 py-2 rounded bg-[#1B4D63] hover:bg-[#143B4D] text-white text-xs font-semibold transition inline-flex items-center gap-2"> <i data-lucide="send" class="w-3.5 h-3.5"></i> <span id="poc-btn-execute-label">Kirim Signed Payload &amp; Selesaikan Tahap</span> </button> <button id="poc-btn-tamper-payload" type="button" onclick="pocTestTamperedPayload()" title="Simulasikan modifikasi isi JSON payload tanpa re-sign untuk membuktikan blokir HMAC HTTP 403" class="px-3 py-2 rounded bg-[#FFF1F1] hover:bg-[#FFD7D9] text-[#A2191F] border border-[#FFB3B8] text-xs font-semibold transition inline-flex items-center gap-1.5"> <i data-lucide="shield-alert" class="w-3.5 h-3.5"></i> <span>Uji Tamper (403)</span> </button> <button id="poc-btn-next-stage" type="button" onclick="pocGoRelativeStage(1)" class="px-3 py-2 rounded bg-[#F4EFE6] hover:bg-[#E0E0E0] text-[#1F1D1A] border border-[#DDD5C5] text-xs font-semibold transition inline-flex items-center gap-1.5"> <span>Tahap Berikutnya →</span> </button> </div> <div class="flex flex-wrap items-center justify-between gap-2 pt-1 text-xs"> <button type="button" onclick="pocGoRelativeStage(-1)" class="px-3 py-1.5 rounded bg-[#FBF9F5] hover:bg-[#F4EFE6] border border-[#DDD5C5] text-[#393939] text-[11px] font-medium transition"> ← Tahap Sebelumnya
                            </button> <div class="flex items-center gap-1.5"> <span class="text-[11px] font-mono uppercase text-[#756C5F] mr-1">Lompat:</span> <button type="button" id="poc-jump-1" onclick="pocInspectStage(1)" class="w-7 h-7 rounded font-mono text-xs font-semibold border transition">1</button> <button type="button" id="poc-jump-2" onclick="pocInspectStage(2)" class="w-7 h-7 rounded font-mono text-xs font-semibold border transition">2</button> <button type="button" id="poc-jump-3" onclick="pocInspectStage(3)" class="w-7 h-7 rounded font-mono text-xs font-semibold border transition">3</button> <button type="button" id="poc-jump-4" onclick="pocInspectStage(4)" class="w-7 h-7 rounded font-mono text-xs font-semibold border transition">4</button> <button type="button" id="poc-jump-5" onclick="pocInspectStage(5)" class="w-7 h-7 rounded font-mono text-xs font-semibold border transition">5</button> </div> <button type="button" onclick="pocGoRelativeStage(1)" class="px-3 py-1.5 rounded bg-[#FBF9F5] hover:bg-[#F4EFE6] border border-[#DDD5C5] text-[#393939] text-[11px] font-medium transition"> Tahap Selanjutnya →
                            </button> </div> </div> </div> <!-- CARD 2: ANATOMI IDENTITAS STANDAR KONTAINER PLB (ISO 6346 + E-SEAL JT701 + CEISA) --> <div class="bg-[#FBF9F5] border border-[#DDD5C5] rounded-md p-5 space-y-3"> <div class="flex items-center justify-between gap-2 border-b border-[#DDD5C5] pb-2.5"> <div class="flex items-center gap-2"> <i data-lucide="barcode" class="w-4 h-4 text-[#1F1D1A]"></i> <h3 class="text-xs font-semibold uppercase tracking-wider text-[#1F1D1A]">Anatomi Identitas Standar Kontainer PLB (1 Kontainer = 1 Entitas)</h3> </div> <span class="px-2 py-0.5 rounded bg-[#F4EFE6] border border-[#DDD5C5] font-mono text-[11px] text-[#393939]">ISO 6346 / E-Seal JT701</span> </div> <div class="bg-[#F4EFE6] border border-[#DDD5C5] rounded p-4 font-mono text-[11px] space-y-3"> <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-[#393939] border-b border-[#DDD5C5] pb-2.5"> <div> <span class="text-[#756C5F] block text-[11px]">KONTAINER &amp; KAPAL:</span> <strong id="poc-label-container" class="text-[#1B4D63] text-xs">-</strong> </div> <div class="sm:text-right"> <span class="text-[#756C5F] block text-[11px]">DOKUMEN PABEAN &amp; BERAT:</span> <strong id="poc-label-doc" class="text-[#198038] text-xs">-</strong> </div> <div> <span class="text-[#756C5F] block text-[11px]">ENTITAS PERUSAHAAN:</span> <span id="poc-label-company" class="text-[#1F1D1A] font-semibold">-</span> </div> <div class="sm:text-right"> <span class="text-[#756C5F] block text-[11px]">E-SEAL JT701 / SLOT / TRUK:</span> <span id="poc-label-telemetry" class="text-[#8E6A00] font-semibold">-</span> </div> </div> <!-- Real Scannable CODE128 Industrial Barcode (JsBarcode) --> <div class="bg-[#FBF9F5] rounded p-3 text-center space-y-1.5 border border-[#C6C6C6]"> <svg id="poc-barcode-svg" class="mx-auto h-12 max-w-full"></svg> <div id="poc-barcode-caption" class="text-[11px] font-bold tracking-[0.14em] text-[#1F1D1A]">(00) ISO6346 / E-SEAL JT701</div> <div class="text-[11px] uppercase tracking-widest text-[#544D44]">SCANNABLE CODE128 · PRIMARY KEY LOGISTIK PELABUHAN &amp; DJBC</div> </div> </div> </div> </div> <!-- RIGHT COLUMN (5 COLS): REST API & JSON PAYLOAD INSPECTOR + AUDIT TRAIL --> <div class="xl:col-span-5 space-y-5"> <!-- REST API & JSON PAYLOAD INSPECTOR --> <div class="bg-[#FBF9F5] border border-[#DDD5C5] rounded-md p-5 space-y-3.5"> <div class="flex items-center justify-between gap-2"> <div class="flex items-center gap-2"> <span class="w-2 h-2 rounded-full bg-[#198038]"></span> <h3 class="text-xs font-semibold uppercase tracking-wider text-[#1F1D1A]">REST API &amp; JSON Payload Inspector</h3> </div> <button type="button" id="poc-btn-copy-json" onclick="pocCopyJsonPayload()" class="px-2.5 py-1 rounded bg-[#F4EFE6] hover:bg-[#E0E0E0] text-[#1F1D1A] border border-[#DDD5C5] text-[11px] font-medium transition inline-flex items-center gap-1.5"> <i data-lucide="copy" class="w-3 h-3"></i> <span>Salin JSON</span> </button> </div> <!-- 3 Payload Tabs: Request | Response | Master JSON --> <div class="grid grid-cols-3 gap-1 bg-[#F4EFE6] p-1 rounded border border-[#DDD5C5] text-xs"> <button type="button" id="poc-jtab-req" onclick="pocSwitchJsonTab('req')" class="py-1.5 px-2 rounded font-semibold bg-[#1B4D63] text-[#FBF9F5] transition"> Request
                        </button> <button type="button" id="poc-jtab-res" onclick="pocSwitchJsonTab('res')" class="py-1.5 px-2 rounded font-medium text-[#544D44] hover:text-[#1F1D1A] transition"> Response
                        </button> <button type="button" id="poc-jtab-master" onclick="pocSwitchJsonTab('master')" class="py-1.5 px-2 rounded font-medium text-[#544D44] hover:text-[#1F1D1A] transition"> Master JSON
                        </button> </div> <!-- JSON Code Terminal --> <div class="tos-code-block max-h-[360px] overflow-auto"> <pre id="poc-json-viewer" class="font-mono text-[11px] leading-relaxed whitespace-pre-wrap break-words">// Memuat payload JSON...</pre> </div> <!-- Endpoint & Protocol Footer --> <div class="flex flex-wrap items-center justify-between gap-2 text-[11px] font-mono pt-1"> <span class="text-[#544D44]">Endpoint: <strong id="poc-meta-endpoint" class="text-[#1F1D1A]">POST api.php</strong></span> <span id="poc-meta-http" class="px-2 py-0.5 rounded bg-[#DEFBE6] text-[#0E6027] border border-[#A7F0BA] font-semibold">HTTP 200 OK</span> </div> </div> <!-- AUDIT TRAIL PERPINDAHAN DATA (LIVE DATABASE LOG) --> <div class="bg-[#FBF9F5] border border-[#DDD5C5] rounded-md p-5 space-y-3"> <div class="flex items-center justify-between gap-2 border-b border-[#DDD5C5] pb-2.5"> <div class="flex items-center gap-2"> <i data-lucide="history" class="w-4 h-4 text-[#1B4D63]"></i> <h3 class="text-xs font-semibold uppercase tracking-wider text-[#1F1D1A]">Audit Trail Perpindahan Data (MySQL Log)</h3> </div> <span id="poc-audit-count" class="px-2 py-0.5 rounded bg-[#F4EFE6] border border-[#DDD5C5] font-mono text-[11px] text-[#393939]">0 Record</span> </div> <div id="poc-audit-list" class="space-y-2 max-h-[300px] overflow-y-auto pr-0.5"> <div class="p-4 text-center text-xs text-[#756C5F]">Belum ada log API untuk kontainer ini.</div> </div> </div> </div> </div> <!-- UNIFIED INTER-SYSTEM STREAM (ALL 4 SYSTEMS) --> <section class="bg-[#FBF9F5] border border-[#DDD5C5] rounded-md p-5 space-y-3"> <div class="flex flex-wrap items-center justify-between gap-2 border-b border-[#DDD5C5] pb-3"> <div> <h3 class="text-xs font-semibold uppercase tracking-wider text-[#1F1D1A]">Stream Pertukaran JSON Lintas 4 Sistem (Tabel <code class="text-[#1B4D63]">inter_system_logs</code>)</h3> <p class="text-[11px] text-[#544D44] mt-0.5">Klik baris log mana pun untuk melihat payload JSON mentah yang dipertukarkan antar WMS, TMS, ERP, dan CEISA.</p> </div> <div class="flex flex-wrap items-center gap-1.5 text-[11px]"> <button type="button" onclick="pocFilterInterStream('ALL')" id="poc-stf-ALL" class="px-2.5 py-1 rounded bg-[#1B4D63] text-[#FBF9F5] font-semibold">Semua</button> <button type="button" onclick="pocFilterInterStream('WMS_TMS')" id="poc-stf-WMS_TMS" class="px-2.5 py-1 rounded bg-[#F4EFE6] text-[#393939] border border-[#DDD5C5] font-medium">WMS → TMS</button> <button type="button" onclick="pocFilterInterStream('ERP_CEISA')" id="poc-stf-ERP_CEISA" class="px-2.5 py-1 rounded bg-[#F4EFE6] text-[#393939] border border-[#DDD5C5] font-medium">ERP → CEISA</button> <button type="button" onclick="pocFilterInterStream('CEISA_ERP')" id="poc-stf-CEISA_ERP" class="px-2.5 py-1 rounded bg-[#F4EFE6] text-[#393939] border border-[#DDD5C5] font-medium">CEISA → ERP</button> <button type="button" onclick="pocFilterInterStream('ERP_WMS')" id="poc-stf-ERP_WMS" class="px-2.5 py-1 rounded bg-[#F4EFE6] text-[#393939] border border-[#DDD5C5] font-medium">ERP → WMS</button> <button type="button" onclick="pocFilterInterStream('TMS_ERP')" id="poc-stf-TMS_ERP" class="px-2.5 py-1 rounded bg-[#F4EFE6] text-[#393939] border border-[#DDD5C5] font-medium">TMS → ERP</button> </div> </div> <div class="grid grid-cols-1 xl:grid-cols-12 gap-4"> <div id="poc-inter-stream-list" class="xl:col-span-7 space-y-2 max-h-[280px] overflow-y-auto pr-1"></div> <div class="xl:col-span-5 tos-code-block max-h-[280px] overflow-auto"> <pre id="poc-inter-stream-json" class="font-mono text-[11px] leading-relaxed whitespace-pre-wrap break-words">// Klik salah satu baris log di kiri untuk inspeksi payload JSON...</pre> </div> </div> </section> </div><!-- /#poc-panel-legacy --> <!-- ========================================================================= --> <!-- KANAL 4: DEAD LETTER QUEUE (DLQ), BCP BUFFER & MANUAL OVERRIDE BER-AUDIT  --> <!-- ========================================================================= --> <div id="poc-panel-dlq" class="hidden space-y-5"> <div class="grid grid-cols-1 xl:grid-cols-12 gap-5 items-start"> <!-- LEFT 7 COLS: DLQ & BCP STORE-AND-FORWARD QUEUE --> <section class="xl:col-span-7 bg-[#FBF9F5] border border-[#DDD5C5] rounded-md p-5 space-y-4"> <div class="flex flex-wrap items-center justify-between gap-2 border-b border-[#DDD5C5] pb-3"> <div> <span class="px-2 py-0.5 rounded bg-[#FFF1F1] border border-[#FFB3B8] text-[#A2191F] text-[11px] font-mono font-semibold uppercase">DEAD LETTER QUEUE &amp; BCP STORE-AND-FORWARD</span> <h2 class="text-sm font-semibold text-[#1F1D1A] mt-1">Antrean Paket Gagal (403/422/503) &amp; Buffer Offline (202 BUFFERED)</h2> <p class="text-[11.5px] text-[#544D44]">Setiap payload yang gagal validasi atau tertahan saat gangguan jaringan otomatis dikarantina agar <b>zero-data-loss</b> &amp; dapat di-replay setelah perbaikan.</p> </div> <div class="flex items-center gap-1.5 text-[11px] font-mono"> <button type="button" onclick="pocFilterDlq('ALL')" id="poc-dlqflt-ALL" class="px-2 py-1 rounded bg-[#1B4D63] text-[#FBF9F5] font-semibold">Semua</button> <button type="button" onclick="pocFilterDlq('QUARANTINED')" id="poc-dlqflt-QUARANTINED" class="px-2 py-1 rounded bg-[#F4EFE6] text-[#393939] border border-[#DDD5C5]">Quarantined</button> <button type="button" onclick="pocFilterDlq('BUFFERED')" id="poc-dlqflt-BUFFERED" class="px-2 py-1 rounded bg-[#F4EFE6] text-[#393939] border border-[#DDD5C5]">Buffered</button> <button type="button" onclick="pocFilterDlq('RESOLVED')" id="poc-dlqflt-RESOLVED" class="px-2 py-1 rounded bg-[#F4EFE6] text-[#393939] border border-[#DDD5C5]">Resolved</button> </div> </div> <div id="poc-dlq-list" class="space-y-2.5 max-h-[340px] overflow-y-auto pr-1"> <div class="p-6 text-center text-xs text-[#756C5F] border border-dashed border-[#C6C6C6] rounded">Belum ada entri DLQ atau BCP Buffer.</div> </div> <div class="space-y-1.5 pt-2 border-t border-[#DDD5C5]"> <div class="text-[11px] font-mono font-semibold uppercase text-[#544D44]">Inspeksi Payload Paket DLQ / BCP</div> <div class="tos-code-block max-h-[210px] overflow-auto"> <pre id="poc-dlq-json-pre" class="font-mono text-[11px] leading-relaxed whitespace-pre-wrap break-words">// Pilih salah satu paket DLQ/BCP di atas untuk inspeksi payload JSON...</pre> </div> </div> </section> <!-- RIGHT 5 COLS: MODE DARURAT INPUT MANUAL BER-AUDIT --> <section class="xl:col-span-5 bg-[#FBF9F5] border border-[#DDD5C5] rounded-md p-5 space-y-4"> <div class="border-b border-[#DDD5C5] pb-3"> <span class="px-2 py-0.5 rounded bg-[#FCF4D6] border border-[#F1C21B] text-[#8E6A00] text-[11px] font-mono font-semibold uppercase">BUSINESS CONTINUITY PLAN (BCP)</span> <h3 class="text-sm font-semibold text-[#1F1D1A] mt-1">Mode Darurat Input Manual Ber-Audit</h3> <p class="text-[11.5px] text-[#544D44] mt-0.5">Digunakan saat server CEISA 4.0 mati total (>1 jam) namun dokumen fisik SPPB/NPE telah diterbitkan manual oleh petugas Bea Cukai. Tercatat permanen dengan hash SHA-256 di <code>audit_trail</code>.</p> </div> <div class="space-y-3 text-xs"> <div> <label for="poc-man-container" class="block text-[11px] font-semibold uppercase tracking-wider text-[#544D44] mb-1">Kontainer Target</label> <select id="poc-man-container" class="w-full px-3 py-2 rounded bg-[#F4EFE6] border border-[#8D8D8D] font-mono text-xs text-[#1F1D1A]"> <option value="">-- Pilih Kontainer --</option> </select> </div> <div class="grid grid-cols-1 sm:grid-cols-2 gap-3"> <div> <label for="poc-man-type" class="block text-[11px] font-semibold uppercase tracking-wider text-[#544D44] mb-1">Jenis Override Resmi</label> <select id="poc-man-type" class="w-full px-3 py-2 rounded bg-[#F4EFE6] border border-[#8D8D8D] font-mono text-xs text-[#1F1D1A]"> <option value="SPPB_MANUAL">SPPB_MANUAL (Inbound BC 2.3)</option> <option value="NPE_MANUAL">NPE_MANUAL (Outbound PEB 3.0)</option> </select> </div> <div> <label for="poc-man-docno" class="block text-[11px] font-semibold uppercase tracking-wider text-[#544D44] mb-1">No. Dokumen Resmi Fisik</label> <input id="poc-man-docno" type="text" value="SPPB-DARURAT-KPU01-2026" class="w-full px-3 py-2 rounded bg-[#FBF9F5] border border-[#8D8D8D] font-mono text-xs text-[#1F1D1A]"> </div> </div> <div> <label for="poc-man-operator" class="block text-[11px] font-semibold uppercase tracking-wider text-[#544D44] mb-1">Nama Pejabat / Supervisor</label> <input id="poc-man-operator" type="text" value="Kepala Operasional PLB (BCP)" class="w-full px-3 py-2 rounded bg-[#FBF9F5] border border-[#8D8D8D] text-xs text-[#1F1D1A]"> </div> <div> <label for="poc-man-reason" class="block text-[11px] font-semibold uppercase tracking-wider text-[#544D44] mb-1">Justifikasi Hukum &amp; Nomor Tiket Gangguan</label> <textarea id="poc-man-reason" rows="2" class="w-full px-3 py-2 rounded bg-[#FBF9F5] border border-[#8D8D8D] text-xs text-[#1F1D1A]">CEISA 4.0 H2H mengalami gangguan HTTP 503; dokumen SPPB fisik telah diverifikasi petugas Bea Cukai P2.</textarea> </div> <button id="btn-poc-manual-override" type="button" onclick="pocSubmitManualOverride()" class="w-full py-2.5 px-4 rounded bg-[#DA1E28] hover:bg-[#BA1B23] text-white font-semibold text-xs transition inline-flex items-center justify-center gap-2 cursor-pointer"> <i data-lucide="shield-check" class="w-4 h-4"></i> <span>Terapkan Override Darurat Ber-Audit</span> </button> <div id="poc-man-feedback" class="hidden rounded p-3 text-xs border"></div> </div> </section> </div> </div><!-- /#poc-panel-dlq --> </div>
</div> <script>
window._pocState = {
    activeChannel: 'WMS_TMS', // 'WMS_TMS' | 'ERP_CEISA' | 'LEGACY_5STAGE' | 'DLQ' mode: 'INBOUND',          // 'INBOUND' | 'OUTBOUND' inspectedStage: 1,        // 1..5
    jsonTab: 'req',           // 'req' | 'res' | 'master' dlqFilter: 'ALL',
    selectedContainerNo: '',
    lastRequests: {},
    lastValidEnvelopes: { WMS_TMS: null, ERP_CEISA: null },
    streamFilter: 'ALL',
    busy: false
};

function pocGetStageCatalog(flow) {
    if (flow === 'OUTBOUND') {
        return [
            {
                stage: 1,
                short: '1. Gate-In & Manifes PEB',
                title: 'Barang dari Luar Masuk Gerbang & Terbit Manifes PEB (BC 3.0)',
                icon: 'fa-file-signature',
                hw: 'Gate-In UHF RFID Reader, Weighbridge Load Cell & Gembok Mekanis Awal',
                sw: 'PCS Port Gate-In System & Modul Penerbitan Manifes PEB (BC 3.0)',
                srcIcon: 'fa-truck', dstIcon: 'fa-file-invoice',
                proto: 'REST POST / Gate Telemetry', endpoint: 'api.php?action=advance_outbound_stage',
                arch: 'Saat truk/kontainer ekspor dari luar tiba di gerbang PLB, data identitas & berat dipindai terlebih dahulu untuk menerbitkan Manifes Ekspor (PEB BC 3.0). Pada tahap ini E-Seal Bea Cukai belum terpasang.' },
            {
                stage: 2,
                short: '2. Penampungan Blok C',
                title: 'Pemindahan ke Area Penampungan Sementara (Blok C)',
                icon: 'fa-boxes-stacked',
                hw: 'RTG Crane 05 PLC Telemetry & Yard Slot Occupancy Sensor',
                sw: 'WMS Yard Slot Allocation Engine (Blok C Ekspor / Blok B Karantina)',
                srcIcon: 'fa-road-barrier', dstIcon: 'fa-warehouse',
                proto: 'JSON Yard Allocation', endpoint: 'api.php?action=advance_outbound_stage',
                arch: 'Kontainer ditempatkan sementara di Area Penampungan Blok C sambil menunggu pemeriksaan pabean. Jika terdeteksi anomali atau deviasi berat, sistem mengalihkan ke Blok B (HOLD_MERAH).' },
            {
                stage: 3,
                short: '3. Periksa BC & Terbit NPE',
                title: 'Pengiriman Manifes & Pemeriksaan Dokumen/Fisik oleh Bea Cukai',
                icon: 'fa-user-shield',
                hw: 'Tablet Rugged CEISA 4.0 Petugas Bea Cukai & Scanner Fisik Kontainer',
                sw: 'DJBC CEISA 4.0 Export Verification & Penerbitan NPE Clearance',
                srcIcon: 'fa-warehouse', dstIcon: 'fa-building-columns',
                proto: 'CEISA 4.0 H2H JSON', endpoint: 'api.php?action=advance_outbound_stage',
                arch: 'Sistem mengirim payload manifes PEB ke Bea Cukai. Petugas Bea Cukai memeriksa kesesuaian dokumen serta fisik barang di Penampungan hingga Nota Pelayanan Ekspor (NPE) diterbitkan.' },
            {
                stage: 4,
                short: '4. Penyegelan E-Seal BC',
                title: 'Pemasangan & Penguncian E-Seal Jointech JT701 oleh Bea Cukai',
                icon: 'fa-lock',
                hw: 'Smart E-Seal GPS/GSM Jointech JT701 (Fiber-Optic Loop & RFID Lock)',
                sw: 'IoT E-Seal Controller & Otoritas Penguncian Segel Bea Cukai',
                srcIcon: 'fa-shield-halved', dstIcon: 'fa-lock',
                proto: 'IoT Seal Lock Event', endpoint: 'api.php?action=advance_outbound_stage',
                arch: 'Setelah NPE terbit, hanya petugas Bea Cukai yang berwenang memasang dan mengunci E-Seal JT701 pada pintu kontainer agar tidak dapat dibuka secara ilegal hingga negara tujuan.' },
            {
                stage: 5,
                short: '5. Cek Slot & Muat STS 02',
                title: 'Validasi Slot Palka Kapal (Anti Manipulasi) & Loading STS Crane 02',
                icon: 'fa-ship',
                hw: 'STS Quay Crane 02 Spreader Sensor & Ship Bay Stowage Telemetry',
                sw: 'Vessel Slot Transparency Engine & Final Export Manifest Confirmation',
                srcIcon: 'fa-table-cells', dstIcon: 'fa-ship',
                proto: 'Stowage & Manifest JSON', endpoint: 'api.php?action=advance_outbound_stage',
                arch: 'Sebelum crane mengangkat kontainer tersegel, sistem memverifikasi slot palka yang benar-benar kosong di kapal guna mencegah praktik jual-beli/manipulasi slot, lalu STS 02 memuat ke kapal.' }
        ];
    }
    return [
        {
            stage: 1,
            short: '1. Kapal Sandar & STS 01',
            title: 'Pre-Arrival Manifest & Bongkar Kapal ke Truk Internal (STS 01)',
            icon: 'fa-ship',
            hw: 'STS Quay Crane 01 Spreader Sensor & Chassis Internal Truck Terminal',
            sw: 'WMS Pre-Arrival Manifest Auto-Ingestion (1 Kontainer = 1 SKU Utuh)',
            srcIcon: 'fa-ship', dstIcon: 'fa-truck',
            proto: 'EDI / JSON Auto-Ingest', endpoint: 'api.php?action=advance_inbound_stage',
            arch: 'Data manifes sudah diterima otomatis ke WMS sebelum kapal bersandar (tanpa input manual ulang). Kontainer utuh dengan E-Seal LOCKED dari pelabuhan asal diturunkan STS 01 ke truk internal.' },
        {
            stage: 2,
            short: '2. Portal Scanner Gate-In',
            title: 'Pemindaian X-Ray & RFID di Gate Scanner (Dilarang Buka Segel)',
            icon: 'fa-satellite-dish',
            hw: 'Portal X-Ray, UHF RFID Reader & Weighbridge (Toleransi Berat ≤ 5%)',
            sw: 'Gate-In Auto-Confirm Engine (Pencocokan Manifes vs Pembacaan Sensor)',
            srcIcon: 'fa-truck', dstIcon: 'fa-barcode',
            proto: 'REST Telemetry Scan', endpoint: 'api.php?action=advance_inbound_stage',
            arch: 'Truk membawa kontainer melewati Portal Scanner Gate-In untuk mencocokkan ID & berat aktual terhadap manifes pre-arrival. Operator/gudang dilarang keras membuka pintu atau segel kontainer.' },
        {
            stage: 3,
            short: '3. Stacking Yard (RTG 02)',
            title: 'Penumpukan Sementara di Area Penampungan PLB (Blok A / Hold Blok B)',
            icon: 'fa-boxes-stacked',
            hw: 'RTG Crane 02 Spreader Telemetry & Yard Position Beacon',
            sw: 'PLB Stacking Yard Management (Blok A Normal / Blok B Karantina Mismatch)',
            srcIcon: 'fa-road-barrier', dstIcon: 'fa-warehouse',
            proto: 'JSON Yard Placement', endpoint: 'api.php?action=advance_inbound_stage',
            arch: 'Kontainer yang lolos scanner ditumpuk di Blok A menunggu clearance Bea Cukai. Kontainer berstatus MISMATCH atau anomali ditahan di Blok B untuk pemeriksaan lanjutan.' },
        {
            stage: 4,
            short: '4. CEISA & Buka E-Seal BC',
            title: 'Verifikasi Kepabeanan CEISA 4.0 (SPPB Hijau) & Pelepasan E-Seal',
            icon: 'fa-unlock-keyhole',
            hw: 'CEISA Mobile Inspector Tablet & Alat Dekoder Pembuka E-Seal Bea Cukai',
            sw: 'DJBC CEISA 4.0 Clearance Gateway & Otoritas Mutlak Pelepasan E-Seal',
            srcIcon: 'fa-building-columns', dstIcon: 'fa-lock-open',
            proto: 'CEISA + E-Seal Auth JSON', endpoint: 'api.php?action=toggle_eseal_lock',
            arch: 'Tahap 4 terbagi 2 otorisasi ketat: (4A) Penerbitan SPPB Jalur Hijau dari CEISA, dan (4B) Pelepasan kunci E-Seal JT701 secara eksplisit yang hanya boleh dilakukan oleh petugas Bea Cukai.' },
        {
            stage: 5,
            short: '5. TMS & Gate-Out',
            title: 'Penjemputan Truk Eksternal TMS & Double Check di Gerbang Keluar',
            icon: 'fa-truck-arrow-right',
            hw: 'Gate-Out Boom Barrier, Driver RFID Verifier & E-Seal UNLOCKED Check',
            sw: 'TMS Dispatch Controller, Double Check Gate-Out & Dwelling Time Recorder',
            srcIcon: 'fa-warehouse', dstIcon: 'fa-flag-checkered',
            proto: 'Final Release JSON', endpoint: 'api.php?action=advance_inbound_stage',
            arch: 'Setelah SPPB Hijau terbit dan E-Seal UNLOCKED, truk TMS menjemput kontainer keluar PLB. Sistem melakukan double check surat jalan supir & status clearance serta mencatat total Dwelling Time.' }
    ];
}

function pocGetActiveContainersList() {
    const db = window.INITIAL_DB_DATA || {};
    return window._pocState.mode === 'OUTBOUND' ? (db.outboundExports || []) : (db.inboundManifest || []);
}

function pocGetActiveItem() {
    const list = pocGetActiveContainersList();
    if (!list.length) return null;
    const found = list.find(i => i.container_no === window._pocState.selectedContainerNo);
    if (found) return found;
    window._pocState.selectedContainerNo = list[0].container_no;
    return list[0];
}

function pocSwitchMode(mode) {
    window._pocState.mode = mode === 'OUTBOUND' ? 'OUTBOUND' : 'INBOUND';
    window._pocState.selectedContainerNo = '';
    const item = pocGetActiveItem();
    window._pocState.inspectedStage = item ? Math.max(1, Math.min(5, Number(item.current_stage || 1))) : 1;
    renderPocPage();
}

function pocSelectContainer(cNo) {
    window._pocState.selectedContainerNo = cNo;
    const item = pocGetActiveItem();
    if (item) {
        window._pocState.inspectedStage = Math.max(1, Math.min(5, Number(item.current_stage || 0) || 1));
    }
    renderPocPage();
}

function pocInspectStage(stageNum) {
    window._pocState.inspectedStage = Math.max(1, Math.min(5, Number(stageNum) || 1));
    renderPocPage();
}

function pocGoRelativeStage(delta) {
    const next = Math.max(1, Math.min(5, Number(window._pocState.inspectedStage || 1) + delta));
    pocInspectStage(next);
}

function pocSwitchJsonTab(tab) {
    window._pocState.jsonTab = tab;
    renderPocJsonInspector();
}

function pocBuildStagePayloads(flow, item, stageNum) {
    const key = `${flow}:${item ? item.container_no : 'NONE'}:${stageNum}`;
    const cached = window._pocState.lastRequests[key];
    if (cached) return cached;

    const cNo = item ? item.container_no : '-';
    const wDecl = Number(item ? item.declared_weight_kg : 0);
    const wAct = Number(item ? item.actual_weight_kg : wDecl);
    const diffPct = wDecl > 0 ? Number((((wAct - wDecl) / wDecl) * 100).toFixed(2)) : 0;

    if (flow === 'OUTBOUND') {
        const endpoints = {
            1: 'api.php?action=advance_outbound_stage',
            2: 'api.php?action=advance_outbound_stage',
            3: 'api.php?action=advance_outbound_stage',
            4: 'api.php?action=advance_outbound_stage',
            5: 'api.php?action=advance_outbound_stage' };
        const reqMap = {
            1: { container_no: cNo, stage: 1, event_type: 'OUTBOUND_GATEIN_PEB_MANIFEST', peb_number: item?.peb_number, exporter: item?.exporter, declared_weight_kg: wDecl, actual_weight_kg: wAct, initial_lock: 'MECHANICAL' },
            2: { container_no: cNo, stage: 2, event_type: 'OUTBOUND_YARD_STAGING_BLOK_C', is_anomaly: false, target_block: 'BLOK_C', rtg_crane: 'RTG-05' },
            3: { container_no: cNo, stage: 3, event_type: 'CEISA_OUTBOUND_CUSTOMS_INSPECT', peb_number: item?.peb_number, hs_code: item?.hs_code, inspector_device: 'CEISA-TABLET-BC04', is_anomaly: false },
            4: { container_no: cNo, stage: 4, event_type: 'BEA_CUKAI_ESEAL_JT701_LOCK', eseal_id: item?.eseal_id, seal_action: true, is_tampered: false, authority: 'PETUGAS_BEA_CUKAI' },
            5: { container_no: cNo, stage: 5, event_type: 'VESSEL_SLOT_VERIFY_AND_STS_LOAD', vessel_name: item?.vessel_name, vessel_slot: (item?.yard_slot || '').replace(/^KAPAL \(|\)$/g, '') || (((window.INITIAL_DB_DATA && window.INITIAL_DB_DATA.vesselSlots) || []).find(v => v.slot_status === 'EMPTY')?.slot_code || 'BAY1-S1'), crane: 'STS-02' }
        };
        const currStg = Number(item?.current_stage || 0);
        const isDone = currStg >= stageNum;
        const isHold = ['HOLD', 'HOLD_MERAH', 'MISMATCH', 'JALUR_MERAH'].includes(String(item?.npe_status || '').toUpperCase());
        const isTamper = String(item?.eseal_status || '').toUpperCase().includes('TAMPER');
        const resObj = isDone
            ? {
                success: true,
                http_status: (isHold && stageNum === 2) || (isTamper && stageNum === 4) ? 422 : 200,
                container_no: cNo,
                recorded_stage: currStg,
                npe_number: item?.npe_number || '-',
                npe_status: item?.npe_status,
                eseal_status: item?.eseal_status,
                yard_slot: item?.yard_slot,
                audit_hash: item?.audit_hash
            }
            : {
                status: 'PREVIEW_TEMPLATE',
                note: `Belum dieksekusi ke database (tahap kontainer di MySQL saat ini: ${currStg}). Klik "Kirim Signed Payload & Selesaikan Tahap" untuk melihat response nyata.` };
        const envReq = typeof window.plbWrapSecuredPayload === 'function' ? window.plbWrapSecuredPayload(reqMap[stageNum], { timestamp: '2026-11-18T09:00:00Z', nonce: 'NONCE-PREVIEW' })
            : reqMap[stageNum];
        return { endpoint: endpoints[stageNum], req: envReq, res: resObj, http: resObj.http_status || 102 };
    }

    // INBOUND
    const endpointsIn = {
        1: 'api.php?action=advance_inbound_stage',
        2: 'api.php?action=advance_inbound_stage',
        3: 'api.php?action=advance_inbound_stage',
        4: 'api.php?action=advance_inbound_stage -> toggle_eseal_lock',
        5: 'api.php?action=advance_inbound_stage' };
    const reqInMap = {
        1: { container_no: cNo, stage: 1, event_type: 'PRE_ARRIVAL_VESSEL_STS01_DISCHARGE', vessel_name: item?.vessel_name, bc_document: item?.bc_document, tms_truck_plate: item?.tms_truck_plate, eseal_status: 'LOCKED' },
        2: { container_no: cNo, stage: 2, event_type: 'GATE_SCANNER_AUTO_CONFIRM', scanner_scenario: 'AUTO', declared_weight_kg: wDecl, actual_weight_kg: wAct, weight_diff_pct: diffPct, seal_untouched: true },
        3: { container_no: cNo, stage: 3, event_type: 'WMS_YARD_STACKING', slot_mode: 'AUTO', rtg_crane: 'RTG-02', target_zone: item?.rfid_status === 'MISMATCH' ? 'BLOK_B_HOLD' : 'BLOK_A' },
        4: { container_no: cNo, step_4a: { stage: 4, ceisa_status: 'SPPB_HIJAU' }, step_4b: { action: 'toggle_eseal_lock', eseal_id: item?.eseal_id, eseal_status: 'UNLOCKED', flow_type: 'INBOUND' } },
        5: { container_no: cNo, stage: 5, event_type: 'TMS_DOUBLE_CHECK_GATE_OUT', tms_truck: item?.tms_truck_plate, require_sppb: 'SPPB_HIJAU', require_eseal: 'UNLOCKED' }
    };
    const currIn = Number(item?.current_stage || 0);
    const ceisaUp = String(item?.ceisa_status || '').toUpperCase();
    const rfidUp = String(item?.rfid_status || '').toUpperCase();
    const esealUp = String(item?.eseal_status || '').toUpperCase();
    const isErr = (stageNum === 2 && rfidUp === 'MISMATCH') || (stageNum === 4 && ['JALUR_MERAH', 'HOLD', 'REJECTED', 'API_ERROR'].includes(ceisaUp)) || esealUp.includes('TAMPER');
    const resInObj = (currIn >= stageNum)
        ? {
            success: true,
            http_status: isErr ? (ceisaUp === 'API_ERROR' ? 503 : 422) : 200,
            container_no: cNo,
            stage: currIn,
            rfid_status: item?.rfid_status,
            ceisa_status: item?.ceisa_status,
            eseal_status: item?.eseal_status,
            yard_slot: item?.yard_slot,
            weight_diff_pct: diffPct,
            bottleneck_note: item?.bottleneck_note
        }
        : {
            status: 'PREVIEW_TEMPLATE',
            note: `Belum dieksekusi ke database (tahap kontainer di MySQL saat ini: ${currIn}). Klik "Kirim Signed Payload & Selesaikan Tahap" untuk eksekusi live.` };
    const envInReq = typeof window.plbWrapSecuredPayload === 'function' ? window.plbWrapSecuredPayload(reqInMap[stageNum], { timestamp: '2026-11-18T09:00:00Z', nonce: 'NONCE-PREVIEW' })
        : reqInMap[stageNum];
    return { endpoint: endpointsIn[stageNum], req: envInReq, res: resInObj, http: resInObj.http_status || 102 };
}

function renderPocBarcode(seedStr) {
    const svg = document.getElementById('poc-barcode-svg');
    if (!svg) return;
    const val = String(seedStr || 'PLB-000').replace(/\s+/g, '-').slice(0, 32);
    if (typeof window.plbRenderBarcode === 'function') {
        window.plbRenderBarcode(svg, val, { width: 1.5, height: 42, margin: 4 });
    }
}

function renderPocJsonInspector() {
    const flow = window._pocState.mode;
    const item = pocGetActiveItem();
    const stg = window._pocState.inspectedStage;
    const tab = window._pocState.jsonTab || 'req';

    ['req', 'res', 'master'].forEach(t => {
        const b = document.getElementById('poc-jtab-' + t);
        if (!b) return;
        b.className = (t === tab)
            ? 'py-1.5 px-2 rounded font-semibold bg-[#1B4D63] text-[#FBF9F5] transition' : 'py-1.5 px-2 rounded font-medium text-[#544D44] hover:text-[#1F1D1A] transition';
    });

    const data = pocBuildStagePayloads(flow, item, stg);
    const viewer = document.getElementById('poc-json-viewer');
    const epEl = document.getElementById('poc-meta-endpoint');
    const httpEl = document.getElementById('poc-meta-http');

    let payloadToShow = data.req;
    if (tab === 'res') payloadToShow = data.res;
    else if (tab === 'master') {
        payloadToShow = item ? {
            schema: flow === 'OUTBOUND' ? 'PLB_OUTBOUND_MASTER_V4' : 'PLB_INBOUND_MASTER_V4',
            flow_type: flow,
            container_no: item.container_no,
            current_stage: Number(item.current_stage || 0),
            customs_document: flow === 'OUTBOUND' ? { peb_number: item.peb_number, npe_number: item.npe_number, npe_status: item.npe_status }
                : { bc_document: item.bc_document, ceisa_status: item.ceisa_status },
            cargo_and_weight: {
                company: flow === 'OUTBOUND' ? item.exporter : item.importer,
                hs_code: item.hs_code,
                commodity: item.commodity,
                declared_weight_kg: Number(item.declared_weight_kg || 0),
                actual_weight_kg: Number(item.actual_weight_kg || 0)
            },
            iot_and_logistics: {
                eseal_id: item.eseal_id,
                eseal_status: item.eseal_status,
                eseal_battery_pct: Number(item.eseal_battery || 98),
                eseal_signal_dbm: Number(item.eseal_signal || -60),
                rfid_status: item.rfid_status || 'PEB_ISSUED',
                tms_truck_plate: item.tms_truck_plate || item.tms_truck,
                yard_slot: item.yard_slot
            },
            last_updated: new Date().toISOString()
        } : { info: 'Belum ada data kontainer di database.' };
    }

    if (viewer) {
        if (typeof window.plbHighlightJson === 'function') {
            window.plbHighlightJson(viewer, payloadToShow);
        } else {
            viewer.textContent = JSON.stringify(payloadToShow, null, 2);
        }
    }
    if (epEl) epEl.textContent = 'POST ' + (data.endpoint || 'api.php');
    if (httpEl) {
        if (data.http >= 400) {
            httpEl.className = 'px-2 py-0.5 rounded bg-[#FFF1F1] text-[#A2191F] border border-[#FFB3B8] font-semibold';
            httpEl.textContent = `HTTP ${data.http} ALERT`;
        } else if (data.http === 200) {
            httpEl.className = 'px-2 py-0.5 rounded bg-[#DEFBE6] text-[#0E6027] border border-[#A7F0BA] font-semibold';
            httpEl.textContent = 'HTTP 200 OK';
        } else {
            httpEl.className = 'px-2 py-0.5 rounded bg-[#FCF4D6] text-[#8E6A00] border border-[#F1C21B] font-semibold';
            httpEl.textContent = 'READY / PREVIEW';
        }
    }
}

function renderPocPage() {
    const flow = window._pocState.mode;
    const isOut = flow === 'OUTBOUND';
    const bIn = document.getElementById('poc-btn-mode-inbound');
    const bOut = document.getElementById('poc-btn-mode-outbound');
    if (bIn && bOut) {
        bIn.className = !isOut
            ? 'px-3 py-1.5 rounded text-xs font-semibold bg-[#1B4D63] text-white transition inline-flex items-center gap-1.5' : 'px-3 py-1.5 rounded text-xs font-medium text-[#544D44] hover:text-[#1F1D1A] transition inline-flex items-center gap-1.5';
        bOut.className = isOut
            ? 'px-3 py-1.5 rounded text-xs font-semibold bg-[#198038] text-white transition inline-flex items-center gap-1.5' : 'px-3 py-1.5 rounded text-xs font-medium text-[#544D44] hover:text-[#1F1D1A] transition inline-flex items-center gap-1.5';
    }

    const list = pocGetActiveContainersList();
    const sel = document.getElementById('poc-container-select');
    const item = pocGetActiveItem();
    if (sel) {
        if (!list.length) {
            sel.innerHTML = `<option value="">-- Belum Ada Data ${flow} --</option>`;
        } else {
            sel.innerHTML = list.map(u => {
                const owner = isOut ? u.exporter : u.importer;
                return `<option value="${u.container_no}">${u.container_no} (Tahap ${u.current_stage || 0}/5) — ${owner}</option>`;
            }).join('');
            if (item) sel.value = item.container_no;
        }
    }

    const currDbStage = Number(item?.current_stage || 0);
    const inspected = window._pocState.inspectedStage;
    const catalog = pocGetStageCatalog(flow);
    const meta = catalog[inspected - 1] || catalog[0];

    const heading = document.getElementById('poc-stepper-heading');
    if (heading) heading.textContent = `Progres 5 Tahapan Perpindahan Data Kontainer ${isOut ? 'Outbound (BC 3.0)' : 'Inbound (BC 2.3)'}`;

    const rfidUp = String(item?.rfid_status || '').toUpperCase();
    const ceisaUp = String(item?.ceisa_status || '').toUpperCase();
    const npeUp = String(item?.npe_status || '').toUpperCase();
    const esealUp = String(item?.eseal_status || '').toUpperCase();
    const hasGlobalAnomaly = (!isOut && (rfidUp === 'MISMATCH' || ['JALUR_MERAH', 'HOLD', 'REJECTED', 'API_ERROR'].includes(ceisaUp) || esealUp.includes('TAMPER')))
        || (isOut && (['HOLD', 'HOLD_MERAH', 'MISMATCH', 'JALUR_MERAH'].includes(npeUp) || esealUp.includes('TAMPER')));

    const overallPill = document.getElementById('poc-overall-status-pill');
    if (overallPill) {
        if (!item) {
            overallPill.className = 'px-2.5 py-0.5 rounded text-[11px] font-mono font-semibold bg-[#F4EFE6] text-[#544D44] border border-[#DDD5C5]';
            overallPill.textContent = 'Belum ada kontainer aktif';
        } else if (hasGlobalAnomaly) {
            overallPill.className = 'px-2.5 py-0.5 rounded text-[11px] font-mono font-semibold bg-[#FFF1F1] text-[#A2191F] border border-[#FFB3B8]';
            overallPill.textContent = `Tahap Saat Ini: ${currDbStage}/5 (ANOMALI / HOLD)`;
        } else if (currDbStage >= 5 && (!isOut ? esealUp === 'UNLOCKED' : true)) {
            overallPill.className = 'px-2.5 py-0.5 rounded text-[11px] font-mono font-semibold bg-[#DEFBE6] text-[#0E6027] border border-[#A7F0BA]';
            overallPill.textContent = `Tahap Saat Ini: 5/5 (SELESAI)`;
        } else {
            overallPill.className = 'px-2.5 py-0.5 rounded text-[11px] font-mono font-semibold bg-[#E6F0F4] text-[#143B4D] border border-[#B4CED9]';
            overallPill.textContent = `Tahap Saat Ini: ${currDbStage}/5 (${isOut ? npeUp : (ceisaUp || 'PENDING')})`;
        }
    }

    // Render 5-Stage Horizontal Stepper Cards (IBM Carbon Light)
    const stepGrid = document.getElementById('poc-stepper-grid');
    if (stepGrid) {
        stepGrid.innerHTML = catalog.map(st => {
            const isSel = st.stage === inspected;
            const isDone = currDbStage >= st.stage;
            const isStageAnomaly = (!isOut && ((st.stage === 2 && rfidUp === 'MISMATCH') || (st.stage === 4 && ['JALUR_MERAH', 'HOLD', 'REJECTED', 'API_ERROR'].includes(ceisaUp)) || (st.stage === 4 && esealUp.includes('TAMPER'))))
                || (isOut && ((st.stage === 2 && ['HOLD', 'HOLD_MERAH', 'MISMATCH'].includes(npeUp)) || (st.stage === 4 && esealUp.includes('TAMPER'))));
            let cls = 'p-3.5 rounded border text-left transition cursor-pointer ';
            if (isStageAnomaly) {
                cls += isSel ? 'bg-[#FFF1F1] border-2 border-[#DA1E28]' : 'bg-[#FFF1F1]/60 border-[#FFB3B8] hover:border-[#DA1E28]';
            } else if (isDone) {
                cls += isSel ? 'bg-[#DEFBE6] border-2 border-[#198038]' : 'bg-[#DEFBE6]/50 border-[#A7F0BA] hover:border-[#198038]';
            } else if (isSel) {
                cls += 'bg-[#E6F0F4] border-2 border-[#1B4D63]';
            } else {
                cls += 'bg-[#F4EFE6]/60 border-[#DDD5C5] hover:border-[#8D8D8D]';
            }
            const badge = isStageAnomaly
                ? `<span class="w-5 h-5 rounded-full bg-[#DA1E28] text-white text-[11px] font-bold flex items-center justify-center">!</span>` : isDone
                    ? `<span class="w-5 h-5 rounded-full bg-[#198038] text-white text-[11px] font-bold flex items-center justify-center"></span>` : `<span class="w-5 h-5 rounded-full bg-[#FBF9F5] border border-[#C6C6C6] text-[#544D44] text-[11px] font-mono font-semibold flex items-center justify-center">${st.stage}</span>`;
            return ` <button type="button" onclick="pocInspectStage(${st.stage})" class="${cls}"> <div class="flex items-center justify-between gap-2 mb-1.5"> ${badge}
                        <i class="fa-solid ${st.icon} text-xs ${isStageAnomaly ? 'text-[#DA1E28]' : (isDone ? 'text-[#198038]' : (isSel ? 'text-[#1B4D63]' : 'text-[#756C5F]'))}"></i> </div> <div class="text-xs font-semibold text-[#1F1D1A] truncate">${st.short}</div> <div class="text-[11px] text-[#544D44] truncate mt-0.5">${isStageAnomaly ? 'Perlu Penanganan' : (isDone ? 'Tersimpan di MySQL' : (isSel ? 'Sedang Diinspeksi' : 'Menunggu'))}</div> </button> `;
        }).join('');
    }

    // Left Detail Card Updates
    const setTxt = (id, v) => { const el = document.getElementById(id); if (el) el.textContent = v; };
    const iconBox = document.getElementById('poc-stage-icon-box');
    if (iconBox) iconBox.innerHTML = `<i class="fa-solid ${meta.icon}"></i>`;
    setTxt('poc-stage-kicker', `${flow} · TAHAP ${meta.stage} DARI 5`);
    setTxt('poc-stage-title', meta.title);
    setTxt('poc-layer-hw', meta.hw);
    setTxt('poc-layer-sw', meta.sw);
    setTxt('poc-flow-proto', meta.proto);
    setTxt('poc-flow-endpoint', 'POST ' + meta.endpoint);
    setTxt('poc-arch-note', meta.arch);

    const srcIcon = document.getElementById('poc-node-src-icon');
    const dstIcon = document.getElementById('poc-node-dst-icon');
    if (srcIcon) srcIcon.className = 'fa-solid ' + meta.srcIcon;
    if (dstIcon) dstIcon.className = 'fa-solid ' + meta.dstIcon;
    setTxt('poc-node-src-title', item ? item.container_no : 'BELUM DIPILIH');
    setTxt('poc-node-src-sub', item ? (item.tms_truck_plate || item.tms_truck || '-') : 'Pilih/Input Kontainer');
    setTxt('poc-node-dst-title', isOut ? `BLOK/SLOT: ${item?.yard_slot || '-'}` : `YARD/GATE: ${item?.yard_slot || '-'}`);
    setTxt('poc-node-dst-sub', isOut ? (item?.npe_number && item.npe_number !== '-' ? item.npe_number : (item?.peb_number || '-')) : (item?.bc_document || '-'));

    const stgBadge = document.getElementById('poc-stage-status-badge');
    const isInspectedDone = currDbStage >= meta.stage && (!(!isOut && meta.stage === 4 && esealUp !== 'UNLOCKED'));
    if (stgBadge) {
        if (!item) {
            stgBadge.className = 'px-2.5 py-1 rounded text-[11px] font-mono font-semibold bg-[#F4EFE6] text-[#544D44] border border-[#DDD5C5]';
            stgBadge.textContent = 'NO DATA';
        } else if (isInspectedDone) {
            stgBadge.className = 'px-2.5 py-1 rounded text-[11px] font-mono font-semibold bg-[#DEFBE6] text-[#0E6027] border border-[#A7F0BA]';
            stgBadge.textContent = 'COMPLETED (DB SYNCED)';
        } else {
            stgBadge.className = 'px-2.5 py-1 rounded text-[11px] font-mono font-semibold bg-[#FCF4D6] text-[#8E6A00] border border-[#F1C21B]';
            stgBadge.textContent = currDbStage + 1 === meta.stage ? 'SIAP EKSEKUSI' : `TAHAP DB: ${currDbStage}`;
        }
    }

    // Scenario Test Buttons for current inspected stage
    const scenWrap = document.getElementById('poc-scenario-controls');
    const scenBtns = document.getElementById('poc-scenario-buttons');
    if (scenWrap && scenBtns) {
        let html = '';
        if (!isOut && meta.stage === 2) {
            html = ` <button type="button" onclick="pocExecuteCurrentStage({ scanner_scenario: 'MATCHED', force_match: true })" class="px-2.5 py-1 rounded bg-[#198038] hover:bg-[#0E6027] text-white text-[11px] font-semibold">Scan Normal (MATCHED)</button> <button type="button" onclick="pocExecuteCurrentStage({ scanner_scenario: 'MISMATCH', anom: true })" class="px-2.5 py-1 rounded bg-[#DA1E28] hover:bg-[#A2191F] text-white text-[11px] font-semibold">Uji Deviasi (+9.5% MISMATCH)</button>`;
        } else if (!isOut && meta.stage === 3 && rfidUp === 'MISMATCH') {
            html = `<button type="button" onclick="pocExecuteCurrentStage({ allow_hold_yard: true })" class="px-2.5 py-1 rounded bg-[#B28600] hover:bg-[#8E6A00] text-white text-[11px] font-semibold">Tempatkan di Blok B Karantina</button>`;
        } else if (!isOut && meta.stage === 4) {
            html = ` <button type="button" onclick="pocExecuteCurrentStage({ ceisa_status: 'SPPB_HIJAU', unlockAfter: true })" class="px-2.5 py-1 rounded bg-[#198038] hover:bg-[#0E6027] text-white text-[11px] font-semibold">SPPB Hijau &amp; Buka E-Seal</button> <button type="button" onclick="pocExecuteCurrentStage({ ceisa_status: 'JALUR_MERAH' })" class="px-2.5 py-1 rounded bg-[#DA1E28] hover:bg-[#A2191F] text-white text-[11px] font-semibold">Uji Jalur Merah</button> <button type="button" onclick="pocExecuteCurrentStage({ ceisa_status: 'API_ERROR' })" class="px-2.5 py-1 rounded bg-[#1B4D63] hover:bg-[#143B4D] text-white text-[11px] font-semibold">Uji CEISA 503</button>`;
        } else if (isOut && meta.stage === 2) {
            html = ` <button type="button" onclick="pocExecuteCurrentStage({ is_anomaly: false })" class="px-2.5 py-1 rounded bg-[#198038] hover:bg-[#0E6027] text-white text-[11px] font-semibold">Masuk Blok C Normal</button> <button type="button" onclick="pocExecuteCurrentStage({ is_anomaly: true, npe_status: 'HOLD_MERAH' })" class="px-2.5 py-1 rounded bg-[#DA1E28] hover:bg-[#A2191F] text-white text-[11px] font-semibold">Uji Hold Karantina Blok B</button>`;
        } else if (isOut && meta.stage === 4) {
            html = ` <button type="button" onclick="pocExecuteCurrentStage({ seal_action: true, is_tampered: false, is_anomaly: false })" class="px-2.5 py-1 rounded bg-[#198038] hover:bg-[#0E6027] text-white text-[11px] font-semibold">Kunci E-Seal JT701</button> <button type="button" onclick="pocExecuteCurrentStage({ is_tampered: true })" class="px-2.5 py-1 rounded bg-[#DA1E28] hover:bg-[#A2191F] text-white text-[11px] font-semibold">Uji Sabotase Tamper</button>`;
        }
        scenBtns.innerHTML = html;
        scenWrap.classList.toggle('hidden', !html);
    }

    // Jump buttons 1..5
    for (let k = 1; k <= 5; k++) {
        const jb = document.getElementById('poc-jump-' + k);
        if (!jb) continue;
        if (k === inspected) jb.className = 'w-7 h-7 rounded font-mono text-xs font-semibold bg-[#1B4D63] text-white border border-[#1B4D63]';
        else if (currDbStage >= k) jb.className = 'w-7 h-7 rounded font-mono text-xs font-semibold bg-[#DEFBE6] text-[#0E6027] border border-[#A7F0BA]';
        else jb.className = 'w-7 h-7 rounded font-mono text-xs font-semibold bg-[#FBF9F5] text-[#544D44] border border-[#C6C6C6]';
    }

    // Container Anatomy / Barcode Card
    if (item) {
        setTxt('poc-label-container', `${item.container_no} · ${item.vessel_name || '-'}`);
        setTxt('poc-label-doc', isOut
            ? `${item.npe_number && item.npe_number !== '-' ? item.npe_number : item.peb_number} · ${Number(item.declared_weight_kg).toLocaleString('id-ID')} KG` : `${item.bc_document} · ${Number(item.declared_weight_kg).toLocaleString('id-ID')} KG`);
        setTxt('poc-label-company', isOut ? item.exporter : item.importer);
        setTxt('poc-label-telemetry', `${item.eseal_id} (${item.eseal_status}) · ${item.yard_slot || '-'}`);
        setTxt('poc-barcode-caption', `(00) ${item.container_no}  ·  SEAL ${item.eseal_id}`);
        renderPocBarcode(item.container_no + item.eseal_id);
    } else {
        setTxt('poc-label-container', '-');
        setTxt('poc-label-doc', '-');
        setTxt('poc-label-company', '-');
        setTxt('poc-label-telemetry', '-');
        setTxt('poc-barcode-caption', '(00) BELUM ADA DATA KONTAINER');
        renderPocBarcode('EMPTY');
    }

    // Right JSON Inspector & Filtered Audit Log
    renderPocJsonInspector();

    const auditList = document.getElementById('poc-audit-list');
    const auditCnt = document.getElementById('poc-audit-count');
    const allAudits = (window.INITIAL_DB_DATA && window.INITIAL_DB_DATA.auditTrail) || [];
    const relAudits = item
        ? allAudits.filter(a => (a.container_no === item.container_no) || String(a.detail || '').includes(item.container_no))
        : [];
    if (auditCnt) auditCnt.textContent = `${relAudits.length} Record`;
    if (auditList) {
        if (!relAudits.length) {
            auditList.innerHTML = `<div class="p-4 text-center text-xs text-[#756C5F]">Belum ada record REST API untuk kontainer ${item ? item.container_no : '-'} di tabel audit_trail.</div>`;
        } else {
            auditList.innerHTML = relAudits.slice(0, 15).map(a => {
                const sev = String(a.severity || 'INFO').toUpperCase();
                const isBad = sev === 'CRITICAL' || sev === 'HIGH';
                const pillCls = isBad
                    ? 'bg-[#FFF1F1] text-[#A2191F] border-[#FFB3B8]' : (sev === 'WARNING' || sev === 'WARN' ? 'bg-[#FCF4D6] text-[#8E6A00] border-[#F1C21B]' : 'bg-[#DEFBE6] text-[#0E6027] border-[#A7F0BA]');
                const pillTxt = isBad ? 'ALERT' : 'HTTP 200';
                return ` <div class="p-3 rounded bg-[#F4EFE6] border border-[#DDD5C5] space-y-1"> <div class="flex items-center justify-between gap-2"> <span class="font-mono text-[11px] font-semibold text-[#1B4D63] truncate">${a.action || 'API_EVENT'}</span> <span class="px-2 py-0.5 rounded font-mono text-[11px] font-semibold border ${pillCls} shrink-0">${pillTxt}</span> </div> <p class="text-[11px] text-[#393939] leading-snug">${a.detail || '-'}</p> <div class="flex items-center justify-between text-[11px] font-mono text-[#756C5F] pt-0.5"> <span>${a.actor || 'SYSTEM'}</span> <span>${a.ts || '-'}</span> </div> </div> `;
            }).join('');
        }
    }

    if (typeof pocRenderFocusedExchanges === 'function') {
        pocRenderFocusedExchanges();
    }
}

async function pocExecuteCurrentStage(extraOpts = {}) {
    if (window._pocState.busy) return;
    const flow = window._pocState.mode;
    const item = pocGetActiveItem();
    if (!item) {
        if (typeof window.plbNotify === 'function') window.plbNotify('Belum ada kontainer di database. Tambahkan kontainer melalui Registrasi Kargo terlebih dahulu.', 'warn');
        return;
    }

    const stg = window._pocState.inspectedStage;
    const cNo = item.container_no;
    const btn = document.getElementById('poc-btn-execute-stage');
    const lbl = document.getElementById('poc-btn-execute-label');
    const prevLbl = lbl ? lbl.textContent : '';

    window._pocState.busy = true;
    if (btn) btn.disabled = true;
    if (lbl) lbl.textContent = 'Mengirim REST API...';

    const t0 = performance.now();
    try {
        let endpoint = flow === 'OUTBOUND' ? 'api.php?action=advance_outbound_stage' : 'api.php?action=advance_inbound_stage';
        let body = { container_no: cNo, stage: stg };

        if (flow === 'OUTBOUND') {
            if (stg === 2) body.is_anomaly = Boolean(extraOpts.is_anomaly);
            if (extraOpts.npe_status) body.npe_status = extraOpts.npe_status;
            if (stg === 3) body.is_anomaly = false;
            if (stg === 4) {
                if (extraOpts.is_tampered) {
                    body.is_tampered = true;
                } else {
                    body.seal_action = true;
                    body.is_tampered = false;
                    body.is_anomaly = false;
                }
            }
            if (stg === 5) body.vessel_slot = extraOpts.vessel_slot || (((window.INITIAL_DB_DATA && window.INITIAL_DB_DATA.vesselSlots) || []).find(v => v.slot_status === 'EMPTY')?.slot_code || 'BAY1-S1');
        } else {
            const decl = Number(item.declared_weight_kg || 18000);
            if (stg === 2) {
                body.scanner_scenario = extraOpts.scanner_scenario || 'AUTO';
                if (extraOpts.anom) body.actual_weight_kg = Math.round(decl * 1.095);
                else if (extraOpts.force_match) { body.force_match = true; body.actual_weight_kg = decl; }
            }
            if (stg === 3 && (extraOpts.allow_hold_yard || item.rfid_status === 'MISMATCH')) {
                body.allow_hold_yard = true;
            }
            if (stg === 4) {
                body.ceisa_status = extraOpts.ceisa_status || 'SPPB_HIJAU';
            }
        }

        const envelope = typeof window.plbWrapSecuredPayload === 'function' ? window.plbWrapSecuredPayload(body) : body;
        const resp = await fetch(endpoint, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(envelope)
        });
        const json = await resp.json();
        const dtMs = Math.round(performance.now() - t0);

        // If Inbound Stage 4 SPPB_HIJAU succeeds and unlock requested, execute 4B toggle_eseal_lock
        let finalJson = json;
        let combinedReq = envelope;
        let combinedEp = endpoint;
        if (flow === 'INBOUND' && stg === 4 && json.success && (extraOpts.unlockAfter !== false) && (body.ceisa_status === 'SPPB_HIJAU')) {
            const lockBody = { container_no: cNo, eseal_status: 'UNLOCKED', flow_type: 'INBOUND', authorized_by: 'POC_API_BEA_CUKAI' };
            const lockEnvelope = typeof window.plbWrapSecuredPayload === 'function' ? window.plbWrapSecuredPayload(lockBody) : lockBody;
            const r2 = await fetch('api.php?action=toggle_eseal_lock', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(lockEnvelope)
            });
            finalJson = await r2.json();
            combinedReq = { step_4a: envelope, step_4b: lockEnvelope };
            combinedEp = 'api.php?action=advance_inbound_stage -> toggle_eseal_lock';
        }

        const key = `${flow}:${cNo}:${stg}`;
        const sanitizedRes = Object.assign({}, finalJson);
        if (sanitizedRes.data) {
            sanitizedRes.data = { summary: sanitizedRes.data.summary, updated_container: cNo };
        }
        window._pocState.lastRequests[key] = {
            endpoint: combinedEp,
            req: combinedReq,
            res: sanitizedRes,
            http: (!finalJson.success || finalJson.error) ? (resp.status >= 400 ? resp.status : (finalJson.error === 'CEISA_API_ERROR' ? 503 : 422)) : 200,
            latencyMs: dtMs
        };

        if (finalJson.data && window.app && typeof app.onDatabaseUpdated === 'function') {
            app.onDatabaseUpdated(finalJson.data);
        }
        if (!finalJson.success && finalJson.message) {
            if (typeof window.plbNotify === 'function') window.plbNotify(finalJson.message, 'warn');
        } else if (finalJson.error === 'CEISA_API_ERROR') {
            if (typeof window.plbNotify === 'function') window.plbNotify(finalJson.message || 'CEISA Simulator HTTP 503', 'error');
        }
        window._pocState.jsonTab = 'res';
        renderPocPage();
    } catch (e) {
        console.error(e);
    } finally {
        window._pocState.busy = false;
        if (btn) btn.disabled = false;
        if (lbl) lbl.textContent = prevLbl || 'Kirim Signed Payload & Selesaikan Tahap';
    }
}

async function pocTestTamperedPayload() {
    if (window._pocState.busy) return;
    const flow = window._pocState.mode;
    const item = pocGetActiveItem();
    if (!item) return;

    const stg = window._pocState.inspectedStage;
    const cNo = item.container_no;
    const endpoint = flow === 'OUTBOUND' ? 'api.php?action=advance_outbound_stage' : 'api.php?action=advance_inbound_stage';
    const body = { container_no: cNo, stage: stg, declared_weight_kg: Number(item.declared_weight_kg || 18000) };
    const signedEnvelope = typeof window.plbWrapSecuredPayload === 'function' ? window.plbWrapSecuredPayload(body) : { header: {}, payload: body };

    // Simulate MiTM / DevTools payload tampering AFTER HMAC signature was computed
    signedEnvelope.payload.declared_weight_kg = 999999;
    signedEnvelope.payload.tamper_note = 'ILLEGAL_MODIFICATION_WITHOUT_RESIGN';

    window._pocState.busy = true;
    try {
        const resp = await fetch(endpoint, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(signedEnvelope)
        });
        const json = await resp.json();
        const sanitizedRes = Object.assign({}, json);
        if (sanitizedRes.data) sanitizedRes.data = { summary: sanitizedRes.data.summary, updated_container: cNo };
        const key = `${flow}:${cNo}:${stg}`;
        window._pocState.lastRequests[key] = {
            endpoint,
            req: signedEnvelope,
            res: sanitizedRes,
            http: resp.status || 403,
            latencyMs: 0
        };
        if (json.data && window.app) app.onDatabaseUpdated(json.data);
        window._pocState.jsonTab = 'res';
        renderPocPage();
    } catch (e) {
        console.error(e);
    } finally {
        window._pocState.busy = false;
    }
}

async function pocResetActiveContainer() {
    const flow = window._pocState.mode;
    const item = pocGetActiveItem();
    if (!item) return;
    try {
        let res;
        if (flow === 'INBOUND') {
            res = await fetch('api.php?action=reset_inbound_container', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ container_no: item.container_no })
            }).then(r => r.json());
        } else {
            res = await fetch('api.php?action=create_outbound', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    container_no: item.container_no,
                    carrier: item.carrier || item.carrier_line,
                    exporter: item.exporter,
                    commodity: item.commodity,
                    hs_code: item.hs_code,
                    destination_port: item.destination_port,
                    peb_number: item.peb_number,
                    vessel_name: item.vessel_name,
                    declared_weight_kg: item.declared_weight_kg,
                    actual_weight_kg: item.actual_weight_kg,
                    eseal_id: item.eseal_id,
                    tms_truck: item.tms_truck_plate || item.tms_truck
                })
            }).then(r => r.json());
        }
        if (res && res.data && window.app) {
            app.onDatabaseUpdated(res.data);
        }
        window._pocState.inspectedStage = 1;
        window._pocState.jsonTab = 'req';
        renderPocPage();
    } catch (e) {
        console.error(e);
    }
}

function pocCopyJsonPayload() {
    const txt = document.getElementById('poc-json-viewer')?.textContent || '';
    const done = () => {
        const b = document.getElementById('poc-btn-copy-json');
        if (!b) return;
        const orig = b.innerHTML;
        b.innerHTML = '<i class="fa-solid fa-check text-[#1F6B48] text-[11px]"></i><span>Tersalin!</span>';
        setTimeout(() => { b.innerHTML = orig; }, 1200);
    };
    if (navigator.clipboard && typeof navigator.clipboard.writeText === 'function') {
        navigator.clipboard.writeText(txt).then(done).catch(() => {});
    } else {
        const ta = document.createElement('textarea');
        ta.value = txt;
        ta.style.position = 'fixed';
        ta.style.opacity = '0';
        document.body.appendChild(ta);
        ta.select();
        try { document.execCommand('copy'); done(); } catch (e) {}
        document.body.removeChild(ta);
    }
}

// =========================================================================
// POIN 4: FOCUSED INTER-SYSTEM JSON EXCHANGE ENGINE (WMS -> TMS & ERP -> CEISA)
// =========================================================================
function pocSwitchChannel(ch) {
    window._pocState.activeChannel = ch || 'WMS_TMS';
    const tabs = [
        ['WMS_TMS', 'poc-chtab-wms-tms', 'poc-panel-wms-tms'],
        ['ERP_CEISA', 'poc-chtab-erp-ceisa', 'poc-panel-erp-ceisa'],
        ['LEGACY_5STAGE', 'poc-chtab-legacy', 'poc-panel-legacy'],
        ['DLQ', 'poc-chtab-dlq', 'poc-panel-dlq']
    ];
    tabs.forEach(([key, btnId, panelId]) => {
        const b = document.getElementById(btnId);
        const p = document.getElementById(panelId);
        const active = (window._pocState.activeChannel === key);
        if (b) b.className = active
            ? 'px-3.5 py-1.5 rounded text-xs font-semibold bg-[#1B4D63] text-[#FBF9F5] transition inline-flex items-center gap-1.5' : 'px-3.5 py-1.5 rounded text-xs font-medium text-[#544D44] hover:text-[#1F1D1A] hover:bg-[#F4EFE6] transition inline-flex items-center gap-1.5';
        if (p) p.classList.toggle('hidden', !active);
    });
    pocRenderFocusedExchanges();
    if (typeof window.pocRenderDlqPanel === 'function') window.pocRenderDlqPanel();
}

function pocGetAllMasterContainers() {
    const db = window.INITIAL_DB_DATA || {};
    const list = [];
    const inb = db.inboundManifest || [];
    const out = db.outboundExports || [];
    const master = db.containers || [];
    const slots = db.yardSlots || [];
    const billings = db.erpBilling || [];

    inb.forEach(i => {
        const mc = master.find(m => m.container_no === i.container_no) || {};
        const sl = slots.find(s => s.container_no === i.container_no) || null;
        const inv = billings.find(b => b.container_no === i.container_no) || null;
        list.push({
            container_no: i.container_no,
            flow_type: 'INBOUND',
            owner_company: i.importer || mc.owner_company || '-',
            npwp: i.npwp || '01.345.678.9-054.000',
            commodity: i.commodity || mc.commodity || '-',
            hs_code: i.hs_code || '-',
            doc_type: 'BC_23_PLB',
            doc_number: i.bc_document || '-',
            usd_value: Number(i.cif_usd || 95000),
            declared_weight_kg: Number(i.declared_weight_kg || 18500),
            actual_weight_kg: Number(i.actual_weight_kg || i.declared_weight_kg || 18500),
            eseal_id: i.eseal_id || mc.eseal_id || '-',
            eseal_status: i.eseal_status || mc.eseal_status || 'LOCKED',
            customs_status: i.ceisa_status || 'PENDING',
            yard_slot: (sl && sl.slot_code) || mc.yard_slot_code || i.yard_slot || '-',
            slot_obj: sl,
            invoice: inv,
            current_stage: Number(i.current_stage || 0)
        });
    });
    out.forEach(o => {
        const mc = master.find(m => m.container_no === o.container_no) || {};
        const sl = slots.find(s => s.container_no === o.container_no) || null;
        const inv = billings.find(b => b.container_no === o.container_no) || null;
        list.push({
            container_no: o.container_no,
            flow_type: 'OUTBOUND',
            owner_company: o.exporter || mc.owner_company || '-',
            npwp: o.npwp || '02.881.442.1-092.000',
            commodity: o.commodity || mc.commodity || '-',
            hs_code: o.hs_code || '-',
            doc_type: 'PEB_BC_30',
            doc_number: o.peb_number || '-',
            usd_value: Number(o.fob_usd || 145000),
            declared_weight_kg: Number(o.declared_weight_kg || 21000),
            actual_weight_kg: Number(o.actual_weight_kg || o.declared_weight_kg || 21000),
            eseal_id: o.eseal_id || mc.eseal_id || '-',
            eseal_status: o.eseal_status || mc.eseal_status || 'UNSEALED',
            customs_status: o.npe_status || 'WAITING_NPE',
            yard_slot: (sl && sl.slot_code) || mc.yard_slot_code || o.yard_slot || '-',
            slot_obj: sl,
            invoice: inv,
            current_stage: Number(o.current_stage || 0)
        });
    });
    return list;
}

function pocRenderFocusedExchanges() {
    const db = window.INITIAL_DB_DATA || {};
    const allCnt = pocGetAllMasterContainers();
    const trucks = db.tmsTrucks || [];
    const vSlots = db.vesselSlots || [];
    const logs = db.interSystemLogs || [];

    const ctr = document.getElementById('poc-global-counter');
    if (ctr) ctr.textContent = `${allCnt.length} Kontainer · ${logs.length} Event Lintas Sistem`;

    const emptyBar = document.getElementById('poc-empty-helper');
    if (emptyBar) emptyBar.classList.toggle('hidden', allCnt.length > 0);

    // Populate Container Selects for Kanal 1 & Kanal 2 (preserving active selection)
    ['ex-wt-container', 'ex-ec-container'].forEach(selId => {
        const sel = document.getElementById(selId);
        if (!sel) return;
        const prev = sel.value;
        if (!allCnt.length) {
            sel.innerHTML = `<option value="">-- Yard Kosong (Klik + Kontainer Uji di Atas) --</option>`;
        } else {
            sel.innerHTML = allCnt.map(c => `<option value="${c.container_no}">${c.container_no} [${c.flow_type}] • Lot: ${c.yard_slot} • ${c.customs_status}</option>` ).join('');
            if (prev && allCnt.some(c => c.container_no === prev)) {
                sel.value = prev;
            }
        }
    });

    // Populate TMS Trucks Select
    const trkSel = document.getElementById('ex-wt-truck');
    if (trkSel) {
        const prevT = trkSel.value || 'AUTO';
        trkSel.innerHTML = `<option value="AUTO">AUTO — Pilih Otomatis Sesuai Kategori</option>` + trucks.map(t => `<option value="${t.truck_id}">${t.truck_id} (${t.plate_no}) · ${t.truck_category} [${t.status}]</option>` ).join('');
        if (prevT === 'AUTO' || trucks.some(t => t.truck_id === prevT)) trkSel.value = prevT;
    }

    // Populate Vessel Slots Select
    const vsSel = document.getElementById('ex-wt-vslot');
    if (vsSel && vSlots.length) {
        const prevV = vsSel.value;
        vsSel.innerHTML = vSlots.map(v => {
            const occ = v.container_no && v.slot_status !== 'EMPTY';
            return `<option value="${v.slot_code}">${v.slot_code} ${occ ? '(TERISI: ' + v.container_no + ')' : '(KOSONG)'}</option>`;
        }).join('');
        if (prevV && vSlots.some(v => v.slot_code === prevV)) vsSel.value = prevV;
    }

    // Initialize weight input on Kanal 2 if empty
    const ecW = document.getElementById('ex-ec-weight');
    const ecC = allCnt.find(c => c.container_no === document.getElementById('ex-ec-container')?.value) || allCnt[0];
    if (ecW && ecC && (!ecW.value || ecW.dataset.lastCn !== ecC.container_no)) {
        ecW.value = String(ecC.actual_weight_kg || ecC.declared_weight_kg || 19000);
        ecW.dataset.lastCn = ecC.container_no;
    }

    pocRefreshWmsTmsPreview();
    pocRefreshErpCeisaPreview();
    pocRenderInterStream();
}

function pocOnErpContainerChanged() {
    const allCnt = pocGetAllMasterContainers();
    const selVal = document.getElementById('ex-ec-container')?.value;
    const c = allCnt.find(x => x.container_no === selVal);
    const ecW = document.getElementById('ex-ec-weight');
    if (ecW && c) {
        ecW.value = String(c.actual_weight_kg || c.declared_weight_kg || 19000);
        ecW.dataset.lastCn = c.container_no;
    }
    pocRefreshErpCeisaPreview();
}

function pocBuildWmsTmsPayloadObj(overrideOpts = {}) {
    const allCnt = pocGetAllMasterContainers();
    const selCn = document.getElementById('ex-wt-container')?.value;
    const c = allCnt.find(x => x.container_no === selCn) || allCnt[0] || null;
    const opSel = document.getElementById('ex-wt-op');
    let opType = overrideOpts.operation_type || (opSel ? opSel.value : 'INBOUND_DISCHARGE_TO_YARD');
    const reqCategory = (opType === 'INBOUND_DISCHARGE_TO_YARD' || opType === 'OUTBOUND_YARD_TO_VESSEL_STS') ? 'INTERNAL_YARD' : 'EXTERNAL_TMS';
    const trkVal = overrideOpts.requested_truck_id !== undefined ? overrideOpts.requested_truck_id : (document.getElementById('ex-wt-truck')?.value || 'AUTO');
    const vSlot = document.getElementById('ex-wt-vslot')?.value || 'BAY1-S1';
    const completeNow = overrideOpts.complete_trip_now !== undefined ? overrideOpts.complete_trip_now : Boolean(document.getElementById('ex-wt-complete')?.checked);

    const sl = c ? c.slot_obj : null;
    const slotCode = (sl && sl.slot_code) || (c && c.yard_slot && c.yard_slot !== '-' ? c.yard_slot : (opType.startsWith('OUTBOUND') ? 'C1-1' : 'A1-1'));
    const pickup = (opType === 'INBOUND_DISCHARGE_TO_YARD') ? 'DERMAGA_STS_01' : (opType === 'OUTBOUND_GATE_IN_TO_YARD' ? 'GATE_IN_SCANNER' : ('YARD_' + slotCode));
    const dropoff = (opType === 'INBOUND_YARD_TO_GATE_OUT') ? 'GATE_OUT_CUSTOMER' : (opType === 'OUTBOUND_YARD_TO_VESSEL_STS' ? ('DERMAGA_STS_02_' + vSlot) : ('YARD_' + slotCode));

    return {
        container_no: c ? c.container_no : 'BELUM_ADA_KONTAINER',
        flow_type: c ? c.flow_type : 'INBOUND',
        operation_type: opType,
        complete_trip_now: completeNow,
        container_info: {
            container_no: c ? c.container_no : '-',
            owner_company: c ? c.owner_company : '-',
            commodity: c ? c.commodity : '-',
            gross_weight_kg: c ? c.actual_weight_kg : 0,
            size_teu: '40FT',
            eseal_id: c ? c.eseal_id : '-',
            eseal_status: c ? c.eseal_status : '-' },
        wms_slot: {
            slot_code: slotCode,
            block: sl ? sl.block_name : slotCode.charAt(0),
            rtg_code: sl ? sl.rtg_code : 'RTG-01',
            bay_no: sl ? Number(sl.bay_no) : 1,
            row_no: sl ? Number(sl.row_no) : 1,
            tier_no: sl ? Number(sl.tier_no) : 1,
            world_x: sl ? Number(sl.world_x) : -46.8,
            world_y: sl ? Number(sl.world_y) : 1.54,
            world_z: sl ? Number(sl.world_z) : -14.0,
            vessel_slot_code: opType === 'OUTBOUND_YARD_TO_VESSEL_STS' ? vSlot : null
        },
        tms_request: {
            required_category: reqCategory,
            requested_truck_id: trkVal,
            pickup_point: pickup,
            dropoff_point: dropoff
        }
    };
}

function pocRefreshWmsTmsPreview() {
    const pre = document.getElementById('ex-wt-req-pre');
    if (!pre) return;
    const payload = pocBuildWmsTmsPayloadObj();
    const env = typeof window.plbWrapSecuredPayload === 'function' ? window.plbWrapSecuredPayload(payload, { channel: 'WMS_TO_TMS', source_system: 'WMS', target_system: 'TMS', timestamp: new Date().toISOString(), nonce: 'NONCE-PREVIEW-LIVE' })
        : payload;
    if (typeof window.plbHighlightJson === 'function') {
        window.plbHighlightJson(pre, env);
    } else {
        pre.textContent = JSON.stringify(env, null, 2);
    }
}

function pocBuildErpCeisaPayloadObj(overrideOpts = {}) {
    const allCnt = pocGetAllMasterContainers();
    const selCn = document.getElementById('ex-ec-container')?.value;
    const c = allCnt.find(x => x.container_no === selCn) || allCnt[0] || null;
    const mode = overrideOpts.decision_mode || (document.getElementById('ex-ec-mode')?.value || 'AUTO_RISK');
    const decl = c ? Math.max(1, Number(c.declared_weight_kg || 19000)) : 19000;
    const actIn = overrideOpts.actual_weight_kg !== undefined
        ? Number(overrideOpts.actual_weight_kg)
        : Number(document.getElementById('ex-ec-weight')?.value || (c ? c.actual_weight_kg : 19000));
    const diffPct = Number((((actIn - decl) / decl) * 100).toFixed(2));
    const inv = c ? c.invoice : null;

    // Update live weight diff pill (Carbon Light)
    const badge = document.getElementById('ex-ec-diff-badge');
    if (badge) {
        const isOver = Math.abs(diffPct) > 5.0;
        badge.className = isOver
            ? 'px-2.5 py-2 rounded bg-[#FFF1F1] text-[#A2191F] border border-[#FFB3B8] font-mono text-[11px] font-semibold' : 'px-2.5 py-2 rounded bg-[#DEFBE6] text-[#0E6027] border border-[#A7F0BA] font-mono text-[11px] font-semibold';
        badge.textContent = `${diffPct >= 0 ? '+' : ''}${diffPct.toFixed(2)}% (${isOver ? '>5% MERAH' : 'AMAN'})`;
    }

    return {
        container_no: c ? c.container_no : 'BELUM_ADA_KONTAINER',
        flow_type: c ? c.flow_type : 'INBOUND',
        decision_mode: mode,
        document: {
            doc_type: c ? c.doc_type : 'BC_23_PLB',
            doc_number: c ? c.doc_number : '-',
            invoice_no: inv ? inv.invoice_no : 'AUTO_GENERATE',
            company_name: c ? c.owner_company : '-',
            npwp: c ? c.npwp : '-',
            hs_code: c ? c.hs_code : '-',
            commodity: c ? c.commodity : '-' },
        valuation_and_tax: {
            customs_value_usd: c ? c.usd_value : 0,
            exchange_rate_idr: 16000,
            customs_pnbp_idr: inv ? Number(inv.customs_pnbp_idr || 500000) : 500000,
            deferred_tax_idr: inv ? Number(inv.deferred_tax_idr || 0) : (c && c.flow_type === 'INBOUND' ? Math.round(c.usd_value * 16000 * 0.185) : 0),
            plb_facility: (c && c.flow_type === 'OUTBOUND') ? 'EKSPOR_PEB_BC30' : 'PENANGGUHAN_BM_PDRI_BC23',
            erp_cash_total_idr: inv ? Number(inv.total_idr || 0) : 0,
            erp_payment_status: inv ? inv.payment_status : 'UNPAID' },
        weight_and_eseal: {
            declared_weight_kg: decl,
            actual_weight_kg: actIn,
            weight_diff_pct: diffPct,
            eseal_id: c ? c.eseal_id : '-',
            eseal_status: c ? c.eseal_status : '-' }
    };
}

function pocRefreshErpCeisaPreview() {
    const pre = document.getElementById('ex-ec-req-pre');
    if (!pre) return;
    const payload = pocBuildErpCeisaPayloadObj();
    const env = typeof window.plbWrapSecuredPayload === 'function' ? window.plbWrapSecuredPayload(payload, { channel: 'ERP_TO_CEISA', source_system: 'ERP', target_system: 'CEISA', timestamp: new Date().toISOString(), nonce: 'NONCE-PREVIEW-LIVE' })
        : payload;
    if (typeof window.plbHighlightJson === 'function') {
        window.plbHighlightJson(pre, env);
    } else {
        pre.textContent = JSON.stringify(env, null, 2);
    }
}

function pocRenderCascadeHops(containerElId, hops) {
    const box = document.getElementById(containerElId);
    if (!box) return;
    if (!Array.isArray(hops) || !hops.length) {
        box.classList.add('hidden');
        box.innerHTML = '';
        return;
    }
    box.classList.remove('hidden');
    box.innerHTML = hops.map(h => {
        const st = Number(h.status || 200);
        const cls = st >= 400
            ? 'bg-[#FFF1F1] border-[#FFB3B8] text-[#A2191F]' : 'bg-[#DEFBE6] border-[#A7F0BA] text-[#0E6027]';
        const badgeCls = st >= 400
            ? 'bg-[#FBF9F5] text-[#A2191F] border border-[#FFB3B8]' : 'bg-[#FBF9F5] text-[#0E6027] border border-[#A7F0BA]';
        return ` <div class="p-2.5 rounded border ${cls} text-[11px] flex items-start justify-between gap-2"> <div> <span class="font-mono font-bold">HOP ${h.hop}: ${h.route}</span> <span class="font-mono text-[11px] opacity-80 ml-1.5">[${h.event}]</span> <div class="text-[#1F1D1A] mt-0.5 leading-snug">${h.detail}</div> </div> <span class="px-1.5 py-0.5 rounded font-mono text-[11px] font-semibold shrink-0 ${badgeCls}">HTTP ${st}</span> </div> `;
    }).join('');
}

function pocDisplayExchangeResult(prefix, reqEnv, json, httpStatus, latencyMs) {
    const reqPre = document.getElementById(prefix + '-req-pre');
    const resPre = document.getElementById(prefix + '-res-pre');
    const badge = document.getElementById(prefix + '-http-badge');
    const dot = document.getElementById(prefix + '-res-dot');
    if (reqPre && reqEnv) {
        if (typeof window.plbHighlightJson === 'function') window.plbHighlightJson(reqPre, reqEnv);
        else reqPre.textContent = JSON.stringify(reqEnv, null, 2);
    }

    const sanitized = Object.assign({}, json || {});
    if (sanitized.data) {
        sanitized.data = {
            synced_to_ui_and_3d: true,
            summary: sanitized.data.summary
        };
    }
    if (resPre) {
        if (typeof window.plbHighlightJson === 'function') window.plbHighlightJson(resPre, sanitized);
        else resPre.textContent = JSON.stringify(sanitized, null, 2);
    }
    if (badge) {
        const isOk = httpStatus >= 200 && httpStatus < 300;
        badge.className = isOk
            ? 'px-2 py-0.5 rounded bg-[#DEFBE6] text-[#0E6027] border border-[#A7F0BA] font-mono text-[11px] font-semibold' : 'px-2 py-0.5 rounded bg-[#FFF1F1] text-[#A2191F] border border-[#FFB3B8] font-mono text-[11px] font-semibold';
        badge.textContent = `HTTP ${httpStatus} ${isOk ? 'OK' : (sanitized.error || 'REJECTED')} · ${latencyMs}ms`;
    }
    if (dot) {
        dot.className = (httpStatus >= 400) ? 'w-2 h-2 rounded-full bg-[#DA1E28]' : 'w-2 h-2 rounded-full bg-[#198038]';
    }
    pocRenderCascadeHops(prefix + '-cascade', sanitized.cascade_hops || []);
}

async function pocSendWmsToTms(testMode = 'VALID') {
    if (window._pocState.busy) return;
    const allCnt = pocGetAllMasterContainers();
    if (!allCnt.length) {
        if (typeof window.plbNotify === 'function') window.plbNotify('Yard masih kosong (0 kontainer). Klik tombol "+ Kontainer Uji Inbound" atau "+ Kontainer Uji Outbound" terlebih dahulu.', 'warn');
        return;
    }

    const db = window.INITIAL_DB_DATA || {};
    const trucks = db.tmsTrucks || [];
    window._pocState.busy = true;
    const t0 = performance.now();
    try {
        let envelope = null;
        if (testMode === 'REPLAY') {
            // Lock-In #3: If no valid envelope cached yet, auto-prime 1 valid request then immediately replay the exact same nonce!
            if (!window._pocState.lastValidEnvelopes.WMS_TMS) {
                const primePayload = pocBuildWmsTmsPayloadObj({ complete_trip_now: false });
                const primeEnv = window.plbWrapSecuredPayload(primePayload, { channel: 'WMS_TO_TMS', source_system: 'WMS', target_system: 'TMS' });
                const primeResp = await fetch('api.php?action=exchange_wms_to_tms', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(primeEnv)
                });
                const primeJson = await primeResp.json();
                if (primeJson && primeJson.data && window.app && typeof app.onDatabaseUpdated === 'function') {
                    app.onDatabaseUpdated(primeJson.data);
                }
                window._pocState.lastValidEnvelopes.WMS_TMS = primeEnv;
            }
            envelope = JSON.parse(JSON.stringify(window._pocState.lastValidEnvelopes.WMS_TMS));
        } else {
            const override = {};
            if (testMode === 'WRONG_CATEGORY') {
                const currOp = document.getElementById('ex-wt-op')?.value || 'INBOUND_DISCHARGE_TO_YARD';
                const reqCat = (currOp === 'INBOUND_DISCHARGE_TO_YARD' || currOp === 'OUTBOUND_YARD_TO_VESSEL_STS') ? 'INTERNAL_YARD' : 'EXTERNAL_TMS';
                const wrongTrk = trucks.find(t => t.truck_category !== reqCat);
                override.requested_truck_id = wrongTrk ? wrongTrk.truck_id : (reqCat === 'INTERNAL_YARD' ? 'TRK-EXT-01' : 'TRK-INT-01');
                override.complete_trip_now = false;
            }
            const payload = pocBuildWmsTmsPayloadObj(override);
            envelope = window.plbWrapSecuredPayload(payload, { channel: 'WMS_TO_TMS', source_system: 'WMS', target_system: 'TMS' });
            if (testMode === 'TAMPER') {
                envelope.payload.container_info.gross_weight_kg = 999999;
                envelope.payload.tamper_injection = 'MITM_MODIFIED_WITHOUT_RESIGN';
            }
        }

        const resp = await fetch('api.php?action=exchange_wms_to_tms', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(envelope)
        });
        const json = await resp.json();
        const dtMs = Math.round(performance.now() - t0);

        // Lock-In #2: ALWAYS sync DB state (even on 422/403/402) so UI, ERP Billing, Logs & 3D stay 100% consistent!
        if (json && json.data && window.app && typeof app.onDatabaseUpdated === 'function') {
            app.onDatabaseUpdated(json.data);
        }
        if (testMode === 'VALID' && resp.status < 400) {
            window._pocState.lastValidEnvelopes.WMS_TMS = envelope;
        }
        pocDisplayExchangeResult('ex-wt', envelope, json, resp.status || (json.http_status || 200), dtMs);
    } catch (e) {
        console.error(e);
    } finally {
        window._pocState.busy = false;
    }
}

async function pocSendErpToCeisa(testMode = 'VALID') {
    if (window._pocState.busy) return;
    const allCnt = pocGetAllMasterContainers();
    if (!allCnt.length) {
        if (typeof window.plbNotify === 'function') window.plbNotify('Yard masih kosong (0 kontainer). Klik tombol "+ Kontainer Uji Inbound" atau "+ Kontainer Uji Outbound" terlebih dahulu.', 'warn');
        return;
    }

    window._pocState.busy = true;
    const t0 = performance.now();
    try {
        let envelope = null;
        if (testMode === 'REPLAY') {
            // Lock-In #3: Auto-prime 1 valid request if none cached yet, then replay exact same nonce!
            if (!window._pocState.lastValidEnvelopes.ERP_CEISA) {
                const primePayload = pocBuildErpCeisaPayloadObj({ decision_mode: 'AUTO_RISK' });
                const primeEnv = window.plbWrapSecuredPayload(primePayload, { channel: 'ERP_TO_CEISA', source_system: 'ERP', target_system: 'CEISA' });
                const primeResp = await fetch('api.php?action=exchange_erp_to_ceisa', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(primeEnv)
                });
                const primeJson = await primeResp.json();
                if (primeJson && primeJson.data && window.app && typeof app.onDatabaseUpdated === 'function') {
                    app.onDatabaseUpdated(primeJson.data);
                }
                window._pocState.lastValidEnvelopes.ERP_CEISA = primeEnv;
            }
            envelope = JSON.parse(JSON.stringify(window._pocState.lastValidEnvelopes.ERP_CEISA));
        } else {
            const override = {};
            if (testMode === 'RED_LANE') {
                const selCn = document.getElementById('ex-ec-container')?.value;
                const c = allCnt.find(x => x.container_no === selCn) || allCnt[0];
                const decl = Math.max(1, Number((c && c.declared_weight_kg) || 19000));
                const overW = Math.round(decl * 1.095);
                const wInput = document.getElementById('ex-ec-weight');
                if (wInput) wInput.value = String(overW);
                override.decision_mode = 'AUTO_RISK';
                override.actual_weight_kg = overW;
            }
            const payload = pocBuildErpCeisaPayloadObj(override);
            envelope = window.plbWrapSecuredPayload(payload, { channel: 'ERP_TO_CEISA', source_system: 'ERP', target_system: 'CEISA' });
            if (testMode === 'TAMPER') {
                envelope.payload.valuation_and_tax.customs_value_usd = 1;
                envelope.payload.tamper_injection = 'ILLEGAL_CIF_UNDERINVOICING_NO_RESIGN';
            }
        }

        const resp = await fetch('api.php?action=exchange_erp_to_ceisa', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(envelope)
        });
        const json = await resp.json();
        const dtMs = Math.round(performance.now() - t0);

        // Lock-In #2: ALWAYS sync DB state even on HTTP 422 (Jalur Merah surcharge + Blok A->B relocation) or 403/503!
        if (json && json.data && window.app && typeof app.onDatabaseUpdated === 'function') {
            app.onDatabaseUpdated(json.data);
        }
        if (testMode === 'VALID' && resp.status < 500 && resp.status !== 403) {
            window._pocState.lastValidEnvelopes.ERP_CEISA = envelope;
        }
        pocDisplayExchangeResult('ex-ec', envelope, json, resp.status || (json.http_status || 200), dtMs);
    } catch (e) {
        console.error(e);
    } finally {
        window._pocState.busy = false;
    }
}

async function pocQuickCreateSample(flowType) {
    if (window._pocState.busy) return;
    window._pocState.busy = true;
    try {
        if (flowType === 'OUTBOUND') {
            const cNo = 'TGHU-400102-2';
            const r1 = await fetch('api.php?action=create_outbound', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    container_no: cNo,
                    carrier: 'EVERGREEN',
                    exporter: 'PT Nusantara Ekspor Prima',
                    commodity: 'Kopi Arabika & Rempah Ekspor',
                    hs_code: '0901.11.10',
                    destination_port: 'Rotterdam (NLRTM)',
                    fob_usd: 112000,
                    declared_weight_kg: 21000,
                    actual_weight_kg: 21050,
                    vessel_name: 'MV Meratus Nusantara' })
            }).then(r => r.json());
            const r2 = await fetch('api.php?action=advance_outbound_stage', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ container_no: cNo, stage: 2, slot_mode: 'MANUAL', requested_slot: 'C1-1' })
            }).then(r => r.json());
            const finalData = (r2 && r2.data) || (r1 && r1.data);
            if (finalData && window.app && typeof app.onDatabaseUpdated === 'function') {
                app.onDatabaseUpdated(finalData);
            }
            const opSel = document.getElementById('ex-wt-op');
            if (opSel) opSel.value = 'OUTBOUND_GATE_IN_TO_YARD';
        } else {
            const r1 = await fetch('api.php?action=create_inbound', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    container_no: 'MSKU-400101-1',
                    vessel_name: 'MV Sinar Nusantara',
                    importer: 'PT Nusantara Logistik Tbk',
                    commodity: 'Komponen Server Industrial',
                    hs_code: '8471.30.20',
                    cif_usd: 100000,
                    declared_weight_kg: 19000,
                    actual_weight_kg: 19050,
                    preferred_slot_code: 'A1-1',
                    place_in_yard_now: true
                })
            }).then(r => r.json());
            if (r1 && r1.data && window.app && typeof app.onDatabaseUpdated === 'function') {
                app.onDatabaseUpdated(r1.data);
            }
            const opSel = document.getElementById('ex-wt-op');
            if (opSel) opSel.value = 'INBOUND_DISCHARGE_TO_YARD';
        }
        pocRenderFocusedExchanges();
    } catch (e) {
        console.error(e);
    } finally {
        window._pocState.busy = false;
    }
}

function pocFilterInterStream(key) {
    window._pocState.streamFilter = key || 'ALL';
    ['ALL', 'WMS_TMS', 'ERP_CEISA', 'CEISA_ERP', 'ERP_WMS', 'TMS_ERP'].forEach(k => {
        const b = document.getElementById('poc-stf-' + k);
        if (!b) return;
        b.className = (k === window._pocState.streamFilter)
            ? 'px-2.5 py-1 rounded bg-[#1B4D63] text-[#FBF9F5] font-semibold' : 'px-2.5 py-1 rounded bg-[#F4EFE6] text-[#393939] border border-[#DDD5C5] font-medium';
    });
    pocRenderInterStream();
}

function pocRenderInterStream() {
    const listEl = document.getElementById('poc-inter-stream-list');
    if (!listEl) return;
    const logs = (window.INITIAL_DB_DATA && window.INITIAL_DB_DATA.interSystemLogs) || [];
    const flt = window._pocState.streamFilter || 'ALL';
    const filtered = logs.filter(lg => flt === 'ALL' || `${lg.source_system}_${lg.target_system}` === flt);
    if (!filtered.length) {
        listEl.innerHTML = `<div class="p-6 text-center text-xs text-[#756C5F] border border-dashed border-[#C6C6C6] rounded">Belum ada log pertukaran JSON pada filter ini.</div>`;
        return;
    }
    listEl.innerHTML = filtered.slice(0, 30).map((lg, idx) => {
        const st = Number(lg.http_status || 200);
        const stCls = st >= 400 ? 'bg-[#FFF1F1] text-[#A2191F] border-[#FFB3B8]' : 'bg-[#DEFBE6] text-[#0E6027] border-[#A7F0BA]';
        return ` <div onclick="pocInspectInterLog(${idx})" class="p-3 rounded bg-[#F4EFE6]/70 hover:bg-[#E6F0F4]/60 border border-[#DDD5C5] cursor-pointer transition space-y-1"> <div class="flex items-center justify-between gap-2"> <span class="font-mono text-[11px] font-semibold text-[#1B4D63]">${lg.source_system} → ${lg.target_system} <span class="text-[#544D44] font-normal">· ${lg.event_type}</span></span> <span class="px-1.5 py-0.5 rounded border font-mono text-[11px] font-semibold ${stCls}">HTTP ${st}</span> </div> <p class="text-[11px] text-[#393939] leading-snug">${lg.summary || '-'}</p> <div class="flex items-center justify-between text-[11px] font-mono text-[#756C5F]"> <span>Kontainer: ${lg.container_no || '-'}</span> <span>${lg.event_time || '-'}</span> </div> </div> `;
    }).join('');
    window._pocFilteredInterLogs = filtered.slice(0, 30);
}

function pocInspectInterLog(idx) {
    const arr = window._pocFilteredInterLogs || [];
    const row = arr[idx];
    const pre = document.getElementById('poc-inter-stream-json');
    if (!row || !pre) return;
    let parsed = row.payload_json;
    try { if (typeof parsed === 'string') parsed = JSON.parse(parsed); } catch (e) {}
    const obj = {
        event_time: row.event_time,
        route: `${row.source_system} -> ${row.target_system}`,
        event_type: row.event_type,
        container_no: row.container_no,
        http_status: Number(row.http_status || 200),
        payload: parsed || {}
    };
    if (typeof window.plbHighlightJson === 'function') {
        window.plbHighlightJson(pre, obj);
    } else {
        pre.textContent = JSON.stringify(obj, null, 2);
    }
}

function pocCopyTextFrom(elId, btnEl) {
    const txt = document.getElementById(elId)?.textContent || '';
    const done = () => {
        if (!btnEl) return;
        const orig = btnEl.textContent;
        btnEl.textContent = 'Tersalin!';
        setTimeout(() => { btnEl.textContent = orig; }, 1200);
    };
    if (navigator.clipboard && typeof navigator.clipboard.writeText === 'function') {
        navigator.clipboard.writeText(txt).then(done).catch(() => {});
    } else {
        const ta = document.createElement('textarea');
        ta.value = txt; ta.style.position = 'fixed'; ta.style.opacity = '0';
        document.body.appendChild(ta); ta.select();
        try { document.execCommand('copy'); done(); } catch (e) {}
        document.body.removeChild(ta);
    }
}

function pocToggleSequenceDiagram() {
    const panel = document.getElementById('poc-sequence-panel');
    if (!panel) return;
    const isNowVisible = !panel.classList.toggle('hidden');
    if (isNowVisible && typeof window.plbRenderMermaidDiagrams === 'function') {
        setTimeout(() => window.plbRenderMermaidDiagrams('poc-mermaid-canvas'), 40);
    }
}

window.pocSetNetworkMode = async function (mode) {
    try {
        const res = await fetch('api.php?action=set_network_sim_mode', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ mode })
        });
        const json = await res.json();
        if (json.data && window.app && typeof app.onDatabaseUpdated === 'function') app.onDatabaseUpdated(json.data);
        if (typeof window.plbNotify === 'function') window.plbNotify(json.message || `Mode Jaringan: ${mode}`, mode === 'NORMAL' ? 'success' : 'warn');
        if (typeof window.pocRenderDlqPanel === 'function') window.pocRenderDlqPanel();
    } catch (e) {
        if (typeof window.plbNotify === 'function') window.plbNotify('Gagal mengganti mode jaringan.', 'error');
    }
};

window.pocRunSurgeBcpTest = async function () {
    const db = window.INITIAL_DB_DATA || {};
    let allCnt = pocGetAllMasterContainers();
    if (!allCnt.length) {
        if (typeof window.plbNotify === 'function') window.plbNotify('Tambahkan minimal 1 kontainer uji dulu (klik "+ Kontainer Uji Inbound") untuk simulasi Surge 5-Paket BCP 202.', 'warn');
        return;
    }
    const burstCount = 5;
    const t0 = performance.now();
    try {
        // Ensure OFFLINE_BCP is active so all 5 burst packets are buffered atomically via Store-and-Forward (HTTP 202)
        const prevMode = String(db.networkSimMode || 'NORMAL').toUpperCase();
        if (prevMode === 'NORMAL') {
            await fetch('api.php?action=set_network_sim_mode', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ mode: 'OFFLINE_BCP' })
            });
        }
        const requests = [];
        for (let i = 1; i <= burstCount; i++) {
            const target = allCnt[(i - 1) % allCnt.length];
            const payload = {
                container_no: target.container_no,
                surge_test: true,
                surge_seq: i,
                surge_batch_size: burstCount,
                decision_mode: 'AUTO_RISK',
                weight_and_eseal: { actual_weight_kg: target.declared_weight_kg }
            };
            const env = typeof window.plbWrapSecuredPayload === 'function' ? window.plbWrapSecuredPayload(payload, { channel: 'ERP_TO_CEISA', source_system: 'ERP', target_system: 'CEISA' })
                : payload;
            requests.push(
                fetch('api.php?action=exchange_erp_to_ceisa', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(env)
                }).then(async r => ({ status: r.status, body: await r.json() }))
            );
        }
        const results = await Promise.all(requests);
        const elapsedMs = Math.round(performance.now() - t0);
        const bufferedOk = results.filter(r => r.status === 202 || (r.body && r.body.status === 'BUFFERED')).length;
        const lastWithData = [...results].reverse().find(r => r.body && r.body.data);
        if (lastWithData && window.app && typeof app.onDatabaseUpdated === 'function') {
            app.onDatabaseUpdated(lastWithData.body.data);
        } else if (window.app && typeof app.syncDatabaseState === 'function') {
            await app.syncDatabaseState(true);
        }
        if (typeof window.plbNotify === 'function') {
            window.plbNotify(`Surge Burst ${bufferedOk}/${burstCount} paket diamankan (HTTP 202 BUFFERED) dalam ${elapsedMs}ms · 0 Data Hilang (RPO=0). Klik "Flush BCP Buffer" untuk memulihkan.`, 'warn');
        }
        pocSwitchChannel('DLQ');
    } catch (e) {
        if (typeof window.plbNotify === 'function') window.plbNotify('Gagal menjalankan uji lonjakan 5-paket BCP.', 'error');
    }
};

window.pocFlushBcpBuffer = async function () {
    const t0 = performance.now();
    try {
        await fetch('api.php?action=set_network_sim_mode', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ mode: 'NORMAL' })
        });
        const res = await fetch('api.php?action=flush_bcp_buffer', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({})
        });
        const json = await res.json();
        const rtoMs = Math.round(performance.now() - t0);
        if (json.data && window.app && typeof app.onDatabaseUpdated === 'function') app.onDatabaseUpdated(json.data);
        if (typeof window.plbNotify === 'function') {
            const baseMsg = json.message || 'BCP Buffer selesai di-flush.';
            window.plbNotify(`${baseMsg} (RTO aktual: ${rtoMs}ms)`, json.quarantined_count > 0 ? 'warn' : 'success');
        }
        if (typeof window.pocRenderDlqPanel === 'function') window.pocRenderDlqPanel();
    } catch (e) {
        if (typeof window.plbNotify === 'function') window.plbNotify('Gagal flush BCP Buffer.', 'error');
    }
};

function pocFilterDlq(flt) {
    window._pocState.dlqFilter = flt || 'ALL';
    ['ALL', 'QUARANTINED', 'BUFFERED', 'RESOLVED'].forEach(k => {
        const b = document.getElementById('poc-dlqflt-' + k);
        if (!b) return;
        b.className = (k === window._pocState.dlqFilter)
            ? 'px-2 py-1 rounded bg-[#1B4D63] text-[#FBF9F5] font-semibold' : 'px-2 py-1 rounded bg-[#F4EFE6] text-[#393939] border border-[#DDD5C5]';
    });
    if (typeof window.pocRenderDlqPanel === 'function') window.pocRenderDlqPanel();
}

window.pocInspectDlq = function (idx) {
    const arr = window._pocRenderedDlq || [];
    const row = arr[idx];
    const pre = document.getElementById('poc-dlq-json-pre');
    if (!row || !pre) return;
    let parsed = row.payload_json;
    try { if (typeof parsed === 'string') parsed = JSON.parse(parsed); } catch (e) {}
    const obj = {
        dlq_code: row.dlq_code,
        status: row.status,
        http_status: row.http_status,
        error_code: row.error_code,
        container_no: row.container_no,
        retry_count: row.retry_count,
        error_message: row.error_message,
        resolution_note: row.resolution_note,
        payload: parsed || {}
    };
    if (typeof window.plbHighlightJson === 'function') window.plbHighlightJson(pre, obj);
    else pre.textContent = JSON.stringify(obj, null, 2);
};

window.pocResolveDlq = async function (dlqCode, autoFix = true) {
    try {
        const res = await fetch('api.php?action=dlq_resolve', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ dlq_code: dlqCode, auto_fix: autoFix, resolution_note: 'Diselesaikan & di-replay dari Konsol DLQ Gateway.' })
        });
        const json = await res.json();
        if (json.data && window.app && typeof app.onDatabaseUpdated === 'function') app.onDatabaseUpdated(json.data);
        if (typeof window.plbNotify === 'function') window.plbNotify(json.message || 'DLQ diproses.', json.success ? 'success' : 'error');
        if (typeof window.pocRenderDlqPanel === 'function') window.pocRenderDlqPanel();
    } catch (e) {
        if (typeof window.plbNotify === 'function') window.plbNotify('Gagal me-replay paket DLQ.', 'error');
    }
};

window.pocDiscardDlq = async function (dlqCode) {
    try {
        const res = await fetch('api.php?action=dlq_discard', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ dlq_code: dlqCode, reason: 'Dibatalkan sadar oleh operator Gateway PLB.' })
        });
        const json = await res.json();
        if (json.data && window.app && typeof app.onDatabaseUpdated === 'function') app.onDatabaseUpdated(json.data);
        if (typeof window.plbNotify === 'function') window.plbNotify(json.message || 'DLQ dibatalkan.', 'warn');
        if (typeof window.pocRenderDlqPanel === 'function') window.pocRenderDlqPanel();
    } catch (e) {}
};

window.pocSubmitManualOverride = async function () {
    const cNo = document.getElementById('poc-man-container')?.value || '';
    const ovType = document.getElementById('poc-man-type')?.value || 'SPPB_MANUAL';
    const docNo = document.getElementById('poc-man-docno')?.value?.trim() || '';
    const opName = document.getElementById('poc-man-operator')?.value?.trim() || 'Kepala Operasional PLB';
    const reason = document.getElementById('poc-man-reason')?.value?.trim() || '';
    const fb = document.getElementById('poc-man-feedback');
    if (!cNo || !docNo || !reason) {
        if (typeof window.plbNotify === 'function') window.plbNotify('Pilih kontainer dan isi No. Dokumen & Alasan Override.', 'warn');
        return;
    }
    try {
        const res = await fetch('api.php?action=manual_override_with_audit', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ container_no: cNo, override_type: ovType, manual_doc_no: docNo, operator_name: opName, reason })
        });
        const json = await res.json();
        if (json.data && window.app && typeof app.onDatabaseUpdated === 'function') app.onDatabaseUpdated(json.data);
        if (fb) {
            fb.classList.remove('hidden');
            fb.className = json.success
                ? 'rounded p-3 text-xs border bg-[#DEFBE6] text-[#0E6027] border-[#A7F0BA]' : 'rounded p-3 text-xs border bg-[#FFF1F1] text-[#A2191F] border-[#FFB3B8]';
            fb.textContent = json.message || '';
        }
        if (typeof window.plbNotify === 'function') window.plbNotify(json.message || 'Override diterapkan.', json.success ? 'success' : 'error');
        if (typeof window.pocRenderDlqPanel === 'function') window.pocRenderDlqPanel();
    } catch (e) {
        if (typeof window.plbNotify === 'function') window.plbNotify('Kesalahan jaringan saat Override Darurat.', 'error');
    }
};

window.pocRenderDlqPanel = function () {
    const db = window.INITIAL_DB_DATA || {};
    const rows = db.integrationDlq || [];
    const netMode = String(db.networkSimMode || 'NORMAL').toUpperCase();
    const bcpCnt = rows.filter(r => r.status === 'BUFFERED').length;
    const quarCnt = rows.filter(r => r.status === 'QUARANTINED').length;

    const netBadge = document.getElementById('poc-net-badge');
    if (netBadge) {
        netBadge.textContent = netMode;
        netBadge.className = netMode === 'NORMAL' ? 'px-2 py-0.5 rounded text-[11px] font-mono font-bold bg-[#DEFBE6] text-[#0E6027] border border-[#A7F0BA]' : (netMode === 'SERVER_LAG' ? 'px-2 py-0.5 rounded text-[11px] font-mono font-bold bg-[#FFF8E1] text-[#8E6A00] border border-[#F1C21B]' : 'px-2 py-0.5 rounded text-[11px] font-mono font-bold bg-[#FFF1F1] text-[#A2191F] border border-[#FFB3B8]');
    }
    ['NORMAL', 'SERVER_LAG', 'OFFLINE_BCP'].forEach(m => {
        const b = document.getElementById('btn-net-' + m);
        if (!b) return;
        const base = m === 'NORMAL' ? 'px-2.5 py-1 transition' : 'px-2.5 py-1 border-l border-[#DDD5C5] transition';
        b.className = (m === netMode) ? `${base} bg-[#1B4D63] text-[#FBF9F5] font-semibold` : `${base} bg-[#FBF9F5] text-[#544D44] hover:bg-[#F4EFE6]`;
    });
    const bcpEl = document.getElementById('poc-bcp-count');
    if (bcpEl) bcpEl.textContent = String(bcpCnt);
    const tabBadge = document.getElementById('poc-dlq-tab-badge');
    if (tabBadge) {
        const pending = quarCnt + bcpCnt;
        tabBadge.classList.toggle('hidden', pending === 0);
        tabBadge.textContent = String(pending);
    }

    // Populate manual override container selector
    const manSel = document.getElementById('poc-man-container');
    if (manSel) {
        const prev = manSel.value;
        const allCnt = pocGetAllMasterContainers();
        let html = '<option value="">-- Pilih Kontainer --</option>';
        allCnt.forEach(c => {
            html += `<option value="${c.container_no}">${c.container_no} (${c.flow_type} · ${c.customs_status})</option>`;
        });
        manSel.innerHTML = html;
        if (prev && allCnt.some(c => c.container_no === prev)) manSel.value = prev;
        else if (allCnt.length) manSel.value = allCnt[0].container_no;
    }

    const listEl = document.getElementById('poc-dlq-list');
    if (!listEl) return;
    const flt = (window._pocState && window._pocState.dlqFilter) || 'ALL';
    const filtered = rows.filter(r => flt === 'ALL' || r.status === flt);
    window._pocRenderedDlq = filtered;
    if (!filtered.length) {
        listEl.innerHTML = '<div class="p-6 text-center text-xs text-[#756C5F] border border-dashed border-[#C6C6C6] rounded">Belum ada entri DLQ atau BCP Buffer pada filter ini.</div>';
        return;
    }
    listEl.innerHTML = filtered.map((r, idx) => {
        const st = r.status;
        const badgeCls = st === 'QUARANTINED' ? 'bg-[#FFF1F1] text-[#A2191F] border-[#FFB3B8]' : (st === 'BUFFERED' ? 'bg-[#FFF8E1] text-[#8E6A00] border-[#F1C21B]' : (st === 'RESOLVED' ? 'bg-[#DEFBE6] text-[#0E6027] border-[#A7F0BA]' : 'bg-[#F4EFE6] text-[#544D44] border-[#DDD5C5]'));
        const actionBtns = (st === 'QUARANTINED' || st === 'BUFFERED')
            ? `<button type="button" onclick="event.stopPropagation(); pocResolveDlq('${r.dlq_code}', true)" class="px-2 py-1 rounded bg-[#1B4D63] hover:bg-[#143B4D] text-white text-[11px] font-semibold">Resolve &amp; Replay</button> <button type="button" onclick="event.stopPropagation(); pocDiscardDlq('${r.dlq_code}')" class="px-2 py-1 rounded bg-[#FBF9F5] hover:bg-[#FFF1F1] text-[#A2191F] border border-[#FFB3B8] text-[11px] font-semibold">Discard</button>` : `<span class="text-[11px] font-mono text-[#544D44]">${r.resolution_note ? r.resolution_note.slice(0, 48) : 'Selesai'}</span>`;
        return ` <div onclick="pocInspectDlq(${idx})" class="p-3 rounded bg-[#F4EFE6] hover:bg-[#E6F0F4]/60 border border-[#DDD5C5] cursor-pointer transition space-y-1.5"> <div class="flex items-center justify-between gap-2 flex-wrap"> <div class="flex items-center gap-2"> <span class="font-mono text-[11px] font-bold text-[#1F1D1A]">${r.dlq_code}</span> <span class="font-mono text-[11px] text-[#1B4D63]">${r.channel} · ${r.container_no}</span> </div> <div class="flex items-center gap-1.5"> <span class="px-1.5 py-0.5 rounded border font-mono text-[11px] font-semibold ${badgeCls}">${st} · HTTP ${r.http_status}</span> </div> </div> <div class="text-[11px] text-[#393939] leading-snug">${r.error_message || r.error_code}</div> <div class="flex items-center justify-between gap-2 pt-1"> <span class="text-[11px] font-mono text-[#756C5F]">Code: ${r.error_code} · Retry: ${r.retry_count}</span> <div class="flex items-center gap-1.5">${actionBtns}</div> </div> </div> `;
    }).join('');
    if (typeof window.plbRefreshIcons === 'function') window.plbRefreshIcons();
};

document.addEventListener('DOMContentLoaded', () => {
    setTimeout(() => {
        if (typeof pocSwitchChannel === 'function') pocSwitchChannel('WMS_TMS');
        if (typeof renderPocPage === 'function') renderPocPage();
        if (typeof window.pocRenderDlqPanel === 'function') window.pocRenderDlqPanel();
    }, 180);
});
</script>
