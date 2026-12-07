<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<!-- Tailwind CSS CDN dengan konfigurasi non-preflight agar selaras dengan layout Smart Campus -->
<script src="https://cdn.tailwindcss.com"></script>
<script>
    tailwind.config = {
        corePlugins: {
            preflight: false,
        },
        theme: {
            extend: {
                colors: {
                    primary: {
                        50: '#eff6ff',
                        100: '#dbeafe',
                        500: '#3b82f6',
                        600: '#2563eb',
                        700: '#1d4ed8',
                    }
                }
            }
        }
    }
</script>

<style>
    .obe-content-wrapper {
        font-family: 'Open Sans', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
    }
    .obe-badge {
        display: inline-flex;
        align-items: center;
        padding: 0.25rem 0.65rem;
        border-radius: 9999px;
        font-size: 0.75rem;
        font-weight: 600;
        line-height: 1;
    }
    .obe-matrix-table th, .obe-matrix-table td {
        vertical-align: middle !important;
    }
    .obe-input-control {
        border: 1px solid #cbd5e1 !important;
        border-radius: 12px !important;
        background-color: #ffffff !important;
        color: #1e293b !important;
        transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }
    .obe-input-control:focus {
        border-color: #2563eb !important;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.14) !important;
        outline: none !important;
    }
    .irm-pill-btn {
        border: 1.5px solid #cbd5e1 !important;
        background-color: #ffffff !important;
        color: #475569 !important;
        transition: all 0.15s ease;
    }
    .irm-pill-btn:hover {
        border-color: #94a3b8 !important;
        background-color: #f8fafc !important;
    }
    .irm-pill-btn.active-I {
        border-color: #0284c7 !important;
        background-color: #e0f2fe !important;
        color: #0369a1 !important;
        box-shadow: 0 2px 8px rgba(2, 132, 199, 0.18);
    }
    .irm-pill-btn.active-R {
        border-color: #d97706 !important;
        background-color: #fef3c7 !important;
        color: #b45309 !important;
        box-shadow: 0 2px 8px rgba(217, 119, 6, 0.18);
    }
    .irm-pill-btn.active-M {
        border-color: #059669 !important;
        background-color: #d1fae5 !important;
        color: #047857 !important;
        box-shadow: 0 2px 8px rgba(5, 150, 105, 0.18);
    }
    .obe-tab-bar {
        display: flex;
        align-items: stretch;
        gap: 6px;
        padding: 10px 16px 0 16px;
        background: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
        scrollbar-width: none;
    }
    .obe-tab-bar::-webkit-scrollbar {
        display: none;
    }
    .obe-tab-btn {
        appearance: none;
        -webkit-appearance: none;
        border: 1px solid transparent !important;
        border-bottom: 2.5px solid transparent !important;
        background: transparent !important;
        color: #64748b !important;
        padding: 10px 16px;
        border-radius: 12px 12px 0 0;
        font-size: 12px;
        font-weight: 600;
        line-height: 1.3;
        white-space: nowrap;
        flex-shrink: 0;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        cursor: pointer;
        transition: color 0.15s ease, background-color 0.15s ease, border-color 0.15s ease;
        margin-bottom: -1px;
        outline: none !important;
    }
    .obe-tab-btn:hover {
        color: #1e293b !important;
        background: rgba(255, 255, 255, 0.75) !important;
    }
    .obe-tab-btn.is-active {
        background: #ffffff !important;
        color: #2563eb !important;
        font-weight: 700;
        border-color: #e2e8f0 !important;
        border-bottom-color: #2563eb !important;
        box-shadow: 0 -2px 8px rgba(15, 23, 42, 0.04);
    }
</style>

