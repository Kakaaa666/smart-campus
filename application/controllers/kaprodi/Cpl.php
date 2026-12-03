<?php
defined('BASEPATH') OR exit('No direct script access allowed');

require_once APPPATH . 'core/MY_Role_Controller.php';

class Cpl extends MY_Role_Controller
{
    protected $allowed_roles = [1, 4]; // Dosen (4) atau Super Admin (1)

    public function __construct()
    {
        parent::__construct();
        $this->load->model('M_obe');
        $this->load->model('M_auth');
        $this->load->model('shared/M_akademik');
        $this->load->helper(['form', 'url']);

        // Proteksi spesifik Kaprodi: Dosen dengan session is_kaprodi == 1 (atau Super Admin)
        $is_kaprodi = (int)$this->session->userdata('is_kaprodi') === 1;
        $is_superadmin = (int)$this->session->userdata('role') === 1;

        if (!$is_kaprodi && !$is_superadmin) {
            $uid = (int)$this->session->userdata('id');
            if ($uid > 0) {
                $uRow = $this->db->select('is_kaprodi, prodi, nama_lengkap')->where('id', $uid)->get('akun_biro')->row();
                if ($uRow && ((int)$uRow->is_kaprodi === 1 || stripos($uRow->nama_lengkap, 'kaprodi') !== false)) {
                    $is_kaprodi = true;
                    $this->session->set_userdata('is_kaprodi', 1);
                    if (!empty($uRow->prodi)) {
                        $this->session->set_userdata('prodi', $uRow->prodi);
                    }
                }
            }
        }

        if (!$is_kaprodi && !$is_superadmin) {
            show_error('Akses ditolak. Modul Master CPL & Pemetaan Kurikulum ini khusus untuk Ketua Program Studi (Kaprodi).', 403);
        }
    }

