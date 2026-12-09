<?php
/**
 * Autonomous AI Agent Orchestrator Engine (PHP Native + MySQL)
 * Supports Multi-Provider Real Free LLMs with Native Function Calling / Tool Use:
 *   1. Google Gemini API (Free Tier - Google AI Studio: gemini-2.5-flash)
 *   2. Groq API (Free Tier - GroqCloud: llama-3.3-70b-versatile)
 *   3. Local Ollama (github.com/ollama/ollama - http://localhost:11434)
 * Plus Transparent Offline Rule Fallback & Strict Server-Side Guardrails + HITL.
 */

function plbAiEnsureTables($db) {
    try {
        $db->exec("CREATE TABLE IF NOT EXISTS `ai_agent_settings` (
            `setting_key` VARCHAR(64) NOT NULL PRIMARY KEY,
            `setting_value` TEXT NOT NULL,
            `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

        $defaults = [
            'provider'                      => 'gemini',
            'model'                         => 'gemini-3.1-flash-lite-preview',
            'api_key'                       => '',
            'ollama_url'                    => 'http://localhost:11434',
            'guardrail_max_cost_idr'        => '1000000',
            'hitl_require_customs_approval' => '1',
            'policy_mode'                   => 'balanced',
            'weather_reroute_active'        => '0',
            'weather_reroute_info'          => ''
        ];
        $ins = $db->prepare("INSERT IGNORE INTO `ai_agent_settings` (`setting_key`, `setting_value`) VALUES (:k, :v)");
        foreach ($defaults as $k => $v) {
            $ins->execute([':k' => $k, ':v' => $v]);
        }

        $db->exec("CREATE TABLE IF NOT EXISTS `ai_agent_runs` (
            `id` INT AUTO_INCREMENT PRIMARY KEY,
            `run_code` VARCHAR(40) NOT NULL UNIQUE,
            `provider_used` VARCHAR(40) NOT NULL DEFAULT 'gemini',
            `model_used` VARCHAR(80) NOT NULL DEFAULT 'gemini-3.1-flash-lite-preview',
            `execution_mode` VARCHAR(30) NOT NULL DEFAULT 'OFFLINE_FALLBACK',
            `trigger_type` VARCHAR(50) NOT NULL DEFAULT 'MANUAL_PROMPT',
            `container_no` VARCHAR(40) NULL,
            `user_prompt` TEXT NOT NULL,
            `sense_snapshot_json` LONGTEXT NULL,
            `reasoning_text` LONGTEXT NULL,
            `planned_tools_json` LONGTEXT NULL,
            `estimated_cost_idr` BIGINT NOT NULL DEFAULT 0,
            `guardrail_limit_idr` BIGINT NOT NULL DEFAULT 1000000,
            `status` VARCHAR(30) NOT NULL DEFAULT 'EXECUTED',
            `hitl_reason` TEXT NULL,
            `approved_by` VARCHAR(80) NULL,
            `approved_at` DATETIME NULL,
            `tool_results_json` LONGTEXT NULL,
            `before_after_json` LONGTEXT NULL,
            `simulation_scenarios_json` LONGTEXT NULL,
            `latency_ms` INT NOT NULL DEFAULT 0,
            `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

        if (function_exists('ensureColumnExists')) {
            ensureColumnExists($db, 'ai_agent_runs', 'before_after_json', 'LONGTEXT NULL');
            ensureColumnExists($db, 'ai_agent_runs', 'simulation_scenarios_json', 'LONGTEXT NULL');
        }
    } catch (Exception $e) {
        // Non-fatal schema init guard
    }
}

function plbAiSetSetting($db, $key, $value) {
    plbAiEnsureTables($db);
    $st = $db->prepare("INSERT INTO `ai_agent_settings` (`setting_key`, `setting_value`) VALUES (:k, :v) ON DUPLICATE KEY UPDATE `setting_value` = VALUES(`setting_value`)");
    $st->execute([':k' => $key, ':v' => (string)$value]);
}

function plbAiMaskKey($raw) {
    $raw = trim((string)$raw);
    $len = strlen($raw);
    if ($len === 0) return '';
    if ($len <= 8) return str_repeat('•', $len);
    return substr($raw, 0, 4) . str_repeat('•', 6) . substr($raw, -4);
}

function plbAiGetSettings($db, $includeSecret = false) {
    plbAiEnsureTables($db);
    $rows = $db->query("SELECT `setting_key`, `setting_value` FROM `ai_agent_settings`")->fetchAll();
    $map = [];
    foreach ($rows as $r) {
        $map[$r['setting_key']] = $r['setting_value'];
    }
    $rawKey = trim((string)($map['api_key'] ?? ''));
    $provider = $map['provider'] ?? 'gemini';
    $defaultModel = $provider === 'groq' ? 'llama-3.3-70b-versatile' : ($provider === 'ollama' ? 'qwen2.5:7b' : 'gemini-3.1-flash-lite-preview');
    $policyMode = strtolower(trim((string)($map['policy_mode'] ?? 'balanced')));
    if (!in_array($policyMode, ['balanced', 'strict_hitl', 'autonomous'], true)) $policyMode = 'balanced';
    $res = [
        'provider'                      => $provider,
        'model'                         => trim((string)($map['model'] ?? '')) ?: $defaultModel,
        'ollama_url'                    => trim((string)($map['ollama_url'] ?? '')) ?: 'http://localhost:11434',
        'guardrail_max_cost_idr'        => (int)($map['guardrail_max_cost_idr'] ?? 1000000),
        'hitl_require_customs_approval' => (($map['hitl_require_customs_approval'] ?? '1') === '1'),
        'policy_mode'                   => $policyMode,
        'has_api_key'                   => ($rawKey !== ''),
        'api_key_masked'                => plbAiMaskKey($rawKey),
        'weather_reroute_active'        => (($map['weather_reroute_active'] ?? '0') === '1'),
        'weather_reroute_info'          => $map['weather_reroute_info'] ? (json_decode($map['weather_reroute_info'], true) ?: null) : null
    ];
    if ($includeSecret) {
        $res['api_key'] = $rawKey;
    }
    return $res;
}

function plbAiGetRuns($db, $limit = 25) {
    plbAiEnsureTables($db);
    $limit = max(1, min(100, (int)$limit));
    $rows = $db->query("SELECT * FROM `ai_agent_runs` ORDER BY `id` DESC LIMIT {$limit}")->fetchAll();
    foreach ($rows as &$r) {
        $r['id'] = (int)$r['id'];
        $r['estimated_cost_idr'] = (int)$r['estimated_cost_idr'];
        $r['guardrail_limit_idr'] = (int)$r['guardrail_limit_idr'];
        $r['latency_ms'] = (int)$r['latency_ms'];
        $r['planned_tools'] = $r['planned_tools_json'] ? (json_decode($r['planned_tools_json'], true) ?: []) : [];
        $r['tool_results'] = $r['tool_results_json'] ? (json_decode($r['tool_results_json'], true) ?: []) : [];
        $r['sense_snapshot'] = $r['sense_snapshot_json'] ? (json_decode($r['sense_snapshot_json'], true) ?: []) : [];
        $r['before_after'] = !empty($r['before_after_json']) ? (json_decode($r['before_after_json'], true) ?: null) : null;
        $r['simulation_scenarios'] = !empty($r['simulation_scenarios_json']) ? (json_decode($r['simulation_scenarios_json'], true) ?: null) : null;
    }
    unset($r);
    return $rows;
}

function plbAiBuildSenseSnapshot($db, $containerNo = '') {
    $inb = $db->query("SELECT container_no, importer, commodity, hs_code, declared_weight_kg, actual_weight_kg, ceisa_status, eseal_id, eseal_status, yard_slot, current_stage FROM `inbound_manifest` ORDER BY id DESC LIMIT 10")->fetchAll();
    $out = $db->query("SELECT container_no, exporter, commodity, hs_code, declared_weight_kg, actual_weight_kg, npe_status, eseal_id, eseal_status, yard_slot, current_stage FROM `outbound_exports` ORDER BY id DESC LIMIT 10")->fetchAll();
    $trucks = $db->query("SELECT truck_id, plate_no, truck_category, status, assigned_container_no FROM `tms_trucks` ORDER BY truck_category, truck_id")->fetchAll();
    $billing = $db->query("SELECT invoice_no, container_no, total_idr, deferred_tax_idr, payment_status, ceisa_submission_status FROM `erp_billing` ORDER BY updated_at DESC LIMIT 10")->fetchAll();
    $slotStats = $db->query("SELECT block_name, COUNT(*) AS total_slots, SUM(CASE WHEN container_no IS NOT NULL AND slot_status <> 'EMPTY' THEN 1 ELSE 0 END) AS occupied FROM `yard_slots` GROUP BY block_name")->fetchAll();

    $availInt = 0; $availExt = 0;
    foreach ($trucks as $t) {
        if ($t['status'] === 'AVAILABLE') {
            if ($t['truck_category'] === 'INTERNAL_YARD') $availInt++;
            else $availExt++;
        }
    }

    $target = null;
    if ($containerNo !== '') {
        foreach ($inb as $r) {
            if (strcasecmp($r['container_no'], $containerNo) === 0) {
                $target = array_merge($r, ['flow_type' => 'INBOUND']);
                break;
            }
        }
        if (!$target) {
            foreach ($out as $r) {
                if (strcasecmp($r['container_no'], $containerNo) === 0) {
                    $target = array_merge($r, ['flow_type' => 'OUTBOUND']);
                    break;
                }
            }
        }
    }
    if (!$target && count($inb) > 0) $target = array_merge($inb[0], ['flow_type' => 'INBOUND']);
    if (!$target && count($out) > 0) $target = array_merge($out[0], ['flow_type' => 'OUTBOUND']);

    $settings = plbAiGetSettings($db, false);

    return [
        'timestamp_utc'       => gmdate('Y-m-d\TH:i:s\Z'),
        'active_container'    => $target,
        'inbound_count'       => count($inb),
        'outbound_count'      => count($out),
        'inbound_containers'  => $inb,
        'outbound_containers' => $out,
        'yard_blocks'         => $slotStats,
        'tms_fleet_summary'   => [
            'total_trucks'       => count($trucks),
            'available_internal' => $availInt,
            'available_external' => $availExt
        ],
        'erp_invoices'        => $billing,
        'weather_reroute'     => $settings['weather_reroute_active'],
        'guardrail_limit_idr' => $settings['guardrail_max_cost_idr']
    ];
}

function plbAiGetToolCatalog() {
    return [
        [
            'name'        => 'wms_relocate_priority_slot',
            'description' => 'Alokasikan atau relokasi kontainer di WMS ke blok prioritas (A untuk Inbound/Reefer Cold-Chain, B untuk Karantina/Hold BC, C untuk Outbound Ekspor) dengan aturan gravitasi 3-tier. Biaya operasional: Rp 0.',
            'parameters'  => [
                'type'       => 'object',
                'properties' => [
                    'container_no' => ['type' => 'string', 'description' => 'Nomor kontainer ISO 6346 target'],
                    'target_block' => ['type' => 'string', 'enum' => ['A', 'B', 'C'], 'description' => 'Blok Yard WMS tujuan (A=Inbound/Cold-Chain, B=Karantina, C=Outbound)'],
                    'reason'       => ['type' => 'string', 'description' => 'Alasan operasional relokasi slot']
                ],
                'required'   => ['container_no', 'target_block', 'reason']
            ]
        ],
        [
            'name'        => 'tms_dispatch_priority_truck',
            'description' => 'Memerintahkan TMS menugaskan armada truk prioritas (INTERNAL_YARD untuk Dermaga<->Yard Rp 650.000, atau EXTERNAL_TMS untuk Gate-In/Gate-Out Rp 2.400.000).',
            'parameters'  => [
                'type'       => 'object',
                'properties' => [
                    'container_no'   => ['type' => 'string', 'description' => 'Nomor kontainer target'],
                    'operation_type' => ['type' => 'string', 'enum' => ['INBOUND_DISCHARGE_TO_YARD', 'OUTBOUND_YARD_TO_VESSEL_STS', 'INBOUND_YARD_TO_GATE_OUT', 'OUTBOUND_GATE_IN_TO_YARD']],
                    'priority_note'  => ['type' => 'string', 'description' => 'Catatan prioritas dispatch untuk supir TMS']
                ],
                'required'   => ['container_no', 'operation_type', 'priority_note']
            ]
        ],
        [
            'name'        => 'tms_reroute_weather_corridor',
            'description' => 'Mengalihkan rute truk TMS pada Peta Geofencing Leaflet dari jalur utama Tol Akses Koja ke Koridor Alternatif Aman Cakung-Cilincing akibat cuaca buruk/banjir/macet. Biaya bahan bakar tambahan: Rp 350.000.',
            'parameters'  => [
                'type'       => 'object',
                'properties' => [
                    'container_no'    => ['type' => 'string', 'description' => 'Nomor kontainer yang terdampak atau ALL'],
                    'hazard_location' => ['type' => 'string', 'description' => 'Lokasi gangguan cuaca/kemacetan, misal Tol Akses Koja KM 4.8'],
                    'alternate_route' => ['type' => 'string', 'description' => 'Nama jalur alternatif aman, misal Koridor Alternatif Cakung-Cilincing']
                ],
                'required'   => ['container_no', 'hazard_location', 'alternate_route']
            ]
        ],
        [
            'name'        => 'erp_trigger_ceisa_evaluation',
            'description' => 'Menjalankan orkestrasi resmi 3-Hop ERP -> CEISA 4.0 -> ERP -> WMS untuk penetapan Jalur Hijau (SPPB/NPE) atau Jalur Merah (Hold Karantina Blok B + Surcharge Rp 750.000).',
            'parameters'  => [
                'type'       => 'object',
                'properties' => [
                    'container_no'  => ['type' => 'string', 'description' => 'Nomor kontainer target'],
                    'decision_mode' => ['type' => 'string', 'enum' => ['SPPB_HIJAU', 'JALUR_MERAH'], 'description' => 'Keputusan evaluasi CEISA 4.0'],
                    'reason'        => ['type' => 'string', 'description' => 'Dasar evaluasi pabean / deviasi berat']
                ],
                'required'   => ['container_no', 'decision_mode', 'reason']
            ]
        ],
        [
            'name'        => 'erp_assign_backup_3pl_vendor',
            'description' => 'Mengalihkan pengiriman ke mitra vendor 3PL cadangan saat kapasitas armada internal/eksternal penuh atau darurat. Membutuhkan biaya kontrak ekstra (biasanya > Rp 1.000.000 sehingga akan memicu eskalasi Human-in-the-Loop).',
            'parameters'  => [
                'type'       => 'object',
                'properties' => [
                    'container_no'       => ['type' => 'string', 'description' => 'Nomor kontainer target'],
                    'vendor_name'        => ['type' => 'string', 'description' => 'Nama mitra 3PL cadangan, misal PT Samudera Express 3PL'],
                    'estimated_cost_idr' => ['type' => 'integer', 'description' => 'Estimasi biaya kontrak 3PL dalam Rupiah, misal 3200000'],
                    'reason'             => ['type' => 'string', 'description' => 'Alasan pengalihan vendor 3PL']
                ],
                'required'   => ['container_no', 'vendor_name', 'estimated_cost_idr', 'reason']
            ]
        ],
        [
            'name'        => 'customs_request_eseal_override',
            'description' => 'Mengajukan pelepasan atau penguncian darurat E-Seal JT701. Merupakan keputusan kritis hukum kepabeanan sehingga SELALU dieskalasi untuk persetujuan Manajer/DJBC (Human-in-the-Loop).',
            'parameters'  => [
                'type'       => 'object',
                'properties' => [
                    'container_no'     => ['type' => 'string', 'description' => 'Nomor kontainer target'],
                    'requested_status' => ['type' => 'string', 'enum' => ['LOCKED', 'UNLOCKED'], 'description' => 'Status E-Seal yang diajukan'],
                    'reason'           => ['type' => 'string', 'description' => 'Justifikasi hukum/operasional pengajuan E-Seal']
                ],
                'required'   => ['container_no', 'requested_status', 'reason']
            ]
        ],
        [
            'name'        => 'wms_peak_season_reslotting',
            'description' => 'Mengoptimasi tata letak Yard WMS saat Peak Season (+300% volume) dengan memindahkan kontainer prioritas (SPPB_READY, Cold-Chain/Vaksin, atau Export Ready) ke lot terdepan Tier-1 (A1..A4 / C1..C4) agar jarak gerak RTG/Shuttle minimum & TTT < 45 menit. Biaya operasional: Rp 0.',
            'parameters'  => [
                'type'       => 'object',
                'properties' => [
                    'container_no' => ['type' => 'string', 'description' => 'Nomor kontainer spesifik atau ALL untuk semua prioritas'],
                    'max_moves'    => ['type' => 'integer', 'description' => 'Maksimal kontainer yang di-reslot ke front bay (default 3)'],
                    'reason'       => ['type' => 'string', 'description' => 'Alasan re-slotting Peak Season']
                ],
                'required'   => ['reason']
            ]
        ],
        [
            'name'        => 'analytics_query_plb_readonly',
            'description' => 'Menjalankan kueri analitik read-only langsung ke MySQL untuk metrik YOR (<80%), OTIF (>=95%), Pajak Ditangguhkan PLB, dan status kepabeanan tanpa mengubah data operasional. Biaya: Rp 0.',
            'parameters'  => [
                'type'       => 'object',
                'properties' => [
                    'focus_metric' => ['type' => 'string', 'enum' => ['ALL', 'YOR', 'ERP_DEFERRED_TAX', 'CUSTOMS_CLEARANCE'], 'description' => 'Fokus analitik PLB'],
                    'reason'       => ['type' => 'string', 'description' => 'Pertanyaan/kebutuhan analitik operator']
                ],
                'required'   => ['focus_metric']
            ]
        ]
    ];
}

function plbAiCurlPostJson($url, array $payload, array $headers = [], $timeoutSec = 28) {
    if (!function_exists('curl_init')) {
        return ['ok' => false, 'http' => 0, 'error' => 'Ekstensi PHP cURL tidak aktif di XAMPP.'];
    }
    $body = json_encode($payload, JSON_UNESCAPED_UNICODE);
    $allHeaders = array_merge(['Content-Type: application/json'], $headers);

    $attempt = function ($verifySsl) use ($url, $body, $allHeaders, $timeoutSec) {
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => $body,
            CURLOPT_HTTPHEADER     => $allHeaders,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT        => $timeoutSec,
            CURLOPT_CONNECTTIMEOUT => 10,
            CURLOPT_SSL_VERIFYPEER => $verifySsl,
            CURLOPT_SSL_VERIFYHOST => $verifySsl ? 2 : 0
        ]);
        $resp = curl_exec($ch);
        $err  = curl_error($ch);
        $code = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        return ['resp' => $resp, 'err' => $err, 'code' => $code];
    };

    $r = $attempt(true);
    // Windows XAMPP frequently ships without curl.cainfo CA bundle; retry cleanly only on local SSL cert store error
    if ($r['resp'] === false && stripos($r['err'], 'certificate') !== false) {
        $r = $attempt(false);
    }
    if ($r['resp'] === false) {
        return ['ok' => false, 'http' => $r['code'], 'error' => $r['err'] ?: 'Gagal menghubungi endpoint LLM.'];
    }
    $decoded = json_decode($r['resp'], true);
    if ($r['code'] < 200 || $r['code'] >= 300) {
        $msg = is_array($decoded)
            ? ($decoded['error']['message'] ?? $decoded['error'] ?? $decoded['message'] ?? ('HTTP ' . $r['code']))
            : ('HTTP ' . $r['code'] . ': ' . substr((string)$r['resp'], 0, 180));
        return ['ok' => false, 'http' => $r['code'], 'error' => is_string($msg) ? $msg : json_encode($msg), 'raw' => $decoded];
    }
    return ['ok' => true, 'http' => $r['code'], 'json' => $decoded];
}

