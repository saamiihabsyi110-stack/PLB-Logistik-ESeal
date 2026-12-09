<!-- PHASE 1: SHIPMENT / CONTAINER CASE MODAL (LIGHT MARITIME ENTERPRISE) -->
<div id="modal-case" class="fixed inset-0 z-[60] hidden bg-[#1F1D1A]/40 p-4 overflow-y-auto">
    <div class="max-w-7xl mx-auto my-6 bg-[#FBF9F5] border border-[#D4CAB6] rounded-lg shadow-xl overflow-hidden text-[#1F1D1A]">
        <div class="px-6 py-4 border-b border-[#DDD5C5] flex items-center justify-between bg-[#EFE9DE]">
            <div>
                <div class="text-[11px] uppercase tracking-wider font-mono font-semibold text-[#1B4D63]">PLB · SHIPMENT CASE</div>
                <h3 class="text-lg font-bold text-[#1F1D1A] mt-0.5">Container Operational Case</h3>
                <p class="text-xs text-[#756C5F] mt-0.5">Single source of truth untuk identitas, kepabeanan, dan perjalanan satu kontainer.</p>
            </div>
            <button type="button" onclick="app.closeModal('modal-case')" class="w-8 h-8 rounded-md bg-[#FBF9F5] hover:bg-[#EAE3D5] border border-[#C9BFA9] text-[#544D44] hover:text-[#1F1D1A] inline-flex items-center justify-center transition">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>
        <div data-case-body class="p-6 bg-[#FBF9F5]"></div>
    </div>
</div>

<!-- MODAL 1: TEAM PROFILE MODAL -->
<div id="modal-team" class="fixed inset-0 z-50 flex items-center justify-center bg-[#1F1D1A]/40 hidden p-4">
    <div class="bg-[#FBF9F5] max-w-lg w-full rounded-lg p-6 shadow-xl border border-[#D4CAB6] text-[#1F1D1A]">
        <div class="flex justify-between items-start pb-4 mb-4 border-b border-[#DDD5C5]">
            <div>
                <div class="text-[11px] font-mono uppercase tracking-wider text-[#1B4D63] font-semibold">PT Marunda Terminal Otomasi · Kelompok 8</div>
                <h3 class="text-base font-bold text-[#1F1D1A] mt-0.5">Formasi &amp; Spesialisasi Tim</h3>
                <p class="text-xs text-[#756C5F] mt-0.5">Dosen Pengampu: Dr. Tigor Franky, S.T., M.T.</p>
            </div>
            <button type="button" onclick="app.closeModal('modal-team')" class="w-8 h-8 rounded-md hover:bg-[#EAE3D5] text-[#756C5F] hover:text-[#1F1D1A] inline-flex items-center justify-center transition">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>
        <div class="divide-y divide-[#DDD5C5] text-xs mb-5">
            <div class="py-3 first:pt-0">
                <p class="font-semibold text-[#1F1D1A]">Syalom Jovanka Putri Wardono <span class="font-mono text-[#756C5F] font-normal">(24D507001027)</span></p>
                <p class="text-[#1B4D63] font-semibold text-[11px] mt-0.5">Lead System Architect &amp; QA</p>
                <p class="text-[#544D44] mt-0.5 leading-relaxed">Perancangan arsitektur integrasi 5 sistem logistik secara menyeluruh &amp; Quality Assurance.</p>
            </div>
            <div class="py-3">
                <p class="font-semibold text-[#1F1D1A]">Riyu Abadi Samudra <span class="font-mono text-[#756C5F] font-normal">(24D507001024)</span></p>
                <p class="text-[#1B4D63] font-semibold text-[11px] mt-0.5">Hardware &amp; Infrastructure Specialist</p>
                <p class="text-[#544D44] mt-0.5 leading-relaxed">Spesifikasi perangkat keras E-Seal JT701, sensor gerbang RFID/Weighbridge, tata letak alat &amp; CAPEX.</p>
            </div>
            <div class="py-3">
                <p class="font-semibold text-[#1F1D1A]">Maulana Malik Ibrahim <span class="font-mono text-[#756C5F] font-normal">(24D507001021)</span></p>
                <p class="text-[#1B4D63] font-semibold text-[11px] mt-0.5">Software &amp; ERP Process Specialist</p>
                <p class="text-[#544D44] mt-0.5 leading-relaxed">Alur operasional Warehouse Management System (WMS), ERP Billing &amp; antarmuka PLB.</p>
            </div>
            <div class="py-3 last:pb-0">
                <p class="font-semibold text-[#1F1D1A]">Muhammad Saamii <span class="font-mono text-[#756C5F] font-normal">(24D507001029)</span></p>
                <p class="text-[#1B4D63] font-semibold text-[11px] mt-0.5">Data Integration Specialist</p>
                <p class="text-[#544D44] mt-0.5 leading-relaxed">Arsitektur penghubung data melalui standar API/EDI CEISA 4.0 Bea Cukai &amp; simulasi PoC.</p>
            </div>
        </div>
        <button type="button" onclick="app.closeModal('modal-team')" class="w-full py-2 bg-[#1B4D63] hover:bg-[#143B4D] text-white rounded-md font-semibold text-xs transition">Tutup</button>
    </div>
