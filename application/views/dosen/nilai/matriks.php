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
    .obe-content-wrapper {
        font-family: 'Open Sans', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
    }
    .khs-search-input {
        border: 1px solid #cbd5e1 !important;
        border-radius: 10px !important;
        height: 36px;
        background-color: #ffffff !important;
        color: #1e293b !important;
    }
    @media print {
        .no-print { display: none !important; }
    }
</style>

<div class="pcoded-content obe-content-wrapper">
    <div class="pcoded-inner-content">
        <div class="main-body">
            <div class="page-wrapper">

                <!-- Alert Messages -->
                <?php if ($this->session->flashdata('success')): ?>
                <div class="mb-4 bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-2xl flex items-center justify-between shadow-sm no-print">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-full bg-emerald-100 flex items-center justify-center text-emerald-600 font-bold">
                            <i class="fa fa-check"></i>
                        </div>
                        <div>
                            <p class="font-bold text-sm m-0">Berhasil!</p>
                            <p class="text-xs m-0"><?= $this->session->flashdata('success') ?></p>
                        </div>
                    </div>
                    <button type="button" class="text-emerald-500 hover:text-emerald-700 bg-transparent border-none cursor-pointer" onclick="this.parentElement.remove()">
                        <i class="fa fa-times"></i>
                    </button>
                </div>
                <?php endif; ?>

                <?php if ($this->session->flashdata('error')): ?>
                <div class="mb-4 bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 rounded-2xl flex items-center justify-between shadow-sm no-print">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-full bg-rose-100 flex items-center justify-center text-rose-600 font-bold">
                            <i class="fa fa-exclamation-triangle"></i>
                        </div>
                        <div>
                            <p class="font-bold text-sm m-0">Perhatian</p>
                            <p class="text-xs m-0"><?= $this->session->flashdata('error') ?></p>
                        </div>
                    </div>
                    <button type="button" class="text-rose-500 hover:text-rose-700 bg-transparent border-none cursor-pointer" onclick="this.parentElement.remove()">
                        <i class="fa fa-times"></i>
                    </button>
                </div>
                <?php endif; ?>

                <!-- Top Navigation Bar -->
                <div class="flex items-center justify-between mb-4 flex-wrap gap-2 no-print">
                    <a href="<?= base_url('dosen/nilai') ?>" class="inline-flex items-center gap-2 text-xs font-bold text-slate-600 hover:text-blue-600 bg-white border border-slate-200 px-3.5 py-2 rounded-xl transition shadow-sm no-underline">
                        <i class="fa fa-arrow-left"></i> Kembali ke Daftar Kelas
                    </a>
                    <div class="flex items-center gap-2 flex-wrap">
                        <?php if (!empty($mata_kuliah)): ?>
                        <a href="<?= base_url('dosen/rps/detail/' . (int)$mata_kuliah->id) ?>" class="inline-flex items-center gap-1.5 text-xs font-bold text-slate-700 hover:text-blue-600 bg-white border border-slate-200 px-3.5 py-2 rounded-xl transition shadow-sm no-underline">
                            <i class="fa fa-book"></i> Desain RPS
                        </a>
                        <?php endif; ?>
                        <?php if (!empty($is_rps_published)): ?>
                        <a href="<?= base_url('dosen/nilai/evaluasi/' . (int)$course->id) ?>" class="inline-flex items-center gap-1.5 text-xs font-bold text-white bg-emerald-600 hover:bg-emerald-700 px-4 py-2 rounded-xl transition shadow-sm no-underline">
                            <i class="fa fa-pencil-square-o"></i> Input / Edit Nilai (Sub-CPMK)
                        </a>
                        <?php else: ?>
                        <button type="button" disabled class="inline-flex items-center gap-1.5 text-xs font-bold text-slate-400 bg-slate-100 border border-slate-200 px-4 py-2 rounded-xl cursor-not-allowed" title="Publikasikan RPS (100%) di menu Desain RPS untuk menginput nilai Sub-CPMK">
                            <i class="fa fa-lock"></i> Input Nilai (RPS Belum Published)
                        </button>
                        <?php endif; ?>
                        <button type="button" onclick="window.print()" class="inline-flex items-center gap-1.5 text-xs font-bold text-blue-700 bg-blue-50 hover:bg-blue-100 border border-blue-200 px-3.5 py-2 rounded-xl transition cursor-pointer">
                            <i class="fa fa-print"></i> Cetak Rekap
                        </button>
                    </div>
                </div>

                <!-- Course Detail Header Banner -->
                <div class="bg-gradient-to-r from-blue-900 via-indigo-900 to-slate-900 rounded-2xl sm:rounded-3xl p-5 sm:p-6 text-white mb-5 shadow-xl relative overflow-hidden">
                    <div class="flex flex-col xl:flex-row xl:items-center justify-between gap-4 relative z-10">
                        <div class="flex-1 min-w-0">
                            <div class="flex flex-wrap items-center gap-2 mb-2">
                                <span class="bg-blue-500/30 text-blue-200 text-xs font-semibold px-3 py-1 rounded-full border border-blue-400/20 whitespace-nowrap">
                                    <i class="fa fa-table mr-1"></i> Rekap Nilai KHS (Read-Only)
                                </span>
                                <?php if (!empty($is_rps_published)): ?>
                                <span class="bg-emerald-500/30 text-emerald-200 text-xs font-semibold px-3 py-1 rounded-full border border-emerald-400/20 whitespace-nowrap">
                                    <i class="fa fa-check-circle mr-1"></i> RPS Published (<?= count($sub_cpmks ?? []) ?> Sub-CPMK)
                                </span>
                                <?php else: ?>
                                <span class="bg-amber-500/30 text-amber-200 text-xs font-semibold px-3 py-1 rounded-full border border-amber-400/20 whitespace-nowrap">
                                    <i class="fa fa-clock-o mr-1"></i> RPS Belum Dipublish
                                </span>
                                <?php endif; ?>
                            </div>
                            <h2 class="text-xl sm:text-2xl font-bold tracking-tight text-white m-0">
                                <?= html_escape($course->nama_mk) ?>
                            </h2>
                            <p class="text-blue-100 text-xs mt-1.5 mb-0 flex items-center gap-3 sm:gap-4 flex-wrap">
                                <span><i class="fa fa-barcode"></i> Kode: <strong class="text-white"><?= html_escape($course->kode_mk) ?></strong></span>
                                <span><i class="fa fa-graduation-cap"></i> SKS: <strong class="text-white"><?= (int)$course->sks ?> SKS</strong></span>
                                <span><i class="fa fa-users"></i> Kelas: <strong class="text-white"><?= html_escape($course->kelas) ?></strong></span>
                                <span><i class="fa fa-calendar"></i> Tahun: <strong class="text-white"><?= html_escape($course->tahun_akademik) ?> (<?= html_escape($course->semester_akademik) ?>)</strong></span>
                                <span><i class="fa fa-user"></i> Dosen: <strong class="text-white"><?= html_escape($course->nama_dosen) ?></strong></span>
                            </p>
                        </div>

                        <div class="bg-white/10 backdrop-blur-md rounded-2xl p-3.5 border border-white/20 min-w-[210px] shrink-0">
                            <span class="text-[11px] text-white/80 block uppercase font-bold tracking-wider mb-1">Status Penilaian Kelas</span>
                            <div class="text-2xl font-black text-white">
                                <?= (int)($summary['total_dinilai'] ?? 0) ?> <span class="text-xs font-normal text-blue-200">/ <?= (int)($summary['total_mahasiswa'] ?? 0) ?> Dinilai</span>
                            </div>
                            <span class="text-[11px] text-emerald-200 block mt-1">
                                Rata-rata Kelas: <strong><?= number_format((float)($summary['rata_rata'] ?? 0), 2) ?></strong>
                            </span>
                        </div>
                    </div>
                </div>

                <!-- KPI Summary Cards -->
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-5">
                    <div class="bg-white rounded-2xl p-4 border border-slate-200/80 shadow-sm flex items-center justify-between">
                        <div>
                            <span class="text-xs text-slate-500 font-medium block">Peserta Kelas</span>
                            <span class="text-2xl font-bold text-slate-800"><?= (int)($summary['total_mahasiswa'] ?? 0) ?></span>
                        </div>
                        <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center font-bold">
                            <i class="fa fa-users"></i>
                        </div>
                    </div>
                    <div class="bg-white rounded-2xl p-4 border border-slate-200/80 shadow-sm flex items-center justify-between">
                        <div>
                            <span class="text-xs text-slate-500 font-medium block">Sudah Masuk KHS</span>
                            <span class="text-2xl font-bold text-indigo-600"><?= (int)($summary['total_dinilai'] ?? 0) ?></span>
                        </div>
                        <div class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center font-bold">
                            <i class="fa fa-file-text-o"></i>
                        </div>
                    </div>
                    <div class="bg-white rounded-2xl p-4 border border-slate-200/80 shadow-sm flex items-center justify-between">
                        <div>
                            <span class="text-xs text-slate-500 font-medium block">Lulus (Indeks &ge; 2.0)</span>
                            <span class="text-2xl font-bold text-emerald-600"><?= (int)($summary['total_lulus'] ?? 0) ?></span>
                        </div>
                        <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center font-bold">
                            <i class="fa fa-check-circle"></i>
                        </div>
                    </div>
                    <div class="bg-white rounded-2xl p-4 border border-slate-200/80 shadow-sm flex items-center justify-between">
                        <div>
                            <span class="text-xs text-slate-500 font-medium block">Mengulang</span>
                            <span class="text-2xl font-bold text-rose-600"><?= (int)($summary['total_mengulang'] ?? 0) ?></span>
                        </div>
                        <div class="w-10 h-10 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center font-bold">
                            <i class="fa fa-exclamation-circle"></i>
                        </div>
                    </div>
                </div>

                <!-- Read-Only KHS Recap Table -->
                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 overflow-hidden">
                    <div class="flex flex-col md:flex-row md:items-center justify-between gap-3 mb-4 pb-4 border-b border-slate-100">
                        <div>
                            <h3 class="text-base font-bold text-slate-900 m-0">Rekapitulasi Nilai KHS Mahasiswa</h3>
                            <p class="text-xs text-slate-500 mt-0.5 mb-0">
                                Halaman ini menampilkan rekap resmi KHS secara <strong>read-only</strong>. Untuk mengisi atau mengubah nilai mahasiswa, gunakan tombol <strong>Input / Edit Nilai (Sub-CPMK)</strong> di atas.
                            </p>
                        </div>
                        <div class="no-print">
                            <input type="text" id="khsSearchInput" onkeyup="filterKhsTable()" placeholder="Cari NIM atau nama mahasiswa..." class="khs-search-input text-xs px-3.5 w-full md:w-64">
                        </div>
                    </div>

                    <?php if (empty($students)): ?>
                    <div class="p-12 text-center text-slate-400 border border-dashed border-slate-200 rounded-2xl bg-slate-50/50">
                        <i class="fa fa-users text-4xl mb-2 block text-slate-300"></i>
                        Belum ada mahasiswa yang mengambil mata kuliah ini dengan KRS berstatus <strong>DISETUJUI</strong>.
                    </div>
                    <?php else: ?>
                    <div class="overflow-x-auto rounded-2xl border border-slate-200">
                        <table class="w-full text-left border-collapse text-xs" id="rekapKhsTable">
                            <thead>
                                <tr class="bg-slate-100 text-slate-800 font-bold border-b border-slate-200">
                                    <th class="py-3 px-3 w-12 text-center">No</th>
                                    <th class="py-3 px-3 w-28">NIM</th>
                                    <th class="py-3 px-4 min-w-[200px]">Nama Mahasiswa</th>
                                    <?php foreach (($sub_cpmks ?? []) as $sub): ?>
                                    <?php
                                        $k_sub = !empty($sub->kode_sub) ? $sub->kode_sub : $sub->kode_sub_cpmk;
                                        $inst = !empty($sub->instrumen_evaluasi) ? $sub->instrumen_evaluasi : ($sub->bentuk_evaluasi ?? 'Tugas');
                                    ?>
                                    <th class="py-3 px-2.5 text-center min-w-[95px] bg-blue-50/60 border-l border-slate-200" title="<?= html_escape($sub->deskripsi ?? '') ?>">
                                        <span class="block font-mono font-bold text-[11px] text-blue-900"><?= html_escape($k_sub) ?></span>
                                        <span class="block text-[10px] font-normal text-slate-500"><?= html_escape($inst) ?> (<?= number_format((float)$sub->bobot_nilai, 0) ?>%)</span>
                                    </th>
                                    <?php endforeach; ?>
                                    <th class="py-3 px-3 text-center w-24 bg-indigo-50 text-indigo-900 border-l border-slate-200">Nilai Akhir</th>
                                    <th class="py-3 px-2.5 text-center w-20 bg-indigo-50 text-indigo-900">Grade</th>
                                    <th class="py-3 px-2.5 text-center w-20 bg-indigo-50 text-indigo-900">Indeks</th>
                                    <th class="py-3 px-2.5 text-center w-20 bg-indigo-50 text-indigo-900">N &times; K</th>
                                    <th class="py-3 px-3 text-center w-28 bg-indigo-50 text-indigo-900">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 bg-white">
                                <?php $no = 1; foreach ($students as $st): ?>
                                <tr class="hover:bg-slate-50/80 transition khs-row">
                                    <td class="py-3 px-3 text-center text-slate-500 font-medium"><?= $no++ ?></td>
                                    <td class="py-3 px-3 font-mono font-bold text-slate-900 khs-nim"><?= html_escape($st->nim) ?></td>
                                    <td class="py-3 px-4 font-semibold text-slate-800 khs-name"><?= html_escape($st->nama_lengkap) ?></td>

                                    <?php foreach (($sub_cpmks ?? []) as $sub): ?>
                                        <?php $sc_val = $st->sub_scores[(int)$sub->id] ?? null; ?>
                                        <td class="py-3 px-2.5 text-center font-mono border-l border-slate-100 <?= ($sc_val !== null) ? 'font-semibold text-slate-800' : 'text-slate-300' ?>">
                                            <?= ($sc_val !== null) ? number_format((float)$sc_val, 1) : '-' ?>
                                        </td>
                                    <?php endforeach; ?>

                                    <td class="py-3 px-3 text-center border-l border-slate-200 font-mono font-bold text-sm <?= $st->has_nilai ? 'text-indigo-700' : 'text-slate-400' ?>">
                                        <?= $st->has_nilai ? number_format((float)$st->rekap_angka, 2) : '-' ?>
                                    </td>
                                    <td class="py-3 px-2.5 text-center">
                                        <?php
                                            $h = $st->rekap_huruf;
                                            $gClass = 'bg-slate-100 text-slate-500 border-slate-200';
                                            if (in_array($h, ['A', 'A-'])) $gClass = 'bg-emerald-100 text-emerald-800 border-emerald-300';
                                            elseif (in_array($h, ['B+', 'B', 'B-'])) $gClass = 'bg-blue-100 text-blue-800 border-blue-300';
                                            elseif (in_array($h, ['C+', 'C'])) $gClass = 'bg-amber-100 text-amber-800 border-amber-300';
                                            elseif ($h === 'D') $gClass = 'bg-orange-100 text-orange-800 border-orange-300';
                                            elseif ($h === 'E') $gClass = 'bg-rose-100 text-rose-800 border-rose-300';
                                        ?>
                                        <span class="inline-block px-2.5 py-0.5 rounded font-bold text-xs border <?= $gClass ?>">
                                            <?= html_escape($h) ?>
                                        </span>
                                    </td>
                                    <td class="py-3 px-2.5 text-center font-mono font-semibold text-slate-700">
                                        <?= $st->has_nilai ? number_format((float)$st->rekap_indeks, 2) : '-' ?>
                                    </td>
                                    <td class="py-3 px-2.5 text-center font-mono font-semibold text-slate-700">
                                        <?= $st->has_nilai ? number_format((float)$st->rekap_nxk, 2) : '-' ?>
                                    </td>
                                    <td class="py-3 px-3 text-center whitespace-nowrap">
                                        <?php if ($st->rekap_status === 'LULUS'): ?>
                                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">LULUS</span>
                                        <?php elseif ($st->rekap_status === 'MENGULANG'): ?>
                                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-rose-50 text-rose-700 border border-rose-200">MENGULANG</span>
                                        <?php else: ?>
                                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-semibold bg-slate-100 text-slate-500 border border-slate-200">BELUM DINILAI</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php endif; ?>
                </div>

            </div>
        </div>
    </div>
</div>

<script>
    function filterKhsTable() {
        const q = (document.getElementById('khsSearchInput')?.value || '').toLowerCase().trim();
        document.querySelectorAll('#rekapKhsTable .khs-row').forEach(row => {
            const nim = (row.querySelector('.khs-nim')?.textContent || '').toLowerCase();
            const name = (row.querySelector('.khs-name')?.textContent || '').toLowerCase();
            row.style.display = (q === '' || nim.indexOf(q) > -1 || name.indexOf(q) > -1) ? '' : 'none';
        });
    }
</script>