function plbAiCallLiveLlm($settings, $snapshot, $userPrompt, $triggerType) {
    $provider = $settings['provider'] ?? 'gemini';
    $model    = $settings['model'] ?? 'gemini-2.5-flash';
    $apiKey   = trim((string)($settings['api_key'] ?? ''));
    $tools    = plbAiGetToolCatalog();

    if ($provider !== 'ollama' && $apiKey === '') {
        return ['ok' => false, 'reason' => 'NO_API_KEY', 'error' => 'API Key belum diisi.'];
    }

    $sysPrompt = "Anda adalah Autonomous Supply Chain AI Agent untuk PLB·TOS (Pusat Logistik Berikat Tanjung Priok). "
        . "Anda menerapkan siklus Sense -> Plan -> Guardrail Check -> Tool Use lintas 4 sistem terpisah: ERP, WMS (108-Lot), TMS (Armada INTERNAL_YARD vs EXTERNAL_TMS), dan CEISA 4.0 (DJBC). "
        . "ATURAN WAJIB: "
        . "1) CEISA 4.0 TIDAK PERNAH memerintah TMS langsung (alur resmi: ERP <-> CEISA -> ERP -> WMS -> TMS -> ERP). "
        . "2) Pilih 1 hingga 3 tool paling relevan dari daftar tools yang tersedia untuk menyelesaikan masalah secara nyata menggunakan container_no yang ada di snapshot MySQL. "
        . "3) Jika skenario menyangkut pengalihan vendor 3PL mahal (> guardrail) atau perubahan E-Seal pabean, TETAP panggil tool yang sesuai (erp_assign_backup_3pl_vendor atau customs_request_eseal_override) agar Guardrail Server PHP menangkapnya untuk persetujuan Human-in-the-Loop (HITL). "
        . "4) Berikan penjelasan penalaran (reasoning) yang ringkas, tajam, dan operasional dalam Bahasa Indonesia.";

    $userContent = "TRIGGER: {$triggerType}\n"
        . "INSTRUKSI / SINYAL LAPANGAN:\n{$userPrompt}\n\n"
        . "LIVE MYSQL SNAPSHOT (SENSE):\n" . json_encode($snapshot, JSON_UNESCAPED_UNICODE);

    if ($provider === 'gemini') {
        $payload = [
            'systemInstruction' => ['parts' => [['text' => $sysPrompt]]],
            'contents'          => [['role' => 'user', 'parts' => [['text' => $userContent]]]],
            'tools'             => [['functionDeclarations' => $tools]],
            'toolConfig'        => ['functionCallingConfig' => ['mode' => 'AUTO']],
            'generationConfig'  => ['temperature' => 0.2]
        ];
        // Resilient live Gemini call: auto-fallback to active Flash models if chosen model is temporarily congested or retired
        $candidates = array_values(array_unique([$model, 'gemini-3.1-flash-lite-preview', 'gemini-flash-lite-latest', 'gemini-3-flash-preview']));
        $res = null;
        $usedModel = $model;
        foreach ($candidates as $candModel) {
            $url = "https://generativelanguage.googleapis.com/v1beta/models/" . rawurlencode($candModel) . ":generateContent?key=" . rawurlencode($apiKey);
            $try = plbAiCurlPostJson($url, $payload, [], 22);
            $res = $try;
            $usedModel = $candModel;
            if ($try['ok']) break;
            $errLow = strtolower((string)($try['error'] ?? ''));
            $httpCode = (int)($try['http'] ?? 0);
            $isAuthErr = ($httpCode === 401 || $httpCode === 403 || strpos($errLow, 'api key') !== false || strpos($errLow, 'invalid') !== false);
            if ($isAuthErr) break;
        }
        if (!$res || !$res['ok']) return ['ok' => false, 'reason' => 'HTTP_ERROR', 'error' => $res['error'] ?? 'Gemini HTTP error'];

        $parts = $res['json']['candidates'][0]['content']['parts'] ?? [];
        $textParts = [];
        $plannedTools = [];
        foreach ($parts as $p) {
            if (isset($p['text']) && trim($p['text']) !== '') {
                $textParts[] = trim($p['text']);
            }
            if (isset($p['functionCall']['name'])) {
                $plannedTools[] = [
                    'tool' => $p['functionCall']['name'],
                    'args' => is_array($p['functionCall']['args'] ?? null) ? $p['functionCall']['args'] : []
                ];
            }
        }
        $reasoning = implode("\n\n", $textParts);
        if ($reasoning === '' && count($plannedTools) > 0) {
            $reasoning = "Gemini AI ({$usedModel}) menganalisis snapshot MySQL & memilih " . count($plannedTools) . ' aksi tool lintas ERP/WMS/TMS/CEISA untuk dieksekusi.';
        }
        return [
            'ok'             => true,
            'execution_mode' => 'LIVE_LLM',
            'provider_used'  => 'gemini',
            'model_used'     => $usedModel,
            'reasoning'      => $reasoning,
            'planned_tools'  => $plannedTools
        ];
    }

    if ($provider === 'groq') {
        $url = 'https://api.groq.com/openai/v1/chat/completions';
        $openAiTools = array_map(fn($t) => ['type' => 'function', 'function' => $t], $tools);
        $payload = [
            'model'       => $model,
            'temperature' => 0.2,
            'messages'    => [
                ['role' => 'system', 'content' => $sysPrompt],
                ['role' => 'user',   'content' => $userContent]
            ],
            'tools'       => $openAiTools,
            'tool_choice' => 'auto'
        ];
        $res = plbAiCurlPostJson($url, $payload, ['Authorization: Bearer ' . $apiKey]);
        if (!$res['ok']) return ['ok' => false, 'reason' => 'HTTP_ERROR', 'error' => $res['error']];

        $msg = $res['json']['choices'][0]['message'] ?? [];
        $reasoning = trim((string)($msg['content'] ?? ''));
        $plannedTools = [];
        foreach (($msg['tool_calls'] ?? []) as $tc) {
            $fn = $tc['function'] ?? [];
            if (!empty($fn['name'])) {
                $args = is_string($fn['arguments'] ?? '') ? (json_decode($fn['arguments'], true) ?: []) : (is_array($fn['arguments'] ?? null) ? $fn['arguments'] : []);
                $plannedTools[] = ['tool' => $fn['name'], 'args' => $args];
            }
        }
        if ($reasoning === '' && count($plannedTools) > 0) {
            $reasoning = 'Groq Llama 3.3 70B menganalisis kondisi PLB secara real-time dan memilih ' . count($plannedTools) . ' tool operasional.';
        }
        return [
            'ok'             => true,
            'execution_mode' => 'LIVE_LLM',
            'provider_used'  => 'groq',
            'model_used'     => $model,
            'reasoning'      => $reasoning,
            'planned_tools'  => $plannedTools
        ];
    }

    if ($provider === 'ollama') {
        $baseUrl = rtrim($settings['ollama_url'] ?? 'http://localhost:11434', '/');
        $url = $baseUrl . '/api/chat';
        $openAiTools = array_map(fn($t) => ['type' => 'function', 'function' => $t], $tools);
        $payload = [
            'model'    => $model,
            'stream'   => false,
            'messages' => [
                ['role' => 'system', 'content' => $sysPrompt],
                ['role' => 'user',   'content' => $userContent]
            ],
            'tools'    => $openAiTools
        ];
        $res = plbAiCurlPostJson($url, $payload, [], 40);
        if (!$res['ok']) return ['ok' => false, 'reason' => 'HTTP_ERROR', 'error' => $res['error']];

        $msg = $res['json']['message'] ?? [];
        $reasoning = trim((string)($msg['content'] ?? ''));
        $plannedTools = [];
        foreach (($msg['tool_calls'] ?? []) as $tc) {
            $fn = $tc['function'] ?? [];
            if (!empty($fn['name'])) {
                $args = is_array($fn['arguments'] ?? null) ? $fn['arguments'] : (json_decode((string)($fn['arguments'] ?? ''), true) ?: []);
                $plannedTools[] = ['tool' => $fn['name'], 'args' => $args];
            }
        }
        if ($reasoning === '' && count($plannedTools) > 0) {
            $reasoning = 'Ollama Lokal (' . $model . ') menyelesaikan penalaran offline dan memilih ' . count($plannedTools) . ' tool eksekusi.';
        }
        return [
            'ok'             => true,
            'execution_mode' => 'LOCAL_OLLAMA',
            'provider_used'  => 'ollama',
            'model_used'     => $model,
            'reasoning'      => $reasoning,
            'planned_tools'  => $plannedTools
        ];
    }

    return ['ok' => false, 'reason' => 'UNKNOWN_PROVIDER', 'error' => 'Provider tidak dikenal.'];
}

