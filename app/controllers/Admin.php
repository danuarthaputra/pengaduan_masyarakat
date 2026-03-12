<?php

class Admin extends Controller{
    public function index() {
        $this->view('templates/header');
        $this->view('admin/index');
        $this->view('templates/footer');
    }

    public function laporan_masuk() {
        $laporan = $this->model('aduan_model')->getAduanByStatus('diproses','ASC');
        $data=[
            'laporan' => $laporan,
            'title' => 'laporan masuk'
        ];
        $this->view('templates/header');
        $this->view('admin/laporan-masuk/index',$data);
        $this->view('templates/footer');
    }

    public function laporan_selesai() {
        $laporan = $this->model('aduan_model')->getDataByDitanggapi();
        $data=[
            'laporan' => $laporan,
            'title' => 'laporan selesai'
        ];
        $this->view('templates/header');
        $this->view('admin/laporan-selesai/index',$data);
        $this->view('templates/footer');
    }

    public function laporan_masuk_detail($id) {
        $laporan = $this->model('aduan_model')->getAduanById($id);
        $data=[
            'laporan' => $laporan,
            'title' => 'laporan masuk detail'
        ];
        $this->view('templates/header');
        $this->view('admin/laporan-masuk/detail',$data);
        $this->view('templates/footer');
    }

    public function store($id) {
        $data=[
            'id_aduan' => $id,
            'id_petugas' => $_SESSION['petugas']['id_petugas'],
            'tanggal_tanggapan' => date('Y-m-d'),
            'tanggapan' => $_POST['tanggapan']
        ];


        if ($this->model('Tanggapan_model')->addTanggapan($data) > 0) {
            header('location: '. BASE_URL . '/admin/laporan_masuk');
            exit;
        } else{
            header('location: '. BASE_URL . '/admin/laporan_masuk_detail/'. $id);
            exit;
        }
    }


}



?>