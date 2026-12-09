-- =====================================================================
-- SISTEM LOGISTIK LINTAS BATAS (PLB) & E-SEAL TERINTEGRASI - KELOMPOK 8
-- DATABASE SCHEMA & SEED DATA (MySQL)
-- =====================================================================

CREATE DATABASE IF NOT EXISTS `plb_db` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `plb_db`;

-- 1. Table: cases (Shipment & Container Management)
CREATE TABLE IF NOT EXISTS `cases` (
    `container_no` VARCHAR(50) NOT NULL PRIMARY KEY,
    `shipment_id` VARCHAR(50) NOT NULL,
    `bl_number` VARCHAR(50) NOT NULL,
    `importer` VARCHAR(150) NOT NULL,
    `origin` VARCHAR(50) NOT NULL DEFAULT 'Singapore',
    `destination` VARCHAR(50) NOT NULL DEFAULT 'Jakarta',
    `cargo` VARCHAR(150) NOT NULL,
    `hs_code` VARCHAR(20) NOT NULL,
    `gross_weight` INT NOT NULL DEFAULT 0,
    `customs_status` VARCHAR(30) NOT NULL DEFAULT 'UNDER_REVIEW',
    `customs_stage` VARCHAR(30) NOT NULL DEFAULT 'UNDER_REVIEW',
    `customs_stage_index` INT NOT NULL DEFAULT 0,
    `gate_status` VARCHAR(30) NOT NULL DEFAULT 'IN_YARD',
    `yard_location` VARCHAR(30) NOT NULL DEFAULT '-',
    `rfid_status` VARCHAR(30) NOT NULL DEFAULT 'DETECTED',
    `eseal_status` VARCHAR(30) NOT NULL DEFAULT 'SECURE',
    `eseal_id` VARCHAR(50) NOT NULL,
    `truck_plate` VARCHAR(20) NOT NULL,
    `customs_document` VARCHAR(50) NOT NULL,
    `documents` LONGTEXT NOT NULL,
    `timeline` LONGTEXT NOT NULL,
    `alerts` LONGTEXT NOT NULL,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. Table: audit_trail (System & Operational Audit Logs)
CREATE TABLE IF NOT EXISTS `audit_trail` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `log_time` VARCHAR(20) NOT NULL,
    `actor` VARCHAR(50) NOT NULL,
    `container_no` VARCHAR(50) NULL,
    `severity` VARCHAR(20) NOT NULL DEFAULT 'INFO',
    `action` VARCHAR(100) NOT NULL,
    `detail` TEXT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. Table: enterprise_requirements
CREATE TABLE IF NOT EXISTS `enterprise_requirements` (
    `id` VARCHAR(30) NOT NULL PRIMARY KEY,
    `title` VARCHAR(150) NOT NULL,
    `type` VARCHAR(50) NOT NULL,
    `domain` VARCHAR(50) NOT NULL,
    `priority` VARCHAR(20) NOT NULL,
    `owner` VARCHAR(50) NOT NULL,
    `status` VARCHAR(30) NOT NULL,
    `release_ver` VARCHAR(20) NOT NULL,
    `coverage` VARCHAR(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. Table: enterprise_tests
CREATE TABLE IF NOT EXISTS `enterprise_tests` (
    `id` VARCHAR(30) NOT NULL PRIMARY KEY,
    `req_id` VARCHAR(30) NOT NULL,
    `scenario` VARCHAR(150) NOT NULL,
    `status` VARCHAR(30) NOT NULL,
    `tester` VARCHAR(50) NOT NULL,
    `severity` VARCHAR(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 5. Table: enterprise_defects
CREATE TABLE IF NOT EXISTS `enterprise_defects` (
    `id` VARCHAR(30) NOT NULL PRIMARY KEY,
    `title` VARCHAR(150) NOT NULL,
    `severity` VARCHAR(20) NOT NULL,
    `priority` VARCHAR(20) NOT NULL,
    `status` VARCHAR(30) NOT NULL,
    `req_id` VARCHAR(30) NOT NULL,
    `owner` VARCHAR(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 6. Table: enterprise_assets
CREATE TABLE IF NOT EXISTS `enterprise_assets` (
    `id` VARCHAR(30) NOT NULL PRIMARY KEY,
    `name` VARCHAR(100) NOT NULL,
    `type` VARCHAR(50) NOT NULL,
    `status` VARCHAR(30) NOT NULL,
    `health` INT NOT NULL DEFAULT 100,
    `hours` INT NOT NULL DEFAULT 0,
    `next_maintenance` VARCHAR(50) NOT NULL,
    `cost` DECIMAL(15,2) NOT NULL DEFAULT 0,
    `downtime` DECIMAL(5,1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 7. Table: enterprise_workorders
CREATE TABLE IF NOT EXISTS `enterprise_workorders` (
    `id` VARCHAR(30) NOT NULL PRIMARY KEY,
    `asset_id` VARCHAR(30) NOT NULL,
    `issue` VARCHAR(150) NOT NULL,
    `type` VARCHAR(30) NOT NULL,
    `priority` VARCHAR(20) NOT NULL,
    `status` VARCHAR(30) NOT NULL,
    `cost` DECIMAL(15,2) NOT NULL DEFAULT 0,
    `eta` VARCHAR(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 8. Table: enterprise_spare_parts
CREATE TABLE IF NOT EXISTS `enterprise_spare_parts` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `part` VARCHAR(100) NOT NULL,
    `stock` INT NOT NULL DEFAULT 0,
    `min_stock` INT NOT NULL DEFAULT 0,
    `reserved` INT NOT NULL DEFAULT 0,
    `status` VARCHAR(30) NOT NULL DEFAULT 'NORMAL'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 9. Table: enterprise_costs
CREATE TABLE IF NOT EXISTS `enterprise_costs` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `budget` BIGINT NOT NULL DEFAULT 0,
    `actual` BIGINT NOT NULL DEFAULT 0,
    `maintenance` BIGINT NOT NULL DEFAULT 0,
    `operations` BIGINT NOT NULL DEFAULT 0,
    `utilities` BIGINT NOT NULL DEFAULT 0,
    `vendor` BIGINT NOT NULL DEFAULT 0,
    `other` BIGINT NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 10. Table: enterprise_changes
CREATE TABLE IF NOT EXISTS `enterprise_changes` (
    `id` VARCHAR(30) NOT NULL PRIMARY KEY,
    `title` VARCHAR(150) NOT NULL,
    `requester` VARCHAR(50) NOT NULL,
    `priority` VARCHAR(20) NOT NULL,
    `impact` VARCHAR(100) NOT NULL,
    `cost` DECIMAL(15,2) NOT NULL DEFAULT 0,
    `status` VARCHAR(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 11. Table: enterprise_risks
CREATE TABLE IF NOT EXISTS `enterprise_risks` (
    `id` VARCHAR(30) NOT NULL PRIMARY KEY,
    `risk` VARCHAR(150) NOT NULL,
    `prob` VARCHAR(20) NOT NULL,
    `impact` VARCHAR(20) NOT NULL,
    `score` INT NOT NULL DEFAULT 0,
    `mitigation` VARCHAR(150) NOT NULL,
    `owner` VARCHAR(50) NOT NULL,
    `status` VARCHAR(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 12. Table: enterprise_stakeholders
CREATE TABLE IF NOT EXISTS `enterprise_stakeholders` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `role_name` VARCHAR(50) NOT NULL,
    `domain_name` VARCHAR(50) NOT NULL,
    `owner` VARCHAR(50) NOT NULL,
    `responsibility_level` VARCHAR(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 13. Table: enterprise_notifications
CREATE TABLE IF NOT EXISTS `enterprise_notifications` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `sev` VARCHAR(20) NOT NULL,
    `title` VARCHAR(150) NOT NULL,
    `detail` VARCHAR(255) NOT NULL,
    `time` VARCHAR(20) NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 14. Table: fleet_armada
CREATE TABLE IF NOT EXISTS `fleet_armada` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `plate` VARCHAR(20) NOT NULL,
    `eseal_sscc` VARCHAR(50) NOT NULL,
    `location` VARCHAR(100) NOT NULL,
    `battery` INT NOT NULL DEFAULT 100,
    `signal_dbm` INT NOT NULL DEFAULT -70,
    `lock_status` VARCHAR(30) NOT NULL,
    `sensor_cable` VARCHAR(30) NOT NULL,
    `status_color` VARCHAR(20) NOT NULL DEFAULT 'emerald'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 15. Table: manifest_items
CREATE TABLE IF NOT EXISTS `manifest_items` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `bc_doc` VARCHAR(50) NOT NULL,
    `container_no` VARCHAR(50) NOT NULL,
    `sscc` VARCHAR(50) NOT NULL,
    `importer` VARCHAR(150) NOT NULL,
    `commodity` VARCHAR(150) NOT NULL,
    `gross_weight` INT NOT NULL DEFAULT 0,
    `ceisa_status` VARCHAR(50) NOT NULL,
    `status_badge` VARCHAR(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================================
-- =====================================================================
-- SEED INITIAL DATA (YARD & CONTAINERS START 100% EMPTY)
-- =====================================================================

-- Seed: enterprise_requirements
INSERT INTO `enterprise_requirements` (`id`, `title`, `type`, `domain`, `priority`, `owner`, `status`, `release_ver`, `coverage`) VALUES
('REQ-PLB-017', 'Gate Out Validation', 'Functional', 'Gate Management', 'CRITICAL', 'Operations Manager', 'APPROVED', 'v2.4', 'TC-GATE-017'),
('REQ-MNT-008', 'Maintenance Due Notification', 'Functional', 'Asset & Maintenance', 'HIGH', 'Maintenance Manager', 'IN REVIEW', 'v2.5', 'TC-MNT-008'),
('REQ-QA-011', 'Defect Retest Evidence', 'Non-Functional', 'Quality Assurance', 'HIGH', 'QA Lead', 'APPROVED', 'v2.4', 'TC-QA-011'),
('REQ-FIN-004', 'Budget vs Actual Monitoring', 'Functional', 'Finance & Cost', 'MEDIUM', 'Finance Manager', 'DRAFT', 'v2.6', 'TC-FIN-004')
ON DUPLICATE KEY UPDATE `title`=VALUES(`title`);

-- Seed: enterprise_tests
INSERT INTO `enterprise_tests` (`id`, `req_id`, `scenario`, `status`, `tester`, `severity`) VALUES
('TC-GATE-017', 'REQ-PLB-017', 'Gate Out — Customs HOLD', 'PASS', 'QA-01', 'CRITICAL'),
('TC-MNT-008', 'REQ-MNT-008', 'Maintenance due alert', 'PASS', 'QA-02', 'HIGH'),
('TC-QA-011', 'REQ-QA-011', 'Retest evidence required', 'FAIL', 'QA-01', 'HIGH'),
('TC-FIN-004', 'REQ-FIN-004', 'Budget utilization threshold', 'NOT EXECUTED', 'QA-03', 'MEDIUM')
ON DUPLICATE KEY UPDATE `scenario`=VALUES(`scenario`);

-- Seed: enterprise_defects
INSERT INTO `enterprise_defects` (`id`, `title`, `severity`, `priority`, `status`, `req_id`, `owner`) VALUES
('BUG-0042', 'Gate Out bypasses Customs HOLD', 'CRITICAL', 'P1', 'FIXED', 'REQ-PLB-017', 'DEV-02'),
('BUG-0047', 'Retest evidence not mandatory', 'HIGH', 'P1', 'READY FOR RETEST', 'REQ-QA-011', 'DEV-01'),
('BUG-0051', 'Maintenance alert duplicate', 'MEDIUM', 'P2', 'OPEN', 'REQ-MNT-008', 'DEV-03')
ON DUPLICATE KEY UPDATE `title`=VALUES(`title`);

-- Seed: enterprise_assets
INSERT INTO `enterprise_assets` (`id`, `name`, `type`, `status`, `health`, `hours`, `next_maintenance`, `cost`, `downtime`) VALUES
('QC-001', 'STS Quay Crane', 'PORT EQUIPMENT', 'OPERATIONAL', 92, 6842, '16 Oct 2026', 187500000, 8.5),
('QC-002', 'STS Quay Crane', 'PORT EQUIPMENT', 'OPERATIONAL', 96, 6128, '20 Oct 2026', 142800000, 5.2),
('RTG-001', 'Rubber Tyred Gantry', 'YARD EQUIPMENT', 'MAINTENANCE', 81, 5210, '08 Oct 2026', 86400000, 11.3),
('FL-001', 'Forklift', 'MATERIAL HANDLING', 'OPERATIONAL', 95, 3210, '22 Oct 2026', 32600000, 3.1),
('GEN-001', 'Backup Generator', 'UTILITY', 'WARNING', 73, 4820, '10 Oct 2026', 54400000, 14.2)
ON DUPLICATE KEY UPDATE `name`=VALUES(`name`);

-- Seed: enterprise_workorders
INSERT INTO `enterprise_workorders` (`id`, `asset_id`, `issue`, `type`, `priority`, `status`, `cost`, `eta`) VALUES
('WO-2026-0182', 'RTG-001', 'Hydraulic pressure abnormal', 'CORRECTIVE', 'HIGH', 'IN PROGRESS', 20000000, '07 Oct 2026 18:00'),
('WO-2026-0185', 'QC-001', '30-day preventive maintenance', 'PREVENTIVE', 'MEDIUM', 'SCHEDULED', 12500000, '16 Oct 2026'),
('WO-2026-0187', 'GEN-001', 'Battery and cooling inspection', 'PREVENTIVE', 'HIGH', 'PENDING PARTS', 8750000, '10 Oct 2026')
ON DUPLICATE KEY UPDATE `issue`=VALUES(`issue`);

-- Seed: enterprise_spare_parts
INSERT INTO `enterprise_spare_parts` (`id`, `part`, `stock`, `min_stock`, `reserved`, `status`) VALUES
(1, 'Hydraulic Filter', 12, 5, 3, 'NORMAL'),
(2, 'Crane Wire Rope', 2, 3, 1, 'LOW STOCK'),
(3, 'Brake Pad', 0, 4, 0, 'OUT OF STOCK'),
(4, 'Generator Battery', 6, 4, 2, 'NORMAL')
ON DUPLICATE KEY UPDATE `part`=VALUES(`part`);

-- Seed: enterprise_costs
INSERT INTO `enterprise_costs` (`id`, `budget`, `actual`, `maintenance`, `operations`, `utilities`, `vendor`, `other`) VALUES
(1, 500000000, 428750000, 142250000, 186500000, 54000000, 31500000, 14500000)
ON DUPLICATE KEY UPDATE `budget`=VALUES(`budget`);

-- Seed: enterprise_changes
INSERT INTO `enterprise_changes` (`id`, `title`, `requester`, `priority`, `impact`, `cost`, `status`) VALUES
('CR-2026-009', 'Additional Gate Validation', 'Operations', 'HIGH', 'Gate, Customs, E-Seal, QA', 18000000, 'IMPACT ANALYSIS'),
('CR-2026-011', 'Asset Health Dashboard', 'Maintenance', 'MEDIUM', 'Asset, Maintenance, Reporting', 12500000, 'APPROVED')
ON DUPLICATE KEY UPDATE `title`=VALUES(`title`);

-- Seed: enterprise_risks
INSERT INTO `enterprise_risks` (`id`, `risk`, `prob`, `impact`, `score`, `mitigation`, `owner`, `status`) VALUES
('RISK-014', 'Quay Crane Failure', 'MEDIUM', 'CRITICAL', 15, 'Preventive Maintenance', 'Maintenance Manager', 'MONITORED'),
('RISK-018', 'Unauthorized Gate Out', 'LOW', 'CRITICAL', 10, 'Gate validation + QA regression', 'Operations Manager', 'MITIGATED'),
('RISK-021', 'Critical Spare Part Shortage', 'HIGH', 'HIGH', 16, 'Reorder point + vendor SLA', 'Maintenance Manager', 'OPEN')
ON DUPLICATE KEY UPDATE `risk`=VALUES(`risk`);

-- Seed: enterprise_stakeholders
INSERT INTO `enterprise_stakeholders` (`id`, `role_name`, `domain_name`, `owner`, `responsibility_level`) VALUES
(1, 'Operations Manager', 'Operations', 'Gate / Yard / Container', 'ACCOUNTABLE'),
(2, 'Business Analyst', 'Business Analysis', 'Requirement / Process / Change', 'RESPONSIBLE'),
(3, 'QA Lead', 'Quality Assurance', 'Test / Defect / UAT', 'RESPONSIBLE'),
(4, 'Maintenance Manager', 'Asset', 'Equipment / Work Order', 'ACCOUNTABLE'),
(5, 'Finance Manager', 'Finance', 'Budget / Cost / PO', 'ACCOUNTABLE')
ON DUPLICATE KEY UPDATE `role_name`=VALUES(`role_name`);

-- Seed: enterprise_notifications
INSERT INTO `enterprise_notifications` (`id`, `sev`, `title`, `detail`, `time`) VALUES
(1, 'CRITICAL', 'QC-001 maintenance due soon', 'Preventive maintenance scheduled 16 Oct 2026', '16:05'),
(2, 'HIGH', 'RTG-001 hydraulic issue', 'Work order WO-2026-0182 in progress', '15:48'),
(3, 'WARNING', 'Crane Wire Rope low stock', '2 available, minimum 3', '15:22'),
(4, 'INFO', 'REQ-PLB-017 approved', 'Traceability linked to TC-GATE-017', '14:40')
ON DUPLICATE KEY UPDATE `title`=VALUES(`title`);

-- =====================================================================
-- 16. Table: inbound_manifest (Manifes Penerimaan Kontainer dari Kapal - INBOUND)
-- =====================================================================
CREATE TABLE IF NOT EXISTS `inbound_manifest` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `container_no` VARCHAR(30) NOT NULL UNIQUE,
    `vessel_name` VARCHAR(100) NOT NULL DEFAULT 'MV Meratus Singapore',
    `voyage_no` VARCHAR(30) NOT NULL DEFAULT 'VOY-2026-SG08',
    `bl_number` VARCHAR(50) NOT NULL,
    `bc_document` VARCHAR(50) NOT NULL,
    `importer` VARCHAR(150) NOT NULL,
    `npwp` VARCHAR(30) NOT NULL DEFAULT '01.345.678.9-054.000',
    `commodity` VARCHAR(150) NOT NULL,
    `hs_code` VARCHAR(30) NOT NULL,
    `origin_port` VARCHAR(60) NOT NULL DEFAULT 'Singapore (SGSIN)',
    `destination_port` VARCHAR(60) NOT NULL DEFAULT 'PLB Cakung Jakarta (IDJKT)',
    `declared_weight_kg` INT NOT NULL DEFAULT 18000,
    `actual_weight_kg` INT NOT NULL DEFAULT 18000,
    `cif_usd` DECIMAL(15,2) NOT NULL DEFAULT 85000.00,
    `eseal_id` VARCHAR(50) NOT NULL,
    `eseal_battery` INT NOT NULL DEFAULT 96,
    `eseal_signal_dbm` INT NOT NULL DEFAULT -62,
    `eseal_status` VARCHAR(30) NOT NULL DEFAULT 'LOCKED',
    `rfid_status` VARCHAR(30) NOT NULL DEFAULT 'MATCHED',
    `ceisa_status` VARCHAR(30) NOT NULL DEFAULT 'PENDING',
    `yard_slot` VARCHAR(40) NOT NULL DEFAULT '-',
    `size_teu` VARCHAR(10) NOT NULL DEFAULT '40FT',
    `tms_truck_id` VARCHAR(20) NULL,
    `internal_truck_id` VARCHAR(20) NULL,
    `tms_truck_plate` VARCHAR(20) NOT NULL,
    `tms_driver_name` VARCHAR(100) NOT NULL,
    `current_stage` INT NOT NULL DEFAULT 0,
    `arrival_time` VARCHAR(30) NOT NULL DEFAULT '21 Okt 08:30',
    `pre_clearance_hrs` DECIMAL(5,2) NOT NULL DEFAULT 3.80,
    `customs_clearance_hrs` DECIMAL(5,2) NOT NULL DEFAULT 1.20,
    `post_clearance_hrs` DECIMAL(5,2) NOT NULL DEFAULT 1.50,
    `bottleneck_note` VARCHAR(150) NOT NULL DEFAULT 'Nihil (Alur Lancar Semua Tahap)',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================================
-- 17. Table: outbound_exports (Daftar Pengiriman Kontainer Ekspor - OUTBOUND)
-- =====================================================================
CREATE TABLE IF NOT EXISTS `outbound_exports` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `container_no` VARCHAR(30) NOT NULL UNIQUE,
    `carrier_line` VARCHAR(50) NOT NULL DEFAULT 'EVERGREEN',
    `exporter` VARCHAR(150) NOT NULL,
    `npwp` VARCHAR(30) NOT NULL DEFAULT '02.881.442.1-092.000',
    `commodity` VARCHAR(150) NOT NULL,
    `hs_code` VARCHAR(30) NOT NULL,
    `destination_port` VARCHAR(100) NOT NULL DEFAULT 'Port of Singapore (SGSIN)',
    `peb_number` VARCHAR(50) NOT NULL,
    `npe_number` VARCHAR(50) NOT NULL DEFAULT '-',
    `npe_status` VARCHAR(30) NOT NULL DEFAULT 'WAITING_NPE',
    `declared_weight_kg` INT NOT NULL DEFAULT 22500,
    `actual_weight_kg` INT NOT NULL DEFAULT 22510,
    `fob_usd` DECIMAL(15,2) NOT NULL DEFAULT 145000.00,
    `eseal_id` VARCHAR(50) NOT NULL,
    `eseal_battery` INT NOT NULL DEFAULT 100,
    `eseal_signal_dbm` INT NOT NULL DEFAULT -58,
    `eseal_status` VARCHAR(30) NOT NULL DEFAULT 'UNSEALED / MENUNGGU BC',
    `size_teu` VARCHAR(10) NOT NULL DEFAULT '40FT',
    `tms_truck_id` VARCHAR(20) NULL,
    `internal_truck_id` VARCHAR(20) NULL,
    `tms_truck_plate` VARCHAR(20) NOT NULL,
    `tms_driver_name` VARCHAR(100) NOT NULL,
    `yard_slot` VARCHAR(40) NOT NULL DEFAULT '-',
    `vessel_name` VARCHAR(100) NOT NULL DEFAULT 'MV Evergreen Glory',
    `audit_hash` VARCHAR(64) NOT NULL,
    `current_stage` INT NOT NULL DEFAULT 1,
    `dwelling_seconds` INT NOT NULL DEFAULT 0,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================================
-- 18. Table: yard_slots (108 Slot Presisi WMS 3D: Blok A/B/C -> Lot -> Tier 1-3)
-- =====================================================================
CREATE TABLE IF NOT EXISTS `yard_slots` (
    `slot_code` VARCHAR(15) NOT NULL PRIMARY KEY,
    `block_name` CHAR(1) NOT NULL,
    `rtg_code` VARCHAR(10) NOT NULL DEFAULT 'RTG-01',
    `lot_code` VARCHAR(10) NOT NULL DEFAULT 'A1',
    `bay_no` TINYINT NOT NULL DEFAULT 1,
    `row_no` TINYINT NOT NULL DEFAULT 1,
    `tier_no` TINYINT NOT NULL DEFAULT 1,
    `world_x` DECIMAL(6,2) NOT NULL DEFAULT 0.00,
    `world_y` DECIMAL(6,2) NOT NULL DEFAULT 1.54,
    `world_z` DECIMAL(6,2) NOT NULL DEFAULT 0.00,
    `zone_desc` VARCHAR(60) NOT NULL,
    `container_no` VARCHAR(30) NULL,
    `flow_type` VARCHAR(15) NULL,
    `slot_status` VARCHAR(30) NOT NULL DEFAULT 'EMPTY',
    `stacked_at` DATETIME NULL,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================================
-- 19. Table: containers (Master Database Kontainer WMS Terintegrasi)
-- =====================================================================
CREATE TABLE IF NOT EXISTS `containers` (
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================================
-- 20. Table: tms_trucks (Master Database Armada Truk TMS)
-- =====================================================================
CREATE TABLE IF NOT EXISTS `tms_trucks` (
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================================
-- 21. Table: truck_dispatch_orders (Log Perintah Penugasan WMS -> TMS)
-- =====================================================================
CREATE TABLE IF NOT EXISTS `truck_dispatch_orders` (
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Seed: 8 Armada Truk TMS Default (4 Internal Terminal + 4 Eksternal TMS, Status AVAILABLE)
INSERT INTO `tms_trucks` (`truck_id`, `plate_no`, `driver_name`, `truck_category`, `company_name`, `max_teu`, `status`, `current_zone`) VALUES
('TRK-INT-01', 'YT-01 PLB', 'Ahmad Fauzi (HT-01)', 'INTERNAL_YARD', 'PT PLB Terminal Fleet', 2, 'AVAILABLE', 'POOL_DERMAGA'),
('TRK-INT-02', 'YT-02 PLB', 'Dedi Supriyadi (HT-02)', 'INTERNAL_YARD', 'PT PLB Terminal Fleet', 2, 'AVAILABLE', 'POOL_DERMAGA'),
('TRK-INT-03', 'YT-03 PLB', 'Slamet Widodo (HT-03)', 'INTERNAL_YARD', 'PT PLB Terminal Fleet', 2, 'AVAILABLE', 'POOL_YARD_A'),
('TRK-INT-04', 'YT-04 PLB', 'Rizal Pratama (HT-04)', 'INTERNAL_YARD', 'PT PLB Terminal Fleet', 2, 'AVAILABLE', 'POOL_YARD_C'),
('TRK-EXT-01', 'B 9102 KLF', 'Budi Santoso (DRV-101)', 'EXTERNAL_TMS', 'PT Nusantara Logistik Express', 2, 'AVAILABLE', 'POOL_TMS_GATE'),
('TRK-EXT-02', 'B 9442 KJT', 'Surya Darma (DRV-102)', 'EXTERNAL_TMS', 'PT Samudera Trucking Mandiri', 2, 'AVAILABLE', 'POOL_TMS_GATE'),
('TRK-EXT-03', 'B 9661 EXP', 'Gunawan Saputra (DRV-103)', 'EXTERNAL_TMS', 'PT Ekspor Prima Trans', 2, 'AVAILABLE', 'POOL_TMS_GATE'),
('TRK-EXT-04', 'B 8820 UZT', 'Hendra Wijaya (DRV-104)', 'EXTERNAL_TMS', 'PT Jasa Angkutan Pelabuhan', 2, 'AVAILABLE', 'POOL_TMS_GATE')
ON DUPLICATE KEY UPDATE `driver_name`=VALUES(`driver_name`), `truck_category`=VALUES(`truck_category`);

-- =====================================================================
-- 22. Table: vessel_slots (8 Slot Dek Kapal Ekspor Presisi: BAY1-S1..BAY2-S4)
-- =====================================================================
CREATE TABLE IF NOT EXISTS `vessel_slots` (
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Seed: 8 Slot Kapal Ekspor (BAY1-S1..BAY2-S4 — Kosong di Awal)
INSERT INTO `vessel_slots` (`slot_code`, `bay_no`, `row_no`, `sts_code`, `zone_label`, `world_x`, `world_y`, `world_z`, `local_z_sts`, `container_no`, `slot_status`) VALUES
('BAY1-S1', 1, 1, 'STS-02', 'Bay 1 • Fore Port (Baris 1)',      19.20, 7.70, -67.40, -31.90, NULL, 'EMPTY'),
('BAY1-S2', 1, 2, 'STS-02', 'Bay 1 • Fore Center (Baris 2)',    19.20, 7.70, -63.80, -28.30, NULL, 'EMPTY'),
('BAY1-S3', 1, 3, 'STS-02', 'Bay 1 • Fore Stbd (Baris 3)',      19.20, 7.70, -60.20, -24.70, NULL, 'EMPTY'),
('BAY1-S4', 1, 4, 'STS-02', 'Bay 1 • Fore Outer (Baris 4)',     19.20, 7.70, -56.60, -21.10, NULL, 'EMPTY'),
('BAY2-S1', 2, 1, 'STS-02', 'Bay 2 • Midship Port (Baris 1)',   32.00, 7.70, -67.40, -31.90, NULL, 'EMPTY'),
('BAY2-S2', 2, 2, 'STS-02', 'Bay 2 • Midship Center (Baris 2)', 32.00, 7.70, -63.80, -28.30, NULL, 'EMPTY'),
('BAY2-S3', 2, 3, 'STS-02', 'Bay 2 • Midship Stbd (Baris 3)',   32.00, 7.70, -60.20, -24.70, NULL, 'EMPTY'),
('BAY2-S4', 2, 4, 'STS-02', 'Bay 2 • Midship Outer (Baris 4)',  32.00, 7.70, -56.60, -21.10, NULL, 'EMPTY')
ON DUPLICATE KEY UPDATE `world_x`=VALUES(`world_x`), `world_y`=VALUES(`world_y`), `world_z`=VALUES(`world_z`), `local_z_sts`=VALUES(`local_z_sts`);

-- =====================================================================
-- 23. Table: erp_billing (Ledger Biaya & Invoice ERP Real-Time Per Kontainer)
-- Catatan Kepabeanan PLB (BC 2.3): Bea Masuk/PPN/PPh dicatat di deferred_tax_idr
-- (Fasilitas Penangguhan PLB = Rp 0 kas) dan TIDAK dijumlahkan ke tagihan kas total_idr.
-- =====================================================================
CREATE TABLE IF NOT EXISTS `erp_billing` (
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================================
-- 24. Table: inter_system_logs (Log Resmi Pertukaran Data Antar 4 Sistem)
-- =====================================================================
CREATE TABLE IF NOT EXISTS `inter_system_logs` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `event_time` VARCHAR(20) NOT NULL,
    `source_system` ENUM('WMS','TMS','ERP','CEISA') NOT NULL,
    `target_system` ENUM('WMS','TMS','ERP','CEISA') NOT NULL,
    `event_type` VARCHAR(80) NOT NULL,
    `container_no` VARCHAR(30) NULL,
    `summary` VARCHAR(255) NOT NULL,
    `http_status` INT NOT NULL DEFAULT 200,
    `payload_json` LONGTEXT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================================
-- 25. Table: system_settings (Konfigurasi Kebijakan Bisnis ERP/WMS/TMS)
-- =====================================================================
CREATE TABLE IF NOT EXISTS `system_settings` (
    `setting_key` VARCHAR(50) NOT NULL PRIMARY KEY,
    `setting_value` VARCHAR(100) NOT NULL,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `system_settings` (`setting_key`, `setting_value`) VALUES
('require_erp_payment', '0')
ON DUPLICATE KEY UPDATE `setting_value`=`setting_value`;

-- =====================================================================
-- 26. Table: api_used_nonces (Proteksi Anti-Replay Attack Nonce HMAC-SHA256)
-- =====================================================================
CREATE TABLE IF NOT EXISTS `api_used_nonces` (
    `nonce` VARCHAR(80) NOT NULL PRIMARY KEY,
    `action_name` VARCHAR(60) NOT NULL DEFAULT '',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Catatan: Yard 3D & tabel kontainer dimulai dalam kondisi KOSONG (0 kontainer).
-- 108 slot presisi (A1-1..A12-3, B1-1..B6-3, C1-1..C18-3) diinisialisasi otomatis oleh api.php (ensureExtendedTables).



