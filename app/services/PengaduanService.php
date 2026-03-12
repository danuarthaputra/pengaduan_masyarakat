<?php

require_once '../app/interfaces/PengaduanInterface.php';

class PengaduanService implements PengaduanInterface
{

    private $model;

    public function __construct($model)
    {
        $this->model = $model;
    }

    public function simpanAduan($data)
    {
        return $this->model->tambahAduan($data);
    }

    public function getAduanById($id)
    {
        return $this->model->getAduanById($id);
    }

    public function hapusAduan($id)
    {
        return $this->model->hapusAduan($id);
    }

}