<?php
/**
 * REST API Controller for PLB System (100% Integrated MySQL Backend)
 * Synchronizes Inbound Manifest, Outbound Exports, Yard Slots (WMS),
 * CEISA 4.0 Customs Decisions, IoT E-Seal Telemetry, and Immutable Audit Trail.
 */

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/database/seed.php';
require_once __DIR__ . '/ai_agent.php';

$db = getDB();

function getCarrierBrandColor($carrierOrContainer) {
    $u = strtoupper((string)$carrierOrContainer);
    if (strpos($u, 'MAERSK') !== false || strpos($u, 'MAEU') === 0 || strpos($u, 'MSKU') === 0) return '#0284c7';
    if (strpos($u, 'EVERGREEN') !== false || strpos($u, 'EVRU') === 0 || strpos($u, 'EGHU') === 0 || strpos($u, 'TGHU') === 0) return '#059669';
    if (strpos($u, 'MSC') !== false || strpos($u, 'MSCU') === 0) return '#ea580c';
    if (strpos($u, 'ONE') !== false || strpos($u, 'ONEU') === 0 || strpos($u, 'KLINE') === 0) return '#dc2626';
    if (strpos($u, 'CMA') !== false || strpos($u, 'CMAU') === 0) return '#2563eb';
    if (strpos($u, 'HAPAG') !== false || strpos($u, 'HLXU') === 0 || strpos($u, 'SUDU') === 0) return '#d97706';
    if (strpos($u, 'OOCL') !== false || strpos($u, 'OOLU') === 0) return '#0d9488';
    return '#0284c7';
}

function normalizeContainerEsealStatus($raw, $flowType = 'INBOUND') {
    $u = strtoupper(trim((string)$raw));
    if (strpos($u, 'TAMPER') !== false || strpos($u, 'BREACH') !== false) return 'TAMPERED';
    if (strpos($u, 'UNSEAL') !== false || strpos($u, 'MENUNGGU') !== false) return 'UNSEALED';
    if (strpos($u, 'UNLOCK') !== false || strpos($u, 'RELEASE') !== false) return 'UNLOCKED';
    if (strpos($u, 'LOCK') !== false || strpos($u, 'ACTIVE') !== false || strpos($u, 'SECURE') !== false) return 'LOCKED';
    return ($flowType === 'OUTBOUND') ? 'UNSEALED' : 'LOCKED';
}

function getPrecisionYardSlotDefinitions() {
    $defs = [];
    $bayZs = [1 => -14.00, 2 => -1.00, 3 => 12.00];
    $tierYs = [1 => 1.54, 2 => 4.24, 3 => 6.94];
    $lanes = [
        ['block' => 'A', 'rtg' => 'RTG-01', 'rtgX' => -47.00, 'lotStart' => 1,  'zone' => 'Blok A — Zona Inbound / Impor (RTG-01)'],
        ['block' => 'A', 'rtg' => 'RTG-02', 'rtgX' => -35.00, 'lotStart' => 7,  'zone' => 'Blok A — Zona Inbound / Impor (RTG-02)'],
        ['block' => 'B', 'rtg' => 'RTG-03', 'rtgX' => -23.00, 'lotStart' => 1,  'zone' => 'Blok B — Zona Karantina / Hold Bea Cukai (RTG-03)'],
        ['block' => 'C', 'rtg' => 'RTG-04', 'rtgX' =>  23.00, 'lotStart' => 1,  'zone' => 'Blok C — Zona Outbound / Ekspor (RTG-04)'],
        ['block' => 'C', 'rtg' => 'RTG-05', 'rtgX' =>  35.00, 'lotStart' => 7,  'zone' => 'Blok C — Zona Outbound / Ekspor (RTG-05)'],
        ['block' => 'C', 'rtg' => 'RTG-06', 'rtgX' =>  47.00, 'lotStart' => 13, 'zone' => 'Blok C — Zona Outbound / Ekspor (RTG-06)']
    ];

    foreach ($lanes as $lane) {
        $lotIdx = $lane['lotStart'];
        foreach ($bayZs as $bayNo => $bz) {
            foreach ([1 => 0.20, 2 => 3.10] as $rowNo => $xOff) {
                $lotCode = $lane['block'] . $lotIdx;
                $wx = round($lane['rtgX'] + $xOff, 2);
                foreach ($tierYs as $tierNo => $wy) {
                    $defs[] = [
                        'slot_code'  => $lotCode . '-' . $tierNo,
                        'block_name' => $lane['block'],
                        'rtg_code'   => $lane['rtg'],
                        'lot_code'   => $lotCode,
                        'bay_no'     => $bayNo,
                        'row_no'     => $rowNo,
                        'tier_no'    => $tierNo,
                        'world_x'    => $wx,
                        'world_y'    => $wy,
                        'world_z'    => $bz,
                        'zone_desc'  => $lane['zone']
                    ];
                }
                $lotIdx++;
            }
        }
    }
    return $defs;
}

function seedDefaultTmsTrucks($db, $resetExisting = false) {
    $defaults = [
        ['TRK-INT-01', 'YT-01 PLB',  'Ahmad Fauzi (HT-01)',     'INTERNAL_YARD', 'PT PLB Terminal Fleet',        2, 'POOL_DERMAGA'],
        ['TRK-INT-02', 'YT-02 PLB',  'Dedi Supriyadi (HT-02)',  'INTERNAL_YARD', 'PT PLB Terminal Fleet',        2, 'POOL_DERMAGA'],
        ['TRK-INT-03', 'YT-03 PLB',  'Slamet Widodo (HT-03)',   'INTERNAL_YARD', 'PT PLB Terminal Fleet',        2, 'POOL_YARD_A'],
        ['TRK-INT-04', 'YT-04 PLB',  'Rizal Pratama (HT-04)',   'INTERNAL_YARD', 'PT PLB Terminal Fleet',        2, 'POOL_YARD_C'],
        ['TRK-EXT-01', 'B 9102 KLF', 'Budi Santoso (DRV-101)',  'EXTERNAL_TMS',  'PT Nusantara Logistik Express',2, 'POOL_TMS_GATE'],
        ['TRK-EXT-02', 'B 9442 KJT', 'Surya Darma (DRV-102)',   'EXTERNAL_TMS',  'PT Samudera Trucking Mandiri', 2, 'POOL_TMS_GATE'],
        ['TRK-EXT-03', 'B 9661 EXP', 'Gunawan Saputra (DRV-103)','EXTERNAL_TMS', 'PT Ekspor Prima Trans',        2, 'POOL_TMS_GATE'],
        ['TRK-EXT-04', 'B 8820 UZT', 'Hendra Wijaya (DRV-104)', 'EXTERNAL_TMS',  'PT Jasa Angkutan Pelabuhan',   2, 'POOL_TMS_GATE']
    ];
    $stmt = $db->prepare("INSERT INTO `tms_trucks`
        (`truck_id`, `plate_no`, `driver_name`, `truck_category`, `company_name`, `max_teu`, `status`, `assigned_container_no`, `assigned_flow`, `target_lot_code`, `current_zone`, `total_trips`)
        VALUES (:id, :pl, :drv, :cat, :comp, :teu, 'AVAILABLE', NULL, NULL, NULL, :zn, 0)
        ON DUPLICATE KEY UPDATE
            `driver_name` = VALUES(`driver_name`),
            `truck_category` = VALUES(`truck_category`),
            `company_name` = VALUES(`company_name`)");
    foreach ($defaults as $d) {
        $stmt->execute([
            ':id'   => $d[0],
            ':pl'   => $d[1],
            ':drv'  => $d[2],
            ':cat'  => $d[3],
            ':comp' => $d[4],
            ':teu'  => $d[5],
            ':zn'   => $d[6]
        ]);
    }
    if ($resetExisting) {
        $db->exec("UPDATE `tms_trucks` SET `status` = 'AVAILABLE', `assigned_container_no` = NULL, `assigned_flow` = NULL, `target_lot_code` = NULL, `current_zone` = IF(`truck_category`='INTERNAL_YARD', 'POOL_DERMAGA', 'POOL_TMS_GATE'), `total_trips` = 0, `last_dispatched_at` = NULL");
    }
}

function ensureColumnExists($db, $table, $column, $definitionSql) {
    $chk = $db->query("SHOW COLUMNS FROM `$table` LIKE " . $db->quote($column))->fetch();
    if (!$chk) {
        $db->exec("ALTER TABLE `$table` ADD COLUMN `$column` $definitionSql");
    }
}

function ensureExtendedTables($db) {
    static $done = false;
    if ($done) return;
    $done = true;
    try {
        $check = $db->query("SHOW TABLES LIKE 'inbound_manifest'")->fetch();
        if (!$check) {
            runSeed();
        }

        // 1. Ensure new WMS/TMS core tables exist
        $db->exec("CREATE TABLE IF NOT EXISTS `containers` (
            `container_no` VARCHAR(30) NOT NULL PRIMARY KEY,
            `flow_type` ENUM('INBOUND','OUTBOUND') NOT NULL DEFAULT 'INBOUND',
            `size_teu` ENUM('20FT','40FT') NOT NULL DEFAULT '40FT',
            `carrier_line` VARCHAR(50) NOT NULL DEFAULT 'MAERSK',
            `brand_color` VARCHAR(16) NOT NULL DEFAULT '#0284c7',
            `owner_company` VARCHAR(150) NOT NULL,
            `commodity` VARCHAR(150) NOT NULL,
            `gross_weight_kg` INT NOT NULL DEFAULT 18000,
            `eseal_id` VARCHAR(50) NOT NULL,
            `eseal_status` VARCHAR(30) NOT NULL DEFAULT 'LOCKED',
            `customs_status` VARCHAR(30) NOT NULL DEFAULT 'PENDING',
            `location_state` VARCHAR(30) NOT NULL DEFAULT 'REGISTERED',
            `yard_slot_code` VARCHAR(15) NULL,
            `assigned_truck_id` VARCHAR(20) NULL,
            `internal_truck_id` VARCHAR(20) NULL,
            `current_stage` INT NOT NULL DEFAULT 0,
            `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

        $db->exec("CREATE TABLE IF NOT EXISTS `tms_trucks` (
            `truck_id` VARCHAR(20) NOT NULL PRIMARY KEY,
            `plate_no` VARCHAR(20) NOT NULL UNIQUE,
            `driver_name` VARCHAR(100) NOT NULL,
            `truck_category` ENUM('INTERNAL_YARD','EXTERNAL_TMS') NOT NULL DEFAULT 'EXTERNAL_TMS',
            `company_name` VARCHAR(100) NOT NULL DEFAULT 'PT PLB Terminal Fleet',
            `max_teu` TINYINT NOT NULL DEFAULT 2,
            `status` ENUM('AVAILABLE','ASSIGNED','ON_TRIP','MAINTENANCE') NOT NULL DEFAULT 'AVAILABLE',
            `assigned_container_no` VARCHAR(30) NULL,
            `assigned_flow` VARCHAR(15) NULL,
            `target_lot_code` VARCHAR(15) NULL,
            `current_zone` VARCHAR(60) NOT NULL DEFAULT 'POOL_TMS',
            `total_trips` INT NOT NULL DEFAULT 0,
            `last_dispatched_at` DATETIME NULL,
            `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

        $db->exec("CREATE TABLE IF NOT EXISTS `truck_dispatch_orders` (
            `id` INT AUTO_INCREMENT PRIMARY KEY,
            `order_code` VARCHAR(30) NOT NULL,
            `truck_id` VARCHAR(20) NOT NULL,
            `container_no` VARCHAR(30) NOT NULL,
            `flow_type` VARCHAR(15) NOT NULL,
            `truck_category` VARCHAR(20) NOT NULL,
            `pickup_point` VARCHAR(60) NOT NULL,
            `dropoff_point` VARCHAR(60) NOT NULL,
            `order_status` VARCHAR(20) NOT NULL DEFAULT 'DISPATCHED',
            `payload_json` LONGTEXT NULL,
            `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            `completed_at` DATETIME NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

        // 2. Non-destructive column upgrades on existing tables
        ensureColumnExists($db, 'inbound_manifest', 'size_teu', "VARCHAR(10) NOT NULL DEFAULT '40FT'");
        ensureColumnExists($db, 'inbound_manifest', 'tms_truck_id', "VARCHAR(20) NULL");
        ensureColumnExists($db, 'inbound_manifest', 'internal_truck_id', "VARCHAR(20) NULL");

        ensureColumnExists($db, 'outbound_exports', 'size_teu', "VARCHAR(10) NOT NULL DEFAULT '40FT'");
        ensureColumnExists($db, 'outbound_exports', 'tms_truck_id', "VARCHAR(20) NULL");
        ensureColumnExists($db, 'outbound_exports', 'internal_truck_id', "VARCHAR(20) NULL");

        $db->exec("ALTER TABLE `yard_slots` MODIFY COLUMN `slot_code` VARCHAR(15) NOT NULL");
        ensureColumnExists($db, 'yard_slots', 'rtg_code', "VARCHAR(10) NOT NULL DEFAULT 'RTG-01'");
        ensureColumnExists($db, 'yard_slots', 'lot_code', "VARCHAR(10) NOT NULL DEFAULT 'A1'");
        ensureColumnExists($db, 'yard_slots', 'bay_no', "TINYINT NOT NULL DEFAULT 1");
        ensureColumnExists($db, 'yard_slots', 'row_no', "TINYINT NOT NULL DEFAULT 1");
        ensureColumnExists($db, 'yard_slots', 'tier_no', "TINYINT NOT NULL DEFAULT 1");
        ensureColumnExists($db, 'yard_slots', 'world_x', "DECIMAL(6,2) NOT NULL DEFAULT 0.00");
        ensureColumnExists($db, 'yard_slots', 'world_y', "DECIMAL(6,2) NOT NULL DEFAULT 1.54");
        ensureColumnExists($db, 'yard_slots', 'world_z', "DECIMAL(6,2) NOT NULL DEFAULT 0.00");
        ensureColumnExists($db, 'yard_slots', 'flow_type', "VARCHAR(15) NULL");
        ensureColumnExists($db, 'yard_slots', 'stacked_at', "DATETIME NULL");

        // 3. Upgrade yard_slots to exact 108 precision slots if legacy A-01 slots exist or count != 108
        $hasPrecision = (int)$db->query("SELECT COUNT(*) FROM `yard_slots` WHERE `slot_code` IN ('A1-1','B1-1','C1-1','C18-3')")->fetchColumn();
        $totalSlotCount = (int)$db->query("SELECT COUNT(*) FROM `yard_slots`")->fetchColumn();
        if ($hasPrecision < 4 || $totalSlotCount !== 108) {
            // Migrate legacy slots cleanly to empty 108 precision grid
            $db->exec("DELETE FROM `yard_slots`");
            $insSlot = $db->prepare("INSERT INTO `yard_slots`
                (`slot_code`, `block_name`, `rtg_code`, `lot_code`, `bay_no`, `row_no`, `tier_no`, `world_x`, `world_y`, `world_z`, `zone_desc`, `container_no`, `flow_type`, `slot_status`)
                VALUES (:sc, :blk, :rtg, :lot, :bay, :row, :tier, :wx, :wy, :wz, :zd, NULL, NULL, 'EMPTY')");
            foreach (getPrecisionYardSlotDefinitions() as $def) {
                $insSlot->execute([
                    ':sc'   => $def['slot_code'],
                    ':blk'  => $def['block_name'],
                    ':rtg'  => $def['rtg_code'],
                    ':lot'  => $def['lot_code'],
                    ':bay'  => $def['bay_no'],
                    ':row'  => $def['row_no'],
                    ':tier' => $def['tier_no'],
                    ':wx'   => $def['world_x'],
                    ':wy'   => $def['world_y'],
                    ':wz'   => $def['world_z'],
                    ':zd'   => $def['zone_desc']
                ]);
            }
            // Clear any legacy A-01/B-01/C-01 string refs on existing manifests if present
            $db->exec("UPDATE `inbound_manifest` SET `yard_slot` = '-' WHERE `yard_slot` REGEXP '^[ABC]-[0-9]+$'");
            $db->exec("UPDATE `outbound_exports` SET `yard_slot` = '-' WHERE `yard_slot` REGEXP '^[ABC]-[0-9]+$'");
        }

        $db->exec("CREATE TABLE IF NOT EXISTS `vessel_slots` (
            `slot_code` VARCHAR(15) NOT NULL PRIMARY KEY,
            `bay_no` TINYINT NOT NULL DEFAULT 1,
            `row_no` TINYINT NOT NULL DEFAULT 1,
            `sts_code` VARCHAR(10) NOT NULL DEFAULT 'STS-02',
            `zone_label` VARCHAR(50) NOT NULL DEFAULT 'Bay 1 • Slot 1',
            `world_x` DECIMAL(6,2) NOT NULL DEFAULT 19.20,
            `world_y` DECIMAL(6,2) NOT NULL DEFAULT 7.70,
            `world_z` DECIMAL(6,2) NOT NULL DEFAULT -67.40,
            `local_z_sts` DECIMAL(6,2) NOT NULL DEFAULT -31.90,
            `container_no` VARCHAR(30) NULL,
            `slot_status` VARCHAR(20) NOT NULL DEFAULT 'EMPTY',
            `loaded_at` DATETIME NULL,
            `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

        // Ensure 8 precision vessel slots exist (BAY1-S1..BAY2-S4)
        $vsCount = (int)$db->query("SELECT COUNT(*) FROM `vessel_slots`")->fetchColumn();
        if ($vsCount !== 8) {
            $db->exec("DELETE FROM `vessel_slots`");
            $vsDefs = [
                ['BAY1-S1', 1, 1, 'STS-02', 'Bay 1 • Fore Port (Baris 1)',      19.20, 7.70, -67.40, -31.90],
                ['BAY1-S2', 1, 2, 'STS-02', 'Bay 1 • Fore Center (Baris 2)',    19.20, 7.70, -63.80, -28.30],
                ['BAY1-S3', 1, 3, 'STS-02', 'Bay 1 • Fore Stbd (Baris 3)',      19.20, 7.70, -60.20, -24.70],
                ['BAY1-S4', 1, 4, 'STS-02', 'Bay 1 • Fore Outer (Baris 4)',     19.20, 7.70, -56.60, -21.10],
                ['BAY2-S1', 2, 1, 'STS-02', 'Bay 2 • Midship Port (Baris 1)',   32.00, 7.70, -67.40, -31.90],
                ['BAY2-S2', 2, 2, 'STS-02', 'Bay 2 • Midship Center (Baris 2)', 32.00, 7.70, -63.80, -28.30],
                ['BAY2-S3', 2, 3, 'STS-02', 'Bay 2 • Midship Stbd (Baris 3)',   32.00, 7.70, -60.20, -24.70],
                ['BAY2-S4', 2, 4, 'STS-02', 'Bay 2 • Midship Outer (Baris 4)',  32.00, 7.70, -56.60, -21.10]
            ];
            $insVs = $db->prepare("INSERT INTO `vessel_slots` (`slot_code`, `bay_no`, `row_no`, `sts_code`, `zone_label`, `world_x`, `world_y`, `world_z`, `local_z_sts`, `container_no`, `slot_status`)
                VALUES (:sc, :b, :r, :sts, :zl, :wx, :wy, :wz, :lz, NULL, 'EMPTY')");
            foreach ($vsDefs as $v) {
                $insVs->execute([':sc'=>$v[0], ':b'=>$v[1], ':r'=>$v[2], ':sts'=>$v[3], ':zl'=>$v[4], ':wx'=>$v[5], ':wy'=>$v[6], ':wz'=>$v[7], ':lz'=>$v[8]]);
            }
        }

        // 4. Ensure ERP Billing, Inter-System Event Bus, & System Settings tables exist
        $db->exec("CREATE TABLE IF NOT EXISTS `erp_billing` (
            `invoice_no` VARCHAR(30) NOT NULL PRIMARY KEY,
            `container_no` VARCHAR(30) NOT NULL UNIQUE,
            `flow_type` ENUM('INBOUND','OUTBOUND') NOT NULL DEFAULT 'INBOUND',
            `company_name` VARCHAR(150) NOT NULL,
            `thc_handling_idr` BIGINT NOT NULL DEFAULT 1850000,
            `yard_storage_idr` BIGINT NOT NULL DEFAULT 0,
            `quarantine_surcharge_idr` BIGINT NOT NULL DEFAULT 0,
            `tms_trucking_idr` BIGINT NOT NULL DEFAULT 0,
            `customs_pnbp_idr` BIGINT NOT NULL DEFAULT 500000,
            `deferred_tax_idr` BIGINT NOT NULL DEFAULT 0,
            `total_idr` BIGINT NOT NULL DEFAULT 2350000,
            `payment_status` ENUM('UNPAID','PAID') NOT NULL DEFAULT 'UNPAID',
            `ceisa_submission_status` VARCHAR(30) NOT NULL DEFAULT 'NOT_SENT',
            `ceisa_submitted_at` DATETIME NULL,
            `paid_at` DATETIME NULL,
            `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

        $db->exec("CREATE TABLE IF NOT EXISTS `inter_system_logs` (
            `id` INT AUTO_INCREMENT PRIMARY KEY,
            `event_time` VARCHAR(20) NOT NULL,
            `source_system` ENUM('WMS','WCS','TMS','ERP','CEISA') NOT NULL,
            `target_system` ENUM('WMS','WCS','TMS','ERP','CEISA') NOT NULL,
            `event_type` VARCHAR(80) NOT NULL,
            `container_no` VARCHAR(30) NULL,
            `summary` VARCHAR(255) NOT NULL,
            `http_status` INT NOT NULL DEFAULT 200,
            `payload_json` LONGTEXT NULL,
            `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

        // Ensure existing inter_system_logs ENUM includes WCS (idempotent upgrade)
        try {
            $colCheck = $db->query("SHOW COLUMNS FROM `inter_system_logs` LIKE 'source_system'")->fetch();
            if ($colCheck && stripos((string)($colCheck['Type'] ?? ''), 'WCS') === false) {
                $db->exec("ALTER TABLE `inter_system_logs`
                    MODIFY COLUMN `source_system` ENUM('WMS','WCS','TMS','ERP','CEISA') NOT NULL,
                    MODIFY COLUMN `target_system` ENUM('WMS','WCS','TMS','ERP','CEISA') NOT NULL");
            }
        } catch (Exception $e) {}

        // WCS (Warehouse Control System) -> Physical MHE PLC Commands Table
        $db->exec("CREATE TABLE IF NOT EXISTS `wcs_mhe_commands` (
            `id` INT AUTO_INCREMENT PRIMARY KEY,
            `command_code` VARCHAR(44) NOT NULL UNIQUE,
            `container_no` VARCHAR(40) NOT NULL,
            `source_system` VARCHAR(20) NOT NULL DEFAULT 'WMS',
            `mhe_type` ENUM('STS_CRANE','RTG_CRANE','UHF_RFID_PORTAL','WEIGHBRIDGE_LC','ESEAL_ACTUATOR') NOT NULL,
            `mhe_unit_id` VARCHAR(32) NOT NULL,
            `command_type` VARCHAR(40) NOT NULL,
            `slot_code` VARCHAR(24) DEFAULT NULL,
            `target_coords_json` TEXT DEFAULT NULL,
            `protocol` VARCHAR(24) NOT NULL DEFAULT 'OPC-UA',
            `status` ENUM('QUEUED','EXECUTING','ACK_DONE','FAULT') NOT NULL DEFAULT 'ACK_DONE',
            `latency_ms` INT NOT NULL DEFAULT 18,
            `ack_payload_json` TEXT DEFAULT NULL,
            `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            INDEX `idx_wcs_container` (`container_no`),
            INDEX `idx_wcs_mhe` (`mhe_type`, `mhe_unit_id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

        // Quantitative Logistics Forecast Series (Actual vs Forecast TEU for MAE / MAPE & Cycle Time Efficiency)
        $db->exec("CREATE TABLE IF NOT EXISTS `plb_forecast_metrics` (
            `id` INT AUTO_INCREMENT PRIMARY KEY,
            `period_label` VARCHAR(24) NOT NULL UNIQUE,
            `forecast_teu` DECIMAL(8,2) NOT NULL,
            `actual_teu` DECIMAL(8,2) NOT NULL,
            `manual_cycle_hours` DECIMAL(6,2) NOT NULL DEFAULT 72.00,
            `digital_cycle_hours` DECIMAL(6,2) NOT NULL DEFAULT 18.50,
            `notes` VARCHAR(160) DEFAULT NULL,
            `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

        $fcCount = (int)$db->query("SELECT COUNT(*) FROM `plb_forecast_metrics`")->fetchColumn();
        if ($fcCount === 0) {
            $seedSeries = [
                ['H-13 (01 Okt)', 24.00, 25.00, 72.00, 19.20, 'Baseline Priok-Marunda'],
                ['H-12 (02 Okt)', 26.00, 24.00, 72.00, 18.80, 'Arus Impor Reguler'],
                ['H-11 (03 Okt)', 28.00, 30.00, 72.00, 19.50, 'Sandar MV Meratus'],
                ['H-10 (04 Okt)', 22.00, 21.00, 72.00, 17.60, 'Weekend Slot Clearing'],
                ['H-09 (05 Okt)', 25.00, 27.00, 72.00, 18.40, 'Stuffing Ekspor Blok C'],
                ['H-08 (06 Okt)', 30.00, 29.00, 72.00, 18.10, 'Puncak BC 2.3 Manufaktur'],
                ['H-07 (07 Okt)', 32.00, 34.00, 72.00, 19.80, 'Kargo Cold-Chain & Farmasi'],
                ['H-06 (08 Okt)', 29.00, 28.00, 72.00, 18.00, 'Jalur Hijau 92%'],
                ['H-05 (09 Okt)', 27.00, 26.00, 72.00, 17.90, 'Stabilitas RTG Blok A/C'],
                ['H-04 (10 Okt)', 31.00, 33.00, 72.00, 19.10, 'Ekspor Semikonduktor'],
                ['H-03 (11 Okt)', 34.00, 32.00, 72.00, 18.60, 'Peak Feeder Vessel'],
                ['H-02 (12 Okt)', 28.00, 30.00, 72.00, 18.20, 'Reslotting RTG Optimal'],
                ['H-01 (13 Okt)', 30.00, 29.00, 72.00, 17.80, 'Pre-Clearance CEISA H2H'],
                ['H-00 (14 Okt)', 33.00, 35.00, 72.00, 18.30, 'Operasi Live PLB·TOS']
            ];
            $insFc = $db->prepare("INSERT IGNORE INTO `plb_forecast_metrics` (`period_label`, `forecast_teu`, `actual_teu`, `manual_cycle_hours`, `digital_cycle_hours`, `notes`) VALUES (:p, :f, :a, :m, :d, :n)");
            foreach ($seedSeries as $s) {
                $insFc->execute([':p' => $s[0], ':f' => $s[1], ':a' => $s[2], ':m' => $s[3], ':d' => $s[4], ':n' => $s[5]]);
            }
        }

        $db->exec("CREATE TABLE IF NOT EXISTS `system_settings` (
            `setting_key` VARCHAR(50) NOT NULL PRIMARY KEY,
            `setting_value` VARCHAR(100) NOT NULL,
            `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

        $db->exec("INSERT IGNORE INTO `system_settings` (`setting_key`, `setting_value`) VALUES ('require_erp_payment', '0')");
        $db->exec("INSERT IGNORE INTO `system_settings` (`setting_key`, `setting_value`) VALUES ('network_sim_mode', 'NORMAL')");
        $db->exec("INSERT IGNORE INTO `system_settings` (`setting_key`, `setting_value`) VALUES ('yard_opname_freeze', '0')");

        $db->exec("CREATE TABLE IF NOT EXISTS `integration_dlq` (
            `id` INT AUTO_INCREMENT PRIMARY KEY,
            `dlq_code` VARCHAR(36) NOT NULL UNIQUE,
            `channel` VARCHAR(40) NOT NULL DEFAULT 'WMS_TO_TMS',
            `action_name` VARCHAR(60) NOT NULL DEFAULT '',
            `source_system` VARCHAR(20) NOT NULL DEFAULT 'WMS',
            `target_system` VARCHAR(20) NOT NULL DEFAULT 'TMS',
            `container_no` VARCHAR(40) NOT NULL DEFAULT '-',
            `error_code` VARCHAR(64) NOT NULL,
            `http_status` INT NOT NULL DEFAULT 500,
            `status` ENUM('QUARANTINED','BUFFERED','RESOLVED','DISCARDED') NOT NULL DEFAULT 'QUARANTINED',
            `retry_count` INT NOT NULL DEFAULT 0,
            `payload_json` LONGTEXT NULL,
            `error_message` TEXT NULL,
            `resolution_note` TEXT NULL,
            `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            `resolved_at` TIMESTAMP NULL DEFAULT NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

        $db->exec("CREATE TABLE IF NOT EXISTS `api_used_nonces` (
            `nonce` VARCHAR(80) NOT NULL PRIMARY KEY,
            `action_name` VARCHAR(60) NOT NULL DEFAULT '',
            `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

        // 5. Ensure 8 default TMS trucks exist
        $truckCount = (int)$db->query("SELECT COUNT(*) FROM `tms_trucks`")->fetchColumn();
        if ($truckCount === 0) {
            seedDefaultTmsTrucks($db, false);
        }

        // 6. Ensure Autonomous AI Agent tables & default settings exist
        if (function_exists('plbAiEnsureTables')) {
            plbAiEnsureTables($db);
        }
    } catch (Exception $e) {
        // Ignore non-fatal schema check errors
    }
}

function getSystemSetting($db, $key, $default = '0') {
    try {
        $st = $db->prepare("SELECT `setting_value` FROM `system_settings` WHERE `setting_key` = :k LIMIT 1");
        $st->execute([':k' => $key]);
        $val = $st->fetchColumn();
        return ($val !== false && $val !== null) ? (string)$val : (string)$default;
    } catch (Exception $e) {
        return (string)$default;
    }
}

function logInterSystemEvent($db, $sourceSystem, $targetSystem, $eventType, $containerNo, $summary, $payload = null, $httpStatus = 200) {
    $valid = ['WMS', 'WCS', 'TMS', 'ERP', 'CEISA'];
    $src = in_array(strtoupper((string)$sourceSystem), $valid, true) ? strtoupper((string)$sourceSystem) : 'ERP';
    $dst = in_array(strtoupper((string)$targetSystem), $valid, true) ? strtoupper((string)$targetSystem) : 'WMS';
    try {
        $stmt = $db->prepare("INSERT INTO `inter_system_logs`
            (`event_time`, `source_system`, `target_system`, `event_type`, `container_no`, `summary`, `http_status`, `payload_json`)
            VALUES (:t, :src, :dst, :et, :cn, :sum, :hs, :pj)");
        $stmt->execute([
            ':t'   => date('H:i:s'),
            ':src' => $src,
            ':dst' => $dst,
            ':et'  => (string)$eventType,
            ':cn'  => $containerNo ?: '-',
            ':sum' => substr((string)$summary, 0, 250),
            ':hs'  => (int)$httpStatus,
            ':pj'  => ($payload !== null) ? json_encode($payload) : null
        ]);
    } catch (Exception $e) {
        // Non-fatal
    }
}

/**
 * WCS (Warehouse Control System) -> Physical MHE PLC Command Emitter
 * Translates logical WMS/CEISA directives into deterministic hardware instructions
 * (OPC-UA / Modbus-TCP / MQTT-TLS) with exact 3D world coordinates and ACK latency.
 */
function emitWcsMheCommand($db, $containerNo, $mheType, $mheUnitId, $commandType, $slotCode = null, $coords = null, $protocol = 'OPC-UA', $sourceSystem = 'WMS', $extraAck = []) {
    $validTypes = ['STS_CRANE', 'RTG_CRANE', 'UHF_RFID_PORTAL', 'WEIGHBRIDGE_LC', 'ESEAL_ACTUATOR'];
    $type = in_array($mheType, $validTypes, true) ? $mheType : 'RTG_CRANE';
    $cn = strtoupper(trim((string)$containerNo)) ?: '-';
    $slot = $slotCode ? strtoupper(trim((string)$slotCode)) : null;

    // Resolve exact 3D coordinates & RTG unit ID from yard_slots when slot is provided
    if ($slot && $type === 'RTG_CRANE') {
        try {
            $ys = $db->prepare("SELECT `block_code`, `col_no`, `bay_no`, `tier_no`, `world_x`, `world_y`, `world_z` FROM `yard_slots` WHERE `slot_code` = :sc LIMIT 1");
            $ys->execute([':sc' => $slot]);
            $sRow = $ys->fetch();
            if ($sRow) {
                if ($coords === null) {
                    $coords = [
                        'x'     => round((float)$sRow['world_x'], 2),
                        'y'     => round((float)$sRow['world_y'], 2),
                        'z'     => round((float)$sRow['world_z'], 2),
                        'block' => $sRow['block_code'],
                        'col'   => (int)$sRow['col_no'],
                        'bay'   => (int)$sRow['bay_no'],
                        'tier'  => (int)$sRow['tier_no']
                    ];
                }
                if (!$mheUnitId || strtoupper((string)$mheUnitId) === 'AUTO') {
                    $blk = strtoupper((string)$sRow['block_code']);
                    $col = (int)$sRow['col_no'];
                    if ($blk === 'A') $mheUnitId = ($col <= 3) ? 'RTG-01' : 'RTG-02';
                    elseif ($blk === 'B') $mheUnitId = ($col <= 3) ? 'RTG-03' : 'RTG-04';
                    else $mheUnitId = ($col <= 3) ? 'RTG-05' : 'RTG-06';
                }
            }
        } catch (Exception $e) {}
    }

    if (!$mheUnitId || strtoupper((string)$mheUnitId) === 'AUTO') {
        $fallbackUnits = [
            'STS_CRANE'       => 'STS-01',
            'RTG_CRANE'       => 'RTG-01',
            'UHF_RFID_PORTAL' => 'RFID-GATE-IN-01',
            'WEIGHBRIDGE_LC'  => 'WB-GATE-01',
            'ESEAL_ACTUATOR'  => 'ESL-GW-01'
        ];
        $mheUnitId = $fallbackUnits[$type] ?? 'RTG-01';
    }

    if ($coords === null) {
        $defaultCoords = [
            'STS_CRANE'       => ($mheUnitId === 'STS-02') ? ['x' => 38.0, 'y' => 14.5, 'z' => -52.0, 'zone' => 'DERMAGA_STS02'] : ['x' => -38.0, 'y' => 14.5, 'z' => -52.0, 'zone' => 'DERMAGA_STS01'],
            'UHF_RFID_PORTAL' => ['x' => -52.0, 'y' => 4.2, 'z' => 18.0, 'zone' => 'GATE_IN_PORTAL'],
            'WEIGHBRIDGE_LC'  => ['x' => -48.0, 'y' => 0.3, 'z' => 18.0, 'zone' => 'WEIGHBRIDGE_60T'],
            'ESEAL_ACTUATOR'  => ['x' => 0.0, 'y' => 2.6, 'z' => 0.0, 'zone' => 'YARD_CUSTOMS_AUTH'],
            'RTG_CRANE'       => ['x' => -18.0, 'y' => 6.0, 'z' => -8.0, 'zone' => 'YARD_BLOCK']
        ];
        $coords = $defaultCoords[$type] ?? ['x' => 0, 'y' => 0, 'z' => 0];
    }

    $latency = ($protocol === 'Modbus-TCP') ? rand(8, 16) : (($protocol === 'MQTT-TLS') ? rand(14, 29) : rand(11, 24));
    $cmdCode = 'WCS-' . date('His') . '-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 6));
    $ackPayload = array_merge([
        'command_code'   => $cmdCode,
        'protocol'       => $protocol,
        'mhe_unit_id'    => $mheUnitId,
        'command_type'   => $commandType,
        'container_no'   => $cn,
        'slot_code'      => $slot,
        'target_coords'  => $coords,
        'plc_ack'        => 'ACK_OK',
        'latency_ms'     => $latency,
        'timestamp_iso'  => date('c')
    ], is_array($extraAck) ? $extraAck : []);

    try {
        $stmt = $db->prepare("INSERT INTO `wcs_mhe_commands`
            (`command_code`, `container_no`, `source_system`, `mhe_type`, `mhe_unit_id`, `command_type`, `slot_code`, `target_coords_json`, `protocol`, `status`, `latency_ms`, `ack_payload_json`)
            VALUES (:cc, :cn, :src, :mt, :mu, :ct, :sc, :tc, :pr, 'ACK_DONE', :lat, :ack)");
        $stmt->execute([
            ':cc'  => $cmdCode,
            ':cn'  => $cn,
            ':src' => strtoupper((string)$sourceSystem),
            ':mt'  => $type,
            ':mu'  => $mheUnitId,
            ':ct'  => $commandType,
            ':sc'  => $slot,
            ':tc'  => json_encode($coords),
            ':pr'  => $protocol,
            ':lat' => $latency,
            ':ack' => json_encode($ackPayload)
        ]);

        logInterSystemEvent(
            $db,
            ($sourceSystem === 'CEISA' ? 'ERP' : 'WMS'),
            'WCS',
            'WCS_' . strtoupper($commandType),
            $cn,
            "WCS mengirim instruksi {$commandType} ({$protocol}) ke {$mheUnitId}" . ($slot ? " @ Lot {$slot}" : "") . " — ACK_DONE ({$latency}ms).",
            $ackPayload,
            200
        );
    } catch (Exception $e) {
        // Non-fatal
    }
    return $ackPayload;
}

/**
 * Quantitative Logistics Metrics (MAE, MAPE, Cycle Time Efficiency) & Financial CAPEX/OPEX/ROI Model
 */
function computePlbQuantitativeAnalytics($db, $inboundRows, $outboundRows, $avgDwellHrs, $avgTttMinutes, $erpTotalDeferredTax) {
    $seriesRows = [];
    try {
        $seriesRows = $db->query("SELECT * FROM `plb_forecast_metrics` ORDER BY `id` ASC")->fetchAll();
    } catch (Exception $e) {
        $seriesRows = [];
    }

    $series = [];
    $sumAbsErr = 0.0;
    $sumApePct = 0.0;
    $sumManualHrs = 0.0;
    $sumDigitalHrs = 0.0;
    $n = 0;

    foreach ($seriesRows as $r) {
        $fc = (float)$r['forecast_teu'];
        $ac = (float)$r['actual_teu'];
        $absErr = abs($ac - $fc);
        $apePct = ($ac > 0) ? ($absErr / $ac) * 100.0 : 0.0;
        $sumAbsErr += $absErr;
        $sumApePct += $apePct;
        $sumManualHrs += (float)($r['manual_cycle_hours'] ?? 72.0);
        $sumDigitalHrs += (float)($r['digital_cycle_hours'] ?? 18.5);
        $n++;
        $series[] = [
            'id'                  => (int)$r['id'],
            'period_label'        => $r['period_label'],
            'forecast_teu'        => round($fc, 2),
            'actual_teu'          => round($ac, 2),
            'abs_error'           => round($absErr, 2),
            'ape_pct'             => round($apePct, 2),
            'manual_cycle_hours'  => round((float)($r['manual_cycle_hours'] ?? 72.0), 1),
            'digital_cycle_hours' => round((float)($r['digital_cycle_hours'] ?? 18.5), 1),
            'notes'               => $r['notes'] ?? ''
        ];
    }

    $maeTeu  = ($n > 0) ? round($sumAbsErr / $n, 2) : 0.0;
    $mapePct = ($n > 0) ? round($sumApePct / $n, 2) : 0.0;
    $forecastAccuracyPct = round(max(0.0, 100.0 - $mapePct), 2);
    $mapeGrade = ($mapePct <= 10.0) ? 'SANGAT AKURAT (<10%)' : (($mapePct <= 20.0) ? 'AKURAT (10-20%)' : 'PERLU KALIBRASI (>20%)');

    $manualCycleHrs  = ($n > 0) ? round($sumManualHrs / $n, 1) : 72.0;
    $baselineDigHrs  = ($n > 0) ? round($sumDigitalHrs / $n, 1) : 18.5;
    $digitalCycleHrs = ($avgDwellHrs > 0.1) ? round(min($baselineDigHrs, $avgDwellHrs + 14.0), 1) : $baselineDigHrs;
    $cycleSavingPct  = ($manualCycleHrs > 0) ? round((($manualCycleHrs - $digitalCycleHrs) / $manualCycleHrs) * 100.0, 1) : 0.0;

    $manualTttMin   = 95.0;
    $digitalTttMin  = ($avgTttMinutes > 0.1) ? round($avgTttMinutes, 1) : 22.0;
    $tttSavingPct   = round((($manualTttMin - $digitalTttMin) / $manualTttMin) * 100.0, 1);

    // Hardware & Systems CAPEX (Aligned with Hardware & Infrastructure Specialist Riyu Abadi Samudra)
    $capexItems = [
        ['item' => '20x IoT Electronic Seal (E-Seal JT701 GPS/4G/Anti-Tamper)', 'category' => 'IoT Security', 'qty' => '20 Unit', 'unit_cost_idr' => 4500000, 'total_idr' => 90000000],
        ['item' => '2x UHF RFID Gate Portal + OCR Container Reader', 'category' => 'Gate Sensor', 'qty' => '2 Portal', 'unit_cost_idr' => 70000000, 'total_idr' => 140000000],
        ['item' => '1x Digital Weighbridge Load Cell 60T + Modbus-TCP Gateway', 'category' => 'Gate Sensor', 'qty' => '1 Paket', 'unit_cost_idr' => 125000000, 'total_idr' => 125000000],
        ['item' => 'On-Premise Redundant Server, Edge BCP Buffer & H2H CEISA 4.0', 'category' => 'Infra & Integrasi', 'qty' => '1 Cluster', 'unit_cost_idr' => 130000000, 'total_idr' => 130000000]
    ];
    $totalCapexIdr = 485000000;

    $opexItems = [
        ['item' => 'Konektivitas SIM M2M IoT (20 E-Seal & Gate Telemetry)', 'monthly_idr' => 4500000],
        ['item' => 'Cloud Backup, DR Replication & Monitoring Server', 'monthly_idr' => 8000000],
        ['item' => 'Pemeliharaan Sensor RFID/OCR & Kalibrasi Weighbridge', 'monthly_idr' => 12000000]
    ];
    $monthlyOpexIdr = 24500000;

    $savingsItems = [
        ['item' => 'Eliminasi Double-Entry Admin (Zero Re-entry, 4 Staf -> Otomatis)', 'monthly_idr' => 28000000],
        ['item' => 'Penghematan Demurrage & Detention (-45% Dwelling Time)', 'monthly_idr' => 42000000],
        ['item' => 'Reduksi Selisih/Klaim Kargo (E-Seal JT701 + Opname Freeze)', 'monthly_idr' => 16000000]
    ];
    $grossMonthlySavingsIdr = 86000000;
    $netMonthlyBenefitIdr   = $grossMonthlySavingsIdr - $monthlyOpexIdr; // Rp 61.500.000/bln
    $annualNetBenefitIdr    = $netMonthlyBenefitIdr * 12;                // Rp 738.000.000/thn
    $paybackMonths          = ($netMonthlyBenefitIdr > 0) ? round($totalCapexIdr / $netMonthlyBenefitIdr, 1) : 0.0;
    $roi1YearPct            = ($totalCapexIdr > 0) ? round((($annualNetBenefitIdr - $totalCapexIdr) / $totalCapexIdr) * 100.0, 1) : 0.0;
    $roi3YearPct            = ($totalCapexIdr > 0) ? round(((($annualNetBenefitIdr * 3) - $totalCapexIdr) / $totalCapexIdr) * 100.0, 1) : 0.0;

    return [
        'sampleCount'         => $n,
        'maeTeu'              => $maeTeu,
        'mapePct'             => $mapePct,
        'forecastAccuracyPct' => $forecastAccuracyPct,
        'mapeGrade'           => $mapeGrade,
        'forecastSeries'      => $series,
        'cycleTime'           => [
            'manualDwellingHours'  => $manualCycleHrs,
            'digitalDwellingHours' => $digitalCycleHrs,
            'dwellingSavingPct'    => $cycleSavingPct,
            'manualGateTttMin'     => $manualTttMin,
            'digitalGateTttMin'    => $digitalTttMin,
            'tttSavingPct'         => $tttSavingPct
        ],
        'financial'           => [
            'capexItems'             => $capexItems,
            'opexItems'              => $opexItems,
            'savingsItems'           => $savingsItems,
            'totalCapexIdr'          => $totalCapexIdr,
            'monthlyOpexIdr'         => $monthlyOpexIdr,
            'grossMonthlySavingsIdr' => $grossMonthlySavingsIdr,
            'netMonthlyBenefitIdr'   => $netMonthlyBenefitIdr,
            'annualNetBenefitIdr'    => $annualNetBenefitIdr,
            'liveDeferredTaxIdr'     => (int)$erpTotalDeferredTax,
            'paybackMonths'          => $paybackMonths,
            'roi1YearPct'            => $roi1YearPct,
            'roi3YearPct'            => $roi3YearPct
        ]
    ];
}

/**
 * 100% IDEMPOTENT ERP Billing Calculator:
 * Always recomputes deterministically from real MySQL truth (containers, inbound_manifest/outbound_exports,
 * yard_slots, and non-cancelled truck_dispatch_orders) so repeated calls NEVER double-bill!
 * PLB Customs Rule (BC 2.3): Import Duty (5%) + PPN (11%) + PPh 22 (2.5%) are stored in deferred_tax_idr
 * (Suspended / Rp 0 cash) and NEVER added to cash total_idr; only real customs_pnbp_idr (Rp 500.000) is billed.
 */
function recalculateErpBilling($db, $containerNo) {
    $cn = strtoupper(trim((string)$containerNo));
    if (!$cn) return null;

    $cStmt = $db->prepare("SELECT * FROM `containers` WHERE `container_no` = :cn LIMIT 1");
    $cStmt->execute([':cn' => $cn]);
    $cnt = $cStmt->fetch();
    if (!$cnt) return null;

    $flow = ($cnt['flow_type'] === 'OUTBOUND') ? 'OUTBOUND' : 'INBOUND';
    $company = $cnt['owner_company'] ?: 'PT PLB Client';
    $customsSt = strtoupper((string)($cnt['customs_status'] ?? 'PENDING'));
    $currStage = (int)($cnt['current_stage'] ?? 0);
    $yardSlot = (string)($cnt['yard_slot_code'] ?? '');

    // Read real CIF/FOB USD from flow manifest for accurate PLB deferred tax calculation
    $usdVal = 0.0;
    if ($flow === 'INBOUND') {
        $mSt = $db->prepare("SELECT `cif_usd`, `yard_slot`, `ceisa_status`, `current_stage` FROM `inbound_manifest` WHERE `container_no` = :cn LIMIT 1");
        $mSt->execute([':cn' => $cn]);
        $mRow = $mSt->fetch();
        if ($mRow) {
            $usdVal = (float)$mRow['cif_usd'];
            if (!$yardSlot && !empty($mRow['yard_slot']) && $mRow['yard_slot'] !== '-') $yardSlot = (string)$mRow['yard_slot'];
            $customsSt = strtoupper((string)$mRow['ceisa_status']);
            $currStage = max($currStage, (int)$mRow['current_stage']);
        }
    } else {
        $mSt = $db->prepare("SELECT `fob_usd`, `yard_slot`, `npe_status`, `current_stage` FROM `outbound_exports` WHERE `container_no` = :cn LIMIT 1");
        $mSt->execute([':cn' => $cn]);
        $mRow = $mSt->fetch();
        if ($mRow) {
            $usdVal = (float)$mRow['fob_usd'];
            if (!$yardSlot && !empty($mRow['yard_slot']) && $mRow['yard_slot'] !== '-') $yardSlot = (string)$mRow['yard_slot'];
            $customsSt = strtoupper((string)$mRow['npe_status']);
            $currStage = max($currStage, (int)$mRow['current_stage']);
        }
    }

    // 1. THC Handling Fee (40FT standard STS + RTG handling)
    $thcIdr = 1850000;

    // 2. WMS Yard Storage Fee (idempotent: Rp 450.000 once container reaches yard or beyond)
    $enteredYard = ($yardSlot !== '' && $yardSlot !== '-') || ($flow === 'INBOUND' ? $currStage >= 3 : $currStage >= 2);
    $storageIdr = $enteredYard ? 450000 : 0;

    // 3. Quarantine / Red-Lane Surcharge (idempotent: Rp 750.000 if Blok B or JALUR_MERAH/HOLD/REJECTED)
    $isQuarantine = (strpos(strtoupper($yardSlot), 'B') === 0) || in_array($customsSt, ['JALUR_MERAH', 'HOLD', 'HOLD_MERAH', 'REJECTED'], true);
    $quarantineIdr = $isQuarantine ? 750000 : 0;

    // 4. TMS Trucking Fees (idempotent: exact count of non-cancelled dispatch orders by category)
    $trkSt = $db->prepare("SELECT `truck_category`, COUNT(*) AS cnt FROM `truck_dispatch_orders` WHERE `container_no` = :cn AND `order_status` <> 'CANCELLED' GROUP BY `truck_category`");
    $trkSt->execute([':cn' => $cn]);
    $intTrips = 0; $extTrips = 0;
    foreach ($trkSt->fetchAll() as $tr) {
        if ($tr['truck_category'] === 'INTERNAL_YARD') $intTrips = (int)$tr['cnt'];
        else $extTrips = (int)$tr['cnt'];
    }
    $truckingIdr = ($intTrips * 650000) + ($extTrips * 2400000);

    // 5. Customs PNBP (real billed admin fee = Rp 500.000) vs Deferred Tax (Fasilitas Penangguhan PLB BC 2.3 = Rp 0 kas!)
    $pnbpIdr = 500000;
    $deferredTaxIdr = ($flow === 'INBOUND') ? (int)round(($usdVal * 16000) * 0.185) : 0;

    // Cash total strictly excludes deferred_tax_idr (consistent with page_customs.php!)
    $totalCashIdr = $thcIdr + $storageIdr + $quarantineIdr + $truckingIdr + $pnbpIdr;

    // Derive CEISA submission status cleanly
    $ceisaSubSt = 'NOT_SENT';
    if (in_array($customsSt, ['SPPB_HIJAU', 'NPE_ISSUED', 'EXPORTED', 'COMPLETED'], true)) {
        $ceisaSubSt = 'CLEARED_BY_CEISA';
    } elseif (in_array($customsSt, ['JALUR_MERAH', 'HOLD', 'HOLD_MERAH', 'REJECTED'], true)) {
        $ceisaSubSt = 'CUSTOMS_HOLD';
    } elseif ($currStage >= 3) {
        $ceisaSubSt = 'SUBMITTED_TO_CEISA';
    }

    // Check existing invoice row (preserve invoice_no, payment_status, paid_at, ceisa_submitted_at)
    $exSt = $db->prepare("SELECT `invoice_no`, `ceisa_submission_status` FROM `erp_billing` WHERE `container_no` = :cn LIMIT 1");
    $exSt->execute([':cn' => $cn]);
    $existing = $exSt->fetch();
    if ($existing) {
        $invNo = $existing['invoice_no'];
        if ($existing['ceisa_submission_status'] === 'SUBMITTED_TO_CEISA' && $ceisaSubSt === 'NOT_SENT') {
            $ceisaSubSt = 'SUBMITTED_TO_CEISA';
        }
    } else {
        $seq = (int)$db->query("SELECT COUNT(*) FROM `erp_billing`")->fetchColumn() + 1;
        $invNo = 'INV-PLB-' . date('Y') . '-' . str_pad((string)$seq, 4, '0', STR_PAD_LEFT);
        while ((int)$db->query("SELECT COUNT(*) FROM `erp_billing` WHERE `invoice_no` = " . $db->quote($invNo))->fetchColumn() > 0) {
            $seq++;
            $invNo = 'INV-PLB-' . date('Y') . '-' . str_pad((string)$seq, 4, '0', STR_PAD_LEFT);
        }
    }

    $up = $db->prepare("INSERT INTO `erp_billing`
        (`invoice_no`, `container_no`, `flow_type`, `company_name`, `thc_handling_idr`, `yard_storage_idr`, `quarantine_surcharge_idr`, `tms_trucking_idr`, `customs_pnbp_idr`, `deferred_tax_idr`, `total_idr`, `payment_status`, `ceisa_submission_status`)
        VALUES (:inv, :cn, :fl, :comp, :thc, :stg, :qr, :trk, :pnbp, :dtax, :tot, 'UNPAID', :csub)
        ON DUPLICATE KEY UPDATE
            `flow_type` = VALUES(`flow_type`),
            `company_name` = VALUES(`company_name`),
            `thc_handling_idr` = VALUES(`thc_handling_idr`),
            `yard_storage_idr` = VALUES(`yard_storage_idr`),
            `quarantine_surcharge_idr` = VALUES(`quarantine_surcharge_idr`),
            `tms_trucking_idr` = VALUES(`tms_trucking_idr`),
            `customs_pnbp_idr` = VALUES(`customs_pnbp_idr`),
            `deferred_tax_idr` = VALUES(`deferred_tax_idr`),
            `total_idr` = VALUES(`total_idr`),
            `ceisa_submission_status` = VALUES(`ceisa_submission_status`)");
    $up->execute([
        ':inv'  => $invNo,
        ':cn'   => $cn,
        ':fl'   => $flow,
        ':comp' => $company,
        ':thc'  => $thcIdr,
        ':stg'  => $storageIdr,
        ':qr'   => $quarantineIdr,
        ':trk'  => $truckingIdr,
        ':pnbp' => $pnbpIdr,
        ':dtax' => $deferredTaxIdr,
        ':tot'  => $totalCashIdr,
        ':csub' => $ceisaSubSt
    ]);

    return $invNo;
}

function syncContainerMaster($db, array $c) {
    $cn = strtoupper(trim((string)($c['container_no'] ?? '')));
    if (!$cn) return;
    $flow = strtoupper(trim((string)($c['flow_type'] ?? 'INBOUND'))) === 'OUTBOUND' ? 'OUTBOUND' : 'INBOUND';
    $size = (strtoupper(trim((string)($c['size_teu'] ?? '40FT'))) === '20FT') ? '20FT' : '40FT';
    $carrier = trim((string)($c['carrier_line'] ?? '')) ?: substr($cn, 0, 4);
    $brandColor = trim((string)($c['brand_color'] ?? '')) ?: getCarrierBrandColor($carrier . ' ' . $cn);
    $esealNorm = normalizeContainerEsealStatus($c['eseal_status'] ?? '', $flow);
    $slotCode = isset($c['yard_slot_code']) ? trim((string)$c['yard_slot_code']) : null;
    if ($slotCode === '' || $slotCode === '-' || stripos((string)$slotCode, 'KAPAL') === 0 || $slotCode === 'GATE-OUT') {
        $slotCode = null;
    }

    $stmt = $db->prepare("INSERT INTO `containers`
        (`container_no`, `flow_type`, `size_teu`, `carrier_line`, `brand_color`, `owner_company`, `commodity`, `gross_weight_kg`, `eseal_id`, `eseal_status`, `customs_status`, `location_state`, `yard_slot_code`, `assigned_truck_id`, `internal_truck_id`, `current_stage`)
        VALUES (:cn, :fl, :sz, :car, :col, :own, :comm, :wt, :esid, :esst, :cst, :loc, :ys, :trk, :itrk, :stg)
        ON DUPLICATE KEY UPDATE
            `flow_type` = VALUES(`flow_type`),
            `size_teu` = VALUES(`size_teu`),
            `carrier_line` = VALUES(`carrier_line`),
            `brand_color` = VALUES(`brand_color`),
            `owner_company` = VALUES(`owner_company`),
            `commodity` = VALUES(`commodity`),
            `gross_weight_kg` = VALUES(`gross_weight_kg`),
            `eseal_id` = VALUES(`eseal_id`),
            `eseal_status` = VALUES(`eseal_status`),
            `customs_status` = VALUES(`customs_status`),
            `location_state` = VALUES(`location_state`),
            `yard_slot_code` = VALUES(`yard_slot_code`),
            `assigned_truck_id` = COALESCE(VALUES(`assigned_truck_id`), `assigned_truck_id`),
            `internal_truck_id` = COALESCE(VALUES(`internal_truck_id`), `internal_truck_id`),
            `current_stage` = VALUES(`current_stage`)");
    $stmt->execute([
        ':cn'   => $cn,
        ':fl'   => $flow,
        ':sz'   => $size,
        ':car'  => $carrier,
        ':col'  => $brandColor,
        ':own'  => trim((string)($c['owner_company'] ?? 'PT PLB Client')),
        ':comm' => trim((string)($c['commodity'] ?? 'General Cargo')),
        ':wt'   => max(100, (int)($c['gross_weight_kg'] ?? 18000)),
        ':esid' => trim((string)($c['eseal_id'] ?? 'ESL-000')),
        ':esst' => $esealNorm,
        ':cst'  => trim((string)($c['customs_status'] ?? 'PENDING')),
        ':loc'  => trim((string)($c['location_state'] ?? 'REGISTERED')),
        ':ys'   => $slotCode,
        ':trk'  => !empty($c['assigned_truck_id']) ? $c['assigned_truck_id'] : null,
        ':itrk' => !empty($c['internal_truck_id']) ? $c['internal_truck_id'] : null,
        ':stg'  => (int)($c['current_stage'] ?? 0)
    ]);
}

function getContainerSizeTeu($db, $containerNo) {
    $st = $db->prepare("SELECT `size_teu` FROM `containers` WHERE `container_no` = :cn LIMIT 1");
    $st->execute([':cn' => $containerNo]);
    $sz = $st->fetchColumn();
    return ($sz === '20FT') ? '20FT' : '40FT';
}

function checkStackRemovalAllowed($db, $containerNo) {
    $st = $db->prepare("SELECT `slot_code`, `lot_code`, `tier_no` FROM `yard_slots` WHERE `container_no` = :cn LIMIT 1");
    $st->execute([':cn' => $containerNo]);
    $slot = $st->fetch();
    if (!$slot) return ['ok' => true];
    $aboveTier = (int)$slot['tier_no'] + 1;
    if ($aboveTier <= 3) {
        $ab = $db->prepare("SELECT `slot_code`, `container_no` FROM `yard_slots` WHERE `lot_code` = :lot AND `tier_no` = :t AND `container_no` IS NOT NULL AND `slot_status` <> 'EMPTY' LIMIT 1");
        $ab->execute([':lot' => $slot['lot_code'], ':t' => $aboveTier]);
        $blocker = $ab->fetch();
        if ($blocker) {
            return [
                'ok'      => false,
                'error'   => 'STACK_BLOCKED',
                'message' => "PELANGGARAN ATURAN FISIKA WMS (LIFO): Kontainer [$containerNo] di [{$slot['slot_code']}] tertimpa oleh [{$blocker['container_no']}] di [{$blocker['slot_code']}]. Pindahkan atau keluarkan kontainer Tier $aboveTier terlebih dahulu!"
            ];
        }
    }
    return ['ok' => true, 'slot' => $slot];
}

function validateWmsSlotPlacement($db, $slotCode, $containerNo, $sizeTeu = '40FT', $mustHoldZone = false) {
    $sc = strtoupper(trim((string)$slotCode));
    $st = $db->prepare("SELECT * FROM `yard_slots` WHERE `slot_code` = :sc LIMIT 1");
    $st->execute([':sc' => $sc]);
    $slot = $st->fetch();
    if (!$slot) {
        return ['ok' => false, 'error' => 'INVALID_SLOT', 'message' => "Slot Yard [$sc] tidak ditemukan pada peta WMS 108 slot (A1-1..C18-3)!"];
    }
    if (!empty($slot['container_no']) && $slot['container_no'] !== $containerNo && $slot['slot_status'] !== 'EMPTY') {
        return ['ok' => false, 'error' => 'SLOT_OCCUPIED', 'message' => "PELANGGARAN WMS: Slot Yard [$sc] sudah ditempati oleh kontainer [{$slot['container_no']}]! Pilih slot lain yang kosong."];
    }
    if ($mustHoldZone && $slot['block_name'] !== 'B') {
        return ['ok' => false, 'error' => 'HOLD_ZONE_REQUIRED', 'message' => "PELANGGARAN ATURAN BISNIS: Kontainer berstatus Karantina / Jalur Merah / HOLD wajib ditempatkan di Blok B (B1-1..B6-3)!"];
    }

    // Gravity rule & 40FT-on-20FT size lock validation
    $tier = (int)$slot['tier_no'];
    if ($tier > 1) {
        $belowTier = $tier - 1;
        $bl = $db->prepare("SELECT `slot_code`, `container_no`, `slot_status` FROM `yard_slots` WHERE `lot_code` = :lot AND `tier_no` = :t LIMIT 1");
        $bl->execute([':lot' => $slot['lot_code'], ':t' => $belowTier]);
        $below = $bl->fetch();
        if (!$below || empty($below['container_no']) || $below['slot_status'] === 'EMPTY' || $below['container_no'] === $containerNo) {
            return [
                'ok'      => false,
                'error'   => 'GRAVITY_VIOLATION',
                'message' => "PELANGGARAN ATURAN GRAVITASI WMS: Tidak bisa menempatkan kontainer di Tier $tier [$sc] karena Tier $belowTier [{$slot['lot_code']}-$belowTier] di bawahnya masih KOSONG!"
            ];
        }
        $belowSize = getContainerSizeTeu($db, $below['container_no']);
        if ($sizeTeu === '40FT' && $belowSize === '20FT') {
            return [
                'ok'      => false,
                'error'   => 'SIZE_MISMATCH_STACK',
                'message' => "PELANGGARAN SKALA TUMPUKAN WMS: Kontainer 40FT dilarang ditumpuk di atas kontainer 20FT [{$below['container_no']}] pada [{$below['slot_code']}]!"
            ];
        }
    }

    // Also ensure container isn't trapped under another container if relocating from a lower tier
    $rmChk = checkStackRemovalAllowed($db, $containerNo);
    if (!$rmChk['ok'] && (!isset($rmChk['slot']) || $rmChk['slot']['slot_code'] !== $sc)) {
        return $rmChk;
    }

    return ['ok' => true, 'slot' => $slot];
}

function findNextValidWmsSlot($db, $blockName, $containerNo, $sizeTeu = '40FT') {
    $blk = strtoupper(trim((string)$blockName));
    // Prefer Tier 1 first (fill ground lots evenly), then Tier 2, then Tier 3, sorted naturally by lot number
    $stmt = $db->prepare("SELECT * FROM `yard_slots`
        WHERE `block_name` = :blk
          AND (`slot_status` = 'EMPTY' OR `container_no` IS NULL OR `container_no` = :cn)
        ORDER BY `tier_no` ASC, CAST(SUBSTRING(`lot_code`, 2) AS UNSIGNED) ASC");
    $stmt->execute([':blk' => $blk, ':cn' => $containerNo]);
    $candidates = $stmt->fetchAll();

    foreach ($candidates as $cand) {
        $chk = validateWmsSlotPlacement($db, $cand['slot_code'], $containerNo, $sizeTeu, false);
        if ($chk['ok']) {
            return $cand['slot_code'];
        }
    }
    return null;
}

function freeWmsSlotForContainer($db, $containerNo) {
    $db->prepare("UPDATE `yard_slots` SET `container_no` = NULL, `flow_type` = NULL, `slot_status` = 'EMPTY', `stacked_at` = NULL WHERE `container_no` = :cn")
       ->execute([':cn' => $containerNo]);
}

function occupyWmsSlot($db, $slotCode, $containerNo, $flowType, $slotState) {
    freeWmsSlotForContainer($db, $containerNo);
    $db->prepare("UPDATE `yard_slots` SET `container_no` = :cn, `flow_type` = :fl, `slot_status` = :st, `stacked_at` = NOW() WHERE `slot_code` = :sc")
       ->execute([':cn' => $containerNo, ':fl' => $flowType, ':st' => $slotState, ':sc' => $slotCode]);
    emitWcsMheCommand($db, $containerNo, 'RTG_CRANE', 'AUTO', 'GANTRY_STACK', $slotCode, null, 'OPC-UA', 'WMS', [
        'flow_type'  => $flowType,
        'slot_state' => $slotState
    ]);
}

function assignTmsTruck($db, $category, $preferredTruckId, $containerNo, $flowType, $pickupPoint, $dropoffPoint, $targetLot = null, $targetStatus = 'ASSIGNED') {
    $cat = ($category === 'INTERNAL_YARD') ? 'INTERNAL_YARD' : 'EXTERNAL_TMS';
    $truck = null;

    // 1. Check if preferred truck is valid for the required category & available (or already assigned to same container)
    if (!empty($preferredTruckId)) {
        $st = $db->prepare("SELECT * FROM `tms_trucks` WHERE `truck_id` = :id AND `truck_category` = :cat LIMIT 1");
        $st->execute([':id' => $preferredTruckId, ':cat' => $cat]);
        $cand = $st->fetch();
        if ($cand && ($cand['status'] === 'AVAILABLE' || $cand['assigned_container_no'] === $containerNo)) {
            $truck = $cand;
        }
    }

    // 2. Otherwise check if this container already holds a truck of this category
    if (!$truck) {
        $st = $db->prepare("SELECT * FROM `tms_trucks` WHERE `truck_category` = :cat AND `assigned_container_no` = :cn LIMIT 1");
        $st->execute([':cat' => $cat, ':cn' => $containerNo]);
        $truck = $st->fetch();
    }

    // 3. Otherwise auto-pick first AVAILABLE truck of the exact required category
    if (!$truck) {
        $st = $db->prepare("SELECT * FROM `tms_trucks` WHERE `truck_category` = :cat AND `status` = 'AVAILABLE' ORDER BY `total_trips` ASC, `truck_id` ASC LIMIT 1");
        $st->execute([':cat' => $cat]);
        $truck = $st->fetch();
    }

    if (!$truck) {
        return null;
    }

    $upd = $db->prepare("UPDATE `tms_trucks`
        SET `status` = :st,
            `assigned_container_no` = :cn,
            `assigned_flow` = :fl,
            `target_lot_code` = :lot,
            `current_zone` = :zn,
            `last_dispatched_at` = NOW()
        WHERE `truck_id` = :id");
    $upd->execute([
        ':st'  => $targetStatus,
        ':cn'  => $containerNo,
        ':fl'  => $flowType,
        ':lot' => $targetLot,
        ':zn'  => $pickupPoint . ' -> ' . $dropoffPoint,
        ':id'  => $truck['truck_id']
    ]);

    $orderCode = 'DO-TMS-' . date('His') . '-' . rand(100, 999);
    $orderPayload = [
        'order_code'     => $orderCode,
        'source_system'  => 'WMS_PLB',
        'target_system'  => 'TMS_DISPATCH',
        'truck_id'       => $truck['truck_id'],
        'plate_no'       => $truck['plate_no'],
        'driver_name'    => $truck['driver_name'],
        'truck_category' => $cat,
        'container_no'   => $containerNo,
        'flow_type'      => $flowType,
        'pickup_point'   => $pickupPoint,
        'dropoff_point'  => $dropoffPoint,
        'target_lot'     => $targetLot ?: '-',
        'timestamp'      => date('c')
    ];

    $db->prepare("INSERT INTO `truck_dispatch_orders`
        (`order_code`, `truck_id`, `container_no`, `flow_type`, `truck_category`, `pickup_point`, `dropoff_point`, `order_status`, `payload_json`)
        VALUES (:oc, :tid, :cn, :fl, :cat, :pu, :do, 'DISPATCHED', :pj)")
       ->execute([
           ':oc'  => $orderCode,
           ':tid' => $truck['truck_id'],
           ':cn'  => $containerNo,
           ':fl'  => $flowType,
           ':cat' => $cat,
           ':pu'  => $pickupPoint,
           ':do'  => $dropoffPoint,
           ':pj'  => json_encode($orderPayload)
       ]);

    logInterSystemEvent(
        $db,
        'WMS',
        'TMS',
        'WMS_TO_TMS_DISPATCH_TRUCK',
        $containerNo,
        "WMS menugaskan truk {$truck['truck_id']} ({$truck['plate_no']} / $cat) dari $pickupPoint ke $dropoffPoint.",
        $orderPayload
    );

    $truck['status'] = $targetStatus;
    $truck['order_code'] = $orderCode;
    return $truck;
}

function releaseTmsTruck($db, $containerNo, $category = null, $completedZone = null) {
    $params = [':cn' => $containerNo];
    $catSql = '';
    if ($category) {
        $catSql = " AND `truck_category` = :cat";
        $params[':cat'] = $category;
    }
    $st = $db->prepare("SELECT * FROM `tms_trucks` WHERE `assigned_container_no` = :cn" . $catSql);
    $st->execute($params);
    $rows = $st->fetchAll();

    foreach ($rows as $trk) {
        $defaultPool = ($trk['truck_category'] === 'INTERNAL_YARD') ? 'POOL_DERMAGA' : 'POOL_TMS_GATE';
        $db->prepare("UPDATE `tms_trucks`
            SET `status` = 'AVAILABLE',
                `assigned_container_no` = NULL,
                `assigned_flow` = NULL,
                `target_lot_code` = NULL,
                `current_zone` = :zn,
                `total_trips` = `total_trips` + 1
            WHERE `truck_id` = :id")
           ->execute([':zn' => $completedZone ?: $defaultPool, ':id' => $trk['truck_id']]);

        $db->prepare("UPDATE `truck_dispatch_orders`
            SET `order_status` = 'COMPLETED', `completed_at` = NOW()
            WHERE `truck_id` = :tid AND `container_no` = :cn AND `order_status` <> 'COMPLETED'")
           ->execute([':tid' => $trk['truck_id'], ':cn' => $containerNo]);

        logInterSystemEvent(
            $db,
            'TMS',
            'ERP',
            'TMS_TO_ERP_TRIP_COMPLETED',
            $containerNo,
            "TMS menyelesaikan trip truk {$trk['truck_id']} ({$trk['plate_no']} / {$trk['truck_category']}) & mengirim biaya angkut ke ERP.",
            ['truck_id' => $trk['truck_id'], 'plate_no' => $trk['plate_no'], 'category' => $trk['truck_category'], 'container_no' => $containerNo, 'fee_idr' => ($trk['truck_category'] === 'INTERNAL_YARD' ? 650000 : 2400000)]
        );
    }
    if (count($rows) > 0) {
        recalculateErpBilling($db, $containerNo);
    }
}

function getInitialData($db) {
    ensureExtendedTables($db);

    // 1. Legacy Cases (synced with Inbound & Outbound)
    $casesStmt = $db->query("SELECT * FROM `cases`");
    $casesRows = $casesStmt ? $casesStmt->fetchAll() : [];
    $cases = [];
    foreach ($casesRows as $row) {
        $key = $row['container_no'];
        $cases[$key] = [
            'shipmentId'         => $row['shipment_id'],
            'containerNo'        => $row['container_no'],
            'blNumber'           => $row['bl_number'],
            'importer'           => $row['importer'],
            'origin'             => $row['origin'],
            'destination'        => $row['destination'],
            'cargo'              => $row['cargo'],
            'hsCode'             => $row['hs_code'],
            'grossWeight'        => (int)$row['gross_weight'],
            'customsStatus'      => $row['customs_status'],
            'customsStage'       => $row['customs_stage'],
            'customsStageIndex'  => (int)$row['customs_stage_index'],
            'gateStatus'         => $row['gate_status'],
            'yardLocation'       => $row['yard_location'],
            'rfidStatus'         => $row['rfid_status'],
            'esealStatus'        => $row['eseal_status'],
            'esealId'            => $row['eseal_id'],
            'truckPlate'         => $row['truck_plate'],
            'customsDocument'    => $row['customs_document'],
            'documents'          => json_decode($row['documents'], true) ?: new stdClass(),
            'timeline'           => json_decode($row['timeline'], true) ?: [],
            'alerts'             => json_decode($row['alerts'], true) ?: []
        ];
    }

    // 2. Inbound Manifest (Table: inbound_manifest)
    $inboundRows = $db->query("SELECT * FROM `inbound_manifest` ORDER BY `id` ASC")->fetchAll();
    foreach ($inboundRows as &$inb) {
        $inb['id'] = (int)$inb['id'];
        $inb['declared_weight_kg'] = (int)$inb['declared_weight_kg'];
        $inb['actual_weight_kg'] = (int)$inb['actual_weight_kg'];
        $inb['cif_usd'] = (float)$inb['cif_usd'];
        $inb['eseal_battery'] = (int)$inb['eseal_battery'];
        $inb['eseal_signal_dbm'] = (int)$inb['eseal_signal_dbm'];
        $inb['current_stage'] = (int)$inb['current_stage'];
        $inb['pre_clearance_hrs'] = (float)$inb['pre_clearance_hrs'];
        $inb['customs_clearance_hrs'] = (float)$inb['customs_clearance_hrs'];
        $inb['post_clearance_hrs'] = (float)$inb['post_clearance_hrs'];
        $decl = max(1, $inb['declared_weight_kg']);
        $inb['weight_deviation_pct'] = round((($inb['actual_weight_kg'] - $decl) / $decl) * 100, 2);
        $inb['size_teu'] = $inb['size_teu'] ?? '40FT';
        // Standardized aliases for frontend compatibility
        $inb['bc_doc'] = $inb['bc_document'];
        $inb['tms_truck'] = $inb['tms_truck_plate'];
        $inb['tms_driver'] = $inb['tms_driver_name'];
        $inb['containerNo'] = $inb['container_no'];
        $inb['importerName'] = $inb['importer'];
        $inb['importerNpwp'] = $inb['npwp'];
        $inb['bcDocNumber'] = $inb['bc_document'];
        $inb['vesselName'] = $inb['vessel_name'];
        $inb['voyageNo'] = $inb['voyage_no'];
        $inb['manifestWeightKg'] = $inb['declared_weight_kg'];
        $inb['actualWeightKg'] = $inb['actual_weight_kg'];
        $inb['esealId'] = $inb['eseal_id'];
        $inb['eseal_signal'] = $inb['eseal_signal_dbm'];
        $inb['externalTruckPlate'] = $inb['tms_truck_plate'];
        $inb['hsCode'] = $inb['hs_code'];
    }
    unset($inb);

    // 3. Outbound Exports (Table: outbound_exports)
    $outboundRows = $db->query("SELECT * FROM `outbound_exports` ORDER BY `id` DESC")->fetchAll();
    foreach ($outboundRows as &$out) {
        $out['id'] = (int)$out['id'];
        $out['declared_weight_kg'] = (int)$out['declared_weight_kg'];
        $out['actual_weight_kg'] = (int)$out['actual_weight_kg'];
        $out['fob_usd'] = (float)$out['fob_usd'];
        $out['eseal_battery'] = (int)$out['eseal_battery'];
        $out['eseal_signal_dbm'] = (int)$out['eseal_signal_dbm'];
        $out['current_stage'] = (int)$out['current_stage'];
        $out['dwelling_seconds'] = (int)$out['dwelling_seconds'];
        $decl = max(1, $out['declared_weight_kg']);
        $out['weight_deviation_pct'] = round((($out['actual_weight_kg'] - $decl) / $decl) * 100, 2);
        $out['size_teu'] = $out['size_teu'] ?? '40FT';
        // Standardized aliases for frontend compatibility
        $out['carrier'] = $out['carrier_line'];
        $out['tms_truck'] = $out['tms_truck_plate'];
        $out['tms_driver'] = $out['tms_driver_name'];
        $out['containerId'] = $out['container_no'];
        $out['shippingLine'] = $out['carrier_line'];
        $out['destinationPort'] = $out['destination_port'];
        $out['pebNumber'] = $out['peb_number'];
        $out['npeNumber'] = $out['npe_number'];
        $out['declaredWeightKg'] = $out['declared_weight_kg'];
        $out['actualWeightKg'] = $out['actual_weight_kg'];
        $out['esealId'] = $out['eseal_id'];
        $out['eseal_signal'] = $out['eseal_signal_dbm'];
        $out['tmsTruckPlate'] = $out['tms_truck_plate'];
        $out['vesselName'] = $out['vessel_name'];
        $out['hsCode'] = $out['hs_code'];
        $out['auditHash'] = $out['audit_hash'];
    }
    unset($out);

    // 4. Master Containers (Table: containers)
    $containersRows = $db->query("SELECT * FROM `containers` ORDER BY `updated_at` DESC")->fetchAll();
    foreach ($containersRows as &$cnt) {
        $cnt['gross_weight_kg'] = (int)$cnt['gross_weight_kg'];
        $cnt['current_stage'] = (int)$cnt['current_stage'];
    }
    unset($cnt);

    // 5. Precision Yard Slots (Table: yard_slots — 108 slots sorted naturally)
    $yardSlots = $db->query("SELECT * FROM `yard_slots` ORDER BY `block_name` ASC, CAST(SUBSTRING(`lot_code`, 2) AS UNSIGNED) ASC, `tier_no` ASC")->fetchAll();
    foreach ($yardSlots as &$ys) {
        $ys['bay_no'] = (int)($ys['bay_no'] ?? 1);
        $ys['row_no'] = (int)($ys['row_no'] ?? 1);
        $ys['tier_no'] = (int)($ys['tier_no'] ?? 1);
        $ys['world_x'] = (float)($ys['world_x'] ?? 0);
        $ys['world_y'] = (float)($ys['world_y'] ?? 1.54);
        $ys['world_z'] = (float)($ys['world_z'] ?? 0);
        $ys['status'] = $ys['slot_status'] ?? 'EMPTY';
        $ys['block_code'] = $ys['block_name'] ?? '';
    }
    unset($ys);

    // 6. TMS Trucks & Dispatch Orders
    $tmsTrucks = $db->query("SELECT * FROM `tms_trucks` ORDER BY `truck_category` ASC, `truck_id` ASC")->fetchAll();
    foreach ($tmsTrucks as &$trk) {
        $trk['max_teu'] = (int)$trk['max_teu'];
        $trk['total_trips'] = (int)$trk['total_trips'];
    }
    unset($trk);

    $dispatchOrders = $db->query("SELECT * FROM `truck_dispatch_orders` ORDER BY `id` DESC LIMIT 40")->fetchAll();

    // 6b. Precision Vessel Deck Slots (BAY1-S1..BAY2-S4)
    $vesselSlots = $db->query("SELECT * FROM `vessel_slots` ORDER BY `bay_no` ASC, `row_no` ASC")->fetchAll();
    $occupiedVesselSlots = 0;
    foreach ($vesselSlots as &$vs) {
        $vs['bay_no'] = (int)$vs['bay_no'];
        $vs['row_no'] = (int)$vs['row_no'];
        $vs['world_x'] = (float)$vs['world_x'];
        $vs['world_y'] = (float)$vs['world_y'];
        $vs['world_z'] = (float)$vs['world_z'];
        $vs['local_z_sts'] = (float)$vs['local_z_sts'];
        if (!empty($vs['container_no']) && ($vs['slot_status'] ?? '') !== 'EMPTY') {
            $occupiedVesselSlots++;
        }
    }
    unset($vs);

    // 6c. ERP Billing Ledger, Inter-System Event Logs & Settings
    $erpBilling = $db->query("SELECT * FROM `erp_billing` ORDER BY `updated_at` DESC")->fetchAll();
    $erpTotalBilled = 0; $erpTotalPaid = 0; $erpTotalUnpaid = 0; $erpTotalDeferredTax = 0;
    $erpPaidCount = 0; $erpUnpaidCount = 0;
    foreach ($erpBilling as &$eb) {
        $eb['thc_handling_idr'] = (int)$eb['thc_handling_idr'];
        $eb['yard_storage_idr'] = (int)$eb['yard_storage_idr'];
        $eb['quarantine_surcharge_idr'] = (int)$eb['quarantine_surcharge_idr'];
        $eb['tms_trucking_idr'] = (int)$eb['tms_trucking_idr'];
        $eb['customs_pnbp_idr'] = (int)$eb['customs_pnbp_idr'];
        $eb['deferred_tax_idr'] = (int)$eb['deferred_tax_idr'];
        $eb['total_idr'] = (int)$eb['total_idr'];
        $erpTotalBilled += $eb['total_idr'];
        $erpTotalDeferredTax += $eb['deferred_tax_idr'];
        if ($eb['payment_status'] === 'PAID') {
            $erpTotalPaid += $eb['total_idr'];
            $erpPaidCount++;
        } else {
            $erpTotalUnpaid += $eb['total_idr'];
            $erpUnpaidCount++;
        }
    }
    unset($eb);

    $interSystemLogs = $db->query("SELECT * FROM `inter_system_logs` ORDER BY `id` DESC LIMIT 80")->fetchAll();
    $requireErpPayment = getSystemSetting($db, 'require_erp_payment', '0') === '1';

    // 7. Enterprise Governance Tables
    $reqs = $db->query("SELECT id, title, type, domain, priority, owner, status, release_ver as `release`, coverage FROM enterprise_requirements")->fetchAll();
    $tests = $db->query("SELECT id, req_id as req, scenario, status, tester, severity FROM enterprise_tests")->fetchAll();
    $defects = $db->query("SELECT id, title, severity, priority, status, req_id as req, owner FROM enterprise_defects")->fetchAll();
    $assets = $db->query("SELECT id, name, type, status, health, hours, next_maintenance as next, cost, downtime FROM enterprise_assets")->fetchAll();
    foreach ($assets as &$a) {
        $a['health'] = (int)$a['health'];
        $a['hours'] = (int)$a['hours'];
        $a['cost'] = (float)$a['cost'];
        $a['downtime'] = (float)$a['downtime'];
    }
    unset($a);
    $workorders = $db->query("SELECT id, asset_id as asset, issue, type, priority, status, cost, eta FROM enterprise_workorders")->fetchAll();
    foreach ($workorders as &$w) {
        $w['cost'] = (float)$w['cost'];
    }
    unset($w);
    $spareParts = $db->query("SELECT part, stock, min_stock as min, reserved, status FROM enterprise_spare_parts")->fetchAll();
    foreach ($spareParts as &$s) {
        $s['stock'] = (int)$s['stock'];
        $s['min'] = (int)$s['min'];
        $s['reserved'] = (int)$s['reserved'];
    }
    unset($s);
    $costsRow = $db->query("SELECT budget, actual, maintenance, operations, utilities, vendor, other FROM enterprise_costs LIMIT 1")->fetch() ?: [];
    foreach ($costsRow as $k => $v) {
        $costsRow[$k] = (float)$v;
    }
    $changes = $db->query("SELECT id, title, requester, priority, impact, cost, status FROM enterprise_changes")->fetchAll();
    foreach ($changes as &$ch) {
        $ch['cost'] = (float)$ch['cost'];
    }
    unset($ch);
    $risks = $db->query("SELECT id, risk, prob, impact, score, mitigation, owner, status FROM enterprise_risks")->fetchAll();
    foreach ($risks as &$r) {
        $r['score'] = (int)$r['score'];
    }
    unset($r);
    $stakeholders = $db->query("SELECT role_name as role, domain_name as domain, owner, responsibility_level as `level` FROM enterprise_stakeholders")->fetchAll();
    $notifs = $db->query("SELECT sev, title, detail, time FROM enterprise_notifications ORDER BY id DESC")->fetchAll();

    // 8. Fleet & Manifest
    $fleet = $db->query("SELECT plate, eseal_sscc, location, battery, signal_dbm, lock_status, sensor_cable, status_color FROM fleet_armada")->fetchAll();
    $manifest = $db->query("SELECT bc_doc, container_no, sscc, importer, commodity, gross_weight, ceisa_status, status_badge FROM manifest_items")->fetchAll();

    // 9. Audit Trail with real cryptographic hashes
    $auditTrail = $db->query("SELECT id, log_time as time, log_time as ts, actor, container_no as container, container_no, severity, action, detail FROM audit_trail ORDER BY id DESC LIMIT 80")->fetchAll();
    foreach ($auditTrail as &$aud) {
        $aud['hash'] = '0x' . substr(hash('sha256', ($aud['id'] ?? '') . ($aud['time'] ?? '') . ($aud['action'] ?? '') . ($aud['container'] ?? '')), 0, 16);
    }
    unset($aud);

    // 10. Real Aggregated Database Statistics
    $availTrucks = 0; $availInt = 0; $availExt = 0;
    foreach ($tmsTrucks as $trk) {
        if ($trk['status'] === 'AVAILABLE') {
            $availTrucks++;
            if ($trk['truck_category'] === 'INTERNAL_YARD') $availInt++;
            else $availExt++;
        }
    }

    $totalDwellHrs = 0;
    $dwellCount = count($inboundRows);
    foreach ($inboundRows as $inb) {
        $totalDwellHrs += ((float)($inb['pre_clearance_hrs'] ?? 0) + (float)($inb['customs_clearance_hrs'] ?? 0) + (float)($inb['post_clearance_hrs'] ?? 0));
    }
    $avgDwellHrs = $dwellCount > 0 ? round($totalDwellHrs / $dwellCount, 2) : 0;

    $greenCount = 0; $yellowCount = 0; $redCount = 0;
    foreach ($inboundRows as $inb) {
        $cs = strtoupper($inb['ceisa_status'] ?? '');
        if (strpos($cs, 'HIJAU') !== false || strpos($cs, 'RELEASE') !== false) $greenCount++;
        else if (strpos($cs, 'MERAH') !== false || strpos($cs, 'REJECT') !== false || strpos($cs, 'HOLD') !== false) $redCount++;
        else $yellowCount++;
    }
    foreach ($outboundRows as $out) {
        $ns = strtoupper($out['npe_status'] ?? '');
        if (strpos($ns, 'NPE_ISSUED') !== false || strpos($ns, 'EXPORTED') !== false) $greenCount++;
        else if (strpos($ns, 'HOLD') !== false || strpos($ns, 'REJECT') !== false) $redCount++;
        else $yellowCount++;
    }

    $occupiedSlots = 0;
    $blockCounts = ['A' => 0, 'B' => 0, 'C' => 0];
    $blockTotals = ['A' => 0, 'B' => 0, 'C' => 0];
    foreach ($yardSlots as $ys) {
        $blk = $ys['block_name'] ?? '';
        if (isset($blockTotals[$blk])) $blockTotals[$blk]++;
        if (!empty($ys['container_no']) && ($ys['slot_status'] ?? '') !== 'EMPTY') {
            $occupiedSlots++;
            if (isset($blockCounts[$blk])) $blockCounts[$blk]++;
        }
    }
    $totalSlots = count($yardSlots);
    $yardPct = $totalSlots > 0 ? round(($occupiedSlots / $totalSlots) * 100) : 0;
    $yorPct  = $totalSlots > 0 ? round(($occupiedSlots / $totalSlots) * 100, 1) : 0.0;
    $yorBlocks = [];
    foreach (['A', 'B', 'C'] as $blkKey) {
        $bTot = max(1, (int)$blockTotals[$blkKey]);
        $bOcc = (int)$blockCounts[$blkKey];
        $yorBlocks[$blkKey] = [
            'occupied' => $bOcc,
            'total'    => (int)$blockTotals[$blkKey],
            'pct'      => round(($bOcc / $bTot) * 100, 1)
        ];
    }

    // 10b. DLQ, BCP Store-and-Forward, Yard Opname & Port KPI Benchmarks
    $networkSimMode   = strtoupper(getSystemSetting($db, 'network_sim_mode', 'NORMAL'));
    $yardOpnameFreeze = getSystemSetting($db, 'yard_opname_freeze', '0') === '1';
    $integrationDlq   = $db->query("SELECT * FROM `integration_dlq` ORDER BY `id` DESC LIMIT 60")->fetchAll();
    $dlqPendingCount  = 0;
    $bcpBufferedCount = 0;
    foreach ($integrationDlq as &$dlqRow) {
        $dlqRow['id']          = (int)$dlqRow['id'];
        $dlqRow['http_status'] = (int)$dlqRow['http_status'];
        $dlqRow['retry_count'] = (int)$dlqRow['retry_count'];
        $stUp = strtoupper((string)($dlqRow['status'] ?? ''));
        if ($stUp === 'QUARANTINED') $dlqPendingCount++;
        if ($stUp === 'BUFFERED') $bcpBufferedCount++;
    }
    unset($dlqRow);

    // Real OTIF % & Delayed Containers
    $delayedUnits = 0;
    foreach ($inboundRows as $inb) {
        $cs = strtoupper((string)($inb['ceisa_status'] ?? ''));
        $es = strtoupper((string)($inb['eseal_status'] ?? ''));
        if (strpos($cs, 'MERAH') !== false || strpos($cs, 'API_ERROR') !== false || $es === 'TAMPERED' || ((int)($inb['dwelling_seconds'] ?? 0) > 120)) {
            $delayedUnits++;
        }
    }
    foreach ($outboundRows as $out) {
        $ns = strtoupper((string)($out['npe_status'] ?? ''));
        $es = strtoupper((string)($out['eseal_status'] ?? ''));
        if (strpos($ns, 'HOLD') !== false || strpos($ns, 'REJECT') !== false || $es === 'TAMPERED' || ((int)($out['dwelling_seconds'] ?? 0) > 120)) {
            $delayedUnits++;
        }
    }
    $totalShipUnits = count($inboundRows) + count($outboundRows);
    $unresolvedDlq  = $dlqPendingCount + $bcpBufferedCount;
    if ($totalShipUnits === 0 && $unresolvedDlq === 0) {
        $otifPct = 100.0;
    } else {
        $denom   = max(1, $totalShipUnits + $unresolvedDlq);
        $onTime  = max(0, $denom - ($delayedUnits + $unresolvedDlq));
        $otifPct = round(($onTime / $denom) * 100, 1);
    }

    // Real Avg Truck Turnaround Time (TTT in minutes) from truck_dispatch_orders
    $tttRow = $db->query("SELECT COUNT(*) AS cnt, AVG(GREATEST(0, TIMESTAMPDIFF(SECOND, `created_at`, COALESCE(`completed_at`, NOW())))) AS avg_sec FROM `truck_dispatch_orders`")->fetch();
    $avgTttMinutes = ($tttRow && (int)$tttRow['cnt'] > 0) ? round(((float)$tttRow['avg_sec']) / 60.0, 1) : 0.0;

    $aiAgentSettings = function_exists('plbAiGetSettings') ? plbAiGetSettings($db, false) : [];
    $aiAgentRuns     = function_exists('plbAiGetRuns') ? plbAiGetRuns($db, 25) : [];
    $aiPendingHitl   = 0;
    foreach ($aiAgentRuns as $ar) {
        if (($ar['status'] ?? '') === 'AWAITING_HITL') {
            $aiPendingHitl++;
        }
    }

    // WCS (Warehouse Control System) -> Physical MHE PLC Commands & 11-Unit Fleet Summary
    $wcsCommands = [];
    try {
        $wcsCommands = $db->query("SELECT * FROM `wcs_mhe_commands` ORDER BY `id` DESC LIMIT 60")->fetchAll();
        foreach ($wcsCommands as &$wc) {
            $wc['id']         = (int)$wc['id'];
            $wc['latency_ms'] = (int)$wc['latency_ms'];
        }
        unset($wc);
    } catch (Exception $e) {
        $wcsCommands = [];
    }

    $mheCatalog = [
        ['unit_id' => 'STS-01',          'mhe_type' => 'STS_CRANE',       'zone' => 'Dermaga Impor (Quay West)', 'protocol' => 'OPC-UA',     'cam' => 'SHIP'],
        ['unit_id' => 'STS-02',          'mhe_type' => 'STS_CRANE',       'zone' => 'Dermaga Ekspor (Quay East)', 'protocol' => 'OPC-UA',     'cam' => 'SHIP'],
        ['unit_id' => 'RTG-01',          'mhe_type' => 'RTG_CRANE',       'zone' => 'Yard Blok A (Col 1-3)',      'protocol' => 'OPC-UA',     'cam' => 'YARD'],
        ['unit_id' => 'RTG-02',          'mhe_type' => 'RTG_CRANE',       'zone' => 'Yard Blok A (Col 4-6)',      'protocol' => 'OPC-UA',     'cam' => 'YARD'],
        ['unit_id' => 'RTG-03',          'mhe_type' => 'RTG_CRANE',       'zone' => 'Yard Blok B Karantina (1-3)','protocol' => 'OPC-UA',     'cam' => 'YARD'],
        ['unit_id' => 'RTG-04',          'mhe_type' => 'RTG_CRANE',       'zone' => 'Yard Blok B Karantina (4-6)','protocol' => 'OPC-UA',     'cam' => 'YARD'],
        ['unit_id' => 'RTG-05',          'mhe_type' => 'RTG_CRANE',       'zone' => 'Yard Blok C Ekspor (1-3)',   'protocol' => 'OPC-UA',     'cam' => 'YARD'],
        ['unit_id' => 'RTG-06',          'mhe_type' => 'RTG_CRANE',       'zone' => 'Yard Blok C Ekspor (4-6)',   'protocol' => 'OPC-UA',     'cam' => 'YARD'],
        ['unit_id' => 'RFID-GATE-IN-01', 'mhe_type' => 'UHF_RFID_PORTAL', 'zone' => 'Portal Scanner Gate-In',     'protocol' => 'MQTT-TLS',   'cam' => 'GATE'],
        ['unit_id' => 'WB-GATE-01',      'mhe_type' => 'WEIGHBRIDGE_LC',  'zone' => 'Jembatan Timbang 60T',       'protocol' => 'Modbus-TCP', 'cam' => 'GATE'],
        ['unit_id' => 'ESL-GW-01',       'mhe_type' => 'ESEAL_ACTUATOR',  'zone' => 'Gateway IoT E-Seal JT701',   'protocol' => 'MQTT-TLS',   'cam' => 'YARD']
    ];
    $wcsCountsByUnit = [];
    $wcsLastByUnit   = [];
    foreach ($wcsCommands as $wc) {
        $u = $wc['mhe_unit_id'];
        $wcsCountsByUnit[$u] = ($wcsCountsByUnit[$u] ?? 0) + 1;
        if (!isset($wcsLastByUnit[$u])) {
            $wcsLastByUnit[$u] = $wc;
        }
    }
    $wcsMheFleet = [];
    foreach ($mheCatalog as $m) {
        $uid  = $m['unit_id'];
        $last = $wcsLastByUnit[$uid] ?? null;
        $wcsMheFleet[] = [
            'unit_id'        => $uid,
            'mhe_type'       => $m['mhe_type'],
            'zone'           => $m['zone'],
            'protocol'       => $m['protocol'],
            'cam'            => $m['cam'],
            'status'         => $yardOpnameFreeze ? 'FROZEN_OPNAME' : ($last ? 'ACTIVE_ACK' : 'STANDBY'),
            'jobs_executed'  => (int)($wcsCountsByUnit[$uid] ?? 0),
            'last_command'   => $last ? $last['command_type'] : '-',
            'last_container' => $last ? $last['container_no'] : '-',
            'last_slot'      => $last ? ($last['slot_code'] ?: '-') : '-',
            'last_latency_ms'=> $last ? (int)$last['latency_ms'] : 0
        ];
    }

    // Quantitative Analytics: MAE, MAPE, Cycle Time Efficiency & Financial CAPEX/OPEX/ROI
    $analytics = computePlbQuantitativeAnalytics($db, $inboundRows, $outboundRows, $avgDwellHrs, $avgTttMinutes, $erpTotalDeferredTax);

    return [
        'summary'         => [
            'totalTrucks'             => count($tmsTrucks),
            'availableTrucks'         => $availTrucks,
            'availableInternalTrucks' => $availInt,
            'availableExternalTrucks' => $availExt,
            'totalContainers'         => count($containersRows),
            'totalTeus'               => (count($inboundRows) + count($outboundRows)) * 2,
            'exportTeus'              => count($outboundRows) * 2,
            'importTeus'              => count($inboundRows) * 2,
            'gateInCount'             => count(array_filter($inboundRows, fn($r) => (int)($r['current_stage'] ?? 0) >= 2)) + count(array_filter($outboundRows, fn($r) => (int)($r['current_stage'] ?? 0) >= 1)),
            'avgDwellHours'           => $avgDwellHrs,
            'greenCount'              => $greenCount,
            'yellowCount'             => $yellowCount,
            'redCount'                => $redCount,
            'occupiedSlots'           => $occupiedSlots,
            'totalSlots'              => $totalSlots,
            'occupiedVesselSlots'     => $occupiedVesselSlots,
            'totalVesselSlots'        => count($vesselSlots),
            'blockCounts'             => $blockCounts,
            'yardCapacityPct'         => $yardPct,
            'yorPct'                  => $yorPct,
            'yorBlocks'               => $yorBlocks,
            'otifPct'                 => $otifPct,
            'avgTttMinutes'           => $avgTttMinutes,
            'cashflowSavedIdr'        => $erpTotalDeferredTax,
            'dlqPendingCount'         => $dlqPendingCount,
            'bcpBufferedCount'        => $bcpBufferedCount,
            'networkSimMode'          => $networkSimMode,
            'yardOpnameFreeze'        => $yardOpnameFreeze,
            'aiPendingHitl'           => $aiPendingHitl,
            'wcsCommandCount'         => count($wcsCommands),
            'maeTeu'                  => $analytics['maeTeu'],
            'mapePct'                 => $analytics['mapePct'],
            'cycleTimeSavingPct'      => $analytics['cycleTime']['dwellingSavingPct'],
            'paybackMonths'           => $analytics['financial']['paybackMonths'],
            'roi1YearPct'             => $analytics['financial']['roi1YearPct'],
            'erp' => [
                'invoiceCount'       => count($erpBilling),
                'paidCount'          => $erpPaidCount,
                'unpaidCount'        => $erpUnpaidCount,
                'totalBilledIdr'     => $erpTotalBilled,
                'totalPaidIdr'       => $erpTotalPaid,
                'totalUnpaidIdr'     => $erpTotalUnpaid,
                'totalDeferredTaxIdr'=> $erpTotalDeferredTax,
                'eventCount'         => count($interSystemLogs),
                'requireErpPayment'  => $requireErpPayment
            ]
        ],
        'cases'           => $cases,
        'containers'      => $containersRows,
        'inboundManifest' => $inboundRows,
        'outboundExports' => $outboundRows,
        'yardSlots'       => $yardSlots,
        'vesselSlots'     => $vesselSlots,
        'tmsTrucks'       => $tmsTrucks,
        'dispatchOrders'  => $dispatchOrders,
        'erpBilling'      => $erpBilling,
        'interSystemLogs' => $interSystemLogs,
        'wcsCommands'     => $wcsCommands,
        'wcsMheFleet'     => $wcsMheFleet,
        'analytics'       => $analytics,
        'integrationDlq'  => $integrationDlq,
        'networkSimMode'  => $networkSimMode,
        'yardOpnameFreeze'=> $yardOpnameFreeze,
        'erpSettings'     => ['require_erp_payment' => $requireErpPayment],
        'aiAgentSettings' => $aiAgentSettings,
        'aiAgentRuns'     => $aiAgentRuns,
        'enterprise'      => [
            'requirements' => $reqs,
            'tests'        => $tests,
            'defects'      => $defects,
            'assets'       => $assets,
            'workorders'   => $workorders,
            'spareParts'   => $spareParts,
            'costs'        => $costsRow,
            'changes'      => $changes,
            'risks'        => $risks,
            'stakeholders' => $stakeholders,
            'notifications'=> $notifs
        ],
        'fleet'           => $fleet,
        'manifest'        => $manifest,
        'auditTrail'      => $auditTrail
    ];
}

function logAuditDb($db, $actor, $containerNo, $severity, $action, $detail) {
    $stmt = $db->prepare("INSERT INTO `audit_trail` (`log_time`, `actor`, `container_no`, `severity`, `action`, `detail`) VALUES (:t, :act, :cn, :sev, :action, :det)");
    $stmt->execute([
        ':t'      => date('H:i:s'),
        ':act'    => $actor,
        ':cn'     => $containerNo,
        ':sev'    => $severity,
        ':action' => $action,
        ':det'    => $detail
    ]);
}

define('PLB_HMAC_SECRET', 'PLB-HMAC-2026-CEISA4-SECRET');

function canonicalizePlbPayload($v) {
    if ($v === null) return 'null';
    if (is_bool($v)) return $v ? 'true' : 'false';
    if (is_int($v) || is_float($v)) return (string)$v;
    if (is_string($v)) return $v;
    if (is_array($v)) {
        if ($v === []) return '[]';
        if (array_keys($v) === range(0, count($v) - 1)) {
            return '[' . implode(',', array_map('canonicalizePlbPayload', $v)) . ']';
        }
        ksort($v, SORT_STRING);
        $parts = [];
        foreach ($v as $k => $val) {
            $parts[] = $k . ':' . canonicalizePlbPayload($val);
        }
        return '{' . implode(',', $parts) . '}';
    }
    return (string)$v;
}

function plbRecordDlqEvent($db, $status, $channel, $actionName, $srcSys, $dstSys, $containerNo, $errorCode, $httpStatus, $payloadObj, $errorMsg) {
    try {
        $dlqCode = 'DLQ-' . date('His') . '-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 6));
        $stmt = $db->prepare("INSERT INTO `integration_dlq`
            (`dlq_code`, `channel`, `action_name`, `source_system`, `target_system`, `container_no`, `error_code`, `http_status`, `status`, `retry_count`, `payload_json`, `error_message`)
            VALUES (:dc, :ch, :an, :ss, :ds, :cn, :ec, :hs, :st, 0, :pj, :em)");
        $stmt->execute([
            ':dc' => $dlqCode,
            ':ch' => substr((string)$channel ?: ($srcSys . '_TO_' . $dstSys), 0, 40),
            ':an' => substr((string)$actionName, 0, 60),
            ':ss' => substr((string)$srcSys ?: 'WMS', 0, 20),
            ':ds' => substr((string)$dstSys ?: 'TMS', 0, 20),
            ':cn' => substr((string)$containerNo ?: '-', 0, 40),
            ':ec' => substr((string)$errorCode, 0, 64),
            ':hs' => (int)$httpStatus,
            ':st' => in_array($status, ['QUARANTINED','BUFFERED','RESOLVED','DISCARDED'], true) ? $status : 'QUARANTINED',
            ':pj' => json_encode($payloadObj, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
            ':em' => (string)$errorMsg
        ]);
        return $dlqCode;
    } catch (Exception $e) {
        return null;
    }
}

function plbAssertNotOpnameFrozen($db, $input, $contextLabel = 'Operasi Yard') {
    if (getSystemSetting($db, 'yard_opname_freeze', '0') === '1' && empty($input['bypass_opname_freeze'])) {
        $cNo = strtoupper(trim((string)($input['container_no'] ?? '-')));
        $msg = "YARD OPNAME FREEZE AKTIF (HTTP 423): Aktivitas [$contextLabel] untuk [$cNo] ditahan sementara hingga Audit Stock Opname Yard selesai dan Freeze dilepas!";
        logAuditDb($db, 'WMS STOCK OPNAME GUARD', $cNo ?: '-', 'HIGH', 'OPNAME_FREEZE_BLOCKED', $msg);
        http_response_code(423);
        echo json_encode([
            'success'     => false,
            'http_status' => 423,
            'error'       => 'OPNAME_FREEZE_ACTIVE',
            'message'     => $msg,
            'data'        => getInitialData($db)
        ]);
        exit;
    }
}

function readValidatedJsonInput($db) {
    $raw = json_decode(file_get_contents('php://input'), true) ?: [];
    $GLOBALS['PLB_RAW_ENVELOPE'] = $raw;
    if (isset($raw['header']) && isset($raw['payload']) && is_array($raw['header']) && is_array($raw['payload'])) {
        $hdr = $raw['header'];
        $payload = $raw['payload'];
        $keyId = trim((string)($hdr['key_id'] ?? ''));
        $ts = trim((string)($hdr['timestamp'] ?? ''));
        $nonce = trim((string)($hdr['nonce'] ?? ''));
        $sig = strtolower(trim((string)($hdr['signature'] ?? '')));
        $srcSys = strtoupper(trim((string)($hdr['source_system'] ?? '')));
        $dstSys = strtoupper(trim((string)($hdr['target_system'] ?? '')));
        $channel = trim((string)($hdr['channel'] ?? ''));
        $actionName = (string)($_GET['action'] ?? $_POST['action'] ?? '');
        $cNo = trim((string)($payload['container_no'] ?? ($payload['container_info']['container_no'] ?? '-')));

        $canonical = canonicalizePlbPayload($payload) . '|' . $ts . '|' . $nonce;
        $expected = hash_hmac('sha256', $canonical, PLB_HMAC_SECRET);

        if ($keyId !== 'PLB-CEISA4-CLIENT' || !$sig || !hash_equals($expected, $sig)) {
            $msg = 'KEAMANAN PAYLOAD DITOLAK (HTTP 403): Signature HMAC-SHA256 tidak valid atau data payload telah dimodifikasi!';
            logAuditDb(
                $db,
                'API SECURITY GATEWAY',
                $cNo ?: '-',
                'CRITICAL',
                'PAYLOAD_SIGNATURE_INVALID',
                "BLOKIR HTTP 403: Signature HMAC-SHA256 payload untuk [$cNo] tidak valid atau isi payload dimodifikasi (Tampered)!"
            );
            if ($srcSys && $dstSys) {
                logInterSystemEvent($db, $srcSys, $dstSys, 'SECURITY_HMAC_TAMPER_BLOCKED', $cNo ?: '-', "BLOKIR HTTP 403: Payload [$srcSys -> $dstSys] ditolak karena signature HMAC-SHA256 tidak cocok (Tampered).", ['header' => $hdr, 'payload' => $payload], 403);
            }
            $dlqCode = plbRecordDlqEvent($db, 'QUARANTINED', $channel ?: ($srcSys . '_TO_' . $dstSys), $actionName, $srcSys ?: 'GATEWAY', $dstSys ?: 'API', $cNo ?: '-', 'INVALID_PAYLOAD_SIGNATURE', 403, $raw, $msg);
            http_response_code(403);
            echo json_encode([
                'success'  => false,
                'dlq_code' => $dlqCode,
                'error'    => 'INVALID_PAYLOAD_SIGNATURE',
                'message'  => $msg,
                'payload_security' => [
                    'verified'        => false,
                    'tamper_detected' => true,
                    'algorithm'       => 'HMAC-SHA256',
                    'key_id'          => $keyId,
                    'nonce'           => $nonce
                ],
                'data' => getInitialData($db)
            ]);
            exit;
        }

        // UTC Epoch Timestamp Freshness Check (±300s) — required & consistent across WIB/UTC!
        if ($ts === '' || $nonce === '') {
            $dlqCode = plbRecordDlqEvent($db, 'QUARANTINED', $channel ?: ($srcSys . '_TO_' . $dstSys), $actionName, $srcSys ?: 'GATEWAY', $dstSys ?: 'API', $cNo ?: '-', 'MISSING_SECURITY_METADATA', 403, $raw, 'Header timestamp dan nonce wajib diisi pada amplop HMAC-SHA256.');
            http_response_code(403);
            echo json_encode([
                'success' => false,
                'dlq_code' => $dlqCode,
                'error'   => 'MISSING_SECURITY_METADATA',
                'message' => 'KEAMANAN PAYLOAD DITOLAK (HTTP 403): Header timestamp dan nonce wajib diisi pada amplop HMAC-SHA256!',
                'payload_security' => ['verified' => false, 'algorithm' => 'HMAC-SHA256'],
                'data' => getInitialData($db)
            ]);
            exit;
        }

        try {
            $dt = new DateTimeImmutable($ts, new DateTimeZone('UTC'));
            $deltaSec = abs(time() - $dt->getTimestamp());
            if ($deltaSec > 300) {
                $msg = "KEAMANAN PAYLOAD DITOLAK (HTTP 403): Timestamp UTC [$ts] kedaluwarsa (selisih {$deltaSec} detik > 300 detik)!";
                logAuditDb(
                    $db,
                    'API SECURITY GATEWAY',
                    $cNo ?: '-',
                    'HIGH',
                    'PAYLOAD_TIMESTAMP_EXPIRED',
                    "BLOKIR HTTP 403: Timestamp payload [$ts] kedaluwarsa (selisih {$deltaSec}s > 300s) untuk [$cNo]."
                );
                if ($srcSys && $dstSys) {
                    logInterSystemEvent($db, $srcSys, $dstSys, 'SECURITY_TIMESTAMP_EXPIRED', $cNo ?: '-', "BLOKIR HTTP 403: Timestamp payload [$ts] kedaluwarsa ({$deltaSec}s).", ['header' => $hdr], 403);
                }
                $dlqCode = plbRecordDlqEvent($db, 'QUARANTINED', $channel ?: ($srcSys . '_TO_' . $dstSys), $actionName, $srcSys ?: 'GATEWAY', $dstSys ?: 'API', $cNo ?: '-', 'PAYLOAD_TIMESTAMP_EXPIRED', 403, $raw, $msg);
                http_response_code(403);
                echo json_encode([
                    'success'  => false,
                    'dlq_code' => $dlqCode,
                    'error'    => 'PAYLOAD_TIMESTAMP_EXPIRED',
                    'message'  => $msg,
                    'payload_security' => [
                        'verified'  => false,
                        'expired'   => true,
                        'algorithm' => 'HMAC-SHA256',
                        'timestamp' => $ts,
                        'nonce'     => $nonce
                    ],
                    'data' => getInitialData($db)
                ]);
                exit;
            }
        } catch (Exception $e) {
            $dlqCode = plbRecordDlqEvent($db, 'QUARANTINED', $channel ?: ($srcSys . '_TO_' . $dstSys), $actionName, $srcSys ?: 'GATEWAY', $dstSys ?: 'API', $cNo ?: '-', 'INVALID_PAYLOAD_TIMESTAMP', 403, $raw, "Format timestamp [$ts] tidak valid.");
            http_response_code(403);
            echo json_encode([
                'success' => false,
                'dlq_code' => $dlqCode,
                'error'   => 'INVALID_PAYLOAD_TIMESTAMP',
                'message' => "KEAMANAN PAYLOAD DITOLAK (HTTP 403): Format timestamp [$ts] tidak valid!",
                'payload_security' => ['verified' => false, 'algorithm' => 'HMAC-SHA256'],
                'data' => getInitialData($db)
            ]);
            exit;
        }

        // Anti-Replay Attack Nonce Check (persisted in MySQL api_used_nonces)
        if ($nonce !== '') {
            try {
                $db->exec("DELETE FROM `api_used_nonces` WHERE `created_at` < (NOW() - INTERVAL 15 MINUTE)");
                $chkN = $db->prepare("SELECT `nonce`, `action_name`, `created_at` FROM `api_used_nonces` WHERE `nonce` = :n LIMIT 1");
                $chkN->execute([':n' => $nonce]);
                $dup = $chkN->fetch();
                if ($dup) {
                    $msg = "KEAMANAN ANTI-REPLAY DITOLAK (HTTP 403): Nonce [$nonce] sudah pernah dipakai sebelumnya! Pengiriman ulang amplop (Replay Attack) diblokir.";
                    logAuditDb(
                        $db,
                        'API SECURITY GATEWAY',
                        $cNo ?: '-',
                        'CRITICAL',
                        'REPLAY_ATTACK_DETECTED',
                        "BLOKIR HTTP 403 (ANTI-REPLAY): Nonce [$nonce] sudah pernah digunakan sebelumnya pada {$dup['created_at']} (action: {$dup['action_name']}). Permintaan duplikat diblokir!"
                    );
                    if ($srcSys && $dstSys) {
                        logInterSystemEvent($db, $srcSys, $dstSys, 'SECURITY_REPLAY_ATTACK_BLOCKED', $cNo ?: '-', "BLOKIR HTTP 403 (ANTI-REPLAY): Nonce [$nonce] terdeteksi digunakan ulang pada jalur [$srcSys -> $dstSys]!", ['nonce' => $nonce, 'original_action' => $dup['action_name'], 'original_time' => $dup['created_at']], 403);
                    }
                    $dlqCode = plbRecordDlqEvent($db, 'QUARANTINED', $channel ?: ($srcSys . '_TO_' . $dstSys), $actionName, $srcSys ?: 'GATEWAY', $dstSys ?: 'API', $cNo ?: '-', 'REPLAY_ATTACK_DETECTED', 403, $raw, $msg);
                    http_response_code(403);
                    echo json_encode([
                        'success'  => false,
                        'dlq_code' => $dlqCode,
                        'error'    => 'REPLAY_ATTACK_DETECTED',
                        'message'  => $msg,
                        'payload_security' => [
                            'verified'        => false,
                            'replay_detected' => true,
                            'algorithm'       => 'HMAC-SHA256',
                            'key_id'          => $keyId,
                            'nonce'           => $nonce,
                            'first_used_at'   => $dup['created_at']
                        ],
                        'data' => getInitialData($db)
                    ]);
                    exit;
                }
                $db->prepare("INSERT INTO `api_used_nonces` (`nonce`, `action_name`) VALUES (:n, :a)")
                   ->execute([':n' => $nonce, ':a' => substr($actionName, 0, 60)]);
            } catch (Exception $e) {
                // Non-fatal if table unavailable
            }
        }

        $GLOBALS['PLB_PAYLOAD_SECURITY'] = [
            'verified'             => true,
            'anti_replay_verified' => ($nonce !== ''),
            'algorithm'            => 'HMAC-SHA256',
            'key_id'               => $keyId,
            'nonce'                => $nonce,
            'timestamp'            => $ts,
            'channel'              => $channel ?: null,
            'source_system'        => $srcSys ?: null,
            'target_system'        => $dstSys ?: null,
            'signature_prefix'     => substr($expected, 0, 16) . '...'
        ];
        return $payload;
    }

    $GLOBALS['PLB_PAYLOAD_SECURITY'] = [
        'verified'  => false,
        'algorithm' => 'LEGACY_JSON'
    ];
    return $raw;
}

function plbProcessWmsToTmsExchange($db, $input, $sec = [], $bypassBcp = false) {
    $srcSys = strtoupper((string)($sec['source_system'] ?? ''));
    $dstSys = strtoupper((string)($sec['target_system'] ?? ''));
    $rawEnv = $GLOBALS['PLB_RAW_ENVELOPE'] ?? $input;
    $containerNo = strtoupper(trim((string)($input['container_no'] ?? ($input['container_info']['container_no'] ?? ''))));

    if ($srcSys !== '' && $dstSys !== '' && ($srcSys !== 'WMS' || $dstSys !== 'TMS')) {
        $msg = "PELANGGARAN ARSITEKTUR 4-SISTEM: Hanya WMS yang berwenang mengirim perintah dispatch ke TMS (bukan {$srcSys} -> {$dstSys})!";
        logInterSystemEvent($db, $srcSys, $dstSys, 'ARCHITECTURE_BOUNDARY_VIOLATION', $containerNo ?: '-', $msg, $input, 422);
        $dlqCode = plbRecordDlqEvent($db, 'QUARANTINED', 'WMS_TO_TMS', 'exchange_wms_to_tms', $srcSys, $dstSys, $containerNo ?: '-', 'ARCHITECTURE_BOUNDARY_VIOLATION', 422, $rawEnv, $msg);
        return [
            'http_status' => 422,
            'body' => [
                'success' => false, 'http_status' => 422, 'dlq_code' => $dlqCode,
                'error'   => 'ARCHITECTURE_BOUNDARY_VIOLATION',
                'message' => $msg,
                'payload_security' => $sec,
                'data'    => getInitialData($db)
            ]
        ];
    }

    if (!$containerNo) {
        $msg = 'container_no wajib diisi pada payload WMS -> TMS!';
        $dlqCode = plbRecordDlqEvent($db, 'QUARANTINED', 'WMS_TO_TMS', 'exchange_wms_to_tms', 'WMS', 'TMS', '-', 'MISSING_CONTAINER', 422, $rawEnv, $msg);
        return ['http_status' => 422, 'body' => ['success' => false, 'http_status' => 422, 'dlq_code' => $dlqCode, 'error' => 'MISSING_CONTAINER', 'message' => $msg, 'data' => getInitialData($db)]];
    }

    if (!$bypassBcp) {
        $netMode = strtoupper(getSystemSetting($db, 'network_sim_mode', 'NORMAL'));
        if ($netMode === 'OFFLINE_BCP' || ($netMode === 'SERVER_LAG' && (!empty($input['surge_test']) || !empty($input['bcp_buffer'])))) {
            $msg = "MODE BCP ($netMode — HTTP 202 BUFFERED): Perintah WMS -> TMS untuk [$containerNo] diamankan ke Buffer Store-and-Forward (antrean offline anti-loss).";
            $dlqCode = plbRecordDlqEvent($db, 'BUFFERED', 'WMS_TO_TMS', 'exchange_wms_to_tms', 'WMS', 'TMS', $containerNo, 'BCP_STORE_AND_FORWARD', 202, $rawEnv, $msg);
            logAuditDb($db, 'BCP STORE-AND-FORWARD', $containerNo, 'MEDIUM', 'BCP_BUFFERED_202', $msg . " [$dlqCode]");
            return [
                'http_status' => 202,
                'body' => [
                    'success' => true, 'buffered' => true, 'http_status' => 202, 'dlq_code' => $dlqCode,
                    'channel' => 'WMS_TO_TMS', 'network_sim_mode' => $netMode,
                    'message' => $msg, 'payload_security' => $sec, 'data' => getInitialData($db)
                ]
            ];
        }
        if ($netMode === 'SERVER_LAG') {
            $msg = "TMS LINK LATENCY / TIMEOUT (HTTP 503): Koneksi WMS -> TMS untuk [$containerNo] melambat/putus pada mode SERVER_LAG. Paket masuk Dead Letter Queue.";
            $dlqCode = plbRecordDlqEvent($db, 'QUARANTINED', 'WMS_TO_TMS', 'exchange_wms_to_tms', 'WMS', 'TMS', $containerNo, 'TMS_GATEWAY_TIMEOUT_503', 503, $rawEnv, $msg);
            logInterSystemEvent($db, 'WMS', 'TMS', 'WMS_TO_TMS_TIMEOUT_503', $containerNo, $msg, ['http_status' => 503, 'dlq_code' => $dlqCode], 503);
            logAuditDb($db, 'WMS -> TMS GATEWAY', $containerNo, 'HIGH', 'WMS_TO_TMS_TIMEOUT_503', $msg);
            return [
                'http_status' => 503,
                'body' => [
                    'success' => false, 'http_status' => 503, 'dlq_code' => $dlqCode,
                    'channel' => 'WMS_TO_TMS', 'error' => 'TMS_GATEWAY_TIMEOUT_503',
                    'message' => $msg, 'payload_security' => $sec, 'data' => getInitialData($db)
                ]
            ];
        }
    }

    $cSt = $db->prepare("SELECT * FROM `containers` WHERE `container_no` = :cn LIMIT 1");
    $cSt->execute([':cn' => $containerNo]);
    $cnt = $cSt->fetch();
    if (!$cnt) {
        return ['http_status' => 404, 'body' => ['success' => false, 'http_status' => 404, 'error' => 'CONTAINER_NOT_FOUND', 'message' => "Kontainer [$containerNo] tidak ditemukan di master tabel containers!", 'data' => getInitialData($db)]];
    }

    $flowType = strtoupper((string)($cnt['flow_type'] ?: 'INBOUND'));
    $opType = strtoupper(trim((string)($input['operation_type'] ?? ($flowType === 'OUTBOUND' ? 'OUTBOUND_YARD_TO_VESSEL_STS' : 'INBOUND_YARD_TO_GATE_OUT'))));
    $completeNow = !empty($input['complete_trip_now']);
    $tmsReq = is_array($input['tms_request'] ?? null) ? $input['tms_request'] : [];
    $wmsSlotIn = is_array($input['wms_slot'] ?? null) ? $input['wms_slot'] : [];
    $requestedTruckId = strtoupper(trim((string)($tmsReq['requested_truck_id'] ?? ($input['truck_id'] ?? ''))));
    if ($requestedTruckId === 'AUTO' || $requestedTruckId === '-') $requestedTruckId = '';

    $requiredCategory = in_array($opType, ['INBOUND_DISCHARGE_TO_YARD', 'OUTBOUND_YARD_TO_VESSEL_STS'], true)
        ? 'INTERNAL_YARD'
        : 'EXTERNAL_TMS';

    if ($flowType === 'INBOUND') {
        $ms = $db->prepare("SELECT * FROM `inbound_manifest` WHERE `container_no` = :cn LIMIT 1");
        $ms->execute([':cn' => $containerNo]);
        $mRow = $ms->fetch();
    } else {
        $ms = $db->prepare("SELECT * FROM `outbound_exports` WHERE `container_no` = :cn LIMIT 1");
        $ms->execute([':cn' => $containerNo]);
        $mRow = $ms->fetch();
    }

    $currSlotCode = strtoupper(trim((string)($cnt['yard_slot_code'] ?: ($mRow['yard_slot'] ?? ''))));
    $targetSlotCode = strtoupper(trim((string)($wmsSlotIn['slot_code'] ?? $currSlotCode)));
    $vesselSlotCode = strtoupper(trim((string)($wmsSlotIn['vessel_slot_code'] ?? '')));

    $slotGeo = null;
    $lookupSlot = ($opType === 'INBOUND_DISCHARGE_TO_YARD' || $opType === 'OUTBOUND_GATE_IN_TO_YARD')
        ? ($targetSlotCode && $targetSlotCode !== '-' ? $targetSlotCode : $currSlotCode)
        : ($currSlotCode && $currSlotCode !== '-' ? $currSlotCode : $targetSlotCode);
    if ($lookupSlot && $lookupSlot !== '-' && strpos($lookupSlot, 'KAPAL') === false && $lookupSlot !== 'RELEASED') {
        $gs = $db->prepare("SELECT * FROM `yard_slots` WHERE `slot_code` = :sc LIMIT 1");
        $gs->execute([':sc' => $lookupSlot]);
        $slotGeo = $gs->fetch();
    }

    $containerInfo = [
        'container_no'    => $containerNo,
        'flow_type'       => $flowType,
        'owner_company'   => $cnt['owner_company'] ?: ($flowType === 'OUTBOUND' ? ($mRow['exporter'] ?? '-') : ($mRow['importer'] ?? '-')),
        'commodity'       => $cnt['commodity'] ?: ($mRow['commodity'] ?? 'General Cargo'),
        'gross_weight_kg' => (int)($cnt['gross_weight_kg'] ?: ($mRow['actual_weight_kg'] ?? 18500)),
        'size_teu'        => '40FT',
        'eseal_id'        => $cnt['eseal_id'] ?: ($mRow['eseal_id'] ?? '-'),
        'eseal_status'    => normalizeContainerEsealStatus($cnt['eseal_status'] ?: ($mRow['eseal_status'] ?? ''), $flowType)
    ];

    $wmsSlotObj = [
        'slot_code'        => $slotGeo ? $slotGeo['slot_code'] : ($lookupSlot ?: '-'),
        'block'            => $slotGeo ? $slotGeo['block_name'] : ($lookupSlot ? substr($lookupSlot, 0, 1) : '-'),
        'rtg_code'         => $slotGeo ? $slotGeo['rtg_code'] : '-',
        'bay_no'           => $slotGeo ? (int)$slotGeo['bay_no'] : 0,
        'row_no'           => $slotGeo ? (int)$slotGeo['row_no'] : 0,
        'tier_no'          => $slotGeo ? (int)$slotGeo['tier_no'] : 0,
        'world_x'          => $slotGeo ? (float)$slotGeo['world_x'] : 0.0,
        'world_y'          => $slotGeo ? (float)$slotGeo['world_y'] : 0.0,
        'world_z'          => $slotGeo ? (float)$slotGeo['world_z'] : 0.0,
        'vessel_slot_code' => $vesselSlotCode ?: null
    ];

    if ($requestedTruckId !== '') {
        $tsq = $db->prepare("SELECT * FROM `tms_trucks` WHERE `truck_id` = :tid LIMIT 1");
        $tsq->execute([':tid' => $requestedTruckId]);
        $reqTrk = $tsq->fetch();
        if (!$reqTrk) {
            return ['http_status' => 404, 'body' => ['success' => false, 'http_status' => 404, 'error' => 'TRUCK_NOT_FOUND', 'message' => "Armada truk [$requestedTruckId] tidak ditemukan di database TMS!", 'payload_security' => $sec, 'data' => getInitialData($db)]];
        }
        if ($reqTrk['truck_category'] !== $requiredCategory) {
            $msg = "ATURAN PEMISAHAN ARMADA TMS DITOLAK (HTTP 422): Operasi [$opType] mewajibkan truk kategori [$requiredCategory], namun truk [{$reqTrk['truck_id']} / {$reqTrk['plate_no']}] berjenis [{$reqTrk['truck_category']}]!";
            logInterSystemEvent($db, 'WMS', 'TMS', 'WMS_TO_TMS_CATEGORY_MISMATCH', $containerNo, $msg, ['operation_type' => $opType, 'required_category' => $requiredCategory, 'requested_truck' => $reqTrk, 'container_info' => $containerInfo, 'wms_slot' => $wmsSlotObj], 422);
            logAuditDb($db, 'TMS DISPATCH VALIDATOR', $containerNo, 'HIGH', 'TRUCK_CATEGORY_MISMATCH', $msg);
            $dlqCode = plbRecordDlqEvent($db, 'QUARANTINED', 'WMS_TO_TMS', 'exchange_wms_to_tms', 'WMS', 'TMS', $containerNo, 'TRUCK_CATEGORY_MISMATCH', 422, $rawEnv, $msg);
            return [
                'http_status' => 422,
                'body' => [
                    'success' => false, 'http_status' => 422, 'dlq_code' => $dlqCode,
                    'error' => 'TRUCK_CATEGORY_MISMATCH', 'message' => $msg,
                    'required_category' => $requiredCategory,
                    'requested_truck' => ['truck_id' => $reqTrk['truck_id'], 'plate_no' => $reqTrk['plate_no'], 'truck_category' => $reqTrk['truck_category']],
                    'container_info' => $containerInfo, 'wms_slot' => $wmsSlotObj,
                    'payload_security' => $sec, 'data' => getInitialData($db)
                ]
            ];
        }
        if ($reqTrk['status'] !== 'AVAILABLE' && $reqTrk['assigned_container_no'] !== $containerNo) {
            $msg = "TRUK SEDANG SIBUK (HTTP 409): Armada [{$reqTrk['truck_id']} / {$reqTrk['plate_no']}] berstatus [{$reqTrk['status']}] untuk kontainer [{$reqTrk['assigned_container_no']}].";
            logInterSystemEvent($db, 'WMS', 'TMS', 'WMS_TO_TMS_TRUCK_BUSY', $containerNo, $msg, ['requested_truck' => $reqTrk], 409);
            return [
                'http_status' => 409,
                'body' => ['success' => false, 'http_status' => 409, 'error' => 'TRUCK_BUSY', 'message' => $msg, 'payload_security' => $sec, 'data' => getInitialData($db)]
            ];
        }
    }

    if ($opType === 'INBOUND_YARD_TO_GATE_OUT') {
        $ceisaUp = strtoupper((string)($mRow['ceisa_status'] ?? $cnt['customs_status'] ?? ''));
        if ($ceisaUp !== 'SPPB_HIJAU' || $containerInfo['eseal_status'] !== 'UNLOCKED') {
            $msg = "PRASYARAT GATE-OUT BELUM TERPENUHI (HTTP 422): Kontainer [$containerNo] berstatus CEISA=[$ceisaUp] & E-Seal=[{$containerInfo['eseal_status']}]. Wajib SPPB_HIJAU dan E-Seal UNLOCKED!";
            logInterSystemEvent($db, 'WMS', 'TMS', 'WMS_TO_TMS_PREREQUISITE_FAILED', $containerNo, $msg, ['ceisa_status' => $ceisaUp, 'eseal_status' => $containerInfo['eseal_status']], 422);
            $dlqCode = plbRecordDlqEvent($db, 'QUARANTINED', 'WMS_TO_TMS', 'exchange_wms_to_tms', 'WMS', 'TMS', $containerNo, 'CUSTOMS_OR_ESEAL_NOT_READY', 422, $rawEnv, $msg);
            return ['http_status' => 422, 'body' => ['success' => false, 'http_status' => 422, 'dlq_code' => $dlqCode, 'error' => 'CUSTOMS_OR_ESEAL_NOT_READY', 'message' => $msg, 'container_info' => $containerInfo, 'wms_slot' => $wmsSlotObj, 'payload_security' => $sec, 'data' => getInitialData($db)]];
        }
        if (getSystemSetting($db, 'require_erp_payment', '0') === '1') {
            $invChk = $db->prepare("SELECT `invoice_no`, `payment_status`, `total_idr` FROM `erp_billing` WHERE `container_no` = :cn LIMIT 1");
            $invChk->execute([':cn' => $containerNo]);
            $invRow = $invChk->fetch();
            if ($invRow && $invRow['payment_status'] !== 'PAID') {
                $msg = "KEBIJAKAN ERP AKTIF (HTTP 402): Invoice [{$invRow['invoice_no']}] (Rp " . number_format((int)$invRow['total_idr'], 0, ',', '.') . ") berstatus UNPAID! Lunasi tagihan ERP sebelum WMS menugaskan truk Gate-Out.";
                logInterSystemEvent($db, 'ERP', 'WMS', 'ERP_GATE_OUT_BLOCKED_UNPAID', $containerNo, $msg, $invRow, 402);
                return ['http_status' => 402, 'body' => ['success' => false, 'http_status' => 402, 'error' => 'ERP_INVOICE_UNPAID', 'message' => $msg, 'invoice' => $invRow, 'payload_security' => $sec, 'data' => getInitialData($db)]];
            }
        }
        if ($completeNow) {
            $rmChk = checkStackRemovalAllowed($db, $containerNo);
            if (!$rmChk['ok']) {
                $dlqCode = plbRecordDlqEvent($db, 'QUARANTINED', 'WMS_TO_TMS', 'exchange_wms_to_tms', 'WMS', 'TMS', $containerNo, $rmChk['error'], 422, $rawEnv, $rmChk['message']);
                return ['http_status' => 422, 'body' => ['success' => false, 'http_status' => 422, 'dlq_code' => $dlqCode, 'error' => $rmChk['error'], 'message' => $rmChk['message'], 'payload_security' => $sec, 'data' => getInitialData($db)]];
            }
        }
    } elseif ($opType === 'OUTBOUND_YARD_TO_VESSEL_STS') {
        $outNpeUp = strtoupper((string)($mRow['npe_status'] ?? $cnt['customs_status'] ?? ''));
        if (!in_array($outNpeUp, ['NPE_ISSUED', 'EXPORTED'], true)) {
            $msg = "PRASYARAT NPE EKSPOR BELUM TERPENUHI (HTTP 422): Kontainer ekspor [$containerNo] masih berstatus pabean [$outNpeUp]. Wajib terbit NPE (NPE_ISSUED) sebelum dimuat ke STS-02!";
            logInterSystemEvent($db, 'WMS', 'TMS', 'WMS_TO_TMS_NPE_NOT_ISSUED', $containerNo, $msg, ['npe_status' => $outNpeUp], 422);
            $dlqCode = plbRecordDlqEvent($db, 'QUARANTINED', 'WMS_TO_TMS', 'exchange_wms_to_tms', 'WMS', 'TMS', $containerNo, 'CUSTOMS_NPE_NOT_ISSUED', 422, $rawEnv, $msg);
            return ['http_status' => 422, 'body' => ['success' => false, 'http_status' => 422, 'dlq_code' => $dlqCode, 'error' => 'CUSTOMS_NPE_NOT_ISSUED', 'message' => $msg, 'container_info' => $containerInfo, 'wms_slot' => $wmsSlotObj, 'payload_security' => $sec, 'data' => getInitialData($db)]];
        }
        if ($containerInfo['eseal_status'] !== 'LOCKED') {
            $msg = "PRASYARAT MUAT KAPAL BELUM TERPENUHI (HTTP 422): Kontainer ekspor [$containerNo] berstatus E-Seal=[{$containerInfo['eseal_status']}]. Wajib disegel LOCKED oleh Bea Cukai sebelum dimuat ke STS-02!";
            logInterSystemEvent($db, 'WMS', 'TMS', 'WMS_TO_TMS_ESEAL_UNSEALED', $containerNo, $msg, ['eseal_status' => $containerInfo['eseal_status']], 422);
            $dlqCode = plbRecordDlqEvent($db, 'QUARANTINED', 'WMS_TO_TMS', 'exchange_wms_to_tms', 'WMS', 'TMS', $containerNo, 'ESEAL_NOT_LOCKED_BY_CUSTOMS', 422, $rawEnv, $msg);
            return ['http_status' => 422, 'body' => ['success' => false, 'http_status' => 422, 'dlq_code' => $dlqCode, 'error' => 'ESEAL_NOT_LOCKED_BY_CUSTOMS', 'message' => $msg, 'container_info' => $containerInfo, 'wms_slot' => $wmsSlotObj, 'payload_security' => $sec, 'data' => getInitialData($db)]];
        }
        if (!$vesselSlotCode) {
            $freeVs = $db->query("SELECT `slot_code` FROM `vessel_slots` WHERE `slot_status` = 'EMPTY' ORDER BY `bay_no` ASC, `row_no` ASC LIMIT 1")->fetchColumn();
            $vesselSlotCode = $freeVs ?: 'BAY1-S1';
            $wmsSlotObj['vessel_slot_code'] = $vesselSlotCode;
        }
        $vsChk = $db->prepare("SELECT * FROM `vessel_slots` WHERE `slot_code` = :sc LIMIT 1");
        $vsChk->execute([':sc' => $vesselSlotCode]);
        $vsRow = $vsChk->fetch();
        if (!$vsRow || ($vsRow['slot_status'] !== 'EMPTY' && $vsRow['container_no'] !== $containerNo)) {
            $msg = "SLOT DEK KAPAL TERISI / TIDAK VALID (HTTP 409): Slot kapal [$vesselSlotCode] tidak tersedia untuk pemuatan [$containerNo]!";
            logInterSystemEvent($db, 'WMS', 'TMS', 'WMS_TO_TMS_VESSEL_SLOT_CONFLICT', $containerNo, $msg, ['vessel_slot_code' => $vesselSlotCode], 409);
            return ['http_status' => 409, 'body' => ['success' => false, 'http_status' => 409, 'error' => 'VESSEL_SLOT_OCCUPIED', 'message' => $msg, 'payload_security' => $sec, 'data' => getInitialData($db)]];
        }
        if (getSystemSetting($db, 'require_erp_payment', '0') === '1') {
            $invChk = $db->prepare("SELECT `invoice_no`, `payment_status`, `total_idr` FROM `erp_billing` WHERE `container_no` = :cn LIMIT 1");
            $invChk->execute([':cn' => $containerNo]);
            $invRow = $invChk->fetch();
            if ($invRow && $invRow['payment_status'] !== 'PAID') {
                $msg = "KEBIJAKAN ERP AKTIF (HTTP 402): Invoice [{$invRow['invoice_no']}] (Rp " . number_format((int)$invRow['total_idr'], 0, ',', '.') . ") berstatus UNPAID! Lunasi tagihan ERP sebelum memuat ke kapal.";
                logInterSystemEvent($db, 'ERP', 'WMS', 'ERP_LOADING_BLOCKED_UNPAID', $containerNo, $msg, $invRow, 402);
                return ['http_status' => 402, 'body' => ['success' => false, 'http_status' => 402, 'error' => 'ERP_INVOICE_UNPAID', 'message' => $msg, 'invoice' => $invRow, 'payload_security' => $sec, 'data' => getInitialData($db)]];
            }
        }
        if ($completeNow) {
            $rmChk = checkStackRemovalAllowed($db, $containerNo);
            if (!$rmChk['ok']) {
                $dlqCode = plbRecordDlqEvent($db, 'QUARANTINED', 'WMS_TO_TMS', 'exchange_wms_to_tms', 'WMS', 'TMS', $containerNo, $rmChk['error'], 422, $rawEnv, $rmChk['message']);
                return ['http_status' => 422, 'body' => ['success' => false, 'http_status' => 422, 'dlq_code' => $dlqCode, 'error' => $rmChk['error'], 'message' => $rmChk['message'], 'payload_security' => $sec, 'data' => getInitialData($db)]];
            }
        }
    } elseif ($completeNow && in_array($opType, ['INBOUND_DISCHARGE_TO_YARD', 'OUTBOUND_GATE_IN_TO_YARD'], true)) {
        $targetBlk = ($opType === 'OUTBOUND_GATE_IN_TO_YARD') ? 'C' : 'A';
        $preDestSlot = ($targetSlotCode && $targetSlotCode !== '-') ? $targetSlotCode : (findNextValidWmsSlot($db, $targetBlk, $containerNo, '40FT') ?: ($targetBlk . '1-1'));
        $valPreSlot = validateWmsSlotPlacement($db, $preDestSlot, $containerNo, '40FT', false);
        if (!$valPreSlot['ok']) {
            logInterSystemEvent($db, 'WMS', 'TMS', 'WMS_TO_TMS_INVALID_YARD_SLOT', $containerNo, $valPreSlot['message'], ['slot_code' => $preDestSlot, 'error' => $valPreSlot['error']], 422);
            $dlqCode = plbRecordDlqEvent($db, 'QUARANTINED', 'WMS_TO_TMS', 'exchange_wms_to_tms', 'WMS', 'TMS', $containerNo, $valPreSlot['error'], 422, $rawEnv, $valPreSlot['message']);
            return ['http_status' => 422, 'body' => ['success' => false, 'http_status' => 422, 'dlq_code' => $dlqCode, 'error' => $valPreSlot['error'], 'message' => $valPreSlot['message'], 'container_info' => $containerInfo, 'wms_slot' => $wmsSlotObj, 'payload_security' => $sec, 'data' => getInitialData($db)]];
        }
        $targetSlotCode = $preDestSlot;
        $wmsSlotObj['slot_code'] = $preDestSlot;
    }

    $defaultPickup = ($opType === 'INBOUND_DISCHARGE_TO_YARD') ? 'DERMAGA_STS_01'
        : (($opType === 'OUTBOUND_GATE_IN_TO_YARD') ? 'GATE_IN_SCANNER' : ('YARD_' . ($wmsSlotObj['slot_code'] ?: 'BLOK')));
    $defaultDropoff = ($opType === 'INBOUND_YARD_TO_GATE_OUT') ? 'GATE_OUT_CUSTOMER'
        : (($opType === 'OUTBOUND_YARD_TO_VESSEL_STS') ? ('DERMAGA_STS_02_' . $vesselSlotCode) : ('YARD_' . ($wmsSlotObj['slot_code'] ?: ($flowType === 'OUTBOUND' ? 'C1-1' : 'A1-1'))));
    $pickupPt = trim((string)($tmsReq['pickup_point'] ?? $defaultPickup)) ?: $defaultPickup;
    $dropoffPt = trim((string)($tmsReq['dropoff_point'] ?? $defaultDropoff)) ?: $defaultDropoff;

    $assignedTrk = assignTmsTruck($db, $requiredCategory, $requestedTruckId ?: null, $containerNo, $flowType, $pickupPt, $dropoffPt, $wmsSlotObj['slot_code'], 'ON_TRIP');
    if (!$assignedTrk) {
        return ['http_status' => 409, 'body' => ['success' => false, 'http_status' => 409, 'error' => 'NO_TRUCK_AVAILABLE', 'message' => "Tidak ada truk kategori [$requiredCategory] yang tersedia di TMS saat ini!", 'payload_security' => $sec, 'data' => getInitialData($db)]];
    }

    $richSpkPayload = [
        'order_code'     => $assignedTrk['order_code'],
        'channel'        => 'WMS_TO_TMS',
        'operation_type' => $opType,
        'container_info' => $containerInfo,
        'wms_slot'       => $wmsSlotObj,
        'tms_assignment' => [
            'truck_id'       => $assignedTrk['truck_id'],
            'plate_no'       => $assignedTrk['plate_no'],
            'driver_name'    => $assignedTrk['driver_name'],
            'truck_category' => $requiredCategory,
            'pickup_point'   => $pickupPt,
            'dropoff_point'  => $dropoffPt
        ],
        'timestamp'      => date('c')
    ];
    $db->prepare("UPDATE `truck_dispatch_orders` SET `payload_json` = :pj WHERE `order_code` = :oc")
       ->execute([':pj' => json_encode($richSpkPayload), ':oc' => $assignedTrk['order_code']]);
    $db->prepare("UPDATE `inter_system_logs` SET `payload_json` = :pj WHERE `source_system` = 'WMS' AND `target_system` = 'TMS' AND `container_no` = :cn ORDER BY `id` DESC LIMIT 1")
       ->execute([':pj' => json_encode($richSpkPayload), ':cn' => $containerNo]);

    $cascadeHops = [[
        'hop'    => 1,
        'route'  => 'WMS → TMS',
        'event'  => 'WMS_TO_TMS_DISPATCH_TRUCK',
        'status' => 200,
        'detail' => "SPK {$assignedTrk['order_code']}: Truk {$assignedTrk['truck_id']} ({$assignedTrk['plate_no']} / $requiredCategory) ditugaskan untuk $containerNo ({$containerInfo['commodity']}, {$containerInfo['gross_weight_kg']} KG) di Lot [{$wmsSlotObj['slot_code']}]."
    ]];

    if ($completeNow) {
        if ($opType === 'INBOUND_YARD_TO_GATE_OUT') {
            freeWmsSlotForContainer($db, $containerNo);
            $db->prepare("UPDATE `inbound_manifest` SET `current_stage` = 5, `yard_slot` = 'GATE-OUT', `tms_truck_id` = :tid, `tms_truck_plate` = :pl, `tms_driver_name` = :drv, `bottleneck_note` = 'Selesai (COMPLETED — Gate-Out via JSON WMS->TMS)' WHERE `container_no` = :cn")
               ->execute([':tid' => $assignedTrk['truck_id'], ':pl' => $assignedTrk['plate_no'], ':drv' => $assignedTrk['driver_name'], ':cn' => $containerNo]);
            $db->prepare("UPDATE `containers` SET `location_state` = 'GATE_OUT', `yard_slot_code` = NULL, `assigned_truck_id` = :tid, `current_stage` = 5 WHERE `container_no` = :cn")
               ->execute([':tid' => $assignedTrk['truck_id'], ':cn' => $containerNo]);
            releaseTmsTruck($db, $containerNo, 'EXTERNAL_TMS', 'POOL_TMS_GATE');
        } elseif ($opType === 'OUTBOUND_YARD_TO_VESSEL_STS') {
            freeWmsSlotForContainer($db, $containerNo);
            $db->prepare("UPDATE `vessel_slots` SET `container_no` = NULL, `slot_status` = 'EMPTY', `loaded_at` = NULL WHERE `container_no` = :cn")
               ->execute([':cn' => $containerNo]);
            $db->prepare("UPDATE `vessel_slots` SET `container_no` = :cn, `slot_status` = 'OCCUPIED', `loaded_at` = NOW() WHERE `slot_code` = :sc")
               ->execute([':cn' => $containerNo, ':sc' => $vesselSlotCode]);
            $db->prepare("UPDATE `outbound_exports` SET `current_stage` = 5, `npe_status` = 'EXPORTED', `yard_slot` = :ys, `internal_truck_id` = :tid WHERE `container_no` = :cn")
               ->execute([':ys' => "KAPAL ($vesselSlotCode)", ':tid' => $assignedTrk['truck_id'], ':cn' => $containerNo]);
            $db->prepare("UPDATE `containers` SET `location_state` = 'SHIPPED', `yard_slot_code` = NULL, `internal_truck_id` = :tid, `customs_status` = 'EXPORTED', `current_stage` = 5 WHERE `container_no` = :cn")
               ->execute([':tid' => $assignedTrk['truck_id'], ':cn' => $containerNo]);
            releaseTmsTruck($db, $containerNo, 'INTERNAL_YARD', 'POOL_DERMAGA');
        } elseif ($opType === 'INBOUND_DISCHARGE_TO_YARD') {
            $destSlot = ($targetSlotCode && $targetSlotCode !== '-') ? $targetSlotCode : (findNextValidWmsSlot($db, 'A', $containerNo, '40FT') ?: 'A1-1');
            $valS = validateWmsSlotPlacement($db, $destSlot, $containerNo, '40FT', false);
            if ($valS['ok']) {
                freeWmsSlotForContainer($db, $containerNo);
                occupyWmsSlot($db, $destSlot, $containerNo, 'INBOUND', 'INBOUND');
                $db->prepare("UPDATE `inbound_manifest` SET `current_stage` = GREATEST(`current_stage`, 3), `rfid_status` = 'MATCHED', `yard_slot` = :ys, `internal_truck_id` = :tid WHERE `container_no` = :cn")
                   ->execute([':ys' => $destSlot, ':tid' => $assignedTrk['truck_id'], ':cn' => $containerNo]);
                $db->prepare("UPDATE `containers` SET `location_state` = 'IN_YARD', `yard_slot_code` = :ys, `internal_truck_id` = :tid, `current_stage` = GREATEST(`current_stage`, 3) WHERE `container_no` = :cn")
                   ->execute([':ys' => $destSlot, ':tid' => $assignedTrk['truck_id'], ':cn' => $containerNo]);
                $wmsSlotObj['slot_code'] = $destSlot;
            }
            releaseTmsTruck($db, $containerNo, 'INTERNAL_YARD', 'POOL_YARD_A');
        } elseif ($opType === 'OUTBOUND_GATE_IN_TO_YARD') {
            $destSlot = ($targetSlotCode && $targetSlotCode !== '-') ? $targetSlotCode : (findNextValidWmsSlot($db, 'C', $containerNo, '40FT') ?: 'C1-1');
            $valS = validateWmsSlotPlacement($db, $destSlot, $containerNo, '40FT', false);
            if ($valS['ok']) {
                freeWmsSlotForContainer($db, $containerNo);
                occupyWmsSlot($db, $destSlot, $containerNo, 'OUTBOUND', 'EXPORT_READY');
                $db->prepare("UPDATE `outbound_exports` SET `current_stage` = GREATEST(`current_stage`, 2), `yard_slot` = :ys, `tms_truck_id` = :tid, `tms_truck_plate` = :pl, `tms_driver_name` = :drv WHERE `container_no` = :cn")
                   ->execute([':ys' => $destSlot, ':tid' => $assignedTrk['truck_id'], ':pl' => $assignedTrk['plate_no'], ':drv' => $assignedTrk['driver_name'], ':cn' => $containerNo]);
                $db->prepare("UPDATE `containers` SET `location_state` = 'IN_YARD', `yard_slot_code` = :ys, `assigned_truck_id` = :tid, `current_stage` = GREATEST(`current_stage`, 2) WHERE `container_no` = :cn")
                   ->execute([':ys' => $destSlot, ':tid' => $assignedTrk['truck_id'], ':cn' => $containerNo]);
                $wmsSlotObj['slot_code'] = $destSlot;
            }
            releaseTmsTruck($db, $containerNo, 'EXTERNAL_TMS', 'POOL_TMS_GATE');
        }
        $cascadeHops[] = [
            'hop'    => 2,
            'route'  => 'TMS → ERP',
            'event'  => 'TMS_TO_ERP_TRIP_COMPLETED',
            'status' => 200,
            'detail' => "Trip selesai, slot Yard/Kapal tersinkron ke 3D, truk {$assignedTrk['truck_id']} kembali AVAILABLE, dan biaya angkut dikirim ke ERP Billing."
        ];
    } else {
        recalculateErpBilling($db, $containerNo);
    }

    logAuditDb($db, 'WMS -> TMS JSON GATEWAY', $containerNo, 'INFO', 'EXCHANGE_WMS_TO_TMS_OK', "Pertukaran JSON WMS -> TMS ({$assignedTrk['order_code']}): {$assignedTrk['truck_id']} ({$assignedTrk['plate_no']} / $requiredCategory) untuk $containerNo [{$containerInfo['commodity']}] di Lot [{$wmsSlotObj['slot_code']}].");

    return [
        'http_status' => 200,
        'body' => [
            'success'          => true,
            'http_status'      => 200,
            'channel'          => 'WMS_TO_TMS',
            'order_code'       => $assignedTrk['order_code'],
            'operation_type'   => $opType,
            'trip_completed'   => $completeNow,
            'container_info'   => $containerInfo,
            'wms_slot'         => $wmsSlotObj,
            'assigned_truck'   => [
                'truck_id'       => $assignedTrk['truck_id'],
                'plate_no'       => $assignedTrk['plate_no'],
                'driver_name'    => $assignedTrk['driver_name'],
                'truck_category' => $requiredCategory,
                'status'         => $completeNow ? 'AVAILABLE' : 'ON_TRIP'
            ],
            'cascade_hops'     => $cascadeHops,
            'payload_security' => $sec,
            'data'             => getInitialData($db)
        ]
    ];
}

function plbProcessErpToCeisaExchange($db, $input, $sec = [], $bypassBcp = false) {
    $srcSys = strtoupper((string)($sec['source_system'] ?? ''));
    $dstSys = strtoupper((string)($sec['target_system'] ?? ''));
    $rawEnv = $GLOBALS['PLB_RAW_ENVELOPE'] ?? $input;
    $containerNo = strtoupper(trim((string)($input['container_no'] ?? ($input['document']['container_no'] ?? ''))));

    if ($srcSys !== '' && $dstSys !== '' && ($srcSys !== 'ERP' || $dstSys !== 'CEISA')) {
        $msg = "PELANGGARAN ARSITEKTUR 4-SISTEM: Hanya ERP yang berwenang mengirim dokumen pabean ke CEISA 4.0 (bukan {$srcSys} -> {$dstSys})!";
        logInterSystemEvent($db, $srcSys, $dstSys, 'ARCHITECTURE_BOUNDARY_VIOLATION', $containerNo ?: '-', $msg, $input, 422);
        $dlqCode = plbRecordDlqEvent($db, 'QUARANTINED', 'ERP_TO_CEISA', 'exchange_erp_to_ceisa', $srcSys, $dstSys, $containerNo ?: '-', 'ARCHITECTURE_BOUNDARY_VIOLATION', 422, $rawEnv, $msg);
        return [
            'http_status' => 422,
            'body' => [
                'success' => false, 'http_status' => 422, 'dlq_code' => $dlqCode,
                'error'   => 'ARCHITECTURE_BOUNDARY_VIOLATION',
                'message' => $msg,
                'payload_security' => $sec,
                'data'    => getInitialData($db)
            ]
        ];
    }

    if (!$containerNo) {
        $msg = 'container_no wajib diisi pada payload ERP -> CEISA!';
        $dlqCode = plbRecordDlqEvent($db, 'QUARANTINED', 'ERP_TO_CEISA', 'exchange_erp_to_ceisa', 'ERP', 'CEISA', '-', 'MISSING_CONTAINER', 422, $rawEnv, $msg);
        return ['http_status' => 422, 'body' => ['success' => false, 'http_status' => 422, 'dlq_code' => $dlqCode, 'error' => 'MISSING_CONTAINER', 'message' => $msg, 'data' => getInitialData($db)]];
    }

    if (!$bypassBcp) {
        $netMode = strtoupper(getSystemSetting($db, 'network_sim_mode', 'NORMAL'));
        if ($netMode === 'OFFLINE_BCP' || ($netMode === 'SERVER_LAG' && (!empty($input['surge_test']) || !empty($input['bcp_buffer'])))) {
            $msg = "MODE BCP ($netMode — HTTP 202 BUFFERED): Transaksi pabean ERP -> CEISA untuk [$containerNo] diamankan ke Buffer Store-and-Forward.";
            $dlqCode = plbRecordDlqEvent($db, 'BUFFERED', 'ERP_TO_CEISA', 'exchange_erp_to_ceisa', 'ERP', 'CEISA', $containerNo, 'BCP_STORE_AND_FORWARD', 202, $rawEnv, $msg);
            logAuditDb($db, 'BCP STORE-AND-FORWARD', $containerNo, 'MEDIUM', 'BCP_BUFFERED_202', $msg . " [$dlqCode]");
            return [
                'http_status' => 202,
                'body' => [
                    'success' => true, 'buffered' => true, 'http_status' => 202, 'dlq_code' => $dlqCode,
                    'channel' => 'ERP_TO_CEISA', 'network_sim_mode' => $netMode,
                    'message' => $msg, 'payload_security' => $sec, 'data' => getInitialData($db)
                ]
            ];
        }
    }

    $cSt = $db->prepare("SELECT * FROM `containers` WHERE `container_no` = :cn LIMIT 1");
    $cSt->execute([':cn' => $containerNo]);
    $cnt = $cSt->fetch();
    if (!$cnt) {
        return ['http_status' => 404, 'body' => ['success' => false, 'http_status' => 404, 'error' => 'CONTAINER_NOT_FOUND', 'message' => "Kontainer [$containerNo] tidak ditemukan di master ERP/containers!", 'data' => getInitialData($db)]];
    }

    $flowType = strtoupper((string)($cnt['flow_type'] ?: 'INBOUND'));
    $decisionMode = strtoupper(trim((string)($input['decision_mode'] ?? 'AUTO_RISK')));
    $wIn = is_array($input['weight_and_eseal'] ?? null) ? $input['weight_and_eseal'] : [];

    if ($flowType === 'INBOUND') {
        $ms = $db->prepare("SELECT * FROM `inbound_manifest` WHERE `container_no` = :cn LIMIT 1");
        $ms->execute([':cn' => $containerNo]);
        $mRow = $ms->fetch();
    } else {
        $ms = $db->prepare("SELECT * FROM `outbound_exports` WHERE `container_no` = :cn LIMIT 1");
        $ms->execute([':cn' => $containerNo]);
        $mRow = $ms->fetch();
    }
    if (!$mRow) {
        return ['http_status' => 404, 'body' => ['success' => false, 'http_status' => 404, 'error' => 'MANIFEST_NOT_FOUND', 'message' => "Dokumen manifes untuk [$containerNo] tidak ditemukan!", 'data' => getInitialData($db)]];
    }

    $declKg = max(1, (int)($mRow['declared_weight_kg'] ?? 18500));
    $actKg  = isset($wIn['actual_weight_kg']) && (int)$wIn['actual_weight_kg'] > 0 ? (int)$wIn['actual_weight_kg'] : (int)($mRow['actual_weight_kg'] ?? $declKg);
    $diffPct = round((($actKg - $declKg) / $declKg) * 100, 2);

    if ($actKg !== (int)($mRow['actual_weight_kg'] ?? $declKg)) {
        if ($flowType === 'INBOUND') {
            $db->prepare("UPDATE `inbound_manifest` SET `actual_weight_kg` = :akg WHERE `container_no` = :cn")->execute([':akg' => $actKg, ':cn' => $containerNo]);
        } else {
            $db->prepare("UPDATE `outbound_exports` SET `actual_weight_kg` = :akg WHERE `container_no` = :cn")->execute([':akg' => $actKg, ':cn' => $containerNo]);
        }
        $db->prepare("UPDATE `containers` SET `gross_weight_kg` = :akg WHERE `container_no` = :cn")->execute([':akg' => $actKg, ':cn' => $containerNo]);
    }

    $invNo = recalculateErpBilling($db, $containerNo);
    $bSt = $db->prepare("SELECT * FROM `erp_billing` WHERE `container_no` = :cn LIMIT 1");
    $bSt->execute([':cn' => $containerNo]);
    $invRow = $bSt->fetch();
    $db->prepare("UPDATE `erp_billing` SET `ceisa_submitted_at` = NOW() WHERE `container_no` = :cn")->execute([':cn' => $containerNo]);

    $docNumber = ($flowType === 'INBOUND') ? ($mRow['bc_document'] ?? 'BC23-PLB') : ($mRow['peb_number'] ?? 'PEB-PLB');
    $erpReqSnapshot = [
        'channel'           => 'ERP_TO_CEISA',
        'document'          => [
            'doc_type'     => ($flowType === 'INBOUND') ? 'BC_23_PLB' : 'PEB_BC_30',
            'doc_number'   => $docNumber,
            'invoice_no'   => $invNo,
            'company_name' => $cnt['owner_company'],
            'npwp'         => $mRow['npwp'] ?? '-',
            'hs_code'      => $mRow['hs_code'] ?? '-',
            'commodity'    => $mRow['commodity'] ?? '-'
        ],
        'valuation_and_tax' => [
            'customs_value_usd'  => (float)($flowType === 'INBOUND' ? ($mRow['cif_usd'] ?? 0) : ($mRow['fob_usd'] ?? 0)),
            'exchange_rate_idr'  => 16000,
            'customs_pnbp_idr'   => (int)($invRow['customs_pnbp_idr'] ?? 500000),
            'deferred_tax_idr'   => (int)($invRow['deferred_tax_idr'] ?? 0),
            'plb_facility'       => ($flowType === 'INBOUND') ? 'PENANGGUHAN_BM_PDRI_BC23' : 'EKSPOR_PEB_BC30',
            'erp_cash_total_idr' => (int)($invRow['total_idr'] ?? 0),
            'erp_payment_status' => $invRow['payment_status'] ?? 'UNPAID'
        ],
        'weight_and_eseal'  => [
            'declared_weight_kg' => $declKg,
            'actual_weight_kg'   => $actKg,
            'weight_diff_pct'    => $diffPct,
            'eseal_id'           => $cnt['eseal_id'] ?: ($mRow['eseal_id'] ?? '-'),
            'eseal_status'       => normalizeContainerEsealStatus($cnt['eseal_status'] ?: ($mRow['eseal_status'] ?? ''), $flowType)
        ]
    ];

    logInterSystemEvent($db, 'ERP', 'CEISA', 'ERP_TO_CEISA_H2H_SUBMIT', $containerNo, "ERP mengirim dokumen {$erpReqSnapshot['document']['doc_type']} ($docNumber) & PNBP Rp 500.000 untuk $containerNo ke Host-to-Host CEISA 4.0.", $erpReqSnapshot, 200);
    $cascadeHops = [[
        'hop'    => 1,
        'route'  => 'ERP → CEISA',
        'event'  => 'ERP_TO_CEISA_H2H_SUBMIT',
        'status' => 200,
        'detail' => "Dokumen {$erpReqSnapshot['document']['doc_type']} ($docNumber) & billing PNBP dikirim ke DJBC CEISA 4.0 (Pajak Ditangguhkan Rp " . number_format((int)($invRow['deferred_tax_idr'] ?? 0), 0, ',', '.') . ")."
    ]];

    $netMode = strtoupper(getSystemSetting($db, 'network_sim_mode', 'NORMAL'));
    $isSimTimeout503 = ($decisionMode === 'API_ERROR_503' || $decisionMode === 'API_ERROR' || (!$bypassBcp && $netMode === 'SERVER_LAG'));
    if ($isSimTimeout503) {
        if ($flowType === 'INBOUND') {
            $db->prepare("UPDATE `inbound_manifest` SET `current_stage` = GREATEST(`current_stage`, 4), `ceisa_status` = 'API_ERROR', `bottleneck_note` = 'Gangguan Gateway CEISA 4.0 (HTTP 503 — E-Seal Tetap LOCKED)' WHERE `container_no` = :cn")
               ->execute([':cn' => $containerNo]);
            $db->prepare("UPDATE `containers` SET `customs_status` = 'API_ERROR' WHERE `container_no` = :cn")->execute([':cn' => $containerNo]);
        }
        $errMsg = "CEISA 4.0 GATEWAY TIMEOUT (HTTP 503): Koneksi ke server DJBC gagal saat memproses [$containerNo]. Clearance ditahan & E-Seal tetap LOCKED.";
        $dlqCode = plbRecordDlqEvent($db, 'QUARANTINED', 'ERP_TO_CEISA', 'exchange_erp_to_ceisa', 'ERP', 'CEISA', $containerNo, 'CEISA_GATEWAY_TIMEOUT', 503, $rawEnv, $errMsg);
        logInterSystemEvent($db, 'CEISA', 'ERP', 'CEISA_GATEWAY_TIMEOUT_503', $containerNo, "CEISA 4.0 mengembalikan HTTP 503 Service Unavailable untuk $containerNo. Paket masuk DLQ [$dlqCode] & E-Seal tetap LOCKED.", ['http_status' => 503, 'container_no' => $containerNo, 'dlq_code' => $dlqCode], 503);
        logAuditDb($db, 'ERP -> CEISA GATEWAY', $containerNo, 'HIGH', 'CEISA_API_ERROR_503', "Simulasi HTTP 503 CEISA 4.0 untuk $containerNo (DLQ [$dlqCode]). E-Seal tetap terkunci aman.");
        $cascadeHops[] = [
            'hop'    => 2,
            'route'  => 'CEISA → ERP',
            'event'  => 'CEISA_GATEWAY_TIMEOUT_503',
            'status' => 503,
            'detail' => "Gateway DJBC CEISA 4.0 tidak merespons (HTTP 503). Paket dikarantina di DLQ [$dlqCode] & E-Seal tetap LOCKED."
        ];
        return [
            'http_status' => 503,
            'body' => [
                'success'          => false,
                'http_status'      => 503,
                'dlq_code'         => $dlqCode,
                'channel'          => 'ERP_TO_CEISA',
                'error'            => 'CEISA_GATEWAY_TIMEOUT',
                'message'          => $errMsg,
                'ceisa_decision'   => 'API_ERROR',
                'cascade_hops'     => $cascadeHops,
                'payload_security' => $sec,
                'data'             => getInitialData($db)
            ]
        ];
    }

    $isRed = false;
    if ($decisionMode === 'AUTO_RISK') {
        $isRed = abs($diffPct) > 5.0;
    } elseif (in_array($decisionMode, ['JALUR_MERAH', 'HOLD', 'HOLD_MERAH', 'REJECTED'], true)) {
        $isRed = true;
    }

    $finalDecision = ($flowType === 'INBOUND')
        ? ($isRed ? 'JALUR_MERAH' : 'SPPB_HIJAU')
        : ($isRed ? 'HOLD' : 'NPE_ISSUED');
    $httpCode = $isRed ? 422 : 200;
    $issuedDocNo = '-';
    $relocatedSlot = null;

    if ($flowType === 'INBOUND') {
        $issuedDocNo = $isRed ? ('NOTUL-RED-' . date('Ymd') . '-' . substr($containerNo, -4)) : ('SPPB-' . str_replace('/', '-', $docNumber));
        $rfidNew = $isRed ? 'MISMATCH' : 'MATCHED';
        $bnNew = $isRed
            ? "CEISA 4.0: JALUR_MERAH (Deviasi {$diffPct}%) — Surcharge Karantina +Rp 750.000 & Relokasi Blok B"
            : "CEISA 4.0: SPPB Jalur Hijau Terbit ($issuedDocNo) — Menunggu Pelepasan E-Seal Bea Cukai";
        $db->prepare("UPDATE `inbound_manifest` SET `current_stage` = GREATEST(`current_stage`, 4), `ceisa_status` = :cs, `rfid_status` = :rf, `bottleneck_note` = :bn WHERE `container_no` = :cn")
           ->execute([':cs' => $finalDecision, ':rf' => $rfidNew, ':bn' => $bnNew, ':cn' => $containerNo]);
    } else {
        $issuedDocNo = $isRed ? '-' : (($mRow['npe_number'] && $mRow['npe_number'] !== '-') ? $mRow['npe_number'] : ('NPE-' . date('Ymd') . '-' . rand(10000, 99999) . '/KPU.01'));
        $db->prepare("UPDATE `outbound_exports` SET `current_stage` = GREATEST(`current_stage`, 3), `npe_status` = :ns, `npe_number` = :nn WHERE `container_no` = :cn")
           ->execute([':ns' => $finalDecision, ':nn' => $issuedDocNo, ':cn' => $containerNo]);
    }
    $db->prepare("UPDATE `containers` SET `customs_status` = :cs, `current_stage` = GREATEST(`current_stage`, :st) WHERE `container_no` = :cn")
       ->execute([':cs' => $finalDecision, ':st' => ($flowType === 'INBOUND' ? 4 : 3), ':cn' => $containerNo]);

    recalculateErpBilling($db, $containerNo);
    $bSt->execute([':cn' => $containerNo]);
    $invAfter = $bSt->fetch();

    $ceisaCbPayload = [
        'source_system'         => 'CEISA',
        'target_system'         => 'ERP',
        'downstream_chain'      => 'CEISA -> ERP -> WMS (Zero Direct CEISA -> TMS)',
        'container_no'          => $containerNo,
        'decision'              => $finalDecision,
        'issued_customs_doc'    => $issuedDocNo,
        'weight_diff_pct'       => $diffPct,
        'quarantine_surcharge'  => (int)($invAfter['quarantine_surcharge_idr'] ?? 0),
        'erp_cash_total_idr'    => (int)($invAfter['total_idr'] ?? 0),
        'deferred_tax_idr'      => (int)($invAfter['deferred_tax_idr'] ?? 0)
    ];
    logInterSystemEvent($db, 'CEISA', 'ERP', 'CEISA_TO_ERP_CLEARANCE_CALLBACK', $containerNo, "CEISA 4.0 mengembalikan keputusan [$finalDecision] ($issuedDocNo) ke ERP. Tagihan Kas ERP: Rp " . number_format((int)($invAfter['total_idr'] ?? 0), 0, ',', '.') . ".", $ceisaCbPayload, $httpCode);
    $cascadeHops[] = [
        'hop'    => 2,
        'route'  => 'CEISA → ERP',
        'event'  => 'CEISA_TO_ERP_CLEARANCE_CALLBACK',
        'status' => $httpCode,
        'detail' => $isRed
            ? "CEISA menetapkan [$finalDecision] (deviasi {$diffPct}%). ERP menambahkan surcharge karantina Rp 750.000 → Total Kas Rp " . number_format((int)($invAfter['total_idr'] ?? 0), 0, ',', '.') . " (Pajak Ditangguhkan tetap Rp 0 kas)."
            : "CEISA menerbitkan [$finalDecision] ($issuedDocNo). ERP menyinkronkan status CLEARED_BY_CEISA."
    ];

    $oldSlot = strtoupper(trim((string)($cnt['yard_slot_code'] ?: ($mRow['yard_slot'] ?? ''))));
    if ($flowType === 'INBOUND' && $isRed && strpos($oldSlot, 'A') === 0) {
        $rmChk = checkStackRemovalAllowed($db, $containerNo);
        if ($rmChk['ok']) {
            $bSlot = findNextValidWmsSlot($db, 'B', $containerNo, '40FT');
            if ($bSlot) {
                freeWmsSlotForContainer($db, $containerNo);
                occupyWmsSlot($db, $bSlot, $containerNo, 'INBOUND', 'HOLD_MERAH');
                $db->prepare("UPDATE `inbound_manifest` SET `yard_slot` = :ys WHERE `container_no` = :cn")->execute([':ys' => $bSlot, ':cn' => $containerNo]);
                $db->prepare("UPDATE `containers` SET `yard_slot_code` = :ys WHERE `container_no` = :cn")->execute([':ys' => $bSlot, ':cn' => $containerNo]);
                $relocatedSlot = ['from' => $oldSlot, 'to' => $bSlot];
                recalculateErpBilling($db, $containerNo);
            }
        }
    } elseif ($flowType === 'INBOUND' && !$isRed) {
        if (strpos($oldSlot, 'B') === 0) {
            $rmChk = checkStackRemovalAllowed($db, $containerNo);
            if ($rmChk['ok']) {
                $aSlot = findNextValidWmsSlot($db, 'A', $containerNo, '40FT');
                if ($aSlot) {
                    freeWmsSlotForContainer($db, $containerNo);
                    occupyWmsSlot($db, $aSlot, $containerNo, 'INBOUND', 'SPPB_READY');
                    $db->prepare("UPDATE `inbound_manifest` SET `yard_slot` = :ys WHERE `container_no` = :cn")->execute([':ys' => $aSlot, ':cn' => $containerNo]);
                    $db->prepare("UPDATE `containers` SET `yard_slot_code` = :ys WHERE `container_no` = :cn")->execute([':ys' => $aSlot, ':cn' => $containerNo]);
                    $relocatedSlot = ['from' => $oldSlot, 'to' => $aSlot];
                    recalculateErpBilling($db, $containerNo);
                }
            }
        } else {
            $db->prepare("UPDATE `yard_slots` SET `slot_status` = 'SPPB_READY' WHERE `container_no` = :cn")->execute([':cn' => $containerNo]);
        }
    } elseif ($flowType === 'OUTBOUND' && $isRed && strpos($oldSlot, 'C') === 0) {
        $rmChk = checkStackRemovalAllowed($db, $containerNo);
        if ($rmChk['ok']) {
            $bSlot = findNextValidWmsSlot($db, 'B', $containerNo, '40FT');
            if ($bSlot) {
                freeWmsSlotForContainer($db, $containerNo);
                occupyWmsSlot($db, $bSlot, $containerNo, 'OUTBOUND', 'HOLD_MERAH');
                $db->prepare("UPDATE `outbound_exports` SET `yard_slot` = :ys WHERE `container_no` = :cn")->execute([':ys' => $bSlot, ':cn' => $containerNo]);
                $db->prepare("UPDATE `containers` SET `yard_slot_code` = :ys WHERE `container_no` = :cn")->execute([':ys' => $bSlot, ':cn' => $containerNo]);
                $relocatedSlot = ['from' => $oldSlot, 'to' => $bSlot];
                recalculateErpBilling($db, $containerNo);
            }
        }
    } elseif ($flowType === 'OUTBOUND' && !$isRed && strpos($oldSlot, 'B') === 0) {
        $rmChk = checkStackRemovalAllowed($db, $containerNo);
        if ($rmChk['ok']) {
            $cSlot = findNextValidWmsSlot($db, 'C', $containerNo, '40FT');
            if ($cSlot) {
                freeWmsSlotForContainer($db, $containerNo);
                occupyWmsSlot($db, $cSlot, $containerNo, 'OUTBOUND', 'EXPORT_READY');
                $db->prepare("UPDATE `outbound_exports` SET `yard_slot` = :ys WHERE `container_no` = :cn")->execute([':ys' => $cSlot, ':cn' => $containerNo]);
                $db->prepare("UPDATE `containers` SET `yard_slot_code` = :ys WHERE `container_no` = :cn")->execute([':ys' => $cSlot, ':cn' => $containerNo]);
                $relocatedSlot = ['from' => $oldSlot, 'to' => $cSlot];
                recalculateErpBilling($db, $containerNo);
            }
        }
    }
    $bSt->execute([':cn' => $containerNo]);
    $invAfter = $bSt->fetch();

    $wmsSyncMsg = $relocatedSlot
        ? ($isRed
            ? "ERP meneruskan HOLD [$finalDecision] ke WMS → Kontainer $containerNo direlokasi otomatis dari [{$relocatedSlot['from']}] ke Karantina Blok B [{$relocatedSlot['to']}]."
            : "ERP meneruskan CLEARANCE [$finalDecision] ke WMS → Kontainer $containerNo dipindahkan keluar Karantina Blok B [{$relocatedSlot['from']}] ke [{$relocatedSlot['to']}].")
        : "ERP meneruskan status [$finalDecision] ke WMS untuk pembaruan status Yard & persiapan otorisasi TMS.";
    logInterSystemEvent($db, 'ERP', 'WMS', 'ERP_TO_WMS_CLEARANCE_AND_YARD_SYNC', $containerNo, $wmsSyncMsg, ['decision' => $finalDecision, 'relocated_slot' => $relocatedSlot, 'yard_slot' => $relocatedSlot ? $relocatedSlot['to'] : $oldSlot], $httpCode);
    $cascadeHops[] = [
        'hop'    => 3,
        'route'  => 'ERP → WMS',
        'event'  => 'ERP_TO_WMS_CLEARANCE_AND_YARD_SYNC',
        'status' => $httpCode,
        'detail' => $wmsSyncMsg
    ];

    logAuditDb($db, 'ERP -> CEISA H2H GATEWAY', $containerNo, $isRed ? 'HIGH' : 'INFO', 'EXCHANGE_ERP_TO_CEISA_' . $finalDecision, "Pertukaran JSON 3-Hop ERP -> CEISA -> ERP -> WMS selesai untuk $containerNo: Keputusan [$finalDecision] ($issuedDocNo).");

    return [
        'http_status' => $httpCode,
        'body' => [
            'success'            => !$isRed,
            'http_status'        => $httpCode,
            'channel'            => 'ERP_TO_CEISA',
            'container_no'       => $containerNo,
            'flow_type'          => $flowType,
            'ceisa_decision'     => $finalDecision,
            'issued_customs_doc' => $issuedDocNo,
            'weight_diff_pct'    => $diffPct,
            'relocated_slot'     => $relocatedSlot,
            'billing_snapshot'   => [
                'invoice_no'               => $invAfter['invoice_no'] ?? $invNo,
                'thc_handling_idr'         => (int)($invAfter['thc_handling_idr'] ?? 0),
                'yard_storage_idr'         => (int)($invAfter['yard_storage_idr'] ?? 0),
                'quarantine_surcharge_idr' => (int)($invAfter['quarantine_surcharge_idr'] ?? 0),
                'tms_trucking_idr'         => (int)($invAfter['tms_trucking_idr'] ?? 0),
                'customs_pnbp_idr'         => (int)($invAfter['customs_pnbp_idr'] ?? 500000),
                'total_idr'                => (int)($invAfter['total_idr'] ?? 0),
                'deferred_tax_idr'         => (int)($invAfter['deferred_tax_idr'] ?? 0),
                'payment_status'           => $invAfter['payment_status'] ?? 'UNPAID'
            ],
            'cascade_hops'       => $cascadeHops,
            'message'            => $isRed
                ? "CEISA 4.0 JALUR MERAH / HOLD (HTTP 422): Kontainer [$containerNo] ditahan (deviasi {$diffPct}%). Surcharge +Rp 750.000 ditambahkan di ERP" . ($relocatedSlot ? " & direlokasi ke Blok B [{$relocatedSlot['to']}]." : ".")
                : "CEISA 4.0 DISETUJUI (HTTP 200): Keputusan [$finalDecision] ($issuedDocNo) diterima ERP & diteruskan ke WMS.",
            'payload_security'   => $sec,
            'data'               => getInitialData($db)
        ]
    ];
}

// Execute API request only when accessed directly
if (basename($_SERVER['SCRIPT_FILENAME'] ?? '') === 'api.php') {
    header('Content-Type: application/json; charset=utf-8');
    $action = $_GET['action'] ?? $_POST['action'] ?? '';

    try {
        ensureExtendedTables($db);

        switch ($action) {
            case 'get_all_data':
            case 'init':
            case '':
                echo json_encode(['success' => true, 'data' => getInitialData($db)]);
                break;

            // =================================================================
            // 1. CREATE NEW INBOUND MANIFEST CONTAINER (DB INSERT)
            // =================================================================
            case 'create_inbound':
                $input = readValidatedJsonInput($db);
                plbAssertNotOpnameFrozen($db, $input, 'Registrasi Inbound BC 2.3');
                $containerNo = strtoupper(trim($input['container_no'] ?? ''));
                if (!$containerNo) {
                    $prefixes = ['TEMU', 'MSKU', 'CMAU', 'ONEU', 'HLXU', 'OOLU', 'MAEU', 'EVRU'];
                    $containerNo = $prefixes[array_rand($prefixes)] . '-' . rand(100000, 999999) . '-' . rand(1, 9);
                }

                $preventDuplicate = !empty($input['prevent_duplicate']);
                $allowOverwrite   = !empty($input['allow_overwrite']);
                if ($preventDuplicate && !$allowOverwrite) {
                    $dupStmt = $db->prepare("SELECT `container_no`, `importer`, `current_stage` FROM `inbound_manifest` WHERE `container_no` = :cn LIMIT 1");
                    $dupStmt->execute([':cn' => $containerNo]);
                    $existing = $dupStmt->fetch();
                    if ($existing) {
                        echo json_encode([
                            'success'      => false,
                            'error'        => 'DUPLICATE_CONTAINER',
                            'container_no' => $containerNo,
                            'message'      => "Nomor kontainer $containerNo sudah terdaftar di database atas nama {$existing['importer']} (Tahap {$existing['current_stage']}). Gunakan nomor kontainer unik atau konfirmasi pembaruan data."
                        ]);
                        exit;
                    }
                }

                // Free any previous yard slot & cancel stale truck assignments if overwriting an existing container
                freeWmsSlotForContainer($db, $containerNo);
                releaseTmsTruck($db, $containerNo, null, null);
                $db->prepare("UPDATE `truck_dispatch_orders` SET `order_status` = 'CANCELLED' WHERE `container_no` = :cn")->execute([':cn' => $containerNo]);

                $vessel     = trim((string)($input['vessel_name'] ?? '')) ?: 'MV Meratus Singapore';
                $voyage     = trim((string)($input['voyage_no'] ?? '')) ?: ('VOY-2026-SG' . rand(10, 99));
                $blNumber   = trim((string)($input['bl_number'] ?? '')) ?: ('BL-SGSIN-2026-' . rand(1000, 9999));
                $bcDoc      = trim((string)($input['bc_document'] ?? $input['bc_doc'] ?? '')) ?: (str_pad(rand(490, 999), 6, '0', STR_PAD_LEFT) . '/BC23/2026');
                $importer   = trim((string)($input['importer'] ?? '')) ?: 'PT Global Logistik Nusantara';
                $npwp       = trim((string)($input['npwp'] ?? '')) ?: ('01.' . rand(100,999) . '.' . rand(100,999) . '.8-054.000');
                $commodity  = trim((string)($input['commodity'] ?? '')) ?: 'Komponen Industri Presisi';
                $hsCode     = trim((string)($input['hs_code'] ?? '')) ?: '8479.89.00';
                $origin     = trim((string)($input['origin_port'] ?? '')) ?: 'Singapore (SGSIN)';
                $declKg     = max(100, (int)($input['declared_weight_kg'] ?? 18500));
                $actKg      = isset($input['actual_weight_kg']) && (int)$input['actual_weight_kg'] > 0
                    ? (int)$input['actual_weight_kg']
                    : ($declKg + rand(-150, 350));
                $cifUsd     = (float)($input['cif_usd'] ?? rand(65000, 195000));
                $esealId    = trim((string)($input['eseal_id'] ?? '')) ?: ('ESL-IN-' . rand(1000, 9999));
                $ceisaSt    = trim((string)($input['ceisa_status'] ?? '')) ?: 'PENDING';
                $sizeTeu    = '40FT'; // Locked 40FT standard for clean 3-tier stacking

                // Pre-validate preferred_slot_code BEFORE writing to inbound_manifest so failed placement never leaves orphan rows
                $prefSlot = strtoupper(trim((string)($input['preferred_slot_code'] ?? '')));
                $placeNow = !empty($input['place_in_yard_now']);
                if ($placeNow && $prefSlot !== '' && $prefSlot !== 'AUTO') {
                    $mustHoldPre = in_array($ceisaSt, ['JALUR_MERAH', 'HOLD', 'REJECTED'], true);
                    $valPre = validateWmsSlotPlacement($db, $prefSlot, $containerNo, $sizeTeu, $mustHoldPre);
                    if (!$valPre['ok']) {
                        echo json_encode(['success' => false, 'error' => $valPre['error'], 'message' => $valPre['message']]);
                        exit;
                    }
                }

                // Resolve EXTERNAL_TMS pickup truck (saved for Stage 5 Gate-Out; Stage 1-3 uses INTERNAL_YARD!)
                $reqTruckId = trim((string)($input['tms_truck_id'] ?? ''));
                $extTruck = null;
                if ($reqTruckId !== '' && strtoupper($reqTruckId) !== 'AUTO') {
                    $tStmt = $db->prepare("SELECT * FROM `tms_trucks` WHERE `truck_id` = :tid AND `truck_category` = 'EXTERNAL_TMS' LIMIT 1");
                    $tStmt->execute([':tid' => $reqTruckId]);
                    $extTruck = $tStmt->fetch() ?: null;
                }
                if (!$extTruck) {
                    $tStmt = $db->query("SELECT * FROM `tms_trucks` WHERE `truck_category` = 'EXTERNAL_TMS' AND `status` = 'AVAILABLE' ORDER BY `total_trips` ASC, `truck_id` ASC LIMIT 1");
                    $extTruck = $tStmt ? ($tStmt->fetch() ?: null) : null;
                }
                $tmsTruckId = $extTruck ? $extTruck['truck_id'] : null;
                $truckPlate = trim((string)($input['tms_truck_plate'] ?? $input['tms_truck'] ?? '')) ?: ($extTruck ? $extTruck['plate_no'] : 'B 9102 KLF');
                $driver     = trim((string)($input['tms_driver_name'] ?? $input['tms_driver'] ?? '')) ?: ($extTruck ? $extTruck['driver_name'] : 'Budi Santoso (DRV-101)');

                $stmt = $db->prepare("INSERT INTO `inbound_manifest` 
                    (`container_no`, `vessel_name`, `voyage_no`, `bl_number`, `bc_document`, `importer`, `npwp`, `commodity`, `hs_code`, `origin_port`, `declared_weight_kg`, `actual_weight_kg`, `cif_usd`, `eseal_id`, `eseal_battery`, `eseal_signal_dbm`, `eseal_status`, `rfid_status`, `ceisa_status`, `yard_slot`, `size_teu`, `tms_truck_id`, `internal_truck_id`, `tms_truck_plate`, `tms_driver_name`, `current_stage`, `arrival_time`, `pre_clearance_hrs`, `customs_clearance_hrs`, `post_clearance_hrs`, `bottleneck_note`)
                    VALUES (:cn, :vn, :voy, :bl, :bc, :imp, :npwp, :comm, :hs, :orig, :dkg, :akg, :cif, :esid, 98, -60, 'LOCKED', 'PENDING', :cs, '-', :sz, :tid, NULL, :tp, :drv, 0, :arr, 3.50, 1.20, 1.40, 'Terdaftar di Tahap 0 (Menunggu Bongkar Kapal)')
                    ON DUPLICATE KEY UPDATE
                        `vessel_name`=VALUES(`vessel_name`),
                        `voyage_no`=VALUES(`voyage_no`),
                        `bl_number`=VALUES(`bl_number`),
                        `bc_document`=VALUES(`bc_document`),
                        `importer`=VALUES(`importer`),
                        `npwp`=VALUES(`npwp`),
                        `commodity`=VALUES(`commodity`),
                        `hs_code`=VALUES(`hs_code`),
                        `origin_port`=VALUES(`origin_port`),
                        `declared_weight_kg`=VALUES(`declared_weight_kg`),
                        `actual_weight_kg`=VALUES(`actual_weight_kg`),
                        `cif_usd`=VALUES(`cif_usd`),
                        `eseal_id`=VALUES(`eseal_id`),
                        `eseal_status`='LOCKED',
                        `rfid_status`='PENDING',
                        `ceisa_status`=VALUES(`ceisa_status`),
                        `yard_slot`='-',
                        `size_teu`=VALUES(`size_teu`),
                        `tms_truck_id`=VALUES(`tms_truck_id`),
                        `internal_truck_id`=NULL,
                        `tms_truck_plate`=VALUES(`tms_truck_plate`),
                        `tms_driver_name`=VALUES(`tms_driver_name`),
                        `current_stage`=0,
                        `bottleneck_note`='Terdaftar di Tahap 0 (Menunggu Bongkar Kapal)'
                ");
                $stmt->execute([
                    ':cn'   => $containerNo,
                    ':vn'   => $vessel,
                    ':voy'  => $voyage,
                    ':bl'   => $blNumber,
                    ':bc'   => $bcDoc,
                    ':imp'  => $importer,
                    ':npwp' => $npwp,
                    ':comm' => $commodity,
                    ':hs'   => $hsCode,
                    ':orig' => $origin,
                    ':dkg'  => $declKg,
                    ':akg'  => $actKg,
                    ':cif'  => $cifUsd,
                    ':esid' => $esealId,
                    ':cs'   => $ceisaSt,
                    ':sz'   => $sizeTeu,
                    ':tid'  => $tmsTruckId,
                    ':tp'   => $truckPlate,
                    ':drv'  => $driver,
                    ':arr'  => date('d M H:i')
                ]);

                // Optional immediate placement in WMS yard slot if explicitly requested at registration
                $assignedSlot = '-';
                $initStage = 0;
                $locState = 'ON_VESSEL';
                $prefSlot = strtoupper(trim((string)($input['preferred_slot_code'] ?? '')));
                $placeNow = !empty($input['place_in_yard_now']);
                if ($placeNow) {
                    $mustHold = in_array($ceisaSt, ['JALUR_MERAH', 'HOLD', 'REJECTED'], true);
                    if ($prefSlot !== '' && $prefSlot !== 'AUTO') {
                        $val = validateWmsSlotPlacement($db, $prefSlot, $containerNo, $sizeTeu, $mustHold);
                        if (!$val['ok']) {
                            echo json_encode(['success' => false, 'error' => $val['error'], 'message' => $val['message']]);
                            exit;
                        }
                        $assignedSlot = $prefSlot;
                    } else {
                        $assignedSlot = findNextValidWmsSlot($db, $mustHold ? 'B' : 'A', $containerNo, $sizeTeu) ?: '-';
                    }
                    if ($assignedSlot !== '-') {
                        $slotSt = $mustHold ? 'HOLD_MERAH' : (($ceisaSt === 'SPPB_HIJAU') ? 'SPPB_READY' : 'INBOUND');
                        occupyWmsSlot($db, $assignedSlot, $containerNo, 'INBOUND', $slotSt);
                        $initStage = 3;
                        $locState = 'IN_YARD';
                        $db->prepare("UPDATE `inbound_manifest` SET `yard_slot` = :ys, `rfid_status` = 'MATCHED', `current_stage` = 3, `bottleneck_note` = :bn WHERE `container_no` = :cn")
                           ->execute([':ys' => $assignedSlot, ':bn' => "Langsung ditempatkan di Lot WMS [$assignedSlot]", ':cn' => $containerNo]);
                    }
                }

                // Sync to master containers table + Idempotent ERP Billing + Inter-System Event (ERP -> WMS)
                syncContainerMaster($db, [
                    'container_no'      => $containerNo,
                    'flow_type'         => 'INBOUND',
                    'size_teu'          => $sizeTeu,
                    'carrier_line'      => substr($containerNo, 0, 4),
                    'brand_color'       => getCarrierBrandColor($containerNo),
                    'owner_company'     => $importer,
                    'commodity'         => $commodity,
                    'gross_weight_kg'   => $actKg,
                    'eseal_id'          => $esealId,
                    'eseal_status'      => 'LOCKED',
                    'customs_status'    => $ceisaSt,
                    'location_state'    => $locState,
                    'yard_slot_code'    => ($assignedSlot !== '-') ? $assignedSlot : null,
                    'assigned_truck_id' => $tmsTruckId,
                    'internal_truck_id' => null,
                    'current_stage'     => $initStage
                ]);
                $invNo = recalculateErpBilling($db, $containerNo);
                logInterSystemEvent($db, 'ERP', 'WMS', 'ERP_TO_WMS_ORDER_REGISTERED', $containerNo, "ERP menerbitkan Order & Invoice [$invNo] untuk kontainer Inbound $containerNo ($importer) dan meneruskannya ke WMS.", ['invoice_no' => $invNo, 'container_no' => $containerNo, 'flow_type' => 'INBOUND', 'bc_document' => $bcDoc, 'cif_usd' => $cifUsd]);

                // Sync to fleet_armada & manifest_items without inserting duplicates on overwrite
                try {
                    $chkFleet = $db->prepare("SELECT id FROM `fleet_armada` WHERE `plate` = :pl OR `eseal_sscc` = :es LIMIT 1");
                    $chkFleet->execute([':pl' => $truckPlate, ':es' => $esealId]);
                    $fleetId = $chkFleet->fetchColumn();
                    if ($fleetId) {
                        $db->prepare("UPDATE `fleet_armada` SET `plate` = :pl, `eseal_sscc` = :es, `location` = 'Dermaga / Gate-In', `lock_status` = 'LOCKED', `sensor_cable` = 'NORMAL', `status_color` = 'emerald' WHERE `id` = :id")
                           ->execute([':pl' => $truckPlate, ':es' => $esealId, ':id' => $fleetId]);
                    } else {
                        $db->prepare("INSERT INTO `fleet_armada` (`plate`, `eseal_sscc`, `location`, `battery`, `signal_dbm`, `lock_status`, `sensor_cable`, `status_color`)
                            VALUES (:pl, :es, 'Dermaga / Gate-In', 98, -60, 'LOCKED', 'NORMAL', 'emerald')")
                           ->execute([':pl' => $truckPlate, ':es' => $esealId]);
                    }

                    $chkMan = $db->prepare("SELECT id FROM `manifest_items` WHERE `container_no` = :cn LIMIT 1");
                    $chkMan->execute([':cn' => $containerNo]);
                    $manId = $chkMan->fetchColumn();
                    if ($manId) {
                        $db->prepare("UPDATE `manifest_items` SET `bc_doc` = :bc, `sscc` = :es, `importer` = :imp, `commodity` = :cm, `gross_weight` = :gw, `ceisa_status` = :cs, `status_badge` = 'blue' WHERE `id` = :id")
                           ->execute([':bc' => $bcDoc, ':es' => $esealId, ':imp' => $importer, ':cm' => $commodity, ':gw' => $declKg, ':cs' => $ceisaSt, ':id' => $manId]);
                    } else {
                        $db->prepare("INSERT INTO `manifest_items` (`bc_doc`, `container_no`, `sscc`, `importer`, `commodity`, `gross_weight`, `ceisa_status`, `status_badge`)
                            VALUES (:bc, :cn, :es, :imp, :cm, :gw, :cs, 'blue')")
                           ->execute([':bc' => $bcDoc, ':cn' => $containerNo, ':es' => $esealId, ':imp' => $importer, ':cm' => $commodity, ':gw' => $declKg, ':cs' => $ceisaSt]);
                    }
                } catch (Exception $e) {}

                logAuditDb($db, 'CONTAINER REGISTRATION', $containerNo, 'INFO', 'INBOUND_STAGE0_REGISTERED', "TAHAP 0 (Registrasi): Kontainer $containerNo ($vessel / $voyage, $importer, $commodity, Deklarasi: $declKg KG, Aktual: $actKg KG, E-Seal: $esealId [LOCKED]) disimpan ke database.");
                echo json_encode(['success' => true, 'container_no' => $containerNo, 'payload_security' => $GLOBALS['PLB_PAYLOAD_SECURITY'] ?? null, 'data' => getInitialData($db)]);
                break;

            // =================================================================
            // 2. ADVANCE / UPDATE INBOUND CONTAINER SIMULATION STAGE
            // =================================================================
            case 'advance_inbound_stage':
                $input = readValidatedJsonInput($db);
                plbAssertNotOpnameFrozen($db, $input, 'Pergerakan Stage Inbound');
                $containerNo = $input['container_no'] ?? '';
                if (!$containerNo) {
                    echo json_encode(['success' => false, 'message' => 'Missing container_no']);
                    exit;
                }
                $row = $db->prepare("SELECT * FROM `inbound_manifest` WHERE `container_no` = :cn");
                $row->execute([':cn' => $containerNo]);
                $curr = $row->fetch();
                if (!$curr) {
                    echo json_encode(['success' => false, 'message' => 'Container not found in inbound_manifest']);
                    exit;
                }

                $currStage   = (int)$curr['current_stage'];
                $stage       = isset($input['current_stage']) ? (int)$input['current_stage'] : (isset($input['stage']) ? (int)$input['stage'] : $currStage);
                $forceBypass = !empty($input['force_override']);
                $declKg      = max(1, (int)$curr['declared_weight_kg']);
                $actKg       = isset($input['actual_weight_kg']) ? (int)$input['actual_weight_kg'] : (int)$curr['actual_weight_kg'];
                $devPct      = round(abs(($actKg - $declKg) / $declKg) * 100, 2);
                $rfidSt      = $input['rfid_status'] ?? $curr['rfid_status'];
                $ceisaSt     = $input['ceisa_status'] ?? $curr['ceisa_status'];
                $esealSt     = $input['eseal_status'] ?? $curr['eseal_status'];
                $yardSlot    = $input['yard_slot'] ?? $curr['yard_slot'];
                $bottleneck  = $input['bottleneck_note'] ?? $curr['bottleneck_note'];
                $preHrs      = isset($input['pre_clearance_hrs']) ? (float)$input['pre_clearance_hrs'] : (float)$curr['pre_clearance_hrs'];
                $custHrs     = isset($input['customs_clearance_hrs']) ? (float)$input['customs_clearance_hrs'] : (float)$curr['customs_clearance_hrs'];
                $postHrs     = isset($input['post_clearance_hrs']) ? (float)$input['post_clearance_hrs'] : (float)$curr['post_clearance_hrs'];

                // -------------------------------------------------------------
                // STRICT SEQUENTIAL & BUSINESS RULE VALIDATION PER STAGE
                // -------------------------------------------------------------
                if (!$forceBypass) {
                    if ($stage === 2 && $currStage < 1) {
                        echo json_encode([
                            'success' => false,
                            'error'   => 'STAGE_ORDER_VIOLATION',
                            'message' => 'PELANGGARAN ALUR: Tahap 1 (Vessel Arrival & Unloading) belum diselesaikan untuk kontainer ini!'
                        ]);
                        exit;
                    }
                    if ($stage === 3) {
                        if ($currStage < 2) {
                            echo json_encode([
                                'success' => false,
                                'error'   => 'STAGE_ORDER_VIOLATION',
                                'message' => 'PELANGGARAN ALUR: Tahap 2 (Gate-In Scanner & Manifest Verification) wajib dijalankan sebelum penempatan di Yard!'
                            ]);
                            exit;
                        }
                        $allowHoldYard = !empty($input['allow_hold_yard']);
                        if ($curr['rfid_status'] === 'MISMATCH' && !$allowHoldYard && $rfidSt !== 'MATCHED') {
                            echo json_encode([
                                'success' => false,
                                'error'   => 'SCANNER_MISMATCH_BLOCKED',
                                'message' => 'PELANGGARAN ATURAN BISNIS: Kontainer berstatus MISMATCH pada Gate-In Scanner! Lakukan Pemeriksaan Data / Retry Scan atau arahkan khusus ke Zona HOLD.'
                            ]);
                            exit;
                        }
                    }
                    if ($stage === 4 && ($currStage < 3 || empty($curr['yard_slot']) || $curr['yard_slot'] === '-')) {
                        echo json_encode([
                            'success' => false,
                            'error'   => 'STAGE_ORDER_VIOLATION',
                            'message' => 'PELANGGARAN ALUR: Kontainer belum ditempatkan di Slot Yard (Tahap 3)!'
                        ]);
                        exit;
                    }
                    if ($stage === 5) {
                        if ($currStage < 4) {
                            echo json_encode([
                                'success' => false,
                                'error'   => 'STAGE_ORDER_VIOLATION',
                                'message' => 'PELANGGARAN ALUR: Tahap 4 (Customs Clearance & Pelepasan E-Seal) belum diselesaikan!'
                            ]);
                            exit;
                        }
                        if ($curr['rfid_status'] !== 'MATCHED') {
                            echo json_encode([
                                'success' => false,
                                'error'   => 'GATE_OUT_SCANNER_INVALID',
                                'message' => 'PELANGGARAN ATURAN BISNIS: Gate-Out ditolak karena status Gate-In Scanner belum MATCHED!'
                            ]);
                            exit;
                        }
                        if ($curr['ceisa_status'] !== 'SPPB_HIJAU') {
                            echo json_encode([
                                'success' => false,
                                'error'   => 'GATE_OUT_NO_CLEARANCE',
                                'message' => "PELANGGARAN ATURAN BISNIS: Gate-Out ditolak! Status Customs saat ini [{$curr['ceisa_status']}] (Wajib SPPB_HIJAU)."
                            ]);
                            exit;
                        }
                        if ($curr['eseal_status'] === 'TAMPERED' || $curr['eseal_status'] === 'BREACHED') {
                            echo json_encode([
                                'success' => false,
                                'error'   => 'GATE_OUT_TAMPER_BLOCKED',
                                'message' => 'PELANGGARAN KEAMANAN: Gate-Out diblokir! Terdapat alert keamanan / Tamper pada E-Seal!'
                            ]);
                            exit;
                        }
                        if ($curr['eseal_status'] !== 'UNLOCKED') {
                            echo json_encode([
                                'success' => false,
                                'error'   => 'GATE_OUT_ESEAL_LOCKED',
                                'message' => 'PELANGGARAN ATURAN BISNIS: Gate-Out ditolak! E-Seal masih berstatus LOCKED. Lakukan tindakan Pelepasan E-Seal (Tahap 4B) terlebih dahulu!'
                            ]);
                            exit;
                        }
                    }
                }

                $sizeTeu = $curr['size_teu'] ?? '40FT';
                $intTruckId = $curr['internal_truck_id'] ?? null;
                $extTruckId = $curr['tms_truck_id'] ?? null;

                // -------------------------------------------------------------
                // STAGE 1: VESSEL ARRIVAL & UNLOADING -> DISPATCH INTERNAL_YARD TRUCK
                // -------------------------------------------------------------
                if ($stage === 1) {
                    $esealSt = ($curr['eseal_status'] === 'TAMPERED') ? 'TAMPERED' : 'LOCKED';
                    $intTrk = assignTmsTruck($db, 'INTERNAL_YARD', $intTruckId, $containerNo, 'INBOUND', 'DERMAGA_STS01', 'GATE_IN_SCANNER', null, 'ON_TRIP');
                    if ($intTrk) {
                        $intTruckId = $intTrk['truck_id'];
                        $db->prepare("UPDATE `inbound_manifest` SET `internal_truck_id` = :it WHERE `container_no` = :cn")
                           ->execute([':it' => $intTruckId, ':cn' => $containerNo]);
                    }
                    $intLabel = $intTrk ? "{$intTrk['truck_id']} ({$intTrk['plate_no']})" : 'Head Truck Internal';
                    $bottleneck = "Kapal Sandar & Bongkar STS 01 Selesai — Diangkut $intLabel (INTERNAL_YARD)";
                    emitWcsMheCommand($db, $containerNo, 'STS_CRANE', 'STS-01', 'SPREADER_DISCHARGE', null, null, 'OPC-UA', 'WMS', [
                        'vessel_name' => $curr['vessel_name'] ?? 'MV Meratus Singapore',
                        'truck_id'    => $intTruckId
                    ]);
                    if (empty($input['audit_action'])) {
                        logAuditDb($db, 'QUAY CRANE STS-01 & TMS', $containerNo, 'INFO', 'STAGE1_VESSEL_UNLOADED', "TAHAP 1 (Vessel Unloading): Kontainer $containerNo dibongkar dari {$curr['vessel_name']} ke Truk Internal Terminal $intLabel (INTERNAL_YARD).");
                    }
                }

                // -------------------------------------------------------------
                // STAGE 2: GATE-IN SCANNER & MANIFEST VERIFICATION
                // -------------------------------------------------------------
                if ($stage === 2) {
                    $scannerScenario = strtoupper(trim($input['scanner_scenario'] ?? 'AUTO'));
                    $forceMatch      = !empty($input['force_match']);
                    emitWcsMheCommand($db, $containerNo, 'UHF_RFID_PORTAL', 'RFID-GATE-IN-01', 'RFID_AUTO_SCAN', null, null, 'MQTT-TLS', 'WMS', [
                        'scanner_scenario' => $scannerScenario,
                        'rfid_epc'         => 'EPC-' . preg_replace('/[^A-Z0-9]/', '', $containerNo)
                    ]);
                    emitWcsMheCommand($db, $containerNo, 'WEIGHBRIDGE_LC', 'WB-GATE-01', 'LOADCELL_WEIGH', null, null, 'Modbus-TCP', 'WMS', [
                        'declared_kg'  => $declKg,
                        'actual_kg'    => $actKg,
                        'deviation_pct'=> $devPct
                    ]);
                    if ($scannerScenario === 'MISMATCH') {
                        $rfidSt = 'MISMATCH';
                        $bottleneck = ($devPct > 5.0)
                            ? "Tertahan di Gate-In Scanner: Deviasi Berat {$devPct}% (> 5%) & Anomali Manifes"
                            : "Tertahan di Gate-In Scanner: Ketidaksesuaian Nomor/Data Manifes vs Pemindaian Fisik";
                        if (empty($input['audit_action'])) {
                            logAuditDb($db, 'GATE-IN SCANNER 01', $containerNo, 'HIGH', 'STAGE2_SCANNER_MISMATCH', "TAHAP 2 (Scanner MISMATCH): Kontainer $containerNo tertahan di Gate-In Scanner! Deklarasi: {$declKg} KG vs Aktual: {$actKg} KG (Deviasi: {$devPct}%). Tahap berikutnya diblokir.");
                        }
                    } elseif (!$forceMatch && $scannerScenario === 'AUTO' && $devPct > 5.0 && $rfidSt !== 'MATCHED') {
                        $rfidSt = 'MISMATCH';
                        $bottleneck = "Tertahan di Gate-In Scanner: Deviasi Berat Aktual {$devPct}% Melebihi Toleransi 5% ({$actKg} KG vs {$declKg} KG)";
                        if (empty($input['audit_action'])) {
                            logAuditDb($db, 'GATE-IN SCANNER 01', $containerNo, 'HIGH', 'STAGE2_WEIGHT_ANOMALY', "TAHAP 2 (Weight Anomaly > 5%): Kontainer $containerNo terdeteksi selisih berat {$devPct}% ({$actKg} KG vs {$declKg} KG). Status: MISMATCH / HOLD.");
                        }
                    } else {
                        $rfidSt = 'MATCHED';
                        $bottleneck = "Lolos Gate-In Scanner (Manifes & Berat Sesuai — Deviasi {$devPct}%)";
                        if (empty($input['audit_action'])) {
                            logAuditDb($db, 'GATE-IN SCANNER 01', $containerNo, 'INFO', 'STAGE2_SCANNER_MATCHED', "TAHAP 2 (Scanner MATCHED): Pemindaian X-Ray & RFID kontainer $containerNo cocok dengan manifes BC ({$actKg} KG vs {$declKg} KG, Deviasi {$devPct}%).");
                        }
                    }
                }

                // -------------------------------------------------------------
                // STAGE 3: YARD STORAGE & CONTAINER STACKING (PRECISION WMS + RELEASE INTERNAL TRUCK)
                // -------------------------------------------------------------
                if ($stage === 3) {
                    $slotMode      = strtoupper(trim($input['slot_mode'] ?? 'AUTO'));
                    $requestedSlot = strtoupper(trim($input['requested_slot'] ?? ''));
                    $mustHoldZone  = ($ceisaSt === 'JALUR_MERAH' || $ceisaSt === 'HOLD' || $ceisaSt === 'REJECTED' || $rfidSt === 'MISMATCH' || !empty($input['require_hold_zone']));

                    if ($slotMode === 'MANUAL' && $requestedSlot !== '' && $requestedSlot !== '-') {
                        $val = validateWmsSlotPlacement($db, $requestedSlot, $containerNo, $sizeTeu, $mustHoldZone);
                        if (!$val['ok']) {
                            echo json_encode(['success' => false, 'error' => $val['error'], 'message' => $val['message']]);
                            exit;
                        }
                        $yardSlot = $requestedSlot;
                    } else {
                        $targetBlock = $mustHoldZone ? 'B' : 'A';
                        $freeSlot = findNextValidWmsSlot($db, $targetBlock, $containerNo, $sizeTeu);
                        if (!$freeSlot) {
                            echo json_encode([
                                'success' => false,
                                'error'   => 'YARD_FULL',
                                'message' => "KAPASITAS YARD PENUH: Seluruh slot valid pada Yard Blok $targetBlock sedang terisi!"
                            ]);
                            exit;
                        }
                        $yardSlot = $freeSlot;
                    }

                    // Internal Yard truck completes drop-off to Yard -> back to AVAILABLE
                    releaseTmsTruck($db, $containerNo, 'INTERNAL_YARD', 'POOL_YARD_' . substr($yardSlot, 0, 1));

                    if (empty($input['eseal_status']) && $curr['eseal_status'] !== 'TAMPERED') {
                        $esealSt = 'LOCKED';
                    }
                    $bottleneck = $mustHoldZone
                        ? "Ditempatkan di Zona Karantina Blok B [$yardSlot] (Menunggu Pemeriksaan Fisik / Bea Cukai)"
                        : "Ditumpuk Presisi di Lot WMS [$yardSlot] (E-Seal LOCKED — Truk Internal Kembali ke Pool)";

                    if (empty($input['audit_action'])) {
                        logAuditDb($db, 'WMS & RTG CRANE', $containerNo, 'INFO', 'STAGE3_YARD_STACKED', "TAHAP 3 (Yard Stacking): Kontainer $containerNo ($sizeTeu) ditempatkan presisi pada Lot WMS [$yardSlot] (Mode: $slotMode). Truk INTERNAL_YARD selesai tugas & kembali AVAILABLE.");
                    }
                }

                // -------------------------------------------------------------
                // STAGE 4: CUSTOMS CLEARANCE VERIFICATION (CEISA 4.0 SIMULATOR)
                // CRITICAL RULE: DO NOT AUTO-UNLOCK E-SEAL ON SPPB_HIJAU!
                // LOCK-IN RULE #3: AUTO-RELOCATE BLOK A -> BLOK B ON JALUR_MERAH/HOLD/REJECTED!
                // -------------------------------------------------------------
                if ($stage === 4) {
                    if ($ceisaSt === 'API_ERROR') {
                        $esealSt = ($curr['eseal_status'] === 'TAMPERED') ? 'TAMPERED' : 'LOCKED';
                        $bnErr = 'Gangguan Komunikasi CEISA Simulator (HTTP 503 API_ERROR — Clearance Belum Disetujui, E-Seal Tetap LOCKED)';
                        $db->prepare("UPDATE `inbound_manifest` SET `current_stage` = 4, `ceisa_status` = 'API_ERROR', `eseal_status` = :es, `bottleneck_note` = :bn WHERE `container_no` = :cn")
                           ->execute([':es' => $esealSt, ':bn' => $bnErr, ':cn' => $containerNo]);
                        logAuditDb($db, 'CEISA 4.0 SIMULATOR', $containerNo, 'HIGH', 'STAGE4_CEISA_API_ERROR', "TAHAP 4 (API Error): Koneksi ke CEISA 4.0 gagal (HTTP 503 Gateway Timeout) saat memverifikasi $containerNo. Status Clearance tetap API_ERROR & E-Seal tetap LOCKED.");
                        echo json_encode([
                            'success'      => true,
                            'error'        => 'CEISA_API_ERROR',
                            'code'         => 'CEISA_API_ERROR',
                            'container_no' => $containerNo,
                            'stage'        => 4,
                            'ceisa_status' => 'API_ERROR',
                            'eseal_status' => $esealSt,
                            'message'      => 'SIMULATOR CEISA 4.0: Terjadi kegagalan komunikasi API (HTTP 503 Service Unavailable). Status clearance tidak disetujui dan E-Seal tetap LOCKED. Silakan tekan tombol Retry.',
                            'data'         => getInitialData($db)
                        ]);
                        exit;
                    }

                    // Keep E-Seal LOCKED unless explicitly unlocked via toggle_eseal_lock
                    if (empty($input['explicit_eseal_change'])) {
                        $esealSt = ($curr['eseal_status'] === 'TAMPERED') ? 'TAMPERED' : 'LOCKED';
                    }

                    if ($ceisaSt === 'SPPB_HIJAU') {
                        if ($rfidSt !== 'MATCHED') {
                            $rfidSt = 'MATCHED';
                        }
                        $bottleneck = ($esealSt === 'UNLOCKED')
                            ? 'SPPB Jalur Hijau Terbit & E-Seal UNLOCKED (Siap Gate-Out)'
                            : 'SPPB Jalur Hijau Terbit — Menunggu Otorisasi Pelepasan E-Seal (Masih LOCKED)';
                        $sev = 'INFO';
                    } elseif ($ceisaSt === 'JALUR_MERAH') {
                        $bottleneck = 'Tertahan Jalur Merah (Direlokasi ke Karantina Blok B — E-Seal LOCKED)';
                        $sev = 'HIGH';
                    } elseif ($ceisaSt === 'HOLD') {
                        $bottleneck = 'Customs HOLD: Direlokasi ke Karantina Blok B (E-Seal LOCKED)';
                        $sev = 'WARNING';
                    } elseif ($ceisaSt === 'REJECTED') {
                        $bottleneck = 'Pengajuan BC 2.3 Ditolak (REJECTED 422) — Karantina Blok B (E-Seal LOCKED)';
                        $sev = 'HIGH';
                    } else {
                        $sev = 'INFO';
                    }

                    // Lock-In Rule #3: Move from Block A (A1-1..) to valid Block B (B1-1..) automatically
                    if (in_array($ceisaSt, ['JALUR_MERAH', 'HOLD', 'REJECTED'], true) && strpos((string)$yardSlot, 'A') === 0) {
                        $rmChk = checkStackRemovalAllowed($db, $containerNo);
                        if ($rmChk['ok']) {
                            $holdSlot = findNextValidWmsSlot($db, 'B', $containerNo, $sizeTeu);
                            if ($holdSlot) {
                                $oldSlot = $yardSlot;
                                $yardSlot = $holdSlot;
                                logAuditDb($db, 'WMS AUTO-RELOCATE', $containerNo, 'WARN', 'WMS_RELOCATE_BLOK_A_TO_B', "Relokasi Otomatis Jalur Merah: Kontainer $containerNo dipindahkan dari [$oldSlot] ke Karantina Blok B [$yardSlot].");
                            }
                        }
                    }

                    if (empty($input['audit_action'])) {
                        logAuditDb($db, 'DJBC CEISA 4.0 SIMULATOR', $containerNo, $sev, 'STAGE4_CUSTOMS_' . $ceisaSt, "TAHAP 4A (Keputusan Customs): Respons CEISA untuk $containerNo adalah [$ceisaSt]. Posisi Lot: [$yardSlot]. Status E-Seal: [$esealSt].");
                    }
                }

                // -------------------------------------------------------------
                // STAGE 5: GATE-OUT TO CUSTOMER -> DISPATCH EXTERNAL_TMS TRUCK
                // -------------------------------------------------------------
                if ($stage >= 5) {
                    if (getSystemSetting($db, 'require_erp_payment', '0') === '1' && !$forceBypass) {
                        $invChk = $db->prepare("SELECT `invoice_no`, `payment_status`, `total_idr` FROM `erp_billing` WHERE `container_no` = :cn LIMIT 1");
                        $invChk->execute([':cn' => $containerNo]);
                        $invRow = $invChk->fetch();
                        if ($invRow && $invRow['payment_status'] !== 'PAID') {
                            logInterSystemEvent($db, 'ERP', 'WMS', 'ERP_GATE_OUT_BLOCKED_UNPAID', $containerNo, "ERP memblokir Gate-Out $containerNo karena Invoice {$invRow['invoice_no']} belum lunas (UNPAID).", $invRow, 402);
                            echo json_encode([
                                'success'      => false,
                                'error'        => 'ERP_INVOICE_UNPAID',
                                'container_no' => $containerNo,
                                'invoice_no'   => $invRow['invoice_no'],
                                'total_idr'    => (int)$invRow['total_idr'],
                                'message'      => "KEBIJAKAN BILLING ERP AKTIF: Gate-Out [$containerNo] ditahan karena Invoice [{$invRow['invoice_no']}] (Rp " . number_format((int)$invRow['total_idr'], 0, ',', '.') . ") berstatus UNPAID! Lunasi tagihan ERP terlebih dahulu."
                            ]);
                            exit;
                        }
                    }
                    $rmChk = checkStackRemovalAllowed($db, $containerNo);
                    if (!$rmChk['ok'] && !$forceBypass) {
                        echo json_encode(['success' => false, 'error' => $rmChk['error'], 'message' => $rmChk['message']]);
                        exit;
                    }
                    $extTrk = assignTmsTruck($db, 'EXTERNAL_TMS', $extTruckId, $containerNo, 'INBOUND', 'YARD_' . ($yardSlot ?: 'BLOK_A'), 'GATE_OUT_CUSTOMER', $yardSlot, 'ON_TRIP');
                    if ($extTrk) {
                        $extTruckId = $extTrk['truck_id'];
                        $db->prepare("UPDATE `inbound_manifest` SET `tms_truck_id` = :tid, `tms_truck_plate` = :pl, `tms_driver_name` = :drv WHERE `container_no` = :cn")
                           ->execute([':tid' => $extTruckId, ':pl' => $extTrk['plate_no'], ':drv' => $extTrk['driver_name'], ':cn' => $containerNo]);
                    }
                    // Complete Gate-Out trip -> truck returns to AVAILABLE & total_trips + 1
                    releaseTmsTruck($db, $containerNo, 'EXTERNAL_TMS', 'POOL_TMS_GATE');

                    $bottleneck = 'Selesai (COMPLETED — Kontainer Telah Gate-Out ke Customer via EXTERNAL_TMS)';
                    try {
                        $db->prepare("UPDATE `fleet_armada` SET `location` = 'Gate-Out / Customer Delivery', `lock_status` = 'UNLOCKED', `status_color` = 'emerald' WHERE `eseal_sscc` = :es OR `plate` = :pl")
                           ->execute([':es' => $curr['eseal_id'], ':pl' => $curr['tms_truck_plate']]);
                    } catch (Exception $e) {}
                    if (empty($input['audit_action'])) {
                        $extLbl = $extTrk ? "{$extTrk['truck_id']} ({$extTrk['plate_no']})" : $curr['tms_truck_plate'];
                        logAuditDb($db, 'GATE-OUT OFFICER 02 & TMS', $containerNo, 'INFO', 'STAGE5_GATE_OUT_COMPLETED', "TAHAP 5 (Gate-Out Selesai): Kontainer $containerNo (SPPB_HIJAU, E-Seal UNLOCKED) dijemput Truk Eksternal $extLbl (EXTERNAL_TMS) dari [$yardSlot] menuju Customer. Slot Yard dikosongkan & truk kembali AVAILABLE.");
                    }
                }

                // Update yard_slots table atomically
                if ($stage >= 5) {
                    freeWmsSlotForContainer($db, $containerNo);
                } elseif ($yardSlot && $yardSlot !== '-' && $yardSlot !== 'GATE-OUT') {
                    $slotState = ($ceisaSt === 'SPPB_HIJAU') ? 'SPPB_READY' : ((in_array($ceisaSt, ['JALUR_MERAH', 'HOLD', 'REJECTED'], true) || $rfidSt === 'MISMATCH') ? 'HOLD_MERAH' : 'INBOUND');
                    occupyWmsSlot($db, $yardSlot, $containerNo, 'INBOUND', $slotState);
                }

                // Sync manifest_items badge
                try {
                    $badgeColor = ($ceisaSt === 'SPPB_HIJAU') ? 'emerald' : (in_array($ceisaSt, ['JALUR_MERAH', 'REJECTED'], true) ? 'rose' : 'amber');
                    $db->prepare("UPDATE `manifest_items` SET `ceisa_status` = :cs, `status_badge` = :bd, `gross_weight` = :gw WHERE `container_no` = :cn")
                       ->execute([':cs' => $ceisaSt, ':bd' => $badgeColor, ':gw' => $actKg, ':cn' => $containerNo]);
                } catch (Exception $e) {}

                $finalYard = ($stage >= 5) ? 'GATE-OUT' : $yardSlot;
                $upd = $db->prepare("UPDATE `inbound_manifest` SET
                    `current_stage` = :stg,
                    `actual_weight_kg` = :akg,
                    `rfid_status` = :rfid,
                    `ceisa_status` = :cs,
                    `eseal_status` = :es,
                    `yard_slot` = :ys,
                    `pre_clearance_hrs` = :pre,
                    `customs_clearance_hrs` = :cust,
                    `post_clearance_hrs` = :post,
                    `bottleneck_note` = :bn
                    WHERE `container_no` = :cn
                ");
                $upd->execute([
                    ':stg'  => $stage,
                    ':akg'  => $actKg,
                    ':rfid' => $rfidSt,
                    ':cs'   => $ceisaSt,
                    ':es'   => $esealSt,
                    ':ys'   => $finalYard,
                    ':pre'  => $preHrs,
                    ':cust' => $custHrs,
                    ':post' => $postHrs,
                    ':bn'   => $bottleneck,
                    ':cn'   => $containerNo
                ]);

                // Sync master containers table + Idempotent ERP Billing + Inter-System Event
                $locState = ($stage >= 5) ? 'GATE_OUT' : (($stage >= 3 && $finalYard !== '-') ? 'IN_YARD' : (($stage === 2) ? 'AT_GATE_IN' : 'ON_TRUCK'));
                syncContainerMaster($db, [
                    'container_no'      => $containerNo,
                    'flow_type'         => 'INBOUND',
                    'size_teu'          => $sizeTeu,
                    'carrier_line'      => substr($containerNo, 0, 4),
                    'brand_color'       => getCarrierBrandColor($containerNo),
                    'owner_company'     => $curr['importer'],
                    'commodity'         => $curr['commodity'],
                    'gross_weight_kg'   => $actKg,
                    'eseal_id'          => $curr['eseal_id'],
                    'eseal_status'      => $esealSt,
                    'customs_status'    => $ceisaSt,
                    'location_state'    => $locState,
                    'yard_slot_code'    => ($stage >= 5 || $finalYard === '-') ? null : $finalYard,
                    'assigned_truck_id' => $extTruckId,
                    'internal_truck_id' => $intTruckId,
                    'current_stage'     => $stage
                ]);
                recalculateErpBilling($db, $containerNo);
                if ($stage === 3) {
                    logInterSystemEvent($db, 'WMS', 'ERP', 'WMS_TO_ERP_STORAGE_BILLED', $containerNo, "WMS mengonfirmasi penumpukan $containerNo di Lot [$finalYard] & meneruskan biaya sewa yard ke ERP.", ['container_no' => $containerNo, 'yard_slot' => $finalYard, 'storage_fee_idr' => 450000]);
                } elseif ($stage === 4) {
                    logInterSystemEvent($db, 'ERP', 'CEISA', 'ERP_TO_CEISA_SUBMIT_BC23', $containerNo, "ERP mengirim dokumen BC 2.3 ({$curr['bc_document']}) & data penangguhan pajak PLB untuk $containerNo ke CEISA 4.0.", ['container_no' => $containerNo, 'bc_document' => $curr['bc_document'], 'cif_usd' => (float)$curr['cif_usd']]);
                    logInterSystemEvent($db, 'CEISA', 'ERP', 'CEISA_TO_ERP_DECISION', $containerNo, "CEISA 4.0 mengembalikan keputusan [$ceisaSt] untuk $containerNo ke ERP.", ['container_no' => $containerNo, 'decision' => $ceisaSt, 'eseal_status' => $esealSt]);
                    logInterSystemEvent($db, 'ERP', 'WMS', 'ERP_TO_WMS_CLEARANCE_SYNC', $containerNo, "ERP meneruskan status pabean [$ceisaSt] ke WMS (Lot: [$finalYard]).", ['container_no' => $containerNo, 'customs_status' => $ceisaSt, 'yard_slot' => $finalYard]);
                }

                if (!empty($input['audit_action'])) {
                    logAuditDb(
                        $db,
                        $input['audit_actor'] ?? 'INBOUND ENGINE',
                        $containerNo,
                        $input['audit_severity'] ?? 'INFO',
                        $input['audit_action'],
                        $input['audit_detail'] ?? "Tahap $stage diperbarui untuk kontainer $containerNo"
                    );
                }

                echo json_encode([
                    'success'         => true,
                    'container_no'    => $containerNo,
                    'stage'           => $stage,
                    'rfid_status'     => $rfidSt,
                    'scanner_result'  => $rfidSt,
                    'weight_diff_pct' => $devPct,
                    'mismatch_reason' => ($rfidSt === 'MISMATCH') ? $bottleneck : '',
                    'ceisa_status'    => $ceisaSt,
                    'eseal_status'    => $esealSt,
                    'yard_slot'        => ($stage >= 5) ? 'GATE-OUT' : $yardSlot,
                    'assigned_slot'    => ($stage >= 5) ? 'GATE-OUT' : $yardSlot,
                    'payload_security' => $GLOBALS['PLB_PAYLOAD_SECURITY'] ?? null,
                    'data'             => getInitialData($db)
                ]);
                break;

            // =================================================================
            // 3. CREATE / REGISTER OUTBOUND EXPORT CONTAINER (STAGE 1 STUFFING)
            // =================================================================
            case 'create_outbound':
                $input = readValidatedJsonInput($db);
                plbAssertNotOpnameFrozen($db, $input, 'Registrasi Outbound Ekspor');
                $containerNo = strtoupper(trim($input['container_no'] ?? ''));
                if (!$containerNo) {
                    $prefixes = ['TGHU', 'EVRU', 'SUDU', 'MAEU', 'KLINE', 'OOLU', 'ONEU'];
                    $containerNo = $prefixes[array_rand($prefixes)] . '-' . rand(100000, 999999) . '-' . rand(1, 9);
                }
                $carrier    = trim((string)($input['carrier_line'] ?? $input['carrier'] ?? '')) ?: 'EVERGREEN';
                $exporter   = trim((string)($input['exporter'] ?? '')) ?: 'PT Nusantara Ekspor';
                $npwp       = trim((string)($input['npwp'] ?? '')) ?: ('02.' . rand(100,999) . '.' . rand(100,999) . '.1-092.000');
                $commodity  = trim((string)($input['commodity'] ?? '')) ?: 'Semikonduktor & Modul IoT';
                $hsCode     = trim((string)($input['hs_code'] ?? '')) ?: '8542.31.00';
                $dest       = trim((string)($input['destination_port'] ?? '')) ?: 'Port of Singapore (SGSIN)';
                $pebNo      = trim((string)($input['peb_number'] ?? '')) ?: ('PEB-' . date('Ymd') . '-' . rand(100, 999));
                $declKg     = max(100, (int)($input['declared_weight_kg'] ?? 22500));
                $actKg      = isset($input['actual_weight_kg']) && (int)$input['actual_weight_kg'] > 0
                    ? (int)$input['actual_weight_kg']
                    : ($declKg + rand(5, 45));
                $fobUsd     = (float)($input['fob_usd'] ?? rand(85000, 220000));
                $esealId    = trim((string)($input['eseal_id'] ?? '')) ?: ('SSCC-OUT-' . rand(20, 99));
                $vessel     = trim((string)($input['vessel_name'] ?? '')) ?: 'MV Evergreen Glory';
                $hash       = trim((string)($input['audit_hash'] ?? '')) ?: ('0x77A1' . bin2hex(random_bytes(6)));
                $sizeTeu    = '40FT'; // Locked 40FT standard for clean 3-tier stacking

                // Pre-validate preferred_slot_code BEFORE assigning truck or inserting row so failed placement never leaves stuck trucks or orphan rows
                $prefSlot = strtoupper(trim((string)($input['preferred_slot_code'] ?? '')));
                $placeNow = !empty($input['place_in_yard_now']);
                if ($placeNow && $prefSlot !== '' && $prefSlot !== 'AUTO') {
                    $valPre = validateWmsSlotPlacement($db, $prefSlot, $containerNo, $sizeTeu, false);
                    if (!$valPre['ok']) {
                        echo json_encode(['success' => false, 'error' => $valPre['error'], 'message' => $valPre['message']]);
                        exit;
                    }
                }

                // Clear any stale yard slot & cancel stale truck assignments if re-registering an existing outbound container_no
                freeWmsSlotForContainer($db, $containerNo);
                releaseTmsTruck($db, $containerNo, null, null);
                $db->prepare("UPDATE `truck_dispatch_orders` SET `order_status` = 'CANCELLED' WHERE `container_no` = :cn")->execute([':cn' => $containerNo]);

                // LOCK-IN RULE #1: Outbound Gate-In (Stage 1 -> Yard Blok C) MUST use EXTERNAL_TMS truck!
                $reqTruckId = trim((string)($input['tms_truck_id'] ?? ''));
                $extTrk = assignTmsTruck($db, 'EXTERNAL_TMS', ($reqTruckId && strtoupper($reqTruckId) !== 'AUTO') ? $reqTruckId : null, $containerNo, 'OUTBOUND', 'EXTERNAL_FACTORY', 'GATE_IN_BLOK_C', null, 'ASSIGNED');
                $tmsTruckId = $extTrk ? $extTrk['truck_id'] : null;
                $truckPlate = trim((string)($input['tms_truck_plate'] ?? $input['tms_truck'] ?? '')) ?: ($extTrk ? $extTrk['plate_no'] : 'B 9442 KJT');
                $driver     = trim((string)($input['tms_driver_name'] ?? $input['tms_driver'] ?? '')) ?: ($extTrk ? $extTrk['driver_name'] : 'Surya Darma (DRV-102)');

                // LOCK-IN RULE #2: Outbound ALWAYS starts UNSEALED (plain mechanical padlock until Bea Cukai seals at Stage 3/4)
                $stmt = $db->prepare("INSERT INTO `outbound_exports`
                    (`container_no`, `carrier_line`, `exporter`, `npwp`, `commodity`, `hs_code`, `destination_port`, `peb_number`, `npe_number`, `npe_status`, `declared_weight_kg`, `actual_weight_kg`, `fob_usd`, `eseal_id`, `eseal_battery`, `eseal_signal_dbm`, `eseal_status`, `size_teu`, `tms_truck_id`, `internal_truck_id`, `tms_truck_plate`, `tms_driver_name`, `yard_slot`, `vessel_name`, `audit_hash`, `current_stage`, `dwelling_seconds`)
                    VALUES (:cn, :car, :exp, :npwp, :comm, :hs, :dest, :peb, '-', 'WAITING_NPE', :dkg, :akg, :fob, :esid, 100, -56, 'UNSEALED / MENUNGGU BC', :sz, :tid, NULL, :tp, :drv, '-', :vsl, :hash, 1, 0)
                    ON DUPLICATE KEY UPDATE
                        `carrier_line`=VALUES(`carrier_line`),
                        `exporter`=VALUES(`exporter`),
                        `npwp`=VALUES(`npwp`),
                        `commodity`=VALUES(`commodity`),
                        `hs_code`=VALUES(`hs_code`),
                        `destination_port`=VALUES(`destination_port`),
                        `peb_number`=VALUES(`peb_number`),
                        `npe_number`='-',
                        `npe_status`='WAITING_NPE',
                        `yard_slot`='-',
                        `declared_weight_kg`=VALUES(`declared_weight_kg`),
                        `actual_weight_kg`=VALUES(`actual_weight_kg`),
                        `fob_usd`=VALUES(`fob_usd`),
                        `eseal_id`=VALUES(`eseal_id`),
                        `eseal_status`='UNSEALED / MENUNGGU BC',
                        `size_teu`=VALUES(`size_teu`),
                        `tms_truck_id`=VALUES(`tms_truck_id`),
                        `internal_truck_id`=NULL,
                        `tms_truck_plate`=VALUES(`tms_truck_plate`),
                        `tms_driver_name`=VALUES(`tms_driver_name`),
                        `vessel_name`=VALUES(`vessel_name`),
                        `audit_hash`=VALUES(`audit_hash`),
                        `current_stage`=1,
                        `dwelling_seconds`=0
                ");
                $stmt->execute([
                    ':cn'   => $containerNo,
                    ':car'  => $carrier,
                    ':exp'  => $exporter,
                    ':npwp' => $npwp,
                    ':comm' => $commodity,
                    ':hs'   => $hsCode,
                    ':dest' => $dest,
                    ':peb'  => $pebNo,
                    ':dkg'  => $declKg,
                    ':akg'  => $actKg,
                    ':fob'  => $fobUsd,
                    ':esid' => $esealId,
                    ':sz'   => $sizeTeu,
                    ':tid'  => $tmsTruckId,
                    ':tp'   => $truckPlate,
                    ':drv'  => $driver,
                    ':vsl'  => $vessel,
                    ':hash' => $hash
                ]);

                // Optional immediate placement in Blok C if requested at registration
                $assignedSlot = '-';
                $initStage = 1;
                $locState = 'AT_GATE_IN';
                $prefSlot = strtoupper(trim((string)($input['preferred_slot_code'] ?? '')));
                $placeNow = !empty($input['place_in_yard_now']);
                if ($placeNow) {
                    if ($prefSlot !== '' && $prefSlot !== 'AUTO') {
                        $val = validateWmsSlotPlacement($db, $prefSlot, $containerNo, $sizeTeu, false);
                        if (!$val['ok']) {
                            echo json_encode(['success' => false, 'error' => $val['error'], 'message' => $val['message']]);
                            exit;
                        }
                        $assignedSlot = $prefSlot;
                    } else {
                        $assignedSlot = findNextValidWmsSlot($db, 'C', $containerNo, $sizeTeu) ?: '-';
                    }
                    if ($assignedSlot !== '-') {
                        occupyWmsSlot($db, $assignedSlot, $containerNo, 'OUTBOUND', 'EXPORT_READY');
                        releaseTmsTruck($db, $containerNo, 'EXTERNAL_TMS', 'POOL_TMS_GATE');
                        $initStage = 2;
                        $locState = 'IN_YARD';
                        $db->prepare("UPDATE `outbound_exports` SET `yard_slot` = :ys, `current_stage` = 2 WHERE `container_no` = :cn")
                           ->execute([':ys' => $assignedSlot, ':cn' => $containerNo]);
                    }
                }

                // Sync to master containers table (Outbound E-Seal STRICTLY 'UNSEALED') + Idempotent ERP Billing
                syncContainerMaster($db, [
                    'container_no'      => $containerNo,
                    'flow_type'         => 'OUTBOUND',
                    'size_teu'          => $sizeTeu,
                    'carrier_line'      => $carrier,
                    'brand_color'       => getCarrierBrandColor($carrier . ' ' . $containerNo),
                    'owner_company'     => $exporter,
                    'commodity'         => $commodity,
                    'gross_weight_kg'   => $actKg,
                    'eseal_id'          => $esealId,
                    'eseal_status'      => 'UNSEALED',
                    'customs_status'    => 'WAITING_NPE',
                    'location_state'    => $locState,
                    'yard_slot_code'    => ($assignedSlot !== '-') ? $assignedSlot : null,
                    'assigned_truck_id' => $tmsTruckId,
                    'internal_truck_id' => null,
                    'current_stage'     => $initStage
                ]);
                $outInvNo = recalculateErpBilling($db, $containerNo);
                logInterSystemEvent($db, 'ERP', 'WMS', 'ERP_TO_WMS_EXPORT_ORDER', $containerNo, "ERP menerbitkan Order Ekspor & Invoice [$outInvNo] untuk $containerNo ($exporter) dan mengirim instruksi penyiapan ke WMS.", ['invoice_no' => $outInvNo, 'container_no' => $containerNo, 'peb_number' => $pebNo, 'fob_usd' => $fobUsd]);

                $trkNote = $extTrk ? "Truk Eksternal {$extTrk['truck_id']} ({$extTrk['plate_no']})" : $truckPlate;
                logAuditDb($db, 'PCS OUTBOUND & TMS', $containerNo, 'INFO', 'OUTBOUND_STAGE1_MANIFES', "TAHAP 1 (Gate-In & Manifes PEB): Kontainer Ekspor $containerNo ($sizeTeu, $exporter, $declKg KG) tiba bersama $trkNote [E-Seal: UNSEALED / Kunci Gembok Biasa] | Hash: $hash");

                echo json_encode([
                    'success'          => true,
                    'container_no'     => $containerNo,
                    'yard_slot'        => $assignedSlot,
                    'tms_truck_id'     => $tmsTruckId,
                    'audit_hash'       => $hash,
                    'payload_security' => $GLOBALS['PLB_PAYLOAD_SECURITY'] ?? null,
                    'data'             => getInitialData($db)
                ]);
                break;

            // =================================================================
            // 4. ADVANCE / UPDATE OUTBOUND EXPORT STAGE (STAGES 2 TO 5 & TAMPER)
            // =================================================================
            case 'advance_outbound_stage':
                $input = readValidatedJsonInput($db);
                plbAssertNotOpnameFrozen($db, $input, 'Pergerakan Stage Outbound');
                $containerNo = $input['container_no'] ?? '';
                if (!$containerNo) {
                    echo json_encode(['success' => false, 'message' => 'Missing container_no']);
                    exit;
                }
                $rowStmt = $db->prepare("SELECT * FROM `outbound_exports` WHERE `container_no` = :cn");
                $rowStmt->execute([':cn' => $containerNo]);
                $curr = $rowStmt->fetch();
                if (!$curr) {
                    echo json_encode(['success' => false, 'message' => 'Export container not found']);
                    exit;
                }

                $stage      = isset($input['current_stage']) ? (int)$input['current_stage'] : (isset($input['stage']) ? (int)$input['stage'] : (int)$curr['current_stage']);
                $npeNo      = $input['npe_number'] ?? $curr['npe_number'];
                $npeSt      = $input['npe_status'] ?? $curr['npe_status'];
                $esealSt    = $input['eseal_status'] ?? $curr['eseal_status'];
                $yardSlot   = $input['yard_slot'] ?? $curr['yard_slot'];
                $dwellSec   = isset($input['dwelling_seconds']) ? (int)$input['dwelling_seconds'] : (int)$curr['dwelling_seconds'];
                $sizeTeu    = $curr['size_teu'] ?? '40FT';
                $extTruckId = $curr['tms_truck_id'] ?? null;
                $intTruckId = $curr['internal_truck_id'] ?? null;

                // Handle tamper or anomaly/quarantine flag if passed
                if (isset($input['is_tampered'])) {
                    $esealSt = $input['is_tampered'] ? 'TAMPERED / BREACH' : 'ACTIVE & LOCKED';
                }
                $explicitAnomalyFlag = array_key_exists('is_anomaly', $input);
                if ($explicitAnomalyFlag && !$input['is_anomaly']) {
                    $isAnomaly = false;
                    if (in_array(strtoupper((string)$npeSt), ['HOLD_MERAH', 'MISMATCH', 'JALUR_MERAH', 'HOLD'], true)) {
                        $npeSt = ($stage >= 3) ? 'NPE_ISSUED' : 'WAITING_NPE';
                    }
                } else {
                    $isAnomaly = !empty($input['is_anomaly']) || in_array(strtoupper((string)$npeSt), ['HOLD_MERAH', 'MISMATCH', 'JALUR_MERAH', 'HOLD'], true);
                }

                // Stage 2 or 4: Allocate precision slot in Blok B (Karantina) when anomaly, else Blok C (Ekspor)
                $requestedSlot = strtoupper(trim((string)($input['requested_slot'] ?? '')));
                $slotMode      = strtoupper(trim((string)($input['slot_mode'] ?? 'AUTO')));

                if ($isAnomaly && $stage < 5) {
                    if ($slotMode === 'MANUAL' && $requestedSlot !== '' && $requestedSlot !== '-') {
                        $val = validateWmsSlotPlacement($db, $requestedSlot, $containerNo, $sizeTeu, true);
                        if (!$val['ok']) {
                            echo json_encode(['success' => false, 'error' => $val['error'], 'message' => $val['message']]);
                            exit;
                        }
                        $holdSlot = $requestedSlot;
                    } else {
                        $holdSlot = (strpos((string)$yardSlot, 'B') === 0 && preg_match('/^B\d+-[123]$/', (string)$yardSlot))
                            ? $yardSlot
                            : findNextValidWmsSlot($db, 'B', $containerNo, $sizeTeu);
                    }
                    if (!$holdSlot) {
                        echo json_encode([
                            'success' => false,
                            'error'   => 'YARD_FULL',
                            'message' => 'KAPASITAS YARD PENUH: Seluruh slot Karantina Blok B sedang terisi!'
                        ]);
                        exit;
                    }
                    $yardSlot = $holdSlot;
                    occupyWmsSlot($db, $yardSlot, $containerNo, 'OUTBOUND', 'HOLD_MERAH');
                    releaseTmsTruck($db, $containerNo, 'EXTERNAL_TMS', 'POOL_TMS_GATE');
                } elseif (($stage === 2 || $stage === 4) && ($slotMode === 'MANUAL' && $requestedSlot !== '' || $yardSlot === '-' || empty($yardSlot) || $yardSlot === 'VESSEL_DECK' || strpos((string)$yardSlot, 'B') === 0 || strpos((string)$yardSlot, 'KAPAL') === 0)) {
                    if ($slotMode === 'MANUAL' && $requestedSlot !== '' && $requestedSlot !== '-') {
                        $val = validateWmsSlotPlacement($db, $requestedSlot, $containerNo, $sizeTeu, false);
                        if (!$val['ok']) {
                            echo json_encode(['success' => false, 'error' => $val['error'], 'message' => $val['message']]);
                            exit;
                        }
                        $freeSlot = $requestedSlot;
                    } else {
                        $freeSlot = findNextValidWmsSlot($db, 'C', $containerNo, $sizeTeu);
                    }
                    if (!$freeSlot) {
                        echo json_encode([
                            'success' => false,
                            'error'   => 'YARD_FULL',
                            'message' => 'KAPASITAS YARD PENUH: Seluruh slot Penampungan Ekspor Blok C sedang terisi!'
                        ]);
                        exit;
                    }
                    $yardSlot = $freeSlot;
                    occupyWmsSlot($db, $yardSlot, $containerNo, 'OUTBOUND', 'EXPORT_READY');
                    // Stage 2: EXTERNAL_TMS truck finished Gate-In drop-off to Blok C -> AVAILABLE
                    releaseTmsTruck($db, $containerNo, 'EXTERNAL_TMS', 'POOL_TMS_GATE');
                }

                // Stage 1: Barang dari Luar Masuk Gerbang & Terbit Manifes PEB (E-Seal UNSEALED)
                if ($stage === 1 && empty($input['is_tampered']) && empty($input['seal_action'])) {
                    $esealSt = 'UNSEALED / MENUNGGU BC';
                }
                if ($stage === 1) {
                    emitWcsMheCommand($db, $containerNo, 'UHF_RFID_PORTAL', 'RFID-GATE-IN-01', 'RFID_AUTO_SCAN', null, null, 'MQTT-TLS', 'WMS', [
                        'flow_type' => 'OUTBOUND',
                        'peb_doc'   => $curr['peb_doc'] ?? '-'
                    ]);
                    emitWcsMheCommand($db, $containerNo, 'WEIGHBRIDGE_LC', 'WB-GATE-01', 'LOADCELL_WEIGH', null, null, 'Modbus-TCP', 'WMS', [
                        'flow_type'   => 'OUTBOUND',
                        'declared_kg' => (float)($curr['weight_kg'] ?? 22500)
                    ]);
                }

                // Stage 3 (Pemeriksaan oleh Bea Cukai di Penampungan): Terbit NPE / Clearance
                if ($stage === 3 && !$isAnomaly && ($npeNo === '-' || empty($npeNo))) {
                    $npeNo = 'NPE-' . date('Ymd') . '-00' . rand(800, 999) . '/KPU.01';
                    $npeSt = 'NPE_ISSUED';
                }

                // Stage 4 (Penyegelan E-Seal oleh Bea Cukai setelah NPE terbit)
                if ($stage === 4 && empty($input['is_tampered'])) {
                    if (!$isAnomaly && ($npeNo === '-' || empty($npeNo))) {
                        $npeNo = 'NPE-' . date('Ymd') . '-00' . rand(800, 999) . '/KPU.01';
                        $npeSt = 'NPE_ISSUED';
                    }
                    $esealSt = 'ACTIVE & LOCKED';
                    emitWcsMheCommand($db, $containerNo, 'ESEAL_ACTUATOR', 'ESL-GW-01', 'LOCK_SEAL', $yardSlot, null, 'MQTT-TLS', 'CEISA', [
                        'eseal_id'  => $curr['eseal_id'] ?? 'ESL-OUT',
                        'npe_no'    => $npeNo,
                        'flow_type' => 'OUTBOUND'
                    ]);
                }
                if (!empty($input['seal_action']) && empty($input['is_tampered'])) {
                    $esealSt = 'ACTIVE & LOCKED';
                }

                // Stage 5: Loaded onto Vessel -> LIFO Stack Check + Customs/E-Seal Guard + Optional ERP Payment Guard + Validate vessel_slots + INTERNAL_YARD truck!
                if ($stage === 5) {
                    $rmChk = checkStackRemovalAllowed($db, $containerNo);
                    if (!$rmChk['ok'] && empty($input['force_override'])) {
                        echo json_encode(['success' => false, 'error' => $rmChk['error'], 'message' => $rmChk['message']]);
                        exit;
                    }
                    if (empty($input['force_override'])) {
                        $npeChkUpper = strtoupper((string)$npeSt);
                        $normOutSeal = normalizeContainerEsealStatus($esealSt, 'OUTBOUND');
                        if ($isAnomaly || in_array($npeChkUpper, ['HOLD', 'HOLD_MERAH', 'JALUR_MERAH', 'REJECTED', 'MISMATCH'], true)) {
                            echo json_encode([
                                'success'      => false,
                                'error'        => 'CUSTOMS_NPE_REQUIRED',
                                'container_no' => $containerNo,
                                'npe_status'   => $npeSt,
                                'message'      => "PEMUATAN KAPAL DITOLAK: Kontainer ekspor [$containerNo] tertahan pabean [$npeSt]. Wajib terbit NPE (NPE_ISSUED) di Tahap 3 sebelum dimuat ke kapal!"
                            ]);
                            exit;
                        }
                        if ($normOutSeal === 'TAMPERED' || ((int)$curr['current_stage'] >= 3 && $normOutSeal !== 'LOCKED')) {
                            echo json_encode([
                                'success'      => false,
                                'error'        => 'ESEAL_LOCK_REQUIRED',
                                'container_no' => $containerNo,
                                'eseal_status' => $esealSt,
                                'message'      => "PEMUATAN KAPAL DITOLAK: E-Seal kontainer [$containerNo] berstatus [$esealSt]. Wajib disegel LOCKED oleh Bea Cukai di Tahap 4 sebelum dimuat ke kapal!"
                            ]);
                            exit;
                        }
                        if ($normOutSeal !== 'LOCKED') {
                            $esealSt = 'ACTIVE & LOCKED';
                        }
                        if ($npeNo === '-' || empty($npeNo)) {
                            $npeNo = 'NPE-' . date('Ymd') . '-00' . rand(800, 999) . '/KPU.01';
                        }
                    }
                    if (getSystemSetting($db, 'require_erp_payment', '0') === '1' && empty($input['force_override'])) {
                        $invChk = $db->prepare("SELECT `invoice_no`, `payment_status`, `total_idr` FROM `erp_billing` WHERE `container_no` = :cn LIMIT 1");
                        $invChk->execute([':cn' => $containerNo]);
                        $invRow = $invChk->fetch();
                        if ($invRow && $invRow['payment_status'] !== 'PAID') {
                            logInterSystemEvent($db, 'ERP', 'WMS', 'ERP_LOADING_BLOCKED_UNPAID', $containerNo, "ERP memblokir pemuatan kapal $containerNo karena Invoice {$invRow['invoice_no']} berstatus UNPAID.", $invRow, 402);
                            echo json_encode([
                                'success'      => false,
                                'error'        => 'ERP_INVOICE_UNPAID',
                                'container_no' => $containerNo,
                                'invoice_no'   => $invRow['invoice_no'],
                                'total_idr'    => (int)$invRow['total_idr'],
                                'message'      => "KEBIJAKAN BILLING ERP AKTIF: Muat Kapal [$containerNo] ditahan karena Invoice [{$invRow['invoice_no']}] (Rp " . number_format((int)$invRow['total_idr'], 0, ',', '.') . ") belum lunas (UNPAID)!"
                            ]);
                            exit;
                        }
                    }

                    // Validate & allocate real MySQL vessel_slots (BAY1-S1..BAY2-S4)
                    $reqVesselSlot = strtoupper(trim((string)($input['vessel_slot'] ?? '')));
                    $vesselSlotRow = null;
                    if ($reqVesselSlot !== '') {
                        $vsChk = $db->prepare("SELECT * FROM `vessel_slots` WHERE `slot_code` = :sc LIMIT 1");
                        $vsChk->execute([':sc' => $reqVesselSlot]);
                        $vesselSlotRow = $vsChk->fetch();
                        if (!$vesselSlotRow) {
                            echo json_encode(['success' => false, 'error' => 'INVALID_VESSEL_SLOT', 'message' => "Slot kapal [$reqVesselSlot] tidak valid (gunakan BAY1-S1 s/d BAY2-S4)!"]);
                            exit;
                        }
                        if (!empty($vesselSlotRow['container_no']) && $vesselSlotRow['container_no'] !== $containerNo && $vesselSlotRow['slot_status'] !== 'EMPTY') {
                            echo json_encode([
                                'success' => false,
                                'error'   => 'VESSEL_SLOT_OCCUPIED',
                                'message' => "PELANGGARAN BAY PLAN KAPAL: Slot dek kapal [$reqVesselSlot] sudah diisi oleh kontainer [{$vesselSlotRow['container_no']}]! Pilih slot kapal lain yang kosong."
                            ]);
                            exit;
                        }
                    } else {
                        $vsChk = $db->prepare("SELECT * FROM `vessel_slots` WHERE `slot_status` = 'EMPTY' OR `container_no` IS NULL OR `container_no` = :cn ORDER BY `bay_no` ASC, `row_no` ASC LIMIT 1");
                        $vsChk->execute([':cn' => $containerNo]);
                        $vesselSlotRow = $vsChk->fetch();
                        if (!$vesselSlotRow) {
                            echo json_encode(['success' => false, 'error' => 'VESSEL_FULL', 'message' => 'KAPAL PENUH: Seluruh 8 slot dek kapal (BAY1-S1..BAY2-S4) sudah terisi! Berangkatkan kapal terlebih dahulu.']);
                            exit;
                        }
                    }
                    $vesselSlot = $vesselSlotRow['slot_code'];

                    // Free any previous vessel slot held by this container & occupy target vessel_slot
                    $db->prepare("UPDATE `vessel_slots` SET `container_no` = NULL, `slot_status` = 'EMPTY', `loaded_at` = NULL WHERE `container_no` = :cn")
                       ->execute([':cn' => $containerNo]);
                    $db->prepare("UPDATE `vessel_slots` SET `container_no` = :cn, `slot_status` = 'OCCUPIED', `loaded_at` = NOW() WHERE `slot_code` = :sc")
                       ->execute([':cn' => $containerNo, ':sc' => $vesselSlot]);

                    $pickupSlot = ($yardSlot && $yardSlot !== '-' && strpos((string)$yardSlot, 'KAPAL') !== 0) ? $yardSlot : 'BLOK_C';
                    $intTrk = assignTmsTruck($db, 'INTERNAL_YARD', $intTruckId, $containerNo, 'OUTBOUND', 'YARD_' . $pickupSlot, 'STS02_' . $vesselSlot, $pickupSlot, 'ON_TRIP');
                    if ($intTrk) {
                        $intTruckId = $intTrk['truck_id'];
                        $db->prepare("UPDATE `outbound_exports` SET `internal_truck_id` = :it WHERE `container_no` = :cn")
                           ->execute([':it' => $intTruckId, ':cn' => $containerNo]);
                    }
                    // Complete loading trip -> release INTERNAL_YARD truck back to AVAILABLE & free Yard C slot
                    releaseTmsTruck($db, $containerNo, 'INTERNAL_YARD', 'POOL_DERMAGA');
                    freeWmsSlotForContainer($db, $containerNo);

                    emitWcsMheCommand($db, $containerNo, 'STS_CRANE', 'STS-02', 'SPREADER_LOAD', $vesselSlot, null, 'OPC-UA', 'WMS', [
                        'vessel_slot' => $vesselSlot,
                        'pickup_slot' => $pickupSlot
                    ]);

                    $npeSt = 'EXPORTED';
                    $yardSlot = substr('KAPAL (' . $vesselSlot . ')', 0, 20);
                }

                $upd = $db->prepare("UPDATE `outbound_exports` SET
                    `current_stage` = :stg,
                    `npe_number` = :npe,
                    `npe_status` = :npest,
                    `eseal_status` = :esst,
                    `yard_slot` = :ys,
                    `dwelling_seconds` = :dw
                    WHERE `container_no` = :cn
                ");
                $upd->execute([
                    ':stg'   => $stage,
                    ':npe'   => $npeNo,
                    ':npest' => $npeSt,
                    ':esst'  => $esealSt,
                    ':ys'    => $yardSlot,
                    ':dw'    => $dwellSec,
                    ':cn'    => $containerNo
                ]);

                // Sync master containers table + Idempotent ERP Billing + Inter-System Event
                $outLoc = ($stage >= 5) ? 'SHIPPED' : (($stage >= 2 && $yardSlot !== '-' && strpos((string)$yardSlot, 'KAPAL') !== 0) ? 'IN_YARD' : 'AT_GATE_IN');
                syncContainerMaster($db, [
                    'container_no'      => $containerNo,
                    'flow_type'         => 'OUTBOUND',
                    'size_teu'          => $sizeTeu,
                    'carrier_line'      => $curr['carrier_line'],
                    'brand_color'       => getCarrierBrandColor($curr['carrier_line'] . ' ' . $containerNo),
                    'owner_company'     => $curr['exporter'],
                    'commodity'         => $curr['commodity'],
                    'gross_weight_kg'   => (int)$curr['actual_weight_kg'],
                    'eseal_id'          => $curr['eseal_id'],
                    'eseal_status'      => $esealSt,
                    'customs_status'    => $npeSt,
                    'location_state'    => $outLoc,
                    'yard_slot_code'    => ($stage >= 5 || $yardSlot === '-' || strpos((string)$yardSlot, 'KAPAL') === 0) ? null : $yardSlot,
                    'assigned_truck_id' => $extTruckId,
                    'internal_truck_id' => $intTruckId,
                    'current_stage'     => $stage
                ]);
                recalculateErpBilling($db, $containerNo);
                if ($stage === 2) {
                    logInterSystemEvent($db, 'WMS', 'ERP', 'WMS_TO_ERP_EXPORT_STAGED', $containerNo, "WMS menumpuk kontainer ekspor $containerNo di Lot [$yardSlot] & mengirim biaya penumpukan ke ERP.", ['container_no' => $containerNo, 'yard_slot' => $yardSlot]);
                } elseif ($stage === 3) {
                    logInterSystemEvent($db, 'ERP', 'CEISA', 'ERP_TO_CEISA_SUBMIT_PEB', $containerNo, "ERP mengirim dokumen PEB ({$curr['peb_number']}) untuk $containerNo ke CEISA 4.0.", ['container_no' => $containerNo, 'peb_number' => $curr['peb_number'], 'fob_usd' => (float)$curr['fob_usd']]);
                    logInterSystemEvent($db, 'CEISA', 'ERP', 'CEISA_TO_ERP_NPE_ISSUED', $containerNo, "CEISA 4.0 menerbitkan keputusan [$npeSt / $npeNo] untuk $containerNo ke ERP.", ['container_no' => $containerNo, 'npe_number' => $npeNo, 'npe_status' => $npeSt]);
                    logInterSystemEvent($db, 'ERP', 'WMS', 'ERP_TO_WMS_EXPORT_CLEARED', $containerNo, "ERP meneruskan NPE [$npeNo] ke WMS agar siap disegel & dimuat ke kapal.", ['container_no' => $containerNo, 'npe_number' => $npeNo, 'yard_slot' => $yardSlot]);
                }

                if (!empty($input['audit_action'])) {
                    logAuditDb(
                        $db,
                        $input['audit_actor'] ?? 'OUTBOUND ENGINE',
                        $containerNo,
                        $input['audit_severity'] ?? 'INFO',
                        $input['audit_action'],
                        $input['audit_detail'] ?? "Outbound Tahap $stage diperbarui untuk $containerNo"
                    );
                } else {
                    // Always persist Outbound stage/tamper/quarantine audit trail to MySQL
                    if (isset($input['is_tampered']) && $input['is_tampered']) {
                        logAuditDb($db, 'IOT TAMPER SENSOR', $containerNo, 'CRITICAL', 'OUTBOUND_ESEAL_TAMPERED', "ALERT KEAMANAN: Kabel pengunci E-Seal pada kontainer ekspor $containerNo terdeteksi dipotong (TAMPERED)! Pemuatan diblokir.");
                    } elseif (isset($input['is_tampered']) && !$input['is_tampered']) {
                        logAuditDb($db, 'BEA CUKAI & SECURITY', $containerNo, 'INFO', 'OUTBOUND_ESEAL_RESTORED', "PEMULIHAN SEGEL: E-Seal kontainer ekspor $containerNo telah diverifikasi ulang dan dipulihkan (ACTIVE & LOCKED).");
                    } elseif ($isAnomaly) {
                        logAuditDb($db, 'DJBC CEISA 4.0', $containerNo, 'HIGH', 'OUTBOUND_QUARANTINE_HOLD', "KARANTINA EKSPOR (HOLD MERAH): Kontainer $containerNo dialihkan ke Zona Karantina [$yardSlot] untuk pemeriksaan fisik mendalam.");
                    } elseif ($stage === 2) {
                        logAuditDb($db, 'WMS & RTG CRANE 05', $containerNo, 'INFO', 'OUTBOUND_STAGE2_YARD_STAGED', "TAHAP 2 (Penampungan Blok C): Kontainer ekspor $containerNo ditempatkan pada slot [$yardSlot] (Status E-Seal: $esealSt).");
                    } elseif ($stage === 3) {
                        logAuditDb($db, 'DJBC CEISA 4.0', $containerNo, 'INFO', 'OUTBOUND_STAGE3_NPE_ISSUED', "TAHAP 3 (Pemeriksaan BC & NPE): Manifes PEB kontainer $containerNo disetujui Bea Cukai. Nomor NPE: $npeNo (Status: $npeSt).");
                    } elseif ($stage === 4) {
                        logAuditDb($db, 'PETUGAS BEA CUKAI', $containerNo, 'INFO', 'OUTBOUND_STAGE4_ESEAL_LOCKED', "TAHAP 4 (Penyegelan E-Seal): Petugas Bea Cukai memasang & mengunci E-Seal JT701 pada kontainer $containerNo di [$yardSlot] (Status: $esealSt).");
                    } elseif ($stage === 5) {
                        logAuditDb($db, 'STS CRANE 02 & VESSEL', $containerNo, 'INFO', 'OUTBOUND_STAGE5_LOADED_VESSEL', "TAHAP 5 (Loading ke Kapal): Kontainer ekspor $containerNo (NPE: $npeNo) resmi dimuat ke kapal pada slot [$yardSlot] (Status: EXPORTED).");
                    }
                }

                echo json_encode([
                    'success'          => true,
                    'container_no'     => $containerNo,
                    'npe_number'       => $npeNo,
                    'yard_slot'        => $yardSlot,
                    'payload_security' => $GLOBALS['PLB_PAYLOAD_SECURITY'] ?? null,
                    'data'             => getInitialData($db)
                ]);
                break;

            // =================================================================
            // 5. UPDATE CUSTOMS DECISION & E-SEAL LOCK DIRECTLY IN DB
            // =================================================================
            case 'update_customs_decision':
                $input = readValidatedJsonInput($db);
                $containerNo = $input['container_no'] ?? '';
                $flowType    = $input['flow_type'] ?? 'INBOUND'; // INBOUND or OUTBOUND
                $decision    = $input['decision'] ?? 'SPPB_HIJAU';

                if ($flowType === 'OUTBOUND') {
                    $outRowStmt = $db->prepare("SELECT * FROM `outbound_exports` WHERE `container_no` = :cn LIMIT 1");
                    $outRowStmt->execute([':cn' => $containerNo]);
                    $outRow = $outRowStmt->fetch();
                    if (!$outRow) {
                        http_response_code(404);
                        echo json_encode(['success' => false, 'error' => 'CONTAINER_NOT_FOUND', 'message' => "Kontainer ekspor [$containerNo] tidak ditemukan!"]);
                        exit;
                    }
                    $currYard = (string)$outRow['yard_slot'];
                    $sizeTeu = $outRow['size_teu'] ?? '40FT';

                    $isApproved = ($decision === 'NPE_ISSUED' || $decision === 'EXPORTED');
                    $npeNo = $isApproved ? ('NPE-' . date('Ymd') . '-00' . rand(800, 999) . '/KPU.01') : '-';
                    $storedSt = ($decision === 'HOLD') ? 'HOLD_MERAH' : $decision;
                    $newYard = $currYard;

                    if (!$isApproved && strpos($currYard, 'C') === 0) {
                        $rmChk = checkStackRemovalAllowed($db, $containerNo);
                        if ($rmChk['ok']) {
                            $hSlot = findNextValidWmsSlot($db, 'B', $containerNo, $sizeTeu);
                            if ($hSlot) {
                                $newYard = $hSlot;
                                occupyWmsSlot($db, $newYard, $containerNo, 'OUTBOUND', 'HOLD_MERAH');
                            }
                        }
                    } elseif ($isApproved && strpos($currYard, 'B') === 0) {
                        $rmChk = checkStackRemovalAllowed($db, $containerNo);
                        if ($rmChk['ok']) {
                            $cSlot = findNextValidWmsSlot($db, 'C', $containerNo, $sizeTeu);
                            if ($cSlot) {
                                $newYard = $cSlot;
                                occupyWmsSlot($db, $newYard, $containerNo, 'OUTBOUND', 'EXPORT_READY');
                            }
                        }
                    }

                    if ($isApproved) {
                        $db->prepare("UPDATE `outbound_exports` SET `npe_status` = :st, `npe_number` = :npe, `yard_slot` = :ys, `current_stage` = GREATEST(`current_stage`, 3) WHERE `container_no` = :cn")
                           ->execute([':st' => $storedSt, ':npe' => $npeNo, ':ys' => $newYard, ':cn' => $containerNo]);
                    } else {
                        $db->prepare("UPDATE `outbound_exports` SET `npe_status` = :st, `npe_number` = '-', `yard_slot` = :ys WHERE `container_no` = :cn")
                           ->execute([':st' => $storedSt, ':ys' => $newYard, ':cn' => $containerNo]);
                    }

                    // Sync master containers table
                    $db->prepare("UPDATE `containers` SET `customs_status` = :st, `yard_slot_code` = :ys WHERE `container_no` = :cn")
                       ->execute([':st' => $storedSt, ':ys' => ($newYard && $newYard !== '-' && strpos($newYard, 'KAPAL') !== 0) ? $newYard : null, ':cn' => $containerNo]);

                    logAuditDb($db, 'DJBC CEISA 4.0', $containerNo, ($isApproved ? 'INFO' : 'HIGH'), 'CEISA_EXPORT_DECISION', "Keputusan Pabean Ekspor untuk $containerNo: $storedSt ($npeNo) | Lot: $newYard");
                } else {
                    if ($decision === 'API_ERROR') {
                        logAuditDb($db, 'DJBC CEISA 4.0 SIMULATOR', $containerNo, 'HIGH', 'CEISA_API_ERROR', "Simulasi kegagalan koneksi API CEISA 4.0 untuk $containerNo. Status tetap PENDING & E-Seal tetap LOCKED.");
                        echo json_encode([
                            'success' => false,
                            'error'   => 'CEISA_API_ERROR',
                            'message' => 'Koneksi Simulator CEISA 4.0 gagal (HTTP 503 Gateway Timeout). Status clearance tidak disetujui dan E-Seal tetap LOCKED.',
                            'data'    => getInitialData($db)
                        ]);
                        exit;
                    }
                    $inbRowStmt = $db->prepare("SELECT * FROM `inbound_manifest` WHERE `container_no` = :cn LIMIT 1");
                    $inbRowStmt->execute([':cn' => $containerNo]);
                    $inbRow = $inbRowStmt->fetch();
                    if (!$inbRow) {
                        http_response_code(404);
                        echo json_encode(['success' => false, 'error' => 'CONTAINER_NOT_FOUND', 'message' => "Kontainer impor [$containerNo] tidak ditemukan!"]);
                        exit;
                    }
                    $currYard = (string)$inbRow['yard_slot'];
                    $sizeTeu  = $inbRow['size_teu'] ?? '40FT';

                    $bn = ($decision === 'SPPB_HIJAU')
                        ? 'SPPB Jalur Hijau Terbit — Menunggu Otorisasi Pelepasan E-Seal (Masih LOCKED)'
                        : (($decision === 'JALUR_MERAH') ? 'Tertahan Jalur Merah (Direlokasi ke Karantina Blok B — E-Seal LOCKED)' : 'Ditolak / Menunggu Dokumen Pelengkap (Karantina Blok B — E-Seal LOCKED)');

                    $newYard = $currYard;
                    if ($decision === 'SPPB_HIJAU') {
                        // Symmetric Relocation: If previously held in Blok B quarantine, move back to valid Blok A slot upon SPPB_HIJAU approval!
                        if (strpos($currYard, 'B') === 0) {
                            $rmChk = checkStackRemovalAllowed($db, $containerNo);
                            if ($rmChk['ok']) {
                                $aSlot = findNextValidWmsSlot($db, 'A', $containerNo, $sizeTeu);
                                if ($aSlot) {
                                    $newYard = $aSlot;
                                    occupyWmsSlot($db, $newYard, $containerNo, 'INBOUND', 'SPPB_READY');
                                    logAuditDb($db, 'WMS AUTO-RELOCATE', $containerNo, 'INFO', 'WMS_RELOCATE_BLOK_B_TO_A', "Relokasi SPPB Hijau: Kontainer $containerNo dipindahkan kembali dari Karantina Blok B [$currYard] ke Blok A [$newYard].");
                                }
                            }
                        }
                        $db->prepare("UPDATE `inbound_manifest` SET `ceisa_status` = :st, `rfid_status` = 'MATCHED', `yard_slot` = :ys, `bottleneck_note` = :bn, `current_stage` = GREATEST(`current_stage`, 4) WHERE `container_no` = :cn")
                           ->execute([':st' => $decision, ':ys' => $newYard, ':bn' => $bn, ':cn' => $containerNo]);
                    } else {
                        // LOCK-IN RULE #3: Auto-relocate Blok A (A1-1..) -> Blok B (B1-1..) & sync yard_slots + inbound_manifest + containers
                        if (strpos($currYard, 'A') === 0) {
                            $rmChk = checkStackRemovalAllowed($db, $containerNo);
                            if ($rmChk['ok']) {
                                $hSlot = findNextValidWmsSlot($db, 'B', $containerNo, $sizeTeu);
                                if ($hSlot) {
                                    $newYard = $hSlot;
                                    occupyWmsSlot($db, $newYard, $containerNo, 'INBOUND', 'HOLD_MERAH');
                                    logAuditDb($db, 'WMS AUTO-RELOCATE', $containerNo, 'WARN', 'WMS_RELOCATE_BLOK_A_TO_B', "Relokasi Jalur Merah ($decision): Kontainer $containerNo dipindahkan dari [$currYard] ke Karantina Blok B [$newYard].");
                                }
                            }
                        }
                        $db->prepare("UPDATE `inbound_manifest` SET `ceisa_status` = :st, `eseal_status` = IF(`eseal_status`='TAMPERED','TAMPERED','LOCKED'), `yard_slot` = :ys, `bottleneck_note` = :bn, `current_stage` = GREATEST(`current_stage`, 4) WHERE `container_no` = :cn")
                           ->execute([':st' => $decision, ':ys' => $newYard, ':bn' => $bn, ':cn' => $containerNo]);
                    }

                    // Sync yard_slots, containers & manifest_items status atomically
                    $slotState = ($decision === 'SPPB_HIJAU') ? 'SPPB_READY' : 'HOLD_MERAH';
                    $db->prepare("UPDATE `yard_slots` SET `slot_status` = :st WHERE `container_no` = :cn")
                       ->execute([':st' => $slotState, ':cn' => $containerNo]);

                    $db->prepare("UPDATE `containers`
                        SET `customs_status` = :st,
                            `yard_slot_code` = :ys,
                            `eseal_status` = IF(:st2 = 'SPPB_HIJAU', `eseal_status`, IF(`eseal_status`='TAMPERED','TAMPERED','LOCKED')),
                            `current_stage` = GREATEST(`current_stage`, 4)
                        WHERE `container_no` = :cn")
                       ->execute([
                           ':st'  => $decision,
                           ':st2' => $decision,
                           ':ys'  => ($newYard && $newYard !== '-' && $newYard !== 'GATE-OUT') ? $newYard : null,
                           ':cn'  => $containerNo
                       ]);

                    try {
                        $badgeColor = ($decision === 'SPPB_HIJAU') ? 'emerald' : (in_array($decision, ['JALUR_MERAH', 'REJECTED'], true) ? 'rose' : 'amber');
                        $db->prepare("UPDATE `manifest_items` SET `ceisa_status` = :cs, `status_badge` = :bd WHERE `container_no` = :cn")
                           ->execute([':cs' => $decision, ':bd' => $badgeColor, ':cn' => $containerNo]);
                    } catch (Exception $e) {}

                    logAuditDb($db, 'DJBC CEISA 4.0', $containerNo, ($decision === 'SPPB_HIJAU' ? 'INFO' : 'HIGH'), 'CEISA_INBOUND_DECISION', "Keputusan Pabean Inbound BC 2.3 untuk $containerNo: $decision | Lot: [$newYard] (E-Seal tetap LOCKED sampai otorisasi pelepasan dijalankan).");
                }

                // Recalculate ERP Billing (adds +Rp 750.000 quarantine surcharge if JALUR_MERAH/HOLD/Blok B!) & log CEISA -> ERP -> WMS
                recalculateErpBilling($db, $containerNo);
                logInterSystemEvent($db, 'CEISA', 'ERP', 'CEISA_TO_ERP_CUSTOMS_DECISION', $containerNo, "CEISA 4.0 mengirim keputusan [$decision] ($flowType) untuk $containerNo ke ERP.", ['container_no' => $containerNo, 'flow_type' => $flowType, 'decision' => $decision]);
                logInterSystemEvent($db, 'ERP', 'WMS', 'ERP_TO_WMS_STATUS_SYNC', $containerNo, "ERP memperbarui status pabean [$decision] & billing ke WMS untuk $containerNo.", ['container_no' => $containerNo, 'decision' => $decision]);

                echo json_encode(['success' => true, 'decision' => $decision, 'data' => getInitialData($db)]);
                break;

            case 'toggle_eseal_lock':
            case 'release_inbound_eseal':
                $input = readValidatedJsonInput($db);
                $containerNo = $input['container_no'] ?? '';
                $newState    = strtoupper(trim($input['eseal_status'] ?? 'UNLOCKED'));
                $flowType    = strtoupper(trim($input['flow_type'] ?? 'INBOUND'));
                $officer     = trim($input['authorized_by'] ?? 'CUSTOMS & SECURITY OFFICER');

                if ($flowType === 'INBOUND') {
                    $stmt = $db->prepare("SELECT * FROM `inbound_manifest` WHERE `container_no` = :cn");
                    $stmt->execute([':cn' => $containerNo]);
                    $inb = $stmt->fetch();
                    if (!$inb) {
                        echo json_encode(['success' => false, 'error' => 'CONTAINER_NOT_FOUND', 'message' => "Kontainer [$containerNo] tidak ditemukan di database!"]);
                        exit;
                    }
                    if ($newState === 'UNLOCKED') {
                        if ($inb['rfid_status'] !== 'MATCHED') {
                            logAuditDb($db, 'IOT E-SEAL CONTROLLER', $containerNo, 'HIGH', 'ESEAL_UNLOCK_REJECTED_SCANNER', "Percobaan buka E-Seal $containerNo ditolak: Status Scanner belum MATCHED ({$inb['rfid_status']}).");
                            echo json_encode([
                                'success' => false,
                                'error'   => 'SCANNER_NOT_MATCHED',
                                'message' => 'PELANGGARAN ATURAN BISNIS: Pelepasan E-Seal ditolak! Status Gate-In Scanner kontainer ini belum MATCHED.'
                            ]);
                            exit;
                        }
                        if ($inb['ceisa_status'] !== 'SPPB_HIJAU') {
                            logAuditDb($db, 'IOT E-SEAL CONTROLLER', $containerNo, 'HIGH', 'ESEAL_UNLOCK_REJECTED_CUSTOMS', "Percobaan buka E-Seal $containerNo tanpa SPPB_HIJAU ditolak! Status CEISA saat ini: {$inb['ceisa_status']}.");
                            echo json_encode([
                                'success' => false,
                                'error'   => 'CLEARANCE_NOT_APPROVED',
                                'message' => "PELANGGARAN ATURAN BISNIS: E-Seal hanya boleh dibuka apabila keputusan Customs adalah SPPB_HIJAU! Status saat ini: [{$inb['ceisa_status']}]."
                            ]);
                            exit;
                        }
                        if ($inb['eseal_status'] === 'TAMPERED' || $inb['eseal_status'] === 'BREACHED') {
                            logAuditDb($db, 'IOT E-SEAL CONTROLLER', $containerNo, 'CRITICAL', 'ESEAL_UNLOCK_REJECTED_TAMPER', "Percobaan buka E-Seal $containerNo ditolak karena segel dalam kondisi TAMPERED/RUSAK!");
                            echo json_encode([
                                'success' => false,
                                'error'   => 'SEAL_TAMPERED',
                                'message' => 'PELANGGARAN KEAMANAN: E-Seal dalam kondisi TAMPERED / RUSAK! Pulihkan & verifikasi insiden keamanan terlebih dahulu.'
                            ]);
                            exit;
                        }
                        $bn = 'SPPB Hijau & E-Seal Resmi Dibuka (UNLOCKED — Siap Gate-Out ke Customer)';
                        $db->prepare("UPDATE `inbound_manifest` SET `eseal_status` = 'UNLOCKED', `bottleneck_note` = :bn, `current_stage` = GREATEST(`current_stage`, 4) WHERE `container_no` = :cn")
                           ->execute([':bn' => $bn, ':cn' => $containerNo]);
                        try {
                            $db->prepare("UPDATE `fleet_armada` SET `lock_status` = 'UNLOCKED', `sensor_cable` = 'NORMAL', `status_color` = 'emerald' WHERE `eseal_sscc` = :es OR `plate` = :pl")
                               ->execute([':es' => $inb['eseal_id'], ':pl' => $inb['tms_truck_plate']]);
                        } catch (Exception $e) {}
                        logAuditDb($db, $officer, $containerNo, 'INFO', 'ESEAL_RELEASE_AUTHORIZED', "TAHAP 4B (Pelepasan E-Seal): Otorisasi pelepasan E-Seal [{$inb['eseal_id']}] pada kontainer $containerNo disetujui (CEISA: SPPB_HIJAU). Status segel: UNLOCKED.");
                    } elseif ($newState === 'TAMPERED' || $newState === 'BREACHED') {
                        $bn = 'CRITICAL: Sabotase / Tamper E-Seal Terdeteksi — Gate-Out Diblokir!';
                        $db->prepare("UPDATE `inbound_manifest` SET `eseal_status` = 'TAMPERED', `bottleneck_note` = :bn WHERE `container_no` = :cn")
                           ->execute([':bn' => $bn, ':cn' => $containerNo]);
                        try {
                            $db->prepare("UPDATE `fleet_armada` SET `lock_status` = 'BREACHED', `sensor_cable` = 'CUT / OPEN', `status_color` = 'rose' WHERE `eseal_sscc` = :es OR `plate` = :pl")
                               ->execute([':es' => $inb['eseal_id'], ':pl' => $inb['tms_truck_plate']]);
                        } catch (Exception $e) {}
                        logAuditDb($db, 'IOT TAMPER SENSOR', $containerNo, 'CRITICAL', 'ESEAL_TAMPER_DETECTED', "ALERT KEAMANAN: Kabel pengunci E-Seal [{$inb['eseal_id']}] pada kontainer $containerNo terdeteksi dipotong/rusak (TAMPERED)! Gate-Out otomatis diblokir.");
                    } else {
                        // LOCKED (e.g. restored/relocked)
                        $bn = 'E-Seal Terkunci Aman (LOCKED)';
                        $db->prepare("UPDATE `inbound_manifest` SET `eseal_status` = 'LOCKED', `bottleneck_note` = :bn WHERE `container_no` = :cn")
                           ->execute([':bn' => $bn, ':cn' => $containerNo]);
                        try {
                            $db->prepare("UPDATE `fleet_armada` SET `lock_status` = 'LOCKED', `sensor_cable` = 'NORMAL', `status_color` = 'emerald' WHERE `eseal_sscc` = :es OR `plate` = :pl")
                               ->execute([':es' => $inb['eseal_id'], ':pl' => $inb['tms_truck_plate']]);
                        } catch (Exception $e) {}
                        logAuditDb($db, $officer, $containerNo, 'INFO', 'ESEAL_STATUS_LOCKED', "Status E-Seal [{$inb['eseal_id']}] pada kontainer $containerNo dikunci kembali (LOCKED).");
                    }
                } else {
                    $db->prepare("UPDATE `outbound_exports` SET `eseal_status` = :es WHERE `container_no` = :cn")
                       ->execute([':es' => $newState, ':cn' => $containerNo]);
                    logAuditDb($db, 'IOT E-SEAL CONTROLLER', $containerNo, ($newState === 'BREACHED' ? 'CRITICAL' : 'INFO'), 'OUTBOUND_ESEAL_' . $newState, "Status E-Seal Ekspor $containerNo: $newState");
                }

                // Sync E-Seal status to master containers table & emit WCS E-Seal Actuator command
                $normSealOut = normalizeContainerEsealStatus($newState, $flowType);
                $db->prepare("UPDATE `containers` SET `eseal_status` = :es WHERE `container_no` = :cn")
                   ->execute([':es' => $normSealOut, ':cn' => $containerNo]);
                emitWcsMheCommand($db, $containerNo, 'ESEAL_ACTUATOR', 'ESL-GW-01', ($normSealOut === 'UNLOCKED' ? 'UNLOCK_SEAL' : ($normSealOut === 'TAMPERED' ? 'TAMPER_ALARM' : 'LOCK_SEAL')), null, null, 'MQTT-TLS', 'CEISA', [
                    'flow_type'     => $flowType,
                    'eseal_status'  => $normSealOut,
                    'authorized_by' => $officer
                ]);

                echo json_encode(['success' => true, 'container_no' => $containerNo, 'eseal_status' => $newState, 'payload_security' => $GLOBALS['PLB_PAYLOAD_SECURITY'] ?? null, 'data' => getInitialData($db)]);
                break;

            // =================================================================
            // 5B. WMS MANUAL SLOT ASSIGNMENT / RELOCATION (PRECISION LOT + GRAVITY)
            // =================================================================
            case 'assign_wms_slot':
                $input = readValidatedJsonInput($db);
                $containerNo = strtoupper(trim((string)($input['container_no'] ?? '')));
                $targetSlot  = strtoupper(trim((string)($input['slot_code'] ?? $input['target_slot'] ?? '')));
                $flowType    = strtoupper(trim((string)($input['flow_type'] ?? '')));

                if (!$containerNo || !$targetSlot) {
                    echo json_encode(['success' => false, 'error' => 'MISSING_PARAMS', 'message' => 'Wajib mengisi container_no dan slot_code!']);
                    exit;
                }

                // Resolve container record
                $cStmt = $db->prepare("SELECT * FROM `containers` WHERE `container_no` = :cn LIMIT 1");
                $cStmt->execute([':cn' => $containerNo]);
                $cRow = $cStmt->fetch();

                if (!$flowType && $cRow) {
                    $flowType = $cRow['flow_type'];
                }
                if (!$flowType) {
                    $chkOut = $db->prepare("SELECT `container_no` FROM `outbound_exports` WHERE `container_no` = :cn LIMIT 1");
                    $chkOut->execute([':cn' => $containerNo]);
                    $flowType = $chkOut->fetchColumn() ? 'OUTBOUND' : 'INBOUND';
                }

                $sizeTeu = $cRow ? ($cRow['size_teu'] ?? '40FT') : '40FT';
                $mustHold = $cRow && in_array(strtoupper((string)$cRow['customs_status']), ['JALUR_MERAH', 'HOLD', 'HOLD_MERAH', 'REJECTED'], true);

                // Support auto-assign when targetSlot === 'AUTO'
                if ($targetSlot === 'AUTO') {
                    $targetBlk = $mustHold ? 'B' : (($flowType === 'OUTBOUND') ? 'C' : 'A');
                    $autoSlot = findNextValidWmsSlot($db, $targetBlk, $containerNo, $sizeTeu);
                    if (!$autoSlot) {
                        echo json_encode(['success' => false, 'error' => 'YARD_FULL', 'message' => "Seluruh slot pada Blok $targetBlk sedang penuh!"]);
                        exit;
                    }
                    $targetSlot = $autoSlot;
                } else {
                    $val = validateWmsSlotPlacement($db, $targetSlot, $containerNo, $sizeTeu, $mustHold);
                    if (!$val['ok']) {
                        echo json_encode(['success' => false, 'error' => $val['error'], 'message' => $val['message']]);
                        exit;
                    }
                }

                $slotState = $mustHold
                    ? 'HOLD_MERAH'
                    : (($flowType === 'OUTBOUND')
                        ? 'EXPORT_READY'
                        : (($cRow && strtoupper((string)$cRow['customs_status']) === 'SPPB_HIJAU') ? 'SPPB_READY' : 'INBOUND'));

                occupyWmsSlot($db, $targetSlot, $containerNo, $flowType, $slotState);

                if ($flowType === 'OUTBOUND') {
                    $db->prepare("UPDATE `outbound_exports` SET `yard_slot` = :ys, `current_stage` = GREATEST(`current_stage`, 2) WHERE `container_no` = :cn")
                       ->execute([':ys' => $targetSlot, ':cn' => $containerNo]);
                    releaseTmsTruck($db, $containerNo, 'EXTERNAL_TMS', 'POOL_TMS_GATE');
                } else {
                    $db->prepare("UPDATE `inbound_manifest` SET `yard_slot` = :ys, `current_stage` = GREATEST(`current_stage`, 3), `rfid_status` = IF(`rfid_status`='PENDING','MATCHED',`rfid_status`), `bottleneck_note` = :bn WHERE `container_no` = :cn")
                       ->execute([':ys' => $targetSlot, ':bn' => "Ditempatkan Manual di Lot WMS [$targetSlot]", ':cn' => $containerNo]);
                    releaseTmsTruck($db, $containerNo, 'INTERNAL_YARD', 'POOL_YARD_' . substr($targetSlot, 0, 1));
                }

                $db->prepare("UPDATE `containers` SET `yard_slot_code` = :ys, `location_state` = 'IN_YARD', `current_stage` = GREATEST(`current_stage`, :stg) WHERE `container_no` = :cn")
                   ->execute([':ys' => $targetSlot, ':stg' => ($flowType === 'OUTBOUND' ? 2 : 3), ':cn' => $containerNo]);

                recalculateErpBilling($db, $containerNo);
                logInterSystemEvent($db, 'WMS', 'ERP', 'WMS_TO_ERP_SLOT_UPDATED', $containerNo, "WMS menempatkan $containerNo pada Lot [$targetSlot] ($slotState) & memperbarui komponen sewa di ERP.", ['container_no' => $containerNo, 'slot_code' => $targetSlot, 'slot_status' => $slotState]);
                logAuditDb($db, 'WMS YARD OPERATOR', $containerNo, 'INFO', 'WMS_SLOT_ASSIGNED', "Alokasi Lot Presisi WMS: Kontainer $containerNo ($flowType / $sizeTeu) ditempatkan pada Lot [$targetSlot] (Status: $slotState).");

                echo json_encode([
                    'success'          => true,
                    'container_no'     => $containerNo,
                    'slot_code'        => $targetSlot,
                    'slot_status'      => $slotState,
                    'payload_security' => $GLOBALS['PLB_PAYLOAD_SECURITY'] ?? null,
                    'data'             => getInitialData($db)
                ]);
                break;

            // =================================================================
            // 5C. TMS FLEET MANAGEMENT (LIST, CREATE, UPDATE STATUS)
            // =================================================================
            case 'list_trucks':
                $trucks = $db->query("SELECT * FROM `tms_trucks` ORDER BY `truck_category` ASC, `truck_id` ASC")->fetchAll();
                $orders = $db->query("SELECT * FROM `truck_dispatch_orders` ORDER BY `id` DESC LIMIT 40")->fetchAll();
                echo json_encode(['success' => true, 'tmsTrucks' => $trucks, 'dispatchOrders' => $orders]);
                break;

            case 'create_truck':
                $input = readValidatedJsonInput($db);
                $plateNo   = strtoupper(trim((string)($input['plate_no'] ?? '')));
                $driver    = trim((string)($input['driver_name'] ?? ''));
                $category  = strtoupper(trim((string)($input['truck_category'] ?? 'EXTERNAL_TMS')));
                $category  = ($category === 'INTERNAL_YARD') ? 'INTERNAL_YARD' : 'EXTERNAL_TMS';
                $company   = trim((string)($input['company_name'] ?? '')) ?: (($category === 'INTERNAL_YARD') ? 'PT PLB Terminal Fleet' : 'PT Mitra Logistik TMS');
                $maxTeu    = 2; // Standard 40FT chassis

                if (!$plateNo || !$driver) {
                    echo json_encode(['success' => false, 'error' => 'MISSING_FIELDS', 'message' => 'Plat nomor dan nama pengemudi wajib diisi!']);
                    exit;
                }

                $prefix = ($category === 'INTERNAL_YARD') ? 'TRK-INT-' : 'TRK-EXT-';
                $cnt = (int)$db->query("SELECT COUNT(*) FROM `tms_trucks` WHERE `truck_category` = " . $db->quote($category))->fetchColumn();
                $truckId = strtoupper(trim((string)($input['truck_id'] ?? ''))) ?: ($prefix . str_pad((string)($cnt + 1), 2, '0', STR_PAD_LEFT));
                // Ensure unique truck_id
                while ((int)$db->query("SELECT COUNT(*) FROM `tms_trucks` WHERE `truck_id` = " . $db->quote($truckId))->fetchColumn() > 0) {
                    $cnt++;
                    $truckId = $prefix . str_pad((string)($cnt + 1), 2, '0', STR_PAD_LEFT);
                }

                $dupPlate = $db->prepare("SELECT `truck_id` FROM `tms_trucks` WHERE `plate_no` = :pl LIMIT 1");
                $dupPlate->execute([':pl' => $plateNo]);
                if ($dupPlate->fetchColumn()) {
                    echo json_encode(['success' => false, 'error' => 'DUPLICATE_PLATE', 'message' => "Plat nomor [$plateNo] sudah terdaftar di database armada TMS!"]);
                    exit;
                }

                $zone = ($category === 'INTERNAL_YARD') ? 'POOL_DERMAGA' : 'POOL_TMS_GATE';
                $db->prepare("INSERT INTO `tms_trucks` (`truck_id`, `plate_no`, `driver_name`, `truck_category`, `company_name`, `max_teu`, `status`, `current_zone`)
                    VALUES (:id, :pl, :drv, :cat, :comp, :teu, 'AVAILABLE', :zn)")
                   ->execute([
                       ':id'   => $truckId,
                       ':pl'   => $plateNo,
                       ':drv'  => $driver,
                       ':cat'  => $category,
                       ':comp' => $company,
                       ':teu'  => $maxTeu,
                       ':zn'   => $zone
                   ]);

                logAuditDb($db, 'TMS FLEET ADMIN', $truckId, 'INFO', 'TMS_TRUCK_CREATED', "Armada baru [$truckId] ($plateNo / $driver, Kategori: $category) didaftarkan ke database TMS dengan status AVAILABLE.");

                echo json_encode([
                    'success'          => true,
                    'truck_id'         => $truckId,
                    'payload_security' => $GLOBALS['PLB_PAYLOAD_SECURITY'] ?? null,
                    'data'             => getInitialData($db)
                ]);
                break;

            case 'update_truck_status':
                $input = readValidatedJsonInput($db);
                $truckId = strtoupper(trim((string)($input['truck_id'] ?? '')));
                $newSt   = strtoupper(trim((string)($input['status'] ?? 'AVAILABLE')));
                if (!in_array($newSt, ['AVAILABLE', 'MAINTENANCE'], true)) {
                    echo json_encode(['success' => false, 'error' => 'INVALID_STATUS', 'message' => 'Status manual hanya boleh AVAILABLE atau MAINTENANCE!']);
                    exit;
                }
                $st = $db->prepare("SELECT * FROM `tms_trucks` WHERE `truck_id` = :id LIMIT 1");
                $st->execute([':id' => $truckId]);
                $trk = $st->fetch();
                if (!$trk) {
                    echo json_encode(['success' => false, 'error' => 'TRUCK_NOT_FOUND', 'message' => "Armada [$truckId] tidak ditemukan!"]);
                    exit;
                }
                if ($newSt === 'MAINTENANCE' && in_array($trk['status'], ['ASSIGNED', 'ON_TRIP'], true) && empty($input['force'])) {
                    echo json_encode(['success' => false, 'error' => 'TRUCK_BUSY', 'message' => "Armada [$truckId] sedang bertugas membawa [{$trk['assigned_container_no']}]! Selesaikan tugas terlebih dahulu."]);
                    exit;
                }
                $zone = ($newSt === 'MAINTENANCE') ? 'WORKSHOP_MAINTENANCE' : (($trk['truck_category'] === 'INTERNAL_YARD') ? 'POOL_DERMAGA' : 'POOL_TMS_GATE');
                $db->prepare("UPDATE `tms_trucks` SET `status` = :st, `assigned_container_no` = NULL, `assigned_flow` = NULL, `target_lot_code` = NULL, `current_zone` = :zn WHERE `truck_id` = :id")
                   ->execute([':st' => $newSt, ':zn' => $zone, ':id' => $truckId]);
                logAuditDb($db, 'TMS FLEET ADMIN', $truckId, 'INFO', 'TMS_TRUCK_STATUS_' . $newSt, "Status armada [$truckId] ({$trk['plate_no']}) diubah menjadi [$newSt].");
                echo json_encode(['success' => true, 'truck_id' => $truckId, 'status' => $newSt, 'payload_security' => $GLOBALS['PLB_PAYLOAD_SECURITY'] ?? null, 'data' => getInitialData($db)]);
                break;

            // =================================================================
            // 6. RESET SINGLE INBOUND CONTAINER SIMULATION (WITHOUT WIPING DB)
            // =================================================================
            case 'reset_inbound_container':
                $input = readValidatedJsonInput($db);
                $containerNo = trim($input['container_no'] ?? '');
                if (!$containerNo) {
                    echo json_encode(['success' => false, 'message' => 'Missing container_no']);
                    exit;
                }
                $stmt = $db->prepare("SELECT * FROM `inbound_manifest` WHERE `container_no` = :cn");
                $stmt->execute([':cn' => $containerNo]);
                $inb = $stmt->fetch();
                if (!$inb) {
                    echo json_encode(['success' => false, 'message' => "Kontainer $containerNo tidak ditemukan."]);
                    exit;
                }

                // Free yard slot & cancel prior dispatch orders for this reset container
                freeWmsSlotForContainer($db, $containerNo);
                releaseTmsTruck($db, $containerNo, null, null);
                $db->prepare("UPDATE `truck_dispatch_orders` SET `order_status` = 'CANCELLED' WHERE `container_no` = :cn")->execute([':cn' => $containerNo]);

                // Reset container simulation state to Stage 0
                $db->prepare("UPDATE `inbound_manifest` SET
                    `current_stage` = 0,
                    `rfid_status` = 'PENDING',
                    `ceisa_status` = 'PENDING',
                    `eseal_status` = 'LOCKED',
                    `yard_slot` = '-',
                    `internal_truck_id` = NULL,
                    `bottleneck_note` = 'Simulasi Kontainer Direset ke Tahap 0 (Siap Mulai Bongkar Kapal)'
                    WHERE `container_no` = :cn")
                   ->execute([':cn' => $containerNo]);

                $db->prepare("UPDATE `containers` SET
                    `current_stage` = 0,
                    `customs_status` = 'PENDING',
                    `eseal_status` = 'LOCKED',
                    `location_state` = 'ON_VESSEL',
                    `yard_slot_code` = NULL,
                    `internal_truck_id` = NULL
                    WHERE `container_no` = :cn")
                   ->execute([':cn' => $containerNo]);

                try {
                    $db->prepare("UPDATE `fleet_armada` SET `location` = 'Dermaga / Gate-In', `lock_status` = 'LOCKED', `sensor_cable` = 'NORMAL', `status_color` = 'emerald' WHERE `eseal_sscc` = :es OR `plate` = :pl")
                       ->execute([':es' => $inb['eseal_id'], ':pl' => $inb['tms_truck_plate']]);
                    $db->prepare("UPDATE `manifest_items` SET `ceisa_status` = 'PENDING', `status_badge` = 'blue' WHERE `container_no` = :cn")
                       ->execute([':cn' => $containerNo]);
                } catch (Exception $e) {}
                recalculateErpBilling($db, $containerNo);

                logAuditDb($db, 'SIMULATION CONTROLLER', $containerNo, 'INFO', 'INBOUND_CONTAINER_RESET', "Simulasi kontainer $containerNo direset ke Tahap 0 (Status E-Seal: LOCKED, Slot Yard dikosongkan).");
                echo json_encode([
                    'success'      => true,
                    'container_no' => $containerNo,
                    'message'      => "Simulasi kontainer $containerNo berhasil direset ke Tahap 0.",
                    'data'         => getInitialData($db)
                ]);
                break;

            case 'update_case':
                $input = json_decode(file_get_contents('php://input'), true);
                if (!$input || empty($input['containerNo'])) {
                    echo json_encode(['success' => false, 'message' => 'Invalid container data']);
                    exit;
                }
                $stmt = $db->prepare("UPDATE `cases` SET 
                    `customs_status` = :cs,
                    `customs_stage` = :cst,
                    `customs_stage_index` = :csi,
                    `gate_status` = :gs,
                    `yard_location` = :yl,
                    `rfid_status` = :rfid,
                    `eseal_status` = :eseal,
                    `documents` = :docs,
                    `timeline` = :tl,
                    `alerts` = :al
                    WHERE `container_no` = :cn
                ");
                $stmt->execute([
                    ':cs'    => $input['customsStatus'] ?? 'UNDER_REVIEW',
                    ':cst'   => $input['customsStage'] ?? 'UNDER_REVIEW',
                    ':csi'   => (int)($input['customsStageIndex'] ?? 0),
                    ':gs'    => $input['gateStatus'] ?? 'IN_YARD',
                    ':yl'    => $input['yardLocation'] ?? '-',
                    ':rfid'  => $input['rfidStatus'] ?? 'DETECTED',
                    ':eseal' => $input['esealStatus'] ?? 'SECURE',
                    ':docs'  => json_encode($input['documents'] ?? new stdClass()),
                    ':tl'    => json_encode($input['timeline'] ?? []),
                    ':al'    => json_encode($input['alerts'] ?? []),
                    ':cn'    => $input['containerNo']
                ]);
                echo json_encode(['success' => true, 'message' => 'Case updated in database']);
                break;

            case 'add_audit':
                $input = json_decode(file_get_contents('php://input'), true);
                if ($input) {
                    $stmt = $db->prepare("INSERT INTO `audit_trail` (`log_time`, `actor`, `container_no`, `severity`, `action`, `detail`) VALUES (:t, :act, :cn, :sev, :action, :det)");
                    $stmt->execute([
                        ':t'      => $input['time'] ?? date('H:i:s'),
                        ':act'    => $input['actor'] ?? 'SYSTEM',
                        ':cn'     => $input['container'] ?? null,
                        ':sev'    => $input['severity'] ?? 'INFO',
                        ':action' => $input['action'] ?? '',
                        ':det'    => $input['detail'] ?? ''
                    ]);
                    echo json_encode(['success' => true, 'id' => $db->lastInsertId()]);
                } else {
                    echo json_encode(['success' => false, 'message' => 'No input']);
                }
                break;

            case 'progress_workorder':
                $input = json_decode(file_get_contents('php://input'), true);
                $id = $input['id'] ?? '';
                $status = $input['status'] ?? 'DONE';
                if ($id) {
                    $stmt = $db->prepare("UPDATE `enterprise_workorders` SET `status` = :st WHERE `id` = :id");
                    $stmt->execute([':st' => $status, ':id' => $id]);
                    echo json_encode(['success' => true]);
                } else {
                    echo json_encode(['success' => false, 'message' => 'Missing ID']);
                }
                break;

            case 'approve_change':
                $input = json_decode(file_get_contents('php://input'), true);
                $id = $input['id'] ?? '';
                if ($id) {
                    $stmt = $db->prepare("UPDATE `enterprise_changes` SET `status` = 'APPROVED' WHERE `id` = :id");
                    $stmt->execute([':id' => $id]);
                    echo json_encode(['success' => true]);
                } else {
                    echo json_encode(['success' => false, 'message' => 'Missing ID']);
                }
                break;

            // =================================================================
            // 5D. ERP BILLING, PAYMENT, CEISA SUBMISSION & POLICY SETTINGS
            // =================================================================
            case 'pay_erp_invoice':
                $input = readValidatedJsonInput($db);
                $containerNo = strtoupper(trim((string)($input['container_no'] ?? '')));
                $invoiceNo   = strtoupper(trim((string)($input['invoice_no'] ?? '')));
                if (!$containerNo && !$invoiceNo) {
                    echo json_encode(['success' => false, 'error' => 'MISSING_PARAMS', 'message' => 'Wajib menyertakan container_no atau invoice_no!']);
                    exit;
                }
                if ($containerNo) {
                    recalculateErpBilling($db, $containerNo);
                    $st = $db->prepare("SELECT * FROM `erp_billing` WHERE `container_no` = :cn LIMIT 1");
                    $st->execute([':cn' => $containerNo]);
                } else {
                    $st = $db->prepare("SELECT * FROM `erp_billing` WHERE `invoice_no` = :inv LIMIT 1");
                    $st->execute([':inv' => $invoiceNo]);
                }
                $inv = $st->fetch();
                if (!$inv) {
                    echo json_encode(['success' => false, 'error' => 'INVOICE_NOT_FOUND', 'message' => 'Invoice ERP tidak ditemukan di database!']);
                    exit;
                }
                $db->prepare("UPDATE `erp_billing` SET `payment_status` = 'PAID', `paid_at` = NOW() WHERE `invoice_no` = :inv")
                   ->execute([':inv' => $inv['invoice_no']]);

                logInterSystemEvent(
                    $db,
                    'ERP',
                    'WMS',
                    'ERP_TO_WMS_PAYMENT_CLEARED',
                    $inv['container_no'],
                    "ERP mencatat pelunasan Invoice [{$inv['invoice_no']}] sebesar Rp " . number_format((int)$inv['total_idr'], 0, ',', '.') . " (PAID) & mengirim izin rilis finansial ke WMS.",
                    ['invoice_no' => $inv['invoice_no'], 'container_no' => $inv['container_no'], 'total_idr' => (int)$inv['total_idr'], 'payment_status' => 'PAID']
                );
                logAuditDb($db, 'ERP FINANCE & BILLING', $inv['container_no'], 'INFO', 'ERP_INVOICE_PAID', "Pelunasan Invoice ERP [{$inv['invoice_no']}] untuk kontainer {$inv['container_no']} sebesar Rp " . number_format((int)$inv['total_idr'], 0, ',', '.') . " (Pajak Ditangguhkan PLB: Rp " . number_format((int)$inv['deferred_tax_idr'], 0, ',', '.') . ").");

                echo json_encode([
                    'success'          => true,
                    'invoice_no'       => $inv['invoice_no'],
                    'container_no'     => $inv['container_no'],
                    'payment_status'   => 'PAID',
                    'payload_security' => $GLOBALS['PLB_PAYLOAD_SECURITY'] ?? null,
                    'data'             => getInitialData($db)
                ]);
                break;

            case 'erp_submit_to_ceisa':
                $input = readValidatedJsonInput($db);
                $containerNo = strtoupper(trim((string)($input['container_no'] ?? '')));
                if (!$containerNo) {
                    echo json_encode(['success' => false, 'error' => 'MISSING_CONTAINER', 'message' => 'container_no wajib diisi!']);
                    exit;
                }
                $invNo = recalculateErpBilling($db, $containerNo);
                $st = $db->prepare("SELECT * FROM `erp_billing` WHERE `container_no` = :cn LIMIT 1");
                $st->execute([':cn' => $containerNo]);
                $inv = $st->fetch();
                if (!$inv) {
                    echo json_encode(['success' => false, 'error' => 'INVOICE_NOT_FOUND', 'message' => "Order ERP untuk [$containerNo] tidak ditemukan!"]);
                    exit;
                }
                $db->prepare("UPDATE `erp_billing` SET `ceisa_submission_status` = IF(`ceisa_submission_status`='CLEARED_BY_CEISA','CLEARED_BY_CEISA','SUBMITTED_TO_CEISA'), `ceisa_submitted_at` = NOW() WHERE `container_no` = :cn")
                   ->execute([':cn' => $containerNo]);

                $subPayload = [
                    'source_system'    => 'ERP_PLB',
                    'target_system'    => 'CEISA_40_DJBC',
                    'invoice_no'       => $inv['invoice_no'],
                    'container_no'     => $containerNo,
                    'flow_type'        => $inv['flow_type'],
                    'company_name'     => $inv['company_name'],
                    'customs_pnbp_idr' => (int)$inv['customs_pnbp_idr'],
                    'deferred_tax_idr' => (int)$inv['deferred_tax_idr'],
                    'plb_tax_facility' => ($inv['flow_type'] === 'INBOUND') ? 'PENANGGUHAN_BM_PDRI_BC23' : 'EKSPOR_PEB_BC30',
                    'submitted_at'     => date('c')
                ];
                logInterSystemEvent($db, 'ERP', 'CEISA', 'ERP_TO_CEISA_DOCUMENT_SUBMITTED', $containerNo, "ERP resmi mengirimkan dokumen pabean & billing PNBP [{$inv['invoice_no']}] untuk $containerNo ke CEISA 4.0.", $subPayload);
                logAuditDb($db, 'ERP CEISA GATEWAY', $containerNo, 'INFO', 'ERP_TO_CEISA_SUBMITTED', "ERP mengirim dokumen kepabeanan {$inv['flow_type']} & PNBP (Rp " . number_format((int)$inv['customs_pnbp_idr'], 0, ',', '.') . ") untuk $containerNo ke Host-to-Host CEISA 4.0.");

                echo json_encode([
                    'success'          => true,
                    'container_no'     => $containerNo,
                    'invoice_no'       => $invNo,
                    'payload_security' => $GLOBALS['PLB_PAYLOAD_SECURITY'] ?? null,
                    'data'             => getInitialData($db)
                ]);
                break;

            case 'set_erp_settings':
                $input = readValidatedJsonInput($db);
                $reqPay = !empty($input['require_erp_payment']) ? '1' : '0';
                $db->prepare("INSERT INTO `system_settings` (`setting_key`, `setting_value`) VALUES ('require_erp_payment', :v) ON DUPLICATE KEY UPDATE `setting_value` = VALUES(`setting_value`)")
                   ->execute([':v' => $reqPay]);
                logAuditDb($db, 'ERP POLICY ADMIN', '-', 'INFO', 'ERP_PAYMENT_POLICY_' . ($reqPay === '1' ? 'STRICT' : 'FLEX'), 'Kebijakan wajib pelunasan ERP sebelum Tahap 5 diatur ke: ' . ($reqPay === '1' ? 'AKTIF (Blokir UNPAID)' : 'NONAKTIF (Indikator Saja).'));
                echo json_encode([
                    'success'             => true,
                    'require_erp_payment' => ($reqPay === '1'),
                    'data'                => getInitialData($db)
                ]);
                break;

            // =================================================================
            // FOCUSED INTER-SYSTEM JSON EXCHANGE #1: WMS -> TMS (DISPATCH & LOT)
            // =================================================================
            case 'exchange_wms_to_tms':
                $input = readValidatedJsonInput($db);
                $sec = $GLOBALS['PLB_PAYLOAD_SECURITY'] ?? [];
                $res = plbProcessWmsToTmsExchange($db, $input, $sec, false);
                http_response_code($res['http_status']);
                echo json_encode($res['body']);
                break;

            // =================================================================
            // FOCUSED INTER-SYSTEM JSON EXCHANGE #2: ERP -> CEISA 4.0 (+ 3-HOP CALLBACK)
            // =================================================================
            case 'exchange_erp_to_ceisa':
                $input = readValidatedJsonInput($db);
                $sec = $GLOBALS['PLB_PAYLOAD_SECURITY'] ?? [];
                $res = plbProcessErpToCeisaExchange($db, $input, $sec, false);
                http_response_code($res['http_status']);
                echo json_encode($res['body']);
                break;

            // =================================================================
            // RESILIENCE: NETWORK / BCP MODE, STORE-AND-FORWARD, DLQ & MANUAL OVERRIDE
            // =================================================================
            case 'set_network_sim_mode':
                $input = readValidatedJsonInput($db);
                $mode = strtoupper(trim((string)($input['mode'] ?? 'NORMAL')));
                if (!in_array($mode, ['NORMAL', 'SERVER_LAG', 'OFFLINE_BCP'], true)) {
                    http_response_code(422);
                    echo json_encode(['success' => false, 'message' => "Mode jaringan [$mode] tidak valid."]);
                    exit;
                }
                $db->prepare("INSERT INTO `system_settings` (`setting_key`, `setting_value`) VALUES ('network_sim_mode', :v) ON DUPLICATE KEY UPDATE `setting_value` = VALUES(`setting_value`)")
                   ->execute([':v' => $mode]);
                logAuditDb($db, 'GATEWAY RESILIENCE ADMIN', '-', $mode === 'NORMAL' ? 'INFO' : 'HIGH', 'NETWORK_SIM_MODE_CHANGED', "Mode Simulasi Jaringan & BCP diubah ke [$mode].");
                echo json_encode([
                    'success'          => true,
                    'network_sim_mode' => $mode,
                    'message'          => "Mode Jaringan & BCP diatur ke [$mode].",
                    'data'             => getInitialData($db)
                ]);
                break;

            case 'flush_bcp_buffer':
                $input = readValidatedJsonInput($db);
                $bufferedRows = $db->query("SELECT * FROM `integration_dlq` WHERE `status` = 'BUFFERED' ORDER BY `id` ASC")->fetchAll();
                $flushedCount = count($bufferedRows);
                $succeededCount = 0;
                $quarantinedCount = 0;
                $flushResults = [];

                foreach ($bufferedRows as $bRow) {
                    $rawEnv = json_decode((string)$bRow['payload_json'], true) ?: [];
                    $payload = (isset($rawEnv['payload']) && is_array($rawEnv['payload'])) ? $rawEnv['payload'] : $rawEnv;
                    $secReplay = [
                        'verified'      => true,
                        'replayed_from' => $bRow['dlq_code'],
                        'source_system' => $bRow['source_system'],
                        'target_system' => $bRow['target_system'],
                        'channel'       => $bRow['channel']
                    ];
                    if ($bRow['action_name'] === 'exchange_erp_to_ceisa' || $bRow['channel'] === 'ERP_TO_CEISA') {
                        $res = plbProcessErpToCeisaExchange($db, $payload, $secReplay, true);
                    } else {
                        $res = plbProcessWmsToTmsExchange($db, $payload, $secReplay, true);
                    }
                    $ok = ($res['http_status'] < 400);
                    if ($ok) {
                        $succeededCount++;
                        $db->prepare("UPDATE `integration_dlq` SET `status` = 'RESOLVED', `http_status` = :hs, `retry_count` = `retry_count` + 1, `resolution_note` = :rn, `resolved_at` = NOW() WHERE `id` = :id")
                           ->execute([':hs' => $res['http_status'], ':rn' => 'Berhasil di-flush via BCP Store-and-Forward Replay.', ':id' => $bRow['id']]);
                    } else {
                        $quarantinedCount++;
                        $errC = $res['body']['error'] ?? ('HTTP_' . $res['http_status']);
                        $errM = $res['body']['message'] ?? 'Gagal saat replay BCP.';
                        $db->prepare("UPDATE `integration_dlq` SET `status` = 'QUARANTINED', `http_status` = :hs, `error_code` = :ec, `error_message` = :em, `retry_count` = `retry_count` + 1 WHERE `id` = :id")
                           ->execute([':hs' => $res['http_status'], ':ec' => $errC, ':em' => $errM, ':id' => $bRow['id']]);
                    }
                    $flushResults[] = [
                        'dlq_code'    => $bRow['dlq_code'],
                        'channel'     => $bRow['channel'],
                        'container_no'=> $bRow['container_no'],
                        'http_status' => $res['http_status'],
                        'success'     => $ok,
                        'message'     => $res['body']['message'] ?? ''
                    ];
                }
                logAuditDb($db, 'BCP RECOVERY ENGINE', '-', 'INFO', 'BCP_BUFFER_FLUSHED', "BCP Flush memproses $flushedCount paket: $succeededCount SUKSES, $quarantinedCount dikarantina ke DLQ.");
                echo json_encode([
                    'success'           => true,
                    'flushed_count'     => $flushedCount,
                    'succeeded_count'   => $succeededCount,
                    'quarantined_count' => $quarantinedCount,
                    'results'           => $flushResults,
                    'message'           => $flushedCount === 0 ? 'Antrean BCP Buffer kosong (0 paket tertunda).' : "BCP Flush selesai: $succeededCount dari $flushedCount paket berhasil diproses ke sistem tujuan.",
                    'data'              => getInitialData($db)
                ]);
                break;

            case 'dlq_resolve':
                $input = readValidatedJsonInput($db);
                $id = (int)($input['id'] ?? 0);
                $dlqCode = trim((string)($input['dlq_code'] ?? ''));
                $rowStmt = $id > 0
                    ? $db->prepare("SELECT * FROM `integration_dlq` WHERE `id` = :id LIMIT 1")
                    : $db->prepare("SELECT * FROM `integration_dlq` WHERE `dlq_code` = :dc LIMIT 1");
                $rowStmt->execute($id > 0 ? [':id' => $id] : [':dc' => $dlqCode]);
                $dRow = $rowStmt->fetch();
                if (!$dRow) {
                    http_response_code(404);
                    echo json_encode(['success' => false, 'message' => 'Entri DLQ tidak ditemukan.']);
                    exit;
                }
                $note = trim((string)($input['resolution_note'] ?? 'Diselesaikan oleh Administrator Integrasi (DLQ Resolve & Replay).'));
                $forceMark = !empty($input['force_mark_resolved']) || ((int)$dRow['http_status'] === 403 && empty($input['patched_payload']));

                if ($forceMark) {
                    $db->prepare("UPDATE `integration_dlq` SET `status` = 'RESOLVED', `retry_count` = `retry_count` + 1, `resolution_note` = :rn, `resolved_at` = NOW() WHERE `id` = :id")
                       ->execute([':rn' => $note, ':id' => $dRow['id']]);
                    logAuditDb($db, 'DLQ RESOLVER', $dRow['container_no'], 'INFO', 'DLQ_RESOLVED_AUDITED', "Entri DLQ [{$dRow['dlq_code']}] ({$dRow['error_code']}) ditutup ber-audit: $note");
                    echo json_encode([
                        'success' => true,
                        'dlq_code'=> $dRow['dlq_code'],
                        'message' => "Entri DLQ [{$dRow['dlq_code']}] berhasil ditutup ber-audit.",
                        'data'    => getInitialData($db)
                    ]);
                    break;
                }

                $rawEnv = json_decode((string)$dRow['payload_json'], true) ?: [];
                $payload = (isset($rawEnv['payload']) && is_array($rawEnv['payload'])) ? $rawEnv['payload'] : $rawEnv;
                if (!empty($input['patched_payload']) && is_array($input['patched_payload'])) {
                    $payload = array_replace_recursive($payload, $input['patched_payload']);
                }
                // Auto-sanitize common known errors during operator-confirmed replay if requested
                if (!empty($input['auto_fix'])) {
                    if ($dRow['error_code'] === 'TRUCK_CATEGORY_MISMATCH') {
                        unset($payload['truck_id']);
                        if (isset($payload['tms_request'])) $payload['tms_request']['requested_truck_id'] = 'AUTO';
                    }
                    if ($dRow['error_code'] === 'CEISA_GATEWAY_TIMEOUT') {
                        $payload['decision_mode'] = 'AUTO_RISK';
                    }
                }
                $secReplay = [
                    'verified'      => true,
                    'replayed_from' => $dRow['dlq_code'],
                    'source_system' => $dRow['source_system'],
                    'target_system' => $dRow['target_system'],
                    'channel'       => $dRow['channel']
                ];
                if ($dRow['action_name'] === 'exchange_erp_to_ceisa' || $dRow['channel'] === 'ERP_TO_CEISA') {
                    $res = plbProcessErpToCeisaExchange($db, $payload, $secReplay, true);
                } else {
                    $res = plbProcessWmsToTmsExchange($db, $payload, $secReplay, true);
                }

                $ok = ($res['http_status'] < 400);
                if ($ok) {
                    $db->prepare("UPDATE `integration_dlq` SET `status` = 'RESOLVED', `http_status` = :hs, `retry_count` = `retry_count` + 1, `resolution_note` = :rn, `resolved_at` = NOW() WHERE `id` = :id")
                       ->execute([':hs' => $res['http_status'], ':rn' => $note, ':id' => $dRow['id']]);
                    logAuditDb($db, 'DLQ RESOLVER', $dRow['container_no'], 'INFO', 'DLQ_REPLAY_SUCCEEDED', "DLQ [{$dRow['dlq_code']}] berhasil di-replay ulang (HTTP {$res['http_status']}): $note");
                } else {
                    $errM = $res['body']['message'] ?? 'Masih gagal saat replay.';
                    $db->prepare("UPDATE `integration_dlq` SET `http_status` = :hs, `error_message` = :em, `retry_count` = `retry_count` + 1 WHERE `id` = :id")
                       ->execute([':hs' => $res['http_status'], ':em' => $errM, ':id' => $dRow['id']]);
                }
                http_response_code($res['http_status']);
                echo json_encode([
                    'success'  => $ok,
                    'dlq_code' => $dRow['dlq_code'],
                    'message'  => $res['body']['message'] ?? $note,
                    'data'     => getInitialData($db)
                ]);
                break;

            case 'dlq_discard':
                $input = readValidatedJsonInput($db);
                $id = (int)($input['id'] ?? 0);
                $dlqCode = trim((string)($input['dlq_code'] ?? ''));
                $reason = trim((string)($input['reason'] ?? 'Diabaikan/dibatalkan secara sadar oleh Operator Gateway.'));
                $rowStmt = $id > 0
                    ? $db->prepare("SELECT * FROM `integration_dlq` WHERE `id` = :id LIMIT 1")
                    : $db->prepare("SELECT * FROM `integration_dlq` WHERE `dlq_code` = :dc LIMIT 1");
                $rowStmt->execute($id > 0 ? [':id' => $id] : [':dc' => $dlqCode]);
                $dRow = $rowStmt->fetch();
                if (!$dRow) {
                    http_response_code(404);
                    echo json_encode(['success' => false, 'message' => 'Entri DLQ tidak ditemukan.']);
                    exit;
                }
                $db->prepare("UPDATE `integration_dlq` SET `status` = 'DISCARDED', `resolution_note` = :rn, `resolved_at` = NOW() WHERE `id` = :id")
                   ->execute([':rn' => $reason, ':id' => $dRow['id']]);
                logAuditDb($db, 'DLQ RESOLVER', $dRow['container_no'], 'MEDIUM', 'DLQ_EVENT_DISCARDED', "Entri DLQ [{$dRow['dlq_code']}] ditandai DISCARDED: $reason");
                echo json_encode([
                    'success'  => true,
                    'dlq_code' => $dRow['dlq_code'],
                    'message'  => "Entri DLQ [{$dRow['dlq_code']}] ditandai DISCARDED.",
                    'data'     => getInitialData($db)
                ]);
                break;

            case 'manual_override_with_audit':
                $input = readValidatedJsonInput($db);
                $containerNo = strtoupper(trim((string)($input['container_no'] ?? '')));
                $overrideType = strtoupper(trim((string)($input['override_type'] ?? 'SPPB_MANUAL')));
                $manualDocNo = trim((string)($input['manual_doc_no'] ?? ''));
                $operatorName = trim((string)($input['operator_name'] ?? 'Kepala Operasional PLB'));
                $reason = trim((string)($input['reason'] ?? ''));
                if (!$containerNo || !$manualDocNo || !$reason) {
                    http_response_code(422);
                    echo json_encode(['success' => false, 'error' => 'MISSING_OVERRIDE_FIELDS', 'message' => 'container_no, manual_doc_no, dan alasan wajib diisi untuk Mode Darurat Input Manual Ber-Audit!']);
                    exit;
                }
                $cSt = $db->prepare("SELECT * FROM `containers` WHERE `container_no` = :cn LIMIT 1");
                $cSt->execute([':cn' => $containerNo]);
                $cnt = $cSt->fetch();
                if (!$cnt) {
                    http_response_code(404);
                    echo json_encode(['success' => false, 'message' => "Kontainer [$containerNo] tidak ditemukan."]);
                    exit;
                }
                $flowType = strtoupper((string)($cnt['flow_type'] ?: 'INBOUND'));
                if ($overrideType === 'NPE_MANUAL' || $flowType === 'OUTBOUND') {
                    $db->prepare("UPDATE `outbound_exports` SET `current_stage` = GREATEST(`current_stage`, 3), `npe_status` = 'NPE_ISSUED', `npe_number` = :nn WHERE `container_no` = :cn")
                       ->execute([':nn' => $manualDocNo, ':cn' => $containerNo]);
                    $db->prepare("UPDATE `containers` SET `customs_status` = 'NPE_ISSUED', `current_stage` = GREATEST(`current_stage`, 3) WHERE `container_no` = :cn")
                       ->execute([':cn' => $containerNo]);
                    $db->prepare("UPDATE `yard_slots` SET `slot_status` = 'EXPORT_READY' WHERE `container_no` = :cn")->execute([':cn' => $containerNo]);
                } else {
                    $db->prepare("UPDATE `inbound_manifest` SET `current_stage` = GREATEST(`current_stage`, 4), `ceisa_status` = 'SPPB_HIJAU', `eseal_status` = 'UNLOCKED', `bottleneck_note` = :bn WHERE `container_no` = :cn")
                       ->execute([':bn' => "OVERRIDE DARURAT BER-AUDIT ($manualDocNo) oleh $operatorName", ':cn' => $containerNo]);
                    $db->prepare("UPDATE `containers` SET `customs_status` = 'SPPB_HIJAU', `eseal_status` = 'UNLOCKED', `current_stage` = GREATEST(`current_stage`, 4) WHERE `container_no` = :cn")
                       ->execute([':cn' => $containerNo]);
                    $db->prepare("UPDATE `yard_slots` SET `slot_status` = 'SPPB_READY' WHERE `container_no` = :cn")->execute([':cn' => $containerNo]);
                }
                recalculateErpBilling($db, $containerNo);
                $db->prepare("UPDATE `integration_dlq` SET `status` = 'RESOLVED', `resolution_note` = :rn, `resolved_at` = NOW() WHERE `container_no` = :cn AND `status` IN ('QUARANTINED','BUFFERED')")
                   ->execute([':rn' => "Ditutup oleh Manual BCP Override [$manualDocNo] oleh $operatorName: $reason", ':cn' => $containerNo]);
                $detail = "MODE DARURAT BCP ($overrideType): Operator [$operatorName] memasukkan dokumen resmi [$manualDocNo] untuk [$containerNo]. Alasan: $reason.";
                logInterSystemEvent($db, 'ERP', 'WMS', 'MANUAL_BCP_CUSTOMS_OVERRIDE', $containerNo, $detail, ['override_type' => $overrideType, 'manual_doc_no' => $manualDocNo, 'operator_name' => $operatorName, 'reason' => $reason], 200);
                logAuditDb($db, "BCP MANUAL OVERRIDE ($operatorName)", $containerNo, 'CRITICAL', 'MANUAL_BCP_OVERRIDE', $detail);
                echo json_encode([
                    'success'       => true,
                    'container_no'  => $containerNo,
                    'override_type' => $overrideType,
                    'manual_doc_no' => $manualDocNo,
                    'message'       => "Override Darurat [$overrideType / $manualDocNo] untuk [$containerNo] berhasil diterapkan & tercatat dengan hash SHA-256 di Audit Trail.",
                    'data'          => getInitialData($db)
                ]);
                break;

            // =================================================================
            // YARD STOCK OPNAME FREEZE & DIGITAL PARITY AUDIT
            // =================================================================
            case 'toggle_yard_opname':
                $input = readValidatedJsonInput($db);
                $curr = getSystemSetting($db, 'yard_opname_freeze', '0') === '1';
                $next = isset($input['freeze']) ? !empty($input['freeze']) : !$curr;
                $val = $next ? '1' : '0';
                $db->prepare("INSERT INTO `system_settings` (`setting_key`, `setting_value`) VALUES ('yard_opname_freeze', :v) ON DUPLICATE KEY UPDATE `setting_value` = VALUES(`setting_value`)")
                   ->execute([':v' => $val]);
                logAuditDb($db, 'WMS STOCK OPNAME SUPERVISOR', '-', $next ? 'HIGH' : 'INFO', $next ? 'YARD_OPNAME_FREEZE_ON' : 'YARD_OPNAME_FREEZE_OFF', $next ? 'Yard Stock Opname Freeze DIAKTIFKAN (HTTP 423 untuk Gate/Inbound/Outbound hingga audit selesai).' : 'Yard Stock Opname Freeze DILEPAS — operasional normal dibuka kembali.');
                echo json_encode([
                    'success'            => true,
                    'yard_opname_freeze' => $next,
                    'message'            => $next ? 'Freeze In/Out Stock Opname DIAKTIFKAN (Operasi Gate/Yard baru diblokir HTTP 423).' : 'Freeze Stock Opname DILEPAS — Yard kembali beroperasi normal.',
                    'data'               => getInitialData($db)
                ]);
                break;

            case 'run_yard_opname_audit':
                $input = readValidatedJsonInput($db);
                $mode = strtoupper(trim((string)($input['mode'] ?? 'FULL')));
                if (!in_array($mode, ['SAMPLING', 'FULL'], true)) $mode = 'FULL';
                $slotsOcc = $db->query("SELECT `slot_code`, `block_name`, `container_no`, `flow_type`, `slot_status` FROM `yard_slots` WHERE `container_no` IS NOT NULL AND `slot_status` <> 'EMPTY' ORDER BY `block_name` ASC, `bay_no` ASC")->fetchAll();
                if ($mode === 'SAMPLING' && count($slotsOcc) > 1) {
                    $sampleSize = max(1, (int)ceil(count($slotsOcc) * 0.5));
                    $slotsOcc = array_slice($slotsOcc, 0, $sampleSize);
                }
                $cRows = $db->query("SELECT `container_no`, `location_state`, `yard_slot_code`, `eseal_status` FROM `containers`")->fetchAll();
                $cMap = [];
                foreach ($cRows as $cr) { $cMap[$cr['container_no']] = $cr; }
                $mismatches = [];
                $matched = 0;
                $slotByCn = [];
                foreach ($slotsOcc as $s) {
                    $cn = $s['container_no'];
                    if (isset($slotByCn[$cn])) {
                        $mismatches[] = ['slot_code' => $s['slot_code'], 'container_no' => $cn, 'issue' => 'DUPLICATE_SLOT_ASSIGNMENT'];
                    } elseif (!isset($cMap[$cn])) {
                        $mismatches[] = ['slot_code' => $s['slot_code'], 'container_no' => $cn, 'issue' => 'ORPHAN_YARD_SLOT'];
                    } elseif (($cMap[$cn]['yard_slot_code'] ?? '') !== $s['slot_code']) {
                        $mismatches[] = ['slot_code' => $s['slot_code'], 'container_no' => $cn, 'issue' => 'SLOT_COORD_DRIFT'];
                    } else {
                        $matched++;
                    }
                    $slotByCn[$cn] = $s['slot_code'];
                }
                $totalAudited = count($slotsOcc);
                $parityPct = $totalAudited > 0 ? round(($matched / $totalAudited) * 100, 1) : 100.0;
                $certHash = '0x' . substr(hash('sha256', date('c') . '|' . $mode . '|' . $totalAudited . '|' . $matched . '|' . count($mismatches)), 0, 16);
                logAuditDb($db, 'WMS STOCK OPNAME AUDITOR', '-', count($mismatches) > 0 ? 'HIGH' : 'INFO', 'YARD_STOCK_OPNAME_VERIFIED', "Audit Stock Opname ($mode) selesai: $matched/$totalAudited lot cocok (Paritas {$parityPct}%, Hash: $certHash).");
                echo json_encode([
                    'success'         => true,
                    'mode'            => $mode,
                    'audited_lots'    => $totalAudited,
                    'matched_count'   => $matched,
                    'mismatch_count'  => count($mismatches),
                    'mismatches'      => $mismatches,
                    'parity_pct'      => $parityPct,
                    'opname_cert_hash'=> $certHash,
                    'message'         => count($mismatches) === 0
                        ? "Stock Opname ($mode) TERVERIFIKASI: $matched/$totalAudited lot cocok 100% (Paritas 1:1 Digital Twin, Cert $certHash)."
                        : "Stock Opname ($mode) menemukan " . count($mismatches) . " anomali paritas (Cert $certHash).",
                    'data'            => getInitialData($db)
                ]);
                break;

            case 'sail_vessel':
                $input = readValidatedJsonInput($db);
                $loadedRows = $db->query("SELECT `slot_code`, `container_no` FROM `vessel_slots` WHERE `container_no` IS NOT NULL AND `slot_status` <> 'EMPTY'")->fetchAll();
                $loadedCount = count($loadedRows);
                $loadedCodes = array_map(fn($r) => "{$r['container_no']} ({$r['slot_code']})", $loadedRows);

                $hasTargetCap = isset($input['target_capacity']) && is_numeric($input['target_capacity']);
                $targetCap = $hasTargetCap ? max(1, min(8, (int)$input['target_capacity'])) : 0;
                $forcePartial = !empty($input['force_partial']);

                if ($targetCap > 0 && !$forcePartial && $loadedCount < $targetCap) {
                    $remaining = $targetCap - $loadedCount;
                    http_response_code(409);
                    echo json_encode([
                        'success'        => false,
                        'error'          => 'VESSEL_NOT_FULL',
                        'loaded_count'   => $loadedCount,
                        'target_capacity'=> $targetCap,
                        'remaining'      => $remaining,
                        'message'        => "Kapal belum penuh (terisi {$loadedCount}/{$targetCap} slot manifest). Muat {$remaining} kontainer lagi dari Yard Blok C terlebih dahulu, atau gunakan Override Parsial di tab Fasilitas."
                    ]);
                    exit;
                }

                $db->exec("UPDATE `vessel_slots` SET `container_no` = NULL, `slot_status` = 'EMPTY', `loaded_at` = NULL");
                $db->exec("UPDATE `outbound_exports` SET `yard_slot` = 'DEPARTED' WHERE `current_stage` >= 5 AND `yard_slot` LIKE 'KAPAL%'");

                $detail = $loadedCount > 0
                    ? "Kapal MV Meratus Nusantara resmi berlayar meninggalkan Dermaga 01 membawa $loadedCount kontainer ekspor: " . implode(', ', $loadedCodes) . ". Seluruh 8 slot dek kapal kini kosong untuk pelayaran berikutnya."
                    : "Kapal MV Meratus Nusantara berlayar dari Dermaga 01 (0 kontainer ekspor dimuat).";
                logAuditDb($db, 'HARBOR MASTER & STS-02', '-', 'INFO', 'VESSEL_DEPARTED_BERTH01', $detail);

                echo json_encode([
                    'success'          => true,
                    'departed_count'   => $loadedCount,
                    'message'          => $detail,
                    'payload_security' => $GLOBALS['PLB_PAYLOAD_SECURITY'] ?? null,
                    'data'             => getInitialData($db)
                ]);
                break;

            case 'ai_agent_save_settings':
                echo json_encode(plbAiHandleSaveSettings($db, readValidatedJsonInput($db)));
                break;

            case 'ai_agent_test_connection':
                echo json_encode(plbAiHandleTestConnection($db, readValidatedJsonInput($db)));
                break;

            case 'ai_agent_run':
                echo json_encode(plbAiHandleRun($db, readValidatedJsonInput($db)));
                break;

            case 'ai_agent_approve_hitl':
                echo json_encode(plbAiHandleApproveHitl($db, readValidatedJsonInput($db)));
                break;

            case 'ai_agent_reject_hitl':
                echo json_encode(plbAiHandleRejectHitl($db, readValidatedJsonInput($db)));
                break;

            case 'ai_agent_simulate_whatif':
                echo json_encode(plbAiHandleSimulateWhatIf($db, readValidatedJsonInput($db)));
                break;

            case 'ai_agent_execute_scenario':
                echo json_encode(plbAiHandleExecuteScenario($db, readValidatedJsonInput($db)));
                break;

            case 'wcs_dispatch_test':
                $input = readValidatedJsonInput($db);
                if (getSystemSetting($db, 'yard_opname_freeze', '0') === '1') {
                    http_response_code(423);
                    echo json_encode([
                        'success' => false,
                        'error'   => 'YARD_OPNAME_FROZEN',
                        'message' => 'WCS INTERLOCK (HTTP 423): Perintah MHE ditolak sementara karena Yard Stock Opname Freeze sedang aktif!'
                    ]);
                    exit;
                }
                $cn   = strtoupper(trim((string)($input['container_no'] ?? 'WCS-TEST-01')));
                $mt   = strtoupper(trim((string)($input['mhe_type'] ?? 'RTG_CRANE')));
                $mu   = strtoupper(trim((string)($input['mhe_unit_id'] ?? 'RTG-01')));
                $ct   = strtoupper(trim((string)($input['command_type'] ?? 'GANTRY_DIAGNOSTIC')));
                $sc   = !empty($input['slot_code']) ? strtoupper(trim((string)$input['slot_code'])) : null;
                $pr   = trim((string)($input['protocol'] ?? 'OPC-UA'));
                $ack  = emitWcsMheCommand($db, $cn, $mt, $mu, $ct, $sc, null, $pr, 'WMS', ['diagnostic_mode' => true]);
                echo json_encode([
                    'success' => true,
                    'message' => "WCS PLC ACK: {$mu} mengeksekusi {$ct} ({$pr}) dalam {$ack['latency_ms']}ms.",
                    'command' => $ack,
                    'data'    => getInitialData($db)
                ]);
                break;

            case 'add_forecast_observation':
                $input  = readValidatedJsonInput($db);
                $period = trim((string)($input['period_label'] ?? ('H+' . date('Hi'))));
                $fcTeu  = max(1.0, (float)($input['forecast_teu'] ?? 30));
                $acTeu  = max(1.0, (float)($input['actual_teu'] ?? 31));
                $manHrs = max(12.0, (float)($input['manual_cycle_hours'] ?? 72.0));
                $digHrs = max(2.0, (float)($input['digital_cycle_hours'] ?? 18.0));
                $notes  = trim((string)($input['notes'] ?? 'Observasi Operasional Live'));
                $stFc = $db->prepare("INSERT INTO `plb_forecast_metrics` (`period_label`, `forecast_teu`, `actual_teu`, `manual_cycle_hours`, `digital_cycle_hours`, `notes`)
                    VALUES (:p, :f, :a, :m, :d, :n)
                    ON DUPLICATE KEY UPDATE `forecast_teu` = VALUES(`forecast_teu`), `actual_teu` = VALUES(`actual_teu`), `notes` = VALUES(`notes`)");
                $stFc->execute([':p' => substr($period, 0, 24), ':f' => $fcTeu, ':a' => $acTeu, ':m' => $manHrs, ':d' => $digHrs, ':n' => substr($notes, 0, 160)]);
                $freshData = getInitialData($db);
                echo json_encode([
                    'success'   => true,
                    'message'   => "Observasi {$period} tersimpan. MAE: {$freshData['analytics']['maeTeu']} TEU · MAPE: {$freshData['analytics']['mapePct']}%.",
                    'analytics' => $freshData['analytics'],
                    'data'      => $freshData
                ]);
                break;

            case 'seed_realistic_manifest':
                $input = readValidatedJsonInput($db);
                // Reset container tables cleanly (preserves AI settings & saved Gemini API key)
                $db->exec("DELETE FROM `containers`");
                $db->exec("DELETE FROM `inbound_manifest`");
                $db->exec("DELETE FROM `outbound_exports`");
                $db->exec("DELETE FROM `truck_dispatch_orders`");
                $db->exec("DELETE FROM `erp_billing`");
                $db->exec("DELETE FROM `inter_system_logs`");
                $db->exec("DELETE FROM `wcs_mhe_commands`");
                $db->exec("DELETE FROM `integration_dlq`");
                $db->exec("DELETE FROM `api_used_nonces`");
                $db->exec("DELETE FROM `audit_trail`");
                $db->exec("DELETE FROM `cases`");
                $db->exec("DELETE FROM `manifest_items`");
                $db->exec("DELETE FROM `fleet_armada`");
                $db->exec("UPDATE `yard_slots` SET `container_no` = NULL, `flow_type` = NULL, `slot_status` = 'EMPTY', `stacked_at` = NULL");
                $db->exec("UPDATE `vessel_slots` SET `container_no` = NULL, `slot_status` = 'EMPTY', `loaded_at` = NULL");
                $db->exec("INSERT INTO `system_settings` (`setting_key`, `setting_value`) VALUES ('require_erp_payment', '0') ON DUPLICATE KEY UPDATE `setting_value` = '0'");
                $db->exec("INSERT INTO `system_settings` (`setting_key`, `setting_value`) VALUES ('network_sim_mode', 'NORMAL') ON DUPLICATE KEY UPDATE `setting_value` = 'NORMAL'");
                $db->exec("INSERT INTO `system_settings` (`setting_key`, `setting_value`) VALUES ('yard_opname_freeze', '0') ON DUPLICATE KEY UPDATE `setting_value` = '0'");
                seedDefaultTmsTrucks($db, true);

                // 5 Inbound Containers: 2 parked Blok A, 1 quarantined Blok B, 2 queued on berthed ship deck (Stage 0)
                $seedInbounds = [
                    ['MSKU-907032-3', 'MV Meratus Singapore', 'VOY-2026-SG18', 'BL-SG-907032', '000512/BC23/2026', 'PT Kalbe Farma Tbk', '01.345.678.9-012.000', 'Vaksin & Bahan Baku Farmasi', '3004.90.99', 'Singapore (SGSIN)', 18500, 18540, 145000, 'JT701-INB-01', 'LOCKED', 'MATCHED', 'SPPB_HIJAU', 'A1-1', 4, 'SPPB Hijau terbit — Siap Lepas E-Seal (Tahap 4B) di Blok A1-1'],
                    ['CMAU-458210-1', 'MV Meratus Singapore', 'VOY-2026-SG18', 'BL-SG-458210', '000513/BC23/2026', 'PT Astra Otoparts Tbk', '01.312.445.8-092.000', 'Komponen Mesin Otomotif', '8409.91.19', 'Port Klang (MYPKG)', 21200, 21260, 118500, 'JT701-INB-02', 'LOCKED', 'MATCHED', 'WAITING', 'A2-1', 3, 'Ditimbun di PLB Blok A2-1 — Menunggu Keputusan CEISA 4.0'],
                    ['OOLU-619044-0', 'MV Meratus Singapore', 'VOY-2026-SG18', 'BL-SG-619044', '000514/BC23/2026', 'PT Indo Kimia Sejahtera', '02.411.882.1-044.000', 'Pelarut Industri Khusus', '2905.11.00', 'Busan (KRPUS)', 19000, 21180, 92000, 'JT701-INB-03', 'LOCKED', 'MISMATCH', 'JALUR_MERAH', 'B1-1', 3, 'Karantina Blok B1-1 — Deviasi Timbangan +11.47% / Jalur Merah'],
                    ['HLXU-308114-5', 'MV Meratus Singapore', 'VOY-2026-SG18', 'BL-SG-308114', '000515/BC23/2026', 'PT Unilever Indonesia Tbk', '01.308.114.5-054.000', 'Raw Material Kosmetik & Surfaktan', '3402.13.00', 'Singapore (SGSIN)', 17800, 17840, 86400, 'JT701-INB-04', 'LOCKED', 'PENDING', 'WAITING', '-', 0, 'Di Dek Kapal Impor — Siap Bongkar STS-01 (Antrean 1/2)'],
                    ['TEMU-481920-4', 'MV Meratus Singapore', 'VOY-2026-SG18', 'BL-SG-481920', '000516/BC23/2026', 'PT Astra Agro Lestari Tbk', '01.481.920.4-092.000', 'Komponen Traktor Pertanian', '8432.90.00', 'Shanghai (CNSHA)', 18450, 18480, 96400, 'JT701-INB-05', 'LOCKED', 'PENDING', 'WAITING', '-', 0, 'Di Dek Kapal Impor — Siap Bongkar STS-01 (Antrean 2/2)'],
                ];

                $stIn = $db->prepare("INSERT INTO `inbound_manifest`
                    (`container_no`, `vessel_name`, `voyage_no`, `bl_number`, `bc_document`, `importer`, `npwp`, `commodity`, `hs_code`, `origin_port`, `declared_weight_kg`, `actual_weight_kg`, `cif_usd`, `eseal_id`, `eseal_battery`, `eseal_signal_dbm`, `eseal_status`, `rfid_status`, `ceisa_status`, `yard_slot`, `size_teu`, `tms_truck_id`, `internal_truck_id`, `tms_truck_plate`, `tms_driver_name`, `current_stage`, `arrival_time`, `pre_clearance_hrs`, `customs_clearance_hrs`, `post_clearance_hrs`, `bottleneck_note`)
                    VALUES (:cn, :vn, :voy, :bl, :bc, :imp, :npwp, :comm, :hs, :orig, :dkg, :akg, :cif, :esid, 97, -58, :esst, :rfid, :cs, :ys, '40FT', 'TRK-EXT-01', NULL, 'B 9102 KLF', 'Budi Santoso (DRV-101)', :stg, :arr, 3.20, 1.40, 1.10, :bn)");

                foreach ($seedInbounds as $row) {
                    [$cn, $vn, $voy, $bl, $bc, $imp, $npwp, $comm, $hs, $orig, $dkg, $akg, $cif, $esid, $esst, $rfid, $cs, $ys, $stg, $bn] = $row;
                    $stIn->execute([
                        ':cn' => $cn, ':vn' => $vn, ':voy' => $voy, ':bl' => $bl, ':bc' => $bc,
                        ':imp' => $imp, ':npwp' => $npwp, ':comm' => $comm, ':hs' => $hs, ':orig' => $orig,
                        ':dkg' => $dkg, ':akg' => $akg, ':cif' => $cif, ':esid' => $esid, ':esst' => $esst,
                        ':rfid' => $rfid, ':cs' => $cs, ':ys' => $ys, ':stg' => $stg, ':arr' => date('d M H:i'), ':bn' => $bn
                    ]);
                    $locState = ($ys !== '-') ? 'IN_YARD' : 'ON_VESSEL';
                    if ($ys !== '-') {
                        $slotSt = ($cs === 'JALUR_MERAH') ? 'HOLD_MERAH' : (($cs === 'SPPB_HIJAU') ? 'SPPB_READY' : 'INBOUND');
                        occupyWmsSlot($db, $ys, $cn, 'INBOUND', $slotSt);
                    }
                    syncContainerMaster($db, [
                        'container_no' => $cn, 'flow_type' => 'INBOUND', 'size_teu' => '40FT',
                        'carrier_line' => substr($cn, 0, 4), 'brand_color' => getCarrierBrandColor($cn),
                        'owner_company' => $imp, 'commodity' => $comm, 'gross_weight_kg' => $akg,
                        'eseal_id' => $esid, 'eseal_status' => $esst, 'customs_status' => $cs,
                        'location_state' => $locState, 'yard_slot_code' => ($ys !== '-') ? $ys : null,
                        'assigned_truck_id' => 'TRK-EXT-01', 'internal_truck_id' => null, 'current_stage' => $stg
                    ]);
                    recalculateErpBilling($db, $cn);
                }

                // 4 Outbound Containers: 3 staged & sealed in Yard Blok C (Stage 4 ready to load), 1 newly registered (Stage 1)
                $seedOutbounds = [
                    ['EGHU-842109-4', 'EVERGREEN', 'PT Epson Indonesia', '01.842.109.4-052.000', 'Semikonduktor & IC Controller', '8542.31.00', 'Port of Singapore (SGSIN)', '001935/BC30/2026', 'NPE-20261209-001/KPU.01', 'NPE_ISSUED', 22500, 22510, 162000, 'JT701-OUT-01', 'ACTIVE & LOCKED', 'C1-1', 'MV Meratus Nusantara', 4],
                    ['MSCU-519204-8', 'MSC', 'PT Panasonic Manufacturing', '01.519.204.8-054.000', 'Panel Kontrol Industri', '8537.10.19', 'Port of Rotterdam (NLRTM)', '001936/BC30/2026', 'NPE-20261209-002/KPU.01', 'NPE_ISSUED', 20400, 20440, 134500, 'JT701-OUT-02', 'ACTIVE & LOCKED', 'C2-1', 'MV Meratus Nusantara', 4],
                    ['MRKU-773190-5', 'MAERSK', 'PT Mayora Indah Tbk', '01.773.190.5-051.000', 'Produk Pangan Ekspor', '1905.31.10', 'Port Klang (MYPKG)', '001937/BC30/2026', 'NPE-20261209-003/KPU.01', 'NPE_ISSUED', 19600, 19630, 78000, 'JT701-OUT-03', 'ACTIVE & LOCKED', 'C3-1', 'MV Meratus Nusantara', 4],
                    ['HLCU-224891-6', 'HAPAG-LLOYD', 'PT Toyota Motor Manufacturing', '01.224.891.6-055.000', 'Suku Cadang Ekspor CKD', '8708.99.90', 'Port of Tokyo (JPTYO)', '001938/BC30/2026', '-', 'WAITING_NPE', 21000, 21025, 148000, 'JT701-OUT-04', 'UNSEALED / MENUNGGU BC', '-', 'MV Meratus Nusantara', 1],
                ];

                $stOut = $db->prepare("INSERT INTO `outbound_exports`
                    (`container_no`, `carrier_line`, `exporter`, `npwp`, `commodity`, `hs_code`, `destination_port`, `peb_number`, `npe_number`, `npe_status`, `declared_weight_kg`, `actual_weight_kg`, `fob_usd`, `eseal_id`, `eseal_battery`, `eseal_signal_dbm`, `eseal_status`, `size_teu`, `tms_truck_id`, `internal_truck_id`, `tms_truck_plate`, `tms_driver_name`, `yard_slot`, `vessel_name`, `audit_hash`, `current_stage`, `dwelling_seconds`)
                    VALUES (:cn, :car, :exp, :npwp, :comm, :hs, :dest, :peb, :npe, :npest, :dkg, :akg, :fob, :esid, 99, -54, :esst, '40FT', 'TRK-EXT-02', NULL, 'B 9440 KLM', 'Surya Darma (DRV-102)', :ys, :vsl, :hash, :stg, 1800)");

                foreach ($seedOutbounds as $row) {
                    [$cn, $car, $exp, $npwp, $comm, $hs, $dest, $peb, $npe, $npest, $dkg, $akg, $fob, $esid, $esst, $ys, $vsl, $stg] = $row;
                    $hash = '0x' . substr(hash('sha256', $cn . '|' . $peb), 0, 12);
                    $stOut->execute([
                        ':cn' => $cn, ':car' => $car, ':exp' => $exp, ':npwp' => $npwp, ':comm' => $comm,
                        ':hs' => $hs, ':dest' => $dest, ':peb' => $peb, ':npe' => $npe, ':npest' => $npest,
                        ':dkg' => $dkg, ':akg' => $akg, ':fob' => $fob, ':esid' => $esid, ':esst' => $esst,
                        ':ys' => $ys, ':vsl' => $vsl, ':hash' => $hash, ':stg' => $stg
                    ]);
                    $locState = ($ys !== '-') ? 'IN_YARD' : 'AT_GATE_IN';
                    if ($ys !== '-') {
                        occupyWmsSlot($db, $ys, $cn, 'OUTBOUND', 'EXPORT_READY');
                    }
                    syncContainerMaster($db, [
                        'container_no' => $cn, 'flow_type' => 'OUTBOUND', 'size_teu' => '40FT',
                        'carrier_line' => $car, 'brand_color' => getCarrierBrandColor($cn),
                        'owner_company' => $exp, 'commodity' => $comm, 'gross_weight_kg' => $akg,
                        'eseal_id' => $esid, 'eseal_status' => $esst, 'customs_status' => $npest,
                        'location_state' => $locState, 'yard_slot_code' => ($ys !== '-') ? $ys : null,
                        'assigned_truck_id' => 'TRK-EXT-02', 'internal_truck_id' => null, 'current_stage' => $stg
                    ]);
                    recalculateErpBilling($db, $cn);
                }

                logAuditDb($db, 'WMS & HARBOR MASTER', '-', 'INFO', 'SEED_REALISTIC_MANIFEST', 'Skenario Terminal Aktif dimuat: 6 kontainer terparkir di Yard (Blok A: 2, Blok B Karantina: 1, Blok C Siap Muat: 3), 2 kontainer Inbound di dek kapal siap bongkar, dan 1 kontainer Outbound baru di Gate-In.');
                echo json_encode([
                    'success' => true,
                    'message' => 'Skenario Terminal Aktif dimuat: 6 kontainer terparkir di Yard (Blok A/B/C), 2 antrean bongkar di dek kapal impor, dan 1 kontainer ekspor baru siap staging.',
                    'data'    => getInitialData($db)
                ]);
                break;

            case 'reset_empty_yard':
            case 'clear_all_containers':
            case 'reset_database':
                $input = readValidatedJsonInput($db);
                $db->exec("DELETE FROM `containers`");
                $db->exec("DELETE FROM `inbound_manifest`");
                $db->exec("DELETE FROM `outbound_exports`");
                $db->exec("DELETE FROM `truck_dispatch_orders`");
                $db->exec("DELETE FROM `erp_billing`");
                $db->exec("DELETE FROM `inter_system_logs`");
                $db->exec("DELETE FROM `wcs_mhe_commands`");
                $db->exec("DELETE FROM `integration_dlq`");
                $db->exec("DELETE FROM `api_used_nonces`");
                $db->exec("DELETE FROM `audit_trail`");
                $db->exec("DELETE FROM `cases`");
                $db->exec("DELETE FROM `manifest_items`");
                $db->exec("DELETE FROM `fleet_armada`");
                $db->exec("DELETE FROM `ai_agent_runs`");
                if (function_exists('plbAiSetSetting')) {
                    plbAiSetSetting($db, 'weather_reroute_active', '0');
                    plbAiSetSetting($db, 'weather_reroute_info', '');
                }
                $db->exec("UPDATE `yard_slots` SET `container_no` = NULL, `flow_type` = NULL, `slot_status` = 'EMPTY', `stacked_at` = NULL");
                $db->exec("UPDATE `vessel_slots` SET `container_no` = NULL, `slot_status` = 'EMPTY', `loaded_at` = NULL");
                $db->exec("INSERT INTO `system_settings` (`setting_key`, `setting_value`) VALUES ('require_erp_payment', '0') ON DUPLICATE KEY UPDATE `setting_value` = '0'");
                $db->exec("INSERT INTO `system_settings` (`setting_key`, `setting_value`) VALUES ('network_sim_mode', 'NORMAL') ON DUPLICATE KEY UPDATE `setting_value` = 'NORMAL'");
                $db->exec("INSERT INTO `system_settings` (`setting_key`, `setting_value`) VALUES ('yard_opname_freeze', '0') ON DUPLICATE KEY UPDATE `setting_value` = '0'");
                seedDefaultTmsTrucks($db, true);
                logAuditDb($db, 'WMS & TMS ADMIN', '-', 'INFO', 'EMPTY_YARD_RESET', 'Yard 3D direset ke kondisi KOSONG (0 kontainer, 108/108 slot Yard EMPTY, 8/8 slot Kapal EMPTY, DLQ bersih, 8 armada truk TMS AVAILABLE).');
                echo json_encode([
                    'success' => true,
                    'message' => 'Yard 3D & Dek Kapal berhasil dikosongkan (0 kontainer, 108 slot Yard EMPTY, 8 slot Kapal EMPTY, 8 armada truk TMS siap pakai).',
                    'data'    => getInitialData($db)
                ]);
                break;

            default:
                echo json_encode(['success' => false, 'message' => 'Unknown action']);
                break;
        }
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['success' => false, 'error' => $e->getMessage()]);
    }
    exit;
}
