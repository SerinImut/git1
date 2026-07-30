<?php

class TanggapanController extends Controller {
    public function __construct() {
        session_start();
        if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin') {
            $this->redirect('/dashboard');
        }
    }

    public function proses() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $data = [
                'pengaduan_id' => $_POST['pengaduan_id'],
                'tanggapan' => $_POST['tanggapan'],
                'admin_id' => $_SESSION['user']['id'],
                'status' => $_POST['status']
            ];

            $this->model('Tanggapan')->tambahTanggapan($data);
            $this->model('Pengaduan')->updateStatus($data['pengaduan_id'], $data['status']);

            $preview = substr($data['tanggapan'], 0, 120);
            if (strlen($data['tanggapan']) > 120) {
                $preview .= '...';
            }
            $alasan = $preview;
            $this->model('Pengaduan')->tambahNotifikasi($data['pengaduan_id'], $alasan);

            $_SESSION['flash'] = 'Tanggapan berhasil dikirim dan status diperbarui!';
            $this->redirect('/pengaduan/detail/' . $data['pengaduan_id']);
        }
    }
}
