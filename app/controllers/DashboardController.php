<?php

class DashboardController extends Controller {
    public function __construct() {
        session_start();
        if (!isset($_SESSION['user'])) {
            $this->redirect('/auth/login');
        }
    }

    public function index() {
        $data['user'] = $_SESSION['user'];
        $data['judul'] = 'Dashboard - SIGAP';

        if ($data['user']['role'] == 'siswa') {
            $pengaduanModel = $this->model('Pengaduan');

            $data['terkirim'] = $pengaduanModel->countByStatusSiswa($data['user']['id'], '0');
            $data['proses'] = $pengaduanModel->countByStatusSiswa($data['user']['id'], 'proses');
            $data['selesai'] = $pengaduanModel->countByStatusSiswa($data['user']['id'], 'selesai');
            $data['pengaduan'] = $pengaduanModel->getPengaduanBySiswa($data['user']['id']);
            $data['arsip_pengaduan'] = $pengaduanModel->getArsipBySiswa($data['user']['id']);
            $data['arsip_unread'] = $pengaduanModel->getUnreadArsipCountBySiswa($data['user']['id']);

            $data['tab'] = (isset($_GET['tab']) && $_GET['tab'] === 'arsip') ? 'arsip' : 'riwayat';

            if ($data['tab'] === 'arsip') {
                $pengaduanModel->markArsipAsReadBySiswa($data['user']['id']);
                $data['arsip_unread'] = 0;
            }

            $this->view('templates/header', $data);
            $this->view('dashboard/siswa', $data);
            $this->view('templates/footer');
        } else {
            // Stats admin
            $data['terkirim'] = $this->model('Pengaduan')->countByStatusAdmin('0');
            $data['proses'] = $this->model('Pengaduan')->countByStatusAdmin('proses');
            $data['selesai'] = $this->model('Pengaduan')->countByStatusAdmin('selesai');
            $data['pengaduan'] = $this->model('Pengaduan')->getAllPengaduan();

            $this->view('templates/header', $data);
            $this->view('dashboard/admin', $data);
            $this->view('templates/footer');
        }
    }
    // ... Letakkan di bagian paling bawah sebelum kurung kurawal penutup class ...
    
    // 🟢 FITUR GANTI PASSWORD MANDIRI
    public function ubahPassword() {
        $data['user'] = $_SESSION['user'];
        $data['judul'] = 'Ganti Password - SIGAP';

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['password_sekarang'])) {
            $password_sekarang = $_POST['password_sekarang'];
            $password_baru = $_POST['password_baru'];
            $konfirmasi_password = $_POST['konfirmasi_password'];

            // Ambil data user dari DB untuk dicocokkan password lamanya
            $userDB = $this->model('User')->getUserById($data['user']['id']);

            if (password_verify($password_sekarang, $userDB['password'])) {
                if ($password_baru === $konfirmasi_password) {
                    if ($this->model('User')->updatePassword($data['user']['id'], $password_baru) > 0) {
                        $_SESSION['flash_sukses'] = 'Password berhasil diperbarui!';
                    } else {
                        $_SESSION['flash_error'] = 'Password baru tidak boleh sama dengan password saat ini.';
                    }
                } else {
                    $_SESSION['flash_error'] = 'Konfirmasi password baru tidak cocok!';
                }
            } else {
                $_SESSION['flash_error'] = 'Password saat ini yang kamu masukkan salah!';
            }
        }

        $this->view('templates/header', $data);
        $this->view('dashboard/ganti_password', $data);
        $this->view('templates/footer');
    }
    
    public function ubah_profil() {
        // Ambil data dari yang diketik user di halaman web
        $id_user = $_SESSION['user']['id'];
        $username_baru = $_POST['username'];
        $password_baru = $_POST['password'];

        // Suruh Koki (Model User) buat ganti datanya di database
        if ($this->model('User')->updateProfile($id_user, $username_baru, $password_baru) > 0) {
            // Jika berhasil, perbarui juga data username yang lagi login di session browser
            $_SESSION['user']['username'] = $username_baru;
            $_SESSION['flash'] = 'Profil berhasil diperbarui!';
        } else {
            $_SESSION['flash'] = 'Tidak ada perubahan data.';
        }

        // Lempar kembali ke halaman dashboard
        header('Location: ' . BASEURL . '/dashboard');
        exit;
    }
} // Penutup class DashboardController
