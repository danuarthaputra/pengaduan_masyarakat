<?php
class Tanggapan extends Controller {
    public function index() {
        $this->view('templates/header');
        $this->view('tanggapan/index');
        $this->view('templates/footer');
    }

    public function store($id) {
        $data = [
            'id_aduan' => $id,
            'id_petugas' => $_SESSION['petugas']['id_petugas'],
            'tanggal_tanggapan' => $_POST['tanggal_tanggapan'],
            'tanggapan' => $_POST['tanggapan'],
            'status' => 'ditanggapi'
        ];

        if ($this->model('Tanggapan_model')->addTanggapan($data) && $this->model('Aduan_model')->updateAduanStatus($data)) {
            
           header("Location: " . BASE_URL . "/admin/laporan_masuk");
        }
    }

}



?>