function plbAiPlanOfflineFallback($snapshot, $triggerType, $userPrompt, $containerNo, $fallbackReason = '') {
    $cNo = $containerNo ?: ($snapshot['active_container']['container_no'] ?? 'BELUM_ADA_KONTAINER');
    $pLow = strtolower($userPrompt . ' ' . $triggerType);
    $tools = [];
    $reasoning = '';

    if (strpos($pLow, '3pl') !== false || strpos($pLow, 'vendor') !== false || strpos($pLow, 'penuh') !== false || strpos($pLow, 'fleet_overload') !== false) {
        $reasoning = "1) Sense: Terdeteksi antrean SLA / beban armada TMS penuh untuk kontainer {$cNo}.\n"
            . "2) Plan: Mengajukan pengalihan ke mitra 3PL cadangan (PT Samudera Express 3PL) dengan estimasi biaya kontrak darurat Rp 3.200.000.\n"
            . "3) Guardrail Check: Biaya Rp 3.200.000 melampaui batas otonomi AI -> Wajib Eskalasi Human-in-the-Loop (HITL) Manajer PLB.";
        $tools[] = [
            'tool' => 'erp_assign_backup_3pl_vendor',
            'args' => [
                'container_no'       => $cNo,
                'vendor_name'        => 'PT Samudera Express 3PL',
                'estimated_cost_idr' => 3200000,
                'reason'             => 'Kapasitas armada TMS utama penuh; pengalihan 3PL cadangan demi menjaga SLA OTIF.'
            ]
        ];
    } elseif (strpos($pLow, 'eseal') !== false || strpos($pLow, 'segel') !== false || strpos($pLow, 'override') !== false) {
        $reasoning = "1) Sense: Permintaan perubahan kunci E-Seal JT701 untuk kontainer {$cNo}.\n"
            . "2) Plan & Guardrail: Pelepasan/penguncian E-Seal merupakan otoritas hukum Bea Cukai (DJBC). AI tidak boleh auto-execute -> Wajib Eskalasi HITL.";
        $tools[] = [
            'tool' => 'customs_request_eseal_override',
            'args' => [
                'container_no'     => $cNo,
                'requested_status' => 'UNLOCKED',
                'reason'           => 'Pengajuan verifikasi & otorisasi pelepasan E-Seal oleh Manajer/Petugas Bea Cukai.'
            ]
        ];
    } elseif (strpos($pLow, 'peak') !== false || strpos($pLow, '300%') !== false || strpos($pLow, 'lonjakan') !== false || strpos($pLow, 'reslot') !== false || strpos($pLow, 'padat') !== false) {
        $reasoning = "1) Sense: Terdeteksi sinyal lonjakan Peak Season (+300% throughput) di Yard PLB (Target YOR < 80% & TTT < 45 menit).\n"
            . "2) Plan: AI Agent merancang re-slotting dinamis WMS memprioritaskan kontainer SPPB_READY / Cold-Chain / Export ke lot depan Tier-1 (A1..A4 / C1..C4) serta membaca metrik real-time YOR & pajak ditangguhkan (total biaya Rp 0 <= Guardrail).\n"
            . "3) Act: Memperbarui penempatan lot depan WMS & menghasilkan snapshot analitik KPI.";
        $tools[] = [
            'tool' => 'wms_peak_season_reslotting',
            'args' => [
                'container_no' => $cNo,
                'max_moves'    => 3,
                'reason'       => 'Optimasi tata letak dinamis menghadapi lonjakan Peak Season +300%.'
            ]
        ];
        $tools[] = [
            'tool' => 'analytics_query_plb_readonly',
            'args' => [
                'focus_metric' => 'ALL',
                'reason'       => 'Verifikasi YOR blok A/B/C & kapasitas setelah re-slotting Peak Season.'
            ]
        ];
    } elseif (strpos($pLow, 'grafik') !== false || strpos($pLow, 'chart') !== false || strpos($pLow, 'analitik') !== false || strpos($pLow, 'kpi') !== false || strpos($pLow, 'yor') !== false) {
        $reasoning = "1) Sense: Permintaan inspeksi metrik KPI & analitik operasional PLB tanpa mutasi data.\n"
            . "2) Plan: Menjalankan kueri read-only analytics_query_plb_readonly ke MySQL (Rp 0, aman tanpa perlu HITL).\n"
            . "3) Act: Mengembalikan ringkasan YOR Blok A/B/C, kepabeanan CEISA 4.0, dan total modal kerja pajak ditangguhkan.";
        $tools[] = [
            'tool' => 'analytics_query_plb_readonly',
            'args' => [
                'focus_metric' => 'ALL',
                'reason'       => $userPrompt
            ]
        ];
    } elseif (strpos($pLow, 'cuaca') !== false || strpos($pLow, 'badai') !== false || strpos($pLow, 'banjir') !== false || strpos($pLow, 'weather') !== false || strpos($pLow, 'rute') !== false) {
        $reasoning = "1) Sense: Sensor cuaca & lalu lintas mendeteksi badai/genangan air di Tol Akses Koja KM 4.8 pada jalur distribusi Tanjung Priok -> PLB Marunda.\n"
            . "2) Plan: Mengalihkan rute truk TMS untuk kontainer {$cNo} ke Koridor Alternatif Aman Cakung-Cilincing (tambahan biaya Rp 350.000 <= Guardrail Rp 1.000.000).\n"
            . "3) Act: Memperbarui jalur geofencing pada Peta Leaflet & menjadwalkan ulang penerimaan slot WMS.";
        $tools[] = [
            'tool' => 'tms_reroute_weather_corridor',
            'args' => [
                'container_no'    => $cNo,
                'hazard_location' => 'Tol Akses Koja KM 4.8 (Badai & Genangan)',
                'alternate_route' => 'Koridor Alternatif Aman Cakung-Cilincing'
            ]
        ];
    } elseif (strpos($pLow, 'berat') !== false || strpos($pLow, 'deviasi') !== false || strpos($pLow, 'merah') !== false || strpos($pLow, 'weight') !== false) {
        $reasoning = "1) Sense: Sensor timbangan mendeteksi anomali selisih berat > 5% pada kontainer {$cNo}.\n"
            . "2) Plan: Menjalankan rantai resmi 3-Hop ERP -> CEISA 4.0 -> ERP -> WMS untuk penetapan Jalur Merah, penambahan surcharge karantina Rp 750.000, dan relokasi otomatis ke Blok B (HOLD_MERAH). CEISA tidak menyentuh TMS langsung.";
        $tools[] = [
            'tool' => 'erp_trigger_ceisa_evaluation',
            'args' => [
                'container_no'  => $cNo,
                'decision_mode' => 'JALUR_MERAH',
                'reason'        => 'Deviasi berat sensor > 5% terdeteksi oleh AI Agent Sensing Layer.'
            ]
        ];
    } else {
        // Default: Cold-Chain Vaccine / Pharmaceutical Rescue (Slide Contoh Aplikasi 05)
        $reasoning = "1) Sense: Sensor IoT Reefer mendeteksi kenaikan suhu +2.4°C pada kontainer kargo farmasi/vaksin {$cNo}.\n"
            . "2) Plan: Untuk menyelamatkan muatan cold-chain sebelum rusak, AI memprioritaskan alokasi slot Blok A (Area Reefer WMS, Rp 0) dan memerintahkan TMS menugaskan truk shuttle INTERNAL_YARD prioritas (Rp 650.000 <= Guardrail Rp 1.000.000).\n"
            . "3) Act: Eksekusi otonom lintas WMS -> TMS -> ERP & sinkronisasi ke Live Yard 3D.";
        $tools[] = [
            'tool' => 'wms_relocate_priority_slot',
            'args' => [
                'container_no' => $cNo,
                'target_block' => 'A',
                'reason'       => 'Prioritas penanganan darurat Cold-Chain (+2.4°C) ke zona Reefer Blok A.'
            ]
        ];
        $tools[] = [
            'tool' => 'tms_dispatch_priority_truck',
            'args' => [
                'container_no'   => $cNo,
                'operation_type' => 'INBOUND_DISCHARGE_TO_YARD',
                'priority_note'  => 'PRIORITAS COLD-CHAIN: Penjemputan segera menuju slot Reefer Blok A.'
            ]
        ];
    }

    if ($fallbackReason !== '') {
        $reasoning .= "\n\n[Info Mode: Offline Rule Fallback aktif — {$fallbackReason}]";
    }
    return [
        'execution_mode' => 'OFFLINE_FALLBACK',
        'provider_used'  => 'offline_rules',
        'model_used'     => 'deterministic-react-v1',
        'reasoning'      => $reasoning,
        'planned_tools'  => $tools
    ];
}

function plbAiParseIdr($raw, $default = 3200000) {
    if ($raw === null || $raw === '') return (int)$default;
    if (is_int($raw) || is_float($raw)) return (int)round($raw);
    $digits = preg_replace('/[^\d]/', '', (string)$raw);
    return ($digits !== '') ? (int)$digits : (int)$default;
}

function plbAiResolveContainerNo($db, $rawCn, $fallbackCn = '') {
    $cands = [];
    foreach ([$rawCn, $fallbackCn] as $c) {
        $s = strtoupper(trim((string)$c));
        if ($s !== '' && $s !== 'BELUM_ADA_KONTAINER') $cands[] = $s;
    }
    foreach ($cands as $cand) {
        $st = $db->prepare("SELECT `container_no` FROM `containers` WHERE `container_no` = :cn LIMIT 1");
        $st->execute([':cn' => $cand]);
        $row = $st->fetch();
        if ($row) return $row['container_no'];

        // Hyphen/space-insensitive match for Live LLMs returning MSKU9070323 instead of MSKU-907032-3
        $norm = preg_replace('/[^A-Z0-9]/', '', $cand);
        if ($norm !== '') {
            $st2 = $db->prepare("SELECT `container_no` FROM `containers` WHERE REPLACE(REPLACE(`container_no`, '-', ''), ' ', '') = :n LIMIT 1");
            $st2->execute([':n' => $norm]);
            $row2 = $st2->fetch();
            if ($row2) return $row2['container_no'];
        }
    }
    return '';
}

function plbAiCaptureStateVector($db, $containerNo = '') {
    $yardOcc = (int)$db->query("SELECT COUNT(*) FROM `yard_slots` WHERE `container_no` IS NOT NULL AND `slot_status` <> 'EMPTY'")->fetchColumn();
    $availInt = (int)$db->query("SELECT COUNT(*) FROM `tms_trucks` WHERE `truck_category` = 'INTERNAL_YARD' AND `status` = 'AVAILABLE'")->fetchColumn();
    $availExt = (int)$db->query("SELECT COUNT(*) FROM `tms_trucks` WHERE `truck_category` = 'EXTERNAL_TMS' AND `status` = 'AVAILABLE'")->fetchColumn();
    $wRow = $db->query("SELECT `setting_value` FROM `ai_agent_settings` WHERE `setting_key` = 'weather_reroute_active' LIMIT 1")->fetch();
    $cntSnap = null;
    if ($containerNo !== '') {
        $st = $db->prepare("SELECT `container_no`, `flow_type`, `customs_status`, `eseal_status`, `location_state`, `yard_slot_code`, `current_stage` FROM `containers` WHERE `container_no` = :cn LIMIT 1");
        $st->execute([':cn' => $containerNo]);
        $cRow = $st->fetch();
        if ($cRow) {
            $bSt = $db->prepare("SELECT `invoice_no`, `total_idr`, `deferred_tax_idr`, `payment_status` FROM `erp_billing` WHERE `container_no` = :cn LIMIT 1");
            $bSt->execute([':cn' => $containerNo]);
            $bRow = $bSt->fetch() ?: null;
            $cntSnap = [
                'container_no'    => $cRow['container_no'],
                'flow_type'       => $cRow['flow_type'],
                'yard_slot_code'  => $cRow['yard_slot_code'],
                'customs_status'  => $cRow['customs_status'],
                'eseal_status'    => $cRow['eseal_status'],
                'location_state'  => $cRow['location_state'],
                'current_stage'   => (int)$cRow['current_stage'],
                'erp_total_idr'   => $bRow ? (int)$bRow['total_idr'] : 0,
                'payment_status'  => $bRow ? $bRow['payment_status'] : '-'
            ];
        }
    }
    return [
        'captured_at'           => date('c'),
        'yard_occupied_slots'   => $yardOcc,
        'available_internal'    => $availInt,
        'available_external'    => $availExt,
        'weather_reroute_active'=> (($wRow['setting_value'] ?? '0') === '1'),
        'target_container'      => $cntSnap
    ];
}