</div>

<!-- MODAL 2: OFFICIAL DJBC CUSTOMS DOCUMENT (SPPB BC 2.3 & NPE BC 3.0) -->
<div id="modal-sppb" class="fixed inset-0 z-50 flex items-center justify-center bg-[#1F1D1A]/40 hidden p-4">
    <div class="bg-[#FBF9F5] text-[#1F1D1A] max-w-4xl w-full rounded-lg p-6 shadow-xl overflow-y-auto max-h-[92vh] border border-[#D4CAB6]">
        <div class="print:hidden pb-4 mb-4 border-b border-[#DDD5C5] flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="text-sm font-bold text-[#1F1D1A]">Dokumen Resmi Kepabeanan (DJBC)</h2>
                <p class="text-xs text-[#756C5F] mt-0.5">Format Standar Direktorat Jenderal Bea dan Cukai Kementerian Keuangan RI</p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <div class="bg-[#EAE3D5] p-1 rounded-md border border-[#DDD5C5] flex items-center text-xs">
                    <button id="btn-doc-tab-sppb" type="button" onclick="app.generateCustomsOfficialDoc('SPPB')" class="px-3 py-1.5 rounded font-semibold transition text-white bg-[#1B4D63] flex items-center gap-1.5">
                        <span>SPPB (BC 2.3 Impor)</span>
                    </button>
                    <button id="btn-doc-tab-npe" type="button" onclick="app.generateCustomsOfficialDoc('NPE')" class="px-3 py-1.5 rounded font-semibold transition text-[#544D44] hover:text-[#1F1D1A] flex items-center gap-1.5">
                        <span>NPE (BC 3.0 Ekspor)</span>
                    </button>
                </div>
                <button type="button" onclick="window.plbExportPdfCustoms && window.plbExportPdfCustoms(app.lastOfficialDocType || 'SPPB', app.lastOfficialDocContainerNo)" class="px-3.5 py-1.5 bg-[#1B4D63] hover:bg-[#143B4D] text-white rounded-md text-xs font-semibold transition inline-flex items-center gap-1.5">
                    <i data-lucide="file-down" class="w-3.5 h-3.5"></i>
                    <span>Unduh PDF</span>
                </button>
                <button type="button" onclick="window.print()" class="px-3.5 py-1.5 bg-[#FBF9F5] hover:bg-[#EFE9DE] border border-[#C9BFA9] text-[#1F1D1A] rounded-md text-xs font-semibold transition inline-flex items-center gap-1.5">
                    <i data-lucide="printer" class="w-3.5 h-3.5"></i>
                    <span>Cetak</span>
                </button>
                <button type="button" onclick="app.closeModal('modal-sppb')" class="w-8 h-8 rounded-md bg-[#FBF9F5] hover:bg-[#EAE3D5] border border-[#C9BFA9] text-[#756C5F] hover:text-[#1F1D1A] inline-flex items-center justify-center transition">
                    <i data-lucide="x" class="w-4 h-4"></i>
                </button>
            </div>
        </div>
        <div id="sppb-print-content" class="text-xs font-sans text-[#1F1D1A] bg-[#FBF9F5]"></div>
    </div>
</div>

<!-- MODAL 3: E-SEAL QR CODE -->
<div id="modal-eseal" class="fixed inset-0 z-50 flex items-center justify-center bg-[#1F1D1A]/40 hidden p-4">
    <div class="bg-[#FBF9F5] max-w-sm w-full rounded-lg p-6 shadow-xl text-center border border-[#D4CAB6] text-[#1F1D1A]">
        <h3 class="text-sm font-bold text-[#1F1D1A] mb-1">Verifikasi Digital E-Seal Kontainer</h3>
        <p class="text-xs text-[#756C5F] mb-4">Pindai QR ini melalui perangkat petugas pemeriksa pabean.</p>
        <div class="bg-[#FBF9F5] p-3 rounded-md border border-[#DDD5C5] inline-block mx-auto mb-3" id="qrcode-box"></div>
        <p id="modal-sscc-code" class="font-mono text-xs font-semibold text-[#1B4D63] mb-4 truncate">-</p>
        <button type="button" onclick="app.closeModal('modal-eseal')" class="w-full py-2 bg-[#1B4D63] hover:bg-[#143B4D] text-white rounded-md font-semibold text-xs transition">Selesai</button>
    </div>
</div>

<!-- MODAL 4: PAYLOAD JSON VIEWER (LIGHT DOCUMENTATION STYLE) -->
<div id="modal-payload" class="fixed inset-0 z-50 flex items-center justify-center bg-[#1F1D1A]/40 hidden p-4">
    <div class="bg-[#FBF9F5] max-w-xl w-full rounded-lg p-5 shadow-xl border border-[#D4CAB6] flex flex-col max-h-[85vh] text-[#1F1D1A]">
        <div class="flex justify-between items-center pb-3 mb-3 border-b border-[#DDD5C5]">
            <h3 class="text-sm font-bold text-[#1F1D1A] flex items-center gap-2">
                <i data-lucide="file-json" class="w-4 h-4 text-[#1B4D63]"></i>
                <span>CEISA 4.0 API EDIFACT / JSON Payload</span>
            </h3>
            <button type="button" onclick="app.closeModal('modal-payload')" class="w-7 h-7 rounded-md hover:bg-[#EAE3D5] text-[#756C5F] hover:text-[#1F1D1A] inline-flex items-center justify-center transition">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>
        <pre id="raw-payload-box" class="bg-[#EFE9DE] p-3.5 rounded-md border border-[#DDD5C5] text-xs font-mono text-[#1F1D1A] overflow-y-auto flex-grow leading-relaxed"></pre>
        <div class="mt-4 flex justify-end gap-2">
            <button type="button" onclick="app.copyPayload()" class="px-3.5 py-1.5 bg-[#1B4D63] hover:bg-[#143B4D] text-white rounded-md text-xs font-semibold inline-flex items-center gap-1.5 transition">
                <i data-lucide="copy" class="w-3.5 h-3.5"></i>
                <span>Salin JSON</span>
            </button>
            <button type="button" onclick="app.closeModal('modal-payload')" class="px-3.5 py-1.5 bg-[#FBF9F5] hover:bg-[#EFE9DE] border border-[#C9BFA9] text-[#3D372F] rounded-md text-xs font-semibold transition">Tutup</button>
        </div>
    </div>
</div>

<!-- MODAL 5: SOP PANDUAN LENGKAP ALUR SIMULASI -->
<div id="modal-sop-help" class="fixed inset-0 z-50 flex items-center justify-center bg-[#1F1D1A]/40 hidden p-4">
    <div class="bg-[#FBF9F5] max-w-2xl w-full rounded-lg p-6 shadow-xl border border-[#D4CAB6] flex flex-col max-h-[90vh] text-[#1F1D1A]">
        <div class="flex justify-between items-start border-b border-[#DDD5C5] pb-3.5 mb-4">
            <div>
                <div class="text-[11px] font-mono uppercase tracking-wider text-[#1B4D63] font-semibold">Standard Operating Procedure</div>
                <h3 class="text-base font-bold text-[#1F1D1A] mt-0.5">Panduan Alur Simulasi &amp; Aturan Kapal PLB</h3>
                <p class="text-xs text-[#756C5F] mt-0.5">Alur 5 Tahap Inbound (BC 2.3) &amp; Outbound (PEB BC 3.0) dengan Akumulasi Yard Multi-Kontainer</p>
            </div>
            <button type="button" onclick="app.closeSopHelpModal()" class="w-8 h-8 rounded-md hover:bg-[#EAE3D5] border border-[#DDD5C5] text-[#756C5F] hover:text-[#1F1D1A] inline-flex items-center justify-center transition">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>

        <div class="overflow-y-auto space-y-4 pr-1 text-xs text-[#3D372F] leading-relaxed">
            <div class="bg-[#EFE9DE] border border-[#DDD5C5] rounded-md p-3.5 grid sm:grid-cols-2 gap-3">
                <div>
                    <span class="font-semibold text-[#1F1D1A] block mb-1">1. Mode Terpandu Lintas Halaman (Default)</span>
                    <p class="text-xs text-[#544D44]">
                        Saat opsi <b>Pandu ke Dept</b> aktif, klik tahap pada panel 3D akan mengarahkan Anda langsung ke halaman departemen asli (WMS, CEISA 4.0, Audit Keamanan, ERP), lalu otomatis kembali memutar animasi 3D.
                    </p>
                </div>
                <div>
                    <span class="font-semibold text-[#1F1D1A] block mb-1">2. Akumulasi Yard &amp; Kapal Penuh</span>
                    <p class="text-xs text-[#544D44]">
                        Kontainer Inbound/Outbound menumpuk nyata di Yard Blok A, B, dan C. Pada Outbound, kapal <b>hanya berlayar saat slot target (4/4 atau 8/8) terisi penuh</b>. Pada Inbound, kapal tetap bersandar sampai seluruh manifest dek selesai dibongkar.
                    </p>
                </div>
            </div>

            <div class="divide-y divide-[#DDD5C5] border border-[#DDD5C5] rounded-md bg-[#FBF9F5]">
                <div class="p-3.5 flex gap-3">
                    <span class="font-mono text-xs font-bold text-[#1B4D63] w-5 shrink-0">01</span>
                    <div>
                        <div class="font-semibold text-[#1F1D1A]">Inbound 1: Bongkar Beruntun dari Kapal Bersandar (STS-01)</div>
                        <p class="text-xs text-[#544D44] mt-0.5">Kapal membawa tumpukan kontainer manifest di dek dan bersandar sekali di Dermaga Barat. STS-01 membongkar kontainer satu per satu ke truk internal tanpa membuka segel asal.</p>
                    </div>
                </div>
                <div class="p-3.5 flex gap-3">
                    <span class="font-mono text-xs font-bold text-[#1B4D63] w-5 shrink-0">02</span>
                    <div>
                        <div class="font-semibold text-[#1F1D1A]">Inbound 2: Portal Scanner Gate-In (RFID &amp; Weighbridge)</div>
                        <p class="text-xs text-[#544D44] mt-0.5">Verifikasi identitas ISO 6346 &amp; deviasi timbangan (maks. 5%) terhadap dokumen BC 2.3 tanpa membuka segel. Deviasi &gt; 5% otomatis memicu blokir dan pengalihan ke Karantina Blok B.</p>
                    </div>
                </div>
                <div class="p-3.5 flex gap-3">
                    <span class="font-mono text-xs font-bold text-[#1B4D63] w-5 shrink-0">03</span>
                    <div>
                        <div class="font-semibold text-[#1F1D1A]">Inbound 3: Penimbunan Berikat di Yard PLB (Blok A / Blok B)</div>
                        <p class="text-xs text-[#544D44] mt-0.5">RTG Crane menumpuk kontainer di slot WMS. Kontainer tetap terparkir di Yard PLB (menangguhkan bea masuk &amp; PDRI) sehingga operator dapat membongkar kontainer berikutnya terlebih dahulu.</p>
                    </div>
                </div>
                <div class="p-3.5 flex gap-3">
                    <span class="font-mono text-xs font-bold text-[#1B4D63] w-5 shrink-0">04</span>
                    <div>
                        <div class="font-semibold text-[#1F1D1A]">Inbound 4: CEISA 4.0 SPPB &amp; Pelepasan E-Seal (Unseal)</div>
                        <p class="text-xs text-[#544D44] mt-0.5">Saat importir meminta pengeluaran (Call-Off), petugas Bea Cukai menerbitkan SPPB Hijau di CEISA 4.0 lalu membuka segel elektronik JT701 di halaman Audit Keamanan.</p>
                    </div>
                </div>
                <div class="p-3.5 flex gap-3">
                    <span class="font-mono text-xs font-bold text-[#1B4D63] w-5 shrink-0">05</span>
                    <div>
                        <div class="font-semibold text-[#1F1D1A]">Inbound 5 (Gate-Out) &amp; Alur Outbound 5 Tahap</div>
                        <p class="text-xs text-[#544D44] mt-0.5">Inbound: Truk eksternal menjemput kontainer keluar gerbang. Outbound: (1) Gate-In PEB -&gt; (2) Parkir Blok C -&gt; (3) Terbit NPE -&gt; (4) Kunci E-Seal -&gt; (5) Muat ke Slot Dek Kapal hingga target kapasitas penuh, baru kapal berlayar.</p>
                    </div>
                </div>
            </div>

            <div class="bg-[#EFE9DE] border border-[#DDD5C5] rounded-md p-3 text-xs text-[#544D44]">
                <span class="font-semibold text-[#1F1D1A] block mb-1">Navigasi Kamera &amp; Mode Jalan Bebas (WASD)</span>
                Gunakan tombol preset kamera (Gate, Kapal, Yard, Truk) di bilah atas, atau aktifkan mode <b>Walk (WASD)</b> untuk berkeliling langsung di area terminal dengan keyboard WASD dan Spasi.
            </div>
        </div>

        <div class="mt-4 pt-3.5 border-t border-[#DDD5C5] flex justify-end">
            <button type="button" onclick="app.closeSopHelpModal()" class="px-4 py-2 bg-[#1B4D63] hover:bg-[#143B4D] text-white rounded-md text-xs font-semibold transition">
                Saya Mengerti
            </button>
        </div>
    </div>
</div>
