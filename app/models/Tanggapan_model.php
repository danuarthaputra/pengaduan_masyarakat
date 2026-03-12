<?php
class Tanggapan_model {
    private $table = 'tanggapan';
    private $db;

    public function __construct() {
        $this->db = new Database;
    }

    public function addTanggapan($data) {
        $query = 'INSERT INTO '. $this->table . ' VALUES (null, :id_aduan, :id_petugas, :tanggal_tanggapan, :tanggapan)';
        $this->db->query($query);
        $this->db->bind('id_aduan', $data['id_aduan']);
        $this->db->bind('id_petugas', $data['id_petugas']);
        $this->db->bind('tanggal_tanggapan', $data['tanggal_tanggapan']);
        $this->db->bind('tanggapan', $data['tanggapan']);
        $this->db->execute();
        return $this->db->rowCount();

    }
    





}




?>                  