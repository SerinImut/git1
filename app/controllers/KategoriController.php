<?php

class KategoriController extends Controller {
    public function __construct() {
        session_start();
        if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin') {
            $this->redirect('/dashboard');
        }
    }

    public function index() {
        $data['judul'] = 'Manajemen Kategori';
        $data['user'] = $_SESSION['user'];
        $data['kategori'] = $this->model('Kategori')->getAllKategori();

        $this->view('templates/header', $data);
        $this->view('kategori/index', $data);
        $this->view('templates/footer');
    }

    public function tambah() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            if ($this->model('Kategori')->tambahKategori($_POST) > 0) {
                $_SESSION['flash'] = 'Kategori berhasil ditambahkan!';
            } else {
                $_SESSION['flash'] = 'Gagal menambahkan kategori!';
            }
            $this->redirect('/kategori');
        }
    }

    public function hapus($id) {
        if ($this->model('Kategori')->hapusKategori($id) > 0) {
            $_SESSION['flash'] = 'Kategori berhasil dihapus!';
        } else {
            $_SESSION['flash'] = 'Gagal menghapus kategori!';
        }
        $this->redirect('/kategori');
    }
}
