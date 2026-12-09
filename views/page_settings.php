<?php // views/page_settings.php — Modul 6: Pengaturan Sistem PLB ?>
<div id="page-settings" class="hidden w-full h-full overflow-y-auto flex flex-col bg-[#F4EFE6] text-[#1F1D1A]"> <!-- TOPBAR --> <div class="flex-shrink-0 px-6 py-4 bg-[#FBF9F5] border-b border-[#DDD5C5] flex items-center justify-between"> <div> <div class="text-[11px] font-mono uppercase tracking-wider text-[#756C5F]">KONFIGURASI · PLB-TOS</div> <h1 class="text-xl font-semibold text-[#1F1D1A] mt-0.5">Pengaturan Sistem</h1> <p class="text-xs text-[#544D44] mt-0.5">Konfigurasi sistem, pengguna, API, dan preferensi notifikasi PLB Command Center.</p> </div> <div class="flex items-center gap-3"> <span class="text-xs text-[#756C5F] font-mono">v4.0 · PLB-TOS</span> <button id="btn-save-all-settings" onclick="saveAllSettings(this)" class="inline-flex items-center gap-1.5 px-3.5 py-1.5 bg-[#1B4D63] hover:bg-[#143B4D] text-white text-xs font-semibold rounded transition"> <i data-lucide="check" class="w-3.5 h-3.5"></i> <span>Simpan Perubahan</span> </button> </div> </div> <!-- MAIN SETTINGS LAYOUT: SIDEBAR TABS + CONTENT PANEL --> <div class="flex flex-1 overflow-hidden"> <!-- LEFT SETTINGS NAV --> <div class="w-52 flex-shrink-0 bg-[#FBF9F5] border-r border-[#DDD5C5] py-4 flex flex-col gap-1 px-2 overflow-y-auto"> <?php
            $settingsTabs = [
                ['id' => 'profile',        'icon' => 'user',    'label' => 'Profil & Pengguna'],
                ['id' => 'api',            'icon' => 'plug',    'label' => 'Koneksi API'],
                ['id' => 'notif',          'icon' => 'bell',    'label' => 'Notifikasi'],
                ['id' => 'security_cfg',   'icon' => 'shield',  'label' => 'Keamanan'],
                ['id' => 'appearance',     'icon' => 'palette', 'label' => 'Tampilan'],
                ['id' => 'sysinfo',        'icon' => 'server',  'label' => 'Info Sistem'],
            ];
            foreach ($settingsTabs as $i => $tab):
                $isFirst = $i === 0;
            ?> <button id="stab-btn-<?= $tab['id'] ?>" onclick="switchSettingsTab('<?= $tab['id'] ?>')" class="<?= $isFirst ? 'w-full flex items-center gap-2.5 px-3 py-2 rounded text-xs font-semibold bg-[#E6F0F4] text-[#1B4D63]' : 'w-full flex items-center gap-2.5 px-3 py-2 rounded text-xs font-medium text-[#544D44] hover:bg-[#F4EFE6] hover:text-[#1F1D1A] transition' ?>"> <i data-lucide="<?= $tab['icon'] ?>" class="w-4 h-4 shrink-0"></i> <span><?= $tab['label'] ?></span> </button> <?php endforeach; ?> <div class="flex-1"></div> <div class="px-3 py-3 text-[11px] text-[#756C5F] border-t border-[#DDD5C5] mt-2 font-mono"> PT MTO · PLB·TOS<br> <span class="text-[#393939] font-medium">Build: 2026.12-mto</span> </div> </div> <!-- RIGHT SETTINGS CONTENT --> <div class="flex-1 overflow-y-auto p-6"> <!-- ============================================================ --> <!-- TAB 1: PROFIL & PENGGUNA                                     --> <!-- ============================================================ --> <div id="stab-content-profile" class="space-y-6"> <h2 class="text-sm font-semibold text-[#1F1D1A] border-b border-[#DDD5C5] pb-2">Profil Pengguna &amp; Manajemen Akun</h2> <!-- Current User Card --> <div class="bg-[#FBF9F5] rounded-md border border-[#DDD5C5] p-5 flex items-center gap-5"> <div class="w-14 h-14 rounded-md bg-[#EFE9DE] flex items-center justify-center text-[#1F1D1A] text-lg font-bold font-mono flex-shrink-0">MTO</div> <div> <div class="text-sm font-semibold text-[#1F1D1A]">Administrator PT MTO</div> <div class="text-xs text-[#544D44] font-mono">ops@marundaterminal.co.id</div> <div class="flex items-center gap-2 mt-1.5"> <span class="px-2 py-0.5 bg-[#E6F0F4] text-[#143B4D] border border-[#B4CED9] text-[11px] font-mono font-semibold rounded">Super Admin</span> <span class="px-2 py-0.5 bg-[#DEFBE6] text-[#0E6027] border border-[#A7F0BA] text-[11px] font-mono font-semibold rounded">Aktif</span> </div> </div> <div class="ml-auto"> <button type="button" onclick="document.querySelector('#stab-content-profile input')?.focus()" class="px-3.5 py-1.5 border border-[#C6C6C6] text-[#1F1D1A] text-xs rounded hover:bg-[#F4EFE6] transition font-medium">Edit Profil</button> </div> </div> <!-- Form Fields --> <div class="bg-[#FBF9F5] rounded-md border border-[#DDD5C5] overflow-hidden"> <div class="px-4 py-3 border-b border-[#DDD5C5] bg-[#F4EFE6]"> <h3 class="text-xs font-semibold uppercase tracking-wider text-[#1F1D1A]">Informasi Akun Korporasi</h3> </div> <div class="p-5 grid grid-cols-1 md:grid-cols-2 gap-4"> <div> <label class="block text-[11px] font-semibold text-[#544D44] mb-1">Nama Lengkap</label> <input type="text" value="Administrator PT Marunda Terminal Otomasi" class="w-full px-3 py-2 text-xs border border-[#C6C6C6] rounded focus:outline-none focus:border-[#1B4D63] text-[#1F1D1A]"> </div> <div> <label class="block text-[11px] font-semibold text-[#544D44] mb-1">Email Korporasi</label> <input type="email" value="ops@marundaterminal.co.id" class="w-full px-3 py-2 text-xs border border-[#C6C6C6] rounded focus:outline-none focus:border-[#1B4D63] text-[#1F1D1A] font-mono"> </div> <div> <label class="block text-[11px] font-semibold text-[#544D44] mb-1">Nomor Telepon</label> <input type="text" value="+62 21 4485-0800" class="w-full px-3 py-2 text-xs border border-[#C6C6C6] rounded focus:outline-none focus:border-[#1B4D63] text-[#1F1D1A] font-mono"> </div> <div> <label class="block text-xs font-semibold text-slate-500 mb-1.5">Departemen</label> <select class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500/40 focus:border-blue-500 text-slate-700 bg-[#FBF9F5]"> <option>IT & Sistem Informasi</option> <option>Operasional Logistik</option> <option>Kepabeanan & Cukai</option> <option>Manajemen Keamanan</option> </select> </div> </div> </div> <!-- User Role Table --> <div class="bg-[#FBF9F5] rounded-xl border border-slate-200 shadow-sm overflow-hidden"> <div class="p-4 border-b border-slate-100 bg-slate-50 flex items-center justify-between"> <h3 class="text-sm font-bold text-slate-700">Daftar Pengguna & Peran (Role)</h3> <button type="button" onclick="addSettingsUser()" class="flex items-center gap-1.5 px-3 py-1.5 bg-blue-600 text-white text-xs font-semibold rounded-lg hover:bg-blue-700 transition"> <span>+</span> Tambah Pengguna
                        </button> </div> <table class="w-full text-sm"> <thead> <tr class="border-b border-slate-100 bg-slate-50/50"> <th class="text-left text-xs font-semibold text-slate-500 uppercase tracking-wide px-4 py-3">Nama</th> <th class="text-left text-xs font-semibold text-slate-500 uppercase tracking-wide px-4 py-3">Email</th> <th class="text-left text-xs font-semibold text-slate-500 uppercase tracking-wide px-4 py-3">Peran</th> <th class="text-left text-xs font-semibold text-slate-500 uppercase tracking-wide px-4 py-3">Status</th> <th class="text-right text-xs font-semibold text-slate-500 uppercase tracking-wide px-4 py-3">Aksi</th> </tr> </thead> <tbody id="settings-users-tbody" class="divide-y divide-slate-100"> <?php
                            $users = [
                                ['name' => 'Syalom Jovanka Putri Wardono', 'email' => 'syalom@marundaterminal.co.id',  'role' => 'Lead Architect & QA', 'role_color' => 'bg-[#E6F0F4] text-[#143B4D]', 'status' => 'Aktif', 'status_color' => 'bg-[#DEFBE6] text-[#0E6027]'],
                                ['name' => 'Riyu Abadi Samudra',           'email' => 'riyu@marundaterminal.co.id',    'role' => 'Hardware & MHE',      'role_color' => 'bg-[#F6F2FF] text-[#491D8B]', 'status' => 'Aktif', 'status_color' => 'bg-[#DEFBE6] text-[#0E6027]'],
                                ['name' => 'Maulana Malik Ibrahim',        'email' => 'maulana@marundaterminal.co.id', 'role' => 'Software & ERP',      'role_color' => 'bg-[#E6F0F4] text-[#143B4D]', 'status' => 'Aktif', 'status_color' => 'bg-[#DEFBE6] text-[#0E6027]'],
                                ['name' => 'Muhammad Saamii',              'email' => 'saamii@marundaterminal.co.id',  'role' => 'Data Integration',    'role_color' => 'bg-[#DEFBE6] text-[#0E6027]', 'status' => 'Aktif', 'status_color' => 'bg-[#DEFBE6] text-[#0E6027]'],
                                ['name' => 'Petugas Hanggar DJBC',         'email' => 'ceisa.hanggar@beacukai.go.id',  'role' => 'Otoritas Bea Cukai',  'role_color' => 'bg-[#FCF4D6] text-[#8E6A00]', 'status' => 'Aktif', 'status_color' => 'bg-[#DEFBE6] text-[#0E6027]'],
                            ];
                            foreach ($users as $u):
                            ?> <tr class="hover:bg-slate-50/60 transition"> <td class="px-4 py-3 font-medium text-slate-800"><?= $u['name'] ?></td> <td class="px-4 py-3 text-slate-500 font-mono text-xs"><?= $u['email'] ?></td> <td class="px-4 py-3"><span class="px-2 py-0.5 <?= $u['role_color'] ?> text-xs font-semibold rounded-full"><?= $u['role'] ?></span></td> <td class="px-4 py-3"><span class="px-2 py-0.5 <?= $u['status_color'] ?> text-xs font-semibold rounded-full"><?= $u['status'] ?></span></td> <td class="px-4 py-3 text-right"> <button type="button" onclick="toggleSettingsUserStatus(this)" class="text-xs text-blue-600 hover:text-blue-800 font-medium mr-3">Toggle Status</button> <button type="button" onclick="this.closest('tr').remove()" class="text-xs text-rose-500 hover:text-rose-700 font-medium">Hapus</button> </td> </tr> <?php endforeach; ?> </tbody> </table> </div> </div> <!-- ============================================================ --> <!-- TAB 2: KONEKSI API                                           --> <!-- ============================================================ --> <div id="stab-content-api" class="space-y-6 hidden"> <h2 class="text-base font-bold text-slate-700 border-b border-slate-200 pb-2"> Konfigurasi Endpoint API & Integrasi</h2> <!-- CEISA 4.0 API --> <div class="bg-[#FBF9F5] rounded-xl border border-slate-200 shadow-sm overflow-hidden"> <div class="p-4 border-b border-slate-100 bg-slate-50 flex items-center justify-between"> <div class="flex items-center gap-2"> <div class="w-2.5 h-2.5 rounded-full bg-emerald-500"></div> <h3 class="text-sm font-bold text-slate-700">Gateway CEISA 4.0 (Bea & Cukai)</h3> </div> <span class="px-2.5 py-1 bg-emerald-100 text-emerald-700 text-xs font-bold rounded-full">● TERHUBUNG</span> </div> <div class="p-5 grid grid-cols-2 gap-4"> <div class="col-span-2"> <label class="block text-xs font-semibold text-slate-500 mb-1.5">Base URL Endpoint</label> <input type="url" value="https://gateway.beacukai.go.id/api/ceisa/v4" class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg font-mono text-slate-700 focus:outline-none focus:ring-2 focus:ring-blue-500/40 focus:border-blue-500"> </div> <div> <label class="block text-xs font-semibold text-slate-500 mb-1.5">Client ID</label> <input type="text" value="PLB-KJBC-2024-PROD" class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg font-mono text-slate-700 focus:outline-none focus:ring-2 focus:ring-blue-500/40 focus:border-blue-500"> </div> <div> <label class="block text-xs font-semibold text-slate-500 mb-1.5">Client Secret</label> <div class="flex gap-2"> <input type="password" id="ceisa-secret-input" value="sk_prod_xK9mN2pQ7rVt3wLz" class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg font-mono text-slate-700 focus:outline-none focus:ring-2 focus:ring-blue-500/40 focus:border-blue-500"> <button onclick="toggleSecret('ceisa-secret-input')" class="px-3 py-2 border border-slate-300 rounded-lg text-slate-500 hover:text-slate-800 hover:bg-slate-50 transition text-sm"></button> </div> </div> <div> <label class="block text-xs font-semibold text-slate-500 mb-1.5">Timeout (detik)</label> <input type="number" value="30" class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg text-slate-700 focus:outline-none focus:ring-2 focus:ring-blue-500/40 focus:border-blue-500"> </div> <div> <label class="block text-xs font-semibold text-slate-500 mb-1.5">Lingkungan</label> <select class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500/40 focus:border-blue-500 text-slate-700 bg-[#FBF9F5]"> <option selected>Production</option> <option>Staging</option> <option>Development (Mock)</option> </select> </div> <div class="col-span-2 flex gap-3 pt-1"> <button onclick="testApiConnection('ceisa')" class="flex items-center gap-2 px-4 py-2 border-2 border-blue-600 text-blue-600 hover:bg-blue-50 text-sm font-semibold rounded-lg transition"> Tes Koneksi
                            </button> <div id="api-test-result-ceisa" class="hidden items-center gap-2 px-3 py-2 bg-emerald-50 border border-emerald-200 rounded-lg text-sm text-emerald-700 font-medium"> 200 OK — Latency: 14ms
                            </div> </div> </div> </div> <!-- RFID Gateway --> <div class="bg-[#FBF9F5] rounded-xl border border-slate-200 shadow-sm overflow-hidden"> <div class="p-4 border-b border-slate-100 bg-slate-50 flex items-center justify-between"> <div class="flex items-center gap-2"> <div class="w-2.5 h-2.5 rounded-full bg-emerald-500"></div> <h3 class="text-sm font-bold text-slate-700">RFID Gateway (Gate Reader)</h3> </div> <span class="px-2.5 py-1 bg-emerald-100 text-emerald-700 text-xs font-bold rounded-full">● TERHUBUNG</span> </div> <div class="p-5 grid grid-cols-2 gap-4"> <div> <label class="block text-xs font-semibold text-slate-500 mb-1.5">Host / IP Address</label> <input type="text" value="192.168.10.55" class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg font-mono text-slate-700 focus:outline-none focus:ring-2 focus:ring-blue-500/40 focus:border-blue-500"> </div> <div> <label class="block text-xs font-semibold text-slate-500 mb-1.5">Port</label> <input type="number" value="5084" class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg font-mono text-slate-700 focus:outline-none focus:ring-2 focus:ring-blue-500/40 focus:border-blue-500"> </div> <div class="col-span-2 flex gap-3 pt-1"> <button onclick="testApiConnection('rfid')" class="flex items-center gap-2 px-4 py-2 border-2 border-blue-600 text-blue-600 hover:bg-blue-50 text-sm font-semibold rounded-lg transition"> Tes Koneksi
                            </button> <div id="api-test-result-rfid" class="hidden items-center gap-2 px-3 py-2 bg-emerald-50 border border-emerald-200 rounded-lg text-sm text-emerald-700 font-medium"> Socket OK — Device: ImpinjR420
                            </div> </div> </div> </div> <!-- IoT E-Seal --> <div class="bg-[#FBF9F5] rounded-xl border border-slate-200 shadow-sm overflow-hidden"> <div class="p-4 border-b border-slate-100 bg-slate-50 flex items-center justify-between"> <div class="flex items-center gap-2"> <div class="w-2.5 h-2.5 rounded-full bg-amber-400"></div> <h3 class="text-sm font-bold text-slate-700">IoT E-Seal Broker (MQTT)</h3> </div> <span class="px-2.5 py-1 bg-amber-100 text-amber-700 text-xs font-bold rounded-full"> INTERMITTENT</span> </div> <div class="p-5 grid grid-cols-2 gap-4"> <div> <label class="block text-xs font-semibold text-slate-500 mb-1.5">Broker Host</label> <input type="text" value="mqtt.plb-iot.internal" class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg font-mono text-slate-700 focus:outline-none focus:ring-2 focus:ring-blue-500/40 focus:border-blue-500"> </div> <div> <label class="block text-xs font-semibold text-slate-500 mb-1.5">Port</label> <input type="number" value="1883" class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg font-mono text-slate-700 focus:outline-none focus:ring-2 focus:ring-blue-500/40 focus:border-blue-500"> </div> <div> <label class="block text-xs font-semibold text-slate-500 mb-1.5">Topic Subscribe</label> <input type="text" value="plb/eseal/+/telemetry" class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg font-mono text-slate-700 focus:outline-none focus:ring-2 focus:ring-blue-500/40 focus:border-blue-500"> </div> <div> <label class="block text-xs font-semibold text-slate-500 mb-1.5">QoS Level</label> <select class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500/40 focus:border-blue-500 text-slate-700 bg-[#FBF9F5]"> <option>QoS 0 — At Most Once</option> <option selected>QoS 1 — At Least Once</option> <option>QoS 2 — Exactly Once</option> </select> </div> </div> </div> </div> <!-- ============================================================ --> <!-- TAB 3: NOTIFIKASI                                            --> <!-- ============================================================ --> <div id="stab-content-notif" class="space-y-6 hidden"> <h2 class="text-base font-bold text-slate-700 border-b border-slate-200 pb-2"> Preferensi Notifikasi & Alert</h2> <div class="bg-[#FBF9F5] rounded-xl border border-slate-200 shadow-sm overflow-hidden"> <div class="p-4 border-b border-slate-100 bg-slate-50"> <h3 class="text-sm font-bold text-slate-700">Saluran Notifikasi</h3> <p class="text-xs text-slate-500 mt-0.5">Pilih saluran yang aktif untuk menerima peringatan sistem.</p> </div> <div class="p-5 space-y-4"> <?php
                        $notifChannels = [
                            ['icon' => '', 'label' => 'Email Notifikasi', 'desc' => 'Kirim alert via SMTP ke alamat email terdaftar', 'enabled' => true],
                            ['icon' => '', 'label' => 'WhatsApp (via Fonnte API)', 'desc' => 'Kirim peringatan ke nomor WhatsApp operator', 'enabled' => true],
                            ['icon' => '', 'label' => 'Browser Push Notification', 'desc' => 'Notifikasi pop-up di browser saat aplikasi terbuka', 'enabled' => false],
                            ['icon' => '', 'label' => 'SMS Gateway', 'desc' => 'SMS ke nomor darurat saat deteksi pelanggaran E-Seal', 'enabled' => false],
                        ];
                        foreach ($notifChannels as $c):
                        ?> <div class="flex items-center justify-between py-3 border-b border-slate-100 last:border-0"> <div class="flex items-center gap-3"> <span class="text-xl"><?= $c['icon'] ?></span> <div> <div class="text-sm font-semibold text-slate-700"><?= $c['label'] ?></div> <div class="text-xs text-slate-500"><?= $c['desc'] ?></div> </div> </div> <button onclick="this.classList.toggle('bg-blue-600'); this.classList.toggle('bg-slate-300'); this.querySelector('span').classList.toggle('translate-x-5'); this.querySelector('span').classList.toggle('translate-x-0.5');" class="relative inline-flex h-6 w-11 items-center rounded-full transition-colors duration-200 ease-in-out <?= $c['enabled'] ? 'bg-blue-600' : 'bg-slate-300' ?>"> <span class="inline-block h-4 w-4 transform rounded-full bg-[#FBF9F5] shadow-sm transition-transform duration-200 ease-in-out <?= $c['enabled'] ? 'translate-x-5' : 'translate-x-0.5' ?>"></span> </button> </div> <?php endforeach; ?> </div> </div> <div class="bg-[#FBF9F5] rounded-xl border border-slate-200 shadow-sm overflow-hidden"> <div class="p-4 border-b border-slate-100 bg-slate-50"> <h3 class="text-sm font-bold text-slate-700">Ambang Batas Alert (Threshold)</h3> </div> <div class="p-5 grid grid-cols-2 gap-4"> <div> <label class="block text-xs font-semibold text-slate-500 mb-1.5">Selisih Berat Timbangan (Max %)</label> <div class="flex items-center gap-2"> <input type="number" value="5" class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg text-slate-700 focus:outline-none focus:ring-2 focus:ring-blue-500/40 focus:border-blue-500"> <span class="text-sm text-slate-500 font-medium">%</span> </div> <p class="text-xs text-slate-400 mt-1">Jika selisih &gt; nilai ini, status truk = HOLD</p> </div> <div> <label class="block text-xs font-semibold text-slate-500 mb-1.5">Batas Waktu Antrean Gate (menit)</label> <div class="flex items-center gap-2"> <input type="number" value="15" class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg text-slate-700 focus:outline-none focus:ring-2 focus:ring-blue-500/40 focus:border-blue-500"> <span class="text-sm text-slate-500 font-medium">mnt</span> </div> <p class="text-xs text-slate-400 mt-1">Antrean &gt; nilai ini akan berstatus merah & kirim alert</p> </div> <div> <label class="block text-xs font-semibold text-slate-500 mb-1.5">Batas Baterai E-Seal Rendah (%)</label> <div class="flex items-center gap-2"> <input type="number" value="20" class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg text-slate-700 focus:outline-none focus:ring-2 focus:ring-blue-500/40 focus:border-blue-500"> <span class="text-sm text-slate-500 font-medium">%</span> </div> </div> <div> <label class="block text-xs font-semibold text-slate-500 mb-1.5">Kapasitas Yard Penuh (%)</label> <div class="flex items-center gap-2"> <input type="number" value="85" class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg text-slate-700 focus:outline-none focus:ring-2 focus:ring-blue-500/40 focus:border-blue-500"> <span class="text-sm text-slate-500 font-medium">%</span> </div> </div> </div> </div> </div> <!-- ============================================================ --> <!-- TAB 4: KEAMANAN                                              --> <!-- ============================================================ --> <div id="stab-content-security_cfg" class="space-y-6 hidden"> <h2 class="text-base font-bold text-slate-700 border-b border-slate-200 pb-2"> Konfigurasi Keamanan Akses</h2> <!-- Password Policy --> <div class="bg-[#FBF9F5] rounded-xl border border-slate-200 shadow-sm overflow-hidden"> <div class="p-4 border-b border-slate-100 bg-slate-50"> <h3 class="text-sm font-bold text-slate-700">Kebijakan Kata Sandi</h3> </div> <div class="p-5 grid grid-cols-2 gap-4"> <div> <label class="block text-xs font-semibold text-slate-500 mb-1.5">Panjang Minimum</label> <input type="number" value="12" class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500/40 focus:border-blue-500 text-slate-700"> </div> <div> <label class="block text-xs font-semibold text-slate-500 mb-1.5">Masa Berlaku Kata Sandi</label> <select class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500/40 focus:border-blue-500 text-slate-700 bg-[#FBF9F5]"> <option>30 hari</option> <option selected>90 hari</option> <option>180 hari</option> <option>Tidak pernah kadaluarsa</option> </select> </div> <div class="col-span-2 space-y-3"> <?php
                            $pwdRules = [
                                ['label' => 'Wajib huruf besar (A-Z)', 'checked' => true],
                                ['label' => 'Wajib karakter khusus (!@#$)', 'checked' => true],
                                ['label' => 'Tidak boleh menggunakan 5 password terakhir', 'checked' => true],
                                ['label' => 'Aktifkan Two-Factor Authentication (2FA) untuk semua admin', 'checked' => false],
                            ];
                            foreach ($pwdRules as $r):
                            ?> <label class="flex items-center gap-3 cursor-pointer"> <input type="checkbox" <?= $r['checked'] ? 'checked' : '' ?> class="w-4 h-4 rounded border-slate-300 text-blue-600 focus:ring-blue-500"> <span class="text-sm text-slate-700"><?= $r['label'] ?></span> </label> <?php endforeach; ?> </div> </div> </div> <!-- Session & Access Control --> <div class="bg-[#FBF9F5] rounded-xl border border-slate-200 shadow-sm overflow-hidden"> <div class="p-4 border-b border-slate-100 bg-slate-50"> <h3 class="text-sm font-bold text-slate-700">Sesi & Kontrol Akses</h3> </div> <div class="p-5 grid grid-cols-2 gap-4"> <div> <label class="block text-xs font-semibold text-slate-500 mb-1.5">Timeout Sesi Tidak Aktif</label> <select class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500/40 focus:border-blue-500 text-slate-700 bg-[#FBF9F5]"> <option>15 menit</option> <option selected>30 menit</option> <option>1 jam</option> <option>Tidak ada timeout</option> </select> </div> <div> <label class="block text-xs font-semibold text-slate-500 mb-1.5">Maks. Percobaan Login Gagal</label> <input type="number" value="5" class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500/40 focus:border-blue-500 text-slate-700"> </div> <div class="col-span-2 p-3 bg-amber-50 border border-amber-200 rounded-lg flex items-start gap-3"> <span class="text-amber-500 mt-0.5"></span> <div class="text-xs text-amber-700"><strong>Peringatan:</strong> Menonaktifkan timeout sesi dapat meningkatkan risiko akses tidak sah. Direkomendasikan untuk tetap mengaktifkan batas waktu sesi, terutama di perangkat bersama.</div> </div> </div> </div> <!-- IP Whitelist --> <div class="bg-[#FBF9F5] rounded-xl border border-slate-200 shadow-sm overflow-hidden"> <div class="p-4 border-b border-slate-100 bg-slate-50 flex items-center justify-between"> <h3 class="text-sm font-bold text-slate-700">Whitelist Alamat IP</h3> <span class="text-xs text-slate-500">Hanya IP yang terdaftar dapat mengakses panel admin</span> </div> <div class="p-5"> <div id="settings-ip-list" class="space-y-2 mb-4"> <?php $ips = ['192.168.1.0/24', '10.0.0.1', '103.28.14.55']; foreach ($ips as $ip): ?> <div class="flex items-center gap-2 px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg"> <span class="flex-1 font-mono text-sm text-slate-700"><?= $ip ?></span> <button type="button" onclick="this.parentElement.remove()" class="text-xs text-rose-500 hover:text-rose-700 font-medium">Hapus</button> </div> <?php endforeach; ?> </div> <div class="flex gap-2"> <input id="settings-ip-input" type="text" placeholder="Tambah IP atau CIDR baru..." class="flex-1 px-3 py-2 text-sm border border-slate-300 rounded-lg font-mono text-slate-700 focus:outline-none focus:ring-2 focus:ring-blue-500/40 focus:border-blue-500"> <button type="button" onclick="addSettingsIpWhitelist()" class="px-4 py-2 bg-blue-600 text-white text-sm font-semibold rounded-lg hover:bg-blue-700 transition">+ Tambah</button> </div> </div> </div> </div> <!-- ============================================================ --> <!-- TAB 5: TAMPILAN                                              --> <!-- ============================================================ --> <div id="stab-content-appearance" class="space-y-6 hidden"> <h2 class="text-base font-bold text-[#1F1D1A] border-b border-[#DDD5C5] pb-2">Preferensi Tampilan</h2> <div class="bg-[#FBF9F5] rounded-md border border-[#DDD5C5] overflow-hidden"> <div class="p-4 border-b border-[#DDD5C5] bg-[#EFE9DE]"> <h3 class="text-sm font-semibold text-[#1F1D1A]">Tema Antarmuka Enterprise</h3> </div> <div id="settings-theme-grid" class="p-5 grid grid-cols-1 sm:grid-cols-3 gap-4"> <?php
                        $themes = [
                            ['id' => 'slate',   'name' => 'Maritime Light (Default)', 'sidebar' => 'bg-[#F9FAFB] border-r border-[#DDD5C5]', 'accent' => 'bg-[#1B4D63]', 'active' => true],
                            ['id' => 'emerald', 'name' => 'Harbor Sage Light', 'sidebar' => 'bg-[#F8FAF9] border-r border-[#DDE5E0]', 'accent' => 'bg-[#1F6B48]', 'active' => false],
                            ['id' => 'stone',   'name' => 'Alabaster Warm', 'sidebar' => 'bg-[#FAF9F6] border-r border-[#E7E5E4]', 'accent' => 'bg-[#1B4D63]', 'active' => false],
                        ];
                        foreach ($themes as $t):
                        ?> <div data-theme-card="<?= $t['id'] ?>" onclick="selectSettingsTheme('<?= $t['id'] ?>')" class="cursor-pointer group"> <div class="theme-card-box rounded-md border-2 <?= $t['active'] ? 'border-[#1B4D63]' : 'border-[#DDD5C5] hover:border-[#94A3B8]' ?> overflow-hidden transition"> <div class="flex h-16"> <div class="w-1/4 <?= $t['sidebar'] ?>"></div> <div class="flex-1 bg-[#F4EFE6] flex items-end p-2 gap-1.5"> <div class="h-2 rounded w-8 <?= $t['accent'] ?>"></div> <div class="h-1.5 rounded w-12 bg-[#C9BFA9]"></div> </div> </div> </div> <p class="theme-card-label text-xs font-medium text-[#3D372F] mt-2 text-center"><?= $t['name'] ?></p> </div> <?php endforeach; ?> </div> </div> <div class="bg-[#FBF9F5] rounded-xl border border-slate-200 shadow-sm overflow-hidden"> <div class="p-4 border-b border-slate-100 bg-slate-50"> <h3 class="text-sm font-bold text-slate-700">Pengaturan Antarmuka</h3> </div> <div class="p-5 space-y-4"> <div> <label class="block text-xs font-semibold text-slate-500 mb-1.5">Ukuran Teks Antarmuka</label> <select class="w-full max-w-xs px-3 py-2 text-sm border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500/40 focus:border-blue-500 text-slate-700 bg-[#FBF9F5]"> <option>Kecil (12px)</option> <option selected>Normal (14px)</option> <option>Besar (16px)</option> </select> </div> <div> <label class="block text-xs font-semibold text-slate-500 mb-1.5">Bahasa Antarmuka</label> <select class="w-full max-w-xs px-3 py-2 text-sm border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500/40 focus:border-blue-500 text-slate-700 bg-[#FBF9F5]"> <option selected>Bahasa Indonesia</option> <option>English (US)</option> </select> </div> <div class="space-y-3 pt-1"> <?php
                            $uiPrefs = [
                                ['label' => 'Tampilkan animasi & transisi', 'checked' => true],
                                ['label' => 'Tampilkan ikon di sidebar (emoji)', 'checked' => true],
                                ['label' => 'Kompak: kurangi jarak antar baris pada tabel', 'checked' => false],
                                ['label' => 'Sembunyikan panel Live Yard 3D dari navigasi', 'checked' => false],
                            ];
                            foreach ($uiPrefs as $p):
                            ?> <label class="flex items-center gap-3 cursor-pointer"> <input type="checkbox" <?= $p['checked'] ? 'checked' : '' ?> class="w-4 h-4 rounded border-slate-300 text-blue-600 focus:ring-blue-500"> <span class="text-sm text-slate-700"><?= $p['label'] ?></span> </label> <?php endforeach; ?> </div> </div> </div> </div> <!-- ============================================================ --> <!-- TAB 6: INFO SISTEM                                           --> <!-- ============================================================ --> <div id="stab-content-sysinfo" class="space-y-6 hidden"> <h2 class="text-base font-bold text-slate-700 border-b border-slate-200 pb-2"> Informasi & Diagnostik Sistem</h2> <!-- Version Cards --> <div class="grid grid-cols-3 gap-4"> <?php
                    $sysCards = [
                        ['label' => 'Versi Aplikasi',     'value' => 'PLB·TOS v4.0', 'sub' => '4-System + Autonomous AI Agent', 'icon' => '', 'color' => 'blue'],
                        ['label' => 'Versi PHP Runtime',  'value' => PHP_VERSION, 'sub' => 'XAMPP Apache + cURL/OpenSSL', 'icon' => '', 'color' => 'violet'],
                        ['label' => 'Database Server',    'value' => 'MariaDB / MySQL', 'sub' => 'Koneksi: plb_db@localhost (Live)', 'icon' => '', 'color' => 'teal'],
                    ];
                    foreach ($sysCards as $c):
                    ?> <div class="bg-[#FBF9F5] rounded-xl border border-slate-200 shadow-sm p-4 flex items-start gap-3"> <div class="text-2xl"><?= $c['icon'] ?></div> <div> <div class="text-xs font-semibold text-slate-500 uppercase tracking-wide"><?= $c['label'] ?></div> <div class="text-lg font-bold text-slate-800 mt-0.5"><?= $c['value'] ?></div> <div class="text-xs text-slate-400 mt-0.5"><?= $c['sub'] ?></div> </div> </div> <?php endforeach; ?> </div> <!-- System Status --> <div class="bg-[#FBF9F5] rounded-xl border border-slate-200 shadow-sm overflow-hidden"> <div class="p-4 border-b border-slate-100 bg-slate-50"> <h3 class="text-sm font-bold text-slate-700">Status Komponen Sistem</h3> </div> <div class="p-5 space-y-3"> <?php
                        $components = [
                            ['name' => 'Database PLB (MySQL / InnoDB)',     'status' => 'OK',     'latency' => 'Live',   'color' => 'emerald'],
                            ['name' => 'Gateway CEISA 4.0 (HMAC-SHA256)',   'status' => 'OK',     'latency' => 'H2H',    'color' => 'emerald'],
                            ['name' => 'Autonomous AI Agent (ReAct + HITL)','status' => 'ACTIVE', 'latency' => 'Multi-LLM', 'color' => 'emerald'],
                            ['name' => 'Leaflet GPS Geofencing & E-Seal',   'status' => 'OK',     'latency' => 'Real-time','color' => 'emerald'],
                            ['name' => 'Three.js 3D Digital Twin (Offline)','status' => 'OK',     'latency' => '60 FPS', 'color' => 'emerald'],
                            ['name' => 'Immutable SHA-256 Audit Writer',    'status' => 'OK',     'latency' => 'Live',   'color' => 'emerald'],
                        ];
                        foreach ($components as $c):
                            $dot = $c['color'] === 'amber' ? 'bg-amber-400' : 'bg-emerald-500';
                            $badge = $c['color'] === 'amber' ? 'bg-amber-100 text-amber-700' : 'bg-emerald-100 text-emerald-700';
                        ?> <div class="flex items-center justify-between py-2 border-b border-slate-100 last:border-0"> <div class="flex items-center gap-2.5"> <div class="w-2 h-2 rounded-full <?= $dot ?>"></div> <span class="text-sm text-slate-700"><?= $c['name'] ?></span> </div> <div class="flex items-center gap-3"> <span class="text-xs text-slate-400 font-mono">Latency: <?= $c['latency'] ?></span> <span class="px-2 py-0.5 <?= $badge ?> text-xs font-bold rounded-full"><?= $c['status'] ?></span> </div> </div> <?php endforeach; ?> </div> </div> <!-- Recent System Log --> <div class="bg-[#FBF9F5] rounded-xl border border-slate-200 shadow-sm overflow-hidden"> <div class="p-4 border-b border-slate-100 bg-slate-50 flex items-center justify-between"> <h3 class="text-sm font-bold text-slate-700">Log Sistem Terbaru</h3> <button type="button" onclick="if(window.app){ app.switchPage('security'); } if(typeof switchSecTab==='function'){ switchSecTab('audit'); }" class="text-xs text-blue-600 hover:text-blue-800 font-medium">Lihat Semua Log →</button> </div> <div id="settings-live-syslog" class="font-mono text-xs bg-[#EFE9DE] text-[#3D372F] p-4 space-y-1.5 max-h-48 overflow-y-auto border-t border-[#DDD5C5]"> <div class="text-[#756C5F]">Memuat log real-time dari MySQL audit_trail...</div> </div> </div> <!-- Danger Zone --> <div class="bg-[#FBECEB] rounded-md border border-[#E8BCB9] overflow-hidden"> <div class="p-4 border-b border-[#E8BCB9]"> <h3 class="text-sm font-semibold text-[#A32A29]">Zona Berbahaya</h3> <p class="text-xs text-[#7F1D1D] mt-0.5">Tindakan di bawah ini bersifat permanen dan tidak dapat dibatalkan.</p> </div> <div class="p-5 flex flex-wrap gap-3"> <button type="button" onclick="clearSystemCacheReal()" class="px-4 py-2 bg-[#FBF9F5] border border-[#E8BCB9] text-[#A32A29] hover:bg-[#FEE2E2] text-xs font-semibold rounded-md transition"> Bersihkan Cache Sistem
                        </button> <button type="button" onclick="resetDatabaseFromSettings()" class="px-4 py-2 bg-[#FBF9F5] border border-[#E8BCB9] text-[#A32A29] hover:bg-[#FEE2E2] text-xs font-semibold rounded-md transition"> Reset Data Simulasi
                        </button> <button type="button" onclick="exportDatabaseBackupJson()" class="px-4 py-2 bg-[#FBF9F5] border border-[#C9BFA9] text-[#3D372F] hover:bg-[#EFE9DE] text-xs font-semibold rounded-md transition"> Ekspor Backup Database
                        </button> </div> </div> </div><!-- /stab-content-sysinfo --> </div><!-- /right content --> </div><!-- /main layout -->
</div><!-- /#page-settings --> <script>
function switchSettingsTab(tabId) {
    const tabs = ['profile', 'api', 'notif', 'security_cfg', 'appearance', 'sysinfo'];
    const activeBtn  = 'w-full flex items-center gap-2.5 px-3 py-2 rounded text-xs font-semibold bg-[#E6F0F4] text-[#1B4D63]';
    const inactiveBtn = 'w-full flex items-center gap-2.5 px-3 py-2 rounded text-xs font-medium text-[#544D44] hover:bg-[#F4EFE6] hover:text-[#1F1D1A] transition';

    tabs.forEach(t => {
        const content = document.getElementById('stab-content-' + t);
        const btn = document.getElementById('stab-btn-' + t);
        if (content) content.classList.add('hidden');
        if (btn) btn.className = inactiveBtn;
    });

    const target = document.getElementById('stab-content-' + tabId);
    const targetBtn = document.getElementById('stab-btn-' + tabId);
    if (target) target.classList.remove('hidden');
    if (targetBtn) targetBtn.className = activeBtn;
}

function testApiConnection(service) {
    const resultEl = document.getElementById('api-test-result-' + service);
    if (!resultEl) return;
    resultEl.classList.remove('hidden');
    resultEl.classList.add('flex');
}

function toggleSecret(inputId) {
    const el = document.getElementById(inputId);
    if (!el) return;
    el.type = el.type === 'password' ? 'text' : 'password';
}

function saveAllSettings(btnEl) {
    const btn = btnEl || document.getElementById('btn-save-all-settings');
    const original = btn ? btn.innerHTML : '';
    if (btn) {
        btn.innerHTML = ' Menyimpan...';
        btn.disabled = true;
    }
    try {
        const state = {};
        document.querySelectorAll('#page-settings input, #page-settings select').forEach((el, idx) => {
            const key = el.id || ('field_' + idx);
            state[key] = el.type === 'checkbox' ? el.checked : el.value;
        });
        localStorage.setItem('plb_system_settings', JSON.stringify(state));
    } catch (e) {}
    setTimeout(() => {
        if (btn) btn.innerHTML = ' Tersimpan!';
        setTimeout(() => {
            if (btn) {
                btn.innerHTML = original;
                btn.disabled = false;
            }
        }, 1400);
    }, 450);
}

function addSettingsUser() {
    const name = prompt('Nama lengkap pengguna baru:');
    if (!name || !name.trim()) return;
    const email = prompt('Email pengguna:', name.trim().toLowerCase().replace(/\s+/g, '.') + '@plb-system.go.id');
    if (!email || !email.trim()) return;
    const role = prompt('Peran (Super Admin / Operator Gate / Petugas Bea Cukai / Auditor):', 'Operator Gate') || 'Operator Gate';
    const tbody = document.getElementById('settings-users-tbody');
    if (!tbody) return;
    const tr = document.createElement('tr');
    tr.className = 'hover:bg-slate-50/60 transition';
    tr.innerHTML = ` <td class="px-4 py-3 font-medium text-slate-800"></td> <td class="px-4 py-3 text-slate-500 font-mono text-xs"></td> <td class="px-4 py-3"><span class="px-2 py-0.5 bg-blue-100 text-blue-700 text-xs font-semibold rounded-full"></span></td> <td class="px-4 py-3"><span class="px-2 py-0.5 bg-emerald-100 text-emerald-700 text-xs font-semibold rounded-full">Aktif</span></td> <td class="px-4 py-3 text-right"> <button type="button" onclick="toggleSettingsUserStatus(this)" class="text-xs text-blue-600 hover:text-blue-800 font-medium mr-3">Toggle Status</button> <button type="button" onclick="this.closest('tr').remove()" class="text-xs text-rose-500 hover:text-rose-700 font-medium">Hapus</button> </td>`;
    tr.children[0].textContent = name.trim();
    tr.children[1].textContent = email.trim();
    tr.children[2].firstElementChild.textContent = role.trim();
    tbody.appendChild(tr);
}

function toggleSettingsUserStatus(btn) {
    const row = btn && btn.closest('tr');
    if (!row) return;
    const badge = row.children[3] && row.children[3].firstElementChild;
    if (!badge) return;
    const isActive = badge.textContent.trim() === 'Aktif';
    badge.textContent = isActive ? 'Nonaktif' : 'Aktif';
    badge.className = isActive
        ? 'px-2 py-0.5 bg-slate-100 text-slate-500 text-xs font-semibold rounded-full' : 'px-2 py-0.5 bg-emerald-100 text-emerald-700 text-xs font-semibold rounded-full';
}

function addSettingsIpWhitelist() {
    const inp = document.getElementById('settings-ip-input');
    const list = document.getElementById('settings-ip-list');
    if (!inp || !list) return;
    const ip = inp.value.trim();
    if (!ip) return;
    const row = document.createElement('div');
    row.className = 'flex items-center gap-2 px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg';
    row.innerHTML = `<span class="flex-1 font-mono text-sm text-slate-700"></span><button type="button" onclick="this.parentElement.remove()" class="text-xs text-rose-500 hover:text-rose-700 font-medium">Hapus</button>`;
    row.firstElementChild.textContent = ip;
    list.appendChild(row);
    inp.value = '';
}

function selectSettingsTheme(themeId) {
    document.querySelectorAll('#settings-theme-grid [data-theme-card]').forEach(card => {
        const isSel = card.getAttribute('data-theme-card') === themeId;
        const box = card.querySelector('.theme-card-box');
        const lbl = card.querySelector('.theme-card-label');
        if (box) {
            box.className = 'theme-card-box rounded-xl border-2 ' + (isSel ? 'border-blue-500 shadow-lg ' : 'border-slate-200 hover:border-slate-400') + ' overflow-hidden transition';
        }
        if (lbl) {
            const clean = lbl.textContent.replace(/\s*$/, '');
            lbl.textContent = isSel ? clean + '' : clean;
        }
    });
    try { localStorage.setItem('plb_theme_pref', themeId); } catch (e) {}
}

async function clearSystemCacheReal() {
    if (!confirm('Anda yakin ingin membersihkan cache lokal dan menyinkronkan ulang state dari MySQL?')) return;
    try { localStorage.clear(); } catch (e) {}
    if (window.app && typeof app.syncDatabaseState === 'function') {
        await app.syncDatabaseState();
    }
    if (typeof window.plbNotify === 'function') window.plbNotify('Cache lokal dibersihkan & data sistem berhasil disinkronkan ulang dari MySQL.', 'success');
}

async function resetDatabaseFromSettings() {
    if (!confirm('PERHATIAN: Tindakan ini akan mengosongkan seluruh data kontainer, SPK TMS, Invoice ERP, dan riwayat AI Agent ke kondisi Yard Kosong (API Key AI tetap tersimpan). Lanjutkan?')) return;
    try {
        const res = await fetch('api.php?action=reset_empty_yard', { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: '{}' });
        const json = await res.json();
        if (json && json.success && json.data) {
            if (window.app && typeof app.onDatabaseUpdated === 'function') {
                app.onDatabaseUpdated(json.data);
            }
            if (typeof window.plbNotify === 'function') window.plbNotify('Yard 3D & seluruh data transaksi berhasil dikosongkan ke kondisi Empty Yard.', 'success');
        } else {
            if (typeof window.plbNotify === 'function') window.plbNotify('Gagal mereset database: ' + ((json && (json.message || json.error)) || 'Unknown error'), 'error');
        }
    } catch (e) {
        if (typeof window.plbNotify === 'function') window.plbNotify('Terjadi gangguan koneksi saat mereset database.', 'error');
    }
}

async function exportDatabaseBackupJson() {
    try {
        const res = await fetch('api.php?action=get_all_data');
        const json = await res.json();
        const blob = new Blob([JSON.stringify(json, null, 2)], { type: 'application/json;charset=utf-8;' });
        const url = URL.createObjectURL(blob);
        const ts = new Date().toISOString().replace(/[:.]/g, '-').slice(0, 19);
        const a = document.createElement('a');
        a.href = url;
        a.download = `PLB_Database_Backup_${ts}.json`;
        document.body.appendChild(a);
        a.click();
        document.body.removeChild(a);
        URL.revokeObjectURL(url);
        if (typeof window.plbNotify === 'function') window.plbNotify(`Backup database PLB_Database_Backup_${ts}.json berhasil diunduh.`, 'success');
    } catch (e) {
        if (typeof window.plbNotify === 'function') window.plbNotify('Gagal mengunduh backup database JSON.', 'error');
    }
}

window.renderSettingsLiveSyslog = function () {
    const box = document.getElementById('settings-live-syslog');
    if (!box) return;
    const audits = (window.INITIAL_DB_DATA && window.INITIAL_DB_DATA.auditTrail) ? window.INITIAL_DB_DATA.auditTrail : [];
    if (!audits.length) {
        box.innerHTML = '<div class="text-slate-400">Belum ada aktivitas transaksi tercatat di MySQL audit_trail.</div>';
        return;
    }
    const esc = s => String(s ?? '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
    box.innerHTML = audits.slice(0, 12).map(a => {
        const sev = String(a.severity || 'INFO').toUpperCase();
        const cls = (sev === 'CRITICAL' || sev === 'HIGH' || sev === 'ERROR') ? 'text-rose-400' : (sev === 'WARNING' || sev === 'WARN' ? 'text-amber-400' : 'text-[#1F6B48]');
        return `<div><span class="text-slate-500">[${esc(a.time || a.log_time || '-')}]</span> <span class="${cls} font-bold">${esc(sev)}</span> <span class="text-[#1B4D63]">[${esc(a.actor || 'SYSTEM')}]</span> — ${esc(a.detail || a.action || '-')}</div>`;
    }).join('');
};

document.addEventListener('DOMContentLoaded', () => {
    renderSettingsLiveSyslog();
    try {
        const raw = localStorage.getItem('plb_system_settings');
        if (raw) {
            const state = JSON.parse(raw);
            document.querySelectorAll('#page-settings input, #page-settings select').forEach((el, idx) => {
                const key = el.id || ('field_' + idx);
                if (Object.prototype.hasOwnProperty.call(state, key)) {
                    if (el.type === 'checkbox') el.checked = !!state[key];
                    else el.value = state[key];
                }
            });
        }
        const themePref = localStorage.getItem('plb_theme_pref');
        if (themePref) selectSettingsTheme(themePref);
    } catch (e) {}
});
</script>