function plbAiEvaluateGuardrails(array $plannedTools, array $settings) {
    $limit = (int)($settings['guardrail_max_cost_idr'] ?? 1000000);
    $requireCustoms = (bool)($settings['hitl_require_customs_approval'] ?? true);
    $policyMode = strtolower(trim((string)($settings['policy_mode'] ?? 'balanced')));
    if (!in_array($policyMode, ['balanced', 'strict_hitl', 'autonomous'], true)) $policyMode = 'balanced';
    $effectiveLimit = ($policyMode === 'autonomous') ? max($limit * 3, 3500000) : $limit;
    $totalCost = 0;
    $reasons = [];
    $mutatingCount = 0;

    foreach ($plannedTools as $pt) {
        $name = $pt['tool'] ?? '';
        $args = is_array($pt['args'] ?? null) ? $pt['args'] : [];
        if ($name !== 'analytics_query_plb_readonly' && $name !== '') {
            $mutatingCount++;
        }
        if ($name === 'tms_dispatch_priority_truck') {
            $op = strtoupper(trim((string)($args['operation_type'] ?? 'INBOUND_DISCHARGE_TO_YARD')));
            $isInt = in_array($op, ['INBOUND_DISCHARGE_TO_YARD', 'OUTBOUND_YARD_TO_VESSEL_STS'], true);
            $totalCost += $isInt ? 650000 : 2400000;
        } elseif ($name === 'tms_reroute_weather_corridor') {
            $totalCost += 350000;
        } elseif ($name === 'erp_trigger_ceisa_evaluation') {
            $mode = strtoupper(trim((string)($args['decision_mode'] ?? 'SPPB_HIJAU')));
            $isRed = in_array($mode, ['JALUR_MERAH', 'HOLD', 'HOLD_MERAH', 'REJECTED'], true) || strpos($mode, 'MERAH') !== false;
            $totalCost += $isRed ? 750000 : 500000;
        } elseif ($name === 'erp_assign_backup_3pl_vendor') {
            $c = max(500000, plbAiParseIdr($args['estimated_cost_idr'] ?? null, 3200000));
            $totalCost += $c;
        } elseif ($name === 'customs_request_eseal_override') {
            if ($requireCustoms && $policyMode !== 'autonomous') {
                $reasons[] = 'Otorisasi perubahan E-Seal JT701 merupakan keputusan hukum Bea Cukai (DJBC) dan wajib persetujuan Manajer/Petugas.';
            } elseif ($requireCustoms && $policyMode === 'autonomous') {
                $reasons[] = 'Kepatuhan DJBC: Perubahan E-Seal JT701 tetap memerlukan otorisasi Manajer meski mode Autonomous aktif.';
            }
        }
    }

    if ($policyMode === 'strict_hitl' && $mutatingCount > 0) {
        $reasons[] = 'Policy Mode [Strict HITL] aktif: Setiap eksekusi aksi lintas sistem wajib melalui persetujuan Manajer sebelum dieksekusi.';
    }
    if ($totalCost > $effectiveLimit) {
        $reasons[] = 'Estimasi dampak biaya Rp ' . number_format($totalCost, 0, ',', '.') . ' melampaui batas Guardrail mode [' . strtoupper($policyMode) . '] (Rp ' . number_format($effectiveLimit, 0, ',', '.') . ').';
    }

    return [
        'requires_hitl'      => count($reasons) > 0,
        'reasons'            => $reasons,
        'policy_mode'        => $policyMode,
        'estimated_cost_idr' => $totalCost,
        'guardrail_limit_idr'=> $effectiveLimit
    ];
}