    /**
     * Halaman Utama: Profil Lulusan, Master CPL & Matriks Kurikulum (CPL-MK)
     */
    public function index()
    {
        $session_prodi = (int)$this->session->userdata('prodi_id');
        $prodi_id = $session_prodi > 0 ? $session_prodi : 1;

        // Jika super admin, boleh beralih prodi via query parameter
        if ((int)$this->session->userdata('role') === 1 && $this->input->get('prodi_id')) {
            $prodi_id = (int)$this->input->get('prodi_id');
        }

        // Redirect tautan lama ?tab=dosen_mk ke halaman khusus Plotting Dosen Pengampu
        if ($this->input->get('tab', TRUE) === 'dosen_mk') {
            redirect('kaprodi/cpl/plotting' . ($prodi_id != 1 ? '?prodi_id=' . $prodi_id : ''));
            return;
        }

        $kategori_filter = $this->input->get('kategori', TRUE);
        $kategori = !empty($kategori_filter) ? trim($kategori_filter) : null;

        $prodi = $this->M_obe->get_prodi($prodi_id);
        $all_prodi = $this->M_obe->get_all_prodi();
        $profil_lulusan = $this->M_obe->get_profil_lulusan($prodi_id);
        $profil_cpl_data = $this->M_obe->get_profil_cpl_matrix($prodi_id);
        $cpls = $this->M_obe->get_cpl_list($prodi_id, $kategori);
        $cpl_mk_data = $this->M_obe->get_cpl_mk_matrix_data($prodi_id);
        $matrix_data = $this->M_obe->get_curriculum_matrix($prodi_id);

        $active_tab = $this->input->get('tab', TRUE) ?: 'profil';
        if (!in_array($active_tab, ['profil', 'cpl', 'cpl_mk'], true)) {
            $active_tab = 'profil';
        }

        $data = [
            'title'             => 'Kurikulum OBE: Profil Lulusan, CPL & Matriks MK - Smart Campus',
            'page_title'        => 'Perancangan Kurikulum OBE & CPL',
            'page_desc'         => 'Pengelolaan Profil Lulusan, Capaian Pembelajaran Lulusan (CPL), dan Matriks Korelasi Mata Kuliah (CPL-MK).',
            'card_subtitle'     => 'Program Studi ' . ($prodi ? $prodi->nama_prodi : 'Teknik Informatika'),
            'prodi'             => $prodi,
            'all_prodi'         => $all_prodi,
            'profil_lulusan'    => $profil_lulusan,
            'profil_cpl_data'   => $profil_cpl_data,
            'cpls'              => $cpls,
            'cpl_mk_data'       => $cpl_mk_data,
            'matrix_data'       => $matrix_data,
            'kategori_filter'   => $kategori,
            'prodi_id'          => $prodi_id,
            'active_tab'        => $active_tab,
        ];

        $this->load->view('templates/header', $data);
        $this->load->view('templates/topbar', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('kaprodi/cpl/index', $data);
        $this->load->view('templates/footer', $data);
    }

    /**
     * Halaman Khusus: Plotting Dosen Pengampu Mata Kuliah & Tambah Dosen Baru
     */
    public function plotting()
    {
        $session_prodi = (int)$this->session->userdata('prodi_id');
        $prodi_id = $session_prodi > 0 ? $session_prodi : 1;

        if ((int)$this->session->userdata('role') === 1 && $this->input->get('prodi_id')) {
            $prodi_id = (int)$this->input->get('prodi_id');
        }

        $prodi = $this->M_obe->get_prodi($prodi_id);
        $all_prodi = $this->M_obe->get_all_prodi();
        $prodi_lecturers = $this->M_obe->get_prodi_lecturers($prodi_id, $prodi ? $prodi->nama_prodi : null);
        $course_assignments = $this->M_obe->get_prodi_course_assignments($prodi_id);
        $all_mata_kuliah = $this->db->select('id, kode, nama')->order_by('kode', 'ASC')->get('mata_kuliah')->result();
        $active_period = $this->M_akademik->get_active_period();

        $data = [
            'title'              => 'Plotting Dosen Pengampu Mata Kuliah - Smart Campus',
            'page_title'         => 'Plotting Dosen Pengampu Mata Kuliah',
            'page_desc'          => 'Kelola daftar dosen dan penugasan dosen pengampu setiap kelas mata kuliah Program Studi.',
            'card_subtitle'      => 'Program Studi ' . ($prodi ? $prodi->nama_prodi : 'Teknik Informatika'),
            'prodi'              => $prodi,
            'all_prodi'          => $all_prodi,
            'prodi_lecturers'    => $prodi_lecturers,
            'course_assignments' => $course_assignments,
            'all_mata_kuliah'    => $all_mata_kuliah,
            'active_period'      => $active_period,
            'prodi_id'           => $prodi_id,
        ];

        $this->load->view('templates/header', $data);
        $this->load->view('templates/topbar', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('kaprodi/cpl/plotting', $data);
        $this->load->view('templates/footer', $data);
    }

    /**
     * Dashboard Evaluasi Kurikulum & Analisis Ketercapaian CPL Program Studi (Fase 5)
     */
    public function evaluasi()
    {
        $session_prodi = (int)$this->session->userdata('prodi_id');
        $prodi_id = $session_prodi > 0 ? $session_prodi : 1;

        // Jika super admin, boleh beralih prodi via query parameter
        if ((int)$this->session->userdata('role') === 1 && $this->input->get('prodi_id')) {
            $prodi_id = (int)$this->input->get('prodi_id');
        }

        $angkatan = $this->input->get('angkatan', TRUE) ?: 'all';

        $eval_data = $this->M_obe->get_kaprodi_cpl_curriculum_evaluation($prodi_id, $angkatan);
        $all_prodi = $this->M_obe->get_all_prodi();

        $data = [
            'title'             => 'Dashboard Evaluasi Kurikulum & CPL - Smart Campus',
            'page_title'        => 'Dashboard Evaluasi Kurikulum & CPL',
            'page_desc'         => 'Monitoring dan evaluasi ketercapaian Capaian Pembelajaran Lulusan (CPL) program studi untuk penjaminan mutu kurikulum OBE.',
            'card_subtitle'     => 'Program Studi ' . ($eval_data['prodi']->nama_prodi ?? 'Teknik Informatika'),
            'eval_data'         => $eval_data,
            'all_prodi'         => $all_prodi,
            'prodi_id'          => $prodi_id,
            'selected_angkatan' => $angkatan,
            'is_superadmin'     => ((int)$this->session->userdata('role') === 1),
        ];

        $this->load->view('templates/header', $data);
        $this->load->view('templates/topbar', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('kaprodi/cpl/evaluasi', $data);
        $this->load->view('templates/footer', $data);
    }

    /**
     * Simpan / Perbarui Profil Lulusan
     */
    public function save_profil()
    {
        $id = $this->input->post('id');
        $session_prodi = (int)$this->session->userdata('prodi_id');
        $prodi_id = $session_prodi > 0 ? $session_prodi : 1;
        if ((int)$this->session->userdata('role') === 1 && $this->input->post('prodi_id')) {
            $prodi_id = (int)$this->input->post('prodi_id');
        }

        $kode_profil = trim((string)$this->input->post('kode_profil', TRUE));
        $nama_profil = trim((string)$this->input->post('nama_profil', TRUE));
        $deskripsi   = trim((string)$this->input->post('deskripsi', TRUE));

        if (empty($kode_profil) || empty($nama_profil)) {
            $this->session->set_flashdata('error', 'Kode Profil dan Nama Profil wajib diisi.');
            redirect('kaprodi/cpl?tab=profil' . ($prodi_id != 1 ? '&prodi_id=' . $prodi_id : ''));
            return;
        }

        $data = [
            'prodi_id'    => $prodi_id,
            'kode_profil' => $kode_profil,
            'nama_profil' => $nama_profil,
            'deskripsi'   => $deskripsi
        ];

        $this->M_obe->save_profil_lulusan($data, $id ?: null);
        $this->session->set_flashdata('success', 'Profil Lulusan (' . $kode_profil . ') berhasil disimpan.');
        redirect('kaprodi/cpl?tab=profil' . ($prodi_id != 1 ? '&prodi_id=' . $prodi_id : ''));
    }

    /**
     * Hapus Profil Lulusan
     */
    public function delete_profil($id)
    {
        $session_prodi = (int)$this->session->userdata('prodi_id');
        $prodi_id = $session_prodi > 0 ? $session_prodi : 1;
        if ((int)$this->session->userdata('role') === 1 && $this->input->get('prodi_id')) {
            $prodi_id = (int)$this->input->get('prodi_id');
        }

        $this->M_obe->delete_profil_lulusan((int)$id, $prodi_id);
        $this->session->set_flashdata('success', 'Profil Lulusan dan relasi CPL terkait berhasil dihapus.');
        redirect('kaprodi/cpl?tab=profil' . ($prodi_id != 1 ? '&prodi_id=' . $prodi_id : ''));
    }

    /**
     * Simpan Relasi Pivot Profil Lulusan <-> CPL
     */
    public function save_profil_cpl()
    {
        $profil_id = (int)$this->input->post('profil_lulusan_id');
        $cpl_ids   = (array)$this->input->post('cpl_ids');
        $prodi_id  = (int)$this->input->post('prodi_id') ?: 1;

        if ($profil_id <= 0) {
            $this->session->set_flashdata('error', 'Profil Lulusan tidak valid.');
            redirect('kaprodi/cpl?tab=profil' . ($prodi_id != 1 ? '&prodi_id=' . $prodi_id : ''));
            return;
        }

        $this->M_obe->save_profil_cpl_mapping($profil_id, $cpl_ids);
        $this->session->set_flashdata('success', 'Pemetaan Profil Lulusan ke CPL berhasil diperbarui.');
        redirect('kaprodi/cpl?tab=profil' . ($prodi_id != 1 ? '&prodi_id=' . $prodi_id : ''));
    }

    /**
     * Simpan / Perbarui CPL
     */
    public function save()
    {
        $id = $this->input->post('id');
        $session_prodi = (int)$this->session->userdata('prodi_id');
        $prodi_id = $session_prodi > 0 ? $session_prodi : 1;
        if ((int)$this->session->userdata('role') === 1 && $this->input->post('prodi_id')) {
            $prodi_id = (int)$this->input->post('prodi_id');
        }

        $kode_cpl  = trim((string)$this->input->post('kode_cpl', TRUE));
        $kategori  = trim((string)$this->input->post('kategori', TRUE));
        $deskripsi = trim((string)$this->input->post('deskripsi', TRUE));

        if (empty($kode_cpl) || empty($kategori) || empty($deskripsi)) {
            $this->session->set_flashdata('error', 'Semua field (Kode CPL, Kategori, Deskripsi) wajib diisi.');
            redirect('kaprodi/cpl?tab=cpl' . ($prodi_id != 1 ? '&prodi_id=' . $prodi_id : ''));
            return;
        }

        $data = [
            'prodi_id'  => $prodi_id,
            'kode_cpl'  => $kode_cpl,
            'kategori'  => $kategori,
            'deskripsi' => $deskripsi
        ];

        $this->M_obe->save_cpl_obe($data, $id ?: null);
        $this->session->set_flashdata('success', 'Data CPL ' . $kode_cpl . ' berhasil disimpan.');
        redirect('kaprodi/cpl?tab=cpl' . ($prodi_id != 1 ? '&prodi_id=' . $prodi_id : ''));
    }

    /**
     * Hapus CPL
     */
    public function delete($id)
    {
        $session_prodi = (int)$this->session->userdata('prodi_id');
        $prodi_id = $session_prodi > 0 ? $session_prodi : 1;
        if ((int)$this->session->userdata('role') === 1 && $this->input->get('prodi_id')) {
            $prodi_id = (int)$this->input->get('prodi_id');
        }

        $success = $this->M_obe->delete_cpl_obe((int)$id, $prodi_id);
        if ($success) {
            $this->session->set_flashdata('success', 'CPL berhasil dihapus beserta pemetaannya.');
        } else {
            $this->session->set_flashdata('error', 'Gagal menghapus CPL atau CPL tidak ditemukan.');
        }

        redirect('kaprodi/cpl?tab=cpl' . ($prodi_id != 1 ? '&prodi_id=' . $prodi_id : ''));
    }

    /**
     * Simpan Matriks CPL-MK (Level IRM & Validasi Total Bobot Tepat 100%)
     */
    public function save_cpl_mk()
    {
        $cpl_id = (int)$this->input->post('cpl_id');
        $prodi_id = (int)$this->input->post('prodi_id') ?: 1;
        $mk_weights = (array)$this->input->post('mk_weights'); // [mata_kuliah_id => bobot]
        $mk_irm     = (array)$this->input->post('mk_irm');     // [mata_kuliah_id => I|R|M]

        if ($cpl_id <= 0) {
            $this->session->set_flashdata('error', 'CPL yang dipilih tidak valid.');
            redirect('kaprodi/cpl?tab=cpl_mk' . ($prodi_id != 1 ? '&prodi_id=' . $prodi_id : ''));
            return;
        }

        $result = $this->M_obe->save_cpl_mk_matrix($cpl_id, $mk_weights, $mk_irm);

        if ($result['success']) {
            $this->session->set_flashdata('success', $result['message']);
        } else {
            $this->session->set_flashdata('error', $result['message']);
        }

        redirect('kaprodi/cpl?tab=cpl_mk' . ($prodi_id != 1 ? '&prodi_id=' . $prodi_id : ''));
    }

    /**
     * Update cepat level IRM (I / R / M) oleh Kaprodi langsung dari tabel Matriks CPL-MK
     */
    public function update_irm()
    {
        $cpl_id = (int)$this->input->post('cpl_id');
        $mk_id  = (int)$this->input->post('mata_kuliah_id');
        $level  = trim((string)$this->input->post('level_irm', TRUE));

        $result = $this->M_obe->update_cpl_mk_irm($cpl_id, $mk_id, $level);

        if ($this->input->is_ajax_request() || strpos((string)$this->input->get_request_header('Accept'), 'application/json') !== false) {
            $this->output
                 ->set_content_type('application/json')
                 ->set_output(json_encode($result));
            return;
        }

        $prodi_id = (int)$this->input->post('prodi_id') ?: 1;
        $this->session->set_flashdata($result['success'] ? 'success' : 'error', $result['message']);
        redirect('kaprodi/cpl?tab=cpl_mk' . ($prodi_id != 1 ? '&prodi_id=' . $prodi_id : ''));
    }

    /**
     * Mengambil data CPL tunggal format JSON untuk modal edit
     */
    public function get_json($id)
    {
        $cpl = $this->M_obe->get_cpl_by_id_obe((int)$id);
        $this->output
             ->set_content_type('application/json')
             ->set_output(json_encode($cpl ?: []));
    }

    /**
     * Mengambil data Profil Lulusan format JSON untuk modal edit
     */
    public function get_profil_json($id)
    {
        $pl = $this->M_obe->get_profil_lulusan_by_id((int)$id);
        $this->output
             ->set_content_type('application/json')
             ->set_output(json_encode($pl ?: []));
    }

    /**
     * Mengambil data bobot & level IRM CPL-MK untuk modal setting
     */
    public function get_cpl_mk_json($cpl_id)
    {
        $cpl = $this->M_obe->get_cpl_by_id_obe((int)$cpl_id);
        $rows = $this->db->select('cpl_mk.mata_kuliah_id, cpl_mk.bobot_cpl, cpl_mk.level_irm, mata_kuliah.kode, mata_kuliah.nama')
                         ->from('cpl_mk')
                         ->join('mata_kuliah', 'mata_kuliah.id = cpl_mk.mata_kuliah_id', 'inner')
                         ->where('cpl_mk.cpl_id', (int)$cpl_id)
                         ->order_by('mata_kuliah.kode', 'ASC')
                         ->get()
                         ->result();
        $weights = [];
        $irm_levels = [];
        $items = [];
        foreach ($rows as $r) {
            $lvl = !empty($r->level_irm) ? strtoupper(trim($r->level_irm)) : '';
            $b = (float)$r->bobot_cpl;
            if (!in_array($lvl, ['I', 'R', 'M'], true) && $b <= 0) {
                continue;
            }
            $weights[$r->mata_kuliah_id] = $b;
            if ($lvl !== '') {
                $irm_levels[$r->mata_kuliah_id] = $lvl;
            }
            $items[] = [
                'mata_kuliah_id' => (int)$r->mata_kuliah_id,
                'kode'           => $r->kode,
                'nama'           => $r->nama,
                'level_irm'      => $lvl ?: ($b <= 25.0 ? 'I' : ($b <= 35.0 ? 'R' : 'M')),
                'bobot_cpl'      => $b
            ];
        }

        $this->output
             ->set_content_type('application/json')
             ->set_output(json_encode([
                 'cpl'        => $cpl,
                 'weights'    => $weights,
                 'irm_levels' => $irm_levels,
                 'items'      => $items
             ]));
    }

    /**
     * Tambah atau Edit Data Dosen Pengampu (Nama, Jurusan/Prodi, NIDN, Email, Password)
     */
    public function save_dosen()
    {
        $session_prodi = (int)$this->session->userdata('prodi_id');
        $prodi_id = $session_prodi > 0 ? $session_prodi : 1;
        if ((int)$this->session->userdata('role') === 1 && $this->input->post('prodi_id')) {
            $prodi_id = (int)$this->input->post('prodi_id');
        }
        $redirect_url = 'kaprodi/cpl/plotting' . ($prodi_id != 1 ? '?prodi_id=' . $prodi_id : '');

        $dosen_id     = (int)$this->input->post('dosen_id');
        $nidn         = trim((string)$this->input->post('nidn', TRUE));
        $nama_lengkap = trim((string)$this->input->post('nama_lengkap', TRUE));
        $dosen_prodi  = trim((string)$this->input->post('dosen_prodi', TRUE));
        $email        = trim((string)$this->input->post('email', TRUE));
        $password     = (string)$this->input->post('password');
        $telepon      = trim((string)$this->input->post('telepon', TRUE));

        if ($nama_lengkap === '' || $dosen_prodi === '' || $email === '') {
            $this->session->set_flashdata('error', 'Nama Lengkap, Jurusan / Program Studi, dan Email Login wajib diisi.');
            redirect($redirect_url);
            return;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->session->set_flashdata('error', 'Format email dosen tidak valid.');
            redirect($redirect_url);
            return;
        }

        // Tentukan prodi_id & fakultas dosen berdasarkan Jurusan / Program Studi yang dipilih
        $target_prodi_id = null;
        $target_prodi_name = $dosen_prodi;
        $target_fakultas = 'Fakultas Teknologi Informasi';

        if (strcasecmp($dosen_prodi, 'Umum') === 0) {
            $target_prodi_id = null;
            $target_prodi_name = 'Umum';
            $target_fakultas = 'Mata Kuliah Umum (MKU)';
        } else {
            $matched_prodi = $this->db->where('nama_prodi', $dosen_prodi)->get('prodi')->row();
            if ($matched_prodi) {
                $target_prodi_id = (int)$matched_prodi->id;
                $target_prodi_name = $matched_prodi->nama_prodi;
                $target_fakultas = !empty($matched_prodi->fakultas) ? $matched_prodi->fakultas : $target_fakultas;
            }
        }

        // Mode Edit Dosen yang sudah ada
        if ($dosen_id > 0) {
            $existing = $this->db->where('id', $dosen_id)->where('role', 4)->get('akun_biro')->row();
            if (!$existing) {
                $this->session->set_flashdata('error', 'Data dosen yang akan diperbarui tidak ditemukan.');
                redirect($redirect_url);
                return;
            }

            $dup_email = $this->db->where('email', $email)->where('id !=', $dosen_id)->count_all_results('akun_biro');
            if ($dup_email > 0) {
                $this->session->set_flashdata('error', 'Email "' . $email . '" sudah digunakan oleh akun lain.');
                redirect($redirect_url);
                return;
            }

            if ($nidn !== '') {
                $dup_nidn = $this->db->where('nim', $nidn)->where('id !=', $dosen_id)->count_all_results('akun_biro');
                if ($dup_nidn > 0) {
                    $this->session->set_flashdata('error', 'NIDN/NIP "' . $nidn . '" sudah digunakan oleh akun lain.');
                    redirect($redirect_url);
                    return;
                }
            }

            $update_data = [
                'nama_lengkap' => $nama_lengkap,
                'email'        => $email,
                'prodi_id'     => $target_prodi_id,
                'prodi'        => $target_prodi_name,
                'fakultas'     => $target_fakultas,
                'telepon'      => $telepon !== '' ? $telepon : null,
                'updated_at'   => date('Y-m-d H:i:s')
            ];

            if ($nidn !== '') {
                $update_data['nim'] = $nidn;
            }

            if ($password !== '') {
                if (strlen($password) < 6) {
                    $this->session->set_flashdata('error', 'Password baru minimal 6 karakter.');
                    redirect($redirect_url);
                    return;
                }
                $update_data['password'] = password_hash($password, PASSWORD_DEFAULT);
            }

            $this->db->where('id', $dosen_id)->update('akun_biro', $update_data);
            $this->session->set_flashdata('success', 'Data dosen "' . $nama_lengkap . '" (' . $target_prodi_name . ') berhasil diperbarui.');
            redirect($redirect_url);
            return;
        }

        // Mode Tambah Dosen Baru
        if ($password === '' || strlen($password) < 6) {
            $this->session->set_flashdata('error', 'Password dosen baru wajib diisi minimal 6 karakter.');
            redirect($redirect_url);
            return;
        }

        if ($nidn === '') {
            $nidn = 'DSN-' . date('ymd') . rand(10, 99);
        }

        $dup_email = $this->db->where('email', $email)->count_all_results('akun_biro');
        if ($dup_email > 0) {
            $this->session->set_flashdata('error', 'Email "' . $email . '" sudah terdaftar. Gunakan email lain.');
            redirect($redirect_url);
            return;
        }

        $dup_nidn = $this->db->where('nim', $nidn)->count_all_results('akun_biro');
        if ($dup_nidn > 0) {
            $this->session->set_flashdata('error', 'NIDN/NIP "' . $nidn . '" sudah terdaftar.');
            redirect($redirect_url);
            return;
        }

        $insert_data = [
            'nim'          => $nidn,
            'nama_lengkap' => $nama_lengkap,
            'email'        => $email,
            'password'     => $password,
            'role'         => 4,
            'is_kaprodi'   => 0,
            'prodi_id'     => $target_prodi_id,
            'prodi'        => $target_prodi_name,
            'fakultas'     => $target_fakultas,
            'telepon'      => $telepon !== '' ? $telepon : null,
            'foto'         => 'avatar-4.png'
        ];

        $ok = $this->M_auth->insert_user($insert_data);
        if ($ok) {
            $this->session->set_flashdata('success', 'Dosen "' . $nama_lengkap . '" (Jurusan ' . $target_prodi_name . ') berhasil ditambahkan dan siap ditugaskan mengampu mata kuliah.');
        } else {
            $this->session->set_flashdata('error', 'Gagal menyimpan data dosen baru.');
        }

        redirect($redirect_url);
    }

    /**
     * Tetapkan / Ganti Dosen Pengampu pada Kelas Penawaran Mata Kuliah
     */
    public function assign_dosen()
    {
        $session_prodi = (int)$this->session->userdata('prodi_id');
        $prodi_id = $session_prodi > 0 ? $session_prodi : 1;
        if ((int)$this->session->userdata('role') === 1 && $this->input->post('prodi_id')) {
            $prodi_id = (int)$this->input->post('prodi_id');
        }
        $redirect_url = 'kaprodi/cpl/plotting' . ($prodi_id != 1 ? '?prodi_id=' . $prodi_id : '');

        $penawaran_id = (int)$this->input->post('penawaran_id');
        $dosen_id     = (int)$this->input->post('dosen_id');

        $result = $this->M_obe->assign_lecturer_to_penawaran($penawaran_id, $dosen_id);
        if ($result['success']) {
            $this->session->set_flashdata('success', $result['message']);
        } else {
            $this->session->set_flashdata('error', $result['message']);
        }

        redirect($redirect_url);
    }

    /**
     * Tambah Plotting Kelas Mata Kuliah Baru & Dosen Pengampunya
     */
    public function add_plotting_mk()
    {
        $session_prodi = (int)$this->session->userdata('prodi_id');
        $prodi_id = $session_prodi > 0 ? $session_prodi : 1;
        if ((int)$this->session->userdata('role') === 1 && $this->input->post('prodi_id')) {
            $prodi_id = (int)$this->input->post('prodi_id');
        }
        $redirect_url = 'kaprodi/cpl/plotting' . ($prodi_id != 1 ? '?prodi_id=' . $prodi_id : '');

        $payload = [
            'prodi_id'          => $prodi_id,
            'mata_kuliah_id'    => (int)$this->input->post('mata_kuliah_id'),
            'dosen_id'          => (int)$this->input->post('dosen_id'),
            'semester'          => (int)$this->input->post('semester'),
            'sks'               => (int)$this->input->post('sks'),
            'kelas'             => trim((string)$this->input->post('kelas', TRUE)),
            'tahun_akademik'    => trim((string)$this->input->post('tahun_akademik', TRUE)),
            'semester_akademik' => trim((string)$this->input->post('semester_akademik', TRUE)),
            'hari'              => trim((string)$this->input->post('hari', TRUE)),
            'ruangan'           => trim((string)$this->input->post('ruangan', TRUE)),
        ];

        $result = $this->M_obe->create_course_assignment_offering($payload);
        if ($result['success']) {
            $this->session->set_flashdata('success', $result['message']);
        } else {
            $this->session->set_flashdata('error', $result['message']);
        }

        redirect($redirect_url);
    }
}

