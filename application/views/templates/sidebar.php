<?php
$seg1 = $this->uri->segment(1);
$seg2 = $this->uri->segment(2);
$current_role = (int)$this->session->userdata('role');
if ($current_role === 0 && $this->session->userdata('account_type') === 'mahasiswa') {
    $current_role = 3;
}
$current_bureau = strtolower((string)$this->session->userdata('biro'));
if ($current_role === 2 && $current_bureau === '') {
    $current_bureau = 'keuangan';
}
$dashboard_route = 'beranda';
$dashboard_label = 'Pusat Kendali';
if ($current_role === 2) {
    $dashboard_routes = [
        'keuangan' => ['keuangan/admin', 'Dashboard Keuangan'],
        'akademik' => ['admin/akademik', 'Dashboard Akademik'],
        'kemahasiswaan' => ['admin/kemahasiswaan', 'Dashboard Kemahasiswaan'],
        'perpustakaan' => ['admin/perpustakaan', 'Dashboard Perpustakaan'],
        'sarana_prasarana' => ['admin/sarana-prasarana', 'Dashboard Sarana Prasarana'],
        'penjaminan_mutu' => ['admin/penjaminan-mutu', 'Dashboard Penjaminan Mutu'],
    ];
    if (isset($dashboard_routes[$current_bureau])) {
        $dashboard_route = $dashboard_routes[$current_bureau][0];
        $dashboard_label = $dashboard_routes[$current_bureau][1];
    }
} elseif ($current_role === 3) {
    $dashboard_route = 'ringkasan';
    $dashboard_label = 'Ringkasan';
} elseif ($current_role === 4) {
    $dashboard_route = 'dosen';
    $dashboard_label = 'Dashboard';
}
?>
                    <nav class="pcoded-navbar">
                        <div class="sidebar_toggle"><a href="#"><i class="icon-close icons"></i></a></div>
                        <div class="pcoded-inner-navbar main-menu">
                            <ul class="pcoded-item pcoded-left-item">

                                <?php if ($current_role === 3): ?>
                                <li class="<?= ($seg1 === 'beranda' || $this->uri->uri_string() === '' || $this->uri->uri_string() === 'beranda') ? 'active' : '' ?>">
                                    <a href="<?= base_url('beranda') ?>" class="waves-effect waves-dark">
                                        <span class="pcoded-micon"><i class="fa fa-home icon-blue"></i></span>
                                        <span class="pcoded-mtext">Beranda</span>
                                        <span class="pcoded-mcaret"></span>
                                    </a>
                                </li>
                                <li class="<?= ($seg1 === 'ringkasan') ? 'active' : '' ?>">
                                    <a href="<?= base_url('ringkasan') ?>" class="waves-effect waves-dark">
                                        <span class="pcoded-micon">
                                            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="#38bdf8" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align: middle;">
                                                <path d="M3 3v18h18"></path>
                                                <path d="M7 16l4-6 4 4 6-8"></path>
                                                <circle cx="21" cy="6" r="1.5" fill="#38bdf8"></circle>
                                            </svg>
                                        </span>
                                        <span class="pcoded-mtext">Ringkasan</span>
                                        <span class="pcoded-mcaret"></span>
                                    </a>
                                </li>
                                <?php else: ?>
                                <?php
                                    $is_top_dashboard_active = false;
                                    if ($current_role === 2 && $current_bureau === 'akademik') {
                                        $is_top_dashboard_active = ($seg1 === 'admin' && $seg2 === 'akademik' && in_array((string)$this->uri->segment(3), ['', 'index', 'dashboard'], true));
                                    } elseif ($current_role === 2 && $current_bureau === 'keuangan') {
                                        $is_top_dashboard_active = ($seg1 === 'keuangan' && in_array($seg2, ['admin', 'index', ''], true));
                                    } elseif ($current_role === 4) {
                                        $is_top_dashboard_active = ($seg1 === 'dosen' && in_array((string)$this->uri->segment(2), ['', 'index'], true));
                                    } else {
                                        $is_top_dashboard_active = ($this->uri->uri_string() === $dashboard_route);
                                    }
                                ?>
                                <li class="<?= $is_top_dashboard_active ? 'active' : '' ?>">
                                    <a href="<?= base_url($dashboard_route) ?>" class="waves-effect waves-dark">
                                        <span class="pcoded-micon"><i class="fa fa-home icon-blue"></i></span>
                                        <span class="pcoded-mtext"><?= html_escape($dashboard_label) ?></span>
                                        <span class="pcoded-mcaret"></span>
                                    </a>
                                </li>
                                <?php endif; ?>

                                <?php if ($current_role === 1): ?>
                                <!-- Menu utama Super Admin: satu item untuk setiap biro -->
                                <li class="pcoded-hasmenu <?= ($seg1 == 'keuangan') ? 'pcoded-trigger active' : '' ?>">
                                    <a href="javascript:void(0)" class="waves-effect waves-dark"><span class="pcoded-micon"><i class="fa fa-money"></i></span><span class="pcoded-mtext">Biro Keuangan</span><span class="pcoded-mcaret"></span></a>
                                    <ul class="pcoded-submenu">
                                        <li><a href="<?= base_url('beranda') ?>"><span class="pcoded-micon"><i class="fa fa-arrow-left"></i></span><span class="pcoded-mtext">Kembali ke Pusat Kendali</span></a></li>
                                        <li><a href="<?= base_url('superadmin/keuangan/admin') ?>"><span class="pcoded-micon"><i class="fa fa-tachometer"></i></span><span class="pcoded-mtext">Dashboard Keuangan</span></a></li>
                                        <li><a href="<?= base_url('superadmin/keuangan/verifikasi') ?>"><span class="pcoded-micon"><i class="fa fa-check-circle-o"></i></span><span class="pcoded-mtext">Verifikasi Pembayaran</span></a></li>
                                        <li><a href="<?= base_url('superadmin/keuangan/kontrol_ta') ?>"><span class="pcoded-micon"><i class="fa fa-sliders"></i></span><span class="pcoded-mtext">Kontrol Akses Tagihan</span></a></li>
                                        <li><a href="<?= base_url('superadmin/keuangan/laporan') ?>"><span class="pcoded-micon"><i class="fa fa-bar-chart"></i></span><span class="pcoded-mtext">Laporan Rektorat</span></a></li>
                                    </ul>
                                </li>
                                <li class="pcoded-hasmenu <?= ($seg1 == 'akademik' || ($seg1 == 'superadmin' && $seg2 == 'akademik')) ? 'pcoded-trigger active' : '' ?>">
                                    <a href="javascript:void(0)" class="waves-effect waves-dark"><span class="pcoded-micon"><i class="fa fa-graduation-cap"></i></span><span class="pcoded-mtext">Biro Akademik</span><span class="pcoded-mcaret"></span></a>
                                    <ul class="pcoded-submenu">
                                        <li><a href="<?= base_url('beranda') ?>"><span class="pcoded-micon"><i class="fa fa-arrow-left"></i></span><span class="pcoded-mtext">Kembali ke Pusat Kendali</span></a></li>
                                        <li class="<?= ($seg1 == 'superadmin' && $seg2 == 'akademik' && $this->uri->segment(3) == 'jadwal') ? 'active' : '' ?>"><a href="<?= base_url('superadmin/akademik/jadwal') ?>"><span class="pcoded-micon"><i class="fa fa-calendar-check-o"></i></span><span class="pcoded-mtext">Jadwal</span></a></li>
                                        <li class="<?= ($seg1 == 'superadmin' && $seg2 == 'akademik' && $this->uri->segment(3) == 'nilai') ? 'active' : '' ?>"><a href="<?= base_url('superadmin/akademik/nilai') ?>"><span class="pcoded-micon"><i class="fa fa-star-half-o"></i></span><span class="pcoded-mtext">Nilai</span></a></li>
                                        <li class="<?= (($seg1 == 'superadmin' && $seg2 == 'akademik' && $this->uri->segment(3) == 'khs') || ($seg1 == 'akademik' && $seg2 == 'khs')) ? 'active' : '' ?>"><a href="<?= base_url('superadmin/akademik/khs') ?>"><span class="pcoded-micon"><i class="fa fa-file-text-o"></i></span><span class="pcoded-mtext">KHS</span></a></li>
                                        <li class="<?= (($seg1 == 'superadmin' && $seg2 == 'akademik' && $this->uri->segment(3) == 'transkrip') || ($seg1 == 'akademik' && $seg2 == 'transkrip') || ($seg1 === 'mahasiswa' && $seg2 === 'capaian')) ? 'active' : '' ?>"><a href="<?= base_url('akademik/transkrip') ?>"><span class="pcoded-micon"><i class="fa fa-graduation-cap"></i></span><span class="pcoded-mtext">Transkrip</span></a></li>
                                        <li class="<?= ($seg1 == 'superadmin' && $seg2 == 'akademik' && $this->uri->segment(3) == 'kurikulum') ? 'active' : '' ?>"><a href="<?= base_url('superadmin/akademik/kurikulum') ?>"><span class="pcoded-micon"><i class="fa fa-sitemap"></i></span><span class="pcoded-mtext">Kurikulum</span></a></li>
                                        <li class="<?= ($seg1 == 'superadmin' && $seg2 == 'akademik' && $this->uri->segment(3) == 'matakuliah') ? 'active' : '' ?>"><a href="<?= base_url('superadmin/akademik/matakuliah') ?>"><span class="pcoded-micon"><i class="fa fa-book"></i></span><span class="pcoded-mtext">Mata Kuliah</span></a></li>
                                        <li class="<?= ($seg1 == 'superadmin' && $seg2 == 'akademik' && $this->uri->segment(3) == 'kalender') ? 'active' : '' ?>"><a href="<?= base_url('superadmin/akademik/kalender') ?>"><span class="pcoded-micon"><i class="fa fa-calendar"></i></span><span class="pcoded-mtext">Kalender Akademik</span></a></li>
                                        <li class="<?= (($seg1 === 'admin' || $seg1 === 'superadmin') && in_array($seg2, ['katalog-akademik', 'katalog_akademik'], true)) ? 'active' : '' ?>"><a href="<?= base_url('admin/katalog-akademik') ?>"><span class="pcoded-micon"><i class="fa fa-database"></i></span><span class="pcoded-mtext">Master Katalog Akademik</span></a></li>
                                        <li class="<?= ($seg1 === 'kaprodi' && $seg2 === 'cpl' && !in_array($this->uri->segment(3), ['evaluasi', 'plotting'], true)) ? 'active' : '' ?>"><a href="<?= base_url('kaprodi/cpl') ?>"><span class="pcoded-micon"><i class="fa fa-sitemap text-blue-500"></i></span><span class="pcoded-mtext">Kurikulum OBE &amp; CPL</span></a></li>
                                        <li class="<?= ($seg1 === 'kaprodi' && $seg2 === 'cpl' && $this->uri->segment(3) === 'plotting') ? 'active' : '' ?>"><a href="<?= base_url('kaprodi/cpl/plotting') ?>"><span class="pcoded-micon"><i class="fa fa-users text-emerald-500"></i></span><span class="pcoded-mtext">Plotting Dosen Pengampu</span></a></li>
                                        <li class="<?= ($seg1 === 'kaprodi' && $seg2 === 'cpl' && $this->uri->segment(3) === 'evaluasi') ? 'active' : '' ?>"><a href="<?= base_url('kaprodi/cpl/evaluasi') ?>"><span class="pcoded-micon"><i class="fa fa-line-chart text-teal-500"></i></span><span class="pcoded-mtext font-bold">Evaluasi Kurikulum &amp; CPL</span></a></li>
                                        <li class="<?= ($seg1 === 'dosen' && $seg2 === 'rps') ? 'active' : '' ?>"><a href="<?= base_url('dosen/rps') ?>"><span class="pcoded-micon"><i class="fa fa-book text-indigo-500"></i></span><span class="pcoded-mtext">Desain RPS &amp; CPMK</span></a></li>
                                    </ul>
                                </li>
                                <li class="<?= ($seg1 == 'superadmin' && $seg2 == 'perpustakaan') ? 'active' : '' ?>"><a href="<?= base_url('superadmin/perpustakaan') ?>" class="waves-effect waves-dark"><span class="pcoded-micon"><i class="fa fa-book"></i></span><span class="pcoded-mtext">Biro Perpustakaan</span><span class="pcoded-mcaret"></span></a></li>
                                <li class="pcoded-hasmenu <?= ($seg1 == 'kemahasiswaan' || ($seg1 == 'superadmin' && $seg2 == 'kemahasiswaan')) ? 'pcoded-trigger active' : '' ?>">
                                    <a href="javascript:void(0)" class="waves-effect waves-dark"><span class="pcoded-micon"><i class="fa fa-users"></i></span><span class="pcoded-mtext">Biro Kemahasiswaan</span><span class="pcoded-mcaret"></span></a>
                                    <ul class="pcoded-submenu">
                                        <li><a href="<?= base_url('beranda') ?>"><span class="pcoded-micon"><i class="fa fa-arrow-left"></i></span><span class="pcoded-mtext">Kembali ke Pusat Kendali</span></a></li>
                                        <li><a href="<?= base_url('superadmin/kemahasiswaan') ?>"><span class="pcoded-micon"><i class="fa fa-tachometer"></i></span><span class="pcoded-mtext">Ringkasan Biro</span></a></li>
                                        <li><a href="<?= base_url('superadmin/kemahasiswaan/kuisioner') ?>"><span class="pcoded-micon"><i class="fa fa-question-circle-o"></i></span><span class="pcoded-mtext">Kuisioner</span></a></li>
                                        <li><a href="<?= base_url('superadmin/kemahasiswaan/merdeka_belajar') ?>"><span class="pcoded-micon"><i class="fa fa-plane"></i></span><span class="pcoded-mtext">Merdeka Belajar</span></a></li>
                                    </ul>
                                </li>
                                <li><a href="<?= base_url('superadmin/sarana-prasarana') ?>" class="waves-effect waves-dark"><span class="pcoded-micon"><i class="fa fa-building"></i></span><span class="pcoded-mtext">Biro Sarana Prasarana</span><span class="pcoded-mcaret"></span></a></li>
                                <li class="<?= ($seg1 == 'superadmin' && $seg2 == 'penjaminan-mutu') ? 'active' : '' ?>"><a href="<?= base_url('superadmin/penjaminan-mutu') ?>" class="waves-effect waves-dark"><span class="pcoded-micon"><i class="fa fa-check-square-o"></i></span><span class="pcoded-mtext">Biro Penjaminan Mutu</span><span class="pcoded-mcaret"></span></a></li>
                                <li class="<?= ($seg1 == 'penjaminan-mutu' || ($seg1 == 'superadmin' && $seg2 == 'obe')) ? 'active' : '' ?>"><a href="<?= base_url('penjaminan-mutu/obe') ?>" class="waves-effect waves-dark"><span class="pcoded-micon"><i class="fa fa-line-chart text-teal-400"></i></span><span class="pcoded-mtext">Audit &amp; Monitoring OBE</span><span class="pcoded-mcaret"></span></a></li>
                                <li class="<?= ($seg1 == 'skpi' || ($seg1 == 'superadmin' && $seg2 == 'skpi')) ? 'active' : '' ?>"><a href="<?= base_url('superadmin/skpi') ?>" class="waves-effect waves-dark"><span class="pcoded-micon"><i class="fa fa-file-text-o"></i></span><span class="pcoded-mtext">Pengajuan SKPI</span><span class="pcoded-mcaret"></span></a></li>
                                <li class="<?= ($seg1 == 'keuangan' && $seg2 == '') ? 'active' : '' ?>"><a href="<?= base_url('keuangan') ?>" class="waves-effect waves-dark"><span class="pcoded-micon"><i class="fa fa-user"></i></span><span class="pcoded-mtext">Mode Mahasiswa</span><span class="pcoded-mcaret"></span></a></li>
                                <?php endif; ?>

                                <?php if ($current_role === 2): ?>
                                  <?php if ($current_bureau === 'keuangan'): ?>
                                <!-- =============================================
                                     MENU KHUSUS ADMIN KEUANGAN (role 2)
                                ============================================= -->
                                <?php
                                    $ci =& get_instance();
                                    $ci->load->model('admin/M_keuangan_admin', 'M_keuangan');
                                    $pending_verif_count = $ci->M_keuangan->count_pembayaran_by_status('PENDING');
                                    $pending_validasi_ta_count = $ci->M_keuangan->count_antrian_tagihan_akhir('MENUNGGU');
                                ?>

                                <!-- Verifikasi Pembayaran (Menu Tersendiri) -->
                                <li class="menu-verifikasi-pembayaran <?= ($seg1 == 'keuangan' && $seg2 == 'verifikasi') ? 'active' : '' ?>">
                                    <a href="<?= base_url('keuangan/verifikasi') ?>" class="waves-effect waves-dark" style="position: relative;" title="Verifikasi Pembayaran">
                                        <span class="pcoded-micon"><i class="fa fa-check-square-o"></i></span>
                                        <span class="pcoded-mtext">Verifikasi Pembayaran</span>
                                        <?php if ($pending_verif_count > 0): ?>
                                            <span class="badge badge-warning text-dark sidebar-badge-notify payment-verification-count"><?= $pending_verif_count ?></span>
                                        <?php endif; ?>
                                        <span class="pcoded-mcaret"></span>
                                    </a>
                                </li>



                                <!-- Kontrol & Validasi Akses Tagihan (Terintegrasi Efisien) -->
                                <li class="<?= ($seg1 == 'keuangan' && ($seg2 == 'kontrol_ta' || $seg2 == 'validasi_tagihan_akhir')) ? 'active' : '' ?>">
                                    <a href="<?= base_url('keuangan/kontrol_ta') ?>" class="waves-effect waves-dark" style="position: relative;" title="Kontrol &amp; Validasi Tagihan">
                                        <span class="pcoded-micon"><i class="fa fa-sliders"></i></span>
                                        <span class="pcoded-mtext">Kontrol &amp; Validasi Tagihan</span>
                                        <?php if ($pending_validasi_ta_count > 0): ?>
                                            <span class="badge badge-warning text-dark sidebar-badge-notify"><?= (int)$pending_validasi_ta_count ?></span>
                                        <?php endif; ?>
                                        <span class="pcoded-mcaret"></span>
                                    </a>
                                </li>

                                <!-- Laporan ke Rektorat -->
                                <li class="<?= ($seg1 == 'keuangan' && $seg2 == 'laporan') ? 'active' : '' ?>">
                                    <a href="<?= base_url('keuangan/laporan') ?>" class="waves-effect waves-dark">
                                        <span class="pcoded-micon"><i class="fa fa-bar-chart"></i></span>
                                        <span class="pcoded-mtext">Laporan ke Rektorat</span>
                                        <span class="pcoded-mcaret"></span>
                                    </a>
                                </li>

                                <!-- Pengaturan (Profil) -->
                                <li class="pcoded-hasmenu <?= ($seg1 == 'pengaturan' || $seg1 == 'profil') ? 'pcoded-trigger active' : '' ?>">
                                    <a href="javascript:void(0)" class="waves-effect waves-dark">
                                        <span class="pcoded-micon"><i class="fa fa-cogs"></i></span>
                                        <span class="pcoded-mtext">Pengaturan</span>
                                        <span class="pcoded-mcaret"></span>
                                    </a>
                                    <ul class="pcoded-submenu">
                                        <li class="<?= ($seg1 == 'profil' || ($seg1 == 'pengaturan' && $seg2 == 'profil')) ? 'active' : '' ?>">
                                            <a href="<?= base_url('profil') ?>" class="waves-effect waves-dark">
                                                <span class="pcoded-micon"><i class="fa fa-user-circle-o"></i></span>
                                                <span class="pcoded-mtext">Profil</span>
                                                <span class="pcoded-mcaret"></span>
                                            </a>
                                        </li>
                                        <li class="<?= ($seg1 == 'pengaturan' && $seg2 == 'ubah-password') ? 'active' : '' ?>">
                                            <a href="<?= base_url('profil#card-password') ?>" class="waves-effect waves-dark">
                                                <span class="pcoded-micon"><i class="fa fa-key"></i></span>
                                                <span class="pcoded-mtext">Ubah Password</span>
                                                <span class="pcoded-mcaret"></span>
                                            </a>
                                        </li>
                                    </ul>
                                </li>

                                                                <?php elseif ($current_bureau === 'akademik'): ?>
                                <?php
                                    $ci =& get_instance();
                                    $ci->load->model('mahasiswa/M_skpi_mahasiswa', 'M_skpi_sidebar');
                                    $skpi_pending_count = 0;
                                    try {
                                        $skpi_summary = $ci->M_skpi_sidebar->get_admin_summary();
                                        $skpi_pending_count = (int)($skpi_summary['waiting'] ?? 0);
                                    } catch (\Throwable $e) {}
                                ?>
                                <li class="<?= ($seg1 === 'admin' && $seg2 === 'akademik' && in_array((string)$this->uri->segment(3), ['operasional', 'save-offering', 'save_offering', 'toggle-offering', 'toggle_offering', 'assign-advisor', 'assign_advisor'], true)) ? 'active' : '' ?>">
                                    <a href="<?= base_url('admin/akademik/operasional') ?>" class="waves-effect waves-dark">
                                        <span class="pcoded-micon"><i class="fa fa-graduation-cap"></i></span>
                                        <span class="pcoded-mtext">Operasional Akademik</span>
                                        <span class="pcoded-mcaret"></span>
                                    </a>
                                </li>
                                <li class="<?= (($seg1 === 'akademik' && $seg2 === 'khs') || ($seg1 === 'admin' && $seg2 === 'akademik' && $this->uri->segment(3) === 'khs')) ? 'active' : '' ?>">
                                    <a href="<?= base_url('akademik/khs') ?>" class="waves-effect waves-dark">
                                        <span class="pcoded-micon"><i class="fa fa-file-text-o"></i></span>
                                        <span class="pcoded-mtext">KHS Mahasiswa</span>
                                        <span class="pcoded-mcaret"></span>
                                    </a>
                                </li>
                                <li class="<?= (($seg1 === 'akademik' && $seg2 === 'transkrip') || ($seg1 === 'mahasiswa' && $seg2 === 'capaian') || ($seg1 === 'admin' && $seg2 === 'transkrip')) ? 'active' : '' ?>">
                                    <a href="<?= base_url('akademik/transkrip') ?>" class="waves-effect waves-dark">
                                        <span class="pcoded-micon"><i class="fa fa-graduation-cap text-blue-500"></i></span>
                                        <span class="pcoded-mtext font-bold">Transkrip Mahasiswa</span>
                                        <span class="pcoded-mcaret"></span>
                                    </a>
                                </li>
                                <li class="<?= ($seg1 === 'admin' && in_array($seg2, ['katalog-akademik', 'katalog_akademik'], true)) ? 'active' : '' ?>">
                                    <a href="<?= base_url('admin/katalog-akademik') ?>" class="waves-effect waves-dark">
                                        <span class="pcoded-micon"><i class="fa fa-sitemap"></i></span>
                                        <span class="pcoded-mtext">Master Katalog Akademik</span>
                                        <span class="pcoded-mcaret"></span>
                                    </a>
                                </li>
                                <li class="<?= ($seg1 === 'admin' && in_array($seg2, ['pengguna', 'data-mahasiswa', 'data_mahasiswa'], true)) ? 'active' : '' ?>">
                                    <a href="<?= base_url('admin/pengguna') ?>" class="waves-effect waves-dark">
                                        <span class="pcoded-micon"><i class="fa fa-users"></i></span>
                                        <span class="pcoded-mtext">Data Mahasiswa</span>
                                        <span class="pcoded-mcaret"></span>
                                    </a>
                                </li>
                                <li class="<?= (($seg1 === 'admin' || $seg1 === 'superadmin') && $seg2 === 'skpi') ? 'active' : '' ?>">
                                    <a href="<?= base_url('admin/skpi') ?>" class="waves-effect waves-dark" style="position: relative;" title="Validasi SKPI">
                                        <span class="pcoded-micon"><i class="fa fa-certificate"></i></span>
                                        <span class="pcoded-mtext">Validasi SKPI</span>
                                        <?php if ($skpi_pending_count > 0): ?>
                                            <span class="badge badge-warning text-dark sidebar-badge-notify"><?= $skpi_pending_count ?></span>
                                        <?php endif; ?>
                                        <span class="pcoded-mcaret"></span>
                                    </a>
                                </li>
                                <li class="<?= ($seg1 === 'profil' || ($seg1 === 'pengaturan' && $seg2 === 'profil')) ? 'active' : '' ?>">
                                    <a href="<?= base_url('profil') ?>" class="waves-effect waves-dark">
                                        <span class="pcoded-micon"><i class="fa fa-cogs"></i></span>
                                        <span class="pcoded-mtext">Profil</span>
                                        <span class="pcoded-mcaret"></span>
                                    </a>
                                </li>

                                <?php elseif ($current_bureau === 'perpustakaan'): ?>
                                <li><a href="<?= base_url('profil') ?>" class="waves-effect waves-dark"><span class="pcoded-micon"><i class="fa fa-cogs"></i></span><span class="pcoded-mtext">Profil</span><span class="pcoded-mcaret"></span></a></li>

                                <?php elseif ($current_bureau === 'sarana_prasarana'): ?>
                                <li><a href="<?= base_url('profil') ?>" class="waves-effect waves-dark"><span class="pcoded-micon"><i class="fa fa-cogs"></i></span><span class="pcoded-mtext">Profil</span><span class="pcoded-mcaret"></span></a></li>

                                <?php elseif ($current_bureau === 'penjaminan_mutu'): ?>
                                <li class="<?= ($seg1 == 'admin' && $seg2 == 'penjaminan-mutu') ? 'active' : '' ?>"><a href="<?= base_url('admin/penjaminan-mutu') ?>" class="waves-effect waves-dark"><span class="pcoded-micon"><i class="fa fa-check-square-o"></i></span><span class="pcoded-mtext">Operasional Penjaminan Mutu</span><span class="pcoded-mcaret"></span></a></li>
                                <li class="<?= ($seg1 == 'penjaminan-mutu' || ($seg1 == 'admin' && $seg2 == 'penjaminan-mutu-obe')) ? 'active' : '' ?>"><a href="<?= base_url('penjaminan-mutu/obe') ?>" class="waves-effect waves-dark"><span class="pcoded-micon"><i class="fa fa-line-chart text-teal-600"></i></span><span class="pcoded-mtext font-bold">Audit &amp; Monitoring OBE</span><span class="pcoded-mcaret"></span></a></li>
                                <li class="<?= ($seg1 == 'profil') ? 'active' : '' ?>"><a href="<?= base_url('profil') ?>" class="waves-effect waves-dark"><span class="pcoded-micon"><i class="fa fa-cogs"></i></span><span class="pcoded-mtext">Profil</span><span class="pcoded-mcaret"></span></a></li>
                                <?php elseif ($current_bureau === 'kemahasiswaan'): ?>
                                <li class="<?= ($seg1 == 'admin' && $seg2 == 'kemahasiswaan') ? 'active' : '' ?>"><a href="<?= base_url('admin/kemahasiswaan') ?>" class="waves-effect waves-dark"><span class="pcoded-micon"><i class="fa fa-users"></i></span><span class="pcoded-mtext">Layanan Kemahasiswaan</span><span class="pcoded-mcaret"></span></a></li>
                                <li class="<?= ($seg1 == 'profil') ? 'active' : '' ?>"><a href="<?= base_url('profil') ?>" class="waves-effect waves-dark"><span class="pcoded-micon"><i class="fa fa-cogs"></i></span><span class="pcoded-mtext">Profil</span><span class="pcoded-mcaret"></span></a></li>
                                <?php endif; ?>

                                    <?php elseif ($current_role === 4): ?>
                                <?php
                                    $ci =& get_instance();
                                    $ci->load->model('shared/M_akademik');
                                    $dosen_pending_krs_count = 0;
                                    try {
                                        $dosen_stats = $ci->M_akademik->get_krs_validation_stats((int)$this->session->userdata('id'));
                                        $dosen_pending_krs_count = (int)($dosen_stats['pending'] ?? 0);
                                    } catch (\Throwable $e) {}
                                    $is_kaprodi_user = ((int)$this->session->userdata('is_kaprodi') === 1);
                                    if (!$is_kaprodi_user) {
                                        $uid = (int)$this->session->userdata('id');
                                        if ($uid > 0) {
                                            $uRow = $ci->db->select('is_kaprodi, prodi, nama_lengkap')->where('id', $uid)->get('akun_biro')->row();
                                            if ($uRow && ((int)$uRow->is_kaprodi === 1 || stripos($uRow->nama_lengkap, 'kaprodi') !== false)) {
                                                $is_kaprodi_user = true;
                                                $this->session->set_userdata('is_kaprodi', 1);
                                                if (!empty($uRow->prodi)) {
                                                    $this->session->set_userdata('prodi', $uRow->prodi);
                                                }
                                            }
                                        }
                                    }
                                ?>
                                <?php if ($is_kaprodi_user): ?>
                                <li class="<?= ($seg1 === 'kaprodi' && $seg2 === 'cpl' && !in_array($this->uri->segment(3), ['evaluasi', 'plotting'], true)) ? 'active' : '' ?>">
                                    <a href="<?= base_url('kaprodi/cpl') ?>" class="waves-effect waves-dark">
                                        <span class="pcoded-micon"><i class="fa fa-sitemap text-blue-600"></i></span>
                                        <span class="pcoded-mtext font-bold">Master CPL &amp; Matriks</span>
                                        <span class="pcoded-mcaret"></span>
                                    </a>
                                </li>
                                <li class="<?= ($seg1 === 'kaprodi' && $seg2 === 'cpl' && $this->uri->segment(3) === 'plotting') ? 'active' : '' ?>">
                                    <a href="<?= base_url('kaprodi/cpl/plotting') ?>" class="waves-effect waves-dark">
                                        <span class="pcoded-micon"><i class="fa fa-users text-emerald-600"></i></span>
                                        <span class="pcoded-mtext font-bold">Plotting Dosen Pengampu</span>
                                        <span class="pcoded-mcaret"></span>
                                    </a>
                                </li>
                                <li class="<?= ($seg1 === 'kaprodi' && $seg2 === 'cpl' && $this->uri->segment(3) === 'evaluasi') ? 'active' : '' ?>">
                                    <a href="<?= base_url('kaprodi/cpl/evaluasi') ?>" class="waves-effect waves-dark">
                                        <span class="pcoded-micon"><i class="fa fa-line-chart text-teal-600"></i></span>
                                        <span class="pcoded-mtext font-bold">Evaluasi Kurikulum &amp; CPL</span>
                                        <span class="pcoded-mcaret"></span>
                                    </a>
                                </li>
                                <?php endif; ?>
                                <li class="<?= ($seg1 === 'dosen' && ($seg2 === 'nilai' || $seg2 === 'isi-nilai')) ? 'active' : '' ?>"><a href="<?= base_url('dosen/nilai') ?>" class="waves-effect waves-dark"><span class="pcoded-micon"><i class="fa fa-pencil-square-o text-emerald-600"></i></span><span class="pcoded-mtext font-bold">Penilaian OBE</span><span class="pcoded-mcaret"></span></a></li>
                                <li class="<?= ($seg1 === 'dosen' && $seg2 === 'rps') ? 'active' : '' ?>"><a href="<?= base_url('dosen/rps') ?>" class="waves-effect waves-dark"><span class="pcoded-micon"><i class="fa fa-book text-indigo-600"></i></span><span class="pcoded-mtext font-bold">Desain RPS &amp; CPMK</span><span class="pcoded-mcaret"></span></a></li>
                                <li class="<?= ($seg1 === 'dosen' && $seg2 === 'revisi-nilai') ? 'active' : '' ?>"><a href="<?= base_url('dosen/revisi-nilai') ?>" class="waves-effect waves-dark"><span class="pcoded-micon"><i class="fa fa-refresh"></i></span><span class="pcoded-mtext">Revisi Nilai</span><span class="pcoded-mcaret"></span></a></li>
                                <li class="<?= ($seg1 === 'dosen' && $seg2 === 'mahasiswa-bimbingan') ? 'active' : '' ?>"><a href="<?= base_url('dosen/mahasiswa-bimbingan') ?>" class="waves-effect waves-dark"><span class="pcoded-micon"><i class="fa fa-users"></i></span><span class="pcoded-mtext">Mahasiswa Bimbingan</span><span class="pcoded-mcaret"></span></a></li>
                                <li class="<?= ($seg1 === 'dosen' && $seg2 === 'persetujuan-krs') ? 'active' : '' ?>">
                                    <a href="<?= base_url('dosen/persetujuan-krs') ?>" class="waves-effect waves-dark" style="position: relative;" title="Persetujuan KRS">
                                        <span class="pcoded-micon"><i class="fa fa-check-square-o"></i></span>
                                        <span class="pcoded-mtext">Persetujuan KRS</span>
                                        <?php if ($dosen_pending_krs_count > 0): ?>
                                            <span class="badge badge-warning text-dark sidebar-badge-notify"><?= $dosen_pending_krs_count ?></span>
                                        <?php endif; ?>
                                        <span class="pcoded-mcaret"></span>
                                    </a>
                                </li>
                                <li class="<?= ($seg1 === 'dosen' && $seg2 === 'khs') ? 'active' : '' ?>"><a href="<?= base_url('dosen/khs') ?>" class="waves-effect waves-dark"><span class="pcoded-micon"><i class="fa fa-file-text-o"></i></span><span class="pcoded-mtext">KHS Mahasiswa</span><span class="pcoded-mcaret"></span></a></li>
                                <li class="<?= (($seg1 === 'akademik' && $seg2 === 'transkrip') || ($seg1 === 'mahasiswa' && $seg2 === 'capaian') || ($seg1 === 'dosen' && $seg2 === 'transkrip')) ? 'active' : '' ?>"><a href="<?= base_url('akademik/transkrip') ?>" class="waves-effect waves-dark"><span class="pcoded-micon"><i class="fa fa-graduation-cap text-blue-600"></i></span><span class="pcoded-mtext font-bold">Transkrip Mahasiswa</span><span class="pcoded-mcaret"></span></a></li>
                                <li class="<?= ($seg1 === 'dosen' && $seg2 === 'akademik') ? 'active' : '' ?>"><a href="<?= base_url('dosen/akademik') ?>" class="waves-effect waves-dark"><span class="pcoded-micon"><i class="fa fa-graduation-cap"></i></span><span class="pcoded-mtext">Akademik</span><span class="pcoded-mcaret"></span></a></li>
                                <li class="<?= ($seg1 === 'dosen' && $seg2 === 'perkuliahan') ? 'active' : '' ?>"><a href="<?= base_url('dosen/perkuliahan') ?>" class="waves-effect waves-dark"><span class="pcoded-micon"><i class="fa fa-book"></i></span><span class="pcoded-mtext">Perkuliahan</span><span class="pcoded-mcaret"></span></a></li>
                                <li class="<?= (($seg1 === 'dosen' && $seg2 === 'profil') || $seg1 === 'profil') ? 'active' : '' ?>"><a href="<?= base_url('dosen/profil') ?>" class="waves-effect waves-dark"><span class="pcoded-micon"><i class="fa fa-user"></i></span><span class="pcoded-mtext">Profile</span><span class="pcoded-mcaret"></span></a></li>

                                  <?php elseif ($current_role === 3): ?>
                                <!-- =============================================
                                      MENU KHUSUS MAHASISWA (role 3)
                                ============================================= -->

                                <li class="<?= ($seg1 == 'kuisioner') ? 'active' : '' ?>">
                                    <a href="<?= base_url('kuisioner') ?>" class="waves-effect waves-dark">
                                        <span class="pcoded-micon">
                                            <svg viewBox="0 0 512 512" width="18" height="18" fill="currentColor">
                                                <path d="M504.3 273.6L378.8 32c-9.9-17.1-31.8-23-48.9-13.1L217.3 83.5l140.7 243.6 133.2-76.9c9.4-5.4 15.6-15.2 13.1-26.6zM294.1 320L153.4 76.4 32.6 146.1c-17.1 9.9-23 31.8-13.1 48.9l125.5 217.4c6.2 10.7 17.6 17.3 29.9 17.3h33.8v-67.7c0-23.2 18.8-42 42-42h43.4zm-14.4 72c0-13.3-10.7-24-24-24s-24 10.7-24 24 10.7 24 24 24 24-10.7 24-24zm196.3 34H336v-34h140c11 0 20-9 20-20v-30c0-11-9-20-20-20H320c-11 0-20 9-20 20v118c0 25.4 20.6 46 46 46h130c11 0 20-9 20-20v-40c0-11-9-20-20-20z"/>
                                            </svg>
                                        </span>
                                        <span class="pcoded-mtext">Kuisioner</span>
                                        <span class="pcoded-mcaret"></span>
                                    </a>
                                </li>

                                <!-- Mahasiswa: link langsung ke halaman keuangan -->
                                <li class="<?= ($seg1 == 'keuangan') ? 'active' : '' ?>">
                                    <a href="<?= base_url('keuangan') ?>" class="waves-effect waves-dark">
                                        <span class="pcoded-micon"><i class="fa fa-money"></i></span>
                                        <span class="pcoded-mtext">Keuangan</span>
                                        <span class="pcoded-mcaret"></span>
                                    </a>
                                </li>

                                <li class="<?= ($seg1 == 'kehadiran' || ($seg1 == 'akademik' && $seg2 == 'kehadiran')) ? 'active' : '' ?>">
                                    <a href="<?= base_url('kehadiran') ?>" class="waves-effect waves-dark">
                                        <span class="pcoded-micon"><i class="fa fa-bell"></i></span>
                                        <span class="pcoded-mtext">Kehadiran Kuliah</span>
                                        <span class="pcoded-mcaret"></span>
                                    </a>
                                </li>
                                <li class="<?= ($seg1 == 'mahasiswa' && $seg2 == 'perpustakaan') ? 'active' : '' ?>">
                                    <a href="<?= base_url('mahasiswa/perpustakaan') ?>" class="waves-effect waves-dark">
                                        <span class="pcoded-micon"><i class="fa fa-book"></i></span>
                                        <span class="pcoded-mtext">Perpustakaan</span>
                                        <span class="pcoded-mcaret"></span>
                                    </a>
                                </li>
                                <li class="pcoded-hasmenu <?= ($seg1 == 'akademik' && $seg2 != 'kehadiran') ? 'pcoded-trigger active' : '' ?>">
                                    <a href="javascript:void(0)" class="waves-effect waves-dark">
                                        <span class="pcoded-micon"><i class="fa fa-id-badge"></i></span>
                                        <span class="pcoded-mtext">Akademik</span>
                                        <span class="pcoded-mcaret"></span>
                                    </a>
                                    <ul class="pcoded-submenu">
                                        <li class="<?= ($seg1 == 'akademik' && $seg2 == 'jadwal') ? 'active' : '' ?>">
                                            <a href="<?= base_url('akademik/jadwal') ?>" class="waves-effect waves-dark">
                                                <span class="pcoded-micon"><i class="fa fa-calendar-check-o"></i></span>
                                                <span class="pcoded-mtext">Jadwal</span>
                                                <span class="pcoded-mcaret"></span>
                                            </a>
                                        </li>
                                        <li class="<?= ($seg1 == 'akademik' && $seg2 == 'nilai') ? 'active' : '' ?>">
                                            <a href="<?= base_url('akademik/nilai') ?>" class="waves-effect waves-dark">
                                                <span class="pcoded-micon"><i class="fa fa-star-half-o"></i></span>
                                                <span class="pcoded-mtext">Nilai</span>
                                                <span class="pcoded-mcaret"></span>
                                            </a>
                                        </li>
                                        <li class="<?= ($seg1 == 'akademik' && $seg2 == 'khs') ? 'active' : '' ?>">
                                            <a href="<?= base_url('akademik/khs') ?>" class="waves-effect waves-dark">
                                                <span class="pcoded-micon"><i class="fa fa-file-text-o"></i></span>
                                                <span class="pcoded-mtext">KHS</span>
                                                <span class="pcoded-mcaret"></span>
                                            </a>
                                        </li>
                                        <li class="<?= ($seg1 == 'akademik' && $seg2 == 'transkrip') ? 'active' : '' ?>">
                                            <a href="<?= base_url('akademik/transkrip') ?>" class="waves-effect waves-dark">
                                                <span class="pcoded-micon"><i class="fa fa-graduation-cap"></i></span>
                                                <span class="pcoded-mtext">Transkrip</span>
                                                <span class="pcoded-mcaret"></span>
                                            </a>
                                        </li>
                                        <li class="<?= ($seg1 == 'mahasiswa' && $seg2 == 'capaian') ? 'active' : '' ?>">
                                            <a href="<?= base_url('mahasiswa/capaian') ?>" class="waves-effect waves-dark">
                                                <span class="pcoded-micon"><i class="fa fa-pie-chart text-indigo-600"></i></span>
                                                <span class="pcoded-mtext font-bold">Portofolio CPL &amp; SKPI</span>
                                                <span class="pcoded-mcaret"></span>
                                            </a>
                                        </li>
                                        <li class="<?= ($seg1 == 'akademik' && $seg2 == 'kurikulum') ? 'active' : '' ?>">
                                            <a href="<?= base_url('akademik/kurikulum') ?>" class="waves-effect waves-dark">
                                                <span class="pcoded-micon"><i class="fa fa-sitemap"></i></span>
                                                <span class="pcoded-mtext">Kurikulum</span>
                                                <span class="pcoded-mcaret"></span>
                                            </a>
                                        </li>
                                        <li class="<?= ($seg1 == 'akademik' && $seg2 == 'matakuliah') ? 'active' : '' ?>">
                                            <a href="<?= base_url('akademik/matakuliah') ?>" class="waves-effect waves-dark">
                                                <span class="pcoded-micon"><i class="fa fa-book"></i></span>
                                                <span class="pcoded-mtext">Matakuliah</span>
                                                <span class="pcoded-mcaret"></span>
                                            </a>
                                        </li>
                                        <li class="<?= ($seg1 == 'akademik' && $seg2 == 'kalender') ? 'active' : '' ?>">
                                            <a href="<?= base_url('akademik/kalender') ?>" class="waves-effect waves-dark">
                                                <span class="pcoded-micon"><i class="fa fa-calendar"></i></span>
                                                <span class="pcoded-mtext">Kalender</span>
                                                <span class="pcoded-mcaret"></span>
                                            </a>
                                        </li>
                                    </ul>
                                </li>
                                <li class="pcoded-hasmenu <?= ($seg1 == 'perwalian') ? 'pcoded-trigger active' : '' ?>">
                                    <a href="javascript:void(0)" class="waves-effect waves-dark">
                                        <span class="pcoded-micon"><i class="fa fa-th-large"></i></span>
                                        <span class="pcoded-mtext">KRS dan Perwalian</span>
                                        <span class="pcoded-mcaret"></span>
                                    </a>
                                    <ul class="pcoded-submenu">
                                        <li class="<?= ($seg1 == 'perwalian' && $seg2 == 'ambil-matakuliah') ? 'active' : '' ?>">
                                            <a href="<?= base_url('perwalian/ambil-matakuliah') ?>" class="waves-effect waves-dark">
                                                <span class="pcoded-micon"><i class="fa fa-plus-circle"></i></span>
                                                <span class="pcoded-mtext">Ambil Matakuliah</span>
                                                <span class="pcoded-mcaret"></span>
                                            </a>
                                        </li>
                                        <li class="<?= ($seg1 == 'perwalian' && $seg2 == 'frs') ? 'active' : '' ?>">
                                            <a href="<?= base_url('perwalian/frs') ?>" class="waves-effect waves-dark">
                                                <span class="pcoded-micon"><i class="fa fa-list-alt"></i></span>
                                                <span class="pcoded-mtext">FRS</span>
                                                <span class="pcoded-mcaret"></span>
                                            </a>
                                        </li>
                                    </ul>
                                </li>
                                <li class="<?= ($seg1 == 'merdeka-belajar') ? 'active' : '' ?>">
                                    <a href="<?= base_url('merdeka-belajar') ?>" class="waves-effect waves-dark">
                                        <span class="pcoded-micon"><i class="fa fa-plane"></i></span>
                                        <span class="pcoded-mtext">Merdeka Belajar</span>
                                        <span class="pcoded-mcaret"></span>
                                    </a>
                                </li>
                                <li class="<?= ($seg1 == 'skpi') ? 'active' : '' ?>">
                                    <a href="<?= base_url('skpi') ?>" class="waves-effect waves-dark">
                                        <span class="pcoded-micon"><i class="fa fa-file-text-o"></i></span>
                                        <span class="pcoded-mtext">Pengajuan SKPI</span>
                                        <span class="pcoded-mcaret"></span>
                                    </a>
                                </li>
                                <li class="<?= ($seg1 == 'verifikasi') ? 'active' : '' ?>">
                                    <a href="<?= base_url('verifikasi') ?>" class="waves-effect waves-dark">
                                        <span class="pcoded-micon"><i class="fa fa-check-square"></i></span>
                                        <span class="pcoded-mtext">Verifikasi Ijazah</span>
                                        <span class="pcoded-mcaret"></span>
                                    </a>
                                </li>
                                <li class="pcoded-hasmenu <?= ($seg1 == 'pengaturan' || $seg1 == 'profil') ? 'pcoded-trigger active' : '' ?>">
                                    <a href="javascript:void(0)" class="waves-effect waves-dark">
                                        <span class="pcoded-micon"><i class="fa fa-cogs"></i></span>
                                        <span class="pcoded-mtext">Pengaturan</span>
                                        <span class="pcoded-mcaret"></span>
                                    </a>
                                    <ul class="pcoded-submenu">
                                        <li class="<?= ($seg1 == 'profil' || ($seg1 == 'pengaturan' && $seg2 == 'profil')) ? 'active' : '' ?>">
                                            <a href="<?= base_url('profil') ?>" class="waves-effect waves-dark">
                                                <span class="pcoded-micon"><i class="fa fa-user-circle-o"></i></span>
                                                <span class="pcoded-mtext">Profil</span>
                                                <span class="pcoded-mcaret"></span>
                                            </a>
                                        </li>
                                        <li class="<?= ($seg1 == 'pengaturan' && $seg2 == 'ubah-password') ? 'active' : '' ?>">
                                            <a href="<?= base_url('profil#card-password') ?>" class="waves-effect waves-dark">
                                                <span class="pcoded-micon"><i class="fa fa-key"></i></span>
                                                <span class="pcoded-mtext">Ubah Password</span>
                                                <span class="pcoded-mcaret"></span>
                                            </a>
                                        </li>
                                    </ul>
                                </li>

                                <?php endif; // end else (non-admin-keuangan) ?>

                            </ul>
                        </div>
                    </nav>
