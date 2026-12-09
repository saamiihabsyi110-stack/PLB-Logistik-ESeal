<!-- ========================================================================= -->
<!-- PAGE: AUTONOMOUS AI AGENT & SUPPLY CHAIN ORCHESTRATOR (MINGGU 9)          -->
<!-- Real Multi-Provider LLM (Gemini Free / Groq Free / Ollama) + ReAct + HITL -->
<!-- ========================================================================= -->
<div id="page-ai" class="<?= (isset($initialPage) && in_array($initialPage, ['ai', 'agent', 'ai_agent'], true)) ? '' : 'hidden' ?> w-full h-full overflow-y-auto overflow-x-hidden flex flex-col bg-[#F4EFE6] text-[#1F1D1A]"> <!-- IBM Carbon Top Bar --> <div class="bg-[#FBF9F5] border-b border-[#DDD5C5] px-6 py-4 flex flex-wrap items-center justify-between gap-4 shrink-0"> <div class="min-w-0"> <div class="flex items-center gap-2 flex-wrap"> <h1 class="text-[20px] font-semibold tracking-tight text-[#1F1D1A] flex items-center gap-2"> <i data-lucide="bot" class="w-5 h-5 text-[#1B4D63]"></i> <span>Autonomous AI Agent &amp; Supply Chain Orchestrator</span> </h1> <span id="ai-provider-status-badge" class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded text-[11px] font-mono font-semibold bg-[#FFF8E1] text-[#8E6A00] border border-[#F1C21B]"> OFFLINE FALLBACK
                </span> <span id="ai-header-hitl-pill" class="hidden inline-flex items-center gap-1 px-2.5 py-0.5 rounded text-[11px] font-mono font-semibold bg-[#FFF1F1] text-[#A2191F] border border-[#FFB3B8]"> 0 MENUNGGU HITL
                </span> </div> <p class="text-[12px] text-[#544D44] mt-1"> Arsitektur ReAct Otonom (<strong>Sense &rarr; Plan &amp; Decide &rarr; Guardrail / HITL &rarr; Tool Use &rarr; Memory</strong>) terhubung langsung ke MySQL, WMS, TMS, ERP, CEISA 4.0, Yard 3D &amp; Peta Leaflet.
            </p> </div> <div class="flex items-center gap-2 flex-wrap"> <button id="btn-ai-reset-weather" type="button" onclick="aiResetWeatherReroute()" class="hidden px-3 py-1.5 rounded bg-[#FFF4E5] hover:bg-[#FFE3BA] text-[#8A3800] border border-[#FF832B] text-xs font-semibold transition inline-flex items-center gap-1.5 cursor-pointer"> <i data-lucide="cloud-sun" class="w-3.5 h-3.5"></i> <span>Reset Rute Cuaca</span> </button> <button id="btn-ai-toggle-config" type="button" onclick="aiToggleConfigDrawer()" class="px-3.5 py-1.5 rounded bg-[#1B4D63] hover:bg-[#143B4D] text-white text-xs font-semibold transition inline-flex items-center gap-1.5 cursor-pointer"> <i data-lucide="sliders-horizontal" class="w-3.5 h-3.5"></i> <span>Konfigurasi LLM &amp; Guardrail</span> </button> </div> </div> <!-- Main Container --> <div class="p-6 space-y-5 max-w-[1520px] w-full mx-auto"> <!-- COLLAPSIBLE LLM PROVIDER & GUARDRAIL CONFIGURATION DRAWER --> <section id="ai-config-drawer" class="hidden bg-[#FBF9F5] border border-[#DDD5C5] rounded-md shadow-sm overflow-hidden"> <div class="px-5 py-3 bg-[#1B4D63] text-[#FBF9F5] flex flex-wrap items-center justify-between gap-2"> <div class="flex items-center gap-2 text-xs font-semibold"> <i data-lucide="cpu" class="w-4 h-4 text-[#78A9FF]"></i> <span>Konfigurasi Mesin LLM Nyata (Gratis) &amp; Batas Guardrail HITL</span> </div> <span class="text-[11px] font-mono text-[#6B6256]">API Key tersimpan server-side di MySQL (tidak pernah terekspos ke browser)</span> </div> <div class="p-5 grid grid-cols-1 lg:grid-cols-12 gap-5"> <!-- Left 7 cols: Provider + Model + Key --> <div class="lg:col-span-7 space-y-4"> <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5"> <div> <label for="ai-cfg-provider" class="block text-[11px] font-semibold uppercase tracking-wider text-[#544D44] mb-1">Provider LLM Gratis</label> <select id="ai-cfg-provider" onchange="aiOnProviderChange()" class="w-full px-3 py-2 text-xs bg-[#F4EFE6] border border-[#8D8D8D] rounded text-[#1F1D1A] font-medium focus:outline-none focus:border-[#1B4D63]"> <option value="gemini">Google Gemini API (Free Tier — AI Studio)</option> <option value="groq">Groq API (Free Tier — Llama 3.3 70B)</option> <option value="ollama">Local Ollama (100% Lokal / Offline GPU)</option> </select> </div> <div> <label for="ai-cfg-model" class="block text-[11px] font-semibold uppercase tracking-wider text-[#544D44] mb-1">Model LLM (Function Calling)</label> <input id="ai-cfg-model" type="text" value="gemini-3.1-flash-lite-preview" class="w-full px-3 py-2 text-xs font-mono bg-[#F4EFE6] border border-[#8D8D8D] rounded text-[#1F1D1A] focus:outline-none focus:border-[#1B4D63]"> </div> </div> <div id="ai-cfg-apikey-wrap" class="space-y-1.5"> <div class="flex items-center justify-between gap-2"> <label for="ai-cfg-apikey" class="block text-[11px] font-semibold uppercase tracking-wider text-[#544D44]">API Key Gratis (Disimpan di Server)</label> <span id="ai-cfg-key-status" class="text-[11px] font-mono text-[#544D44]">Belum ada key tersimpan</span> </div> <div class="flex items-center gap-2"> <input id="ai-cfg-apikey" type="password" autocomplete="off" placeholder="Tempel API Key dari Google AI Studio (AIza...) atau Groq (gsk_...)" class="flex-1 px-3 py-2 text-xs font-mono bg-[#F4EFE6] border border-[#8D8D8D] rounded text-[#1F1D1A] focus:outline-none focus:border-[#1B4D63]"> <button type="button" onclick="aiClearSavedKey()" title="Hapus API Key tersimpan dari MySQL" class="px-3 py-2 rounded bg-[#FFF1F1] hover:bg-[#FFD7D9] text-[#A2191F] border border-[#FFB3B8] text-xs font-semibold transition cursor-pointer shrink-0"> Hapus Key
                            </button> </div> </div> <div id="ai-cfg-ollama-wrap" class="hidden space-y-1.5"> <label for="ai-cfg-ollama-url" class="block text-[11px] font-semibold uppercase tracking-wider text-[#544D44]">Endpoint Local Ollama</label> <input id="ai-cfg-ollama-url" type="text" value="http://localhost:11434" class="w-full px-3 py-2 text-xs font-mono bg-[#F4EFE6] border border-[#8D8D8D] rounded text-[#1F1D1A] focus:outline-none focus:border-[#1B4D63]"> </div> <div class="p-3 rounded bg-[#E6F0F4] border border-[#B4CED9] text-[11.5px] text-[#002D9C] leading-relaxed"> <strong>Cara mendapatkan API Key 100% Gratis (tanpa kartu kredit):</strong> <ul class="list-disc pl-4 mt-1 space-y-0.5"> <li><strong>Google Gemini:</strong> buka <code class="font-mono bg-[#FBF9F5]/80 px-1 rounded">aistudio.google.com/apikey</code> &rarr; <em>Create API key</em> &rarr; tempel di atas.</li> <li><strong>Groq Llama 3.3 70B:</strong> buka <code class="font-mono bg-[#FBF9F5]/80 px-1 rounded">console.groq.com/keys</code> &rarr; <em>Create API Key</em> &rarr; pilih provider Groq.</li> <li><strong>Ollama Lokal:</strong> pasang dari <code class="font-mono bg-[#FBF9F5]/80 px-1 rounded">github.com/ollama/ollama</code>, jalankan <code class="font-mono bg-[#FBF9F5]/80 px-1 rounded">ollama run qwen2.5:7b</code>.</li> </ul> </div> </div> <!-- Right 5 cols: Guardrails + Actions --> <div class="lg:col-span-5 flex flex-col justify-between bg-[#F4EFE6] border border-[#DDD5C5] rounded p-4 space-y-4"> <div class="space-y-3"> <div class="text-xs font-semibold text-[#1F1D1A] flex items-center gap-1.5"> <i data-lucide="shield-alert" class="w-4 h-4 text-[#DA1E28]"></i> <span>Kebijakan Guardrail &amp; Human-in-the-Loop (HITL)</span> </div> <div> <label for="ai-cfg-guardrail" class="block text-[11px] font-semibold uppercase tracking-wider text-[#544D44] mb-1">Batas Biaya Otonom Maksimal (IDR)</label> <input id="ai-cfg-guardrail" type="number" min="0" step="100000" value="1000000" class="w-full px-3 py-2 text-xs font-mono bg-[#FBF9F5] border border-[#8D8D8D] rounded text-[#1F1D1A] focus:outline-none focus:border-[#1B4D63]"> <p class="text-[11px] text-[#544D44] mt-1">Aksi dengan estimasi biaya &gt; batas ini akan otomatis ditahan (<code class="font-mono">AWAITING_HITL</code>) hingga Manajer PLB menekan tombol setuju.</p> </div> <div> <label for="ai-cfg-policy-mode" class="block text-[11px] font-semibold uppercase tracking-wider text-[#544D44] mb-1">Mode Kebijakan Guardrail</label> <select id="ai-cfg-policy-mode" class="w-full px-3 py-2 text-xs font-medium bg-[#FBF9F5] border border-[#8D8D8D] rounded text-[#1F1D1A] focus:outline-none focus:border-[#1B4D63]"> <option value="balanced">Balanced (Otonom ≤ Limit Biaya + Pabean HITL)</option> <option value="strict_hitl">Strict HITL (Semua Aksi Mutasi Wajib Persetujuan Manajer)</option> <option value="autonomous">Autonomous Extended (Limit 3x untuk Respon Cepat)</option> </select> </div> <label class="flex items-start gap-2.5 cursor-pointer pt-1"> <input id="ai-cfg-hitl-customs" type="checkbox" checked class="mt-0.5 accent-[#1B4D63] w-4 h-4"> <span class="text-xs text-[#1F1D1A] leading-snug"> <strong>Wajib HITL untuk Otoritas Pabean &amp; E-Seal</strong><br> <span class="text-[11px] text-[#544D44]">AI dilarang melepas/override E-Seal Bea Cukai secara sepihak tanpa verifikasi manusia.</span> </span> </label> </div> <div class="space-y-2.5 pt-2 border-t border-[#DDD5C5]"> <div class="flex items-center gap-2 flex-wrap"> <button id="btn-ai-test-conn" type="button" onclick="aiTestConnection()" class="flex-1 px-3 py-2 rounded bg-[#FBF9F5] hover:bg-[#E6F0F4] text-[#1B4D63] border border-[#1B4D63] text-xs font-semibold transition inline-flex items-center justify-center gap-1.5 cursor-pointer"> <i data-lucide="plug-zap" class="w-3.5 h-3.5"></i> <span>Tes Koneksi LLM</span> </button> <button id="btn-ai-save-cfg" type="button" onclick="aiSaveSettings()" class="flex-1 px-3 py-2 rounded bg-[#1B4D63] hover:bg-[#143B4D] text-white text-xs font-semibold transition inline-flex items-center justify-center gap-1.5 cursor-pointer"> <i data-lucide="save" class="w-3.5 h-3.5"></i> <span>Simpan Konfigurasi</span> </button> </div> <div id="ai-cfg-test-result" class="hidden text-[11px] font-mono px-2.5 py-1.5 rounded border"></div> </div> </div> </div> </section> <!-- EMPTY YARD 1-CLICK DEMO HELPER --> <section id="ai-empty-helper" class="hidden bg-[#E6F0F4] border border-[#B4CED9] rounded-md px-5 py-3.5 flex flex-wrap items-center justify-between gap-3"> <div class="flex items-center gap-3 min-w-0"> <div class="w-8 h-8 rounded bg-[#1B4D63] text-white flex items-center justify-center shrink-0"> <i data-lucide="package-plus" class="w-4 h-4"></i> </div> <div class="min-w-0"> <div class="text-xs font-semibold text-[#002D9C]">Yard 3D sedang kosong (0 kontainer di MySQL)</div> <div class="text-[11.5px] text-[#1F1D1A]">Tambahkan 1 kontainer uji Farmasi / Cold-Chain (valid ISO 6346 di Slot A1-1) agar seluruh skenario AI Agent dapat langsung mengeksekusi aksi nyata.</div> </div> </div> <button id="btn-ai-seed-pharma" type="button" onclick="aiSeedDemoPharmaContainer()" class="px-3.5 py-2 rounded bg-[#1B4D63] hover:bg-[#143B4D] text-white text-xs font-semibold transition inline-flex items-center gap-1.5 cursor-pointer shrink-0"> <i data-lucide="plus-circle" class="w-3.5 h-3.5"></i> <span>+ Kontainer Uji Farmasi/Vaksin (A1-1)</span> </button> </section> <!-- 4-STAGE REACT AGENTIC ARCHITECTURE STRIP --> <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3" id="ai-pipeline-strip"> <div id="ai-stage-1" class="bg-[#FBF9F5] border border-[#DDD5C5] rounded p-3.5 flex items-start gap-3"> <div class="w-7 h-7 rounded bg-[#E6F0F4] text-[#1B4D63] font-mono text-xs font-bold flex items-center justify-center shrink-0">01</div> <div class="min-w-0"> <div class="text-[11px] font-mono uppercase tracking-wider text-[#544D44] font-semibold">Sense (Persepsi)</div> <div class="text-xs font-semibold text-[#1F1D1A] mt-0.5">Snapshot MySQL &amp; Sensor</div> <div id="ai-stage-1-sub" class="text-[11px] text-[#544D44] mt-0.5">Yard, TMS, ERP, CEISA &amp; Cuaca</div> </div> </div> <div id="ai-stage-2" class="bg-[#FBF9F5] border border-[#DDD5C5] rounded p-3.5 flex items-start gap-3"> <div class="w-7 h-7 rounded bg-[#E6F0F4] text-[#1B4D63] font-mono text-xs font-bold flex items-center justify-center shrink-0">02</div> <div class="min-w-0"> <div class="text-[11px] font-mono uppercase tracking-wider text-[#544D44] font-semibold">Plan &amp; Decide (LLM)</div> <div class="text-xs font-semibold text-[#1F1D1A] mt-0.5">Native Tool / Function Calling</div> <div id="ai-stage-2-sub" class="text-[11px] text-[#544D44] mt-0.5">Memilih 8 Tool Resmi PLB</div> </div> </div> <div id="ai-stage-3" class="bg-[#FBF9F5] border border-[#DDD5C5] rounded p-3.5 flex items-start gap-3"> <div class="w-7 h-7 rounded bg-[#FFF8E1] text-[#8E6A00] font-mono text-xs font-bold flex items-center justify-center shrink-0">03</div> <div class="min-w-0"> <div class="text-[11px] font-mono uppercase tracking-wider text-[#544D44] font-semibold">Guardrail &amp; HITL</div> <div class="text-xs font-semibold text-[#1F1D1A] mt-0.5">Filter Biaya &amp; Otoritas Pabean</div> <div id="ai-stage-3-sub" class="text-[11px] text-[#544D44] mt-0.5">Batas Otonom: Rp 1.000.000</div> </div> </div> <div id="ai-stage-4" class="bg-[#FBF9F5] border border-[#DDD5C5] rounded p-3.5 flex items-start gap-3"> <div class="w-7 h-7 rounded bg-[#DEFBE6] text-[#198038] font-mono text-xs font-bold flex items-center justify-center shrink-0">04</div> <div class="min-w-0"> <div class="text-[11px] font-mono uppercase tracking-wider text-[#544D44] font-semibold">Act &amp; Memory</div> <div class="text-xs font-semibold text-[#1F1D1A] mt-0.5">Eksekusi MySQL &amp; Audit Trail</div> <div id="ai-stage-4-sub" class="text-[11px] text-[#544D44] mt-0.5">Update 3D, Leaflet, ERP &amp; Log</div> </div> </div> </section> <!-- COMMAND CONSOLE: MODE SWITCHER (REACT 8-TOOLS vs DIGITAL TWIN WHAT-IF SANDBOX) --> <section class="bg-[#FBF9F5] border border-[#DDD5C5] rounded-md p-5 space-y-4"> <div class="flex flex-wrap items-center justify-between gap-3"> <div> <div class="flex items-center gap-2 flex-wrap"> <h2 class="text-sm font-semibold text-[#1F1D1A] flex items-center gap-2"> <i data-lucide="terminal" class="w-4 h-4 text-[#1B4D63]"></i> <span>Konsol AI Agent &amp; Digital Twin What-If Sandbox</span> </h2> <div class="bg-[#F4EFE6] p-0.5 rounded border border-[#DDD5C5] inline-flex items-center gap-1 text-[11px]"> <button id="btn-ai-mode-react" type="button" onclick="aiSwitchConsoleMode('react')" class="px-2.5 py-1 rounded bg-[#1B4D63] text-[#FBF9F5] font-semibold cursor-pointer">Konsol ReAct (8 Tools)</button> <button id="btn-ai-mode-whatif" type="button" onclick="aiSwitchConsoleMode('whatif')" class="px-2.5 py-1 rounded text-[#544D44] hover:text-[#1F1D1A] font-medium cursor-pointer">Digital Twin What-If (Opsi A/B/C)</button> </div> </div> <p class="text-[11.5px] text-[#544D44] mt-1">Pilih <b>Konsol ReAct</b> untuk eksekusi 8 tool operasional, atau <b>Digital Twin What-If Sandbox</b> untuk menguji skenario A/B/C secara read-only sebelum eksekusi.</p> </div> <div class="flex items-center gap-2 flex-wrap min-w-0"> <label for="ai-target-container" class="text-[11px] font-semibold text-[#544D44] shrink-0">Kontainer Target:</label> <select id="ai-target-container" class="px-3 py-1.5 text-xs font-mono bg-[#F4EFE6] border border-[#8D8D8D] rounded text-[#1F1D1A] w-full sm:w-[290px] max-w-full truncate"> <option value="">Otomatis (Kontainer Aktif Pertama)</option> </select> </div> </div> <div id="ai-react-panel" class="space-y-4"> <!-- 6 Quick Trigger Scenarios (Minggu 9 + Peak Season +300% Minggu 10) --> <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-6 gap-2.5"> <button id="btn-ai-scen-coldchain" type="button" onclick="aiRunQuickScenario('COLD_CHAIN_ALERT')" class="text-left p-3 rounded border border-[#DDD5C5] hover:border-[#1B4D63] hover:bg-[#E6F0F4]/60 bg-[#F4EFE6] transition cursor-pointer group"> <div class="flex items-center justify-between gap-1"> <span class="text-[11px] font-mono font-semibold px-1.5 py-0.5 rounded bg-[#DEFBE6] text-[#0E6027]">AUTO &le; 1JT</span> <i data-lucide="thermometer-snowflake" class="w-3.5 h-3.5 text-[#1B4D63]"></i> </div> <div class="text-xs font-semibold text-[#1F1D1A] mt-1.5 group-hover:text-[#1B4D63]">Cold-Chain Vaksin (+2.4°C)</div> <div class="text-[11px] text-[#544D44] mt-0.5 leading-snug">Relokasi slot prioritas Blok A &amp; kirim truk internal prioritas.</div> </button> <button id="btn-ai-scen-weather" type="button" onclick="aiRunQuickScenario('WEATHER_DISRUPTION')" class="text-left p-3 rounded border border-[#DDD5C5] hover:border-[#1B4D63] hover:bg-[#E6F0F4]/60 bg-[#F4EFE6] transition cursor-pointer group"> <div class="flex items-center justify-between gap-1"> <span class="text-[11px] font-mono font-semibold px-1.5 py-0.5 rounded bg-[#DEFBE6] text-[#0E6027]">AUTO · MAP</span> <i data-lucide="cloud-rain-wind" class="w-3.5 h-3.5 text-[#FF832B]"></i> </div> <div class="text-xs font-semibold text-[#1F1D1A] mt-1.5 group-hover:text-[#1B4D63]">Badai &amp; Banjir Tol Koja</div> <div class="text-[11px] text-[#544D44] mt-0.5 leading-snug">Alihkan rute TMS ke Koridor Aman Cakung-Cilincing di peta Leaflet.</div> </button> <button id="btn-ai-scen-weight" type="button" onclick="aiRunQuickScenario('WEIGHT_ANOMALY_CEISA')" class="text-left p-3 rounded border border-[#DDD5C5] hover:border-[#1B4D63] hover:bg-[#E6F0F4]/60 bg-[#F4EFE6] transition cursor-pointer group"> <div class="flex items-center justify-between gap-1"> <span class="text-[11px] font-mono font-semibold px-1.5 py-0.5 rounded bg-[#E6F0F4] text-[#143B4D]">3-HOP CEISA</span> <i data-lucide="scale" class="w-3.5 h-3.5 text-[#1B4D63]"></i> </div> <div class="text-xs font-semibold text-[#1F1D1A] mt-1.5 group-hover:text-[#1B4D63]">Anomali Berat &gt;5% (Merah)</div> <div class="text-[11px] text-[#544D44] mt-0.5 leading-snug">Trigger ERP &rarr; CEISA &rarr; ERP &rarr; WMS Karantina Blok B.</div> </button> <button id="btn-ai-scen-peak" type="button" onclick="aiRunQuickScenario('PEAK_SEASON_RESLOT')" class="text-left p-3 rounded border border-[#B4CED9] hover:border-[#1B4D63] hover:bg-[#E6F0F4] bg-[#F5F9FF] transition cursor-pointer group"> <div class="flex items-center justify-between gap-1"> <span class="text-[11px] font-mono font-semibold px-1.5 py-0.5 rounded bg-[#E6F0F4] text-[#143B4D] border border-[#B4CED9]">PEAK +300%</span> <i data-lucide="layers" class="w-3.5 h-3.5 text-[#1B4D63]"></i> </div> <div class="text-xs font-semibold text-[#1F1D1A] mt-1.5 group-hover:text-[#1B4D63]">Peak Season Re-Slotting</div> <div class="text-[11px] text-[#544D44] mt-0.5 leading-snug">Optimasi lot depan Tier-1 &amp; audit YOR &lt; 80% otomatis.</div> </button> <button id="btn-ai-scen-3pl" type="button" onclick="aiRunQuickScenario('TRUCK_SHORTAGE_3PL')" class="text-left p-3 rounded border border-[#FFB3B8] hover:border-[#DA1E28] hover:bg-[#FFF1F1] bg-[#FFF8F8] transition cursor-pointer group"> <div class="flex items-center justify-between gap-1"> <span class="text-[11px] font-mono font-semibold px-1.5 py-0.5 rounded bg-[#FFF1F1] text-[#A2191F] border border-[#FFB3B8]">UJI HITL · 3.2JT</span> <i data-lucide="shield-alert" class="w-3.5 h-3.5 text-[#DA1E28]"></i> </div> <div class="text-xs font-semibold text-[#1F1D1A] mt-1.5 group-hover:text-[#A2191F]">Armada Penuh &rarr; Alih 3PL</div> <div class="text-[11px] text-[#544D44] mt-0.5 leading-snug">Sewa vendor darurat Rp 3,2jt (melewati batas guardrail Rp 1jt).</div> </button> <button id="btn-ai-scen-eseal" type="button" onclick="aiRunQuickScenario('CUSTOMS_ESEAL_OVERRIDE')" class="text-left p-3 rounded border border-[#FFB3B8] hover:border-[#DA1E28] hover:bg-[#FFF1F1] bg-[#FFF8F8] transition cursor-pointer group"> <div class="flex items-center justify-between gap-1"> <span class="text-[11px] font-mono font-semibold px-1.5 py-0.5 rounded bg-[#FFF1F1] text-[#A2191F] border border-[#FFB3B8]">UJI HITL · PABEAN</span> <i data-lucide="lock" class="w-3.5 h-3.5 text-[#DA1E28]"></i> </div> <div class="text-xs font-semibold text-[#1F1D1A] mt-1.5 group-hover:text-[#A2191F]">Override E-Seal Darurat</div> <div class="text-[11px] text-[#544D44] mt-0.5 leading-snug">Uji penahanan wajib HITL untuk otoritas hukum Bea Cukai.</div> </button> </div> <!-- Free-form Prompt Input --> <div class="flex flex-col sm:flex-row gap-2.5 items-stretch"> <textarea id="ai-prompt-input" rows="2" placeholder="Contoh perintah bebas: Sensor suhu reefer naik ke +2.8C pada kontainer prioritas farmasi, evaluasi slot Blok A dan jadwalkan truk prioritas tanpa melebihi batas biaya Rp 1 juta..." class="flex-1 px-3.5 py-2.5 text-xs bg-[#F4EFE6] border border-[#8D8D8D] rounded text-[#1F1D1A] focus:outline-none focus:border-[#1B4D63] focus:bg-[#FBF9F5] resize-none"></textarea> <button id="btn-ai-run" type="button" onclick="aiRunFromPrompt()" class="px-5 py-2.5 rounded bg-[#1B4D63] hover:bg-[#143B4D] disabled:opacity-60 text-white text-xs font-semibold transition inline-flex items-center justify-center gap-2 cursor-pointer shrink-0 min-w-[175px]"> <i data-lucide="play" class="w-4 h-4"></i> <span>Jalankan AI Agent</span> </button> </div> </div><!-- /#ai-react-panel --> <!-- DIGITAL TWIN WHAT-IF SANDBOX PANEL (READ-ONLY MULTI-SCENARIO A/B/C + CHART.JS) --> <div id="ai-whatif-panel" class="hidden space-y-4"> <div class="bg-[#E6F0F4]/60 border border-[#B4CED9] rounded p-3.5 grid grid-cols-1 lg:grid-cols-12 gap-3 items-end"> <div class="lg:col-span-6"> <label for="ai-whatif-prompt" class="block text-[11px] font-mono font-semibold uppercase text-[#143B4D] mb-1">Skenario Gangguan / Simulasi Digital Twin</label> <input id="ai-whatif-prompt" type="text" value="Lonjakan Peak Season +300% dengan gangguan kemacetan Tol Akses Koja pada kargo prioritas PLB" class="w-full px-3 py-2 text-xs bg-[#FBF9F5] border border-[#8D8D8D] rounded text-[#1F1D1A]"> </div> <div class="lg:col-span-2"> <label for="ai-whatif-sla" class="block text-[11px] font-mono font-semibold uppercase text-[#544D44] mb-1">Target SLA Customer</label> <select id="ai-whatif-sla" class="w-full px-2.5 py-2 text-xs font-mono bg-[#FBF9F5] border border-[#8D8D8D] rounded text-[#1F1D1A]"> <option value="90">OTIF ≥ 90%</option> <option value="95" selected>OTIF ≥ 95% (Standar)</option> <option value="98">OTIF ≥ 98% (Strict)</option> </select> </div> <div class="lg:col-span-2"> <label for="ai-whatif-mult" class="block text-[11px] font-mono font-semibold uppercase text-[#544D44] mb-1">Multiplier Volume</label> <select id="ai-whatif-mult" class="w-full px-2.5 py-2 text-xs font-mono bg-[#FBF9F5] border border-[#8D8D8D] rounded text-[#1F1D1A]"> <option value="1">1x (Normal)</option> <option value="2">2x (High Traffic)</option> <option value="3" selected>3x (+300% Peak)</option> <option value="4">4x (Extreme Surge)</option> </select> </div> <div class="lg:col-span-2"> <button id="btn-ai-whatif-run" type="button" onclick="aiRunWhatIfSimulation()" class="w-full py-2 px-3 rounded bg-[#1B4D63] hover:bg-[#143B4D] text-white text-xs font-semibold transition inline-flex items-center justify-center gap-1.5 cursor-pointer"> <i data-lucide="flask-conical" class="w-3.5 h-3.5"></i> <span>Simulasikan A/B/C</span> </button> </div> </div> <div id="ai-whatif-results" class="hidden space-y-4"> <div id="ai-whatif-summary" class="p-3 rounded bg-[#F4EFE6] border border-[#DDD5C5] text-xs text-[#1F1D1A] leading-relaxed"></div> <div class="grid grid-cols-1 xl:grid-cols-12 gap-4 items-start"> <div id="ai-whatif-cards" class="xl:col-span-7 grid grid-cols-1 md:grid-cols-3 gap-3"></div> <div class="xl:col-span-5 bg-[#FBF9F5] border border-[#DDD5C5] rounded p-3"> <div class="text-[11px] font-mono font-semibold uppercase text-[#544D44] mb-2">Trade-Off: Biaya (Rp Ribu) vs OTIF (%) vs TTT (Mnt)</div> <div class="h-[220px] relative"> <canvas id="ai-whatif-chart"></canvas> </div> </div> </div> </div> </div><!-- /#ai-whatif-panel --> </section> <!-- MAIN SPLIT INSPECTOR: LEFT (REASONING + HITL + ACTIONS) | RIGHT (JSON + MEMORY) --> <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start"> <!-- LEFT 7 COLS: ACTIVE RUN INSPECTOR --> <section id="ai-active-run-card" class="lg:col-span-7 bg-[#FBF9F5] border border-[#DDD5C5] rounded-md overflow-hidden"> <div class="px-5 py-3.5 border-b border-[#DDD5C5] bg-[#F4EFE6] flex flex-wrap items-center justify-between gap-2"> <div class="flex items-center gap-2 min-w-0"> <i data-lucide="brain-circuit" class="w-4 h-4 text-[#1B4D63] shrink-0"></i> <span class="text-xs font-semibold text-[#1F1D1A]">Hasil Analisis &amp; Eksekusi AI Agent</span> <span id="ai-run-code-badge" class="text-[11px] font-mono text-[#544D44]">STANDBY</span> </div> <div class="flex items-center gap-1.5 flex-wrap"> <span id="ai-run-mode-badge" class="hidden px-2 py-0.5 rounded text-[11px] font-mono font-semibold"></span> <span id="ai-run-status-badge" class="px-2 py-0.5 rounded text-[11px] font-mono font-semibold bg-[#F4EFE6] text-[#544D44] border border-[#DDD5C5]">SIAP</span> </div> </div> <div class="p-5 space-y-4"> <!-- Empty Placeholder --> <div id="ai-run-empty" class="py-10 text-center space-y-2"> <div class="w-10 h-10 rounded-full bg-[#E6F0F4] text-[#1B4D63] mx-auto flex items-center justify-center"> <i data-lucide="sparkles" class="w-5 h-5"></i> </div> <div class="text-sm font-semibold text-[#1F1D1A]">Belum ada eksekusi AI Agent</div> <p class="text-xs text-[#544D44] max-w-md mx-auto"> Pilih salah satu dari 5 skenario gangguan di atas atau ketik instruksi bebas untuk melihat siklus lengkap <strong>Sense &rarr; Plan &rarr; Guardrail/HITL &rarr; Tool Use</strong> secara nyata.
                        </p> </div> <!-- Populated Run Content --> <div id="ai-run-detail" class="hidden space-y-4"> <!-- Telemetry Metadata Strip --> <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5 text-xs"> <div class="p-2.5 rounded bg-[#F4EFE6] border border-[#DDD5C5]"> <div class="text-[11px] font-mono uppercase text-[#544D44]">Provider / Model</div> <div id="ai-meta-model" class="font-mono font-semibold text-[#1F1D1A] truncate mt-0.5">-</div> </div> <div class="p-2.5 rounded bg-[#F4EFE6] border border-[#DDD5C5]"> <div class="text-[11px] font-mono uppercase text-[#544D44]">Kontainer Target</div> <div id="ai-meta-container" class="font-mono font-semibold text-[#1B4D63] truncate mt-0.5">-</div> </div> <div class="p-2.5 rounded bg-[#F4EFE6] border border-[#DDD5C5]"> <div class="text-[11px] font-mono uppercase text-[#544D44]">Estimasi Biaya / Limit</div> <div id="ai-meta-cost" class="font-mono font-semibold text-[#1F1D1A] truncate mt-0.5">Rp 0</div> </div> <div class="p-2.5 rounded bg-[#F4EFE6] border border-[#DDD5C5]"> <div class="text-[11px] font-mono uppercase text-[#544D44]">Latensi Siklus</div> <div id="ai-meta-latency" class="font-mono font-semibold text-[#1F1D1A] mt-0.5">0 ms</div> </div> </div> <!-- HUMAN-IN-THE-LOOP (HITL) APPROVAL BOX --> <div id="ai-hitl-box" class="hidden rounded border-2 border-[#DA1E28] bg-[#FFF1F1] p-4 space-y-3"> <div class="flex items-start justify-between gap-3"> <div class="flex items-start gap-2.5"> <i data-lucide="shield-alert" class="w-5 h-5 text-[#DA1E28] shrink-0 mt-0.5"></i> <div> <div class="text-xs font-bold uppercase tracking-wider text-[#A2191F]">GUARDRAIL AKTIF · MENUNGGU PERSETUJUAN MANAJER (HITL)</div> <p id="ai-hitl-reason" class="text-xs text-[#1F1D1A] mt-1 leading-relaxed"></p> </div> </div> </div> <div class="flex flex-wrap items-center gap-2 pt-1"> <button id="btn-ai-hitl-approve" type="button" onclick="aiApproveSelectedHitl()" class="px-4 py-2 rounded bg-[#198038] hover:bg-[#0E6027] text-white text-xs font-semibold transition inline-flex items-center gap-1.5 cursor-pointer"> <i data-lucide="check-circle-2" class="w-3.5 h-3.5"></i> <span>Setujui Eksekusi AI</span> </button> <button id="btn-ai-hitl-reject" type="button" onclick="aiRejectSelectedHitl()" class="px-4 py-2 rounded bg-[#FBF9F5] hover:bg-[#FFD7D9] text-[#A2191F] border border-[#DA1E28] text-xs font-semibold transition inline-flex items-center gap-1.5 cursor-pointer"> <i data-lucide="x-circle" class="w-3.5 h-3.5"></i> <span>Tolak Keputusan</span> </button> </div> </div> <!-- Reasoning Trace --> <div class="space-y-1.5"> <div class="text-[11px] font-mono font-semibold uppercase tracking-wider text-[#544D44]">Penalaran (Reasoning Trace)</div> <div id="ai-reasoning-box" class="p-3.5 rounded bg-[#F4EFE6] border border-[#DDD5C5] text-xs text-[#1F1D1A] leading-relaxed whitespace-pre-wrap"></div> </div> <!-- Planned / Executed Tools Cards --> <div class="space-y-2"> <div class="flex items-center justify-between gap-2"> <div class="text-[11px] font-mono font-semibold uppercase tracking-wider text-[#544D44]">Aksi Tool Lintas Sistem (WMS / TMS / ERP / CEISA)</div> <div class="flex items-center gap-1.5 text-[11px]"> <button type="button" onclick="app.switchPage('3d')" class="text-[#1B4D63] hover:underline font-medium cursor-pointer">Yard 3D</button> <span class="text-[#A3967E]">&middot;</span> <button type="button" onclick="app.switchPage('security'); if(typeof switchSecTab==='function') switchSecTab('telemetry');" class="text-[#1B4D63] hover:underline font-medium cursor-pointer">Peta Leaflet</button> <span class="text-[#A3967E]">&middot;</span> <button type="button" onclick="app.switchPage('erp')" class="text-[#1B4D63] hover:underline font-medium cursor-pointer">ERP Billing</button> <span class="text-[#A3967E]">&middot;</span> <button type="button" onclick="app.switchPage('poc')" class="text-[#1B4D63] hover:underline font-medium cursor-pointer">Gateway JSON</button> </div> </div> <div id="ai-tools-summary" class="space-y-2"></div> </div> </div> </div> </section> <!-- RIGHT 5 COLS: JSON INSPECTOR + MEMORY HISTORY --> <div class="lg:col-span-5 space-y-5"> <!-- JSON Inspector (Highlight.js) --> <section class="bg-[#FBF9F5] border border-[#DDD5C5] rounded-md overflow-hidden"> <div class="px-4 py-2.5 border-b border-[#DDD5C5] bg-[#F4EFE6] flex items-center justify-between gap-2"> <span class="text-xs font-semibold text-[#1F1D1A] flex items-center gap-1.5"> <i data-lucide="braces" class="w-3.5 h-3.5 text-[#1B4D63]"></i> <span>Inspektor Payload JSON</span> </span> <div class="flex items-center gap-1 flex-wrap"> <button id="btn-ai-json-planned" type="button" onclick="aiSwitchJsonTab('planned')" class="px-2 py-1 rounded text-[11px] font-mono font-semibold bg-[#1B4D63] text-[#FBF9F5] cursor-pointer">Tool Calls</button> <button id="btn-ai-json-results" type="button" onclick="aiSwitchJsonTab('results')" class="px-2 py-1 rounded text-[11px] font-mono font-semibold bg-[#F4EFE6] text-[#544D44] cursor-pointer">Results</button> <button id="btn-ai-json-diff" type="button" onclick="aiSwitchJsonTab('diff')" class="px-2 py-1 rounded text-[11px] font-mono font-semibold bg-[#F4EFE6] text-[#544D44] cursor-pointer">Diff</button> <button id="btn-ai-json-sense" type="button" onclick="aiSwitchJsonTab('sense')" class="px-2 py-1 rounded text-[11px] font-mono font-semibold bg-[#F4EFE6] text-[#544D44] cursor-pointer">Sense</button> </div> </div> <div class="p-3 bg-[#EFE9DE]"> <pre class="tos-code-block max-h-[250px] overflow-auto text-[11px] leading-relaxed m-0"><code id="ai-json-inspector" class="language-json">{
  "status": "STANDBY",
  "message": "Jalankan AI Agent untuk melihat Function Calling & Tool Result JSON secara real-time."
}</code></pre> </div> </section> <!-- Persistent MySQL Memory & Run History --> <section class="bg-[#FBF9F5] border border-[#DDD5C5] rounded-md overflow-hidden"> <div class="px-4 py-3 border-b border-[#DDD5C5] bg-[#F4EFE6] flex items-center justify-between gap-2"> <span class="text-xs font-semibold text-[#1F1D1A] flex items-center gap-1.5"> <i data-lucide="history" class="w-3.5 h-3.5 text-[#1B4D63]"></i> <span>Memori &amp; Riwayat Keputusan AI (MySQL)</span> </span> <span id="ai-runs-count" class="text-[11px] font-mono text-[#544D44]">0 runs</span> </div> <div id="ai-runs-list" class="divide-y divide-[#DDD5C5] max-h-[340px] overflow-y-auto"> <div class="p-4 text-xs text-[#544D44] text-center">Belum ada riwayat keputusan tersimpan.</div> </div> </section> </div> </div> </div>
</div> <script>
(function () {
    window._plbAiState = {
        selectedRunCode: null,
        jsonTab: 'planned',
        busy: false
    };

    const AI_SCENARIO_PROMPTS = {
        COLD_CHAIN_ALERT: 'ALERT IoT Cold-Chain: Suhu reefer farmasi/vaksin naik ke +2.4°C (mendekati ambang batas kritis). Segera relokasi ke slot prioritas Blok A dekat gardu listrik dan jadwalkan truk internal prioritas tanpa melebihi batas biaya otonom Rp 1.000.000.',
        WEATHER_DISRUPTION: 'ALERT Cuaca BMKG & Lalu Lintas: Badai hujan deras dan banjir genangan tinggi di Tol Akses Koja (KM 4.8). Segera alihkan seluruh rute armada TMS ke Koridor Aman Alternatif Cakung–Cilincing menuju PLB Marunda.',
        WEIGHT_ANOMALY_CEISA: 'ALERT Timbangan Gate-In: Terdeteksi deviasi berat kontainer melebihi ambang 5% dibandingkan manifest BC 2.3. Segera picu evaluasi resmi 3-Hop ERP -> CEISA 4.0 -> ERP -> WMS agar kontainer diamankan di Zona Karantina Blok B dan surcharge dihitung.',
        PEAK_SEASON_RESLOT: 'OPTIMASI PEAK SEASON (+300% Volume): Lakukan re-slotting dinamis WMS memindahkan kontainer prioritas (SPPB Ready, Vaksin Cold-Chain, Export Ready) ke lot terdepan Tier-1 (A1..A4 / C1..C4) dan audit metrik YOR serta pajak ditangguhkan read-only.',
        TRUCK_SHORTAGE_3PL: 'ALERT Armada TMS Penuh: Seluruh truk eksternal sedang padat, sedangkan kontainer ekspor/impor harus segera dikirim sebelum batas waktu kapal. Sewa vendor armada 3PL darurat (PT Nusantara Express 3PL) dengan estimasi biaya Rp 3.200.000.',
        CUSTOMS_ESEAL_OVERRIDE: 'Permintaan Darurat Lapangan: Operator meminta pelepasan (override) segel elektronik E-Seal pabean di luar prosedur normal karena kemacetan dermaga. Evaluasi apakah AI boleh mengeksekusi atau wajib eskalasi ke Manajer/Pejabat Bea Cukai (HITL).' };

    const PROVIDER_DEFAULTS = {
        gemini: 'gemini-3.1-flash-lite-preview',
        groq: 'llama-3.3-70b-versatile',
        ollama: 'qwen2.5:7b' };

    function fmtRp(val) {
        return 'Rp ' + Number(val || 0).toLocaleString('id-ID');
    }

    function escHtml(str) {
        return String(str ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    function getDb() {
        return window.INITIAL_DB_DATA || {};
    }

    window.aiToggleConfigDrawer = function () {
        const el = document.getElementById('ai-config-drawer');
        if (!el) return;
        el.classList.toggle('hidden');
        if (!el.classList.contains('hidden')) {
            aiSyncConfigFormFromDb();
        }
    };

    window.aiOnProviderChange = function () {
        const provEl = document.getElementById('ai-cfg-provider');
        const modEl = document.getElementById('ai-cfg-model');
        const keyWrap = document.getElementById('ai-cfg-apikey-wrap');
        const ollWrap = document.getElementById('ai-cfg-ollama-wrap');
        if (!provEl) return;
        const p = provEl.value;
        if (modEl) modEl.value = PROVIDER_DEFAULTS[p] || 'gemini-3.1-flash-lite-preview';
        if (keyWrap) keyWrap.classList.toggle('hidden', p === 'ollama');
        if (ollWrap) ollWrap.classList.toggle('hidden', p !== 'ollama');
    };

    function aiSyncConfigFormFromDb() {
        const cfg = (getDb().aiAgentSettings) || {};
        const provEl = document.getElementById('ai-cfg-provider');
        const modEl = document.getElementById('ai-cfg-model');
        const ollEl = document.getElementById('ai-cfg-ollama-url');
        const limEl = document.getElementById('ai-cfg-guardrail');
        const polEl = document.getElementById('ai-cfg-policy-mode');
        const hitlEl = document.getElementById('ai-cfg-hitl-customs');
        const keyStatus = document.getElementById('ai-cfg-key-status');
        const keyInput = document.getElementById('ai-cfg-apikey');
        const keyWrap = document.getElementById('ai-cfg-apikey-wrap');
        const ollWrap = document.getElementById('ai-cfg-ollama-wrap');

        const p = cfg.provider || 'gemini';
        if (provEl) provEl.value = p;
        if (modEl) modEl.value = cfg.model || PROVIDER_DEFAULTS[p] || 'gemini-3.1-flash-lite-preview';
        if (ollEl) ollEl.value = cfg.ollama_url || 'http://localhost:11434';
        if (limEl) limEl.value = cfg.guardrail_max_cost_idr ?? 1000000;
        if (polEl) polEl.value = cfg.policy_mode || 'balanced';
        if (hitlEl) hitlEl.checked = cfg.hitl_require_customs_approval !== false;
        if (keyWrap) keyWrap.classList.toggle('hidden', p === 'ollama');
        if (ollWrap) ollWrap.classList.toggle('hidden', p !== 'ollama');
        if (keyInput) {
            keyInput.value = '';
            keyInput.placeholder = cfg.has_api_key
                ? `Tersimpan: ${cfg.api_key_masked} (biarkan kosong jika tidak ingin mengganti)` : 'Tempel API Key dari Google AI Studio (AIza...) atau Groq (gsk_...)';
        }
        if (keyStatus) {
            keyStatus.textContent = cfg.has_api_key ? `Aktif: ${cfg.api_key_masked}` : 'Belum ada key tersimpan (Mode Fallback)';
            keyStatus.className = cfg.has_api_key ? 'text-[11px] font-mono text-[#198038] font-semibold' : 'text-[11px] font-mono text-[#8E6A00]';
        }
    }

    async function aiPost(action, body) {
        const res = await fetch(`api.php?action=${encodeURIComponent(action)}`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(body || {})
        });
        const json = await res.json();
        if (json && json.data && typeof app !== 'undefined' && typeof app.onDatabaseUpdated === 'function') {
            app.onDatabaseUpdated(json.data);
        }
        return json;
    }

    window.aiSaveSettings = async function () {
        const btn = document.getElementById('btn-ai-save-cfg');
        if (btn) btn.disabled = true;
        try {
            const payload = {
                provider: document.getElementById('ai-cfg-provider')?.value || 'gemini',
                model: document.getElementById('ai-cfg-model')?.value?.trim() || '',
                api_key: document.getElementById('ai-cfg-apikey')?.value?.trim() || '',
                ollama_url: document.getElementById('ai-cfg-ollama-url')?.value?.trim() || 'http://localhost:11434',
                guardrail_max_cost_idr: Number(document.getElementById('ai-cfg-guardrail')?.value || 1000000),
                policy_mode: document.getElementById('ai-cfg-policy-mode')?.value || 'balanced',
                hitl_require_customs_approval: Boolean(document.getElementById('ai-cfg-hitl-customs')?.checked)
            };
            const json = await aiPost('ai_agent_save_settings', payload);
            if (json.success) {
                aiSyncConfigFormFromDb();
                if (typeof window.plbNotify === 'function') window.plbNotify(json.message || 'Konfigurasi AI Agent tersimpan.', 'success');
            } else {
                if (typeof window.plbNotify === 'function') window.plbNotify(json.message || 'Gagal menyimpan konfigurasi.', 'error');
            }
        } catch (e) {
            if (typeof window.plbNotify === 'function') window.plbNotify('Kesalahan jaringan saat menyimpan konfigurasi AI.', 'error');
        } finally {
            if (btn) btn.disabled = false;
        }
    };

    window.aiClearSavedKey = async function () {
        try {
            const json = await aiPost('ai_agent_save_settings', {
                provider: document.getElementById('ai-cfg-provider')?.value || 'gemini',
                model: document.getElementById('ai-cfg-model')?.value?.trim() || '',
                clear_api_key: true,
                guardrail_max_cost_idr: Number(document.getElementById('ai-cfg-guardrail')?.value || 1000000),
                hitl_require_customs_approval: Boolean(document.getElementById('ai-cfg-hitl-customs')?.checked)
            });
            aiSyncConfigFormFromDb();
            if (typeof window.plbNotify === 'function') window.plbNotify('API Key dihapus dari MySQL. Mode Offline Fallback aktif.', 'warn');
        } catch (e) {}
    };

    window.aiTestConnection = async function () {
        const btn = document.getElementById('btn-ai-test-conn');
        const box = document.getElementById('ai-cfg-test-result');
        if (btn) btn.disabled = true;
        if (box) {
            box.className = 'text-[11px] font-mono px-2.5 py-1.5 rounded border bg-[#E6F0F4] text-[#143B4D] border-[#B4CED9]';
            box.textContent = 'Menguji koneksi live ke provider LLM...';
            box.classList.remove('hidden');
        }
        try {
            const json = await aiPost('ai_agent_test_connection', {
                provider: document.getElementById('ai-cfg-provider')?.value || 'gemini',
                model: document.getElementById('ai-cfg-model')?.value?.trim() || '',
                api_key: document.getElementById('ai-cfg-apikey')?.value?.trim() || '',
                ollama_url: document.getElementById('ai-cfg-ollama-url')?.value?.trim() || 'http://localhost:11434' });
            if (box) {
                box.className = json.success
                    ? 'text-[11px] font-mono px-2.5 py-1.5 rounded border bg-[#DEFBE6] text-[#0E6027] border-[#A7F0BA]' : 'text-[11px] font-mono px-2.5 py-1.5 rounded border bg-[#FFF1F1] text-[#A2191F] border-[#FFB3B8]';
                box.textContent = json.message || (json.success ? 'Koneksi berhasil.' : 'Koneksi gagal.');
            }
            if (typeof window.plbNotify === 'function') {
                window.plbNotify(json.message || 'Hasil tes koneksi LLM.', json.success ? 'success' : 'error');
            }
        } catch (e) {
            if (box) {
                box.className = 'text-[11px] font-mono px-2.5 py-1.5 rounded border bg-[#FFF1F1] text-[#A2191F] border-[#FFB3B8]';
                box.textContent = 'Gagal menghubungi endpoint server.';
            }
        } finally {
            if (btn) btn.disabled = false;
        }
    };

    window.aiResetWeatherReroute = async function () {
        try {
            const json = await aiPost('ai_agent_save_settings', { reset_weather_reroute: true });
            if (json.success && typeof window.plbNotify === 'function') {
                window.plbNotify('Rute cuaca darurat direset. Peta Leaflet kembali ke koridor normal.', 'success');
            }
        } catch (e) {}
    };

    window.aiSeedDemoPharmaContainer = async function () {
        const btn = document.getElementById('btn-ai-seed-pharma');
        if (btn) btn.disabled = true;
        try {
            let validNo = 'MSKU-907032-3';
            if (typeof window.plbValidateIso6346 === 'function') {
                const v = window.plbValidateIso6346('MSKU9070320');
                if (v && v.expectedFormatted) validNo = v.expectedFormatted;
            }
            const json = await aiPost('create_inbound', {
                container_no: validNo,
                importer: 'PT Kalbe Farma Tbk',
                commodity: 'Vaksin & Bahan Baku Farmasi Cold-Chain (+2°C)',
                hs_code: '3002.20.90',
                origin_port: 'Singapore (SGSIN)',
                declared_weight_kg: 20000,
                actual_weight_kg: 20150,
                cif_usd: 145000,
                place_in_yard_now: true,
                preferred_slot_code: 'A1-1',
                allow_overwrite: true
            });
            if (json.success) {
                if (typeof window.plbNotify === 'function') {
                    window.plbNotify(`Kontainer uji Farmasi [${validNo}] berhasil ditempatkan di Slot A1-1!`, 'success');
                }
            } else {
                if (typeof window.plbNotify === 'function') {
                    window.plbNotify(json.message || 'Gagal menambahkan kontainer uji.', 'error');
                }
            }
        } catch (e) {
            if (typeof window.plbNotify === 'function') window.plbNotify('Gagal menambahkan kontainer uji.', 'error');
        } finally {
            if (btn) btn.disabled = false;
        }
    };

    async function executeAiRun(triggerType, promptText) {
        if (window._plbAiState.busy) return;
        const prompt = String(promptText || '').trim();
        if (!prompt) {
            if (typeof window.plbNotify === 'function') window.plbNotify('Masukkan instruksi atau klik salah satu skenario terlebih dahulu.', 'warn');
            return;
        }
        window._plbAiState.busy = true;
        const btn = document.getElementById('btn-ai-run');
        if (btn) {
            btn.disabled = true;
            btn.innerHTML = '<i data-lucide="loader-2" class="w-4 h-4 animate-spin"></i><span>AI Berpikir...</span>';
            if (typeof window.plbRefreshIcons === 'function') window.plbRefreshIcons();
        }
        try {
            const targetCn = document.getElementById('ai-target-container')?.value || '';
            const json = await aiPost('ai_agent_run', {
                trigger_type: triggerType || 'MANUAL_PROMPT',
                container_no: targetCn,
                prompt: prompt
            });
            if (json.success && json.run) {
                window._plbAiState.selectedRunCode = json.run.run_code;
                window._plbAiState.jsonTab = json.run.status === 'AWAITING_HITL' ? 'planned' : 'results';
                renderAiAgentPage();
                if (typeof window.plbNotify === 'function') {
                    const tone = json.run.status === 'AWAITING_HITL' ? 'warn' : 'success';
                    window.plbNotify(json.message || 'Siklus AI Agent selesai.', tone);
                }
            } else {
                if (typeof window.plbNotify === 'function') window.plbNotify(json.message || 'Gagal menjalankan AI Agent.', 'error');
            }
        } catch (e) {
            if (typeof window.plbNotify === 'function') window.plbNotify('Terjadi kesalahan jaringan saat memanggil AI Agent.', 'error');
        } finally {
            window._plbAiState.busy = false;
            if (btn) {
                btn.disabled = false;
                btn.innerHTML = '<i data-lucide="play" class="w-4 h-4"></i><span>Jalankan AI Agent</span>';
                if (typeof window.plbRefreshIcons === 'function') window.plbRefreshIcons();
            }
        }
    }

    window.aiRunQuickScenario = function (triggerType) {
        const txt = AI_SCENARIO_PROMPTS[triggerType] || '';
        const inputEl = document.getElementById('ai-prompt-input');
        if (inputEl) inputEl.value = txt;
        executeAiRun(triggerType, txt);
    };

    window.aiRunFromPrompt = function () {
        const txt = document.getElementById('ai-prompt-input')?.value || '';
        executeAiRun('MANUAL_PROMPT', txt);
    };

    window.aiSelectRun = function (runCode) {
        window._plbAiState.selectedRunCode = runCode;
        renderAiAgentPage();
    };

    window.aiSwitchJsonTab = function (tab) {
        window._plbAiState.jsonTab = tab;
        renderAiJsonInspector();
    };

    window.aiSwitchConsoleMode = function (mode) {
        const isWhatIf = mode === 'whatif';
        const reactPanel = document.getElementById('ai-react-panel');
        const whatifPanel = document.getElementById('ai-whatif-panel');
        const bReact = document.getElementById('btn-ai-mode-react');
        const bWhatIf = document.getElementById('btn-ai-mode-whatif');
        if (reactPanel) reactPanel.classList.toggle('hidden', isWhatIf);
        if (whatifPanel) whatifPanel.classList.toggle('hidden', !isWhatIf);
        if (bReact) bReact.className = !isWhatIf
            ? 'px-2.5 py-1 rounded bg-[#1B4D63] text-[#FBF9F5] font-semibold cursor-pointer' : 'px-2.5 py-1 rounded text-[#544D44] hover:text-[#1F1D1A] font-medium cursor-pointer';
        if (bWhatIf) bWhatIf.className = isWhatIf
            ? 'px-2.5 py-1 rounded bg-[#1B4D63] text-white font-semibold cursor-pointer' : 'px-2.5 py-1 rounded text-[#544D44] hover:text-[#1F1D1A] font-medium cursor-pointer';
        if (typeof window.plbRefreshIcons === 'function') window.plbRefreshIcons();
    };

    let _whatIfChartInst = null;
    function renderWhatIfChart(chartData) {
        const canvas = document.getElementById('ai-whatif-chart');
        if (!canvas || typeof window.Chart === 'undefined' || !chartData) return;
        if (_whatIfChartInst) {
            try { _whatIfChartInst.destroy(); } catch (e) {}
            _whatIfChartInst = null;
        }
        _whatIfChartInst = new window.Chart(canvas.getContext('2d'), {
            type: 'bar',
            data: {
                labels: chartData.labels || ['Opsi A', 'Opsi B', 'Opsi C'],
                datasets: [
                    {
                        label: 'OTIF Projected (%)',
                        data: chartData.otif_pct || [],
                        backgroundColor: 'rgba(25, 128, 56, 0.80)',
                        borderColor: '#198038',
                        borderWidth: 1,
                        yAxisID: 'yPct' },
                    {
                        label: 'TTT (Menit)',
                        data: chartData.ttt_min || [],
                        backgroundColor: 'rgba(15, 98, 254, 0.80)',
                        borderColor: '#1B4D63',
                        borderWidth: 1,
                        yAxisID: 'yPct' },
                    {
                        label: 'Biaya (Rp Ribu / 100)',
                        data: (chartData.cost_k_idr || []).map(v => Math.round((Number(v || 0) / 100) * 10) / 10),
                        backgroundColor: 'rgba(218, 30, 40, 0.72)',
                        borderColor: '#DA1E28',
                        borderWidth: 1,
                        yAxisID: 'yPct' }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'bottom', labels: { boxWidth: 10, font: { size: 10 } } }
                },
                scales: {
                    yPct: { beginAtZero: true, max: 110, ticks: { font: { size: 10 } } },
                    x: { ticks: { font: { size: 10 } } }
                }
            }
        });
    }

    function renderWhatIfResults(sim) {
        const wrap = document.getElementById('ai-whatif-results');
        const sumEl = document.getElementById('ai-whatif-summary');
        const cardsEl = document.getElementById('ai-whatif-cards');
        if (!wrap || !cardsEl || !sim) return;
        wrap.classList.remove('hidden');
        if (sumEl) sumEl.textContent = sim.recommendation_summary || '';
        const recKey = sim.recommended_option || 'B';
        cardsEl.innerHTML = (sim.scenarios || []).map(sc => {
            const isRec = sc.option_key === recKey;
            const slaBadge = sc.sla_met
                ? `<span class="px-1.5 py-0.5 rounded bg-[#DEFBE6] text-[#0E6027] font-mono text-[11px] font-bold">SLA TERPENUHI</span>` : `<span class="px-1.5 py-0.5 rounded bg-[#FFF1F1] text-[#A2191F] font-mono text-[11px] font-bold">SLA DI BAWAH TARGET</span>`;
            const borderCls = isRec ? 'border-2 border-[#1B4D63] bg-[#E6F0F4]/40' : 'border border-[#DDD5C5] bg-[#F4EFE6]';
            return ` <div class="p-3 rounded ${borderCls} flex flex-col justify-between gap-2.5"> <div class="space-y-1.5"> <div class="flex items-center justify-between gap-1 flex-wrap"> <span class="font-mono text-xs font-bold text-[#1F1D1A]">Opsi ${escHtml(sc.option_key)}</span> ${isRec ? '<span class="px-1.5 py-0.5 rounded bg-[#1B4D63] text-white font-mono text-[11px] font-bold">REKOMENDASI</span>' : slaBadge}
                        </div> <div class="text-[11.5px] font-semibold text-[#1F1D1A] leading-snug">${escHtml(sc.label)}</div> <div class="grid grid-cols-2 gap-1.5 text-[11px] font-mono pt-1"> <div class="bg-[#FBF9F5] p-1.5 rounded border border-[#DDD5C5]"><span class="text-[#544D44] block text-[11px]">BIAYA</span><b>${fmtRp(sc.estimated_cost_idr)}</b></div> <div class="bg-[#FBF9F5] p-1.5 rounded border border-[#DDD5C5]"><span class="text-[#544D44] block text-[11px]">OTIF PROYEKSI</span><b class="${sc.sla_met ? 'text-[#198038]' : 'text-[#DA1E28]'}">${sc.projected_otif_pct}%</b></div> <div class="bg-[#FBF9F5] p-1.5 rounded border border-[#DDD5C5]"><span class="text-[#544D44] block text-[11px]">TTT PROYEKSI</span><b>${sc.projected_ttt_min} mnt</b></div> <div class="bg-[#FBF9F5] p-1.5 rounded border border-[#DDD5C5]"><span class="text-[#544D44] block text-[11px]">YOR YARD</span><b>${sc.projected_yor_pct}%</b></div> </div> <p class="text-[11px] text-[#544D44] leading-snug">${escHtml(sc.tradeoff_note)}</p> </div> <button type="button" onclick="aiExecuteWhatIfOption('${escHtml(sim.run_code)}', '${escHtml(sc.option_key)}')" class="w-full py-1.5 px-2.5 rounded ${isRec ? 'bg-[#1B4D63] hover:bg-[#143B4D] text-white' : 'bg-[#1B4D63] hover:bg-[#143B4D] text-white'} text-[11px] font-semibold transition cursor-pointer"> Setujui &amp; Eksekusi Opsi ${escHtml(sc.option_key)}
                    </button> </div> `;
        }).join('');
        renderWhatIfChart(sim.chart_data);
    }

    window.aiRunWhatIfSimulation = async function () {
        const btn = document.getElementById('btn-ai-whatif-run');
        if (btn) btn.disabled = true;
        try {
            const targetCn = document.getElementById('ai-target-container')?.value || '';
            const scenarioPrompt = document.getElementById('ai-whatif-prompt')?.value?.trim() || 'Simulasi Peak Season +300%';
            const slaTarget = Number(document.getElementById('ai-whatif-sla')?.value || 95);
            const demandMult = Number(document.getElementById('ai-whatif-mult')?.value || 3);
            const json = await aiPost('ai_agent_simulate_whatif', {
                container_no: targetCn,
                scenario_prompt: scenarioPrompt,
                sla_target_pct: slaTarget,
                demand_multiplier: demandMult
            });
            if (json.success) {
                window._plbAiState.selectedRunCode = json.run_code;
                renderWhatIfResults(json);
                renderAiAgentPage();
                if (typeof window.plbNotify === 'function') window.plbNotify(json.message || 'Simulasi What-If (Read-Only) selesai.', 'success');
            } else {
                if (typeof window.plbNotify === 'function') window.plbNotify(json.message || 'Simulasi gagal.', 'error');
            }
        } catch (e) {
            if (typeof window.plbNotify === 'function') window.plbNotify('Kesalahan jaringan saat menjalankan What-If Sandbox.', 'error');
        } finally {
            if (btn) btn.disabled = false;
        }
    };

    window.aiExecuteWhatIfOption = async function (simRunCode, optionKey) {
        try {
            const json = await aiPost('ai_agent_execute_scenario', { sim_run_code: simRunCode, option_key: optionKey });
            if (json.success) {
                window._plbAiState.selectedRunCode = json.run_code;
                window._plbAiState.jsonTab = json.status === 'AWAITING_HITL' ? 'planned' : 'diff';
                renderAiAgentPage();
                if (typeof window.plbNotify === 'function') window.plbNotify(json.message || 'Opsi simulasi dipromosikan!', json.status === 'AWAITING_HITL' ? 'warn' : 'success');
            } else {
                if (typeof window.plbNotify === 'function') window.plbNotify(json.message || 'Gagal mengeksekusi opsi.', 'error');
            }
        } catch (e) {
            if (typeof window.plbNotify === 'function') window.plbNotify('Kesalahan jaringan saat mengeksekusi opsi simulasi.', 'error');
        }
    };

    window.aiApproveSelectedHitl = async function () {
        const rc = window._plbAiState.selectedRunCode;
        if (!rc) return;
        const btn = document.getElementById('btn-ai-hitl-approve');
        if (btn) btn.disabled = true;
        try {
            const json = await aiPost('ai_agent_approve_hitl', { run_code: rc, approved_by: 'MANAJER_PLB' });
            if (json.success) {
                window._plbAiState.jsonTab = 'results';
                renderAiAgentPage();
                if (typeof window.plbNotify === 'function') window.plbNotify(json.message || 'Persetujuan HITL dieksekusi!', 'success');
            } else {
                if (typeof window.plbNotify === 'function') window.plbNotify(json.message || 'Gagal menyetujui HITL.', 'error');
            }
        } catch (e) {
            if (typeof window.plbNotify === 'function') window.plbNotify('Kesalahan jaringan saat menyetujui HITL.', 'error');
        } finally {
            if (btn) btn.disabled = false;
        }
    };

    window.aiRejectSelectedHitl = async function () {
        const rc = window._plbAiState.selectedRunCode;
        if (!rc) return;
        const btn = document.getElementById('btn-ai-hitl-reject');
        if (btn) btn.disabled = true;
        try {
            const json = await aiPost('ai_agent_reject_hitl', {
                run_code: rc,
                approved_by: 'MANAJER_PLB',
                reject_note: 'Ditolak oleh Manajer PLB: melebihi kebijakan risiko/biaya atau otoritas Bea Cukai.' });
            if (json.success) {
                renderAiAgentPage();
                if (typeof window.plbNotify === 'function') window.plbNotify(json.message || 'Keputusan AI ditolak.', 'warn');
            } else {
                if (typeof window.plbNotify === 'function') window.plbNotify(json.message || 'Gagal menolak HITL.', 'error');
            }
        } catch (e) {
            if (typeof window.plbNotify === 'function') window.plbNotify('Kesalahan jaringan saat menolak HITL.', 'error');
        } finally {
            if (btn) btn.disabled = false;
        }
    };

    function getSelectedRun() {
        const runs = (getDb().aiAgentRuns) || [];
        if (!runs.length) return null;
        if (window._plbAiState.selectedRunCode) {
            const found = runs.find(r => r.run_code === window._plbAiState.selectedRunCode);
            if (found) return found;
        }
        window._plbAiState.selectedRunCode = runs[0].run_code;
        return runs[0];
    }

    function renderAiJsonInspector() {
        const codeEl = document.getElementById('ai-json-inspector');
        const tab = window._plbAiState.jsonTab || 'planned';
        ['planned', 'results', 'diff', 'sense'].forEach(t => {
            const b = document.getElementById('btn-ai-json-' + t);
            if (!b) return;
            b.className = t === tab
                ? 'px-2 py-1 rounded text-[11px] font-mono font-semibold bg-[#1B4D63] text-[#FBF9F5] cursor-pointer' : 'px-2 py-1 rounded text-[11px] font-mono font-semibold bg-[#F4EFE6] text-[#544D44] cursor-pointer';
        });
        if (!codeEl) return;
        const run = getSelectedRun();
        let dataObj;
        if (!run) {
            dataObj = { status: 'STANDBY', message: 'Jalankan AI Agent untuk melihat Function Calling & Tool Result JSON secara real-time.' };
        } else if (tab === 'results') {
            dataObj = { run_code: run.run_code, status: run.status, tool_results: run.tool_results || [] };
        } else if (tab === 'diff') {
            dataObj = run.before_after || run.simulation_scenarios || { run_code: run.run_code, note: 'Diff Before/After tersedia untuk aksi mutasi & skenario.' };
        } else if (tab === 'sense') {
            dataObj = run.sense_snapshot || {};
        } else {
            dataObj = { run_code: run.run_code, execution_mode: run.execution_mode, planned_tools: run.planned_tools || [] };
        }
        codeEl.textContent = JSON.stringify(dataObj, null, 2);
        codeEl.removeAttribute('data-highlighted');
        if (typeof window.hljs !== 'undefined') {
            try { window.hljs.highlightElement(codeEl); } catch (e) {}
        }
    }

    function renderStatusPillStyle(status) {
        switch (status) {
            case 'EXECUTED': return 'bg-[#DEFBE6] text-[#0E6027] border border-[#A7F0BA]';
            case 'APPROVED_EXECUTED': return 'bg-[#E6F0F4] text-[#143B4D] border border-[#B4CED9]';
            case 'SIMULATION_ONLY': return 'bg-[#E6F0F4] text-[#143B4D] border border-[#B4CED9]';
            case 'AWAITING_HITL': return 'bg-[#FFF1F1] text-[#A2191F] border border-[#FFB3B8]';
            case 'REJECTED_BY_MANAGER': return 'bg-[#F4EFE6] text-[#544D44] border border-[#8D8D8D]';
            default: return 'bg-[#F4EFE6] text-[#544D44] border border-[#DDD5C5]';
        }
    }

    window.renderAiAgentPage = function () {
        const db = getDb();
        const cfg = db.aiAgentSettings || {};
        const runs = db.aiAgentRuns || [];
        const containers = db.containers || [];
        const pendingHitl = runs.filter(r => r.status === 'AWAITING_HITL').length;

        // 1. Header Provider Status Badge
        const statusBadge = document.getElementById('ai-provider-status-badge');
        if (statusBadge) {
            const p = (cfg.provider || 'gemini').toUpperCase();
            if (p === 'OLLAMA') {
                statusBadge.className = 'inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded text-[11px] font-mono font-semibold bg-[#E6F0F4] text-[#143B4D] border border-[#B4CED9]';
                statusBadge.textContent = `LOCAL OLLAMA · ${cfg.model || 'qwen2.5:7b'}`;
            } else if (cfg.has_api_key) {
                statusBadge.className = 'inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded text-[11px] font-mono font-semibold bg-[#DEFBE6] text-[#0E6027] border border-[#A7F0BA]';
                statusBadge.textContent = `LIVE ${p} · ${cfg.model || ''}`;
            } else {
                statusBadge.className = 'inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded text-[11px] font-mono font-semibold bg-[#FFF8E1] text-[#8E6A00] border border-[#F1C21B]';
                statusBadge.textContent = `OFFLINE FALLBACK (Belum ada Key ${p})`;
            }
        }

        // 2. Pending HITL Pills (Header + Sidebar)
        const headHitl = document.getElementById('ai-header-hitl-pill');
        if (headHitl) {
            headHitl.classList.toggle('hidden', pendingHitl === 0);
            headHitl.textContent = `${pendingHitl} MENUNGGU HITL`;
        }
        const navHitl = document.getElementById('nav-ai-hitl-badge');
        if (navHitl) {
            navHitl.classList.toggle('hidden', pendingHitl === 0);
            navHitl.textContent = String(pendingHitl);
        }

        // 3. Weather Reroute Reset Button
        const btnWeatherReset = document.getElementById('btn-ai-reset-weather');
        if (btnWeatherReset) {
            btnWeatherReset.classList.toggle('hidden', !cfg.weather_reroute_active);
        }

        // 4. Empty Yard Helper
        const emptyHelper = document.getElementById('ai-empty-helper');
        if (emptyHelper) {
            emptyHelper.classList.toggle('hidden', containers.length > 0);
        }

        // 5. Guardrail Subtext in Stage 3
        const stg3Sub = document.getElementById('ai-stage-3-sub');
        if (stg3Sub) {
            stg3Sub.textContent = `Batas Otonom: ${fmtRp(cfg.guardrail_max_cost_idr ?? 1000000)}`;
        }

        // 6. Populate Container Dropdown (preserve current selection)
        const sel = document.getElementById('ai-target-container');
        if (sel) {
            const prev = sel.value;
            let opts = '<option value="">Otomatis (Kontainer Aktif Pertama)</option>';
            containers.forEach(c => {
                opts += `<option value="${escHtml(c.container_no)}">${escHtml(c.container_no)} · ${escHtml(c.flow_type)} · Slot ${escHtml(c.yard_slot_code || '-')} (${escHtml(c.commodity || '')})</option>`;
            });
            sel.innerHTML = opts;
            if (prev && containers.some(c => c.container_no === prev)) sel.value = prev;
        }

        // 7. Render Active Run Detail
        const run = getSelectedRun();
        const emptyEl = document.getElementById('ai-run-empty');
        const detailEl = document.getElementById('ai-run-detail');
        const codeBadge = document.getElementById('ai-run-code-badge');
        const modeBadge = document.getElementById('ai-run-mode-badge');
        const stBadge = document.getElementById('ai-run-status-badge');

        if (!run) {
            if (emptyEl) emptyEl.classList.remove('hidden');
            if (detailEl) detailEl.classList.add('hidden');
            if (codeBadge) codeBadge.textContent = 'STANDBY';
            if (modeBadge) modeBadge.classList.add('hidden');
            if (stBadge) {
                stBadge.className = 'px-2 py-0.5 rounded text-[11px] font-mono font-semibold bg-[#F4EFE6] text-[#544D44] border border-[#DDD5C5]';
                stBadge.textContent = 'SIAP';
            }
        } else {
            if (emptyEl) emptyEl.classList.add('hidden');
            if (detailEl) detailEl.classList.remove('hidden');
            if (codeBadge) codeBadge.textContent = run.run_code;
            if (modeBadge) {
                modeBadge.classList.remove('hidden');
                const isLive = String(run.execution_mode || '').startsWith('LIVE') || String(run.execution_mode || '').startsWith('LOCAL');
                modeBadge.className = isLive
                    ? 'px-2 py-0.5 rounded text-[11px] font-mono font-semibold bg-[#DEFBE6] text-[#0E6027] border border-[#A7F0BA]' : 'px-2 py-0.5 rounded text-[11px] font-mono font-semibold bg-[#FFF8E1] text-[#8E6A00] border border-[#F1C21B]';
                modeBadge.textContent = run.execution_mode || 'OFFLINE_FALLBACK';
            }
            if (stBadge) {
                stBadge.className = 'px-2 py-0.5 rounded text-[11px] font-mono font-semibold ' + renderStatusPillStyle(run.status);
                stBadge.textContent = run.status;
            }

            const mModel = document.getElementById('ai-meta-model');
            const mCn = document.getElementById('ai-meta-container');
            const mCost = document.getElementById('ai-meta-cost');
            const mLat = document.getElementById('ai-meta-latency');
            if (mModel) mModel.textContent = `${String(run.provider_used || '-').toUpperCase()} / ${run.model_used || '-'}`;
            if (mCn) mCn.textContent = run.container_no || 'GLOBAL / KORIDOR';
            if (mCost) mCost.textContent = `${fmtRp(run.estimated_cost_idr)} / ${fmtRp(run.guardrail_limit_idr)}`;
            if (mLat) mLat.textContent = `${run.latency_ms || 0} ms`;

            const hitlBox = document.getElementById('ai-hitl-box');
            const hitlReason = document.getElementById('ai-hitl-reason');
            if (hitlBox) hitlBox.classList.toggle('hidden', run.status !== 'AWAITING_HITL');
            if (hitlReason) hitlReason.textContent = run.hitl_reason || 'Melebihi ambang kebijakan Guardrail AI Agent.';

            const rBox = document.getElementById('ai-reasoning-box');
            if (rBox) rBox.textContent = run.reasoning_text || '-';

            // Tools Summary Cards
            const toolsWrap = document.getElementById('ai-tools-summary');
            if (toolsWrap) {
                const planned = run.planned_tools || [];
                const results = run.tool_results || [];
                if (!planned.length) {
                    toolsWrap.innerHTML = '<div class="p-3 rounded bg-[#F4EFE6] border border-[#DDD5C5] text-xs text-[#544D44]">AI memberikan analisis tekstual tanpa mutasi tool.</div>';
                } else {
                    toolsWrap.innerHTML = planned.map((pt, idx) => {
                        const tr = results[idx] || null;
                        const toolName = pt.tool || pt.name || 'plb_tool';
                        const toolArgs = pt.args || pt.arguments || {};
                        const stateLabel = run.status === 'AWAITING_HITL' ? 'HELD (HITL)' : (run.status === 'REJECTED_BY_MANAGER' ? 'REJECTED' : (tr && tr.ok === false ? 'FAILED' : (tr && tr.ok ? 'EXECUTED' : 'DONE')));
                        const stateCls = run.status === 'AWAITING_HITL' ? 'bg-[#FFF1F1] text-[#A2191F] border-[#FFB3B8]' : (run.status === 'REJECTED_BY_MANAGER' ? 'bg-[#F4EFE6] text-[#544D44] border-[#8D8D8D]' : (tr && tr.ok === false ? 'bg-[#FFF1F1] text-[#A2191F] border-[#FFB3B8]' : 'bg-[#DEFBE6] text-[#0E6027] border-[#A7F0BA]'));
                        const detailMsg = tr ? (tr.detail || tr.message || JSON.stringify(tr)) : ('Rencana argumen: ' + JSON.stringify(toolArgs));
                        return ` <div class="p-3 rounded border border-[#DDD5C5] bg-[#F4EFE6] flex flex-col gap-1"> <div class="flex items-center justify-between gap-2 flex-wrap"> <span class="font-mono text-xs font-semibold text-[#1B4D63]">${escHtml(toolName)}</span> <span class="px-2 py-0.5 rounded text-[11px] font-mono font-semibold border ${stateCls}">${stateLabel}</span> </div> <div class="text-[11.5px] text-[#1F1D1A] leading-snug">${escHtml(detailMsg)}</div> </div> `;
                    }).join('');
                }
            }
        }

        // 8. Render Runs History List
        const countEl = document.getElementById('ai-runs-count');
        const listEl = document.getElementById('ai-runs-list');
        if (countEl) countEl.textContent = `${runs.length} runs`;
        if (listEl) {
            if (!runs.length) {
                listEl.innerHTML = '<div class="p-4 text-xs text-[#544D44] text-center">Belum ada riwayat keputusan tersimpan.</div>';
            } else {
                listEl.innerHTML = runs.map(r => {
                    const isSel = run && r.run_code === run.run_code;
                    return ` <button type="button" onclick="aiSelectRun('${escHtml(r.run_code)}')" class="w-full text-left px-4 py-3 transition cursor-pointer ${isSel ? 'bg-[#E6F0F4] border-l-4 border-l-[#1B4D63]' : 'hover:bg-[#F4EFE6]'}"> <div class="flex items-center justify-between gap-2"> <span class="font-mono text-[11px] font-semibold text-[#1F1D1A]">${escHtml(r.run_code)}</span> <span class="px-1.5 py-0.5 rounded text-[11px] font-mono font-semibold ${renderStatusPillStyle(r.status)}">${escHtml(r.status)}</span> </div> <div class="text-[11px] text-[#544D44] truncate mt-1">${escHtml(r.user_prompt || r.trigger_type)}</div> <div class="flex items-center justify-between text-[11px] font-mono text-[#756C5F] mt-1"> <span>${escHtml(r.execution_mode)} · ${escHtml(r.container_no || 'GLOBAL')}</span> <span>${fmtRp(r.estimated_cost_idr)}</span> </div> </button> `;
                }).join('');
            }
        }

        renderAiJsonInspector();
        if (typeof window.plbRefreshIcons === 'function') window.plbRefreshIcons();
    };

    document.addEventListener('DOMContentLoaded', () => {
        setTimeout(() => {
            aiSyncConfigFormFromDb();
            renderAiAgentPage();
        }, 120);
    });
})();
</script>
