<?php

class Pengaduan {
    private $table = 'pengaduan';
    private $db;

    public function __construct() {
        $this->db = new Database;
    }

    public function tambahPengaduan($data) {
        $query = "INSERT INTO " . $this->table . " (tgl_pengaduan, siswa_id, kategori_id, judul, isi_laporan, foto, anonim) 
                  VALUES (:tgl, :siswa_id, :kategori_id, :judul, :isi, :foto, :anonim)";
        
        $this->db->query($query);
        $this->db->bind('tgl', date('Y-m-d'));
        $this->db->bind('siswa_id', $data['siswa_id']);
        $this->db->bind('kategori_id', $data['kategori_id']);
        $this->db->bind('judul', $data['judul']);
        $this->db->bind('isi', $data['isi_laporan']);
        $this->db->bind('foto', $data['foto']);
        $this->db->bind('anonim', $data['anonim']);

        $this->db->execute();
        return $this->db->rowCount();
    }

    public function getPengaduanBySiswa($siswa_id) {
        $query = "SELECT p.*, k.nama_kategori FROM " . $this->table . " p 
                  JOIN kategori k ON p.kategori_id = k.id 
                  WHERE p.siswa_id = :siswa_id ORDER BY p.created_at DESC";
        $this->db->query($query);
        $this->db->bind('siswa_id', $siswa_id);
        return $this->db->resultSet();
    }

    public function getAllPengaduan() {
        $query = "SELECT p.*, k.nama_kategori, u.nama as nama_siswa FROM " . $this->table . " p 
                  JOIN kategori k ON p.kategori_id = k.id 
                  JOIN users u ON p.siswa_id = u.id
                  ORDER BY p.created_at DESC";
        $this->db->query($query);
        return $this->db->resultSet();
    }

    public function getPengaduanById($id) {
        $query = "SELECT p.*, k.nama_kategori, u.nama as nama_siswa FROM " . $this->table . " p 
                  JOIN kategori k ON p.kategori_id = k.id 
                  JOIN users u ON p.siswa_id = u.id
                  WHERE p.id = :id";
        $this->db->query($query);
        $this->db->bind('id', $id);
        return $this->db->single();
    }

    public function countByStatusSiswa($siswa_id, $status) {
        $this->db->query("SELECT COUNT(*) as total FROM " . $this->table . " WHERE siswa_id = :siswa_id AND status = :status");
        $this->db->bind('siswa_id', $siswa_id);
        $this->db->bind('status', $status);
        $res = $this->db->single();
        return $res['total'];
    }

    public function countByStatusAdmin($status) {
        $this->db->query("SELECT COUNT(*) as total FROM " . $this->table . " WHERE status = :status");
        $this->db->bind('status', $status);
        $res = $this->db->single();
        return $res['total'];
    }

    public function updateStatus($id, $status) {
        $this->db->query("UPDATE " . $this->table . " SET status = :status WHERE id = :id");
        $this->db->bind('status', $status);
        $this->db->bind('id', $id);
        $this->db->execute();
        return $this->db->rowCount();
    }

    public function arsipkanDanHapus($id, $alasan = null) {
        $pengaduan = $this->getPengaduanById($id);
        if (!$pengaduan) {
            return 0;
        }

        $this->db->query("INSERT INTO arsip_pengaduan (pengaduan_id, siswa_id, judul, alasan) VALUES (:pengaduan_id, :siswa_id, :judul, :alasan)");
        $this->db->bind('pengaduan_id', $pengaduan['id']);
        $this->db->bind('siswa_id', $pengaduan['siswa_id']);
        $this->db->bind('judul', $pengaduan['judul']);
        $this->db->bind('alasan', $alasan);
        $this->db->execute();

        $this->db->query("DELETE FROM " . $this->table . " WHERE id = :id");
        $this->db->bind('id', $id);
        $this->db->execute();

        return $this->db->rowCount();
    }

    public function getArsipBySiswa($siswa_id) {
        $query = "SELECT a.*, p.id AS masih_ada 
                  FROM arsip_pengaduan a
                  LEFT JOIN " . $this->table . " p ON a.pengaduan_id = p.id
                  WHERE a.siswa_id = :siswa_id
                  ORDER BY a.tgl_arsip DESC";
        $this->db->query($query);
        $this->db->bind('siswa_id', $siswa_id);
        return $this->db->resultSet();
    }

    public function tambahNotifikasi($pengaduan_id, $alasan) {
        $pengaduan = $this->getPengaduanById($pengaduan_id);
        if (!$pengaduan) {
            return 0;
        }

        $this->db->query("INSERT INTO arsip_pengaduan (pengaduan_id, siswa_id, judul, alasan) VALUES (:pengaduan_id, :siswa_id, :judul, :alasan)");
        $this->db->bind('pengaduan_id', $pengaduan['id']);
        $this->db->bind('siswa_id', $pengaduan['siswa_id']);
        $this->db->bind('judul', $pengaduan['judul']);
        $this->db->bind('alasan', $alasan);
        $this->db->execute();

        return $this->db->rowCount();
    }

    public function getUnreadArsipCountBySiswa($siswa_id) {
        $this->db->query("SELECT COUNT(*) as total FROM arsip_pengaduan WHERE siswa_id = :siswa_id AND dibaca = 0");
        $this->db->bind('siswa_id', $siswa_id);
        $res = $this->db->single();
        return $res['total'];
    }

    public function markArsipAsReadBySiswa($siswa_id) {
        $this->db->query("UPDATE arsip_pengaduan SET dibaca = 1 WHERE siswa_id = :siswa_id AND dibaca = 0");
        $this->db->bind('siswa_id', $siswa_id);
        $this->db->execute();
        return $this->db->rowCount();
    }
}
