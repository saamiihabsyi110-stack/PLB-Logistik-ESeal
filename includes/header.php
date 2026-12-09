<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PT Marunda Terminal Otomasi (MTO) — PLB·TOS v4.0</title>
    <link rel="icon" type="image/svg+xml" href="assets/img/mto-logo.svg">
    <!-- Plus Jakarta Sans (Editorial Maritime UI) & JetBrains Mono (Tabular Slashed-Zero Logistics Codes) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Tailwind CSS Config (Enforces Plus Jakarta Sans + JetBrains Mono before Play CDN compiles) -->
    <script>
        window.tailwind = window.tailwind || {};
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', '-apple-system', 'BlinkMacSystemFont', 'sans-serif'],
                        mono: ['"JetBrains Mono"', 'ui-monospace', 'SFMono-Regular', 'Menlo', 'monospace']
                    },
                    colors: {
                        maritime: {
                            50: '#EFF6FF',
                            100: '#DBEAFE',
                            200: '#BFDBFE',
                            600: '#0B5CAB',
                            700: '#084785',
                            800: '#10375C',
                            900: '#0F2942'
                        }
                    }
                }
            }
        };
    </script>
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- FontAwesome 6 (Legacy compatibility icons) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Local Open-Source Vendor Bundles (assets/vendor/ — 100% Offline-Ready) -->
    <link rel="stylesheet" href="assets/vendor/hljs-carbon.min.css">
    <link rel="stylesheet" href="assets/vendor/leaflet.min.css">
    <link rel="stylesheet" href="assets/vendor/notyf.min.css">
    <link rel="stylesheet" href="assets/vendor/driver.css">
    <script src="assets/vendor/lucide.min.js"></script>
    <script src="assets/vendor/highlight.min.js"></script>
    <script src="assets/vendor/ContainerValidator.js"></script>
    <script src="assets/vendor/xlsx.full.min.js"></script>
    <script src="assets/vendor/leaflet.min.js"></script>
    <script src="assets/vendor/JsBarcode.all.min.js"></script>
    <script src="assets/vendor/notyf.min.js"></script>
    <script src="assets/vendor/jspdf.umd.min.js"></script>
    <script src="assets/vendor/jspdf.plugin.autotable.min.js"></script>
    <script src="assets/vendor/driver.js.iife.js"></script>
    <script src="assets/vendor/mermaid.min.js"></script>
    <!-- Local Offline-First Core Bundles (Three.js, OrbitControls, Chart.js, QRCode, Confetti) -->
    <script src="assets/vendor/three.min.js"></script>
    <script src="assets/vendor/OrbitControls.js"></script>
    <script src="assets/vendor/confetti.browser.min.js"></script>
    <script src="assets/vendor/qrcode.min.js"></script>
    <script src="assets/vendor/chart.umd.min.js"></script>

    <!-- Custom PLB Warm Cream Maritime Stylesheet -->
    <link rel="stylesheet" href="assets/css/style.css?v=<?= @filemtime(__DIR__ . '/../assets/css/style.css') ?: time() ?>">
</head>
<body class="flex h-screen bg-[#F4EFE6] overflow-hidden font-sans text-[#1F1D1A] antialiased">
