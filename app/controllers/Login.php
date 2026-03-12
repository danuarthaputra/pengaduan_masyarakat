<?php
class Login extends Controller {
    public function index() {
        // $data['title'] = 'ini login kontrolll';
        $data=['title'=>'ini login kontol'];
        $this->view('templates/auth/header');
        $this->view('login/index',$data);
        $this->view('templates/auth/footer');
    }

    public function sign() {
        $userData = [
            'email' => $_POST['email'],
            'password' => $_POST['password'],
        ];

        var_dump($userData);
        $userData = $this->model('Petugas_model')->getPetugasByEmail($userData);

        if (!$userData) {
            header('Location: ' . BASE_URL . '/login');
            exit;
        } else {
            unset($_SESSION['petugas']);

            $_SESSION['petugas'] = [
                'id_petugas' => $userData['id_petugas'],
                'id_level' => $userData['id_level'],
                'username' => $userData['username'],
                'email' => $userData['email'],
                'telp' => $userData['telp'],
                'password' => $userData['password'],
            ];

            header('Location: ' . BASE_URL . '/admin');
        }
    }
}




?>