<div class="pcoded-content obe-content-wrapper">
    <div class="pcoded-inner-content">
        <div class="main-body">
            <div class="page-wrapper">

                <!-- Alert Flash Messages -->
                <?php if ($this->session->flashdata('success')): ?>
                <div class="mb-4 bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-2xl flex items-center justify-between shadow-sm animate-fade-in">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-full bg-emerald-100 flex items-center justify-center text-emerald-600 font-bold">
                            <i class="fa fa-check"></i>
                        </div>
                        <div>
                            <p class="font-bold text-sm">Berhasil!</p>
                            <p class="text-xs"><?= $this->session->flashdata('success') ?></p>
                        </div>
                    </div>
                    <button type="button" class="text-emerald-500 hover:text-emerald-700 bg-transparent border-none cursor-pointer" onclick="this.parentElement.remove()">
                        <i class="fa fa-times"></i>
                    </button>
                </div>
                <?php endif; ?>

                <?php if ($this->session->flashdata('error')): ?>
                <div class="mb-4 bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 rounded-2xl flex items-center justify-between shadow-sm animate-fade-in">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-full bg-rose-100 flex items-center justify-center text-rose-600 font-bold">
                            <i class="fa fa-exclamation-triangle"></i>
                        </div>
                        <div>
                            <p class="font-bold text-sm">Peringatan / Validasi Gagal</p>
                            <p class="text-xs"><?= $this->session->flashdata('error') ?></p>
                        </div>
                    </div>
                    <button type="button" class="text-rose-500 hover:text-rose-700 bg-transparent border-none cursor-pointer" onclick="this.parentElement.remove()">
                        <i class="fa fa-times"></i>
                    </button>
                </div>
                <?php endif; ?>

                <!-- Top Header Card -->
                <div class="bg-gradient-to-r from-blue-700 via-indigo-700 to-slate-800 rounded-3xl p-6 text-white mb-6 shadow-lg relative overflow-hidden">
                    <div class="absolute -right-8 -bottom-8 opacity-10 pointer-events-none">
                        <i class="fa fa-graduation-cap text-9xl"></i>
                    </div>
                    <div class="flex flex-col xl:flex-row xl:items-center justify-between gap-5 relative z-10">
                        <div class="flex-1 min-w-0">
                            <div class="flex flex-wrap items-center gap-2 mb-2.5">
                                <span class="bg-blue-500/30 text-blue-200 text-xs font-semibold px-3 py-1 rounded-full border border-blue-400/20 whitespace-nowrap shrink-0">
                                    Fase 1: Perancangan Kurikulum OBE
                                </span>
                                <span class="bg-emerald-500/30 text-emerald-200 text-xs font-semibold px-3 py-1 rounded-full border border-emerald-400/20 whitespace-nowrap shrink-0">
                                    Role: Kaprodi / Admin Kurikulum
                                </span>
                            </div>
                            <h2 class="text-2xl font-bold tracking-tight text-white m-0">Profil Lulusan, CPL & Matriks Kurikulum</h2>
                            <p class="text-blue-100 text-sm mt-1 max-w-2xl">
                                Standar Kurikulum Outcome-Based Education (OBE) untuk Program Studi <strong class="text-white"><?= html_escape($prodi ? $prodi->nama_prodi : 'Teknik Informatika') ?></strong> (<?= html_escape($prodi ? $prodi->fakultas : '') ?>).
                            </p>
                        </div>
                        <?php if ((int)$this->session->userdata('role') === 1 && !empty($all_prodi)): ?>
                        <div class="flex items-center gap-2 flex-wrap shrink-0 self-start xl:self-auto">
                            <form method="GET" class="inline-block m-0">
                                <input type="hidden" name="tab" value="<?= html_escape($active_tab) ?>">
                                <select name="prodi_id" onchange="this.form.submit()" class="bg-white/20 text-white text-xs rounded-xl px-3 py-2 border border-white/30 backdrop-blur-md outline-none focus:ring-2 focus:ring-white/50 cursor-pointer">
                                    <?php foreach ($all_prodi as $ap): ?>
                                    <option value="<?= $ap->id ?>" class="text-slate-800" <?= ($prodi_id == $ap->id) ? 'selected' : '' ?>>
                                        Prodi: <?= html_escape($ap->nama_prodi) ?>
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                            </form>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- KPI Statistik Kurikulum -->
                <?php
                    $count_sikap = 0;
                    $count_pengetahuan = 0;
                    $count_ku = 0;
                    $count_kk = 0;
                    foreach ($cpls as $c) {
                        if ($c->kategori === 'Sikap') $count_sikap++;
                        elseif ($c->kategori === 'Pengetahuan') $count_pengetahuan++;
                        elseif ($c->kategori === 'Keterampilan Umum') $count_ku++;
                        elseif ($c->kategori === 'Keterampilan Khusus') $count_kk++;
                    }
                    $total_cpl = count($cpls);
                    $total_pl = count($profil_lulusan);
                ?>
                <div class="grid grid-cols-2 md:grid-cols-6 gap-3 mb-6">
                    <div class="bg-white rounded-2xl p-4 border border-slate-200/80 shadow-sm flex items-center justify-between">
                        <div>
                            <span class="text-xs text-slate-500 font-medium block">Profil Lulusan</span>
                            <span class="text-xl font-bold text-indigo-700"><?= $total_pl ?></span>
                        </div>
                        <div class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center font-bold">
                            <i class="fa fa-id-badge"></i>
                        </div>
                    </div>
                    <div class="bg-white rounded-2xl p-4 border border-slate-200/80 shadow-sm flex items-center justify-between">
                        <div>
                            <span class="text-xs text-slate-500 font-medium block">Total CPL</span>
                            <span class="text-xl font-bold text-slate-800"><?= $total_cpl ?></span>
                        </div>
                        <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center font-bold">
                            <i class="fa fa-bookmark-o"></i>
                        </div>
                    </div>
                    <div class="bg-white rounded-2xl p-4 border border-slate-200/80 shadow-sm flex items-center justify-between">
                        <div>
                            <span class="text-xs text-slate-500 font-medium block">Sikap</span>
                            <span class="text-xl font-bold text-emerald-600"><?= $count_sikap ?></span>
                        </div>
                        <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center font-bold">
                            <i class="fa fa-heart-o"></i>
                        </div>
                    </div>
                    <div class="bg-white rounded-2xl p-4 border border-slate-200/80 shadow-sm flex items-center justify-between">
                        <div>
                            <span class="text-xs text-slate-500 font-medium block">Pengetahuan</span>
                            <span class="text-xl font-bold text-amber-600"><?= $count_pengetahuan ?></span>
                        </div>
                        <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center font-bold">
                            <i class="fa fa-lightbulb-o"></i>
                        </div>
                    </div>
                    <div class="bg-white rounded-2xl p-4 border border-slate-200/80 shadow-sm flex items-center justify-between">
                        <div>
                            <span class="text-xs text-slate-500 font-medium block">Ket. Umum</span>
                            <span class="text-xl font-bold text-blue-600"><?= $count_ku ?></span>
                        </div>
                        <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center font-bold">
                            <i class="fa fa-cogs"></i>
                        </div>
                    </div>
                    <div class="bg-white rounded-2xl p-4 border border-slate-200/80 shadow-sm flex items-center justify-between">
                        <div>
                            <span class="text-xs text-slate-500 font-medium block">Ket. Khusus</span>
                            <span class="text-xl font-bold text-purple-600"><?= $count_kk ?></span>
                        </div>
                        <div class="w-10 h-10 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center font-bold">
                            <i class="fa fa-code"></i>
                        </div>
                    </div>
                </div>

                <!-- Navigasi 3 Tab -->
                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm mb-6 overflow-hidden">
                    <div class="obe-tab-bar">
                        <button type="button" id="tabBtnProfil" onclick="switchObeTab('profil')" class="obe-tab-btn <?= ($active_tab === 'profil') ? 'is-active' : '' ?>">
                            <i class="fa fa-id-card-o"></i> <span>1. Profil Lulusan &amp; Relasi CPL</span>
                        </button>
                        <button type="button" id="tabBtnCpl" onclick="switchObeTab('cpl')" class="obe-tab-btn <?= ($active_tab === 'cpl') ? 'is-active' : '' ?>">
                            <i class="fa fa-list-ul"></i> <span>2. Master CPL Program Studi</span>
                        </button>
                        <button type="button" id="tabBtnCplMk" onclick="switchObeTab('cpl_mk')" class="obe-tab-btn <?= ($active_tab === 'cpl_mk') ? 'is-active' : '' ?>">
                            <i class="fa fa-th"></i> <span>3. Matriks CPL–MK</span>
                        </button>
                    </div>

                    <!-- TAB 1: PROFIL LULUSAN & RELASI CPL -->
                    <div id="tabContentProfil" class="p-6 <?= ($active_tab === 'profil') ? '' : 'hidden' ?>">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-6">
                            <div>
                                <h3 class="text-sm font-bold text-slate-800 m-0">Profil Lulusan Program Studi</h3>
                                <p class="text-xs text-slate-500 mt-0.5 mb-0">Daftar peran profesi atau kompetensi lulusan setelah 3-5 tahun menyelesaikan perkuliahan.</p>
                            </div>
                            <button type="button" onclick="openAddProfilModal()" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2.5 rounded-xl font-bold text-xs shadow-sm inline-flex items-center justify-center gap-1.5 transition border-none cursor-pointer whitespace-nowrap shrink-0 self-start sm:self-auto">
                                <i class="fa fa-user-plus"></i> Tambah Profil
                            </button>
                        </div>

                        <!-- Grid Profil Lulusan Cards -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-3.5 mb-6">
                            <?php if (empty($profil_lulusan)): ?>
                            <div class="col-span-full py-8 text-center text-slate-400 bg-slate-50 rounded-2xl border border-dashed border-slate-200">
                                <i class="fa fa-folder-open-o text-3xl mb-2 block text-slate-300"></i>
                                Belum ada profil lulusan. Klik tombol "Tambah Profil" di atas untuk memulai.
                            </div>
                            <?php else: ?>
                                <?php foreach ($profil_lulusan as $pl): ?>
                                <div class="bg-slate-50/70 border border-slate-200 rounded-xl hover:bg-white hover:border-indigo-200 hover:shadow-sm transition flex flex-col justify-between" style="padding: 14px 16px;">
                                    <div>
                                        <div class="flex items-start justify-between gap-2 mb-2">
                                            <span class="px-2 py-0.5 bg-indigo-100 text-indigo-700 rounded-md font-mono font-bold text-[11px] shrink-0">
                                                <?= html_escape($pl->kode_profil) ?>
                                            </span>
                                            <div class="flex items-center gap-1 shrink-0">
                                                <button type="button" onclick="openEditProfilModal(<?= $pl->id ?>, '<?= html_escape(addslashes($pl->kode_profil)) ?>', '<?= html_escape(addslashes($pl->nama_profil)) ?>', '<?= html_escape(addslashes($pl->deskripsi)) ?>')" class="w-7 h-7 rounded-lg bg-amber-50 text-amber-600 hover:bg-amber-100 flex items-center justify-center transition border-none cursor-pointer text-xs" title="Edit Profil">
                                                    <i class="fa fa-pencil"></i>
                                                </button>
                                                <a href="<?= base_url('kaprodi/cpl/delete_profil/' . $pl->id . ($prodi_id != 1 ? '?prodi_id=' . $prodi_id : '')) ?>" data-sc-confirm="Apakah Anda yakin ingin menghapus Profil Lulusan <?= html_escape($pl->kode_profil) ?>?" data-confirm-title="Hapus Profil" data-confirm-accept="Ya, Hapus" data-confirm-type="danger" class="w-7 h-7 rounded-lg bg-rose-50 text-rose-600 hover:bg-rose-100 flex items-center justify-center transition text-xs" title="Hapus Profil">
                                                    <i class="fa fa-trash"></i>
                                                </a>
                                            </div>
                                        </div>
                                        <h4 class="text-xs sm:text-sm font-bold text-slate-900 m-0 mb-1.5 leading-snug"><?= html_escape($pl->nama_profil) ?></h4>
                                        <p class="text-[11px] text-slate-600 leading-relaxed mb-3 m-0"><?= html_escape($pl->deskripsi) ?></p>
                                    </div>

                                    <!-- Quick CPL Mapping Badges -->
                                    <div class="pt-2.5 flex flex-wrap items-center gap-1" style="border-top: 1px solid #e2e8f0;">
                                        <span class="text-[10px] font-semibold text-slate-500 mr-0.5">CPL:</span>
                                        <?php
                                            $has_cpl = false;
                                            foreach ($profil_cpl_data['cpls'] as $c) {
                                                if (isset($profil_cpl_data['matrix'][$pl->id . '_' . $c->id])) {
                                                    $has_cpl = true;
                                                    echo '<span class="px-1.5 py-0.5 bg-blue-100 text-blue-700 rounded text-[10px] font-mono font-bold">' . html_escape($c->kode_cpl) . '</span>';
                                                }
                                            }
                                            if (!$has_cpl) {
                                                echo '<span class="text-[10px] text-slate-400 italic">Belum dipetakan</span>';
                                            }
                                        ?>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>

                        <!-- Matriks Interaktif Pemetaan Profil Lulusan ↔ CPL -->
                        <div class="mt-6">
                            <div class="flex items-center justify-between mb-3.5">
                                <div>
                                    <h4 class="text-sm font-bold text-slate-800 m-0">Matriks Korelasi Profil Lulusan &harr; CPL</h4>
                                    <p class="text-xs text-slate-500 mt-0.5 mb-0">Centang CPL yang mendukung pemenuhan profil lulusan yang bersangkutan, lalu klik Simpan per baris.</p>
                                </div>
                            </div>

                            <?php if (!empty($profil_lulusan)): ?>
                                <?php foreach ($profil_lulusan as $pl): ?>
                                <form id="formProfilCpl_<?= (int)$pl->id ?>" action="<?= base_url('kaprodi/cpl/save_profil_cpl') ?>" method="POST" class="hidden">
                                    <input type="hidden" name="profil_lulusan_id" value="<?= (int)$pl->id ?>">
                                    <input type="hidden" name="prodi_id" value="<?= (int)$prodi_id ?>">
                                </form>
                                <?php endforeach; ?>
                            <?php endif; ?>

                            <div class="overflow-x-auto rounded-2xl border border-slate-200 shadow-xs">
                                <table class="w-full text-left border-collapse text-xs min-w-[780px]">
                                    <thead>
                                        <tr class="bg-slate-100/90 text-slate-800 font-bold border-b border-slate-200">
                                            <th class="py-3.5 px-4 min-w-[260px] sticky left-0 bg-slate-100 z-10">Profil Lulusan</th>
                                            <?php foreach ($profil_cpl_data['cpls'] as $c): ?>
                                            <?php
                                                $kat_short = $c->kategori;
                                                if ($kat_short === 'Keterampilan Umum') $kat_short = 'Ket. Umum';
                                                elseif ($kat_short === 'Keterampilan Khusus') $kat_short = 'Ket. Khusus';
                                            ?>
                                            <th class="py-3.5 px-3 text-center min-w-[100px] bg-blue-50/70 text-blue-900 border-l border-slate-200" title="<?= html_escape($c->kode_cpl . ' (' . $c->kategori . '): ' . $c->deskripsi) ?>">
                                                <span class="block font-bold font-mono text-xs text-center"><?= html_escape($c->kode_cpl) ?></span>
                                                <span class="text-[10px] font-medium text-blue-600 block text-center whitespace-nowrap mt-0.5"><?= html_escape($kat_short) ?></span>
                                            </th>
                                            <?php endforeach; ?>
                                            <th class="py-3.5 px-4 text-center w-32 bg-slate-100 border-l border-slate-200">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-slate-200/80 bg-white">
                                        <?php if (empty($profil_lulusan)): ?>
                                        <tr>
                                            <td colspan="<?= 2 + count($profil_cpl_data['cpls']) ?>" class="py-6 text-center text-slate-400">
                                                Belum ada profil lulusan untuk program studi ini.
                                            </td>
                                        </tr>
                                        <?php else: ?>
                                            <?php foreach ($profil_lulusan as $pl): ?>
                                            <tr class="hover:bg-slate-50/70 transition">
                                                <td class="py-3.5 px-4 sticky left-0 bg-white font-semibold text-slate-800">
                                                    <div class="flex items-center gap-2.5">
                                                        <span class="px-2.5 py-1 bg-indigo-50 text-indigo-700 border border-indigo-100 rounded-lg font-mono font-bold text-xs shrink-0">
                                                            <?= html_escape($pl->kode_profil) ?>
                                                        </span>
                                                        <span class="text-slate-800 font-semibold leading-snug"><?= html_escape($pl->nama_profil) ?></span>
                                                    </div>
                                                </td>
                                                <?php foreach ($profil_cpl_data['cpls'] as $c): ?>
                                                    <?php $is_checked = isset($profil_cpl_data['matrix'][$pl->id . '_' . $c->id]); ?>
                                                    <td class="py-3.5 px-3 text-center border-l border-slate-100 <?= $is_checked ? 'bg-blue-50/30' : '' ?>">
                                                        <input type="checkbox" form="formProfilCpl_<?= (int)$pl->id ?>" name="cpl_ids[]" value="<?= (int)$c->id ?>" <?= $is_checked ? 'checked' : '' ?> class="w-4 h-4 text-blue-600 rounded border-slate-300 focus:ring-blue-500 cursor-pointer align-middle">
                                                    </td>
                                                <?php endforeach; ?>
                                                <td class="py-3.5 px-4 text-center border-l border-slate-200 whitespace-nowrap">
                                                    <button type="submit" form="formProfilCpl_<?= (int)$pl->id ?>" class="inline-flex items-center justify-center gap-1.5 px-3.5 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-xl font-bold text-xs shadow-sm transition border-none cursor-pointer whitespace-nowrap">
                                                        <i class="fa fa-save"></i> <span>Simpan</span>
                                                    </button>
                                                </td>
                                            </tr>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- TAB 2: MASTER CPL -->
                    <div id="tabContentCpl" class="p-6 <?= ($active_tab === 'cpl') ? '' : 'hidden' ?>">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-5">
                            <div>
                                <h3 class="text-sm font-bold text-slate-800 m-0">Master CPL Program Studi</h3>
                                <p class="text-xs text-slate-500 mt-0.5 mb-0">Daftar Capaian Pembelajaran Lulusan (Sikap, Pengetahuan, Keterampilan Umum, dan Keterampilan Khusus).</p>
                            </div>
                            <button type="button" onclick="openAddCplModal()" class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2.5 rounded-xl font-bold text-xs shadow-sm inline-flex items-center justify-center gap-1.5 transition border-none cursor-pointer whitespace-nowrap shrink-0 self-start sm:self-auto">
                                <i class="fa fa-plus-circle"></i> Tambah CPL
                            </button>
                        </div>

                        <!-- Filter Kategori & Pencarian -->
                        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
                            <div class="flex items-center gap-2 flex-wrap">
                                <span class="text-xs font-bold text-slate-600 mr-1"><i class="fa fa-filter"></i> Kategori:</span>
                                <?php
                                    $categories = [
                                        '' => 'Semua Kategori',
                                        'Sikap' => 'Sikap',
                                        'Pengetahuan' => 'Pengetahuan',
                                        'Keterampilan Umum' => 'Keterampilan Umum',
                                        'Keterampilan Khusus' => 'Keterampilan Khusus'
                                    ];
                                ?>
                                <?php foreach ($categories as $kVal => $kLabel): ?>
                                    <?php
                                        $isActive = ($kategori_filter === $kVal) || (empty($kategori_filter) && $kVal === '');
                                        $url = base_url('kaprodi/cpl?tab=cpl') . ($kVal !== '' ? '&kategori=' . urlencode($kVal) : '') . ($prodi_id != 1 ? '&prodi_id=' . $prodi_id : '');
                                    ?>
                                    <a href="<?= $url ?>" class="px-3 py-1.5 rounded-full text-xs font-semibold transition <?= $isActive ? 'bg-blue-600 text-white shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' ?>">
                                        <?= $kLabel ?>
                                    </a>
                                <?php endforeach; ?>
                            </div>
                            <div>
                                <input type="text" id="cplSearchInput" onkeyup="filterCplTable()" placeholder="Cari kode atau deskripsi CPL..." class="w-full md:w-64 text-xs px-3.5 py-2 border border-slate-200 rounded-xl bg-slate-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                        </div>

                        <!-- Tabel Master CPL -->
                        <div class="overflow-x-auto rounded-2xl border border-slate-200">
                            <table class="w-full text-left border-collapse text-xs" id="cplTable">
                                <thead>
                                    <tr class="bg-slate-100/80 text-slate-700 font-bold uppercase tracking-wider text-[11px] border-b border-slate-200">
                                        <th class="py-3.5 px-4 w-12 text-center">No</th>
                                        <th class="py-3.5 px-4 w-28">Kode CPL</th>
                                        <th class="py-3.5 px-4 w-40">Kategori</th>
                                        <th class="py-3.5 px-4">Deskripsi Capaian Pembelajaran</th>
                                        <th class="py-3.5 px-4 w-32 text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100 bg-white">
                                    <?php if (empty($cpls)): ?>
                                    <tr>
                                        <td colspan="5" class="py-8 text-center text-slate-400">
                                            <i class="fa fa-folder-open-o text-4xl mb-2 block text-slate-300"></i>
                                            Belum ada CPL yang terdaftar untuk program studi ini.
                                        </td>
                                    </tr>
                                    <?php else: ?>
                                        <?php $no = 1; foreach ($cpls as $cpl): ?>
                                        <?php
                                            $badgeClass = 'bg-slate-100 text-slate-700';
                                            if ($cpl->kategori === 'Sikap') $badgeClass = 'bg-emerald-50 text-emerald-700 border border-emerald-200';
                                            elseif ($cpl->kategori === 'Pengetahuan') $badgeClass = 'bg-amber-50 text-amber-700 border border-amber-200';
                                            elseif ($cpl->kategori === 'Keterampilan Umum') $badgeClass = 'bg-indigo-50 text-indigo-700 border border-indigo-200';
                                            elseif ($cpl->kategori === 'Keterampilan Khusus') $badgeClass = 'bg-purple-50 text-purple-700 border border-purple-200';
                                        ?>
                                        <tr class="hover:bg-slate-50/80 transition duration-150 cpl-row">
                                            <td class="py-3.5 px-4 text-center font-medium text-slate-500"><?= $no++ ?></td>
                                            <td class="py-3.5 px-4 font-bold text-slate-900 cpl-kode">
                                                <span class="inline-block px-2.5 py-1 bg-blue-50 text-blue-700 rounded-lg border border-blue-200 font-mono">
                                                    <?= html_escape($cpl->kode_cpl) ?>
                                                </span>
                                            </td>
                                            <td class="py-3.5 px-4">
                                                <span class="obe-badge <?= $badgeClass ?> font-semibold">
                                                    <?= html_escape($cpl->kategori) ?>
                                                </span>
                                            </td>
                                            <td class="py-3.5 px-4 text-slate-700 leading-relaxed cpl-deskripsi font-normal text-xs">
                                                <?= html_escape($cpl->deskripsi) ?>
                                            </td>
                                            <td class="py-3.5 px-4 text-center">
                                                <div class="flex items-center justify-center gap-1.5">
                                                    <button type="button" onclick="openEditCplModal(<?= $cpl->id ?>, '<?= html_escape(addslashes($cpl->kode_cpl)) ?>', '<?= html_escape(addslashes($cpl->kategori)) ?>', '<?= html_escape(addslashes($cpl->deskripsi)) ?>')" class="w-8 h-8 rounded-lg bg-amber-50 text-amber-600 hover:bg-amber-100 flex items-center justify-center transition border-none cursor-pointer" title="Edit CPL">
                                                        <i class="fa fa-pencil"></i>
                                                    </button>
                                                    <a href="<?= base_url('kaprodi/cpl/delete/' . $cpl->id . ($prodi_id != 1 ? '?prodi_id=' . $prodi_id : '')) ?>" data-sc-confirm="Apakah Anda yakin ingin menghapus CPL <?= html_escape($cpl->kode_cpl) ?>?" data-confirm-title="Hapus CPL" data-confirm-accept="Ya, Hapus CPL" data-confirm-type="danger" class="w-8 h-8 rounded-lg bg-rose-50 text-rose-600 hover:bg-rose-100 flex items-center justify-center transition" title="Hapus CPL">
                                                        <i class="fa fa-trash"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- TAB 3: MATRIKS CPL-MK (FITUR INPUT PEMETAAN + TAMPILAN MATRIKS BERSIH) -->
                    <?php
                        $mapped_mks = [];
                        $prodi_mks_opt = [];
                        $other_mks_opt = [];
                        foreach ($cpl_mk_data['mata_kuliah'] as $mk_item) {
                            if (!empty($mk_item->is_mapped_any)) {
                                $mapped_mks[] = $mk_item;
                            }
                            if (!empty($mk_item->is_prodi_mk)) {
                                $prodi_mks_opt[] = $mk_item;
                            } else {
                                $other_mks_opt[] = $mk_item;
                            }
                        }
                    ?>
                    <div id="tabContentCplMk" class="p-6 <?= ($active_tab === 'cpl_mk') ? '' : 'hidden' ?>">
                        <div class="mb-5 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                            <div class="flex-1 min-w-0">
                                <h3 class="text-sm font-bold text-slate-800 m-0">Matriks CPL–Mata Kuliah: Pemetaan IRM &amp; Distribusi Bobot (%)</h3>
                                <p class="text-xs text-slate-500 mt-1 mb-0 leading-relaxed">
                                    Gunakan form di bawah untuk meletakkan <strong>CPL</strong> ke <strong>Mata Kuliah</strong> beserta tingkat penguasaan <strong>IRM (I / R / M)</strong>.
                                    Tabel matriks hanya menampilkan mata kuliah dan nilai IRM yang telah diinput.
                                </p>
                            </div>
                            <div class="flex items-center gap-2 shrink-0 flex-wrap sm:flex-nowrap">
                                <span class="inline-flex items-center gap-1 text-[11px] font-bold bg-sky-50 text-sky-700 px-2.5 py-1 rounded-full border border-sky-200 whitespace-nowrap" title="Introduced: Diperkenalkan (konsep dasar)">
                                    <span class="font-mono">I</span> Introduced
                                </span>
                                <span class="inline-flex items-center gap-1 text-[11px] font-bold bg-amber-50 text-amber-700 px-2.5 py-1 rounded-full border border-amber-200 whitespace-nowrap" title="Reinforced: Diperkuat (latihan & penerapan)">
                                    <span class="font-mono">R</span> Reinforced
                                </span>
                                <span class="inline-flex items-center gap-1 text-[11px] font-bold bg-emerald-50 text-emerald-700 px-2.5 py-1 rounded-full border border-emerald-200 whitespace-nowrap" title="Mastered: Dikuasai (kompetensi puncak)">
                                    <span class="font-mono">M</span> Mastered
                                </span>
                            </div>
                        </div>

                        <!-- FITUR INPUT: LETAKKAN CPL KE MATA KULIAH + NILAI IRM -->
                        <div class="mb-5 rounded-2xl border border-indigo-200 bg-gradient-to-br from-indigo-50/60 via-white to-blue-50/40 shadow-sm" style="padding: 16px 18px;">
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-3">
                                <div class="flex items-center gap-2.5">
                                    <div class="w-8 h-8 rounded-xl bg-indigo-600 text-white flex items-center justify-center shadow-sm shrink-0">
                                        <i class="fa fa-plus-circle text-sm"></i>
                                    </div>
                                    <div>
                                        <h4 class="text-xs sm:text-sm font-bold text-slate-900 m-0">Petakan CPL ke Mata Kuliah &amp; Nilai IRM</h4>
                                        <p class="text-[11px] text-slate-500 mt-0.5 mb-0">Bobot kontribusi tiap MK pada kolom CPL otomatis dihitung proporsional ke 100% (I=1, R=2, M=3).</p>
                                    </div>
                                </div>
                                <span id="mapPairStatusBadge" style="display: none;" class="text-[11px] font-semibold px-3 py-1 rounded-full border"></span>
                            </div>

                            <form action="<?= base_url('kaprodi/cpl/update_irm') ?>" method="POST" id="formQuickMapCplMk" class="m-0">
                                <input type="hidden" name="prodi_id" value="<?= $prodi_id ?>">
                                <input type="hidden" name="level_irm" id="mapIrmValue" value="I">

                                <div class="grid grid-cols-1 lg:grid-cols-12 gap-3 items-end">
                                    <!-- Pilih CPL -->
                                    <div class="lg:col-span-4">
                                        <label for="mapCplSelect" class="block text-xs font-bold text-slate-700 mb-1">
                                            1. Pilih CPL <span class="text-rose-500">*</span>
                                        </label>
                                        <select name="cpl_id" id="mapCplSelect" required onchange="updateMapPairHint()" class="obe-input-control w-full text-xs px-3 py-2 cursor-pointer">
                                            <option value="">-- Pilih CPL --</option>
                                            <?php foreach ($cpl_mk_data['cpls'] as $c): ?>
                                            <option value="<?= (int)$c->id ?>">
                                                <?= html_escape($c->kode_cpl) ?> — <?= html_escape($c->deskripsi) ?>
                                            </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>

                                    <!-- Pilih Mata Kuliah -->
                                    <div class="lg:col-span-4">
                                        <label for="mapMkSelect" class="block text-xs font-bold text-slate-700 mb-1">
                                            2. Pilih Mata Kuliah <span class="text-rose-500">*</span>
                                        </label>
                                        <select name="mata_kuliah_id" id="mapMkSelect" required onchange="updateMapPairHint()" class="obe-input-control w-full text-xs px-3 py-2 cursor-pointer">
                                            <option value="">-- Pilih Mata Kuliah --</option>
                                            <?php if (!empty($prodi_mks_opt)): ?>
                                            <optgroup label="Mata Kuliah Prodi <?= html_escape($prodi ? $prodi->nama_prodi : 'Ini') ?>">
                                                <?php foreach ($prodi_mks_opt as $mk_opt): ?>
                                                <option value="<?= (int)$mk_opt->id ?>">
                                                    [<?= html_escape($mk_opt->kode) ?>] <?= html_escape($mk_opt->nama) ?><?= (!empty($mk_opt->semester) && (int)$mk_opt->semester < 99) ? ' (Smt ' . (int)$mk_opt->semester . ')' : '' ?>
                                                </option>
                                                <?php endforeach; ?>
                                            </optgroup>
                                            <?php endif; ?>
                                            <?php if (!empty($other_mks_opt)): ?>
                                            <optgroup label="Mata Kuliah Lainnya">
                                                <?php foreach ($other_mks_opt as $mk_opt): ?>
                                                <option value="<?= (int)$mk_opt->id ?>">
                                                    [<?= html_escape($mk_opt->kode) ?>] <?= html_escape($mk_opt->nama) ?>
                                                </option>
                                                <?php endforeach; ?>
                                            </optgroup>
                                            <?php endif; ?>
                                        </select>
                                    </div>

                                    <!-- Pilih Nilai IRM -->
                                    <div class="lg:col-span-2">
                                        <label class="block text-xs font-bold text-slate-700 mb-1">
                                            3. Nilai IRM <span class="text-rose-500">*</span>
                                        </label>
                                        <div class="grid grid-cols-3 gap-1.5">
                                            <button type="button" id="irmBtn_I" onclick="selectFormIrm('I')" class="irm-pill-btn active-I py-2 px-1 rounded-xl font-mono font-bold text-xs cursor-pointer text-center" title="Introduced (Diperkenalkan)">
                                                I
                                            </button>
                                            <button type="button" id="irmBtn_R" onclick="selectFormIrm('R')" class="irm-pill-btn py-2 px-1 rounded-xl font-mono font-bold text-xs cursor-pointer text-center" title="Reinforced (Diperkuat)">
                                                R
                                            </button>
                                            <button type="button" id="irmBtn_M" onclick="selectFormIrm('M')" class="irm-pill-btn py-2 px-1 rounded-xl font-mono font-bold text-xs cursor-pointer text-center" title="Mastered (Dikuasai)">
                                                M
                                            </button>
                                        </div>
                                    </div>

                                    <!-- Tombol Submit -->
                                    <div class="lg:col-span-2">
                                        <button type="submit" id="btnSubmitQuickMap" class="w-full py-2 px-3.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-xs shadow-sm transition border-none cursor-pointer flex items-center justify-center gap-1.5 whitespace-nowrap">
                                            <i class="fa fa-check-circle"></i> <span id="btnSubmitQuickMapText">Simpan ke Matriks</span>
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>

                        <!-- Card Rekapitulasi Status IRM & Bobot per CPL -->
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-3 mb-6">
                            <?php foreach ($cpl_mk_data['cpls'] as $c): ?>
                            <?php $irm_cnt = $c->irm_counts ?? ['I' => 0, 'R' => 0, 'M' => 0]; ?>
                            <div id="cplCard_<?= (int)$c->id ?>" class="p-3.5 rounded-2xl border transition flex flex-col justify-between <?= $c->is_valid_100 ? 'bg-emerald-50/40 border-emerald-200' : 'bg-rose-50/40 border-rose-200' ?>">
                                <div>
                                    <div class="flex items-center justify-between gap-2 mb-1.5">
                                        <span id="cplCardBadge_<?= (int)$c->id ?>" class="font-mono font-bold text-xs px-2 py-0.5 rounded <?= $c->is_valid_100 ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-800' ?>">
                                            <?= html_escape($c->kode_cpl) ?>
                                        </span>
                                        <span id="cplCardTotal_<?= (int)$c->id ?>" class="text-xs font-bold <?= $c->is_valid_100 ? 'text-emerald-700' : 'text-rose-700' ?>">
                                            <?= number_format($c->total_bobot, 2) ?>% / 100%
                                        </span>
                                    </div>
                                    <p class="text-[11px] text-slate-600 leading-relaxed mb-3 m-0">
                                        <?= html_escape($c->deskripsi) ?>
                                    </p>
                                </div>
                                <div class="flex items-center justify-between gap-2 flex-wrap pt-2" style="border-top: 1px solid rgba(148, 163, 184, 0.25);">
                                    <div class="flex items-center gap-1.5 text-[10px] font-bold">
                                        <span class="px-2 py-0.5 rounded bg-sky-100 text-sky-800 font-mono">I: <span id="cplCardI_<?= (int)$c->id ?>"><?= (int)$irm_cnt['I'] ?></span></span>
                                        <span class="px-2 py-0.5 rounded bg-amber-100 text-amber-800 font-mono">R: <span id="cplCardR_<?= (int)$c->id ?>"><?= (int)$irm_cnt['R'] ?></span></span>
                                        <span class="px-2 py-0.5 rounded bg-emerald-100 text-emerald-800 font-mono">M: <span id="cplCardM_<?= (int)$c->id ?>"><?= (int)$irm_cnt['M'] ?></span></span>
                                    </div>
                                    <button type="button" onclick="openAturBobotModal(<?= $c->id ?>, '<?= html_escape(addslashes($c->kode_cpl)) ?>')" class="py-1 px-2.5 rounded-lg font-bold text-[11px] inline-flex items-center gap-1 transition border-none cursor-pointer whitespace-nowrap <?= $c->is_valid_100 ? 'bg-emerald-600 hover:bg-emerald-700 text-white' : 'bg-rose-600 hover:bg-rose-700 text-white' ?>" title="Atur Bobot Nilai IRM untuk <?= html_escape($c->kode_cpl) ?>">
                                        <i class="fa fa-sliders"></i> Atur Bobot IRM
                                    </button>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>

                        <!-- Toolbar Pencarian Tabel Matriks CPL-MK -->
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-3">
                            <div class="flex items-center gap-2 flex-wrap">
                                <span class="inline-flex items-center gap-1.5 text-xs font-bold bg-indigo-50 text-indigo-700 px-3 py-1 rounded-full border border-indigo-200">
                                    <i class="fa fa-table"></i> <?= count($mapped_mks) ?> Mata Kuliah Terpetakan
                                </span>
                                <span class="text-xs text-slate-500">
                                    Klik badge <strong>I / R / M</strong> pada tabel jika ingin mengubah atau menghapus pemetaan.
                                </span>
                            </div>
                            <div class="shrink-0">
                                <input type="text" id="matrixMkSearchInput" onkeyup="filterMatrixMkTable()" placeholder="Cari kode atau nama MK di matriks..." class="obe-input-control text-xs px-3.5 py-2 w-full sm:w-60">
                            </div>
                        </div>

                        <!-- Tabel Matriks CPL vs MK (Hanya Menampilkan Hasil Inputan Pemetaan) -->
                        <div class="overflow-x-auto rounded-2xl border border-slate-200 obe-matrix-table">
                            <table class="w-full text-left border-collapse text-xs" id="matrixCplMkTable">
                                <thead>
                                    <tr class="bg-slate-100 text-slate-800 font-bold border-b border-slate-200">
                                        <th class="py-3 px-3 w-10 text-center sticky left-0 bg-slate-100 z-10">No</th>
                                        <th class="py-3 px-3 w-28 sticky left-10 bg-slate-100 z-10">Kode MK</th>
                                        <th class="py-3 px-4 min-w-[220px]">Nama Mata Kuliah</th>
                                        <?php foreach ($cpl_mk_data['cpls'] as $c): ?>
                                        <th id="cplTh_<?= (int)$c->id ?>" class="py-3 px-2 text-center min-w-[96px] border-l border-slate-200 <?= $c->is_valid_100 ? 'bg-emerald-50/70 text-emerald-900' : 'bg-rose-50/70 text-rose-900' ?>">
                                            <span class="block font-bold font-mono text-xs"><?= html_escape($c->kode_cpl) ?></span>
                                            <span id="cplThTotal_<?= (int)$c->id ?>" class="text-[10px] font-semibold block"><?= number_format($c->total_bobot, 1) ?>%</span>
                                        </th>
                                        <?php endforeach; ?>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100 bg-white">
                                    <?php if (empty($mapped_mks)): ?>
                                    <tr>
                                        <td colspan="<?= 3 + count($cpl_mk_data['cpls']) ?>" class="py-10 px-4 text-center text-slate-400">
                                            <i class="fa fa-th text-3xl mb-2 block text-slate-300"></i>
                                            <p class="font-semibold text-slate-600 text-xs mb-1">Belum ada pemetaan CPL ke Mata Kuliah.</p>
                                            <p class="text-[11px] text-slate-400 m-0">Gunakan fitur <strong>Petakan CPL ke Mata Kuliah &amp; Nilai IRM</strong> di atas untuk mulai mengisi matriks.</p>
                                        </td>
                                    </tr>
                                    <?php else: ?>
                                        <?php $mno = 1; foreach ($mapped_mks as $mk): ?>
                                        <tr class="hover:bg-slate-50/80 transition matrix-mk-row" data-search="<?= html_escape(strtolower($mk->kode . ' ' . $mk->nama)) ?>">
                                            <td class="py-3 px-3 text-center text-slate-500 sticky left-0 bg-white matrix-row-num"><?= $mno++ ?></td>
                                            <td class="py-3 px-3 font-mono font-bold text-slate-800 sticky left-10 bg-white whitespace-nowrap"><?= html_escape($mk->kode) ?></td>
                                            <td class="py-3 px-4 font-semibold text-slate-800">
                                                <?= html_escape($mk->nama) ?>
                                                <?php if (!empty($mk->semester) && (int)$mk->semester < 99): ?>
                                                <span class="text-[10px] font-normal text-slate-400 ml-1">(Smt <?= (int)$mk->semester ?>)</span>
                                                <?php endif; ?>
                                            </td>
                                            <?php foreach ($cpl_mk_data['cpls'] as $c): ?>
                                                <?php
                                                    $key = $c->id . '_' . $mk->id;
                                                    $val = isset($cpl_mk_data['weights'][$key]) ? (float)$cpl_mk_data['weights'][$key] : 0.0;
                                                    $irm = $cpl_mk_data['irm_levels'][$key] ?? '';
                                                    $has_map = ($irm !== '' || $val > 0);

                                                    $badgeStyle = 'bg-slate-100 text-slate-700 border-slate-300';
                                                    $irmLabelFull = '';
                                                    if ($irm === 'I') {
                                                        $badgeStyle = 'bg-sky-100 text-sky-800 border-sky-300 hover:bg-sky-200';
                                                        $irmLabelFull = 'Introduced';
                                                    } elseif ($irm === 'R') {
                                                        $badgeStyle = 'bg-amber-100 text-amber-800 border-amber-300 hover:bg-amber-200';
                                                        $irmLabelFull = 'Reinforced';
                                                    } elseif ($irm === 'M') {
                                                        $badgeStyle = 'bg-emerald-100 text-emerald-800 border-emerald-300 hover:bg-emerald-200';
                                                        $irmLabelFull = 'Mastered';
                                                    }
                                                ?>
                                                <td class="py-2.5 px-2 text-center border-l border-slate-100 <?= $has_map ? 'bg-blue-50/25' : '' ?>">
                                                    <?php if ($has_map): ?>
                                                        <button type="button"
                                                            onclick="openEditMatrixCellModal(<?= (int)$c->id ?>, '<?= html_escape(addslashes($c->kode_cpl)) ?>', <?= (int)$mk->id ?>, '<?= html_escape(addslashes('[' . $mk->kode . '] ' . $mk->nama)) ?>', '<?= html_escape($irm ?: 'I') ?>')"
                                                            class="inline-flex flex-col items-center gap-0.5 bg-transparent border-none p-0 cursor-pointer group"
                                                            title="Klik untuk ubah nilai IRM atau hapus pemetaan <?= html_escape($c->kode_cpl) ?> pada <?= html_escape($mk->nama) ?>">
                                                            <span class="inline-flex items-center justify-center min-w-[30px] px-2.5 py-0.5 rounded-lg border font-mono font-extrabold text-xs shadow-xs transition <?= $badgeStyle ?>">
                                                                <?= html_escape($irm ?: '✓') ?>
                                                            </span>
                                                            <?php if ($val > 0): ?>
                                                            <span class="text-[10px] font-mono font-semibold text-slate-500 group-hover:text-slate-800">
                                                                <?= number_format($val, 1) ?>%
                                                            </span>
                                                            <?php endif; ?>
                                                        </button>
                                                    <?php else: ?>
                                                        <span class="text-slate-300 font-medium select-none">&mdash;</span>
                                                    <?php endif; ?>
                                                </td>
                                            <?php endforeach; ?>
                                        </tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<!-- Modal Tambah / Edit Profil Lulusan -->
