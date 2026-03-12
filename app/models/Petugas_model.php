<?php
class Petugas_model {

private $table = 'petugas';
private $db;

public function __construct() {
    $this->db = new Database;
}

public function getPetugasByEmail($data){
    $query = 'SELECT * FROM ' . $this->table . ' WHERE email= :email && password= :password';
    $this->db->query($query);
    $this->db->bind('email',$data['email']);
    $this->db->bind('password',$data['password']);
    return $this->db->single();
}





}



?>