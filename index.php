<?php
/**
 * Sistem Logistik Lintas Batas (PLB) & E-Seal Terintegrasi - Kelompok 8
 * Main Entry Point (PHP + MySQL)
 */

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/api.php';

// Preload database state for instant zero-latency rendering
try {
    $db = getDB();
    $initialDbData = getInitialData($db);
} catch (Exception $e) {
    $initialDbData = null;
}

// 1. Header & HTML Head
require_once __DIR__ . '/includes/header.php';
?>

<!-- Pass MySQL Database State to Frontend JavaScript -->
<script>
    window.INITIAL_DB_DATA = <?= json_encode($initialDbData, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
</script>

<?php
$hasDeepFlowParam = !empty($_GET['demo_outbound']) || !empty($_GET['modal']) || !empty($_GET['doc']);
$defaultPage = $hasDeepFlowParam ? 'dashboard' : 'landing';
$initialPage = isset($_GET['page']) ? $_GET['page'] : (isset($_GET['view']) ? $_GET['view'] : $defaultPage);
$is3D = ($initialPage === '3d' || $initialPage === 'simulasi');

// 2. Sidebar Kiri (Navigasi Baru — disembunyikan otomatis saat di Landing Page)
require_once __DIR__ . '/includes/command_nav.php';
?>

<!-- MAIN CONTENT AREA (Fleksibel Memenuhi Sisa Ruang — Warm Cream Canvas) -->
<main id="plb-main" class="flex-1 flex flex-col h-full min-w-0 overflow-hidden bg-[#F4EFE6] relative">

<!-- PERSISTENT GUIDED CROSS-PAGE HANDOFF BANNER (OPSI B — WARM DEEP MARITIME TEAL) -->
<div id="plb-handoff-banner" style="background-color:#1B3B4B; color:#FBF9F5;" class="hidden shrink-0 border-b border-[#143B4D] px-5 py-2.5 flex flex-wrap items-center justify-between gap-3 z-30">
    <div class="flex items-center gap-3 min-w-0 flex-1">
        <span id="plb-handoff-pill" class="px-2 py-0.5 rounded bg-[#2B647E] text-[#FBF9F5] font-mono text-[11px] font-semibold uppercase tracking-wider shrink-0">
            SIMULASI TERPANDU
        </span>
        <div class="min-w-0">
            <div id="plb-handoff-title" class="text-[13px] font-semibold text-[#FBF9F5] truncate">Menjalankan Tahap Departemen</div>
            <div id="plb-handoff-desc" class="text-[12px] text-[#D8E5EB] truncate">Klik tombol aksi yang disorot di bawah, lalu layar otomatis kembali ke Live Yard 3D.</div>
        </div>
    </div>
    <div class="flex items-center gap-2 shrink-0">
        <button id="btn-plb-handoff-primary" type="button" onclick="window.app && app.executeHandoffPrimaryAction && app.executeHandoffPrimaryAction()" class="hidden px-3 py-1.5 rounded-md bg-[#1F6B48] hover:bg-[#175237] text-[#FBF9F5] text-xs font-semibold transition inline-flex items-center gap-1.5">
            <span id="btn-plb-handoff-primary-lbl">Lanjut di 3D</span>
        </button>
        <button id="btn-plb-handoff-back" type="button" onclick="window.app && app.returnTo3dFromHandoff && app.returnTo3dFromHandoff()" class="px-3 py-1.5 rounded-md bg-white/10 hover:bg-white/20 border border-white/20 text-[#FBF9F5] text-xs font-semibold transition inline-flex items-center gap-1.5">
            <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i>
            <span>Kembali ke Live Yard 3D</span>
        </button>
        <button type="button" onclick="window.app && app.clearGuidedHandoff && app.clearGuidedHandoff()" title="Tutup Panduan" class="p-1.5 rounded-md bg-transparent hover:bg-white/15 text-[#D8E5EB] hover:text-white transition inline-flex items-center justify-center">
            <i data-lucide="x" class="w-4 h-4"></i>
        </button>
    </div>
</div>

<?php
// 2b. Landing Page (Portal Depan PLB·TOS)
require_once __DIR__ . '/views/page_landing.php';

// 3. Halaman Dashboard Utama (Overview 4 Layer)
require_once __DIR__ . '/views/page_dashboard.php';

// 3b. Halaman Input Data Kontainer & Skenario Simulasi (Inbound & Outbound)
require_once __DIR__ . '/views/page_input_simulasi.php';

// 3c. Halaman Simulasi 5-Tahap PoC REST API & JSON (Inbound & Outbound)
require_once __DIR__ . '/views/page_simulasi_api.php';

// 4. Halaman Manajemen Operasional (WMS & TMS)
require_once __DIR__ . '/views/page_operasional.php';

// 4b. Halaman ERP Keuangan, Billing Logistik & Orchestrator CEISA
require_once __DIR__ . '/views/page_erp.php';

// 5. Halaman Kepatuhan Pabean (CEISA 4.0 Host-to-Host)
require_once __DIR__ . '/views/page_customs.php';

// 6. Halaman Security Audit & Exception Center
require_once __DIR__ . '/views/page_security.php';

// 6b. Halaman Autonomous AI Agent & Supply Chain Orchestrator
require_once __DIR__ . '/views/page_ai_agent.php';

// 7. Halaman Pengaturan Sistem
require_once __DIR__ . '/views/page_settings.php';
?>

<!-- 4. Penanganan Kode 3D (Immersive HUD 100% Full Viewport) -->
<div id="page-3d" class="<?= $is3D ? '' : 'hidden' ?> w-full h-full relative">
<?php
// Tampilan 3D Immersive Full Viewport
require_once __DIR__ . '/views/tab_simulasi.php';
?>
</div><!-- /#page-3d -->

</main><!-- /#plb-main -->

<?php
// 5. Interactive Modals
require_once __DIR__ . '/includes/modals.php';

// 6. Footer & JavaScript scripts
require_once __DIR__ . '/includes/footer.php';
?>
