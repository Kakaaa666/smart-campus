<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<script src="https://cdn.tailwindcss.com"></script>
<script>
    tailwind.config = {
        corePlugins: { preflight: false },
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
    .obe-content-wrapper,
    .obe-modal-wrapper {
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
    .progress-bar-glow {
        box-shadow: 0 0 12px rgba(16, 185, 129, 0.4);
    }
    .rps-input,
    .rps-select,
    .rps-textarea {
        border: 1px solid #cbd5e1 !important;
        border-radius: 10px !important;
        background-color: #ffffff !important;
        color: #1e293b !important;
        box-shadow: none !important;
        transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }
    .rps-input:focus,
    .rps-select:focus,
    .rps-textarea:focus {
        border-color: #059669 !important;
        box-shadow: 0 0 0 3px rgba(5, 150, 105, 0.14) !important;
        outline: none !important;
    }
    .pertemuan-tile {
        border: 1px solid #cbd5e1;
        background: #ffffff;
        color: #334155;
        border-radius: 10px;
        padding: 6px 4px;
        cursor: pointer;
        user-select: none;
        transition: all 0.15s ease;
        position: relative;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        min-height: 44px;
    }
    .pertemuan-tile:hover {
        border-color: #10b981;
        background: #ecfdf5;
    }
    .pertemuan-tile.is-selected {
        border-color: #059669;
        background: #059669;
        color: #ffffff;
        box-shadow: 0 2px 8px rgba(5, 150, 105, 0.28);
    }
    .pertemuan-tile.is-selected .pertemuan-sub-tag {
        color: #d1fae5 !important;
    }
    .pertemuan-tile.is-used-other:not(.is-selected) {
        background: #f8fafc;
        border-style: dashed;
        border-color: #cbd5e1;
        color: #64748b;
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
                            <p class="font-bold text-sm">Validasi Publikasi Gagal</p>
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
                    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 relative z-10">
                        <div>
                            <div class="flex items-center gap-2 mb-2">
                                <a href="<?= base_url('dosen/rps') ?>" class="text-blue-200 hover:text-white text-xs font-semibold flex items-center gap-1 no-underline">
                                    <i class="fa fa-arrow-left"></i> Kembali ke Daftar MK RPS
                                </a>
                                <span class="text-white/40">•</span>
                                <span class="bg-blue-500/30 text-blue-200 text-xs font-semibold px-3 py-0.5 rounded-full border border-blue-400/20">
                                    Fase 2: Desain RPS
                                </span>
                                <span class="obe-badge <?= ($status_publikasi === 'PUBLISHED') ? 'bg-emerald-500 text-white' : 'bg-amber-400 text-amber-950' ?>">
                                    <?= $status_publikasi === 'PUBLISHED' ? 'PUBLISHED' : 'DRAFT' ?>
                                </span>
                            </div>
                            <h2 class="text-2xl font-bold tracking-tight text-white m-0">
                                <?= html_escape($mk->kode) ?> - <?= html_escape($mk->nama) ?>
                            </h2>
                            <p class="text-blue-100 text-sm mt-1 max-w-2xl mb-0">
                                Susun rincian CPMK dan instrumen Sub-CPMK (pertemuan 1–16). Total bobot penilaian wajib tepat 100% untuk publikasi.
                            </p>
                            <?php
                                $banner_irms = [];
                                if (!empty($cpls)) {
                                    foreach ($cpls as $bc) {
                                        $b_lvl = !empty($bc->level_irm) ? strtoupper(trim($bc->level_irm)) : '';
                                        if (in_array($b_lvl, ['I', 'R', 'M'], true)) {
                                            $banner_irms[] = [
                                                'kode_cpl' => $bc->kode_cpl,
                                                'level'    => $b_lvl,
                                                'bobot'    => (float)($bc->bobot_cpl ?? 0)
                                            ];
                                        }
                                    }
                                }
                            ?>
                            <div class="flex flex-wrap items-center gap-2 mt-3">
                                <span class="text-[11px] font-bold uppercase tracking-wider text-blue-200/90 flex items-center gap-1">
                                    <i class="fa fa-sitemap"></i> Nilai IRM:
                                </span>
                                <?php if (!empty($banner_irms)): ?>
                                    <?php foreach ($banner_irms as $bi): ?>
                                        <?php
                                            if ($bi['level'] === 'I') {
                                                $bi_cls = 'bg-sky-400/25 text-sky-100 border-sky-300/40';
                                                $bi_lbl = 'I - Introduced';
                                            } elseif ($bi['level'] === 'R') {
                                                $bi_cls = 'bg-amber-400/25 text-amber-100 border-amber-300/40';
                                                $bi_lbl = 'R - Reinforced';
                                            } else {
                                                $bi_cls = 'bg-emerald-400/25 text-emerald-100 border-emerald-300/40';
                                                $bi_lbl = 'M - Mastered';
                                            }
                                        ?>
                                        <span class="inline-flex items-center gap-1.5 text-[11px] font-bold px-2.5 py-1 rounded-full border backdrop-blur-xs <?= $bi_cls ?>">
                                            <span class="font-mono text-white"><?= html_escape($bi['kode_cpl']) ?></span>
                                            <span class="opacity-60">&bull;</span>
                                            <span class="font-mono"><?= $bi_lbl ?></span>
                                            <?php if ($bi['bobot'] > 0): ?>
                                                <span class="opacity-75 font-mono">(<?= number_format($bi['bobot'], 1) ?>%)</span>
                                            <?php endif; ?>
                                        </span>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <span class="inline-flex items-center gap-1 text-[11px] font-medium px-2.5 py-1 rounded-full bg-white/10 text-blue-100/80 border border-white/15">
                                        Belum ditentukan di Matriks CPL–MK
                                    </span>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="flex flex-wrap items-center gap-3 shrink-0">
                            <!-- Tombol Publikasikan RPS (Wajib 100%) -->
                            <form action="<?= base_url('dosen/rps/publish/' . $mk->id) ?>" method="POST" class="m-0" onsubmit="return confirmPublish(<?= $is_valid_100 ? 'true' : 'false' ?>, <?= (float)$total_bobot_nilai ?>)">
                                <button type="submit" id="btnPublishRps" <?= !$is_valid_100 ? 'disabled' : '' ?> class="px-5 py-2.5 rounded-xl text-xs font-bold shadow-md transition flex items-center gap-2 border-none <?= $is_valid_100 ? 'bg-emerald-500 hover:bg-emerald-600 text-white cursor-pointer hover:shadow-lg' : 'bg-slate-500/60 text-slate-300 cursor-not-allowed opacity-60' ?>" title="<?= !$is_valid_100 ? 'Total bobot saat ini ' . number_format($total_bobot_nilai, 1) . '%. Harus tepat 100% untuk publikasi.' : 'Publikasikan RPS ke Mahasiswa dan Sistem Akademik' ?>">
                                    <i class="fa fa-paper-plane"></i> Publikasikan RPS
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Live Bobot Indicator & Progress Bar -->
                <?php
                    $pct = min(100.0, max(0.0, (float)$total_bobot_nilai));
                    $diff = round(100.00 - (float)$total_bobot_nilai, 2);

                    if ($is_valid_100) {
                        $barColor = 'bg-emerald-500 progress-bar-glow';
                        $containerBg = 'bg-emerald-50/80 border-emerald-200 text-emerald-950';
                        $statusBadgeColor = 'bg-emerald-100 text-emerald-800 border-emerald-200';
                        $statusText = 'Bobot Tepat 100.00% (Valid & Siap Dipublikasikan)';
                    } elseif ($total_bobot_nilai < 100.00) {
                        $barColor = $total_bobot_nilai > 70 ? 'bg-amber-500' : 'bg-rose-500';
                        $containerBg = 'bg-amber-50/80 border-amber-200 text-amber-950';
                        $statusBadgeColor = 'bg-amber-100 text-amber-800 border-amber-200';
                        $statusText = 'Total bobot saat ini ' . number_format($total_bobot_nilai, 1) . '%. Kurang ' . number_format(abs($diff), 1) . '% lagi untuk publikasi.';
                    } else {
                        $barColor = 'bg-rose-600';
                        $containerBg = 'bg-rose-50/80 border-rose-200 text-rose-950';
                        $statusBadgeColor = 'bg-rose-100 text-rose-800 border-rose-200';
                        $statusText = 'Total bobot saat ini ' . number_format($total_bobot_nilai, 1) . '%. Kelebihan ' . number_format(abs($diff), 1) . '%. Harus tepat 100.00%.';
                    }
                ?>
                <div class="rounded-3xl p-5 mb-6 border shadow-sm transition <?= $containerBg ?>">
                    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-3">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-2xl flex items-center justify-center font-bold text-lg <?= $is_valid_100 ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' ?>">
                                <i class="fa <?= $is_valid_100 ? 'fa-check' : 'fa-info-circle' ?>"></i>
                            </div>
                            <div>
                                <span class="text-xs font-semibold block text-slate-600">Status Validasi Akumulasi Bobot Sub-CPMK:</span>
                                <span class="text-sm font-bold block mt-0.5">
                                    <?= $statusText ?>
                                </span>
                            </div>
                        </div>
                        <div class="flex items-center gap-3 self-end md:self-center">
                            <div class="text-right">
                                <span class="text-[11px] font-semibold text-slate-500 block">Akumulasi Seluruh Sub-CPMK:</span>
                                <span class="text-2xl font-mono font-bold <?= $is_valid_100 ? 'text-emerald-700' : 'text-slate-800' ?>">
                                    <?= number_format($total_bobot_nilai, 1) ?>% <span class="text-xs text-slate-400 font-normal">/ 100.0%</span>
                                </span>
                            </div>
                            <span class="obe-badge border <?= $statusBadgeColor ?>">
                                <?= $is_valid_100 ? '100% Sempurna' : ($total_bobot_nilai < 100 ? 'Kurang ' . number_format($diff, 1) . '%' : 'Kelebihan ' . number_format(abs($diff), 1) . '%') ?>
                            </span>
                        </div>
                    </div>

                    <!-- Visual Progress Bar -->
                    <div class="w-full bg-slate-200/90 rounded-full h-3 overflow-hidden shadow-inner">
                        <div class="h-full rounded-full transition-all duration-500 <?= $barColor ?>" style="width: <?= min(100.0, $pct) ?>%;"></div>
                    </div>
                    <?php if (!$is_valid_100): ?>
                    <p class="text-[11px] text-slate-500 mt-2 mb-0 italic">
                        <i class="fa fa-lock mr-1 text-slate-400"></i> Tombol <strong>"Publikasikan RPS"</strong> dinonaktifkan otomatis sampai total bobot seluruh Sub-CPMK tepat berjumlah 100.00%.
                    </p>
                    <?php endif; ?>
                </div>

                <!-- Bagian 1: CPL yang Terhubung ke MK (Otomatis ditarik dari cpl_mk Fase 1) -->
                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 mb-6">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-4">
                        <div>
                            <h3 class="text-sm font-bold text-slate-800 m-0">1. CPL yang Terhubung ke Mata Kuliah Ini</h3>
                            <p class="text-xs text-slate-500 mt-0.5">Otomatis ditarik dari tabel <code class="text-indigo-600 bg-indigo-50 px-1 py-0.5 rounded">cpl_mk</code> yang dirancang Kaprodi pada Fase 1.</p>
                        </div>
                        <span class="text-xs font-bold text-indigo-700 bg-indigo-50 px-3 py-1 rounded-full border border-indigo-200 self-start sm:self-auto">
                            <?= count($cpls) ?> CPL Ditugaskan
                        </span>
                    </div>

                    <?php if (empty($cpls)): ?>
                    <div class="p-4 bg-amber-50 border border-amber-200 rounded-xl text-amber-800 text-xs flex items-start gap-2.5">
                        <i class="fa fa-exclamation-circle text-base text-amber-600 mt-0.5"></i>
                        <div>
                            <strong>Belum Ada CPL Terpetakan:</strong> Mata kuliah ini belum memiliki pemetaan CPL di tabel matriks CPL–MK.
                            Silakan pastikan Kaprodi telah mengaitkan CPL untuk mata kuliah ini di menu Matriks CPL–MK (Fase 1).
                        </div>
                    </div>
                    <?php else: ?>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3">
                        <?php foreach ($cpls as $c): ?>
                        <div class="p-3.5 rounded-xl border border-slate-200 bg-slate-50/70 hover:bg-white hover:border-indigo-300 transition shadow-xs flex flex-col justify-between">
                            <div>
                                <div class="flex items-center justify-between gap-2 mb-1.5 flex-wrap">
                                    <div class="flex items-center gap-1.5">
                                        <span class="px-2.5 py-0.5 bg-indigo-100 text-indigo-800 rounded font-mono font-bold text-xs">
                                            <?= html_escape($c->kode_cpl) ?>
                                        </span>
                                        <?php
                                            $irm_lvl = !empty($c->level_irm) ? strtoupper(trim($c->level_irm)) : '';
                                            $irm_labels = ['I' => 'Introduced', 'R' => 'Reinforced', 'M' => 'Mastered'];
                                            $irm_styles = [
                                                'I' => 'bg-sky-100 text-sky-800 border-sky-200',
                                                'R' => 'bg-amber-100 text-amber-800 border-amber-200',
                                                'M' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
                                            ];
                                        ?>
                                        <?php if ($irm_lvl !== '' && isset($irm_labels[$irm_lvl])): ?>
                                        <span class="px-2 py-0.5 rounded font-mono font-bold text-[10px] border <?= $irm_styles[$irm_lvl] ?>" title="Tingkat Penguasaan IRM yang ditetapkan Kaprodi">
                                            <?= $irm_lvl ?> - <?= $irm_labels[$irm_lvl] ?>
                                        </span>
                                        <?php endif; ?>
                                    </div>
                                    <?php if ((float)$c->bobot_cpl > 0): ?>
                                    <span class="text-[11px] font-bold text-indigo-600 font-mono bg-white px-2 py-0.5 rounded-full border border-slate-200">
                                        Bobot MK: <?= number_format($c->bobot_cpl, 1) ?>%
                                    </span>
                                    <?php else: ?>
                                    <span class="text-[10px] font-semibold text-amber-700 bg-amber-50 px-2 py-0.5 rounded-full border border-amber-200" title="Bobot kontribusi CPL belum diatur di Matriks CPL-MK">
                                        Bobot Matriks: 0%
                                    </span>
                                    <?php endif; ?>
                                </div>
                                <span class="text-[11px] font-semibold text-slate-500 block mb-1"><?= html_escape($c->kategori) ?></span>
                                <p class="text-xs text-slate-700 leading-relaxed m-0"><?= html_escape($c->deskripsi) ?></p>
                            </div>
                            <div class="mt-2.5 pt-2 border-t border-slate-200/60 text-[10px] text-slate-400 font-mono">
                                ID CPL-MK: #<?= (int)$c->cpl_mk_id ?>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>
                </div>

                <!-- Bagian 2: Desain CPMK & Sub-CPMK (CRUD) -->
                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 mb-6">
                    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
                        <div>
                            <h3 class="text-sm font-bold text-slate-800 m-0">2. Capaian Pembelajaran Mata Kuliah (CPMK) & Rincian Sub-CPMK</h3>
                            <p class="text-xs text-slate-500 mt-0.5">Setiap CPMK wajib memilih salah satu CPL terhubung, kemudian diuraikan ke dalam Sub-CPMK dengan instrumen asesmen.</p>
                        </div>
                        <button type="button" onclick="openAddCpmkModal()" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-xs font-semibold shadow-sm flex items-center gap-1.5 transition border-none cursor-pointer self-start md:self-auto">
                            <i class="fa fa-plus"></i> Tambah CPMK Baru
                        </button>
                    </div>

                    <?php if (empty($cpmks)): ?>
                    <div class="py-12 text-center text-slate-400 bg-slate-50 rounded-2xl border border-dashed border-slate-200">
                        <i class="fa fa-folder-open-o text-4xl mb-2 block text-slate-300"></i>
                        Belum ada CPMK yang dibuat untuk mata kuliah ini.<br>
                        <button type="button" onclick="openAddCpmkModal()" class="mt-3 px-4 py-2 bg-indigo-600 text-white rounded-xl text-xs font-bold border-none cursor-pointer">
                            + Tambah CPMK Pertama
                        </button>
                    </div>
                    <?php else: ?>
                        <div class="space-y-6">
                            <?php foreach ($cpmks as $cpmk): ?>
                            <div class="rounded-2xl border border-slate-200 bg-white overflow-hidden shadow-sm">
                                <!-- CPMK Header Card -->
                                <div class="bg-slate-50/90 px-5 py-3.5 border-b border-slate-200 flex flex-col md:flex-row md:items-center justify-between gap-3">
                                    <div class="flex items-start gap-3">
                                        <span class="px-3 py-1 bg-indigo-100 text-indigo-700 rounded-lg font-mono font-bold text-xs shrink-0">
                                            <?= html_escape($cpmk->kode_cpmk) ?>
                                        </span>
                                        <div>
                                            <div class="flex items-center gap-2 mb-1">
                                                <span class="text-xs font-bold text-slate-800">
                                                    Mendukung CPL: <span class="font-mono text-blue-700"><?= html_escape($cpmk->kode_cpl ?: 'CPL Ditugaskan') ?></span>
                                                    <?php
                                                        $c_irm = !empty($cpmk->level_irm) ? strtoupper(trim($cpmk->level_irm)) : '';
                                                        $c_irm_map = [
                                                            'I' => ['Introduced', 'bg-sky-100 text-sky-800 border-sky-200'],
                                                            'R' => ['Reinforced', 'bg-amber-100 text-amber-800 border-amber-200'],
                                                            'M' => ['Mastered', 'bg-emerald-100 text-emerald-800 border-emerald-200'],
                                                        ];
                                                    ?>
                                                    <?php if ($c_irm !== '' && isset($c_irm_map[$c_irm])): ?>
                                                    <span class="ml-1 px-1.5 py-0.5 rounded font-mono text-[10px] border <?= $c_irm_map[$c_irm][1] ?>"><?= $c_irm ?> - <?= $c_irm_map[$c_irm][0] ?></span>
                                                    <?php endif; ?>
                                                    <?php if (!empty($cpmk->kategori)): ?>
                                                    <span class="text-slate-400 font-normal">(<?= html_escape($cpmk->kategori) ?>)</span>
                                                    <?php endif; ?>
                                                </span>
                                            </div>
                                            <p class="text-xs text-slate-700 m-0 leading-relaxed"><?= html_escape($cpmk->deskripsi) ?></p>
                                        </div>
                                    </div>
                                    <div class="flex items-center gap-2 shrink-0 self-end md:self-center">
                                        <button type="button" onclick="openAddSubModal(<?= $cpmk->id ?>, '<?= html_escape(addslashes($cpmk->kode_cpmk)) ?>')" class="px-3 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg text-xs font-semibold transition flex items-center gap-1 border-none cursor-pointer">
                                            <i class="fa fa-plus"></i> Sub-CPMK
                                        </button>
                                        <button type="button" onclick="editCpmk(<?= html_escape(json_encode($cpmk)) ?>)" class="w-8 h-8 rounded-lg bg-slate-100 text-slate-600 hover:bg-slate-200 flex items-center justify-center transition border-none cursor-pointer" title="Edit CPMK">
                                            <i class="fa fa-pencil"></i>
                                        </button>
                                        <a href="<?= base_url('dosen/rps/delete_cpmk/' . $cpmk->id . '/' . $mk->id) ?>" data-sc-confirm="Hapus CPMK <?= html_escape($cpmk->kode_cpmk) ?> beserta seluruh Sub-CPMK turunannya?" data-confirm-title="Hapus CPMK" data-confirm-accept="Ya, Hapus" data-confirm-type="danger" class="w-8 h-8 rounded-lg bg-rose-50 text-rose-600 hover:bg-rose-100 flex items-center justify-center transition" title="Hapus CPMK">
                                            <i class="fa fa-trash"></i>
                                        </a>
                                    </div>
                                </div>

                                <!-- Sub-CPMK Table inside CPMK -->
                                <div class="p-4 overflow-x-auto">
                                    <?php $subs = $sub_cpmks[$cpmk->id] ?? []; ?>
                                    <?php if (empty($subs)): ?>
                                    <div class="p-4 text-center text-slate-400 text-xs italic bg-slate-50/50 rounded-xl">
                                        Belum ada Sub-CPMK untuk <?= html_escape($cpmk->kode_cpmk) ?>. Klik "+ Sub-CPMK" di atas untuk menambahkan instrumen evaluasi.
                                    </div>
                                    <?php else: ?>
                                    <table class="w-full text-left border-collapse text-xs">
                                        <thead>
                                            <tr class="bg-slate-100/70 text-slate-700 font-bold border-b border-slate-200 text-[11px] uppercase tracking-wider">
                                                <th class="py-2.5 px-3 w-32">Kode Sub-CPMK</th>
                                                <th class="py-2.5 px-3">Deskripsi Kemampuan Akhir Tiap Tahap</th>
                                                <th class="py-2.5 px-3 w-36 text-center">Pertemuan Ke</th>
                                                <th class="py-2.5 px-3 w-32 text-center">Instrumen Evaluasi</th>
                                                <th class="py-2.5 px-3 w-28 text-center">Bobot Nilai</th>
                                                <th class="py-2.5 px-2 w-20 text-center">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-slate-100">
                                            <?php foreach ($subs as $sub): ?>
                                            <tr class="hover:bg-slate-50/60 transition">
                                                <td class="py-2.5 px-3 font-mono font-bold text-indigo-700">
                                                    <?= html_escape($sub->kode_sub) ?>
                                                </td>
                                                <td class="py-2.5 px-3 text-slate-700 leading-relaxed">
                                                    <?= html_escape($sub->deskripsi) ?>
                                                </td>
                                                <td class="py-2.5 px-3 text-center">
                                                    <?php $p_nums = !empty($sub->pertemuan_list) ? $sub->pertemuan_list : []; ?>
                                                    <?php if (!empty($p_nums)): ?>
                                                        <div class="flex flex-wrap items-center justify-center gap-1">
                                                            <?php foreach ($p_nums as $pn): ?>
                                                                <?php
                                                                    $pBadgeClass = 'bg-indigo-50 text-indigo-700 border-indigo-200';
                                                                    $pTxt = 'P' . (int)$pn;
                                                                    if ((int)$pn === 8) {
                                                                        $pBadgeClass = 'bg-purple-100 text-purple-800 border-purple-200';
                                                                        $pTxt = 'P8 UTS';
                                                                    } elseif ((int)$pn === 16) {
                                                                        $pBadgeClass = 'bg-purple-100 text-purple-800 border-purple-200';
                                                                        $pTxt = 'P16 UAS';
                                                                    }
                                                                ?>
                                                                <span class="px-2 py-0.5 rounded-md font-mono font-bold text-[10px] border <?= $pBadgeClass ?>" title="Pertemuan <?= (int)$pn ?>">
                                                                    <?= $pTxt ?>
                                                                </span>
                                                            <?php endforeach; ?>
                                                        </div>
                                                    <?php else: ?>
                                                        <span class="px-2.5 py-0.5 bg-slate-100 text-slate-700 rounded-full font-semibold text-[11px]">
                                                            <?= html_escape($sub->pertemuan_ke) ?>
                                                        </span>
                                                    <?php endif; ?>
                                                </td>
                                                <td class="py-2.5 px-3 text-center">
                                                    <?php
                                                        $badgeEv = 'bg-blue-100 text-blue-700';
                                                        if ($sub->instrumen_evaluasi === 'UTS' || $sub->instrumen_evaluasi === 'UAS') $badgeEv = 'bg-purple-100 text-purple-700 font-bold';
                                                        elseif ($sub->instrumen_evaluasi === 'Proyek') $badgeEv = 'bg-amber-100 text-amber-700 font-bold';
                                                        elseif ($sub->instrumen_evaluasi === 'Kuis') $badgeEv = 'bg-emerald-100 text-emerald-700';
                                                    ?>
                                                    <span class="px-2.5 py-0.5 rounded-full font-semibold text-[11px] <?= $badgeEv ?>">
                                                        <?= html_escape($sub->instrumen_evaluasi) ?>
                                                    </span>
                                                </td>
                                                <td class="py-2.5 px-3 text-center font-mono font-bold text-slate-900">
                                                    <?= number_format($sub->bobot_nilai, 1) ?>%
                                                </td>
                                                <td class="py-2.5 px-2 text-center">
                                                    <div class="flex items-center justify-center gap-1.5">
                                                        <button type="button" onclick="editSub(<?= html_escape(json_encode($sub)) ?>, '<?= html_escape(addslashes($cpmk->kode_cpmk)) ?>')" class="text-slate-500 hover:text-blue-600 bg-transparent border-none cursor-pointer" title="Edit Sub-CPMK">
                                                            <i class="fa fa-pencil"></i>
                                                        </button>
                                                        <a href="<?= base_url('dosen/rps/delete_sub_cpmk/' . $sub->id . '/' . $mk->id) ?>" data-sc-confirm="Hapus Sub-CPMK <?= html_escape($sub->kode_sub) ?>?" data-confirm-title="Hapus Sub-CPMK" data-confirm-accept="Ya, Hapus" data-confirm-type="danger" class="text-rose-500 hover:text-rose-700 ml-1" title="Hapus">
                                                            <i class="fa fa-trash"></i>
                                                        </a>
                                                    </div>
                                                </td>
                                            </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Bagian 3: Dedicated Tabel Pemetaan 16 Pertemuan Pembelajaran (Digabung per Kelompok Sub-CPMK) -->
                <?php
                    $sub_palettes = [
                        ['accent' => '#4f46e5', 'row_bg' => 'rgba(238, 242, 255, 0.32)', 'badge' => 'bg-indigo-100 text-indigo-800 border-indigo-200', 'weight' => 'bg-indigo-50 text-indigo-800 border-indigo-200'],
                        ['accent' => '#059669', 'row_bg' => 'rgba(236, 253, 245, 0.38)', 'badge' => 'bg-emerald-100 text-emerald-800 border-emerald-200', 'weight' => 'bg-emerald-50 text-emerald-800 border-emerald-200'],
                        ['accent' => '#0284c7', 'row_bg' => 'rgba(240, 249, 255, 0.42)', 'badge' => 'bg-sky-100 text-sky-800 border-sky-200', 'weight' => 'bg-sky-50 text-sky-800 border-sky-200'],
                        ['accent' => '#d97706', 'row_bg' => 'rgba(255, 251, 235, 0.45)', 'badge' => 'bg-amber-100 text-amber-800 border-amber-200', 'weight' => 'bg-amber-50 text-amber-800 border-amber-200'],
                        ['accent' => '#7c3aed', 'row_bg' => 'rgba(245, 243, 255, 0.38)', 'badge' => 'bg-violet-100 text-violet-800 border-violet-200', 'weight' => 'bg-violet-50 text-violet-800 border-violet-200'],
                        ['accent' => '#0d9488', 'row_bg' => 'rgba(240, 253, 250, 0.42)', 'badge' => 'bg-teal-100 text-teal-800 border-teal-200', 'weight' => 'bg-teal-50 text-teal-800 border-teal-200'],
                        ['accent' => '#e11d48', 'row_bg' => 'rgba(255, 241, 242, 0.38)', 'badge' => 'bg-rose-100 text-rose-800 border-rose-200', 'weight' => 'bg-rose-50 text-rose-800 border-rose-200'],
                    ];

                    // Susun tanda tangan Sub-CPMK per pertemuan agar pertemuan berurutan yang 1 Sub-CPMK digabung rapi (rowspan)
                    $p_sigs = [];
                    $sig_palette_idx = [];
                    $next_palette = 0;
                    for ($p = 1; $p <= 16; $p++) {
                        $r = $matriks_16[$p] ?? null;
                        $items = !empty($r['items']) ? $r['items'] : [];
                        if (empty($items)) {
                            $p_sigs[$p] = 'EMPTY_' . $p;
                        } else {
                            $ids = [];
                            foreach ($items as $it) {
                                $ids[] = (int)$it->id;
                            }
                            sort($ids);
                            $sig = 'SUB_' . implode('_', $ids);
                            $p_sigs[$p] = $sig;
                            if (!isset($sig_palette_idx[$sig])) {
                                $sig_palette_idx[$sig] = $next_palette % count($sub_palettes);
                                $next_palette++;
                            }
                        }
                    }

                    // Hitung rowspan untuk blok pertemuan berurutan yang memiliki Sub-CPMK sama
                    $rowspan_map = [];
                    $skip_merged = [];
                    for ($p = 1; $p <= 16; $p++) {
                        if (!empty($skip_merged[$p])) continue;
                        $span = 1;
                        if (strpos($p_sigs[$p], 'SUB_') === 0) {
                            while (($p + $span) <= 16 && $p_sigs[$p + $span] === $p_sigs[$p]) {
                                $skip_merged[$p + $span] = true;
                                $span++;
                            }
                        }
                        $rowspan_map[$p] = $span;
                    }

                    $shown_sub_weight_ids = [];
                    $total_unique_subs_16 = count($sig_palette_idx);
                ?>
                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 mb-6">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4">
                        <div>
                            <div class="flex items-center gap-2">
                                <h3 class="text-sm font-bold text-slate-800 m-0">3. Matriks Pemetaan Rencana 16 Pertemuan Pembelajaran</h3>
                                <span class="bg-blue-100 text-blue-800 text-[10px] font-bold px-2.5 py-0.5 rounded-full">Syllabus RPS</span>
                            </div>
                            <p class="text-xs text-slate-500 mt-0.5 mb-0">
                                Pertemuan yang berada dalam <strong>1 Sub-CPMK yang sama</strong> dikelompokkan dengan warna pembeda dan <strong>1 bobot nilai gabungan</strong> agar tidak terlihat berulang.
                            </p>
                        </div>
                        <span class="text-xs font-mono font-bold text-slate-600 bg-slate-100 px-3 py-1 rounded-xl shrink-0">
                            <?= $total_unique_subs_16 ?> Kelompok Sub-CPMK &bull; 16 Pertemuan
                        </span>
                    </div>

                    <div class="overflow-x-auto rounded-2xl border border-slate-200">
                        <table class="w-full text-left border-collapse text-xs">
                            <thead>
                                <tr class="bg-slate-100/90 text-slate-700 font-bold uppercase tracking-wider text-[11px] border-b border-slate-200">
                                    <th class="py-3 px-3 w-36 text-center">Pertemuan</th>
                                    <th class="py-3 px-3 w-40">CPMK / Sub-CPMK</th>
                                    <th class="py-3 px-4">Deskripsi Kemampuan Akhir / Indikator</th>
                                    <th class="py-3 px-3 w-32 text-center">Instrumen</th>
                                    <th class="py-3 px-3 w-32 text-center">Bobot Sub-CPMK</th>
                                    <th class="py-3 px-3 w-28 text-center">Status</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white">
                                <?php for ($p = 1; $p <= 16; $p++): ?>
                                    <?php
                                        $row = $matriks_16[$p] ?? null;
                                        $items = !empty($row['items']) ? $row['items'] : [];
                                        $has_items = !empty($items);
                                        $is_uts = ($p === 8);
                                        $is_uas = ($p === 16);
                                        $sig = $p_sigs[$p];
                                        $is_group_start = empty($skip_merged[$p]);
                                        $span = $rowspan_map[$p] ?? 1;
                                        $palette = ($has_items && isset($sig_palette_idx[$sig])) ? $sub_palettes[$sig_palette_idx[$sig]] : null;

                                        // Cek apakah akhir blok grup (untuk garis pemisah antar Sub-CPMK lebih tegas)
                                        $is_group_end = ($p === 16) || ($p_sigs[$p + 1] !== $sig);
                                        $tr_border = $is_group_end ? 'border-bottom: 1.5px solid #cbd5e1;' : 'border-bottom: 1px dashed #e2e8f0;';
                                        $tr_bg_style = $palette ? ('background-color: ' . $palette['row_bg'] . ';') : (($is_uts || $is_uas) ? 'background-color: rgba(250, 245, 255, 0.55);' : '');
                                    ?>
                                    <tr style="<?= $tr_border ?> <?= $tr_bg_style ?>">
                                        <!-- Pertemuan Ke -->
                                        <td class="py-2.5 px-3 text-center whitespace-nowrap" style="<?= $palette ? ('border-left: 4px solid ' . $palette['accent'] . ';') : 'border-left: 4px solid transparent;' ?>">
                                            <?php if ($is_uts): ?>
                                                <span class="inline-block px-2.5 py-1 bg-purple-100 text-purple-800 font-bold rounded-lg font-mono text-xs border border-purple-200">
                                                    Ke-8 (UTS)
                                                </span>
                                            <?php elseif ($is_uas): ?>
                                                <span class="inline-block px-2.5 py-1 bg-purple-100 text-purple-800 font-bold rounded-lg font-mono text-xs border border-purple-200">
                                                    Ke-16 (UAS)
                                                </span>
                                            <?php else: ?>
                                                <span class="font-mono font-bold text-slate-700 text-xs">
                                                    Pertemuan <?= $p ?>
                                                </span>
                                            <?php endif; ?>
                                        </td>

                                        <?php if ($is_group_start): ?>
                                            <!-- CPMK / Sub-CPMK (Digabung rowspan jika 1 Sub-CPMK punya beberapa pertemuan) -->
                                            <td rowspan="<?= $span ?>" class="py-3 px-3 align-middle" style="border-left: 1px solid #e2e8f0;">
                                                <?php if ($has_items): ?>
                                                    <div class="space-y-1.5">
                                                        <?php foreach ($items as $it): ?>
                                                            <div>
                                                                <span class="inline-block px-2 py-0.5 rounded-md font-mono font-bold text-[11px] border <?= $palette['badge'] ?>">
                                                                    <?= html_escape($it->kode_sub) ?>
                                                                </span>
                                                                <span class="block text-[10px] text-slate-500 font-semibold mt-0.5">
                                                                    <?= html_escape($it->kode_cpmk) ?><?= ($span > 1) ? (' &bull; ' . $span . ' Pertemuan') : '' ?>
                                                                </span>
                                                            </div>
                                                        <?php endforeach; ?>
                                                    </div>
                                                <?php else: ?>
                                                    <span class="text-slate-400 italic text-[11px]">Belum dipetakan</span>
                                                <?php endif; ?>
                                            </td>

                                            <!-- Deskripsi Kemampuan Akhir -->
                                            <td rowspan="<?= $span ?>" class="py-3 px-4 align-middle" style="border-left: 1px solid #e2e8f0;">
                                                <?php if ($has_items): ?>
                                                    <div class="space-y-1.5">
                                                        <?php foreach ($items as $it): ?>
                                                            <p class="text-slate-700 text-xs leading-relaxed m-0">
                                                                <?= html_escape($it->deskripsi) ?>
                                                            </p>
                                                        <?php endforeach; ?>
                                                    </div>
                                                <?php else: ?>
                                                    <span class="text-slate-400 italic text-xs">
                                                        <?= $is_uts ? 'Evaluasi Tengah Semester (Ujian Tertulis / Presentasi Tengah Semester)' : ($is_uas ? 'Evaluasi Akhir Semester (Ujian Akhir / Final Project Capstone)' : 'Materi pembelajaran dan penguatan kompetensi.') ?>
                                                    </span>
                                                <?php endif; ?>
                                            </td>

                                            <!-- Instrumen Evaluasi -->
                                            <td rowspan="<?= $span ?>" class="py-3 px-3 text-center align-middle" style="border-left: 1px solid #e2e8f0;">
                                                <?php if ($has_items): ?>
                                                    <span class="inline-block px-2.5 py-1 bg-white text-slate-700 border border-slate-200 rounded-lg font-semibold text-[11px] shadow-xs">
                                                        <?= html_escape($row['instrumen']) ?>
                                                    </span>
                                                <?php else: ?>
                                                    <span class="text-slate-400 text-xs">-</span>
                                                <?php endif; ?>
                                            </td>

                                            <!-- Bobot Nilai (Tampil 1x per kelompok Sub-CPMK agar tidak duplikat) -->
                                            <?php
                                                $block_bobot = 0.0;
                                                $already_counted_names = [];
                                                if ($has_items) {
                                                    foreach ($items as $it) {
                                                        $sid = (int)$it->id;
                                                        if (!isset($shown_sub_weight_ids[$sid])) {
                                                            $block_bobot += (float)$it->bobot_nilai;
                                                            $shown_sub_weight_ids[$sid] = true;
                                                        } else {
                                                            $already_counted_names[] = $it->kode_sub;
                                                        }
                                                    }
                                                }
                                            ?>
                                            <td rowspan="<?= $span ?>" class="py-3 px-3 text-center align-middle" style="border-left: 1px solid #e2e8f0;">
                                                <?php if ($has_items && $block_bobot > 0): ?>
                                                    <span class="inline-block font-mono font-extrabold text-xs px-2.5 py-1 rounded-lg border <?= $palette['weight'] ?>">
                                                        <?= number_format($block_bobot, 1) ?>%
                                                    </span>
                                                    <?php if ($span > 1): ?>
                                                        <span class="block text-[10px] text-slate-500 mt-1 whitespace-nowrap">
                                                            gabungan <?= $span ?> pertemuan
                                                        </span>
                                                    <?php endif; ?>
                                                <?php elseif ($has_items && !empty($already_counted_names)): ?>
                                                    <span class="inline-block text-[10px] text-slate-500 bg-slate-100 px-2 py-0.5 rounded-md font-medium">
                                                        Termasuk <?= html_escape(implode(', ', $already_counted_names)) ?>
                                                    </span>
                                                <?php else: ?>
                                                    <span class="text-slate-400 font-mono">-</span>
                                                <?php endif; ?>
                                            </td>

                                            <!-- Status Rencana -->
                                            <td rowspan="<?= $span ?>" class="py-3 px-3 text-center align-middle" style="border-left: 1px solid #e2e8f0;">
                                                <?php if ($has_items): ?>
                                                    <span class="inline-flex items-center text-emerald-700 font-bold text-[11px] gap-1 whitespace-nowrap">
                                                        <i class="fa fa-check-circle"></i> Teragenda
                                                    </span>
                                                <?php else: ?>
                                                    <span class="inline-flex items-center text-slate-400 text-[11px] gap-1 whitespace-nowrap">
                                                        <i class="fa fa-minus-circle"></i> Non-Tes
                                                    </span>
                                                <?php endif; ?>
                                            </td>
                                        <?php endif; ?>
                                    </tr>
                                <?php endfor; ?>
                            </tbody>
                            <tfoot>
                                <tr class="bg-slate-100/90 font-bold text-slate-800 border-t-2 border-slate-300">
                                    <td colspan="4" class="py-3 px-4 text-right text-xs">
                                        Total Akumulasi Bobot Seluruh Sub-CPMK (16 Pertemuan):
                                    </td>
                                    <td class="py-3 px-3 text-center font-mono">
                                        <span class="inline-block px-2.5 py-1 rounded-lg text-xs font-extrabold <?= $is_valid_100 ? 'bg-emerald-600 text-white' : 'bg-rose-600 text-white' ?>">
                                            <?= number_format($total_bobot_nilai, 1) ?>%
                                        </span>
                                    </td>
                                    <td class="py-3 px-3 text-center text-[11px]">
                                        <?= $is_valid_100 ? '<span class="text-emerald-700 font-bold"><i class="fa fa-check"></i> Valid 100%</span>' : '<span class="text-rose-600 font-bold">Belum 100%</span>' ?>
                                    </td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<!-- Modal Tambah / Edit CPMK -->
<div id="cpmkModal" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-sm hidden animate-fade-in p-4">
    <div class="bg-white rounded-3xl max-w-lg w-full shadow-2xl border border-slate-100 overflow-hidden">
        <div class="bg-gradient-to-r from-blue-700 to-indigo-700 px-6 py-4 text-white flex items-center justify-between">
            <h3 id="cpmkModalTitle" class="text-base font-bold text-white m-0">Tambah CPMK Baru</h3>
            <button type="button" onclick="closeCpmkModal()" class="text-white/80 hover:text-white text-xl bg-transparent border-none cursor-pointer">
                &times;
            </button>
        </div>
        <form action="<?= base_url('dosen/rps/save_cpmk') ?>" method="POST" class="p-6 m-0">
            <input type="hidden" name="mata_kuliah_id" value="<?= $mk->id ?>">
            <input type="hidden" name="id" id="cpmkIdInput" value="">

            <div class="mb-4">
                <label class="block text-xs font-bold text-slate-700 mb-1">
                    Terikat ke CPL Prodi <span class="text-rose-500">*</span>
                </label>
                <?php
                    $all_cpl_options = !empty($prodi_cpls) ? $prodi_cpls : $cpls;
                    $mapped_cpl_options = [];
                    $other_cpl_options = [];
                    $unique_prodi_ids = [];
                    foreach ($all_cpl_options as $opt) {
                        if (!empty($opt->prodi_id)) {
                            $unique_prodi_ids[(int)$opt->prodi_id] = true;
                        }
                        if (!empty($opt->is_mapped_to_mk) || ((float)($opt->bobot_cpl ?? 0) > 0)) {
                            $mapped_cpl_options[] = $opt;
                        } else {
                            $other_cpl_options[] = $opt;
                        }
                    }
                    $show_prodi_tag = (count($unique_prodi_ids) > 1);
                ?>
                <select name="cpl_id" id="cpmkCplInput" required class="w-full text-xs px-3.5 py-2.5 border border-slate-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:outline-none bg-white">
                    <option value="">-- Pilih Salah Satu CPL Prodi --</option>
                    <?php if (!empty($mapped_cpl_options)): ?>
                    <optgroup label="CPL Dititipkan ke MK Ini (Matriks CPL–MK)">
                        <?php foreach ($mapped_cpl_options as $c): ?>
                        <?php
                            $opt_irm = !empty($c->level_irm) ? strtoupper(trim($c->level_irm)) : '';
                            $opt_irm_txt = ($opt_irm === 'I') ? ' [I - Introduced]' : (($opt_irm === 'R') ? ' [R - Reinforced]' : (($opt_irm === 'M') ? ' [M - Mastered]' : ''));
                        ?>
                        <option value="<?= (int)$c->cpl_id ?>">
                            <?= html_escape($c->kode_cpl) ?><?= ($show_prodi_tag && !empty($c->nama_prodi)) ? ' [' . html_escape($c->nama_prodi) . ']' : '' ?> - <?= html_escape($c->kategori) ?><?= $opt_irm_txt ?> (Bobot CPL: <?= number_format($c->bobot_cpl, 0) ?>%)
                        </option>
                        <?php endforeach; ?>
                    </optgroup>
                    <?php endif; ?>
                    <?php if (!empty($other_cpl_options)): ?>
                    <optgroup label="<?= !empty($mapped_cpl_options) ? 'CPL Prodi Lainnya (Belum Dibobot di Matriks MK)' : 'Daftar CPL Prodi Tersedia' ?>">
                        <?php foreach ($other_cpl_options as $c): ?>
                        <option value="<?= (int)$c->cpl_id ?>">
                            <?= html_escape($c->kode_cpl) ?><?= ($show_prodi_tag && !empty($c->nama_prodi)) ? ' [' . html_escape($c->nama_prodi) . ']' : '' ?> - <?= html_escape($c->kategori) ?><?= !empty($c->deskripsi) ? ' — ' . html_escape($c->deskripsi) : '' ?>
                        </option>
                        <?php endforeach; ?>
                    </optgroup>
                    <?php endif; ?>
                </select>
                <span class="text-[11px] text-slate-400 mt-1 block">Dapat memilih CPL dari matriks MK ini maupun CPL lain yang sudah dibuat oleh Prodi.</span>
            </div>

            <div class="mb-4">
                <label class="block text-xs font-bold text-slate-700 mb-1">Kode CPMK <span class="text-rose-500">*</span></label>
                <input type="text" name="kode_cpmk" id="cpmkKodeInput" required placeholder="Contoh: CPMK-1, CPMK-2" class="w-full text-xs px-3.5 py-2.5 border border-slate-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:outline-none uppercase font-mono">
            </div>

            <div class="mb-6">
                <label class="block text-xs font-bold text-slate-700 mb-1">Deskripsi Capaian Pembelajaran MK <span class="text-rose-500">*</span></label>
                <textarea name="deskripsi" id="cpmkDeskripsiInput" rows="3" required placeholder="Rumusan kemampuan mahasiswa setelah menyelesaikan mata kuliah ini..." class="w-full text-xs px-3.5 py-2.5 border border-slate-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:outline-none leading-relaxed"></textarea>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                <button type="button" onclick="closeCpmkModal()" class="px-4 py-2 text-xs font-semibold text-slate-600 bg-slate-100 hover:bg-slate-200 rounded-xl transition border-none cursor-pointer">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2 text-xs font-bold text-white bg-blue-600 hover:bg-blue-700 rounded-xl shadow-md transition border-none cursor-pointer">
                    Simpan CPMK
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Tambah / Edit Sub-CPMK -->
<div id="subCpmkModal" class="obe-modal-wrapper fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-sm hidden animate-fade-in p-4">
    <div class="bg-white rounded-3xl max-w-xl w-full shadow-2xl border border-slate-100 overflow-hidden max-h-[92vh] flex flex-col">
        <div class="bg-gradient-to-r from-emerald-600 to-teal-700 px-6 py-4 text-white flex items-center justify-between shrink-0">
            <div>
                <h3 id="subModalTitle" class="text-base font-bold text-white m-0">Tambah Sub-CPMK</h3>
                <span id="subModalCpmkLabel" class="text-xs text-emerald-100 block mt-0.5 font-mono"></span>
            </div>
            <button type="button" onclick="closeSubModal()" class="text-white/80 hover:text-white text-xl bg-transparent border-none cursor-pointer">
                &times;
            </button>
        </div>
        <form action="<?= base_url('dosen/rps/save_sub_cpmk') ?>" method="POST" onsubmit="return validateSubCpmkForm()" class="p-6 m-0 overflow-y-auto flex-1">
            <input type="hidden" name="mata_kuliah_id" value="<?= $mk->id ?>">
            <input type="hidden" name="cpmk_id" id="modalSubCpmkId" value="">
            <input type="hidden" name="id" id="subIdInput" value="">

            <div class="mb-4">
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Kode Sub-CPMK <span class="text-rose-500">*</span></label>
                <input type="text" name="kode_sub" id="subKodeInput" required placeholder="Contoh: Sub-CPMK-1, Sub-CPMK-2" oninput="this.value = this.value.replace(/\./g, '')" class="rps-input w-full text-xs px-3.5 py-2.5 uppercase font-mono">
                <span class="text-[11px] text-slate-400 mt-1 block">Gunakan penomoran urut tanpa titik, misalnya <strong>Sub-CPMK-1</strong>, <strong>Sub-CPMK-2</strong>, dst.</span>
            </div>

            <div class="mb-4">
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Deskripsi Kemampuan Akhir Tiap Tahap <span class="text-rose-500">*</span></label>
                <textarea name="deskripsi" id="subDeskripsiInput" rows="2" required placeholder="Tuliskan indikator kompetensi pada tahap/pertemuan ini..." class="rps-textarea w-full text-xs px-3.5 py-2.5 leading-relaxed"></textarea>
            </div>

            <!-- Pemilih Multi-Pertemuan (1 s/d 16) -->
            <div class="mb-4">
                <div class="flex items-center justify-between gap-2 mb-1.5">
                    <label class="block text-xs font-bold text-slate-700 m-0">
                        Pilih Pertemuan (Bisa Pilih Lebih dari 1) <span class="text-rose-500">*</span>
                    </label>
                    <button type="button" onclick="clearSelectedPertemuan()" class="text-[11px] font-semibold text-slate-500 hover:text-rose-600 bg-transparent border-none cursor-pointer p-0">
                        <i class="fa fa-times-circle"></i> Reset Pilihan
                    </button>
                </div>
                <p class="text-[11px] text-slate-500 mt-0 mb-2">
                    Klik beberapa nomor pertemuan sesuai cakupan Sub-CPMK ini (contoh: klik <strong>1 &amp; 2</strong> untuk Sub-CPMK 1, atau <strong>3, 4, 5</strong> untuk Sub-CPMK 2).
                </p>

                <div class="grid grid-cols-4 sm:grid-cols-8 gap-2" id="pertemuanPickerGrid">
                    <?php for ($p = 1; $p <= 16; $p++): ?>
                    <label class="pertemuan-tile m-0" id="tilePertemuan_<?= $p ?>" data-pertemuan="<?= $p ?>">
                        <input type="checkbox" name="pertemuan_list[]" value="<?= $p ?>" id="chkPertemuan_<?= $p ?>" onchange="updatePertemuanSelectionUI()" class="hidden">
                        <span class="font-mono font-bold text-xs leading-tight">P<?= $p ?></span>
                        <?php if ($p === 8): ?>
                        <span class="pertemuan-sub-tag text-[9px] font-bold text-purple-600 leading-none mt-0.5">UTS</span>
                        <?php elseif ($p === 16): ?>
                        <span class="pertemuan-sub-tag text-[9px] font-bold text-purple-600 leading-none mt-0.5">UAS</span>
                        <?php else: ?>
                        <span class="pertemuan-sub-tag text-[9px] text-slate-400 leading-none mt-0.5" id="usedTagPertemuan_<?= $p ?>">Ke-<?= $p ?></span>
                        <?php endif; ?>
                    </label>
                    <?php endfor; ?>
                </div>

                <!-- Ringkasan Pertemuan Terpilih -->
                <div class="mt-2.5 px-3 py-2 rounded-xl bg-slate-50 border border-slate-200 flex items-center justify-between gap-2">
                    <span class="text-[11px] text-slate-600">
                        <strong>Terpilih:</strong> <span id="selectedPertemuanSummary" class="font-semibold text-emerald-700">Belum ada pertemuan dipilih</span>
                    </span>
                    <span id="selectedPertemuanCount" class="text-[10px] font-mono font-bold px-2 py-0.5 rounded-full bg-slate-200 text-slate-600 shrink-0">0 Pertemuan</span>
                </div>
                <span id="pertemuanErrorHint" class="hidden text-[11px] font-semibold text-rose-600 mt-1 block">
                    <i class="fa fa-exclamation-circle"></i> Wajib memilih minimal 1 pertemuan!
                </span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Instrumen Evaluasi <span class="text-rose-500">*</span></label>
                    <select name="instrumen_evaluasi" id="subInstrumenInput" required class="rps-select w-full text-xs px-3 py-2.5 cursor-pointer">
                        <option value="Tugas">Tugas</option>
                        <option value="Kuis">Kuis</option>
                        <option value="UTS">UTS</option>
                        <option value="Proyek">Proyek</option>
                        <option value="UAS">UAS</option>
                        <option value="Praktikum">Praktikum</option>
                        <option value="Partisipasi">Partisipasi</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Bobot Nilai (%) <span class="text-rose-500">*</span></label>
                    <div class="flex items-center gap-2">
                        <input type="number" step="0.5" min="0.5" max="100" name="bobot_nilai" id="subBobotInput" required placeholder="Contoh: 15" class="rps-input w-full text-xs font-bold px-3.5 py-2.5">
                        <span class="text-sm font-bold text-slate-600">%</span>
                    </div>
                </div>
            </div>
            <p class="text-[11px] text-slate-400 -mt-4 mb-5">Total seluruh bobot Sub-CPMK di mata kuliah ini harus tepat berjumlah 100%.</p>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                <button type="button" onclick="closeSubModal()" class="px-4 py-2 text-xs font-semibold text-slate-600 bg-slate-100 hover:bg-slate-200 rounded-xl transition border-none cursor-pointer">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2 text-xs font-bold text-white bg-emerald-600 hover:bg-emerald-700 rounded-xl shadow-md transition border-none cursor-pointer">
                    <i class="fa fa-save mr-1"></i> Simpan Sub-CPMK
                </button>
            </div>
        </form>
    </div>
</div>

<?php
    // Peta pertemuan yang sudah dipakai oleh Sub-CPMK lain (untuk petunjuk visual dosen)
    $existing_sub_meetings = [];
    foreach (($sub_flat ?? []) as $sf) {
        $existing_sub_meetings[] = [
            'id'        => (int)$sf->id,
            'kode_sub'  => (string)$sf->kode_sub,
            'pertemuan' => !empty($sf->pertemuan_list) ? $sf->pertemuan_list : []
        ];
    }
?>
<script>
    const EXISTING_SUB_MEETINGS = <?= json_encode($existing_sub_meetings) ?>;

    function refreshUsedMeetingHints(editingSubId) {
        const usedMap = {};
        EXISTING_SUB_MEETINGS.forEach(item => {
            if (editingSubId && String(item.id) === String(editingSubId)) return;
            (item.pertemuan || []).forEach(p => {
                if (!usedMap[p]) usedMap[p] = [];
                usedMap[p].push(item.kode_sub);
            });
        });

        for (let p = 1; p <= 16; p++) {
            const tile = document.getElementById('tilePertemuan_' + p);
            const tag = document.getElementById('usedTagPertemuan_' + p);
            if (!tile) continue;
            if (usedMap[p] && usedMap[p].length > 0) {
                tile.classList.add('is-used-other');
                tile.title = 'Pertemuan ' + p + ' sudah dipakai oleh: ' + usedMap[p].join(', ');
                if (tag) tag.innerText = 'Terisi';
            } else {
                tile.classList.remove('is-used-other');
                tile.title = 'Pertemuan ' + p + ' (Belum terisi)';
                if (tag) tag.innerText = 'Ke-' + p;
            }
        }
    }

    function setSelectedPertemuan(nums) {
        const numSet = new Set((nums || []).map(n => parseInt(n, 10)));
        for (let p = 1; p <= 16; p++) {
            const chk = document.getElementById('chkPertemuan_' + p);
            if (chk) chk.checked = numSet.has(p);
        }
        updatePertemuanSelectionUI();
    }

    function clearSelectedPertemuan() {
        setSelectedPertemuan([]);
    }

    function parsePertemuanStringJS(str) {
        const nums = new Set();
        const s = String(str || '');
        const rangeRegex = /(\d+)\s*[-–]\s*(\d+)/g;
        let m;
        while ((m = rangeRegex.exec(s)) !== null) {
            let a = Math.max(1, Math.min(16, parseInt(m[1], 10)));
            let b = Math.max(1, Math.min(16, parseInt(m[2], 10)));
            if (a > b) [a, b] = [b, a];
            for (let k = a; k <= b; k++) nums.add(k);
        }
        const singleMatches = s.match(/\d+/g) || [];
        singleMatches.forEach(tok => {
            const n = parseInt(tok, 10);
            if (n >= 1 && n <= 16) nums.add(n);
        });
        return Array.from(nums).sort((a, b) => a - b);
    }

    function updatePertemuanSelectionUI() {
        const selected = [];
        for (let p = 1; p <= 16; p++) {
            const chk = document.getElementById('chkPertemuan_' + p);
            const tile = document.getElementById('tilePertemuan_' + p);
            if (chk && tile) {
                if (chk.checked) {
                    tile.classList.add('is-selected');
                    selected.push(p);
                } else {
                    tile.classList.remove('is-selected');
                }
            }
        }

        const summaryEl = document.getElementById('selectedPertemuanSummary');
        const countEl = document.getElementById('selectedPertemuanCount');
        const errEl = document.getElementById('pertemuanErrorHint');

        if (selected.length === 0) {
            summaryEl.innerText = 'Belum ada pertemuan dipilih';
            summaryEl.className = 'font-semibold text-slate-400';
            countEl.innerText = '0 Pertemuan';
            countEl.className = 'text-[10px] font-mono font-bold px-2 py-0.5 rounded-full bg-slate-200 text-slate-600 shrink-0';
        } else {
            const label = selected.length === 1
                ? ('Pertemuan ' + selected[0] + (selected[0] === 8 ? ' (UTS)' : (selected[0] === 16 ? ' (UAS)' : '')))
                : ('Pertemuan ' + selected.join(', '));
            summaryEl.innerText = label;
            summaryEl.className = 'font-bold text-emerald-700';
            countEl.innerText = selected.length + ' Pertemuan';
            countEl.className = 'text-[10px] font-mono font-bold px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-800 shrink-0';
            if (errEl) errEl.classList.add('hidden');
        }
    }

    function validateSubCpmkForm() {
        let count = 0;
        for (let p = 1; p <= 16; p++) {
            const chk = document.getElementById('chkPertemuan_' + p);
            if (chk && chk.checked) count++;
        }
        if (count === 0) {
            const errEl = document.getElementById('pertemuanErrorHint');
            if (errEl) errEl.classList.remove('hidden');
            return false;
        }
        return true;
    }

    function openAddCpmkModal() {
        document.getElementById('cpmkModalTitle').innerText = 'Tambah CPMK Baru';
        document.getElementById('cpmkIdInput').value = '';
        document.getElementById('cpmkCplInput').value = '';
        document.getElementById('cpmkKodeInput').value = '';
        document.getElementById('cpmkDeskripsiInput').value = '';
        document.getElementById('cpmkModal').classList.remove('hidden');
    }

    function editCpmk(cpmk) {
        document.getElementById('cpmkModalTitle').innerText = 'Edit CPMK (' + cpmk.kode_cpmk + ')';
        document.getElementById('cpmkIdInput').value = cpmk.id;
        document.getElementById('cpmkCplInput').value = cpmk.cpl_id || '';
        document.getElementById('cpmkKodeInput').value = cpmk.kode_cpmk;
        document.getElementById('cpmkDeskripsiInput').value = cpmk.deskripsi;
        document.getElementById('cpmkModal').classList.remove('hidden');
    }

    function closeCpmkModal() {
        document.getElementById('cpmkModal').classList.add('hidden');
    }

    function openAddSubModal(cpmkId, kodeCpmk) {
        const nextNum = (Array.isArray(EXISTING_SUB_MEETINGS) ? EXISTING_SUB_MEETINGS.length : 0) + 1;
        document.getElementById('subModalTitle').innerText = 'Tambah Sub-CPMK';
        document.getElementById('modalSubCpmkId').value = cpmkId;
        document.getElementById('subIdInput').value = '';
        document.getElementById('subKodeInput').value = 'Sub-CPMK-' + nextNum;
        document.getElementById('subDeskripsiInput').value = '';
        document.getElementById('subInstrumenInput').value = 'Tugas';
        document.getElementById('subBobotInput').value = '';
        document.getElementById('subModalCpmkLabel').innerText = 'Induk: ' + kodeCpmk;
        refreshUsedMeetingHints(null);
        setSelectedPertemuan([]);
        document.getElementById('pertemuanErrorHint').classList.add('hidden');
        document.getElementById('subCpmkModal').classList.remove('hidden');
    }

    function editSub(sub, kodeCpmk) {
        document.getElementById('subModalTitle').innerText = 'Edit Sub-CPMK';
        document.getElementById('modalSubCpmkId').value = sub.cpmk_id;
        document.getElementById('subIdInput').value = sub.id;
        document.getElementById('subKodeInput').value = sub.kode_sub;
        document.getElementById('subDeskripsiInput').value = sub.deskripsi;
        document.getElementById('subInstrumenInput').value = sub.instrumen_evaluasi;
        document.getElementById('subBobotInput').value = sub.bobot_nilai;
        document.getElementById('subModalCpmkLabel').innerText = 'Induk: ' + (kodeCpmk || sub.kode_cpmk || 'CPMK');
        refreshUsedMeetingHints(sub.id);
        const nums = (Array.isArray(sub.pertemuan_list) && sub.pertemuan_list.length > 0)
            ? sub.pertemuan_list
            : parsePertemuanStringJS(sub.pertemuan_ke);
        setSelectedPertemuan(nums);
        document.getElementById('pertemuanErrorHint').classList.add('hidden');
        document.getElementById('subCpmkModal').classList.remove('hidden');
    }

    function closeSubModal() {
        document.getElementById('subCpmkModal').classList.add('hidden');
    }

    function confirmPublish(isValid, totalBobot) {
        if (!isValid) {
            alert("RPS tidak dapat dipublikasikan! Total bobot saat ini " + totalBobot.toFixed(1) + "%. Harus tepat 100% untuk publikasi.");
            return false;
        }
        return confirm("Apakah Anda yakin ingin mempublikasikan RPS ini? RPS akan berstatus PUBLISHED dan dapat diakses mahasiswa.");
    }
</script>
