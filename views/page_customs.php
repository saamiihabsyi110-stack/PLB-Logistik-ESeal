<!-- HALAMAN KEPATUHAN PABEAN (CUSTOMS & CEISA 4.0 INTEGRATION - 100% MYSQL DATABASE DRIVEN) -->
<div id="page-customs" class="hidden w-full flex-1 min-h-0 overflow-y-auto flex flex-col bg-[#F4EFE6] text-[#1F1D1A]"> <!-- LAYER 1: TOPBAR & HEADER --> <header class="px-6 py-4 bg-[#FBF9F5] border-b border-[#DDD5C5] flex flex-col md:flex-row md:items-center justify-between gap-4 shrink-0"> <div> <div class="flex items-center gap-2 flex-wrap text-[11px] font-mono uppercase tracking-wider text-[#756C5F]"> <span class="text-[#8E6A00] font-semibold">SYSTEM DOMAIN: CEISA 4.0 (DJBC)</span> <span>·</span> <span class="text-[#1B4D63] font-semibold">ERP ↔ CEISA EDI H2H</span> <span>·</span> <span class="normal-case"><code>inbound_manifest</code> &amp; <code>outbound_exports</code></span> </div> <h1 class="font-semibold text-xl text-[#1F1D1A] tracking-tight mt-0.5">Kepatuhan Pabean (Customs &amp; CEISA 4.0)</h1> <p class="text-[#544D44] text-xs mt-0.5">Verifikasi dokumen BC 2.3 (Inbound) &amp; PEB BC 3.0 (Outbound), penetapan jalur pabean, fasilitas penangguhan pajak PLB, dan callback status ke ERP → WMS.</p> </div> <!-- Indikator Status Koneksi Gateway --> <div class="flex items-center gap-2.5 self-start md:self-auto"> <div class="flex items-center gap-2 px-3 py-1.5 rounded bg-[#F4EFE6] border border-[#DDD5C5] text-xs font-medium text-[#393939] font-mono"> <span class="w-2 h-2 rounded-full bg-[#198038]"></span> <span>Latency: <strong>18ms</strong></span> </div> <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded bg-[#DEFBE6] text-[#0E6027] border border-[#A7F0BA] text-xs font-mono font-semibold"> <span class="w-2 h-2 rounded-full bg-[#198038]"></span> <span>CEISA 4.0 · ONLINE</span> </div> <button onclick="refreshCustomsQueue()" title="Sinkronkan Antrean CEISA dari MySQL" class="px-3 py-1.5 rounded bg-[#1B4D63] hover:bg-[#143B4D] text-white text-xs font-semibold transition inline-flex items-center gap-1.5"> <i data-lucide="refresh-cw" class="w-3.5 h-3.5"></i> <span>Sync CEISA DB</span> </button> </div> </header> <!-- LAYER 2: MASTER-DETAIL SPLIT VIEW (KIRI 40%, KANAN 60%) --> <div class="p-6 flex flex-col lg:flex-row items-start gap-6"> <!-- KOLOM KIRI (40%): DAFTAR ANTREAN DOKUMEN PABEAN DARI MYSQL --> <div class="w-full lg:w-[40%] bg-[#FBF9F5] rounded-md border border-[#DDD5C5] flex flex-col p-5 max-h-[420px] lg:max-h-[780px]"> <div class="flex items-center justify-between pb-3 border-b border-slate-100 mb-3"> <div> <h2 class="text-base font-bold text-slate-800">Inbox Dokumen BC 2.3 &amp; PEB BC 3.0</h2> <p class="text-xs text-slate-400 mt-0.5">Seluruh dokumen kargo dari database MySQL</p> </div> <span id="customs-total-doc-badge" class="px-2.5 py-1 rounded bg-[#E6F0F4] text-[#143B4D] font-mono font-semibold text-xs border border-[#B4CED9]"> 0 Dokumen DB
                </span> </div> <!-- Filter Status Tab --> <div class="flex items-center gap-1.5 p-1 bg-slate-100 rounded-lg text-xs mb-3 font-semibold"> <button onclick="filterCustomsList('all')" id="c-filter-all" class="flex-1 py-1 rounded bg-[#FBF9F5] text-slate-800 shadow-sm text-center font-bold">Semua</button> <button onclick="filterCustomsList('export')" id="c-filter-export" class="flex-1 py-1 rounded text-slate-500 hover:text-slate-800 text-center">Ekspor (PEB)</button> <button onclick="filterCustomsList('sppb')" id="c-filter-sppb" class="flex-1 py-1 rounded text-slate-500 hover:text-slate-800 text-center">SPPB Hijau</button> <button onclick="filterCustomsList('hold')" id="c-filter-hold" class="flex-1 py-1 rounded text-slate-500 hover:text-slate-800 text-center">Jalur Merah</button> </div> <!-- List Kartu Dokumen (Dirender Dinamis dari MySQL) --> <div id="customs-doc-list" class="space-y-3 overflow-y-auto flex-1 pr-1"> <!-- Populated dynamically by renderCustomsQueueFromDb() --> </div> </div> <!-- KOLOM KANAN (60%): PANEL INSPEKSI DOKUMEN & LOG API (DETAIL VIEW) --> <div class="w-full lg:w-[60%] flex flex-col gap-5"> <!-- PANEL AKSI INJEKSI API EKSPOR (CARBON DARK ACTION BAR — NO PURPLE GRADIENT) --> <div class="bg-[#FBF9F5] rounded-md border border-[#DDD5C5] border-l-4 border-l-[#1B4D63] p-4 text-[#1F1D1A]"> <div class="flex flex-col md:flex-row md:items-center justify-between gap-3"> <div> <span class="px-2 py-0.5 rounded bg-[#E6F0F4] border border-[#B4CED9] text-[#1B4D63] text-[11px] font-mono font-semibold uppercase"> TAHAP 3 OUTBOUND · ERP ↔ CEISA 4.0 · PEB 3.0 &amp; PENERBITAN NPE
                        </span> <h3 id="customs-active-export-title" class="text-sm font-semibold text-[#1F1D1A] mt-1.5">Dokumen Ekspor (PEB 3.0) — Menunggu Pemilihan Kontainer dari SSoT</h3> <p class="text-xs text-[#544D44] mt-0.5">Kirim payload Host-to-Host <strong>ERP → CEISA</strong> untuk menerbitkan Nota Pelayanan Ekspor (NPE). Status NPE diteruskan <strong>CEISA → ERP → WMS</strong> sebagai syarat kunci E-Seal di Tahap 4.</p> </div> <button id="btn-customs-req-npe" onclick="app.outboundStage2RequestNPE(true)" class="px-4 py-2 rounded bg-[#1B4D63] hover:bg-[#143B4D] text-white text-xs font-semibold transition shrink-0 inline-flex items-center gap-2"> <i data-lucide="upload-cloud" class="w-4 h-4"></i> <span id="btn-customs-req-npe-text">Tahap 3: Terbitkan NPE (CEISA)</span> </button> </div> <!-- Notifikasi Callback ERP → WMS --> <div id="customs-tms-banner" class="hidden mt-3 p-3 rounded bg-[#EBF5EE] border border-[#BBDCC6] flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-xs"> <div class="flex items-center gap-2.5"> <span class="w-6 h-6 rounded bg-[#198038] text-white font-bold flex items-center justify-center shrink-0"></span> <div> <div id="customs-tms-banner-title" class="font-semibold text-[#1F6B48]">200 OK — Tahap 3 Selesai: Nota Pelayanan Ekspor (NPE) Diterbitkan</div> <div id="customs-tms-banner-sub" class="text-[#3D372F] text-[11px]"><strong>CEISA → ERP → WMS:</strong> Clearance NPE diteruskan ke ERP &amp; WMS. Lanjutkan ke Tahap 4 (Pemasangan &amp; Kunci E-Seal JT701 oleh Bea Cukai).</div> </div> </div> <button onclick="app.switchPage('security');" class="px-3 py-1.5 rounded bg-[#198038] hover:bg-[#0E6027] text-white font-semibold text-xs shrink-0 transition"> Lanjut Tahap 4 (Kunci E-Seal) →
                    </button> </div> </div> <!-- BAGIAN ATAS KANAN: DIGITAL TWIN DOKUMEN PABEAN DINAMIS --> <div class="bg-[#FBF9F5] rounded-md border border-[#DDD5C5] p-5 flex flex-col"> <!-- Header Dokumen Formal Pabean --> <div class="flex flex-col sm:flex-row sm:items-center justify-between pb-4 border-b border-[#DDD5C5] gap-3"> <div class="flex items-center gap-3"> <div class="w-9 h-9 rounded bg-[#E6F0F4] border border-[#B4CED9] text-[#143B4D] flex items-center justify-center shrink-0"> <i data-lucide="landmark" class="w-4 h-4"></i> </div> <div> <div class="text-[11px] font-mono tracking-widest uppercase font-semibold text-[#756C5F]"> KEMENTERIAN KEUANGAN RI — DITJEN BEA DAN CUKAI
                            </div> <h3 id="doc-view-title" class="text-base font-semibold text-[#1F1D1A] tracking-tight"> BC 2.3 PEMBERITAHUAN PABEAN PLB
                            </h3> </div> </div> <div class="text-right flex flex-col items-end gap-1"> <div class="flex items-center gap-1.5 flex-wrap justify-end"> <button id="btn-customs-open-official-doc" type="button" onclick="window.app && app.generateCustomsOfficialDoc(currentSelectedCustomsKey.startsWith('OUT:') ? 'NPE' : 'SPPB')" class="px-2.5 py-1 rounded bg-[#1B4D63] hover:bg-[#143B4D] text-white text-[11px] font-semibold transition inline-flex items-center gap-1.5"> <i data-lucide="file-text" class="w-3.5 h-3.5"></i> <span>Pratinjau DJBC</span> </button> <button id="btn-customs-download-pdf" type="button" onclick="window.plbExportPdfCustoms && window.plbExportPdfCustoms(currentSelectedCustomsKey.startsWith('OUT:') ? 'NPE' : 'SPPB', currentSelectedCustomsKey.replace(/^(INB|IN|OUT):/, ''))" class="px-2.5 py-1 rounded bg-[#1B4D63] hover:bg-[#143B4D] text-white text-[11px] font-semibold transition inline-flex items-center gap-1.5" title="Unduh dokumen resmi DJBC (SPPB / NPE) berformat PDF dengan Barcode CODE128"> <i data-lucide="file-down" class="w-3.5 h-3.5"></i> <span>Unduh PDF</span> </button> <div id="doc-view-number" class="text-xs font-mono font-semibold text-[#143B4D] bg-[#E6F0F4] px-2.5 py-1 rounded border border-[#B4CED9]"> NO: 000481/BC23/2026
                            </div> </div> <div id="doc-view-container-tag" class="text-[11px] font-mono font-bold text-slate-500">Kontainer: TEMU-481920-4</div> </div> </div> <!-- Grid Data Formal Dokumen --> <div class="grid grid-cols-2 md:grid-cols-4 gap-4 py-4 border-b border-slate-100 text-xs"> <div> <span class="text-slate-400 block text-[11px]">Importir / Eksportir Terdaftar</span> <span id="doc-view-importer" class="font-bold text-slate-800 text-sm">PT Astra Agro Lestari Tbk</span> <span id="doc-view-npwp" class="text-[11px] text-slate-500 font-mono block">NPWP: 01.312.445.8-092.000</span> </div> <div> <span class="text-slate-400 block text-[11px]">Rute &amp; Armada TMS</span> <span id="doc-view-route" class="font-semibold text-slate-700 text-sm">Singapore (SGSIN) → PLB</span> <span id="doc-view-truck" class="text-[11px] font-mono text-amber-700 font-bold block">Truk: B 9021 TXT</span> </div> <div> <span class="text-[#756C5F] block text-[11px]">Klasifikasi HS Code</span> <span id="doc-view-hscode" class="font-mono font-bold text-[#1B4D63] text-sm">8432.90.00</span> <span id="doc-view-commodity" class="text-[11px] text-[#756C5F] block">Komponen Traktor Pertanian</span> </div> <div> <span class="text-[#756C5F] block text-[11px]">Nilai Pabean (CIF / FOB)</span> <span id="doc-view-cif" class="font-mono font-bold text-[#1F1D1A] text-sm">$96,400.00</span> <span id="doc-view-idr" class="text-[11px] text-[#1F6B48] font-semibold block">≈ Rp 1.542.400.000</span> </div> </div> <!-- FITUR VALIDASI CERDAS: SELISIH BERAT FISIK VS DOKUMEN + TOMBOL KEPUTUSAN PABEAN --> <div id="doc-view-weight-box" class="p-4 rounded-md bg-[#EBF5EE] border border-[#BBDCC6] my-4 flex flex-col xl:flex-row items-start xl:items-center justify-between gap-3"> <div class="flex items-start gap-3 min-w-0"> <div id="doc-view-weight-icon" class="w-8 h-8 rounded-md bg-[#1F6B48] text-white flex items-center justify-center font-semibold text-xs shrink-0"> OK
                        </div> <div class="min-w-0"> <div class="flex items-center gap-2 flex-wrap"> <span id="doc-view-weight-status" class="font-semibold text-sm text-[#1F6B48]"> Validasi Berat Fisik: AMAN (&lt; 5% Toleransi)
                                </span> <span id="doc-view-weight-badge" class="px-2 py-0.5 rounded text-[11px] font-semibold bg-[#FBF9F5] border border-[#BBDCC6] text-[#1F6B48]"> Lolos Sensor
                                </span> </div> <p id="doc-view-weight-desc" class="text-xs text-[#3D372F] mt-0.5"> Deklarasi Dokumen: <strong class="font-mono">18.100 KG</strong> | Berat Aktual Sensor Timbang: <strong class="font-mono">18.450 KG</strong> (Deviasi: <strong>+1.93%</strong>).
                            </p> </div> </div> <div class="flex flex-wrap items-center gap-2 shrink-0 w-full xl:w-auto"> <button id="btn-customs-approve" type="button" onclick="applyCustomsDecisionFromPage('APPROVE')" class="px-3 py-1.5 rounded-md bg-[#1F6B48] hover:bg-[#175237] text-white text-xs font-semibold transition"> Terbitkan SPPB / NPE
                        </button> <button id="btn-customs-hold" type="button" onclick="applyCustomsDecisionFromPage('HOLD')" class="px-3 py-1.5 rounded-md bg-[#8F5B0A] hover:bg-[#8F5B0A] text-white text-xs font-semibold transition"> Tahan Jalur Merah
                        </button> <button id="btn-customs-reject" type="button" onclick="applyCustomsDecisionFromPage('REJECT')" class="px-3 py-1.5 rounded-md bg-[#A32A29] hover:bg-[#A32A29] text-white text-xs font-semibold transition"> Tolak Dokumen
                        </button> </div> </div> <!-- KALKULASI PAJAK & FASILITAS PENANGGUHAN PLB --> <div class="bg-[#EFE9DE] p-4 rounded-md border border-[#DDD5C5]"> <div class="flex flex-wrap items-center justify-between gap-2 mb-3"> <span class="text-xs font-semibold text-[#1F1D1A] uppercase tracking-wider">Perhitungan Bea Masuk &amp; Pajak Impor (PDRI)</span> <span class="text-[11px] font-semibold text-[#1B4D63] bg-[#E6F0F4] px-2.5 py-0.5 rounded border border-[#B4CED9]"> Fasilitas Penangguhan PLB
                        </span> </div> <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5 text-center text-xs"> <div class="p-2.5 bg-[#FBF9F5] rounded-md border border-[#DDD5C5]"> <span class="text-[11px] text-[#756C5F] block">Bea Masuk (5%)</span> <span id="tax-bm" class="font-mono font-semibold text-[#756C5F] line-through">Rp 77.120.000</span> <span class="text-[11px] text-[#1B4D63] font-semibold block">Rp 0 (Ditangguhkan)</span> </div> <div class="p-2.5 bg-[#FBF9F5] rounded-md border border-[#DDD5C5]"> <span class="text-[11px] text-[#756C5F] block">PPN (11%)</span> <span id="tax-ppn" class="font-mono font-semibold text-[#756C5F] line-through">Rp 169.664.000</span> <span class="text-[11px] text-[#1B4D63] font-semibold block">Rp 0 (Ditangguhkan)</span> </div> <div class="p-2.5 bg-[#FBF9F5] rounded-md border border-[#DDD5C5]"> <span class="text-[11px] text-[#756C5F] block">PPh 22 (2.5%)</span> <span id="tax-pph" class="font-mono font-semibold text-[#756C5F] line-through">Rp 38.560.000</span> <span class="text-[11px] text-[#1B4D63] font-semibold block">Rp 0 (Ditangguhkan)</span> </div> <div class="p-2.5 bg-[#EBF5EE] rounded-md border border-[#BBDCC6]"> <span class="text-[11px] text-[#1F6B48] block font-semibold">Total Efisiensi Kas</span> <span id="tax-total" class="font-mono font-bold text-[#1F6B48] text-sm">Rp 285.344.000</span> <span class="text-[11px] text-[#1F6B48] block">Dibebaskan di PLB</span> </div> </div> <div class="mt-3 pt-2.5 border-t border-[#DDD5C5] flex flex-wrap items-center justify-between gap-2 text-xs"> <div id="customs-erp-billing-pill" class="text-[#544D44] font-medium"> ERP Billing: <span class="font-mono text-[#1F1D1A] font-semibold">Menunggu sinkronisasi...</span> </div> <button type="button" onclick="app.switchPage('erp')" class="px-3 py-1 rounded-md bg-[#1B4D63] hover:bg-[#143B4D] text-white font-semibold text-xs transition"> Buka ERP &amp; Billing
                        </button> </div> </div> </div> <!-- BAGIAN BAWAH KANAN: KONSOL PAYLOAD CEISA 4.0 (LIGHT DOCUMENTATION STYLE) --> <div class="bg-[#FBF9F5] border border-[#DDD5C5] rounded-md overflow-hidden flex flex-col"> <div class="bg-[#EFE9DE] px-4 py-2.5 border-b border-[#DDD5C5] flex flex-wrap items-center justify-between gap-2 text-xs"> <div class="flex items-center gap-2"> <i data-lucide="file-json" class="w-4 h-4 text-[#1B4D63]"></i> <span class="text-[#1F1D1A] font-semibold text-xs">CEISA 4.0 Host-to-Host Payload (Real-Time Database)</span> </div> <div class="flex items-center gap-2"> <div class="flex items-center bg-[#FBF9F5] rounded-md p-0.5 border border-[#C9BFA9] text-[11px]"> <button id="btn-tab-req" onclick="switchApiConsoleTab('req')" class="px-2.5 py-0.5 rounded bg-[#1B4D63] text-white font-semibold"> POST Request
                            </button> <button id="btn-tab-res" onclick="switchApiConsoleTab('res')" class="px-2.5 py-0.5 rounded text-[#544D44] hover:text-[#1F1D1A] font-medium"> JSON Response
                            </button> </div> <button onclick="copyCeisaPayload()" title="Copy JSON" class="px-2.5 py-1 rounded-md bg-[#FBF9F5] hover:bg-[#EAE3D5] border border-[#C9BFA9] text-[#3D372F] transition text-[11px] font-semibold inline-flex items-center gap-1"> <i data-lucide="copy" class="w-3 h-3"></i> <span>Salin</span> </button> </div> </div> <!-- Isi Kode JSON (Highlight.js Code Viewer) --> <div class="p-4 overflow-x-auto max-h-[260px] font-mono text-xs leading-relaxed select-text tos-code-block border-0 rounded-none"> <pre id="json-view-req" class="whitespace-pre-wrap break-words"><code>{}</code></pre> <pre id="json-view-res" class="hidden whitespace-pre-wrap break-words"><code>{}</code></pre> </div> </div> </div> </div> </div> <!-- SCRIPT LOGIKA HALAMAN CUSTOMS BERBASIS DATABASE MYSQL -->
<script> let currentSelectedCustomsKey = '';
    let currentCustomsFilter = 'all';

    function getAllCustomsDocsFromDb() {
        const db = window.INITIAL_DB_DATA || {};
        const inboundList = db.inboundManifest || [];
        const outboundList = db.outboundExports || [];

        const docs = [];

        // 1. Outbound Exports (PEB BC 3.0 / NPE)
        outboundList.forEach(out => {
            const decl = out.declared_weight_kg || 22500;
            const act = out.actual_weight_kg || decl;
            const pct = (((act - decl) / Math.max(1, decl)) * 100);
            const fob = Number(out.fob_usd || 145000);
            const npeUpper = String(out.npe_status || 'WAITING_NPE').toUpperCase();
            const isApproved = npeUpper === 'NPE_ISSUED' || npeUpper === 'EXPORTED';
            const isHold = npeUpper === 'HOLD' || npeUpper === 'HOLD_MERAH' || npeUpper === 'JALUR_MERAH' || npeUpper === 'REJECTED' || npeUpper === 'MISMATCH';

            docs.push({
                key: 'OUT:' + out.container_no,
                flowType: 'OUTBOUND',
                containerNo: out.container_no,
                title: 'BC 3.0 PEMBERITAHUAN EKSPOR BARANG (PEB / NPE)',
                docNumber: out.npe_number !== '-' ? out.npe_number : out.peb_number,
                pebNumber: out.peb_number,
                npeNumber: out.npe_number,
                company: out.exporter,
                npwp: out.npwp || '02.881.442.1-092.000',
                route: 'PLB Jakarta → ' + out.destination_port,
                hsCode: out.hs_code,
                commodity: out.commodity,
                usdValue: fob,
                weightDeclared: decl,
                weightActual: act,
                weightDiffPct: (pct >= 0 ? '+' : '') + pct.toFixed(2) + '%',
                isOverweight: Math.abs(pct) > 5.0 || isHold,
                statusCategory: isApproved ? 'sppb' : (isHold ? 'hold' : 'export'),
                statusLabel: isApproved ? 'NPE Diterbitkan' : (isHold ? 'HOLD / Jalur Merah' : 'Menunggu NPE Ekspor'),
                statusColor: isApproved ? 'emerald' : (isHold ? 'rose' : 'amber'),
                esealId: out.eseal_id,
                esealStatus: out.eseal_status,
                truckPlate: out.tms_truck_plate,
                yardSlot: out.yard_slot,
                reqObj: {
                    header: {
                        endpoint: "POST /api/ceisa/v4/export-npe",
                        authorization: "Bearer djbc_live_export_" + (out.audit_hash || '77a1').slice(0, 8),
                        timestamp: new Date().toISOString()
                    },
                    export_declaration: {
                        nomor_aju_peb: out.peb_number,
                        container_no: out.container_no,
                        carrier: out.carrier_line,
                        eksportir: out.exporter,
                        npwp: out.npwp,
                        hs_code: out.hs_code,
                        commodity: out.commodity,
                        destination_port: out.destination_port,
                        fob_usd: fob
                    },
                    iot_eseal_telemetry: {
                        eseal_id: out.eseal_id,
                        seal_state: out.eseal_status,
                        battery_pct: out.eseal_battery,
                        declared_kg: decl,
                        actual_scale_kg: act,
                        weight_discrepancy_pct: Number(pct.toFixed(2))
                    }
                },
                resObj: isApproved ? {
                    status: 200,
                    message: "200 OK - Nota Pelayanan Ekspor (NPE) Diterbitkan",
                    npe_clearance: {
                        nomor_npe: out.npe_number !== '-' ? out.npe_number : 'NPE-20261021-00912/KPU.01',
                        channel: "GREEN_EXPORT_LANE",
                        container_no: out.container_no,
                        eseal_verified: out.eseal_id,
                        erp_clearance_callback: {
                            target_system: "ERP",
                            downstream_chain: "CEISA -> ERP -> WMS -> TMS",
                            wms_release_authorization: "ALLOWED",
                            target_yard_stack: out.yard_slot !== '-' ? out.yard_slot : "BLOK_C" }
                    }
                } : isHold ? {
                    status: 422,
                    message: "HOLD / JALUR MERAH: Kontainer ekspor " + out.container_no + " ditahan Bea Cukai untuk pemeriksaan fisik lanjutan.",
                    npe_status: npeUpper,
                    container_no: out.container_no
                } : {
                    status: 102,
                    message: "WAITING_NPE: Dokumen PEB " + out.peb_number + " siap diajukan untuk penerbitan NPE.",
                    container_no: out.container_no
                }
            });
        });

        // 2. Inbound Manifest (BC 2.3 PLB)
        inboundList.forEach(inb => {
            const decl = inb.declared_weight_kg || 18000;
            const act = inb.actual_weight_kg || decl;
            const pct = (((act - decl) / Math.max(1, decl)) * 100);
            const cif = Number(inb.cif_usd || 95000);
            const ceisaUpper = String(inb.ceisa_status || 'PENDING').toUpperCase();
            const isSppb = ceisaUpper === 'SPPB_HIJAU';
            const isHold = ['JALUR_MERAH', 'HOLD', 'REJECTED', 'API_ERROR'].includes(ceisaUpper);

            docs.push({
                key: 'INB:' + inb.container_no,
                flowType: 'INBOUND',
                containerNo: inb.container_no,
                title: 'BC 2.3 PEMBERITAHUAN PABEAN PLB (' + inb.vessel_name + ')',
                docNumber: inb.bc_document,
                company: inb.importer,
                npwp: inb.npwp || '01.345.678.9-054.000',
                route: inb.origin_port + ' → PLB Jakarta',
                hsCode: inb.hs_code,
                commodity: inb.commodity,
                usdValue: cif,
                weightDeclared: decl,
                weightActual: act,
                weightDiffPct: (pct >= 0 ? '+' : '') + pct.toFixed(2) + '%',
                isOverweight: Math.abs(pct) > 5.0 || isHold,
                statusCategory: isSppb ? 'sppb' : (isHold ? 'hold' : 'all'),
                statusLabel: isSppb ? 'SPPB / Jalur Hijau' : (isHold ? 'HOLD / Jalur Merah' : 'Pending CEISA'),
                statusColor: isSppb ? 'emerald' : (isHold ? 'rose' : 'amber'),
                esealId: inb.eseal_id,
                esealStatus: inb.eseal_status,
                truckPlate: inb.tms_truck_plate,
                yardSlot: inb.yard_slot,
                reqObj: {
                    header: {
                        endpoint: "POST /api/ceisa/v4/clearance",
                        authorization: "Bearer djbc_live_inbound_plb",
                        timestamp: new Date().toISOString()
                    },
                    document: {
                        nomor_daftar: inb.bc_document,
                        bl_number: inb.bl_number,
                        vessel_name: inb.vessel_name,
                        container_no: inb.container_no,
                        importir: inb.importer,
                        npwp: inb.npwp,
                        hs_code: inb.hs_code,
                        commodity: inb.commodity,
                        cif_usd: cif
                    },
                    telemetry: {
                        eseal_sscc: inb.eseal_id,
                        eseal_lock_state: inb.eseal_status,
                        declared_kg: decl,
                        actual_scale_kg: act,
                        weight_discrepancy_pct: Number(pct.toFixed(2))
                    }
                },
                resObj: isSppb ? {
                    status: 200,
                    message: "PEMBERITAHUAN PABEAN DISETUJUI (SPPB RELEASE)",
                    clearance: {
                        channel: "GREEN_LANE",
                        nomor_sppb: "SPPB-" + inb.bc_document.replace(/\//g, '-'),
                        container_no: inb.container_no,
                        eseal_unlock_authorized: true,
                        erp_clearance_callback: {
                            target_system: "ERP",
                            downstream_chain: "CEISA -> ERP -> WMS -> TMS",
                            plb_deferred_tax_facility: true
                        }
                    }
                } : (isHold ? {
                    status: 422,
                    error: "RED_LANE_HOLD",
                    message: "DISCREPANCY / RISK PROFILE: Kontainer " + inb.container_no + " ditahan di Jalur Merah (Pemeriksaan Fisik).",
                    bottleneck: inb.bottleneck_note
                } : {
                    status: 102,
                    message: "PROCESSING: Dokumen " + inb.bc_document + " dalam antrean verifikasi CEISA 4.0." })
            });
        });

        return docs;
    }

    function renderCustomsQueueFromDb() {
        const docs = getAllCustomsDocsFromDb();
        const listEl = document.getElementById('customs-doc-list');
        const badgeEl = document.getElementById('customs-total-doc-badge');
        if (badgeEl) badgeEl.textContent = docs.length + ' Dokumen DB';
        if (!listEl) return;

        const filtered = docs.filter(d => {
            if (currentCustomsFilter === 'all') return true;
            if (currentCustomsFilter === 'export') return d.flowType === 'OUTBOUND';
            if (currentCustomsFilter === 'sppb') return d.statusColor === 'emerald';
            if (currentCustomsFilter === 'hold') return d.statusColor === 'rose';
            return true;
        });

        if (!docs.length) {
            currentSelectedCustomsKey = '';
            listEl.innerHTML = `<div class="p-6 text-center text-xs text-slate-400 border border-dashed border-slate-200 rounded-xl">Belum ada dokumen kepabeanan di database. Tambahkan kontainer melalui menu Input Simulasi.</div>`;
            const reqPre = document.getElementById('json-view-req');
            const resPre = document.getElementById('json-view-res');
            if (reqPre) {
                const rc = reqPre.querySelector('code');
                if (rc) rc.textContent = '// Tidak ada dokumen aktif';
                else reqPre.textContent = '// Tidak ada dokumen aktif';
            }
            if (resPre) {
                const sc = resPre.querySelector('code');
                if (sc) sc.textContent = '// Tidak ada dokumen aktif';
                else resPre.textContent = '// Tidak ada dokumen aktif';
            }
            const setTxt = (id, v) => { const el = document.getElementById(id); if (el) el.textContent = v; };
            setTxt('doc-view-title', 'Belum ada dokumen kepabeanan aktif');
            setTxt('doc-view-number', 'NO: -');
            setTxt('doc-view-container-tag', 'Kontainer: - | E-Seal: -');
            setTxt('doc-view-importer', '-');
            setTxt('doc-view-npwp', 'NPWP: -');
            setTxt('doc-view-route', '-');
            setTxt('doc-view-truck', 'Armada TMS: -');
            setTxt('doc-view-hscode', '-');
            setTxt('doc-view-commodity', '-');
            setTxt('doc-view-cif', '$0.00');
            setTxt('doc-view-idr', '≈ Rp 0');
            setTxt('tax-bm', 'Rp 0');
            setTxt('tax-ppn', 'Rp 0');
            setTxt('tax-pph', 'Rp 0');
            setTxt('tax-total', 'Rp 0');
            setTxt('doc-view-weight-status', 'Standby (Yard Kosong)');
            setTxt('doc-view-weight-badge', '0.00%');
            setTxt('doc-view-weight-desc', 'Manifest: 0 KG | Aktual Gate-In: 0 KG (Belum ada data penimbangan).');
            setTxt('customs-active-export-title', 'Dokumen Ekspor — Belum ada dokumen PEB di database');
            const erpPill = document.getElementById('customs-erp-billing-pill');
            if (erpPill) erpPill.innerHTML = ' ERP Billing: <span class="text-slate-400">Belum ada invoice aktif (Yard Kosong).</span>';
            return;
        }

        if (!currentSelectedCustomsKey || !docs.some(d => d.key === currentSelectedCustomsKey)) {
            currentSelectedCustomsKey = docs[0].key;
        }

        listEl.innerHTML = filtered.length ? filtered.map(d => {
            const isSel = d.key === currentSelectedCustomsKey;
            const borderCls = isSel
                ? 'border-2 border-blue-500 bg-blue-50/40' : (d.flowType === 'OUTBOUND' ? 'border border-emerald-300 bg-emerald-50/20 hover:border-emerald-400' : 'border border-slate-200 bg-[#FBF9F5] hover:border-slate-300');

            let badgeCls = 'bg-amber-100 text-amber-800 border-amber-300';
            if (d.statusColor === 'emerald') badgeCls = 'bg-emerald-50 text-emerald-700 border-emerald-200';
            else if (d.statusColor === 'rose') badgeCls = 'bg-rose-50 text-rose-700 border-rose-200';

            return ` <div onclick="selectCustomsDoc('${d.key}')" class="p-3.5 rounded-xl ${borderCls} cursor-pointer transition-all shadow-sm"> <div class="flex items-center justify-between gap-2"> <span class="text-xs font-mono font-bold ${d.flowType === 'OUTBOUND' ? 'text-emerald-800 bg-emerald-200/80' : 'text-blue-700 bg-blue-100/80'} px-2 py-0.5 rounded"> ${d.docNumber} (${d.containerNo})
                        </span> <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-bold border ${badgeCls}"> ● ${d.statusLabel}
                        </span> </div> <div class="mt-2"> <div class="font-bold text-slate-800 text-sm">${d.company}</div> <div class="text-xs text-slate-500 mt-0.5 flex items-center justify-between"> <span class="truncate max-w-[200px]">HS: ${d.hsCode} (${d.commodity})</span> <span class="font-mono text-slate-700 font-bold">$${d.usdValue.toLocaleString('en-US')}</span> </div> </div> <div class="mt-2 pt-2 border-t border-slate-100 flex items-center justify-between text-[11px] text-slate-500"> <span> E-Seal: <strong class="font-mono text-slate-700">${d.esealId}</strong></span> <span class="${d.isOverweight ? 'text-rose-600 font-bold' : 'text-emerald-600 font-semibold'}">Berat: ${d.weightActual.toLocaleString('id-ID')} KG (${d.weightDiffPct})</span> </div> </div> `;
        }).join('') : `<div class="p-6 text-center text-xs text-slate-400 border border-dashed border-slate-200 rounded-xl">Tidak ada dokumen yang cocok dengan filter ini.</div>`;

        // Keep right-hand detail panel synced with external DB updates without infinite recursion
        if (!window._syncingCustomsDetail) {
            window._syncingCustomsDetail = true;
            try { selectCustomsDoc(currentSelectedCustomsKey); } finally { window._syncingCustomsDetail = false; }
        }
    }

    function selectCustomsDoc(docIdOrKey) {
        const docs = getAllCustomsDocsFromDb();
        if (!docs.length) return;

        let target = null;
        if (docIdOrKey === 'doc-export') {
            const activeOutCn = (window.app && ((app.outboundData && app.outboundData.container_no) || (app.outboundState && (app.outboundState.containerId || app.outboundState.activeContainerNo)))) || '';
            target = docs.find(d => d.flowType === 'OUTBOUND' && d.containerNo === activeOutCn) || docs.find(d => d.flowType === 'OUTBOUND') || docs[0];
        } else if (docIdOrKey === 'doc-1') {
            target = docs.find(d => d.flowType === 'INBOUND' && d.statusColor === 'emerald') || docs[0];
        } else if (docIdOrKey === 'doc-2') {
            target = docs.find(d => d.flowType === 'INBOUND' && d.statusColor === 'rose') || docs[0];
        } else if (docIdOrKey === 'doc-3') {
            target = docs.find(d => d.flowType === 'INBOUND' && d.statusColor === 'amber') || docs[0];
        } else {
            target = docs.find(d => d.key === docIdOrKey || d.containerNo === docIdOrKey) || docs[0];
        }

        if (!target) return;
        currentSelectedCustomsKey = target.key;
        renderCustomsQueueFromDb();

        // Sync selected Inbound / Outbound container in app so DJBC preview & PDF always match the selected doc
        if (target.flowType === 'OUTBOUND') {
            const expTitle = document.getElementById('customs-active-export-title');
            if (expTitle) {
                expTitle.textContent = `Dokumen Ekspor ${target.containerNo} — ${target.company} (${target.weightDeclared.toLocaleString('id-ID')} KG)`;
            }
            if (!window._syncingCustomsDetail && window.app && typeof app.selectOutboundDbContainer === 'function') {
                app.selectOutboundDbContainer(target.containerNo, true);
            }
        } else if (!window._syncingCustomsDetail && window.app && typeof app.selectInboundDbContainer === 'function') {
            app.selectInboundDbContainer(target.containerNo);
        }

        // Update Upper Right Panel
        const idrVal = target.usdValue * 16000;
        document.getElementById('doc-view-title').textContent = target.title;
        document.getElementById('doc-view-number').textContent = 'NO: ' + target.docNumber;
        const cTag = document.getElementById('doc-view-container-tag');
        if (cTag) cTag.textContent = `Kontainer: ${target.containerNo} | E-Seal: ${target.esealId}`;
        document.getElementById('doc-view-importer').textContent = target.company;
        const npwpEl = document.getElementById('doc-view-npwp');
        if (npwpEl) npwpEl.textContent = 'NPWP: ' + target.npwp;
        const routeEl = document.getElementById('doc-view-route');
        if (routeEl) routeEl.textContent = target.route;
        const trkEl = document.getElementById('doc-view-truck');
        if (trkEl) trkEl.textContent = 'Armada TMS: ' + target.truckPlate;
        document.getElementById('doc-view-hscode').textContent = target.hsCode;
        document.getElementById('doc-view-commodity').textContent = target.commodity;
        document.getElementById('doc-view-cif').textContent = '$' + target.usdValue.toLocaleString('en-US', { minimumFractionDigits: 2 });
        document.getElementById('doc-view-idr').textContent = '≈ Rp ' + idrVal.toLocaleString('id-ID');

        // Calculate Dynamic Taxes (Bea Masuk 5%, PPN 11%, PPh 2.5% for INBOUND BC 2.3; Rp 0 for OUTBOUND PEB BC 3.0)
        const isInbDoc = target.flowType === 'INBOUND';
        const bm = isInbDoc ? Math.round(idrVal * 0.05) : 0;
        const ppn = isInbDoc ? Math.round(idrVal * 0.11) : 0;
        const pph = isInbDoc ? Math.round(idrVal * 0.025) : 0;
        const totTax = bm + ppn + pph;
        const elBm = document.getElementById('tax-bm');
        const elPpn = document.getElementById('tax-ppn');
        const elPph = document.getElementById('tax-pph');
        const elTot = document.getElementById('tax-total');
        if (elBm) elBm.textContent = 'Rp ' + bm.toLocaleString('id-ID');
        if (elPpn) elPpn.textContent = 'Rp ' + ppn.toLocaleString('id-ID');
        if (elPph) elPph.textContent = 'Rp ' + pph.toLocaleString('id-ID');
        if (elTot) elTot.textContent = 'Rp ' + totTax.toLocaleString('id-ID');

        // Sync ERP Billing & Deferred Tax indicator (zero contradiction between ERP & CEISA!)
        const erpPill = document.getElementById('customs-erp-billing-pill');
        if (erpPill) {
            const billings = (window.INITIAL_DB_DATA && window.INITIAL_DB_DATA.erpBilling) || [];
            const inv = billings.find(b => b.container_no === target.containerNo);
            if (inv) {
                const isPaid = String(inv.payment_status || '').toUpperCase() === 'PAID';
                const badgeCls = isPaid
                    ? 'bg-emerald-100 text-emerald-800 border-emerald-300' : 'bg-amber-100 text-amber-800 border-amber-300';
                const pnbp = Number(inv.customs_pnbp_idr || 500000);
                const cashTot = Number(inv.total_idr || 0);
                const defTax = Number(inv.deferred_tax_idr || 0);
                erpPill.innerHTML = ` ERP Invoice <strong class="font-mono">${inv.invoice_no}</strong> ` +
                    `<span class="px-1.5 py-0.5 rounded border text-[11px] font-bold ${badgeCls}">${isPaid ? 'PAID' : 'UNPAID'}</span> · ` +
                    `Tagihan Kas: <strong class="font-mono">Rp ${cashTot.toLocaleString('id-ID')}</strong> ` +
                    `<span class="text-slate-400">(Termasuk PNBP Rp ${pnbp.toLocaleString('id-ID')}; Pajak Ditangguhkan Rp ${defTax.toLocaleString('id-ID')} tidak ditagihkan)</span>`;
            } else {
                erpPill.innerHTML = ` ERP Billing: <span class="text-slate-400">Belum ada invoice ERP untuk ${target.containerNo}.</span>`;
            }
        }

        // Update Smart Weight Box
        const weightBox = document.getElementById('doc-view-weight-box');
        const weightIcon = document.getElementById('doc-view-weight-icon');
        const weightStatus = document.getElementById('doc-view-weight-status');
        const weightBadge = document.getElementById('doc-view-weight-badge');
        const weightDesc = document.getElementById('doc-view-weight-desc');

        if (target.isOverweight) {
            weightBox.className = 'p-4 rounded-xl bg-rose-50 border border-rose-200 my-4 flex flex-col md:flex-row items-start md:items-center justify-between gap-3';
            weightIcon.className = 'w-9 h-9 rounded-lg bg-rose-500 text-white flex items-center justify-center font-bold text-base shrink-0';
            weightIcon.textContent = '';
            weightStatus.className = 'font-bold text-sm text-rose-800';
            weightStatus.textContent = 'DISCREPANCY / HOLD: Deviasi Berat ' + target.weightDiffPct;
            weightBadge.className = 'px-2 py-0.5 rounded text-[11px] font-bold bg-rose-200 text-rose-800';
            weightBadge.textContent = 'Jalur Merah / Hold';
            weightDesc.className = 'text-xs text-rose-700 mt-0.5';
            weightDesc.innerHTML = `Deklarasi Dokumen: <strong class="font-mono">${target.weightDeclared.toLocaleString('id-ID')} KG</strong> | Berat Aktual Sensor: <strong class="font-mono">${target.weightActual.toLocaleString('id-ID')} KG</strong> (Selisih: <strong>${target.weightDiffPct}</strong>).`;
        } else {
            weightBox.className = 'p-4 rounded-xl bg-emerald-50/80 border border-emerald-200 my-4 flex flex-col md:flex-row items-start md:items-center justify-between gap-3';
            weightIcon.className = 'w-9 h-9 rounded-lg bg-emerald-500 text-white flex items-center justify-center font-bold text-base shrink-0';
            weightIcon.textContent = '';
            weightStatus.className = 'font-bold text-sm text-emerald-800';
            weightStatus.textContent = 'Validasi Berat Fisik: AMAN (< 5% Toleransi)';
            weightBadge.className = 'px-2 py-0.5 rounded text-[11px] font-bold bg-emerald-200/60 text-emerald-800';
            weightBadge.textContent = 'Lolos Sensor';
            weightDesc.className = 'text-xs text-emerald-700 mt-0.5';
            weightDesc.innerHTML = `Deklarasi Dokumen: <strong class="font-mono">${target.weightDeclared.toLocaleString('id-ID')} KG</strong> | Berat Aktual Sensor: <strong class="font-mono">${target.weightActual.toLocaleString('id-ID')} KG</strong> (Deviasi: <strong>${target.weightDiffPct}</strong>).`;
        }

        // Update JSON Viewers with Highlight.js (safe even after empty-DB reset)
        const reqWrap = document.getElementById('json-view-req');
        const resWrap = document.getElementById('json-view-res');
        if (reqWrap) {
            if (typeof window.plbHighlightJson === 'function') window.plbHighlightJson(reqWrap, target.reqObj);
            else {
                const rc = reqWrap.querySelector('code') || reqWrap;
                rc.textContent = JSON.stringify(target.reqObj, null, 2);
            }
        }
        if (resWrap) {
            if (typeof window.plbHighlightJson === 'function') window.plbHighlightJson(resWrap, target.resObj);
            else {
                const sc = resWrap.querySelector('code') || resWrap;
                sc.textContent = JSON.stringify(target.resObj, null, 2);
            }
        }
    }

    async function applyCustomsDecisionFromPage(mode) {
        const docs = getAllCustomsDocsFromDb();
        const curr = docs.find(d => d.key === currentSelectedCustomsKey) || docs[0];
        if (!curr) return;

        const decision = curr.flowType === 'OUTBOUND' ? (mode === 'APPROVE' ? 'NPE_ISSUED' : (mode === 'REJECT' ? 'REJECTED' : 'HOLD_MERAH'))
            : (mode === 'APPROVE' ? 'SPPB_HIJAU' : (mode === 'REJECT' ? 'REJECTED' : 'JALUR_MERAH'));

        try {
            const res = await fetch('api.php?action=update_customs_decision', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    container_no: curr.containerNo,
                    flow_type: curr.flowType,
                    decision: decision
                })
            });
            const json = await res.json();
            if (json.success && json.data) {
                window.INITIAL_DB_DATA = json.data;
                if (window.app && typeof app.onDatabaseUpdated === 'function') app.onDatabaseUpdated(json.data);
                if (typeof renderAllDatabaseViews === 'function') renderAllDatabaseViews();
                selectCustomsDoc(curr.key);
                switchApiConsoleTab('res');
                if (window.app && app.guidedHandoff && app.guidedHandoff.active && app.guidedHandoff.stepKey === 'CUSTOMS_DECISION') {
                    app.completeGuidedHandoffAndReturn({ decision: decision, mode: mode, containerNo: curr.containerNo, flowType: curr.flowType });
                }
            }
        } catch (e) {
            console.error(e);
        }
    }

    function switchApiConsoleTab(tab) {
        const btnReq = document.getElementById('btn-tab-req');
        const btnRes = document.getElementById('btn-tab-res');
        const viewReq = document.getElementById('json-view-req');
        const viewRes = document.getElementById('json-view-res');

        if (tab === 'req') {
            btnReq.className = 'px-2.5 py-0.5 rounded bg-blue-600 text-white font-semibold';
            btnRes.className = 'px-2.5 py-0.5 rounded text-slate-400 hover:text-white font-semibold';
            viewReq.classList.remove('hidden');
            viewRes.classList.add('hidden');
        } else {
            btnRes.className = 'px-2.5 py-0.5 rounded bg-blue-600 text-white font-semibold';
            btnReq.className = 'px-2.5 py-0.5 rounded text-slate-400 hover:text-white font-semibold';
            viewRes.classList.remove('hidden');
            viewReq.classList.add('hidden');
        }
    }

    function copyCeisaPayload() {
        const activeText = document.getElementById('json-view-req').classList.contains('hidden')
            ? document.getElementById('json-view-res').textContent
            : document.getElementById('json-view-req').textContent;
        if (navigator.clipboard && typeof navigator.clipboard.writeText === 'function') {
            navigator.clipboard.writeText(activeText)
                .then(() => window.plbNotify && window.plbNotify('Payload JSON CEISA 4.0 berhasil disalin ke clipboard.', 'success'))
                .catch(() => fallbackCopyText(activeText));
        } else {
            fallbackCopyText(activeText);
        }
    }

    function fallbackCopyText(text) {
        const ta = document.createElement('textarea');
        ta.value = text;
        ta.style.position = 'fixed';
        ta.style.opacity = '0';
        document.body.appendChild(ta);
        ta.select();
        try {
            document.execCommand('copy');
            if (typeof window.plbNotify === 'function') window.plbNotify('Payload JSON CEISA 4.0 berhasil disalin ke clipboard.', 'success');
        } catch (e) {
            if (typeof window.plbNotify === 'function') window.plbNotify('Gagal menyalin ke clipboard.', 'warn');
        }
        document.body.removeChild(ta);
    }

    async function refreshCustomsQueue() {
        if (window.app && typeof app.syncDatabaseState === 'function') {
            await app.syncDatabaseState(true);
        }
        renderCustomsQueueFromDb();
        selectCustomsDoc(currentSelectedCustomsKey);
    }

    function filterCustomsList(type) {
        currentCustomsFilter = type;
        ['all', 'export', 'sppb', 'hold'].forEach(t => {
            const btn = document.getElementById('c-filter-' + t);
            if (!btn) return;
            if (t === type) {
                btn.className = 'flex-1 py-1 rounded bg-[#FBF9F5] text-slate-800 shadow-sm text-center font-bold';
            } else {
                btn.className = 'flex-1 py-1 rounded text-slate-500 hover:text-slate-800 text-center font-semibold';
            }
        });
        renderCustomsQueueFromDb();
    }

    document.addEventListener('DOMContentLoaded', () => {
        renderCustomsQueueFromDb();
        selectCustomsDoc('doc-export');
    });
</script>