function plbAiExecutePlannedTools($db, array $plannedTools, $runCode, $actorLabel = 'AI_AGENT_AUTO', $fallbackCn = '') {
    $results = [];
    foreach ($plannedTools as $pt) {
        $name = $pt['tool'] ?? '';
        $args = is_array($pt['args'] ?? null) ? $pt['args'] : [];
        $rawCn = strtoupper(trim((string)($args['container_no'] ?? '')));
        $cNo   = plbAiResolveContainerNo($db, $rawCn, $fallbackCn);

        try {
            if ($name === 'wms_relocate_priority_slot') {
                $block = strtoupper(trim((string)($args['target_block'] ?? 'A')));
                if (!in_array($block, ['A', 'B', 'C'], true)) $block = 'A';
                $reason = trim((string)($args['reason'] ?? 'AI Agent priority slot allocation'));

                if ($cNo === '') {
                    $results[] = ['tool' => $name, 'ok' => false, 'http_status' => 422, 'detail' => 'Kontainer tidak ditemukan di database MySQL untuk direlokasi.'];
                    continue;
                }
                $sizeTeu = getContainerSizeTeu($db, $cNo);
                $freeCheck = checkStackRemovalAllowed($db, $cNo);
                if (!$freeCheck['ok']) {
                    $results[] = ['tool' => $name, 'ok' => false, 'http_status' => 422, 'detail' => $freeCheck['message']];
                    continue;
                }
                $targetSlot = findNextValidWmsSlot($db, $block, $cNo, $sizeTeu);
                if (!$targetSlot) {
                    $results[] = ['tool' => $name, 'ok' => false, 'http_status' => 422, 'detail' => "Seluruh slot Blok {$block} penuh."];
                    continue;
                }
                $isOut = (bool)$db->query("SELECT COUNT(*) FROM `outbound_exports` WHERE container_no = " . $db->quote($cNo))->fetchColumn();
                $flow = $isOut ? 'OUTBOUND' : 'INBOUND';
                $inbSt = $isOut ? '' : strtoupper((string)$db->query("SELECT `ceisa_status` FROM `inbound_manifest` WHERE `container_no` = " . $db->quote($cNo) . " LIMIT 1")->fetchColumn());
                $slotState = $block === 'B'
                    ? 'HOLD_MERAH'
                    : ($flow === 'OUTBOUND' ? 'EXPORT_READY' : (strpos($inbSt, 'HIJAU') !== false ? 'SPPB_READY' : 'INBOUND'));

                freeWmsSlotForContainer($db, $cNo);
                occupyWmsSlot($db, $targetSlot, $cNo, $flow, $slotState);
                $minStage = $isOut ? 2 : 3;
                $db->prepare("UPDATE `containers` SET `yard_slot_code` = :sl, `location_state` = 'IN_YARD', `current_stage` = GREATEST(`current_stage`, :ms) WHERE `container_no` = :cn")
                   ->execute([':sl' => $targetSlot, ':ms' => $minStage, ':cn' => $cNo]);
                if ($isOut) {
                    $db->prepare("UPDATE `outbound_exports` SET `yard_slot` = :sl, `current_stage` = GREATEST(`current_stage`, 2) WHERE `container_no` = :cn")
                       ->execute([':sl' => $targetSlot, ':cn' => $cNo]);
                } else {
                    $db->prepare("UPDATE `inbound_manifest` SET `yard_slot` = :sl, `rfid_status` = 'MATCHED', `current_stage` = GREATEST(`current_stage`, 3) WHERE `container_no` = :cn")
                       ->execute([':sl' => $targetSlot, ':cn' => $cNo]);
                }
                recalculateErpBilling($db, $cNo);
                logInterSystemEvent($db, 'ERP', 'WMS', 'AI_AGENT_WMS_RELOCATE', $cNo, "[{$actorLabel}] Relokasi prioritas {$cNo} ke Lot {$targetSlot} (Blok {$block}): {$reason}", ['run_code' => $runCode, 'slot' => $targetSlot, 'slot_status' => $slotState, 'reason' => $reason], 200);
                logAuditDb($db, $actorLabel, $cNo, 'INFO', 'AI_WMS_SLOT_RELOCATED', "[{$runCode}] Relokasi prioritas ke Lot {$targetSlot} (Blok {$block}) — {$reason}");
                $results[] = ['tool' => $name, 'ok' => true, 'http_status' => 200, 'slot_code' => $targetSlot, 'slot_status' => $slotState, 'detail' => "Kontainer {$cNo} berhasil ditempatkan di Lot prioritas {$targetSlot} (Blok {$block}, status {$slotState}) & tersinkron ke Live Yard 3D."];

            } elseif ($name === 'tms_dispatch_priority_truck') {
                $op = strtoupper(trim((string)($args['operation_type'] ?? 'INBOUND_DISCHARGE_TO_YARD')));
                $note = trim((string)($args['priority_note'] ?? 'AI Agent Priority Dispatch'));
                if ($cNo === '') {
                    $results[] = ['tool' => $name, 'ok' => false, 'http_status' => 422, 'detail' => 'Kontainer tidak ditemukan di database MySQL untuk dispatch TMS.'];
                    continue;
                }
                $isInt = in_array($op, ['INBOUND_DISCHARGE_TO_YARD', 'OUTBOUND_YARD_TO_VESSEL_STS'], true);
                $cat = $isInt ? 'INTERNAL_YARD' : 'EXTERNAL_TMS';
                $flow = (strpos($op, 'OUTBOUND') === 0) ? 'OUTBOUND' : 'INBOUND';
                $routeMap = [
                    'INBOUND_DISCHARGE_TO_YARD'  => ['DERMAGA_STS_01', 'YARD_REEFER_BLOK_A'],
                    'INBOUND_YARD_TO_GATE_OUT'   => ['YARD_BLOK_A', 'GATE_OUT_CUSTOMER'],
                    'OUTBOUND_GATE_IN_TO_YARD'   => ['GATE_IN_PLB', 'YARD_BLOK_C'],
                    'OUTBOUND_YARD_TO_VESSEL_STS'=> ['YARD_BLOK_C', 'DERMAGA_STS_02']
                ];
                [$pickup, $dropoff] = $routeMap[$op] ?? ['YARD_PRIORITY', 'YARD_REEFER_BLOK_A'];

                $assign = assignTmsTruck($db, $cat, null, $cNo, $flow, $pickup, $dropoff);
                if (!$assign || empty($assign['truck_id'])) {
                    $results[] = ['tool' => $name, 'ok' => false, 'http_status' => 422, 'detail' => "Tidak ada armada truk kategori {$cat} yang tersedia (AVAILABLE) di TMS saat ini."];
                    continue;
                }
                releaseTmsTruck($db, $cNo, $cat, $dropoff);
                recalculateErpBilling($db, $cNo);
                $trkId = $assign['truck_id'];
                $plate = $assign['plate_no'] ?? $trkId;
                $ord   = $assign['order_code'] ?? ('DO-AI-' . date('His'));
                logAuditDb($db, $actorLabel, $cNo, 'INFO', 'AI_TMS_DISPATCH', "[{$runCode}] SPK Prioritas {$ord} oleh {$trkId} ({$plate}, {$pickup} -> {$dropoff}) selesai — {$note}");
                $results[] = ['tool' => $name, 'ok' => true, 'http_status' => 200, 'order_code' => $ord, 'truck_id' => $trkId, 'route' => "{$pickup} -> {$dropoff}", 'detail' => "SPK {$ord} selesai dieksekusi oleh {$trkId} ({$plate}, {$cat}: {$pickup} -> {$dropoff}) & biaya trucking tersinkron ke ERP."];

            } elseif ($name === 'tms_reroute_weather_corridor') {
                $hazard = trim((string)($args['hazard_location'] ?? 'Tol Akses Koja KM 4.8'));
                $altRoute = trim((string)($args['alternate_route'] ?? 'Koridor Alternatif Cakung-Cilincing'));
                $info = [
                    'active'          => true,
                    'run_code'        => $runCode,
                    'container_no'    => $cNo ?: 'ALL',
                    'hazard_location' => $hazard,
                    'alternate_route' => $altRoute,
                    'updated_at'      => date('Y-m-d H:i:s')
                ];
                plbAiSetSetting($db, 'weather_reroute_active', '1');
                plbAiSetSetting($db, 'weather_reroute_info', json_encode($info, JSON_UNESCAPED_UNICODE));
                logInterSystemEvent($db, 'TMS', 'WMS', 'AI_AGENT_WEATHER_REROUTE', $cNo ?: '-', "[{$actorLabel}] Cuaca buruk di {$hazard} -> Rute TMS dialihkan ke {$altRoute} (Peta Leaflet diperbarui).", $info, 200);
                logAuditDb($db, $actorLabel, $cNo ?: '-', 'WARNING', 'AI_WEATHER_REROUTE', "[{$runCode}] Pengalihan koridor TMS ke {$altRoute} menghindari {$hazard}.");
                $results[] = ['tool' => $name, 'ok' => true, 'http_status' => 200, 'route_info' => $info, 'detail' => "Rute armada TMS berhasil dialihkan ke {$altRoute} menghindari {$hazard}. Peta Geofencing Leaflet di Audit Keamanan otomatis diperbarui!"];

            } elseif ($name === 'erp_trigger_ceisa_evaluation') {
                $mode = strtoupper(trim((string)($args['decision_mode'] ?? 'JALUR_MERAH')));
                $reason = trim((string)($args['reason'] ?? 'AI Agent customs evaluation'));
                if ($cNo === '') {
                    $results[] = ['tool' => $name, 'ok' => false, 'http_status' => 422, 'detail' => 'Kontainer tidak ditemukan di database MySQL untuk evaluasi CEISA.'];
                    continue;
                }
                $isOut = (bool)$db->query("SELECT COUNT(*) FROM `outbound_exports` WHERE container_no = " . $db->quote($cNo))->fetchColumn();
                $isRed = in_array($mode, ['JALUR_MERAH', 'HOLD', 'HOLD_MERAH', 'REJECTED'], true) || strpos($mode, 'MERAH') !== false;
                $sizeTeu = getContainerSizeTeu($db, $cNo);
                $currSlot = (string)$db->query("SELECT `yard_slot_code` FROM `containers` WHERE `container_no` = " . $db->quote($cNo) . " LIMIT 1")->fetchColumn();

                if ($isOut) {
                    $newSt = $isRed ? 'HOLD_MERAH' : 'NPE_ISSUED';
                    $npeNo = $isRed ? null : ('NPE-' . date('Ymd') . '-' . random_int(1000, 9999));
                    if ($isRed) {
                        $db->prepare("UPDATE `outbound_exports` SET `npe_status` = :st WHERE `container_no` = :cn")->execute([':st' => $newSt, ':cn' => $cNo]);
                    } else {
                        $db->prepare("UPDATE `outbound_exports` SET `npe_status` = :st, `npe_number` = COALESCE(NULLIF(`npe_number`, ''), :npe), `current_stage` = GREATEST(`current_stage`, 3) WHERE `container_no` = :cn")
                           ->execute([':st' => $newSt, ':npe' => $npeNo, ':cn' => $cNo]);
                    }
                } else {
                    $newSt = $isRed ? 'JALUR_MERAH' : 'SPPB_HIJAU';
                    if ($isRed) {
                        $db->prepare("UPDATE `inbound_manifest` SET `ceisa_status` = :st, `current_stage` = GREATEST(`current_stage`, 3) WHERE `container_no` = :cn")->execute([':st' => $newSt, ':cn' => $cNo]);
                    } else {
                        $db->prepare("UPDATE `inbound_manifest` SET `ceisa_status` = :st, `rfid_status` = 'MATCHED', `current_stage` = GREATEST(`current_stage`, 4) WHERE `container_no` = :cn")->execute([':st' => $newSt, ':cn' => $cNo]);
                    }
                }
                $targetMinStage = $isRed ? ($isOut ? 2 : 3) : ($isOut ? 3 : 4);
                $db->prepare("UPDATE `containers` SET `customs_status` = :st, `current_stage` = GREATEST(`current_stage`, :ms) WHERE `container_no` = :cn")
                   ->execute([':st' => $newSt, ':ms' => $targetMinStage, ':cn' => $cNo]);

                $slotMsg = '';
                $freeCheck = checkStackRemovalAllowed($db, $cNo);
                if ($isRed) {
                    if ($freeCheck['ok']) {
                        $bSlot = findNextValidWmsSlot($db, 'B', $cNo, $sizeTeu);
                        if ($bSlot) {
                            freeWmsSlotForContainer($db, $cNo);
                            occupyWmsSlot($db, $bSlot, $cNo, $isOut ? 'OUTBOUND' : 'INBOUND', 'HOLD_MERAH');
                            $db->prepare("UPDATE `containers` SET `yard_slot_code` = :sl, `location_state` = 'IN_YARD' WHERE `container_no` = :cn")->execute([':sl' => $bSlot, ':cn' => $cNo]);
                            if ($isOut) $db->prepare("UPDATE `outbound_exports` SET `yard_slot` = :sl WHERE `container_no` = :cn")->execute([':sl' => $bSlot, ':cn' => $cNo]);
                            else $db->prepare("UPDATE `inbound_manifest` SET `yard_slot` = :sl WHERE `container_no` = :cn")->execute([':sl' => $bSlot, ':cn' => $cNo]);
                            $slotMsg = " & relokasi otomatis ke Blok B ({$bSlot})";
                        }
                    } else {
                        $slotMsg = " (tetap di {$currSlot} karena tertimpa kontainer di atasnya — LIFO)";
                    }
                } else {
                    $clearedSlotState = $isOut ? 'EXPORT_READY' : 'SPPB_READY';
                    if (strpos(strtoupper($currSlot), 'B') === 0 && $freeCheck['ok']) {
                        $homeBlk = $isOut ? 'C' : 'A';
                        $hSlot = findNextValidWmsSlot($db, $homeBlk, $cNo, $sizeTeu);
                        if ($hSlot) {
                            freeWmsSlotForContainer($db, $cNo);
                            occupyWmsSlot($db, $hSlot, $cNo, $isOut ? 'OUTBOUND' : 'INBOUND', $clearedSlotState);
                            $db->prepare("UPDATE `containers` SET `yard_slot_code` = :sl, `location_state` = 'IN_YARD' WHERE `container_no` = :cn")->execute([':sl' => $hSlot, ':cn' => $cNo]);
                            if ($isOut) $db->prepare("UPDATE `outbound_exports` SET `yard_slot` = :sl WHERE `container_no` = :cn")->execute([':sl' => $hSlot, ':cn' => $cNo]);
                            else $db->prepare("UPDATE `inbound_manifest` SET `yard_slot` = :sl WHERE `container_no` = :cn")->execute([':sl' => $hSlot, ':cn' => $cNo]);
                            $slotMsg = " & dipindahkan keluar Karantina Blok B ke Blok {$homeBlk} ({$hSlot})";
                        }
                    } elseif ($currSlot !== '') {
                        $db->prepare("UPDATE `yard_slots` SET `slot_status` = :ss WHERE `container_no` = :cn")->execute([':ss' => $clearedSlotState, ':cn' => $cNo]);
                    }
                }
                recalculateErpBilling($db, $cNo);
                $db->prepare("UPDATE `erp_billing` SET `ceisa_submission_status` = :cs WHERE `container_no` = :cn")
                    ->execute([':cs' => $isRed ? 'CUSTOMS_HOLD' : 'CLEARED_BY_CEISA', ':cn' => $cNo]);

                logInterSystemEvent($db, 'ERP', 'CEISA', 'AI_AGENT_ERP_TO_CEISA', $cNo, "[{$actorLabel}] Kirim evaluasi pabean {$cNo} ke CEISA 4.0 ({$reason})", ['run_code' => $runCode, 'mode' => $mode], 200);
                logInterSystemEvent($db, 'CEISA', 'ERP', 'AI_AGENT_CEISA_CALLBACK', $cNo, "[{$actorLabel}] Respon CEISA 4.0: {$newSt} (Billing ERP diperbarui)", ['run_code' => $runCode, 'status' => $newSt], $isRed ? 422 : 200);
                logInterSystemEvent($db, 'ERP', 'WMS', 'AI_AGENT_ERP_TO_WMS', $cNo, "[{$actorLabel}] Callback ERP -> WMS untuk {$cNo}: {$newSt}{$slotMsg}", ['run_code' => $runCode, 'status' => $newSt], 200);
                logAuditDb($db, $actorLabel, $cNo, $isRed ? 'WARNING' : 'INFO', 'AI_CEISA_ORCHESTRATION', "[{$runCode}] 3-Hop ERP->CEISA->ERP->WMS selesai: {$newSt}{$slotMsg}");
                $results[] = ['tool' => $name, 'ok' => true, 'http_status' => $isRed ? 422 : 200, 'customs_status' => $newSt, 'detail' => "3-Hop ERP -> CEISA -> ERP -> WMS selesai: status {$newSt}{$slotMsg} & ERP Billing tersinkron."];

            } elseif ($name === 'erp_assign_backup_3pl_vendor') {
                $vendor = trim((string)($args['vendor_name'] ?? 'PT Samudera Express 3PL'));
                $cost   = max(500000, plbAiParseIdr($args['estimated_cost_idr'] ?? null, 3200000));
                $reason = trim((string)($args['reason'] ?? 'Pengalihan mitra 3PL cadangan'));
                $ordCode = '3PL-' . date('His') . '-' . random_int(100, 999);
                if ($cNo !== '') {
                    $isOut = (bool)$db->query("SELECT COUNT(*) FROM `outbound_exports` WHERE container_no = " . $db->quote($cNo))->fetchColumn();
                    $flow  = $isOut ? 'OUTBOUND' : 'INBOUND';
                    $ordPayload = [
                        'order_code' => $ordCode, 'vendor_3pl' => $vendor, 'cost_idr' => $cost,
                        'container_no' => $cNo, 'reason' => $reason, 'run_code' => $runCode
                    ];
                    $db->prepare("INSERT INTO `truck_dispatch_orders` (`order_code`, `truck_id`, `container_no`, `flow_type`, `truck_category`, `pickup_point`, `dropoff_point`, `order_status`, `payload_json`) VALUES (:oc, '3PL-EXT', :cn, :fl, 'EXTERNAL_TMS', 'PLB_GATE_01', :dp, 'COMPLETED', :pj)")
                       ->execute([':oc' => $ordCode, ':cn' => $cNo, ':fl' => $flow, ':dp' => substr($vendor, 0, 55), ':pj' => json_encode($ordPayload, JSON_UNESCAPED_UNICODE)]);
                    recalculateErpBilling($db, $cNo);
                    // Reflect actual approved 3PL vendor contract fee in ERP Billing
                    $db->prepare("UPDATE `erp_billing` SET `tms_trucking_idr` = GREATEST(`tms_trucking_idr`, :c), `total_idr` = (`thc_handling_idr` + `yard_storage_idr` + `quarantine_surcharge_idr` + GREATEST(`tms_trucking_idr`, :c2) + `customs_pnbp_idr`) WHERE `container_no` = :cn")
                       ->execute([':c' => $cost, ':c2' => $cost, ':cn' => $cNo]);
                }
                logInterSystemEvent($db, 'ERP', 'TMS', 'AI_AGENT_3PL_HANDOFF', $cNo ?: '-', "[{$actorLabel}] Pengalihan 3PL {$ordCode} ke {$vendor} (Biaya Rp " . number_format($cost, 0, ',', '.') . ") — {$reason}", ['run_code' => $runCode, 'vendor' => $vendor, 'cost_idr' => $cost], 200);
                logAuditDb($db, $actorLabel, $cNo ?: '-', 'INFO', 'AI_3PL_VENDOR_ASSIGNED', "[{$runCode}] Order 3PL {$ordCode} ke {$vendor} (Rp " . number_format($cost, 0, ',', '.') . ") dieksekusi setelah otorisasi.");
                $results[] = ['tool' => $name, 'ok' => true, 'http_status' => 200, 'order_code' => $ordCode, 'vendor' => $vendor, 'cost_idr' => $cost, 'detail' => "Mitra 3PL {$vendor} resmi ditugaskan ({$ordCode}, Rp " . number_format($cost, 0, ',', '.') . ") & dicatat ke SPK TMS + ERP Billing setelah persetujuan Manajer (HITL)."];

            } elseif ($name === 'customs_request_eseal_override') {
                $rawReq = trim((string)($args['requested_status'] ?? 'UNLOCKED'));
                $reason = trim((string)($args['reason'] ?? 'Otorisasi E-Seal oleh Manajer/DJBC'));
                $reqSt  = function_exists('normalizeContainerEsealStatus') ? normalizeContainerEsealStatus($rawReq, 'INBOUND') : strtoupper($rawReq);
                if ($cNo !== '') {
                    $db->prepare("UPDATE `inbound_manifest` SET `eseal_status` = :st WHERE `container_no` = :cn")->execute([':st' => $reqSt, ':cn' => $cNo]);
                    $db->prepare("UPDATE `outbound_exports` SET `eseal_status` = :st WHERE `container_no` = :cn")->execute([':st' => $reqSt, ':cn' => $cNo]);
                    $db->prepare("UPDATE `containers` SET `eseal_status` = :st WHERE `container_no` = :cn")->execute([':st' => $reqSt, ':cn' => $cNo]);
                    $db->prepare("UPDATE `fleet_armada` SET `eseal_status` = :st WHERE `container_no` = :cn")->execute([':st' => $reqSt, ':cn' => $cNo]);
                }
                logInterSystemEvent($db, 'CEISA', 'ERP', 'AI_AGENT_ESEAL_APPROVED', $cNo ?: '-', "[{$actorLabel}] Otorisasi HITL E-Seal {$cNo} -> {$reqSt}: {$reason}", ['run_code' => $runCode, 'eseal_status' => $reqSt], 200);
                logAuditDb($db, $actorLabel, $cNo ?: '-', 'WARNING', 'AI_ESEAL_HITL_EXECUTED', "[{$runCode}] Status E-Seal {$cNo} diubah ke {$reqSt} setelah persetujuan HITL.");
                $results[] = ['tool' => $name, 'ok' => true, 'http_status' => 200, 'eseal_status' => $reqSt, 'detail' => "Perubahan E-Seal {$cNo} menjadi {$reqSt} berhasil dieksekusi setelah persetujuan resmi HITL."];

            } elseif ($name === 'wms_peak_season_reslotting') {
                $maxMoves = max(1, min(6, (int)($args['max_moves'] ?? 3)));
                $reason = trim((string)($args['reason'] ?? 'Peak Season +300% front-bay optimization'));
                $qSql = "SELECT c.`container_no`, c.`flow_type`, c.`yard_slot_code`, c.`customs_status`, c.`commodity`, c.`size_teu`, ys.`tier_no`, ys.`bay_no`, ys.`slot_status`
                    FROM `containers` c
                    INNER JOIN `yard_slots` ys ON ys.`slot_code` = c.`yard_slot_code`
                    WHERE c.`location_state` = 'IN_YARD'
                    ORDER BY (CASE WHEN ys.`slot_status` IN ('SPPB_READY','EXPORT_READY') THEN 0 WHEN c.`commodity` LIKE '%Vaksin%' OR c.`commodity` LIKE '%Farmasi%' THEN 1 ELSE 2 END) ASC, ys.`bay_no` DESC, ys.`tier_no` DESC";
                $candRows = $db->query($qSql)->fetchAll();
                $moved = [];
                foreach ($candRows as $cr) {
                    if (count($moved) >= $maxMoves) break;
                    $tCn = $cr['container_no'];
                    if ($cNo !== '' && strcasecmp($cNo, 'ALL') !== 0 && count($moved) === 0 && strcasecmp($tCn, $cNo) !== 0) {
                        // Prefer target container first if present in list
                        $matchTarget = false;
                        foreach ($candRows as $probe) {
                            if (strcasecmp($probe['container_no'], $cNo) === 0) { $matchTarget = true; break; }
                        }
                        if ($matchTarget) continue;
                    }
                    $rmChk = checkStackRemovalAllowed($db, $tCn);
                    if (!$rmChk['ok']) continue;
                    $homeBlk = ($cr['flow_type'] === 'OUTBOUND') ? 'C' : 'A';
                    if ((int)$cr['bay_no'] === 1 && strpos((string)$cr['yard_slot_code'], $homeBlk) === 0 && (int)$cr['tier_no'] === 1) continue;
                    // Look for empty front-most Bay 1 Tier 1 slot in $homeBlk (ordered numerically by lot index)
                    $frontStmt = $db->prepare("SELECT `slot_code` FROM `yard_slots` WHERE `block_name` = :blk AND `tier_no` = 1 AND `bay_no` = 1 AND `slot_status` = 'EMPTY' ORDER BY CAST(SUBSTRING(`lot_code`, 2) AS UNSIGNED) ASC LIMIT 1");
                    $frontStmt->execute([':blk' => $homeBlk]);
                    $frontSlot = $frontStmt->fetchColumn();
                    if (!$frontSlot) {
                        $frontSlot = findNextValidWmsSlot($db, $homeBlk, $tCn, $cr['size_teu'] ?: '40FT');
                    }
                    if (!$frontSlot || $frontSlot === $cr['yard_slot_code']) continue;
                    freeWmsSlotForContainer($db, $tCn);
                    $newSlotStatus = $cr['slot_status'] ?: ($cr['flow_type'] === 'OUTBOUND' ? 'EXPORT_READY' : 'INBOUND');
                    occupyWmsSlot($db, $frontSlot, $tCn, $cr['flow_type'], $newSlotStatus);
                    $db->prepare("UPDATE `containers` SET `yard_slot_code` = :sl WHERE `container_no` = :cn")->execute([':sl' => $frontSlot, ':cn' => $tCn]);
                    if ($cr['flow_type'] === 'OUTBOUND') {
                        $db->prepare("UPDATE `outbound_exports` SET `yard_slot` = :sl WHERE `container_no` = :cn")->execute([':sl' => $frontSlot, ':cn' => $tCn]);
                    } else {
                        $db->prepare("UPDATE `inbound_manifest` SET `yard_slot` = :sl WHERE `container_no` = :cn")->execute([':sl' => $frontSlot, ':cn' => $tCn]);
                    }
                    $moved[] = ['container_no' => $tCn, 'from' => $cr['yard_slot_code'], 'to' => $frontSlot];
                }
                logInterSystemEvent($db, 'ERP', 'WMS', 'AI_AGENT_PEAK_RESLOTTING', $cNo ?: '-', "[{$actorLabel}] Re-slotting Peak Season memindahkan " . count($moved) . " kontainer ke front-bay Tier 1: {$reason}", ['run_code' => $runCode, 'moved' => $moved], 200);
                logAuditDb($db, $actorLabel, $cNo ?: '-', 'INFO', 'AI_PEAK_RESLOTTING', "[{$runCode}] Re-slotting Peak Season memindahkan " . count($moved) . " kontainer ke front bay Tier-1.");
                $detailMoves = count($moved) > 0
                    ? implode(', ', array_map(fn($m) => "{$m['container_no']} ({$m['from']}→{$m['to']})", $moved))
                    : 'Semua kontainer prioritas sudah berada di lot depan optimal (atau Yard kosong)';
                $results[] = ['tool' => $name, 'ok' => true, 'http_status' => 200, 'moved_count' => count($moved), 'moved' => $moved, 'detail' => "Re-slotting Peak Season: {$detailMoves}."];

            } elseif ($name === 'analytics_query_plb_readonly') {
                $focus = strtoupper(trim((string)($args['focus_metric'] ?? 'ALL')));
                $blkRows = $db->query("SELECT `block_name`, COUNT(*) AS total_slots, SUM(CASE WHEN `container_no` IS NOT NULL AND `slot_status` <> 'EMPTY' THEN 1 ELSE 0 END) AS occupied FROM `yard_slots` GROUP BY `block_name` ORDER BY `block_name` ASC")->fetchAll();
                $billRow = $db->query("SELECT COUNT(*) AS inv_count, COALESCE(SUM(`total_idr`),0) AS total_cash, COALESCE(SUM(`deferred_tax_idr`),0) AS total_deferred FROM `erp_billing`")->fetch();
                $totOcc = 0; $totAll = 0; $yorBlocks = [];
                foreach ($blkRows as $br) {
                    $bTot = max(1, (int)$br['total_slots']);
                    $bOcc = (int)$br['occupied'];
                    $totOcc += $bOcc; $totAll += (int)$br['total_slots'];
                    $yorBlocks[$br['block_name']] = ['occupied' => $bOcc, 'total' => (int)$br['total_slots'], 'pct' => round(($bOcc / $bTot) * 100, 1)];
                }
                $yorAll = $totAll > 0 ? round(($totOcc / $totAll) * 100, 1) : 0.0;
                $metrics = [
                    'focus'              => $focus,
                    'yor_pct'            => $yorAll,
                    'yor_blocks'         => $yorBlocks,
                    'invoice_count'      => (int)($billRow['inv_count'] ?? 0),
                    'total_erp_cash_idr' => (int)($billRow['total_cash'] ?? 0),
                    'deferred_tax_idr'   => (int)($billRow['total_deferred'] ?? 0)
                ];
                $results[] = [
                    'tool'        => $name,
                    'ok'          => true,
                    'http_status' => 200,
                    'metrics'     => $metrics,
                    'detail'      => "Analitik Read-Only ({$focus}): YOR Total {$yorAll}% ({$totOcc}/{$totAll} lot), Tagihan Kas ERP Rp " . number_format($metrics['total_erp_cash_idr'], 0, ',', '.') . ", Pajak Ditangguhkan PLB Rp " . number_format($metrics['deferred_tax_idr'], 0, ',', '.') . "."
                ];

            } else {
                $results[] = ['tool' => $name ?: 'unknown_tool', 'ok' => false, 'http_status' => 400, 'detail' => "Tool '{$name}' tidak terdaftar pada katalog resmi PLB."];
            }
        } catch (Exception $ex) {
            $results[] = ['tool' => $name, 'ok' => false, 'http_status' => 500, 'detail' => $ex->getMessage()];
        }
    }
    return $results;
}