<div id="profilModal" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-sm hidden animate-fade-in p-4">
    <div class="bg-white rounded-3xl max-w-lg w-full shadow-2xl border border-slate-100 overflow-hidden transform transition-all duration-300">
        <div class="bg-gradient-to-r from-indigo-700 to-blue-700 px-6 py-4 text-white flex items-center justify-between">
            <h3 class="text-base font-bold text-white m-0" id="profilModalTitle">Tambah Profil Lulusan</h3>
            <button type="button" onclick="closeProfilModal()" class="text-white/80 hover:text-white text-xl bg-transparent border-none cursor-pointer">
                &times;
            </button>
        </div>
        <form action="<?= base_url('kaprodi/cpl/save_profil') ?>" method="POST" class="p-6 m-0">
            <input type="hidden" name="id" id="modalProfilId" value="">
            <input type="hidden" name="prodi_id" value="<?= $prodi_id ?>">

            <div class="mb-4">
                <label class="block text-xs font-bold text-slate-700 mb-1">Kode Profil <span class="text-rose-500">*</span></label>
                <input type="text" name="kode_profil" id="modalKodeProfil" required placeholder="Contoh: PL-01" class="w-full text-xs px-3.5 py-2.5 border border-slate-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:outline-none uppercase font-mono">
            </div>

            <div class="mb-4">
                <label class="block text-xs font-bold text-slate-700 mb-1">Nama Peran / Profesi Lulusan <span class="text-rose-500">*</span></label>
                <input type="text" name="nama_profil" id="modalNamaProfil" required placeholder="Contoh: Software Engineer, Data Scientist" class="w-full text-xs px-3.5 py-2.5 border border-slate-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:outline-none">
            </div>

            <div class="mb-6">
                <label class="block text-xs font-bold text-slate-700 mb-1">Deskripsi Profil</label>
                <textarea name="deskripsi" id="modalDeskripsiProfil" rows="3" placeholder="Deskripsi kompetensi dan lingkup kerja lulusan..." class="w-full text-xs px-3.5 py-2.5 border border-slate-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:outline-none leading-relaxed"></textarea>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                <button type="button" onclick="closeProfilModal()" class="px-4 py-2.5 text-xs font-semibold text-slate-600 bg-slate-100 hover:bg-slate-200 rounded-xl transition border-none cursor-pointer">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2.5 text-xs font-bold text-white bg-indigo-600 hover:bg-indigo-700 rounded-xl shadow-md transition border-none cursor-pointer">
                    Simpan Profil
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Tambah / Edit CPL -->
<div id="cplModal" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-sm hidden animate-fade-in p-4">
    <div class="bg-white rounded-3xl max-w-lg w-full shadow-2xl border border-slate-100 overflow-hidden transform transition-all duration-300">
        <div class="bg-gradient-to-r from-blue-700 to-indigo-700 px-6 py-4 text-white flex items-center justify-between">
            <h3 class="text-base font-bold text-white m-0" id="modalTitle">Tambah Capaian Pembelajaran Lulusan (CPL)</h3>
            <button type="button" onclick="closeCplModal()" class="text-white/80 hover:text-white text-xl bg-transparent border-none cursor-pointer">
                &times;
            </button>
        </div>
        <form action="<?= base_url('kaprodi/cpl/save') ?>" method="POST" class="p-6 m-0">
            <input type="hidden" name="id" id="modalCplId" value="">
            <input type="hidden" name="prodi_id" value="<?= $prodi_id ?>">

            <div class="mb-4">
                <label class="block text-xs font-bold text-slate-700 mb-1">Kode CPL <span class="text-rose-500">*</span></label>
                <input type="text" name="kode_cpl" id="modalKodeCpl" required placeholder="Contoh: CPL-01" class="w-full text-xs px-3.5 py-2.5 border border-slate-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:outline-none uppercase font-mono">
                <span class="text-[11px] text-slate-400 mt-1 block">Gunakan format standar kode CPL program studi.</span>
            </div>

            <div class="mb-4">
                <label class="block text-xs font-bold text-slate-700 mb-1">Kategori CPL <span class="text-rose-500">*</span></label>
                <select name="kategori" id="modalKategori" required class="w-full text-xs px-3.5 py-2.5 border border-slate-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:outline-none bg-white">
                    <option value="Sikap">Sikap</option>
                    <option value="Pengetahuan" selected>Pengetahuan</option>
                    <option value="Keterampilan Umum">Keterampilan Umum</option>
                    <option value="Keterampilan Khusus">Keterampilan Khusus</option>
                </select>
            </div>

            <div class="mb-6">
                <label class="block text-xs font-bold text-slate-700 mb-1">Deskripsi / Indikator CPL <span class="text-rose-500">*</span></label>
                <textarea name="deskripsi" id="modalDeskripsi" rows="4" required placeholder="Tuliskan rumusan kompetensi atau indikator kemampuan lulusan..." class="w-full text-xs px-3.5 py-2.5 border border-slate-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:outline-none leading-relaxed"></textarea>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                <button type="button" onclick="closeCplModal()" class="px-4 py-2.5 text-xs font-semibold text-slate-600 bg-slate-100 hover:bg-slate-200 rounded-xl transition border-none cursor-pointer">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2.5 text-xs font-bold text-white bg-blue-600 hover:bg-blue-700 rounded-xl shadow-md transition border-none cursor-pointer">
                    Simpan CPL
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Atur Bobot Nilai IRM per CPL (Validasi Wajib 100%) -->
<div id="bobotModal" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-sm hidden animate-fade-in p-4">
    <div class="bg-white rounded-3xl max-w-2xl w-full shadow-2xl border border-slate-100 overflow-hidden transform transition-all duration-300 flex flex-col max-h-[90vh]">
        <div class="bg-gradient-to-r from-blue-700 to-indigo-800 px-6 py-4 text-white flex items-center justify-between shrink-0">
            <div>
                <h3 class="text-base font-bold text-white m-0" id="bobotModalTitle">Atur Bobot Nilai IRM</h3>
                <p class="text-xs text-blue-200 mt-0.5 mb-0">Atur rasio poin IRM (I / R / M) atau sesuaikan persentase bobot tiap MK terpetakan pada CPL ini hingga tepat 100.00%.</p>
            </div>
            <button type="button" onclick="closeAturBobotModal()" class="text-white/80 hover:text-white text-xl bg-transparent border-none cursor-pointer">
                &times;
            </button>
        </div>

        <form action="<?= base_url('kaprodi/cpl/save_cpl_mk') ?>" method="POST" id="formBobotCplMk" onsubmit="return validateBobotForm()" class="m-0 flex flex-col flex-1 overflow-hidden">
            <input type="hidden" name="cpl_id" id="modalBobotCplId" value="">
            <input type="hidden" name="prodi_id" value="<?= $prodi_id ?>">

            <!-- Panel Pengaturan Rasio / Poin Bobot Nilai IRM (I, R, M) -->
            <div class="px-6 py-4 bg-slate-50 border-b border-slate-200 shrink-0">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-3">
                    <span class="text-xs font-bold text-slate-700">
                        <i class="fa fa-sliders text-indigo-600 mr-1"></i> Pengaturan Poin Bobot Nilai IRM pada CPL Ini
                    </span>
                    <div class="flex items-center gap-2">
                        <span class="text-xs font-semibold text-slate-500">Total:</span>
                        <span id="liveTotalText" class="text-xs font-bold font-mono px-3 py-1 rounded-full bg-slate-200 text-slate-800">
                            0.00% / 100.00%
                        </span>
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-12 gap-2.5 items-end">
                    <div class="sm:col-span-3">
                        <label for="irmRatio_I" class="block text-[11px] font-bold text-sky-700 mb-1">Bobot Nilai I</label>
                        <input type="number" step="0.1" min="0" id="irmRatio_I" value="1" class="obe-input-control w-full text-xs font-mono font-bold text-center px-2.5 py-2">
                    </div>
                    <div class="sm:col-span-3">
                        <label for="irmRatio_R" class="block text-[11px] font-bold text-amber-700 mb-1">Bobot Nilai R</label>
                        <input type="number" step="0.1" min="0" id="irmRatio_R" value="2" class="obe-input-control w-full text-xs font-mono font-bold text-center px-2.5 py-2">
                    </div>
                    <div class="sm:col-span-3">
                        <label for="irmRatio_M" class="block text-[11px] font-bold text-emerald-700 mb-1">Bobot Nilai M</label>
                        <input type="number" step="0.1" min="0" id="irmRatio_M" value="3" class="obe-input-control w-full text-xs font-mono font-bold text-center px-2.5 py-2">
                    </div>
                    <div class="sm:col-span-3">
                        <button type="button" onclick="applyIrmRatioWeights()" class="w-full py-2 px-3 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold shadow-sm transition border-none cursor-pointer flex items-center justify-center gap-1.5 whitespace-nowrap" title="Hitung ulang bobot % semua MK terpetakan berdasarkan rasio poin I, R, M di atas">
                            <i class="fa fa-magic"></i> Terapkan
                        </button>
                    </div>
                </div>
            </div>

            <!-- Daftar MK yang Sudah Dipetakan dengan IRM pada CPL Ini -->
            <div class="p-6 overflow-y-auto flex-1">
                <div class="flex items-center justify-between gap-2 mb-3">
                    <p class="text-xs text-slate-500 m-0">Daftar Mata Kuliah terpetakan pada CPL ini (<strong id="bobotMappedCount">0</strong> MK). Anda juga dapat menyesuaikan angka <strong>%</strong> langsung di bawah:</p>
                </div>
                <div class="space-y-2.5" id="bobotMkList">
                    <!-- Dirender dinamis berdasarkan MK yang sudah dipetakan pada CPL -->
                </div>
            </div>

            <div class="px-6 py-4 bg-slate-50 border-t border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-2 shrink-0">
                <span id="warningBobotText" class="text-xs font-semibold text-rose-600"></span>
                <div class="flex items-center justify-end gap-2.5">
                    <button type="button" onclick="closeAturBobotModal()" class="px-4 py-2 text-xs font-semibold text-slate-600 bg-slate-200 hover:bg-slate-300 rounded-xl transition border-none cursor-pointer">
                        Batal
                    </button>
                    <button type="submit" id="btnSubmitBobot" class="px-5 py-2 text-xs font-bold text-white bg-blue-600 hover:bg-blue-700 rounded-xl shadow-md transition border-none cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed">
                        Simpan Bobot (Wajib 100%)
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Modal Ubah / Hapus Pemetaan Sel Matriks CPL-MK -->
<div id="editCellIrmModal" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-sm hidden animate-fade-in p-4">
    <div class="bg-white rounded-3xl max-w-md w-full shadow-2xl border border-slate-100 overflow-hidden">
        <div class="bg-gradient-to-r from-indigo-700 to-blue-700 px-6 py-4 text-white flex items-center justify-between">
            <div>
                <h3 class="text-sm font-bold text-white m-0">Ubah / Hapus Pemetaan CPL–MK</h3>
                <p class="text-[11px] text-blue-100 mt-0.5 mb-0" id="editCellSubLabel"></p>
            </div>
            <button type="button" onclick="closeEditMatrixCellModal()" class="text-white/80 hover:text-white text-xl bg-transparent border-none cursor-pointer">
                &times;
            </button>
        </div>
        <form action="<?= base_url('kaprodi/cpl/update_irm') ?>" method="POST" id="formEditMatrixCell" class="p-6 m-0">
            <input type="hidden" name="prodi_id" value="<?= $prodi_id ?>">
            <input type="hidden" name="cpl_id" id="editCellCplId" value="">
            <input type="hidden" name="mata_kuliah_id" id="editCellMkId" value="">
            <input type="hidden" name="level_irm" id="editCellLevelIrm" value="I">

            <div class="mb-4 p-3 rounded-xl bg-slate-50 border border-slate-200">
                <div class="text-[11px] text-slate-500 font-semibold">Mata Kuliah</div>
                <div class="text-xs font-bold text-slate-900 mt-0.5" id="editCellMkName"></div>
            </div>

            <div class="mb-5">
                <label class="block text-xs font-bold text-slate-700 mb-2">Pilih Tingkat Penguasaan IRM</label>
                <div class="grid grid-cols-3 gap-2">
                    <button type="button" id="modalIrmBtn_I" onclick="selectModalCellIrm('I')" class="irm-pill-btn py-2.5 px-2 rounded-xl text-center cursor-pointer">
                        <span class="block font-mono font-extrabold text-sm">I</span>
                        <span class="block text-[10px] font-semibold mt-0.5">Introduced</span>
                    </button>
                    <button type="button" id="modalIrmBtn_R" onclick="selectModalCellIrm('R')" class="irm-pill-btn py-2.5 px-2 rounded-xl text-center cursor-pointer">
                        <span class="block font-mono font-extrabold text-sm">R</span>
                        <span class="block text-[10px] font-semibold mt-0.5">Reinforced</span>
                    </button>
                    <button type="button" id="modalIrmBtn_M" onclick="selectModalCellIrm('M')" class="irm-pill-btn py-2.5 px-2 rounded-xl text-center cursor-pointer">
                        <span class="block font-mono font-extrabold text-sm">M</span>
                        <span class="block text-[10px] font-semibold mt-0.5">Mastered</span>
                    </button>
                </div>
                <p class="text-[11px] text-slate-400 mt-2 mb-0">Bobot kolom CPL akan otomatis dihitung ulang ke 100% sesuai proporsi IRM (I=1, R=2, M=3).</p>
            </div>

            <div class="flex items-center justify-between gap-2 pt-4 border-t border-slate-100">
                <button type="button" onclick="deleteMatrixCellMapping()" class="px-3.5 py-2 text-xs font-bold text-rose-600 bg-rose-50 hover:bg-rose-100 border border-rose-200 rounded-xl transition cursor-pointer inline-flex items-center gap-1.5">
                    <i class="fa fa-trash"></i> Hapus Pemetaan
                </button>
                <div class="flex items-center gap-2">
                    <button type="button" onclick="closeEditMatrixCellModal()" class="px-3.5 py-2 text-xs font-semibold text-slate-600 bg-slate-100 hover:bg-slate-200 rounded-xl transition border-none cursor-pointer">
                        Batal
                    </button>
                    <button type="submit" class="px-4 py-2 text-xs font-bold text-white bg-indigo-600 hover:bg-indigo-700 rounded-xl shadow-sm transition border-none cursor-pointer">
                        Simpan
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    function switchObeTab(tab) {
        const tabMap = {
            profil: { btn: 'tabBtnProfil', content: 'tabContentProfil' },
            cpl:    { btn: 'tabBtnCpl',    content: 'tabContentCpl' },
            cpl_mk: { btn: 'tabBtnCplMk',  content: 'tabContentCplMk' }
        };
        Object.keys(tabMap).forEach(t => {
            const btn = document.getElementById(tabMap[t].btn);
            const content = document.getElementById(tabMap[t].content);
            if (btn && content) {
                if (t === tab) {
                    btn.classList.add('is-active');
                    content.classList.remove('hidden');
                } else {
                    btn.classList.remove('is-active');
                    content.classList.add('hidden');
                }
            }
        });
    }

    function filterBobotMkList() {
        const q = (document.getElementById('bobotMkSearchInput')?.value || '').toLowerCase().trim();
        document.querySelectorAll('#bobotMkList .bobot-mk-item').forEach(item => {
            const text = item.getAttribute('data-search') || '';
            item.style.display = (q === '' || text.indexOf(q) > -1) ? '' : 'none';
        });
    }

    // Modal Profil
    function openAddProfilModal() {
        document.getElementById('profilModalTitle').innerText = 'Tambah Profil Lulusan';
        document.getElementById('modalProfilId').value = '';
        document.getElementById('modalKodeProfil').value = '';
        document.getElementById('modalNamaProfil').value = '';
        document.getElementById('modalDeskripsiProfil').value = '';
        document.getElementById('profilModal').classList.remove('hidden');
    }

    function openEditProfilModal(id, kode, nama, deskripsi) {
        document.getElementById('profilModalTitle').innerText = 'Edit Profil Lulusan: ' + kode;
        document.getElementById('modalProfilId').value = id;
        document.getElementById('modalKodeProfil').value = kode;
        document.getElementById('modalNamaProfil').value = nama;
        document.getElementById('modalDeskripsiProfil').value = deskripsi;
        document.getElementById('profilModal').classList.remove('hidden');
    }

    function closeProfilModal() {
        document.getElementById('profilModal').classList.add('hidden');
    }

    // Modal CPL
    function openAddCplModal() {
        document.getElementById('modalTitle').innerText = 'Tambah Capaian Pembelajaran Lulusan (CPL)';
        document.getElementById('modalCplId').value = '';
        document.getElementById('modalKodeCpl').value = '';
        document.getElementById('modalKategori').value = 'Pengetahuan';
        document.getElementById('modalDeskripsi').value = '';
        document.getElementById('cplModal').classList.remove('hidden');
    }

    function openEditCplModal(id, kode, kategori, deskripsi) {
        document.getElementById('modalTitle').innerText = 'Edit CPL: ' + kode;
        document.getElementById('modalCplId').value = id;
        document.getElementById('modalKodeCpl').value = kode;
        document.getElementById('modalKategori').value = kategori;
        document.getElementById('modalDeskripsi').value = deskripsi;
        document.getElementById('cplModal').classList.remove('hidden');
    }

    function closeCplModal() {
        document.getElementById('cplModal').classList.add('hidden');
    }

    function escapeHtmlText(str) {
        return String(str || '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    // Modal Atur Bobot Nilai IRM per CPL (hanya menampilkan MK yang sudah dipetakan dengan IRM)
    function openAturBobotModal(cplId, kodeCpl) {
        document.getElementById('bobotModalTitle').innerText = 'Atur Bobot Nilai IRM — ' + kodeCpl;
        document.getElementById('modalBobotCplId').value = cplId;

        const listEl = document.getElementById('bobotMkList');
        const countEl = document.getElementById('bobotMappedCount');
        const rI = document.getElementById('irmRatio_I');
        const rR = document.getElementById('irmRatio_R');
        const rM = document.getElementById('irmRatio_M');
        if (rI) rI.value = '1';
        if (rR) rR.value = '2';
        if (rM) rM.value = '3';

        if (listEl) {
            listEl.innerHTML = '<div class="py-6 text-center text-xs text-slate-400"><i class="fa fa-spinner fa-spin mr-1"></i> Memuat mata kuliah terpetakan...</div>';
        }
        document.getElementById('bobotModal').classList.remove('hidden');

        fetch('<?= base_url("kaprodi/cpl/get_cpl_mk_json/") ?>' + cplId)
            .then(res => res.json())
            .then(data => {
                const items = (data && Array.isArray(data.items)) ? data.items : [];
                if (countEl) countEl.innerText = items.length;

                if (!listEl) return;
                if (items.length === 0) {
                    listEl.innerHTML =
                        '<div class="py-8 px-4 text-center rounded-2xl border border-dashed border-slate-300 bg-slate-50">' +
                        '<i class="fa fa-info-circle text-2xl text-slate-400 mb-2 block"></i>' +
                        '<p class="text-xs font-bold text-slate-700 mb-1">Belum ada Mata Kuliah yang dipetakan ke ' + escapeHtmlText(kodeCpl) + '</p>' +
                        '<p class="text-[11px] text-slate-500 m-0">Tambahkan pemetaan terlebih dahulu lewat form <strong>Petakan CPL ke Mata Kuliah &amp; Nilai IRM</strong> di atas.</p>' +
                        '</div>';
                    recalculateLiveBobot();
                    return;
                }

                const irmMeta = {
                    I: { label: 'I - Introduced', cls: 'bg-sky-100 text-sky-800 border-sky-300' },
                    R: { label: 'R - Reinforced', cls: 'bg-amber-100 text-amber-800 border-amber-300' },
                    M: { label: 'M - Mastered',   cls: 'bg-emerald-100 text-emerald-800 border-emerald-300' }
                };

                listEl.innerHTML = items.map(item => {
                    const lvl = (item.level_irm || 'I').toUpperCase();
                    const meta = irmMeta[lvl] || irmMeta.I;
                    const mkId = parseInt(item.mata_kuliah_id, 10);
                    const bobot = (parseFloat(item.bobot_cpl) || 0).toFixed(2);
                    return (
                        '<div class="bobot-mk-item flex flex-col sm:flex-row sm:items-center justify-between gap-3 p-3 rounded-xl border border-slate-200 bg-slate-50/60" data-irm="' + lvl + '">' +
                            '<div class="flex-1 min-w-0">' +
                                '<span class="font-mono font-bold text-xs text-indigo-700 mr-2">' + escapeHtmlText(item.kode) + '</span>' +
                                '<span class="text-xs font-semibold text-slate-800">' + escapeHtmlText(item.nama) + '</span>' +
                            '</div>' +
                            '<div class="flex items-center gap-2.5 shrink-0">' +
                                '<input type="hidden" name="mk_irm[' + mkId + ']" value="' + lvl + '">' +
                                '<span class="px-2.5 py-1 rounded-lg border font-mono font-bold text-[11px] whitespace-nowrap ' + meta.cls + '">' + meta.label + '</span>' +
                                '<div class="w-24 flex items-center gap-1">' +
                                    '<input type="number" step="0.01" min="0.01" max="100" name="mk_weights[' + mkId + ']" id="weight_mk_' + mkId + '" data-irm="' + lvl + '" value="' + bobot + '" oninput="recalculateLiveBobot()" class="obe-input-control w-full text-xs font-mono font-bold text-right px-2.5 py-1.5">' +
                                    '<span class="text-xs font-semibold text-slate-500">%</span>' +
                                '</div>' +
                            '</div>' +
                        '</div>'
                    );
                }).join('');

                recalculateLiveBobot();
            })
            .catch(() => {
                if (listEl) {
                    listEl.innerHTML = '<div class="py-6 text-center text-xs text-rose-500">Gagal memuat data bobot IRM. Silakan coba lagi.</div>';
                }
                recalculateLiveBobot();
            });
    }

    function applyIrmRatioWeights() {
        const ratioMap = {
            I: Math.max(0, parseFloat(document.getElementById('irmRatio_I')?.value) || 0),
            R: Math.max(0, parseFloat(document.getElementById('irmRatio_R')?.value) || 0),
            M: Math.max(0, parseFloat(document.getElementById('irmRatio_M')?.value) || 0)
        };

        const weightInputs = Array.from(document.querySelectorAll('#bobotMkList input[id^="weight_mk_"]'));
        if (weightInputs.length === 0) {
            alert('Belum ada mata kuliah yang dipetakan pada CPL ini.');
            return;
        }

        let totalPts = 0;
        const targets = weightInputs.map(el => {
            const lvl = (el.getAttribute('data-irm') || 'I').toUpperCase();
            const pts = ratioMap[lvl] || 0;
            totalPts += pts;
            return { el, pts };
        });

        if (totalPts <= 0) {
            alert('Poin rasio IRM untuk level yang ada di CPL ini tidak boleh semua 0.');
            return;
        }

        let running = 0.0;
        targets.forEach((item, idx) => {
            let val;
            if (idx === targets.length - 1) {
                val = +(100.0 - running).toFixed(2);
            } else {
                val = +((item.pts / totalPts) * 100.0).toFixed(2);
                running = +(running + val).toFixed(2);
            }
            item.el.value = val.toFixed(2);
        });

        recalculateLiveBobot();
    }

    const EXISTING_CPL_MK_IRM = <?= json_encode($cpl_mk_data['irm_levels'] ?? new stdClass()) ?>;

    function selectFormIrm(level) {
        const hiddenInput = document.getElementById('mapIrmValue');
        if (hiddenInput) hiddenInput.value = level;
        ['I', 'R', 'M'].forEach(lvl => {
            const btn = document.getElementById('irmBtn_' + lvl);
            if (!btn) return;
            btn.classList.remove('active-I', 'active-R', 'active-M');
            if (lvl === level) {
                btn.classList.add('active-' + lvl);
            }
        });
    }

    function updateMapPairHint() {
        const cplId = document.getElementById('mapCplSelect')?.value || '';
        const mkId = document.getElementById('mapMkSelect')?.value || '';
        const badge = document.getElementById('mapPairStatusBadge');
        const btnTxt = document.getElementById('btnSubmitQuickMapText');
        if (!badge || !btnTxt) return;

        if (!cplId || !mkId) {
            badge.style.display = 'none';
            btnTxt.innerText = 'Simpan ke Matriks';
            return;
        }

        const key = cplId + '_' + mkId;
        const existingLvl = EXISTING_CPL_MK_IRM[key] || '';
        badge.style.display = 'inline-flex';
        if (existingLvl) {
            selectFormIrm(existingLvl);
            badge.innerText = 'Sudah ada di matriks (Saat ini: ' + existingLvl + ') — akan diperbarui';
            badge.className = 'text-[11px] font-semibold px-3 py-1 rounded-full border bg-amber-50 text-amber-800 border-amber-200';
            btnTxt.innerText = 'Perbarui di Matriks';
        } else {
            badge.innerText = 'Pemetaan baru — akan ditambahkan ke matriks';
            badge.className = 'text-[11px] font-semibold px-3 py-1 rounded-full border bg-emerald-50 text-emerald-700 border-emerald-200';
            btnTxt.innerText = 'Tambahkan ke Matriks';
        }
    }

    function selectModalCellIrm(level) {
        const input = document.getElementById('editCellLevelIrm');
        if (input) input.value = level;
        ['I', 'R', 'M'].forEach(lvl => {
            const btn = document.getElementById('modalIrmBtn_' + lvl);
            if (!btn) return;
            btn.classList.remove('active-I', 'active-R', 'active-M');
            if (lvl === level) {
                btn.classList.add('active-' + lvl);
            }
        });
    }

    function openEditMatrixCellModal(cplId, kodeCpl, mkId, mkName, currentIrm) {
        document.getElementById('editCellCplId').value = cplId;
        document.getElementById('editCellMkId').value = mkId;
        document.getElementById('editCellSubLabel').innerText = 'Pemetaan ' + kodeCpl;
        document.getElementById('editCellMkName').innerText = mkName;
        selectModalCellIrm(currentIrm || 'I');
        document.getElementById('editCellIrmModal').classList.remove('hidden');
    }

    function closeEditMatrixCellModal() {
        document.getElementById('editCellIrmModal').classList.add('hidden');
    }

    function deleteMatrixCellMapping() {
        const form = document.getElementById('formEditMatrixCell');
        const input = document.getElementById('editCellLevelIrm');
        if (!form || !input) return;
        input.value = '';
        form.submit();
    }

    function filterMatrixMkTable() {
        const q = (document.getElementById('matrixMkSearchInput')?.value || '').toLowerCase().trim();
        let visibleNo = 1;
        document.querySelectorAll('#matrixCplMkTable .matrix-mk-row').forEach(row => {
            const text = row.getAttribute('data-search') || '';
            if (q === '' || text.indexOf(q) > -1) {
                row.style.display = '';
                const numEl = row.querySelector('.matrix-row-num');
                if (numEl) numEl.innerText = visibleNo++;
            } else {
                row.style.display = 'none';
            }
        });
    }

    function closeAturBobotModal() {
        document.getElementById('bobotModal').classList.add('hidden');
    }

    function recalculateLiveBobot() {
        const inputs = document.querySelectorAll('#bobotMkList input[id^="weight_mk_"]');
        let total = 0.0;
        inputs.forEach(el => {
            const val = parseFloat(el.value) || 0.0;
            total += val;
        });

        const liveTotalText = document.getElementById('liveTotalText');
        const warningText = document.getElementById('warningBobotText');
        const btnSubmit = document.getElementById('btnSubmitBobot');

        liveTotalText.innerText = total.toFixed(2) + '% / 100.00%';

        if (inputs.length === 0) {
            liveTotalText.className = "text-xs font-bold font-mono px-3 py-1 rounded-full bg-slate-200 text-slate-600";
            warningText.innerText = "Belum ada MK terpetakan pada CPL ini.";
            warningText.className = "text-xs font-semibold text-slate-500";
            btnSubmit.setAttribute('disabled', 'disabled');
            return;
        }

        if (Math.abs(total - 100.0) < 0.01) {
            liveTotalText.className = "text-xs font-bold font-mono px-3 py-1 rounded-full bg-emerald-100 text-emerald-800 border border-emerald-300";
            warningText.innerText = "✓ Total tepat 100.00% (Valid untuk disimpan)";
            warningText.className = "text-xs font-semibold text-emerald-600";
            btnSubmit.removeAttribute('disabled');
        } else {
            liveTotalText.className = "text-xs font-bold font-mono px-3 py-1 rounded-full bg-rose-100 text-rose-800 border border-rose-300";
            warningText.innerText = "⚠ Total harus tepat 100.00% (Selisih: " + (100.0 - total).toFixed(2) + "%)";
            warningText.className = "text-xs font-semibold text-rose-600";
            btnSubmit.setAttribute('disabled', 'disabled');
        }
    }

    function validateBobotForm() {
        const inputs = document.querySelectorAll('#bobotMkList input[id^="weight_mk_"]');
        if (inputs.length === 0) {
            alert('Belum ada mata kuliah yang dipetakan pada CPL ini.');
            return false;
        }
        let total = 0.0;
        inputs.forEach(el => {
            const val = parseFloat(el.value) || 0.0;
            total += val;
        });

        if (Math.abs(total - 100.0) > 0.01) {
            alert('Validasi Gagal: Total bobot MK untuk CPL ini harus tepat 100.00%! Saat ini: ' + total.toFixed(2) + '%. Mohon sesuaikan bobot.');
            return false;
        }
        return true;
    }

    function filterCplTable() {
        const input = document.getElementById("cplSearchInput");
        const filter = input.value.toLowerCase();
        const rows = document.getElementsByClassName("cpl-row");

        for (let i = 0; i < rows.length; i++) {
            const kode = rows[i].querySelector(".cpl-kode").textContent.toLowerCase();
            const desc = rows[i].querySelector(".cpl-deskripsi").textContent.toLowerCase();
            if (kode.indexOf(filter) > -1 || desc.indexOf(filter) > -1) {
                rows[i].style.display = "";
            } else {
                rows[i].style.display = "none";
            }
        }
    }
</script>
