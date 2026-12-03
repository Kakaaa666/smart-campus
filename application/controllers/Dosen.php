<?php
defined('BASEPATH') OR exit('No direct script access allowed');

require_once APPPATH . 'core/MY_Role_Controller.php';

class Dosen extends MY_Role_Controller
{
    protected $allowed_roles = [1, 4];

    public function __construct()
    {
        parent::__construct();
        $this->load->helper(['form', 'url']);
        $this->load->model('shared/M_akademik', 'M_akademik');
        $this->load->model('mahasiswa/M_keuangan_mahasiswa', 'M_keuangan');
        $this->load->model('M_obe');
    }

    public function index()
    {
        $lecturer_id = (int)$this->session->userdata('id');
        $user_role = (int)$this->session->userdata('role');
        $is_admin = in_array($user_role, [1, 2], true);
        $is_kaprodi = ((int)$this->session->userdata('is_kaprodi') === 1);

        if (!$is_kaprodi && $user_role === 4 && $lecturer_id > 0) {
            $uRow = $this->db->select('is_kaprodi, prodi, prodi_id, nama_lengkap')->where('id', $lecturer_id)->get('akun_biro')->row();
            if ($uRow && ((int)$uRow->is_kaprodi === 1 || stripos((string)$uRow->nama_lengkap, 'kaprodi') !== false)) {
                $is_kaprodi = true;
                $this->session->set_userdata('is_kaprodi', 1);
                if (!empty($uRow->prodi)) {
                    $this->session->set_userdata('prodi', $uRow->prodi);
                }
                if (!empty($uRow->prodi_id)) {
                    $this->session->set_userdata('prodi_id', (int)$uRow->prodi_id);
                }
            }
        }

        $user_prodi = $this->session->userdata('prodi') ?: 'Teknik Informatika';
        $prodi_id = (int)$this->session->userdata('prodi_id');
        if ($prodi_id <= 0) {
            $prodi_row = $this->db->like('nama_prodi', $user_prodi)->get('prodi')->row();
            $prodi_id = $prodi_row ? (int)$prodi_row->id : 1;
        }

        // Jika Dosen (bukan admin), statistik KRS hanya untuk mahasiswa bimbingannya sendiri
        $target_id = $is_admin ? 0 : $lecturer_id;
        $stats = $this->M_akademik->get_krs_validation_stats($target_id);

        // Statistik khusus Kaprodi untuk ringkasan OBE & Plotting Prodi
        $kaprodi_stats = null;
        if ($is_kaprodi) {
            $profil_list = $this->M_obe->get_profil_lulusan($prodi_id);
            $cpl_matrix = $this->M_obe->get_cpl_mk_matrix_data($prodi_id);
            $cpls_list = $cpl_matrix['cpls'] ?? [];
            $cpl_valid_100 = 0;
            foreach ($cpls_list as $c) {
                if (!empty($c->is_valid_100)) {
                    $cpl_valid_100++;
                }
            }

            $lecturers = $this->M_obe->get_prodi_lecturers($prodi_id, $user_prodi);
            $assignments = $this->M_obe->get_prodi_course_assignments($prodi_id);
            $rps_published = 0;
            $kelas_with_cpl = 0;
            foreach ($assignments as $asg) {
                if (!empty($asg->is_rps_published)) {
                    $rps_published++;
                }
                if ((int)($asg->total_cpl ?? 0) > 0) {
                    $kelas_with_cpl++;
                }
            }

            $total_mhs_prodi = (int)$this->db->like('prodi', $user_prodi)
                                             ->where('deleted_at IS NULL', null, false)
                                             ->count_all_results('akun_mahasiswa');

            $kaprodi_stats = [
                'total_profil'       => count($profil_list),
                'total_cpl'          => count($cpls_list),
                'cpl_valid_100'      => $cpl_valid_100,
                'total_dosen'        => count($lecturers),
                'total_kelas'        => count($assignments),
                'kelas_with_cpl'     => $kelas_with_cpl,
                'rps_published'      => $rps_published,
                'rps_draft'          => max(0, count($assignments) - $rps_published),
                'total_mhs_prodi'    => $total_mhs_prodi,
            ];
        }

        $data = [
            'title'             => ($is_kaprodi ? 'Dashboard Kaprodi' : 'Dashboard Dosen') . ' - Smart Campus',
            'page_title'        => $is_kaprodi ? 'Dashboard Ketua Program Studi' : 'Dashboard Dosen',
            'page_desc'         => $is_kaprodi
                                    ? 'Pusat kendali kurikulum OBE, pemetaan CPL–MK (IRM), plotting dosen pengampu, dan evaluasi capaian Program Studi ' . $user_prodi . '.'
                                    : 'Pusat pengelolaan rencana studi mahasiswa bimbingan (KRS), perkuliahan, dan penilaian akademik.',
            'card_subtitle'     => $is_kaprodi ? ('Ketua Program Studi ' . $user_prodi) : 'Dosen Wali',
            'stats'             => $stats,
            'kaprodi_stats'     => $kaprodi_stats,
            'pending_krs_count' => $stats['pending'],
            'academic_period'   => $this->M_akademik->get_active_period(),
            'is_admin'          => $is_admin,
            'is_kaprodi'        => $is_kaprodi,
            'user_prodi'        => $user_prodi,
            'prodi_id'          => $prodi_id,
        ];
        $this->load->view('templates/header', $data);
        $this->load->view('templates/topbar', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('akademik/dosen_dashboard', $data);
        $this->load->view('templates/footer', $data);
    }

    public function isi_nilai()
    {
        $this->nilai();
    }

    public function revisi_nilai()
    {
        $this->render_module('Revisi Nilai', 'Ajukan dan pantau revisi nilai mahasiswa.', 'Akademik');
    }

    /**
     * Integrasi Modul Outcome-Based Education (OBE) Fase 2: Desain Pembelajaran & RPS
     */
    public function rps($action = 'index', $param1 = null, $param2 = null, $param3 = null)
    {
        if ($action === 'detail') {
            return $this->rps_detail($param1);
        } elseif ($action === 'save_cpmk') {
            return $this->rps_save_cpmk();
        } elseif ($action === 'delete_cpmk') {
            return $this->rps_delete_cpmk($param1, $param2);
        } elseif ($action === 'save_sub_cpmk') {
            return $this->rps_save_sub_cpmk();
        } elseif ($action === 'delete_sub_cpmk') {
            return $this->rps_delete_sub_cpmk($param1, $param2);
        } elseif ($action === 'publish') {
            return $this->rps_publish($param1);
        }

        // Halaman Utama: Daftar Mata Kuliah & Status RPS OBE
        $user_id = (int)$this->session->userdata('id');
        $user_role = (int)$this->session->userdata('role');
        $is_superadmin = ($user_role === 1);
        $is_kaprodi = ((int)$this->session->userdata('is_kaprodi') === 1);
        $user_prodi = $this->session->userdata('prodi') ?: 'Teknik Informatika';

        $courses = $this->M_obe->get_dosen_rps_courses($user_id, $user_prodi, $is_superadmin, $is_kaprodi);
        $published_count = count(array_filter($courses, function($c) { return isset($c->status) && $c->status === 'PUBLISHED'; }));
        $draft_count = count($courses) - $published_count;

        $data = [
            'title'           => 'Desain Pembelajaran & RPS OBE - Smart Campus',
            'page_title'      => 'Desain Pembelajaran & RPS OBE',
            'page_desc'       => 'Pengelolaan Rencana Pembelajaran Semester (RPS), turunan CPMK & Sub-CPMK berbasis Outcome-Based Education.',
            'card_subtitle'   => $is_kaprodi ? 'Ketua Program Studi ' . $user_prodi : 'Dosen Pengampu',
            'courses'         => $courses,
            'total_mk'        => count($courses),
            'published_count' => $published_count,
            'draft_count'     => $draft_count,
            'is_superadmin'   => $is_superadmin,
            'is_kaprodi'      => $is_kaprodi,
        ];

        $this->load->view('templates/header', $data);
        $this->load->view('templates/topbar', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('dosen/rps/index', $data);
        $this->load->view('templates/footer', $data);
    }

    /**
     * Editor RPS untuk Mata Kuliah Spesifik
     */
    public function rps_detail($mata_kuliah_id)
    {
        $mata_kuliah_id = (int)$mata_kuliah_id;
        $user_prodi = $this->session->userdata('prodi') ?: null;
        $user_prodi_id = (int)$this->session->userdata('prodi_id') ?: null;
        if (empty($user_prodi) && empty($user_prodi_id)) {
            $uid = (int)$this->session->userdata('id');
            if ($uid > 0) {
                $uRow = $this->db->select('prodi, prodi_id')->where('id', $uid)->get('akun_biro')->row();
                if ($uRow) {
                    if (!empty($uRow->prodi)) {
                        $user_prodi = $uRow->prodi;
                        $this->session->set_userdata('prodi', $user_prodi);
                    }
                    if (!empty($uRow->prodi_id)) {
                        $user_prodi_id = (int)$uRow->prodi_id;
                        $this->session->set_userdata('prodi_id', $user_prodi_id);
                    }
                }
            }
        }
        $rps_data = $this->M_obe->get_rps_mk($mata_kuliah_id, $user_prodi, $user_prodi_id);

        if (!$rps_data || !$rps_data['mata_kuliah']) {
            show_error('Mata kuliah tidak ditemukan.', 404);
            return;
        }

        $mk = $rps_data['mata_kuliah'];

        $data = [
            'title'             => 'RPS: ' . $mk->nama . ' - Smart Campus',
            'page_title'        => 'Rencana Pembelajaran Semester (RPS)',
            'page_desc'         => 'Desain pembelajaran dan pemetaan CPL -> CPMK -> Sub-CPMK (Total Bobot Wajib 100%).',
            'card_subtitle'     => $mk->kode . ' - ' . $mk->nama,
            'mk'                => $mk,
            'cpls'              => $rps_data['cpls'],
            'prodi_cpls'        => $rps_data['prodi_cpls'],
            'cpmks'             => $rps_data['cpmks'],
            'sub_cpmks'         => $rps_data['sub_cpmks'],
            'sub_flat'          => $rps_data['sub_flat'],
            'matriks_16'        => $rps_data['matriks_16'],
            'total_bobot_nilai' => $rps_data['total_bobot_nilai'],
            'is_valid_100'      => $rps_data['is_valid_100'],
            'rps_status'        => $rps_data['rps_status'],
            'status_publikasi'  => $rps_data['status_publikasi'],
        ];

        $this->load->view('templates/header', $data);
        $this->load->view('templates/topbar', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('dosen/rps/detail', $data);
        $this->load->view('templates/footer', $data);
    }

    /**
     * Simpan / Edit CPMK di modul RPS
     */
    public function rps_save_cpmk()
    {
        $mk_id      = (int)($this->input->post('mata_kuliah_id') ?: $this->input->post('mk_id'));
        $cpmk_id    = $this->input->post('id');
        $cpl_id     = (int)$this->input->post('cpl_id');
        $cpl_mk_id  = (int)$this->input->post('cpl_mk_id');
        $kode_cpmk  = trim((string)$this->input->post('kode_cpmk', TRUE));
        $deskripsi  = trim((string)$this->input->post('deskripsi', TRUE));

        if ($cpl_id > 0 && $mk_id > 0) {
            $cpl_mk_id = $this->M_obe->ensure_cpl_mk_link($cpl_id, $mk_id);
        }

        if ($mk_id <= 0 || empty($kode_cpmk) || empty($deskripsi) || $cpl_mk_id <= 0) {
            $this->session->set_flashdata('error', 'Semua field CPMK wajib diisi dan harus terhubung ke salah satu CPL Prodi.');
            redirect('dosen/rps/detail/' . $mk_id);
            return;
        }

        $data = [
            'cpl_mk_id'      => $cpl_mk_id,
            'mata_kuliah_id' => $mk_id,
            'mk_id'          => $mk_id,
            'kode_cpmk'      => $kode_cpmk,
            'deskripsi'      => $deskripsi
        ];

        $this->M_obe->save_cpmk_obe($data, $cpmk_id ?: null);
        $this->session->set_flashdata('success', 'CPMK (' . $kode_cpmk . ') berhasil disimpan.');
        redirect('dosen/rps/detail/' . $mk_id);
    }

    /**
     * Hapus CPMK di modul RPS
     */
    public function rps_delete_cpmk($cpmk_id, $mk_id)
    {
        $this->M_obe->delete_cpmk_obe((int)$cpmk_id);
        $this->M_obe->sync_rps_status_bobot((int)$mk_id);
        $this->session->set_flashdata('success', 'CPMK beserta seluruh Sub-CPMK turunannya berhasil dihapus.');
        redirect('dosen/rps/detail/' . (int)$mk_id);
    }

    /**
     * Simpan / Edit Sub-CPMK di modul RPS (mendukung multi-pertemuan 1-16)
     */
    public function rps_save_sub_cpmk()
    {
        $mk_id              = (int)($this->input->post('mata_kuliah_id') ?: $this->input->post('mk_id'));
        $cpmk_id            = (int)$this->input->post('cpmk_id');
        $sub_id             = $this->input->post('id');
        $kode_sub           = trim((string)($this->input->post('kode_sub', TRUE) ?: $this->input->post('kode_sub_cpmk', TRUE)));
        $deskripsi          = trim((string)$this->input->post('deskripsi', TRUE));
        $pertemuan_post     = $this->input->post('pertemuan_list');
        $pertemuan_raw      = !empty($pertemuan_post)
                                ? $pertemuan_post
                                : ($this->input->post('pertemuan_ke', TRUE) ?: $this->input->post('minggu_pertemuan', TRUE));
        $pertemuan_nums     = M_obe::parse_pertemuan_list($pertemuan_raw);
        $pertemuan_ke       = M_obe::format_pertemuan_label($pertemuan_nums);
        $instrumen_evaluasi = trim((string)($this->input->post('instrumen_evaluasi', TRUE) ?: $this->input->post('bentuk_evaluasi', TRUE)));
        $bobot_nilai        = (float)$this->input->post('bobot_nilai');

        if ($cpmk_id <= 0 || empty($kode_sub) || empty($deskripsi) || empty($pertemuan_nums) || $bobot_nilai <= 0) {
            $this->session->set_flashdata('error', 'Semua field Sub-CPMK wajib diisi, pilih minimal 1 pertemuan (1–16), dan bobot nilai harus lebih dari 0%.');
            redirect('dosen/rps/detail/' . $mk_id);
            return;
        }

        $data = [
            'cpmk_id'            => $cpmk_id,
            'kode_sub'           => $kode_sub,
            'kode_sub_cpmk'      => $kode_sub,
            'deskripsi'          => $deskripsi,
            'pertemuan_ke'       => $pertemuan_ke,
            'minggu_pertemuan'   => $pertemuan_ke,
            'instrumen_evaluasi' => $instrumen_evaluasi,
            'bentuk_evaluasi'    => $instrumen_evaluasi,
            'bobot_nilai'        => $bobot_nilai
        ];

        $this->M_obe->save_sub_cpmk_obe($data, $sub_id ?: null);
        $this->session->set_flashdata('success', 'Sub-CPMK (' . $kode_sub . ' • ' . $pertemuan_ke . ') berhasil disimpan.');
        redirect('dosen/rps/detail/' . $mk_id);
    }

    /**
     * Hapus Sub-CPMK di modul RPS
     */
    public function rps_delete_sub_cpmk($sub_id, $mk_id)
    {
        $this->M_obe->delete_sub_cpmk_obe((int)$sub_id);
        $this->session->set_flashdata('success', 'Sub-CPMK berhasil dihapus.');
        redirect('dosen/rps/detail/' . (int)$mk_id);
    }

    /**
     * Publikasikan RPS (Wajib Total Bobot Tepat 100%)
     */
    public function rps_publish($mata_kuliah_id)
    {
        $user_id = (int)$this->session->userdata('id');
        $result = $this->M_obe->publish_rps_obe((int)$mata_kuliah_id, $user_id);

        if ($result['success']) {
            $this->session->set_flashdata('success', $result['message']);
        } else {
            $this->session->set_flashdata('error', $result['message']);
        }

        redirect('dosen/rps/detail/' . (int)$mata_kuliah_id);
    }

    /**
     * Integrasi Modul Outcome-Based Education (OBE) Dosen
     */
    public function nilai($action = 'index', $param1 = null, $param2 = null)
    {
        if ($action === 'setup_cpmk') {
            return $this->setup_cpmk($param1);
        } elseif ($action === 'save_cpmk') {
            return $this->save_cpmk();
        } elseif ($action === 'delete_cpmk') {
            return $this->delete_cpmk($param1, $param2);
        } elseif ($action === 'save_komponen') {
            return $this->save_komponen();
        } elseif ($action === 'matriks') {
            return $this->matriks($param1);
        } elseif ($action === 'save_matriks') {
            return $this->save_matriks();
        } elseif ($action === 'evaluasi') {
            return $this->evaluasi($param1);
        } elseif ($action === 'save_evaluasi') {
            return $this->save_evaluasi();
        }

        $user_id = (int)$this->session->userdata('id');
        $user_role = (int)$this->session->userdata('role');
        $is_superadmin = ($user_role === 1);
        $is_kaprodi = ((int)$this->session->userdata('is_kaprodi') === 1);

        // Pastikan deteksi kaprodi akurat jika session belum ter-refresh
        if (!$is_kaprodi && $user_role === 4 && $user_id > 0) {
            $user_row = $this->db->select('is_kaprodi, prodi, nama_lengkap')->where('id', $user_id)->get('akun_biro')->row();
            if ($user_row && ((int)$user_row->is_kaprodi === 1 || stripos($user_row->nama_lengkap, 'kaprodi') !== false)) {
                $is_kaprodi = true;
                $this->session->set_userdata('is_kaprodi', 1);
                if (!empty($user_row->prodi)) {
                    $this->session->set_userdata('prodi', $user_row->prodi);
                }
            }
        }
        $user_prodi = $this->session->userdata('prodi') ?: 'Teknik Informatika';

        $req_dosen_id = $this->input->get('dosen_id');
        $tahun = $this->input->get('tahun', TRUE);
        $semester = $this->input->get('semester', TRUE);

        if ($is_superadmin) {
            $dosen_id = ($req_dosen_id !== null && $req_dosen_id !== '' && $req_dosen_id !== '0') ? (int)$req_dosen_id : 0;
            $filter_prodi = $this->input->get('prodi', TRUE) ?: null;
            $all_lecturers = $this->db->where('role', 4)->order_by('nama_lengkap', 'ASC')->get('akun_biro')->result();
        } elseif ($is_kaprodi) {
            // Kaprodi: Sebagai Ketua Program Studi, default adalah mengawasi seluruh kelas Program Studi
            if ($req_dosen_id !== null && $req_dosen_id !== '' && (int)$req_dosen_id > 0) {
                $dosen_id = (int)$req_dosen_id;
                $filter_prodi = null;
            } else {
                $dosen_id = 0; // Seluruh kelas prodi
                $filter_prodi = $user_prodi;
            }
            $all_lecturers = $this->db->where('role', 4)
                                      ->group_start()
                                          ->like('prodi', $user_prodi)
                                          ->or_where('fakultas', 'Fakultas Teknologi Informasi')
                                          ->or_where('is_kaprodi', 1)
                                      ->group_end()
                                      ->order_by('nama_lengkap', 'ASC')
                                      ->get('akun_biro')->result();
        } else {
            // Dosen pengampu reguler (hanya bertanggung jawab atas kelas yang diampu sendiri)
            $dosen_id = $user_id;
            $filter_prodi = null;
            $all_lecturers = [];
        }

        $classes = $this->M_obe->get_dosen_classes($dosen_id, $tahun, $semester, $filter_prodi);

        if (empty($classes) && $dosen_id > 0 && !$is_superadmin && !$is_kaprodi) {
            $classes = $this->M_obe->get_dosen_classes(0, $tahun, $semester, $user_prodi);
        }

        $data = [
            'title'          => ($is_kaprodi ? 'Monitoring & ' : '') . 'Penilaian Akademik & OBE - Smart Campus',
            'page_title'     => $is_kaprodi ? 'Monitoring & Penilaian OBE Program Studi' : 'Penilaian Akademik & OBE',
            'page_desc'      => $is_kaprodi 
                                ? 'Pengawasan instrumen asesmen CPMK, konfigurasi bobot 100%, dan penilaian mahasiswa di Program Studi ' . $user_prodi . '.' 
                                : 'Pengelolaan instrumen asesmen CPMK berbasis Outcome-Based Education dan penilaian mahasiswa yang diampu.',
            'card_subtitle'  => $is_kaprodi ? 'Ketua Program Studi ' . $user_prodi : 'Dosen Pengampu',
            'classes'        => $classes,
            'dosen_id'       => $dosen_id,
            'user_id'        => $user_id,
            'is_superadmin'  => $is_superadmin,
            'is_kaprodi'     => $is_kaprodi,
            'user_prodi'     => $user_prodi,
            'all_lecturers'  => $all_lecturers,
            'filter_tahun'   => $tahun,
            'filter_semester'=> $semester,
            'filter_prodi'   => $filter_prodi,
        ];

        $this->load->view('templates/header', $data);
        $this->load->view('templates/topbar', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('dosen/nilai/index', $data);
        $this->load->view('templates/footer', $data);
    }

    public function setup_cpmk($penawaran_id)
    {
        $is_superadmin = ((int)$this->session->userdata('role') === 1);
        $is_kaprodi = ((int)$this->session->userdata('is_kaprodi') === 1);
        $dosen_id = ($is_superadmin || $is_kaprodi) ? 0 : (int)$this->session->userdata('id');
        $course = $this->M_obe->get_class_detail((int)$penawaran_id, $dosen_id);

        if (!$course) {
            show_error('Kelas perkuliahan tidak ditemukan atau Anda tidak memiliki hak akses ke kelas ini.', 404);
            return;
        }

        $cpmks = $this->M_obe->get_cpmks_by_penawaran($course->id);
        $komponens = $this->M_obe->get_komponen_penilaian($course->id);

        $prodi = $this->db->like('nama_prodi', $course->prodi)->get('prodi')->row();
        $prodi_id = $prodi ? $prodi->id : 1;
        $available_cpls = $this->M_obe->get_cpls_by_prodi($prodi_id);

        $total_bobot = 0.0;
        foreach ($komponens as $k) {
            $total_bobot += (float)$k->bobot_persen;
        }

        $data = [
            'title'          => 'Setup CPMK & Asesmen - ' . $course->nama_mk,
            'page_title'     => 'Setup CPMK & Instrumen Asesmen',
            'page_desc'      => 'Pengaturan Capaian Pembelajaran Mata Kuliah dan distribusi bobot asesmen (wajib total 100%).',
            'card_subtitle'  => $course->kode_mk . ' - ' . $course->nama_mk . ' (Kelas ' . $course->kelas . ')',
            'course'         => $course,
            'cpmks'          => $cpmks,
            'komponens'      => $komponens,
            'available_cpls' => $available_cpls,
            'total_bobot'    => $total_bobot,
            'is_valid_100'   => (abs($total_bobot - 100.00) <= 0.01)
        ];

        $this->load->view('templates/header', $data);
        $this->load->view('templates/topbar', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('dosen/nilai/setup_cpmk', $data);
        $this->load->view('templates/footer', $data);
    }

    public function save_cpmk()
    {
        $penawaran_id = (int)$this->input->post('penawaran_id');
        $cpmk_id      = $this->input->post('cpmk_id');
        $kode_cpmk    = $this->input->post('kode_cpmk', TRUE);
        $deskripsi    = $this->input->post('deskripsi', TRUE);
        $cpl_ids      = $this->input->post('cpl_ids');

        if (empty($kode_cpmk) || empty($deskripsi)) {
            $this->session->set_flashdata('error', 'Kode CPMK dan Deskripsi wajib diisi.');
            redirect('dosen/nilai/setup_cpmk/' . $penawaran_id);
            return;
        }

        $this->M_obe->save_cpmk_item($penawaran_id, $kode_cpmk, $deskripsi, (array)$cpl_ids, $cpmk_id);
        $this->session->set_flashdata('success', 'CPMK berhasil disimpan.');
        redirect('dosen/nilai/setup_cpmk/' . $penawaran_id);
    }

    public function delete_cpmk($cpmk_id, $penawaran_id)
    {
        $this->M_obe->delete_cpmk_item((int)$cpmk_id, (int)$penawaran_id);
        $this->session->set_flashdata('success', 'CPMK beserta komponen terkait berhasil dihapus.');
        redirect('dosen/nilai/setup_cpmk/' . $penawaran_id);
    }

    public function save_komponen()
    {
        $penawaran_id = (int)$this->input->post('penawaran_id');
        $names  = $this->input->post('nama_asesmen');
        $cpmks  = $this->input->post('cpmk_id');
        $bobots = $this->input->post('bobot_persen');
        $ids    = $this->input->post('komponen_id');

        if (empty($names) || !is_array($names)) {
            $this->session->set_flashdata('error', 'Minimal harus ada 1 komponen penilaian.');
            redirect('dosen/nilai/setup_cpmk/' . $penawaran_id);
            return;
        }

        $components = [];
        for ($i = 0; $i < count($names); $i++) {
            $nama = trim($names[$i] ?? '');
            $cpmk = (int)($cpmks[$i] ?? 0);
            $bbt  = (float)($bobots[$i] ?? 0);
            $id   = !empty($ids[$i]) ? (int)$ids[$i] : null;

            if ($nama !== '' && $cpmk > 0) {
                $components[] = [
                    'id'           => $id,
                    'cpmk_id'      => $cpmk,
                    'nama_asesmen' => $nama,
                    'bobot_persen' => $bbt
                ];
            }
        }

        $res = $this->M_obe->save_assessment_components($penawaran_id, $components);

        if ($res['status']) {
            $this->session->set_flashdata('success', $res['message']);
        } else {
            $this->session->set_flashdata('error', $res['message']);
        }

        redirect('dosen/nilai/setup_cpmk/' . $penawaran_id);
    }

    public function matriks($penawaran_id)
    {
        $rekap = $this->M_obe->get_rekap_khs_kelas((int)$penawaran_id);

        if (!$rekap || !$rekap['course']) {
            show_error('Kelas perkuliahan tidak ditemukan.', 404);
            return;
        }

        $course = $rekap['course'];

        $data = [
            'title'                => 'Rekap Nilai KHS - ' . $course->nama_mk,
            'page_title'           => 'Rekap Nilai KHS Mahasiswa',
            'page_desc'            => 'Ringkasan nilai KHS mahasiswa (read-only) yang otomatis tersinkronisasi dari hasil penilaian Sub-CPMK.',
            'card_subtitle'        => $course->kode_mk . ' - ' . $course->nama_mk . ' (Kelas ' . $course->kelas . ' / ' . $course->tahun_akademik . ')',
            'course'               => $course,
            'mata_kuliah'          => $rekap['mata_kuliah'],
            'sub_cpmks'            => $rekap['sub_cpmks'],
            'total_bobot_sub_cpmk' => $rekap['total_bobot_sub_cpmk'],
            'is_rps_published'     => $rekap['is_rps_published'],
            'students'             => $rekap['students'],
            'summary'              => $rekap['summary'],
        ];

        $this->load->view('templates/header', $data);
        $this->load->view('templates/topbar', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('dosen/nilai/matriks', $data);
        $this->load->view('templates/footer', $data);
    }

    public function save_matriks()
    {
        $penawaran_id = (int)$this->input->post('penawaran_id');
        $grades = $this->input->post('grades');

        if (empty($grades) || !is_array($grades)) {
            $this->session->set_flashdata('error', 'Tidak ada nilai yang dikirimkan.');
            redirect('dosen/nilai/matriks/' . $penawaran_id);
            return;
        }

        $res = $this->M_obe->save_grading_matrix($penawaran_id, $grades);

        if ($res['status']) {
            $this->session->set_flashdata('success', $res['message']);
        } else {
            $this->session->set_flashdata('error', $res['message']);
        }

        redirect('dosen/nilai/matriks/' . $penawaran_id);
    }

    /**
     * FASE 4 & 5: Input Nilai Evaluasi Mentah (0-100) per Sub-CPMK & Kalkulasi Otomatis ke KHS
     */
    public function evaluasi($penawaran_id)
    {
        $penawaran_id = (int)$penawaran_id;
        $grid = $this->M_obe->get_evaluasi_grid_data($penawaran_id);

        if (!$grid || !$grid['penawaran']) {
            show_error('Kelas perkuliahan tidak ditemukan.', 404);
            return;
        }

        $penawaran = $grid['penawaran'];
        $mk = $grid['mata_kuliah'];

        // Validasi Dosen Pengampu (Hanya pengampu kelas, Kaprodi, atau Superadmin)
        $user_id = (int)$this->session->userdata('id');
        $user_role = (int)$this->session->userdata('role');
        $is_superadmin = ($user_role === 1);
        $is_kaprodi = ((int)$this->session->userdata('is_kaprodi') === 1);

        if (!$is_kaprodi && $user_role === 4 && $user_id > 0) {
            $uRow = $this->db->select('is_kaprodi, nama_lengkap')->where('id', $user_id)->get('akun_biro')->row();
            if ($uRow && ((int)$uRow->is_kaprodi === 1 || stripos((string)$uRow->nama_lengkap, 'kaprodi') !== false)) {
                $is_kaprodi = true;
                $this->session->set_userdata('is_kaprodi', 1);
            }
        }

        if (!$is_superadmin && !$is_kaprodi && (int)$penawaran->dosen_id !== $user_id) {
            $this->session->set_flashdata('error', 'Anda tidak memiliki hak akses sebagai dosen pengampu untuk kelas ini.');
            redirect('dosen/nilai');
            return;
        }

        // Validasi Wajib: RPS MK harus Published (total bobot Sub-CPMK = 100%)
        if (!$grid['is_rps_published']) {
            $msg = 'Menu input nilai hanya dapat dibuka jika RPS Mata Kuliah "' . $penawaran->nama_mk . '" sudah berstatus Published (total bobot Sub-CPMK = 100%). ';
            if ($grid['total_bobot_sub_cpmk'] < 100.0) {
                $msg .= 'Saat ini total bobot Sub-CPMK baru ' . number_format($grid['total_bobot_sub_cpmk'], 1) . '%. ';
            } else {
                $msg .= 'RPS saat ini masih berstatus DRAFT. ';
            }
            $msg .= 'Silakan buka menu Desain RPS untuk melengkapi dan mempublikasikan RPS terlebih dahulu.';
            $this->session->set_flashdata('error', $msg);
            redirect('dosen/nilai');
            return;
        }

        $data = [
            'title'          => 'Input Nilai Evaluasi Sub-CPMK - ' . $penawaran->nama_mk,
            'page_title'     => 'Input Nilai Evaluasi Sub-CPMK (OBE)',
            'page_desc'      => 'Input skor mentah (0-100) per Sub-CPMK. Nilai akhir dihitung otomatis (bottom-up) dan tersinkronisasi ke KHS.',
            'card_subtitle'  => $penawaran->kode_mk . ' - ' . $penawaran->nama_mk . ' (Kelas ' . $penawaran->kelas . ')',
            'penawaran'      => $penawaran,
            'mata_kuliah'    => $mk,
            'sub_cpmks'      => $grid['sub_cpmks'],
            'total_bobot'    => $grid['total_bobot_sub_cpmk'],
            'students'       => $grid['students'],
            'scores'         => $grid['scores'],
            'pending_count'  => $grid['pending_count'],
        ];

        $this->load->view('templates/header', $data);
        $this->load->view('templates/topbar', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('dosen/nilai/input_evaluasi', $data);
        $this->load->view('templates/footer', $data);
    }

    /**
     * Simpan Massal Nilai Evaluasi Sub-CPMK & Kalkulasi Bottom-Up ke KHS
     */
    public function save_evaluasi()
    {
        $penawaran_id = (int)$this->input->post('penawaran_id');
        $scores = $this->input->post('scores');
        $krs_map = $this->input->post('krs_map');

        $penawaran = $this->db->where('id', $penawaran_id)->get('penawaran_matakuliah')->row();
        if (!$penawaran) {
            $this->session->set_flashdata('error', 'Kelas perkuliahan tidak ditemukan.');
            redirect('dosen/nilai');
            return;
        }

        $user_id = (int)$this->session->userdata('id');
        $user_role = (int)$this->session->userdata('role');
        $is_superadmin = ($user_role === 1);
        $is_kaprodi = ((int)$this->session->userdata('is_kaprodi') === 1);

        if (!$is_superadmin && !$is_kaprodi && (int)$penawaran->dosen_id !== $user_id) {
            $this->session->set_flashdata('error', 'Anda tidak memiliki hak akses sebagai dosen pengampu untuk menyimpan nilai pada kelas ini.');
            redirect('dosen/nilai');
            return;
        }

        $rps_check = $this->M_obe->check_course_rps_published($penawaran->kode_mk);
        if (!$rps_check['is_published']) {
            $this->session->set_flashdata('error', 'Penyimpanan nilai ditolak karena RPS mata kuliah "' . $penawaran->nama_mk . '" belum berstatus Published (100%).');
            redirect('dosen/nilai');
            return;
        }

        if (empty($scores) || !is_array($scores)) {
            $this->session->set_flashdata('error', 'Tidak ada data nilai evaluasi yang dikirim.');
            redirect('dosen/nilai/evaluasi/' . $penawaran_id);
            return;
        }

        foreach ($scores as $krs_detail_id => $sub_scores) {
            if (is_array($sub_scores)) {
                foreach ($sub_scores as $sub_id => $val) {
                    if ($val !== '' && $val !== null) {
                        if (!is_numeric($val) || (float)$val < 0.0 || (float)$val > 100.0) {
                            $this->session->set_flashdata('error', 'Validasi gagal: Seluruh nilai evaluasi harus berada di rentang 0 sampai 100. Ditemukan nilai: "' . html_escape($val) . '".');
                            redirect('dosen/nilai/evaluasi/' . $penawaran_id);
                            return;
                        }
                    }
                }
            }
        }

        $res = $this->M_obe->batch_save_nilai_evaluasi($penawaran_id, $scores, (array)$krs_map);
        if ($res['status']) {
            $this->session->set_flashdata('success', $res['message']);
        } else {
            $this->session->set_flashdata('error', $res['message']);
        }
        redirect('dosen/nilai/evaluasi/' . $penawaran_id);
    }

    public function khs()
    {
        $user_id = (int)$this->session->userdata('id');
        $is_admin = in_array((int)$this->session->userdata('role'), [1, 2], true);
        $student_id = (int)$this->input->get('student_id');

        $filters = [
            'prodi'    => $this->input->get('prodi', true) ?: '',
            'angkatan' => $this->input->get('angkatan', true) ?: '',
            'semester' => $this->input->get('semester', true) ?: '',
            'status'   => $this->input->get('status', true) ?: '',
            'q'        => $this->input->get('q', true) ?: '',
        ];
        if (!$is_admin) {
            $filters['dosen_id'] = $user_id;
        }

        $advisor_students = $this->M_akademik->get_advisor_students($is_admin ? 0 : $user_id);
        $prodi_options = $this->M_akademik->get_khs_prodi_options();
        $angkatan_options = $this->M_akademik->get_khs_angkatan_options();

        $students_list = [];
        $khs_data = null;
        if ($student_id > 0) {
            $selected_period = $this->input->get('periode', true);
            $jenis = $this->input->get('jenis', true) ?: 'khs';
            $khs_data = $this->M_akademik->get_student_khs_data($student_id, $selected_period, $jenis);
        } else {
            $students_list = $this->M_akademik->get_filtered_students_for_khs($filters);
        }

        $data = [
            'title' => 'Kartu Hasil Studi Mahasiswa - Smart Campus',
            'page_title' => 'Kartu Hasil Studi (KHS)',
            'page_desc' => 'Daftar hasil studi evaluasi belajar mahasiswa bimbingan perwalian.',
            'card_subtitle' => 'Kartu Hasil Studi',
            'khs_data' => $khs_data,
            'students_list' => $students_list,
            'total_students' => count($students_list),
            'prodi_options' => $prodi_options,
            'angkatan_options' => $angkatan_options,
            'filters' => $filters,
            'all_students' => $advisor_students,
            'selected_student_id' => $student_id,
            'is_admin' => $is_admin,
            'is_dosen' => true,
            'selected_jenis' => $this->input->get('jenis', true) ?: 'khs',
            'current_role' => 'dosen'
        ];

        $this->load->view('templates/header', $data);
        $this->load->view('templates/topbar', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('akademik/khs', $data);
        $this->load->view('templates/footer', $data);
    }

    public function mahasiswa_bimbingan()
    {
        $user_id = (int)$this->session->userdata('id');
        $is_admin = in_array((int)$this->session->userdata('role'), [1, 2], true);
        $filter_dosen = $this->input->get('dosen_id');
        $target_id = $filter_dosen !== null ? (int)$filter_dosen : $user_id;

        $data = [
            'title' => 'Mahasiswa Bimbingan - Smart Campus',
            'page_title' => 'Mahasiswa Bimbingan',
            'page_desc' => 'Daftar mahasiswa bimbingan akademik dan perwalian.',
            'card_subtitle' => 'Dosen Wali',
            'students' => $this->M_akademik->get_advisor_students($target_id),
            'all_lecturers' => $this->M_akademik->get_lecturers(),
            'selected_dosen' => $target_id,
            'is_admin' => $is_admin,
        ];
        $this->load->view('templates/header', $data);
        $this->load->view('templates/topbar', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('akademik/dosen_bimbingan', $data);
        $this->load->view('templates/footer', $data);
    }

    public function persetujuan_krs()
    {
        $user_id = (int)$this->session->userdata('id');
        $user_role = (int)$this->session->userdata('role');
        $is_admin = in_array($user_role, [1, 2], true);

        // Filter dari query URL
        $status = $this->input->get('status', true) ?: 'menunggu';
        $prodi = $this->input->get('prodi', true) ?: 'all';
        $keyword = $this->input->get('q', true) ?: '';

        // HANYA MAHASISWA YANG MEMILIH DOSEN WALI TERSEBUT:
        // Jika dosen yang login (role 4), target_lecturer_id PASTI $user_id (dosen bersangkutan).
        // Mahasiswa bimbingan dosen lain tidak akan muncul.
        // Jika admin/superadmin, dapat memilih filter dosen tertentu atau semua.
        if ($is_admin) {
            $filter_dosen = $this->input->get('dosen_id');
            $target_lecturer_id = ($filter_dosen !== null && $filter_dosen !== '') ? (int)$filter_dosen : 0;
        } else {
            $target_lecturer_id = $user_id;
        }

        $this->load->model('M_obe');
        $krs_list = $this->M_akademik->get_advisor_krs_list($target_lecturer_id, $status, $prodi, $keyword);
        if (!empty($krs_list)) {
            foreach ($krs_list as &$krs_item) {
                $krs_item->cpl_radar = $this->M_obe->get_capaian_cpl_mahasiswa((int)$krs_item->akun_id);
            }
        }
        $stats = $this->M_akademik->get_krs_validation_stats($target_lecturer_id);
        $all_lecturers = $is_admin ? $this->M_akademik->get_lecturers() : [];

        $data = [
            'title' => 'Validasi & Persetujuan KRS - Smart Campus',
            'page_title' => 'Persetujuan KRS Mahasiswa Bimbingan',
            'page_desc' => 'Tinjau beban studi, jadwal mingguan, kelayakan SPP, dan berikan persetujuan rencana studi mahasiswa bimbingan Anda.',
            'card_subtitle' => 'Dosen Wali',
            'krs_list' => $krs_list,
            'stats' => $stats,
            'active_status' => $status,
            'active_prodi' => $prodi,
            'keyword' => $keyword,
            'selected_dosen' => $target_lecturer_id,
            'current_lecturer_id' => $user_id,
            'all_lecturers' => $all_lecturers,
            'is_admin' => $is_admin,
            'cpl_badges' => $this->M_obe->get_krs_cpl_badges(),
            'academic_period' => $this->M_akademik->get_active_period(),
        ];

        $this->load->view('templates/header', $data);
        $this->load->view('templates/topbar', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('akademik/dosen_persetujuan_krs', $data);
        $this->load->view('templates/footer', $data);
    }

    public function proses_krs()
    {
        if ($this->input->server('REQUEST_METHOD') !== 'POST') {
            show_error('Metode permintaan tidak diizinkan.', 405);
            return;
        }

        $krs_id = (int)$this->input->post('krs_id', true);
        $action = $this->input->post('aksi', true); // 'setujui', 'tolak', 'batalkan'
        $note = trim((string)$this->input->post('catatan', true));

        $valid_actions = ['setujui', 'tolak', 'batalkan'];
        if ($krs_id < 1 || !in_array($action, $valid_actions, true)) {
            $this->session->set_flashdata('error', 'Aksi keputusan tidak valid.');
            redirect('dosen/persetujuan-krs');
            return;
        }

        if ($action === 'tolak' && $note === '') {
            $this->session->set_flashdata('error', 'Catatan revisi wajib diisi saat menolak/mengembalikan pengajuan KRS.');
            redirect('dosen/persetujuan-krs?status=menunggu');
            return;
        }

        $user_id = (int)$this->session->userdata('id');
        $user_role = (int)$this->session->userdata('role');
        $is_admin = in_array($user_role, [1, 2], true);

        // Eksekusi keputusan di model
        $result = $this->M_akademik->decide_krs($krs_id, $user_id, $action, $note, $is_admin);

        if ($result['success']) {
            $this->session->set_flashdata('success', $result['message']);
        } else {
            $this->session->set_flashdata('error', $result['message']);
        }

        $redirect_status = $action === 'setujui' ? 'disetujui' : ($action === 'tolak' ? 'ditolak' : 'menunggu');
        redirect('dosen/persetujuan-krs?status=' . $redirect_status);
    }

    /**
     * AJAX endpoint: Mengambil data katalog penawaran mata kuliah dan pilihan saat ini untuk modal Dosen Wali
     */
    public function get_krs_offerings_ajax()
    {
        $user_role = (int)$this->session->userdata('role');
        $user_id   = (int)$this->session->userdata('id');
        $is_admin  = in_array($user_role, [1, 2], true);

        $krs_id = (int)$this->input->get('krs_id');
        if ($krs_id < 1) {
            return $this->output->set_content_type('application/json')
                                ->set_output(json_encode(['success' => false, 'message' => 'Parameter KRS ID tidak valid.']));
        }

        $qb = $this->db->select('krs.*, mahasiswa.nim, mahasiswa.nama_lengkap, mahasiswa.prodi, mahasiswa.semester')
                       ->from('krs')
                       ->join('akun_mahasiswa AS mahasiswa', 'mahasiswa.id = krs.akun_id', 'inner')
                       ->join('dosen_wali', 'dosen_wali.mahasiswa_id = krs.akun_id', 'left')
                       ->where('krs.id', $krs_id)
                       ->where('mahasiswa.deleted_at IS NULL', null, false);

        if (!$is_admin && $user_id > 0) {
            $qb->where('dosen_wali.dosen_id', $user_id);
        }

        $krs = $qb->get()->row();
        if (!$krs) {
            return $this->output->set_content_type('application/json')
                                ->set_output(json_encode(['success' => false, 'message' => 'Data KRS mahasiswa tidak ditemukan atau bukan bimbingan Anda.']));
        }

        $active_period = [
            'tahun_akademik' => $krs->tahun_akademik,
            'semester_akademik' => $krs->semester_akademik,
        ];

        // Ambil semua katalog penawaran mata kuliah yang relevan
        $offerings = $this->M_akademik->get_offerings(
            $krs->prodi,
            $krs->semester,
            $active_period
        );

        // Ambil ID penawaran yang sedang terpilih di KRS saat ini
        $current_details = $this->db->where('krs_id', $krs_id)->get('krs_detail')->result();
        $current_ids = array_map('intval', array_column($current_details, 'penawaran_id'));

        return $this->output->set_content_type('application/json')
                            ->set_output(json_encode([
                                'success' => true,
                                'krs' => $krs,
                                'current_ids' => $current_ids,
                                'offerings' => $offerings,
                                'max_sks' => M_akademik::MAX_SKS_PER_SEMESTER,
                                'min_sks' => M_akademik::MIN_SKS_PER_SEMESTER,
                            ]));
    }

    /**
     * Menyimpan penyesuaian/pemilihan/penggantian mata kuliah mahasiswa oleh Dosen Wali
     */
    public function simpan_krs_mahasiswa()
    {
        if ($this->input->server('REQUEST_METHOD') !== 'POST') {
            return $this->output->set_content_type('application/json')
                                ->set_output(json_encode(['success' => false, 'message' => 'Metode permintaan tidak diizinkan.']));
        }

        $user_id   = (int)$this->session->userdata('id');
        $user_role = (int)$this->session->userdata('role');
        $is_admin  = in_array($user_role, [1, 2], true);

        $krs_id       = (int)$this->input->post('krs_id');
        $offering_ids = $this->input->post('penawaran');
        $action       = $this->input->post('aksi') ?: 'simpan'; // 'simpan' atau 'setujui'
        $note         = trim((string)$this->input->post('catatan'));

        if ($offering_ids === null) {
            $offering_ids = [];
        }

        $result = $this->M_akademik->advisor_update_krs_courses(
            $krs_id,
            $offering_ids,
            $user_id,
            $action,
            $note,
            $is_admin
        );

        // Respon AJAX jika diminta melalui XHR / JSON
        if ($this->input->is_ajax_request() || $this->input->get('ajax') === '1') {
            return $this->output->set_content_type('application/json')
                                ->set_output(json_encode($result));
        }

        // Respon form standard
        if ($result['success']) {
            $this->session->set_flashdata('success', $result['message']);
        } else {
            $this->session->set_flashdata('error', $result['message']);
        }

        $redirect_status = ($action === 'setujui') ? 'disetujui' : 'menunggu';
        redirect('dosen/persetujuan-krs?status=' . $redirect_status);
    }

    public function akademik()
    {
        $this->render_module('Akademik', 'Akses informasi akademik dosen.', 'Akademik');
    }

    public function perkuliahan()
    {
        $this->render_module('Perkuliahan', 'Lihat jadwal dan aktivitas perkuliahan.', 'Akademik');
    }

    public function profil()
    {
        redirect('profil');
    }
}
