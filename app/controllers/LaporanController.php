<?php

class LaporanController extends Controller {
    
    public function __construct() {
        // Wajib start session supaya data login terbaca
        session_start();
        
        // Proteksi: Hanya admin yang dapat mengakses halaman laporan rekap
        if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
            $this->redirect('/dashboard');
        }
    }

    public function index() {
        $data['user'] = $_SESSION['user']; // Kirim data user login supaya nama/foto di sidebar aman
        $data['judul'] = 'Laporan Pengaduan';
        
        // Memanggil fungsi getAllPengaduan() dari model Pengaduan
        $data['pengaduan'] = $this->model('Pengaduan')->getAllPengaduan();

        $this->view('templates/header', $data);
        $this->view('laporan/index', $data);
        $this->view('templates/footer');
    }
}