<?php

class User {
    private $table = 'users';
    private $db;

    public function __construct() {
        $this->db = new Database;
    }

    public function getUserByUsername($username) {
        $this->db->query("SELECT * FROM " . $this->table . " WHERE username = :username");
        $this->db->bind('username', $username);
        return $this->db->single();
    }

    public function registerUser($data) {
        $query = "INSERT INTO " . $this->table . " (nama, username, password, role) VALUES (:nama, :username, :password, :role)";
        
        $this->db->query($query);
        $this->db->bind('nama', $data['nama']);
        $this->db->bind('username', $data['username']);
        $this->db->bind('password', password_hash($data['password'], PASSWORD_DEFAULT));
        $this->db->bind('role', 'siswa');

        $this->db->execute();
        return $this->db->rowCount();
    }

    public function getUserById($id) {
        $this->db->query("SELECT * FROM " . $this->table . " WHERE id = :id");
        $this->db->bind('id', $id);
        return $this->db->single();
    }

    public function getAllUsers() {
        $this->db->query("SELECT * FROM " . $this->table . " ORDER BY id DESC");
        return $this->db->resultSet();
    }

    public function hapusUser($id) {
        $this->db->query("DELETE FROM " . $this->table . " WHERE id = :id");
        $this->db->bind('id', $id);
        $this->db->execute();
        return $this->db->rowCount();
    }

    public function updateProfile($id, $username, $passwordBaru) {
        if (!empty($passwordBaru)) {
            $query = "UPDATE " . $this->table . " SET username = :username, password = :password WHERE id = :id";
            $this->db->query($query);
            $this->db->bind('password', password_hash($passwordBaru, PASSWORD_DEFAULT));
        } else {
            $query = "UPDATE " . $this->table . " SET username = :username WHERE id = :id";
            $this->db->query($query);
        }

        $this->db->bind('username', $username);
        $this->db->bind('id', $id);

        $this->db->execute();
        return $this->db->rowCount();
    }

    public function updateNamaUser($id, $nama) {
        $query = "UPDATE " . $this->table . " SET nama = :nama WHERE id = :id";
        $this->db->query($query);
        $this->db->bind('nama', $nama);
        $this->db->bind('id', $id);
        $this->db->execute();
        return $this->db->rowCount();
    }
}