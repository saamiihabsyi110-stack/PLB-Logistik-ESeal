<!-- TAB SIMULASI: DAYLIGHT ARCHITECTURAL CAD 3D DIGITAL TWIN -->
<div id="tab-simulasi" class="w-full h-full relative overflow-hidden bg-[#E7E2D8] font-sans text-[#1F1D1A]" style="overflow: clip;">

    <!-- 1. KANVAS 3D FULL VIEWPORT -->
    <div id="canvas3d-container" class="absolute inset-0 w-full h-full z-0 outline-none"></div>

    <!-- 3D Raycaster Hover Tooltip (Daylight Clean) -->
    <div id="sim3d-tooltip" style="display:none;" class="pointer-events-none absolute z-40 max-w-xs px-3 py-2 rounded-md bg-[#FBF9F5] border border-[#C9BFA9] shadow-md text-[#1F1D1A] text-xs"></div>

    <!-- 2. SINGLE-ROW DAYLIGHT TOP BAR (RESPONSIVE · ZERO HORIZONTAL OVERFLOW) -->
    <header class="absolute top-3 left-3 right-3 z-20 pointer-events-none flex items-center justify-between gap-2 select-none max-w-full">

        <!-- Left Pill: Live Status, Active Container & Stage Indicator -->
        <div class="pointer-events-auto min-w-0 rounded-md bg-[#FBF9F5]/95 border border-[#D4CAB6] shadow-sm px-2.5 py-1.5 flex items-center gap-2 text-xs whitespace-nowrap text-[#1F1D1A] overflow-hidden">
            <span class="w-2 h-2 rounded-full bg-[#16A34A] shrink-0"></span>
            <span id="hdr-active-container-no" class="px-1.5 py-0.5 rounded bg-[#E6F0F4] border border-[#B4CED9] font-mono font-semibold text-[#1B4D63] text-[11px] shrink-0">-</span>
            <span id="hdr-sim-breadcrumb" class="font-medium text-[#3D372F] text-xs truncate hidden 2xl:inline max-w-[170px]">Tahap 0: Registrasi</span>
            <span class="text-[#C9BFA9] hidden 2xl:inline shrink-0">|</span>
            <span class="text-[#544D44] text-[11px] font-mono hidden 2xl:inline shrink-0"><span id="cctv-dwelling" class="font-semibold text-[#1F1D1A]">00:00:00</span></span>
            <span id="gate-status" class="px-2 py-0.5 rounded bg-[#FBF3E0] border border-[#EBD39D] text-[11px] font-mono font-semibold uppercase text-[#8F5B0A] shrink-0">
                STANDBY
            </span>
            <span id="cctv-label" class="hidden">[REC] CAM-01 DERMAGA</span>
            <span id="cctv-timestamp" class="hidden">2026-10-16 00:00:00</span>
            <span id="hdr-api-sim-badge" class="hidden">CEISA SIM: READY</span>
        </div>

        <!-- Right Pill: Camera Presets, Environment & Control Panel Toggle -->
        <div class="pointer-events-auto flex items-center gap-1.5 shrink-0">
            <div class="rounded-md bg-[#FBF9F5]/95 border border-[#D4CAB6] shadow-sm px-1.5 py-1 hidden lg:flex items-center gap-0.5">
                <button id="btn-cam-map" onclick="sim3D.setCameraPreset('MAP')" title="Denah 2D" class="px-1.5 py-1 rounded text-[11px] font-medium text-[#544D44] hover:text-[#1F1D1A] hover:bg-[#EAE3D5] transition">2D</button>
                <button id="btn-cam-perspective" onclick="sim3D.setCameraPreset('PERSPECTIVE')" title="3D View" class="px-1.5 py-1 rounded text-[11px] font-semibold text-white bg-[#1B4D63] transition">3D</button>
                <span class="text-[#C9BFA9] mx-0.5">|</span>
                <button id="btn-cam-ship" onclick="sim3D.setCameraPreset('SHIP')" class="px-1.5 py-1 rounded text-[11px] font-medium text-[#544D44] hover:text-[#1F1D1A] hover:bg-[#EAE3D5] transition">Dermaga</button>
                <button id="btn-cam-gate" onclick="sim3D.setCameraPreset('GATE')" class="px-1.5 py-1 rounded text-[11px] font-medium text-[#544D44] hover:text-[#1F1D1A] hover:bg-[#EAE3D5] transition">Gate In</button>
                <button id="btn-cam-yard" onclick="sim3D.setCameraPreset('YARD')" class="px-1.5 py-1 rounded text-[11px] font-medium text-[#544D44] hover:text-[#1F1D1A] hover:bg-[#EAE3D5] transition">Yard</button>
                <button id="btn-cam-warehouse" onclick="sim3D.setCameraPreset('WAREHOUSE')" class="hidden 2xl:inline-flex px-1.5 py-1 rounded text-[11px] font-medium text-[#544D44] hover:text-[#1F1D1A] hover:bg-[#EAE3D5] transition">Gudang</button>
                <button id="btn-cam-gate02" onclick="sim3D.setCameraPreset('GATE02')" class="hidden xl:inline-flex px-1.5 py-1 rounded text-[11px] font-medium text-[#544D44] hover:text-[#1F1D1A] hover:bg-[#EAE3D5] transition">Gate Out</button>
                <button id="btn-cam-truck" onclick="sim3D.setCameraPreset('TRUCK')" class="hidden 2xl:inline-flex px-1.5 py-1 rounded text-[11px] font-medium text-[#544D44] hover:text-[#1F1D1A] hover:bg-[#EAE3D5] transition">Truk</button>
                <span class="text-[#C9BFA9] mx-0.5">|</span>
                <button id="btn-cam-autofollow" onclick="sim3D.toggleAutoFollow()" title="Kamera otomatis mengikuti truk &amp; crane" class="px-2 py-1 rounded text-[11px] font-semibold text-[#1B4D63] bg-[#E6F0F4] border border-[#B4CED9] transition inline-flex items-center gap-1">
                    <i data-lucide="video" class="w-3 h-3 shrink-0"></i>
                    <span class="hidden xl:inline">Auto-Cam</span>
                </button>
                <button id="btn-resume-autofollow" onclick="sim3D.resumeAutoFollow()" title="Kembalikan kamera mengikuti aksi simulasi" class="hidden px-2 py-1 rounded text-[11px] font-semibold text-[#8F5B0A] bg-[#FBF3E0] border border-[#EBD39D] hover:bg-[#FEF3C7] transition inline-flex items-center gap-1">
                    <i data-lucide="crosshairs" class="w-3 h-3 shrink-0"></i>
                    <span>Ikuti Aksi</span>
                </button>
                <span class="text-[#C9BFA9] mx-0.5">|</span>
                <button id="btn-tod-day" onclick="sim3D.setTimeOfDay('DAY')" title="Mode Siang" class="w-6 h-6 rounded flex items-center justify-center text-[11px] bg-[#FBF3E0] text-[#8F5B0A] border border-[#EBD39D] transition"><i class="fa-solid fa-sun"></i></button>
                <button id="btn-tod-sunset" onclick="sim3D.setTimeOfDay('SUNSET')" title="Mode Sore" class="w-6 h-6 rounded flex items-center justify-center text-[11px] text-[#756C5F] hover:text-[#8F5B0A] hover:bg-[#EAE3D5] transition"><i class="fa-solid fa-cloud-sun"></i></button>
                <button id="btn-tod-night" onclick="sim3D.setTimeOfDay('NIGHT')" title="Mode Malam" class="w-6 h-6 rounded flex items-center justify-center text-[11px] text-[#756C5F] hover:text-[#1B4D63] hover:bg-[#EAE3D5] transition"><i class="fa-solid fa-moon"></i></button>
                <button id="btn-audio-toggle" onclick="sim3D.toggleAudioMute()" title="Suara" class="w-6 h-6 rounded flex items-center justify-center text-[#544D44] hover:text-[#1F1D1A] hover:bg-[#EAE3D5] transition">
                    <i id="btn-audio-icon" class="fa-solid fa-volume-high text-[#1F6B48] text-[11px]"></i>
                    <span id="btn-audio-text" class="hidden">Audio: ON</span>
                </button>
            </div>

            <button id="btn-toggle-dock" onclick="toggleControlDock()" title="Buka / Tutup Panel Kendali" class="px-2.5 py-1.5 rounded-md bg-[#FBF9F5]/95 hover:bg-[#EFE9DE] border border-[#D4CAB6] text-[#1F1D1A] text-xs font-semibold transition flex items-center gap-1.5 shadow-sm whitespace-nowrap shrink-0">
                <i id="toggle-dock-icon" class="fa-solid fa-sliders text-[#1B4D63] text-[11px]"></i>
                <span id="toggle-dock-text">Panel Kendali</span>
            </button>
        </div>
    </header>

    <!-- 2B + 2C. STACKED TOP-LEFT TELEMETRY & ANOMALY CONTAINER (NEVER OVERLAPS CONTROL DOCK) -->
    <div id="hud-topleft-stack" class="absolute top-14 left-3 right-3 md:right-[352px] xl:right-[368px] z-20 pointer-events-none flex flex-col items-start gap-2 select-none transition-all duration-200">
        <!-- 2B. FLOATING LIVE YARD, TMS & VESSEL MANIFEST CAPACITY STRIP -->
        <div class="pointer-events-auto max-w-full rounded-md bg-[#FBF9F5]/95 border border-[#D4CAB6] shadow-sm px-3 py-1.5 flex flex-wrap items-center gap-x-2.5 gap-y-1 text-[11px] font-mono text-[#1F1D1A]">
            <span id="hud-yard-count" title="Kapasitas Real-Time Yard WMS (108 Slot Presisi)" class="font-semibold text-[#1B4D63] whitespace-nowrap">
                YARD: 0/108
            </span>
            <span class="text-[#C9BFA9]">|</span>
            <span id="hud-tms-count" title="Armada Truk TMS Siap Pakai (AVAILABLE)" class="font-semibold text-[#1F6B48] whitespace-nowrap">
                TMS: 8/8
            </span>
            <span class="text-[#C9BFA9]">|</span>
            <span id="hud-inbound-deck-count" title="Antrean Kontainer Impor di Dek Kapal Bersandar (Belum Dibongkar)" class="font-semibold text-[#544D44] whitespace-nowrap">
                DEK IMPOR: 0
            </span>
            <span class="text-[#C9BFA9]">|</span>
            <span id="hud-vessel-count" title="Slot Dek Kapal Ekspor Terisi dibanding Target Manifest Penuh" class="font-semibold text-[#1F1D1A] whitespace-nowrap">
                KAPAL: 0/4
            </span>
            <select id="sel-vessel-target-capacity" onchange="window.app && app.setVesselTargetCapacity && app.setVesselTargetCapacity(this.value)" title="Target kapasitas penuh kapal sebelum berangkat" class="bg-[#EFE9DE] border border-[#C9BFA9] rounded px-1.5 py-0.5 text-[11px] font-sans font-medium text-[#3D372F] focus:outline-none">
                <option value="4" selected>Target 4 Slot</option>
                <option value="8">Target 8 Slot</option>
            </select>
            <button id="btn-sail-vessel" onclick="app.sailVessel()" title="Kapal ekspor hanya dapat berlayar setelah manifest slot penuh" class="hidden px-2.5 py-1 rounded-md bg-[#1F6B48] hover:bg-[#175237] text-white font-sans text-[11px] font-semibold transition whitespace-nowrap cursor-pointer">
                Berangkatkan Kapal
            </button>
            <button id="btn-depart-inbound-vessel" onclick="window.app && app.departEmptyInboundVessel && app.departEmptyInboundVessel()" title="Lepas sandar kapal impor setelah seluruh muatan dek selesai dibongkar" class="hidden px-2.5 py-1 rounded-md bg-[#1B4D63] hover:bg-[#143B4D] text-white font-sans text-[11px] font-semibold transition whitespace-nowrap cursor-pointer">
                Lepas Sandar Kapal Impor
            </button>
        </div>

        <!-- 2C. CONTEXTUAL 3D ANOMALY INTERLOCK BANNER -->
        <div id="hud-anomaly-banner" class="hidden pointer-events-auto max-w-full rounded-md bg-[#FBECEB] border border-[#E8BCB9] shadow-sm px-3 py-1.5 flex items-center gap-2.5 text-xs text-[#A32A29]">
            <span class="w-2 h-2 rounded-full bg-[#DC2626] shrink-0"></span>
            <span id="hud-anomaly-title" class="font-semibold truncate">Anomali terdeteksi di sistem PLB</span>
            <button id="btn-hud-anomaly-action" type="button" onclick="if(window.app && app.handleActiveAnomalyAction) app.handleActiveAnomalyAction();" class="px-2 py-0.5 rounded bg-[#DC2626] text-white hover:bg-[#A32A29] font-mono text-[11px] font-semibold shrink-0 cursor-pointer transition">
                Tangani Insiden
            </button>
        </div>
    </div>

    <!-- 3. RIGHT DAYLIGHT ARCHITECTURAL CONTROL DOCK -->
    <aside id="control-dock" class="absolute right-3 top-14 bottom-3 z-20 w-[320px] xl:w-[336px] rounded-lg bg-[#FBF9F5]/95 border border-[#D4CAB6] shadow-md flex flex-col p-3 space-y-2.5 text-[#1F1D1A] select-none transition-all duration-300">

        <!-- A. Top Flow Switcher (Inbound vs Outbound) & Sub-Tabs -->
        <div class="space-y-2 shrink-0">
            <div class="flex items-center gap-1.5">
                <div class="bg-[#EAE3D5] p-0.5 rounded-md border border-[#DDD5C5] grid grid-cols-2 gap-0.5 flex-1">
                    <button id="btn-mode-inbound" onclick="app.switchScenarioMode('INBOUND')" class="py-1.5 px-2 rounded text-[11px] font-semibold bg-[#1B4D63] text-white transition flex items-center justify-center gap-1.5">
                        <span>Inbound (Impor)</span>
                    </button>
                    <button id="btn-mode-outbound" onclick="app.switchScenarioMode('OUTBOUND')" class="py-1.5 px-2 rounded text-[11px] font-medium text-[#544D44] hover:text-[#1F1D1A] transition flex items-center justify-center gap-1.5">
                        <span>Outbound (Ekspor)</span>
                    </button>
                </div>
                <button onclick="toggleControlDock()" title="Sembunyikan Panel" class="w-7 h-7 rounded-md bg-[#FBF9F5] hover:bg-[#EAE3D5] border border-[#DDD5C5] text-[#756C5F] hover:text-[#1F1D1A] flex items-center justify-center text-xs transition shrink-0">
                    <i class="fa-solid fa-chevron-right"></i>
                </button>
            </div>

            <!-- Sub-Tab Navigation -->
            <div class="grid grid-cols-4 gap-1 border-b border-[#DDD5C5] pb-2 text-[11px]">
                <button id="tab-btn-ops" onclick="switchDockSubTab('ops')" class="py-1 px-1.5 rounded font-semibold bg-[#E6F0F4] text-[#1B4D63] flex items-center justify-center transition">Simulasi</button>
                <button id="tab-btn-log" onclick="switchDockSubTab('log')" class="py-1 px-1.5 rounded font-medium text-[#756C5F] hover:text-[#1F1D1A] hover:bg-[#EFE9DE] flex items-center justify-center transition">Audit</button>
                <button id="tab-btn-iot" onclick="switchDockSubTab('iot')" class="py-1 px-1.5 rounded font-medium text-[#756C5F] hover:text-[#1F1D1A] hover:bg-[#EFE9DE] flex items-center justify-center transition">IoT</button>
                <button id="tab-btn-facility" onclick="switchDockSubTab('facility')" class="py-1 px-1.5 rounded font-medium text-[#756C5F] hover:text-[#1F1D1A] hover:bg-[#EFE9DE] flex items-center justify-center transition">Fasilitas</button>
            </div>

            <!-- Guided Cross-Page Mode Toggle (Opsi B Default ON) -->
            <label class="flex items-center justify-between gap-2 px-2.5 py-1.5 rounded-md bg-[#EFE9DE] border border-[#DDD5C5] text-[11px] text-[#3D372F] cursor-pointer select-none" title="Jika aktif, klik aksi tahap akan mengarahkan Anda ke halaman departemen aslinya (WMS, CEISA, Audit Keamanan, ERP) lalu otomatis kembali ke 3D">
                <span class="font-medium truncate">Pandu ke Halaman Departemen</span>
                <input type="checkbox" id="chk-guided-crosspage" checked onchange="window.app && app.toggleGuidedCrossPage && app.toggleGuidedCrossPage(this.checked)" class="accent-[#1B4D63] w-3.5 h-3.5 rounded shrink-0">
            </label>
        </div>

        <!-- SUB-TAB 1: OPERASI SIMULASI -->
        <div id="dock-content-ops" class="flex-1 overflow-y-auto space-y-2.5 pr-0.5">

            <!-- SKENARIO 1: INBOUND -->
            <div id="panel-scenario-inbound" class="space-y-2.5">
                <div class="bg-[#EFE9DE] border border-[#DDD5C5] rounded-md p-2.5 space-y-2">
                    <div class="flex items-center justify-between gap-2">
                        <div class="flex items-center gap-1.5 min-w-0 flex-1">
                            <span class="text-[11px] font-semibold text-[#544D44] uppercase tracking-wider truncate">Inbound</span>
                            <span id="inb-card-status-badge" class="px-1.5 py-0.5 rounded text-[11px] font-mono font-semibold bg-[#E6F0F4] text-[#1B4D63] border border-[#B4CED9] shrink-0">READY</span>
                        </div>
                        <div class="flex items-center gap-1 shrink-0">
                            <button id="btn-sim-reset-container" onclick="app.promptResetSingleContainer()" title="Reset Kontainer Ini ke Tahap 0" class="px-2 py-0.5 rounded bg-[#FBF9F5] hover:bg-[#FBECEB] text-[#544D44] hover:text-[#A32A29] border border-[#C9BFA9] text-[11px] font-medium transition">
                                Reset
                            </button>
                            <button onclick="app.switchPage('input'); switchInputSimTab('INBOUND');" class="px-2 py-0.5 rounded bg-[#FBF9F5] hover:bg-[#E6F0F4] text-[#1B4D63] border border-[#B4CED9] text-[11px] font-semibold transition">
                                + Input
                            </button>
                        </div>
                    </div>

                    <select id="sel-inbound-db-container" onchange="app.selectInboundDbContainer(this.value)" class="w-full bg-[#FBF9F5] text-[#1F1D1A] text-xs font-mono rounded-md border border-[#C9BFA9] px-2.5 py-1.5 font-semibold">
                        <option value="">-- Pilih Kontainer Inbound --</option>
                    </select>

                    <div class="bg-[#FBF9F5] border border-[#DDD5C5] rounded-md p-2 text-xs space-y-1.5">
                        <div class="flex items-center justify-between gap-2">
                            <span id="inb-hud-importer" class="text-[#1F1D1A] font-semibold truncate">Belum ada data</span>
                            <span id="inb-hud-truck" class="font-mono text-[11px] text-[#756C5F] shrink-0">-</span>
                        </div>
                        <div id="inb-hud-cargo" class="text-[#756C5F] text-[11px] truncate">-</div>
                        <div class="grid grid-cols-3 gap-1.5 pt-1.5 border-t border-[#DDD5C5] text-[11px] font-mono">
                            <div>
                                <span class="text-[#756C5F] block text-[11px] font-sans">Scanner</span>
                                <span id="inb-card-rfid" class="text-[#1F1D1A] font-semibold truncate block">PENDING</span>
                            </div>
                            <div>
                                <span class="text-[#756C5F] block text-[11px] font-sans">Customs</span>
                                <span id="inb-card-ceisa" class="text-[#8F5B0A] font-semibold truncate block">WAITING</span>
                            </div>
                            <div>
                                <span class="text-[#756C5F] block text-[11px] font-sans">E-Seal</span>
                                <span id="inb-card-eseal" class="text-[#3D372F] font-semibold truncate block">LOCKED</span>
                            </div>
                        </div>
                        <div class="hidden">
                            <span id="inb-card-container-no"></span>
                            <span id="inb-card-vessel"></span>
                            <span id="inb-card-importer"></span>
                            <span id="inb-card-commodity"></span>
                            <span id="inb-card-weight"></span>
                            <span id="inb-card-slot"></span>
                        </div>
                    </div>
                </div>

                <!-- Stepper Alur 5 Tahap Inbound -->
                <div class="bg-[#EFE9DE] border border-[#DDD5C5] rounded-md p-2.5 space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="text-[11px] font-semibold uppercase tracking-wider text-[#756C5F]">Alur 5 Tahap Inbound</span>
                        <label class="flex items-center gap-1.5 text-[11px] text-[#3D372F] font-medium cursor-pointer" title="Aktifkan jika ingin tahap berjalan otomatis">
                            <input type="checkbox" id="chk-auto" onchange="app.toggleAuto(this.checked)" class="rounded accent-[#1B4D63] w-3.5 h-3.5">
                            <span>Auto-Run</span>
                        </label>
                    </div>
                    <div id="stepper" class="space-y-1">
                        <div id="step-0" onclick="sim3D.setCameraPreset('SHIP')" class="cursor-pointer text-[11px] font-medium py-1.5 px-2.5 rounded border bg-[#FBF9F5] border-[#DDD5C5] text-[#544D44] flex items-center justify-between hover:border-[#1B4D63] hover:text-[#1F1D1A] transition">
                            <span>1. Bongkar Kapal (STS-01)</span><span class="font-mono text-[11px] text-[#94A3B8]">T1</span>
                        </div>
                        <div id="step-1" onclick="sim3D.setCameraPreset('GATE')" class="cursor-pointer text-[11px] font-medium py-1.5 px-2.5 rounded border bg-[#FBF9F5] border-[#DDD5C5] text-[#544D44] flex items-center justify-between hover:border-[#1B4D63] hover:text-[#1F1D1A] transition">
                            <span>2. Portal Scanner Gate-In</span><span class="font-mono text-[11px] text-[#94A3B8]">T2</span>
                        </div>
                        <div id="step-2" onclick="sim3D.setCameraPreset('YARD')" class="cursor-pointer text-[11px] font-medium py-1.5 px-2.5 rounded border bg-[#FBF9F5] border-[#DDD5C5] text-[#544D44] flex items-center justify-between hover:border-[#1B4D63] hover:text-[#1F1D1A] transition">
                            <span>3. Parkir Bonded Yard (A/B)</span><span class="font-mono text-[11px] text-[#94A3B8]">T3</span>
                        </div>
                        <div id="step-3" onclick="sim3D.setCameraPreset('YARD')" class="cursor-pointer text-[11px] font-medium py-1.5 px-2.5 rounded border bg-[#FBF9F5] border-[#DDD5C5] text-[#544D44] flex items-center justify-between hover:border-[#1B4D63] hover:text-[#1F1D1A] transition">
                            <span>4. CEISA SPPB &amp; Lepas E-Seal</span><span class="font-mono text-[11px] text-[#94A3B8]">T4</span>
                        </div>
                        <div id="step-4" onclick="sim3D.setCameraPreset('GATE02')" class="cursor-pointer text-[11px] font-medium py-1.5 px-2.5 rounded border bg-[#FBF9F5] border-[#DDD5C5] text-[#544D44] flex items-center justify-between hover:border-[#1B4D63] hover:text-[#1F1D1A] transition">
                            <span>5. Gate-Out ke Customer</span><span class="font-mono text-[11px] text-[#94A3B8]">T5</span>
                        </div>
                    </div>
                </div>

                <!-- Tombol Aksi Inbound -->
                <div class="bg-[#EFE9DE] border border-[#DDD5C5] rounded-md p-2.5 space-y-2">
                    <button id="btn-arrive" onclick="app.triggerArrival()" class="w-full py-2 px-3 bg-[#1B4D63] hover:bg-[#143B4D] text-white rounded-md text-xs font-semibold transition flex items-center justify-center gap-1.5">
                        <i data-lucide="play" class="w-3.5 h-3.5"></i>
                        <span>1. Bongkar dari Kapal</span>
                    </button>
                    <div class="grid grid-cols-4 gap-1">
                        <button id="btn-inb-scanner" onclick="app.runInboundStage2Scanner()" class="py-1.5 px-1 bg-[#FBF9F5] hover:bg-[#EAE3D5] border border-[#C9BFA9] text-[#1F1D1A] rounded text-[11px] font-medium transition truncate">2. Scan</button>
                        <button id="btn-inb-yard" onclick="app.inboundStage3YardPenampungan()" class="py-1.5 px-1 bg-[#FBF9F5] hover:bg-[#EAE3D5] border border-[#C9BFA9] text-[#1F1D1A] rounded text-[11px] font-medium transition truncate">3. Yard</button>
                        <button id="btn-api" onclick="app.executeInboundStage4Smart()" class="py-1.5 px-1 bg-[#FBF9F5] hover:bg-[#EAE3D5] border border-[#C9BFA9] text-[#1F1D1A] rounded text-[11px] font-medium transition truncate"><span id="btn-api-text">4. BC</span></button>
                        <button id="btn-tms" onclick="app.assignExternalTruckTMS()" class="py-1.5 px-1 bg-[#1F6B48] hover:bg-[#175237] text-white rounded text-[11px] font-semibold transition truncate">5. Out</button>
                    </div>
                </div>

                <!-- Hidden compatibility nodes -->
                <div class="hidden" aria-hidden="true">
                    <select id="sel-scanner-scenario"><option value="AUTO" selected>AUTO</option><option value="MATCHED">MATCHED</option><option value="MISMATCH">MISMATCH</option></select>
                    <select id="sel-scenario"><option value="SPPB_HIJAU" selected>SPPB_HIJAU</option><option value="JALUR_MERAH">JALUR_MERAH</option><option value="HOLD">HOLD</option><option value="REJECTED">REJECTED</option><option value="API_ERROR">API_ERROR</option></select>
                    <input type="checkbox" id="chk-weight">
                    <span id="inb-active-substatus">TAHAP 1/5</span>
                    <span id="inb-s1-substatus-badge">WAITING</span>
                    <span id="sub-s1-arrived"></span><span id="sub-s1-unloading"></span><span id="sub-s1-transferred"></span>
                    <span id="inb-s2-status-badge">WAITING</span>
                    <span id="inb-s3-assigned-slot">SLOT: -</span>
                    <div id="inb-scanner-mismatch-panel"><div id="inb-scanner-mismatch-detail"></div></div>
                    <div id="inb-yard-grid-a"></div><div id="inb-yard-grid-b"></div>
                    <span id="inb-customs-decision-badge">WAITING</span>
                    <div id="inb-customs-recovery-bar"><span id="inb-customs-reason-text"></span></div>
                    <div id="inb-ceisa-json-wrap"><pre id="inb-ceisa-json-pre"></pre></div>
                    <span id="inb-eseal-status-badge">LOCKED</span>
                    <button id="btn-release-eseal"></button>
                    <div id="inb-eseal-confirm-box"><div id="inb-eseal-confirm-summary"></div></div>
                    <button id="btn-sabotage"></button><button id="btn-restore-tamper"></button>
                    <span id="inb-s5-badge">READY</span>
                    <div id="inb-completion-summary-card"><div id="inb-completion-summary-body"></div></div>
                    <div id="inbound-progress-timeline">
                        <div id="tl-stage-0"><span id="tl-badge-0"></span></div>
                        <div id="tl-stage-1"><span id="tl-badge-1"></span></div>
                        <div id="tl-stage-2"><span id="tl-badge-2"></span></div>
                        <div id="tl-stage-3"><span id="tl-badge-3"></span></div>
                        <div id="tl-stage-4"><span id="tl-badge-4"></span></div>
                        <div id="tl-stage-5"><span id="tl-badge-5"></span></div>
                    </div>
                    <div id="sop-guide-banner"><span id="sop-guide-badge"></span><span id="inb-active-stage-title"></span><p id="sop-guide-text"></p><p id="inb-active-stage-desc"></p></div>
                    <span id="inb-req-summary-badge"></span>
                    <span id="req-chk-0"></span><span id="req-chk-1"></span><span id="req-chk-2"></span>
                    <span id="req-chk-3"></span><span id="req-chk-4a"></span><span id="req-chk-4b"></span>
                </div>
            </div>

            <!-- SKENARIO 2: OUTBOUND -->
            <div id="panel-scenario-outbound" class="hidden space-y-2.5">
                <div class="bg-[#EFE9DE] border border-[#DDD5C5] rounded-md p-2.5 space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="text-[11px] font-semibold uppercase tracking-wider text-[#544D44]">Kontainer Outbound</span>
                        <button onclick="app.switchPage('input'); switchInputSimTab('OUTBOUND');" class="px-2 py-0.5 rounded bg-[#FBF9F5] hover:bg-[#EBF5EE] text-[#1F6B48] border border-[#BBDCC6] text-[11px] font-semibold transition">
                            + Input
                        </button>
                    </div>

                    <select id="sel-outbound-db-container" onchange="app.selectOutboundDbContainer(this.value)" class="w-full bg-[#FBF9F5] text-[#1F1D1A] text-xs font-mono rounded-md border border-[#C9BFA9] px-2.5 py-1.5 font-semibold">
                        <option value="">-- Pilih Kontainer Outbound --</option>
                    </select>

                    <div class="bg-[#FBF9F5] border border-[#DDD5C5] rounded-md p-2 text-xs space-y-1">
                        <div class="flex justify-between gap-2">
                            <span id="out-hud-exporter" class="text-[#1F1D1A] font-semibold truncate">Belum ada data</span>
                            <span id="out-hud-tms" class="font-mono text-[11px] text-[#756C5F] shrink-0">-</span>
                        </div>
                        <div class="flex justify-between items-center gap-2 border-t border-[#DDD5C5] pt-1">
                            <span id="out-hud-cargo" class="text-[#756C5F] text-[11px] truncate">-</span>
                            <span id="hud-selected-vessel-slot" class="font-mono text-[11px] font-semibold text-[#1B4D63] shrink-0">Slot: BAY2-S3</span>
                            <span id="out-hud-container" class="hidden">-</span>
                        </div>
                    </div>
                </div>

                <!-- Stepper Alur Outbound 5 Tahap -->
                <div class="bg-[#EFE9DE] border border-[#DDD5C5] rounded-md p-2.5 space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="text-[11px] font-semibold uppercase tracking-wider text-[#756C5F]">Alur 5 Tahap Outbound</span>
                        <label class="flex items-center gap-1.5 text-[11px] text-[#3D372F] font-medium cursor-pointer" title="Jalankan tahap 1 s/d 4 (berhenti parkir di Yard Blok C, tidak langsung memuat kapal)">
                            <input type="checkbox" id="chk-outbound-auto" onchange="app.toggleOutboundAuto(this.checked)" class="rounded accent-[#1F6B48] w-3.5 h-3.5">
                            <span>Auto s/d Yard</span>
                        </label>
                    </div>
                    <div id="stepper-outbound" class="space-y-1">
                        <div id="out-step-0" class="text-[11px] font-medium py-1.5 px-2.5 rounded border bg-[#FBF9F5] border-[#DDD5C5] text-[#544D44] flex items-center justify-between">
                            <span>1. Gate-In &amp; Manifes PEB</span><span class="font-mono text-[11px] text-[#94A3B8]">T1</span>
                        </div>
                        <div id="out-step-1" class="text-[11px] font-medium py-1.5 px-2.5 rounded border bg-[#FBF9F5] border-[#DDD5C5] text-[#544D44] flex items-center justify-between">
                            <span>2. Parkir Staging Yard Blok C</span><span class="font-mono text-[11px] text-[#94A3B8]">T2</span>
                        </div>
                        <div id="out-step-2" class="text-[11px] font-medium py-1.5 px-2.5 rounded border bg-[#FBF9F5] border-[#DDD5C5] text-[#544D44] flex items-center justify-between">
                            <span>3. Pemeriksaan BC &amp; NPE</span><span class="font-mono text-[11px] text-[#94A3B8]">T3</span>
                        </div>
                        <div id="out-step-3" class="text-[11px] font-medium py-1.5 px-2.5 rounded border bg-[#FBF9F5] border-[#DDD5C5] text-[#544D44] flex items-center justify-between">
                            <span>4. Kunci E-Seal Bea Cukai</span><span class="font-mono text-[11px] text-[#94A3B8]">T4</span>
                        </div>
                        <div id="out-step-4" class="text-[11px] font-medium py-1.5 px-2.5 rounded border bg-[#FBF9F5] border-[#DDD5C5] text-[#544D44] flex items-center justify-between">
                            <span>5. Muat Slot Kapal (STS-02)</span><span class="font-mono text-[11px] text-[#94A3B8]">T5</span>
                        </div>
                    </div>
                </div>

                <!-- Tombol Aksi Outbound -->
                <div class="bg-[#EFE9DE] border border-[#DDD5C5] rounded-md p-2.5 space-y-2">
                    <button id="btn-out-stage1" onclick="app.outboundStage1RegisterStuffing()" class="w-full py-2 px-3 bg-[#1F6B48] hover:bg-[#175237] text-white rounded-md text-xs font-semibold transition flex items-center justify-center gap-1.5">
                        <i data-lucide="play" class="w-3.5 h-3.5"></i>
                        <span>1. Gate-In &amp; Manifes PEB</span>
                    </button>
                    <div class="grid grid-cols-4 gap-1">
                        <button id="btn-out-stage2" onclick="app.outboundStage2YardPenampungan()" class="py-1.5 px-1 bg-[#FBF9F5] hover:bg-[#EAE3D5] border border-[#C9BFA9] text-[#1F1D1A] rounded text-[11px] font-medium transition truncate">2. Blok C</button>
                        <button id="btn-out-stage3" onclick="app.outboundStage3CustomsInspect()" class="py-1.5 px-1 bg-[#FBF9F5] hover:bg-[#EAE3D5] border border-[#C9BFA9] text-[#1F1D1A] rounded text-[11px] font-medium transition truncate">3. NPE</button>
                        <button id="btn-out-stage4" onclick="app.outboundStage4CustomsSeal()" class="py-1.5 px-1 bg-[#FBF9F5] hover:bg-[#EAE3D5] border border-[#C9BFA9] text-[#1F1D1A] rounded text-[11px] font-medium transition truncate">4. Segel</button>
                        <button id="btn-out-stage5" onclick="app.outboundStage5LoadToShip(true)" class="py-1.5 px-1 bg-[#1B4D63] hover:bg-[#143B4D] text-white rounded text-[11px] font-semibold transition truncate">5. Muat</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- SUB-TAB 2: LOG AKTIVITAS KRONOLOGIS & AUDIT TRAIL -->
        <div id="dock-content-log" class="hidden flex-1 overflow-y-auto space-y-2.5 pr-0.5">
            <div class="bg-[#EFE9DE] border border-[#DDD5C5] rounded-md p-2.5 space-y-2">
                <div class="flex items-center justify-between border-b border-[#DDD5C5] pb-1.5">
                    <span class="text-[11px] font-semibold uppercase tracking-wider text-[#544D44]">Riwayat Audit</span>
                    <button type="button" onclick="app.renderInboundActivityLog()" class="text-[11px] text-[#1B4D63] hover:underline font-semibold">Refresh</button>
                </div>
                <div class="overflow-x-auto max-h-60 overflow-y-auto">
                    <table class="w-full text-left border-collapse text-[11px] font-mono">
                        <thead>
                            <tr class="text-[#756C5F] border-b border-[#DDD5C5] uppercase">
                                <th class="py-1 pr-1">Waktu</th>
                                <th class="py-1 px-1">Tahap</th>
                                <th class="py-1 px-1">Aktivitas</th>
                                <th class="py-1 pl-1 text-right">Status</th>
                            </tr>
                        </thead>
                        <tbody id="inb-activity-log-tbody" class="divide-y divide-[#DDD5C5] text-[#3D372F]">
                            <tr><td colspan="4" class="py-4 text-center text-[#756C5F]">Memuat riwayat aktivitas...</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="bg-[#EFE9DE] border border-[#DDD5C5] rounded-md p-2.5 space-y-1.5">
                <div class="flex items-center justify-between">
                    <span class="text-[11px] font-semibold uppercase text-[#544D44]">Konsol Simulasi</span>
                    <span class="text-[11px] font-mono text-[#1F6B48] font-semibold">LIVE</span>
                </div>
                <div id="terminal-output" class="bg-[#FBF9F5] border border-[#DDD5C5] rounded p-2 font-mono text-[11px] text-[#3D372F] max-h-44 overflow-y-auto space-y-1"></div>
            </div>
        </div>

        <!-- SUB-TAB 3: IOT E-SEAL TELEMETRY & CHECKLIST -->
        <div id="dock-content-iot" class="hidden flex-1 overflow-y-auto space-y-2.5 pr-0.5">
            <div class="bg-[#EFE9DE] border border-[#DDD5C5] rounded-md p-2.5 space-y-2">
                <div class="grid grid-cols-2 gap-2 text-xs">
                    <div class="bg-[#FBF9F5] p-2 rounded border border-[#DDD5C5]">
                        <span class="text-[11px] text-[#756C5F] block">ID Segel E-Seal</span>
                        <span id="ui-sscc" class="font-mono font-semibold text-[#1B4D63] truncate block mt-0.5">-</span>
                    </div>
                    <div class="bg-[#FBF9F5] p-2 rounded border border-[#DDD5C5]">
                        <span class="text-[11px] text-[#756C5F] block">Baterai</span>
                        <span id="ui-battery" class="font-mono font-semibold text-[#1F6B48] block mt-0.5">-</span>
                    </div>
                    <div class="bg-[#FBF9F5] p-2 rounded border border-[#DDD5C5]">
                        <span class="text-[11px] text-[#756C5F] block">Sinyal</span>
                        <span id="ui-signal" class="font-mono font-semibold text-[#3D372F] block mt-0.5">-</span>
                    </div>
                    <div class="bg-[#FBF9F5] p-2 rounded border border-[#DDD5C5]">
                        <span class="text-[11px] text-[#756C5F] block">Timbangan</span>
                        <span id="ui-weight" class="font-mono font-semibold text-[#1F6B48] block mt-0.5">SESUAI</span>
                    </div>
                </div>
                <span id="ui-sensor" class="hidden"></span>

                <div id="ui-lock-panel" class="bg-[#FBF9F5] p-2.5 rounded-md border border-[#DDD5C5] flex items-center gap-2.5 relative overflow-hidden">
                    <div id="ui-lock-glow" class="hidden"></div>
                    <div id="ui-lock-icon-bg" class="w-8 h-8 rounded bg-[#EAE3D5] flex items-center justify-center border border-[#DDD5C5] shrink-0">
                        <i id="ui-lock-icon" class="fa-solid fa-lock text-[#544D44] text-xs"></i>
                    </div>
                    <div class="min-w-0">
                        <h4 id="ui-lock-title" class="text-xs font-bold text-[#1F1D1A] uppercase truncate">STANDBY</h4>
                        <p id="ui-lock-desc" class="text-[11px] text-[#756C5F] truncate">Menunggu kontainer aktif...</p>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-1.5">
                    <button id="btn-out-tamper" onclick="app.simulateActiveTamper()" class="py-1.5 px-2 bg-[#FBECEB] hover:bg-[#FEE2E2] text-[#A32A29] rounded-md text-[11px] font-semibold border border-[#E8BCB9] transition">Uji Sabotase</button>
                    <button id="btn-out-restore" onclick="app.restoreActiveTamper()" class="py-1.5 px-2 bg-[#FBF9F5] hover:bg-[#EBF5EE] text-[#1F6B48] rounded-md text-[11px] font-semibold border border-[#BBDCC6] transition">Pulihkan Segel</button>
                </div>
            </div>

            <div id="outbound-hud-overlay" class="bg-[#EFE9DE] border border-[#DDD5C5] rounded-md p-2.5 space-y-2 text-xs">
                <div class="flex items-center justify-between border-b border-[#DDD5C5] pb-1.5">
                    <span id="outbound-hud-badge" class="text-[11px] font-semibold uppercase text-[#1F6B48]">Validasi Outbound</span>
                    <span id="outbound-hud-title" class="hidden">Scanner, Segel BC &amp; Slot Kapal</span>
                    <span id="outbound-hud-status-badge" class="font-mono text-[11px] text-[#1B4D63] truncate">STANDBY</span>
                </div>
                <div id="outbound-hud-checklist" class="space-y-1 font-mono text-[11px]">
                    <div id="hud-chk-1" class="p-1.5 rounded bg-[#FBF9F5] border border-[#DDD5C5] text-[#544D44] flex items-center gap-2">
                        <span id="hud-chk-1-icon" class="w-5 h-5 rounded bg-[#EAE3D5] text-[#544D44] font-semibold flex items-center justify-center shrink-0 text-[11px]">1</span>
                        <span id="hud-chk-1-text" class="truncate">Portal Scanner Gate-In</span>
                    </div>
                    <div id="hud-chk-2" class="p-1.5 rounded bg-[#FBF9F5] border border-[#DDD5C5] text-[#544D44] flex items-center gap-2">
                        <span id="hud-chk-2-icon" class="w-5 h-5 rounded bg-[#EAE3D5] text-[#544D44] font-semibold flex items-center justify-center shrink-0 text-[11px]">2</span>
                        <span id="hud-chk-2-text" class="truncate">Pemeriksaan BC di Penampungan</span>
                    </div>
                    <div id="hud-chk-3" class="p-1.5 rounded bg-[#FBF9F5] border border-[#DDD5C5] text-[#544D44] flex items-center gap-2">
                        <span id="hud-chk-3-icon" class="w-5 h-5 rounded bg-[#EAE3D5] text-[#544D44] font-semibold flex items-center justify-center shrink-0 text-[11px]">3</span>
                        <span id="hud-chk-3-text" class="truncate">Kunci Segel oleh Bea Cukai</span>
                    </div>
                    <div id="hud-chk-4" class="p-1.5 rounded bg-[#FBF9F5] border border-[#DDD5C5] text-[#544D44] flex items-center gap-2">
                        <span id="hud-chk-4-icon" class="w-5 h-5 rounded bg-[#EAE3D5] text-[#544D44] font-semibold flex items-center justify-center shrink-0 text-[11px]">4</span>
                        <span id="hud-chk-4-text" class="truncate">Validasi Slot di Kapal</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- SUB-TAB 4: KENDALI FASILITAS & MANIFEST KAPAL -->
        <div id="dock-content-facility" class="hidden flex-1 overflow-y-auto space-y-2.5 pr-0.5">
            <div class="bg-[#EFE9DE] border border-[#DDD5C5] rounded-md p-3 space-y-2">
                <div class="text-[11px] font-semibold uppercase tracking-wider text-[#544D44]">Skenario Terminal Multi-Kontainer</div>
                <p class="text-[11px] text-[#756C5F] leading-relaxed">Isi yard &amp; dek kapal secara instan dengan beberapa kontainer aktif agar simulasi terlihat realistis.</p>
                <button id="btn-3d-seed-realistic" type="button" onclick="window.app && app.seedRealisticTerminalManifest && app.seedRealisticTerminalManifest()" class="w-full py-2 px-3 rounded-md bg-[#1B4D63] hover:bg-[#143B4D] text-white text-xs font-semibold transition">
                    Muat Skenario Terminal Aktif
                </button>
                <button id="btn-sail-vessel-partial" type="button" onclick="window.app && app.sailVessel && app.sailVessel(true)" class="w-full py-1.5 px-3 rounded-md bg-[#FBF9F5] hover:bg-[#FBF3E0] border border-[#EBD39D] text-[#8F5B0A] text-[11px] font-semibold transition">
                    Override: Berangkatkan Kapal Parsial
                </button>
            </div>
            <div class="bg-[#EFE9DE] border border-[#DDD5C5] rounded-md p-3 space-y-2">
                <div class="text-[11px] font-semibold uppercase tracking-wider text-[#544D44]">Kontrol Pintu Gudang PLB</div>
                <div class="grid grid-cols-2 gap-1.5 text-xs">
                    <button onclick="sim3D.setWarehouseLargeDoorOpen(true)" class="px-2.5 py-2 rounded bg-[#FBF9F5] hover:bg-[#EAE3D5] border border-[#C9BFA9] text-[#1F1D1A] text-[11px] font-semibold transition">Buka Pintu Utama</button>
                    <button onclick="sim3D.setWarehouseLargeDoorOpen(false)" class="px-2.5 py-2 rounded bg-[#FBF9F5] hover:bg-[#EAE3D5] border border-[#C9BFA9] text-[#544D44] text-[11px] font-medium transition">Tutup Pintu Utama</button>
                    <button onclick="sim3D.setWarehouseSmallDoorOpen(true)" class="px-2.5 py-2 rounded bg-[#FBF9F5] hover:bg-[#EAE3D5] border border-[#C9BFA9] text-[#1F1D1A] text-[11px] font-semibold transition">Buka Pintu Samping</button>
                    <button onclick="sim3D.setWarehouseSmallDoorOpen(false)" class="px-2.5 py-2 rounded bg-[#FBF9F5] hover:bg-[#EAE3D5] border border-[#C9BFA9] text-[#544D44] text-[11px] font-medium transition">Tutup Pintu Samping</button>
                </div>
            </div>
        </div>
    </aside>

    <!-- 4. DAYLIGHT FLOATING STAGE DIRECTOR ACTION BAR -->
    <div id="stage-director-overlay" class="hidden absolute bottom-3 left-3 right-3 md:right-[352px] xl:right-[368px] max-w-[920px] z-20 rounded-lg bg-[#FBF9F5]/95 border border-[#D4CAB6] shadow-md overflow-hidden text-[#1F1D1A] transition-all duration-200">
        <div class="px-3.5 py-2 border-b border-[#DDD5C5] flex items-center justify-between gap-2 bg-[#EFE9DE]">
            <div class="flex items-center gap-2 min-w-0 flex-1 overflow-hidden">
                <span id="director-closeup-pill" class="px-2 py-0.5 rounded bg-[#E6F0F4] border border-[#B4CED9] font-mono text-[11px] font-semibold text-[#1B4D63] uppercase tracking-wider shrink-0 whitespace-nowrap">OUTBOUND · 1/5</span>
                <span id="director-stage-badge" class="text-xs font-semibold text-[#1F1D1A] truncate min-w-0">Menunggu Tahap</span>
                <span id="director-verdict-banner" class="hidden xl:inline-flex items-center gap-1.5 px-2 py-0.5 rounded text-[11px] font-medium border shrink-0 whitespace-nowrap bg-[#EBF5EE] border-[#BBDCC6] text-[#1F6B48]">
                    <span id="director-verdict-dot" class="w-1.5 h-1.5 rounded-full bg-[#16A34A] shrink-0"></span>
                    <span id="director-verdict-text">Manifes Cocok</span>
                    <span id="director-verdict-tag" class="font-mono text-[11px] font-semibold">VALID</span>
                </span>
            </div>
            <div class="flex items-center gap-1 shrink-0">
                <button type="button" id="btn-director-replay" onclick="app.replayActiveDirectorStage()" title="Putar ulang animasi tahap ini" class="px-2 py-1 rounded bg-[#FBF9F5] hover:bg-[#EAE3D5] text-[#3D372F] border border-[#C9BFA9] text-[11px] font-medium transition whitespace-nowrap">Replay</button>
                <button type="button" id="btn-director-eseal" onclick="app.inspectActiveEsealWithStickman()" title="Close-up E-Seal dengan Stickman POV" class="px-2 py-1 rounded bg-[#FBF9F5] hover:bg-[#EAE3D5] text-[#3D372F] border border-[#C9BFA9] text-[11px] font-medium transition whitespace-nowrap">E-Seal</button>
                <button type="button" id="btn-director-min" onclick="app.toggleStageDirectorMinimize()" title="Perkecil / Luaskan panel bawah" class="w-6 h-6 rounded bg-[#FBF9F5] hover:bg-[#EAE3D5] text-[#544D44] text-[11px] flex items-center justify-center border border-[#C9BFA9] transition shrink-0">
                    <i id="director-min-icon" class="fa-solid fa-chevron-down"></i>
                </button>
                <button type="button" onclick="app.hideStageDirectorOverlay()" title="Tutup panel tahap" class="w-6 h-6 rounded bg-[#FBF9F5] hover:bg-[#FBECEB] text-[#544D44] hover:text-[#A32A29] text-[11px] flex items-center justify-center border border-[#C9BFA9] transition shrink-0">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
        </div>

        <div id="director-body-wrap" class="grid grid-cols-1 lg:grid-cols-12 divide-y lg:divide-y-0 lg:divide-x divide-[#DDD5C5]">
            <div class="lg:col-span-6 px-4 py-2.5 flex flex-col justify-between gap-2 min-w-0">
                <div class="space-y-0.5">
                    <div class="flex items-center justify-between gap-2">
                        <h4 id="director-case-title" class="text-[13px] font-bold text-[#1F1D1A] truncate">-</h4>
                        <span id="director-verdict-mobile" class="sm:hidden font-mono text-[11px] font-semibold text-[#1F6B48] shrink-0"></span>
                    </div>
                    <p id="director-case-desc" class="text-xs text-[#544D44] leading-relaxed">-</p>
                </div>
                <div id="director-case-metrics" class="flex flex-wrap items-center gap-x-3 gap-y-1 pt-2 border-t border-[#DDD5C5] font-mono text-[11px] text-[#3D372F]"></div>
            </div>

            <div class="lg:col-span-6 px-4 py-2.5 flex flex-col justify-center gap-1.5 min-w-0 bg-[#EFE9DE]">
                <div class="flex items-center justify-between text-[11px] font-semibold uppercase tracking-wider text-[#756C5F]">
                    <span>Pilih Tindakan (Sync MySQL)</span>
                    <span class="font-mono text-[#756C5F]">Auto-Follow</span>
                </div>
                <div id="director-choices-grid" class="grid grid-cols-1 gap-1.5"></div>
            </div>
        </div>
    </div>

    <!-- INDEPENDENT FLOATING ANIMATION STATUS PILL -->
    <div id="director-anim-status" class="hidden absolute bottom-3 left-3 z-30 max-w-xl rounded-md bg-[#FBF9F5] border border-[#1B4D63] shadow-md px-3.5 py-2 text-[#1F1D1A] text-xs font-semibold flex items-center gap-2.5 pointer-events-none">
        <i class="fa-solid fa-circle-notch fa-spin text-[#1B4D63] text-xs shrink-0"></i>
        <span id="director-anim-status-text" class="truncate">Memproses animasi 3D...</span>
    </div>

    <!-- COMPLETION RESET TOAST -->
    <div id="sim-completion-toast" class="hidden absolute top-16 left-1/2 -translate-x-1/2 z-40 rounded-md bg-[#FBF9F5] border border-[#BBDCC6] shadow-md px-4 py-2.5 flex items-center gap-2.5 text-[#1F6B48] max-w-xl">
        <i class="fa-solid fa-circle-check text-[#16A34A] text-sm shrink-0"></i>
        <div id="sim-completion-toast-text" class="text-xs font-semibold text-[#1F1D1A]">Simulasi selesai &amp; data tercatat di Database.</div>
    </div>

    <!-- INTERACTIVE 3D JT701 E-SEAL CLICK-TO-LOCK/UNLOCK PROMPT -->
    <div id="eseal-click-prompt" class="hidden absolute top-14 left-3 right-3 md:right-[360px] mx-auto w-fit max-w-md z-30 rounded-lg bg-[#FBF9F5] border border-[#1B4D63] shadow-md px-3.5 py-2.5 flex items-center gap-3 text-[#1F1D1A] transition-all duration-200">
        <span class="w-2.5 h-2.5 rounded-full bg-[#D97706] shrink-0"></span>
        <div class="min-w-0">
            <div id="eseal-prompt-title" class="text-xs font-bold text-[#1F1D1A]">Jointech JT701 E-Seal Terpasang</div>
            <div id="eseal-prompt-sub" class="text-[11px] text-[#544D44]">Klik unit <strong class="text-[#1B4D63]">E-Seal JT701</strong> pada pintu kontainer 3D atau tekan tombol konfirmasi.</div>
        </div>
        <button id="btn-eseal-interactive-lock" type="button" onclick="window.sim3D && sim3D.confirmInteractiveEsealLock()" class="px-3 py-1.5 rounded-md bg-[#1F6B48] hover:bg-[#175237] text-white text-xs font-semibold whitespace-nowrap transition flex items-center gap-1.5 shrink-0 cursor-pointer">
            <i id="btn-eseal-interactive-icon" class="fa-solid fa-lock text-[11px]"></i>
            <span id="btn-eseal-interactive-text">Kunci E-Seal JT701</span>
        </button>
    </div>

    <!-- INTERACTIVE POP-UP MODAL: PEMILIHAN & VALIDASI SLOT KAPAL (DAYLIGHT CLEAN) -->
    <div id="modal-vessel-slot-picker" class="hidden absolute inset-0 z-40 bg-[#1F1D1A]/40 flex items-center justify-center p-4">
        <div class="bg-[#FBF9F5] max-w-xl w-full rounded-lg p-5 border border-[#D4CAB6] shadow-xl space-y-4 text-[#1F1D1A]">
            <div class="flex items-start justify-between gap-3 border-b border-[#DDD5C5] pb-3">
                <div>
                    <div class="flex items-center gap-2">
                        <span class="px-2 py-0.5 rounded bg-[#EBF5EE] text-[#1F6B48] border border-[#BBDCC6] font-mono text-[11px] font-semibold uppercase">Segel Bea Cukai Terkunci</span>
                        <span class="px-2 py-0.5 rounded bg-[#E6F0F4] text-[#1B4D63] border border-[#B4CED9] font-mono text-[11px] font-semibold">Tahap 5 · Vessel Bay</span>
                    </div>
                    <h3 class="text-sm font-bold text-[#1F1D1A] mt-2">Pilih &amp; Validasi Slot Palka Kapal (<span id="vsp-vessel-name" class="text-[#1B4D63]">MV Evergreen Glory</span>)</h3>
                    <p class="text-xs text-[#544D44] mt-0.5">Kontainer <strong id="vsp-container-no" class="text-[#1F1D1A] font-mono">-</strong> resmi disegel Bea Cukai. Pilih slot palka kapal sebelum STS-02 melakukan pemuatan.</p>
                </div>
                <button type="button" onclick="app.closeVesselSlotPickerModal()" class="w-8 h-8 rounded-md bg-[#FBF9F5] hover:bg-[#EAE3D5] border border-[#C9BFA9] text-[#756C5F] hover:text-[#1F1D1A] flex items-center justify-center text-xs shrink-0">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <div class="bg-[#EFE9DE] border border-[#DDD5C5] rounded-md p-3.5 space-y-2.5">
                <div class="flex flex-wrap items-center justify-between gap-2 text-[11px]">
                    <span class="font-semibold text-[#3D372F] uppercase tracking-wider">Denah Palka Kapal (Vessel Slot Grid)</span>
                    <div class="flex items-center gap-3 font-mono text-[11px]">
                        <span class="text-[#1F6B48]">● Kosong</span>
                        <span class="text-[#A32A29]">● Terisi</span>
                        <span class="text-[#1B4D63]">● Dipilih</span>
                    </div>
                </div>
                <div id="vsp-slot-grid" class="grid grid-cols-4 gap-2 text-left font-mono text-[11px]"></div>
            </div>

            <div id="vsp-validation-feedback" class="bg-[#EBF5EE] border border-[#BBDCC6] rounded-md p-3 text-xs space-y-1">
                <div class="font-semibold text-[#1F6B48]" id="vsp-fb-title">Slot BAY2-S3 Tersedia (KOSONG)</div>
                <div class="text-[#3D372F] text-xs" id="vsp-fb-desc">Slot palka siap menampung kontainer ekspor dan lolos pemeriksaan anti-manipulasi slot.</div>
            </div>

            <div class="flex items-center gap-2 pt-1">
                <button type="button" id="vsp-btn-save-slot" onclick="app.confirmVesselSlotPickerChoice(false)" class="px-3.5 py-2 rounded-md bg-[#FBF9F5] hover:bg-[#EFE9DE] text-[#3D372F] border border-[#C9BFA9] text-xs font-semibold transition">
                    Simpan Slot
                </button>
                <button type="button" id="vsp-btn-confirm-load" onclick="app.confirmVesselSlotPickerChoice(true)" class="flex-1 py-2 px-4 rounded-md bg-[#1B4D63] hover:bg-[#143B4D] text-white text-xs font-semibold transition flex items-center justify-center gap-2">
                    <span>Kunci Slot (<span id="vsp-selected-label">BAY2-S3</span>) &amp; Muat STS-02</span>
                </button>
            </div>
        </div>
    </div>

    <div id="roblox-prompt" class="absolute pointer-events-none z-30 hidden -translate-x-1/2 -translate-y-1/2">
        <div class="bg-[#FBF9F5] border border-[#C9BFA9] pl-2 pr-4 py-2 rounded-md flex items-center gap-3 shadow-md">
            <div id="roblox-prompt-key" class="w-7 h-7 bg-[#1B4D63] text-white font-mono font-bold flex items-center justify-center rounded text-sm">F</div>
            <span id="roblox-prompt-text" class="text-[#1F1D1A] font-semibold text-xs">Periksa Dokumen</span>
        </div>
    </div>

    <div id="gate02-controls" class="absolute bottom-6 left-6 z-30 hidden w-72 bg-[#FBF9F5] border border-[#D4CAB6] rounded-lg p-3.5 shadow-md">
        <div class="mb-2.5">
            <div class="text-[11px] font-semibold text-[#1F6B48] uppercase">Gate 02 · Outbound</div>
            <div id="gate02-control-status" class="text-xs text-[#544D44] mt-0.5">Truk siap diperiksa</div>
        </div>
        <div class="grid grid-cols-2 gap-2">
            <button id="btn-gate02-inspect" onclick="app.inspectOutboundDocuments()" class="px-2.5 py-2 rounded-md bg-[#FBF3E0] hover:bg-[#FEF3C7] border border-[#EBD39D] text-[#8F5B0A] text-[11px] font-semibold">Periksa Dokumen</button>
            <button id="btn-gate02-open" onclick="app.openOutboundGateManual()" class="px-2.5 py-2 rounded-md bg-[#1F6B48] hover:bg-[#175237] text-white text-[11px] font-semibold disabled:opacity-40" disabled>Angkat Gerbang</button>
        </div>
    </div>

    <!-- Inspection Checkpoint Modal (Daylight Clean) -->
    <div id="inspection-overlay" class="absolute inset-0 bg-[#1F1D1A]/40 z-40 flex items-center justify-center p-4 hidden">
        <div class="bg-[#FBF9F5] max-w-md w-full rounded-lg p-5 border border-[#D4CAB6] shadow-xl space-y-3.5 text-[#1F1D1A]">
            <div class="flex items-center justify-between border-b border-[#DDD5C5] pb-2.5">
                <h4 class="text-xs font-bold text-[#1F1D1A] uppercase">Pos Pemeriksaan Kepabeanan (PLB Gate)</h4>
                <span class="text-[11px] bg-[#FBF3E0] text-[#8F5B0A] border border-[#EBD39D] font-mono px-2 py-0.5 rounded">STOP AT GATE</span>
            </div>
            <div class="bg-[#EFE9DE] p-3 rounded-md border border-[#DDD5C5] text-xs space-y-1.5 font-mono">
                <div class="flex justify-between"><span class="text-[#756C5F]">No. Polisi Truk:</span><span id="chk-plate" class="text-[#1F1D1A] font-semibold">-</span></div>
                <div class="flex justify-between"><span class="text-[#756C5F]">ID E-Seal:</span><span id="chk-sscc" class="text-[#1B4D63] font-semibold">-</span></div>
                <div class="flex justify-between"><span class="text-[#756C5F]">Dokumen Pabean:</span><span id="chk-doc" class="text-[#1F1D1A]">-</span></div>
                <div class="flex justify-between"><span class="text-[#756C5F]">Timbangan Aktual:</span><span id="chk-weight-display" class="text-[#1F6B48] font-semibold">-</span></div>
                <div class="flex justify-between"><span class="text-[#756C5F]">Keputusan CEISA:</span><span id="chk-ceisa-status" class="text-[#1F6B48] font-semibold uppercase">SPPB VALID</span></div>
            </div>
            <div class="space-y-1.5 text-xs text-[#3D372F]">
                <label class="flex items-center gap-2"><input type="checkbox" id="v-doc" checked class="accent-[#1B4D63]"><span>1. Dokumen BC 2.3 &amp; Manifest Cocok</span></label>
                <label class="flex items-center gap-2"><input type="checkbox" id="v-seal" checked class="accent-[#1B4D63]"><span>2. Segel E-Seal Utuh</span></label>
                <label class="flex items-center gap-2"><input type="checkbox" id="v-weight" checked class="accent-[#1B4D63]"><span>3. Selisih Timbangan &lt; 5%</span></label>
            </div>
            <div class="pt-1 flex gap-2">
                <button onclick="app.closeInspectionModal()" class="px-3 py-2 bg-[#FBF9F5] hover:bg-[#EFE9DE] border border-[#C9BFA9] text-[#3D372F] rounded-md text-xs font-semibold">Kembali</button>
                <button onclick="app.confirmInspectionRelease()" class="flex-1 py-2 bg-[#1F6B48] hover:bg-[#175237] text-white rounded-md text-xs font-semibold">Otorisasi &amp; Lepas E-Seal</button>
                <button onclick="app.rejectInspectionHold()" class="px-3 py-2 bg-[#FBECEB] hover:bg-[#FEE2E2] border border-[#E8BCB9] text-[#A32A29] rounded-md text-xs font-semibold">Tahan</button>
            </div>
        </div>
    </div>

    <!-- Single Container Reset Confirmation Modal -->
    <div id="modal-reset-single-container" class="absolute inset-0 bg-[#1F1D1A]/40 z-40 flex items-center justify-center p-4 hidden">
        <div class="bg-[#FBF9F5] max-w-sm w-full rounded-lg p-5 border border-[#D4CAB6] shadow-xl space-y-3.5 text-[#1F1D1A]">
            <div class="flex items-center justify-between border-b border-[#DDD5C5] pb-2.5">
                <h4 class="text-xs font-bold text-[#1F1D1A]">Reset Simulasi Kontainer Ini</h4>
                <span class="text-[11px] bg-[#FBF3E0] text-[#8F5B0A] border border-[#EBD39D] font-mono px-2 py-0.5 rounded">KONFIRMASI</span>
            </div>
            <p class="text-xs text-[#544D44] leading-relaxed">
                Kembalikan kontainer <span id="reset-modal-container-no" class="font-mono font-semibold text-[#1B4D63]">-</span> ke <strong>Tahap 0 (Registered)</strong>, kosongkan slot Yard, dan kunci ulang E-Seal (<code class="text-[#A32A29]">LOCKED</code>)?
            </p>
            <div class="pt-1 flex gap-2">
                <button type="button" onclick="document.getElementById('modal-reset-single-container').classList.add('hidden')" class="flex-1 py-2 bg-[#FBF9F5] hover:bg-[#EFE9DE] border border-[#C9BFA9] text-[#3D372F] rounded-md text-xs font-semibold transition">Batal</button>
                <button type="button" onclick="app.confirmResetSingleContainer()" class="flex-1 py-2 bg-[#8F5B0A] hover:bg-[#8F5B0A] text-white rounded-md text-xs font-semibold transition">Ya, Reset</button>
            </div>
        </div>
    </div>

    <!-- Hidden Compatibility DOM Nodes -->
    <div class="hidden" aria-hidden="true">
        <span id="truck-plate"></span>
        <span id="m-doc"></span>
        <span id="m-hs"></span>
        <span id="m-firm"></span>
        <span id="m-kg"></span>
        <span id="kpi-trucks"></span>
        <span id="kpi-clear"></span>
        <span id="kpi-dwell"></span>
    </div>
</div>

<script>
    let isDockOpen = true;
    window.currentFocusedInboundStage = 1;

    function switchFocusedInboundStage(stageNum) {
        const target = Math.min(5, Math.max(1, Number(stageNum || 1)));
        window.currentFocusedInboundStage = target;
        for (let i = 1; i <= 5; i++) {
            const mod = document.getElementById('inb-mod-stage' + i);
            if (mod) mod.classList.toggle('hidden', i !== target);
        }
        const subStatus = document.getElementById('inb-active-substatus');
        if (subStatus) subStatus.innerText = `TAHAP ${target}/5`;
    }

    function toggleControlDock() {
        const dock = document.getElementById('control-dock');
        const btn = document.getElementById('btn-toggle-dock');
        const icon = document.getElementById('toggle-dock-icon');
        const text = document.getElementById('toggle-dock-text');
        const director = document.getElementById('stage-director-overlay');
        const esealPrompt = document.getElementById('eseal-click-prompt');
        const topLeftStack = document.getElementById('hud-topleft-stack');
        isDockOpen = !isDockOpen;

        if (dock) {
            if (isDockOpen) {
                dock.style.transform = 'translateX(0)';
                dock.style.opacity = '1';
                dock.style.pointerEvents = 'auto';
            } else {
                dock.style.transform = 'translateX(calc(100% + 2rem))';
                dock.style.opacity = '0';
                dock.style.pointerEvents = 'none';
            }
        }
        if (director) director.style.right = isDockOpen ? '' : '12px';
        if (esealPrompt) esealPrompt.style.right = isDockOpen ? '' : '12px';
        if (topLeftStack) topLeftStack.style.right = isDockOpen ? '' : '12px';
        if (btn && icon && text) {
            if (isDockOpen) {
                icon.className = 'fa-solid fa-sliders text-[#1B4D63] text-[11px]';
                text.innerText = 'Panel Kendali';
            } else {
                icon.className = 'fa-solid fa-chevron-left text-[#1B4D63] text-[11px]';
                text.innerText = 'Buka Kendali';
            }
        }
    }

    function switchDockSubTab(tab) {
        const contentOps = document.getElementById('dock-content-ops');
        const contentLog = document.getElementById('dock-content-log');
        const contentIot = document.getElementById('dock-content-iot');
        const contentFacility = document.getElementById('dock-content-facility');

        const btnOps = document.getElementById('tab-btn-ops');
        const btnLog = document.getElementById('tab-btn-log');
        const btnIot = document.getElementById('tab-btn-iot');
        const btnFacility = document.getElementById('tab-btn-facility');

        const activeCls = 'py-1 px-1.5 rounded font-semibold bg-[#E6F0F4] text-[#1B4D63] flex items-center justify-center transition';
        const inactiveCls = 'py-1 px-1.5 rounded font-medium text-[#756C5F] hover:text-[#1F1D1A] hover:bg-[#EFE9DE] flex items-center justify-center transition';

        if (contentOps) contentOps.classList.toggle('hidden', tab !== 'ops');
        if (contentLog) contentLog.classList.toggle('hidden', tab !== 'log');
        if (contentIot) contentIot.classList.toggle('hidden', tab !== 'iot');
        if (contentFacility) contentFacility.classList.toggle('hidden', tab !== 'facility');

        if (btnOps) btnOps.className = (tab === 'ops') ? activeCls : inactiveCls;
        if (btnLog) btnLog.className = (tab === 'log') ? activeCls : inactiveCls;
        if (btnIot) btnIot.className = (tab === 'iot') ? activeCls : inactiveCls;
        if (btnFacility) btnFacility.className = (tab === 'facility') ? activeCls : inactiveCls;

        if (tab === 'log' && window.app && typeof window.app.renderInboundActivityLog === 'function') {
            window.app.renderInboundActivityLog();
        }
    }

    window.addEventListener('DOMContentLoaded', () => {
        const params = new URLSearchParams(window.location.search);
        const mode = (params.get('mode') || '').toUpperCase();
        const cam = (params.get('cam') || '').toUpperCase();
        const subtab = (params.get('subtab') || '').toLowerCase();
        setTimeout(() => {
            if (mode === 'OUTBOUND' && window.app) app.switchScenarioMode('OUTBOUND');
            if (subtab) switchDockSubTab(subtab);
            if (cam && window.sim3D) {
                if (cam === 'GATE_TRUCK') {
                    sim3D.setScenarioContainerBrand('EVERGREEN');
                    sim3D.setContainerLoaded(true, 'LOCKED');
                    sim3D.setTruckPosition(-32.5, 0, 40.5, Math.PI);
                    sim3D.setScanning(true, 'SUCCESS');
                    sim3D.setBarrierGateOpen(true);
                    sim3D.setCameraPreset('GATE', true);
                } else {
                    sim3D.setCameraPreset(cam, true);
                }
            }
        }, 450);
    });
</script>
