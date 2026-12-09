        let SPEED = 1;
        const _st = window.setTimeout.bind(window);
        window.setTimeout = (fn, ms, ...a) => _st(fn, (ms || 0) / SPEED, ...a);

        // =====================================================================
        // PLB HMAC-SHA256 SIGNED JSON PAYLOAD SECURITY LAYER (matches api.php)
        // =====================================================================
        (function initPlbPayloadSecurity() {
            const K = [
                0x428a2f98, 0x71374491, 0xb5c0fbcf, 0xe9b5dba5, 0x3956c25b, 0x59f111f1, 0x923f82a4, 0xab1c5ed5,
                0xd807aa98, 0x12835b01, 0x243185be, 0x550c7dc3, 0x72be5d74, 0x80deb1fe, 0x9bdc06a7, 0xc19bf174,
                0xe49b69c1, 0xefbe4786, 0x0fc19dc6, 0x240ca1cc, 0x2de92c6f, 0x4a7484aa, 0x5cb0a9dc, 0x76f988da,
                0x983e5152, 0xa831c66d, 0xb00327c8, 0xbf597fc7, 0xc6e00bf3, 0xd5a79147, 0x06ca6351, 0x14292967,
                0x27b70a85, 0x2e1b2138, 0x4d2c6dfc, 0x53380d13, 0x650a7354, 0x766a0abb, 0x81c2c92e, 0x92722c85,
                0xa2bfe8a1, 0xa81a664b, 0xc24b8b70, 0xc76c51a3, 0xd192e819, 0xd6990624, 0xf40e3585, 0x106aa070,
                0x19a4c116, 0x1e376c08, 0x2748774c, 0x34b0bcb5, 0x391c0cb3, 0x4ed8aa4a, 0x5b9cca4f, 0x682e6ff3,
                0x748f82ee, 0x78a5636f, 0x84c87814, 0x8cc70208, 0x90befffa, 0xa4506ceb, 0xbef9a3f7, 0xc67178f2
            ];
            const rotr = (n, x) => (x >>> n) | (x << (32 - n));
            function sha256Bytes(bytes) {
                const l = bytes.length;
                const bitLenHi = Math.floor((l * 8) / 0x100000000);
                const bitLenLo = (l * 8) >>> 0;
                const padLen = ((l + 9) % 64 === 0) ? 0 : 64 - ((l + 9) % 64);
                const padded = new Uint8Array(l + 9 + padLen);
                padded.set(bytes, 0);
                padded[l] = 0x80;
                const dv = new DataView(padded.buffer);
                dv.setUint32(padded.length - 8, bitLenHi, false);
                dv.setUint32(padded.length - 4, bitLenLo, false);

                let h0 = 0x6a09e667, h1 = 0xbb67ae85, h2 = 0x3c6ef372, h3 = 0xa54ff53a;
                let h4 = 0x510e527f, h5 = 0x9b05688c, h6 = 0x1f83d9ab, h7 = 0x5be0cd19;
                const w = new Uint32Array(64);

                for (let off = 0; off < padded.length; off += 64) {
                    for (let i = 0; i < 16; i++) w[i] = dv.getUint32(off + i * 4, false);
                    for (let i = 16; i < 64; i++) {
                        const s0 = rotr(7, w[i - 15]) ^ rotr(18, w[i - 15]) ^ (w[i - 15] >>> 3);
                        const s1 = rotr(17, w[i - 2]) ^ rotr(19, w[i - 2]) ^ (w[i - 2] >>> 10);
                        w[i] = (w[i - 16] + s0 + w[i - 7] + s1) >>> 0;
                    }
                    let a = h0, b = h1, c = h2, d = h3, e = h4, f = h5, g = h6, h = h7;
                    for (let i = 0; i < 64; i++) {
                        const S1 = rotr(6, e) ^ rotr(11, e) ^ rotr(25, e);
                        const ch = (e & f) ^ ((~e) & g);
                        const temp1 = (h + S1 + ch + K[i] + w[i]) >>> 0;
                        const S0 = rotr(2, a) ^ rotr(13, a) ^ rotr(22, a);
                        const maj = (a & b) ^ (a & c) ^ (b & c);
                        const temp2 = (S0 + maj) >>> 0;
                        h = g; g = f; f = e; e = (d + temp1) >>> 0;
                        d = c; c = b; b = a; a = (temp1 + temp2) >>> 0;
                    }
                    h0 = (h0 + a) >>> 0; h1 = (h1 + b) >>> 0; h2 = (h2 + c) >>> 0; h3 = (h3 + d) >>> 0;
                    h4 = (h4 + e) >>> 0; h5 = (h5 + f) >>> 0; h6 = (h6 + g) >>> 0; h7 = (h7 + h) >>> 0;
                }
                const out = new Uint8Array(32);
                const outDv = new DataView(out.buffer);
                [h0, h1, h2, h3, h4, h5, h6, h7].forEach((val, idx) => outDv.setUint32(idx * 4, val, false));
                return out;
            }
            const enc = new TextEncoder();
            window.plbHmacSha256Hex = function (secret, message) {
                let keyBytes = enc.encode(String(secret));
                if (keyBytes.length > 64) keyBytes = sha256Bytes(keyBytes);
                const oPad = new Uint8Array(64);
                const iPad = new Uint8Array(64);
                for (let i = 0; i < 64; i++) {
                    const kb = i < keyBytes.length ? keyBytes[i] : 0;
                    oPad[i] = kb ^ 0x5c;
                    iPad[i] = kb ^ 0x36;
                }
                const msgBytes = enc.encode(String(message));
                const inner = new Uint8Array(64 + msgBytes.length);
                inner.set(iPad, 0);
                inner.set(msgBytes, 64);
                const innerHash = sha256Bytes(inner);
                const outer = new Uint8Array(64 + 32);
                outer.set(oPad, 0);
                outer.set(innerHash, 64);
                const digest = sha256Bytes(outer);
                return Array.from(digest).map(b => b.toString(16).padStart(2, '0')).join('');
            };
            window.plbCanonicalize = function (v) {
                if (v === null || v === undefined) return 'null';
                if (typeof v === 'boolean') return v ? 'true' : 'false';
                if (typeof v === 'number') return String(v);
                if (typeof v === 'string') return v;
                if (Array.isArray(v)) return '[' + v.map(window.plbCanonicalize).join(',') + ']';
                if (typeof v === 'object') {
                    const keys = Object.keys(v).filter(k => v[k] !== undefined).sort();
                    if (keys.length === 0) return '[]';
                    return '{' + keys.map(k => k + ':' + window.plbCanonicalize(v[k])).join(',') + '}';
                }
                return String(v);
            };
            window.plbGenerateHighEntropyNonce = function () {
                try {
                    if (window.crypto && typeof window.crypto.randomUUID === 'function') {
                        return 'NONCE-' + window.crypto.randomUUID().toUpperCase();
                    }
                    if (window.crypto && typeof window.crypto.getRandomValues === 'function') {
                        const arr = new Uint8Array(12);
                        window.crypto.getRandomValues(arr);
                        const hex = Array.from(arr).map(b => b.toString(16).padStart(2, '0')).join('').toUpperCase();
                        return 'NONCE-' + Date.now().toString(36).toUpperCase() + '-' + hex;
                    }
                } catch (e) {}
                return 'NONCE-' + Date.now().toString(36).toUpperCase() + '-' + Math.random().toString(36).slice(2, 10).toUpperCase() + Math.random().toString(36).slice(2, 6).toUpperCase();
            };
            window.plbWrapSecuredPayload = function (payloadObj, fixedMeta = null) {
                const cleanPayload = (payloadObj && typeof payloadObj === 'object') ? JSON.parse(JSON.stringify(payloadObj)) : {};
                const ts = (fixedMeta && fixedMeta.timestamp) ? fixedMeta.timestamp : new Date().toISOString();
                const nonce = (fixedMeta && fixedMeta.nonce) ? fixedMeta.nonce : window.plbGenerateHighEntropyNonce();
                const canonical = window.plbCanonicalize(cleanPayload) + '|' + ts + '|' + nonce;
                const sig = window.plbHmacSha256Hex('PLB-HMAC-2026-CEISA4-SECRET', canonical);
                const hdr = {
                    protocol: 'PLB-REST-H2H/1.0',
                    auth_scheme: 'HMAC-SHA256',
                    key_id: 'PLB-CEISA4-CLIENT',
                    timestamp: ts,
                    nonce: nonce,
                    signature: sig
                };
                if (fixedMeta && fixedMeta.channel) hdr.channel = fixedMeta.channel;
                if (fixedMeta && fixedMeta.source_system) hdr.source_system = fixedMeta.source_system;
                if (fixedMeta && fixedMeta.target_system) hdr.target_system = fixedMeta.target_system;
                return {
                    header: hdr,
                    payload: cleanPayload
                };
            };

            // Auto-wrap all POST JSON calls to api.php unless already wrapped
            const origFetch = window.fetch.bind(window);
            window.fetch = function (input, init) {
                try {
                    const urlStr = typeof input === 'string' ? input : (input && input.url ? input.url : '');
                    if (urlStr.includes('api.php') && init && String(init.method || 'GET').toUpperCase() === 'POST' && typeof init.body === 'string') {
                        const parsed = JSON.parse(init.body);
                        if (parsed && typeof parsed === 'object' && !(parsed.header && parsed.payload)) {
                            const wrapped = window.plbWrapSecuredPayload(parsed);
                            init = Object.assign({}, init, { body: JSON.stringify(wrapped) });
                        }
                    }
                } catch (e) {}
                return origFetch(input, init);
            };

            // Debounced Lucide Icon Updater (only runs if unrendered <i data-lucide> nodes exist)
            window._plbIconTimer = null;
            window.plbRefreshIcons = function () {
                if (window._plbIconTimer) return;
                window._plbIconTimer = setTimeout(() => {
                    window._plbIconTimer = null;
                    try {
                        if (window.lucide && typeof window.lucide.createIcons === 'function' && document.querySelector('i[data-lucide]')) {
                            window.lucide.createIcons({ attrs: { 'stroke-width': 1.75 } });
                        }
                    } catch (e) {}
                }, 40);
            };

            window.plbHighlightJson = function (el, dataOrStr) {
                if (!el) return;
                const rawStr = typeof dataOrStr === 'string' ? dataOrStr : JSON.stringify(dataOrStr, null, 2);
                const codeTarget = (el.tagName === 'PRE' && el.querySelector('code')) ? el.querySelector('code') : el;
                try {
                    if (window.hljs && typeof window.hljs.highlight === 'function') {
                        codeTarget.innerHTML = window.hljs.highlight(rawStr, { language: 'json' }).value;
                        codeTarget.classList.add('hljs', 'language-json');
                        return;
                    }
                } catch (e) {}
                codeTarget.textContent = rawStr;
            };

            window.plbExportExcel = function (rows, sheetName, fileName) {
                if (!Array.isArray(rows) || !rows.length) {
                    if (typeof window.plbNotify === 'function') window.plbNotify('Belum ada data di tabel untuk diekspor ke Excel (.xlsx).', 'warn');
                    return false;
                }
                if (typeof window.XLSX === 'undefined') {
                    if (typeof window.plbNotify === 'function') window.plbNotify('Library SheetJS (xlsx.full.min.js) belum dimuat.', 'error');
                    return false;
                }
                const ws = window.XLSX.utils.json_to_sheet(rows);
                const wb = window.XLSX.utils.book_new();
                window.XLSX.utils.book_append_sheet(wb, ws, String(sheetName || 'Data').slice(0, 31));
                window.XLSX.writeFile(wb, fileName || 'PLB_Export.xlsx');
                return true;
            };

            // Notyf Industrial Toast (Replaces blocking window.alert across entire PLB app)
            window._plbNotyfInstance = null;
            window.plbNotify = function (message, type = 'info') {
                const cleanMsg = String(message || '').replace(/^[\s]+/u).trim() || String(message || '');
                try {
                    if (typeof window.Notyf === 'function') {
                        if (!window._plbNotyfInstance) {
                            window._plbNotyfInstance = new window.Notyf({
                                duration: 4200,
                                dismissible: true,
                                ripple: false,
                                position: { x: 'right', y: 'top' },
                                types: [
                                    { type: 'success', background: '#198038', className: 'plb-toast-success', icon: false },
                                    { type: 'error',   background: '#DA1E28', className: 'plb-toast-error',   icon: false },
                                    { type: 'warn',    background: '#B28600', className: 'plb-toast-warn',    icon: false },
                                    { type: 'info',    background: '#1B4D63', className: 'plb-toast-info',    icon: false }
                                ]
                            });
                        }
                        const mappedType = ['success', 'error', 'warn', 'info'].includes(type) ? type : 'info';
                        window._plbNotyfInstance.open({ type: mappedType, message: cleanMsg });
                        return;
                    }
                } catch (e) {}
                console.log(`[PLB ${String(type).toUpperCase()}]`, cleanMsg);
            };

            // JsBarcode CODE128 Scannable Industrial Barcode Renderer
            window.plbRenderBarcode = function (svgElOrId, value, opts = {}) {
                const el = typeof svgElOrId === 'string' ? document.getElementById(svgElOrId) : svgElOrId;
                if (!el) return false;
                const cleanVal = String(value || 'PLB-EMPTY').replace(/[^\x20-\x7E]/g).trim() || 'PLB-EMPTY';
                if (typeof window.JsBarcode === 'function') {
                    try {
                        window.JsBarcode(el, cleanVal, Object.assign({
                            format: 'CODE128',
                            lineColor: '#1F1D1A',
                            background: '#FFFFFF',
                            width: 1.6,
                            height: 44,
                            displayValue: false,
                            margin: 4
                        }, opts));
                        return true;
                    } catch (e) {}
                }
                return false;
            };

            window.plbBarcodeDataUrl = function (value) {
                if (typeof window.JsBarcode !== 'function') return null;
                try {
                    const canvas = document.createElement('canvas');
                    const cleanVal = String(value || 'PLB-000').replace(/[^\x20-\x7E]/g).trim() || 'PLB-000';
                    window.JsBarcode(canvas, cleanVal, {
                        format: 'CODE128',
                        lineColor: '#1F1D1A',
                        background: '#FFFFFF',
                        width: 2,
                        height: 48,
                        displayValue: true,
                        font: 'monospace',
                        fontSize: 12,
                        margin: 6
                    });
                    return canvas.toDataURL('image/png');
                } catch (e) {
                    return null;
                }
            };

            // jsPDF + AutoTable Official PDF Generators (DJBC SPPB/NPE, ERP Invoice, Forensic Audit)
            window.plbExportPdfCustoms = function (docType = 'SPPB', containerNo = '') {
                if (!window.jspdf || typeof window.jspdf.jsPDF !== 'function') {
                    window.plbNotify('Library jsPDF belum dimuat.', 'error');
                    return false;
                }
                const db = window.INITIAL_DB_DATA || {};
                const isNpe = String(docType || '').toUpperCase() === 'NPE';
                const list = isNpe ? (db.outboundExports || []) : (db.inboundManifest || []);
                const item = (containerNo ? list.find(x => x.container_no === containerNo) : null)
                    || (isNpe ? (window.app && app.outboundData && app.outboundData.container_no ? app.outboundData : list[0]) : (window.app && app.activeInboundContainer ? app.activeInboundContainer : list[0]))
                    || null;
                if (!item || !item.container_no) {
                    window.plbNotify('Belum ada dokumen kepabeanan di database untuk dicetak ke PDF.', 'warn');
                    return false;
                }

                const { jsPDF } = window.jspdf;
                const doc = new jsPDF({ orientation: 'portrait', unit: 'mm', format: 'a4' });
                const nowStr = new Date().toLocaleString('id-ID') + ' WIB';
                const cNo = item.container_no;
                const regNo = isNpe ? (item.peb_number || '-') : (item.bc_document || item.bc_doc || '-');
                const clearanceNo = isNpe
                    ? ((item.npe_number && item.npe_number !== '-') ? item.npe_number : `NPE-${cNo}`)
                    : `SPPB-${regNo}`;
                const company = isNpe ? (item.exporter || '-') : (item.importer || '-');
                const npwp = item.npwp || '-';
                const declKg = Number(item.declared_weight_kg || 0);
                const actKg = Number(item.actual_weight_kg || declKg);
                const diffPct = declKg > 0 ? (((actKg - declKg) / declKg) * 100).toFixed(2) : '0.00';
                const usdVal = Number(isNpe ? (item.fob_usd || 0) : (item.cif_usd || 0));
                const idrVal = usdVal * 16000;
                const deferredTax = isNpe ? 0 : Math.round(idrVal * 0.185);
                const statusTxt = isNpe ? (item.npe_status || 'WAITING_NPE') : (item.ceisa_status || 'PENDING');

                // Header Kop DJBC (IBM Carbon Monochrome + Official Seal Line)
                doc.setFillColor(22, 22, 22);
                doc.rect(0, 0, 210, 28, 'F');
                doc.setTextColor(255, 255, 255);
                doc.setFont('helvetica', 'bold');
                doc.setFontSize(11);
                doc.text('KEMENTERIAN KEUANGAN REPUBLIK INDONESIA', 14, 10);
                doc.setFontSize(10);
                doc.text('DIREKTORAT JENDERAL BEA DAN CUKAI — KPU TIPE A TANJUNG PRIOK', 14, 16);
                doc.setFont('helvetica', 'normal');
                doc.setFontSize(8.5);
                doc.setTextColor(166, 200, 255);
                doc.text('CEISA 4.0 HOST-TO-HOST ELECTRONIC CLEARANCE DOCUMENT (PLB·TOS)', 14, 22);

                // Document Title
                doc.setTextColor(22, 22, 22);
                doc.setFont('helvetica', 'bold');
                doc.setFontSize(13);
                doc.text(isNpe ? 'NOTA PELAYANAN EKSPOR (NPE) — PEB BC 3.0' : 'SURAT PERSETUJUAN PENGELUARAN BARANG (SPPB) — BC 2.3 PLB', 14, 38);
                doc.setFont('courier', 'bold');
                doc.setFontSize(9.5);
                doc.setTextColor(15, 98, 254);
                doc.text(`NOMOR DOKUMEN: ${clearanceNo}   |   TANGGAL: ${nowStr}`, 14, 44);

                // Summary Table
                doc.autoTable({
                    startY: 49,
                    theme: 'grid',
                    headStyles: { fillColor: [22, 22, 22], textColor: [255, 255, 255], fontSize: 8.5 },
                    bodyStyles: { fontSize: 8.5, textColor: [22, 22, 22] },
                    head: [['Field Kepabeanan', 'Detail Terverifikasi Database MySQL (CEISA 4.0)']],
                    body: [
                        ['Nomor Kontainer (ISO 6346)', `${cNo}  (40FT / 2 TEU)`],
                        ['No. Aju / Dokumen Pabean', regNo],
                        [isNpe ? 'Eksportir / NPWP' : 'Importir / NPWP', `${company}  (${npwp})`],
                        ['Kapal & Rute', `${item.vessel_name || '-'}  —  ${isNpe ? ('PLB Jakarta -> ' + (item.destination_port || '-')) : ((item.origin_port || '-') + ' -> PLB Tanjung Priok')}`],
                        ['Komoditas & HS Code', `${item.commodity || '-'}  (HS: ${item.hs_code || '-'})`],
                        ['Berat Manifes vs Aktual', `${declKg.toLocaleString('id-ID')} KG vs ${actKg.toLocaleString('id-ID')} KG (Deviasi ${Number(diffPct) >= 0 ? '+' : ''}${diffPct}%)`],
                        ['ID E-Seal & Status', `${item.eseal_id || '-'}  [${item.eseal_status || '-'}]`],
                        ['Armada Truk TMS & Lot WMS', `${item.tms_truck_plate || item.tms_truck || '-'}  |  Lot: ${item.yard_slot || '-'}`],
                        ['Nilai Pabean (CIF/FOB)', `$${usdVal.toLocaleString('en-US')} (Rp ${idrVal.toLocaleString('id-ID')})`],
                        ['Fasilitas Perpajakan PLB', isNpe ? 'Bebas Bea Keluar (Ekspor PEB BC 3.0)' : `Pajak Impor Ditangguhkan PLB: Rp ${deferredTax.toLocaleString('id-ID')} (Rp 0 Kas)`],
                        ['Keputusan Jalur CEISA 4.0', statusTxt]
                    ]
                });

                const yEnd = (doc.lastAutoTable && doc.lastAutoTable.finalY) ? doc.lastAutoTable.finalY + 10 : 175;
                // Embed real scannable CODE128 Barcode
                const bcDataUrl = window.plbBarcodeDataUrl(`${cNo}-${item.eseal_id || 'ESEAL'}`);
                if (bcDataUrl) {
                    doc.addImage(bcDataUrl, 'PNG', 14, yEnd, 85, 22);
                }
                doc.setFont('courier', 'normal');
                doc.setFontSize(8);
                doc.setTextColor(82, 82, 82);
                doc.text('TANDA TANGAN ELEKTRONIK SAH DJBC — SHA-256 VERIFIED', 106, yEnd + 6);
                doc.text(`Container Key : ${cNo}`, 106, yEnd + 11);
                doc.text(`Audit Hash    : ${String(item.audit_hash || 'CEISA4-HMAC-VERIFIED').slice(0, 32)}`, 106, yEnd + 16);
                doc.text(`Dicetak oleh  : PLB·TOS Command Center (${nowStr})`, 106, yEnd + 21);

                const fname = `${isNpe ? 'NPE_BC30' : 'SPPB_BC23'}_${cNo}.pdf`;
                doc.save(fname);
                window.plbNotify(`Dokumen resmi PDF ${fname} berhasil diunduh.`, 'success');
                return true;
            };

            window.plbExportPdfInvoice = function (containerNo) {
                if (!window.jspdf || typeof window.jspdf.jsPDF !== 'function') {
                    window.plbNotify('Library jsPDF belum dimuat.', 'error');
                    return false;
                }
                const db = window.INITIAL_DB_DATA || {};
                const inv = (db.erpBilling || []).find(b => b.container_no === containerNo);
                if (!inv) {
                    window.plbNotify(`Invoice ERP untuk kontainer ${containerNo} tidak ditemukan.`, 'warn');
                    return false;
                }
                const { jsPDF } = window.jspdf;
                const doc = new jsPDF({ orientation: 'portrait', unit: 'mm', format: 'a4' });
                const fmtIdr = (v) => 'Rp ' + Number(v || 0).toLocaleString('id-ID');

                doc.setFillColor(22, 22, 22);
                doc.rect(0, 0, 210, 26, 'F');
                doc.setTextColor(255, 255, 255);
                doc.setFont('helvetica', 'bold');
                doc.setFontSize(13);
                doc.text('PLB·TOS — INVOICE BILLING LOGISTIK ERP', 14, 12);
                doc.setFont('courier', 'normal');
                doc.setFontSize(8.5);
                doc.setTextColor(166, 200, 255);
                doc.text(`NO. INVOICE: ${inv.invoice_no}   |   STATUS: ${inv.payment_status}   |   CEISA: ${inv.ceisa_submission_status}`, 14, 19);

                doc.setTextColor(22, 22, 22);
                doc.setFont('helvetica', 'bold');
                doc.setFontSize(10);
                doc.text(`Ditagihkan Kepada : ${inv.company_name}`, 14, 36);
                doc.setFont('courier', 'normal');
                doc.setFontSize(9);
                doc.text(`Kontainer         : ${inv.container_no} (${inv.flow_type})`, 14, 42);
                doc.text(`Tanggal Cetak     : ${new Date().toLocaleString('id-ID')} WIB`, 14, 48);

                doc.autoTable({
                    startY: 54,
                    theme: 'grid',
                    headStyles: { fillColor: [22, 22, 22], textColor: [255, 255, 255], fontSize: 9 },
                    bodyStyles: { fontSize: 9, textColor: [22, 22, 22] },
                    columnStyles: { 2: { halign: 'right', font: 'courier', fontStyle: 'bold' } },
                    head: [['Komponen Biaya', 'Sumber Sistem', 'Nominal (IDR)']],
                    body: [
                        ['Terminal Handling Charge (THC 40FT)', 'WMS', fmtIdr(inv.thc_handling_idr)],
                        ['Sewa Lapangan Penumpukan (Yard Storage)', 'WMS', fmtIdr(inv.yard_storage_idr)],
                        ['Surcharge Pemeriksaan Karantina Blok B', 'WMS / CEISA', fmtIdr(inv.quarantine_surcharge_idr)],
                        ['Jasa Angkutan Armada Truk (Internal / Eksternal)', 'TMS', fmtIdr(inv.tms_trucking_idr)],
                        ['PNBP Jasa Kepabeanan CEISA 4.0', 'ERP -> CEISA', fmtIdr(inv.customs_pnbp_idr)],
                        ['TOTAL TAGIHAN KAS (TIDAK TERMASUK PAJAK TANGGUH)', 'ERP', fmtIdr(inv.total_idr)]
                    ]
                });

                const yAfter = (doc.lastAutoTable && doc.lastAutoTable.finalY) ? doc.lastAutoTable.finalY + 8 : 130;
                doc.setFillColor(237, 245, 255);
                doc.setDrawColor(166, 200, 255);
                doc.rect(14, yAfter, 182, 18, 'FD');
                doc.setFont('helvetica', 'bold');
                doc.setFontSize(9);
                doc.setTextColor(0, 67, 206);
                doc.text('CATATAN FASILITAS PENANGGUHAN PAJAK PLB (BC 2.3):', 18, yAfter + 6);
                doc.setFont('helvetica', 'normal');
                doc.setFontSize(8.5);
                doc.setTextColor(22, 22, 22);
                doc.text(`Pajak Impor Ditangguhkan (BM 5% + PPN 11% + PPh 22 2.5%): ${fmtIdr(inv.deferred_tax_idr)} — Rp 0 Kas (Tidak masuk tagihan di atas).`, 18, yAfter + 13);

                const bcUrl = window.plbBarcodeDataUrl(`${inv.invoice_no}-${inv.container_no}`);
                if (bcUrl) doc.addImage(bcUrl, 'PNG', 14, yAfter + 24, 82, 20);

                const fname = `Invoice_${inv.invoice_no}_${inv.container_no}.pdf`;
                doc.save(fname);
                window.plbNotify(`Invoice PDF ${fname} berhasil diunduh.`, 'success');
                return true;
            };

            window.plbExportPdfAudit = function () {
                if (!window.jspdf || typeof window.jspdf.jsPDF !== 'function') {
                    window.plbNotify('Library jsPDF belum dimuat.', 'error');
                    return false;
                }
                const db = window.INITIAL_DB_DATA || {};
                const audits = db.auditTrail || [];
                if (!audits.length) {
                    window.plbNotify('Belum ada entri audit forensik di database untuk diekspor ke PDF.', 'warn');
                    return false;
                }
                const { jsPDF } = window.jspdf;
                const doc = new jsPDF({ orientation: 'landscape', unit: 'mm', format: 'a4' });
                doc.setFillColor(22, 22, 22);
                doc.rect(0, 0, 297, 22, 'F');
                doc.setTextColor(255, 255, 255);
                doc.setFont('helvetica', 'bold');
                doc.setFontSize(12);
                doc.text('PLB·TOS — IMMUTABLE FORENSIC AUDIT TRAIL (SHA-256 VERIFIED)', 14, 11);
                doc.setFont('courier', 'normal');
                doc.setFontSize(8);
                doc.setTextColor(167, 240, 186);
                doc.text(`WAKTU CETAK: ${new Date().toLocaleString('id-ID')} WIB   |   TOTAL RECORD: ${audits.length}   |   OTORITAS: DJBC CEISA 4.0`, 14, 17);

                doc.autoTable({
                    startY: 27,
                    theme: 'grid',
                    headStyles: { fillColor: [22, 22, 22], textColor: [255, 255, 255], fontSize: 8 },
                    bodyStyles: { fontSize: 7.5, textColor: [22, 22, 22] },
                    head: [['Timestamp', 'Kontainer', 'Aktor', 'Severity', 'Aksi', 'Detail Forensik']],
                    body: audits.slice(0, 100).map(a => [
                        a.ts || a.created_at || '-',
                        a.container_no || '-',
                        a.actor || 'SYSTEM',
                        String(a.severity || 'INFO').toUpperCase(),
                        a.action || '-',
                        String(a.detail || '-').slice(0, 120)
                    ])
                });

                const fname = `PLB_Forensic_Audit_${new Date().toISOString().slice(0, 10)}.pdf`;
                doc.save(fname);
                window.plbNotify(`Laporan Audit PDF ${fname} (${Math.min(audits.length, 100)} entri) berhasil diunduh.`, 'success');
                return true;
            };

            // =====================================================================
            // MERMAID.JS — INTERACTIVE 4-SYSTEM UML SEQUENCE DIAGRAM ENGINE
            // =====================================================================
            window._plbMermaidInited = false;
            window._plbMermaidZoomState = {};

            window.plbGetMermaidDefinitions = function () {
                return {
                    'erp-mermaid-canvas': `sequenceDiagram
    autonumber
    participant ERP as ERP (Billing & Gateway)
    participant CEISA as CEISA 4.0 (DJBC)
    participant WMS as WMS (Yard 108-Lot)
    participant WCS as WCS (MHE / PLC)
    participant TMS as TMS (Armada Truk)

    Note over ERP,CEISA: Kanal B2B (2) — HMAC-SHA256 + Anti-Replay Nonce + BCP 202
    ERP->>CEISA: POST BC 2.3 / PEB 3.0 + PNBP + Pajak Tangguh PLB 18.5%
    alt Jalur Hijau (Deviasi <= 5%)
        CEISA-->>ERP: HTTP 200 OK (SPPB Hijau / NPE Terbit)
        ERP->>WMS: Otorisasi Rilis Lot & Clearance Pabean
    else Jalur Merah (Deviasi > 5% / Hold)
        CEISA-->>ERP: HTTP 422 HOLD (+Surcharge Karantina Rp 750rb)
        ERP->>WMS: Perintah Relokasi Paksa ke Blok B (HOLD_MERAH)
    end
    WMS->>WCS: PLC Instruction (OPC-UA / Modbus / MQTT) {lot, x, y, z}
    WCS-->>WMS: MHE ACK_DONE (STS / RTG / RFID / Weighbridge / E-Seal)
    Note over CEISA,TMS: Batas Domain Ketat — CEISA DILARANG memerintah WCS/TMS langsung!
    WMS->>TMS: Kanal B2B (1) — SPK Dispatch (INTERNAL_YARD / EXTERNAL_TMS) + Lot X/Y/Z
    TMS-->>WMS: Konfirmasi Armada Ditugaskan & Trip Selesai
    TMS-->>ERP: Laporan Biaya Trucking (Idempotent Billing -> erp_billing)`,

                    'poc-mermaid-canvas': `sequenceDiagram
    autonumber
    participant WMS as WMS (Lot 108)
    participant WCS as WCS (MHE/PLC)
    participant TMS as TMS (Armada)
    participant ERP as ERP (Billing)
    participant CEISA as CEISA 4.0 (DJBC)

    rect rgb(237, 245, 255)
        Note over WMS,ERP: KANAL 1 — POST api.php?action=exchange_wms_to_tms
        WMS->>TMS: Signed JSON (container_info + wms_slot + tms_request)
        alt HMAC Valid & Nonce Fresh & Kategori Cocok
            WMS->>WCS: PLC Crane Command (RTG / STS OPC-UA) {x, y, z}
            WCS-->>WMS: ACK_DONE (3D Twin Synchronized)
            TMS-->>WMS: HTTP 200 OK (SPK Terbit & Slot/3D Tersinkron)
            TMS-->>ERP: HOP 2 — Update Biaya Trucking (erp_billing)
        else Tamper / Replay Nonce / Salah Kategori
            TMS-->>WMS: HTTP 403 (HMAC/Replay) atau HTTP 422 (Mismatch)
        end
    end

    rect rgb(252, 244, 214)
        Note over ERP,CEISA: KANAL 2 — POST api.php?action=exchange_erp_to_ceisa
        ERP->>CEISA: Signed JSON (Dokumen Pabean + CIF/FOB + Deferred Tax)
        CEISA-->>ERP: HOP 2 — SPPB Hijau (200) / Merah (422) / Surge BCP (202) / 503
        ERP->>WMS: HOP 3 — Sinkron Status Clearance / Relokasi Blok B
    end` };
            };

            window.plbRenderMermaidDiagrams = async function (onlyTargetId = '') {
                if (typeof window.mermaid === 'undefined') return;
                if (!window._plbMermaidInited) {
                    window.mermaid.initialize({
                        startOnLoad: false,
                        securityLevel: 'loose',
                        theme: 'base',
                        themeVariables: {
                            fontFamily: 'IBM Plex Sans, sans-serif',
                            fontSize: '12px',
                            primaryColor: '#E6F0F4',
                            primaryTextColor: '#1F1D1A',
                            primaryBorderColor: '#1B4D63',
                            lineColor: '#393939',
                            secondaryColor: '#F4EFE6',
                            tertiaryColor: '#FFFFFF',
                            actorBkg: '#E6F0F4',
                            actorBorder: '#1B4D63',
                            actorTextColor: '#1F1D1A',
                            actorLineColor: '#8D8D8D',
                            signalColor: '#1F1D1A',
                            signalTextColor: '#1F1D1A',
                            noteBkgColor: '#F4EFE6',
                            noteBorderColor: '#C6C6C6',
                            noteTextColor: '#1F1D1A',
                            labelBoxBkgColor: '#FFFFFF',
                            labelBoxBorderColor: '#C6C6C6',
                            labelTextColor: '#1F1D1A' },
                        sequence: {
                            mirrorActors: false,
                            actorMargin: 45,
                            messageMargin: 32,
                            boxMargin: 8,
                            useMaxWidth: true
                        }
                    });
                    window._plbMermaidInited = true;
                }

                const defs = window.plbGetMermaidDefinitions();
                const keys = onlyTargetId ? [onlyTargetId] : Object.keys(defs);
                for (const id of keys) {
                    const el = document.getElementById(id);
                    const def = defs[id];
                    if (!el || !def) continue;
                    // Skip hidden containers so Mermaid never measures 0x0 width
                    if (el.offsetParent === null) continue;
                    if (el.dataset.mermaidRendered === '1' && el.querySelector('svg')) continue;
                    if (el.dataset.mermaidRendering === '1') continue;
                    el.dataset.mermaidRendering = '1';
                    try {
                        const renderId = 'mmd-' + id + '-' + Date.now() + '-' + Math.floor(Math.random() * 1000);
                        const out = await window.mermaid.render(renderId, def);
                        el.innerHTML = out.svg || '';
                        el.dataset.mermaidRendered = '1';
                        window._plbMermaidZoomState[id] = window._plbMermaidZoomState[id] || 1;
                        el.style.transform = `scale(${window._plbMermaidZoomState[id]})`;
                    } catch (e) {
                        console.error('Mermaid render error:', e);
                    } finally {
                        delete el.dataset.mermaidRendering;
                    }
                }
            };

            window.plbZoomMermaid = function (canvasId, delta) {
                const el = document.getElementById(canvasId);
                if (!el) return;
                let z = window._plbMermaidZoomState[canvasId] || 1;
                z = (delta === 0) ? 1 : Math.max(0.65, Math.min(1.6, Number((z + delta).toFixed(2))));
                window._plbMermaidZoomState[canvasId] = z;
                el.style.transform = `scale(${z})`;
                const lbl = document.getElementById(canvasId + '-zoom');
                if (lbl) lbl.textContent = Math.round(z * 100) + '%';
            };

            // =====================================================================
            // DRIVER.JS — DETAILED 19-STEP PRESENTER PLAYBOOK TOUR
            // Supports Pause (Stop Sementara), Resume (Lanjutkan), & Reset Demo
            // =====================================================================
            window._plbTourState = {
                driverObj: null,
                active: false,
                paused: false,
                currentIndex: 0
            };

            window.plbGetActiveExceptions = function (db) {
                const data = db || window.INITIAL_DB_DATA || {};
                const list = [];
                const sum = data.summary || {};

                // 1. Yard Opname Freeze Active
                if (data.yardOpnameFreeze || sum.yardOpnameFreeze) {
                    list.push({
                        code: 'OPNAME_FREEZE',
                        severity: 'MEDIUM',
                        title: 'Yard Stock Opname Freeze Aktif (HTTP 423 Gate Terkunci)',
                        detail: 'Aktivitas Inbound/Outbound/Gate ditahan sementara hingga Audit Fisik Stok Yard selesai.',
                        page: 'operasional',
                        subOpsTab: 'yard' });
                }

                // 2. Quarantined DLQ Items (HTTP 403/422/503)
                const dlqRows = Array.isArray(data.integrationDlq) ? data.integrationDlq : [];
                const quarRows = dlqRows.filter(d => d.status === 'QUARANTINED');
                if (quarRows.length > 0) {
                    const top = quarRows[0];
                    list.push({
                        code: top.dlq_code || 'DLQ_QUARANTINE',
                        severity: 'CRITICAL',
                        title: `${quarRows.length} Paket Gagal di Dead Letter Queue (${top.error_code})`,
                        detail: `Terakhir: [${top.container_no}] jalur ${top.channel} HTTP ${top.http_status}. Siap diperbaiki & di-replay.`,
                        page: 'poc',
                        subPocChannel: 'DLQ' });
                }

                // 3. BCP Store-and-Forward Buffer (HTTP 202 BUFFERED)
                const bcpRows = dlqRows.filter(d => d.status === 'BUFFERED');
                if (bcpRows.length > 0) {
                    list.push({
                        code: 'BCP_BUFFERED',
                        severity: 'MEDIUM',
                        title: `${bcpRows.length} Paket Tertahan di BCP Store-and-Forward (202 BUFFERED)`,
                        detail: `Mode jaringan ${data.networkSimMode || 'OFFLINE_BCP'} menahan paket aman agar zero-loss. Klik Flush saat jaringan pulih.`,
                        page: 'poc',
                        subPocChannel: 'DLQ' });
                }

                // 4. AI Agent Pending HITL Approval
                const aiRuns = Array.isArray(data.aiAgentRuns) ? data.aiAgentRuns : [];
                const pendingHitl = aiRuns.filter(r => r.status === 'AWAITING_HITL');
                if (pendingHitl.length > 0) {
                    const h = pendingHitl[0];
                    list.push({
                        code: h.run_code || 'AI_HITL',
                        severity: 'HIGH',
                        title: `${pendingHitl.length} Keputusan AI Agent Menunggu Persetujuan Manajer (HITL)`,
                        detail: h.hitl_reason || `Permintaan AI untuk [${h.container_no || 'GLOBAL'}] tertahan Guardrail.`,
                        page: 'ai' });
                }

                // 5. E-Seal Tamper Alerts
                const inb = data.inboundManifest || [];
                const out = data.outboundExports || [];
                const tampered = [...inb, ...out].filter(c => String(c.eseal_status || '').toUpperCase().includes('TAMPER'));
                if (tampered.length > 0) {
                    list.push({
                        code: tampered[0].container_no || 'ESEAL_TAMPER',
                        severity: 'CRITICAL',
                        title: `Segel Elektronik E-Seal Tampered (${tampered.length} Kontainer)`,
                        detail: `Kontainer [${tampered[0].container_no}] memicu peringatan integritas segel GPS JT701!`,
                        page: 'security',
                        subSecTab: 'telemetry' });
                }

                // 6. Customs Jalur Merah / API_ERROR / Hold
                const redCustom = [
                    ...inb.filter(i => ['JALUR_MERAH', 'API_ERROR'].includes(String(i.ceisa_status || '').toUpperCase())),
                    ...out.filter(o => ['HOLD', 'REJECTED'].includes(String(o.npe_status || '').toUpperCase()))
                ];
                if (redCustom.length > 0) {
                    const rc = redCustom[0];
                    const st = rc.ceisa_status || rc.npe_status || 'HOLD';
                    list.push({
                        code: rc.container_no,
                        severity: st === 'API_ERROR' ? 'CRITICAL' : 'HIGH',
                        title: `Status Pabean ${st} pada ${redCustom.length} Kontainer`,
                        detail: `[${rc.container_no}] menunggu pemeriksaan fisik Blok B, re-evaluasi CEISA, atau Override Darurat.`,
                        page: st === 'API_ERROR' ? 'poc' : 'customs',
                        subPocChannel: st === 'API_ERROR' ? 'DLQ' : undefined
                    });
                }

                return list;
            };

            window.plbExecuteExceptionAction = function (idx) {
                const list = window.plbGetActiveExceptions(window.INITIAL_DB_DATA || {});
                const ex = list[idx] || list[0];
                if (!ex) return;
                if (window.app && typeof app.switchPage === 'function') app.switchPage(ex.page || 'dashboard');
                if (ex.subOpsTab && typeof switchOpsTab === 'function') setTimeout(() => switchOpsTab(ex.subOpsTab), 60);
                if (ex.subPocChannel && typeof pocSwitchChannel === 'function') setTimeout(() => pocSwitchChannel(ex.subPocChannel), 60);
                if (ex.subSecTab && typeof switchSecTab === 'function') setTimeout(() => switchSecTab(ex.subSecTab), 60);
            };

            window.plbGetTourStepsCatalog = function () {
                return [
                    {
                        page: 'dashboard',
                        element: '#dash-benchmark-strip',
                        title: '1/25 · Overview Eksekutif & 6 Port KPI Benchmarks',
                        desc: `<div class="plb-tour-tag">MODUL 1A · OVERVIEW &amp; KPI TERMINAL</div> <p>Panel atas menampilkan <b>6 KPI Operasional MySQL</b> serta <b>6 Benchmark Terminal Kelas Dunia</b>: <b>OTIF ≥ 95%</b>, <b>YOR &lt; 80%</b>, <b>TTT &lt; 45 mnt</b>, <b>Forecast MAPE 5,43%</b>, <b>Cycle Time Saving -74,3%</b>, dan <b>Pajak Tangguh PLB 18,5%</b>.</p> <div class="plb-tour-tip"><b>Kontrol presenter:</b> Klik <b>Jeda</b> kapan saja untuk demo langsung, lalu klik <b>Lanjutkan</b> atau <b>Reset</b>.</div>`,
                        side: 'bottom' },
                    {
                        page: 'dashboard',
                        element: '#dash-forecast-analytics',
                        title: '2/25 · Analitik Kuantitatif Forecast (MAE/MAPE) & Cycle Time',
                        desc: `<div class="plb-tour-tag">MODUL 1B · PERAMALAN KUANTITATIF</div> <p>Menampilkan grafik <b>Forecast vs Aktual 14 Periode</b> Tanjung Priok–Marunda (<b>MAE 1,57 TEU</b> · <b>MAPE 5,43% &lt; 10%</b>) beserta perbandingan waktu tunggu manual (72 jam) vs digital PLB (18,5 jam = <b>hemat 74,3%</b>).</p>`,
                        side: 'top' },
                    {
                        page: 'dashboard',
                        element: '#dash-exception-center',
                        title: '3/25 · Exception Command Center ("Jika Terjadi Sesuatu")',
                        desc: `<div class="plb-tour-tag">MODUL 1C · DETEKSI INSIDEN AKTIF</div> <p>Menyatukan seluruh anomali aktif: <b>Jalur Merah Blok B</b>, <b>Paket Gagal DLQ</b>, <b>BCP Buffer 202</b>, <b>E-Seal Tamper</b>, <b>HITL AI Agent</b>, dan <b>Stock Opname Freeze</b> lengkap dengan tombol lompat 1-klik ke panel perbaikan.</p>`,
                        side: 'bottom' },
                    {
                        page: 'input',
                        subInputTab: 'INBOUND',
                        element: '#inb-f-container',
                        title: '4/25 · Registrasi Kargo SSoT, ISO 6346 & Preset Normal vs Ditolak',
                        desc: `<div class="plb-tour-tag">MODUL 2A · REGISTRASI &amp; SKENARIO UJI</div> <p>Input satu kali (Zero Re-Entry SSoT) untuk <b>Inbound BC 2.3</b> atau <b>Outbound PEB BC 3.0</b> dengan validasi <i>check-digit</i> <b>ISO 6346</b> serta tombol preset <b>Normal</b> maupun <b>4 Skenario Ditolak</b> (Deviasi Berat &gt;5%, Jalur Merah, Dokumen Ditolak, Sabotase E-Seal).</p>`,
                        side: 'bottom' },
                    {
                        page: 'input',
                        subInputTab: 'INBOUND',
                        element: '#btn-input-seed-realistic',
                        title: '5/25 · Muat Skenario Terminal Aktif (Multi-Kontainer)',
                        desc: `<div class="plb-tour-tag">MODUL 2B · AKUMULASI YARD REALISTIS</div> <p>Klik <b>Muat Skenario Aktif</b> untuk mengisi terminal secara instan dengan <b>6 kontainer terparkir di Yard</b> (Blok A: 2, Karantina Blok B: 1, Blok C Siap Muat: 3), <b>2 antrean bongkar di dek kapal impor</b>, dan <b>1 kontainer ekspor baru</b> agar demo langsung hidup.</p>`,
                        side: 'bottom' },
                    {
                        page: '3d',
                        element: '#hud-yard-count',
                        title: '6/25 · Live Yard 3D Digital Twin & Telemetry Bar',
                        desc: `<div class="plb-tour-tag">MODUL 3A · DIGITAL TWIN THREE.JS</div> <p>Kanvas 3D memvisualisasikan <b>108 slot presisi</b> (Blok A/B/C × 3 Tier), <b>6 RTG</b>, <b>2 STS</b>, antrean <b>Dek Impor</b>, serta <b>8 slot kapal ekspor</b> yang sinkron 1:1 dengan MySQL.</p>`,
                        side: 'bottom' },
                    {
                        page: '3d',
                        element: '#sel-vessel-target-capacity',
                        title: '7/25 · Aturan Multi-Kontainer & Kapal Berlayar Saat Penuh',
                        desc: `<div class="plb-tour-tag">MODUL 3B · ATURAN MANIFEST KAPAL</div> <p>Pilih target manifest penuh kapal (<b>Target 4 Slot</b> untuk demo cepat atau <b>Target 8 Slot</b> penuh). Kontainer ekspor terakumulasi di Blok C lalu dimuat bertahap; tombol <b>Berangkatkan Kapal</b> baru terbuka penuh setelah target slot tercapai (mencegah kapal berangkat kosong).</p>`,
                        side: 'bottom' },
                    {
                        page: '3d',
                        element: '#chk-guided-crosspage',
                        title: '8/25 · Mode Pandu Departemen (Opsi B) & Alur 5-Tahap Inbound',
                        desc: `<div class="plb-tour-tag">MODUL 3C · HANDOFF LINTAS DEPARTEMEN</div> <p>Saat aktif, klik keputusan di 3D akan mengarahkan presenter ke halaman departemen asli (WMS, CEISA 4.0, Audit Keamanan, ERP) dengan banner pandu di atas lalu <b>otomatis kembali memutar animasi 3D</b>. Pada Inbound, kapal tetap bersandar untuk membongkar kontainer beruntun ke Bonded Yard Blok A/B.</p>`,
                        side: 'left' },
                    {
                        page: '3d',
                        element: '#btn-mode-outbound',
                        title: '9/25 · Alur 5-Tahap Outbound (Staging Blok C → Kapal Penuh)',
                        desc: `<div class="plb-tour-tag">MODUL 3D · SIMULASI OUTBOUND EKSPOR</div> <p><b>1)</b> Gate-In PEB → <b>2)</b> Parkir Staging Blok C → <b>3)</b> Terbit NPE → <b>4)</b> Kunci E-Seal JT701 (berhenti parkir di Blok C, tidak langsung lari ke kapal) → <b>5)</b> Muat slot dek kapal bertahap hingga manifest penuh, baru berlayar.</p>`,
                        side: 'left' },
                    {
                        page: 'operasional',
                        subOpsTab: 'yard',
                        element: '#ops-yard-opname-card',
                        title: '10/25 · SOP Stock Opname Freeze (HTTP 423) & Paritas 1:1',
                        desc: `<div class="plb-tour-tag">MODUL 4A · KONTROL AUDIT FISIK</div> <p>Aktifkan <b>Freeze In/Out Opname</b> untuk mengunci mutasi Gate maupun perintah WCS PLC (<code>HTTP 423</code>) selama audit fisik, lalu terbitkan sertifikat paritas 1:1 SHA-256.</p>`,
                        side: 'bottom' },
                    {
                        page: 'operasional',
                        subOpsTab: 'yard',
                        element: '#yard-grid-blok-a',
                        title: '11/25 · Peta Yard 2D 108-Lot (Blok A/B/C, YOR & LIFO)',
                        desc: `<div class="plb-tour-tag">MODUL 4B · WMS GRAVITASI 3-TIER</div> <p>Menampilkan peta 108 slot secara real-time dengan batas <b>YOR &lt; 80%</b>, penegakan gravitasi 3-tier, dan proteksi <b>LIFO</b>. Klik lot terisi untuk langsung membidik kamera 3D.</p>`,
                        side: 'top' },
                    {
                        page: 'operasional',
                        subOpsTab: 'wcs',
                        element: '#ops-content-wcs',
                        title: '12/25 · WCS · MHE & PLC Control (11 Unit Alat Lapangan)',
                        desc: `<div class="plb-tour-tag">MODUL 4C · WAREHOUSE CONTROL SYSTEM</div> <p>Memantau 11 unit fisik (<b>2 STS, 6 RTG, RFID Gate, Weighbridge 60T, Gateway E-Seal</b>) via protokol <b>OPC-UA, MQTT-TLS, &amp; Modbus-TCP</b> lengkap dengan koordinat 3D <code>{x, y, z}</code> serta uji perintah PLC (yang ikut terblokir HTTP 423 saat Opname).</p>`,
                        side: 'top' },
                    {
                        page: 'operasional',
                        subOpsTab: 'tms',
                        element: '#ops-content-tms',
                        title: '13/25 · TMS Armada (Internal vs Eksternal) & Ekspor Excel',
                        desc: `<div class="plb-tour-tag">MODUL 4D · TMS DISPATCH &amp; 3PL</div> <p>Pemisahan ketat <code>INTERNAL_YARD</code> (shuttle dermaga) vs <code>EXTERNAL_TMS</code> (jalan raya tol), kontrak 3PL cadangan, dan ekspor SPK ke Excel (<code>.xlsx</code>).</p>`,
                        side: 'top' },
                    {
                        page: 'erp',
                        element: '#erp-kpi-deferred-tax',
                        title: '14/25 · ERP Billing: Tagihan Kas vs Pajak Tangguh PLB 18,5%',
                        desc: `<div class="plb-tour-tag">MODUL 5A · ARUS KAS &amp; PAJAK PLB</div> <p>Memisahkan <b>Tagihan Kas Operasional</b> (THC + Yard + Karantina + TMS + PNBP) dari <b>Penangguhan Pajak PLB 18,5%</b> (BM 5% + PPN 11% + PPh 22 2,5% = <b>Rp 0 Kas</b> selama ditimbun di PLB).</p>`,
                        side: 'bottom' },
                    {
                        page: 'erp',
                        element: '#erp-financial-roi-card',
                        title: '15/25 · Kelayakan Finansial: CAPEX Rp 485 Jt, Payback & ROI',
                        desc: `<div class="plb-tour-tag">MODUL 5B · ANALISIS CAPEX / OPEX / ROI</div> <p>Menyajikan rincian investasi perangkat keras &amp; perangkat lunak (<b>CAPEX Rp 485 Jt</b>, OPEX Rp 24,5 Jt/bln, Net Benefit <b>Rp 61,5 Jt/bln</b>) dengan <b>Payback Period 7,9 bulan</b>, <b>ROI Tahun-1 +52,2%</b>, dan <b>ROI 3 Tahun +356,5%</b>.</p>`,
                        side: 'top' },
                    {
                        page: 'erp',
                        element: '#erp-sequence-card',
                        title: '16/25 · Diagram Sequence UML 5 Sistem Terintegrasi',
                        desc: `<div class="plb-tour-tag">MODUL 5C · ARSITEKTUR 5 SISTEM</div> <p>Membuktikan alur resmi <b>ERP ↔ CEISA 4.0 → ERP → WMS → WCS (PLC) → TMS → ERP</b> secara visual dengan zoom interaktif tanpa overlap tanggung jawab.</p>`,
                        side: 'top' },
                    {
                        page: 'erp',
                        element: '#erp-ledger-badge',
                        title: '17/25 · Ledger Invoice ERP: Pelunasan, Excel & Cetak PDF',
                        desc: `<div class="plb-tour-tag">MODUL 5D · DOKUMEN KEUANGAN</div> <p>Invoice idempoten per kontainer lengkap dengan tombol <b>Lunasi</b>, <b>Kirim CEISA</b>, cetak <b>Invoice PDF</b>, dan ekspor seluruh buku besar ke Excel (<code>.xlsx</code>).</p>`,
                        side: 'bottom' },
                    {
                        page: 'customs',
                        element: '#btn-customs-download-pdf',
                        title: '18/25 · Meja Pabean CEISA 4.0 & Unduh Resmi SPPB/NPE PDF',
                        desc: `<div class="plb-tour-tag">MODUL 6 · KEPABEANAN DJBC</div> <p>Inspeksi dokumen <b>BC 2.3</b> &amp; <b>PEB BC 3.0</b>, validasi deviasi timbangan &lt; 5%, tombol keputusan langsung (<b>Terbitkan SPPB/NPE</b>, <b>Tahan Jalur Merah</b>, <b>Tolak</b>), serta unduh PDF resmi ber-Barcode CODE128.</p>`,
                        side: 'bottom' },
                    {
                        page: 'poc',
                        subPocChannel: 'WMS_TMS',
                        element: '#ex-wt-req-pre',
                        title: '19/25 · Gateway JSON B2B: HMAC-SHA256 & Anti-Replay',
                        desc: `<div class="plb-tour-tag">MODUL 7A · KEAMANAN INTEGRASI API</div> <p>Setiap amplop JSON diverifikasi signature <b>HMAC-SHA256</b>, UTC Timestamp (±300 dtk), dan Nonce Anti-Replay. Uji langsung skenario <b>200 OK</b>, <b>422</b>, <b>403 Tamper</b>, &amp; <b>403 Replay Attack</b>.</p>`,
                        side: 'top' },
                    {
                        page: 'poc',
                        subPocChannel: 'DLQ',
                        element: '#poc-chtab-dlq',
                        title: '20/25 · Ketahanan Sistem: BCP 5-Paket Surge (202), Flush & DLQ',
                        desc: `<div class="plb-tour-tag">MODUL 7B · BUSINESS CONTINUITY PLAN</div> <p>Uji lonjakan <b>5-Paket Surge Burst</b> saat koneksi CEISA terputus (<b>5× HTTP 202 BUFFERED</b>) lalu klik <b>Flush BCP Buffer</b> untuk pemulihan tanpa kehilangan 1 paket pun, ditambah antrean <b>Dead Letter Queue (DLQ)</b> &amp; <b>Manual Override</b>.</p>`,
                        side: 'bottom' },
                    {
                        page: 'poc',
                        subPocChannel: 'LEGACY_5STAGE',
                        element: '#poc-barcode-svg',
                        title: '21/25 · Barcode CODE128 Scannable & Diagram UML B2B',
                        desc: `<div class="plb-tour-tag">MODUL 7C · IDENTITAS FISIK-DIGITAL</div> <p>Menghasilkan kartu identitas kontainer dengan <b>Barcode CODE128</b> yang dapat langsung dipindai kamera ponsel untuk memverifikasi kesesuaian data lapangan.</p>`,
                        side: 'top' },
                    {
                        page: 'security',
                        subSecTab: 'telemetry',
                        element: '#sec-geofence-map',
                        title: '22/25 · Audit Keamanan: E-Seal JT701, GIS Leaflet & Matriks BCP',
                        desc: `<div class="plb-tour-tag">MODUL 8 · KEAMANAN &amp; GEOFENCING</div> <p>Kontrol buka/kunci/sabotase <b>E-Seal JT701</b>, pemantauan koridor <b>Priok – Koja – Marunda</b> (±50m) di peta Leaflet, matriks <b>7 Poin Mitigasi BCP</b>, dan ekspor laporan Audit PDF SHA-256.</p>`,
                        side: 'top' },
                    {
                        page: 'ai',
                        subAiMode: 'react',
                        element: '#btn-ai-toggle-config',
                        title: '23/25 · AI Agent: Multi-LLM (Gemini / Groq / Ollama) & Policy',
                        desc: `<div class="plb-tour-tag">MODUL 9A · AI GOVERNANCE</div> <p>Mendukung <b>Google Gemini Live</b>, <b>Groq</b>, dan <b>Local Ollama</b> dengan 3 mode kebijakan (<code>Balanced</code>, <code>Strict HITL</code>, <code>Autonomous Extended</code>) dan batas biaya guardrail otomatis.</p>`,
                        side: 'bottom' },
                    {
                        page: 'ai',
                        subAiMode: 'react',
                        element: '#ai-prompt-input',
                        title: '24/25 · 6 Skenario Krisis (Peak +300%) & 8 Official ReAct Tools',
                        desc: `<div class="plb-tour-tag">MODUL 9B · AI REACT ORCHESTRATOR</div> <p>Dilengkapi <b>8 Tool operasional resmi</b> termasuk relokasi prioritas reefer vaksin, reslotting <b>Peak Season +300%</b>, reroute cuaca buruk, dan kueri analitik read-only — terbuka untuk prompt bebas dari dosen penguji.</p>`,
                        side: 'top' },
                    {
                        page: 'ai',
                        subAiMode: 'whatif',
                        element: '#ai-whatif-panel',
                        title: '25/25 · Digital Twin What-If Sandbox (Opsi A/B/C), HITL & Diff',
                        desc: `<div class="plb-tour-tag">MODUL 9C · SIMULASI KEPUTUSAN MANAJER</div> <p>Lingkungan <b>Read-Only Sandbox</b> membandingkan <b>Opsi A (Hemat)</b>, <b>Opsi B (Balanced)</b>, dan <b>Opsi C (Express 3PL)</b> pada grafik Chart.js (Biaya vs OTIF vs TTT), lalu eskalasi <b>HITL</b> dan inspeksi <b>Diff Before/After</b> yang teraudit.</p>`,
                        side: 'top' }
                ];
            };

            window.plbSyncTourControlsUI = function () {
                const st = window._plbTourState;
                const steps = window.plbGetTourStepsCatalog();
                const total = steps.length;
                const stepNum = Math.min(total, Math.max(1, (st.currentIndex || 0) + 1));
                const stepDef = steps[st.currentIndex] || steps[0];

                const btnLbl = document.getElementById('btn-start-demo-tour-label');
                const btnReset = document.getElementById('btn-reset-demo-tour');
                const sideStatus = document.getElementById('sidebar-tour-status');
                const pill = document.getElementById('plb-tour-paused-pill');
                const pillStep = document.getElementById('plb-tour-paused-step');
                const pillTitle = document.getElementById('plb-tour-paused-title');

                if (st.paused) {
                    if (btnLbl) btnLbl.textContent = `Lanjutkan (${stepNum}/${total})`;
                    if (btnReset) btnReset.classList.remove('hidden');
                    if (sideStatus) {
                        sideStatus.textContent = `Dijeda di Tahap ${stepNum}/${total}`;
                        sideStatus.classList.remove('hidden');
                    }
                    if (pill) pill.classList.remove('hidden');
                    if (pillStep) pillStep.textContent = `TUR DIJEDA · TAHAP ${stepNum} / ${total}`;
                    if (pillTitle) pillTitle.textContent = String(stepDef.title || '').replace(/^\d+\/\d+\s*·\s*/);
                } else {
                    if (btnLbl) btnLbl.textContent = `Panduan Demo (${total})`;
                    if (btnReset) btnReset.classList.toggle('hidden', !st.active);
                    if (sideStatus) sideStatus.classList.add('hidden');
                    if (pill) pill.classList.add('hidden');
                }
                if (typeof window.plbRefreshIcons === 'function') window.plbRefreshIcons();
            };

            window.plbPausePresentationTour = function (silent = false) {
                const st = window._plbTourState;
                st.active = false;
                st.paused = true;
                try { localStorage.setItem('plb_demo_tour_step', String(st.currentIndex)); } catch (e) {}
                if (st.driverObj) {
                    const inst = st.driverObj;
                    st.driverObj = null;
                    try { inst.destroy(); } catch (e) {}
                }
                window.plbSyncTourControlsUI();
                if (!silent && typeof window.plbNotify === 'function') {
                    const total = window.plbGetTourStepsCatalog().length;
                    window.plbNotify(`Panduan Demo dijeda di Tahap ${st.currentIndex + 1}/${total}. Anda bebas berinteraksi dengan aplikasi — klik "Lanjutkan" kapan saja.`, 'warn');
                }
            };

            window.plbStopPresentationTour = function () {
                const st = window._plbTourState;
                st.active = false;
                st.paused = false;
                st.currentIndex = 0;
                try { localStorage.removeItem('plb_demo_tour_step'); } catch (e) {}
                if (st.driverObj) {
                    const inst = st.driverObj;
                    st.driverObj = null;
                    try { inst.destroy(); } catch (e) {}
                }
                window.plbSyncTourControlsUI();
            };

            window.plbResetPresentationTour = function (startNow = true) {
                window.plbStopPresentationTour();
                const total = window.plbGetTourStepsCatalog().length;
                if (startNow) {
                    window.plbNotify(`Panduan Demo direset ke Tahap 1/${total}.`, 'info');
                    window.plbStartPresentationTour(0);
                }
            };

            window.plbResumePresentationTour = function () {
                const st = window._plbTourState;
                let idx = st.currentIndex || 0;
                try {
                    const saved = localStorage.getItem('plb_demo_tour_step');
                    if (saved !== null && !isNaN(Number(saved))) idx = Number(saved);
                } catch (e) {}
                window.plbStartPresentationTour(idx);
            };

            window.plbStartOrResumeTour = function () {
                if (window._plbTourState.paused) {
                    window.plbResumePresentationTour();
                } else {
                    window.plbStartPresentationTour(0);
                }
            };

            window.plbStartPresentationTour = function (startIdx = 0) {
                const driverFactory = window.driver && window.driver.js && window.driver.js.driver;
                if (typeof driverFactory !== 'function') {
                    window.plbNotify('Library Driver.js belum dimuat.', 'error');
                    return;
                }
                if (document.body.classList.contains('sidebar-collapsed') && typeof window.toggleGlobalSidebar === 'function') {
                    window.toggleGlobalSidebar();
                }
                const sidebarEl = document.getElementById('plb-sidebar');
                if (sidebarEl) sidebarEl.classList.remove('hidden');

                const stepDefs = window.plbGetTourStepsCatalog();
                const safeStart = Math.max(0, Math.min(stepDefs.length - 1, Number(startIdx) || 0));
                const st = window._plbTourState;

                if (st.driverObj) {
                    try { st.driverObj.destroy(); } catch (e) {}
                    st.driverObj = null;
                }

                st.active = true;
                st.paused = false;
                st.currentIndex = safeStart;
                try { localStorage.setItem('plb_demo_tour_step', String(safeStart)); } catch (e) {}
                window.plbSyncTourControlsUI();

                let tourDriver = null;
                const jumpToStep = (idx) => {
                    const def = stepDefs[idx];
                    if (!def || !tourDriver) return;
                    st.currentIndex = idx;
                    try { localStorage.setItem('plb_demo_tour_step', String(idx)); } catch (e) {}

                    if (window.app && typeof app.switchPage === 'function') {
                        app.switchPage(def.page);
                    }
                    if (def.subInputTab && typeof switchInputSimTab === 'function') {
                        switchInputSimTab(def.subInputTab);
                    }
                    if (def.subOpsTab && typeof switchOpsTab === 'function') {
                        switchOpsTab(def.subOpsTab);
                    }
                    if (def.subPocChannel && typeof pocSwitchChannel === 'function') {
                        pocSwitchChannel(def.subPocChannel);
                    }
                    if (def.subSecTab && typeof switchSecTab === 'function') {
                        switchSecTab(def.subSecTab);
                    }
                    if (def.subAiMode && typeof aiSwitchConsoleMode === 'function') {
                        aiSwitchConsoleMode(def.subAiMode);
                    }

                    if (def.page === '3d') {
                        const dock = document.getElementById('control-dock');
                        if (dock && (dock.classList.contains('hidden') || dock.classList.contains('translate-x-full')) && typeof window.toggleControlDock === 'function') {
                            window.toggleControlDock();
                        }
                    }

                    setTimeout(() => {
                        if (def.page === 'erp' || def.page === 'poc') {
                            if (typeof window.plbRenderMermaidDiagrams === 'function') window.plbRenderMermaidDiagrams();
                        }
                        if (def.page === 'security' && typeof window.plbRefreshGeofenceMap === 'function') {
                            window.plbRefreshGeofenceMap();
                        }
                        const targetEl = document.querySelector(def.element);
                        if (targetEl && typeof targetEl.scrollIntoView === 'function') {
                            targetEl.scrollIntoView({ behavior: 'smooth', block: 'center' });
                        }
                        setTimeout(() => {
                            if (st.driverObj === tourDriver) {
                                tourDriver.drive(idx);
                            }
                        }, 180);
                    }, 180);
                };

                const steps = stepDefs.map((d, idx) => ({
                    element: d.element,
                    popover: {
                        title: d.title,
                        description: d.desc,
                        side: d.side || 'bottom',
                        align: 'center',
                        onNextClick: () => {
                            if (idx + 1 < stepDefs.length) {
                                jumpToStep(idx + 1);
                            } else {
                                window.plbStopPresentationTour();
                                window.plbNotify(`Panduan Demo Rinci ${stepDefs.length}-Tahap selesai! Anda sudah siap presentasi.`, 'success');
                            }
                        },
                        onPrevClick: () => {
                            if (idx - 1 >= 0) {
                                jumpToStep(idx - 1);
                            }
                        }
                    }
                }));

                tourDriver = driverFactory({
                    showProgress: true,
                    progressText: '{{current}} / {{total}}',
                    nextBtnText: 'Lanjut →',
                    prevBtnText: '← Kembali',
                    doneBtnText: 'Selesai',
                    popoverClass: 'plb-carbon-tour',
                    overlayOpacity: 0.55,
                    stagePadding: 6,
                    allowClose: true,
                    onCloseClick: () => {
                        window.plbPausePresentationTour(false);
                    },
                    onDestroyStarted: () => {
                        // Clicking overlay / pressing Esc pauses cleanly so user never loses place!
                        if (st.active && st.driverObj === tourDriver) {
                            window.plbPausePresentationTour(false);
                        }
                    },
                    onPopoverRender: (popover) => {
                        if (!popover || !popover.footerButtons) return;
                        // Inject "Jeda" (Pause) and "Reset" buttons into popover footer
                        if (!popover.footerButtons.querySelector('.plb-tour-pause-btn')) {
                            const pauseBtn = document.createElement('button');
                            pauseBtn.type = 'button';
                            pauseBtn.className = 'plb-tour-pause-btn';
                            pauseBtn.textContent = 'Jeda';
                            pauseBtn.title = 'Stop sementara agar bisa berinteraksi langsung dengan aplikasi';
                            pauseBtn.addEventListener('click', (ev) => {
                                ev.preventDefault();
                                ev.stopPropagation();
                                window.plbPausePresentationTour(false);
                            });

                            const resetBtn = document.createElement('button');
                            resetBtn.type = 'button';
                            resetBtn.className = 'plb-tour-reset-btn';
                            resetBtn.textContent = 'Reset';
                            resetBtn.title = 'Ulangi Panduan Demo dari Tahap 1';
                            resetBtn.addEventListener('click', (ev) => {
                                ev.preventDefault();
                                ev.stopPropagation();
                                window.plbResetPresentationTour(true);
                            });

                            popover.footerButtons.insertBefore(resetBtn, popover.footerButtons.firstChild);
                            popover.footerButtons.insertBefore(pauseBtn, popover.footerButtons.firstChild);
                        }
                    },
                    steps
                });

                st.driverObj = tourDriver;
                jumpToStep(safeStart);
            };

            // Restore paused demo badge if user had paused before reload
            document.addEventListener('DOMContentLoaded', () => {
                try {
                    const saved = localStorage.getItem('plb_demo_tour_step');
                    if (saved !== null && !isNaN(Number(saved))) {
                        const idx = Number(saved);
                        const total = window.plbGetTourStepsCatalog().length;
                        if (idx >= 0 && idx < total) {
                            window._plbTourState.currentIndex = idx;
                            window._plbTourState.paused = true;
                            window.plbSyncTourControlsUI();
                        }
                    }
                } catch (e) {}
            });

            window.plbValidateIso6346 = function (rawCode) {
                const clean = String(rawCode || '').toUpperCase().replace(/[^A-Z0-9]/g);
                if (typeof window.ContainerValidator !== 'function') {
                    return { ready: false, valid: true, clean, expectedDigit: null, expectedCheckDigit: null, expectedFormatted: rawCode, formatted: rawCode };
                }
                const v = new window.ContainerValidator();
                if (clean.length === 10 && v.patternWithoutCheckDigit.test(clean)) {
                    const cd = v.createCheckDigit(clean);
                    const fmt = `${clean.slice(0, 4)}-${clean.slice(4, 10)}-${cd}`;
                    return {
                        ready: true,
                        valid: false,
                        clean,
                        expectedDigit: cd,
                        expectedCheckDigit: cd,
                        expectedFormatted: fmt,
                        formatted: fmt,
                        reason: `Lengkapi check digit -${cd}` };
                }
                if (clean.length === 11 && v.pattern.test(clean)) {
                    const valid = v.isValid(clean);
                    const cd = v.createCheckDigit(clean.slice(0, 10));
                    const fmt = `${clean.slice(0, 4)}-${clean.slice(4, 10)}-${cd}`;
                    return {
                        ready: true,
                        valid,
                        clean,
                        expectedDigit: cd,
                        expectedCheckDigit: cd,
                        expectedFormatted: fmt,
                        formatted: fmt,
                        reason: valid ? 'ISO 6346 Valid' : `Check digit harus -${cd}` };
                }
                return { ready: true, valid: false, clean, expectedDigit: null, expectedCheckDigit: null, expectedFormatted: null, formatted: null, reason: 'Format: 3 huruf + U/J/Z + 6 digit + 1 digit' };
            };

            window.plbBuildIso6346Code = function (owner4, serial6) {
                const p4 = String(owner4 || 'MSKU').toUpperCase().replace(/[^A-Z]/g).slice(0, 4);
                const s6 = String(serial6 || '100001').replace(/\D/g).padStart(6, '0').slice(0, 6);
                let cd = 0;
                if (typeof window.ContainerValidator === 'function') {
                    try {
                        const v = new window.ContainerValidator();
                        const res = v.createCheckDigit(p4 + s6);
                        if (typeof res === 'number' && !isNaN(res)) cd = res;
                    } catch (e) {}
                }
                return `${p4}-${s6}-${cd}`;
            };

            document.addEventListener('DOMContentLoaded', () => {
                window.plbRefreshIcons();
            });
        })();

        const app = {
            cycle: 0,
            activeCaseId: "MSCU1234567",
            logisticsMode: 'INBOUND',
            ceisaTransactions: [],
            auditTrail: [],
            exceptionRules: {
                ESEAL_TAMPER:{severity:'CRITICAL',owner:'Security / Customs',action:'Block Gate & inspect seal'},
                CUSTOMS_HOLD:{severity:'HIGH',owner:'Customs Officer',action:'Resolve customs hold'},
                DOCUMENT_MISSING:{severity:'HIGH',owner:'Document Officer',action:'Complete missing document'},
                RFID_MISMATCH:{severity:'HIGH',owner:'Gate Officer',action:'Re-scan identity'},
                GATE_BLOCKED:{severity:'MEDIUM',owner:'Gate Officer',action:'Resolve release prerequisites'}
            },
            phase5: {
                roles: ['CONTROL TOWER','CUSTOMS OFFICER','GATE OFFICER','YARD OPERATOR','DOCUMENT OFFICER','CEISA GATEWAY'],
                activeRole: 'CONTROL TOWER',
                lastRefresh: Date.now(),
                reportSeq: 0
            },
            // Dynamic Enterprise Governance (100% Sourced from MySQL plb_db)
            enterprise: (typeof window !== 'undefined' && window.INITIAL_DB_DATA && window.INITIAL_DB_DATA.enterprise) ? window.INITIAL_DB_DATA.enterprise : {},
            yardCapacity: 108, // 108 precision slots across Blok A (36), B (18), C (54) (MySQL yard_slots)
            // INBOUND or OUTBOUND
            state: {
                isArrived: false,
                isProcessingAPI: false,
                isCleared: false,
                isTampered: false,
                auto: false, // 100% Manual Kendali Operator (Tidak auto-next)
                weightMismatch: false,
                arrivedAt: 0,
                battery: 92,
                awaitingOutboundInspection: false,
                awaitingOutboundGateOpen: false,
                outboundInspectionDone: false,
                awaitingContainerLoad: false,
                awaitingInspection: false,
                awaitingGateOpen: false,
                outboundFlowStep: 0,
                outboundFlowItems: [],
                docVerified: false,
                ceisaLastSync: null
            },
            // Dynamic Cases Registry (100% Sourced from MySQL cases table)
            cases: (typeof window !== 'undefined' && window.INITIAL_DB_DATA && window.INITIAL_DB_DATA.cases) ? window.INITIAL_DB_DATA.cases : {},

            data: {
                sscc: "(00)389912345000000128",
                gateId: "PLB-TPP-GATE-01",
                history: [],
                hold: false,
                reject: false,
                lastMs: null,
                seq: 0,
                plan: "CLEAR",
                planW: false,
                override: null,
                plate: "B 9021 TXT",
                doc: "000482/BC23/2026",
                declaredKg: 18450,
                actualKg: 0,
                koli: 24,
                stock: 1200,
                stats: { trucks: 0, clear: 0, issue: 0, lat: [] }
            },

            ui: {
                gateStatus: document.getElementById('gate-status'),
                ssccText: document.getElementById('ui-sscc'),
                sensorText: document.getElementById('ui-sensor'),
                battery: document.getElementById('ui-battery'),
                signal: document.getElementById('ui-signal'),
                weight: document.getElementById('ui-weight'),
                lockPanel: document.getElementById('ui-lock-panel'),
                lockGlow: document.getElementById('ui-lock-glow'),
                lockIconBg: document.getElementById('ui-lock-icon-bg'),
                lockIcon: document.getElementById('ui-lock-icon'),
                lockTitle: document.getElementById('ui-lock-title'),
                lockDesc: document.getElementById('ui-lock-desc'),
                btnArrive: document.getElementById('btn-arrive'),
                btnApi: document.getElementById('btn-api'),
                btnApiText: document.getElementById('btn-api-text'),
                btnSabotage: document.getElementById('btn-sabotage'),
                scenario: document.getElementById('sel-scenario'),
                chkWeight: document.getElementById('chk-weight'),
                terminal: document.getElementById('terminal-output'),
                plate: document.getElementById('truck-plate'),
                mDoc: document.getElementById('m-doc'),
                mHs: document.getElementById('m-hs'),
                mFirm: document.getElementById('m-firm'),
                mKg: document.getElementById('m-kg'),
                clock: document.getElementById('clock'),
                kTrucks: document.getElementById('kpi-trucks'),
                kClear: document.getElementById('kpi-clear'),
                kDwell: document.getElementById('kpi-dwell'),
                chkAuto: document.getElementById('chk-auto'),
                btnTms: document.getElementById('btn-tms')
            },

            cacheUI() {
                this.ui = {
                    gateStatus: document.getElementById('gate-status'),
                    ssccText: document.getElementById('ui-sscc'),
                    sensorText: document.getElementById('ui-sensor'),
                    battery: document.getElementById('ui-battery'),
                    signal: document.getElementById('ui-signal'),
                    weight: document.getElementById('ui-weight'),
                    lockPanel: document.getElementById('ui-lock-panel'),
                    lockGlow: document.getElementById('ui-lock-glow'),
                    lockIconBg: document.getElementById('ui-lock-icon-bg'),
                    lockIcon: document.getElementById('ui-lock-icon'),
                    lockTitle: document.getElementById('ui-lock-title'),
                    lockDesc: document.getElementById('ui-lock-desc'),
                    btnArrive: document.getElementById('btn-arrive'),
                    btnApi: document.getElementById('btn-api'),
                    btnApiText: document.getElementById('btn-api-text'),
                    btnSabotage: document.getElementById('btn-sabotage'),
                    btnTms: document.getElementById('btn-tms'),
                    scenario: document.getElementById('sel-scenario'),
                    chkWeight: document.getElementById('chk-weight'),
                    chkAuto: document.getElementById('chk-auto'),
                    terminal: document.getElementById('terminal-output'),
                    plate: document.getElementById('truck-plate'),
                    mDoc: document.getElementById('m-doc'),
                    mHs: document.getElementById('m-hs'),
                    mFirm: document.getElementById('m-firm'),
                    mKg: document.getElementById('m-kg'),
                    clock: document.getElementById('clock'),
                    kTrucks: document.getElementById('kpi-trucks'),
                    kClear: document.getElementById('kpi-clear'),
                    kDwell: document.getElementById('kpi-dwell'),
                    sopBadge: document.getElementById('sop-guide-badge'),
                    sopText: document.getElementById('sop-guide-text')
                };
            },

            inboundDbIndex: -1,
            activeInboundContainer: null,
            inboundSimMode: 'GUIDED', // 'GUIDED', 'MANUAL', 'AUTO_DEMO' inboundSlotMode: 'AUTO',  // 'AUTO', 'MANUAL' selectedInboundYardSlot: null,
            inboundSubStatus: 'READY',
            inboundScannerHoldAuthorized: false,
            inboundAnimatingStage: 0,
            outboundData: {
                container_no: 'TGHU-876543-2',
                carrier: 'EVERGREEN',
                exporter: 'PT Nusantara Ekspor',
                npwp: '02.456.789.1-014.000',
                commodity: 'Semikonduktor & IC Controller',
                hs_code: '8542.31.00',
                destination_port: 'Port of Singapore (SGSIN)',
                peb_number: '001935/BC30/2026',
                npe_number: 'NPE-20261016-00912/KPU.01',
                declared_weight_kg: 22500,
                actual_weight_kg: 22510,
                eseal_id: 'SSCC-OUT-22',
                tms_truck: 'B 8888 XY',
                yard_slot: 'C-03',
                vessel_name: 'MV Meratus Jakarta',
                audit_hash: '0x77A1e904...c82b' },

            onDatabaseUpdated(dbData) {
                if (!dbData) return;
                window.INITIAL_DB_DATA = dbData;
                this.cases = dbData.cases || {};
                if (dbData.enterprise) {
                    Object.assign(this.enterprise, dbData.enterprise);
                }
                this.auditTrail = Array.isArray(dbData.auditTrail) ? dbData.auditTrail : [];

                const inbounds = dbData.inboundManifest || [];
                if (this.activeInboundContainer) {
                    const fresh = inbounds.find(i => i.container_no === this.activeInboundContainer.container_no);
                    this.activeInboundContainer = fresh || (inbounds.length ? inbounds[0] : null);
                } else if (inbounds.length) {
                    this.activeInboundContainer = inbounds[0];
                }

                const outbounds = dbData.outboundExports || [];
                if (this.outboundData && this.outboundData.container_no) {
                    const freshOut = outbounds.find(o => o.container_no === this.outboundData.container_no);
                    if (freshOut) {
                        this.applyOutboundContainerToHud(freshOut, { skipSecurityRender: true });
                    } else if (outbounds.length) {
                        this.applyOutboundContainerToHud(outbounds[0], { skipSecurityRender: true });
                    } else {
                        this.outboundData = { container_no: '', carrier: 'EVERGREEN', exporter: '-', npwp: '-', commodity: '-', hs_code: '-', destination_port: '-', peb_number: '-', npe_number: '-', npe_status: 'WAITING_NPE', eseal_status: 'UNSEALED / MENUNGGU BC', current_stage: 0, declared_weight_kg: 0, actual_weight_kg: 0, eseal_id: '-', tms_truck: '-', yard_slot: '-', vessel_name: '-', audit_hash: '-' };
                    }
                } else if (outbounds.length) {
                    this.applyOutboundContainerToHud(outbounds[0], { skipSecurityRender: true });
                }

                this.populateInboundOutboundDropdowns();
                const curPage = this.currentPageId || 'landing';
                this._dirtyPages = { landing: true, dashboard: true, input: true, poc: true, operasional: true, erp: true, customs: true, security: true, ai: true, settings: true, '3d': true };
                this.renderActivePageModules(curPage, dbData);
                if (typeof window.plbRefreshIcons === 'function') window.plbRefreshIcons();

                // Real-time 3D Anomaly Interlock Banner
                const hudBan = document.getElementById('hud-anomaly-banner');
                const hudBanTitle = document.getElementById('hud-anomaly-title');
                const actEx = (typeof window.plbGetActiveExceptions === 'function') ? window.plbGetActiveExceptions(dbData) : [];
                if (hudBan) {
                    if (actEx.length > 0) {
                        hudBan.classList.remove('hidden');
                        if (hudBanTitle) hudBanTitle.textContent = `${actEx[0].code}: ${actEx[0].title}`;
                    } else {
                        hudBan.classList.add('hidden');
                    }
                }
                this.handleActiveAnomalyAction = () => {
                    if (typeof window.plbExecuteExceptionAction === 'function') window.plbExecuteExceptionAction(0);
                };

                // Real-time 3D Yard Digital Twin synchronization (0 dummy containers — 100% DB driven!)
                const summary = dbData.summary || {};
                const hudYard = document.getElementById('hud-yard-count');
                if (hudYard) {
                    const occ = summary.occupiedSlots ?? 0;
                    const tot = summary.totalSlots ?? 108;
                    hudYard.textContent = `YARD: ${occ}/${tot}`;
                }
                const hudTms = document.getElementById('hud-tms-count');
                if (hudTms) {
                    const av = summary.availableTrucks ?? (dbData.tmsTrucks || []).filter(t => t.status === 'AVAILABLE').length;
                    const tt = summary.totalTrucks ?? (dbData.tmsTrucks || []).length;
                    hudTms.textContent = `TMS: ${av}/${tt}`;
                }
                const hudVessel = document.getElementById('hud-vessel-count');
                const hudInbDeck = document.getElementById('hud-inbound-deck-count');
                const btnSail = document.getElementById('btn-sail-vessel');
                const btnDepartInb = document.getElementById('btn-depart-inbound-vessel');
                const targetCap = Math.max(1, Math.min(8, Number(this.vesselTargetCapacity || 4)));
                const occVs = summary.occupiedVesselSlots ?? (dbData.vesselSlots || []).filter(v => v.container_no && v.slot_status !== 'EMPTY').length;
                const queuedInb = (dbData.inboundManifest || []).filter(i => Number(i.current_stage || 0) <= 0).length;

                if (hudInbDeck) {
                    hudInbDeck.textContent = `DEK IMPOR: ${queuedInb}`;
                }
                if (hudVessel) {
                    hudVessel.textContent = `KAPAL: ${occVs}/${targetCap}`;
                }
                if (btnSail) {
                    if (occVs > 0) {
                        btnSail.classList.remove('hidden');
                        if (occVs >= targetCap) {
                            btnSail.disabled = false;
                            btnSail.className = 'px-2.5 py-1 rounded-md bg-[#1F6B48] hover:bg-[#175237] text-white font-sans text-[11px] font-semibold transition whitespace-nowrap cursor-pointer';
                            btnSail.textContent = `Berangkatkan Kapal (${occVs}/${targetCap})`;
                        } else {
                            btnSail.disabled = false;
                            btnSail.className = 'px-2.5 py-1 rounded-md bg-[#FBF3E0] hover:bg-[#FEF3C7] border border-[#EBD39D] text-[#8F5B0A] font-sans text-[11px] font-semibold transition whitespace-nowrap cursor-pointer';
                            btnSail.textContent = `Menunggu Penuh (${occVs}/${targetCap})`;
                        }
                    } else {
                        btnSail.classList.add('hidden');
                    }
                }
                const s3dSync = this.getSim3D();
                if (btnDepartInb) {
                    const shipBerthedEmpty = (queuedInb === 0 && occVs === 0 && (dbData.inboundManifest || []).length > 0 && s3dSync && s3dSync.shipGroup && Math.abs(s3dSync.shipGroup.position.x) < 1.5);
                    btnDepartInb.classList.toggle('hidden', !shipBerthedEmpty);
                }
                if (s3dSync && s3dSync.initialized && typeof s3dSync.syncYardFromDatabase === 'function') {
                    const activeCn = (this.logisticsMode === 'OUTBOUND')
                        ? (this.outboundData && this.outboundData.container_no ? this.outboundData.container_no : null)
                        : (this.activeInboundContainer && this.activeInboundContainer.container_no ? this.activeInboundContainer.container_no : null);
                    s3dSync.syncYardFromDatabase(dbData.yardSlots || [], dbData.containers || [], activeCn);
                    if (typeof s3dSync.syncInboundDeckFromDatabase === 'function') {
                        s3dSync.syncInboundDeckFromDatabase(queuedInb);
                    }
                }
            },

            syncDatabaseState() {
                return fetch('api.php?action=get_all_data')
                    .then(r => r.json())
                    .then(res => {
                        if (res && res.success && res.data) {
                            this.onDatabaseUpdated(res.data);
                        }
                        return res;
                    })
                    .catch(e => console.warn('DB sync warning:', e));
            },

            populateInboundOutboundDropdowns() {
                const db = window.INITIAL_DB_DATA || {};
                const inbounds = db.inboundManifest || [];
                const outbounds = db.outboundExports || [];

                const selIn = document.getElementById('sel-inbound-db-container');
                if (selIn) {
                    if (inbounds.length > 0) {
                        const currentVal = this.activeInboundContainer ? this.activeInboundContainer.container_no : selIn.value;
                        selIn.innerHTML = inbounds.map(item => {
                            const doneTag = (Number(item.current_stage || 0) >= 5 || item.ceisa_status === 'COMPLETED') ? ' [SELESAI]' : '';
                            return `<option value="${item.container_no}">${item.container_no}${doneTag} — ${item.importer} (${Number(item.declared_weight_kg).toLocaleString('id-ID')} KG)</option>`;
                        }).join('');
                        if (currentVal && inbounds.some(i => i.container_no === currentVal)) {
                            selIn.value = currentVal;
                            const matched = inbounds.find(i => i.container_no === currentVal);
                            if (matched) this.applyInboundContainerToHud(matched);
                        } else {
                            this.applyInboundContainerToHud(inbounds[0]);
                        }
                    } else {
                        selIn.innerHTML = `<option value="">-- Belum Ada Data (Klik + Input Baru) --</option>`;
                        const hudImp = document.getElementById('inb-hud-importer');
                        const hudCargo = document.getElementById('inb-hud-cargo');
                        const hudTruck = document.getElementById('inb-hud-truck');
                        if (hudImp) hudImp.innerText = 'Belum ada data';
                        if (hudCargo) hudCargo.innerText = '-';
                        if (hudTruck) hudTruck.innerText = '-';
                        if (typeof this.renderInboundGuidedUI === 'function') this.renderInboundGuidedUI();
                    }
                }

                const selOut = document.getElementById('sel-outbound-db-container');
                if (selOut) {
                    if (outbounds.length > 0) {
                        const currentOut = this.outboundData ? this.outboundData.container_no : selOut.value;
                        selOut.innerHTML = outbounds.map(item => {
                            const doneTag = (Number(item.current_stage || 0) >= 5 || item.npe_status === 'EXPORTED') ? ' [EXPORTED]' : '';
                            return `<option value="${item.container_no}">${item.container_no}${doneTag} (${item.carrier}) — ${item.exporter} (${Number(item.declared_weight_kg).toLocaleString('id-ID')} KG)</option>`;
                        }).join('');
                        if (currentOut && outbounds.some(o => o.container_no === currentOut)) {
                            selOut.value = currentOut;
                            const matchedOut = outbounds.find(o => o.container_no === currentOut);
                            if (matchedOut) this.applyOutboundContainerToHud(matchedOut, { skipSecurityRender: true });
                        } else {
                            this.applyOutboundContainerToHud(outbounds[0], { skipSecurityRender: true });
                        }
                    } else {
                        selOut.innerHTML = `<option value="">-- Belum Ada Data (Klik + Input Baru) --</option>`;
                        const hc = document.getElementById('out-hud-container');
                        const he = document.getElementById('out-hud-exporter');
                        const hcg = document.getElementById('out-hud-cargo');
                        const ht = document.getElementById('out-hud-tms');
                        if (hc) hc.innerText = '-';
                        if (he) he.innerText = 'Belum ada data';
                        if (hcg) hcg.innerText = '-';
                        if (ht) ht.innerText = '-';
                    }
                }

                if (typeof renderInputPageTables === 'function') {
                    renderInputPageTables();
                }
            },

            selectInboundDbContainer(containerNo, silent = false) {
                const db = window.INITIAL_DB_DATA || {};
                const inbounds = db.inboundManifest || [];
                if (!inbounds.length) return;
                const idx = inbounds.findIndex(i => i.container_no === containerNo);
                const item = idx >= 0 ? inbounds[idx] : inbounds[0];
                if (idx >= 0) this.inboundDbIndex = idx;
                if (silent) {
                    this.applyInboundContainerToHud(item);
                    return;
                }
                this.inboundScannerHoldAuthorized = false;
                this.applyInboundContainerToHud(item);
                if ((!this.outboundState || this.outboundState.mode !== 'OUTBOUND') && typeof this.showStageDirectorOverlay === 'function') {
                    this.showStageDirectorOverlay('INBOUND', Number((item && item.current_stage) || 0));
                }
                this.log(` Kontainer Inbound aktif dipilih dari Database: ${item.container_no} (${item.importer}, ${Number(item.declared_weight_kg).toLocaleString('id-ID')} KG, Truk: ${item.tms_truck}).`, 'system');
            },

            applyInboundContainerToHud(item) {
                if (!item) return;
                this.activeInboundContainer = item;
                this.data.plate = item.tms_truck || 'B 9021 TXT';
                this.data.sscc = item.eseal_id || 'SSCC-IN-01';
                this.data.doc = item.bc_doc || 'BC23-2026-0001';
                this.data.declaredKg = Number(item.declared_weight_kg) || 18100;
                this.data.actualKg = Number(item.actual_weight_kg) || 18450;
                this.state.battery = Number(item.eseal_battery) || 95;
                this.state.isTampered = (item.eseal_status === 'TAMPERED');
                this.state.isCleared = (item.ceisa_status === 'SPPB_HIJAU');

                if (this.ui.plate) this.ui.plate.innerText = this.data.plate;
                if (this.ui.mDoc) this.ui.mDoc.innerText = `${item.container_no} (${this.data.doc})`;
                if (this.ui.mHs) this.ui.mHs.innerText = `${item.hs_code} (${(item.commodity || '').slice(0, 20)})`;
                if (this.ui.mFirm) this.ui.mFirm.innerText = item.importer;
                if (this.ui.mKg) this.ui.mKg.innerText = this.data.declaredKg.toLocaleString('id-ID') + ' kg';

                const hudImp = document.getElementById('inb-hud-importer');
                if (hudImp) hudImp.innerText = `${item.container_no} • ${item.importer}`;
                const hudCargo = document.getElementById('inb-hud-cargo');
                if (hudCargo) hudCargo.innerText = `${item.commodity} (HS: ${item.hs_code}) • ${this.data.declaredKg.toLocaleString('id-ID')} KG`;
                const hudTruck = document.getElementById('inb-hud-truck');
                if (hudTruck) hudTruck.innerText = `${this.data.plate} (${this.data.sscc})`;

                const selIn = document.getElementById('sel-inbound-db-container');
                if (selIn && selIn.value !== item.container_no) {
                    selIn.value = item.container_no;
                }

                if (typeof this.renderInboundGuidedUI === 'function') this.renderInboundGuidedUI();
                if (typeof this.renderInboundYardVisualGrid === 'function') this.renderInboundYardVisualGrid();
                if (typeof this.renderInboundActivityLog === 'function') this.renderInboundActivityLog();
            },

            async createNewInboundContainerDb() {
                const prefixes = ['MAEU', 'MSKU', 'CMAU', 'ONEU', 'HLXU', 'OOLU', 'TEMU'];
                const vessels = ['MV Meratus Jakarta', 'MV Maersk Sentosa', 'MV CMA CGM Volga', 'MV ONE Competence', 'MV Ever Given'];
                const importers = [
                    { name: 'PT Astra Otoparts Tbk', commodity: 'Komponen Transmisi & Gear Otomotif', hs: '8708.40.92' },
                    { name: 'PT Samsung Electronics Indonesia', commodity: 'Panel OLED & Modul Display Pintar', hs: '8529.90.94' },
                    { name: 'PT Kimia Farma Diagnostika', commodity: 'Bahan Baku Reagen Medis & Farmasi', hs: '3822.19.00' },
                    { name: 'PT Panasonic Manufacturing', commodity: 'Kompresor Pendingin Industri', hs: '8414.30.40' },
                    { name: 'PT Unilever Indonesia Tbk', commodity: 'Surfaktan & Konsentrat Oleokimia', hs: '3402.31.90' }
                ];
                const pick = importers[Math.floor(Math.random() * importers.length)];
                const pref = prefixes[Math.floor(Math.random() * prefixes.length)];
                const cNo = (typeof window.plbBuildIso6346Code === 'function')
                    ? window.plbBuildIso6346Code(pref)
                    : `${pref}-${Math.floor(100000 + Math.random() * 899999)}-0`;
                const vessel = vessels[Math.floor(Math.random() * vessels.length)];
                const weight = 14000 + Math.floor(Math.random() * 110) * 100;
                const eseal = `SSCC-IN-${Math.floor(100 + Math.random() * 899)}`;
                const letters = ['XY', 'CD', 'TX', 'KL', 'PR', 'FA'];
                const truck = `B ${Math.floor(9000 + Math.random() * 999)} ${letters[Math.floor(Math.random() * letters.length)]}`;

                try {
                    const res = await fetch('api.php?action=create_inbound', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({
                            container_no: cNo,
                            vessel_name: vessel,
                            importer: pick.name,
                            commodity: pick.commodity,
                            hs_code: pick.hs,
                            declared_weight_kg: weight,
                            actual_weight_kg: weight + Math.floor(Math.random() * 180),
                            eseal_id: eseal,
                            tms_truck: truck
                        })
                    });
                    const json = await res.json();
                    if (json.success && json.data) {
                        this.onDatabaseUpdated(json.data);
                        this.selectInboundDbContainer(cNo);
                        this.log(` Kontainer Impor Baru [${cNo}] (${pick.name}, ${weight.toLocaleString('id-ID')} KG) berhasil ditambahkan ke MySQL Database!`, 'res');
                    }
                } catch (err) {
                    console.error(err);
                }
            },

            selectOutboundDbContainer(containerNo, silent = false) {
                const db = window.INITIAL_DB_DATA || {};
                const outbounds = db.outboundExports || [];
                if (!outbounds.length) return;
                const item = outbounds.find(o => o.container_no === containerNo) || outbounds[0];

                if (silent) {
                    // Passive sync from Customs/Operasional views: never interrupt running 3D animations or overlay state
                    this.applyOutboundContainerToHud(item, { skipSecurityRender: true });
                    return;
                }

                // Explicit user switch: cancel any active outbound animation / pending auto-run chain cleanly
                this.outboundCycle = (this.outboundCycle || 0) + 1;
                this.outboundAnimatingStage = 0;
                this.cancelPendingCompletionReset();
                this.setDirectorAnimStatus(null);
                const s3d = this.getSim3D();
                if (s3d && typeof s3d.clearActiveAnimations === 'function') s3d.clearActiveAnimations();

                this.applyOutboundContainerToHud(item);
                const stg = Number(item.current_stage || 0);
                const sealSt = String(item.eseal_status || '').toUpperCase();
                this.outboundState.isTampered = sealSt.includes('TAMPER') || sealSt.includes('BREACH');
                this.outboundState.isSealedByCustoms = !this.outboundState.isTampered && (sealSt.includes('LOCKED') && !sealSt.includes('UNSEAL') && !sealSt.includes('MENUNGGU'));
                this.outboundState.isVesselSlotValidated = stg >= 5 || String(item.yard_slot || '').startsWith('KAPAL');
                this.setOutboundStep(Math.max(-1, Math.min(4, stg - 1)), this.outboundState.isTampered ? 'error' : undefined);
                if (this.outboundState.mode === 'OUTBOUND') {
                    this.renderInboundActivityLog();
                    if (stg >= 1 && stg < 5) {
                        this.showStageDirectorOverlay('OUTBOUND', stg);
                    } else {
                        this.hideStageDirectorOverlay();
                    }
                }
                this.log(` Kontainer Ekspor aktif dipilih dari Database: ${item.container_no} (${item.exporter}, ${Number(item.declared_weight_kg).toLocaleString('id-ID')} KG, Truk: ${item.tms_truck}).`, 'system');
            },

            applyOutboundContainerToHud(item, opts = {}) {
                if (!item) return;
                this.outboundData = {
                    container_no: item.container_no,
                    carrier: item.carrier || item.carrier_line || 'EVERGREEN',
                    exporter: item.exporter || 'PT Nusantara Ekspor',
                    npwp: item.npwp || '02.456.789.1-014.000',
                    commodity: item.commodity || 'Semikonduktor & IC Controller',
                    hs_code: item.hs_code || '8542.31.00',
                    destination_port: item.destination_port || 'Port of Singapore (SGSIN)',
                    peb_number: item.peb_number || '001935/BC30/2026',
                    npe_number: item.npe_number || '-',
                    npe_status: item.npe_status || 'WAITING_NPE',
                    eseal_status: item.eseal_status || 'UNSEALED / MENUNGGU BC',
                    current_stage: Number(item.current_stage || 0),
                    declared_weight_kg: Number(item.declared_weight_kg) || 22500,
                    actual_weight_kg: Number(item.actual_weight_kg) || (Number(item.declared_weight_kg || 22500) + 10),
                    eseal_id: item.eseal_id || 'SSCC-OUT-22',
                    tms_truck: item.tms_truck || item.tms_truck_plate || 'B 8888 XY',
                    yard_slot: item.yard_slot || 'C-03',
                    vessel_name: item.vessel_name || 'MV Meratus Jakarta',
                    audit_hash: item.audit_hash || '0x77A1e904...c82b' };
                this.outboundState.containerId = this.outboundData.container_no;
                this.outboundState.exporter = this.outboundData.exporter;
                this.outboundState.declaredKg = this.outboundData.declared_weight_kg;
                this.outboundState.actualKg = this.outboundData.actual_weight_kg;
                this.outboundState.esealId = this.outboundData.eseal_id;
                this.outboundState.truckPlate = this.outboundData.tms_truck;
                const sealUpper = String(this.outboundData.eseal_status || '').toUpperCase();
                this.outboundState.isTampered = sealUpper.includes('TAMPER') || sealUpper.includes('BREACH');
                if (!this.outboundState.isTampered && sealUpper.includes('LOCKED') && !sealUpper.includes('UNSEAL') && !sealUpper.includes('MENUNGGU')) {
                    this.outboundState.isSealedByCustoms = true;
                }

                // Update 3D HUD Outbound Card & Top Header Pill when in Outbound mode
                if (this.outboundState.mode === 'OUTBOUND') {
                    const hdrNo = document.getElementById('hdr-active-container-no');
                    if (hdrNo) hdrNo.innerText = this.outboundData.container_no;
                    const hdrBc = document.getElementById('hdr-sim-breadcrumb');
                    if (hdrBc) hdrBc.innerText = `Outbound • Tahap ${Math.max(0, this.outboundData.current_stage)}/5`;
                }
                const hc = document.getElementById('out-hud-container');
                if (hc) hc.innerText = `${this.outboundData.container_no} (${this.outboundData.carrier} 40ft)`;
                const he = document.getElementById('out-hud-exporter');
                if (he) he.innerText = this.outboundData.exporter;
                const hcg = document.getElementById('out-hud-cargo');
                if (hcg) hcg.innerText = `${this.outboundData.commodity} • ${this.outboundData.declared_weight_kg.toLocaleString('id-ID')} KG (HS: ${this.outboundData.hs_code})`;
                const ht = document.getElementById('out-hud-tms');
                if (ht) ht.innerText = `Truk ${this.outboundData.tms_truck} • ${this.outboundData.eseal_id}`;

                const selOut = document.getElementById('sel-outbound-db-container');
                if (selOut && selOut.value !== this.outboundData.container_no) {
                    selOut.value = this.outboundData.container_no;
                }

                // Sync form inputs in Operasional page if present
                const setVal = (id, v) => { const el = document.getElementById(id); if (el) el.value = v; };
                setVal('input-out-container', this.outboundData.container_no);
                setVal('input-out-carrier', this.outboundData.carrier);
                setVal('input-out-exporter', this.outboundData.exporter);
                setVal('input-out-hs', this.outboundData.hs_code);
                setVal('input-out-commodity', this.outboundData.commodity);
                setVal('input-out-weight', this.outboundData.declared_weight_kg);
                setVal('input-out-dest', this.outboundData.destination_port);
                setVal('input-out-eseal', this.outboundData.eseal_id);
                setVal('input-out-truck', this.outboundData.tms_truck);

                if (!opts.skipSecurityRender && typeof renderSecurityFromDb === 'function') renderSecurityFromDb();
            },

            async generateNewOutboundContainerDb() {
                if (typeof generateRandomOutboundForm === 'function') {
                    generateRandomOutboundForm();
                }
                const cNo = document.getElementById('input-out-container')?.value || `EVRU-${Math.floor(100000 + Math.random() * 899999)}-4`;
                const carrier = document.getElementById('input-out-carrier')?.value || 'EVERGREEN';
                const exporter = document.getElementById('input-out-exporter')?.value || 'PT Nusantara Ekspor';
                const hs = document.getElementById('input-out-hs')?.value || '8542.31.00';
                const commodity = document.getElementById('input-out-commodity')?.value || 'Semikonduktor & IC Controller';
                const weight = Number(document.getElementById('input-out-weight')?.value || 21800);
                const dest = document.getElementById('input-out-dest')?.value || 'Port of Singapore (SGSIN)';
                const eseal = document.getElementById('input-out-eseal')?.value || `SSCC-OUT-${Math.floor(30 + Math.random() * 69)}`;
                const truck = document.getElementById('input-out-truck')?.value || 'B 8129 XZ';

                try {
                    const res = await fetch('api.php?action=create_outbound', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({
                            container_no: cNo,
                            carrier,
                            exporter,
                            commodity,
                            hs_code: hs,
                            destination_port: dest,
                            declared_weight_kg: weight,
                            actual_weight_kg: weight + 10,
                            eseal_id: eseal,
                            tms_truck: truck
                        })
                    });
                    const json = await res.json();
                    if (json.success && json.data) {
                        this.onDatabaseUpdated(json.data);
                        this.selectOutboundDbContainer(cNo);
                        this.log(` Kontainer Ekspor Baru [${cNo}] (${exporter}, ${weight.toLocaleString('id-ID')} KG) berhasil disimpan ke MySQL Database!`, 'res');
                    }
                } catch (err) {
                    console.error(err);
                }
            },

            currentPageId: 'landing',
            _dirtyPages: {},

            renderActivePageModules(pageId, dbData) {
                const db = dbData || window.INITIAL_DB_DATA || {};
                const p = String(pageId || 'landing').toLowerCase();
                if (p === 'landing') {
                    if (typeof window.renderLandingPageFromDb === 'function') window.renderLandingPageFromDb(db);
                } else if (p === 'dashboard') {
                    if (typeof renderDashboardFromDb === 'function') renderDashboardFromDb();
                    if (typeof this.initDashboardCharts === 'function') this.initDashboardCharts();
                } else if (p === 'input') {
                    if (typeof renderInputPageTables === 'function') renderInputPageTables();
                    if (typeof populateTmsAndWmsSelectors === 'function') populateTmsAndWmsSelectors();
                    if (typeof renderTmsTruckManagement === 'function') renderTmsTruckManagement();
                    if (typeof renderAllDatabaseViews === 'function') renderAllDatabaseViews();
                } else if (p === 'operasional' || p === 'ops') {
                    if (typeof renderAllDatabaseViews === 'function') renderAllDatabaseViews();
                    if (typeof window.renderYardOpnameState === 'function') window.renderYardOpnameState(db);
                    if (typeof window.renderWcsMheViews === 'function') window.renderWcsMheViews(db);
                    if (typeof populateTmsAndWmsSelectors === 'function') populateTmsAndWmsSelectors();
                    if (typeof renderTmsTruckManagement === 'function') renderTmsTruckManagement();
                } else if (p === 'erp' || p === 'billing') {
                    if (typeof renderErpPageFromDb === 'function') renderErpPageFromDb();
                } else if (p === 'customs') {
                    if (typeof renderCustomsQueueFromDb === 'function') renderCustomsQueueFromDb();
                } else if (p === 'security') {
                    if (typeof renderSecurityFromDb === 'function') renderSecurityFromDb();
                    if (typeof plbUpdateGeofenceTelemetry === 'function') plbUpdateGeofenceTelemetry();
                    if (typeof window.renderBcpRiskMatrix === 'function') window.renderBcpRiskMatrix(db);
                    if (typeof this.syncInboundSecurityPanel === 'function') this.syncInboundSecurityPanel();
                } else if (p === 'poc' || p === 'api' || p === 'simulasi_api') {
                    if (typeof renderPocPage === 'function') renderPocPage();
                    if (typeof window.pocRenderDlqPanel === 'function') window.pocRenderDlqPanel();
                } else if (p === 'ai' || p === 'agent' || p === 'ai_agent') {
                    if (typeof renderAiAgentPage === 'function') renderAiAgentPage();
                } else if (p === 'settings') {
                    if (typeof renderSettingsLiveSyslog === 'function') renderSettingsLiveSyslog();
                } else if (p === '3d' || p === 'simulasi') {
                    if (typeof this.renderInboundGuidedUI === 'function') this.renderInboundGuidedUI();
                    if (typeof this.renderInboundYardVisualGrid === 'function') this.renderInboundYardVisualGrid();
                    if (typeof this.renderInboundActivityLog === 'function') this.renderInboundActivityLog();
                }
                if (this._dirtyPages) delete this._dirtyPages[p];
            },

            init() {
                this.cacheUI();
                try {
                    const urlParams0 = new URLSearchParams(window.location.search);
                    const hash0 = window.location.hash.replace('#').toLowerCase();
                    const p0 = (urlParams0.get('page') || urlParams0.get('view') || hash0 || '').toLowerCase();
                    if (p0) this.currentPageId = (p0 === 'simulasi' ? '3d' : p0);
                    else if (!document.getElementById('page-dashboard')?.classList.contains('hidden')) this.currentPageId = 'dashboard';
                    else if (!document.getElementById('page-3d')?.classList.contains('hidden')) this.currentPageId = '3d';
                    else this.currentPageId = 'landing';
                } catch (e) {}

                // Initialize state from MySQL preloaded data if available
                if (window.INITIAL_DB_DATA) {
                    this.onDatabaseUpdated(window.INITIAL_DB_DATA);
                    if (window.INITIAL_DB_DATA.outboundExports && window.INITIAL_DB_DATA.outboundExports.length > 0) {
                        this.applyOutboundContainerToHud(window.INITIAL_DB_DATA.outboundExports[0]);
                    }
                }
                // Background sync with MySQL API
                this.syncDatabaseState();

                // Lazy 3D Initialization: only construct the Three.js WebGL port world immediately if starting on 3D page
                if (this.currentPageId === '3d') {
                    try { sim3D.init(); } catch (err) { console.error('3D initialization failed:', err); }
                }
                // Top command navigation is permanent; legacy sidebar visibility state is intentionally ignored.
                this.switchTab('simulasi');
                
                // Deep link support for opening specific page via ?page= or #hash
                try {
                    const urlParams = new URLSearchParams(window.location.search);
                    const hash = window.location.hash.replace('#').toLowerCase();
                    const targetPage = (urlParams.get('page') || urlParams.get('view') || hash || '').toLowerCase();
                    if (targetPage === '3d' || targetPage === 'simulasi') {
                        this.switchPage('3d');
                        const camParam = urlParams.get('cam');
                        if (camParam && typeof sim3D !== 'undefined' && sim3D.setCameraPreset) {
                            setTimeout(() => {
                                sim3D.setCameraPreset(camParam.toUpperCase(), true);
                            }, 200);
                        }
                    } else if (targetPage && ['dashboard', 'input', 'poc', 'api', 'simulasi_api', 'operasional', 'ops', 'erp', 'billing', 'customs', 'security', 'ai', 'agent', 'ai_agent', 'settings'].includes(targetPage)) {
                        this.switchPage(targetPage);
                    }
                } catch(e) { /* ignore url parse error */ }
                
                // --- AWAL KODE BARU: Listener Tombol F/E ala Roblox (with input focus guard!) ---
                window.addEventListener('keydown', (e) => {
                    const tag = (e.target && e.target.tagName) ? e.target.tagName.toUpperCase() : '';
                    if (tag === 'INPUT' || tag === 'TEXTAREA' || tag === 'SELECT' || (e.target && e.target.isContentEditable)) {
                        return;
                    }
                    const key = e.key.toLowerCase();
                    if (key === 'e' && sim3D.driveMode) {
                        sim3D.exitDriveMode();
                        return;
                    }

                    if (key === 'g' && sim3D.weaponEquipped) {
                        sim3D.dropWeapon();
                        return;
                    }
                    if (key === 'r' && sim3D.weaponEquipped) {
                        sim3D.reloadWeapon();
                        return;
                    }

                    if (key === 'f' || key === 'e') {
                        if (sim3D.activePromptTarget === "Ambil Senjata") {
                            sim3D.initWeaponAudio();
                            sim3D.equipWeapon();
                            document.getElementById('roblox-prompt').classList.add('hidden');
                            return;
                        }
                        if (sim3D.activePromptTarget === "Drive Truck") {
                            sim3D.enterDriveMode();
                        }
                        else if (sim3D.activePromptTarget === "Periksa Dokumen" && this.state.awaitingInspection) {
                            this.state.awaitingInspection = false;
                            document.getElementById('roblox-prompt').classList.add('hidden');
                            
                            const overlay = document.getElementById('inspection-overlay');
                            overlay.classList.remove('hidden');
                            const modalBox = overlay.querySelector('.glass-modal');
                            modalBox.classList.remove('anim-paper'); 
                            void modalBox.offsetWidth; 
                            modalBox.classList.add('anim-paper');
                            
                            this.log('Membaca dokumen ceklis...', 'info');
                        } 
                        else if (sim3D.activePromptTarget === "Buka Gerbang" && this.state.awaitingGateOpen) {
                            this.state.awaitingGateOpen = false;
                            document.getElementById('roblox-prompt').classList.add('hidden');
                            if (typeof this.openGateManual === 'function') {
                                this.openGateManual();
                            } else if (typeof sim3D !== 'undefined' && sim3D.setBarrierGateOpen) {
                                sim3D.setBarrierGateOpen(true);
                                this.log('Gerbang Gate-In dibuka secara manual.', 'action');
                            }
                        }
                        else if (sim3D.activePromptTarget === "Periksa Dokumen Keluar" && this.state.awaitingOutboundInspection) {
                            this.inspectOutboundDocuments();
                        }
                        else if (sim3D.activePromptTarget === "Angkat Gerbang" && this.state.awaitingOutboundGateOpen) {
                            this.openOutboundGateManual();
                        }
                        else if (sim3D.activePromptTarget === "Turunkan Kontainer" && this.state.awaitingContainerLoad) {
                            this.state.awaitingContainerLoad = false;
                            document.getElementById('roblox-prompt').classList.add('hidden');
                            this.loadContainerManual();
                        }
                        else {
                            if (this.state.awaitingInspection || this.state.awaitingGateOpen || this.state.awaitingContainerLoad) {
                                this.log('Anda terlalu jauh dari target! Dekati objek yang dituju untuk berinteraksi.', 'warn');
                            }
                        }
                    }
                });
                // --- AKHIR KODE BARU ---

                this.log('Sistem Operasional Logistik PLB Online. Wi-Fi 6 Connected.', 'system');
                this.log('Koneksi Gateway CEISA 4.0 Bea Cukai: STATUS READY.', 'system');
                this.setStep(-1);
                this.setSpeed(1);

                setInterval(() => {
                    this.ui.clock.innerText = new Date().toLocaleTimeString('id-ID') + ' WIB';
                }, 1000);

                this.nextTruck();
                this.scheduleArrival();

                setInterval(() => {
                    if (this.state.isArrived && !this.state.isCleared) {
                        this.state.battery = Math.max(1, this.state.battery - 0.2);
                        if (this.ui.battery.innerText !== '-') this.ui.battery.innerText = Math.round(this.state.battery) + '%';
                    }
                }, 2500);

                setTimeout(() => this.initDashboardCharts(), 120);

                const urlParams = new URLSearchParams(window.location.search);
                const pageParam = (urlParams.get('page') || urlParams.get('view') || urlParams.get('tab') || '').toLowerCase();
                if (pageParam === '3d' || pageParam === 'simulasi') {
                    this.switchPage('3d');
                } else if (pageParam === 'input') {
                    this.switchPage('input');
                } else if (pageParam === 'poc' || pageParam === 'api' || pageParam === 'simulasi_api') {
                    this.switchPage('poc');
                } else if (['ops', 'operasional', 'yard', 'tms', 'inbound', 'outbound', 'dwelling'].includes(pageParam)) {
                    this.switchPage('operasional');
                    const targetTab = (urlParams.get('tab') || urlParams.get('view') || (pageParam === 'tms' ? 'tms' : '')).toLowerCase();
                    if (['inbound', 'outbound', 'dwelling', 'yard', 'tms'].includes(targetTab) && typeof switchOpsTab === 'function') {
                        switchOpsTab(targetTab);
                    }
                } else if (pageParam === 'erp' || pageParam === 'billing') {
                    this.switchPage('erp');
                } else if (pageParam === 'customs') {
                    this.switchPage('customs');
                } else if (pageParam === 'security') {
                    this.switchPage('security');
                    if (urlParams.get('sec_tab') === 'audit' && typeof switchSecTab === 'function') {
                        switchSecTab('audit');
                    }
                } else if (pageParam === 'ai' || pageParam === 'agent' || pageParam === 'ai_agent') {
                    this.switchPage('ai');
                } else if (pageParam === 'settings') {
                    this.switchPage('settings');
                } else if (pageParam === 'landing' || (pageParam === '' && !urlParams.get('demo_outbound') && !urlParams.get('modal') && !urlParams.get('doc'))) {
                    this.switchPage('landing');
                }

                const demoOutbound = urlParams.get('demo_outbound');
                if (demoOutbound) {
                    setTimeout(() => {
                        const chk = document.getElementById('chk-outbound-auto') || document.getElementById('chk-auto-outbound');
                        if (chk) chk.checked = false;
                        this.outboundState.auto = false;
                        if (demoOutbound === '1') {
                            this.outboundStage1RegisterStuffing(true);
                        } else if (demoOutbound === '2') {
                            this.outboundStage1RegisterStuffing(true);
                            this.outboundStage2RequestNPE(true);
                        } else if (demoOutbound === '3') {
                            this.outboundStage1RegisterStuffing(true);
                            this.outboundStage3CustomsSeal(true);
                        } else if (demoOutbound === '3_tamper') {
                            this.outboundStage1RegisterStuffing(true);
                            this.outboundSimulateTamper();
                        } else if (demoOutbound === '4') {
                            this.outboundStage1RegisterStuffing(true);
                            this.outboundStage4YardDropoff();
                            this.completeOutboundStage4WMSUpdate();
                        } else if (demoOutbound === '5') {
                            this.outboundStage1RegisterStuffing(true);
                            this.outboundStage5LoadToShip();
                            this.completeOutboundStage5Shipped();
                        }
                    }, 600);
                }

                const modalParam = urlParams.get('modal') || urlParams.get('doc');
                if (modalParam === 'doc' || modalParam === 'sppb') {
                    setTimeout(() => this.generateCustomsOfficialDoc('SPPB'), 300);
                } else if (modalParam === 'npe') {
                    setTimeout(() => this.generateCustomsOfficialDoc('NPE'), 300);
                }
            },

            switchTab(tabName) {
                ['ops', 'simulasi', 'manifest', 'fleet', 'wms', 'layers', 'dwelling', 'customs'].forEach(t => {
                    const sec = document.getElementById('tab-' + t);
                    if (sec) sec.classList.toggle('hidden', t !== tabName);
                });
                if (tabName === 'simulasi') sim3D.onResize();
            },

            switchPage(pageId) {
                this.currentPageId = String(pageId || 'landing').toLowerCase();
                if (this.currentPageId === 'simulasi') this.currentPageId = '3d';
                const pageLanding = document.getElementById('page-landing');
                const pageDashboard = document.getElementById('page-dashboard');
                const pageInput = document.getElementById('page-input');
                const pagePoc = document.getElementById('page-poc');
                const page3d = document.getElementById('page-3d');
                const pageOps = document.getElementById('page-operasional');
                const pageErp = document.getElementById('page-erp');
                const pageCustoms = document.getElementById('page-customs');
                const pageSecurity = document.getElementById('page-security');
                const pageAi = document.getElementById('page-ai');
                const pageSettings = document.getElementById('page-settings');

                const sidebarEl = document.getElementById('plb-sidebar');
                const reopenEl = document.getElementById('btn-reopen-sidebar');
                const isLandingTarget = (pageId === 'landing');
                if (sidebarEl) sidebarEl.classList.toggle('hidden', isLandingTarget);
                if (reopenEl) {
                    if (isLandingTarget) reopenEl.classList.add('hidden');
                    else reopenEl.classList.toggle('hidden', !document.body.classList.contains('sidebar-collapsed'));
                }

                // Sync Guided Cross-Page Handoff Banner visibility
                const handoffBar = document.getElementById('plb-handoff-banner');
                if (handoffBar) {
                    const keepBanner = Boolean(
                        this.guidedHandoff &&
                        this.guidedHandoff.active &&
                        this.guidedHandoff.targetPage === pageId &&
                        pageId !== '3d' &&
                        pageId !== 'simulasi' &&
                        pageId !== 'landing' );
                    handoffBar.classList.toggle('hidden', !keepBanner);
                }

                const btnDashboard = document.getElementById('btn-nav-dashboard');
                const btnInput = document.getElementById('btn-nav-input');
                const btnPoc = document.getElementById('btn-nav-poc');
                const btn3d = document.getElementById('btn-nav-3d');
                const btnOps = document.getElementById('btn-nav-ops');
                const btnErp = document.getElementById('btn-nav-erp');
                const btnCustoms = document.getElementById('btn-nav-customs');
                const btnSecurity = document.getElementById('btn-nav-security');
                const btnAi = document.getElementById('btn-nav-ai');
                const btnSettings = document.getElementById('btn-nav-settings');

                const navButtons = [
                    'btn-nav-landing', 'btn-nav-dashboard', 'btn-nav-input', 'btn-nav-poc', 'btn-nav-3d', 'btn-nav-ops',
                    'btn-nav-erp', 'btn-nav-customs', 'btn-nav-security', 'btn-nav-ai', 'btn-nav-settings' ];

                navButtons.forEach(btnId => {
                    const btn = document.getElementById(btnId);
                    if (!btn) return;
                    if (btnId === 'btn-nav-ai') {
                        btn.className = 'w-full flex items-center justify-between gap-2 px-3 py-2 text-[13px] font-medium text-[#3D372F] hover:bg-[#DFD7C6] hover:text-[#1F1D1A] transition';
                    } else {
                        btn.className = 'w-full flex items-center gap-2.5 px-3 py-2 text-[13px] font-medium text-[#3D372F] hover:bg-[#DFD7C6] hover:text-[#1F1D1A] transition';
                    }
                });

                // Hide all main pages first
                if (pageLanding) pageLanding.classList.add('hidden');
                if (pageDashboard) pageDashboard.classList.add('hidden');
                if (pageInput) pageInput.classList.add('hidden');
                if (pagePoc) pagePoc.classList.add('hidden');
                if (page3d) page3d.classList.add('hidden');
                if (pageOps) pageOps.classList.add('hidden');
                if (pageErp) pageErp.classList.add('hidden');
                if (pageCustoms) pageCustoms.classList.add('hidden');
                if (pageSecurity) pageSecurity.classList.add('hidden');
                if (pageAi) pageAi.classList.add('hidden');
                if (pageSettings) pageSettings.classList.add('hidden');

                const activeBtnClass = 'tos-nav-active w-full flex items-center gap-2.5 px-3 py-2 text-[13px] font-semibold bg-[#FBF9F5] text-[#1B4D63] transition';

                if (pageId === 'landing') {
                    if (pageLanding) {
                        pageLanding.classList.remove('hidden');
                        pageLanding.scrollTop = 0;
                    }
                    if (typeof window.renderLandingPageFromDb === 'function') window.renderLandingPageFromDb(window.INITIAL_DB_DATA);
                    if (typeof window.plbRefreshIcons === 'function') window.plbRefreshIcons();
                } else if (pageId === 'dashboard') {
                    if (pageDashboard) pageDashboard.classList.remove('hidden');
                    if (btnDashboard) btnDashboard.className = activeBtnClass;
                    this.renderActivePageModules('dashboard');
                } else if (pageId === 'input') {
                    if (pageInput) pageInput.classList.remove('hidden');
                    if (btnInput) btnInput.className = activeBtnClass;
                    this.renderActivePageModules('input');
                } else if (pageId === 'poc' || pageId === 'api' || pageId === 'simulasi_api') {
                    if (pagePoc) pagePoc.classList.remove('hidden');
                    if (btnPoc) btnPoc.className = activeBtnClass;
                    this.renderActivePageModules('poc');
                    if (typeof window.plbRenderMermaidDiagrams === 'function') setTimeout(() => window.plbRenderMermaidDiagrams('poc-mermaid-canvas'), 80);
                } else if (pageId === '3d' || pageId === 'simulasi') {
                    if (page3d) page3d.classList.remove('hidden');
                    this.switchTab('simulasi');
                    if (btn3d) btn3d.className = activeBtnClass;
                    this.renderActivePageModules('3d');
                    setTimeout(() => {
                        if (typeof sim3D !== 'undefined') {
                            if (!sim3D.initialized && typeof sim3D.init === 'function') {
                                sim3D.init();
                            } else if (typeof sim3D.resumeLoop === 'function') {
                                sim3D.resumeLoop();
                            } else if (sim3D.onResize) {
                                sim3D.onResize();
                            }
                        }
                        if (typeof this.showStageDirectorOverlay === 'function') {
                            const fMode = (this.outboundState && this.outboundState.mode === 'OUTBOUND') ? 'OUTBOUND' : 'INBOUND';
                            const stg = fMode === 'OUTBOUND' ? Math.max(1, Number((this.outboundData && this.outboundData.current_stage) || 1))
                                : Number((this.activeInboundContainer && this.activeInboundContainer.current_stage) || 0);
                            this.showStageDirectorOverlay(fMode, stg);
                        }
                    }, 60);
                } else if (pageId === 'operasional' || pageId === 'ops') {
                    if (pageOps) pageOps.classList.remove('hidden');
                    if (btnOps) btnOps.className = activeBtnClass;
                    this.renderActivePageModules('operasional');
                } else if (pageId === 'erp' || pageId === 'billing') {
                    if (pageErp) pageErp.classList.remove('hidden');
                    if (btnErp) btnErp.className = activeBtnClass;
                    this.renderActivePageModules('erp');
                    if (typeof window.plbRenderMermaidDiagrams === 'function') setTimeout(() => window.plbRenderMermaidDiagrams('erp-mermaid-canvas'), 80);
                } else if (pageId === 'customs') {
                    if (pageCustoms) pageCustoms.classList.remove('hidden');
                    if (btnCustoms) btnCustoms.className = activeBtnClass;
                    this.renderActivePageModules('customs');
                } else if (pageId === 'security') {
                    if (pageSecurity) pageSecurity.classList.remove('hidden');
                    if (btnSecurity) btnSecurity.className = activeBtnClass;
                    this.renderActivePageModules('security');
                    if (typeof window.plbRefreshGeofenceMap === 'function') {
                        setTimeout(() => window.plbRefreshGeofenceMap(), 120);
                    }
                } else if (pageId === 'ai' || pageId === 'agent' || pageId === 'ai_agent') {
                    if (pageAi) pageAi.classList.remove('hidden');
                    if (btnAi) btnAi.className = 'tos-nav-active w-full flex items-center justify-between gap-2 px-3 py-2 text-[13px] font-semibold bg-[#FBF9F5] text-[#1B4D63] transition';
                    this.renderActivePageModules('ai');
                } else if (pageId === 'settings') {
                    if (pageSettings) pageSettings.classList.remove('hidden');
                    if (btnSettings) btnSettings.className = activeBtnClass;
                    this.renderActivePageModules('settings');
                }
                if (typeof window.plbRefreshIcons === 'function') window.plbRefreshIcons();
            },

            toggleSidebar() {
                // Legacy compatibility only. The Phase 6 top command bar is permanent.
                document.body.classList.remove('sidebar-hidden');
                try { localStorage.removeItem('plb_sidebar_hidden'); } catch(e) {}
            },

            restoreSidebarPreference() {
                // Legacy sidebar state is intentionally ignored in Phase 6.
                try { localStorage.removeItem('plb_sidebar_hidden'); } catch(e) {}
                document.body.classList.remove('sidebar-hidden');
            },

            openOps(view) {
                if (view === 'simulasi') {
                    this.switchTab('simulasi');
                    document.querySelectorAll('.ops-nav').forEach(el => el.className = 'ops-nav w-full flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs font-semibold text-slate-400 hover:text-white hover:bg-[#EFE9DE] transition-all');
                    const active = document.getElementById('nav-ops-simulasi');
                    if (active) active.className = 'ops-nav active w-full flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs font-bold bg-blue-600 text-white shadow-lg  transition-all';
                    setTimeout(() => sim3D.onResize(), 20);
                    return;
                }
                this.switchTab('ops');
                document.querySelectorAll('.ops-nav').forEach(el => el.className = 'ops-nav w-full flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs font-semibold text-slate-400 hover:text-white hover:bg-[#EFE9DE] transition-all');
                const active = document.getElementById('nav-ops-' + view);
                if (active) active.className = 'ops-nav active w-full flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs font-bold bg-blue-600 text-white shadow-lg  transition-all';
                try {
                    this.renderOpsPanel(view);
                } catch (err) {
                    console.error('Operations module failed:', view, err);
                    const el = document.getElementById('ops-workspace');
                    if (el) {
                        el.innerHTML = `<div class=\"p-6 rounded-2xl border border-red-500/30 bg-red-500/5 text-red-200\"><div class=\"font-black text-sm\">Module gagal dimuat</div><div class=\"text-xs text-slate-400 mt-2\">${view} — ${String(err.message || err)}</div><button onclick=\"app.openOps('control')\" class=\"mt-4 px-3 py-2 rounded-lg bg-blue-600 text-white text-xs font-bold\">Kembali ke Control Tower</button></div>`;
                    }
                }
            },

            renderOpsPanel(view = 'control') {
                const el = document.getElementById('ops-workspace');
                if (!el) return;
                const s = this.state, d = this.data;
                const cleared = s.isCleared ? 'CLEARED' : (s.isTampered ? 'ALERT' : 'PENDING');
                const gate01 = sim3D.gateAngleCurrent > 1.0 ? 'OPEN' : 'CLOSED';
                const gate02 = sim3D.gateOutAngleCurrent > 1.0 ? 'OPEN' : 'CLOSED';
                const lock = s.isTampered ? 'TAMPER' : (s.isCleared ? 'UNLOCKED' : 'LOCKED');
                const pill = (txt, cls='emerald') => `<span class="px-2 py-1 rounded-lg bg-${cls}-500/10 border border-${cls}-500/30 text-${cls}-400 text-[11px] font-black">${txt}</span>`;
                const card = (title, value, sub, icon, cls) => `<div class="bg-[#FBF9F5] border border-[#DDD5C5] text-[#1F1D1A] rounded-2xl p-4"><div class="flex items-center justify-between"><span class="text-[11px] uppercase font-bold text-slate-500">${title}</span><i class="fa-solid ${icon} text-${cls}-400"></i></div><div class="text-2xl font-bold text-[#1F1D1A] mt-2">${value}</div><div class="text-[11px] text-slate-500 mt-1">${sub}</div></div>`;
                let body = '';

                if (view === 'control') {
                    const cases=Object.values(this.cases);
                    const total=cases.length;
                    const clearedCount=cases.filter(c=>c.customsStatus==='CLEARED').length;
                    const holdCount=cases.filter(c=>c.customsStatus==='HOLD'||c.gateStatus==='BLOCKED').length;
                    const readyOut=cases.filter(c=>c.customsStatus==='CLEARED'&&c.esealStatus==='RELEASED'&&c.rfidStatus==='DETECTED').length;
                    const exceptionCount=this.getExceptions().length;
                    const occupied=new Set(cases.map(c=>c.yardLocation).filter(Boolean)).size;
                    const occupancyPct=Math.round((occupied/this.yardCapacity)*100);
                    const clearPct=total?Math.round(clearedCount/total*100):0;
                    const recent=this.getOperationalTimeline(8);
                    body = `<div class="grid grid-cols-2 lg:grid-cols-6 gap-3 mb-5"> ${card('Cases', total, 'active shipment registry', 'fa-boxes-stacked', 'cyan')}
                        ${card('Cleared', clearedCount, clearPct+'% clearance rate', 'fa-circle-check', 'emerald')}
                        ${card('Exceptions', exceptionCount, holdCount+' cases constrained', 'fa-triangle-exclamation', exceptionCount?'red':'emerald')}
                        ${card('Gate Ready', readyOut, 'eligible for Gate Out', 'fa-road-barrier', readyOut?'emerald':'amber')}
                        ${card('Yard Occupancy', occupancyPct+'%', occupied+'/'+this.yardCapacity+' slots', 'fa-warehouse', occupancyPct>85?'red':'blue')}
                        ${card('CEISA Tx', this.ceisaTransactions.length, 'tracked transactions', 'fa-cloud-arrow-up', 'violet')}
                    </div> <div class="grid xl:grid-cols-12 gap-4"> <div class="xl:col-span-8 bg-[#FBF9F5] border border-[#DDD5C5] text-[#1F1D1A] rounded-2xl p-5"> <div class="flex flex-wrap justify-between items-start gap-3"> <div><div class="text-[11px] uppercase tracking-widest text-blue-400 font-black">PHASE 5 / OPERATIONS COMMAND</div><h2 class="text-xl font-bold text-[#1F1D1A] mt-1">PLB Control Tower</h2><p class="text-xs text-slate-500 mt-1">Satu layar untuk shipment, customs, yard, security, CEISA, dan gate release.</p></div> <div class="flex flex-wrap gap-2">${pill('SYSTEM ONLINE','emerald')}${pill(this.phase5.activeRole,'blue')}</div> </div> <div class="grid md:grid-cols-5 gap-2 mt-5 text-center text-[11px] font-black uppercase"> <div class="p-3 rounded-xl bg-blue-500/10 border border-blue-500/20 text-blue-300">01<br><span class="text-white">PORT / GATE</span></div> <div class="p-3 rounded-xl bg-[#1B4D63]/10 border border-[#B4CED9] text-[#1B4D63]">02<br><span class="text-white">RFID / E-SEAL</span></div> <div class="p-3 rounded-xl bg-amber-500/10 border border-amber-500/20 text-amber-300">03<br><span class="text-white">YARD / WMS</span></div> <div class="p-3 rounded-xl bg-[#1B4D63] border border-[#B4CED9] text-[#1B4D63]">04<br><span class="text-white">CUSTOMS / CEISA</span></div> <div class="p-3 rounded-xl bg-emerald-500/10 border border-emerald-500/20 text-emerald-300">05<br><span class="text-white">RELEASE</span></div> </div> <div class="grid md:grid-cols-4 gap-2 mt-4"> <button onclick="app.triggerArrival()" class="p-3 rounded-xl bg-blue-600 hover:bg-blue-500 text-white text-xs font-bold"><i class="fa-solid fa-truck-ramp-box mr-2"></i>Start Inbound</button> <button onclick="app.submitCaseToCEISA()" class="p-3 rounded-xl bg-[#1B4D63] hover:bg-[#1B4D63] text-white text-xs font-bold"><i class="fa-solid fa-cloud-arrow-up mr-2"></i>Send CEISA</button> <button onclick="app.openOps('alerts')" class="p-3 rounded-xl bg-red-900/70 hover:bg-red-800 text-white text-xs font-bold"><i class="fa-solid fa-triangle-exclamation mr-2"></i>Exceptions (${exceptionCount})</button> <button onclick="app.openOps('simulasi')" class="p-3 rounded-xl bg-[#1B4D63] hover:bg-[#143B4D] text-[#FBF9F5] text-xs font-bold"><i class="fa-solid fa-cubes mr-2"></i>Open 3D</button> </div> <div class="mt-5 bg-[#FBF9F5] border border-[#DDD5C5] text-[#1F1D1A] rounded-xl overflow-hidden"> <div class="px-4 py-3 border-b border-[#DDD5C5] flex justify-between items-center"><div><b class="text-xs text-white">Operational Timeline</b><div class="text-[11px] text-slate-500">Latest events across all cases</div></div><button onclick="app.openOps('audit')" class="text-[11px] text-blue-300 font-bold">VIEW AUDIT →</button></div> <div class="divide-y divide-slate-800/70">${recent.map(e=>`<div class="px-4 py-2.5 flex items-center gap-3"><div class="w-2 h-2 rounded-full ${e.severity==='CRITICAL'?'bg-red-400':e.severity==='HIGH'?'bg-amber-400':'bg-emerald-400'}"></div><div class="text-[11px] text-slate-500 w-28 shrink-0">${e.time}</div><div class="text-[11px] font-bold text-[#1B4D63] w-28 shrink-0">${e.container}</div><div class="text-[11px] text-slate-300 truncate">${e.event}</div><div class="ml-auto text-[11px] text-slate-500">${e.actor}</div></div>`).join('') || '<div class="p-5 text-center text-slate-500 text-xs">Belum ada event operasional.</div>'}</div> </div> </div> <div class="xl:col-span-4 space-y-4"> <div class="bg-[#FBF9F5] border border-[#DDD5C5] text-[#1F1D1A] rounded-2xl p-5"> <div class="flex justify-between items-center"><div><h3 class="text-sm font-bold text-[#1F1D1A]">Active Case</h3><p class="text-[11px] text-slate-500">Single operational identity</p></div><button onclick="app.openCase(this.dataset.id)" data-id="${this.activeCaseId}" class="text-[11px] text-blue-300 font-bold">DETAIL</button></div> <div class="mt-4 space-y-2 text-xs"><div class="flex justify-between"><span class="text-slate-500">Container</span><b class="font-mono text-white">${this.activeCaseId}</b></div><div class="flex justify-between"><span class="text-slate-500">Shipment</span><b class="font-mono text-[#1B4D63]">${this.getCase(this.activeCaseId)?.shipmentId||'-'}</b></div><div class="flex justify-between"><span class="text-slate-500">Customs</span>${pill(this.getCase(this.activeCaseId)?.customsStatus||'-',this.getCase(this.activeCaseId)?.customsStatus==='CLEARED'?'emerald':'amber')}</div><div class="flex justify-between"><span class="text-slate-500">Yard</span><b class="text-white">${this.getCase(this.activeCaseId)?.yardLocation||'-'}</b></div></div> </div> <div class="bg-[#FBF9F5] border border-[#DDD5C5] text-[#1F1D1A] rounded-2xl p-5"><div class="flex justify-between items-center"><h3 class="text-sm font-bold text-[#1F1D1A]">Yard Heatmap</h3><span class="text-[11px] text-slate-500">${occupancyPct}% occupied</span></div><div class="grid grid-cols-2 gap-2 mt-4">${((window.INITIAL_DB_DATA && Array.isArray(window.INITIAL_DB_DATA.yardSlots) && window.INITIAL_DB_DATA.yardSlots.length) ? window.INITIAL_DB_DATA.yardSlots.map(s => s.slot_code) : ['A-01','A-02','B-01','C-01']).map(slot=>{const c=cases.find(x=>x.yardLocation===slot);const hot=c?.customsStatus==='HOLD';return `<button onclick="app.openCase('${c?.containerNo||this.activeCaseId}');app.openOps('yard')" class="text-left p-3 rounded-xl border ${hot?'border-red-500/40 bg-red-500/10':'border-[#DDD5C5] bg-[#EFE9DE]'}"><div class="text-[11px] text-slate-500">${slot}</div><div class="text-[11px] font-black ${hot?'text-red-300':'text-white'} mt-1">${c?.containerNo||'EMPTY'}</div><div class="text-[11px] text-slate-500 mt-1">${c?.customsStatus||'AVAILABLE'}</div></button>`}).join('')}</div></div> <div class="grid grid-cols-2 gap-2"><button onclick="app.exportOperationsReport()" class="p-3 rounded-xl bg-[#143B4D] hover:bg-[#1B4D63] text-white text-[11px] font-black"><i class="fa-solid fa-file-export mr-1"></i>REPORT</button><button onclick="app.exportManifestCSV()" class="p-3 rounded-xl bg-[#1B4D63] hover:bg-[#143B4D] text-[#FBF9F5] text-[11px] font-black"><i class="fa-solid fa-file-csv mr-1"></i>CSV</button></div> </div> </div>`;
                } else if (view === 'containers') {
                    body = `<div class="bg-[#FBF9F5] border border-[#DDD5C5] text-[#1F1D1A] rounded-2xl p-5"><div class="flex justify-between items-center mb-4"><div><h2 class="text-lg font-bold text-[#1F1D1A]">Container Management</h2><p class="text-xs text-slate-500">Manifest, identity, E-Seal and operational status.</p></div><button onclick="app.switchTab('manifest')" class="px-3 py-2 rounded-lg bg-[#EFE9DE] text-xs font-bold text-[#1F1D1A]">Open Manifest</button></div><input oninput="app.filterOpsContainers(this.value)" placeholder="Search Container ID / E-Seal / Truck..." class="w-full mb-4 bg-[#FBF9F5] border border-[#DDD5C5] text-[#1F1D1A] rounded-xl px-4 py-3 text-xs text-white outline-none focus:border-blue-500"><div id="ops-container-table" class="overflow-x-auto"></div></div>`;
                } else if (view === 'gate') {
                    const c = this.getCase(this.activeCaseId);
                    const gateAllowed = c.customsStatus === 'CLEARED' && c.esealStatus === 'RELEASED' && c.rfidStatus === 'DETECTED';
                    const gateState = gateAllowed ? 'OPEN / RELEASE' : (c.gateStatus === 'BLOCKED' ? 'BLOCKED' : 'WAITING');
                    body = `<div class="grid lg:grid-cols-3 gap-4"> <div class="lg:col-span-2 bg-[#FBF9F5] border border-[#DDD5C5] text-[#1F1D1A] rounded-2xl p-5"> <div class="flex justify-between items-start"> <div><h2 class="text-lg font-bold text-[#1F1D1A]">Truck & Gate</h2><p class="text-xs text-slate-500 mt-1">${c.containerNo} · ${c.truckPlate}</p></div> ${pill(gateState, gateAllowed?'emerald':gateState==='BLOCKED'?'red':'amber')}
                            </div> <div class="grid md:grid-cols-3 gap-3 mt-5"> ${card('RFID',c.rfidStatus,'identity scan','fa-satellite-dish',c.rfidStatus==='DETECTED'?'violet':'slate')}
                                ${card('Customs',c.customsStatus,'clearance','fa-shield-halved',c.customsStatus==='CLEARED'?'emerald':'amber')}
                                ${card('E-Seal',c.esealStatus,'seal state','fa-lock',c.esealStatus==='RELEASED'?'emerald':'cyan')}
                            </div> <div class="mt-5 p-4 rounded-xl bg-[#FBF9F5] border border-[#DDD5C5] text-[#1F1D1A]"> <div class="text-[11px] uppercase tracking-widest text-slate-500 font-black">GATE RELEASE CHECKLIST</div> <div class="space-y-2 mt-3 text-xs"> <div class="flex justify-between"><span class="text-slate-400">Container identity</span><b class="${c.rfidStatus==='DETECTED'?'text-[#1F6B48]':'text-red-400'}">${c.rfidStatus}</b></div> <div class="flex justify-between"><span class="text-slate-400">Customs clearance</span><b class="${c.customsStatus==='CLEARED'?'text-[#1F6B48]':'text-amber-400'}">${c.customsStatus}</b></div> <div class="flex justify-between"><span class="text-slate-400">E-Seal authorization</span><b class="${c.esealStatus==='RELEASED'?'text-[#1F6B48]':'text-[#1B4D63]'}">${c.esealStatus}</b></div> <div class="flex justify-between"><span class="text-slate-400">Gate status</span><b class="${gateAllowed?'text-[#1F6B48]':'text-amber-400'}">${c.gateStatus}</b></div> </div> </div> <div class="flex flex-wrap gap-2 mt-4"> <button onclick="app.gateInCase()" class="px-4 py-2 rounded-lg bg-blue-600 text-white text-xs font-bold">GATE IN</button> <button onclick="app.manualRFIDScan()" class="px-4 py-2 rounded-lg bg-[#1B4D63] text-white text-xs font-bold">RFID SCAN</button> <button onclick="app.requestGateOut()" class="px-4 py-2 rounded-lg bg-emerald-700 text-white text-xs font-bold">REQUEST GATE OUT</button> </div> </div> <div class="bg-[#FBF9F5] border border-[#DDD5C5] text-[#1F1D1A] rounded-2xl p-5"> <h3 class="text-sm font-bold text-[#1F1D1A]">Gate Rule</h3> <p class="text-xs text-slate-400 mt-2">Gate Out hanya boleh setelah RFID valid, Customs CLEARED, dan E-Seal RELEASED.</p> <div class="mt-4 p-3 rounded-xl bg-[#FBF9F5] border border-[#DDD5C5] text-[#1F1D1A] text-xs text-slate-300">Truck: <b class="text-white">${c.truckPlate}</b><br>Destination: <b class="text-white">${c.destination}</b></div> </div> </div>`;
                } else if (view === 'yard') {
                    const c = this.getCase(this.activeCaseId);
                    const slots = [
                        ['A01-03','YARD A','IN YARD','MSCU1234567','ACTIVE'],
                        ['A08-01','YARD A','CLEARED STOCK','CMAU9087123','AVAILABLE'],
                        ['A17-02','WAREHOUSE A','PLB STORAGE','TGHU8842011','AVAILABLE'],
                        ['B11-04','YARD B','CUSTOMS HOLD','OOLU2219045','HOLD']
                    ];
                    const slotCards = slots.map(z => `<button onclick="app.assignYardSlot('${z[0]}')" class="text-left p-4 rounded-xl bg-[#EFE9DE] border ${z[0]===c.yardLocation?'border-blue-500/60':'border-[#DDD5C5]'}"> <div class="flex justify-between"><b class="text-white">${z[0]}</b><span class="text-[11px] font-black ${z[4]==='HOLD'?'text-red-400':'text-[#1F6B48]'}">${z[4]}</span></div> <div class="text-[11px] text-slate-500 mt-1">${z[1]} · ${z[2]}</div> <div class="text-xs text-[#1B4D63] font-mono mt-3">${z[3]}</div> </button>`).join('');
                    body = `<div class="space-y-4"> <div class="bg-[#FBF9F5] border border-[#DDD5C5] text-[#1F1D1A] rounded-2xl p-5"> <div class="flex justify-between items-start"><div><h2 class="text-lg font-bold text-[#1F1D1A]">Yard Management</h2><p class="text-xs text-slate-500 mt-1">Active container: ${c.containerNo}</p></div>${pill(c.gateStatus, c.gateStatus==='BLOCKED'?'red':'blue')}</div> <div class="grid md:grid-cols-3 gap-3 mt-5"> ${card('Current Slot',c.yardLocation,'assigned position','fa-location-dot','cyan')}
                                ${card('Customs',c.customsStatus,'clearance state','fa-shield-halved',c.customsStatus==='CLEARED'?'emerald':'amber')}
                                ${card('Inventory','SYNCED','WMS / PLB','fa-boxes-stacked','cyan')}
                            </div> <div class="mt-5 grid md:grid-cols-2 lg:grid-cols-4 gap-3">${slotCards}</div> </div> </div>`;
                } else if (view === 'eseal') {
                    const c = this.getCase(this.activeCaseId);
                    body = `<div class="grid lg:grid-cols-3 gap-4"> <div class="lg:col-span-2 bg-[#FBF9F5] border border-[#DDD5C5] text-[#1F1D1A] rounded-2xl p-5"> <div class="flex justify-between items-start"><div><h2 class="text-lg font-bold text-[#1F1D1A]">E-Seal Monitoring</h2><p class="text-xs text-slate-500 mt-1">${c.containerNo} · ${c.esealId}</p></div>${pill(c.esealStatus,c.esealStatus==='RELEASED'?'emerald':c.esealStatus==='TAMPER'?'red':'cyan')}</div> <div class="grid md:grid-cols-4 gap-3 mt-5"> ${card('Seal',c.esealStatus,'lock state','fa-lock',c.esealStatus==='SECURE'?'cyan':c.esealStatus==='RELEASED'?'emerald':'red')}
                                ${card('RFID',c.rfidStatus,'tag identity','fa-satellite-dish',c.rfidStatus==='DETECTED'?'violet':'slate')}
                                ${card('Gate',c.gateStatus,'authorization','fa-road-barrier',c.gateStatus==='RELEASE_AUTHORIZED'?'emerald':'amber')}
                                ${card('Customs',c.customsStatus,'clearance','fa-shield-halved',c.customsStatus==='CLEARED'?'emerald':'amber')}
                            </div> <div class="mt-5 p-4 rounded-xl bg-[#FBF9F5] border border-[#DDD5C5] text-[#1F1D1A] text-xs text-slate-300"> <div class="flex justify-between"><span>Seal ID</span><b class="font-mono text-[#1B4D63]">${c.esealId}</b></div> <div class="flex justify-between mt-2"><span>Integrity</span><b class="${c.esealStatus==='SECURE'?'text-[#1F6B48]':'text-amber-400'}">${c.esealStatus==='SECURE'?'INTACT':'CHECK REQUIRED'}</b></div> </div> <div class="flex gap-2 mt-4"> <button onclick="app.simulateTamperCase()" class="px-4 py-2 rounded-lg bg-red-900 text-red-200 text-xs font-bold">SIMULATE TAMPER</button> <button onclick="app.releaseESealCase()" class="px-4 py-2 rounded-lg bg-emerald-700 text-white text-xs font-bold">AUTHORIZE RELEASE</button> </div> </div> </div>`;
                } else if (view === 'rfid') {
                    body = `<div class="grid lg:grid-cols-2 gap-4"><div class="bg-[#FBF9F5] border border-[#DDD5C5] text-[#1F1D1A] rounded-2xl p-6 text-center"><i class="fa-solid fa-satellite-dish text-5xl text-[#1B4D63]"></i><h2 class="text-lg font-bold text-[#1F1D1A] mt-4">Portal Scanner (X-Ray & RFID) — Gate 01/02</h2><p class="text-xs text-slate-500 mt-1">Auto-confirm kesesuaian isi & nomor kontainer dengan Surat Manifes tanpa membuka segel</p><div class="mt-5 p-4 rounded-xl bg-[#FBF9F5] border border-[#DDD5C5] text-[#1F1D1A]"><div class="text-[11px] uppercase text-slate-500">Last Detection</div><div class="text-xl font-black text-[#1B4D63] mt-1">${s.isArrived?'MSCU1234567':'WAITING'}</div><div class="text-xs text-slate-400 mt-1">${s.isArrived?d.sscc:'No RFID tag detected'}</div></div><button onclick="app.manualRFIDScan()" class="mt-4 px-5 py-3 rounded-xl bg-[#1B4D63] hover:bg-[#1B4D63] text-white text-xs font-black">START SCAN</button></div><div class="bg-[#FBF9F5] border border-[#DDD5C5] text-[#1F1D1A] rounded-2xl p-5"><h3 class="text-sm font-bold text-[#1F1D1A]">Portal Scanner Diagnostics</h3><div class="space-y-3 mt-4 text-xs"><div class="flex justify-between"><span class="text-slate-500">Portal Scanner</span><b class="text-[#1F6B48]">ONLINE (MANIFEST MATCHER)</b></div><div class="flex justify-between"><span class="text-slate-500">Frequency</span><b class="text-white">X-Ray & UHF 920–925 MHz</b></div><div class="flex justify-between"><span class="text-slate-500">Signal</span><b class="text-[#1F6B48]">STRONG</b></div><div class="flex justify-between"><span class="text-slate-500">Gate</span><b class="text-white">PLB-TPP-GATE-01/02</b></div></div></div></div>`;
                 } else if (view === 'outboundflow') {
                    const of=this.state.outboundFlowStep;
                    const steps=[
                        ['INPUT MANIFES','Data kontainer dari customer dicatat di sistem & Surat Manifes diterbitkan (1 Kontainer = 1 Entitas).','fa-file-signature'],
                        ['PORTAL SCANNER','Truk kontainer melewati Portal Scanner Gate-In untuk pencocokan fisik & manifes.','fa-satellite-dish'],
                        ['PENAMPUNGAN (YARD)','Kontainer ditumpuk sementara di Tempat Penampungan sambil mengirim notifikasi ke Bea Cukai.','fa-boxes-stacked'],
                        ['PEMERIKSAAN BC','Petugas Bea Cukai turun memeriksa kesesuaian kontainer dengan Surat Manifes di Penampungan.','fa-shield-halved'],
                        ['KUNCI SEGEL BC','Setelah sesuai, petugas Bea Cukai memasang dan mengunci E-Seal (SEALED BY CUSTOMS).','fa-lock'],
                        ['CEK SLOT KAPAL','Sistem memvalidasi ketersediaan slot kosong di kapal (Vessel Slot Grid) secara transparan.','fa-table-cells'],
                        ['MUAT KE KAPAL','STS Crane mengangkat kontainer tersegel dari truk ke slot palka kapal yang dipilih.','fa-ship']
                    ];
                    const itemRows=this.state.outboundFlowItems.map(x=>`<tr class="border-b border-[#DDD5C5]"><td class="p-3 font-mono text-[#1B4D63]">${x.id}</td><td class="p-3 text-white font-bold">${x.customer}</td><td class="p-3 text-slate-300">${x.commodity} (1 Kontainer = 1 SKU)</td><td class="p-3 text-slate-300">${x.destination}</td><td class="p-3 text-right">1 Kontainer</td><td class="p-3 text-right">${x.weight} kg</td></tr>`).join('');
                    const pct=Math.round((of/(steps.length-1))*100);
                    body=`<div class="space-y-4"> <div class="bg-[#FBF9F5] border border-[#DDD5C5] text-[#1F1D1A] rounded-2xl p-5"> <div class="flex flex-wrap justify-between gap-3"><div><div class="text-[11px] text-[#1B4D63] font-black uppercase tracking-widest">OUTBOUND / EXPORT SIMULATION</div><h2 class="text-xl font-bold text-[#1F1D1A] mt-1">Outbound Customs End-to-End (1 Kontainer = 1 Entitas)</h2><p class="text-xs text-slate-500 mt-1">Simulasi Input Manifes → Portal Scanner → Penampungan (Yard) → Pemeriksaan & Penyegelan Bea Cukai → Cek Slot Kapal → Muat ke Kapal.</p></div>${pill(of===6?'SHIPPED TO VESSEL':'IN PROCESS',of===6?'emerald':'amber')}</div> <div class="mt-5 h-2 rounded-full bg-[#EFE9DE] overflow-hidden"><div class="h-full bg-[#1B4D63]" style="width:${pct}%"></div></div> <div class="grid md:grid-cols-7 gap-2 mt-4">${steps.map((x,i)=>`<div class="rounded-xl p-3 border ${i<of?'border-emerald-500/30 bg-emerald-500/5':i===of?'border-[#B4CED9] bg-[#1B4D63]':'border-[#DDD5C5] bg-[#EFE9DE]'}"><div class="w-8 h-8 rounded-lg flex items-center justify-center ${i<of?'bg-emerald-500 text-slate-950':i===of?'bg-[#1B4D63] text-white':'bg-[#EFE9DE] text-slate-500'}"><i class="fa-solid ${x[2]}"></i></div><div class="text-[11px] font-black mt-2 ${i===of?'text-[#1B4D63]':'text-slate-400'}">${i+1}. ${x[0]}</div></div>`).join('')}</div> <div class="mt-4 p-4 rounded-xl bg-[#FBF9F5] border border-[#DDD5C5] text-[#1F1D1A]"><div class="text-[11px] uppercase tracking-widest text-slate-500">Current Step</div><div class="text-base font-black text-white mt-1">${steps[of][0]}</div><div class="text-xs text-slate-400 mt-1">${steps[of][1]}</div></div> <div class="flex flex-wrap gap-2 mt-4"><button onclick="app.advanceOutboundFlow()" ${of>=6?'disabled':''} class="px-4 py-2.5 rounded-xl bg-[#1B4D63] hover:bg-[#143B4D] disabled:opacity-40 text-white text-xs font-black">${of>=6?'FLOW COMPLETE':'COMPLETE CURRENT STEP →'}</button><button onclick="app.resetOutboundFlow()" class="px-4 py-2.5 rounded-xl bg-[#1B4D63] hover:bg-[#143B4D] text-[#FBF9F5] text-xs font-black">RESET OUTBOUND</button><button onclick="app.openOps('customs')" class="px-4 py-2.5 rounded-xl bg-amber-600 hover:bg-amber-500 text-white text-xs font-black">OPEN CUSTOMS CASE</button></div> </div> <div class="bg-[#FBF9F5] border border-[#DDD5C5] text-[#1F1D1A] rounded-2xl p-5"><div class="flex justify-between items-center"><div><h3 class="text-sm font-bold text-[#1F1D1A]">Daftar Manifes Kontainer Ekspor (1 Kontainer = 1 Entitas)</h3><p class="text-[11px] text-slate-500 mt-1">Setiap kontainer dicatat sebagai 1 entitas manifes utuh sebelum diperiksa & disegel oleh Bea Cukai.</p></div>${pill('DESTINATION: SINGAPORE','cyan')}</div><div class="overflow-x-auto mt-4"><table class="w-full min-w-[760px] text-left text-xs"><thead><tr class="text-slate-500 border-b border-[#DDD5C5]"><th class="p-3">Container Ref</th><th class="p-3">Exporter</th><th class="p-3">Manifest Commodity</th><th class="p-3">Destination</th><th class="p-3 text-right">Entity</th><th class="p-3 text-right">Weight</th></tr></thead><tbody>${itemRows}</tbody></table></div></div> <div class="grid md:grid-cols-4 gap-3">${card('Export Container','MSCU-OUT-2026-001','1 Kontainer = 1 SKU','fa-boxes-stacked','cyan')}${card('Manifest Records',this.state.outboundFlowItems.length,'container manifests','fa-list','violet')}${card('Customs NPE',of>=3?'APPROVED':'PENDING','customs inspection','fa-file-circle-check',of>=3?'emerald':'amber')}${card('E-Seal',of>=4?'LOCKED BY BC':'WAITING BC','customs seal authority', 'fa-lock',of>=4?'emerald':'amber')}</div> </div>`;

} else if (view === 'customs') {
                    const c=this.getCase(this.activeCaseId);
                    const cs=c || this.getCase('MSCU1234567');
                    const docs=this.caseDocumentSummary(cs);
                    const stages=this.customsStages();
                    const currentStage=Math.max(0,Number(cs.customsStageIndex ?? 0));
                    const workflow=stages.map((st,i)=>{
                        const done=i<currentStage || (i===currentStage && currentStage===stages.length-1);
                        const active=i===currentStage && currentStage<stages.length-1;
                        return `<div class="flex items-center gap-2 ${i<stages.length-1?'flex-1':''}"> <div class="w-9 h-9 rounded-full flex items-center justify-center text-xs font-black ${done?'bg-emerald-500 text-slate-950':active?'bg-blue-600 text-white':'bg-[#EFE9DE] text-slate-500'}"> <i class="fa-solid ${st.icon}"></i> </div> <div class="hidden md:block min-w-0"> <div class="text-[11px] uppercase tracking-wider font-black ${done?'text-[#1F6B48]':active?'text-blue-300':'text-slate-600'}">${st.label}</div> </div> ${i<stages.length-1?'<div class="h-px flex-1 bg-[#EFE9DE] mx-1"></div>':''}
                        </div>`;
                    }).join('');

                    const canAdvance = docs.missing===0 && currentStage < stages.length-1;
                    body = `<div class="space-y-4"> <div class="bg-[#FBF9F5] border border-[#DDD5C5] text-[#1F1D1A] rounded-2xl p-5"> <div class="flex flex-wrap items-center justify-between gap-3"> <div> <h2 class="text-lg font-bold text-[#1F1D1A]">Customs Clearance Workflow</h2> <p class="text-xs text-slate-500">Shipment case: <span class="font-mono text-[#1B4D63]">${cs.containerNo}</span> • ${cs.shipmentId}</p> </div> ${pill(this.caseStatusLabel(cs.customsStatus),this.caseStatusClass(cs.customsStatus))}
                            </div> <div class="mt-5 flex items-start overflow-x-auto pb-2">${workflow}</div> </div> <div class="grid lg:grid-cols-3 gap-4"> <div class="lg:col-span-2 bg-[#FBF9F5] border border-[#DDD5C5] text-[#1F1D1A] rounded-2xl p-5"> <div class="grid md:grid-cols-4 gap-3"> ${card('Documents',docs.verified+'/'+docs.total,'verified / total','fa-file-circle-check',docs.missing?'amber':'emerald')}
                                    ${card('Missing',String(docs.missing),'clearance blocker','fa-triangle-exclamation',docs.missing?'red':'emerald')}
                                    ${card('Risk / Review',docs.review?'REVIEW':'NORMAL','customs assessment','fa-shield-halved',docs.review?'amber':'emerald')}
                                    ${card('Gate',cs.gateStatus,'release state','fa-road-barrier',cs.gateStatus==='RELEASE_READY'?'emerald':'rose')}
                                </div> <div class="mt-5 p-4 rounded-xl bg-[#FBF9F5] border border-[#DDD5C5] text-[#1F1D1A]"> <div class="flex justify-between items-center gap-3"> <div> <div class="text-[11px] uppercase tracking-widest text-slate-500">Current Decision</div> <div class="text-white font-black mt-1">${cs.customsStage==='HOLD'?'CUSTOMS HOLD':stages[currentStage]?.label || 'Draft'}</div> </div> <div class="flex flex-wrap gap-2"> <button onclick="app.submitCustomsCase('${cs.containerNo}')" class="px-3 py-2 rounded-lg bg-blue-600 hover:bg-blue-500 text-white text-[11px] font-black">SUBMIT</button> <button onclick="app.advanceCustomsCase('${cs.containerNo}')" class="px-3 py-2 rounded-lg ${canAdvance?'bg-emerald-700 hover:bg-emerald-600':'bg-[#EFE9DE]'} text-[#1F1D1A] text-[11px] font-black" ${canAdvance?'':'disabled'}>${currentStage>=5?'CLEARED':'ADVANCE STAGE'}</button> <button onclick="app.openDocumentVerification('${cs.containerNo}')" class="px-3 py-2 rounded-lg bg-[#1B4D63] hover:bg-[#143B4D] text-[#FBF9F5] text-[11px] font-black">DOCUMENTS</button> </div> </div> ${docs.missing?`<div class="mt-3 text-[11px] text-red-300 bg-red-950/30 border border-red-500/20 rounded-lg p-3"><b>BLOCKED:</b> ${docs.missing} document belum lengkap. Clearance tidak boleh dilanjutkan.</div>`:''}
                                </div> </div> <div class="bg-[#FBF9F5] border border-[#DDD5C5] text-[#1F1D1A] rounded-2xl p-5"> <h3 class="text-sm font-bold text-[#1F1D1A]">Case Identity</h3> <div class="mt-4 space-y-2 text-xs"> <div class="flex justify-between gap-3"><span class="text-slate-500">BL</span><b class="font-mono text-[#1B4D63]">${cs.blNumber}</b></div> <div class="flex justify-between gap-3"><span class="text-slate-500">BC</span><b class="font-mono text-blue-300">${cs.customsDocument}</b></div> <div class="flex justify-between gap-3"><span class="text-slate-500">Importer</span><b class="text-white text-right">${cs.importer}</b></div> <div class="flex justify-between gap-3"><span class="text-slate-500">HS Code</span><b class="font-mono text-white">${cs.hsCode}</b></div> <div class="flex justify-between gap-3"><span class="text-slate-500">Weight</span><b class="text-white">${Number(cs.grossWeight).toLocaleString('id-ID')} kg</b></div> </div> </div> </div> </div>`;
                } else if (view === 'documents') {
                    const c=this.getCase(this.activeCaseId) || this.getCase('MSCU1234567');
                    const docs=this.caseDocumentSummary(c);
                    const docRows=Object.entries(c.documents || {}).map(([key,status])=>{
                        const verified=status==='VERIFIED', missing=status==='MISSING';
                        const cls=verified?'emerald':missing?'red':'amber';
                        const icon=verified?'fa-circle-check':missing?'fa-circle-xmark':'fa-clock';
                        const actionStatus=verified?'REVIEW':(missing?'VERIFY':'VERIFY');
                        return `<div class="flex flex-col md:flex-row md:items-center justify-between gap-3 p-3 rounded-xl bg-[#FBF9F5] border border-[#DDD5C5] text-[#1F1D1A]"> <div class="flex items-center gap-3 min-w-0"> <div class="w-8 h-8 rounded-lg bg-${cls}-500/10 text-${cls}-400 flex items-center justify-center"><i class="fa-solid ${icon}"></i></div> <div><div class="text-xs font-bold text-white">${this.documentLabel(key)}</div><div class="text-[11px] text-slate-500">${status==='VERIFIED'?'Evidence accepted':status==='MISSING'?'Evidence missing':'Requires officer review'}</div></div> </div> <div class="flex items-center gap-2 shrink-0"> <span class="text-[11px] font-black text-${cls}-400">${status}</span> <button onclick="app.setCaseDocument('${c.containerNo}','${key}','VERIFIED')" class="px-2 py-1.5 rounded-lg bg-emerald-700 text-white text-[11px] font-black">VERIFY</button> <button onclick="app.setCaseDocument('${c.containerNo}','${key}','MISSING')" class="px-2 py-1.5 rounded-lg bg-[#EFE9DE] text-slate-300 text-[11px] font-black">MISSING</button> </div> </div>`;
                    }).join('');
                    body = `<div class="grid lg:grid-cols-3 gap-4"> <div class="lg:col-span-2 bg-[#FBF9F5] border border-[#DDD5C5] text-[#1F1D1A] rounded-2xl p-5"> <div class="flex flex-wrap items-center justify-between gap-3"> <div><h2 class="text-lg font-bold text-[#1F1D1A]">Document Verification</h2><p class="text-xs text-slate-500">${c.containerNo} • ${c.customsDocument}</p></div> <div class="text-xs font-black text-white">${docs.verified}/${docs.total} <span class="text-slate-500">verified</span></div> </div> <div class="mt-4 space-y-2">${docRows}</div> <div class="grid md:grid-cols-2 gap-2 mt-4"> <button onclick="app.verifyCaseDocuments('${c.containerNo}')" class="p-3 rounded-xl bg-blue-600 hover:bg-blue-500 text-white text-xs font-black">VERIFY DOCUMENT SET</button> <button onclick="app.openCase('${c.containerNo}')" class="p-3 rounded-xl bg-[#1B4D63] hover:bg-[#143B4D] text-[#FBF9F5] text-xs font-black">OPEN SHIPMENT CASE</button> </div> </div> <div class="bg-[#FBF9F5] border border-[#DDD5C5] text-[#1F1D1A] rounded-2xl p-5"> <h3 class="text-sm font-bold text-[#1F1D1A]">Verification Rules</h3> <div class="mt-4 space-y-2 text-[11px] text-slate-300"> <div class="p-2.5 rounded-lg bg-[#EFE9DE]">Commercial Invoice</div> <div class="p-2.5 rounded-lg bg-[#EFE9DE]">Packing List</div> <div class="p-2.5 rounded-lg bg-[#EFE9DE]">Bill of Lading</div> <div class="p-2.5 rounded-lg bg-[#EFE9DE]">Customs Declaration</div> <div class="p-2.5 rounded-lg bg-[#EFE9DE]">Certificate of Origin</div> <div class="p-2.5 rounded-lg bg-[#EFE9DE]">Delivery Order</div> </div> <div class="mt-4 p-3 rounded-xl ${docs.missing?'bg-red-950/30 border border-red-500/30':'bg-emerald-950/30 border border-emerald-500/30'} text-[11px] ${docs.missing?'text-red-300':'text-emerald-300'}">${docs.missing?docs.missing+' document(s) masih missing — clearance blocked.':'Complete document set — case eligible to advance.'}</div> </div> </div>`;
                } else if (view === 'ceisa') {
                    const c=this.getCase(this.activeCaseId); const tx=this.ceisaTransactions.filter(x=>x.caseId===c?.containerNo).slice(0,6);
                    body=`<div class="grid lg:grid-cols-4 gap-3 mb-4">${card('Gateway','ONLINE','CEISA 4.0','fa-link','emerald')}${card('Transactions',tx.length,'case scoped','fa-right-left','cyan')}${card('Last Response',tx[0]?.response||'—','latest decision','fa-reply','violet')}${card('Exceptions',c?.alerts?.length||0,'active case','fa-triangle-exclamation',c?.alerts?.length?'red':'emerald')}</div><div class="grid lg:grid-cols-3 gap-4"><div class="lg:col-span-2 bg-[#FBF9F5] border border-[#DDD5C5] text-[#1F1D1A] rounded-2xl p-5"><h2 class="text-lg font-bold text-[#1F1D1A]">CEISA Case Transaction</h2><p class="text-xs text-slate-500 mt-1">${c?.containerNo||'-'} • ${c?.customsDocument||'-'}</p><div class="grid md:grid-cols-3 gap-2 mt-4 text-xs"><div class="bg-[#EFE9DE] p-3 rounded-lg"><span class="text-slate-500">Shipment</span><b class="block text-white mt-1">${c?.shipmentId||'-'}</b></div><div class="bg-[#EFE9DE] p-3 rounded-lg"><span class="text-slate-500">Importer</span><b class="block text-white mt-1">${c?.importer||'-'}</b></div><div class="bg-[#EFE9DE] p-3 rounded-lg"><span class="text-slate-500">Documents</span><b class="block text-white mt-1">${c?this.caseDocumentSummary(c).verified+'/'+this.caseDocumentSummary(c).total:'-'}</b></div></div><div class="flex flex-wrap gap-2 mt-4"><button onclick="app.testCEISA()" class="px-3 py-2 rounded-lg bg-[#EFE9DE] text-[#1F1D1A] text-xs font-bold">TEST CONNECTION</button><button onclick="app.submitCaseToCEISA()" class="px-3 py-2 rounded-lg bg-emerald-700 text-white text-xs font-black">SUBMIT CASE</button><button onclick="app.showPayloadViewer()" class="px-3 py-2 rounded-lg bg-blue-600 text-white text-xs font-black">VIEW JSON</button></div></div><div class="bg-[#FBF9F5] border border-[#DDD5C5] text-[#1F1D1A] rounded-2xl p-5"><h3 class="text-sm font-bold text-[#1F1D1A]">Transaction History</h3><div class="mt-3 space-y-2 max-h-64 overflow-auto">${tx.length?tx.map(x=>`<div class="bg-[#EFE9DE] rounded-lg p-3 text-[11px] font-mono"><div class="flex justify-between"><b class="text-[#1B4D63]">${x.id}</b><span class="text-[#1F6B48]">${x.response}</span></div><div class="text-slate-500 mt-1">${x.time}</div></div>`).join(''):'<div class="text-xs text-slate-500">Belum ada transaksi untuk case ini.</div>'}</div></div></div>`;
                } else if (view === 'wms') {
                    body = `<div class="grid lg:grid-cols-4 gap-3 mb-4">${card('Inbound',24,'today','fa-arrow-right-to-bracket','cyan')}${card('Stored',d.stock,'inventory units','fa-boxes-stacked','amber')}${card('Outbound',17,'today','fa-arrow-right-from-bracket','emerald')}${card('Available Slot',31,'yard capacity','fa-warehouse','violet')}</div><div class="bg-[#FBF9F5] border border-[#DDD5C5] text-[#1F1D1A] rounded-2xl p-5"><h2 class="text-lg font-bold text-[#1F1D1A]">WMS / PLB</h2><p class="text-xs text-slate-500 mt-1">Warehouse inventory and storage visibility.</p><div class="grid md:grid-cols-3 gap-3 mt-5"><button onclick="app.focusYard('WAREHOUSE')" class="p-4 rounded-xl bg-[#FBF9F5] border border-[#DDD5C5] text-[#1F1D1A] text-left"><b class="text-white">Storage A-17</b><div class="text-xs text-slate-500 mt-1">Electronics / bonded cargo</div></button><button onclick="app.focusYard('A')" class="p-4 rounded-xl bg-[#FBF9F5] border border-[#DDD5C5] text-[#1F1D1A] text-left"><b class="text-white">Yard A-03</b><div class="text-xs text-slate-500 mt-1">Inbound staging</div></button><button onclick="app.focusYard('B')" class="p-4 rounded-xl bg-[#FBF9F5] border border-[#DDD5C5] text-[#1F1D1A] text-left"><b class="text-white">Yard B-11</b><div class="text-xs text-slate-500 mt-1">Customs hold</div></button></div></div>`;
                } else if (view === 'api') {
                    body = `<div class="grid lg:grid-cols-2 gap-4"><div class="bg-[#FBF9F5] border border-[#DDD5C5] text-[#1F1D1A] rounded-2xl p-5"><h2 class="text-lg font-bold text-[#1F1D1A]">API / EDI Monitor</h2><div class="mt-4 space-y-2 font-mono text-[11px]"><div class="p-3 rounded-xl bg-[#EFE9DE] text-[#1B4D63]">WMS → API GATEWAY <span class="float-right text-[#1F6B48]">200 OK</span></div><div class="p-3 rounded-xl bg-[#EFE9DE] text-[#1B4D63]">API → CEISA <span class="float-right text-[#1F6B48]">READY</span></div><div class="p-3 rounded-xl bg-[#EFE9DE] text-emerald-300">CEISA → WMS <span class="float-right text-[#1F6B48]">${s.ceisaLastSync?'RESPONSE':'WAITING'}</span></div></div><button onclick="app.showPayloadViewer()" class="mt-4 px-4 py-3 rounded-xl bg-emerald-700 text-white text-xs font-bold">VIEW JSON PAYLOAD</button></div><div class="bg-[#FBF9F5] border border-[#DDD5C5] text-[#1F1D1A] rounded-2xl p-5"><h3 class="text-sm font-bold text-[#1F1D1A]">Endpoint</h3><code class="block mt-3 p-3 rounded-xl bg-[#EFE9DE] text-[11px] text-slate-300 break-all">/v2/plb/customs-clearance/verify</code><p class="text-xs text-slate-500 mt-3">Simulation layer for API/EDI transaction visibility.</p></div></div>`;
                } else if (view === 'audit') {
                    const logs=this.auditTrail.slice(0,80);
                    body=`<div class="bg-[#FBF9F5] border border-[#DDD5C5] text-[#1F1D1A] rounded-2xl p-5"><div class="flex justify-between items-center"><div><h2 class="text-lg font-bold text-[#1F1D1A]">Audit Trail</h2><p class="text-xs text-slate-500">Case, actor, severity and transaction evidence.</p></div><button onclick="app.exportLog()" class="px-3 py-2 rounded-lg bg-blue-600 text-white text-xs font-bold">Export Log</button></div><div class="mt-4 overflow-auto"><table class="w-full text-left text-[11px] min-w-[760px]"><thead class="text-slate-500 border-b border-[#DDD5C5]"><tr><th class="p-2">Time</th><th class="p-2">Actor</th><th class="p-2">Case</th><th class="p-2">Severity</th><th class="p-2">Action</th><th class="p-2">Detail</th></tr></thead><tbody>${logs.length?logs.map(x=>`<tr class="border-b border-[#DDD5C5]"><td class="p-2 text-slate-500">${x.time}</td><td class="p-2 font-bold text-[#1B4D63]">${x.actor}</td><td class="p-2 font-mono text-white">${x.container}</td><td class="p-2 font-black">${x.severity}</td><td class="p-2 text-slate-200">${x.action}</td><td class="p-2 text-slate-500">${x.detail||'-'}</td></tr>`).join(''):'<tr><td colspan="6" class="p-5 text-center text-slate-500">Belum ada audit event dari Phase 4.</td></tr>'}</tbody></table></div></div>`;
                } else if (view === 'alerts') {
                    const ex=this.getExceptions();
                    body=`<div class="grid lg:grid-cols-3 gap-4 mb-4">${card('Active Exceptions',ex.length,'all containers','fa-triangle-exclamation',ex.length?'red':'emerald')}${card('Critical',ex.filter(x=>x.severity==='CRITICAL'||this.exceptionRules[x.type]?.severity==='CRITICAL').length,'immediate action','fa-fire','red')}${card('Cases on Hold',Object.values(this.cases).filter(c=>c.customsStatus==='HOLD').length,'customs decision','fa-hand','amber')}</div><div class="bg-[#FBF9F5] border border-[#DDD5C5] text-[#1F1D1A] rounded-2xl p-5"><div class="flex justify-between items-center"><div><h2 class="text-lg font-bold text-[#1F1D1A]">Exception Center</h2><p class="text-xs text-slate-500">Centralized exceptions with owner, action and case linkage.</p></div><button onclick="app.clearCaseExceptions()" class="px-3 py-2 rounded-lg bg-[#EFE9DE] text-[#1F1D1A] text-xs font-bold">Clear Active Case</button></div><div class="mt-4 space-y-2">${ex.length?ex.map(x=>{const r=this.exceptionRules[x.type]||{severity:x.severity||'MEDIUM',owner:'Operations',action:'Review case'};return `<div class="p-4 rounded-xl bg-[#FBF9F5] border border-[#DDD5C5] text-[#1F1D1A]"><div class="flex justify-between gap-2"><div><b class="text-white text-xs">${x.type}</b><span class="text-slate-500 text-[11px] ml-2">${x.caseId}</span><div class="text-[11px] text-amber-300 mt-1">${x.severity||r.severity} • ${r.owner}</div></div><div class="flex gap-2"><button onclick="app.acknowledgeException('${x.caseId}',${x.index})" class="px-2 py-1 rounded bg-[#EFE9DE] text-[#1F1D1A] text-[11px]">Acknowledge</button><button onclick="app.resolveException('${x.caseId}',${x.index})" class="px-2 py-1 rounded bg-emerald-700 text-white text-[11px]">Resolve</button></div></div><p class="text-[11px] text-slate-300 mt-2">${x.text}</p><div class="text-[11px] text-slate-500 mt-2">Action: <b class="text-white">${r.action}</b></div></div>`}).join(''):'<div class="p-8 text-center text-emerald-300 text-sm font-bold">No active exceptions</div>'}</div></div>`;
                }
                else if (['ba','requirements','process','change','traceability','stakeholders','qa','testcases','execution','defects','uat','regression','assets','assetregister','maintenance','workorders','spares','maintenancecost','finance','budget','opex','capex','vendors','costallocation','risk','compliance','findings','corrective','notifications','management'].includes(view)) {
                    const e=this.enterprise, money=n=>new Intl.NumberFormat('id-ID',{style:'currency',currency:'IDR',maximumFractionDigits:0}).format(n);
                    const pct=(a,b)=>b?Math.round(a/b*100):0;
                    const table=(headers,rows)=>`<div class="overflow-auto"><table class="w-full min-w-[760px] text-left text-[11px]"><thead class="text-slate-500 border-b border-[#DDD5C5]"><tr>${headers.map(h=>`<th class="p-2 whitespace-nowrap">${h}</th>`).join('')}</tr></thead><tbody>${rows.map(r=>`<tr class="border-b border-[#DDD5C5] hover:bg-[#EFE9DE]">${r.map(c=>`<td class="p-2 align-top text-slate-300">${c}</td>`).join('')}</tr>`).join('')}</tbody></table></div>`;
                    const hero=(title,sub)=>`<div class="bg-[#FBF9F5] border border-[#DDD5C5] text-[#1F1D1A] rounded-2xl p-5 mb-4"><div class="flex flex-wrap items-start justify-between gap-3"><div><div class="text-[11px] uppercase tracking-widest text-[#1B4D63] font-black">ENTERPRISE MODULE</div><h2 class="text-xl font-bold text-[#1F1D1A] mt-1">${title}</h2><p class="text-xs text-slate-500 mt-1">${sub}</p></div>${pill('SIMULATED DATA','violet')}</div></div>`;
                    if(view==='ba') body=hero('Business Analyst Dashboard','Requirement, process, change request dan traceability dalam satu workspace')+`<div class="grid grid-cols-2 lg:grid-cols-5 gap-3">${card('Requirements',48,'31 approved','fa-list-check','cyan')}${card('Approved',31,'64.6% of register','fa-circle-check','emerald')}${card('Under Review',9,'needs analysis','fa-magnifying-glass','amber')}${card('Change Requests',6,'2 high priority','fa-code-compare','violet')}${card('Traceability', '92%','requirement coverage','fa-link','blue')}</div><div class="grid lg:grid-cols-2 gap-4 mt-4"><div class="bg-[#FBF9F5] border border-[#DDD5C5] text-[#1F1D1A] rounded-2xl p-5"><h3 class="font-black text-white">Priority Queue</h3><div class="mt-4 space-y-2">${e.requirements.map(r=>`<div class="p-3 rounded-xl bg-[#FBF9F5] border border-[#DDD5C5] text-[#1F1D1A] flex justify-between"><div><b class="text-white text-xs">${r.id}</b><div class="text-[11px] text-slate-400 mt-1">${r.title}</div></div><span class="text-[11px] font-black ${r.priority==='CRITICAL'?'text-red-400':r.priority==='HIGH'?'text-amber-300':'text-[#1B4D63]'}">${r.priority}</span></div>`).join('')}</div></div><div class="bg-[#FBF9F5] border border-[#DDD5C5] text-[#1F1D1A] rounded-2xl p-5"><h3 class="font-black text-white">BA Deliverables</h3><div class="mt-4 grid grid-cols-2 gap-3">${card('Process Maps',12,'8 approved','fa-diagram-project','blue')}${card('Business Rules',24,'21 active','fa-scale-balanced','violet')}${card('Stakeholders',e.stakeholders.length,'mapped owners','fa-users','cyan')}${card('Open CR',e.changes.filter(x=>x.status!=='APPROVED').length,'impact analysis','fa-code-compare','amber')}</div></div></div>`;
                    if(view==='requirements') body=hero('Requirement Management','Functional, non-functional, business owner, priority, release dan test coverage')+table(['ID','Title','Type','Domain','Priority','Owner','Status','Release','Test'],e.requirements.map(r=>[`<b class="text-[#1B4D63]">${r.id}</b>`,r.title,r.type,r.domain,`<b>${r.priority}</b>`,r.owner,r.status,r.release,r.coverage]));
                    if(view==='process') body=hero('Business Process & Rules','End-to-end process model dari shipment arrival sampai Gate Out')+`<div class="grid lg:grid-cols-7 gap-2 items-stretch">${['Shipment Arrival','Gate In','RFID Detection','Document Verification','Customs Review','Release Validation','Gate Out'].map((x,i)=>`<div class="bg-[#FBF9F5] border border-[#DDD5C5] text-[#1F1D1A] rounded-xl p-4 text-center"><div class="text-[11px] text-[#1B4D63] font-black">STEP ${String(i+1).padStart(2,'0')}</div><div class="text-xs text-white font-black mt-2">${x}</div><div class="text-[11px] text-slate-500 mt-2">Owner: ${['Gate','Gate','Security','Document','Customs','Operations','Gate'][i]}</div></div>`).join('')}</div><div class="mt-4 bg-[#FBF9F5] border border-[#DDD5C5] text-[#1F1D1A] rounded-2xl p-5"><h3 class="font-black text-white">Gate Out Business Rule</h3><div class="mt-3 grid md:grid-cols-4 gap-3">${['Customs = CLEARED','E-Seal = RELEASED','RFID = DETECTED','Gate Authorization = VALID'].map(x=>`<div class="p-3 rounded-xl bg-[#FBF9F5] border border-[#DDD5C5] text-[#1F1D1A] text-xs text-emerald-300 font-bold">${x}</div>`).join('')}</div></div>`;
                    if(view==='change') body=hero('Change Request','Impact analysis, estimated cost, affected modules dan approval lifecycle')+table(['ID','Request','Requester','Priority','Impact','Est. Cost','Status'],e.changes.map(c=>[c.id,c.title,c.requester,c.priority,c.impact,money(c.cost),`<button onclick="app.approveEnterpriseChange('${c.id}')" class="px-2 py-1 rounded bg-blue-700 text-white text-[11px] font-bold">${c.status}</button>`]));
                    if(view==='traceability') body=hero('Requirement Traceability Matrix','Hubungan Requirement → Process → Feature → Test Case → Defect')+table(['Requirement','Process','Feature','Test Case','Result','Defect','Release'],e.requirements.map(r=>{const t=e.tests.find(x=>x.req===r.id);const d=e.defects.find(x=>x.req===r.id);return [r.id,'PROC-'+r.domain.replace(/\s/g,'-').toUpperCase(),'FEAT-'+r.id.slice(-3),t?.id||'-',t?.status||'NOT LINKED',d?d.id+' / '+d.status:'NONE',r.release]}));
                    if(view==='stakeholders') body=hero('Stakeholder & Responsibility','Business owner, responsible function dan accountability matrix')+table(['Role','Domain','Ownership','RACI Level'],e.stakeholders.map(x=>[x.role,x.domain,x.owner,x.level]));
                    if(view==='qa') body=hero('Quality Assurance Dashboard','Quality health, test coverage, defect severity dan UAT readiness')+`<div class="grid grid-cols-2 lg:grid-cols-6 gap-3">${card('Test Cases',186,'all suites','fa-vial','cyan')}${card('Passed',151,'85.4% pass rate','fa-circle-check','emerald')}${card('Failed',18,'requires action','fa-circle-xmark','red')}${card('Blocked',9,'dependency blocked','fa-ban','amber')}${card('Critical Bugs',e.defects.filter(x=>x.severity==='CRITICAL').length,'open/fixed lifecycle','fa-bug','red')}${card('UAT Readiness','91%','release confidence','fa-user-check','violet')}</div><div class="mt-4 bg-[#FBF9F5] border border-[#DDD5C5] text-[#1F1D1A] rounded-2xl p-5"><h3 class="font-black text-white">Quality Gate</h3><div class="grid md:grid-cols-4 gap-3 mt-4">${['Requirement Coverage 92%','Test Coverage 88%','Regression 94%','UAT 91%'].map(x=>`<div class="p-4 rounded-xl bg-[#FBF9F5] border border-[#DDD5C5] text-[#1F1D1A] text-sm font-black text-[#1B4D63]">${x}</div>`).join('')}</div></div>`;
                    if(['testcases','execution','regression'].includes(view)) body=hero(view==='testcases'?'Test Case Management':view==='execution'?'Test Execution':'Regression Testing','Test suite, execution status, evidence dan release confidence')+table(['Test ID','Requirement','Scenario','Tester','Status','Severity'],e.tests.map(t=>[t.id,t.req,t.scenario,t.tester,`<b class="${t.status==='PASS'?'text-emerald-300':t.status==='FAIL'?'text-red-300':'text-amber-300'}">${t.status}</b>`,t.severity]));
                    if(view==='defects') body=hero('Defect / Bug Management','Severity, priority, owner, lifecycle dan requirement linkage')+table(['Bug','Title','Severity','Priority','Status','Requirement','Owner'],e.defects.map(d=>[d.id,d.title,d.severity,d.priority,d.status,d.req,d.owner]));
                    if(view==='uat') body=hero('User Acceptance Testing','Business acceptance sebelum release produksi')+`<div class="grid lg:grid-cols-3 gap-4">${card('UAT Scope',24,'business scenarios','fa-list-check','cyan')}${card('Accepted',21,'87.5%','fa-circle-check','emerald')}${card('Pending',3,'needs sign-off','fa-user-clock','amber')}</div><div class="mt-4 bg-[#FBF9F5] border border-[#DDD5C5] text-[#1F1D1A] rounded-2xl p-5"><h3 class="text-white font-black">Acceptance Criteria</h3><div class="mt-3 space-y-2">${['Gate release respects Customs HOLD','Maintenance due notification is delivered','Critical defect cannot pass UAT','Cost dashboard matches approved budget'].map((x,i)=>`<div class="p-3 rounded-lg bg-[#FBF9F5] border border-[#DDD5C5] text-[#1F1D1A] flex justify-between"><span class="text-xs text-slate-300">${x}</span><b class="text-[11px] ${i===2?'text-amber-300':'text-emerald-300'}">${i===2?'PENDING':'ACCEPTED'}</b></div>`).join('')}</div></div>`;
                    if(view==='assets') body=hero('Asset & Equipment Dashboard','Health, availability, operating hours, downtime dan maintenance exposure')+`<div class="grid grid-cols-2 lg:grid-cols-5 gap-3">${card('Assets',e.assets.length,'registered equipment','fa-industry','cyan')}${card('Operational',e.assets.filter(a=>a.status==='OPERATIONAL').length,'ready for operation','fa-circle-check','emerald')}${card('Maintenance',e.assets.filter(a=>a.status==='MAINTENANCE').length,'currently serviced','fa-screwdriver-wrench','amber')}${card('Warning',e.assets.filter(a=>a.status==='WARNING').length,'needs attention','fa-triangle-exclamation','red')}${card('Avg Health',Math.round(e.assets.reduce((a,x)=>a+x.health,0)/e.assets.length)+'%','fleet health','fa-heart-pulse','violet')}</div><div class="mt-4 grid lg:grid-cols-2 gap-4">${e.assets.map(a=>`<div class="bg-[#FBF9F5] border border-[#DDD5C5] text-[#1F1D1A] rounded-2xl p-4"><div class="flex justify-between"><div><b class="text-white">${a.id} · ${a.name}</b><div class="text-[11px] text-slate-500 mt-1">${a.type}</div></div>${pill(a.status,a.status==='OPERATIONAL'?'emerald':a.status==='WARNING'?'amber':'red')}</div><div class="mt-4 text-[11px] text-slate-500">HEALTH ${a.health}%</div><div class="h-2 bg-[#EFE9DE] rounded-full mt-1 overflow-hidden"><div class="h-full bg-[#1B4D63]" style="width:${a.health}%"></div></div><div class="grid grid-cols-3 gap-2 mt-3 text-[11px]"><div><span class="text-slate-500">Hours</span><b class="block text-white">${a.hours}</b></div><div><span class="text-slate-500">Downtime</span><b class="block text-white">${a.downtime}h</b></div><div><span class="text-slate-500">YTD Cost</span><b class="block text-white">${money(a.cost)}</b></div></div></div>`).join('')}</div>`;
                    if(view==='assetregister') body=hero('Asset Register','Master data equipment dan lifecycle')+table(['Asset','Equipment','Type','Status','Health','Operating Hours','Next PM','Cost YTD'],e.assets.map(a=>[a.id,a.name,a.type,a.status,a.health+'%',a.hours,a.next,money(a.cost)]));
                    if(view==='maintenance') body=hero('Maintenance Schedule','Preventive maintenance calendar dan compliance')+table(['WO','Asset','Type','Issue / Scope','Priority','Status','Cost','Schedule'],e.workorders.map(w=>[w.id,w.asset,w.type,w.issue,w.priority,w.status,money(w.cost),w.eta]));
                    if(view==='workorders') body=hero('Work Orders','Corrective & preventive maintenance jobs')+table(['WO','Asset','Issue','Type','Priority','Status','Estimated Cost','ETA'],e.workorders.map(w=>[w.id,w.asset,w.issue,w.type,w.priority,`<button onclick="app.progressWorkOrder('${w.id}')" class="px-2 py-1 rounded bg-[#EFE9DE] text-[#1F1D1A] text-[11px]">${w.status}</button>`,money(w.cost),w.eta]));
                    if(view==='spares') body=hero('Spare Parts Inventory','Stock, minimum level, reserved quantity dan reorder signal')+table(['Part','Stock','Minimum','Reserved','Available','Status','Action'],e.spareParts.map(x=>[x.part,x.stock,x.min,x.reserved,x.stock-x.reserved,`<b class="${x.status==='OUT OF STOCK'?'text-red-300':x.status==='LOW STOCK'?'text-amber-300':'text-emerald-300'}">${x.status}</b>`,x.stock<x.min?'REORDER':'NORMAL']));
                    if(view==='maintenancecost') body=hero('Maintenance Cost','Biaya labor, spare part, vendor dan downtime')+`<div class="grid grid-cols-2 lg:grid-cols-4 gap-3">${card('Maintenance YTD',money(142250000),'simulated OPEX','fa-screwdriver-wrench','amber')}${card('Labor',money(45000000),'technician cost','fa-user-gear','cyan')}${card('Spare Parts',money(58750000),'parts consumed','fa-box-open','violet')}${card('Vendor',money(38500000),'external service','fa-handshake','blue')}</div><div class="mt-4 bg-[#FBF9F5] border border-[#DDD5C5] text-[#1F1D1A] rounded-2xl p-5">${table(['Asset','Maintenance YTD','Operating Hours','Cost / Hour','Downtime'],e.assets.map(a=>[a.id,money(a.cost),a.hours,money(Math.round(a.cost/a.hours)),a.downtime+' h']))}</div>`;
                    if(view==='finance') body=hero('Finance & Cost Dashboard','Budget vs actual, OPEX, CAPEX, vendor spend dan maintenance exposure')+`<div class="grid grid-cols-2 lg:grid-cols-5 gap-3">${card('Budget',money(e.costs.budget),'monthly allocation','fa-wallet','cyan')}${card('Actual',money(e.costs.actual),pct(e.costs.actual,e.costs.budget)+'% utilized','fa-receipt','amber')}${card('Remaining',money(e.costs.budget-e.costs.actual),'available budget','fa-piggy-bank','emerald')}${card('Maintenance',money(e.costs.maintenance),'maintenance OPEX','fa-screwdriver-wrench','violet')}${card('CAPEX YTD',money(9200000000),'simulated investment','fa-building','blue')}</div><div class="mt-4 bg-[#FBF9F5] border border-[#DDD5C5] text-[#1F1D1A] rounded-2xl p-5">${table(['Cost Center','Actual','% of Total','Status'],[['Maintenance',money(e.costs.maintenance),pct(e.costs.maintenance,e.costs.actual)+'%','MONITORED'],['Operations',money(e.costs.operations),pct(e.costs.operations,e.costs.actual)+'%','NORMAL'],['Utilities',money(e.costs.utilities),pct(e.costs.utilities,e.costs.actual)+'%','NORMAL'],['Vendor',money(e.costs.vendor),pct(e.costs.vendor,e.costs.actual)+'%','MONITORED'],['Other',money(e.costs.other),pct(e.costs.other,e.costs.actual)+'%','NORMAL']])}</div>`;
                    if(view==='budget') body=hero('Budget Control','Allocation, utilization, variance dan threshold alert')+table(['Category','Budget','Actual','Variance','Utilization'],[['Operations',money(220000000),money(e.costs.operations),money(220000000-e.costs.operations),pct(e.costs.operations,220000000)+'%'],['Maintenance',money(160000000),money(e.costs.maintenance),money(160000000-e.costs.maintenance),pct(e.costs.maintenance,160000000)+'%'],['Utilities',money(70000000),money(e.costs.utilities),money(70000000-e.costs.utilities),pct(e.costs.utilities,70000000)+'%'],['Other',money(50000000),money(e.costs.other),money(50000000-e.costs.other),pct(e.costs.other,50000000)+'%']]);
                    if(view==='opex') body=hero('OPEX','Operating expenditure including maintenance, utilities, vendor and operations')+table(['Category','Monthly Actual','YTD Projection','Owner','Control'],[['Operations',money(e.costs.operations),money(e.costs.operations*12),'Operations Manager','NORMAL'],['Maintenance',money(e.costs.maintenance),money(e.costs.maintenance*12),'Maintenance Manager','MONITORED'],['Utilities',money(e.costs.utilities),money(e.costs.utilities*12),'Facility Manager','NORMAL'],['Vendor',money(e.costs.vendor),money(e.costs.vendor*12),'Procurement','MONITORED']]);
                    if(view==='capex') body=hero('CAPEX','Asset investment, business case dan lifecycle value')+table(['Project','Asset','Investment','Status','Owner','Expected Benefit'],[['CAPEX-026','RTG Replacement',money(6500000000),'APPROVED','Asset Manager','Availability +8%'],['CAPEX-027','Gate Barrier Upgrade',money(850000000),'PROPOSED','Operations','Gate safety'],['CAPEX-028','RFID Expansion',money(1900000000),'PLANNED','Security','Detection coverage']]);
                    if(view==='vendors') body=hero('Vendor & Purchase Order','Supplier performance, contract, PO value dan SLA')+table(['Vendor','Service','Active PO','YTD Spend','Performance','Contract'],[['PT ABC ENGINEERING','Crane Maintenance','3',money(420500000),'92%','ACTIVE'],['PT LOGISTICS PARTS','Spare Parts','5',money(285000000),'89%','ACTIVE'],['PT SECURE SYSTEMS','RFID / E-Seal','2',money(175000000),'96%','ACTIVE']]);
                    if(view==='costallocation') body=hero('Cost Allocation','Mapping biaya ke cost center, asset dan business process')+table(['Cost Center','Driver','Allocated Cost','Owner','Business Impact'],[['CC-OPS','Container throughput',money(e.costs.operations),'Operations','Service delivery'],['CC-MNT','Equipment hours',money(e.costs.maintenance),'Maintenance','Asset availability'],['CC-FAC','Energy consumption',money(e.costs.utilities),'Facility','Infrastructure'],['CC-VND','PO / service',money(e.costs.vendor),'Procurement','External services']]);
                    if(view==='risk') body=hero('Risk Register','Probability, impact, score, mitigation dan owner')+table(['Risk','Description','Probability','Impact','Score','Mitigation','Owner','Status'],e.risks.map(r=>[r.id,r.risk,r.prob,r.impact,`<b class="${r.score>=15?'text-red-300':r.score>=10?'text-amber-300':'text-emerald-300'}">${r.score}/25</b>`,r.mitigation,r.owner,r.status]));
                    if(view==='compliance') body=hero('Compliance Control','Control checklist untuk operasi, quality, asset dan finance')+table(['Control','Domain','Owner','Frequency','Evidence','Status'],[['CTRL-001','Gate Release','Operations','Per Transaction','Gate authorization log','COMPLIANT'],['CTRL-002','Maintenance PM','Asset','Monthly','Maintenance work order','COMPLIANT'],['CTRL-003','QA Critical Defect','QA','Per Release','Test evidence','MONITORED'],['CTRL-004','Budget Approval','Finance','Monthly','Budget approval record','COMPLIANT']]);
                    if(view==='findings') body=hero('Audit Findings','Temuan audit, evidence, owner dan due date')+table(['Finding','Area','Severity','Finding','Owner','Due','Status'],[['FND-026','Maintenance','HIGH','PM overdue on RTG-003','Maintenance Manager','10 Oct 2026','OPEN'],['FND-027','QA','MEDIUM','Retest evidence incomplete','QA Lead','09 Oct 2026','IN PROGRESS'],['FND-028','Finance','LOW','Vendor cost allocation late','Finance Manager','12 Oct 2026','OPEN']]);
                    if(view==='corrective') body=hero('Corrective Action / CAPA','Root cause, corrective action, owner, due date dan verification')+table(['CAPA','Finding','Root Cause','Action','Owner','Due','Status'],[['CAPA-011','FND-026','Schedule not synchronized','Fix PM calendar + notification','Maintenance Manager','10 Oct 2026','IN PROGRESS'],['CAPA-012','FND-027','Evidence rule missing','Enforce retest attachment','QA Lead','09 Oct 2026','IN PROGRESS']]);
                    if(view==='notifications') body=hero('Notification Center','Critical alerts dari operations, QA, maintenance, finance dan risk')+`<div class="space-y-2">${e.notifications.map(n=>`<div class="p-4 rounded-xl bg-[#FBF9F5] border border-[#DDD5C5] text-[#1F1D1A] flex items-start gap-3"><div class="w-2 h-2 rounded-full mt-2 ${n.sev==='CRITICAL'?'bg-red-500':n.sev==='HIGH'?'bg-orange-400':n.sev==='WARNING'?'bg-amber-400':'bg-[#1B4D63]'}"></div><div class="flex-1"><div class="flex justify-between gap-2"><b class="text-xs text-white">${n.title}</b><span class="text-[11px] text-slate-500">${n.time}</span></div><div class="text-[11px] text-slate-400 mt-1">${n.detail}</div></div><span class="text-[11px] font-black">${n.sev}</span></div>`).join('')}</div>`;
                    if(view==='management') body=hero('Management Overview','Executive view: operations + BA + QA + asset + finance + risk')+`<div class="grid grid-cols-2 lg:grid-cols-6 gap-3">${card('Operations','94%','service health','fa-tower-broadcast','cyan')}${card('Equipment','97%','availability','fa-industry','emerald')}${card('QA','91%','UAT readiness','fa-vial','violet')}${card('BA','92%','traceability','fa-briefcase','blue')}${card('Budget',pct(e.costs.actual,e.costs.budget)+'%','utilization','fa-coins','amber')}${card('Open Risk',e.risks.filter(r=>r.status==='OPEN').length,'requires action','fa-triangle-exclamation','red')}</div><div class="mt-4 grid lg:grid-cols-2 gap-4"><div class="bg-[#FBF9F5] border border-[#DDD5C5] text-[#1F1D1A] rounded-2xl p-5"><h3 class="text-white font-black">Executive Alerts</h3><div class="mt-3 space-y-2">${e.notifications.slice(0,3).map(n=>`<div class="p-3 rounded-lg bg-[#FBF9F5] border border-[#DDD5C5] text-[#1F1D1A] text-xs"><b class="text-white">${n.sev}</b> <span class="text-slate-300">${n.title}</span><div class="text-[11px] text-slate-500 mt-1">${n.detail}</div></div>`).join('')}</div></div><div class="bg-[#FBF9F5] border border-[#DDD5C5] text-[#1F1D1A] rounded-2xl p-5"><h3 class="text-white font-black">Management Focus</h3><div class="mt-3 grid grid-cols-2 gap-3">${card('Maintenance Cost',money(e.costs.maintenance),'monthly simulated','fa-screwdriver-wrench','amber')}${card('Open Defects',e.defects.filter(d=>d.status!=='CLOSED').length,'QA action queue','fa-bug','red')}${card('Open Risks',e.risks.filter(r=>r.status==='OPEN').length,'risk register','fa-shield','red')}${card('Change Requests',e.changes.length,'portfolio','fa-code-compare','violet')}</div></div></div>`;
                }
                const detailTitle = ({
                    control:'Live operational status', containers:'Manifest & cargo identity', gate:'Gate authorization matrix',
                    yard:'Yard occupancy & storage zones', eseal:'Electronic seal telemetry', rfid:'Reader & scan activity',
                    alerts:'Security & exception rules', customs:'Customs decision workflow', documents:'Document completeness',
                    ceisa:'Government-system integration', wms:'Warehouse inventory control', api:'Integration transaction monitor',
                    audit:'Traceable operational evidence', outboundflow:'Outbound consolidation, customs clearance, sealing & gate-out', ba:'Business analysis overview', requirements:'Requirement register', process:'Business process & rules', change:'Change request portfolio', traceability:'Requirement traceability matrix', stakeholders:'Stakeholder responsibility', qa:'Quality assurance overview', testcases:'Test case management', execution:'Test execution', defects:'Defect lifecycle', uat:'User acceptance testing', regression:'Regression readiness', assets:'Asset & equipment health', assetregister:'Asset register', maintenance:'Preventive maintenance schedule', workorders:'Maintenance work orders', spares:'Spare parts inventory', maintenancecost:'Maintenance cost analysis', finance:'Finance & cost overview', budget:'Budget control', opex:'Operating expenditure', capex:'Capital expenditure', vendors:'Vendor & purchase order', costallocation:'Cost allocation', risk:'Risk register', compliance:'Compliance controls', findings:'Audit findings', corrective:'Corrective action / CAPA', notifications:'Enterprise notification center', management:'Executive management overview' })[view] || '3D operational environment';
                const detailPanel = view === 'simulasi' ? '' : `<div class="mt-4 flex flex-wrap items-center justify-between gap-3 bg-[#FBF9F5] border border-[#DDD5C5] text-[#1F1D1A] rounded-xl p-3"><div class="text-[11px] uppercase tracking-widest text-slate-500 font-black">Operational Context</div><div class="flex flex-wrap items-center gap-2"><select onchange="app.setActiveRole(this.value)" class="bg-[#FBF9F5] border border-[#DDD5C5] text-[#1F1D1A] rounded-lg px-2 py-1.5 text-[11px] text-slate-300">${this.phase5.roles.map(r=>`<option ${r===this.phase5.activeRole?'selected':''}>${r}</option>`).join('')}</select><button onclick="app.refreshControlTower()" class="px-2 py-1.5 rounded-lg bg-[#1B4D63] text-[11px] text-[#FBF9F5] font-bold"><i class="fa-solid fa-rotate mr-1"></i>Refresh</button></div></div><div class="mt-4 grid md:grid-cols-3 gap-3"> <div class="bg-[#FBF9F5] border border-[#DDD5C5] text-[#1F1D1A] rounded-2xl p-4"> <div class="flex items-center justify-between"><span class="text-[11px] uppercase tracking-widest font-black text-slate-500">Current Shipment</span><i class="fa-solid fa-truck-fast text-[#1B4D63]"></i></div> <div class="mt-3 font-mono text-sm font-bold text-[#1F1D1A]">${d.plate}</div> <div class="text-[11px] text-slate-500 mt-1">${d.sscc} • ${d.doc}</div> <div class="mt-3 flex flex-wrap gap-2">${pill(cleared, cleared==='CLEARED'?'emerald':'amber')}${pill(lock,lock==='UNLOCKED'?'emerald':lock==='TAMPER'?'red':'rose')}</div> </div> <div class="bg-[#FBF9F5] border border-[#DDD5C5] text-[#1F1D1A] rounded-2xl p-4"> <div class="text-[11px] uppercase tracking-widest font-black text-slate-500">${detailTitle}</div> <div class="grid grid-cols-2 gap-2 mt-3 text-[11px]"> <div class="bg-[#EFE9DE] rounded-lg p-2"><span class="text-slate-500">RFID</span><b class="block text-[#1B4D63] mt-1">${s.isArrived?'DETECTED':'STANDBY'}</b></div> <div class="bg-[#EFE9DE] rounded-lg p-2"><span class="text-slate-500">WMS</span><b class="block text-[#1B4D63] mt-1">SYNCED</b></div> <div class="bg-[#EFE9DE] rounded-lg p-2"><span class="text-slate-500">CEISA</span><b class="block text-emerald-300 mt-1">${s.ceisaLastSync?'RESPONSE':'READY'}</b></div> <div class="bg-[#EFE9DE] rounded-lg p-2"><span class="text-slate-500">Gate</span><b class="block text-amber-300 mt-1">${gate02}</b></div> </div> </div> <div class="bg-[#FBF9F5] border border-[#DDD5C5] text-[#1F1D1A] rounded-2xl p-4"> <div class="text-[11px] uppercase tracking-widest font-black text-slate-500">Quick Actions</div> <div class="grid grid-cols-2 gap-2 mt-3"> <button onclick="app.openOps('containers')" class="p-2 rounded-lg bg-[#EFE9DE] hover:bg-[#EFE9DE] text-[11px] font-bold text-[#1F1D1A]">Manifest</button> <button onclick="app.openOps('customs')" class="p-2 rounded-lg bg-[#EFE9DE] hover:bg-[#EFE9DE] text-[11px] font-bold text-[#1F1D1A]">Clearance</button> <button onclick="app.openOps('eseal')" class="p-2 rounded-lg bg-[#EFE9DE] hover:bg-[#EFE9DE] text-[11px] font-bold text-[#1F1D1A]">E-Seal</button> <button onclick="app.openOps('simulasi')" class="p-2 rounded-lg bg-blue-600 hover:bg-blue-500 text-[11px] font-bold text-white">3D View</button> </div> </div> </div>`;
                el.innerHTML = `<div class="mb-5"><div class="flex items-center justify-between gap-4"><div><div class="text-[11px] text-blue-400 font-black uppercase tracking-widest">PLB / KEPABEANAN</div><h1 class="text-2xl font-bold text-[#1F1D1A] mt-1">${({control:'Control Tower',containers:'Container Management',gate:'Truck & Gate',yard:'Yard Management',eseal:'E-Seal Monitoring',rfid:'RFID Scanner',alerts:'Alert Center',customs:'Customs Clearance',documents:'Document Verification',ceisa:'CEISA Connection',wms:'WMS / PLB',api:'API / EDI Monitor',audit:'Audit Trail', outboundflow:'Outbound Customs Flow'})[view]||'Operations'}</h1><p class="text-[11px] text-slate-500 mt-1">${detailTitle}</p></div><div class="text-right shrink-0">${pill('LIVE SYSTEM','emerald')}<div class="text-[11px] text-slate-500 mt-1">${new Date().toLocaleTimeString('id-ID')} WIB</div></div></div></div>${body}${detailPanel}`;
                if (view === 'containers') this.renderContainerTable();
            },

            renderContainerTable(filter='') {
                const el=document.getElementById('ops-container-table'); if(!el)return;
                const rows=Object.values(this.cases).map(c=>[c.containerNo,c.esealId,c.truckPlate,this.caseStatusLabel(c.customsStatus),c.yardLocation]);
                const f=filter.toLowerCase(); const data=rows.filter(r=>r.join(' ').toLowerCase().includes(f));
                el.innerHTML=`<table class="w-full min-w-[680px] text-left text-xs"><thead><tr class="text-slate-500 border-b border-[#DDD5C5]"><th class="p-3">Container</th><th class="p-3">E-Seal</th><th class="p-3">Truck</th><th class="p-3">Status</th><th class="p-3">Location</th><th class="p-3">Action</th></tr></thead><tbody>${data.map(r=>`<tr class="border-b border-[#DDD5C5]"><td class="p-3 font-bold text-white">${r[0]}</td><td class="p-3 font-mono text-[#1B4D63]">${r[1]}</td><td class="p-3 text-slate-300">${r[2]}</td><td class="p-3"><span class="text-${r[3]==='CLEARED'?'emerald':'amber'}-400 font-black">${r[3]}</span></td><td class="p-3 text-slate-300">${r[4]}</td><td class="p-3"><button onclick="app.focusContainer('${r[0]}')" class="px-2 py-1 rounded bg-blue-600 hover:bg-blue-500 text-white font-bold">CASE</button></td></tr>`).join('')}</tbody></table>`;
            },

            getCase(id='MSCU1234567'){
                return this.cases[id] || this.cases["MSCU1234567"];
            },

            syncCaseToDB(id){
                const c = this.getCase(id);
                if (!c) return;
                fetch('api.php?action=update_case', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(c)
                }).catch(err => console.warn('Case DB sync error:', err));
            },

            caseStatusLabel(status){
                return ({
                    UNDER_REVIEW:'UNDER REVIEW',
                    CLEARED:'CLEARED',
                    HOLD:'CUSTOMS HOLD',
                    INSPECTION:'INSPECTION',
                    SUBMITTED:'SUBMITTED',
                    DRAFT:'DRAFT' })[status] || status;
            },

            caseStatusClass(status){
                return status === 'CLEARED' ? 'emerald' : (status === 'HOLD' ? 'red' : (status === 'INSPECTION' ? 'amber' : 'blue'));
            },

            openCase(id){
                const c = this.getCase(id);
                this.activeCaseId = c.containerNo;
                this.renderCaseModal(c);
                const modal = document.getElementById('modal-case');
                if(modal) modal.classList.remove('hidden');
                this.log('Shipment Case dibuka: '+c.containerNo,'action');
            },

            customsStages(){
                return [
                    {key:'DRAFT',label:'Draft',icon:'fa-file'},
                    {key:'SUBMITTED',label:'Submitted',icon:'fa-paper-plane'},
                    {key:'UNDER_REVIEW',label:'Under Review',icon:'fa-magnifying-glass'},
                    {key:'INSPECTION',label:'Inspection',icon:'fa-box-open'},
                    {key:'APPROVED',label:'Approved',icon:'fa-circle-check'},
                    {key:'CLEARED',label:'Cleared',icon:'fa-shield-check'}
                ];
            },

            documentLabel(key){
                return ({
                    commercialInvoice:'Commercial Invoice',
                    packingList:'Packing List',
                    billOfLading:'Bill of Lading',
                    customsDeclaration:'BC / Customs Declaration',
                    certificateOfOrigin:'Certificate of Origin',
                    deliveryOrder:'Delivery Order' })[key] || key;
            },

            caseDocumentSummary(c){
                const values = Object.values(c.documents || {});
                return {
                    total: values.length,
                    verified: values.filter(v=>v==='VERIFIED').length,
                    review: values.filter(v=>v==='REVIEW').length,
                    missing: values.filter(v=>v==='MISSING').length
                };
            },

            allDocumentsVerified(c){
                const d = this.caseDocumentSummary(c);
                return d.total > 0 && d.verified === d.total;
            },

            setCaseDocument(id,key,status){
                const c=this.getCase(id);
                if(!c || !c.documents || !(key in c.documents)) return;
                c.documents[key]=status;
                c.timeline.unshift({
                    time:new Date().toLocaleTimeString('id-ID',{hour12:false}),
                    actor:'DOCUMENT OFFICER',
                    event:this.documentLabel(key)+' → '+status,
                    status:status==='VERIFIED'?'DONE':'ACTIVE' });
                this.log(`${this.documentLabel(key)} untuk ${c.containerNo} → ${status}`,'action');
                this.syncCaseToDB(c.containerNo);
                this.renderOpsPanel('documents');
                if(this.activeCaseId===c.containerNo) this.renderCaseModal(c);
            },

            verifyCaseDocuments(id){
                const c=this.getCase(id);
                if(!c) return;
                Object.keys(c.documents || {}).forEach(k=>{
                    if(c.documents[k] !== 'MISSING') c.documents[k]='VERIFIED';
                });
                c.customsStage = 'APPROVED';
                c.customsStageIndex = 5;
                c.customsStatus = 'APPROVED';
                c.timeline.unshift({
                    time:new Date().toLocaleTimeString('id-ID',{hour12:false}),
                    actor:'CUSTOMS OFFICER',
                    event:'Document set verified — clearance eligible',
                    status:'DONE' });
                this.log('Document set '+c.containerNo+' diverifikasi. Clearance eligible.','res');
                this.syncCaseToDB(c.containerNo);
                this.renderOpsPanel('documents');
                if(this.activeCaseId===c.containerNo) this.renderCaseModal(c);
            },

            submitCustomsCase(id){
                const c=this.getCase(id);
                if(!c) return;
                const docs=this.caseDocumentSummary(c);
                if(docs.missing){
                    c.customsStatus='HOLD';
                    c.customsStage='HOLD';
                    c.customsStageIndex=4;
                    c.gateStatus='BLOCKED';
                    c.alerts=[{type:'DOCUMENT INCOMPLETE',severity:'HIGH',text:`${docs.missing} document(s) missing. Clearance blocked.`}];
                    this.log(`Customs ${c.containerNo} ditahan: dokumen belum lengkap.`,'warn');
                }else{
                    c.customsStatus='SUBMITTED';
                    c.customsStage='SUBMITTED';
                    c.customsStageIndex=1;
                    c.timeline.unshift({
                        time:new Date().toLocaleTimeString('id-ID',{hour12:false}),
                        actor:'CUSTOMS OPERATOR',
                        event:'Customs declaration submitted for review',
                        status:'DONE' });
                    this.log(`Customs declaration ${c.containerNo} submitted.`,'action');
                }
                this.syncCaseToDB(c.containerNo);
                this.renderOpsPanel('customs');
                if(this.activeCaseId===c.containerNo) this.renderCaseModal(c);
            },

            advanceCustomsCase(id){
                const c=this.getCase(id);
                if(!c) return;
                const docs=this.caseDocumentSummary(c);
                if(docs.missing){
                    c.customsStatus='HOLD';
                    c.customsStage='HOLD';
                    c.customsStageIndex=4;
                    c.gateStatus='BLOCKED';
                    c.alerts=[{type:'DOCUMENT INCOMPLETE',severity:'HIGH',text:`${docs.missing} document(s) missing. Clearance cannot advance.`}];
                    this.log(`Customs ${c.containerNo} tidak dapat maju: dokumen belum lengkap.`,'warn');
                    this.syncCaseToDB(c.containerNo);
                    this.renderOpsPanel('customs');
                    if(this.activeCaseId===c.containerNo) this.renderCaseModal(c);
                    return;
                }

                const stages=this.customsStages();
                const current=Math.max(0,Number(c.customsStageIndex ?? 0));
                const next=Math.min(current+1, stages.length-1);
                c.customsStageIndex=next;
                c.customsStage=stages[next].key;
                c.customsStatus=next>=5?'CLEARED':(next===4?'APPROVED':stages[next].key);

                if(next===5){
                    c.gateStatus='RELEASE_READY';
                    c.esealStatus='RELEASED';
                    c.alerts=[];
                }

                c.timeline.unshift({
                    time:new Date().toLocaleTimeString('id-ID',{hour12:false}),
                    actor:'CUSTOMS OFFICER',
                    event:'Customs stage → '+stages[next].label,
                    status:next===5?'DONE':'ACTIVE' });
                this.log(`Customs ${c.containerNo} → ${stages[next].label}`,'res');
                this.syncCaseToDB(c.containerNo);
                this.renderOpsPanel('customs');
                if(this.activeCaseId===c.containerNo) this.renderCaseModal(c);
            },

            openDocumentVerification(id){
                if(id) this.activeCaseId=id;
                this.openOps('documents');
            },

            renderCaseModal(c){
                const modal = document.getElementById('modal-case');
                if(!modal) return;
                const docEntries = [
                    ['Commercial Invoice',c.documents.commercialInvoice],
                    ['Packing List',c.documents.packingList],
                    ['Bill of Lading',c.documents.billOfLading],
                    ['BC / Customs Declaration',c.documents.customsDeclaration],
                    ['Certificate of Origin',c.documents.certificateOfOrigin],
                    ['Delivery Order',c.documents.deliveryOrder]
                ];
                const docs = docEntries.map(([name,status]) => {
                    const good = status === 'VERIFIED';
                    const missing = status === 'MISSING';
                    const cls = good ? 'emerald' : (missing ? 'red' : 'amber');
                    const icon = good ? 'fa-circle-check' : (missing ? 'fa-circle-xmark' : 'fa-clock');
                    return `<div class="flex items-center justify-between p-2.5 rounded-lg bg-[#FBF9F5] border border-[#DDD5C5] text-[#1F1D1A]"> <span class="text-slate-300">${name}</span> <span class="text-${cls}-400 font-bold flex items-center gap-1.5"><i class="fa-solid ${icon}"></i>${status}</span> </div>`;
                }).join('');

                const timeline = c.timeline.map(x => ` <div class="relative pl-7 pb-4"> <div class="absolute left-0 top-1.5 w-3 h-3 rounded-full ${x.status==='ACTIVE'?'bg-blue-400 ring-4 ring-blue-400/10':'bg-emerald-400'}"></div> <div class="flex justify-between gap-3"> <div><b class="text-white">${x.event}</b><div class="text-[11px] text-slate-500 mt-0.5">${x.actor}</div></div> <span class="font-mono text-[11px] text-slate-500">${x.time}</span> </div> </div>`).join('');

                modal.querySelector('[data-case-body]').innerHTML = ` <div class="grid xl:grid-cols-3 gap-4"> <div class="xl:col-span-2 space-y-4"> <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-3"> ${this.caseField('Shipment ID',c.shipmentId)}
                                ${this.caseField('Container',c.containerNo,true)}
                                ${this.caseField('BL Number',c.blNumber,true)}
                                ${this.caseField('Truck',c.truckPlate,true)}
                                ${this.caseField('Importer',c.importer)}
                                ${this.caseField('Origin / Destination',c.origin+' → '+c.destination)}
                                ${this.caseField('Cargo / HS',c.cargo+' / '+c.hsCode)}
                                ${this.caseField('Gross Weight',Number(c.grossWeight).toLocaleString('id-ID')+' kg')}
                            </div> <div class="bg-[#FBF9F5] border border-[#DDD5C5] text-[#1F1D1A] rounded-xl p-4"> <div class="flex justify-between items-center"> <h4 class="text-sm font-bold text-[#1F1D1A]">Operational Identity</h4> <span class="text-[11px] text-slate-500">Single Source of Truth</span> </div> <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-2 mt-3 text-[11px]"> ${this.caseChip('Customs',this.caseStatusLabel(c.customsStatus),this.caseStatusClass(c.customsStatus))}
                                    ${this.caseChip('Gate',c.gateStatus,'cyan')}
                                    ${this.caseChip('Yard',c.yardLocation,'violet')}
                                    ${this.caseChip('RFID',c.rfidStatus,'violet')}
                                    ${this.caseChip('E-Seal',c.esealStatus,'emerald')}
                                    ${this.caseChip('E-Seal ID',c.esealId,'cyan')}
                                    ${this.caseChip('BC Document',c.customsDocument,'blue')}
                                    ${this.caseChip('Alerts',String(c.alerts.length),c.alerts.length?'red':'emerald')}
                                </div> </div> <div class="bg-[#FBF9F5] border border-[#DDD5C5] text-[#1F1D1A] rounded-xl p-4"> <div class="flex justify-between items-center"> <h4 class="text-sm font-bold text-[#1F1D1A]">Document Completeness</h4> <button onclick="app.openDocumentVerification('${c.containerNo}')" class="px-2.5 py-1.5 rounded-lg bg-blue-600 text-white text-[11px] font-bold">Open Verification</button> </div> <div class="grid md:grid-cols-2 gap-2 mt-3">${docs}</div> </div> </div> <div class="bg-[#FBF9F5] border border-[#DDD5C5] text-[#1F1D1A] rounded-xl p-4"> <div class="flex justify-between items-center"> <h4 class="text-sm font-bold text-[#1F1D1A]">Activity Timeline</h4> <span class="text-[11px] text-slate-500">${c.timeline.length} events</span> </div> <div class="mt-4 border-l border-[#DDD5C5] ml-1 pl-3">${timeline}</div> </div> </div> <div class="mt-4 flex flex-wrap gap-2"> <button onclick="app.openOps('customs')" class="px-3 py-2 rounded-lg bg-blue-600 text-white text-[11px] font-black">OPEN CUSTOMS WORKFLOW</button> <button onclick="app.openDocumentVerification('${c.containerNo}')" class="px-3 py-2 rounded-lg bg-[#EFE9DE] text-[#1F1D1A] text-[11px] font-black">VERIFY DOCUMENTS</button> </div> ${c.alerts.length ? `<div class="mt-4 p-3 rounded-xl bg-red-950/30 border border-red-500/30"><b class="text-red-300 text-xs">ACTIVE EXCEPTION</b><div class="text-[11px] text-red-200 mt-1">${c.alerts.map(a=>a.type+': '+a.text).join('<br>')}</div></div>` : ''}
                `;
            },

            caseField(label,value,mono=false){
                return `<div class="bg-[#FBF9F5] border border-[#DDD5C5] text-[#1F1D1A] rounded-lg p-3"><div class="text-[11px] uppercase tracking-widest text-slate-500">${label}</div><div class="mt-1 text-[11px] font-bold ${mono?'font-mono text-[#1B4D63]':'text-white'} break-words">${value}</div></div>`;
            },

            caseChip(label,value,color='blue'){
                return `<div class="bg-[#EFE9DE] rounded-lg p-2"><span class="text-slate-500">${label}</span><b class="block text-${color}-300 mt-1 break-words">${value}</b></div>`;
            },

            recordAudit(action, actor='SYSTEM', caseId=this.activeCaseId, severity='INFO', detail='') {
                const c=this.getCase(caseId); const entry={id:'AUD-'+Date.now(),time:new Date().toLocaleString('id-ID',{hour12:false}),actor,action,caseId:caseId||'-',container:c?.containerNo||caseId||'-',severity,detail};
                this.auditTrail.unshift(entry);
                if(c) c.timeline.unshift({time:entry.time.split(', ').pop()||entry.time,actor,event:action,status:severity==='CRITICAL'?'CRITICAL':severity==='INFO'?'DONE':'ACTIVE'});
                fetch('api.php?action=add_audit', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(entry)
                }).catch(err => {});
                this.log(`[AUDIT] ${actor}: ${action}${detail?' — '+detail:''}`,'action'); return entry;
            },
            getExceptions(){ const rows=[]; Object.values(this.cases).forEach(c=>(c.alerts||[]).forEach((a,i)=>rows.push({...a,caseId:c.containerNo,index:i}))); return rows; },
            acknowledgeException(caseId,index){ const c=this.getCase(caseId); if(!c?.alerts?.[index])return; const a=c.alerts[index]; c.alerts.splice(index,1); this.recordAudit('Exception acknowledged: '+a.type,'CONTROL TOWER',caseId,'MEDIUM',a.text); this.syncCaseToDB(c.containerNo); this.renderOpsPanel('alerts'); },
            resolveException(caseId,index){ const c=this.getCase(caseId); if(!c?.alerts?.[index])return; const a=c.alerts[index]; if(a.type==='ESEAL_TAMPER'){c.esealStatus='SECURE';c.gateStatus='IN_YARD';} if(a.type==='CUSTOMS_HOLD'){c.customsStatus='UNDER_REVIEW';c.customsStage='UNDER_REVIEW';} c.alerts.splice(index,1); this.recordAudit('Exception resolved: '+a.type,'CONTROL TOWER',caseId,'INFO','Operational state restored'); this.syncCaseToDB(c.containerNo); this.renderOpsPanel('alerts'); },
            submitCaseToCEISA(id=this.activeCaseId){
                const c=this.getCase(id); if(!c)return; const tx={id:'TXN-'+Date.now(),caseId:c.containerNo,shipmentId:c.shipmentId,status:'SENT',response:'PENDING',time:new Date().toLocaleString('id-ID',{hour12:false}),document:c.customsDocument};
                this.ceisaTransactions.unshift(tx); this.state.ceisaLastSync=new Date().toISOString(); this.recordAudit('CEISA transaction submitted','CEISA GATEWAY',id,'INFO',tx.id+' / '+c.customsDocument); this.renderOpsPanel('ceisa');
                setTimeout(()=>{ const complete=this.allDocumentsVerified(c), blocked=c.esealStatus==='TAMPER'||c.customsStatus==='HOLD'; tx.status='RECEIVED'; tx.response=blocked?'HOLD':(complete?'CLEAR':'DOCUMENT_REVIEW'); tx.http=200; tx.completedAt=new Date().toLocaleString('id-ID',{hour12:false});
                    if(tx.response==='CLEAR'){c.customsStatus='CLEARED';c.customsStage='CLEARED';c.customsStageIndex=5;this.recordAudit('CEISA response CLEAR — customs clearance approved','CEISA',id,'INFO',tx.id);}
                    else if(tx.response==='HOLD'){c.customsStatus='HOLD';c.customsStage='HOLD';c.customsStageIndex=2;if(!c.alerts.some(a=>a.type==='CUSTOMS_HOLD'))c.alerts.push({type:'CUSTOMS_HOLD',severity:'HIGH',text:'CEISA returned HOLD; customs decision requires officer action.'});this.recordAudit('CEISA response HOLD — customs decision blocked','CEISA',id,'HIGH',tx.id);}
                    else{c.customsStatus='UNDER_REVIEW';c.customsStage='UNDER_REVIEW';c.customsStageIndex=2;if(!c.alerts.some(a=>a.type==='DOCUMENT_MISSING'))c.alerts.push({type:'DOCUMENT_MISSING',severity:'HIGH',text:'Document set incomplete; CEISA requests review.'});this.recordAudit('CEISA response DOCUMENT_REVIEW','CEISA',id,'HIGH',tx.id);}
                    this.syncCaseToDB(c.containerNo);
                    this.renderOpsPanel('ceisa'); if(this.activeCaseId===id)this.renderCaseModal(c); },900);
            },
            clearCaseExceptions(id=this.activeCaseId){const c=this.getCase(id);if(!c)return;const n=c.alerts?.length||0;c.alerts=[];if(c.esealStatus==='TAMPER')c.esealStatus='SECURE';if(c.gateStatus==='BLOCKED')c.gateStatus='IN_YARD';this.recordAudit('All active exceptions cleared','CONTROL TOWER',id,'INFO',n+' exception(s) closed');this.syncCaseToDB(c.containerNo);this.renderOpsPanel('alerts');},
            filterOpsContainers(v){ this.renderContainerTable(v); },
            focusContainer(id){ this.openCase(id); },
            focusYard(zone){ this.log('Fokus kamera yard: '+zone,'action'); this.openOps('simulasi'); const pos={A:[28,18,18,22,0,0],B:[-12,16,-42,-12,0,-28],WAREHOUSE:[30,14,32,18,4,0]}[zone]||[0,18,30,0,0,0]; sim3D.camera.position.set(pos[0],pos[1],pos[2]); sim3D.controls.target.set(pos[3],pos[4],pos[5]); sim3D.controls.update(); },
            gateInCase(){
                const c = this.getCase(this.activeCaseId);
                c.gateStatus = 'IN_YARD';
                c.rfidStatus = 'DETECTED';
                c.timeline.push({time:new Date().toLocaleTimeString('id-ID'),actor:'GATE OFFICER',event:'Gate In approved / RFID identity confirmed',status:'DONE'});
                this.log('GATE IN approved: '+c.containerNo,'res');
                this.syncCaseToDB(c.containerNo);
                this.renderOpsPanel('gate');
            },

            assignYardSlot(slot){
                const c = this.getCase(this.activeCaseId);
                if (c.customsStatus === 'CLEARED' && slot.startsWith('B')) {
                    this.log('Yard assignment rejected: cleared cargo tidak ditempatkan di HOLD zone.','warn');
                    return;
                }
                c.yardLocation = slot;
                c.gateStatus = 'IN_YARD';
                c.timeline.push({time:new Date().toLocaleTimeString('id-ID'),actor:'YARD OPERATOR',event:'Yard slot assigned → '+slot,status:'DONE'});
                this.log('Yard slot '+slot+' assigned to '+c.containerNo,'res');
                this.syncCaseToDB(c.containerNo);
                this.renderOpsPanel('yard');
            },

            requestGateOut(){
                const c = this.getCase(this.activeCaseId);
                const ok = c.customsStatus === 'CLEARED' && c.esealStatus === 'RELEASED' && c.rfidStatus === 'DETECTED';
                if (!ok) {
                    c.gateStatus = 'BLOCKED';
                    this.log('GATE OUT BLOCKED: prerequisite belum terpenuhi untuk '+c.containerNo,'warn');
                    window.plbNotify('Gate Out ditolak. Pastikan Customs CLEARED, E-Seal RELEASED, dan RFID DETECTED.', 'error');
                    this.syncCaseToDB(c.containerNo);
                    this.renderOpsPanel('gate');
                    return;
                }
                c.gateStatus = 'RELEASED';
                c.timeline.push({time:new Date().toLocaleTimeString('id-ID'),actor:'GATE OFFICER',event:'Gate Out authorized',status:'DONE'});
                this.log('GATE OUT RELEASED: '+c.containerNo,'res');
                this.syncCaseToDB(c.containerNo);
                this.renderOpsPanel('gate');
            },

            releaseESealCase(){
                const c = this.getCase(this.activeCaseId);
                if (c.customsStatus !== 'CLEARED') {
                    this.log('E-Seal release blocked: Customs belum CLEARED.','warn');
                    window.plbNotify('E-Seal belum boleh direlease sebelum Customs CLEARED.', 'warn');
                    return;
                }
                c.esealStatus = 'RELEASED';
                c.gateStatus = 'RELEASE_AUTHORIZED';
                c.timeline.push({time:new Date().toLocaleTimeString('id-ID'),actor:'CUSTOMS OFFICER',event:'E-Seal release authorized',status:'DONE'});
                this.log('E-Seal RELEASED: '+c.containerNo,'res');
                this.syncCaseToDB(c.containerNo);
                this.renderOpsPanel('eseal');
            },

            simulateTamperCase(){
                const c = this.getCase(this.activeCaseId);
                c.esealStatus = 'TAMPER';
                c.gateStatus = 'BLOCKED';
                c.alerts = c.alerts || [];
                if (!c.alerts.some(a => a.type === 'ESEAL_TAMPER')) c.alerts.push({type:'ESEAL_TAMPER',text:'E-Seal tamper event detected; Gate blocked.'});
                c.timeline.push({time:new Date().toLocaleTimeString('id-ID'),actor:'E-SEAL MONITOR',event:'TAMPER ALERT detected',status:'CRITICAL'});
                this.recordAudit('E-Seal tamper detected','E-SEAL MONITOR',c.containerNo,'CRITICAL','Gate automatically blocked');
                this.log('E-SEAL TAMPER ALERT: '+c.containerNo,'warn');
                this.syncCaseToDB(c.containerNo);
                this.renderOpsPanel('eseal');
            },

            manualRFIDScan(){
                if(!this.state.isArrived){ this.log('RFID scan ditunda: belum ada truck/container di portal.','warn'); return; }
                this.log('RFID Reader Gate 02 memulai scanning...','action'); sim3D.setScanning(true,'GATE02');
                setTimeout(()=>{sim3D.setScanning(false,'GATE02'); this.log('RFID DETECTED: '+this.data.sscc,'res'); this.renderOpsPanel('rfid');},900);
            },
            verifyDocuments(){
                const id=this.activeCaseId || 'MSCU1234567';
                this.verifyCaseDocuments(id);
                this.state.docVerified=true;
            },
            testCEISA(){ this.log('Testing CEISA 4.0 gateway connection...','action'); setTimeout(()=>{this.state.ceisaLastSync=new Date().toISOString(); this.recordAudit('CEISA gateway connection verified','SYSTEM',this.activeCaseId,'INFO','HTTP 200 / gateway online'); this.log('CEISA gateway: CONNECTION OK / RESPONSE 200.','res'); this.renderOpsPanel('ceisa');},700); },

            advanceOutboundFlow() {
                const step=this.state.outboundFlowStep;
                const labels=['PENAMPUNGAN','SORTING','CONSOLIDATION','CUSTOMS DECLARATION','CUSTOMS REVIEW','CUSTOMS SEAL','GATE OUT'];
                if(step>=6)return;
                this.state.outboundFlowStep=step+1;
                const next=labels[step+1];
                const messages={
                    1:'Barang customer diterima di area penampungan outbound.',
                    2:'Barang disortir berdasarkan destination dan rencana pengiriman.',
                    3:'Barang tujuan Singapore dikonsolidasikan ke container MSCU-OUT-2026-001.',
                    4:'Daftar isi container dan dokumen declaration dikirim ke sistem Bea Cukai.',
                    5:'Customs Officer melakukan review dokumen dan menetapkan cargo sesuai untuk sealing.',
                    6:'Customs Officer memasang dan mengunci E-Seal. Container siap menuju Gate Out.' };
                this.log(messages[step+1] || ('Outbound flow masuk tahap '+next+'.'),'action');
                this.recordAudit('Outbound flow step completed','OUTBOUND / CUSTOMS',this.activeCaseId,'INFO',next);
                this.renderOpsPanel('outboundflow');
            },
            resetOutboundFlow() {
                this.state.outboundFlowStep=0;
                this.log('Outbound end-to-end simulation di-reset ke tahap PENAMPUNGAN.','system');
                this.renderOpsPanel('outboundflow');
            },

            setLogisticsMode(mode) {
                this.logisticsMode = mode;
                const bIn = document.getElementById('btn-mode-inbound');
                const bOut = document.getElementById('btn-mode-outbound');
                if (mode === 'INBOUND') {
                    if (bIn) bIn.className = 'py-1.5 px-2 rounded text-[11px] font-semibold bg-[#1B4D63] text-white transition flex items-center justify-center gap-1.5';
                    if (bOut) bOut.className = 'py-1.5 px-2 rounded text-[11px] font-medium text-[#544D44] hover:text-[#1F1D1A] transition flex items-center justify-center gap-1.5';
                    this.log('Mode dialihkan ke: INBOUND (Penerimaan kontainer dari Pelabuhan -> Yard PLB -> Gate Outbound)', 'action');
                    this.resetSystem();
                } else {
                    if (bOut) bOut.className = 'py-1.5 px-2 rounded text-[11px] font-semibold bg-[#1F6B48] text-white transition flex items-center justify-center gap-1.5';
                    if (bIn) bIn.className = 'py-1.5 px-2 rounded text-[11px] font-medium text-[#544D44] hover:text-[#1F1D1A] transition flex items-center justify-center gap-1.5';
                    this.log('Mode dialihkan ke: OUTBOUND (Kontainer ekspor dari Gate-In -> Yard Blok C -> Dek Kapal)', 'action');
                    this.startOutboundDirect();
                }
            },

            startOutboundDirect() {
                this.cycle++;
                this.state.isArrived = true;
                this.state.arrivedAt = Date.now();
                this.log('Mode Outbound: Truk dari gudang siap dimuat & melaju langsung ke Pos Gate 02 Outbound.', 'system');
                
                // Truk mulai di depan Gantry Loader bermuatan
                sim3D.setTruckPosition(38, 0, 0);
                sim3D.setContainerLoaded(true);
                sim3D.setEsealLockState('LOCKED');
                this.setLockView('emerald', 'TERKUNCI (LOCKED)', 'Kontainer dari Gudang PLB sudah disegel E-Seal.');

                setTimeout(() => {
                    this.stage3ExitOutbound();
                }, 1200);
            },

            getTimestamp() {
                const now = new Date();
                return `${now.getHours().toString().padStart(2, '0')}:${now.getMinutes().toString().padStart(2, '0')}:${now.getSeconds().toString().padStart(2, '0')}.${now.getMilliseconds().toString().padStart(3, '0')}`;
            },

            log(message, type = 'info', json = null) {
                const div = document.createElement('div');
                div.className = 'mb-1.5';
                
                let colorClass = 'text-green-400';
                let icon = '';

                switch(type) {
                    case 'system': colorClass = 'text-[#1B4D63]'; break;
                    case 'error': colorClass = 'text-rose-400 font-bold'; icon = '<i class="fa-solid fa-xmark mr-1"></i> '; break;
                    case 'warn': colorClass = 'text-amber-400'; icon = '<i class="fa-solid fa-triangle-exclamation mr-1"></i> '; break;
                    case 'req': colorClass = 'text-[#1B4D63]'; icon = '<i class="fa-solid fa-arrow-right-to-bracket mr-1"></i> '; break;
                    case 'res': colorClass = 'text-[#1F6B48]'; icon = '<i class="fa-solid fa-arrow-right-from-bracket mr-1"></i> '; break;
                    case 'action': colorClass = 'text-yellow-300 font-semibold'; icon = '<i class="fa-solid fa-bolt mr-1"></i> '; break;
                    default: icon = '<i class="fa-solid fa-angle-right mr-1 text-slate-500"></i> ';
                }

                let content = `<span class="text-slate-500 mr-1.5">[${this.getTimestamp()}]</span><span class="${colorClass}">${icon}${message}</span>`;
                
                if (json) {
                    const formattedJson = JSON.stringify(json, null, 2).replace(/\n/g, '<br>').replace(/ /g, '&nbsp;');
                    content += `<div class="mt-1 p-2 bg-[#EFE9DE] rounded border border-[#DDD5C5] text-[11px] text-slate-300 font-mono">${formattedJson}</div>`;
                }

                div.innerHTML = content;
                this.ui.terminal.appendChild(div);
                while (this.ui.terminal.childElementCount > 250) this.ui.terminal.removeChild(this.ui.terminal.firstChild);
                this.ui.terminal.scrollTop = this.ui.terminal.scrollHeight;
            },

            updateSopGuide(badge, text, type = 'info') {
                const elBadge = document.getElementById('sop-guide-badge');
                const elText = document.getElementById('sop-guide-text');
                const elBanner = document.getElementById('sop-guide-banner');
                if (elBadge) {
                    elBadge.innerText = badge;
                    if (type === 'warn') {
                        elBadge.className = 'px-2 py-0.5 rounded bg-amber-500 text-slate-950 font-bold text-[11px] uppercase tracking-wider shrink-0';
                    } else if (type === 'success') {
                        elBadge.className = 'px-2 py-0.5 rounded bg-emerald-600 text-white font-bold text-[11px] uppercase tracking-wider shrink-0';
                    } else if (type === 'error') {
                        elBadge.className = 'px-2 py-0.5 rounded bg-rose-600 text-white font-bold text-[11px] uppercase tracking-wider shrink-0 ';
                    } else {
                        elBadge.className = 'px-2 py-0.5 rounded bg-blue-600 text-white font-bold text-[11px] uppercase tracking-wider shrink-0';
                    }
                }
                if (elText) {
                    elText.innerHTML = text;
                }
                if (elBanner) {
                    elBanner.className = 'hidden';
                }
            },

            showSopHelpModal() {
                const m = document.getElementById('modal-sop-help');
                if (m) m.classList.remove('hidden');
            },

            closeSopHelpModal() {
                const m = document.getElementById('modal-sop-help');
                if (m) m.classList.add('hidden');
            },

            getSim3D() {
                if (typeof window !== 'undefined' && window.sim3D) return window.sim3D;
                if (typeof sim3D !== 'undefined') return sim3D;
                return null;
            },

            resetCurrentInboundStateOnly() {
                this.state.isArrived = false;
                this.state.isProcessingAPI = false;
                this.state.isCleared = false;
                this.state.isTampered = false;
                this.state.weightMismatch = false;
                this.inboundScannerHoldAuthorized = false;
                this.inboundAnimatingStage = 0;
                if (this.ui && this.ui.btnArrive) this.ui.btnArrive.classList.remove('state-disabled');
            },

            // =========================================================================
            // INTERACTIVE GUIDED INBOUND SIMULATION ENGINE (STAGES 0 TO 5)
            // =========================================================================
            setInboundSimMode(mode) {
                const validModes = ['GUIDED', 'MANUAL', 'AUTO_DEMO'];
                this.inboundSimMode = validModes.includes(mode) ? mode : 'GUIDED';
                this.state.auto = (this.inboundSimMode === 'AUTO_DEMO');

                const selMode = document.getElementById('sel-inbound-sim-mode');
                if (selMode && selMode.value !== this.inboundSimMode) {
                    selMode.value = this.inboundSimMode;
                }
                const chkAuto = document.getElementById('chk-auto');
                if (chkAuto) chkAuto.checked = (this.inboundSimMode === 'AUTO_DEMO');

                const modeLabels = {
                    GUIDED: 'GUIDED SIMULATION (Animasi otomatis per tahap, berhenti pada titik keputusan)',
                    MANUAL: 'MANUAL STEP (Eksekusi tahap satu per satu secara penuh)',
                    AUTO_DEMO: 'AUTO DEMO (Berjalan otomatis hingga selesai; berhenti jika ada exception/validasi gagal)' };
                this.log(` Mode Simulasi Inbound diubah ke: ${modeLabels[this.inboundSimMode]}`, 'system');
                this.renderInboundGuidedUI();

                if (this.inboundSimMode === 'AUTO_DEMO' && this.activeInboundContainer && this.inboundAnimatingStage === 0) {
                    const stg = Number(this.activeInboundContainer.current_stage || 0);
                    if (stg < 5 && !this.hasActiveInboundBlockingException()) {
                        setTimeout(() => this.executeNextInboundStage(), 400);
                    }
                }
            },

            hasActiveInboundBlockingException() {
                const item = this.activeInboundContainer;
                if (!item) return false;
                if (item.eseal_status === 'TAMPERED' || this.state.isTampered) return true;
                if (item.rfid_status === 'MISMATCH' && !this.inboundScannerHoldAuthorized) return true;
                const ceisa = (item.ceisa_status || '').toUpperCase();
                if (['JALUR_MERAH', 'HOLD', 'REJECTED', 'API_ERROR'].includes(ceisa)) return true;
                return false;
            },

            toggleSimulationPause() {
                const s3d = this.getSim3D();
                if (!s3d || typeof s3d.togglePause !== 'function') return;
                const paused = s3d.togglePause();
                const icon = document.getElementById('icon-sim-pause');
                const lbl = document.getElementById('lbl-sim-pause');
                const btn = document.getElementById('btn-sim-pause');
                if (paused) {
                    if (icon) icon.className = 'fa-solid fa-play text-[11px] text-amber-400';
                    if (lbl) lbl.innerText = 'RESUME';
                    if (btn) btn.className = 'px-2 py-1 rounded-lg bg-amber-950/80 hover:bg-amber-900 text-amber-300 text-[11px] font-bold transition flex items-center gap-1 border border-amber-500/60';
                    this.log(' Animasi 3D dijeda (PAUSED). Klik RESUME untuk melanjutkan.', 'warn');
                } else {
                    if (icon) icon.className = 'fa-solid fa-pause text-[11px] text-amber-400';
                    if (lbl) lbl.innerText = 'PAUSE';
                    if (btn) btn.className = 'px-2 py-1 rounded-lg bg-[#EFE9DE] hover:bg-[#E6DEC9] text-slate-200 text-[11px] font-bold transition flex items-center gap-1 border border-[#C9BFA9]';
                    this.log('▶ Animasi 3D dilanjutkan (RESUMED).', 'system');
                }
            },

            replayCurrentInboundStage() {
                const item = this.activeInboundContainer;
                if (!item) return;
                const stg = Number(item.current_stage || 0);
                const s3d = this.getSim3D();
                if (s3d && typeof s3d.resumeSimulation === 'function') s3d.resumeSimulation();
                this.inboundAnimatingStage = 0;

                this.log(` Memutar ulang (REPLAY) visualisasi Tahap ${stg <= 1 ? 1 : stg} untuk kontainer [${item.container_no}]...`, 'system');
                if (stg <= 1) {
                    this.state.isArrived = false;
                    this.triggerArrival(true);
                } else if (stg === 2) {
                    this.runInboundStage2Scanner(true);
                } else if (stg === 3) {
                    this.inboundStage3YardPenampungan(true);
                } else if (stg === 4) {
                    this.state.isProcessingAPI = false;
                    this.state.isCleared = false;
                    this.triggerAPI(true);
                } else if (stg === 5) {
                    this.assignExternalTruckTMS(true);
                }
            },

            executeNextInboundStage() {
                const item = this.activeInboundContainer;
                if (!item) {
                    this.triggerArrival();
                    return;
                }
                if (this.inboundAnimatingStage > 0) {
                    this.log(' Tahap sedang berjalan. Harap tunggu animasi tahap ini selesai.', 'warn');
                    return;
                }
                const stg = Number(item.current_stage || 0);
                const rfid = (item.rfid_status || 'PENDING').toUpperCase();
                const ceisa = (item.ceisa_status || 'WAITING').toUpperCase();
                const eseal = (item.eseal_status || 'LOCKED').toUpperCase();

                if (eseal === 'TAMPERED' || this.state.isTampered) {
                    this.updateSopGuide('TAHAP DIBLOKIR: E-SEAL TAMPERED', ' Segel E-Seal dalam kondisi <b>TAMPERED</b>! Klik tombol <b>"Pulihkan Segel"</b> terlebih dahulu.', 'error');
                    return;
                }
                if (stg === 0) {
                    this.triggerArrival();
                } else if (stg === 1) {
                    this.runInboundStage2Scanner();
                } else if (stg === 2) {
                    if (rfid === 'MISMATCH' && !this.inboundScannerHoldAuthorized) {
                        this.updateSopGuide('TAHAP 2 DIBLOKIR: MISMATCH SCANNER', ' Data Scanner Gate-In <b>MISMATCH</b>! Pilih tindakan pada panel Exception (Retry Scan / Verifikasi Data / Catat & Hold).', 'error');
                        return;
                    }
                    this.inboundStage3YardPenampungan();
                } else if (stg === 3) {
                    this.triggerAPI();
                } else if (stg === 4) {
                    if (ceisa !== 'SPPB_HIJAU') {
                        this.updateSopGuide('TAHAP 4A BELUM CLEAR', ` Status Customs saat ini <b>${ceisa}</b>. Selesaikan verifikasi CEISA hingga <b>SPPB_HIJAU</b> terlebih dahulu.`, 'warn');
                        return;
                    }
                    if (eseal !== 'UNLOCKED') {
                        this.promptReleaseInboundEseal();
                        return;
                    }
                    this.assignExternalTruckTMS();
                } else if (stg >= 5) {
                    this.updateSopGuide('SIMULASI SELESAI', ` Kontainer <b>${item.container_no}</b> telah menyelesaikan seluruh 5 tahap Inbound!`, 'success');
                }
            },

            promptResetSingleContainer() {
                const item = this.activeInboundContainer;
                if (!item) return;
                const modal = document.getElementById('modal-reset-single-container');
                const lbl = document.getElementById('reset-modal-container-no');
                if (lbl) lbl.innerText = item.container_no;
                if (modal) modal.classList.remove('hidden');
            },

            async confirmResetSingleContainer() {
                const modal = document.getElementById('modal-reset-single-container');
                if (modal) modal.classList.add('hidden');
                const item = this.activeInboundContainer;
                if (!item) return;
                const cNo = item.container_no;

                try {
                    const res = await fetch('api.php?action=reset_inbound_container', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({ container_no: cNo })
                    });
                    const json = await res.json();
                    if (json && json.success && json.data) {
                        this.resetCurrentInboundStateOnly();
                        this.onDatabaseUpdated(json.data);
                        this.prepareGuidedInboundStage0(cNo);
                        this.log(` Simulasi kontainer [${cNo}] berhasil di-reset ke Tahap 0 (Registered, E-Seal LOCKED).`, 'res');
                    }
                } catch (e) {
                    console.error(e);
                }
            },

            prepareGuidedInboundStage0(containerNo, scenario) {
                const db = window.INITIAL_DB_DATA || {};
                const inbounds = db.inboundManifest || [];
                const item = inbounds.find(i => i.container_no === containerNo) || this.activeInboundContainer || inbounds[0];
                if (!item) return;

                this.cycle = (this.cycle || 0) + 1;
                if (this.dwellingInterval) {
                    clearInterval(this.dwellingInterval);
                    this.dwellingInterval = null;
                }
                if (typeof this.cancelPendingCompletionReset === 'function') {
                    this.cancelPendingCompletionReset();
                }
                this.setDirectorAnimStatus(null);
                this.resetCurrentInboundStateOnly();
                this.applyInboundContainerToHud(item);

                if (scenario) {
                    const selSc = document.getElementById('sel-scenario');
                    if (selSc) {
                        const mapSc = { CLEAR: 'SPPB_HIJAU', REJECT: 'REJECTED', TIMEOUT: 'API_ERROR' };
                        selSc.value = mapSc[scenario] || scenario;
                    }
                }

                // Reset Stage 1 sub-status pills
                this.updateStage1SubStatus('READY');
                const mismatchPanel = document.getElementById('inb-scanner-mismatch-panel');
                if (mismatchPanel) mismatchPanel.classList.add('hidden');
                const confirmBox = document.getElementById('inb-eseal-confirm-box');
                if (confirmBox) confirmBox.classList.add('hidden');
                const compCard = document.getElementById('inb-completion-summary-card');
                if (compCard) compCard.classList.add('hidden');

                const s3d = this.getSim3D();
                if (s3d) {
                    if (typeof s3d.resumeSimulation === 'function') s3d.resumeSimulation();
                    if (typeof s3d.clearActiveAnimations === 'function') s3d.clearActiveAnimations();
                    if (typeof s3d.triggerGate01TamperAlarm === 'function') s3d.triggerGate01TamperAlarm(false);
                    s3d.setTruckPosition(-32.0, 0, -36.0, -Math.PI / 2);
                    s3d.setContainerLoaded(false);
                    s3d.setBarrierGateOpen(false);
                    s3d.setOutboundBarrierOpen(false);
                    s3d.setEsealLockState('LOCKED');
                    s3d.setScanning(false);
                    if (s3d.shipGroup) s3d.shipGroup.position.set(-54, -0.5, -62);
                    if (s3d.shipDeckContainers) s3d.shipDeckContainers.forEach(c => { c.visible = true; });
                    if (s3d.shipTargetContainer) s3d.shipTargetContainer.visible = true;
                    if (s3d.quayContainerMesh) s3d.quayContainerMesh.visible = false;
                    if (s3d.yardPlacedContainerA) s3d.yardPlacedContainerA.visible = false;
                    if (s3d.yardPlacedContainerB) s3d.yardPlacedContainerB.visible = false;
                    if (s3d.yardTargetContainer) s3d.yardTargetContainer.visible = false;
                    if (s3d.extTruck) s3d.extTruck.visible = false;
                    s3d.setCameraPreset('SHIP', true);
                }
                this.inboundPhaseMs = { start0: Date.now() };

                this.renderInboundGuidedUI();
                if ((!this.outboundState || this.outboundState.mode !== 'OUTBOUND') && typeof this.showStageDirectorOverlay === 'function') {
                    this.showStageDirectorOverlay('INBOUND', Number((item && item.current_stage) || 0));
                }
                this.updateSopGuide(
                    'TAHAP 0 SELESAI: SIAP BONGKAR KAPAL',
                    ` Kontainer <b>${item.container_no}</b> (${item.importer}) terdaftar dengan E-Seal <b>${item.eseal_id} [LOCKED ]</b>. Klik tombol <b>"MULAI BONGKAR (TAHAP 1)"</b> untuk memulai!`,
                    'info' );

                if (this.inboundSimMode === 'AUTO_DEMO') {
                    setTimeout(() => this.triggerArrival(), 700);
                }
            },

            updateStage1SubStatus(phase) {
                const normPhase = String(phase || 'READY').trim().toUpperCase().replace(/\s+/g, '_');
                this.inboundSubStatus = normPhase;
                const badge = document.getElementById('inb-s1-substatus-badge');
                const pArr = document.getElementById('sub-s1-arrived');
                const pUnl = document.getElementById('sub-s1-unloading');
                const pTrf = document.getElementById('sub-s1-transferred');

                const baseCls = 'py-1 px-1 rounded bg-[#FBF9F5] border border-[#DDD5C5] text-[#1F1D1A] text-slate-500 font-mono transition-all';
                const activeCls = 'py-1 px-1 rounded bg-blue-950/80 border border-blue-500 text-blue-300 font-mono font-bold shadow transition-all';
                const doneCls = 'py-1 px-1 rounded bg-emerald-950/70 border border-emerald-500/60 text-emerald-300 font-mono font-bold transition-all';

                if (normPhase === 'VESSEL_ARRIVED') {
                    if (badge) { badge.innerText = 'VESSEL ARRIVED'; badge.className = 'text-[11px] font-mono px-1.5 py-0.5 rounded bg-blue-900/60 text-blue-300 border border-blue-500/40 font-bold'; }
                    if (pArr) pArr.className = activeCls;
                    if (pUnl) pUnl.className = baseCls;
                    if (pTrf) pTrf.className = baseCls;
                } else if (normPhase === 'UNLOADING') {
                    if (badge) { badge.innerText = 'UNLOADING (STS 01)'; badge.className = 'text-[11px] font-mono px-1.5 py-0.5 rounded bg-amber-900/60 text-amber-300 border border-amber-500/40 font-bold '; }
                    if (pArr) pArr.className = doneCls;
                    if (pUnl) pUnl.className = activeCls;
                    if (pTrf) pTrf.className = baseCls;
                } else if (normPhase === 'TRANSFERRED_TO_TRUCK') {
                    if (badge) { badge.innerText = 'ON TRUCK'; badge.className = 'text-[11px] font-mono px-1.5 py-0.5 rounded bg-[#EBF5EE] text-[#1F6B48] border border-[#BBDCC6] font-bold'; }
                    if (pArr) pArr.className = doneCls;
                    if (pUnl) pUnl.className = doneCls;
                    if (pTrf) pTrf.className = doneCls;
                } else {
                    if (badge) { badge.innerText = 'WAITING'; badge.className = 'text-[11px] font-mono px-1.5 py-0.5 rounded bg-[#EFE9DE] text-slate-400'; }
                    if (pArr) pArr.className = baseCls;
                    if (pUnl) pUnl.className = baseCls;
                    if (pTrf) pTrf.className = baseCls;
                }
            },

            renderInboundGuidedUI() {
                const item = this.activeInboundContainer;
                const setTxt = (id, val) => { const el = document.getElementById(id); if (el) el.innerText = val; };

                if (!item) {
                    setTxt('inb-card-container-no', 'BELUM ADA DATA');
                    setTxt('inb-card-status-badge', 'IDLE');
                    if (this.outboundState && this.outboundState.mode === 'OUTBOUND' && this.outboundData && this.outboundData.container_no) {
                        setTxt('hdr-active-container-no', this.outboundData.container_no);
                        setTxt('hdr-sim-breadcrumb', `Outbound • Tahap ${Math.max(0, Number(this.outboundData.current_stage || 0))}/5`);
                        return;
                    }
                    setTxt('hdr-active-container-no', 'BELUM DIPILIH');
                    setTxt('hdr-sim-breadcrumb', 'TAHAP 0: REGISTRASI KONTAINER');
                    return;
                }

                const stg = Number(item.current_stage || 0);
                const rfid = (item.rfid_status || 'PENDING').toUpperCase();
                const ceisa = (item.ceisa_status || 'WAITING').toUpperCase();
                const eseal = (item.eseal_status || 'LOCKED').toUpperCase();
                const slot = item.yard_slot || '-';
                const declKg = Number(item.declared_weight_kg || 0);
                const actKg = Number(item.actual_weight_kg || declKg);

                setTxt('hdr-active-container-no', item.container_no);
                const stageNames = [
                    'TAHAP 0: REGISTRASI SELESAI — SIAP BONGKAR',
                    'TAHAP 1: VESSEL UNLOADING (TRANSFERRED TO TRUCK)',
                    'TAHAP 2: GATE-IN SCANNER & VERIFIKASI MANIFES',
                    'TAHAP 3: YARD STORAGE & STACKING (' + slot + ')',
                    'TAHAP 4: CUSTOMS CLEARANCE & E-SEAL RELEASE',
                    'TAHAP 5: COMPLETED — GATE-OUT TO CUSTOMER' ];
                setTxt('hdr-sim-breadcrumb', stageNames[Math.min(5, Math.max(0, stg))]);

                // Active Container Card
                setTxt('inb-card-container-no', item.container_no);
                setTxt('inb-card-vessel', `${item.vessel_name || 'MV Meratus Singapore'} (${item.voyage_no || 'VOY-2026'})`);
                setTxt('inb-card-importer', item.importer || '-');
                setTxt('inb-card-commodity', `${item.commodity || '-'} (HS: ${item.hs_code || '-'})`);
                setTxt('inb-card-weight', `${declKg.toLocaleString('id-ID')} / ${actKg.toLocaleString('id-ID')} KG`);
                setTxt('inb-card-slot', `${slot} (${item.tms_truck || '-'})`);

                const elCardRfid = document.getElementById('inb-card-rfid');
                if (elCardRfid) {
                    elCardRfid.innerText = rfid;
                    elCardRfid.className = 'font-mono font-semibold truncate block ' + (
                        rfid === 'MATCHED' ? 'text-[#1F6B48]' : (rfid === 'MISMATCH' ? 'text-rose-400 ' : 'text-slate-200')
                    );
                }
                const elCardCeisa = document.getElementById('inb-card-ceisa');
                if (elCardCeisa) {
                    elCardCeisa.innerText = ceisa;
                    elCardCeisa.className = 'font-mono font-semibold truncate block ' + (
                        ceisa === 'SPPB_HIJAU' || ceisa === 'COMPLETED' ? 'text-[#1F6B48]' : (['JALUR_MERAH', 'HOLD', 'REJECTED', 'API_ERROR'].includes(ceisa) ? 'text-rose-400 ' : 'text-amber-300')
                    );
                }
                const elCardEseal = document.getElementById('inb-card-eseal');
                if (elCardEseal) {
                    elCardEseal.title = `${item.eseal_id || '-'} (${eseal})`;
                    elCardEseal.innerText = eseal;
                    elCardEseal.className = 'font-mono font-semibold truncate ' + (
                        eseal === 'UNLOCKED' ? 'text-[#1F6B48]' : (eseal === 'TAMPERED' ? 'text-rose-400 ' : 'text-[#1B4D63]')
                    );
                }

                const elStatusBadge = document.getElementById('inb-card-status-badge');
                if (elStatusBadge) {
                    if (stg >= 5) {
                        elStatusBadge.innerText = 'COMPLETED';
                        elStatusBadge.className = 'px-1.5 py-0.5 rounded text-[11px] font-mono font-bold bg-[#EBF5EE] text-[#1F6B48] border border-[#BBDCC6]';
                    } else if (this.hasActiveInboundBlockingException()) {
                        elStatusBadge.innerText = 'BLOCKED / HOLD';
                        elStatusBadge.className = 'px-1.5 py-0.5 rounded text-[11px] font-mono font-bold bg-[#FBECEB] text-[#A32A29] border border-[#E8BCB9]';
                    } else if (stg === 0) {
                        elStatusBadge.innerText = 'REGISTERED';
                        elStatusBadge.className = 'px-1.5 py-0.5 rounded text-[11px] font-mono font-bold bg-[#E6F0F4] text-[#1B4D63] border border-[#B4CED9]';
                    } else {
                        elStatusBadge.innerText = `STAGE ${stg}/5`;
                        elStatusBadge.className = 'px-1.5 py-0.5 rounded text-[11px] font-mono font-bold bg-[#E6F0F4] text-[#1B4D63] border border-[#B4CED9]';
                    }
                }

                // 6-Stage Progress Timeline (0 to 5)
                for (let k = 0; k <= 5; k++) {
                    const box = document.getElementById('tl-stage-' + k);
                    const bdg = document.getElementById('tl-badge-' + k);
                    if (!box || !bdg) continue;

                    let st = 'WAITING';
                    if (k === 0) {
                        st = 'COMPLETED';
                    } else if (stg > k || (stg === 5 && k === 5)) {
                        st = 'COMPLETED';
                    } else if (stg === k) {
                        if (k === 2 && rfid === 'MISMATCH' && !this.inboundScannerHoldAuthorized) {
                            st = 'BLOCKED';
                        } else if (k === 4 && (['JALUR_MERAH', 'HOLD', 'REJECTED', 'API_ERROR'].includes(ceisa) || eseal === 'TAMPERED')) {
                            st = 'BLOCKED';
                        } else if (k === 4 && ceisa === 'SPPB_HIJAU' && eseal === 'UNLOCKED') {
                            st = 'COMPLETED';
                        } else {
                            st = 'ACTIVE';
                        }
                    } else if (k === stg + 1 && this.inboundAnimatingStage === k) {
                        st = 'ACTIVE';
                    }

                    if (st === 'COMPLETED') {
                        box.className = 'flex items-center justify-between px-2 py-1 rounded-lg bg-emerald-950/50 border border-emerald-500/50 text-[11px] font-bold text-emerald-300 transition-all';
                        bdg.className = 'px-1 py-0.2 rounded text-[11px] font-mono bg-emerald-500/20 text-emerald-300';
                        bdg.innerText = 'COMPLETED';
                    } else if (st === 'BLOCKED') {
                        box.className = 'flex items-center justify-between px-2 py-1 rounded-lg bg-rose-950/70 border border-rose-500 text-[11px] font-bold text-rose-300 transition-all';
                        bdg.className = 'px-1 py-0.2 rounded text-[11px] font-mono bg-rose-500/30 text-rose-200 ';
                        bdg.innerText = 'BLOCKED';
                    } else if (st === 'ACTIVE') {
                        box.className = 'flex items-center justify-between px-2 py-1 rounded-lg bg-blue-950/80 border border-blue-400 text-[11px] font-bold text-blue-200 shadow transition-all';
                        bdg.className = 'px-1 py-0.2 rounded text-[11px] font-mono bg-blue-500/30 text-blue-200';
                        bdg.innerText = 'ACTIVE';
                    } else {
                        box.className = 'flex items-center justify-between px-2 py-1 rounded-lg bg-[#FBF9F5] border border-[#DDD5C5] text-[#1F1D1A] text-[11px] font-bold text-slate-500 transition-all';
                        bdg.className = 'px-1 py-0.2 rounded text-[11px] font-mono bg-[#EFE9DE] text-slate-500';
                        bdg.innerText = 'WAITING';
                    }
                }

                // Stage 1 Sub-status sync if already past Stage 1 or back at Stage 0
                if (stg >= 1 && this.inboundAnimatingStage !== 1) {
                    this.updateStage1SubStatus('TRANSFERRED_TO_TRUCK');
                } else if (stg === 0 && this.inboundAnimatingStage !== 1) {
                    this.updateStage1SubStatus('READY');
                }

                // Stage 2 Scanner Badge
                const s2Bdg = document.getElementById('inb-s2-status-badge');
                if (s2Bdg) {
                    if (rfid === 'MATCHED') {
                        s2Bdg.innerText = 'MATCHED';
                        s2Bdg.className = 'text-[11px] font-mono px-1.5 py-0.5 rounded bg-[#EBF5EE] text-[#1F6B48] border border-[#BBDCC6] font-bold';
                    } else if (rfid === 'MISMATCH') {
                        s2Bdg.innerText = 'MISMATCH ';
                        s2Bdg.className = 'text-[11px] font-mono px-1.5 py-0.5 rounded bg-[#FBECEB] text-[#A32A29] border border-[#E8BCB9]font-bold ';
                    } else {
                        s2Bdg.innerText = 'WAITING';
                        s2Bdg.className = 'text-[11px] font-mono px-1.5 py-0.5 rounded bg-[#EFE9DE] text-slate-400';
                    }
                }

                // Stage 3 Yard Slot Badge
                setTxt('inb-s3-assigned-slot', `SLOT: ${slot}`);

                // Stage 4A Customs Decision Badge
                const cBdg = document.getElementById('inb-customs-decision-badge');
                const recBar = document.getElementById('inb-customs-recovery-bar');
                if (cBdg) {
                    cBdg.innerText = ceisa;
                    if (ceisa === 'SPPB_HIJAU') {
                        cBdg.className = 'font-mono font-bold text-[#1F6B48]';
                        if (recBar) recBar.classList.add('hidden');
                    } else if (['JALUR_MERAH', 'HOLD', 'REJECTED', 'API_ERROR'].includes(ceisa)) {
                        cBdg.className = 'font-mono font-bold text-rose-400';
                        if (recBar) recBar.classList.remove('hidden');
                    } else {
                        cBdg.className = 'font-mono font-bold text-slate-400';
                        if (recBar) recBar.classList.add('hidden');
                    }
                }

                // Stage 4B E-Seal Status Badge
                const eBdg = document.getElementById('inb-eseal-status-badge');
                if (eBdg) {
                    if (eseal === 'UNLOCKED') {
                        eBdg.innerText = 'UNLOCKED';
                        eBdg.className = 'px-1.5 py-0.5 rounded text-[11px] font-mono font-semibold bg-emerald-500/15 text-emerald-300 border border-emerald-500/35';
                    } else if (eseal === 'TAMPERED') {
                        eBdg.innerText = 'TAMPERED';
                        eBdg.className = 'px-1.5 py-0.5 rounded text-[11px] font-mono font-semibold bg-rose-500/20 text-rose-300 border border-rose-500/45 ';
                    } else {
                        eBdg.innerText = 'LOCKED';
                        eBdg.className = 'px-1.5 py-0.5 rounded text-[11px] font-mono font-semibold bg-[#FBF9F5]/[0.06] text-[#1B4D63] border border-white/[0.08]';
                    }
                }

                const btnRestoreTamper = document.getElementById('btn-restore-tamper');
                if (btnRestoreTamper) {
                    btnRestoreTamper.classList.toggle('hidden', eseal !== 'TAMPERED' && !this.state.isTampered);
                }

                // Requirements Checklist (6 items)
                const setReq = (id, ok, text, warn = false) => {
                    const el = document.getElementById(id);
                    if (!el) return;
                    el.innerText = text;
                    el.className = ok ? 'text-[#1F6B48] font-bold' : (warn ? 'text-rose-400 font-bold' : 'text-slate-500');
                };
                const r0 = true;
                const r1 = stg >= 1;
                const r2 = rfid === 'MATCHED';
                const r3 = stg >= 3 && slot !== '-';
                const r4a = ceisa === 'SPPB_HIJAU';
                const r4b = eseal === 'UNLOCKED';

                setReq('req-chk-0', r0, 'OK');
                setReq('req-chk-1', r1, r1 ? 'OK' : 'WAITING');
                setReq('req-chk-2', r2, r2 ? 'MATCHED' : (rfid === 'MISMATCH' ? ' MISMATCH' : 'PENDING'), rfid === 'MISMATCH');
                setReq('req-chk-3', r3, r3 ? `${slot}` : 'WAITING');
                setReq('req-chk-4a', r4a, r4a ? 'SPPB_HIJAU' : ceisa, ['JALUR_MERAH', 'HOLD', 'REJECTED', 'API_ERROR'].includes(ceisa));
                setReq('req-chk-4b', r4b, r4b ? 'UNLOCKED' : (eseal === 'TAMPERED' ? ' TAMPERED' : 'LOCKED '), eseal === 'TAMPERED');

                const passedCount = [r0, r1, r2, r3, r4a, r4b].filter(Boolean).length;
                setTxt('inb-req-summary-badge', `${passedCount}/6 OK`);

                // Contextual Action Buttons Enable / Disable
                const setBtnState = (id, enabled, highlightCls = '') => {
                    const btn = document.getElementById(id);
                    if (!btn) return;
                    btn.classList.remove('ring-2', 'ring-blue-400', 'ring-[#B4CED9]', 'ring-[#B4CED9]', 'ring-emerald-400');
                    if (enabled && this.inboundAnimatingStage === 0) {
                        btn.classList.remove('state-disabled');
                        if (highlightCls) {
                            highlightCls.split(' ').forEach(c => { if (c) btn.classList.add(c); });
                        }
                    } else {
                        btn.classList.add('state-disabled');
                    }
                };

                const canStage1 = (stg === 0);
                const canStage2 = (stg === 1 || (stg === 2 && rfid !== 'MATCHED'));
                const canStage3 = (stg === 2 && (rfid === 'MATCHED' || this.inboundScannerHoldAuthorized));
                const canStage4A = (stg === 3 || (stg === 4 && (ceisa !== 'SPPB_HIJAU' || eseal !== 'UNLOCKED')));
                const canStage4B = (stg === 4 && ceisa === 'SPPB_HIJAU' && rfid === 'MATCHED' && eseal !== 'UNLOCKED' && eseal !== 'TAMPERED' && !this.state.isTampered);
                const canStage5 = (stg === 4 && ceisa === 'SPPB_HIJAU' && rfid === 'MATCHED' && eseal === 'UNLOCKED' && !this.state.isTampered);

                setBtnState('btn-arrive', canStage1, 'ring-2 ring-blue-400');
                setBtnState('btn-inb-scanner', canStage2, 'ring-2 ring-[#B4CED9] ');
                setBtnState('btn-inb-yard', canStage3, 'ring-2 ring-[#B4CED9] ');
                setBtnState('btn-api', canStage4A, 'ring-2 ring-blue-400 ');
                setBtnState('btn-release-eseal', canStage4B, 'ring-2 ring-emerald-400 ');
                setBtnState('btn-tms', canStage5, 'ring-2 ring-emerald-400 ');

                const btnSabotage = document.getElementById('btn-sabotage');
                if (btnSabotage) {
                    if (stg >= 1 && stg < 5 && eseal !== 'TAMPERED') {
                        btnSabotage.classList.remove('state-disabled');
                    } else {
                        btnSabotage.classList.add('state-disabled');
                    }
                }

                // Auto-focus the active stage card (Progressive Disclosure)
                let focusStg = 1;
                if (this.inboundAnimatingStage > 0) {
                    focusStg = this.inboundAnimatingStage;
                } else if (stg === 0) {
                    focusStg = 1;
                } else if (stg === 1) {
                    focusStg = 2;
                } else if (stg === 2) {
                    focusStg = (rfid === 'MISMATCH' && !this.inboundScannerHoldAuthorized) ? 2 : 3;
                } else if (stg === 3) {
                    focusStg = 4;
                } else if (stg === 4) {
                    focusStg = (ceisa === 'SPPB_HIJAU' && eseal === 'UNLOCKED' && !this.state.isTampered) ? 5 : 4;
                } else if (stg >= 5) {
                    focusStg = 5;
                }

                if (typeof window.switchFocusedInboundStage === 'function') {
                    window.switchFocusedInboundStage(focusStg);
                }

                // Update 5-Stage Vertical Stepper Rows (#step-0 to #step-4, mirroring Outbound)
                const stepMeta = [
                    { label: '1. Kapal Sandar & Bongkar (STS 01)', icon: 'fa-ship' },
                    { label: '2. Portal Scanner Gate-In (BC 2.3)', icon: 'fa-satellite-dish' },
                    { label: '3. Penampungan Yard (Blok A / B)', icon: 'fa-cubes-stacked' },
                    { label: '4. Pabean CEISA & Lepas E-Seal', icon: 'fa-shield-halved' },
                    { label: '5. Gate-Out ke Customer', icon: 'fa-truck-fast' }
                ];
                for (let idx = 0; idx < 5; idx++) {
                    const stepNum = idx + 1;
                    const stepEl = document.getElementById('step-' + idx);
                    if (!stepEl) continue;

                    const isDone = (stg > stepNum) || (stg === 5 && stepNum === 5) || (stepNum === 1 && stg >= 1) || (stepNum === 2 && stg >= 2 && (rfid === 'MATCHED' || this.inboundScannerHoldAuthorized)) || (stepNum === 3 && stg >= 3) || (stepNum === 4 && stg >= 4 && ceisa === 'SPPB_HIJAU' && eseal === 'UNLOCKED');
                    const isBlocked = (stepNum === 2 && stg >= 2 && rfid === 'MISMATCH' && !this.inboundScannerHoldAuthorized) || (stepNum === 4 && stg >= 4 && (['JALUR_MERAH', 'HOLD', 'REJECTED', 'API_ERROR'].includes(ceisa) || eseal === 'TAMPERED'));
                    const isFocused = (focusStg === stepNum);
                    const meta = stepMeta[idx];

                    const base = 'cursor-pointer text-[11px] font-medium py-1.5 px-2.5 rounded border flex items-center justify-between transition ';
                    if (isBlocked) {
                        stepEl.className = base + 'bg-[#FBECEB] border-[#E8BCB9] text-[#A32A29] font-semibold';
                        stepEl.innerHTML = `<span class="truncate">${meta.label}</span><span class="font-mono text-[11px] text-[#DC2626] font-semibold shrink-0">BLOKIR</span>`;
                    } else if (isDone) {
                        stepEl.className = base + 'bg-[#EBF5EE] border-[#BBDCC6] text-[#1F6B48] font-semibold';
                        stepEl.innerHTML = `<span class="truncate">${meta.label}</span><span class="font-mono text-[11px] text-[#1F6B48] font-semibold shrink-0">OK</span>`;
                    } else if (isFocused) {
                        stepEl.className = base + 'bg-[#E6F0F4] border-[#1B4D63] text-[#1B4D63] font-semibold';
                        stepEl.innerHTML = `<span class="truncate">${meta.label}</span><span class="font-mono text-[11px] text-[#1B4D63] font-semibold shrink-0">AKTIF</span>`;
                    } else {
                        stepEl.className = base + 'bg-[#FBF9F5] border-[#DDD5C5] text-[#544D44] hover:border-[#1B4D63] hover:text-[#1F1D1A]';
                        stepEl.innerHTML = `<span class="truncate">${meta.label}</span><span class="font-mono text-[11px] text-[#94A3B8] shrink-0">T${stepNum}</span>`;
                    }
                }
            },

            renderInboundYardVisualGrid() {
                const gridA = document.getElementById('inb-yard-grid-a');
                const gridB = document.getElementById('inb-yard-grid-b');
                if (!gridA || !gridB) return;

                const db = window.INITIAL_DB_DATA || {};
                const slots = db.yardSlots || [];
                const activeCNo = this.activeInboundContainer ? this.activeInboundContainer.container_no : '';

                const renderBlock = (blockCode, containerEl) => {
                    const codes = [`${blockCode}-01`, `${blockCode}-02`, `${blockCode}-03`, `${blockCode}-04`];
                    containerEl.innerHTML = codes.map(code => {
                        const rec = slots.find(s => s.slot_code === code) || { slot_code: code, status: 'EMPTY', container_no: null };
                        const st = (rec.status || 'EMPTY').toUpperCase();
                        const occBy = rec.container_no || '';
                        const isMine = occBy && occBy === activeCNo;
                        const isSelected = this.selectedInboundYardSlot === code;

                        let cls = 'py-1 px-1 rounded border text-[11px] font-mono font-bold transition flex flex-col items-center justify-center ';
                        let labelSub = 'EMPTY';
                        if (isMine) {
                            cls += 'bg-blue-600 text-white border-blue-300 ring-1 ring-blue-300';
                            labelSub = 'AKTIF';
                        } else if (st === 'EMPTY') {
                            if (isSelected) {
                                cls += 'bg-[#1B4D63] text-white border-[#B4CED9] ring-1 ring-[#B4CED9]';
                                labelSub = 'PILIH';
                            } else if (blockCode === 'B') {
                                cls += 'bg-amber-950/50 hover:bg-amber-900/70 text-amber-300 border-amber-700/60';
                                labelSub = 'HOLD-FREE';
                            } else {
                                cls += 'bg-emerald-950/60 hover:bg-emerald-900/80 text-emerald-300 border-emerald-700/60';
                                labelSub = 'EMPTY';
                            }
                        } else {
                            cls += 'bg-rose-950/70 text-rose-300 border-rose-700/60 opacity-80 cursor-not-allowed';
                            labelSub = occBy ? occBy.slice(0, 7) : st;
                        }
                        return `<button type="button" onclick="app.selectInboundManualYardSlot('${code}')" class="${cls}" title="Slot ${code} — Status: ${st}${occBy ? ' (' + occBy + ')' : ''}"> <span>${code}</span> <span class="text-[6.5px] opacity-90 truncate max-w-full">${labelSub}</span> </button>`;
                    }).join('');
                };

                renderBlock('A', gridA);
                renderBlock('B', gridB);
            },

            setInboundYardSlotMode(mode) {
                this.inboundSlotMode = (mode === 'MANUAL') ? 'MANUAL' : 'AUTO';
                const bAuto = document.getElementById('btn-slot-mode-auto');
                const bMan = document.getElementById('btn-slot-mode-manual');
                if (this.inboundSlotMode === 'MANUAL') {
                    if (bMan) bMan.className = 'py-1 rounded bg-[#1B4D63] text-white font-bold transition';
                    if (bAuto) bAuto.className = 'py-1 rounded bg-[#EFE9DE] text-slate-400 hover:text-white font-bold transition';
                    this.log(' Mode Penempatan Yard: MANUAL SLOT SELECTION. Klik salah satu slot kosong pada Grid Yard Blok A/B.', 'info');
                } else {
                    if (bAuto) bAuto.className = 'py-1 rounded bg-[#1B4D63] text-white font-bold transition';
                    if (bMan) bMan.className = 'py-1 rounded bg-[#EFE9DE] text-slate-400 hover:text-white font-bold transition';
                    this.selectedInboundYardSlot = null;
                    this.log(' Mode Penempatan Yard: AUTOMATIC SLOT ASSIGNMENT (WMS memilih otomatis slot kosong terbaik).', 'info');
                }
                this.renderInboundYardVisualGrid();
            },

            selectInboundManualYardSlot(slotCode) {
                const db = window.INITIAL_DB_DATA || {};
                const slots = db.yardSlots || [];
                const rec = slots.find(s => s.slot_code === slotCode);
                const activeCNo = this.activeInboundContainer ? this.activeInboundContainer.container_no : '';
                if (rec && rec.status !== 'EMPTY' && rec.container_no !== activeCNo) {
                    this.log(` Slot Yard [${slotCode}] sudah terisi oleh kontainer ${rec.container_no}! Pilih slot lain yang berstatus EMPTY.`, 'warn');
                    this.updateSopGuide('SLOT YARD TERISI', ` Slot <b>${slotCode}</b> sedang digunakan oleh <b>${rec.container_no}</b>. Pilih slot yang berstatus <b>EMPTY</b>.`, 'warn');
                    return;
                }
                this.setInboundYardSlotMode('MANUAL');
                this.selectedInboundYardSlot = slotCode;
                this.renderInboundYardVisualGrid();
                const badge = document.getElementById('inb-s3-assigned-slot');
                if (badge) badge.innerText = `PILIH: ${slotCode}`;
                this.log(` Slot Yard [${slotCode}] dipilih untuk penempatan kontainer ${activeCNo}.`, 'info');
            },

            renderInboundActivityLog() {
                const tbody = document.getElementById('inb-activity-log-tbody');
                if (!tbody) return;
                const db = window.INITIAL_DB_DATA || {};
                const logs = (db.auditTrail && db.auditTrail.length ? db.auditTrail : this.auditTrail) || [];
                const isOutbound = this.outboundState && this.outboundState.mode === 'OUTBOUND';
                const activeCNo = isOutbound
                    ? (this.outboundData ? this.outboundData.container_no : '')
                    : (this.activeInboundContainer ? this.activeInboundContainer.container_no : '');

                const filtered = logs.filter(row => {
                    const c = row.container_no || row.container || '';
                    const act = String(row.action || '').toUpperCase();
                    if (activeCNo && c === activeCNo) return true;
                    if (isOutbound) {
                        return act.includes('OUTBOUND') || act.includes('NPE') || act.includes('EXPORT') || act.includes('ESEAL');
                    }
                    return act.includes('INBOUND') || act.includes('CUSTOMS') || act.includes('ESEAL') || act.includes('STAGE');
                }).slice(0, 25);

                if (!filtered.length) {
                    tbody.innerHTML = `<tr><td colspan="4" class="py-3 text-center text-slate-500">Belum ada log aktivitas untuk kontainer ini.</td></tr>`;
                    return;
                }

                tbody.innerHTML = filtered.map(row => {
                    const rawTime = String(row.event_time || row.time || '-');
                    const shortTime = rawTime.includes(' ') ? rawTime.split(' ').pop().slice(0, 8) : rawTime.slice(0, 8);
                    const action = row.action || 'ACTIVITY';
                    const actor = row.actor || 'SYSTEM';
                    const sev = (row.severity || 'INFO').toUpperCase();
                    const detail = row.detail || '';

                    let stageLbl = 'OPS';
                    if (action.includes('STAGE0')) stageLbl = 'S0-REG';
                    else if (action.includes('STAGE1')) stageLbl = 'S1-SHIP';
                    else if (action.includes('STAGE2')) stageLbl = 'S2-SCAN';
                    else if (action.includes('STAGE3')) stageLbl = 'S3-YARD';
                    else if (action.includes('STAGE4') || action.includes('CUSTOMS')) stageLbl = 'S4-BC';
                    else if (action.includes('ESEAL')) stageLbl = 'S4B-SEAL';
                    else if (action.includes('STAGE5')) stageLbl = 'S5-OUT';

                    const sevCls = (sev === 'HIGH' || sev === 'CRITICAL')
                        ? 'text-rose-400 font-bold' : (sev === 'WARN' ? 'text-amber-400 font-bold' : 'text-[#1F6B48] font-bold');

                    return `<tr class="hover:bg-[#EFE9DE]"> <td class="py-1 pr-1 text-slate-400 whitespace-nowrap">${shortTime}</td> <td class="py-1 px-1 text-blue-400 font-bold whitespace-nowrap">${stageLbl}</td> <td class="py-1 px-1 text-slate-200 truncate max-w-[125px]" title="${detail.replace(/"/g, '&quot;')}">${action}<div class="text-[11px] text-slate-500 truncate">${actor}</div></td> <td class="py-1 pl-1 text-right whitespace-nowrap ${sevCls}">${sev}</td> </tr>`;
                }).join('');
            },

            // =========================================================================
            // TAHAP 1 — VESSEL ARRIVAL & CONTAINER UNLOADING
            // =========================================================================
            triggerArrival(isReplay = false) {
                if (this.inboundAnimatingStage === 1 && !isReplay) return;

                if (typeof this.cacheUI === 'function') this.cacheUI();
                const dbInbounds = (window.INITIAL_DB_DATA && window.INITIAL_DB_DATA.inboundManifest) ? window.INITIAL_DB_DATA.inboundManifest : [];
                if (!this.activeInboundContainer && dbInbounds.length > 0) {
                    this.nextTruck();
                }
                if (!this.activeInboundContainer || dbInbounds.length === 0) {
                    this.switchPage('input');
                    if (typeof switchInputSimTab === 'function') switchInputSimTab('INBOUND');
                    if (typeof showInputToast === 'function') {
                        showInputToast(' Belum ada data kontainer Inbound di database! Silakan isi data kontainer di bawah ini lalu klik Simpan & Mulai Simulasi 3D.', 'warn');
                    }
                    return;
                }
                const item = this.activeInboundContainer;
                const cNo = item.container_no;
                const vessel = item.vessel_name || 'MV Meratus Singapore';
                const imp = item.importer || 'PT Kalbe Farma Tbk';
                const eseal = item.eseal_id || this.data.sscc || 'ESL-IN-0101';

                this.state.isArrived = true;
                this.state.arrivedAt = Date.now();
                this.inboundAnimatingStage = 1;
                this.cycle++;
                const c = this.cycle;
                const s3d = this.getSim3D();

                if (s3d) {
                    s3d.setCameraPreset('SHIP', true);
                }

                this.timestamps = this.timestamps || {};
                this.timestamps.t1Discharge = new Date().toLocaleTimeString('id-ID');
                this.inboundPhaseMs = this.inboundPhaseMs || {};
                this.inboundPhaseMs.t1Start = Date.now();
                this.dwellingStart = Date.now();
                if (this.dwellingInterval) clearInterval(this.dwellingInterval);
                this.dwellingInterval = setInterval(() => {
                    if (!this.dwellingStart) return;
                    const elapsedMs = Date.now() - this.dwellingStart;
                    const sec = Math.floor(elapsedMs / 1000) % 60;
                    const min = Math.floor(elapsedMs / 60000) % 60;
                    const hrs = Math.floor(elapsedMs / 3600000);
                    const str = String(hrs).padStart(2,'0') + ':' + String(min).padStart(2,'0') + ':' + String(sec).padStart(2,'0');
                    const el = document.getElementById('cctv-dwelling');
                    if (el) el.innerText = str;
                }, 500);

                this.setStep(0);
                this.updateStage1SubStatus('VESSEL_ARRIVED');
                this.data.stats.trucks++;
                if (this.ui.kTrucks) this.ui.kTrucks.innerText = this.data.stats.trucks;
                this.renderInboundGuidedUI();
                this.hideStageDirectorOverlay();
                this.setDirectorAnimStatus(` Tahap 1: Kapal ${vessel} bersandar di Berth 1 & STS Crane 01 membongkar ${cNo}...`);

                // Persist Stage 1 to MySQL Database
                fetch('api.php?action=advance_inbound_stage', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ container_no: cNo, stage: 1 })
                }).then(r => r.json()).then(res => {
                    if (res.success && res.data) this.onDatabaseUpdated(res.data);
                }).catch(() => {});

                this.setLockView('amber', 'LOCKED  (DARI PELABUHAN ASAL)', `Kontainer ${cNo} masih terkunci E-Seal [${eseal}]. Menunggu proses pembongkaran kapal.`);
                this.updateSopGuide('TAHAP 1: VESSEL ARRIVAL & UNLOADING', ` Kapal <b>${vessel}</b> tiba dan sandar di Dermaga Berth 1. STS Crane 01 bersiap membongkar kontainer <b>${cNo}</b> (${imp})...`, 'info');
                this.log(` TAHAP 1 (VESSEL ARRIVED): Kapal ${vessel} membawa kontainer [${cNo}] (${imp}) bersandar di Dermaga Berth 1.`, 'system');

                const onStage1Done = () => {
                    if (c !== this.cycle) return;
                    this.inboundAnimatingStage = 0;
                    this.setDirectorAnimStatus(null);
                    this.updateStage1SubStatus('TRANSFERRED_TO_TRUCK');
                    this.renderInboundGuidedUI();
                    this.showStageDirectorOverlay('INBOUND', 1);
                    this.log(` TAHAP 1 SELESAI (TRANSFERRED TO TRUCK): STS Crane 01 telah menempatkan kontainer ${cNo} di atas truk internal. Truk siap bergerak menuju Gate-In Scanner.`, 'res');

                    if (this.inboundSimMode === 'AUTO_DEMO') {
                        this.updateSopGuide('TAHAP 1 SELESAI (AUTO DEMO)', ` Kontainer <b>${cNo}</b> di atas truk internal. Melanjutkan otomatis ke <b>Tahap 2: Gate-In Scanner</b>...`, 'info');
                        setTimeout(() => {
                            if (c !== this.cycle) return;
                            this.runInboundStage2Scanner();
                        }, 900);
                    } else {
                        this.updateSopGuide('TAHAP 1 SELESAI: SIAP KE SCANNER GATE-IN', ` Kontainer <b>${cNo}</b> telah berada di atas truk internal (<b>TRANSFERRED TO TRUCK</b>). Klik tombol <b>"JALANKAN SCANNER (TAHAP 2)"</b> untuk memindai kontainer di Gate-In!`, 'warn');
                    }
                };

                if (s3d && typeof s3d.startShipBerthingAndDischarge === 'function') {
                    s3d.startShipBerthingAndDischarge(
                        () => {
                            if (c !== this.cycle) return;
                            this.updateStage1SubStatus('UNLOADING');
                            this.log(` UNLOADING: Kapal ${vessel} sandar sempurna. STS Crane 01 mengangkat kontainer ${cNo} (E-Seal ${eseal} [LOCKED])...`, 'action');
                            this.updateSopGuide('TAHAP 1: UNLOADING (STS CRANE 01)', ` STS Crane 01 memindahkan kontainer <b>${cNo}</b> dari dek kapal ke sasis truk internal...`, 'info');
                        },
                        onStage1Done,
                        (subState) => {
                            if (c !== this.cycle) return;
                            this.updateStage1SubStatus(subState);
                        }
                    );
                } else {
                    setTimeout(onStage1Done, 1200);
                }
            },

            // =========================================================================
            // TAHAP 2 — GATE-IN SCANNER & MANIFEST VERIFICATION
            // =========================================================================
            stage2GateInWeighbridge() {
                this.runInboundStage2Scanner();
            },

            runInboundStage2Scanner(isReplay = false, overrideScenario = null, opts = {}) {
                const item = this.activeInboundContainer;
                if (!item) return;
                const stg = Number(item.current_stage || 0);
                if (stg < 1 && !isReplay) {
                    this.updateSopGuide('URUTAN TAHAP DITOLAK', ' Jalankan <b>Tahap 1 (Mulai Bongkar Kapal)</b> terlebih dahulu sebelum menjalankan Gate-In Scanner!', 'warn');
                    return;
                }

                this.inboundAnimatingStage = 2;
                this.cycle++;
                const c = this.cycle;
                const cNo = item.container_no;
                const selScan = document.getElementById('sel-scanner-scenario');
                const scannerScenario = overrideScenario || (selScan ? selScan.value : 'AUTO');

                this.hideStageDirectorOverlay();
                this.setDirectorAnimStatus(` Tahap 2: Truk internal menuju Portal Scanner Gate-In untuk X-Ray & timbang ${cNo}...`);
                this.setStep(1);
                this.renderInboundGuidedUI();
                this.log(` TAHAP 2 (GATE-IN SCANNER): Truk internal (${this.data.plate}) membawa kontainer ${cNo} menuju Portal Scanner Gate-In (Skenario: ${scannerScenario})...`, 'action');
                if (this.ui.gateStatus) {
                    this.ui.gateStatus.innerText = "MENUJU PORTAL SCANNER";
                    this.ui.gateStatus.className = "text-[11px] font-extrabold text-blue-400 uppercase";
                }
                this.updateSopGuide('TAHAP 2: GATE-IN SCANNER & MANIFEST VERIFICATION', ` Truk internal bergerak melewati <b>Portal Scanner Gate-In</b> untuk memverifikasi nomor kontainer <b>${cNo}</b>, manifest BC, dan berat aktual...`, 'info');

                const s3d = this.getSim3D();
                if (s3d) {
                    s3d.setContainerLoaded(true, 'LOCKED');
                    if (s3d.yardPlacedContainerA) s3d.yardPlacedContainerA.visible = false;
                }
                const executeGateScanAtPortal = () => {
                    if (c !== this.cycle) return;
                    this.setDirectorAnimStatus(' Portal Scanner Gate-In: Memindai X-Ray & Timbangan Kontainer...');
                    if (s3d) {
                        s3d.setTruckPosition(-32.5, 0, 42.5, Math.PI);
                    }
                    this.timestamps = this.timestamps || {};
                    this.timestamps.t2GateIn = new Date().toLocaleTimeString('id-ID');

                    const declared = Number(item.declared_weight_kg) || this.data.declaredKg || 18100;
                    let actual = Number(item.actual_weight_kg) || declared;
                    if (scannerScenario === 'MATCHED' && Math.abs(actual - declared) / Math.max(1, declared) > 0.05) {
                        actual = declared;
                    } else if (scannerScenario === 'MISMATCH' && Math.abs(actual - declared) / Math.max(1, declared) <= 0.05) {
                        actual = Math.round(declared * 1.095);
                    }

                    const runApiAfterScanSweep = () => {
                        fetch('api.php?action=advance_inbound_stage', {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json' },
                            body: JSON.stringify({
                                container_no: cNo,
                                stage: 2,
                                scanner_scenario: scannerScenario,
                                actual_weight_kg: actual
                            })
                        })
                        .then(r => r.json())
                        .then(res => {
                            if (c !== this.cycle) return;
                            this.setDirectorAnimStatus(null);
                            if (s3d) s3d.setRfidLaser(false);
                            this.inboundAnimatingStage = 0;

                            if (res && res.data) {
                                this.onDatabaseUpdated(res.data);
                            }

                            const scanResult = (res && res.scanner_result) ? res.scanner_result : 'MATCHED';
                            const diffPct = (res && res.weight_diff_pct !== undefined) ? res.weight_diff_pct : 0;
                            const mismatchPanel = document.getElementById('inb-scanner-mismatch-panel');
                            const mismatchDetail = document.getElementById('inb-scanner-mismatch-detail');

                            if (scanResult === 'MISMATCH') {
                                this.state.weightMismatch = true;
                                this.inboundScannerHoldAuthorized = false;
                                if (s3d) {
                                    s3d.setGate01TrafficLight('RED');
                                    s3d.setBarrierGateOpen(false);
                                }
                                if (this.ui.weight) {
                                    this.ui.weight.innerText = 'MISMATCH MANIFES';
                                    this.ui.weight.className = 'font-mono font-bold text-rose-400';
                                }
                                if (this.ui.gateStatus) {
                                    this.ui.gateStatus.innerText = 'SCANNER MISMATCH — HOLD';
                                    this.ui.gateStatus.className = 'text-[11px] font-extrabold text-rose-400 uppercase ';
                                }
                                if (mismatchDetail) {
                                    mismatchDetail.innerHTML = ` <div>• Kontainer: <b class="text-white">${cNo}</b> | Dokumen: <b class="text-white">${item.bc_doc || '-'}</b></div> <div>• Berat Deklarasi: <b class="text-emerald-300">${declared.toLocaleString('id-ID')} KG</b> vs Aktual: <b class="text-rose-300">${actual.toLocaleString('id-ID')} KG</b> (Deviasi: <b>${diffPct}%</b>)</div> <div>• Alasan: <b class="text-amber-300">${res.mismatch_reason || 'Ketidaksesuaian data Scanner & Manifest'}</b></div> `;
                                }
                                if (mismatchPanel) mismatchPanel.classList.remove('hidden');

                                this.setStep(1, 'error');
                                this.renderInboundGuidedUI();
                                this.log(` GATE-IN SCANNER [MISMATCH]: Kontainer ${cNo} ditahan di Gate 01! ${res.mismatch_reason || 'Data tidak sesuai manifest'}. Tahap berikutnya DIBLOKIR.`, 'error');
                                this.updateSopGuide(
                                    'TAHAP 2 DIBLOKIR: SCANNER MISMATCH',
                                    ` <b>Ketidaksesuaian Data di Portal Scanner!</b> (${res.mismatch_reason || 'Mismatch'}). Pilih tindakan pada panel Exception: <b>Retry Scan</b>, <b>Verifikasi Data</b>, atau <b>Catat & Hold</b>.`,
                                    'error' );
                                this.showStageDirectorOverlay('INBOUND', 2);
                                // AUTO DEMO must stop on exception!
                                return;
                            }

                            // MATCHED
                            this.state.weightMismatch = false;
                            if (mismatchPanel) mismatchPanel.classList.add('hidden');
                            if (s3d) {
                                s3d.setGate01TrafficLight('GREEN');
                                s3d.setBarrierGateOpen(true);
                                s3d.setEsealLockState('LOCKED');
                            }
                            if (this.ui.weight) {
                                this.ui.weight.innerText = 'SESUAI MANIFES';
                                this.ui.weight.className = 'font-mono font-bold text-[#1F6B48]';
                            }
                            if (this.ui.gateStatus) {
                                this.ui.gateStatus.innerText = 'MATCHED — GATE OPEN';
                                this.ui.gateStatus.className = 'text-[11px] font-extrabold text-[#1F6B48] uppercase';
                            }

                            this.readTelemetry();
                            this.setStep(1);
                            this.renderInboundGuidedUI();
                            this.showStageDirectorOverlay('INBOUND', 2);
                            this.log(` TAHAP 2 LOLOS (SCANNER MATCHED): Kontainer ${cNo} sesuai manifest (${actual.toLocaleString('id-ID')} KG, Deviasi ${diffPct}%). Palang Gate 01 terbuka.`, 'res');

                            if (this.inboundSimMode === 'AUTO_DEMO') {
                                this.updateSopGuide('TAHAP 2 LOLOS (AUTO DEMO)', ` Scanner Gate-In <b>MATCHED</b>! Melanjutkan otomatis ke <b>Tahap 3: Penempatan di Yard</b>...`, 'info');
                                setTimeout(() => {
                                    if (c !== this.cycle) return;
                                    this.inboundStage3YardPenampungan();
                                }, 1100);
                            } else {
                                this.updateSopGuide('TAHAP 2 SELESAI: SIAP DITEMPATKAN DI YARD', ` Hasil Scanner Gate-In: <b>MATCHED</b>! Pilih slot Yard (Otomatis/Manual) lalu klik <b>"TEMPATKAN DI YARD (TAHAP 3)"</b>.`, 'warn');
                            }
                        })
                        .catch(err => {
                            this.setDirectorAnimStatus(null);
                            this.inboundAnimatingStage = 0;
                            console.error(err);
                        });
                    };

                    if (s3d && typeof s3d.playGateScannerAnimation === 'function') {
                        s3d.playGateScannerAnimation(scannerScenario, runApiAfterScanSweep);
                    } else {
                        setTimeout(runApiAfterScanSweep, 2200);
                    }
                };

                if (s3d) {
                    s3d.setGate01TrafficLight('RED');
                    s3d.setBarrierGateOpen(false);
                    if (opts && opts.inPlace) {
                        s3d.setTruckPosition(-32.5, 0, 42.5, Math.PI);
                        executeGateScanAtPortal();
                    } else {
                        // Paved ring road & approach road inside perimeter fence (Z=+52.5): stops at Z=42.5 cleanly before Gate In barrier!
                        const routeToGate = [
                            { x: -32.0, z: -36.0 },
                            { x: -69.5, z: -36.0 },
                            { x: -69.5, z: 49.0 },
                            { x: -32.5, z: 49.0 },
                            { x: -32.5, z: 42.5 }
                        ];
                        s3d.setTruckRoute(routeToGate, executeGateScanAtPortal);
                    }
                } else {
                    executeGateScanAtPortal();
                }
            },

            retryInboundScanner() {
                const selScan = document.getElementById('sel-scanner-scenario');
                if (selScan) selScan.value = 'MATCHED';
                const item = this.activeInboundContainer;
                if (item) {
                    item.actual_weight_kg = item.declared_weight_kg;
                }
                this.log(' RETRY SCAN: Memindai ulang kontainer di Portal Scanner Gate-In dengan kalibrasi ulang sensor...', 'action');
                this.runInboundStage2Scanner(true, 'MATCHED', { inPlace: true });
            },

            verifyAndOverrideScannerMismatch() {
                const item = this.activeInboundContainer;
                if (!item) return;
                const cNo = item.container_no;
                const declared = Number(item.declared_weight_kg) || 18100;
                const selScan = document.getElementById('sel-scanner-scenario');
                if (selScan) selScan.value = 'MATCHED';

                this.log(` VERIFIKASI DATA & OVERRIDE: Petugas Gate memverifikasi fisik dokumen BC [${item.bc_doc}] dan menyetujui rekonsiliasi berat kontainer ${cNo}.`, 'action');
                fetch('api.php?action=advance_inbound_stage', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        container_no: cNo,
                        stage: 2,
                        scanner_scenario: 'MATCHED',
                        actual_weight_kg: declared
                    })
                }).then(r => r.json()).then(res => {
                    if (res && res.data) this.onDatabaseUpdated(res.data);
                    const mismatchPanel = document.getElementById('inb-scanner-mismatch-panel');
                    if (mismatchPanel) mismatchPanel.classList.add('hidden');
                    const s3d = this.getSim3D();
                    if (s3d) {
                        s3d.setGate01TrafficLight('GREEN');
                        s3d.setBarrierGateOpen(true);
                    }
                    this.renderInboundGuidedUI();
                    this.updateSopGuide('VERIFIKASI SCANNER DISETUJUI', ` Data kontainer <b>${cNo}</b> telah diverifikasi menjadi <b>MATCHED</b>. Klik <b>"TEMPATKAN DI YARD (TAHAP 3)"</b> untuk melanjutkan.`, 'success');
                }).catch(() => {});
            },

            logScannerExceptionAndHold() {
                const item = this.activeInboundContainer;
                if (!item) return;
                this.inboundScannerHoldAuthorized = true;
                this.recordAudit('SCANNER_EXCEPTION_LOGGED_HOLD', 'GATE OFFICER', item.container_no, 'HIGH', 'Container mismatch logged and directed to Yard Block B (HOLD Zone)');
                const s3d = this.getSim3D();
                if (s3d) {
                    s3d.setGate01TrafficLight('GREEN');
                    s3d.setBarrierGateOpen(true);
                }
                this.renderInboundGuidedUI();
                if ((!this.outboundState || this.outboundState.mode !== 'OUTBOUND') && typeof this.showStageDirectorOverlay === 'function') {
                    this.showStageDirectorOverlay('INBOUND', Number((item && item.current_stage) || 0));
                }
                this.updateSopGuide('EXCEPTION DICATAT: ARAHKAN KE ZONA HOLD (BLOK B)', ` Exception kontainer <b>${item.container_no}</b> telah dicatat. Klik <b>"TEMPATKAN DI YARD (TAHAP 3)"</b> untuk menempatkan kontainer di <b>Blok B (Zona HOLD/Inspeksi)</b>.`, 'warn');
            },

            // =========================================================================
            // TAHAP 3 — YARD STORAGE & CONTAINER STACKING
            // =========================================================================
            inboundStage3YardPenampungan(isReplay = false) {
                const item = this.activeInboundContainer;
                if (!item) return;
                const stg = Number(item.current_stage || 0);
                const rfid = (item.rfid_status || 'PENDING').toUpperCase();

                if (stg < 2 && !isReplay) {
                    this.updateSopGuide('URUTAN TAHAP DITOLAK', ' Kontainer wajib melewati <b>Tahap 2 (Gate-In Scanner)</b> terlebih dahulu!', 'warn');
                    return;
                }
                if (rfid === 'MISMATCH' && !this.inboundScannerHoldAuthorized) {
                    this.updateSopGuide('TAHAP 3 DIBLOKIR: MISMATCH SCANNER', ' Kontainer berstatus <b>MISMATCH</b> tidak boleh masuk Yard reguler sebelum diverifikasi atau diarahkan ke Zona HOLD!', 'error');
                    return;
                }
                if (this.inboundSlotMode === 'MANUAL' && !this.selectedInboundYardSlot) {
                    this.updateSopGuide('PILIH SLOT YARD MANUAL', ' Mode <b>Pilih Slot Manual</b> aktif. Klik salah satu slot kosong pada <b>Grid Yard Blok A / B</b> terlebih dahulu!', 'warn');
                    return;
                }

                const cNo = item.container_no;
                const eseal = item.eseal_id || this.data.sscc || 'SSCC-IN-01';
                const preAssignedSlot = (item.yard_slot && item.yard_slot !== '-' && /^[ABC]\d+-[123]$/.test(String(item.yard_slot).toUpperCase()))
                    ? String(item.yard_slot).toUpperCase() : '';
                const effectiveMode = preAssignedSlot ? 'MANUAL' : this.inboundSlotMode;
                const effectiveReqSlot = preAssignedSlot || this.selectedInboundYardSlot || '';

                // Immediately hide any pre-assigned static yard mesh of cNo so RTG never clips/blinks into a duplicate!
                const s3dPre = this.getSim3D();
                if (s3dPre) {
                    s3dPre.inTransitContainerNo = String(cNo).toUpperCase();
                    if (window.INITIAL_DB_DATA && s3dPre.initialized && typeof s3dPre.syncYardFromDatabase === 'function') {
                        s3dPre.syncYardFromDatabase(window.INITIAL_DB_DATA.yardSlots || [], window.INITIAL_DB_DATA.containers || [], cNo);
                    }
                }

                // Pre-validate & assign Yard Slot via API first so occupied/invalid slot rules halt immediately before 3D stacking
                this.inboundAnimatingStage = 3;
                this.hideStageDirectorOverlay();
                this.setDirectorAnimStatus(`Tahap 3: Menunggu Gate-In terbuka (>=80%) & RTG menumpuk ${cNo} di Yard...`);
                this.renderInboundGuidedUI();

                fetch('api.php?action=advance_inbound_stage', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        container_no: cNo,
                        stage: 3,
                        slot_mode: effectiveMode,
                        requested_slot: effectiveReqSlot,
                        allow_hold_yard: this.inboundScannerHoldAuthorized
                    })
                })
                .then(r => r.json())
                .then(res => {
                    if (!res || !res.success) {
                        if (s3dPre) s3dPre.inTransitContainerNo = null;
                        this.inboundAnimatingStage = 0;
                        this.setDirectorAnimStatus(null);
                        const errMsg = (res && (res.message || res.error)) ? (res.message || res.error) : 'Gagal mengalokasikan slot Yard.';
                        this.log(`PENEMPATAN YARD DITOLAK: ${errMsg}`, 'error');
                        this.updateSopGuide('VALIDASI YARD GAGAL', `<b>${errMsg}</b>`, 'error');
                        this.renderInboundGuidedUI();
                        this.showStageDirectorOverlay('INBOUND', 2);
                        return;
                    }

                    const assignedSlot = res.assigned_slot || res.yard_slot || 'A1-1';
                    // Keep INITIAL_DB_DATA fresh BEFORE RTG drop so release-to-yard mesh swap happens on the exact same frame (ZERO BLINK!)
                    if (res.data) {
                        window.INITIAL_DB_DATA = res.data;
                    }
                    this.cycle++;
                    const c = this.cycle;
                    this.setStep(2);
                    const s3d = this.getSim3D();
                    if (s3d) {
                        s3d.inTransitContainerNo = String(cNo).toUpperCase();
                        if (res.data && s3d.initialized && typeof s3d.syncYardFromDatabase === 'function') {
                            s3d.syncYardFromDatabase(res.data.yardSlots || [], res.data.containers || [], cNo);
                        }
                    }
                    const kin = (s3d && typeof s3d.resolveYardSlotKinematics === 'function')
                        ? s3d.resolveYardSlotKinematics(assignedSlot, 'A1-1')
                        : { slotCode: assignedSlot, rtgCode: 'RTG-01', laneX: -50.6, bayZ: -14.0 };

                    this.log(` TAHAP 3 (YARD STACKING): Truk INTERNAL_YARD membawa [${cNo}] menuju Lot [${assignedSlot}] (${kin.rtgCode})...`, 'action');
                    this.updateSopGuide('TAHAP 3: YARD STORAGE & STACKING', ` Truk internal melaju ke jalur <b>${kin.rtgCode}</b>. Crane bergerak otomatis ke <b>${assignedSlot}</b> untuk menumpuk <b>${cNo}</b>...`, 'info');

                    if (s3d) {
                        s3d.inTransitContainerNo = String(cNo).toUpperCase();
                        if (typeof s3d.setActiveYardSlotCoords === 'function') s3d.setActiveYardSlotCoords(assignedSlot);
                    }
                    const finishYardStacking = () => {
                        if (c !== this.cycle) return;
                        this.log(`${kin.rtgCode} meluncur ke Bay Z=${kin.bayZ} & menumpuk kontainer ${cNo} presisi di Lot [${assignedSlot}]...`, 'action');

                        const afterRtgDone = () => {
                            if (c !== this.cycle) return;
                            this.inboundAnimatingStage = 0;
                            this.setDirectorAnimStatus(null);
                            if (s3d) {
                                s3d.inTransitContainerNo = null;
                                // 100% forward North exit to Pool Dermaga (zero U-turn!)
                                const offRoute = [
                                    { x: kin.laneX, z: kin.bayZ },
                                    { x: kin.laneX, z: -36.0 },
                                    { x: -54.0, z: -36.0 }
                                ];
                                s3d.setTruckRoute(offRoute, () => {
                                    s3d.setCameraFollow('ACTIVE_RTG', false);
                                });
                            }

                            if (res.data) {
                                this.onDatabaseUpdated(res.data);
                            }
                            this.inboundPhaseMs = this.inboundPhaseMs || {};
                            this.inboundPhaseMs.t3YardDone = Date.now();
                            this.setLockView('amber', `IN YARD [${assignedSlot}] — LOCKED `, `Kontainer ${cNo} tersimpan di lot ${assignedSlot} (${kin.rtgCode}). E-Seal ${eseal} tetap LOCKED menunggu verifikasi Bea Cukai.`);
                            this.log(` TAHAP 3 SELESAI: Kontainer ${cNo} resmi ditempatkan di Lot WMS [${assignedSlot}] via ${kin.rtgCode} (E-Seal: LOCKED ).`, 'res');
                            this.renderInboundGuidedUI();
                            this.showStageDirectorOverlay('INBOUND', 3);

                            if (this.inboundSimMode === 'AUTO_DEMO') {
                                this.updateSopGuide('TAHAP 3 SELESAI (AUTO DEMO)', ` Kontainer <b>${cNo}</b> di Lot <b>${assignedSlot}</b>. Melanjutkan otomatis ke <b>Tahap 4A: Verifikasi CEISA</b>...`, 'info');
                                setTimeout(() => {
                                    if (c !== this.cycle) return;
                                    this.triggerAPI();
                                }, 1200);
                            } else {
                                this.updateSopGuide('TAHAP 3 SELESAI: SIAP VERIFIKASI BEA CUKAI (4A)', ` Kontainer <b>${cNo}</b> telah tersimpan di Lot <b>${assignedSlot}</b>. Pilih skenario <b>CEISA Simulator</b> lalu klik <b>"KIRIM PERMINTAAN VERIFIKASI (4A)"</b>!`, 'warn');
                            }
                        };

                        if (s3d && typeof s3d.startYardRtgStack === 'function') {
                            s3d.startYardRtgStack({ mode: 'stack', slotCode: assignedSlot, containerNo: cNo }, afterRtgDone);
                        } else {
                            afterRtgDone();
                        }
                    };

                    if (s3d) {
                        s3d.setContainerLoaded(true, 'LOCKED');
                        if (s3d.yardPlacedContainerA) s3d.yardPlacedContainerA.visible = false;
                        const afterBarrierOpen = () => {
                            const yardRoute = (typeof s3d.buildGateInToYardLaneRoute === 'function')
                                ? s3d.buildGateInToYardLaneRoute(kin.laneX, kin.bayZ, 40.5)
                                : [{ x: -32.5, z: 40.5 }, { x: -32.5, z: 31.0 }, { x: kin.laneX, z: 31.0 }, { x: kin.laneX, z: kin.bayZ }];
                            s3d.setTruckRoute(yardRoute, finishYardStacking);
                        };
                        if (typeof s3d.waitForBarrierOpen === 'function') {
                            s3d.waitForBarrierOpen('IN', 0.8, afterBarrierOpen);
                        } else {
                            afterBarrierOpen();
                        }
                    } else {
                        finishYardStacking();
                    }
                })
                .catch(err => {
                    this.inboundAnimatingStage = 0;
                    this.setDirectorAnimStatus(null);
                    console.error(err);
                });
            },

            // Alias kompatibilitas
            stage4YardPlacement() {
                this.inboundStage3YardPenampungan();
            },

            readTelemetry() {
                const b = Math.round(this.state.battery);
                const dbm = -(68 + Math.floor(Math.random() * 12));
                if (this.ui.battery) this.ui.battery.innerText = b + '%';
                if (this.ui.signal) this.ui.signal.innerText = dbm + ' dBm';
                this.log(`Telemetri Wi-Fi 6: RSSI ${dbm} dBm, Battery ${b}%, Status Pengunci: LOCKED `, 'info');
            },

            weighTruck() {
                const d = this.data;
                const pct = (this.ui.chkWeight && this.ui.chkWeight.checked) ? 0.08 : 0.005;
                d.actualKg = Math.round(d.declaredKg * (1 + pct));
                const diff = (d.actualKg - d.declaredKg) / d.declaredKg * 100;
                const bad = Math.abs(diff) > 5;
                this.state.weightMismatch = bad;
                if (this.ui.weight) {
                    this.ui.weight.innerText = bad ? 'ANOMALI MANIFES' : 'SESUAI MANIFES';
                    this.ui.weight.className = 'font-mono font-bold ' + (bad ? 'text-amber-400' : 'text-[#1F6B48]');
                }
            },

            setLockView(color, title, desc) {
                const colors = {
                    rose: { glow: 'bg-rose-950/40', border: 'border-rose-500/50', iconBg: 'bg-rose-900/80', icon: 'fa-lock text-rose-400', title: 'text-rose-500', desc: 'text-rose-300' },
                    amber: { glow: 'bg-amber-950/40', border: 'border-amber-500/50', iconBg: 'bg-amber-900/80', icon: 'fa-lock text-amber-400', title: 'text-amber-500', desc: 'text-amber-300' },
                    emerald: { glow: 'bg-emerald-950/40', border: 'border-emerald-500/50', iconBg: 'bg-emerald-900/80', icon: 'fa-lock-open text-[#1F6B48]', title: 'text-emerald-500', desc: 'text-emerald-300' },
                    slate: { glow: 'bg-[#EFE9DE]', border: 'border-[#DDD5C5]', iconBg: 'bg-[#EFE9DE]', icon: 'fa-lock text-slate-500', title: 'text-slate-500', desc: 'text-slate-400' }
                };
                const c = colors[color] || colors.slate;
                if (this.ui.lockGlow) this.ui.lockGlow.className = `absolute inset-0 ${c.glow} transition-colors duration-500`;
                if (this.ui.lockPanel) this.ui.lockPanel.className = `bg-[#EFE9DE] p-3 rounded-xl border ${c.border} flex items-center gap-3 relative overflow-hidden transition-all duration-500`;
                if (this.ui.lockIconBg) this.ui.lockIconBg.className = `w-10 h-10 rounded-xl ${c.iconBg} flex items-center justify-center border border-[#C9BFA9] shadow-md relative z-10`;
                if (this.ui.lockIcon) this.ui.lockIcon.className = `fa-solid ${c.icon}`;
                if (this.ui.lockTitle) {
                    this.ui.lockTitle.className = `text-xs font-black ${c.title} tracking-wider uppercase`;
                    this.ui.lockTitle.innerText = title;
                }
                if (this.ui.lockDesc) {
                    this.ui.lockDesc.className = `text-[11px] ${c.desc} leading-tight`;
                    this.ui.lockDesc.innerText = desc;
                }
            },

            // =========================================================================
            // TAHAP 4A — CUSTOMS CLEARANCE VERIFICATION (CEISA SIMULATOR)
            // PENTING: SPPB_HIJAU TIDAK OTOMATIS MEMBUKA E-SEAL! E-Seal tetap LOCKED
            // hingga pengguna menjalankan Langkah 4B (Pelepasan E-Seal).
            // =========================================================================
            executeInboundStage4Smart() {
                const item = this.activeInboundContainer;
                if (!item) return;
                const ceisa = (item.ceisa_status || '').toUpperCase();
                const eseal = (item.eseal_status || 'LOCKED').toUpperCase();
                if (eseal === 'TAMPERED' || this.state.isTampered) {
                    this.restoreInboundTamper();
                    return;
                }
                if (Number(item.current_stage || 0) === 4 && ceisa === 'SPPB_HIJAU' && eseal !== 'UNLOCKED') {
                    this.confirmReleaseInboundEseal();
                    return;
                }
                this.triggerAPI();
            },

            triggerAPI(isReplay = false) {
                const item = this.activeInboundContainer;
                if (!item) return;
                const stg = Number(item.current_stage || 0);
                if (stg < 3 && !isReplay) {
                    this.updateSopGuide('URUTAN TAHAP DITOLAK', ' Kontainer harus sudah ditempatkan di <b>Yard (Tahap 3)</b> sebelum mengajukan verifikasi Bea Cukai!', 'warn');
                    return;
                }
                if (this.state.isProcessingAPI) return;
                if (item.eseal_status === 'TAMPERED' || this.state.isTampered) {
                    this.updateSopGuide('VERIFIKASI DIBLOKIR: E-SEAL TAMPERED', ' Segel E-Seal dalam kondisi <b>TAMPERED</b>! Pulihkan segel terlebih dahulu.', 'error');
                    return;
                }

                this.state.isProcessingAPI = true;
                this.inboundAnimatingStage = 4;
                this.hideStageDirectorOverlay();
                this.setDirectorAnimStatus(` Tahap 4A (Inspeksi Bea Cukai): Petugas Stickman membawa dokumen berkeliling memeriksa fisik & keutuhan E-Seal ${item.container_no}...`);
                this.renderInboundGuidedUI();

                if (this.ui.btnApiText) {
                    this.ui.btnApiText.innerHTML = 'Memverifikasi...';
                }

                const cNo = item.container_no;
                const reqPayload = {
                    simulator_mode: "CEISA_4.0_SIMULATOR",
                    request_id: "REQ-" + Math.floor(100000 + Math.random() * 900000),
                    endpoint: "POST /v2/plb/customs-clearance/verify",
                    container_no: cNo,
                    bc_document: item.bc_doc || this.data.doc,
                    importer: item.importer,
                    hs_code: item.hs_code,
                    yard_slot: item.yard_slot || 'A-01',
                    scanner_status: item.rfid_status || 'MATCHED',
                    eseal_id: item.eseal_id || this.data.sscc,
                    eseal_status: "LOCKED",
                    timestamp: new Date().toISOString()
                };

                const jsonBox = document.getElementById('inb-ceisa-json-wrap') || document.getElementById('inb-ceisa-json-box');
                const jsonPre = document.getElementById('inb-ceisa-json-pre');
                if (jsonBox && jsonPre) {
                    jsonBox.classList.remove('hidden');
                    jsonPre.innerText = '// REQUEST SENT:\n' + JSON.stringify(reqPayload, null, 2);
                }

                this.updateSopGuide('TAHAP 4A: VERIFIKASI BEA CUKAI (CEISA SIMULATOR)', ` Petugas Bea Cukai memeriksa fisik & dokumen <b>${item.bc_doc}</b> kontainer <b>${cNo}</b> di Yard sebelum keputusan CEISA...`, 'info');
                this.log(` TAHAP 4A (CEISA SIMULATOR): Mengirim request verifikasi kepabeanan untuk kontainer [${cNo}] di Slot [${item.yard_slot}]...`, 'req', reqPayload);
                this.setStep(3);

                const s3d = this.getSim3D();
                if (s3d && typeof s3d.playEsealInspectionAnimation === 'function') {
                    if (s3d.yardPlacedContainerA) s3d.yardPlacedContainerA.visible = true;
                    s3d.setEsealLockState(item.eseal_status === 'TAMPERED' ? 'TAMPER' : 'LOCKED');
                    // Chain CEISA API decision cleanly AFTER Stickman physical inspection finishes (no race!)
                    s3d.playEsealInspectionAnimation('YARD_A', () => {
                        if (typeof s3d.setCameraFollow === 'function') s3d.setCameraFollow('RTG1', false);
                        this.sendCeisa(reqPayload, 1);
                    }, { walkAroundContainer: true });
                } else {
                    if (s3d) s3d.setCameraPreset('YARD', false);
                    this.sendCeisa(reqPayload, 1);
                }
            },

            sendCeisa(req, attempt) {
                const cy = this.cycle;
                const item = this.activeInboundContainer;
                if (!item) return;
                const cNo = item.container_no;

                const selSc = document.getElementById('sel-scenario');
                let rawSc = (this.data.override || (selSc ? selSc.value : 'SPPB_HIJAU')).toUpperCase();
                this.data.override = null;

                const scMap = {
                    CLEAR: 'SPPB_HIJAU',
                    SPPB_HIJAU: 'SPPB_HIJAU',
                    JALUR_MERAH: 'JALUR_MERAH',
                    HOLD: 'HOLD',
                    REJECT: 'REJECTED',
                    REJECTED: 'REJECTED',
                    TIMEOUT: 'API_ERROR',
                    API_ERROR: 'API_ERROR' };
                const targetStatus = scMap[rawSc] || 'SPPB_HIJAU';

                setTimeout(() => {
                    if (cy !== this.cycle) return;
                    fetch('api.php?action=advance_inbound_stage', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({
                            container_no: cNo,
                            stage: 4,
                            ceisa_status: targetStatus
                        })
                    })
                    .then(r => r.json())
                    .then(res => {
                        this.state.isProcessingAPI = false;
                        this.inboundAnimatingStage = 0;
                        this.setDirectorAnimStatus(null);

                        if (res && res.data) {
                            this.onDatabaseUpdated(res.data);
                        }

                        if (!res || (res.success === false && targetStatus !== 'API_ERROR')) {
                            const errMsg = (res && (res.message || res.error)) ? (res.message || res.error) : 'Verifikasi CEISA ditolak oleh server.';
                            this.log(` TAHAP 4A DITOLAK SERVER: ${errMsg}`, 'error');
                            this.updateSopGuide('VERIFIKASI CEISA GAGAL', ` <b>${errMsg}</b>`, 'error');
                            this.renderInboundGuidedUI();
                            this.showStageDirectorOverlay('INBOUND', Number(this.activeInboundContainer?.current_stage || 3));
                            return;
                        }

                        const jsonPre = document.getElementById('inb-ceisa-json-pre');
                        if (targetStatus === 'SPPB_HIJAU') {
                            this.state.isCleared = true;
                            const resPayload = {
                                simulator_mode: "CEISA_4.0_SIMULATOR",
                                http_status: 200,
                                decision: "SPPB_HIJAU",
                                sppb_number: "SPPB-" + Math.floor(100000 + Math.random() * 899999) + "/KPU.01/2026",
                                container_no: cNo,
                                eseal_status: "LOCKED (Requires Step 4B Explicit Release)",
                                gate_out_eligible_after_unseal: true
                            };
                            if (jsonPre) jsonPre.innerText = '// RESPONSE 200 OK:\n' + JSON.stringify(resPayload, null, 2);
                            if (this.ui.btnApiText) this.ui.btnApiText.innerText = '4B. Buka E-Seal';

                            this.setLockView('amber', 'SPPB HIJAU — E-SEAL MASIH LOCKED ', `Clearance SPPB Hijau disetujui! Lanjutkan Langkah 4B untuk membuka E-Seal ${item.eseal_id}.`);
                            this.log(` TAHAP 4A SELESAI (SPPB_HIJAU): Keputusan Kepabeanan disetujui! Catatan Penting: Status E-Seal [${item.eseal_id}] MASIH LOCKED  hingga Langkah 4B dijalankan.`, 'res', resPayload);
                            this.renderInboundGuidedUI();
                            this.showStageDirectorOverlay('INBOUND', 4);

                            if (this.inboundSimMode === 'AUTO_DEMO') {
                                this.updateSopGuide('TAHAP 4A SELESAI (AUTO DEMO)', ` <b>SPPB_HIJAU</b> diterima (E-Seal masih <b>LOCKED</b>). Menjalankan otomatis <b>Langkah 4B: Pelepasan E-Seal</b>...`, 'info');
                                setTimeout(() => {
                                    if (cy !== this.cycle) return;
                                    this.confirmReleaseInboundEseal();
                                }, 1100);
                            } else {
                                this.updateSopGuide(
                                    'TAHAP 4A SELESAI: LANJUTKAN PELEPASAN E-SEAL (4B)',
                                    ` Keputusan <b>SPPB_HIJAU</b> diterima! Sesuai aturan keamanan, E-Seal <b>${item.eseal_id}</b> masih <b>LOCKED </b>. Klik tombol hijau <b>"MINTA PELEPASAN E-SEAL (4B)"</b> di bawah!`,
                                    'warn' );
                            }
                        } else {
                            // JALUR_MERAH, HOLD, REJECTED, API_ERROR
                            this.state.isCleared = false;
                            const errPayload = {
                                simulator_mode: "CEISA_4.0_SIMULATOR",
                                http_status: targetStatus === 'API_ERROR' ? 503 : (targetStatus === 'REJECTED' ? 422 : 200),
                                decision: targetStatus,
                                container_no: cNo,
                                eseal_status: "LOCKED (Release Blocked)",
                                message: targetStatus === 'JALUR_MERAH' ? 'Kontainer masuk Jalur Merah (Pemeriksaan Fisik di Blok B). E-Seal tetap LOCKED.' : (targetStatus === 'HOLD' ? 'Dokumen/kontainer ditahan sementara (HOLD) oleh Bea Cukai.' : (targetStatus === 'REJECTED' ? 'Pengajuan dokumen ditolak (REJECTED). Perlu revisi manifest.' : 'Gangguan komunikasi CEISA Simulator (API_ERROR 503). Silakan kirim ulang.'))
                            };
                            if (jsonPre) jsonPre.innerText = '// RESPONSE EXCEPTION:\n' + JSON.stringify(errPayload, null, 2);
                            if (this.ui.btnApiText) this.ui.btnApiText.innerText = `4. Pabean (${targetStatus})`;

                            this.setStep(3, targetStatus === 'JALUR_MERAH' || targetStatus === 'HOLD' ? 'warn' : 'error');
                            this.setLockView('rose', `${targetStatus} — E-SEAL LOCKED `, errPayload.message);
                            this.log(` TAHAP 4A [${targetStatus}]: ${errPayload.message} Pelepasan E-Seal & Gate-Out DIBLOKIR.`, targetStatus === 'API_ERROR' || targetStatus === 'REJECTED' ? 'error' : 'warn', errPayload);
                            this.renderInboundGuidedUI();
                            this.showStageDirectorOverlay('INBOUND', 4);
                            const s3dHold = this.getSim3D();
                            if (s3dHold) {
                                s3dHold.setEsealLockState('LOCKED');
                                if (typeof s3dHold.setCameraFollow === 'function') s3dHold.setCameraFollow('RTG1', false);
                            }
                            this.updateSopGuide(
                                `TAHAP 4A DIBLOKIR: ${targetStatus}`,
                                ` Hasil CEISA Simulator: <b>${targetStatus}</b> (${errPayload.message}). E-Seal tetap <b>LOCKED </b>. Gunakan tombol <b>"Kirim Ulang"</b> atau <b>"Selesaikan Inspeksi -> SPPB Hijau"</b>.`,
                                'error' );
                            // AUTO_DEMO halts immediately on exception
                        }
                    })
                    .catch(err => {
                        this.state.isProcessingAPI = false;
                        this.inboundAnimatingStage = 0;
                        this.setDirectorAnimStatus(null);
                        console.error(err);
                    });
                }, 400);
            },

            resolveCustomsHoldToGreen() {
                const selSc = document.getElementById('sel-scenario');
                if (selSc) selSc.value = 'SPPB_HIJAU';
                this.data.override = 'SPPB_HIJAU';
                this.log(' PENYELESAIAN INSPEKSI BEA CUKAI: Pemeriksaan fisik/dokumen dinyatakan sesuai. Mengajukan penerbitan SPPB_HIJAU...', 'action');
                this.triggerAPI(true);
            },

            // =========================================================================
            // TAHAP 4B — TINDAKAN TERPISAH PELEPASAN E-SEAL (LOCKED -> UNLOCKED)
            // =========================================================================
            promptReleaseInboundEseal() {
                const item = this.activeInboundContainer;
                if (!item) return;
                const ceisa = (item.ceisa_status || '').toUpperCase();
                const rfid = (item.rfid_status || '').toUpperCase();
                const eseal = (item.eseal_status || 'LOCKED').toUpperCase();

                if (eseal === 'TAMPERED' || this.state.isTampered) {
                    this.updateSopGuide('PELEPASAN E-SEAL DITOLAK', ' E-Seal dalam kondisi <b>TAMPERED</b>! Pulihkan segel terlebih dahulu.', 'error');
                    return;
                }
                if (rfid !== 'MATCHED') {
                    this.updateSopGuide('PELEPASAN E-SEAL DITOLAK', ' Scanner Gate-In belum berstatus <b>MATCHED</b>!', 'warn');
                    return;
                }
                if (ceisa !== 'SPPB_HIJAU') {
                    this.updateSopGuide('PELEPASAN E-SEAL DITOLAK', ` E-Seal hanya dapat dibuka setelah keputusan Customs <b>SPPB_HIJAU</b> (Saat ini: <b>${ceisa}</b>)!`, 'warn');
                    return;
                }

                const confirmBox = document.getElementById('inb-eseal-confirm-box');
                if (confirmBox) confirmBox.classList.remove('hidden');
                this.updateSopGuide('KONFIRMASI PELEPASAN E-SEAL (4B)', ` Klik tombol <b>"Konfirmasi & Lepas E-Seal"</b> untuk mengubah status E-Seal <b>${item.eseal_id}</b> dari <b>LOCKED</b> menjadi <b>UNLOCKED</b>.`, 'info');
            },

            async confirmReleaseInboundEseal() {
                const confirmBox = document.getElementById('inb-eseal-confirm-box');
                if (confirmBox) confirmBox.classList.add('hidden');

                const item = this.activeInboundContainer;
                if (!item) return;
                const cNo = item.container_no;
                const eseal = item.eseal_id || this.data.sscc || 'SSCC-IN-01';

                this.hideStageDirectorOverlay();
                this.setDirectorAnimStatus(` Tahap 4B (Macro Close-Up Bea Cukai): Petugas membawa alat pembuka E-Seal — klik E-Seal ${eseal} saat close-up untuk membuka kunci...`);

                const finishUnlockAndPersist = async () => {
                    this.setDirectorAnimStatus(null);
                    try {
                        const res = await fetch('api.php?action=toggle_eseal_lock', {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json' },
                            body: JSON.stringify({
                                container_no: cNo,
                                eseal_status: 'UNLOCKED',
                                flow_type: 'INBOUND' })
                        });
                        const json = await res.json();
                        if (!json || !json.success) {
                            const errMsg = (json && (json.message || json.error)) ? (json.message || json.error) : 'Pelepasan E-Seal ditolak oleh server.';
                            this.log(` PELEPASAN E-SEAL GAGAL: ${errMsg}`, 'error');
                            this.updateSopGuide('PELEPASAN E-SEAL DITOLAK', ` <b>${errMsg}</b>`, 'error');
                            this.showStageDirectorOverlay('INBOUND', 4);
                            return;
                        }

                        if (json.data) {
                            this.onDatabaseUpdated(json.data);
                        }
                        this.inboundPhaseMs = this.inboundPhaseMs || {};
                        this.inboundPhaseMs.t4bUnsealDone = Date.now();

                        const s3dDone = this.getSim3D();
                        if (s3dDone) {
                            s3dDone.setEsealLockState('UNLOCKED');
                            if (typeof s3dDone.playSoundEffect === 'function') s3dDone.playSoundEffect('ting');
                        }

                        this.setLockView('emerald', 'UNLOCKED  (RELEASED BY BC)', `ID: ${eseal} | Hanya Bea Cukai yang membuka segel setelah SPPB Hijau. Kontainer siap Truk TMS & Double Check Gate-Out (Tahap 5).`);
                        if (this.ui.sensorText) {
                            this.ui.sensorText.innerHTML = '<span class="w-2 h-2 rounded-full bg-emerald-500 inline-block shadow-[0_0_5px_#10b981]"></span> UNLOCKED (Released)';
                            this.ui.sensorText.className = "font-bold text-[#1F6B48] flex items-center gap-1.5 mt-0.5";
                        }
                        if (this.ui.gateStatus) {
                            this.ui.gateStatus.innerText = "CLEARED & UNLOCKED";
                            this.ui.gateStatus.className = "text-[11px] font-extrabold text-[#1F6B48] uppercase";
                        }

                        try { confetti({ particleCount: 30, spread: 60, origin: { y: 0.7 } }); } catch(e) {}
                        this.log(` TAHAP 4B SELESAI (E-SEAL UNLOCKED BY BC): Petugas Bea Cukai membuka E-Seal [${eseal}] pada kontainer [${cNo}] menggunakan alat dekoder resmi. Siap penjemputan TMS & Double Check Gate-Out!`, 'res');
                        this.renderInboundGuidedUI();
                        this.showStageDirectorOverlay('INBOUND', 4);

                        if (this.inboundSimMode === 'AUTO_DEMO') {
                            this.updateSopGuide('TAHAP 4B SELESAI (AUTO DEMO)', ` E-Seal <b>${eseal}</b> telah <b>UNLOCKED</b>! Melanjutkan otomatis ke <b>Tahap 5: Truk TMS & Gate-Out</b>...`, 'success');
                            setTimeout(() => {
                                this.assignExternalTruckTMS();
                            }, 1200);
                        } else {
                            this.updateSopGuide('TAHAP 4B SELESAI: SIAP GATE-OUT (TAHAP 5)', ` E-Seal <b>${eseal}</b> (${cNo}) kini berstatus <b>UNLOCKED</b>! Klik tombol <b>"PROSES GATE-OUT (TAHAP 5)"</b> untuk penjemputan TMS & Double Check Gate-Out.`, 'success');
                        }
                    } catch (err) {
                        console.error(err);
                        this.showStageDirectorOverlay('INBOUND', 4);
                    }
                };

                const s3d = this.getSim3D();
                const is3DPageVisible = !document.getElementById('page-3d')?.classList.contains('hidden');
                const needManualClick = (this.inboundSimMode !== 'AUTO_DEMO') && is3DPageVisible;
                if (s3d && typeof s3d.playEsealSealActionAnimation === 'function') {
                    if (s3d.yardPlacedContainerA) s3d.yardPlacedContainerA.visible = true;
                    s3d.playEsealSealActionAnimation('YARD_A', 'UNLOCKED', finishUnlockAndPersist, { interactiveClick: needManualClick, actionType: 'UNSEAL' });
                } else {
                    finishUnlockAndPersist();
                }
            },

            processClearance() {
                this.confirmReleaseInboundEseal();
            },

            async restoreInboundTamper() {
                const item = this.activeInboundContainer;
                if (!item) return;
                const cNo = item.container_no;
                const currStg = Number(item.current_stage || 4);
                this.hideStageDirectorOverlay();
                this.setDirectorAnimStatus(` Memulihkan & menyegel ulang E-Seal ${item.eseal_id || ''} pada ${cNo}...`);
                try {
                    const res = await fetch('api.php?action=toggle_eseal_lock', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({
                            container_no: cNo,
                            eseal_status: 'LOCKED',
                            flow_type: 'INBOUND' })
                    });
                    const json = await res.json();
                    this.state.isTampered = false;
                    if (json && json.data) this.onDatabaseUpdated(json.data);
                    const s3d = this.getSim3D();
                    const afterRestoreAnim = () => {
                        this.setDirectorAnimStatus(null);
                        if (s3d) {
                            s3d.triggerGate01TamperAlarm(false);
                            s3d.setEsealLockState('LOCKED');
                        }
                        this.showStageDirectorOverlay('INBOUND', Number(this.activeInboundContainer?.current_stage || currStg));
                    };
                    if (s3d && typeof s3d.playEsealSealActionAnimation === 'function') {
                        s3d.playEsealSealActionAnimation('AUTO', 'LOCKED', afterRestoreAnim);
                    } else {
                        afterRestoreAnim();
                    }
                    this.setLockView('amber', 'SEGEL DIPULIHKAN (LOCKED )', `Insiden tamper pada ${cNo} telah diinvestigasi & segel dikunci ulang.`);
                    this.log(` Segel E-Seal [${item.eseal_id}] pada kontainer [${cNo}] berhasil dipulihkan ke status LOCKED .`, 'res');
                    this.renderInboundGuidedUI();
                    this.updateSopGuide('SEGEL E-SEAL DIPULIHKAN', ` Segel E-Seal <b>${item.eseal_id}</b> kembali berstatus <b>LOCKED </b>. Anda dapat melanjutkan tahapan simulasi.`, 'success');
                } catch (e) {
                    this.setDirectorAnimStatus(null);
                    console.error(e);
                }
            },

            // =========================================================================
            // ERP BILLING GUARD & 1-CLICK QUICK PAY (TAHAP 5 — OPTION A)
            // =========================================================================
            getContainerErpBilling(containerNo) {
                const db = window.INITIAL_DB_DATA || {};
                const billings = db.erpBilling || [];
                const settings = db.erpSettings || {};
                const strictRequired = !!settings.require_erp_payment;
                const invoice = billings.find(b => b.container_no === containerNo) || null;
                const isPaid = invoice ? String(invoice.payment_status || '').toUpperCase() === 'PAID' : true;
                const isUnpaid = !!invoice && !isPaid;
                return {
                    invoice,
                    strictRequired,
                    isUnpaid,
                    isBlocked: strictRequired && isUnpaid
                };
            },

            async quickPayErpInvoice(containerNo) {
                if (!containerNo) return;
                try {
                    const res = await fetch('api.php?action=pay_erp_invoice', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({ container_no: containerNo })
                    });
                    const json = await res.json();
                    if (!json || !json.success) {
                        const msg = (json && (json.message || json.error)) || 'Gagal melunasi invoice ERP.';
                        this.log(` [ERP] ${msg}`, 'error');
                        this.updateSopGuide('PELUNASAN ERP GAGAL', ` ${msg}`, 'error');
                        return;
                    }
                    if (json.data) {
                        this.onDatabaseUpdated(json.data);
                    }
                    const invNo = json.invoice_no || containerNo;
                    this.log(` [ERP → WMS] Invoice ${invNo} (${containerNo}) LUNAS (PAID)! Otorisasi Tahap 5 dibuka.`, 'res');
                    this.updateSopGuide('INVOICE ERP LUNAS (PAID)', ` Invoice <b>${invNo}</b> (${containerNo}) telah dilunasi. Anda kini dapat melanjutkan <b>Tahap 5</b>!`, 'success');
                    const fMode = (this.outboundState && this.outboundState.mode === 'OUTBOUND') ? 'OUTBOUND' : 'INBOUND';
                    const stg = fMode === 'OUTBOUND' ? Math.max(1, Number((this.outboundData && this.outboundData.current_stage) || 4))
                        : Number((this.activeInboundContainer && this.activeInboundContainer.current_stage) || 4);
                    this.showStageDirectorOverlay(fMode, stg);
                } catch (e) {
                    console.error(e);
                    this.log(' [ERP] Gagal menghubungi API pelunasan ERP.', 'error');
                }
            },

            // =========================================================================
            // TAHAP 5 — GATE-OUT TO CUSTOMER
            // =========================================================================
            assignExternalTruckTMS(isReplay = false) {
                const item = this.activeInboundContainer;
                if (!item) return;
                const cNo = item.container_no;
                const tPlate = item.tms_truck || this.data.plate || 'B 9021 TXT';
                const rfid = (item.rfid_status || '').toUpperCase();
                const ceisa = (item.ceisa_status || '').toUpperCase();
                const eseal = (item.eseal_status || '').toUpperCase();

                if (!isReplay) {
                    if (eseal === 'TAMPERED' || this.state.isTampered) {
                        this.updateSopGuide('GATE-OUT DITOLAK: TAMPER ALERT', ' Gate-Out diblokir karena E-Seal berstatus <b>TAMPERED</b>!', 'error');
                        return;
                    }
                    if (rfid !== 'MATCHED') {
                        this.updateSopGuide('GATE-OUT DITOLAK: SCANNER BELUM MATCHED', ' Gate-Out diblokir karena Scanner Gate-In belum berstatus <b>MATCHED</b>!', 'warn');
                        return;
                    }
                    if (ceisa !== 'SPPB_HIJAU') {
                        this.updateSopGuide('GATE-OUT DITOLAK: BELUM SPPB HIJAU', ` Gate-Out diblokir karena status Customs masih <b>${ceisa}</b> (Wajib <b>SPPB_HIJAU</b>)!`, 'warn');
                        return;
                    }
                    if (eseal !== 'UNLOCKED') {
                        this.updateSopGuide('GATE-OUT DITOLAK: E-SEAL MASIH LOCKED', ' Gate-Out diblokir karena E-Seal masih <b>LOCKED</b>! Jalankan <b>Langkah 4B (Minta Pelepasan E-Seal)</b> terlebih dahulu.', 'warn');
                        return;
                    }
                    const erpCheck = this.getContainerErpBilling(cNo);
                    if (erpCheck.isBlocked) {
                        const invNo = erpCheck.invoice ? erpCheck.invoice.invoice_no : cNo;
                        const tot = erpCheck.invoice ? Number(erpCheck.invoice.total_idr || 0).toLocaleString('id-ID') : '0';
                        this.log(` [ERP → WMS] Gate-Out ditahan (ERP_INVOICE_UNPAID): Invoice ${invNo} (Rp ${tot}) belum lunas.`, 'warn');
                        this.updateSopGuide('GATE-OUT DITAHAN: ERP UNPAID', ` Mode <b>Wajib Lunas ERP</b> aktif. Lunasi Invoice <b>${invNo}</b> (Rp ${tot}) lewat tombol 1-klik di kartu 3D atau halaman ERP.`, 'warn');
                        this.showStageDirectorOverlay('INBOUND', 4);
                        return;
                    }
                }

                this.inboundAnimatingStage = 5;
                this.hideStageDirectorOverlay();
                this.setDirectorAnimStatus(` Tahap 5: Truk eksternal ${tPlate} menjemput ${cNo} dari Yard menuju Gate-Out...`);
                this.setStep(4);
                this.renderInboundGuidedUI();
                this.updateSopGuide('TAHAP 5: GATE-OUT TO CUSTOMER', ` Truk eksternal <b>${tPlate}</b> masuk ke Yard, RTG 02 memuat kontainer <b>${cNo}</b>, lalu bergerak melewati <b>Gate-Out</b>...`, 'info');
                this.log(` TAHAP 5 (GATE-OUT): Armada eksternal (${tPlate}) menjemput kontainer [${cNo}] (SPPB_HIJAU & E-Seal UNLOCKED) menuju Gate-Out...`, 'action');

                const completeGateOut = () => {
                    this.setDirectorAnimStatus(null);
                    this.timestamps = this.timestamps || {};
                    this.timestamps.t3GateOut = new Date().toLocaleTimeString('id-ID');

                    if (this.dwellingInterval) clearInterval(this.dwellingInterval);
                    const totalMs = Date.now() - (this.dwellingStart || (Date.now() - 185000));
                    const sec = Math.floor(totalMs / 1000) % 60;
                    const min = Math.floor(totalMs / 60000) % 60;
                    const hrs = Math.floor(totalMs / 3600000);
                    const finalDwellingStr = String(hrs).padStart(2,'0') + ':' + String(min).padStart(2,'0') + ':' + String(sec).padStart(2,'0');

                    const el = document.getElementById('cctv-dwelling');
                    if (el) el.innerText = finalDwellingStr;
                    const dashEl = document.getElementById('kpi-dwelling-avg');
                    if (dashEl) dashEl.innerText = finalDwellingStr;

                    fetch('api.php?action=advance_inbound_stage', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({ container_no: cNo, stage: 5, tms_truck: tPlate })
                    })
                    .then(r => r.json())
                    .then(res => {
                        this.inboundAnimatingStage = 0;
                        if (res && res.data) {
                            this.onDatabaseUpdated(res.data);
                        }
                        if (!res || !res.success) {
                            const errMsg = (res && (res.message || res.error)) ? (res.message || res.error) : 'Gate-Out ditolak oleh server.';
                            this.log(` GATE-OUT DITOLAK: ${errMsg}`, 'error');
                            this.updateSopGuide('GATE-OUT DITOLAK', ` <b>${errMsg}</b>`, 'error');
                            this.renderInboundGuidedUI();
                            this.showStageDirectorOverlay('INBOUND', 4);
                            return;
                        }
                        if (this.ui.gateStatus) {
                            this.ui.gateStatus.innerText = "COMPLETED / KELUAR";
                            this.ui.gateStatus.className = "text-[11px] font-extrabold text-[#1F6B48] uppercase";
                        }

                        // Dwelling Time Bottleneck Breakdown (Lapangan/Bongkar vs Kepabeanan Bea Cukai)
                        const ph = this.inboundPhaseMs || {};
                        const tStart = ph.t1Start || this.dwellingStart || (Date.now() - 25000);
                        const tYard = ph.t3YardDone || (tStart + 12000);
                        const tUnseal = ph.t4bUnsealDone || Date.now();
                        const yardSec = Math.max(1, Math.round((tYard - tStart) / 1000));
                        const bcSec = Math.max(1, Math.round((tUnseal - tYard) / 1000));
                        const bottleneck = bcSec > yardSec ? `Pemeriksaan Bea Cukai (${bcSec}s vs Lapangan ${yardSec}s)` : `Bongkar Muat Lapangan (${yardSec}s vs Bea Cukai ${bcSec}s)`;

                        // Persist Stage 5 Completion, refresh all DB views, then reset 3D display cleanly
                        const dwEl = document.getElementById('cctv-dwelling');
                        if (dwEl) dwEl.innerText = finalDwellingStr;
                        this.renderInboundGuidedUI();
                        this.log(` ANALISIS DWELLING TIME [${cNo}]: Total ${finalDwellingStr} | Titik Bottleneck: ${bottleneck}.`, 'info');
                        this.log(` TAHAP 5 SELESAI (COMPLETED): Kontainer [${cNo}] lulus Double Check Gate-Out (Supir + SPPB + E-Seal UNLOCKED) bersama truk TMS ${tPlate}.`, 'res');
                        try { confetti({ particleCount: 60, spread: 80, origin: { y: 0.6 } }); } catch(e) {}
                        this.resetSimulationDisplayAfterCompletion('INBOUND', cNo, `Inbound ${cNo} selesai (Bottleneck: ${bottleneck}) & tersimpan ke MySQL.`);
                    })
                    .catch(err => {
                        this.inboundAnimatingStage = 0;
                        console.error(err);
                    });
                };

                const s3d = this.getSim3D();
                if (s3d && typeof s3d.startExternalTruckOutbound === 'function') {
                    // Ensure container is visible in Yard Block A before RTG 02 lifts it onto external truck
                    if (s3d.yardPlacedContainerA) s3d.yardPlacedContainerA.visible = true;
                    s3d.setEsealLockState('UNLOCKED');
                    const onGateDoubleCheck = () => {
                        this.setDirectorAnimStatus(` Double Check Gate-Out: Verifikasi Dokumen Supir (${tPlate}) + SPPB Hijau + E-Seal UNLOCKED...`);
                        this.log(` DOUBLE CHECK GATE-OUT: Memverifikasi ulang Surat Jalan Supir (${tPlate}), SPPB_HIJAU, & E-Seal UNLOCKED sebelum palang Gate-Out terbuka...`, 'action');
                        if (typeof s3d.setScanning === 'function') {
                            s3d.setScanning(true, 'SUCCESS');
                            setTimeout(() => s3d.setScanning(false), 1100);
                        }
                    };
                    s3d.startExternalTruckOutbound(onGateDoubleCheck, completeGateOut, {
                        slotCode: (item && item.yard_slot && item.yard_slot !== '-') ? item.yard_slot : 'A1-1',
                        containerNo: cNo
                    });
                } else {
                    completeGateOut();
                }
            },

            stage2Loading() {
                this.setStep(4);
                
                // Truk bergerak dari Gate 01 (x=0) ke posisi Gantry Loader (x=38, z=0)
                sim3D.setTruckPosition(38, 0, 0);

                setTimeout(() => {
                    this.log('Truk telah tiba di area Gantry RTG. Menunggu operator lapangan (Anda) menekan [F] untuk menurunkan kontainer...', 'system');
                    // Tunggu interaksi pengguna [F] di dekat Gantry
                    this.state.awaitingContainerLoad = true;
                }, 2800); // Waktu tempuh truk ke area gantry
            },

            loadContainerManual() {
                this.log('Crane Gantry RTG menurunkan Spreader secara bertahap menuju sasis truk...', 'action');
                this.log('Animasi mekanis dimulai: spreader turun, kontainer diposisikan, lalu dikunci.', 'system');
                sim3D.startContainerUnloadAnimation();
            },

            finishContainerUnloadAnimation() {
                sim3D.setContainerLoaded(true);
                sim3D.setEsealLockState('LOCKED');
                this.setLockView('emerald', 'KONTAINER DIMUAT', 'Kontainer selesai diturunkan dan duduk di atas trailer.');
                this.log('Pemuatan selesai! Kontainer terpasang & E-Seal IoT dalam posisi TERKUNCI.', 'info');

                setTimeout(() => {
                    this.stage3ExitOutbound();
                }, 1000);
            },

            stage3ExitOutbound() {
                this.setStep(5);
                this.log('TAHAP 3: Truk memutar haluan ke arah jalur belakang menuju Gate 02 Outbound...', 'action');

                // RUTE U-TURN FISIK: setelah container terpasang, truk tidak boleh
                // memotong diagonal atau langsung bergeser ke kiri. Truk mengikuti
                // U-turn yang benar-benar tergambar di aspal: maju perlahan, membelok
                // mengikuti busur, lalu masuk jalur outbound dan berhenti di depan Gate 02.
                // Banyak waypoint kecil dipakai agar lintasannya halus dan terlihat seperti
                // truk benar-benar menyetir, bukan teleport dari titik ke titik.
                const routePoints = [
                    { x: -38.6, z: -1.0 },
                    { x: -38.6, z: 31.0 },
                    { x: 32.5, z: 31.0 },
                    { x: 32.5, z: 38.5 }
                ];

                sim3D.setTruckRoute(routePoints, () => {
                    this.log('Truk berhenti TEPAT DI BELAKANG PALANG Gate 02 Outbound. Scanning E-Seal & Verifikasi Pas Keluar...', 'system');
                    sim3D.setScanning(true, 'GATE02');

                    setTimeout(() => {
                            sim3D.setScanning(false);
                            sim3D.setEsealLockState('UNLOCKED');
                            this.state.awaitingOutboundInspection = true;

                            const panel = document.getElementById('gate02-controls');
                            const status = document.getElementById('gate02-control-status');
                            const btnInspect = document.getElementById('btn-gate02-inspect');
                            const btnOpen = document.getElementById('btn-gate02-open');

                            if (panel) panel.classList.remove('hidden');
                            if (status) status.innerText = 'Dokumen keluar menunggu pemeriksaan operator.';
                            if (btnInspect) {
                                btnInspect.disabled = false;
                                btnInspect.classList.remove('opacity-50');
                                btnInspect.innerHTML = '<i class="fa-solid fa-file-circle-check mr-1"></i> Periksa Dokumen Keluar';
                            }
                            if (btnOpen) btnOpen.disabled = true;

                            this.log('Gate 02 siap diperiksa. Gunakan tombol PERIKSA DOKUMEN KELUAR.', 'system');
                        }, 1500);
                });
            },

            inspectOutboundDocuments() {
                if (!this.state.awaitingOutboundInspection) return;

                this.state.awaitingOutboundInspection = false;
                this.state.outboundInspectionDone = true;
                this.state.awaitingOutboundGateOpen = true;

                const status = document.getElementById('gate02-control-status');
                const btnInspect = document.getElementById('btn-gate02-inspect');
                const btnOpen = document.getElementById('btn-gate02-open');

                if (status) status.innerText = 'Dokumen valid — truck masih berada di belakang palang.';
                if (btnInspect) {
                    btnInspect.disabled = true;
                    btnInspect.classList.add('opacity-50');
                    btnInspect.innerHTML = '<i class="fa-solid fa-check mr-1"></i> Dokumen Valid';
                }
                if (btnOpen) btnOpen.disabled = false;

                document.getElementById('roblox-prompt').classList.add('hidden');
                this.ui.gateStatus.innerText = 'DOKUMEN KELUAR VALID';
                this.ui.gateStatus.className = 'text-[11px] font-extrabold text-[#1F6B48] uppercase';
                this.log(`Dokumen keluar truck ${this.data.plate} valid. Truck tetap berhenti di belakang Gate 02.`, 'info');
                this.log('Tekan ANGKAT GERBANG untuk membuka palang.', 'system');
            },

            openOutboundGateManual() {
                if (!this.state.awaitingOutboundGateOpen) return;

                this.state.awaitingOutboundGateOpen = false;
                document.getElementById('roblox-prompt').classList.add('hidden');

                const status = document.getElementById('gate02-control-status');
                const btnOpen = document.getElementById('btn-gate02-open');
                if (btnOpen) btnOpen.disabled = true;
                if (status) status.innerText = 'Palang Gate 02 sedang terangkat...';

                sim3D.setOutboundBarrierOpen(true);
                this.setLockView('emerald', 'GATE 02 OPEN', 'Dokumen keluar valid. Palang terangkat.');
                this.ui.gateStatus.innerText = 'GATE 02 OUTBOUND DIBUKA';
                this.ui.gateStatus.className = 'text-[11px] font-extrabold text-[#1F6B48] uppercase';
                this.log('Gate 02 Outbound dibuka manual. Truk siap meninggalkan kawasan PLB.', 'info');

                setTimeout(() => {
                    if (status) status.innerText = 'Truk meninggalkan kawasan PLB via Gate Out.';
                    sim3D.setTruckPosition(32.5, 0, 62.0, 0);

                    const dwell = ((Date.now() - this.state.arrivedAt) * SPEED / 1000).toFixed(1);
                    this.data.stock += this.data.koli;
                    this.data.stats.clear++;
                    this.ui.kClear.innerText = this.data.stats.clear;
                    this.ui.kDwell.innerText = dwell + 's';

                    this.schedule(() => this.finishTruck('ok'), 3500);
                }, 1600);
            },

            closeInspectionModal() {
                const overlay = document.getElementById('inspection-overlay');
                if (overlay) overlay.classList.add('hidden');
            },

            confirmInspectionRelease() {
                const overlay = document.getElementById('inspection-overlay');
                if (overlay) overlay.classList.add('hidden');
                if (typeof this.processClearance === 'function') {
                    this.processClearance();
                }
            },

            rejectInspectionHold() {
                document.getElementById('inspection-overlay').classList.add('hidden');
                this.log('Petugas Bea Cukai menahan truk di pos gerbang karena ketidaksesuaian dokumen/fisik.', 'warn');
                this.log('Truk diperintahkan putar haluan menuju Zona Karantina / Pemeriksaan Khusus Pabean.', 'warn');
                this.setLockView('amber', 'DITAHAN PETUGAS', 'Akses gerbang ditolak. Menuju pos karantina.');
                this.ui.gateStatus.innerText = "MENUJU KARANTINA";
                this.ui.gateStatus.className = "text-[11px] font-extrabold text-amber-500 uppercase blink-slow";
                this.data.stats.issue++;
                this.finishTruck('hold');
            },

            async triggerSabotage() {
                const item = this.activeInboundContainer;
                if (!item || this.state.isTampered) return;
                const cNo = item.container_no;

                this.state.isTampered = true;
                if (this.ui.btnSabotage) this.ui.btnSabotage.classList.add('state-disabled');
                if (this.ui.btnApi) this.ui.btnApi.classList.add('state-disabled');

                this.log(` SIMULASI ANOMALI KEAMANAN: Kabel serat optik E-Seal [${item.eseal_id}] pada kontainer [${cNo}] TERPOTONG / TAMPERED!`, 'error');

                try {
                    const res = await fetch('api.php?action=toggle_eseal_lock', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({
                            container_no: cNo,
                            eseal_status: 'TAMPERED',
                            flow_type: 'INBOUND' })
                    });
                    const json = await res.json();
                    if (json && json.data) this.onDatabaseUpdated(json.data);
                } catch (e) {}

                const s3d = this.getSim3D();
                this.hideStageDirectorOverlay();
                this.setDirectorAnimStatus(` Sabotase Kabel E-Seal ${item.eseal_id} — Memicu Alarm Keamanan IoT...`);
                if (s3d && typeof s3d.playEsealTamperCutAnimation === 'function') {
                    s3d.playEsealTamperCutAnimation('AUTO', () => {
                        this.setDirectorAnimStatus(null);
                        this.showStageDirectorOverlay('INBOUND', 4);
                    });
                } else {
                    this.setDirectorAnimStatus(null);
                    if (s3d) s3d.setEsealLockState('TAMPER');
                    this.showStageDirectorOverlay('INBOUND', 4);
                }
                if (this.ui.sensorText) {
                    this.ui.sensorText.innerHTML = '<span class="w-2 h-2 rounded-full bg-rose-500 inline-block blink-fast"></span> TAMPER ALERT!';
                    this.ui.sensorText.className = "font-bold text-rose-500 flex items-center gap-1.5 mt-0.5";
                }

                this.setLockView('rose', 'TAMPERED  (SECURITY ALERT)', `PERINGATAN: Sirkuit kabel pengunci ${item.eseal_id} terputus paksa! Pelepasan E-Seal & Gate-Out diblokir.`);
                this.log('CRITICAL: Sinyal darurat IoT terkirim ke Kantor Bea Cukai! Pelepasan E-Seal dan Gate-Out otomatis diblokir.', 'error');
                this.setStep(3, 'error');

                if (this.ui.gateStatus) {
                    this.ui.gateStatus.innerText = "GERBANG DIBLOKIR (TAMPER)";
                    this.ui.gateStatus.className = "text-[11px] font-extrabold text-rose-500 uppercase blink-slow";
                }
                this.renderInboundGuidedUI();
                this.updateSopGuide(' PERINGATAN KEAMANAN: E-SEAL TAMPERED!', ` Sirkuit E-Seal <b>${item.eseal_id}</b> (${cNo}) terdeteksi <b>TAMPERED</b>! Seluruh proses Pelepasan E-Seal & Gate-Out diblokir. Klik <b>"Pulihkan Segel"</b> setelah investigasi.`, 'error');
            },

            finishTruck(outcome) {
                const ok = outcome === 'ok';
                const plate = this.data.plate;

                if (ok) {
                    this.log(`Proses 3-Tahap Truk ${plate} selesai sepenuhnya! Kargo aman keluar PLB.`, 'info');
                } else {
                    // Animasi Belok Mundur & Putar Haluan Masuk Zona Karantina Bay D
                    this.log(`Truk ${plate} dialihkan ke Zona Karantina Pabean (Bay D) untuk pembongkaran & inspeksi fisik oleh petugas.`, 'warn');
                    sim3D.setTruckPosition(-8, 0, 0);
                    setTimeout(() => {
                        sim3D.setTruckPosition(-14, 10, -0.4);
                        setTimeout(() => {
                            sim3D.setTruckPosition(-20, 22, -0.65);
                        }, 1200);
                    }, 1000);
                }

                // Reset untuk siklus truk berikutnya
                setTimeout(() => {
                    this.resetSystem(false);
                }, 3000);
            },

            resetSystem(quiet) {
                if (!quiet) this.log('--- RESET SIMULASI SELESAI ---', 'system');
                this.state.isArrived = false;
                this.state.isProcessingAPI = false;
                this.state.isCleared = false;
                this.state.isTampered = false;
                this.state.weightMismatch = false;
                this.state.awaitingOutboundInspection = false;
                this.state.awaitingOutboundGateOpen = false;
                this.state.outboundInspectionDone = false;

                const s3d = this.getSim3D();
                if (s3d) {
                    s3d.containerUnloadAnimating = false;
                    s3d.truckRoute = null;
                    s3d.truckRouteIndex = 0;
                    s3d.truckRouteCallback = null;
                    s3d.driveMode = false;
                    s3d.driveTruckSpeed = 0;
                    if (s3d.driveTruckGroup) {
                        s3d.driveTruckGroup.position.set(s3d.driveTruckSpawn.x, 0, s3d.driveTruckSpawn.z);
                        s3d.driveTruckGroup.rotation.y = Math.PI;
                    }
                    if (s3d.avatarMesh) s3d.avatarMesh.visible = true;
                }

                const gate02Panel = document.getElementById('gate02-controls');
                if (gate02Panel) gate02Panel.classList.add('hidden');

                const gate02Inspect = document.getElementById('btn-gate02-inspect');
                const gate02Open = document.getElementById('btn-gate02-open');
                if (gate02Inspect) {
                    gate02Inspect.disabled = false;
                    gate02Inspect.classList.remove('opacity-50');
                    gate02Inspect.innerHTML = '<i class="fa-solid fa-file-circle-check mr-1"></i> Periksa Dokumen Keluar';
                }
                if (gate02Open) gate02Open.disabled = true;

                // Truk kembali ke posisi awal di Dermaga Berth 1 di bawah Quay Crane (kosong)
                if (s3d) {
                    s3d.setTruckPosition(-32.0, 0, -36.0, -Math.PI / 2);
                    s3d.setContainerLoaded(false);
                    s3d.setBarrierGateOpen(false);
                    s3d.setOutboundBarrierOpen(false);
                    s3d.setEsealLockState('STANDBY');
                    s3d.setScanning(false);
                    if (s3d.shipDeckContainers) s3d.shipDeckContainers.forEach(c => { c.visible = true; });
                    if (s3d.shipTargetContainer) s3d.shipTargetContainer.visible = true;
                    if (s3d.quayContainerMesh) s3d.quayContainerMesh.visible = false;
                    if (s3d.yardTargetContainer) s3d.yardTargetContainer.visible = false;
                    if (s3d.externalTruckGroup) s3d.externalTruckGroup.visible = false;
                }

                this.ui.gateStatus.innerText = "MENUNGGU KEDATANGAN";
                this.ui.gateStatus.className = "text-[11px] font-extrabold text-amber-400 uppercase";

                this.ui.ssccText.innerText = "-";
                this.ui.sensorText.innerHTML = '<span class="w-2 h-2 rounded-full bg-slate-600 inline-block"></span> Standby';
                this.ui.sensorText.className = "font-bold text-slate-400 flex items-center gap-1.5 mt-0.5";
                this.setLockView('slate', 'STANDBY', 'Menunggu kontainer merapat ke gerbang...');

                this.ui.btnArrive.classList.remove('state-disabled');
                const btnInbYard = document.getElementById('btn-inb-yard');
                if (btnInbYard) {
                    btnInbYard.classList.add('state-disabled');
                    btnInbYard.classList.remove('ring-2', 'ring-[#B4CED9]');
                }
                this.ui.btnApi.classList.add('state-disabled');
                this.ui.btnApi.classList.remove('ring-2', 'ring-blue-400');
                const btnTms = document.getElementById('btn-tms');
                if (btnTms) {
                    btnTms.classList.add('state-disabled');
                    btnTms.classList.remove('ring-2', 'ring-emerald-400');
                }
                this.ui.btnSabotage.classList.add('state-disabled');
                this.ui.btnApiText.innerText = "4. BC & Buka Segel";

                ['battery', 'signal', 'weight'].forEach(k => this.ui[k].innerText = '-');

                this.cycle++;
                this.setStep(-1);
                this.nextTruck();
                if (!quiet) this.scheduleArrival();
            },

            nextTruck() {
                const db = window.INITIAL_DB_DATA || {};
                const inbounds = db.inboundManifest || [];
                this.data.seq++;

                if (inbounds.length > 0) {
                    this.inboundDbIndex = (this.inboundDbIndex + 1) % inbounds.length;
                    const item = inbounds[this.inboundDbIndex];
                    this.data.override = null;
                    this.data.koli = 15 + Math.floor(Math.random() * 25);
                    const r = Math.random();
                    this.data.plan = r < 0.7 ? 'CLEAR' : r < 0.85 ? 'HOLD' : 'CLEAR';
                    this.data.planW = false;
                    this.applyInboundContainerToHud(item);
                    return;
                }

                // Jika database kosong, tunggu pengguna menginput kontainer melalui menu Input Simulasi
                this.activeInboundContainer = null;
                this.populateInboundOutboundDropdowns();
            },

            planNow() {
                const v = this.ui.scenario.value;
                return v === 'RANDOM' ? this.data.plan : v;
            },

            scenarioNow() {
                if (this.data.override) return this.data.override;
                const p = this.planNow();
                return p === 'TAMPER' ? 'CLEAR' : p;
            },

            schedule(fn, ms) {
                const c = this.cycle;
                setTimeout(() => { if (this.state.auto && c === this.cycle) fn(); }, ms);
            },

            scheduleArrival() {
                this.schedule(() => {
                    this.log(`Antrean Masuk: Truk ${this.data.plate} mendekati gerbang PLB`, 'system');
                    this.triggerArrival();
                }, 1200);
            },

            toggleAuto(on) {
                this.setInboundSimMode(on ? 'AUTO_DEMO' : 'GUIDED');
            },

            setSpeed(n) {
                SPEED = n;
                const s3d = this.getSim3D();
                if (s3d && typeof s3d.setSimSpeed === 'function') {
                    s3d.setSimSpeed(n);
                }
                [0.5, 1, 2].forEach(k => {
                    const el = document.getElementById('spd-' + k);
                    if (el) el.className = 'px-1.5 py-0.5 rounded font-mono font-bold transition ' + (k === n ? 'bg-blue-600 text-white' : 'text-slate-400 hover:text-white');
                });
                this.log(` Kecepatan simulasi diubah ke: ${n}x`, 'system');
            },

            setStep(i, tone) {
                for (let k = 0; k < 5; k++) {
                    const el = document.getElementById('step-' + k);
                    if (!el) continue;
                    const base = 'cursor-pointer text-[11px] font-medium py-1.5 px-2 rounded-md border flex items-center justify-between transition ';
                    if (k < i) el.className = base + 'bg-emerald-500/15 border-emerald-500/40 text-emerald-300 font-semibold';
                    else if (k === i) {
                        if (tone === 'error') el.className = base + 'bg-rose-950/70 border-rose-500/70 text-rose-200 font-semibold';
                        else if (tone === 'warn') el.className = base + 'bg-amber-500/15 border-amber-500/45 text-amber-200 font-semibold';
                        else el.className = base + 'bg-sky-500/20 border-sky-400/70 text-white font-semibold';
                    } else el.className = base + 'bg-[#EFE9DE] border-white/[0.06] text-slate-400 hover:text-white';
                }
                if (i >= 0 && typeof window.switchFocusedInboundStage === 'function') {
                    window.switchFocusedInboundStage(i + 1);
                }
            },

            getOperationalTimeline(limit=20) {
                const events=[];
                Object.values(this.cases).forEach(c=>{
                    (c.timeline||[]).forEach(t=>events.push({time:t.time||'-',actor:t.actor||'SYSTEM',container:c.containerNo,event:t.event||'-',severity:t.status==='CRITICAL'?'CRITICAL':t.status==='ACTIVE'?'HIGH':'INFO'}));
                });
                this.auditTrail.slice(0,50).forEach(a=>events.push({time:a.time,actor:a.actor,container:a.container,event:a.action,severity:a.severity}));
                return events.slice(0,limit);
            },
            exportOperationsReport() {
                const cases=Object.values(this.cases), exceptions=this.getExceptions();
                const lines=[
                    'PLB INTEGRATED OPERATIONS REPORT',
                    'Generated: '+new Date().toLocaleString('id-ID',{hour12:false}),
                    'Active role: '+this.phase5.activeRole,
                    '',
                    'KPI',
                    'Total cases: '+cases.length,
                    'Cleared: '+cases.filter(c=>c.customsStatus==='CLEARED').length,
                    'Hold/blocked: '+cases.filter(c=>c.customsStatus==='HOLD'||c.gateStatus==='BLOCKED').length,
                    'Gate-out ready: '+cases.filter(c=>c.customsStatus==='CLEARED'&&c.esealStatus==='RELEASED'&&c.rfidStatus==='DETECTED').length,
                    'Yard occupancy: '+new Set(cases.map(c=>c.yardLocation).filter(Boolean)).size+'/'+this.yardCapacity,
                    'Exceptions: '+exceptions.length,
                    '',
                    'CASE REGISTER',
                    ...cases.map(c=>[c.containerNo,c.shipmentId,c.importer,c.customsStatus,c.gateStatus,c.yardLocation,c.rfidStatus,c.esealStatus].join(' | ')),
                    '',
                    'EXCEPTIONS',
                    ...(exceptions.length?exceptions.map(e=>[e.caseId,e.type,e.severity,e.text].join(' | ')):['NONE']),
                    '',
                    'CEISA TRANSACTIONS',
                    ...(this.ceisaTransactions.length?this.ceisaTransactions.map(t=>[t.id,t.caseId,t.status,t.response,t.document].join(' | ')):['NONE'])
                ];
                const a=document.createElement('a'); a.href=URL.createObjectURL(new Blob([lines.join('\n')],{type:'text/plain;charset=utf-8'})); a.download='PLB-operations-report-'+new Date().toISOString().slice(0,10)+'.txt'; a.click(); this.recordAudit('Operations report exported','CONTROL TOWER',this.activeCaseId,'INFO','KPI + case register + exceptions + CEISA');
            },
            exportManifestCSV() {
                const header=['Container','Shipment','BL','Importer','HS Code','Weight KG','Customs','Gate','Yard','RFID','E-Seal','Truck'];
                const rows=Object.values(this.cases).map(c=>[c.containerNo,c.shipmentId,c.blNumber,c.importer,c.hsCode,c.grossWeight,c.customsStatus,c.gateStatus,c.yardLocation,c.rfidStatus,c.esealStatus,c.truckPlate]);
                const esc=v=>'"'+String(v??'').replace(/"/g,'""')+'"';
                const csv=[header,...rows].map(r=>r.map(esc).join(',')).join('\n');
                const a=document.createElement('a'); a.href=URL.createObjectURL(new Blob([csv],{type:'text/csv;charset=utf-8'})); a.download='PLB-manifest-'+new Date().toISOString().slice(0,10)+'.csv'; a.click();
                this.recordAudit('Manifest CSV exported','CONTROL TOWER',this.activeCaseId,'INFO',rows.length+' cases');
            },
            setActiveRole(role) {
                if(!this.phase5.roles.includes(role)) return;
                this.phase5.activeRole=role;
                this.recordAudit('Operational role switched',role,this.activeCaseId,'INFO','Control Tower context updated');
                this.renderOpsPanel('control');
            },
            refreshControlTower() {
                this.phase5.lastRefresh=Date.now();
                this.recordAudit('Control Tower refreshed','CONTROL TOWER',this.activeCaseId,'INFO','KPI and operational timeline recalculated');
                this.renderOpsPanel('control');
            },

            approveEnterpriseChange(id){
                const x=this.enterprise.changes.find(c=>c.id===id);
                if(!x)return;
                x.status='APPROVED';
                fetch('api.php?action=approve_change', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ id })
                }).catch(e=>{});
                this.recordAudit('Enterprise change approved','BUSINESS ANALYST',this.activeCaseId,'INFO',id+' / '+x.title);
                this.renderOpsPanel('change');
            },
            progressWorkOrder(id){
                const x=this.enterprise.workorders.find(w=>w.id===id);
                if(!x)return;
                const flow=['SCHEDULED','IN PROGRESS','PENDING PARTS','COMPLETED'];
                const i=flow.indexOf(x.status);
                x.status=flow[Math.min(i+1,flow.length-1)];
                fetch('api.php?action=progress_workorder', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ id, status: x.status })
                }).catch(e=>{});
                this.recordAudit('Work order status updated','MAINTENANCE',this.activeCaseId,'INFO',id+' -> '+x.status);
                this.renderOpsPanel('workorders');
            },

            exportLog() {
                const lines=this.auditTrail.map(x=>[x.time,x.actor,x.container,x.severity,x.action,x.detail||''].join(' | '));
                const raw=(lines.length?lines.join('\n'):'No Phase 4 audit events')+'\n\n--- LEGACY TERMINAL ---\n'+(this.ui.terminal?.innerText||'');
                const a=document.createElement('a'); a.href=URL.createObjectURL(new Blob([raw],{type:'text/plain'})); a.download='audit-trail-plb-phase5.txt'; a.click();
            },

            showTeamModal() {
                document.getElementById('modal-team').classList.remove('hidden');
            },

            showEsealDetailModal() {
                const code = this.data.sscc !== '-' ? this.data.sscc : '(00)389912345000000128';
                document.getElementById('modal-sscc-code').innerText = 'ID: ' + code;
                const qrBox = document.getElementById('qrcode-box');
                qrBox.innerHTML = '';
                new QRCode(qrBox, {
                    text: "https://beacukai.go.id/ceisa40/verify?sscc=" + encodeURIComponent(code) + "&plate=" + encodeURIComponent(this.data.plate),
                    width: 140,
                    height: 140,
                    colorDark: "#0f172a",
                    colorLight: "#ffffff" });
                document.getElementById('modal-eseal').classList.remove('hidden');
            },

            generateSPPBDocument() {
                this.generateCustomsOfficialDoc('SPPB');
            },

            generateCustomsOfficialDoc(docType = 'SPPB') {
                const sppbBox = document.getElementById('sppb-print-content');
                if (!sppbBox) return;

                const isNpe = (docType === 'NPE');
                const db = window.INITIAL_DB_DATA || {};
                const inb = this.activeInboundContainer || (db.inboundManifest && db.inboundManifest[0]) || {};
                const out = (this.outboundData && this.outboundData.container_no) ? this.outboundData : ((db.outboundExports && db.outboundExports[0]) || {});

                const now = new Date();
                const currentDate = now.toLocaleDateString('id-ID', { day: '2-digit', month: 'long', year: 'numeric' });
                const rawNpeNo = out.npe_number || out.npeNumber || '';
                const validNpeNo = (rawNpeNo && rawNpeNo !== '-') ? rawNpeNo : `NPE-040300-${now.getFullYear()}${String(now.getMonth()+1).padStart(2,'0')}${String(now.getDate()).padStart(2,'0')}-${String(out.id || 842).padStart(5, '0')}/EKSPOR`;
                const docNumber = isNpe
                    ? validNpeNo
                    : (inb.sppbNumber || `SPPB-040300-${now.getFullYear()}${String(now.getMonth()+1).padStart(2,'0')}${String(now.getDate()).padStart(2,'0')}-${String(inb.id || 482).padStart(5, '0')}/PLB`);

                const regNo = isNpe
                    ? (out.peb_number || out.pebNumber || 'PEB-301189/BC3.0/2026')
                    : (inb.bc_doc || inb.bc_document || inb.bcDocNumber || 'BC23-2026-004821');

                const companyName = isNpe
                    ? (out.exporter || 'PT NUSANTARA EKSPOR PRIMA')
                    : (inb.importer || inb.importerName || 'PT FASTOCK LOGISTICS / PT NUSANTARA BERIKAT');
                const companyNpwp = isNpe
                    ? (out.npwp || '02.456.789.1-014.000')
                    : (inb.npwp || inb.importerNpwp || '01.345.678.9-012.000');
                const destOrFacility = isNpe
                    ? (out.destination_port || out.destinationPort || 'PORT OF SINGAPORE (SGSIN)')
                    : 'PUSAT LOGISTIK BERIKAT (PLB) TANJUNG PRIOK';
                const vesselInfo = isNpe
                    ? `Kapal: ${out.vessel_name || out.vesselName || 'MV EVERGREEN GLORY'} (${out.voyage_no || out.voyageNo || 'VOY-210E'})` : `Kapal: ${inb.vessel_name || inb.vesselName || 'MV MERATUS SINGAPORE'} (${inb.voyage_no || inb.voyageNo || 'VOY-882A'})`;

                const containerNo = isNpe
                    ? (out.container_no || out.containerId || '-')
                    : (inb.container_no || inb.containerNo || '-');
                const sizeType = isNpe
                    ? `${out.containerSize || '40ft HC'} (${out.carrier || out.carrier_line || out.shippingLine || 'EVERGREEN'})` : `${inb.containerSize || '40ft HC'} (${inb.carrier || inb.shippingLine || 'MAERSK'})`;
                const esealId = isNpe
                    ? (out.eseal_id || out.esealId || '-')
                    : (inb.eseal_id || inb.esealId || '-');
                const plateNo = isNpe
                    ? (out.tms_truck || out.tms_truck_plate || out.tmsTruckPlate || '-')
                    : (inb.tms_truck || inb.tms_truck_plate || inb.externalTruckPlate || inb.internalTruckCode || '-');
                const declKg = isNpe
                    ? Number(out.declared_weight_kg || out.declaredWeightKg || 0)
                    : Number(inb.declared_weight_kg || inb.manifestWeightKg || 0);
                const actKg = isNpe
                    ? Number(out.actual_weight_kg || out.actualWeightKg || declKg)
                    : Number(inb.actual_weight_kg || inb.actualWeightKg || declKg);
                const diffPct = declKg > 0 ? (((actKg - declKg) / declKg) * 100).toFixed(2) : '0.00';
                const hsCode = isNpe
                    ? (out.hs_code || out.hsCode || '-')
                    : (inb.hs_code || inb.hsCode || '-');
                const commodity = isNpe
                    ? (out.commodity || '-')
                    : (inb.commodity || '-');
                const hashStr = isNpe
                    ? (out.audit_hash || out.auditHash || '0x77A142e09b114d5fc82b0914a')
                    : `0x91df44a2b901ec4d88e${String(inb.id || 101).padStart(4, '0')}`;

                const btnSppb = document.getElementById('btn-doc-tab-sppb');
                const btnNpe = document.getElementById('btn-doc-tab-npe');
                if (isNpe) {
                    if (btnNpe) btnNpe.className = 'px-3 py-1.5 rounded-lg font-bold transition text-white bg-emerald-600 shadow-sm flex items-center gap-1.5';
                    if (btnSppb) btnSppb.className = 'px-3 py-1.5 rounded-lg font-bold transition text-slate-600 hover:text-slate-900 flex items-center gap-1.5';
                } else {
                    if (btnSppb) btnSppb.className = 'px-3 py-1.5 rounded-lg font-bold transition text-white bg-blue-600 shadow-sm flex items-center gap-1.5';
                    if (btnNpe) btnNpe.className = 'px-3 py-1.5 rounded-lg font-bold transition text-slate-600 hover:text-slate-900 flex items-center gap-1.5';
                }

                sppbBox.innerHTML = ` <div class="border-2 border-slate-900 p-6 rounded-xl bg-[#FBF9F5] font-sans text-slate-900 space-y-4 shadow-sm"> <!-- KOP SURAT RESMI KEMENKEU DJBC --> <div class="flex items-center justify-between border-b-2 border-slate-900 pb-3"> <div class="flex items-center gap-3.5"> <div class="w-14 h-14 rounded-full border-2 border-slate-900 flex items-center justify-center font-black text-xs text-center p-1 bg-amber-50"> <i class="fa-solid fa-award text-2xl text-amber-700"></i> </div> <div> <h1 class="text-xs font-black uppercase tracking-wider text-slate-900 leading-tight">KEMENTERIAN KEUANGAN REPUBLIK INDONESIA</h1> <h2 class="text-xs font-extrabold uppercase tracking-wide text-slate-800 leading-tight">DIREKTORAT JENDERAL BEA DAN CUKAI</h2> <h3 class="text-[11px] font-bold text-slate-600 leading-tight">KANTOR PELAYANAN UTAMA BEA DAN CUKAI TIPE A TANJUNG PRIOK</h3> </div> </div> <div class="text-right font-mono text-[11px]"> <span class="inline-block px-2.5 py-0.5 rounded bg-emerald-100 text-emerald-900 font-black text-xs border border-emerald-300"> CEISA 4.0 ELEKTRONIK
                                </span> <div class="text-[11px] text-slate-500 mt-1">Database MySQL Live Record</div> </div> </div> <!-- JUDUL DOKUMEN --> <div class="text-center py-1"> <h2 class="text-base font-black uppercase tracking-widest text-slate-900">${isNpe ? 'NOTA PELAYANAN EKSPOR (NPE)' : 'SURAT PERSETUJUAN PENGELUARAN BARANG (SPPB)'}</h2> <p class="text-xs font-mono font-bold text-slate-700 mt-0.5">Nomor: ${docNumber} &nbsp;|&nbsp; Tanggal: ${currentDate}</p> <p class="text-[11px] text-slate-500 font-semibold uppercase mt-0.5">Dasar Dokumen: ${isNpe ? 'BC 3.0 (Pemberitahuan Ekspor Barang - PEB)' : 'BC 2.3 (Pemasukan Barang Impor Ke Tempat Penimbunan Berikat / PLB)'}</p> </div> <!-- TABEL 1: IDENTITAS DOKUMEN & PELAKU USAHA --> <table class="w-full text-xs border-collapse border border-slate-300"> <tbody> <tr class="bg-slate-50 border-b border-slate-300 font-bold"> <td class="p-2 border-r border-slate-300 w-1/2">1. No. Pendaftaran: <span class="font-mono text-blue-700">${regNo}</span></td> <td class="p-2 w-1/2">2. Tanggal Pendaftaran: <span class="font-mono">${currentDate}</span></td> </tr> <tr class="border-b border-slate-300"> <td class="p-2 border-r border-slate-300"> <span class="font-bold text-slate-700 block">${isNpe ? 'Eksportir / Pengirim:' : 'Importir / Pengusaha PLB:'}</span> <strong class="text-slate-900 text-xs">${companyName}</strong> <div class="text-[11px] text-slate-500 font-mono">NPWP: ${companyNpwp}</div> </td> <td class="p-2"> <span class="font-bold text-slate-700 block">${isNpe ? 'Pelabuhan Tujuan Ekspor:' : 'Penyelenggara / Fasilitas Pabean:'}</span> <strong class="text-slate-900 text-xs">${destOrFacility}</strong> <div class="text-[11px] text-slate-500 font-mono">${vesselInfo}</div> </td> </tr> </tbody> </table> <!-- TABEL 2: DETAIL PETIKEMAS & IoT E-SEAL & WEIGHBRIDGE --> <table class="w-full text-xs border-collapse border border-slate-300"> <thead> <tr class="bg-slate-100 border-b border-slate-300 font-bold text-[11px] uppercase"> <th class="p-2 border-r border-slate-300 text-left">No. Kontainer</th> <th class="p-2 border-r border-slate-300 text-left">Ukuran &amp; Tipe</th> <th class="p-2 border-r border-slate-300 text-left">ID E-Seal (RFID UHF)</th> <th class="p-2 border-r border-slate-300 text-left">Plat Truk</th> <th class="p-2 border-r border-slate-300 text-right">Berat Manifes</th> <th class="p-2 text-right">Timbangan Aktual</th> </tr> </thead> <tbody> <tr class="border-b border-slate-300 font-mono"> <td class="p-2 border-r border-slate-300 font-bold">${containerNo}</td> <td class="p-2 border-r border-slate-300 font-sans">${sizeType}</td> <td class="p-2 border-r border-slate-300 font-bold text-blue-700">${esealId}</td> <td class="p-2 border-r border-slate-300 font-bold">${plateNo}</td> <td class="p-2 border-r border-slate-300 text-right">${declKg.toLocaleString('id-ID')} KG</td> <td class="p-2 text-right font-bold text-emerald-700">${actKg.toLocaleString('id-ID')} KG (${diffPct >= 0 ? '+' : ''}${diffPct}%)</td> </tr> </tbody> </table> <!-- TABEL 3: KLASIFIKASI BARANG & PERLAKUAN PERPAJAKAN --> <table class="w-full text-xs border-collapse border border-slate-300"> <thead> <tr class="bg-slate-100 border-b border-slate-300 font-bold text-[11px] uppercase"> <th class="p-2 border-r border-slate-300 text-left w-1/4">Pos Tarif (HS Code)</th> <th class="p-2 border-r border-slate-300 text-left w-1/2">Uraian Barang</th> <th class="p-2 text-right w-1/4">Status Perpajakan / Pabean</th> </tr> </thead> <tbody> <tr class="border-b border-slate-300"> <td class="p-2 border-r border-slate-300 font-mono font-bold">${hsCode}</td> <td class="p-2 border-r border-slate-300">${commodity}</td> <td class="p-2 text-right font-bold text-emerald-800">${isNpe ? 'BEBAS BEA KELUAR' : 'DITANGGUHKAN (FASILITAS PLB)'}</td> </tr> </tbody> </table> <!-- KEPUTUSAN PABEAN --> <div class="p-3.5 bg-emerald-50 border-2 border-emerald-400 rounded-xl flex items-center justify-between gap-4"> <div> <span class="px-2.5 py-0.5 rounded bg-emerald-600 text-white font-black text-xs uppercase tracking-wide"> ${isNpe ? 'NPE DITERBITKAN (JALUR HIJAU)' : 'SPPB DIBERIKAN (JALUR HIJAU)'}
                                </span> <p class="text-xs text-emerald-950 font-bold mt-1.5 leading-normal"> ${isNpe ? 'Barang ekspor telah memenuhi seluruh ketentuan kepabeanan dan diizinkan dimuat ke kapal pengangkut ekspor di dermaga.' : 'Barang impor telah memenuhi ketentuan perundang-undangan kepabeanan dan diizinkan keluar dari pelabuhan menuju Pusat Logistik Berikat.'}
                                </p> </div> <div class="text-right shrink-0"> <span class="text-xs font-mono font-black text-emerald-900 bg-emerald-100 px-2 py-0.5 rounded border border-emerald-300">HTTP 200 OK</span> <div class="text-[11px] text-emerald-700 mt-1">CEISA Verified</div> </div> </div> <!-- TANDA TANGAN ELEKTRONIK & DIGITAL BARCODE --> <div class="pt-3 border-t-2 border-slate-900 flex items-center justify-between gap-4"> <div class="flex items-center gap-3"> <div id="doc-qr-slot" class="w-16 h-16 bg-[#FBF9F5] p-1 border border-slate-300 rounded shadow-sm flex items-center justify-center shrink-0"></div> <div class="text-[11px] space-y-0.5"> <p class="font-bold text-slate-800 uppercase">Tanda Tangan Elektronik Sah DJBC</p> <p class="text-slate-500 font-mono">ID: CEISA4-DJBC-${containerNo}</p> <p class="text-slate-500 font-mono text-[11px] break-all">Hash: ${hashStr}</p> <p class="text-[11px] text-emerald-700 font-bold">Dokumen Asli Terverifikasi Database</p> </div> </div> <div class="text-right"> <div class="bg-[#FBF9F5] px-2 py-1 border border-slate-300 rounded inline-block"> <svg id="doc-barcode-svg" class="h-11 w-auto"></svg> </div> <div class="font-mono text-[11px] font-bold text-slate-700 mt-0.5">${docNumber}</div> <p class="text-[11px] text-slate-500">Dicetak dari Sistem Logistik PLB·TOS</p> </div> </div> </div> `;

                this.lastOfficialDocType = isNpe ? 'NPE' : 'SPPB';
                this.lastOfficialDocContainerNo = containerNo;

                try {
                    if (typeof window.plbRenderBarcode === 'function') {
                        window.plbRenderBarcode('doc-barcode-svg', `${containerNo}-${esealId}`, { width: 1.4, height: 38 });
                    }
                } catch(e) {}

                try {
                    const qrContainer = document.getElementById('doc-qr-slot');
                    if (qrContainer && typeof QRCode !== 'undefined') {
                        qrContainer.innerHTML = '';
                        new QRCode(qrContainer, {
                            text: `https://ceisa40.beacukai.go.id/verify/${encodeURIComponent(docNumber)}?container=${encodeURIComponent(containerNo)}`,
                            width: 58,
                            height: 58,
                            colorDark: '#0f172a',
                            colorLight: '#ffffff' });
                    }
                } catch(e) {}

                document.getElementById('modal-sppb').classList.remove('hidden');
            },



            dashboardCharts: {
                truckFlow: null,
                ceisaDist: null
            },

            initDashboardCharts() {
                if (typeof Chart === 'undefined') return;

                const db = window.INITIAL_DB_DATA || {};
                const sum = db.summary || {};
                const inbounds = db.inboundManifest || [];
                const outbounds = db.outboundExports || [];

                const inCount = inbounds.length;
                const outCount = outbounds.length;
                const inData = inCount === 0
                    ? [0, 0, 0, 0, 0, 0, 0]
                    : [
                        Math.round(inCount * 0.7),
                        Math.round(inCount * 0.85),
                        Math.round(inCount * 0.9),
                        Math.round(inCount * 1.1),
                        Math.round(inCount * 1.2),
                        inCount,
                        inCount
                    ];
                const outData = outCount === 0
                    ? [0, 0, 0, 0, 0, 0, 0]
                    : [
                        Math.round(outCount * 0.6),
                        Math.round(outCount * 0.8),
                        Math.round(outCount * 0.9),
                        Math.round(outCount * 1.0),
                        Math.round(outCount * 1.1),
                        Math.round(outCount * 0.9),
                        outCount
                    ];

                const totalBadge = document.getElementById('dash-total-flow-badge');
                if (totalBadge) totalBadge.innerText = `Total: ${(inCount + outCount).toLocaleString('id-ID')} Unit`;

                const green = sum.greenCount !== undefined ? sum.greenCount : inbounds.filter(i => (i.ceisa_status || '').includes('HIJAU') || (i.ceisa_status || '').includes('RELEASE')).length;
                const yellow = sum.yellowCount !== undefined ? sum.yellowCount : inbounds.filter(i => (i.ceisa_status || '').includes('KUNING') || (i.ceisa_status || '').includes('DOKUMEN') || (i.ceisa_status || '').includes('WAITING')).length;
                const red = sum.redCount !== undefined ? sum.redCount : inbounds.filter(i => (i.ceisa_status || '').includes('MERAH') || (i.ceisa_status || '').includes('HOLD')).length;

                const truckCanvas = document.getElementById('chart-truck-volume');
                if (truckCanvas) {
                    const yMax = Math.max(5, Math.ceil(Math.max(1, ...inData, ...outData) * 1.3));
                    if (this.dashboardCharts.truckFlow) {
                        try {
                            this.dashboardCharts.truckFlow.data.datasets[0].data = inData;
                            this.dashboardCharts.truckFlow.data.datasets[1].data = outData;
                            if (this.dashboardCharts.truckFlow.options && this.dashboardCharts.truckFlow.options.scales && this.dashboardCharts.truckFlow.options.scales.y) {
                                this.dashboardCharts.truckFlow.options.scales.y.max = yMax;
                            }
                            this.dashboardCharts.truckFlow.update();
                            this.dashboardCharts.truckFlow.resize();
                        } catch(e) {}
                    } else {
                        const ctx = truckCanvas.getContext('2d');
                        const gradIn = ctx.createLinearGradient(0, 0, 0, 160);
                        gradIn.addColorStop(0, 'rgba(15, 98, 254, 0.16)');
                        gradIn.addColorStop(1, 'rgba(15, 98, 254, 0.01)');

                        const gradOut = ctx.createLinearGradient(0, 0, 0, 160);
                        gradOut.addColorStop(0, 'rgba(25, 128, 56, 0.16)');
                        gradOut.addColorStop(1, 'rgba(25, 128, 56, 0.01)');

                        this.dashboardCharts.truckFlow = new Chart(ctx, {
                            type: 'line',
                            data: {
                                labels: ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min (Hari Ini)'],
                                datasets: [
                                    {
                                        label: 'Gate-In (Impor)',
                                        data: inData,
                                        borderColor: '#1B4D63',
                                        backgroundColor: gradIn,
                                        borderWidth: 2,
                                        tension: 0.28,
                                        fill: true,
                                        pointBackgroundColor: '#1B4D63',
                                        pointBorderColor: '#FFFFFF',
                                        pointBorderWidth: 2,
                                        pointRadius: 3.5,
                                        pointHoverRadius: 5.5
                                    },
                                    {
                                        label: 'Gate-Out (Ekspor)',
                                        data: outData,
                                        borderColor: '#198038',
                                        backgroundColor: gradOut,
                                        borderWidth: 2,
                                        tension: 0.28,
                                        fill: true,
                                        pointBackgroundColor: '#198038',
                                        pointBorderColor: '#FFFFFF',
                                        pointBorderWidth: 2,
                                        pointRadius: 3.5,
                                        pointHoverRadius: 5.5
                                    }
                                ]
                            },
                            options: {
                                responsive: true,
                                maintainAspectRatio: false,
                                interaction: {
                                    mode: 'index',
                                    intersect: false
                                },
                                plugins: {
                                    legend: { display: false },
                                    tooltip: {
                                        backgroundColor: '#1F1D1A',
                                        titleColor: '#F4EFE6',
                                        bodyColor: '#E0E0E0',
                                        borderColor: '#393939',
                                        borderWidth: 1,
                                        padding: 10,
                                        boxPadding: 4,
                                        callbacks: {
                                            label: function(context) {
                                                return ` ${context.dataset.label}: ${context.parsed.y} Unit`;
                                            }
                                        }
                                    }
                                },
                                scales: {
                                    x: {
                                        grid: { display: false },
                                        ticks: {
                                            font: { size: 11, family: "'IBM Plex Mono', monospace" },
                                            color: '#544D44' }
                                    },
                                    y: {
                                        beginAtZero: true,
                                        min: 0,
                                        max: Math.max(10, Math.ceil(Math.max(...inData, ...outData) * 1.3)),
                                        grid: {
                                            color: '#E0E0E0',
                                            drawBorder: false
                                        },
                                        ticks: {
                                            font: { size: 11, family: "'IBM Plex Mono', monospace" },
                                            color: '#544D44',
                                            callback: function(val) { return val + ' u'; }
                                        }
                                    }
                                }
                            }
                        });
                    }
                }

                const ceisaCanvas = document.getElementById('chart-ceisa-distribution');
                if (ceisaCanvas) {
                    if (this.dashboardCharts.ceisaDist) {
                        try {
                            this.dashboardCharts.ceisaDist.data.datasets[0].data = [green, yellow, red];
                            this.dashboardCharts.ceisaDist.update();
                            this.dashboardCharts.ceisaDist.resize();
                        } catch(e) {}
                    } else {
                        const ctx = ceisaCanvas.getContext('2d');
                        this.dashboardCharts.ceisaDist = new Chart(ctx, {
                            type: 'doughnut',
                            data: {
                                labels: ['Jalur Hijau (SPPB / NPE)', 'Jalur Kuning (Dokumen)', 'Jalur Merah (Fisik)'],
                                datasets: [{
                                    data: [green, yellow, red],
                                    backgroundColor: ['#198038', '#F1C21B', '#DA1E28'],
                                    borderWidth: 2,
                                    borderColor: '#FFFFFF',
                                    hoverOffset: 5
                                }]
                            },
                            options: {
                                responsive: true,
                                maintainAspectRatio: false,
                                cutout: '70%',
                                plugins: {
                                    legend: {
                                        position: 'bottom',
                                        labels: {
                                            boxWidth: 10,
                                            padding: 12,
                                            font: { size: 11, family: "'IBM Plex Sans', sans-serif", weight: '500' },
                                            color: '#393939' }
                                    },
                                    tooltip: {
                                        backgroundColor: 'rgba(15, 23, 42, 0.92)',
                                        padding: 10,
                                        callbacks: {
                                            label: function(context) {
                                                const vals = (context.dataset && Array.isArray(context.dataset.data)) ? context.dataset.data : [0];
                                                const dynTotal = Math.max(1, vals.reduce((a, b) => a + Number(b || 0), 0));
                                                const pct = Math.round((context.parsed / dynTotal) * 100);
                                                return ` ${context.label}: ${context.parsed} Kontainer (${pct}%)`;
                                            }
                                        }
                                    }
                                }
                            }
                        });
                    }
                }
            },

            showPayloadViewer() {
                const payload = {
                    version: "CEISA_4.0_EDI_JSON_v3.2",
                    transport_protocol: "Wi-Fi 6 Industrial Mesh / HTTPS REST",
                    transaction_id: "TXN-" + this.hex(16).toUpperCase(),
                    customs_office: "040300 - KPU TANJUNG PRIOK",
                    facility: "PUSAT LOGISTIK BERIKAT (PLB)",
                    truck_carrier: { plate_number: this.getCase(this.activeCaseId)?.truckPlate || this.data.plate, gate_point: this.data.gateId },
                    eseal_rfid: {
                        sscc_id: this.getCase(this.activeCaseId)?.esealId || this.data.sscc,
                        frequency: "UHF 920-925 MHz",
                        tamper_status: this.state.isTampered ? "BREACHED" : "INTACT",
                        lock_state: this.state.isCleared ? "UNLOCKED" : "LOCKED" }, 
                    customs_status: this.getCase(this.activeCaseId)?.customsStatus || 'UNKNOWN',
                    customs_document: this.getCase(this.activeCaseId)?.customsDocument || this.data.doc,
                    weight: { declared: this.getCase(this.activeCaseId)?.grossWeight || this.data.declaredKg, actual: this.data.actualKg || this.getCase(this.activeCaseId)?.grossWeight || this.data.declaredKg }
                };
                document.getElementById('raw-payload-box').innerText = JSON.stringify(payload, null, 2);
                document.getElementById('modal-payload').classList.remove('hidden');
            },

            copyPayload() {
                const box = document.getElementById('raw-payload-box');
                if (!box) { this.showPayloadViewer(); return; }
                const txt = box.innerText;
                if (navigator.clipboard && navigator.clipboard.writeText) {
                    navigator.clipboard.writeText(txt).then(() => window.plbNotify('Payload JSON CEISA 4.0 berhasil disalin ke clipboard.', 'success')).catch(() => window.plbNotify('Gagal menyalin otomatis ke clipboard.', 'warn'));
                } else {
                    window.plbNotify('Clipboard browser tidak tersedia.', 'warn');
                }
            },

            closeModal(id) {
                document.getElementById(id).classList.add('hidden');
            },

            hex(n) {
                let r = '';
                for (let i = 0; i < n; i++) r += Math.floor(Math.random() * 16).toString(16);
                return r;
            },

            // =========================================================================
            // SKENARIO 2 DETAIL (OUTBOUND 5 TAHAP SESUAI TRANSKRIP DOSEN):
            // 1. Manifes & Scanner Gate -> 2. Masuk Penampungan -> 3. Bea Cukai & Kunci Segel
            // -> 4. Cek Slot Kapal (Vessel Grid) -> 5. Crane Muat ke Kapal
            // =========================================================================
            outboundState: {
                mode: 'INBOUND',
                auto: false,
                stage: -1,
                isTampered: false,
                isSealedByCustoms: false,
                isVesselSlotValidated: false,
                selectedVesselSlot: 'BAY2-S3',
                containerId: 'TGHU-876543-2',
                exporter: 'PT Nusantara Ekspor',
                declaredKg: 22500,
                actualKg: 22510,
                esealId: 'SSCC-OUT-22',
                truckPlate: 'B 8888 XY',
                auditHash: '0x77A1e904...c82b',
                exportTeus: 128
            },

            // Interaktif: Memilih Slot Kosong di Kapal (Transparansi Slot Palka Anti Main Bawah Tangan)
            selectVesselSlot(slotId) {
                if (!slotId) return;
                this.outboundState.selectedVesselSlot = slotId;
                if (this.outboundData) {
                    this.outboundData.vessel_slot = slotId;
                }

                const lblHud = document.getElementById('hud-selected-vessel-slot');
                if (lblHud) lblHud.innerText = 'Slot: ' + slotId;
                const lblOps = document.getElementById('ops-selected-vessel-slot');
                if (lblOps) lblOps.innerText = slotId;

                ['BAY1-S1', 'BAY1-S2', 'BAY1-S3', 'BAY1-S4', 'BAY2-S1', 'BAY2-S2', 'BAY2-S3', 'BAY2-S4'].forEach(s => {
                    const btn = document.getElementById('vslot-' + s);
                    if (!btn || btn.disabled) return;
                    const shortLabel = s.replace('BAY', 'B');
                    if (s === slotId) {
                        btn.className = 'p-2.5 rounded-lg bg-[#1B4D63] text-white border border-[#B4CED9] font-extrabold ring-1 ring-[#B4CED9] transition';
                        btn.innerText = shortLabel + '';
                    } else {
                        btn.className = 'p-2.5 rounded-lg bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-300 font-bold transition';
                        btn.innerText = shortLabel;
                    }
                });

                this.log(` Slot Palka Kapal dipilih secara transparan: [${slotId}] (Status: KOSONG / AVAILABLE).`, 'info');
            },

            switchScenarioMode(mode) {
                const prevMode = this.outboundState.mode;
                this.outboundState.mode = mode;
                const btnIn = document.getElementById('btn-mode-inbound');
                const btnOut = document.getElementById('btn-mode-outbound');
                const stepsIn = document.getElementById('stepper-inbound');
                const stepsOut = document.getElementById('stepper-outbound');
                const panelIn = document.getElementById('panel-scenario-inbound');
                const panelOut = document.getElementById('panel-scenario-outbound');
                const hudOut = document.getElementById('outbound-hud-overlay');

                const s3d = this.getSim3D();

                if (mode === 'OUTBOUND') {
                    if (btnOut) btnOut.className = 'py-1.5 px-2 rounded text-[11px] font-semibold bg-[#1F6B48] text-white transition flex items-center justify-center gap-1.5';
                    if (btnIn) btnIn.className = 'py-1.5 px-2 rounded text-[11px] font-medium text-[#544D44] hover:text-[#1F1D1A] transition flex items-center justify-center gap-1.5';
                    if (stepsIn) stepsIn.classList.add('hidden');
                    if (stepsOut) stepsOut.classList.remove('hidden');
                    if (panelIn) panelIn.classList.add('hidden');
                    if (panelOut) panelOut.classList.remove('hidden');

                    if (s3d) {
                        s3d.setScenarioContainerBrand((this.outboundData && this.outboundData.carrier) || 'EVERGREEN');
                    }
                    const hdrNo = document.getElementById('hdr-active-container-no');
                    if (hdrNo && this.outboundData && this.outboundData.container_no) {
                        hdrNo.innerText = this.outboundData.container_no;
                    }
                    const hdrBc = document.getElementById('hdr-sim-breadcrumb');
                    if (hdrBc && this.outboundData) {
                        hdrBc.innerText = `Outbound · Tahap ${Math.max(0, Number(this.outboundData.current_stage || 0))}/5`;
                    }
                    this.updateSopGuide('SKENARIO 2: OUTBOUND EKSPOR', 'Mode <b>Outbound (Gate-In PEB -> Parkir Staging Blok C -> Terbit NPE -> Kunci E-Seal -> Muat Kapal hingga Penuh)</b> aktif.', 'info');
                    this.log('Mode Simulasi beralih ke SKENARIO 2 (OUTBOUND).', 'system');
                    if (prevMode !== 'OUTBOUND' && typeof this.showStageDirectorOverlay === 'function') {
                        this.showStageDirectorOverlay('OUTBOUND', Math.max(1, Number((this.outboundData && this.outboundData.current_stage) || 1)));
                    }
                    if (typeof this.renderInboundActivityLog === 'function') this.renderInboundActivityLog();
                } else {
                    if (btnIn) btnIn.className = 'py-1.5 px-2 rounded text-[11px] font-semibold bg-[#1B4D63] text-white transition flex items-center justify-center gap-1.5';
                    if (btnOut) btnOut.className = 'py-1.5 px-2 rounded text-[11px] font-medium text-[#544D44] hover:text-[#1F1D1A] transition flex items-center justify-center gap-1.5';
                    if (stepsOut) stepsOut.classList.add('hidden');
                    if (stepsIn) stepsIn.classList.remove('hidden');
                    if (panelOut) panelOut.classList.add('hidden');
                    if (panelIn) panelIn.classList.remove('hidden');

                    if (s3d) {
                        s3d.setScenarioContainerBrand('MAERSK');
                    }
                    this.updateSopGuide('SKENARIO 1: INBOUND IMPOR', 'Mode <b>Inbound (Bongkar Beruntun Kapal -> Scanner Gate-In -> Parkir Bonded Yard PLB -> CEISA SPPB & Lepas E-Seal -> Gate-Out)</b> aktif.', 'info');
                    this.log('Mode Simulasi beralih ke SKENARIO 1 (INBOUND).', 'system');
                    if (prevMode !== 'INBOUND' && typeof this.showStageDirectorOverlay === 'function') {
                        this.showStageDirectorOverlay('INBOUND', Number((this.activeInboundContainer && this.activeInboundContainer.current_stage) || 0));
                    }
                    if (typeof this.renderInboundActivityLog === 'function') this.renderInboundActivityLog();
                }
            },

            simulateActiveTamper() {
                if (this.outboundState && this.outboundState.mode === 'OUTBOUND') {
                    this.outboundSimulateTamper();
                } else {
                    this.triggerSabotage();
                }
            },

            restoreActiveTamper() {
                if (this.outboundState && this.outboundState.mode === 'OUTBOUND') {
                    this.outboundRestoreTamper();
                } else {
                    this.restoreInboundTamper();
                }
            },

            cancelPendingCompletionReset() {
                if (this._completionResetTimer) {
                    clearTimeout(this._completionResetTimer);
                    this._completionResetTimer = null;
                }
                if (this._completionToastTimer) {
                    clearTimeout(this._completionToastTimer);
                    this._completionToastTimer = null;
                }
            },

            toggleOutboundAuto(on) {
                this.outboundState.auto = !!on;
                this.log(`Auto-Next Tahap Outbound: ${on ? 'AKTIF' : 'MANUAL'}.`, 'system');
            },

            setOutboundStep(i, tone) {
                this.outboundState.stage = i;
                for (let k = 0; k < 5; k++) {
                    const el = document.getElementById('out-step-' + k);
                    if (!el) continue;
                    const base = 'text-left text-[11px] font-medium py-1.5 px-2.5 rounded border transition flex items-center justify-between ';
                    if (k < i) {
                        el.className = base + 'bg-[#EBF5EE] text-[#1F6B48] border-[#BBDCC6] font-semibold';
                    } else if (k === i) {
                        if (tone === 'error') el.className = base + 'bg-[#FBECEB] text-[#A32A29] border-[#E8BCB9] font-semibold';
                        else if (tone === 'warn') el.className = base + 'bg-[#FBF3E0] text-[#8F5B0A] border-[#EBD39D] font-semibold';
                        else el.className = base + 'bg-[#FBF9F5] text-[#1B4D63] border-[#1B4D63] font-semibold';
                    } else {
                        el.className = base + 'bg-[#FBF9F5] border-[#DDD5C5] text-[#544D44]';
                    }
                }
            },

            appendImmutableAuditRow(actor, subActor, category, description, hashCode) {
                const tbody = document.getElementById('table-audit-tbody');
                if (!tbody) return;
                const nowIso = new Date().toISOString().replace('T').slice(0, 23);
                const tr = document.createElement('tr');
                tr.setAttribute('data-category', category);
                tr.className = category === 'CRITICAL' ? 'bg-rose-50/70 hover:bg-rose-50 transition-colors' : 'bg-emerald-50/40 hover:bg-slate-50 transition-colors';

                const badgeHtml = category === 'CRITICAL' ? `<span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full font-bold text-[11px] bg-rose-100 text-rose-700 border border-rose-300"><span class="w-1.5 h-1.5 rounded-full bg-rose-600"></span>CRITICAL / ALERT</span>` : `<span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full font-bold text-[11px] bg-emerald-100 text-emerald-700 border border-emerald-300"><span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>INFO (VERIFIED)</span>`;

                tr.innerHTML = ` <td class="py-3 px-4 font-mono text-slate-600 whitespace-nowrap font-semibold">${nowIso}</td> <td class="py-3 px-4 whitespace-nowrap"> <span class="font-bold text-slate-800">${actor}</span> <span class="text-[11px] text-slate-400 block font-mono">${subActor}</span> </td> <td class="py-3 px-4 whitespace-nowrap">${badgeHtml}</td> <td class="py-3 px-4 font-medium text-slate-800">${description}</td> <td class="py-3 px-4 text-right font-mono whitespace-nowrap"> <span class="text-blue-700 bg-blue-50 px-2 py-0.5 rounded border border-blue-200 text-[11px] font-bold">${hashCode}</span> </td> `;
                tbody.insertBefore(tr, tbody.firstChild);
            },

            //  TAHAP 1 OUTBOUND: Input Data Manifes & Lewat Portal Scanner Gate-In
            outboundStage1RegisterStuffing(fromModule, opts = {}) {
                if (typeof this.cacheUI === 'function') this.cacheUI();
                const dbOutbounds = (window.INITIAL_DB_DATA && window.INITIAL_DB_DATA.outboundExports) ? window.INITIAL_DB_DATA.outboundExports : [];
                if (!fromModule && dbOutbounds.length === 0) {
                    this.switchPage('input');
                    if (typeof switchInputSimTab === 'function') switchInputSimTab('OUTBOUND');
                    if (typeof showInputToast === 'function') {
                        showInputToast(' Belum ada data kontainer Outbound di database! Silakan isi data kontainer ekspor di bawah ini lalu klik Simpan & Mulai Simulasi 3D.', 'warn');
                    }
                    return;
                }
                this.cancelPendingCompletionReset();
                this.outboundCycle = (this.outboundCycle || 0) + 1;
                const oc = this.outboundCycle;
                this.outboundAnimatingStage = 1;
                this.switchScenarioMode('OUTBOUND');
                this.hideStageDirectorOverlay();
                this.outboundState.isTampered = false;
                this.outboundState.isSealedByCustoms = false;
                this.outboundState.isVesselSlotValidated = false;
                this.setOutboundStep(0);

                // Jika dipicu dari form Operasional, baca nilai input form
                if (fromModule) {
                    const cInput = document.getElementById('input-out-container')?.value;
                    if (cInput) {
                        this.outboundData.container_no = cInput.trim();
                        this.outboundData.carrier = document.getElementById('input-out-carrier')?.value || this.outboundData.carrier;
                        this.outboundData.exporter = document.getElementById('input-out-exporter')?.value || this.outboundData.exporter;
                        this.outboundData.hs_code = document.getElementById('input-out-hs')?.value || this.outboundData.hs_code;
                        this.outboundData.commodity = document.getElementById('input-out-commodity')?.value || this.outboundData.commodity;
                        this.outboundData.declared_weight_kg = Number(document.getElementById('input-out-weight')?.value || 22500);
                        this.outboundData.actual_weight_kg = this.outboundData.declared_weight_kg + 10;
                        this.outboundData.destination_port = document.getElementById('input-out-dest')?.value || this.outboundData.destination_port;
                        this.outboundData.eseal_id = document.getElementById('input-out-eseal')?.value || this.outboundData.eseal_id;
                        this.outboundData.tms_truck = document.getElementById('input-out-truck')?.value || this.outboundData.tms_truck;
                    }
                }

                const d = this.outboundData;
                const cNo = d.container_no || 'TGHU-876543-2';
                const exp = d.exporter || 'PT Nusantara Ekspor';
                const wKg = Number(d.declared_weight_kg) || 22500;
                const eseal = d.eseal_id || 'SSCC-OUT-22';
                const tPlate = d.tms_truck || 'B 8888 XY';
                const carrier = d.carrier || 'EVERGREEN';
                const hs = d.hs_code || '8542.31.00';
                const comm = d.commodity || 'Semikonduktor & IC Controller';
                const slotId = this.outboundState.selectedVesselSlot || 'BAY2-S3';

                const hash = '0x77A1' + this.hex(4) + '...' + this.hex(4);
                this.outboundState.auditHash = hash;
                d.audit_hash = hash;
                const t1 = new Date().toLocaleTimeString('id-ID');
                this.timestamps = this.timestamps || {};
                this.timestamps.outT1Stuffing = t1;

                // Simpan / Update ke MySQL Database (skip duplicate insert when just created from Input Simulasi)
                if (!opts || !opts.skipCreateDb) {
                    fetch('api.php?action=create_outbound', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({
                            container_no: cNo,
                            carrier: carrier,
                            exporter: exp,
                            npwp: d.npwp || '02.456.789.1-014.000',
                            commodity: comm,
                            hs_code: hs,
                            destination_port: d.destination_port,
                            peb_number: d.peb_number || undefined,
                            vessel_name: d.vessel_name || 'MV Evergreen Glory',
                            declared_weight_kg: wKg,
                            actual_weight_kg: Number(d.actual_weight_kg) || (wKg + 10),
                            fob_usd: Number(d.fob_usd) || undefined,
                            eseal_id: eseal,
                            tms_truck: tPlate
                        })
                    }).then(r => r.json()).then(res => {
                        if (res.success && res.data) {
                            this.onDatabaseUpdated(res.data);
                            const saved = (res.data.outboundExports || []).find(o => o.container_no === cNo);
                            if (saved) this.applyOutboundContainerToHud(saved);
                        }
                    }).catch(() => {});
                }

                // Start Dwelling Time Argo Timer
                this.dwellingStart = Date.now();
                if (this.dwellingInterval) clearInterval(this.dwellingInterval);
                this.dwellingInterval = setInterval(() => {
                    if (!this.dwellingStart) return;
                    const elapsedMs = Date.now() - this.dwellingStart;
                    const sec = Math.floor(elapsedMs / 1000) % 60;
                    const min = Math.floor(elapsedMs / 60000) % 60;
                    const hrs = Math.floor(elapsedMs / 3600000);
                    const str = String(hrs).padStart(2,'0') + ':' + String(min).padStart(2,'0') + ':' + String(sec).padStart(2,'0');
                    const el = document.getElementById('cctv-dwelling');
                    if (el) el.innerText = str;
                }, 500);

                // Update Left Panel Manifest & E-Seal Telemetry in 3D View (Segel belum dikunci BC pada Tahap 1)
                if (this.ui.plate) this.ui.plate.innerText = tPlate;
                if (this.ui.mDoc) this.ui.mDoc.innerText = `${cNo} (${d.peb_number || 'MANIFES OUTBOUND'})`;
                if (this.ui.mHs) this.ui.mHs.innerText = `${hs} (${comm.slice(0, 18)})`;
                if (this.ui.mFirm) this.ui.mFirm.innerText = exp;
                if (this.ui.mKg) this.ui.mKg.innerText = wKg.toLocaleString('id-ID') + ' kg';
                if (this.ui.ssccText) this.ui.ssccText.innerText = eseal;
                if (this.ui.battery) this.ui.battery.innerText = '100%';
                if (this.ui.signal) this.ui.signal.innerText = '-56 dBm (Mesh)';
                if (this.ui.sensorText) {
                    this.ui.sensorText.innerHTML = '<span class="w-2 h-2 rounded-full bg-amber-500 inline-block shadow-[0_0_5px_#f59e0b]"></span> MENUNGGU SEGEL BC';
                    this.ui.sensorText.className = 'font-bold text-amber-400 flex items-center gap-1.5 mt-0.5';
                }
                this.setLockView('amber', 'MENUNGGU SEGEL BC', `Manifes ${cNo} dicatat. Segel ${eseal} akan dikunci oleh Bea Cukai di Penampungan.`);

                // Update Operasional Outbound Tab UI
                const hashEl = document.getElementById('ops-out-hash');
                if (hashEl) hashEl.innerText = hash;
                const t1El = document.getElementById('ops-out-t1');
                if (t1El) t1El.innerText = 'T1 Manifes & Scanner: ' + t1 + ' (Argo Aktif)';

                // Tampilkan HUD Checklist Outbound 4 Lapis sesuai Transkrip Dosen
                const hudOverlay = document.getElementById('outbound-hud-overlay');
                if (hudOverlay) hudOverlay.classList.remove('hidden');
                const hudBadge = document.getElementById('outbound-hud-status-badge');
                if (hudBadge) {
                    hudBadge.className = 'px-2 py-0.5 rounded text-[11px] font-mono font-bold bg-blue-500/20 text-blue-300 border border-blue-500/40';
                    hudBadge.innerText = 'SCANNING PORTAL GATE-IN...';
                }

                this.updateQuadChecklistRow(1, 'WAIT', `Portal Scanner Gate-In: Memindai kontainer ${cNo} (${tPlate})...`, `Memindai kesesuaian fisik & manifes kontainer ${cNo} di Portal Scanner Gate-In...`);
                this.updateQuadChecklistRow(2, 'WAIT', `Penampungan (Yard): Menunggu pemeriksaan Bea Cukai...`, `Menunggu pemeriksaan kontainer ${cNo} oleh Bea Cukai di Penampungan...`);
                this.updateQuadChecklistRow(3, 'WAIT', `Segel Bea Cukai: Menunggu penguncian E-Seal ${eseal} (Sealing)...`, `Menunggu petugas Bea Cukai mengunci segel E-Seal ${eseal}...`);
                this.updateQuadChecklistRow(4, 'WAIT', `Slot Kapal: Menunggu validasi slot palka [${slotId}]...`, `Menunggu validasi ketersediaan slot kapal [${slotId}]...`);

                this.log(` TAHAP 1 (INPUT MANIFES & PORTAL SCANNER): Barang dari customer dalam kontainer ${cNo} (${exp}, 1 Kontainer = 1 SKU) dicatat ke sistem & Surat Manifes diterbitkan.`, 'action');
                this.updateSopGuide('TAHAP 1: INPUT MANIFES & PORTAL SCANNER', ` Manifes kontainer <b>${cNo}</b> (${exp}) dicatat di sistem. Truk <b>${tPlate}</b> melewati <b>Portal Scanner Gate-In</b> untuk pencocokan manifes...`, 'info');

                const s3d = this.getSim3D();
                const onScannerComplete = () => {
                    if (oc !== this.outboundCycle) return;
                    this.outboundAnimatingStage = 0;
                    this.setDirectorAnimStatus(null);
                    if (s3d) {
                        s3d.setRfidLaser(false);
                        s3d.setGate01TrafficLight('GREEN');
                        s3d.setBarrierGateOpen(true);
                        s3d.playSoundEffect('ting');
                    }
                    if (this.ui.weight) {
                        this.ui.weight.innerText = 'SESUAI MANIFES';
                        this.ui.weight.className = 'font-mono font-bold text-[#1F6B48]';
                    }
                    if (this.ui.gateStatus) {
                        this.ui.gateStatus.innerText = 'MANIFES COCOK — GATE OPEN';
                        this.ui.gateStatus.className = 'text-[11px] font-extrabold text-[#1F6B48] uppercase';
                    }
                    this.updateQuadChecklistRow(
                        1,
                        'PASS',
                        `Portal Scanner Gate-In: Manifes & Fisik ${cNo} (${tPlate}) Cocok.`,
                        `Portal Scanner Gate-In: Manifes & Fisik ${cNo} (${tPlate}) Cocok (Manifest Sesuai = True).` );
                    if (hudBadge) {
                        hudBadge.className = 'text-[11px] font-mono font-bold text-[#1F6B48] truncate';
                        hudBadge.innerText = 'MANIFES COCOK';
                    }

                    // Persist Stage 1 to MySQL Database
                    fetch('api.php?action=advance_outbound_stage', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({ container_no: cNo, stage: 1, is_anomaly: false })
                    }).then(r => r.json()).then(res => { if (res.success && res.data) this.onDatabaseUpdated(res.data); }).catch(() => {});

                    this.appendImmutableAuditRow(
                        'Portal Scanner Gate-In & PCS',
                        `Truk ${tPlate} | ${cNo}`,
                        'INFO',
                        `TAHAP 1 (Manifes & Scanner Gate): Manifes Outbound ${cNo} (${exp}, ${wKg.toLocaleString('id-ID')} KG) diterbitkan & cocok di Portal Scanner Gate-In. Truk menuju Penampungan.`,
                        hash
                    );

                    const btn2 = document.getElementById('btn-out-stage2');
                    if (btn2) {
                        btn2.classList.remove('state-disabled');
                        btn2.classList.add('ring-2', 'ring-[#B4CED9]');
                    }

                    this.log(` TAHAP 1 LOLOS: Portal Scanner Gate-In mengonfirmasi kontainer ${cNo} sesuai manifes. Palang Gate 01 terbuka menuju Tempat Penampungan.`, 'res');
                    this.updateSopGuide('TAHAP 1 LOLOS: SIAP MASUK PENAMPUNGAN', ` Manifes <b>${cNo}</b> cocok di Portal Scanner! Klik <b>"2. Masuk Penampungan"</b> untuk menumpuk kontainer di Yard sambil menunggu Bea Cukai.`, 'success');
                    this.showStageDirectorOverlay('OUTBOUND', 1);

                    const chkAuto = document.getElementById('chk-outbound-auto') || document.getElementById('chk-auto-outbound');
                    const isAuto = chkAuto ? chkAuto.checked : this.outboundState.auto;
                    if (isAuto && !fromModule) {
                        setTimeout(() => {
                            if (oc !== this.outboundCycle) return;
                            this.outboundStage2YardPenampungan(false);
                        }, 1600);
                    }
                };

                this.setDirectorAnimStatus(` Tahap 1 Outbound: Truk ${tPlate} dari luar (Hinterland) masuk Gate-In untuk pencatatan Manifes PEB BC 3.0...`);
                const is3DVisible = !document.getElementById('page-3d')?.classList.contains('hidden');
                if (is3DVisible && s3d && typeof s3d.startOutboundStage1Stuffing === 'function') {
                    s3d.startOutboundStage1Stuffing(() => {
                        if (oc !== this.outboundCycle) return;
                        if (typeof s3d.startOutboundStage3GateIn === 'function') {
                            s3d.startOutboundStage3GateIn(false, onScannerComplete, { fromHinterland: true });
                        } else {
                            onScannerComplete();
                        }
                    });
                } else {
                    onScannerComplete();
                }
            },

            //  TAHAP 2 OUTBOUND: Masuk Area Penampungan Sementara (Blok C) Sambil Menunggu Pemeriksaan Bea Cukai
            outboundStage2YardPenampungan(fromModule) {
                if (this.outboundAnimatingStage === 2) return;
                this.cancelPendingCompletionReset();
                this.outboundCycle = (this.outboundCycle || 0) + 1;
                const oc = this.outboundCycle;
                this.outboundAnimatingStage = 2;
                this.switchScenarioMode('OUTBOUND');
                this.hideStageDirectorOverlay();
                this.setOutboundStep(1);

                const d = this.outboundData;
                const cNo = d.container_no || 'TGHU-876543-2';
                const tPlate = d.tms_truck || 'B 8888 XY';
                const exp = d.exporter || 'PT Nusantara Ekspor';

                const btn2 = document.getElementById('btn-out-stage2');
                if (btn2) {
                    btn2.classList.remove('ring-2', 'ring-[#B4CED9]');
                }

                this.log(` TAHAP 2 (MASUK PENAMPUNGAN BLOK C): Truk ${tPlate} membawa kontainer [${cNo}] masuk ke Area Penampungan Sementara (Blok C) sambil menunggu pemeriksaan pabean...`, 'action');
                this.updateSopGuide('TAHAP 2: MASUK AREA PENAMPUNGAN (BLOK C)', ` Truk <b>${tPlate}</b> masuk ke <b>Area Penampungan Sementara (Blok C)</b>. RTG 05 menumpuk kontainer <b>${cNo}</b> menunggu pemeriksaan Bea Cukai...`, 'info');
                this.setDirectorAnimStatus(` Tahap 2: Truk ${tPlate} menunggu palang Gate In terbuka (>=80%) lalu RTG 05 menumpuk ${cNo} di Penampungan Blok C...`);

                const finishPenampungan = (preRes) => {
                    if (oc !== this.outboundCycle) return;
                    this.outboundAnimatingStage = 0;
                    this.setDirectorAnimStatus(null);
                    const s3dDone = this.getSim3D();
                    if (s3dDone) s3dDone.inTransitContainerNo = null;

                    const applyStage2Result = (res) => {
                        if (res && res.success && res.data) {
                            this.onDatabaseUpdated(res.data);
                            const updated = (res.data.outboundExports || []).find(o => o.container_no === cNo);
                            const slotCode = (updated && updated.yard_slot) ? updated.yard_slot : 'C1-1';
                            this.outboundData.yard_slot = slotCode;
                            if (s3dDone && typeof s3dDone.setActiveYardSlotCoords === 'function') {
                                s3dDone.setActiveYardSlotCoords(slotCode);
                            }

                            const badge1 = document.getElementById('ops-wms-c03-badge');
                            if (badge1) {
                                badge1.className = 'px-2.5 py-1 rounded-full text-[11px] font-black bg-amber-600 text-white border border-amber-500 shadow-sm';
                                badge1.innerText = ` Slot ${slotCode}: ${cNo} (Menunggu Pemeriksaan BC)`;
                            }
                            const posEl = document.getElementById('sec-card-sscc-out22-pos');
                            if (posEl) posEl.innerText = `Penampungan Yard - Slot ${slotCode} (Menunggu Pemeriksaan BC)`;
                        }
                    };

                    if (preRes) {
                        applyStage2Result(preRes);
                    } else {
                        fetch('api.php?action=advance_outbound_stage', {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json' },
                            body: JSON.stringify({ container_no: cNo, stage: 2, is_anomaly: false })
                        }).then(r => r.json()).then(applyStage2Result).catch(() => {});
                    }

                    const finalSlot = this.outboundData.yard_slot || 'C1-1';
                    this.log(` Kontainer ${cNo} tersimpan presisi di Lot WMS [${finalSlot}] (Blok C). Siap mengirim manifes PEB untuk pemeriksaan Bea Cukai.`, 'res');

                    const btn3 = document.getElementById('btn-out-stage3');
                    if (btn3) {
                        btn3.classList.remove('state-disabled');
                        btn3.classList.add('ring-2', 'ring-amber-400');
                    }

                    this.appendImmutableAuditRow(
                        'WMS Penampungan Blok C',
                        `Penampungan | ${cNo} (${finalSlot})`,
                        'INFO',
                        `TAHAP 2 (Masuk Penampungan Blok C): Kontainer ${cNo} (${exp}) ditempatkan presisi di Lot [${finalSlot}] sambil menunggu pemeriksaan Bea Cukai.`,
                        '0x88B2' + this.hex(4) + '...d41a' );

                    this.updateSopGuide('TAHAP 2 SELESAI: KONTAINER DI PENAMPUNGAN BLOK C', ` Kontainer <b>${cNo}</b> ditempatkan di Lot <b>${finalSlot}</b>. Klik <b>"3. Periksa"</b> untuk pemeriksaan Bea Cukai!`, 'warn');
                    this.showStageDirectorOverlay('OUTBOUND', 2);

                    const chkAuto = document.getElementById('chk-outbound-auto') || document.getElementById('chk-auto-outbound');
                    const isAuto = chkAuto ? chkAuto.checked : this.outboundState.auto;
                    if (isAuto && !fromModule) {
                        setTimeout(() => {
                            if (oc !== this.outboundCycle) return;
                            this.outboundStage3CustomsInspect(false);
                        }, 1800);
                    }
                };

                const s3d = this.getSim3D();
                const is3DVisible = !document.getElementById('page-3d')?.classList.contains('hidden');
                if (is3DVisible && s3d && typeof s3d.startOutboundStage4YardDropoff === 'function') {
                    // Allocate exact WMS Blok C slot from MySQL FIRST while holding inTransitContainerNo (zero ghost!)
                    s3d.inTransitContainerNo = String(cNo).toUpperCase();
                    s3d.setContainerLoaded(true, 'MECHANICAL');
                    if (s3d.yardPlacedContainerB) s3d.yardPlacedContainerB.visible = false;

                    fetch('api.php?action=advance_outbound_stage', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({ container_no: cNo, stage: 2, is_anomaly: false })
                    }).then(r => r.json()).then(preRes => {
                        if (oc !== this.outboundCycle) return;
                        if (!preRes || !preRes.success) {
                            s3d.inTransitContainerNo = null;
                            this.outboundAnimatingStage = 0;
                            this.setDirectorAnimStatus(null);
                            this.log(` Alokasi Lot Blok C ditolak: ${(preRes && preRes.message) || 'Yard penuh'}`, 'error');
                            return;
                        }
                        const allocatedSlot = preRes.yard_slot || 'C1-1';
                        this.outboundData.yard_slot = allocatedSlot;
                        // Keep INITIAL_DB_DATA updated while holding inTransitContainerNo so RTG drop swaps seamlessly on same frame (ZERO BLINK!)
                        if (preRes.data) {
                            window.INITIAL_DB_DATA = preRes.data;
                            if (s3d.initialized && typeof s3d.syncYardFromDatabase === 'function') {
                                s3d.syncYardFromDatabase(preRes.data.yardSlots || [], preRes.data.containers || [], cNo);
                            }
                        }
                        const kin = (typeof s3d.resolveYardSlotKinematics === 'function')
                            ? s3d.resolveYardSlotKinematics(allocatedSlot, 'C1-1')
                            : { rtgCode: 'RTG-04' };
                        this.setDirectorAnimStatus(` Tahap 2: Truk ${tPlate} melaju ke Lot ${allocatedSlot} (${kin.rtgCode}) untuk stacking Blok C...`);
                        s3d.startOutboundStage4YardDropoff(() => finishPenampungan(preRes), {
                            sealState: 'MECHANICAL',
                            slotCode: allocatedSlot,
                            containerNo: cNo
                        });
                    }).catch(() => {
                        s3d.inTransitContainerNo = null;
                        finishPenampungan(null);
                    });
                } else {
                    finishPenampungan(null);
                }
            },

            //  TAHAP 3 OUTBOUND: Kirim Manifes & Pemeriksaan oleh Petugas Bea Cukai (Terbit NPE / Clearance)
            outboundStage3CustomsInspect(fromModule) {
                if (this.outboundAnimatingStage === 3) return;
                this.cancelPendingCompletionReset();
                this.outboundCycle = (this.outboundCycle || 0) + 1;
                const oc = this.outboundCycle;
                this.outboundAnimatingStage = 3;
                this.switchScenarioMode('OUTBOUND');
                this.hideStageDirectorOverlay();
                this.setOutboundStep(2);

                const d = this.outboundData;
                const cNo = d.container_no || 'TGHU-876543-2';
                const exp = d.exporter || 'PT Nusantara Ekspor';
                const hs = d.hs_code || '8542.31.00';
                const wKg = Number(d.declared_weight_kg) || 22500;
                const eseal = d.eseal_id || 'SSCC-OUT-22';
                const tPlate = d.tms_truck || 'B 8888 XY';

                const btn3 = document.getElementById('btn-out-stage3');
                if (btn3) btn3.classList.remove('ring-2', 'ring-amber-400');
                const btnNpe = document.getElementById('btn-customs-req-npe-text');
                if (btnNpe) btnNpe.innerHTML = 'Memverifikasi PEB & Terbit NPE... <i class="fa-solid fa-circle-notch fa-spin ml-1"></i>';

                const s3d = this.getSim3D();
                if (s3d && s3d.yardPlacedContainerB) {
                    s3d.yardPlacedContainerB.visible = true;
                    s3d.setEsealLockState('MECHANICAL');
                }

                const reqPayload = {
                    endpoint: "POST /api/ceisa/v4/outbound-customs-inspect",
                    location: "BLOK_C_PENAMPUNGAN_PLB",
                    container_no: cNo,
                    eksportir: exp,
                    hs_code: hs,
                    declared_weight_kg: wKg,
                    requested_action: "VERIFY_MANIFEST_AND_INSPECT_CARGO" };

                this.log(` TAHAP 3 (KIRIM MANIFES & PEMERIKSAAN BEA CUKAI): Sistem mengirim data manifes ke Bea Cukai & petugas memeriksa barang [${cNo}] di Blok C...`, 'req', reqPayload);
                this.updateSopGuide('TAHAP 3: PEMERIKSAAN BEA CUKAI (BLOK C)', ` Sistem mengirim data manifes ke Bea Cukai. Petugas <b>3D Stickman Bea Cukai</b> memverifikasi dokumen & fisik barang pada <b>${cNo}</b>...`, 'info');
                this.setDirectorAnimStatus(` Tahap 3 (Third-Person POV): Petugas Bea Cukai berjalan memeriksa dokumen & barang ${cNo} di Penampungan...`);

                const finishInspection = () => {
                    if (oc !== this.outboundCycle) return;
                    this.outboundAnimatingStage = 0;
                    this.setDirectorAnimStatus(null);
                    fetch('api.php?action=advance_outbound_stage', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({ container_no: cNo, stage: 3, is_anomaly: false })
                    }).then(r => r.json()).then(res => {
                        if (res.success && res.data) {
                            this.onDatabaseUpdated(res.data);
                            const updated = (res.data.outboundExports || []).find(o => o.container_no === cNo);
                            if (updated && updated.npe_number) this.outboundData.npe_number = updated.npe_number;
                            this.outboundData.npe_status = (updated && updated.npe_status) || 'NPE_ISSUED';
                        }
                        if (fromModule && typeof selectCustomsDoc === 'function') {
                            selectCustomsDoc('OUT:' + cNo);
                            if (typeof switchApiConsoleTab === 'function') switchApiConsoleTab('res');
                        }
                    }).catch(() => {});

                    const npeNum = this.outboundData.npe_number && this.outboundData.npe_number !== '-' ? this.outboundData.npe_number
                        : ('NPE-20261016-00' + Math.floor(800 + Math.random() * 199) + '/KPU.01');
                    this.outboundData.npe_number = npeNum;
                    this.outboundData.npe_status = 'NPE_ISSUED';

                    if (btnNpe) btnNpe.innerHTML = `NPE Terbit (${npeNum})`;
                    if (fromModule) {
                        const tmsBanner = document.getElementById('customs-tms-banner');
                        const tmsBannerTitle = document.getElementById('customs-tms-banner-title');
                        const tmsBannerSub = document.getElementById('customs-tms-banner-sub');
                        const tmsBannerText = document.getElementById('customs-tms-banner-text');
                        if (tmsBannerTitle) tmsBannerTitle.innerText = `200 OK — ${npeNum} Diterbitkan Bea Cukai!`;
                        if (tmsBannerSub) tmsBannerSub.innerHTML = ` <strong>CEISA → ERP → WMS:</strong> NPE diteruskan ke ERP &amp; WMS. Lanjutkan penyegelan E-Seal <strong>${eseal}</strong> oleh Bea Cukai.`;
                        if (tmsBannerText) tmsBannerText.innerText = `NPE ${npeNum} aktif untuk ${cNo}`;
                        if (tmsBanner) tmsBanner.classList.remove('hidden');
                    }

                    this.updateQuadChecklistRow(
                        2,
                        'PASS',
                        `Pemeriksaan Bea Cukai: Manifes Sesuai & NPE Terbit (${npeNum}).`,
                        `Pemeriksaan Bea Cukai di Penampungan: Manifes ${cNo} Sesuai & ${npeNum} Diterbitkan.` );

                    const btn4 = document.getElementById('btn-out-stage4');
                    if (btn4) {
                        btn4.classList.remove('state-disabled');
                        btn4.classList.add('ring-2', 'ring-emerald-400');
                    }

                    this.appendImmutableAuditRow(
                        'Bea Cukai Inspection & NPE Clearance',
                        `${npeNum} | ${cNo}`,
                        'INFO',
                        `TAHAP 3 (Pemeriksaan Bea Cukai): Petugas Bea Cukai menyatakan dokumen & barang ${cNo} SESUAI manifes. NPE terbit (${npeNum}). Lanjut ke Tahap 4 penyegelan E-Seal ${eseal}.`,
                        '0x8D02' + this.hex(4) + '...c319' );

                    this.log(` TAHAP 3 SELESAI: Pemeriksaan Bea Cukai SESUAI & NPE [${npeNum}] terbit! Petugas Bea Cukai siap memasang & mengunci E-Seal ${eseal} (Tahap 4).`, 'res');
                    this.updateSopGuide('TAHAP 3 SELESAI: NPE TERBIT -> SIAP SEGEL E-SEAL', ` <b>${npeNum} terbit!</b> Klik <b>"4. Segel E-Seal"</b> agar petugas Bea Cukai memasang & mengunci E-Seal pada pintu kontainer.`, 'success');
                    this.showStageDirectorOverlay('OUTBOUND', 3);

                    const chkAuto = document.getElementById('chk-outbound-auto') || document.getElementById('chk-auto-outbound');
                    const isAuto = chkAuto ? chkAuto.checked : this.outboundState.auto;
                    if (isAuto && !fromModule) {
                        setTimeout(() => {
                            if (oc !== this.outboundCycle) return;
                            this.outboundStage4CustomsSeal(false);
                        }, 1600);
                    }
                };

                const is3DVisible = !document.getElementById('page-3d')?.classList.contains('hidden');
                if (is3DVisible && s3d && typeof s3d.playEsealInspectionAnimation === 'function') {
                    s3d.playEsealInspectionAnimation('YARD_B', finishInspection);
                } else {
                    setTimeout(finishInspection, 600);
                }
            },

            //  TAHAP 4 OUTBOUND: Penyegelan (E-Seal) oleh Bea Cukai (Stickman Memasang & Mengunci E-Seal)
            outboundStage4CustomsSeal(fromModule) {
                this.outboundStage3CustomsSeal(fromModule);
            },

            outboundStage3CustomsSeal(fromModule) {
                if (this.guidedHandoff && this.guidedHandoff.active) {
                    this.clearGuidedHandoff();
                    this.switchPage('3d');
                }
                if (this.outboundAnimatingStage === 4) return;
                this.cancelPendingCompletionReset();
                this.outboundCycle = (this.outboundCycle || 0) + 1;
                const oc = this.outboundCycle;
                this.outboundAnimatingStage = 4;
                this.switchScenarioMode('OUTBOUND');
                this.hideStageDirectorOverlay();
                this.setOutboundStep(3);

                const d = this.outboundData;
                const cNo = d.container_no || 'TGHU-876543-2';
                const eseal = d.eseal_id || 'SSCC-OUT-22';
                const tPlate = d.tms_truck || 'B 8888 XY';

                const btn4Dock = document.getElementById('btn-out-stage4');
                if (btn4Dock) btn4Dock.classList.remove('ring-2', 'ring-emerald-400');

                const btnNpe = document.getElementById('btn-customs-req-npe-text');
                if (btnNpe) btnNpe.innerHTML = 'Menyegel E-Seal BC... <i class="fa-solid fa-circle-notch fa-spin ml-1"></i>';

                if (typeof selectCustomsDoc === 'function') {
                    selectCustomsDoc('OUT:' + cNo);
                }
                if (typeof switchApiConsoleTab === 'function') {
                    switchApiConsoleTab('req');
                }

                const s3d = this.getSim3D();
                if (s3d && s3d.yardPlacedContainerB) {
                    s3d.yardPlacedContainerB.visible = true;
                    s3d.setEsealLockState('MECHANICAL');
                }

                this.log(` TAHAP 4 (PENYEGELAN E-SEAL JT701 OLEH BEA CUKAI): Petugas 3D Stickman Bea Cukai membawa perangkat Jointech JT701 untuk dipasang ke pintu belakang [${cNo}]...`, 'action');
                this.updateSopGuide('TAHAP 4: PASANG & KLIK E-SEAL JT701 BEA CUKAI', ` <b>Animasi Third-Person Stickman:</b> Petugas Bea Cukai memasang <b>Jointech JT701 (${eseal})</b> di pintu belakang <b>${cNo}</b>. Saat kamera close-up, <b>klik E-Seal JT701</b> untuk mengunci!`, 'info');
                this.setDirectorAnimStatus(` Tahap 4 (Stickman Macro POV): Petugas memasang E-Seal JT701 pada ${cNo} — siapkan klik untuk mengunci segel...`);

                const finishCustomsSealAndPromptSlot = () => {
                    if (oc !== this.outboundCycle) return;
                    this.outboundAnimatingStage = 0;
                    this.setDirectorAnimStatus(null);
                    if (this.outboundState.isTampered) {
                        this.outboundSimulateTamper();
                        return;
                    }

                    this.outboundState.isSealedByCustoms = true;

                    // Persist Stage 4 (Bea Cukai Sealed E-Seal LOCKED) to MySQL Database
                    fetch('api.php?action=advance_outbound_stage', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({ container_no: cNo, stage: 4, seal_action: true, is_tampered: false, is_anomaly: false })
                    }).then(r => r.json()).then(res => {
                        if (res.success && res.data) {
                            this.onDatabaseUpdated(res.data);
                            const updated = (res.data.outboundExports || []).find(o => o.container_no === cNo);
                            if (updated && updated.npe_number) {
                                this.outboundData.npe_number = updated.npe_number;
                            }
                            this.outboundData.eseal_status = 'ACTIVE & LOCKED';
                        }
                    }).catch(() => {});

                    const npeNum = this.outboundData.npe_number || ('NPE-20261016-00' + Math.floor(800 + Math.random() * 199) + '/KPU.01');
                    const resPayload = {
                        status: 200,
                        message: "200 OK - E-Seal Resmi Dipasang & Dikunci Bea Cukai (ACTIVE & LOCKED)",
                        container_no: cNo,
                        npe_number: npeNum,
                        eseal_id: eseal,
                        seal_authority: "LOCKED_BY_BEA_CUKAI" };

                    this.log(` TAHAP 4 SELESAI: Petugas Bea Cukai telah MEMASANG & MENGUNCI E-Seal [${eseal}] pada ${cNo}! Siap cek slot kapal sebelum pemuatan.`, 'res', resPayload);

                    if (s3d) {
                        s3d.setEsealLockState('LOCKED');
                        if (typeof s3d.playSoundEffect === 'function') s3d.playSoundEffect('ting');
                    }

                    if (this.ui.sensorText) {
                        this.ui.sensorText.innerHTML = '<span class="w-2 h-2 rounded-full bg-emerald-500 inline-block shadow-[0_0_5px_#10b981]"></span> SEALED BY BEA CUKAI';
                        this.ui.sensorText.className = 'font-bold text-[#1F6B48] flex items-center gap-1.5 mt-0.5';
                    }
                    this.setLockView('emerald', 'DIKUNCI BEA CUKAI (SEALED)', `Segel ${eseal} (${cNo}) telah dipasang & dikunci resmi oleh Bea Cukai (${npeNum}).`);

                    this.updateQuadChecklistRow(
                        3,
                        'PASS',
                        `Segel Bea Cukai: E-Seal ${eseal} resmi DIPASANG & DIKUNCI (SEALED) oleh Bea Cukai.`,
                        `Segel E-Seal ${eseal} (${cNo}) resmi DIPASANG & DIKUNCI oleh Otoritas Bea Cukai.` );

                    const hudBadge = document.getElementById('outbound-hud-status-badge');
                    if (hudBadge) {
                        hudBadge.className = 'text-[11px] font-mono font-bold text-amber-300 truncate';
                        hudBadge.innerText = ' E-SEAL DIKUNCI BC';
                    }

                    if (typeof switchApiConsoleTab === 'function') {
                        switchApiConsoleTab('res');
                    }
                    if (btnNpe) btnNpe.innerHTML = 'Disetujui & Disegel BC (200 OK)';
                    const tmsBanner = document.getElementById('customs-tms-banner');
                    const tmsBannerTitle = document.getElementById('customs-tms-banner-title');
                    const tmsBannerSub = document.getElementById('customs-tms-banner-sub');
                    const tmsBannerText = document.getElementById('customs-tms-banner-text');
                    if (tmsBannerTitle) tmsBannerTitle.innerText = `200 OK — E-Seal Dikunci & ${npeNum} Aktif!`;
                    if (tmsBannerSub) tmsBannerSub.innerHTML = ` <strong>CEISA → ERP → WMS:</strong> Clearance &amp; E-Seal <strong>${eseal}</strong> (${cNo}) tersinkron ke ERP &amp; WMS untuk otorisasi slot kapal &amp; penugasan TMS.`;
                    if (tmsBannerText) tmsBannerText.innerText = `Bea Cukai Sealed: Kontainer ${cNo} (${eseal}) siap cek slot kapal`;
                    if (tmsBanner) tmsBanner.classList.remove('hidden');

                    const btn5Dock = document.getElementById('btn-out-stage5');
                    if (btn5Dock) {
                        btn5Dock.classList.remove('state-disabled');
                        btn5Dock.classList.add('ring-2', 'ring-teal-400');
                    }

                    this.appendImmutableAuditRow(
                        'Otoritas Bea Cukai (E-Seal Locking)',
                        `${npeNum} | ${eseal}`,
                        'INFO',
                        `TAHAP 4 (Penyegelan E-Seal): Petugas Bea Cukai memasang & MENGUNCI E-Seal ${eseal} pada kontainer ${cNo} [ACTIVE & LOCKED] agar tidak dibuka ilegal hingga negara tujuan.`,
                        '0x99C4' + this.hex(4) + '...e77b' );

                    this.updateSopGuide('TAHAP 4 SELESAI: E-SEAL DIKUNCI BC -> CEK SLOT KAPAL', ` <b>E-Seal ${eseal} dikunci Bea Cukai!</b> Klik <b>"5. Slot/Muat"</b> untuk memeriksa ketersediaan slot kapal (anti manipulasi) &amp; pemuatan STS Crane.`, 'success');
                    this.showStageDirectorOverlay('OUTBOUND', 4);

                    const chkAuto = document.getElementById('chk-outbound-auto') || document.getElementById('chk-auto-outbound');
                    const isAuto = chkAuto ? chkAuto.checked : this.outboundState.auto;
                    if (!fromModule) {
                        if (isAuto) {
                            setTimeout(() => {
                                if (oc !== this.outboundCycle) return;
                                if (!this.outboundState.isTampered) {
                                    this.outboundStage4ValidateVesselSlot(false);
                                }
                            }, 1600);
                        } else if (!this.outboundState.isTampered && typeof this.openVesselSlotPickerModal === 'function') {
                            // Buka Pop-Up Cek Ketersediaan Slot Kapal tepat setelah Stickman Bea Cukai selesai mengunci E-Seal!
                            this.openVesselSlotPickerModal();
                        }
                    }
                };

                const chkAutoNow = document.getElementById('chk-outbound-auto') || document.getElementById('chk-auto-outbound');
                const isAutoRunNow = chkAutoNow ? chkAutoNow.checked : this.outboundState.auto;
                const is3DVisible = !document.getElementById('page-3d')?.classList.contains('hidden');
                // CRITICAL FIX: Never wait for hidden 3D E-Seal click when triggered from Security/Customs page (fromModule or hidden #page-3d)
                if (is3DVisible && !fromModule && s3d && typeof s3d.playEsealSealActionAnimation === 'function') {
                    s3d.playEsealSealActionAnimation('YARD_B', 'LOCKED', finishCustomsSealAndPromptSlot, { interactiveClick: !isAutoRunNow });
                } else {
                    setTimeout(finishCustomsSealAndPromptSlot, 500);
                }
            },

            //  TAHAP 5A OUTBOUND: Validasi Ketersediaan Slot di Kapal (Anti Permainan Slot Bawah Tangan)
            outboundStage4ValidateVesselSlot(fromModule) {
                if (this.outboundState.isTampered) {
                    this.log(' Tidak dapat memvalidasi slot kapal: Segel E-Seal berstatus TAMPERED (HOLD - ALERT)! Pulihkan segel terlebih dahulu.', 'warn');
                    return;
                }
                this.switchScenarioMode('OUTBOUND');
                this.setOutboundStep(4);

                const d = this.outboundData;
                const cNo = d.container_no || 'TGHU-876543-2';
                const eseal = d.eseal_id || 'SSCC-OUT-22';
                const vessel = d.vessel_name || 'MV Meratus Jakarta';
                const slotId = this.outboundState.selectedVesselSlot || 'BAY2-S3';

                const s3d = this.getSim3D();
                if (s3d) {
                    s3d.setCameraPreset('SHIP', false);
                    if (typeof s3d.playSoundEffect === 'function') s3d.playSoundEffect('ting');
                }

                this.outboundState.isVesselSlotValidated = true;
                this.selectVesselSlot(slotId);

                this.updateQuadChecklistRow(
                    4,
                    'PASS',
                    `Slot Kapal [${slotId}]: TERSEDIA (Available) & Terkunci untuk ${cNo}.`,
                    `Ketersediaan Slot Kapal ${vessel} [${slotId}] Terverifikasi Kosong (Anti Permainan Slot Bawah Tangan).` );

                const hudBadge = document.getElementById('outbound-hud-status-badge');
                if (hudBadge) {
                    hudBadge.className = 'text-[11px] font-mono font-bold text-emerald-300 truncate';
                    hudBadge.innerText = `SLOT ${slotId} SIAP`;
                }

                fetch('api.php?action=advance_outbound_stage', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ container_no: cNo, stage: 4, seal_action: true, vessel_slot: slotId })
                }).then(r => r.json()).then(res => {
                    if (res.success && res.data) {
                        this.onDatabaseUpdated(res.data);
                    }
                }).catch(() => {});

                this.appendImmutableAuditRow(
                    'Vessel Stowage & Slot Transparency System',
                    `${vessel} | Slot ${slotId}`,
                    'INFO',
                    `TAHAP 5A (Cek Slot Kapal): Ketersediaan slot palka [${slotId}] pada kapal ${vessel} terverifikasi KOSONG & dialokasikan transparan untuk kontainer ${cNo} (Segel ${eseal} LOCKED).`,
                    '0xB410' + this.hex(4) + '...91ef' );

                this.log(` VALIDASI SLOT KAPAL: Syarat Ganda Terpenuhi -> (1) Segel ${eseal} == LOCKED BY BEA CUKAI & (2) Slot Kapal [${slotId}] == TERSEDIA di ${vessel}.`, 'res');
                this.updateSopGuide('SLOT KAPAL TERVERIFIKASI -> SIAP MUAT STS CRANE', ` Slot palka <b>[${slotId}]</b> di kapal <b>${vessel}</b> terverifikasi kosong &amp; transparan! Klik <b>"Muat ke Kapal via STS Crane 02"</b>.`, 'warn');
                this.showStageDirectorOverlay('OUTBOUND', 4);

                const chkAuto = document.getElementById('chk-outbound-auto') || document.getElementById('chk-auto-outbound');
                const isAuto = chkAuto ? chkAuto.checked : this.outboundState.auto;
                if (isAuto && !fromModule) {
                    setTimeout(() => {
                        this.outboundStage5LoadToShip(false);
                    }, 1800);
                }
            },

            // Alias kompatibilitas untuk tombol di halaman lain (Customs / Security / Operasional)
            outboundStage2RequestNPE(fromModule) {
                if (this.guidedHandoff && this.guidedHandoff.active) {
                    this.clearGuidedHandoff();
                    this.switchPage('3d');
                }
                this.outboundStage3CustomsInspect(fromModule);
            },
            outboundStage3GateInValidation(fromModule) {
                if (fromModule) {
                    // Navigate cleanly to Security Audit without regressing current_stage backwards to 2
                    this.switchPage('security');
                    return;
                }
                const currStg = Number((this.outboundData && this.outboundData.current_stage) || 0);
                if (currStg < 2) {
                    this.outboundStage2YardPenampungan(false);
                } else {
                    this.outboundStage3CustomsSeal(false);
                }
            },
            outboundStage4YardDropoff() {
                this.outboundStage4ValidateVesselSlot(false);
            },
            completeOutboundStage4WMSUpdate() {
                this.outboundStage4ValidateVesselSlot(true);
            },

            // Helper untuk mengupdate baris checklist di HUD 3D & Halaman Security Audit
            updateQuadChecklistRow(idx, status, textHud, textSec) {
                const hudRow = document.getElementById('hud-chk-' + idx);
                const hudIcon = document.getElementById('hud-chk-' + idx + '-icon');
                const hudText = document.getElementById('hud-chk-' + idx + '-text');

                const secRow = document.getElementById('sec-chk-' + idx);
                const secIcon = document.getElementById('sec-chk-' + idx + '-icon');
                const secDesc = document.getElementById('sec-chk-' + idx + '-desc');

                if (status === 'PASS') {
                    if (hudRow) hudRow.className = 'p-1.5 rounded-lg bg-emerald-950/70 border border-emerald-500/60 flex items-center gap-2 text-emerald-200 transition-all';
                    if (hudIcon) {
                        hudIcon.className = 'w-5 h-5 rounded bg-emerald-500 text-slate-950 font-mono text-[11px] font-black flex items-center justify-center shrink-0 whitespace-nowrap';
                        hudIcon.innerText = '';
                    }
                    if (hudText) hudText.innerText = textHud;

                    if (secRow) secRow.className = 'p-3.5 rounded-xl bg-emerald-950/60 border border-emerald-500/60 flex items-center gap-3 transition-all';
                    if (secIcon) {
                        secIcon.className = 'px-2 h-7 rounded-lg bg-emerald-500 text-slate-950 font-mono font-black flex items-center justify-center shrink-0 whitespace-nowrap';
                        secIcon.innerText = '';
                    }
                    if (secDesc) {
                        secDesc.className = 'text-[11px] text-emerald-300 font-semibold';
                        secDesc.innerText = textSec || textHud;
                    }
                } else if (status === 'FAIL') {
                    if (hudRow) hudRow.className = 'p-1.5 rounded-lg bg-rose-950/90 border border-rose-500 flex items-center gap-2 text-rose-200  transition-all';
                    if (hudIcon) {
                        hudIcon.className = 'w-5 h-5 rounded bg-rose-600 text-white font-mono text-[11px] font-black flex items-center justify-center shrink-0 whitespace-nowrap';
                        hudIcon.innerText = '×';
                    }
                    if (hudText) hudText.innerText = textHud;

                    if (secRow) secRow.className = 'p-3.5 rounded-xl bg-rose-950/80 border-2 border-rose-500 flex items-center gap-3  transition-all';
                    if (secIcon) {
                        secIcon.className = 'px-2 h-7 rounded-lg bg-rose-600 text-white font-mono font-black flex items-center justify-center shrink-0 whitespace-nowrap';
                        secIcon.innerText = '×';
                    }
                    if (secDesc) {
                        secDesc.className = 'text-[11px] text-rose-300 font-bold';
                        secDesc.innerText = textSec || textHud;
                    }
                } else {
                    if (hudRow) hudRow.className = 'p-1.5 rounded-lg bg-[#FBF9F5] border border-[#DDD5C5] text-[#1F1D1A] flex items-center gap-2 text-slate-400 transition-all';
                    if (hudIcon) {
                        hudIcon.className = 'w-5 h-5 rounded bg-[#EFE9DE] text-slate-400 font-mono text-[11px] font-bold flex items-center justify-center shrink-0 whitespace-nowrap';
                        hudIcon.innerText = String(idx);
                    }
                    if (hudText) hudText.innerText = textHud;

                    if (secRow) secRow.className = 'p-3.5 rounded-xl bg-[#FBF9F5] border border-[#DDD5C5] text-[#1F1D1A] flex items-center gap-3 transition-all';
                    if (secIcon) {
                        secIcon.className = 'px-2 h-7 rounded-lg bg-[#EFE9DE] text-slate-400 font-mono font-black flex items-center justify-center shrink-0 whitespace-nowrap';
                        secIcon.innerText = String(idx);
                    }
                    if (secDesc) {
                        secDesc.className = 'text-[11px] text-slate-400';
                        secDesc.innerText = textSec || textHud;
                    }
                }
            },

            //  Skenario Intervensi Dosen: Simulate Tamper / Potong Kabel E-Seal (Tahap 4)
            outboundSimulateTamper() {
                if (this.guidedHandoff && this.guidedHandoff.active) {
                    this.clearGuidedHandoff();
                    this.switchPage('3d');
                }
                this.switchScenarioMode('OUTBOUND');
                this.outboundState.isTampered = true;
                this.setOutboundStep(3, 'error');

                const d = this.outboundData;
                const cNo = d.container_no || 'TGHU-876543-2';
                const tPlate = d.tms_truck || 'B 8888 XY';
                const eseal = d.eseal_id || 'SSCC-OUT-22';
                const slotId = this.outboundState.selectedVesselSlot || 'BAY2-S3';

                const hudOverlay = document.getElementById('outbound-hud-overlay');
                if (hudOverlay) hudOverlay.classList.remove('hidden');

                // Persist Tamper to MySQL Database
                fetch('api.php?action=advance_outbound_stage', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ container_no: cNo, stage: 4, is_tampered: true })
                }).then(r => r.json()).then(res => { if (res.success && res.data) this.onDatabaseUpdated(res.data); }).catch(() => {});

                this.updateQuadChecklistRow(1, 'PASS', `Portal Scanner Gate-In: Manifes & Fisik ${cNo} Cocok.`);
                this.updateQuadChecklistRow(2, 'PASS', 'Pemeriksaan Bea Cukai: Dokumen Manifes Terdaftar.');
                this.updateQuadChecklistRow(
                    3,
                    'FAIL',
                    `ALERT: Segel E-Seal ${eseal} (${cNo}) RUSAK / TERPOTONG PAKSA (TAMPERED)! Pemuatan Diblokir!`,
                    ` CRITICAL ALERT: Segel E-Seal ${eseal} (${cNo}) TERPOTONG PAKSA (Tampered)! Pemuatan ke kapal diblokir!` );
                this.updateQuadChecklistRow(4, 'WAIT', `Slot Kapal [${slotId}]: Ditangguhkan karena Tamper Alert.`);

                const s3d = this.getSim3D();
                this.hideStageDirectorOverlay();
                this.setDirectorAnimStatus(` Sabotase E-Seal ${eseal} (${cNo}) — Mengaktifkan Alarm Keamanan...`);
                if (s3d && typeof s3d.playEsealTamperCutAnimation === 'function') {
                    if (s3d.yardPlacedContainerB) s3d.yardPlacedContainerB.visible = true;
                    s3d.playEsealTamperCutAnimation('YARD_B', () => {
                        this.setDirectorAnimStatus(null);
                        this.showStageDirectorOverlay('OUTBOUND', 4);
                    });
                } else {
                    this.setDirectorAnimStatus(null);
                    if (s3d && typeof s3d.triggerGate01TamperAlarm === 'function') s3d.triggerGate01TamperAlarm(true);
                    this.showStageDirectorOverlay('OUTBOUND', 4);
                }

                const hudBadge = document.getElementById('outbound-hud-status-badge');
                if (hudBadge) {
                    hudBadge.className = 'px-2 py-0.5 rounded text-[11px] font-mono font-bold bg-rose-600 text-white border border-rose-400 ';
                    hudBadge.innerText = ' HOLD - ALERT (SEGEL RUSAK)';
                }

                const secDot = document.getElementById('sec-outbound-gate-dot');
                const secText = document.getElementById('sec-outbound-gate-text');
                if (secDot) secDot.className = 'w-3 h-3 rounded-full bg-rose-500 ';
                if (secText) {
                    secText.className = 'font-bold text-rose-400';
                    secText.innerText = ` STATUS OUTBOUND: HOLD - ALERT! Kabel E-Seal ${eseal} (${cNo}) terpotong! Pemuatan ke kapal diblokir & sirine berbunyi!`;
                }

                const cardOut = document.getElementById('sec-card-sscc-out22');
                const cardBadge = document.getElementById('sec-card-sscc-out22-badge');
                const cardFoot = document.getElementById('sec-card-sscc-out22-foot');
                if (cardOut) cardOut.className = 'bg-rose-50/90 p-4 rounded-xl border-2 border-rose-600 flex flex-col justify-between transition shadow-md ';
                if (cardBadge) {
                    cardBadge.className = 'inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-bold bg-rose-600 text-white shadow-sm';
                    cardBadge.innerHTML = '<i class="fa-solid fa-triangle-exclamation text-[11px]"></i><span>HOLD - ALERT</span>';
                }
                if (cardFoot) {
                    cardFoot.className = 'text-rose-600 font-black';
                    cardFoot.innerText = ' TAMPERED / KABEL PUTUS';
                }

                const btnRes1 = document.getElementById('btn-out-restore');
                const btnRes2 = document.getElementById('btn-sec-restore');
                if (btnRes1) btnRes1.classList.remove('hidden');
                if (btnRes2) btnRes2.classList.remove('hidden');

                this.setLockView('rose', 'HOLD - ALERT (TAMPER)', `Kabel E-Seal ${eseal} (${cNo}) dipotong paksa! Pemuatan ke kapal diblokir.`);
                if (this.ui.gateStatus) {
                    this.ui.gateStatus.innerText = 'HOLD - ALERT (DIBLOKIR)';
                    this.ui.gateStatus.className = 'text-[11px] font-extrabold text-rose-500 uppercase blink-slow';
                }

                this.appendImmutableAuditRow(
                    'IoT E-Seal Tamper Sensor',
                    `${eseal} | Truk ${tPlate}`,
                    'CRITICAL',
                    `INTERVENSI SABOTASE: Kabel E-Seal ${eseal} pada kontainer ${cNo} terdeteksi dipotong paksa! Status berubah menjadi [HOLD - ALERT] & pemuatan ke kapal diblokir.`,
                    '0xDEAD' + this.hex(4) + '...f001' );

                this.log(` INTERVENSI SABOTASE: Kabel E-Seal ${eseal} (${cNo}) dipotong! Sirine berbunyi & pemuatan ke kapal diblokir [HOLD - ALERT]!`, 'error');
                this.updateSopGuide(' INTERVENSI: TAMPER TERDETEKSI!', ` <b>Kabel E-Seal ${eseal} (${cNo}) Terpotong!</b> Kontainer tidak diizinkan naik ke kapal (<b>HOLD - ALERT</b>). Klik <b>"Pulihkan Segel"</b> untuk menyegel ulang oleh Bea Cukai.`, 'error');
            },

            outboundRestoreTamper() {
                if (this.guidedHandoff && this.guidedHandoff.active) {
                    this.clearGuidedHandoff();
                    this.switchPage('3d');
                }
                this.outboundState.isTampered = false;
                this.outboundState.isSealedByCustoms = true;
                this.setOutboundStep(3);

                const d = this.outboundData;
                const cNo = d.container_no || 'TGHU-876543-2';
                const eseal = d.eseal_id || 'SSCC-OUT-22';

                // Persist Restore to MySQL Database
                fetch('api.php?action=advance_outbound_stage', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ container_no: cNo, stage: 4, seal_action: true, is_tampered: false, is_anomaly: false })
                }).then(r => r.json()).then(res => { if (res.success && res.data) this.onDatabaseUpdated(res.data); }).catch(() => {});

                const s3d = this.getSim3D();
                this.hideStageDirectorOverlay();
                this.setDirectorAnimStatus(` Memulihkan & menyegel ulang E-Seal ${eseal} (${cNo}) di Blok C...`);
                const is3DVisible = !document.getElementById('page-3d')?.classList.contains('hidden');
                if (is3DVisible && s3d && typeof s3d.playEsealSealActionAnimation === 'function') {
                    if (s3d.yardPlacedContainerB) s3d.yardPlacedContainerB.visible = true;
                    s3d.triggerGate01TamperAlarm(false);
                    s3d.playEsealSealActionAnimation('YARD_B', 'LOCKED', () => {
                        this.setDirectorAnimStatus(null);
                        this.showStageDirectorOverlay('OUTBOUND', 4);
                    });
                } else {
                    this.setDirectorAnimStatus(null);
                    if (s3d) {
                        s3d.triggerGate01TamperAlarm(false);
                        s3d.setEsealLockState('LOCKED');
                        s3d.playSoundEffect('ting');
                    }
                    this.showStageDirectorOverlay('OUTBOUND', 4);
                }

                this.updateQuadChecklistRow(
                    3,
                    'PASS',
                    `Segel Bea Cukai: E-Seal ${eseal} Aman (Disegel Ulang oleh Bea Cukai).`,
                    `E-Seal ${eseal} (${cNo}) Aman (Telah diinspeksi & dikunci ulang oleh petugas Bea Cukai).` );

                const hudBadge = document.getElementById('outbound-hud-status-badge');
                if (hudBadge) {
                    hudBadge.className = 'px-2 py-0.5 rounded text-[11px] font-mono font-bold bg-emerald-500/30 text-emerald-300 border border-emerald-400';
                    hudBadge.innerText = 'SEGEL PULIH (LOCKED BY BC)';
                }

                // Clear flashing tamper banner on Security Audit page
                const secDot = document.getElementById('sec-outbound-gate-dot');
                const secText = document.getElementById('sec-outbound-gate-text');
                if (secDot) secDot.className = 'w-3 h-3 rounded-full bg-emerald-500';
                if (secText) {
                    secText.className = 'font-bold text-[#1F6B48]';
                    secText.innerText = `STATUS OUTBOUND AMAN: Segel E-Seal ${eseal} (${cNo}) telah dipulihkan & dikunci ulang Bea Cukai.`;
                }

                const btnRes2 = document.getElementById('btn-sec-restore');
                if (btnRes2) btnRes2.classList.add('hidden');

                const cardOut = document.getElementById('sec-card-sscc-out22');
                const cardBadge = document.getElementById('sec-card-sscc-out22-badge');
                const cardFoot = document.getElementById('sec-card-sscc-out22-foot');
                if (cardOut) cardOut.className = 'bg-emerald-50/60 p-4 rounded-xl border-2 border-emerald-500 flex flex-col justify-between transition shadow-sm';
                if (cardBadge) {
                    cardBadge.className = 'inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-600 text-white shadow-sm';
                    cardBadge.innerHTML = '<i class="fa-solid fa-lock text-[11px]"></i><span>SEALED BY BC</span>';
                }
                if (cardFoot) {
                    cardFoot.className = 'text-emerald-700 font-black';
                    cardFoot.innerText = ' INTEGRITAS AMAN';
                }

                this.setLockView('emerald', 'DIKUNCI BEA CUKAI (SEALED)', `Segel ${eseal} (${cNo}) telah dikunci ulang oleh Bea Cukai.`);
                this.log(` Segel E-Seal ${eseal} (${cNo}) telah diperiksa & dikunci ulang oleh petugas Bea Cukai.`, 'info');
                this.updateSopGuide('SEGEL DIPULIHKAN BEA CUKAI', ` Segel E-Seal ${eseal} (${cNo}) kembali terkunci aman. Klik <b>"4. Cek Slot Kapal"</b> untuk melanjutkan.`, 'success');
            },

            //  TAHAP 5B OUTBOUND: Cek Slot Kapal (jika belum) + Pemuatan ke Kapal via STS Crane
            outboundStage5LoadToShip(enforceSlotPicker = false) {
                if (this.outboundAnimatingStage === 5) return;
                if (this.outboundState.isTampered) {
                    this.log(' Pemuatan Ditolak: Segel E-Seal masih berstatus TAMPERED! Pulihkan segel terlebih dahulu.', 'warn');
                    return;
                }
                const currStage = Number((this.outboundData && this.outboundData.current_stage) || 0);
                const sealUpper = String((this.outboundData && this.outboundData.eseal_status) || '').toUpperCase();
                const isSealed = this.outboundState.isSealedByCustoms || (currStage >= 4 && sealUpper.includes('LOCKED') && !sealUpper.includes('UNSEAL'));
                if (!isSealed) {
                    this.log(' Pemuatan Ditolak: Kontainer wajib disegel Bea Cukai (Tahap 4) terlebih dahulu sebelum dimuat ke kapal!', 'warn');
                    this.updateSopGuide('TAHAP 5 DITOLAK: BELUM DISEGEL BC', ' Selesaikan <b>Tahap 4 (Penyegelan E-Seal oleh Bea Cukai)</b> terlebih dahulu sebelum memuat kontainer ke kapal.', 'warn');
                    return;
                }
                if (enforceSlotPicker && !this.outboundState.isVesselSlotValidated && typeof this.openVesselSlotPickerModal === 'function') {
                    this.openVesselSlotPickerModal();
                    return;
                }
                const outCNoCheck = (this.outboundData && this.outboundData.container_no) || '';
                if (outCNoCheck) {
                    const erpOutCheck = this.getContainerErpBilling(outCNoCheck);
                    if (erpOutCheck.isBlocked) {
                        const invNo = erpOutCheck.invoice ? erpOutCheck.invoice.invoice_no : outCNoCheck;
                        const tot = erpOutCheck.invoice ? Number(erpOutCheck.invoice.total_idr || 0).toLocaleString('id-ID') : '0';
                        this.log(` [ERP → WMS] Pemuatan kapal ditahan (ERP_INVOICE_UNPAID): Invoice ${invNo} (Rp ${tot}) belum lunas.`, 'warn');
                        this.updateSopGuide('TAHAP 5 DITAHAN: ERP UNPAID', ` Mode <b>Wajib Lunas ERP</b> aktif. Lunasi Invoice <b>${invNo}</b> (Rp ${tot}) terlebih dahulu lewat tombol 1-klik di kartu 3D.`, 'warn');
                        this.showStageDirectorOverlay('OUTBOUND', 4);
                        return;
                    }
                }
                this.cancelPendingCompletionReset();
                this.outboundCycle = (this.outboundCycle || 0) + 1;
                const oc = this.outboundCycle;
                this.outboundAnimatingStage = 5;
                this.switchScenarioMode('OUTBOUND');
                this.hideStageDirectorOverlay();
                this.setOutboundStep(4);

                const d = this.outboundData;
                const cNo = d.container_no || 'TGHU-876543-2';
                const vessel = d.vessel_name || 'MV Meratus Jakarta';
                const slotId = this.outboundState.selectedVesselSlot || 'BAY2-S3';

                const btn5 = document.getElementById('btn-out-stage5');
                if (btn5) btn5.classList.remove('ring-2', 'ring-rose-400', 'ring-teal-400');

                const s3d = this.getSim3D();
                const ySlot = (d.yard_slot && d.yard_slot !== '-' && !String(d.yard_slot).startsWith('KAPAL')) ? d.yard_slot : 'C1-1';
                const rtgLabel = (s3d && typeof s3d.resolveYardSlotKinematics === 'function')
                    ? s3d.resolveYardSlotKinematics(ySlot, 'C1-1').rtgCode
                    : 'RTG Crane';

                this.setDirectorAnimStatus(` Tahap 5: ${rtgLabel} (${ySlot}) & STS-02 memuat ${cNo} ke Slot [${slotId}] kapal ${vessel}...`);
                this.log(` TAHAP 5 (CRANE MUAT KE KAPAL): Truk INTERNAL_YARD & ${rtgLabel} mengambil ${cNo} dari [${ySlot}] menuju STS-02 untuk dimuat ke Slot Kapal [${slotId}] (${vessel})...`, 'action');
                this.updateSopGuide('TAHAP 5: CRANE MUAT KE SLOT KAPAL', ` <b>${rtgLabel}</b> memuat kontainer <b>${cNo}</b> dari Lot <b>${ySlot}</b> ke truk internal menuju <b>STS-02</b>, lalu diangkat presisi ke <b>Slot Kapal [${slotId}]</b> pada <b>${vessel}</b>!`, 'info');

                const is3DVisible = !document.getElementById('page-3d')?.classList.contains('hidden');
                if (is3DVisible && s3d && typeof s3d.startOutboundStage5ShipLoading === 'function') {
                    s3d.startOutboundStage5ShipLoading(() => {
                        if (oc !== this.outboundCycle) return;
                        this.outboundAnimatingStage = 0;
                        this.setDirectorAnimStatus(null);
                        this.completeOutboundStage5Shipped();
                    }, {
                        yardSlotCode: ySlot,
                        vesselSlotCode: slotId,
                        containerNo: cNo
                    });
                } else {
                    this.outboundAnimatingStage = 0;
                    this.setDirectorAnimStatus(null);
                    this.completeOutboundStage5Shipped();
                }
            },

            resetSimulationDisplayAfterCompletion(flow, containerNo, summaryText) {
                this.cancelPendingCompletionReset();
                const toast = document.getElementById('sim-completion-toast');
                const toastTxt = document.getElementById('sim-completion-toast-text');
                if (toast && toastTxt) {
                    toastTxt.innerText = summaryText || `Simulasi ${containerNo} selesai & tersimpan di Database.`;
                    toast.classList.remove('hidden');
                }

                this._completionResetTimer = setTimeout(() => {
                    this._completionResetTimer = null;
                    const s3d = this.getSim3D();
                    if (s3d && typeof s3d.resetSceneToStandby === 'function') {
                        s3d.resetSceneToStandby();
                    }
                    if (typeof this.hideStageDirectorOverlay === 'function') {
                        this.hideStageDirectorOverlay();
                    }
                    const compCard = document.getElementById('inb-completion-summary-card');
                    if (compCard) compCard.classList.add('hidden');

                    const dwell = document.getElementById('cctv-dwelling');
                    if (dwell) dwell.innerText = '00:00:00';
                    if (this.ui && this.ui.gateStatus) {
                        this.ui.gateStatus.innerText = 'STANDBY';
                        this.ui.gateStatus.className = 'px-1.5 py-0.5 rounded bg-[#FBF9F5]/[0.05] border border-white/[0.08] text-[11px] font-mono font-semibold uppercase text-amber-300 shrink-0';
                    }

                    if (String(flow).toUpperCase() === 'OUTBOUND') {
                        this.outboundState.isTampered = false;
                        this.outboundState.isSealedByCustoms = false;
                        this.outboundState.isVesselSlotValidated = false;
                        this.setOutboundStep(-1);
                        ['btn-out-stage1', 'btn-out-stage2', 'btn-out-stage3', 'btn-out-stage4', 'btn-out-stage5'].forEach(id => {
                            const b = document.getElementById(id);
                            if (b) b.classList.remove('ring-2', 'ring-[#B4CED9]', 'ring-amber-400', 'ring-emerald-400', 'ring-teal-400', 'ring-rose-400');
                        });
                        const db = window.INITIAL_DB_DATA || {};
                        const outbounds = db.outboundExports || [];
                        const nextPending = outbounds.find(o => o.container_no !== containerNo && Number(o.current_stage || 0) < 5);
                        if (nextPending) {
                            this.applyOutboundContainerToHud(nextPending);
                        }
                    } else {
                        this.resetCurrentInboundStateOnly();
                        this.setStep(-1);
                        const db = window.INITIAL_DB_DATA || {};
                        const inbounds = db.inboundManifest || [];
                        const nextPending = inbounds.find(i => i.container_no !== containerNo && Number(i.current_stage || 0) < 5);
                        if (nextPending) {
                            this.applyInboundContainerToHud(nextPending);
                        }
                    }
                    if (typeof this.syncDatabaseState === 'function') {
                        this.syncDatabaseState();
                    }
                    this.log(` Panggung simulasi 3D di-reset ke STANDBY. Data ${containerNo} telah tersimpan di Database & siap untuk simulasi berikutnya.`, 'system');
                }, 2200);

                this._completionToastTimer = setTimeout(() => {
                    this._completionToastTimer = null;
                    if (toast) toast.classList.add('hidden');
                }, 5200);
            },

            completeOutboundStage5Shipped() {
                const s3d = this.getSim3D();
                if (s3d) {
                    s3d.setCameraPreset('SHIP', false);
                }
                const d = this.outboundData;
                const cNo = d.container_no || 'TGHU-876543-2';
                const exp = d.exporter || 'PT Nusantara Ekspor';
                const vessel = d.vessel_name || 'MV Meratus Jakarta';
                const slotId = this.outboundState.selectedVesselSlot || 'BAY2-S3';

                // Stop Dwelling Time timer & lock total duration
                if (this.dwellingInterval) clearInterval(this.dwellingInterval);
                const totalMs = Date.now() - (this.dwellingStart || (Date.now() - 195000));
                const totalSec = Math.max(15, Math.floor(totalMs / 1000));
                const sec = totalSec % 60;
                const min = Math.floor(totalSec / 60) % 60;
                const hrs = Math.floor(totalSec / 3600);
                const finalDwellingStr = String(hrs).padStart(2,'0') + ':' + String(min).padStart(2,'0') + ':' + String(sec).padStart(2,'0');

                const el = document.getElementById('cctv-dwelling');
                if (el) el.innerText = finalDwellingStr;

                // Persist Stage 5 (SHIPPED with Vessel Slot) to MySQL Database, update UI, and reset display cleanly
                fetch('api.php?action=advance_outbound_stage', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ container_no: cNo, stage: 5, dwelling_seconds: totalSec, vessel_slot: slotId })
                }).then(r => r.json()).then(res => {
                    if (res && res.data) {
                        this.onDatabaseUpdated(res.data);
                    }
                    if (!res || !res.success) {
                        const errMsg = (res && (res.message || res.error)) ? (res.message || res.error) : 'Pemuatan kapal ditolak oleh server.';
                        this.log(` PEMUATAN DITOLAK: ${errMsg}`, 'error');
                        this.updateSopGuide('TAHAP 5 DITOLAK', ` <b>${errMsg}</b>`, 'error');
                        this.showStageDirectorOverlay('OUTBOUND', 4);
                        return;
                    }
                    this.resetSimulationDisplayAfterCompletion('OUTBOUND', cNo, `Ekspor ${cNo} selesai dimuat ke [${slotId}] (${vessel}) & tersimpan di Database. Panggung 3D di-reset ke Standby.`);
                }).catch(() => {
                    this.resetSimulationDisplayAfterCompletion('OUTBOUND', cNo, `Ekspor ${cNo} selesai (${slotId}). Mereset panggung 3D...`);
                });

                this.outboundState.exportTeus += 1;

                const posEl = document.getElementById('sec-card-sscc-out22-pos');
                if (posEl) posEl.innerText = `On-Board ${vessel} [Slot ${slotId}] (SHIPPED - Selesai)`;

                if (this.ui.gateStatus) {
                    this.ui.gateStatus.innerText = `SHIPPED (${slotId})`;
                    this.ui.gateStatus.className = 'px-1.5 py-0.5 rounded bg-emerald-500/15 border border-emerald-500/30 text-[11px] font-mono font-semibold uppercase text-emerald-300 shrink-0';
                }
                this.setLockView('emerald', `SHIPPED — SLOT ${slotId}`, `Kontainer ${cNo} (${exp}) telah dimuat ke Slot [${slotId}] kapal ${vessel}. Dwelling: ${finalDwellingStr}`);

                this.appendImmutableAuditRow(
                    'STS Quay Crane & Vessel Slot Manifest',
                    `${vessel} | Slot ${slotId}`,
                    'INFO',
                    `TAHAP 5 (Loading Selesai): Kontainer ${cNo} (${exp}) resmi dimuat ke Slot Palka [${slotId}] kapal ${vessel} [SHIPPED - Selesai]. Total Dwelling Time: ${finalDwellingStr}.`,
                    '0xF901' + this.hex(4) + '...33d9' );

                try { confetti({ particleCount: 70, spread: 85, origin: { y: 0.6 } }); } catch(e) {}

                this.log(` TAHAP 5 SELESAI: Kontainer ${cNo} (${exp}) resmi dimuat ke Slot Palka [${slotId}] kapal ${vessel}! Data masuk Database & tampilan 3D di-reset.`, 'res');
                this.updateSopGuide(' ALUR OUTBOUND 5 TAHAP SELESAI!', ` <b>Kontainer ${cNo} (${exp}) telah dimuat ke Slot [${slotId}] kapal ${vessel}!</b> Data tersimpan & tampilan di-reset.`, 'success');
            },

            // =========================================================================
            // CINEMATIC STAGE CLOSE-UP DIRECTOR & CASE-BASED INTERACTIVE CHOICE ENGINE
            // =========================================================================
            setDirectorAnimStatus(msg) {
                const wrap = document.getElementById('director-anim-status');
                const txt = document.getElementById('director-anim-status-text');
                if (!wrap || !txt) return;
                if (msg) {
                    txt.innerText = msg;
                    wrap.classList.remove('hidden');
                } else {
                    wrap.classList.add('hidden');
                }
            },

            openVesselSlotPickerModal() {
                if (this.outboundState.isTampered) {
                    this.log(' Akses Slot Kapal ditolak: Segel E-Seal masih TAMPERED! Pulihkan segel terlebih dahulu.', 'error');
                    return;
                }
                const modal = document.getElementById('modal-vessel-slot-picker');
                if (!modal) return;
                const d = this.outboundData || {};
                const vEl = document.getElementById('vsp-vessel-name');
                const cEl = document.getElementById('vsp-container-no');
                if (vEl) vEl.innerText = d.vessel_name || 'MV Evergreen Glory';
                if (cEl) cEl.innerText = d.container_no || '-';

                const dbVesselSlots = (window.INITIAL_DB_DATA && Array.isArray(window.INITIAL_DB_DATA.vesselSlots) && window.INITIAL_DB_DATA.vesselSlots.length)
                    ? window.INITIAL_DB_DATA.vesselSlots
                    : [
                        { slot_code: 'BAY1-S1', bay_no: 1, row_no: 1, zone_label: 'Bay 1 • Fore Port (Baris 1)', container_no: null, slot_status: 'EMPTY' },
                        { slot_code: 'BAY1-S2', bay_no: 1, row_no: 2, zone_label: 'Bay 1 • Fore Center (Baris 2)', container_no: null, slot_status: 'EMPTY' },
                        { slot_code: 'BAY1-S3', bay_no: 1, row_no: 3, zone_label: 'Bay 1 • Fore Stbd (Baris 3)', container_no: null, slot_status: 'EMPTY' },
                        { slot_code: 'BAY1-S4', bay_no: 1, row_no: 4, zone_label: 'Bay 1 • Fore Outer (Baris 4)', container_no: null, slot_status: 'EMPTY' },
                        { slot_code: 'BAY2-S1', bay_no: 2, row_no: 1, zone_label: 'Bay 2 • Midship Port (Baris 1)', container_no: null, slot_status: 'EMPTY' },
                        { slot_code: 'BAY2-S2', bay_no: 2, row_no: 2, zone_label: 'Bay 2 • Midship Center (Baris 2)', container_no: null, slot_status: 'EMPTY' },
                        { slot_code: 'BAY2-S3', bay_no: 2, row_no: 3, zone_label: 'Bay 2 • Midship Stbd (Baris 3)', container_no: null, slot_status: 'EMPTY' },
                        { slot_code: 'BAY2-S4', bay_no: 2, row_no: 4, zone_label: 'Bay 2 • Midship Outer (Baris 4)', container_no: null, slot_status: 'EMPTY' }
                    ];
                const slotCatalog = dbVesselSlots.map(vs => ({
                    id: vs.slot_code,
                    label: `Bay ${vs.bay_no} • Slot ${vs.row_no}`,
                    zone: vs.zone_label || `Bay ${vs.bay_no} Row ${vs.row_no}`,
                    occupiedBy: (vs.container_no && vs.slot_status !== 'EMPTY') ? vs.container_no : null
                }));
                this._vspCatalog = slotCatalog;
                this._vspActiveSlot = this.outboundState.selectedVesselSlot || 'BAY1-S1';
                const activeSlotObj = slotCatalog.find(s => s.id === this._vspActiveSlot && !s.occupiedBy) || slotCatalog.find(s => !s.occupiedBy);
                this._vspActiveSlot = activeSlotObj ? activeSlotObj.id : 'BAY1-S1';
                this.renderVesselSlotPickerGrid();
                // Always reset stale disabled buttons & error feedback from any previous occupied-slot click
                const fbBox = document.getElementById('vsp-validation-feedback');
                const fbTitle = document.getElementById('vsp-fb-title');
                const fbDesc = document.getElementById('vsp-fb-desc');
                const btnLoad = document.getElementById('vsp-btn-confirm-load');
                const btnSave = document.getElementById('vsp-btn-save-slot');
                if (fbBox) fbBox.className = 'bg-[#EBF5EE] border border-[#BBDCC6] rounded-md p-3 text-xs space-y-1';
                if (fbTitle) {
                    fbTitle.className = 'font-semibold text-[#1F6B48]';
                    fbTitle.innerText = `Slot ${this._vspActiveSlot} Tersedia & Terverifikasi (${activeSlotObj ? activeSlotObj.zone : 'Midship Stbd'})`;
                }
                if (fbDesc) fbDesc.innerText = `Slot palka ${activeSlotObj ? activeSlotObj.label : this._vspActiveSlot} dalam status KOSONG dan aman untuk pemuatan via STS Crane 02.`;
                if (btnLoad) btnLoad.disabled = false;
                if (btnSave) btnSave.disabled = false;
                modal.classList.remove('hidden');
            },

            closeVesselSlotPickerModal() {
                const modal = document.getElementById('modal-vessel-slot-picker');
                if (modal) modal.classList.add('hidden');
            },

            vesselTargetCapacity: 4,

            setVesselTargetCapacity(capVal) {
                const cap = Math.max(1, Math.min(8, Number(capVal || 4)));
                this.vesselTargetCapacity = cap;
                const sel = document.getElementById('sel-vessel-target-capacity');
                if (sel && String(sel.value) !== String(cap)) sel.value = String(cap);
                if (window.INITIAL_DB_DATA) this.onDatabaseUpdated(window.INITIAL_DB_DATA);
                if (typeof window.plbNotify === 'function') {
                    window.plbNotify(`Target manifest penuh kapal diatur ke ${cap} slot.`, 'info');
                }
            },

            async seedRealisticTerminalManifest() {
                try {
                    if (typeof window.plbNotify === 'function') {
                        window.plbNotify('Memuat Skenario Terminal Aktif (Blok A, B, C & Antrean Kapal)...', 'info');
                    }
                    const res = await fetch('api.php?action=seed_realistic_manifest', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({})
                    });
                    const json = await res.json();
                    if (!json || !json.success) {
                        if (typeof window.plbNotify === 'function') window.plbNotify((json && json.message) || 'Gagal memuat skenario aktif.', 'error');
                        return;
                    }
                    if (json.data) {
                        this.onDatabaseUpdated(json.data);
                    }
                    if (typeof window.plbNotify === 'function') {
                        window.plbNotify('Skenario Terminal Aktif siap: 6 kontainer di Yard (Blok A/B/C), 2 di dek kapal impor, 1 di Gate-In ekspor.', 'success');
                    }
                    this.switchPage('3d');
                    setTimeout(() => {
                        this.switchScenarioMode('INBOUND');
                        this.selectNextQueuedInboundContainer();
                    }, 180);
                } catch (e) {
                    console.error(e);
                    if (typeof window.plbNotify === 'function') window.plbNotify('Gagal menghubungi server saat memuat skenario aktif.', 'error');
                }
            },

            selectNextQueuedInboundContainer() {
                const list = (window.INITIAL_DB_DATA && window.INITIAL_DB_DATA.inboundManifest) || [];
                const nextQueued = list.find(i => Number(i.current_stage || 0) <= 0);
                if (nextQueued) {
                    this.selectInboundDbContainer(nextQueued.container_no);
                    const sel = document.getElementById('sel-inbound-db-container');
                    if (sel) sel.value = nextQueued.container_no;
                    this.showStageDirectorOverlay('INBOUND', 0);
                    return true;
                }
                return false;
            },

            selectNextReadyOutboundContainer() {
                const list = (window.INITIAL_DB_DATA && window.INITIAL_DB_DATA.outboundExports) || [];
                const nextReady = list.find(o => Number(o.current_stage || 0) === 4 && String(o.npe_status || '').toUpperCase() === 'NPE_ISSUED')
                    || list.find(o => Number(o.current_stage || 0) < 5);
                if (nextReady) {
                    this.selectOutboundDbContainer(nextReady.container_no);
                    const sel = document.getElementById('sel-outbound-db-container');
                    if (sel) sel.value = nextReady.container_no;
                    this.showStageDirectorOverlay('OUTBOUND', Math.max(1, Number(nextReady.current_stage || 1)));
                    return true;
                }
                return false;
            },

            departEmptyInboundVessel() {
                const s3d = this.getSim3D();
                if (s3d && typeof s3d.departEmptyInboundVesselAnimation === 'function') {
                    this.log('Kapal impor selesai bongkar seluruh manifest — melepas sandar meninggalkan Dermaga 01.', 'action');
                    s3d.departEmptyInboundVesselAnimation(() => {
                        const btn = document.getElementById('btn-depart-inbound-vessel');
                        if (btn) btn.classList.add('hidden');
                        if (typeof window.plbNotify === 'function') {
                            window.plbNotify('Kapal impor kosong telah lepas sandar dari Dermaga 01.', 'success');
                        }
                    });
                }
            },

            async sailVessel(forcePartial = false) {
                const btn = document.getElementById('btn-sail-vessel');
                const targetCap = Math.max(1, Math.min(8, Number(this.vesselTargetCapacity || 4)));
                const dbSlots = (window.INITIAL_DB_DATA && window.INITIAL_DB_DATA.vesselSlots) || [];
                const occVs = dbSlots.filter(v => v.container_no && v.slot_status !== 'EMPTY').length;

                if (!forcePartial && occVs < targetCap) {
                    const rem = targetCap - occVs;
                    const msg = `Kapal belum penuh (${occVs}/${targetCap} slot manifest). Muat ${rem} kontainer lagi dari Yard Blok C agar kapal berlayar penuh.`;
                    if (typeof window.plbNotify === 'function') window.plbNotify(msg, 'warn');
                    this.log(`MENUNGGU PENUH: ${msg}`, 'warn');
                    this.selectNextReadyOutboundContainer();
                    return;
                }

                if (btn) btn.disabled = true;
                try {
                    const res = await fetch('api.php?action=sail_vessel', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({ target_capacity: targetCap, force_partial: !!forcePartial })
                    });
                    const json = await res.json();
                    if (!json || !json.success) {
                        if (btn) btn.disabled = false;
                        const errMsg = (json && json.message) || 'Kapal belum memenuhi syarat berangkat.';
                        if (typeof window.plbNotify === 'function') window.plbNotify(errMsg, 'warn');
                        this.log(errMsg, 'warn');
                        return;
                    }
                    const s3d = this.getSim3D();
                    const finishSail = () => {
                        if (json && json.data) this.onDatabaseUpdated(json.data);
                        if (btn) btn.disabled = false;
                        this.log(`KAPAL BERANGKAT: ${(json && json.message) || 'Kapal meninggalkan Dermaga 01 dan slot dek kembali kosong.'}`, 'res');
                        if (typeof window.plbNotify === 'function') window.plbNotify('Kapal resmi berlayar membawa muatan ekspor penuh.', 'success');
                    };
                    if (s3d && typeof s3d.sailVesselAnimation === 'function') {
                        this.log('Klakson kapal berbunyi — MV Meratus Nusantara berlayar meninggalkan Dermaga 01...', 'action');
                        s3d.sailVesselAnimation(finishSail);
                    } else {
                        finishSail();
                    }
                } catch (e) {
                    if (btn) btn.disabled = false;
                    console.error(e);
                }
            },

            renderVesselSlotPickerGrid() {
                const grid = document.getElementById('vsp-slot-grid');
                if (!grid || !this._vspCatalog) return;
                const active = this._vspActiveSlot || 'BAY2-S3';

                grid.innerHTML = this._vspCatalog.map(s => {
                    const isOcc = Boolean(s.occupiedBy);
                    const isSel = !isOcc && s.id === active;
                    const cls = isOcc
                        ? 'p-2.5 rounded-md bg-[#FBECEB] border border-[#E8BCB9] text-[#A32A29] hover:bg-[#FEE2E2] transition cursor-pointer' : isSel
                            ? 'p-2.5 rounded-md bg-[#E6F0F4] border-2 border-[#1B4D63] text-[#1F1D1A] transition cursor-pointer' : 'p-2.5 rounded-md bg-[#FBF9F5] border border-[#BBDCC6] text-[#1F1D1A] hover:bg-[#EBF5EE] transition cursor-pointer';
                    const statusBadge = isOcc
                        ? `<span class="text-[11px] text-[#A32A29] block mt-1 truncate">Terisi: ${s.occupiedBy}</span>` : `<span class="text-[11px] ${isSel ? 'text-[#1B4D63] font-semibold' : 'text-[#1F6B48]'} block mt-1">${isSel ? 'Dipilih' : 'Tersedia'}</span>`;
                    return ` <button type="button" onclick="app.pickVesselSlotCard('${s.id}')" class="${cls}"> <div class="flex items-center justify-between font-semibold text-xs"> <span>${s.id}</span> <span class="text-[11px] font-mono ${isOcc ? 'text-[#A32A29]' : (isSel ? 'text-[#1B4D63]' : 'text-[#1F6B48]')}">${isOcc ? 'FULL' : (isSel ? 'SEL' : 'OPEN')}</span> </div> <div class="text-[11px] text-[#756C5F] mt-0.5 truncate">${s.zone}</div> ${statusBadge}
                        </button>`;
                }).join('');

                const selLbl = document.getElementById('vsp-selected-label');
                if (selLbl) selLbl.innerText = active;
            },

            pickVesselSlotCard(slotId) {
                const slot = (this._vspCatalog || []).find(s => s.id === slotId);
                if (!slot) return;
                const fbBox = document.getElementById('vsp-validation-feedback');
                const fbTitle = document.getElementById('vsp-fb-title');
                const fbDesc = document.getElementById('vsp-fb-desc');
                const btnLoad = document.getElementById('vsp-btn-confirm-load');
                const btnSave = document.getElementById('vsp-btn-save-slot');

                if (slot.occupiedBy) {
                    if (fbBox) fbBox.className = 'bg-[#FBECEB] border border-[#E8BCB9] rounded-md p-3 text-xs space-y-1';
                    if (fbTitle) {
                        fbTitle.className = 'font-semibold text-[#A32A29]';
                        fbTitle.innerText = `DITOLAK: Slot ${slot.id} Sudah Terisi (${slot.occupiedBy})`;
                    }
                    if (fbDesc) fbDesc.innerText = `Sesuai aturan Transparansi Slot Kapal, slot yang terisi tidak dapat dipilih untuk mencegah tabrakan stowage. Pilih slot berstatus Tersedia.`;
                    if (btnLoad) btnLoad.disabled = true;
                    if (btnSave) btnSave.disabled = true;
                    const s3d = this.getSim3D();
                    if (s3d && typeof s3d.playSoundEffect === 'function') s3d.playSoundEffect('alarm');
                    return;
                }

                this._vspActiveSlot = slot.id;
                this.selectVesselSlot(slot.id);
                if (fbBox) fbBox.className = 'bg-[#EBF5EE] border border-[#BBDCC6] rounded-md p-3 text-xs space-y-1';
                if (fbTitle) {
                    fbTitle.className = 'font-semibold text-[#1F6B48]';
                    fbTitle.innerText = `Slot ${slot.id} Tersedia & Terverifikasi (${slot.zone})`;
                }
                if (fbDesc) fbDesc.innerText = `Slot palka ${slot.label} dalam status KOSONG dan aman untuk pemuatan via STS Crane 02.`;
                if (btnLoad) btnLoad.disabled = false;
                if (btnSave) btnSave.disabled = false;
                this.renderVesselSlotPickerGrid();
            },

            confirmVesselSlotPickerChoice(loadImmediately = false) {
                const chosen = this._vspActiveSlot || this.outboundState.selectedVesselSlot || 'BAY2-S3';
                this.selectVesselSlot(chosen);
                this.closeVesselSlotPickerModal();
                this.outboundStage4ValidateVesselSlot(true);
                if (loadImmediately) {
                    setTimeout(() => {
                        this.outboundStage5LoadToShip();
                    }, 600);
                }
            },

            hideStageDirectorOverlay() {
                const el = document.getElementById('stage-director-overlay');
                if (el) el.classList.add('hidden');
            },

            replayActiveDirectorStage() {
                const flow = this.activeDirectorFlow || 'INBOUND';
                const stg = Number(this.activeDirectorStage || 1);
                const s3d = this.getSim3D();
                if (s3d && typeof s3d.resumeAutoFollow === 'function') s3d.resumeAutoFollow();

                if (flow === 'OUTBOUND') {
                    if (stg <= 1) this.outboundStage1RegisterStuffing(false);
                    else if (stg === 2) this.outboundStage2YardPenampungan(false);
                    else if (stg === 3) this.outboundStage3CustomsInspect(false);
                    else if (stg === 4) {
                        if (this.outboundState.isTampered && s3d && typeof s3d.playEsealTamperCutAnimation === 'function') {
                            s3d.playEsealTamperCutAnimation('YARD_B');
                        } else {
                            this.outboundStage4CustomsSeal(false);
                        }
                    } else {
                        this.outboundStage5LoadToShip(false);
                    }
                } else {
                    if (stg <= 1) this.triggerArrival(true);
                    else if (stg === 2) this.runInboundStage2Scanner(true);
                    else if (stg === 3) this.inboundStage3YardPenampungan(true);
                    else if (stg === 4) {
                        if (this.state.isTampered && s3d && typeof s3d.playEsealTamperCutAnimation === 'function') {
                            s3d.playEsealTamperCutAnimation('AUTO');
                        } else if (s3d && typeof s3d.playEsealInspectionAnimation === 'function') {
                            s3d.playEsealInspectionAnimation('AUTO');
                        }
                    } else {
                        this.assignExternalTruckTMS(true);
                    }
                }
            },

            inspectActiveEsealWithStickman() {
                const s3d = this.getSim3D();
                if (!s3d || typeof s3d.playEsealInspectionAnimation !== 'function') return;
                if (s3d.awaitingEsealUserClick) {
                    this.log(' Aksi klik E-Seal JT701 sedang aktif — klik langsung unit E-Seal di 3D atau tombol konfirmasi di atas.', 'info');
                    return;
                }
                this.log(' Petugas Bea Cukai (3D Stickman) melakukan close-up inspeksi fisik E-Seal...', 'action');
                s3d.playEsealInspectionAnimation('AUTO', () => {
                    this.log(' Inspeksi visual E-Seal selesai. Kembali ke fokus simulasi.', 'res');
                });
            },

            async inboundSimulateAnomalyQuarantine() {
                const item = this.activeInboundContainer;
                if (!item) return;
                const cNo = item.container_no;
                const decl = Number(item.declared_weight_kg) || 18500;
                const anomKg = Math.round(decl * 1.095); // +9.5% deviasi > 5%

                try {
                    const res = await fetch('api.php?action=advance_inbound_stage', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({
                            container_no: cNo,
                            stage: 2,
                            scanner_scenario: 'MISMATCH',
                            actual_weight_kg: anomKg,
                            audit_action: 'CASE_CHOICE_WEIGHT_ANOMALY',
                            audit_actor: 'GATE-IN DECISION CHOICE',
                            audit_severity: 'HIGH',
                            audit_detail: `Pilihan Kasus Anomali (+9.5% > 5%): ${cNo} ditahan & diarahkan fisik ke Zona Karantina Blok B (${anomKg} KG vs ${decl} KG).` })
                    }).then(r => r.json());

                    if (res && res.data) this.onDatabaseUpdated(res.data);
                    this.state.weightMismatch = true;
                    const s3d = this.getSim3D();
                    if (s3d) {
                        s3d.setGate01TrafficLight('RED');
                        s3d.setBarrierGateOpen(true);
                        s3d.routeTruckToQuarantineBlockB(() => {
                            this.showStageDirectorOverlay('INBOUND', 2);
                        });
                    }
                    this.renderInboundGuidedUI();
                    this.log(` PILIHAN ANOMALI (+9.5%): Truk pembawa ${cNo} diarahkan secara fisik ke Zona Karantina / Blok B!`, 'error');
                } catch (e) { console.error(e); }
            },

            async outboundSimulateQuarantineHold() {
                const d = this.outboundData;
                const cNo = d.container_no || 'EVRU-772190-4';
                try {
                    const res = await fetch('api.php?action=advance_outbound_stage', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({
                            container_no: cNo,
                            stage: 2,
                            is_anomaly: true,
                            npe_status: 'HOLD_MERAH',
                            audit_action: 'OUTBOUND_CASE_QUARANTINE_HOLD',
                            audit_actor: 'OUTBOUND CASE CHOICE',
                            audit_severity: 'HIGH',
                            audit_detail: `Pilihan Kasus Anomali Outbound: ${cNo} ditahan (HOLD_MERAH) & dialihkan fisik ke Blok B Karantina.` })
                    }).then(r => r.json());

                    if (res && res.data) this.onDatabaseUpdated(res.data);
                    this.setOutboundStep(1, 'error');
                    const s3d = this.getSim3D();
                    const alreadyStacked = (Number(d.current_stage || 0) >= 2) || (s3d && s3d.yardPlacedContainerB && s3d.yardPlacedContainerB.visible);
                    if (s3d && !alreadyStacked && typeof s3d.routeTruckToQuarantineBlockB === 'function') {
                        s3d.setContainerLoaded(true, 'MECHANICAL');
                        this.hideStageDirectorOverlay();
                        this.setDirectorAnimStatus(` Mengalihkan ${cNo} ke Zona Karantina Blok B (HOLD_MERAH)...`);
                        s3d.routeTruckToQuarantineBlockB(() => {
                            this.setDirectorAnimStatus(null);
                            this.showStageDirectorOverlay('OUTBOUND', 2);
                        });
                    } else {
                        if (s3d && typeof s3d.setCameraFollow === 'function') s3d.setCameraFollow('RTG2', false);
                        this.showStageDirectorOverlay('OUTBOUND', 2);
                    }
                    this.log(` KASUS ANOMALI OUTBOUND: Kontainer ${cNo} dialihkan ke Zona Karantina / Blok B (Status DB: HOLD_MERAH).`, 'error');
                } catch (e) { console.error(e); }
            },

            toggleStageDirectorMinimize(forceMin = null) {
                const body = document.getElementById('director-body-wrap');
                const icon = document.getElementById('director-min-icon');
                if (!body) return;
                const willMin = (typeof forceMin === 'boolean') ? forceMin : !body.classList.contains('hidden');
                body.classList.toggle('hidden', willMin);
                if (icon) {
                    icon.className = willMin ? 'fa-solid fa-chevron-up' : 'fa-solid fa-chevron-down';
                }
            },

            // =========================================================================
            // GUIDED CROSS-PAGE HANDOFF ENGINE (OPSI B — ZERO CONFUSION DEPARTMENT FLOW)
            // =========================================================================
            guidedCrossPageMode: true,
            guidedHandoff: null,

            toggleGuidedCrossPage(enabled) {
                this.guidedCrossPageMode = Boolean(enabled);
                const chk = document.getElementById('chk-guided-crosspage');
                if (chk) chk.checked = this.guidedCrossPageMode;
                if (!this.guidedCrossPageMode) this.clearGuidedHandoff();
                const overlay = document.getElementById('stage-director-overlay');
                if (overlay && !overlay.classList.contains('hidden')) {
                    this.showStageDirectorOverlay(this.activeDirectorFlow || 'INBOUND', this.activeDirectorStage ?? 0);
                }
            },

            syncInboundSecurityPanel() {
                const db = window.INITIAL_DB_DATA || {};
                const inbList = db.inboundManifest || [];
                const item = this.activeInboundContainer
                    ? (inbList.find(x => x.container_no === this.activeInboundContainer.container_no) || inbList[0])
                    : inbList[0];
                const titleEl = document.getElementById('sec-inb-header-title');
                const pillEl = document.getElementById('sec-inb-status-pill');
                const btnUnlock = document.getElementById('btn-sec-inb-unlock');
                const btnTamper = document.getElementById('btn-sec-inb-tamper');
                const btnRestore = document.getElementById('btn-sec-inb-restore');
                if (!titleEl) return;

                if (!item) {
                    titleEl.textContent = 'Kontrol E-Seal Inbound — Menunggu Kontainer Impor Aktif (SSoT MySQL)';
                    if (pillEl) {
                        pillEl.textContent = 'STANDBY';
                        pillEl.className = 'px-2 py-0.5 rounded bg-[#F4EFE6] text-[#544D44] border border-[#DDD5C5] font-mono text-[11px] font-semibold';
                    }
                    if (btnRestore) btnRestore.classList.add('hidden');
                    return;
                }

                const es = String(item.eseal_status || 'LOCKED').toUpperCase();
                const cs = String(item.ceisa_status || 'PENDING').toUpperCase();
                titleEl.textContent = `Kontainer Impor ${item.container_no} (${item.importer || '-'}) — E-Seal ${item.eseal_id || '-'} · CEISA: ${cs}`;
                if (pillEl) {
                    pillEl.textContent = es;
                    pillEl.className = es === 'TAMPERED' ? 'px-2 py-0.5 rounded bg-[#FFF1F1] text-[#A2191F] border border-[#FFB3B8] font-mono text-[11px] font-bold' : (es === 'UNLOCKED' ? 'px-2 py-0.5 rounded bg-[#DEFBE6] text-[#0E6027] border border-[#A7F0BA] font-mono text-[11px] font-bold' : 'px-2 py-0.5 rounded bg-[#FCF4D6] text-[#8E6A00] border border-[#F1C21B] font-mono text-[11px] font-bold');
                }
                if (btnRestore) btnRestore.classList.toggle('hidden', es !== 'TAMPERED');
                if (btnUnlock) btnUnlock.classList.toggle('hidden', es === 'TAMPERED');
                if (btnTamper) btnTamper.classList.toggle('hidden', es === 'TAMPERED');
            },

            clearHandoffSpotlights() {
                document.querySelectorAll('.plb-handoff-spotlight, .plb-handoff-spotlight-danger').forEach(el => {
                    el.classList.remove('plb-handoff-spotlight', 'plb-handoff-spotlight-danger');
                });
            },

            clearGuidedHandoff() {
                this.clearHandoffSpotlights();
                this.guidedHandoff = null;
                const bar = document.getElementById('plb-handoff-banner');
                if (bar) bar.classList.add('hidden');
            },

            startGuidedHandoff(cfg) {
                this.clearHandoffSpotlights();
                this.guidedHandoff = Object.assign({ active: true }, cfg);

                const bar = document.getElementById('plb-handoff-banner');
                const pill = document.getElementById('plb-handoff-pill');
                const title = document.getElementById('plb-handoff-title');
                const desc = document.getElementById('plb-handoff-desc');
                const priBtn = document.getElementById('btn-plb-handoff-primary');
                const priLbl = document.getElementById('btn-plb-handoff-primary-lbl');

                if (pill) pill.textContent = cfg.pillText || `SIMULASI TERPANDU · ${cfg.flow || 'INBOUND'}`;
                if (title) title.textContent = cfg.title || 'Lakukan Aksi di Halaman Departemen';
                if (desc) desc.textContent = cfg.desc || 'Klik tombol yang disorot biru di bawah untuk menyimpan ke MySQL dan otomatis kembali ke Live Yard 3D.';
                if (priBtn) {
                    if (cfg.primaryLabel && typeof cfg.primaryAction === 'function') {
                        priBtn.classList.remove('hidden');
                        if (priLbl) priLbl.textContent = cfg.primaryLabel;
                    } else {
                        priBtn.classList.add('hidden');
                    }
                }

                this.switchPage(cfg.targetPage);
                if (bar) bar.classList.remove('hidden');

                // Auto-select exact sub-tab and active container on destination page
                setTimeout(() => {
                    if (cfg.targetPage === 'operasional' && cfg.targetSubTab && typeof switchOpsTab === 'function') {
                        switchOpsTab(cfg.targetSubTab);
                    }
                    if (cfg.targetPage === 'security' && cfg.targetSubTab && typeof switchSecTab === 'function') {
                        switchSecTab(cfg.targetSubTab);
                    }
                    if (cfg.targetPage === 'operasional' && cfg.targetSubTab === 'inbound' && typeof selectInboundContainer === 'function' && cfg.containerNo) {
                        selectInboundContainer(cfg.containerNo);
                    }
                    if (cfg.targetPage === 'operasional' && cfg.targetSubTab === 'yard' && cfg.containerNo) {
                        const cSel = document.getElementById('ops-wms-container-sel');
                        const sSel = document.getElementById('ops-wms-slot-sel');
                        if (cSel) cSel.value = cfg.containerNo;
                        if (sSel) sSel.value = 'AUTO';
                    }
                    if (cfg.targetPage === 'customs' && cfg.containerNo) {
                        if (typeof renderCustomsQueueFromDb === 'function') renderCustomsQueueFromDb();
                        const docKey = (cfg.flow === 'OUTBOUND' ? 'OUT:' : 'INB:') + cfg.containerNo;
                        if (typeof selectCustomsDoc === 'function') selectCustomsDoc(docKey);
                    }
                    if (cfg.targetPage === 'security') {
                        this.syncInboundSecurityPanel();
                    }
                    if (cfg.targetPage === 'erp' && typeof renderErpPageFromDb === 'function') {
                        renderErpPageFromDb();
                    }

                    // Apply crisp IBM Carbon spotlight & scroll smoothly into view
                    let firstEl = null;
                    (cfg.spotlightIds || []).forEach(id => {
                        const el = document.getElementById(id);
                        if (el && !el.classList.contains('hidden')) {
                            el.classList.add('plb-handoff-spotlight');
                            if (!firstEl) firstEl = el;
                        }
                    });
                    (cfg.dangerSpotlightIds || []).forEach(id => {
                        const el = document.getElementById(id);
                        if (el && !el.classList.contains('hidden')) {
                            el.classList.add('plb-handoff-spotlight-danger');
                            if (!firstEl) firstEl = el;
                        }
                    });
                    if (firstEl && typeof firstEl.scrollIntoView === 'function') {
                        firstEl.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    }
                }, 90);
            },

            returnTo3dFromHandoff() {
                this.clearGuidedHandoff();
                this.switchPage('3d');
            },

            executeHandoffPrimaryAction() {
                const h = this.guidedHandoff;
                if (h && typeof h.primaryAction === 'function') {
                    const fn = h.primaryAction;
                    this.clearGuidedHandoff();
                    fn();
                } else {
                    this.returnTo3dFromHandoff();
                }
            },

            executeHandoffScannerFromPage(mode = 'AUTO') {
                this.clearGuidedHandoff();
                this.switchPage('3d');
                setTimeout(() => {
                    this.runInboundStage2Scanner(false, mode);
                }, 140);
            },

            executeHandoffInboundEseal(action) {
                this.clearGuidedHandoff();
                this.switchPage('3d');
                setTimeout(() => {
                    if (action === 'UNLOCK') this.confirmReleaseInboundEseal();
                    else if (action === 'TAMPER') this.triggerSabotage();
                    else if (action === 'RESTORE') this.restoreInboundTamper();
                }, 140);
            },

            completeGuidedHandoffAndReturn(result = {}) {
                const h = this.guidedHandoff;
                if (!h || !h.active) return;
                if (h.stepKey === 'YARD_STACK') {
                    const s3dGuard = this.getSim3D();
                    const cnGuard = (result && result.containerNo) || h.containerNo || '';
                    if (s3dGuard && cnGuard) {
                        s3dGuard.inTransitContainerNo = String(cnGuard).toUpperCase();
                        if (window.INITIAL_DB_DATA && s3dGuard.initialized && typeof s3dGuard.syncYardFromDatabase === 'function') {
                            s3dGuard.syncYardFromDatabase(window.INITIAL_DB_DATA.yardSlots || [], window.INITIAL_DB_DATA.containers || [], cnGuard);
                        }
                    }
                }
                this.clearGuidedHandoff();
                this.switchPage('3d');
                setTimeout(() => {
                    if (h.flow === 'OUTBOUND') {
                        if (h.stepKey === 'YARD_STACK') {
                            this.outboundStage2YardPenampungan(false);
                        } else if (h.stepKey === 'CUSTOMS_DECISION') {
                            if (result.mode === 'APPROVE') {
                                this.outboundStage3CustomsInspect(false);
                            } else {
                                this.showStageDirectorOverlay('OUTBOUND', 2);
                            }
                        } else if (h.stepKey === 'ERP_GATE_CHECK') {
                            this.openVesselSlotPickerModal();
                        } else {
                            this.showStageDirectorOverlay('OUTBOUND', Number((this.outboundData && this.outboundData.current_stage) || 1));
                        }
                    } else {
                        if (h.stepKey === 'YARD_STACK') {
                            this.inboundStage3YardPenampungan();
                        } else if (h.stepKey === 'CUSTOMS_DECISION') {
                            const dec = String(result.decision || 'SPPB_HIJAU').toUpperCase();
                            const sc = document.getElementById('sel-scenario');
                            if (sc) sc.value = dec;
                            this.showStageDirectorOverlay('INBOUND', 4);
                        } else if (h.stepKey === 'ERP_GATE_CHECK') {
                            this.assignExternalTruckTMS();
                        } else {
                            this.showStageDirectorOverlay('INBOUND', Number((this.activeInboundContainer && this.activeInboundContainer.current_stage) || 0));
                        }
                    }
                }, 160);
            },

            openGuidedDeptForStage(flow, stepKey) {
                const f = String(flow || 'INBOUND').toUpperCase();
                const cNo = f === 'OUTBOUND' ? ((this.outboundData && this.outboundData.container_no) || '')
                    : ((this.activeInboundContainer && this.activeInboundContainer.container_no) || '');
                const preset = (window.plbContainerPresets && cNo && window.plbContainerPresets[cNo]) || 'NORMAL';

                if (f === 'INBOUND') {
                    if (stepKey === 'SCANNER') {
                        const isBadWeight = (preset === 'WEIGHT_ANOMALY');
                        this.startGuidedHandoff({
                            flow: 'INBOUND',
                            stepKey: 'SCANNER',
                            containerNo: cNo,
                            targetPage: 'operasional',
                            targetSubTab: 'inbound',
                            pillText: `INBOUND · TAHAP 2/5 · WMS/WCS SCANNER`,
                            title: `Verifikasi Portal Scanner & Timbangan 5% — ${cNo}`,
                            desc: isBadWeight
                                ? 'Kargo terdaftar dengan berat melenceng >5%. Klik "Jalankan Verifikasi Scanner (Auto)" untuk melihat sistem MENOLAK (MISMATCH) lalu kembali ke 3D.' : 'Periksa bacaan timbangan di bawah, lalu klik "Jalankan Verifikasi Scanner (Auto)" untuk lanjut & kembali ke Live Yard 3D.',
                            spotlightIds: isBadWeight ? [] : ['btn-ops-run-scanner-auto'],
                            dangerSpotlightIds: isBadWeight ? ['btn-ops-run-scanner-auto', 'btn-ops-run-scanner-mismatch'] : []
                        });
                    } else if (stepKey === 'YARD_STACK') {
                        this.startGuidedHandoff({
                            flow: 'INBOUND',
                            stepKey: 'YARD_STACK',
                            containerNo: cNo,
                            targetPage: 'operasional',
                            targetSubTab: 'yard',
                            pillText: `INBOUND · TAHAP 3/5 · WMS YARD 108-LOT`,
                            title: `Alokasi Lot Yard & Perintah RTG WCS — ${cNo}`,
                            desc: 'Kontainer sudah otomatis terpilih. Klik "Tetapkan Lot WMS" (atau pilih lot spesifik A/B) untuk menempatkan & otomatis kembali ke animasi RTG 3D.',
                            spotlightIds: ['btn-ops-assign-wms-slot'],
                            primaryLabel: 'Tumpuk Otomatis di 3D →',
                            primaryAction: () => { this.switchPage('3d'); setTimeout(() => this.inboundStage3YardPenampungan(), 140); }
                        });
                    } else if (stepKey === 'CUSTOMS_DECISION') {
                        const isReject = (preset === 'CUSTOMS_REJECTED');
                        const isHold = (preset === 'JALUR_MERAH' || preset === 'WEIGHT_ANOMALY');
                        this.startGuidedHandoff({
                            flow: 'INBOUND',
                            stepKey: 'CUSTOMS_DECISION',
                            containerNo: cNo,
                            targetPage: 'customs',
                            pillText: `INBOUND · TAHAP 4A/5 · CEISA 4.0`,
                            title: `Meja Pabean CEISA 4.0 (Dokumen BC 2.3) — ${cNo}`,
                            desc: isReject
                                ? 'Skenario Dokumen Bermasalah aktif: klik "Tolak Dokumen (Rejected)" untuk menguji penolakan Bea Cukai, atau "Terbitkan SPPB / NPE" untuk meloloskan.' : (isHold
                                    ? 'Skenario Jalur Merah aktif: klik "Tahan Jalur Merah" untuk menahan kargo ke Karantina Blok B, atau "Terbitkan SPPB / NPE" untuk meloloskan.' : 'Dokumen BC 2.3 sudah terpilih. Klik "Terbitkan SPPB / NPE" (atau uji "Tahan Jalur Merah" / "Tolak Dokumen") → otomatis kembali ke Live Yard 3D.'),
                            spotlightIds: (!isReject && !isHold) ? ['btn-customs-approve'] : [],
                            dangerSpotlightIds: isReject ? ['btn-customs-reject'] : (isHold ? ['btn-customs-hold'] : [])
                        });
                    } else if (stepKey === 'ESEAL_CONTROL') {
                        const isTamper = (preset === 'ESEAL_TAMPER');
                        const item = this.activeInboundContainer || {};
                        const isTamperedNow = String(item.eseal_status || '').toUpperCase() === 'TAMPERED';
                        this.startGuidedHandoff({
                            flow: 'INBOUND',
                            stepKey: 'ESEAL_CONTROL',
                            containerNo: cNo,
                            targetPage: 'security',
                            targetSubTab: 'telemetry',
                            pillText: `INBOUND · TAHAP 4B/5 · AUDIT KEAMANAN E-SEAL`,
                            title: `Otorisasi Pelepasan / Uji Sabotase E-Seal JT701 — ${cNo}`,
                            desc: isTamperedNow
                                ? 'Segel dalam status TAMPERED! Klik "Pulihkan Segel oleh Bea Cukai" di bawah untuk menyegel ulang & kembali ke 3D.' : (isTamper
                                    ? 'Skenario Sabotase E-Seal aktif: klik "Simulasi Potong Kabel (Tamper)" yang disorot merah untuk menguji alarm & blokir Gate-Out!' : 'SPPB Hijau sudah terbit. Klik "Tahap 4B: Buka E-Seal (SPPB Hijau)" di bawah → otomatis kembali ke animasi Stickman 3D.'),
                            spotlightIds: isTamperedNow ? ['btn-sec-inb-restore'] : (!isTamper ? ['btn-sec-inb-unlock'] : []),
                            dangerSpotlightIds: (!isTamperedNow && isTamper) ? ['btn-sec-inb-tamper'] : []
                        });
                    } else if (stepKey === 'ERP_GATE_CHECK') {
                        const erpInfo = this.getContainerErpBilling(cNo);
                        this.startGuidedHandoff({
                            flow: 'INBOUND',
                            stepKey: 'ERP_GATE_CHECK',
                            containerNo: cNo,
                            targetPage: 'erp',
                            pillText: `INBOUND · TAHAP 5/5 · ERP & BILLING`,
                            title: `Verifikasi Invoice ERP & Otorisasi Gate-Out — ${cNo}`,
                            desc: erpInfo.isBlocked
                                ? 'Mode Wajib Lunas ERP aktif! Klik tombol "Lunasi" pada baris invoice yang disorot di bawah agar Gate-Out langsung terbuka di 3D.' : 'Periksa rincian biaya kas & penangguhan pajak PLB 18.5% pada baris yang disorot, lalu klik "Lunasi" atau "Lanjut Gate-Out di 3D →".',
                            spotlightIds: ['erp-row-' + cNo],
                            primaryLabel: erpInfo.isBlocked ? null : 'Lanjut Gate-Out di 3D →',
                            primaryAction: erpInfo.isBlocked ? null : () => { this.switchPage('3d'); setTimeout(() => this.assignExternalTruckTMS(), 140); }
                        });
                    }
                } else {
                    if (stepKey === 'YARD_STACK') {
                        this.startGuidedHandoff({
                            flow: 'OUTBOUND',
                            stepKey: 'YARD_STACK',
                            containerNo: cNo,
                            targetPage: 'operasional',
                            targetSubTab: 'yard',
                            pillText: `OUTBOUND · TAHAP 2/5 · WMS YARD BLOK C`,
                            title: `Penempatan Lot Ekspor (Blok C) & PLC RTG — ${cNo}`,
                            desc: 'Kontainer ekspor otomatis terpilih. Klik "Tetapkan Lot WMS" untuk menempatkan di Blok C & otomatis kembali ke animasi RTG 3D.',
                            spotlightIds: ['btn-ops-assign-wms-slot'],
                            primaryLabel: 'Tumpuk Blok C di 3D →',
                            primaryAction: () => { this.switchPage('3d'); setTimeout(() => this.outboundStage2YardPenampungan(false), 140); }
                        });
                    } else if (stepKey === 'CUSTOMS_DECISION') {
                        const isHold = (preset === 'PEB_HOLD');
                        this.startGuidedHandoff({
                            flow: 'OUTBOUND',
                            stepKey: 'CUSTOMS_DECISION',
                            containerNo: cNo,
                            targetPage: 'customs',
                            pillText: `OUTBOUND · TAHAP 3/5 · CEISA 4.0 (PEB 3.0)`,
                            title: `Pemeriksaan Bea Cukai & Penerbitan NPE — ${cNo}`,
                            desc: isHold
                                ? 'Skenario PEB Hold aktif: klik "Tahan Jalur Merah" untuk menahan pemuatan kapal, atau "Terbitkan SPPB / NPE" untuk meloloskan.' : 'Dokumen PEB 3.0 sudah terpilih. Klik "Terbitkan SPPB / NPE" (atau tombol biru "Tahap 3: Terbitkan NPE") → otomatis kembali ke Live Yard 3D.',
                            spotlightIds: isHold ? [] : ['btn-customs-req-npe', 'btn-customs-approve'],
                            dangerSpotlightIds: isHold ? ['btn-customs-hold'] : []
                        });
                    } else if (stepKey === 'ESEAL_CONTROL') {
                        const isTamper = (preset === 'ESEAL_TAMPER');
                        const tamperedNow = Boolean(this.outboundState && this.outboundState.isTampered);
                        this.startGuidedHandoff({
                            flow: 'OUTBOUND',
                            stepKey: 'ESEAL_CONTROL',
                            containerNo: cNo,
                            targetPage: 'security',
                            targetSubTab: 'telemetry',
                            pillText: `OUTBOUND · TAHAP 4/5 · AUDIT KEAMANAN E-SEAL`,
                            title: `Penyegelan E-Seal JT701 oleh Bea Cukai — ${cNo}`,
                            desc: tamperedNow
                                ? 'Kabel E-Seal putus! Klik "Pulihkan Segel oleh Bea Cukai" untuk menyegel ulang & kembali ke 3D.' : (isTamper
                                    ? 'Skenario Sabotase aktif: klik "Simulate Tamper E-Seal" (merah) untuk menguji blokir pemuatan kapal STS-02, atau "Tahap 4: Bea Cukai Kunci E-Seal".' : 'Klik "Tahap 4: Bea Cukai Kunci E-Seal" di bawah → layar otomatis kembali ke Live Yard 3D & memutar animasi Stickman mengunci segel.'),
                            spotlightIds: tamperedNow ? ['btn-sec-restore'] : (!isTamper ? ['btn-sec-run-gatein'] : []),
                            dangerSpotlightIds: (!tamperedNow && isTamper) ? ['btn-sec-tamper'] : []
                        });
                    } else if (stepKey === 'ERP_GATE_CHECK') {
                        const erpOut = this.getContainerErpBilling(cNo);
                        this.startGuidedHandoff({
                            flow: 'OUTBOUND',
                            stepKey: 'ERP_GATE_CHECK',
                            containerNo: cNo,
                            targetPage: 'erp',
                            pillText: `OUTBOUND · TAHAP 5/5 · ERP & BILLING`,
                            title: `Verifikasi Invoice Ekspor & Slot Kapal STS-02 — ${cNo}`,
                            desc: erpOut.isBlocked
                                ? 'Mode Wajib Lunas ERP aktif! Klik "Lunasi" pada baris yang disorot agar pemuatan ke kapal terbuka di 3D.' : 'Periksa invoice ekspor pada baris yang disorot, lalu klik "Lunasi" atau "Lanjut Pilih Slot Kapal di 3D →".',
                            spotlightIds: ['erp-row-' + cNo],
                            primaryLabel: erpOut.isBlocked ? null : 'Lanjut Pilih Slot Kapal di 3D →',
                            primaryAction: erpOut.isBlocked ? null : () => { this.switchPage('3d'); setTimeout(() => this.openVesselSlotPickerModal(), 140); }
                        });
                    }
                }
            },

            showStageDirectorOverlay(flow, stageNum) {
                const overlay = document.getElementById('stage-director-overlay');
                if (!overlay) return;
                this.toggleStageDirectorMinimize(false);
                const f = String(flow || 'INBOUND').toUpperCase();
                const rawStage = (stageNum === null || stageNum === undefined || stageNum === '') ? (f === 'OUTBOUND' ? 1 : 0) : Number(stageNum);
                const s = Number.isNaN(rawStage) ? (f === 'OUTBOUND' ? 1 : 0) : rawStage;
                this.activeDirectorFlow = f;
                this.activeDirectorStage = s;

                const pill = document.getElementById('director-closeup-pill');
                const badge = document.getElementById('director-stage-badge');
                const titleEl = document.getElementById('director-case-title');
                const descEl = document.getElementById('director-case-desc');
                const verdictBanner = document.getElementById('director-verdict-banner');
                const verdictDot = document.getElementById('director-verdict-dot');
                const verdictText = document.getElementById('director-verdict-text');
                const verdictTag = document.getElementById('director-verdict-tag');
                const verdictMob = document.getElementById('director-verdict-mobile');
                const metricsEl = document.getElementById('director-case-metrics');
                const gridEl = document.getElementById('director-choices-grid');

                const makeChoiceBtn = (tagText, tone, label, sub, extraCls, onclickCode) => {
                    const tones = {
                        emerald: {
                            wrap: 'bg-[#FBF9F5] hover:bg-[#EBF5EE] border-[#BBDCC6] hover:border-[#1F6B48]',
                            dot: 'bg-[#16A34A]',
                            tag: 'text-[#1F6B48]' },
                        rose: {
                            wrap: 'bg-[#FBF9F5] hover:bg-[#FBECEB] border-[#E8BCB9] hover:border-[#DC2626]',
                            dot: 'bg-[#DC2626]',
                            tag: 'text-[#A32A29]' },
                        sky: {
                            wrap: 'bg-[#FBF9F5] hover:bg-[#E6F0F4] border-[#B4CED9] hover:border-[#1B4D63]',
                            dot: 'bg-[#1B4D63]',
                            tag: 'text-[#1B4D63]' },
                        amber: {
                            wrap: 'bg-[#FBF9F5] hover:bg-[#FBF3E0] border-[#EBD39D] hover:border-[#8F5B0A]',
                            dot: 'bg-[#D97706]',
                            tag: 'text-[#8F5B0A]' },
                        slate: {
                            wrap: 'bg-[#FBF9F5] hover:bg-[#EFE9DE] border-[#C9BFA9] hover:border-[#756C5F]',
                            dot: 'bg-[#756C5F]',
                            tag: 'text-[#544D44]' }
                    };
                    const t = tones[tone] || tones.slate;
                    return `<button type="button" onclick="${onclickCode}" class="text-left px-3 py-2 rounded-md border ${t.wrap} ${extraCls || ''} transition-colors flex flex-col gap-0.5 min-w-0"> <div class="flex items-center justify-between gap-2"> <div class="flex items-center gap-1.5 min-w-0"> <span class="w-2 h-2 rounded-full ${t.dot} shrink-0"></span> <span class="text-xs font-semibold text-[#1F1D1A] truncate">${label}</span> </div> <span class="font-mono text-[11px] uppercase tracking-wider font-semibold ${t.tag} shrink-0">${tagText}</span> </div> <span class="text-[11px] text-[#544D44] truncate pl-3.5">${sub}</span> </button>`;
                };

                const renderMetricCell = (lbl, val, valCls = 'text-[#1F1D1A]') => ` <span class="inline-flex items-baseline gap-1"> <span class="text-[#756C5F]">${lbl}:</span> <span class="font-semibold ${valCls}">${val}</span> </span>`;

                let stageTitle = '';
                let caseTitle = '';
                let caseDesc = '';
                let verdictTone = 'emerald'; // emerald | amber | rose | cyan
                let vText = '';
                let vTag = 'VALID';
                let metricsHtml = '';
                let choicesHtml = '';

                const useOpsiB = Boolean(this.guidedCrossPageMode && !this.state.autoMode && !this.outboundState.autoMode);

                if (f === 'OUTBOUND') {
                    const d = this.outboundData || {};
                    const cNo = d.container_no || 'BELUM DIPILIH';
                    const outPreset = (window.plbContainerPresets && window.plbContainerPresets[cNo]) || 'NORMAL';
                    const eseal = d.eseal_id || 'SSCC-OUT-101';
                    const wDecl = Number(d.declared_weight_kg || 21000);
                    const wAct = Number(d.actual_weight_kg || (wDecl + 10));
                    const devAbs = Math.abs(((wAct - wDecl) / Math.max(1, wDecl)) * 100);
                    const devStr = (wAct >= wDecl ? '+' : '-') + devAbs.toFixed(2) + '%';
                    const isOver5 = devAbs > 5.0;
                    const slotId = this.outboundState.selectedVesselSlot || 'BAY2-S3';
                    const tampered = Boolean(this.outboundState.isTampered);
                    const npeSt = String(d.npe_status || 'WAITING_NPE').toUpperCase();
                    const isAnomaly = isOver5 || npeSt === 'HOLD_MERAH' || npeSt === 'MISMATCH' || tampered;

                    if (pill) pill.innerText = `OUTBOUND · TAHAP ${s}/5`;
                    metricsHtml =
                        renderMetricCell('Manifes/Aktual', `${wDecl.toLocaleString('id-ID')}/${wAct.toLocaleString('id-ID')} kg`, isOver5 ? 'text-rose-400' : 'text-emerald-300') +
                        `<span class="text-white/15">·</span>` +
                        renderMetricCell('Deviasi', `${devStr}`, isOver5 ? 'text-rose-400' : 'text-[#1F6B48]') +
                        `<span class="text-white/15">·</span>` +
                        renderMetricCell('E-Seal', `${eseal} (${tampered ? 'TAMPERED' : 'OK'})`, tampered ? 'text-rose-400' : 'text-slate-200') +
                        `<span class="text-white/15">·</span>` +
                        renderMetricCell('Slot', `${slotId}`, isAnomaly ? 'text-amber-300' : 'text-[#1B4D63]');

                    if (s === 1) {
                        stageTitle = 'Gerbang Masuk & Pencatatan Manifes (PEB)';
                        caseTitle = 'Barang dari Luar Masuk Gate-In & Terbit Manifes';
                        if (isAnomaly) {
                            verdictTone = 'rose';
                            vTag = `${devStr} > 5%`;
                            vText = `Anomali Terdeteksi (${npeSt})`;
                            caseDesc = `Timbangan gate (${wAct.toLocaleString('id-ID')} kg) menyimpang ${devStr} dari deklarasi PEB. Tahan truk ke Karantina Blok B.`;
                            choicesHtml =
                                makeChoiceBtn('WAJIB', 'rose', 'Tahan ke Karantina Blok B', 'Update DB HOLD_MERAH & alihkan truk ke Blok B', '', 'app.outboundSimulateQuarantineHold()') +
                                makeChoiceBtn('REVISI', 'emerald', useOpsiB ? 'Koreksi & Buka Peta Yard (WMS) →' : 'Koreksi Manifes & Masuk Blok C', 'Paksa lanjut ke Penampungan Sementara Blok C', '', useOpsiB ? "app.openGuidedDeptForStage('OUTBOUND','YARD_STACK')" : 'app.outboundStage2YardPenampungan(false)');
                        } else {
                            verdictTone = 'emerald';
                            vTag = `${devStr} <= 5%`;
                            vText = 'Manifes PEB Terbit';
                            caseDesc = `Kontainer ${cNo} dari luar dipindai di Gate-In & Manifes PEB BC 3.0 diterbitkan (${devStr} aman). Pindahkan ke Blok C (Tahap 2).`;
                            choicesHtml =
                                makeChoiceBtn(useOpsiB ? 'KE WMS YARD' : 'REKOMENDASI', 'emerald', useOpsiB ? 'Buka Peta Yard Blok C (WMS) →' : 'Masuk Penampungan Blok C (Tahap 2)', useOpsiB ? 'Tetapkan Lot Blok C di halaman WMS lalu otomatis balik ke 3D' : 'RTG 05 menumpuk kontainer menunggu periksa BC', '', useOpsiB ? "app.openGuidedDeptForStage('OUTBOUND','YARD_STACK')" : 'app.outboundStage2YardPenampungan(false)') +
                                makeChoiceBtn('UJI KASUS', 'rose', 'Simulasi Anomali / Karantina', 'Uji blokir & alihkan truk ke Blok B', '', 'app.outboundSimulateQuarantineHold()');
                        }
                    } else if (s === 2) {
                        stageTitle = 'Area Penampungan Sementara (Blok C)';
                        caseTitle = 'Siap Kirim Manifes & Pemeriksaan Bea Cukai';
                        verdictTone = isAnomaly ? 'rose' : 'cyan';
                        vTag = isAnomaly ? 'BLOK B' : 'BLOK C';
                        vText = isAnomaly ? `Karantina (${npeSt})` : 'Menunggu Periksa BC';
                        caseDesc = `Kontainer ${cNo} berada di Area Penampungan (E-Seal belum disegel). Proses dokumen PEB 3.0 & penerbitan NPE di CEISA 4.0 (Tahap 3).`;
                        choicesHtml =
                            makeChoiceBtn(useOpsiB ? 'KE CEISA 4.0' : 'REKOMENDASI', outPreset === 'PEB_HOLD' ? 'amber' : 'sky', useOpsiB ? 'Buka Meja Bea Cukai (CEISA 4.0) →' : 'Kirim Manifes & Periksa Bea Cukai (Tahap 3)', useOpsiB ? 'Terbitkan NPE atau Tahan Merah di CEISA 4.0 lalu otomatis balik ke 3D' : '3D Stickman BC memeriksa dokumen & barang di Blok C', '', useOpsiB ? "app.openGuidedDeptForStage('OUTBOUND','CUSTOMS_DECISION')" : 'app.outboundStage3CustomsInspect(false)') +
                            makeChoiceBtn('UJI KASUS', 'rose', 'Tahan Anomali / Karantina Blok B', 'Simulasikan ketidaksesuaian sebelum NPE terbit', '', 'app.outboundSimulateQuarantineHold()');
                    } else if (s === 3) {
                        stageTitle = 'Pemeriksaan Bea Cukai & NPE Clearance';
                        caseTitle = 'Dokumen & Barang Sesuai — Siap Penyegelan E-Seal';
                        verdictTone = 'emerald';
                        vTag = 'NPE TERBIT';
                        vText = 'Pemeriksaan BC Sesuai';
                        caseDesc = `Petugas Bea Cukai selesai memeriksa ${cNo} dan menerbitkan NPE. Selanjutnya petugas Bea Cukai memasang & mengunci E-Seal ${eseal} (Tahap 4).`;
                        choicesHtml =
                            makeChoiceBtn(useOpsiB ? 'KE SECURITY' : 'REKOMENDASI', outPreset === 'ESEAL_TAMPER' ? 'rose' : 'emerald', useOpsiB ? 'Buka Audit Keamanan (Kunci E-Seal) →' : 'Pasang & Kunci E-Seal oleh BC (Stickman)', useOpsiB ? 'Kunci segel JT701 (atau uji Tamper) di Audit Keamanan lalu balik ke 3D' : 'Animasi 3D Stickman mengunci E-Seal di pintu kontainer', '', useOpsiB ? "app.openGuidedDeptForStage('OUTBOUND','ESEAL_CONTROL')" : 'app.outboundStage4CustomsSeal(false)') +
                            makeChoiceBtn('UJI KASUS', 'amber', 'Inspeksi Ulang Fisik E-Seal (Stickman)', 'Lihat ulang pemeriksaan fisik pintu belakang kontainer', '', 'app.inspectActiveEsealWithStickman()');
                    } else if (s === 4) {
                        stageTitle = tampered ? 'Alert Kabel E-Seal Terpotong' : 'E-Seal Dikunci BC · Cek Slot Kapal';
                        caseTitle = tampered ? 'Pemulihan Integritas E-Seal' : 'E-Seal Terkunci BC — Cek Slot Palka Kapal';
                        if (tampered) {
                            verdictTone = 'rose';
                            vTag = 'TAMPERED';
                            vText = 'Kabel E-Seal Putus';
                            caseDesc = `Sirkuit optik E-Seal ${eseal} terputus. Pulihkan segel oleh petugas Bea Cukai sebelum mengecek slot & memuat ke kapal.`;
                            choicesHtml =
                                makeChoiceBtn(useOpsiB ? 'KE SECURITY' : 'WAJIB', 'emerald', useOpsiB ? 'Pulihkan Segel di Audit Keamanan →' : 'Inspeksi & Kunci Ulang E-Seal BC', useOpsiB ? 'Buka Audit Keamanan untuk memulihkan E-Seal lalu kembali ke 3D' : 'Stickman menyegel ulang & membuka blokir', '', useOpsiB ? "app.openGuidedDeptForStage('OUTBOUND','ESEAL_CONTROL')" : 'app.outboundRestoreTamper()') +
                                makeChoiceBtn('CLOSE-UP', 'amber', 'Lihat Titik Kabel Putus', 'Zoom kamera ke segel belakang kontainer', '', 'app.inspectActiveEsealWithStickman()');
                        } else if (this.outboundState.isVesselSlotValidated) {
                            const erpOut = this.getContainerErpBilling(cNo);
                            if (erpOut.isBlocked) {
                                const invNo = erpOut.invoice ? erpOut.invoice.invoice_no : cNo;
                                const totStr = erpOut.invoice ? Number(erpOut.invoice.total_idr || 0).toLocaleString('id-ID') : '0';
                                verdictTone = 'amber';
                                vTag = 'ERP UNPAID';
                                vText = 'Menunggu Pelunasan ERP';
                                caseDesc = `Mode <b>Wajib Lunas ERP</b> aktif. Invoice <b class="font-mono">${invNo}</b> senilai <b>Rp ${totStr}</b> masih <b>UNPAID</b>. Lunasi agar WMS dapat memuat <b>${cNo}</b> ke [${slotId}].`;
                                choicesHtml =
                                    makeChoiceBtn('KE ERP BILLING', 'emerald', 'Buka ERP & Billing (Lunasi Invoice) →', `Lunasi ${invNo} (Rp ${totStr}) di ERP lalu otomatis balik ke 3D`, '', "app.openGuidedDeptForStage('OUTBOUND','ERP_GATE_CHECK')") +
                                    makeChoiceBtn('ERP PAY', 'slate', 'Lunasi Cepat 1-Klik di Sini', `Bayar cepat ${invNo} tanpa berpindah halaman`, '', `app.quickPayErpInvoice('${cNo}')`);
                            } else {
                                verdictTone = 'emerald';
                                vTag = slotId;
                                vText = erpOut.isUnpaid ? 'Slot Siap · ERP UNPAID' : 'Segel & Slot Siap Muat';
                                const erpWarnHtml = erpOut.isUnpaid
                                    ? ` <span class="text-amber-300 font-semibold">[Info ERP: ${erpOut.invoice.invoice_no} UNPAID — Rp ${Number(erpOut.invoice.total_idr || 0).toLocaleString('id-ID')}]</span>` : '';
                                caseDesc = `E-Seal ${eseal} dikunci Bea Cukai dan slot kapal [${slotId}] terverifikasi kosong (anti manipulasi slot). Siap dimuat STS Crane 02!${erpWarnHtml}`;
                                choicesHtml =
                                    makeChoiceBtn('EKSEKUSI', 'sky', `Muat ke Kapal [${slotId}] via STS Crane 02`, 'RTG -> Spine Road -> STS 02 -> Dek Kapal', '', 'app.outboundStage5LoadToShip(false)') +
                                    makeChoiceBtn('KE ERP BILLING', 'slate', 'Cek Invoice & ROI di ERP & Billing →', 'Inspeksi tagihan ekspor sebelum muat kapal', '', "app.openGuidedDeptForStage('OUTBOUND','ERP_GATE_CHECK')");
                            }
                        } else {
                            const dbSlots = (window.INITIAL_DB_DATA && window.INITIAL_DB_DATA.vesselSlots) || [];
                            const occVs = dbSlots.filter(v => v.container_no && v.slot_status !== 'EMPTY').length;
                            const targetCap = Math.max(1, Math.min(8, Number(this.vesselTargetCapacity || 4)));
                            verdictTone = 'emerald';
                            vTag = `SIAP MUAT · DEK ${occVs}/${targetCap}`;
                            vText = 'Parkir Blok C · E-Seal Terkunci';
                            caseDesc = `Kontainer ${cNo} resmi terparkir & disegel BC di Yard Blok C (${d.yard_slot || 'C'}). Anda bisa menambah/memproses kontainer lain di Blok C atau mulai memuat ke dek kapal (${occVs}/${targetCap}).`;
                            choicesHtml =
                                makeChoiceBtn(useOpsiB ? 'KE ERP -> SLOT' : 'MUAT KAPAL', 'emerald', useOpsiB ? `Cek ERP & Muat ke Dek Kapal (${occVs}/${targetCap})` : `Pilih Slot Dek Kapal (${occVs}/${targetCap})`, 'Muat kontainer ini ke slot dek kapal (kapal tetap sandar hingga penuh)', '', useOpsiB ? "app.openGuidedDeptForStage('OUTBOUND','ERP_GATE_CHECK')" : 'app.openVesselSlotPickerModal()') +
                                makeChoiceBtn('AKUMULASI YARD', 'slate', 'Tambah / Proses Kontainer Blok C Lain', 'Biarkan kontainer ini parkir di Blok C sambil menumpuk kontainer ekspor lain', '', "app.switchPage('input'); switchInputSimTab('OUTBOUND');");
                        }
                    } else {
                        const dbSlots = (window.INITIAL_DB_DATA && window.INITIAL_DB_DATA.vesselSlots) || [];
                        const occVs = dbSlots.filter(v => v.container_no && v.slot_status !== 'EMPTY').length;
                        const targetCap = Math.max(1, Math.min(8, Number(this.vesselTargetCapacity || 4)));
                        const isVesselFull = occVs >= targetCap;
                        stageTitle = isVesselFull ? `Dek Kapal Penuh (${occVs}/${targetCap})` : `Dimuat ke Dek (${occVs}/${targetCap})`;
                        caseTitle = isVesselFull ? `Manifest Kapal Penuh (${occVs}/${targetCap}) — Siap Berlayar` : `Ekspor ${cNo} Terparkir di Dek [${slotId}] (${occVs}/${targetCap})`;
                        verdictTone = isVesselFull ? 'emerald' : 'cyan';
                        vTag = `${occVs}/${targetCap} SLOT`;
                        vText = isVesselFull ? 'Manifest Penuh · Siap Berlayar' : `Menunggu ${targetCap - occVs} Slot Lagi`;
                        caseDesc = isVesselFull
                            ? `Seluruh target ${targetCap} slot dek kapal sudah terisi penuh. Klik Berangkatkan Kapal untuk memberangkatkan pelayaran ekspor.`
                            : `Kontainer ${cNo} sudah dimuat di [${slotId}]. Kapal tetap bersandar menunggu ${targetCap - occVs} kontainer ekspor lagi agar penuh sebelum berlayar.`;
                        choicesHtml = isVesselFull
                            ? makeChoiceBtn('KAPAL PENUH', 'emerald', `Berangkatkan Kapal (${occVs}/${targetCap} Penuh)`, 'Klakson kapal berbunyi & MV Meratus Nusantara berlayar keluar dermaga', '', 'app.sailVessel(false)') +
                              makeChoiceBtn('LAPORAN KPI', 'slate', 'Lihat Rapor KPI di Overview', 'Periksa update grafik & finansial PLB', '', "app.switchPage('dashboard');")
                            : makeChoiceBtn('MUAT BERIKUTNYA', 'sky', 'Pilih Kontainer Blok C Berikutnya', 'Lanjutkan pemuatan dari Yard Blok C hingga manifest kapal penuh', '', 'app.selectNextReadyOutboundContainer() || (app.switchPage("input"), switchInputSimTab("OUTBOUND"))') +
                              makeChoiceBtn('INPUT BARU', 'slate', 'Daftar Kontainer Outbound Baru', 'Tambahkan kontainer ekspor baru ke staging Yard Blok C', '', "app.switchPage('input'); switchInputSimTab('OUTBOUND');");
                    }
                } else {
                    const item = this.activeInboundContainer || {};
                    const cNo = item.container_no || 'BELUM DIPILIH';
                    const inbPreset = (window.plbContainerPresets && window.plbContainerPresets[cNo]) || 'NORMAL';
                    const decl = Number(item.declared_weight_kg || 18500);
                    const act = Number(item.actual_weight_kg || decl);
                    const devAbs = Math.abs(((act - decl) / Math.max(1, decl)) * 100);
                    const diffStr = (act >= decl ? '+' : '-') + devAbs.toFixed(2) + '%';
                    const isOver5 = devAbs > 5.0;
                    const rfid = (item.rfid_status || 'PENDING').toUpperCase();
                    const ceisa = (item.ceisa_status || 'WAITING').toUpperCase();
                    const esealSt = (item.eseal_status || 'LOCKED').toUpperCase();
                    const isAnomaly = isOver5 || rfid === 'MISMATCH' || ['JALUR_MERAH', 'HOLD', 'REJECTED', 'API_ERROR'].includes(ceisa) || esealSt === 'TAMPERED';
                    const uiStep = Math.min(5, Math.max(1, s <= 0 ? 1 : (s === 4 && esealSt !== 'UNLOCKED' ? 4 : (s < 5 ? s + 1 : 5))));

                    if (pill) pill.innerText = `INBOUND · TAHAP ${uiStep}/5`;
                    metricsHtml =
                        renderMetricCell('Manifes/Aktual', `${decl.toLocaleString('id-ID')}/${act.toLocaleString('id-ID')} kg`, isOver5 ? 'text-[#A32A29]' : 'text-[#1F6B48]') +
                        `<span class="text-[#C9BFA9]">·</span>` +
                        renderMetricCell('Deviasi', `${diffStr}`, isOver5 ? 'text-[#A32A29]' : 'text-[#1F6B48]') +
                        `<span class="text-[#C9BFA9]">·</span>` +
                        renderMetricCell('Scanner/CEISA', `${rfid}/${ceisa}`, isAnomaly ? 'text-[#A32A29]' : 'text-[#1F1D1A]') +
                        `<span class="text-[#C9BFA9]">·</span>` +
                        renderMetricCell('E-Seal', `${esealSt}`, esealSt === 'TAMPERED' ? 'text-[#A32A29]' : (esealSt === 'UNLOCKED' ? 'text-[#1F6B48]' : 'text-[#8F5B0A]'));

                    if (s <= 0) {
                        stageTitle = 'Pra-Kedatangan & Kapal Sandar (Tahap 1)';
                        caseTitle = 'Pre-Arrival Manifest Diterima WMS (1 Kontainer = 1 SKU)';
                        verdictTone = 'cyan';
                        vTag = 'E-SEAL LOCKED';
                        vText = 'Kapal Belum Sandar';
                        caseDesc = `Manifes ${cNo} (${item.bc_doc || '-'}) telah masuk otomatis sebelum kapal sandar (1 kontainer utuh, E-Seal ${item.eseal_id || '-'} LOCKED dari asal). Mulai sandar & bongkar kapal.`;
                        choicesHtml =
                            makeChoiceBtn('MULAI', 'sky', 'Kapal Sandar & Bongkar STS 01 (Tahap 1)', 'Kapal berlayar sandar di Berth 1 -> STS 01 bongkar ke truk internal', 'sm:col-span-2', 'app.triggerArrival()');
                    } else if (s === 1) {
                        stageTitle = 'Pemindaian Gate Scanner (Tanpa Buka Segel)';
                        caseTitle = 'Auto-Confirm RFID & Timbangan (Segel Tetap Terkunci)';
                        verdictTone = isOver5 ? 'rose' : 'emerald';
                        vTag = isOver5 ? `${diffStr} > 5%` : 'ON TRUCK';
                        vText = isOver5 ? 'Waspada Berat > 5%' : 'Siap Gate Scanner';
                        caseDesc = `Kontainer ${cNo} di atas truk internal. Lewati Portal Scanner & Weighbridge 60T untuk pencocokan manifes otomatis (E-Seal tetap terkunci).`;
                        choicesHtml =
                            makeChoiceBtn(useOpsiB ? 'KE WMS SCANNER' : 'REKOMENDASI', isOver5 ? 'rose' : 'sky', useOpsiB ? 'Buka Stasiun Scanner (WMS/WCS) →' : 'Jalankan Gate Scanner Auto-Confirm (Tahap 2)', useOpsiB ? 'Verifikasi berat & toleransi 5% di halaman WMS lalu otomatis balik ke 3D' : 'X-Ray & Timbangan otomatis sesuai manifes (E-Seal tetap LOCKED)', '', useOpsiB ? "app.openGuidedDeptForStage('INBOUND','SCANNER')" : "app.runInboundStage2Scanner(false, 'AUTO')") +
                            makeChoiceBtn('UJI ANOMALI', 'rose', 'Simulasi Deviasi Berat (+9.5%)', 'Uji deteksi MISMATCH di Gate-In Scanner', '', "app.runInboundStage2Scanner(false, 'MISMATCH')");
                    } else if (s === 2) {
                        stageTitle = 'Gate-In Selesai · Stacking Yard (RTG 02)';
                        caseTitle = 'Evaluasi Manifes & Penempatan Penampungan';
                        if (rfid === 'MISMATCH' || isOver5) {
                            verdictTone = 'rose';
                            vTag = `${diffStr} > 5%`;
                            vText = 'Anomali Scanner / Berat';
                            caseDesc = `Timbangan mendeteksi ${act.toLocaleString('id-ID')} kg vs manifes ${decl.toLocaleString('id-ID')} kg (${diffStr}). Verifikasi ulang atau tahan di Blok B.`;
                            choicesHtml =
                                makeChoiceBtn('KOREKSI', 'emerald', 'Verifikasi Ulang & Cocokkan', 'Kalibrasi ulang -> MATCHED agar lolos ke Blok A', '', 'app.retryInboundScanner()') +
                                makeChoiceBtn('ISOLASI', 'amber', 'Tahan di Yard Karantina Blok B', 'Autorisasi & isolasi kontainer di Blok B (Tahap 3)', '', 'app.inboundScannerHoldAuthorized=true; app.inboundStage3YardPenampungan()');
                        } else {
                            verdictTone = 'emerald';
                            vTag = `${diffStr} <= 5%`;
                            vText = 'Manifes Sesuai';
                            caseDesc = `Identitas ${cNo} dan timbangan (${diffStr}) cocok dengan manifes BC 2.3. Tempatkan ke Penampungan Blok A atau uji skenario karantina.`;
                            choicesHtml =
                                makeChoiceBtn(useOpsiB ? 'KE WMS YARD' : 'REKOMENDASI', 'emerald', useOpsiB ? 'Buka Peta Yard 108-Lot (WMS) →' : 'Tempatkan di Yard Blok A (Tahap 3)', useOpsiB ? 'Tetapkan Lot Blok A/B di halaman WMS lalu otomatis balik ke animasi RTG 3D' : 'Gate terbuka >= 80% -> Stacking oleh RTG 02', '', useOpsiB ? "app.openGuidedDeptForStage('INBOUND','YARD_STACK')" : 'app.inboundStage3YardPenampungan()') +
                                makeChoiceBtn('UJI KASUS', 'rose', 'Simulasi Deviasi +9.5% -> Blok B', 'Ubah berat > 5% & alihkan ke Blok B Karantina', '', 'app.inboundSimulateAnomalyQuarantine()');
                        }
                    } else if (s === 3) {
                        const queuedInb = ((window.INITIAL_DB_DATA && window.INITIAL_DB_DATA.inboundManifest) || []).filter(i => Number(i.current_stage || 0) <= 0).length;
                        stageTitle = 'Terparkir di Bonded Yard PLB · CEISA 4.0';
                        caseTitle = 'Kontainer Ditimbun di PLB — Pilih Bongkar Lanjutan atau Pengeluaran';
                        const isBadCeisa = isOver5 || inbPreset === 'JALUR_MERAH' || inbPreset === 'CUSTOMS_REJECTED';
                        verdictTone = isBadCeisa ? 'rose' : 'cyan';
                        vTag = isBadCeisa ? 'WASPADA' : 'BONDED YARD';
                        vText = isBadCeisa ? `Skenario Hold / Reject` : `Terparkir di ${item.yard_slot || 'A1-1'}`;
                        caseDesc = queuedInb > 0
                            ? `Kontainer ${cNo} aman ditimbun di Slot ${item.yard_slot || 'A1-1'} (pajak 18,5% ditangguhkan). Masih ada <b>${queuedInb} kontainer</b> di dek kapal impor, atau lanjutkan pengeluaran (CEISA 4.0) untuk kontainer ini.`
                            : (isBadCeisa
                                ? `Kontainer ${cNo} di Yard Slot ${item.yard_slot || '-'} menandai skenario bermasalah/anomali. Proses keputusan di halaman CEISA 4.0.`
                                : `Kontainer ${cNo} terparkir di Slot ${item.yard_slot || 'A1-1'}. Proses penerbitan SPPB Hijau atau Jalur Merah di halaman CEISA 4.0 (Tahap 4A).`);
                        const ceisaBtn = useOpsiB
                            ? makeChoiceBtn('KE CEISA 4.0', isBadCeisa ? 'rose' : 'emerald', 'Proses Pengeluaran di CEISA 4.0 →', 'Terbitkan SPPB Hijau, Jalur Merah, atau Rejected → otomatis balik ke 3D', '', "app.openGuidedDeptForStage('INBOUND','CUSTOMS_DECISION')")
                            : makeChoiceBtn('REKOMENDASI', 'emerald', 'Terbitkan SPPB Hijau (200 OK)', 'Clearance disetujui di CEISA -> siap lepas E-Seal (4B)', '', "const sc=document.getElementById('sel-scenario'); if(sc) sc.value='SPPB_HIJAU'; app.triggerAPI()");
                        choicesHtml = queuedInb > 0
                            ? makeChoiceBtn('BONGKAR LANJUTAN', 'sky', `Bongkar Kargo Berikutnya di Kapal (Sisa ${queuedInb})`, 'Biarkan kontainer ini terparkir di PLB & bongkar kontainer berikutnya dari kapal bersandar', '', 'app.selectNextQueuedInboundContainer()') + ceisaBtn
                            : ceisaBtn + (!useOpsiB ? makeChoiceBtn('UJI ANOMALI', 'rose', 'Tahan Jalur Merah (Blok B)', 'Blokir rilis & alihkan pemeriksaan fisik ke Blok B', '', "const sc=document.getElementById('sel-scenario'); if(sc) sc.value='JALUR_MERAH'; app.triggerAPI()") : '');
                    } else if (s === 4) {
                        stageTitle = 'CEISA 4.0 & Kontrol E-Seal';
                        if (esealSt === 'TAMPERED' || this.state.isTampered) {
                            caseTitle = 'Penanganan Darurat E-Seal Tampered';
                            verdictTone = 'rose';
                            vTag = 'TAMPERED';
                            vText = 'Kabel E-Seal Putus';
                            caseDesc = `Gate-Out diblokir sampai petugas Bea Cukai menyegel ulang E-Seal ${item.eseal_id}.`;
                            choicesHtml =
                                makeChoiceBtn(useOpsiB ? 'KE SECURITY' : 'WAJIB', 'emerald', useOpsiB ? 'Pulihkan Segel di Audit Keamanan →' : 'Pulihkan & Segel Ulang (Stickman)', useOpsiB ? 'Buka Audit Keamanan untuk memulihkan E-Seal lalu kembali ke 3D' : 'Stickman menyegel ulang E-Seal ke status LOCKED', 'sm:col-span-2', useOpsiB ? "app.openGuidedDeptForStage('INBOUND','ESEAL_CONTROL')" : 'app.restoreInboundTamper()');
                        } else if (ceisa === 'SPPB_HIJAU' && esealSt === 'UNLOCKED') {
                            stageTitle = 'Gate-Out & Rilis ke Customer';
                            const erpInb = this.getContainerErpBilling(cNo);
                            if (erpInb.isBlocked) {
                                const invNo = erpInb.invoice ? erpInb.invoice.invoice_no : cNo;
                                const totStr = erpInb.invoice ? Number(erpInb.invoice.total_idr || 0).toLocaleString('id-ID') : '0';
                                caseTitle = 'Tahap 5 Ditahan — Menunggu Pelunasan ERP';
                                verdictTone = 'amber';
                                vTag = 'ERP UNPAID';
                                vText = 'Invoice Belum Lunas';
                                caseDesc = `SPPB Hijau & E-Seal UNLOCKED sudah beres, namun Mode <b>Wajib Lunas ERP</b> aktif. Lunasi Invoice <b class="font-mono">${invNo}</b> (<b>Rp ${totStr}</b>) untuk membuka Gate-Out.`;
                                choicesHtml =
                                    makeChoiceBtn('KE ERP BILLING', 'emerald', 'Buka ERP & Billing (Lunasi Invoice) →', `Lunasi ${invNo} (Rp ${totStr}) di ERP lalu otomatis Gate-Out di 3D`, '', "app.openGuidedDeptForStage('INBOUND','ERP_GATE_CHECK')") +
                                    makeChoiceBtn('ERP PAY', 'slate', 'Lunasi Cepat 1-Klik di Sini', `Bayar cepat ${invNo} tanpa berpindah halaman`, '', `app.quickPayErpInvoice('${cNo}')`);
                            } else {
                                caseTitle = 'SPPB Hijau & E-Seal Terbuka — Siap Gate-Out';
                                verdictTone = 'emerald';
                                vTag = erpInb.isUnpaid ? 'ERP UNPAID' : 'SIAP OUT';
                                vText = erpInb.isUnpaid ? 'E-Seal Unlocked · ERP UNPAID' : 'E-Seal Unlocked';
                                const erpWarnHtml = erpInb.isUnpaid
                                    ? ` <span class="text-amber-300 font-semibold">[Info ERP: ${erpInb.invoice.invoice_no} UNPAID — Rp ${Number(erpInb.invoice.total_idr || 0).toLocaleString('id-ID')}]</span>` : '';
                                caseDesc = `E-Seal ${item.eseal_id} sudah UNLOCKED & SPPB Hijau aktif. Cek tagihan di ERP atau langsung Gate-Out ke customer (Tahap 5).${erpWarnHtml}`;
                                choicesHtml =
                                    makeChoiceBtn(useOpsiB ? 'KE ERP -> OUT' : 'EKSEKUSI', 'emerald', useOpsiB ? 'Cek ERP & Otorisasi Gate-Out (Tahap 5) →' : 'Proses Gate-Out ke Customer (Tahap 5)', useOpsiB ? 'Lihat rincian billing & pajak PLB di ERP lalu otomatis Gate-Out di 3D' : 'RTG -> Truk Eksternal -> Gate Out (Palang >= 80%)', '', useOpsiB ? "app.openGuidedDeptForStage('INBOUND','ERP_GATE_CHECK')" : 'app.assignExternalTruckTMS()') +
                                    makeChoiceBtn('LANGSUNG OUT', 'slate', 'Langsung Gate-Out di 3D', 'Jalankan truk eksternal langsung tanpa buka ERP', '', 'app.assignExternalTruckTMS()');
                            }
                        } else if (ceisa === 'SPPB_HIJAU') {
                            caseTitle = 'SPPB Hijau Terbit — Pelepasan E-Seal (4B)';
                            verdictTone = 'emerald';
                            vTag = 'SPPB HIJAU';
                            vText = 'Clearance Disetujui';
                            caseDesc = `CEISA 4.0 menerbitkan SPPB Jalur Hijau. Otorisasi pelepasan E-Seal ${item.eseal_id} (atau uji sabotase kabel) di Audit Keamanan.`;
                            choicesHtml = useOpsiB
                                ? makeChoiceBtn('KE SECURITY', inbPreset === 'ESEAL_TAMPER' ? 'rose' : 'emerald', 'Buka Audit Keamanan (Kontrol E-Seal) →', inbPreset === 'ESEAL_TAMPER' ? 'Uji Potong Kabel (Tamper) atau Buka E-Seal → otomatis balik ke 3D' : 'Klik Buka E-Seal JT701 di Audit Keamanan → otomatis balik ke Stickman 3D', 'sm:col-span-2', "app.openGuidedDeptForStage('INBOUND','ESEAL_CONTROL')")
                                : (
                                    makeChoiceBtn('REKOMENDASI', 'emerald', 'Buka E-Seal (Stickman POV 4B)', 'Stickman melepas segel & update DB UNLOCKED', '', 'app.confirmReleaseInboundEseal()') +
                                    makeChoiceBtn('UJI SABOTASE', 'rose', 'Simulasi Potong Kabel E-Seal', 'Stickman memotong kabel + alarm tamper', '', 'app.triggerSabotage()')
                                );
                        } else {
                            caseTitle = `Tindak Lanjut Pabean (${ceisa})`;
                            verdictTone = ['JALUR_MERAH', 'HOLD', 'REJECTED', 'API_ERROR'].includes(ceisa) ? 'rose' : 'cyan';
                            vTag = ceisa;
                            vText = `Status ${ceisa} (E-Seal Locked)`;
                            caseDesc = `Status kepabeanan ${cNo} saat ini <b>${ceisa}</b>. Selesaikan pemeriksaan fisik / revisi dokumen di CEISA 4.0 untuk menerbitkan SPPB Hijau.`;
                            choicesHtml =
                                makeChoiceBtn(useOpsiB ? 'KE CEISA 4.0' : 'SELESAIKAN', 'emerald', useOpsiB ? 'Revisi / Setujui di CEISA 4.0 →' : 'Setujui Inspeksi -> SPPB Hijau', useOpsiB ? 'Buka CEISA 4.0 untuk menerbitkan SPPB Hijau lalu kembali ke 3D' : 'Verifikasi sesuai & terbitkan SPPB_HIJAU', '', useOpsiB ? "app.openGuidedDeptForStage('INBOUND','CUSTOMS_DECISION')" : 'app.resolveCustomsHoldToGreen()') +
                                makeChoiceBtn('KIRIM ULANG', 'sky', 'Kirim Ulang Verifikasi CEISA', 'Ajukan ulang request CEISA sesuai skenario aktif', '', 'app.triggerAPI(true)');
                        }
                    } else {
                        stageTitle = 'Gate-Out & Rilis ke Customer';
                        caseTitle = `Kontainer ${cNo} Selesai (COMPLETED)`;
                        verdictTone = 'emerald';
                        vTag = 'COMPLETED';
                        vText = 'Rilis Tuntas';
                        caseDesc = `Kontainer ${cNo} resmi keluar ke customer dan slot yard dikosongkan di database.`;
                        choicesHtml =
                            makeChoiceBtn('LAPORAN KPI', 'emerald', 'Lihat Rapor KPI & MAE/MAPE di Overview →', 'Periksa update grafik, WCS PLC, dan finansial PLB', '', "app.switchPage('dashboard');") +
                            makeChoiceBtn('BARU', 'sky', 'Input Kontainer Inbound Baru', 'Buka Registrasi Kargo untuk skenario berikutnya', '', "app.switchPage('input'); switchInputSimTab('INBOUND');");
                    }
                }

                const toneMap = {
                    emerald: ['bg-[#EBF5EE] border-[#BBDCC6] text-[#1F6B48]', 'bg-[#16A34A]'],
                    rose: ['bg-[#FBECEB] border-[#E8BCB9] text-[#A32A29]', 'bg-[#DC2626]'],
                    cyan: ['bg-[#E6F0F4] border-[#B4CED9] text-[#1B4D63]', 'bg-[#1B4D63]'],
                    amber: ['bg-[#FBF3E0] border-[#EBD39D] text-[#8F5B0A]', 'bg-[#D97706]']
                };
                const [bCls, dCls] = toneMap[verdictTone] || toneMap.cyan;
                if (verdictBanner) verdictBanner.className = `hidden sm:inline-flex items-center gap-1.5 px-2 py-0.5 rounded text-[11px] font-semibold border ${bCls}`;
                if (verdictDot) verdictDot.className = `w-1.5 h-1.5 rounded-full shrink-0 ${dCls}`;
                if (verdictText) verdictText.innerText = vText;
                if (verdictTag) verdictTag.innerText = vTag;
                if (verdictMob) verdictMob.innerText = `${vText} (${vTag})`;

                if (badge) badge.innerText = stageTitle;
                if (titleEl) titleEl.innerText = caseTitle;
                if (descEl) descEl.innerHTML = caseDesc;
                if (metricsEl) metricsEl.innerHTML = metricsHtml;
                if (gridEl) gridEl.innerHTML = choicesHtml;
                overlay.classList.remove('hidden');
            }
        };

        window.app = app;

        
        // PHASE 6 — reliable floating dropdown controller
