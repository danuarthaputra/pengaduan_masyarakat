<?php
class Logout extends Controller {
    public function index()
    {
        unset($_SESSION['petugas']);
        header('Location: ' . BASE_URL );
        exit;
    }
}


?>
