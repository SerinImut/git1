<?php

class UserController extends Controller {
    
    public function __construct() {
        session_start();
        if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin') {
            $this->redirect('/dashboard');
        }
    }

    public function index() {
        $data['user'] = $_SESSION['user'];
        $data['judul'] = 'Kelola User';
        $data['list_user'] = $this->model('User')->getAllUsers();
        
        $this->view('templates/header', $data);
        $this->view('user/index', $data);
        $this->view('templates/footer');
    }

    public function hapus($id) {
        if ($this->model('User')->hapusUser($id) > 0) {
            $_SESSION['flash'] = 'Data user berhasil dihapus!';
        } else {
            $_SESSION['flash'] = 'Gagal menghapus data user.';
        }
        header('Location: ' . BASEURL . '/user');
        exit;
    }

    public function ubah_nama($id) {
        if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['nama'])) {
            $nama_baru = htmlspecialchars(trim($_POST['nama']));
            
            if (empty($nama_baru)) {
                $_SESSION['flash'] = 'Nama tidak boleh kosong!';
            } else {
                if ($this->model('User')->updateNamaUser($id, $nama_baru) > 0) {
                    $_SESSION['flash'] = 'Nama user berhasil diperbarui!';
                } else {
                    $_SESSION['flash'] = 'Tidak ada perubahan pada nama user.';
                }
            }
        }
        header('Location: ' . BASEURL . '/user');
        exit;
    }
}