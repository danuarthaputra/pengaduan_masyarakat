<?php

interface PengaduanInterface
{
    public function simpanAduan($data);
    public function getAduanById($id);
    public function hapusAduan($id);
}