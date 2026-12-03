<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<!-- Tailwind CSS CDN non-preflight -->
<script src="https://cdn.tailwindcss.com"></script>
<script>
    tailwind.config = {
        corePlugins: {
            preflight: false,
        }
    }
</script>

<style>
    .obe-content-wrapper,
    .obe-modal-wrapper {
        font-family: 'Open Sans', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
    }
    .obe-input,
    .obe-select {
        border: 1px solid #cbd5e1 !important;
        border-radius: 10px !important;
        height: 38px;
        line-height: 1.3;
        background-color: #ffffff !important;
        color: #1e293b !important;
        box-shadow: none !important;
        transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }
    .obe-input::placeholder {
        color: #94a3b8;
        font-family: 'Open Sans', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
        font-size: 12px;
    }
    .obe-input:focus,
    .obe-select:focus {
        border-color: #2563eb !important;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.14) !important;
        outline: none !important;
    }
    .obe-content-wrapper .dosen-chip {
        border: 1px solid #e2e8f0;
        background: #ffffff;
        transition: all 0.18s ease;
    }
    .obe-content-wrapper .dosen-chip:hover {
        border-color: #93c5fd;
        background: #f8fafc;
        transform: translateY(-1px);
    }
    .obe-content-wrapper .dosen-chip.active-chip {
        border-color: #2563eb;
        background: #eff6ff;
        box-shadow: 0 0 0 2px rgba(37, 99, 235, 0.15);
    }
</style>