function plbAiHandleSaveSettings($db, $input) {
    plbAiEnsureTables($db);
    if (!empty($input['reset_weather_reroute']) && !isset($input['provider']) && !isset($input['guardrail_max_cost_idr']) && !isset($input['policy_mode'])) {
        plbAiSetSetting($db, 'weather_reroute_active', '0');
        plbAiSetSetting($db, 'weather_reroute_info', '');
        logAuditDb($db, 'AI_AGENT_CONTROL', '-', 'INFO', 'WEATHER_REROUTE_CLEARED', 'Pengalihan koridor cuaca AI Agent direset kembali ke koridor normal Tanjung Priok → Tol Akses Koja → PLB Marunda.');
        return [
            'success'         => true,
            'message'         => 'Rute cuaca darurat AI Agent telah direset ke koridor normal.',
            'aiAgentSettings' => plbAiGetSettings($db, false),
            'data'            => getInitialData($db)
        ];
    }

    $current = plbAiGetSettings($db, false);
    $provider = strtolower(trim((string)($input['provider'] ?? $current['provider'] ?? 'gemini')));
    if (!in_array($provider, ['gemini', 'groq', 'ollama'], true)) $provider = 'gemini';
    $model = trim((string)($input['model'] ?? ''));
    if ($model === '') {
        $model = $provider === 'groq' ? 'llama-3.3-70b-versatile' : ($provider === 'ollama' ? 'qwen2.5:7b' : 'gemini-3.1-flash-lite-preview');
    }
    $ollamaUrl = trim((string)($input['ollama_url'] ?? $current['ollama_url'] ?? 'http://localhost:11434'));
    $limit = max(0, (int)($input['guardrail_max_cost_idr'] ?? $current['guardrail_max_cost_idr'] ?? 1000000));
    $hitlCustoms = array_key_exists('hitl_require_customs_approval', $input)
        ? (!empty($input['hitl_require_customs_approval']) ? '1' : '0')
        : (!empty($current['hitl_require_customs_approval']) ? '1' : '0');
    $policyMode = strtolower(trim((string)($input['policy_mode'] ?? $current['policy_mode'] ?? 'balanced')));
    if (!in_array($policyMode, ['balanced', 'strict_hitl', 'autonomous'], true)) $policyMode = 'balanced';

    plbAiSetSetting($db, 'provider', $provider);
    plbAiSetSetting($db, 'model', $model);
    plbAiSetSetting($db, 'ollama_url', $ollamaUrl);
    plbAiSetSetting($db, 'guardrail_max_cost_idr', (string)$limit);
    plbAiSetSetting($db, 'hitl_require_customs_approval', $hitlCustoms);
    plbAiSetSetting($db, 'policy_mode', $policyMode);

    // Only overwrite API key if user actually typed a new key (or explicitly requested clearing it)
    if (!empty($input['clear_api_key'])) {
        plbAiSetSetting($db, 'api_key', '');
    } elseif (isset($input['api_key']) && trim((string)$input['api_key']) !== '' && strpos((string)$input['api_key'], '•') === false) {
        plbAiSetSetting($db, 'api_key', trim((string)$input['api_key']));
    }

    if (isset($input['reset_weather_reroute']) && $input['reset_weather_reroute']) {
        plbAiSetSetting($db, 'weather_reroute_active', '0');
        plbAiSetSetting($db, 'weather_reroute_info', '');
    }

    return [
        'success'         => true,
        'message'         => 'Konfigurasi AI Agent & Guardrails tersimpan aman di MySQL.',
        'aiAgentSettings' => plbAiGetSettings($db, false),
        'data'            => getInitialData($db)
    ];
}

function plbAiHandleTestConnection($db, $input) {
    $settings = plbAiGetSettings($db, true);
    if (!empty($input['provider'])) $settings['provider'] = strtolower(trim((string)$input['provider']));
    if (!empty($input['model'])) $settings['model'] = trim((string)$input['model']);
    if (!empty($input['ollama_url'])) $settings['ollama_url'] = trim((string)$input['ollama_url']);
    if (isset($input['api_key']) && trim((string)$input['api_key']) !== '' && strpos((string)$input['api_key'], '•') === false) {
        $settings['api_key'] = trim((string)$input['api_key']);
    }

    $t0 = microtime(true);
    $provider = $settings['provider'];
    $model = $settings['model'];
    $apiKey = $settings['api_key'] ?? '';

    if ($provider !== 'ollama' && $apiKey === '') {
        return ['success' => false, 'message' => 'Masukkan API Key gratis (' . strtoupper($provider) . ') terlebih dahulu untuk menguji koneksi LLM langsung.'];
    }

    $testedModel = $model;
    if ($provider === 'gemini') {
        $candidates = array_values(array_unique([$model, 'gemini-3.1-flash-lite-preview', 'gemini-flash-lite-latest', 'gemini-3-flash-preview']));
        $res = null;
        foreach ($candidates as $candModel) {
            $url = "https://generativelanguage.googleapis.com/v1beta/models/" . rawurlencode($candModel) . ":generateContent?key=" . rawurlencode($apiKey);
            $try = plbAiCurlPostJson($url, ['contents' => [['role' => 'user', 'parts' => [['text' => 'Balas singkat: PLB_GEMINI_OK']]]]], [], 15);
            $res = $try;
            $testedModel = $candModel;
            if ($try['ok']) break;
            $errLow = strtolower((string)($try['error'] ?? ''));
            $httpCode = (int)($try['http'] ?? 0);
            if ($httpCode === 401 || $httpCode === 403 || strpos($errLow, 'api key') !== false || strpos($errLow, 'invalid') !== false) break;
        }
    } elseif ($provider === 'groq') {
        $res = plbAiCurlPostJson('https://api.groq.com/openai/v1/chat/completions', [
            'model' => $model, 'max_tokens' => 20, 'messages' => [['role' => 'user', 'content' => 'Balas singkat: PLB_GROQ_OK']]
        ], ['Authorization: Bearer ' . $apiKey], 15);
    } else {
        $base = rtrim($settings['ollama_url'], '/');
        $res = plbAiCurlPostJson($base . '/api/chat', [
            'model' => $model, 'stream' => false, 'messages' => [['role' => 'user', 'content' => 'Balas singkat: PLB_OLLAMA_OK']]
        ], [], 15);
    }

    $ms = (int)round((microtime(true) - $t0) * 1000);
    if (!$res || !$res['ok']) {
        return ['success' => false, 'latency_ms' => $ms, 'message' => 'Koneksi ke ' . strtoupper($provider) . ' gagal: ' . ($res['error'] ?? 'Unknown error')];
    }
    return ['success' => true, 'latency_ms' => $ms, 'provider' => $provider, 'model' => $testedModel, 'message' => "Terhubung LIVE ke " . strtoupper($provider) . " ({$testedModel}) dalam {$ms}ms!"];
}

