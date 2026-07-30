<?php

class PengaduanController extends Controller {
    public function __construct() {
        session_start();
        if (!isset($_SESSION['user'])) {
            $this->redirect('/auth/login');
        }
    }

    // METHOD BARU: Menampilkan halaman list laporan khusus admin tanpa kotak stats
    public function index() {
        if ($_SESSION['user']['role'] != 'admin') {
            $this->redirect('/dashboard');
        }

        $data['user'] = $_SESSION['user'];
        $data['judul'] = 'Laporan Pengaduan - SIGAP';
        $data['pengaduan'] = $this->model('Pengaduan')->getAllPengaduan();

        $this->view('templates/header', $data);
        $this->view('pengaduan/index', $data); // Mengarah ke view khusus laporan
        $this->view('templates/footer');
    }

    public function input() {
        if ($_SESSION['user']['role'] != 'siswa') {
            $this->redirect('/dashboard');
        }

        $data['judul'] = 'Input Pengaduan';
        $data['user'] = $_SESSION['user'];
        $data['kategori'] = $this->model('Kategori')->getAllKategori();

        $this->view('templates/header', $data);
        $this->view('pengaduan/input', $data);
        $this->view('templates/footer');
    }

    public function proses_input() {
        if ($_SESSION['user']['role'] != 'siswa' || $_SERVER['REQUEST_METHOD'] != 'POST') {
            $this->redirect('/dashboard');
        }

        $data_pengaduan = $_POST;
        $data_pengaduan['siswa_id'] = $_SESSION['user']['id'];
        $data_pengaduan['anonim'] = isset($_POST['anonim']) ? 1 : 0;
        
        $data_pengaduan['foto'] = null;
        if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
            $target_dir = "../public/uploads/";
            if (!file_exists($target_dir)) {
                mkdir($target_dir, 0777, true);
            }
            $file_name = time() . '_' . basename($_FILES["foto"]["name"]);
            $target_file = $target_dir . $file_name;
            if (move_uploaded_file($_FILES["foto"]["tmp_name"], $target_file)) {
                $data_pengaduan['foto'] = $file_name;
            }
        }

        if ($this->model('Pengaduan')->tambahPengaduan($data_pengaduan) > 0) {
            $_SESSION['flash'] = 'Pengaduan berhasil dikirim!';
            $this->redirect('/dashboard');
        } else {
            $_SESSION['flash'] = 'Gagal mengirim pengaduan!';
            $this->redirect('/pengaduan/input');
        }
    }

    public function detail($id) {
        $data['judul'] = 'Detail Pengaduan';
        $data['user'] = $_SESSION['user'];
        $data['pengaduan'] = $this->model('Pengaduan')->getPengaduanById($id);
        $data['tanggapan'] = $this->model('Tanggapan')->getTanggapanByPengaduanId($id);

        if (!$data['pengaduan']) {
            $this->redirect('/dashboard');
        }

        if ($data['user']['role'] == 'siswa' && $data['pengaduan']['siswa_id'] != $data['user']['id']) {
            $this->redirect('/dashboard');
        }

        $this->view('templates/header', $data);
        $this->view('pengaduan/detail', $data);
        $this->view('templates/footer');
    }

    public function update_status($id) {
        if ($_SESSION['user']['role'] != 'admin' || $_SERVER['REQUEST_METHOD'] != 'POST') {
            $this->redirect('/dashboard');
        }

        $status = $_POST['status'];
        if ($this->model('Pengaduan')->updateStatus($id, $status) >= 0) {
            $_SESSION['flash'] = 'Status berhasil diperbarui!';
        } else {
            $_SESSION['flash'] = 'Gagal memperbarui status!';
        }
        $this->redirect('/pengaduan/detail/' . $id);
    }

    public function hapus($id) {
        if ($_SESSION['user']['role'] != 'admin' || $_SERVER['REQUEST_METHOD'] != 'POST') {
            $this->redirect('/dashboard');
        }

        $alasan = isset($_POST['alasan']) ? trim($_POST['alasan']) : null;

        if ($this->model('Pengaduan')->arsipkanDanHapus($id, $alasan) > 0) {
            $_SESSION['flash'] = 'Laporan berhasil dihapus dan dipindahkan ke arsip.';
        } else {
            $_SESSION['flash'] = 'Gagal menghapus laporan.';
        }

        $this->redirect('/dashboard');
    }
}