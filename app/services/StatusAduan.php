<?php

class StatusAduan
{
    public function proses()
    {
        return "Aduan sedang diproses";
    }
}

class StatusSelesai extends StatusAduan
{
    public function proses()
    {
        return "Aduan telah selesai ditangani";
    }
}

class StatusDitolak extends StatusAduan
{
    public function proses()
    {
        return "Aduan ditolak oleh petugas";
    }
}