<div class="pcoded-content obe-content-wrapper">
    <div class="pcoded-inner-content">
        <div class="main-body">
            <div class="page-wrapper">

                <!-- Alert Flash Messages -->
                <?php if ($this->session->flashdata('success')): ?>
                <div class="mb-4 bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-2xl flex items-center justify-between shadow-sm">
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
                <div class="mb-4 bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 rounded-2xl flex items-center justify-between shadow-sm">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-full bg-rose-100 flex items-center justify-center text-rose-600 font-bold">
                            <i class="fa fa-exclamation-triangle"></i>
                        </div>
                        <div>
                            <p class="font-bold text-sm">Peringatan</p>
                            <p class="text-xs"><?= $this->session->flashdata('error') ?></p>
                        </div>
                    </div>
                    <button type="button" class="text-rose-500 hover:text-rose-700 bg-transparent border-none cursor-pointer" onclick="this.parentElement.remove()">
                        <i class="fa fa-times"></i>
                    </button>
                </div>
                <?php endif; ?>

                <!-- Header Banner -->
                <div class="bg-gradient-to-r from-emerald-700 via-teal-700 to-slate-800 rounded-3xl p-6 text-white mb-6 shadow-lg relative overflow-hidden">
                    <div class="absolute -right-8 -bottom-8 opacity-10 pointer-events-none">
                        <i class="fa fa-users text-9xl"></i>
                    </div>
                    <div class="flex flex-col xl:flex-row xl:items-center justify-between gap-5 relative z-10">
                        <div class="flex-1 min-w-0">
                            <div class="flex flex-wrap items-center gap-2 mb-2.5">
                                <span class="bg-white/20 text-white text-xs font-semibold px-3 py-1 rounded-full border border-white/20 whitespace-nowrap shrink-0">
                                    Penugasan Dosen Pengampu
                                </span>
                                <span class="bg-emerald-400/30 text-emerald-100 text-xs font-semibold px-3 py-1 rounded-full border border-emerald-300/30 whitespace-nowrap shrink-0">
                                    Program Studi <?= html_escape($prodi ? $prodi->nama_prodi : 'Teknik Informatika') ?>
                                </span>
                            </div>
                            <h2 class="text-2xl font-bold tracking-tight text-white m-0">Plotting Dosen Pengampu Mata Kuliah</h2>
                            <p class="text-emerald-100 text-sm mt-1 max-w-2xl">
                                Tambahkan akun dosen dan tetapkan dosen pengampu untuk setiap mata kuliah. Dosen yang ditugaskan akan otomatis melihat mata kuliah tersebut pada menu <strong>Desain RPS &amp; CPMK</strong> untuk menyusun CPMK, Sub-CPMK, dan mengisi nilai OBE.
                            </p>
                        </div>
                        <div class="flex items-center gap-2 flex-wrap shrink-0 self-start xl:self-auto">
                            <?php if ((int)$this->session->userdata('role') === 1 && !empty($all_prodi)): ?>
                            <form method="GET" class="inline-block m-0">
                                <select name="prodi_id" onchange="this.form.submit()" class="bg-white/20 text-white text-xs rounded-xl px-3 py-2.5 border border-white/30 backdrop-blur-md outline-none cursor-pointer">
                                    <?php foreach ($all_prodi as $ap): ?>
                                    <option value="<?= $ap->id ?>" class="text-slate-800" <?= ($prodi_id == $ap->id) ? 'selected' : '' ?>>
                                        Prodi: <?= html_escape($ap->nama_prodi) ?>
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                            </form>
                            <?php endif; ?>

                            <button type="button" onclick="openAddDosenModal()" class="bg-emerald-500 hover:bg-emerald-600 text-white px-4 py-2.5 rounded-xl font-bold text-xs shadow-md flex items-center gap-1.5 transition border-none cursor-pointer whitespace-nowrap">
                                <i class="fa fa-user-plus"></i> Tambah Dosen Baru
                            </button>
                            <button type="button" onclick="openAddPlottingMkModal()" class="bg-white text-slate-800 hover:bg-slate-100 px-4 py-2.5 rounded-xl font-bold text-xs shadow-md flex items-center gap-1.5 transition border-none cursor-pointer whitespace-nowrap">
                                <i class="fa fa-plus-circle text-blue-600"></i> Tambah Plotting MK
                            </button>
                        </div>
                    </div>
                </div>

                <!-- KPI Cards -->
                <?php
                    $total_dosen = count($prodi_lecturers ?? []);
                    $total_kelas = count($course_assignments ?? []);
                    $total_rps_ready = 0;
                    $total_mk_cpl = 0;
                    foreach (($course_assignments ?? []) as $ca_stat) {
                        if (!empty($ca_stat->is_rps_published)) $total_rps_ready++;
                        if ((int)$ca_stat->total_cpl > 0) $total_mk_cpl++;
                    }
                ?>
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
                    <div class="bg-white rounded-2xl p-4 border border-slate-200/80 shadow-sm flex items-center justify-between">
                        <div>
                            <span class="text-xs text-slate-500 font-medium block">Total Dosen Tersedia</span>
                            <span class="text-2xl font-bold text-slate-800"><?= $total_dosen ?></span>
                        </div>
                        <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center font-bold">
                            <i class="fa fa-users"></i>
                        </div>
                    </div>
                    <div class="bg-white rounded-2xl p-4 border border-slate-200/80 shadow-sm flex items-center justify-between">
                        <div>
                            <span class="text-xs text-slate-500 font-medium block">Total Kelas Prodi</span>
                            <span class="text-2xl font-bold text-blue-600"><?= $total_kelas ?></span>
                        </div>
                        <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center font-bold">
                            <i class="fa fa-book"></i>
                        </div>
                    </div>
                    <div class="bg-white rounded-2xl p-4 border border-slate-200/80 shadow-sm flex items-center justify-between">
                        <div>
                            <span class="text-xs text-slate-500 font-medium block">Kelas Punya CPL</span>
                            <span class="text-2xl font-bold text-indigo-600"><?= $total_mk_cpl ?></span>
                        </div>
                        <div class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center font-bold">
                            <i class="fa fa-sitemap"></i>
                        </div>
                    </div>
                    <div class="bg-white rounded-2xl p-4 border border-slate-200/80 shadow-sm flex items-center justify-between">
                        <div>
                            <span class="text-xs text-slate-500 font-medium block">RPS Published (100%)</span>
                            <span class="text-2xl font-bold text-emerald-600"><?= $total_rps_ready ?></span>
                        </div>
                        <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center font-bold">
                            <i class="fa fa-check-circle"></i>
                        </div>
                    </div>
                </div>

                <!-- Main Card -->
                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 mb-6">
                    <!-- Ringkasan Daftar Dosen Tersedia (Interaktif untuk Filter) -->
                    <div class="mb-6">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-3">
                            <div>
                                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-700 m-0 flex items-center gap-1.5">
                                    <i class="fa fa-graduation-cap text-indigo-600"></i>
                                    Daftar Dosen Tersedia (<?= $total_dosen ?> Dosen)
                                </h3>
                                <p class="text-[11px] text-slate-400 mt-0.5 mb-0">Klik kartu dosen untuk langsung menyaring mata kuliah yang diampu.</p>
                            </div>
                            <button type="button" id="btnResetDosenFilter" onclick="selectDosenChip('')" class="hidden text-xs font-semibold text-blue-600 hover:text-blue-700 bg-blue-50 hover:bg-blue-100 px-3 py-1.5 rounded-lg border border-blue-200 cursor-pointer transition self-start sm:self-auto">
                                <i class="fa fa-times mr-1"></i> Tampilkan Semua Dosen
                            </button>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-3">
                            <?php if (empty($prodi_lecturers)): ?>
                            <div class="col-span-full p-5 bg-slate-50 border border-dashed border-slate-200 rounded-xl text-center text-xs text-slate-400">
                                Belum ada akun dosen terdaftar. Klik tombol <strong>"Tambah Dosen Baru"</strong> di atas.
                            </div>
                            <?php else: ?>
                                <?php foreach ($prodi_lecturers as $lec): ?>
                                <?php
                                    $parts = preg_split('/\s+/', trim((string)$lec->nama_lengkap));
                                    $initials = strtoupper(substr($parts[0] ?? 'D', 0, 1) . substr($parts[1] ?? '', 0, 1));
                                    $lec_payload = [
                                        'id'           => (int)$lec->id,
                                        'nim'          => (string)($lec->nim ?? ''),
                                        'nama_lengkap' => (string)($lec->nama_lengkap ?? ''),
                                        'prodi'        => (string)($lec->prodi ?? 'Umum'),
                                        'email'        => (string)($lec->email ?? ''),
                                        'telepon'      => (string)($lec->telepon ?? ''),
                                    ];
                                ?>
                                <div onclick="selectDosenChip('<?= (int)$lec->id ?>')" data-chip-dosen="<?= (int)$lec->id ?>" class="dosen-chip text-left p-3.5 rounded-xl cursor-pointer flex items-center justify-between gap-2 w-full">
                                    <div class="flex items-center gap-2.5 min-w-0 flex-1">
                                        <div class="w-8 h-8 rounded-lg bg-indigo-50 text-indigo-700 font-bold text-[11px] flex items-center justify-center shrink-0 border border-indigo-100">
                                            <?= html_escape($initials) ?>
                                        </div>
                                        <div class="min-w-0 flex-1">
                                            <span class="font-bold text-xs text-slate-800 block truncate" title="<?= html_escape($lec->nama_lengkap) ?>">
                                                <?= html_escape($lec->nama_lengkap) ?>
                                            </span>
                                            <span class="text-[11px] text-slate-500 block truncate" title="Jurusan: <?= html_escape($lec->prodi ?: 'Umum') ?> • <?= html_escape($lec->email) ?>">
                                                <?= html_escape($lec->prodi ?: 'Umum') ?>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="flex items-center gap-1.5 shrink-0">
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold whitespace-nowrap <?= ((int)$lec->total_kelas_diampu > 0) ? 'bg-indigo-100 text-indigo-700' : 'bg-slate-100 text-slate-500' ?>">
                                            <?= (int)$lec->total_kelas_diampu ?> Kelas
                                        </span>
                                        <button type="button" onclick='event.stopPropagation(); openEditDosenModal(<?= htmlspecialchars(json_encode($lec_payload), ENT_QUOTES, "UTF-8") ?>)' class="w-6 h-6 rounded-lg bg-amber-50 hover:bg-amber-100 text-amber-600 flex items-center justify-center border-none cursor-pointer transition" title="Edit Nama &amp; Jurusan Dosen">
                                            <i class="fa fa-pencil text-[10px]"></i>
                                        </button>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Filter & Pencarian Tabel Plotting -->
                    <div class="flex flex-col xl:flex-row xl:items-center justify-between gap-3 mb-4 pt-5 border-t border-slate-200/80">
                        <div>
                            <h3 class="text-sm font-bold text-slate-900 m-0">
                                Daftar Kelas &amp; Dosen Pengampu
                                <span id="plottingCountBadge" class="ml-1.5 px-2.5 py-0.5 rounded-full bg-slate-100 text-slate-600 text-[11px] font-semibold"><?= $total_kelas ?> Kelas</span>
                            </h3>
                            <p class="text-xs text-slate-500 mt-0.5 mb-0">Pilih dosen pengampu pada kolom kanan lalu klik Simpan untuk memperbarui penugasan.</p>
                        </div>
                        <div class="flex flex-wrap items-center gap-2">
                            <select id="plottingSemesterFilter" onchange="filterPlottingTable()" class="obe-select text-xs px-3 rounded-xl cursor-pointer">
                                <option value="">Semua Semester</option>
                                <?php for ($s = 1; $s <= 8; $s++): ?>
                                <option value="<?= $s ?>">Semester <?= $s ?></option>
                                <?php endfor; ?>
                            </select>
                            <select id="plottingDosenFilter" onchange="syncChipAndFilter()" class="obe-select text-xs px-3 rounded-xl cursor-pointer max-w-[230px]">
                                <option value="">Semua Dosen Pengampu</option>
                                <?php foreach (($prodi_lecturers ?? []) as $lec): ?>
                                <option value="<?= (int)$lec->id ?>"><?= html_escape($lec->nama_lengkap) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <div class="relative">
                                <input type="text" id="plottingSearchInput" onkeyup="filterPlottingTable()" placeholder="Cari kode, nama MK, atau kelas..." class="obe-input text-xs pl-3.5 pr-3 rounded-xl w-full sm:w-60">
                            </div>
                        </div>
                    </div>

                    <!-- Tabel Plotting Dosen Pengampu -->
                    <div class="overflow-x-auto rounded-2xl border border-slate-200">
                        <table class="w-full text-left border-collapse text-xs min-w-[960px]" id="plottingTable">
                            <thead>
                                <tr class="bg-slate-100/90 text-slate-700 font-bold uppercase tracking-wider text-[11px] border-b border-slate-200">
                                    <th class="py-3.5 px-3 w-12 text-center">No</th>
                                    <th class="py-3.5 px-4">Mata Kuliah</th>
                                    <th class="py-3.5 px-3 text-center w-24">Kelas</th>
                                    <th class="py-3.5 px-3 text-center w-44">Status CPL &amp; RPS</th>
                                    <th class="py-3.5 px-4 w-[420px]">Dosen Pengampu (Tetapkan / Ubah)</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-200/70 bg-white">
                                <?php if (empty($course_assignments)): ?>
                                <tr>
                                    <td colspan="5" class="py-8 text-center text-slate-400">
                                        <i class="fa fa-folder-open-o text-3xl mb-2 block text-slate-300"></i>
                                        Belum ada kelas penawaran mata kuliah untuk prodi ini. Klik <strong>"Tambah Plotting MK"</strong> untuk menambahkan.
                                    </td>
                                </tr>
                                <?php else: ?>
                                    <?php $pno = 1; foreach ($course_assignments as $ca): ?>
                                    <tr class="hover:bg-slate-50/80 transition plotting-row" data-dosen-id="<?= (int)$ca->dosen_id ?>" data-semester="<?= (int)$ca->semester ?>" data-search="<?= html_escape(strtolower($ca->kode_mk . ' ' . $ca->nama_mk . ' ' . $ca->kelas . ' ' . ($ca->nama_dosen ?? ''))) ?>">
                                        <td class="py-3.5 px-3 text-center text-slate-500 font-medium plotting-row-num"><?= $pno++ ?></td>
                                        <td class="py-3.5 px-4">
                                            <div class="flex items-center gap-2">
                                                <span class="px-2 py-0.5 bg-slate-100 border border-slate-200 rounded-md font-mono font-bold text-[11px] text-slate-700 shrink-0">
                                                    <?= html_escape($ca->kode_mk) ?>
                                                </span>
                                                <span class="font-bold text-slate-900 leading-snug"><?= html_escape($ca->nama_mk) ?></span>
                                            </div>
                                            <span class="text-[11px] text-slate-500 block mt-1">
                                                Semester <?= (int)$ca->semester ?> &bull; <?= (int)$ca->sks ?> SKS &bull; <?= html_escape($ca->tahun_akademik) ?> <?= html_escape($ca->semester_akademik) ?>
                                            </span>
                                        </td>
                                        <td class="py-3.5 px-3 text-center whitespace-nowrap">
                                            <span class="px-2.5 py-1 bg-blue-50 text-blue-700 border border-blue-200 rounded-lg font-mono font-bold text-xs inline-block">
                                                <?= html_escape($ca->kelas) ?>
                                            </span>
                                        </td>
                                        <td class="py-3.5 px-3 text-center whitespace-nowrap">
                                            <div class="inline-flex flex-col items-center gap-1">
                                                <div class="flex items-center gap-1.5">
                                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold <?= ((int)$ca->total_cpl > 0) ? 'bg-indigo-50 text-indigo-700 border border-indigo-200' : 'bg-slate-100 text-slate-500 border border-slate-200' ?>">
                                                        <?= (int)$ca->total_cpl ?> CPL
                                                    </span>
                                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold <?= ((int)$ca->total_cpmk > 0) ? 'bg-blue-50 text-blue-700 border border-blue-200' : 'bg-slate-100 text-slate-500 border border-slate-200' ?>">
                                                        <?= (int)$ca->total_cpmk ?> CPMK
                                                    </span>
                                                </div>
                                                <?php if (!empty($ca->is_rps_published)): ?>
                                                    <span class="text-[10px] font-bold text-emerald-600"><i class="fa fa-check-circle"></i> RPS Published (100%)</span>
                                                <?php elseif ((int)$ca->total_sub_cpmk > 0): ?>
                                                    <span class="text-[10px] font-semibold text-amber-600"><i class="fa fa-clock-o"></i> Draft (<?= number_format($ca->total_bobot_sub_cpmk, 0) ?>%)</span>
                                                <?php else: ?>
                                                    <span class="text-[10px] text-slate-400">RPS Belum Diisi</span>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                        <td class="py-3.5 px-4">
                                            <form action="<?= base_url('kaprodi/cpl/assign_dosen') ?>" method="POST" class="m-0 flex items-center gap-2">
                                                <input type="hidden" name="prodi_id" value="<?= (int)$prodi_id ?>">
                                                <input type="hidden" name="penawaran_id" value="<?= (int)$ca->id ?>">
                                                <select name="dosen_id" required class="obe-select flex-1 min-w-0 text-xs px-3 rounded-xl cursor-pointer">
                                                    <option value="">-- Pilih Dosen Pengampu --</option>
                                                    <?php foreach (($prodi_lecturers ?? []) as $lec): ?>
                                                    <option value="<?= (int)$lec->id ?>" <?= ((int)$ca->dosen_id === (int)$lec->id) ? 'selected' : '' ?>>
                                                        <?= html_escape($lec->nama_lengkap) ?><?= !empty($lec->prodi) ? ' (' . html_escape($lec->prodi) . ')' : '' ?>
                                                    </option>
                                                    <?php endforeach; ?>
                                                </select>
                                                <button type="submit" class="h-9 px-3.5 bg-blue-600 hover:bg-blue-700 text-white rounded-xl font-bold text-xs shadow-sm transition border-none cursor-pointer shrink-0 inline-flex items-center justify-center gap-1.5 whitespace-nowrap" title="Simpan perubahan dosen pengampu">
                                                    <i class="fa fa-save"></i> <span>Simpan</span>
                                                </button>
                                                <?php if (!empty($ca->mk_id)): ?>
                                                <a href="<?= base_url('dosen/rps/detail/' . (int)$ca->mk_id) ?>" class="h-9 px-3 bg-slate-100 hover:bg-slate-200 text-slate-700 border border-slate-200 rounded-xl font-semibold text-xs transition no-underline shrink-0 inline-flex items-center justify-center gap-1 whitespace-nowrap" title="Lihat / Kelola RPS Mata Kuliah">
                                                    <i class="fa fa-book"></i> <span>RPS</span>
                                                </a>
                                                <?php endif; ?>
                                            </form>
                                        </td>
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

