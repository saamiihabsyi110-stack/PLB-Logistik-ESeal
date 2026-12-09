<?php
// views/page_landing.php — PT Marunda Terminal Otomasi (MTO) · PLB·TOS v4.0
// Editorial Maritime Corporate Light (Maersk MDS · APM Terminals · Flexport Latitude)
$isLandingInitial = (isset($initialPage) && $initialPage === 'landing');
?>
<div id="page-landing" class="<?= $isLandingInitial ? '' : 'hidden' ?> w-full h-full overflow-y-auto overflow-x-hidden bg-[#FBF9F5] text-[#1F1D1A] font-sans">

    <!-- 1. CLEAN CORPORATE NAVIGATION BAR -->
    <header class="sticky top-0 z-40 bg-[#FBF9F5]/95 border-b border-[#DDD5C5] text-[#1F1D1A]">
        <div class="max-w-[1360px] mx-auto px-5 sm:px-10 h-16 flex items-center justify-between gap-4">
            <a href="#landing-hero" class="flex items-center gap-3 min-w-0">
                <img src="assets/img/mto-logo.svg" alt="Logo PT Marunda Terminal Otomasi" class="w-8 h-8 shrink-0">
                <div class="leading-tight min-w-0">
                    <div class="text-[13px] font-bold tracking-tight text-[#1F1D1A] truncate">
                        PT Marunda Terminal Otomasi
                    </div>
                    <div class="font-mono text-[11px] text-[#756C5F] truncate">
                        PLB·TOS v4.0 · Tanjung Priok – Marunda
                    </div>
                </div>
            </a>

            <nav class="hidden lg:flex items-center gap-7 text-[13px] font-medium text-[#544D44]">
                <a href="#landing-mission" class="hover:text-[#1F1D1A] transition-colors">Arsitektur</a>
                <a href="#landing-terminal" class="hover:text-[#1F1D1A] transition-colors">Yard &amp; Armada</a>
                <a href="#landing-customs" class="hover:text-[#1F1D1A] transition-colors">Kepabeanan &amp; Pajak</a>
                <a href="#landing-security" class="hover:text-[#1F1D1A] transition-colors">Ketahanan &amp; AI</a>
                <a href="#landing-team" class="hover:text-[#1F1D1A] transition-colors">Tim Kelompok 8</a>
            </nav>

            <div class="flex items-center gap-3 shrink-0">
                <button id="btn-land-nav-tour" type="button" onclick="window.plbLaunchFromLandingTour && window.plbLaunchFromLandingTour()"
                    class="hidden sm:inline-flex items-center gap-1.5 px-3 py-2 rounded-md text-xs font-semibold text-[#3D372F] hover:bg-[#EAE3D5] border border-[#DDD5C5] transition cursor-pointer">
                    <i data-lucide="compass" class="w-3.5 h-3.5 text-[#1B4D63]"></i>
                    <span>Panduan Demo (25)</span>
                </button>
                <button id="btn-land-enter-app" type="button" onclick="app.switchPage('dashboard')"
                    class="inline-flex items-center gap-1.5 px-4 py-2 rounded-md bg-[#1B4D63] hover:bg-[#143B4D] text-white text-xs font-semibold transition cursor-pointer">
                    <span>Masuk Portal Operasional</span>
                    <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                </button>
            </div>
        </div>
    </header>

    <!-- 2. EDITORIAL TWO-COLUMN MARITIME HERO (CLEAN LIGHT, ZERO SCI-FI SCRIMS) -->
    <section id="landing-hero" class="bg-[#FBF9F5] border-b border-[#DDD5C5]">
        <div class="max-w-[1360px] mx-auto px-5 sm:px-10 py-14 lg:py-20">
            <div class="grid grid-cols-12 gap-10 lg:gap-12 items-center">
                <!-- Left: Editorial Typography -->
                <div class="col-span-12 lg:col-span-7 space-y-6">
                    <div class="inline-flex items-center gap-2 text-xs font-mono font-semibold text-[#1B4D63] tracking-wide uppercase">
                        <span class="w-2 h-2 rounded-full bg-[#1B4D63]"></span>
                        <span>Sistem Operasi Pusat Logistik Berikat · Indonesia</span>
                    </div>
                    <h1 class="text-3xl sm:text-5xl font-bold tracking-[-0.03em] leading-[1.12] text-[#1F1D1A]">
                        Kendali Operasional Terpadu untuk Pusat Logistik Berikat Modern.
                    </h1>
                    <p class="text-[15px] text-[#544D44] max-w-2xl leading-relaxed">
                        <strong class="text-[#1F1D1A] font-semibold">PLB·TOS v4.0</strong> milik PT Marunda Terminal Otomasi menghubungkan pengelolaan lapangan peti kemas 108-Lot, kendali peralatan WCS/PLC, pemisahan armada truk TMS, penagihan ERP, dan kepabeanan Host-to-Host CEISA 4.0 dalam satu sumber kebenaran basis data yang teraudit.
                    </p>
                    <div class="flex flex-wrap items-center gap-3 pt-1">
                        <button id="btn-land-hero-dashboard" type="button" onclick="app.switchPage('dashboard')"
                            class="inline-flex items-center gap-2 px-5 py-2.5 rounded-md bg-[#1B4D63] hover:bg-[#143B4D] text-white text-[13px] font-semibold transition cursor-pointer">
                            <span>Buka Portal Operasional</span>
                            <i data-lucide="arrow-right" class="w-4 h-4"></i>
                        </button>
                        <button id="btn-land-hero-3d" type="button" onclick="app.switchPage('3d')"
                            class="inline-flex items-center gap-2 px-5 py-2.5 rounded-md bg-[#FBF9F5] hover:bg-[#EFE9DE] border border-[#C9BFA9] text-[#1F1D1A] text-[13px] font-semibold transition cursor-pointer">
                            <i data-lucide="box" class="w-4 h-4 text-[#1B4D63]"></i>
                            <span>Buka Live Yard 3D</span>
                        </button>
                        <button id="btn-land-hero-tour" type="button" onclick="window.plbLaunchFromLandingTour && window.plbLaunchFromLandingTour()"
                            class="px-3 py-2.5 text-[13px] font-semibold text-[#1B4D63] hover:text-[#143B4D] hover:underline transition cursor-pointer">
                            Mulai Panduan Demo 25-Tahap
                        </button>
                    </div>
                </div>

                <!-- Right: Real Container Port Photography in Clean Editorial Frame -->
                <div class="col-span-12 lg:col-span-5">
                    <div class="rounded-lg overflow-hidden border border-[#DDD5C5] bg-[#EFE9DE]">
                        <div class="aspect-[4/3] w-full overflow-hidden bg-[#DDD5C5]">
                            <img src="assets/img/landing/priok-terminal.jpg"
                                alt="Operasional Terminal Peti Kemas Tanjung Priok dengan gantry crane dan armada truk"
                                class="w-full h-full object-cover object-center">
                        </div>
                        <div class="px-4 py-3 bg-[#FBF9F5] border-t border-[#DDD5C5] flex items-center justify-between gap-3 text-xs">
                            <span class="font-medium text-[#3D372F]">Koridor Tanjung Priok – PLB Marunda</span>
                            <span class="font-mono text-[11px] text-[#756C5F]">108 Lot · 3-Tier Yard</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Clean Horizontal Live Status Strip (MySQL Feed, Zero Dark Boxes) -->
        <div class="bg-[#EFE9DE] border-t border-[#DDD5C5]">
            <div class="max-w-[1360px] mx-auto px-5 sm:px-10 py-5">
                <div class="grid grid-cols-2 lg:grid-cols-5 gap-6 items-center">
                    <div>
                        <div class="text-[11px] font-medium uppercase tracking-wider text-[#756C5F]">Yard Occupancy (YOR)</div>
                        <div id="land-live-yor" class="font-mono text-2xl font-bold text-[#1F1D1A] mt-0.5">0.0%</div>
                    </div>
                    <div class="lg:border-l lg:border-[#DDD5C5] lg:pl-6">
                        <div class="text-[11px] font-medium uppercase tracking-wider text-[#756C5F]">OTIF Customer</div>
                        <div id="land-live-otif" class="font-mono text-2xl font-bold text-[#1F6B48] mt-0.5">100.0%</div>
                    </div>
                    <div class="lg:border-l lg:border-[#DDD5C5] lg:pl-6">
                        <div class="text-[11px] font-medium uppercase tracking-wider text-[#756C5F]">Armada TMS Siap</div>
                        <div id="land-live-tms" class="font-mono text-2xl font-bold text-[#1F1D1A] mt-0.5">8/8 Siap</div>
                    </div>
                    <div class="lg:border-l lg:border-[#DDD5C5] lg:pl-6">
                        <div class="text-[11px] font-medium uppercase tracking-wider text-[#756C5F]">Mesin AI Agent</div>
                        <div id="land-live-ai-short" class="font-mono text-lg font-bold text-[#1B4D63] mt-1 truncate">GEMINI LIVE</div>
                    </div>
                    <div class="col-span-2 lg:col-span-1 lg:border-l lg:border-[#DDD5C5] lg:pl-6">
                        <div class="text-[11px] font-medium uppercase tracking-wider text-[#756C5F]">Status Basis Data</div>
                        <div id="land-live-slot-summary" class="font-mono text-xs font-medium text-[#3D372F] mt-1">
                            0 / 108 Lot Terisi · Normal
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 3. BAND 01 — ARSITEKTUR 5 SISTEM TERINTEGRASI -->
    <section id="landing-mission" class="bg-[#FBF9F5] border-b border-[#DDD5C5] py-16 lg:py-24">
        <div class="max-w-[1360px] mx-auto px-5 sm:px-10">
            <div class="grid grid-cols-12 gap-8 lg:gap-12">
                <div class="col-span-12 lg:col-span-4 space-y-2.5">
                    <div class="font-mono text-xs font-semibold uppercase tracking-wider text-[#1B4D63]">01 · Arsitektur 5 Sistem</div>
                    <h2 class="text-2xl sm:text-3xl font-bold tracking-tight text-[#1F1D1A] leading-snug">
                        Pemisahan Domain yang Tegas, Tersambung Lewat Kontrak Data.
                    </h2>
                    <div class="pt-2 text-xs font-mono text-[#756C5F] leading-relaxed">
                        Rantai Integrasi Resmi:<br>
                        <span class="text-[#1F1D1A] font-semibold">ERP ↔ CEISA 4.0 → ERP → WMS → WCS → TMS → ERP</span>
                    </div>
                </div>

                <div class="col-span-12 lg:col-span-8 space-y-8">
                    <p class="text-[15px] text-[#544D44] leading-relaxed">
                        Di operasional pelabuhan nyata, keterlambatan barang terjadi karena sistem kepabeanan, pergudangan, peralatan angkat, armada truk, dan penagihan tidak memiliki sumber data tunggal. PT Marunda Terminal Otomasi memisahkan lima domain operasional di atas basis data MySQL dengan validasi API kriptografis: CEISA 4.0 tidak pernah memerintah truk secara langsung, dan setiap pergerakan STS/RTG tercatat 1:1 di WCS dan Digital Twin 3D.
                    </p>

                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-px bg-[#DDD5C5] border border-[#DDD5C5] rounded-md overflow-hidden">
                        <div class="bg-[#EFE9DE] p-5">
                            <div class="font-mono text-2xl font-bold text-[#1F1D1A]">108 Lot</div>
                            <div class="text-xs text-[#544D44] mt-1">Penumpukan 3-Tier &amp; LIFO</div>
                        </div>
                        <div class="bg-[#EFE9DE] p-5">
                            <div class="font-mono text-2xl font-bold text-[#1B4D63]">5,43%</div>
                            <div class="text-xs text-[#544D44] mt-1">Akurasi Forecast MAPE</div>
                        </div>
                        <div class="bg-[#EFE9DE] p-5">
                            <div class="font-mono text-2xl font-bold text-[#1F6B48]">-74,3%</div>
                            <div class="text-xs text-[#544D44] mt-1">Reduksi Dwelling Time</div>
                        </div>
                        <div class="bg-[#EFE9DE] p-5">
                            <div class="font-mono text-2xl font-bold text-[#1F1D1A]">7,9 Bln</div>
                            <div class="text-xs text-[#544D44] mt-1">Payback Investasi CAPEX</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 4. BAND 02 — OPERASIONAL YARD, MULTI-KONTAINER & PEMISAHAN ARMADA -->
    <section id="landing-terminal" class="bg-[#F4EFE6] border-b border-[#DDD5C5] py-16 lg:py-24">
        <div class="max-w-[1360px] mx-auto px-5 sm:px-10">
            <div class="grid grid-cols-12 gap-10 items-center">
                <div class="col-span-12 lg:col-span-5">
                    <div class="rounded-lg overflow-hidden border border-[#DDD5C5] bg-[#FBF9F5]">
                        <div class="aspect-[4/3] w-full overflow-hidden">
                            <img src="assets/img/landing/sts-terminal.jpg"
                                alt="Deretan Ship-to-Shore Crane pelabuhan peti kemas"
                                class="w-full h-full object-cover object-center">
                        </div>
                        <div class="px-4 py-3 border-t border-[#DDD5C5] flex items-center justify-between text-xs text-[#544D44]">
                            <span>Dermaga Impor &amp; Ekspor (STS-01 · STS-02)</span>
                            <span class="font-mono text-[11px] text-[#1B4D63]">11 Unit MHE/PLC</span>
                        </div>
                    </div>
                </div>

                <div class="col-span-12 lg:col-span-7 space-y-6">
                    <div class="font-mono text-xs font-semibold uppercase tracking-wider text-[#1B4D63]">
                        02 · WMS 108-Lot, WCS &amp; TMS Armada
                    </div>
                    <h2 class="text-2xl sm:text-3xl font-bold tracking-tight text-[#1F1D1A] leading-snug">
                        Akumulasi Penimbunan Nyata di Yard 3D &amp; Sinkronisasi Peralatan Lapangan.
                    </h2>
                    <p class="text-[15px] text-[#544D44] leading-relaxed">
                        Enam RTG Crane dan dua STS Crane melayani pemindahan kontainer 40FT di Blok A (Penimbunan Impor PLB), Blok B (Karantina Bea Cukai), dan Blok C (Staging Ekspor). Kontainer terakumulasi secara realistis di yard: kapal ekspor hanya berlayar ketika slot manifest kapal sudah terisi penuh, dan kapal impor tetap bersandar selama proses bongkar manifest beruntun.
                    </p>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2 border-t border-[#DDD5C5]">
                        <div>
                            <div class="font-mono text-xs font-semibold text-[#1F1D1A]">INTERNAL_YARD vs EXTERNAL_TMS</div>
                            <p class="text-xs text-[#544D44] mt-1 leading-relaxed">Pemisahan tegas armada shuttle dermaga dan truk jalan raya tol akses pelabuhan.</p>
                        </div>
                        <div>
                            <div class="font-mono text-xs font-semibold text-[#1F1D1A]">Stock Opname Freeze (HTTP 423)</div>
                            <p class="text-xs text-[#544D44] mt-1 leading-relaxed">Kunci mutasi gerbang &amp; perintah PLC WCS selama audit paritas fisik 100%.</p>
                        </div>
                    </div>

                    <div class="pt-2 flex flex-wrap items-center gap-4">
                        <button type="button" onclick="app.switchPage('3d')" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-md bg-[#1B4D63] hover:bg-[#143B4D] text-white text-xs font-semibold transition cursor-pointer">
                            <span>Jalankan Simulasi 3D</span>
                            <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                        </button>
                        <button type="button" onclick="app.switchPage('operasional')" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-md bg-[#FBF9F5] hover:bg-[#EFE9DE] border border-[#C9BFA9] text-[#1F1D1A] text-xs font-semibold transition cursor-pointer">
                            <span>Buka Peta 108-Lot &amp; WCS</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 5. BAND 03 — KEPABEANAN CEISA 4.0 & KALKULATOR PAJAK PLB -->
    <section id="landing-customs" class="bg-[#FBF9F5] border-b border-[#DDD5C5] py-16 lg:py-24">
        <div class="max-w-[1360px] mx-auto px-5 sm:px-10">
            <div class="grid grid-cols-12 gap-10">
                <!-- Left: Dual-Flow Workflow -->
                <div class="col-span-12 lg:col-span-6 space-y-5">
                    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3 pb-4 border-b border-[#DDD5C5]">
                        <div>
                            <div class="font-mono text-xs font-semibold uppercase tracking-wider text-[#1B4D63]">03 · Alur Operasional 5 Tahap</div>
                            <h2 class="text-xl font-bold text-[#1F1D1A] mt-1">Inbound BC 2.3 vs Outbound PEB 3.0</h2>
                        </div>
                        <div class="inline-flex border border-[#C9BFA9] bg-[#EFE9DE] p-0.5 rounded-md text-xs shrink-0">
                            <button id="land-flow-btn-inb" type="button" onclick="landSwitchFlowPreview('INBOUND')" class="px-3 py-1.5 rounded bg-[#1B4D63] text-white font-semibold cursor-pointer">Inbound BC 2.3</button>
                            <button id="land-flow-btn-out" type="button" onclick="landSwitchFlowPreview('OUTBOUND')" class="px-3 py-1.5 rounded text-[#544D44] hover:text-[#1F1D1A] font-medium cursor-pointer">Outbound PEB 3.0</button>
                        </div>
                    </div>

                    <div id="land-flow-steps-grid" class="divide-y divide-[#DDD5C5] border-b border-[#DDD5C5]">
                        <!-- Populated dynamically by JS -->
                    </div>
                </div>

                <!-- Right: Interactive 18.5% PLB Deferred Tax Worksheet -->
                <div class="col-span-12 lg:col-span-6">
                    <div class="bg-[#EFE9DE] border border-[#DDD5C5] rounded-lg p-6 space-y-6 h-full flex flex-col justify-between">
                        <div class="space-y-4">
                            <div class="flex flex-wrap items-start justify-between gap-2 pb-4 border-b border-[#DDD5C5]">
                                <div>
                                    <div class="font-mono text-xs font-semibold uppercase tracking-wider text-[#1B4D63]">Simulasi Modal Kerja PLB (18,5%)</div>
                                    <h3 class="text-lg font-bold text-[#1F1D1A] mt-1">Penangguhan Bea Masuk, PPN &amp; PPh 22</h3>
                                    <p class="text-xs text-[#544D44] mt-1">BM 5% + PPN 11% + PPh 22 2,5% ditangguhkan (<code class="font-mono text-[#1B4D63]">Rp 0 Kas</code> selama ditimbun di PLB).</p>
                                </div>
                                <button type="button" onclick="app.switchPage('erp')" class="text-xs font-semibold text-[#1B4D63] hover:underline cursor-pointer">Buka Ledger ERP</button>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                                <div class="space-y-2">
                                    <div class="flex justify-between text-xs">
                                        <label for="land-calc-cif" class="font-medium text-[#1F1D1A]">Nilai CIF / Unit (USD)</label>
                                        <span id="land-calc-cif-lbl" class="font-mono font-semibold text-[#1B4D63]">$100.000</span>
                                    </div>
                                    <input id="land-calc-cif" type="range" min="20000" max="500000" step="5000" value="100000" oninput="landUpdateTaxCalc()" class="w-full accent-[#1B4D63] cursor-pointer">
                                </div>
                                <div class="space-y-2">
                                    <div class="flex justify-between text-xs">
                                        <label for="land-calc-cnt" class="font-medium text-[#1F1D1A]">Volume Kontainer 40FT</label>
                                        <span id="land-calc-cnt-lbl" class="font-mono font-semibold text-[#1F1D1A]">5 Kontainer (10 TEUs)</span>
                                    </div>
                                    <input id="land-calc-cnt" type="range" min="1" max="30" step="1" value="5" oninput="landUpdateTaxCalc()" class="w-full accent-[#0F2942] cursor-pointer">
                                </div>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-px bg-[#DDD5C5] border border-[#DDD5C5] rounded-md overflow-hidden">
                            <div class="bg-[#FBF9F5] p-4">
                                <div class="text-[11px] font-medium text-[#756C5F]">Pajak Ditangguhkan</div>
                                <div id="land-calc-deferred" class="font-mono text-base sm:text-lg font-bold text-[#1B4D63] mt-1">Rp 1.480.000.000</div>
                            </div>
                            <div class="bg-[#FBF9F5] p-4">
                                <div class="text-[11px] font-medium text-[#756C5F]">Kas Awal THC &amp; PNBP</div>
                                <div id="land-calc-cash" class="font-mono text-base sm:text-lg font-bold text-[#1F1D1A] mt-1">Rp 11.750.000</div>
                            </div>
                            <div class="bg-[#FBF9F5] p-4">
                                <div class="text-[11px] font-medium text-[#756C5F]">Rincian Komponen</div>
                                <div id="land-calc-breakdown" class="font-mono text-[11px] text-[#3D372F] mt-1 space-y-0.5">
                                    <div>BM 5%: Rp 400.000.000</div>
                                    <div>PPN 11%: Rp 880.000.000</div>
                                    <div>PPh 22: Rp 200.000.000</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 6. BAND 04 — KETAHANAN INFRASTRUKTUR, KEAMANAN & AI SANDBOX -->
    <section id="landing-security" class="bg-[#F4EFE6] border-b border-[#DDD5C5] py-16 lg:py-24">
        <div class="max-w-[1360px] mx-auto px-5 sm:px-10">
            <div class="grid grid-cols-12 gap-10 items-center">
                <div class="col-span-12 lg:col-span-7 space-y-6">
                    <div class="font-mono text-xs font-semibold uppercase tracking-wider text-[#1B4D63]">
                        04 · Ketahanan Infrastruktur, Keamanan &amp; AI Agent
                    </div>
                    <h2 class="text-2xl sm:text-3xl font-bold tracking-tight text-[#1F1D1A] leading-snug">
                        Zero Data Loss Saat Gangguan Server, Tamper E-Seal, &amp; Lonjakan Trafik.
                    </h2>
                    <p class="text-[15px] text-[#544D44] leading-relaxed">
                        Sistem menjaga keutuhan transaksi melalui BCP Store-and-Forward (HTTP 202), Dead Letter Queue (DLQ), penandatanganan HMAC-SHA256, pemantauan GIS Geofencing, serta AI Agent What-If Sandbox sebelum eksekusi keputusan nyata.
                    </p>

                    <div class="space-y-3">
                        <div class="flex flex-wrap gap-2 text-xs">
                            <button id="land-res-btn-bcp" type="button" onclick="landSwitchResTab('bcp')" class="px-3 py-1.5 bg-[#1B4D63] text-white font-semibold rounded-md cursor-pointer">DLQ &amp; BCP 202</button>
                            <button id="land-res-btn-hmac" type="button" onclick="landSwitchResTab('hmac')" class="px-3 py-1.5 bg-[#FBF9F5] border border-[#C9BFA9] text-[#3D372F] hover:text-[#1F1D1A] font-medium rounded-md cursor-pointer">HMAC + Anti-Replay</button>
                            <button id="land-res-btn-eseal" type="button" onclick="landSwitchResTab('eseal')" class="px-3 py-1.5 bg-[#FBF9F5] border border-[#C9BFA9] text-[#3D372F] hover:text-[#1F1D1A] font-medium rounded-md cursor-pointer">IoT E-Seal &amp; GIS ±50m</button>
                            <button id="land-res-btn-ai" type="button" onclick="landSwitchResTab('ai')" class="px-3 py-1.5 bg-[#FBF9F5] border border-[#C9BFA9] text-[#3D372F] hover:text-[#1F1D1A] font-medium rounded-md cursor-pointer">AI What-If Sandbox</button>
                        </div>

                        <div id="land-res-detail" class="p-4 rounded-md border border-[#DDD5C5] bg-[#FBF9F5] text-[13px] leading-relaxed text-[#3D372F]">
                            Mode OFFLINE_BCP &amp; lonjakan trafik membungkus transaksi valid ke antrean Store-and-Forward (HTTP 202 BUFFERED), sementara error 403/422/503 masuk Dead Letter Queue untuk di-replay atau diganti Mode Darurat Override SPPB/NPE Ber-Audit SHA-256.
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center gap-4 pt-1">
                        <button type="button" onclick="app.switchPage('poc')" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-md bg-[#1B4D63] hover:bg-[#143B4D] text-white text-xs font-semibold transition cursor-pointer">
                            <span>Uji Gateway JSON &amp; BCP</span>
                            <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                        </button>
                        <button type="button" onclick="app.switchPage('ai'); setTimeout(()=>typeof aiSwitchConsoleMode==='function'&&aiSwitchConsoleMode('whatif'), 80);" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-md bg-[#FBF9F5] hover:bg-[#EFE9DE] border border-[#C9BFA9] text-[#1F1D1A] text-xs font-semibold transition cursor-pointer">
                            <span>Buka What-If Sandbox AI</span>
                        </button>
                    </div>
                </div>

                <div class="col-span-12 lg:col-span-5">
                    <div class="rounded-lg overflow-hidden border border-[#DDD5C5] bg-[#FBF9F5]">
                        <div class="aspect-[4/3] w-full overflow-hidden">
                            <img src="assets/img/landing/yard-ops.jpg"
                                alt="Reach stacker mengangkat kontainer 40FT di area yard"
                                class="w-full h-full object-cover object-center">
                        </div>
                        <div class="px-4 py-3 border-t border-[#DDD5C5] flex items-center justify-between text-xs text-[#544D44]">
                            <span>Penanganan Kontainer 40FT &amp; E-Seal JT701</span>
                            <span class="font-mono text-[11px] text-[#1F6B48]">ISO 6346 Verified</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 7. BAND 05 — TIM PENDIRI KELOMPOK 8 -->
    <section id="landing-team" class="bg-[#FBF9F5] border-b border-[#DDD5C5] py-16 lg:py-24">
        <div class="max-w-[1360px] mx-auto px-5 sm:px-10 space-y-10">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
                <div>
                    <div class="font-mono text-xs font-semibold uppercase tracking-wider text-[#1B4D63]">05 · Formasi Tim Kelompok 8</div>
                    <h2 class="text-2xl sm:text-3xl font-bold tracking-tight text-[#1F1D1A] mt-1">
                        Spesialisasi Rekayasa — PT Marunda Terminal Otomasi
                    </h2>
                </div>
                <div class="font-mono text-xs text-[#756C5F]">Dosen Pengampu: Dr. Tigor Franky, S.T., M.T.</div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-px bg-[#DDD5C5] border border-[#DDD5C5] rounded-lg overflow-hidden">
                <div class="bg-[#FBF9F5] p-6 sm:p-7 flex flex-col justify-between gap-4">
                    <div>
                        <div class="flex items-center justify-between font-mono text-[11px] text-[#756C5F]">
                            <span>01 · ARCHITECT &amp; QA</span>
                            <span class="px-2 py-0.5 rounded bg-[#EFE9DE] border border-[#DDD5C5] text-[#1F1D1A] font-semibold">24D507001027</span>
                        </div>
                        <h3 class="text-lg font-bold text-[#1F1D1A] mt-2">Syalom Jovanka Putri Wardono</h3>
                        <div class="text-xs font-semibold text-[#1B4D63] mt-0.5">Lead System Architect &amp; QA</div>
                        <p class="text-[13px] text-[#544D44] leading-relaxed mt-2">
                            Merancang arsitektur integrasi 5 sistem logistik secara menyeluruh dan memastikan kontrol kualitas (Quality Assurance) dari cetak biru proyek hingga verifikasi akhir.
                        </p>
                    </div>
                    <div class="pt-3 border-t border-[#DDD5C5] font-mono text-[11px] text-[#756C5F]">
                        Domain: Zero-Overlap 5-System Governance &amp; E2E Verification
                    </div>
                </div>

                <div class="bg-[#FBF9F5] p-6 sm:p-7 flex flex-col justify-between gap-4">
                    <div>
                        <div class="flex items-center justify-between font-mono text-[11px] text-[#756C5F]">
                            <span>02 · HARDWARE &amp; CAPEX</span>
                            <span class="px-2 py-0.5 rounded bg-[#EFE9DE] border border-[#DDD5C5] text-[#1F1D1A] font-semibold">24D507001024</span>
                        </div>
                        <h3 class="text-lg font-bold text-[#1F1D1A] mt-2">Riyu Abadi Samudra</h3>
                        <div class="text-xs font-semibold text-[#1B4D63] mt-0.5">Hardware &amp; Infrastructure Specialist</div>
                        <p class="text-[13px] text-[#544D44] leading-relaxed mt-2">
                            Menentukan spesifikasi perangkat keras lapangan (E-Seal JT701, sensor gerbang RFID &amp; weighbridge), tata letak peralatan fisik WCS/MHE, serta perhitungan CAPEX &amp; ROI.
                        </p>
                    </div>
                    <div class="pt-3 border-t border-[#DDD5C5] font-mono text-[11px] text-[#756C5F]">
                        Domain: IoT E-Seal Telemetry, WCS PLC Sensors &amp; CAPEX Analysis
                    </div>
                </div>

                <div class="bg-[#FBF9F5] p-6 sm:p-7 flex flex-col justify-between gap-4">
                    <div>
                        <div class="flex items-center justify-between font-mono text-[11px] text-[#756C5F]">
                            <span>03 · WMS &amp; ERP PROCESS</span>
                            <span class="px-2 py-0.5 rounded bg-[#EFE9DE] border border-[#DDD5C5] text-[#1F1D1A] font-semibold">24D507001021</span>
                        </div>
                        <h3 class="text-lg font-bold text-[#1F1D1A] mt-2">Maulana Malik Ibrahim</h3>
                        <div class="text-xs font-semibold text-[#1B4D63] mt-0.5">Software &amp; ERP Process Specialist</div>
                        <p class="text-[13px] text-[#544D44] leading-relaxed mt-2">
                            Merancang alur proses operasional Warehouse Management System (WMS 108-Lot), logika penagihan &amp; penangguhan pajak ERP, serta antarmuka fungsional PLB.
                        </p>
                    </div>
                    <div class="pt-3 border-t border-[#DDD5C5] font-mono text-[11px] text-[#756C5F]">
                        Domain: WMS 108-Lot Physics, ERP Deferred Tax &amp; UI Workflows
                    </div>
                </div>

                <div class="bg-[#FBF9F5] p-6 sm:p-7 flex flex-col justify-between gap-4">
                    <div>
                        <div class="flex items-center justify-between font-mono text-[11px] text-[#756C5F]">
                            <span>04 · API &amp; DATA INTEGRATION</span>
                            <span class="px-2 py-0.5 rounded bg-[#EFE9DE] border border-[#DDD5C5] text-[#1F1D1A] font-semibold">24D507001029</span>
                        </div>
                        <h3 class="text-lg font-bold text-[#1F1D1A] mt-2">Muhammad Saamii</h3>
                        <div class="text-xs font-semibold text-[#1B4D63] mt-0.5">Data Integration Specialist</div>
                        <p class="text-[13px] text-[#544D44] leading-relaxed mt-2">
                            Mengeksekusi arsitektur penghubung data melalui standar API/EDI (HMAC-SHA256, Anti-Replay Nonce, DLQ &amp; BCP Store-and-Forward) serta simulasi aliran data PoC.
                        </p>
                    </div>
                    <div class="pt-3 border-t border-[#DDD5C5] font-mono text-[11px] text-[#756C5F]">
                        Domain: JSON Gateway Security, CEISA H2H PoC &amp; BCP Recovery
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 8. CALM LIGHT CORPORATE FOOTER -->
    <footer class="bg-[#EFE9DE] text-[#544D44]">
        <div class="max-w-[1360px] mx-auto px-5 sm:px-10 py-12 space-y-10">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6 pb-8 border-b border-[#DDD5C5]">
                <div>
                    <div class="font-mono text-xs uppercase tracking-wider text-[#1B4D63] font-semibold">Siap Dioperasikan</div>
                    <h2 class="text-xl sm:text-2xl font-bold tracking-tight text-[#1F1D1A] mt-1">Mulai Simulasi Operasional PT Marunda Terminal Otomasi.</h2>
                </div>
                <div class="flex flex-wrap items-center gap-3 shrink-0">
                    <button type="button" onclick="window.plbLaunchFromLandingTour && window.plbLaunchFromLandingTour()"
                        class="px-4 py-2.5 rounded-md bg-[#FBF9F5] hover:bg-[#EAE3D5] border border-[#C9BFA9] text-[#1F1D1A] text-xs font-semibold transition cursor-pointer">
                        Mulai Panduan Demo (25 Tahap)
                    </button>
                    <button type="button" onclick="app.switchPage('dashboard')"
                        class="px-5 py-2.5 rounded-md bg-[#1B4D63] hover:bg-[#143B4D] text-white text-xs font-semibold transition cursor-pointer">
                        Masuk ke Portal Operasional
                    </button>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8 text-xs">
                <div class="space-y-2.5">
                    <div class="flex items-center gap-2">
                        <img src="assets/img/mto-logo.svg" alt="Logo MTO" class="w-6 h-6">
                        <span class="font-bold text-[#1F1D1A]">PT Marunda Terminal Otomasi</span>
                    </div>
                    <p class="text-[#756C5F] leading-relaxed">
                        Koridor Operasional Berikat: Terminal Peti Kemas Tanjung Priok – Tol Akses Koja – PLB Marunda, Jakarta Utara.
                    </p>
                </div>

                <div class="space-y-2">
                    <div class="font-semibold text-[#1F1D1A]">Modul Operasional</div>
                    <div class="flex flex-col gap-1.5 text-[#544D44]">
                        <button type="button" onclick="app.switchPage('dashboard')" class="text-left hover:text-[#1B4D63] cursor-pointer">Overview &amp; Exception Center</button>
                        <button type="button" onclick="app.switchPage('3d')" class="text-left hover:text-[#1B4D63] cursor-pointer">Live Yard 3D (Three.js)</button>
                        <button type="button" onclick="app.switchPage('operasional')" class="text-left hover:text-[#1B4D63] cursor-pointer">WMS 108-Lot, WCS &amp; TMS</button>
                        <button type="button" onclick="app.switchPage('erp')" class="text-left hover:text-[#1B4D63] cursor-pointer">ERP Keuangan &amp; Pajak PLB</button>
                    </div>
                </div>

                <div class="space-y-2">
                    <div class="font-semibold text-[#1F1D1A]">Kepabeanan &amp; Ketahanan</div>
                    <div class="flex flex-col gap-1.5 text-[#544D44]">
                        <button type="button" onclick="app.switchPage('customs')" class="text-left hover:text-[#1B4D63] cursor-pointer">CEISA 4.0 H2H &amp; PDF CODE128</button>
                        <button type="button" onclick="app.switchPage('poc')" class="text-left hover:text-[#1B4D63] cursor-pointer">Gateway JSON, DLQ &amp; BCP 202</button>
                        <button type="button" onclick="app.switchPage('security')" class="text-left hover:text-[#1B4D63] cursor-pointer">IoT E-Seal JT701 &amp; GIS Leaflet</button>
                        <button type="button" onclick="app.switchPage('ai')" class="text-left hover:text-[#1B4D63] cursor-pointer">AI Agent &amp; What-If Sandbox</button>
                    </div>
                </div>

                <div class="space-y-1.5 font-mono text-[11px] text-[#756C5F]">
                    <div class="font-sans text-xs font-semibold text-[#1F1D1A] mb-2">Spesifikasi Stack</div>
                    <div>Backend: PHP 8 + MySQL PDO</div>
                    <div>3D &amp; Chart: Three.js + Chart.js</div>
                    <div>GIS &amp; Docs: Leaflet + jsPDF + JsBarcode</div>
                    <div>AI Engine: Gemini Live / Groq / Ollama</div>
                </div>
            </div>

            <div class="pt-6 border-t border-[#DDD5C5] flex flex-col sm:flex-row sm:items-center justify-between gap-2 font-mono text-[11px] text-[#756C5F]">
                <div>© 2026 PT Marunda Terminal Otomasi (MTO) · Kelompok 8</div>
                <div>PLB·TOS v4.0 · Sistem Logistik Lintas Batas &amp; E-Seal Terintegrasi</div>
            </div>
        </div>
    </footer>
</div>

<script>
(function () {
    const FLOW_STEPS = {
        INBOUND: [
            { num: '01', title: 'Bongkar Beruntun STS-01 → Internal Truck', desc: 'Kapal feeder bersandar 1x di Dermaga Barat membawa tumpukan manifest. STS-01 membongkar kontainer bersegel ke truk INTERNAL_YARD.' },
            { num: '02', title: 'Portal Gate Scanner & Weighbridge', desc: 'Verifikasi ISO 6346 & deviasi berat <= 5% terhadap dokumen BC 2.3 tanpa membuka segel.' },
            { num: '03', title: 'Penimbunan Berikat Yard Blok A / Blok B', desc: 'RTG menumpuk kontainer di Blok A (Match) atau Karantina Blok B (Mismatch) secara akumulatif.' },
            { num: '04', title: 'CEISA 4.0 SPPB & Pelepasan E-Seal', desc: 'Saat Call-Off, ERP → CEISA menerbitkan SPPB Hijau; Petugas DJBC membuka E-Seal JT701 (Tahap 4B).' },
            { num: '05', title: 'Gate-Out Armada Eksternal', desc: 'Truk EXTERNAL_TMS keluar gerbang setelah validasi LIFO & status PAID ERP (bila Strict aktif).' }
        ],
        OUTBOUND: [
            { num: '01', title: 'Gate-In Eksternal & Manifes PEB', desc: 'Truk EXTERNAL_TMS masuk membawa status UNSEALED & menerbitkan PEB BC 3.0.' },
            { num: '02', title: 'Akumulasi Staging Yard Blok C (Ekspor)', desc: 'RTG menumpuk kontainer ekspor di Blok C agar beberapa kontainer terakumulasi siap muat.' },
            { num: '03', title: 'CEISA Terbitkan NPE Ekspor', desc: 'ERP → CEISA memverifikasi PEB dan menerbitkan Nota Pelayanan Ekspor (NPE_ISSUED).' },
            { num: '04', title: 'Pemasangan E-Seal JT701 DJBC', desc: 'Petugas Bea Cukai memasang & mengunci segel elektronik (LOCKED) sebelum jadwal pemuatan.' },
            { num: '05', title: 'Muat Slot Kapal Bertahap & Berlayar Saat Penuh', desc: 'STS-02 mengisi slot dek kapal (4/4 atau 8/8). Kapal baru berlayar setelah target manifest penuh.' }
        ]
    };

    const RES_TABS = {
        bcp: 'Mode OFFLINE_BCP & lonjakan trafik membungkus transaksi valid ke antrean Store-and-Forward (HTTP 202 BUFFERED), sementara error 403/422/503 masuk Dead Letter Queue untuk di-replay atau diganti Mode Darurat Override SPPB/NPE Ber-Audit SHA-256.',
        hmac: 'Setiap amplop pertukaran antar sistem wajib membawa signature HMAC-SHA256 kanonik, timestamp UTC (±300 detik), dan Anti-Replay Nonce yang tersimpan di MySQL api_used_nonces.',
        eseal: 'Sensor GPS E-Seal JT701 dipantau real-time pada Peta Geofencing Leaflet di koridor Tanjung Priok – Tol Koja – PLB Marunda (±50 meter) lengkap dengan deteksi tamper kabel & AI weather reroute.',
        ai: 'AI Agent ReAct (Gemini Live / Groq / Local Ollama) dilengkapi 8 tool operasional resmi, Guardrail HITL, serta What-If Sandbox Read-Only untuk menguji dampak Opsi A/B/C terhadap OTIF sebelum eksekusi.'
    };

    window.landSwitchFlowPreview = function (flow) {
        const mode = flow === 'OUTBOUND' ? 'OUTBOUND' : 'INBOUND';
        const bInb = document.getElementById('land-flow-btn-inb');
        const bOut = document.getElementById('land-flow-btn-out');
        if (bInb) bInb.className = mode === 'INBOUND' ? 'px-3 py-1.5 rounded bg-[#1B4D63] text-white font-semibold cursor-pointer' : 'px-3 py-1.5 rounded text-[#544D44] hover:text-[#1F1D1A] font-medium cursor-pointer';
        if (bOut) bOut.className = mode === 'OUTBOUND' ? 'px-3 py-1.5 rounded bg-[#1B4D63] text-white font-semibold cursor-pointer' : 'px-3 py-1.5 rounded text-[#544D44] hover:text-[#1F1D1A] font-medium cursor-pointer';
        const grid = document.getElementById('land-flow-steps-grid');
        if (!grid) return;
        grid.innerHTML = FLOW_STEPS[mode].map(s => `
            <div class="py-3.5 flex items-start gap-4">
                <span class="font-mono text-xs font-bold ${mode === 'INBOUND' ? 'text-[#1B4D63]' : 'text-[#1F6B48]'} shrink-0 w-7">${s.num}</span>
                <div class="min-w-0">
                    <div class="text-[13px] font-semibold text-[#1F1D1A]">${s.title}</div>
                    <div class="text-xs text-[#544D44] mt-0.5 leading-relaxed">${s.desc}</div>
                </div>
            </div>
        `).join('');
    };

    window.landSwitchResTab = function (key) {
        ['bcp', 'hmac', 'eseal', 'ai'].forEach(k => {
            const btn = document.getElementById('land-res-btn-' + k);
            if (!btn) return;
            btn.className = k === key
                ? 'px-3 py-1.5 bg-[#1B4D63] text-white font-semibold rounded-md cursor-pointer'
                : 'px-3 py-1.5 bg-[#FBF9F5] border border-[#C9BFA9] text-[#3D372F] hover:text-[#1F1D1A] font-medium rounded-md cursor-pointer';
        });
        const det = document.getElementById('land-res-detail');
        if (det) det.textContent = RES_TABS[key] || RES_TABS.bcp;
    };

    window.landUpdateTaxCalc = function () {
        const cifUsd = Number(document.getElementById('land-calc-cif')?.value || 100000);
        const cntCount = Number(document.getElementById('land-calc-cnt')?.value || 5);
        const rateIdr = 16000;
        const totalCifIdr = cifUsd * cntCount * rateIdr;
        const bm = Math.round(totalCifIdr * 0.05);
        const ppn = Math.round(totalCifIdr * 0.11);
        const pph = Math.round(totalCifIdr * 0.025);
        const deferredTotal = bm + ppn + pph;
        const cashInitial = cntCount * (1850000 + 500000);

        const setT = (id, v) => { const el = document.getElementById(id); if (el) el.textContent = v; };
        setT('land-calc-cif-lbl', '$' + cifUsd.toLocaleString('id-ID'));
        setT('land-calc-cnt-lbl', `${cntCount} Kontainer (${cntCount * 2} TEUs)`);
        setT('land-calc-deferred', 'Rp ' + deferredTotal.toLocaleString('id-ID'));
        setT('land-calc-cash', 'Rp ' + cashInitial.toLocaleString('id-ID'));
        const brkEl = document.getElementById('land-calc-breakdown');
        if (brkEl) {
            brkEl.innerHTML = `
                <div>BM 5%: Rp ${bm.toLocaleString('id-ID')}</div>
                <div>PPN 11%: Rp ${ppn.toLocaleString('id-ID')}</div>
                <div>PPh 22: Rp ${pph.toLocaleString('id-ID')}</div>
            `;
        }
    };

    window.renderLandingPageFromDb = function (dbData) {
        const db = dbData || window.INITIAL_DB_DATA || {};
        const sum = db.summary || {};
        const slots = db.yardSlots || [];
        const aiCfg = db.aiAgentSettings || {};
        const netMode = String(db.networkSimMode || sum.networkSimMode || 'NORMAL').toUpperCase();

        const setT = (id, v) => { const el = document.getElementById(id); if (el) el.textContent = v; };
        const yor = Number(sum.yorPct !== undefined ? sum.yorPct : (sum.yardCapacityPct || 0));
        const otif = Number(sum.otifPct !== undefined ? sum.otifPct : 100);
        const availTrk = sum.availableTrucks ?? 8;
        const totTrk = sum.totalTrucks ?? 8;
        const occSlots = sum.occupiedSlots ?? slots.filter(s => s.container_no && s.slot_status !== 'EMPTY').length;
        const totSlots = sum.totalSlots || slots.length || 108;

        setT('land-live-yor', `${yor.toFixed(1)}%`);
        setT('land-live-otif', `${otif.toFixed(1)}%`);
        setT('land-live-tms', `${availTrk}/${totTrk} Siap`);
        setT('land-live-slot-summary', `${occSlots} / ${totSlots} Lot Terisi · Mode: ${netMode}`);
        const prov = String(aiCfg.provider || 'gemini').toUpperCase();
        setT('land-live-ai-short', aiCfg.has_api_key ? `${prov} LIVE` : `${prov} RULE`);
    };

    window.plbLaunchFromLandingTour = function () {
        if (window.app && typeof app.switchPage === 'function') {
            app.switchPage('dashboard');
        }
        setTimeout(() => {
            if (typeof window.plbStartPresentationTour === 'function') {
                window.plbStartPresentationTour(0);
            }
        }, 120);
    };

    document.addEventListener('DOMContentLoaded', () => {
        landSwitchFlowPreview('INBOUND');
        landSwitchResTab('bcp');
        landUpdateTaxCalc();
        renderLandingPageFromDb();
    });
})();
</script>