function plbAiHandleRun($db, $input) {
    plbAiEnsureTables($db);
    $t0 = microtime(true);
    $settings    = plbAiGetSettings($db, true);
    $triggerType = strtoupper(trim((string)($input['trigger_type'] ?? 'MANUAL_PROMPT')));
    $containerNo = strtoupper(trim((string)($input['container_no'] ?? '')));
    $userPrompt  = trim((string)($input['prompt'] ?? ''));

    if ($userPrompt === '') {
        return ['success' => false, 'message' => 'Instruksi atau sinyal anomali tidak boleh kosong.'];
    }

    // 1. SENSE — Read real-time MySQL database state
    $snapshot = plbAiBuildSenseSnapshot($db, $containerNo);
    $resolvedCn = $containerNo ?: ($snapshot['active_container']['container_no'] ?? '');

    // 2. PLAN & DECIDE — Call Real Live LLM (Gemini / Groq / Ollama), fallback transparently if unconfigured/offline
    $llm = plbAiCallLiveLlm($settings, $snapshot, $userPrompt, $triggerType);
    if ($llm['ok']) {
        $plan = $llm;
    } else {
        $plan = plbAiPlanOfflineFallback($snapshot, $triggerType, $userPrompt, $resolvedCn, $llm['error'] ?? '');
    }

    $plannedTools = $plan['planned_tools'] ?? [];
    if (empty($plannedTools) && $plan['execution_mode'] !== 'OFFLINE_FALLBACK') {
        // LLM replied with pure analysis text without calling a tool — still valid!
        $plannedTools = [];
    }

    // 3. GUARDRAIL & HITL CHECK (Server-side enforcement)
    $guard = plbAiEvaluateGuardrails($plannedTools, $settings);
    $runCode = 'AIRUN-' . date('His') . '-' . random_int(100, 999);
    $status = 'EXECUTED';
    $hitlReason = '';
    $toolResults = [];
    $beforeState = plbAiCaptureStateVector($db, $resolvedCn);

    if ($guard['requires_hitl']) {
        $status = 'AWAITING_HITL';
        $hitlReason = implode(' ', $guard['reasons']);
        logAuditDb($db, 'AI_AGENT_GUARDRAIL', $resolvedCn ?: '-', 'WARNING', 'AI_HITL_ESCALATED', "[{$runCode}] Eksekusi ditahan oleh Guardrail ({$hitlReason}). Menunggu persetujuan Manajer PLB.");
    } else {
        // 4. ACT — Execute real MySQL/3D/Leaflet tools immediately
        $toolResults = plbAiExecutePlannedTools($db, $plannedTools, $runCode, 'AI_AGENT_AUTO', $resolvedCn);
    }
    $afterState = plbAiCaptureStateVector($db, $resolvedCn);
    $beforeAfter = ['before' => $beforeState, 'after' => $afterState];

    $latencyMs = (int)round((microtime(true) - $t0) * 1000);

    // 5. MEMORY — Persist complete run into MySQL ai_agent_runs
    $ins = $db->prepare("INSERT INTO `ai_agent_runs`
        (`run_code`, `provider_used`, `model_used`, `execution_mode`, `trigger_type`, `container_no`, `user_prompt`,
         `sense_snapshot_json`, `reasoning_text`, `planned_tools_json`, `estimated_cost_idr`, `guardrail_limit_idr`,
         `status`, `hitl_reason`, `tool_results_json`, `before_after_json`, `latency_ms`)
        VALUES
        (:rc, :pr, :md, :em, :tr, :cn, :up, :sn, :rs, :pt, :ec, :gl, :st, :hr, :res, :ba, :ms)");
    $ins->execute([
        ':rc'  => $runCode,
        ':pr'  => $plan['provider_used'],
        ':md'  => $plan['model_used'],
        ':em'  => $plan['execution_mode'],
        ':tr'  => $triggerType,
        ':cn'  => $resolvedCn ?: null,
        ':up'  => $userPrompt,
        ':sn'  => json_encode($snapshot, JSON_UNESCAPED_UNICODE),
        ':rs'  => $plan['reasoning'],
        ':pt'  => json_encode($plannedTools, JSON_UNESCAPED_UNICODE),
        ':ec'  => $guard['estimated_cost_idr'],
        ':gl'  => $guard['guardrail_limit_idr'],
        ':st'  => $status,
        ':hr'  => $hitlReason ?: null,
        ':res' => json_encode($toolResults, JSON_UNESCAPED_UNICODE),
        ':ba'  => json_encode($beforeAfter, JSON_UNESCAPED_UNICODE),
        ':ms'  => $latencyMs
    ]);

    $runRow = $db->query("SELECT * FROM `ai_agent_runs` WHERE `run_code` = " . $db->quote($runCode) . " LIMIT 1")->fetch();
    if ($runRow) {
        $runRow['planned_tools'] = $plannedTools;
        $runRow['tool_results']  = $toolResults;
        $runRow['sense_snapshot'] = $snapshot;
        $runRow['before_after']   = $beforeAfter;
        $runRow['estimated_cost_idr'] = (int)$runRow['estimated_cost_idr'];
        $runRow['guardrail_limit_idr'] = (int)$runRow['guardrail_limit_idr'];
    }

    return [
        'success' => true,
        'run'     => $runRow,
        'message' => $status === 'AWAITING_HITL'
            ? "Guardrail aktif: Eksekusi {$runCode} ditahan untuk persetujuan Manajer (HITL)."
            : "AI Agent ({$plan['execution_mode']}) mengeksekusi " . count($toolResults) . " aksi lintas sistem ({$runCode}).",
        'data'    => getInitialData($db)
    ];
}

function plbAiHandleApproveHitl($db, $input) {
    plbAiEnsureTables($db);
    $runCode = trim((string)($input['run_code'] ?? ''));
    $approver = trim((string)($input['approved_by'] ?? 'MANAJER_PLB'));
    $st = $db->prepare("SELECT * FROM `ai_agent_runs` WHERE `run_code` = :rc LIMIT 1");
    $st->execute([':rc' => $runCode]);
    $run = $st->fetch();
    if (!$run) return ['success' => false, 'message' => 'Run AI Agent tidak ditemukan.'];
    if ($run['status'] !== 'AWAITING_HITL') {
        return ['success' => false, 'message' => 'Run ini tidak dalam status AWAITING_HITL (status saat ini: ' . $run['status'] . ').'];
    }

    $targetCn = (string)($run['container_no'] ?? '');
    $beforeState = plbAiCaptureStateVector($db, $targetCn);
    $plannedTools = json_decode((string)$run['planned_tools_json'], true) ?: [];
    $toolResults  = plbAiExecutePlannedTools($db, $plannedTools, $runCode, 'AI_AGENT_HITL_APPROVED', $targetCn);
    $afterState   = plbAiCaptureStateVector($db, $targetCn);
    $beforeAfter  = ['before' => $beforeState, 'after' => $afterState];

    $upd = $db->prepare("UPDATE `ai_agent_runs` SET `status` = 'APPROVED_EXECUTED', `approved_by` = :ab, `approved_at` = NOW(), `tool_results_json` = :res, `before_after_json` = :ba WHERE `run_code` = :rc");
    $upd->execute([
        ':ab'  => $approver,
        ':res' => json_encode($toolResults, JSON_UNESCAPED_UNICODE),
        ':ba'  => json_encode($beforeAfter, JSON_UNESCAPED_UNICODE),
        ':rc'  => $runCode
    ]);
    logAuditDb($db, $approver, $targetCn ?: '-', 'INFO', 'AI_HITL_APPROVED', "[{$runCode}] Manajer menyetujui eskalasi HITL; " . count($toolResults) . " aksi tool resmi dieksekusi.");

    return [
        'success'      => true,
        'run_code'     => $runCode,
        'tool_results' => $toolResults,
        'before_after' => $beforeAfter,
        'message'      => "Persetujuan HITL dikonfirmasi oleh {$approver}. Seluruh tool AI Agent telah dieksekusi ke MySQL!",
        'data'         => getInitialData($db)
    ];
}

function plbAiHandleRejectHitl($db, $input) {
    plbAiEnsureTables($db);
    $runCode = trim((string)($input['run_code'] ?? ''));
    $approver = trim((string)($input['approved_by'] ?? 'MANAJER_PLB'));
    $note = trim((string)($input['reject_note'] ?? 'Ditolak oleh Manajer PLB melalui kontrol HITL.'));
    $st = $db->prepare("SELECT * FROM `ai_agent_runs` WHERE `run_code` = :rc LIMIT 1");
    $st->execute([':rc' => $runCode]);
    $run = $st->fetch();
    if (!$run) return ['success' => false, 'message' => 'Run AI Agent tidak ditemukan.'];
    if ($run['status'] !== 'AWAITING_HITL') {
        return ['success' => false, 'message' => 'Run ini tidak dalam status AWAITING_HITL.'];
    }

    $upd = $db->prepare("UPDATE `ai_agent_runs` SET `status` = 'REJECTED_BY_MANAGER', `approved_by` = :ab, `approved_at` = NOW(), `hitl_reason` = CONCAT(COALESCE(`hitl_reason`, ''), ' | Ditolak: ', :nt) WHERE `run_code` = :rc");
    $upd->execute([':ab' => $approver, ':nt' => $note, ':rc' => $runCode]);
    logAuditDb($db, $approver, $run['container_no'] ?: '-', 'WARNING', 'AI_HITL_REJECTED', "[{$runCode}] Keputusan AI Agent ditolak oleh {$approver}: {$note}");

    return [
        'success'  => true,
        'run_code' => $runCode,
        'message'  => "Keputusan AI Agent ({$runCode}) ditolak oleh {$approver}. Tidak ada perubahan dieksekusi.",
        'data'     => getInitialData($db)
    ];
}

function plbAiHandleSimulateWhatIf($db, $input) {
    plbAiEnsureTables($db);
    $t0 = microtime(true);
    $settings = plbAiGetSettings($db, true);
    $scenarioPrompt = trim((string)($input['scenario_prompt'] ?? $input['prompt'] ?? 'Lonjakan peak season +300% dengan kemacetan Tol Koja'));
    $containerNo = strtoupper(trim((string)($input['container_no'] ?? '')));
    $slaTarget = max(80.0, min(100.0, (float)($input['sla_target_pct'] ?? 95.0)));
    $demandMult = max(1.0, min(5.0, (float)($input['demand_multiplier'] ?? 3.0)));
    $useLiveLlm = !array_key_exists('use_live_llm', $input) || !empty($input['use_live_llm']);

    $snapshot = plbAiBuildSenseSnapshot($db, $containerNo);
    $resolvedCn = plbAiResolveContainerNo($db, $containerNo, (string)($snapshot['active_container']['container_no'] ?? '')) ?: ($containerNo ?: 'BELUM_ADA_KONTAINER');

    $occSlots = 0; $totSlots = 0;
    foreach (($snapshot['yard_blocks'] ?? []) as $yb) {
        $occSlots += (int)($yb['occupied'] ?? 0);
        $totSlots += (int)($yb['total_slots'] ?? 0);
    }
    $currYor = $totSlots > 0 ? round(($occSlots / $totSlots) * 100, 1) : 0.0;
    $projectedPeakYor = min(98.0, round(max($currYor, 22.0) * min(3.2, 1.0 + ($demandMult - 1.0) * 0.45), 1));
    $availInt = (int)($snapshot['tms_fleet_summary']['available_internal'] ?? 4);
    $availExt = (int)($snapshot['tms_fleet_summary']['available_external'] ?? 4);

    // Three grounded Digital Twin scenarios: Cost vs Operations vs Customer SLA (OTIF %)
    $optAOtif = round(max(82.0, min(96.0, 93.5 - ($demandMult - 1.0) * 2.2)), 1);
    $optBOtif = round(max(89.0, min(98.8, 97.4 - ($demandMult - 1.0) * 0.7)), 1);
    $optCOtif = round(max(94.0, min(99.7, 99.3 - ($demandMult - 1.0) * 0.2)), 1);

    $optATtt = (int)round(36 + ($demandMult - 1.0) * 4.5);
    $optBTtt = (int)round(23 + ($demandMult - 1.0) * 2.5);
    $optCTtt = (int)round(15 + ($demandMult - 1.0) * 1.2);

    $scenarios = [
        [
            'option_key'          => 'A',
            'label'               => 'Opsi A — Hemat Biaya (Re-Slotting Internal)',
            'strategy_tag'        => 'COST_SAVING',
            'estimated_cost_idr'  => 0,
            'projected_otif_pct'  => $optAOtif,
            'projected_ttt_min'   => $optATtt,
            'projected_yor_pct'   => max(0.0, round($projectedPeakYor - 4.0, 1)),
            'sla_met'             => ($optAOtif >= $slaTarget),
            'tradeoff_note'       => 'Biaya ekstra Rp 0 menggunakan RTG & re-slotting Tier-1 (A1..A4/C1..C4). TTT lebih lambat saat volume tinggi.',
            'planned_tools'       => [
                ['tool' => 'wms_peak_season_reslotting', 'args' => ['container_no' => $resolvedCn, 'max_moves' => 3, 'reason' => "Simulasi Opsi A: {$scenarioPrompt}"]],
                ['tool' => 'analytics_query_plb_readonly', 'args' => ['focus_metric' => 'ALL', 'reason' => 'Audit YOR pasca re-slotting']]
            ]
        ],
        [
            'option_key'          => 'B',
            'label'               => 'Opsi B — Balanced Hybrid (Shuttle + Reroute Cakung)',
            'strategy_tag'        => 'BALANCED_RECOMMENDED',
            'estimated_cost_idr'  => 1000000,
            'projected_otif_pct'  => $optBOtif,
            'projected_ttt_min'   => $optBTtt,
            'projected_yor_pct'   => max(0.0, round($projectedPeakYor - 8.5, 1)),
            'sla_met'             => ($optBOtif >= $slaTarget),
            'tradeoff_note'       => "Menggabungkan shuttle prioritas INTERNAL_YARD (Rp 650rb) + pengalihan koridor Cakung-Cilincing (Rp 350rb). Total <= Guardrail Rp 1 Juta.",
            'planned_tools'       => [
                ['tool' => 'tms_reroute_weather_corridor', 'args' => ['container_no' => $resolvedCn, 'hazard_location' => 'Tol Akses Koja KM 4.8', 'alternate_route' => 'Koridor Alternatif Aman Cakung-Cilincing']],
                ['tool' => 'tms_dispatch_priority_truck', 'args' => ['container_no' => $resolvedCn, 'operation_type' => 'INBOUND_DISCHARGE_TO_YARD', 'priority_note' => 'Prioritas Digital Twin Opsi B']]
            ]
        ],
        [
            'option_key'          => 'C',
            'label'               => 'Opsi C — Express Recovery (Mitra 3PL Cadangan — HITL)',
            'strategy_tag'        => 'SLA_MAXIMUM',
            'estimated_cost_idr'  => 3850000,
            'projected_otif_pct'  => $optCOtif,
            'projected_ttt_min'   => $optCTtt,
            'projected_yor_pct'   => max(0.0, round($projectedPeakYor - 12.0, 1)),
            'sla_met'             => ($optCOtif >= $slaTarget),
            'tradeoff_note'       => 'Menjamin OTIF ~99% dengan kontrak armada cadangan 3PL (Rp 3,2 Juta) + Shuttle prioritas. Memicu eskalasi Guardrail Manajer (HITL).',
            'planned_tools'       => [
                ['tool' => 'erp_assign_backup_3pl_vendor', 'args' => ['container_no' => $resolvedCn, 'vendor_name' => 'PT Samudera Express 3PL', 'estimated_cost_idr' => 3200000, 'reason' => "Simulasi Express Opsi C: {$scenarioPrompt}"]],
                ['tool' => 'tms_dispatch_priority_truck', 'args' => ['container_no' => $resolvedCn, 'operation_type' => 'INBOUND_DISCHARGE_TO_YARD', 'priority_note' => 'Express Recovery Opsi C']]
            ]
        ]
    ];

    $recommendedKey = 'B';
    foreach ($scenarios as $sc) {
        if ($sc['sla_met']) { $recommendedKey = $sc['option_key']; break; }
    }
    if ($optBOtif < $slaTarget && $optCOtif >= $slaTarget) $recommendedKey = 'C';

    $summary = "Digital Twin What-If (Read-Only): YOR saat ini {$currYor}% (Proyeksi puncak {$demandMult}x: {$projectedPeakYor}%), "
        . "Truk tersedia {$availInt} Internal / {$availExt} Eksternal, Target SLA Customer >= {$slaTarget}%. "
        . "Rekomendasi optimal: Opsi {$recommendedKey} untuk menjaga keseimbangan Biaya vs OTIF tanpa melampaui batas YOR < 80% / TTT < 45 menit.";

    $execMode = 'WHAT_IF_SANDBOX';
    $provUsed = 'digital_twin_sim';
    $modUsed  = 'deterministic-twin-v1';

    if ($useLiveLlm && (($settings['provider'] === 'ollama') || !empty($settings['api_key']))) {
        $llmPrompt = "Ringkas dalam 2 kalimat rekomendasi singkat Bahasa Indonesia untuk skenario PLB berikut (tanpa mengubah angka):\n"
            . "Skenario: {$scenarioPrompt}. SLA target: {$slaTarget}%. Demand: {$demandMult}x. "
            . "Opsi A (Rp 0, OTIF {$optAOtif}%, TTT {$optATtt}m), Opsi B (Rp 1.000.000, OTIF {$optBOtif}%, TTT {$optBTtt}m), Opsi C (Rp 3.850.000, OTIF {$optCOtif}%, TTT {$optCTtt}m). Rekomendasi: Opsi {$recommendedKey}.";
        if ($settings['provider'] === 'gemini') {
            $url = "https://generativelanguage.googleapis.com/v1beta/models/" . rawurlencode($settings['model'] ?: 'gemini-3.1-flash-lite-preview') . ":generateContent?key=" . rawurlencode($settings['api_key']);
            $try = plbAiCurlPostJson($url, ['contents' => [['role' => 'user', 'parts' => [['text' => $llmPrompt]]]]], [], 10);
            if (!empty($try['ok'])) {
                $txt = trim((string)($try['json']['candidates'][0]['content']['parts'][0]['text'] ?? ''));
                if ($txt !== '') {
                    $summary = $txt;
                    $provUsed = 'gemini';
                    $modUsed  = $settings['model'] ?: 'gemini-3.1-flash-lite-preview';
                }
            }
        }
    }

    $chartData = [
        'labels'     => ['Opsi A (Hemat Biaya)', 'Opsi B (Balanced Hybrid)', 'Opsi C (Express 3PL)'],
        'cost_k_idr' => array_map(fn($s) => round($s['estimated_cost_idr'] / 1000), $scenarios),
        'otif_pct'   => array_map(fn($s) => $s['projected_otif_pct'], $scenarios),
        'ttt_min'    => array_map(fn($s) => $s['projected_ttt_min'], $scenarios),
        'sla_target' => $slaTarget
    ];

    $simPayload = [
        'sla_target_pct'        => $slaTarget,
        'demand_multiplier'     => $demandMult,
        'recommended_option'    => $recommendedKey,
        'scenarios'             => $scenarios,
        'chart_data'            => $chartData,
        'recommendation_summary'=> $summary
    ];

    $runCode = 'SIM-' . date('His') . '-' . random_int(100, 999);
    $latencyMs = (int)round((microtime(true) - $t0) * 1000);

    $ins = $db->prepare("INSERT INTO `ai_agent_runs`
        (`run_code`, `provider_used`, `model_used`, `execution_mode`, `trigger_type`, `container_no`, `user_prompt`,
         `sense_snapshot_json`, `reasoning_text`, `planned_tools_json`, `estimated_cost_idr`, `guardrail_limit_idr`,
         `status`, `hitl_reason`, `tool_results_json`, `simulation_scenarios_json`, `latency_ms`)
        VALUES
        (:rc, :pr, :md, :em, 'WHAT_IF_SIMULATION', :cn, :up, :sn, :rs, '[]', 0, :gl, 'SIMULATION_ONLY', NULL, '[]', :ss, :ms)");
    $ins->execute([
        ':rc' => $runCode,
        ':pr' => $provUsed,
        ':md' => $modUsed,
        ':em' => $execMode,
        ':cn' => ($resolvedCn !== 'BELUM_ADA_KONTAINER') ? $resolvedCn : null,
        ':up' => "[WHAT-IF SLA {$slaTarget}% / {$demandMult}x] {$scenarioPrompt}",
        ':sn' => json_encode($snapshot, JSON_UNESCAPED_UNICODE),
        ':rs' => $summary,
        ':gl' => (int)($settings['guardrail_max_cost_idr'] ?? 1000000),
        ':ss' => json_encode($simPayload, JSON_UNESCAPED_UNICODE),
        ':ms' => $latencyMs
    ]);

    logAuditDb($db, 'DIGITAL TWIN WHAT-IF', ($resolvedCn !== 'BELUM_ADA_KONTAINER') ? $resolvedCn : '-', 'INFO', 'WHAT_IF_SIMULATION_RUN', "Simulasi What-If Read-Only {$runCode} (SLA {$slaTarget}%, Rekomendasi Opsi {$recommendedKey}). 0 mutasi DB.");

    return [
        'success'                => true,
        'read_only'              => true,
        'run_code'               => $runCode,
        'sla_target_pct'         => $slaTarget,
        'demand_multiplier'      => $demandMult,
        'recommended_option'     => $recommendedKey,
        'scenarios'              => $scenarios,
        'chart_data'             => $chartData,
        'recommendation_summary' => $summary,
        'latency_ms'             => $latencyMs,
        'message'                => "Simulasi What-If Digital Twin ({$runCode}) selesai (Read-Only, 0 mutasi DB). Rekomendasi: Opsi {$recommendedKey}.",
        'data'                   => getInitialData($db)
    ];
}

function plbAiHandleExecuteScenario($db, $input) {
    plbAiEnsureTables($db);
    $t0 = microtime(true);
    $simCode = trim((string)($input['sim_run_code'] ?? $input['run_code'] ?? ''));
    $optKey  = strtoupper(trim((string)($input['option_key'] ?? 'B')));
    $st = $db->prepare("SELECT * FROM `ai_agent_runs` WHERE `run_code` = :rc LIMIT 1");
    $st->execute([':rc' => $simCode]);
    $simRow = $st->fetch();
    if (!$simRow || empty($simRow['simulation_scenarios_json'])) {
        return ['success' => false, 'message' => 'Data simulasi What-If tidak ditemukan.'];
    }
    $simData = json_decode((string)$simRow['simulation_scenarios_json'], true) ?: [];
    $chosen = null;
    foreach (($simData['scenarios'] ?? []) as $sc) {
        if (strtoupper((string)($sc['option_key'] ?? '')) === $optKey) { $chosen = $sc; break; }
    }
    if (!$chosen) {
        return ['success' => false, 'message' => "Opsi skenario [$optKey] tidak ditemukan pada simulasi [$simCode]."];
    }

    $settings = plbAiGetSettings($db, false);
    $plannedTools = $chosen['planned_tools'] ?? [];
    $resolvedCn = (string)($simRow['container_no'] ?? '');
    $guard = plbAiEvaluateGuardrails($plannedTools, $settings);
    $runCode = 'AIRUN-' . date('His') . '-' . random_int(100, 999);
    $beforeState = plbAiCaptureStateVector($db, $resolvedCn);
    $status = 'EXECUTED';
    $hitlReason = '';
    $toolResults = [];

    if ($guard['requires_hitl']) {
        $status = 'AWAITING_HITL';
        $hitlReason = implode(' ', $guard['reasons']);
        logAuditDb($db, 'DIGITAL TWIN GUARDRAIL', $resolvedCn ?: '-', 'WARNING', 'SCENARIO_HITL_ESCALATED', "[{$runCode}] Eksekusi {$chosen['label']} dari {$simCode} ditahan oleh Guardrail ({$hitlReason}).");
    } else {
        $toolResults = plbAiExecutePlannedTools($db, $plannedTools, $runCode, 'DIGITAL_TWIN_EXEC', $resolvedCn);
    }
    $afterState = plbAiCaptureStateVector($db, $resolvedCn);
    $beforeAfter = ['before' => $beforeState, 'after' => $afterState];
    $latencyMs = (int)round((microtime(true) - $t0) * 1000);

    $ins = $db->prepare("INSERT INTO `ai_agent_runs`
        (`run_code`, `provider_used`, `model_used`, `execution_mode`, `trigger_type`, `container_no`, `user_prompt`,
         `sense_snapshot_json`, `reasoning_text`, `planned_tools_json`, `estimated_cost_idr`, `guardrail_limit_idr`,
         `status`, `hitl_reason`, `tool_results_json`, `before_after_json`, `latency_ms`)
        VALUES
        (:rc, 'digital_twin_exec', :md, 'SCENARIO_PROMOTED', 'WHAT_IF_EXECUTE', :cn, :up, :sn, :rs, :pt, :ec, :gl, :st, :hr, :res, :ba, :ms)");
    $ins->execute([
        ':rc'  => $runCode,
        ':md'  => 'whatif-option-' . strtolower($optKey),
        ':cn'  => $resolvedCn ?: null,
        ':up'  => "Eksekusi Pilihan Manajer [{$chosen['label']}] dari {$simCode}",
        ':sn'  => $simRow['sense_snapshot_json'],
        ':rs'  => "Manajer menyetujui eksekusi {$chosen['label']} dari Digital Twin {$simCode}: {$chosen['tradeoff_note']}",
        ':pt'  => json_encode($plannedTools, JSON_UNESCAPED_UNICODE),
        ':ec'  => $guard['estimated_cost_idr'],
        ':gl'  => $guard['guardrail_limit_idr'],
        ':st'  => $status,
        ':hr'  => $hitlReason ?: null,
        ':res' => json_encode($toolResults, JSON_UNESCAPED_UNICODE),
        ':ba'  => json_encode($beforeAfter, JSON_UNESCAPED_UNICODE),
        ':ms'  => $latencyMs
    ]);

    return [
        'success'      => true,
        'run_code'     => $runCode,
        'status'       => $status,
        'option_key'   => $optKey,
        'before_after' => $beforeAfter,
        'tool_results' => $toolResults,
        'message'      => $status === 'AWAITING_HITL'
            ? "{$chosen['label']} dikirim ke antrean persetujuan HITL ({$runCode}) karena melampaui batas Guardrail."
            : "{$chosen['label']} berhasil dieksekusi ke database operasional & Live 3D ({$runCode})!",
        'data'         => getInitialData($db)
    ];
}