<!-- Modal Tambah / Edit Dosen Pengampu -->
<div id="addDosenModal" class="obe-modal-wrapper fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-sm hidden p-4">
    <div class="bg-white rounded-3xl max-w-lg w-full shadow-2xl border border-slate-100 overflow-hidden">
        <div class="bg-gradient-to-r from-emerald-600 to-teal-700 px-6 py-4 text-white flex items-center justify-between">
            <div>
                <h3 id="dosenModalTitle" class="text-base font-bold text-white m-0">Tambah Dosen Pengampu Baru</h3>
                <p id="dosenModalSubtitle" class="text-xs text-emerald-100 mt-0.5 m-0">Lengkapi data dosen dan program studinya untuk ditugaskan mengampu mata kuliah.</p>
            </div>
            <button type="button" onclick="closeAddDosenModal()" class="text-white/80 hover:text-white text-xl bg-transparent border-none cursor-pointer">
                &times;
            </button>
        </div>
        <form action="<?= base_url('kaprodi/cpl/save_dosen') ?>" method="POST" class="p-6 m-0">
            <input type="hidden" name="prodi_id" value="<?= (int)$prodi_id ?>">
            <input type="hidden" name="dosen_id" id="modalDosenId" value="">

            <div class="mb-4">
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Nama Lengkap &amp; Gelar <span class="text-rose-500">*</span></label>
                <input type="text" name="nama_lengkap" id="modalDosenNama" required placeholder="Contoh: Dr. Budi Santoso, S.Kom., M.Kom." class="obe-input w-full text-xs px-3.5">
            </div>

            <div class="mb-4">
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Program Studi / Jurusan <span class="text-rose-500">*</span></label>
                <?php $default_prodi_name = $prodi ? $prodi->nama_prodi : 'Teknik Informatika'; ?>
                <select name="dosen_prodi" id="modalDosenProdi" required class="obe-select w-full text-xs px-3.5 cursor-pointer">
                    <option value="">-- Pilih Program Studi / Jurusan --</option>
                    <?php foreach (($all_prodi ?? []) as $ap): ?>
                    <option value="<?= html_escape($ap->nama_prodi) ?>" <?= ($ap->nama_prodi === $default_prodi_name) ? 'selected' : '' ?>>
                        <?= html_escape($ap->nama_prodi) ?><?= !empty($ap->fakultas) ? ' (' . html_escape($ap->fakultas) . ')' : '' ?>
                    </option>
                    <?php endforeach; ?>
                    <option value="Umum">Umum (Mata Kuliah Umum / Lintas Jurusan)</option>
                </select>
                <span class="text-[11px] text-slate-400 mt-1.5 block leading-relaxed">Pilih jurusan asal dosen, atau pilih <strong>Umum</strong> untuk pengampu mata kuliah umum (Agama, Pancasila, Bahasa).</span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">NIDN / NIP <span class="text-slate-400 font-normal">(Opsional)</span></label>
                    <input type="text" name="nidn" id="modalDosenNidn" placeholder="Contoh: 0712058801" class="obe-input w-full text-xs px-3.5">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">No. Telepon / WhatsApp</label>
                    <input type="text" name="telepon" id="modalDosenTelepon" placeholder="Contoh: 081234567890" class="obe-input w-full text-xs px-3.5">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Email Akun <span class="text-rose-500">*</span></label>
                    <input type="email" name="email" id="modalDosenEmail" required placeholder="budi@staff.campus.ac.id" class="obe-input w-full text-xs px-3.5">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">
                        Kata Sandi <span id="modalDosenPassReq" class="text-rose-500">*</span>
                    </label>
                    <input type="password" name="password" id="modalDosenPassword" required minlength="6" placeholder="Minimal 6 karakter" class="obe-input w-full text-xs px-3.5">
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                <button type="button" onclick="closeAddDosenModal()" class="px-4 py-2.5 text-xs font-semibold text-slate-600 bg-slate-100 hover:bg-slate-200 rounded-xl transition border-none cursor-pointer">
                    Batal
                </button>
                <button type="submit" id="modalDosenSubmitBtn" class="px-5 py-2.5 text-xs font-bold text-white bg-emerald-600 hover:bg-emerald-700 rounded-xl shadow-md transition border-none cursor-pointer">
                    <i class="fa fa-save mr-1"></i> Simpan Dosen
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Tambah Plotting Kelas Mata Kuliah Baru -->
<div id="addPlottingMkModal" class="obe-modal-wrapper fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-sm hidden p-4">
    <div class="bg-white rounded-3xl max-w-lg w-full shadow-2xl border border-slate-100 overflow-hidden">
        <div class="bg-gradient-to-r from-blue-700 to-indigo-700 px-6 py-4 text-white flex items-center justify-between">
            <div>
                <h3 class="text-base font-bold text-white m-0">Tambah Plotting Mata Kuliah &amp; Dosen</h3>
                <p class="text-xs text-blue-100 mt-0.5 m-0">Buka kelas untuk mata kuliah dan tugaskan dosen pengampunya.</p>
            </div>
            <button type="button" onclick="closeAddPlottingMkModal()" class="text-white/80 hover:text-white text-xl bg-transparent border-none cursor-pointer">
                &times;
            </button>
        </div>
        <form action="<?= base_url('kaprodi/cpl/add_plotting_mk') ?>" method="POST" class="p-6 m-0">
            <input type="hidden" name="prodi_id" value="<?= (int)$prodi_id ?>">

            <div class="mb-4">
                <label class="block text-xs font-bold text-slate-700 mb-1">Mata Kuliah <span class="text-rose-500">*</span></label>
                <select name="mata_kuliah_id" required class="w-full text-xs px-3.5 py-2.5 border border-slate-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:outline-none bg-white">
                    <option value="">-- Pilih Mata Kuliah --</option>
                    <?php foreach (($all_mata_kuliah ?? []) as $mk): ?>
                    <option value="<?= (int)$mk->id ?>"><?= html_escape($mk->kode) ?> - <?= html_escape($mk->nama) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="mb-4">
                <label class="block text-xs font-bold text-slate-700 mb-1">Dosen Pengampu <span class="text-rose-500">*</span></label>
                <select name="dosen_id" required class="w-full text-xs px-3.5 py-2.5 border border-slate-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:outline-none bg-white">
                    <option value="">-- Pilih Dosen Pengampu --</option>
                    <?php foreach (($prodi_lecturers ?? []) as $lec): ?>
                    <option value="<?= (int)$lec->id ?>"><?= html_escape($lec->nama_lengkap) ?><?= !empty($lec->prodi) ? ' (' . html_escape($lec->prodi) . ')' : '' ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="grid grid-cols-3 gap-3 mb-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Semester <span class="text-rose-500">*</span></label>
                    <select name="semester" required class="w-full text-xs px-3 py-2 border border-slate-300 rounded-xl bg-white focus:ring-2 focus:ring-blue-500 focus:outline-none">
                        <?php for ($s = 1; $s <= 8; $s++): ?>
                        <option value="<?= $s ?>">Semester <?= $s ?></option>
                        <?php endfor; ?>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">SKS <span class="text-rose-500">*</span></label>
                    <input type="number" name="sks" min="1" max="6" value="3" required class="w-full text-xs px-3 py-2 border border-slate-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Nama Kelas <span class="text-rose-500">*</span></label>
                    <input type="text" name="kelas" required placeholder="TI-1A" value="<?= html_escape(($prodi ? strtoupper($prodi->kode_prodi) : 'TI') . '-1A') ?>" class="w-full text-xs px-3 py-2 border border-slate-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:outline-none font-mono uppercase">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3 mb-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Tahun Akademik</label>
                    <input type="text" name="tahun_akademik" value="<?= html_escape($active_period['tahun_akademik'] ?? '2025/2026') ?>" required class="w-full text-xs px-3 py-2 border border-slate-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Semester Akademik</label>
                    <select name="semester_akademik" class="w-full text-xs px-3 py-2 border border-slate-300 rounded-xl bg-white focus:ring-2 focus:ring-blue-500 focus:outline-none">
                        <option value="Ganjil" <?= (($active_period['semester_akademik'] ?? '') === 'Ganjil') ? 'selected' : '' ?>>Ganjil</option>
                        <option value="Genap" <?= (($active_period['semester_akademik'] ?? '') === 'Genap') ? 'selected' : '' ?>>Genap</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3 mb-6">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Hari</label>
                    <select name="hari" class="w-full text-xs px-3 py-2 border border-slate-300 rounded-xl bg-white focus:ring-2 focus:ring-blue-500 focus:outline-none">
                        <?php foreach (['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'] as $h): ?>
                        <option value="<?= $h ?>"><?= $h ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Ruangan</label>
                    <input type="text" name="ruangan" value="Ruang Kelas Prodi" class="w-full text-xs px-3 py-2 border border-slate-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:outline-none">
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                <button type="button" onclick="closeAddPlottingMkModal()" class="px-4 py-2.5 text-xs font-semibold text-slate-600 bg-slate-100 hover:bg-slate-200 rounded-xl transition border-none cursor-pointer">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2.5 text-xs font-bold text-white bg-blue-600 hover:bg-blue-700 rounded-xl shadow-md transition border-none cursor-pointer">
                    <i class="fa fa-check mr-1"></i> Simpan Plotting
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    const DEFAULT_PRODI_NAME = <?= json_encode($prodi ? $prodi->nama_prodi : 'Teknik Informatika') ?>;

    function openAddDosenModal() {
        document.getElementById('dosenModalTitle').innerText = 'Tambah Dosen Pengampu Baru';
        document.getElementById('dosenModalSubtitle').innerText = 'Tambahkan nama dosen beserta jurusan / program studinya untuk diplot mengampu mata kuliah.';
        document.getElementById('modalDosenId').value = '';
        document.getElementById('modalDosenNama').value = '';
        document.getElementById('modalDosenProdi').value = DEFAULT_PRODI_NAME;
        document.getElementById('modalDosenNidn').value = '';
        document.getElementById('modalDosenTelepon').value = '';
        document.getElementById('modalDosenEmail').value = '';
        const passEl = document.getElementById('modalDosenPassword');
        passEl.value = '';
        passEl.setAttribute('required', 'required');
        passEl.placeholder = 'Minimal 6 karakter';
        document.getElementById('modalDosenPassReq').classList.remove('hidden');
        document.getElementById('modalDosenSubmitBtn').innerHTML = '<i class="fa fa-save mr-1"></i> Simpan Dosen';
        document.getElementById('addDosenModal').classList.remove('hidden');
    }

    function openEditDosenModal(lec) {
        document.getElementById('dosenModalTitle').innerText = 'Edit Data Dosen';
        document.getElementById('dosenModalSubtitle').innerText = 'Perbarui nama lengkap, jurusan / program studi, atau kontak dosen.';
        document.getElementById('modalDosenId').value = lec.id || '';
        document.getElementById('modalDosenNama').value = lec.nama_lengkap || '';
        const prodiSel = document.getElementById('modalDosenProdi');
        prodiSel.value = lec.prodi || DEFAULT_PRODI_NAME;
        if (!prodiSel.value) {
            prodiSel.value = 'Umum';
        }
        document.getElementById('modalDosenNidn').value = lec.nim || '';
        document.getElementById('modalDosenTelepon').value = lec.telepon || '';
        document.getElementById('modalDosenEmail').value = lec.email || '';
        const passEl = document.getElementById('modalDosenPassword');
        passEl.value = '';
        passEl.removeAttribute('required');
        passEl.placeholder = 'Kosongkan jika tidak ganti password';
        document.getElementById('modalDosenPassReq').classList.add('hidden');
        document.getElementById('modalDosenSubmitBtn').innerHTML = '<i class="fa fa-save mr-1"></i> Perbarui Dosen';
        document.getElementById('addDosenModal').classList.remove('hidden');
    }

    function closeAddDosenModal() {
        document.getElementById('addDosenModal').classList.add('hidden');
    }

    function openAddPlottingMkModal() {
        document.getElementById('addPlottingMkModal').classList.remove('hidden');
    }

    function closeAddPlottingMkModal() {
        document.getElementById('addPlottingMkModal').classList.add('hidden');
    }

    function selectDosenChip(dosenId) {
        const selectEl = document.getElementById('plottingDosenFilter');
        if (!selectEl) return;
        // Toggle off jika klik dosen yang sedang aktif
        const nextVal = (selectEl.value === String(dosenId) && dosenId !== '') ? '' : String(dosenId);
        selectEl.value = nextVal;
        syncChipAndFilter();
    }

    function syncChipAndFilter() {
        const dosenId = document.getElementById('plottingDosenFilter')?.value || '';
        document.querySelectorAll('[data-chip-dosen]').forEach(chip => {
            if (dosenId !== '' && chip.getAttribute('data-chip-dosen') === dosenId) {
                chip.classList.add('active-chip');
            } else {
                chip.classList.remove('active-chip');
            }
        });
        const resetBtn = document.getElementById('btnResetDosenFilter');
        if (resetBtn) {
            if (dosenId !== '') resetBtn.classList.remove('hidden');
            else resetBtn.classList.add('hidden');
        }
        filterPlottingTable();
    }

    function filterPlottingTable() {
        const q = (document.getElementById('plottingSearchInput')?.value || '').toLowerCase().trim();
        const dosenId = document.getElementById('plottingDosenFilter')?.value || '';
        const smt = document.getElementById('plottingSemesterFilter')?.value || '';
        let visibleCount = 0;

        document.querySelectorAll('#plottingTable .plotting-row').forEach(row => {
            const text = row.getAttribute('data-search') || '';
            const rowDosen = row.getAttribute('data-dosen-id') || '';
            const rowSmt = row.getAttribute('data-semester') || '';
            const matchText = (q === '' || text.indexOf(q) > -1);
            const matchDosen = (dosenId === '' || rowDosen === dosenId);
            const matchSmt = (smt === '' || rowSmt === smt);
            if (matchText && matchDosen && matchSmt) {
                row.style.display = '';
                visibleCount++;
                const numEl = row.querySelector('.plotting-row-num');
                if (numEl) numEl.innerText = visibleCount;
            } else {
                row.style.display = 'none';
            }
        });

        const badge = document.getElementById('plottingCountBadge');
        if (badge) {
            badge.innerText = visibleCount + ' Kelas';
        }
    }
</script>
