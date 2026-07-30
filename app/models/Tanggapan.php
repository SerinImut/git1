<?php

class Tanggapan {
    private $table = 'tanggapan';
    private $db;

    public function __construct() {
        $this->db = new Database;
    }

    public function tambahTanggapan($data) {
        $query = "INSERT INTO " . $this->table . " (pengaduan_id, tgl_tanggapan, tanggapan, admin_id) 
                  VALUES (:pengaduan_id, :tgl, :tanggapan, :admin_id)";
        
        $this->db->query($query);
        $this->db->bind('pengaduan_id', $data['pengaduan_id']);
        $this->db->bind('tgl', date('Y-m-d'));
        $this->db->bind('tanggapan', $data['tanggapan']);
        $this->db->bind('admin_id', $data['admin_id']);

        $this->db->execute();
        return $this->db->rowCount();
    }

    public function getTanggapanByPengaduanId($pengaduan_id) {
        $query = "SELECT t.*, u.nama as nama_admin FROM " . $this->table . " t 
                  JOIN users u ON t.admin_id = u.id 
                  WHERE t.pengaduan_id = :pengaduan_id ORDER BY t.created_at ASC";
        $this->db->query($query);
        $this->db->bind('pengaduan_id', $pengaduan_id);
        return $this->db->resultSet();
    }
}
